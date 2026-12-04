<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class OnlinePresenceController extends Controller
{
    private const CACHE_KEY = 'website:online-users';

    private const TTL_SECONDS = 90;

    public function heartbeat(Request $request): Response
    {
        $this->recordHeartbeat($request->user());

        return response()->noContent();
    }

    public function refresh(Request $request): JsonResponse
    {
        abort_unless($request->user()->role === 'Admin', 403);

        $seen = $this->recordHeartbeat($request->user());
        $users = User::whereIntegerInRaw('id', array_keys($seen))
            ->get(['id', 'nama_lengkap', 'role'])
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->nama_lengkap,
                'role' => $user->role,
                'last_seen' => $seen[$user->id],
            ])
            ->sortByDesc('last_seen')->values();

        return response()->json([
            'users' => $users,
            'now' => now()->timestamp,
            'ttl' => self::TTL_SECONDS,
        ])->header('Cache-Control', 'private, no-store');
    }

    /** @return array<int, int> Last visible heartbeat by authenticated user ID. */
    private function recordHeartbeat(User $user): array
    {
        try {
            return Cache::lock(self::CACHE_KEY.':lock', 5)->block(2, function () use ($user) {
                $now = now()->timestamp;
                $seen = array_filter(
                    Cache::get(self::CACHE_KEY, []),
                    fn (int $lastSeen) => $lastSeen > $now - self::TTL_SECONDS
                );
                $seen[$user->id] = $now;
                Cache::put(self::CACHE_KEY, $seen, self::TTL_SECONDS);

                return $seen;
            });
        } catch (LockTimeoutException) {
            abort(503, 'Status online sedang sibuk.');
        }
    }
}

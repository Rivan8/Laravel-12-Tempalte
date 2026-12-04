<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $classes = $user->kelas()->withCount('materi')->orderByPivot('updated_at', 'desc')->get();
        $counts = $classes->countBy('pivot.status');
        $featured = $classes->firstWhere('pivot.status', 'in_progress');
        $labels = [
            'in_progress' => 'Aktif',
            'requested' => 'Menunggu',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
        ];
        $status = $request->query('status');
        $filter = is_string($status) && $counts->has($status) && isset($labels[$status]) ? $status : null;
        $visibleClasses = $filter ? $classes->where('pivot.status', $filter) : $classes;
        $completedLessons = $user->materi()->wherePivot('is_completed', true)
            ->whereIn('materis.kelas_id', $visibleClasses->modelKeys())
            ->groupBy('materis.kelas_id')
            ->selectRaw('materis.kelas_id, COUNT(*) as total')
            ->pluck('total', 'materis.kelas_id');

        return view('dashboard', compact(
            'user', 'classes', 'counts', 'featured', 'labels', 'filter', 'visibleClasses', 'completedLessons'
        ));
    }
}

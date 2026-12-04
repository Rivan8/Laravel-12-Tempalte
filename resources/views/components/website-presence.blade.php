@auth
    <meta name="website-presence" content="{{ route('presence.heartbeat', absolute: false) }}" data-token="{{ csrf_token() }}">
    @vite('resources/js/website-presence.js')
@endauth

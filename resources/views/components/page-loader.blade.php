@if (is_file(public_path('build/manifest.json')) || is_file(public_path('hot')))
    @vite('resources/js/page-loader.js')
    <div id="pageLoadingOverlay" class="verse-loader" role="status" aria-live="polite" aria-atomic="true" hidden>
        <div class="verse-loader__card">
            <div class="verse-loader__brand">
                <img class="verse-loader__logo" src="{{ asset('img/logos/logo_equip.svg') }}"
                    alt="Equip Discipleship" width="64" height="64">
            </div>
            <figure>
                <blockquote data-verse-text></blockquote>
                <figcaption><span data-verse-reference></span> · TB</figcaption>
            </figure>
            <div class="verse-loader__status">
                <span class="verse-loader__book" aria-hidden="true"><span></span></span>
                Memuat halaman…
            </div>
        </div>
    </div>
@endif

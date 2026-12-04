<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="apple-touch-icon" sizes="76x76" href="{{ asset('img/apple-icon.png') }}">
<link rel="icon" sizes="32x32" type="image/png" href="{{ asset('img/logoEquip_trans.png') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<!--     Fonts and icons     -->
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
<!-- Nucleo Icons -->
<link href="{{ asset('css/nucleo-icons.css') }}" rel="stylesheet" />
<link href="{{ asset('css/nucleo-svg.css') }}" rel="stylesheet" />
<!-- Font Awesome Icons -->
<script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
<link href="{{ asset('css/nucleo-svg.css') }}" rel="stylesheet" />
<!-- CSS Files -->
<link id="pagestyle" href="{{ asset('css/soft-ui-dashboard.css') }}?v={{ filemtime(public_path('css/soft-ui-dashboard.css')) }}" rel="stylesheet" />
<link href="{{ asset('css/custom.css') }}?v={{ filemtime(public_path('css/custom.css')) }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<style>
    /* Critical mobile navigation fallback if the external custom stylesheet is cached. */
    @media (max-width: 1199.98px) {
        .legacy-header-logout { display: none !important; }
    }

    @media (max-width: 767.98px) {
        .app-topbar { height: 64px; margin: 0 !important; padding: 0.45rem 0.75rem !important; background: #f8fafc; }
        .app-topbar > .container-fluid { height: 100%; padding: 0 !important; }
        .desktop-page-breadcrumb, .app-topbar > .container-fluid > .ms-auto, .app-topbar .navbar-collapse { display: none !important; }
        .mobile-topbar-content { display: flex; align-items: center; gap: 0.7rem; width: 100%; min-width: 0; }
        .mobile-topbar-menu, .mobile-topbar-logout button { display: inline-flex; flex: 0 0 36px; align-items: center; justify-content: center; width: 36px; height: 36px; padding: 0; border: 1px solid #e2e8f0; border-radius: 0.7rem; background: #fff; text-decoration: none; }
        .mobile-topbar-menu { flex-direction: column; gap: 0.22rem; }
        .mobile-topbar-menu span { display: block; width: 15px; height: 1.5px; background: #475569; }
        .mobile-topbar-title { display: flex; flex: 1 1 auto; min-width: 0; flex-direction: column; line-height: 1.15; }
        .mobile-topbar-title span, .mobile-topbar-title strong { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .mobile-topbar-title span { color: #94a3b8; font-size: 0.58rem; font-weight: 700; text-transform: uppercase; }
        .mobile-topbar-title strong { margin-top: 0.2rem; color: #172033; font-size: 0.82rem; }
        .mobile-topbar-logout { flex: 0 0 auto; margin: 0; }
        .mobile-topbar-logout button { color: #ea580c; cursor: pointer; font-size: 0.85rem; }
        .mobile-bottom-nav { position: fixed; left: 50%; bottom: 0.85rem; z-index: 1040; display: flex; width: min(calc(100% - 1.5rem), 380px); min-height: 58px; padding: 0.35rem; transform: translateX(-50%); border: 1px solid #e2e8f0; border-radius: 1.15rem; background: #fff; box-shadow: 0 12px 30px rgba(15,23,42,.16); }
        .mobile-bottom-nav__item { display: flex; flex: 1 1 0; min-width: 0; min-height: 50px; flex-direction: column; align-items: center; justify-content: center; gap: 0.2rem; border: 0; border-radius: 0.85rem; background: transparent; color: #64748b; font-size: 0.6rem; font-weight: 700; text-decoration: none; }
        .mobile-bottom-nav__item i { font-size: 1rem; }
        .mobile-bottom-nav__item.is-active { color: #ea580c; background: #fff7ed; }
        body { padding-bottom: 5.25rem; }
    }
</style>
<style>
    /* ============================================================
       SIDEBAR NOTIFICATION BADGE
    ============================================================ */
    .sidebar-badge-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        min-width: 20px;
        height: 20px;
        padding: 0 5px;
        background: linear-gradient(310deg, #f5365c 0%, #f56036 100%);
        color: #fff;
        font-size: 0.65rem;
        font-weight: 700;
        border-radius: 50px;
        line-height: 1;
        box-shadow: 0 2px 8px rgba(245, 54, 92, 0.55);
        animation: badge-pulse 2s infinite;
        z-index: 10;
        pointer-events: none;
    }

    @keyframes badge-pulse {
        0%   { box-shadow: 0 0 0 0 rgba(245, 54, 92, 0.7); }
        70%  { box-shadow: 0 0 0 6px rgba(245, 54, 92, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 54, 92, 0); }
    }

    /* ============================================================
       REQUEST KELAS — TABLE BADGE DALAM TABEL USER
    ============================================================ */
    .kelas-request-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: linear-gradient(310deg, #2152ff 0%, #21d4fd 100%);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
        white-space: nowrap;
        box-shadow: 0 2px 6px rgba(33, 82, 255, 0.3);
    }

    .kelas-request-row {
        animation: fadeInRow 0.4s ease both;
    }

    @keyframes fadeInRow {
        from { opacity: 0; transform: translateY(-4px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Notification toast style untuk tabel request */
    .request-status-new {
        border-left: 3px solid #f5365c !important;
    }
</style>

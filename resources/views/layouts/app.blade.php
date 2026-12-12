<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description"
        content="{{ $setting->description ?? 'NiceDash Analytics Dashboard untuk memantau statistik kunjungan, pendapatan, konversi, dan performa bisnis secara real-time.' }}" />
    <meta name="keywords"
        content="{{ $setting->keywords ?? 'NiceDash, dashboard, analytics, admin panel, statistik, laporan bisnis, bootstrap 5' }}" />
    <meta name="author" content="Tamus Tahir" />
    <title>{{ $setting->app_name ?? 'NiceDash' }} — {{ $title ?? '' }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png"
        href="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('img/logo.png') }}" />
    <link rel="apple-touch-icon"
        href="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('img/logo.png') }}" />

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- DataTables Bootstrap 5 CDN -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.1/css/dataTables.bootstrap5.min.css" />

    <!-- DataTables Select2  CDN -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-5-theme/1.3.0/select2-bootstrap-5-theme.min.css"
        integrity="sha512-z/90a5SWiu4MWVelb5+ny7sAayYUfMmdXKEAbpj27PfdkamNdyI3hcjxPxkOPbrXoKIm7r9V2mElt5f1OtVhqA=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" />
</head>

<body>
    <!-- ======================== TOPBAR ======================== -->
    <header class="topbar" id="topbar">
        <div class="topbar-left">
            <!-- Brand using logo.png (not an icon) -->
            <a href="{{ route('dashboard.index') }}" class="brand-link"
                aria-label="{{ $setting->app_name ?? 'NiceDash' }} Home">
                <img src="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('img/logo.png') }}"
                    alt="Logo Aplikasi" class="brand-logo" />
                <span class="brand-name">{{ $setting->app_name ?? 'NiceDash' }}</span>
            </a>

            <!-- Sidebar Toggle Button -->
            <button type="button" class="btn-icon sidebar-toggle-btn" id="sidebarToggleBtn"
                title="Buka / Tutup Sidebar" aria-label="Toggle Sidebar" aria-expanded="true">
                <i class="fa-solid fa-bars"></i>
            </button>


        </div>

        <div class="topbar-right">

            <!-- Quick Switch User (Select2) -->
            <form id="switchUserForm" action="{{ route('switch-user') }}" method="post" class="d-none d-md-block"
                style="width: 240px;">
                @csrf
                <select name="user_id" id="switchUserSelect" class="form-select form-select-sm select2-default"
                    aria-label="Ganti User">
                    @foreach ($switchUsers as $switchUser)
                        <option value="{{ $switchUser->id }}" @selected(auth()->id() === $switchUser->id)>
                            {{ $switchUser->name }} ({{ $switchUser->role }})
                        </option>
                    @endforeach
                </select>
            </form>

            <!-- Notifications -->
            <div class="dropdown">
                <button type="button" class="btn-icon position-relative" data-bs-toggle="dropdown"
                    aria-expanded="false" title="Notifications" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <span class="notif-badge" id="notifCountBadge">6</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end custom-dropdown notif-dropdown p-0">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                        <h6 class="mb-0 fw-semibold">Notifications</h6>
                        <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-success"
                            id="markAllReadBtn">
                            Mark all read
                        </button>
                    </div>
                    <div class="notif-list">
                        <a href="#" class="dropdown-item py-2 px-3 border-bottom">
                            <div class="fw-medium small">New analytics report ready</div>
                            <div class="text-muted" style="font-size: 11px;">2 minutes ago</div>
                        </a>
                        <a href="#" class="dropdown-item py-2 px-3 border-bottom">
                            <div class="fw-medium small">Monthly revenue target reached</div>
                            <div class="text-muted" style="font-size: 11px;">1 hour ago</div>
                        </a>
                        <a href="#" class="dropdown-item py-2 px-3">
                            <div class="fw-medium small">3 new team members joined</div>
                            <div class="text-muted" style="font-size: 11px;">Yesterday</div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- User Profile Dropdown -->
            <div class="dropdown">
                <button type="button" class="btn-avatar" data-bs-toggle="dropdown" aria-expanded="false"
                    aria-label="User Profile Menu">
                    <div class="avatar-circle" title="{{ auth()->user()->name ?? '' }}">
                        <img src="{{ auth()->user()?->avatar ? asset('storage/' . auth()->user()->avatar) : asset('img/noprofil.png') }}"
                            alt="Avatar" width="34" height="34">
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end custom-dropdown">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-semibold small">{{ auth()->user()->name ?? '' }}</div>
                        <div class="text-muted" style="font-size: 12px;">{{ auth()->user()->email ?? '' }}</div>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('dashboard.show') }}"><i
                                class="fa-solid fa-user fa-fw me-2"></i>My Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('dashboard.edit') }}"><i
                                class="fa-solid fa-user-pen fa-fw me-2"></i>Change User</a></li>
                    <!-- Quick mobile-only shortcuts for hidden topbar items -->
                    <li class="d-sm-none">
                        <hr class="dropdown-divider" />
                    </li>
                    <li>
                        <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal"
                            data-bs-target="#signOutModal">
                            <i class="fa-solid fa-right-from-bracket fa-fw me-2"></i>Sign Out
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- ======================== APP SHELL ======================== -->
    <div class="app-shell" id="appShell">
        <!-- Mobile Sidebar Backdrop -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- ======================== SIDEBAR ======================== -->
        <aside class="sidebar" id="sidebar" aria-label="Sidebar Navigation">
            <div class="sidebar-scroll">

                <div class="sidebar-section">
                    <ul class="nav-list">
                        <li>
                            <a href="{{ route('dashboard.index') }}"
                                class="nav-link-item {{ request()->routeIs('dashboard.*') ? 'active' : '' }}"
                                data-nav="Dashboard">
                                <i class="fa-solid fa-gauge-high"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('setting.index') }}"
                                class="nav-link-item {{ request()->routeIs('setting.*') ? 'active' : '' }}"
                                data-nav="Setting">
                                <i class="fa-solid fa-gear"></i>
                                <span>Setting</span>
                            </a>
                        </li>
                        @if (auth()->user()?->role === 'Superadmin')
                            <li>
                                <a href="{{ route('user.index') }}"
                                    class="nav-link-item {{ request()->routeIs('user.*') ? 'active' : '' }}"
                                    data-nav="User">
                                    <i class="fa-solid fa-user"></i>
                                    <span>User</span>
                                </a>
                            </li>
                        @endif

                    </ul>
                </div>

            </div>
        </aside>

        <!-- ======================== MAIN CONTENT ======================== -->
        <main class="main-content" id="mainContent">

            {{ $slot }}

            <!-- Footer -->
            <footer class="app-footer">
                <div>{{ $setting->copyright ?? '© 2026 NiceDash. All rights reserved.' }}</div>
            </footer>
        </main>

    </div>

    <!-- ======================== MODAL KONFIRMASI SIGN OUT ======================== -->
    <div class="modal fade custom-modal" id="signOutModal" tabindex="-1" aria-labelledby="signOutModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger" id="signOutModalLabel">Konfirmasi Sign Out</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0 small text-secondary">
                        Apakah Anda yakin ingin keluar dari akun ini?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border rounded-3 px-3"
                        data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-cancel">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @stack('modals')

    <!-- jQuery CDN (Required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap 5.3 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <!-- DataTables + Bootstrap 5 JS CDN -->
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.2.1/js/dataTables.bootstrap5.min.js"></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.26.26/sweetalert2.all.js"
        integrity="sha512-MWWtEe3XrmhfAS8ilfh+R5rLXRelA50uarLtcYTpGFozeHeHlNV2wGuDQAeoXisXkz30+uzrEnHObEehVX1d2Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Parsley.js CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js"
        integrity="sha512-eyHL1atYNycXNXZMDndxrDhNAegH2BDWt1TmkXJPoGf1WLlNYt08CSjkqF5lnCRmdm3IrkHid8s2jOUY4NIZVQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Select2  CDN -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        $('.form').parsley({
            errorClass: 'is-invalid text-red',
            successClass: 'is-valid',
            errorsWrapper: '<span class="invalid-feedback"></span>',
            errorTemplate: '<span></span>',
            trigger: 'change'
        });

        $('#upload').on('change', function(event) {
            $('#preview').attr('src', URL.createObjectURL(event.target.files[0]));
        })

        $('#upload-2').on('change', function(event) {
            $('#preview-2').attr('src', URL.createObjectURL(event.target.files[0]));
        })

        $('.select2-default').select2({
            theme: 'bootstrap-5',
            width: "100%",
        })

        $('#switchUserSelect').on('change', function() {
            $('#switchUserForm').submit();
        })

        let flashSuccess = "{{ session('success') ?? '' }}";
        if (flashSuccess) {
            Swal.fire({
                title: "Mantap",
                text: flashSuccess,
                icon: "success",
                timer: 1500,
                timerProgressBar: true
            });
        }

        let flashError = "{{ session('error') ?? '' }}";
        if (flashError) {
            Swal.fire({
                title: "Waduh...",
                text: flashError,
                icon: "error"
            });
        }
    </script>

    @stack('scripts')
</body>

</html>

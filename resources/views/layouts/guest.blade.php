<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description"
        content="{{ $setting->description ?? 'Halaman masuk NiceDash Analytics Dashboard untuk mengakses laporan dan manajemen data bisnis Anda.' }}" />
    <meta name="keywords"
        content="{{ $setting->keywords ?? 'NiceDash, login, masuk, autentikasi, dashboard, admin panel' }}" />
    <meta name="author" content="{{ $setting->app_name ?? 'NiceDash' }}" />
    <title>{{ $setting->app_name ?? 'NiceDash' }} — {{ $title ?? 'Masuk' }}</title>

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

    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" />
</head>

<body class="auth-body">
    {{ $slot }}

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap 5.3 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    @stack('scripts')
</body>

</html>

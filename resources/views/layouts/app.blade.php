<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'DompetKu')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="manifest" href="{{ asset('/manifest.json') }}">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('dompetku-theme');
                if (saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    </noscript>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/dompetku.css') }}?v={{ filemtime(public_path('css/dompetku.css')) }}" rel="stylesheet">
</head>

<body class="@yield('body-class', 'd-flex flex-column min-vh-100')">
    <a href="#main-content" class="dk-skip-link">Lewati ke konten utama</a>

    @hasSection('sidebar')
        <div class="dk-app-shell">
            @yield('sidebar')
            <div class="dk-workspace">
                <main id="main-content" class="flex-grow-1" tabindex="-1">
                    @yield('content')
                </main>
                @include('includes.footer')
            </div>
        </div>
    @else
        @yield('navbar')
        <main id="main-content" class="flex-grow-1 @yield('main-class', '')" tabindex="-1">
            @yield('content')
        </main>
        @hasSection('footer')
            @yield('footer')
        @endif
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('js/dompetku.js') }}?v={{ filemtime(public_path('js/dompetku.js')) }}" defer></script>
    @yield('scripts')

    <script>
        if ('serviceWorker' in navigator && !navigator.serviceWorker.controller) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/sw.js').catch(function () {});
            });
        }
    </script>
</body>

</html>

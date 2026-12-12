<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    @vite('resources/sass/app.scss')
</head>
<body>
    @include('layouts.nav')
    @yield('content')
    @vite('resources/js/app.js')
    @sweetAlert
    @if (session('toast_welcome'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                function showWelcomeToast() {
                    window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: @json(session('toast_welcome')),
                        showConfirmButton: false,
                        timer: 5000,
                        timerProgressBar: true
                    });
                }

                if (typeof window.Swal !== 'undefined') {
                    showWelcomeToast();
                } else {
                    if (!document.getElementById('swal2-base-css')) {
                        const css = document.createElement('link');
                        css.id = 'swal2-base-css';
                        css.rel = 'stylesheet';
                        css.href = 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css';
                        document.head.appendChild(css);
                    }

                    const js = document.createElement('script');
                    js.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js';
                    js.onload = showWelcomeToast;
                    document.body.appendChild(js);
                }
            });
        </script>
    @endif
    @stack('scripts')
</body>
</html>
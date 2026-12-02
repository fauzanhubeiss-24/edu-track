<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="theme-color" content="#0f2341">
        <title>
            @yield('title', 'EduTrack')
        </title>
        @stack('styles')
    </head>
    <body>
        @yield('content')
        @stack('scripts')
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Ambil elemen yang dibutuhkan untuk sidebar mobile
            const sidebar = document.getElementById('appSidebar');
            const tombolMenu = document.getElementById('menuToggle');
            const overlay = document.getElementById('sidebarOverlay');

            // Jika elemen tidak ada, hentikan script
            if (!sidebar || !tombolMenu || !overlay) {
                return;
            }

            // Fungsi untuk membuka sidebar
            function bukaSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('show');
                tombolMenu.setAttribute('aria-expanded', 'true');
            }

            // Fungsi untuk menutup sidebar
            function tutupSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
                tombolMenu.setAttribute('aria-expanded', 'false');
            }

            // Saat tombol menu diklik
            tombolMenu.addEventListener('click', function () {
                if (sidebar.classList.contains('open')) {
                    tutupSidebar();
                } else {
                    bukaSidebar();
                }
            });

            // Saat overlay diklik, sidebar ditutup
            overlay.addEventListener('click', function () {
                tutupSidebar();
            });

            // Saat tombol Escape ditekan, sidebar ditutup
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    tutupSidebar();
                }
            });

            // Saat layar diperbesar, sidebar mobile ditutup
            window.addEventListener('resize', function () {
                if (window.innerWidth > 980) {
                    tutupSidebar();
                }
            });

            // Saat link di sidebar diklik pada layar kecil, sidebar ditutup
            const daftarLink = sidebar.querySelectorAll('a');
            daftarLink.forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 980) {
                        tutupSidebar();
                    }
                });
            });
        });
        </script>
    </body>
</html>

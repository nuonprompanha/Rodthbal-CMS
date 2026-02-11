<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link rel="icon" href="{{ asset('vendor/images/OCT-Logo.png') }}" type="image/png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Customs CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/css/home-layouts.css') }}">
        <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    <header class="container-fluid">
        <div class="header container">
            <div class="top-nav">
                <div class="row">
                    <div class="col-md-6">
                        <i class="fa fa-phone"></i> +855 16 222 620 &nbsp; | &nbsp;
                        <i class="fa fa-envelope"></i> info@oseyteychurch.com
                    </div>
                    <div class="top-nav-items col-md-6 text-end">
                        <a href="#">HOME </a>
                        <a href="#">CONTACT </a>
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/Admin') }}" target="_blank">DASHBOARD</a>
                            @else
                                <a href="{{ route('login') }}">LOGIN</a>
                            @endauth
                        @endif
                        <a href="#">

                        </a>
                    </div>
                </div>
                <hr>
            </div>
            <div class="church-name text-center">
                <h1>OSEYTEY CHRISTIAN ASSEMBLY
                    </h1>
                    <h3>SIHANOUKVILLE</h3>
            </div>
            <div class="main-nav">
                <div class="row">
                    <div class="col-md-12 nav-links text-center">
                        <a href="/">HOME</a>
                        <a href="{{ route('home.sermons.all') }}">SERMONS</a>
                        <a href="#">MINISTRIES</a>
                        <a href="#">MISSION & VISION</a>
                        <a href="#">GALLERY</a>
                        <a href="#">CONTACT US</a>
                    </div>
                </div>
        </div>
    </header>


    <main class="container-fluid p-0 m-0">
        @yield('content')
    </main>

    <footer class="container-fluid mt-4">
        <div class="container">
            <div class="footer-top text-center">
                <a title="Facebook" href="https://www.facebook.com/oseytey.aog" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                <a title="Telegram" href="https://t.me/OSEYTEYChristianAssembly" target="_blank"><i class="fa-brands fa-telegram"></i></a>
                <a title="TikTok" href="https://www.tiktok.com/@oseyteychristianassembly" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
                <a title="YouTube" href="https://www.youtube.com/@oseyteychristianassembly" target="_blank"><i class="fa-brands fa-youtube"></i></a>
            </div>
            <hr>
            <div class="footer-content container text-center">
                <div class="row">
                    <div class="col-md-3">
                        <img src="{{ asset('vendor/images/OCT-Logo.png') }}" alt="Church Logo" class="footer-logo mb-2" width="100">
                        <h5>OSEYTEY CHRISTIAN ASSEMBLY, SIHANOUKVILLE</h5>
                    </div>
                    <div class="col-md-3">
                        <h5>Quick Links</h5>
                        <hr>
                        <ul class="list-unstyled text-start link-footer">
                            <li><a href="#"><i class="fa-solid fa-arrow-pointer"></i> Sermons</a></li>
                            <li><a href="#"><i class="fa-solid fa-arrow-pointer"></i> Ministries</a></li>
                            <li><a href="#"><i class="fa-solid fa-arrow-pointer"></i> Mission & Vission</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h5>MINISTRIES</h5>
                        <hr>
                        <ul class="list-unstyled text-start link-footer">
                            <li><a href="#"><i class="fa-regular fa-hand-point-right"></i> Women Ministry</a></li>
                            <li><a href="#"><i class="fa-regular fa-hand-point-right"></i> Youth Ministry</a></li>
                            <li><a href="#"><i class="fa-regular fa-hand-point-right"></i> Peace Center</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h5>HOME CHURCH</h5>
                        <hr>
                        <ul class="list-unstyled text-start link-footer">
                            <li><a href="#"><i class="fa-regular fa-hand-point-right"></i> Peace AG Church</a></li>
                            <li><a href="#"><i class="fa-regular fa-hand-point-right"></i> Bethel AG Church</a></li>
                            <li><a href="#"><i class="fa-regular fa-hand-point-right"></i> Love AG Church</a></li>
                    </div>
                </div>
            </div>
            <div class="footer-button text-center">
                <div class="d-flex justify-content-between">  
                <p class="text-start">&copy; 1998 - <?php echo date("Y"); ?> 
                     OSEYTEY CHRISTIAN ASSEMBLY, SIHANOUKVILLE. All rights reserved.</p>
                <p class="text-end">Power by Rodthbal Krom Chomnoum CMS | Ver. 1.0.1</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>
    <!-- Font Awesome JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/js/all.min.js" integrity="sha512-6BTOlkauINO65nLhXhthZMtepgJSghyimIalb+crKRPhvhmsCdnIuGcVbR5/aQY2A+260iC1OPy1oCdB6pSSwQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- customs js -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const items = document.querySelectorAll('#welcome-articles .reveal-on-scroll');

        items.forEach(function (el, idx) {
            el.style.transitionDelay = (idx * 0.5) + 's';
        });

        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) {
                el.classList.add('is-visible');
            });
            return;
        }

        const observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        items.forEach(function (el) {
            observer.observe(el);
        });
    });
</script>
</body>

</html>
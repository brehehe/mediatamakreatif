<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mediatama Kreatif Solusindo</title>
    <!-- SEO -->
    <link rel="canonical" href="{{ url()->full() }}">
    <meta name="author" content="PT Mediatama Kreatif Solusindo">
    <meta name="keywords"
        content="PT Mediatama Kreatif Solusindo, Mediatama Kreatif Solusindo, Mediatama, Kreatif, Solusindo, Website, Website Murah, Jasa Pembuatan Website, Editing Video">
    <meta name="description"
        content="PT. Mediatama Kreatif Solusindo merupakan sebuah perusahaan lokal di Indonesia yang bergerak dibidang Media Berita, TV, Film, Dan juga Aplikasi / Website. PT kami bertempat di Jalan Medayu Utara Gg. XXXI No. 73A yang dimana bertempat di sekitar kawasan para warga Medayu.">
    <meta name="msapplication-TileImage" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:url" content="{{ url()->full() }}">
    <meta property="og:site_name" content="Mediatama Kreatif Solusindo">
    <meta property="og:title" content="Mediatama Kreatif Solusindo">
    <meta property="og:type" content="website">
    <meta property="og:description"
        content="PT. Mediatama Kreatif Solusindo merupakan sebuah perusahaan lokal di Indonesia yang bergerak dibidang Media Berita, TV, Film, Dan juga Aplikasi / Website. PT kami bertempat di Jalan Medayu Utara Gg. XXXI No. 73A yang dimana bertempat di sekitar kawasan para warga Medayu.">
    <meta property="og:image" itemprop="image" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:image:url" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="300">
    <meta property="og:image:height" content="300">
    <!-- FAVICON -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('assets/favicon/site.webmanifest') }}">
    <!-- CSS -->
    <link href="{{ asset('assets/main/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/main/css/materialdesignicons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/main/css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/main/css/style.min.css') }}" rel="stylesheet" type="text/css" id="theme-opt">
    <link href="{{ asset('assets/main/css/colors/default.css') }}" rel="stylesheet" id="color-opt">
    <!-- CSS Third Party -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v3.0.6/css/line.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v6.0.0-beta2/css/all.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style type="text/css">
        .fs-normal {
            font-size: 14px;
        }

        .footer-py-50 {
            padding: 50px 0;
        }

        .img-tim {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .ctahome {
            padding: 35px 25px;
            background: #463D94;
            border-radius: 20px;
            display: flex;
            margin-bottom: 20px;
            position: relative;
            align-items: center;
            box-shadow: 0 20px 25px -5px rgb(70 61 148 / 24%);
        }

        .ctahome img {
            max-width: 330px;
            border-bottom-left-radius: 20px;
            margin-top: -47px;
            margin-bottom: -35px;
            margin-left: -25px;
        }

        .isictahome {
            padding-left: 20px;
        }

        .isictahome h3 {
            color: #fff;
            font-size: 25px !important;
            letter-spacing: -.3px;
        }

        .isictahome p {
            color: #fbfbfb;
        }

        .actctahome a {
            width: 100%;
            text-align: center;
            margin-bottom: 25px;
        }

        .btx-accent {
            background: #00ADD0;
            color: #fff;
        }

        .btx {
            padding: 12px 24px;
            display: inline-flex;
            border-radius: 6px;
            font-size: 16px;
            align-items: center;
            justify-content: center;
        }

        .actctahome a:last-child {
            margin: 0;
        }

        .btx-accent-outline {
            border: 2px solid #00ADD0;
            color: #fff;
        }

        .btx-accent:hover {
            background: #fff;
            border-color: #fff;
            color: #20134f;
        }

        .btx-accent-outline:hover {
            color: #fff;
            border-color: #fff;
        }

        @media only screen and (max-width: 540px) {
            .hero-responsive {
                margin-top: 8rem;
            }

            a.title {
                font-size: 14px;
            }

            .ctahome {
                flex-direction: column;
            }

            .ctahome img {
                width: 100%;
                border-radius: unset;
                margin-top: -65px;
                margin-bottom: unset;
                margin-left: unset;
            }

            .isictahome {
                padding: 0;
                text-align: center;
                margin-top: 20px;
            }

            .isictahome h3 {
                font-size: 22px !important;
            }

            .isictahome p {
                font-size: 14px !important;
            }

            .actctahome {
                margin-top: 20px;
            }
        }

        @media only screen and (max-width: 992px) {
            .text-lg-start {
                text-align: left !important;
            }

            .text-lg-end {
                text-align: right !important;
            }
        }

        @media only screen and (max-width: 576px) {
            .text-sm-center {
                text-align: center !important;
            }
        }

    </style>
    @yield('styles')
    @livewireStyles
    <!--<meta name="propeller" content="75f27904b1e042b825f0023fc7e671d9">-->
    <!--<script>(function(s,u,z,p){s.src=u,s.setAttribute('data-zone',z),p.appendChild(s);})(document.createElement('script'),'https://inklinkor.com/tag.min.js',5009331,document.body||document.documentElement)</script>-->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6144629100750569"
     crossorigin="anonymous"></script>
</head>

<body>
    <!-- <div id="preloader">
        <div id="status">
            <div class="spinner">
                <div class="double-bounce1"></div>
                <div class="double-bounce2"></div>
            </div>
        </div>
    </div> -->
    @livewire('main.components.header')
    @yield('content')
    @livewire('main.components.footer')
    <a href="javascript:void(0)" onclick="topFunction()" id="back-to-top" class="back-to-top fs-5">
        <i data-feather="arrow-up" class="align-middle fea icon-sm icons"></i>
    </a>
    @livewireScripts
    <!-- Javascript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ asset('assets/main/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/main/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/main/js/feather.min.js') }}"></script>
    <script src="{{ asset('assets/main/js/plugins.init.js') }}"></script>
    <script src="{{ asset('assets/main/js/app.js') }}"></script>
    <script src="{{ asset('assets/main/js/typed.js') }}"></script>
    <script src="{{ asset('assets/main/js/typed.init.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'bottom-right',
            showConfirmButton: false,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        window.addEventListener('alert', ({
            detail: {
                type,
                message,
                timer
            }
        }) => {
            Toast.fire({
                icon: type,
                title: message,
                timer: timer
            })
        });
    </script>
    @stack('scripts')
</body>

</html>

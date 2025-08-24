<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'رستوران خفن')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- فونت وزیر -->
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Vazirmatn', sans-serif;
            background-color: #fdfcf7;
        }

        .navbar,
        footer {
            background-color: #1c1c1c;
        }

        .navbar-brand,
        .nav-link,
        footer p {
            font-weight: 600;
        }

        .nav-link {
            color: #fff !important;
        }

        .nav-link:hover {
            color: #ffc107 !important;
        }

        .btn-custom {
            background-color: #ffc107;
            color: #000;
            font-weight: bold;
        }

        .btn-custom:hover {
            background-color: #e0a800;
            color: #000;
        }
    </style>
</head>

<body>

    <!-- Navbar ثابت -->
    <nav class="navbar navbar-expand-lg fixed-top shadow">
        <div class="container">
            <a class="navbar-brand text-warning fw-bold" href="{{ url('/') }}">🍽️ رستوران خفن</a>
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/home') }}">خانه</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/menu') }}">منو</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">درباره ما</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">تماس</a></li>
                    <li class="nav-item">
                        @if (Auth::check())
                            <a class="nav-link" href="#">
                                <svg width="20px" height="20px" viewBox="0 0 32 32" data-name="Layer 1"
                                    id="Layer_1" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <style>
                                            .cls-1 {
                                                fill: #4d4d4d;
                                            }
                                        </style>
                                    </defs>

                                    <path class="cls-1"
                                        d="M22.82,20.55l-.63-.18c-1.06-.29-1.79-.51-1.91-1.75,2.83-3,2.79-5.67,2.73-8.47,0-.38,0-.76,0-1.15a7.1,7.1,0,0,0-7-7A7.1,7.1,0,0,0,9,9c0,.39,0,.77,0,1.15-.06,2.8-.1,5.45,2.73,8.47-.12,1.24-.85,1.46-1.91,1.75l-.63.18C5.61,21.74,2,25,2,29a1,1,0,0,0,2,0c0-3,3-5.61,5.82-6.55.16-.06.34-.1.52-.15A4.11,4.11,0,0,0,13.45,20a5.4,5.4,0,0,0,5.1,0,4.11,4.11,0,0,0,3.11,2.35c.18.05.36.09.52.15C25,23.39,28,26,28,29a1,1,0,0,0,2,0C30,25,26.39,21.74,22.82,20.55Zm-9.36-3C10.9,15,10.94,12.86,11,10.18,11,9.8,11,9.4,11,9A5,5,0,0,1,21,9c0,.4,0,.8,0,1.18,0,2.68.09,4.8-2.47,7.36A3.58,3.58,0,0,1,13.46,17.54Z" />
                                </svg>
                                {{ Auth::user()->name }}</a>
                        @else
                            <a class="nav-link" href="{{ Route('login') }}">
                                <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 499.1 499.1"
                                    style="enable-background:new 0 0 499.1 499.1; width: 20px ; height: 20px; background-color: #fdfcf7;" xml:space="preserve">
                                    <g><path d="M0,249.6c0,9.5,7.7,17.2,17.2,17.2h327.6l-63.9,63.8c-6.7,6.7-6.7,17.6,0,24.3c3.3,3.3,7.7,5,12.1,5s8.8-1.7,12.1-5
    l93.1-93.1c6.7-6.7,6.7-17.6,0-24.3l-93.1-93.1c-6.7-6.7-17.6-6.7-24.3,0c-6.7,6.7-6.7,17.6,0,24.3l63.8,63.8H17.2
    C7.7,232.5,0,240.1,0,249.6z" /><path d="M396.4,494.2c56.7,0,102.7-46.1,102.7-102.8V107.7C499.1,51,453,4.9,396.4,4.9H112.7C56,4.9,10,51,10,107.7V166
    c0,9.5,7.7,17.1,17.1,17.1c9.5,0,17.2-7.7,17.2-17.1v-58.3c0-37.7,30.7-68.5,68.4-68.5h283.7c37.7,0,68.4,30.7,68.4,68.5v283.7
    c0,37.7-30.7,68.5-68.4,68.5H112.7c-37.7,0-68.4-30.7-68.4-68.5v-57.6c0-9.5-7.7-17.2-17.2-17.2S10,324.3,10,333.8v57.6
    c0,56.7,46.1,102.8,102.7,102.8H396.4L396.4,494.2z" />
                                            </g> </svg>
                                ورود</a>
                        @endif

                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <!-- فاصله تا هدر -->
    <div class="pt-5 mt-4">
        @yield('content')

    </div>

    <!-- Footer -->
    <!-- Contact -->

    <footer class="text-white text-center py-3 mt-5">
        <p class="mb-0">© 2025 رستوران خفن | طراحی توسط علیرضا</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

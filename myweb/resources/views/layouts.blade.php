<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Portfolio</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">
</head>

<body>

    <div class="background"></div>

    <!-- PUSAT UTAMA: Pembungkus ini yang menjaga posisi semuanya di tengah -->
    <div class="portfolio-wrapper">

        <!-- Tabs Navigasi -->
        <div class="folder-tabs">
            <a href="/" class="tab {{ request()->is('/') ? 'active' : '' }}">HOME</a>
            <a href="/about" class="tab {{ request()->is('about*') ? 'active' : '' }}">ABOUT</a>
            <a href="/works" class="tab {{ request()->is('works*') ? 'active' : '' }}">WORK</a>
            <a href="/contact" class="tab {{ request()->is('contact*') ? 'active' : '' }}">CONTACT</a>
        </div>

        <!-- Kotak Konten -->
        <div class="folder-content">
            @yield('content')
        </div>

    </div>

    <script src="{{ asset('js/transition.js') }}"></script>

</body>

</html>
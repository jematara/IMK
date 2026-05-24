@extends('layouts')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">

<div class="work-container">
    
    <!-- Kotak Alert Pemberitahuan Atas -->
    <div class="work-alert">
        <p>Accepting work offers via my <a href="mailto:clusterugs@gmail.com">work email</a>. <br>
        I do illustration, animation, web design, and web/app development.</p>
    </div>

    <!-- Bagian Tools -->
    <section class="work-section">
        <h2>TOOLS</h2>
        <div class="badge-group">
            <span class="badge">Clip Studio Paint</span>
            <span class="badge">ibisPaint X</span>
            <span class="badge">Blender</span>
            <span class="badge">Figma</span>
            <span class="badge">OpenToonz</span>
        </div>
    </section>

    <!-- Bagian Development -->
    <section class="work-section">
        <h2>DEVELOPMENT</h2>
        <div class="badge-group">
            <span class="badge">C++</span>
            <span class="badge">C</span>
            <span class="badge">JavaScript</span>
            <span class="badge">HTML/CSS</span>
            <span class="badge">Next.js</span>
            <span class="badge">Laravel's Blade</span>
        </div>
    </section>

    <!-- Bagian Galeri Ilustrasi -->
    <section class="work-section">
        <h2>Illustration</h2>
        <div class="illustration-grid">
            <!-- Ganti src dengan path foto portfolio Anda -->
            <div class="art-card"><a href="https://x.com/poisconer/status/2045697248538001581?s=20" target="_blank"><img src="{{ asset('images/joker.jpeg') }}" alt="Art 1"></a></div>
            <div class="art-card"><a href="https://x.com/poisconer/status/2045733460007166410?s=20" target="_blank"><img src="{{ asset('images/ritsu.jpeg') }}" alt="Art 2"></a></div>
            <div class="art-card"><a href="https://x.com/poisconer/status/2051251146174689407?s=20" target="_blank"><img src="{{ asset('images/IMG_6178.jpg.jpeg') }}" alt="Art 3"></a></div>
            <div class="art-card"><a href="https://x.com/poisconer/status/2049490489662218593?s=20" target="_blank"><img src="{{ asset('images/image.png') }}" alt="Art 4"></a></div>
            <div class="art-card"><a href="https://x.com/poisconer/status/2044221118261961172?s=20" target="_blank"><img src="{{ asset('images/silver.png') }}" alt="Art 5"></a></div>
            <div class="art-card"><a href="https://x.com/poisconer/status/2044197645808480324?s=20" target="_blank"><img src="{{ asset('images/abby.png') }}" alt="Art 6"></a></div>
        </div>
        <a href="https://x.com/poisconer" class="see-more" target="_blank">See more on <span>Twitter</span></a>
    </section>

</div>

@endsection
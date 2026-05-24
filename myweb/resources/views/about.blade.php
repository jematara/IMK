@extends('layouts') <!-- Sesuaikan dengan nama file layout utama Anda -->

@section('content')
<!-- Memuat Google Fonts khusus untuk halaman ini -->
<link href="https://googleapis.com" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet">

<!-- Memuat file CSS eksternal -->
<link rel="stylesheet" href="{{ asset('css/about.css') }}">

<div class="about-page-wrapper">

    <!-- Container Utama Card -->
    <div class="about-container">

        <!-- Kartu Konten Utama -->
        <div class="main-card">
            
            <!-- Foto Profil Bulat -->
            <div class="profile-avatar">
                <img src="{{ asset('images/about.PNG') }}" alt="Jay">
            </div>

            <!-- Nama -->
            <h1 class="profile-name">Jay</h1>

            <!-- Isi Teks Deskripsi -->
            <div class="description-text">
                <p>hi! i'm an illustrator, animator, and web developer. i've worked on things like :</p>
                
                <ul>
                    <li>creating digital illustrations and simple animations</li>
                    <li>building small web projects and front-end interfaces</li>
                    <li>designing basic layouts and wireframes</li>
                </ul>

                <p>i enjoy mixing creativity with tech, and i'm always learning new tools to improve my work.</p>
                
                <p>interested in working with me? feel free to reach out! :) you can find me on :</p>

                <!-- Link Sosial Media -->
                <ul class="social-links">
                    <li><a href="https://x.com/poisconer" target="_blank">Twitter</a></li>
                    <li><a href="https://www.youtube.com/@jasmineputeriaz" target="_blank">YouTube</a></li>
                    <li><a href="https://www.instagram.com/sandjyakala?igsh=cWo4ZnNxbXI3M2Ry&utm_source=qr" target="_blank">Instagram</a></li>
                </ul>
            </div>

        </div>
    </div>
</div>
@endsection
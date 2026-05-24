@extends('layouts')

@section('content')

<!-- Slider Gambar Otomatis -->
<div class="slider-container">
    <div class="slider-track">
        <!-- Ganti path gambar sesuai dengan aset gambar ilustrasi/animasi Anda -->
        <div class="slide"><img src="{{ asset('images/Anaxa.PNG') }}" alt="Slide 1"></div>
        <div class="slide"><img src="{{ asset('images/Makoto & Orpheus.PNG') }}" alt="Slide 2"></div>
        <div class="slide"><img src="{{ asset('images/IMG_61781.jpg.jpeg') }}" alt="Slide 3"></div>
        <div class="slide"><img src="{{ asset('images/illust1.jpg.jpeg') }}" alt="Slide 4"></div>
        <!-- Duplikat gambar pertama di akhir untuk efek transisi mulus/looping -->
        <div class="slide"><img src="{{ asset('images/Anaxa.PNG') }}" alt="Slide 1"></div>
    </div>
</div>

<h1>Hi! Welcome to my page</h1>

<div class="home-link">
    <p>
        My homepage is where I show off what I do as an illustrator, animator, and developer. You can scroll through my works to see what I’ve made and you can contact me <a href="/contact">here</a> if you want to reach out or work together!
    </p>
    <br>
    <p>Have fun lurking around!</p>
</div>

@endsection
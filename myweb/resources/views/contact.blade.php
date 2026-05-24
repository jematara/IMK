@extends('layouts')

@section('content')

<div class="contact-container">
    
    <!-- Ilustrasi Karakter Utama -->
    <div class="contact-illustration">
        <!-- Ganti src dengan path gambar ilustrasi Anda -->
        <img src="{{ asset('images/home.PNG') }}" alt="Contact Illustration">
    </div>

    <!-- Teks Deskripsi -->
    <div class="contact-info">
        <p>email me at : <a href="mailto:clusterugs@gmail.com" class="email-highlight" target="_blank">hi@poiscon.com</a></p>
        <p class="sub-text">or press the button bellow to open your mail app!</p>
    </div>

    <!-- Tombol Kirim Email -->
    <div class="contact-action">
        <a href="mailto:clusterugs@gmail.com" class="btn-email" target="_blank">send me an email!</a>
    </div>

</div>

@endsection
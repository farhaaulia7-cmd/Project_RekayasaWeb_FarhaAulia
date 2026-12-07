@extends('layouts.app')
@section('content')

<section class="home">
    <div class="home-box">
        <h1>Welcome to Skincare Korea</h1>
        <p>
            Selamat datang di Skincare Korea.
            Temukan berbagai produk skincare untuk
            merawat kesehatan dan kecantikan kulitmu.
        </p>
        <a href="{{ route('gallery') }}" class="btn-primary"> Lihat Produk </a>
    </div>
</section>
@endsection
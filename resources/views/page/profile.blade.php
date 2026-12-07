@extends('layouts.app')
@section('content')

<section class="profile">
    <h1>Company Profile</h1>

    @if ($profile)
        <div class="profile-box">
            <h2>{{ $profile->nama_toko }}</h2>
            <p>{{ $profile->deskripsi }}</p>
            
            <div class="profile-info">
                <p><strong>Alamat :</strong> {{ $profile->alamat }}</p>
                <p><strong>Email :</strong> {{ $profile->email }}</p>
                <p><strong>Telepon :</strong> {{ $profile->telepon }}</p>
                <p><strong>Instagram :</strong> {{ $profile->instagram }}</p>
            </div>
        </div>
    @else
        <div class="profile-empty">
            <p>Data profile belum tersedia.</p>
        </div>
    @endif
</section>
@endsection
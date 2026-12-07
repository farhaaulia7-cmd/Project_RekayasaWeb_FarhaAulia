@extends('admin.template')
@section('content')
    <div class="profile-admin">
        <div class="profile-header">
            <h2>Data Profile</h2>
            <a href="{{ route('admin.profile.edit') }}" class="btn-edit-profile">Edit Profile</a>
        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="profile-table">
            <tr>
                <th>Nama Toko</th>
                <td>{{ $profile->nama_toko }}</td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ $profile->deskripsi }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $profile->alamat }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $profile->email }}</td>
            </tr>
            <tr>
                <th>Telepon</th>
                <td>{{ $profile->telepon }}</td>
            </tr>
            <tr>
                <th>Instagram</th>
                <td>{{ $profile->instagram }}</td>
            </tr>
        </table>
    </div>
@endsection
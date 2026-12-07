@extends('admin.template')
@section('content')
    <div class="form-profile">
        <h2>Edit Profile</h2>

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Toko</label>
                <input type="text" name="nama_toko" value="{{ old('nama_toko', $profile->nama_toko) }}" required>
                @error('nama_toko')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="5" required>{{ old('deskripsi', $profile->deskripsi) }}</textarea>
                @error('deskripsi')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="3" required>{{ old('alamat', $profile->alamat) }}</textarea>
                @error('alamat')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $profile->email) }}" required>
                @error('email')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Telepon</label>
                <input type="tel" name="telepon" value="{{ old('telepon', $profile->telepon) }}" required>
                @error('telepon')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Instagram</label>
                <input type="text" name="instagram" value="{{ old('instagram', $profile->instagram) }}" required>
                @error('instagram')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-action">
                <button type="submit" class="btn-simpan">Update</button>
                <a href="{{ route('admin.profile.index') }}" class="btn-kembali">Kembali</a>
            </div>
        </form>
    </div>
@endsection
@extends('admin.template')
@section('content')

<div class="form-gallery">
    <h2>Edit Data Gallery</h2>
    <form action="{{ route('admin.gallery.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="nama">Nama Produk</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $produk->nama) }}" required>

            @error('nama')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Gambar Sebelumnya</label>
            <img src="{{ asset('images/' . $produk->gambar) }}" alt="{{ $produk->nama }}"
                 class="gambar-edit">
        </div>

        <div class="form-group">
            <label for="gambar">Ganti Gambar Produk</label>

            <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
            <small class="gambar-info">Kosongkan jika tidak ingin mengganti gambar.</small>

            @error('gambar')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>

            @error('deskripsi')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="harga">Harga Produk</label>
            <input type="number" id="harga" name="harga" value="{{ old('harga', $produk->harga) }}" min="0" step="0.01" required>

            @error('harga')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-action">
            <button type="submit" class="btn-simpan">Update</button>

            <a href="{{ route('admin.gallery.index') }}" class="btn-kembali">Kembali</a>
        </div>
    </form>
</div>
@endsection
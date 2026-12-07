@extends('admin.template')
@section('content')
    <div class="form-gallery">
        <h2>Tambah Data Gallery</h2>
        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="nama">Nama Produk</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama produk" required>
                @error('nama')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="gambar">Gambar Produk</label>
                <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" required>
                @error('gambar')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="5" placeholder="Masukkan deskripsi produk" required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="harga">Harga Produk</label>
                <input type="number" id="harga" name="harga" value="{{ old('harga') }}" placeholder="Masukkan harga produk" min="0" step="1" required>
                @error('harga')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-action">
                <button type="submit" class="btn-simpan">Simpan</button>
                <a href="{{ route('admin.gallery.index') }}" class="btn-kembali">Kembali</a>
            </div>
        </form>
    </div>
@endsection
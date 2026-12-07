@extends('admin.template')

@section('content')
    <div class="gallery-admin">
        <div class="gallery-header">
            <h2>Data Gallery</h2>

            <div class="gallery-action">
                <a href="{{ route('admin.gallery.create') }}" class="btn-tambah">Tambah Data</a>
                <a href="{{ route('admin.gallery.pdf') }}" class="btn-pdf">Export PDF</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="gallery-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($produk as $item)
                    <tr>
                        <td>{{ $produk->firstItem() + $loop->index }}</td>
                        <td>
                            <img src="{{ asset('images/' . $item->gambar) }}" alt="{{ $item->nama }}" class="gambar-produk">
                        </td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            <div class="table-action">
                                <a href="{{ route('admin.gallery.edit', $item->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada data Gallery.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($produk->hasPages())
            <div class="pagination">
                @for ($i = 1; $i <= $produk->lastPage(); $i++)
                    <a href="{{ $produk->url($i) }}" class="page-link">{{ $i }}</a>
                @endfor
            </div>
        @endif
    </div>
@endsection
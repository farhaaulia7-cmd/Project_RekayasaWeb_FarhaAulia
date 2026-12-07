@extends('layouts.app')
@section('content')
    <section class="gallery">
        <h1>Gallery Produk</h1>
        <p class="gallery-description">Temukan berbagai koleksi produk Skincare Korea.</p>

        <div class="gallery-container">
            @forelse ($produk as $item)
                <div class="gallery-card">
                    <img src="{{ asset('images/' . $item->gambar) }}" alt="{{ $item->nama }}">
                    <h2>{{ $item->nama }}</h2>
                    <p>{{ $item->deskripsi }}</p>
                    <h3>Rp {{ number_format($item->harga, 0, ',', '.') }}</h3>
                </div>
            @empty
                <div class="gallery-empty">
                    <p>Belum ada produk yang tersedia.</p>
                </div>
            @endforelse
        </div>

        @if ($produk->hasPages())
            <div class="pagination">
                @for ($i = 1; $i <= $produk->lastPage(); $i++)
                    <a href="{{ $produk->url($i) }}" class="page-link">{{ $i }}</a>
                @endfor
            </div>
        @endif
    </section>
@endsection
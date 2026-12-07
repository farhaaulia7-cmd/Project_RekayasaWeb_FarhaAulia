<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Gallery;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminGalleryController extends Controller
{
    public function index() {
        $produk = Gallery::orderBy('id', 'desc')->paginate(5);

        return view('admin.gallery.index', compact('produk'));
    }

    public function create() {
        return view('admin.gallery.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0|max:9999999999.99',
        ]);

        $gambar = $request->file('gambar');

        $namaGambar = Str::uuid() . '.' . $gambar->extension();

        $gambar->move(public_path('images'), $namaGambar);

        Gallery::create([
            'nama' => $request->nama,
            'gambar' => $namaGambar,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Data Gallery berhasil ditambahkan!');
    }

    public function edit($id) {
        $produk = Gallery::findOrFail($id);

        return view('admin.gallery.edit', compact('produk'));
    }

    public function update(Request $request, $id) {
        $produk = Gallery::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0|max:9999999999.99',
        ]);

        $namaGambar = $produk->gambar;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar');

            $namaGambar = Str::uuid() . '.' . $gambar->extension();

            $gambar->move(public_path('images'), $namaGambar);
        }

        $produk->update([
            'nama' => $request->nama,
            'gambar' => $namaGambar,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Data Gallery berhasil diubah!');
    }

    public function destroy($id) {
        $produk = Gallery::findOrFail($id);

        $produk->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Data Gallery berhasil dihapus!');
    }

    public function pdf() {
    $produk = Gallery::orderBy('id', 'asc')->get();
    $pdf = Pdf::loadView('admin.gallery.pdf', compact('produk'));
    $pdf->setPaper('a4', 'landscape');

    return $pdf->download('laporan-gallery-skincare.pdf');
    }
}
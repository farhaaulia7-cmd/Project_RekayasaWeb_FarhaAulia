<?php

namespace App\Http\Controllers;

use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index() {
        $produk = Gallery::orderBy('id', 'asc')->paginate(3);

        return view('page.gallery', compact('produk'));
    }
}
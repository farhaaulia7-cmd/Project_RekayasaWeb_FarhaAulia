<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;

class AdminProfileController extends Controller
{
    public function index() {
        $profile = Profile::firstOrFail();

        return view('admin.profile.index', compact('profile'));
    }

    public function edit() {
        $profile = Profile::firstOrFail();

        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $request) {
        $profile = Profile::firstOrFail();
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:20',
            'instagram' => 'required|string|max:255',
        ]);

        $profile->update([
            'nama_toko' => $request->nama_toko,
            'deskripsi' => $request->deskripsi,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'instagram' => $request->instagram,
        ]);

        return redirect()->route('admin.profile.index')
            ->with('success', 'Data Profile berhasil diubah!');
     }
}
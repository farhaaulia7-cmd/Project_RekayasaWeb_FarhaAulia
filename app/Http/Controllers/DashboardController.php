<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Profile;
use App\Models\User;

class DashboardController extends Controller
{
    public function index() {
        $jumlahGallery = Gallery::count();
        $jumlahProfile = Profile::count();
        $jumlahAdmin = User::count();

        return view('admin.home', compact(
            'jumlahGallery',
            'jumlahProfile',
            'jumlahAdmin'
        ));
    }
}
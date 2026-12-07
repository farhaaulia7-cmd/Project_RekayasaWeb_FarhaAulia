<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profiles';
    protected $fillable = [
        'nama_toko',
        'deskripsi',
        'alamat',
        'email',
        'telepon',
        'instagram'
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bk extends Model
{
    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal',
    ];
}

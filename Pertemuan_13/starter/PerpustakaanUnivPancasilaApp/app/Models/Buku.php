<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'isbn',
        'nama_penulis',
        'title',
        'jumlah_eksamplar',
    ];

    protected $casts = [
        'jumlah_eksamplar' => 'integer'
    ];
}

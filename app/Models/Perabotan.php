<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perabotan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'jumlah',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    use HasFactory;

    protected $table = 'foods';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'gambar',
        'nama',
        'kategori',
        'harga',
        'stok',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
    ];
}

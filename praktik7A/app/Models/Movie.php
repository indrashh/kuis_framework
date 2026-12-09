<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Movie extends Model
{
    use HasFactory;
    protected $fillable = [
        'poster',
        'judul',
        'sutradara',
        'durasi',
        'sinopsis'
    ];

    public function getDurasiFormattedAttribute(): string
    {
        [$hours, $minutes] = array_pad(explode(':', (string) $this->durasi), 2, '0');
        return str_pad((string) (int) $hours, 2, '0', STR_PAD_LEFT)
            . ':'
            . str_pad((string) (int) $minutes, 2, '0', STR_PAD_LEFT);
    }
}

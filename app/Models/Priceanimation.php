<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Priceanimation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('nama_paket', 'like', '%'.$query.'%')
        ->orWhere('harga', 'like', '%'.$query.'%')
        ->orWhere('per', 'like', '%'.$query.'%');
    }
}

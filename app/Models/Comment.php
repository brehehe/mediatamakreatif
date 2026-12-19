<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('email', 'like', '%'.$query.'%')
        ->orWhere('nama', 'like', '%'.$query.'%')
        ->orWhere('pesan', 'like', '%'.$query.'%')
        ->orWhere('subject', 'like', '%'.$query.'%');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('nama_depan', 'like', '%' . $query . '%')
            ->orWhere('nama_belakang', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', '%' . $query . '%')
            ->orWhere('alamat', 'like', '%' . $query . '%')
            ->orWhere('no_hp', 'like', '%' . $query . '%')
            ->orWhere('provinsi', 'like', '%' . $query . '%')
            ->orWhere('kota', 'like', '%' . $query . '%')
            ->orWhere('kelurahan', 'like', '%' . $query . '%')
            ->orWhere('kecamatan', 'like', '%' . $query . '%')
            ->orWhere('layanan', 'like', '%' . $query . '%');
    }
}

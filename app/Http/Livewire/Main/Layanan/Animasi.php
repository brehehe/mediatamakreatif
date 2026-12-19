<?php

namespace App\Http\Livewire\Main\Layanan;

use App\Models\Animation;
use App\Models\Detailanimation;
use App\Models\Priceanimation;
use App\Models\Typeanimation;
use Livewire\Component;

class Animasi extends Component
{
    public function render()
    {
        return view(
            'livewire.main.layanan.animasi',
            [
                'animasi'           => Animation::find(1),
                'macam'             => Typeanimation::all(),
                'harga'             => Priceanimation::all(),
                'detail'            => Detailanimation::all(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

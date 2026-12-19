<?php

namespace App\Http\Livewire\Main\Layanan;

use App\Models\Video as Videos;
use App\Models\Detailvideo as ModelsDetailvideo;
use App\Models\Pricevideo;
use App\Models\Typevideo;
use Livewire\Component;

class Video extends Component
{
    public function render()
    {
        return view(
            'livewire.main.layanan.video',
            [
                'video'         => Videos::find(1),
                'macam'         => Typevideo::all(),
                'harga'         => Pricevideo::all(),
                'detail'        => ModelsDetailvideo::all(),
            ]
        )
            ->extends('layouts.main.app')   
            ->section('content');
    }
}

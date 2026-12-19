<?php

namespace App\Http\Livewire\Main\Layanan;

use App\Models\Detailweb;
use App\Models\Priceweb;
use App\Models\Typeweb;
use App\Models\Web;
use Livewire\Component;

class Website extends Component
{
    public function view()
    {
        # code...
    }

    public function render()
    {
        return view(
            'livewire.main.layanan.website',
            [
                'web'       => Web::find(1),
                'macam'     => Typeweb::all(),
                'harga'     => Priceweb::all(),
                'detail'    => Detailweb::all(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

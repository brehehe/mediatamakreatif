<?php

namespace App\Http\Livewire\Main\Layanan;

use App\Models\Detailgraphic;
use App\Models\Graphic;
use App\Models\Pricegraphic;
use App\Models\Typegraphic;
use Livewire\Component;
use Livewire\WithPagination;

class Grafis extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        return view(
            'livewire.main.layanan.grafis',
            [
                'grafis'            => Graphic::find(1),
                'macam'             => Typegraphic::paginate(6),
                'harga'             => Pricegraphic::all(),
                'detail'            => Detailgraphic::all(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

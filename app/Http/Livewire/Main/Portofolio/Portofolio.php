<?php

namespace App\Http\Livewire\Main\Portofolio;

use App\Models\Category;
use App\Models\Portfolio;
use Livewire\Component;

class Portofolio extends Component
{
    public function render()
    {
        return view('livewire.main.portofolio.portofolio',
            [
                'kategori'  => Category::all(),
                'portfolio' => Portfolio::paginate(9)
            ]
        )
        ->extends('layouts.main.app')
        ->section('content');
    }
}

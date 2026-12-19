<?php

namespace App\Http\Livewire\Main\Tentang;

use Livewire\Component;

class Tentang extends Component
{
    public function render()
    {
        return view('livewire.main.tentang.tentang')
        ->extends('layouts.main.app')
        ->section('content');
    }
}

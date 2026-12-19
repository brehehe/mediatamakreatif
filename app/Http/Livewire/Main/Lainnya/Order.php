<?php

namespace App\Http\Livewire\Main\Lainnya;

use Livewire\Component;

class Order extends Component
{
    public function render()
    {
        return view('livewire.main.lainnya.order')
        ->extends('layouts.main.app')
        ->section('content');
    }
}

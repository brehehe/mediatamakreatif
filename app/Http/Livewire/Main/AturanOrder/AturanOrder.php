<?php

namespace App\Http\Livewire\Main\AturanOrder;

use App\Models\Detailrule;
use App\Models\Rule;
use Livewire\Component;

class AturanOrder extends Component
{
    public function render()
    {
        return view(
            'livewire.main.aturan-order.aturan-order',
            [
                'aturan'        => Rule::orderBy('id','asc')->get(),
                'detailaturan'  => Detailrule::orderBy('id','asc')->get()
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

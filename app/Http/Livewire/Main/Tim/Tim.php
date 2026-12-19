<?php

namespace App\Http\Livewire\Main\Tim;

use App\Models\Team;
use Livewire\Component;

class Tim extends Component
{
    public function render()
    {
        return view(
            'livewire.main.tim.tim',
            [
                'teams' => Team::all(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

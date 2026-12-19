<?php

namespace App\Http\Livewire\Main\MediatamaGroup;

use App\Models\Group;
use Livewire\Component;

class MediatamaGroup extends Component
{
    public function render()
    {
        return view('livewire.main.mediatama-group.mediatama-group',
            [
                'group' => Group::all(),
            ]
        )
        ->extends('layouts.main.app')
        ->section('content');
    }
}

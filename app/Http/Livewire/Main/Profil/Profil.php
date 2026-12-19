<?php

namespace App\Http\Livewire\Main\Profil;

use App\Models\Profile;
use Livewire\Component;

class Profil extends Component
{
    public function render()
    {
        return view(
            'livewire.main.profil.profil',
            [
                'profile' => Profile::find(1)
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

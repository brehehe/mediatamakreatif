<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\Configuration;
use App\Models\Social;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        return view(
            'livewire.main.components.footer',
            [
                'konfigurasi'   => Configuration::first(),
                'sosial'        => Social::get(),
            ]
        );
    }
}

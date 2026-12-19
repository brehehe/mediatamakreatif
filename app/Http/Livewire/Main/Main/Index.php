<?php

namespace App\Http\Livewire\Main\Main;

use App\Models\Configuration;
use App\Models\Detial_service;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Solution;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view(
            'livewire.main.main.index',
            [
                'faqs'                  => Faq::offset(0)->limit(5)->get(),
                'solusi'                => Solution::all(),
                'layanan'               => Service::all(),
                'detaillayanan'         => Detial_service::orderBy('id', 'desc')->get(),
                'konfigurasi'           => Configuration::first(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

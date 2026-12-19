<?php

namespace App\Http\Livewire\Main\Faq;

use App\Models\Faq as ModelsFaq;
use Livewire\Component;

use function GuzzleHttp\Promise\all;

class Faq extends Component
{
    public function render()
    {
        return view(
            'livewire.main.faq.faq',
            [
                'faqs' => ModelsFaq::all()
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

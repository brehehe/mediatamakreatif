<?php

namespace App\Http\Livewire\Admin\Profil;

use App\Models\Profile;
use Livewire\Component;

class Profil extends Component
{
    public $type, $result;

    public function mount($type)
    {
        $this->type   = $type;
        $this->result = Profile::find(1);

        $this->nama_perusahaan  = $this->result->nama_perusahaan;
        $this->nama_singkatan   = $this->result->nama_singkatan;
        $this->link             = $this->result->link;
        $this->lokasi           = $this->result->lokasi;
        $this->map              = $this->result->map;
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.profil.profil')
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

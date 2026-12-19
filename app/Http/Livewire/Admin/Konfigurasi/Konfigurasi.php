<?php

namespace App\Http\Livewire\Admin\Konfigurasi;

use App\Models\Configuration;
use Livewire\Component;

class Konfigurasi extends Component
{
    public $alamat, $no_telp, $email, $maps, $embed, $deskripsi;

    public function mount()
    {
        $result             = Configuration::find(1);
        $this->alamat       = $result->alamat;
        $this->no_telp      = $result->no_telp;
        $this->email        = $result->email;
        $this->maps         = $result->maps;
        $this->embed        = $result->embed;
        $this->deskripsi    = $result->deskripsi;
    }

    public function submit()
    {
        $this->validate([
            'alamat'        => 'required',
            'no_telp'       => 'required',
            'email'         => 'required',
            'maps'          => 'required',
            'embed'         => 'required',
            'deskripsi'     => 'required',
        ]);

        Configuration::updateOrCreate([
            'id' => 1,
        ],
        [
            'alamat'        => $this->alamat,
            'no_telp'       => $this->no_telp,
            'email'         => $this->email,
            'maps'          => $this->maps,
            'embed'         => $this->embed,
            'deskripsi'     => $this->deskripsi,
        ]);

        $this->dispatchBrowserEvent('alert', [
            'timer'         => 3000,
            'type'          => 'success',
            'message'       => "Konfigurasi Telah Diperbarui !"
        ]);
    }

    public function render()
    {
        return view('livewire.admin.konfigurasi.konfigurasi')
        ->extends('layouts.admin.app')
        ->section('content');
    }
}

<?php

namespace App\Http\Livewire\Admin\Animasi;

use App\Models\Animation;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public $type, $result, $deskripsi, $judul, $foto, $preview_foto, $nama_perusahaan, $nama_singkatan, $link, $lokasi, $map;

    public function mount($type)
    {
        $this->type = $type;
        $this->result = Animation::find(1);

        if ($this->result) {

            if ($this->type == 'animasi') {

                $this->preview_foto         = $this->result->foto;
                $this->deskripsi            = $this->result->deskripsi;
                $this->judul                = $this->result->judul;
            } elseif ($this->type == 'deskripsi') {

                $this->nama_perusahaan  = $this->result->nama_perusahaan;
                $this->nama_singkatan   = $this->result->nama_singkatan;
                $this->link             = $this->result->link;
                $this->lokasi           = $this->result->lokasi;
                $this->map              = $this->result->map;
            }
        }
    }

    public function changemount($type)
    {
        return redirect("/admin/animasi/$type");
    }

    public function render()
    {
        return view('livewire.admin.animasi.edit')
            ->extends('layouts.admin.app')
            ->section('content');
    }

    public function submit()
    {
        $this->validate([
            'foto'                  => 'nullable|image',
            'deskripsi'             => 'nullable',
            'judul'             => 'nullable',
        ]);

        if ($this->foto) $filepath_1 = $this->foto->store('upload');

        Animation::updateOrCreate(
            [
                'id' => 1,
            ],
            [
                'judul'                  => $this->judul != null ? $this->judul : ($this->result != null ? $this->result->judul : null),
                'deskripsi'              => $this->deskripsi != null ? $this->deskripsi : ($this->result != null ? $this->result->deskripsi : null),
                'foto'                   => $this->foto != null ? $filepath_1 : ($this->result != null ? $this->result->foto : null),
            ]
        );

        session()->flash('message', 'Data Telah Diperbarui.');
        session()->flash('color', 'success');

        return redirect()->to("/admin/animasi/$this->type");
    }
}

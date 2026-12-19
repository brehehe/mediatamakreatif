<?php

namespace App\Http\Livewire\Admin\Profil;

use App\Models\Profile;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public $type, $result, $about, $foto, $preview_foto, $nama_perusahaan, $nama_singkatan, $link, $lokasi, $map;

    public function mount($type)
    {
        $this->type = $type;
        $this->result = Profile::find(1);

        if($this->result) {

            if($this->type == 'profil') {

                $this->preview_foto     = $this->result->foto;
                $this->about            = $this->result->about;

            } elseif($this->type == 'deskripsi') {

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
        return redirect("/admin/profil/$type");
    }

    public function render()
    {
        return view('livewire.admin.profil.edit')
        ->extends('layouts.admin.app')
        ->section('content');
    }

    public function submit()
    {
        $this->validate([
            'foto'              => 'nullable|image',
            'about'             => 'nullable',
            'nama_perusahaan'   => 'nullable',
            'nama_singkatan'    => 'nullable',
            'link'              => 'nullable',
            'lokasi'            => 'nullable',
            'map'              => 'nullable',
        ]);

        if($this->foto) $filepath_1 = $this->foto->store('upload');

        Profile::updateOrCreate([
           'id' => 1,
        ],
        [
           'about'              => $this->about != null ? $this->about : ($this->result != null ? $this->result->about : null),
           'foto'               => $this->foto != null ? $filepath_1 : ($this->result != null ? $this->result->foto : null),
           'about'              => $this->about != null ? $this->about : ($this->result != null ? $this->result->about : null),
           'nama_perusahaan'    => $this->nama_perusahaan != null ? $this->nama_perusahaan : ($this->result != null ? $this->result->nama_perusahaan : null),
           'nama_singkatan'     => $this->nama_singkatan != null ? $this->nama_singkatan : ($this->result != null ? $this->result->nama_singkatan : null),
           'link'               => $this->link != null ? $this->link : ($this->result != null ? $this->result->link : null),
           'lokasi'             => $this->lokasi != null ? $this->lokasi : ($this->result != null ? $this->result->lokasi : null),
           'map'               => $this->map != null ? $this->map : ($this->result != null ? $this->result->map : null),
        ]);

        session()->flash('message', 'Data Telah Diperbarui.');
        session()->flash('color', 'success');

        return redirect()->to("/admin/profil/$this->type");
    }
}

<?php

namespace App\Http\Livewire\Admin\Tim;

use App\Models\Team;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Tim extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $nama, $foto, $foto_detail, $video = [], $foto_preview, $jabatan, $data_id;

    public $modal;

    public $perPage = 10, $search;

    public $type;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($type)
    {
        $this->type = $type;

        if(is_numeric($this->type)) {

            $result             = Team::find($type);
            $this->data_id      = $result->id;
            $this->nama        = $result->nama;
            $this->jabatan    = $result->jabatan;
            $this->foto_preview = $result->foto;

        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.tim.tim',
        [
            'servis' => Team::search($this->search)
                           ->orderBy('id', 'desc')
                           ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    protected $messages = [
        'nama.required'      => 'Harap Beri Judul !',
        'foto.required'       => 'Harap Beri Foto !',
    ];

    public function clear()
    {
        $this->reset(['data_id','nama','jabatan','foto','foto_preview']);
    }

    public function submit()
    {
        $this->validate([
            'nama'     => 'required',
            'foto'      => !is_numeric($this->type) ? 'required|image' : 'nullable|image',
            'jabatan' => 'required',
        ]);

        if($this->foto) $filepath = $this->foto->store('upload');

        $get_old = Team::find($this->data_id);

        Team::updateOrCreate([
            'id' => $this->data_id,
        ],
        [
            'nama'      => $this->nama,
            'foto'       => $this->foto != null ? $filepath : ($get_old->foto ? $get_old->foto : null),
            'jabatan'  => $this->jabatan,
        ]);

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Team Telah $message !"
        ]);

        if($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');

        }

    }

    public function delete($id)
    {
        $data = Team::find($id);
        File::delete(public_path('storage/'.$data->foto));
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Team Telah Dihapus !"
        ]);
    }

    // DetailGallery

    public function modal($type)
    {
        $this->modal = $type;
    }
}

<?php

namespace App\Http\Livewire\Admin\LayananKami;

use App\Models\Service;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class LayananKami extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $judul, $foto, $foto_detail, $video = [], $foto_preview, $deskripsi, $data_id;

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

            $result             = Service::find($type);
            $this->data_id      = $result->id;
            $this->judul        = $result->judul;
            $this->deskripsi    = $result->deskripsi;
            $this->foto_preview = $result->foto;

        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view('livewire.admin.layanan-kami.layanan-kami',
        [
            'servis' => Service::search($this->search)
                           ->orderBy('id', 'desc')
                           ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }

    protected $messages = [
        'judul.required'      => 'Harap Beri Judul !',
        'foto.required'       => 'Harap Beri Foto !',
    ];

    public function clear()
    {
        $this->reset(['data_id','judul','deskripsi','foto','foto_preview']);
    }

    public function submit()
    {
        $this->validate([
            'judul'     => 'required',
            'foto'      => !is_numeric($this->type) ? 'required|image' : 'nullable|image',
            'deskripsi' => 'required',
        ]);

        if($this->foto) $filepath = $this->foto->store('upload');

        $get_old = Service::find($this->data_id);

        Service::updateOrCreate([
            'id' => $this->data_id,
        ],
        [
            'slug'       => Str::slug($this->judul),
            'judul'      => $this->judul,
            'foto'       => $this->foto != null ? $filepath : ($get_old->foto ? $get_old->foto : null),
            'deskripsi'  => $this->deskripsi,
        ]);

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Layanan Kami Telah $message !"
        ]);

        if($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');

        }

    }

    public function delete($id)
    {
        $data = Service::find($id);
        File::delete(public_path('storage/'.$data->foto));
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Layanan Kami Telah Dihapus !"
        ]);
    }

    // DetailGallery

    public function modal($type)
    {
        $this->modal = $type;
    }
}

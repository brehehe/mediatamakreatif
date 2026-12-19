<?php

namespace App\Http\Livewire\Admin\Detaillayanan;

use App\Models\Detial_service;
use Livewire\Component;
use Livewire\WithPagination;

class Detaillayanan extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $judul_layanan, $deskripsi_layanan, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($id_layanan)
    {
        $this->id_layanan = $id_layanan;
    }

    public function clear()
    {
        $this->reset(['data_id', 'judul_layanan', 'deskripsi_layanan', 'data_id']);
    }

    protected $messages = [
        'judul_layanan.required'    => 'Harap Beri Judul !',
        'deskripsi_layanan.required'  => 'Harap Beri Deskripsi !',
    ];

    public function submit()
    {
        $this->validate([
            'judul_layanan'    => 'required',
            'deskripsi_layanan'  => 'required',
        ]);

        Detial_service::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'service_id'    => $this->id_layanan,
                'judul_layanan'         => $this->judul_layanan,
                'deskripsi_layanan'     => $this->deskripsi_layanan,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Detail Layanan Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result                 = Detial_service::find($id);
        $this->data_id          = $result->id;
        $this->judul_layanan            = $result->judul_layanan;
        $this->deskripsi_layanan        = $result->deskripsi_layanan;
    }

    public function delete($id)
    {
        $data = Detial_service::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Detail Layanan Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.detaillayanan.detaillayanan',
            [
                'faqs' => Detial_service::search($this->search)
                        ->where('service_id', $this->id_layanan)
                        ->orderBy('id', 'desc')
                        ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

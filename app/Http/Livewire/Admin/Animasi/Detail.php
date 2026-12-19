<?php

namespace App\Http\Livewire\Admin\Animasi;

use App\Models\Detailanimation;
use Livewire\Component;
use Livewire\WithPagination;

class Detail extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $deskripsi, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($type)
    {
        $this->type = $type;
    }

    public function clear()
    {
        $this->reset(['data_id', 'deskripsi', 'data_id']);
    }

    protected $messages = [
        'deskripsi.required'  => 'Harap Beri Deskripsi !',
    ];

    public function submit()
    {
        $this->validate([
            'deskripsi'  => 'required',
        ]);

        Detailanimation::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'priceanimation_id'       => $this->type,
                'deskripsi'         => $this->deskripsi,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Detail Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result                 = Detailanimation::find($id);
        $this->data_id          = $result->id;
        $this->deskripsi        = $result->deskripsi;
    }

    public function delete($id)
    {
        $data = Detailanimation::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Detail Animasi Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.animasi.detail',
            [
                'faqs' => Detailanimation::search($this->search)
                    ->where('priceanimation_id', $this->type)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

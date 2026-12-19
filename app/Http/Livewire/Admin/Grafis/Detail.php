<?php

namespace App\Http\Livewire\Admin\Grafis;

use App\Models\Detailgraphic;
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

        Detailgraphic::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'pricegraphic_id'       => $this->type,
                'deskripsi'             => $this->deskripsi,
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
        $result                 = Detailgraphic::find($id);
        $this->data_id          = $result->id;
        $this->deskripsi        = $result->deskripsi;
    }

    public function delete($id)
    {
        $data = Detailgraphic::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Detail Grafis Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.grafis.detail',
            [
                'faqs' => Detailgraphic::search($this->search)
                        ->where('pricegraphic_id', $this->type)
                        ->orderBy('id', 'desc')
                        ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

<?php

namespace App\Http\Livewire\Admin\DetailAturan;

use App\Models\Detailrule;
use Livewire\Component;
use Livewire\WithPagination;

class DetailAturan extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $deskripsi, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'deskripsi', 'data_id']);
    }

    protected $messages = [
        'deskripsi.required'    => 'Harap Beri Judul !',
    ];

    public function submit()
    {
        $this->validate([
            'deskripsi'    => 'required',
        ]);

        Detailrule::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'rule_id'      => $this->id_order,
                'deskripsi'    => $this->deskripsi,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Detail Aturan Order Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result         = Detailrule::find($id);
        $this->data_id  = $result->id;
        $this->deskripsi     = $result->deskripsi;
        $this->deskripsi   = $result->deskripsi;
    }

    public function delete($id)
    {
        $data = Detailrule::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Detail Aturan Order Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.detail-aturan.detail-aturan',
            [
                'detailrule' => Detailrule::search($this->search)
                    ->orderBy('id', 'desc')
                    ->where('rule_id', $this->id_order)
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }

    public function mount($id_order)
    {
        $this->id_order = $id_order;
    }
}

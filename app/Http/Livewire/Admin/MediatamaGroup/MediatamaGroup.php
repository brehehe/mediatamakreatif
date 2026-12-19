<?php

namespace App\Http\Livewire\Admin\MediatamaGroup;

use App\Models\Group;
use Livewire\Component;
use Livewire\WithPagination;

class MediatamaGroup extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $link, $judul, $deskripsi, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'link', 'judul', 'deskripsi', 'data_id']);
    }

    protected $messages = [
        'link.required'         => 'Harap Beri Link !',
        'judul.required'        => 'Harap Beri Judul !',
        'deskripsi.required'    => 'Harap Beri Deskripsi !',
    ];

    public function submit()
    {
        $this->validate([
            'link'      => 'nullable',
            'judul'     => 'required',
            'deskripsi' => 'required',
        ]);

        Group::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'link' => $this->link,
                'judul'    => $this->judul,
                'deskripsi'  => $this->deskripsi,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Meditama Group Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result         = Group::find($id);
        $this->data_id  = $result->id;
        $this->link  = $result->link;
        $this->judul     = $result->judul;
        $this->deskripsi   = $result->deskripsi;
    }

    public function delete($id)
    {
        $data = Group::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Meditama Group Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.mediatama-group.mediatama-group',
            [
                'group' => Group::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

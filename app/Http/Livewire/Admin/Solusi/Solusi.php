<?php

namespace App\Http\Livewire\Admin\Solusi;

use App\Models\Solution;
use Livewire\Component;
use Livewire\WithPagination;

class Solusi extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $icon, $judul, $deskripsi, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'icon', 'judul', 'deskripsi', 'data_id']);
    }

    protected $messages = [
        'icon.required' => 'Harap Beri Icon !',
        'judul.required'    => 'Harap Beri Judul !',
        'deskripsi.required'  => 'Harap Beri Deskripsi !',
    ];

    public function submit()
    {
        $this->validate([
            'icon' => 'nullable',
            'judul'    => 'required',
            'deskripsi'  => 'required',
        ]);

        Solution::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'icon' => $this->icon,
                'judul'    => $this->judul,
                'deskripsi'  => $this->deskripsi,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Solusi Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result         = Solution::find($id);
        $this->data_id  = $result->id;
        $this->judul     = $result->judul;
        $this->deskripsi   = $result->deskripsi;
    }

    public function delete($id)
    {
        $data = Solution::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Solusi Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.solusi.solusi',
            [
                'solusi' => Solution::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

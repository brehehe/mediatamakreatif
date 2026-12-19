<?php

namespace App\Http\Livewire\Admin\SosialMedia;

use Livewire\Component;
use App\Models\Social;
use Livewire\WithPagination;

class SosialMedia extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $icon, $link, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'icon', 'link', 'data_id']);
    }

    protected $messages = [
        'icon.required' => 'Harap Beri Icon !',
        'link.required'    => 'Harap Beri Link !',
    ];

    public function submit()
    {
        $this->validate([
            'icon' => 'required',
            'link'    => 'required',
        ]);

        Social::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'icon' => $this->icon,
                'link'    => $this->link,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Sosial Media Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result         = Social::find($id);
        $this->data_id  = $result->id;
        $this->link    = $result->link;
        $this->icon     = $result->icon;
    }

    public function delete($id)
    {
        $data = Social::find($id);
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
            'livewire.admin.sosial-media.sosial-media',
            [
                'sosial' => Social::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

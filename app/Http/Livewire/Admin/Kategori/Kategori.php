<?php

namespace App\Http\Livewire\Admin\Kategori;

use App\Models\Category;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithPagination;

class Kategori extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $kategori, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'kategori', 'data_id']);
    }

    protected $messages = [
        'kategori.required'    => 'Harap Beri Kategori !',
    ];

    public function submit()
    {
        $this->validate([
            'kategori'    => 'required',
        ]);

        Category::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'slug'          => Str::slug($this->kategori),
                'kategori'      => $this->kategori,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Kategori Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result         = Category::find($id);
        $this->data_id  = $result->id;
        $this->kategori     = $result->kategori;
    }

    public function delete($id)
    {
        $data = Category::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Kategori Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.kategori.kategori',
            [
                'aturan_order' => Category::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

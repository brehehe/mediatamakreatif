<?php

namespace App\Http\Livewire\Admin\AturanOrder;

use App\Models\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class AturanOrder extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $text, $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'text', 'data_id']);
    }

    protected $messages = [
        'text.required'    => 'Harap Beri Text !',
    ];

    public function submit()
    {
        $this->validate([
            'text'    => 'required',
        ]);

        Rule::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'text'    => $this->text,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Aturan Order Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result         = Rule::find($id);
        $this->data_id  = $result->id;
        $this->text     = $result->text;
    }

    public function delete($id)
    {
        $data = Rule::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Aturan Order Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.aturan-order.aturan-order',
            [
                'aturan_order' => Rule::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

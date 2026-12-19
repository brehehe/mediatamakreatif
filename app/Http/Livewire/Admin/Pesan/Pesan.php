<?php

namespace App\Http\Livewire\Admin\Pesan;

use App\Models\Customer;
use App\Models\Priceweb;
use Livewire\Component;
use Livewire\WithPagination;

class Pesan extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $layanan;
    public $perPage = 10, $search;
    public $modal;

    public function modal($type)
    {
        $this->modal    = $type;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['modal']);
    }

    public function delete_pesan($id)
    {
        $data = Customer::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Pesan Layanan Telah Dihapus !"
        ]);
    }

    public function render()
    {
        return view(
            'livewire.admin.pesan.pesan',
            [
                'customer' => Customer::search($this->search)
                    ->where('layanan', $this->layanan)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'pesanan' => Customer::where('id', $this->modal)
                    ->get(),
                'detailpesanan' => Priceweb::get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

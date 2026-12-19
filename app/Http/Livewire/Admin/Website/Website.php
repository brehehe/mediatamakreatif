<?php

namespace App\Http\Livewire\Admin\Website;

use App\Models\Customer;
use App\Models\Priceweb;
use App\Models\Typeweb;
use Livewire\Component;
use App\Models\Web;
use Livewire\WithPagination;

class Website extends Component
{
    use WithPagination;
    public $type, $result;

    public $data_id, $judul, $link, $nama_paket, $harga, $per, $jenis;

    public $perPage = 10, $search;

    public $modal;

    public $id_customer;

    public function mount($type)
    {
        $this->type   = $type;
        $this->result = Web::find(1);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'judul', 'link', 'jenis', 'nama_paket', 'per', 'harga', 'data_id']);
    }

    protected $messages = [
        'judul.required'    => 'Harap Beri Judul !',
        'link.required'  => 'Harap Beri Link !',
        'jenis.required'  => 'Harap Beri Jenis !',
        'nama_paket.required'  => 'Harap Beri Nama Paket !',
        'harga.required'  => 'Harap Beri Harga !',
        'per.required'  => 'Harap Beri Detail Bulan / Tahun !',
    ];

    // Macam

    public function submit()
    {
        $this->validate([
            'judul'     => 'required',
            'jenis'     => 'required',
            'link'      => 'required',
        ]);

        Typeweb::updateOrCreate(
            [
                'id'        => $this->data_id,
            ],
            [
                'judul'     => $this->judul,
                'jenis'     => $this->jenis,
                'link'      => $this->link,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Macam Website Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result         = Typeweb::find($id);
        $this->data_id  = $result->id;
        $this->judul    = $result->judul;
        $this->jenis    = $result->jenis;
        $this->link     = $result->link;
    }

    public function delete($id)
    {
        $data = Typeweb::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Macam Website Telah Dihapus !"
        ]);
    }

    // Harga

    public function submit_paket()
    {
        $this->validate([
            'nama_paket'  => 'required',
            'harga'  => 'required',
            'per'  => 'required',
        ]);

        Priceweb::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'nama_paket'  => $this->nama_paket,
                'harga'  => $this->harga,
                'per'  => $this->per,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Nama Paket Website Telah $message !"
        ]);

        $this->clear();
    }

    public function edit_paket($id)
    {
        $result         = Priceweb::find($id);
        $this->data_id  = $result->id;
        $this->nama_paket     = $result->nama_paket;
        $this->harga     = $result->harga;
        $this->per     = $result->per;
    }

    public function delete_paket($id)
    {
        $data = Priceweb::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Nama Paket Website Telah Dihapus !"
        ]);
    }

    public function delete_pesan($id)
    {
        $data = Customer::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Pesan Layanan Website Telah Dihapus !"
        ]);
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function modal($type)
    {
        $this->modal    = $type;
    }

    public function render()
    {
        return view(
            'livewire.admin.website.website',
            [
                'macam' => Typeweb::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'price' => Priceweb::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'pesan' => Customer::search($this->search)
                    ->where('layanan', 'website')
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

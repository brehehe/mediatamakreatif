<?php

namespace App\Http\Livewire\Admin\Grafis;

use App\Models\Customer;
use Livewire\Component;
use App\Models\Graphic;
use App\Models\Pricegraphic;
use App\Models\Typegraphic;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use File;

class Grafis extends Component
{
    use WithPagination, WithFileUploads;
    public $type, $result;

    public $data_id, $foto, $nama_paket, $harga, $per, $foto_preview;

    public $perPage = 10, $search;

    public $modal;

    public function delete_pesan($id)
    {
        $data = Customer::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Pesan Layanan Grafis Telah Dihapus !"
        ]);
    }

    public function mount($type)
    {
        $this->type   = $type;
        $this->result = Graphic::find(1);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'foto', 'foto_preview', 'nama_paket', 'per', 'harga', 'data_id', 'filepath']);
    }

    protected $messages = [
        'foto.required'         => 'Harap Beri Foto !',
        'foto.image'            => 'Hanya Foto!',
        'nama_paket.required'   => 'Harap Beri Nama Paket !',
        'harga.required'        => 'Harap Beri Harga !',
        'per.required'          => 'Harap Beri Detail Bulan / Tahun !',
    ];

    // Macam

    public function submit()
    {
        $this->validate([
            'foto'          => !is_numeric($this->data_id) ? 'required|image' : 'nullable|image',

        ]);


        if ($this->foto) $filepath = $this->foto->store('upload');

        $get_old = Typegraphic::find($this->data_id);

        Typegraphic::updateOrCreate(
            [
                'id'            => $this->data_id,
            ],
            [
                'foto'          => $this->foto != null ? $filepath : ($get_old->foto ? $get_old->foto : null),
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Macam Grafis Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result             = Typegraphic::find($id);
        $this->data_id      = $result->id;
        $this->foto_preview = $result->foto;
    }

    public function delete($id)
    {
        $data = Typegraphic::find($id);
        File::delete(public_path('storage/' . $data->foto));
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Macam Grafis Telah Dihapus !"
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

        Pricegraphic::updateOrCreate(
            [
                'id'            => $this->data_id,
            ],
            [
                'nama_paket'    => $this->nama_paket,
                'harga'         => $this->harga,
                'per'           => $this->per,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Nama Paket Grafis Telah $message !"
        ]);

        $this->clear();
    }

    public function edit_paket($id)
    {
        $result         = Pricegraphic::find($id);
        $this->data_id  = $result->id;
        $this->nama_paket     = $result->nama_paket;
        $this->harga     = $result->harga;
        $this->per     = $result->per;
    }

    public function delete_paket($id)
    {
        $data = Pricegraphic::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Nama Paket Grafis Telah Dihapus !"
        ]);
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function modal($type)
    {
        $this->modal = $type;
    }

    public function render()
    {
        return view(
            'livewire.admin.grafis.grafis',
            [
                'macam' => Typegraphic::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'price' => Pricegraphic::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'pesan' => Customer::search($this->search)
                    ->where('layanan', 'desain-grafis')
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'pesanan' => Customer::where('id', $this->modal)
                    ->get(),
                'detailpesanan' => Pricegraphic::get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

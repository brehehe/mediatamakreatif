<?php

namespace App\Http\Livewire\Admin\Video;

use App\Models\Customer;
use App\Models\Pricevideo;
use App\Models\Typevideo;
use App\Models\Video as ModelsVideo;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Video extends Component
{
    use WithPagination, WithFileUploads;
    public $type, $result;

    public $data_id, $tipe = '0', $link, $video, $nama_paket, $harga, $per;

    public $perPage = 10, $search;

    public $modal;

    public function mount($type)
    {
        $this->type   = $type;
        $this->result = ModelsVideo::find(1);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'tipe', 'link', 'video', 'nama_paket', 'per', 'harga', 'data_id']);
    }

    public function delete_pesan($id)
    {
        $data = Customer::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Pesan Layanan Video Telah Dihapus !"
        ]);
    }

    protected $messages = [
        'tipe.required'         => 'Harap Beri Icon !',
        'link.required'         => 'Harap Beri Link !',
        'video.required'        => 'Harap Beri Video !',
        'nama_paket.required'   => 'Harap Beri Nama Paket !',
        'harga.required'        => 'Harap Beri Harga !',
        'per.required'          => 'Harap Beri Detail Bulan / Tahun !',
    ];

    // Macam

    public function submit()
    {
        $this->validate([
            'tipe'  => 'required',
            'link'  => $this->tipe == '0' ? ($this->data_id == null ? 'required' : 'nullable') : 'nullable',
            'video' => $this->tipe == '1' ? ($this->data_id == null ? 'required|file' : 'nullable|file') : 'nullable',
        ]);

        if ($this->video) $filepath = $this->video->store('upload');

        $get_old = Typevideo::find($this->data_id);

        Typevideo::updateOrCreate(
            [
                'id'   => $this->data_id,
            ],
            [
                'tipe'  => $this->tipe,
                'link'  => $this->link != null ? $this->link : ($get_old != null ? $get_old->link : null),
                'video' => $this->video != null ? $filepath : ($get_old != null ? $get_old->video : null),
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Macam Video Telah $message !"
        ]);

        $this->clear();
    }

    public function edit($id)
    {
        $result          = Typevideo::find($id);
        $this->data_id   = $result->id;
        $this->tipe      = $result->tipe;
        $this->judul     = $result->judul;
        $this->deskripsi = $result->deskripsi;
    }

    public function delete($id)
    {
        $data = Typevideo::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Macam Video Telah Dihapus !"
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

        Pricevideo::updateOrCreate(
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
            'message' => "Nama Paket Video Telah $message !"
        ]);

        $this->clear();
    }

    public function edit_paket($id)
    {
        $result             = Pricevideo::find($id);
        $this->data_id      = $result->id;
        $this->nama_paket   = $result->nama_paket;
        $this->harga        = $result->harga;
        $this->per          = $result->per;
    }

    public function delete_paket($id)
    {
        $data = Pricevideo::find($id);
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Nama Paket Video Telah Dihapus !"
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
            'livewire.admin.video.video',
            [
                'macam' => Typevideo::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'price' => Pricevideo::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                    'pesan' => Customer::search($this->search)
                    ->where('layanan', 'video')
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'pesanan' => Customer::where('id', $this->modal)
                    ->get(),
                'detailpesanan' => Pricevideo::get(),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}

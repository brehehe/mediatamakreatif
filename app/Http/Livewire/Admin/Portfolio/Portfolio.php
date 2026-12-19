<?php

namespace App\Http\Livewire\Admin\Portfolio;

use App\Models\Category;
use App\Models\Portfolio as ModelsPortfolio;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class Portfolio extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $judul, $foto, $foto_detail, $video = [], $foto_preview, $category_id, $data_id;

    public $modal;

    public $perPage = 10, $search;

    public $type;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($type)
    {
        $this->type = $type;

        if (is_numeric($this->type)) {

            $result             = ModelsPortfolio::find($type);
            $this->data_id      = $result->id;
            $this->judul        = $result->judul;
            $this->category_id  = $result->category_id;
            $this->foto_preview = $result->foto;
        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function render()
    {
        return view(
            'livewire.admin.portfolio.portfolio',
            [
                'servis'    => ModelsPortfolio::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
                'kategori'  => Category::all()
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }

    protected $messages = [
        'judul.required'                => 'Harap Beri Judul !',
        'foto.required'                 => 'Harap Beri Foto !',
        'category_id.required'          => 'Harap Beri Kategori !',
    ];

    public function clear()
    {
        $this->reset(['data_id', 'judul', 'category_id', 'foto', 'foto_preview']);
    }

    public function submit()
    {
        $this->validate([
            'judul'         => 'required',
            'foto'          => !is_numeric($this->type) ? 'required|image' : 'nullable|image',
            'category_id'   => 'required',
        ]);

        if ($this->foto) $filepath = $this->foto->store('upload');

        $get_old = ModelsPortfolio::find($this->data_id);

        ModelsPortfolio::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'slug'          => Str::slug($this->judul),
                'judul'         => $this->judul,
                'foto'          => $this->foto != null ? $filepath : ($get_old->foto ? $get_old->foto : null),
                'category_id'   => $this->category_id,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Portfolio Telah $message !"
        ]);

        if ($this->type == 'tambah') {

            $this->clear();
            $this->changemount('data');
        }
    }

    public function delete($id)
    {
        $data = ModelsPortfolio::find($id);
        File::delete(public_path('storage/' . $data->foto));
        $data->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer'   => 3000,
            'type'    => 'success',
            'message' => "Portfolio Telah Dihapus !"
        ]);
    }

    // DetailGallery

    public function modal($type)
    {
        $this->modal = $type;
    }
}

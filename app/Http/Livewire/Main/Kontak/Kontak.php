<?php

namespace App\Http\Livewire\Main\Kontak;

use App\Mail\ContactFromWebsite;
use App\Models\Comment;
use App\Models\Configuration;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class Kontak extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $email, $nama, $subject, $pesan,  $data_id;

    public $perPage = 10, $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'email', 'nama', 'subject', 'pesan', 'data_id']);
    }

    protected $messages = [
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'email.required'         => 'Harap Beri Email !',
        'nama.required'        => 'Harap Beri Nama !',
        'subject.required'    => 'Harap Beri Subject !',
    ];

    public function submit()
    {
        $this->validate([
            'email'         => 'required|email',
            'nama'          => 'required',
            'subject'       => 'required',
            'pesan'       => 'required',
        ]);

        Mail::to($this->email)->send(new ContactFromWebsite($this->nama, 'info@creativenews.id', $this->pesan));

        Comment::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'email' => $this->email,
                'nama'    => $this->nama,
                'subject'  => $this->subject,
                'pesan'  => $this->pesan,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Dikirim';

        session()->flash('message', 'Terima Kasih Pesan Telah ' . $message);
        session()->flash('color', 'success');

        $this->clear();
    }

    public function render()
    {
        return view(
            'livewire.main.kontak.kontak',
            [
                'konfigurasi' => Configuration::first()
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

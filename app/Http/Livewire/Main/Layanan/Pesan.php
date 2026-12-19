<?php

namespace App\Http\Livewire\Main\Layanan;

use App\Mail\Admin;
use App\Mail\ContactFromWebsite;
use App\Mail\MailMessage;
use App\Models\Customer;
use App\Models\Detailanimation;
use App\Models\Detailgraphic;
use App\Models\Detailvideo;
use App\Models\Detailweb;
use App\Models\District;
use App\Models\Priceanimation;
use App\Models\Pricegraphic;
use App\Models\Pricevideo;
use App\Models\Priceweb;
use App\Models\Province;
use App\Models\Regency;
use App\Models\Village;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class Pesan extends Component
{

    use WithPagination;
    public $prov_id, $regen_id, $dis_id, $village_id;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];

    public $email, $nama_depan, $nama_belakang, $alamat, $no_hp, $data_id;

    public $perPage = 10, $search;

    public $harga_web, $harga_animasi, $harga_grafis, $harga_video;

    public $detail_web, $detail_animasi, $detail_grafis, $detail_video;

    public $nama_paket, $id_paket;

    public $customer;

    public function mount($layanan, $id_paket)
    {
        $this->layanan = $layanan;
        $this->id_paket = $id_paket;

        if ($this->layanan == 'website') {
            $this->harga_web  = Priceweb::get();
            $this->detail_web = Detailweb::get();

            $harga = Priceweb::where('id', $this->id_paket)->first();
            $this->nama_paket = $harga->nama_paket;
            $this->harga = $harga->harga;
        } elseif ($this->layanan == 'desain-grafis') {
            # code...
            $this->harga_grafis  = Pricegraphic::get();
            $this->detail_grafis = Detailgraphic::get();

            $harga = Pricegraphic::where('id', $this->id_paket)->first();
            $this->nama_paket = $harga->nama_paket;
            $this->harga = $harga->harga;
        } elseif ($this->layanan == 'animasi') {
            # code...
            $this->harga_animasi  = Priceanimation::get();
            $this->detail_animasi = Detailanimation::get();

            $harga = Priceanimation::where('id', $this->id_paket)->first();
            $this->nama_paket = $harga->nama_paket;
            $this->harga = $harga->harga;
        } elseif ($this->layanan == 'video') {
            # code...
            $this->harga_grafis  = Pricevideo::get();
            $this->detail_grafis = Detailvideo::get();

            $harga = Pricevideo::where('id', $this->id_paket)->first();
            $this->nama_paket = $harga->nama_paket;
            $this->harga = $harga->harga;
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function clear()
    {
        $this->reset(['data_id', 'email', 'nama_depan', 'nama_belakang', 'alamat', 'prov_id', 'regen_id', 'dis_id', 'village_id', 'no_hp', 'data_id']);
    }

    protected $messages = [
        'email.email'               => 'Beri tanda @ | Contoh : admin@gmail.com',
        'email.required'            => 'Harap Beri Email !',
        'nama_depan.required'       => 'Harap Beri Nama Depan !',
        'nama_belakang.required'    => 'Harap Beri Nama Belakang !',
        'alamat.required'           => 'Harap Beri Alamat !',
        'no_hp.required'            => 'Harap Beri No Whatsapp !',
        'prov_id.required'          => 'Harap Beri Provinsi !',
        'regen_id.required'         => 'Harap Beri Kabupaten / Kota !',
        'dis_id.required'           => 'Harap Beri Kecamatan !',
        'village_id.required'       => 'Harap Beri Kelurahan !',
    ];

    public function submit()
    {
        $this->validate([
            'email'             => 'required|email',
            'nama_depan'        => 'required',
            'nama_belakang'     => 'required',
            'alamat'            => 'required',
            'no_hp'             => 'required',
            'prov_id'           => 'required',
            'regen_id'          => 'required',
            'dis_id'            => 'required',
            'village_id'        => 'required',
        ]);

        $checkprov          = Province::where('id', $this->prov_id)->first();
        $checkcity          = Regency::where('id', $this->regen_id)->first();
        $checkdis           = District::where('id', $this->dis_id)->first();
        $checksubdis        = Village::where('id', $this->village_id)->first();

        $this->provinsi     = $checkprov->name;
        $this->kota         = $checkcity->name;
        $this->kecamatan    = $checkdis->name;
        $this->kelurahan    = $checksubdis->name;

        $inv = rand(11111, 99999);

        if ($this->layanan == 'website') {
            Customer::updateOrCreate(
                [
                    'id'                => $this->data_id,
                ],
                [
                    'nama_depan'        => $this->nama_depan,
                    'nama_belakang'     => $this->nama_belakang,
                    'inv'               => 'INV-' . date("Ymd") . $inv,
                    'email'             => $this->email,
                    'alamat'            => $this->alamat,
                    'no_hp'             => $this->no_hp,
                    'provinsi'          => $this->provinsi,
                    'kota'              => $this->kota,
                    'kecamatan'         => $this->kecamatan,
                    'kelurahan'         => $this->kelurahan,
                    'layanan'           => 'website',
                    'priceweb_id'       => $this->id_paket,
                ]
            );
        } elseif ($this->layanan == 'desain-grafis') {
            Customer::updateOrCreate(
                [
                    'id'                => $this->data_id,
                ],
                [
                    'nama_depan'        => $this->nama_depan,
                    'nama_belakang'     => $this->nama_belakang,
                    'inv'               => 'INV-' . date("Ymd") . $inv,
                    'email'             => $this->email,
                    'alamat'            => $this->alamat,
                    'no_hp'             => $this->no_hp,
                    'provinsi'          => $this->provinsi,
                    'kota'              => $this->kota,
                    'kecamatan'         => $this->kecamatan,
                    'kelurahan'         => $this->kelurahan,
                    'layanan'           => 'desain-grafis',
                    'pricegraphic_id'   => $this->id_paket,
                ]
            );
        } elseif ($this->layanan == 'animasi') {
            Customer::updateOrCreate(
                [
                    'id'                => $this->data_id,
                ],
                [
                    'nama_depan'        => $this->nama_depan,
                    'nama_belakang'     => $this->nama_belakang,
                    'inv'               => 'INV-' . date("Ymd") . $inv,
                    'email'             => $this->email,
                    'alamat'            => $this->alamat,
                    'no_hp'             => $this->no_hp,
                    'provinsi'          => $this->provinsi,
                    'kota'              => $this->kota,
                    'kecamatan'         => $this->kecamatan,
                    'kelurahan'         => $this->kelurahan,
                    'layanan'           => 'animasi',
                    'priceanimation_id' => $this->id_paket,
                ]
            );
        } elseif ($this->layanan == 'video') {
            Customer::updateOrCreate(
                [
                    'id'                => $this->data_id,
                ],
                [
                    'nama_depan'        => $this->nama_depan,
                    'nama_belakang'     => $this->nama_belakang,
                    'inv'               => 'INV-' . date("Ymd") . $inv,
                    'email'             => $this->email,
                    'alamat'            => $this->alamat,
                    'no_hp'             => $this->no_hp,
                    'provinsi'          => $this->provinsi,
                    'kota'              => $this->kota,
                    'kecamatan'         => $this->kecamatan,
                    'kelurahan'         => $this->kelurahan,
                    'layanan'           => 'video',
                    'pricevideo_id'     => $this->id_paket,
                ]
            );
        }

        Mail::to($this->email)->send(new MailMessage($this->nama_depan, 'support@mediatama.info', $this->nama_belakang, $this->layanan, $this->nama_paket, 'INV-' . date("Ymd") . $inv, $this->alamat, Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'), $this->harga));

        Mail::to('order@mediatama.info')->send(new Admin($this->nama_depan, 'support@mediatama.info', $this->nama_belakang, $this->layanan, $this->nama_paket, 'INV-' . date("Ymd") . $inv, $this->alamat, Carbon::createFromTimestamp(strtotime(now()))->isoFormat('dddd, DD MMMM Y'), $this->harga));

        $message = $this->data_id ? 'Diperbarui' : 'Dikirim';

        session()->flash('message', 'Terima Kasih Pesan Telah ' . $message);
        session()->flash('color', 'success');

        $this->clear();
    }

    public function render()
    {
        return view(
            'livewire.main.layanan.pesan',
            [
                'province'      => Province::distinct()->orderBy('name')->get(),
                'regency'       => Regency::distinct()->orderBy('name')->where('province_id', $this->prov_id)->get(),
                'district'      => District::distinct()->orderBy('name')->where('regency_id', $this->regen_id)->get(),
                'village'       => Village::distinct()->orderBy('name')->where('district_id', $this->dis_id)->get(),
            ]
        )
            ->extends('layouts.main.app')
            ->section('content');
    }
}

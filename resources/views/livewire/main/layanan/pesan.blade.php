<div>
    <section class="section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
        <!-- Start -->
        <section class="section">

            <div class="container mb-4">
                <div class="row">
                    <div class="col-md-7 col-lg-12">
                        <div class="p-4 border-0 rounded shadow card">
                            <h4 class="text-center">Pemesanan Jasa Pembuatan @if ($layanan == 'website') Website @elseif ($layanan == 'desain-grafis') Desain Grafis @elseif ($layanan == 'animasi') Animasi @elseif ($layanan == 'video') Video @endif -
                                <b>({{ $nama_paket }})</b>
                            </h4>
                            <h4 class="mb-5 text-center">Total Biaya - {{ currency_IDR($harga) }}</h4>
                            @include('layouts.main.alert')
                            <form wire:submit.prevent="submit">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label for="nama_depan" class="form-label">Nama Depan</label>
                                        <input type="text" wire:model.defer="nama_depan"
                                            class="form-control @error('nama_depan') is-invalid @enderror"
                                            id="nama_depan" placeholder="Nama Depan">
                                        @error('nama_depan') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="nama_belakang" class="form-label">Nama Belakang</label>
                                        <input type="text"
                                            class="form-control @error('nama_belakang') is-invalid @enderror"
                                            wire:model.defer="nama_belakang" id="nama_belakang"
                                            placeholder="Nama Belakang">
                                        @error('nama_belakang') <span
                                                class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="email" class="form-label">Email </label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            wire:model.defer="email" id="email" placeholder="you@example.com">
                                        @error('email') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="alamat" class="form-label">Alamat</label>
                                        <input type="text" class="form-control @error('alamat') is-invalid @enderror"
                                            wire:model.defer="alamat" id="alamat" placeholder="Alamat">
                                        @error('alamat') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="no_hp" class="form-label">Nomor Whatsapp</label>
                                        <input type="text" class="form-control @error('no_hp') is-invalid @enderror"
                                            wire:model.defer="no_hp" id="no_hp" placeholder="Nomor Whatsapp">
                                        @error('no_hp') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="prov_id" class="form-label">Provinsi <code>*</code></label>
                                            <select wire:model.lazy="prov_id"
                                                class="form-select @error('prov_id') is-invalid @enderror">
                                                <option value=" ">Pilih Provinsi</option>
                                                @foreach ($province as $item)
                                                    <option value="{{ $item->id }}">
                                                        {{ ucwords(strtolower($item->name)) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('prov_id') <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="regen_id" class="form-label">Kabupaten/Kota
                                                <code>*</code></label>
                                            <select wire:model.lazy="regen_id"
                                                class="form-select @error('regen_id') is-invalid @enderror">
                                                <option value=" ">Pilih Kabuten/Kota</option>
                                                @foreach ($regency as $item)
                                                    <option value="{{ $item->id }}">
                                                        {{ ucwords(strtolower($item->name)) }}</option>
                                                @endforeach
                                            </select>
                                            @error('regen_id') <span
                                                    class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-4 col-6">
                                        <div class="form-group">
                                            <label for="dis_id" class="form-label">Kecamatan <code>*</code></label>
                                            <select wire:model.lazy="dis_id"
                                                class="form-select @error('dis_id') is-invalid @enderror">
                                                <option value=" ">Pilih Kecamatan</option>
                                                @foreach ($district as $item)
                                                    <option value="{{ $item->id }}">
                                                        {{ ucwords(strtolower($item->name)) }}</option>
                                                @endforeach
                                            </select>
                                            @error('dis_id') <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-4 col-6">
                                        <div class="form-group">
                                            <label for="village_id" class="form-label">Kelurahan
                                                <code>*</code></label>
                                            <select wire:model.lazy="village_id"
                                                class="form-select @error('village_id') is-invalid @enderror">
                                                <option value=" ">Pilih Kelurahan</option>
                                                @foreach ($village as $item)
                                                    <option value="{{ $item->id }}">
                                                        {{ ucwords(strtolower($item->name)) }}</option>
                                                @endforeach
                                            </select>
                                            @error('village_id') <span
                                                    class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                                <button class="w-100 btn btn-primary" type="submit">Pesan</button>
                            </form>
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>

            @if ($layanan == 'website')
                <div class="container" id="harga">
                    <div class="row justify-content-center">
                        <div class="text-center col-12">
                            <div class="pb-2 mb-4 section-title">
                                <h4 class="mb-2 title">Mau Pilih Paket Yang Lain?</h4>
                                <p class="mx-auto mb-0 text-muted para-desc">Pilih paket <b>Website</b>
                                    sesuai dengan kebutuhan
                                    Anda
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2">
                        @foreach ($harga_web as $item)
                            <div class="col-lg-3 col-md-6 col-12">
                                <div class="border-0 rounded shadow card pricing-rates business-rate bg-light">
                                    <div class="card-body">
                                        <h6 class="mb-4 title fw-bold text-uppercase text-primary">
                                            {{ $item->nama_paket }}
                                        </h6>
                                        <div class="mb-4 text-center">
                                            <span class="mb-0 h4 fw-bold">{{ currency_IDR($item->harga) }}</span>
                                            <br>
                                            <span class="mb-1">/{{ $item->per }}</span>
                                        </div>
                                        <ul class="mb-0 list-unstyled ps-0">
                                            @foreach ($detail_web->where('priceweb_id', $item->id) as $result)
                                                <li class="mb-0 fs-normal">
                                                    <span class="text-primary h5 me-2"><i
                                                            class="align-middle uil uil-check-circle"></i></span>
                                                    {{ $result->deskripsi }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        <a href="/layanan/pesan/website/{{ $item->id }}"
                                            class="mt-4 btn btn-primary w-100"> Pesan Paket </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @elseif ($layanan == 'desain-grafis')
                <div class="container" id="harga">
                    <div class="row justify-content-center">
                        <div class="text-center col-12">
                            <div class="pb-2 mb-4 section-title">
                                <h4 class="mb-2 title">Mau Pilih Paket Yang Lain?</h4>
                                <p class="mx-auto mb-0 text-muted para-desc">Pilih paket <b>Desain Grafis</b>
                                    sesuai dengan kebutuhan
                                    Anda
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2">
                        @foreach ($harga_grafis as $item)
                            <div class="col-lg-3 col-md-6 col-12">
                                <div class="border-0 rounded shadow card pricing-rates business-rate bg-light">
                                    <div class="card-body">
                                        <h6 class="mb-4 title fw-bold text-uppercase text-primary">
                                            {{ $item->nama_paket }}
                                        </h6>
                                        <div class="mb-4 text-center">
                                            <span class="mb-0 h4 fw-bold">{{ currency_IDR($item->harga) }}</span>
                                            <br>
                                            <span class="mb-1">/{{ $item->per }}</span>
                                        </div>
                                        <ul class="mb-0 list-unstyled ps-0">
                                            @foreach ($detail_grafis->where('pricegraphic_id', $item->id) as $result)
                                                <li class="mb-0 fs-normal">
                                                    <span class="text-primary h5 me-2"><i
                                                            class="align-middle uil uil-check-circle"></i></span>
                                                    {{ $result->deskripsi }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        <a href="/layanan/pesan/desain-grafis/{{ $item->id }}"
                                            class="mt-4 btn btn-primary w-100"> Pesan Paket </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @elseif ($layanan == 'animasi')
                <div class="container" id="harga">
                    <div class="row justify-content-center">
                        <div class="text-center col-12">
                            <div class="pb-2 mb-4 section-title">
                                <h4 class="mb-2 title">Mau Pilih Paket Yang Lain?</h4>
                                <p class="mx-auto mb-0 text-muted para-desc">Pilih paket <b>Animasi</b>
                                    sesuai dengan kebutuhan
                                    Anda
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2">
                        @foreach ($harga_animasi as $item)
                            <div class="col-lg-3 col-md-6 col-12">
                                <div class="border-0 rounded shadow card pricing-rates business-rate bg-light">
                                    <div class="card-body">
                                        <h6 class="mb-4 title fw-bold text-uppercase text-primary">
                                            {{ $item->nama_paket }}
                                        </h6>
                                        <div class="mb-4 text-center">
                                            <span class="mb-0 h4 fw-bold">{{ currency_IDR($item->harga) }}</span>
                                            <br>
                                            <span class="mb-1">/{{ $item->per }}</span>
                                        </div>
                                        <ul class="mb-0 list-unstyled ps-0">
                                            @foreach ($detail_animasi->where('priceanimation_id', $item->id) as $result)
                                                <li class="mb-0 fs-normal">
                                                    <span class="text-primary h5 me-2"><i
                                                            class="align-middle uil uil-check-circle"></i></span>
                                                    {{ $result->deskripsi }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        <a href="/layanan/pesan/animasi/{{ $item->id }}"
                                            class="mt-4 btn btn-primary w-100"> Pesan Paket </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @elseif ($layanan == 'video')
                <div class="container" id="harga">
                    <div class="row justify-content-center">
                        <div class="text-center col-12">
                            <div class="pb-2 mb-4 section-title">
                                <h4 class="mb-2 title">Mau Pilih Paket Yang Lain?</h4>
                                <p class="mx-auto mb-0 text-muted para-desc">Pilih paket <b>Video</b>
                                    sesuai dengan kebutuhan
                                    Anda
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2">
                        @foreach ($harga_video as $item)
                            <div class="col-lg-3 col-md-6 col-12">
                                <div class="border-0 rounded shadow card pricing-rates business-rate bg-light">
                                    <div class="card-body">
                                        <h6 class="mb-4 title fw-bold text-uppercase text-primary">
                                            {{ $item->nama_paket }}
                                        </h6>
                                        <div class="mb-4 text-center">
                                            <span class="mb-0 h4 fw-bold">{{ currency_IDR($item->harga) }}</span>
                                            <br>
                                            <span class="mb-1">/{{ $item->per }}</span>
                                        </div>
                                        <ul class="mb-0 list-unstyled ps-0">
                                            @foreach ($detail_video->where('pricevideo_id', $item->id) as $result)
                                                <li class="mb-0 fs-normal">
                                                    <span class="text-primary h5 me-2"><i
                                                            class="align-middle uil uil-check-circle"></i></span>
                                                    {{ $result->deskripsi }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        <a href="/layanan/pesan/video/{{ $item->id }}"
                                            class="mt-4 btn btn-primary w-100"> Pesan Paket </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            <!--end container-->
        </section>
        <!--end section-->
    </section>
    <!-- End -->
</div>

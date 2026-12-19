<div>
    <!-- Hero Start -->
    <section class="border-bottom vh-100 d-flex align-items-center justify-content-center position-relative" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-7">
                    <div class="mt-4 title-heading">
                        <span class="mb-2 badge rounded-pill bg-soft-primary">Layanan</span>
                        <h1 class="mb-3 heading">{{ $grafis->judul }}</h1>
                        <p class="para-desc text-muted">{{ $grafis->deskripsi }}</p>
                        <div class="mt-4">
                            <a href="#harga" class="rounded btn btn-outline-primary">Cek Harga <i
                                    class="fa-light fa-arrow-down ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <!--end col-->
                <div class="pt-2 mt-4 col-lg-6 col-md-5 mt-sm-0 pt-sm-0">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $grafis->foto) }}" class="mx-auto rounded img-fluid d-block"
                            alt="">
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->
    </section>
    <!--end section-->
    <!-- Hero End -->
    <!-- Feature Start -->
    <section class="section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="text-center col-12">
                    <div class="text-center col-12">
                        <div class="pb-2 mb-4 section-title">
                            <h4 class="mb-4 title">Portfolio Desain Grafis</h4>
                            <p class="mx-auto mb-0 text-muted para-desc">Dibawah ini beberapa portfolio Desain Grafis yang kita
                                pernah buat.</p>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
            <div id="grid" class="row">
                @foreach ($macam as $item)
                    <div class="pt-2 mt-4 col-lg-4 col-md-6 col-12 picture-item">
                        <div class="border-0 card work-container work-classic">
                            <div class="p-0 card-body">
                                <img src="{{ asset('storage/'.$item->foto) }}"
                                        class="rounded img-fluid work-image" alt="">
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mt-2 row">
                    {{ $macam->links('') }}
                </div>
            </div>
        </div>
        <div class="container mt-100" id="harga">
            <div class="row justify-content-center">
                <div class="text-center col-12">
                    <div class="pb-2 mb-4 section-title">
                        <h4 class="mb-2 title">Harga</h4>
                        <p class="mx-auto mb-0 text-muted para-desc">Pilih paket Desain grafis sesuai dengan
                            kebutuhan Anda
                        </p>
                    </div>
                </div>
            </div>
            <div class="row g-2">
                @foreach ($harga as $item)
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="border-0 rounded shadow card pricing-rates business-rate bg-light">
                            <div class="card-body">
                                <h6 class="mb-4 title fw-bold text-uppercase text-primary">{{ $item->nama_paket }}
                                </h6>
                                <div class="mb-4 text-center">
                                    <span class="mb-0 h4 fw-bold">{{ currency_IDR($item->harga) }}</span>
                                    <br>
                                    <span class="mb-1">/{{ $item->per }}</span>
                                </div>
                                <ul class="mb-0 list-unstyled ps-0">
                                    @foreach ($detail->where('pricegraphic_id', $item->id) as $result)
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
        <div class="container mt-5">
            <div class="ctahome" data-aos="flip-up">
                <img src="{{ asset('assets/images/cta.png') }}">
                <div class="isictahome">
                    <h3>Konsultasi Gratis Sekarang</h3>
                    <p>PT Mediatama Kreatif Solusindo siap mengatasi berbagai masalah digital Anda. Klik salah satu
                        agen kami ya..</p>
                </div>
                <div class="actctahome">
                    <a href="https://api.whatsapp.com/send/?phone=628113420023&amp;text=Halo+%2AJPT+Mediatama+Kreatif+Solus%2A+Mohon+info+pembuatan+Web+untuk+usaha+dibidang+...&amp;app_absent=0"
                        target="_Blank" class="btx btx-accent"><i class="fa-brands fa-whatsapp me-2 fa-fw"></i>
                        Toti</a>
                </div>
            </div>
        </div>
    </section>
</div>

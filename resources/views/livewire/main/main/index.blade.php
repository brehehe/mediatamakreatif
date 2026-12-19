<div>
    <section class="border-bottom vh-100 d-flex align-items-center justify-content-center position-relative"
        style="background: url({{ asset('assets/main/images/shapes/shape2.png') }}) top; z-index: 0;">
        <div class="container">
            <div class="row align-items-center g-2 hero-responsive">
                <div class="order-1 col-lg-7 col-md-7 order-md-2">
                    <div class="title-heading ms-lg-5">
                        <h1 class="mb-3 heading">Kami Siap Tuntaskan Segala Masalah <b class="element text-primary"
                                data-elements="Digital, Website, Aplikasi, Video, Audio, Desain, Animasi"></b> Anda</h1>
                        <hr>
                        <p class="para-desc text-muted">PT Mediatama Kreatif Solusindo merupakan sebuah perusahaan
                            kreatif profesional dengan layanan khusus di bidang pembuatan dan pengembangan berbagai
                            macam sistem berbasis digital yang memberikan fungsi solusi terhadap permasalahan bisnis
                            hingga fungsi peningkatan value dari bisnis di era modern.</p>
                    </div>
                </div>
                <div class="order-2 col-lg-5 col-md-5 order-md-1">
                    <img src="{{ asset('assets/main/images/illustrator/working_with_computer.svg') }}"
                        class="img-fluid course-feature" alt="">
                </div>
            </div>
        </div>
    </section>
    <section class="pt-5 section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="text-center col-12">
                    <div class="pb-2 mb-4 section-title">
                        <h4 class="mb-2 title">Solusi</h4>
                        <p class="mx-auto mb-0 text-dark para-desc">Mari bekerja sama dengan kami yang akan Pilih paket
                            website sesuai dengan kebutuhan Andah - masalah di bisnis Anda.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($solusi as $item)
                    <div class="mt-5 col-lg-3 col-12">
                        <div class="text-center features">
                            <div class="image position-relative d-inline-block">
                                <i class="{{ $item->icon }} h2 text-primary"></i>
                            </div>
                            <div class="mt-4 content">
                                <h5>{{ $item->judul }}</h5>
                                <p class="mb-0 text-muted">{{ $item->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="container mt-100">
            <div class="rounded shadow card bg-light">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-sm-7">
                            <div class="text-sm-start">
                                <h5 class="mb-0">Hubungi Kami Melalui Whatsapp.</h5>
                            </div>
                        </div>
                        <div class="mt-4 col-sm-5 mt-sm-0">
                            <div class="text-sm-end">
                                <a href="javascript:void(0)" class="btn btn-outline-success"><i
                                        class="uil uil-whatsapp"></i> Klik Disini </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container mt-100">
            <div class="row justify-content-center">
                <div class="text-center col-12">
                    <div class="pb-2 mb-4 section-title">
                        <h4 class="mb-2 title">Layanan Kami</h4>
                        <p class="mx-auto mb-0 text-muted para-desc">Dibawah merupakan layanan - layanan dari kami yang
                            akan membantu memaksimalkan usaha Anda.</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="text-center col-lg-12 col-md-12">
                    <ul class="rounded nav nav-pills nav-justified flex-column flex-sm-row" id="pills-tab">
                        @foreach ($layanan as $item)
                            <li class="nav-item">
                                <a class="rounded nav-link @if ($loop->iteration == 1) active @endif" data-bs-toggle="pill"
                                    href="#{{ $item->slug }}">
                                    <div class="py-2 text-center">
                                        <h6 class="mb-0">{{ $item->judul }}</h6>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="pt-2 mt-4 col-12">
                    <div class="tab-content" id="pills-tabContent">
                        @foreach ($layanan as $item)
                            <div class="tab-pane fade show @if ($loop->iteration == 1) active @endif" id="{{ $item->slug }}">
                                <div class="row g-2 align-items-center">
                                    <div class="col-lg-6 col-sm-12">
                                        <h4 class="title">{{ $item->judul }}</h4>
                                        <hr>
                                        <p class="text-dark">{!! $item->deskripsi !!}</p>
                                        <ol class="mb-0 list-unstyled">
                                            @foreach ($detaillayanan->where('service_id', $item->id) as $data)
                                                <li class="mb-2">
                                                    <span class="text-primary h5 me-2"><i
                                                            class="align-middle uil uil-check-circle"></i></span> <b
                                                        class="text-black">{{ $data->judul_layanan }}</b>
                                                    <ul style="list-style: none;">
                                                        <li>{{ $data->deskripsi_layanan }}</li>
                                                    </ul>
                                                </li>
                                            @endforeach
                                        </ol>
                                    </div>
                                    <div class="col-lg-6 col-sm-12 d-flex justify-content-center">
                                        <img src="{{ asset('storage/' . $item->foto) }}"
                                            class="img-fluid course-feature" alt="">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="text-center col-12">
                    <div class="pb-2 mb-4 section-title">
                        <h4 class="mb-4 title">FAQ</h4>
                        <p class="mx-auto mb-0 text-muted para-desc">Beberapa pertanyaan yang sering diajukan oleh
                            beberapa calon pelanggan / pelanggan</p>
                    </div>
                </div>
            </div>
            <div class="accordion" id="faq">
                @foreach ($faqs as $item)
                    <div class="mt-2 rounded accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="border-0 accordion-button bg-light fw-bold @if ($loop->iteration == 1) @else collapsed @endif" data-bs-toggle="collapse"
                                data-bs-target="#faq-{{ $loop->iteration }}">
                                {{ $loop->iteration }}. {{ $item->judul }}
                            </button>
                        </h2>
                        <div id="faq-{{ $loop->iteration }}" class="border-0 accordion-collapse collapse @if ($loop->iteration == 1) show @else @endif" data-bs-parent="#faq">
                            <div class="bg-white accordion-body">
                                {{ $item->deskripsi }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

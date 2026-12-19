<div>
    <!-- Start Contact -->
    <section class="pt-5 mt-4 section">
        <div class="container-fluid">
            <div class="row">
                <div class="p-0 col-12">
                    <div class="border-0 card map">
                        <div class="p-0 card-body">
                            <iframe src="{{ $konfigurasi->embed }}" style="border:0" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->

        <div class="container mt-100 mt-60">
            <div class="row align-items-center">
                <div class="order-2 pt-2 mt-4 col-lg-5 col-md-6 mt-sm-0 pt-sm-0 order-md-1">
                    <div class="p-4 border-0 rounded shadow card custom-form">
                        @include('layouts.main.alert')
                        <form wire:submit.prevent="submit">
                            <p id="error-msg" class="mb-0"></p>
                            <div id="simple-msg"></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                                        <div class="form-icon position-relative">
                                            <input wire:model.defer="nama" id="nama" type="text"
                                                class="form-control @error('nama') is-invalid @enderror"
                                                placeholder="Nama :">
                                            @error('nama')<span
                                                    class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email <span
                                                class="text-danger">*</span></label>
                                        <div class="form-icon position-relative">
                                            <input wire:model.defer="email" id="email" type="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="Email :">
                                            @error('email')<span
                                                    class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <!--end col-->

                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Subject</label>
                                        <div class="form-icon position-relative">
                                            <input wire:model.defer="subject" id="subject"
                                                class="form-control @error('subject') is-invalid @enderror"
                                                placeholder="Subject :">
                                            @error('subject')<span
                                                    class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <!--end col-->

                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Comments <span
                                                class="text-danger">*</span></label>
                                        <div class="form-icon position-relative">
                                            <textarea wire:model.defer="pesan" id="pesan" rows="4"
                                                class="form-control @error('pesan') is-invalid @enderror"
                                                placeholder="Pesan :"></textarea>
                                            @error('pesan')<span
                                                    class="invalid-feedback d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-grid">
                                        <button type="submit" id="submit" name="send" class="btn btn-primary">Kirim
                                            Pesan</button>
                                    </div>
                                </div>
                                <!--end col-->
                            </div>
                            <!--end row-->
                        </form>
                    </div>
                    <!--end custom-form-->
                </div>
                <!--end col-->

                <div class="order-1 col-lg-7 col-md-6 order-md-2">
                    <div class="title-heading ms-lg-4">
                        <h4 class="mb-4">Contact Details</h4>
                        <p class="text-muted">
                            Start with <span class="text-primary fw-bold">PT Mediatama Kreatif Solusindo</span> who can
                            provide what you need from Websites, Animations.
                        </p>
                        <div class="mt-3 d-flex contact-detail align-items-center">
                            <div class="icon">
                                <i data-feather="mail" class="fea icon-m-md text-dark me-3"></i>
                            </div>
                            <div class="flex-1 content">
                                <h6 class="mb-0 title fw-bold">Email</h6>
                                <a href="mailto:mediatamakreatif.solusindo@gmail.com"
                                    class="text-primary">{{ $konfigurasi->email }}</a>
                            </div>
                        </div>

                        <div class="mt-3 d-flex contact-detail align-items-center">
                            <div class="icon">
                                <i data-feather="phone" class="fea icon-m-md text-dark me-3"></i>
                            </div>
                            <div class="flex-1 content">
                                <h6 class="mb-0 title fw-bold">Phone</h6>
                                <a href="tel:+{{ $konfigurasi->no_telp }}"
                                    class="text-primary">+{{ $konfigurasi->no_telp }}</a>
                            </div>
                        </div>

                        <div class="mt-3 d-flex contact-detail align-items-center">
                            <div class="icon">
                                <i data-feather="map-pin" class="fea icon-m-md text-dark me-3"></i>
                            </div>
                            <div class="flex-1 content">
                                <h6 class="mb-0 title fw-bold">Location</h6>
                                <a href="{{ $konfigurasi->maps }}" target='_BLANK' data-type="iframe"
                                    class="video-play-icon text-primary lightbox">View on Google
                                    map</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->
    </section>
    <!--end section-->
    <!-- End contact -->
</div>

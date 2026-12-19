<div>
    <footer class="footer">
        <div class="container">
            <div class="footer-py-50">
                <div class="row g-3">
                    <div class="col-lg-3 col-md-4 col-12">
                        <a href="/" class="logo-footer">
                            <img src="{{ asset('assets/images/logo-light.png') }}" style="width: 90%;"
                                alt="PT Mediatama Kreatif Solusindo">
                        </a>
                        <p class="mt-4 fs-normal">{{ $konfigurasi->deskripsi }}</p>
                        <ul class="mt-4 mb-0 list-unstyled social-icon foot-social-icon">
                            @foreach ($sosial as $item)
                                <li class="list-inline-item"><a href="{{ $item->link }}" target="_blank" class="rounded"><i
                                            class="fa-brands fa-{{ $item->icon }}"></i></a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12">
                        <h5 class="footer-head">Layanan Unggulan</h5>
                        <ul class="mt-4 list-unstyled footer-list">
                            <li><a href="/jasa-website" class="text-foot"><i
                                        class="uil uil-angle-right-b me-1"></i> Jasa Website</a></li>
                            <li><a href="/desain-grafis" class="text-foot"><i
                                        class="uil uil-angle-right-b me-1"></i> Desain Grafis</a></li>
                            <li><a href="/animasi" class="text-foot"><i class="uil uil-angle-right-b me-1"></i>
                                    Animasi</a></li>
                            <li><a href="/video" class="text-foot"><i class="uil uil-angle-right-b me-1"></i>
                                    Video</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12">
                        <h5 class="footer-head">Informasi Lainnya</h5>
                        <ul class="mt-4 list-unstyled footer-list">
                            <li><a href="javascript:void(0)" class="text-foot"><i
                                        class="uil uil-angle-right-b me-1"></i> Tentang Kami</a></li>
                            <li><a href="javascript:void(0)" class="text-foot"><i
                                        class="uil uil-angle-right-b me-1"></i> Portofolio</a></li>
                            <li><a href="javascript:void(0)" class="text-foot"><i
                                        class="uil uil-angle-right-b me-1"></i> Kontak</a></li>
                            <li><a href="javascript:void(0)" class="text-foot"><i
                                        class="uil uil-angle-right-b me-1"></i> Aturan Order</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12">
                        <p class="mb-0 text-white fw-bold">Alamat Kantor</p>
                        <p class="fs-normal">{{ $konfigurasi->alamat }}</p>
                        <p class="mb-0 text-white fw-bold">Whatsapp / No. Telp</p>
                        <p class="fs-normal">+62 89616796226</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-py-30 footer-bar">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-sm-12">
                        <div class="text-lg-start text-sm-center">
                            <p class="mb-0">Hak Cipta © {{ now()->year }}</p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-sm-12">
                        <div class="text-lg-end text-sm-center">
                            <a href="/" class="mb-0 text-white">Mediatama Kreatif Solusindo</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>

<div>
    <section class="pt-5 section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
        <div class="container mt-100">
            <div class="row justify-content-center">
                <div class="text-center col-12">
                    <div class="pb-2 mb-4 section-title">
                        <h4 class="mb-4 title">Tim Perusahaan</h4>
                        <p class="mx-auto mb-0 text-muted para-desc">Disini tempat berkumpulnya orang - orang profesional
                            dari PT Mediatama Kreatif Solusindo</p>
                    </div>
                </div>
            </div>
            <div class="row g-2">
                @foreach ($teams as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="text-center border-0 card">
                            <div class="position-relative">
                                <img src="{{ asset('storage/' . $item->foto) }}" class="rounded img-tim" alt="">
                            </div>
                            <div class="px-0 py-3 card-body content">
                                <h5 class="mb-0">{{ $item->nama }}</h5>
                                <small class="designation text-muted">{{ $item->jabatan }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

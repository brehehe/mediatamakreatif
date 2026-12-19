<div>
    <section class="pt-5 section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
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
                            <button class="border-0 accordion-button bg-light fw-bold @if ($loop->iteration == 1) @else collapsed @endif"
                                data-bs-toggle="collapse" data-bs-target="#faq-{{ $loop->iteration }}">
                                {{ $loop->iteration }}. {{ $item->judul }}
                            </button>
                        </h2>
                        <div id="faq-{{ $loop->iteration }}"
                            class="border-0 accordion-collapse collapse @if ($loop->iteration == 1) show @else @endif" data-bs-parent="#faq">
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

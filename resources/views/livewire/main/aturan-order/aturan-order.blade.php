<div>
    <!-- Start -->
    <section class="pt-5 section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-6">
                        <div class="section-title">
                            @foreach ($aturan as $result)
                                <h4 class="mb-4">{{ $result->text }}</h4>
                                <ul class="mb-5 list-unstyled">
                                    @foreach ($detailaturan->where('rule_id', $result->id) as $item)
                                        <li class="mt-2 d-flex text-muted">
                                            <i class="mb-0 uil uil-arrow-right text-primary h5 me-2"></i>
                                            {{ $item->deskripsi }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endforeach
                        </div>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>
    </section>
    <!--end section-->
    <!-- End -->
</div>

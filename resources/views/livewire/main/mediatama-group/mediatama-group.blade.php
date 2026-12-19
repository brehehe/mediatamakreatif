<div>
    <section class="pt-5 section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
        <!-- Job List Start -->
        <section class="section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="text-center col-12">
                        <div class="pb-2 mb-4 section-title">
                            <h4 class="mb-4 title">Mediatama Group</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="row">
                            @foreach ($group as $item)
                                <div class="pt-2 mt-4 col-12">
                                    <div
                                        class="p-4 border-0 rounded shadow job-box d-md-flex align-items-center position-relative">
                                        <div class="mt-4 ms-md-4 mt-sm-0">
                                            <a href="job-detail-three.html"
                                                class="text-dark h5"><b>{{ $item->judul }}</b></a>
                                            <hr>
                                            <ul class="mt-2 mb-0 list-unstyled">
                                                <li class="mb-0 d-lg-inline text-muted h6">
                                                    <p class="text-dark">{{ $item->deskripsi }}
                                                    </p>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="top-0 mt-3 position-absolute end-0 me-3">
                                            <a href="{{ $item->link }}" target="_Blank" class="btn btn-icon btn-pills btn-soft-primary"><i
                                                    class="align-middle uil uil-window"></i></a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>
        <!--end section-->
        <!-- Job List End -->
    </section>
</div>

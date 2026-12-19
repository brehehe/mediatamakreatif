<div>
    <section class="pt-5 section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
        <!-- Company Detail Start -->
        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="bg-white rounded shadow">
                        <div class="py-5 text-center border-bottom">
                            <img src="{{ asset('storage/' . $profile->foto) }}"
                                class="mx-auto avatar avatar-medium rounded-circle d-block" alt="">
                            <h5 class="mt-3 mb-0">{{ $profile->nama_singkatan }}</h5>
                            <p class="mb-0 text-muted">{{ $profile->nama_perusahaan }}</p>
                        </div>

                        <div class="p-4">
                            <h5>Company Details :</h5>
                            <ul class="mb-4 list-unstyled">
                                <li class="h6"><i data-feather="map-pin"
                                        class="fea icon-sm text-warning me-3"></i><span class="text-muted">Location
                                        :</span> {{ $profile->lokasi }}</li>
                                <li class="h6"><i data-feather="link"
                                        class="fea icon-sm text-warning me-3"></i><span class="text-muted">Company
                                        :</span> {{ $profile->link }}</li>
                            </ul>
                        </div>
                    </div>


                    <div class="pt-2 mt-4">
                        <h4>About us :</h4>
                        {!! $profile->about !!}
                    </div>
                    <div class="pt-2 mt-4 map">
                        <iframe
                            src="{{ $profile->map }}"
                            style="border:0" class="rounded" allowfullscreen=""></iframe>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </div>
            <!--end container-->
        </section>
        <!--end section-->
    </section>
</div>

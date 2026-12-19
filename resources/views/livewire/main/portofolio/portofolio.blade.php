@section('styles')
    <link href="{{ asset('assets') }}/main/css/tobii.min.css" rel="stylesheet" type="text/css" />
@endsection
<div>
    <section class="section"
        style="background: url({{ asset('assets/main/images/real/build.png') }}) bottom no-repeat;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 filters-group-wrap">
                    <div class="filters-group">
                        <ul class="mb-0 text-center container-filter list-inline filter-options">
                            <li class="border rounded list-inline-item categories-name text-dark active"
                                data-group="all">All
                            </li>
                            @foreach ($kategori as $item)
                                <li class="border rounded list-inline-item categories-name text-dark"
                                    data-group="{{ $item->slug }}">
                                    {{ $item->kategori }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <!--end col-->
            </div>
            <!--end row-->

            <div id="grid" class="row">
                @foreach ($portfolio as $item)
                    <div class="pt-2 mt-4 col-lg-4 col-md-6 col-12 picture-item"
                        data-groups='["{{ $item->category->slug }}"]'>
                        <div
                            class="overflow-hidden border-0 rounded card work-container work-grid position-relative d-block">
                            <div class="p-0 card-body">
                                <a href="{{ asset('storage/' . $item->foto) }}" target="_Blank"
                                    class="lightbox d-inline-block" title="">
                                    <img src="{{ asset('storage/' . $item->foto) }}" class="img-fluid"
                                        alt="work-image">
                                </a>
                                <div class="p-3 bg-white content">
                                    <h5 class="mb-1"><a href="portfolio-detail-one.html"
                                            class="text-dark title">{{ $item->judul }}</a></h5>
                                    <h6 class="mb-0 text-muted tag">{{ $item->category->kategori }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <!--end col-->
            </div>
            <!--end row-->
        </div>
        <!--end container-->
    </section>
</div>
@push('scripts')
    <script src="{{ asset('assets') }}/main/js/switcher.js"></script>
    <script src="{{ asset('assets') }}/main/js/shuffle.min.js"></script>
    <script src="{{ asset('assets') }}/main/js/tobii.min.js"></script>
@endpush

<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Komentar</div>
                    <div class="fw-medium text-muted">Mediatama Kreatif</div>
                </div>
                <div class="col-6 text-end">
                    {{--<div class="my-2 btn-group">
                        <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-success"><i class="fa-solid fa-plus me-2"></i> Tambah</a>
                    </div>--}}
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Table Komentar</h3>
            </div>
            <div class="block-content">
                @include('livewire.admin.components.show-search')
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr>
                            <th class="text-center">
                                #
                            </th>
                            <th>Email</th>
                            <th>Nama</th>
                            <th>Subject</th>
                            <th>Pesan</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($komentar as $result)
                        <tr>
                            <td class="text-center font-size-sm">
                                <strong>{{ $komentar->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                            </td>
                            <td class="font-size-sm">
                                {{ $result->email }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->nama }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->subject }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->pesan }}
                            </td>
                            <td class="text-center font-size-sm">
                                <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete({{ $result->id }})" class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Footer -->
            <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                <div class="row">
                    <div class="col-6 d-flex align-item-center">
                        Showing {{ $komentar->firstItem() }} to {{ $komentar->lastItem() }} out of {{ $komentar->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $komentar->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

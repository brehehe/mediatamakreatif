<div>
    @include('livewire.admin.pesan.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Pesanan</div>
                    <div class="fw-medium text-muted">Mediatama Kreatif</div>
                </div>
                <div class="col-6 text-end">
                    {{-- <div class="my-2 btn-group">
                        <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-success"><i class="fa-solid fa-plus me-2"></i> Tambah</a>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Table Pesanan</h3>
            </div>
            <div class="block-content">
                <div class="row">
                    <div class="col-8">
                        <div class="row">
                            <div class="mb-3 col-2 d-flex">
                                <select class="form-select" wire:model="perPage">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>
                            <div class="mb-3 col-4 d-flex">
                                <select class="form-select" wire:model="layanan">
                                    <option value=" "> -> Pilih Pesanan <- </option>
                                    <option value="website">Website</option>
                                    <option value="desain-grafis">Desain Grafis</option>
                                    <option value="animasi">Animasi</option>
                                    <option value="video">Video</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-regular fa-magnifying-glass"></i></span>
                            <input class="form-control" type="text" placeholder="Cari Sesuatu.." wire:model="search">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr>
                            <th class="text-center">
                                #
                            </th>
                            <th>Nama Depan</th>
                            <th>Nama Belakang</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customer as $result)
                            <tr>
                                <td class="text-center font-size-sm">
                                    <strong>{{ $customer->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->nama_depan }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->nama_belakang }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->email }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->alamat }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#modal" wire:click="modal({{ $result->id }})"> <i
                                            class="fa-solid fa-eye"></i></button>
                                    <button
                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                        wire:click="delete_pesan({{ $result->id }})"
                                        class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip"
                                        title="Hapus">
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
                        Showing {{ $customer->firstItem() }} to {{ $customer->lastItem() }} out of
                        {{ $customer->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $customer->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

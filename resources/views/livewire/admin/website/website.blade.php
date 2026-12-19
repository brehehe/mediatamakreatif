<div>
    @include('livewire.admin.website.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Website</div>
                    <div class="fw-medium text-muted">PT Mediatama Kreatif Solusindo</div>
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
        <div class="block block-rounded row g-0 block-fx-shadow">
            <ul class="nav nav-tabs nav-tabs-block flex-md-column col-md-2">
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start {{ $type == 'website' ? 'active' : null }}"
                        wire:click="changemount('website')">
                        <i class="opacity-50 fa-solid fa-fw fa-users me-1 d-none d-sm-inline-block"></i> Layanan
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start {{ $type == 'macam' ? 'active' : null }}"
                        wire:click="changemount('macam')">
                        <i class="opacity-50 fa-solid fa-fw fa-tags me-1 d-none d-sm-inline-block"></i> Macam
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start {{ $type == 'harga' ? 'active' : null }}"
                        wire:click="changemount('harga')">
                        <i class="opacity-50 fa-solid fa-fw fa-shop me-1 d-none d-sm-inline-block"></i> Harga
                    </button>
                </li>
            </ul>
            <div class="tab-content col-md-10">
                <div class="block-content tab-pane {{ $type == 'website' ? 'active' : null }}">
                    <div class="row">
                        <div class="col-6">
                            <h4 class="fw-semibold">Layanan Website</h4>
                        </div>
                        <div class="col-6 text-end">
                            @if (Request::is('admin/website/website/edit'))
                                <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-primary btn-sm"
                                    wire:click="submit">
                                    <i class="fa-solid fa-check me-2"></i> Submit
                                </a>
                            @else
                                <a href="/admin/website/website/edit"
                                    class="btn rounded-pill btn-hero {{ $result ? 'btn-warning' : 'btn-success' }} btn-sm">
                                    @if ($result)
                                        <i class="fa-solid fa-pencil-alt me-2"></i> Edit
                                    @else
                                        <i class="fa-solid fa-plus me-2"></i> Tambah
                                    @endif
                                </a>
                            @endif
                        </div>
                    </div>
                    @if ($result)
                        <p class="fs-sm">
                            {{ $result->judul }}
                        </p>
                        <img src="{{ asset('storage/' . $result->foto) }}" style="height: 300px;object-fit: contain;">
                        <p class="fs-sm">
                            {{ $result->deskripsi }}
                        </p>
                    @endif
                </div>
                <div class="block-content tab-pane {{ $type == 'macam' ? 'active' : null }}">
                    @if ($result)
                        <div class="block block-rounded block-fx-shadow">
                            <div class="block-header block-header-default">
                                <h3 class="block-title">Form Macam</h3>
                            </div>
                            <div class="block-content block-content-full">
                                <form wire:submit.prevent="submit">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-4">
                                                <label class="form-label">Link <span
                                                        class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('link') is-invalid @enderror"
                                                    placeholder="Link" wire:model.defer="link">
                                                <span class="text-secondary fs-sm"><i
                                                        class="fa-solid fa-circle-info fa-fw"></i> Link</span>
                                                @error('link')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-4">
                                                <label class="form-label">Jenis <span
                                                        class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('jenis') is-invalid @enderror"
                                                    placeholder="Jenis" wire:model.defer="jenis">
                                                <span class="text-secondary fs-sm"><i
                                                        class="fa-solid fa-circle-info fa-fw"></i> Jenis</span>
                                                @error('jenis')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-4">
                                                <label class="form-label">Judul <span
                                                        class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('judul') is-invalid @enderror"
                                                    placeholder="Judul" wire:model.defer="judul">
                                                <span class="text-secondary fs-sm"><i
                                                        class="fa-solid fa-circle-info fa-fw"></i> Judul</span>
                                                @error('judul')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @if (!$data_id)
                                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100"
                                            type="submit">
                                            <i class="fa-solid fa-plus me-2"></i> Tambah
                                        </button>
                                    @else
                                        <div class="row">
                                            <div class="col-6">
                                                <button class="btn rounded-pill btn-hero btn-alt-secondary btn-sm w-100"
                                                    type="button" wire:click="clear">
                                                    <i class="fa-solid fa-plus fa-x me-2"></i> Batal
                                                </button>
                                            </div>
                                            <div class="col-6">
                                                <button class="btn rounded-pill btn-hero btn-warning btn-sm w-100"
                                                    type="submit">
                                                    <i class="fa-solid fa-plus fa-pencil-alt me-2"></i> Perbarui
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </form>
                            </div>
                        </div>
                        <div class="block block-rounded block-fx-shadow">
                            <div class="block-header block-header-default">
                                <h3 class="block-title">Table Macam</h3>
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
                                            <th>Link</th>
                                            <th>Jenis</th>
                                            <th>Judul</th>
                                            <th>Opsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($macam as $result)
                                            <tr>
                                                <td class="text-center font-size-sm">
                                                    <strong>{{ $macam->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $result->link }}
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $result->jenis }}
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $result->judul }}
                                                </td>
                                                <td class="text-center font-size-sm">
                                                    <a href="javascript:void(0)"
                                                        class="btn btn-pill btn-sm btn-warning btn-air-warning"
                                                        title="Edit" wire:click="edit({{ $result->id }})">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <button
                                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                        wire:click="delete({{ $result->id }})"
                                                        class="btn btn-pill btn-sm btn-danger btn-air-danger"
                                                        data-toggle="tooltip" title="Hapus">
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
                                        Showing {{ $macam->firstItem() }} to {{ $macam->lastItem() }} out of
                                        {{ $macam->total() }} results
                                    </div>
                                    <div class="col-6 text-end float-end pull-end">
                                        {{ $macam->links('vendor.livewire.bootstrap') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="block-content tab-pane {{ $type == 'harga' ? 'active' : null }}">
                    @if ($result)
                        <div class="block block-rounded block-fx-shadow">
                            <div class="block-header block-header-default">
                                <h3 class="block-title">Form Harga</h3>
                            </div>
                            <div class="block-content block-content-full">
                                <form wire:submit.prevent="submit_paket">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-4">
                                                <label class="form-label">Nama Paket <span
                                                        class="text-danger">*</span></label>
                                                <input type="text"
                                                    class="form-control @error('nama_paket') is-invalid @enderror"
                                                    placeholder="Nama Paket" wire:model.defer="nama_paket">
                                                <span class="text-secondary fs-sm"><i
                                                        class="fa-solid fa-circle-info fa-fw"></i> Nama Paket</span>
                                                @error('nama_paket')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-4">
                                                <label class="col-sm-3 col-form-label">
                                                    Harga <span class="text-danger">*</span>
                                                    <span class="text-secondary fs-sm d-block">1000000</span>
                                                </label>
                                                <input class="form-control @error('harga') is-invalid @enderror"
                                                    type="text" placeholder="Harga..." wire:model.defer="harga">
                                                <span class="text-secondary fs-sm"><i
                                                        class="fa-solid fa-circle-info fa-fw"></i> Harga</span>
                                                @error('harga')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="mb-4">
                                                <label class="form-label">Detail <span
                                                        class="text-danger">*</span>
                                                    <span class="text-secondary fs-sm d-block">Bulan /
                                                        Tahun</span></label>
                                                <input type="text"
                                                    class="form-control @error('per') is-invalid @enderror"
                                                    placeholder="Detail" wire:model.defer="per">
                                                <span class="text-secondary fs-sm"><i
                                                        class="fa-solid fa-circle-info fa-fw"></i> Detail</span>
                                                @error('per')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    @if (!$data_id)
                                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100"
                                            type="submit">
                                            <i class="fa-solid fa-plus me-2"></i> Tambah
                                        </button>
                                    @else
                                        <div class="row">
                                            <div class="col-6">
                                                <button
                                                    class="btn rounded-pill btn-hero btn-alt-secondary btn-sm w-100"
                                                    type="button" wire:click="clear">
                                                    <i class="fa-solid fa-plus fa-x me-2"></i> Batal
                                                </button>
                                            </div>
                                            <div class="col-6">
                                                <button class="btn rounded-pill btn-hero btn-warning btn-sm w-100"
                                                    type="submit">
                                                    <i class="fa-solid fa-plus fa-pencil-alt me-2"></i> Perbarui
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </form>
                            </div>
                        </div>
                        <div class="block block-rounded block-fx-shadow">
                            <div class="block-header block-header-default">
                                <h3 class="block-title">Table Harga</h3>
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
                                            <th>Nama Paket</th>
                                            <th>Harga</th>
                                            <th>Bulan/Tahun</th>
                                            <th>Opsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($price as $result)
                                            <tr>
                                                <td class="text-center font-size-sm">
                                                    <strong>{{ $price->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $result->nama_paket }}
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $result->harga }}
                                                </td>
                                                <td class="font-size-sm">
                                                    {{ $result->per }}
                                                </td>
                                                <td class="text-center font-size-sm">
                                                    <a href="/admin/website/{{ $result->id }}/detail"
                                                        class="btn btn-pill btn-sm btn-primary btn-air-primary"
                                                        title="Edit">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </a>
                                                    <a href="javascript:void(0)"
                                                        class="btn btn-pill btn-sm btn-warning btn-air-warning"
                                                        title="Edit" wire:click="edit_paket({{ $result->id }})">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <button
                                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                        wire:click="delete_paket({{ $result->id }})"
                                                        class="btn btn-pill btn-sm btn-danger btn-air-danger"
                                                        data-toggle="tooltip" title="Hapus">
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
                                        Showing {{ $price->firstItem() }} to {{ $price->lastItem() }} out of
                                        {{ $price->total() }} results
                                    </div>
                                    <div class="col-6 text-end float-end pull-end">
                                        {{ $price->links('vendor.livewire.bootstrap') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

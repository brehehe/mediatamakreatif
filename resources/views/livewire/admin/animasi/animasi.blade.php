<div>
    @include('livewire.admin.animasi.modal')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Animasi</div>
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
                    <button class="nav-link text-md-start {{ $type == 'animasi' ? 'active' : null }}"
                        wire:click="changemount('animasi')">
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
                <div class="block-content tab-pane {{ $type == 'animasi' ? 'active' : null }}">
                    <div class="row">
                        <div class="col-6">
                            <h4 class="fw-semibold">Layanan Animasi</h4>
                        </div>
                        <div class="col-6 text-end">
                            @if (Request::is('admin/animasi/animasi/edit'))
                                <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-primary btn-sm"
                                    wire:click="submit">
                                    <i class="fa-solid fa-check me-2"></i> Submit
                                </a>
                            @else
                                <a href="/admin/animasi/animasi/edit"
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
                                        <div class="mb-4 col-12">
                                            <label class="col-sm-3 col-form-label">Tipe Album</label>
                                            <div class="col-sm-12">
                                                <div class="form-check-inline radio radio-primary">
                                                    <input class="form-check-input @error('tipe') is-invalid @enderror"
                                                        type="radio" name="tipe" id="Link" value="0" wire:model="tipe">
                                                    <label class="form-check-label" for="Link">Link</label>
                                                </div>
                                                <div class="form-check-inline radio radio-primary">
                                                    <input class="form-check-input @error('tipe') is-invalid @enderror"
                                                        type="radio" name="tipe" id="file" value="1" wire:model="tipe">
                                                    <label class="form-check-label" for="file">File</label>
                                                </div>
                                                @error('tipe')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="mb-4 col-12">
                                            @if ($tipe == '0')
                                                <label class="form-label">Link <span
                                                        class="text-danger">*</span></label>
                                                <textarea class="form-control @error('link') is-invalid @enderror"
                                                    wire:model.defer="link" placeholder="T3E9Wjbq44E"></textarea>
                                                <span
                                                    class="text-secondary">*https://www.youtube.com/watch?v=???????????????</span>
                                                @error('link')<span
                                                        class="invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            @elseif($tipe == '1')
                                                <div class="mb-4">
                                                    <label class="form-label">Video <span
                                                            class="text-danger">*</span></label>
                                                    <div x-data="{ isUploading: false, progress: 0 }"
                                                        x-on:livewire-upload-start="isUploading = true"
                                                        x-on:livewire-upload-finish="isUploading = false"
                                                        x-on:livewire-upload-error="isUploading = false"
                                                        x-on:livewire-upload-progress="progress = $event.detail.progress">
                                                        <input wire:model.lazy="video"
                                                            class="@error('video') is-invalid @enderror" type="file">
                                                        <div x-show="isUploading">
                                                            <progress max="100" x-bind:value="progress"></progress>
                                                        </div>
                                                    </div>
                                                    @error('video') <span
                                                            class="invalid-feedback d-block">*{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            @endif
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
                                            <th>Icon</th>
                                            <th>Judul</th>
                                            <th>Opsi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($macam as $result)
                                            <tr class="text-center">
                                                <td class="text-center font-size-sm">
                                                    <strong>{{ $macam->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                                </td>
                                                <td class="font-size-sm">
                                                    @if ($result->tipe == '0')
                                                        Youtobe
                                                    @elseif ($result->tipe == '1')
                                                        File
                                                    @endif
                                                </td>
                                                <td class="font-size-sm">
                                                    @if ($result->tipe == '0')
                                                        <iframe class="w-50" height="150"
                                                            src="https://www.youtube.com/embed/{{ $result->link }}"
                                                            title="YouTube video player" frameborder="0"
                                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                            allowfullscreen></iframe>
                                                    @elseif ($result->tipe == '1')
                                                        <video class="w-50" height="150" controls>
                                                            <source src="{{ asset('storage/' . $result->video) }}"
                                                                type="video/mp4">
                                                            Your browser does not support the video tag.
                                                        </video>
                                                    @endif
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
                                                        class="fa-solid fa-circle-info fa-fw"></i> Nama
                                                    Paket</span>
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
                                                        class="fa-solid fa-circle-info fa-fw"></i>
                                                    Harga</span>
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
                                                        class="fa-solid fa-circle-info fa-fw"></i>
                                                    Detail</span>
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
                                                    <a href="/admin/animasi/{{ $result->id }}/detail"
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

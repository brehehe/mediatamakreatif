<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Mediatama Group</div>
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
                <h3 class="block-title">Form Mediatama Group</h3>
            </div>
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Link
                                    <span class="text-secondary fs-sm d-block">*Tambahkan https / http</span>
                                    <span class="text-secondary fs-sm d-block">Contoh : https://link/</span>
                                </label>
                                <input type="text" class="form-control" placeholder="Link" wire:model.defer="link">
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                    Link</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Nama <span class="text-danger">*</span>
                                    <span class="text-secondary fs-sm d-block">*Nama Mediatama Group</span>
                                    <span class="text-secondary fs-sm d-block">Contoh : Medayu Makmur, Creative
                                        News</span></label>
                                <input type="text" class="form-control @error('judul') is-invalid @enderror"
                                    placeholder="Nama " wire:model.defer="judul">
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i> Nama
                                </span>
                                @error('judul')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-4">
                                <label class="form-label">Deskripsi <span class="text-danger">*</span>
                                    <span class="text-secondary fs-sm d-block">*Deskripsi Mediatama Group</span>
                                </label>
                                <textarea wire:model.defer="deskripsi"
                                    class="form-control @error('deskripsi') is-invalid @enderror"></textarea>
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i>
                                    Deskripsi</span>
                                @error('deskripsi')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    @if (!$data_id)
                        <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" type="submit">
                            <i class="fa-solid fa-plus me-2"></i> Tambah
                        </button>
                    @else
                        <div class="row">
                            <div class="col-6">
                                <button class="btn rounded-pill btn-hero btn-alt-secondary btn-sm w-100" type="button"
                                    wire:click="clear">
                                    <i class="fa-solid fa-plus fa-x me-2"></i> Batal
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn rounded-pill btn-hero btn-warning btn-sm w-100" type="submit">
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
                <h3 class="block-title">Table Mediatama Group</h3>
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
                            <th>Nama </th>
                            <th>Deskripsi</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($group as $result)
                            <tr>
                                <td class="text-center font-size-sm">
                                    <strong>{{ $group->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                </td>
                                <td class="font-size-sm">
                                    @if (!empty($result->link))
                                        <a href="{{ $result->link }}" target="_Blank">Link</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->judul }}
                                </td>
                                <td class="font-size-sm">
                                    {{ $result->deskripsi }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <a href="javascript:void(0)" class="btn btn-pill btn-sm btn-warning btn-air-warning"
                                        title="Edit" wire:click="edit({{ $result->id }})">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button
                                        onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                        wire:click="delete({{ $result->id }})"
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
                        Showing {{ $group->firstItem() }} to {{ $group->lastItem() }} out of
                        {{ $group->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $group->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

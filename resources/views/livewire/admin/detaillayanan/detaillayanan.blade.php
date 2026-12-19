<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Detail Layanan</div>
                    <div class="fw-medium text-muted">Mediatama Kreatif</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        <a href="/admin/layanan-kami/data" class="btn rounded-pill btn-hero btn-success"><i class="fa-solid fa-arrow-to-left me-2"></i> Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Form Faq</h3>
            </div>
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-4">
                                <label class="form-label">Judul <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('judul_layanan') is-invalid @enderror" placeholder="Judul" wire:model.defer="judul_layanan">
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i> Judul</span>
                                @error('judul_layanan')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-4">
                                <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                <textarea wire:model.defer="deskripsi_layanan" class="form-control @error('deskripsi_layanan') is-invalid @enderror"></textarea>
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i> Deskripsi</span>
                                @error('deskripsi_layanan')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @if(!$data_id)
                    <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" type="submit">
                        <i class="fa-solid fa-plus me-2"></i> Tambah
                    </button>
                    @else
                    <div class="row">
                        <div class="col-6">
                            <button class="btn rounded-pill btn-hero btn-alt-secondary btn-sm w-100" type="button" wire:click="clear">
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
                <h3 class="block-title">Table Detail Layanan</h3>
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
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faqs as $result)
                        <tr>
                            <td class="text-center font-size-sm">
                                <strong>{{ $faqs->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                            </td>
                            <td class="font-size-sm">
                                {{ $result->judul_layanan }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->deskripsi_layanan }}
                            </td>
                            <td class="text-center font-size-sm">
                                <a href="javascript:void(0)" class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit" wire:click="edit({{ $result->id }})">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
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
                        Showing {{ $faqs->firstItem() }} to {{ $faqs->lastItem() }} out of {{ $faqs->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $faqs->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

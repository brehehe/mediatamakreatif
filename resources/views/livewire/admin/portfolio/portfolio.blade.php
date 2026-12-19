<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Portfolio</div>
                    <div class="fw-medium text-muted">PT Mediatama Kreatif Solusindo</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        @if ($type == 'data')
                            <a href="/admin/portfolio/tambah" class="btn rounded-pill btn-hero btn-success"><i
                                    class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @else
                            <a href="/admin/portfolio/data" class="btn rounded-pill btn-hero btn-dark"><i
                                    class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            @if ($type == 'data')
                <div class="block-header block-header-default">
                    <h3 class="block-title">Table Portfolio</h3>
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
                                <th>Foto</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($servis as $result)
                                <tr>
                                    <td class="text-center font-size-sm">
                                        <strong>{{ $servis->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                    </td>
                                    <td class="font-size-sm">
                                        {{ $result->judul }}
                                    </td>
                                    <td class="font-size-sm">
                                        <a data-fancybox="galeri" data-src="{{ asset('storage/' . $result->foto) }}"
                                            href="javascript:void(0)">Lihat Foto</a>
                                    </td>
                                    <td class="text-center font-size-sm">
                                        <a href="/admin/portfolio/{{ $result->id }}"
                                            class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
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
                <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                    <div class="row">
                        <div class="col-6 d-flex align-item-center">
                            Showing {{ $servis->firstItem() }} to {{ $servis->lastItem() }} out of
                            {{ $servis->total() }} results
                        </div>
                        <div class="col-6 text-end float-end pull-end">
                            {{ $servis->links('vendor.livewire.bootstrap') }}
                        </div>
                    </div>
                </div>
            @elseif($type == 'tambah' || is_numeric($type))
                <div class="block-header block-header-default">
                    <h3 class="block-title">Form Portfolio</h3>
                </div>
                <div class="block-content block-content-full">
                    <form wire:submit.prevent="submit">
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Judul Foto</label>
                            <div class="col-sm-9">
                                <input class="form-control @error('judul') is-invalid @enderror" type="text"
                                    placeholder="Judul Foto..." wire:model.defer="judul">
                                @error('judul')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Pilih Kategori</label>
                            <div class="col-sm-9">
                                <select wire:model.defer="category_id"
                                    class="form-control @error('category_id') is-invalid @enderror">
                                    <option value=" "> -> Pilih Kategori <- </option>
                                        @foreach ($kategori as $item)
                                            <option value="{{ $item->id }}">{{ $item->kategori }}</option>
                                        @endforeach
                                </select>
                                @error('category_id')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Upload Foto</label>
                            <div class="col-sm-9">
                                <div x-data="{ isUploading: false, progress: 0 }"
                                    x-on:livewire-upload-start="isUploading = true"
                                    x-on:livewire-upload-finish="isUploading = false"
                                    x-on:livewire-upload-error="isUploading = false"
                                    x-on:livewire-upload-progress="progress = $event.detail.progress">
                                    <input wire:model.lazy="foto" type="file"
                                        class="form-control @error('foto') is-invalid @enderror">
                                    <div x-show="isUploading">
                                        <progress max="100" x-bind:value="progress"></progress>
                                    </div>
                                </div>
                                @error('foto')<span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Preview Foto</label>
                            <div class="col-sm-9">
                                @if ($foto)
                                    <img src="{{ $foto->temporaryUrl() }}" class="img-rounded"
                                        style="height: 400px;object-fit: contain;">
                                @else
                                    @if (is_numeric($type))
                                        <img src="{{ asset('storage/' . $foto_preview) }}" class="img-rounded"
                                            style="height: 400px;object-fit: contain;">
                                    @endif
                                @endif
                            </div>
                        </div>
                        <button class="btn btn-primary w-100" type="submit" id="submit"><i
                                class="fa-solid fa-check me-2"></i>
                            Submit</button>
                    </form>
                </div>
            @endif
        </div>
        @if (is_numeric($type))
            @include('livewire.admin.portfolio.modal')

        @endif
    </div>
    @push('scripts')
        <script type="text/javascript">
            ClassicEditor
                .create(document.querySelector('#editor'))
                .then(editor => {
                    document.querySelector('#submit').addEventListener('click', () => {
                        let note = $('#editor').data('note');
                        eval(note).set('deskripsi', editor.getData());
                    });
                })
                .catch(error => {});
        </script>
    @endpush
</div>

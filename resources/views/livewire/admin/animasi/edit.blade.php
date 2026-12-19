<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Website</div>
                    <div class="fw-medium text-muted">PT Mediatama Kreatif Solusindo</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                        <a href="/admin/animasi/{{ $type }}" class="btn rounded-pill btn-hero btn-dark btn-sm"><i
                                class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <!-- Header -->
            <div class="block-header block-header-default">
                <h3 class="block-title">{{ $type == 'animasi' ? 'Animasi' : 'Deskripsi Perusahan' }}</h3>
            </div>
            <!-- Body -->
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    @if ($type == 'animasi')
                        <div class="mb-4">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" wire:model.defer="judul" placeholder="Judul...">
                            @error('judul')<span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Foto</label>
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
                            <div class="mt-2">
                                @if ($foto)
                                    <img src="{{ $foto->temporaryUrl() }}" class="w-100 img-rounded"
                                        style="height: 300px;object-fit: contain;">
                                @else
                                    @if ($preview_foto)
                                        <img src="{{ asset('storage/' . $preview_foto) }}" class="w-100 img-rounded"
                                            style="height: 300px;object-fit: contain;">
                                    @endif
                                @endif
                            </div>
                            @error('foto')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Deskripsi</label>
                            <textarea wire:model.defer="deskripsi" class="form-control" placeholder="Deskripsi.."></textarea>
                            @error('deskripsi')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    @elseif($type == 'deskripsi')
                        <div class="mb-4">
                            <label class="form-label">Nama Perusahaan</label>
                            <input type="text" class="form-control" wire:model.defer="nama_perusahaan"
                                placeholder="Nama Perusahaan...">
                            @error('nama_perusahaan')<span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Nama Singkatan</label>
                            <input type="text" class="form-control" wire:model.defer="nama_singkatan"
                                placeholder="Nama Singkatan...">
                            @error('nama_singkatan')<span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Link</label>
                            <input type="text" class="form-control" wire:model.defer="link" placeholder="Link...">
                            @error('link')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" wire:model.defer="lokasi" placeholder="Lokasi...">
                            @error('lokasi')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Maps</label>
                            <textarea wire:model.defer="map" class="form-control" placeholder="Lokasi.."
                                rows="5"></textarea>
                            @error('map')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    @endif
                    <button class="btn rounded-pill btn-hero btn-primary btn-sm w-100" wire:click="submit" id="submit">
                        <i class="fa-solid fa-check me-2"></i> Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
    @if ($type == 'animasi')
        @push('scripts')
            <script type="text/javascript">
                ClassicEditor
                    .create(document.querySelector('#editor'))
                    .then(editor => {
                        document.querySelector('#submit').addEventListener('click', () => {
                            let note = $('#editor').data('note');
                            eval(note).set('about', editor.getData());
                        });
                    })
                    .catch(error => {});
            </script>
        @endpush
    @elseif($type == 'deskripsi')
        @push('scripts')
            <script type="text/javascript">
                ClassicEditor
                    .create(document.querySelector('#editor'))
                    .then(editor => {
                        document.querySelector('#submit').addEventListener('click', () => {
                            let note = $('#editor').data('note');
                            eval(note).set('makna_logo', editor.getData());
                        });
                    })
                    .catch(error => {});
            </script>
        @endpush
    @endif
</div>

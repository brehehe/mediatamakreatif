<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Profile</div>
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
                    <button class="nav-link text-md-start {{ $type == 'profil' ? 'active' : null }}"
                        wire:click="changemount('profil')">
                        <i class="opacity-50 fa-solid fa-fw fa-home me-1 d-none d-sm-inline-block"></i> Profil
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start {{ $type == 'deskripsi' ? 'active' : null }}"
                        wire:click="changemount('deskripsi')">
                        <i class="opacity-50 fa-solid fa-fw fa-tags me-1 d-none d-sm-inline-block"></i> Deskripsi
                    </button>
                </li>
            </ul>
            <div class="tab-content col-md-10">
                <div class="block-content tab-pane {{ $type == 'profil' ? 'active' : null }}">
                    <div class="row">
                        <div class="col-6">
                            <h4 class="fw-semibold">Profil Kantor</h4>
                        </div>
                        <div class="col-6 text-end">
                            @if (Request::is('admin/profil/profil/edit'))
                                <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-primary btn-sm"
                                    wire:click="submit">
                                    <i class="fa-solid fa-check me-2"></i> Submit
                                </a>
                            @else
                                <a href="/admin/profil/profil/edit"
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
                        <img src="{{ asset('storage/' . $result->foto) }}" style="height: 300px;object-fit: contain;">
                        <p class="fs-sm">
                            {!! $result->about !!}
                        </p>
                    @endif
                </div>
                <div class="block-content tab-pane {{ $type == 'deskripsi' ? 'active' : null }}">
                    <div class="row">
                        <div class="col-6">
                            <h4 class="fw-semibold">Dekripsi Kantor</h4>
                        </div>
                        <div class="col-6 text-end">
                            @if (Request::is('admin/profil/deskripsi/edit'))
                                <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-primary btn-sm"
                                    wire:click="submit">
                                    <i class="fa-solid fa-check me-2"></i> Submit
                                </a>
                            @else
                                <a href="/admin/profil/deskripsi/edit"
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
                        <div class="mb-4">
                            <label class="form-label">Nama Perusahaan</label>
                            <input type="text" class="form-control" wire:model.defer="nama_perusahaan"
                                placeholder="Nama Perusahaan..." readonly>
                            @error('nama_perusahaan')<span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Nama Singkatan</label>
                            <input type="text" class="form-control" wire:model.defer="nama_singkatan"
                                placeholder="Nama Singkatan..." readonly>
                            @error('nama_singkatan')<span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Link</label>
                            <input type="text" class="form-control" wire:model.defer="link" placeholder="Link..." readonly>
                            @error('link')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" wire:model.defer="lokasi" placeholder="Lokasi..." readonly>
                            @error('lokasi')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Maps</label>
                            <textarea wire:model.defer="map" class="form-control" placeholder="Lokasi.." readonly rows="5"></textarea>
                            @error('map')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

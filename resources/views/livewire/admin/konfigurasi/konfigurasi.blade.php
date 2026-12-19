<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Konfigurasi</div>
                    <div class="fw-medium text-muted">PT Mediatama Kreatif Solusindo</div>
                </div>
                <div class="col-6 text-end">
                    <div class="my-2 btn-group">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Form Konfigurasi</h3>
            </div>
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Alamat</label>
                        <div class="col-sm-9">
                            <input class="form-control @error('alamat') is-invalid @enderror" type="text"
                                placeholder="Alamat..." wire:model.defer="alamat">
                            @error('alamat')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">
                            No. Telp
                            <span class="text-secondary fs-sm d-block">*Gunakan Awalan Kode Negara</span>
                            <span class="text-secondary fs-sm d-block">Contoh : 62xxx</span>
                        </label>
                        <div class="col-sm-9">
                            <input class="form-control @error('no_telp') is-invalid @enderror" type="text"
                                placeholder="No Telp..." wire:model.defer="no_telp">
                            @error('no_telp')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">E-Mail</label>
                        <div class="col-sm-9">
                            <input class="form-control @error('email') is-invalid @enderror" type="email"
                                placeholder="E-Mail..." wire:model.defer="email">
                            @error('email')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Place G-Maps</label>
                        <div class="col-sm-9">
                            <textarea wire:model.defer="maps"
                                class="form-control @error('maps') is-invalid @enderror"
                                placeholder="Maps..."></textarea>
                            @error('maps')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Embed G-Maps</label>
                        <div class="col-sm-9">
                            <textarea wire:model.defer="embed"
                                class="form-control @error('embed') is-invalid @enderror"
                                placeholder="Embed..."></textarea>
                            @error('embed')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Deskripsi</label>
                        <div class="col-sm-9">
                            <textarea wire:model.defer="deskripsi"
                                class="form-control @error('deskripsi') is-invalid @enderror"
                                placeholder="Dekripsi..."></textarea>
                            @error('deskripsi')<span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <button class="btn btn-primary w-100" type="submit" id="submit"><i
                            class="fa-solid fa-check me-2"></i> Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

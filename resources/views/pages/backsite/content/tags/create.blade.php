<div id="create-modal-tags" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Buat Tag</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('backsite.tags.store') }}" method="post" id="form-create-tags">
                @csrf
                <div class="modal-body">
                    <div class="message"></div>
                    <div class="row mb-3">
                        <label class="col-form-label col-lg-2">
                            Nama <span class="text-danger">*</span>
                        </label>
                        <div class="col-lg-10">
                            <div class="form-control-feedback">
                                <input type="text" class="form-control" name="name" placeholder="Nama Tag"
                                    value="{{ old('name') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-form-label col-lg-2">
                            Pilih Domain <span class="text-danger">*</span>
                        </label>
                        <div class="col-lg-10">
                            <div class="form-control-feedback">
                                <select id="domain" class="form-control select" name="domain[]" multiple="multiple">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-link text-secondary" id="btn-cancel-save-tags"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-teal" id="btn-save-tags">
                        <i class="ph-floppy-disk me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

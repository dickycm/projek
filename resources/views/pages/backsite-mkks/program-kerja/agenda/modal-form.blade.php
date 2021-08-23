    <!-- ========== MODAL ADD/EDIT ========== -->
    <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="">Form Agenda</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- general form elements -->
                    <form action="" method="POST" id="form-agenda">
                        <input type="hidden" name="id" id="id-agenda" value="">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="title">Judul</label>
                                <input id="txt-title" class="form-control" type="text" name="title" autocomplete="off"
                                    placeholder="Masukkan Judul">
                            </div>
                            <div class="form-group">
                                <label for="deskripsi">Konten</label>
                                <textarea id="deskripsi" class="form-control ckeditor" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="waktu_agenda">Waktu Agenda</label>
                                        <input id="txt-waktu-agenda" class="form-control" type="text"
                                            name="waktu_agenda" autocomplete="off" placeholder="YY-mm-dd" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label for="custom_domain">Select Domain</label>
                                        <select id="sel-type-domain" class="form-control" name="type_domain">
                                            <option value="1">All Domain</option>
                                            <option value="0">Custom Domain</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group">
                                        <label for="type">Status</label>
                                        <select id="sel-type" class="form-control" name="type"
                                            style="width: 100%">
                                            <option value="0">APPROVAL</option>
                                            <option value="1">URGENT</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group" id="canvas-domain" style="display:none;">
                                <label for="domain">Domain</label>
                                <select id="sel-domain" class="form-control" name="domain[]" multiple="multiple"
                                    style="width:100%;">
                                </select>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label>Select Schedule</label>
                                        <select id="sel-type-schedule" class="form-control" name="type_schedule">
                                            <option value="0">Rilis Sekarang</option>
                                            <option value="1">Custom Schedule</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group" id="canvas-jadwal" style="display:none;">
                                        <label for="jadwal_tayang">Jadwal Tayang</label>
                                        <input id="txt-jadwal-tayang" class="form-control" type="text"
                                            name="jadwal_tayang" autocomplete="off" placeholder="YY-mm-dd" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-danger float-left" data-dismiss="modal"
                                    aria-label="Close" id="btn-close">
                                    Close
                                </button>
                            </div>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-secondary float-left btn-control " id="btn-draf">
                                    <i class="fas fa-drafting-compass"></i> Draf
                                </button>
                            </div>
                            <button type="submit" class="btn btn-primary float-right mr-1 btn-control" id="btn-save">
                                <i class="fas fa-paper-plane "></i> Kirim
                            </button>
                        </div>
                    </form>
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- ========== END MODAL ADD/EDIT========== -->

    <!-- ========== MODAL DETAIL ========== -->
    <div class="modal fade" id="preview" tabindex="-1" aria-labelledby="previewLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewLabel"><i class="fas fa-eye"></i> Preview</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="modal-content">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ========== END MODAL DETAIL ========== -->

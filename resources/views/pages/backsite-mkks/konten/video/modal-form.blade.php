<!-- modal tambah -->
<div class="modal fade" id="modal-lg" role="dialog" aria-labelledby="" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="">Form Video</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <form id="form-video" action="" method="POST" enctype="multipart/form-data"
                    accept-charset="utf-8">
                    @csrf
                    <input type="hidden" name="id" id="id-video" value="">
                    <div class="form-group col-md-12 padding-0">
                        <label for="judul" style="font-weight: bold; ">Judul Video</label>
                        <input type="text" id="txt-title" name="title" class="effect-2 form-control"
                            placeholder="Masukkan Judul Video" required>
                    </div>
                    <div class="form-group col-md-12 padding-0">
                        <label for="fileupload" style="font-weight: bold;">Upload Video</label>
                        <div id="PreviewVideo"></div>
                        <center>
                            <button type="button" style="display: none;" id="btnCreateThumb" class="btn btn-raised btn-flat btn-success ripple-effect" onclick="getThumb()">Jadikan
                                Thumbnail
                            </button>
                        </center>
                        <div class="custom-file mt-3">
                            <input type="file" class="input-upload file_multi_video custom-file-input btn btn-primary"
                                id="fileupload" name="video" accept="video/*, video/x-matroska">
                            <label class="custom-file-label text-center" for="fileupload"><i class="fas fa-video"></i>
                                Pilih Video</label>
                        </div>
                    </div>
                    <div class="form-group col-md-12 padding-0">
                        <label for="thumbnail" style="font-weight: bold;">Thumbnail</label>
                        <img style="width: 100%;height: auto;display:none;" id="thumbnail-src" src="">
                        <input type="hidden" name="thumbnail" id="thumbnail" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="custom_domain">Select Domain</label>
                                <select id="sel-type-domain" class="form-control" name="type_domain">
                                    <option value="1">All Domain</option>
                                    <option value="0">Custom Domain</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Select Schedule</label>
                                <select id="sel-type-schedule" class="form-control" name="type_schedule">
                                    <option value="0">Rilis Sekarang</option>
                                    <option value="1">Custom Schedule</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group" id="canvas-domain" style="display:none;">
                                <label for="domain">Domain</label>
                                <select id="sel-domain" class="form-control" name="domain[]" multiple="multiple"
                                    style="width:100%;">
                                </select>
                            </div>
                            <div class="form-group" id="canvas-jadwal" style="display:none;">
                                <label for="jadwal_tayang">Jadwal Tayang</label>
                                <input id="txt-jadwal-tayang" class="form-control" type="text"
                                    name="jadwal_tayang" autocomplete="off" placeholder="YY-mm-dd" value="">
                            </div>
                        </div>
                    </div>
                    
                    {{-- <div class="form-group col-md-12 padding-0">
                        <label for="tayang" style="font-weight: bold; ">Jadwal Tayang</label>
                        <select class="form-control" style="width: 100%;" id="pilih_tayang"
                            name="pilih_tayang">
                            <option value="0" selected>Now</option>
                            <option value="1">Pilih Jadwal</option>
                        </select>
                    </div> --}}
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="type">Status</label>
                            <select id="sel-type" class="form-control" name="type"
                                style="width: 100%">
                                <option value="0">APPROVAL</option>
                                <option value="1">URGENT</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group col-md-12 padding-0">
                        <label for="keterangan" style="font-weight: bold; ">Keterangan</label>
                        <textarea placeholder="Masukkan Keterangan Tentang Video" name="deskripsi" rows="4" cols="20"
                            class="form-control effect-9 form-text" id="deskripsi" required></textarea>
                        <span class="focus-border"></span>
                    </div>

                    <div class="form-group col-md-12 padding-0">
                        <div class="progress-tambah" style="display:none;">
                            <div class="progress-bar progress-bar-primary progress-bar-striped active"
                                role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                style="width:0%;">
                            </div>
                        </div>
                        <div id="result"></div>
                    </div>

                    <div class="card-footer">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-danger float-left" data-dismiss="modal"
                                aria-label="Close" id="btn-close">
                                Close
                            </button>
                        </div>
                        <div class="btn-group btn-control">
                            <button type="button" class="btn btn-sm btn-secondary float-left " id="btn-draf">
                                <i class="fas fa-drafting-compass"></i> Draf
                            </button>
                        </div>
                        <button type="submit" class="btn btn-primary float-right mr-1 btn-control" id="btn-save">
                            <i class="fas fa-paper-plane "></i> Kirim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

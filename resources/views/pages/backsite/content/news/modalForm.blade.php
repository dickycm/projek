    <!-- ========== MODAL ADD/EDIT ========== -->
    <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- general form elements -->
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Form Article</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="" method="POST" id="form">
                            <input type="hidden" name="id" id="id" value="">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input id="title" class="form-control" type="text" name="title"
                                        autocomplete="off" placeholder="Enter Title">
                                </div>
                                <div class="form-group">
                                    <label for="deskripsi">Paragraf</label>
                                    <textarea id="deskripsi" class="form-control ckeditor" name="deskripsi" rows="3"></textarea>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="custom_domain">Select Domain</label>
                                            <select id="custom_domain" class="form-control" name="custom_domain">
                                                <option value="all">All Domain</option>
                                                <option value="custom">Custom Domain</option>
                                                @if (!$tag->isEmpty())
                                                    @foreach ($tag as $item)
                                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="status_kontent">Status</label>
                                            <select id="status_kontent" class="form-control" name="status_kontent"
                                                style="width: 100%">
                                                <option value="0">APPROVAL</option>
                                                <option value="1">URGENT</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group" id="pilih-domain">
                                    <label for="domain">Domain</label>
                                    <select id="domain" class="form-control" name="domain[]" multiple="multiple"
                                        style="width: 100%">
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="custom_schedule">Select Schedule</label>
                                            <select id="custom_schedule" class="form-control" name="custom_schedule">
                                                <option value="0">Now</option>
                                                <option value="1">Custom Schedule</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group" id="event_jadwal">
                                            <label for="jadwal_tayang">Jadwal Tayang</label>
                                            <input id="jadwal_tayang" class="form-control" type="text"
                                                name="jadwal_tayang" autocomplete="off" placeholder="YY-mm-dd"
                                                value="">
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
                                    <button type="button" class="btn btn-sm btn-secondary float-left " id="btn-draf">
                                        <i class="fas fa-drafting-compass"></i> Draf
                                    </button>
                                </div>
                                <button type="submit" class="btn btn-primary float-right mr-1" id="btn-save">
                                    <i class="fas fa-paper-plane "></i> Send
                                </button>
                            </div>
                        </form>
                    </div>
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

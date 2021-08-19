<!-- ========== MODAL ADD/EDIT ========== -->
<div class="modal fade" id="modal-lg">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="txt-title-modal">Visi Misi MKKS</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- general form elements -->
                <div id="canvas-visimisi" style="display:none;">
                    <div class="form-group">
                        <label>Visi</label>
                        <div id="detailVisi"></div>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label>Misi</label>
                        <div id="detailMisi"></div>
                    </div>
                </div>

                <div id="canvas-agenda" style="display:none;">
                    <table class="table" id="dtable-agenda" width="100%">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Deskripsi Singkat</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <!-- /.card -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- ========== END MODAL ADD/EDIT========== -->
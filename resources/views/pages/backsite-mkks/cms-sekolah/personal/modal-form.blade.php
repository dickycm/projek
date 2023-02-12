<!-- ========== MODAL ANGGOTA MKKS ========== -->
<div class="modal fade" id="modal-anggota-mkks">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="txt-title-modal">Anggota MKKS</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- ========== END MODAL ANGGOTA MKKS========== -->

<!-- ========== MODAL PENGURUS ========== -->
<div class="modal fade" id="modal-pengurus">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="txt-title-modal">Pengurus MKKS</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="body-pengurus">
                <table class="table table-bordered" id="organisasi-table">
                    @php
                        $jabatan = [
                            'KETUA',
                            'WAKIL KETUA',
                            'SEKRETARIS',
                            'WAKIL SEKRETARIS',
                            'BENDAHARA',
                            'WAKIL BENDAHARA',
                            'BIDANG KESKRETARIATAN',
                            'BIDANG MGMP',
                            'BIDANG AKADEMIS PENINGKATAN SDM',
                            'BIDANG HUMAS & PERLENGKAPAN',
                        ];
                    @endphp
                    <tbody id="tbody-organisasi">
                        @foreach ($jabatan as $v)
                            <tr>
                                <td><b>{{ $v }}</b></td>
                                <td id="{{ str_replace(' ', '', str_replace('&', '', $v)) }}"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- ========== END MODAL PENGURUS========== -->

<!-- ========== MODAL MGMP ========== -->
<div class="modal fade" id="modal-mgmp">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="txt-title-modal">MGMP</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered" id="mgmp-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenjang</th>
                            <th>Mata Pelajaran</th>
                            <th>Kode</th>
                            <th>Anggota</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-mgmp">
                    </tbody>
                </table>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- ========== END MODAL MGMP========== -->
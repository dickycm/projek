<!-- ========== MODAL ANGGOTA  ========== -->
<div class="modal fade" id="modal-sarpras">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="card-header-title">Events</h4>

                <!-- Nav -->
                <ul class="nav nav-segment" id="eventsTab" role="tablist">
                    <li class="nav-item " >
                        <a class="nav-link sarpras-item active" id="lahan-tab" data-toggle="tab" href="#lahan" role="tab" data-jenis="lahan">
                            Lahan
                        </a>
                    </li>
                    <li class="nav-item " >
                        <a class="nav-link sarpras-item" id="bangunan-tab" data-toggle="tab" href="#bangunan" role="tab" data-jenis="bangunan">
                            Bangunan
                        </a>
                    </li>
                    <li class="nav-item " >
                        <a class="nav-link sarpras-item" id="ruang-tab" data-toggle="tab" href="#ruang" role="tab" data-jenis="ruang">
                            Ruang
                        </a>
                    </li>
                </ul>
                <!-- End Nav -->
            </div>
            
            <div class="modal-body">
                <input type="hidden" class="npsn-sarpras" value="">
                <div class="tab-content" id="leaderboardTabContent">
                    <div class="tab-pane fade table-responsive show active" id="lahan" role="tabpanel" aria-labelledby="lahan-tab">
                        <table class="table table-stripped table-bordered table-hover" id="dtable-lahan" width="100%">
                            <thead>
                                <tr>
                                    <th>Nama Lahan</th>
                                    <th>Luas Terbuka</th>
                                    <th>Luas Terbangun</th>
                                    <th>Keterangan Kondisi Lahan</th>
                                    <th>Kesesuaian Terhadap Standar (%)</th>
                                </tr>
                            </thead>
                            <tbody>
        
                            </tbody>
                        </table>
                    </div>
        
                    <div class="tab-pane fade table-responsive" id="bangunan" role="tabpanel" aria-labelledby="bangunan-tab">
                        <table class="table table-stripped table-bordered table-hover" id="dtable-bangunan" width="100%">
                            <thead>
                                <tr>
                                    <th>Nama Bangunan</th>
                                    <th>Luas Lantai 1</th>
                                    <th>Luas Lantai 2</th>
                                    <th>Luas Lantai 3</th>
                                    <th>Luas Lantai 4</th>
                                    <th>Luas Lantai 5</th>
                                    <th>Keterangan Kondisi Bangunan</th>
                                    <th>Kesesuaian Terhadap Standar (%)</th>
                                </tr>
                            </thead>
                            <tbody>
        
                            </tbody>
                        </table>
                    </div>
        
                    <div class="tab-pane fade table-responsive" id="ruang" role="tabpanel" aria-labelledby="ruang-tab">
                        <table class="table table-stripped table-bordered table-hover" id="dtable-ruang" width="100%">
                            <thead>
                                <tr>
                                    <th>Nama Ruang</th>
                                    <th>Jenis Ruang</th>
                                    <th>Lebar</th>
                                    <th>Panjang</th>
                                    <th>Kondisi Pencahayaan</th>
                                    <th>Kondisi Udara</th>
                                    <th>Kesesuaian Ruang</th>
                                    <th>Kesesuaian Jenis Barang</th>
                                    <th>Kesesuaian Rasio</th>
                                </tr>
                            </thead>
                            <tbody>
        
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- /.card -->
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- ========== END MODAL ANGGOTA ========== -->


@push('after-script')
<script>

    $('.sarpras-item').click(function () { 
        let jenis = $(this).data('jenis');
        let npsn = $('.npsn-sarpras').val();

        if (jenis == "lahan") 
            elSarpras = $('#dtable-lahan');
        if (jenis == "bangunan") 
            elSarpras = $('#dtable-bangunan');
        if (jenis == "ruang") 
            elSarpras = $('#dtable-ruang');
            
        dtableSarpras(elSarpras, npsn, jenis);
    });
    
    function dtableSarpras(elSarpras = null, npsn, type) {
        let cols = null;
        let colsLahan = [
            { data: 'nama', name: 'nama' },
            { data: 'luas_terbuka', name: 'luas_terbuka' },
            { data: 'luas_terbangun', name: 'luas_terbangun' },
            { data: 'keterangan', name: 'keterangan' },
            { data: 'kesesuaian', name: 'kesesuaian' },
        ];

        let colsBangunan = [
            { data: 'nama', name: 'nama' },
            { data: 'luas_lantai1', name: 'luas_lantai1' },
            { data: 'luas_lantai2', name: 'luas_lantai2' },
            { data: 'luas_lantai3', name: 'luas_lantai3' },
            { data: 'luas_lantai4', name: 'luas_lantai4' },
            { data: 'luas_lantai5', name: 'luas_lantai5' },
            { data: 'keterangan', name: 'keterangan' },
            { data: 'kesesuaian', name: 'kesesuaian' },
        ];

        let colsRuang = [
            { data: 'nama', name: 'nama' },
            { data: 'jenis_ruang', name: 'jenis_ruang' },
            { data: 'lebar', name: 'lebar' },
            { data: 'panjang', name: 'panjang' },
            { data: 'kondisi_pencahayaan', name: 'kondisi_pencahayaan' },
            { data: 'kondisi_udara', name: 'kondisi_udara' },
            { data: 'kesesuaian_ruang', name: 'kesesuaian_ruang' },
            { data: 'kesesuaian_jenis_barang', name: 'kesesuaian_jenis_barang' },
            { data: 'kesesuaian_rasio', name: 'kesesuaian_rasio' },
        ];
        
        if (type == 'lahan') 
            cols = colsLahan;
        if (type == 'bangunan') 
            cols = colsBangunan;
        if (type == 'ruang') 
            cols = colsRuang;

        if (!$.fn.DataTable.isDataTable(elSarpras)) {
            console.log(elSarpras);
            elSarpras.DataTable({
                processing: true,
                autoWidth: true,
                scrollX: true,
                bFilter: true,
                serverSide: true,
                "bLengthChange": true,
                "ajax": {
                    url: '{{ route("backsite-mkks.cms-sekolah.sekolah-binaan.datatable-sarpras") }}',
                    data: function(data) {
                        data.type = type;
                        data.npsn = npsn;
                    }
                },
                columns: cols,
                "drawCallback": function( settings ) {
                    
                }
            });
        }
        elSarpras.DataTable().ajax.reload();
    }
</script>
@endpush

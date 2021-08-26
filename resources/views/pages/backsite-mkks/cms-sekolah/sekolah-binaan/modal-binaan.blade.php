<!-- ========== MODAL ANGGOTA  ========== -->
<div class="modal fade" id="modal-binaan">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title"><i class="fas fa-history nav-icon"></i> Detail Anggota</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                    id="btn-close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-bordered display nowrap w-100" id="dtable-sekolah">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle">No</th>
                            <th class="align-middle">Nama Sekolah</th>
                            <th class="align-middle">Website</th>
                            <th class="align-middle">Sarana dan Prasana</th>
                            <th class="align-middle">Guru</th>
                            <th class="align-middle">Siswa</th>
                            <th class="align-middle">Lainnya</th>
                            <th class="align-middle">Informasi Sekolah</th>
                        </tr>
                    </thead>
                </table>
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
    const elBinaan = $('#dtable-sekolah');
    
    function dtableBinaan(id, show) {
        let info = 1
        let cols = [
            { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false },
            { data: 'nama_sekolah', name: 'nama_sekolah' },
            { data: 'website', name: 'website' },
            { data: 'sarpras', name: 'sarpras' },
            { data: 'guru', name: 'guru' },
            { data: 'siswa', name: 'siswa' },
            { data: 'lainnya', name: 'lainnya' },
            { data: 'informasi_sekolah', name: 'informasi_sekolah' },
        ]

        if (show === true) {
            elBinaan.DataTable({
                processing: true,
                autoWidth: true,
                scrollX: true,
                bFilter: true,
                serverSide: true,
                "bLengthChange": true,
                "ajax": {
                    url: '{{ route("backsite-mkks.cms-sekolah.sekolah-binaan.datatable") }}',
                    data: function(data) {
                        data.id = id;
                    }
                },
                columns: cols,
                "drawCallback": function( settings ) {
                    
                }
            });
        } else {
            elBinaan.DataTable().destroy();
        }
    }
</script>
@endpush

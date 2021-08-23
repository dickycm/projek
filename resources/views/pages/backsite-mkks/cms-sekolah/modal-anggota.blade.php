<!-- ========== MODAL ANGGOTA  ========== -->
<div class="modal fade" id="modal-anggota">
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
                <table class="table" id="dtable-anggota" width="100%">
                    <thead>
                        <tr>
                            <th>Nama Sekolah</th>
                            <th>Kepala Sekolah</th>
                            <th>Jenis Kelamin</th>
                            <th>Jabatan</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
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
    const elAnggota = $('#dtable-anggota');
    
    function dtableAnggota(id, show) {
        let info = 1
        let cols = [
            { data: 'nama_sekolah_link', name: 'nama_sekolah_link' },
            { data: 'kepala_sekolah', name: 'kepala_sekolah' },
            { data: 'jenis_kelamin', name: 'jenis_kelamin' },
            { data: 'jabatan', name: 'jabatan' },
        ]
        
        if (show === true) {
            elAnggota.DataTable({
                processing: true,
                bFilter: true,
                serverSide: true,
                "bLengthChange": true,
                "ajax": {
                    url: '{{ route("backsite-mkks.cms-sekolah.sekolah-binaan.datatable") }}',
                    data: function(data) {
                        data.id = id
                    }
                },
                columns: cols,
                "drawCallback": function( settings ) {
                    
                }
            });
        } else {
            elAnggota.DataTable().destroy();
        }
    }
</script>
@endpush

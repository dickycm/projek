<!-- ========== MODAL ANGGOTA  ========== -->
<div class="modal fade" id="modal-user">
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
                <table class="table" id="dtable-user" width="100%">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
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
    const elUser = $('#dtable-user');
    
    function dtableUser(npsn, type, show) {
        let info = 1
        var jenisKelamin = ['Laki - laki', 'Perempuan'];
        let cols = [
            { data: 'nama', name: 'nama' },
            { data: 'jenis_kelamin', name: 'jenis_kelamin', render:function(row) {
                return jenisKelamin[row] ?? '-';
            }},
        ]
        
        if (show === true) {
            elUser.DataTable({
                processing: true,
                bFilter: true,
                serverSide: true,
                "bLengthChange": true,
                "ajax": {
                    url: '{{ route("backsite-mkks.cms-sekolah.sekolah-binaan.datatable-user") }}',
                    data: function(data) {
                        data.type = type;
                        data.npsn = npsn;
                    }
                },
                paging: true,
                columns: cols,
                "drawCallback": function( settings ) {
                    
                }
            });
        } else {
            elUser.DataTable().destroy();
        }
    }
</script>
@endpush

@extends('layouts.default')

{{-- set title --}}
@section('title', 'Program Kerja')

@section('content')
    <main id="content" role="main" class="main">
        {{-- content --}}
        <div class="content container">
            <div class="page-header">
                {{-- breadcrump --}}
                <div class="row align-items-end pt-lg-5 pt-xl-10">
                    <div class="col-sm mb-2 mb-sm-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-no-gutter">
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item">CMS</li>
                                <li class="breadcrumb-item active" aria-current="page">Program Kerja</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Program Kerja</h3>
                    </div>
                </div>

                <hr class="mb-5">
                    {{-- Table --}}
                    <div class="card">
                        {{-- Header table --}}
                        <div class="card-header">
                            <div class="row justify-content-between align-items-center flex-grow-1">
                                <div class="col-12 col-md">
                                    {{-- title table --}}
                                    <div class="progress" style="margin-bottom: 0px;display: none;">
                                        <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">

                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">Program Kerja</h3>
                                    </div>
                                    @include('pages.backsite-mkks.cms-sekolah.filter')
                                </div>
                            </div>
                        </div>
                        {{-- End Header table --}}

                        {{-- Table --}}
                        <div class="card-body">
                            <table class="table table-striped table-bordered display nowrap w-100" id="pengaturan-table">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle" rowspan="2">No</th>
                                    <th class="align-middle" rowspan="2">Negara</th>
                                    <th class="align-middle" rowspan="2">Prov</th>
                                    <th class="align-middle" rowspan="2">Kab/kota</th>
                                    <th class="align-middle" rowspan="2">Kec</th>
                                    <th class="align-middle" rowspan="2">Kel</th>
                                    <th class="align-middle" rowspan="2">Jenjang</th>
                                    <th class="align-middle" rowspan="2">NPSN</th>
                                    <th class="align-middle" rowspan="2">Nama MKKS</th>
                                    <th class="align-middle" colspan="2">Visi Misi</th>
                                    <th class="align-middle" colspan="2">Agenda</th>
                                    <th class="align-middle" colspan="2">Kalender Pendidikan</th>
                                    {{-- <th class="align-middle" colspan="2">User Pengelola</th> --}}
                                    <th class="align-middle" colspan="2">Total</th>
                                </tr>
                                <tr>
                                    <th class="align-middle">Visi Misi</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Agenda</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Kalender Pendidikan</th>
                                    <th class="align-middle">View</th>
                                    {{-- <th class="align-middle">Admin</th>
                                    <th class="align-middle">Operator</th> --}}
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">View</th>
                                </tr>
                            </thead>
                            </table>
                        </div>
                        {{-- End Table --}}

                    </div>
            </div>
        </div>
        {{--End content --}}
    </main>

@endsection
@include('pages.backsite-mkks.cms-sekolah.program-kerja.modal-form')

@push('after-script')
    <script>
        const el = $('#pengaturan-table')
        isPreview = false
        $(document).ready(function(){
            dtable(el)

            $(document).on('click', '.btn-detail-visimisi', function(e) {
                e.preventDefault();
                isPreview = true
                let id = $(this).data('id')
                let url = "{{ route('backsite-mkks.program-kerja.visi-misi.show') }}"
                let res = getData(url, id)

                $('#detailVisi').html(res.data?.visi);
                $('#detailMisi').html(res.data?.misi);
                $('#txt-title-modal').text('Visi Misi MKKS')

                $('#canvas-visimisi').show()
                $('#modal-lg').modal('show')
            })

            $(document).on('click', '.btn-detail-agenda', function(e) {
                e.preventDefault();
                isPreview = true
                let id = $(this).data('id')
                $('#txt-title-modal').text('Agenda MKKS')
                //$('#detailVisi').html(res.data.visi);
                //$('#detailMisi').html(res.data.misi);
                dtableAgenda(id)
                $('#canvas-agenda').show()
                $('#modal-lg').modal('show')
            })

            $('#modal-lg').on('hidden.bs.modal', function () {
                $('#canvas-visimisi').hide()
                $('#canvas-agenda').hide()
            })
        });

        $('#btn-filter').on('click', function() {
            el.DataTable().draw()
        });

        //--------------------------------------------------------------------------------------//
        //                                   Function Section                                   //
        //--------------------------------------------------------------------------------------//
        function getData(url, id) {
            var json = []
            $.ajax({
                url: url,
                async: false,
                type: 'POST',
                dataType: 'json',
                data: {id: id},
                success:function(data){
                    json = data
                },
                onerror:function(XMLHttpRequest, textStatus, errorThrown) {
            
                }
            });

            return json
        }

        function dtable(el = null) {
            let info = 1
            let cols = [
                { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false },
                { data: 'negara', name: 'negara' },
                { data: 'provinsi', name: 'provinsi' },
                { data: 'kab_kota', name: 'kab_kota' },
                { data: 'kecamatan', name: 'kecamatan' },
                { data: 'desa_kel', name: 'desa_kel' },
                { data: 'jenjang', name: 'jenjang' },
                { data: 'npsn', name: 'npsn' },
                { data: 'm_user.nama', render: function(data, type, row) {
                    let ret = `<a target="_blank" href="http://${row.domain}">${row.m_user.nama}</a>`
                    if (row.domain == "" || row.domain == null)
                        ret = `${row.m_user.nama}`
                    return ret;
                }},
                { 
                    data: 'visimisi_count', render: function(data, type, row) {
                        return `<a href="javascript;" class="btn-detail-visimisi" data-id=${row.id}>${row.visimisi_count}</a>`;
                    },
                    searchable: false 
                },
                { data: 'visimisi_view_count', searchable: false },
                { 
                    data: 'agenda_count', render: function(data, type, row) {
                        return `<a href="javascript;" class="btn-detail-agenda" data-id=${row.id}>${row.agenda_count}</a>`;
                    },
                    searchable: false 
                },
                { data: 'agenda_view_count', searchable: false },
                { 
                    data: null, render: function(data, type, row) {
                        return `<a href="http://${row.domain}/tanggal" _target="blank">${row.kalender_count}</a>`;
                    },
                    searchable: false 
                },
                { 
                    data: null, render: function(data, type, row) {
                        return row.kalender_view_count;
                    },
                    searchable: false 
                },
                /*{ data: 'user_admin_count', searchable: false },
                { data: 'user_operator_count', searchable: false },*/
                {
                    data: null, searchable: false, render: function(data, type, row) {
                    return row.visimisi_count + row.agenda_count + row.user_admin_count + row.user_operator_count;
                }},
                {
                    data: null, searchable: false, render: function(data, type, row) {
                    return row.visimisi_view_count + row.agenda_view_count; //+ row.user_admin_count;
                }}
            ]

            if (!$.fn.DataTable.isDataTable(el)) {
                el.DataTable({
                    processing: true,
                    autoWidth: true,
                    scrollX: true,
                    bFilter: true,
                    serverSide: true,
                    "bLengthChange": true,
                    "ajax": {
                        url: '{{ route("backsite-mkks.cms-sekolah.program-kerja.datatable") }}',
                        data: function(data) {
                            return $.extend({}, data, dataFilter)
                        }
                    },
                    columns: cols,
                    "drawCallback": function( settings ) {
                        
                    }
                });
            }
        }

        function dtableAgenda(id = null) {
            let info = 1
            let cols = [
                { data: 'judul', name: 'judul' },
                { data: 'deskripsi_singkat', name: 'deskripsi' }
            ]

            if (!$.fn.DataTable.isDataTable($('#dtable-agenda'))) {
                $('#dtable-agenda').DataTable({
                    processing: true,
                    bFilter: true,
                    serverSide: true,
                    "bLengthChange": true,
                    "ajax": {
                        url: '{{ route("backsite-mkks.program-kerja.agenda.datatable-agenda-cms") }}',
                        data: function(data) {
                           data.domain_id = id
                        }
                    },
                    columns: cols,
                    "drawCallback": function( settings ) {
                        
                    }
                });
            }
            $('#dtable-agenda').DataTable().ajax.reload()
        }
    </script>
@endpush
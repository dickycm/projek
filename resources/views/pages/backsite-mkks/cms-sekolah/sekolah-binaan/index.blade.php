@extends('layouts.default')

{{-- set title --}}
@section('title', 'Sekolah Binaan')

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
                                <li class="breadcrumb-item active" aria-current="page">Sekolah Binaan</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Sekolah Binaan</h3>
                    </div>
                </div>

                <hr class="mb-5">
                    {{-- Table --}}
                    <div class="card">
                        {{-- @include('pages.backsite-mkks.cms-sekolah.filter') --}}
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
                                        <h3 class="card-header-title">Sekolah Binaan</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Header table --}}

                        {{-- Table --}}
                        <div class="card-body">
                            <table class="table table-striped table-bordered display nowrap w-100" id="mkks-table">
                                <thead class="text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Negara</th>
                                        <th>Prov</th>
                                        <th>Kab/kota</th>
                                        {{-- <th>Kec</th>
                                        <th>Kel</th> --}}
                                        <th>Jenjang</th>
                                        <th>Jumlah Siswa</th>
                                        <th>Jumlah Guru</th>
                                        <th>NPSN</th>
                                        <th>Domain</th>
                                        {{-- <th>Nama MKKS</th> --}}
                                        {{-- <th>Jumlah Anggota Binaan</th> --}}
                                    </tr>
                                </thead>
                                </table>
                            </div>
                        </div>
                        {{-- End Table --}}

                    </div>
            </div>
        </div>
        {{--End content --}}
    </main>

@endsection
@include('pages.backsite-mkks.cms-sekolah.sekolah-binaan.modal-binaan')
@include('pages.backsite-mkks.cms-sekolah.sekolah-binaan.modal-sarpras')
@include('pages.backsite-mkks.cms-sekolah.sekolah-binaan.modal-user')
@include('pages.backsite-mkks.cms-sekolah.sekolah-binaan.modal-informasi')

@push('after-script')
    <script>
        const el = $('#mkks-table')
        var elSarpras = $('#dtable-lahan')

        $(document).ready(function(){
            dtable(el)
        });

        // $('#btn-filter').on('click', function() {
        //     el.DataTable().draw()
        // });

        function dtable(el = null) {
            let info = 1
            let cols = [
                { data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false },
                { data: 'provinsi_id', name: 'negara', render: function(data, type, row){
                    return 'Indonesia'
                }},
                { data: 'provinsi', name: 'provinsi' },
                { data: 'kabupaten', name: 'kabupaten' },
                // { data: 'kecamatan', name: 'kecamatan' },
                // { data: 'desa_kel', name: 'desa_kel' },
                { data: 'jenjang_id', name: 'jenjang_id' },
                { data: 'siswa', name: 'siswa' },
                { data: 'guru', name: 'guru' },
                { data: 'npsn', name: 'npsn' },
                { data: 'website', render: function(data, type, row) {
                    let ret = `<a target="_blank" href="http://${data}">${row.nama_sekolah}</a>`
                    if (data == "" || data == null)
                        ret = `${row.nama_sekolah}`
                    return ret;
                }},
                // { data: 'm_user.nama', render: function(data, type, row) {
                //     let ret = `<a target="_blank" href="http://${row.domain}">${row.m_user.nama}</a>`
                //     if (row.domain == "" || row.domain == null)
                //         ret = `${row.m_user.nama}`
                //     return ret;
                // }},
                // { data: 'anggota_sekolah_count', name: 'anggota_sekolah_count' },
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
                        url: '{{ route("backsite-mkks.cms-sekolah.sekolah-binaan.datatable-mkks-sekolah") }}',
                        data: function(data) {
                            return $.extend({}, data) // dataFilter
                        }
                    },
                    columns: cols,
                    "drawCallback": function( settings ) {

                    }
                });
            }
        }


        $(document).on('click', '.btn-binaan', function(e) {
            e.preventDefault()
            let id = $(this).data('id')
            dtableBinaan(null, false)
            dtableBinaan(id, true)
            $('#modal-binaan').modal('show')
        });

        $(document).on('click', '.btn-sarpras', function(e) {
            e.preventDefault()
            let npsn = $(this).data('npsn')
            $('.npsn-sarpras').val(npsn)
            dtableSarpras(elSarpras, npsn, "lahan")
            $('#modal-sarpras').modal('show')
        });

        $(document).on('click', '.btn-user', function(e) {
            e.preventDefault()
            let npsn = $(this).data('npsn')
            let type = $(this).data('type')

            dtableUser(null, null, false)
            dtableUser(npsn, type, true)
            $('#modal-user').modal('show')
        });

        $(document).on('click', '.btn-informasi', function(e) {
            e.preventDefault()
            let npsn = $(this).data('npsn')
            $.ajax({
                url     : "{{ URL('backsite-mkks/cms-sekolah/sekolah-binaan') }}/"+npsn+"/show-info-sekolah",
                type    : 'GET',
            })
            .done(function(res) {
                informationShow(res.data)
                $('#modal-informasi').modal('show')
            })
            .fail(function() {

            })
            .always(function() {

            });

        });
    </script>
@endpush

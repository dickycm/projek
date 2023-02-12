@extends('layouts.default')

{{-- set title --}}
@section('title', 'Beranda')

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
                                <li class="breadcrumb-item active" aria-current="page">Beranda</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Beranda</h3>
                    </div>
                </div>

                <hr class="mb-5">
                    {{-- Table --}}
                    <div class="card">
                        @include('pages.backsite-mkks.cms-sekolah.filter')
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
                                        <h3 class="card-header-title">Beranda</h3>
                                    </div>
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
                                    <th class="align-middle" rowspan="2">Anggota MKKS</th>
                                    <th class="align-middle" colspan="3">Berita</th>
                                    <th class="align-middle" colspan="3">Galeri</th>
                                    <th class="align-middle" colspan="3">Video</th>
                                    <th class="align-middle" colspan="3">Total</th>
                                </tr>
                                <tr>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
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
@include('pages.backsite-mkks.cms-sekolah.beranda.modal-konten')
@include('pages.backsite-mkks.cms-sekolah.modal-anggota')

@push('after-script')
    <script>
        const el = $('#pengaturan-table')
        const elKonten = $('#dtable-konten');

        $(document).ready(function(){
            dtable(el)
        });

        $('#btn-filter').on('click', function() {
            el.DataTable().draw()
        });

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
                { data: 'anggota_sekolah_count', name: 'anggota_sekolah_count' },
                { data: 'berita_link_count', name: 'berita_count', searchable: false }, 
                { data: 'berita_komentar_count', searchable: false }, 
                { data: 'berita_view_count', searchable: false}, 
                { data: 'galeri_link_count', searchable: false}, 
                { data: 'galeri_komentar_count', searchable: false }, 
                { data: 'galeri_view_count', searchable: false }, 
                { data: 'video_link_count', searchable: false }, 
                { data: 'video_komentar_count', searchable: false }, 
                { data: 'video_view_count', searchable: false }, 
                { data: null, searchable: false , render: function(data, type, row) {
                    return row.berita_count + row.galeri_count + row.video_count;
                }}, 
                { data: null , searchable: false , render: function(data, type, row) {
                    return row.berita_komentar_count + row.galeri_komentar_count + row.video_komentar_count;
                }}, 
                { data: null, searchable: false, render: function(data, type, row) {
                    return row.berita_view_count + row.galeri_view_count + row.video_view_count;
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
                        url: '{{ route("backsite-mkks.cms-sekolah.beranda.datatable") }}',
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

        $(document).on('click', '.btn-konten', function(e) {
            e.preventDefault()
            let id = $(this).data('id')
            let domain = $(this).data('domain')
            let type = $(this).data('type')
            
            dtableKonten(null, null, null, false)
            dtableKonten(id, domain, type, true)
            $('#modal-konten').modal('show')
        });

        function dtableKonten(id, domain, type, show) {
            let info = 1
            let cols = [
                { data: 'judul', name: 'judul' },
                { data: 'log_komentar_count', name: 'log_komentar_count' },
                { data: 'log_viewer_count', name: 'log_viewer_count' },
            ]
            
            if (show === true) {
                elKonten.DataTable({
                    processing: true,
                    bFilter: true,
                    serverSide: true,
                    "bLengthChange": true,
                    "ajax": {
                        url: '{{ route("backsite-mkks.cms-sekolah.beranda.datatable-konten") }}',
                        data: function(data) {
                            data.id = id
                            data.type = type
                            data.domain = domain
                        }
                    },
                    columns: cols,
                    "drawCallback": function( settings ) {
                        
                    }
                });
            } else {
                elKonten.DataTable().destroy();
            }
            
        }

        $(document).on('click', '.btn-anggota', function(e) {
            e.preventDefault()
            let id = $(this).data('id')
            
            dtableAnggota(null, false)
            dtableAnggota(id, true)
            $('#modal-anggota').modal('show')
        });
    </script>
@endpush
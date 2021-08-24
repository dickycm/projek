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
                                        <h3 class="card-header-title">Sekolah Binaan</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Header table --}}

                        {{-- Table --}}
                        <div class="card-body">
                            <table class="table table-striped table-bordered display nowrap w-100" id="sekolah-table">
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
                        </div>
                        {{-- End Table --}}

                    </div>
            </div>
        </div>
        {{--End content --}}
    </main>

@endsection
@include('pages.backsite-mkks.cms-sekolah.sekolah-binaan.modal-user')

@push('after-script')
    <script>
        const el = $('#sekolah-table')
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
                { data: 'nama_sekolah', name: 'nama_sekolah' },
                { data: 'website', name: 'website' },
                { data: 'sarpras', name: 'sarpras' },
                { data: 'guru', name: 'guru' },
                { data: 'siswa', name: 'siswa' },
                { data: 'lainnya', name: 'lainnya' },
                { data: 'informasi_sekolah', name: 'informasi_sekolah' },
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
                        url: '{{ route("backsite-mkks.cms-sekolah.sekolah-binaan.datatable") }}',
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

        $(document).on('click', '.btn-user', function(e) {
            e.preventDefault()
            let id = $(this).data('id')
            
            dtableAnggota(null, false)
            dtableAnggota(id, true)
            $('#modal-anggota').modal('show')
        });
    </script>
@endpush
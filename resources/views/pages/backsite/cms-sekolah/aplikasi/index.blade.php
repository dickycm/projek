@extends('layouts.default')

{{-- set title --}}
@section('title', 'Aplikasi')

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
                            <li class="breadcrumb-item active" aria-current="page">Aplikasi</li>
                        </ol>
                    </nav>
                    <h3 class="page-title">Aplikasi</h3>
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
                                <h3 class="card-header-title">Aplikasi</h3>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Header table --}}

                {{-- Filter Data --}}

                @include('pages.backsite.cms-sekolah.filter')

                {{-- End Filter Data --}}

                {{-- Table --}}
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered display nowrap w-100" id="table">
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
                                    <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                    <th class="align-middle" colspan="15">Aplikasi</th>
                                    <th class="align-middle" rowspan="2">Total Klik</th>
                                </tr>
                                <tr>
                                    <th class="align-middle">SM</th>
                                    <th class="align-middle">Event</th>
                                    <th class="align-middle">JA</th>
                                    <th class="align-middle">Video</th>
                                    <th class="align-middle">MAU</th>
                                    <th class="align-middle">UL</th>
                                    <th class="align-middle">TO</th>
                                    <th class="align-middle">Try</th>
                                    <th class="align-middle">MA</th>
                                    <th class="align-middle">TB</th>
                                    <th class="align-middle">Biz</th>
                                    <th class="align-middle">Scoin</th>
                                    <th class="align-middle">Pit</th>
                                    <th class="align-middle">Kuis</th>
                                    <th class="align-middle">PPDB</th>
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

@push('after-script')
<script>
    $(document).on('ready', function(e) {
        var table = $('#table').DataTable({
            serverSide: true
            , processing: true
            , scrollX: true
            , ajax: {
                url: "{{ route('backsite.aplikasi.datatable') }}"
                , data: function(d) {
                    return $.extend({}, d, dataFilter)
                }

            }
            , columns: [{
                    data: 'DT_RowIndex'
                    , name: 'id'
                    , orderable: false
                    , searchable: false
                }
                , {
                    data: 'negara'
                    , name: 'negara'
                }
                , {
                    data: 'provinsi'
                    , name: 'provinsi'
                }
                , {
                    data: 'kab_kota'
                    , name: 'kab_kota'
                }
                , {
                    data: 'kecamatan'
                    , name: 'kecamatan'
                }
                , {
                    data: 'desa_kel'
                    , name: 'desa_kel'
                }
                , {
                    data: 'jenjang'
                    , name: 'jenjang'
                }
                , {
                    data: 'npsn'
                    , name: 'npsn'
                }
                , {
                    data: 'm_user.nama'
                    , name: 'm_user.nama'
                }
                , {
                    data: 'schoolmedia_count'
                    , searchable: false
                }
                , {
                    data: 'event_count'
                    , searchable: false
                }
                , {
                    data: 'ja_count'
                    , searchable: false
                }
                , {
                    data: 'video_count'
                    , searchable: false
                }
                , {
                    data: 'mau_count'
                    , searchable: false
                }
                , {
                    data: 'ujian_luring_count'
                    , searchable: false
                }
                , {
                    data: 'tes_online_count'
                    , searchable: false
                }
                , {
                    data: 'try_out_count'
                    , searchable: false
                }
                , {
                    data: 'materi_belajar_count'
                    , searchable: false
                }
                , {
                    data: 'tes_bakat_count'
                    , searchable: false
                }
                , {
                    data: 'biz_count'
                    , searchable: false
                }
                , {
                    data: 'scoin_count'
                    , searchable: false
                }
                , {
                    data: 'pitakon_count'
                    , searchable: false
                }
                , {
                    data: 'kuesioner_count'
                    , searchable: false
                }
                , {
                    data: 'ppdb_count'
                    , searchable: false
                }
                , {
                    data: null
                    , searchable: false
                    , orderable: false
                    , render: function(data, type, row) {
                        return row.schoolmedia_count +
                            row.event_count +
                            row.ja_count +
                            row.video_count +
                            row.mau_count +
                            row.ujian_luring_count +
                            row.tes_online_count +
                            row.try_out_count +
                            row.materi_belajar_count +
                            row.tes_bakat_count +
                            row.biz_count +
                            row.scoin_count +
                            row.pitakon_count +
                            row.kuesioner_count +
                            row.ppdb_count;
                    }
                }
            ]
        , });
        //tombol filter
        $('#btn-filter').on('click', function() {
            table.draw();
        });

        //tombol reset
        $('#btn-filter-reset').on('click', function() {
            table.draw();
        });

    });

</script>
@endpush

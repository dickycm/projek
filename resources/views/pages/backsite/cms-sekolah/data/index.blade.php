@extends('layouts.default')

{{-- set title --}}
@section('title', 'Data')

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
                            <li class="breadcrumb-item active" aria-current="page">Data</li>
                        </ol>
                    </nav>
                    <h3 class="page-title">Data</h3>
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
                                <h3 class="card-header-title">Data</h3>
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
                                <th class="align-middle" colspan="2">Sarpras</th>
                                <th class="align-middle" colspan="3">Guru</th>
                                <th class="align-middle" colspan="3">Siswa</th>
                                <th class="align-middle" colspan="2">Lainnya</th>
                                <th class="align-middle" colspan="3">Total</th>
                            </tr>
                            <tr>
                                <th tdclass="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Klik</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Klik</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">Klik</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Klik</th>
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

@push('after-script')
<script>
    $(document).on('ready', function(e) {
        var table = $('#table').DataTable({
            serverSide: true
            , processing: true
            , scrollX: true
            , ajax: {
                url: "{{ route('backsite.data.datatable') }}"
                , data: function(d) {
                    return $.extend({}, d, dataFilter)
                }

            }
            , drawCallback: function(settings, json) {
                var data_table = $("#table").DataTable().ajax.json().data;
                var data = '';
                $.each(data_table, function(key, value) {
                    data += value.npsn;
                    data += ',';
                });
                var param = data.slice(0, -1);
                $.ajax({
                    url: "/api/data/total-user"
                    , data: {
                        npsn: param
                        , user: 'GU,SI,LA'
                    }
                }).done(function(data) {
                    let GU = [];
                    let SI = [];
                    let LA = [];
                    let jumlah = [];
                    $.map(data.GU, function(value, key, index) {
                        $('.gu-' + key).html(value);
                        GU.push(value);
                    });
                    $.map(data.SI, function(value, key) {
                        $('.si-' + key).html(value);
                        SI.push(value);
                    })
                    $.map(data.LA, function(value, key) {
                        $('.la-' + key).html(value);
                        LA.push(value);
                    })
                    $.map(data.GU, function(value, key) {
                        jumlah = parseInt(value) + parseInt(data.SI[key]) + parseInt(data.LA[key]) + parseInt($('.total-' + key).data('total'));
                        $('.total-' + key).html(jumlah);
                    })

                });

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
                    data: 'sarpras_count'
                    , searchable: false
                }
                , {
                    data: 'sarpras_view_count'
                    , searchable: false
                }

                , {
                    data: 'npsn'
                    , searchable: false
                    , render: function(data) {
                        return `<div class="gu-${data}">
                            <div class="spinner-border" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>`;

                    }
                }
                , {
                    data: 'guru_view_count'
                    , searchable: false
                }
                , {
                    data: 'guru_klik_count'
                    , searchable: false
                }
                , {
                    data: 'npsn'
                    , searchable: false
                    , render: function(data) {
                        return `<div class="si-${data}">
                            <div class="spinner-border" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>`;

                    }
                }

                , {
                    data: 'siswa_view_count'
                    , searchable: false
                }
                , {
                    data: 'siswa_klik_count'
                    , searchable: false
                }
                , {
                    data: 'npsn'
                    , searchable: false
                    , render: function(data) {
                        return `<div class="la-${data}">
                            <div class="spinner-border" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </div>`;

                    }
                }

                , {
                    data: 'lainnya_klik_count'
                    , searchable: false
                    , orderable: false
                }
                , {
                    data: 'sarpras_count'
                    , orderable: false
                    , render: function(data, type, row) {
                        return `<div class="total-${row.npsn}" data-total="${data}">
                            <div class="spinner-border text-warning" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                            </div>`;
                    }
                }
                , {
                    data: null
                    , orderable: false
                    , render: function(data, type, row) {
                        return row.guru_view_count + row.siswa_view_count;
                    }
                }
                , {
                    data: null
                    , orderable: false
                    , render: function(data, type, row) {
                        return row.guru_klik_count + row.siswa_klik_count + row.lainnya_klik_count;
                    }
                }
            ]
        });
        // $//tombol filter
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

@extends('layouts.default')

{{-- set title --}}
@section('title', 'Tefa')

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
                            <li class="breadcrumb-item active" aria-current="page">Tefa</li>
                        </ol>
                    </nav>
                    <h3 class="page-title">Tefa</h3>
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
                                <h3 class="card-header-title">Tefa</h3>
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
                                <th class="align-middle" colspan="2">Komeptensi</th>
                                <th class="align-middle" colspan="2">Guru</th>
                                <th class="align-middle" colspan="2">DU/DI</th>
                                <th class="align-middle" colspan="2">Jobsheet</th>
                                <th class="align-middle" colspan="2">Jadwal Blok</th>
                                <th class="align-middle" colspan="2">Produk</th>
                                <th class="align-middle" colspan="2">Sertifikasi</th>
                                <th class="align-middle" colspan="2">Total</th>

                            </tr>
                            <tr>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
                                <th class="align-middle">Jumlah</th>
                                <th class="align-middle">View</th>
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

@push('after-script')
<script>
    $(document).on('ready', function(e) {
        var table = $('#table').DataTable({
            serverSide: true
            , processing: true
            , scrollX: true
            , ajax: {
                url: "{{ route('backsite.tefa.datatable') }}"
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
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
                , {
                    data: null
                    , render: function() {
                        return '-';
                    }
                }
            ]
        , })
        //tombol filter
        $('#btn-filter').on('click', function() {
            table.draw();
        });

        //tombol reset
        $('#btn-filter-reset').on('click', function() {
            table.draw();
        });

    })

</script>
@endpush

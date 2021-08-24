@extends('layouts.default')

{{-- set title --}}
@section('title', 'SMK/MAK')

@section('content')

<main id="content" role="main" class="main">

    {{-- Content --}}
    <div class="content container">
        {{-- Page --}}
        <div class="page-header">
            {{-- breadcump --}}
            <div class="row align-items-end pt-lg-5 pt-xl-10">
                <div class="col-sm mb-2 mb-sm-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb breadcrumb-no-gutter">
                            <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Score</li>
                            <li class="breadcrumb-item">Rank</li>
                            <li class="breadcrumb-item active" aria-current="page">SMK/MAK</li>
                        </ol>
                    </nav>

                    <h3 class="page-title">Home</h3>
                </div>
            </div>

            <hr class="mb-5">

            <div class="card">
                {{-- Title Table --}}
                <div class="card-header">
                    <div class="row justify-content-between align-items-center flex-grow-1">
                        <div class="col-12 col-md">
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-header-title">List Rank SMK/MAK Bulan Ini</h3>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Tittle Table --}}
                {{-- Table --}}
                <div class="card-body">
                    <table class="table table-striped table-bordered display nowrap w-100" id="table">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>Negara</th>
                                <th>Provinsi</th>
                                <th>Kab/Kota</th>
                                <th>Kecamatan</th>
                                <th>NPSN</th>
                                <th>Jenjang</th>
                                <th>Institusi</th>
                                <th>Domain</th>
                                <th>Point</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                {{-- End Table --}}
            </div>

        </div>
        {{-- End Page --}}
    </div>
</main>

@endsection

@push('after-script')
<script>
    $(document).on('ready', function(e) {
        $('#table thead tr').clone(true).appendTo('#table thead');
        $('#table thead tr:eq(1) th').each(function(i) {
            var title = $(this).text();
            $(this).html('<input type="text" class="form-control form-control-sm" placeholder="Search ' + title + '" />');

            $('input', this).on('keyup change', function() {
                if (table.column(i).search() !== this.value) {
                    table
                        .column(i)
                        .search(this.value)
                        .draw();
                }
            });
        });

        var table = $('#table').DataTable({
            serverSide: false
            , processing: true
            , scrollX: true
            , order: [
                [9, 'desc']
            ]
            , ajax: {
                url: "{{ route('backsite.rank.datatable') }}" + "/SMK/MAK"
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
                    data: 'npsn'
                    , name: 'npsn'
                }
                , {
                    data: 'jenjang'
                    , name: 'jenjang'
                }
                , {
                    data: 'name'
                    , name: 'name'
                }
                , {
                    data: 'domain'
                    , name: 'domain'
                }
                , {
                    data: 'total_point'
                    , orderable: true
                    , searchable: false
                }
            ]
        });
    });

</script>
@endpush

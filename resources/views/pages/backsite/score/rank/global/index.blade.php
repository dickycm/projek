@extends('layouts.default')

{{-- set title --}}
@section('title', 'Global')

@push('after-style')
    <link rel="stylesheet" href="{{ asset('back-design/assets/vendor/daterangepicker/daterangepicker.css') }}">
@endpush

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
                                <li class="breadcrumb-item"><a class="breadcrumb-link"
                                        href="{{ route('backsite.dashboard.index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item">Score</li>
                                <li class="breadcrumb-item">Rank</li>
                                <li class="breadcrumb-item active" aria-current="page">Global</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Home</h3>
                    </div>
                </div>

                <hr class="mb-5">
                {{-- Generate Point --}}
                <div id="basicsAccordionManual" class="card">
                    {{-- header --}}
                    <div class="card-header bg-primary" id="basicsManual">
                        <h4 class="card-header-title text-white">Generate Points (Manual)</h4>
                        <a class="card-btn collapsed" href="javascript:;" role="button" data-toggle="collapse"
                            data-target="#basicsProsesManual" aria-expanded="false" aria-controls="basicsProsesManual">
                            <span class="card-btn-toggle">
                                <span class="card-btn-toggle-default">
                                    <i class="tio-add text-white" data-toggle="tooltip" data-placement="top"
                                        title="expand"></i>
                                </span>
                                <span class="card-btn-toggle-active">
                                    <i class="tio-remove text-white" data-toggle="tooltip" data-placement="top"
                                        title="collapse"></i>
                                </span>
                            </span>
                        </a>
                    </div>

                    {{-- body --}}
                    <div id="basicsProsesManual" class="collapse" aria-labelledby="basicsManual"
                        data-parent="#basicsAccordionManual">
                        <div class="container mt-5">
                            {{-- footer --}}
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 col-form-label input-label">Tanggal</label>
                                        <div class="col-sm-8">
                                            <input id="date" type="text" class="form-control"
                                                value="{{ \Carbon\Carbon::now()->toDateString() }} ">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 col-form-label input-label">Jenis</label>
                                        <div class="col-sm-8">
                                            <select name="type" id="jenis" class="form-control select2">
                                                <option value="point">All</option>
                                                <option value="content">Contents Points</option>
                                                <option value="view">Views Points</option>
                                                <option value="like">Likes Points</option>
                                                <option value="dislike,">Dislike Points</option>
                                                <option value="comment">Comments Point</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-center">
                                <button style="width:200px;" class="btn btn-outline-primary mr-1" id="generate-point">
                                    <i class="ft-x"></i> Generate Point
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Generate Point --}}
                <hr class="mb-5">

                <div class="card">
                    {{-- Title Table --}}
                    <div class="card-header">
                        <div class="row justify-content-between align-items-center flex-grow-1">
                            <div class="col-12 col-md">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="card-header-title">List Rank Global Bulan Ini</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- End Tittle Table --}}
                    {{-- Table --}}
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="formBulan">Filter</label>
                                    <input type="text" name="" id="filterDate" class="form-control">
                                </div>
                            </div>
                        </div>
                        <table class="table table-striped table-bordered display nowrap w-100" id="table">
                            <thead class="text-center">
                                <tr>
                                    <th>Negara</th>
                                    <th>Provinsi</th>
                                    <th>Kab/Kota</th>
                                    <th>Kecamatan</th>
                                    <th>NPSN</th>
                                    <th>Jenjang</th>
                                    <th>Institusi</th>
                                    <th>Domain</th>
                                    <th>Poin Konten</th>
                                    <th>Poin View</th>
                                    <th>Poin Like</th>
                                    <th>Poin Dislike</th>
                                    <th>Poin Komentar</th>
                                    <th>Total Poin</th>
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
    <script src="{{ asset('back-design/assets/vendor/daterangepicker/moment.min.js') }}"></script>
    <script src="{{ asset('back-design/assets/vendor/daterangepicker/daterangepicker.js') }}"></script>
    <script>
        // filter
        $('#filterDate').daterangepicker()
            .on('apply.daterangepicker', function(ev, picker) {
                const startDate = picker.startDate.format('YYYY-MM-DD');
                const endDate = picker.endDate.format('YYYY-MM-DD');
                table(startDate, endDate)
            });

        // $(document).on('ready', function(e) {
            $('#table thead tr').clone(true).appendTo('#table thead');
            $('#table thead tr:eq(1) th').each(function(i) {
                var title = $(this).text();
                $(this).html(
                    '<input type="text" class="form-control form-control-sm" placeholder="Search ' +
                    title + '" />');

                $('input', this).on('keyup change', function() {
                    if (table.column(i).search() !== this.value) {
                        table
                            .column(i)
                            .search(this.value)
                            .draw();
                    }
                });
            });

            $('#jenis').select2({
                theme: 'bootstrap4'
            });

            $('#date').datetimepicker({
                locale: 'id',
                defaultDate: new Date(),
                timepicker: false,
                format: 'Y-m-d'
            });

            $('#generate-point').on('click', function(e) {
                swal({
                    title: "Please wait",
                    text: "Generating Point...",
                    icon: "{{ asset('back-design/assets/img/4q43.gif') }}",
                    buttons: false,
                    closeOnClickOutside: false
                });

                let date = $('#date').val();
                let type = $('#jenis').val();
                $.ajax({
                    url: "{{ route('backsite.rank.generatePoint') }}",
                    dataType: "json",
                    type: "POST",
                    async: true,
                    data: {
                        date: date,
                        type: type
                    },
                    success: function(data) {
                        swal({
                            text: data.message,
                            title: "Success",
                            icon: "success",
                        }).then(function() {
                            location.reload()
                        });

                    },
                    error: function(xhr, exception) {
                        swal({
                            title: "Failed",
                            icon: "error",
                        });

                    }
                });

            })


            function table(startDate = '', endDate = '') {
                var table = $('#table').DataTable({
                    serverSide: false,
                    processing: true,
                    scrollX: true,
                    destroy: true,
                    order: [
                        [13, 'desc']
                    ],
                    ajax: {
                        url: "{{ route('backsite.rank.datatable') }}",
                        data: function (d) {
                            d.start_date = startDate
                            d.end_date = endDate
                        }
                    },
                    columns: [
                        {
                        data: 'negara',
                        name: 'negara'
                    },
                    {
                        data: 'provinsi',
                        name: 'provinsi'
                    },
                    {
                        data: 'kab_kota',
                        name: 'kab_kota'
                    },
                    {
                        data: 'kecamatan',
                        name: 'kecamatan'
                    },
                    {
                        data: 'npsn',
                        name: 'npsn'
                    },
                    {
                        data: 'jenjang',
                        name: 'jenjang'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'domain',
                        name: 'domain'
                    },
                    {data: 'point'},
                    {data: 'point_view'},
                    {data: 'point_like'},
                    {data: 'point_dislike'},
                    {data: 'point_comment'},
                    {
                        data: 'total_point',
                        orderable: true,
                        searchable: false
                    }]
                });
            }
            table()
        // });
    </script>
@endpush

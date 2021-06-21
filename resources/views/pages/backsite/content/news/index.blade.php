@extends('layouts.default')

{{-- set title --}}
@section('title', ' News')

@section('content')
    <!-- ========== MAIN CONTENT ========== -->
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
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Article</h3>

                        {{-- Button Tambah --}}
                        <p>
                            <button class="btn btn-primary float-right" style="position: relative; margin-right: 50px;"
                                type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false"
                                aria-controls="collapseExample">
                                Tambah
                            </button>
                        </p>
                    </div>
                </div>

                <hr class="mb-5">
                {{-- Content --}}
                <div class="container">
                    <div class="col-lg-12 col-md-12">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Form --}}
                        <div class="col-md-12 col-12">
                            <div class="collapse" id="collapseExample">
                                <div class="card card-body">
                                    <!-- general form elements -->
                                    <div class="card card-success">
                                        <div class="card-header">
                                            <h3 class="card-title">Form Article</h3>
                                        </div>
                                        <!-- /.card-header -->
                                        <!-- form start -->
                                        <form action="{{ route('backsite.berita.store') }}" method="POST" id="form">
                                            <input type="hidden" name="id" id="id" value="">
                                            @csrf
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <label for="title">Title</label>
                                                    <input id="title" class="form-control" type="text" name="title">
                                                </div>
                                                <div class="form-group">
                                                    <label for="paragraf">Paragraf</label>
                                                    <textarea id="paragraf" class="form-control ckeditor" name="paragraf"
                                                        rows="3"></textarea>
                                                </div>
                                            </div>
                                            <!-- /.card-body -->

                                            <div class="card-footer">
                                                <button type="submit" class="btn btn-secondary">Draf</button>
                                                <button type="reset" class="btn btn-danger float-right">Reset</button>
                                                <button type="submit" class="btn btn-success float-right mr-1">
                                                    <i class="fas fa-save"></i>
                                                    Save
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- /.card -->
                                </div>
                            </div>
                        </div>
                        {{-- End Form --}}
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="card card-success shadow">
                                    {{-- Header table --}}
                                    <div class="card-header">
                                        <div class="row justify-content-between align-items-center flex-grow-1">
                                            <div class="col-12 col-md">
                                                {{-- title table --}}
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h3 class="card-header-title">List Article</h3>
                                                </div>
                                            </div>

                                            <div class="col-md-auto">
                                                {{-- search --}}
                                                <div class="row align-items-center">
                                                    <div class="col">
                                                        <form>
                                                            <!-- Search -->
                                                            <div class="input-group input-group-merge input-group-flush">
                                                                <div class="input-group-prepend">
                                                                    <div class="input-group-text">
                                                                        <i class="tio-search"></i>
                                                                    </div>
                                                                </div>
                                                                <input id="tableHomeSearch" type="search"
                                                                    class="form-control" placeholder="Search data"
                                                                    aria-label="Search data">
                                                            </div>
                                                            <!-- End Search -->
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- End Header table --}}

                                    {{-- Table --}}
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table
                                                class="table table-bordered table-striped table-thead-bordered table-nowrap table-align-middle card-table"
                                                id="tableHome" width="100%" data-hs-datatables-options='{
                                                                    "columnDefs": [{
                                                                        "targets": [1],
                                                                        "orderable": true
                                                                        }],
                                                                    "order": [[ 9, "desc" ]],
                                                                    "info": {
                                                                        "totalQty": "#datatableEntriesInfoTotalQty"
                                                                    },
                                                                    "entries": "#datatableEntries",
                                                                    "orderCellsTop": true,
                                                                    "search": "#tableHomeSearch",
                                                                    "isResponsive": false,
                                                                    "isShowPaging": false,
                                                                    "paging": true,
                                                                    "pagination": "tableHomePagination",
                                                                    "pageLength": 5
                                                                }'>
                                                <thead>
                                                    <tr>
                                                        <th>Photo</th>
                                                        <th>Title</th>
                                                        <th>Paragraf</th>
                                                        <th>Actions</th>
                                                    </tr>

                                                    {{-- search --}}
                                                    <tr>
                                                        <th>
                                                            <input type="text" id="column1_search"
                                                                class="form-control form-control-sm"
                                                                placeholder="Search data">
                                                        </th>
                                                        <th>
                                                            <input type="text" id="column2_search"
                                                                class="form-control form-control-sm"
                                                                placeholder="Search data">
                                                        </th>
                                                        <th>
                                                            <input type="text" id="column3_search"
                                                                class="form-control form-control-sm"
                                                                placeholder="Search data">
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <img width="100px"
                                                                src="{{ asset('/back-design/assets/img/client/user-profile.svg') }}"
                                                                alt="">
                                                        </td>
                                                        <td>News</td>
                                                        <td>News content</td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <a class="btn btn-primary btn-sm dropdown-toggle" href="#"
                                                                    role="button" id="dropdownMenuLink"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                    Action
                                                                </a>

                                                                <div class="dropdown-menu"
                                                                    aria-labelledby="dropdownMenuLink">
                                                                    <a class="dropdown-item" href="#"
                                                                        class="btn btn-sm btn-primary mb-2 float-right"
                                                                        data-toggle="modal" data-target="#modal-lg"
                                                                        id="btn-edit">Edit</a>
                                                                    <a class="dropdown-item" href="#">Delete</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <img width="100px"
                                                                src="{{ asset('/back-design/assets/img/client/user-profile.svg') }}"
                                                                alt="">
                                                        </td>
                                                        <td>Berita</td>
                                                        <td>News content</td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <a class="btn btn-primary btn-sm dropdown-toggle" href="#"
                                                                    role="button" id="dropdownMenuLink"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                    Action
                                                                </a>

                                                                <div class="dropdown-menu"
                                                                    aria-labelledby="dropdownMenuLink">
                                                                    <a class="dropdown-item" href="#"
                                                                        class="btn btn-sm btn-primary mb-2 float-right"
                                                                        data-toggle="modal" data-target="#modal-lg"
                                                                        id="btn-edit">Edit</a>
                                                                    <a class="dropdown-item" href="#">Delete</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <img width="100px"
                                                                src="{{ asset('/back-design/assets/img/client/user-profile.svg') }}"
                                                                alt="">
                                                        </td>
                                                        <td>News</td>
                                                        <td>News content</td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <a class="btn btn-primary btn-sm dropdown-toggle" href="#"
                                                                    role="button" id="dropdownMenuLink"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false">
                                                                    Action
                                                                </a>

                                                                <div class="dropdown-menu"
                                                                    aria-labelledby="dropdownMenuLink">
                                                                    <a class="dropdown-item" href="#"
                                                                        class="btn btn-sm btn-primary mb-2 float-right"
                                                                        data-toggle="modal" data-target="#modal-lg"
                                                                        id="btn-edit">Edit</a>
                                                                    <a class="dropdown-item" href="#">Delete</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Content --}}

            </div>
            {{-- End Page --}}
        </div>
    </main>
    <!-- ========== END MAIN CONTENT ========== -->
@endsection
@push('after-script')
    <script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.ckeditor').ckeditor();

            // initialization of datatables
            var datatable = $.HSCore.components.HSDatatables.init($('#tableHome'));

            $('#column1_search').on('keyup', function() {
                datatable
                    .columns(0)
                    .search(this.value)
                    .draw();
            });

            $('#column2_search').on('keyup', function() {
                datatable
                    .columns(1)
                    .search(this.value)
                    .draw();
            });

            $('#column3_search').on('keyup', function() {
                datatable
                    .columns(2)
                    .search(this.value)
                    .draw();
            });
        });
    </script>
@endpush

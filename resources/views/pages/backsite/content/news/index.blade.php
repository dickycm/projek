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
                        <div class="row">
                            <div class="col-md-12 col-lg-12">
                                <div class="card card-success shadow">
                                    <div class="card-body">
                                        <button type="button" class="btn btn-sm btn-primary mb-2 float-right"
                                            data-toggle="modal" data-target="#modal-lg" id="btn-tambah">
                                            Tambah Data
                                        </button>
                                        <table class="table table-striped bordered " id="datatable" width="100%">
                                            <thead>
                                                <tr>
                                                    <th>Photo</th>
                                                    <th>Title</th>
                                                    <th>Paragraf</th>
                                                    <th>Actions</th>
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
                                                            <a class="btn btn-primary dropdown-toggle" href="#"
                                                                role="button" id="dropdownMenuLink" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="false">
                                                                Action
                                                            </a>

                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                                <a class="dropdown-item" href="#" class="btn btn-sm btn-primary mb-2 float-right"
                                                                data-toggle="modal" data-target="#modal-lg" id="btn-edit">Edit</a>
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
                {{-- Modal --}}
                <div class="modal fade" id="modal-lg">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Tambah/Edit</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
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
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <!-- /.modal -->
                {{-- End Content --}}

            </div>
            {{-- End Page --}}
        </div>
    </main>
    <!-- ========== END MAIN CONTENT ========== -->
    <script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.ckeditor').ckeditor();
        });

    </script>
@endsection

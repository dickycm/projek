@extends('layouts.default')

{{-- set title --}}
@section('title', ' News')

@section('content')
    <link href="//cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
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
                                    {{-- Header table --}}
                                    <div class="card-header">
                                        <div class="row justify-content-between align-items-center flex-grow-1">
                                            <div class="col-12 col-md">
                                                {{-- title table --}}
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h3 class="card-header-title">List Article</h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- End Header table --}}

                                    {{-- Table --}}
                                    <div class="card-body">
                                        <button type="button" class="btn btn-sm btn-primary float-right mb-3"
                                            data-toggle="modal" data-target="#modal-lg" id="btn-tambah">
                                            Add Article
                                        </button>

                                        <div class="table-responsive">
                                            <table class="table table-striped bordered " id="datatable" width="100%"
                                                width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Image</th>
                                                        <th>Title</th>
                                                        <th>Paragraf</th>
<<<<<<< HEAD
                                                        <th>Tayang</th>
                                                        <th>Komentar</th>
=======
                                                        <th>Show</th>
                                                        <th>Comment</th>
                                                        <th>Detail</th>
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
<<<<<<< HEAD

                {{-- Modal --}}
                <div class="modal fade" id="modal-lg">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title">Tambah/Edit</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close">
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
                                    <form action="{{ route('backsite.berita.store') }}" method="POST" id="form"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="id" id="id" value="">
                                        @csrf
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label for="title">Title</label>
                                                <input id="title" class="form-control" type="text" name="title"
                                                    autocomplete="off">
                                            </div>
                                            <div class="form-group">
                                                <label for="paragraf">Paragraf</label>
                                                <textarea id="paragraf" class="form-control ckeditor" name="paragraf"
                                                    rows="3"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="jadwal_tayang">Jadwal Tayang</label>
                                                <input id="jadwal_tayang" class="form-control" type="date"
                                                    name="jadwal_tayang" value="">
                                            </div>
                                            <div class="form-group">
                                                <label for="status_kontent">Status Artikel</label>
                                                <select id="status_kontent" class="form-control" name="status_kontent">
                                                    <option value="" selected disabled>Pilih Status</option>
                                                    <option value="0">Draf</option>
                                                    <option value="1">Menunggu</option>
                                                    <option value="2">tayang</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="status_blast">Teruskan Berita</label>
                                                <select id="status_blast" class="form-control" name="status_blast">
                                                    <option value="" selected disabled>Pilih</option>
                                                    <option value="0">Ya Semua</option>
                                                    <option value="1">Tidak Semua</option>
                                                    <option value="2">Sebagian</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- /.card-body -->

                                        <div class="card-footer">
                                            <button type="reset" class="btn btn-danger float-right">Reset</button>
                                            <button type="submit" class="btn btn-success float-right mr-1">
                                                <i class="fas fa-save"></i>
                                                Save
                                            </button>
=======
                {{-- End Content --}}
            </div>
            {{-- End Page --}}
        </div>
    </main>
    <!-- ========== END MAIN CONTENT ========== -->

    <!-- ========== MODAL  ========== -->
    {{-- Modal Add/Edit --}}
    <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add/Edit</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="btn-close">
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
                                    <label for="deskripsi">Paragraf</label>
                                    <textarea id="deskripsi" class="form-control ckeditor" name="deskripsi"
                                        rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="jadwal_tayang">Jadwal Tayang</label>
                                    <input id="jadwal_tayang" class="form-control" type="text" name="jadwal_tayang"
                                        autocomplete="off">
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="status_kontent">Status Article</label>
                                            <select id="status_kontent" class="form-control" name="status_kontent"
                                                style="width: 50%">
                                                <option value="0">Draf</option>
                                                <option value="1">Menunggu</option>
                                                <option value="2">tayang</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="domain">Domain</label>
                                            <select id="domain" class="form-control" name="domain[]" multiple="multiple"
                                                style="width: 75%">
                                                @foreach ($domain as $item)
                                                    <option value="{{ $item->id }}">{{ $item->domain }}
                                                    </option>
                                                @endforeach
                                            </select>
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                                        </div>

                                    </div>
                                </div>
                            </div>
<<<<<<< HEAD
                            <div class="modal-footer justify-content-between">
                                <button type="button" class="btn btn-default" data-dismiss="modal"
                                    id="btn-tutup">Close</button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
=======
                            <!-- /.card-body -->

                            <div class="card-footer">
                                <button type="reset" class="btn btn-danger float-right">Reset</button>
                                <button type="submit" class="btn btn-success float-right mr-1">
                                    <i class="tio-save"></i> Save
                                </button>
                            </div>
                        </form>
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /End Modal Add/Edit -->

    <!-- Modal Detail-->
    <div class="modal fade" id="preview" tabindex="-1" aria-labelledby="previewLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewLabel">Preview</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal-content">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
<<<<<<< HEAD
    </main>
    <!-- ========== END MAIN CONTENT ========== -->

    <script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
    <script src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
=======
    </div>
    <!-- End Modal Detail-->
    <!-- ========== END MODAL ========== -->
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
@endsection
@push('after-script')
    <script type="text/javascript">
        $(document).ready(function() {

<<<<<<< HEAD
            $('#btn-tambah').click(function(e) {
                e.preventDefault()
                $('#form')[0].reset()
                $('#paragraf').val('')
            })

            CKEDITOR.replace('paragraf', {
=======
            //datetime picker
            $('#jadwal_tayang').datetimepicker({
                format: 'Y-m-d H:i:s'
            });

            //select2
            $('#domain').select2({
                placeholder: "Select a domain",
                allowClear: true,
                // width: 'resolve',
            });

            $('#status_kontent').select2({
                placeholder: "Select a status",
                allowClear: true,
                // width: 'resolve',
            });

            //ck editor upload
            CKEDITOR.replace('deskripsi', {
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                filebrowserUploadUrl: "{{ route('backsite.ckeditor.upload', ['_token' => csrf_token()]) }}",
                filebrowserUploadMethod: 'form'
            });

            //datatable
            $('#datatable').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: "{{ route('backsite.berita.index') }}"
                },
                columns: [{
                        data: 'gambar',
                        name: 'gambar'
                    },
                    {
                        data: 'judul',
                        name: 'judul'
                    },
                    {
                        data: 'deskripsi',
                        name: 'deskripsi'
                    },
                    {
                        data: 'tayang',
                        name: 'tayang'
                    },
                    {
                        data: 'moderator',
                        name: 'moderator'
                    },
                    {
<<<<<<< HEAD
=======
                        data: 'detail',
                        name: 'detail',
                        orderable: false,
                    },
                    {
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                        data: 'aksi',
                        name: 'aksi',
                        orderable: false,
                    },
                ]
            })
        });

        //Store
        $(document).on('submit', 'form', function(event) {
            event.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                type: $(this).attr('method'),
                typeData: "JSON",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(res) {
                    console.log(res)
<<<<<<< HEAD
                    $('#form')[0].reset()
                    $('#btn-tutup').click()
=======
                    CKEDITOR.instances['deskripsi'].setData('');
                    $('#form')[0].reset()
                    $('#btn-close').click()
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                    $('#form')[0].reset()
                    $('#datatable').DataTable().ajax.reload()
                    Swal.fire({
                        icon: 'success',
                        title: res.message,
                        showConfirmButton: false,
                        timer: 1500
                    })
                },
                error: function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: xhr.responseJSON.message,
                    })
                }
            })
        })

        //Edit
        $(document).on('click', '.edit', function() {
            $('#modal-lg').modal()
            $('#form').attr('action', "{{ route('backsite.berita.update') }}")
            let id = $(this).attr('id')
            $.ajax({
                url: "{{ route('backsite.berita.edit') }}",
                type: 'POST',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    console.log(res);
                    $('#id').val(res.id)
                    $('#title').val(res.judul)
<<<<<<< HEAD
                    $('#paragraf').val(res.deskripsi)
                    $('#jadwal_tayang').val(res.jadwal_tayang)
                    $('#status_kontent').val(res.status_konten)
                    $('#status_blast').val(res.blast)
                    $('#btn-tutup').click()
                    $('#datatable').DataTable().ajax.reload()
                },
                error: function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: xhr.responseJSON.message,
                    })
                }
            })
        })

        //Button Tayang
        $(document).on('click', '.tayang', function() {
            let id = $(this).attr('id')
            $.ajax({
                url: "{{ route('backsite.berita.tayang') }}",
                type: 'POST',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    console.log(res);
                    // $('#datatable').DataTable().ajax.reload()
                    $('.tayang').text('Off').attr('class', 'off btn btn-sm btn-danger')
=======
                    $('#jadwal_tayang').val(res.jadwal_tayang)
                    $("#status_kontent").select2("trigger", "select", {
                        data: {
                            id: res.status_konten
                        }
                    });
                    CKEDITOR.instances['deskripsi'].setData(res.deskripsi);
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                },
                error: function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: xhr.responseJSON.message,
                    })
                }
            })
        })

<<<<<<< HEAD
        $(document).on('click', '.off', function() {
            let id = $(this).attr('id')
            $.ajax({
                url: "{{ route('backsite.berita.tayang') }}",
=======
        //Detail
        $(document).on('click', '.detail', function() {
            $('#preview').modal()
            $('#form').attr('action', "{{ route('backsite.berita.update') }}")
            let id = $(this).attr('id')
            $.ajax({
                url: "{{ route('backsite.berita.edit') }}",
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                type: 'POST',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    console.log(res);
<<<<<<< HEAD
                    // $('#datatable').DataTable().ajax.reload()
                    $('.off').text('On').attr('class', 'tayang btn btn-sm btn-primary')
=======
                    let result = '';
                    result += `
                    <h2>${res.judul}</h2>
                    <p>${res.deskripsi}</p>`;
                    $('#modal-content').html(result)
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                },
                error: function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: xhr.responseJSON.message,
                    })
                }
            })
        })


        //Hapus
        $(document).on('click', '.hapus', function() {
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Data Akan Dihapus Permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    let id = $(this).attr('id')
                    $.ajax({
                        url: "{{ route('backsite.berita.destroy') }}",
                        type: 'POST',
                        data: {
                            id: id,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            console.log(res);
                            $('#datatable').DataTable().ajax.reload()
                        },
                        error: function(xhr) {
                            console.log(xhr);

                        }
                    })
                    Swal.fire(
                        'Deleted!',
                        'Your data has been deleted.',
                        'success'
                    )
                }
            })

        })
<<<<<<< HEAD
=======


        //Button Tayang
        $(document).on('change', '.tayang', function() {
            let id = $(this).attr('value')
            $.ajax({
                url: "{{ route('backsite.berita.tayang') }}",
                type: 'POST',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    console.log(res);
                    $('#datatable').DataTable().ajax.reload()
                    Swal.fire({
                        icon: 'success',
                        title: 'Status berhasil diubah',
                        showConfirmButton: false,
                        timer: 1000
                    })
                },
                error: function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: xhr.responseJSON.message,
                    })
                }
            })
        })

        //Button Moderator
        $(document).on('change', '.moderator', function() {
            let id = $(this).attr('value')
            $.ajax({
                url: "{{ route('backsite.berita.moderator') }}",
                type: 'POST',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    console.log(res);
                    $('#datatable').DataTable().ajax.reload()
                    Swal.fire({
                        icon: 'success',
                        title: 'Status berhasil diubah',
                        showConfirmButton: false,
                        timer: 1000
                    })
                },
                error: function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: xhr.responseJSON.message,
                    })
                }
            })
        })
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
    </script>
@endpush

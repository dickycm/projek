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
                                <li class="breadcrumb-item active" aria-current="page">Content</li>
                                <li class="breadcrumb-item active" aria-current="page">News</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">News</h3>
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
                                            <i class="fas fa-plus-circle"></i>
                                            Add Article
                                        </button>

                                        <div class="table-responsive">
                                            <table class="table table-striped bordered " id="datatable" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Image</th>
                                                        <th>Title</th>
                                                        <th>Paragraf</th>
                                                        <th>Show</th>
                                                        <th>Comment</th>
                                                        <th>Detail</th>
                                                        <th>Kirim</th>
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
                    <h4 class="modal-title">Add</h4>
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
                        <form action="" method="POST" id="form">
                            <input type="hidden" name="id" id="id" value="">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input id="title" class="form-control" type="text" name="title" autocomplete="off"
                                        placeholder="Enter Title">
                                </div>
                                <div class="form-group">
                                    <label for="deskripsi">Paragraf</label>
                                    <textarea id="deskripsi" class="form-control ckeditor" name="deskripsi"
                                        rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="domain">Domain</label>
                                    <select id="domain" class="form-control" name="domain[]" multiple="multiple"
                                        style="width: 75%">
                                        <option value="1">schoolmdeia.id</option>
                                        <option value="2">schoolmdeia.sch</option>
                                        <option value="3">schoolmdeia.com</option>
                                        <option value="4">schoolmdeia.org</option>
                                    </select>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="jadwal_tayang">Jadwal Tayang</label>
                                            <input id="jadwal_tayang" class="form-control" type="text" name="jadwal_tayang"
                                                autocomplete="off" placeholder="YY-mm-dd" value="">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="status_kontent">Status</label>
                                            <select id="status_kontent" class="form-control" name="status_kontent"
                                                style="width: 100%">
                                                <option value="0">Approvel</option>
                                                <option value="1">Urgent</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->

                            <div class="card-footer">
                                <button type="button" class="btn btn-sm btn-secondary float-left" data-dismiss="modal"
                                    aria-label="Close" id="btn-close">
                                    Close
                                </button>
                                <button type="reset" class="btn btn-danger float-right">Reset</button>
                                <button type="submit" class="btn btn-success float-right mr-1">
                                    <i class="fas fa-save"></i> Save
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
    </div>
    <!-- End Modal Detail-->
    <!-- ========== END MODAL ========== -->
@endsection
@push('after-script')
    <script type="text/javascript">
        $(document).ready(function() {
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
                filebrowserUploadUrl: "{{ route('backsite.ckeditor.upload', ['_token' => csrf_token()]) }}",
                filebrowserUploadMethod: 'form'
            });

            //Reset form tambah
            $('#btn-tambah').click(function() {
                $('#form')[0].reset()
                $('#id').val('')
                $('form').attr('action', "{{ route('backsite.berita.store') }}")
                $('#status_kontent').select2({
                    data: [{
                        id: '',
                        text: ''
                    }]
                });
                $('#domain').select2({
                    data: [{
                        id: '',
                        text: ''
                    }]
                });
                CKEDITOR.instances['deskripsi'].setData('');
            })

            // //Draf
            // $('#btn-draf').click(function() {
            //     $('form').attr('action', "{{ route('backsite.berita.draf') }}")
            //     $('form').submit()
            // })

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
                        data: 'detail',
                        name: 'detail',
                        orderable: false,
                    },
                    {
                        data: 'kirim',
                        name: 'kirim',
                        orderable: false,
                    },
                    {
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
                    CKEDITOR.instances['deskripsi'].setData('');
                    $('#form')[0].reset()
                    $('#btn-close').click()
                    $('#datatable').DataTable().ajax.reload()
                    swal('Success !', res.message, 'success');
                },
                error: function(xhr) {
                    console.log(xhr);
                    swal('Ups!', xhr.responseJSON.message, 'warning');
                }
            })
        })


        //Edit
        $(document).on('click', '.edit', function() {
            $('#modal-lg').modal()
            $('.modal-title').text('Edit')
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
                    $('#jadwal_tayang').val(res.jadwal_tayang)
                    $("#status_kontent").select2("trigger", "select", {
                        data: {
                            id: res.status_konten
                        }
                    });
                    CKEDITOR.instances['deskripsi'].setData(res.deskripsi);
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


        //Detail
        $(document).on('click', '.detail', function() {
            $('#preview').modal()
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
                    let result = '';
                    result += `
                    <h2>${res.judul}</h2>
                    <p>${res.deskripsi}</p>`;
                    $('#modal-content').html(result)
                },
                error: function(xhr) {
                    console.log(xhr);
                    Swal.fire({
                        icon: 'error',
                        title: 'Tidak dapat menampilkan preview!',
                    })
                }
            })
        })


        // Hapus
        $(document).on('click', ".hapus", function(event) {
            event.preventDefault();
            var id = $(this).attr('id');
            swal({
                    title: "Yakin ?",
                    text: "Data Akan dihapus !",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        $.ajax({
                                url: "{{ route('backsite.berita.destroy') }}",
                                type: 'post',
                                data: {
                                    id: id,
                                    _token: "{{ csrf_token() }}"
                                }
                            })
                            .done(function(res) {
                                $('#datatable').DataTable().ajax.reload()
                                swal("Data berhasil dihapus !", {
                                    icon: 'success'
                                });
                            })
                            .fail(function() {
                                swal("Data gagal dihapus !", {
                                    icon: 'error'
                                });
                            })
                    } else {
                        swal("Penghapusan dibatalkan !", {
                            icon: 'success'
                        });
                    }
                });
        });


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
                    swal("Success!", res.message, "success");
                },
                error: function(xhr) {
                    console.log(xhr);
                    swal('Gagal !', res.responseJSON.message, 'warning');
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
                    swal("Success!", res.message, "success");
                },
                error: function(xhr) {
                    console.log(xhr);
                    swal('Gagal !', xhr.responseJSON.message, 'warning');
                }
            })
        })
    </script>
@endpush

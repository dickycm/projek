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


                                    <!-- ========== MODAL LOG ========== -->
                                    <div class="modal fade" id="modal">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h3 class="modal-title"><i class="fas fa-history nav-icon"></i> Log</h3>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close" id="btn-close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <!-- general form elements -->
                                                    <div class="card-header">
                                                        <ul class="nav nav-tabs">
                                                            <li><a data-toggle="tab"
                                                                    class="btn btn-sm btn-outline-secondary " id="pendingc"
                                                                    href="#pending">Pending</a></li>
                                                            <li><a data-toggle="tab"
                                                                    class="btn btn-sm btn-outline-secondary " id="terkirim"
                                                                    href="#menu1">Approved</a></li>
                                                            <li><a data-toggle="tab"
                                                                    class="btn btn-sm btn-outline-secondary " id="ditolak"
                                                                    href="#menu2">Rejected</a></li>
                                                        </ul>
                                                    </div>
                                                    <div class="card card-body">
                                                        <input type="hidden" id="idc" value="">

                                                        <div class="tab-content">
                                                            <div id="pending" class="tab-pane fade in active">
                                                                <h1><span class="badge badge-secondary">Pending...</span>
                                                                </h1>
                                                                <table class="table" id="datatablec">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Domain</th>
                                                                            <th>Status</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div id="menu1" class="tab-pane fade">
                                                                <h1><span class="badge badge-success">Approved</span></h1>
                                                                <table class="table" id="datatablecc">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Domain</th>
                                                                            <th>Status</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <div id="menu2" class="tab-pane fade">
                                                                <h1><span class="badge badge-danger">Rejected</span></h1>
                                                                <table class="table" id="datatableccc">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Domain</th>
                                                                            <th>Status</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <!-- /.card -->
                                                </div>
                                            </div>
                                            <!-- /.modal-content -->
                                        </div>
                                        <!-- /.modal-dialog -->
                                    </div>
                                    <!-- ========== END MODAL LOG========== -->

                                    {{-- Table --}}
                                    <div class="card-body">
                                        <button type="button" class="btn btn-sm btn-primary float-right mb-3"
                                            data-toggle="modal" data-target="#modal-lg" id="btn-tambah">
                                            <i class="fas fa-plus-circle"></i>
                                            Add Article
                                        </button>

                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hovered shadow"
                                                id="datatable" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>Title</th>
                                                        <th>Paragraf</th>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-center">Type Blast</th>
                                                        <th class="text-center">Show</th>
                                                        <th class="text-center">Comment</th>
                                                        <th class="text-center">Actions</th>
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

    @include('pages.backsite.content.news.modalForm')

@endsection
@push('after-script')
    <script type="text/javascript">
        $(document).ready(function() {
            CKEDITOR.timestamp = 'something_random';
            //Hide select2 domain

            var idc = '';



            $('#pilih-domain').hide();

            //datetime picker
            $('#jadwal_tayang').datetimepicker({
                format: 'Y-m-d H:i:s'
            });

            //hide jadwal tayang
            $('#event_jadwal').hide()

            //call select2 domain
            $('#domain').select2({
                placeholder: 'Select an domain',
                ajax: {
                    url: "{{ route('backsite.berita.domain') }}",
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            $('#domainc').select2({
                placeholder: 'Select an domain',
                ajax: {
                    url: "{{ route('backsite.berita.domain') }}",
                    dataType: 'json',
                    delay: 250,
                    processResults: function(data) {
                        return {
                            results: $.map(data.data, function(item) {
                                return {
                                    text: item.text,
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            //Call select2 status
            $('#status_kontent').select2({
                placeholder: "Select a status",
                allowClear: true,
                // width: 'resolve',
            });


            //Event Custom pilih domain
            $('#custom_domain').on('change', function() {
                if ($(this).val() == "all") {
                    $('#pilih-domain').hide();
                } else if($(this).val() == "custom") {
                    $('#pilih-domain').show();
                }
            })

            //Event Custom pilih schedule
            $('#custom_schedule').on('change', function() {
                if ($(this).val() == 1) {
                    $('#event_jadwal').show();
                } else {
                    $('#event_jadwal').hide();
                    $('#jadwal_tayang').val('')
                }
            })

            $('.kirim').hide()
            //Validasi btn-kirim
            let kirim = $('.kirim').attr('data');
            if (kirim >= 1) {
                $('.kirim').hide()
            }

            //Reset form tambah
            $('#btn-tambah').click(function() {
                $('#form')[0].reset()
                $('#id').val('')
                $('form').attr('action', "{{ route('backsite.berita.store') }}")
                $('#status_kontent').val(null).trigger('change');
                $('#pilih-domain').hide();
                $('#domain').val(null).trigger('change');
                CKEDITOR.instances['deskripsi'].setData('');
            })

            //Store Draf
            $('#btn-draf').click(function() {
                $('form').attr('action', "{{ route('backsite.berita.draf') }}")
                $('#btn-save').click()
            })


            //datatable
            $('#datatable').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: "{{ route('backsite.berita.data') }}"
                },
                columns: [{
                        data: 'judul',
                        name: 'judul'
                    },
                    {
                        data: 'deskripsi',
                        name: 'deskripsi'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'type',
                        render: function(data, row, type) {
                            if (data == '1') {
                                return 'Urgend';
                            } else {
                                return 'Upproved';
                            }
                        }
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
                    //console.log(res)
                    $('#modal-lg').modal('hide');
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


        $(document).on('click', '.log', function(event) {
            event.preventDefault();
            $('#idc').val($(this).data('id'));

            $('#modal').modal('show');

        });


        $(document).on('click', '#pendingc', function(event) {
            event.preventDefault();
            /* Act on the event */


            var dataccc = $('#datatablec').DataTable({
                serverSide: true,
                processing: true,

                searching: false,
                ajax: {
                    url: "{{ url('backsite/log') }}",
                    data: {
                        id: $('#idc').val(),
                        status: 'berita',
                        prov: 'prov'
                    }
                },
                columns: [{
                        data: 'domain',
                        name: 'm_domain.domain'
                    },
                    {
                        data: 'terkirim',
                        name: 'terkirim'
                    }


                ]
            });
            dataccc.destroy();
            dataccc.draw();
        });


        $(document).on('click', '#terkirim', function(event) {
            event.preventDefault();
            /* Act on the event */

            var ccc = $('#datatablecc').DataTable({
                serverSide: true,
                processing: true,
                paging: true,
                ajax: {
                    url: "{{ url('backsite/log') }}",
                    data: {
                        id: $('#idc').val(),
                        status: 'berita',
                        prov: 'terkirim'
                    }
                },
                columns: [{
                        data: 'domain',
                        name: 'm_domain.domain'
                    },
                    {
                        data: 'terkirim',
                        name: 'terkirim'
                    }
                ]
            });
            ccc.destroy();
            ccc.draw();
        });

        $(document).on('click', '#ditolak', function(event) {
            event.preventDefault();
            /* Act on the event */

            var ccc = $('#datatableccc').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: "{{ url('backsite/log') }}",
                    data: {
                        id: $('#idc').val(),
                        status: 'berita',
                        prov: 'tolak'
                    }
                },
                columns: [{
                        data: 'domain',
                        name: 'm_domain.domain'
                    },
                    {
                        data: 'terkirim',
                        name: 'terkirim'
                    }


                ]
            });
            ccc.destroy();
            ccc.draw();
        });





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


        //Detail / Preview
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
                    let result = '';
                    result += `
                    <h2>${res.judul}</h2>
                    <p>${res.deskripsi}</p>`;
                    $('#modal-content').html(result)
                    $('#modal-content img').css('width', '100%')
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


        //Button Kirim
        $(document).on('click', '.kirim', function() {
            let id = $(this).attr('id')
            $.ajax({
                url: "{{ route('backsite.berita.kirim') }}",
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
    </script>
@endpush

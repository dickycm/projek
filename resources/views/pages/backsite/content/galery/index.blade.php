@extends('layouts.default')

{{-- set title --}}
@section('title', 'Galery')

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
                                <li class="breadcrumb-item"><a class="breadcrumb-link"
                                        href="{{ route('backsite.dashboard.index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item">Content</li>
                                <li class="breadcrumb-item active" aria-current="page">Galery</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Galery</h3>
                    </div>
                </div>

                <hr class="mb-5">
                @can('galery_access')
                    {{-- Table --}}
                    <div class="card">
                        {{-- Header table --}}
                        <div class="card-header">
                            <div class="row justify-content-between align-items-center flex-grow-1">
                                <div class="col-12 col-md">
                                    {{-- title table --}}
                                    <div class="progress" style="margin-bottom: 0px;display: none;">
                                        <div class="progress-bar progress-bar-primary progress-bar-striped active"
                                            role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                            style="width:0%;">

                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">Galery List</h3>
                                    </div>
                                </div>
                                <div class="box-header">
                                    <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-foto pull-right"
                                        data-toggle="modal" data-target="#modal-tambah">
                                        <i class="far fa-images"></i> Add Album
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{-- End Header table --}}

                        {{-- Table --}}
                        <div class="table-responsive">
                            <table class="table table-striped bordered " id="tb_galeri" width="100%">
                                <thead>
                                    <tr class="text-center">
                                        <th>No</th>
                                        <th>Cover Album</th>
                                        <th>Album Name</th>
                                        <th>User Created</th>
                                        <th>Created Date</th>
                                        <th>Showtimes</th>
                                        <th>Order Status</th>
                                        <th>Type Blast</th>
                                        <th>Moderator</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        {{-- End Table --}}

                    </div>
                @endcan
                {{-- Modal --}}
                <section class="col-lg-5 connectedSortable">
                    <!-- modal add galeri -->
                    <div class="modal fade" id="modal-tambah" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form id="form-tambah" enctype="multipart/form-data" accept-charset="utf-8">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="">Create Album</h4>
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-hidden="true">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group col-md-12 padding-0">
                                            <label for="">Album Name</label>
                                            <input type="text" id="judul" name="judul"
                                                class="form-control form-tambah effect-3" placeholder="Masukkan Judul Album"
                                                required>
                                            <span class="focus-border"></span>
                                        </div>

                                        <div class="form-group col-md-12 padding-0">
                                            <label>Upload Photo</label>
                                            <div class="col-md-12"
                                                style="background-color: #f2dede;border-color: #ebcccc;border: 1px solid transparent;border-radius: 4px;padding: 15px;color: #a94442">
                                                <ol>
                                                    <li>Choose one as a cover by clicking on one of the pictures</li>
                                                </ol>
                                            </div>
                                            <div>
                                                <p>
                                                    <strong>Photo List :</strong>
                                                </p>
                                                <div class="well" id="file_belum_dipilih">File not selected...</div>
                                                <div id="temp_gambar">
                                                </div>
                                            </div>
                                            <div style="margin-top: 10px">
                                                <button type="button" class="btn btn-sm btn-success" id="tambah-foto"><i
                                                        class="fa fa-plus"></i> Tambah Foto</button>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12 padding-0">
                                            <label for="">Album Description</label>
                                            <textarea rows="4" id="keterangan_album" cols="20" name="deskripsi"
                                                class="form-control form-tambah form-text effect-9" required></textarea>
                                            <span class="focus-border"></span>
                                        </div>
                                        <div class="form-group col-md-12 padding-0">
                                            <div class="row">
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="custom_domain">Select Domain</label>
                                                        <select id="custom_domain" class="form-control"
                                                            name="custom_domain">
                                                            <option value="all">All Domain</option>
                                                            <option value="custom">Custom Domain</option>
                                                            @if (!$tag->isEmpty())
                                                                @foreach ($tag as $item)
                                                                    <option value="{{ $item->id }}">{{ $item->name }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="status_kontent">Status</label>
                                                        <select id="status_kontent" class="form-control" name="type"
                                                            style="width: 100%">
                                                            <option value="0">Approval</option>
                                                            <option value="1">Urgent</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group" id="pilih-domain">
                                                <label for="domain">Domain</label>
                                                <select id="domain-select" class="form-control" name="domain[]"
                                                    multiple="multiple" style="width: 100%">
                                                </select>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <div class="form-group">
                                                        <label for="custom_schedule">Select Schedule</label>
                                                        <select id="custom_schedule" class="form-control"
                                                            name="custom_schedule">
                                                            <option value="0">Now</option>
                                                            <option value="1">Custom Schedule</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="form-group" id="event_jadwal">
                                                        <label for="jadwal_tayang">Jadwal Tayang</label>
                                                        <input id="date" class="form-control" type="text"
                                                            name="jadwal_tayang" autocomplete="off"
                                                            placeholder="YY-mm-dd" value="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12 padding-0">
                                            <div class="progress-tambah" style="display:none;">
                                                <div class="progress-bar progress-bar-primary progress-bar-striped active"
                                                    role="progressbar" aria-valuenow="0" aria-valuemin="0"
                                                    aria-valuemax="100" style="width:0%;">
                                                </div>
                                            </div>
                                            <div id="result"></div>
                                        </div>
                                        <div class="card-footer">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-danger float-left"
                                                    data-dismiss="modal" aria-label="Close" id="btn-close">
                                                    Close
                                                </button>
                                                <button type="submit"
                                                    class="btn btn-sm btn-secondary float-left btn-draft" id="btn-draft">
                                                    <i class="fas fa-drafting-compass"></i> Draf
                                                </button>
                                            </div>
                                            <button type="submit" class="btn btn-primary float-right mr-1 btn-save"
                                                id="btn-kirim">
                                                <i class="fas fa-paper-plane "></i> Send
                                            </button>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
            </div>
            <!-- modal edit galeri -->
            <div class="modal fade" id="modal-edit" role="dialog" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="">Edit</h4>
                            <button type="button" class="close" data-dismiss="modal"
                                aria-hidden="true">&times;</button>
                        </div>
                        <form class="form-edit">
                            @csrf
                            @method('PUT')
                            <center><span style="display: none; margin-top: 10px;" class="loading-modal"><img
                                        src="{{ asset('back-design/assets/img/sm.png') }}"
                                        style="width:256px;margin-top: 20px;"></span></center>
                            <div class="body-edit modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-raised btn-flat btn-default ripple-effect"
                                    data-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-raised btn-flat btn-primary ripple-effect"
                                    id="btn-edit"><i class="fa fa-paper-plane"></i> Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ========== MODAL LOG ========== -->
            <div class="modal fade" id="modal">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3 class="modal-title"><i class="fas fa-history nav-icon"></i> Log</h3>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                id="btn-close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <!-- general form elements -->
                            <div class="card-header">
                                <ul class="nav nav-tabs">
                                    <li><a data-toggle="tab" class="btn btn-sm btn-outline-secondary " id="pendingc"
                                            href="#pending">Pending</a></li>
                                    <li><a data-toggle="tab" class="btn btn-sm btn-outline-secondary " id="terkirim"
                                            href="#menu1">Approved</a></li>
                                    <li><a data-toggle="tab" class="btn btn-sm btn-outline-secondary " id="ditolak"
                                            href="#menu2">Rejected</a></li>
                                </ul>
                            </div>
                            <div class="card card-body">
                                <input type="hidden" id="idc" value="">

                                <div class="tab-content">
                                    <div id="pending" class="tab-pane fade in active">
                                        <h1><span class="badge badge-secondary">Pending...</span></h1>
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
            </section>
        </div>
        </div>
        {{-- End content --}}
    </main>

@endsection

@push('after-script')
    <script>
        $(document).on('ready', function() {

            //init datepicker
            $('#date').datetimepicker({
                minDateTime: true,
            });
            //select 2
            $('#domain-select').select2({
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

            //hide jadwal tayang
            $('#event_jadwal').hide()

            //Hide select2 domain
            $('#pilih-domain').hide();

            //Event Custom pilih domain
            $('#custom_domain').on('change', function() {
                if ($(this).val() == "custom") {
                    $('#pilih-domain').show();
                } else {
                    $('#pilih-domain').hide();
                }
            })

            //Event Custom pilih domain
            $('#custom_schedule').on('change', function() {
                if ($(this).val() == 1) {
                    $('#event_jadwal').show();
                } else {
                    $('#event_jadwal').hide();
                    $('#jadwal_tayang').val('')
                }
            })
        });
        //datatables
        var table_galeri = $('#tb_galeri').DataTable({
            serverSide: true,
            processing: true,
            ajax: {
                url: "{{ route('backsite.galery.data') }}"
            },
            columns: [{
                    data: 'DT_RowIndex'
                },
                {
                    data: 'galery_detail.0.gambar',
                    render: function(data) {
                        var html =
                            `
                <center><img style="width: 100px !important;height: auto;" src="{{ asset('storage/galery') }}/${data}"><center>`
                        return html
                    }
                },
                {
                    data: 'judul'
                },
                {
                    data: 'dibuat_oleh'
                },
                {
                    data: 'dibuat_tgl'
                },
                {
                    data: 'jadwal_tayang'
                },
                {
                    data: 'status_konten',
                    render: function(data, type, row) {
                        var badge = '';
                        if (data == 'Draft') {
                            badge = 'badge-secondary';
                        }
                        if (data == 'Sending') {
                            badge = 'badge-warning';
                        }
                        if (data == 'Sent') {
                            badge = 'badge-success';
                        }
                        return `<span class="badge ${badge}">${data}</span>`;
                    }
                },
                {
                    data: 'type',
                    render: function(data, type, row) {
                        var type = '';
                        if (data == 0) {
                            type = 'Approval'
                        }
                        if (data == 1) {
                            type = 'Urgent'
                        }
                        return type;
                    }
                },
                {
                    data: 'moderator',
                    render: function(data, type, row) {
                        var checked = data == '1' ? 'checked' : '';
                        return `<div class="custom-control custom-switch">
                            <input ${checked} type="checkbox" class="custom-control-input toggle-moderator" id="customSwitch${row.id}" data-id="${row.id}">
                            <label class="custom-control-label" for="customSwitch${row.id}">Moderator</label>
                        </di`;
                    }
                },
                {
                    data: 'status_konten',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        var status = data == 'Draft' ? '' : 'hidden';
                        var html = `
                <div class="dropdown">
                <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                    </a>

                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                        <a href="#" data-id="${row.id}" data-toggle="modal" data-target="#modal-edit" class="dropdown-item btn-detail-edit"><i class="fas fa-edit nav-icon mr-1"></i> Edit</a>
                        <a type="button" data-id="${row.id}" class="dropdown-item btn-hapus" href="#"><i class="fas fa-trash nav-icon mr-2"></i> Delete </a>
                        <a href="{{ url('backsite/galery') }}/${row.slug}" class="dropdown-item"><i class="fas fa-eye nav-icon mr-1"></i> Details</a>
                        <a class="dropdown-item log btn btn-sm" data-id="${row.id}" id="${row.id}" name="log"><i class="fas fa-history nav-icon mr-2"></i>log</a>
                        <a href="#" data-id="${row.id}" class="dropdown-item kirim-langsung" ${status}><i class="fas fa-paper-plane nav-icon mr-1"></i> Send</a>
                        </div>
                        </div>
                        <div class="mt-2">
                </div>`;
                        return html;
                    }
                }
            ],
        });
        var no_foto = 0;
        // tambah foto
        $('#tambah-foto').on('click', function(e) {
            e.preventDefault()
            $('#file_belum_dipilih').hide()
            var form = `
            <div class="row foto${no_foto}" style="margin-bottom: 20px">
                <div class="col-md-4 cc-selector-2">
                    <div class="isi_foto_${no_foto}" style="display: none">
                        <input type="radio" name="cover" value="${no_foto}" id="foto_radio_${no_foto}">
                        <label for="foto_radio_${no_foto}"> Cover</label>
                        <img id="foto_${no_foto}" src="" alt="" class="img-fluid img-thumbnail">
                    </div>
                    <input class="form-control" type="file" name="foto[${no_foto}][file]" accept="image/*" id="input_foto_${no_foto}" onchange="pilih_foto(${no_foto})">
                    <button style="margin-top: 10px" type="button" class="btn btn-xs btn-warning" onclick="hapus_foto(${no_foto})" data-id="${no_foto}">Hapus</button>
                </div>
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Judul</label>
                        <input name="foto[${no_foto}][judul]" type="text" class="effect-3 form-control" placeholder="Input title">
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="foto[${no_foto}][deskripsi]" class="form-control effect-9" placeholder="Input description"></textarea>
                    </div>
                </div>
            </div>
            `

            $('#temp_gambar').append(form)
            no_foto++
        });
        // pilih foto
        function pilih_foto(id) {
            var input = document.getElementById('input_foto_' + id)

            var reader = new FileReader();
            reader.onload = function(e) {
                var dataURL = e.target.result;
                // $('#foto_'+id).css('background-image', 'url(' + dataURL + ')')

                var output = document.getElementById('foto_' + id);
                output.src = dataURL
            }
            reader.readAsDataURL(input.files[0])
            $('.isi_foto_' + id).show()
        }
        // hapus foto (modal)
        function hapus_foto(id) {
            $('.foto' + id).remove()
        }
        // simpan galeri ke draft
        $("#btn-draft").on('click', function(e) {
            e.preventDefault();
            if ($('input:radio').is(':checked')) {
                var form = document.getElementById('form-tambah');
                var formData = new FormData(form);
                $('.btn-draft').addClass('disabled');
                $('.btn-draft').html('<i class="fa fa-spinner fa-spin"></i> Tunggu');
                $('.progress-tambah').show();
                $.ajax({
                        xhr: function() {
                            var xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = evt.loaded / evt.total;
                                    percentComplete = parseInt(percentComplete * 100);
                                    $('.progress-bar').css('width', percentComplete + "%");
                                    $('.progress-bar').html(percentComplete + "%");
                                    if (percentComplete === 100) {}
                                }
                            }, false);
                            return xhr;
                        },
                        url: "{{ route('backsite.galery.store') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        cache: false,
                        processData: false,
                    })
                    .done(function(res) {
                        console.log(res)
                        if (res.status) {
                            swal('Berhasil !', res.message, 'success').then(function() {
                                $("#modal-tambah").modal('hide');
                                $('.form-tambah').val(null).trigger('change');
                                no_foto = 0;
                                $('#temp_gambar').empty()
                                $('#file_belum_dipilih').show()
                                table_galeri.draw();
                            });
                        } else {
                            var errors = ''
                            res.message.forEach(function(e) {
                                errors += e + "\n"
                            })
                            swal('Failed !', errors, 'warning')
                        }
                    })
                    .fail(function(res) {

                    })
                    .always(function() {
                        $('.progress-tambah').hide();
                        $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                        $('.btn-draft').removeClass('disabled');
                        $(".btn-draft").html('<i class="fas fa-drafting-compass"></i> Draf');
                    });
            } else {
                swal("Attention", "Choose One As Cover By Clicking One Image", "error")
            }
            // });
        });

        // langsung kirim galery
        $("#btn-kirim").on('click', function(e) {
            e.preventDefault();
            if ($('input:radio').is(':checked')) {
                var form = document.getElementById('form-tambah');
                var formData = new FormData(form);
                $('.btn-kirim').addClass('disabled');
                $('.btn-kirim').html('<i class="fa fa-spinner fa-spin"></i> Tunggu');
                $('.progress-tambah').show();
                $.ajax({
                        xhr: function() {
                            var xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = evt.loaded / evt.total;
                                    percentComplete = parseInt(percentComplete * 100);
                                    $('.progress-bar').css('width', percentComplete + "%");
                                    $('.progress-bar').html(percentComplete + "%");
                                    if (percentComplete === 100) {}
                                }
                            }, false);
                            return xhr;
                        },
                        url: "{{ url('backsite/galery/kirim-form') }}",
                        type: 'POST',
                        dataType: 'json',
                        data: formData,
                        contentType: false,
                        cache: false,
                        processData: false,
                    })
                    .done(function(res) {
                        console.log(res)
                        if (res.status) {
                            swal('Berhasil !', res.message, 'success').then(function() {
                                $("#modal-tambah").modal('hide');
                                $('.form-tambah').val(null).trigger('change');
                                no_foto = 0;
                                $('#temp_gambar').empty()
                                $('#file_belum_dipilih').show()
                                table_galeri.draw();
                            });
                        } else {
                            var errors = ''
                            res.message.forEach(function(e) {
                                errors += e + "\n"
                            })
                            swal('Failed !', errors, 'warning')
                        }
                    })
                    .fail(function(res) {

                    })
                    .always(function() {
                        $('.progress-tambah').hide();
                        $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                        $('.btn-kirim').removeClass('disabled');
                        $(".btn-kirim").html('<i class="fas fa-drafting-compass"></i> Draf');
                    });
            } else {
                swal("Attention", "Choose One As Cover By Clicking One Image", "error")
            }
            // });
        });
        //Hapus
        $(document).on('click', ".btn-hapus", function(event) {
            event.preventDefault();

            $('.progress').show();
            swal({
                    title: "Are you sure? Album Will be deleted !",
                    text: "Deleting an Album will delete the photos in it",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        var id = $(this).data('id')
                        $.ajax({
                                xhr: function() {
                                    var xhr = new window.XMLHttpRequest();
                                    xhr.upload.addEventListener("progress", function(evt) {
                                        if (evt.lengthComputable) {
                                            var percentComplete = evt.loaded / evt.total;
                                            percentComplete = parseInt(percentComplete * 100);
                                            $('.progress-bar').css('width', percentComplete +
                                                "%");
                                            $('.progress-bar').html(percentComplete + "%");
                                            if (percentComplete === 100) {}
                                        }
                                    }, false);
                                    return xhr;
                                },
                                url: "{{ URL('backsite/galery') }}" + "/" + id,
                                type: 'DELETE',
                                data: {
                                    _token: '{{ csrf_token() }}'
                                },
                            })
                            .done(function(xData) {
                                if (xData == 0) {
                                    swal("Album failed deleted !", {
                                        icon: 'warning'
                                    });
                                } else {
                                    swal("Album succesfully deleted !", {
                                        icon: "success",
                                    });
                                }
                            })
                            .fail(function() {

                            })
                            .always(function() {
                                table_galeri.draw();
                                $('.progress').hide();
                                $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                            });
                    } else {
                        swal("Album Not deleted !", {
                            icon: 'success'
                        });
                    }
                });
        });
        // View Edit
        $(document).on('click', '.btn-detail-edit', function(event) {
            event.preventDefault();
            var id = $(this).data('id')

            $(".body-edit").empty();
            $.ajax({
                    url: "{{ URL('backsite/galery') }}/" + id + "/edit",
                    type: 'GET',
                    beforeSend: function() {
                        $('.loading-modal').show();
                    },
                    complete: function() {
                        $(".loading-modal").hide();
                    }
                })
                .done(function(res) {
                    var hasil = '';
                    hasil += '<input type="hidden" name="id_galeri_di_news" value=' + res.data.id + '>' +
                        '<div class="form-group col-md-12 padding-0">' +
                        '<label for="judul">Judul Album</label>' +
                        '<input type="text" id="judul" name="judul" class="effect-3" value="' + res.data.judul +
                        '" required>' +
                        '<span class="focus-border"></span>' +
                        '</div>' +
                        '<label for="deskripsi">Deskripsi Album</label>' +
                        '<div class="form-group col-md-12 padding-0">' +
                        '<textarea rows="4" id="deskripsi" cols="20" name="deskripsi" class="form-control form-text effect-9" required>' +
                        res.data.deskripsi + '</textarea>' +
                        '<span class="focus-border"></span>' +
                        '</div>' +
                        '<input type="hidden" name="id" value="' + res.data.id + '">';
                    $(".body-edit").append(hasil);

                })
                .fail(function() {

                })
                .always(function() {

                });
        });
        // Update
        $(document).on('submit', ".form-edit", function(event) {
            event.preventDefault();
            var data = new FormData(this);
            var id = data.get('id')

            $('#btn-edit').addClass('disabled');
            $('#btn-edit').html('<i class="fa fa-spinner fa-spin"></i> Tunggu');
            $('.progress-edit').show();
            $.ajax({
                    xhr: function() {
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total;
                                percentComplete = parseInt(percentComplete * 100);
                                $('.progress-bar').css('width', percentComplete + "%");
                                $('.progress-bar').html(percentComplete + "%");
                                if (percentComplete === 100) {}
                            }
                        }, false);
                        return xhr;
                    },
                    contentType: false,
                    processData: false,
                    url: "{{ URL('backsite/galery') }}/" + id,
                    type: 'POST',
                    data: data,
                })
                .done(function(res) {
                    if (res.status) {
                        swal('Berhasil diubah !', res.message, 'success');
                        $('#modal-edit').modal('hide');
                    } else {
                        var errors = ''
                        res.message.forEach(function(e) {
                            errors += e + '\n'
                        })
                        swal('Gagal diubah !', errors, 'warning');
                    }
                })
                .fail(function() {

                })
                .always(function() {
                    table_galeri.draw();
                    $('.progress-edit').hide();
                    $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                    $('#btn-edit').removeClass('disabled');
                    $("#btn-edit").html('<i class="fa fa-floppy-o"></i> Simpan');
                });
        });
        // Moderator
        $(document).on('change', ".toggle-moderator", function(event) {

            var id = $(this).data('id');
            var status = $(this).prop('checked');
            $('.progress').show();
            setTimeout(function() {
                $.ajax({
                        xhr: function() {
                            var xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = evt.loaded / evt.total;
                                    percentComplete = parseInt(percentComplete * 100);
                                    $('.progress-bar').css('width', percentComplete + "%");
                                    $('.progress-bar').html(percentComplete + "%");
                                    if (percentComplete === 100) {}
                                }
                            }, false);
                            return xhr;
                        },
                        url: "{{ url('backsite/galery/update-moderator') }}",
                        type: 'PUT',
                        data: {
                            id: id,
                            status: status,
                            tipe: 'galery_moderator'
                        }
                    })
                    .done(function(res) {
                        if (res.status) {
                            swal('Success !', res.message, {
                                icon: 'success'
                            });
                        } else {
                            swal('Failed !', res.message, {
                                icon: 'warning'
                            });
                        }
                    })
                    .fail(function() {

                    })
                    .always(function() {
                        table_galeri.draw();
                        $('.progress').hide();
                        $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                    });
            }, 20);
        });
        //langsung kirim
        $(document).on('click', ".kirim-langsung", function(event) {
            swal({
                    title: "Are you sure send the album?",
                    buttons: true,
                })
                .then((willSend) => {
                    if (willSend) {
                        var id = $(this).data('id')
                        $.ajax({
                                url: "{{ url('backsite/galery/kirim-langsung') }}",
                                type: 'PUT',
                                data: {
                                    id: id
                                },
                            })
                            .done(function(res) {
                                if (res.status) {
                                    swal('Success !', res.message, {
                                        icon: 'success'
                                    });
                                } else {
                                    swal('Failed !', res.message, {
                                        icon: 'warning'
                                    });
                                }
                            })
                            .fail(function() {

                            })
                            .always(function() {
                                table_galeri.draw();
                            })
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
            var dataccc = $('#datatablec').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: "{{ url('backsite/log') }}",
                    data: {
                        id: $('#idc').val(),
                        status: 'galery',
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

            var ccc = $('#datatablecc').DataTable({
                serverSide: true,
                processing: true,
                paging: true,
                ajax: {
                    url: "{{ url('backsite/log') }}",
                    data: {
                        id: $('#idc').val(),
                        status: 'galery',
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
            var ccc = $('#datatableccc').DataTable({
                serverSide: true,
                processing: true,
                ajax: {
                    url: "{{ url('backsite/log') }}",
                    data: {
                        id: $('#idc').val(),
                        status: 'galery',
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
    </script>
@endpush

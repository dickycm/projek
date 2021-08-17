@extends('layouts.default')

{{-- set title --}}
@section('title', 'Galery Detail')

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
                                <li class="breadcrumb-item">Content</li>
                                <li class="breadcrumb-item">Galery</li>
                                <li class="breadcrumb-item active" aria-current="page">Galery Detail</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Galery Detail</h3>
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
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">List Photo</h3>
                                    </div>
                                </div>
                                <div class="box-header">
                                    <a href="{{ route('backsite-mkks.konten.galeri-album.index') }}"class="btn btn-danger btn-flat btn-primary ripple-effect btn-foto pull-right">
                                        <i class="fas fa-arrow-circle-left"></i> Back to Galery
                                    </a>
                                    <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-foto pull-right" data-toggle="modal" data-target="#modal-tambah">
                                        <i class="fa fa-image"></i>Add Photo
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{-- End Header table --}}

                        {{-- Table --}}
                        <div class="table-responsive card-body">
                            <table class="table table-striped bordered " id="tb_galeri" width="100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Photo</th>
                                        <th>Title</th>
                                        <th>Cover</th>
                                        <th>Show</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        {{-- End Table --}}
                    </div>
                    {{-- End Table --}}
                @endcan
                {{-- Modal  --}}
                <section class="col-lg-5 connectedSortable">
                    <!-- modal tambah -->
                    <div class="modal fade" id="modal-tambah" tabindex="-1" role="dialog" aria-labelledby=""
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form id="form-tambah" enctype="multipart/form-data" accept-charset="utf-8">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="">Add</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <div id="id-album-news"></div>
                                                <input type="hidden" value="{{ $galeri->id }}" name="id_galeri">
                                            <div>
                                            <p>
                                                <strong>Photo list :</strong>
                                            </p>
                                            <div class="well" id="file_belum_dipilih">File not selected...</div>
                                                <div id="temp_gambar">
                                                </div>
                                            </div>
                                            <div style="margin-top: 10px">
                                                <button type="button" class="btn btn-sm btn-success" id="tambah-foto"><i class="fa fa-plus"></i> Tambah Foto</button>
                                            </div>
                                        </div>
                                        <div class="progress-tambah" style="display:none;">
                                            <div class="progress-bar progress-bar-primary progress-bar-striped active"
                                            role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                            style="width:0%;">
                                            </div>
                                        </div>
                                        <div id="result"></div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-raised btn-flat btn-default ripple-effect"
                                            data-dismiss="modal">Close</button>
                                        <button type="submit"
                                            class="btn btn-raised btn-flat btn-primary ripple-effect btn-tambah"><i
                                            class="fa fa-paper-plane"></i> Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- modal edit -->
                    <div class="modal fade" id="modal-edit" tabindex="-1" role="dialog" aria-labelledby=""
                    aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="">Edit</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            </div>
                            <form class="form-edit">
                                @method('POST')
                                <center><span style="display: none;" class="loading-edit"><img src="{{asset('back-design/assets/img/sm.png')}}" style="width:256px;margin-top: 20px;"></span></center>
                                <div class="modal-body body-edit">


                                </div>
                                <div class="modal-footer">
                                <button type="button" class="btn btn-raised btn-flat btn-default ripple-effect"
                                    data-dismiss="modal">Close</button>
                                <button id="btn-edit" type="submit"
                                    class="btn btn-raised btn-flat btn-primary ripple-effect"><i
                                    class="fa fa-paper-plane"></i>Save</button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>

              </section>
            </div>
        </div>
    </main>
@endsection
@push('after-script')
    <script>
        //datatables
        var table_galeri = $("#tb_galeri").DataTable({
            "serverSide" : true,
            "processing" : true,
            "ajax" : {
                "url"   : "{{ route('backsite-mkks.konten.galeri-detail.datatable-detail', $galeri->slug) }}",
                "type"  : "GET"
            },
            "columns":[
            {
                "data": 'DT_RowIndex'
            },
            {
                "data" : "gambar",
                "render" : function(data){
                return `<img style="width: 100px !important;height: auto;" src="{{ asset('storage/galery-mkks/') }}/${data}">`
                }
            },
            {
                "data" : "judul"
            },
            {
                "data" : "cover",
                "render" : function(data, type, row){
                var checked = data == 1 ? 'checked' : '';
                return `
                <div style="display: flex; justify-content: center">
                    <input type="radio" name="radio1" ${checked} class="toggle-cover" data-id="${row.id}" data-on-color="primary" data-off-color="link"  class="switch-radio1">
                </div>`
                }
            },
            {
                "data" : "tayang",
                "render" : function(data, type, row){
                var active = data == 1 ? 'checked' : '';
                return `
                <div class="custom-control custom-switch">
                    <input ${active} type="checkbox" class="custom-control-input toggle-tayang" id="customSwitch${row.id}" data-id="${row.id}">
                    <label class="custom-control-label" for="customSwitch${row.id}">Show</label>
                </div`;
                }
            },
            {
                "data"       : null,
                "searchable" : false,
                "orderable"  : false,
                "render" : function(data, type, row, meta){
                var html = `
                <div class="dropdown">
                <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true"><i class="fa fa-navicon">Actions</i></button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                        <a href="#" data-id="${row.id}" data-toggle="modal" data-target="#modal-edit" class="dropdown-item btn-detail-edit btn-ubah" href="#">Edit</a>
                        <a type="button" data-id="${row.id}" class="dropdown-item btn-hapus" href="#">Delete </a>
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
                    <img id="foto_${no_foto}" src="" alt="" class="img-fluid img-thumbnail">
                </div>
                <input class="form-control" type="file" name="foto[${no_foto}][file]" accept="image/*" id="input_foto_${no_foto}" onchange="pilih_foto(${no_foto})">
                <button style="margin-top: 10px" type="button" class="btn btn-xs btn-warning" onclick="hapus_foto(${no_foto})" data-id="${no_foto}">Hapus</button>
            </div>
            <div class="col-md-8">
                <div class="form-group">
                <label>Judul</label>
                <input name="foto[${no_foto}][judul]" class="form-control" type="text" class="effect-3" placeholder="Masukkan Judul">
                </div>
                <div class="form-group">
                <label>Keterangan</label>
                <textarea name="foto[${no_foto}][deskripsi]" class="form-control effect-9" placeholder="Masukkan Keterangan"></textarea>
                </div>
            </div>
            </div>
            `
            $('#temp_gambar').append(form)
            no_foto++
        })
        // pilih foto
        function pilih_foto(id) {
            var input = document.getElementById('input_foto_'+id)

            var reader = new FileReader();
            reader.onload = function(e) {
            var dataURL = e.target.result;
            // $('#foto_'+id).css('background-image', 'url(' + dataURL + ')')
            var output = document.getElementById('foto_'+id);
            output.src = dataURL
            }
            reader.readAsDataURL(input.files[0])
            $('.isi_foto_'+id).show()
        }
        // hapus foto (modal)
        function hapus_foto(id) {
            $('.foto'+id).remove()
        }
        // Simpan Foto
        $(document).on('submit', '#form-tambah', function(event) {
            event.preventDefault();
            var data = new FormData(this)

            $(".btn-tambah").prop('disabled', true);
            $(".btn-tambah").html('<i class="fa fa-spin fa-spinner"></i> Tunggu');
            $('.progress-tambah').show();

            $.ajax({
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = evt.loaded / evt.total;
                            percentComplete = parseInt(percentComplete * 100);
                            $('.progress-bar').css('width',percentComplete+"%");
                            $('.progress-bar').html(percentComplete+"%");
                            if (percentComplete === 100) {
                            }
                        }
                    }, false);
                    return xhr;
                },
                url: "{{ route('backsite-mkks.konten.galeri-detail.store') }}",
                type: 'POST',
                data: data,
                contentType: false,
                cache      : false,
                processData: false,
            })
            .done(function(res) {
                if (res.success === true) {
                    swal('Berhasil ditambah !',{icon : 'success'}).then(function(){
                        $('#modal-tambah').modal('hide');
                        $('#temp_gambar').empty()
                        $('#file_belum_dipilih').show()
                        table_galeri.draw();
                    });
                } else {
                    var errors = '';
                    res.message.forEach(function(e) {
                        errors += e + '\n'
                    })
                    swal('Gagal ditambah !', errors, 'warning');
                }
            })
            .fail(function(xhr) {
                swal('Gagal !', xhr.responseJSON.data, 'warning');
            })
            .always(function() {
                $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                $('.progress-tambah').hide();
                $(".btn-tambah").prop('disabled', false);
                $(".btn-tambah").html('<i class="fa fa-floppy-o"></i> Simpan');
            });
        });
        // Hapus
        $(document).on('click', ".btn-hapus", function(event) {
            event.preventDefault();

            $('.progress').show();
            swal({
                title: "Yakin ?",
                text: "Foto Akan dihapus !",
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
                                $('.progress-bar').css('width',percentComplete+"%");
                                $('.progress-bar').html(percentComplete+"%");
                                if (percentComplete === 100) {
                                }
                            }
                            }, false);
                            return xhr;
                        },
                        url: "{{ route('backsite-mkks.konten.galeri-detail.destroy')}}",
                        type: 'POST',
                        data: {id:id},
                    })
                    .done(function(res) {
                        if (res.success === true) {
                            swal("Image succesfully deleted !", {
                                icon: "success",
                            });
                        }else {
                            swal("Image failed deleted !",{ icon : 'warning'});
                        }
                    })
                    .fail(function(xhr) {
                        swal('Gagal !', xhr.responseJSON.data, 'warning');
                    })
                    .always(function() {
                        table_galeri.draw();
                        $('.progress').hide();
                        $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                    });
                } else {
                    swal("Data Tidak Jadi dihapus !",{ icon : 'success'});
                }
            });
        });
        // View Edit
        $(document).on('click', '.btn-ubah', function(event) {
            event.preventDefault();
            var id = $(this).data('id');

            $(".body-edit").empty();
            $.ajax({
                url     : "{{ url('backsite-mkks/konten/galeri-detail') }}/"+id+"/edit-detail",
                type    : 'GET',
                beforeSend: function(){
                    $('.loading-edit').show();
                },
                complete: function(){
                    $(".loading-edit").hide();
                }
            })
            .done(function(res) {
                var hasil = '';
                hasil +=  `
                    <div class="form-group col-md-12 padding-0">
                        <label>Judul Foto</label>
                        <input type="text" name="judul" class="form-control" class="effect-3" value="${res.data.judul}">
                        <span class="focus-border"></span>
                    </div>
                    <input type="hidden" name="id" value="${res.data.id}">
                    <label for="">Deskripsi</label>
                    <div class="form-group col-md-12 padding-0">
                        <textarea name="deskripsi" rows="4" cols="20" class="form-control form-text effect-9">${res.data.deskripsi}</textarea>
                        <span class="focus-border"></span>
                    </div>
                    <div class="form-group col-md-12 padding-0">
                        <div class="progress-edit" style="display:none;">
                        <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">

                        </div>
                        </div>
                        <div id="result"></div>
                    </div>
                    <input type="hidden" name="id" value="${res.data.id}">
                `;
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

            $('#btn-edit').html('<i class="fa fa-spinner fa-spin"></i> Tunggu');
            $("#btn-edit").prop('disabled', true);
            $('.progress-edit').show();

            $.ajax({
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = evt.loaded / evt.total;
                            percentComplete = parseInt(percentComplete * 100);
                            $('.progress-bar').css('width',percentComplete+"%");
                            $('.progress-bar').html(percentComplete+"%");
                            if (percentComplete === 100) {
                            }
                        }
                    }, false);
                    return xhr;
                },
                url : "{{ route('backsite-mkks.konten.galeri-detail.update') }}",
                type: 'POST',
                data: data,
                contentType: false,
                cache      : false,
                processData: false
            })
            .done(function(res) {
                if (res.success === true) {
                    swal('Berhasil diubah !', res.data, 'success').then(function(){
                        $('#modal-edit').modal('hide');
                    });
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
                $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                $('.progress-edit').hide();
                $("#btn-edit").prop('disabled', false);
                $("#btn-edit").html('<i class="fa fa-floppy-o"></i> Simpan');
            });
        });

        $(document).on('change', ".toggle-tayang", function(event){
            var id = $(this).data('id');
            $('.progress').show();
            setTimeout(function(){
                $.ajax({
                    xhr: function(){
                        var xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                var percentComplete = evt.loaded / evt.total;
                                percentComplete = parseInt(percentComplete * 100);
                                $('.progress-bar').css('width',percentComplete+"%");
                                $('.progress-bar').html(percentComplete+"%");
                                if (percentComplete === 100) {
                            }
                            }
                        }, false);
                        return xhr;
                    },
                    url: "{{ route('backsite-mkks.konten.galeri-album.tayang') }}",
                    type: 'POST',
                    data: { id:id, type: 'detail', _token:'{{ csrf_token() }}' }
                })
                .done(function(res) {
                    if (res.success === true) {
                        swal('Success !', res.data,{ icon : 'success'});
                    } else {
                        swal('Failed !', res.message,{ icon : 'warning'});
                    }
                })
                .fail(function(xhr){
                    swal('Gagal !', xhr.responseJSON.data, 'warning');
                })
                .always(function(){
                    table_galeri.draw();
                    $('.progress').hide();
                    $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                });
            }, 20);
        });
        // Untuk Cover
        $(document).on('change', '.toggle-cover', function(event) {
            event.preventDefault();

            var id = $(this).data('id');
            var status = $(this).prop('checked');
            $('.progress').show();
            $.ajax({
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = evt.loaded / evt.total;
                            percentComplete = parseInt(percentComplete * 100);
                            $('.progress-bar').css('width',percentComplete+"%");
                            $('.progress-bar').html(percentComplete+"%");
                            if (percentComplete === 100) {
                            }
                        }
                    }, false);
                    return xhr;
                },
                url: "{{ route('backsite-mkks.konten.galeri-detail.cover') }}",
                type: 'POST',
                data: {id: id, _token:'{{ csrf_token() }}'},
            })
            .done(function(res) {
                if (res.success === true) {
                    swal('Berhasil !', res.data,'success');
                } else {
                    swal('Gagal !', '','warning');
                }
            })
            .fail(function(xhr) {
                swal('Gagal !', xhr.responseJSON.data, 'warning');
            })
            .always(function() {
                table_galeri.draw();
                $('.progress').hide();
                $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
            });
        });

    </script>
@endpush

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
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}">Dashboard</a></li>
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
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">Galery List</h3>
                                    </div>
                                </div>
                                <div class="box-header">
                                    <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-foto pull-right" data-toggle="modal" data-target="#modal-tambah">
                                        <i class="fa fa-image"></i> Add Album
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{-- End Header table --}}

                        {{-- Table --}}
                        <div class="table-responsive datatable-custom">
                            <table class="table table-striped bordered " id="tb_galeri" width="100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Cover Album</th>
<<<<<<< HEAD
                                        <th>Album Name</th>
                                        <th>User Created</th>
                                        <th>Created Date</th>
                                        <th>Showtimes</th>
=======
                                        <th>Nama Album</th>
<<<<<<< HEAD
<<<<<<< HEAD
                                        <th>Waktu Buat</th>
                                        <th>Status</th>
                                        <th>Action</th>
=======
=======
>>>>>>> 183d1266424eb71288f5fc4357f65b955a9239d9
                                        <th>User Pembuat</th>
                                        <th>Waktu Buat</th>
                                        <th>Jadwal Tayang</th>
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
                                        <th>Status</th>
<<<<<<< HEAD
>>>>>>> c4a8eb3579b01087dd79cc77b0f53bf52443d881
=======
                                        <th>Moderator</th>
                                        <th>Action</th>
>>>>>>> 183d1266424eb71288f5fc4357f65b955a9239d9
                                    </tr>
<<<<<<< HEAD
                                </thead>    
                            </table>
=======
                                </thead>
                                <tbody>
<<<<<<< HEAD
                                        <tr>
                                            <td>1</td>
                                            <td>i.jpg</td>
                                            <td>Album 1</td>
<<<<<<< HEAD
                                            <td>Rabu, 16 Desember 2020 09:10 WIB</td>
                                            <td>Sedang dikirim</td>
=======
                                            <td>User 1</td>
                                            <td>Rabu, 16 Desember 2020 09:10 WIB</td>
>>>>>>> c4a8eb3579b01087dd79cc77b0f53bf52443d881
                                            <td class="text-center">
                                                <!-- Dropdown -->
=======
                                @foreach($galery as $galery)
                                    <tr>
                                            <td> {{$loop->iteration}} </td>
                                            <td> 
                                            {{$galery->galery_detail[0]->gambar}}
 
                                            </td>
                                            <td> {{$galery->judul}}</td>
                                            <td> {{$galery->dibuat_oleh}}</td>
                                            <td> {{Carbon\Carbon::parse($galery->dibuat_tgl)->isoFormat('dddd, D MMMM Y HH:mm')}} WIB</td>
                                            <td>Rabu, 16 Desember 2020 09:10 WIB</td>
                                            <td>Sedang dikirim</td>
                                            <td>
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input" id="customSwitch{{$galery->id}}">
                                                    <label class="custom-control-label" for="customSwitch{{$galery->id}}">Moderator</label>
                                                </div>
                                            </td>
                                            <td>
>>>>>>> 183d1266424eb71288f5fc4357f65b955a9239d9
                                                <div class="dropdown">
                                                    <a class="btn btn-primary dropdown-toggle" href="#"
                                                        role="button" id="dropdownMenuLink" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">
                                                        Action
                                                    </a>

                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
<<<<<<< HEAD
<<<<<<< HEAD
=======
                                                            <a class="dropdown-item" href="">
                                                                Komentar
                                                            </a>
                                                            <a class="dropdown-item" href="">
                                                                Trafik
                                                            </a>
                                                            <a class="dropdown-item" href="">
                                                                Detail
                                                            </a>
>>>>>>> c4a8eb3579b01087dd79cc77b0f53bf52443d881
                                                            <a class="dropdown-item" href="" data-toggle="modal" data-target="#modal-tambah">
                                                                Edit
                                                            </a>
                                                            <a class="dropdown-item" href="">
<<<<<<< HEAD
                                                                Kirim
=======
                                                                Hapus
>>>>>>> c4a8eb3579b01087dd79cc77b0f53bf52443d881
                                                            </a>
=======
                                                    <a class="dropdown-item" href="#">Komentar</a>
                                                    <a class="dropdown-item" href="#">Trafik</a>
                                                    <a class="dropdown-item" href="#">Detail</a>
                                                    <a class="dropdown-item" href="#">Edit</a>
                                                    <a class="dropdown-item" href="#">Delete</a>
>>>>>>> 183d1266424eb71288f5fc4357f65b955a9239d9
                                                    </div>
                                                </div>
                                                <div class="mt-2">
                                                <a href="{{ route('galery.detail',$galery->id) }}" method="POST"><button class="btn btn-raised btn-flat btn-success ripple-effect btn-sm dropdown-toggle btn-circle" type="button"><i class="fa fa-image"></i></button></a>
                                                </div>
                                            </td>
<<<<<<< HEAD
<<<<<<< HEAD
=======
                                            <td>Jumat, 18 Juni 2021 09:10 WIB</td>
                                            <td>Sedang dikirim</td>
>>>>>>> c4a8eb3579b01087dd79cc77b0f53bf52443d881
                                        </tr>
                                </tbody>
                            </table>
=======
                                    </tr>
                                @endforeach
                                    </tbody>
                                </table>
>>>>>>> 183d1266424eb71288f5fc4357f65b955a9239d9
>>>>>>> 87ab306d26aecb278b6e2b84be0f6ef53e215c04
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
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                </div>
                                <div class="modal-body">
                                <div class="form-group col-md-12 padding-0">
                                    <label for="">Album Name</label>
                                    <input type="text" id="judul" name="judul" class="form-control form-tambah effect-3" placeholder="Masukkan Judul Album" required>
                                    <span class="focus-border"></span>
                                </div>

                                <div class="form-group col-md-12 padding-0">
                                    <label>Upload Foto</label>
                                    <div class="col-md-12" style="background-color: #f2dede;border-color: #ebcccc;border: 1px solid transparent;border-radius: 4px;padding: 15px;color: #a94442">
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
                                        <button type="button" class="btn btn-sm btn-success" id="tambah-foto"><i class="fa fa-plus"></i> Tambah Foto</button>
                                    </div>
                                </div>
                                    <div class="form-group col-md-4 padding-0">
                                        <label>Showtimes</label>
                                        <div class="input-group-prepend">
                                        <input type="text" class="form-control" name="jadwal_tayang" id="date">
                                        <button type="button" id="toggle-date" class="input-group-text"><i class="fa fa-calendar-alt"></i>
                                        </button>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12 padding-0">
                                        <label for="status_konten">Status Galery</label>
                                        <select id="status_konten" class="form-control" name="status_konten">
                                            <option value="" selected disabled>Select Status</option>
                                            <option value="0">Draf</option>
                                            <option value="1">Waiting</option>
                                            <option value="2">Show</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-12 padding-0">
                                        <label for="select2-dropdown">Forward Album</label>
                                        <select class="form-control" id="select2-dropdown">
                                            <option value="">Select Option</option>
                                            @foreach($domain as $row)
                                            <option value="">{{ $row }}</option>
                                            @endforeach
                                        </select>
                                        </select>
                                        </div>
                                    <div class="form-group col-md-12 padding-0">
                                    <label for="">Album Description</label>
                                        <textarea rows="4" id="keterangan_album" cols="20" name="deskripsi" class="form-control form-tambah form-text effect-9" required></textarea>
                                        <span class="focus-border"></span>
                                    </div>
                                    <div class="form-group col-md-12 padding-0">
                                        <div class="progress-tambah" style="display:none;">
                                            <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">

                                            </div>
                                        </div>
                                        <div id="result"></div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                <button type="button" class="btn btn-raised btn-flat btn-default ripple-effect" data-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-raised btn-flat btn-primary ripple-effect btn-tambah"><i class="fa fa-paper-plane"></i> Simpan</button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>
                    <!-- modal edit galeri -->
                    <div class="modal fade" id="modal-edit" role="dialog" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="">Edit</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>
                        <form class="form-edit">
                        @csrf
                            @method('PUT')
                            <center><span style="display: none; margin-top: 10px;" class="loading-modal"><img src="{{ asset('back-design/assets/img/sm.png') }}" style="width:256px;margin-top: 20px;"></span></center>
                            <div class="modal-body body-edit">


                            </div>
                            <div class="modal-footer">
                            <button type="button" class="btn btn-raised btn-flat btn-default ripple-effect" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-raised btn-flat btn-primary ripple-effect" id="btn-edit"><i class="fa fa-paper-plane"></i> Simpan</button>
                            </div>
                        </form>
                        </div>
                    </div>
                    </div>
                </section>
            </div>
        </div>
        {{--End content --}}
<<<<<<< HEAD
<<<<<<< HEAD

    </main>

    
=======
    </main>
=======
    </main>

>>>>>>> 183d1266424eb71288f5fc4357f65b955a9239d9
@endsection

@push('after-script')
    <script>
       
        $(document).on('ready', function (){
            
            //init datepicker
            $('#date').datetimepicker({
                minDateTime:true,
            });
            //select 2
            $('#select2-dropdown').select2();
        });
        //datatables
        var table_galeri = $('#tb_galeri').DataTable({
            scrollX: true,
            serverSide: true,
            processing: true,
            ajax: {
            url: "{{ route('backsite.galery.data') }}"
            },
            columns: [
            {data: 'DT_RowIndex'},
            {data: 'galery_detail.0.gambar', render: function(data) {
                var html = `
                <center><img style="width: 100px !important;height: auto;" src="{{ asset('storage/galery') }}/${data}"><center>`
                return html
            }},
            {data: 'judul'},
            {data: 'dibuat_oleh'},
            {data: 'dibuat_tgl'},
            {data: 'jadwal_tayang'},
            {data: 'status_konten'},
            {data: 'moderator', render: function(data, type, row) {
                return `<div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="customSwitch${row.id}">
                            <label class="custom-control-label" for="customSwitch${row.id}">Moderator</label>
                        </div>`;
            }},
            {
                data: null, orderable: false, searchable: false,
                render: function(data, type, row) {
                var html = `
                <div class="dropdown">
                    <a class="btn btn-primary dropdown-toggle" href="#"
                        role="button" id="dropdownMenuLink" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        Action
                    </a>

                        <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                        <a href="#" data-id="${row.id}" data-toggle="modal" data-target="#modal-edit" class="dropdown-item btn-detail-edit" href="#">Edit</a>
                        <a type="button" data-id="${row.id}" class="dropdown-item btn-hapus" href="#">Delete </a>
                        </div>
                        </div>
                        <div class="mt-2">
                    <a href="{{ url('backsite/galery') }}/${row.id}" class="btn btn-success">Details</a>
                </div>`;
                return html;
                }
            }
            ],
            })
        var no_foto = 0;
        // pilih foto
        function pilih_foto(id) {
            var input = document.getElementById('input_foto_'+id)

            var reader = new FileReader();
            reader.onload = function(e) {
            var dataURL = e.target.result;
            $('#foto_'+id).css('background-image', 'url(' + dataURL + ')')
            // var output = document.getElementById('foto_'+id);
            // output.src = dataURL
            }
            reader.readAsDataURL(input.files[0])
            $('.isi_foto_'+id).show()
        }
        // tambah foto
        $('#tambah-foto').on('click', function(e) {
            e.preventDefault()
            $('#file_belum_dipilih').hide()
            var form = `
            <div class="row foto${no_foto}" style="margin-bottom: 20px">
            <div class="col-md-4 cc-selector-2">
                <div class="isi_foto_${no_foto}" style="display: none">
                <input style="position: absolute; z-index: 99; left: 21px; top: 3px" type="radio" name="cover" value="${no_foto}" id="foto_radio_${no_foto}">
                <label class="drinkcard-cc" id="foto_${no_foto}" for="foto_radio_${no_foto}"></label>
                </div>
                <input class="form-control" type="file" name="foto[${no_foto}][file]" accept="image/*" id="input_foto_${no_foto}" onchange="pilih_foto(${no_foto})">
                <button style="margin-top: 10px" type="button" class="btn btn-xs btn-warning" onclick="hapus_foto(${no_foto})" data-id="${no_foto}">Hapus</button>
            </div>
            <div class="col-md-8">
                <div class="form-group">
                <label>Judul</label>
                <input name="foto[${no_foto}][judul]" type="text" class="effect-3" placeholder="Input title">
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
        })
            // hapus foto (modal)
        function hapus_foto(id) {
            $('.foto'+id).remove()
        }
        // simpan galeri
        $("#form-tambah").submit(function(event) {
            event.preventDefault();

            if ($('input:radio').is(':checked')) {
            var form = document.getElementById('form-tambah');
            var formData = new FormData(form);
            // $('.classRadio').each(function() {
            //   formData.append('radioId[]', $(this).val());
            // });

            $('.btn-tambah').addClass('disabled');
            $('.btn-tambah').html('<i class="fa fa-spinner fa-spin"></i> Tunggu');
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
                url: "{{ route('backsite.galery.store') }}",
                type: 'POST',
                dataType: 'json',
                data: formData,
                contentType: false,
                cache      : false,
                processData: false,
            })
            .done(function(res) {
                console.log(res)
                if (res.status) {
                swal('Berhasil !', res.message, 'success').then(function(){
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
                swal('Gagal !', errors,'warning')
                }
            })
            .fail(function(res) {

            })
            .always(function() {
                $('.progress-tambah').hide();
                $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
                $('.btn-tambah').removeClass('disabled');
                $(".btn-tambah").html('<i class="fa fa-floppy-o"></i> Simpan');
            });
            }else{
                swal ( "Perhatian" ,  "Pilih Salah Satu Sebagai Cover Dengan Cara Klik Salah Satu Gambar" ,  "error" )
            }
        });
        //Hapus
        $(document).on('click', ".btn-hapus", function(event) {
            event.preventDefault();

            $('.progress').show();
            swal({
            title: "Yakin ? Album Akan dihapus !",
            text: "Menghapus Album akan menghapus foto-foto didalamnya",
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
                url: "{{URL ('backsite/galery')}}"+"/"+id,
                type: 'DELETE',
                data:{
                    _token:'{{ csrf_token() }}'
                },
                })
                .done(function(xData) {
                if (xData == 0) {
                    swal("Data gagal dihapus !",{ icon : 'warning'});
                }else {
                    swal("Data Berhasil dihapus !", {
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
                swal("Data Tidak Jadi dihapus !",{ icon : 'success'});
            }
            });
        });
        // View Edit
        $(document).on('click', '.btn-detail-edit', function(event) {
            event.preventDefault();
            var id = $(this).data('id')

            $(".body-edit").empty();
            $.ajax({
            url     : "{{ URL('backsite/galery') }}/"+id+"/edit",
            type    : 'GET',
            beforeSend: function(){
                $('.loading-modal').show();
            },
            complete: function(){
                $(".loading-modal").hide();
            }
            })
            .done(function(res) {
            var hasil = '';
            hasil += '<input type="hidden" name="id_galeri_di_news" value='+res.data.id+'>'+
                    '<div class="form-group col-md-12 padding-0">'+
                        '<label for="judul">Judul Album</label>'+
                        '<input type="text" id="judul" name="judul" class="effect-3" value="'+res.data.judul+'" required>'+
                        '<span class="focus-border"></span>'+
                    '</div>'+
                    '<label for="deskripsi">Deskripsi Album</label>'+
                    '<div class="form-group col-md-12 padding-0">'+
                        '<textarea rows="4" id="deskripsi" cols="20" name="deskripsi" class="form-control form-text effect-9" required>'+res.data.deskripsi+'</textarea>'+
                        '<span class="focus-border"></span>'+
                    '</div>'+
                    '<input type="hidden" name="id" value="'+res.data.id+'">';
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
                    $('.progress-bar').css('width',percentComplete+"%");
                    $('.progress-bar').html(percentComplete+"%");
                    if (percentComplete === 100) {
                    }
                }
                }, false);
                return xhr;
            },
            contentType: false,
            processData: false,
            url        : "{{ URL('backsite/galery') }}/"+id,
            type       : 'POST',
            data       : data,
            })
            .done(function(res) {
            if (res.status) {
                swal('Berhasil diubah !', res.message, 'success');
                $('#modal-edit').modal('hide');
            }else {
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
        //select2
        

    </script>
<<<<<<< HEAD
>>>>>>> c4a8eb3579b01087dd79cc77b0f53bf52443d881
@endsection
=======
@endpush
>>>>>>> 183d1266424eb71288f5fc4357f65b955a9239d9

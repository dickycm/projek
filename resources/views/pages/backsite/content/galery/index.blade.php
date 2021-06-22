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
                                        <h3 class="card-header-title">List Galery</h3>
                                    </div>
                                </div>
                                <div class="box-header">
                                    <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-foto pull-right" data-toggle="modal" data-target="#modal-tambah">
                                        <i class="fa fa-image"></i> Tambah Album
                                    </button>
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
                                                    <input id="tableHomeSearch" type="search" class="form-control" placeholder="Search data" aria-label="Search data">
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
                        <div class="table-responsive datatable-custom">
                            <table class="table table-striped bordered " id="tb_galeri" width="100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Cover Album</th>
                                        <th>Nama Album</th>
                                        <th>User Pembuat</th>
                                        <th>Waktu Buat</th>
                                        <th>Jadwal Tayang</th>
                                        <th>Status</th>
                                        <th>Moderator</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                
                                </table>
                        </div>
                        {{-- End Table --}}

                        {{-- Footer table --}}
                        <div class="card-footer table-responsive">
                            <!-- Pagination -->
                            <div class="row justify-content-center justify-content-sm-between align-items-sm-center">
                                <div class="col-sm mb-2 mb-sm-0">
                                    <div class="d-flex justify-content-center justify-content-sm-start align-items-center">
                                        <span class="mr-2">Showing:</span>
                            
                                        <!-- Select -->
                                        <select id="datatableEntries" class="js-select2-custom"
                                                data-hs-select2-options='{
                                                "minimumResultsForSearch": "Infinity",
                                                "customClass": "custom-select custom-select-sm custom-select-borderless",
                                                "dropdownAutoWidth": true,
                                                "width": true
                                                }'>
                                        <option value="5" selected>5</option>
                                        <option value="10">10</option>
                                        <option value="15">15</option>
                                        <option value="20">20</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        </select>
                                        <!-- End Select -->
                            
                                        <span class="text-secondary mr-2">of</span>
                            
                                        <!-- Pagination Quantity -->
                                        <span id="datatableEntriesInfoTotalQty"></span>
                                    </div>
                                </div>
                        
                                <div class="col-sm-auto">
                                    <div class="d-flex justify-content-center justify-content-sm-end">
                                        <!-- Pagination -->
                                        <nav id="tableHomePagination" aria-label="Activity pagination"></nav>
                                    </div>
                                </div>
                            </div>
                            <!-- End Pagination -->
                        </div>
                        {{-- End Footer table --}}

                        {{-- pagination --}}
                    </div>
                    {{-- End Table --}}
                @endcan
                {{-- Modal --}}
                <section class="col-lg-5 connectedSortable">
                    <!-- modal add galeri -->
                    <div class="modal fade" id="modal-tambah" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                            <form id="form-tambah" enctype="multipart/form-data" accept-charset="utf-8">
                            @csrf
                                <div class="modal-header">
                                    <h4 class="modal-title" id="">Upload</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                </div>
                                <div class="modal-body">
                                <div class="form-group col-md-12 padding-0">
                                    <label for="">Nama Album</label>
                                    <input type="text" id="judul" name="judul" class="form-control form-tambah effect-3" placeholder="Masukkan Judul Album" required>
                                    <span class="focus-border"></span>
                                </div>

                                <div class="form-group col-md-12 padding-0">
                                    <label>Upload Foto</label>
                                    <div class="col-md-12" style="background-color: #f2dede;border-color: #ebcccc;border: 1px solid transparent;border-radius: 4px;padding: 15px;color: #a94442">
                                    <ol>
                                        <li>Pilih Salah Satu Sebagai Cover Dengan Cara Klik Salah Satu Gambar</li>
                                    </ol>
                                    </div>
                                    <div>
                                        <p>
                                            <strong>Daftar Foto :</strong>
                                        </p>
                                        <div class="well" id="file_belum_dipilih">File belum dipilih...</div>
                                        <div id="temp_gambar">
                                        </div>
                                    </div>
                                    <div style="margin-top: 10px">
                                        <button type="button" class="btn btn-sm btn-success" id="tambah-foto"><i class="fa fa-plus"></i> Tambah Foto</button>
                                    </div>
                                </div>
                                    <div class="form-group col-md-4 padding-0">
                                        <label>Jadwal Tayang</label>
                                        <div class="input-group-prepend">
                                        <input type="text" class="form-control" id="date" nama="jadwal_tayang">
                                        <button type="button" id="toggle-date" class="input-group-text"><i class="fa fa-calendar-alt"></i>
                                        </button>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-12 padding-0">
                                    <label for="">Deskripsi Album</label>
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
                </section>
            </div>
        </div>
        {{--End content --}}
    </main>

@endsection

@push('after-script')
    <script>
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
            <center><img style="width: 100px !important;height: auto;" src="{{ asset('storage/app/public/galery/${data}') }}"><center>`
            return html
          }},
          {data: 'judul'},
          {data: 'dibuat_oleh'},
          {data: 'dibuat_tgl', className: 'text-center'},
          {data: 'jadwal_tayang'},
          {data: 'status_konten'},
          {data: 'moderator', render: function(data, type, row) {
            return `<div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="customSwitch">
                        <label class="custom-control-label" for="customSwitch">Moderator</label>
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
                    <a class="dropdown-item" href="#">Komentar</a>
                    <a class="dropdown-item" href="#">Trafik</a>
                    <a class="dropdown-item" href="#">Detail</a>
                    <a class="dropdown-item" href="#">Edit</a>
                    <a class="dropdown-item" href="#">Delete</a>
                    </div>
                    </div>
                    <div class="mt-2">
                <a href="{{ route('backsite.galerydetail.index') }}" class="btn btn-success">Details</a>
            </div>`;
              return html;
            }
          }
        ],
        fnDrawCallback: function() {
          $('.toggle-moderator').bootstrapToggle({
            on: 'Moderator',
            off: 'Tidak',
            size: 'small'
          })
        }
      })
        $(document).on('ready', function (){
            //init datepicker
            $('#date').datetimepicker({
                minDateTime:true,
            });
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
                <input style="position: absolute; z-index: 99; left: 21px; top: 3px" type="radio" name="cover" value="${no_foto}" id="foto_radio_${no_foto}">
                <label class="drinkcard-cc" id="foto_${no_foto}" for="foto_radio_${no_foto}"></label>
                </div>
                <input class="form-control" type="file" name="foto[${no_foto}][file]" accept="image/*" id="input_foto_${no_foto}" onchange="pilih_foto(${no_foto})">
                <button style="margin-top: 10px" type="button" class="btn btn-xs btn-warning" onclick="hapus_foto(${no_foto})" data-id="${no_foto}">Hapus</button>
            </div>
            <div class="col-md-8">
                <div class="form-group">
                <label>Judul</label>
                <input name="foto[${no_foto}][judul]" type="text" class="effect-3" placeholder="Masukkan Judul">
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
            $('#foto_'+id).css('background-image', 'url(' + dataURL + ')')
            // var output = document.getElementById('foto_'+id);
            // output.src = dataURL
            }
            reader.readAsDataURL(input.files[0])
            $('.isi_foto_'+id).show()
        }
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

    </script>
@endpush

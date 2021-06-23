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
                                <li class="breadcrumb-item active" aria-current="page">Galery</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Galery</h3>
                    </div>
                </div>

                <div class="tab-content clearfix" style="background-color: #ffffff;">
        <div class="tab-pane active">
          <div class="card-without-round">
            <div class="clear">
              <section class="col-lg-12 connectedSortable wow fadeInUp">
                <div class="box box-primary">
                  <div class="progress" style="margin-bottom: 0px;display: none;">
                    <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar"
                      aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">

                    </div>
                  </div>
                  <div id="result"></div>
                  <div class="box-header">
                    <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-foto modal-tambah pull-right"
                      data-id="18" data-toggle="modal" data-target="#modal-tambah">
                      <i class="fa fa-image"></i> Tambah Foto
                    </button>
                  </div>
                  <div class="box-body">
                    <table id="tb_galeri" class="table table-striped table-hover display nowrap" width="100%">
                      <thead>
                        <tr>
                          <th class="text-center" width="1%">No</th>
                          <th class="text-center">Foto</th>
                          <th class="text-center">Judul</th>
                          <th class="text-center">Cover</th>
                          <th class="text-center">Tayang</th>
                          <th class="text-center" width="20%">
                            <center>Aksi</center>
                          </th>
                        </tr>
                      </thead>
                      <tbody>


                      </tbody>
                    </table>
                  </div>
                </div>
              </section>

              <section class="col-lg-5 connectedSortable">
                <!-- modal tambah -->
                <div class="modal fade" id="modal-tambah" tabindex="-1" role="dialog" aria-labelledby=""
                  aria-hidden="true">
                  <div class="modal-dialog">

                    <div class="modal-content">
                      <form id="form-tambah" enctype="multipart/form-data" accept-charset="utf-8">
                        <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title" id="">Tambah</h4>
                        </div>
                        <div class="modal-body">
                          <div class="form-group">
                            <div id="id-album-news"></div>
                            <input type="hidden" id="no_urut" value="5">
                            <input type="hidden" name="id_galeri" value="18">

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
                            data-dismiss="modal">Tutup</button>
                          <button type="submit"
                            class="btn btn-raised btn-flat btn-primary ripple-effect btn-tambah"><i
                              class="fa fa-paper-plane"></i> Simpan</button>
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
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="">Edit</h4>
                      </div>
                      <form class="form-edit">
                        @method('PUT')
                        <center><span style="display: none;" class="loading"><img src="{{ asset('cms/images/png/sm.png') }}" style="width:256px;margin-top: 20px;"></span></center>
                        <div class="modal-body body-edit">


                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-raised btn-flat btn-default ripple-effect"
                            data-dismiss="modal">Tutup</button>
                          <button id="btn-edit" type="submit"
                            class="btn btn-raised btn-flat btn-primary ripple-effect"><i
                              class="fa fa-paper-plane"></i> Simpan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

                <!-- modal detail -->
                <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-labelledby=""
                  aria-hidden="true">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <center><span style="display: none;" class="loading"><img src="{{ asset('cms/images/png/sm.png') }}" style="width:256px;margin-top: 20px;"></span></center>
                      <div class="modal-body modal-detail">

                      </div>
                    </div>
                  </div>
                </div>
              </section>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('script')
    <script>
      var no_foto = 0;
      // tambah foto
      $('#tambah-foto').on('click', function(e) {
        e.preventDefault()
        $('#file_belum_dipilih').hide()

        var form = `
        <div class="row foto${no_foto}" style="margin-bottom: 20px">
          <div class="col-md-4 cc-selector-2">
            <div class="isi_foto_${no_foto}" style="display: none">
              <img class="img-responsive" id="foto_${no_foto}" />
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
        data.append('album', "{{ Request::segment(count(Request::segments())) }}")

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
          url: "{{ route('dashboard.beranda.galeri-detail.store') }}",
          type: 'POST',
          data: data,
          contentType: false,
          cache      : false,
          processData: false,
        })
        .done(function(res) {
          if (res.status) {
            swal('Berhasil ditambah !',{icon : 'success'}).then(function(){
              $('#modal-tambah').modal('hide');
              $('#temp_gambar').empty()
              $('#file_belum_dipilih').show()
              table_galeri.draw();
            });
          }else {
            var errors = '';
            res.message.forEach(function(e) {
              errors += e + '\n'
            })
            swal('Gagal ditambah !', errors, 'warning');
          }
        })
        .fail(function() {

        })
        .always(function() {
          $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
          $('.progress-tambah').hide();
          $(".btn-tambah").prop('disabled', false);
          $(".btn-tambah").html('<i class="fa fa-floppy-o"></i> Simpan');
        });
      });

      var table_galeri = $("#tb_galeri").DataTable({
        "scrollX"    : true,
        "serverSide" : true,
        "processing" : true,
        "ajax" : {
          "url"   : "{{ url('dashboard/beranda/galeri-detail/data/').'/'.Request::segment(count(Request::segments())) }}",
          "type"  : "GET"
        },
        "columns":[
          {
            "data"       : 'index',
            "orderable"  : false,
            "searchable" : false,
            "className"  : 'text-center'
          },
          {
            "data" : "gambar",
            "render" : function(data){
              return `<img style="width: 100px !important;height: auto;" src="{{ asset('storage/'.session('domain').'/galeri/') }}/${data}">`
            }
          },
          {
            "data" : "judul"
          },
          {
            "data" : "cover",
            "render" : function(data, type, row){
              var checked = row.cover == 1 ? 'checked' : '';
              return `
              <div style="display: flex; justify-content: center">
                <input type="radio" name="radio1" ${checked} class="toggle-cover" data-id="${row.id}" data-on-color="primary" data-off-color="link"  class="switch-radio1">
              </div>`
            }
          },
          {
            "data" : "tayang",
            "render" : function(data, type, row){
              var active = row.tayang == 1 ? 'checked' : '';
              return `
              <div style="display: flex; justify-content: center">
                <div class="material-switch">
                  <input class="toggle-tayang" id="some${row.id}SwitchOptionPrimary" data-id="${row.id}" type="checkbox" ${active} />
                  <label for="some${row.id}SwitchOptionPrimary" class="label-primary"></label>
                </div>
              </div>`;
            }
          },
          {
            "data"       : null,
            "searchable" : false,
            "orderable"  : false,
            "render" : function(data, type, row, meta){
              var disabled = row.cover == 1 ? 'disabled="disabled"' : '';
              let detail = '<center><button type="button" class="btn btn-raised btn-flat btn-info ripple-effect btn-xs btn-detail" data-id="'+row.id+'" data-toggle="modal" data-target="#modal-detail"><i class="fa fa-search fa-fw"></i> Detail</button> ';
              let edit = '<button type="button" class="btn btn-raised btn-flat btn-success ripple-effect btn-xs btn-ubah" data-id="'+row.id+'" data-toggle="modal" data-target="#modal-edit"><i class="fa fa-edit"></i> Ubah</button>';
              let hapus = ' <button type="button" class="btn btn-raised btn-flat btn-danger ripple-effect btn-xs btn-hapus" data-id="'+row.id+'" data-src="'+row.foto+'" '+disabled+'><i class="fa fa-trash"></i> Hapus</button></center>';
              return detail+edit+hapus;
            }
          }
        ],
        "fnDrawCallback": function() {
          $('.toggle-demo').bootstrapToggle({
            on: 'Iya',
            off: 'Tidak',
            size: 'small'
          });
          $("[name='radio1']").bootstrapSwitch({
            on: 'Iya',
            off: 'Tidak'
          });
        },
      });

      // Detail
      $(document).on('click', '.btn-detail', function(event) {
        var id =$(this).data('id');
        $(".modal-detail").empty();
        $.ajax({
          type    : 'GET',
          url     : "{{ route('dashboard.beranda.galeri-detail.index') }}/"+id,
          beforeSend: function(){
            $('.loading').show();
          },
          complete: function(){
            $(".loading").hide();
          }
        })
        .done(function(res) {
          var tayang = res.data.tayang == '1' ? 'Ya' : 'Tidak';
          var cover = res.data.cover == '1' ? 'Ya' : 'Tidak';
          var waktu_edit = res.data.diubah_tgl == res.data.diubah_tgl ? 'Belum diedit' : res.data.diubah_tgl;
          var user_edit = res.data.diubah_oleh == null ? 'Belum diedit' : res.data.diubah_oleh.email;
          if (res.data.gambar != '') {
            var foto = `<img style="width:400px !important;height:auto;float:left;" src="{{ asset('storage/'.session('domain').'/galeri/') }}/${res.data.gambar}">`;
          } else {
            var foto = '<img style="width:200px !important;height:auto;float:left;" src="{{ asset('cms/images/bg/no_image.png') }}">';
          }
          var hasil = '';
          hasil += `<div class="nav-tabs-custom">
                      <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab_2" data-toggle="tab">Detail Informasi</a></li>
                        <li class="pull-right"><button data-dismiss="modal" class="btn btn-raised btn-flat btn-danger ripple-effect btn-xs" type="button"><i class="fa fa-times"></i></button></li>
                      </ul>
                      <div class="tab-content">
                        <div class="tab-pane active" id="tab_2">
                          <div class="table-responsive">
                            <table class="table table-hover table-striped">
                              <tr><td>Judul</td><td>${res.data.judul}</td></tr>
                              <tr><td>Deskripsi</td><td>${res.data.deskripsi}</td></tr>
                              <tr><td>Foto</td><td>${foto}</td></tr>
                              <tr><td>Tayang</td><td>${tayang}</td></tr>
                              <tr><td>Cover</td><td>${cover}</td></tr>
                              <tr><td>Dibuat&nbsp;oleh</td><td>${res.data.dibuat_oleh.email}</td></tr>
                              <tr><td>Tanggal buat</td><td>${res.data.dibuat_tgl}</td></tr>
                              <tr><td>Diedit&nbsp;oleh</td><td>${user_edit}</td></tr>
                              <tr><td>Tanggal edit</td><td>${waktu_edit}</td></tr>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>`;
          $(".modal-detail").append(hasil);
        })
        .fail(function() {

        })
        .always(function() {

        });
      });

      // View Edit
      $(document).on('click', '.btn-ubah', function(event) {
        event.preventDefault();
        var id = $(this).data('id');

        $(".body-edit").empty();
        $.ajax({
          url     : "{{ route('dashboard.beranda.galeri-detail.index') }}/"+id+"/edit",
          type    : 'GET',
          beforeSend: function(){
            $('.loading').show();
          },
          complete: function(){
            $(".loading").hide();
          }
        })
        .done(function(res) {
          var hasil = '';
          hasil +=  `
          <div class="form-group col-md-12 padding-0">
            <label>Judul Foto</label>
            <input type="text" name="judul" class="effect-3" value="${res.data.judul}">
            <span class="focus-border"></span>
          </div>
          <input type="hidden" name="id_galeri_detail_di_news" value="${res.data.id}">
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
          <input type="hidden" name="id" value="${res.data.id}">`;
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
          url : "{{ route('dashboard.beranda.galeri-detail.index') }}/"+id,
          type: 'POST',
          data: data,
          contentType: false,
          cache      : false,
          processData: false
        })
        .done(function(res) {
          if (res.status) {
            swal('Berhasil diubah !', res.message, 'success').then(function(){
              $('#modal-edit').modal('hide');
            });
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
          $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
          $('.progress-edit').hide();
          $("#btn-edit").prop('disabled', false);
          $("#btn-edit").html('<i class="fa fa-floppy-o"></i> Simpan');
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
              url: "{{ route('dashboard.beranda.galeri-detail.index') }}/"+id,
              type: 'DELETE',
            })
            .done(function(res) {
              if (res.status) {
                swal("Foto Berhasil dihapus !", {
                  icon: "success",
                });
              }else {
                swal("Data gagal dihapus !",{ icon : 'warning'});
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

      // Update tayang
      $("#tb_galeri").on("change", ".toggle-tayang",function(){
        var id     = $(this).data('id');
        var status = $(this).prop('checked');
        $('.progress').show();
        setTimeout(function () {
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
            url: "{{ route('dashboard.beranda.galeri-detail.update-tayang') }}",
            type: 'PUT',
            data: {id:id, status: status, tipe : 'galeri_detail'}
          })
          .done(function(res) {
            if (res.status) {
              swal('Berhasil !', res.message,'success');
            }else{
              swal('Gagal !', res.message,'warning');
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

      // Untuk Cover
      $(document).on('switchChange.bootstrapSwitch', '.toggle-cover', function(event) {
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
          url: "{{ route('dashboard.beranda.galeri-detail.update-cover') }}",
          type: 'PUT',
          data: {id: id, status:status},
        })
        .done(function(res) {
          if (res.status) {
            swal('Berhasil !', res.message,'success');
          }else{
            swal('Gagal !', '','warning');
          }
        })
        .fail(function() {

        })
        .always(function() {
          table_galeri.draw();
          $('.progress').hide();
          $('.progress-bar').css('width', '0%').attr('aria-valuenow', 0);
        });
      });
    </script>
@endsection

@push('after-script')
    <link rel="stylesheet" href="{{ asset('/back-design/assets/vendor/datetimepicker-master/build/jquery.datetimepicker.min.css') }}">
    <script src="{{ asset('/back-design/assets/vendor/datetimepicker-master/build/jquery.datetimepicker.full.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('/back-design/assets/vendor/fontawesome/css/all.min.css') }}">
    <script>
        $(document).on('ready', function (){
            //init datepicker
            $('#date').datetimepicker({
                minDateTime:true,
            });
        });
    </script>
@endpush

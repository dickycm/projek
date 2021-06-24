@extends('layouts.default')

{{-- set title --}}
@section('title', 'Video')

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
                            <li class="breadcrumb-item active" aria-current="page">Video</li>
                        </ol>
                    </nav>
                    <h3 class="page-title">Video</h3>
                </div>
            </div>

            <hr class="mb-5">
            @if(session()->has('message'))
            <div class="alert alert-success">
                {{ session()->get('message') }}
            </div>
            @endif
            {{-- Table --}}
            <div class="card">
                {{-- Header table --}}
                <div class="card-header">
                    <div class="row justify-content-between align-items-center flex-grow-1">
                        <div class="col-12 col-md">
                            {{-- title table --}}
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-header-title">List Video</h3>
                            </div>
                        </div>
                        <div class="box-header">
                            <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-foto pull-right btn-tambah" data-toggle="modal" data-target="#modal-tambah">
                                <i class="fa fa-video"></i> Tambah Video
                            </button>
                        </div>
                        
                    </div>
                </div>
                {{-- End Header table --}}

                {{-- Table --}}
                <div class="table-responsive ">
                    <table id="datatable" class="table table-bordered table-striped" width="100%">

                        <thead class="thead-light">
                            {{-- header table --}}
                            <tr>
                                <th class="text-center">Cover</th>
                                <th class="text-center">Judul</th>
                                <th class="text-center">Keterangan Video</th>
                                <th class="text-center">Waktu Upload</th>
                                <th class="text-center">Tayang</th>
                                <th class="text-center">Moderator</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Detail</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        
                    </table>
                </div>
                {{-- End Table --}}


                
            </div>
        </div>
        {{-- End Table --}}
        {{-- Modal --}}
        <section class="col-lg-5 connectedSortable">

            <!-- Modal Detail -->
            <div class="modal fade" id="modal_detail" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
              <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">

                  <!-- //End Modal Header -->
                  <div class="modal-body">
                    <div class="container">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                          <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Video</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Detail Informasi</a>
                          </li>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                          <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                              <video class="mt-1 video_preview" alt="" width="100%" height="400px" controls>
                                  
                              </video>
                          </div>
                          <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="table-responsive">
                                <table class="table table-hover modal_preview" id="modal_preview">
                                    
                                </table>
                            </div>
                          </div>
                        </div>
                    </div>
                  </div>
                  <!-- End Modal Body -->
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  </div>
                </div>
              </div>
            </div>


            <!-- modal tambah -->
            <div class="modal fade" id="modal-tambah" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="">Upload</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>
                        <div class="modal-body">
                            <form id="form-tambah" action="" method="POST" name="videoUpload" enctype="multipart/form-data" accept-charset="utf-8">
                                @csrf
                                <div class="form-group col-md-12 padding-0">
                                    <label for="judul" style="font-weight: bold; ">Judul Video</label>
                                    <input type="text" id="judul" name="judul" class="effect-2 form-control" placeholder="Masukkan Judul Video" required>
                                    <span class="focus-border"></span>
                                </div>
                                <div class="form-group col-md-12 padding-0">
                                    <label for="fileupload" style="font-weight: bold;">Upload Video</label>
                                    <div id="PreviewVideo"></div>
                                    <center><button type="button" style="display: none;" id="btnCreateThumb" class="btn btn-raised btn-flat btn-success ripple-effect" onclick="GetThumb()">Jadikan Thumbnail</button></center>
                                    <div class="custom-file mt-3">
                                        <input type="file" class="input-upload file_multi_video custom-file-input btn btn-primary" id="fileupload" name="video" accept="video/*, video/x-matroska">
                                        <label class="custom-file-label text-center" for="fileupload"><i class="fa fa-video-camera"></i> Pilih Video</label>
                                    </div>
                                </div>
                                <div class="form-group col-md-12 padding-0">
                                    <label for="thumbnail" style="font-weight: bold;  ">Thumbnail</label>
                                    <img style="width: 100%;height: auto;" id="thumbnail-src" src="">
                                    <input type="hidden" name="thumbnail" id="thumbnail" required>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md">
                                        <div class="form-group col-md-12 padding-0">
                                            <label for="tayang" style="font-weight: bold; ">Jadwal Tayang</label>
                                            <input type="text" name="tayang" class="form-control" id="tayang" required autocomplete="off">
                                        </div>
                                    </div>
                                
                                    <div class="col-md">
                                        <div class="form-group col-md-12 padding-0">
                                            <label for="status" style="font-weight: bold; ">Status Konten</label>
                                            <select class="form-control" style="width: 100%;" id="status" name="status" >
                                                <option value="0" selected>Urgent</option>
                                                <option value="1">Approval</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group col-md-12 padding-0">
                                    <label for="domain" style="font-weight: bold;">Domain</label>
                                    <select class="form-control select2" style="width: 100%;" id="domain" name="states[]" multiple="multiple">
                                        @foreach( $domains as $domain )
                                            <option value="{{ $domain->id }}">{{ $domain->domain }}</option>
                                        @endforeach/
                                    </select>
                                </div>

                                <div class="form-group col-md-12 padding-0">
                                    <label for="keterangan" style="font-weight: bold; ">Keterangan</label>
                                    <textarea placeholder="Masukkan Keterangan Tentang Video" name="deskripsi" rows="4" cols="20" class="form-control effect-9 form-text" id="deskripsi" required></textarea>
                                    <span class="focus-border"></span>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-raised btn-flat btn-default ripple-effect btn-close" id="close-video" data-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-raised btn-flat btn-primary ripple-effect">Tambah</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- End Modal Tambah -->

            <!-- Start Modal Edit -->
            <div class="modal fade" id="modal_edit" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="">Edit</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>
                        <div class="modal-body">
                            <form id="form-edit" enctype="multipart/form-data" accept-charset="utf-8">
                                @csrf
                                <input type="hidden" name="edit_id" id="edit_id">
                                <div class="form-group col-md-12 padding-0">
                                    <label for="">Judul Video</label>
                                    <input type="text" name="edit_judul" id="edit_judul" class="effect-2 form-control" placeholder="Masukkan Judul Video" required>
                                    <span class="focus-border"></span>
                                </div>
                                <div class="form-group col-md-12 padding-0">
                                    <label for="tayang">Tayang</label>
                                    <input type="text" name="edit_tayang" class="form-control" id="edit_tayang" required autocomplete="off">
                                </div>
                                <div class="form-group col-md-12 padding-0">
                                    <label for="keterangan">Keterangan</label>
                                    <textarea placeholder="Masukkan Keterangan Tentang Video" name="edit_keterangan" rows="4" cols="20" class="form-control effect-9 form-text" id="edit_keterangan" required></textarea>
                                    <span class="focus-border"></span>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-raised btn-flat btn-default ripple-effect" id="close-video" data-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-raised btn-flat btn-primary ripple-effect btn-tambah" id="edit_simpan" data-resource="video"><i class="fa fa-paper-plane"></i> Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Modal Edit -->

    </div>
    </section>
    </div>
    {{--End content --}}

</main>


@endsection

@push('after-script')
<script>
    $(document).ready(function(){

    //datatable
        $('#datatable').DataTable({
            serverSide: true,
            processing: true,
            ajax: {
                url: "{{ route('backsite.video.index') }}"
            },
            columns: [
                {
                    data: 'cover',
                    name: 'cover'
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
                    data: 'dibuat_tgl',
                    name: 'Waktu Upload'
                },
                {
                    data: 'jadwal_tayang',
                    name: 'jadwal tayang',
                },
                {
                    data: 'moderator',
                    name: 'moderator'
                },
                {
                    data: 'status_konten',
                    name: 'status konten',
                },
                {
                    data: 'detail',
                    name: 'detail',
                    orderable: false,
                },
                {
                    data: 'aksi',
                    name: 'aksi',
                    orderable: false,
                }
            ]
        })

        $('#tayang').datetimepicker({
            format: 'Y-m-d H:i:s'
        });

        $('#domain').select2({
            tags: true,
            placeholder: 'Select Domain',
            allowClear: true
        });

        $('#myTab a').on('click', function (e) {
          e.preventDefault()
          $(this).tab('show')
        })
    });

    // Preview Video
    $(document).on("change", ".file_multi_video", function(evt) {
        document.getElementById('btnCreateThumb').style.display = "";
        var source = document.createElement('video');
        $(source).attr('controls', '');
        source.id = 'IdVideo';
        source.style.cssText = 'width:100%;height: 300px;';

        var sourceChild = document.createElement('source');
        sourceChild.id = "SourceId";
        sourceChild.src = "";
        // sourceChild.type = type;

        source.appendChild(sourceChild);
        $("#PreviewVideo").html(source);

        var source = $('#SourceId');
        source[0].src = URL.createObjectURL(this.files[0]);
        source.parent()[0].load();
    });

    //Mengambil Thumbnail
    function GetThumb() {
        var video = document.getElementById('IdVideo');
        var canvas = document.createElement('CANVAS');
        var context = canvas.getContext('2d');
        canvas.width = 640;
        canvas.height = 480;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        var dataURI = canvas.toDataURL('image/jpeg');
        $('#thumbnail-src').attr("src", dataURI);
        $('#thumbnail').attr('value', dataURI);
    }

    var dulu = $(".label-upload").html();
    $(document).on('change', '.input-upload', function(event) {
        event.preventDefault();
        var filenya = event.target.files[0].name;
        var baru = ' ' + dulu + ' ' + filenya;
        $(".label-upload").html(baru);
    });

    $('.btn-tambah').click(function() {
        $('#form-tambah')[0].reset()
            // $('#id').val('')
            $('#form-tambah').attr('action', "{{ route('backsite.video.store') }}")
            $('#status').select2({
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
    })

    $(document).on('submit', '#form-tambah', function(event) {
        event.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: $(this).attr('method'),
            typeData: "JSON",
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(data) {
                // console.log(data.message);
                $('#modal-tambah').modal('hide');
                $('#form-tambah').trigger('reset')
                $('#PreviewVideo video source').attr('src', '')
                $('#PreviewVideo video')[0].load()
                $('#thumbnail-src').attr('src', '')
                $('#btn-close').click();
                $('#datatable').DataTable().ajax.reload()
                swal('Success !', data.message, 'success');
            },
            error: function(xhr) {
                console.log(xhr);
                swal('Success !', data.responseJSON.message, 'success');
            }
        })
    })

    // Modal Edit Data
    const modalEdit = $('#modal_edit')
    $('body').on('click', '.button_modal-edit', function() {
        var id = $(this).data('id');

        $.ajax({
            url: '{{ route('backsite.video.edit') }}',
            dataType: 'json',
            type: 'POST',
            data: {
                id: id
            },
            success: function(data) {
                // alert(data.judul)
                $('#edit_id').val(data.id);
                $('#edit_judul').val(data.judul);
                // $('#edit_tayang').val(dateTime);
                $('#edit_keterangan').val(data.deskripsi);
                modalEdit.modal('show');
            }
        });
    });

    //Modal Update Data
    $('body').on('submit', '#form-edit', function(e) {
        e.preventDefault()

        let data = new FormData(this)

        var id = $('#edit_id').val();

        $.ajax({
            url: ' {{ route('backsite.video.update') }} ',
            // method: 'PUT',
            type: 'POST',
            processData: false,
            contentType: false,
            data: data,
            success: function(data) {
                console.log(data)
                if (data.status) {
                    swal('Success !', data.message, 'success');
                    // alert('Your data updated');
                    $('#datatable').DataTable().ajax.reload()
                    modalEdit.modal('hide');
                }
            }

        });

    });

    //Modal Button Delete
    $(document).on('click', ".button_delete", function(event) {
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
                    url: "{{ route('backsite.video.destroy') }}",
                    type: 'post',
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    }
                })
                .done(function(data) {
                    if (data.message) {
                        swal("Data Berhasil dihapus !", {
                            icon: "success",
                        });
                        $('#datatable').DataTable().ajax.reload()
                    } else {
                        swal("Data gagal dihapus !", {
                            icon: 'warning'
                        });
                    }
                })
                .fail(function() {

                })
            } else {
                swal("Penghapusan dibatalkan !", {
                    icon: 'success'
                });
            }
        });
    });

    //Detail Informasi Video
    $('body').on('click', '.detail', function() {
        var id = $(this).data('id');

        $.ajax({
            url: '{{ route('backsite.video.edit') }}',
            // dataType: 'json',
            type: 'POST',
            data: {
                id: id,
                _token: "{{ csrf_token() }}"
            },
            success: function(data) {
                // console.log(data.id);

                //Menampilkan Video
                //Belum Terpikirkan logicnya

                //Menampilkan Detail Informasi
                let result = '';
                result += `
                <tr><td>Judul</td><td>${data.judul}</td></tr>
                <tr><td>Keterangan</td><td>${data.deskripsi}</td></tr>
                <tr><td>Dibuat&nbsp;oleh</td><td>${data.dibuat_oleh}</td></tr>
                <tr><td>Tanggal buat</td><td>${data.dibuat_tgl}</td></tr>
                <tr><td>Diedit&nbsp;oleh</td><td>${data.diubah_oleh}</td></tr>
                <tr><td>Tanggal edit</td><td>${data.diubah_tgl}</td></tr>
                `;
                $('#modal_preview').html(result);

            }
        });
    });
    

</script>
@endpush

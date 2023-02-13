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
                                <li class="breadcrumb-item"><a class="breadcrumb-link"
                                        href="{{ route('backsite.dashboard.index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item">Content</li>
                                <li class="breadcrumb-item active" aria-current="page">Video</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Video</h3>
                    </div>
                </div>

                <hr class="mb-5">
                @if (session()->has('message'))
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
                                <button
                                    class="btn btn-raised btn-flat btn-primary ripple-effect btn-foto pull-right btn-tambah"
                                    data-toggle="modal" data-target="#modal-tambah">
                                    <i class="fa fa-video"></i> Tambah Video
                                </button>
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
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                                        id="btn-close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <!-- general form elements -->
                                    <div class="card-header">
                                        <ul class="nav nav-tabs">
                                            <li><a data-toggle="tab" class="btn btn-sm btn-outline-secondary "
                                                    id="pendingc" href="#pending">Pending</a></li>
                                            <li><a data-toggle="tab" class="btn btn-sm btn-outline-secondary "
                                                    id="terkirim" href="#menu1">Approved</a></li>
                                            <li><a data-toggle="tab" class="btn btn-sm btn-outline-secondary "
                                                    id="ditolak" href="#menu2">Rejected</a></li>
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

                    {{-- Table --}}
                    <div class="table-responsive mt-3">
                        <table id="datatable" class="table table-bordered table-striped" width="100%">

                            <thead class="thead-light">
                                {{-- header table --}}
                                <tr>
                                    <!-- <th class="text-center">No</th> -->
                                    <th class="text-center">Cover</th>
                                    <th class="text-center">Title</th>
                                    <th class="text-center">Video Caption</th>
                                    <th class="text-center">Time Uploaded</th>
                                    <th class="text-center">Showtimes</th>
                                    <th class="text-center">Show</th>
                                    <th class="text-center">Type Blast</th>
                                    <th class="text-center">Moderator</th>
                                    <th class="text-center">Status</th>
                                    <!-- <th class="text-center">Kirim</th> -->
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
                <div class="modal fade" id="modal_detail" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">

                            <!-- //End Modal Header -->
                            <div class="modal-body">
                                <div class="container">
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home"
                                                role="tab" aria-controls="home" aria-selected="true">Video</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile"
                                                role="tab" aria-controls="profile" aria-selected="false">Detail
                                                Informasi</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content" id="myTabContent">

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
                                <button type="button" class="close" data-dismiss="modal"
                                    aria-hidden="true">&times;</button>
                            </div>
                            <div class="modal-body">
                                <form id="form-tambah" action="" method="POST" name="videoUpload"
                                    enctype="multipart/form-data" accept-charset="utf-8">
                                    @csrf
                                    <div class="form-group col-md-12 padding-0">
                                        <label for="judul" style="font-weight: bold; ">Judul Video</label>
                                        <input type="text" id="judul" name="judul"
                                            class="effect-2 form-control" placeholder="Masukkan Judul Video" required>
                                    </div>
                                    <div class="form-group col-md-12 padding-0">
                                        <label for="fileupload" style="font-weight: bold;">Upload Video</label>
                                        <div id="PreviewVideo"></div>
                                        <center><button type="button" style="display: none;" id="btnCreateThumb"
                                                class="btn btn-raised btn-flat btn-success ripple-effect"
                                                onclick="GetThumb()">Jadikan Thumbnail</button></center>
                                        <div class="custom-file mt-3">
                                            <input type="file"
                                                class="input-upload file_multi_video custom-file-input btn btn-primary"
                                                id="fileupload" name="video" accept="video/*, video/x-matroska">
                                            <label class="custom-file-label text-center" for="fileupload"><i
                                                    class="fas fa-video"></i> Pilih Video</label>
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
                                                <label for="status" style="font-weight: bold; ">Domain</label>
                                                <select class="form-control" style="width: 100%;" id="pilih_domain"
                                                    name="pilih_domain">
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

                                        <div class="col-md">
                                            <div class="form-group col-md-12 padding-0">
                                                <label for="tayang" style="font-weight: bold; ">Jadwal Tayang</label>
                                                <select class="form-control" style="width: 100%;" id="pilih_tayang"
                                                    name="pilih_tayang">
                                                    <option value="0" selected>Now</option>
                                                    <option value="1">Pilih Jadwal</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group col-md-12 padding-0" id="beberapa_domain">
                                        <label for="tambah_domain" style="font-weight: bold; ">Domain</label>
                                        <select class="form-control select2 tambah_domain" style="width: 100%;"
                                            id="tambah_domain" name="domain[]" multiple="multiple">
                                        </select>
                                    </div>

                                    <div class="form-group col-md-12 padding-0" id="tayang">
                                        <label for="tayang" style="font-weight: bold; ">Jadwal Tayang</label>
                                        <input type="text" name="tayang" class="form-control" id="tambah_tayang"
                                            autocomplete="off">
                                    </div>

                                    <div class="form-group col-md-12 padding-0">
                                        <label for="status" style="font-weight: bold; ">Status</label>
                                        <select class="form-control" style="width: 100%;" id="status" name="type">
                                            <option value="0">Approval</option>
                                            <option value="1">Urgent</option>

                                        </select>
                                    </div>

                                    <div class="form-group col-md-12 padding-0">
                                        <label for="keterangan" style="font-weight: bold; ">Keterangan</label>
                                        <textarea placeholder="Masukkan Keterangan Tentang Video" name="deskripsi" rows="4" cols="20"
                                            class="form-control effect-9 form-text" id="deskripsi" required></textarea>
                                        <span class="focus-border"></span>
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

                                    <div class="modal-footer">
                                        <button type="submit"
                                            class="btn btn-raised btn-flat btn-secondary ripple-effect btn-draft">
                                            Draft</button>
                                        <button type="button"
                                            class="btn btn-raised btn-flat btn-danger ripple-effect btn-close"
                                            id="close-video" data-dismiss="modal">Close</button>
                                        <button type="submit"
                                            class="btn btn-raised btn-flat btn-primary ripple-effect btn-tambah">Send</button>
                                    </div>
                                </form>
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
                                    <button type="button" class="close" data-dismiss="modal"
                                        aria-hidden="true">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <form id="form-edit" enctype="multipart/form-data" accept-charset="utf-8">
                                        @csrf
                                        <input type="hidden" name="edit_id" id="edit_id">
                                        <div class="form-group col-md-12 padding-0">
                                            <label for="">Judul Video</label>
                                            <input type="text" name="edit_judul" id="edit_judul"
                                                class="effect-2 form-control" placeholder="Masukkan Judul Video" required>
                                            <span class="focus-border"></span>
                                        </div>
                                        <!-- <div class="form-group col-md-12 padding-0">
                                                        <label for="tayang">Tayang</label>
                                                        <input type="text" name="edit_tayang" class="form-control" id="edit_tayang" required autocomplete="off">
                                                    </div> -->
                                        <div class="form-group col-md-12 padding-0">
                                            <label for="keterangan">Keterangan</label>
                                            <textarea placeholder="Masukkan Keterangan Tentang Video" name="edit_keterangan" rows="4" cols="20"
                                                class="form-control effect-9 form-text" id="edit_keterangan" required></textarea>
                                            <span class="focus-border"></span>
                                        </div>
                                        <div class="modal-footer">

                                            <button type="button"
                                                class="btn btn-raised btn-flat btn-danger ripple-effect" id="tutup-video"
                                                data-dismiss="modal">Tutup</button>

                                            <button type="submit"
                                                class="btn btn-raised btn-flat btn-primary ripple-effect btn-tambah"
                                                id="edit_simpan" data-resource="video"><i class="fa fa-paper-plane"></i>
                                                Simpan</button>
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
        {{-- End content --}}

    </main>


@endsection

@push('after-script')
    <script>
        $(document).ready(function() {

            //datatable
            $('#datatable').DataTable({
                serverSide: true,
                processing: true,
                scrollX: false,

                ajax: {
                    url: "{{ route('backsite.video.index') }}"
                },
                columns: [{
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
                        data: 'tayang',
                        name: 'tayang',
                        orderable: false,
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
                        data: 'moderator',
                        name: 'moderator',
                        orderable: false,
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                    },
                    {
                        data: 'aksi',
                        name: 'aksi',
                        orderable: false,
                    }
                ],
            })

            $('#tambah_tayang').datetimepicker({
                format: 'd-M-Y H:i:s'
            });

            $('#edit_tayang').datetimepicker({
                format: 'd-M-Y H:i:s'
            });


            //call select2 domain
            $('#tambah_domain').select2({
                placeholder: 'Select an domain',
                ajax: {
                    url: "{{ route('backsite.video.domain') }}",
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

            $('#myTab a').on('click', function(e) {
                e.preventDefault()
                $(this).tab('show')
            });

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

        //Tambah Data ke Draft
        $('.btn-draft').click(function() {
            // $('#id').val('')
            $('#form-tambah').attr('action', "{{ route('backsite.video.draf') }}")
            if ($('#tambah_tayang').show()) {
                $text = $('#tambah_tayang').val()
            }
            $('.progress-tambah').show();
        })


        // Tambah Data ke Store
        $('.btn-tambah').click(function() {
            // $('#id').val('')
            $('#form-tambah').attr('action', "{{ route('backsite.video.store') }}")
            if ($('#tambah_tayang').show()) {
                $text = $('#tambah_tayang').val()
            }
            $('.progress-tambah').show();
        })

        $(document).on('submit', '#form-tambah', function(event) {
            event.preventDefault();

            $.ajax({
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = evt.loaded / evt.total;
                            console.log('skipped')
                            percentComplete = parseInt(percentComplete * 100);
                            $('.progress-bar').css('width', percentComplete + "%");
                            $('.progress-bar').html(percentComplete + "%");
                            console.log('skipped 2')
                            if (percentComplete === 100) {}
                        }
                    }, false);
                    return xhr;
                },
                url: $(this).attr('action'),
                type: $(this).attr('method'),
                typeData: "JSON",
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(data) {
                    // console.log(data);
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
                    console.log(xhr)
                    swal('Error !', xhr.responseText, 'error');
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


                    $('#edit_id').val(data.id);
                    $('#edit_judul').val(data.judul);
                    $('#edit_tayang').val(data.jadwal_tayang);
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
                    // console.log(data)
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
        const modalDetail = $('#modal_detail');
        $('body').on('click', '.detail', function() {
            var id = $(this).data('id');

            $.ajax({
                url: '{{ route('backsite.video.preview') }}',
                // dataType: 'json',
                type: 'POST',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(data) {
                    // console.log(data.videos.video);

                    //Menampilkan Status Konten di Detail Informasi
                    if (data.videos.status_konten == 0) {
                        // console.log($(data.status_konten))
                        status_konten = 'Draft';
                        // return text;
                    } else if (data.videos.status_konten == 1) {
                        status_konten = 'Progress';
                    } else {
                        status_konten = 'Terkirim';
                    }

                    // console.log(text)

                    //Menampilkan Detail Video dan Menampilkan Detail Informasi
                    var base = "{{ asset('storage/' . session('domain') . '/video') }}/";
                    var video =
                        '<video class="mt-1 video_preview" alt="" width="100%" height="400px" controls><source src="' +
                        base + data.videos.video + '"></video>';
                    var diubah_oleh = data.videos.diubah_oleh == null ? 'Belum diedit' : data.admins;
                    var diubah_tgl = data.videos.diubah_tgl == null ? 'Belum diedit' : data.videos
                        .diubah_tgl;
                    let result = '';
                    result += `
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        ${video}
                    </div>
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="table-responsive">
                            <table class="table table-hover modal_preview" id="modal_preview">
                                <tr><td>Judul</td><td>${data.videos.judul}</td></tr>
                                <tr><td>Keterangan</td><td>${data.videos.deskripsi}</td></tr>
                                <tr><td>Dibuat&nbsp;oleh</td><td><?php echo $admins; ?></td></tr>
                                <tr><td>Tanggal buat</td><td>${data.videos.dibuat_tgl}</td></tr>
                                <tr><td>Diedit&nbsp;oleh</td><td>${diubah_oleh}</td></tr>
                                <tr><td>Tanggal edit</td><td>${diubah_tgl}</td></tr>
                                <tr><td>Status Konten</td><td>${status_konten}</td></tr>
                            </table>
                        </div>
                    </div>
                `;

                    $('#myTabContent').html(result);

                    modalDetail.modal('show')

                }
            });
        });

        //Button Moderator
        $(document).on('change', '.moderator', function() {
            let id = $(this).attr('value')
            $.ajax({
                url: "{{ route('backsite.video.moderator') }}",
                type: 'POST',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    // console.log(res);
                    $('#datatable').DataTable().ajax.reload()
                    swal("Success!", res.message, "success");
                },
                error: function(xhr) {
                    // console.log(xhr);
                    swal('Gagal !', xhr.responseJSON.message, 'warning');
                }
            })
        });

        //Button Tayang
        $(document).on('change', '.tayang', function() {
            let id = $(this).attr('value')
            $.ajax({
                url: "{{ route('backsite.video.tayang') }}",
                type: 'POST',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    // console.log(res);
                    $('#datatable').DataTable().ajax.reload()
                    swal("Success!", res.message, "success");
                },
                error: function(xhr) {
                    // console.log(xhr);
                    swal('Gagal !', res.responseJSON.message, 'warning');
                }
            })
        });

        $('#beberapa_domain').hide();
        $(document).on('change', '#pilih_domain', function(event) {
            event.preventDefault();

            if ($('#pilih_domain').val() == "all") {
                $('#beberapa_domain').hide();

            } else {
                $('#beberapa_domain').show();
            }

        });

        $('#tayang').hide();
        $(document).on('change', '#pilih_tayang', function(event) {
            event.preventDefault();

            if ($('#pilih_tayang').val() == 0) {
                $('#tayang').hide();

            } else {
                $('#tayang').show();
            }

        });

        $(document).on('click', "#kirim", function(event) {
            event.preventDefault();
            var id = $(this).data('id');
            // console.log(id);
            swal({
                    text: "Data Akan Dikirim !",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        $.ajax({
                                url: "{{ route('backsite.video.kirim') }}",
                                type: 'post',
                                data: {
                                    id: id,
                                    _token: "{{ csrf_token() }}"
                                }
                            })
                            .done(function(data) {
                                if (data.message) {
                                    swal("Data Berhasil dikirim !", {
                                        icon: "success",
                                    });
                                    $('#datatable').DataTable().ajax.reload()
                                } else {
                                    swal("Data gagal dikirim !", {
                                        icon: 'warning'
                                    });
                                }
                            })
                            .fail(function() {

                            })
                    } else {
                        swal("Pengiriman dibatalkan !", {
                            icon: 'success'
                        });
                    }
                });
        });



        $(document).on('click', '.log', function(event) {
            event.preventDefault();
            $('#idc').val($(this).data('id'));

            $('#modal').modal('show');

        });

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
                        status: 'video',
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
                ajax: {
                    url: "{{ url('backsite/log') }}",
                    data: {
                        id: $('#idc').val(),
                        status: 'video',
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
                        status: 'video',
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

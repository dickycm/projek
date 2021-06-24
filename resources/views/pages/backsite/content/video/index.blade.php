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
                            <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-foto pull-right" data-toggle="modal" data-target="#modal-tambah">
                                <i class="fa fa-video"></i> Tambah Video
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
                    <table id="tableHome" class="table table-bordered table-striped table-thead-bordered table-nowrap table-align-middle card-table" data-hs-datatables-options='{
                                        "columnDefs": [{
                                            "targets": [1],
                                            "orderable": true
                                            }],
                                        "order": [[ 0, "desc" ]],
                                        "info": {
                                            "totalQty": "#datatableEntriesInfoTotalQty"
                                        },
                                        "entries": "#datatableEntries",
                                        "orderCellsTop": true,
                                        "search": "Pencarian",
                                        "isResponsive": true,
                                        "isShowPaging": false,
                                        "paging": true,
                                        "pagination": "tableHomePagination",
                                        "pageLength": 5,
                                        "scroller": false
                                    }'>

                        <thead class="thead-light">
                            {{-- header table --}}
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Cover</th>
                                <th class="text-center">Judul</th>
                                <th class="text-center">Keterangan Video</th>
                                <th class="text-center">User Pembuat</th>
                                <th class="text-center">Waktu Upload</th>
                                <th class="text-center">Tayang</th>
                                <th class="text-center">Moderator</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Detail</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $i = 1; ?>
                            @foreach($videos as $video )
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td> <img src="{{ asset('storage/thumbnail/' . $video->cover) }}" alt="" width="160" height="120"> </td>
                                <td>{{ $video->judul }}</td>
                                <td>{{ $video->deskripsi }}</td>
                                <td>{{ $video->dibuat_oleh }}</td>
                                <td>{{ date('d-m-Y H:i:s', strtotime($video->dibuat_tgl)) }}</td>
                                <td>{{ date('d-m-Y', strtotime($video->jadwal_tayang)) }}</td>
                                <td>
                                    <label class="switch"><input type="checkbox" id="togBtn">
                                        <div class="slider round">
                                            <span class="on">Moderator</span>
                                            <span class="off">Tidak</span>
                                        </div>
                                    </label>
                                </td>
                                <td>Menunggu</td>
                                <td>
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_detail">Detail</button>
                                </td>
                                <td class=" text-center">
                                    <div class="dropdown">
                                          <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-sm dropdown-toggle btn-circle" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-expanded="true">Actions</button>
                                          <ul class="dropdown-menu dropdown-menu-right">
                                            <li><form action="{{route('backsite.video.destroy', $video->id)}}" method="post">
                                        {{ method_field('DELETE') }}
                                        @csrf
                                        <button type="submit" class="btn btn-sm" onclick="return confirm('Apakah Anda Yakin Menghapus Data Ini')"><i class="fa fa-trash"></i> Delete</button>
                                    </form></li>
                                    <li><button class="btn btn-raised btn-flat ripple-effect btn-foto pull-right button_modal-edit" data-id="{{ $video->id }}" data-resource="video">
                                            <i class="fa fa-edit"></i>Edit
                                        </button></li>
                                          </ul>
                                        </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- End Table --}}


                {{-- Footer table --}}
                <div class="          card-footer table-responsive">
                    <!-- Pagination -->
                    <div class="row justify-content-center justify-content-sm-between align-items-sm-center">
                        <div class="col-sm mb-2 mb-sm-0">
                            <div class="d-flex justify-content-center justify-content-sm-start align-items-center">
                                <span class="mr-2">Showing:</span>

                                <!-- Select -->
                                <select id="datatableEntries" class="js-select2-custom" data-hs-select2-options='{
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
                              <video class="mt-1" alt="" width="100%" height="400px" controls>
                                  <source src="{{ asset('storage/video/' . $video->video) }}">
                              </video>
                          </div>
                          <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <tr><td>Judul</td><td>{{ $video->judul }}</td></tr>
                                    <tr><td>Keterangan</td><td>{{ $video->deskripsi }}</td></tr>
                                    <tr><td>Tayang</td><td>{{ $video->tayang }}</td></tr>
                                    <tr><td>Dibuat&nbsp;oleh</td><td>{{ $video->dibuat_oleh }}</td></tr>
                                    <tr><td>Tanggal buat</td><td>{{ date('d-m-Y H:i:s', strtotime($video->dibuat_tgl)) }}</td></tr>
                                    <tr><td>Diedit&nbsp;oleh</td><td>{{ $video->diubah_oleh }}</td></tr>
                                    <tr><td>Tanggal edit</td><td>{{ date('d-m-Y H:i:s', strtotime($video->diubah_tgl)) }}</td></tr>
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
                            <form id="form-tambah" method="post" name="videoUpload" enctype="multipart/form-data" accept-charset="utf-8">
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
                                            <input type="text" name="tayang" class="form-control" id="tayang" required>
                                        </div>
                                    </div>
                                
                                    <div class="col-md">
                                        <div class="form-group col-md-12 padding-0">
                                            <label for="status" style="font-weight: bold; ">Status Konten</label>
                                            <select class="form-control" id="status" name="status" >
                                                <option value="0" selected>Draf</option>
                                                <option value="1">Menunggu</option>
                                                <option value="2">Tayang</option>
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
                                    <textarea placeholder="Masukkan Keterangan Tentang Video" name="deskripsi" rows="4" cols="20" class="form-control effect-9 form-text" id="keterangan" required></textarea>
                                    <span class="focus-border"></span>
                                </div>
                                <div class="progress-tambah" style="background-color: white;">
                                    <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">
                                        <span></span>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-raised btn-flat btn-default ripple-effect" id="close-video" data-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-raised btn-flat btn-primary ripple-effect btn-tambah">Tambah</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- End Modal Tambah -->

            <!-- Start Modal Edit -->
            <div class="modal fade" id="modal-edit" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="">Edit</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>
                        <div class="modal-body">
                            <form id="form-edit" enctype="multipart/form-data" accept-charset="utf-8">
                                {{ method_field('PUT') }}
                                @csrf
                                <input type="hidden" name="edit_id" id="edit_id">
                                <div class="form-group col-md-12 padding-0">
                                    <label for="">Judul Video</label>
                                    <input type="text" name="edit_judul" id="edit_judul" class="effect-2 form-control" placeholder="Masukkan Judul Video" required>
                                    <span class="focus-border"></span>
                                </div>
                                <!-- <div class="form-group col-md-12 padding-0">
                                    <label for="tayang">Tayang</label>
                                    <input type="datetime-local" name="edit_tayang" id="edit_tayang" class="effect-2 form-control" placeholder="Y-mm-dd H:i:s" required>
                                    <span class="focus-border"></span>
                                </div> -->
                                <div class="form-group col-md-12 padding-0">
                                    <label for="keterangan">Keterangan</label>
                                    <textarea placeholder="Masukkan Keterangan Tentang Video" name="edit_keterangan" rows="4" cols="20" class="form-control effect-9 form-text" id="edit_keterangan" required></textarea>
                                    <span class="focus-border"></span>
                                </div>
                                <div class="progress-tambah" style="background-color: white;">
                                    <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">
                                        <span></span>
                                    </div>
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
    //menampilkan tanggal / jam tayang
    $(document).ready(function(){     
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
</script>

<script>
    // preview video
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

    //mengambil thumbnail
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
</script>

<!-- edit data -->
<script>
    const modalEdit = $('#modal-edit')
    $('body').on('click', '.button_modal-edit', function() {
        var id = $(this).data('id');
        var resource = $(this).data("resource");
        $.ajax({
            url: '/backsite/' + resource + '/' + id + '/edit',
            dataType: 'json',
            type: 'get',
            data: {
                id: id
            },
            success: function(data) {
                $('#edit_id').val(data.id);
                $('#edit_judul').val(data.judul);
                // $('#edit_tayang').val(dateTime);
                $('#edit_keterangan').val(data.deskripsi);
                modalEdit.modal('show')
            }
        });
    });

    $('body').on('submit', '#form-edit', function(e) {
        e.preventDefault()

        let data = new FormData(this)

        var id = $('#edit_id').val();

        $.ajax({
            url: '/backsite/video/' + id,
            // method: 'PUT',
            type: 'POST',
            processData: false,
            contentType: false,
            data: data,
            success: function(data) {
                console.log(data)
                if (data.status) {
                    // alert('Your data updated');
                    modalEdit.modal('hide');
                }
            }

        });

    });
</script>
@endpush

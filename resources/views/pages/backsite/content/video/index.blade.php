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
                                <i class="fa fa-image"></i> Tambah Video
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
                                <!-- <th class="text-center">Moderator</th> -->
                                <th class="text-center">Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $i = 1; ?>
                            @foreach($videos as $video )
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td> <img src="{{ asset('/storage/thumbnail/' . $video->cover) }}" alt="" width="160" height="120"> </td>
                                <td>{{ $video->judul }}</td>
                                <td>{{ $video->deskripsi }}</td>
                                <td>{{ $video->dibuat_oleh }}</td>
                                <td>{{ date('d-m-Y H:i:s', strtotime($video->dibuat_tgl)) }}</td>
                                <td>{{ date('d-m-Y', strtotime($video->jadwal_tayang)) }}</td>
                                <!-- <td>
                                    <label class="switch"><input type="checkbox" id="togBtn">
                                        <div class="slider round">
                                            <span class="on">Moderator</span>
                                            <span class="off">Tidak</span>
                                        </div>
                                    </label>
                                </td> -->
                                <td>Proses</td>
                                <td class=" text-center">
                                    <form action="{{route('backsite.video.destroy', $video->id)}}" method="post">
                                        {{ method_field('DELETE') }}
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda Yakin Menghapus Data Ini')">Delete</button>
                                    </form>
                                    <div class="box-header">
                                        <button class="btn btn-raised btn-flat btn-primary ripple-effect btn-foto pull-right" data-toggle="modal" id="button_modal-edit" data-target="#modal-edit" data-id="{{ $video->id }}" data-resource="video">
                                            Edit
                                        </button>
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
            <!-- modal tambah -->
            <div class="modal fade" id="modal-tambah" role="dialog" aria-labelledby="" aria-hidden="true">
                <div class="modal-dialog">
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
                                <div class="form-group col-md-12 padding-0">
                                    <label for="tayang" style="font-weight: bold; ">Jadwal Tayang</label>
                                    <input type="datetime-local" name="tayang" class="effect-2 form-control" id="tayang" required>
                                    <span class="focus-border"></span>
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
                                    <button type="submit" class="btn btn-raised btn-flat btn-secondary ripple-effect mr-auto">Draf</button>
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
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <form id="form-edit" action="" enctype="multipart/form-data" accept-charset="utf-8">
                                <input type="hidden" name="_method" value="PUT">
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
    function toDatetimeLocal() {
        const date = new Date(),
            ten = (i) => ((i < 10 ? '0' : '') + i),
            YYYY = date.getFullYear(),
            MTH = ten(date.getMonth() + 1),
            DAY = ten(date.getDate()),
            HH = ten(date.getHours()),
            MM = ten(date.getMinutes()),
            SS = ten(date.getSeconds())
        // MS = ten(date.getMilliseconds())

        return `${YYYY}-${MTH}-${DAY} ${HH}:${MM}:${SS}`


    }
    $('body').on('click', '#button_modal-edit', function() {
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

            }
        });
    });

    $('body').on('click', '#edit_simpan', function() {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var id = $('#edit_id').val();
        var judul = $('#edit_judul').val();
        var deskripsi = $('#edit_keterangan');
        // console.log(judul)
        // var resource = $(this).data("resource");
        $.ajax({
            url: {
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                {
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
               
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
                                                                                        }
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            }
            // dataType: 'json',
            type: 'PUT',
            data: $(this).serialize(),
            success: function(data) {
                console.log(data)
                // alert('Your data updated');
                // return data;
            }

        });
    });
</script>
@endpush
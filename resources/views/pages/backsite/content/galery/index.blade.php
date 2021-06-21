@extends('layouts.default')

{{-- set title --}}
@section('title', 'Galery')

@section('content')
    <main id="content" role="main" class="main">
        {{-- content --}}
        <div class="content container">
            <div class="page-header">
<<<<<<< HEAD

=======
>>>>>>> a17abc62c69da71f7cd2e70751a7d8a0e757497d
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
<<<<<<< HEAD
                
                <hr class="mb-5">
=======

                <hr class="mb-5">
                @can('galery_access')
>>>>>>> a17abc62c69da71f7cd2e70751a7d8a0e757497d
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
<<<<<<< HEAD
                
                        {{-- Table --}}
                        <div class="table-responsive datatable-custom">
                            <table id="tableHome" class="table table-bordered table-striped table-thead-bordered table-nowrap table-align-middle card-table"
                                    data-hs-datatables-options='{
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
                                        "search": "#tableHomeSearch",
                                        "isResponsive": false,
                                        "isShowPaging": false,
                                        "paging": true,
                                        "pagination": "tableHomePagination",
                                        "pageLength": 5
                                    }'>

                                <thead class="thead-light">
                                    {{-- header table --}}
=======

                        {{-- Table --}}
                        <div class="table-responsive datatable-custom">
                            <table class="table table-striped bordered " id="datatable" width="100%">
                                <thead>
>>>>>>> a17abc62c69da71f7cd2e70751a7d8a0e757497d
                                    <tr>
                                        <th>No</th>
                                        <th>Cover Album</th>
                                        <th>Nama Album</th>
<<<<<<< HEAD
                                        <th>Waktu Buat</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                        
                                <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>i.jpg</td>
                                            <td>Album 1</td>
                                            <td>Rabu, 16 Desember 2020 09:10 WIB</td>
                                            <td>Sedang dikirim</td>
                                            <td class="text-center">
                                                <!-- Dropdown -->
                                                <div class="dropdown">
                                                    <a class="btn btn-primary dropdown-toggle" href="#" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                            <a class="dropdown-item" href="" data-toggle="modal" data-target="#modal-tambah">
                                                                Edit
                                                            </a>
                                                            <a class="dropdown-item" href="">
                                                                Kirim
                                                            </a>
                                                    </div>
                                                </div>
                                                <!-- End Dropdown -->
                                            </td>
                                        </tr>
                                </tbody>
                            </table>
                        </div>
                        {{-- End Table --}}
                    
=======
                                        <th>User Pembuat</th>
                                        <th>Waktu Buat</th>
                                        <th>Jadwal Tayang</th>
                                        <th>Status</th>
                                        <th>Moderator</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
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
                                                    <a href="" class="btn btn-success">Details</a>
                                                </div>
                                            </td>
                                    </tr>
                                @endforeach
                                    </tbody>
                                </table>
                        </div>
                        {{-- End Table --}}

>>>>>>> a17abc62c69da71f7cd2e70751a7d8a0e757497d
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
<<<<<<< HEAD
                        </div>
                    </div>
                    {{-- End Table --}}
=======

                        {{-- pagination --}}
                    </div>
                    {{-- End Table --}}
                @endcan
>>>>>>> a17abc62c69da71f7cd2e70751a7d8a0e757497d
                {{-- Modal --}}
                <section class="col-lg-5 connectedSortable">
                    <!-- modal add galeri -->
                    <div class="modal fade" id="modal-tambah" role="dialog" aria-hidden="true">
<<<<<<< HEAD
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                        <form id="form-tambah" enctype="multipart/form-data" accept-charset="utf-8">
                            <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h4 class="modal-title" id="">Upload</h4>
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

                            <label for="">Deskripsi Album</label>
                            <div class="form-group col-md-12 padding-0">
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
        {{--End content --}}

    </main>

    
@endsection
=======
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                            <form id="form-tambah" enctype="multipart/form-data" accept-charset="utf-8">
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
                                        <label>Tanggal Tayang</label>
                                        <div class="input-group-prepend">
                                        <input type="text" class="form-control" id="date">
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
            // hapus foto (modal)
        function hapus_foto(id) {
            $('.foto'+id).remove()
        }

    </script>
@endpush
>>>>>>> a17abc62c69da71f7cd2e70751a7d8a0e757497d

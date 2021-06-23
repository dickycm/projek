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
                                    <tr>
                                        <th>No</th>
                                        <th>Cover Album</th>
                                        <th>Nama Album</th>
<<<<<<< HEAD
                                        <th>Waktu Buat</th>
                                        <th>Status</th>
                                        <th>Action</th>
=======
                                        <th>User Pembuat</th>
                                        <th>Waktu Buat</th>
                                        <th>Action</th>
                                        <th>Jadwal Tayang</th>
                                        <th>Status</th>
>>>>>>> c4a8eb3579b01087dd79cc77b0f53bf52443d881
                                    </tr>
                                </thead>
                        
                                <tbody>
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
                                                <div class="dropdown">
                                                    <a class="btn btn-primary dropdown-toggle" href="#" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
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
                                                    </div>
                                                </div>
                                                <!-- End Dropdown -->
                                            </td>
<<<<<<< HEAD
=======
                                            <td>Jumat, 18 Juni 2021 09:10 WIB</td>
                                            <td>Sedang dikirim</td>
>>>>>>> c4a8eb3579b01087dd79cc77b0f53bf52443d881
                                        </tr>
                                </tbody>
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
                        </div>
                    </div>
                    {{-- End Table --}}
                {{-- Modal --}}
                <section class="col-lg-5 connectedSortable">
                    <!-- modal add galeri -->
                    <div class="modal fade" id="modal-tambah" role="dialog" aria-hidden="true">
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
<<<<<<< HEAD

    </main>

    
=======
    </main>
@endsection
@section('script')
    <script>
    
    
    
    
    </script>
>>>>>>> c4a8eb3579b01087dd79cc77b0f53bf52443d881
@endsection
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
                                        <i class="fa fa-image"></i> Tambah Foto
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
                            <table class="table table-striped bordered " id="datatable" width="100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Foto</th>
                                        <th>Judul</th>
                                        <th>Cover</th>
                                        <th>Tayang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($galery as $galery)
                                    <tr>
                                            <td> {{$loop->iteration}} </td>
                                            <td> {{$galery->galeridetail->gambar}}</td>
                                            <td> {{$galery->judul}}</td>
                                            <td> Cover 1</td>
                                            <td> Aktive</td>
                                            <td>
                                                <div class="dropdown">
                                                    <a class="btn btn-primary dropdown-toggle" href="#"
                                                        role="button" id="dropdownMenuLink" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">
                                                        Action
                                                    </a>

                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                    <a class="dropdown-item" href="#">Detail</a>
                                                    <a class="dropdown-item" href="#">Ubah</a>
                                                    <a class="dropdown-item" href="#">Hapus</a>
                                                    </div>
                                                </div>
                                                
                                            </td>
                                    </tr>
                                @endforeach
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

                        {{-- pagination --}}
                    </div>
                    {{-- End Table --}}
                @endcan
                {{-- Modal --}}
                <section class="col-lg-5 connectedSortable">
                    <!-- modal add foto -->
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
                
                </section>
            </div>
        </div>
        {{--End content --}}
    </main>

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

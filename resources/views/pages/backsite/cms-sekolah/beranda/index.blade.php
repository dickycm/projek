@extends('layouts.default')

{{-- set title --}}
@section('title', 'Beranda')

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
                                                               href="{{ route('backsite.dashboard.index') }}">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item">CMS</li>
                                <li class="breadcrumb-item active" aria-current="page">Beranda</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Beranda</h3>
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
                                <div class="progress" style="margin-bottom: 0px;display: none;">
                                    <div class="progress-bar progress-bar-primary progress-bar-striped active"
                                         role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"
                                         style="width:0%;">

                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="card-header-title">Beranda</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- End Header table --}}

                    {{-- Filter Data --}}

                    <div class="card-body">
                        <div class="tab-pane fade show" id="view-sumber" role="tabpanel"
                             aria-labelledby="view-list-tab">
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 col-form-label input-label">Dari</label>
                                        <div class="col-sm-8">
                                            <input id="startdate" type="text" class="form-control date">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 col-form-label input-label">Sampai</label>
                                        <div class="col-sm-8">
                                            <input id="enddate" type="text" class="form-control date">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="bulan" class="col-sm-4 col-form-label input-label">Bulan</label>
                                        <div class="col-sm-8">
                                            <select name="bulan" id="bulan" class="form-control select2">
                                                <option value="">Pilih Bulan</option>
                                                <option value="">Januari</option>
                                                <option value="">Februari</option>
                                                <option value="">Maret</option>
                                                <option value="">April</option>
                                                <option value="">Mei</option>
                                                <option value="">Juni</option>
                                                <option value="">Juli</option>
                                                <option value="">Agustus</option>
                                                <option value="">September</option>
                                                <option value="">Oktober</option>
                                                <option value="">November</option>
                                                <option value="">Desember</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 col-form-label input-label">Provinsi</label>
                                        <div class="col-sm-8">
                                            <select name="provinsi" id="selectProvinsi" class="form-control select2">
                                                <option value="">Pilih Provinsi</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 col-form-label input-label">Kab/Kota</label>
                                        <div class="col-sm-8">
                                            <select name="kab_kota" id="kab-kota" class="form-control select2">
                                                <option value="">Pilih Kab/Kota</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 col-form-label input-label">Kecamatan</label>
                                        <div class="col-sm-8">
                                            <select name="kecamatan" id="kecamatan" class="form-control select2">
                                                <option value="">Pilih Kecamatan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="" class="col-sm-4 col-form-label input-label">Jenjang</label>
                                        <div class="col-sm-8">
                                            <select name="jenjang" id="jenjang" class="form-control select2">
                                                <option value="">Pilih Jenjang</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="float-right">
                                        <button type="button" class="btn btn-sm btn-outline-success mr-1"
                                                id="btn-filter"><i
                                                    class="tio-search"></i> Filter
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                id="btn-filter-reset"><i
                                                    class="tio-refresh"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- End Filter Data --}}

                        {{-- Table --}}
                        <div class="card-body">
                            <table class="table table-striped table-bordered display nowrap w-100" id="table">
                                <thead class="text-center">
                                <tr>
                                    <th class="align-middle" rowspan="2">No</th>
                                    <th class="align-middle" rowspan="2">Negara</th>
                                    <th class="align-middle" rowspan="2">Prov</th>
                                    <th class="align-middle" rowspan="2">Kab/kota</th>
                                    <th class="align-middle" rowspan="2">Kec</th>
                                    <th class="align-middle" rowspan="2">Kel</th>
                                    <th class="align-middle" rowspan="2">Jenjang</th>
                                    <th class="align-middle" rowspan="2">NPSN</th>
                                    <th class="align-middle" rowspan="2">Nama Sekolah</th>
                                    <th class="align-middle" colspan="3">Berita</th>
                                    <th class="align-middle" colspan="3">Galeri</th>
                                    <th class="align-middle" colspan="3">Video</th>
                                    <th class="align-middle" colspan="3">Total</th>
                                </tr>
                                <tr>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                    <th class="align-middle">Jumlah</th>
                                    <th class="align-middle">Komen</th>
                                    <th class="align-middle">View</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                        {{-- End Table --}}

                    </div>
                </div>
            </div>
        {{--End content --}}
    </main>

@endsection

@push('after-script')
    <script>

      $(document).on('ready', function (e) {

        // select2 bulan
        // $('.select2').select2({
        //   theme: 'bootstrap4'
        // });

        // select provinsi
        $('#selectProvinsi').select2({
          theme: 'bootstrap4',
          allowClear: true,
          placeholder: 'Pilih Provinsi',
          ajax: {
            url: '/api/wilayah/provinsi',
            data: function (params) {
              let query = {
                term: params.term,
                page: params.page || 1,
                page_limit: 10,
                kode_negara: 1
              }

              // Query parameters will be ?search=[term]&page=[page]
              return query;
            }
          }
        })

        //datetimepicker
        $('.date').datetimepicker({
          locale: 'id',
          timepicker: false,
          format: 'd/m/Y'
        });

        //datatable
        var table = $('#table').DataTable({
          serverSide: true,
          processing: true,
          scrollX: true,
          ajax: {
            url: "{{ route('backsite.beranda.datatable') }}"
          },
          columns: [
            {data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false},
            {data: 'negara', name: 'negara'},
            {data: 'provinsi', name: 'provinsi'},
            {data: 'kab_kota', name: 'kab_kota'},
            {data: 'kecamatan', name: 'kecamatan'},
            {data: 'desa_kel', name: 'desa_kel'},
            {data: 'jenjang', name: 'jenjang'},
            {data: 'npsn', name: 'npsn'},
            {data: 'm_user.nama', name: 'm_user.nama'},
            {data: 'berita_count', name: 'berita_count', searchable: false},
            {data: 'berita_komentar_count', searchable: false},
            {data: 'berita_view_count', searchable: false},
            {data: 'galeri_count', searchable: false},
            {data: 'galeri_komentar_count', searchable: false},
            {data: 'galeri_view_count', searchable: false},
            {data: 'video_count', searchable: false},
            {data: 'video_komentar_count', searchable: false},
            {data: 'video_view_count', searchable: false},
            {
              data: null, searchable: false, render: function (data, type, row) {
                return row.berita_count + row.galeri_count + row.video_count;
              }
            },
            {
              data: null, searchable: false, render: function (data, type, row) {
                return row.berita_komentar_count + row.galeri_komentar_count + row.video_komentar_count;
              }
            },
            {
              data: null, searchable: false, render: function (data, type, row) {
                return row.berita_view_count + row.galeri_view_count + row.video_view_count;
              }
            }
          ],
        });
      });
    </script>
@endpush

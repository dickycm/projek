@extends('layouts.default')

{{-- set title --}}
@section('title', 'Pengaturan')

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
                                <li class="breadcrumb-item">CMS</li>
                                <li class="breadcrumb-item active" aria-current="page">Pengaturan</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Pengaturan</h3>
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
                                        <div class="progress-bar progress-bar-primary progress-bar-striped active" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%;">

                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">Pengaturan</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Header table --}}

                        {{-- Table --}}
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped bordered " id="table" width="100%">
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
                                        <th class="align-middle" rowspan="2">Menu CMS Aktif</th>
                                        <th class="align-middle" colspan="2">Tema Website</th>
                                        <th class="align-middle" colspan="2">Slide Beranda</th>
                                        <th class="align-middle" colspan="2">User Pengelola</th>
                                        <th class="align-middle" colspan="2">Total</th>
                                    </tr>
                                    <tr>
                                        <th class="align-middle">Nama</th>
                                        <th class="align-middle">Warna</th>
                                        <th class="align-middle">Foto</th>
                                        <th class="align-middle">View</th>
                                        <th class="align-middle">Admin</th>
                                        <th class="align-middle">Operator</th>
                                        <th class="align-middle">Jumlah</th>
                                        <th class="align-middle">View</th>
                                    </tr>
                                </thead>  
                                </table>
                            </div>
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
    $(document).on('ready', function(e){
        var table =$('#table').DataTable({
            serverSide: true,
            processing: true,
            ajax: {
            url: "{{ route('backsite.pengaturan.datatable') }}"
            },
            columns: [
            {data: 'DT_RowIndex', name: 'id', orderable: false, searchable: false},
            {data: 'negara', searchable: false},
            {data: 'provinsi', name: 'provinsi'},
            {data: 'kab_kota', searchable: false},
            {data: 'kecamatan', searchable: false},
            {data: 'desa_kel', searchable: false},
            {data: 'jenjang', searchable: false},
            {data: 'npsn', searchable: false},
            {data: 'domain', searchable: false},
            {data: 'menu_count', searchable: false},
            {data: 'template.m_template.nama', searchable: false},
            {data: 'template.m_template.main_color', searchable: false, render(data){
                return `<span class="badge text-white" style="background-color: ${data};">${data}</span>`
            }},
            {data: 'slide_count', searchable: false},
            {data: 'slide_view_count', searchable: false},
            {data: 'user_admin_count', searchable: false},
            {data: 'user_operator_count', searchable: false},
            {data: null, render: function(data, type, row){
                return row.slide_count + row.user_admin_count + row.user_operator_count;
            }},
            {data: null, render: function(data, type, row){
                return row.slide_view_count;
            }}
            ],
        });
    });
</script>
@endpush

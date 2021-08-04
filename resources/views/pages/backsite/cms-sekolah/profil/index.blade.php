@extends('layouts.default')

{{-- set title --}}
@section('title', 'Profil')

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
                                <li class="breadcrumb-item active" aria-current="page">Profil</li>
                            </ol>
                        </nav>
                        <h3 class="page-title">Profil</h3>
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
                                        <h3 class="card-header-title">Profil</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Header table --}}

                        {{-- Table --}}
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped bordered " id="tb_galeri" width="100%">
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
                                    <th class="align-middle" colspan="2">Tentang</th>
                                    <th class="align-middle" colspan="2">Visi Misi</th>
                                    <th class="align-middle" colspan="2">Kepsek</th>
                                    <th class="align-middle" colspan="3">Prestasi Sekolah</th>
                                    <th class="align-middle" colspan="3">Peminatan</th>
                                    <th class="align-middle" colspan="3">Total</th>
                                </tr>
                                <tr>
                                    <td class="align-middle">Jumlah</td>
                                    <td class="align-middle">View</td>
                                    <td class="align-middle">Jumlah</td>
                                    <td class="align-middle">View</td>
                                    <td class="align-middle">Jumlah</td>
                                    <td class="align-middle">View</td>
                                    <td class="align-middle">Jumlah</td>
                                    <td class="align-middle">Komen</td>
                                    <td class="align-middle">View</td>
                                    <td class="align-middle">Jumlah</td>
                                    <td class="align-middle">Komen</td>
                                    <td class="align-middle">View</td>
                                    <td class="align-middle">Jumlah</td>
                                    <td class="align-middle">Komen</td>
                                    <td class="align-middle">View</td>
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
@endpush

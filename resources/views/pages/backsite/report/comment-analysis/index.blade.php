@extends('layouts.default')

{{-- set title --}}
@section('title', 'Comment Analysis')

@section('content')

    <main id="content" role="main" class="main">

        {{-- Content --}}
        <div class="content container">
            {{-- Page --}}
            <div class="page-header">
                
                {{-- breadcump --}}
                <div class="row align-items-end pt-lg-5 pt-xl-10">
                    <div class="col-sm mb-2 mb-sm-0">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-no-gutter">
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}">Dashboard</a></li>
                                <li class="breadcrumb-item">Report</li>
                                <li class="breadcrumb-item active" aria-current="page">Comment Analysis</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Home</h3>
                    </div>
                </div>

                <hr class="mb-5">

                {{-- @can('school_credential_table') --}}
                    {{-- Table --}}
                    <div class="card">
                        {{-- Header table --}}
                        <div class="card-header">
                            <div class="row justify-content-between align-items-center flex-grow-1">
                                <div class="col-12 col-md">
                                    {{-- title table --}}
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">List Comment Analysis</h3>
                                    </div>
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
                                        <th>Date</th>
                                        <th>Negara</th>
                                        <th>Provinsi</th>
                                        <th>Kab/Kota</th>
                                        <th>Kecamatan</th>
                                        <th>Jenjang</th>
                                        <th>Status</th>
                                        <th>Nama Sekolah</th>
                                        <th>NPSN</th>
                                        <th>Domain</th>
                                        <th>Nama Aktifitas</th>
                                        <th>Menu</th>
                                        <th>ID Konten</th>
                                        <th>Foto/Video</th>
                                        <th>Judul</th>
                                        <th>Isi Komentar</th>
                                        <th>Dibuat Oleh</th>
                                        <th>Modify</th>
                                    </tr>

                                    {{-- search --}}
                                    <tr>
                                        <th>
                                            <input type="text" id="column1_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column2_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column3_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column4_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column5_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column6_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column7_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column8_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column9_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column10_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column11_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column12_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column13_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column14_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column15_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column16_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column17_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                        <th>
                                            <input type="text" id="column18_search" class="form-control form-control-sm" placeholder="Search data">
                                        </th>
                                    </tr>
                                </thead>
                        
                                <tbody>
                                    @forelse($log_komentar as $key => $konten)
                                        <tr>
                                            <td>{{ isset($konten->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->dibuat_tgl)) : '' }}</td>
                                            <td>{{ $konten->m_domain->negara ?? '' }}</td>
                                            <td>{{ $konten->m_domain->provinsi ?? '' }}</td>
                                            <td>{{ $konten->m_domain->kab_kota ?? '' }}</td>
                                            <td>{{ $konten->m_domain->kecamatan ?? '' }}</td>
                                            <td>{{ $konten->m_domain->jenjang ?? '' }}</td>
                                            <td>{{ $konten->m_domain->jenis_institusi ?? '' }}</td>
                                            <td>{{ $konten->m_user->nama }}</td>
                                            <td>{{ $konten->m_user->npsn ?? '' }}</td>
                                            <td>{{ $konten->m_domain->domain ?? '' }}</td>
                                            <td>{{ 'KOMENTAR' }}</td>
                                            <td>{{ $konten->menu->nama_menu ?? '' }}</td>
                                            <td>{{ $konten->id ?? '' }}</td>
                                            
                                            @if($konten->tabel_konten == 'agenda')
                                                {{-- agenda --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->agenda->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->agenda->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->agenda->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'berita')
                                                {{-- berita --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->berita->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->berita->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->berita->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'ekstrakulikuler')
                                                {{-- ekstrakulikuler --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->ekstrakulikuler->nama ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->ekstrakulikuler->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->ekstrakulikuler->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'galeri_album')
                                                {{-- galeri album --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->galeri_album->judul ?? '' }}</td>\
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->galeri_album->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->galeri_album->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'galeri_detail')
                                                {{-- galeri detail --}}
                                                <td>{{ $konten->galeri_detail->gambar ?? '' }}</td>
                                                <td>{{ $konten->galeri_detail->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->galeri_detail->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->galeri_detail->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'jurusan')
                                                {{-- jurusan --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->jurusan->nama ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->jurusan->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->jurusan->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'kepsek')
                                                {{-- kepsek --}}
                                                <td>{{ $konten->kepsek->foto ?? '' }}</td>
                                                <td>{{ $konten->kepsek->nama ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->kepsek->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->kepsek->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'kustom_konten')
                                                {{-- kustom konten --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->kustom_konten->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->kustom_konten->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->kustom_konten->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'opini')
                                                {{-- opini --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->opini->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->opini->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->opini->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'osis_kegiatan')
                                                {{-- osis kegiatan --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->osis_kegiatan->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->osis_kegiatan->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->osis_kegiatan->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'osis_pengurus')
                                                {{-- osis pengurus --}}
                                                <td>{{ $konten->osis_pengurus->foto ?? '' }}</td>
                                                <td>{{ $konten->osis_pengurus->nama ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->osis_pengurus->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->osis_pengurus->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'osis_tentang')
                                                {{-- osis tentang --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->osis_tentang->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->osis_tentang->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'pengumuman')
                                                {{-- osis pengumuman --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->pengumuman->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->pengumuman->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->pengumuman->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'prestasi')
                                                {{-- prestasi --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->prestasi->nama_kejuaraan ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->prestasi->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->prestasi->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'sarpras')
                                                {{-- sarpras --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->sarpras->nama ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->sarpras->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->sarpras->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'sarpras_prasarana')
                                                {{-- sarpras prasarana --}}
                                                <td>{{ $konten->sarpras_prasarana->gambar ?? '' }}</td>
                                                <td>{{ $konten->sarpras_prasarana->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->sarpras_prasarana->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->sarpras_prasarana->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'sarpras_sarana')
                                                {{-- sarpras sarana --}}
                                                <td>{{ $konten->sarpras_sarana->gambar ?? '' }}</td>
                                                <td>{{ $konten->sarpras_sarana->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->sarpras_sarana->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->sarpras_sarana->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'slide_album')
                                                {{-- slide album --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->slide_album->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->slide_album->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->slide_album->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'slide_detail')
                                                {{-- slide detail --}}
                                                <td>{{ $konten->slide_detail->gambar ?? '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->slide_detail->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->slide_detail->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_fasilitas_umum')
                                                {{-- tefa fasilitas umum --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->tefa_fasilitas_umum->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_fasilitas_umum->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_fasilitas_umum->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_fasilitas_detail')
                                                {{-- tefa fasilitas detail --}}
                                                <td>{{ $konten->tefa_fasilitas_detail->gambar ?? '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_fasilitas_detail->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_fasilitas_detail->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_guru')
                                                {{-- tefa guru --}}
                                                <td>{{ $konten->tefa_guru->foto ?? '' }}</td>
                                                <td>{{ $konten->tefa_guru->nama ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_guru->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_guru->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_jadwal')
                                                {{-- tefa jadwal --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_jadwal->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_jadwal->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_jobsheet')
                                                {{-- tefa job sheet --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_job_sheet->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_job_sheet->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_kompetensi_keahlian')
                                                {{-- tefa kompetensi keahlian --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->tefa_kompetensi_keahlian->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_kompetensi_keahlian->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_kompetensi_keahlian->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_mitra')
                                                {{-- tefa mitra --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->tefa_mitra->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_mitra->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_mitra->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_produk_album')
                                                {{-- tefa produk album --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->tefa_produk_album->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_produk_album->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_produk_album->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_produk_detail')
                                                {{-- tefa produk detail --}}
                                                <td>{{ $konten->tefa_produk_detail->foto ?? '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_produk_detail->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_produk_detail->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tefa_sertifikasi')
                                                {{-- tefa sertifikasi --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tefa_sertifikasi->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tefa_sertifikasi->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'tentang_sekolah')
                                                {{-- tentang sekolah --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->tentang_sekolah->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->tentang_sekolah->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'unduhan')
                                                {{-- unduhan --}}
                                                <td>{{ $konten->unduhan->file ?? '' }}</td>
                                                <td>{{ $konten->unduhan->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->unduhan->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->unduhan->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'video')
                                                {{-- video --}}
                                                <td>{{ $konten->video->video ?? '' }}</td>
                                                <td>{{ $konten->video->judul ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->video->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->video->dibuat_tgl)) : '' }}</td>
                                            @elseif($konten->tabel_konten == 'visi_misi')
                                                {{-- visi misi --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ $konten->visi_misi->visi ?? '' }}</td>
                                                <td class="text-wrap width-200">{{ $konten->deskripsi ?? '' }}</td>
                                                <td>{{ $konten->m_user->nama ?? '' }}</td>
                                                <td>{{ isset($konten->visi_misi->dibuat_tgl) ? date("d/m/Y H:i:s",strtotime($konten->visi_misi->dibuat_tgl)) : '' }}</td>
                                            @else
                                                {{-- non type content --}}
                                                <td>{{ '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td>{{ '' }}</td>
                                                <td>{{ '' }}</td>
                                            @endif
                                        </tr>
                                    @empty
                                        {{-- not found --}}
                                    @endforelse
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
                        <div class="table-responsive">
                            <!-- Pagination -->
                            <nav aria-label="...">
                                <div class="text-center">
                                    @if ($log_komentar->hasPages())
                                        <hr>
                                        <h4 class="card-title">Pagination Page</h4>
                                        <p class="mt-1"><code class="text-dark">Page {{ $log_komentar->currentPage() }}</code> & <code>Total All Data {{ $log_komentar->total() }}</code></p>
                                    @endif
                                </div>
                                @if ($log_komentar->hasPages())
                                    <ul class="pagination justify-content-center">
                                        @if ($log_komentar->onFirstPage())
                                            <li class="page-item disabled">
                                                <a class="page-link" href="{{ '' }}" tabindex="-1">Prev</a>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $log_komentar->previousPageUrl() }}">Prev</a>
                                            </li>
                                        @endif

                                        @if($log_komentar->currentPage() > 2)
                                            <li class="page-item"><a class="page-link" href="{{ $log_komentar->url(1) }}">1</a></li>
                                        @endif

                                        @if($log_komentar->currentPage() > 3)
                                            <li class="page-item disabled"><a class="page-link" href="{{ '' }}">...</a></li>
                                        @endif

                                        @foreach(range(1, $log_komentar->lastPage()) as $i)
                                            @if($i >= $log_komentar->currentPage() - 1 && $i <= $log_komentar->currentPage() + 1)
                                                @if ($i == $log_komentar->currentPage())
                                                    <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                                @else
                                                    <li class="page-item"><a class="page-link" href="{{ $log_komentar->url($i) }}">{{ $i }}</a></li>
                                                @endif
                                            @endif
                                        @endforeach

                                        @if($log_komentar->currentPage() < $log_komentar->lastPage() - 3)
                                            <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                                        @endif

                                        @if($log_komentar->currentPage() < $log_komentar->lastPage() - 2)
                                            <li class="page-item"><a class="page-link" href="{{ $log_komentar->url($log_komentar->lastPage()) }}">{{ $log_komentar->lastPage() }}</a></li>
                                        @endif

                                        {{-- Next Page Link --}}
                                        @if ($log_komentar->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $log_komentar->nextPageUrl() }}">Next</a>
                                            </li>
                                        @else
                                            <li class="page-item disabled">
                                                <a class="page-link" href="{{ '' }}" tabindex="-1">Next</a>
                                            </li>
                                        @endif
                                    </ul>
                                @endif
                            </nav>
                            <!-- End Pagination -->
                        </div>
                    </div>
                {{-- @endcan --}}

            </div>
            {{-- End Page --}}
        </div>
        
    </main>

@endsection

@push('after-script')
    <script>
        $(document).on('ready', function () {
            // initialization of select2
            $('.js-select2-custom').each(function () {
                var select2 = $.HSCore.components.HSSelect2.init($(this));
            });

            // initialization of datatables
            var datatable = $.HSCore.components.HSDatatables.init($('#tableHome'));
  
            $('#column1_search').on( 'keyup', function () {
                datatable
                .columns( 0 )
                .search( this.value )
                .draw();
            });
  
            $('#column2_search').on( 'keyup', function () {
                datatable
                .columns( 1 )
                .search( this.value )
                .draw();
            });

            $('#column3_search').on( 'keyup', function () {
                datatable
                .columns( 2 )
                .search( this.value )
                .draw();
            });

            $('#column4_search').on( 'keyup', function () {
                datatable
                .columns( 3 )
                .search( this.value )
                .draw();
            });

            $('#column5_search').on( 'keyup', function () {
                datatable
                .columns( 4 )
                .search( this.value )
                .draw();
            });

            $('#column6_search').on( 'keyup', function () {
                datatable
                .columns( 5 )
                .search( this.value )
                .draw();
            });
  
            $('#column7_search').on( 'keyup', function () {
                datatable
                .columns( 6 )
                .search( this.value )
                .draw();
            });

            $('#column8_search').on( 'keyup', function () {
                datatable
                .columns( 7 )
                .search( this.value )
                .draw();
            });

            $('#column9_search').on( 'keyup', function () {
                datatable
                .columns( 8 )
                .search( this.value )
                .draw();
            });

            $('#column10_search').on( 'keyup', function () {
                datatable
                .columns( 9 )
                .search( this.value )
                .draw();
            });

            $('#column11_search').on( 'keyup', function () {
                datatable
                .columns( 10 )
                .search( this.value )
                .draw();
            });
  
            $('#column12_search').on( 'keyup', function () {
                datatable
                .columns( 11 )
                .search( this.value )
                .draw();
            });

            $('#column13_search').on( 'keyup', function () {
                datatable
                .columns( 12 )
                .search( this.value )
                .draw();
            });

            $('#column14_search').on( 'keyup', function () {
                datatable
                .columns( 13 )
                .search( this.value )
                .draw();
            });

            $('#column15_search').on( 'keyup', function () {
                datatable
                .columns( 14 )
                .search( this.value )
                .draw();
            });

            $('#column16_search').on( 'keyup', function () {
                datatable
                .columns( 15 )
                .search( this.value )
                .draw();
            });

            $('#column17_search').on( 'keyup', function () {
                datatable
                .columns( 16 )
                .search( this.value )
                .draw();
            });

            $('#column18_search').on( 'keyup', function () {
                datatable
                .columns( 17 )
                .search( this.value )
                .draw();
            });
        });

        jQuery(document).ready(function($){
            $('#mymodal').on('show.bs.modal', function(e){
                var button = $(e.relatedTarget);
                var modal = $(this);

                modal.find('.modal-body').load(button.data("remote"));
                modal.find('.modal-title').html(button.data("title"));
            });
        });
    </script>

    <div class="modal fade" id="mymodal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn btn-xs btn-icon btn-ghost-secondary" data-dismiss="modal" aria-label="Close">
                        <i class="tio-clear tio-lg"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <i class="fa fa-spinner fa spin"></i>
                </div>
            </div>
        </div>
    </div>
@endpush
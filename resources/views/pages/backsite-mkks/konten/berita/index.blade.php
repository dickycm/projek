@extends('layouts.default')

{{-- set title --}}
@section('title', 'Profile')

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
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">Referensi</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Struktur Kurikulum</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Home</h3>
                    </div>
                </div>

                <hr>

                <div class="content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Berita</h3>
                                </div>
                                {{-- <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            Filter:
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <select class="form-control select2" id="sel-jenjang">
                                                <option></option>
                                            </select>
                                        </div>
                                        <div class="col-md-3" id="canvas-jurusan" style="display:none;">
                                            <select class="form-control select2" id="sel-jurusan" style="width:100% !important;">
                                                <option></option>
                                            </select>
                                        </div>
                                        <div class="col-md-3" id="canvas-program-keahlian" style="display:none;">
                                            <select class="form-control select2" id="sel-program-keahlian" style="width:100% !important;">
                                                <option></option>
                                            </select>
                                        </div>
                                        <div class="col-md-3" id="canvas-kompetensi-keahlian" style="display:none;">
                                            <select class="form-control select2" id="sel-kompetensi-keahlian" style="width:100% !important;">
                                                <option></option>
                                            </select>
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="card-body table-responsive">
                                    <div id="canvas-table">
                                        <table class="table table-bordered table-stripped table-hover" id="berita-table">
                                            <thead>
                                                <tr>
                                                    {{-- <th>No</th> --}}
                                                    <th>Judul</th>
                                                    <th>Konten</th>
                                                    <th>Status</th>
                                                    <th>Type Blast</th>
                                                    <th>Tayang</th>
                                                    <th>Komentar</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('after-script')
    <script>
    </script>
@endpush
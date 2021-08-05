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
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.dashboard.index') }}" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Profile & Account</li>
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
                                    <h3>Struktur Kurikulum</h3>
                                </div>
                                <div class="card-body table-responsive">
                                    <table class="table table-bordered table-stripped table-hover" id="users-table">
                                        <thead>
                                            <tr>
                                                {{-- <th>No</th> --}}
                                                <th>Program Peminatan</th>
                                                <th>Kode</th>
                                                <th>Masa Studi</th>
                                                {{-- <th>Aksi</th> --}}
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
    </main>

@endsection

@push('after-script')
    {{-- JS Implementing Plugins --}}
    <script>
        $(document).ready(function() {
            $('#users-table').DataTable({
                processing: true,
                serverSide: false,
                ajax: '{{ route("backsite-mkks.referensi.struktur-kurikulum.datatable") }}',
                columns: [
                    // { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, bSearchable: false },
                    { data: 'nama_spektrum', name: 'nama_spektrum' },
                    { data: 'kode_spektrum', name: 'kode_spektrum' },
                    { data: 'lama_belajar', name: 'lama_belajar' },
                ]
            });
        })
    </script>
@endpush
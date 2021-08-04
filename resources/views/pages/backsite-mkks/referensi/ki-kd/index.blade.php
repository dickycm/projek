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
                                    <h3>Kompetensi Dasar</h3>
                                </div>
                                <div class="card-body table-responsive">
                                    <table class="table table-bordered table-stripped table-hover" id="users-table">
                                        <thead>
                                            <tr>
                                                <th>J</th>
                                                <th>KMP</th>
                                                <th>JKMP</th>
                                                <th>MP</th>
                                                <th>KLS</th>
                                                <th>KI</th>
                                                <th>KD</th>
                                                <th>Rincian Kompetisi Dasar</th>
                                                <th>Indeks KD</th>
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
                serverSide: true,
                ajax: '{{ url("backsite-mkks/referensi/dtable-ki-kd") }}',
                columns: [
                    { data: 'id', name: 'id', orderable: false, bSearchable: false },
                    { data: 'kmp', name: 'kmp' },
                    { data: 'jkmp', name: 'jkmp' },
                    { data: 'mp', name: 'mp' },
                    { data: 'jenjang', name: 'jenjang' },
                    { data: 'kode_ki', name: 'kode_ki' },
                    { data: 'kode_kd', name: 'kode_kd' },
                    { data: 'kd', name: 'kd' },
                    { data: 'indeks_kd', name: 'indeks_kd' },
                ]
            });
        })
    </script>
@endpush
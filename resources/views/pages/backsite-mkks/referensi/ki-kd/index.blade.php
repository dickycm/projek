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
                        <div class="col-lg-12 mb-5">
                            <!-- Card -->
                            <div class="card h-100">
                                <!-- Card Header -->
                                <header class="card-header card-header-with-tabs">
                                    <h2 class="h4 card-header-title">Jenjang</h2>
                                    <ul id="panelTabs1" class="nav nav-tabs card-header-tabs" role="tablist">
                                        @forelse ($jenjang->data as $key => $item)
                                            <li class="nav-item p-2">
                                                <a id="jenjang-empty" class="nav-link {{ $key == 0 ? 'active show' : '' }}" data-id={{ $item->id }} href="#panelTab-{{ $item->id }}" role="tab" aria-selected="false" data-toggle="pill">{{ $item->text }}</a>
                                            </li>
                                        @empty
                                            <li class="nav-item p-2">
                                                <a id="jenjang-empty" class="nav-link active show" href="#panelTab-empty" role="tab" aria-selected="false" data-toggle="pill">Tidak ada jenjang</a>
                                            </li>
                                        @endforelse
                                    </ul>
              
                                    <!-- Card Tabs -->
                                    <!-- End Card Tabs -->
                                </header>
                                <!-- End Card Header -->
              
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="tab-content">
                                        @forelse ($jenjang->data as $key => $item)
                                            <div id="panelTab-{{ $item->id }}" class="tab-pane fade {{ $key == 0 ? 'active show' : '' }} data-table" role="tabpanel" aria-labelledby="jenjang-{{ $item->id }}">
                                                <div class="table-responsive p-2">
                                                    <table class="table table-bordered table-stripped table-hover" id="users-table-{{ $item->id }}">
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
                                        @empty
                                            <div id="panelTab-empty" class="tab-pane fade active show" role="tabpanel" aria-labelledby="jenjang-empty">
                                                <p>Jenjang Kosong</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                                <!-- End Card Body -->
                            </div>
                            <!-- End Card -->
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
            $('a[data-toggle="pill"]').on('click', function (e) {
                var id = $(this).data('id');
                var el = $('#users-table-1').DataTable().destroy();
                $('#users-table-'+id).DataTable({
                    processing: true,
					"scrollX": true,
					"bAutoWidth": false,
					"ajax": {
						url: '{{ url("backsite-mkks/referensi/dtable-ki-kd") }}',
						data: { m_struktur_ki_terapan_id: id }
					},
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
            });
        
            // Apply a search to the second table for the demo
            $('#users-table-1').DataTable({
                processing: true,
                "scrollX": true,
                "bAutoWidth": false,
                "ajax": {
                    url: '{{ url("backsite-mkks/referensi/dtable-ki-kd") }}',
                    data: { m_struktur_ki_terapan_id: 1 }
                },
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
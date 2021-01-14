@extends('layouts.default')

{{-- set title --}}
@section('title', 'Rank SMK / MAK')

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
                                <li class="breadcrumb-item active" aria-current="page">Rank SMK / MAK</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Home</h3>
                    </div>
                </div>

                <hr class="mb-5">

                @can('smk_mak_table')
                    {{-- Table --}}
                    <div class="card">
                        {{-- Header table --}}
                        <div class="card-header">
                            <div class="row justify-content-between align-items-center flex-grow-1">
                                <div class="col-12 col-md">
                                    {{-- title table --}}
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">List Rank SMK / MAK</h3>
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
                                        "order": [[ 9, "desc" ]],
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
                                        <th>Kecamatan</th>
                                        <th>Kab/Kota</th>
                                        <th>NPSN</th>
                                        <th>Jenjang</th>
                                        <th>Institusi</th>
                                        <th>Domain</th>
                                        <th>Point</th>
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
                                    </tr>
                                </thead>
                        
                                <tbody>
                                    @forelse($log_points as $key => $log_point)
                                        <tr>
                                            <td>{{ date("d/m/Y H:i:s",strtotime($log_point->last_check_date)) ?? '' }}</td>
                                            <td>{{ $log_point->m_user->m_domain->negara ?? '' }}</td>
                                            <td>{{ $log_point->m_user->m_domain->provinsi ?? '' }}</td>
                                            <td>{{ $log_point->m_user->m_domain->kecamatan ?? '' }}</td>
                                            <td>{{ $log_point->m_user->m_domain->kab_kota ?? '' }}</td>
                                            <td>{{ $log_point->m_user->m_domain->npsn ?? '' }}</td>
                                            <td>{{ $log_point->m_user->m_domain->jenjang ?? '' }}</td>
                                            <td>{{ $log_point->m_user->m_domain->jenis_institusi ?? '' }}</td>
                                            <td>{{ $log_point->m_user->m_domain->domain ?? '' }}</td>
                                            <td>{{ $log_point->point ?? '' }}</td>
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
                                    @if ($log_points->hasPages())
                                        <hr>
                                        <h4 class="card-title">Pagination Page</h4>
                                        <p class="mt-1"><code class="text-dark">Page {{ $log_points->currentPage() }}</code> & <code>Total All Data {{ $log_points->total() }}</code></p>
                                    @endif
                                </div>
                                @if ($log_points->hasPages())
                                    <ul class="pagination justify-content-center">
                                        @if ($log_points->onFirstPage())
                                            <li class="page-item disabled">
                                                <a class="page-link" href="{{ '' }}" tabindex="-1">Prev</a>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $log_points->previousPageUrl() }}">Prev</a>
                                            </li>
                                        @endif

                                        @if($log_points->currentPage() > 2)
                                            <li class="page-item"><a class="page-link" href="{{ $log_points->url(1) }}">1</a></li>
                                        @endif

                                        @if($log_points->currentPage() > 3)
                                            <li class="page-item disabled"><a class="page-link" href="{{ '' }}">...</a></li>
                                        @endif

                                        @foreach(range(1, $log_points->lastPage()) as $i)
                                            @if($i >= $log_points->currentPage() - 1 && $i <= $log_points->currentPage() + 1)
                                                @if ($i == $log_points->currentPage())
                                                    <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                                @else
                                                    <li class="page-item"><a class="page-link" href="{{ $log_points->url($i) }}">{{ $i }}</a></li>
                                                @endif
                                            @endif
                                        @endforeach

                                        @if($log_points->currentPage() < $log_points->lastPage() - 3)
                                            <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                                        @endif

                                        @if($log_points->currentPage() < $log_points->lastPage() - 2)
                                            <li class="page-item"><a class="page-link" href="{{ $log_points->url($log_points->lastPage()) }}">{{ $log_points->lastPage() }}</a></li>
                                        @endif

                                        {{-- Next Page Link --}}
                                        @if ($log_points->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $log_points->nextPageUrl() }}">Next</a>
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
                @endcan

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
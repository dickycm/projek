@extends('layouts.default')

{{-- set title --}}
@section('title', 'Activity Points')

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
                                <li class="breadcrumb-item">Setting</li>
                                <li class="breadcrumb-item active" aria-current="page">Activity Points</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Home</h3>
                    </div>
                </div>

                <hr class="mb-5">

                @can('activity_point_table')
                    {{-- Table --}}
                    <div class="card">
                        {{-- Header table --}}
                        <div class="card-header">
                            <div class="row justify-content-between align-items-center flex-grow-1">
                                <div class="col-12 col-md">
                                    {{-- title table --}}
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">List Activity Point</h3>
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
                                        <th>Type</th>
                                        <th>Unit</th>
                                        <th>Point</th>
                                        <th>Information</th>
                                        <th>Action</th>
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
                                    </tr>
                                </thead>
                        
                                <tbody>
                                    @forelse($activity_points as $key => $activity_point)
                                        <tr>
                                            <td>{{ date("d/m/Y H:i:s",strtotime($activity_point->created_at)) ?? '' }}</td>
                                            <td>{{ $activity_point->type ?? '' }}</td>
                                            <td>{{ $activity_point->unit ?? '' }}</td>
                                            <td>{{ $activity_point->point ?? '' }}</td>
                                            <td>{{ $activity_point->information ?? '' }}</td>
                                            <td class="text-center">
                                                <!-- Dropdown -->
                                                <div class="dropdown">
                                                    <a class="btn btn-primary dropdown-toggle" href="#" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                        @can('activity_point_show')
                                                            <a href="#mymodal" 
                                                                data-remote="{{ route('backsite.activity_points.show', $activity_point->id) }}" 
                                                                data-toggle="modal" 
                                                                data-target="#mymodal" 
                                                                data-title="Detail Activity Point" 
                                                                class="dropdown-item">
                                                                View
                                                            </a>
                                                        @endcan

                                                        @can('activity_point_edit')
                                                            <a class="dropdown-item" href="{{ route('backsite.activity_points.edit', $activity_point->id) }}">
                                                                Edit
                                                            </a>
                                                        @endcan
                                                    </div>
                                                </div>
                                                <!-- End Dropdown -->
                                            </td>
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
                                    @if ($activity_points->hasPages())
                                        <hr>
                                        <h4 class="card-title">Pagination Page</h4>
                                        <p class="mt-1"><code class="text-dark">Page {{ $activity_points->currentPage() }}</code> & <code>Total All Data {{ $activity_points->total() }}</code></p>
                                    @endif
                                </div>
                                @if ($activity_points->hasPages())
                                    <ul class="pagination justify-content-center">
                                        @if ($activity_points->onFirstPage())
                                            <li class="page-item disabled">
                                                <a class="page-link" href="{{ '' }}" tabindex="-1">Prev</a>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $activity_point->previousPageUrl() }}">Prev</a>
                                            </li>
                                        @endif

                                        @if($activity_point->currentPage() > 2)
                                            <li class="page-item"><a class="page-link" href="{{ $activity_point->url(1) }}">1</a></li>
                                        @endif

                                        @if($activity_point->currentPage() > 3)
                                            <li class="page-item disabled"><a class="page-link" href="{{ '' }}">...</a></li>
                                        @endif

                                        @foreach(range(1, $activity_point->lastPage()) as $i)
                                            @if($i >= $activity_point->currentPage() - 1 && $i <= $activity_point->currentPage() + 1)
                                                @if ($i == $activity_point->currentPage())
                                                    <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                                @else
                                                    <li class="page-item"><a class="page-link" href="{{ $activity_point->url($i) }}">{{ $i }}</a></li>
                                                @endif
                                            @endif
                                        @endforeach

                                        @if($activity_point->currentPage() < $activity_point->lastPage() - 3)
                                            <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                                        @endif

                                        @if($activity_point->currentPage() < $activity_point->lastPage() - 2)
                                            <li class="page-item"><a class="page-link" href="{{ $activity_point->url($activity_point->lastPage()) }}">{{ $activity_point->lastPage() }}</a></li>
                                        @endif

                                        {{-- Next Page Link --}}
                                        @if ($activity_point->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $activity_point->nextPageUrl() }}">Next</a>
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
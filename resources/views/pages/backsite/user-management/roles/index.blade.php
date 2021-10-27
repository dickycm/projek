@extends('layouts.default')

{{-- set title --}}
@section('title', 'Roles')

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
                                <li class="breadcrumb-item">Management</li>
                                <li class="breadcrumb-item active" aria-current="page">Roles</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Home</h3>
                    </div>
                </div>

                @can('role_create')
                    <hr>    
                    {{-- add card --}}
                    <div id="basicsAccordion" class="card">
                        {{-- header --}}
                        <div class="card-header bg-success" id="basicsAddData">
                            <h4 class="card-header-title text-white">Add data</h4>
                            <a class="card-btn collapsed" href="javascript:;" role="button" data-toggle="collapse" data-target="#basicsAdd" aria-expanded="false" aria-controls="basicsAdd">
                                <span class="card-btn-toggle">
                                    <span class="card-btn-toggle-default">
                                        <i class="tio-add text-white" data-toggle="tooltip" data-placement="top" title="expand"></i>
                                    </span>
                                    <span class="card-btn-toggle-active">
                                        <i class="tio-remove text-white" data-toggle="tooltip" data-placement="top" title="collapse"></i>
                                    </span>
                                </span>
                            </a>
                        </div>

                        {{-- body --}}
                        <div id="basicsAdd" class="collapse" aria-labelledby="basicsAddData" data-parent="#basicsAccordion">
                            <form class="container mt-5" action="{{ route('backsite.roles.store') }}" method="POST" enctype="multipart/form-data">
                                
                                @csrf

                                <div class="form-section">
                                    <p>Mohon lengkapi inputan yang memiliki keterangan <code style="color:red;">required</code> sebelum melakukan penyimpanan data.</p>
                                </div>

                                <hr class="mb-5">

                                <div class="row form-group">
                                    <label class="col-sm-3 col-form-label input-label" for="title">Name | <code style="color:red;">required</code></label>
                
                                    <div class="col-sm-9">
                                        <div class="input-group input-group-sm-down-break">
                                            <input type="text" id="title" name="title" class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" placeholder="example input for name role" value="{{ old('title') }}" required>

                                            @if($errors->has('title'))
                                                <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('title') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- footer --}}
                                <div class="card-footer text-right">
                                    <button type="submit" style="width:120px;" class="btn btn-success" onclick="return confirm('Are your sure, you want to save this data ?')">
                                        <i class="tio-checkmark-square-outlined"></i> Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endcan

                <hr class="mb-5">

                @can('role_table')
                    {{-- Table --}}
                    <div class="card">
                        {{-- Header table --}}
                        <div class="card-header">
                            <div class="row justify-content-between align-items-center flex-grow-1">
                                <div class="col-12 col-md">
                                    {{-- title table --}}
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">List Role</h3>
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
                                        <th>Name</th>
                                        <th>Permission</th>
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
                                    </tr>
                                </thead>
                        
                                <tbody>
                                    @forelse($roles as $key => $role)
                                        <tr>
                                            <td>{{ date("d/m/Y H:i:s",strtotime($role->created_at)) ?? '' }}</td>
                                            <td>{{ $role->title ?? '' }}</td>
                                            <td>{{ count($role->permissions).' Permissions' ?? '' }}</td>
                                            <td class="text-center">
                                                <!-- Dropdown -->
                                                <div class="dropdown">
                                                    <a class="btn btn-primary dropdown-toggle" href="#" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                        @can('role_show')
                                                            <a href="#mymodal" 
                                                                data-remote="{{ route('backsite.roles.show', $role->id) }}" 
                                                                data-toggle="modal" 
                                                                data-target="#mymodal" 
                                                                data-title="Detail Role" 
                                                                class="dropdown-item">
                                                                View
                                                            </a>
                                                        @endcan

                                                        @can('role_edit')
                                                            <a class="dropdown-item" href="{{ route('backsite.roles.edit', $role->id) }}">
                                                                Edit
                                                            </a>
                                                        @endcan

                                                        @can('role_delete')
                                                            <form action="{{ route('backsite.roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure, want to delete this data ?');">
                                                                <input type="hidden" name="_method" value="DELETE">
                                                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                                <input type="submit" class="dropdown-item" value="Delete">
                                                            </form>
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
                                    @if ($roles->hasPages())
                                        <hr>
                                        <h4 class="card-title">Pagination Page</h4>
                                        <p class="mt-1"><code class="text-dark">Page {{ $roles->currentPage() }}</code> & <code>Total All Data {{ $roles->total() }}</code></p>
                                    @endif
                                </div>
                                @if ($roles->hasPages())
                                    <ul class="pagination justify-content-center">
                                        @if ($roles->onFirstPage())
                                            <li class="page-item disabled">
                                                <a class="page-link" href="{{ '' }}" tabindex="-1">Prev</a>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $roles->previousPageUrl() }}">Prev</a>
                                            </li>
                                        @endif

                                        @if($roles->currentPage() > 2)
                                            <li class="page-item"><a class="page-link" href="{{ $roles->url(1) }}">1</a></li>
                                        @endif

                                        @if($roles->currentPage() > 3)
                                            <li class="page-item disabled"><a class="page-link" href="{{ '' }}">...</a></li>
                                        @endif

                                        @foreach(range(1, $roles->lastPage()) as $i)
                                            @if($i >= $roles->currentPage() - 1 && $i <= $roles->currentPage() + 1)
                                                @if ($i == $roles->currentPage())
                                                    <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                                @else
                                                    <li class="page-item"><a class="page-link" href="{{ $roles->url($i) }}">{{ $i }}</a></li>
                                                @endif
                                            @endif
                                        @endforeach

                                        @if($roles->currentPage() < $roles->lastPage() - 3)
                                            <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                                        @endif

                                        @if($roles->currentPage() < $roles->lastPage() - 2)
                                            <li class="page-item"><a class="page-link" href="{{ $roles->url($roles->lastPage()) }}">{{ $roles->lastPage() }}</a></li>
                                        @endif

                                        {{-- Next Page Link --}}
                                        @if ($roles->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $roles->nextPageUrl() }}">Next</a>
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
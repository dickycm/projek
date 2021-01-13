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
                                <li class="breadcrumb-item active" aria-current="page">Users</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Home</h3>
                    </div>
                </div>

                @can('user_create')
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
                            <form class="container mt-5" action="{{ route('backsite.users.store') }}" method="POST" enctype="multipart/form-data">
                                
                                @csrf

                                <div class="form-section">
                                    <p>Mohon lengkapi inputan yang memiliki keterangan <code style="color:red;">required</code> sebelum melakukan penyimpanan data.</p>
                                </div>

                                <hr class="mb-5">

                                <div class="row form-group">
                                    <label class="col-sm-3 col-form-label input-label" for="title">Name | <code style="color:red;">required</code></label>
                
                                    <div class="col-sm-9">
                                        <div class="input-group input-group-sm-down-break">
                                            <input type="text" id="name" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" placeholder="example input for name users" value="{{ old('name') }}" required>

                                            @if($errors->has('name'))
                                                <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('name') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <label class="col-sm-3 col-form-label input-label" for="email">Email | <code style="color:red;">required</code></label>
                
                                    <div class="col-sm-9">
                                        <div class="input-group input-group-sm-down-break">
                                            <input type="text" id="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="example input for email users" value="{{ old('email') }}" data-inputmask="'alias': 'email'" required>

                                            @if($errors->has('email'))
                                                <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('email') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <label class="col-sm-3 col-form-label input-label" for="mobile_phone">Mobile Phone | <code style="color:green;">optional</code></label>
                
                                    <div class="col-sm-9">
                                        <div class="input-group input-group-sm-down-break">
                                            <input type="text" id="mobile_phone" name="mobile_phone" class="form-control {{ $errors->has('mobile_phone') ? 'is-invalid' : '' }}" placeholder="example input for mobile phone users" value="{{ old('mobile_phone') }}" data-inputmask="'mask': '+99 999 9999 9999'">

                                            @if($errors->has('mobile_phone'))
                                                <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('mobile_phone') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <label class="col-sm-3 col-form-label input-label" for="roles">Roles | <code style="color:red;">required</code></label>
                
                                    <div class="col-sm-9">
                                        <div class="input-group input-group-sm-down-break">
                                            <label for="roles">
                                                <span class="btn btn-warning btn-sm select-all">{{ 'Select All' }}</span>
                                                <span class="btn btn-warning btn-sm deselect-all">{{ 'Deselect All' }}</span>
                                            </label>

                                            <select name="roles[]" 
                                            id="roles" 
                                            class="js-select2-custom select2" multiple
                                            data-hs-select2-options='{
                                            "minimumResultsForSearch": "Infinity"
                                            }' required>
                                                @foreach($roles as $id => $role)
                                                    <option value="{{ $id }}" {{ (in_array($id, old('roles', [])) || isset($role) && $roles->contains($id)) ? 'selected' : '' }}>{{ $role }}</option>
                                                @endforeach
                                            </select>
                
                                            @if($errors->has('roles'))
                                                <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('roles') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <label class="col-sm-3 col-form-label input-label" for="information">Information | <code style="color:green;">optional</code></label>
                
                                    <div class="col-sm-9">
                                        <div class="input-group input-group-sm-down-break">
                                            <textarea style="resize: none;" id="information" name="information" class="form-control {{ $errors->has('information') ? 'is-invalid' : '' }}" rows="8" placeholder="example input for detail information users">{{old('information')}}</textarea>

                                            @if($errors->has('information'))
                                                <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('information') }}</p>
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

                @can('user_table')
                    {{-- Table --}}
                    <div class="card">
                        {{-- Header table --}}
                        <div class="card-header">
                            <div class="row justify-content-between align-items-center flex-grow-1">
                                <div class="col-12 col-md">
                                    {{-- title table --}}
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h3 class="card-header-title">List User</h3>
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
                                        <th>Email</th>
                                        <th>Role</th>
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
                                    </tr>
                                </thead>
                        
                                <tbody>
                                    @forelse($users as $key => $user)
                                        <tr>
                                            <td>{{ date("d/m/Y H:i:s",strtotime($user->created_at)) ?? '' }}</td>
                                            <td>{{ $user->name ?? '' }}</td>
                                            <td>{{ $user->email ?? '' }}</td>
                                            <td>
                                                @foreach($user->roles as $key => $item)
                                                    <span class="badge badge-warning mr-1 mb-1">{{ $item->title }}</span>
                                                @endforeach
                                            </td>
                                            <td class="text-center">
                                                <!-- Dropdown -->
                                                <div class="dropdown">
                                                    <a class="btn btn-primary dropdown-toggle" href="#" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</a>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                                        @can('user_show')
                                                            <a href="#mymodal" 
                                                                data-remote="{{ route('backsite.users.show', $user->id) }}" 
                                                                data-toggle="modal" 
                                                                data-target="#mymodal" 
                                                                data-title="Detail user" 
                                                                class="dropdown-item">
                                                                View
                                                            </a>
                                                        @endcan

                                                        @can('user_edit')
                                                            <a class="dropdown-item" href="{{ route('backsite.users.edit', $user->id) }}">
                                                                Edit
                                                            </a>
                                                        @endcan

                                                        @can('user_delete')
                                                            <form action="{{ route('backsite.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure, want to delete this data ?');">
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
                                    @if ($users->hasPages())
                                        <hr>
                                        <h4 class="card-title">Pagination Page</h4>
                                        <p class="mt-1"><code class="text-dark">Page {{ $users->currentPage() }}</code> & <code>Total All Data {{ $users->total() }}</code></p>
                                    @endif
                                </div>
                                @if ($users->hasPages())
                                    <ul class="pagination justify-content-center">
                                        @if ($users->onFirstPage())
                                            <li class="page-item disabled">
                                                <a class="page-link" href="{{ '' }}" tabindex="-1">Prev</a>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $user->previousPageUrl() }}">Prev</a>
                                            </li>
                                        @endif

                                        @if($user->currentPage() > 2)
                                            <li class="page-item"><a class="page-link" href="{{ $user->url(1) }}">1</a></li>
                                        @endif

                                        @if($user->currentPage() > 3)
                                            <li class="page-item disabled"><a class="page-link" href="{{ '' }}">...</a></li>
                                        @endif

                                        @foreach(range(1, $user->lastPage()) as $i)
                                            @if($i >= $user->currentPage() - 1 && $i <= $user->currentPage() + 1)
                                                @if ($i == $user->currentPage())
                                                    <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                                @else
                                                    <li class="page-item"><a class="page-link" href="{{ $user->url($i) }}">{{ $i }}</a></li>
                                                @endif
                                            @endif
                                        @endforeach

                                        @if($user->currentPage() < $user->lastPage() - 3)
                                            <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                                        @endif

                                        @if($user->currentPage() < $user->lastPage() - 2)
                                            <li class="page-item"><a class="page-link" href="{{ $user->url($user->lastPage()) }}">{{ $user->lastPage() }}</a></li>
                                        @endif

                                        {{-- Next Page Link --}}
                                        @if ($user->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $user->nextPageUrl() }}">Next</a>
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
        });

        jQuery(document).ready(function($){
            $('#mymodal').on('show.bs.modal', function(e){
                var button = $(e.relatedTarget);
                var modal = $(this);

                modal.find('.modal-body').load(button.data("remote"));
                modal.find('.modal-title').html(button.data("title"));
            });
        });

        $('.select-all').click(function () {
            let $select2 = $(this).parent().siblings('.select2')
            $select2.find('option').prop('selected', 'selected')
            $select2.trigger('change')
        })

        $('.deselect-all').click(function () {
            let $select2 = $(this).parent().siblings('.select2')
            $select2.find('option').prop('selected', '')
            $select2.trigger('change')
        })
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
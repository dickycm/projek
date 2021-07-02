@extends('layouts.default')

{{-- set title --}}
@section('title', 'Generate Manuals')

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
                                <li class="breadcrumb-item active" aria-current="page">Generate Manuals</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Home</h3>
                    </div>
                </div>

                {{-- @can('role_create') --}}
                {{-- reset --}}
                    <hr>    
                    {{-- add card --}}
                    <div id="basicsAccordionReset" class="card">
                        {{-- header --}}
                        <div class="card-header bg-danger" id="basicsReset">
                            <h4 class="card-header-title text-white">Reset Points</h4>
                            <a class="card-btn collapsed" href="javascript:;" role="button" data-toggle="collapse" data-target="#basicsProsesReset" aria-expanded="false" aria-controls="basicsProsesReset">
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
                        <div id="basicsProsesReset" class="collapse" aria-labelledby="basicsReset" data-parent="#basicsAccordionReset">
                            <form class="container mt-5">
                                {{-- footer --}}
                                <div class="card-footer text-center">
                                    <a href="{{ route('backsite.generate.reset.content') }}" style="width:180px;" class="btn btn btn-danger mr-1" onclick="return confirm('Are you sure reset content point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Reset Content Point
                                    </a>
                                
                                    <a href="{{ route('backsite.generate.reset.comment') }}" style="width:180px;" class="btn btn btn-primary mr-1" onclick="return confirm('Are you sure reset comment point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Reset Comment Point
                                    </a>
                                
                                    <a href="{{ route('backsite.generate.reset.view') }}" style="width:180px;" class="btn btn btn-info mr-1" onclick="return confirm('Are you sure reset view point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Reset View Point
                                    </a>
                                
                                    <a href="{{ route('backsite.generate.reset.like') }}" style="width:180px;" class="btn btn btn-success mr-1" onclick="return confirm('Are you sure reset like point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Reset Like Point
                                    </a>
                                
                                    <a href="{{ route('backsite.generate.reset.dislike') }}" style="width:180px;" class="btn btn btn-dark mr-1" onclick="return confirm('Are you sure reset dislike point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Reset Dislike Point
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                {{-- @endcan --}}

                {{-- daily calculate --}}
                    <hr>
                    {{-- add card --}}
                    <div id="basicsAccordionDailyCalculate" class="card">
                        {{-- header --}}
                        <div class="card-header bg-primary" id="basicsDaily">
                            <h4 class="card-header-title text-white">Daily Calculate Point</h4>
                            <a class="card-btn collapsed" href="javascript:;" role="button" data-toggle="collapse" data-target="#basicsDailyCalculatePoint" aria-expanded="false" aria-controls="basicsDailyCalculatePoint">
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
                        <div id="basicsDailyCalculatePoint" class="collapse" aria-labelledby="basicsDaily" data-parent="#basicsAccordionDailyCalculate">
                            <form class="container mt-5">
                                {{-- footer --}}
                                <div class="card-footer text-center">
                                    <a href="{{ route('backsite.generate.daily.calculate') }}" style="width:250px;" class="btn btn btn-outline-dark mr-1" onclick="return confirm('Are you sure start daily calculate point content ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Start daily calculate content point
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                {{-- manual generate point --}}
                    <hr>    
                    {{-- add card --}}
                    <div id="basicsAccordionManual" class="card">
                        {{-- header --}}
                        <div class="card-header bg-dark" id="basicsManual">
                            <h4 class="card-header-title text-white">Generate Points</h4>
                            <a class="card-btn collapsed" href="javascript:;" role="button" data-toggle="collapse" data-target="#basicsProsesManual" aria-expanded="false" aria-controls="basicsProsesManual">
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
                        <div id="basicsProsesManual" class="collapse" aria-labelledby="basicsManual" data-parent="#basicsAccordionManual">
                            <form class="container mt-5">
                                {{-- footer --}}
                                <div class="card-footer text-center">
                                    <a href="{{ route('backsite.generate.manual.content') }}" style="width:200px;" class="btn btn-outline-danger mr-1" onclick="return confirm('Are you sure generate content point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Generate Content Point
                                    </a>
                                
                                    <a href="{{ route('backsite.generate.manual.comment') }}" style="width:200px;" class="btn btn-outline-primary mr-1" onclick="return confirm('Are you sure generate comment point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Generate Comment Point
                                    </a>
                                
                                    <a href="{{ route('backsite.generate.manual.view') }}" style="width:200px;" class="btn btn-outline-info mr-1" onclick="return confirm('Are you sure generate view point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Generate View Point
                                    </a>
                                
                                    <a href="{{ route('backsite.generate.manual.like') }}" style="width:200px;" class="btn btn-outline-success mr-1" onclick="return confirm('Are you sure generate like point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Generate Like Point
                                    </a>
                                
                                    <a href="{{ route('backsite.generate.manual.dislike') }}" style="width:200px;" class="btn btn-outline-secondary mr-1" onclick="return confirm('Are you sure generate dislike point ? , any changes you make will not be undo.')">
                                        <i class="ft-x"></i> Generate Dislike Point
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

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
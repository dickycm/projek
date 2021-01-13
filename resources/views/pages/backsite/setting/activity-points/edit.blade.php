@extends('layouts.default')

{{-- set title --}}
@section('title', 'Edit - Activity Points')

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
                                <li class="breadcrumb-item">Setting</li>
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.activity_points.index') }}" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">Activity Points</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Edit Activity Point</h3>
                    </div>
                </div>

                <hr>

                {{-- form --}}
                <div class="card">
                    {{-- Header table --}}
                    <div class="card-header">
                        <div class="row justify-content-between align-items-center flex-grow-1">
                            <div class="col-12 col-md">
                                {{-- title table --}}
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="card-header-title">Form</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- End Header table --}}

                    <form class="container mt-5" action="{{ route('backsite.activity_points.update', [$activity_point->id]) }}" method="POST" enctype="multipart/form-data">
                            
                        @method('PUT')
                        @csrf

                        <div class="form-section">
                            <p>Mohon lengkapi inputan yang memiliki keterangan <code style="color:red;">required</code> sebelum melakukan penyimpanan data.</p>
                        </div>

                        <hr class="mb-5">

                        <div class="row form-group">
                            <label class="col-sm-3 col-form-label input-label" for="type">Type | <code style="color:red;">required</code></label>
        
                            <div class="col-sm-9">
                                <div class="input-group input-group-sm-down-break">
                                    <input type="text" id="type" name="type" class="form-control {{ $errors->has('type') ? 'is-invalid' : '' }}" placeholder="example input for type" value="{{ old('type', isset($activity_point) ? $activity_point->type : '') }}" required>

                                    @if($errors->has('type'))
                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('type') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label class="col-sm-3 col-form-label input-label" for="unit">Unit | <code style="color:red;">required</code></label>
        
                            <div class="col-sm-9">
                                <div class="input-group input-group-sm-down-break">
                                    <input type="number" id="unit" name="unit" class="form-control {{ $errors->has('unit') ? 'is-invalid' : '' }}" placeholder="example input for unit" value="{{ old('unit', isset($activity_point) ? $activity_point->unit : '') }}" required>

                                    @if($errors->has('unit'))
                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('unit') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label class="col-sm-3 col-form-label input-label" for="point">Point | <code style="color:red;">required</code></label>
        
                            <div class="col-sm-9">
                                <div class="input-group input-group-sm-down-break">
                                    <input type="number" id="point" name="point" class="form-control {{ $errors->has('point') ? 'is-invalid' : '' }}" placeholder="example input for points" value="{{ old('point', isset($activity_point) ? $activity_point->point : '') }}" required>

                                    @if($errors->has('point'))
                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('point') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label class="col-sm-3 col-form-label input-label" for="information">Information | <code style="color:red;">required</code></label>
        
                            <div class="col-sm-9">
                                <div class="input-group input-group-sm-down-break">
                                    <input type="text" id="information" name="information" class="form-control {{ $errors->has('information') ? 'is-invalid' : '' }}" placeholder="example input for information" value="{{ old('information', isset($activity_point) ? $activity_point->information : '') }}" required>

                                    @if($errors->has('information'))
                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('information') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- footer --}}
                        <div class="card-footer text-right">
                            <a href="{{ route('backsite.activity_points.index') }}" style="width:120px;" class="btn btn btn-outline-dark mr-1" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">
                                <i class="ft-x"></i> Cancel
                            </a>
                            <button type="submit" style="width:120px;" class="btn btn-success" onclick="return confirm('Are your sure, you want to save this data ?')">
                                <i class="tio-checkmark-square-outlined"></i> Submit
                            </button>
                        </div>
                    </form>
                </div>

            </div>
            {{-- End Page --}}
        </div>
    </main>

@endsection
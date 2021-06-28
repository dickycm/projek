@extends('layouts.default')

{{-- set title --}}
@section('title', 'Edit - Roles')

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
                                <li class="breadcrumb-item">Management</li>
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.roles.index') }}" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">Role</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Edit Role</h3>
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

                    <form class="container mt-5" action="{{ route('backsite.roles.update', [$role->id]) }}" method="POST" enctype="multipart/form-data">
                            
                        @method('PUT')
                        @csrf

                        <div class="form-section">
                            <p>Mohon lengkapi inputan yang memiliki keterangan <code style="color:red;">required</code> sebelum melakukan penyimpanan data.</p>
                        </div>

                        <hr class="mb-5">

                        <div class="row form-group">
                            <label class="col-sm-3 col-form-label input-label" for="title">Name | <code style="color:red;">required</code></label>
        
                            <div class="col-sm-9">
                                <div class="input-group input-group-sm-down-break">
                                    <input type="text" id="title" name="title" class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" placeholder="example input for name role" value="{{ old('title', isset($role) ? $role->title : '') }}" required>

                                    @if($errors->has('title'))
                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('title') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label class="col-sm-3 col-form-label input-label" for="permissions">Permissions | <code style="color:red;">required</code></label>
        
                            <div class="col-sm-9">
                                <div class="input-group input-group-sm-down-break">
                                    <label for="permissions">
                                        <span class="btn btn-warning btn-sm select-all">{{ 'Select All' }}</span>
                                        <span class="btn btn-warning btn-sm deselect-all">{{ 'Deselect All' }}</span>
                                    </label>

                                    <select name="permissions[]" 
                                    id="permissions" 
                                    class="js-select2-custom select2" multiple
                                    data-hs-select2-options='{
                                    "minimumResultsForSearch": "Infinity"
                                    }'>
                                        @foreach($permissions as $key => $permission)
                                            <option value="{{ $permission->id }}" {{ (in_array($permission->id, old('permissions', [])) || isset($role) && $role->permissions->contains($permission->id)) ? 'selected' : '' }}>{{ $permission->title }}</option>
                                        @endforeach
                                    </select>

                                    @if($errors->has('permissions'))
                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('permissions') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- footer --}}
                        <div class="card-footer text-right">
                            <a href="{{ route('backsite.roles.index') }}" style="width:120px;" class="btn btn btn-outline-dark mr-1" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">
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


@push('after-script')

    <script>
        jQuery(document).ready(function($){
            // initialization of select2
            $('.js-select2-custom').each(function () {
                var select2 = $.HSCore.components.HSSelect2.init($(this));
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
        });
    </script>

@endpush
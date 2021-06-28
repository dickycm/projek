@extends('layouts.default')

{{-- set title --}}
@section('title', 'Edit - Users')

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
                                <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('backsite.users.index') }}" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">User</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit</li>
                            </ol>
                        </nav>

                        <h3 class="page-title">Edit User</h3>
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

                    <form class="container mt-5" action="{{ route('backsite.users.update', [$user->id]) }}" method="POST" enctype="multipart/form-data">
                            
                        @method('PUT')
                        @csrf

                        <div class="form-section">
                            <p>Mohon lengkapi inputan yang memiliki keterangan <code style="color:red;">required</code> sebelum melakukan penyimpanan data.</p>
                        </div>

                        <hr class="mb-5">

                        <div class="row form-group">
                            <label class="col-sm-3 col-form-label input-label" for="name">Name | <code style="color:red;">required</code></label>
        
                            <div class="col-sm-9">
                                <div class="input-group input-group-sm-down-break">
                                    <input type="text" id="name" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" placeholder="example input for name user" value="{{ old('name', isset($user) ? $user->name : '') }}" required>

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
                                    <input type="text" id="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="example input for email users" value="{{ old('email', isset($user) ? $user->email : '') }}" data-inputmask="'alias': 'email'" required>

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
                                    <input type="text" id="mobile_phone" name="mobile_phone" class="form-control {{ $errors->has('mobile_phone') ? 'is-invalid' : '' }}" placeholder="example input for mobile phone users" value="{{ old('mobile_phone', isset($user) ? $user->detail_users->mobile_phone : '') }}" data-inputmask="'mask': '+99 999 9999 9999'">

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
                                        @foreach($roles as $id => $roles)
                                            <option value="{{ $id }}" {{ (in_array($id, old('roles', [])) || isset($user) && $user->roles->contains($id)) ? 'selected' : '' }}>{{ $roles }}</option>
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
                                    <textarea style="resize: none;" id="information" name="information" class="form-control {{ $errors->has('information') ? 'is-invalid' : '' }}" rows="8" placeholder="example input for detail information users">{{ old('information', isset($user) ? $user->detail_users->information : '') }}</textarea>

                                    @if($errors->has('information'))
                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('information') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- footer --}}
                        <div class="card-footer text-right">
                            <a href="{{ route('backsite.users.index') }}" style="width:120px;" class="btn btn btn-outline-dark mr-1" onclick="return confirm('Are you sure close this page ? , any changes you make will not be saved.')">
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
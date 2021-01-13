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
                        <div class="col-lg-3">
                            <!-- Navbar -->
                            <div class="navbar-vertical navbar-expand-lg mb-3 mb-lg-5">
                                <!-- Navbar Toggle -->
                                <button type="button" class="navbar-toggler btn btn-block btn-white mb-3" aria-label="Toggle navigation" aria-expanded="false" aria-controls="navbarVerticalNavMenu" data-toggle="collapse" data-target="#navbarVerticalNavMenu">
                                    <span class="d-flex justify-content-between align-items-center">
                                        <span class="h5 mb-0">Form</span>

                                        <span class="navbar-toggle-default">
                                            <i class="tio-menu-hamburger"></i>
                                        </span>

                                        <span class="navbar-toggle-toggled">
                                            <i class="tio-clear"></i>
                                        </span>
                                    </span>
                                </button>
                                <!-- End Navbar Toggle -->

                                <div id="navbarVerticalNavMenu" class="collapse navbar-collapse">
                                    <!-- Navbar Nav -->
                                    <ul id="navbarSettings" class="js-sticky-block js-scrollspy navbar-nav navbar-nav-lg nav-tabs card card-navbar-nav"
                                        data-hs-sticky-block-options='{
                                            "parentSelector": "#navbarVerticalNavMenu",
                                            "breakpoint": "lg",
                                            "startPoint": "#navbarVerticalNavMenu",
                                            "endPoint": "#stickyBlockEndPoint",
                                            "stickyOffsetTop": 20
                                        }'>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#content">
                                                <i class="tio-user-outlined nav-icon"></i>
                                                Basic information
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#passwordSection">
                                                <i class="tio-lock-outlined nav-icon"></i>
                                                Security
                                            </a>
                                        </li>
                                    </ul>
                                    <!-- End Navbar Nav -->
                                </div>
                            </div>
                            <!-- End Navbar -->
                        </div>

                        <div class="col-lg-9">
                            {{-- card --}}
                            <div class="card mb-3 mb-lg-5">
                                {{-- Profile Cover --}}
                                <div class="profile-cover">
                                    <div class="profile-cover-img-wrapper">
                                        <img class="profile-cover-img" src="{{ asset('/back-design/assets/img/1920x400/img1.jpg') }}" alt="Image Description">
                                    </div>
                                </div>

                                {{-- Avatar --}}
                                <label class="avatar avatar-xxl avatar-circle avatar-border-lg profile-cover-avatar" for="avatar">
                                    <img class="avatar-img" src="
                                        @if (auth()->user()->detail_users()->first()->photo != "" || auth()->user()->detail_users()->first()->photo != null)
                                            @if(File::exists('storage/'.substr(auth()->user()->detail_users()->first()->photo, strpos(auth()->user()->detail_users()->first()->photo, 'assets/'))))
                                                {{ auth()->user()->detail_users()->first()->photo }}
                                            @else
                                                {{ asset('/back-design/assets/img/client/user-profile.svg') }}
                                            @endif
                                        @else
                                            {{ asset('/back-design/assets/img/client/user-profile.svg') }}
                                        @endif " alt="Image Description">
                                </label>

                                {{-- body avatar --}}
                                <div class="card-body text-center">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <h2>{{ Auth::user()->name }}</h2>
                                            <ul class="list-inline list-inline-m-1">
                                                <li class="list-inline-item">
                                                    <i class="tio-email mr-1"></i>
                                                    <span>{{ Auth::user()->email }}</span>
                                                </li>
                                                <li class="list-inline-item">
                                                    <i class="tio-date-range mr-1"></i>
                                                    <span>Join on {{ date("l, d M Y",strtotime(Auth::user()->created_at)) ?? '' }}</span>
                                                </li>
                                            </ul>
                                            <a class="btn btn-sm btn-outline-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Sign out</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- avatar --}}
                            <div class="card mb-3 mb-lg-5">
                                <div class="card-header">
                                    <h2 class="card-title h4">Profile Picture</h2>
                                </div>

                                <div class="card-body">
                                    <form action="{{ route('backsite.profiles.uploadPhotoProfile', [$user->id]) }}" method="POST" enctype="multipart/form-data">

                                        @method('PUT')
                                        @csrf

                                        <div class="row form-group">
                                            <label class="col-sm-3 col-form-label input-label">Avatar | <code style="color:red;">required</code></label>
                      
                                            <div class="col-sm-9">
                                                <div class="d-flex align-items-center">
                                                    <!-- Avatar -->
                                                    <label class="avatar avatar-xl avatar-circle avatar-uploader mr-5" for="avatarUploader">

                                                        <img id="photo_show" name="photo_show" class="avatar-img" src="
                                                            @if (auth()->user()->detail_users()->first()->photo != "" || auth()->user()->detail_users()->first()->photo != null) 

                                                                @if(File::exists('storage/'.substr(auth()->user()->detail_users()->first()->photo, strpos(auth()->user()->detail_users()->first()->photo, 'assets/'))))
                                                                    
                                                                    {{ auth()->user()->detail_users()->first()->photo }}
                                                                
                                                                @elseif(File::exists(str_replace(substr(auth()->user()->detail_users()->first()->photo, 0, strpos(auth()->user()->detail_users()->first()->photo, 'assets/')), 'storage/app/public/', auth()->user()->detail_users()->first()->photo)))
            
                                                                    {{ url(str_replace(substr(auth()->user()->detail_users()->first()->photo, 0, strpos(auth()->user()->detail_users()->first()->photo, 'assets/')), 'storage/app/public/', auth()->user()->detail_users()->first()->photo)) }}
    
                                                                @else
                                                                    {{ asset('/back-design/assets/img/client/user-profile.svg') }}
                                                                @endif
    
                                                            @else 
                                                                {{ asset('/back-design/assets/img/client/user-profile.svg') }} 
                                                            @endif " alt="Image Description">
                            
                                                        <input type="file" name="photo" class="js-file-attach avatar-uploader-input" id="avatarUploader"
                                                                data-hs-file-attach-options='{
                                                                    "textTarget": "#photo_show",
                                                                    "mode": "image",
                                                                    "targetAttr": "src",
                                                                    "resetTarget": ".js-file-attach-reset-img",
                                                                    "resetImg": "/back-design/assets/img/client/user-profile.svg"
                                                                }' required>
                            
                                                        <span class="avatar-uploader-trigger">
                                                            <i class="tio-edit avatar-uploader-icon shadow-soft"></i>
                                                        </span>
                                                    </label>

                                                    @if($errors->has('photo'))
                                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('photo') }}</p>
                                                    @endif
                                                    <!-- End Avatar -->
                        
                                                    <a href="{{ route('backsite.profiles.resetPhotoProfile', [$user->id]) }}" class="btn btn-sm btn-danger text-white" onclick="return confirm('Are you sure, want to reset this profile picture ?')">Reset</a>

                                                    <button type="submit" class="btn btn-sm bg-success text-white ml-2" onclick="return confirm('Are you sure, want to change profile picture ?')">Upload Photo</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            {{-- basic information --}}
                            <div class="card mb-3 mb-lg-5">
                                <div class="card-header">
                                    <h2 class="card-title h4">Basic Information</h2>
                                </div>

                                <div class="card-body">
                                    <form action="{{ route("backsite.profiles.updateAccount", [$user->id]) }}" method="POST">

                                        @method('PUT')
                                        @csrf

                                        <div class="row form-group">
                                            <label for="name" class="col-sm-3 col-form-label input-label">Full Name | <code style="color:red;">required</code></label>
                                            <div class="col-sm-9">
                                                <div class="input-group input-group-sm-down-break">
                                                    <input type="text" id="name" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" placeholder="example input for name user" value="{{ Auth::user()->name }}" required>

                                                    @if($errors->has('name'))
                                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('name') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <label for="email" class="col-sm-3 col-form-label input-label">Email | <code style="color:red;">required</code></label>
                                            <div class="col-sm-9">
                                                <div class="input-group input-group-sm-down-break">
                                                    <input type="text" id="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" placeholder="example input for email user" value="{{ Auth::user()->email }}" data-inputmask="'alias': 'email'" required>

                                                    @if($errors->has('email'))
                                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('email') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <label for="mobile_phone" class="col-sm-3 col-form-label input-label">Mobile Phone | <code style="color:green;">optional</code></label>
                                            <div class="col-sm-9">
                                                <div class="input-group input-group-sm-down-break">
                                                    <input type="text" id="mobile_phone" name="mobile_phone" class="form-control {{ $errors->has('mobile_phone') ? 'is-invalid' : '' }}" placeholder="example input for mobile phone user" value="{{ old('mobile_phone', isset($user) ? $user->detail_users->mobile_phone : '') }}" data-inputmask="'mask': '+99 999 9999 9999'">

                                                    @if($errors->has('mobile_phone'))
                                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('mobile_phone') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <label for="information" class="col-sm-3 col-form-label input-label">Information | <code style="color:green;">optional</code></label>
                                            <div class="col-sm-9">
                                                <div class="input-group input-group-sm-down-break">
                                                    <textarea style="resize: none;" id="information" name="information" class="form-control {{ $errors->has('information') ? 'is-invalid' : '' }}" rows="8" placeholder="example input for detail information users">{{ old('information', isset($user) ? $user->detail_users->information : '') }}</textarea>

                                                    @if($errors->has('information'))
                                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('information') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure, want to save this data ?')">Save changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- security --}}
                            <div id="passwordSection" class="card mb-3 mb-lg-5">
                                <div class="card-header">
                                    <h4 class="card-title">Change your password</h4>
                                </div>

                                <!-- Body -->
                                <div class="card-body">
                                    <!-- Form -->
                                    <form validate action="{{ route('backsite.profiles.updateSecurity', [$user->id]) }}" method="POST">

                                        @method('PUT')
                                        @csrf

                                        <div class="row form-group">
                                            <label for="current_password" class="col-sm-3 col-form-label input-label">Current Password | <code style="color:red;">required</code></label>
                                            <div class="col-sm-9">
                                                <div class="input-group input-group-sm-down-break">
                                                    <input type="password" id="current_password" name="current_password" class="form-control {{ $errors->has('current_password') ? 'is-invalid' : '' }}" placeholder="example input for current password" required>

                                                    @if($errors->has('current_password'))
                                                        <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('current_password') }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <label for="password" class="col-sm-3 col-form-label input-label">New password | <code style="color:red;">required</code></label>
                                            <div class="col-sm-9">
                                                <input type="password" id="password" name="password" class="js-pwstrength form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Enter new password" aria-label="Enter new password"
                                                data-hs-pwstrength-options='{
                                                    "ui": {
                                                    "container": "#changePasswordForm",
                                                    "viewports": {
                                                        "progress": "#passwordStrengthProgress",
                                                        "verdict": "#passwordStrengthVerdict"
                                                    }
                                                    }
                                                }' value="{{ '' }}" required>

                                                <p id="passwordStrengthVerdict" class="form-text mb-2"></p>
                                                <div id="passwordStrengthProgress"></div>

                                                @if($errors->has('password'))
                                                    <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('password') }}</p>
                                                @endif

                                                <ul class="font-size-sm mt-5">
                                                    <li>Minimum 8 characters long - the more, the better</li>
                                                    <li>At least one lowercase character</li>
                                                    <li>At least one uppercase character</li>
                                                    <li>At least one number, symbol, or whitespace character</li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <label for="password-confirm" class="col-sm-3 col-form-label input-label">Confirm password | <code style="color:red;">required</code></label>
                                            <div class="col-sm-9">
                                                <input type="password" id="password-confirm" name="password_confirmation" class="form-control {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}" placeholder="Enter new password" required>

                                                @if($errors->has('password_confirmation'))
                                                    <p class="invalid-feedback" style="font-style: bold; color: red;">{{ $errors->first('password_confirmation') }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure, want to save this data ?')">Save Changes</button>
                                        </div>
                                    </form>
                                    <!-- End Form -->
                                </div>
                                <!-- End Body -->
                            </div>

                            <div id="stickyBlockEndPoint"></div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

@endsection

@push('after-script')
    {{-- JS Implementing Plugins --}}
    <script src="{{ ('/back-design/assets/vendor/hs-navbar-vertical-aside/hs-navbar-vertical-aside.min.js') }}"></script>
    <script src="{{ ('/back-design/assets/vendor/hs-file-attach/dist/hs-file-attach.min.js') }}"></script>
    <script src="{{ ('/back-design/assets/vendor/jquery-mask-plugin/dist/jquery.mask.min.js') }}"></script>
    <script src="{{ ('/back-design/assets/vendor/hs-sticky-block/dist/hs-sticky-block.min.js') }}"></script>
    <script src="{{ ('/back-design/assets/vendor/pwstrength-bootstrap/dist/pwstrength-bootstrap.min.js') }}"></script>

    <script>
        $(document).on('ready', function () {
            $('.js-navbar-vertical-aside-toggle-invoker').click(function () {
                $('.js-navbar-vertical-aside-toggle-invoker i').tooltip('hide');
            });

            // initialization of navbar vertical navigation
            var sidebar = $('.js-navbar-vertical-aside').hsSideNav();

            // initialization of sticky blocks
            $('.js-sticky-block').each(function () {
                var stickyBlock = new HSStickyBlock($(this), {
                    targetSelector: $('#header').hasClass('navbar-fixed') ? '#header' : null
                }).init();
            });

            // initialization of unfold
            $('.js-hs-unfold-invoker').each(function () {
                var unfold = new HSUnfold($(this)).init();
            });

            // initialization of file attach
            $('.js-file-attach').each(function () {
                var customFile = new HSFileAttach($(this)).init();
            });

            // initialization of masked input
            $('.js-masked-input').each(function () {
                var mask = $.HSCore.components.HSMask.init($(this));
            });

            // initialization of password strength module
            $('.js-pwstrength').each(function () {
                var pwstrength = $.HSCore.components.HSPWStrength.init($(this));
            });
        });

        var uploadField = document.getElementById("avatarUploader");

        uploadField.onchange = function() {
            if(this.files[0].size > 1000000){
                alert("Your file is too big, the maximum file size is only 1 MB");
                this.value = "";
            };
        };
    </script>
@endpush
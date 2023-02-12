<!-- ========== HEADER ========== -->




<header id="header" class="navbar navbar-expand-lg navbar-fixed navbar-bordered flex-lg-column px-0">
    <div class="navbar-dark w-100">
        <div class="container">
            <div class="navbar-nav-wrap">
                <div class="navbar-brand-wrapper">
                    <!-- Logo -->
                    <a class="navbar-brand" href="{{ route('backsite.dashboard.index') }}" aria-label="Front">
                        <img style="width:150px;"  src="{{ asset('/back-design/assets/img/client/logo.png') }}" alt="Logo">
                    </a>
                    <!-- End Logo -->
                </div>

                <!-- Secondary Content -->
                <div class="navbar-nav-wrap-content-right">
                    <!-- Navbar -->
                    <ul class="navbar-nav align-items-center flex-row">
                        <li class="nav-item">
                            <!-- Account -->
                            <div class="hs-unfold">
                                <a class="js-hs-unfold-invoker navbar-dropdown-account-wrapper" href="{{ route('backsite.profiles.index') }}"
                                    data-hs-unfold-options='{
                                    "target": "#accountNavbarDropdown",
                                    "type": "css-animation",
                                    "event": "hover"
                                    }'>
                                    <div class="avatar avatar-sm avatar-circle">

                                        <img class="avatar-img" src="
                                            @if (auth()->user()->detail_users()->first()->photo != "" || auth()->user()->detail_users()->first()->photo != null)
                                                @if(File::exists('storage/'.substr(auth()->user()->detail_users()->first()->photo, strpos(auth()->user()->detail_users()->first()->photo, 'assets/'))))
                                                    {{ auth()->user()->detail_users()->first()->photo }}
                                                @else
                                                    {{ asset('/back-design/assets/img/client/user-profile.svg') }}
                                                @endif
                                            @else
                                                {{ asset('/back-design/assets/img/client/user-profile.svg') }}
                                            @endif " alt="Avatar">
                                        <span class="avatar-status avatar-sm-status avatar-status-success"></span>
                                    </div>
                                </a>

                                <div id="accountNavbarDropdown" class="hs-unfold-content dropdown-unfold dropdown-menu dropdown-menu-right navbar-dropdown-menu navbar-dropdown-account" style="width: 16rem;">
                                    <div class="dropdown-item">
                                        <div class="media align-items-center">
                                            <div class="avatar avatar-sm avatar-circle mr-2">
                                                <img class="avatar-img" src="
                                                    @if (auth()->user()->detail_users()->first()->photo != "" || auth()->user()->detail_users()->first()->photo != null)
                                                        @if(File::exists('storage/'.substr(auth()->user()->detail_users()->first()->photo, strpos(auth()->user()->detail_users()->first()->photo, 'assets/'))))
                                                            {{ auth()->user()->detail_users()->first()->photo }}
                                                        @else
                                                            {{ asset('/back-design/assets/img/client/user-profile.svg') }}
                                                        @endif
                                                    @else
                                                        {{ asset('/back-design/assets/img/client/user-profile.svg') }}
                                                    @endif " alt="Avatar">
                                            </div>
                                            <div class="media-body">
                                                <span class="card-title h5">{{ Auth::user()->name }}</span>
                                                <span class="card-text">{{ Auth::user()->email }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="dropdown-divider"></div>

                                    <a class="dropdown-item {{ request()->is('backsite/profiles') || request()->is('backsite/profiles/*') || request()->is('backsite/*/profiles') || request()->is('backsite/*/profiles/*') ? 'active' : '' }}" href="{{ route('backsite.profiles.index') }}">
                                        <span class="text-truncate pr-2" title="Profile &amp; account">Profile &amp; Account</span>
                                    </a>

                                    <div class="dropdown-divider"></div>

                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <span class="text-truncate pr-2" title="Sign out">Sign out</span>
                                    </a>
        
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                            <!-- End Account -->
                        </li>

                        <li class="nav-item">
                            <!-- Toggle -->
                            <button type="button" class="navbar-toggler btn btn-ghost-light rounded-circle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="navbarNavMenu" data-toggle="collapse" data-target="#navbarNavMenu">
                                <i class="tio-menu-hamburger"></i>
                            </button>
                            <!-- End Toggle -->
                        </li>
                    </ul>
                    <!-- End Navbar -->
                </div>
                <!-- End Secondary Content -->
            </div>
        </div>
    </div>

    @include('includes.backsite.menu')

</header>
<!-- ========== END HEADER ========== -->
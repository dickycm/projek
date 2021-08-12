<div class="container">
    <nav class="js-mega-menu flex-grow-1">
        <!-- Navbar -->
        <div class="navbar-nav-wrap-navbar collapse navbar-collapse" id="navbarNavMenu">
            <div class="navbar-body">
                @if (\Auth::user()->type == 1)
                    @include('includes.backsite.menu-sm')
                @else
                    @include('includes.backsite.menu-mkks')
                @endif
            </div>
        </div>
        <!-- End Navbar -->
    </nav>
</div>

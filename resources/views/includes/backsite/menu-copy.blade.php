<!-- BEGIN: Main Menu-->
<div class="main-menu menu-fixed menu-light menu-accordion    menu-shadow " data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class="{{ request()->is('backsite/dashboard') || request()->is('backsite/dashboard/*') ? 'active' : '' }}">
                <a href="{{ route('backsite.dashboard.index') }}">
                    <i class="la la-connectdevelop"></i><span class="menu-title" data-i18n="Dashboard">Dashboard</span>
                </a>
            </li>
            
            <li class=" navigation-header"><span data-i18n="Management">Management</span><i class="la la-ellipsis-h" data-toggle="tooltip" data-placement="right" data-original-title="Management"></i>
            </li>

            @can('user_management_access')
                <li class=" nav-item"><a href="#"><i class="la la-group"></i><span class="menu-title" data-i18n="User Management">User Management</span></a>
                    <ul class="menu-content">
                        @can('permission_access')
                            <li class="{{ request()->is('backsite/permissions') || request()->is('backsite/permissions/*') || request()->is('backsite/*/permissions') || request()->is('backsite/*/permissions/*') ? 'active' : '' }} ">
                                <a class="menu-item" href="{{ route('backsite.permissions.index') }}">
                                    <i></i><span>Permission</span>
                                </a>
                            </li>
                        @endcan
                        @can('role_access')
                        <li class="{{ request()->is('backsite/roles') || request()->is('backsite/roles/*') || request()->is('backsite/*/roles') || request()->is('backsite/*/roles/*') ? 'active' : '' }} ">
                            <a class="menu-item" href="{{ route('backsite.roles.index') }}">
                                <i></i><span>Roles</span>
                            </a>
                        </li>
                        @endcan
                        @can('user_access')
                        <li class="{{ request()->is('backsite/users') || request()->is('backsite/users/*') || request()->is('backsite/*/users') || request()->is('backsite/*/users/*') ? 'active' : '' }} ">
                            <a class="menu-item" href="{{ route('backsite.users.index') }}">
                                <i></i><span>Users</span>
                            </a>
                        </li>
                        @endcan
                        @can('list_member_access')
                        <li class="{{ request()->is('backsite/list_members') || request()->is('backsite/list_members/*') || request()->is('backsite/*/list_members') || request()->is('backsite/*/list_members/*') ? 'active' : '' }} ">
                            <a class="menu-item" href="{{ route('backsite.list_members.index') }}">
                                <i></i><span>Members</span>
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('data_reference_access')
                <li class=" nav-item"><a href="#"><i class="la la-tasks"></i><span class="menu-title" data-i18n="Data Reference">Data Reference</span></a>
                    <ul class="menu-content">
                        @can('province_access')
                        <li class="{{ request()->is('backsite/provinces') || request()->is('backsite/provinces/*') || request()->is('backsite/*/provinces') || request()->is('backsite/*/provinces/*') ? 'active' : '' }} ">
                            <a class="menu-item" href="{{ route('backsite.provinces.index') }}"><i></i><span>Provinces</span></a>
                        </li>
                        @endcan
                        @can('card_access')
                        <li class="{{ request()->is('backsite/cards') || request()->is('backsite/cards/*') || request()->is('backsite/*/cards') || request()->is('backsite/*/cards/*') ? 'active' : '' }} ">
                            <a class="menu-item" href="{{ route('backsite.cards.index') }}"><i></i><span>Cards</span></a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('register_access')
                <li class=" nav-item"><a href="#"><i class="la la-certificate"></i><span class="menu-title" data-i18n="Register">Register</span></a>
                    <ul class="menu-content">
                        @can('register_history_access')
                        <li class="{{ request()->is('backsite/register_histories') || request()->is('backsite/register_histories/*') || request()->is('backsite/*/register_histories') || request()->is('backsite/*/register_histories/*') || request()->is('backsite/register_ktpa') || request()->is('backsite/register_ktpa/*/edit') || request()->is('backsite/register_ppa') || request()->is('backsite/register_ppa/*/edit') || request()->is('backsite/register_upa') || request()->is('backsite/register_upa/*/edit') || request()->is('backsite/register_pkpa') || request()->is('backsite/register_pkpa/*/edit') || request()->is('backsite/register_kis') || request()->is('backsite/register_kis/*/edit') ? 'active' : '' }} ">
                            <a class="menu-item" href="{{ route('backsite.register_histories.index') }}"><i></i><span>Register Histories</span></a>
                        </li>
                        @endcan
                        @can('register_access')
                        <li class="{{ request()->is('backsite/registers') || request()->is('backsite/registers/*') || request()->is('backsite/*/registers') || request()->is('backsite/*/registers/*') || request()->is('backsite/register_ktpa/create') || request()->is('backsite/register_ppa/create') || request()->is('backsite/register_upa/create') || request()->is('backsite/register_pkpa/create') || request()->is('backsite/register_kis/create') ? 'active' : '' }} ">
                            <a class="menu-item" href="{{ route('backsite.registers.index') }}"><i></i><span>Registers</span></a>
                        </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('site_access')
                <li class=" nav-item"><a href="#"><i class="la la-code-fork"></i><span class="menu-title" data-i18n="Sites">Sites</span></a>
                    <ul class="menu-content">
                        @can('category_article_access')
                            <li class="{{ request()->is('backsite/category_articles') || request()->is('backsite/category_articles/*') || request()->is('backsite/*/category_articles') || request()->is('backsite/*/category_articles/*') ? 'active' : '' }}">
                                <a class="menu-item" href="{{ route('backsite.category_articles.index') }}"><i></i><span>Category Articles</span></a>
                            </li>
                        @endcan
                        @can('article_access')
                            <li class="{{ request()->is('backsite/articles') || request()->is('backsite/articles/*') || request()->is('backsite/*/articles') || request()->is('backsite/*/articles/*') ? 'active' : '' }}">
                                <a class="menu-item" href="{{ route('backsite.articles.index') }}"><i></i><span>Articles</span></a>
                            </li>
                        @endcan
                        @can('category_gallery_access')
                            <li class="{{ request()->is('backsite/category_galleries') || request()->is('backsite/category_galleries/*') || request()->is('backsite/*/category_galleries') || request()->is('backsite/*/category_galleries/*') ? 'active' : '' }}">
                                <a class="menu-item" href="{{ route('backsite.category_galleries.index') }}"><i></i><span>Category Gallery</span></a>
                            </li>
                        @endcan
                        @can('gallery_access')
                            <li class="{{ request()->is('backsite/galleries') || request()->is('backsite/galleries/*') || request()->is('backsite/*/galleries') || request()->is('backsite/*/galleries/*') ? 'active' : '' }}">
                                <a class="menu-item" href="{{ route('backsite.galleries.index') }}"><i></i><span>Galleries</span></a>
                            </li>
                        @endcan
                        @can('partner_access')
                            <li class="{{ request()->is('backsite/partners') || request()->is('backsite/partners/*') || request()->is('backsite/*/partners') || request()->is('backsite/*/partners/*') ? 'active' : '' }}">
                                <a class="menu-item" href="{{ route('backsite.partners.index') }}"><i></i><span>Partners</span></a>
                            </li>
                        @endcan
                        @can('page_access')
                            <li class="{{ request()->is('backsite/pages') || request()->is('backsite/pages/*') || request()->is('backsite/*/pages') || request()->is('backsite/*/pages/*') ? 'active' : '' }}">
                                <a class="menu-item" href="{{ route('backsite.pages.index') }}"><i></i><span>Pages</span></a>
                            </li>
                        @endcan
                        @can('slider_access')
                            <li class="{{ request()->is('backsite/sliders') || request()->is('backsite/sliders/*') || request()->is('backsite/*/sliders') || request()->is('backsite/*/sliders/*') ? 'active' : '' }}">
                                <a class="menu-item" href="{{ route('backsite.sliders.index') }}"><i></i><span>Slider</span></a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

        </ul>
    </div>
</div>

<!-- END: Main Menu-->
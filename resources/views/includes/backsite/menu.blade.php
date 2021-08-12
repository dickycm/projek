<div class="container">
    <nav class="js-mega-menu flex-grow-1">
        <!-- Navbar -->
        <div class="navbar-nav-wrap-navbar collapse navbar-collapse" id="navbarNavMenu">
            <div class="navbar-body">
                @if (\Auth::user()->type == 1)
                    <ul class="navbar-nav flex-grow-1">
                        <!-- Dashboards -->
                        <li class="navbar-nav-item">
                            <a class="navbar-nav-link nav-link {{ request()->is('backsite/dashboard') || request()->is('backsite/dashboard/*') || request()->is('backsite/*/dashboard') || request()->is('backsite/*/dashboard/*') ? 'active' : '' }}"
                                href="{{ route('backsite.dashboard.index') }}">
                                <i class="tio-home-vs-1-outlined nav-icon"></i> Dashboards
                            </a>
                        </li>
                        <!-- End Dashboards -->

                        {{-- Score --}}
                        <li class="hs-has-sub-menu navbar-nav-item">
                            <a id="documentationSetting"
                                class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite/content_points') || request()->is('backsite/content_points/*') || request()->is('backsite/*/content_points') || request()->is('backsite/*/content_points/*') || request()->is('backsite/activity_points') || request()->is('backsite/activity_points/*') || request()->is('backsite/*/activity_points') || request()->is('backsite/*/activity_points/*') ? 'active' : '' }}"
                                href="javascript:;" aria-haspopup="true" aria-expanded="false"
                                aria-labelledby="navLinkSetting">
                                <i class="tio-settings-outlined nav-icon"></i> Score
                            </a>

                            <!-- Dropdown -->
                            <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg"
                                aria-labelledby="documentationSetting" style="min-width: 16rem;">

                                @can('setting_access')
                                    <!-- Seeting -->
                                    <li class="hs-has-sub-menu navbar-nav-item">
                                        <a id="documentationSetting"
                                            class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite/content_points') || request()->is('backsite/content_points/*') || request()->is('backsite/*/content_points') || request()->is('backsite/*/content_points/*') || request()->is('backsite/activity_points') || request()->is('backsite/activity_points/*') || request()->is('backsite/*/activity_points') || request()->is('backsite/*/activity_points/*') ? 'active' : '' }}"
                                            href="javascript:;" aria-haspopup="true" aria-expanded="false"
                                            aria-labelledby="navLinkSetting">
                                            <i class="tio-settings-outlined nav-icon ml-3"></i> Setting
                                        </a>

                                        <!-- Dropdown -->
                                        <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg mt-3"
                                            aria-labelledby="documentationSetting" style="min-width: 16rem;">
                                            @can('content_point_access')
                                                <li>
                                                    <a class="dropdown-item {{ request()->is('backsite/content_points') || request()->is('backsite/content_points/*') || request()->is('backsite/*/content_points') || request()->is('backsite/*/content_points/*') ? 'active' : '' }}"
                                                        href="{{ route('backsite.content_points.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Content Points
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('activity_point_access')
                                                <li>
                                                    <a class="dropdown-item {{ request()->is('backsite/activity_points') || request()->is('backsite/activity_points/*') || request()->is('backsite/*/activity_points') || request()->is('backsite/*/activity_points/*') ? 'active' : '' }}"
                                                        href="{{ route('backsite.activity_points.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Activity Points
                                                    </a>
                                                </li>
                                            @endcan
                                            {{-- @can('activity_point_access') --}}
                                            <li>
                                                <a class="dropdown-item {{ request()->is('backsite/generate_manuals') || request()->is('backsite/generate_manuals/*') || request()->is('backsite/*/generate_manuals') || request()->is('backsite/*/generate_manuals/*') ? 'active' : '' }}"
                                                    href="{{ route('backsite.generate_manuals.index') }}">
                                                    <span class="tio-circle nav-indicator-icon"></span> Generate Manuals
                                                </a>
                                            </li>
                                            {{-- @endcan --}}
                                        </ul>
                                        <!-- End Dropdown -->
                                    </li>
                                    <!-- End Seeting -->
                                @endcan
                                {{-- Report --}}
                                @can('report_access')
                                    <!-- Reports -->
                                    <li class="hs-has-sub-menu navbar-nav-item">
                                        <a id="documentationReport"
                                            class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle"
                                            href="javascript:;" aria-haspopup="true" aria-expanded="false"
                                            aria-labelledby="navLinkReport">
                                            <i class="tio-documents nav-icon"></i> Reports
                                        </a>

                                        <!-- Dropdown -->
                                        <ul id="navLinkReport" class="hs-sub-menu dropdown-menu dropdown-menu-lg mt-3"
                                            aria-labelledby="documentationReport" style="min-width: 16rem;">
                                            @can('content_access')
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backsite.content_analysis.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Content Analysis
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('analys_access')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('backsite.view_analysis.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Views Analysis
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backsite.comment_analysis.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Comments Analysis
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('backsite.like_analysis.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Likes Analysis
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('backsite.dislike_analysis.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Disikes Analysis
                                                    </a>
                                                </li>
                                                <li class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('backsite.point_analysis.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Point Analysis
                                                    </a>
                                                </li>
                                            @endcan
                                            {{-- @can('school_credential_access')
                                    <li>
                                        <a class="dropdown-item" href="{{ route('backsite.school_credentials.index') }}">
                                            <span class="tio-circle nav-indicator-icon"></span> School Credential
                                        </a>
                                    </li>
                                    @endcan --}}
                                        </ul>
                                        <!-- End Dropdown -->
                                    </li>
                                    <!-- End Reports -->
                                @endcan
                                {{-- endReport --}}
                                @can('rank_access')
                                    <!-- Rank -->
                                    <li class="hs-has-sub-menu navbar-nav-item">
                                        <a id="documentationRank"
                                            class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle"
                                            href="javascript:;" aria-haspopup="true" aria-expanded="false"
                                            aria-labelledby="navLinkRank">
                                            <i class="tio-award-outlined nav-icon"></i> Rank
                                        </a>

                                        <!-- Dropdown -->
                                        <ul id="navLinkRank" class="hs-sub-menu dropdown-menu dropdown-menu-lg mt-3"
                                            aria-labelledby="documentationRank" style="min-width: 16rem;">
                                            @can('smk_mak_access')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('backsite.rank_smk.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> SMK/MAK
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('sma_ma_access')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('backsite.rank_sma.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> SMA/MA
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('smp_mts_access')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('backsite.rank_smp.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> SMP/MTS
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('sd_mi_access')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('backsite.rank_sd.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> SD/MI
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('global_access')
                                                <li class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('backsite.rank_globals.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> GLOBAL
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>
                                        <!-- End Dropdown -->
                                    </li>
                                    <!-- End Rank -->
                                @endcan
                                {{-- User Management --}}
                                @can('management_access')
                                    <!-- User Management -->
                                    <li class="hs-has-sub-menu navbar-nav-item">
                                        <a id="documentationUserManagement"
                                            class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite/permissions') || request()->is('backsite/permissions/*') || request()->is('backsite/*/permissions') || request()->is('backsite/*/permissions/*') || request()->is('backsite/roles') || request()->is('backsite/roles/*') || request()->is('backsite/*/roles') || request()->is('backsite/*/roles/*') || request()->is('backsite/users') || request()->is('backsite/users/*') || request()->is('backsite/*/users') || request()->is('backsite/*/users/*') ? 'active' : '' }}"
                                            href="javascript:;" aria-haspopup="true" aria-expanded="false"
                                            aria-labelledby="navLinkUserManagement">
                                            <i class="tio-tune-vertical nav-icon"></i> Management
                                        </a>
                                        <!-- Dropdown -->
                                        <ul id="navLinkUserManagement" class="hs-sub-menu dropdown-menu dropdown-menu-lg mt-3"
                                            aria-labelledby="documentationUserManagement" style="min-width: 16rem;">
                                            @can('permission_access')
                                                <li>
                                                    <a class="dropdown-item {{ request()->is('backsite/permissions') || request()->is('backsite/permissions/*') || request()->is('backsite/*/permissions') || request()->is('backsite/*/permissions/*') ? 'active' : '' }}"
                                                        href="{{ route('backsite.permissions.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Permission
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('role_access')
                                                <li>
                                                    <a class="dropdown-item {{ request()->is('backsite/roles') || request()->is('backsite/roles/*') || request()->is('backsite/*/roles') || request()->is('backsite/*/roles/*') ? 'active' : '' }}"
                                                        href="{{ route('backsite.roles.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> Role
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('user_access')
                                                <li>
                                                    <a class="dropdown-item {{ request()->is('backsite/users') || request()->is('backsite/users/*') || request()->is('backsite/*/users') || request()->is('backsite/*/users/*') ? 'active' : '' }}"
                                                        href="{{ route('backsite.users.index') }}">
                                                        <span class="tio-circle nav-indicator-icon"></span> User
                                                    </a>
                                                </li>
                                            @endcan
                                        </ul>
                                        <!-- End Dropdown -->
                                    </li>
                                    <!-- End User Management -->
                                @endcan
                                {{-- end User Management --}}
                            </ul>
                            <!-- End Dropdown -->
                        </li>
                        {{-- End Score --}}

                        {{-- Content --}}
                        <li class="hs-has-sub-menu navbar-nav-item">
                            <a id="documentationSetting"
                                class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite/video') || request()->is('backsite/video/*') || request()->is('backsite/*/video') || request()->is('backsite/*/video/*') || request()->is('backsite/berita') || request()->is('backsite/berita/*') || request()->is('backsite/*/berita') || request()->is('backsite/*/berita/*') || request()->is('backsite/galery') || request()->is('backsite/galery/*') || request()->is('backsite/*/galery') || request()->is('backsite/*/galery/*') || request()->is('backsite/galerydetail') || request()->is('backsite/galerydetail/*') || request()->is('backsite/*/galerydetail') || request()->is('backsite/*/galerydetail/*') ? 'active' : '' }}"
                                href="javascript:;" aria-haspopup="true" aria-expanded="false"
                                aria-labelledby="navLinkSetting">
                                <i class="tio-tune-vertical nav-icon"></i> Content
                            </a>

                            <!-- Dropdown -->
                            <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg"
                                aria-labelledby="documentationSetting" style="min-width: 16rem;">
                                <li>
                                    <a href="{{ route('backsite.berita.index') }}"
                                        class="dropdown-item {{ request()->is('backsite/berita') || request()->is('backsite/berita/*') || request()->is('backsite/*/berita') || request()->is('backsite/*/berita/*') ? 'active' : '' }}">News</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.galery.index') }}" class="dropdown-item {{ request()->is('backsite/galery') || request()->is('backsite/galery/*') || request()->is('backsite/*/galery') || request()->is('backsite/*/galery/*') || request()->is('backsite/galerydetail') || request()->is('backsite/galerydetail/*') || request()->is('backsite/*/galerydetail') || request()->is('backsite/*/galerydetail/*') ? 'active' : '' }}">Galery</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.video.index') }}" class="dropdown-item {{ request()->is('backsite/video') || request()->is('backsite/video/*') || request()->is('backsite/*/video') || request()->is('backsite/*/video/*') ? 'active' : '' }}">Video</a>
                                </li>
                            </ul>
                            <!-- End Dropdown -->
                        </li>
                        {{-- End Content --}}

                        {{-- CMS --}}
                        <li class="hs-has-sub-menu navbar-nav-item">
                            <a id="documentationSetting"
                                class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle"
                                href="" aria-haspopup="true" aria-expanded="false"
                                aria-labelledby="navLinkSetting" width="100%">
                                <i class="tio-steam nav-icon"></i> CMSSekolah
                            </a>
                            <!-- Dropdown -->
                            <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg"
                                aria-labelledby="documentationSetting" style="min-width: 16rem;">
                                <li>
                                    <a href="{{ route('backsite.pengaturan.index') }}" class="dropdown-item">Pengaturan</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.beranda.index') }}" class="dropdown-item">Beranda</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.profil.index') }}" class="dropdown-item">Profil</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.data.index') }}" class="dropdown-item">Data</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.informasi.index') }}" class="dropdown-item">Informasi</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.osis.index') }}" class="dropdown-item">Osis</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.opini.index') }}" class="dropdown-item">Opini</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.aplikasi.index') }}" class="dropdown-item">Aplikasi</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.link.index') }}" class="dropdown-item">Link Tefa</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.totalTrafik.index') }}" class="dropdown-item">Total Trafik</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                @else 
                    <ul class="navbar-nav flex-grow-1">
                        {{-- Referensi --}}
                        <li class="hs-has-sub-menu navbar-nav-item">
                            <a id="documentationSetting"
                                class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite-mkks/ki-kd') ? 'active' : '' }}"
                                href="javascript:;" aria-haspopup="true" aria-expanded="false"
                                aria-labelledby="navLinkSetting">
                                <i class="tio-tune-vertical nav-icon"></i> Referensi
                            </a>

                            <!-- Dropdown -->
                            <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg"
                                aria-labelledby="documentationSetting" style="min-width: 16rem;">
                                <li>
                                    <a href="{{ route('backsite.opini.index') }}"
                                        class="dropdown-item {{ request()->is('backsite/berita') || request()->is('backsite/berita/*') || request()->is('backsite/*/berita') || request()->is('backsite/*/berita/*') ? 'active' : '' }}">Kompetisi Dasar</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.galery.index') }}" class="dropdown-item {{ request()->is('backsite/galery') || request()->is('backsite/galery/*') || request()->is('backsite/*/galery') || request()->is('backsite/*/galery/*') || request()->is('backsite/galerydetail') || request()->is('backsite/galerydetail/*') || request()->is('backsite/*/galerydetail') || request()->is('backsite/*/galerydetail/*') ? 'active' : '' }}">Galery</a>
                                </li>
                            </ul>
                            <!-- End Dropdown -->
                        </li>
                        {{-- End Referensi --}}

                        {{-- Konten --}}
                        <li class="hs-has-sub-menu navbar-nav-item">
                            <a id="documentationSetting"
                                class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite-mkks/ki-kd') ? 'active' : '' }}"
                                href="javascript:;" aria-haspopup="true" aria-expanded="false"
                                aria-labelledby="navLinkSetting">
                                <i class="tio-tune-vertical nav-icon"></i> Konten
                            </a>

                            <!-- Dropdown -->
                            <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg"
                                aria-labelledby="documentationSetting" style="min-width: 16rem;">
                                <li>
                                    <a href="{{ route('backsite-mkks.konten.berita.index') }}"
                                        class="dropdown-item {{ request()->is('backsite/berita') || request()->is('backsite/berita/*') || request()->is('backsite/*/berita') || request()->is('backsite/*/berita/*') ? 'active' : '' }}">Berita</a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite-mkks.konten.video.index') }}"
                                        class="dropdown-item {{ request()->is('backsite/video') || request()->is('backsite/video/*') || request()->is('backsite/*/video') || request()->is('backsite/*/video/*') ? 'active' : '' }}">
                                        Video
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite-mkks.konten.artikel.index') }}"
                                        class="dropdown-item {{ request()->is('backsite/artikel') || request()->is('backsite/artikel/*') || request()->is('backsite/*/artikel') || request()->is('backsite/*/artikel/*') ? 'active' : '' }}">
                                        Artikel
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('backsite.galery.index') }}" class="dropdown-item {{ request()->is('backsite/galery') || request()->is('backsite/galery/*') || request()->is('backsite/*/galery') || request()->is('backsite/*/galery/*') || request()->is('backsite/galerydetail') || request()->is('backsite/galerydetail/*') || request()->is('backsite/*/galerydetail') || request()->is('backsite/*/galerydetail/*') ? 'active' : '' }}">Galery</a>
                                </li>
                            </ul>
                            <!-- End Dropdown -->
                        </li>
                        {{-- End Konten --}}
                    </ul>
                @endif
            </div>
        </div>
        <!-- End Navbar -->
    </nav>
</div>

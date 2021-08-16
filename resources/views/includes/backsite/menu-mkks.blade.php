<ul class="navbar-nav flex-grow-1">
    {{-- Referensi --}}
    <li class="hs-has-sub-menu navbar-nav-item">
        <a id="documentationSetting"
            class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite-mkks/ki-kd') ? 'active' : '' }}"
            href="javascript:;" aria-haspopup="true" aria-expanded="false" aria-labelledby="navLinkSetting">
            <i class="tio-tune-vertical nav-icon"></i> Referensi
        </a>

        <!-- Dropdown -->
        <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg"
            aria-labelledby="documentationSetting" style="min-width: 16rem;">
            <li>
                <a href="{{ route('backsite.opini.index') }}"
                    class="dropdown-item {{ request()->is('backsite/berita') || request()->is('backsite/berita/*') || request()->is('backsite/*/berita') || request()->is('backsite/*/berita/*') ? 'active' : '' }}">Kompetisi
                    Dasar</a>
            </li>
            <li>
                <a href="{{ route('backsite.galery.index') }}"
                    class="dropdown-item {{ request()->is('backsite/galery') || request()->is('backsite/galery/*') || request()->is('backsite/*/galery') || request()->is('backsite/*/galery/*') || request()->is('backsite/galerydetail') || request()->is('backsite/galerydetail/*') || request()->is('backsite/*/galerydetail') || request()->is('backsite/*/galerydetail/*') ? 'active' : '' }}">Galery</a>
            </li>
        </ul>
        <!-- End Dropdown -->
    </li>
    {{-- End Referensi --}}

    {{-- Konten --}}
    <li class="hs-has-sub-menu navbar-nav-item">
        <a id="documentationSetting"
            class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite-mkks/ki-kd') ? 'active' : '' }}"
            href="javascript:;" aria-haspopup="true" aria-expanded="false" aria-labelledby="navLinkSetting">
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
                <a href="{{ route('backsite.galery.index') }}"
                    class="dropdown-item {{ request()->is('backsite/galery') || request()->is('backsite/galery/*') || request()->is('backsite/*/galery') || request()->is('backsite/*/galery/*') || request()->is('backsite/galerydetail') || request()->is('backsite/galerydetail/*') || request()->is('backsite/*/galerydetail') || request()->is('backsite/*/galerydetail/*') ? 'active' : '' }}">Galery</a>
            </li>
        </ul>
        <!-- End Dropdown -->
    </li>
    {{-- End Konten --}}
</ul>

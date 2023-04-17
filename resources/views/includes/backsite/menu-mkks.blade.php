<ul class="navbar-nav flex-grow-1">

    <li class="navbar-nav-item">
        <a class="navbar-nav-link nav-link {{ request()->is('backsite-mkks/dashboard/index') ? 'active' : '' }}" href="">
            <i class="tio-home-vs-1-outlined nav-icon"></i> Dashboard
        </a>
    </li>
    {{-- Referensi --}}
    {{-- <li class="hs-has-sub-menu navbar-nav-item">
        <a id="documentationSetting"
            class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite-mkks/ki-kd') ? 'active' : '' }}"
            href="javascript:;" aria-haspopup="true" aria-expanded="false" aria-labelledby="navLinkSetting">
            <i class="tio-tune-vertical nav-icon"></i> Referensi
        </a>

        <!-- Dropdown -->
        <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg"
            aria-labelledby="documentationSetting" style="min-width: 16rem;">
            <li>
                <a href="{{ route('backsite-mkks.referensi.ki-kd.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/referensi/ki-kd') || request()->is('backsite-mkks/referensi/ki-kd/*') || request()->is('backsite-mkks/referensi/*/ki-kd') || request()->is('backsite-mkks/referensi/*/ki-kd/*') ? 'active' : '' }}">Kompetisi
                    Dasar</a>
            </li>
            <li>
                <a href="{{ route('backsite-mkks.referensi.struktur-kurikulum.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/referensi/struktur-kurikulum') || request()->is('backsite-mkks/konten/struktur-kurikulum/*') || request()->is('backsite-mkks/konten/*/struktur-kurikulum') || request()->is('backsite-mkks/konten/*/struktur-kurikulum/*') ? 'active' : '' }}">Struktur Kurikulum</a>
            </li>
        </ul>
        <!-- End Dropdown -->
    </li> --}}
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
                    class="dropdown-item {{ request()->is('backsite-mkks/program-kerja/agenda') || request()->is('backsite-mkks/konten/berita/*') || request()->is('backsite-mkks/konten/*/berita') || request()->is('backsite-mkks/konten/*/berita/*') ? 'active' : '' }}">Berita</a>
            </li>
            <li>
                <a href="{{ route('backsite-mkks.konten.video.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/konten/video') || request()->is('backsite-mkks/konten/video/*') || request()->is('backsite-mkks/konten/*/video') || request()->is('backsite-mkks/konten/*/video/*') ? 'active' : '' }}">
                    Video
                </a>
            </li>
            {{-- <li>
                <a href="{{ route('backsite-mkks.konten.artikel.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/konten/artikel') || request()->is('backsite-mkks/konten/artikel/*') || request()->is('backsite-mkks/konten/*/artikel') || request()->is('backsite-mkks/konten/*/artikel/*') ? 'active' : '' }}">
                    Artikel
                </a>
            </li> --}}
            <li>
                <a href="{{ route('backsite-mkks.konten.galeri-album.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/konten/galeri-album') || request()->is('backsite-mkks/konten/galeri-album/*') || request()->is('backsite-mkks/konten/*/galeri-album') || request()->is('backsite-mkks/konten/*/galeri-album/*') || request()->is('backsite-mkks/konten/galeri-detail') || request()->is('backsite-mkks/konten/galeri-detail/*') || request()->is('backsite-mkks/konten/*/galeri-detail') || request()->is('backsite-mkks/konten/*/galeri-detail/*') ? 'active' : '' }}">Galery</a>
            </li>
        </ul>
        <!-- End Dropdown -->
    </li>
    {{-- End Konten --}}

     {{-- program kerja --}}
    <li class="hs-has-sub-menu navbar-nav-item" style="display:none;">
        <a id="documentationSetting"
            class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite-mkks/ki-kd') ? 'active' : '' }}"
            href="javascript:;" aria-haspopup="true" aria-expanded="false" aria-labelledby="navLinkSetting">
            <div style="font-size:12px;"><i class="tio-chart-bar-1 nav-icon"></i> Program Kerja</div>
        </a>

        <!-- Dropdown -->
        <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg"
            aria-labelledby="documentationSetting" style="min-width: 16rem;">
            <li>
                <a href="{{ route('backsite-mkks.program-kerja.visi-misi.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/program-kerja/visi-misi') || request()->is('backsite-mkks/program-kerja/visi-misi/*') || request()->is('backsite-mkks/program-kerja/*/visi-misi') || request()->is('backsite-mkks/program-kerja/*/visi-misi/*') ? 'active' : '' }}">Visi Misi</a>
            </li>
            <li>
                <a href="{{ route('backsite-mkks.program-kerja.agenda.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/program-kerja/agenda') || request()->is('backsite-mkks/program-kerja/agenda/*') || request()->is('backsite-mkks/program-kerja/*/berita') || request()->is('backsite-mkks/program-kerja/*/berita/*') ? 'active' : '' }}">Agenda</a>
            </li>
            <li>
                <a href="javascript:void(0)"
                    class="dropdown-item {{ request()->is('backsite-mkks/program-kerja/kalender-pendidikan') || request()->is('backsite-mkks/program-kerja/kalender-pendidikan/*') || request()->is('backsite-mkks/program-kerja/*/berita') || request()->is('backsite-mkks/program-kerja/*/berita/*') ? 'active' : '' }}">Kalender Pendidikan</a>
            </li>
        </ul>
        <!-- End Dropdown -->
    </li>
    {{-- End Program kerja --}}

    {{-- cms sekolah --}}
    {{-- <li class="hs-has-sub-menu navbar-nav-item">
        <a id="documentationSetting"
            class="hs-mega-menu-invoker navbar-nav-link nav-link nav-link-toggle {{ request()->is('backsite-mkks/ki-kd') ? 'active' : '' }}"
            href="javascript:;" aria-haspopup="true" aria-expanded="false" aria-labelledby="navLinkSetting">
            <div style="font-size:12px;"><i class="tio-steam nav-icon"></i> CMS MKKS</div>
        </a>

        <!-- Dropdown -->
        <ul id="navLinkSetting" class="hs-sub-menu dropdown-menu dropdown-menu-lg"
            aria-labelledby="documentationSetting" style="min-width: 16rem;">
            <li>
                <a href="{{ route('backsite-mkks.cms-sekolah.beranda.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/cms-sekolah/beranda') || request()->is('backsite-mkks/cms-sekolah/beranda/*') || request()->is('backsite-mkks/cms-sekolah/*/beranda') || request()->is('backsite-mkks/cms-sekolah/*/beranda/*') ? 'active' : '' }}">Beranda</a>
            </li>
            <li>
                <a href="{{ route('backsite-mkks.cms-sekolah.pengaturan.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/cms-sekolah/pengaturan') || request()->is('backsite-mkks/cms-sekolah/pengaturan/*') || request()->is('backsite-mkks/cms-sekolah/*/pengaturan') || request()->is('backsite-mkks/cms-sekolah/*/pengaturan/*') ? 'active' : '' }}">Pengaturan</a>
            </li>
            <li>
                <a href="{{ route('backsite-mkks.cms-sekolah.program-kerja.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/cms-sekolah/program-kerja') || request()->is('backsite-mkks/cms-sekolah/program-kerja/*') || request()->is('backsite-mkks/cms-sekolah/*/program-kerja') || request()->is('backsite-mkks/cms-sekolah/*/program-kerja/*') ? 'active' : '' }}">Program Kerja</a>
            </li>
            <li>
                <a href="{{ route('backsite-mkks.cms-sekolah.personal.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/cms-sekolah/personal') || request()->is('backsite-mkks/cms-sekolah/personal/*') || request()->is('backsite-mkks/cms-sekolah/*/personal') || request()->is('backsite-mkks/cms-sekolah/*/personal/*') ? 'active' : '' }}">Personal</a>
            </li>
            <li>
                <a href="{{ route('backsite-mkks.cms-sekolah.sekolah-binaan.index') }}"
                    class="dropdown-item {{ request()->is('backsite-mkks/cms-sekolah/sekolah-binaan') || request()->is('backsite-mkks/cms-sekolah/sekolah-binaan/*') || request()->is('backsite-mkks/cms-sekolah/*/sekolah-binaan') || request()->is('backsite-mkks/konten/*/sekolah-binaan/*') ? 'active' : '' }}">Sekolah Binaan</a>
            </li>
        </ul>
        <!-- End Dropdown -->
    </li> --}}
    {{-- End cms sekolah --}}

    <li class="navbar-nav-item">
        <a href="{{ route('backsite-mkks.cms-sekolah.sekolah-binaan.index') }}"
            class="navbar-nav-link nav-link {{ request()->is('backsite-mkks/cms-sekolah/sekolah-binaan') || request()->is('backsite-mkks/cms-sekolah/sekolah-binaan/*') || request()->is('backsite-mkks/cms-sekolah/*/sekolah-binaan') || request()->is('backsite-mkks/konten/*/sekolah-binaan/*') ? 'active' : '' }}">Daftar Sekolah Binaan</a>
    </li>
</ul>

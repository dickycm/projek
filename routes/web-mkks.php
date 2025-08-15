<?php

use App\Http\Controllers\Api\WilayahController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::group(['namespace' => 'MKKS', 'middleware' => 'auth:mkks'], function () {

    Route::get('/wilayah/kota', [WilayahController::class, 'kota']);


    Route::get('select2/select-jenjang', [
        'uses' => 'SelectController@selectJenjang',
        'as' => 'global.select2.select-jenjang'
    ]);

    Route::get('select2/select-kelompok-mapel', [
        'uses' => 'SelectController@selectKelompokMapel',
        'as' => 'global.select2.select-kelompok-mapel'
    ]);

    Route::get('select2/select-jenis-kelompok-mapel', [
        'uses' => 'SelectController@selectJenisKelompokMapel',
        'as' => 'global.select2.select-jenis-kelompok-mapel'
    ]);

    Route::get('select2/select-mata-pelajaran', [
        'uses' => 'SelectController@selectMataPelajaran',
        'as' => 'global.select2.select-mata-pelajaran'
    ]);

    Route::get('select2/select-kelas', [
        'uses' => 'SelectController@selectKelas',
        'as' => 'global.select2.select-kelas'
    ]);

    Route::get('select2/select-ki', [
        'uses' => 'SelectController@selectKi',
        'as' => 'global.select2.select-ki'
    ]);

    Route::get('select2/select-kd', [
        'uses' => 'SelectController@selectKd',
        'as' => 'global.select2.select-kd'
    ]);

    Route::get('select2/select-bidang-keahlian', [
        'uses' => 'SelectController@selectJurusan',
        'as' => 'global.select2.select-jurusan'
    ]);

    Route::get('select2/select-program-keahlian', [
        'uses' => 'SelectController@selectProgramKeahlian',
        'as' => 'global.select2.select-program-keahlian'
    ]);

    Route::get('select2/select-kompetensi-keahlian', [
        'uses' => 'SelectController@selectKompetensiKeahlian',
        'as' => 'global.select2.select-kompetensi-keahlian'
    ]);

    Route::get('select2/select-domain', [
        'uses' => 'SelectController@selectDomain',
        'as' => 'global.select2.select-domain'
    ]);

    Route::get('select2/select-kab-kota', [
        'uses' => 'SelectController@selectkabKota',
        'as' => 'global.select2.select-kab-kota' 
    ]);

    Route::get('select2/select-kecamatan', [
        'uses' => 'SelectController@selectKecamatan',
        'as' => 'global.select2.select-kecamatan'
    ]);
    Route::get('select2/select-desa', [
        'uses' => 'SelectController@selectDesa',
        'as' => 'global.select2.select-desa'
    ]);

    Route::post('ckeditor/store-image', [
        'uses' => 'GlobalController@ckeditorImage',
        'as' => 'global.ckeditor.store-image'
    ]);

    Route::group(['prefix' => 'backsite-mkks', 'as' => 'backsite-mkks.', 'namespace' => 'Backsite', 'middleware' => ['auth']], function () {

        /* Module konten / beranda  */
        Route::group(['namespace' => 'Dashboard', 'prefix' => 'dashboard'], function () {
            Route::get('/', [
                'uses' => 'DashboardController@index',
                'as' => 'index'
            ]);

            Route::post('slide', [
                'uses' => 'DashboardController@slide',
                'as' => 'dashboard.slide'
            ]);

            Route::get('get-slide', [
                'uses' => 'DashboardController@getSlide',
                'as' => 'dashboard.get-slide'
            ]);

            Route::get('get-slide-domain', [
                'uses' => 'DashboardController@getDomainSlide',
                'as' => 'dashboard.get-domain-slide'
            ]);
        });

        /* Module konten / beranda  */
        Route::group(['namespace' => 'Konten', 'prefix' => 'konten'], function () {
            //berita
            Route::get('dtable-berita', [
                'uses' => 'BeritaController@datatable',
                'as' => 'konten.berita.datatable'
            ]);

            Route::post('berita/set-moderator', [
                'uses' => 'BeritaController@moderator',
                'as' => 'konten.berita.moderator'
            ]);

            Route::get('dtable-berita-log', [
                'uses' => 'BeritaController@datatableLog',
                'as' => 'konten.berita.datatable-log'
            ]);

            Route::post('berita/set-publish', [
                'uses' => 'BeritaController@publish',
                'as' => 'konten.berita.publish'
            ]);

            Route::post('berita/set-tayang', [
                'uses' => 'BeritaController@tayang',
                'as' => 'konten.berita.tayang'
            ]);

            Route::post('berita/update', [
                'uses' => 'BeritaController@update',
                'as' => 'konten.berita.update'
            ]);

            Route::post('berita/show', [
                'uses' => 'BeritaController@show',
                'as' => 'konten.berita.show'
            ]);

            Route::post('berita/destroy', [
                'uses' => 'BeritaController@destroy',
                'as' => 'konten.berita.destroy'
            ]);

            Route::resource('berita', 'BeritaController', [
                'as' => 'konten',
                'except' => ['update', 'show', 'destroy']
            ]);

            // Galery
            Route::get('dtable-galeri-album', [
                'uses' => 'GaleriController@datatable',
                'as' => 'konten.galeri-album.datatable'
            ]);

            Route::get('dtable-galeri-album-log', [
                'uses' => 'GaleriController@datatableLog',
                'as' => 'konten.galeri-album.datatable-log'
            ]);

            Route::post('galeri-album/set-moderator', [
                'uses' => 'GaleriController@moderator',
                'as' => 'konten.galeri-album.moderator'
            ]);

            Route::post('galeri-album/set-tayang', [
                'uses' => 'GaleriController@tayang',
                'as' => 'konten.galeri-album.tayang'
            ]);

            Route::post('galeri-album/update', [
                'uses' => 'GaleriController@update',
                'as' => 'konten.galeri-album.update'
            ]);

            Route::post('galeri-album/destroy', [
                'uses' => 'GaleriController@destroy',
                'as' => 'konten.galeri-album.destroy'
            ]);

            Route::post('galeri-album/set-publish', [
                'uses' => 'GaleriController@publish',
                'as' => 'konten.galeri-album.publish'
            ]);

            Route::get('galeri-album/{slug}/show', [
                'uses' => 'GaleriController@show',
                'as' => 'konten.galeri-album.show'
            ]);

            Route::post('galeri-detail/set-cover', [
                'uses' => 'GaleriController@cover',
                'as' => 'konten.galeri-detail.cover'
            ]);

            Route::get('dtable-galeri-detail/{slug}', [
                'uses' => 'GaleriController@datatableDetail',
                'as' => 'konten.galeri-detail.datatable-detail'
            ]);

            Route::post('galeri-detail/store', [
                'uses' => 'GaleriController@storeDetail',
                'as' => 'konten.galeri-detail.store'
            ]);

            Route::post('galeri-detail/destroy', [
                'uses' => 'GaleriController@destroyDetail',
                'as' => 'konten.galeri-detail.destroy'
            ]);

            Route::post('galeri-detail/update', [
                'uses' => 'GaleriController@updateDetail',
                'as' => 'konten.galeri-detail.update'
            ]);

            Route::get('galeri-detail/{id}/edit-detail', [
                'uses' => 'GaleriController@editDetail',
                'as' => 'konten.galeri-detail.edit-detail'
            ]);

            Route::resource('galeri-album', 'GaleriController', [
                'as' => 'konten',
                'except' => ['update', 'show', 'destroy']
            ]);

            // artikel
            Route::get('dtable-artikel', [
                'uses' => 'ArtikelController@datatable',
                'as' => 'konten.artikel.datatable'
            ]);

            Route::post('artikel/set-moderator', [
                'uses' => 'ArtikelController@moderator',
                'as' => 'konten.artikel.moderator'
            ]);

            Route::post('artikel/set-tayang', [
                'uses' => 'ArtikelController@tayang',
                'as' => 'konten.artikel.tayang'
            ]);

            Route::post('artikel/set-publish', [
                'uses' => 'ArtikelController@publish',
                'as' => 'konten.artikel.publish'
            ]);

            Route::get('dtable-artikel-log', [
                'uses' => 'ArtikelController@datatableLog',
                'as' => 'konten.artikel.datatable-log'
            ]);

            Route::post('artikel/update', [
                'uses' => 'ArtikelController@update',
                'as' => 'konten.artikel.update'
            ]);

            Route::post('artikel/show', [
                'uses' => 'ArtikelController@show',
                'as' => 'konten.artikel.show'
            ]);

            Route::post('artikel/destroy', [
                'uses' => 'ArtikelController@destroy',
                'as' => 'konten.artikel.destroy'
            ]);

            Route::resource('artikel', 'ArtikelController', [
                'as' => 'konten',
                'except' => ['update', 'show', 'destroy']
            ]);

            //video
            Route::post('video/set-moderator', [
                'uses' => 'VideoController@moderator',
                'as' => 'konten.video.moderator'
            ]);

            Route::post('video/set-tayang', [
                'uses' => 'VideoController@tayang',
                'as' => 'konten.video.tayang'
            ]);

            Route::post('video/set-publish', [
                'uses' => 'VideoController@publish',
                'as' => 'konten.video.publish'
            ]);

            Route::post('video/update', [
                'uses' => 'VideoController@update',
                'as' => 'konten.video.update'
            ]);

            Route::post('video/show', [
                'uses' => 'VideoController@show',
                'as' => 'konten.video.show'
            ]);

            Route::post('video/destroy', [
                'uses' => 'VideoController@destroy',
                'as' => 'konten.video.destroy'
            ]);

            Route::get('dtable-video', [
                'uses' => 'VideoController@datatable',
                'as' => 'konten.video.datatable'
            ]);

            Route::get('dtable-video-log', [
                'uses' => 'VideoController@datatableLog',
                'as' => 'konten.video.datatable-log'
            ]);

            Route::resource('video', 'VideoController', [
                'as' => 'konten',
                'except' => ['update', 'show', 'destroy']
            ]);
        });

        /* Module program kerja  */
        Route::group(['namespace' => 'ProgramKerja', 'prefix' => 'program-kerja'], function () {

            // agenda
            Route::get('dtable-agenda', [
                'uses' => 'AgendaController@datatable',
                'as' => 'program-kerja.agenda.datatable'
            ]);

            Route::get('dtable-agenda-cms', [
                'uses' => 'AgendaController@datatableAgendaCms',
                'as' => 'program-kerja.agenda.datatable-agenda-cms'
            ]);

            Route::post('agenda/set-moderator', [
                'uses' => 'AgendaController@moderator',
                'as' => 'program-kerja.agenda.moderator'
            ]);

            Route::post('agenda/set-tayang', [
                'uses' => 'AgendaController@tayang',
                'as' => 'program-kerja.agenda.tayang'
            ]);

            Route::post('agenda/set-publish', [
                'uses' => 'AgendaController@publish',
                'as' => 'program-kerja.agenda.publish'
            ]);

            Route::post('agenda/update', [
                'uses' => 'AgendaController@update',
                'as' => 'program-kerja.agenda.update'
            ]);

            Route::post('agenda/show', [
                'uses' => 'AgendaController@show',
                'as' => 'program-kerja.agenda.show'
            ]);

            Route::post('agenda/destroy', [
                'uses' => 'AgendaController@destroy',
                'as' => 'program-kerja.agenda.destroy'
            ]);

            Route::get('dtable-agenda-log', [
                'uses' => 'AgendaController@datatableLog',
                'as' => 'program-kerja.agenda.datatable-log'
            ]);

            Route::resource('agenda', 'AgendaController', [
                'as' => 'program-kerja',
                'except' => ['update', 'show', 'destroy']
            ]);

            // visi misi
            Route::get('dtable-visi-misi', [
                'uses' => 'VisiMisiController@datatable',
                'as' => 'program-kerja.visi-misi.datatable'
            ]);

            Route::post('visi-misi/show', [
                'uses' => 'VisiMisiController@show',
                'as' => 'program-kerja.visi-misi.show'
            ]);

            Route::resource('visi-misi', 'VisiMisiController', [
                'as' => 'program-kerja',
                'except' => ['update', 'show', 'destroy']
            ]);
        });

        Route::group(['namespace' => 'Referensi', 'prefix' => 'referensi'], function () {
            Route::resource('ki-kd', 'KiKdController', [
                'as' => 'referensi',
            ]);

            Route::resource('struktur-kurikulum', 'StrukturKurikulumController', [
                'as' => 'referensi',
            ]);

            Route::get('dtable-struktur-kurikulum', [
                'uses' => 'StrukturKurikulumController@datatable',
                'as' => 'referensi.struktur-kurikulum.datatable'
            ]);

            Route::post('get-detail', [
                'uses' => 'StrukturKurikulumController@show',
                'as' => 'referensi.struktur-kurikulum.show',
            ]);
        });


        // cms sekolah
        Route::group(['namespace' => 'CmsSekolah', 'prefix' => 'cms-sekolah'], function () {
            // Sekolah Binaan
            Route::resource('sekolah-binaan', 'SekolahBinaanController', [
                'as' => 'cms-sekolah'
            ]);

            Route::get('dtable-mkks-sekolah', [
                'uses' => 'SekolahBinaanController@datatableMkks',
                'as' => 'cms-sekolah.sekolah-binaan.datatable-mkks-sekolah'
            ]);

            Route::get('dtable-sekolah-binaan', [
                'uses' => 'SekolahBinaanController@datatable',
                'as' => 'cms-sekolah.sekolah-binaan.datatable'
            ]);

            Route::get('dtable-user', [
                'uses' => 'SekolahBinaanController@datatableUser',
                'as' => 'cms-sekolah.sekolah-binaan.datatable-user'
            ]);

            Route::get('dtable-sarpras', [
                'uses' => 'SekolahBinaanController@datatableSarpras',
                'as' => 'cms-sekolah.sekolah-binaan.datatable-sarpras'
            ]);

            Route::get('sekolah-binaan/{npsn}/show-info-sekolah', [
                'uses' => 'SekolahBinaanController@showSekolah',
                'as' => 'cms-sekolah.sekolah-binaan.show-info-sekolah'
            ]);


            // pengaturan
            Route::resource('pengaturan', 'PengaturanController', [
                'as' => 'cms-sekolah'
            ]);

            Route::get('dtable-pengaturan', [
                'uses' => 'PengaturanController@datatable',
                'as' => 'cms-sekolah.pengaturan.datatable'
            ]);

            // beranda
            Route::resource('beranda', 'BerandaController', [
                'as' => 'cms-sekolah'
            ]);

            Route::get('dtable-beranda', [
                'uses' => 'BerandaController@datatable',
                'as' => 'cms-sekolah.beranda.datatable'
            ]);

            Route::get('dtable-beranda-konten', [
                'uses' => 'BerandaController@datatableKonten',
                'as' => 'cms-sekolah.beranda.datatable-konten'
            ]);

            // program kerja
            Route::resource('program-kerja', 'ProgramKerjaController', [
                'as' => 'cms-sekolah'
            ]);

            Route::get('dtable-program-kerja', [
                'uses' => 'ProgramKerjaController@datatable',
                'as' => 'cms-sekolah.program-kerja.datatable'
            ]);

            // personal
            Route::resource('personal', 'PersonalController', [
                'as' => 'cms-sekolah'
            ]);

            Route::post('get-pengurus', [
                'uses' => 'PersonalController@getPengurus',
                'as' => 'cms-sekolah.personal.get-pengurus'
            ]);

            Route::post('get-mgmp', [
                'uses' => 'PersonalController@getMgmp',
                'as' => 'cms-sekolah.personal.get-mgmp'
            ]);

            Route::get('dtable-personal', [
                'uses' => 'PersonalController@datatable',
                'as' => 'cms-sekolah.personal.datatable'
            ]);
        });


        /* Daftar Sekolah Binaan  */
        Route::group(['namespace' => 'DaftarSekolahBinaan', 'prefix' => 'daftar-sekolah-binaan', 'as' => 'daftar-sekolah-binaan.'], function () {
            Route::get('/', [
                'uses' => 'DaftarSekolahBinaanController@index',
                'as' => 'index'
            ]);

            Route::get('/datatable', [
                'uses' => 'DaftarSekolahBinaanController@datatable',
                'as' => 'datatable'
            ]);
            Route::get('/create', [
                'uses' => 'DaftarSekolahBinaanController@create',
                'as' => 'create'
            ]);
            Route::post('/store', [
                'uses' => 'DaftarSekolahBinaanController@store',
                'as' => 'store'
            ]);
            Route::get('/edit', [
                'uses' => 'DaftarSekolahBinaanController@edit',
                'as' => 'edit'
            ]);
            Route::post('/update', [
                'uses' => 'DaftarSekolahBinaanController@update',
                'as' => 'update'
            ]);
            Route::post('/delete', [
                'uses' => 'DaftarSekolahBinaanController@delete',
                'as' => 'delete'
            ]);
        });
    });
});

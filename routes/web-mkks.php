<?php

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
Route::group(['namespace' => 'MKKS'], function () {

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

    Route::post('ckeditor/store-image', [
        'uses' => 'GlobalController@ckeditorImage',
        'as' => 'global.ckeditor.store-image'
    ]);

    Route::group(['prefix' => 'backsite-mkks', 'as' => 'backsite-mkks.', 'namespace' => 'Backsite', 'middleware' => ['auth']], function () {

        Route::group(['namespace' => 'Konten', 'prefix' => 'konten'], function () {
            // berita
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

            // artikel
            Route::get('dtable-artikel', [
                'uses' => 'ArtikelController@datatable',
                'as' => 'konten.artikel.datatable'
            ]);

            Route::post('artikel/set-moderator', [
                'uses' => 'ArtikelController@moderator',
                'as' => 'konten.artikel.moderator'
            ]);

            Route::get('dtable-artikel-log', [
                'uses' => 'ArtikelController@datatableLog',
                'as' => 'konten.artikel.datatable-log'
            ]);

            Route::post('artikel/set-tayang', [
                'uses' => 'ArtikelController@tayang',
                'as' => 'konten.artikel.tayang'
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


        Route::group(['namespace' => 'Referensi', 'prefix' => 'referensi'], function () {
            Route::resource('ki-kd', 'KiKdController', [
                'as' => 'referensi.ki-kd',
            ]);

            Route::resource('struktur-kurikulum', 'StrukturKurikulumController', [
                'as' => 'referensi.struktur-kurikulum',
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

    });
});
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

    Route::group(['prefix' => 'backsite-mkks', 'as' => 'backsite-mkks.', 'namespace' => 'Backsite', 'middleware' => ['auth']], function () {

        Route::group(['namespace' => 'Konten', 'prefix' => 'konten'], function () {
            Route::resource('berita', 'BeritaController', [
                'as' => 'konten',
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
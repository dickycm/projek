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
    Route::group(['prefix' => 'backsite-mkks', 'as' => 'backsite-mkks', 'namespace' => 'BacksiteMkks', 'middleware' => ['auth']], function () {

        Route::group(['namespace' => 'Referensi', 'prefix' => 'referensi'], function () {

            Route::resource('ki-kd', 'KiKdController', [
                'as' => 'backsite.referensi.ki-kd',
            ]);
            Route::get('dtable-ki-kd', [
                'uses' => 'KiKdController@datatable',
                'as' => 'backsite.referensi.ki-kd.datatable'
            ]);

            Route::resource('struktur-kurikulum', 'StrukturKurikulumController', [
                'as' => 'backsite.referensi.struktur-kurikulum',
            ]);
            Route::get('dtable-struktur-kurikulum', [
                'uses' => 'StrukturKurikulumController@datatable',
                'as' => 'backsite.referensi.struktur-kurikulum.datatable'
            ]);

        });

    });
});
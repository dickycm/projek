<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['namespace' => 'Api'], function () {

    Route::get('summary_point/smk', 'SummaryPointsController@smk')->name('summary.smk');
    Route::get('summary_point/sma', 'SummaryPointsController@sma')->name('summary.sma');
    Route::get('summary_point/smp', 'SummaryPointsController@smp')->name('summary.smp');
    Route::get('summary_point/sd', 'SummaryPointsController@sd')->name('summary.sd');
    Route::get('summary_point/global', 'SummaryPointsController@global')->name('summary.global');

    // Route::get('summary_point/filter/smk', 'SummaryPointsController@filter_smk')->name('summary.filter.smk');
    // Route::get('summary_point/filter/sma', 'SummaryPointsController@filter_sma')->name('summary.filter.sma');
    // Route::get('summary_point/filter/smp', 'SummaryPointsController@filter_smp')->name('summary.filter.smp');
    // Route::get('summary_point/filter/sd', 'SummaryPointsController@filter_sd')->name('summary.filter.sd');
    // Route::get('summary_point/filter/global', 'SummaryPointsController@filter_global')->name('summary.filter.global');

    if (env('RANK_BARU', false)) {
        Route::get('summary_point/filter', 'SummaryPointsController@totalPoint')->name('summary.filter');
    } else {
        Route::get('summary_point/filter/', 'SummaryPointsController@filter')->name('summary.filter');
    }

    Route::get('summary_point/detail/', 'SummaryPointsController@detail')->name('summary.detail');

    Route::resource('summary_point', 'SummaryPointsController');

    // Wilayah
    Route::group(['prefix' => 'wilayah'], function () {
        Route::get('provinsi', 'WilayahController@provinsi');
        Route::get('kota', 'WilayahController@kota');
        Route::get('kecamatan', 'WilayahController@kecamatan');
        Route::get('kelurahan', 'WilayahController@kelurahan');
    });

    // Data
    Route::group(['prefix' => 'data'], function () {
        Route::get('total-user', 'DataController@totalUser');
    });

    // Total poin cms sekolah
    Route::get('total-point', 'SummaryPointsController@totalPoint');
    

});

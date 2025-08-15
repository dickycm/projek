<?php

use App\Http\Controllers\Api\WilayahController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backsite\Content\HomeController;
use App\Http\Controllers\SM\Backsite\Tags\TagsController;
use App\Http\Controllers\SM\Backsite\Content\VideoController;
use App\Http\Controllers\SM\Backsite\Content\BeritaController;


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

Route::redirect('/', '/login');
Auth::routes(['register' => false, 'reset' => false, 'verify' => false,]);
Route::group(['namespace' => 'SM'], function () {
    Route::group(['prefix' => 'backsite-filemanager', 'middleware' => ['auth']], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });

    Route::group(['prefix' => 'backsite', 'as' => 'backsite.', 'namespace' => 'Backsite'], function () {

        // ---------------------------------------------------
        # root backsite
        // ---------------------------------------------------

        // redirect / to /admin/dashboard
        Route::redirect('/', '/backsite/dashboard');

        // Route kabupaten berdasarkan kode provinsi
    Route::get('/wilayah/kota', [WilayahController::class, 'kota']);

    // Dashboard route
    Route::resource('dashboard', 'DashboardController');

        // Route::get('exp  ort/cms', 'DashboardController@exportCms');

        Route::post('export/cms', 'DashboardController@exportCms');

        // Permissions
        Route::resource('permissions', 'PermissionsController');

        // Roles
        Route::resource('roles', 'RolesController');

        // Users
        Route::resource('users', 'UsersController');



        // CKEditor
        Route::post('ckeditor/upload-image', 'DashboardController@upload_image')->name('ckeditor.upload');

        Route::get('slide-domain', 'DashboardController@slide_domain');

        Route::get('domain', 'DashboardController@domain');

        Route::get('log', 'DashboardController@log');

        // ---------------------------------------------------
        # group in group
        // ---------------------------------------------------

        Route::group(
            ['namespace' => 'Profile'],
            function () {

                // profile
                Route::put(
                    'profiles/updateAccount/{id}',
                    'ProfilesController@updateAccount'
                )->name('profiles.updateAccount');
                Route::put(
                    'profiles/updateSecurity/{id}',
                    'ProfilesController@updateSecurity'
                )->name('profiles.updateSecurity');
                Route::put('profiles/uploadPhotoProfile/{id}', 'ProfilesController@uploadPhotoProfile')->name('profiles.uploadPhotoProfile');
                Route::get('profiles/resetPhotoProfile/{id}', 'ProfilesController@resetPhotoProfile')->name('profiles.resetPhotoProfile');
                Route::resource('profiles', 'ProfilesController');
            }
        );

        Route::group(['namespace' => 'Setting'], function () {

            // content points
            Route::resource('content_points', 'ContentPointsController');

            // activity points
            Route::resource('activity_points', 'ActivityPointsController');

            // generate manuals reset
            Route::get('generate/reset/content', 'GenerateManualsController@reset_point_content')->name('generate.reset.content');
            Route::get('generate/reset/comment', 'GenerateManualsController@reset_point_comment')->name('generate.reset.comment');
            Route::get('generate/reset/view', 'GenerateManualsController@reset_point_view')->name('generate.reset.view');
            Route::get('generate/reset/like', 'GenerateManualsController@reset_point_like')->name('generate.reset.like');
            Route::get('generate/reset/dislike', 'GenerateManualsController@reset_point_dislike')->name('generate.reset.dislike');

            Route::get('generate/daily/calculate', 'GenerateManualsController@daily_calculate')->name('generate.daily.calculate');

            Route::get('generate/manual/content', 'GenerateManualsController@manual_content')->name('generate.manual.content');
            Route::get('generate/manual/comment', 'GenerateManualsController@manual_comment')->name('generate.manual.comment');
            Route::get('generate/manual/view', 'GenerateManualsController@manual_view')->name('generate.manual.view');
            Route::get('generate/manual/like', 'GenerateManualsController@manual_like')->name('generate.manual.like');
            Route::get('generate/manual/dislike', 'GenerateManualsController@manual_dislike')->name('generate.manual.dislike');

            Route::resource('generate_manuals', 'GenerateManualsController');
        });

        Route::group(['namespace' => 'Report'], function () {

            // content analysis
            Route::resource('content_analysis', 'ContentAnalysisController');

            // view analysis
            Route::resource('view_analysis', 'ViewAnalysisController');

            // comment analysis
            Route::resource('comment_analysis', 'CommentAnalysisController');

            // like analysis
            Route::resource(
                'like_analysis',
                'LikeAnalysisController'
            );

            // dislike analysis
            Route::resource('dislike_analysis', 'DislikeAnalysisController');

            // point analysis
            Route::resource('point_analysis', 'PointAnalysisController');

            // school credential
            Route::resource('school_credentials', 'SchoolCredentialsController');
        });

        Route::group(['namespace' => 'Rank'], function () {

            // smk - mak
            Route::resource('rank_smk', 'SmkMakController');

            // sma - ma
            Route::resource('rank_sma', 'SmaMaController');

            // smp - mts
            Route::resource('rank_smp', 'SmpMtsController');

            // sd - mi
            Route::resource('rank_sd', 'SdMiController');

            // global
            Route::resource('rank_globals', 'GlobalController');

            // Rank baru
            Route::group(['prefix' => 'rank'], function () {
                Route::get('sd', 'RankController@indexSd')->name('rank.sd');
                Route::get('smp', 'RankController@indexSmp')->name('rank.smp');
                Route::get('sma', 'RankController@indexSma')->name('rank.sma');
                Route::get('smk', 'RankController@indexSmk')->name('rank.smk');
                Route::get('global', 'RankController@indexGlobal')->name('rank.global');
                Route::get('datatable/{jenjang?}', 'RankController@datatable')->where('jenjang', '.*')->name('rank.datatable');
                Route::post('generate-point', 'RankController@generatePoint')->name('rank.generatePoint');
            });
        });

        Route::group(['namespace' => 'Content'], function () {

            // Berita
            Route::get('berita/data', [BeritaController::class, 'data'])->name('berita.data');
            Route::get('berita/index', [BeritaController::class, 'index'])->name('berita.index');
            Route::post('berita/store', [BeritaController::class, 'store'])->name('berita.store');
            Route::post('berita/draf', [BeritaController::class, 'draf'])->name('berita.draf');
            Route::post('berita/edit', [BeritaController::class, 'edit'])->name('berita.edit');
            Route::post('berita/update', [BeritaController::class, 'update'])->name('berita.update');
            Route::post('berita/destroy', [BeritaController::class, 'destroy'])->name('berita.destroy');


            Route::get('berita/domain', [BeritaController::class, 'domain'])->name('berita.domain');
            Route::post('berita/tayang', [BeritaController::class, 'tayang'])->name('berita.tayang');
            Route::post('berita/moderator', [BeritaController::class, 'moderator'])->name('berita.moderator');
            Route::post('berita/kirim', [BeritaController::class, 'kirim'])->name('berita.kirim');


            // Galery
            Route::get('galery/data', 'GaleryController@data')->name('galery.data');
            Route::put('galery/update-moderator', 'GaleryController@update_moderator');
            Route::post('galery/kirim-form', 'GaleryController@kirim_form');
            Route::put('galery/kirim-langsung', 'GaleryController@kirim_langsung');
            Route::get('galery/domain', 'GaleryController@domain');
            Route::resource('galery', 'GaleryController');


            // Galery Detail
            Route::get('galerydetail/data/{slug}', 'GaleryDetailController@data')->name('galerydetail.data');
            Route::get('galerydetail/domain', 'GaleryDetailController@domain');
            Route::put('galerydetail/update-cover', 'GaleryDetailController@update_cover');
            Route::put('galerydetail/update-tayang', 'GaleryDetailController@update_tayang');
            Route::resource('galerydetail', 'GaleryDetailController');

            // Video
            Route::get('video/index', [VideoController::class, 'index'])->name('video.index');
            Route::post('video/store', [VideoController::class, 'store'])->name('video.store');
            Route::post('video/draf', [VideoController::class, 'draf'])->name('video.draf');
            Route::post('video/edit', [VideoController::class, 'edit'])->name('video.edit');
            Route::post('video/update', [VideoController::class, 'update'])->name('video.update');
            Route::post('video/destroy', [VideoController::class, 'destroy'])->name('video.destroy');
            Route::post('video/tayang', [VideoController::class, 'tayang'])->name('video.tayang');
            Route::post('video/moderator', [VideoController::class, 'moderator'])->name('video.moderator');
            Route::post('video/preview', [VideoController::class, 'preview'])->name('video.preview');

            Route::get('video/domain', [VideoController::class, 'domain'])->name('video.domain');
            Route::post('video/kirim', [VideoController::class, 'kirim'])->name('video.kirim');
        });

        /*
        * CMS Sekolah
        */
        Route::group(['prefix' => 'cms-sekolah', 'namespace' => 'CmsSekolah'], function () {

            Route::get('pengaturan', 'PengaturanController@index')->name('pengaturan.index');
            Route::get('pengaturan/data-table', 'PengaturanController@datatable')->name('pengaturan.datatable');

            Route::get('beranda', 'BerandaController@index')->name('beranda.index');
            Route::get('beranda/data-table', 'BerandaController@datatable')->name('beranda.datatable');

            Route::get('profil', 'ProfilController@index')->name('profil.index');
            Route::get('profil/data-table', 'ProfilController@datatable')->name('profil.datatable');

            Route::get('data', 'DataController@index')->name('data.index');
            Route::get('data/data-table', 'DataController@datatable')->name('data.datatable');

            Route::get('informasi', 'InformasiController@index')->name('informasi.index');
            Route::get('informasi/data-table', 'InformasiController@datatable')->name('informasi.datatable');

            Route::get('osis', 'OsisController@index')->name('osis.index');
            Route::get('osis/data-table', 'OsisController@datatable')->name('osis.datatable');

            Route::get('opini', 'OpiniController@index')->name('opini.index');
            Route::get('opini/data-table', 'OpiniController@datatable')->name('opini.datatable');

            Route::get('aplikasi', 'AplikasiController@index')->name('aplikasi.index');
            Route::get('aplikasi/data-table', 'AplikasiController@datatable')->name('aplikasi.datatable');

            Route::get('link', 'LinkController@index')->name('link.index');
            Route::get('link/data-table', 'LinkController@datatable')->name('link.datatable');

            Route::get('tefa', 'TefaController@index')->name('tefa.index');
            Route::get('tefa/data-table', 'TefaController@datatable')->name('tefa.datatable');

            Route::get('total-trafik', 'TotalTrafikController@index')->name('totalTrafik.index');
            Route::get('total-trafik/data-table', 'TotalTrafikController@datatable')->name('totalTrafik.datatable');
        });

        Route::group(['prefix' => 'tag', 'namespace' => 'Tags'], function () {
            Route::get('/', 'TagsController@index')->name('tags.index');
            Route::get('/datatable', 'TagsController@datatable')->name('tags.datatable');
            Route::get('/datatable-preview', 'TagsController@datatablePreview')->name('tags.datatable_preview');
            Route::get('/edit', 'TagsController@edit')->name('tags.edit');
            Route::post('/store', 'TagsController@store')->name('tags.store');
            Route::put('/update/{id}', 'TagsController@update')->name('tags.update');
            Route::delete('/destroy/{id}', 'TagsController@destroy')->name('tags.destroy');

        });
    });
});

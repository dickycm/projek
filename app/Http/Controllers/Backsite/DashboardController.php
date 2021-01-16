<?php

namespace App\Http\Controllers\Backsite;

use App\Http\Controllers\Controller;

use App\User;
use App\Models\Report\MUser;
use App\Models\Report\MDomain;

use App\Models\Report\LogPoints;
use App\Models\Report\LogPointViews;
use App\Models\Report\LogPointComments;
use App\Models\Report\LogPointLikes;
use App\Models\Report\LogPointDislikes;

use App\Models\Report\LogKomentar;
use App\Models\Report\LogKonten;
use App\Models\Report\LogLikeDislike;
use App\Models\Report\LogViewer;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Gate;
use File;
use Excel;
use Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // content - fix
        // $log_points = LogPoints::orderBy('last_check_date', 'ASC')->get();
        // // $log_points = LogPoints::where('id', 5)->get();
        // foreach ($log_points as $key => $value) {
        //     // get domain to set calculate points
        //     $log_konten = LogKonten::where('dibuat_tgl', '>', '2021-01-15 22:00:00')
        //                             ->where('domain_id', '5')
        //                             ->get();

        //     rubah semua table log menggunakan domain id
        //     perhatikan filter yang terjadi pada api

        //     dd($log_konten);

        //     // validation
        //     if(isset($log_konten)){
        //         echo $log_konten['ada'].' ';
        //     }

            // $log_konten = LogKonten::where('dibuat_tgl', '>', '2021-01-15 22:00:00')->get();
            // foreach ($variable as $key => $value) {
            //     # code...
            // }
            // if(count($log_konten)){
            //     $get_user = MUser::where('domain_id', $log_konten['domain_id'])->first();
            //     $get_point = LogPoints::where('m_user_id', $get_user['id'])->first();

            //     dd($get_point);
            // }
        // }

        // dd('done');

        // clear point
        // $log_points = LogPointViews::all();

        // foreach ($log_points as $key => $value) {
        //     $log_points = LogPointViews::find($value['id']);
        //     $log_points->point = 0;
        //     $log_points->last_check_date = date('Y-m-d h:i:s');
        //     $log_points->save();
        // }

        // dd('clear done for views');

        // for content
        // $get_log_konten = LogKonten::all();

        // foreach ($get_log_konten as $key => $item_konten) {
        //     $get_domain = MDomain::where('id', $item_konten['domain_id'])->first();
        //     $get_user = MUser::where('domain_id', $get_domain['id'])->first();
        //     $get_point = LogPoints::where('m_user_id', $get_user['id'])->first();

        //     $log_points = LogPoints::find($get_point['id']);
        //     $log_points->point = $get_point['point'] + 10;
        //     $log_points->last_check_date = date('Y-m-d h:i:s');
        //     $log_points->save();
        // }

        // dd('content done');

        // for comment
        // $get_log_komentar = LogKomentar::all();

        // foreach ($get_log_komentar as $key => $item_konten) {
        //     $get_domain = MDomain::where('id', $item_konten['domain_id'])->first();
        //     $get_user = MUser::where('domain_id', $get_domain['id'])->first();

        //     $get_point = LogPoints::where('m_user_id', $get_user['id'])->first();
        //     $get_point_comment = LogPointComments::where('m_user_id', $get_user['id'])->first();

        //     if($item_konten){

        //     }else{

        //     }

        //     $log_points = LogPoints::find($get_point['id']);
        //     $log_points->point = $get_point['point'] + 10;
        //     $log_points->last_check_date = date('Y-m-d h:i:s');
        //     $log_points->save();

        //     $log_point_comments = LogPointComments::find($get_point_comment['id']);
        //     $log_point_comments->point = $get_point_comment['point'] + 10;
        //     $log_point_comments->last_check_date = date('Y-m-d h:i:s');
        //     $log_point_comments->save();
        // }

        // dd('comment done');

        // for like & dislikes
        // $get_log_like_dislike = LogLikeDislike::all();

        // foreach ($get_log_like_dislike as $key => $item_konten) {
        //     $get_domain = MDomain::where('id', $item_konten['domain_id'])->first();
        //     $get_user = MUser::where('domain_id', $get_domain['id'])->first();
        //     $get_point = LogPoints::where('m_user_id', $get_user['id'])->first();

        //     if($item_konten['status'] == 1){
        //         $get_point_like_dislike = LogPointLikes::where('m_user_id', $get_user['id'])->first();
        //     }else{
        //         $get_point_like_dislike = LogPointDislikes::where('m_user_id', $get_user['id'])->first();
        //     }

        //     $log_points = LogPoints::find($get_point['id']);
        //     if($item_konten['status'] == 1){
        //         $log_points->point = $get_point['point'] + 5;
        //     }else{
        //         $log_points->point = $get_point['point'] + 2;
        //     }
        //     $log_points->last_check_date = date('Y-m-d h:i:s');
        //     $log_points->save();

        //     if($item_konten['status'] == 1){
        //         $log_point_like_dislikes = LogPointLikes::find($get_point_like_dislike['id']);
        //         $log_point_like_dislikes->point = $get_point_like_dislike['point'] + 5;
        //     }else{
        //         $log_point_like_dislikes = LogPointDislikes::find($get_point_like_dislike['id']);
        //         $log_point_like_dislikes->point = $get_point_like_dislike['point'] + 2;
        //     }
        //     $log_point_like_dislikes->last_check_date = date('Y-m-d h:i:s');
        //     $log_point_like_dislikes->save();
        // }

        // dd('like & dislikes done');

        // for views
        // $get_log_komentar = LogKomentar::all();

        // foreach ($get_log_komentar as $key => $item_konten) {
        //     $get_domain = MDomain::where('id', $item_konten['domain_id'])->first();
        //     $get_user = MUser::where('domain_id', $get_domain['id'])->first();
        //     $get_point = LogPoints::where('m_user_id', $get_user['id'])->first();
        //     $get_point_view = LogPointViews::where('m_user_id', $get_user['id'])->first();

        //     $log_points = LogPoints::find($get_point['id']);
        //     $log_points->point = $get_point['point'] + 10;
        //     $log_points->last_check_date = date('Y-m-d h:i:s');
        //     $log_points->save();

        //     $log_point_views = LogPointViews::find($get_point_view['id']);
        //     $log_point_views->point = $get_point_view['point'] + 30;
        //     $log_point_views->last_check_date = date('Y-m-d h:i:s');
        //     $log_point_views->save();
        // }

        // dd('views done');

        return view('pages.backsite.dashboard.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return abort(404);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return abort(404);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        return abort(404);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return abort(404);
    }
}

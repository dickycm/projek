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

        // $domain = MDomain::all();
        
        // foreach ($domain as $key => $value) {
        //     $set_user = MUser::where('domain_id', $value['id'])->first();

        //     $log_points = new LogPointDislikes;
        //     $log_points->m_user_id = $set_user['id'];
        //     $log_points->point = 0;
        //     $log_points->last_check_date = date('Y-m-d h:i:s');
        //     $log_points->save();
        // }

        // dd('done comment');

        // $get_log_komentar = LogKomentar::all();
        // $get_log_like_dislike = LogLikeDislike::all();
        // $get_log_viewer = LogViewer::all();

        // dd($get_log_viewer);

        // foreach ($get_log_komentar as $key => $item_komentar) {
        //     $get_domain = MDomain::where('id', $item_komentar['domain_id'])->first();
        //     $get_user = MUser::where('domain_id', $get_domain['id'])->first();
        //     $get_point = LogPoints::where('m_user_id', $get_user['id'])->first();

        //     $log_points = LogPoints::find($get_point['id']);
        //     $log_points->point = $get_point['point'] + 10;
        //     $log_points->last_check_date = date('Y-m-d h:i:s');
        //     $log_points->save();
        // }

        // foreach ($get_log_like_dislike as $key => $item_like_dislike) {
        //     $get_domain = MDomain::where('id', $item_like_dislike['domain_id'])->first();
        //     $get_user = MUser::where('domain_id', $get_domain['id'])->first();
        //     $get_point = LogPoints::where('m_user_id', $get_user['id'])->first();

        //     $log_points = LogPoints::find($get_point['id']);
        //     if($item_like_dislike['status'] != 1){
        //         $log_points->point = $get_point['point'] + 2;
        //     }else{
        //         $log_points->point = $get_point['point'] + 5;
        //     }
        //     $log_points->last_check_date = date('Y-m-d h:i:s');
        //     $log_points->save();
        // }

        // foreach ($get_log_viewer as $key => $item_view) {
        //     $get_domain = MDomain::where('id', $item_view['domain_id'])->first();
        //     $get_user = MUser::where('domain_id', $get_domain['id'])->first();
        //     $get_point = LogPoints::where('m_user_id', $get_user['id'])->first();

        //     $log_points = LogPoints::find($get_point['id']);
        //     $log_points->point = $get_point['point'] + 1;
        //     $log_points->last_check_date = date('Y-m-d h:i:s');
        //     $log_points->save();
        // }

        // dd('process done');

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

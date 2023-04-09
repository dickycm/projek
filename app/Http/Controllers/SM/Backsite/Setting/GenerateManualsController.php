<?php

namespace App\Http\Controllers\SM\Backsite\Setting;

use App\Http\Controllers\Controller;

use App\User;
use App\Models\Report\MUser;
use App\Models\Report\MDomain;

use App\Models\Setting\ActivityPoints;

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

class GenerateManualsController extends Controller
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
        return view('pages.backsite.setting.generate-manuals.index');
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


    // custom

    // reset point
    public function reset_point_content()
    {
        // clear point
        $log_points = LogPoints::whereNotNull('last_check_date')->get();

        foreach ($log_points as $key => $value) {
            $log_points = LogPoints::find($value['id']);
            $log_points->point = 0;
            $log_points->last_check_date = date('Y-m-d h:i:s');
            $log_points->save();
        }

        alert()->success('Success Message','Reset point content has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    public function reset_point_comment()
    {
        // clear point
        $log_points = LogPointComments::whereNotNull('last_check_date')->get();

        foreach ($log_points as $key => $value) {
            $log_points = LogPointComments::find($value['id']);
            $log_points->point = 0;
            $log_points->last_check_date = date('Y-m-d h:i:s');
            $log_points->save();
        }

        alert()->success('Success Message','Reset point comment has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    public function reset_point_view()
    {
        // clear point
        $log_points = LogPointViews::whereNotNull('last_check_date')->get();

        foreach ($log_points as $key => $value) {
            $log_points = LogPointViews::find($value['id']);
            $log_points->point = 0;
            $log_points->last_check_date = date('Y-m-d h:i:s');
            $log_points->save();
        }

        alert()->success('Success Message','Reset point view has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    public function reset_point_like()
    {
        // clear point
        $log_points = LogPointLikes::whereNotNull('last_check_date')->get();

        foreach ($log_points as $key => $value) {
            $log_points = LogPointLikes::find($value['id']);
            $log_points->point = 0;
            $log_points->last_check_date = date('Y-m-d h:i:s');
            $log_points->save();
        }

        alert()->success('Success Message','Reset point like has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    public function reset_point_dislikes()
    {
        // clear point
        $log_points = LogPointDislikes::whereNotNull('last_check_date')->get();

        foreach ($log_points as $key => $value) {
            $log_points = LogPointDislikes::find($value['id']);
            $log_points->point = 0;
            $log_points->last_check_date = date('Y-m-d h:i:s');
            $log_points->save();
        }

        alert()->success('Success Message','Reset point dislike has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    // daily calculate point - pengurangan point
    public function daily_calculate(){
        // pengurangan points
        $log_konten = DB::select("SELECT * FROM log_konten WHERE dibuat_tgl > NOW() - INTERVAL '61 DAYS' ORDER BY dibuat_tgl ASC");

        foreach ($log_konten as $key => $value) {

            // first day validations
            if(strtotime(substr($value->dibuat_tgl, 0, 10)) != strtotime(date('Y-m-d'))){
                // validation check date
                $now = time();
                $date_content = strtotime($value->dibuat_tgl);
                $datediff = $now - $date_content;
                $days = round($datediff / (60 * 60 * 24));

                // get id points
                $log_points = LogPoints::where('domain_id', $value->domain_id)->whereNotNull('last_check_date')->first();

                // validation not to be min value
                if($log_points['point'] > 0){
                // update points to minus
                    $data = LogPoints::find($log_points['id']);
                    if($days < 31){
                        $data->point = $log_points['point'] - 2;
                    }else if($days > 30){
                        $data->point = $log_points['point'] - 1;
                    }
                    $data->save();
                }
            }

        }

        alert()->success('Success Message','Daily calculate content point has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    // calculate point
    public function manual_content(){
        // content - fix
        $log_points = LogPoints::orderBy('last_check_date', 'asc')->whereNotNull('last_check_date')->get();

        foreach ($log_points as $key => $value) {
            // get domain to set calculate points
            // $log_konten = LogKonten::where('dibuat_tgl', '>', '2021-01-17 00:00:00')
                                    // ->where('domain_id', 5)
            $log_konten = LogKonten::where('dibuat_tgl', '>', $value['last_check_date'])
                                    ->where('domain_id', $value['domain_id'])
                                    ->orderBy('dibuat_tgl', 'asc')
                                    ->get();

            if(count($log_konten)){
                $get_last_point = $value['point'];
                $get_total_content = count($log_konten);
                $sum_total_content = $get_total_content * 100;

                $data = LogPoints::find($value['id']);
                $data->point = $get_last_point + $sum_total_content;
                $data->last_check_date = date('Y-m-d h:i:s');
                $data->save();
            }
        }

        alert()->success('Success Message','Manual generate point content point has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    public function manual_comment(){
        // comment - fix
        $activity_point = ActivityPoints::where('id', 4)->first()['point'];
        $log_point_comments = LogPointComments::orderBy('last_check_date', 'asc')->whereNotNull('last_check_date')->get();
        foreach ($log_point_comments as $key => $value) {
            // get domain to set calculate points
            // $log_konten = LogKomentar::where('dibuat_tgl', '>', '2021-01-17 00:00:00')
                                    // ->where('domain_id', 5)
            $log_konten = LogKomentar::where('dibuat_tgl', '>', $value['last_check_date'])
                                    ->where('domain_id', $value['domain_id'])
                                    ->orderBy('dibuat_tgl', 'asc')
                                    ->get();

            if(count($log_konten)){
                $get_last_point = $value['point'];
                $get_total_content = count($log_konten);
                $sum_total_content = $get_total_content * $activity_point;

                $data = LogPointComments::find($value['id']);
                $data->point = $get_last_point + $sum_total_content;
                $data->last_check_date = date('Y-m-d h:i:s');
                $data->save();
            }
        }

        alert()->success('Success Message','Manual generate point comment point has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    public function manual_view(){
        // views - fix
        $activity_point = ActivityPoints::where('id', 2)->first()['point'];
        $log_point_views = LogPointViews::orderBy('last_check_date', 'asc')->whereNotNull('last_check_date')->get();
        foreach ($log_point_views as $key => $value) {
            // get domain to set calculate points
            // $log_konten = LogViewer::where('dibuat_tgl', '>', '2021-01-17 00:00:00')
                                    // ->where('domain_id', 5)
            $log_konten = LogViewer::where('dibuat_tgl', '>', $value['last_check_date'])
                                    ->where('domain_id', $value['domain_id'])
                                    ->orderBy('dibuat_tgl', 'asc')
                                    ->get();

            if(count($log_konten)){
                $get_last_point = $value['point'];
                $get_total_content = count($log_konten);
                $sum_total_content = $get_total_content * $activity_point;

                $data = LogPointViews::find($value['id']);
                $data->point = $get_last_point + $sum_total_content;
                $data->last_check_date = date('Y-m-d h:i:s');
                $data->save();
            }
        }

        alert()->success('Success Message','Manual generate point view point has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    public function manual_like(){
        // like - fix
        $activity_point = ActivityPoints::where('id', 5)->first()['point'];
        $log_point_likes = LogPointLikes::orderBy('last_check_date', 'asc')->whereNotNull('last_check_date')->get();
        foreach ($log_point_likes as $key => $value) {
            // get domain to set calculate points
            // $log_konten = LogLikeDislike::where('dibuat_tgl', '>', '2021-01-17 00:00:00')
                                    // ->where('domain_id', 5)
            $log_konten = LogLikeDislike::where('dibuat_tgl', '>', $value['last_check_date'])
                                    ->where('domain_id', $value['domain_id'])
                                    ->where('status', 1)
                                    ->orderBy('dibuat_tgl', 'asc')
                                    ->get();

            if(count($log_konten)){
                $get_last_point = $value['point'];
                $get_total_content = count($log_konten);
                $sum_total_content = $get_total_content * $activity_point;

                $data = LogPointLikes::find($value['id']);
                $data->point = $get_last_point + $sum_total_content;
                $data->last_check_date = date('Y-m-d h:i:s');
                $data->save();
            }
        }

        alert()->success('Success Message','Manual generate point like point has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

    public function manual_dislike(){
        // dislike - fix
        $activity_point = ActivityPoints::where('id', 6)->first()['point'];
        $log_point_dislikes = LogPointDislikes::orderBy('last_check_date', 'asc')->whereNotNull('last_check_date')->get();
        foreach ($log_point_dislikes as $key => $value) {
            // get domain to set calculate points
            // $log_konten = LogLikeDislike::where('dibuat_tgl', '>', '2021-01-17 00:00:00')
                                    // ->where('domain_id', 5)
            $log_konten = LogLikeDislike::where('dibuat_tgl', '>', $value['last_check_date'])
                                    ->where('domain_id', $value['domain_id'])
                                    ->where('status', 0)
                                    ->orderBy('dibuat_tgl', 'asc')
                                    ->get();

            if(count($log_konten)){
                $get_last_point = $value['point'];
                $get_total_content = count($log_konten);
                $sum_total_content = $get_total_content * $activity_point;

                $data = LogPointDislikes::find($value['id']);
                $data->point = $get_last_point + $sum_total_content;
                $data->last_check_date = date('Y-m-d h:i:s');
                $data->save();
            }
        }

        alert()->success('Success Message','Manual generate point dislike point has been success');
        return redirect()->route('backsite.generate_manuals.index');
    }

}

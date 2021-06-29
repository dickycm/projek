<?php

namespace App\Http\Controllers\Backsite;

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
use App\Models\Content\Slide;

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


    public function slide(Request $request){
        DB::table('slide')->delete();

        Slide::insert(['website' =>  $request->website]);

        return response()->json(true);
    }

    public function slide_domain(Request $request){
        $data = Slide::select('*')->first();
        return response()->json($data);
    }

    public function slide_view(Request $request){
        return file_get_contents('http://127.0.0.1:8001/api/publik/v1/cms/center/domain?per_page=60&status='.$request->status.'&website='.$request->website.'');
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

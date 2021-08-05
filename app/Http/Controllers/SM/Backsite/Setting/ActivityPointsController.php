<?php

namespace App\Http\Controllers\SM\Backsite\Setting;

use App\Http\Controllers\Controller;

use App\Http\Requests\Setting\activityPoints\UpdateActivityPointRequest;

use App\Models\Setting\ActivityPoints;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Gate;
use File;
use Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ActivityPointsController extends Controller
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
        abort_if(Gate::denies('activity_point_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $activity_points = ActivityPoints::paginate(100);

        return view('pages.backsite.setting.activity-points.index', compact('activity_points'));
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
    public function show(ActivityPoints $activity_point)
    {
        abort_if(Gate::denies('activity_point_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('pages.backsite.setting.activity-points.show', compact('activity_point'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(ActivityPoints $activity_point)
    {
        abort_if(Gate::denies('activity_point_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('pages.backsite.setting.activity-points.edit', compact('activity_point'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateActivityPointRequest $request, ActivityPoints $activity_point)
    {
        $activity_point->update($request->all());

        alert()->success('Success Message','Update data has been success');
        return redirect()->route('backsite.activity_points.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ActivityPoints $activity_point)
    {
        return abort(404);
    }
}

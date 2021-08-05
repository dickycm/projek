<?php

namespace App\Http\Controllers\SM\Backsite\Setting;

use App\Http\Controllers\Controller;

use App\Http\Requests\Setting\contentPoints\UpdateContentPointRequest;

use App\Models\Setting\ContentPoints;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Gate;
use File;
use Excel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ContentPointsController extends Controller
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
        abort_if(Gate::denies('content_point_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $content_points = ContentPoints::paginate(100);

        return view('pages.backsite.setting.content-points.index', compact('content_points'));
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
    public function show(ContentPoints $content_point)
    {
        abort_if(Gate::denies('content_point_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('pages.backsite.setting.content-points.show', compact('content_point'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(ContentPoints $content_point)
    {
        abort_if(Gate::denies('content_point_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('pages.backsite.setting.content-points.edit', compact('content_point'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateContentPointRequest $request, ContentPoints $content_point)
    {
        $content_point->update($request->all());

        alert()->success('Success Message','Update data has been success');
        return redirect()->route('backsite.content_points.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ContentPoints $content_point)
    {
        return abort(404);
    }
}

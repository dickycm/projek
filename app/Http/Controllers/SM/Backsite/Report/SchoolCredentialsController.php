<?php

namespace App\Http\Controllers\SM\Backsite\Report;

use App\Http\Controllers\Controller;

use App\Models\Report\MUser;
use App\Models\Report\MDomain;
use App\Models\Report\LogPoints;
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
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SchoolCredentialsController extends Controller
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
        abort_if(Gate::denies('school_credential_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $m_domain = MDomain::whereHas('m_user', function ($query) { return $query->where('group_code', '=', 'NI'); })->orderBy('dibuat_tgl', 'desc')->paginate(100);

        return view('pages.backsite.report.school-credential.index', compact('m_domain'));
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
    public function show(MDomain $m_domain)
    {
        abort_if(Gate::denies('school_credential_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('pages.backsite.report.school-credential.show', compact('m_domain'));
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

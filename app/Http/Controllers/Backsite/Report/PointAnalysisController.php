<?php

namespace App\Http\Controllers\Backsite\Report;

use App\Http\Controllers\Controller;

use App\User;
use App\Models\Report\MUser;
use App\Models\Report\MDomain;
use App\Models\Report\KustomKonten;
use App\Models\Report\Menu;

use App\Models\Report\LogPoints;
use App\Models\Report\LogPointViews;
use App\Models\Report\LogPointComments;
use App\Models\Report\LogPointLikes;
use App\Models\Report\LogPointDislikes;

use App\Models\Report\LogKomentar;
use App\Models\Report\LogKonten;
use App\Models\Report\LogLikeDislike;
use App\Models\Report\LogViewer;

use App\Models\Content\Agenda;
use App\Models\Content\Berita;
use App\Models\Content\Ekstrakurikuler;
use App\Models\Content\GaleriAlbum;
use App\Models\Content\GaleriDetail;
use App\Models\Content\Jurusan;
use App\Models\Content\Kepsek;
use App\Models\Content\KostumKonten;
use App\Models\Content\Opini;
use App\Models\Content\OsisKegiatan;
use App\Models\Content\OsisPengurus;
use App\Models\Content\OsisTentang;
use App\Models\Content\Pengumuman;
use App\Models\Content\Prestasi;
use App\Models\Content\Sarpras;
use App\Models\Content\SarprasPrasarana;
use App\Models\Content\SlideAlbum;
use App\Models\Content\SlideDetail;
use App\Models\Content\TefaFasilitasAlbum;
use App\Models\Content\TefaFasilitasDetail;
use App\Models\Content\TefaGuru;
use App\Models\Content\TefaJadwal;
use App\Models\Content\TefaJobSheet;
use App\Models\Content\TefaKompetensiKeahlian;
use App\Models\Content\TefaMitra;
use App\Models\Content\TefaProdukAlbum;
use App\Models\Content\TefaProdukDetail;
use App\Models\Content\TefaSertifikasi;
use App\Models\Content\TentangSekolah;
use App\Models\Content\Unduhan;
use App\Models\Content\Video;
use App\Models\Content\VisiMisi;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Gate;
use File;
use Excel;
use Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PointAnalysisController extends Controller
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
        // abort_if(Gate::denies('smk_mak_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $m_domain = MDomain::whereHas('m_user', function ($query) { return $query->where('group_code', '=', 'NI'); })->orderBy('id', 'desc')->paginate(100);
        // $m_user = MUser::paginate(100);

        return view('pages.backsite.report.point-analysis.index', compact('m_domain'));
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

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\User;
use App\Models\Report\MUser;
use App\Models\Report\MDomain;
use App\Models\Report\LogPoints;
use App\Models\Report\LogKomentar;
use App\Models\Report\LogKonten;
use App\Models\Report\LogLikeDislike;
use App\Models\Report\LogViewer;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Gate;
use File;
use Excel;
use Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SummaryPointsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $log_points = DB::table('log_points')
            ->select(
                'm_domain.npsn AS npsn',
                'm_user.nama AS name',

                'log_points.point AS point',
                'log_point_comments.point AS point_comment',
                'log_point_views.point AS point_view',
                'log_point_likes.point AS point_like',
                'log_point_dislikes.point AS point_dislike',

                'm_domain.id AS id_domain',
                'm_domain.negara AS negara',
                'm_domain.provinsi AS provinsi',
                'm_domain.kab_kota AS kab_kota',
                'm_domain.kecamatan AS kecamatan',
                'm_domain.desa_kel AS desa_kel',
                'm_domain.jenjang AS jenjang',
                'm_domain.jenis_institusi AS status',
                'm_domain.domain'
            )
            ->leftJoin('m_domain', 'log_points.domain_id', 'm_domain.id')
            ->leftJoin('m_user', 'm_domain.id', 'm_user.domain_id')
            ->leftJoin('log_point_comments', 'm_domain.id', 'log_point_comments.domain_id')
            ->leftJoin('log_point_views', 'm_domain.id', 'log_point_views.domain_id')
            ->leftJoin('log_point_likes', 'm_domain.id', 'log_point_likes.domain_id')
            ->leftJoin('log_point_dislikes', 'm_domain.id', 'log_point_dislikes.domain_id')
            ->where('m_user.group_code', '=', 'NI')
            ->whereNotNull('log_points.last_check_date')
            ->whereNotNull('log_point_comments.last_check_date')
            ->whereNotNull('log_point_views.last_check_date')
            ->whereNotNull('log_point_likes.last_check_date')
            ->whereNotNull('log_point_dislikes.last_check_date')
            // ->orderBy('log_points.point', 'desc')
            ->get();

        return $log_points;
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
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return abort(404);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return abort(404);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        return abort(404);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return abort(404);
    }

    // custom
    public function smk()
    {
        return abort(404);
    }

    public function sma()
    {
        return abort(404);
    }

    public function smp()
    {
        return abort(404);
    }

    public function sd()
    {
        return abort(404);
    }

    public function global()
    {
        return abort(404);
    }

    // custom filter
    public function filter(Request $request)
    {
        $get_jenjang = isset($request->jenjang) ? $request->jenjang : '';
        $get_status = isset($request->status) ? $request->status : '';
        $get_negara = isset($request->negara) ? $request->negara : '';
        $get_provinsi = isset($request->provinsi) ? $request->provinsi : '';
        $get_kabupaten = isset($request->kabupaten) ? $request->kabupaten : '';
        $get_kecamatan = isset($request->kecamatan) ? $request->kecamatan : '';

        if ($get_jenjang != '') {

            if ($get_status != '' || $get_negara != '' || $get_provinsi != '' || $get_kabupaten != '' || $get_kecamatan != '') {

                $log_points = DB::table('log_points')
                    ->select(
                        'm_user.npsn AS npsn',
                        'm_user.nama AS name',

                        'log_points.point AS point',
                        'log_point_comments.point AS point_comment',
                        'log_point_views.point AS point_view',
                        'log_point_likes.point AS point_like',
                        'log_point_dislikes.point AS point_dislike',

                        'm_domain.id AS id_domain',
                        'm_domain.negara AS negara',
                        'm_domain.provinsi AS provinsi',
                        'm_domain.kab_kota AS kab_kota',
                        'm_domain.kecamatan AS kecamatan',
                        'm_domain.desa_kel AS desa_kel',
                        'm_domain.jenjang AS jenjang',
                        'm_domain.jenis_institusi AS status', 'm_domain.domain')
                    ->leftJoin('m_domain', 'log_points.domain_id', 'm_domain.id')
                    ->leftJoin('m_user', 'm_domain.id', 'm_user.domain_id')
                    ->leftJoin('log_point_comments', 'm_domain.id', 'log_point_comments.domain_id')
                    ->leftJoin('log_point_views', 'm_domain.id', 'log_point_views.domain_id')
                    ->leftJoin('log_point_likes', 'm_domain.id', 'log_point_likes.domain_id')
                    ->leftJoin('log_point_dislikes', 'm_domain.id', 'log_point_dislikes.domain_id')
                    ->where('m_domain.jenjang', 'ilike', '%' . $get_jenjang . '%')
                    ->where('m_domain.jenis_institusi', 'ilike', '%' . $get_status . '%')
                    ->where('m_domain.negara', 'ilike', '%' . $get_negara . '%')
                    ->where('m_domain.provinsi', 'ilike', '%' . $get_provinsi . '%')
                    ->where('m_domain.kab_kota', 'ilike', '%' . $get_kabupaten . '%')
                    ->where('m_domain.kecamatan', 'ilike', '%' . $get_kecamatan . '%')
                    ->where('m_user.group_code', '=', 'NI')
                    ->whereNotNull('log_points.last_check_date')
                    ->whereNotNull('log_point_comments.last_check_date')
                    ->whereNotNull('log_point_views.last_check_date')
                    ->whereNotNull('log_point_likes.last_check_date')
                    ->whereNotNull('log_point_dislikes.last_check_date')
                    ->orderBy('log_points.point', 'desc')
                    ->get();

            } else {

                $log_points = DB::table('log_points')
                    ->select(
                        'm_user.npsn AS npsn',
                        'm_user.nama AS name',

                        'log_points.point AS point',
                        'log_point_comments.point AS point_comment',
                        'log_point_views.point AS point_view',
                        'log_point_likes.point AS point_like',
                        'log_point_dislikes.point AS point_dislike',

                        'm_domain.id AS id_domain',
                        'm_domain.negara AS negara',
                        'm_domain.provinsi AS provinsi',
                        'm_domain.kab_kota AS kab_kota',
                        'm_domain.kecamatan AS kecamatan',
                        'm_domain.desa_kel AS desa_kel',
                        'm_domain.jenjang AS jenjang',
                        'm_domain.jenis_institusi AS status', 'm_domain.domain')
                    ->leftJoin('m_domain', 'log_points.domain_id', 'm_domain.id')
                    ->leftJoin('m_user', 'm_domain.id', 'm_user.domain_id')
                    ->leftJoin('log_point_comments', 'm_domain.id', 'log_point_comments.domain_id')
                    ->leftJoin('log_point_views', 'm_domain.id', 'log_point_views.domain_id')
                    ->leftJoin('log_point_likes', 'm_domain.id', 'log_point_likes.domain_id')
                    ->leftJoin('log_point_dislikes', 'm_domain.id', 'log_point_dislikes.domain_id')
                    ->where('m_domain.jenjang', 'ilike', '%' . $get_jenjang . '%')
                    ->where('m_user.group_code', '=', 'NI')
                    ->whereNotNull('log_points.last_check_date')
                    ->whereNotNull('log_point_comments.last_check_date')
                    ->whereNotNull('log_point_views.last_check_date')
                    ->whereNotNull('log_point_likes.last_check_date')
                    ->whereNotNull('log_point_dislikes.last_check_date')
                    ->orderBy('log_points.point', 'desc')
                    ->get();
            }


        } else {

            $log_points = DB::table('log_points')
                ->select(
                    'm_domain.npsn AS npsn',
                    'm_user.nama AS name',

                    'log_points.point AS point',
                    'log_point_comments.point AS point_comment',
                    'log_point_views.point AS point_view',
                    'log_point_likes.point AS point_like',
                    'log_point_dislikes.point AS point_dislike',

                    'm_domain.id AS id_domain',
                    'm_domain.negara AS negara',
                    'm_domain.provinsi AS provinsi',
                    'm_domain.kab_kota AS kab_kota',
                    'm_domain.kecamatan AS kecamatan',
                    'm_domain.desa_kel AS desa_kel',
                    'm_domain.jenjang AS jenjang',
                    'm_domain.jenis_institusi AS status',
                    'm_domain.domain'
                )
                ->leftJoin('m_domain', 'log_points.domain_id', 'm_domain.id')
                ->leftJoin('m_user', 'm_domain.id', 'm_user.domain_id')
                ->leftJoin('log_point_comments', 'm_domain.id', 'log_point_comments.domain_id')
                ->leftJoin('log_point_views', 'm_domain.id', 'log_point_views.domain_id')
                ->leftJoin('log_point_likes', 'm_domain.id', 'log_point_likes.domain_id')
                ->leftJoin('log_point_dislikes', 'm_domain.id', 'log_point_dislikes.domain_id')
                ->where('m_user.group_code', '=', 'NI')
                ->whereNotNull('log_points.last_check_date')
                ->whereNotNull('log_point_comments.last_check_date')
                ->whereNotNull('log_point_views.last_check_date')
                ->whereNotNull('log_point_likes.last_check_date')
                ->whereNotNull('log_point_dislikes.last_check_date')
                // ->orderBy('log_points.point', 'desc')
                ->get();
        }

        return $log_points;
    }

    // detail for get wilayah
    public function detail(Request $request)
    {
        $data = DB::table('m_domain')
            ->select(
                'm_domain.id AS id_domain',
                'm_domain.negara AS negara',
                'm_domain.provinsi AS provinsi',
                'm_domain.kab_kota AS kab_kota',
                'm_domain.kecamatan AS kecamatan',
                'm_domain.desa_kel AS desa_kel',
                'm_domain.jenjang AS jenjang',
                'm_domain.jenis_institusi AS status',
                'm_domain.domain'
            )
            ->where('id', $request->id)
            ->get();

        return $data;
    }


    // Total point
    public function totalPoint(Request $request)
    {
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        if ($request->has('start_date')) {
            $startDate = Carbon::parse($request->start_date);
        }
        if ($request->has('end_date')) {
            $endDate = Carbon::parse($request->end_date);
        }

        $data = MDomain::select([
            'm_domain.id AS id_domain',
            'm_domain.npsn',
            'm_domain.negara',
            'm_domain.provinsi',
            'm_domain.kab_kota',
            'm_domain.kecamatan',
            'm_domain.desa_kel',
            'm_domain.jenjang',
            'm_domain.jenis_institusi AS status',
            'm_domain.domain',
            'm_user.nama AS name'
        ])
            ->join('m_user', 'm_user.domain_id', 'm_domain.id')
            ->where('m_user.group_code', 'NI')
            ->withCount([
                'log_points as point' => function ($q) use ($startDate, $endDate) {
                    $q->select(DB::raw('SUM(point)'));
                    $q->whereNull('last_check_date');
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                },
                'log_point_views as point_view' => function ($q) use ($startDate, $endDate) {
                    $q->select(DB::raw('SUM(point)'));
                    $q->whereNull('last_check_date');
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                },
                'log_point_likes as point_like' => function ($q) use ($startDate, $endDate) {
                    $q->select(DB::raw('SUM(point)'));
                    $q->whereNull('last_check_date');
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                },
                'log_point_dislikes as point_dislike' => function ($q) use ($startDate, $endDate) {
                    $q->select(DB::raw('SUM(point)'));
                    $q->whereNull('last_check_date');
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                },
                'log_point_comments as point_comment' => function ($q) use ($startDate, $endDate) {
                    $q->select(DB::raw('SUM(point)'));
                    $q->whereNull('last_check_date');
                    $q->whereBetween('created_at', [$startDate, $endDate]);
                },
            ])
        ->orderBy('point', 'desc')
        ->orderBy('point_view', 'desc')
        ->orderBy('point_like', 'desc')
        ->orderBy('point_dislike', 'desc')
        ->orderBy('point_comment', 'desc');

        if ($request->has('jenjang')) {
            $data = $data->where('m_domain.jenjang', 'ilike', '%'. $request->jenjang . '%');
        }

        if ($request->has('status')) {
            $data = $data->where('jenis_institusi', 'ilike', '%'.$request->status.'%');
        }

        if ($request->has('negara')) {
            $data = $data->where('negara', 'ilike', '%'.$request->negara.'%');
        }

        if ($request->has('provinsi')) {
            $data = $data->where('provinsi', 'ilike', '%'.$request->provinsi.'%');
        }

        if ($request->has('kabupaten')) {
            $data = $data->where('kab_kota', 'ilike', '%'.$request->kabupaten.'%');
        }

        if ($request->has('kecamatan')) {
            $data = $data->where('kecamatan', 'ilike', '%'.$request->kecamatan.'%');
        }

        $data = $data->where('domain', 'not like', '%.schoolmedia.id');

        $data = $data->get();

        return response()->json($data);
    }
}

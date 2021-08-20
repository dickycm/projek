<?php

namespace App\Http\Controllers\SM\Backsite\Rank;

use App\Http\Controllers\Controller;
use App\Models\Report\MDomain;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class RankController extends Controller
{
    public function indexSd()
    {
        return view('pages.backsite.score.rank.sd.index'); 
    }

    public function indexSmp()
    {
        return view('pages.backsite.score.rank.smp.index'); 
    }

    public function indexSma()
    {
        return view('pages.backsite.score.rank.sma.index'); 
    }

    public function indexSmk()
    {
        return view('pages.backsite.score.rank.smk.index'); 
    }

    public function indexGlobal()
    {
        return view('pages.backsite.score.rank.global.index');  
    }

    public function datatable(Request $request, $jenjang = null)
    {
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
                'log_points as point' => function ($q) {
                    $q->select(DB::raw('SUM(point)'));
                    $q->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                },
                'log_point_views as point_view' => function ($q) {
                    $q->select(DB::raw('SUM(point)'));

                    $q->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                },
                'log_point_likes as point_like' => function ($q) {
                    $q->select(DB::raw('SUM(point)'));
                    $q->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                },
                'log_point_dislikes as point_dislike' => function ($q) {
                    $q->select(DB::raw('SUM(point)'));
                    $q->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                },
                'log_point_comments as point_comment' => function ($q) {
                    $q->select(DB::raw('SUM(point)'));
                    $q->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                },
            ]);

        if ($jenjang != null) {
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

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('total_point', function ($data) {
                $total = $data->point + $data->point_view + $data->point_like + $data->point_dislike + $data->point_comment;

                return $total;
            })
            ->make(true);
    }
}

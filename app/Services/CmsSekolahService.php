<?php

namespace App\Services;


use App\Models\Report\MDomain;
use App\Models\Report\LogPoints;
use App\Models\Report\LogPointViews;
use App\Models\Report\LogPointLikes;
use App\Models\Report\LogPointDislikes;
use App\Models\Report\LogPointComments;
use App\Models\Setting\ActivityPoints;
use App\Models\Setting\ContentPoints;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CmsSekolahService
{
    private static $from;
    private static $to;

    public function __construct()
    {
        self::$from = Carbon::yesterday()->startOfDay();
        self::$to = Carbon::yesterday()->endOfDay();
    }

    /**
     * Get all domains
     * @param Request $request
     * @param null $where
     * @return
     */
    public static function getDomains(Request $request = null, $where = null)
    {
        $model = MDomain::select([
            'id',
            'domain',
            'npsn',
            'jenjang',
            'jenis_institusi',
            'logo',
            'tagline',
            'telepon',
            'alamat',
            'negara',
            'provinsi',
            'kab_kota',
            'kecamatan',
            'desa_kel',
        ])->with([
            'm_user' => function ($q) {
                $q->select(['id', 'domain_id', 'nama'])->where('group_code', 'NI');
            }
        ]);

        if (!empty($request)) {
            if ($request->has('jenjang'))
                $model = $model->where('m_domain.jenjang', $request->jenjang);

            if ($request->has('provinsi'))
                $model = $model->where('m_domain.provinsi', 'ilike', '%' . $request->provinsi . '%');

            if ($request->has('kab_kota'))
                $model = $model->where('m_domain.kab_kota', 'ilike', '%' . $request->kab_kota . '%');

            if ($request->has('kecamatan'))
                $model = $model->where('m_domain.kecamatan', 'ilike', '%' . $request->kecamatan . '%');

            if ($request->has('desa_kel'))
                $model = $model->where('m_domain.desa_kel', 'ilike', '%' . $request->desa_kel . '%');
        }

        if (!empty($where)) {
            $model = $model->where($where);
        }

        return $model;
    }

    /*
     * Generate Content Point
     */
    public static function generateContentPoint($date = null)
    {
        Log::channel('pointcms')->info('GENERATE CONTENT POINT');

        if (!$date) {
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::yesterday()->endOfDay();
            $today = Carbon::yesterday();
        } else {
            $startDate = Carbon::parse($date)->startOfDay();
            $endDate = Carbon::parse($date)->endOfDay();
            $today = Carbon::parse($date);
        }


        // log konten dari semua domain
        $kontenCount = MDomain::select('id')->withCount([
            'log_konten' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('dibuat_tgl', [$startDate, $endDate]);
            }
        ])->get();

        // point per konten
        $checkKontenPoint = ContentPoints::select('point')->whereInformation('Nilai Awal')->first();
        if ($checkKontenPoint) {
            $kontenPoint = $checkKontenPoint->point;
        } else {
            $kontenPoint = 100;
        }

        // memasukan data point total pada tabel log_point
        foreach ($kontenCount as $point) {
            $log = LogPoints::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());

            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPoints;
            }
            $log->domain_id = $point->id;
            $log->point = $point->log_konten_count * $kontenPoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();
        }
    }

    /*
     * Generate View Point
     */
    public static function generateViewPoint($date = null)
    {
        Log::channel('pointcms')->info('GENERATE VIEW POINT');

        if (!$date) {
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::yesterday()->endOfDay();
            $today = Carbon::yesterday();
        } else {
            $startDate = Carbon::parse($date)->startOfDay();
            $endDate = Carbon::parse($date)->endOfDay();
            $today = Carbon::parse($date);
        }

        //log viewer dari semua domain
        $viewerCount = MDomain::select('id')->withCount([
            'log_viewer' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('dibuat_tgl', [$startDate, $endDate]);
            }
        ])->get();

        //point per view
        $checkViewerPoint = ActivityPoints::select('point')->whereType('Views')->first();
        if ($checkViewerPoint) {
            $viewerPoint = $checkViewerPoint->point;
        } else {
            $viewerPoint = 1;
        }

        //memasukan data point viewer pada tabel log_point_views
        foreach ($viewerCount as $point) {
            $log = LogPointViews::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());

            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPointViews;
            }
            $log->domain_id = $point->id;
            $log->point = $point->log_viewer_count * $viewerPoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();
        }
    }

    /*
     * Generate Like Point
     */
    public static function generateLikePoint($date = null)
    {
        Log::channel('pointcms')->info('GENERATE LIKE POINT');

        if (!$date) {
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::yesterday()->endOfDay();
            $today = Carbon::yesterday();
        } else {
            $startDate = Carbon::parse($date)->startOfDay();
            $endDate = Carbon::parse($date)->endOfDay();
            $today = Carbon::parse($date);
        }

        //log like dari semua domain
        $likeCount = MDomain::select('id')->withCount([
            'log_like_dislike as log_like_count' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('dibuat_tgl', [$startDate, $endDate])->whereStatus(1);
            }
        ])->get();


        //point per like
        $checkLikePoint = ActivityPoints::select('point')->whereType('Likes')->first();
        if ($checkLikePoint) {
            $likePoint = $checkLikePoint->point;
        } else {
            $likePoint = 3;
        }

        //memasukan data point like pada tabel log_point_likes
        foreach ($likeCount as $point) {
            $log = LogPointLikes::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());
            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPointLikes;
            }
            $log->domain_id = $point->id;
            $log->point = $point->log_like_count * $likePoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();
        }
    }

    /*
     * Generate Dislike Point
     */
    public static function generateDislikePoint($date = null)
    {
        Log::channel('pointcms')->info('GENERATE DISLIKE POINT');

        if (!$date) {
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::yesterday()->endOfDay();
            $today = Carbon::yesterday();
        } else {
            $startDate = Carbon::parse($date)->startOfDay();
            $endDate = Carbon::parse($date)->endOfDay();
            $today = Carbon::parse($date);
        }

        //log dislike dari semua domain
        $dislikeCount = MDomain::select('id')->withCount([
            'log_like_dislike as log_dislike_count' => function ($q) use ($startDate, $endDate) {
                $q->whereBetween('dibuat_tgl', [$startDate, $endDate])->whereStatus(0);
            }
        ])->get();

        //point per dislike
        $checkDislikePoint = ActivityPoints::select('point')->whereType('Dislikes')->first();
        if ($checkDislikePoint) {
            $dislikePoint = $checkDislikePoint->point;
        } else {
            $dislikePoint = 1;
        }

        //memasukan data point dislike pada tabel log_point_dislikes
        foreach ($dislikeCount as $point) {
            $log = LogPointDislikes::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());
            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPointDislikes;
            }
            $log->domain_id = $point->id;
            $log->point = $point->log_dislike_count * $dislikePoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();
        }

    }

    /*
     * Generate Comment Point
     */
    public static function generateCommentPoint($date = null)
    {
        Log::channel('pointcms')->info('GENERATE COMMENT POINT');

        if (!$date) {
            $startDate = Carbon::yesterday()->startOfDay();
            $endDate = Carbon::yesterday()->endOfDay();
            $today = Carbon::yesterday();
        } else {
            $startDate = Carbon::parse($date)->startOfDay();
            $endDate = Carbon::parse($date)->endOfDay();
            $today = Carbon::parse($date);
        }

        //log komentar dari semua domain
        $komentarCount = MDomain::select('id')->withCount(['log_komentar' => function ($q) use ($startDate, $endDate) {
            $q->whereBetween('dibuat_tgl', [$startDate, $endDate]);
        }
        ])->get();

        //point per komentar
        $checkKomentarPoint = ActivityPoints::select('point')->whereType('Comments')->first();
        if ($checkKomentarPoint) {
            $komentarPoint = $checkKomentarPoint->point;
        } else {
            $komentarPoint = 5;
        }

        //memasukan data point komentar pada tabel log_point_comments
        foreach ($komentarCount as $point) {
            $log = LogPointComments::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());
            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPointComments;
            }
            $log->domain_id = $point->id;
            $log->point = $point->log_komentar_count * $komentarPoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();
        }
    }
}

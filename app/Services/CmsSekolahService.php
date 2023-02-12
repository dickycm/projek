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
use App\News\LogPointCommentNews;
use App\News\LogPointDislikeNews;
use App\News\LogPointLikeNews;
use App\News\LogPointNews;
use App\News\LogPointViewNews;
use App\News\MDomain as NewsMDomain;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CmsSekolahService
{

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

            // if ($request->has('provinsi'))
            //     $model = $model->where('m_domain.provinsi', 'ilike', '%' . '(33) Jawa Tengah' . '%');

            // if ($request->has('kab_kota'))
            //     $model = $model->where('m_domain.kab_kota', 'ilike', '%' . '(33.13) Kab. Karanganyar' . '%');

            // if ($request->has('kecamatan'))
            //     $model = $model->where('m_domain.kecamatan', 'ilike', '%' . '(33.13.15) Mojogedang' . '%');

            // if ($request->has('desa_kel'))
            //     $model = $model->where('m_domain.desa_kel', 'ilike', '%' . '(33.13.15.2003) Desa Mojogedang' . '%');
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
        $kontenCount = MDomain::select('id', 'domain', 'jenjang', 'jenis_institusi', 'negara', 'provinsi', 'kab_kota', 'kecamatan')
            ->with('m_user')
            ->withCount([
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
            $domainnews = NewsMDomain::where('domain', $point->domain)->first();
            // cek table domain di db news
            if (empty($domainnews)) {
                // insert into tb m domain news
                $domainnews = NewsMDomain::create([
                    'id' => $point->id,
                    'nama' => $point->m_user->nama,
                    'domain' => $point->domain,
                    'jenjang' => $point->jenjang,
                    'jenis_institusi' => $point->jenis_institusi,
                    'negara' => $point->negara,
                    'provinsi' => $point->provinsi,
                    'kecamatan' => $point->kecamatan,
                    'kab_kota' => $point->kab_kota,
                ]);
            }
            $log = LogPoints::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());

            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPoints;
            }

            $lognews = LogPointNews::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());

            if ($lognews->count() > 0) {
                $lognews = $lognews->first();
            } else {
                $lognews = new LogPointNews;
            }

            $log->domain_id = $point->id;
            $log->point = $point->log_konten_count * $kontenPoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();

            $lognews->domain_id = $point->id;
            $lognews->point = $point->log_konten_count * $kontenPoint;
            $lognews->last_check_date = null;
            $lognews->created_at = $today;
            $lognews->updated_at = $today;
            $lognews->save();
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
        $viewerCount = MDomain::select('id', 'domain', 'jenjang', 'jenis_institusi', 'negara', 'provinsi', 'kab_kota', 'kecamatan')
            ->with('m_user')
            ->withCount([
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
            $domainnews = NewsMDomain::where('domain', $point->domain)->first();
            // cek table domain di db news
            if (empty($domainnews)) {
                // insert into tb m domain news
                $domainnews = NewsMDomain::create([
                    'nama' => $point->m_user->nama,
                    'domain' => $point->domain,
                    'jenjang' => $point->jenjang,
                    'jenis_institusi' => $point->jenis_institusi,
                    'negara' => $point->negara,
                    'provinsi' => $point->provinsi,
                    'kecamatan' => $point->kecamatan,
                    'kab_kota' => $point->kab_kota,
                ]);
            }

            $log = LogPointViews::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());

            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPointViews;
            }

            $lognews = LogPointViewNews::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());

            if ($lognews->count() > 0) {
                $lognews = $lognews->first();
            } else {
                $lognews = new LogPointViewNews;
            }
            $log->domain_id = $point->id;
            $log->point = $point->log_viewer_count * $viewerPoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();

            $lognews->domain_id = $point->id;
            $lognews->point = $point->log_viewer_count * $viewerPoint;
            $lognews->last_check_date = null;
            $lognews->created_at = $today;
            $lognews->updated_at = $today;
            $lognews->save();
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
        $likeCount = MDomain::select('id', 'domain', 'jenjang', 'jenis_institusi', 'negara', 'provinsi', 'kab_kota', 'kecamatan')
            ->with('m_user')
            ->withCount([
                'log_like_dislike as log_like_count' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('dibuat_tgl', [$startDate, $endDate])->whereStatus('1');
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
            $domainnews = NewsMDomain::where('domain', $point->domain)->first();
            // cek table domain di db news
            if (empty($domainnews)) {
                // insert into tb m domain news
                $domainnews = NewsMDomain::create([
                    'nama' => $point->m_user->nama,
                    'domain' => $point->domain,
                    'jenjang' => $point->jenjang,
                    'jenis_institusi' => $point->jenis_institusi,
                    'negara' => $point->negara,
                    'provinsi' => $point->provinsi,
                    'kecamatan' => $point->kecamatan,
                    'kab_kota' => $point->kab_kota,
                ]);
            }
            $log = LogPointLikes::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());
            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPointLikes;
            }

            $lognews = LogPointLikeNews::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());
            if ($lognews->count() > 0) {
                $lognews = $lognews->first();
            } else {
                $lognews = new LogPointLikeNews;
            }

            $log->domain_id = $point->id;
            $log->point = $point->log_like_count * $likePoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();

            $lognews->domain_id = $point->id;
            $lognews->point = $point->log_like_count * $likePoint;
            $lognews->last_check_date = null;
            $lognews->created_at = $today;
            $lognews->updated_at = $today;
            $lognews->save();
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
        $dislikeCount = MDomain::select('id', 'domain', 'jenjang', 'jenis_institusi', 'negara', 'provinsi', 'kab_kota', 'kecamatan')
            ->with('m_user')
            ->withCount([
                'log_like_dislike as log_dislike_count' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('dibuat_tgl', [$startDate, $endDate])->whereStatus('0');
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
            $domainnews = NewsMDomain::where('domain', $point->domain)->first();
            // cek table domain di db news
            if (empty($domainnews)) {
                // insert into tb m domain news
                $domainnews = NewsMDomain::create([
                    'nama' => $point->m_user->nama,
                    'domain' => $point->domain,
                    'jenjang' => $point->jenjang,
                    'jenis_institusi' => $point->jenis_institusi,
                    'negara' => $point->negara,
                    'provinsi' => $point->provinsi,
                    'kecamatan' => $point->kecamatan,
                    'kab_kota' => $point->kab_kota,
                ]);
            }
            $log = LogPointDislikes::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());
            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPointDislikes;
            }

            $lognews = LogPointDislikeNews::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());
            if ($lognews->count() > 0) {
                $lognews = $lognews->first();
            } else {
                $lognews = new LogPointDislikeNews;
            }
            $log->domain_id = $point->id;
            $log->point = $point->log_dislike_count * $dislikePoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();

            $lognews->domain_id = $point->id;
            $lognews->point = $point->log_dislike_count * $dislikePoint;
            $lognews->last_check_date = null;
            $lognews->created_at = $today;
            $lognews->updated_at = $today;
            $lognews->save();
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
        $komentarCount = MDomain::select('id', 'domain', 'jenjang', 'jenis_institusi', 'negara', 'provinsi', 'kab_kota', 'kecamatan')
            ->with('m_user')
            ->withCount([
                'log_komentar' => function ($q) use ($startDate, $endDate) {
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
            $domainnews = NewsMDomain::where('domain', $point->domain)->first();
            // cek table domain di db news
            if (empty($domainnews)) {
                // insert into tb m domain news
                $domainnews = NewsMDomain::create([
                    'nama' => $point->m_user->nama,
                    'domain' => $point->domain,
                    'jenjang' => $point->jenjang,
                    'jenis_institusi' => $point->jenis_institusi,
                    'negara' => $point->negara,
                    'provinsi' => $point->provinsi,
                    'kecamatan' => $point->kecamatan,
                    'kab_kota' => $point->kab_kota,
                ]);
            }
            $log = LogPointComments::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());
            if ($log->count() > 0) {
                $log = $log->first();
            } else {
                $log = new LogPointComments;
            }

            $lognews = LogPointCommentNews::where([
                'domain_id' => $point->id
            ])->whereDate('created_at', $today->toDateString());
            if ($lognews->count() > 0) {
                $lognews = $lognews->first();
            } else {
                $lognews = new LogPointCommentNews;
            }

            $log->domain_id = $point->id;
            $log->point = $point->log_komentar_count * $komentarPoint;
            $log->last_check_date = null;
            $log->created_at = $today;
            $log->updated_at = $today;
            $log->save();

            $lognews->domain_id = $point->id;
            $lognews->point = $point->log_komentar_count * $komentarPoint;
            $lognews->last_check_date = null;
            $lognews->created_at = $today;
            $lognews->updated_at = $today;
            $lognews->save();
        }
    }
}

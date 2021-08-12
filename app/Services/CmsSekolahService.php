<?php
namespace App\Services;


use App\Models\Report\MDomain;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CmsSekolahService
{
    /**
     * Get all domains
     * @param Request $request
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
                $model = $model->where('m_domain.provinsi', 'ilike', '%'.$request->provinsi.'%');

            if ($request->has('kab_kota'))
                $model = $model->where('m_domain.kab_kota', 'ilike', '%'.$request->kab_kota.'%');

            if ($request->has('kecamatan'))
                $model = $model->where('m_domain.kecamatan', 'ilike', '%'.$request->kecamatan.'%');

            if ($request->has('desa_kel'))
                $model = $model->where('m_domain.desa_kel', 'ilike', '%'.$request->desa_kel.'%');
        }

        if (!empty($where)) {
            $model = $model->where($where);
        }

        return $model;
    }

    /*
     * Generate Content Point
     */
    public static function generateContentPoint()
    {
        Log::channel('pointcms')->info('GENERATE CONTENT POINT');

        //
    }

    /*
     * Generate View Point
     */
    public static function generateViewPoint()
    {
        Log::channel('pointcms')->info('GENERATE CONTENT POINT');

        //
    }

    /*
     * Generate Like Point
     */
    public static function generateLikePoint()
    {
        Log::channel('pointcms')->info('GENERATE LIKE POINT');

        //
    }

    /*
     * Generate Dislike Point
     */
    public static function generateDislikePoint()
    {
        Log::channel('pointcms')->info('GENERATE DISLIKE POINT');

        //
    }

    /*
     * Generate Comment Point
     */
    public static function generateCommentPoint()
    {
        Log::channel('pointcms')->info('GENERATE COMMENT POINT');

        //
    }
}

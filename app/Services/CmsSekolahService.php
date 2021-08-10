<?php
namespace App\Services;


use App\Models\Report\MDomain;
use Illuminate\Http\Request;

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

}

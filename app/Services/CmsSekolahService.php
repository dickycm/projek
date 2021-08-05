<?php
namespace App\Services;


use App\Models\Report\MDomain;

class CmsSekolahService
{
    /**
     * Get all domains
     */
    public static function getDomains()
    {
        return MDomain::select([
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
    }

}

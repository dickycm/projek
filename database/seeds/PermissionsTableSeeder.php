<?php

use App\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            [
                'id'         => '1',
                'title'      => 'setting_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '2',
                'title'      => 'content_point_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '3',
                'title'      => 'content_point_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '4',
                'title'      => 'content_point_edit',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '5',
                'title'      => 'content_point_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '6',
                'title'      => 'activity_point_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '7',
                'title'      => 'activity_point_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '8',
                'title'      => 'activity_point_edit',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '9',
                'title'      => 'activity_point_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '10',
                'title'      => 'report_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '11',
                'title'      => 'content_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '12',
                'title'      => 'content_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '13',
                'title'      => 'content_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '14',
                'title'      => 'content_filter',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '15',
                'title'      => 'analys_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '16',
                'title'      => 'analys_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '17',
                'title'      => 'analys_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '18',
                'title'      => 'analys_filter',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '19',
                'title'      => 'school_credential_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '20',
                'title'      => 'school_credential_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '21',
                'title'      => 'school_credential_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '22',
                'title'      => 'school_credential_filter',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '23',
                'title'      => 'rank_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '24',
                'title'      => 'smk_mak_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '25',
                'title'      => 'smk_mak_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '26',
                'title'      => 'smk_mak_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '27',
                'title'      => 'smk_mak_filter',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '28',
                'title'      => 'sma_ma_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '29',
                'title'      => 'sma_ma_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '30',
                'title'      => 'sma_ma_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '31',
                'title'      => 'sma_ma_filter',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '32',
                'title'      => 'smp_mts_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '33',
                'title'      => 'smp_mts_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '34',
                'title'      => 'smp_mts_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '35',
                'title'      => 'smp_mts_filter',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '36',
                'title'      => 'sd_mi_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '37',
                'title'      => 'sd_mi_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '38',
                'title'      => 'sd_mi_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '39',
                'title'      => 'sd_mi_filter',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '40',
                'title'      => 'global_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '41',
                'title'      => 'global_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '42',
                'title'      => 'global_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '43',
                'title'      => 'global_filter',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '44',
                'title'      => 'management_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '45',
                'title'      => 'permission_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '46',
                'title'      => 'permission_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '47',
                'title'      => 'permission_edit',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '48',
                'title'      => 'permission_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '49',
                'title'      => 'role_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '50',
                'title'      => 'role_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '51',
                'title'      => 'role_create',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '52',
                'title'      => 'role_edit',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '53',
                'title'      => 'role_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '54',
                'title'      => 'role_delete',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '55',
                'title'      => 'user_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '56',
                'title'      => 'user_table',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '57',
                'title'      => 'user_create',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '58',
                'title'      => 'user_edit',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '59',
                'title'      => 'user_show',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '60',
                'title'      => 'user_delete',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '61',
                'title'      => 'dashboard_activity_report',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '62',
                'title'      => 'dashboard_monitoring_report',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            [
                'id'         => '63',
                'title'      => 'galery_access',
                'created_at' => '2021-06-20 16:21:30',
                'updated_at' => '2021-06-20 16:21:30',
            ],
            
        ];
        for ($i=0 ; $i < count($permissions); $i++){
            if(Permission::where('id', '=', $permissions[$i])->first() == null){
                Permission::insert($permissions[$i]);
            }
        };
    }
}

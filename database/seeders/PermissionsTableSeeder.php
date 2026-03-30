<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            [
                'id'    => 1,
                'title' => 'auth_profile_edit',
            ],
            [
                'id'    => 2,
                'title' => 'user_management_access',
            ],
            [
                'id'    => 3,
                'title' => 'permission_create',
            ],
            [
                'id'    => 4,
                'title' => 'permission_edit',
            ],
            [
                'id'    => 5,
                'title' => 'permission_show',
            ],
            [
                'id'    => 6,
                'title' => 'permission_delete',
            ],
            [
                'id'    => 7,
                'title' => 'permission_access',
            ],
            [
                'id'    => 8,
                'title' => 'role_create',
            ],
            [
                'id'    => 9,
                'title' => 'role_edit',
            ],
            [
                'id'    => 10,
                'title' => 'role_show',
            ],
            [
                'id'    => 11,
                'title' => 'role_delete',
            ],
            [
                'id'    => 12,
                'title' => 'role_access',
            ],
            [
                'id'    => 13,
                'title' => 'user_create',
            ],
            [
                'id'    => 14,
                'title' => 'user_edit',
            ],
            [
                'id'    => 15,
                'title' => 'user_show',
            ],
            [
                'id'    => 16,
                'title' => 'user_delete',
            ],
            [
                'id'    => 17,
                'title' => 'user_access',
            ],
            [
                'id'    => 18,
                'title' => 'slider_create',
            ],
            [
                'id'    => 19,
                'title' => 'slider_edit',
            ],
            [
                'id'    => 20,
                'title' => 'slider_show',
            ],
            [
                'id'    => 21,
                'title' => 'slider_delete',
            ],
            [
                'id'    => 22,
                'title' => 'slider_access',
            ],
            [
                'id'    => 23,
                'title' => 'care_create',
            ],
            [
                'id'    => 24,
                'title' => 'care_edit',
            ],
            [
                'id'    => 25,
                'title' => 'care_show',
            ],
            [
                'id'    => 26,
                'title' => 'care_delete',
            ],
            [
                'id'    => 27,
                'title' => 'care_access',
            ],
            [
                'id'    => 28,
                'title' => 'user_alert_create',
            ],
            [
                'id'    => 29,
                'title' => 'user_alert_edit',
            ],
            [
                'id'    => 30,
                'title' => 'user_alert_show',
            ],
            [
                'id'    => 31,
                'title' => 'user_alert_delete',
            ],
            [
                'id'    => 32,
                'title' => 'user_alert_access',
            ],
            [
                'id'    => 33,
                'title' => 'offer_create',
            ],
            [
                'id'    => 34,
                'title' => 'offer_edit',
            ],
            [
                'id'    => 35,
                'title' => 'offer_show',
            ],
            [
                'id'    => 36,
                'title' => 'offer_delete',
            ],
            [
                'id'    => 37,
                'title' => 'offer_access',
            ],
            [
                'id'    => 38,
                'title' => 'story_create',
            ],
            [
                'id'    => 39,
                'title' => 'story_edit',
            ],
            [
                'id'    => 40,
                'title' => 'story_show',
            ],
            [
                'id'    => 41,
                'title' => 'story_delete',
            ],
            [
                'id'    => 42,
                'title' => 'story_access',
            ],
            [
                'id'    => 43,
                'title' => 'category_create',
            ],
            [
                'id'    => 44,
                'title' => 'category_edit',
            ],
            [
                'id'    => 45,
                'title' => 'category_show',
            ],
            [
                'id'    => 46,
                'title' => 'category_delete',
            ],
            [
                'id'    => 47,
                'title' => 'category_access',
            ],
            [
                'id'    => 48,
                'title' => 'honor_create',
            ],
            [
                'id'    => 49,
                'title' => 'honor_edit',
            ],
            [
                'id'    => 50,
                'title' => 'honor_show',
            ],
            [
                'id'    => 51,
                'title' => 'honor_delete',
            ],
            [
                'id'    => 52,
                'title' => 'honor_access',
            ],
            [
                'id'    => 53,
                'title' => 'honor_objective_create',
            ],
            [
                'id'    => 54,
                'title' => 'honor_objective_edit',
            ],
            [
                'id'    => 55,
                'title' => 'honor_objective_show',
            ],
            [
                'id'    => 56,
                'title' => 'honor_objective_delete',
            ],
            [
                'id'    => 57,
                'title' => 'honor_objective_access',
            ],
            [
                'id'    => 58,
                'title' => 'honor_system_create',
            ],
            [
                'id'    => 59,
                'title' => 'honor_system_edit',
            ],
            [
                'id'    => 60,
                'title' => 'honor_system_show',
            ],
            [
                'id'    => 61,
                'title' => 'honor_system_delete',
            ],
            [
                'id'    => 62,
                'title' => 'honor_system_access',
            ],
            [
                'id'    => 63,
                'title' => 'fq_create',
            ],
            [
                'id'    => 64,
                'title' => 'fq_edit',
            ],
            [
                'id'    => 65,
                'title' => 'fq_show',
            ],
            [
                'id'    => 66,
                'title' => 'fq_delete',
            ],
            [
                'id'    => 67,
                'title' => 'fq_access',
            ],
            [
                'id'    => 68,
                'title' => 'contact_create',
            ],
            [
                'id'    => 69,
                'title' => 'contact_edit',
            ],
            [
                'id'    => 70,
                'title' => 'contact_show',
            ],
            [
                'id'    => 71,
                'title' => 'contact_delete',
            ],
            [
                'id'    => 72,
                'title' => 'contact_access',
            ],
            [
                'id'    => 73,
                'title' => 'comment_create',
            ],
            [
                'id'    => 74,
                'title' => 'comment_edit',
            ],
            [
                'id'    => 75,
                'title' => 'comment_show',
            ],
            [
                'id'    => 76,
                'title' => 'comment_delete',
            ],
            [
                'id'    => 77,
                'title' => 'comment_access',
            ],
            [
                'id'    => 78,
                'title' => 'like_create',
            ],
            [
                'id'    => 79,
                'title' => 'like_edit',
            ],
            [
                'id'    => 80,
                'title' => 'like_show',
            ],
            [
                'id'    => 81,
                'title' => 'like_delete',
            ],
            [
                'id'    => 82,
                'title' => 'like_access',
            ],
            [
                'id'    => 83,
                'title' => 'setting_edit',
            ],
            [
                'id'    => 84,
                'title' => 'setting_access',
            ],
            [
                'id'    => 85,
                'title' => 'dont_we_do_create',
            ],
            [
                'id'    => 86,
                'title' => 'dont_we_do_edit',
            ],
            [
                'id'    => 87,
                'title' => 'dont_we_do_show',
            ],
            [
                'id'    => 88,
                'title' => 'dont_we_do_delete',
            ],
            [
                'id'    => 89,
                'title' => 'dont_we_do_access',
            ],
        ];

        Permission::insert($permissions);
    }
}

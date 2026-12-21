<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'posts' => [
                'post_approval_required' => '1',
                'post_max_days' => '30',
                'auto_hide_reported_threshold' => '5',
                'max_images_per_post' => '5',
                'require_whatsapp_to_post' => '1',
            ],
            'credits' => [
                'post_credit_cost' => '1',
                'boost_credit_cost' => '2',
                'boost_duration_days' => '7',
                'welcome_free_credits' => '0',
            ],
            'general' => [
                'maintenance_mode' => '0',
                'admin_whatsapp_number' => '94700000000',
                'topup_operating_hours' => '8:00 AM – 10:00 PM',
            ],
        ];

        foreach ($settings as $group => $values) {
            foreach ($values as $key => $value) {
                Setting::set($key, $value, $group);
            }
        }
    }
}

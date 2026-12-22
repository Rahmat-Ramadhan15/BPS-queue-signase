<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'running_text',
                'value' => 'Selamat datang di Pelayanan Statistik Terpadu (PST) BPS Kabupaten Tolitoli.',
            ],
            [
                'key' => 'queue_panel_enabled',
                'value' => '0', // 0 = nonaktif (fokus signage dulu)
            ],
            [
                'key' => 'voice_enabled',
                'value' => '0', // default mati
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value']]
            );
        }
    }
}

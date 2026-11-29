<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        $services = [
            // ── Original 8 providers ─────────────────────────────
            ['name' => 'الاتحاد للتأمين', 'price' => 808, 'price_general' => 1920, 'image' => 'TUCI.png'],
            ['name' => 'العربية التعاونية للتأمين', 'price' => 975, 'price_general' => 2350, 'image' => 'AICC.png'],
            ['name' => 'بروج للتأمين', 'price' => 710, 'price_general' => 1680, 'image' => 'Buruj.png'],
            ['name' => 'ملاذ للتأمين', 'price' => 640, 'price_general' => 1540, 'image' => 'Malath.png'],
            ['name' => 'سلامة للتأمين', 'price' => 234, 'price_general' => 890, 'image' => 'Salama.png'],
            ['name' => 'اتحاد الخليج الأهلية للتأمين', 'price' => 1420, 'price_general' => 3100, 'image' => 'ACIG.png'],
            ['name' => 'المجموعة المتحدة للتأمين', 'price' => 870, 'price_general' => 2050, 'image' => 'GulfUnion.png'],
            ['name' => 'الراجحي تكافل', 'price' => 760, 'price_general' => 1790, 'image' => 'ART.png'],

            // ── New providers ────────────────────────────────────
            ['name' => 'ولاء للتأمين', 'price' => 550, 'price_general' => 1380, 'image' => 'walaa.png'],
            ['name' => 'الوطنية للتأمين', 'price' => 920, 'price_general' => 2180, 'image' => '1732295278.png'],
            ['name' => 'ميدغلف للتأمين', 'price' => 680, 'price_general' => 1620, 'image' => '1732295361.png'],
            ['name' => 'أليانز إس إف للتأمين', 'price' => 1150, 'price_general' => 2680, 'image' => '1732295391.png'],
            ['name' => 'التعاونية للتأمين', 'price' => 890, 'price_general' => 2100, 'image' => '1732256623.jpg'],
            ['name' => 'الجزيرة تكافل', 'price' => 520, 'price_general' => 1290, 'image' => '1732295414.jpg'],
            ['name' => 'أمانة للتأمين', 'price' => 465, 'price_general' => 1150, 'image' => '1732298193.png'],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['name' => $service['name']],
                [
                    'price_against_other' => $service['price'],
                    'price_general'       => $service['price_general'],
                    'image'               => $service['image'],
                ]
            );
        }
    }
}

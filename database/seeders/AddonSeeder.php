<?php

namespace Database\Seeders;

use App\Models\Addon;
use Illuminate\Database\Seeder;

class AddonSeeder extends Seeder
{
    public function run(): void
    {
        $addons = [
            [
                'name'        => 'مساعدة على الطريق',
                'description' => 'خدمة سحب وإنقاذ المركبة 24/7 في حالة الأعطال أو الحوادث',
                'price'       => 75.00,
                'icon'        => 'fa-truck-medical',
                'sort_order'  => 1,
            ],
            [
                'name'        => 'سيارة بديلة',
                'description' => 'توفير سيارة بديلة أثناء فترة إصلاح مركبتك بعد الحادث',
                'price'       => 150.00,
                'icon'        => 'fa-car-side',
                'sort_order'  => 2,
            ],
            [
                'name'        => 'تغطية الزجاج الأمامي',
                'description' => 'حماية شاملة للزجاج الأمامي ضد الكسر والتشقق',
                'price'       => 50.00,
                'icon'        => 'fa-shield-halved',
                'sort_order'  => 3,
            ],
            [
                'name'        => 'حماية ضد السرقة',
                'description' => 'تعويض كامل في حالة سرقة المركبة أو محتوياتها',
                'price'       => 120.00,
                'icon'        => 'fa-lock',
                'sort_order'  => 4,
            ],
            [
                'name'        => 'حماية من الحوادث الشخصية',
                'description' => 'تغطية طبية للسائق والركاب في حالة الإصابات',
                'price'       => 95.00,
                'icon'        => 'fa-user-shield',
                'sort_order'  => 5,
            ],
            [
                'name'        => 'تغطية الكوارث الطبيعية',
                'description' => 'حماية المركبة من أضرار الفيضانات والعواصف والبرد',
                'price'       => 80.00,
                'icon'        => 'fa-cloud-bolt',
                'sort_order'  => 6,
            ],
            [
                'name'        => 'خدمة استبدال المفاتيح',
                'description' => 'تغطية تكلفة استبدال مفاتيح المركبة في حالة الفقدان',
                'price'       => 45.00,
                'icon'        => 'fa-key',
                'sort_order'  => 7,
            ],
            [
                'name'        => 'تغطية موسعة للحوادث',
                'description' => 'تغطية إضافية تشمل الأضرار غير المباشرة وقيمة المركبة السوقية',
                'price'       => 200.00,
                'icon'        => 'fa-umbrella',
                'sort_order'  => 8,
            ],
        ];

        foreach ($addons as $addon) {
            Addon::firstOrCreate(
                ['name' => $addon['name']],
                $addon
            );
        }
    }
}

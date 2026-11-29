<?php

namespace Database\Seeders;

use App\Models\Feature;
use App\Models\Service;
use Illuminate\Database\Seeder;

class FeatureSeeder extends Seeder
{
  /**
   * Seed realistic insurance features per type and link them to services.
   *
   * insurance_type: 1 = TPL (ضد الغير), 2 = Comprehensive (شامل), null = both
   */
  public function run(): void
  {
    $features = [
      // ─── Shared (both types) ────────────────────────
      [
        'name'           => 'تغطية أضرار الطرف الثالث المادية',
        'description'    => 'تعويض كامل عن الأضرار المادية التي تلحق بممتلكات الطرف الآخر نتيجة الحادث',
        'icon'           => 'fa-car-burst',
        'insurance_type' => null,
        'sort_order'     => 1,
      ],
      [
        'name'           => 'تغطية الإصابات الجسدية للطرف الثالث',
        'description'    => 'تعويض عن الإصابات الجسدية التي يتعرض لها أطراف الحادث الآخرون',
        'icon'           => 'fa-user-injured',
        'insurance_type' => null,
        'sort_order'     => 2,
      ],
      [
        'name'           => 'تغطية النفقات الطبية',
        'description'    => 'تغطية تكاليف العلاج الطبي والمستشفيات الناتجة عن الحوادث المرورية',
        'icon'           => 'fa-briefcase-medical',
        'insurance_type' => null,
        'sort_order'     => 3,
      ],
      [
        'name'           => 'المساعدة على الطريق',
        'description'    => 'خدمة مساعدة طوارئ على مدار الساعة تشمل السحب والإنقاذ',
        'icon'           => 'fa-truck-medical',
        'insurance_type' => null,
        'sort_order'     => 4,
      ],

      // ─── TPL Only (ضد الغير) ────────────────────────
      [
        'name'           => 'حد تغطية أضرار الممتلكات حتى 10 مليون ﷼',
        'description'    => 'الحد الأقصى لتغطية أضرار الممتلكات المادية للطرف الثالث',
        'icon'           => 'fa-sack-dollar',
        'insurance_type' => 1,
        'sort_order'     => 5,
      ],
      [
        'name'           => 'تغطية حوادث المركبات المتعددة',
        'description'    => 'حماية في حال تعدد المركبات المتضررة في الحادث الواحد',
        'icon'           => 'fa-cars',
        'insurance_type' => 1,
        'sort_order'     => 6,
      ],

      // ─── Comprehensive Only (شامل) ──────────────────
      [
        'name'           => 'تغطية أضرار مركبتك الخاصة',
        'description'    => 'إصلاح أو تعويض الأضرار التي تلحق بمركبتك في الحوادث',
        'icon'           => 'fa-car-side',
        'insurance_type' => 2,
        'sort_order'     => 5,
      ],
      [
        'name'           => 'الحماية من السرقة',
        'description'    => 'تعويض كامل في حالة سرقة المركبة أو محاولة السرقة',
        'icon'           => 'fa-lock',
        'insurance_type' => 2,
        'sort_order'     => 6,
      ],
      [
        'name'           => 'تغطية الكوارث الطبيعية',
        'description'    => 'حماية من أضرار الفيضانات والعواصف الرملية والبرد والزلازل',
        'icon'           => 'fa-cloud-bolt',
        'insurance_type' => 2,
        'sort_order'     => 7,
      ],
      [
        'name'           => 'الحماية من الحريق',
        'description'    => 'تعويض عن الأضرار الناتجة عن الحريق سواء بسبب عطل أو حادث',
        'icon'           => 'fa-fire-extinguisher',
        'insurance_type' => 2,
        'sort_order'     => 8,
      ],
      [
        'name'           => 'تغطية الزجاج والأجزاء الخارجية',
        'description'    => 'إصلاح أو استبدال الزجاج الأمامي والنوافذ والمرايا',
        'icon'           => 'fa-shield-halved',
        'insurance_type' => 2,
        'sort_order'     => 9,
      ],
      [
        'name'           => 'حماية السائق والركاب الشخصية',
        'description'    => 'تأمين شخصي للسائق والركاب يغطي الإصابات والعجز والوفاة',
        'icon'           => 'fa-users-gear',
        'insurance_type' => 2,
        'sort_order'     => 10,
      ],
    ];

    $featureIds = [];
    foreach ($features as $data) {
      $feature = Feature::firstOrCreate(
        ['name' => $data['name']],
        $data
      );
      $featureIds[] = $feature->id;
    }

    // ─── Link features to all services ──────────────────
    $services = Service::all();
    foreach ($services as $service) {
      $service->features()->syncWithoutDetaching($featureIds);
    }

    $this->command?->info('Seeded ' . count($featureIds) . ' features and linked to ' . $services->count() . ' services.');
  }
}

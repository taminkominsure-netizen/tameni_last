<?php

namespace App\Helpers;

class FormDataHelper
{
    /**
     * Get list of Saudi banks
     *
     * @return array
     */
    public static function getSaudiBanks(): array
    {
        return [
            ['id' => 1, 'name' => 'مصرف الراجحي', 'name_en' => 'Al Rajhi Bank'],
            ['id' => 2, 'name' => 'البنك الأهلي التجاري', 'name_en' => 'National Commercial Bank (NCB)'],
            ['id' => 3, 'name' => 'بنك الرياض', 'name_en' => 'Riyad Bank'],
            ['id' => 4, 'name' => 'بنك ساب', 'name_en' => 'SABB Bank'],
            ['id' => 5, 'name' => 'بنك سامبا', 'name_en' => 'Samba Financial Group'],
            ['id' => 6, 'name' => 'البنك السعودي الفرنسي', 'name_en' => 'Banque Saudi Fransi'],
            ['id' => 7, 'name' => 'البنك السعودي للاستثمار', 'name_en' => 'Saudi Investment Bank'],
            ['id' => 8, 'name' => 'البنك السعودي البريطاني', 'name_en' => 'Saudi British Bank (SABB)'],
            ['id' => 9, 'name' => 'بنك الإنماء', 'name_en' => 'Alinma Bank'],
            ['id' => 10, 'name' => 'بنك البلاد', 'name_en' => 'Bank AlBilad'],
            ['id' => 11, 'name' => 'بنك الجزيرة', 'name_en' => 'Bank AlJazira'],
            ['id' => 12, 'name' => 'البنك الأول', 'name_en' => 'The First Bank'],
            ['id' => 13, 'name' => 'بنك العربي الوطني', 'name_en' => 'Arab National Bank'],
            ['id' => 14, 'name' => 'مصرف الإنماء', 'name_en' => 'Alinma Bank'],
        ];
    }

    /**
     * Get list of Saudi regions
     *
     * @return array
     */
    public static function getSaudiRegions(): array
    {
        return [
            ['id' => 1, 'name' => 'منطقة الرياض', 'name_en' => 'Riyadh Region'],
            ['id' => 2, 'name' => 'منطقة مكة المكرمة', 'name_en' => 'Makkah Region'],
            ['id' => 3, 'name' => 'المنطقة الشرقية', 'name_en' => 'Eastern Region'],
            ['id' => 4, 'name' => 'منطقة المدينة المنورة', 'name_en' => 'Madinah Region'],
            ['id' => 5, 'name' => 'منطقة القصيم', 'name_en' => 'Al-Qassim Region'],
            ['id' => 6, 'name' => 'منطقة عسير', 'name_en' => 'Asir Region'],
            ['id' => 7, 'name' => 'منطقة تبوك', 'name_en' => 'Tabuk Region'],
            ['id' => 8, 'name' => 'منطقة حائل', 'name_en' => 'Hail Region'],
            ['id' => 9, 'name' => 'منطقة الحدود الشمالية', 'name_en' => 'Northern Borders Region'],
            ['id' => 10, 'name' => 'منطقة جازان', 'name_en' => 'Jizan Region'],
            ['id' => 11, 'name' => 'منطقة نجران', 'name_en' => 'Najran Region'],
            ['id' => 12, 'name' => 'منطقة الباحة', 'name_en' => 'Al-Bahah Region'],
            ['id' => 13, 'name' => 'منطقة الجوف', 'name_en' => 'Al-Jawf Region'],
        ];
    }

    /**
     * Get list of cities by region
     *
     * @param int $regionId
     * @return array
     */
    public static function getCitiesByRegion(int $regionId): array
    {
        $cities = [
            1 => [ // Riyadh Region
                ['id' => 101, 'name' => 'الرياض', 'name_en' => 'Riyadh'],
                ['id' => 102, 'name' => 'الدرعية', 'name_en' => 'Diriyah'],
                ['id' => 103, 'name' => 'الخرج', 'name_en' => 'Al-Kharj'],
                ['id' => 104, 'name' => 'الدوادمي', 'name_en' => 'Ad-Dawadmi'],
                ['id' => 105, 'name' => 'المجمعة', 'name_en' => 'Al-Majma\'ah'],
                ['id' => 106, 'name' => 'القويعية', 'name_en' => 'Al-Quwayiyah'],
                ['id' => 107, 'name' => 'وادي الدواسر', 'name_en' => 'Wadi Al-Dawasir'],
                ['id' => 108, 'name' => 'الأفلاج', 'name_en' => 'Al-Aflaj'],
                ['id' => 109, 'name' => 'الزلفي', 'name_en' => 'Az-Zulfi'],
                ['id' => 110, 'name' => 'شقراء', 'name_en' => 'Shaqra'],
                ['id' => 111, 'name' => 'حوطة بني تميم', 'name_en' => 'Hotat Bani Tamim'],
                ['id' => 112, 'name' => 'عفيف', 'name_en' => 'Afif'],
                ['id' => 113, 'name' => 'السليل', 'name_en' => 'As-Sulayyil'],
                ['id' => 114, 'name' => 'ضرما', 'name_en' => 'Dhurma'],
                ['id' => 115, 'name' => 'المزاحمية', 'name_en' => 'Al-Muzahimiyah'],
                ['id' => 116, 'name' => 'رماح', 'name_en' => 'Rumah'],
                ['id' => 117, 'name' => 'ثادق', 'name_en' => 'Thadiq'],
                ['id' => 118, 'name' => 'حريملاء', 'name_en' => 'Huraymila'],
            ],
            2 => [ // Makkah Region
                ['id' => 201, 'name' => 'مكة المكرمة', 'name_en' => 'Makkah'],
                ['id' => 202, 'name' => 'جدة', 'name_en' => 'Jeddah'],
                ['id' => 203, 'name' => 'الطائف', 'name_en' => 'Taif'],
                ['id' => 204, 'name' => 'القنفذة', 'name_en' => 'Al-Qunfudhah'],
                ['id' => 205, 'name' => 'رابغ', 'name_en' => 'Rabigh'],
                ['id' => 206, 'name' => 'الليث', 'name_en' => 'Al-Lith'],
                ['id' => 207, 'name' => 'الجموم', 'name_en' => 'Al-Jumum'],
                ['id' => 208, 'name' => 'خليص', 'name_en' => 'Khulays'],
                ['id' => 209, 'name' => 'رنية', 'name_en' => 'Ranyah'],
                ['id' => 210, 'name' => 'تربة', 'name_en' => 'Turabah'],
                ['id' => 211, 'name' => 'الخرمة', 'name_en' => 'Al-Khurmah'],
                ['id' => 212, 'name' => 'أضم', 'name_en' => 'Adham'],
            ],
            3 => [ // Eastern Region
                ['id' => 301, 'name' => 'الدمام', 'name_en' => 'Dammam'],
                ['id' => 302, 'name' => 'الخبر', 'name_en' => 'Khobar'],
                ['id' => 303, 'name' => 'الظهران', 'name_en' => 'Dhahran'],
                ['id' => 304, 'name' => 'الأحساء', 'name_en' => 'Al-Ahsa'],
                ['id' => 305, 'name' => 'القطيف', 'name_en' => 'Qatif'],
                ['id' => 306, 'name' => 'الجبيل', 'name_en' => 'Jubail'],
                ['id' => 307, 'name' => 'حفر الباطن', 'name_en' => 'Hafr Al-Batin'],
                ['id' => 308, 'name' => 'النعيرية', 'name_en' => 'Nairyah'],
                ['id' => 309, 'name' => 'رأس تنورة', 'name_en' => 'Ras Tanura'],
                ['id' => 310, 'name' => 'بقيق', 'name_en' => 'Buqayq'],
            ],
            4 => [ // Madinah Region
                ['id' => 401, 'name' => 'المدينة المنورة', 'name_en' => 'Madinah'],
                ['id' => 402, 'name' => 'ينبع', 'name_en' => 'Yanbu'],
                ['id' => 403, 'name' => 'العلا', 'name_en' => 'Al-Ula'],
                ['id' => 404, 'name' => 'مهد الذهب', 'name_en' => 'Mahd adh Dhahab'],
                ['id' => 405, 'name' => 'خيبر', 'name_en' => 'Khaybar'],
                ['id' => 406, 'name' => 'بدر', 'name_en' => 'Badr'],
            ],
        ];

        return $cities[$regionId] ?? [];
    }

    /**
     * Get all cities
     *
     * @return array
     */
    public static function getAllCities(): array
    {
        $allCities = [];
        for ($i = 1; $i <= 13; $i++) {
            $allCities = array_merge($allCities, self::getCitiesByRegion($i));
        }
        return $allCities;
    }

    /**
     * Get vehicle types
     *
     * @return array
     */
    public static function getVehicleTypes(): array
    {
        return [
            ['id' => 1, 'name' => 'سيارة صغيرة', 'name_en' => 'Small Car'],
            ['id' => 2, 'name' => 'سيارة متوسطة', 'name_en' => 'Medium Car'],
            ['id' => 3, 'name' => 'سيارة كبيرة', 'name_en' => 'Large Car'],
            ['id' => 4, 'name' => 'دفع رباعي (SUV)', 'name_en' => 'SUV'],
            ['id' => 5, 'name' => 'شاحنة صغيرة', 'name_en' => 'Pickup Truck'],
            ['id' => 6, 'name' => 'فان', 'name_en' => 'Van'],
            ['id' => 7, 'name' => 'حافلة صغيرة', 'name_en' => 'Minibus'],
        ];
    }

    /**
     * Get vehicle manufacturers
     *
     * @return array
     */
    public static function getVehicleManufacturers(): array
    {
        return [
            ['id' => 1, 'name' => 'تويوتا', 'name_en' => 'Toyota'],
            ['id' => 2, 'name' => 'هيونداي', 'name_en' => 'Hyundai'],
            ['id' => 3, 'name' => 'كيا', 'name_en' => 'Kia'],
            ['id' => 4, 'name' => 'نيسان', 'name_en' => 'Nissan'],
            ['id' => 5, 'name' => 'شيفروليه', 'name_en' => 'Chevrolet'],
            ['id' => 6, 'name' => 'جي إم سي', 'name_en' => 'GMC'],
            ['id' => 7, 'name' => 'فورد', 'name_en' => 'Ford'],
            ['id' => 8, 'name' => 'هوندا', 'name_en' => 'Honda'],
            ['id' => 9, 'name' => 'مازدا', 'name_en' => 'Mazda'],
            ['id' => 10, 'name' => 'ميتسوبيشي', 'name_en' => 'Mitsubishi'],
            ['id' => 11, 'name' => 'سوزوكي', 'name_en' => 'Suzuki'],
            ['id' => 12, 'name' => 'لكزس', 'name_en' => 'Lexus'],
            ['id' => 13, 'name' => 'مرسيدس', 'name_en' => 'Mercedes'],
            ['id' => 14, 'name' => 'بي ام دبليو', 'name_en' => 'BMW'],
            ['id' => 15, 'name' => 'أودي', 'name_en' => 'Audi'],
            ['id' => 16, 'name' => 'فولكس فاجن', 'name_en' => 'Volkswagen'],
            ['id' => 17, 'name' => 'جيب', 'name_en' => 'Jeep'],
            ['id' => 18, 'name' => 'لاند روفر', 'name_en' => 'Land Rover'],
            ['id' => 19, 'name' => 'بورش', 'name_en' => 'Porsche'],
            ['id' => 20, 'name' => 'كاديلاك', 'name_en' => 'Cadillac'],
        ];
    }

    /**
     * Get years range for vehicle manufacturing
     *
     * @param int $startYear
     * @param int|null $endYear
     * @return array
     */
    public static function getManufacturingYears(int $startYear = 2000, ?int $endYear = null): array
    {
        $endYear = $endYear ?? date('Y') + 1;
        $years = [];

        for ($year = $endYear; $year >= $startYear; $year--) {
            $years[] = [
                'id' => $year,
                'name' => (string)$year,
                'name_en' => (string)$year
            ];
        }

        return $years;
    }

    /**
     * Get insurance types
     *
     * @return array
     */
    public static function getInsuranceTypes(): array
    {
        return [
            ['id' => 1, 'name' => 'تأمين ضد الغير', 'name_en' => 'Third Party Insurance'],
            ['id' => 2, 'name' => 'تأمين شامل', 'name_en' => 'Comprehensive Insurance'],
        ];
    }

    /**
     * Get yes/no options
     *
     * @return array
     */
    public static function getYesNoOptions(): array
    {
        return [
            ['value' => 'yes', 'label' => 'نعم', 'label_en' => 'Yes'],
            ['value' => 'no', 'label' => 'لا', 'label_en' => 'No'],
        ];
    }
}

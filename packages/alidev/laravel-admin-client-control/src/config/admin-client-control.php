<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Client Model
    |--------------------------------------------------------------------------
    |
    | The model to use for client management. You can override this with
    | your own model that extends the base Client model.
    |
    */
    'client_model' => env('ADMIN_CLIENT_MODEL', 'App\Models\Client'),

    /*
    |--------------------------------------------------------------------------
    | Route Configuration
    |--------------------------------------------------------------------------
    |
    | Configure the routes for the admin client control panel.
    |
    */
    'route' => [
        'prefix' => 'clients',
        'middleware' => ['web', 'auth'], // Add your auth middleware
        'name_prefix' => 'clients.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Steps Configuration
    |--------------------------------------------------------------------------
    |
    | Define the steps in your client journey. These will be displayed
    | in the admin control panel for path changing.
    |
    */
    'steps' => [
        0 => 'لم يبدأ',
        1 => 'الخطوة الأولى - البيانات الشخصية',
        2 => 'الخطوة الثانية - رقم الهوية',
        3 => 'الخطوة الثالثة - التحقق من الهوية',
        4 => 'الخطوة الرابعة - بيانات التأمين',
        5 => 'الخطوة الخامسة - OTP',
        6 => 'الخطوة السادسة - تأكيد OTP',
        7 => 'الخطوة السابعة - بيانات المركبة',
        8 => 'الخطوة الثامنة - اختيار الخدمة',
        9 => 'الخطوة التاسعة - OTP ثاني',
        10 => 'الخطوة العاشرة - تأكيد OTP ثاني',
        11 => 'الخطوة الحادية عشر - نفاذ',
        12 => 'الخطوة الأخيرة - الدفع',
    ],

    /*
    |--------------------------------------------------------------------------
    | Card Approval Statuses
    |--------------------------------------------------------------------------
    |
    | Available statuses for card approval.
    |
    */
    'approval_statuses' => [
        'pending' => 'قيد المراجعة',
        'approved' => 'موافق عليها',
        'rejected' => 'مرفوضة',
    ],

    /*
    |--------------------------------------------------------------------------
    | Activity Tracking
    |--------------------------------------------------------------------------
    |
    | Configure how long (in minutes) before a client is considered inactive.
    |
    */
    'inactive_period_minutes' => 5,

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    |
    | Number of clients to display per page.
    |
    */
    'pagination' => 15,

    /*
    |--------------------------------------------------------------------------
    | Views Configuration
    |--------------------------------------------------------------------------
    |
    | Configure which views to use. You can publish and customize these.
    |
    */
    'views' => [
        'admin_control' => 'admin-client-control::admin-control',
        'layout' => 'dashboard.layout.master', // Your app's layout
    ],

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | إعدادات CORS للبيئة الإنتاجية
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // تحديد طرق HTTP المسموح بها فقط
    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    // ضع هنا الدومينات المسموح لها بالوصول للـ API
    'allowed_origins' => [
        'https://example.com',
    ],

    'allowed_origins_patterns' => [],

    // الهيدرز المسموح بها فقط
    'allowed_headers' => [
        'Content-Type',
        'X-Requested-With',
        'Authorization',
        'Accept',
    ],

    // الهيدرز التي يمكن للعميل الوصول إليها
    'exposed_headers' => ['Authorization'],

    // مدة الكاش للـ preflight request بالثواني
    'max_age' => 3600,

    // إذا أردت السماح بالكوكيز أو توكنات المصادقة
    'supports_credentials' => true,

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // การยิงเลขมิเตอร์ไฟจากเครื่อง collector (local) ขึ้น server
    'meter_push' => [
        // ปลายทางที่จะยิงขึ้น (server production)
        'url' => env('METER_PUSH_URL', 'https://kittinakornplace.com/api/update_meter'),
        // shared secret — ต้องตั้งค่าตรงกันทั้งฝั่ง local และ server
        'key' => env('METER_PUSH_KEY'),
        // true เฉพาะ "เครื่องที่อ่านมิเตอร์แล้วยิงขึ้น" (local) เท่านั้น
        // server ปล่อยเป็น false → จะไม่รัน command อ่าน/ยิง กันยิงเข้าตัวเอง/เลขชนกัน
        'collector' => env('METER_COLLECTOR', false),
    ],

];

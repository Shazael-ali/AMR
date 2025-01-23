<?php

return function () {
    return [
        'jwt.key.secret' => env('JWT_KEY_SECRET'),
        'jwt.expiration.days' => env('JWT_EXPIRATION_DAYS', 30),
        'expire' => YII_EXPIRATION,
        'cms_type' => require __DIR__ . '/cms/type.php',
        'languages' => array_map(fn ($code) => ['value' => $code, 'label' => languageName($code)], explode(",", env("APP_LANGUAGES"))),
        'senderEmail' => env('EMAIL_SENDER_EMAIL'),
        'senderName' => env('EMAIL_SENDER_NAME'),
        'receiverEmail' => env('EMAIL_RECEIVER_EMAIL'),
        'receiverName' => env('EMAIL_RECEIVER_NAME'),
        'lwu_senderEmail' => env('EMAIL_SENDER_EMAIL_LWU'),
        'lwu_senderName' => env('EMAIL_SENDER_NAME_LWU'),
        'lwu_senderFromName' => env('EMAIL_SENDER_FROM_NAME_LWU'),
        'sch_senderEmail' => env('EMAIL_SENDER_EMAIL_SCHEDULE'),
        'sch_senderName' => env('EMAIL_SENDER_NAME_SCHEDULE'),
        'sch_senderFromName' => env('EMAIL_SENDER_FROM_NAME_SCHEDULE'),
        'book_senderEmail' => env('EMAIL_SENDER_EMAIL_BOOKING'),
        'book_senderName' => env('EMAIL_SENDER_NAME_BOOKING'),
        'book_senderFromName' => env('EMAIL_SENDER_FROM_NAME_BOOKING'),
        'career_senderEmail' => env('EMAIL_SENDER_EMAIL_CAREER'),
        'career_senderName' => env('EMAIL_SENDER_NAME_CAREER'),
        'career_senderFromName' => env('EMAIL_SENDER_FROM_NAME_CAREER'),
        'register_senderName'=>env('EMAIL_SENDER_NAME_REG'),
        'register_senderEmail'=>env('EMAIL_SENDER_EMAIL_REG'),
        'captchaSecretKey' => env('RECAPTCHA_SECRETE_KEY'),
        'amr_access_token' => env('AMR_ACCESS_TOKEN')


    ];
};

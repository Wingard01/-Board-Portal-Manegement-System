<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'name' => 'Service COPS Board Portal',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],

    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],

    /** ==================== COMPONENTS ==================== **/
    'components' => [

        // 🟦 Google Calendar Integration
        'googleCalendar' => [
            'class' => 'app\components\GoogleCalendarService',
            'clientId' => '93161796359-jjrad6mke8clpb948p4m7lufrijrmd04.apps.googleusercontent.com',
            'clientSecret' => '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',
            'redirectUri' => 'http://localhost:8080/google-calendar/callback',
        ],

        // 🟦 URL Manager
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                // Meetings CRUD
                'meetings' => 'meetings/index',
                'meetings/create' => 'meetings/create',
                'meetings/view/<id:\d+>' => 'meetings/view',
                'meetings/update/<id:\d+>' => 'meetings/update',
                'meetings/delete/<id:\d+>' => 'meetings/delete',
                'meetings/sync-to-calendar/<id:\d+>' => 'meetings/sync-to-calendar',
                'meetings/send-notification/<id:\d+>' => 'meetings/send-notification',
                'meetings/download-ics/<id:\d+>' => 'meetings/download-ics',

                // Reports routes
                'reports' => 'reports/index',
                'reports/<action:\w+>' => 'reports/<action>',
                

                // Google Calendar routes
                'google-calendar/auth' => 'google-calendar/auth',
                'google-calendar/callback' => 'google-calendar/callback',
                'google-calendar/connect' => 'google-calendar/connect',
                'google-calendar/events' => 'google-calendar/events',
                'google-calendar/status' => 'google-calendar/status',
                'google-calendar/disconnect' => 'google-calendar/disconnect',
                'google-calendar/test' => 'google-calendar/test',

                // Default route
                '' => 'site/index',
            ],
        ],

        // 🟦 Request
        'request' => [
            'cookieValidationKey' => 'Hlk24G221wWJvbJsrwu0X_4L2zGqwkq3', // change in production
            'enableCsrfValidation' => true,
            'enableCookieValidation' => true,
        ],

        /** 🟦 Cache **/
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        /** 🟦 User Authentication **/
        'user' => [
            'identityClass' => 'app\models\User', // ✅ Fixed class name
            'enableAutoLogin' => true,
            'loginUrl' => ['site/login'], // ✅ Avoid redirect loops
            
        ],

        /** 🟦 Error Handling **/
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        /** 🟦 Mailer (Gmail SMTP) - CORRECTED **/
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => false, // set true for testing (no real email)
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'smtp.gmail.com',
                'username' => 'boardportal79@gmail.com',
                'password' => 'zlkf ucdo lczj pjmp',
                'port' => '587',
                'encryption' => 'tls',
            ],
        ],

        /** 🟦 Custom Notification Mailer **/
        'notificationMailer' => [
            'class' => 'app\components\Mailer',
        ],

        /** 🟦 PDF Generator **/
        'pdf' => [
            'class' => 'app\components\PdfComponent',
        ],

        /** 🟦 Google Calendar Integration **/
        'googleCalendar' => [
            'class' => 'app\components\GoogleCalendarService',
            'clientId' => '93161796359-jjrad6mke8clpb948p4m7lufrijrmd04.apps.googleusercontent.com',
            'clientSecret' => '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',
            'redirectUri' => 'http://localhost:8080/google-calendar/callback', // must match Google API credentials
        ],

        /** 🟦 Session **/
        'session' => [
            'class' => 'yii\web\Session',
            'timeout' => 3600, // 1 hour
        ],

        /** 🟦 Logging **/
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],

        /** 🟦 Database **/
        'db' => $db,

        /** 🟦 Authorization Manager (RBAC) **/
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
        ],

        /** 🟦 URL Manager **/
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                // 🔹 Site Routes
                '' => 'site/index',
                'login' => 'site/login',
                'logout' => 'site/logout',
                'dashboard' => 'site/dashboard',
                'contact' => 'site/contact',
                'about' => 'site/about',
                'forgot-password' => 'site/request-password-reset',
                'request-password-reset' => 'site/request-password-reset',
                'reset-password/<token:.+>' => 'site/reset-password',

                // 🔹 Meetings Routes
                'meetings' => 'meetings/index',
                'meetings/create' => 'meetings/create',
                'meetings/get-meetings' => 'meetings/get-meetings',
                'meetings/view/<id:\d+>' => 'meetings/view',
                'meetings/update/<id:\d+>' => 'meetings/update',
                'meetings/delete/<id:\d+>' => 'meetings/delete',
                'meetings/sync-to-calendar/<id:\d+>' => 'meetings/sync-to-calendar',
                'meetings/send-notification/<id:\d+>' => 'meetings/send-notification',
                'meetings/download-ics/<id:\d+>' => 'meetings/download-ics',

                // 🔹 Reports Routes
                'reports' => 'reports/index',
                'reports/<action:\w+>' => 'reports/<action>',

                // 🔹 Google Calendar Routes
                'google-calendar/auth' => 'google-calendar/auth',
                'google-calendar/callback' => 'google-calendar/callback',
                'google-calendar/connect' => 'google-calendar/connect',
                'google-calendar/events' => 'google-calendar/events',
                'google-calendar/status' => 'google-calendar/status',
                'google-calendar/disconnect' => 'google-calendar/disconnect',
                'google-calendar/test' => 'google-calendar/test',

                // 🔹 Generic Fallback
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
            ],
        ],
    ],

    /** ==================== PARAMETERS ==================== **/
    'params' => array_merge($params, [
        'reportSettings' => [
            'defaultYear' => date('Y'),
            'pageSize' => 50,
            'exportFormats' => ['pdf', 'excel'],
        ],
    ]),
];

/** ==================== DEVELOPMENT MODULES ==================== **/
if (YII_ENV_DEV) {
    // Debug Module
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        'allowedIPs' => ['127.0.0.1', '::1', '192.168.*.*'],
    ];

    // Gii Module
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'allowedIPs' => ['127.0.0.1', '::1', '192.168.*.*'],
    ];
}

return $config;
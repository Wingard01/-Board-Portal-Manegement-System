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

        // 🟦 Google Calendar Integration Service
        'googleCalendar' => [
            'class' => 'app\components\GoogleCalendarService',
            'clientId' => '93161796359-jjrad6mke8clpb948p4m7lufrijrmd04.apps.googleusercontent.com',
            'clientSecret' => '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',
            'redirectUri' => 'http://localhost:8080/google-calendar/callback', // Match OAuth redirect URI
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

                // Google Calendar Routes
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
            'cookieValidationKey' => 'Hlk24G221wWJvbJsrwu0X_4L2zGqwkq3',
        ],

        // 🟦 Cache
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        // 🟦 User Authentication
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],

        // 🟦 Error Handler
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        // 🟦 Mailer (SMTP)
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => false, // set to false to send real emails
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'smtp.gmail.com',
                'username' => 'boardportal79@gmail.com',
                'password' => 'zlkf ucdo lczj pjmp',
                'port' => '587',
                'encryption' => 'tls',
            ],
        ],

        // 🟦 Custom Notification Mailer
        'notificationMailer' => [
            'class' => 'app\components\Mailer',
        ],

        // 🟦 PDF Generator
        'pdf' => [
            'class' => 'app\components\PdfComponent',
        ],

        // 🟦 Logging
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],

        // 🟦 Database
        'db' => $db,

        // 🟦 Authorization Manager (RBAC)
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
        ],
    ],

    /** ==================== PARAMS ==================== **/
    'params' => array_merge($params, [
        'reportSettings' => [
            'defaultYear' => date('Y'),
            'pageSize' => 50,
            'exportFormats' => ['pdf', 'excel'],
        ],
    ]),
];

/** ==================== DEVELOPMENT TOOLS ==================== **/
if (YII_ENV_DEV) {
    // Debug Module
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    // Gii Module
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;

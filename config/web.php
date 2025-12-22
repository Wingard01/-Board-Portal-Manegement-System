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

    'components' => [

        /** 🟦 Google Calendar Integration (ONE COPY ONLY) **/
        'googleCalendar' => [
            'class' => 'app\components\GoogleCalendarService',
            'clientId' => '93161796359-jjrad6mke8clpb948p4m7lufrijrmd04.apps.googleusercontent.com',
            'clientSecret' => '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',
            'redirectUri' => 'http://localhost:8080/google-calendar/callback',
        ],

        /** 🟦 URL Manager (ONE COPY ONLY) **/
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                '' => 'site/index',
                'login' => 'site/login',
                'logout' => 'site/logout',
                'dashboard' => 'site/dashboard',

                // Meetings
                'meetings' => 'meetings/index',
                'meetings/create' => 'meetings/create',
                'meetings/view/<id:\d+>' => 'meetings/view',
                'meetings/update/<id:\d+>' => 'meetings/update',
                'meetings/delete/<id:\d+>' => 'meetings/delete',
                'meetings/sync-to-calendar/<id:\d+>' => 'meetings/sync-to-calendar',
                'meetings/send-notification/<id:\d+>' => 'meetings/send-notification',
                'meetings/download-ics/<id:\d+>' => 'meetings/download-ics',

                // Reports
                'reports' => 'reports/index',
                'reports/<action:\w+>' => 'reports/<action>',

                // Google Calendar
                'google-calendar/auth' => 'google-calendar/auth',
                'google-calendar/callback' => 'google-calendar/callback',
                'google-calendar/connect' => 'google-calendar/connect',
                'google-calendar/events' => 'google-calendar/events',
                'google-calendar/status' => 'google-calendar/status',
                'google-calendar/disconnect' => 'google-calendar/disconnect',
                'google-calendar/test' => 'google-calendar/test',

                // Fallback
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
            ],
        ],

        /** 🟦 Request **/
        'request' => [
            'cookieValidationKey' => 'Hlk24G221wWJvbJsrwu0X_4L2zGqwkq3',
            'enableCsrfValidation' => true,
            'enableCookieValidation' => true,
        ],

        /** 🟦 Cache **/
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        /** 🟦 Error Handling **/
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        /** 🟦 Mailer **/
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => false,
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'smtp.gmail.com',
                'username' => 'boardportal79@gmail.com',
                'password' => 'avkd kjnl jqkt ikil',
                'port' => 587,
                'encryption' => 'tls',
            ],
        ],

        /** 🟦 Notification Mailer **/
        'notificationMailer' => [
            'class' => 'app\components\Mailer',
        ],

        /** 🟦 PDF Generator **/
        'pdf' => [
            'class' => 'app\components\PdfComponent',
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

        /** 🟦 Authentication **/
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => false,
            'authTimeout' => 1800, // 30 minutes
            'loginUrl' => ['site/index'],
        ],

        /** 🟦 Session Timeout **/
        'session' => [
            'class' => 'yii\web\Session',
            'timeout' => 1800,
        ],

        /** 🟦 Database **/
        'db' => $db,

        /** 🟦 RBAC **/
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
        ],
    ],

    'params' => array_merge($params, [
        'reportSettings' => [
            'defaultYear' => date('Y'),
            'pageSize' => 50,
            'exportFormats' => ['pdf', 'excel'],
        ],
    ]),
];

/** DEV MODULES **/
if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        'allowedIPs' => ['127.0.0.1', '::1', '192.168.*.*'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'allowedIPs' => ['127.0.0.1', '::1', '192.168.*.*'],
    ];
}

return $config;

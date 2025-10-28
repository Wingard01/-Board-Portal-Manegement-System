<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic-console',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'app\commands',

    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
        '@tests' => '@app/tests',
    ],

    'components' => [
        /** 🟦 Cache **/
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        /** 🟦 Logging **/
        'log' => [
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
            // Optional: specify tables if you customized them
            // 'itemTable' => '{{%auth_item}}',
            // 'assignmentTable' => '{{%auth_assignment}}',
        ],
    ],

    /** 🟦 Application Parameters **/
    'params' => $params,

    /*
    // 🟩 Optional: Fixture generation for testing
    'controllerMap' => [
        'fixture' => [
            'class' => 'yii\faker\FixtureController',
        ],
    ],
    */
];

/** ==================== DEVELOPMENT TOOLS ==================== **/
if (YII_ENV_DEV) {
    // Debug Module (optional in console apps)
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    // Gii Code Generator (optional in console)
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;

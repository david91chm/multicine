<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    //require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-api',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'api\controllers',
	'homeUrl' => '/multicine/api',
	'language'=>'es',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
			'baseUrl' => '/multicine/api',
			'parsers' => [
                'application/json' => 'yii\web\JsonParser'
            ]
        ],
		'response' => [
			'format' => yii\web\Response::FORMAT_JSON,
            'charset' => 'UTF-8',
		],
        'user' => [ 
            'identityClass' => 'common\models\User',
			'enableSession'=>false, 
            'enableAutoLogin' => true,
			'loginUrl'=>null,
            'identityCookie' => ['name' => '_identity-api', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                /*'<controller:\w+>/<id:\d+>' => '<controller>/view',*/
				//'<controller:[\w-]+>/<action:\w+>/<id:\d+>'=>'<controller>/<action>',
				[
					'class' => 'yii\rest\UrlRule',
					'controller' => 'account',
					'pluralize' => false,
					'extraPatterns'=>['POST register'=>'login/create', 'GET key'=>'key', 'POST activate'=>'activate', 'account-user']
				],
				[
					'class' => 'yii\rest\UrlRule',
					'controller' => 'login',
					'pluralize' => false,
					'extraPatterns'=>['POST register'=>'login/create']
				],
				[
					'class' => 'yii\rest\UrlRule', 'controller' => 'provider', 'pluralize' => false,
					'extraPatterns'=>[
						'GET list-schedule'=>'list-schedule',
						'POST add-schedule'=>'add-schedule',
						'GET list-schedule-config'=>'list-schedule-config',
						'GET list-schedule-view'=>'list-schedule-view',
						'PUT update-schedule'=>'update-schedule',
						'DELETE delete-schedule'=>'delete-schedule'
					]
				],
				['class' => 'yii\rest\UrlRule', 'controller' => 'category', 'pluralize' => false],
            	['class' => 'yii\rest\UrlRule', 'controller' => 'attributes', 'pluralize' => false],
            	[
            		'class' => 'yii\rest\UrlRule',
            		'controller' => 'product',
            		'pluralize' => false,
            		'extraPatterns'=> [
            			'POST addattribute',
            			'PUT upattribute'=>'upattribute',
            			'DELETE delete-gallery'=>'delete-attribute',
            			'GET search' => 'search',
            			'GET list' => 'list',
            			'POST add-gallery'=>'add-gallery',
            			'POST add-gallery'=>'add-gallery',
            			'PUT update-gallery'=>'update-gallery',
            			'DELETE delete-gallery'=>'delete-gallery',
            			'POST add-point'=>'add-point',
            			'DELETE delete-point'=>'delete-point'
            		]
            	],
            	['class' => 'yii\rest\UrlRule', 'controller' => 'maker', 'pluralize' => false,
            		'extraPatterns'=>[
            			'GET list'=>'list'
            		]
            	],
            	[
            		'class' => 'yii\rest\UrlRule',
            		'controller' => 'order',
            		'pluralize' => false,
            		'extraPatterns'=>[
            			'GET detail'=>'detail'
            		]
            	],
            	['class' => 'yii\rest\UrlRule', 'controller' => 'files', 'pluralize' => false],
            	['class' => 'yii\rest\UrlRule', 'controller' => 'promo', 'pluralize' => false],
            	['class' => 'yii\rest\UrlRule', 'controller' => 'biker', 'pluralize' => false],
            	['class' => 'yii\rest\UrlRule', 'controller' => 'business-category', 'pluralize' => false],
				[
					'class' => 'yii\rest\UrlRule',
					'controller' => 'countries',
					'pluralize' => false,
					'extraPatterns'=> [
						'GET states'=>'states',
						'POST states'=>'add-states',
						'GET cities'=>'cities',
						'POST cities'=>'add-cities'
					]
				],
				[
					'class' => 'yii\rest\UrlRule',
					'controller' => 'works',
					'pluralize' => false
				]
            ],
        ],
        
    ],
    'params' => $params,
];

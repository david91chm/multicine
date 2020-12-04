<?php
return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
		'urlBack' => [
			'class' => 'yii\web\UrlManager',
			'baseUrl' => '/multicine/admin',
			'enablePrettyUrl' => true,
			'showScriptName' => false,
		],
    	'urlApi' => [
    		'class' => 'yii\web\UrlManager',
    		'baseUrl' => '/multicine/api',
    		'enablePrettyUrl' => true,
    		'showScriptName' => false,
    		'rules' => [
    			'page/<url:[\w- ]+>' => 'site/page',
    		],
    	],
		'urlFront' => [
			'class' => 'yii\web\UrlManager',
			'baseUrl' => '/multicine',
			'enablePrettyUrl' => true,
            'showScriptName' => false,
			'rules' => [
				'page/<url:[\w- ]+>' => 'site/page',
            ],
		],
		'urlMedia' => [
			'class' => 'yii\web\UrlManager',
			'baseUrl' => '/insumos/media',
			'enablePrettyUrl' => true,
            'showScriptName' => false,
			'rules' => [
            ],
		],
    ],
];

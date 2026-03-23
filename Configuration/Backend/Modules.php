<?php
return [
    'web_t3cmsproconfig' => [
        'parent' => 'web',
        'position' => [],
        'access' => 'user,group',
        'iconIdentifier' => 't3cmspro-module-main',
        'path' => '/module/web/t3cmspro-config',
        'labels' => 'LLL:EXT:t3cmspro/Resources/Private/Language/locallang_mod.xlf',
        'extensionName' => 'T3cmspro',
        'controllerActions' => [
            \Eckelsoft\T3cmspro\Controller\ConfigController::class => [
                'index', 'save'
            ],
        ],
    ],
];

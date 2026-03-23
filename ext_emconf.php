<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'T3cmspro by eckelsoft',
    'description' => 'Enables TYPO3 themes 222',
    'category' => 'plugin',
    'author' => 'Eckelsoft',
    'state' => 'alpha',
    'clearCacheOnLoad' => 0,
    'version' => '1.0.0',
    'constraints' => [
        'depends' => [
            'typo3' => '13.0.0-13.4.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
    'autoload' => [
        'psr-4' => [
            'Eckelsoft\\T3cmspro\\' => 'Classes/',
        ],
    ],
];

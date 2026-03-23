<?php
defined('TYPO3') or die();

$temporaryColumns = [
    't3themes_conf' => [
        'exclude' => 1,
        'label' => 'T3cms Pro Configuration (JSON)',
        'config' => [
            'type' => 'text',
            'renderType' => 'codeEditor',
            'format' => 'json',
        ],
    ],
];

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTCAColumns('pages', $temporaryColumns);
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addToAllTCAtypes('pages', 't3themes_conf', '', 'after:title');

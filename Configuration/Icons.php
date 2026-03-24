<?php
declare(strict_types=1);

use TYPO3\CMS\Core\Imaging\IconProvider\BitmapIconProvider;
use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    't3cmspro-module-main' => [
        'provider' => BitmapIconProvider::class, 
        'source' => 'EXT:t3cmspro/Resources/Public/Icons/Icon.png',
    ],
];

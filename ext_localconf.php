<?php
defined('TYPO3') || die('Access denied.');

call_user_func(function() {
    if (\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::isLoaded('flux')) {
        \FluidTYPO3\Flux\Core::registerProviderExtensionKey('t3cmspro', 'Content');
    }
});

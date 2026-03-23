<?php
declare(strict_types=1);

namespace Eckelsoft\T3cmspro\DataProcessing;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\RootlineUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

class ThemeConfigProcessor implements DataProcessorInterface
{
    public function process(ContentObjectRenderer $cObj, array $contentObjectConfiguration, array $processorConfiguration, array $processedData): array
    {
        $pageId = (int)($processedData['data']['uid'] ?? $cObj->data['uid']);
        $variableName = $cObj->stdWrapValue('as', $processorConfiguration) ?: 'theme';
        $rootline = GeneralUtility::makeInstance(RootlineUtility::class, $pageId)->get();
        $finalConf = [];
        if (!empty($rootline)) {
            foreach (array_reverse($rootline) as $page) {
                if (!empty($page['t3themes_conf'])) {
                    $pageConf = json_decode((string)$page['t3themes_conf'], true);
                    if (is_array($pageConf)) {
                        $cleanPageConf = array_filter($pageConf, function($v) {
                            return $v !== 'empty' && $v !== '';
                        });
                        $finalConf = array_replace($finalConf, $cleanPageConf);
                    }
                }
            }
        }
        $processedData[$variableName] = $finalConf;
        return $processedData;
    }
}

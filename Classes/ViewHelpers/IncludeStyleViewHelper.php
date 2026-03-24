<?php
declare(strict_types=1);

namespace Eckelsoft\T3cmspro\ViewHelpers;

use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class IncludeStyleViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('name', 'string', 'Unique identifier', true);
        $this->registerArgument('css', 'string', 'CSS Code', false);
    }

    public function render(): void
    {
        $name = (string)$this->arguments['name'];
        $css = (string)($this->arguments['css'] ?: $this->renderChildren());

        if (!empty($css)) {
            /** @var PageRenderer $pageRenderer */
            $pageRenderer = GeneralUtility::makeInstance(PageRenderer::class);
            $pageRenderer->addCssInlineBlock($name, $css);
        }
    }
}

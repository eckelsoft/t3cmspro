<?php
declare(strict_types=1);

namespace Eckelsoft\T3cmspro\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use Doctrine\DBAL\ParameterType;

class ConfigController extends ActionController
{
    public function indexAction(): ResponseInterface
    {
        $pageUid = (int)($this->request->getQueryParams()['id'] ?? 0);
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable('pages');
        $currentPage = $queryBuilder->select('*')
            ->from('pages')
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($pageUid, ParameterType::INTEGER)))
            ->executeQuery()
            ->fetchAssociative() ?: [];
            
        $conf = json_decode((string)($currentPage['t3themes_conf'] ?? ''), true) ?: [];
        $this->view->assignMultiple(['currentPage' => $currentPage, 'conf' => $conf, 'pageUid' => $pageUid]);
        return $this->htmlResponse();
    }

    public function saveAction(): ResponseInterface
    {
        $args = $this->request->getArguments();
        $uid = (int)($args['uid'] ?? $args['id'] ?? 0);
        $settings = $args['settings'] ?? [];
        
        if ($uid > 0) {
            $jsonValue = !empty($settings) ? json_encode($settings) : '';
            $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable('pages');
            $queryBuilder->update('pages')
                ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($uid, ParameterType::INTEGER)))
                ->set('t3themes_conf', $jsonValue)
                ->executeStatement();
        }
        
        return $this->redirect('index', null, null, ['id' => $uid]);
    }
}

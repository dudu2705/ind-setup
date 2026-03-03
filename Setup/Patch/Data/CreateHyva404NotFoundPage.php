<?php
/**
 * Indaus Setup
 *
 * @author Toan Vu <toan.vu@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Cms\Model\PageFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Module\Dir;

/**
 * Class CreateHyva404NotFoundPage
 */
class CreateHyva404NotFoundPage extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     */
    public function apply(): void
    {
        $title = '404 Page not found';
        $identifier = 'hyva-404-not-found';
        $contentHeading = 'Page not found';
        $contentPath = 'hyva_404-not-found.txt';
        $page = $this->pageFactory->create();
        $this->pageResourceModel->load($page, $identifier, 'identifier');
        $pageContent = file_get_contents(
            sprintf(
                '%s/migration/pages/' . $contentPath,
                $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
            )
        );
        if (!$page->getId()) {
            $pageModel = $this->pageFactory->create()
                ->setTitle($title)
                ->setContentHeading($contentHeading)
                ->setIsSearchable(1)
                ->setIdentifier($identifier)
                ->setPageLayout('cms-full-width')
                ->setIsActive(true)
                ->setContent($pageContent);
            $pageModel->setStoreId(0);
            $this->pageRepository->save($pageModel);
        }
    }
}

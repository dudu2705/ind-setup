<?php
/**
 * Indaus Setup
 *
 * @author Lam Pham <lam.pham@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Module\Dir;

/**
 * Class CreatePrivacyPolicyPage
 */
class CreatePrivacyPolicyPage extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $title = 'Privacy Policy';
        $identifier = 'privacy-policy';
        $contentPath = 'privacy-policy_page.txt';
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
                ->setContentHeading($title)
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

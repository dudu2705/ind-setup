<?php
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Cms\Model\PageFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Module\Dir;

/**
 * Class UpdateFaqPaymentPage
 */
class UpdateFaqPaymentPage extends AbstractDataCmsPatch
{
    /**
     * @inheritDoc
     */
    public function apply(): void
    {
        $cssPath = 'hyva_payment_frequently_asked_questions.txt';
        $contentPath = 'hyva_payment_frequently_asked_questions.txt';
        $tailwindContent = file_get_contents(
            sprintf(
                '%s/migration/tailwindcss/'.$cssPath,
                $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
            )
        );

        $pageContent = file_get_contents(
            sprintf(
                '%s/migration/pages/' . $contentPath,
                $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
            )
        );

        $params = [
            'identifier' => 'payment-frequently-asked-questions',
            'content' => $pageContent,
            'tailwindcss' => [
                'frontend/Indaus_Hyva/base' => $tailwindContent,
                'frontend/Indaus_Hyva/b2b' => $tailwindContent,
            ]
        ];

        $this->updateCmsPage($params);
    }
}

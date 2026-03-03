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
use Magento\Framework\Module\Dir;

/**
 * Class UpdateFaqDeliveryPage
 */
class UpdateFaqDeliveryPage extends AbstractDataCmsPatch
{
    /**
     * @inheritDoc
     */
    public function apply(): void
    {
        $cssPath = 'hyva_delivery_frequently_asked_questions.txt';
        $contentPath = 'hyva_delivery_frequently_asked_questions.txt';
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
            'identifier' => 'delivery-frequently-asked-questions',
            'content' => $pageContent,
            'tailwindcss' => [
                'frontend/Indaus_Hyva/base' => $tailwindContent,
                'frontend/Indaus_Hyva/b2b' => $tailwindContent,
            ]
        ];

        $this->updateCmsPage($params);
    }
}

<?php
/**
 * Indaus Setup
 *
 * @author Thang Nguyen <thang.nguyen@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */

declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Framework\Module\Dir;

/**
 * Class UpdateContactIndependenceAustraliaPage
 */
class UpdateContactIndependenceAustraliaPage extends AbstractDataCmsPatch
{
    /**
     * @inheritDoc
     */
    public function apply(): void
    {
        $cssPath = 'contact_independence_australia.txt';
        $contentPath = 'contact_independence_australia.txt';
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
            'identifier' => 'contact-independence-australia',
            'content' => $pageContent,
            'tailwindcss' => [
                'frontend/Indaus_Hyva/base' => $tailwindContent,
                'frontend/Indaus_Hyva/b2b' => $tailwindContent,
            ]
        ];

        $this->updateCmsPage($params);
    }
}

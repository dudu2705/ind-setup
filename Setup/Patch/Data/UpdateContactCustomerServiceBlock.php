<?php
/**
 * Indaus Setup
 *
 * @author Duong Nguyen <duong.nguyen@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */

declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Framework\Module\Dir;

/**
 * Class UpdateContactCustomerServiceBlock
 */
class UpdateContactCustomerServiceBlock extends AbstractDataCmsPatch
{
    /**
     * @inheritDoc
     */
    public function apply(): void
    {
        $contentPath = 'contact_customer_service.txt';
        $blockContent = file_get_contents(
            sprintf(
                '%s/migration/blocks/' . $contentPath,
                $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
            )
        );

        $params = [
            'identifier' => 'contact_customer_service',
            'content' => $blockContent
        ];

        $this->updateCmsBlock($params);
    }
}

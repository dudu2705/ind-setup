<?php
/**
 * Indaus Setup
 *
 * @author Duong Nguyen Viet <duong.nguyen@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Class CreateHyvaCustomerTypeLockedMessage
 */
class CreateHyvaCustomerTypeLockedMessage extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $params = [
            'title'=> 'Hyva Customer type locked message',
            'identifier' => 'hyva_customer_type_locked_message',
            'content_path' => 'hyva_customer_type_locked_message.txt'
        ];

        $this->createCmsBlock($params);
    }
}

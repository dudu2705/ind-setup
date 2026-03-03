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
 * Class CreateHyvaCheckoutSuccessCreateAccountCmsBlock
 */
class CreateHyvaCheckoutSuccessCreateAccountCmsBlock extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $params = [
            'title' => 'Hyva Checkout Success Create Account Section',
            'identifier' => 'hyva_checkout_success_create_account_section',
            'content_path' => 'hyva_checkout_success_create_account_section.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme' => 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_checkout_success_create_account_section.txt'
                ]
            ]
        ];

        $this->createCmsBlock($params, [self::B2C_STORE_CODE]);
    }
}

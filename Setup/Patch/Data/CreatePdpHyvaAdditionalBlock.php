<?php
/**
 * Indaus Setup
 *
 * @author Trung Vu <trung.vu@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Class CreatePdpHyvaAdditionalBlock
 */
class CreatePdpHyvaAdditionalBlock extends AbstractDataCmsPatch
{
    private const HYVA_PDP_BLOCK_LIST = [
        [
            'title' => 'Hyva PDP About Us Block',
            'identifier' => 'hyva_pdp_about_us_block',
            'content_path' => 'hyva_pdp_about_us.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme' => 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_pdp_about_us_block.txt',
                ],
                'ia_b2b' => [
                    'theme' => 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_pdp_about_us_block.txt',
                ]
            ]
        ],
        [
            'title' => 'Hyva PDP Shipping and Return',
            'identifier' => 'hyva_pdp_shipping_and_return',
            'content_path' => 'hyva_pdp_shipping_and_return.txt',
            'css' => 'hyva_pdp_shipping_and_return_block.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme' => 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_pdp_shipping_and_return_block.txt',
                ],
                'ia_b2b' => [
                    'theme' => 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_pdp_shipping_and_return_block.txt',
                ]
            ]
        ]
    ];

    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        foreach (self::HYVA_PDP_BLOCK_LIST as $blockData) {
            $this->createCmsBlock($blockData);
        }
    }
}

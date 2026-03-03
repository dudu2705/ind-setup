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
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Class CreateFooterBottomCmsBlock
 */
class CreateFooterBottomCmsBlock extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $b2cBottom = [
            'title'=> 'Hyva Footer Bottom',
            'identifier' => 'hyva_footer_bottom',
            'content_path' => 'hyva_footer_bottom_b2c.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme'=> 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_footer_bottom_b2c.txt'
                ]
            ]
        ];
        $this->createCmsBlock($b2cBottom, [AbstractDataCmsPatch::B2C_STORE_CODE]);

        $b2bBottom = [
            'title'=> 'Hyva Footer Bottom',
            'identifier' => 'hyva_footer_bottom',
            'content_path' => 'hyva_footer_bottom_b2b.txt',
            'tailwindcss' => [
                'ia_b2b' => [
                    'theme'=> 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_footer_bottom_b2b.txt'
                ]
            ]
        ];

        $this->createCmsBlock($b2bBottom, [AbstractDataCmsPatch::B2B_STORE_CODE]);
    }
}

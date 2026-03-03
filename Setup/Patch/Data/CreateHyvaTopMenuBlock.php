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
 * Class CreateHyvaTopMenuBlock.php
 */
class CreateHyvaTopMenuBlock extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $topMenuB2C = [
            'title' => 'Hyva Top Menu',
            'identifier' => 'hyva-top-menu',
            'content_path' => 'hyva_top_menu_b2c.txt'
        ];

        $this->createCmsBlock($topMenuB2C, [AbstractDataCmsPatch::B2C_STORE_CODE]);

        $topMenuB2B = [
            'title' => 'Hyva Top Menu',
            'identifier' => 'hyva-top-menu',
            'content_path' => 'hyva_top_menu_b2b.txt',
            'tailwindcss' => [
                'ia_b2b' => [
                    'theme' => 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_top_menu_b2b.txt'
                ]
            ]
        ];

        $this->createCmsBlock($topMenuB2B, [AbstractDataCmsPatch::B2B_STORE_CODE]);
    }
}

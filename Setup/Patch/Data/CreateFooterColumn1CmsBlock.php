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
 * Class CreateFooterColumn1CmsBlock
 */
class CreateFooterColumn1CmsBlock extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $params = [
            'title'=> 'Hyva Footer Column 1',
            'identifier' => 'hyva_footer_column_1',
            'content_path' => 'hyva_footer_column_1.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme'=> 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_footer_column_1.txt'
                ],
                'ia_b2b' => [
                    'theme'=> 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_footer_column_1.txt'
                ]
            ]
        ];

        $this->createCmsBlock($params);
    }
}

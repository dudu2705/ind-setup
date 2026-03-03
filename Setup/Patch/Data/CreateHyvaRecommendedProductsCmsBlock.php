<?php
/**
 * Indaus Setup
 *
 * @author Giang Tran <giang.tran@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Class CreateHyvaRecommendedProductsCmsBlock
 */
class CreateHyvaRecommendedProductsCmsBlock extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $params = [
            'title' => 'Hyva Recommended Products Homepage',
            'identifier' => 'hyva_recommended_products_homepage',
            'content_path' => 'hyva_recommended_products_homepage.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme' => 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_recommended_products_homepage.txt'
                ],
                'ia_b2b' => [
                    'theme' => 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_recommended_products_homepage.txt'
                ]
            ]
        ];

        $this->createCmsBlock($params);
    }
}

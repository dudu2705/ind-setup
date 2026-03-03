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
 * Class CreateHyvaPromoHeadingFullWidthCmsBlock
 */
class CreateHyvaPromoHeadingFullWidthCmsBlock extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $params = [
            'title' => 'Hyva Promo Heading Full Width Homepage',
            'identifier' => 'hyva_promo_heading_fullwidth_homepage',
            'content_path' => 'hyva_promo_heading_fullwidth.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme' => 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_promo_heading_fullwidth.txt'
                ],
                'ia_b2b' => [
                    'theme' => 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_promo_heading_fullwidth.txt'
                ]
            ]
        ];

        $this->createCmsBlock($params);
    }
}

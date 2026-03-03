<?php
/**
 * Indaus Setup
 *
 * @author Thuy Nguyen <thuy.nguyen@balanceinternet.com.au>
 * * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Class CreateHyvaBannerSliderCmsBlock
 */
class UpdateHyvaBannerSliderCmsBlock extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $params = [
            'title' => 'Hyva Banner Slider Homepage',
            'identifier' => 'hyva_banner_slider_homepage',
            'content_path' => 'hyva_banner_slider_homepage.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme' => 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_banner_slider_homepage.txt'
                ],
                'ia_b2b' => [
                    'theme' => 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_banner_slider_homepage.txt'
                ]
            ]
        ];

        $this->createCmsBlock($params);
    }
}

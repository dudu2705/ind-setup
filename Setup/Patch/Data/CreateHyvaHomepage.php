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
use Magento\Cms\Model\PageFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * class CreateHyvaHomepage
 */
class CreateHyvaHomepage extends AbstractDataCmsPatch
{
    private const array HOME_PAGE_CMS_BLOCKS = [
        'hyva_banner_slider_homepage_guest',
        'hyva_banner_slider_homepage_customer',
        'hyva_prescription_info_homepage',
        'hyva_featured_products_homepage',
        'hyva_promo_heading_homepage',
        'hyva_top_selling_products_homepage',
        'hyva_promo_heading_fullwidth_homepage',
        'hyva_top_category',
        'hyva_fact_sheets_homepage',
        'hyva_recommended_products_homepage',
        'hyva_about_independence_australia_homepage',
        'hyva_satisfied_customers'
    ];

    /**
     * @inheritDoc
     */
    public function apply(): void
    {

        $b2cHomepage = [
            'title' => 'Hyva Homepage',
            'identifier' => 'hyva-homepage',
            'content_path' => 'hyva_homepage.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme' => 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_homepage.txt'
                ]
            ]
        ];
        $this->createCmsPage($b2cHomepage, [AbstractDataCmsPatch::B2C_STORE_CODE], self::HOME_PAGE_CMS_BLOCKS);

        $b2bHomepage = [
            'title' => 'Hyva Homepage',
            'identifier' => 'hyva-homepage',
            'content_path' => 'hyva_homepage_b2b.txt',
            'tailwindcss' => [
                'ia_b2b' => [
                    'theme' => 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_homepage.txt'
                ]
            ]
        ];

        $this->createCmsPage($b2bHomepage, [AbstractDataCmsPatch::B2B_STORE_CODE], self::HOME_PAGE_CMS_BLOCKS);

    }

    /**
     * @inheritDoc
     */
    public static function getDependencies(): array
    {
        return [
            CreateHyvaBannerSliderCmsBlockGuest::class,
            CreateHyvaBannerSliderCmsBlockCustomer::class,
            CreateHyvaPrescriptionInformationCmsBlock::class,
            CreateHyvaFeaturedProductsCmsBlock::class,
            CreateHyvaPromoHeadingCmsBlock::class,
            CreateHyvaTopSellingProductsCmsBlock::class,
            CreateHyvaPromoHeadingFullWidthCmsBlock::class,
            CreateHyvaShopByCategoryCmsBlock::class,
            CreateHyvaAboutINDCmsBlock::class,
            CreateHyvaFactSheetsHomepageCmsBlock::class,
            CreateHyvaRecommendedProductsCmsBlock::class,
            CreateHyvaSatisfiedCustomersBlock::class
        ];
    }
}

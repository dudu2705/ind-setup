<?php
/**
 * Indaust Setup
 *
 * @author Thuy Nguyen <thuy.nguyen@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Framework\Exception\LocalizedException;

/**
 * class CreateHyvaCategoryFaqCmsBlockSample
 */
class CreateHyvaCategoryFaqCmsBlockSample extends AbstractDataCmsPatch
{
    /**
     * @inheritDoc
     *
     * @throws LocalizedException
     */
    public function apply(): void
    {
        $params = [
            'title' => 'Category FAQ Continence Aids',
            'identifier' => 'hyva_category_faq_continence_aids',
            'content_path' => 'hyva_category_faq_continence_aids.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme' => 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_category_faq_continence_aids.txt'
                ],
                'ia_b2b' => [
                    'theme' => 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_category_faq_continence_aids.txt'
                ]
            ]
        ];

        $this->createCmsBlock($params);
    }
}

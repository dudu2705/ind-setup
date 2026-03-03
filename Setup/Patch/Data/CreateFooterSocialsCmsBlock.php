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
 * Class CreateFooterSocialsCmsBlock
 */
class CreateFooterSocialsCmsBlock extends AbstractDataCmsPatch
{
    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $params = [
            'title'=> 'Hyva Footer Socials',
            'identifier' => 'hyva_footer_socials',
            'content_path' => 'hyva_footer_socials.txt',
            'tailwindcss' => [
                'ia_b2c' => [
                    'theme'=> 'frontend/Indaus_Hyva/base',
                    'css' => 'hyva_footer_socials.txt'
                ],
                'ia_b2b' => [
                    'theme'=> 'frontend/Indaus_Hyva/b2b',
                    'css' => 'hyva_footer_socials.txt'
                ]
            ]
        ];

        $this->createCmsBlock($params);
    }
}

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

/**
 * class CreateHyvaHomepage
 */
class CreateReviewsPage extends AbstractDataCmsPatch
{
    /**
     * @inheritDoc
     */
    public function apply(): void
    {

        $b2cReviewsPage = [
            'title' => 'Reviews',
            'identifier' => 'reviews',
            'content_heading' => 'Online Product Reviews',
            'page_layout' => 'cms-full-width',
            'content_path' => 'reviews_page_b2c.txt'
        ];
        $this->createCmsPage($b2cReviewsPage, [AbstractDataCmsPatch::B2C_STORE_CODE]);

        $b2bReviewsPage = [
            'title' => 'Reviews',
            'identifier' => 'reviews',
            'content_heading' => 'Online Product Reviews',
            'page_layout' => 'cms-full-width',
            'content_path' => 'reviews_page_b2b.txt'
        ];

        $this->createCmsPage($b2bReviewsPage, [AbstractDataCmsPatch::B2B_STORE_CODE]);

    }
}

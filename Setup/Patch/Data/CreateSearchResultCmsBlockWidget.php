<?php
/**
 * Indaus Catalog
 *
 * @author Thuy Nguyen <thuy.nguyen@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * class CreateSearchResultCmsBlockWidget
 */
class CreateSearchResultCmsBlockWidget extends AbstractDataCmsPatch
{
    /**
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $params = [
            'theme' => 'Indaus_Hyva/base',
            'title' => 'CMS Block - Search Result',
            'block_id' => 'hyva_top_category',
            'sort_order' => 10,
            'page_groups' => [
                [
                    'page_group' => 'pages',
                    'pages' =>
                        [
                            'page_id' => null,
                            'page_group' => 'pages',
                            'layout_handle' => 'catalogsearch_result_index',
                            'for' => 'all',
                            'block' => 'content.bottom',
                            'template' => 'widget/static_block/default.phtml',
                        ]
                ]
            ]
        ];

        $this->createWidget($params);
    }
}

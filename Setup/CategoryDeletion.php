<?php
/**
 * Copyright © 2018 Balance Internet Pty., Ltd. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Indaus\Setup\Setup;

use Magento\Catalog\Model\CategoryFactory;
use Magento\Framework\Registry;
 
/**
 * Class CategoryDeletion
 * @package Project\Catalog
 */
class CategoryDeletion
{
    /** @var Registry $registry */
    private $registry;
 
 
    /** @var CategoryFactory $categoryFactory */
    protected $categoryFactory;
 
    /**
     * Category Deletion constructor.
     * @param CategoryFactory      $categoryFactory      Category Factory
     * @param Registry             $registry             Magento Registry
     */
    public function __construct(
        CategoryFactory             $categoryFactory,
        Registry                    $registry
    ) {
        $this->categoryFactory      = $categoryFactory;
        $this->registry             = $registry;
    }
 
 
    /**
     * Remove categories tree
     *
     * @return void
     */
    public function removeCategories()
    {
        $categories = $this->categoryFactory->create()->getCollection();
 
        $this->registry->register("isSecureArea", true);
        
        foreach($categories as $category) {
            if($category->getId() > 2) {
                try {
                    $category->delete();
                } catch(\Exception $e){
                    echo $e->getMessage();
                }
                
            }
        }
    }
 
}

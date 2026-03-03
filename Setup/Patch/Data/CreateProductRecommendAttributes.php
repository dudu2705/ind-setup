<?php
/**
 * Indaus Setup
 *
 * @author Dat Pham
 */

namespace Indaus\Setup\Setup\Patch\Data;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Indaus\Setup\Setup\Patch\Data\AddProductAndCategoryRecommendBlock;

class CreateProductRecommendAttributes implements DataPatchInterface
{
    const string PRODUCT_IA_CUSTOM_GROUP = 'IA Custom Attributes';
    private ModuleDataSetupInterface $moduleDataSetup;
    private EavSetupFactory $eavSetupFactory;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
    }

    public function apply(): void
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        $eavSetup = $this->eavSetupFactory->create([
            'setup' => $this->moduleDataSetup
        ]);

        $eavSetup->removeAttribute(Product::ENTITY, 'product_recommend_block');
        $eavSetup->removeAttribute(Category::ENTITY, 'product_recommend_block');

        $eavSetup->addAttribute(
            Product::ENTITY,
            'show_product_recommend',
            [
                'type' => 'int',
                'label' => 'Show Product Recommend',
                'input' => 'select',
                'required' => false,
                'sort_order' => 210,
                'source' => Boolean::class,
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'user_defined' => true,
                'default' => 1,
            ]
        );

        $entityTypeId = $eavSetup->getEntityTypeId(Product::ENTITY);
        $allAttributeSetIds = $eavSetup->getAllAttributeSetIds($entityTypeId);
        foreach ($allAttributeSetIds as $attributeSetId) {
            $groupId = $eavSetup->getAttributeGroupId($entityTypeId, $attributeSetId, self::PRODUCT_IA_CUSTOM_GROUP);
            $eavSetup->addAttributeToGroup(
                $entityTypeId,
                $attributeSetId,
                $groupId,
                'show_product_recommend',
                null
            );
        }

        $eavSetup->addAttribute(
            Category::ENTITY,
            'show_product_recommend',
            [
                'type' => 'int',
                'label' => 'Show Product Recommend',
                'input' => 'select',
                'source' => Boolean::class,
                'required' => false,
                'sort_order' => 210,
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'group' => 'General',
                'default' => 1,
            ]
        );

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }
}

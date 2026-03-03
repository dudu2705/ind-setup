<?php
/**
 * Indaus Setup
 *
 * @author Thuy Nguyen <thuy.nguyen@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Catalog\Setup\CategorySetupFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Cms\Model\GetBlockByIdentifier;

/**
 * class UpdateFactsheetForCategoryL1
 */
class UpdateFactsheetForCategoryL1 implements DataPatchInterface
{
    const string FACTSHEET_CATEGORY_ATTRIBUTE_NAME = 'factsheets_block';
    const string FACTSHEET_BLOCK_IDENTIFIER = 'hyva_fact_sheets';
    const array HYVA_STORES_CODE = ['ia_b2c', 'ia_b2b'];

    /**
     * @var ModuleDataSetupInterface
     */
    private ModuleDataSetupInterface $moduleDataSetup;

    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;

    /**
     * @var CategorySetupFactory
     */
    private CategorySetupFactory $categorySetupFactory;

    /**
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;

    /** @var GetBlockByIdentifier */
    private GetBlockByIdentifier $getBlockByIdentifier;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param CollectionFactory $collectionFactory
     * @param CategorySetupFactory $categorySetupFactory
     * @param StoreManagerInterface $storeManager
     * @param GetBlockByIdentifier $getBlockByIdentifier
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        CollectionFactory        $collectionFactory,
        CategorySetupFactory     $categorySetupFactory,
        StoreManagerInterface    $storeManager,
        GetBlockByIdentifier     $getBlockByIdentifier
    )
    {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->collectionFactory = $collectionFactory;
        $this->categorySetupFactory = $categorySetupFactory;
        $this->storeManager = $storeManager;
        $this->getBlockByIdentifier = $getBlockByIdentifier;
    }

    /**
     * @return void
     *
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $connection = $this->moduleDataSetup->getConnection();
        $connection->startSetup();
        $categoryVarcharTable = $connection->getTableName('catalog_category_entity_int');
        $collection = $this->collectionFactory->create()->addAttributeToFilter('level', ['eq' => 2]);
        $attributeId = $this->categorySetupFactory->create()->getAttributeId(Category::ENTITY, self::FACTSHEET_CATEGORY_ATTRIBUTE_NAME);
        $storeIds = [];
        foreach (self::HYVA_STORES_CODE as $storeCode) {
            $store = $this->storeManager->getStore($storeCode);
            $storeIds[] = (int)$store->getId();
        }
        foreach ($storeIds as $storeId) {
            $blockId = $this->getBlockByIdentifier->execute('hyva_fact_sheets', $storeId)->getId();
            foreach ($collection as $category) {
                try {
                    $connection->insertOnDuplicate(
                        $categoryVarcharTable,
                        [
                            'attribute_id' => $attributeId,
                            'store_id' => $storeId,
                            'value' => $blockId,
                            'row_id' => $category['row_id'],
                        ],
                        ['value']
                    );
                } catch (NoSuchEntityException $e) {
                }
            }
        }
        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * @return array|string[]
     */
    public static function getDependencies(): array
    {
        return [
            UpdateHyvaFactSheetsCmsBlock::class
        ];
    }

    /**
     * @return array|string[]
     */
    public function getAliases(): array
    {
        return [];
    }
}

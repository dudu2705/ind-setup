<?php
/**
 * Indaus Setup
 *
 * @author Nghia Tran <nghia.tran@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Exception;
use Magento\Eav\Model\Entity\Attribute;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Catalog\Model\Product;

/**
 * Class UpdateManufactureProductAttribute
 */
class UpdateManufactureProductAttribute implements DataPatchInterface
{
    /**
     * @param ResourceConnection $resourceConnection
     * @param StoreManagerInterface $storeManager
     * @param Attribute $attribute
     */
    public function __construct(
        private readonly ResourceConnection $resourceConnection,
        private readonly StoreManagerInterface $storeManager,
        private readonly Attribute $attribute
    ) {
    }

    /**
     * @return void
     * @throws Exception
     */
    public function apply(): void
    {
        $connection = $this->resourceConnection->getConnection();
        $tableName = $this->resourceConnection->getTableName('eav_attribute_label');

        // Get manufacturer attribute ID
        $attributeId = $this->attribute->getIdByCode(Product::ENTITY, 'manufacturer');

        if (!$attributeId) return;

        // Store codes where the title should be updated
        $storeCodes = ['ia_b2b', 'ia_b2c'];

        foreach ($storeCodes as $storeCode) {
            try {
                $storeId = $this->storeManager->getStore($storeCode)->getId();

                // Check if label already exists for this store
                $select = $connection->select()
                    ->from($tableName)
                    ->where('attribute_id = ?', $attributeId)
                    ->where('store_id = ?', $storeId);

                $existedLabel = $connection->fetchOne($select);

                if ($existedLabel) {
                    // Update existing label
                    $connection->update(
                        $tableName,
                        ['value' => 'Brand'],
                        ['attribute_id = ?' => $attributeId, 'store_id = ?' => $storeId]
                    );
                } else {
                    // Insert new label
                    $connection->insert(
                        $tableName,
                        ['attribute_id' => $attributeId, 'store_id' => $storeId, 'value' => 'Brand']
                    );
                }
            } catch (Exception $e) {
                throw new Exception(
                    "Unable to update manufacturer attribute for store {$storeCode}: {$e->getMessage()}"
                );
            }
        }
    }

    /**
     * @return array|string[]
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @return array|string[]
     */
    public function getAliases(): array
    {
        return [];
    }
}

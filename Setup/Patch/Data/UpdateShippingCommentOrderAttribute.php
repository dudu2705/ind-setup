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
use Amasty\Orderattr\Model\ResourceModel\Entity\Entity as AmastyOrderAttrEntity;

/**
 * Class UpdateShippingCommentOrderAttribute
 */
class UpdateShippingCommentOrderAttribute implements DataPatchInterface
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

        // Get shipping_comment attribute ID
        $attributeId = $this->attribute->getIdByCode(AmastyOrderAttrEntity::ENTITY_TYPE_CODE, 'shipping_comment');

        if (!$attributeId) {
            return;
        }

        // Store codes where the title should be updated
        $storeCodes = ['ia_b2b', 'ia_b2c'];
        $stores = $this->storeManager->getStores();

        foreach ($stores as $store) {
            try {
                if (!in_array($store->getCode(), $storeCodes)) {
                    continue;
                }

                $storeId = $store->getId();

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
                        ['value' => 'Delivery Note'],
                        ['attribute_id = ?' => $attributeId, 'store_id = ?' => $storeId]
                    );
                } else {
                    // Insert new label
                    $connection->insert(
                        $tableName,
                        ['attribute_id' => $attributeId, 'store_id' => $storeId, 'value' => 'Delivery Note']
                    );
                }
            } catch (Exception $e) {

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

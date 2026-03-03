<?php
/**
 * Indaus Setup
 *
 * @author Thuy Nguyen <thuy.nguyen@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory;
use Magento\Cms\Api\BlockRepositoryInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Module\Dir;
use Magento\Framework\Module\Dir\Reader as ModuleDirReader;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Catalog\Setup\CategorySetupFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Cms\Model\GetBlockByIdentifier;
use Magento\Cms\Model\BlockFactory;

/**
 * class CreateAndUpdateFaqBlockForCategoryL1
 */
class CreateAndUpdateFaqBlockForCategoryL1 implements DataPatchInterface
{
    const string FAQ_CATEGORY_ATTRIBUTE_NAME = 'faq_block';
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
     * @var BlockFactory
     */
    private BlockFactory $blockFactory;

    /**
     * @var ModuleDirReader
     */
    private ModuleDirReader $moduleReader;

    /**
     * @var BlockRepositoryInterface
     */
    private BlockRepositoryInterface $blockRepository;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param CollectionFactory $collectionFactory
     * @param CategorySetupFactory $categorySetupFactory
     * @param StoreManagerInterface $storeManager
     * @param GetBlockByIdentifier $getBlockByIdentifier
     * @param BlockFactory $blockFactory
     * @param ModuleDirReader $moduleReader
     * @param BlockRepositoryInterface $blockRepository
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        CollectionFactory        $collectionFactory,
        CategorySetupFactory     $categorySetupFactory,
        StoreManagerInterface    $storeManager,
        GetBlockByIdentifier     $getBlockByIdentifier,
        BlockFactory             $blockFactory,
        ModuleDirReader          $moduleReader,
        BlockRepositoryInterface $blockRepository,
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->collectionFactory = $collectionFactory;
        $this->categorySetupFactory = $categorySetupFactory;
        $this->storeManager = $storeManager;
        $this->getBlockByIdentifier = $getBlockByIdentifier;
        $this->blockFactory = $blockFactory;
        $this->moduleReader = $moduleReader;
        $this->blockRepository = $blockRepository;
    }

    /**
     * @return void
     *
     * @throws NoSuchEntityException|LocalizedException
     */
    public function apply(): void
    {
        $connection = $this->moduleDataSetup->getConnection();
        $connection->startSetup();
        $collection = $this->collectionFactory->create()->addAttributeToFilter('level', ['eq' => 2])->addAttributeToSelect('name')->addAttributeToSelect('url_key');
        $storeCodes = [];
        foreach (self::HYVA_STORES_CODE as $storeCode) {
            $store = $this->storeManager->getStore($storeCode);
            $storeCodes[$storeCode] = (int)$store->getId();
        };
        foreach ($collection as $category) {
            $params = [
                'title' => 'Category FAQ',
                'identifier' => 'hyva_category_faq_',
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
            $this->createCmsBlockAndAssign($connection, $category, $params, $storeCodes);
        }
        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * @param $connection
     * @param $category
     * @param array $params
     * @param array $storeCodes
     *
     * @return void
     *
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function createCmsBlockAndAssign($connection, $category, array $params, array $storeCodes = self::HYVA_STORES_CODE): void
    {
        $categoryVarcharTable = $connection->getTableName('catalog_category_entity_int');
        $attributeId = $this->categorySetupFactory->create()->getAttributeId(Category::ENTITY, self::FAQ_CATEGORY_ATTRIBUTE_NAME);
        foreach ($storeCodes as $storeCode => $storeId) {
            $title = $params['title'] . ' ' . $category->getName();
            $cleanUrlKey = str_replace('-', '_', $category->getUrlKey());
            $identifier  = $params['identifier'] . $cleanUrlKey;
            $contentPath = $params['content_path'];
            $theme = '';
            $tailwindContent = '';
            if (isset($params['tailwindcss'])) {
                $theme = $params['tailwindcss'][$storeCode]['theme'];
                $cssPath = $params['tailwindcss'][$storeCode]['css'];
                $tailwindContent = file_get_contents(
                    sprintf(
                        '%s/migration/tailwindcss/' . $cssPath,
                        $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
                    )
                );
            }

            $blockContent = file_get_contents(
                sprintf(
                    '%s/migration/blocks/' . $contentPath,
                    $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
                )
            );
            try {
                $block = $this->getBlockByIdentifier->execute($identifier, $storeId);
                $block->setContent($blockContent);
                if ($theme !== '') $block->setTailwindcss([$theme => $tailwindContent]);

                $this->blockRepository->save($block);
            } catch (NoSuchEntityException $e) {
                $block = $this->blockFactory->create();
                $block->setTitle($title)
                    ->setIdentifier($identifier)
                    ->setContent($blockContent);
                if ($theme !== '') $block->setTailwindcss([$theme => $tailwindContent]);

                $block->setStoreId($storeId);
                $this->blockRepository->save($block);
            }
            $connection->insertOnDuplicate(
                $categoryVarcharTable,
                [
                    'attribute_id' => $attributeId,
                    'store_id' => $storeId,
                    'value' => $block->getId(),
                    'row_id' => $category['row_id'],
                ],
                ['value']
            );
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

<?php
/**
 * Copyright � 2018 Balance Internet Pty., Ltd. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Indaus\Setup\Setup;

use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Setup\UpgradeDataInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Store\Model\GroupFactory;
use Magento\Store\Model\ResourceModel\Group;
use Magento\Store\Model\ResourceModel\Store;
use Magento\Store\Model\ResourceModel\Website;
use Magento\Store\Model\StoreFactory;
use Magento\Store\Model\WebsiteFactory;
use Magento\Framework\App\Config\ConfigResource\ConfigInterface;
use Balance\Configurator\Model\Processor as DataProcessor;
use Magento\Catalog\Helper\DefaultCategory;
use Magento\Catalog\Setup\CategorySetupFactory;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Eav\Setup\EavSetupFactory;

/**
 * Upgrade Data
 *
 * @category Indaus
 * @package  Indaus\Setup
 * @author   Men Hoang <men@balanceinternet.com.au>
 */
class UpgradeData implements UpgradeDataInterface
{
    /**
     * const string
     */
    const PRODUCT_GENERAL_GROUP = 'General';

    /**
     * @var WebsiteFactory
     */
    private $websiteFactory;
    /**
     * @var Website
     */
    private $websiteResourceModel;
    /**
     * @var StoreFactory
     */
    private $storeFactory;
    /**
     * @var GroupFactory
     */
    private $groupFactory;
    /**
     * @var Group
     */
    private $groupResourceModel;
    /**
     * @var Store
     */
    private $storeResourceModel;
    /**
     * @var ManagerInterface
     */
    private $eventManager;

    /**
     * @var ConfigInterface
     */
    private $configInterface;

    /**
     * @var CategoryDeletion
     */
    private $categoryDeletion;

    /**
     * Category setup factory
     *
     * @var CategorySetupFactory
     */
    private $categorySetupFactory;

    /**
     * EAV setup factory
     *
     * @var EavSetupFactory
     */
    private $eavSetupFactory;

    /** @var \Magento\Framework\App\State */
    protected $state;

    /** @var CategoryFactory $categoryFactory */
    protected $categoryFactory;

    /**
     * @var \Magento\Catalog\Model\Config\Source\Category
     */
    protected $category;

    /**
     * @var \Magento\Review\Model\ResourceModel\Rating
     */
    protected $ratingResource;

    /**
     * @var \Magento\Review\Model\ResourceModel\Rating\Collection
     */
    protected $ratingCollection;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var DataProcessor
     */
    public $dataProcessor;

    /**
     * @var \Psr\Log\LoggerInterface
     */
    protected $logger;

    /**
     * @var \Magento\Eav\Model\Entity\Attribute
     */
    protected $eavAttribute;

    public $websiteData = [
        'ia_b2b' => [ // website code
            'name' => 'Independence B2B', // website name
            'stores' => [
                'b2b||B2B' => [ // store group code||label
                    [
                        'name' => 'B2B', // store name
                        'code' => 'ia_b2b' // store code
                    ]
                ]
            ]
        ],
        'ia_b2c' => [ // website code
            'name' => 'Independence B2C', // website name
            'stores' => [
                'b2c||B2C' => [ // store group code||label
                    [
                        'name' => 'B2C', // store name
                        'code' => 'ia_b2c' // store code
                    ]
                ]
            ]
        ],
        'ia_pr' => [ // website code
            'name' => 'Independence Prescription', // website name
            'stores' => [
                'pr||Prescription' => [ // store group code||label
                    [
                        'name' => 'Prescription', // store name
                        'code' => 'ia_pr' // store code
                    ]
                ]
            ]
        ]
    ];

    const STORE_CODE_B2B = 'ia_b2b';
    const STORE_CODE_B2C = 'ia_b2c';
    const STORE_CODE_MAA = 'maa_b2c';

    const PREFIX_B2C = 1;
    const PREFIX_B2B = 2;
    const PREFIX_MAA = 6;

    protected $listStore = [
        self::STORE_CODE_B2B,
        self::STORE_CODE_B2C,
        self::STORE_CODE_MAA,
    ];

    protected $resource;
    protected $profileFactory;

    /**
     * @var \Magento\Framework\Registry
     */
    protected $registry;

    /**
     * @var \Indaus\Setup\Setup\CustomerUpdate
     */
    protected $customerUpdate;

    /**
     * @param WebsiteFactory $websiteFactory
     * @param Website $websiteResourceModel
     * @param Store $storeResourceModel
     * @param Group $groupResourceModel
     * @param StoreFactory $storeFactory
     * @param GroupFactory $groupFactory
     * @param ManagerInterface $eventManager
     * @param ConfigInterface $configInterface
     * @param CategoryDeletion $categoryDeletion
     * @param DataProcessor $dataProcessor
     * @param CategorySetupFactory $categorySetupFactory
     * @param \Magento\Framework\App\State $state
     * @param CategoryFactory $categoryFactory
     */
    public function __construct(
        EavSetupFactory $eavSetupFactory,
        WebsiteFactory $websiteFactory,
        Website $websiteResourceModel,
        Store $storeResourceModel,
        Group $groupResourceModel,
        StoreFactory $storeFactory,
        GroupFactory $groupFactory,
        ManagerInterface $eventManager,
        ConfigInterface $configInterface,
        CategoryDeletion $categoryDeletion,
        DataProcessor $dataProcessor,
        CategorySetupFactory $categorySetupFactory,
        \Magento\Framework\App\State $state,
        CategoryFactory             $categoryFactory,
        \Magento\Catalog\Model\Config\Source\Category $category,
        \Magento\Review\Model\ResourceModel\Rating $ratingResource,
        \Magento\Review\Model\ResourceModel\Rating\Collection $ratingCollection,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        \Magento\Eav\Model\Entity\Attribute $eavAttribute,
        \Indaus\Setup\Setup\CustomerUpdate $customerUpdate,
        \Magento\Framework\Registry $registry,
        \Magento\SalesSequence\Model\ProfileFactory $profileFactory,
        \Magento\Framework\App\ResourceConnection $resource,
        \Psr\Log\LoggerInterface $logger
    ) {
        $this->eavSetupFactory = $eavSetupFactory;
        $this->websiteFactory       = $websiteFactory;
        $this->websiteResourceModel = $websiteResourceModel;
        $this->storeFactory         = $storeFactory;
        $this->groupFactory         = $groupFactory;
        $this->groupResourceModel   = $groupResourceModel;
        $this->storeResourceModel   = $storeResourceModel;
        $this->eventManager         = $eventManager;
        $this->configInterface = $configInterface;
        $this->categoryDeletion = $categoryDeletion;
        $this->categorySetupFactory = $categorySetupFactory;
        $this->dataProcessor = $dataProcessor;
        $this->state = $state;
        $this->categoryFactory      = $categoryFactory;
        $this->category = $category;
        $this->ratingResource = $ratingResource;
        $this->ratingCollection = $ratingCollection;
        $this->storeManager = $storeManager;
        $this->eavAttribute = $eavAttribute;
        $this->customerUpdate = $customerUpdate;
        $this->registry = $registry;
        $this->dataProcessor->setWorkingDir(__DIR__.'/configurator');
        $this->logger = $logger;
        $this->profileFactory = $profileFactory;
        $this->resource = $resource;
    }

    /**
     * {@inheritdoc}
     */
    public function upgrade(
        ModuleDataSetupInterface $setup,
        ModuleContextInterface $context
    ) {
        if (version_compare($context->getVersion(), "0.0.2", "<")) {
            $this->_installWebsitesStores($setup);
        }
        if (version_compare($context->getVersion(), "0.0.3", "<")) {
            $this->_installAuRegions($setup);
        }
        if(version_compare($context->getVersion(), "0.0.4", "<")) {
            $this->_deleteAllSampleCategories();
            $this->_installRootCategory($setup);
        }
        if(version_compare($context->getVersion(), "0.0.5", "<")) {

            $this->dataProcessor->setup("v0.0.5");
        }
        if(version_compare($context->getVersion(), "0.0.7", "<")) {
            $this->renameRootCategory();
        }
        if (version_compare($context->getVersion(), "0.0.8", "<")) {
            $this->dataProcessor->setup("v0.0.8");
        }
        if (version_compare($context->getVersion(), "0.0.9", "<")) {
            $this->websiteData = [
                    'maa_b2c' => [ // website code
                    'name' => 'MAA B2C', // website name
                    'stores' => [
                        'maa||MAA B2C' => [ // store group code||label
                            [
                                'name' => 'MAA B2C', // store name
                                'code' => 'maa_b2c' // store code
                            ]
                        ]
                    ]
                ]
            ];
            $this->_installWebsitesStores($setup);
            $this->websiteData = [
                'maa_b2c' => [ // website code
                    'name' => 'MAA', // website name
                    'stores' => [
                        'maa||MAA' => [ // store group code||label
                            [
                                'name' => 'MAA B2C', // store name
                                'code' => 'maa_b2c' // store code
                            ]
                        ]
                    ]
                ]
            ];
            //$this->_installRootCategory($setup);
        }
        if (version_compare($context->getVersion(), "0.1.0", "<")) {
            $this->dataProcessor->setup("v0.1.0");
        }

        if (version_compare($context->getVersion(), "0.1.1", "<")) {
            $this->setRatingsForStores();
        }

        if (version_compare($context->getVersion(), "0.1.2", "<")) {
            $this->dataProcessor->setup("v0.1.2");
        }

        if (version_compare($context->getVersion(), "0.1.3", "<")) {
            $this->_initDataStoreMaa();
        }

        if (version_compare($context->getVersion(), "0.1.4", "<")) {
            $this->_createReplacesAttribute($setup);
        }

        if (version_compare($context->getVersion(), "0.1.5", "<")) {
            $this->dataProcessor->setup("v0.1.4");
            $this->dataProcessor->setup("v0.1.5");
        }

        if (version_compare($context->getVersion(), "0.1.6", "<")) {
            $this->_createReplacesAttribute($setup);
        }

        if (version_compare($context->getVersion(), "0.1.7", "<")) {
            $weightAttr = $this->eavAttribute->loadByCode(\Magento\Catalog\Model\Product::ENTITY, 'weight');
            if ($weightAttr->getId()) {
                $weightAttr->setIsVisibleOnFront(true);
                $weightAttr->save();
            }
        }

        if (version_compare($context->getVersion(), "0.1.8", "<")) {
            $attributes = [
                'spec_colour',
                'spec_composition',
                'spec_length',
                'spec_measurement',
                'spec_profile',
                'spec_size',
                'spec_gender',
                'spec_working_capacity',
                'manufacturer'
            ];
            $this->_updateAttributeVisible($attributes);
        }

        if (version_compare($context->getVersion(), "0.1.9", "<")) {
            $this->_setCatalogPriceScope($setup);
        }

        if (version_compare($context->getVersion(), "0.2.0", "<")) {
            $this->dataProcessor->setup("v0.2.0");
        }

        if (version_compare($context->getVersion(), "0.2.1", "<")) {
            $this->dataProcessor->setup("v0.2.0");
        }

        if (version_compare($context->getVersion(), "0.2.2", "<")) {
            $this->dataProcessor->setup("v0.2.2");
        }
        if (version_compare($context->getVersion(), "0.2.3", "<")) {
            // Code deployed but we update order attribute on yml so need run update on same version again.
            $this->dataProcessor->setup("v0.2.2");
        }
        if (version_compare($context->getVersion(), "0.2.4", "<")) {
            // Code deployed but we update order attribute on yml so need run update on same version again.
            $this->dataProcessor->setup("v0.2.4");
        }
        if (version_compare($context->getVersion(), "0.2.5", "<")) {
            $this->dataProcessor->setup("v0.2.5");
        }
        if (version_compare($context->getVersion(), "0.2.6", "<")) {
            $this->dataProcessor->setup("v0.2.6");
        }
        if (version_compare($context->getVersion(), "0.2.7", "<")) {
            $this->configInterface
                ->saveConfig('carriers/flatrate/sort_order', 5, 'default', 0);
            $this->configInterface
                ->saveConfig('carriers/storepickup/sort_order', 10, 'default', 0);
            $this->configInterface
                ->saveConfig('carriers/amstrates/sort_order', 15, 'default', 0);
        }
        if (version_compare($context->getVersion(), "0.2.8", "<")) {
            $this->configInterface
                ->saveConfig('carriers/amstrates/sort_order', 0, 'default', 0);
        }
        if (version_compare($context->getVersion(), "0.3.0", "<")) {
            $this->dataProcessor->setup("v0.2.9");
        }

        if (version_compare($context->getVersion(), "0.3.1", "<")) {
            $this->cleanAmastyOrderData($setup);
        }
        if (version_compare($context->getVersion(), "0.3.2", "<")) {
            $this->_mappToOldRegion($setup);
            $this->_removeAuRegions($setup);
        }
        if (version_compare($context->getVersion(), "0.3.3", "<")) {
           $this->removeProductAttributeSets($setup);
        }
        if (version_compare($context->getVersion(), "0.3.4", "<")) {
            $this->state->emulateAreaCode(
                \Magento\Framework\App\Area::AREA_ADMINHTML,
                [$this, 'removeUnusedWebsite'],
                ['base']
            );
        }
        if (version_compare($context->getVersion(), "0.3.5", "<")) {
            $this->state->emulateAreaCode(
                \Magento\Framework\App\Area::AREA_ADMINHTML,
                [$this, 'removeUnusedWebsite'],
                ['base']
            );
        }
        if (version_compare($context->getVersion(), "0.3.6", "<")) {
            $this->updateOrderPrefix();
        }

        if (version_compare($context->getVersion(), "0.3.7", "<")) {
            $connection = $setup->getConnection();
            $connection->update($connection->getTableName('authorization_role'), ['gws_websites' => null, 'gws_store_groups' => null], '1=1');
        }
    }

    /**
     * Update order prefix
     */
    private function updateOrderPrefix()
    {
        try {
            $stores = $this->storeManager->getStores(true);
            foreach ($stores as $store) {
                if ($store->getCode() == self::STORE_CODE_B2B) {
                    $profileList = $this->getProfileList($store->getId());
                    $this->updateProfile($profileList, self::PREFIX_B2B);
                } elseif ($store->getCode() == self::STORE_CODE_B2C) {
                    $profileList = $this->getProfileList($store->getId());
                    $this->updateProfile($profileList, self::PREFIX_B2C);
                } elseif ($store->getCode() == self::STORE_CODE_MAA) {
                    $profileList = $this->getProfileList($store->getId());
                    $this->updateProfile($profileList, self::PREFIX_MAA);
                }
            }
        } catch (\Exception $e) {
        }

    }

    /**
     * Get profile list
     *
     * @param $storeId
     * @return array
     */
    protected function getProfileList($storeId)
    {
        $conn   = $this->resource->getConnection();
        $select = $conn->select()
            ->from(
                ['main_table' => 'sales_sequence_profile'],
                [
                    'main_table.profile_id',
                    'main_table.meta_id',
                ]
            )
            ->joinLeft(
                ['meta' => 'sales_sequence_meta'],
                'main_table.meta_id = meta.meta_id',
                [
                    'meta.store_id',
                ]
            )
            ->where('meta.store_id = (?)', $storeId);
        $data   = $conn->fetchAll($select);
        $result = array();
        foreach ($data as $profile) {
            $result[] = $profile['profile_id'];
        }

        return $result;
    }

    /**
     * Update profile
     *
     * @param $profileList
     * @param $prefixValue
     */
    protected function updateProfile($profileList, $prefixValue)
    {
        if (is_array($profileList) && count($profileList)) {
            foreach ($profileList as $id) {
                $profile = $this->profileFactory->create()->load($id);
                if ($profile && $profile->getId()) {
                    $profile->setPrefix($prefixValue);
                    $profile->save();
                }
            }
        }
    }


    /**
     * Remove unused websites
     *
     * @param $setup
     * @param $websiteCode
     */
    public function removeUnusedWebsite($websiteCode)
    {

        $this->registry->register('isSecureArea', true);
        try {
            $website = $this->storeManager->getWebsite($websiteCode);
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            $this->logger->notice($e->getMessage());

            $writer = new \Laminas\Log\Writer\Stream(BP . '/var/log/templog.log');
            $logger = new \Laminas\Log\Logger();
            $logger->addWriter($writer);

            $logger->info("Website has been deleted!");

            return $this;
        }


        $website = $this->websiteFactory->create()->load($website->getId());

        /**
         * update customers from default website to b2c website
         */
        $b2cWebsiteId = $this->storeManager->getWebsite('ia_b2c')->getId();
        $b2cStoreId = $this->storeManager->getStore('ia_b2c')->getId();

        $this->customerUpdate->changeCustomerWebsite($website->getId(), $b2cWebsiteId, $b2cStoreId);

        foreach ($website->getStores() as $store) {
            try {
                $store->delete();
            } catch (\Exception $e) {
                $this->logger->notice($e->getMessage());
            }
        }

        foreach ($website->getGroups() as $group) {
            try {
                $group->delete();
            } catch (\Exception $e) {
                $this->logger->notice($e->getMessage());
            }
        }

        /**
         * delete website after deleting all stores and groups
         */
        try {
            $website->delete();
        } catch (\Exception $e) {
            $this->logger->notice($e->getMessage());
        }
    }

    /**
     * Remove all attribute sets except the default attribute set
     *
     * @param $setup
     */
    private function removeProductAttributeSets($setup)
    {
        /** @var \Magento\Eav\Setup\EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);

        $attributeSets = $eavSetup->getAllAttributeSetIds(\Magento\Catalog\Model\Product::ENTITY);
        $defaultAttributeSetId = $eavSetup->getDefaultAttributeSetId(\Magento\Catalog\Model\Product::ENTITY);

        foreach ($attributeSets as $attributeSetId) {
            if ($attributeSetId != $defaultAttributeSetId) {
                $eavSetup->removeAttributeSet(\Magento\Catalog\Model\Product::ENTITY, $attributeSetId);
            }
        }
    }

    /**
     * Clean Amasty Order data
     * @param $setup
     */
    public function cleanAmastyOrderData($setup)
    {
        $eavTable = $setup->getTable('eav_attribute');
        $tables = [
            'amasty_order_attribute_entity_varchar',
            'amasty_order_attribute_entity_text',
            'amasty_order_attribute_entity_int',
            'amasty_order_attribute_entity_decimal',
            'amasty_order_attribute_entity_datetime',
            'amasty_order_attribute_eav_attribute_store',
            'amasty_order_attribute_eav_attribute_customer_group',
            'amasty_order_attribute_eav_attribute'
        ];
        $condition = " WHERE attribute_id NOT IN (SELECT attribute_id FROM $eavTable)";

        foreach ($tables as $table) {
            $table = $setup->getTable($table);
            $sql = "DELETE FROM $table";
            $setup->getConnection()->query($sql.$condition);
        }
    }


    /**
     * Update product attribute visible
     *
     * @param $attributes
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    protected function _updateAttributeVisible($attributes)
    {
        foreach ($attributes as $attributeCode) {
            $attribute = $this->eavAttribute->loadByCode(\Magento\Catalog\Model\Product::ENTITY, $attributeCode);
            if ($attribute->getId()) {
                try {
                    $attribute->setIsVisibleOnFront(true);
                    $attribute->save();
                } catch (\Exception $e) {
                    echo $e->getMessage();
                }
            }
        }
    }

    /**
     * Create replace attribute
     *
     * @param $setup
     */
    protected function _createReplacesAttribute($setup) {
        /** @var EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);

        $eavSetup->removeAttribute(\Magento\Catalog\Model\Product::ENTITY, 'replaces');

        /**
         * Add attributes to the eav/attribute
         */
        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'replaces',
            [
                'group' => 'General',
                'type' => 'text',
                'backend' => '',
                'frontend' => '',
                'label' => 'Replaces',
                'input' => 'textarea',
                'class' => '',
                'source' => '',
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'required' => false,
                'user_defined' => true,
                'default' => '',
                'searchable' => true,
                'filterable' => false,
                'comparable' => false,
                'visible_on_front' => false,
                'used_in_product_listing' => true,
                'wysiwyg_enabled' => true,
                'unique' => false,
                'apply_to' => '',
                'visible_in_advanced_search' => true,
                'used_in_spellcheck' => true
            ]
        );
    }

    /**
     * Add Websites and Stores
     * @param ModuleDataSetupInterface $setup
     */
    protected function _installWebsitesStores(ModuleDataSetupInterface $setup)
    {
        foreach ($this->websiteData as $websiteCode => $webData) {
            //Create website
            $website = $this->websiteFactory->create()->load($websiteCode, 'code');
            if (!$website->getId()) {
                $website->setCode($websiteCode);
                $website->setName($webData['name']);
                $this->websiteResourceModel->save($website);
            }
            foreach ($webData['stores'] as $group => $stores) {
                //Create store group
                $groupData = explode("||", $group);
                $groupCode = $groupData[0];
                $groupLabel = $groupData[1];
                $group      = $this->groupFactory->create()->load($groupCode, 'code');
                if (!$group->getId()) {
                    $group->setWebsiteId($website->getWebsiteId());
                    $group->setName($groupLabel);
                    $group->setRootCategoryId(2);
                    $group->setCode($groupCode);
                    $this->groupResourceModel->save($group);
                }
                foreach ($stores as $storeData) {
                    $store = $this->storeFactory->create();
                    if (!$store->load($storeData['code'], 'code')->getId()) {
                        $store->setCode($storeData['code']);
                        $store->setName($storeData['name']);
                        $store->setWebsite($website);
                        $store->setGroupId($group->getId());
                        $store->setData('is_active', '1');
                        $this->storeResourceModel->save($store);
                        try {
                            $this->eventManager->dispatch('store_add', ['store' => $store]);
                        } catch (\Exception $e) {
                            //echo $e->getMessage(); Skip error duplicate data when reindex elasticsearch
                        }
                    }
                }
            }
        }

        $connection = $setup->getConnection();
        $themeTable = $connection->getTableName('theme');
        $indaustTheme = 'Indaus/base';
        $themeId = $connection->fetchOne("SELECT theme_id FROM ".$themeTable." WHERE theme_path='".$indaustTheme."'");
        if ($themeId) {
            $this->configInterface
                ->saveConfig('design/theme/theme_id', $themeId, 'default', 0);
        }
    }

    /**
     * Add Au regions into directory table
     * @param ModuleDataSetupInterface $setup
     */
    protected function _installAuRegions(ModuleDataSetupInterface $setup)
    {
        $connection = $setup->getConnection();

        $states = [
            [
                'region_id'     => null,
                'country_id'    => 'AU',
                'code'          => 'VIC',
                'default_name'  => 'Victoria'
            ],
            [
                'region_id'     => null,
                'country_id'    => 'AU',
                'code'          => 'TAS',
                'default_name'  => 'Tasmania'
            ],
            [
                'region_id'     => null,
                'country_id'    => 'AU',
                'code'          => 'NT',
                'default_name'  => 'Northern Territory'
            ],
            [
                'region_id'     => null,
                'country_id'    => 'AU',
                'code'          => 'WA',
                'default_name'  => 'Western Australia'
            ],
            [
                'region_id'     => null,
                'country_id'    => 'AU',
                'code'          => 'SA',
                'default_name'  => 'South Australia'
            ],
            [
                'region_id'     => null,
                'country_id'    => 'AU',
                'code'          => 'ACT',
                'default_name'  => 'Australia Capital Territory'
            ],
            [
                'region_id'     => null,
                'country_id'    => 'AU',
                'code'          => 'QLD',
                'default_name'  => 'Queensland'
            ],
            [
                'region_id'     => null,
                'country_id'    => 'AU',
                'code'          => 'NSW',
                'default_name'  => 'New South Wales'
            ],
        ];

        foreach ($states as $state) {
            $select = $connection->select()->from(
                $setup->getTable('directory_country_region'),
                'COUNT(*)'
            )->where('country_id=?', $state['country_id']
            )->where('code=?', $state['code']);

            if ($connection->fetchOne($select) > 0) {
                continue;
            }

            $connection->insertForce(
                $setup->getTable('directory_country_region'),
                $state
            );
        }
    }

    /**
     * Update new region from magento to old region added
     *
     * @param ModuleDataSetupInterface $setup
     */
    protected function _mappToOldRegion(ModuleDataSetupInterface $setup)
    {
        $connection = $setup->getConnection();
        $sql = $connection->select()->from('directory_country_region')
                                    ->where('country_id = ?', 'AU')
                                    ->order('region_id ' . \Magento\Framework\DB\Select::SQL_ASC);
        $regions = $connection->fetchAll($sql);
        $dataMapping = [];
        $regionCodes = [];
        foreach ($regions as $region) {
            if (!isset($regionCodes[$region['code']])) {
                $regionCodes[$region['code']] = $region['region_id'];
            } else {
                $dataMapping[$region['region_id']]  = $regionCodes[$region['code']];
            }
        }
        foreach ($dataMapping as $newRegion => $oldRegion) {
            // Change new region to old region
            $tables = [
                'customer_address_entity',
                'quote_address',
                'sales_order_address'
            ];
            $where = ['region_id = ?' => $newRegion];
            foreach ($tables as $table) {
                $connection->update($connection->getTableName($table), ['region_id' => $oldRegion], $where);
            }
        }
    }

    /**
     * Remove AU region
     *
     * @param ModuleDataSetupInterface $setup
     */
    protected function _removeAuRegions(ModuleDataSetupInterface $setup)
    {
        $connection = $setup->getConnection();
        //List region id need to keep
        $condition =  [
            'country_id =?' => 'AU',
            'region_id NOT IN (\'569\', \'570\', \'571\', \'572\', \'573\', \'574\', \'575\', \'576\')'
        ];
        $connection->delete('directory_country_region', $condition);
    }

    /**
     * Remove all sample category
     */
    protected function _deleteAllSampleCategories()
    {
        $this->categoryDeletion->removeCategories();
    }

    /**
     * Install Root Category
     */
    protected function _installRootCategory(ModuleDataSetupInterface $setup)
    {
        try {
            // Make sure we don't get error "Area code is not set".
            $this->state->setAreaCode('adminhtml');
        } catch (\Exception $ignored) {
            echo $ignored->getMessage().PHP_EOL;
        }
        /** @var \Magento\Catalog\Setup\CategorySetup $categorySetup */
        $categorySetup = $this->categorySetupFactory->create(['setup' => $setup]);
        $rootCategoryId = \Magento\Catalog\Model\Category::TREE_ROOT_ID;
        $rootCat = $categorySetup->createCategory();
        $rootCat->load($rootCategoryId );
        $rootCategories = $this->category->toOptionArray();
        $categories = [];
        foreach ($rootCategories as $categoryData) {
            if ($categoryData['value']) {
                $categories[$categoryData['label']] = $categoryData['value'];
            }
        }
        foreach ($this->websiteData as $websiteCode => $webData) {
            foreach ($webData['stores'] as $group => $stores) {
                //Create store group
                $groupData = explode("||", $group);
                $groupCode = $groupData[0];
                $groupLabel = $groupData[1];
                $group      = $this->groupFactory->create()->load($groupCode, 'code');
                if ($group->getId()) {
                    // Create Default Catalog Node
                    if (!isset($categories[$groupLabel])) {
                        $category = $categorySetup->createCategory();
                        try {
                            $category
                                ->setName($groupLabel)
                                ->setDisplayMode('PRODUCTS')
                                ->setUrlKey($groupCode)
                                ->setIsActive(1)
                                ->setParentId($rootCat->getId())
                                ->setLevel(1)
                                ->setAttributeSetId($category->getDefaultAttributeSetId())
                                ->save();
                            $category->setPath($rootCategoryId.'/'. $category->getId())->save();
                        } catch(\Exception $e){
                            echo $e->getMessage();
                        }
                        $group->setRootCategoryId($category->getId());
                    } else {
                        $group->setRootCategoryId($categories[$groupLabel]);
                    }
                    $this->groupResourceModel->save($group);
                }
            }
        }
    }

    protected function renameRootCategory()
    {
        try {
            // Make sure we don't get error "Area code is not set".
            $this->state->setAreaCode('adminhtml');
        } catch (\Exception $e) {
            echo $e->getMessage().PHP_EOL;
        }
        $groupB2B  = $this->groupFactory->create()->load('b2b', 'code');
        if ($groupB2B->getId()) {
            $rootB2BCategoryId = $groupB2B->getRootCategoryId();
            $rootB2BCategory = $this->categoryFactory->create();
            $rootB2BCategory->load($rootB2BCategoryId);
            if($rootB2BCategory->getId()){

                $rootB2BCategory->setStoreId(0)
                    ->setName('IA')
                    ->setUrlKey('ia')
                    ->save();
                $rootB2BCategory->setStoreId(1)
                    ->setName('IA')
                    ->setUrlKey('ia')
                    ->save();
            }
        }
        $groupB2C  = $this->groupFactory->create()->load('b2c', 'code');
        if ($groupB2C->getId()) {
            $rootB2CCategoryId = $groupB2C->getRootCategoryId();
            $rootB2CCategory = $this->categoryFactory->create();
            $rootB2CCategory->load($rootB2CCategoryId);
            if($rootB2CCategory->getId()){
                $rootB2CCategory->setStoreId(0)
                    ->setName('MAA')
                    ->setUrlKey('mma')
                    ->save();
                $rootB2CCategory->setStoreId(1)
                    ->setName('MAA')
                    ->setUrlKey('mma')
                    ->save();
            }
        }
    }

    protected function setRatingsForStores()
    {
        $ratingCollection = $this->ratingCollection
            ->addFieldToFilter('rating_code', 'Rating');
        if ($ratingCollection->getSize()) {
            $storeCodes = $this->getStoreIdsByCodes(['ia_b2b', 'ia_b2c']);
            foreach ($ratingCollection->getItems() as $item) {
                $currentStores = $this->ratingResource->getStores($item->getData('rating_id'));
                $newStores = array_unique(array_merge($currentStores, $storeCodes));
                if ($currentStores == $newStores) {
                    continue;
                }
                $item->setStores($newStores);
                try {
                    $this->ratingResource->save($item);
                } catch (\Exception $exception) {
                    echo $exception->getMessage() . PHP_EOL;
                }
            }
        }
    }

    /**
     * @param array $codes
     * @return array
     */
    private function getStoreIdsByCodes(array $codes = [])
    {
        $storeIds = [];
        foreach ($codes as $storeCode) {
            try {
                $storeIds[] = $this->storeManager->getStore($storeCode)->getId();
            } catch (NoSuchEntityException $exception) {
            }
        }

        return $storeIds;
    }

    protected function _initDataStoreMaa() {
        $store = $this->storeFactory->create();
        $store = $store->load('maa_b2c', 'code');
        if ($store->getId()) {
            try {
                $this->eventManager->dispatch('store_add', ['store' => $store]);
            } catch (\Exception $e) {
                echo $e->getMessage();
            }
        }
    }

    private function _setCatalogPriceScope(\Magento\Framework\Setup\SetupInterface $setup)
    {
        $data = [
            'scope' => 'default',
            'scope_id' => 0,
            'path' => \Magento\Store\Model\Store::XML_PATH_PRICE_SCOPE,
            'value' => 1,
        ];

        $setup->getConnection()
            ->insertOnDuplicate($setup->getTable('core_config_data'), $data, ['value']);
    }
}

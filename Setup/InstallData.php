<?php
/**
 * Copyright © 2018 Balance Internet Pty., Ltd. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Indaus\Setup\Setup;

use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\InstallDataInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;


class InstallData implements InstallDataInterface
{

    const PRODUCT_GENERAL_GROUP = 'General';

    /** @var \Magento\Framework\App\State */
    protected $state;

    /** @var \Magento\Catalog\Model\Product\Attribute\Repository $attributeRepository */
    protected $attributeRepository;

    /** @var \Magento\Framework\Filesystem  */
    protected $filesystem;

    /** @var \Magento\Swatches\Helper\Media */
    protected $swatchHelper;

    /** @var \Magento\Catalog\Model\Product\Media\Config */
    protected $productMediaConfig;

    /** @var \Magento\Framework\Filesystem\Driver\File */
    protected $driverFile;

    /**
     * EAV setup factory
     *
     * @var EavSetupFactory
     */
    private $eavSetupFactory;

    /**
     * @param EavSetupFactory $eavSetupFactory
     * @param \Magento\Framework\App\State $state
     * @param \Magento\Catalog\Model\Product\Attribute\Repository $attributeRepository
     * @param \Magento\Framework\Filesystem $filesystem
     * @param \Magento\Swatches\Helper\Media $swatchHelper
     * @param \Magento\Catalog\Model\Product\Media\Config $productMediaConfig
     * @param \Magento\Framework\Filesystem\Driver\File $driverFile
     */
    public function __construct(
        EavSetupFactory $eavSetupFactory,
        \Magento\Framework\App\State $state,
        \Magento\Catalog\Model\Product\Attribute\Repository $attributeRepository,
        \Magento\Framework\Filesystem $filesystem,
        \Magento\Swatches\Helper\Media $swatchHelper,
        \Magento\Catalog\Model\Product\Media\Config $productMediaConfig,
        \Magento\Framework\Filesystem\Driver\File $driverFile
    )
    {
        $this->eavSetupFactory = $eavSetupFactory;
        $this->state = $state;
        $this->attributeRepository = $attributeRepository;
        $this->filesystem = $filesystem;
        $this->swatchHelper = $swatchHelper;
        $this->productMediaConfig = $productMediaConfig;
        $this->driverFile = $driverFile;
    }

    /**
     * {@inheritdoc}
     */
    public function install(ModuleDataSetupInterface $setup, ModuleContextInterface $context)
    {
        /** @var EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);
        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'product_uom',
            [
                'type' => 'text',
                'label' => 'Product Unit of Measure',
                'input' => 'text',
                'required' => false,
                'sort_order' => 930,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'product_moq',
            [
                'type' => 'int',
                'label' => 'Product Minimum order quantity',
                'input' => 'text',
                'required' => false,
                'sort_order' => 940,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'user_defined' => true,
            ]
        );

        $specColour = [
            'label' => 'Colour',
            'group' => self::PRODUCT_GENERAL_GROUP,
            'type' => 'int',
            'input' => 'multiselect',
            'option' => [
                'values' => [
                ],
            ],
            'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend',
            'unit' => '',
            'required' => false,
            'visible' => true,
            'visible_on_front' => false,
            'sort_order' => 945,
            'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
            'searchable' => true,
            'filterable' => true,
            'used_for_promo_rule' => true,
            'comparable' => false,
            'wysiwyg_enabled' => false,
            'used_in_product_listing' => false,
            'used_for_sort_by' => false,
            'is_visible_on_front' => true,
            'user_defined' => true,
        ];

        $eavSetup->addAttribute(\Magento\Catalog\Model\Product::ENTITY, 'spec_colour', $specColour);

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'spec_composition',
            [
                'type' => 'varchar',
                'label' => 'Composition',
                'input' => 'text',
                'required' => false,
                'sort_order' => 950,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'spec_length',
            [
                'type' => 'varchar',
                'label' => 'Length',
                'input' => 'text',
                'required' => false,
                'sort_order' => 955,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'spec_length',
            [
                'type' => 'varchar',
                'label' => 'Length',
                'input' => 'text',
                'required' => false,
                'sort_order' => 960,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        // Brand attribute data
        $attributesData = [
            'manufacturer_logo' => [
                'type' => 'int',
                'label' => 'Brand',
                'input' => 'select',
                'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'required' => false,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'used_in_product_listing' => true,
                'visible_on_front' => true,
                'user_defined' => true,
                'filterable' => 2,
                'filterable_in_search' => true,
                'used_for_promo_rules' => true,
                'is_html_allowed_on_front' => true,
                'is_visible_on_front' => true,
                'used_for_sort_by' => true,
                'sort_order' => 965,
                'user_defined' => true,
            ],
        ];

        $attributesOptionsData = [
            'manufacturer_logo' => [
                \Magento\Swatches\Model\Swatch::SWATCH_INPUT_TYPE_KEY => \Magento\Swatches\Model\Swatch::SWATCH_INPUT_TYPE_VISUAL,
                'optionvisual' => [
                    'value'     => [
                        // Option text
                    ],
                ],
                'swatchvisual' => [
                    'value'     => [
                        // Option images
                    ],
                ],
            ]
        ];

        // Start Add Brand attribute
        $this->addVisualProductAttributes($attributesData, $attributesOptionsData, $setup);


        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'spec_measurement',
            [
                'type' => 'varchar',
                'label' => 'Measurement',
                'input' => 'text',
                'required' => false,
                'sort_order' => 970,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'spec_profile',
            [
                'type' => 'varchar',
                'label' => 'Profile',
                'input' => 'text',
                'required' => false,
                'sort_order' => 975,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'spec_size',
            [
                'type' => 'varchar',
                'label' => 'Size',
                'input' => 'text',
                'required' => false,
                'sort_order' => 980,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'uom_unit_count',
            [
                'type' => 'varchar',
                'label' => 'Unit Count',
                'input' => 'text',
                'required' => false,
                'sort_order' => 985,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'uom_help_unit_count',
            [
                'type' => 'varchar',
                'label' => 'Unit Count Tooltip',
                'input' => 'text',
                'required' => false,
                'sort_order' => 990,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );


        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'uom_unit_per_carton',
            [
                'type' => 'varchar',
                'label' => 'Carton Qty',
                'input' => 'text',
                'required' => false,
                'sort_order' => 995,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'uom_help_unit_per_carton',
            [
                'type' => 'varchar',
                'label' => 'QTY Per Carton Tooltip',
                'input' => 'text',
                'required' => false,
                'sort_order' => 995,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $uomUnitType = [
            'label' => 'Unit Type',
            'group' => self::PRODUCT_GENERAL_GROUP,
            'type' => 'int',
            'input' => 'select',
            'option' => [
                'values' => [
                ],
            ],
            'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend',
            'unit' => '',
            'required' => false,
            'visible' => true,
            'visible_on_front' => false,
            'sort_order' => 945,
            'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
            'searchable' => false,
            'filterable' => false,
            'used_for_promo_rule' => true,
            'comparable' => false,
            'wysiwyg_enabled' => false,
            'used_in_product_listing' => false,
            'used_for_sort_by' => false,
            'is_visible_on_front' => true,
            'user_defined' => true,
        ];

        $eavSetup->addAttribute(\Magento\Catalog\Model\Product::ENTITY, 'uom_unit_type', $uomUnitType);

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'uom_help_unit_type',
            [
                'type' => 'varchar',
                'label' => 'Unit Type Tooltip',
                'input' => 'text',
                'required' => false,
                'sort_order' => 1005,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => true,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $attributesData = [
            'tab_size_chart' => [
                'type' => 'int',
                'label' => 'Size Chart',
                'input' => 'select',
                'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'required' => false,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_GLOBAL,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'used_in_product_listing' => true,
                'visible_on_front' => true,
                'user_defined' => true,
                'filterable' => 2,
                'filterable_in_search' => true,
                'used_for_promo_rules' => true,
                'is_html_allowed_on_front' => true,
                'is_visible_on_front' => true,
                'used_for_sort_by' => true,
                'sort_order' => 1010,
                'user_defined' => true,
            ],
        ];

        $attributesOptionsData = [
            'tab_size_chart' => [
                \Magento\Swatches\Model\Swatch::SWATCH_INPUT_TYPE_KEY => \Magento\Swatches\Model\Swatch::SWATCH_INPUT_TYPE_VISUAL,
                'optionvisual' => [
                    'value'     => [
                        // Option text
                    ],
                ],
                'swatchvisual' => [
                    'value'     => [
                        // Option images
                    ],
                ],
            ]
        ];
        $this->addVisualProductAttributes($attributesData, $attributesOptionsData, $setup);

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'gtin',
            [
                'type' => 'varchar',
                'label' => 'Gtin Number',
                'input' => 'text',
                'required' => false,
                'sort_order' => 1015,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'search_waterproof',
            [
                'type' => 'varchar',
                'label' => 'Waterproof',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'sort_order' => 1020,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'search_material',
            [
                'type' => 'varchar',
                'label' => 'Material',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'sort_order' => 1025,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'search_tube_length',
            [
                'type' => 'varchar',
                'label' => 'Tube length',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'sort_order' => 1030,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'search_fgsize',
            [
                'type' => 'varchar',
                'label' => 'FG size',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'sort_order' => 1035,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'search_tip',
            [
                'type' => 'varchar',
                'label' => 'Tip',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'sort_order' => 1040,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

        $uomUnitType = [
            'attribute_set' => '*',
            'label' => 'Gender',
            'group' => self::PRODUCT_GENERAL_GROUP,
            'type' => 'int',
            'input' => 'select',
            'option' => [
                'values' => [
                ],
            ],
            'backend' => 'Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend',
            'unit' => '',
            'required' => false,
            'visible' => true,
            'visible_on_front' => false,
            'sort_order' => 1042,
            'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
            'searchable' => true,
            'filterable' => true,
            'used_for_promo_rule' => true,
            'comparable' => false,
            'wysiwyg_enabled' => false,
            'used_in_product_listing' => false,
            'used_for_sort_by' => false,
            'is_visible_on_front' => true,
            'user_defined' => true,
        ];

        $eavSetup->addAttribute(\Magento\Catalog\Model\Product::ENTITY, 'spec_gender', $uomUnitType);


        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'spec_working_capacity',
            [
                'type' => 'varchar',
                'label' => 'Working capacity',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'filterable' => true,
                'sort_order' => 1045,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => true,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'search_tap',
            [
                'type' => 'varchar',
                'label' => 'Tap',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'filterable' => true,
                'sort_order' => 1050,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'search_re-usable',
            [
                'type' => 'varchar',
                'label' => 'Re-usable',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'filterable' => true,
                'sort_order' => 1055,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'search_thickness',
            [
                'type' => 'varchar',
                'label' => 'Thickness',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'filterable' => true,
                'sort_order' => 1060,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

        $eavSetup->addAttribute(
            \Magento\Catalog\Model\Product::ENTITY,
            'search_sterile',
            [
                'type' => 'varchar',
                'label' => 'Sterile/non-sterile',
                'input' => 'text',
                'required' => false,
                'searchable' => true,
                'filterable' => true,
                'sort_order' => 1065,
                'global' => \Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface::SCOPE_STORE,
                'used_in_product_listing' => false,
                'group' => self::PRODUCT_GENERAL_GROUP,
                'is_used_in_grid' => true,
                'is_visible_in_grid' => true,
                'is_filterable_in_grid' => true,
                'is_visible_on_front' => false,
                'user_defined' => true,
            ]
        );

    }


    /**
     * Add product attributes.
     *
     * @param $attributesData
     * @param $attributesOptionsData
     * @param ModuleDataSetupInterface $setup
     *
     * @throws \Exception
     */
    public function addVisualProductAttributes($attributesData, $attributesOptionsData, ModuleDataSetupInterface $setup)
    {
        try {
            // Make sure we don't get error "Area code is not set".
            $this->state->setAreaCode('adminhtml');
        } catch (\Exception $ignored) {
            echo $ignored->getMessage().PHP_EOL;
        }

        try {
            /** @var \Magento\Eav\Setup\EavSetup $eavSetup */
            $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);

            // Add attributes.
            foreach ($attributesData as $code => $attributeData) {
                $eavSetup->addAttribute(\Magento\Catalog\Model\Product::ENTITY, $code, $attributeData);
            }

            // Add order if it doesn't exist. This is an important step to make sure everything will be created correctly.
            foreach ($attributesOptionsData as &$attributeOptionsData) {
                $order = 0;
                $swatchVisualFiles = isset($attributeOptionsData['optionvisual']['value'])
                    ? $attributeOptionsData['optionvisual']['value']
                    : [];
                foreach ($swatchVisualFiles as $index => $swatchVisualFile) {
                    if (!isset($attributeOptionsData['optionvisual']['order'][$index])) {
                        $attributeOptionsData['optionvisual']['order'][$index] = ++$order;
                    }
                }
            }

            // Prepare visual swatches files.
            $mediaDirectory = $this->filesystem->getDirectoryRead(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA);
            $tmpMediaPath = $this->productMediaConfig->getBaseTmpMediaPath();
            $fullTmpMediaPath = $mediaDirectory->getAbsolutePath($tmpMediaPath);
            $this->driverFile->createDirectory($fullTmpMediaPath);
            foreach ($attributesOptionsData as &$attributeOptionsData) {
                $swatchVisualFiles = $attributeOptionsData['swatchvisual']['value'] ?? [];
                foreach ($swatchVisualFiles as $index => $swatchVisualFile) {
                    $this->driverFile->copy(
                        __DIR__ . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . $swatchVisualFile,
                        $fullTmpMediaPath . DIRECTORY_SEPARATOR . $swatchVisualFile
                    );
                    $newFile = $this->swatchHelper->moveImageFromTmp($swatchVisualFile);
                    if (substr($newFile, 0, 1) == '.') {
                        $newFile = substr($newFile, 1); // Fix generating swatch variations for files beginning with ".".
                    }
                    $this->swatchHelper->generateSwatchVariations($newFile);
                    $attributeOptionsData['swatchvisual']['value'][$index] = $newFile;
                }
            }

            // Add attribute options.
            foreach ($attributesOptionsData as $code => $attributeOptionsData) {
                /* @var \Magento\Catalog\Model\ResourceModel\Eav\Attribute $attribute */
                $attribute = $this->attributeRepository->get($code);
                $attribute->addData($attributeOptionsData);
                $attribute->save();
            }
        } catch (\Exception $ex) {
            throw new \Exception(__('There was an error adding product attributes.'), 0, $ex);
        }
    }
}

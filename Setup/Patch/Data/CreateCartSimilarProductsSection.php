<?php
/**
 * Indaus Setup
 *
 * @author Thuy Nguyen <thuy.nguyen@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Indaus\Setup\Setup\Patch\AbstractDataCmsPatch;
use Magento\Banner\Model\Banner\Validator;
use Magento\Banner\Model\ResourceModel\Banner;
use Magento\BannerCustomerSegment\Model\ResourceModel\BannerSegmentLink;
use Magento\Cms\Api\BlockRepositoryInterface;
use Magento\Cms\Api\PageRepositoryInterface;
use Magento\Cms\Model\BlockFactory;
use Magento\Cms\Model\GetBlockByIdentifier;
use Magento\Cms\Model\GetPageByIdentifier;
use Magento\Cms\Model\PageFactory;
use Magento\Cms\Model\ResourceModel\Block as ResourceBlock;
use Magento\Cms\Model\ResourceModel\Page as ResourcePage;
use Magento\Framework\App\State;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Module\Dir;
use Magento\Framework\Module\Dir\Reader as ModuleDirReader;
use Magento\Framework\Setup\Patch\PatchHistory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Theme\Model\ResourceModel\Theme\CollectionFactory as ThemeCollectionFactory;
use Magento\Widget\Model\Widget\InstanceFactory;
use Magento\Banner\Model\BannerFactory;
use Magento\CustomerSegment\Model\SegmentFactory;
use Magento\Banner\Model\ResourceModel\Banner\CollectionFactory as BannerCollectionFactory;

/**
 * Class CreateCartSimilarProductsSection
 */
class CreateCartSimilarProductsSection extends AbstractDataCmsPatch
{
    /**
     * @var BannerFactory
     */
    private BannerFactory $bannerFactory;

    /**
     * @var BannerSegmentLink
     */
    private BannerSegmentLink $bannerSegmentLink;

    /**
     * @var SegmentFactory
     */
    private SegmentFactory $segmentFactory;

    /**
     * @var BannerCollectionFactory
     */
    private BannerCollectionFactory $bannerCollectionFactory;

    /**
     * @var Banner
     */
    private Banner $resourceBanner;

    private const array SEGMENT_NAMES = ['Not Logged In Segment'];

    /**
     * @param PageFactory $pageFactory
     * @param BlockFactory $blockFactory
     * @param PageRepositoryInterface $pageRepository
     * @param BlockRepositoryInterface $blockRepository
     * @param ResourceBlock $blockResourceModel
     * @param ResourcePage $pageResourceModel
     * @param ModuleDirReader $moduleReader
     * @param PatchHistory $patchHistory
     * @param StoreManagerInterface $storeManager
     * @param GetBlockByIdentifier $getBlockByIdentifier
     * @param GetPageByIdentifier $getPageByIdentifier
     * @param State $state
     * @param InstanceFactory $widgetFactory
     * @param ThemeCollectionFactory $themeCollectionFactory
     * @param BannerFactory $bannerFactory
     * @param Validator $bannerValidator
     * @param BannerSegmentLink $bannerSegmentLink
     * @param SegmentFactory $segmentFactory
     * @param Banner $resourceBanner
     * @param BannerCollectionFactory $bannerCollectionFactory
     */
    public function __construct(
        PageFactory              $pageFactory,
        BlockFactory             $blockFactory,
        PageRepositoryInterface  $pageRepository,
        BlockRepositoryInterface $blockRepository,
        ResourceBlock            $blockResourceModel,
        ResourcePage             $pageResourceModel,
        ModuleDirReader          $moduleReader,
        PatchHistory             $patchHistory,
        StoreManagerInterface    $storeManager,
        GetBlockByIdentifier     $getBlockByIdentifier,
        GetPageByIdentifier      $getPageByIdentifier,
        State                    $state,
        InstanceFactory          $widgetFactory,
        ThemeCollectionFactory   $themeCollectionFactory,
        BannerFactory            $bannerFactory,
        Validator                $bannerValidator,
        BannerSegmentLink        $bannerSegmentLink,
        SegmentFactory           $segmentFactory,
        Banner                   $resourceBanner,
        BannerCollectionFactory  $bannerCollectionFactory,
    ) {
        parent::__construct($pageFactory, $blockFactory, $pageRepository, $blockRepository, $blockResourceModel, $pageResourceModel, $moduleReader, $patchHistory, $storeManager, $getBlockByIdentifier, $getPageByIdentifier, $state, $widgetFactory, $themeCollectionFactory);
        $this->bannerSegmentLink = $bannerSegmentLink;
        $this->segmentFactory = $segmentFactory;
        $this->bannerFactory = $bannerFactory;
        $this->resourceBanner = $resourceBanner;
        $this->bannerCollectionFactory = $bannerCollectionFactory;
    }

    /**
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function apply(): void
    {
        $segmentIds = [];
        $storeIds = [];
        foreach (self::HYVA_STORES_CODE as $storeCode) {
            $store = $this->storeManager->getStore($storeCode);
            $storeIds[]  = $store->getId();
        }
        foreach (self::SEGMENT_NAMES as $segmentName) {
            $segmentIds[] = $this->getCustomerSegmentByName($segmentName)->getId();
        }
        $banner = $this->createDynamicBlock($segmentIds);
        if(!$banner) return;
        $this->createSimilarCmsBlock($banner->getId(), $storeIds);
        $this->createSimilarWidget();
    }

    /**
     * @return void
     *
     * @throws LocalizedException
     */
    private function createSimilarWidget(): void
    {
        $params = [
            'theme' => 'Indaus_Hyva/base',
            'title' => 'Cart Dynamic similar products - B2C',
            'block_id' => 'hyva_dynamic_similar_products',
            'sort_order' => 10,
            'page_groups' => [
                [
                    'page_group' => 'pages',
                    'pages' =>
                        [
                            'page_id' => null,
                            'page_group' => 'pages',
                            'layout_handle' => 'checkout_cart_index',
                            'for' => 'all',
                            'block' => 'page.bottom',
                            'template' => 'widget/static_block/default.phtml',
                        ]
                ]
            ]
        ];

        $this->createWidget($params);

        $params = [
            'theme' => 'Indaus_Hyva/b2b',
            'title' => 'Cart Dynamic similar products - B2B',
            'block_id' => 'hyva_dynamic_similar_products',
            'sort_order' => 10,
            'page_groups' => [
                [
                    'page_group' => 'pages',
                    'pages' =>
                        [
                            'page_id' => null,
                            'page_group' => 'pages',
                            'layout_handle' => 'checkout_cart_index',
                            'for' => 'all',
                            'block' => 'page.bottom',
                            'template' => 'widget/static_block/default.phtml',
                        ]
                ]
            ]
        ];

        $this->createWidget($params);
    }

    private function getCustomerSegmentByName($segmentName)
    {
        $segmentCollection = $this->segmentFactory->create()->getCollection();
        $segmentCollection->addFieldToFilter('name', $segmentName);

        if ($segmentCollection->getSize()) {
            return $segmentCollection->getFirstItem();
        }

        return null;
    }

    /**
     * @param $segmentIds
     *
     * @return \Magento\Banner\Model\Banner|null
     */
    private function createDynamicBlock($segmentIds): \Magento\Banner\Model\Banner|null
    {
        $collection = $this->bannerCollectionFactory->create()
            ->addFieldToFilter('name', 'Cart similar products')
            ->setPageSize(1);
        $banner = $collection->getFirstItem();
        if (!$banner->getId()) {
            $banner = $this->bannerFactory->create()
                ->setData('name', 'Cart similar products')
                ->setData('is_enabled', 1)
                ->save();
        }
        try {
            $this->resourceBanner->saveStoreContents($banner->getId(), [
                0 => file_get_contents(
                    sprintf(
                        "%s/migration/blocks/cart_similar_products_dynamic_block.txt",
                        $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
                    )
                )
            ]);
            $this->bannerSegmentLink->saveBannerSegments($banner->getId(), $segmentIds);

            return $banner;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * @param $bannerId
     * @param $storeIds
     *
     * @return void
     *
     * @throws LocalizedException
     */
    private function createSimilarCmsBlock($bannerId, $storeIds): void
    {
        $block = $this->blockFactory->create();
        $this->blockResourceModel->load($block, 'hyva_dynamic_similar_products', 'identifier');
        $blockContent = file_get_contents(
            sprintf(
                "%s/migration/blocks/" . 'cart_similar_products_cms_block.txt',
                $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
            )
        );
        $content = str_replace('dynamic_block_id', (string) $bannerId, $blockContent);
        $tailwindContent = file_get_contents(
            sprintf(
                '%s/migration/tailwindcss/'.'cart_similar_products_cms_block.txt',
                $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
            )
        );
        if(!$block->getId()){
            $block->setTitle('Cart page - Dynamic Similar Products')
                ->setIdentifier('hyva_dynamic_similar_products')
                ->setContent($content)
                ->setTailwindcss([
                    'frontend/Indaus_Hyva/base' => $tailwindContent,
                    'frontend/Indaus_Hyva/b2b' => $tailwindContent
                ])
                ->setStoreId($storeIds);

        } else {
            $block->setContent($content)
                ->setTailwindcss([
                    'frontend/Indaus_Hyva/base' => $tailwindContent,
                    'frontend/Indaus_Hyva/b2b' => $tailwindContent
                ])
                ->setStoreId($storeIds);
        }
        $this->blockRepository->save($block);
    }}

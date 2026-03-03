<?php
/**
 * Indaus Setup
 *
 * @author Giang Tran <giang.tran@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch;

use Magento\Cms\Api\BlockRepositoryInterface;
use Magento\Cms\Api\PageRepositoryInterface;
use Magento\Cms\Model\ResourceModel\Block as ResourceBlock;
use Magento\Cms\Model\ResourceModel\Page as ResourcePage;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Module\Dir;
use Magento\Framework\Module\Dir\Reader as ModuleDirReader;
use Magento\Cms\Model\PageFactory;
use Magento\Cms\Model\BlockFactory;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchHistory;
use Magento\Cms\Model\GetBlockByIdentifier;
use Magento\Cms\Model\GetPageByIdentifier;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\State;
use Magento\Widget\Model\Widget\InstanceFactory;
use Magento\Theme\Model\ResourceModel\Theme\CollectionFactory as ThemeCollectionFactory;

/**
 * Class AbstractDataCmsPatch.
 */
abstract class AbstractDataCmsPatch implements DataPatchInterface
{
    const array HYVA_STORES_CODE = ['ia_b2c', 'ia_b2b'];
    const string B2C_STORE_CODE = 'ia_b2c';
    const string B2B_STORE_CODE = 'ia_b2b';

    /**
     * @var PageFactory
     */
    protected PageFactory $pageFactory;

    /**
     * @var BlockFactory
     */
    protected BlockFactory $blockFactory;

    /**
     * @var PageRepositoryInterface
     */
    protected PageRepositoryInterface $pageRepository;

    /**
     * @var BlockRepositoryInterface
     */
    protected BlockRepositoryInterface $blockRepository;

    /**
     * @var ResourceBlock
     */
    protected ResourceBlock $blockResourceModel;

    /**
     * @var ResourcePage
     */
    protected ResourcePage $pageResourceModel;

    /**
     * @var ModuleDirReader
     */
    protected ModuleDirReader $moduleReader;

    /**
     * @var PatchHistory
     */
    protected PatchHistory $patchHistory;

    /**
     * @var StoreManagerInterface
     */
    protected StoreManagerInterface $storeManager;

    /**
     * @var GetBlockByIdentifier
     */
    protected GetBlockByIdentifier $getBlockByIdentifier;

    /**
     * @var GetPageByIdentifier
     */
    protected GetPageByIdentifier $getPageByIdentifier;

    /**
     * @var State
     */
    protected State $state;

    /**
     * @var InstanceFactory
     */
    protected InstanceFactory $widgetFactory;

    /**
     * @var ThemeCollectionFactory
     */
    protected ThemeCollectionFactory $themeCollectionFactory;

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
     */
    public function __construct(
        PageFactory $pageFactory,
        BlockFactory $blockFactory,
        PageRepositoryInterface $pageRepository,
        BlockRepositoryInterface $blockRepository,
        ResourceBlock $blockResourceModel,
        ResourcePage $pageResourceModel,
        ModuleDirReader $moduleReader,
        PatchHistory $patchHistory,
        StoreManagerInterface $storeManager,
        GetBlockByIdentifier $getBlockByIdentifier,
        GetPageByIdentifier $getPageByIdentifier,
        State $state,
        InstanceFactory $widgetFactory,
        ThemeCollectionFactory $themeCollectionFactory,
    ) {
        $this->pageFactory          = $pageFactory;
        $this->blockFactory         = $blockFactory;
        $this->pageRepository       = $pageRepository;
        $this->blockRepository      = $blockRepository;
        $this->blockResourceModel   = $blockResourceModel;
        $this->pageResourceModel    = $pageResourceModel;
        $this->moduleReader         = $moduleReader;
        $this->patchHistory         = $patchHistory;
        $this->storeManager         = $storeManager;
        $this->getBlockByIdentifier = $getBlockByIdentifier;
        $this->getPageByIdentifier  = $getPageByIdentifier;
        $this->state = $state;
        $this->widgetFactory = $widgetFactory;
        $this->themeCollectionFactory = $themeCollectionFactory;
    }

    /**
     * @param array $storeCodes
     * @param array $params
     *
     * @return void
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function createCmsBlock(array $params, array $storeCodes = self::HYVA_STORES_CODE): void
    {
        foreach ($storeCodes as $storeCode) {
            $title = $params['title'];
            $identifier = $params['identifier'];
            $contentPath = $params['content_path'];
            $theme = '';
            $tailwindContent = '';
            if (isset($params['tailwindcss'])) {
                $theme = $params['tailwindcss'][$storeCode]['theme'];
                $cssPath = $params['tailwindcss'][$storeCode]['css'];
                $tailwindContent = file_get_contents(
                    sprintf(
                        '%s/migration/tailwindcss/'.$cssPath,
                        $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
                    )
                );
            }

            $store = $this->storeManager->getStore($storeCode);
            $storeId = (int) $store->getId();
            $blockContent = file_get_contents(
                sprintf(
                    '%s/migration/blocks/' . $contentPath,
                    $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
                )
            );
            try {
                $block = $this->getBlockByIdentifier->execute($identifier, $storeId);
                $block->setContent($blockContent);
                if ($theme !== '')  $block->setTailwindcss([$theme => $tailwindContent]);

                $this->blockRepository->save($block);
            } catch (NoSuchEntityException $e) {
                $block = $this->blockFactory->create();
                $block->setTitle($title)
                    ->setIdentifier($identifier)
                    ->setContent($blockContent);
                if ($theme !== '')  $block->setTailwindcss([$theme => $tailwindContent]);

                $block->setStoreId($storeId);
                $this->blockRepository->save($block);
            }
        }
    }

    /**
     * @param array $params
     * @param array $storeCodes
     * @param array $replaceCms
     *
     * @return void
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function createCmsPage(array $params, array $storeCodes = self::HYVA_STORES_CODE, array $replaceCms = []): void
    {
        foreach ($storeCodes as $storeCode) {
            $title = $params['title'] ?? '';
            $contentHeading = $params['content_heading'] ?? $title;
            $identifier = $params['identifier'];
            $contentPath = $params['content_path'];
            $pageLayout = $params['page_layout'] ?? 'cms-full-width';
            $theme = '';
            $tailwindContent = '';
            if (isset($params['tailwindcss'])) {
                $theme = $params['tailwindcss'][$storeCode]['theme'];
                $cssPath = $params['tailwindcss'][$storeCode]['css'];
                $tailwindContent = file_get_contents(
                    sprintf(
                        '%s/migration/tailwindcss/'.$cssPath,
                        $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
                    )
                );
            }

            $store = $this->storeManager->getStore($storeCode);
            $storeId = (int) $store->getId();

            $page = $this->pageFactory->create();
            $page->setStoreId($storeId);
            $this->pageResourceModel->load($page, $identifier, 'identifier');

            $pageContent = file_get_contents(
                sprintf(
                    '%s/migration/pages/' . $contentPath,
                    $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Indaus_Setup')
                )
            );

            foreach ($replaceCms as $cmsBlockIdentifier) {

                $block = $this->blockFactory->create();
                $block->setStoreId($storeId);
                $this->blockResourceModel->load($block, $cmsBlockIdentifier, 'identifier');

                if ($block->getId()) {
                    $pageContent = str_replace($cmsBlockIdentifier, (string) $block->getId(), $pageContent);
                }
            }

            if (!$page->getId()) {
                $newPage = $this->pageFactory->create()
                    ->setTitle($title)
                    ->setContentHeading($contentHeading)
                    ->setIdentifier($identifier)
                    ->setPageLayout($pageLayout)
                    ->setIsActive(true)
                    ->setContent($pageContent);

                if ($theme !== '')  $newPage->setTailwindcss([$theme => $tailwindContent]);
                $newPage->setStoreId($storeId);
                $this->pageRepository->save($newPage);
            } else {
                $page->setContent($pageContent);
                if ($theme !== '')  $page->setTailwindcss([$theme => $tailwindContent]);
                $this->pageRepository->save($page);
            }
        }
    }

    /**
     * @param array $params
     *
     * @return void
     * @throws LocalizedException
     */
    public function updateCmsPage(array $params): void
    {
        $title = $params['title'] ?? null;
        $contentHeading = $params['content_heading'] ?? null;
        $identifier = $params['identifier'];
        $pageContent = $params['content'];
        $tailwindContent = $params['tailwindcss'] ?? null;

        $page = $this->pageFactory->create();
        $this->pageResourceModel->load($page, $identifier, 'identifier');
        if ($page->getId()) {
            $page->setContent($pageContent);
            if ($title) $page->setTitle($title);
            if ($contentHeading) $page->setContentHeading($contentHeading);
            if ($tailwindContent) $page->setTailwindcss($tailwindContent);

            $this->pageRepository->save($page);
        }
    }

    /**
     * @param array $params
     *
     * @return void
     * @throws LocalizedException
     */
    public function updateCmsBlock(array $params): void
    {
        $title = $params['title'] ?? null;
        $identifier = $params['identifier'];
        $blockContent = $params['content'];
        $tailwindContent = $params['tailwindcss'] ?? null;

        $block = $this->blockFactory->create();
        $this->blockResourceModel->load($block, $identifier, 'identifier');
        if ($block->getId()) {
            $block->setContent($blockContent);
            if ($title) $block->setTitle($title);
            if ($tailwindContent) $block->setTailwindcss($tailwindContent);

            $this->blockRepository->save($block);
        }
    }

    /**
     * @param array $params
     * @param array $storeCodes
     *
     * @return void
     * @throws NoSuchEntityException
     */
    public function createWidget(array $params, array $storeCodes = self::HYVA_STORES_CODE): void
    {
        try {
            $this->state->setAreaCode('frontend');
        } catch (LocalizedException $e) {}
        $themeCollection = $this->themeCollectionFactory->create();
        $theme = $themeCollection->getItemByColumnValue('theme_path', $params['theme']);
        $themeId = $theme?->getId();

        if ($themeId === null) return;
        $storeIds = [];
        foreach ($storeCodes as $storeCode) {
            $store = $this->storeManager->getStore($storeCode);
            $storeIds[] = $store->getId();
        }
        $widgetData = [
            'instance_type' => 'Magento\Cms\Block\Widget\Block',
            'theme_id' => $themeId,
            'title' => $params['title'],
            'store_ids' => $storeIds,
            'widget_parameters' => [
                'block_id' => $params['block_id'],
            ],
            'sort_order' => $params['sort_order'],
            'page_groups' => $params['page_groups']
        ];
        $widgetInstance = $this->widgetFactory->create();
        $widgetInstance->setData($widgetData);
        $widgetInstance->save();
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getAliases(): array
    {
        return [];
    }
}

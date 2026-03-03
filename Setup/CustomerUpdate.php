<?php
/**
 * Copyright © 2019 Balance Internet Pty., Ltd. All rights reserved.
 * See COPYING.txt for license details.
 */
namespace Indaus\Setup\Setup;

use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\Api\FilterBuilder;
use Magento\Customer\Api\CustomerRepositoryInterface;

/**
 * Class CustomerUpdate
 * @package Indaus\Setup\Setup
 */
class CustomerUpdate
{
    /**
     * @var CustomerRepositoryInterface
     */
    protected $customerRepository;

    /**
     * @var SearchCriteriaBuilder
     */
    protected $searchCriteriaBuilder;

    /**
     * @var FilterBuilder
     */
    protected $filterBuilder;

    /**
     * @var \Psr\Log\LoggerInterface
     */
    protected $logger;

    /**
     * CustomerUpdate constructor.
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param FilterBuilder $filterBuilder
     * @param CustomerRepositoryInterface $customerRepository
     */
    public function __construct(
        SearchCriteriaBuilder $searchCriteriaBuilder,
        FilterBuilder $filterBuilder,
        CustomerRepositoryInterface $customerRepository,
        \Psr\Log\LoggerInterface $logger
    ) {
        $this->searchCriteriaBuilder    = $searchCriteriaBuilder;
        $this->filterBuilder            = $filterBuilder;
        $this->customerRepository       = $customerRepository;
        $this->logger                   = $logger;
    }


    /**
     * Update customer to other website
     *
     * @param $oldWebsiteId
     * @param $newWebsiteId
     * @param $newStoreId
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function changeCustomerWebsite($oldWebsiteId, $newWebsiteId, $newStoreId)
    {
        $filters[] = $this->filterBuilder
            ->setField('website_id')
            ->setConditionType('eq')
            ->setValue($oldWebsiteId)
            ->create();
        $searchCriteria = $this->searchCriteriaBuilder->addFilters($filters)->create();
        $customerList = $this->customerRepository->getList($searchCriteria);
        foreach ($customerList->getItems() as $customer) {
            try {
                $customer->setWebsiteId($newWebsiteId);
                $customer->setStoreId($newStoreId);
                $extensionAttributes = $customer->getExtensionAttributes();
                $extensionAttributes->setRoleId(\Indaus\Customer\Api\RoleInterface::ROLE_B2C_USER);
                $customer->setExtensionAttributes($extensionAttributes);
                $this->customerRepository->save($customer);
            } catch (\Exception $e) {
                $this->logger->notice('Error on changing website. Customer email = '. $customer->getEmail());
                $this->logger->notice($e->getMessage());
                continue;
            }
        }
    }

}

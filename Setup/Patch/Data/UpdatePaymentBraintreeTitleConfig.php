<?php
/**
 * Indaus_Setup
 *
 * @author Duong Nguyen Viet <duong.nguyen@balanceinternet.com.au>
 * @copyright Balance Internet Pty Ltd (https://www.balanceinternet.com.au)
 */
declare(strict_types=1);

namespace Indaus\Setup\Setup\Patch\Data;

use Magento\Framework\App\Config\Storage\WriterInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Class UpdatePaymentBraintreeTitleConfig
 */
class UpdatePaymentBraintreeTitleConfig implements DataPatchInterface
{
    private const string XML_PATH_PAYMENT_BRAINTREE_TITLE = 'payment/braintree/title';

    /**
     * Constructor
     *
     * @param WriterInterface $configWriter
     */
    public function __construct(
        private readonly WriterInterface $configWriter,
    ) {
    }

    /**
     * @inheritDoc
     */
    public function apply(): void
    {
        $this->configWriter->save(self::XML_PATH_PAYMENT_BRAINTREE_TITLE, 'Credit/Debit card');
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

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
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Class UpdateAddressHtmlTemplateConfig
 */
class UpdateAddressHtmlTemplateConfig implements DataPatchInterface
{
    private const string XML_PATH_CUSTOMER_ADDRESS_TEMPLATES_HTML = 'customer/address_templates/html';

    private const array APPLIED_STORES_CODE = ['ia_b2c', 'ia_b2b'];

    /**
     * Constructor
     *
     * @param WriterInterface $configWriter
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private readonly WriterInterface $configWriter,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * @inheritDoc
     */
    public function apply(): void
    {
        foreach (self::APPLIED_STORES_CODE as $storeCode) {
            $storeId = $this->storeManager->getStore($storeCode)->getId();
            $this->configWriter->save(
                self::XML_PATH_CUSTOMER_ADDRESS_TEMPLATES_HTML,
                '{{depend prefix}}{{var prefix}} {{/depend}}{{var firstname}} {{depend middlename}}{{var middlename}} {{/depend}}{{var lastname}}{{depend suffix}} {{var suffix}}{{/depend}}{{depend firstname}}<br />{{/depend}}
{{depend company}}{{var company}}<br />{{/depend}}
{{if street1}}{{var street1}}<br />{{/if}}
{{depend street2}}{{var street2}}<br />{{/depend}}
{{depend street3}}{{var street3}}<br />{{/depend}}
{{depend street4}}{{var street4}}<br />{{/depend}}
{{if city}}{{var city}},  {{/if}}{{if region}}{{var region}}, {{/if}}{{if postcode}}{{var postcode}}{{/if}}<br />
{{depend telephone}}{{var telephone}}{{/depend}}
{{depend fax}}<br />F: {{var fax}}{{/depend}}
{{depend vat_id}}<br />VAT: {{var vat_id}}{{/depend}}',
                ScopeInterface::SCOPE_STORES,
                $storeId
            );
        }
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

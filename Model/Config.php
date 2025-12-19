<?php declare(strict_types=1);

/**
 * @version 1.0.0
 * @author Ajay Khampariya
 * @package Demo
 */

namespace Demo\PromotionalMessage\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Config class - retrieves configuration for module
 */
class Config
{
    const string XML_CONFIG_PATH_ENABLED = 'sales/promo_message/enabled';
    const string XML_CONFIG_PATH_ATTRIBUTE_CODE = 'sales/promo_message/attribute_code';
    const string XML_CONFIG_PATH_DEFAULT_MESSAGE = 'sales/promo_message/default_message';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
    ) {
    }

    /**
     * module enabled or not T/F
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_CONFIG_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * gets attribute code, e.g., special_promo
     * @param int|null $storeId
     * @return string|null
     */
    public function getProductAttributeCode(?int $storeId = null): ?string
    {
        return $this->scopeConfig->getValue(
            self::XML_CONFIG_PATH_ATTRIBUTE_CODE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * gets promo message
     * @param int|null $storeId
     * @return string|null
     */
    public function getDefaultPromoMsg(?int $storeId = null): ?string
    {
        return $this->scopeConfig->getValue(
            self::XML_CONFIG_PATH_DEFAULT_MESSAGE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}

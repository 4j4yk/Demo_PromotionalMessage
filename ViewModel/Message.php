<?php declare(strict_types=1);

/**
 * @version 1.0.0
 * @author Ajay Khampariya
 * @package Demo
 */

namespace Demo\PromotionalMessage\ViewModel;

use Demo\PromotionalMessage\Model\Config;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * Message class - viewModel to display promotional code on template
 */
readonly class Message implements ArgumentInterface
{

    /**
     * @param Config $config
     * @param Registry $registry
     */
    public function __construct(
        public Config $config,
        private Registry $registry
    ) {
    }

    /**
     * get promo msg from product attribute or default text if module is enabled
     *
     * @return string|bool
     */
    public function getMessage(): string|bool
    {
        if ($this->config->isEnabled()) {
            return $this->config->getProductAttributeCode()
                ? $this->getPromotionalMessageFromProduct() : $this->config->getDefaultPromoMsg();
        }
        return false;
    }

    /**
     * get value promo msg from product if empty, fallback to default msg when module is enabled
     * @return string
     */
    public function getPromotionalMessageFromProduct(): string
    {
        return $this->getProduct()->getData($this->config->getProductAttributeCode())
            ?: $this->config->getDefaultPromoMsg(); // short-ternary
    }

    /**
     * get current product
     * @return ProductInterface|null
     */
    public function getProduct(): ?ProductInterface
    {
        $product = $this->registry->registry('current_product');

        if (!$product instanceof \Magento\Catalog\Model\Product) {
            return null;
        }
        return $product;
    }
}

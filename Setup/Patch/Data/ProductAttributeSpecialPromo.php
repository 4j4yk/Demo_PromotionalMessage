<?php declare(strict_types=1);

/**
 * @version 1.0.0
 * @author Ajay Khampariya
 * @package Demo
 */

namespace Demo\PromotionalMessage\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchRevertableInterface;

readonly class ProductAttributeSpecialPromo implements DataPatchInterface, PatchRevertableInterface
{
    public function __construct(
        private ModuleDataSetupInterface $moduleDataSetup,
        private EavSetupFactory $eavSetupFactory
    ) {
    }

    /**
     * Create special_promo attribute
     */
    public function apply(): void
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);
        /*
         *  Check if attribute already exists
         */
        if ($eavSetup->getAttributeId(Product::ENTITY, 'special_promo')) {
            $this->moduleDataSetup->getConnection()->endSetup();
            return;
        }

        $eavSetup->addAttribute(
            Product::ENTITY,
            'special_promo',
            [
                'type' => 'text',
                'label' => 'Special Promotion',
                'input' => 'textarea',
                'required' => false,
                'sort_order' => 100,
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'user_defined' => true,
                'searchable' => false,
                'filterable' => false,
                'comparable' => false,
                'visible_on_front' => false,
                'used_in_product_listing' => false,
                'unique' => false,
                'apply_to' => '',
                'group' => 'Content',
                'is_used_in_grid' => false,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => false
            ]
        );

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * Remove special_promo attribute {optional}
     */
    public function revert(): void
    {
        /*
         * optional, remove attribute code when module is uninstalled
         */
    }

    /**
     * @inheritdoc
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @inheritdoc
     */
    public function getAliases(): array
    {
        return [];
    }
}

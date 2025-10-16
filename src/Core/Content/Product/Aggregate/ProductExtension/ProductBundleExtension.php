<?php declare(strict_types=1);

namespace ProductBundle\Core\Content\Product\Aggregate\ProductExtension;

use Shopware\Core\Content\Product\ProductDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityExtension;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\ApiAware;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use ProductBundle\Entity\ProductBundleAssignedProduct\ProductBundleAssignedProductDefinition;

class ProductBundleExtension extends EntityExtension
{
    public function getDefinitionClass(): string
    {
        return ProductDefinition::class;
    }

    public function extendFields(FieldCollection $collection): void
    {
        $collection->add(
            (new OneToManyAssociationField(
                'bundleAssignments',                                
                ProductBundleAssignedProductDefinition::class,     
                'product_id',                                       
                'id'
            ))->addFlags(new ApiAware())
        );
    }
}

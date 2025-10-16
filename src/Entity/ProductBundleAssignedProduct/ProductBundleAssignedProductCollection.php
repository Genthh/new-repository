<?php declare(strict_types=1);

namespace ProductBundle\Entity\ProductBundleAssignedProduct;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @method void add(ProductBundleAssignedProductEntity $entity)
 * @method void set(string $key, ProductBundleAssignedProductEntity $entity)
 * @method ProductBundleAssignedProductEntity[] getIterator()
 * @method ProductBundleAssignedProductEntity[] getElements()
 * @method ProductBundleAssignedProductEntity|null get(string $key)
 * @method ProductBundleAssignedProductEntity|null first()
 * @method ProductBundleAssignedProductEntity|null last()
 */
class ProductBundleAssignedProductCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return ProductBundleAssignedProductEntity::class;
    }
}

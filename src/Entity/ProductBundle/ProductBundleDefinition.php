<?php declare(strict_types=1);

namespace ProductBundle\Entity\ProductBundle;

use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\BoolField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\TranslationsAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use ProductBundle\Entity\ProductBundleTranslation\ProductBundleTranslationDefinition;
use ProductBundle\Entity\ProductBundleAssignedProduct\ProductBundleAssignedProductDefinition;

class ProductBundleDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'product_bundle';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return ProductBundleEntity::class;
    }

    public function getCollectionClass(): string
    {
        return ProductBundleCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new PrimaryKey(), new Required()),
            (new StringField('title', 'title'))->addFlags(new Required()),
            new BoolField('active', 'active'),

            new TranslationsAssociationField(ProductBundleTranslationDefinition::class, 'product_bundle_id'),

            new OneToManyAssociationField(
                'assignedProducts',
                ProductBundleAssignedProductDefinition::class,
                'bundle_id',
                'id'
            ),
        ]);
    }
}

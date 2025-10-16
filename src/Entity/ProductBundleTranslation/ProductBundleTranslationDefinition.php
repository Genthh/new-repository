<?php declare(strict_types=1);

namespace ProductBundle\Entity\ProductBundleTranslation;

use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use ProductBundle\Entity\ProductBundle\ProductBundleDefinition;

class ProductBundleTranslationDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'product_bundle_translation';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return ProductBundleTranslationEntity::class;
    }

    public function getCollectionClass(): string
    {
        return ProductBundleTranslationCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new FkField('product_bundle_id', 'productBundleId', ProductBundleDefinition::class))
                ->addFlags(new PrimaryKey(), new Required()),
            (new FkField('language_id', 'languageId', 'language'))
                ->addFlags(new PrimaryKey(), new Required()),
            (new StringField('title', 'title'))->addFlags(new Required()),
        ]);
    }
}

<?php declare(strict_types=1);

namespace ProductBundle\Entity\ProductBundleTranslation;

use Shopware\Core\Framework\DataAbstractionLayer\TranslationEntity;

class ProductBundleTranslationEntity extends TranslationEntity
{
    protected string $title;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
}

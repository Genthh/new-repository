<?php declare(strict_types=1);

namespace ProductBundle\Entity\ProductBundle;

use Shopware\Core\Framework\DataAbstractionLayer\Entity;
use Shopware\Core\Framework\DataAbstractionLayer\EntityIdTrait;
use ProductBundle\Entity\ProductBundleAssignedProduct\ProductBundleAssignedProductCollection;
use ProductBundle\Entity\ProductBundleTranslation\ProductBundleTranslationCollection;

class ProductBundleEntity extends Entity
{
    use EntityIdTrait;

    protected string $title;
    protected bool $active = true;

    protected ?ProductBundleAssignedProductCollection $assignedProducts = null;
    protected ?ProductBundleTranslationCollection $translations = null;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function getAssignedProducts(): ?ProductBundleAssignedProductCollection
    {
        return $this->assignedProducts;
    }

    public function setAssignedProducts(?ProductBundleAssignedProductCollection $assignedProducts): void
    {
        $this->assignedProducts = $assignedProducts;
    }

    public function getTranslations(): ?ProductBundleTranslationCollection
    {
        return $this->translations;
    }

    public function setTranslations(?ProductBundleTranslationCollection $translations): void
    {
        $this->translations = $translations;
    }
}

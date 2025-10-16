<?php declare(strict_types=1);

namespace ProductBundle\Storefront\Subscriber;

use ProductBundle\Entity\ProductBundleAssignedProduct\ProductBundleAssignedProductEntity;
use Shopware\Storefront\Page\Product\ProductPageLoadedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Shopware\Core\Framework\DataAbstractionLayer\EntityRepository;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Criteria;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsFilter;
use Shopware\Core\Framework\DataAbstractionLayer\Search\Filter\EqualsAnyFilter;
use Shopware\Core\Content\Product\ProductEntity;

class ProductPageSubscriber implements EventSubscriberInterface
{
    private EntityRepository $assignedRepo;

    public function __construct(EntityRepository $assignedRepo)
    {
        $this->assignedRepo = $assignedRepo;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ProductPageLoadedEvent::class => 'onProductPageLoaded',
        ];
    }

    public function onProductPageLoaded(ProductPageLoadedEvent $event): void
    {
        /** @var ProductEntity|null $product */
        $product = $event->getPage()->getProduct();
        if (!$product) {
            return;
        }

        $context = $event->getContext();
        $productId = $product->getId();

        $criteria = new Criteria();
        $criteria->addFilter(new EqualsFilter('productId', $productId));
        $criteria->addAssociation('bundle');

        /** @var \Shopware\Core\Framework\DataAbstractionLayer\Search\EntitySearchResult<ProductBundleAssignedProductEntity> $assignedBundles */
        $assignedBundles = $this->assignedRepo->search($criteria, $context);

        if ($assignedBundles->count() === 0) {
            return;
        }

        $bundleIds = [];
        /** @var ProductBundleAssignedProductEntity $assigned */
        foreach ($assignedBundles->getEntities() as $assigned) {
            $bundleIds[] = $assigned->getBundleId();
        }

        $bundleProductsCriteria = new Criteria();
        $bundleProductsCriteria->addFilter(new EqualsAnyFilter('bundleId', $bundleIds));
        $bundleProductsCriteria->addAssociation('product');
        $bundleProductsCriteria->addAssociation('bundle');

        $bundleProducts = $this->assignedRepo->search($bundleProductsCriteria, $context);

        if ($bundleProducts->count() > 0) {
            $product->addExtension('bundleAssignments', $bundleProducts->getEntities());
        }
    }
}

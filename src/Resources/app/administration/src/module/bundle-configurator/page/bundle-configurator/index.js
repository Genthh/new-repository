import template from './bundle-configurator.html.twig';

const { Component, Mixin } = Shopware;
const { Criteria } = Shopware.Data;

Component.register('bundle-configurator', {
    template,
    inject: ['repositoryFactory', 'acl'],
    mixins: [Mixin.getByName('notification')],

    data() {
        return {
            bundleRepo: null,
            assignedRepo: null,
            productRepo: null,

            bundles: [],
            assignedProducts: [],
            newBundle: { title: '', active: true },

            selectedBundle: null,

            showAssignModal: false,
            selectedBundleForAssign: null,
            selectedProductId: null,
            assignQuantity: 1,

            isLoading: false,
            isAssigning: false
        };
    },

    created() {
        this.bundleRepo = this.repositoryFactory.create('product_bundle');
        this.assignedRepo = this.repositoryFactory.create('product_bundle_assigned_products');
        this.productRepo = this.repositoryFactory.create('product');
        this.loadBundles();
    },

    methods: {
        async loadBundles() {
            this.isLoading = true;
            const criteria = new Criteria(1, 25);
            this.bundles = await this.bundleRepo.search(criteria, Shopware.Context.api);
            this.isLoading = false;
        },

        async createBundle() {
            if (!this.newBundle.title.trim()) {
                this.createNotificationWarning({ message: 'Bundle title cannot be empty.' });
                return;
            }

            const bundle = this.bundleRepo.create(Shopware.Context.api);
            bundle.title = this.newBundle.title;
            bundle.active = this.newBundle.active;

            await this.bundleRepo.save(bundle, Shopware.Context.api);
            this.newBundle = { title: '', active: true };
            await this.loadBundles();
            this.createNotificationSuccess({ message: 'Bundle created successfully!' });
        },

        async selectBundle(bundle) {
            this.selectedBundle = bundle;
            await this.loadAssignedProducts(bundle.id);
        },

        async loadAssignedProducts(bundleId) {
            const criteria = new Shopware.Data.Criteria(1, 50);
        
            criteria.addAssociation('product.cover.media');
            criteria.getAssociation('product').addAssociation('translations');
        
            criteria.addFilter(Shopware.Data.Criteria.equals('bundleId', bundleId));
            this.assignedProducts = await this.assignedRepo.search(criteria, Shopware.Context.api);
        
            console.log('[Bundle Configurator] Loaded assigned products:', this.assignedProducts);
        },

        async removeProduct(assignedId) {
            await this.assignedRepo.delete(assignedId, Shopware.Context.api);
            await this.loadAssignedProducts(this.selectedBundle.id);
            this.createNotificationSuccess({ message: 'Product removed successfully.' });
        },

        async deleteBundle(bundleId) {
            try {
                this.isLoading = true;
        
                await this.bundleRepo.delete(bundleId, Shopware.Context.api);
        
                if (this.selectedBundle?.id === bundleId) {
                    this.selectedBundle = null;
                    this.assignedProducts = [];
                }
        
                await this.loadBundles();
        
                this.createNotificationSuccess({
                    message: 'Bundle deleted successfully.'
                });
            } catch (error) {
                console.error('[Bundle Configurator] Failed to delete bundle:', error);
                this.createNotificationError({
                    message: 'Failed to delete bundle. Check console for details.'
                });
            } finally {
                this.isLoading = false;
            }
        },
        
        
        openAssignModal(bundle) {
            this.selectedBundleForAssign = bundle;
            this.selectedProductId = null;
            this.assignQuantity = 1;
            this.showAssignModal = true;
        },

        closeAssignModal() {
            this.showAssignModal = false;
        },

        async confirmAssignProduct() {
            if (!this.selectedBundleForAssign || !this.selectedProductId) {
                this.createNotificationWarning({
                    message: 'Please select a product before assigning.'
                });
                return;
            }

            this.isAssigning = true;

            const assigned = this.assignedRepo.create(Shopware.Context.api);
            assigned.bundleId = this.selectedBundleForAssign.id;
            assigned.productId = this.selectedProductId;
            assigned.quantity = this.assignQuantity;

            await this.assignedRepo.save(assigned, Shopware.Context.api);
            this.isAssigning = false;
            this.showAssignModal = false;

            this.createNotificationSuccess({
                message: 'Product assigned successfully!'
            });

            if (this.selectedBundle && this.selectedBundle.id === this.selectedBundleForAssign.id) {
                await this.loadAssignedProducts(this.selectedBundle.id);
            }
        }
    }
});

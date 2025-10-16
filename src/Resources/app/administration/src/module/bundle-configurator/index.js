import './page/bundle-configurator';


const { Module } = Shopware;

Module.register('bundle-configurator', {
    type: 'plugin',
    name: 'Bundle Configurator',
    title: 'bundle-configurator.general.mainMenuItemGeneral',
    description: 'Manage product bundles',
    color: '#9AA8B5',
    icon: 'default-shopping-paper-bag-product',

    routes: {
        index: {
            component: 'bundle-configurator',
            path: 'index',
        },
    },

    navigation: [{
        id: 'bundle-configurator',
        label: 'Bundle Configurator',
        color: '#9AA8B5',
        path: 'bundle.configurator.index',
        parent: 'sw-catalogue', 
        position: 100,
        privilege: 'product.viewer',
    }],
});

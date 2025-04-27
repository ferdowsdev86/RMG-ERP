import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);
import Dashboard from '../components/OS/Dashboard';
import ProductionEntry from '../components/OS/Dashboard';
import OrderList from '../components/OS/Orders/List';

const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            path: '/os',
            name: 'dashboard',
            component: Dashboard,
            meta:{
                title: 'Dashboard',
            },
            props: true
        },
        {
            path: '/os/orders',
            name: 'os-order-list',
            component: OrderList,
            meta:{
                title: 'Orders',
            },
            props: true
        },
        {
            path: '/os/production-entry',
            name: 'os-production-entry',
            component: ProductionEntry,
            meta:{
                title: 'Production Entry',
            },
            props: true
        },
    ],
    linkActiveClass:'active'
});

router.afterEach((to, from) => {
    Vue.nextTick( () => {
        document.title = to.meta.title ? to.meta.title+' - MBM ERP' : 'MBM ERP';
    });
});

export default router; // Export the router instance


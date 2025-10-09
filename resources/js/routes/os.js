import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);
import Dashboard from '../components/OS/Dashboard';
import TransferOrder from '../components/OS/Orders/Transfer';
import OrderList from '../components/OS/Orders/List';
import OrderColorList from '../components/OS/Orders/ColorList';
import OrderPoList from '../components/OS/Orders/PoList';
import ProductionEntry from '../components/OS/Production/Entry';
import ProductionReport from '../components/OS/Production/Report';
import OrderColorReport from '../components/OS/Production/OrderColorReport.vue';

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
            path: '/os/orders/create',
            name: 'os-transfer-order',
            component: TransferOrder,
            meta:{
                title: 'Transfer Orders',
            },
            props: true
        },
        {
            path: '/os/orders-color',
            name: 'os-order-color',
            component: OrderColorList,
            meta:{
                title: 'Order Color List',
            },
            props: true
        },
        {
            path: '/os/orders-po',
            name: 'os-po-list',
            component: OrderPoList,
            meta:{
                title: 'Order PO List',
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
        {
            path: '/os/production-report',
            name: 'os-production-report',
            component: ProductionReport,
            meta:{
                title: 'Production Report',
            },
            props: true
        },
        {
            path: '/os/order-color-report',
            name: 'os-order-color-report',
            component: OrderColorReport,
            meta:{
                title: 'Order Color Report',  
            },
            props: true
        }
    ],
    linkActiveClass:'active'
});

router.afterEach((to, from) => {
    Vue.nextTick( () => {
        document.title = to.meta.title ? to.meta.title+' - MBM ERP' : 'MBM ERP';
    });
});

export default router; // Export the router instance


import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);
import Dashboard from '../components/Store-Inventory/Dashboard/Index.vue';
import Search from '../components/Store-Inventory/reports/Index.vue';

const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            path: '/store_inventory',
            name: 'dashboard',
            component: Dashboard,
            meta:{
                title: 'Dashboard - MBM ERP',
            },
            props: true
        },
        {
            path: '/store_inventory/reports/builder',
            name: 'search',
            component: Search,
            meta:{
                title: 'Dashboard - MBM ERP',
            },
            props: true
        },
        
    ],
    linkActiveClass:'active'
});

router.afterEach((to, from) => {
    Vue.nextTick( () => {
        document.title = to.meta.title ? to.meta.title : 'MBM ERP';
    });
});

export default router; // Export the router instance


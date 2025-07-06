import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);
import Dashboard from '../components/Report/Dashboard';

const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            path: '/production/overall-group-status',
            name: 'dashboard',
            component: Dashboard,
            meta:{
                title: 'Dashboard',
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


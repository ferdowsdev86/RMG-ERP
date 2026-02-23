import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);
import GroupDashboard from '../components/Report/Dashboard';
import HrReport from '../components/Report/Hr/DashboardReport';

const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            path: '/production/overall-group-status',
            name: 'group-dashboard',
            component: GroupDashboard,
            meta:{
                title: 'Group Dashboard',
            },
            props: true
        },
        {
            path: '/hr/dashboard-report',
            name: 'hr-report',
            component: HrReport,
            meta:{
                title: 'HR Report',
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


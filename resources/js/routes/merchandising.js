import Vue from 'vue';
import VueRouter from 'vue-router';
import Production from '../components/Merch/Sample/Production';
Vue.use(VueRouter);

const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            path: '/merchandising',
            name: 'dashboard',
            component: () => import('../components/Merch/dashboard/Index'),
            meta:{
                title: 'Dashboard',
            },
            props: true
        },
        {
            path: '/merch/reports/builder',
            name: 'search',
            component: () => import('../components/Merch/reports/Index'),
            meta:{
                title: 'Search',
            },
            props: true
        },
        {
            path: '/merch/reservation',
            name: 'reservation',
            component: () => import('../components/Merch/Reservation/Index'),
            meta:{
                title: 'Reservation',
            },
            props: true
        },
        {
            path: '/merch/style/style_list',
            name: 'styleList',
            component: () => import('../components/Merch/style_list'),
            meta:{
                title: 'Style List',
            },
            props: true
        },
        {
            path: '/merch/sample/daily_production',
            name: 'sampleProduction',
            component: Production,
            meta:{
                title: 'Daily Production',
            },
            props: true
        },
        {
            path: '/merch/orders',
            name: 'orderList',
            component: () => import('../components/Merch/order/list'),
            meta:{
                title: 'Order List',
            },
            props: true
        },
        {
            path: '/merch/po',
            name: 'poList',
            component: () => import('../components/Merch/po_list'),
            meta:{
                title: 'PO List',
            },
            props: true
        },
        {
            path: '/merch/new-booking/create',
            name: 'bookingCreate',
            component: () => import('../components/Merch/new-booking/Create'),
            meta:{
                title: 'Booking Create',
            },
            props: true
        },
        {
            path: '/merch/order-booking/create',
            name: 'bookingCreate',
            component: () => import('../components/Merch/booking/Create'),
            meta:{
                title: 'Booking Create',
            },
            props: true
        },
        {
            path: '/merch/order_po_booking',
            name: 'bookingList',
            component: () => import('../components/Merch/order_po_booking_list'),
            meta:{
                title: 'Booking List',
            },
            props: true
        },
        {
            path: '/merch/proforma_invoice',
            name: 'piList',
            component: () => import('../components/Merch/pi_list'),
            meta:{
                title: 'PI List',
            },
            props: true
        },
        {
            path: '/merch/transfer-shipment-schedule',
            name: 'shipmentSchedule',
            component: () => import('../components/Merch/transfer-shipment-schedule/Index'),
            meta:{
                title: 'Shipment Schedule',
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


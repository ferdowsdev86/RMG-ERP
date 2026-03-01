import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);
import Dashboard from '../components/Store-Inventory/Dashboard/Index.vue';
import Search from '../components/Store-Inventory/reports/Index.vue';
import GateInForeign from '../components/Store-Inventory/GateIn/Index.vue';
import GateInLocal from '../components/Store-Inventory/DirectGateIn/Index.vue';
import PendingOrderList from '../components/Store-Inventory/Issue/PendingOrderList.vue';
import StockCheck from '../components/Store-Inventory/StockCheckReport.vue';
import OrderSync from '../components/Store-Inventory/Support/SyncOrder.vue';
import TransferAccessories from '../components/Store-Inventory/Transfer-Inventory/Accessories/Index.vue';
const router = new VueRouter({
    mode: 'history',
    routes: [
        {
            path: '/store_inventory',
            name: 'dashboard',
            component: Dashboard,
            meta: {
                title: 'Dashboard',
            },
            props: true
        },
        {
            path: '/store_inventory/reports/builder',
            name: 'search',
            component: Search,
            meta: {
                title: 'Search',
            },
            props: true
        },
        {
            path: '/store_inventory/proforma_invoice',
            name: 'piList',
            component: () => import('../components/Merch/pi_list'),
            meta: {
                title: 'PI List',
            },
            props: true
        },
        {
            path: '/store_inventory/gate_in',
            name: 'gate_in_foreign',
            component: GateInForeign,
            meta: {
                title: 'Gate In Foreign',
            },
            props: true
        },
        {
            path: '/store_inventory/direct_gate_in',
            name: 'gate_in_local',
            component: GateInLocal,
            meta: {
                title: 'Gate In Local',
            },
            props: true
        },
        {
            path: '/store_inventory/initial-inventory-fabric',
            name: 'initial_inventory_fabric',
            component: () => import('../components/Store-Inventory/InitialInventory/Fabric/Index'),
            meta: {
                title: 'Fabric',
            },
            props: true
        },
        {
            path: '/store_inventory/initial_inventory',
            name: 'initial_inventory_accessories',
            component: () => import('../components/Store-Inventory/InitialInventory/Index'),
            meta: {
                title: 'Accessories',
            },
            props: true
        },
        {
            path: '/store_inventory/transfer-inventory',
            name: 'transfer_inventory',
            component: () => import('../components/Store-Inventory/Transfer-Inventory/Index'),
            meta: {
                title: 'Transfer Inventory',
            },
            props: true
        },
        {
            path: '/store_inventory/transfer-inventory-accessories',
            name: 'transfer_inventory_accessories',
            component: TransferAccessories,
            meta: {
                title: 'Transfer Accessories',
            },
            props: true
        },
        {
            path: '/store_inventory/inspection/fabric-inspection',
            name: 'fabric_shade_shrinkage',
            component: () => import('../components/Store-Inventory/fabric_inspection/IndexNew'),
            meta: {
                title: 'Shade Shrinkage',
            },
            props: true
        },
        {
            path: '/store_inventory/roll-update',
            name: 'roll_distribution',
            component: () => import('../components/Store-Inventory/StoreUpdate/RollUpdate'),
            meta: {
                title: 'Roll Distribution',
            },
            props: true
        },
        {
            path: '/store_inventory/inspection/four-point-inspection',
            name: 'four_point_inspection',
            component: () => import('../components/Store-Inventory/FourPointInspection/Index'),
            meta: {
                title: 'Four Point Inspection',
            },
            props: true
        },
        {
            path: '/store_inventory/wash-color-assign',
            name: 'wash_color_assign',
            component: () => import('../components/Store-Inventory/InitialInventory/WashColor/Assign'),
            meta: {
                title: 'HeadCut',
            },
            props: true
        },
        {
            path: '/store_inventory/store-issue/create',
            name: 'storeIssueCreate',
            component: () => import('../components/Store-Inventory/Issue/Create'),
            meta: {
                title: 'Issue Create',
            },
            props: true
        },
        {
            path: '/store_inventory/store-issue-pending',
            name: 'storeIssuePending',
            component: PendingOrderList,
            meta: {
                title: 'Issue Pending',
            },
            props: true
        },
        {
            path: '/store_inventory/store-issue-pending-requisition',
            name: 'storeIssuePendingRequisition',
            component: () => import('../components/Store-Inventory/Issue/PendingList'),
            meta: {
                title: 'Issue Pending Requisition',
            },
            props: true
        },
        {
            path: '/store_inventory/requisition/relaxation',
            name: 'storeRequisitionRelaxation',
            component: () => import('../components/Store-Inventory/Requisition/RelaxationList'),
            meta: {
                title: 'Fabric Relaxation',
            },
            props: true
        },
        {
            path: '/store_inventory/store-issue',
            name: 'storeIssueList',
            component: () => import('../components/Store-Inventory/Issue/StoreIssueList'),
            meta: {
                title: 'Fabric Relaxation',
            },
            props: true
        },
        {
            path: '/store_inventory/gate-in-to-inventory',
            name: 'gateInToInventory',
            component: () => import('../components/Store-Inventory/GateInToInventory'),
            meta: {
                title: 'Gate In To Inventory',
            },
            props: true
        },
        {
            path: '/store_inventory/stock-check-report',
            name: 'stockCheckReport',
            component: StockCheck,
            meta: {
                title: 'Stock Check',
            },
            props: true
        },
        {
            path: '/store_inventory/issue-disposal-list',
            name: 'issueDisposalList',
            component: () => import('../components/Store-Inventory/Issue/StoreIssueDisposalList'),
            meta: {
                title: 'Issue Disposal List',
            },
            props: true
        },
        {
            path: '/store_inventory/support/sync-order',
            name: 'orderSync',
            component: OrderSync,
            meta: {
                title: 'Order Sync',
            },
            props: true
        },
        // {
        //     path: '/store_inventory/display-roll-activity',
        //     name: 'displayRollActivity',
        //     component: () => import('../components/Store-Inventory/DisplayRollActivity'),
        //     meta: {
        //         title: 'Display Roll Activity',
        //     },
        //     props: true
        // },

    ],
    linkActiveClass: 'active'
});

router.afterEach((to, from) => {
    Vue.nextTick(() => {
        document.title = to.meta.title ? to.meta.title + ' - MBM ERP' : 'MBM ERP';
    });
});

export default router; // Export the router instance


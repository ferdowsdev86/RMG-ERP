Vue.component(
    "production-dashboard-main",
    require("../components/Production/DashboardMain.vue").default
);
Vue.component(
    "daily-production-create",
    require("../components/Production/DailyProduction/Create.vue").default
);
Vue.component(
    "production-dashboard",
    require("../components/Production/Dashboard.vue").default
);
Vue.component(
    "export-invoice",
    require("../components/Production/Export/Index.vue").default
);
Vue.component(
    "challan-list",
    require("../components/Production/Challan/Index.vue").default
);
Vue.component(
    "newchallan-list",
    require("../components/Production/NewChallan/Index.vue").default
);
Vue.component(
    "challan-receive-list",
    require("../components/Production/Challan/Receive.vue").default
);
Vue.component(
    "challan-gate-in-out",
    require("../components/Production/Challan/GateInOut.vue").default
);
// Vue.component(
//     "wash-sample-po",
//     require("../components/Production/WashSamplePo/Index.vue").default
// );

Vue.component(
    "challan-report",
    require("../components/Production/Challan/Report/Index.vue").default
);

Vue.component("truck-recieve-list", require("../components/Production/Challan/TruckRecieve.vue").default);

//packing section
Vue.component('packing-list', require('./../components/Commercial/export/packing/list.vue').default);
Vue.component('packing-entry', require('./../components/Commercial/export/packing/index.vue').default);

Vue.component('production-state-journal', require('../components/Production/Finance/ProductionStateJournal.vue').default);

//Setup
Vue.component('production-cutting-size', require('../components/ProductionTracking/Setup/CuttingSize.vue').default);
Vue.component('production-shade-shrinkage', require('../components/ProductionTracking/Setup/ShadeShrinkage.vue').default);
Vue.component('cutting-plan-percentage', require('../components/ProductionTracking/Setup/CuttingPercentage.vue').default);
Vue.component('size-category', require('../components/ProductionTracking/Setup/SizeCategory.vue').default);
Vue.component('production-defect-setup', require('../components/ProductionTracking/Setup/ProductionDefectSetup.vue').default);
Vue.component('defect-parts-setup', require('../components/ProductionTracking/Setup/DefectPartsSetup.vue').default);

Vue.component('daily-wash-send-receive-report', require('../components/ProductionTracking/ManagementReport/DailyWashSendReceiveReport.vue').default);
Vue.component('wash-balance-update', require('../components/Production/WashBalanceUpdate/Index.vue').default);
Vue.component('sub-contract-wash-challan', require('../components/Production/SubContractWashChallan/Index.vue').default);

// cutting requisition
Vue.component('cutting-requisition-create', require('../components/Production/Requisition/Create.vue').default);
Vue.component("requisitionlists", require("../components/Store-Inventory/Requisition/List.vue").default);


Vue.component('pi-list-review', require('./../components/Production/PI/PiReview.vue').default);
Vue.component("cad-bulk-consumption",require("./../components/Production/CadBulkConsumption/Index.vue").default);
Vue.component("cad-style-costing-consumption",require("./../components/Production/CadBulkConsumption/StyleCosting.vue").default);

Vue.component('foc-requisition-create', require('../components/Production/Requisition/Create.vue').default);
Vue.component("focrequisitionlists", require("../components/Store-Inventory/Requisition/List.vue").default);




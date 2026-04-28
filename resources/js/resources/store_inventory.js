window.Vue = require('vue');

// store index
Vue.component('store-index', require('../components/Store-Inventory/Index.vue').default);

Vue.component("gate-in", require("../components/Store-Inventory/GateIn/Index.vue").default);
Vue.component("transfer-receives", require("../components/Store-Inventory/TransferReceive/Index.vue").default);
Vue.component("transfer-receives-print-slip", require("../components/Store-Inventory/TransferReceive/PrintSlip.vue").default);

Vue.component("challan-received", require("../components/Store-Inventory/ChallanReceived/Index.vue").default);
Vue.component("initial-inventory", require("../components/Store-Inventory/InitialInventory/Index.vue").default);
Vue.component("four-point-inspection", require("../components/Store-Inventory/FourPointInspection/Index.vue").default);
Vue.component("fabric-defect-instruction-point", require("../components/Store-Inventory/FabricDefectInstructionPoint/Index.vue").default);
Vue.component("fabric-inspection-report", require("../components/Store-Inventory/FabricInspectionReport/Index.vue").default);
Vue.component("fabric-weight-record", require("../components/Store-Inventory/FabricWeightRecord/Index.vue").default);

Vue.component("bin-card", require("../components/Store-Inventory/BinCard/Index.vue").default);

Vue.component("fabric-insp-create", require("../components/Store-Inventory/fabric_inspection/Create.vue").default);
Vue.component("final-inventory", require("../components/Store-Inventory/final_inventory/Index.vue").default);
Vue.component("accessories-inventory", require("../components/Store-Inventory/accessories_inventory/Index.vue").default);
Vue.component("fabric-inspection", require("../components/Store-Inventory/fabric_inspection/Index.vue").default);
Vue.component("fabric-inspection-new", require("../components/Store-Inventory/fabric_inspection/IndexNew.vue").default);
Vue.component("store-inventory-warehouse-inventory", require("../components/Store-Inventory/WarehouseInventory/Index.vue").default);
Vue.component('store-pi-list', require('./../components/Merch/pi_list.vue').default);
Vue.component("shrinkage-group", require("../components/Store-Inventory/fabric_inspection/shrinkage-group.vue").default);

// Shade Shrinkage
Vue.component("shade-shrinkage", require("../components/Store-Inventory/fabric_inspection/ShadeShrinkage.vue").default);
Vue.component("shade-shrinkage-create", require("../components/Store-Inventory/fabric_inspection/ShadeShrinkageCreate.vue").default);

//setup
Vue.component('store-inventory-defect-point', require('./../components/Store-Inventory/Setup/DefectPoint.vue').default);
Vue.component('store-inventory-bin-setup', require('./../components/Store-Inventory/Setup/Bin.vue').default);
Vue.component('store-inventory-shrinkage-group-setup', require('./../components/Store-Inventory/Setup/ShrinkageGroup.vue').default);
Vue.component('store-inventory-warehouse-setup', require('./../components/Store-Inventory/Setup/Warehouse.vue').default);
Vue.component('store-inventory-accessories-check-point', require('./../components/Store-Inventory/Setup/AccessoriesCheckPoint.vue').default);

//Vue.component('store-adv-report', require('./../components/Store-Inventory/reports/Index.vue').default);


Vue.component('store-inventory-report', require('../components/Store-Inventory/reports/Index.vue').default);

Vue.component("one-point-five-inspection", require("../components/Store-Inventory/AccessoriesInspection/OnePointFiveInspection.vue").default);
Vue.component("non-count-inspection", require("../components/Store-Inventory/AccessoriesInspection/NonCountInspection.vue").default);

Vue.component("store-inventory-requisition-create", require("../components/Store-Inventory/Requisition/Create.vue").default);
Vue.component("store-inventory-requisition-list", require("../components/Store-Inventory/Requisition/List.vue").default);
Vue.component("store-inventory-requisition-view", require("../components/Store-Inventory/Requisition/StoreRequisitonShow.vue").default);

Vue.component("store-inventory-requisition-approval", require("../components/Store-Inventory/Requisition/ApprovalList.vue").default);
Vue.component("store-inventory-requisition-approved", require("../components/Store-Inventory/Requisition/ApprovedList.vue").default);

// store inv requisition create
Vue.component('store-inv-requisition-create', require('./../components/Store-Inventory/Requisition/RawMaterialCreate.vue').default);

// Pending
Vue.component("store-inventory-requisition-pending", require("../components/Store-Inventory/Requisition/Pending.vue").default);

// store inv issue create
Vue.component('store-raw-material-issue-create', require('./../components/Store-Inventory/Issue/RawMaterialCreate.vue').default);
Vue.component('store-inv-issue-create', require('./../components/Store-Inventory/Issue/Create.vue').default);
Vue.component('store-inv-return-create', require('./../components/Store-Inventory/Return/Create.vue').default);

Vue.component('store-inv-issue-pending', require('./../components/Store-Inventory/Issue/PendingList.vue').default);
Vue.component('store-inv-issue-list', require('./../components/Store-Inventory/Issue/StoreIssueList.vue').default);
Vue.component('store-inv-issue-pending-create', require('./../components/Store-Inventory/Issue/IPendingCreate.vue').default);

Vue.component('store-inv-issue-disposal-list', require('./../components/Store-Inventory/Issue/StoreIssueDisposalList.vue').default);

Vue.component('requisition-relaxation-list', require('./../components/Store-Inventory/Requisition/RelaxationList.vue').default);
Vue.component('issue-relaxation-list', require('./../components/Store-Inventory/Issue/RelaxationList.vue').default);

Vue.component('store-inv-return-list', require('./../components/Store-Inventory/Return/StoreIssueList.vue').default);
Vue.component('end-bits-list', require('./../components/Store-Inventory/Return/EndBitList.vue').default);

Vue.component("store-inventory-stock-list", require("../components/Store-Inventory/StoreStockList.vue").default);
Vue.component("store-inventory-issue-view", require("../components/Store-Inventory/Issue/StoreIusseShow.vue").default);
Vue.component("store-inventory-return-view", require("../components/Store-Inventory/Return/StoreIusseShow.vue").default);
Vue.component("gate-in-print-slip", require("../components/Store-Inventory/GateIn/PrintSlip.vue").default);
Vue.component("challan-receive-print-slip", require("../components/Store-Inventory/ChallanReceived/PrintSlipButton.vue").default);
Vue.component("challan-receive-status", require("../components/Store-Inventory/ChallanReceived/ChallanReceiveStatus.vue").default);
Vue.component("all-roll-slip-print", require("../components/Store-Inventory/InitialInventory/AllSlipPrint.vue").default);
Vue.component("all-roll-slip-print-new", require("../components/Store-Inventory/InitialInventory/AllSlipPrintNew.vue").default);
Vue.component("roll-action", require("../components/Store-Inventory/InitialInventory/RollAction.vue").default);
Vue.component("gate-in-action", require("../components/Store-Inventory/InitialInventory/GateInAction.vue").default);
Vue.component("set-warehouse", require("../components/Store-Inventory/InitialInventory/SetWarehouse.vue").default);
Vue.component("final-inventory-action", require("../components/Store-Inventory/final_inventory/action.vue").default);

Vue.component('store-pi-forwarding-list', require('../components/Store-Inventory/Pi/Index.vue').default);

Vue.component("direct-gate-in", require("../components/Store-Inventory/DirectGateIn/Index.vue").default);

// issue
Vue.component('store-inventory-direct-issue-create', require('../components/Store-Inventory/DirectIssue/Create.vue').default);
Vue.component('store-inventory-direct-issue-edit', require('../components/Store-Inventory/DirectIssue/Edit.vue').default);

// material
Vue.component("direct-material-inventory", require("../components/Store-Inventory/DirectMaterialInventory/Index.vue").default);
Vue.component("direct-material-inventory-stock", require("../components/Store-Inventory/DirectMaterialStock/Index.vue").default);

// machinary
Vue.component("direct-machinary-inventory", require("../components/Store-Inventory/DirectMachinaryInventory/Index.vue").default);
Vue.component("direct-machinary-inventory-stock", require("../components/Store-Inventory/DirectMachinaryStock/Index.vue").default);

// stationary
Vue.component("direct-stationary-inventory", require("../components/Store-Inventory/DirectStationaryInventory/Index.vue").default);
Vue.component("direct-stationary-inventory-stock", require("../components/Store-Inventory/DirectStationaryStock/Index.vue").default);

Vue.component('sub-store-requisition', require('./../components/Store-Inventory/SubStoreRequisition/Index.vue').default);
Vue.component('sub-store-requisition-list', require('./../components/Store-Inventory/SubStoreRequisition/List.vue').default);

// Direct Store Report
Vue.component("direct-store-report", require("../components/Store-Inventory/DirectStoreReport/Index.vue").default);
Vue.component("erp-stock-report", require("../components/Store-Inventory/ERPStockReport/Index.vue").default);
Vue.component("inventory-transaction", require("../components/Store-Inventory/ERPStockReport/InventoryTransaction.vue").default);

// Receive n Issue Transaction Report
Vue.component("receive-n-issue-transaction-report", require("../components/Store-Inventory/ReceiveNIssueTransactionReport/Index.vue").default);

// bin inventory
Vue.component('store-inv-bin', require('./../components/Store-Inventory/final_inventory/BinAssign.vue').default);

Vue.component("store-gete-in-to-inventory", require("../components/Store-Inventory/GateInToInventory.vue").default);
Vue.component("store-dashboard", require("../components/Store-Inventory/Dashboard/Index.vue").default);
Vue.component("transfer-inventory", require("../components/Store-Inventory/Transfer-Inventory/Index.vue").default);

Vue.component("wash-color", require("../components/Store-Inventory/InitialInventory/WashColor/Assign.vue").default);
Vue.component("roll-update", require("../components/Store-Inventory/StoreUpdate/RollUpdate.vue").default);
Vue.component("roll-unbin", require("../components/Store-Inventory/StoreUpdate/RollUnbin.vue").default);
Vue.component("owrni-rolls", require("../components/Store-Inventory/reports/OwrniRolls.vue").default);
Vue.component("claimed-rolls", require("../components/Store-Inventory/reports/ClaimedRolls.vue").default);
Vue.component("deleted-rolls", require("../components/Store-Inventory/reports/DeletedRolls.vue").default);
Vue.component("store-booking-report", require("../components/Store-Inventory/reports/StockBookingReport.vue").default);


Vue.component("fabric-initial-inventory", require("../components/Store-Inventory/InitialInventory/Fabric/Index.vue").default);
Vue.component("store-wash-challan", require("../components/Store-Inventory/Wash-Challan/Index.vue").default);
Vue.component("internal-roll-transfer", require("../components/Store-Inventory/RollTransfer/Index.vue").default);

// Vue.component("thread-stock-exzcel-format",require("../components/Store-Inventory/ThreadStockExcelFormat/Index.vue").default);

//
Vue.component("order-allocation-dashboard", require("../components/Store-Inventory/OrderAllocation/Dashboard.vue").default);
Vue.component("gsl-challan", require("../components/Store-Inventory/GSLChallan/Index.vue").default);
Vue.component("gsl-challan-receive", require("../components/Store-Inventory/GSLChallanReceive/Index.vue").default);
Vue.component("thread-stock", require("../components/Store-Inventory/ThreadStock.vue").default);

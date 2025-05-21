
Vue.component('supplier', require('./../components/Store/Setup/Supplier.vue').default);
Vue.component('store-category', require('./../components/Store/Setup/Category.vue').default);
Vue.component('store-sub-category', require('./../components/Store/Setup/SubCategory').default);
Vue.component('store-item', require('./../components/Store/Setup/Item.vue').default);
Vue.component('store-rack', require('./../components/Store/Setup/Rack.vue').default);
Vue.component('store-machine', require('./../components/Store/Setup/Machine.vue').default);
Vue.component('store-issue', require('./../components/Store/StoreIssue.vue').default);

Vue.component('store-requisition-create', require('./../components/Store/Requisition/Create.vue').default);
Vue.component('store-receive-create', require('./../components/Store/Receive/Create.vue').default);
Vue.component('store-issue-create', require('./../components/Store/Issue/Create.vue').default);
Vue.component('store-issue-pending-create', require('./../components/Store/Issue/PendingCreate.vue').default);

Vue.component('store-requisition-approval', require('./../components/Store/Requisition/ApprovalList.vue').default);
Vue.component('store-requisition-list', require('./../components/Store/Requisition/List.vue').default);
Vue.component('store-issue-list', require('./../components/Store/StoreIssueList.vue').default);
Vue.component('store-issue-pending-list', require('./../components/Store/Issue/PendingList.vue').default);
Vue.component('store-recieve', require('./../components/Store/StoreRecieve.vue').default);
Vue.component('store-recieve-list', require('./../components/Store/StoreReceiveList.vue').default);
Vue.component('store-stock-list', require('./../components/Store/StoreStockList.vue').default);
Vue.component('store-report', require('./../components/Store/Reports/Index.vue').default);
Vue.component('store-recieve-show', require('./../components/Store/Receive/StoreReceiveShow.vue').default);
Vue.component('store-issue-show', require('./../components/Store/Issue/StoreIssueShow.vue').default);
Vue.component('store-requisition-show', require('./../components/Store/Requisition/StoreRequisitonShow.vue').default);
Vue.component('store-barcode', require('./../components/Store/Barcode/StoreBarcodeShow.vue').default);
Vue.component('mcontrading-product-barcode', require('./../components/mcontrading/product/barcode.vue').default);
Vue.component('mcontrading-packing', require('../components/mcontrading/import/Packing.vue').default);
Vue.component('mcontrading-labeling', require('../components/mcontrading/import/Labeling.vue').default);
// loan
Vue.component('store-loan-issue-create', require('./../components/Store/Issue/LoanCreate.vue').default);
Vue.component('store-loan-receive-create', require('./../components/Store/Receive/LoanCreate.vue').default);
Vue.component('store-loan-issue-show', require('./../components/Store/Issue/LoanShow.vue').default);
Vue.component('store-loan-stock-list', require('./../components/Store/StoreLoanStockList.vue').default);
Vue.component('MCheckbox', require('./../components/Store-Inventory/fabric_inspection/MCheckbox').default);


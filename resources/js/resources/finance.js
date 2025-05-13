window.Vue = require('vue');

Vue.component('finance-dashboard', require('./../components/Finance/Dashboard.vue').default);
Vue.component('finance-report', require('./../components/Finance/reports/Index.vue').default);
Vue.component('cheque-register', require('./../components/Finance/ChequeRegister/Index.vue').default);
Vue.component('finance-loan-quarterly-process', require('./../components/Finance/Loan/QuarterlyLoanProcessIndex.vue').default);
Vue.component('ltl-process-payment', require('./../components/Finance/Loan/LTL/LTLProcessPaymentIndex.vue').default);
Vue.component('finance-loan-sattlement', require('./../components/Finance/Loan/LoanSattlementIndex.vue').default);
Vue.component('loan-fdr', require('./../components/Finance/Loan/FDR/Index.vue').default);
Vue.component('loan-lease', require('./../components/Finance/Loan/Lease/Index.vue').default);
Vue.component('trial-balance', require('./../components/Finance/TrialBalance/Index.vue').default);
Vue.component('loan-ltl', require('./../components/Finance/Loan/LTL/Index.vue').default);
Vue.component('service-bill-adjustment', require('./../components/Finance/ServiceBillAdjustment/index.vue').default);
Vue.component('vat-tax-payment', require('./../components/Finance/VatTax/Index.vue').default);
Vue.component('product-coa-setup', require('./../components/Finance/ProductCOA/Index.vue').default);
Vue.component('monthly-budget-report', require('./../components/Finance/MonthlyBudgetReport/Index.vue').default);
Vue.component('cwip-to-asset-list', require('./../components/Finance/CWIPToAsset/Index.vue').default);
Vue.component('cwip-to-asset-report', require('./../components/Finance/CWIPToAsset/Report.vue').default);
Vue.component('asset-list', require('./../components/Finance/Asset/Index.vue').default);
Vue.component('asset-category', require('./../components/Finance/Asset/Category.vue').default);
Vue.component('asset-category-report', require('./../components/Finance/Asset/CategoryReport.vue').default);
Vue.component('cwip-grn-list', require('./../components/Finance/GRN/Index.vue').default);
Vue.component('cash-requisition', require('./../components/Finance/CashRequisition/Index.vue').default);
Vue.component('group-ledger', require('./../components/Finance/Ledger/Index.vue').default);
Vue.component('trial-balance-details', require('./../components/Finance/TrialBalance/Details.vue').default);
// support
Vue.component('po-ijo-support', require('./../components/Finance/Support/PoIjo.vue').default);
Vue.component('bill-monitoring-support', require('./../components/Finance/Support/BillMonitoring.vue').default);

Vue.component('profit-loss-report', require('./../components/Finance/MonthlyBudgetReport/Report.vue').default);
Vue.component('monthly-financial-analysis', require('./../components/Finance/MonthlyFinancialAnalysis/Index.vue').default);
Vue.component('monthly-dollar-rate', require('./../components/Finance/Setup/MonthlyDollarRate.vue').default);
Vue.component('entry-edit', require('./../components/Finance/Entry/Edit.vue').default);
Vue.component('entry-list', require('./../components/Finance/Entry/EntryList.vue').default);
Vue.component('daily-transaction-summary', require('./../components/Finance/reports/DailyTransactionSummary.vue').default);
Vue.component('supplier-cash-ledger-report', require('./../components/Finance/reports/SupplierCashLedger.vue').default);
Vue.component('finance-monthly-common-salary', require('./../components/Finance/CommonSalary/Index.vue').default);
Vue.component('monthly-update-pf-report-ledger', require('./../components/Finance/MonthlyBudgetReport/ProfitLossLedgerUpdate.vue').default);

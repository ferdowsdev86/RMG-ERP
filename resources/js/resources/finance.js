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

Vue.component('cash-budget', require('./../components/Finance/CashBudgetReport/Index.vue').default);
Vue.component('cash-budget-transfer', require('./../components/Finance/CashBudgetReport/Transfer.vue').default);
Vue.component('cash-budget-input', require('./../components/Finance/CashBudgetReport/Input.vue').default);
Vue.component('cash-budget-report', require('./../components/Finance/CashBudgetReport/Report.vue').default);

Vue.component('monthly-budget-report', require('./../components/Finance/MonthlyBudgetReport/Index.vue').default);
Vue.component('cwip-to-asset-list', require('./../components/Finance/CWIPToAsset/Index.vue').default);
Vue.component('cwip-to-asset-report', require('./../components/Finance/CWIPToAsset/Report.vue').default);
Vue.component('asset-list', require('./../components/Finance/Asset/Index.vue').default);
Vue.component('asset-report', require('./../components/Finance/Asset/Report.vue').default);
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
Vue.component('cost-of-material-report', require('./../components/Finance/CostOfMaterial/Index.vue').default);
Vue.component('get-data-backup', require('./../components/Finance/GetDataBackup.vue').default);
Vue.component('income-statement', require('./../components/Finance/IncomeStatement/Index.vue').default);
Vue.component('bank-fund-flow-summary', require('./../components/Finance/BankingInformation/FundFlowSummary.vue').default); 
Vue.component('po-audit', require('./../components/Finance/PO/Audit.vue').default); 
Vue.component('audited-po', require('./../components/Finance/PO/AuditedPo.vue').default); 
Vue.component('service-bill-audit', require('../components/Finance/ServiceBill/Audit.vue').default);
Vue.component('service-bill-audited', require('../components/Finance/ServiceBill/Audited.vue').default);
Vue.component('operational-kpi', require('./../components/Finance/OperationalReport/OperationalKPI.vue').default);
Vue.component('production-performance', require('./../components/Finance/OperationalReport/ProductionPerformance.vue').default);
Vue.component('asset-monitoring-report', require('./../components/Finance/Asset/AssetMonitoringReport.vue').default);
Vue.component('operating-and-net-profit-report', require('./../components/Finance/MonthlyBudgetReport/OperatingAndNetProfitReport/Index.vue').default);
Vue.component('monthly-performance-report', require('./../components/Finance/MonthlyPerformanceReport/Index.vue').default);
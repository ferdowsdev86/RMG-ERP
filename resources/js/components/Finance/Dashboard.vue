<template>
    <div>
        <!-- <div class="d-flex flex-wrap justify-content-start"> -->
            <!-- <POShipmentDateFailed /> -->
            <!-- <PaymentOverDue /> -->
        <!-- </div> -->
        <div class="form-group row"><div class="col-lg-12 text-center"><h2 class="font-weight-bold">Finance Dashboard</h2></div></div>
        <div v-if="summaryLoader" class="modal-content-loader">
            <div class="animationLoading">
                <div id="container-loader">
                    <div id="one"></div>
                    <div id="two"></div>
                    <div id="three"></div>
                </div>
                <div id="four"></div>
                <div id="five"></div>
                <div id="six"></div>
            </div>
        </div>
        <div v-else class="form-group row">
            <div class="col-lg-4">
                <div class="form-group row text-center">
                    <div class="col-lg-6">
                        <div class="card border-1 radius-5">
                            <div class="card-header">
                                <h4 class="font-weight-bold">Accounts Receivable</h4>
                            </div>
                            <div class="card-body py-3">
                                <template v-if="acc_receivable_loader">
                                    <i class="fa fa-spin fa-spinner"></i> Loading...
                                </template>
                                <template v-else>
                                    <i class="fa fa-hand-o-left fa-3x cfa"></i><br>
                                    <h3 class="mt-12p">{{ formattedNumber(acc_receivable) }}</h3>
                                </template>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card border-1 radius-5">
                            <div class="card-header">
                                <h4 class="font-weight-bold">Accounts Payable</h4>
                            </div>
                            <div class="card-body py-3">
                                <template v-if="acc_payable_loader">
                                    <i class="fa fa-spin fa-spinner"></i> Loading...
                                </template>
                                <template v-else>
                                    <i class="fa fa-hand-o-right fa-3x cfa"></i><br>
                                    <h3 class="mt-12p">{{ formattedNumber(acc_payable) }}</h3>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="form-group row text-center">
                    <div class="col-lg-6">
                        <div class="card border-1 radius-5">
                            <div class="card-header">
                                <h4 class="font-weight-bold">Cash Balance</h4>
                            </div>
                            <div class="card-body py-3">
                                <template v-if="cash_balance_loader">
                                    <i class="fa fa-spin fa-spinner"></i> Loading...
                                </template>
                                <template v-else>
                                    <i class="fa fa-money fa-3x cfa"></i><br>
                                    <h3 class="mt-12p">{{ formattedNumber(cash_balance) }}</h3>
                                </template>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card border-1 radius-5">
                            <div class="card-header">
                                <h4 class="font-weight-bold">Bank Balance</h4>
                            </div>
                            <div class="card-body py-3">
                                <template v-if="bank_balance_loader">
                                    <i class="fa fa-spin fa-spinner"></i> Loading...
                                </template>
                                <template v-else>
                                    <i class="fa fa-university fa-3x cfa"></i><br>
                                    <h3 class="mt-12p">{{ formattedNumber(bank_balance) }}</h3>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-1 radius-5">
                    <div class="card-header">
                        <h4 class="font-weight-bold"><i class="fa fa-suitcase"></i> Cash Budget</h4>
                    </div>
                    <div class="card-body p-2">
                        <template v-if="cash_budget_loader">
                            <h3 class="text-center"><i class="fa fa-spin fa-spinner"></i> Loading...</h3>
                        </template>
                        <table v-else class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th class="py-1">Month</th>
                                    <th class="py-1">Budget</th>
                                    <th class="py-1">Expense</th>
                                    <th class="py-1">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(dt, i) in cash_budget" :key="i">
                                    <td>{{ dt.month }}</td>
                                    <td class="text-right">{{ dt.budget }}</td>
                                    <td class="text-right">{{ dt.amount }}</td>
                                    <td class="text-right">{{ dt.balance }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="form-group row">
            <div class="col-lg-4">
                <div class="card flex-grow-1 border-0">
                    <div class="card-header bg-primary">
                        <h5 class="font-weight-bold text-white">Bank Summary</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="form-group row mb-0">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0 border-0">
                                    <thead>
                                        <tr class="bg-aliceblue text-center">
                                            <th class="py-1">Unit</th>
                                            <th class="py-1">Bank Name</th>
                                            <th class="py-1">Bank Number</th>
                                            <th class="py-1">Deposit</th>
                                            <th class="py-1">Loan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(bank, b) in banks" :key="b">
                                            <td class="text-center">{{ bank.unit }}</td>
                                            <td><label class="text-primary cursor-pointer mb-0" @click="bank_transactions(bank)">{{ bank.name }}</label></td>
                                            <td><label class="text-primary cursor-pointer mb-0" @click="bank_transactions(bank)">{{ bank.number }}</label></td>
                                            <td class="text-right">{{ bank.dr - bank.cr > 0 ? formattedNumber(bank.dr - bank.cr) : 0 }}</td>
                                            <td class="text-right">{{ bank.dr - bank.cr < 0 ? formattedNumber(-(bank.dr - bank.cr)) : 0 }}</td>
                                        </tr>
                                    </tbody>
                                    <thead>
                                        <tr class="bg-aliceblue text-center">
                                            <th class="py-1"></th>
                                            <th class="py-1"></th>
                                            <th class="py-1">Total</th>
                                            <th class="py-1 text-right double-underline">{{ total_bank_dr }}</th>
                                            <th class="py-1 text-right double-underline">{{ total_bank_cr }}</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card flex-grow-1 border-0">
                    <div class="card-header bg-primary">
                        <h5 class="font-weight-bold text-white">FDR Summary</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="form-group row mb-0">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0 border-0">
                                    <thead>
                                        <tr class="bg-aliceblue text-center">
                                            <th class="py-1">Unit</th>
                                            <th class="py-1">Bank Name</th>
                                            <th class="py-1">Deposit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(fdrs, f) in fdr" :key="f">
                                            <td>{{ fdrs.unit }}</td>
                                            <td>{{ fdrs.bank_name }}</td>
                                            <td class="text-right">{{ formattedNumber(fdrs.amount) }}</td>
                                        </tr>
                                    </tbody>
                                    <thead>
                                        <tr class="bg-aliceblue text-center">
                                            <th class="py-1"></th>
                                            <th class="py-1">Total</th>
                                            <th class="py-1 text-right double-underline">{{ formattedNumber(total_fdr_deposit) }}</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card flex-grow-1 mt-4 border-0">
                    <div class="card-header bg-primary">
                        <h5 class="font-weight-bold text-white">IOU Summary</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="form-group row mb-0">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0 border-0">
                                    <thead>
                                        <tr class="bg-aliceblue text-center">
                                            <th class="py-1">Employee Advance</th>
                                            <th class="py-1 double-underline">
                                                <i class="fa fa-spin fa-spinner" v-if="iou_advance_summary_loader"></i>
                                                <a v-else @click="get_iou_advance" v-html="employee_advance"></a>
                                            </th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card flex-grow-1 mt-4 border">
                    <div class="card-header bg-primary">
                        <h5 class="font-weight-bold text-white">Monthly Budget Report</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group row mb-0 mt-2 text-center">
                            <div class="col-lg-12">
                                <a target="_blank" class="btn btn-md btn-outline-success w-50 mx-auto" :href="`/accounting/monthly-budget`"><i class="fa fa-suitcase fa-3x" aria-hidden="true"></i> <br>Click To See Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card flex-grow-1 border-0">
                    <div class="card-header bg-primary">
                        <h5 class="font-weight-bold text-white">Loan Summary</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="form-group row mb-0">
                            <div class="col-lg-12">
                                <table class="table table-bordered mb-0 border-0">
                                    <thead>
                                        <tr class="bg-aliceblue text-center">
                                            <th class="py-1">Bank Name</th>
                                            <th class="py-1">OutStanding</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="bg-aliceblue">
                                            <th class="py-1 font-weight-bold" colspan="2">STL</th>
                                        </tr>
                                        <tr v-for="(stl, s) in stls" :key="s">
                                            <td>{{ stl.bank_name }}</td>
                                            <td class="text-right">{{ formattedNumber(stl.principal) }}</td>
                                        </tr>
                                        <tr class="bg-aliceblue">
                                            <th class="py-1 font-weight-bold" colspan="2">LTL</th>
                                        </tr>
                                        <tr v-for="(ltl, s) in ltls" :key="s">
                                            <td>{{ ltl.bank_name }}</td>
                                            <td class="text-right">{{ formattedNumber(ltl.draw - ltl.paid) }}</td>
                                        </tr>
                                    </tbody>
                                    <thead>
                                        <tr class="bg-aliceblue text-center">
                                            <th class="py-1">Total</th>
                                            <th class="py-1 text-right double-underline">
                                                {{ formattedNumber(total_stl + total_ltl) }}
                                            </th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        <div class="modal fade show" id="supplier-aging-report-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-if="JournalModalView" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold" id="exampleModalLabel" v-html="journalModalTitleLabel"></h4>
                        <button type="button" @click="JournalModalView = false; modalView = true;" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-times-circle"></i>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div v-if="jouralModalLoader" class="modal-content-loader">
                            <div class="animationLoading">
                                <div id="container-loader">
                                    <div id="one"></div>
                                    <div id="two"></div>
                                    <div id="three"></div>
                                </div>
                                <div id="four"></div>
                                <div id="five"></div>
                                <div id="six"></div>
                            </div>
                        </div>
                        <template>
                            <div v-html="shortDetailsContent.data"></div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade show" id="supplier-aging-report-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-if="modalView" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold" id="exampleModalLabel" v-html="modalTitleLabel"></h4>
                        <button type="button" @click="modalView = false" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-times-circle"></i>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div v-if="loader" class="modal-content-loader">
                            <div class="animationLoading">
                                <div id="container-loader">
                                    <div id="one"></div>
                                    <div id="two"></div>
                                    <div id="three"></div>
                                </div>
                                <div id="four"></div>
                                <div id="five"></div>
                                <div id="six"></div>
                            </div>
                        </div>
                        <template v-if="bankData.length > 0">
                            <div class="form-group row mb-0">
                                <div class="col-lg-12">
                                    <div class="height-700">
                                        <table class="table table-bordered mb-0 table-striped table-hover" id="fixedHeaderTable">
                                            <thead>
                                                <tr class="text-center">
                                                    <th class="bg-aliceblue py-1" width="100">Date</th>
                                                    <th class="bg-aliceblue py-1" width="150">Cost Center</th>
                                                    <th class="bg-aliceblue py-1">Details</th>
                                                    <th class="bg-aliceblue py-1" width="150">Journal</th>
                                                    <th class="bg-aliceblue py-1" width="100">Debit</th>
                                                    <th class="bg-aliceblue py-1" width="100">Credit</th>
                                                </tr>    
                                            </thead>
                                            <tbody>
                                                <tr v-for="(b_data, i) in bankData" :key="i">
                                                    <td class="text-center">{{ b_data.date }}</td>
                                                    <td>{{ b_data.cost_center }}</td>
                                                    <td>{{ b_data.source_point }}<br>{{ b_data.narration }}</td>
                                                    <td class="text-center">
                                                        <a @click="getShortDetails(b_data.entry_type, b_data.code, b_data.entry_id)">
                                                            {{ b_data.code }}
                                                        </a>
                                                    </td>
                                                    <td class="text-right">{{ b_data.debit }}</td>
                                                    <td class="text-right">{{ b_data.credit }}</td>
                                                </tr>    
                                            </tbody>
                                            <tfoot>
                                                <tr class="bg-aliceblue">
                                                    <th class="py-1"></th>
                                                    <th class="py-1"></th>
                                                    <th class="py-1"></th>
                                                    <th class="py-1 font-weight-bold text-center">Total</th>
                                                    <th class="py-1 text-right font-weight-bold">{{ totalBankDr }}</th>
                                                    <th class="py-1 text-right font-weight-bold">{{ totalBankCr }}</th>
                                                </tr>    
                                            </tfoot>                                            
                                        </table>    
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade show" id="iou_advance_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-if="iouAdavnceModalView" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold" id="exampleModalLabel">IOU Advance List</h4>
                        <button type="button" @click="iouAdavnceModalView = false" class="close" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-times-circle"></i>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div v-if="iouAdavnceModalLoader" class="modal-content-loader">
                            <div class="animationLoading">
                                <div id="container-loader">
                                    <div id="one"></div>
                                    <div id="two"></div>
                                    <div id="three"></div>
                                </div>
                                <div id="four"></div>
                                <div id="five"></div>
                                <div id="six"></div>
                            </div>
                        </div>
                        <template v-if="iou_advances.length > 0">
                            <div class="form-group row mb-0">
                                <div class="col-lg-12">
                                    <div class="height-700">
                                        <table class="table table-bordered mb-0 table-striped table-hover" id="fixedHeaderTable">
                                            <thead>
                                                <tr class="bg-aliceblue">
                                                    <th class="sticky-head text-center" rowspan="2">SL</th>
                                                    <th class="sticky-head text-center" rowspan="2">Employee</th>
                                                    <th class="sticky-head text-center" rowspan="2">Department</th>
                                                    <th class="sticky-head text-center" rowspan="2">Designation</th>
                                                    <th class="sticky-head text-center" rowspan="2">IOU Limit</th>
                                                    <th class="sticky-head text-center" rowspan="2">IOU Amount</th>
                                                    <th class="sticky-head text-center" rowspan="2">Waiting For <br>Gate In</th>
                                                    <th class="sticky-head text-center" rowspan="2">Waiting For <br>Bill Submit</th>
                                                    <th class="sticky-head text-center" colspan="3">Bill Submitted Stage</th>
                                                    <th class="sticky-head text-center" rowspan="2">Cash In Hand</th>
                                                </tr>
                                                <tr>
                                                    <th class="sticky-head2 text-center bg-lightblue">Initial</th>
                                                    <th class="sticky-head2 text-center bg-lightblue">Audit</th>
                                                    <th class="sticky-head2 text-center bg-lightblue">Finance</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <template v-if="iou_advances.length > 0">
                                                    <tr v-for="(employee,i) in iou_advances" :key="i">
                                                        <td class="text-center">{{i+1}}</td>
                                                        <td>{{employee.name}}<br>({{ employee.associate_id }})</td>
                                                        <td>{{employee.hr_department_name}}</td>
                                                        <td>{{employee.hr_designation_name}}</td>
                                                        <td class="text-right">{{ numberFormat(employee.iou_limit) }}</td>
                                                        <td class="text-right">{{ numberFormat(employee.iou_amount) }}</td>
                                                        <td class="text-right">
                                                            {{ numberFormat(employee.ijo_list_sent_to_gate_in) }}
                                                        </td>
                                                        <td class="text-right">
                                                            {{ numberFormat(employee.ijo_list_has_gate_in) }}
                                                        </td>
                                                        <td class="text-right">
                                                            {{ numberFormat(employee.initial_stage_amount) }}
                                                        </td>
                                                        <td class="text-right">
                                                            {{ numberFormat(employee.audit_stage_amount) }}
                                                        </td>
                                                        <td class="text-right">
                                                            {{ numberFormat(employee.finance_stage_amount) }}
                                                        </td>
                                                        <td class="text-right">{{ numberFormat(employee.cash_in_hand) }}</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                            <tfoot>
                                                <tr class="bg-aliceblue">
                                                    <td class="text-center"></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-right font-weight-bold">Total</td>
                                                    <td class="text-right"></td>
                                                    <td class="text-right"></td>
                                                    <td class="text-right"></td>
                                                    <td class="text-right"></td>
                                                    <td class="text-right"></td>
                                                    <td class="text-right"></td>
                                                    <td class="text-right"></td>
                                                    <td class="text-right font-weight-bold" v-html="employee_advance"></td>
                                                </tr>
                                            </tfoot>
                                        </table>    
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import ReceivablePayable from "../Common/ReceivablePayable.vue";
import SixMonthReceivedPaid from "../Common/SixMonthReceivedPaid.vue";
import CurrentMonthReceivedPaid from "../Common/CurrentMonthReceivedPaid.vue";
import POShipmentDateFailed from "../Common/POShipmentDateFailed.vue";
import PaymentOverDue from "../Common/PaymentOverDue.vue";
export default {
    name: "FinanceDashboard",
    components: {
        ReceivablePayable,
        SixMonthReceivedPaid,
        POShipmentDateFailed,
        PaymentOverDue,
        CurrentMonthReceivedPaid
    },
    props: ['attrs'],
    data() {
        return {
            from_date:null,
            to_date:null,
            summaryLoader: false,
            modalView: false,
            JournalModalView: false,
            iouAdavnceModalView: false,
            iou_advance_summary_loader: true,
            loader: false,
            jouralModalLoader: false,
            iouAdavnceModalLoader: false,
            bankData: [],
            totalBankDr: 0,
            totalBankCr: 0,
            modalTitleLabel: '',
            journalModalTitleLabel: '',
            shortDetailsContent: '',
            employee_advance: 0,
            iou_advances: [],

            cash_balance_loader: false,
            cash_balance: 0,
            bank_balance_loader: false,
            bank_balance: 0,
            acc_receivable_loader: false,
            acc_receivable: 0,
            acc_payable_loader: false,
            acc_payable: 0,
            cash_budget_loader: false,
            cash_budget: []
        };
    },
    // props: ['banks', 'total_bank_dr', 'total_bank_cr', 'fdr', 'total_fdr_deposit', 'stls', 'total_stl', 'ltls', 'total_ltl'],
    computed: {
        
    },
    created() {

    },
    mounted() {
        // this.get_employee_advance();
        this.get_cash_budget_summary();
        this.acc_receivable_summary();
        this.acc_payable_summary();
        let ts = this;
        setTimeout(function(){
            ts.cash_balance_summary();
        }, 2000);

        setTimeout(function(){
            ts.bank_balance_summary();
        }, 3000);
    },
    methods: {
        get_cash_budget_summary(){
            this.cash_budget_loader = true;
            axios.get('/accounting/get-cash-budget-summary')
            .then((rsp) => {
                console.log(rsp);
                this.cash_budget_loader = false;
                this.cash_budget = rsp.data.cash_budget;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        acc_receivable_summary(){
            this.acc_receivable_loader = true;
            axios.get('/accounting/get-receivable-summary')
            .then((rsp) => {
                console.log(rsp);
                this.acc_receivable_loader = false;
                this.acc_receivable = rsp.data.acc_receivable;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        acc_payable_summary(){
            this.acc_payable_loader = true;
            axios.get('/accounting/get-payable-summary')
            .then((rsp) => {
                console.log(rsp);
                this.acc_payable_loader = false;
                this.acc_payable = rsp.data.acc_payable;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        cash_balance_summary(){
            this.cash_balance_loader = true;
            axios.get('/accounting/get-cash-balance-summary')
            .then((rsp) => {
                console.log(rsp);
                this.cash_balance_loader = false;
                this.cash_balance = rsp.data.cash_balance;
            })
            .catch((err) => {
                console.log(err);
            });
        },
        bank_balance_summary(){
            this.bank_balance_loader = true;
            axios.get('/accounting/get-bank-balance-summary')
            .then((rsp) => {
                console.log(rsp);
                this.bank_balance_loader = false;
                this.bank_balance = rsp.data.bank_balance;
            })
            .catch((err) => {
                console.log(err);
            });
        },

        formattedNumber(nStr) {
            nStr = parseFloat(nStr).toFixed(0);
            nStr += '';
            var x = nStr.split('.');
            var x1 = x[0];
            var x2 = x.length > 1 ? '.' + x[1] : '';
            var rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(rgx, '$1' + ',' + '$2');
            }
            return x1 + x2;
        },

        // get_employee_advance(){
        //     this.iou_advance_summary_loader = true;
        //     axios.get('/pms/iou-monitoring-data', {
        //         params: {
        //             get_summary: 1
        //         }
        //     })
        //     .then((rsp) => {
        //         this.iou_advance_summary_loader = false;
        //         this.employee_advance = parseFloat(rsp.data).toFixed(0);
        //         console.log(rsp);
        //     })
        //     .catch((error) => {
        //         console.log(error);
        //     });
        // },

        // get_iou_advance(){
        //     this.iouAdavnceModalView = true;
        //     this.iouAdavnceModalLoader = true;
        //     this.iou_advances = [];
        //     axios.get('/pms/iou-monitoring-data')
        //     .then((rsp) => {
        //         console.log(rsp.data);
        //         this.iouAdavnceModalLoader = false;
        //         this.iou_advances = rsp.data;                
        //     })
        //     .catch((error) => {
        //         console.log(error);
        //     });
        // },

        // bank_transactions(bank){
        //     console.log(bank);
        //     this.loader = true;
        //     this.modalView = true;
        //     const coa_id = bank.coa_id;
        //     this.bankData = [];
        //     this.modalTitleLabel = 'Loading...';
        //     axios.get('/accounting/get-bank-transactions', {
        //         params: {
        //             coa_id: coa_id
        //         }
        //     })
        //     .then((rsp) => {
        //         console.log(rsp.data);
        //         this.bankData = rsp.data.data;
        //         this.loader = false;
        //         this.totalBankDr = rsp.data.total_dr;
        //         this.totalBankCr = rsp.data.total_cr;
        //         this.modalTitleLabel = '<i class="fa fa-book"></i> Bank: '+ bank.name +' ('+ bank.number +'), Unit: '+ bank.unit_fullname;
        //     })
        //     .catch((error) => {
        //         console.log(error);
        //     });
        // },

        async getShortDetails(type, code, id) {
            this.JournalModalView = true;
            this.jouralModalLoader = true;
            this.modalView = false;
            this.journal_code = code;
            this.entry_type = type;
            this.shortDetailsContent = '';
            this.journalModalTitleLabel = 'Loading...';
            let short_details_url = "/accounting/entries/"+id+"?short-details";
            await axios
                .get(short_details_url)
                .then((rsp) => {
                    console.log(rsp);
                    this.jouralModalLoader = false;
                    this.shortDetailsContent = rsp;
                    this.journalModalTitleLabel = this.entry_type +'#'+ this.journal_code;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN',{
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(parseFloat(value));
        },
    }
};
</script>
<style scoped>
.radius-5{
    border-radius: 5px;
}
.card-header{
    background: rgb(238 241 241);
}
.mt-12p{
    margin-top: 12px;
}
.card-body .cfa{
    border: 1px solid #089bab;
    border-radius: 100%;
    padding: 10px;
    color: #089bab;
}
.card-body h3{
    color: #089bab
}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: aliceblue;
}
.sticky-head2{
    position: sticky;
    top: 41px;
    z-index: 9999;
    background: lightblue;
}
.employee-table td:last-child{white-space: nowrap !important;}
/* th.sticky-head2{
    inset-block-end: 0 !important;
    inset-block-start: initial !important;
} */
th, td{
    vertical-align: middle !important;
}
@media (min-width: 1200px) {
    #iou_advance_modal .modal-xl {
        max-width: 95% !important;
    }
}
</style>
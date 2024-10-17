<template>
    <div>
        <!-- <div class="d-flex flex-wrap justify-content-start"> -->
            <!-- <POShipmentDateFailed /> -->
            <!-- <PaymentOverDue /> -->
        <!-- </div> -->
        <div class="form-group row">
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
                                            <th class="py-1 double-underline">{{ iou }}</th>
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

                <!-- <div class="card border flex-grow-1 m-2" style="max-width: 330px;">
                    <div class="card-header bg-primary">
                        <h5 class="font-weight-bold text-white">Monthly Budget Report</h5>
                    </div>
                    <div class="card-body" style="align-items: center;display: flex;justify-content: center;">
                        
                    </div>
                </div> -->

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
        </div>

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
    data() {
        return {
            from_date:null,
            to_date:null,
            modalView: false,
            JournalModalView: false,
            loader: false,
            jouralModalLoader: false,
            bankData: [],
            totalBankDr: 0,
            totalBankCr: 0,
            modalTitleLabel: '',
            journalModalTitleLabel: '',
            shortDetailsContent: ''
        };
    },
    props: ['banks', 'total_bank_dr', 'total_bank_cr', 'fdr', 'total_fdr_deposit', 'iou', 'stls', 'total_stl', 'ltls', 'total_ltl'],
    computed: {},
    methods: {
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

        bank_transactions(bank){
            console.log(bank);
            this.loader = true;
            this.modalView = true;
            const coa_id = bank.coa_id;
            this.bankData = [];
            this.modalTitleLabel = 'Loading...';
            axios.get('/accounting/get-bank-transactions', {
                params: {
                    coa_id: coa_id
                }
            })
            .then((rsp) => {
                console.log(rsp.data);
                this.bankData = rsp.data.data;
                this.loader = false;
                this.totalBankDr = rsp.data.total_dr;
                this.totalBankCr = rsp.data.total_cr;
                this.modalTitleLabel = '<i class="fa fa-book"></i> Bank: '+ bank.name +' ('+ bank.number +'), Unit: '+ bank.unit_fullname;
            })
            .catch((error) => {
                console.log(error);
            });
        },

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
    },
    mounted() {
        
    }
};
</script>

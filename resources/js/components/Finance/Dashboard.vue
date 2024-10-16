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
                                            <th class="py-1">Deposit</th>
                                            <th class="py-1">Loan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(bank, b) in banks" :key="b">
                                            <td>{{ bank.unit }}</td>
                                            <td><label @click="bank_transactions(bank)">{{ bank.name }}</label></td>
                                            <td class="text-right">{{ bank.dr - bank.cr > 0 ? formattedNumber(bank.dr - bank.cr) : 0 }}</td>
                                            <td class="text-right">{{ bank.dr - bank.cr < 0 ? formattedNumber(-(bank.dr - bank.cr)) : 0 }}</td>
                                        </tr>
                                    </tbody>
                                    <thead>
                                        <tr class="bg-aliceblue text-center">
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

        bank_transactions(bank_id){
            console.log(bank_id);
        }
    },
    mounted() {
        
    }
};
</script>

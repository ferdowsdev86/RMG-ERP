<template>
    <div>
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title mb-0"><i class="fa fa-book"></i> Supplier Aging Ledger Report</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-2">
                        <label class="font-weight-bold">Date as on</label>
                        <input type="date" class="form-control" v-model="filter.date" placeholder="Date as on">
                    </div>
                    <div class="col-lg-4">
                        <label class="font-weight-bold">Supplier</label>
                        <v-select v-model="filter.supplier_id" id="supplier_id" 
                            label="name" :reduce="sups=>sups.id" :options="options.getSuppliers" :key="i">
                        </v-select>
                    </div>
                </div>
                <div class="form-group row align-items-center">
                    <div class="col-lg-9">
                        <h1 class="font-weight-bold">Supplier Aging Ledger Report</h1>
                        <h4 class="font-weight-bold">Aging Summary</h4>
                        <table class="table table-bordered mb-0">
                            <tr class="bg-aliceblue font-weight-bold text-center">
                                <td>Days</td>
                                <td>01-30</td>
                                <td>31-60</td>
                                <td>61-90</td>
                                <td> > 90</td>
                                <td>Total</td>
                            </tr>
                            <tr class="text-center">
                                <td class="font-weight-bold">Amount</td>
                                <td>{{ options.getTotal.due_30 }}</td>
                                <td>{{ options.getTotal.due_60 }}</td>
                                <td>{{ options.getTotal.due_90 }}</td>
                                <td>{{ options.getTotal.due_120 }}</td>
                                <td class="font-weight-bold double-underline">{{ options.getTotal.total_due }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-lg-3">
                        <h4 class="font-weight-bold">Unit Summary</h4>
                        <table class="table table-bordered mb-0">
                            <tr class="font-weight-bold">
                                <td class="bg-lightblue text-center">Unit</td>
                                <td class="text-right">Amount</td>
                            </tr>
                            <tr v-for="(row, r) in options.getUnitSummary" :key="r">
                                <td class="bg-aliceblue font-weight-bold text-center">{{ row.unit }}</td>
                                <td class="text-right">{{ formattedNumber(row.amount) }}</td>
                            </tr>
                            <tr class="font-weight-bold">
                                <td class="bg-lightblue text-center">Total</td>
                                <td class="text-right double-underline">{{ options.getTotal.total_due }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr class="text-center bg-aliceblue">
                            <th class="py-1">Sl</th>
                            <th class="py-1">Supplier Name</th>
                            <th class="py-1">Total</th>
                            <th class="py-1">01-30</th>
                            <th class="py-1">31-60</th>
                            <th class="py-1">61-90</th>
                            <th class="py-1"> > 90 </th>
                            <th class="py-1"></th>
                        </tr>
                        <!-- <tr class="text-right bg-aliceblue">
                            <th class="py-1"></th>
                            <th class="py-1">Total</th>
                            <th class="py-1">{{ options.getTotal.total_due }}</th>
                            <th class="py-1">{{ options.getTotal.due_30 }}</th>
                            <th class="py-1">{{ options.getTotal.due_60 }}</th>
                            <th class="py-1">{{ options.getTotal.due_90 }}</th>
                            <th class="py-1">{{ options.getTotal.due_120 }}</th>
                            <th class="py-1"></th>
                        </tr> -->
                    </thead>
                    <tbody>
                        <tr v-for="(supplier, k) in options.getData" :key="k">
                            <td class="text-center">{{ ++k }}</td>
                            <td>{{ supplier.name }}</td>
                            <td class="text-right" width="175">{{ supplier.total }}</td>
                            <td class="text-right" width="125">{{ supplier.due_30 }}</td>
                            <td class="text-right" width="125">{{ supplier.due_60 }}</td>
                            <td class="text-right" width="125">{{ supplier.due_90 }}</td>
                            <td class="text-right" width="125">{{ supplier.due_120 }}</td>
                            <td class="text-center">
                                <label @click="bill_details(supplier)" class="btn btn-primary btn-sm mb-0">
                                    <i class="fa fa-eye"></i>
                                </label>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="text-right bg-aliceblue">
                            <th class="py-1"></th>
                            <th class="py-1">Total</th>
                            <th class="py-1">{{ options.getTotal.total_due }}</th>
                            <th class="py-1">{{ options.getTotal.due_30 }}</th>
                            <th class="py-1">{{ options.getTotal.due_60 }}</th>
                            <th class="py-1">{{ options.getTotal.due_90 }}</th>
                            <th class="py-1">{{ options.getTotal.due_120 }}</th>
                            <th class="py-1"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="modal fade show" id="supplier-aging-report-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" v-if="modalView" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold" id="exampleModalLabel">
                            <i class="fa fa-book"></i> Supplier Ledger Aging Report
                        </h4>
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
                        <template v-if="billingData">
                            <div class="form-group row">
                                <div class="col-lg-8">
                                    <h3 class="font-weight-bold bg-aliceblue px-2 mb-2 text-center">Statement of Accounts</h3>
                                    <h4 class="font-weight-bold">{{ supplierInfo.name }}</h4>
                                    <p v-html="supplierInfo.address" class="mb-0"></p>
                                </div>
                                <div class="col-lg-4">
                                    <label class="font-weight-bold w-100 bg-aliceblue px-2 py-1 mb-0">Account Summary</label>
                                    <table class="table table-bordered mb-0">
                                        <tr>
                                            <td>Invoice Amount</td>
                                            <td class="text-right">
                                                {{ formattedNumber(billingInfo.data.invoice_info.invoice_amount) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Paid Amount</td>
                                            <td class="text-right">
                                                {{ formattedNumber(billingInfo.data.invoice_info.paid_amount) }}
                                            </td>
                                        </tr>
                                        <tr class="font-weight-bold">
                                            <td>Balance</td>
                                            <td class="text-right double-underline">
                                                {{ formattedNumber(billingInfo.data.invoice_info.due_amount) }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <table class="table table-bordered mb-0 table-striped table-hover">
                                <tr class="bg-aliceblue text-center">
                                    <th class="py-1" width="250">Date</th>
                                    <th class="py-1">PO Ref</th>
                                    <th class="py-1" width="250">Amount</th>
                                </tr>
                                <tr v-for="(b_data, i) in billingInfo.data.data" :key="i">
                                    <td>{{ b_data.bill_date }}</td>
                                    <td>{{ b_data.reference_no }}</td>
                                    <td class="text-right">{{ formattedNumber(b_data.bill_amount) }}</td>
                                </tr>
                                <tr class="bg-aliceblue text-right">
                                    <th class="py-1"></th>
                                    <th class="py-1">Total</th>
                                    <th class="py-1 double-underline">{{ billingInfo.data.total }}</th>
                                </tr>
                            </table>

                            <h4 class="mt-4 font-weight-bold">Summary As of {{ timestamp }}</h4>
                            <table class="table table-bordered mb-0">
                                <tr class="bg-aliceblue text-center">
                                    <th class="py-1 text-left bg-aliceblue" width="250">Period</th>
                                    <th class="py-1">01-30</th>
                                    <th class="py-1">31-60</th>
                                    <th class="py-1">61-90</th>
                                    <th class="py-1">> 91</th>
                                    <th class="py-1">Total</th>
                                </tr>
                                <tr class=" text-center">
                                    <th class="py-1 text-left bg-aliceblue">Amount</th>
                                    <td class="py-1">{{ billingInfo.data.one }}</td>
                                    <td class="py-1">{{ billingInfo.data.two }}</td>
                                    <td class="py-1">{{ billingInfo.data.three }}</td>
                                    <td class="py-1">{{ billingInfo.data.four }}</td>
                                    <td class="py-1 double-underline">{{ billingInfo.data.total }}</td>
                                </tr>
                            </table>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script lang="js">
import axios from 'axios';

export default {
    name: "supplierAgingReport",
    components: {
        
    },
    data() {
        return {
            loader: false,
            modalView: false,
            billingData: false,
            supplierInfo: '',
            billingInfo: [],
            timestamp: "",
            formatLang: 'en-EN',
            formatStyle: 'currency',
            formatCurrency: 'USD',
            filter:{
                date: '',
                supplier_id: ''
            },
            options: {
                getData: [],
                getTotal: 0,
                getUnitSummary: [],
                getSuppliers: []
            },
            dataUrl: window.location.origin + '/accounting/get-supplier-aging-report'
        }
    },
    props: ["suppliers", "total", "unit_summary", "supplier_data"],
    computed: {
        
    },
    mounted() {
        //this.getDataLoad();
        this.options.getData = this.suppliers;
        this.options.getTotal = this.total;
        this.options.getUnitSummary = this.unit_summary;
        this.options.getSuppliers = this.supplier_data;
    },
    created() {
        setInterval(this.getNow, 1000);
    },
    watch: {
        "filter.date": function () {
            this.getDataLoad();
        },
        "filter.supplier_id": function () {
            this.getDataLoad();
        }
    },
    methods: {
        getDataLoad() {
            // this.options.loader = true
            // this.options.responseData = [];
            axios.get(this.dataUrl , {params: Object.assign(this.filter)})
                .then((rsp) => {
                    //console.log(rsp);
                    this.options.getData = rsp.data.suppliers;
                    this.options.getTotal = rsp.data.total;
                    this.options.getUnitSummary = rsp.data.unit_summary;
                    console.log(this.options.getTotal);
                    // this.options.responseData = rsp.data.data
                    // this.options.loader = false
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        bill_details(supplier){
            this.loader = true;
            this.modalView = true;
            this.billingData = false;
            this.supplierInfo = supplier;
            axios.get('/accounting/supplier-aging-report/get-info', {
                params: {
                    supplier_id: supplier.id,
                    date: this.filter.date
                }
            })
            .then((rsp) => {
                console.log(rsp);
                this.billingInfo = rsp;
                this.billingData = true;
                this.loader = false;
                this.getNow;
            })
            .catch((error) => {
                console.log(error);
            });
        },

        getNow: function() {
            const today = new Date();
            const date = today.getFullYear()+'-'+(today.getMonth()+1)+'-'+today.getDate();
            const dateTime = date;
            this.timestamp = dateTime;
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
        }
    }
}
</script>
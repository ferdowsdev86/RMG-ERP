<template>
    <div>
        <div class="card card-info">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0 float-left"><i class="fa fa-book"></i> Supplier Aging Ledger Report</h3>
                <div class="card-toolbar float-right">
                    <button class="btn btn-primary btn-sm" @click="downloadExcel">Excel</button>
                </div>
            <div class="card-header d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0 float-left"><i class="fa fa-book"></i> Supplier Aging Ledger Report</h3>
                <div class="card-toolbar float-right">
                    <button class="btn btn-primary btn-sm" @click="downloadExcel">Excel</button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-2">
                        <label class="font-weight-bold">Date as on</label>
                        <input type="date" class="form-control" v-model="filter.date" placeholder="Date as on">
                    </div>
                    <div class="col-lg-3">
                        <label class="font-weight-bold">Supplier</label>
                        <v-select v-model="filter.supplier_id" id="supplier_id" label="name" :reduce="sups=>sups.id" :options="options.getSuppliers">
                        </v-select>
                    </div>
                    <div class="col-lg-3">
                        <label class="font-weight-bold">Types</label>
                        <v-select v-model="filter.bill_type" label="key" :reduce="gbills=>gbills.value" :options="bill_types">
                        </v-select>
                    </div>
                    <div class="col-lg-1">
                        <label class="text-white">Bangladesh</label>
                        <button class="btn btn-primary btn-sm" @click="getDataLoad">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                    <!-- <div class="col-lg-4">
                        <label class="font-weight-bold">Suppliers</label>
                        <v-select v-model="filter.get_supplier_id" id="get_supplier_id" 
                            label="name" :reduce="gsups=>gsups.id" :options="get_suppliers">
                        </v-select>
                    </div> -->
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
                                <td>{{ formattedNumber(options.getTotal.due_30) }}</td>
                                <td>{{ formattedNumber(options.getTotal.due_60) }}</td>
                                <td>{{ formattedNumber(options.getTotal.due_90) }}</td>
                                <td>{{ formattedNumber(options.getTotal.due_120) }}</td>
                                <td class="font-weight-bold double-underline">{{ formattedNumber(options.getTotal.total_due) }}</td>
                                <td>{{ formattedNumber(options.getTotal.due_30) }}</td>
                                <td>{{ formattedNumber(options.getTotal.due_60) }}</td>
                                <td>{{ formattedNumber(options.getTotal.due_90) }}</td>
                                <td>{{ formattedNumber(options.getTotal.due_120) }}</td>
                                <td class="font-weight-bold double-underline">{{ formattedNumber(options.getTotal.total_due) }}</td>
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
                                <td class="text-right">{{ formattedNumber(row.due_amount) }}</td>
                                <td class="text-right">{{ formattedNumber(row.due_amount) }}</td>
                            </tr>
                            <tr class="font-weight-bold">
                                <td class="bg-lightblue text-center">Total</td>
                                <td class="text-right double-underline">{{ formattedNumber(unit_summary_total) }}</td>
                                <td class="text-right double-underline">{{ formattedNumber(unit_summary_total) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <table class="table table-bordered mb-0" id="exportTable">
                <table class="table table-bordered mb-0" id="exportTable">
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
                    </thead>
                    <tbody>
                        <tr v-for="(supplier, k) in options.getData" :key="k">
                            <td class="text-center">{{ ++k }}</td>
                            <td>{{ supplier.name }}</td>
                            <td class="text-right" width="175">{{ formattedNumber(supplier.total) }}</td>
                            <td class="text-right" width="125">{{ formattedNumber(supplier.due_30) }}</td>
                            <td class="text-right" width="125">{{ formattedNumber(supplier.due_60) }}</td>
                            <td class="text-right" width="125">{{ formattedNumber(supplier.due_90) }}</td>
                            <td class="text-right" width="125">{{ formattedNumber(supplier.due_120) }}</td>
                            <td class="text-right" width="175">{{ formattedNumber(supplier.total) }}</td>
                            <td class="text-right" width="125">{{ formattedNumber(supplier.due_30) }}</td>
                            <td class="text-right" width="125">{{ formattedNumber(supplier.due_60) }}</td>
                            <td class="text-right" width="125">{{ formattedNumber(supplier.due_90) }}</td>
                            <td class="text-right" width="125">{{ formattedNumber(supplier.due_120) }}</td>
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
                            <th class="py-1">{{ formattedNumber(options.getTotal.total_due) }}</th>
                            <th class="py-1">{{ formattedNumber(options.getTotal.due_30) }}</th>
                            <th class="py-1">{{ formattedNumber(options.getTotal.due_60) }}</th>
                            <th class="py-1">{{ formattedNumber(options.getTotal.due_90) }}</th>
                            <th class="py-1">{{ formattedNumber(options.getTotal.due_120) }}</th>
                            <th class="py-1">{{ formattedNumber(options.getTotal.total_due) }}</th>
                            <th class="py-1">{{ formattedNumber(options.getTotal.due_30) }}</th>
                            <th class="py-1">{{ formattedNumber(options.getTotal.due_60) }}</th>
                            <th class="py-1">{{ formattedNumber(options.getTotal.due_90) }}</th>
                            <th class="py-1">{{ formattedNumber(options.getTotal.due_120) }}</th>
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
                                            <td>Bill Amount</td>
                                            <td>Bill Amount</td>
                                            <td class="text-right">
                                                {{ formattedNumber(responseData.total.bill_amount) }}
                                                {{ formattedNumber(responseData.total.bill_amount) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Paid Amount</td>
                                            <td class="text-right">
                                                {{ formattedNumber(responseData.total.paid_amount) }}
                                                {{ formattedNumber(responseData.total.paid_amount) }}
                                            </td>
                                        </tr>
                                        <tr class="font-weight-bold">
                                            <td>Due Amount</td>
                                            <td>Due Amount</td>
                                            <td class="text-right double-underline">
                                                {{ formattedNumber(responseData.total.bill_amount - responseData.total.paid_amount) }}
                                                {{ formattedNumber(responseData.total.bill_amount - responseData.total.paid_amount) }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <table class="table table-bordered mb-0 table-striped table-hover">
                                <tr class="bg-aliceblue text-center">
                                    <th class="py-1" width="250">Date</th>
                                    <th class="py-1">PO ID</th>
                                    <th class="py-1">Bill No</th>
                                    <th class="py-1">iS Project</th>
                                    <th class="py-1">PO ID</th>
                                    <th class="py-1">Bill No</th>
                                    <th class="py-1">iS Project</th>
                                    <th class="py-1" width="250">Amount</th>
                                </tr>
                                <tr v-for="(b_data, i) in responseData.rslt" :key="i">
                                    <td class="text-center">{{ b_data.date }}</td>
                                    <td>{{ b_data.po_no }}</td>
                                    <td>{{ b_data.notes }}</td>
                                    <td class="text-center">
                                        <label v-if="parseInt(b_data.project_id) > 0" class="text-success mb-0">
                                            <i class="fa fa-check-square-o"></i>
                                        </label>
                                        <label v-else class="text-danger mb-0">
                                            <i class="fa fa-times-circle"></i>
                                        </label>
                                    </td>
                                    <td class="text-right">{{ formattedNumber(b_data.amount) }}</td>
                                </tr>
                                <tr class="bg-aliceblue text-right">
                                    <th class="py-1"></th>
                                    <th class="py-1"></th>
                                    <th class="py-1"></th>
                                    <th class="py-1"></th>
                                    <th class="py-1"></th>
                                    <th class="py-1">Total</th>
                                    <th class="py-1 double-underline">{{ formattedNumber(ind_supplier_total_due_bill) }}</th>
                                    <th class="py-1 double-underline">{{ formattedNumber(ind_supplier_total_due_bill) }}</th>
                                </tr>
                            </table>

                            <h4 class="mt-4 font-weight-bold">Summary As of {{ timestamp }}</h4>
                            <table class="table table-bordered mb-0">
                                <tr class="bg-aliceblue text-center">
                                    <th class="py-1 text-left bg-aliceblue" width="250">Period</th>
                                    <th class="py-1">01-30</th>
                                    <th class="py-1">31-60</th>
                                    <th class="py-1">61-90</th>
                                    <th class="py-1">> 90</th>
                                    <th class="py-1">> 90</th>
                                    <th class="py-1">Total</th>
                                </tr>
                                <tr class=" text-center">
                                    <th class="py-1 text-left bg-aliceblue">Amount</th>
                                    <td class="py-1">{{ formattedNumber(responseData.total.due_30) }}</td>
                                    <td class="py-1">{{ formattedNumber(responseData.total.due_60) }}</td>
                                    <td class="py-1">{{ formattedNumber(responseData.total.due_90) }}</td>
                                    <td class="py-1">{{ formattedNumber(responseData.total.due_120) }}</td>
                                    <td class="py-1 double-underline">{{ formattedNumber(responseData.total.due_30 + responseData.total.due_60 + responseData.total.due_90 + responseData.total.due_120) }}</td>
                                    <td class="py-1">{{ formattedNumber(responseData.total.due_30) }}</td>
                                    <td class="py-1">{{ formattedNumber(responseData.total.due_60) }}</td>
                                    <td class="py-1">{{ formattedNumber(responseData.total.due_90) }}</td>
                                    <td class="py-1">{{ formattedNumber(responseData.total.due_120) }}</td>
                                    <td class="py-1 double-underline">{{ formattedNumber(responseData.total.due_30 + responseData.total.due_60 + responseData.total.due_90 + responseData.total.due_120) }}</td>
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
import * as XLSX from 'xlsx';
import * as XLSX from 'xlsx';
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
            responseData: [],
            responseData: [],
            timestamp: "",
            formatLang: 'en-EN',
            formatStyle: 'currency',
            formatCurrency: 'USD',
            ind_supplier_total_due_bill: 0,
            unit_summary_total: 0,
            bill_types: [{key:'Show All',value:1},{key:'Project Only',value:2},{key:'Local Only',value:3}],
            filter:{
                date: '',
                supplier_id: '',
                get_supplier_id: '',
                bill_type: ''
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
    props: ["rslt", "total", "unit_summary", "supplier_data", "get_suppliers"],
    props: ["rslt", "total", "unit_summary", "supplier_data", "get_suppliers"],
    computed: {
        
    },
    mounted() {
        //this.getDataLoad();
        this.options.getData = this.rslt;
        this.options.getData = this.rslt;
        this.options.getTotal = this.total;
        this.options.getUnitSummary = this.unit_summary;
        this.options.getSuppliers = this.supplier_data;

        this.unit_summary_total = Object.values(this.unit_summary).reduce((sum, item) => {
            return sum + item.due_amount;
        }, 0);

        this.unit_summary_total = Object.values(this.unit_summary).reduce((sum, item) => {
            return sum + item.due_amount;
        }, 0);
    },
    created() {
        setInterval(this.getNow, 1000);
    },
    watch: {
        // "filter.date": function () {
        //     this.getDataLoad();
        // },
        // "filter.supplier_id": function () {
        //     this.getDataLoad();
        // },
        // "filter.bill_type": function () {
        //     this.getDataLoad();
        // },
    },
    methods: {
        getDataLoad() {
            this.options.getData = [];
            axios.get(this.dataUrl , {params: Object.assign(this.filter)})
            .then((rsp) => {
                console.log(rsp);
                this.options.getData = rsp.data.rslt;
                this.options.getTotal = rsp.data.total;
                this.options.getUnitSummary = rsp.data.unit_summary;
                this.unit_summary_total = rsp.data.unit_summary_total;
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
            this.responseData = [];
            this.responseData = [];
            axios.get('/accounting/supplier-aging-report/get-info', {
                params: {
                    supplier_id: supplier.id,
                    date: this.filter.date,
                    bill_type: this.filter.bill_type
                }
            })
            .then((rsp) => {
                // console.log(rsp.data);
                this.responseData = rsp.data;
                console.log(this.responseData);
                // console.log(rsp.data);
                this.responseData = rsp.data;
                console.log(this.responseData);
                this.billingData = true;
                this.loader = false;
                this.getNow;
                let sum_total = 0;
                this.ind_supplier_total_due_bill = Object.values(this.responseData.rslt).reduce((sum, item) => {
                    return sum + parseFloat(item.amount);
                }, 0);
                console.log(this.ind_supplier_total_due_bill);
                let sum_total = 0;
                this.ind_supplier_total_due_bill = Object.values(this.responseData.rslt).reduce((sum, item) => {
                    return sum + parseFloat(item.amount);
                }, 0);
                console.log(this.ind_supplier_total_due_bill);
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
        },

        downloadExcel() {
            // 1. Example data
            const table = document.getElementById('exportTable');
            // 2. Convert JSON to worksheet
            const worksheet = XLSX.utils.table_to_sheet(table);
            // 3. Create a new workbook and append worksheet
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');
            // 4. Write workbook to binary buffer
            const excelBuffer = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
            // 5. Create a Blob
            const blob = new Blob([excelBuffer], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });
            // 6. Trigger download manually
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'report.xlsx';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        },

        downloadExcel() {
            // 1. Example data
            const table = document.getElementById('exportTable');
            // 2. Convert JSON to worksheet
            const worksheet = XLSX.utils.table_to_sheet(table);
            // 3. Create a new workbook and append worksheet
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');
            // 4. Write workbook to binary buffer
            const excelBuffer = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
            // 5. Create a Blob
            const blob = new Blob([excelBuffer], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
            });
            // 6. Trigger download manually
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'report.xlsx';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }
    }
}
</script>
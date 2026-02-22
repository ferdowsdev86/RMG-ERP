<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group has-float-label">
                                <v-select multiple :options="getUnits"
                                    label="hr_unit_short_name" placeholder="Select Please"
                                    id="unit_id" :reduce="(unit) => unit.hr_unit_id"
                                    v-model="filter.unit_id"
                                ></v-select>
                                <label for="unit_id">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <v-select :options="getTypes"
                                    label="key" placeholder="Select Please" :reduce="(tp) => tp.id"
                                    v-model="filter.type"
                                ></v-select>
                                <label>Type</label>
                            </div>
                        </div>

                        <div class="col-md-2 pb-0">
                            <div class="form-group has-float-label">
                                <label>From Date</label>
                                <input class="form-control" type="date" placeholder="From Date" v-model="filter.from_date">
                            </div>
                        </div>
                        <div class="col-md-2 pb-0">
                            <div class="form-group has-float-label">
                                <label>To Date</label>
                                <input class="form-control" type="date" placeholder="To Date" v-model="filter.to_date">
                            </div>
                        </div>
                        <div class="col-lg-1">
                            <button @click="getListData" class="btn btn-primary"><i class="fa fa-search"></i></button>
                        </div>
                        <div class="col-lg-2 text-right">
                            <button @click="exportExcel" class="btn btn-primary">Download</button>
                        </div>
                    </div>

                    <template v-if="loader">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="panel">
                                    <div class="panel-body pt-5">
                                        <div class="pageload report-section-fixed">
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
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else-if="(parseInt(filter.type) === 1 || parseInt(filter.type) === 3) && parseFloat(Object.values(rspData).length) > 0">
                        <div class="row">
                            <div class="col-lg-12 text-center">
                                <h2 v-html="selectedUnit"></h2>
                                <h4>Bank Fund Inflow & Outflow Summary Details</h4>
                                <span v-html="period"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table table-bordered" id="myTable">
                                    <thead>
                                        <tr class="text-center bg-aliceblue">
                                            <th rowspan="2" class="py-1">Account Type</th>
                                            <th rowspan="2" class="py-1">Account Number</th>
                                            <th rowspan="2" class="py-1">Sl</th>
                                            <th colspan="3" class="py-1">Fund OutFlow (Dr Balance)</th>
                                            <th colspan="3" class="py-1">Fund InFlow (Cr Balance)</th>
                                        </tr>
                                        <tr class="text-center bg-lightblue">
                                            <th class="py-1">Code</th>
                                            <th class="py-1">Head</th>
                                            <th class="py-1">Amount</th>
                                            <th class="py-1">Code</th>
                                            <th class="py-1">Head</th>
                                            <th class="py-1">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(dt, i) in rspData">
                                            <tr v-for="(dt2, j) in dt.ledgers" :key="`${i}-${j}`">
                                                <!-- Only show these cells on the first row of each group -->
                                                <template v-if="j === 0">
                                                    <td :rowspan="dt.rowspan">{{ dt.acc_type }}</td>
                                                    <td :rowspan="dt.rowspan">{{ dt.acc_number }}</td>
                                                </template>
                                                <td class="text-center">{{ j + 1 }}</td>

                                                <td>{{ parseFloat(dt2.debit) > 0 ? dt2.code : '' }}</td>
                                                <td>{{ parseFloat(dt2.debit) > 0 ? dt2.name : '' }}</td>
                                                <td class="text-right">
                                                    {{ parseFloat(dt2.debit) > 0 ? formatNumber(dt2.debit) : '' }}
                                                </td>
                                                
                                                <td>{{ parseFloat(dt2.credit) > 0 ? dt2.code : '' }}</td>
                                                <td>{{ parseFloat(dt2.credit) > 0 ? dt2.name : '' }}</td>
                                                <td class="text-right">
                                                    {{ parseFloat(dt2.credit) > 0 ? formatNumber(dt2.credit) : '' }}
                                                </td>
                                            </tr>
                                            <tr :key="`${i}`" v-if="Number(dt.debit) > 0 || Number(dt.credit) > 0">
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right font-weight-bold">Total</td>
                                                <td class="text-right font-weight-bold">{{ formatNumber(dt.debit) }}</td>
                                                <td></td>
                                                <td class="text-right font-weight-bold">Total</td>
                                                <td class="text-right font-weight-bold">{{ formatNumber(dt.credit) }}</td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="text-right font-weight-bold">Grand Total</td>
                                            <td class="text-right double-underline font-weight-bold">{{ formatNumber(total_debit) }}</td>
                                            <td></td>
                                            <td></td>
                                            <td class="text-right double-underline font-weight-bold">{{ formatNumber(total_credit) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>
                    <template v-else-if="(parseInt(filter.type) === 2 || parseInt(filter.type) === 3) && parseFloat(Object.values(cash_qry).length) > 0">
                        <div class="row">
                            <div class="col-lg-12 text-center">
                                <h2 v-html="selectedUnit"></h2>
                                <h4>Cash Inflow & Outflow Summary Details</h4>
                                <span v-html="period"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table table-bordered" id="myTable">
                                    <thead>
                                        <tr class="text-center bg-aliceblue">
                                            <th rowspan="2" class="py-1">Cash Ledger</th>
                                            <th rowspan="2" class="py-1">Sl</th>
                                            <th colspan="3" class="py-1">Fund OutFlow (Dr Balance)</th>
                                            <th colspan="3" class="py-1">Fund InFlow (Cr Balance)</th>
                                        </tr>
                                        <tr class="text-center bg-lightblue">
                                            <th class="py-1">Code</th>
                                            <th class="py-1">Head</th>
                                            <th class="py-1">Amount</th>
                                            <th class="py-1">Code</th>
                                            <th class="py-1">Head</th>
                                            <th class="py-1">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(dt, i) in cash_qry">
                                            <tr v-for="(dt2, j) in dt" :key="`${i}-${j}`">
                                                <!-- Only show these cells on the first row of each group -->
                                                <template v-if="j === 0">
                                                    <td :rowspan="parseInt(dt.length)">{{ i }}</td>
                                                </template>
                                                <td class="text-center">{{ j + 1 }}</td>

                                                <td>{{ dt2.debit_credit == 'D' ? dt2.code : '' }}</td>
                                                <td>{{ dt2.debit_credit == 'D' ? dt2.name : '' }}</td>
                                                <td class="text-right">
                                                    {{ dt2.debit_credit == 'D' ? formatNumber(dt2.amount) : '' }}
                                                </td>
                                                
                                                <td>{{ dt2.debit_credit == 'C' ? dt2.code : '' }}</td>
                                                <td>{{ dt2.debit_credit == 'C' ? dt2.name : '' }}</td>
                                                <td class="text-right">
                                                    {{ dt2.debit_credit == 'C' ? formatNumber(dt2.amount) : '' }}
                                                </td>
                                            </tr>
                                            <tr :key="`${i}`">
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right font-weight-bold">Total</td>
                                                <td class="text-right font-weight-bold">{{ formatNumber(calculateTotals(dt).debit) }}</td>
                                                <td></td>
                                                <td class="text-right font-weight-bold">Total</td>
                                                <td class="text-right font-weight-bold">{{ formatNumber(calculateTotals(dt).credit) }}</td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="text-right font-weight-bold">Grand Total</td>
                                            <td class="text-right double-underline font-weight-bold">{{ formatNumber(cash_total_debit) }}</td>
                                            <td></td>
                                            <td></td>
                                            <td class="text-right double-underline font-weight-bold">{{ formatNumber(cash_total_credit) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import * as XLSX from 'xlsx';
import moment from 'moment';
export default {
    name:'FundFlowSummary',
    data() {
        return {
            loader: false,
            getUnits: [],
            rspData: [],
            cash_qry: [],
            getTypes: [
                {key: 'Bank', id: 1},
                {key: 'Cash', id: 2}//,
                // {key: 'Bank & Cash', id: 3}
            ],
            period: "",
            selectedUnit: "",
            dataUrl: window.location.origin + "/accounting/bank-fund-flow-summary-data",
            filter: {
                unit_id: [],
                type: '',
                from_date: '',
                to_date: ''
            },
            total_debit: 0,
            total_credit: 0,
            cash_total_debit: 0,
            cash_total_credit: 0,
            //pagination related data
            showPerPage: [50, 150, 300, 500, 1000, "All"],
            meta: {},
            links: {},
            request: {
                per_page: 50,
                search: "",
            },
        }
    },
    props: ['attrs'],
    watch: {
        // "filter.unit_id": function () {
        //     this.getListData();
        // },
        // "filter.to_date": function () {
        //     if (this.filter.from_date && this.filter.to_date) {
        //         if (Date.parse(this.filter.from_date) > Date.parse(this.filter.to_date)) {
        //             $.notify("The to date must be greater than or equal from date", "error");
        //             this.filter.to_date = this.filter.from_date;
        //         } else {
        //             this.getListData();
        //         }
        //     }
        // },
    },
    mounted() {
        // this.getListData();
        this.getUnits = this.attrs.units;
    },
    methods: {
        calculateTotals(dt){
            console.log(dt);
            let result = {
                debit: 0,
                credit: 0
            };
            dt.forEach(item => {
                if(item.debit_credit === 'D')
                    result.debit += parseFloat(item.amount);
                if(item.debit_credit === 'C')
                    result.credit += parseFloat(item.amount);
            });

            return result;
        },
        async getListData() {
            this.loader = true;
            this.rspData = [];
            // this.meta = {};
            // this.links = {};
            await axios
                .get(this.dataUrl, { params: Object.assign(this.request, this.filter) })
                .then((rsp) => {
                    console.log(rsp);
                    this.rspData = rsp.data.qry;
                    this.cash_qry = rsp.data.cash_qry;
                    this.total_debit = rsp.data.total_debit;
                    this.total_credit = rsp.data.total_credit;
                    this.cash_total_debit = rsp.data.cash_total_debit;
                    this.cash_total_credit = rsp.data.cash_total_credit;
                    // console.log(this.rspData);
                    // console.log(Object.values(this.rspData));
                    // console.log(parseInt(this.filter.type));
                    // this.links = rsp.data.links;
                    // this.meta = rsp.data.meta;
                    this.loader = false;
                    if(rsp.data.period){
                        this.period = rsp.data.period;
                    }
                    if(rsp.data.get_unit){
                        this.selectedUnit = rsp.data.get_unit.hr_unit_name;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        formatNumber(value) {
            return Number(value).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },
        exportExcel() {
            const table = document.getElementById("myTable");
            const workbook = XLSX.utils.table_to_book(table, {
                sheet: "Sheet1"
            });

            let filename = this.filter.type == 1 ? 'bankflow' : 'cashflow';

            // This line downloads file automatically
            XLSX.writeFile(workbook, filename+".xlsx");

        },
        downloadExcel() {
            const rows = [];

            this.rspData.forEach((dt) => {
                if(dt.rowspan > 0){
                    dt.ledgers.forEach((ledger, index) => {
                        rows.push({
                            'Sl': index + 1,
                            'Account Type': dt.acc_type,
                            'Account Number': dt.acc_number,
                            'Debit Code': parseFloat(ledger.total_debit) > 0 ? ledger.code : '',
                            'Debit Name': parseFloat(ledger.total_debit) > 0 ? ledger.name : '',
                            'Debit Amount': parseFloat(ledger.total_debit) > 0 ? ledger.total_debit : '',
                            'Credit Code': parseFloat(ledger.total_credit) > 0 ? ledger.code : '',
                            'Credit Name': parseFloat(ledger.total_credit) > 0 ? ledger.name : '',
                            'Credit Amount': parseFloat(ledger.total_credit) > 0 ? ledger.total_credit : ''
                        });
                    });    
                }
            });

            const worksheet = XLSX.utils.json_to_sheet(rows);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

            const excelBuffer = XLSX.write(workbook, { bookType: 'xlsx', type: 'array' });
            const blob = new Blob([excelBuffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });

            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'bank-fund-flow-summary.xlsx';
            a.click();
            URL.revokeObjectURL(url);
        }
    }
}
</script>
<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <v-select :options="getUnits"
                                    label="hr_unit_short_name" placeholder="Select Please"
                                    id="unit_id" :reduce="(unit) => unit.hr_unit_id"
                                    v-model="filter.unit_id"
                                ></v-select>
                                <label for="unit_id">Unit</label>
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
                    <template v-else>
                        <div class="row">
                            <div class="col-lg-12 text-center">
                                <h2 v-html="selectedUnit"></h2>
                                <h4>Bank Fund Inflow & Outflow Summary Details</h4>
                                <span v-html="period"></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="text-center bg-aliceblue">
                                            <th rowspan="2" class="py-1">Sl</th>
                                            <th rowspan="2" class="py-1">Account Type</th>
                                            <th rowspan="2" class="py-1">Account Number</th>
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
                                        <tr v-for="(dt, i) in rspData" :key="i">
                                            <td>{{ i+1 }}</td>
                                            <td>{{ dt.acc_type }}</td>
                                            <td>{{ dt.acc_number }}</td>
                                            <td>{{ dt.debit ? dt.coa_code : '' }}</td>
                                            <td>{{ dt.debit ? dt.coa_name : '' }}</td>
                                            <td class="text-right">{{ dt.debit ? formatNumber(dt.debit) : '' }}</td>
                                            <td>{{ dt.credit ? dt.coa_code : '' }}</td>
                                            <td>{{ dt.credit ? dt.coa_name : '' }}</td>
                                            <td class="text-right">{{ dt.credit ? formatNumber(dt.credit) : '' }}</td>
                                        </tr>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="text-right double-underline">{{ formatNumber(total_debit) }}</td>
                                            <td></td>
                                            <td></td>
                                            <td class="text-right double-underline">{{ formatNumber(total_credit) }}</td>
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
import moment from 'moment';
export default {
    name:'ChequeRegister',
    data() {
        return {
            loader: false,
            getUnits: [],
            rspData: [],
            period: "",
            selectedUnit: "",
            dataUrl: window.location.origin + "/accounting/bank-fund-flow-summary-data",
            filter: {
                unit_id: '',
                from_date: '',
                to_date: ''
            },
            total_debit: 0,
            total_credit: 0,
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
        "filter.unit_id": function () {
            this.getListData();
        },
        "filter.to_date": function () {
            if (this.filter.from_date && this.filter.to_date) {
                if (Date.parse(this.filter.from_date) > Date.parse(this.filter.to_date)) {
                    $.notify("The to date must be greater than or equal from date", "error");
                    this.filter.to_date = this.filter.from_date;
                } else {
                    this.getListData();
                }
            }
        },
    },
    mounted() {
        this.getListData();
        this.getUnits = this.attrs.units;
    },
    methods: {
        async getListData(url) {
            this.loader = true;
            this.rspData = [];
            // this.meta = {};
            // this.links = {};
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.request, this.filter) })
                .then((rsp) => {
                    this.rspData = rsp.data.qry;
                    console.log(this.rspData);
                    this.total_debit = rsp.data.total_debit;
                    this.total_credit = rsp.data.total_credit;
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
        }
    }
}
</script>
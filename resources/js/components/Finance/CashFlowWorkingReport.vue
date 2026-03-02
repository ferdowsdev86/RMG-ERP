<template>
    <div>
        <div class="card">
            <div class="card-header py-2 d-flex align-items-center justify-content-between">
                <h3 class="card-title mb-0"><i class="fa fa-edit"></i> Cash Flow Working Report</h3>
                <div class="card-tool">
                    <button class="btn btn-primary" @click="download">
                        <i class="fa fa-download"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row w-75 m-auto">
                    <div class="col-lg-4">
                        <div class="form-group has-float-label">
                            <input type="date" v-model="filter.from" class="form-control">
                            <label>From</label>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group has-float-label">
                            <input type="date" v-model="filter.to" class="form-control">
                            <label>To</label>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <button class="btn btn-primary btn-block" @click="getData">Search</button>
                    </div>
                </div>
                <div class="row" v-if="pageLoader">
                    <div class="col">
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
                <template v-else>
                    <div class="row w-75 m-auto">
                        <div class="col-lg-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center bg-aliceblue">
                                        <th class="py-1" rowspan="2">Item Head</th>
                                        <th class="py-1">
                                            Cash Flow Actual <br>
                                            {{ filter.from }} to {{ filter.to }}
                                        </th>
                                        <th colspan="3">Projections</th>
                                    </tr>
                                    <tr class="text-center bg-aliceblue">
                                        <th class="py-1">Amount</th>
                                        <th v-for="(dt, i) in attrs.projections" :key="i">
                                            {{ dt.month }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="font-weight-bold text-right">
                                            Opening Cash & Cash Equivalent
                                        </td>
                                        <td class="font-weight-bold text-right">0</td>
                                        <th v-for="(dt, i) in attrs.projections" :key="i">
                                            
                                        </th>
                                    </tr>
                                    <template v-for="(item, s) in rspData">
                                        <!-- Items Row -->
                                        <tr v-for="(dt, i) in Object.values(item.items)" :key="i">
                                            <td class="py-1">{{ dt.item_head }}</td>
                                            <td class="py-1 text-right">
                                                {{ Number(dt.amount).toFixed(2) }}
                                            </td>
                                            <td class="text-right" v-for="(proj, i) in attrs.projections" :key="i">
                                                <template v-if="dt.id == 1">
                                                    {{ Number(dt.acc_rcv[proj.raw_month]?.amount ?? "").toFixed(2) }}
                                                </template>
                                                <template v-if="dt.id == 3">
                                                    {{ Number(dt.rawmp[proj.raw_month]?.amount ?? "").toFixed(2) }}
                                                </template>
                                                <template v-else-if="dt.id == 12">
                                                    {{ Number(dt.bank_crg_exp_imp[proj.raw_month]?.amount ?? "").toFixed(2) }}
                                                </template>
                                                <template v-else-if="dt.id == 14">
                                                    {{ Number(dt.bank_charge_gen[proj.raw_month]?.amount ?? "").toFixed(2) }}
                                                </template>
                                                <template v-else-if="dt.id == 19">
                                                    {{ Number(dt.disc_fact_avg[proj.raw_month]?.amount ?? "").toFixed(2) }}
                                                </template>
                                                <template v-else-if="dt.id == 10 || dt.id == 31">
                                                    {{ Number(dt.stl_drawdown[proj.raw_month]?.amount ?? "").toFixed(2) }}
                                                </template>
                                                <template v-else-if="dt.id == 20">
                                                    {{ Number(dt.stl_interest[proj.raw_month]?.amount ?? "").toFixed(2) }}
                                                </template>
                                                <template v-else-if="dt.id == 30">
                                                    {{ Number(dt.cc_others_avg[proj.raw_month]?.amount ?? "").toFixed(2) }}
                                                </template>
                                                <template v-else-if="dt.id == 22">
                                                    {{ dt.ait_cf }}
                                                </template>
                                                <template>
                                                    {{ dt.inp_proj[proj.raw_month]?.amount ?? "" }}
                                                </template>
                                            </td>
                                        </tr>
                                        <!-- Section Row -->
                                        <tr :key="'section-'+s">
                                            <td class="font-weight-bold text-right">
                                                Total {{ item.section }}
                                            </td>
                                            <td class="font-weight-bold text-right">
                                                {{ Number(item.amount).toFixed(2) }}
                                            </td>
                                            <th v-for="(dt, i) in attrs.projections" :key="i">
                                                
                                            </th>
                                        </tr>
                                        <tr v-if="parseInt(item.sort) === 1">
                                            <td class="font-weight-bold text-right">
                                                Operating Profit
                                            </td>
                                            <td class="font-weight-bold text-right">
                                                {{ Number(rspData[0].amount - rspData[1].amount).toFixed(2) }}
                                            </td>
                                            <th v-for="(dt, i) in attrs.projections" :key="i">
                                                
                                            </th>
                                        </tr>
                                        <tr v-if="parseInt(item.sort) === 3">
                                            <td class="font-weight-bold text-right">
                                                NET PROFIT
                                            </td>
                                            <td class="font-weight-bold text-right">
                                                {{ Number(rspData[0].amount - rspData[1].amount + rspData[2].amount - rspData[3].amount).toFixed(2) }}
                                            </td>
                                            <th v-for="(dt, i) in attrs.projections" :key="i">
                                                
                                            </th>
                                        </tr>
                                    </template>
                                    <template>
                                        <tr>
                                            <td class="font-weight-bold text-right">
                                                Net Cash Inflow/(Outflow)
                                            </td>
                                            <td class="font-weight-bold text-right">
                                                {{ Number(rspData[0].amount - rspData[1].amount + rspData[2].amount - rspData[3].amount + rspData[4].amount - rspData[5].amount).toFixed(2) }}
                                            </td>
                                            <th v-for="(dt, i) in attrs.projections" :key="i">
                                                
                                            </th>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold text-right">
                                                Closing Cash & Cash Equivalent
                                            </td>
                                            <td class="font-weight-bold text-right">
                                                {{ Number(rspData[0].amount - rspData[1].amount + rspData[2].amount - rspData[3].amount + rspData[4].amount - rspData[5].amount).toFixed(2) }}
                                            </td>
                                            <th v-for="(dt, i) in attrs.projections" :key="i">
                                                
                                            </th>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "CashFlowWorkingReport",
    props: ['attrs'],
    data() {
        return {
            pageLoader: false,
            rspData: [],
            filter: {
                from: '',
                to: ''
            }
        }
    },
    created() {        
        console.log(this.attrs);
        this.filter = {
            from: this.attrs.from,
            to: this.attrs.to
        };
        console.log(this.filter);
        this.getData();
    },
    methods:{
        download(){

        },
        getData(){ 
            this.pageLoader = true;
            axios.get('/accounting/cash-flow-working-report-data', {
                params: {
                    from: this.filter.from,
                    to: this.filter.to
                }
            })
            .then(rsp => {
                this.rspData = rsp.data;
                this.pageLoader = false;
                console.log(this.rspData);
            })
            .catch((error) => {
                console.log(error);
            });
        }
    }
}
</script>
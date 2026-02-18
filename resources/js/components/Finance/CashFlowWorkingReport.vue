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
                    <div class="row w-75 m-auto">
                        <div class="col-lg-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr class="text-center bg-aliceblue">
                                        <th class="py-1">Item Head</th>
                                        <th class="py-1">Amount</th>
                                        <th class="py-1">Projection {{ attrs.projection_1 }}</th>
                                        <th class="py-1">Projection {{ attrs.projection_2 }}</th>
                                        <th class="py-1">Projection {{ attrs.projection_3 }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(item, s) in rspData">
                                        <!-- Items Row -->
                                        <tr v-for="(dt, i) in Object.values(item.items)" :key="i">
                                            <td class="py-1">{{ dt.item_head }}</td>
                                            <td class="py-1 text-right">{{ dt.amount }}</td>
                                            <td class="py-1 text-right">{{ dt.projection_1 }}</td>
                                            <td class="py-1 text-right">{{ dt.projection_2 }}</td>
                                            <td class="py-1 text-right">{{ dt.projection_3 }}</td>
                                        </tr>
                                        <!-- Section Row -->
                                        <tr :key="'section-'+s">
                                            <td class="font-weight-bold text-right">
                                                Total {{ item.section }}
                                            </td>
                                            <td class="font-weight-bold text-right">{{ item.amount }}</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr v-if="parseInt(item.sort) === 1">
                                            <td class="font-weight-bold text-right">
                                                Operating Profit
                                            </td>
                                            <td class="font-weight-bold text-right">{{ rspData[0].amount - rspData[1].amount }}</td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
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
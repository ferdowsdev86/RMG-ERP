<template>
    <div>
        <div class="panel">
            <div class="panel-body">
                <div class="row" v-if="loading || pageLoader">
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
                <div v-else class="row">
                    <div class="col-md-8 px-3">
                        <div class="panel mb-0">
                            <div class="panel-heading bg-primary py-2">
                                <h5 class="font-weight-bold text-white">Orders BOM Monitoring (PCD To Next 1 Month)</h5>
                            </div>
                            <div class="panel-body" style="border-left:1px solid #dee2e6;border-right:1px solid #dee2e6;border-bottom:1px solid #dee2e6;">
                                <table class="table table-bordered table-sm" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center"><b>Unit</b></th>
                                            <th class="text-center"><b>Total Orders</b></th>
                                            <th class="text-center"><b>BOM complete Orders</b></th>
                                            <th class="text-center"><b>BOM Incomplete Orders</b></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="unit_bom_orders.length > 0">
                                            <tr v-for="(unit,i) in unit_bom_orders" :key="i">
                                                <td class="text-center">{{ unit.unit_name }}</td>
                                                <td class="text-center text-primary font-weight-bold" >
                                                    <a class="text-primary" style="cursor:pointer;" @click="showOrderList(unit,'all')">{{ Object.keys(unit.total_order_ids).length }}</a>
                                                </td>
                                                <td class="text-center text-success font-weight-bold">
                                                    <a class="text-success" style="cursor:pointer;"  @click="showOrderList(unit,'complete')">{{ unit.complete_order_ids.length }}</a>
                                                </td>
                                                <td class="text-center text-danger font-weight-bold">
                                                    <a class="text-danger" style="cursor:pointer;" @click="showOrderList(unit,'incomplete')">{{ unit.incomplete_order_ids.length }}</a>

                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr><td class="text-center" colspan="4"><b>No Data Found</b></td></tr>
                                        </template>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center" style="display: flex;justify-content: center;align-items: center;">
                        <router-link :to="{ name: 'gateInToInventory' }" class="btn btn-outline-success font-weight-bold" style="width:70%;">
                               <img src="assets/img/stock-report.png" alt="Stock Report" style="width:70px;margin-right:10px;"> Stock Report
                        </router-link>
                        
                    </div>
                </div>
            </div>
        </div>
        <BomOrderList
            v-if="bomOrderListModal"
            :unit="bomOrder"
            @hideModal="bomOrderListModal = false"
        />
    </div>
</template>

<script>
import BomOrderList from "../../Common/BomOrderList.vue";
export default {
    name: "StoreDashboard",
    components: {
        BomOrderList
    },
    data() {
        return {
            loading:false,
            pageLoader: false,
            attributes:[],
            bomOrderListModal:false,
            unit_summary:[],
            units:[],
            unit_bom_orders:[],
            bomOrder:{}
        };
    },
    // props: ["attributes"],
    created() {
        this.loadAttributes();
    },
    mounted() {
        
    },
    computed: {

    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/store_inventory/attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    console.log('main-page')
                    this.pageLoader = false;
                    this.units = this.attributes.units;
                    this.ordersBOMIncompleteSummary();
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        showOrderList(unit,type)
        {
            this.bomOrder = {...unit,type:type};
            this.bomOrderListModal = true;
        },
        async ordersBOMIncompleteSummary()
        {
            this.loading = true;
            await axios.post(`/dashboard/order-bom-incomplete`,{units:Object.values(this.units).map(item => item.hr_unit_id)})
                .then((response) => {
                    this.loading = false;
                    this.pageLoader = false;
                    this.unit_bom_orders = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },


        formatCurrency(value) {
            // Format the number as currency with a dollar sign
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
            }).format(value);
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        dateFormatMonth(date)
        {
            return moment(date).format('MMMM-YYYY');
        }
    },
};
</script>
<style scoped>

</style>

<template>
    <div v-if="result_data.master_data.length > 0">
        <div v-for="(master_data) in result_data.master_data">
            <div v-for="(order,i) in master_data"
                class="row-container iq-card iq-card-body mb-3 cut-to-ship-card"
            >
                <div class = "mb-2">
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Unit: </b>{{ order.unit }}</div>
                        <div class="col text-right"><b>Buyer: </b>{{ order.buyer }}</div>
                    </div>
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Style: </b>{{ order.stl_no }}</div>
                        <div class="col text-right"
                            @click="orderHistory(order)"
                        >
                        <b>Order No: </b>
                        <a class="text-success" data-toggle="tooltip" data-placement="top" title="Order Details" data-original-title="">
                            {{ order.order_no }}
                        </a>
                        </div>
                    </div>
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Order Qty: </b>{{ order.order_qty }}</div>
                        <div class="col text-right"><b>PI Cons: </b>{{ order.pi_consumption }}</div>
                    </div>
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>PI Qty: </b>{{ order.pi_qty }}</div>
                        <div class="col text-right"><b>Receive Qty: </b>{{ order.receive_qty }}</div>
                    </div>
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Issue Cons: </b>{{ order.issue_consumption }}</div>
                        <div class="col text-right"><b>Issue Qty: </b>{{ order.issue_qty }}</div>
                    </div>
                </div>
                <div v-for="(po,j) in order.po_list" 
                    :key="i+'_'+j"
                    class="row-container iq-card iq-card-body cut-to-ship-card"
                >
                    <div class="row m-0 p-0">
                        <div v-if="po.ref_pos" class="col text-left"><b>PO No: </b><span class = "text-yellow">{{ po.po_no }}</span></div>
                        <div v-else class="col text-left"><b>PO No: </b>{{ po.po_no }}</div>
                        <div class="col text-right"><b>Country: </b>{{ po.country  }}</div>
                    </div>
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Color: </b>{{ po.clr_name  }}</div>
                        <div class="col text-right"><b>F.Date: </b>{{ po.po_ex_fty }}</div>
                    </div>

                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>PO Qty: </b>{{ po.po_qty  }}</div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Cut</th>
                                    <th>Sew</th>
                                    <th>Wash</th>
                                    <th>Finish</th>
                                    <th>Pkg</th>
                                    <th>Ship</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><b>Qty</b></td>
                                    <td>{{ Math.abs(po.po_cutting) > 0 ? po.po_cutting : 0 }}</td>
                                    <td>{{ Math.abs(po.po_sewing) > 0 ? po.po_sewing : 0 }}</td>
                                    <td>{{ Math.abs(po.po_wash) > 0 ? po.po_wash : 0 }}</td>
                                    <td>{{ Math.abs(po.po_finishing) > 0 ? po.po_finishing : 0 }}</td>
                                    <td rowspan="2">{{ Math.abs(po.po_packing) > 0 ? po.po_packing : 0 }}</td>
                                    <td rowspan="2">{{ Math.abs(po.po_ship_qty) > 0 ? po.po_ship_qty : 0 }}</td>
                                </tr>
                                <tr>
                                    <td><b>WIP</b></td>
                                    <td>{{ Math.abs(po.cutting_wip) > 0 ? po.cutting_wip : 0 }}</td>
                                    <td>{{ Math.abs(po.sewing_wip) > 0 ? po.sewing_wip : 0 }}</td>
                                    <td>{{ Math.abs(po.wash_wip) > 0 ? po.wash_wip : 0 }}</td>
                                    <td>{{ Math.abs(po.finishing_wip) > 0 ? po.finishing_wip : 0 }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- <div class="row m-0 p-0">
                        <div class="col text-left"><b>Cutting: </b>{{ Math.abs(po.po_cutting) > 0 ? po.po_cutting : 0 }}</div>
                        <div class="col text-right"><b>Cutting WIP: </b>{{ Math.abs(po.cutting_wip) > 0 ? po.cutting_wip : 0 }}</div>
                    </div>
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Sewing: </b>{{ Math.abs(po.po_sewing) > 0 ? po.po_sewing : 0 }}</div>
                        <div class="col text-right"><b>Sewing WIP: </b>{{ Math.abs(po.sewing_wip) > 0 ? po.sewing_wip : 0 }}</div>
                    </div>
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Wash: </b>{{ Math.abs(po.po_wash) > 0 ? po.po_wash : 0 }}</div>
                        <div class="col text-right"><b>Wash WIP: </b>{{ Math.abs(po.wash_wip) > 0 ? po.wash_wip : 0 }}</div>
                    </div>
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Finishing: </b>{{ Math.abs(po.po_finishing) > 0 ? po.po_finishing : 0 }}</div>
                        <div class="col text-right"><b>Finishing WIP: </b>{{ Math.abs(po.finishing_wip) > 0 ? po.finishing_wip : 0 }}</div>
                    </div>

                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Packing: </b>{{ Math.abs(po.po_packing) > 0 ? po.po_packing : 0 }}</div>
                    </div>
                    <div class="row m-0 p-0">
                        <div class="col text-left"><b>Ship: </b>{{ Math.abs(po.po_ship_qty) > 0 ? po.po_ship_qty : 0 }}</div>
                        <div class="col text-right"><b>Country: </b>{{ po.country }}</div>
                    </div>  -->
                    
                </div>
            </div>
        </div>
    </div>
    <div v-else>
        <div>No Data</div>
    </div>
</template>

<script>
import moment from "moment";
export default {
    name: "filterProductionManagementMobileReport",
    components: {
        
    },
    data() {
        return {
            base_url: window.location.origin,
            
        };
    },
    props: ["result_data","orderHistory"],

    computed: {
        
    },

    methods: {
        
    },
    mounted() {

    },
};
</script>

<style scoped>
.row {
    display: flex;
    justify-content: space-between;
    line-height: 1.0rem;
}
.col {
    padding: 0;
    flex-grow: 1;
}
.cut-to-ship-card {
    box-shadow: 0px 0px 5px 0px rgba(0,0,0,0.2);
    border-radius: 10px;
}
.table td {
    text-align: center;
    font-size: smaller;
}
.table th {
    text-align: center;
    font-size: smaller;
}
</style>
<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> Quality Ensure Approval List</h3>
                <div class="card-tool">

                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>Challan No</th>
                                    <th>Challan Date</th>
                                    <th>Gate in Number</th>
                                    <th>Gate in Date</th>
                                    <th>Gate in Qty</th>
                                    <th>Approved Qty</th>
                                    <th>Approved By</th>
                                    <th>Approved Date</th>
                                    <th>Packing</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="9"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td class="text-center">
                                        <a :href="`/mcontrading/challan/${dt.id}?type=pdf`" target="_blank">{{ dt.challan_no }}</a>
                                    </td>
                                    <td class="text-center">{{ dt.challan_date }}</td>
                                    <td class="text-center">
                                        <a :href="`/mcontrading/challan/${dt.id}?type=gate-in`" target="_blank">{{ dt.gate_in_no }}</a>
                                    </td>
                                    <td class="text-center">{{ dt.gate_in_date }}</td>
                                    <td class="text-center">{{ getGateInQtyTotal(dt.challan_items) }}</td>
                                    <td class="text-center">{{ getQualityEnsureQtyTotal(dt.challan_items) }}</td>
                                    <td class="text-center">{{ dt.quality_ensure_by?.name }}</td>
                                    <td class="text-center">{{ dt.quality_ensure_date }} {{ dt.packing_status }}</td>
                                    <td class="text-center">
                                        <label v-if="parseFloat(dt.packing_status) === 1" class="text-success"><i class="fa fa-check"></i> Done</label>
                                        <a v-else :href="`/mcontrading/packing/${dt.id}?terms=mcon`" class="btn btn-sm btn-warning"> Packing </a>
                                    </td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                                    <th colspan="9"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</template> 
 
<script>
export default {
    name: "MConTradingChallanList",
    data() {
        return {
            dataLoading: false,
            modalDataLoading: false,
            rspData: [],
            import_master_data: {},
        }
    },
    props: ['attrs'],
    created() { 
        this.rspData = this.attrs.qry;
        console.log(this.rspData);
    },
    computed: {
        
    },
    methods: {
        getGateInQtyTotal(items) {
            if (!Array.isArray(items)) return 0;
            return items.reduce((sum, item) => {
                return sum + parseFloat(item.gate_in_qty || 0);
            }, 0);
        },
        getQualityEnsureQtyTotal(items) {
            if (!Array.isArray(items)) return 0;
            return items.reduce((sum, item) => {
                return sum + parseFloat(item.quality_ensure_qty || 0);
            }, 0);
        }
    },
    watch: {
        
    }
}
</script>
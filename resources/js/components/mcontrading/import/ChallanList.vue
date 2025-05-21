<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-list"></i> {{ attrs.req_type ? 'Gate in List' : 'Challan List' }}</h3>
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
                                    <template v-if="attrs.req_type == 'gate-in'">
                                        <th>Gate In Number</th>
                                        <th>Gate In</th>
                                        <th>Gate in Date</th>
                                        <th>Gate in By</th>
                                        <th></th>
                                    </template>
                                    <template v-else>
                                        <th>Transport Date</th>
                                        <th>Transport Agency</th>
                                        <th>Warehouse</th>
                                        <th>Driver Name</th>
                                        <th>Driver Mobile</th>
                                        <th>Lock Number</th>    
                                    </template>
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
                                    <template v-if="attrs.req_type == 'gate-in'">
                                        <td class="text-center">
                                            <a :href="`/mcontrading/challan/${dt.id}?type=gate-in`" target="_blank">{{ dt.gate_in_no }}</a>
                                        </td>
                                        <td class="text-center">{{ dt.gate_in_status == 1 ? 'Yes' : 'No' }}</td>
                                        <td class="text-center">{{ dt.gate_in_date }}</td>
                                        <td>{{ dt.gate_in_by?.name }}</td>
                                        <td class="text-center">
                                            <label v-if="parseFloat(dt.quality_ensure_status) === 1" class="badge badge-success">
                                                Quality Ensured
                                            </label>
                                            <a v-else :href="`/mcontrading/quality-ensure/${dt.id}`" class="btn btn-sm btn-warning">Quality Ensure</a>
                                        </td>
                                    </template>
                                    <template v-else>
                                        <td class="text-center">{{ dt.transport_date }}</td>
                                        <td>{{ dt.transport_name }}</td>
                                        <td>{{ dt.warehouse?.name }}, {{ dt.warehouse?.address }}</td>
                                        <td>{{ dt.driver_name }}</td>
                                        <td class="text-center">{{ dt.driver_mobile }}</td>
                                        <td class="text-center">{{ dt.lock_number }}</td>
                                    </template>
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
    },
    computed: {
        
    },
    methods: {
        
    },
    watch: {
        
    }
}
</script>
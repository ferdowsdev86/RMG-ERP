<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-unlock"></i> Gate In Entry</h3>
                <div class="card-tool">

                </div>
            </div>
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-lg-4">
                        <div class="input-group w-100">
                            <div class="input-group-prepend w-100">
                                <input type="text" class="form-control" v-model="search" placeholder="Challan No">
                                <div class="btn btn-primary ml-3" @click="challanSearch">
                                    <i class="fa fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>Item Name</th>
                                    <th>Invoice No</th>
                                    <th>Package</th>
                                    <th>UOM</th>
                                    <th>Value</th>
                                    <th>Supplier</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="7"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td class="text-center">{{ dt.btb_master?.lc_number }}</td>
                                    <td class="text-center">
                                        <a class="text-primary" @click="getInvoiceInfo(dt.id)">
                                            {{ dt.inv_no }}
                                        </a>                                        
                                    </td>
                                    <td>{{ dt.package }}</td>
                                    <td class="text-center">{{ dt.uom?.measurement_short_name }}</td>
                                    <td>{{ dt.fab_value }}</td>
                                    <td>{{ dt.mcon_supplier?.name }}</td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                                    <th colspan="7"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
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
    name: "MConTradingInvoiceList",
    data() {
        return {
            dataLoading: false,
            rspData: [],
            search: ""
        }
    },
    props: [],
    created() { 
        
    },
    computed: {
        
    },
    methods: {
        async challanSearch(id){
            this.dataLoading = true;
            await axios.get('/mcontrading/get-challan-info/'+id)
            .then((rsp) => {
                console.log(rsp);
                this.rspData = rsp.data;
                this.dataLoading = false;
            })
            .catch((err) => {
                console.log(err);
            });
        },
    },
    watch: {
        
    }
}
</script>
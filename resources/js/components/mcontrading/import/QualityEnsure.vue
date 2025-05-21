<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-unlock"></i> Quality Ensure </h3>
                <div class="card-tool">

                </div>
            </div>
            <div class="card-body">
                
                <div class="row mb-3">
                    <div class="col-lg-12">
                        <table class="table border-0">
                            <tr>
                                <td>
                                    <strong>Supplier Name:</strong><br>
                                    <strong>Email:</strong><br>
                                    <strong>Phone:</strong>
                                    <strong>Address:</strong>
                                </td>
                                <td>
                                    <strong>Gate in Date:</strong> {{ gateInData.gate_in_date }} <br>
                                    <strong>Gate in By:</strong> {{ gateInData.gate_in_by?.name }} <br>
                                    <strong>Gate in No:</strong> {{ gateInData.gate_in_no }}
                                </td>
                                <td>
                                    <strong>Challan No:</strong> {{ gateInData.challan_no }} <br>
                                    <strong>Challan Date:</strong> {{ gateInData.challan_date }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>Item Name</th>
                                    <th>UOM</th>
                                    <th>Challan Qty</th>
                                    <th width="150">Receive Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="6"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in challan_items" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{ dt.mcon_items?.name }}</td>
                                    <td class="text-center">{{ dt.uom?.measurement_short_name }}</td>
                                    <td class="text-center">{{ dt.challan_qty }}</td>
                                    <td>
                                        <input type="number" step="0.01" class="form-control text-center" v-model="dt.quality_ensure_qty">
                                    </td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && gateInData.challan_items.length == 0">
                                    <th colspan="6"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-lg-12 text-right">
                        <button type="button" class="btn btn-primary" @click="quality_ensure" :disabled="btnDisable">
                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                            <i v-else class="fa fa-save"></i> Submit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</template> 
 
<script>
export default {
    name: "MConTradingGateInEntry",
    data() {
        return {
            btnDisable: false,
            btnLoader: false,
            dataLoading: false,
            rspData: [],
            search: "",
            challan_items: [],
            gateInData: [],
        }
    },
    props: ['attrs'],
    created() { 
        this.gateInData = this.attrs.qry;
        this.challan_items = this.gateInData.challan_items;
    },
    computed: {
        
    },
    methods: {
        async quality_ensure(){
            console.log(this.gateInData.id, this.challan_items);
            this.btnDisable = this.btnLoader = true;
            axios.post('/mcontrading/quality-ensure-confirm', {
                challan_items: this.challan_items,
                challan_id: this.gateInData.id,
            })
            .then(rsp => {
                this.btnDisable = this.btnLoader = false;
                // $.notify(rsp.data.msg, rsp.data.err);
                this.challan_items = [];
                this.rspData.challan_items = [];
                this.search = "";
            })
            .catch(error => {
                this.btnDisable = this.btnLoader = false;
                $.notify(error, 'error');
                console.error(error);
            });
        }
    },
    watch: {
        
    }
}
</script>
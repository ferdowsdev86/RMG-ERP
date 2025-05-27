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
                <div class="row mb-3" v-if="parseFloat(this.rspData.gate_in_status) === 1">
                    <div class="col-lg-12">
                        <span class="text-green">This Challan already Gate In</span>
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
                                    <th width="150">Received Qty</th>
                                    <th width="150">Receive Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="6"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData.challan_items" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{ dt.mcon_items?.name }}</td>
                                    <td class="text-center">{{ dt.uom?.measurement_short_name }}</td>
                                    <td class="text-center">{{ dt.challan_qty }}</td>
                                    <td class="text-center">{{ dt.gate_in_qty }}</td>
                                    <td>
                                        <input v-if="dt.receive_qty > 0" type="number" step="0.01" class="form-control text-center" disabled v-model="dt.receive_qty">
                                    </td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && rspData.length == 0">
                                    <th colspan="6"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-3" v-if="submit_btn">
                    <div class="col-lg-12 text-right">
                        <button type="button" class="btn btn-primary" @click="gate_in" :disabled="btnDisable">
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
            submit_btn: false,
            btnLoader: false,
            dataLoading: false,
            rspData: [],
            search: "",
            challan_items: [],
        }
    },
    props: [],
    created() { 
        
    },
    computed: {
        
    },
    methods: {
        async gate_in(){
            console.log(this.challan_items);
            this.btnDisable = this.btnLoader = true;
            axios.post('/mcontrading/gate-in-store', {
                challan_items: this.challan_items,
                challan_id: this.rspData.id,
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
        },
        async challanSearch(){
            this.dataLoading = true;
            this.rspData = [];
            await axios.get('/mcontrading/challan/'+this.search+'?type=search')
            .then((rsp) => {
                console.log(rsp);
                this.rspData = rsp.data;
                this.challan_items = rsp.data.challan_items.map(item => {
                    // console.log();
                    let rem_qty = parseFloat(item.challan_qty ?? 0) - parseFloat(item.gate_in_qty ?? 0 );
                    item.receive_qty = rem_qty > 0 ? rem_qty : '';
                    return item;
                });
                
                if(parseFloat(this.challan_items.length) > 0){
                    this.submit_btn = true;
                }

                if(parseFloat(this.rspData.gate_in_status) === 1){
                    this.submit_btn = false;
                }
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
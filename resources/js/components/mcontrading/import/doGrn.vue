<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-unlock"></i> GRN </h3>
                <div class="card-tool">

                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <!-- <div class="col-lg-3">
                        <label>Challan File</label><br>
                        <input type="file" @change="handleFileUpload">
                    </div> -->
                    <!-- <div class="col-lg-3">
                        <v-select :options="warehouses" v-model="gateInData.grn_warehouse_id" label="name" placeholder="Warehouse"></v-select>
                    </div> -->
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>Item Name</th>
                                    <th>Packing Qty</th>
                                    <th>UOM</th>
                                    <th>Piece</th>
                                    <!-- <th>Unit Price</th>
                                    <th>Total Price</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center text-warning" v-if="dataLoading">
                                    <th colspan="5"> <i class="fa fa-spin fa-spinner"></i> Loading... </th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{ dt.item_name }}</td>
                                    <td class="text-center">{{ dt.packing_qty }}</td>
                                    <td class="text-center">{{ uoms[dt.packing_uom]?.unit_name }}</td>
                                    <td class="text-center">{{ dt.barcode_copy }}</td>
                                    <!-- <td class="text-right">{{ dt.unit_price }}</td>
                                    <td class="text-right">{{ dt.total_price }}</td> -->
                                </tr>
                                <tr class="text-center text-danger" v-if="!dataLoading && parseFloat(rspData.length) === 0">
                                    <th colspan="5">No Record Found!</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-3" v-if="parseFloat(rspData.length) > 0">
                    <div class="col-lg-12 text-right">
                        <button type="button" class="btn btn-primary" @click="grn_confirm" :disabled="btnDisable">
                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                            <i v-else class="fa fa-save"></i> Confirm GRN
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
            dataLoading: true,
            rspData: [],
        }
    },
    props: ['attrs'],
    created() { 
        this.dataLoading = false;
        this.rspData = this.attrs.qry;
        console.log(this.rspData);
        this.uoms = this.attrs.uoms;
    },
    computed: {
        
    },
    methods: {
        handleFileUpload(event) {
            // const file = event.target.files[0];
            // this.rspData.challan_file = file;
        },
        async grn_confirm(){
            this.btnDisable = this.btnLoader = true;
            axios.post('/mcontrading/grn-confirm', {
                grn_items: this.rspData,
                challan_id: this.attrs.challan_id
            })
            .then(rsp => {
                this.btnDisable = this.btnLoader = false;
                // $.notify(rsp.data.msg, rsp.data.err);
                this.rspData = [];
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
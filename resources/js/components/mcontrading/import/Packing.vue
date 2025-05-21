<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-barcode"></i> Packing </h3>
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
                                    <th>Item Name</th>                                    
                                    <th>Approved Qty</th>
                                    <th>UOM</th>
                                    <th>Packing Qty</th>
                                    <th>Paking Unit</th>
                                    <th>Barcode Copy</th>
                                    <th>Total Qty</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="6"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in challan_items" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{ dt.mcon_items?.name }}</td>                                    
                                    <td class="text-center">{{ dt.quality_ensure_qty }}</td>
                                    <td class="text-center">{{ dt.uom?.measurement_short_name }}</td>
                                    <td>
                                        <input type="number" step="0.01" class="form-control text-center" placeholder="Packing Qty" v-model="dt.packing_qty" @input="total_qty(dt)">
                                    </td>
                                    <td>
                                        <v-select :options="uoms" v-model="dt.packing_unit_id" :reduce="(i) => i.id" label="measurement_short_name" @input="total_qty(dt)"></v-select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control text-center" placeholder="Barcode Qty" v-model="dt.barcode_copy" @input="total_qty(dt)">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control text-center" placeholder="Total Qty" v-model="dt.total_qty" disabled>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-success" @click="save(dt)">Save</button>
                                    </td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && gateInData.challan_items.length == 0">
                                    <th colspan="6"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- <div class="row mt-3">
                    <div class="col-lg-12 text-right">
                        <button type="button" class="btn btn-primary" @click="quality_ensure" :disabled="btnDisable">
                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                            <i v-else class="fa fa-save"></i> Submit
                        </button>
                    </div>
                </div> -->

                <div class="row" v-if="parseFloat(barcode_items.length) > 0">
                    <div class="col-lg-12">
                        <h3 class="text-center">Barcode Generate</h3>
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>Item Name</th>
                                    <th>Qty</th>
                                    <th>Barcode Copy</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="6"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in barcode_items" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{ dt.name }}</td>                                    
                                    <td class="text-center">{{ dt.qty }}</td>
                                    <td class="text-center">{{ dt.barcode_copy }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-success" @click="generate(dt)">Barcode Generate</button>
                                    </td>
                                </tr>
                                <tr class="text-center text-danger" v-if="dataLoading == false && barcode_items.length == 0">
                                    <th colspan="6"><i class="fa fa-times"></i> No Record Found! <i class="fa fa-times"></i></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel" id="printView">
            <div class="panel-body">
                <div v-for="code in itemCode">
                    <template v-for="n in parseInt(noOfCopy)">
                        <div class="text-center font-weight-bold" style="width: 288px">{{ code.name }}<br>Qty: {{ code.qty }}</div>
                        <barcode :value="code.code" tag="svg"></barcode>
                    </template>
                </div>
            </div>
            <!-- panel body  -->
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

            item: [],
            barcodeGenerate: "1",
            noOfCopy: "",
            itemCode: "",
            itemName: "",
            uoms: [],
            uom_name: "",
            barcode_items: []
        }
    },
    props: ['attrs'],
    created() { 
        this.gateInData = this.attrs.qry;
        this.challan_items = this.gateInData.challan_items;
        this.uoms = this.attrs.uoms;
    },
    computed: {
        
    },
    methods: {
        total_qty(row){
            const total = 0;
            this.getUomName(row.packing_unit_id);
            row.total_qty = (row.packing_qty * row.barcode_copy) + this.uom_name;
            // console.log(row.total_qty);
        },
        generate(row) {
            this.itemCode = [{name: row.name, code: row.sku, qty: row.qty}];
            this.noOfCopy = row.barcode_copy ?? this.barcodeGenerate;
        },

        getUomName(id) {
            this.uoms.forEach(u => {
                if(u.id == id){
                    this.uom_name = u.measurement_short_name;
                }
            });
        },

        async save(row){
            // console.log(this.gateInData.id, this.challan_items);
            // this.btnDisable = this.btnLoader = true;
            axios.post('/mcontrading/packing-save', {
                items: row
            })
            .then(rsp => {
                console.log(rsp);
                let rsp_dt = rsp.data.data;
                // this.btnDisable = this.btnLoader = false;
                // $.notify(rsp.data.msg, rsp.data.err);

                row.packing_qty = "";
                row.packing_unit_id = "";
                row.barcode_copy = "";
                row.total_qty = "";

                this.getUomName(rsp_dt.packing_uom)
                console.log(rsp_dt.packing_uom);

                this.barcode_items.push({
                    'name': rsp_dt.challan_info?.mcon_items?.name,
                    'sku': rsp_dt.challan_info?.mcon_items?.sku,
                    'qty': rsp_dt.packing_qty+this.uom_name,
                    'barcode_copy': rsp_dt.barcode_copy
                });
            })
            .catch(error => {
                // this.btnDisable = this.btnLoader = false;
                $.notify(error, 'error');
                console.error(error);
            });
        }
    },
    watch: {
        
    }
}
</script>
<template>
    <div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="fa fa-barcode"></i> Labeling </h3>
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
                                    <th>Packing Qty/UOM</th>
                                    <th>Barcode Copy</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="6"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in rspData" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td>{{ dt.name }}</td>                                    
                                    <td class="text-center">{{ dt.packing_qty }}</td>
                                    <td class="text-center">{{ dt.barcode_copy }}</td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-success" @click="generate(dt)">Barcode Generate</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" tabindex="-1" role="dialog" :class="{ show: barcodeModal }"
      :style="{ display: barcodeModal ? 'block' : 'none' }">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Barcode List</h5>
                        <button type="button" class="btn btn-sm btn-primary hidden-print pull-right" @click="printReport()"
                        data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report"
                        style="font-size: 14px;margin-left: 10px;margin-right: 50px;position:absolute; right:0;">
                            <i class="las la-print"></i>
                        </button>
                        <button type="button" class="close" @click="barcodeModal = false">
                        <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="height: 700px; overflow-y: scroll;" id="printArea">
                        <div v-for="code in itemCode">
                            <template v-for="n in parseInt(noOfCopy)">
                                <div class="text-center font-weight-bold" style="width: 200px">{{ code.name }}<br>Qty: {{ code.qty }}</div>
                                <barcode :value="code.code[n-1]" tag="svg"></barcode>
                            </template>
                        </div>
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
            barcodeModal: false,
            btnDisable: false,
            btnLoader: false,
            dataLoading: false,
            rspData: [],
            search: "",
            challan_items: [],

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
        this.rspData = this.attrs.qry;
        console.log(this.rspData);
        // console.log(this.challan_items);
        this.uoms = this.attrs.uoms;
    },
    computed: {
        
    },
    methods: {
        generate(item) {
            console.log(item);
            this.barcodeModal = true;
            this.getUomName(item.packing_uom);
            this.itemCode = [{name: item.name, code: item.barcodes, qty: item.packing_qty+this.uom_name}];
            this.noOfCopy = item.barcode_copy ?? this.barcodeGenerate;
        },
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/production/bundle_slip2.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        getUomName(id) {
            this.uoms.forEach(u => {
                if(u.id == id){
                    this.uom_name = u.measurement_short_name;
                    return this.uom_name;
                }
            });
        },
    }
}
</script>
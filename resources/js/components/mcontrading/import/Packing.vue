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
                        <table class="table table-bordered table-sm mb-0">
                            <thead>
                                <tr class="bg-primary text-center">
                                    <th>Sl</th>
                                    <th>Item Name</th>                                    
                                    <th>Approved Qty/UOM</th>
                                    <th>Weight Qty/UOM</th>
                                    <th>Packing Qty</th>
                                    <!-- <th>Paking Unit</th> -->
                                    <th>Barcode Copy</th>
                                    <th>Total Qty</th>
                                    <!-- <th></th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-if="dataLoading">
                                    <th colspan="6"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</th>
                                </tr>
                                <tr v-for="(dt, k) in challan_items" :key="k">
                                    <td class="text-center">{{  k+1 }}</td>
                                    <td @click="itemDetails(dt,k)" class="text-primary" style="cursor: pointer;">{{ dt.mcon_items?.name }}</td>                                    
                                    <td class="text-center">{{ dt.quality_ensure_qty }}</td>
                                    <td class="text-center">{{ dt.uom?.measurement_short_name }}</td>
                                    <td class="text-center">
                                        {{ dt.packing_qty }}
                                        <!-- <input type="number" step="0.01" class="form-control text-center" placeholder="Packing Qty" v-model="dt.packing_qty" @input="total_qty(dt)"> -->
                                    </td>
                                    <!-- <td>
                                        <v-select :options="uoms" v-model="dt.packing_unit_id" :reduce="(i) => i.id" label="measurement_short_name" @input="total_qty(dt)"></v-select>
                                    </td> -->
                                    <td class="text-center">
                                        {{ dt.barcode_copy }}
                                        <!-- <input type="text" class="form-control text-center" placeholder="Barcode Qty" v-model="dt.barcode_copy" @input="total_qty(dt)"> -->
                                    </td>
                                    <td class="text-center">
                                        {{ parseFloat(dt.total_qty) > 0 ? dt.total_qty :  dt?.challan_item_childs.reduce((total, item) => parseFloat(total) + parseFloat(item.packing_qty || 0), 0) }}
                                        <!-- <input type="text" class="form-control text-center" placeholder="Total Qty" v-model="dt.total_qty" disabled> -->
                                    </td>
                                    <!-- <td class="text-center">
                                        <button class="btn btn-sm btn-success" @click="save(dt)">Save</button>
                                    </td> -->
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
                                    <th>Copy</th>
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
                        <div class="text-center font-weight-bold" style="width: 200px">{{ code.name }}<br>Qty: {{ code.qty }}</div>
                        <barcode :value="code.code" tag="svg"></barcode>
                    </template>
                </div>
            </div>
        </div>

        <div class="modal fade show" v-if="itemModal" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: block;">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myModalLabel">{{ itemModalData?.mcon_items?.name }} : Approved Qty {{ itemModalData.quality_ensure_qty }}{{ itemModalData?.uom?.measurement_short_name }}</h5>
                        <button type="button" class="btn btn-xs btn-danger" @click="itemModal=false">
                            <i class="fa fa-times-circle"></i>
                        </button>
                    </div>
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <table class="table table-sm table-bordered" style="width:100%;">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Packing Qty</th>
                                            <th>Packing Unit</th>
                                            <th>Barcode Copy</th>
                                            <th>Total Qty</th>
                                            <th><i class="fa fa-trash"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="tableLoading">
                                            <tr>
                                                <td colspan="5" class="text-center"><i class="fa fa-spin fa-spinner"></i> Data Loading. Please wait...</td>
                                            </tr>
                                        </template>
                                        <template v-else>

                                        
                                        <tr v-for="(item, index) in itemModalData.items" :key="index">
                                            <td class="text-center">
                                                <input type="text" :disabled="!item.serial_no ? false : true"  class="form-control text-center" :id="`packing_qty_${index}`" placeholder="Packing Qty" v-model="item.packing_qty" @input="total_row_qty(item)">
                                            </td>
                                            <td class="text-center">
                                                <v-select :options="uoms"  :disabled="!item.serial_no ? false : true" v-model="item.packing_uom" :reduce="(i) => i.id" label="measurement_short_name"></v-select>
                                            </td>
                                            <td class="text-center">
                                                <input type="text"  :disabled="!item.serial_no ? false : true" :id="`barcode_copy_${index}`" class="form-control text-center" placeholder="Barcode Copy" v-model="item.barcode_copy" @input="total_row_qty(item)">
                                            </td>
                                            <td class="text-center">{{ item.total_qty }}</td>
                                            <td class="text-center">
                                                <button type="button" v-if="!item.serial_no" class="btn btn-sm btn-danger text-white" @click="remove(index)"><i class="fa fa-minus-circle"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><button type="button" class="btn btn-sm btn-success text-white" @click="addMore()"><i class="fa fa-plus-circle"></i></button></td>
                                            <td colspan="2" class="text-right"><b>Total</b></td>
                                            <td class="text-center"><b>{{ totalQty() }}</b></td>
                                            <td></td>
                                        </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-12 text-right">
                                <button type="button" class="btn btn-danger btn-sm" @click="itemModal=false"><i class="fa fa-times-circle"></i>Close</button>
                                <button type="button" class="btn btn-primary btn-sm" :disabled="btnDisable" @click="save()"><i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i>Save</button>
                            </div>
                        </div>
                    </div>
                
                </div>
            </div>
            </div>
    </div> 
</template> 
 
<script>
import { parse } from 'dotenv';
export default {
    name: "MConTradingGateInEntry",
    data() {
        return {
            btnDisable: false,
            btnLoader: false,
            dataLoading: false,
            itemModal:false,
            itemModalData: {},
            itemIndex:null,
            tableLoading: false,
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
        totalQty()
        {
            return this.itemModalData.items.reduce((total,{total_qty}) => parseFloat(total) + parseFloat(total_qty||0), 0);
        },
        total_row_qty(row) {
            if (row.packing_qty && row.barcode_copy) {
                row.total_qty = parseFloat(row.packing_qty||0) * parseInt(row.barcode_copy||0);
            } else {
                row.total_qty = "";
            }
        },
        remove(index) {
            this.itemModalData.items.splice(index, 1);
        },
        addMore() {
            this.itemModalData.items.push({
                packing_qty: null,
                packing_uom: this.challan_items[this.itemIndex].packing_unit_id,
                barcode_copy: null,
                serial_no: null,
                total_qty: null,
                challan_items_id: this.challan_items[this.itemIndex].id,
            });
        },
        async itemDetails(row, index) {
            this.itemModal = true;
            this.itemIndex = index;
            this.itemModalData = {...row,items:[]};
            this.tableLoading = true;
            axios.get(`/mcontrading/package-data/${row.id}`)
            .then((response) => {
                this.tableLoading = false;
                this.itemModalData.items = response.data;
            })
            .catch((error) => {
                console.log(error);
            });
        },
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

        async save(){
            if(this.btnDisable) return;
            if(this.itemModalData.items.length == 0) {
                $.notify("Please add packing items", 'error');
                return;
            }
            if(this.itemModalData.items.some(item => !item.packing_qty || !item.barcode_copy)) {
                $.notify("Packing Qty and Barcode Copy are required for all items", 'error');
                return;
            }
            if(this.itemModalData.items.some(item => item.packing_qty <= 0 || item.barcode_copy <= 0)) {
                $.notify("Packing Qty and Barcode Copy must be greater than zero", 'error');
                return;
            }
            if(this.itemModalData.items.some(item => !item.packing_uom)) {
                $.notify("Packing Unit is required for all items", 'error');
                return;
            }
            if(this.itemModalData.items.filter(item => !item.serial_no).length == 0) {
                $.notify("Please add new packing qty", 'error');
                return;
            }
            const total_qty = this.totalQty();
            if(parseFloat(total_qty) <= 0) {
                $.notify("Total Qty must be greater than zero", 'error');
                return;
            }
            
            if(parseFloat(total_qty) > parseFloat(this.challan_items[this.itemIndex].quality_ensure_qty)) {
                $.notify("Total qty must be less than or equal to approved qty", 'error');
                return;
            }


            this.btnDisable = this.btnLoader = true;
            axios.post('/mcontrading/packing-save', this.itemModalData)
            .then(rsp => {
                this.btnDisable = this.btnLoader = false;
                $.notify(rsp.data.message, rsp.data.status);
                if(rsp.data.status == "success") {
                    this.challan_items[this.itemIndex].packing_qty = this.itemModalData.items.reduce((total, item) => parseFloat(total) + parseFloat(item.packing_qty || 0), 0);
                    this.challan_items[this.itemIndex].barcode_copy = this.itemModalData.items.reduce((total, item) => parseFloat(total) + parseFloat(item.barcode_copy || 0), 0);
                    this.challan_items[this.itemIndex].total_qty = this.itemModalData.items.reduce((total, item) => parseFloat(total) + parseFloat(item.total_qty || 0), 0);
                    this.itemModal = false;
                    this.itemModalData = {};
                    this.itemIndex = null;

                } else {
                    $.notify(rsp.data.message, 'error');
                }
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
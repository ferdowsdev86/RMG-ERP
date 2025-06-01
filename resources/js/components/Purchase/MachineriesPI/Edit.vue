<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-heading"><b>Machinery PI</b></div>
            <div class="panel-body">
                <div class="item_section">
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                                    <template slot="option.hr_unit_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.hr_unit_short_name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                                <label for="unit">Unit </label>
                            </div>
                        </div>
                        <div class='col-sm-4'>
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select v-model="fields.supplier_id" :options="attributes.supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" >
                                    <template slot="option.sup_id" slot-scope="option">
                                      <div style="display: flex; align-items: baseline">
                                        <p>{{ option.sup_name }}</p>
                                      </div>
                                    </template>
                                </v-select>
                                <label for="supplier"> Supplier </label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.pi_category" :options="pi_categories"
                                    placeholder="Choose PI Category..." id="pi-category"> </v-select>
                                <label for="pi-category">PI Category </label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.ship_mode" :options="attributes.ship_modes"
                                    label="shipping_mode_name"
                                    :reduce="shipping_mode_name=>shipping_mode_name.id"
                                    placeholder="Choose shipping mode..." id="ship-mode">
                                    <template slot="option.id" slot-scope="option">
                                        <div style="display: flex; align-items: baseline;">
                                            <p>{{ option.shipping_mode_name }}</p>
                                        </div>
                                    </template>
                                </v-select>
                                <label for="ship-mode">Ship Mode </label>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <input type="text" class="form-control" id="pi-no"
                                    placeholder="Enter PI Number..." v-model="fields.pi_no" required
                                    autocomplete="off" />
                                <label for="pi-no">PI No.</label>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required">
                                <input type="date" class="form-control" id="piDate" placeholder="PI Date"
                                    v-model="fields.pi_date" required />
                                <label for="piDate">PI Date</label>
                            </div>
                        </div>

                        <div class="col-xs-12 col-sm-2">
                            <div  class="form-group has-float-label has-required">
                                <v-select id="sales_contract" class="select-data" v-model="fields.tt_foc_type" :options="tt_types"
                                    label="name" :reduce="(type) => type.value" placeholder="Choose PI Type..."></v-select>

                                <label for="sales_contract">PI Type</label>
                            </div>
                        </div>
                    </div>
                    <table class="table table-bordered table-hover table-fixed table-head item-table-head">
                        <thead>
                            <tr>
                                <th style="vertical-align: middle;" width="2%"> </th>
                                <!-- <th v-if="fields.pi_type === 1" style="vertical-align: middle;" width="16%">Order/PO</th> -->
                                <th style="vertical-align: middle;" width="15%">Item</th>
                                <th style="vertical-align: middle;" width="8%">Item Description</th>
                                <th style="vertical-align: middle;" width="8%">UOM</th>
                                <th style="vertical-align: middle;" width="10%">Unit Price</th>
                                <!-- <th style="vertical-align: middle;" width="8%">Garment Qty</th> -->
                                <th style="vertical-align: middle;" width="8%">PI Qty</th>
                                <th style="vertical-align: middle;" width="8%">Total Value</th>
                                <th style="vertical-align: middle;" width="8%">HS Code</th>
                            </tr>
                        </thead>

                        <tbody class="xyz-body">
                            <tr v-for="(item, k) in items" :key="k" class="text-center active">
                                <td><button class="btn btn-xs btn-outline-danger" @click="removeRow(k, item)"><i class="ace-icon fa fa-trash"></i></button></td>

                                <!-- <td v-if="fields.pi_type === 1">
                                    <vue-autosuggest
                                        v-model="item.order_po"
                                        :suggestions="filteredOptionsItem"
                                        @focus="itemFocus(k)"
                                        @input="onInputChange(item, k)"
                                        @selected="getItemSelected"
                                        :get-suggestion-value="getItemValue"
                                        :input-props="{id:'autosuggest__input', placeholder:'Order/PO', class:'form-control', autofocus:'autofocus'}">
                                        <div slot-scope="{suggestion}" style="display: flex; align-items: center;">
                                          <div style="{ display: 'flex', color: 'navyblue'}">{{suggestion.item.order_po}}</div>
                                        </div>
                                    </vue-autosuggest>
                                </td> -->

                                <td>
                                    <v-select v-model="item.item_id" :options="otherItems" label="item_name" :reduce="(item) => item.mr_cat_item_id" @input="itemChoose(item,k)" placeholder="Choose item..."
                                    ></v-select>
                                </td>
                                <td>
                                    <input type="text" class="form-control" v-model="item.additional_item">
                                </td>
                                <td>
                                    <!-- <select v-model="item.uom_id" class="form-control">
                                        <option value="">Please Select</option>
                                        <option v-for="u in attributes.uom" v-bind:value="u.id">{{ u.measurement_name }}</option>
                                    </select> -->
                                    <v-select v-model="item.uom_id" :options="attributes.uom" label="measurement_name" :reduce="measurement_name=>measurement_name.id" placeholder="Choose..." >
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.measurement_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                </td>

                                <td><input type="number" class="form-control text-right" v-model="item.price" @input="rowCalculation(item)"></td>
                                <!-- <td><input type="number" class="form-control" v-model="item.garments_qty" ></td> -->
                                <td><input type="number" class="form-control text-center" v-model="item.qty" @input="rowCalculation(item)"></td>
                                <td><input type="number" class="form-control text-right" v-model="item.value" @input="onChangeValue(item)"></td>
                                <td><input type="text" class="form-control" v-model="item.hs_code"></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="text-center"><button class="btn btn-xs btn-outline-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button></td>
                                <td colspan="4" class="text-right"><b>Total</b></td>
                                <td class="text-center"><b>{{fields.total_qty}}</b></td>
                                <td class="text-right"><b>{{fields.total_value}}</b></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>

                </div>
            </div>
            <div class="panel">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-xs-12 col-sm-6 pr0">
                            <div class="form-group has-float-label mb-0">
                                <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                <label for="remarks">Remarks</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-6 pr0">
                            <div class="submit-invoice invoice-save-btn pull-right">
                                <button type="button" class="btn btn-md btn-outline-success" @click="savePi" :disabled="btnDisable"> Update <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i><i v-else class="fa fa-save"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
         <!-- modal Order open -->
        <div class="modal fade apps-modal" id="requisitionModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 75%;left: 12%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Order Search </h4>
                        <hr>
                        <div class="item_section ">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" class="form-control" v-model="style_no">
                                        <label for="item">Style</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group has-float-label">
                                        <input type="date" class="form-control" v-model="ex_factory">
                                        <label for="size">Ex-factory</label>
                                    </div>
                                </div>
                                <div class="col">
                                    <button type="button" class="btn btn-outline-success" @click="searchOrder"> <i class="fa fa-search"></i> Search &nbsp; </button>
                                </div>
                            </div>
                            <div class="over_making">
                                <table class="table table-bordered table-hover table-fixed table-head table-quick " id="itemList">
                                    <thead>
                                        <tr class="text-center active">

                                            <th width="15" class="vertical-align">SL</th>
                                            <th width="150" class="vertical-align">Order No </th>
                                            <th width="120" class="vertical-align">Qty</th>

                                            <th width="100" class="vertical-align">Ex-factory </th>
                                            <th width="100" class="vertical-align">FOB </th>
                                        </tr>
                                    </thead>

                                    <tbody class="">
                                        <tr v-for="(item, k) in itemHistory" :key="k" class="text-center active">
                                            <td>{{k+1}}</td>
                                            <td>
                                                <p>{{ item.order_code }}</p>
                                            </td>

                                            <td>
                                                <p>{{ item.order_qty }}</p>
                                            </td>
                                            <td>{{ item.order_delivery_date }}</td>
                                            <td>{{ item.fob }}</td>

                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import moment from 'moment'

export default {
    name: "MachineriesPIEdit",
    components: {

    },
    props:['attributes'],
    data() {
        return {
            btnDisable:false,
            btnLoader:false,
            url: window.location.origin,
            style_no: '',
            ex_factory: '',
            attachments: '',
            fields: {
                pi_type: 3,
                unit_id: '',
                supplier_id: '',
                buyer_id: '',
                pi_no: '',
                remarks: '',
                pi_date: '',
                pi_category: 'Local',
                ship_mode: '2',
                total_value: '0',
                total_qty: '0',
                tt_foc_type:null
            },
            pi_categories: ['Foreign', 'Local'],
            tt_types:[{name:'Regular',value:0},{name:'TT',value:1},{name:'RTGS',value:3}],
            items:[],
            getItems:[],
            otherItems:[],
            bomItems:[],
            getStyle:[],
            getBomItems:[],
            itemHistory:[],
            emptyItem: {
                id:'',
                order_po: '',
                order_id: '',
                item_id: '',
                cat_id:'',
                bom_id: '',
                uom_id: "",
                additional_item: "",
                price:"",
                qty:null,
                garments_qty:null,
                price:null,
                value:null,
                hs_code:null
            },
        }
    },

    computed:{
        filteredOptionsItem() {
          return [
            {
              data: this.getItems.filter(option => {
                return option.order_po.toLowerCase();
              })
            }
          ];
        },
        filteredOptionsStyle() {
          return [
            {
              data: this.getStyle.filter(option => {
                return option.stl_no.toLowerCase();
              })
            }
          ];
        }
    },
    created() {
        const pi = this.attributes.pi;
        this.fields = {
            id:pi.id,
            pi_type: 3,
            unit_id: parseInt(pi.unit_id),
            supplier_id: pi.mr_supplier_sup_id,
            buyer_id: '',
            pi_no: pi.pi_no,
            remarks: pi.remarks,
            pi_date: pi.pi_date,
            pi_category: pi.pi_category,
            ship_mode: pi.ship_mode,
            total_value: pi.total_pi_value,
            total_qty: pi.total_pi_qty,
            tt_foc_type: parseInt(pi.tt_foc_type)
        };
        let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
        if(pi.pi_details.length > 0){
            pi.pi_details.forEach(item => {
                this.items.push({
                    id: item.id,
                    order_po: null,
                    order_id: null,
                    item_id: item.mr_cat_item_id,
                    cat_id: item.mr_cat_item_mcat_id,
                    bom_id: null,
                    uom_id: item.uom,
                    additional_item: item.additional_item,
                    price: item.pi_unit_price,
                    qty: item.pi_qty,
                    garments_qty: 0,
                    value: item.pi_value,
                    hs_code: item.hs_code
                });
            });
        }else{
            this.items.push(emptyItem);
        }
        this.otherItems = this.attributes.machine_items;
    },
    methods:{
        addRow(){
            let k = this.items.length-1;
            let itemLength = this.items.length;
            let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
            this.items.push(emptyItem)
        },
        onInputChange(item) {
            let code = item.order_po;
            if(code !== null && code.length > 3){
               axios.get(this.url+'/merch/search-order-po-autocomplete', {
                    params: {code: code}
                })
                .then(response => {
                    if(response.data.type === 'success'){
                        this.getItems = response.data.value;
                        // console.log(response.data.value)
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
            }

        },
        searchOrder() {
           axios.get(this.url+'/merch/style-ex-factory-wise-search', {
                params: {style_no: this.style_no, ex_factory: this.ex_factory}
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.itemHistory = response.data.value;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })


        },
        fileChange(e) {
            this.attachments = e.target.files[0];
        },
        itemChoose(item,index){
            if (this.items.length > 0) {
                const bomIds = this.items
                    .filter((_, idx) => idx !== index)
                    .map(i => i.item_id)
                    .filter(Boolean);

                if (bomIds.includes(item.item_id)) {
                    $.notify('Item already exists!', 'error');
                    item.item_id = null;
                    return;
                }
            }

            item.cat_id = this.otherItems.find(i => i.mr_cat_item_id === item.item_id)?.item_cat_id;
        },
        getSuggestionValue(suggestion) {
            this.fields.sup_name = suggestion.item.sup_name;
            this.fields.supplier_id = suggestion.item.id;
            return suggestion.item.sup_name;
        },
        getItemValue(suggestion) {
            let k = this.selectedKey;
            this.items[k] = suggestion.item;
            this.addRow();
            return suggestion.item.order_po;

        },
        getItemSelected(suggestion, k) {
            // console.log(suggestion, k)
        },
        onSelected(data) {

        },
        itemFocus(k){
            this.selectedKey = k;
        },
        removeRow(k, bom) {
            if (this.items.length !== 1) {
                this.items.splice(k, 1);
            }
        },
        onChangeValue(item){
            item.price = parseFloat(item.value) > 0 && parseFloat(item.qty) > 0 ? parseFloat(item.value) / parseFloat(item.qty) : 0;
            this.totalCalculation();
        },
        rowCalculation(itemBom){
            itemBom.value = parseFloat((itemBom.qty||0)*(itemBom.price||0)).toFixed(2);
            this.totalCalculation();
        },
        totalCalculation(){
            this.fields.total_qty = this.items.reduce((acc, cur) => acc + parseInt(cur.qty||0), 0);
            this.fields.total_value = this.items.reduce((acc, cur) => acc + parseFloat(cur.value||0), 0).toFixed(2);
        },
        savePi(){
            if(this.btnDisable === true){
                return;
            }

            this.fields.items = this.items;
            let flag = 0;
            if(this.fields.items.length === 0){
                $.notify("Please add item!", 'error');
                flag = 1;
            }
            if(this.fields.pi_no === null || this.fields.pi_no === ''){
                $.notify("PI no required!", 'error');
                flag = 1;
            }
            if(this.fields.unit_id === null || this.fields.unit_id === ''){
                $.notify("Unit field required!", 'error');
                flag = 1;
            }

            if(this.fields.supplier_id === null || this.fields.supplier_id === ''){
                $.notify("Supplier field required!", 'error');
                flag = 1;
            }

            if(this.fields.tt_foc_type === null || this.fields.tt_foc_type === ''){
                $.notify("PI type is required!", 'error');
                flag = 1;
            }

            if(flag === 0){
                this.btnDisable = this.btnLoader = true;
                axios.put(this.url + '/pms/machineries-pi/'+this.fields.id, this.fields)
                .then(response => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type === 'success'){
                        window.location.href = this.url + '/pms/machineries-pi';
                    }
                });
            }
        },

    },
    mounted(){

    }
}
window.addEventListener('keydown', function(e) {
    if(e.code === 'F2'){
        $("#requisitionModal").modal('show');
    }
});
</script>
<style scoped>
    .over_making{
        height: calc(100vh - 305px);
        overflow: auto;
    }
    #pi-file{
        line-height: 20px;
    }
</style>

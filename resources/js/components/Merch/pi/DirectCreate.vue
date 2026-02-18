<template>
    <div>
        <div class="card card-info border-panel">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Direct PI</h4>
                <div class="card-tools">
                    <div class="input-group" v-if="attributes.req_u == 'mcon'">
                        <input placeholder="Booking ID" v-model="booking.search" class="form-control bg-white">
                        <div class="input-group-append">
                            <div class="input-group-text p-0">
                                <a type="button" @click="bookingSearch" class="btn btn-sm btn-primary"><i class="fa fa-search"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="item_section">
                    <div class="row">
                        <div class="col-sm-2">
                            <div class="form-group has-float-label has-required mb-0">
                                <v-select id="pi_type" class="select-data" v-model="fields.pi_type" :options="pi_types" label="name" :reduce="(type) => type.value" placeholder="Choose PI Type..." @input="changePiType"></v-select>
                                <label for="pi_type">PI Type </label>
                            </div>
                        </div>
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

                        <div class="col-xs-12 col-sm-3">
                            <div class="form-group has-float-label mb-0">
                                <input type="file" class="form-control" id="pi-file" placeholder="PI file" @change="fileChange"/>
                                <label for="pi-file">PI Upload</label>
                            </div>
                        </div>
                    </div>
                    <table class="table table-bordered table-hover table-fixed table-head item-table-head table-info">
                        <thead>
                            <tr>
                                <th style="vertical-align: middle;" width="2%"> <button class="btn btn-xs btn-outline-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button></th>
                                <th v-if="fields.pi_type === 1" style="vertical-align: middle;" width="16%">Order/PO</th>
                                <th style="vertical-align: middle;" width="15%">Item</th>
                                <th v-if="fields.pi_type != 5" style="vertical-align: middle;" width="8%">
                                    <p v-if="fields.pi_type === 1">
                                        Additional Item
                                    </p>
                                    <p v-else>Item Description</p>
                                </th>
                                <th style="vertical-align: middle;" width="8%">UOM</th>
                                <th style="vertical-align: middle;" width="10%">Unit Price</th>
                                <th v-if="fields.pi_type != 5" style="vertical-align: middle;" width="8%">Garment Qty</th>
                                <th style="vertical-align: middle;" width="8%">PI Qty</th>
                                <th style="vertical-align: middle;" width="8%">Total Value</th>
                                <th v-if="fields.pi_type != 5" style="vertical-align: middle;" width="8%">HS Code</th>
                            </tr>
                        </thead>

                        <tbody class="xyz-body">
                            <tr v-for="(item, k) in items" :key="k" class="text-center active">
                                <td><button class="btn btn-xs btn-outline-danger" @click="removeRow(k, item)"><i class="ace-icon fa fa-trash"></i></button></td>

                                <td v-if="fields.pi_type === 1">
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
                                </td>

                                <td>
                                    <v-select v-if="fields.pi_type === 1" v-model="item.item_bom" :options="item.bom" label="item_name" :reduce="(item_name) => item_name" @input="itemChoose(item)" placeholder="Choose item..."
                                    ></v-select>
                                    <v-select v-else v-model="item.item_bom" :options="otherItems" label="item_name" :reduce="(item_name) => item_name" @input="itemChoose(item)" placeholder="Choose item..."
                                    ></v-select>
                                </td>
                                <td v-if="fields.pi_type != 5">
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

                                <td><input type="number" class="form-control" v-model="item.price"></td>
                                <td v-if="fields.pi_type != 5"><input type="number" class="form-control" v-model="item.garments_qty" ></td>
                                <td><input type="number" class="form-control" v-model="item.qty" @input="onChangeQty(item)"></td>
                                <td><input type="number" class="form-control" v-model="item.value" @input="onChangeValue"></td>
                                <td v-if="fields.pi_type != 5"><input type="text" class="form-control" v-model="item.hs_code"></td>
                            </tr>
                        </tbody>
                    </table>

                    <template v-if="attributes.req_u == 'mcon'">
                        <a @click="getPendingBookingList" class="text-primary"><i class="fa fa-plus-circle"></i> Booking List</a>
                    </template>
                    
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
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label mb-0">
                                <input type="number" step="any" v-model="fields.total_qty" class="form-control cursor-pointer price-amount" readonly id="total_qty">
                                <label for="total_qty">Total Qty</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <div class="form-group has-float-label mb-0">
                                <input type="number" step="any" v-model="fields.total_value" class="form-control cursor-pointer price-amount" readonly id="total_value">
                                <label for="total_value">Total Value</label>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-2 pr0">
                            <div class="submit-invoice invoice-save-btn pull-right">
                                <button type="button" class="btn btn-outline-success" @click="savePi"><i class="fa fa-save"></i> Save <i class="fa fa-spinner fa-spin fa-fw text-white"></i></button>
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
    name: "Direct-PI-Create",
    components: {

    },
    props:['attributes'],
    data() {
        return {
            url: window.location.origin,
            style_no: '',
            ex_factory: '',
            attachments: '',
            fields: {
                pi_type: 1,
                unit_id: '',
                supplier_id: '',
                buyer_id: '',
                pi_no: '',
                remarks: '',
                pi_date: '',
                pi_category: 'Local',
                ship_mode: '2',
                total_value: '0',
                total_qty: '0'
            },
            pi_categories: ['Foreign', 'Local'],
            pi_types:[{name:'Direct PI',value:1},{name:'Chemical PI',value:2},{name:'Machinery PI',value:3},{name:'Others PI',value:4},{name:'MCon Trading PI',value:5}],
            items:[],
            getItems:[],
            otherItems:[],
            bomItems:[],
            getStyle:[],
            getBomItems:[],
            itemHistory:[],
            emptyItem: {
                order_po: "",
                order_id: "",
                item_id: "",
                bom_id: "",
                uom_id: "",
                additional_item: "",
                price:"",
                qty:"0",
                garments_qty:"0",
                price:"0",
                value:"0",
                hs_code:"0"
            },
            booking: {
                search: ''
            }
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
        this.fields.pi_date = this.attributes.date;
        let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
        this.items.push(emptyItem)
        if(this.attributes.req_u == 'mcon'){
            this.fields.pi_type = 5;
            this.changePiType();
        }
    },
    methods:{
        getPendingBookingList(){
            axios.get('/merch/booking/get-peinding-list')
            .then(rsp => {
                console.log(rsp);
                // if(rsp.data.type === 'success'){
                //     // console.log(rsp.data.data);
                //     rsp.data.data.forEach((row, index) => {
                //         // console.log(`Row ${index + 1}:`, row);
                //         console.log(row.item_id);
                //         this.items.push({
                //             order_po: '',
                //             order_id: '',
                //             item_id: row.item_id,
                //             bom_id: '',
                //             uom_id: row.uom_id,
                //             additional_item: "",
                //             price:"",
                //             qty: row.qty,
                //             garments_qty: row.qty,
                //             price:"0",
                //             value:"0",
                //             hs_code:"0"
                //         });
                //         console.log(this.items);
                //     });
                //     console.log(this.items);
                // }else{
                //     $.notify(rsp.data.msg, rsp.data.type);
                // }
            });
        },
        bookingSearch(){
            axios.get(this.url+'/merch/booking/search', {
                params: {terms: this.booking.search}
            })
            .then(rsp => {
                // console.log(rsp);
                if(rsp.data.type === 'success'){
                    // console.log(rsp.data.data);
                    rsp.data.data.forEach((row, index) => {
                        // console.log(`Row ${index + 1}:`, row);
                        // console.log(row.item_id);
                        this.items.push({
                            order_po: "",
                            order_id: "",
                            item_id: parseInt(row.item_id),
                            bom_id: parseInt(row.item_id),
                            uom_id: parseInt(row.uom_id),
                            additional_item: "",
                            price:"",
                            qty: row.qty,
                            garments_qty: row.qty,
                            price:"0",
                            value:"0",
                            hs_code:"0"
                        });
                        console.log(this.items);
                    });
                    console.log(this.items);
                }else{
                    $.notify(rsp.data.msg, rsp.data.type);
                }
            });
        },
        addRow(){
            let k = this.items.length-1;
            let itemLength = this.items.length;

            /*if (typeof this.items[k] !== 'undefined') {
                if(this.items[k].order_id === ''){
                    itemLength = 0
                    this.removeRow(k, this.items[k]);
                }
            }*/

            /*if(itemLength === 0 || (this.items[k] && this.items[k].order_id !== '')){
                let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
                this.items.push(emptyItem)
            }*/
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
        itemChoose(item){
            let item_bom = item.item_bom;

            if(item_bom !== null){
                const uom_id = this.otherItems.find(itm => Number(itm.mr_cat_item_id) === Number(item_bom.mr_cat_item_id))?.stock_uom_id;
                console.log(`uom: ${uom_id}`);
                
                item.uom_id = uom_id;
                item.price = item_bom.precost_unit_price??0;
                item.garments_qty = item_bom.garments_qty??0;
                item.qty = 0;
                item.value = 0;
                item.bom_id = item_bom.id??0;
                item.item_id = item_bom.mr_cat_item_id;
                item.supplier_id = item_bom.supplier_id??'';
                item.clr_id = item_bom.clr_id??'';
                item.art_id = item_bom.art_id??'';
                item.size = item_bom.size??'';
                item.item_cat_id = item_bom.item_cat_id;
                item.total_consumption = item_bom.total_consumption??0;
                item.hs_code = '';
            }
            this.getItems = [];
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
        onChangeValue(){
            let tValue = 0;
            $.each(this.items, function(i, item){
                if(parseFloat(item.value) > 0){
                    tValue += parseFloat(item.value);
                }
            });
            this.fields.total_value = parseFloat(tValue).toFixed(2);
        },
        onChangeQty(itemBom){
            let tQty = 0;
            let tValue = 0;
            if(itemBom.price !== null){
                if(parseFloat(itemBom.qty) > 0){
                    itemBom.value = parseFloat(itemBom.qty*itemBom.price).toFixed(2);
                }else{
                    itemBom.value = 0;
                }
            }
            $.each(this.items, function(i, item){
                if(parseFloat(item.qty) > 0){
                    tQty += parseFloat(item.qty);
                    tValue += parseFloat(item.value);
                }
            });
            this.fields.total_value = parseFloat(tValue).toFixed(2);
            this.fields.total_qty = parseInt(tQty);
        },
        savePi(){
            this.fields.items = this.items;
            let flag = 0;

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

            if(flag === 0){
                $('.app-loader').show();
                let formData = new FormData();
                let files = this.attachments;
                formData.append("files", files);
                const config = {headers: {"Content-Type": "multipart/form-data"}};
                formData.append("fields", JSON.stringify(this.fields));
                axios.post(this.url + '/merch/direct-pi', formData, config)
                .then(response => {
                    $('.app-loader').hide();
                    console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type === 'success'){
                        window.location.href = response.data.url;
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                    console.log(error)
                })
            }
        },
        changePiType(){
            if(this.fields.pi_type === 2){
                this.otherItems = this.attributes.chemical_items;
            }else if(this.fields.pi_type === 3){
                this.otherItems = this.attributes.machine_items;
            }else if(this.fields.pi_type === 4){
                this.otherItems = this.attributes.other_items;
            }else if(this.fields.pi_type === 5){
                this.otherItems = this.attributes.mcon_items;
            }else{
                this.otherItems = [];
            }
        }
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

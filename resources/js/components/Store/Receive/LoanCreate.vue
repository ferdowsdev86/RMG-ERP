<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class='row'>
                            <div class='col-xs-12 col-sm-2 pr0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose unit..." >
                                        <template slot="option.hr_unit_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.hr_unit_short_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="unit">Unit </label>
                                </div>
                            </div>
                            <div class='col-xs-12 col-sm-4 pr0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.supplier_id" :options="attributes.company" label="name" :reduce="name=>name.id" placeholder="Choose company..." >
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="company">Company </label>
                                </div>
                            </div>
                            <div class='col-xs-12 col-sm-2 pr0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="number" v-model="fields.challan_no" class="form-control" id="challan-no" placeholder="Challan No" ref="challanno">
                                    <label for="challan-no">Challan No </label>
                                </div>
                            </div>

                            <div class='col-xs-12 col-sm-2 pr0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="number" v-model="fields.grn_no" class="form-control" id="grn-no" placeholder="GRN No">
                                    <label for="grn-no">GRN No </label>
                                </div>
                            </div>
                            <div class='col-xs-12 col-sm-2 pr0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="number" v-model="fields.invoice_no" class="form-control" id="invoice-no" placeholder="Invoice No">
                                    <label for="invoice-no">Invoice No </label>
                                </div>
                            </div>
                            
                            
                        </div>
                    </div>
                </div> 

                <div class="item_section">
                    <table class="table table-bordered table-hover table-fixed table-head" id="itemList">
                        <thead>
                            <tr class="text-center active">
                                <th width="2%" ><button class="btn btn-xs btn-outline-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button></th>
                                <th width="15" class="vertical-align">SL</th>
                                <th width="200" class="vertical-align">Item </th>
                                
                                <th width="120" class="vertical-align">Rack No</th>
                                <th width="100" class="vertical-align">UOM</th>
                                <th width="80" class="vertical-align">Stock Qty</th>
                                <th width="80" class="vertical-align">Qty</th>
                                <th width="80" class="vertical-align">Price</th>
                                <th width="80" class="vertical-align">value</th>
                                
                            </tr>
                            
                        </thead>
                        
                        <tbody class="xyz-body">
                            <tr v-for="(item, k) in items" :key="k" class="text-center active">
                                <td><button class="btn btn-xs btn-outline-danger" @click="removeRow(k, item)"><i class="ace-icon fa fa-trash"></i></button></td>
                                <td>{{k+1}}</td>
                                <td>
                                    <vue-autosuggest
                                        v-model="item.item_details"
                                        :suggestions="filteredOptionsItem"
                                        @focus="itemFocus(k)"
                                        @input="onItemChange(item, k)"
                                        @selected="getItemSelected"
                                        :get-suggestion-value="getItemValue"
                                        :input-props="{id:'autosuggest__input', placeholder:'Item Name', class:'form-control', autofocus:'autofocus'}">
                                        <div slot-scope="{suggestion}" style="display: flex; align-items: center;">
                                          <div style="{ display: 'flex', color: 'navyblue'}">{{suggestion.item.item_details}}</div>
                                        </div>
                                    </vue-autosuggest>
                                    
                                </td>
                                <td>
                                    <v-select v-model="item.rack_id" :options="attributes.rack" label="rack_name" :reduce="rack_name=>rack_name.id" placeholder="Choose..." >
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.rack_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                </td>
                                <td>
                                    <v-select v-model="item.uom_id" :options="attributes.uom" label="measurement_name" :reduce="measurement_name=>measurement_name.id" placeholder="Choose..." >
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.measurement_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                </td>
                                <td><input type="number" class="form-control" v-model="item.stock_qty" readonly></td>
                                <td><input type="number" class="form-control" v-model="item.qty" :ref="'qty-'+k" @input="calculateValue(k)" min="0"></td>
                                <td><input type="number" class="form-control" v-model="item.price" @input="calculateValue(k)"></td>
                                <td><input type="number" class="form-control" v-model="item.value" readonly disabled></td>
                                 
                            </tr>
                        </tbody>
                    </table>
                </div>  
                
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group has-float-label mb-0">
                            <input type="text" class="form-control" id="remarks" placeholder="remarks" v-model="fields.remarks">
                            <label for="remarks">Remarks</label>
                        </div>
                    </div>
                    <div class='col-xs-12 col-sm-2'>
                        <div class="form-group has-float-label has-required mb-0">
                            <input type="date" class="form-control" id="serviceDate" placeholder="Invoice Date" v-model="fields.invoice_date" required>
                            <label for="serviceDate">Invoice Date</label>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="submit-invoice invoice-save-btn pull-right">
                            <button type="button" @click="saveInvoice" class="btn btn-outline-success"> <i class="fa fa-save"></i> Save</button> 
                        </div>
                    </div>
                </div>  
                 
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "StoreRecieveCreate",
    data() {
        return {
            url: window.location.origin,
            fields:{
                unit_id: '',
                supplier_id: '',
                remarks: '',
                invoice_date: '',
                type: 1,
                sub_total: 0
            },
            items: [{
                item_name: '',
                item_details: '',
                item_id: '',
                description: '',
                uom_id: "",
                stock_qty:"",
                qty:"0",
                price:"0",
                value:"0"
            }],
            getSupplier: [],
            getItems: [],
            selectedKey: ''
        };
    },
    props: ['attributes'],
    computed: {
        filteredOptions() {
          return [
            { 
              data: this.getSupplier.filter(option => {
                return option.sup_name.toLowerCase();
              })
            }
          ];
        },
        filteredOptionsItem() {
          return [
            { 
              data: this.getItems.filter(option => {
                return option.item_name.toLowerCase();
              })
            }
          ];
        }
    },
    
    methods: {
        
        getItemValue(suggestion) {
            let k = this.selectedKey;
            this.items[k] = suggestion.item;
            this.addRow();
            return suggestion.item.item_name;

        },
        getItemSelected(suggestion, k) {
            
        },
        onSelected(data) {
            this.$refs.challanno.focus();
            this.$refs.challanno.select(); 
        },
        itemFocus(k){
            this.selectedKey = k;
        },
        calculateValue(k){
            let items = this.items;
            let stockQty = items[k].stock_qty;
            
            let qty = items[k].qty;
            let price = items[k].price;
            if(qty < 0){
                $.notify('Quantity not less then 0', 'error');
                this.items[k].qty = 0;
                qty = this.items[k].qty;
            }
            items[k].value = price * qty;
            this.calculateTotal();
        },
        calculateTotal(){
            let subTotal = 0;
            $.each(this.items, function(index, val){
                if(val.value !== ''){
                    subTotal += val.value;
                }
            });

            this.fields.sub_total = parseFloat(subTotal).toFixed(2);
        },
        
        saveInvoice(){
            $('.app-loader').show();
            this.fields.item_details = this.items;
            axios.post(this.url+'/store/loan-receive', this.fields)
            .then(response => {
                // console.log(response.data);
                $('.app-loader').hide();
                $.map(response.data.message, function(value, index) { 
                    $.notify(value, response.data.type);
                });
                
                if(response.data.type === 'success'){
                    window.location.href = response.data.url;
                }
                
                
            })
            .catch(error => {
                $('.app-loader').hide();
                $.notify("Something wrong, please try again!", 'error');
                console.log(error)
            })
        },
        addRow() {
            let k = this.items.length-1;
            let itemLength = this.items.length;
            
            if (typeof this.items[k] !== 'undefined') {
                if(this.items[k].item_id === ''){
                    itemLength = 0
                    this.removeRow(k, this.items[k]);
                }
            }

            if(itemLength === 0 || (this.items[k] && this.items[k].item_id !== '')){
                this.items.push({
                    item_name: '',
                    item_details: '',
                    item_id: '',
                    description: '',
                    uom_id: "",
                    stock_qty:"",
                    qty:"0",
                    price:"",
                    value:""
                    
                });
            }
        },
        removeRow(index, store_recieve) {
            var idx = this.items.indexOf(store_recieve);
            if (idx > -1) {
                this.items.splice(idx, 1);
            }
            this.calculateTotal()
        },
        onItemChange(item, k){
            this.$nextTick(() => {
                axios.get(this.url+'/store/item-autocomplete', {
                    params: {name: item.item_details}
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        let resultArray = $.map(response.data.value, function(value, index) { return [value]; });
                        this.getItems = resultArray;
                    }else{
                        $.notify(response.data.message, response.data.type);
                        this.getItems = [];
                    }
                })
            })
            
        }
    },
    mounted() {
        this.fields.invoice_date = this.attributes.idate;
    }
};
</script>


<style>

    .border-panel{
        border-radius: 7px;
        border: 1px solid #ccc;
    }
    #autosuggest__input {
      outline: none;
      position: relative;
      display: block;
      border: 1px solid #616161;
      padding: 10px;
      width: 100%;
      box-sizing: border-box;
      -webkit-box-sizing: border-box;
      -moz-box-sizing: border-box;
    }

    #autosuggest__input.autosuggest__input-open {
      border-bottom-left-radius: 0;
      border-bottom-right-radius: 0;
    }

    .autosuggest__results-container {
      position: relative;
      width: 100%;
    }

    .autosuggest__results {
      font-weight: 300;
      margin: 0;
      position: absolute;
      z-index: 10000001;
      width: 100%;
      border: 1px solid #e0e0e0;
      border-bottom-left-radius: 4px;
      border-bottom-right-radius: 4px;
      background: white;
      padding: 0px;
    }

    .autosuggest__results ul {
      list-style: none;
      padding-left: 0;
      margin: 0;
    }

    .autosuggest__results .autosuggest__results-item {
      cursor: pointer;
      padding: 15px;
    }

    #autosuggest ul:nth-child(1) > .autosuggest__results_title {
      border-top: none;
    }

    .autosuggest__results .autosuggest__results_title {
      color: gray;
      font-size: 11px;
      margin-left: 0;
      padding: 15px 13px 5px;
      border-top: 1px solid lightgray;
    }

    .autosuggest__results .autosuggest__results-item:active,
    .autosuggest__results .autosuggest__results-item:hover,
    .autosuggest__results .autosuggest__results-item:focus,
    .autosuggest__results
      .autosuggest__results-item.autosuggest__results-item--highlighted {
      background-color: #F6F6F6;
    }
    .autosuggest__results ul {
        height: 200px;
        overflow: auto;
    }
</style>
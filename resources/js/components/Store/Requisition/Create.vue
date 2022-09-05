<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class='row'>
                            <div class='col-lg-4 col-sm-12'>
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
                            <div class='col-lg-4 col-sm-12'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.department_id" :options="attributes.department" label="hr_department_name" :reduce="hr_department_name=>hr_department_name.hr_department_id" placeholder="Choose department..." >
                                        <template slot="option.hr_department_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.hr_department_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="department">Department </label>
                                </div>
                            </div>
                        
                            <div class='col-lg-4 col-sm-12'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <input type="date" class="form-control" id="serviceDate" placeholder="Requisition Date" v-model="fields.requisition_date" required>
                                    <label for="serviceDate">Requisition Date</label>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div> 

              
				   <div class="panel panel-info border-panel" >
                    <div class="panel-body" >
                        <div class='row'>
                            <div class='col-12'>
                                 <div class="item_section">
                   
                    <table class="table table-bordered table-hover table-fixed table-head" id="itemList" >
                        <thead>
                            <tr class="text-center active">
                                <th width="5%" ><button class="btn btn-xs btn-outline-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button></th>
                                <th width="5%" class="vertical-align">SL</th>
                                <th width="35%" class="vertical-align">Item </th>
                                <th width="20%" class="vertical-align">Machine</th>
                                <th width="20%" class="vertical-align">UOM</th>
                                <th width="15%" class="vertical-align">Qty</th>
                                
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
                                    <v-select v-model="item.machine_id" :options="attributes.machine" label="id" :reduce="machine_name=>machine_name.id" placeholder="Choose..." >
                                        <template slot="option" slot-scope="option">
                                            <div class="d-center" style="display: flex; align-items: baseline">
                                            <p>{{ option.machine_no }} -{{ option.machine_name }}</p>
                                            </div>
                                        </template>
                                        <template slot="selected-option" slot-scope="option">
                                            <div class="selected d-center">
                                            {{ option.machine_no }} -{{ option.machine_name }}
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
                                
                                <td><input type="number" class="form-control" v-model="item.qty" :ref="'qty-'+k" min="0" :max="item.stock_qty"></td>
                                
                            </tr>
                        </tbody>
                    </table>
               
                </div>  
							   
							   
                            </div> 
                         
                        </div>
                    </div>
                </div> 
                <div class="panel panel-info border-panel" >
                    <div class="panel-body" >
                        <div class='row'>
                            <div class='col-xs-12 col-sm-8 pr0'>
                                <div class="form-group has-float-label mb-0">
                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="2"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div>
                            </div> 
                            <div class="col-xs-12 col-sm-2"></div>
                            <div class='col-xs-12 col-sm-2 pr0'>
                                
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" @click="saveInvoice" class="btn btn-outline-success"> <i class="fa fa-save"></i> Save</button> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</template>
<script>
export default {
    name: "StoreRequisitionCreate",
    data() {
        return {
            url: window.location.origin,
            fields:{
                unit_id: '',
                department_id: 67,
            },
            items: [{
                item_name: '',
                item_details: '',
                item_id: '',
                description: '',
                uom_id: "",
                machine_id: "",
                qty:"0",
            }],
            getItems: [],
            selectedKey: ''
        };
    },
    props: ['attributes'],
    computed: {
        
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
        
        itemFocus(k){
            this.selectedKey = k;
        },
        
        saveInvoice(){
            $('.app-loader').show();
            this.fields.item_details = this.items;
            axios.post(this.url+'/store/requisition', this.fields)
            .then(response => {
                $('.app-loader').hide();
                // console.log(response.data);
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
                    qty:"0",
                });
            }
        },
        removeRow(index, store_recieve) {
            var idx = this.items.indexOf(store_recieve);
            if (idx > -1) {
                this.items.splice(idx, 1);
            }
        },
        onItemChange(item, k){
            // console.log(item,k);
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
        }
    },
    mounted() {
        this.fields.requisition_date = this.attributes.idate;
        this.fields.unit_id = this.attributes.selected_unit;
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
<template>
	<div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row w-100">
                    <div class="col-md-6 d-flex">
                        <a @click="$emit('hideModal')" class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                        <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Roll Relocation
                        </h5>
                    </div>
                    <div class="col-2 p-0 text-center">
                        
                    </div>
                    <div class="col-md-4 d-flex justify-content-end">
                        <div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-body" style="padding-top: 0;">
                <div class="">
                  <div class="modal-content-result" id="content-result-common">
                    <div class="panel panel-info border-panel mt-2">
                        <div class="panel-body p-1" style="min-height:calc(100vh - 150px)">
                            
                            <div>
                                <div class="panel panel-info border-panel mb-1">
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-sm-2 pr-0 pb-0">
					                            <div class="form-group has-float-label has-required">
					                                <v-select v-model="fields.unit_id" :options="attributes.unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
					                                <label for="unit">Unit</label>
					                            </div>
					                        </div>
                                            <div class="col-md-6 pr-0 pb-0">
	                                            <div class="form-group has-float-label">
	                                                <v-select v-model="fields.order_ids" multiple :filterable="true" :options="order_list" label="order_code" :reduce="(order) =>order.order_id" id="order_id" @search="onOrderSearch" placeholder="Search order No. ...">
	                                                    <template slot="no-options">
	                                                        Type to search Order No. ...
	                                                    </template>
	                                                </v-select>
	                                                <label for="order_id">Order No.</label>
	                                            </div>
	                                        </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel panel-info border-panel mb-0">
                                    <div class="panel-body pa-5"> 
                                        <div class="table-container" style="position: relative;">
                                            <div class="fixed_making">
                                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                                    <thead class="top_fixed_area">
                                                        <tr class="text-center active">
                                                            <th style="vertical-align: middle;" width="2%"> 
                                                                <button class="btn btn-xs btn-outline-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button>
                                                            </th>
                                                            <th nowrap class="capitalize cursor-pointer text-center" width="30"> Sl </th>
                                                            <th nowrap class="vertical-align" width="120">Roll </th>
                                                            <th nowrap class="vertical-align" width="80">Sup&nbsp;Roll</th>
                                                            <th nowrap class="vertical-align" width="50">Yds
                                                            </th>
                                                            <th nowrap class="vertical-align" width="50">Challan</th>
                                                            <th nowrap class="vertical-align" width="50">PKG</th>
                                                            <th nowrap class="vertical-align" width="50">Order</th>
                                                            <th nowrap class="vertical-align" width="50">Color</th>
                                                            <th nowrap class="vertical-align" width="50">Addt Color</th>
                                                            <th nowrap class="vertical-align" width="50">Shrinkage</th>
                                                            <th nowrap class="vertical-align" width="50">Shade</th>
                                                            <!-- <th nowrap class="vertical-align" width="80">B/Width</th> -->
                                                            <th nowrap class="vertical-align" width="80">A/Width</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="xyz-body">
                                                        <template v-if="result.rolls && result.rolls.length > 0" v-for="(roll, k) in result.rolls">
                                                            <tr>
                                                                <td>
                                                                    <button class="btn btn-xs btn-outline-danger" @click="removeRow(k, roll)"><i class="ace-icon fa fa-trash"></i></button>
                                                                </td>
                                                                <td class="text-center" v-html="k+1"> </td>
                                                                <td class="text-center">
                                                                    <vue-autosuggest
                                                                        v-model="roll.roll_no"
                                                                        :suggestions="filteredOptionsItem"
                                                                        @focus="itemFocus(k)"
                                                                        @input="onInputChange(roll, k)"
                                                                        @selected="getItemSelected"
                                                                        :get-suggestion-value="getItemValue"
                                                                        :input-props="{id:'autosuggest__input', placeholder:'Roll No', class:'form-control', autofocus:'autofocus'}">
                                                                        <div slot-scope="{suggestion}" style="display: flex; align-items: center;">
                                                                          <div style="{ display: 'flex', color: 'navyblue'}">{{ suggestion.item.full_roll }}</div>
                                                                        </div>
                                                                    </vue-autosuggest>
                                                                </td>
                                                                <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                                <td class="text-center">{{ roll.qty }}</td>
                                                                <td class="text-center">{{ roll.challan_no }}</td>
                                                                <td class="text-center">{{ roll.package }}</td>
                                                                <td class="text-center">{{ roll.order_code }}</td>
                                                                <td class="text-center">{{ roll.clr_name }}</td>
                                                                <td class="text-center">{{ roll.clr_addt_name }}</td>
                                                                <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                                <td class="text-center">{{ roll.shade }}</td>
                                                                <td class="text-center">{{ roll.act_width }}</td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="8" class="text-center">No data found!</td>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                    <div class="modal-footer">
                                    	<div class="row">
                                    		<div class="col-sm-8">
                                    			<div class="form-group has-float-label has-required">
					                                <v-select v-model="fields.gi_id" :filterable="false" :options="challan_list" label="challan_key" :reduce="(challan) =>challan.gi_id" id="challan_id" @search="onChallanSearch" placeholder="Search challan/invoice No. ...">
					                                    <template slot="no-options">
					                                        Type to search Challan/Invoice No. ...
					                                    </template>
					                                </v-select>
					                                <label for="challan_id">Challan/Invoice No.</label>
					                            </div>
                                    		</div>
                                    		<div class="col-sm-4">
                                    			<div class="inner_buttons">
							                        <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" >
							                        <i class="las la-save"></i> Submit
							                        </button>
							                    </div>
                                    		</div>
                                    	</div>
					                </div>
                                </div>
                            </div>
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
        name: "RollRelocation",
        data() {
            return {
                url: window.location.origin,
                result:{
	                info: {
	                    challan:''
	                },
	                rolls: []
	            },
	            getRolls:[],
	            order_list:[],
	            challan_list: [],
	            fields: {
	            	unit_id: '',
	            	order_ids: [],
	            	gi_id:null
	            },
                emptyItem: {
	                inv_id: '',
	                art_id: '',
	                clr_id: '',
	                inv_id: '',
	                order_code: '-',
	                clr_name: '-',
	                order_id: '',
	                qty: "0",
	                roll_no: "",
	                challan_no: "-",
	                shade:"-",
	                shrinkage_group:"-",
	                sup_roll_no:"-",
	                unit_id:""
	            },
            };
        },
        props:['attributes'],
        created() {
        	this.fields.unit_id = this.attributes.unit_id;
        },
        computed: {
	        filteredOptionsItem() {
	          return [
	            { 
	              data: this.getRolls.filter(option => {
	                return option.roll_no.toLowerCase();
	              })
	            }
	          ];
	        },
	    },
        mounted() {
            this.result.rolls = [];
            this.result.info = [];
            let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
            this.result.rolls.push(emptyItem)
            $("#right_modal_common").modal('show')
        },
        methods: {
            onInputChange(roll) {
	            let code = roll.roll_no;
	            if(code !== null && code.length > 3){
	            	let input = this.fields;
	            	input.code = code
	               axios.get(this.url+'/store_inventory/search-store-roll-autocomplete', {
	                    params: input
	                })
	                .then(response => {
	                    if(response.data.type === 'success'){
	                        this.getRolls = response.data.values;
	                        // console.log(response.data.value)
	                    }else{
	                        $.notify(response.data.message, response.data.type);
	                    }
	                }) 
	            }
	            
	        },
	        addRow(){
	            let k = this.result.rolls.length-1;
	            let itemLength = this.result.rolls.length;
	            let emptyItem = JSON.parse(JSON.stringify(this.emptyItem));
	            this.result.rolls.push(emptyItem)
	        },
	        removeRow(k) {
	            if (this.result.rolls.length !== 1) {
	                this.result.rolls.splice(k, 1);
	            }
	        },
	        getItemValue(suggestion) {
	            let k = this.selectedKey;
	            this.result.rolls[k] = suggestion.item;
	            this.addRow();
	            return suggestion.item.roll_no;

	        },
	        itemFocus(k){
	            this.selectedKey = k;
	        },
	        getItemSelected(suggestion, k) {
	            // console.log(suggestion, k)
	        },
	        onSelected(data) {
	            
	        },
	        onOrderSearch(search, loading) {
	            if (search.length && this.fields.order_ids.length === 0) {
	                clearTimeout(this.delayTimeout);
	                this.delayTimeout = setTimeout(() => {
	                    loading(true);
	                    this.order_list = [];
	                    axios
	                        .get(`/production/buyer-order-list?search_text=${search}`)
	                        .then((response) => {
	                            this.order_list = response.data;
	                        })
	                        .catch((error) => {
	                            console.log(error);
	                            this.errors = true;
	                        })
	                        .finally(() => {
	                            loading(false);
	                        });
	                }, 1000);
	            }
	        },
	        onChallanSearch(search, loading) {
                if(this.fields.unit_id == null){
                    $.notify('Unit can not be null', 'error');
                    return ;
                }
                if (search.length && search.length > 3) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.challan_list = [];
                        axios.get(`/store_inventory/challan-invoice-seach?search_text=${search}&unit_id=${this.fields.unit_id}`)
                            .then((response) => {
                                this.challan_list = response.data;
                            })
                            .catch((error) => {
                                console.log(error);
                                this.errors = true;
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
            },
        },
    };
</script>
<style scoped>
    
</style>
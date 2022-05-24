<template>
	<div>
		<div class="">
          <div class="pageload" v-if="loader==true">
          	<div class="panel w-100">
	          <div class="panel-body">
	            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
	          </div>
	        </div>
          </div>
          <div v-else class="price-quotation-section" id="price-quotation">
            <div class="iq-card">
                <div class="iq-card-header d-flex m-0 customize-header">
                   <div class="iq-header-title w-100">
                      	<h4 class="card-title capitalize inline">
	                        Price Quotation 
	                    </h4>
                   </div>
                </div>
                <div class="iq-card-body">
                	<div class="row" >
                    	<div class="col">
                    		<div class="cost_making">
                    			<table class="table table-bordered table-hover table-head">
                            		<thead>
	                                    <tr>
	                                        <th width="30%">Types</th>
	                                        <th width="10%">Mkt. Cost</th>
	                                        <th width="10%">Confirm Cost</th>
	                                        <th width="5%">Deviation</th>
	                                    </tr>
	                                </thead>
	                                <tbody>
	                                    <tr>
	                                    	<td> Fabric Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control cursor-pointer" autocomplete="off" readonly v-model="summary.fabric_cost" @click="fabricAction">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Trims Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder="Trims cost" class="form-control cursor-pointer" autocomplete="off" readonly v-model="summary.trims_cost" >
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="trims cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Embel. Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder="Embel. cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Gmts. Wash Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Commercial Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Lab Test Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Inspection Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> CM Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Freight Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Courier Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Certificate Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Common HO Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> TC Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Buyer FOB Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Agent FOB Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" value="0">
	                                    	</td>
	                                    	<td>0</td>
	                                    </tr>
	                                </tbody>
	                            </table>
                    		</div>
                    	</div>
                    	<div class="col">
                    		<div class="particular_section">
                    			<table class="table table-bordered table-hover table-head">
                            		<thead>
	                                    <tr>
	                                        <th width="20%">Particulars</th>
	                                        <th width="10%">Asking</th>
	                                        <th width="10%">Confirmed</th>
	                                        <th width="10%">Deviation</th>
	                                    </tr>
	                                </thead>
	                                <tbody>
	                                    <tr>
	                                    	<td> Price Pcs </td>
	                                    	<td>0</td>
	                                    	<td>0</td>
	                                    	<td>0</td>
	                                    </tr>
	                                </tbody>
	                            </table>
                    		</div>
                    		<div class="action_section">
                    			<div style="display:flex;justify-content: center;">
	                    			<div class="info-box">
										<h4>Total FOB</h4>
										<span class="number">
											{{ total_fob }}
										</span>
									</div>
								</div>
                    		</div>
                    	</div>
                    </div>
                </div>
            </div>
          </div>
        </div>
        <!-- bom modal -->
        <div class="modal fade apps-modal" id="bomModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 75%;left: 12%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;margin-bottom: 50px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> {{ bom_title }}</h4>
                        <hr>
                        <div class="item_section">
		                    <table class="table table-bordered table-hover table-fixed table-head" id="itemList">
		                        <thead>
		                            <tr class="text-center active">
		                                <th rowspan="2" width="2%" ><button class="btn btn-xs btn-outline-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button></th>
		                                <th rowspan="2" width="15" class="vertical-align">SL</th>
		                                <th rowspan="2" width="220" class="vertical-align">Item </th>
		                                <th rowspan="2" width="130" class="vertical-align">UOM</th>
		                                <th rowspan="2" width="80" class="vertical-align">Consumption</th>
		                                <th rowspan="2" width="100" class="vertical-align">Extra (%)</th>
		                                <th rowspan="2" width="80" class="vertical-align">Price</th>
		                                <th rowspan="2" width="80" class="vertical-align">Unit Price</th>
		                            </tr>
		                            
		                        </thead>
		                        
		                        <tbody class="xyz-body">
		                            <tr v-for="(item, k) in fields.fabric_bom" :key="k" class="text-center active">
		                                <td>
		                                	<button class="btn btn-xs btn-outline-danger" @click="removeRow(k, item)"><i class="ace-icon fa fa-trash"></i></button>
		                                </td>
		                                <td>{{k+1}}</td>
		                                <td>
		                                    <vue-autosuggest
		                                        v-model="item.item_name"
		                                        :suggestions="filteredOptionsItem"
		                                        @focus="itemFocus(k)"
		                                        @input="onItemChange(item, k)"
		                                        :get-suggestion-value="getItemValue"
		                                        :input-props="{id:'autosuggest__input', placeholder:'Item Name', class:'form-control'}">
		                                        <div slot-scope="{suggestion}" style="display: flex; align-items: center;">
		                                          <div style="{ display: 'flex', color: 'navyblue'}">{{suggestion.item.item_name}}</div>
		                                        </div>
		                                    </vue-autosuggest>
		                                    <input type="hidden" v-model="item.item_name">
		                                </td>
		                                
		                                <td>
		                                    <v-select v-model="item.uom" :options="datas.uom" label="measurement_name" :reduce="measurement_name=>measurement_name.id" placeholder="Choose..." >
		                                        <template slot="option.id" slot-scope="option">
		                                          <div style="display: flex; align-items: baseline">
		                                            <p>{{ option.measurement_name }}</p>
		                                          </div>
		                                        </template>
		                                    </v-select>
		                                </td>
		                                <td><input type="number" class="form-control" v-model="item.consumption" @input="calPerValue(k)"></td>
		                                <td><input type="number" class="form-control" v-model="item.extra_percent" :ref="'qty-'+k" min="0" readonly></td>
		                                <td><input type="number" class="form-control" v-model="item.precost_unit_price" @input="calPerValue(k)"></td>
		                                <td>
		                                	<input type="number" class="form-control" v-model="item.total" readonly disabled>
		                                </td>
		                            </tr>
		                        </tbody>
		                    </table>
		                </div> 
		                
		                <div class="row">
		                	<div class="col-sm-8"></div>
		                    <div class="col-sm-2">
		                        <div class="form-group has-float-label mb-0">
                                    <input type="text" v-model="summary.fabric_cost" class="form-control" id="total-price" step="0.4" readonly>
                                    <label for="total-price">Total Price &nbsp;</label> 
                                </div>
		                    </div>
		                    <div class="col-sm-2">
		                        <div class="submit-invoice invoice-save-btn pull-right">
		                            <button type="button" class="btn btn-outline-success" @click="closeModal"> <i class="fa fa-check"></i> OK &nbsp; </button> 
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
    import moment from 'moment'
    
    export default {
        name: "Quick-Costing-Report",
        data() {
          return {
          	url: window.location.origin,
            fields: {
            	fabric_bom: [],
            	trims_bom: [],
            },
            summary: {
            	fabric_cost: 0,
            	trims_cost: 0
            },
            total_fob: 0,
            bom_title: '',
            items: {
                item_name: '',
                mcat_id: '',
                mr_cat_item_id: '',
                uom: "",
                consumption: "",
                extra_percent: "",
                precost_unit_price: "",
                total:"0"
            },
            datas:[],
            getFabrictems: [],
            getTypeItems: [],
            categtoryType:{},
            loader:true
          }
        },
        props:['params'],
        components:{
          
        },
        computed: {
	        filteredOptionsItem() {
		        return [
		            { 
		              data: this.getTypeItems.filter(option => {
		                return option.item_name.toLowerCase();
		              })
		            }
		        ];
	        }
	    },
        methods:{
            styleCostingPreview(){
              let data = this.params;
              axios.get(this.url+'/merch/style/costing-by-single-style', {
                  params: {
                    stl_id:this.params.style.stl_id
                  }
              })
              .then(response => {
                  	
                  	if(response.data.type === 'success'){
                  		this.datas = response.data.value;
                  		this.fields.fabric_bom = this.datas.fabrics;
                  		this.fields.fabric_bom.push(this.items);
                  		this.fields.trims_bom = this.datas.trims;
                  		this.summary.fabric_cost = this.datas.fabrics_cost;
                  		this.summary.trims_cost = this.datas.trims_cost;
                  		this.caculateTotalFob()
                  	}
                  	setTimeout(() => this.loader = false, 200);
                  	setTimeout(function(){
                  		this.loader = false;
                  		$('html, body').animate({
		                    scrollTop: $("#price-quotation").offset().top
		                }, 2000);
                  	}, 400);
                  	
              })
              .catch(error => {
                  console.log(error)
                  this.errors = true;
              })
            },
            fabricAction(){
            	this.bom_title = "Fabric Costing";
            	// this.calculateTotal();
            	// check bom exists
            	
            	$("#bomModal").modal('show')
            },
            addRow() {
	            let k = this.fields.fabric_bom.length-1;
	            
	            let itemLength = this.fields.fabric_bom.length;
	            if(this.fields.fabric_bom[k].mr_cat_item_id === ''){
	                itemLength = 0
	                this.removeRow(k, this.fields.fabric_bom[k]);
	            }

	            if(itemLength === 0 || (this.fields.fabric_bom[k] && this.fields.fabric_bom[k].mr_cat_item_id !== '')){
	            	this.items.item_name = '';
	                this.fields.fabric_bom.push(this.items);
	            }
	        },
	        removeRow(index, bom) {
	            var idx = this.fields.fabric_bom.indexOf(bom);
	            if (idx > -1) {
	                this.fields.fabric_bom.splice(idx, 1);
	            }
	            this.calculateTotal()
	        },
	        onItemChange(item, k){
	            if(item.item_name.length > 0 && item.item_name !== ' '){
	                axios.get(this.url+'/merch/search/quick-item-search', {
	                    params: {
	                    	keyvalue: item.item_name,
		                    category: '1'
	                    }
	                })
	                .then(response => {
	                    
	                    if(response.data.type === 'success'){
	                        let resultArray = $.map(response.data.value, function(value, index) { return [value]; });
	                        this.getTypeItems = resultArray;
	                    }else{
	                        $.notify(response.data.message, response.data.type);
	                        this.getTypeItems = [];
	                    }
	                })
	            }else{
	                this.getTypeItems = [];
	            }
	        },

	        getItemValue(suggestion) {
	            let k = this.selectedKey;
	            this.fields.fabric_bom[k] = suggestion.item;
	            this.addRow();
	            this.calculateTotal();
	            return suggestion.item.item_name;

	        },
	        
	        itemFocus(k){
	            this.selectedKey = k;
	        },
	        calPerValue(k){
	            let consumption = this.fields.fabric_bom[k].consumption;
	            if(consumption < 0){
	                $.notify('Consumption not less then 0', 'error');
	                consumption = 0;
	                this.fields.fabric_bom[k].consumption = consumption;
	            }
	            let price = this.fields.fabric_bom[k].precost_unit_price;
	            if(price < 0){
	                $.notify('Price not less then 0', 'error');
	                price = 0;
	                this.fields.fabric_bom[k].precost_unit_price = price;
	            }
	            let extraPercent = this.fields.fabric_bom[k].extra_percent;
	            let extraConsum = (consumption * extraPercent) / 100;
	            this.fields.fabric_bom[k].total = (parseFloat(extraConsum) + parseFloat(consumption)) * price;
	            this.calculateTotal();
	        },
	        calculateTotal(){
	            let subTotal = 0;
	            $.each(this.fields.fabric_bom, function(index, val){
	                if(val.total !== ''){
	                    subTotal += val.total;
	                }
	            });
	            subTotal = parseFloat(subTotal).toFixed(4)
	            this.summary.fabric_cost = subTotal;
	            this.caculateTotalFob()
	        },
	        closeModal(){
	        	$('.close').click();
	        }, 
	        caculateTotalFob(){
	        	let fob = 0;
	        	let totalFob = $.map(this.summary, function(value) {
	        		fob += parseFloat(value)
	        	});
	        	
	        	this.total_fob = fob;
	        }
            
        },
        mounted(){
          this.loader = true;
          this.styleCostingPreview()
        }
    }
</script>
<style>
	
	.info-box{
	    width: 120px;
	    border: 1px solid #d1d1d1;
	    border-radius: 5px;
	    padding: 10px;
	    text-align: center;
	    margin: 5px;
	}
	.info-box span{display: block;}
	.info-box span.number{
	    display: block;
	    font-size: 24px;
	    font-weight: 500;
	    color: #089eaf;
	}
</style>
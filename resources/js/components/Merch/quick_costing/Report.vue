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
                    			<table class="table table-bordered table-hover table-head table-quick">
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
	                                    		<input type="text" placeholder="fabric cost" class="form-control cursor-pointer" autocomplete="off" readonly v-model="summary.fabric_cost" @click="catetgoryAction('fabric')">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" v-model="actSummary.fabric_cost" @input="singleFob('actSummary', 'fabric_cost')">
	                                    	</td>
	                                    	<td class="fabric_cost">{{ deviSummary.fabric_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Trims Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder="Trims cost" class="form-control cursor-pointer" autocomplete="off" readonly v-model="summary.trims_cost" @click="catetgoryAction('trims')">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="trims cost" class="form-control" autocomplete="off"  v-model="actSummary.trims_cost" @input="singleFob('actSummary', 'trims_cost')">
	                                    	</td>
	                                    	<td class="trims_cost">{{ deviSummary.trims_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Embel. Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder="Embel cost" class="form-control cursor-pointer" autocomplete="off" readonly v-model="summary.embel_cost" @click="oprAction()">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" v-model="actSummary.embel_cost" @input="singleFob('actSummary', 'embel_cost')">
	                                    	</td>
	                                    	<td class="embel_cost">{{ deviSummary.embel_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Gmts. Wash Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Gmts. Wash Cost" class="form-control" autocomplete="off" v-model="summary.wash_cost" @input="singleFob('summary', 'wash_cost')">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="fabric cost" class="form-control" autocomplete="off" v-model="actSummary.wash_cost" @input="singleFob('actSummary', 'wash_cost')">
	                                    	</td>
	                                    	<td class="wash_cost">{{ deviSummary.wash_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Commercial Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Commercial Cost" class="form-control" autocomplete="off" v-model="summary.commercial_cost" @input="singleFob('summary', 'commercial_cost')">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="Commercial cost" class="form-control" autocomplete="off" v-model="actSummary.commercial_cost" @input="singleFob('actSummary', 'commercial_cost')">
	                                    	</td>
	                                    	<td class="commercial_cost">{{ deviSummary.commercial_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Lab Test Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Lab Test Cost" class="form-control" autocomplete="off" v-model="summary.testing_cost" @input="singleFob('summary', 'testing_cost')">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="Lab Test cost" class="form-control" autocomplete="off" v-model="actSummary.testing_cost" @input="singleFob('actSummary', 'testing_cost')">
	                                    	</td>
	                                    	<td class="testing_cost">{{ deviSummary.testing_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Inspection Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Inspection Cost" class="form-control" autocomplete="off" v-model="summary.inspection_cost" @input="singleFob('summary', 'inspection_cost')" >
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="Inspection cost" class="form-control" autocomplete="off" v-model="actSummary.inspection_cost" @input="singleFob('actSummary', 'inspection_cost')" >
	                                    	</td>
	                                    	<td class="inspection_cost">{{ deviSummary.inspection_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> CM Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" CM Cost" class="form-control" autocomplete="off" v-model="summary.cm" @input="singleFob('summary', 'cm')">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="CM cost" class="form-control" autocomplete="off" v-model="actSummary.cm" @input="singleFob('actSummary', 'cm')">
	                                    	</td>
	                                    	<td class="cm">{{ deviSummary.cm }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Freight Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Freight Cost" class="form-control" autocomplete="off" v-model="summary.freight_cost" @input="singleFob('summary', 'freight_cost')" >
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="Freight cost" class="form-control" autocomplete="off" v-model="actSummary.freight_cost" @input="singleFob('actSummary', 'freight_cost')" >
	                                    	</td>
	                                    	<td class="freight_cost">{{ deviSummary.freight_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Courier Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Courier Cost" class="form-control" autocomplete="off" v-model="summary.courier_cost" @input="singleFob('summary', 'courier_cost')" >
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="Courier cost" class="form-control" autocomplete="off" v-model="actSummary.courier_cost" @input="singleFob('actSummary', 'courier_cost')" >
	                                    	</td>
	                                    	<td class="courier_cost">{{ deviSummary.courier_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Certificate Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Certificate Cost" class="form-control" autocomplete="off" v-model="summary.certificate_cost" @input="singleFob('summary', 'certificate_cost')" >
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="Certificate cost" class="form-control" autocomplete="off" v-model="actSummary.certificate_cost" @input="singleFob('actSummary', 'certificate_cost')" >
	                                    	</td>
	                                    	<td class="certificate_cost">{{ deviSummary.certificate_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Common HO Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" Common HO Cost" class="form-control" autocomplete="off" v-model="summary.common_ho_cost" @input="singleFob('summary', 'common_ho_cost')" >
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="Common HO cost" class="form-control" autocomplete="off" v-model="actSummary.common_ho_cost" @input="singleFob('actSummary', 'common_ho_cost')" >
	                                    	</td>
	                                    	<td class="common_ho_cost">{{ deviSummary.common_ho_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> TC Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder=" TC Cost" class="form-control" autocomplete="off" v-model="summary.tc_cost" @input="singleFob('summary', 'tc_cost')">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="TC cost" class="form-control" autocomplete="off" v-model="actSummary.tc_cost" @input="singleFob('actSummary', 'tc_cost')">
	                                    	</td>
	                                    	<td class="tc_cost">{{ deviSummary.tc_cost }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Buyer FOB Cost </td>
	                                    	<td>
	                                    		<input type="number" placeholder="Buyer FOB Cost" class="form-control" autocomplete="off" v-model="summary.buyer_comission_percent" @input="singleFob('summary', 'buyer_comission_percent')">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="Buyer FOB cost" class="form-control" autocomplete="off" v-model="actSummary.buyer_comission_percent" @input="singleFob('actSummary', 'buyer_comission_percent')">
	                                    	</td>
	                                    	<td class="buyer_comission_percent">{{ deviSummary.buyer_comission_percent }}</td>
	                                    </tr>
	                                    <tr>
	                                    	<td> Agent FOB Cost </td>
	                                    	<td>
	                                    		<input type="text" placeholder="Agent FOB Cost" class="form-control" autocomplete="off" v-model="summary.agent_comission_percent" @input="singleFob('summary', 'agent_comission_percent')">
	                                    	</td>
	                                    	<td>
	                                    		<input type="text" placeholder="Agent FOB cost" class="form-control" autocomplete="off" v-model="actSummary.agent_comission_percent" @input="singleFob('actSummary', 'agent_comission_percent')">
	                                    	</td>
	                                    	<td class="agent_comission_percent">{{ deviSummary.agent_comission_percent }}</td>
	                                    </tr>
	                                </tbody>
	                            </table>
                    		</div>
                    	</div>
                    	<div class="col">
                    		<div class="particular_section">
                    			<table class="table table-bordered table-hover table-head table-quick">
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
	                                    	<td> <h4>Price Pcs</h4> </td>
	                                    	<td><h4>{{ fields.total_fob }}</h4></td>
	                                    	<td><h4>{{ fields.total_confirm_fob }}</h4></td>
	                                    	<td><h4>{{ fields.total_deviation }}</h4></td>
	                                    </tr>
	                                </tbody>
	                            </table>
                    		</div>
                    		<div class="action_section">
                    			<div style="display:flex;justify-content: center;">
	                    			<div class="info-box">
										<h4>Total FOB</h4>
										<span class="number">
											{{ fields.total_confirm_fob }}
										</span>
									</div>
								</div>
                    		</div>
                    		<hr>
                    		<div class="action_but_section">
                    			<div class="row">
                    				<div class="col-sm-6">
                    					<div class="form-group has-float-label has-required">
		                                    <input type="text" class="form-control" id="template-name" placeholder="Template Name" v-model="fields.name" required>
		                                    <label for="template-name">Template Name</label>
		                                </div>
		                    			<div class="form-group has-float-label has-required">
		                                    <input type="date" class="form-control" id="confirm-date" placeholder="Issue Date" v-model="fields.confirm_date" required>
		                                    <label for="confirm-date">Confirm Date</label>
		                                </div>
		                                
                    				</div>
                    				<div class="col-sm-6">
                    					<div class="form-group has-float-label">
		                                    <textarea id="remarks" v-model="fields.remarks" rows="2" class="form-control" placeholder="Type remarks... "></textarea>
		                                    <label for="remarks">Remarks </label>
		                                </div>
                    				</div>
                    			</div>
                    			<div class="submit-invoice invoice-save-btn">
                                    <button type="button" class="btn btn-outline-success" @click="saveTemplate"> <i class="fa fa-save"></i> Save</button> 
                                </div>
                    		</div>
                    		<hr>
                    		<!-- image section -->
                    	</div>
                    </div>
                </div>
            </div>
          </div>
        </div>
        <!-- bom modal -->
        <div class="modal fade apps-modal" id="bomModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 75%;left: 12%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> {{ bom_title }}</h4>
                        <hr>
                        <div class="item_section quick-bom-table">
		                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
		                        <thead>
		                            <tr class="text-center active">
		                                <th rowspan="2" width="2%" ><button class="btn btn-xs btn-outline-success" @click="addRow"><i class="ace-icon fa fa-plus"></i></button></th>
		                                <th rowspan="2" width="15" class="vertical-align">SL</th>
		                                <th rowspan="2" width="150" class="vertical-align">Item </th>
		                                <th rowspan="2" width="100" class="vertical-align">Description </th>
		                                <th rowspan="2" width="120" class="vertical-align">UOM</th>
		                                <th rowspan="2" width="80" class="vertical-align">Consumption</th>
		                                <th rowspan="2" width="100" class="vertical-align">Extra (%)</th>
		                                <th rowspan="2" width="80" class="vertical-align">Price</th>
		                                <th rowspan="2" width="80" class="vertical-align">Unit Price</th>
		                            </tr>
		                            
		                        </thead>
		                        
		                        <tbody class="xyz-body">
		                            <tr v-for="(item, k) in getCategorytems" :key="k" class="text-center active">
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
		                                	<input type="text" class="form-control" v-model="item.item_description">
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
		                        
                                <div style="display: flex; justify-content: center;">
                                	<div class="info-box1">

                                		<!-- <p>Total Price</p>  -->
                                		<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Price"  class="number" v-html="subTotalCost()"></a>
									</div>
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

        <!-- operation modal -->
        <div class="modal fade apps-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 35%;left: 15%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Embellishment Costing</h4>
                        <hr>
                        <div class="item_section">
		                    <table class="table table-bordered table-hover table-fixed table-head table-quick" id="embellItemList">
		                        <thead>
		                            <tr class="text-center active">
		                                <th rowspan="2" width="15" class="vertical-align">SL</th>
		                                <th rowspan="2" width="220" class="vertical-align">Operation Name </th>
		                                <th rowspan="2" width="80" class="vertical-align">Price</th>
		                            </tr>
		                            
		                        </thead>
		                        
		                        <tbody class="xyz-body">
		                            <tr v-for="(opr, k) in fields.embel_item" :key="k" class="text-center active">
		                                <td>{{k+1}}</td>
		                                <td>
		                                    {{ opr.opr_name }}
		                                </td>
		                                <td>
		                                	<input type="number" class="form-control" v-model="opr.unit_price" @input="calPerOpr(k)">
		                                </td>
		                            </tr>
		                        </tbody>
		                    </table>
		                </div> 
		                
		                <div class="row">
		                	<div class="col-sm-6"></div>
		                    <div class="col-sm-3">
		                        
                                <div style="display: flex; justify-content: center;">
                                	<div class="info-box1">

                                		<!-- <p>Total Price</p>  -->
                                		<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Price"  class="number">{{ summary.embel_cost }}</a>
									</div>
								</div>
		                    </div>
		                    <div class="col-sm-3">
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
            	name:'',
            	remarks:'',
            	stl_id:'',
            	total_fob: 0,
            	total_confirm_fob: 0,
            	total_deviation: 0,
            	fabric_bom: [],
            	trims_bom: [],
            	embel_item: []
            },
            summary: {},
            actSummary: {},
            deviSummary: {},
            bom_title: '',
            items: {
                item_name: '',
                item_description: '',
                mcat_id: '',
                mr_cat_item_id: '',
                uom: "",
                consumption: "",
                extra_percent: "",
                precost_unit_price: "",
                total:"0"
            },
            datas:[],
            getCategorytems: [],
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
		        return [{ 
	              	data: this.getTypeItems.filter(option => {
	                	return option.item_name.toLowerCase();
	              	})
	            }];
	        },
	        
	    },
        methods:{
            styleCostingPreview(){
        		let data = this.params;
              	this.fields.stl_id = this.params.style.stl_id??'';
              	axios.get(this.url+'/merch/style/costing-by-single-style', {
                  params: {
                    stl_id: this.fields.stl_id
                  }
              	})
              	.then(response => {
                  	if(response.data.type === 'success'){
                  		this.datas = response.data.value;
                  		this.fields.fabric_bom = this.datas.fabrics;
                  		this.fields.fabric_bom.push(this.items);
                  		this.fields.trims_bom = this.datas.trims;
                  		this.fields.trims_bom.push(this.items);
                  		this.summary = response.data.summary;
                  		this.actSummary = response.data.act_summary;
                  		this.deviSummary = response.data.devi_summary;
                  		this.fields.embel_item = this.datas.operation;
                  		this.caculateTotalFob();
                  	}
                  	setTimeout(() => this.loader = false, 200);
                  	if(this.fields.stl_id !== ''){
                  		setTimeout(function(){
	                  		$('html, body').animate({
			                    scrollTop: $("#price-quotation").offset().top
			                }, 2000);
	                  	}, 400);
                  	}
              	})
              	.catch(error => {
                  	console.log(error)
                  	this.errors = true;
              	})
	            
            },
            catetgoryAction(type){
            	if(type === 'fabric'){
            		this.bom_title = "Fabric Costing";
	            	this.categtoryType.bom = 'fabric_bom';
	            	this.categtoryType.cost = 'fabric_cost';
	            	this.categtoryType.category = '1';
	            	this.getCategorytems = this.fields.fabric_bom;
            	}else if(type === 'trims'){
            		this.bom_title = "Trims Costing";
	            	this.categtoryType.bom = 'trims_bom';
	            	this.categtoryType.cost = 'trims_cost';
	            	this.categtoryType.category = '2,3';
	            	this.getCategorytems = this.fields.trims_bom;
            	}
            	this.categtoryType.name = type;
            	this.getTypeItems = [];
            	$("#bomModal").modal('show')
            },
            oprAction(){
            	
            	$("#operationModal").modal('show')
            },
            addRow() {
	            let k = this.fields[this.categtoryType.bom].length-1;
	            let itemLength = this.fields[this.categtoryType.bom].length;
	            if(this.fields[this.categtoryType.bom][k].mr_cat_item_id === ''){
	                itemLength = 0
	                this.removeRow(k, this.fields[this.categtoryType.bom][k]);
	            }

	            if(itemLength === 0 || (this.fields[this.categtoryType.bom][k] && this.fields[this.categtoryType.bom][k].mr_cat_item_id !== '')){
	            	this.items.item_name = '';
	                this.fields[this.categtoryType.bom].push(this.items);
	            }
	        },
	        removeRow(index, bom) {
	        	let itemBom = this.categtoryType.bom;
	            var idx = this.fields[itemBom].indexOf(bom);
	            if (idx > -1) {
	                this.fields[itemBom].splice(idx, 1);
	            }
	            this.calculateTotal()
	        },
	        onItemChange(item, k){
	            if(item.item_name.length > 0 && item.item_name !== ' '){
	                axios.get(this.url+'/merch/search/quick-item-search', {
	                    params: {
	                    	keyvalue: item.item_name,
		                    category: this.categtoryType.category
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
	            let itemBom = this.categtoryType.bom;
	            this.fields[itemBom][k] = suggestion.item;
	            this.addRow();
	            this.calculateTotal();
	            return suggestion.item.item_name;

	        },
	        
	        itemFocus(k){
	            this.selectedKey = k;
	        },
	        calPerOpr(k){
	            let price = this.fields.embel_item[k].unit_price;
	            if(price < 0){
	                $.notify('Unit Price not less then 0', 'error');
	                price = 0;
	                this.fields.embel_item[k].unit_price = price;
	            }
	            this.calculateTotalOpr();
	        },
	        calculateTotalOpr(){
	        	let subOprTotal = 0;
	        	$.each(this.fields.embel_item, function(index, val){
	                if(val.unit_price !== ''){
	                    subOprTotal += parseFloat(val.unit_price);
	                }
	            });
	            subOprTotal = parseFloat(subOprTotal).toFixed(4);
	            this.summary.embel_cost = subOprTotal;
	            this.actSummary.embel_cost = subOprTotal;
	            this.calculateTotal();
	        },
	        calPerValue(k){
	        	let itemBom = this.categtoryType.bom;
	            let consumption = this.fields[itemBom][k].consumption;
	            if(consumption < 0){
	                $.notify('Consumption not less then 0', 'error');
	                consumption = 0;
	                this.fields[itemBom][k].consumption = consumption;
	            }
	            let price = this.fields[itemBom][k].precost_unit_price;
	            if(price < 0){
	                $.notify('Price not less then 0', 'error');
	                price = 0;
	                this.fields[itemBom][k].precost_unit_price = price;
	            }
	            let extraPercent = this.fields[itemBom][k].extra_percent;
	            let extraConsum = (consumption * extraPercent) / 100;
	            this.fields[itemBom][k].total = (parseFloat(extraConsum) + parseFloat(consumption)) * price;
	            this.calculateTotal();
	        },
	        calculateTotal(){
	        	let itemBom = this.categtoryType.bom;
	        	let itemCost = this.categtoryType.cost;
	            let subTotal = 0;
	            $.each(this.fields[itemBom], function(index, val){
	                if(val.total !== ''){
	                    subTotal += val.total;
	                }
	            });
	            subTotal = parseFloat(subTotal).toFixed(4);
	            this.summary[itemCost] = subTotal;
	            this.actSummary[itemCost] = subTotal;
	            this.caculateTotalFob()
	        },
	        closeModal(){
	        	$('.close').click();
	        }, 
	        singleFob(type, cat){
	        	let costfob = this.summary[cat] !== ''?this.summary[cat]:0;;
	        	let costActfob = this.actSummary[cat] !== ''?this.actSummary[cat]:0;;
	        	if(type === 'summary'){
	        		this.actSummary[cat] = this.summary[cat];
	        		costActfob = this.summary[cat];
	        	}
	        	let devifob = parseFloat(costfob) - parseFloat(costActfob);

	        	
	        	this.deviSummary[cat] = parseFloat(devifob).toFixed(4);
	        	
	        	if(devifob > 0){
	        		$("."+cat).addClass('bg-warning');
	        	}else{
	        		$("."+cat).addClass('bg-default');
	        	}

	        	this.caculateTotalFob();
	        },
	        caculateTotalFob(){
	        	let fob = 0;
	        	let actfob = 0;
	        	let totalFob = $.map(this.summary, function(value) {
	        		fob += value !== ''?parseFloat(value):0;
	        	});
	        	let totalActFob = $.map(this.actSummary, function(value) {
	        		actfob += value !== ''?parseFloat(value):0;
	        	});
	        	
	        	this.fields.total_fob = parseFloat(fob).toFixed(2);
	        	this.fields.total_confirm_fob = parseFloat(actfob).toFixed(2);
	        	this.fields.total_deviation = parseFloat(fob - actfob).toFixed(2);
	        },

	        subTotalCost() {
	        	if(this.categtoryType.name == 'fabric'){
	        		return this.summary.fabric_cost;
	        	}else if(this.categtoryType.name == 'trims'){
	        		return this.summary.trims_cost;
	        	}
	        },

	        saveTemplate() {
	        	$('.app-loader').show();
	            this.fields.summary = this.summary;
	            this.fields.confirm_summary = this.actSummary;
	            axios.post(this.url+'/merch/quick-costing', this.fields)
	            .then(response => {
	            	// console.log(response.data)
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
	        }
            
        },
        mounted(){
        	this.loader = true;
          	this.styleCostingPreview();
        	// let self = this;
        	// if(this.params.style !== ''){
        		
        	// }else{
         //    	self.fields.fabric_bom.push(self.items);
         //  		self.fields.trims_bom.push(self.items);
         //    	this.dates.uom = this.params.uom;

         //    	this.summary = self.params.summary;
         //  		self.actSummary = self.params.summary;
         //  		self.deviSummary = self.params.summary;
         //  		self.fields.embel_item = self.params.operation;
          		
         //  		this.loader = false;
        	// }
          	
          	$('[data-toggle="tooltip"]').tooltip();
          	this.fields.confirm_date = new Date().toISOString().substr(0, 10);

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
	.info-box1{
	    width: 100px;
	    border: 1px solid #d1d1d1;
	    border-radius: 5px;
	    padding: 5px;
	    text-align: center;
	    margin: 5px;
	}
	.info-box1 span{display: block;}
	.info-box1 span.number{
	    display: block;
	    font-size: 16px;
	    font-weight: 500;
	    color: #089eaf;
	}
	.autosuggest__results-item{
		text-align: left;
	}
	.table-quick thead tr th {
        background: #ceebee;
        position: sticky;
        top: 0;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    
    .quick-bom-table{
    	height:450px;
    	overflow: auto;
    }
</style>
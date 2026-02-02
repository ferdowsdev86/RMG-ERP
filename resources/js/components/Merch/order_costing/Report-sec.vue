<template>
	<div>
		<div class="panel">
			<div class="panel-body pt-0">
	          <div class="pageload" v-if="loader==true">
	          	<div class="panel w-100">
		          <div class="panel-body">
		            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
		          </div>
		        </div>
	          </div>
	          <div v-else class="price-quotation-section" id="price-quotation">
	            <div class="iq-card">
	                <div class="iq-card-header p-0 d-flex m-0 customize-header">
	                   <div class="iq-header-title w-100">
	                      	<a class="blue" @click="orderInfo"><h4 class="card-title capitalize inline">
		                        {{ data.order_info.order_code }} - Order Costing
		                    </h4></a>
	                   </div>
	                </div>
	                <div class="iq-card-body p-0">
	                	<div class="row" >
	                    	<div class="col-8 br-1">
	                    		<div class="cost_making">
	                    			<table class="table table-bordered table-hover table-fixed table-head item-table-head">
	                            		<thead>
		                                    <tr>
		                                        <th style="vertical-align: middle;" width="2%"> &nbsp; &nbsp; </th>
		                                        <th style="vertical-align: middle;" width="10%">Item</th>
		                                        <th style="vertical-align: middle;" width="10%">Depends</th>
		                                        <th style="vertical-align: middle;" width="20%">Supplier / Article</th>
		                                        <th style="vertical-align: middle;" width="12%">
		                                        	Width-Size /
			                                        <br>
			                                        Color-Shade
			                                    </th>
		                                        <th style="vertical-align: middle;" width="10%">Consumption</th>
		                                        <th style="vertical-align: middle;" width="8%">UOM</th>
		                                        <th style="vertical-align: middle;" width="10%">Unit Price</th>
		                                        <th style="vertical-align: middle;" width="8%">Total Price</th>
		                                    </tr>
		                                </thead>
		                                <tbody>
		                                	<tr class="type-active">
		                                		<td colspan="2"> 
		                                    		<h4 class="capilize">Fabric</h4> 
		                                    	</td>
		                                    	<td colspan="6">
		                                    		<div class="add_item_new">
		                                    			<button class="btn btn-sm btn-outline-success" @click="addItem('fabric')"><i class="ace-icon fa fa-plus f-16"></i> Add New Fabric</button>
		                                    		</div>

		                                    		<div class="check_section_item" v-if="area.fabric_check">
		                                    			<button class="btn btn-sm btn-outline-danger" @click="deleteItems('fabric')"><i class="las la-trash f-16"></i> Delete Item</button>

		                                    			<button class="btn btn-sm btn-outline-primary" @click="copyItems('fabric')"><i class="las la-copy f-16"></i> Copy Item</button>
		                                    		</div>
		                                    	</td>
		                                    	
		                                    	<td class="text-left fwb">{{ fields.summary.fabric_bom }}</td>
		                                    </tr>
		                                </tbody>
		                                <tbody is="draggable" :list="fields.fabric_bom" v-bind:element="'tbody'" v-on:move="rowMoved">
		                                    <tr v-for="(fab,k) in fields.fabric_bom" v-bind:key="k">
		                                    	<td class="">
		                                    		<div v-if="data.order.cost_ediable">
		                                    			<div class="custom-control custom-checkbox custom-control-inline move-checkbox" v-if="fab.booking_status=='0'">
							                              <input type="checkbox" class="custom-control-input" :id="'fabric-check-'+fab.mr_cat_item_id+fab.sl" v-model="area.fabric" :value="fab" @change="checkBoxChange('fabric')">
							                              <label class="custom-control-label" :for="'fabric-check-'+fab.mr_cat_item_id+fab.sl"></label>
							                           </div>
		                                    		</div>
		                                    	</td>
		                                    	<td>
		                                    		<a v-if="data.order.cost_ediable" data-toggle="tooltip" data-placement="top" title="" :data-original-title="fab.item_description"  class="blue" @click="updateItem(k, 'fabric')">{{ fab.item_name }}</a>
		                                    		<a v-else>{{ fab.item_name }}</a>
		                                    	</td>
		                                    	<td v-html="dependsOn(fab)"></td>
		                                    	<td> 
		                                    		{{ fab.supplier !==null?fab.supplier.text:'' }}
		                                    		<br>
		                                    		{{ fab.article !==null?fab.article.text:'' }}
		                                    	</td>
		                                    	<td> 
		                                    		{{ fab.size }}
		                                    		<br>
		                                    		{{ fab.color !==null?fab.color.text:'' }}
		                                    	</td>
		                                    	<td> {{ fab.unit_consumption }} </td>
		                                    	<td> {{ fab.unit_of_measurement !==null?fab.unit_of_measurement.measurement_name:'' }} </td>
		                                    	<td> <input type="number" v-model="fab.precost_unit_price" step="any" class="form-control" @input="calPriceValue(k, 'fabric_bom')" readonly> </td>
		                                    	<td> {{ fab.total }} </td>
		                                    </tr>
		                                </tbody>
		                                <tbody class="trims_cost_area">
		                                	<tr class="type-active">
		                                		<td colspan="2"> 
		                                    		<h4 class="capilize">Trims</h4> 
		                                    	</td>
		                                    	<td colspan="6">
		                                    		<div class="add_item_new">
		                                    			<button class="btn btn-sm btn-outline-success" @click="addItem('trims')"><i class="ace-icon fa fa-plus f-16"></i> Add New Trims</button>
		                                    		</div>

		                                    		<div class="check_section_item" v-if="area.trims_check">
		                                    			<button class="btn btn-sm btn-outline-danger" @click="deleteItems('trims')"><i class="las la-trash f-16"></i> Delete Item</button>

		                                    			<button class="btn btn-sm btn-outline-primary" @click="copyItems('trims')"><i class="las la-copy f-16"></i> Copy Item</button>
		                                    		</div>
		                                    	</td>
		                                    	
		                                    	<td class="text-left fwb">{{ fields.summary.trims_bom }}</td>
		                                    </tr>
		                                </tbody>
		                                <tbody is="draggable" :list="fields.trims_bom" v-bind:element="'tbody'" v-on:move="rowMoved">
		                                    <tr v-for="trims,k in fields.trims_bom" v-bind:key="k">
		                                    	<td>
		                                    		<!-- <button class="btn btn-sm btn-outline-danger" @click="removeRow('trims_bom', trims)"><i class="ace-icon fa fa-trash"></i></button> -->
		                                    		<div v-if="data.order.cost_ediable">
		                                    			<div class="custom-control custom-checkbox custom-control-inline move-checkbox" v-if="trims.booking_status=='0'">
							                              <input type="checkbox" class="custom-control-input" :id="'trims-check-'+trims.mr_cat_item_id+trims.sl" v-model="area.trims" :value="trims" @change="checkBoxChange('trims')">
							                              <label class="custom-control-label" :for="'trims-check-'+trims.mr_cat_item_id+trims.sl"></label>
							                           </div>
		                                    		</div>
		                                    	</td>
		                                    	<td>
		                                    		<a v-if="data.order.cost_ediable" data-toggle="tooltip" data-placement="top" title="" :data-original-title="trims.item_description" class="blue" @click="updateItem(k, 'trims')">{{ trims.item_name }}</a>
		                                    		<a v-else>{{ trims.item_name }}</a>
		                                    	</td>
		                                    	<td v-html="dependsOn(trims)"></td>
		                                    	<td> 
		                                    		{{ trims.supplier !==null?trims.supplier.text:'' }}
		                                    		<br>
		                                    		{{ trims.article !==null?trims.article.text:'' }}
		                                    	</td>
		                                    	<td> 
		                                    		{{ trims.size }}
		                                    		<br>
		                                    		{{ trims.color !==null?trims.color.text:'' }}
		                                    	</td>
		                                    	<td> {{ trims.unit_consumption }} </td>
		                                    	<td> {{ trims.unit_of_measurement !==null?trims.unit_of_measurement.measurement_name:'' }} </td>
		                                    	<td> <input type="number" v-model="trims.precost_unit_price" class="form-control" step="any" @input="calPriceValue(k, 'trims_bom')" readonly> </td>
		                                    	<td> {{ trims.total }} </td>
		                                    </tr>
		                                </tbody>
		                            </table>
	                    		</div>
	                    	</div>
	                    	<div class="col-4">
	                    		<div class="other_costing cost_making">
	                    			<table class="table table-bordered table-hover table-fixed table-head table-costing table-info">
	                            		<thead>
		                                    <tr class="type-active">
		                                        <th width="15%">Name</th>
		                                        <th width="10%">Com.(%)</th>
		                                        <th width="10%">UOM</th>
		                                        <th width="10%">Unit Price</th>
		                                        <th width="20%">Total Price</th>
		                                    </tr>
		                                </thead>
		                                <tbody>
		                                	<tr>
		                                    	<td colspan="4"><b>Fabric Cost</b></td>
		                                    	<td><b>{{ fields.summary.fabric_bom }}</b></td>
		                                    </tr>
		                                    
		                                    <tr>
		                                    	<td colspan="4"><b>Trims Cost</b></td>
		                                    	<td><b>{{ fields.summary.trims_bom }}</b></td>
		                                    </tr>
		                                    <!-- special operation -->
		                                    <tr v-for="(spo,k) in fields.spOper" :key="k">
		                                    	<td colspan="2"><b>{{ spo.opr_name }}</b></td>
		                                    	<td colspan="2">
		                                    		
				                                    <select v-model="spo.uom" class="form-control" @change="spOpChange(k)">
													    <option value="">Please Select</option>
													    <option v-for="u in data.getUom" v-bind:value="u.measurement_name">{{ u.measurement_name }}</option>
												  </select>
		                                    	</td>
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="spo.unit_price" @input="summaryChange" :id="'sp-input'+k" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><b>Testing Cost</b></td>
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.summary.testing_cost" @input="summaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><b>CM Cost</b></td>
		                                    	
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.summary.cm" @input="summaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><b>Commercial Cost</b></td>
		                                    	
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.summary.commercial_cost" @input="summaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><b>Inspection Cost</b></td>
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.summary.inspection_cost" @input="summaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><b>Freight Cost</b></td>
		                                    	
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.summary.freight_cost" @input="summaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><b>Courier Cost</b></td>
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.summary.courier_cost" @input="summaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><b>Certificate Cost</b></td>
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.summary.certificate_cost" @input="summaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><b>Common HO Cost</b></td>
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.summary.common_ho_cost" @input="summaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><b>TC Cost</b></td>
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.summary.tc_cost" @input="summaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="4"><h4 class="fwb">Net FOB</h4></td>
		                                    	<td><h4 class="fwb">{{ fields.to_summary.net_fob }}</h4></td>
		                                    </tr>
		                                    <tr>
		                                    	<td><b>Buyer FOB</b></td>
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.commission.buyer_comission_percent" @input="toSummaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    	<td>%</td>
		                                    	<td>
		                                    		<b>{{ fields.to_summary.buyer_per_price }}</b>
		                                    	</td>
		                                    	<td><b>{{ fields.to_summary.buyer_fob }}</b></td>
		                                    </tr>
		                                    <tr>
		                                    	<td><b>Agent FOB</b></td>
		                                    	<td>
		                                    		<input type="number" step="any" class="form-control" v-model="fields.commission.agent_comission_percent" @input="toSummaryChange" :readonly="data.order.cost_ediable === false">
		                                    	</td>
		                                    	<td>%</td>
		                                    	<td><b>{{ fields.to_summary.agent_per_price }}</b></td>
		                                    	<td><b>{{ fields.to_summary.agent_fob }}</b></td>
		                                    </tr>
		                                    <tr>
		                                    	<td colspan="2" class="tsticky-bottom"><h4 class="fwb">Total FOB</h4></td>
		                                    	<td colspan="2" class="tsticky-bottom"><strong class="fwb">CPM : <strong v-html="calculateCpm">0</strong></strong></td>
		                                    	<td class="tsticky-bottom"><h4 class="fwb">{{ fields.to_summary.total_fob }}</h4></td>
		                                    </tr>
		                                </tbody>
		                            </table>
	                    		</div>
	                    		<!-- <div class="action_section">
	                    			<div style="display:flex;justify-content: center;">
		                    			<div class="info-box">
											<h4>Total FOB</h4>
											<span class="number">
												{{ fields.total_confirm_fob }}
											</span>
										</div>
									</div>
	                    		</div> -->
	                    		<hr>
	                    		<div class="action_but_section">
	                    			<div v-if="data.order.costing_status === '0' || re_approval === '1' || data.order.costing_status === '3'" class="submit-invoice invoice-save-btn">
	                                    <div v-if="data.order.costing_status === '0' || data.order.costing_status === '3'">
	                                    	<button type="button" class="btn btn-outline-primary" @click="saveCosting"> <i class="fa fa-save"></i> Save for Draft</button> 
	                                    	<button type="button" class="btn btn-outline-success pull-right" @click="saveAppCosting('approval')"> <i class="fa fa-save"></i> Save For Approval</button> 
	                                    </div>
	                                    <div v-if="re_approval === '1'">
	                                    	<h5 class="text-red">Since the authorized FOB and the current FOB do not match, the current FOB must be re-authorized</h5>
	                                    	<button type="button" class="btn btn-outline-success pull-right" @click="saveAppCosting('re-approval')"> <i class="fa fa-save"></i> Save For Re-Approval</button>

	                                    </div>
	                                </div>
	                                <div v-else-if="data.order.costing_status === '1'">
	                                	<button type="button" class="btn btn-outline-primary" @click="saveAppCosting('approval')"> <i class="fa fa-save"></i> Save for Change</button> 
	                                </div>
	                                <div v-else-if="data.order.costing_status === '2'">
	                                	<h5 class="text-yellow">Pending approval of this order costing, please contact <strong>{{ data.order_info.costing_history.notified_users }}</strong>.</h5>
	                                </div>
	                                
	                                <div v-if="data.order.costing_status === '3'">
	                                	<br>
	                                	<h5 class="text-danger">{{ data.order_info.costing_history.user_name }} rejecting this order because, </h5><b class="text-danger">{{ data.order_info.costing_history.comment }}.</b>
	                                </div>
	                                <div v-html="cpmMessage"></div>
	                    		</div>
	                    	</div>
	                    </div>
	                </div>
	            </div>
	          </div>
	        </div>
		</div>

        <!-- add item modal -->
        <div class="modal fade apps-modal apps-data-modal" id="addNewItemModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 70%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Add New Item for {{ bom_title }}</h4>
                        <hr>
                        <div class="item_section">
		                    <div class="row">
		                    	<div class="col-2 br-1">
		                    		<div class="form-group mb-2 report-section-fixed1">
			                            <label for="" class="m-0 fwb"><h5>Optional Column </h5></label> 
			                            <hr class="mt-2"> 
			                            <div v-if="data.order.cost_ediable" class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column, k in availColumn">
			                                <input type="checkbox" :value="k" :id="k" class="custom-control-input bg-primary" @change="avaiColumnChagne(k)"> 
			                                <label :for="k" class="custom-control-label capitalize">{{ k }} Cost</label>
			                            </div>
			                        </div>
			                        <hr>
			                        <div class="form-group mb-2 report-section-fixed1">
			                            <label for="" class="m-0 fwb"><h5>Dependency </h5></label> 
			                            <hr class="mt-2"> 
			                            <div class="custom-control custom-radio custom-radio-color-check" v-for="column, k in dependencyColumn">
			                                <input type="radio" :value="k" :id="'new'+k" class="custom-control-input bg-primary" name="new_dependent_on" v-model="newItem.depends_on"> 
			                                <label :for="'new'+k" class="custom-control-label capitalize">{{ column }}</label>
			                            </div>
			                        </div>
		                    	</div>
		                    	<div class="col-10">
		                    		<div class="row">
		                    			<div class="col">
		                    				<div class="form-group has-float-label has-required">
		                    					<vue-autosuggest
		                                        v-model="newItem.item_name"
		                                        :suggestions="filteredOptionsItem"
		                                        @input="onItemChange('newItem')"
		                                        @selected="onSelected"
		                                        :get-suggestion-value="getItemValue"
		                                        :input-props="{id:'bom_item', placeholder:'Item Name', class:'form-control'}">
		                                        <div slot-scope="{suggestion}" style="display: flex; align-items: center;">
		                                          	<div style="{ display: 'flex', color: 'navyblue'}">{{suggestion.item.item_name}}</div>
		                                        </div>
		                                    	</vue-autosuggest> 
		                    					<label for="item">Item</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<textarea id="remarks" v-model="newItem.item_description" rows="2" class="form-control" placeholder="Type Item Description... "></textarea>
		                    					<label for="description">Item Description</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
		                    					<v-select v-model="newItem.supplier" :options="getSupplier" label="text" placeholder="Choose..." @input="onSupplierChange('newItem')" id="item-supplier">
			                                        <template slot="option.id" slot-scope="option">
			                                          <div style="display: flex; align-items: baseline">
			                                            <p>{{ option.text }}</p>
			                                          </div>
			                                        </template>
			                                    </v-select>
		                    					<label for="supplier">Supplier</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<v-select v-model="newItem.article" :options="getArticle" label="text" placeholder="Choose..." id="item-article">
			                                        <template slot="option.id" slot-scope="option">
			                                          <div style="display: flex; align-items: baseline">
			                                            <p>{{ option.text }}</p>
			                                          </div>
			                                        </template>
			                                    </v-select>
		                    					<label for="article">Article</label>
		                    				</div>
		                    				
		                    			</div>
		                    			<div class="col">
		                    				<div class="form-group has-float-label">
		                    					<v-select v-model="newItem.color" :options="data.getColor" label="text" placeholder="Choose..." id="item-color">
			                                        <template slot="option.id" slot-scope="option">
			                                          <div style="display: flex; align-items: baseline">
			                                            <p>{{ option.text }}</p>
			                                          </div>
			                                        </template>
			                                    </v-select>
		                    					<label for="item-color"> {{ categtoryType.category === '1'?'Color':'Shade' }}</label>
		                    				</div>
		                    				<div class="form-group has-float-label" v-if="newItem.item_name === 'Zipper'">
		                    					<input type="text" class="form-control" v-model="newItem.garment_size">
		                    					<label for="garment-size">Garment Size</label>
		                    				</div>
		                    				<div class="form-group has-float-label" v-if="newItem.item_name === 'Thread'">
		                    					<input type="text" id="tex-count" class="form-control" v-model="newItem.tex_count">
		                    					<label for="tex-count">Tex/Count</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<input v-if="newItem.item_name === 'Thread'" id="length" type="text" class="form-control" v-model="newItem.size" @input="calPerValue('newItem')">
		                    					<input v-else type="text" class="form-control" v-model="newItem.size">
		                    					<label for="length">
		                    						<span v-if="categtoryType.category === '1'">Width</span>
		                    						<span v-else-if="newItem.item_name === 'Zipper'">Zipper Measurements</span>
		                    						<span v-else-if="newItem.item_name === 'Thread'">Tex/Count Length(mtr)</span>
		                    						<span v-else>Size</span>
		                    					</label>

		                    				</div>

		                    				<div class="form-group has-float-label" v-if="categtoryType.category !== '1' && newItem.item_name === 'Thread'">
		                    					<v-select v-model="newItem.thread_brand" :options="getThreadBrand" placeholder="Choose..." id="item-thread-brand">
			                                    </v-select>
		                    					<label for="thread_brand">Thread Brand</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required" v-if="newItem.item_name === 'Zipper'">
		                    					<v-select v-model="newItem.zipper_type" :options="zipperTypeColumn" placeholder="Choose..." label="key" :reduce="(report_type) => report_type.value" required id="item-zipper-type">
			                                    </v-select>
		                    					<label for="zipper-type">Zipper Type</label>
		                    				</div>

		                    				<div class="form-group has-float-label has-required">
		                    					<v-select v-model="newItem.unit_of_measurement" :options="data.getUom" label="measurement_name" placeholder="Choose..." required id="item-uom" @input="calPerValue('newItem');">
			                                        <template slot="option.id" slot-scope="option">
			                                          <div style="display: flex; align-items: baseline">
			                                            <p>{{ option.measurement_name }}</p>
			                                          </div>
			                                        </template>
			                                    </v-select>
		                    					<label for="uom">UOM</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
		                    					<input type="text" id="consumption" class="form-control" v-model="newItem.consumption" @input="calPerValue('newItem')">
		                    					<label for="consumption">Consumption</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
		                    					<input type="text" class="form-control" v-model="newItem.extra_percent" @input="calPerValue('newItem')">
		                    					<label for="size">Extra (%)</label>
		                    				</div>
		                    			</div>
		                    			<div class="col">
		                    				<div class="form-group has-float-label has-required">
		                    					<input type="text" class="form-control" v-model="newItem.extra_qty" readonly>
		                    					<label for="extra_qty">Extra Quantity</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<input type="text" class="form-control" v-model="newItem.unit_consumption" readonly>
		                    					<label for="size">Unit Consumption</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
		                    					<input type="number" class="form-control" v-model="newItem.garments_qty" @input="calPerValue('newItem')" id="garment-qty" required>
		                    					<label for="garment-qty">Garment Qty</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<v-select v-model="newItem.bom_term" :options="getTerms" placeholder="Choose..." >
			                                    </v-select>
		                    					<label for="color">Terms</label>
		                    				</div>
		                    				
		                    				<div class="form-group has-float-label" v-if="availColumn.fob || newItem.precost_fob > 0">
		                    					<input type="text" class="form-control" v-model="newItem.precost_fob" @input="calPerValue('newItem')">
		                    					<label for="size">FOB Price</label>
		                    				</div>
		                    				<div class="form-group has-float-label" v-if="availColumn.lc || newItem.precost_lc > 0">
		                    					<input type="text" class="form-control" v-model="newItem.precost_lc" @input="calPerValue('newItem')">
		                    					<label for="size">L/C Price</label>
		                    				</div>
		                    				<div class="form-group has-float-label" v-if="availColumn.freight || newItem.precost_freight > 0">
		                    					<input type="text" class="form-control" v-model="newItem.precost_freight" @input="calPerValue('newItem')">
		                    					<label for="size">Freight Price</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
		                    					<div v-if="data.order.cost_ediable">
		                    						<input v-if="newItem.precost_fob > 0 || newItem.precost_lc > 0 || newItem.precost_freight > 0" type="text" class="form-control" v-model="newItem.precost_unit_price" required @input="calPerValue('newItem')" readonly>
		                    						<input v-else type="text" class="form-control" v-model="newItem.precost_unit_price" required @input="calPerValue('newItem')">
		                    					</div>
		                    					<div v-else>
		                    						<input type="text" class="form-control" v-model="newItem.precost_unit_price" required @input="calPerValue('newItem')" readonly>
		                    					</div>

		                    					<label for="size">Unit Price <span v-if="categtoryType.category !== '1' && newItem.item_name === 'Thread'">(Cone)</span></label>
		                    				</div>
		                    			</div>
		                    		</div>
		                    	</div>
		                    </div>
		                </div> 
		                <hr>
		                <div class="row">
		                    <div class="col-sm-3">
		                    </div>
		                    <div class="col-sm-6 pr-0">
                                <div style="display: flex; justify-content: center;">
                                	<div class="info-box1 has-float-text">

                                		<!-- <p>Total Price</p>  -->
                                		<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Price"  class="number fwb">{{ newItem.total }}</a>
                                		<p><b>Total Price</b></p>
									</div>

                                	<div class="info-box1 has-float-text">
                                		<a v-if="newItem.item_name === 'Thread' && newItem.unit_of_measurement.measurement_name === 'Cone'" data-toggle="tooltip" data-placement="top" title="" :data-original-title="cone_requ" class="number">{{ newItem.required_qty }}</a>
                                		<a v-else data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Required Quantity"  class="number">{{ newItem.required_qty }}</a>

                                		<p v-if="newItem.item_name === 'Thread' && newItem.unit_of_measurement.measurement_name === 'Cone'">Cone Qty</p>
                                		<p v-else>Required Qty</p>
									</div>
                                	<div class="info-box1 has-float-text">

                                		<!-- <p>Total Price</p>  -->
                                		<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Value Price"  class="number">{{ newItem.total_value }}</a>
                                		<p>Total Value</p>
									</div>
								</div>
		                    </div>
		                    <div class="col-sm-3 pl-0">
		                        <div class="submit-invoice invoice-save-btn pull-right">
		                            <button type="button" class="btn btn-outline-success" @click="okModal"> <i class="fa fa-check"></i> OK &nbsp; </button> 
		                        </div>
		                    </div>
		                </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- update item modal -->
        <div class="modal fade apps-modal apps-data-modal" id="updateItemModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 70%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Update Item for {{ bom_title }}</h4>
                        <hr>
                        <div class="item_section">
		                    <div class="row">
		                    	<div class="col-2 br-1">
		                    		<div class="form-group mb-2 report-section-fixed1" v-if="upItem.booking_status=='0'">
			                            <label for="" class="m-0 fwb"><h5>Optional Column </h5></label> 
			                            <hr class="mt-2"> 
			                            <div class="custom-control custom-checkbox custom-checkbox-color-check " v-for="column, k in availColumn">
			                                <input type="checkbox" :value="'update'+k" :id="'update'+k" class="custom-control-input bg-primary" @change="avaiColumnChagne(k)"> 
			                                <label :for="'update'+k" class="custom-control-label capitalize">{{ k }} Cost</label>
			                            </div>
			                        </div>
			                        <hr>
			                        <div class="form-group mb-2 report-section-fixed1">
			                            <label for="" class="m-0 fwb"><h5>Dependency </h5></label> 
			                            <hr class="mt-2"> 
			                            <div class="custom-control custom-radio custom-radio-color-check" v-for="column, k in dependencyColumn">
			                                <input type="radio" :value="k" :id="'update'+k" class="custom-control-input bg-primary" name="update_dependent_on" v-model="upItem.depends_on" :disabled="upItem.booking_status=='0' ? false : true" > 
			                                <label :for="'update'+k" class="custom-control-label capitalize">{{ column }}</label>
			                            </div>
			                        </div>
		                    	</div>
		                    	<div class="col-10">
		                    		<div class="row">
		                    			<div class="col">
		                    				<div class="form-group has-float-label has-required">
		                    					<vue-autosuggest v-if="upItem.booking_status=='0'"
		                                        v-model="upItem.item_name"
		                                        :suggestions="filteredOptionsItem"
		                                        @input="onItemChange('upItem')"
		                                        @selected="onSelectedUpdate"
		                                        :get-suggestion-value="getItemValue"
		                                        :input-props="{id:'bom_item', placeholder:'Item Name', class:'form-control'}">
		                                        <div slot-scope="{suggestion}" style="display: flex; align-items: center;">
		                                          	<div style="{ display: 'flex', color: 'navyblue'}">{{suggestion.item.item_name}}</div>
		                                        </div>
		                                    	</vue-autosuggest> 
		                                    	<input v-else type="text" v-model="upItem.item_name" readonly class="form-control">
		                    					<label for="item">Item</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<textarea id="remarks" v-model="upItem.item_description" rows="2" class="form-control" placeholder="Type Item Description... " :readonly="upItem.booking_status=='0' ? false : true"></textarea>
		                    					<label for="description">Item Description</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
		                    					<v-select v-model="upItem.supplier" :options="getSupplier" label="text" placeholder="Choose..." @input="onSupplierChange('upItem')" id="item-update-supplier">
			                                        <template slot="option.id" slot-scope="option">
			                                          <div style="display: flex; align-items: baseline">
			                                            <p>{{ option.text }}</p>
			                                          </div>
			                                        </template>
			                                    </v-select>
		                    					<label for="supplier">Supplier</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<v-select v-model="upItem.article" :options="getArticle" label="text" placeholder="Choose..." id="item-update-article">
			                                        <template slot="option.id" slot-scope="option">
			                                          <div style="display: flex; align-items: baseline">
			                                            <p>{{ option.text }}</p>
			                                          </div>
			                                        </template>
			                                    </v-select>
		                    					<label for="article">Article</label>
		                    				</div>
		                    				
		                    			</div>
		                    			<div class="col">
		                    				<div class="form-group has-float-label">
		                    					<v-select v-model="upItem.color" :options="data.getColor" label="text" placeholder="Choose..." :disabled="upItem.booking_status=='0' ? false : true" id="update-item-color">
			                                        <template slot="option.id" slot-scope="option">
			                                          <div style="display: flex; align-items: baseline">
			                                            <p>{{ option.text }}</p>
			                                          </div>
			                                        </template>
			                                    </v-select>
		                    					<label for="update-item-color"> {{ categtoryType.category === '1'?'Color':'Shade' }}</label>
		                    				</div>
		                    				<div class="form-group has-float-label" v-if="upItem.item_name === 'Zipper'">
		                    					<input type="text" class="form-control" v-model="upItem.garment_size" :readonly="upItem.booking_status=='0' ? false : true">
		                    					<label for="update-garment-size">Garment Size</label>
		                    				</div>
		                    				<div class="form-group has-float-label" v-if="upItem.item_name === 'Thread'">
		                    					<input type="text" class="form-control" id="update-tex-count" v-model="upItem.tex_count" :readonly="upItem.booking_status=='0' ? false : true">
		                    					<label for="update-tex-count">Tex/Count</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<input v-if="upItem.item_name === 'Thread'" id="update-length" type="text" class="form-control" v-model="upItem.size" @input="calPerValue('upItem')" :readonly="upItem.booking_status=='0' ? false : true">
		                    					<input v-else type="text" class="form-control" v-model="upItem.size" :readonly="upItem.booking_status=='0' ? false : true">
		                    					<label for="update-length">
		                    						<span v-if="categtoryType.category === '1'">Width</span>
		                    						<span v-else-if="upItem.item_name === 'Zipper'">Zipper Measurements</span>
		                    						<span v-else-if="upItem.item_name === 'Thread'">Tex/Count Length(mtr)</span>
		                    						<span v-else>Size</span>
		                    					</label>
		                    				</div>
		                    				<div class="form-group has-float-label" v-if="categtoryType.category !== '1' && upItem.item_name === 'Thread'">
		                    					<v-select v-model="upItem.thread_brand" :options="getThreadBrand" placeholder="Choose..." id="item-thread-brand" :disabled="upItem.booking_status=='0' ? false : true">
			                                    </v-select>
		                    					<label for="thread_brand">Thread Brand</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required" v-if="upItem.item_name === 'Zipper'">
		                    					<v-select v-model="upItem.zipper_type" :options="zipperTypeColumn" placeholder="Choose..." label="key" :reduce="(report_type) => report_type.value" required id="update-zipper-type">
			                                    </v-select>
		                    					<label for="update-zipper-type">Zipper Type</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
		                    					<v-select v-model="upItem.unit_of_measurement" :options="data.getUom" label="measurement_name" placeholder="Choose..." required id="item-update-uom" @input="calPerValue('upItem')" :disabled="upItem.booking_status=='0' ? false : true">
			                                        <template slot="option.id" slot-scope="option">
			                                          <div style="display: flex; align-items: baseline">
			                                            <p>{{ option.measurement_name }}</p>
			                                          </div>
			                                        </template>
			                                    </v-select>
		                    					<label for="uom">UOM</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
												<input type="text" class="form-control" id="update-consumption" v-model="upItem.consumption" @input="calPerValue('upItem')"
													:readonly="upItem.booking_status=='0' ? false : true">
		                    					<label for="update-consumption">Consumption</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
		                    					<input type="text" class="form-control" v-model="upItem.extra_percent" @input="calPerValue('upItem')" :readonly="upItem.booking_status=='0' ? false : true">
		                    					
		                    					<label for="size">Extra (%)</label>
		                    				</div>
		                    			</div>
		                    			<div class="col">
		                    				<div class="form-group has-float-label has-required">
		                    					<input type="text" class="form-control" v-model="upItem.extra_qty" readonly>
		                    					<label for="extra_qty">Extra Quantity</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<input type="text" class="form-control" v-model="upItem.unit_consumption" readonly>
		                    					<label for="size">Unit Consumption</label>
		                    				</div>
		                    				<div class="form-group has-float-label has-required">
		                    					<input type="number" class="form-control" v-model="upItem.garments_qty" @input="calPerValue('upItem')" id="update-garment-qty" required :readonly="upItem.booking_status=='0' ? false : true">
		                    					<label for="update-garment-qty">Garments Qty</label>
		                    				</div>
		                    				<div class="form-group has-float-label">
		                    					<v-select v-model="upItem.bom_term" :options="getTerms" placeholder="Choose..." :disabled="upItem.booking_status=='0' ? false : true">
			                                    </v-select>
		                    					<label for="color">Terms</label>
		                    				</div>
		                    				
		                    				<div v-if="upItem.booking_status=='0'">
		                    					<div class="form-group has-float-label" v-if="availColumn.fob || upItem.precost_fob > 0">
			                    					<input type="text" class="form-control" v-model="upItem.precost_fob" @input="calPerValue('upItem')">
			                    					<label for="size">FOB Price</label>
			                    				</div>
			                    				<div class="form-group has-float-label" v-if="availColumn.lc || upItem.precost_lc > 0">
			                    					<input type="text" class="form-control" v-model="upItem.precost_lc" @input="calPerValue('upItem')">
			                    					<label for="size">L/C Price</label>
			                    				</div>
			                    				<div class="form-group has-float-label" v-if="availColumn.freight || upItem.precost_freight > 0">
			                    					<input type="text" class="form-control" v-model="upItem.precost_freight" @input="calPerValue('upItem')">
			                    					<label for="size">Freight Price</label>
			                    				</div>
			                    				<div class="form-group has-float-label has-required">
			                    					<input v-if="upItem.precost_fob > 0 || upItem.precost_lc > 0 || upItem.precost_freight > 0" type="text" class="form-control" v-model="upItem.precost_unit_price" required @input="calPerValue('upItem')" readonly>
			                    					<input v-else type="text" class="form-control" v-model="upItem.precost_unit_price" required @input="calPerValue('upItem')" >
			                    					<label for="size">Unit Price <span v-if="categtoryType.category !== '1' && upItem.item_name === 'Thread'">(Cone)</span></label>
			                    				</div>
		                    				</div>
		                    				<div v-else>
		                    					<input type="text" class="form-control" v-model="upItem.precost_unit_price" readonly>
		                    				</div>
		                    			</div>
		                    		</div>
		                    	</div>
		                    </div>
		                </div> 
		                
		                <div class="row">
		                	<div class="col-sm-3">
		                    </div>
		                    <div class="col-sm-6 pr-0">
                                <div style="display: flex; justify-content: center;">
                                	<div class="info-box1 has-float-text">
                                		<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Price"  class="number fwb">{{ upItem.total }}</a>
                                		<p><b>Total Price</b></p>
									</div>
                                	<div class="info-box1 has-float-text">
                                		<a v-if="upItem.item_name === 'Thread' && upItem.unit_of_measurement.measurement_name === 'Cone'" data-toggle="tooltip" data-placement="top" title="" :data-original-title="cone_requ" class="number">{{ upItem.required_qty }}</a>
                                		<a v-else data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Required Quantity"  class="number">{{ upItem.required_qty }}</a>
                                		
                                		<p v-if="upItem.item_name === 'Thread' && upItem.unit_of_measurement.measurement_name === 'Cone'">Cone Qty</p>
                                		<p v-else>Required Qty</p>
									</div>
                                	
                                	<div class="info-box1 has-float-text">
                                		<a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Value Price"  class="number">{{ upItem.total_value }}</a>
                                		<p>Total Value</p>
									</div>
								</div>
		                    </div>
		                    <div class="col-sm-3 pl-0">
		                        <div class="submit-invoice invoice-save-btn pull-right">
		                            <button type="button" class="btn btn-outline-success" @click="updateModal"> <i class="fa fa-check"></i> OK &nbsp; </button> 
		                        </div>
		                    </div>
		                	
		                </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- order info modal -->
        <div class="modal fade apps-modal apps-data-modal" id="orderInfoModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 70%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Order Info - {{ data.order_info.order_code }} </h4>
                        <hr>
                        <div class="item_section">
		                    <table class="table custom-font-table detailTable table-bordered" width="50%" cellpadding="0" cellspacing="0" border="0">
		                      <tr>
		                        <td width="180">Internal Order No :</td>
		                        <th id="order_code">{{ data.order_info.order_code }}</th>
		                        <td width="180">Order Quantity :</td>
		                        <th class="border-0">{{ data.order_info.order_qty }}</th>
		                      </tr>
		                      <tr>
		                      	<td width="180">Buyer :</td>
		                        <th class="border-0">{{ data.order_info.buyer_name }}</th>
		                        <td width="180">Reference No :</td>
		                        <th>{{ data.order_info.order_ref_no }}</th>
		                      </tr>
		                      <tr>
		                      	<td width="180">Unit :</td>
		                        <th>{{ data.order_info.unit_name }}</th>
		                        <td width="180">Delivery Date:</td>
		                        <th>{{ data.order_info.order_delivery_date }}</th>
		                      </tr>
		                      <tr>
		                        <td width="180">Season :</td>
		                        <th>{{ data.order_info.season_name }}</th>
		                        <td width="180">Style No :</td>
		                        <th>{{ data.order_info.style_info.stl_no }}</th>
		                      </tr>

		                  </table>
		                </div> 
                    </div>
                </div>
            </div>
        </div>

	</div>
</template>

<script>
    import moment from 'moment'
    import draggable from 'vuedraggable'
    export default {
        name: "Order-Costing-Report",
        data() {
          return {
          	url: window.location.origin,
            fields: {
            	type:'draft',
            	order_id:'',
            	fabric_bom: [],
            	trims_bom: [],
            	summary: {},
            	to_summary: {},
            	commission: {},
            	remove_bom: []
            },
            
            bom_title: '',
            emptyItem:{
            	id:null,
            	item_name: '',
                item_description: '',
                mr_material_category_mcat_id: '',
                mr_cat_item_id: '',
                clr_id: '',
                size: '',
                color: {},
                supplier: {},
                article: {},
                unit_of_measurement: {},
                mr_supplier_sup_id: '',
                mr_article_id: '',
                uom: '',
                depends_on: '0',
                extra_qty: '0',
                unit_consumption: '0',
                garments_qty: '0',
                required_qty: '0',
                garment_size: '',
                tex_count: '',
                consumption: '0',
                extra_percent: "5",
                bom_term: "",
                precost_fob: "0",
                precost_lc: "0",
                precost_freight: "0",
                precost_req_qty: "0",
                precost_unit_price: "0",
                precost_value: "0",
                thread_brand: "",
                total:"0",
                total_value:"0",
                booking_status:"0",
                zipper_type:'0'
            },
            newItem:{},
            upItem:{},
            datas:[],
            getCategorytems: [],
            getTypeItems: [],
            getSupplier: [],
            getArticle: [],
            getUom: [],
            cone_requ:0,
            getThreadBrand: [],
            getTerms: ['FOB', 'C&F', 'EXW'],
            availColumn: {
            	'fob': false,
            	'lc': false,
            	'freight': false,
            },
            dependencyColumn: {
            	'1': 'Color',
            	'2': 'Size',
            	'3': 'Color & Size',
            	'4': 'Country',
            	'5': 'PO',
            	'6': 'Waist Wise',
            	'0': 'None',
            },
            dependencyTrimsColumn: [
                { key: "0", value: "None" },
                { key: "1", value: "Color" },
                { key: "2", value: "Size" },
                { key: "3", value: "Color & Size" },
                { key: "5", value: "PO & Color & Size" },
                { key: "4", value: "Country" },
                { key: "6", value: "Waist Wise" },
                { key: "7", value: "PO No" },
                { key: "8", value: "Custom" },
            ],
            dependencyFabricColumn: [
                { key: "0", value: "None" },
                { key: "1", value: "Color" },
            ],
            zipperTypeColumn: [
                { key: "Waist", value: "0" },
                { key: "Insem", value: "1" },
                { key: "Single Color", value: "2" },
            ],
            categtoryType:{},
            area:{
            	fabric:[],
            	trims:[],
            	fabric_check: false,
            	trims_check: false
            },
            loader:true,
            lock_status:false,
            input_status: '',
            old_fob: 0,
            re_approval:0
          }
        },
        props:['data'],
        components: {
            draggable,
        },
        computed: {
	        filteredOptionsItem() {
		        return [{ 
	              	data: this.getTypeItems.filter(option => {
	                	return option.item_name.toLowerCase();
	              	})
	            }];
	        },
	        calculateCpm(){
	        	let cpm = parseFloat(this.fields.summary.cm/this.data.order_info.style_info.stl_smv).toFixed(2);
	        	if(cpm < .04){
	        		return '<span class="text-red">'+cpm+'</span>'
	        	}
		    	return cpm;
		    },
		    cpmMessage(){
		    	let cpm = parseFloat(this.fields.summary.cm/this.data.order_info.style_info.stl_smv).toFixed(2);
		    	if(cpm < .04){
		    		return '<br><h5 class="text-danger">CPM is less then .04, top management approval needed!</h5><br>'
		    	}
		    	return '';
		    }
	    },
	    created(){
	    	if(this.data.order.costing_status === '1'){
	    		this.lock_status = false;
	    		this.input_status = 'readonly';
	    	}else{
	    		this.lock_status = true;
	    		this.input_status = '';
	    	}
        },
        methods:{
            orderCostingPreview(){
            	this.getThreadBrand = this.data.getThreadBrand;
              	let showUrl = this.url+'/merch/order-costing-by-single-order';
              	axios.get(showUrl, {
                  params: {
                    order_id: this.data.id,
                    order_qty: this.data.order.order_qty
                  }
              	})
              	.then(response => {
              		// console.log(response.data);
                  	if(response.data.type === 'success'){
                  		// this.datas = response.data.value;
                  		this.fields.fabric_bom = response.data.value.fabrics;
                  		// this.fields.fabric_bom.push(this.items);
                  		this.fields.trims_bom = response.data.value.trims;
                  		// this.fields.trims_bom.push(this.items);
                  		this.fields.summary = response.data.summary;
                  		this.fields.to_summary = response.data.to_summary;
                  		this.fields.commission = (response.data.commission);
                  		
                  		this.fields.spOper = response.data.value.operation;
                  		// this.caculateTotalFob();
                  		this.old_fob = this.fields.to_summary.total_fob;
                  		this.summaryChange();
                  	}
                  	setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
                  	setTimeout(() => this.loader = false, 200);
                  	if(this.data.id !== ''){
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
            
	        removeRow(field, bom) {

	            var idx = this.fields[field].indexOf(bom);
	            if (idx > -1) {
	                this.fields[field].splice(idx, 1);
	                if(typeof bom.id !== 'undefined'){
		        		this.fields.remove_bom.push({ id: bom.id });
		        	}
	            }
	            this.calculateCatTotal(field)
	        },
	        onItemChange(type){
	            if(this[type].item_name.length > 0 && this[type].item_name !== ' '){
	                axios.get(this.url+'/merch/search/ajax-bom-item-search', {
	                    params: {
	                    	keyvalue: this[type].item_name,
		                    category: this.categtoryType.category
	                    }
	                })
	                .then(response => {
	                    if(response.data.type === 'success'){
	                        let resultArray = $.map(response.data.value, function(value, index) { return [value]; });

	                        this.getTypeItems = resultArray;
	                        this.getSupplier = response.data.supplier;
	                    }else{
	                        $.notify(response.data.message, response.data.type);
	                        this.getTypeItems = [];
	                    }
	                })
	            }else{
	                this.getTypeItems = [];
	            }
	        },
	        onSelected(item) {
	        	if(item !== null){
	        		this.newItem.mr_cat_item_id = item.item.mr_cat_item_id;
	        		this.newItem.mcat_id = item.item.mcat_id;
	        		this.newItem.item_name = item.item.item_name;
	        		this.newItem.depends_on = item.item.dependent_on;
	        	}
	        	
		    },
		    onSelectedUpdate(item) {
	        	if(item !== null){
	        		this.upItem.mr_cat_item_id = item.item.mr_cat_item_id;
	        		this.upItem.mcat_id = item.item.mcat_id;
	        		this.upItem.item_name = item.item.item_name;
	        	}
	        	
		    },
	        getItemValue(suggestion) {
	            let k = this.selectedKey;
	            let itemBom = this.categtoryType.bom;
	            this.fields[itemBom][k] = suggestion.item;
	            // this.calculateTotal();
	            return suggestion.item.item_name;
	        },
	        
	        calPerValue(type){
	        	let consumption = this[type].consumption??0;
	        	let extraPercent = this[type].extra_percent??0;
	        	let fob = this[type].precost_fob??0;
	        	let lc = this[type].precost_lc??0;
	        	let freight = this[type].precost_freight??0;
	        	let price = this[type].precost_unit_price??0;
	        	let garmentQty = this[type].garments_qty??0;

	            let extraConsum = parseFloat((consumption * extraPercent) / 100).toFixed(4);

	           	this[type].extra_qty = extraConsum;
	           	this[type].unit_consumption = parseFloat(parseFloat(extraConsum) + parseFloat(consumption)).toFixed(4);
	           	let totalPrice = parseFloat(fob) + parseFloat(lc) + parseFloat(freight);
	           	if(totalPrice > 0){
	           		this[type].precost_unit_price = totalPrice;
	           	}else{
	           		totalPrice = price;
	           	}
	            this[type].total = parseFloat(this[type].unit_consumption * totalPrice).toFixed(4);
	            if(this[type].item_name === 'Thread'){
	            	let size = this[type].size??0;
	            	if(this[type].unit_of_measurement.measurement_name === 'Cone' && size > 0){
	            		// this[type].required_qty = parseFloat((garmentQty * this[type].unit_consumption) / size).toFixed(4);
	            		this.cone_requ = parseFloat((garmentQty * this[type].unit_consumption) / size).toFixed(4);
	            		this[type].required_qty = Math.ceil((garmentQty * this[type].unit_consumption) / size);
	            	}else{
	            		this[type].required_qty = parseFloat(garmentQty * this[type].unit_consumption).toFixed(4);
	            	}
	            	if(size > 0){
	            		this[type].total = parseFloat((this[type].unit_consumption * totalPrice) / size).toFixed(4);
	            	}
	            	
	            	// this[type].total_value = parseFloat(this[type].total * garmentQty).toFixed(4);
	            }else{
	            	this[type].required_qty = parseFloat(garmentQty * this[type].unit_consumption).toFixed(4);
	            }
	            this[type].total_value = parseFloat(totalPrice * this[type].required_qty).toFixed(4);
	            if(type == 'upItem'){
	            	this.calculateCatTotal(this.categtoryType.bom);
	            }
	            // this.calculateTotal();
	            // this.summaryChange();
	        },
	        calPriceValue(k, cat){
	        	let type = this.fields[cat][k];
	        	let consumption = type.consumption??0;
	        	let extraPercent = type.extra_percent??0;
	        	let fob = type.precost_fob??0;
	        	let lc = type.precost_lc??0;
	        	let freight = type.precost_freight??0;
	        	let price = type.precost_unit_price??0;
	        	let garmentQty = type.garments_qty??0;

	            let extraConsum = parseFloat((consumption * extraPercent) / 100).toFixed(4);

	           	type.extra_qty = extraConsum;
	           	type.unit_consumption = parseFloat(parseFloat(extraConsum) + parseFloat(consumption)).toFixed(4);
	           	let totalPrice = parseFloat(fob) + parseFloat(lc) + parseFloat(freight);
	           	if(totalPrice > 0){
	           		type.precost_unit_price = totalPrice;
	           	}else{
	           		totalPrice = price;
	           	}
	            type.total = parseFloat((parseFloat(extraConsum) + parseFloat(consumption)) * totalPrice).toFixed(4);
	            type.required_qty = parseFloat(garmentQty * type.unit_consumption).toFixed(4);
	            type.total_value = parseFloat(totalPrice * type.required_qty).toFixed(4);
	            this.calculateCatTotal(cat);
	        },
	        calculateCatTotal(itemBom){
	        	
	            let subTotal = 0;
	            $.each(this.fields[itemBom], function(index, val){
	                if(val.total !== ''){
	                    subTotal += parseFloat(val.total);
	                }
	            });
	            subTotal = parseFloat(subTotal).toFixed(4);
	            this.fields.summary[itemBom] = subTotal;
	            // this.caculateTotalFob()
	            this.summaryChange()
	        },
	        calculateTotal(){
	        	let itemBom = this.categtoryType.bom;
	            let subTotal = 0;
	            $.each(this.fields[itemBom], function(index, val){
	                if(val.total !== ''){
	                    subTotal += val.total;
	                }
	            });
	            subTotal = parseFloat(subTotal).toFixed(4);
	            this.fields.summary[itemBom] = subTotal;
	            // this.caculateTotalFob();
	            this.summaryChange()
	        },
	        okModal(){
	        	let flag = 0;
	        	if(this.newItem.mr_cat_item_id === ''){
	        		$("#bom_item").notify('Item Not Found!', 'error');
	        		flag = 1;
	        	}
	        	if(this.newItem.supplier === null || typeof this.newItem.supplier.text === 'undefined'){
	        		$("#item-supplier").notify('Please Choose Supplier!', 'error');
	        		flag = 1;
	        	}
	        	
	        	if(this.newItem.unit_of_measurement === null || typeof this.newItem.unit_of_measurement.measurement_name === 'undefined'){
	        		$("#item-uom").notify('Please Choose UOM!', 'error');
	        		flag = 1;
	        	}
	        	if(this.newItem.garments_qty === '' || parseFloat(this.newItem.garments_qty) <= 0){
	        		$("#garment-qty").notify('Garments Qty is grater than 0', 'error');
	        		flag = 1;
	        	}

	        	if(this.newItem.mcat_id === '1'){
	        		if(this.newItem.depends_on === '0'){
	        			if(this.newItem.color === null || typeof this.newItem.color.text === 'undefined'){
		        			$("#item-color").notify('Please Choose Color!', 'error');
		        			flag = 1;
		        		}
	        		}
	        		if(this.newItem.article === null || typeof this.newItem.article.text === 'undefined'){
	        			$("#item-article").notify('Please Choose Article!', 'error');
	        			flag = 1;
	        		}
	        		
	        	}
	        	if(flag === 0 && this.newItem.item_name == 'Thread') {
	        		if(this.newItem.unit_of_measurement.measurement_name === 'Cone' && Number(this.newItem.size) < 1){
	        			$("#length").notify('Please type Tex/Count Length', 'error');
	        			flag = 1;
	        		}
	        		if(this.newItem.unit_of_measurement.measurement_name === 'Meter' && parseInt(this.newItem.unit_consumption) < 30){
	        			$("#consumption").notify('Please type valid consumption for meter, minimum 30 for garment', 'error');
	        			flag = 1;
	        		}
	        	}

	        	if(flag === 0){
	        		if(this.categtoryType.name === 'fabric'){
	        			this.fields.fabric_bom.push(this.newItem);
	        		}else{
	        			this.fields.trims_bom.push(this.newItem);
	        		}
	        		this.newItem = JSON.parse(JSON.stringify(this.emptyItem));
	        		this.calculateCatTotal(this.categtoryType.bom);
	        		$('.close').click();
	        		setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
	        	}
	        }, 
	        updateModal(){
	        	let flag = 0;
	        	if(this.upItem.mr_cat_item_id === ''){
	        		$("#bom_item").notify('Item Not Found!', 'error');
	        		flag = 1;
	        	}
	        	if(this.upItem.supplier === null || typeof this.upItem.supplier.text === 'undefined'){
	        		$("#item-update-supplier").notify('Please Choose Supplier!', 'error');
	        		flag = 1;
	        	}
	        	
	        	if(this.upItem.unit_of_measurement === null || typeof this.upItem.unit_of_measurement.measurement_name === 'undefined'){
	        		$("#item-update-uom").notify('Please Choose UOM!', 'error');
	        		flag = 1;
	        	}

	        	if(this.upItem.garments_qty === '' || parseFloat(this.upItem.garments_qty) <= 0){
	        		$("#update-garment-qty").notify('Garments Qty is grater than 0', 'error');
	        		flag = 1;
	        	}
	        	// console.log(this.categtoryType.name)
	        	// console.log(this.upItem)
	        	if(this.upItem.mcat_id === '1'){
	        		if(this.upItem.depends_on === '0'){
	        			if(this.upItem.color === null || typeof this.upItem.color.text === 'undefined' || this.upItem.color.text === ''){
		        			$("#update-item-color").notify('Please Choose Color!', 'error');
		        			flag = 1;
		        		}
	        		}
	        		if(this.upItem.article === null || typeof this.upItem.article.text === 'undefined'){
	        			$("#item-update-article").notify('Please Choose Article!', 'error');
	        			flag = 1;
	        		}
		        		
	        	}
	        	if(flag === 0 && this.upItem.item_name == 'Thread') {
	        		if(this.upItem.unit_of_measurement.measurement_name === 'Cone' && Number(this.upItem.size) < 1){
	        			$("#update-length").notify('Tex/Count length must be greater than 0 when UOM is Cone.', 'error');
	        			flag = 1;
	        		}
	        		if(this.upItem.unit_of_measurement.measurement_name === 'Meter' && parseInt(this.upItem.unit_consumption) < 30){
	        			$("#update-consumption").notify('Consumption must be at least 30 when UOM is Meter', 'error');
	        			flag = 1;
	        		}
	        	}

	        	if(flag === 0){
	        		let cat = this.categtoryType.bom;
	        		let key = this.categtoryType.key;
	        		this.fields[cat][key] = JSON.parse(JSON.stringify(this.upItem));
	        		this.upItem = {};
	        		this.calculateCatTotal(this.categtoryType.bom);
	        		$('.close').click();
	        		setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 500);
	        	}
	        }, 
	        
	        summaryChange(){
	        	let fields = this.fields;
	        	let spFob = 0;
	        	$.map(fields.spOper, function(value) {
	        		spFob += value.unit_price !== ''?parseFloat(value.unit_price):0;
	        	});
	        	let netFob = spFob;
	        	$.map(fields.summary, function(value) {
	        		netFob += value !== ''?parseFloat(value):0;
	        	});
	        	fields.to_summary.net_fob = parseFloat(netFob).toFixed(4);
	        	this.toSummaryChange();
	        },
	        toSummaryChange(){
	        	let fields = this.fields;
	        	let netFob = fields.to_summary.net_fob;
	        	// commission fob
	        	let buyerPercent = fields.commission.buyer_comission_percent !== ''?fields.commission.buyer_comission_percent:0;
	        	fields.to_summary.buyer_per_price = parseFloat((netFob * buyerPercent)/100).toFixed(4);
	        	fields.to_summary.buyer_fob = parseFloat(parseFloat(netFob) + parseFloat(fields.to_summary.buyer_per_price)).toFixed(4);
	        	let agentPercent = fields.commission.agent_comission_percent !== ''?fields.commission.agent_comission_percent:0;
	        	fields.to_summary.agent_per_price = parseFloat((fields.to_summary.buyer_fob * agentPercent)/100).toFixed(4);
	        	fields.to_summary.agent_fob = parseFloat(parseFloat(fields.to_summary.buyer_fob) + parseFloat(fields.to_summary.agent_per_price)).toFixed(2);
	        	fields.to_summary.total_fob = fields.to_summary.agent_fob;
	        	if(this.data.order.costing_status === '1'){
	        		if(parseFloat(this.old_fob) !== parseFloat(fields.to_summary.total_fob)){
	        			this.re_approval = '1';
		        	}else{
		        		this.re_approval = '0';
		        	}
	        	}
	        },

	        subTotalCost() {
	        	if(this.categtoryType.name == 'fabric'){
	        		return this.fields.summary.fabric_fob;
	        	}else if(this.categtoryType.name == 'trims'){
	        		return this.fields.summary.trims_fob;
	        	}
	        },

	        saveCosting() {
	        	$('.app-loader').show();
	        	this.fields.type_value = this.data.type_value;
	            axios.post(this.url+'/merch/order-costing', this.fields)
	            .then(response => {
	            	// console.log(response.data);
	                $('.app-loader').hide();
	                $.notify(response.data.message, response.data.type);
	                if(response.data.type === 'success'){
	                	location.reload();
	                	// if(this.fields.type === 'approval'){
	                	// 	this.data.order.costing_status = '1';
	                	// 	location.reload();
	                	// }
	                }
	            })
	            .catch(error => {
	                $('.app-loader').hide();
	                $.notify("Something wrong, please try again!", 'error');
	                console.log(error)
	            })
	        	
	        },

	        saveAppCosting(type) {
	        	var flag = 0;
        		if(parseFloat(this.fields.summary.cm) === 0 || this.fields.summary.cm === ''){
        			flag = 1;
        			$.notify('CM price must be greater than 0!', 'error');
        		}
        		$.each(this.fields.spOper, function(index, val) {
        			if(val.opr_name === 'Wash' && (parseFloat(val.unit_price) === 0 || val.unit_price === '')){
        				flag = 1;
        				$.notify('Wash price must be greater than 0!', 'error');
        			}
        		});

            	if(flag === 0){
		        	this.fields.type = type;
		        	this.saveCosting();
		        }
	        },
	        addItem(cat){
	        	this.newItem = JSON.parse(JSON.stringify(this.emptyItem));
	        	/*if(this.categtoryType.name !== cat){
	        		this.newItem = JSON.parse(JSON.stringify(this.emptyItem));
	        	}*/
	        	this.getSupplier = [];
	        	if(cat === 'fabric'){
            		this.bom_title = "Fabric Costing";
	            	this.categtoryType.bom = 'fabric_bom';
	            	this.categtoryType.cost = 'fabric_cost';
	            	this.categtoryType.category = '1';
            	}else if(cat === 'trims'){
            		this.bom_title = "Trims Costing";
	            	this.categtoryType.bom = 'trims_bom';
	            	this.categtoryType.cost = 'trims_cost';
	            	this.categtoryType.category = '2,3';
            	}
            	this.categtoryType.name = cat;
            	this.getTypeItems = [];
            	
	        	$("#addNewItemModal").modal('show');
	        },
	        updateItem(k, cat){
	        	if(cat === 'fabric'){
            		this.bom_title = "Fabric Costing";
	            	this.categtoryType.bom = 'fabric_bom';
	            	this.categtoryType.cost = 'fabric_cost';
	            	this.categtoryType.category = '1';
	            	this.getSupplier = this.data.getFabricSupplier;
            	}else if(cat === 'trims'){
            		this.bom_title = "Trims Costing";
	            	this.categtoryType.bom = 'trims_bom';
	            	this.categtoryType.cost = 'trims_cost';
	            	this.categtoryType.category = '2,3';
	            	this.getSupplier = this.data.getTrimsSupplier;
            	}
            	this.categtoryType.name = cat;
            	this.categtoryType.key = k;
            	let bomItem = this.fields[this.categtoryType.bom][k];
            	this.upItem = {};
            	// this.upItem = JSON.parse(JSON.stringify(bomItem));
            	this.upItem = bomItem;
            	// this.availColumn.fob = bomItem.precost_fob > 0?true:false;
            	
            	this.getTypeItems = [];
	        	$("#updateItemModal").modal('show');
	        },
	        onSupplierChange(type){
	        	this[type].article = null;
	        	if(this[type].supplier !== null){
	        		axios.get(this.url+'/merch/search/ajax-supplier-article-search', {
	                    params: {
	                    	mr_supplier_sup_id: this[type].supplier.id
	                    }
	                })
	                .then(response => {
	                    this.getArticle = response.data;
	                })
	        	}else{
	        		this.getArticle = [];
	        	}
	        	
	        },
	        avaiColumnChagne(k){
	        	this.availColumn[k] = this.availColumn[k]===true?false:true;
	        },
	        spOpChange(key){
	        	this.fields.spOper[key].uom = this.fields.spOper[key].uom;
	        },
	        orderInfo(){
	        	$("#orderInfoModal").modal('show')
	        },
	        rowMoved(change){
                console.log(change);
            },
            checkBoxChange(cat){
            	if(this.area[cat].length > 0){
            		this.area[cat+'_check'] = true;
            	}else{
            		this.area[cat+'_check'] = false;
            	}
            },
            copyItems(cat){
            	const today = new Date();
            	var self = this;
            	let selectItems = this.area[cat];
            	let list = this.fields[cat+'_bom'];
            	selectItems.map(function(value) {
            		let newValue = JSON.parse(JSON.stringify(value));
            		let time = today.getMinutes() +''+today.getSeconds() +''+today.getMilliseconds();
            		newValue.id = null;
            		newValue.sl = Math.floor(Math.random() * (100 - 1 + 1)) + 1 +time;
				    // list.push(newValue);
				    let index = list.indexOf(value);
				    list.splice(index, 0, newValue);
				});
				this.area[cat] = [];
				this.area[cat+'_check'] = false;
				this.calculateCatTotal(cat+'_bom');
            	
            },
            deleteItems(cat){
            	var self = this;
            	let selectItems = this.area[cat];
            	let field = cat+'_bom';
            	selectItems.map(function(value) {
            		self.removeRow(field, value);
				});
				this.area[cat] = [];
				this.area[cat+'_check'] = false;
            },
            dependsOn(item){
		    	if(typeof(item.depends_on) === 'undefined'){
		    		return 'None';
		    	}
		    	if(item.depends_on === '1'){
		    		return 'Color';
		    	}else if(item.depends_on === '2'){
		    		return 'Size';
		    	}else if(item.depends_on === '3'){
		    		return 'Color & Size';
		    	}else if(item.depends_on === '4'){
		    		return 'Country';
		    	}else if(item.depends_on === '5'){
		    		return 'PO';
		    	}else if(item.depends_on === '6'){
		    		return 'Waist Wise';
		    	}else{
		    		return 'None';
		    	}
		    }
            
        },
        mounted(){
       		this.loader = true;
          	this.fields.order_id = this.data.id;
          	this.emptyItem.garments_qty = this.data.order.order_qty;
        	setTimeout(() => this.orderCostingPreview(), 500);
        	        }
    }
</script>
<style scoped>
	.type-active {
	    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
	    color: #000;
	}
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
	    width: 110px;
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
        position: sticky;
        top: 0;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .apps-data-modal{
    	overflow-y: auto !important;
    }
    .cost_making{
    	height: calc(100vh - 305px);
    	overflow: auto;
    }
    .trims_cost_area tr td{
    	background: white;
	    position: sticky;
	    top: 50px;
	    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
	    color: #000;
	    z-index: 1;
    }
    .table.item-table-head th {
    	background: #eaeaea;
    }

</style>
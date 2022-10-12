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
	                      	<a class="blue" @click="inspectionInfo"><h4 class="card-title capitalize inline">
		                        {{ data.inspection.challan_no }} - Inspection
		                    </h4></a>
	                   </div>
	                </div>
	                <div class="iq-card-body p-0">
	                	<div class="row" >
	                    	<div class="col-12">
	                    		<div class="cost_making">
	                    			<table class="table table-bordered table-hover table-fixed table-head item-table-head">
	                            		<thead>
		                                    <tr>
		                                        <th style="vertical-align: middle;" width="2%"> 
		                                        	<div class="add_item_new">
		                                    			<button class="btn btn-sm btn-outline-success" @click="addRoll"><i class="ace-icon fa fa-plus "></i> </button>
		                                    		</div>
		                                        </th>
		                                        <th style="vertical-align: middle;" width="10%">Invoice Roll</th>
		                                        <th style="vertical-align: middle;" width="10%">Roll</th>
		                                        <th style="vertical-align: middle;" width="10%">Color</th>
		                                        <th style="vertical-align: middle;" width="10%">Invoice Yds</th>
		                                        <th style="vertical-align: middle;" width="10%">LOT</th>
		                                        <th style="vertical-align: middle;" width="10%">Length</th>
		                                        <th style="vertical-align: middle;" width="10%">Width</th>
		                                        <th style="vertical-align: middle;" width="10%">Average Length</th>
		                                        <th style="vertical-align: middle;" width="10%">Average width</th>
		                                        
		                                        <th style="vertical-align: middle;" width="8%"> Shrinkage Group</th>
		                                        <th style="vertical-align: middle;" width="8%">Shade</th>
		                                    </tr>
		                                </thead>
		                                <tbody class="trims_cost_area">
		                                    <tr v-for="(roll,k) in data.inspection.details" v-bind:key="k">
		                                    	<td class="">
		                                    		<div class="check_section_item">
		                                    			<button class="btn btn-sm btn-outline-danger" @click="deleteRoll"><i class="las la-trash "></i> </button>
		                                    		</div>
		                                    	</td>
		                                    	<td> 
		                                    		{{ roll.sup_roll_no }}
		                                    	</td>
		                                    	<td>
		                                    		<a data-toggle="tooltip" data-placement="top" title="" :data-original-title="roll.item_description"  class="blue" @click="updateRoll">{{ roll.roll_no }}</a>
		                                    	</td>
		                                    	<td> 
		                                    		{{ data.color[roll.clr_id]?data.color[roll.clr_id].clr_name:'' }}
		                                    	</td>
		                                    	<td>{{ roll.inv_yds }}</td>
		                                    	<td>{{ roll.lot_no }}</td>
		                                    	<td>{{ roll.before_wash_length }}</td>
		                                    	<td>{{ roll.before_wash_width }}</td>
		                                    	<td>{{ roll.avg_length }}</td>
		                                    	<td>{{ roll.avg_width }}</td>
		                                    	<td>{{ roll.shrinkage_group }}</td>
		                                    	<td>{{ roll.shade }}</td>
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
		</div>

        <!-- item modal -->
        <div class="modal fade apps-modal apps-data-modal" id="addRollModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 70%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Add New Roll</h4>
                        <hr>
                        <div class="item_section">
		                    <div class="row">
		                    	<div class="col-sm-3">
		                    		<div class="form-group has-float-label has-required">
                    					<v-select v-model="fields.clr_id" :options="data.inspection.color" label="clr_name" :reduce="(clr_name) => clr_name.clr_id" placeholder="Choose..." required id="color">
	                                    </v-select>
                    					<label for="color">Color</label>
                    				</div>
                    				<div class="form-group has-float-label has-required">
                    					<input type="text" class="form-control" v-model="newItem.garment_size">
                    					<label for="garment-size">Invoice Roll</label>
                    				</div>
		                    	</div>
		                    	<div class="col-sm-3"></div>
		                    	<div class="col-sm-3"></div>
		                    	<div class="col-sm-3"></div>
		                    </div>
		                </div> 
		                <hr>
		                <div class="row">
		                    <div class="col-sm-3">
		                    </div>
		                    <div class="col-sm-6 pr-0">
                                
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
	</div>
</template>

<script>
    import moment from 'moment'
    export default {
        name: "Fabric-Inspection-Crate",
        data() {
          return {
          	url: window.location.origin,
            loader: false,
            emptyRoll:{
            	id:null,
            	inspection_id: null,
            	gi_child_id: null,
            	sup_roll_no: null,
            	status: 0,
            	shrinkage_group: null,
            	shade: null,
            	roll_no: null,
            	inv_width: null,
            	act_width: null,
            	lot_no: null,
            	inv_yds: null,
            	act_yds: null,
            	before_wash_width: null,
            	before_wash_length: null,
            	wash_length_1: null,
            	wash_length_2: null,
            	wash_length_3: null,
            	wash_width_1: null,
            	wash_width_2: null,
            	wash_width_3: null,
            	avg_length: null,
            	avg_width: null,
            	shrinkage_length: null,
            	shrinkage_width: null,
            	lock_status: null,
            	lock_by: null,
            	total_points: null,
            	avg_point_per_100sq: null,
            	remarks: null,
            	clr_id: null,
            	total_point: null,
            	avg_point: null,
            },
            fields: {},
          }
        },
        props:['data'],
        components: {
            
        },
        computed: {
	        
	        
	    },
	    created(){
          	if(this.data.inspection.color.length === 1){
          		this.emptyRoll.clr_id = this.data.inspection.color[0];
          	}
        },
        methods:{
        	inspectionInfo(){

        	},
            addRoll(){
            	let self = this;
            	self.fields = JSON.parse(JSON.stringify(self.emptyRoll));
            	
            	$("#addRollModal").modal('show');
            },
            deleteRoll(){

            },
            updateRoll(){

            },
            okModal(){

            }
            
        },
        mounted(){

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
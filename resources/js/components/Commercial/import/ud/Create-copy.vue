<template>
    <div>
        <div class="search-costing">
            <div class="panel">
                <div class="panel-body">
                    <form>
                        <div class="row">
                            
                            <div class="col-3">
                                
                            </div>
                            
                            <div class="col-4">
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="fields.file_id" :options="data.file_no" label="file_no" :reduce="file_no=>file_no.id" placeholder="Select File">
                                        <template slot="option.id" slot-scope="option">
                                          
                                        </template>
                                      </v-select>
                                  <label for="country" > File </label>
                                </div>
                                
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-outline-success btn-md" @click="searchItem()"><i class="fa fa-refresh"></i> Search</button>
                                
                            </div>
                            <div class="col-3">
                                
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="load-costing">
            <div class="iq-card ud-info">
                <div class="iq-card-header d-flex m-0 customize-header">
                   <div class="iq-header-title w-100">
                      	<h4 class="card-title capitalize inline">
	                       PI Info
	                    </h4>
                   </div>
                </div>
                <div class="iq-card-body">
                    
                    <div class="row ud-body">
                        <div class="col">
                            <table class="table table-bordered  table-fixed table-head" width="50%" cellpadding="0" cellspacing="0" border="0">
                                <thead>
                                    <tr>
                                        <th style="vertical-align: middle;" width="20%">Category</th>
                                        <th style="vertical-align: middle;" width="10%">Item</th>
                                        <th style="vertical-align: middle;" width="10%">Supplier</th>
                                        <th style="vertical-align: middle;" width="10%">Qty</th>
                                        <th style="vertical-align: middle;" width="10%">Unit Price</th>
                                        <th style="vertical-align: middle;" width="10%">Value</th>
                                        <th style="vertical-align: middle;" width="1%"> &nbsp; </th>
                                    </tr>
                                </thead>
                                <tbody>
	                                    <tr v-for="(item,k) in piData" v-bind:key="k">
	                                    	
	                                    	<td>
	                                    		
	                                    		{{ item.mcat_name }}
	                                    	</td>
	                                    	<td> {{ item.item_name }} </td>
	                                    	<td> {{ item.sup_name}} </td>
	                                    	<td> {{ item.total_pi_qty }} </td>
	                                    	<td> {{ item.pi_unit_price }} </td>
	                                    	<td> {{ item.total_pi_value }} </td>
	                                    	<td class="">
	                                    		<div class="custom-control custom-checkbox custom-control-inline move-checkbox">
					                              <input type="checkbox" class="custom-control-input"  :id="'item-check-'+item.item_id+item.pi_id+k" v-model="fields.checkedItems" :value="item">
					                              <label class="custom-control-label" :for="'item-check-'+item.item_id+item.pi_id+k"></label>
					                           </div>
	                                    	</td>
	                                    </tr>
	                                </tbody>
		                  </table>
                          
                          
                        </div>
                    </div>
                    
                    <div class="row ud-footer" style="border-top:1px solid #eee">
                        
                        <div class="col-5">
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="ud_no"  placeholder="Enter UD No" class="form-control" v-model="fields.ud_no" autocomplete="off" required/>
                                <label for="ud_no" > UD NO </label>
                            </div>
                        </div>
                        <div class="col-5">
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="ud_amend_no"  placeholder="Enter UD Amend No" class="form-control" v-model="fields.ud_amend_no" autocomplete="off" required/>
                                <label for="ud_amend_no" > UD Amend NO </label>
                            </div>
                        </div>
                        <div class="col-2">
                            <button v-if="this.saveButton" type="button" class="btn btn-outline-success btn-md float-right" @click="save()"><i class="fa fa-save"></i> Save</button>
                            <button v-else type="button" class="btn btn-outline-success btn-md float-right" @click="selectItem()"><i class="fa fa-check"></i> Select</button>
                        </div>
                    </div>
                    
                </div>
                
            </div>
        </div>


        <div class="modal fade apps-modal apps-data-modal" id="piItemInfoModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;width: 70%; border-radius: 10px;min-height: 300px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Pi Info </h4>
                        <hr>
                        <div class="item_section">
		                    <table class="table custom-font-table detailTable table-bordered" width="50%" cellpadding="0" cellspacing="0" border="0">
                                <thead>
                                    <tr>
                                        <th style="vertical-align: middle;" width="20%">Category</th>
                                        <th style="vertical-align: middle;" width="10%">Item</th>
                                        <th style="vertical-align: middle;" width="10%">Supplier</th>
                                        <th style="vertical-align: middle;" width="10%">Qty</th>
                                        <th style="vertical-align: middle;" width="10%">Unit Price</th>
                                        <th style="vertical-align: middle;" width="10%">Value</th>
                                        <th style="vertical-align: middle;" width="2%"> &nbsp; &nbsp; </th>
                                    </tr>
                                </thead>
                                <tbody>
	                                    <tr v-for="(item,k) in piData" v-bind:key="k">
	                                    	
	                                    	<td>
	                                    		
	                                    		{{ item.mcat_name }}
	                                    	</td>
	                                    	<td> {{ item.item_name }} </td>
	                                    	<td> {{ item.sup_name}} </td>
	                                    	<td> {{ item.total_pi_qty }} </td>
	                                    	<td> {{ item.pi_unit_price }} </td>
	                                    	<td> {{ item.total_pi_value }} </td>
	                                    	<td class="">
	                                    		<div class="custom-control custom-checkbox custom-control-inline move-checkbox">
					                              <input type="checkbox" class="custom-control-input"  :id="'item-check-'+item.item_id+item.pi_id+k" >
					                              <label class="custom-control-label" :for="'item-check-'+item.item_id+item.pi_id+k"></label>
					                           </div>
	                                    	</td>
	                                    </tr>
	                                </tbody>
		                  </table>
		                </div> 
                    </div>
                </div>
            </div>
        </div>
        
    </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "CreateUD",
    data() {
        return {            
            fields:{
                file_id:"",
                ud_no:"",
                ud_amend_no:"",
                checkedItems:[]
            },
            piData:[],
            
            saveButton:false
        };
    },
    props: ['data'],
    mounted() {    

    },
    created() {

        // console.log(this.data)    

        },
    computed: {
  },
   
   
    methods: {
        searchItem(){
            this.saveButton = false
            axios.get(`/commercial/import/ud/get_pi_info/${this.fields.file_id}`)
                .then(response => {
                    this.piData = response.data;
                    console.log(this.piData);
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
	        	
            	
	        	// $("#piItemInfoModal").modal('show');
	        },
        selectItem(){
                if(this.fields.checkedItems.length > 0){
                    this.piData = this.fields.checkedItems;
                    this.saveButton = true
                }
                
	        },
        save(){
            
            try{
                axios.post('/commercial/import/ud', this.fields)
               
                .then(response => {
                    //    console.log(response.data);
                        if(response.data.type === 'success'){
                            
                            this.fields={
                                file_id:"",
                                ud_no:"",
                                ud_amend_no:"",
                                checkedItems:[]
                            };
                            this.piData = [];
                            
                        }
                        
                        window.location.href = '/commercial/import/ud'
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                $.notify(response.data.message, response.data.type);
                console.log(e)
            }
        }

    }
};
</script>

<style>
.ud-info{
    height: calc(100vh - 305px);
    overflow: auto;
    position: relative;
}
.ud-footer{
    position:sticky;
    background: #fff;
    bottom: 0;
}


</style>
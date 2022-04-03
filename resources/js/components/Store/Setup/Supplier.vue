<template>
        <div class="row">
            <div class="col-sm-5">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Supplier</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="supplier_name" placeholder="Enter Supplier Name" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="supplier_name" > Supplier Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="supplier_address" placeholder="Enter Supplier Address" class="form-control" v-model="fields.address" autocomplete="off" required/>
                                  <label for="supplier_address" > Supplier Address </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="supplier_phone" placeholder="Enter Phone No" class="form-control" v-model="fields.phone" autocomplete="off" required/>
                                  <label for="supplier_phone" > Supplier Phone </label>
                                </div>
                                <div class="form-group has-float-label">
                                  <input type="text" id="supplier_email" placeholder="Enter Email" class="form-control" v-model="fields.email" autocomplete="off" />
                                  <label for="supplier_email" > Supplier Email </label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.sup_type" :options="types" label="type"  placeholder="Select Type">
                                        <template>
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ types}}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                    <label for="supplierType" >Supplier Type</label>
                                </div>
                                
                              </div>
                              
                            </div>
                            
                            <div class="form-group">
                                <button class="btn btn-outline-success" @click="save" >
                                    <i class="fa fa-save"></i> Save
                                </button>
                            </div>                                 
                        
                    </div>
                </div>
            </div>
            <div class="col-sm-7">
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Supplier List</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="supplier_name" placeholder="Enter Supplier Name" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="supplier_name" > Supplier Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="supplier_address" placeholder="Enter Supplier Address" class="form-control" v-model="fields.address" autocomplete="off" required/>
                                  <label for="supplier_address" > Supplier Address </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="supplier_phone" placeholder="Enter Phone No" class="form-control" v-model="fields.phone" autocomplete="off" required/>
                                  <label for="supplier_phone" > Supplier Phone </label>
                                </div>
                                <div class="form-group has-float-label">
                                  <input type="text" id="supplier_email" placeholder="Enter Email" class="form-control" v-model="fields.email" autocomplete="off" />
                                  <label for="supplier_email" > Supplier Email </label>
                                </div>
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.sup_type" :options="types" label="type"  placeholder="Select Type">
                                        <template>
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ types}}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                    <label for="supplierType" >Supplier Type</label>
                                </div>
                                
                              </div>
                              
                            </div>
                            
                            <div class="form-group">
                                <button class="btn btn-outline-success" @click="save" >
                                    <i class="fa fa-save"></i> Save
                                </button>
                            </div>                                 
                        
                    </div>
                </div> 
            </div>
        </div><!-- /.page-content -->
</template>
<script>
export default {
    name: "Supplier",
    data() {
        return {
            fields:{
                name:"",
                address:"",
                sup_type:"",
                phone:"",
                email:""
            },
            types:['Foreign','Local'],
        };
    },
    
    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
            //this.bank_account = this.bank;
            // console.log(this.bank_account);

        },
    
   
   
    methods: {
        
        save(){
            
            try{
                axios.post('/store/setup/supplier', this.fields)
               
                .then(response => {
                       console.log(response.data);
                        if(response.data.type === 'success'){
                            //this.filteredData.unshift(response.data.value)
                            this.fields={
                                name:"",
                                address:"",
                                sup_type:"",
                                phone:"",
                                email:""
                            };
                            
                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        }
        
    }
};
</script>


<style>


</style>
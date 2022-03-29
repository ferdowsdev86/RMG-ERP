<template>
        <div class="row">
            <div class="col-sm-5">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Rack</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="rack_name" placeholder="Enter Rack Name" class="form-control" v-model="fields.rack_name" autocomplete="off" required/>
                                  <label for="rack_name" > Rack Name </label>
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

                    
                    
                </div>
                
                
            </div>
        </div><!-- /.page-content -->
</template>
<script>
export default {
    name: "Category",
    data() {
        return {
            fields:{
                rack_name:""
            }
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
                axios.post('/store/setup/rack', this.fields)
               
                .then(response => {
                       console.log(response.data);
                        if(response.data.type === 'success'){
                            //this.filteredData.unshift(response.data.value)
                            this.fields={
                                rack_name:""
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
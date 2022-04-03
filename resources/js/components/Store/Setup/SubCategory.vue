<template>
        <div class="row">
            <div class="col-sm-5">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Sub Category</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="fields.category" :options="category" label="category_name" :reduce="category_name=>category_name.id" placeholder="Select Category">
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.category_name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="category" > Category </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="sub_cat_name" placeholder="Enter Sub Category Name" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="sub_cat_name" > Sub Category Name </label>
                                </div>

                                <div class="form-group has-float-label">
                                  <input type="text" id="remarks" placeholder="Enter Remarks" class="form-control" v-model="fields.remarks" autocomplete="off"/>
                                  <label for="remarks" > Remarks </label>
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
    name: "SubCategory",
    data() {
        return {
            fields:{
                name:"",
                category:"",
                remarks:""
            },
        };
    },
     props: ['category'],
    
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
                axios.post('/store/setup/sub-category', this.fields)
               
                .then(response => {
                       console.log(response.data);
                        if(response.data.type === 'success'){
                            //this.filteredData.unshift(response.data.value)
                            this.fields={
                                name:"",
                                category:"",
                                remarks:""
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
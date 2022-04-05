<template>
        <div class="row">
            <div class="col-sm-5">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Item</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="fields.sub_category" :options="sub_category" label="name" :reduce="name=>name.id" placeholder="Select Sub Category">
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="sub_category" >Sub Category </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="item_name" placeholder="Enter Item Name" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="item_name" > Item Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="item_code" placeholder="Enter Item Code" class="form-control" v-model="fields.item_code" autocomplete="off" required/>
                                  <label for="item_code" > Item Code </label>
                                </div>
                                <div class="form-group has-float-label">
                                  <input type="text" id="description" placeholder="Enter Description" class="form-control" v-model="fields.description" autocomplete="off"/>
                                  <label for="description" > Description </label>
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
    name: "Item",
    data() {
        return {
            fields:{
                name:"",
                sub_category:"",
                description:"",
                item_code:""
            },
        };
    },
     props: ['sub_category'],
    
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
                axios.post('/store/setup/item', this.fields)
               
                .then(response => {
                       console.log(response.data);
                        if(response.data.type === 'success'){
                            //this.filteredData.unshift(response.data.value)
                            this.fields={
                                name:"",
                                sub_category:"",
                                description:"",
                                item_code:""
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
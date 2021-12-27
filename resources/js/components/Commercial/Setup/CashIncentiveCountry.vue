<template>
            <div class="row">
            <div class="col-sm-4">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Cash Incentive Country</h6>
                    </div>
                    <div class="panel-body">
                        
                           
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="fields.country" :options="country" label="cnt_name" :reduce="cnt_name=>cnt_name.cnt_id" placeholder="Select Country">
                                        <template slot="option.cnt_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.cnt_name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="country" > Country </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="percentage" placeholder="Enter Incentive Percentage" class="form-control" v-model="fields.percentage" autocomplete="off" required/>
                                  <label for="percentage" > Incentive Percentage </label>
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
            <div class="col-sm-8">
                <div class="panel panel-info">
                    <div class="panel-body table-responsive"  style="margin-bottom: 5px;">
                        <table id="global-datatable" class="table table-bordered  table-hover">
                            <thead>
                                <tr>
                                    <th>SL.</th>
                                    <th>Product Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                
                            </tbody>
                        </table>

                    </div>
                    
                </div>
            </div>
        </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "BankType",
    data() {
        return {
            fields:{
                country:'',
                percentage:''
            }
        };
    },
    props: ['country'],

    mounted() {
        //  console.log(this.buyer);
        // console.log(this.country);
    },
    methods: {
       save(){
            

            try{
                axios.post('/commercial/setup/cash_incentive_country', this.fields)
               
                .then(response => {
                       
                        if(response.data.type === 'success'){
                            this.fields={
                                country:'',
                                percentage:''
                            };
                        }
                         $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        deleteTel(id){
            try{
                axios.delete(`/api/tel/${id}`)
                .then(res=>this.fetchAll())
            }catch(e){
                console.log(e)
            }
        }

    }
};
</script>
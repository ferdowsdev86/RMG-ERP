<template>
            <div class="row">
            <div class="col-sm-4">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Passbook Volume</h6>
                    </div>
                    <div class="panel-body">
                        
                           
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="fields.unit" :options="unit" label="hr_unit_name" :reduce="hr_unit_name=>hr_unit_name.hr_unit_id" placeholder="Select Unit">
                                        <template slot="option.hr_unit_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.hr_unit_name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="unit" > Unit </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="page_no" placeholder="Enter Page No" class="form-control" v-model="fields.page_no" autocomplete="off" required/>
                                  <label for="page_no" > Page No </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="volume_no" placeholder="Enter Volume No" class="form-control" v-model="fields.volume_no" autocomplete="off" required/>
                                  <label for="volume_no" > Volume No </label>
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
                                    <th>BTB From Date</th>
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
    name: "PassBookVolume",
    data() {
        return {
            fields:{
                unit:'',
                page_no:'',
                volume_no:''
            }
        };
    },

    mounted() {
        console.log("hoi");
    },
    props: ['unit'],
    methods: {
       save(){
            try{
                axios.post('/commercial/setup/passbook_volume', this.fields)
               
                .then(response => {
                       
                        if(response.data.type === 'success'){
                            this.fields={
                                unit:'',
                                page_no:'',
                                volume_no:''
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
<template>
            <div class="row">
            <div class="col-sm-4">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Courier Service Name</h6>
                    </div>
                    <div class="panel-body">
                        
                           
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="courier_service_name" name="prd_type_name" placeholder="Enter Courier Service Name" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="courier_service_name" > Name</label>
                                </div>
                              </div>
                              
                            </div>
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="short_name" name="prd_type_name" placeholder="Enter Short Name" class="form-control" v-model="fields.short_name" autocomplete="off" required/>
                                  <label for="short_name" > Short name</label>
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
    name: "BankType",
    data() {
        return {
            fields:{
                name:"",
                short_name:""
            }
        };
    },

    mounted() {
        console.log("hoi");
    },
    methods: {
       save(){
            try{
                axios.post('/commercial/setup/courier_service_name', this.fields)
               
                .then(response => {
                       
                        if(response.data.type === 'success'){
                            this.fields={
                                name:"",
                                short_name:""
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
<template>
            <div class="row">
            <div class="col-sm-4">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Inco Term</h6>
                    </div>
                    <div class="panel-body">
                        
                           
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="inco_term" placeholder="Enter Inco Term" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="inco_term" > Inco Term</label>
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
    name: "IncoTerm",
    data() {
        return {
            fields:{
                name:""
            }
        };
    },

    mounted() {
        console.log("hoi");
    },
    methods: {
       save(){
            try{
                axios.post('/commercial/setup/inco_term', this.fields)
               
                .then(response => {
                       
                        if(response.data.type === 'success'){
                            this.fields={
                                name:""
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
<template>
            <div class="row">
            <div class="col-sm-4">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>CNF Agent</h6>
                    </div>
                    <div class="panel-body">
                        
                           
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-float-label select-search-group">
                                    <v-select v-model="fields.agent_type" :options="agents" label="agents"  placeholder="Select Agent">
                                        <template>
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ agents}}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                    <label for="cnfAgent" >Agent Type</label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="agent_name" placeholder="Enter Agent Name" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="agent_name" > Agent Name </label>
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
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Agent Contact</h6>
                    </div>
                    <div class="panel-body">
                        
                           
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="contacts.agent_master_id" :options="agent" label="agent_name" :reduce="agent_name=>agent_name.id" placeholder="Select Agent">
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.agent_name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="agent" > Agent Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="personName" placeholder="Enter Contact Person Name" class="form-control" v-model="contacts.person_name" autocomplete="off" required/>
                                  <label for="personName" > Person Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="contactNo" placeholder="Enter Contact No" class="form-control" v-model="contacts.contact_no" autocomplete="off" required/>
                                  <label for="contactNo" > Contact No </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <textarea type="text" id="address" placeholder="Enter Address" class="form-control" v-model="contacts.address" autocomplete="off" required> </textarea>
                                  <label for="address" > Address </label>
                                </div>
                              </div>
                              
                            </div>
                            
                            <div class="form-group">
                                <button class="btn btn-outline-success" @click="contactSave" >
                                    <i class="fa fa-save"></i> Save Contact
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
    name: "CnfAgent",
    data() {
        return {
            fields:{
                name:"",
                agent_type:""
            },
            agents:['C&F','Export'],
            contacts:{
                agent_master_id:"",
                person_name:"",
                contact_no:"",
                address:""
            }
        };
    },
    props: ['agent'],

    mounted() {
        console.log("hoi");
    },
    methods: {
       save(){
            try{
                axios.post('/commercial/setup/cnf_agent', this.fields)
               
                .then(response => {
                       
                        if(response.data.type === 'success'){
                            this.fields={
                                name:"",
                                agent_type:'Cnf'
                            };
                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
         contactSave(){
            try{
                axios.post('/commercial/setup/cnf_agent_contact', this.contacts)
               
                .then(response => {
                       
                        if(response.data.type === 'success'){
                            this.contacts={
                                agent_master_id:"",
                                person_name:"",
                                contact_no:"",
                                address:""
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
<template>
            <div class="row">
            <div class="col-sm-5">
                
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
            </div>
            <div class="col-sm-7">
                <div class="panel panel-info">
                    <v-app>
                            <v-main>
                                <!-- <v-container> -->
                                        <v-row>
                                            <v-col>
                                                <!-- <v-card> -->
                                                    
                                                    <div class="panel-heading">
                                                        <v-card-title class="custom-header">
                                                            CNF Agent List
                                                            <v-spacer></v-spacer>
                                                            <v-text-field class="search-modify"
                                                                v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                                            ></v-text-field>
                                                        </v-card-title>
                                                    </div>
                    
                                                    <div class="panel-body ">
                                                        <v-data-table 
                                                        :headers="headers" 
                                                        :items="filteredData" 
                                                        :options.sync="options" 
                                                        :items-per-page="10" 
                                                        :search="search"
                                                        :server-items-length="totalDesserts" 
                                                        :loading="loading" 
                                                        class="elevation-2">

                                                        <template v-slot:header.agent_type="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterType ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 280px">
                                                                <v-text-field
                                                                v-model="filterType"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterType = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>

                                                        <template v-slot:header.agent_name="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterName ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 200px">
                                                                <v-text-field
                                                                v-model="filterName"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterName = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>
                                                     
                                                        <template #item.index="{ item }">
                                                            {{ tableData.indexOf(item) +1 }}
                                                        </template>
                                                        <template v-slot:item.actions="{ item }">
                                                                <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editCnfAgent(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                                <a  class='btn btn-xs btn-danger text-white' @click="deleteCnfAgent(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>  
                                                        </template>
                                                        </v-data-table>
                                                    </div>
                                                    
                                                <!-- </v-card> -->
                                            </v-col>
                                            
                                        </v-row>
                                        <!-- edit-modal -->
                                        <v-row justify="center">
                                            <v-dialog
                                            v-model="dialog"
                                            persistent
                                            max-width="500px"
                                            >
                                            
                                            <v-card>
                                                
                                                <v-card-title class="modal-card-title">
                                                <h6 class="font-weight-bold modal-h4 text-center">Edit CNF Agent</h6>
                                                </v-card-title>
                                               
                                                <v-card-text class="card-padding">
                                                <v-container>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-select v-model="fieldsEdit.agent_type" :options="agents" label="agents"  placeholder="Select Agent">
                                                                <template>
                                                                <div style="display: flex; align-items: baseline">
                                                                    <p>{{ agents}}</p>
                                                                </div>
                                                                </template>
                                                            </v-select>
                                                        </v-col>
                                                        <v-col
                                                            cols="12"
                                                            sm="12"
                                                            md="12"
                                                        >
                                                            <v-text-field
                                                            v-model="fieldsEdit.name"
                                                            placeholder="Enter Agent Name"
                                                            label="Agent Name"
                                                            class="v-text-custom-font"
                                                            
                                                            ></v-text-field>
                                                        </v-col>
                                                        
                                                        
                                                    </v-row>
                                                </v-container>
                                                <small class="required-indicator-color">*indicates required field</small>
                                                </v-card-text>
                                                <v-card-actions>
                                                <v-spacer></v-spacer>
                                                <v-btn
                                                    color="blue darken-1"
                                                    text
                                                    @click="dialog = false"
                                                >
                                                    Close
                                                </v-btn>
                                                <v-btn
                                                    color="blue darken-1"
                                                    text
                                                    @click="update()"
                                                >
                                                    Update
                                                </v-btn>
                                                </v-card-actions>
                                            </v-card>
                                            </v-dialog>
                                        </v-row>
                                        <!-- edit-modal -->
                                        
                                        
                                <!-- </v-container> -->
                            </v-main>
                            <!-- export button -->
                                <div class="table-footer-prepend d-flex pl-2 align-center">
                                    <!-- <v-tooltip bottom>
                                        <template v-slot:activator="{ on }">
                                        
                                        <v-btn small
                                                class="ma-1"
                                                color="#089bab"
                                                v-on="on"
                                                
                                            >
                                                
                                            <i class="las la-print"></i>
                                        </v-btn>
                                        </template>
                                        <span>Print</span>
                                    </v-tooltip>
                                    <v-tooltip bottom>
                                        <template v-slot:activator="{ on }">
                                        
                                        <v-btn small
                                                class="ma-1"
                                                color="red"
                                                v-on="on"
                                                
                                            >
                                                
                                            <i class="fa fa-file-excel-o"></i>
                                        </v-btn>
                                        </template>
                                        <span>Excell</span>
                                    </v-tooltip>
                                    <v-tooltip bottom>
                                        <template v-slot:activator="{ on }">
                                        
                                        <v-btn small
                                                class="ma-1"
                                                color="green"
                                                v-on="on"
                                                
                                            >
                                                
                                            
                                            <i class="las la-file-csv"></i>
                                        </v-btn>
                                        </template>
                                        <span>CSV</span>
                                    </v-tooltip> -->
                                </div>
                                <!-- export button -->
                        </v-app>
                    
                    
                </div>
                <!-- delete modal -->
                <v-dialog v-model="dialogDelete" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.name}}?</v-card-title>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                        <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                        <v-spacer></v-spacer>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- delete modal -->
                <!-- modal -->
                    <!-- <div class="modal fade apps-modal" id="editModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content" style="height:auto;width: 380px;left: 40%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                                <div class="content-area p-4">
                                    <h4 class="font-weight-bold text-center">Edit Account Type</h4>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-12 ml-auto mr-auto">
                                            <p class="font-weight-bold mb-2">  </p>
                                            <v-text-field
                                                    v-model="fieldsEdit.acc_type_name"
                                                    placeholder="Enter Bank Account Type"
                                                    ></v-text-field>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <button type="button" class="btn btn-outline-primary btn-sm pull-right" @click="update()"><i class="fa fa-save"></i> Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <!-- Modal -->
            </div>
        </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "CnfAgent",
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            options: {},
            filterType: '',
            filterName: '',
            dialogDelete: false,
            dialog: false,
            fields:{
                name:"",
                agent_type:""
            },
            fieldsEdit:{
                name:"",
                agent_type:"",
                id:""
            },
            search:"",
            headers: [
                {
                    text: 'SL',
                    align: 'center',
                    sortable: false,
                    value: 'index',
                    width: '10%',
                    divider: true,
                    class: 'custom-header'

                },
                { text: 'Agent Type', value: 'agent_type', align: 'center', width: '45%',filterable: true ,divider: true},
                { text: 'Agent Name', value: 'agent_name', align: 'center', width: '30%',filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',width: '15%',align: 'center', sortable: false ,divider: true},
                
                
                
            ],
            agents:['C&F','Export'],
            tableData:[]
        };
    },

    props: ['dbdata'],

    mounted() {
        // console.log('hi');
    },
    created() {
            this.tableData = this.dbdata;
            // console.log(this.tableData);

        },
    watch: {
                options: {
                    handler() {
                        this.getDataLoad();
                    },
                    deep: true,
                },
                search() {
                    this.getDataLoad();
                },
            },
    computed: {
        filteredData() {

            let conditions = [];
            
            if (this.filterType) {
                conditions.push(this.filterAgentType);
            }
            if (this.filterName) {
                conditions.push(this.filterAgentName);
            }
            
            
            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    })
                })
            } 

            return this.tableData;
        }
    },
    methods: {
        getDataLoad() {
	this.loading = true;
	let self = this;
	const { sortBy, sortDesc, page, itemsPerPage } = this.options;
	axios.get(this.url + "/commercial/setup/cnf_agent_list", {
			params: {
				search: self.search,
				columns: self.headers,
				sortBy: sortBy[0],
				sortDesc: sortDesc[0],
				page: page,
				itemsPerPage: itemsPerPage,
			},
		})
		.then((response) => {
			// console.log(response.data);
			self.tableData = response.data.data;
			self.totalDesserts = response.data.total;
			self.loading = false;
		})
		.catch((error) => {
			$(".app-loader").hide();
			$.notify("Something wrong, please try again!", "error");
			console.log(error);
		});
},

        filterAgentType(item) {
            return item.agent_type.toLowerCase().includes(this.filterType.toLowerCase());
        },
         filterAgentName(item) {
            return item.agent_name.toLowerCase().includes(this.filterName.toLowerCase());
        },
       save(){
            try{
                axios.post('/commercial/setup/cnf_agent', this.fields)
               
                .then(response => {
                       
                        if(response.data.type === 'success'){
                            //this.filteredData.unshift(response.data.value)
                            this.getDataLoad();
                            this.fields={
                                name:"",
                                agent_type:''
                            };
                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        editCnfAgent(data, k){
            // console.log(data);
            this.fieldsEdit.name = data.agent_name;
            this.fieldsEdit.agent_type = data.agent_type;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.index = k;
            // $("#editModal").modal('show');
            this.dialog = true;
        },
        update(){
            
            try{
                axios.patch('/commercial/setup/cnf_agent/'+this.fieldsEdit.id, this.fieldsEdit)
               
                .then(response => {
                        // console.log(response.data);
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            // console.log(this.filteredData[k]);
                            this.filteredData[k].agent_type = response.data.value.agent_type;
                            this.filteredData[k].agent_name = response.data.value.agent_name;
                            this.fieldsEdit={
                                name:"",
                                agent_type:"",
                                id:""
                            };
                            this.dialog = false;
                        }
                        
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        deleteCnfAgent(data, k){

            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.name = data.agent_name;
            this.fieldsEdit.index = k;
        },
        
        
        deleteConfirm(){
            try{
                axios.delete('/commercial/setup/cnf_agent/'+this.fieldsEdit.id)
               
                .then(response => {
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            this.filteredData.splice(k, 1);
                             this.dialogDelete = false;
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
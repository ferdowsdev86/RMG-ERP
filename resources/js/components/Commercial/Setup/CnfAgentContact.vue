<template>
            <div class="row">
            <div class="col-sm-4">
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Cnf Agent Contact</h6>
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
                                <button class="btn btn-outline-success" @click="save" >
                                    <i class="fa fa-save"></i> Save
                                </button>
                            </div>                                 
                        
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="panel panel-info">
                    <v-app>
                            <v-main>
                                <!-- <v-container> -->
                                        <v-row>
                                            <v-col>
                                                <!-- <v-card> -->
                                                    
                                                    <div class="panel-heading">
                                                        <v-card-title class="custom-header">
                                                            Cnf Agent Contact List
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
                                                        <template v-slot:header.agent.agent_name="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterAgentInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 280px">
                                                                <v-text-field
                                                                v-model="filterAgentInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterAgentInput = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>

                                                        <template v-slot:header.person_name="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterParsonInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 280px">
                                                                <v-text-field
                                                                v-model="filterParsonInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterParsonInput = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>
                                                        <template v-slot:header.contact_no="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterContactNoInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 200px">
                                                                <v-text-field
                                                                v-model="filterContactNoInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterContactNoInput = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>
                                                        <template v-slot:header.address="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterAddressInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 200px">
                                                                <v-text-field
                                                                v-model="filterAddressInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterAddressInput = ''"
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
                                                                <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editCnfContact(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                                <a  class='btn btn-xs btn-danger text-white' @click="deleteCnfContact(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>  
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
                                                <h6 class="font-weight-bold modal-h4 text-center">Edit Cnf Agent Contact</h6>
                                                </v-card-title>
                                               
                                                <v-card-text class="card-padding">
                                                <v-container>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-select v-model="fieldsEdit.agent_master_id" :options="agent" label="agent_name" :reduce="agent_name=>agent_name.id" placeholder="Select Agent">
                                                                <template slot="option.id" slot-scope="option">
                                                                <div style="display: flex; align-items: baseline">
                                                                    <p>{{ option.agent_name }}</p>
                                                                </div>
                                                                </template>
                                                            </v-select>
                                                        </v-col>
                                                        <v-col
                                                            cols="12"
                                                            sm="6"
                                                            md="6"
                                                        >
                                                            <v-text-field
                                                            v-model="fieldsEdit.person_name"
                                                            placeholder="Enter Person Name"
                                                            label="Person Name"
                                                            class="v-text-custom-font"
                                                            
                                                            ></v-text-field>
                                                        </v-col>
                                                        <v-col
                                                            cols="12"
                                                            sm="6"
                                                            md="6"
                                                        >
                                                            <v-text-field
                                                            v-model="fieldsEdit.contact_no"
                                                            placeholder="Enter Contact No"
                                                            label="Contact No"
                                                            class="v-text-custom-font"
                                                            
                                                            ></v-text-field>
                                                        </v-col>
                                                        <v-col
                                                            cols="12"
                                                            sm="12"
                                                            md="12"
                                                        >
                                                            <v-text-field
                                                            v-model="fieldsEdit.address"
                                                            placeholder="Enter Address"
                                                            label="Address"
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
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.agent_master_id }}?</v-card-title>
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
    name: "CnfAgentContact",
    data() {
        return {
            url: window.location.origin,
            loading: true,
            totalDesserts: 0,
            options: {},
            filterAgentInput: '',
            filterParsonInput: '',
            filterContactNoInput: '',
            filterAddressInput: '',
            dialogDelete: false,
            dialog: false,
            contacts:{
                agent_master_id:"",
                person_name:"",
                contact_no:"",
                address:""
            },
            fieldsEdit:{
                agent_master_id:"",
                person_name:"",
                contact_no:"",
                address:"",
                id:""
            },
            search:"",
            headers: [
                {
                    text: 'SL',
                    align: 'center',
                    sortable: false,
                    value: 'index',
                    width: '7%',
                    divider: true,
                    class: 'custom-header'

                },
                { text: 'Agent', value: 'agent.agent_name', align: 'center', width: '18%',filterable: true ,divider: true},
                { text: 'Contact Parson', value: 'person_name', align: 'center', width: '22%',sortable: false, divider: true},
                { text: 'Contact No', value: 'contact_no', align: 'center', width: '19%',sortable: false,divider: true},
                { text: 'Address', value: 'address', align: 'center', width: '19%',sortable: false,divider: true},
                { text: 'Actions', value: 'actions',width: '15%',align: 'center', sortable: false ,divider: true},
                
                
                
            ],
            tableData:[]
        };
    },
    props: ['agent','dbdata'],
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
            
            
            if (this.filterAgentInput) {
                conditions.push(this.filterAgent);
            }
            if (this.filterParsonInput) {
                conditions.push(this.filterParson);
            }
            if (this.filterContactNoInput) {
                conditions.push(this.filterContact);
            }
            if (this.filterAddressInput) {
                conditions.push(this.filterAddress);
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
	axios.get(this.url + "/commercial/setup/cnf_agent_contact_list", {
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
        filterAgent(item) {
            return item.agent.agent_name.toLowerCase().includes(this.filterAgentInput.toLowerCase());
        },
        filterParson(item) {
            return item.person_name.toLowerCase().includes(this.filterParsonInput.toLowerCase());
        },
        filterContact(item) {
            return item.contact_no.toLowerCase().includes(this.filterContactNoInput.toLowerCase());
        },
        filterAddress(item) {
            return item.address.toLowerCase().includes(this.filterAddressInput.toLowerCase());
        },
         save(){
            try{
                axios.post('/commercial/setup/cnf_agent_contact', this.contacts)
               
                .then(response => {
                       
                        if(response.data.type === 'success'){
                            //this.filteredData.unshift(response.data.value)
                            this.getDataLoad();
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
        },
        editCnfContact(data, k){
            // console.log(data);
            this.fieldsEdit.agent_master_id = data.agent.id.toString();
            this.fieldsEdit.person_name = data.person_name;
            this.fieldsEdit.contact_no = data.contact_no;
            this.fieldsEdit.address = data.address;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.index = k;
            // $("#editModal").modal('show');
            this.dialog = true;
        },
        update(){
            
            try{
                axios.patch('/commercial/setup/cnf_agent_contact/'+this.fieldsEdit.id, this.fieldsEdit)
               
                .then(response => {
                        // console.log(response.data);
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            // console.log(this.filteredData[k]);
                            this.filteredData[k].agent.id = response.data.value[0].agent.id;
                            this.filteredData[k].agent.agent_name = response.data.value[0].agent.agent_name;
                            this.filteredData[k].person_name = response.data.value[0].person_name;
                            this.filteredData[k].contact_no = response.data.value[0].contact_no;
                            this.filteredData[k].address = response.data.value[0].address;
                            this.fieldsEdit={
                                agent_master_id:"",
                                person_name:"",
                                contact_no:"",
                                address:"",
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
        deleteCnfContact(data, k){

            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.agent_master_id = data.agent.agent_name;
            this.fieldsEdit.index = k;
        },
        
        
        deleteConfirm(){
            try{
                axios.delete('/commercial/setup/cnf_agent_contact/'+this.fieldsEdit.id)
               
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
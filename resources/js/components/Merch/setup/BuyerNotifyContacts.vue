<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addNotifyContact"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                      Notify Contact List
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
                                    :items-per-page="15"
                                    :search="search"
                                    class="elevation-2"
                                    >

                                    <template v-slot:header.bank_name="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterNameInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterNameInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the notify_contact name"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterNameInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>

                                    
                                    <template v-slot:header.mobile="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterShortCodeInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 200px">
                                            <v-text-field
                                            v-model="filterShortCodeInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the short code"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterShortCodeInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>
                                    <template v-slot:header.bank_email="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterEmailInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterEmailInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the type"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterEmailInput = ''"
                                            small
                                            text
                                            color="primary"
                                            class="ml-2 mb-2"
                                            >Clean</v-btn>
                                        </div>
                                        </v-menu>
                                    </template>

                                    <template v-slot:header.bank_type="{ header }">
                                        {{ header.text }}
                                        <v-menu offset-y :close-on-content-click="false">
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon v-bind="attrs" v-on="on">
                                            <v-icon small :color="filterTypeInput ? '#089bab' : ''">
                                                mdi-filter
                                            </v-icon>
                                            </v-btn>
                                        </template>
                                        <div style="background-color: white; width: 280px">
                                            <v-text-field
                                            v-model="filterTypeInput"
                                            autofocus
                                            class="pa-4"
                                            type="text"
                                            label="Enter the search term"
                                            ></v-text-field>
                                            <v-btn
                                            @click="filterTypeInput = ''"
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
                                    <a  class='btn btn-xs btn-info text-white' @click="editNotifyContact(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                    <a class='btn btn-xs btn-danger text-white' @click="deleteNotifyContact(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                   
                                    </template>
                                  
                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                   

             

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
                </v-app>
            </div>
        </div>
         <!-- notify_contact modal -->
        <div id="right_modal_item" v-if="notifyContact" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="notifyContact=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close"  @click="notifyContact=false" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 20px 0 0 0;">
                            <div class="container-fluid pt-3">
                                <div class="row">
                                    <div class="col">
                                        <form  enctype="multipart/form-data">

                                             <div class="row setup-content" id="address" >
                                                <div class="col-sm-12">
                                                    <div class="col-md-12 p-0">
                                                        <div class=" text-left pb-3">

                                                            <div class="row">
                                                                <div class="col-4 p-1">
                                                                  <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                         <v-select v-model="fields.notify_party_id" :options="notifyParty" label="name" :reduce="types=>types.id" id="notifyParty">
                                                                        </v-select>
                                                                        <label for="notifyParty">Notify Party</label>
                                                                        <small v-if="errors.notify_party_id" class="text-danger">{{ errors.notify_party_id[0] }}</small>
                                                                    </div>
                                                                </div>      
                                                            </div>

															    <div class="row" v-for="(contact,index) in fields.contact_information" :key="index">
                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'name-'+index"
                                                                            v-model="contact.name"
                                                                            placeholder="Name" autocomplete="off" />
                                                                        <label :for="'name-'+index">Name</label>
                                                                      
                                                                    </div>
                                                                </div>

                                                                <div class="col-4 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'contact_no-'+index"
                                                                            v-model="contact.contact_no"
                                                                            placeholder="Contact NO" autocomplete="off" />
                                                                        <label :for="'contact_no-'+index">Contact NO</label>
                                                                      
                                                                    </div>
                                                             </div>
															 
															  <div class="col-3 p-1">
                                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            :id="'address-'+index"
                                                                             v-model="contact.address"
                                                                            placeholder="Address" autocomplete="off" />
                                                                        <label :for="'address-'+index" >Address</label>
                                                                   
                                                                    </div>
                                                             </div>
															 
														

                                                                <div class="col-md-1">
                                                                    <button v-if="index !== 0"
                                                                        class="btn btn-xs btn-danger text-white"
                                                                        @click="removeNotifyContactRow(index)">
                                                                        <i class="ace-icon fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                               
                                                            </div>
                                                            <div class="col-md-6">
                                                                <button type="button" class="btn btn-xs btn-success text-white"
                                                                        @click="addNotifyContactRow">
                                                                        <i class="ace-icon fa fa-plus"></i>
                                                                </button>
                                                            </div>
                                                             <div class="col-md-6">
                                                         <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()"> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                                                        </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- notify_contact modal -->
        <!-- Start :: Edit Modal -->
    <div id="splTrack-modal" v-if="dialogEdit" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-primary">Edit Notify Contarct</h4>
                    <a
                    data-toggle="tooltip"
                    data-dismiss="modal"
                    data-placement="top"
                    title=""
                    data-original-title="Back"
                    class="btn btn-danger btn-sm"
                    @click="dialogEdit = false"
                    ><i class="fa fa-window-close text-white"></i
                    ></a>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                   <div class="col-12 ">
                                        <div class="form-group has-float-label has-required"
                                            style="margin-bottom: 0px">
                                                <v-select v-model="fieldsEdit.notify_party_id" :options="notifyParty" label="name" :reduce="types=>types.id" id="notifyParty">
                                                    </v-select>
                                                        <label for="notifyParty">Notify Party</label>
                                                        <small v-if="errors.notify_party_id" class="text-danger">{{ errors.notify_party_id[0] }}</small>
                                          </div>
                                        </div>    
                                                 <div class="col-12"> 
                                             
                                                                    <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="name" v-model="fieldsEdit.name"
                                                                            placeholder="Name" autocomplete="off" />
                                                                        <label for="name">Name</label>
                                                                       
                                                                    </div>
                                                                
                                                  </div>

                                                    <div class="col-12"> 
                                             <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="contact_no" v-model="fieldsEdit.contact_no"
                                                                            placeholder="Contact NO" autocomplete="off" />
                                                                        <label for="contact_no">Contact NO</label>
                                                                       
                                                                    </div>
                                                  </div>

                                            <div class="col-12">
                                                    <div class="form-group has-float-label"
                                                                        style="margin-bottom: 0px">
                                                                        <input type="text" class="form-control"
                                                                            id="address" v-model="fieldsEdit.address"
                                                                            placeholder="Address" autocomplete="off" />
                                                                        <label for="address">Address</label>
                                                                        
                                                                    </div>
                                                                </div>   
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                    <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="update()">Update</button>
                                                    </div>
                                       </form>
                                   </div>
                             </div>
                        </div>
    <!-- End :: Edit Modal -->
    </div>
</template>
<script>
export default {
    name: "notifyContact",
    data() {
        return {
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            notifyContact: false,
            dialogDelete: false,
            dialog: false,
            dialogEdit: false,
            dialogBranch:false,
            permission:false,
            modalType:'Add',
            modalTitle:'',
            key:'',
            fields: {
                notify_party_id: "",
                contact_information: [
                    {name:'',contact_no:'',address:''}
                                     ]
            },
             fieldsEdit:{
                notify_party_id: "",
                id:'',
                name:'',
                contact_no:'',
                address:''
            },
            search: "",
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                //   width: "7%",
                    divider: true,
                    class: "custom-header",
                },
                {
                    text: "Notify Party",
                    value: "notify_party.name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                
                {
                    text: "Name",
                    value: "name",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Contact No",
                    value: "contact_no",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                   {
                    text: "Address",
                    value: "address",
                    align: "center",
                //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Actions",
                    value: "actions",
                //   width: "25%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData: [],
            notifyParty: [],
            errors:{}
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.notifyContact;
        console.log(this.tableData);
        this.notifyParty = this.attributes.notifyParty;
    },
    computed: {
        filteredData() {

            let conditions = [];

            if (this.filterNameInput) {
                conditions.push(this.filterName);
            }
            if (this.filterPhoneInput) {
                conditions.push(this.filterPhone);
            }
            if (this.filterShortCodeInput) {
                conditions.push(this.filterShortCode);
            }
            if (this.filterEmailInput) {
                conditions.push(this.filterEmail);
            }
            if (this.filterTypeInput) {
                conditions.push(this.filterType);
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
        filterName(item) {
            return item.bank_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
        addNotifyContact()
        {
            this.fields= {
                notify_party_id: "",
                contact_information: [
                                {name:'',contact_no:'',address:''}  
                                  ]
            };
            this.key='';
            this.notifyContact = true;
            this.modalType = 'Add';
            this.modalTitle = `Add Notify Party Contarct`;
        },
        deleteNotifyContact(data, k){
            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.name = data.name;
            this.fieldsEdit.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/merch/setup/buyer_notify_contact/'+this.fieldsEdit.id)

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
           
        },
          editNotifyContact(data, k){
             this.dialogEdit= true;
             this.fieldsEdit.notify_party_id = parseInt(data.notify_party_id);
             this.fieldsEdit.id = data.id;
             this.fieldsEdit.contact_no = data.contact_no;
             this.fieldsEdit.name = data.name;
             this.fieldsEdit.address = data.address;
             this.fieldsEdit.index = k;
        },
        addNotifyContactRow()
        {
            this.fields.contact_information.push({id:'',name:'',contact_no:'',address:''});
        },
        removeNotifyContactRow(index)
        {
            if (this.fields.contact_information.length !== 1) {
                this.fields.contact_information.splice(index, 1);
            }
        },
        update(){
            console.log(this.fieldsEdit);
            try{

                axios.patch('/merch/setup/buyer_notify_contact/'+this.fieldsEdit.id, this.fieldsEdit)
                     .then(response => {
                         if(response.data.status === true)
                          {
                            var k = this.fieldsEdit.index;
                            console.log(response.data.value);
                            this.filteredData[k].notify_party = response.data.value.notify_party;
                            this.filteredData[k].notify_party_id = response.data.value.notify_party_id;
                            this.filteredData[k].id = response.data.value.id;
                            this.filteredData[k].name = response.data.value.name;
                            this.filteredData[k].contact_no = response.data.value.contact_no;
                            this.filteredData[k].address = response.data.value.address;
                            console.log(response.data.value);
                           
                            this.fieldsEdit={
                                notify_party_id: "",
                                id:'',
                                name:'',
                                contact_no:'',
                                address:''
                                            };
                            }
                       this.dialogEdit= false;
                       $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
           } catch (e){
             console.log(e)
           }
        },

      
     
        save()
        {
             axios.post("/merch/setup/buyer_notify_contact",this.fields)
                   .then((response) => {
                    console.log(this.filteredData);
                        if(response.data.status === true)
                        {
                          for (let i = 0; i < Object.values(response.data.value).length; i++) {
                              this.filteredData.unshift(response.data.value[i]);
                                            }

                this.fields= {
                notify_party_id: "",
                contact_information:[]
                             };
                          
                            this.notifyContact = false;
                        }
                        $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                   })
        },
       
    }

};
</script>
<style>
.vs__search,
.vs__search:focus {
 -webkit-appearance:none;
 -moz-appearance:none;
 appearance:none;
 background:none;
 border:1px solid transparent;
 border-left:none;
 box-shadow:none;
 color:var(--vs-search-input-color);
 flex-grow:1;
 font-size:var(--vs-font-size);
 line-height:var(--vs-line-height);
 margin:4px 0 0;
 max-width:100%;
 outline:none;
 padding:0 7px;
 width:0;
 z-index:1;
 height: 20px;
}
</style>
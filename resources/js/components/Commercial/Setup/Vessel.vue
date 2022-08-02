<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addVessel"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                      Vessel List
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
                                    <template v-slot:header.Vessel_name="{ header }">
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
                                            label="Enter the Vessel name"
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
                                    <template v-slot:header.Vessel_email="{ header }">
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

                                    <template v-slot:header.Vessel_type="{ header }">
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
                                    <a class='btn btn-xs btn-info text-white' @click="editVessel(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                   
                                    </template>
                                     <template v-slot:item.status="{ item }">
                                       <i v-if="item.status=='A'" class="fa fa-check-circle-o  text-success" style="font-size: 25px;"  aria-hidden="true"></i>
                                       <i v-if="item.status=='D'" class="fa fa-times-circle text-danger" style="font-size: 25px;" aria-hidden="true"></i>
                                    </template>

                                    </v-data-table>
                                </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                     
                   <!-- Start :: Add Modal -->
    <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-primary">Vessel</h4>
                    <a
                    data-toggle="tooltip"
                    data-dismiss="modal"
                    data-placement="top"
                    title=""
                    data-original-title="Back"
                    class="btn btn-danger btn-sm"
                    @click="dialog = false"
                    ><i class="fa fa-window-close text-white"></i
                    ></a>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">

                                    <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="vessel_name" v-model="fields.vessel_name"
                                                    placeholder="Vessel Name" autocomplete="off" />
                                                    <label for="vessel_name">Vessel Name</label>
                                                  <small v-if="errors.vessel_name" class="text-danger">{{ errors.vessel_name[0] }}</small>                  
                                                                    </div>
                                                </div>   
                                             
                                               </div>
                                           </div>
                                      </div>
                                      <div class="modal-footer">
                                      <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="save()">Save</button>
                                      </div>
                </form>
                                   </div>
                             </div>
                        </div>
    <!-- End :: Add Modal -->

              <!-- Start :: Edit Modal -->
    <div id="splTrack-modal" v-if="dialogEdit" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-primary">Edit Vessel</h4>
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
                                <div class="col-12">

                                    <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="vessel_name" v-model="fieldsEdit.vessel_name"
                                                    placeholder="Vessel Name" autocomplete="off" />
                                                    <label for="vessel_name">Vessel Name</label>
                                                  <small v-if="errors.vessel_name" class="text-danger">{{ errors.vessel_name[0] }}</small>                  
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
                </v-app>
            </div>
        </div>
   
    </div>
</template>
<script>
export default {
    name: "vessel",
    data() {
        return {
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            dialogDelete: false,
            dialog: false,
            dialogEdit: false,
            modalType:'Add',
            modalTitle:'',
            message:'',
            units:'',
            fields: {
                vessel_name: ""
            },
             fieldsEdit:{
                id:"",
              vessel_name: "",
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
                    text: "Vessel Name",
                    value: "vessel_name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Status",
                    value: "status",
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
            errors:{}
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.vessel;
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
            return item.Vessel_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
      
        addVessel()
        {
            this.fields= {
                vessel_name: ""
            };
            this.dialog = true;
            
        },
          editVessel(data, k){
            this.errors = {
                    vessel_name:[],
                };
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.vessel_name = data.vessel_name;
            this.fieldsEdit.index = k;
            this.dialogEdit = true;
        },
        update(){
            console.log(this.fieldsEdit);
            try{
                axios.patch('/commercial/setup/vessel/'+this.fieldsEdit.id, this.fieldsEdit)
                     .then(response => {

                        var k = this.fieldsEdit.index;
                        if(response.data.status === true){
                            console.log(response.data);
                            this.filteredData[k].vessel_name = response.data.value.vessel_name;
                            this.fieldsEdit={
                                id:"",
                                vessel_name: "",
                                        };
                            this.dialogEdit= false;
                        }
                       $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
           } catch (e){
             console.log(e)
           }
        },
        save()
        {
            this.errors = {
                    vessel_name:[],
                };

            if(!this.fields.vessel_name){
                   this.errors[`vessel_name`] = ["The vessel name field is required"];
                }
            else{
                  axios.post("/commercial/setup/vessel",this.fields)
                   .then((response) => {
                    console.log(this.filteredData);
                        if(response.data.status === true)
                        {
                            console.log(response.data.value);
                            this.filteredData.unshift(response.data.value);
                            this.dialog = false;
                        }
                        $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                   })
                }
                  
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
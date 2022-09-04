<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addSupplierShade"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                      EPZ List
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
                                    <template #item.index="{ item }">
                                        {{ tableData.indexOf(item) +1 }}
                                    </template>
                                    <template v-slot:item.actions="{ item }">  
                                    <a  class='btn btn-xs btn-info text-white' @click="editSupplierShade(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                    <a class='btn btn-xs btn-danger text-white' @click="deleteSupplierShade(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                   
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
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fields.address}}?</v-card-title>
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
   
        <!-- Start :: Add Edit Modal -->
    <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-primary">{{modalTitle}}</h4>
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
                                   <div class="col-12 ">
								      <div class="row" >
									  <div class="col-12 " >
                                        <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="name" v-model="fields.name"
                                                    placeholder="Name" autocomplete="off" />
                                                <label for="name">Name</label>
                                        </div>
                                      </div>
									  
									  <div class="col-12 ">
                                      <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="address" v-model="fields.address"
                                                    placeholder="Address" autocomplete="off" />
                                                <label for="address">Address</label>
                                                </div>
                                                </div>
                                            </div>
                                            </div> 
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()"> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                                </div>
                                       </form>
                                   </div>
                             </div>
                        </div>
    <!-- End :: Add Edit Modal -->
    </div>
</template>
<script>
export default {
    name: "epz",
    data() {
        return {
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            key:'',
            fields: {
                name:"",
                address:""
            },
             fieldsEdit:{
                name:"",
                address:""
               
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
                    text: "Name",
                    value: "name",
                    align: "center",
                //   width: "20%",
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
            supplierList: [],
            errors:{}
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.epz;
       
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
        addSupplierShade()
        {
           this.fields= {
                name:"",
                address:""
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `EPZ`;
        },
        deleteSupplierShade(data, k){
             this.fields= {
                name:"",
                address:""
            };
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.address = data.name;
            this.fields.index = k;
        },

        addSupplierShadeRow()
        {
            this.fields.shade.push({address:''});
        },
        removeSupplierShadeRow(index)
        {
            if (this.fields.shade.length !== 1) {
                this.fields.shade.splice(index, 1);
            }
        },
        deleteConfirm(){
            try{
                axios.delete('/commercial/setup/epz/'+this.fields.id)

                .then(response => {
                        if(response.data.type === 'success'){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                             this.dialogDelete = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
           
        },
        editSupplierShade(data, k){
            this.fields.name = data.name;
            this.fields.id = data.id;
            this.fields.address = data.address;
            this.fields.index = k;
            this.dialog= true;
            this.modalType = 'Update';
            this.modalTitle = `Edit`;
                            },
  
        update(){
          
            try{

                axios.patch('/commercial/setup/epz/'+this.fields.id, this.fields)
                     .then(response => {
                            var k = this.fields.index;
                            console.log(response.data.value);
                            if(response.data.status === true)
                        {
                            this.filteredData[k].id = response.data.value.id;
                            this.filteredData[k].address = response.data.value.address;
                            this.filteredData[k].name = response.data.value.name;
                           
                            this.fields= {
                                    name:"",
                                    address:""
                                        };
                        }
                                this.dialog= false;
                                $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
                } catch (e){
                    console.log(e)
                }
        },
        save()
        {
             axios.post("/commercial/setup/epz",this.fields)
                   .then((response) => {
                    console.log(this.filteredData);


                        if(response.data.status === true)
                        {
                           
                              this.filteredData.unshift(response.data.value);
                        
                            this.dialog = false;
                        }
                        this.fields= {
                          name:"",
                          address:""
                            };
                        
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
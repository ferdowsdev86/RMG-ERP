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
                                      Country List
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
                                    <a  class='btn btn-xs btn-info text-white' @click="editCountry(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                    <a class='btn btn-xs btn-danger text-white' @click="deleteCountry(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                   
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
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fields.cnt_name}}?</v-card-title>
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
								      <div class="row">
									  <div class="col-6 ">
                                        <div class="form-group has-float-label has-required"
                                        style="margin-bottom: 0px">
                                        <input type="text" class="form-control"
                                            id="cnt_name" v-model="fields.cnt_name"
                                            placeholder="Country Name" autocomplete="off" />
                                        <label for="cnt_name">Country Name</label>
                                        </div>
                                        </div>
                                        <div class="col-6 ">
                                        <div class="form-group has-float-label"
                                        style="margin-bottom: 0px">
                                        <input type="text" class="form-control"
                                            id="cnt_cash_incentive" v-model="fields.cnt_cash_incentive"
                                            placeholder="Cash Incentive" autocomplete="off" />
                                        <label for="cnt_cash_incentive">Cash Incentive</label>
                                        </div>
                                        </div>
                                        <div class="col-6 ">
                                        <div class="form-group has-float-label"
                                        style="margin-bottom: 0px">
                                        <input type="text" class="form-control"
                                            id="cnt_code" v-model="fields.cnt_code"
                                            placeholder="Code" autocomplete="off" />
                                        <label for="cnt_code">Code</label>
                                        </div>
                                        </div>
                                        <div class="col-6 ">
                                        <div class="form-group has-float-label"
                                        style="margin-bottom: 0px">
                                        <input type="text" class="form-control"
                                            id="carton_type" v-model="fields.carton_type"
                                            placeholder="Carton Type" autocomplete="off" />
                                        <label for="carton_type">Carton Type</label>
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
    name: "supplierShade",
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
                cnt_name:"",
                cnt_cash_incentive:"",
                cnt_code:"",
                carton_type:""
            },
             fieldsEdit:{
                cnt_name:"",
                cnt_cash_incentive:"",
                cnt_code:"",
                carton_type:""
               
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
                    text: "Country Name",
                    value: "cnt_name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Cash Incentive",
                    value: "cnt_cash_incentive",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Code",
                    value: "cnt_code",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Carton Type",
                    value: "carton_type",
                    align: "center",
                //   width: "20%",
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
        this.tableData = this.attributes.country;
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
       
        addSupplierShade()
        {
           this.fields= {
                cnt_name:"",
                cnt_cash_incentive:"",
                cnt_code:"",
                carton_type:""
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Country`;
        },
        deleteCountry(data, k){
             this.fields= {
                cnt_name:"",
                cnt_cash_incentive:"",
                cnt_code:"",
                carton_type:""
            };
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.shade_name = data.shade_name;
            this.fields.index = k;
        },

        deleteConfirm(){
            try{
                axios.delete('/merch/setup/country/'+this.fields.id)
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
        editCountry(data, k)
        {
            this.fields.cnt_id = data.cnt_id;
            this.fields.cnt_name = data.cnt_name;
            this.fields.cnt_cash_incentive = data.cnt_cash_incentive;
            this.fields.carton_type = data.carton_type;
            this.fields.cnt_code = data.cnt_code;
            this.fields.index = k;
            this.dialog= true;
            this.modalType = 'Update';
            this.modalTitle = `Edit`;
        },
  
        update(){
            try{

                axios.patch('/merch/setup/country/'+this.fields.id, this.fields)
                     .then(response => {
                            var k = this.fields.index;
                            console.log(response.data.value);
                            if(response.data.status === true)
                        {
                            this.filteredData[k].cnt_id = response.data.value.cnt_id;
                            this.filteredData[k].cnt_cash_incentive = response.data.value.cnt_cash_incentive;
                            this.filteredData[k].cnt_name = response.data.value.cnt_name;
                            this.filteredData[k].cnt_code = response.data.value.cnt_code;
                            this.filteredData[k].carton_type = response.data.value.carton_type;
                            this.fields= {
                                cnt_name:"",
                                cnt_cash_incentive:"",
                                cnt_code:"",
                                carton_type:""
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
             axios.post("/merch/setup/country",this.fields)
                   .then((response) => {
                    console.log(this.filteredData);
                        if(response.data.status === true)
                        {
                        this.filteredData.unshift(response.data.value);
                        this.dialog = false;
                        }
                        this.fields= {
                            cnt_name:"",
                            cnt_cash_incentive:"",
                            cnt_code:"",
                            carton_type:""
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
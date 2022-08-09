<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addCategory"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                    Category List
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
                                    <template v-slot:header.Port_name="{ header }">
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
                                            label="Enter the category name"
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
                                    <template v-slot:header.Port_email="{ header }">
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

                                    <template v-slot:header.Port_type="{ header }">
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
                                    <a class='btn btn-xs btn-info text-white' @click=" editcategory(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                     <a  class='btn btn-xs btn-danger text-white' @click="deleteCategory(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                    </template>
                                     <template v-slot:item.status="{ item }">
                                       <i v-if="item.status=='1'" class="fa fa-check-circle-o  text-success" style="font-size: 25px;"  aria-hidden="true"></i>
                                       <i v-if="item.status=='0'" class="fa fa-times-circle text-danger" style="font-size: 25px;" aria-hidden="true"></i>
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
                                    <div class="col-12">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px">
                                        <input type="text" class="form-control"
                                                                id="category_name" v-model="fields.category_name"
                                                                placeholder="Category" autocomplete="off" />
                                                                <label for="category_name">Category</label>
                                                                <small v-if="errors.category_name" class="text-danger">{{ errors.category_name[0] }}</small>                  
                                                                </div>
                                                                </div> 

                                    <div class="col-12">
                                                <div class="form-group has-float-label"
                                                style="margin-bottom: 0px">
                                                <input type="text" class="form-control"
                                                    id="remarks" v-model="fields.remarks"
                                                    placeholder="Remarks" autocomplete="off" />
                                                    <label for="remarks">Remarks</label>
                                                  <small v-if="errors.remarks" class="text-danger">{{ errors.remarks[0] }}</small>                  
                                                    </div>
                                                </div> 

                                  <div class="col-12">
                                    <div class="form-group has-float-label" >
                                            <v-select
                                                :options="[
                                                    { label: 'Active', value: 1 },
                                                    { label: 'InActive', value: 0 },
                                                    ]"
                                                v-model="fields.status"
                                                autocomplete="off"
                                                placeholder="Select Status"
                                                label="label"
                                                :reduce="(label) => label.value"
                                            >  </v-select>
                                            <label for="status">Status</label>
                                                        </div>
                                                    </div> 
											</div> 
                                        </div>
                                    </div>
                                      <div class="modal-footer">
                                      <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()">{{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                                     </div>
                                     </form>
                                   </div>
                             </div>
                        </div>
                       <!-- End :: Add Modal -->


                               <!-- delete modal -->
                                    <v-dialog v-model="dialogDelete" max-width="500px">
                                        <v-card>
                                            <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fields.category_name}}?</v-card-title>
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
   
    </div>
</template>
<script>
export default {
    name: "category",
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
            modalTitle:'Category',
            message:'',
            fields: {
                category_name: "",
                remarks:"",
                status:1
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
                    text: "Category",
                    value: "category_name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },

                {
                    text: "Remarks",
                    value: "remarks",
                    align: "center",
                //   width: "25%",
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
            countryList: [],
            errors:{}
        };
    },
    props: ["attributes"],
    created() {
        this.tableData = this.attributes.category;
    
        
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
            return item.Port_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
      
        addCategory()
        {
            this.fields= {
                 category_name: "",
                 remarks:"",
                 status:1
            };
             this.modalType = 'Add';
            this.modalTitle = `Catagory`;
            this.dialog = true;
            
        },
        deleteCategory(data, k){
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.category_name = data.category_name;
            this.fields.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/compliance-category/'+this.fields.id)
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
          editcategory(data, k){
            this.fields = {
                
                id: data.id,
                category_name: data.category_name,
                remarks: data.remarks,
                status: parseInt(data.status),
                index: k,
            };
            this.modalType = 'Edit';
            this.modalTitle = `Edit Catagory`;
            this.dialog = true;
        },
        update(){
        
            try{
                axios.put('/compliance-category/'+this.fields.id, this.fields)
                     .then(response => {

                        var k = this.fields.index;
                        if(response.data.status === true){
                            console.log(response.data);
                            this.filteredData[k].category_name = response.data.value.category_name;
                            this.filteredData[k].remarks = response.data.value.remarks;
                            this.filteredData[k].status = response.data.value.status;
                            
                            this.fields={
                           category_name: "",
                            remarks:"",
                            status:1
                                        };
                            this.dialog= false;
                        }
                       $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
           } catch (e){
             console.log(e)
           }
        },

        save()
        {
             try {
                axios
                    .post("compliance-category", this.fields).then((response) => {
                        console.log(response.data);
                        if (response.data.type === "success") {
                            this.filteredData.unshift(response.data.value)
                            this.fields = {
                                category_name: "",
                                remarks: "",
                                status: "",
                            };
                            this.dialog = false;
                        }
                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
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
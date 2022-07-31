<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addFile"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                <div class="panel-heading">
                                    <v-card-title class="custom-header">
                                      File List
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

                                    <template v-slot:header.File_name="{ header }">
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
                                            label="Enter the File name"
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
                                    <template v-slot:header.File_email="{ header }">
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

                                    <template v-slot:header.File_type="{ header }">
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
                                    <a v-if="item.status==1" class='btn btn-xs btn-info text-white' @click="editFile(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                    <a class='btn btn-xs btn-danger text-white' @click="deleteFile(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                    </template>
                                     <template v-slot:item.status="{ item }">
                                     <div v-if="item.status==1" style="font-size: 0.875rem; margin: 0px !important;" class="bg-success ">
                                     Created
                                     </div>
                                    <div v-if="item.status==2" style="font-size: 0.875rem; margin: 0px !important;" class="bg-danger text-white">
                                      Close
                                     </div>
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
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white">File Generate</h4>
                    <a
                    data-toggle="tooltip"
                    data-dismiss="modal"
                    data-placement="top"
                    title=""
                    data-original-title="Back"
                    class="btn btn-danger btn-sm text-white"
                    @click="dialog = false"
                    ><i class="fa fa-window-close"></i
                    ></a>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-6">

                                      <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px">
                                             <v-select v-model="fields.hr_unit" label="hr_unit_short_name" @input="file_check(fields.hr_unit)" :options="units" :reduce="unit=>unit.hr_unit_id"
                                             placeholder="Choose Unit..."></v-select>
                                             <label for="type">Unit</label>
                                             <small v-if="errors.hr_unit" class="text-danger">{{ errors.hr_unit[0] }}</small>
                                            </div>
                                                </div>   
                                                 <div class="col-6"> 
                                                                 <div class="form-group has-float-label has-required"
                                                                        style="margin-bottom: 0px">
                                                                   <input type="text" class="form-control" id="file_no" v-model="fields.file_no" placeholder="File No" autocomplete="off" readonly />
                                                                   <label for="type">File No</label>
                                                                        <small v-if="errors.file_no" class="text-danger">{{ errors.file_no[0] }}</small>
                                                                 </div>  
                                                  </div>
                                               </div>
                                           </div>
                                      </div>
                                      <div class="modal-footer">
                                      <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="save()">Generate</button>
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
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white">Edit File</h4>
                    <a
                    data-toggle="tooltip"
                    data-dismiss="modal"
                    data-placement="top"
                    title=""
                    data-original-title="Back"
                    class="btn btn-danger btn-sm text-white"
                    @click="dialogEdit = false"
                    ><i class="fa fa-window-close"></i
                    ></a>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                         <v-select v-model="fieldsEdit.status" label="value"  :options="status" :reduce="status=>status.key"
                                             placeholder="Choose Status..." ></v-select>
                                </div>   
                            <div class="col-6">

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

                     <!-- delete modal -->
                <v-dialog v-model="dialogDelete" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.file_no}}?</v-card-title>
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
    name: "cmFile",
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
                file_no: "",
                hr_unit: "",
                file_type: "",
                status:""
            },
             fieldsEdit:{
              file_no: "",
              hr_unit: "",
              file_type: "",
              status:""
            },
            types:[{'key':1,'value':'Master For Fabric'},{'key':2,'value':'Machinery,Asset'}],
            status:[{'key':1,'value':'created'},{'key':2,'value':'close'}],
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
                    text: "Unit",
                    value: "unit.hr_unit_short_name",
                    align: "center",
                //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "File No",
                    value: "file_no",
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
        this.tableData = this.attributes.cmFile;
        this.units = this.attributes.unit;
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
            return item.File_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterShortCode(item) {
            return item.short_code?.toLowerCase().includes(this.filterShortCodeInput.toLowerCase());
        },
        filterType(item) {
            return item.type?.toLowerCase().includes(this.filterTypeInput.toLowerCase());
        },
      
        addFile()
        {
            this.fields= {
              file_no: "",
              hr_unit: "",
              file_type: "",
              status:1
            };
            this.dialog = true;
            
        },
        deleteFile(data, k){
            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.file_no = data.file_no;
            this.fieldsEdit.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/commercial/setup/file/'+this.fieldsEdit.id)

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

        file_check(data){
     
        axios.get('/commercial/setup/previous_file_check/'+data)
            .then((response) => {
               console.log(response.data);

               if(response.data.file_no==null){
                
                if(data==1){
        this.fields.file_no="GB000";
       }
       else if(data==2){
          this.fields.file_no="CB000";

       }
        else if(data==3){
        this.fields.file_no="AB000";
       }else{

       }


               }else{

               this.message = "File : "+response.data.file_no;
              
               this.fields.file_no = response.data.file_no;

                let result = this.fields.file_no.substring(2);

               if(data==1){

                let addNumber = parseInt(result)+1;
                let text = addNumber.toString();
                let length = text.length;

                if(length==1){
                this.fields.file_no="GB"+(text.padStart(3, '0'));
                }
                else if(length==2){
               this.fields.file_no="GB"+(text.padStart(3, '0'));
                 }
                 else{
                  this.fields.file_no="GB"+(parseInt(result)+1);
                 }
       }
       else if(data==2){
        let addNumber = parseInt(result)+1;
                let text = addNumber.toString();
                let length = text.length;

                if(length==1){
                this.fields.file_no="CB"+(text.padStart(3, '0'));
                }
                else if(length==2){
               this.fields.file_no="CB"+(text.padStart(3, '0'));
                 }
                 else{
                  this.fields.file_no="CB"+(parseInt(result)+1);
                 }
          

       }
        else if(data==3){
            let addNumber = parseInt(result)+1;
                let text = addNumber.toString();
                let length = text.length;

                if(length==1){
                this.fields.file_no="AB"+(text.padStart(3, '0'));
                }
                else if(length==2){
               this.fields.file_no="AB"+(text.padStart(3, '0'));
                 }
                 else{
                  this.fields.file_no="AB"+(parseInt(result)+1);
                 }
       

       }
    else{

       }

               }
               
            })
            .catch((error) => {
                console.log(error);
            });

      
  
         },
          editFile(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.file_no = data.file_no;
            this.fieldsEdit.hr_unit = data.hr_unit;
            if(data.status==1){
            this.fieldsEdit.status = 'created';
            }else{
            this.fieldsEdit.status = 'close';
            }
            this.fieldsEdit.index = k;
            this.dialogEdit = true;
        },
        update(){
            console.log(this.fieldsEdit);
            if(this.fieldsEdit.status=='created'){
            this.fieldsEdit.status =1;
            }
            if(this.fieldsEdit.status=='close'){
            this.fieldsEdit.status =2;
            }


            try{
                axios.patch('/commercial/setup/file/'+this.fieldsEdit.id, this.fieldsEdit)
                     .then(response => {
                            var k = this.fieldsEdit.index;
                            console.log(this.filteredData[k]);
                            this.filteredData[k].file_no = response.data.value.file_no;
                            this.filteredData[k].hr_unit = response.data.value.hr_unit;
                            this.filteredData[k].file_type = response.data.value.file_type;
                            this.filteredData[k].status  = response.data.value.status;

                            this.fieldsEdit={
                                id:"",
                                file_no: "",
                                hr_unit: "",
                                file_type: "",
                                status: "",
                                          };

                       this.dialogEdit= false;
                       $.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                    })
           } catch (e){
             console.log(e)
           }
        },
        save()
        {

            this.errors = {
                    file_no:[],
                    hr_unit:[],
                };

            if(!this.fields.file_no && !this.fields.short_code ){
                   this.errors[`file_no`] = ["The file no field is required"];
                   this.errors[`hr_unit`] = ["The unit field is required"];
                }
                else{

                  axios.post("/commercial/setup/file",this.fields)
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
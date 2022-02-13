<template>
            <div class="row">
            <div class="col-sm-4">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Passbook Volume</h6>
                    </div>
                    <div class="panel-body">
                        
                           
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="fields.unit" :options="unit" label="hr_unit_name" :reduce="hr_unit_name=>hr_unit_name.hr_unit_id" placeholder="Select Unit">
                                        <template slot="option.hr_unit_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.hr_unit_name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="unit" > Unit </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="page_no" placeholder="Enter Page No" class="form-control" v-model="fields.page_no" autocomplete="off" required/>
                                  <label for="page_no" > Page No </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="volume_no" placeholder="Enter Volume No" class="form-control" v-model="fields.volume_no" autocomplete="off" required/>
                                  <label for="volume_no" > Volume No </label>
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
                                                            Passbook Volume List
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
                                                        :items-per-page="5"
                                                        :search="search"
                                                        class="elevation-1"
                                                        >

                                                        <template v-slot:header.unit.hr_unit_name="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterUnitInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 280px">
                                                                <v-text-field
                                                                v-model="filterUnitInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterUnitInput = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>

                                                        <template v-slot:header.page_no="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterPageInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 280px">
                                                                <v-text-field
                                                                v-model="filterPageInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterPageInput = ''"
                                                                small
                                                                text
                                                                color="primary"
                                                                class="ml-2 mb-2"
                                                                >Clean</v-btn>
                                                            </div>
                                                            </v-menu>
                                                        </template>
                                                        <template v-slot:header.volume_no="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterVolumeInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 200px">
                                                                <v-text-field
                                                                v-model="filterVolumeInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterVolumeInput = ''"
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
                                                                <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editPassBookVolume(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                                <a  class='btn btn-xs btn-danger text-white' @click="deletePassBookVolume(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>  
                                                        </template>
                                                        </v-data-table>
                                                    </div>
                                                    
                                                <!-- </v-card> -->
                                            </v-col>
                                            
                                        </v-row>
                                        <v-row justify="center">
                                            <v-dialog
                                            v-model="dialog"
                                            persistent
                                            max-width="500px"
                                            >
                                            
                                            <v-card>
                                                
                                                <v-card-title class="modal-card-title">
                                                <h6 class="font-weight-bold modal-h4 text-center">Edit Passbook Volume</h6>
                                                </v-card-title>
                                               
                                                <v-card-text class="card-padding">
                                                <v-container>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-select v-model="fieldsEdit.unit" :options="unit" label="hr_unit_name" :reduce="hr_unit_name=>hr_unit_name.hr_unit_id" placeholder="Select Unit">
                                                                <template slot="option.hr_unit_id" slot-scope="option">
                                                                    <div style="display: flex; align-items: baseline">
                                                                        <p>{{ option.hr_unit_name }}</p>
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
                                                            v-model="fieldsEdit.page_no"
                                                            placeholder="Enter Page No"
                                                            label="Page No"
                                                            class="v-text-custom-font"
                                                            
                                                            ></v-text-field>
                                                        </v-col>
                                                        <v-col
                                                            cols="12"
                                                            sm="6"
                                                            md="6"
                                                        >
                                                            <v-text-field
                                                            label="Volume No"
                                                            v-model="fieldsEdit.volume_no"
                                                            placeholder="Enter Volume No"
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
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete volume of {{fieldsEdit.unit }}?</v-card-title>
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
                                    <h4 class="font-weight-bold text-center">Edit Passbook Volume</h4>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-12 ml-auto mr-auto">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fieldsEdit.unit" :options="unit" label="hr_unit_name" :reduce="hr_unit_name=>hr_unit_name.hr_unit_id" placeholder="Select Unit">
                                                    <template slot="option.hr_unit_id" slot-scope="option">
                                                        <div style="display: flex; align-items: baseline">
                                                            <p>{{ option.hr_unit_name }}</p>
                                                        </div>
                                                    </template>
                                                </v-select>
                                                <label for="unit" > Unit </label>
                                            </div>
                                                   
                                        </div>
                                    </div>
                                    <div class="row mt-0">
                                        <div class="col-md-6 ml-auto mr-auto">
                                            <p class="font-weight-bold mb-2">  </p>
                                            <v-text-field
                                                    v-model="fieldsEdit.page_no"
                                                    placeholder="Enter Page No"
                                                    label="Page No"
                                                    ></v-text-field>
                                                   
                                        </div>
                                        <div class="col-md-6 ml-auto mr-auto">
                                            <p class="font-weight-bold mb-2">  </p>
                                                    <v-text-field
                                                    v-model="fieldsEdit.volume_no"
                                                    placeholder="Enter Volume No"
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
    name: "PassBookVolume",
    data() {
        return {
            filterUnitInput: '',
            filterPageInput: '',
            filterVolumeInput: '',
            dialogDelete: false,
            dialog: false,
            fields:{
                unit:'',
                page_no:'',
                volume_no:''
            },
            fieldsEdit:{
                unit:'',
                page_no:'',
                volume_no:'',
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
                { text: 'Unit', value: 'unit.hr_unit_name', align: 'center', width: '38%',filterable: true ,divider: true},
                { text: 'Page No', value: 'page_no', align: 'center', width: '20%',sortable: false, divider: true},
                { text: 'Vol No', value: 'volume_no', align: 'center', width: '20%',sortable: false,divider: true},
                { text: 'Actions', value: 'actions',width: '15%',align: 'center', sortable: false ,divider: true},
                
                
                
            ],
            tableData:[]
        };
    },
    props: ['unit','dbdata'],
    mounted() {
        // console.log('hi');
    },
    created() {
            this.tableData = this.dbdata;
            // console.log(this.tableData);

        },
    computed: {
        filteredData() {

            let conditions = [];
            
            
            if (this.filterUnitInput) {
                conditions.push(this.filterUnit);
            }
            if (this.filterPageInput) {
                conditions.push(this.filterPage);
            }
            if (this.filterVolumeInput) {
                conditions.push(this.filterVolume);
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
        filterUnit(item) {
            return item.unit.hr_unit_name.toLowerCase().includes(this.filterUnitInput.toLowerCase());
        },
        filterPage(item) {
            return item.page_no.toLowerCase().includes(this.filterPageInput.toLowerCase());
        },
        filterVolume(item) {
            return item.volume_no.toLowerCase().includes(this.filterVolumeInput.toLowerCase());
        },
        save(){
            try{
                axios.post('/commercial/setup/passbook_volume', this.fields)
                
                .then(response => {
                           console.log(response.data);
                        if(response.data.type === 'success'){
                            this.filteredData.unshift(response.data.value)
                            this.fields={
                                unit:'',
                                page_no:'',
                                volume_no:''
                            };
                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
            },
        editPassBookVolume(data, k){
            this.fieldsEdit.unit = data.unit.hr_unit_id
            this.fieldsEdit.page_no = data.page_no;
            this.fieldsEdit.volume_no = data.volume_no;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.index = k;
            // $("#editModal").modal('show');
            this.dialog = true;
        },
        update(){
            
            try{
                axios.patch('/commercial/setup/passbook_volume/'+this.fieldsEdit.id, this.fieldsEdit)
               
                .then(response => {
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            this.filteredData[k].unit.hr_unit_id = response.data.value[0].unit.hr_unit_id;
                            this.filteredData[k].unit.hr_unit_name = response.data.value[0].unit.hr_unit_name;
                            this.filteredData[k].page_no = response.data.value[0].page_no;
                            this.filteredData[k].volume_no = response.data.value[0].volume_no;
                            this.fieldsEdit={
                                unit:'',
                                page_no:'',
                                volume_no:'',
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
        deletePassBookVolume(data, k){

            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.unit = data.unit.hr_unit_name;
            this.fieldsEdit.index = k;
        },
        
        
        deleteConfirm(){
            try{
                axios.delete('/commercial/setup/passbook_volume/'+this.fieldsEdit.id)
               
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


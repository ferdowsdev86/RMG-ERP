<template>
            <div class="row">
            <div class="col-sm-5">
                
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>BTB From Date</h6>
                    </div>
                    <div class="panel-body">
                        
                           
                            
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="btb_from_date" name="prd_type_name" placeholder="Enter Btb From Date" class="form-control" v-model="fields.name" autocomplete="off" required/>
                                  <label for="btb_from_date" > BTB From Date </label>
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
                                                            Btb From Date List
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
                                                        class="elevation-2"
                                                        >

                                                        <template v-slot:header.name="{ header }">
                                                            {{ header.text }}
                                                            <v-menu offset-y :close-on-content-click="false">
                                                            <template v-slot:activator="{ on, attrs }">
                                                                <v-btn icon v-bind="attrs" v-on="on">
                                                                <v-icon small :color="filterInput ? '#089bab' : ''">
                                                                    mdi-filter
                                                                </v-icon>
                                                                </v-btn>
                                                            </template>
                                                            <div style="background-color: white; width: 280px">
                                                                <v-text-field
                                                                v-model="filterInput"
                                                                autofocus
                                                                class="pa-4"
                                                                type="text"
                                                                label="Enter the search term"
                                                                ></v-text-field>
                                                                <v-btn
                                                                @click="filterInput = ''"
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
                                                                <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editFromDate(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                                <a  class='btn btn-xs btn-danger text-white' @click="deleteFromDate(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>  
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
                                                <h6 class="font-weight-bold modal-h4 text-center">Edit Btb From Date</h6>
                                                </v-card-title>
                                               
                                                <v-card-text class="card-padding">
                                                <v-container>
                                                    <v-row>
                                                        <v-col
                                                            cols="12"
                                                            sm="12"
                                                            md="12"
                                                        >
                                                            <v-text-field
                                                            v-model="fieldsEdit.name"
                                                            placeholder="Enter Btb From Date"
                                                            label="Btb From Date"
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
                
            </div>
        </div><!-- /.page-content -->
</template>

<script>
export default {
    
    name: "BtbFromDate",
    data() {
        return {
            filterInput: '',
            dialogDelete: false,
            dialog :false,
            fields:{
                name:""
            },
            fieldsEdit:{
                name:"",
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
                { text: 'Name', value: 'name', align: 'center', width: '75%',filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',width: '15%',align: 'center', sortable: false ,divider: true},
                
                
                
            ],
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
    computed: {
        filteredData() {

            let conditions = [];
            
            if (this.filterInput) {
                conditions.push(this.filterBtbFromDate);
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
        filterBtbFromDate(item) {
            return item.name.toLowerCase().includes(this.filterInput.toLowerCase());
        },
        save(){
                try{
                    axios.post('/commercial/setup/btb_from_date', this.fields)
                
                    .then(response => {
                        // console.log(response.data);
                            if(response.data.type === 'success'){
                                this.filteredData.unshift(response.data.value)
                                this.fields={
                                    name:""
                                };
                            }
                            $.notify(response.data.message, response.data.type);
                        })
                } catch (e){
                    console.log(e)
                }
            },
        editFromDate(data, k){
            // console.log(data);
            this.fieldsEdit.name = data.name;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.index = k;
            this.dialog = true;
        },
        update(){
            try{
                axios.patch('/commercial/setup/btb_from_date/'+this.fieldsEdit.id, this.fieldsEdit)
               
                .then(response => {
                        // console.log(response.data);
                        if(response.data.type === 'success'){
      
                            var k = this.fieldsEdit.index;
                            this.filteredData[k].name = response.data.value.name;
                            this.fieldsEdit={
                                name:"",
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
        deleteFromDate(data, k){

            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.name = data.name;
            this.fieldsEdit.index = k;
        },
        
        
        deleteConfirm(){
            try{
                axios.delete('/commercial/setup/btb_from_date/'+this.fieldsEdit.id)
               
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
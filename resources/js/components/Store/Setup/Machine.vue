<template>
        <div class="row">
            <div class="col-sm-5">

                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Machine</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                  <div class="form-group has-required has-float-label">
                                  <input type="text" id="machine_no" placeholder="Enter Machine Number" class="form-control" v-model="fields.machine_no" autocomplete="off" required/>
                                  <label for="machine_no" > Machine Number </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="machine_name" placeholder="Enter Machine Name" class="form-control" v-model="fields.machine_name" autocomplete="off" required/>
                                  <label for="machine_name" > Machine Name </label>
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
                                                    Machine List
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

                                                <template v-slot:header.machine_no="{ header }">
                                                    {{ header.text }}
                                                    <v-menu offset-y :close-on-content-click="false">
                                                    <template v-slot:activator="{ on, attrs }">
                                                        <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterNoInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                        </v-btn>
                                                    </template>
                                                    <div style="background-color: white; width: 280px">
                                                        <v-text-field
                                                        v-model="filterNoInput"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                        ></v-text-field>
                                                        <v-btn
                                                        @click="filterNoInput = ''"
                                                        small
                                                        text
                                                        color="primary"
                                                        class="ml-2 mb-2"
                                                        >Clean</v-btn>
                                                    </div>
                                                    </v-menu>
                                                </template>
                                                <template v-slot:header.machine_name="{ header }">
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
                                                        label="Enter the search term"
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
                                                <template #item.index="{ item }">
                                                    {{ tableData.indexOf(item) +1 }}
                                                </template>
                                                <template v-slot:item.actions="{ item }">
                                                        <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editMachine(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                        <a  class='btn btn-xs btn-danger text-white' @click="deleteMachine(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                                </template>
                                                </v-data-table>
                                            </div>

                                        <!-- </v-card> -->
                                    </v-col>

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


            </div>
            <!-- edit-modal -->
            <v-row justify="center">
                <v-dialog
                v-model="dialog"
                persistent
                max-width="500px"
                >

                <v-card>

                    <v-card-title class="modal-card-title">
                    <h6 class="font-weight-bold modal-h4 text-center">Edit Machine Information</h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                    <v-container>
                        <div class="col">
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="machine_no" placeholder="Enter Machine No" class="form-control" v-model="fieldsEdit.machine_no" autocomplete="off" required/>
                                <label for="machine_no" > Machine No </label>
                            </div>
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="machine_name" placeholder="Enter Machine Name" class="form-control" v-model="fieldsEdit.machine_name" autocomplete="off" required/>
                                <label for="machine_name" > Machine Name </label>
                            </div>
                        </div>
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
            <!-- delete modal -->
                <v-dialog v-model="dialogDelete" max-width="500px">
                    <v-card>
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.machine_no}}-{{fieldsEdit.machine_name}}?</v-card-title>
                        <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                        <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                        <v-spacer></v-spacer>
                        </v-card-actions>
                    </v-card>
                </v-dialog>
                <!-- delete modal -->
        </div><!-- /.page-content -->
</template>
<script>
export default {
    name: "Rack",
    data() {
        return {
            filterNoInput: '',
            filterNameInput: '',
            dialogDelete: false,
            dialog: false,
            fields:{
                machine_no:"",
                machine_name:""
            },
            fieldsEdit:{
                id: "",
                machine_no:"",
                machine_name:""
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
                { text: 'Machine No', value: 'machine_no', align: 'center', width: '23%',filterable: true ,divider: true},
                { text: 'Machine Name', value: 'machine_name', align: 'center', width: '23%',filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',width: '25%',align: 'center', sortable: false ,divider: true},



            ],
            tableData:[]
        };
    },
    props: ['machine'],
    mounted() {
        // console.log(this.location);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
            this.tableData = this.machine;

    },
    computed: {
        filteredData() {

            let conditions = [];


            if (this.filterNoInput) {
                conditions.push(this.filterNo);
            }
            if (this.filterNameInput) {
                conditions.push(this.filterName);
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
            return item.filterNo?.toLowerCase().includes(this.filterNoInput.toLowerCase());
        },
        filterLocation(item) {
            return item.filterNameInput?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        save(){

            try{
                axios.post('/store/setup/machine', this.fields)

                .then(response => {
                       console.log(response.data);
                        if(response.data.type === 'success'){
                            this.filteredData.unshift(response.data.value)
                            this.fields={
                                machine_no:"",
                                machine_name:""
                            };

                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        editMachine(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.machine_name = data.machine_name;
            this.fieldsEdit.machine_no = data.machine_no;
            this.fieldsEdit.index = k;
            this.dialog = true;
        },
        update(){
            try{
                axios.patch('/store/setup/machine/'+this.fieldsEdit.id, this.fieldsEdit)

                .then(response => {
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            this.filteredData[k].machine_no = response.data.value.machine_no;
                            this.filteredData[k].machine_name = response.data.value.machine_name;
                            this.fieldsEdit={
                                id: "",
                                machine_no:"",
                                machine_name:""
                            };
                            this.dialog = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        deleteMachine(data, k){
            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.machine_no = data.machine_no;
            this.fieldsEdit.machine_name = data.machine_name;
            this.fieldsEdit.index = k;
        },


        deleteConfirm(){
            try{
                axios.delete('/store/setup/machine/'+this.fieldsEdit.id)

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


<style>


</style>

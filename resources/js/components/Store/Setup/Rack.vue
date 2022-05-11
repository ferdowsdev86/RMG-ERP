<template>
        <div class="row">
            <div class="col-sm-5">

                <div class="panel panel-info">
                    <div class="panel-heading">
                        <h6>Rack</h6>
                    </div>
                    <div class="panel-body">
                            <div class="row">
                              <div class="col">
                                <div class="form-group has-required has-float-label">
                                  <input type="text" id="rack_name" placeholder="Enter Rack Name" class="form-control" v-model="fields.rack_name" autocomplete="off" required/>
                                  <label for="rack_name" > Rack Name </label>
                                </div>
                                <div class="form-group has-required has-float-label">
                                  <v-select v-model="fields.rack_location" :options="location" label="hr_location_short_name" :reduce="location=>location.hr_location_short_name"  placeholder="Select Location">
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.hr_location_short_name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="category" > Location </label>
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
                                                    Rack List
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

                                                <template v-slot:header.rack_name="{ header }">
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
                                                <template v-slot:header.rack_location="{ header }">
                                                    {{ header.text }}
                                                    <v-menu offset-y :close-on-content-click="false">
                                                    <template v-slot:activator="{ on, attrs }">
                                                        <v-btn icon v-bind="attrs" v-on="on">
                                                        <v-icon small :color="filterLocationInput ? '#089bab' : ''">
                                                            mdi-filter
                                                        </v-icon>
                                                        </v-btn>
                                                    </template>
                                                    <div style="background-color: white; width: 280px">
                                                        <v-text-field
                                                        v-model="filterLocationInput"
                                                        autofocus
                                                        class="pa-4"
                                                        type="text"
                                                        label="Enter the search term"
                                                        ></v-text-field>
                                                        <v-btn
                                                        @click="filterLocationInput = ''"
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
                                                        <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editRack(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                        <a  class='btn btn-xs btn-danger text-white' @click="deleteRack(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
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
                    <h6 class="font-weight-bold modal-h4 text-center">Edit Rack Information</h6>
                    </v-card-title>

                    <v-card-text class="card-padding">
                    <v-container>
                        <div class="col">
                            <div class="form-group has-required has-float-label">
                                <input type="text" id="rack_name" placeholder="Enter Rack Name" class="form-control" v-model="fieldsEdit.rack_name" autocomplete="off" required/>
                                <label for="rack_name" > Rack Name </label>
                            </div>
                            <div class="form-group has-required has-float-label">
                                  <v-select v-model="fieldsEdit.rack_location" :options="location" label="hr_location_short_name" :reduce="location=>location.hr_location_short_name"  placeholder="Select Location">
                                        <template slot="option.id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.hr_location_short_name }}</p>
                                          </div>
                                        </template>
                                      </v-select>
                                  <label for="category" > Location </label>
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
                        <v-card-title class="font-weight-bold text-center">Are you sure you want to delete {{fieldsEdit.rack_name}}?</v-card-title>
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
            filterNameInput: '',
            filterLocationInput: '',
            dialogDelete: false,
            dialog: false,
            fields:{
                rack_name:"",
                rack_location:""
            },
            fieldsEdit:{
                id: "",
                rack_name:"",
                rack_location:""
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
                { text: 'Rack Name', value: 'rack_name', align: 'center', width: '23%',filterable: true ,divider: true},
                { text: 'Rack Location', value: 'rack_location', align: 'center', width: '23%',filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',width: '25%',align: 'center', sortable: false ,divider: true},



            ],
            tableData:[]
        };
    },
    props: ['rack','location'],
    mounted() {
        // console.log(this.location);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
            this.tableData = this.rack;
            // console.log(this.bank_account);

    },
    computed: {
        filteredData() {

            let conditions = [];


            if (this.filterNameInput) {
                conditions.push(this.filterName);
            }
            if (this.filterLocationInput) {
                conditions.push(this.filterLocation);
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
            return item.rack_name?.toLowerCase().includes(this.filterNameInput.toLowerCase());
        },
        filterLocation(item) {
            return item.rack_location?.toLowerCase().includes(this.filterLocationInput.toLowerCase());
        },
        save(){

            try{
                axios.post('/store/setup/rack', this.fields)

                .then(response => {
                       console.log(response.data);
                        if(response.data.type === 'success'){
                            this.filteredData.unshift(response.data.value)
                            this.fields={
                                rack_name:"",
                                rack_location:""
                            };

                        }
                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        editRack(data, k){
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.rack_name = data.rack_name;
            this.fieldsEdit.rack_location = data.rack_location;
            this.fieldsEdit.index = k;
            this.dialog = true;
        },
        update(){
            try{
                axios.patch('/store/setup/rack/'+this.fieldsEdit.id, this.fieldsEdit)

                .then(response => {
                        console.log(response);
                        if(response.data.type === 'success'){
                            var k = this.fieldsEdit.index;
                            // console.log(this.filteredData[k]);
                            this.filteredData[k].rack_name = response.data.value.rack_name;
                            this.filteredData[k].rack_location = response.data.value.rack_location;
                            this.fieldsEdit={
                                id: "",
                                rack_name:"",
                                rack_location:""
                            };
                            this.dialog = false;
                        }

                        $.notify(response.data.message, response.data.type);
                    })
            } catch (e){
                console.log(e)
            }
        },
        deleteRack(data, k){
            this.dialogDelete = true
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.rack_name = data.rack_name;
            this.fieldsEdit.index = k;
        },


        deleteConfirm(){
            try{
                axios.delete('/store/setup/rack/'+this.fieldsEdit.id)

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

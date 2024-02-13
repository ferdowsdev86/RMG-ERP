<template>
    <div class="row">
        
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addCapacity"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <v-app>
                    <v-main>
                        <!-- <v-container> -->
                        <v-row>
                            <v-col>
                                <!-- <v-card> -->
                                    <div class="panel-heading">
                                        <v-card-title class="custom-header">
                                            Factory Capacity List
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

                                            <template v-slot:header.unit.hr_unit_short_name="{ header }">
                                                {{ header.text }}
                                                <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color="filterUnitNameInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px">
                                                    <v-text-field
                                                    v-model="filterUnitNameInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                    @click="filterUnitNameInput = ''"
                                                    small
                                                    text
                                                    color="primary"
                                                    class="ml-2 mb-2"
                                                    >Clean</v-btn>
                                                </div>
                                                </v-menu>
                                            </template>

                                            <template v-slot:header.month_name="{ header }">
                                                {{ header.text }}
                                                <v-menu offset-y :close-on-content-click="false">
                                                <template v-slot:activator="{ on, attrs }">
                                                    <v-btn icon v-bind="attrs" v-on="on">
                                                    <v-icon small :color="filterMonthNameInput ? '#089bab' : ''">
                                                        mdi-filter
                                                    </v-icon>
                                                    </v-btn>
                                                </template>
                                                <div style="background-color: white; width: 280px">
                                                    <v-text-field
                                                    v-model="filterMonthNameInput"
                                                    autofocus
                                                    class="pa-4"
                                                    type="text"
                                                    label="Enter the search term"
                                                    ></v-text-field>
                                                    <v-btn
                                                    @click="filterMonthNameInput = ''"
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
                                                    <a type="button" class='btn btn-xs btn-primary text-white article-update' @click="editCapacity(item, tableData.indexOf(item))" ><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                    <a  class='btn btn-xs btn-danger text-white' @click="deleteItem(item, tableData.indexOf(item))" ><i class="fa fa-trash"></i></a>
                                            </template>
                                        </v-data-table>
                                    </div>
                                <!-- </v-card> -->
                            </v-col>
                        </v-row>
                        <!-- </v-container> -->
                    </v-main>
                </v-app>
            </div>
        </div>
        <!-- modal -->

        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h4 class="modal-title text-white">{{ modalTitle }}</h4>
                        <a
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        data-placement="top"
                        title=""
                        data-original-title="Back"
                        class="btn btn-danger btn-sm"
                        @click="dialog = false"
                        ><i class="fa fa-window-close"></i
                      ></a>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row pt-3">
                                   
                                    <div class="form-group col-md-6 has-required has-float-label">
                                        <v-select v-model="fields.hr_unit_id" :options="units" id="unit" label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id" placeholder="Select Unit"></v-select>
                                        <label for="unit" >Unit</label>
                                        <small v-if="errors.hr_unit_id" class="text-danger">{{ errors.hr_unit_id[0] }}</small>
                                    </div>
                                    <div class="form-group col-md-6 has-required has-float-label">
                                        <v-select v-model="fields.month" :options="months" id="month" label="value" :reduce="month=>month.key" placeholder="Select Month"></v-select>
                                        <label for="month" >Month</label>
                                        <small v-if="errors.month" class="text-danger">{{ errors.month[0] }}</small>
                                    </div>
                                    <div class="form-group col-md-6 has-required has-float-label">
                                        <input type="text" id="year" class="form-control" v-model="fields.year" autocomplete="off" required />
                                        <label for="year" >Year </label>
                                        <small v-if="errors.year" class="text-danger">{{ errors.year[0] }}</small>
                                    </div>
                                    <div class="form-group col-md-6 has-required has-float-label">
                                        <input type="text" id="cpm" class="form-control" v-model="fields.cpm" autocomplete="off" required />
                                        <label for="cpm">CPM </label>
                                        <small v-if="errors.cpm" class="text-danger">{{ errors.cpm[0] }}</small>
                                    </div>
                                    <!-- <div class="form-group col-md-6 has-required has-float-label">
                                        <input type="text" id="working_hour" class="form-control" v-model="fields.working_hour" autocomplete="off" required />
                                        <label for="working_hour" >Working Hour </label>
                                        <small v-if="errors.working_hour" class="text-danger">{{ errors.working_hour[0] }}</small>
                                    </div>
                                    <div class="form-group col-md-6 has-required has-float-label">
                                        <input type="text" id="working_day" class="form-control" v-model="fields.working_day" autocomplete="off" required />
                                        <label for="working_day" >Working Day</label>
                                        <small v-if="errors.working_day" class="text-danger">{{ errors.working_day[0] }}</small>
                                    </div>
                                    <div class="form-group col-md-6 has-required has-float-label">
                                        <input type="text" id="manpower" class="form-control" v-model="fields.manpower" autocomplete="off" required />
                                        <label for="manpower" >Manpower</label>
                                        <small v-if="errors.manpower" class="text-danger">{{ errors.manpower[0] }}</small>
                                    </div>
                                    <div class="form-group col-md-6 has-required has-float-label">
                                        <input type="text" id="effecienty" class="form-control" v-model="fields.effecienty" autocomplete="off" required />
                                        <label for="effecienty" >Efficiency</label>
                                        <small v-if="errors.effecienty" class="text-danger">{{ errors.effecienty[0] }}</small>
                                    </div>
                                    <div class="form-group col-md-6 has-required has-float-label">
                                        <input type="text" id="avg_smv" class="form-control" v-model="fields.avg_smv" autocomplete="off" required />
                                        <label for="avg_smv" >Avg. SMV</label>
                                        <small v-if="errors.avg_smv" class="text-danger">{{ errors.avg_smv[0] }}</small>
                                    </div> -->
                                   <!-- <div class="form-group col-md-6 has-required has-float-label">
                                        <input type="text" id="avg_smv" class="form-control" v-model="fields.avg_smv" autocomplete="off" required />
                                        <label for="avg_smv" >Capacity SAH</label>
                                        <small v-if="errors.avg_smv" class="text-danger">{{ errors.avg_smv[0] }}</small>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false">Close</button> 
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()"> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- edit-modal -->
        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"><h6 class="delete_title">Are you sure you want to delete?</h6></v-card-title>
                <v-card-actions>
                <v-spacer></v-spacer>
                <button text @click="dialogDelete = false" class="btn btn-danger btn-sm text-white mr-5"><i class="fa fa-times-circle"></i> Cancel</button>
                <button text @click="deleteConfirm" class="btn btn-primary btn-sm text-white"><i class="fa fa-check-circle"></i>Yes</button>
                <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->
    </div><!-- /.page-content -->
</template>

<script>
export default {
    name: "FactoryCapacity",
    data() {
        return {
            filterUnitNameInput: '',
            filterMonthNameInput: '',
            dialogDelete: false,
            dialog: false,
            modalType:'Add',
            modalTitle:'',
            fields:{
                id:"",
                hr_unit_id:"",
                month:"",
                year:"",
                working_hour:"",
                working_day:"",
                manpower:"",
                effecienty:"",
                avg_smv:""
            },
            search:"",
            headers: [
                { text: 'SL', align: 'center',sortable: false,value: 'index',width: '10%',divider: true,class: 'custom-header'},
                { text: 'Unit', value: 'unit.hr_unit_short_name', align: 'center', width: '25%',filterable: true ,divider: true},
                { text: 'Month', value: 'month_name', align: 'center', width: '15%',filterable: true ,divider: true},
                { text: 'Year', value: 'year', align: 'center', width: '15%',filterable: true ,divider: true},
                { text: 'CPM', value: 'cpm', align: 'center', width: '15%',filterable: true ,divider: true},
                // { text: 'Working Hours', value: 'working_hour', align: 'center', width: '15%',filterable: true ,divider: true},
                // { text: 'Working Days', value: 'working_day', align: 'center', width: '15%',filterable: true ,divider: true},
                // { text: 'Manpower', value: 'manpower', align: 'center', width: '15%',filterable: true ,divider: true},
                // { text: 'Effeciency', value: 'effecienty', align: 'center', width: '15%',filterable: true ,divider: true},
                // { text: 'Avg. SMV', value: 'avg_smv', align: 'center', width: '15%',filterable: true ,divider: true},
                { text: 'Actions', value: 'actions',width: '25%',align: 'center', sortable: false ,divider: true},
            ],
            tableData:[],
            units:[],
            months:[],
            errors:{}
        };
    },
    props: ['capacity'],
    mounted() {
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();

    },
    created() {
        this.tableData = this.capacity.capacities;
        this.units = this.capacity.units;
        this.months = this.capacity.months;
        this.fields.year = this.capacity.year;
    },
    computed: {
        filteredData() {
            let conditions = [];
            if (this.filterUnitNameInput) {
                conditions.push(this.filterUnitName);
            }
            if (this.filterMonthNameInput) {
                conditions.push(this.filterMonthName);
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
        filterUnitName(item) {
            return item.unit.hr_unit_short_name?.toLowerCase().includes(this.filterUnitNameInput.toLowerCase());
        },
        filterMonthName(item) {
            return item.month_name?.toLowerCase().includes(this.filterMonthNameInput.toLowerCase());
        },
        save(){
                // this.fields.alternative_name = this.tags
            try{
                axios.post('/merch/setup/factory-capacity', this.fields)
                .then(response => {
                        if(response.data.status === true){
                            this.dialog = false;
                            this.filteredData.unshift(response.data.value);
                        }else{
                            console.log(response.data.errors);
                            this.errors = response.data.errors;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                    })
            } catch (e){
                // console.log('ERROR');
                console.log(e);
            }
        },
        addCapacity(){
            this.fields = {
                id:"",
                hr_unit_id:"",
                month:"",
                year:"",
                cpm: "",
                // working_hour:"",
                // working_day:"",
                // manpower:"",
                // effecienty:"",
                // avg_smv:""
            };
            this.errors = {};
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Add New Team`;
        },
        editCapacity(data, k){
            this.errors = {};
            this.fields.id = data.id;
            this.fields.hr_unit_id = data.hr_unit_id;
            this.fields.month = data.month;
            this.fields.year = data.year;
            this.fields.cpm = data.cpm;
            // this.fields.working_hour= data.working_hour;
            // this.fields.working_day= data.working_day;
            // this.fields.manpower= data.manpower;
            // this.fields.effecienty= data.effecienty;
            // this.fields.avg_smv= data.avg_smv;
            this.fields.index = k;
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Edit Data`;
        },
        update(){

            try{
                axios.patch('/merch/setup/factory-capacity/'+this.fields.id, this.fields)
                .then(response => {
                        if(response.data.status === true){
                            var k = this.fields.index;
                            this.filteredData[k].unit.hr_unit_short_name = response.data.value.unit.hr_unit_short_name;
                            this.filteredData[k].month_name = response.data.value.month_name;
                            this.filteredData[k].year = response.data.value.year;
                            this.filteredData[k].cpm = response.data.value.cpm;
                            // this.filteredData[k].working_hour = response.data.value.working_hour;
                            // this.filteredData[k].working_day = response.data.value.working_day;
                            // this.filteredData[k].manpower = response.data.value.manpower;
                            // this.filteredData[k].effecienty = response.data.value.effecienty;
                            // this.filteredData[k].avg_smv = response.data.value.avg_smv;
                            this.dialog = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                        
                    })
            } catch (e){
                console.log(e)
            }
        },
        deleteItem(data, k){
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('/merch/setup/factory-capacity/'+this.fields.id)
                .then(response => {
                        if(response.data.status === true){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                    })
            } catch (e){
                console.log(e)
            }
        },

    }
};
</script>

<style scoped>
.form-control{
    height: 40px !important;
}
.delete_title{
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
</style>
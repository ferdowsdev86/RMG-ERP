<template>
    <div class="row">

        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button type="button" @click="addItem" class="btn btn-primary btn-sm text-white"><i class="las la-plus-circle"></i> Apply New</button>
                </div>
                <v-app>
                        <v-main>
                            <!-- <v-container> -->
                                    <v-row>
                                        <v-col>
                                            <!-- <v-card> -->

                                                <div class="panel-heading">
                                                    <v-card-title class="custom-header">

                                                            Skill Matrix List
                                                        <v-spacer></v-spacer>
                                                        <v-text-field class="search-modify"
                                                            v-model="search" append-icon="mdi-magnify" label="Search" single-line hide-details
                                                        ></v-text-field>
                                                    </v-card-title>
                                                </div>
                                                

                                                <div class="panel-body approval-panel-body web-view">

                                                    <v-data-table
                                                    :headers="headers"
                                                    :options.sync="options"
                                                    :items="filteredData"
                                                    :items-per-page="10"
                                                    :search="search"
                                                    :server-items-length="totalDesserts"
                                                    :loading="loading"
                                                    class="elevation-2"
                                                    >

                                                    <template v-slot:header.file_no="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterFileInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterFileInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterFileInput = ''"
                                                            small
                                                            text
                                                            color="primary"
                                                            class="ml-2 mb-2"
                                                            >Clean</v-btn>
                                                        </div>
                                                        </v-menu>
                                                    </template>
                                                    <template v-slot:header.unit_name="{ header }">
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

                                                    <template v-slot:header.bank_name="{ header }">
                                                        {{ header.text }}
                                                        <v-menu offset-y :close-on-content-click="false">
                                                        <template v-slot:activator="{ on, attrs }">
                                                            <v-btn icon v-bind="attrs" v-on="on">
                                                            <v-icon small :color="filterBankInput ? '#089bab' : ''">
                                                                mdi-filter
                                                            </v-icon>
                                                            </v-btn>
                                                        </template>
                                                        <div style="background-color: white; width: 280px">
                                                            <v-text-field
                                                            v-model="filterBankInput"
                                                            autofocus
                                                            class="pa-4"
                                                            type="text"
                                                            label="Enter the search term"
                                                            ></v-text-field>
                                                            <v-btn
                                                            @click="filterBankInput = ''"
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
                                                        <div class="btn-group">
                                                            <a type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action">
                                                                <i class="las la-cog action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu">
   
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="edit(item)"><i class="text-info fa fa-edit bigger-120"></i> <span class="text-black">Edit</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="view(item)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                                </a>

                                                                

                                                            </div>
                                                        </div>
                                                           
                                                    </template>
                                                    </v-data-table>
                                                </div>

                                            <!-- </v-card> -->
                                        </v-col>

                                    </v-row>
                                    <!-- edit-modal -->

                            <!-- </v-container> -->
                        </v-main>
                        <!-- export button -->
                            <div class="table-footer-prepend d-flex pl-2 align-center">

                            </div>
                            <!-- export button -->
                    </v-app>


            </div>
        </div>

        <div id="right_modal_item" v-if="entryModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="entryModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalType }} Skill Matrix</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-4 p-1" v-if="modalType == 'Add'">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.employee_id" :filterable="false" @input="setEmployeeData" :options="employees" label="employee_name"
                                                    :reduce="employee=>employee.associate_id" @search="onSearch" id="employee_id" placeholder="Type to search employee ...">
                                                <template slot="no-options">
                                                Type to search employee ...
                                                </template>
                                                </v-select>
                                                <label for="employee_id" >Employee</label>
                                                <small v-if="errors.employee_id" class="text-danger">{{ errors.employee_id[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1" v-else>
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" v-model="fields.employee_id" class="form-control" id="employee_id" readonly>
                                                <label for="employee_id" >Employee</label>
                                                <small v-if="errors.employee_id" class="text-danger">{{ errors.employee_id[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control" id="designation" v-model="fields.designation" readonly>
                                                <label for="designation">Designation</label>
                                                <small v-if="errors.designation" class="text-danger">{{ errors.designation[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control" id="line_no" v-model="fields.line_no">
                                                <label for="line_no">Line No.</label>
                                                <small v-if="errors.line_no" class="text-danger">{{ errors.line_no[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="doj" v-model="fields.doj" readonly>
                                                <label for="doj">Date Of Joining</label>
                                                <small v-if="errors.doj" class="text-danger">{{ errors.doj[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="total_experience" v-model="fields.total_experience" readonly>
                                                <label for="total_experience">Total Year Of Experience</label>
                                                <small v-if="errors.total_experience" class="text-danger">{{ errors.total_experience[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-required has-float-label">
                                                <input type="date" class="form-control" id="last_update_date" v-model="fields.last_update_date" >
                                                <label for="last_update_date">Last Update</label>
                                                <small v-if="errors.last_update_date" class="text-danger">{{ errors.last_update_date[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control" id="noom" v-model="fields.noom" >
                                                <label for="noom">No Of Operating M/C</label>
                                                <small v-if="errors.noom" class="text-danger">{{ errors.noom[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" class="form-control" id="noop" v-model="fields.noop" >
                                                <label for="noop">No Of Operation</label>
                                                <small v-if="errors.noop" class="text-danger">{{ errors.noop[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="present_salary" v-model="fields.present_salary" readonly>
                                                <label for="present_salary">Present Salary</label>
                                                <small v-if="errors.present_salary" class="text-danger">{{ errors.present_salary[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="proposed_increment" v-model="fields.proposed_increment" @keyup="calculateGrossSalary">
                                                <label for="proposed_increment">Proposed Increment</label>
                                                <small v-if="errors.proposed_increment" class="text-danger">{{ errors.proposed_increment[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                             <div class="form-group has-float-label">
                                                <v-select v-model="fields.proposed_grade_id" :options="designations" label="hr_designation_name"
                                                    :reduce="designation=>designation.hr_designation_id" id="hr_designation_id" placeholder="Type to search grade ...">
                                                <template slot="no-options">
                                                Type to search grade ...
                                                </template>
                                                </v-select>
                                                <label for="hr_designation_id" >Proposed Grade</label>
                                                <small v-if="errors.hr_designation_id" class="text-danger">{{ errors.hr_designation_id[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 p-1">
                                            <div class="form-group has-float-label">
                                                <input type="text" class="form-control" id="proposed_gross_salary" v-model="fields.proposed_gross_salary" readonly>
                                                <label for="proposed_gross_salary">Proposed Gross Salary</label>
                                                <small v-if="errors.proposed_gross_salary" class="text-danger">{{ errors.proposed_gross_salary[0] }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr class="bg-primary">
                                                    <td class="text-center bg-primary font-weight-bold" rowspan="2" style="widtd:150px;">M/C</td>
                                                    <td class="text-center bg-primary font-weight-bold" rowspan="2" style="widtd:150px;">Operation</td>
                                                    <td class="text-center bg-primary font-weight-bold" rowspan="2">SMV</td>
                                                    <td class="text-center font-weight-bold" colspan="5">Avg. Cycle Time</td>
                                                    
                                                    <td class="text-center bg-primary font-weight-bold" rowspan="2">Avg. Cycle Time</td>
                                                    <td class="text-center bg-primary font-weight-bold" rowspan="2">Effeciency Level (%)</td>
                                                    <td class="text-center bg-primary font-weight-bold" rowspan="2">Earned Point</td>
                                                    <td class="text-center bg-primary font-weight-bold" rowspan="2">Remarks</td>
                                                    <td class="text-center bg-primary font-weight-bold" rowspan="2">Action</td>
                                                </tr>
                                                <tr class="bg-primary">
                                                    <td class="text-center font-weight-bold">1</td>
                                                    <td class="text-center font-weight-bold">2</td>
                                                    <td class="text-center font-weight-bold">3</td>
                                                    <td class="text-center font-weight-bold">4</td>
                                                    <td class="text-center font-weight-bold">5</td>
                                                </tr>
                                                <tr v-show="fields.skills.length" v-for="(skill,i) in fields.skills" :key="i">
                                                    <td class="text-center">
                                                         <v-select id="machine_id" style="width:150px;" @input="total_machine()" class="select-data" v-model="skill.machine_id"
                                                            :options="machines"
                                                            label="machine_short_name" :reduce="(machine) => machine.id"
                                                            placeholder="Choose machine ..."
                                                        ></v-select>
                                                    </td>
                                                    <td class="text-center">
                                                         <v-select id="operation_id"  style="width:150px;" @input="total_operation()" class="select-data" v-model="skill.operation_id"
                                                            :options="operations"
                                                            label="operation_name" :reduce="(operation) => operation.id"
                                                            placeholder="Choose operation ..."
                                                        ></v-select>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" :id="`smv_${i}`" class="form-control" v-model="skill.assemble" @keyup="calculateEfficiencyLevel(skill)" />
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" :id="`cycle1_${i}`" class="form-control" v-model="skill.cycle1" @keyup="calculateAvgCycleTime(skill)" />
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" :id="`cycle2_${i}`" class="form-control" v-model="skill.cycle2" @keyup="calculateAvgCycleTime(skill)" />
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" :id="`cycle3_${i}`" class="form-control" v-model="skill.cycle3" @keyup="calculateAvgCycleTime(skill)" />
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" :id="`cycle4_${i}`" class="form-control" v-model="skill.cycle4" @keyup="calculateAvgCycleTime(skill)" />
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" :id="`cycle5_${i}`" class="form-control" v-model="skill.cycle5" @keyup="calculateAvgCycleTime(skill)" />
                                                    </td>
                                                    <td class="text-center">{{ skill.average_cycle }}</td>
                                                    <td class="text-center">{{ skill.efficiency_level }}%</td>
                                                    <td class="text-center">
                                                        <input type="text" :id="`earn_point_${i}`" class="form-control" v-model="skill.earn_point">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="text" :id="`remarks_${i}`" class="form-control" v-model="skill.remarks">
                                                    </td>
                                                    <td class="text-center">
                                                        <button v-if="parseInt(i) !== 0" type="button" data-toggle="tooltip"
                                                            data-placement="top" title="Remove"
                                                            data-original-title="Remove"
                                                            class="btn btn-xs btn-danger text-white" @click="
                                                                removeRow(
                                                                    i
                                                                )
                                                            ">
                                                            <i class="ace-icon fa fa-trash">
                                                            </i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr v-show="fields.skills.length">
                                                    <td colspan="2">
                                                        <button type="button" data-toggle="tooltip"
                                                            data-placement="top" title="Add More"
                                                            data-original-title="Add More"
                                                            class="btn btn-xs btn-success text-white" @click="
                                                                addRow()
                                                            ">
                                                            <i class="ace-icon fa fa-plus-circle">
                                                            </i>
                                                        </button>
                                                    </td>
                                                    <td colspan="7" class="text-right">Average</td>
                                                    <td class="text-center">{{ fields.average_efficiency }}%</td>
                                                    <td colspan="3"></td>
                                                </tr>
                                                <tr v-show="!fields.skills.length">
                                                    <td
                                                        colspan="13"
                                                        class="text-center"
                                                    >
                                                        No Records
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="entryModal = false"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                <i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                            </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />
    </div><!-- /.page-content -->
</template>

<script>
import ViewModal from './ViewModal.vue';
export default {
name: "SkillMatrix",
props: ['attributes'],
components: { ViewModal },
data() {
    return {
        url: window.location.origin,
        loading: true,
        viewModal: false,
        entryModal: false,
        modalType:'Add',
        modalTitle:'',
        totalDesserts: 0,
        options: {},
        filterFileInput: '',
        filterUnitInput: '',
        filterBankInput: '',
        search:"",
        headers: [
            { text: 'SL',align: 'center',sortable: false,value: 'index',divider: true,class: 'custom-header' },
            { text: 'ID', value: 'associate_id', align: 'center', filterable: false ,divider: true},
            { text: 'Employee', value: 'as_name', align: 'center', filterable: true ,divider: true},
            { text: 'Designation',  value: 'hr_designation_name', align: 'center',filterable: true ,divider: true, },
            { text: 'Joining Date', value: 'doj', align: 'center', filterable: true ,divider: true, },
            { text: 'Avg Effeciency', value: 'average_efficiency', align: 'center', filterable: true ,divider: true, },
            { text: 'No Of Operation M/C', value: 'noom', align: 'center', filterable: true ,divider: true, },
            { text: 'No. Of Operation', value: 'noop', align: 'center', filterable: true ,divider: true, },
            { text: 'Line No.', value: 'line_no', align: 'center', filterable: true ,divider: true, },
            { text: 'Last Update', value: 'last_update_date', align: 'right', divider: true, sortable: false},
            { text: 'Actions', value: 'actions',align: 'center', sortable: false ,divider: true},
        ],
        tableData:[],
        machines:[],
        operations:[],
        designations:[],
        employees:[],
        viewData:{},
        loader:false,
        fields:{},
        errors:{}
    };
},

mounted() {
    // console.log('hi');
        // console.log(this.approvedlist);

},
created() {
    this.machines = this.attributes.machines;
    this.operations = this.attributes.operations;
    this.designations = this.attributes.hr_designation;
},
watch: {
    options: {
        handler () {
          this.getDataLoad()
        },
        deep: true,
    },
},
computed: {
    filteredData() {
        let conditions = [];

        if (this.filterUnitInput) {
            conditions.push(this.filterUnit);
        }
        if (this.filterBankInput) {
            conditions.push(this.filterBank);
        }
        if (this.filterFileInput) {
            conditions.push(this.filterFile);
        }

        if (conditions.length > 0) {
            return this.tableData.filter((data) => {
                return conditions.every((condition) => {
                    return condition(data);
                })
            })
        }

        return this.tableData;
    },

},
methods: {
    getDataLoad(){
        this.loading = true;
        let self = this;
        const { sortBy, sortDesc, page, itemsPerPage } = this.options;
        axios.get(this.url+'/skill-matrix-list-data',{
            params: {
                sortBy: sortBy[0],
                sortDesc: sortDesc[0],
                page: page,
                itemsPerPage: itemsPerPage,
            }
        })
        .then(response => {
            // console.log(response.data);
            self.tableData = response.data.data;
            self.totalDesserts = response.data.total;
            self.loading = false
        })
        .catch(error => {
            $('.app-loader').hide();
            $.notify("Something wrong, please try again!", 'error');
            console.log(error)
        })
    },


    filterUnit(item) {
        return item.unit_name.toLowerCase().includes(this.filterUnitInput.toLowerCase());
    },
    filterBank(item) {
        return item.bank_name.toLowerCase().includes(this.filterBankInput.toLowerCase());
    },
    filterFile(item) {
        return item.file_no.toLowerCase().includes(this.filterFileInput.toLowerCase());
    },

    onSearch(search, loading){
        if(search.length >= 3) {
            loading(true);
            axios.get(`/skill-matrix-employee-list/${search}`)
            .then(response => {
                this.employees = response.data;
            })
            .catch(error => {
                console.log(error)
                this.errors = true
            })
            .finally(() => {
                loading(false);
            })
        }
    },
    setEmployeeData()
    {
        let employee_data = this.employees.filter((employee) => {
                        return parseInt(employee.associate_id) == parseInt(this.fields.employee_id);
                    })[0];
        this.fields.designation = employee_data.hr_designation_name;
        this.fields.doj = employee_data.as_doj;
        this.fields.total_experience = employee_data.emp_adv_info_work_exp;
        this.fields.present_salary = employee_data.ben_current_salary;
    },
    addItem()
    {
        this.employees = [];
        this.loader = false;
        this.errors={};
        this.editIndex= '';
        this.fields = {
            employee_id:'',
            designation:'',
            doj:'',
            total_experience:'',
            last_update_date:this.attributes.current_date,
            noom:'',
            noop:'',
            line_no:'',
            present_salary:'',
            proposed_increment:'',
            proposed_grade_id:'',
            proposed_gross_salary:'',
            average_efficiency:'',
            skills:[{
                machine_id:'',
                operation_id:'',
                assemble:'',
                cycle1:'',
                cycle2:'',
                cycle3:'',
                cycle4:'',
                cycle5:'',
                average_cycle:'',
                efficiency_level:'',
                earn_point:'',
                remarks:'',
            }]
        };
        this.modalType = 'Add';
        this.entryModal = true;
        this.modalTitle = '';
        this.errors={};
        this.editIndex = '';
    },
    addRow()
    {
        this.fields.skills.push({
                machine_id:'',
                operation_id:'',
                assemble:'',
                cycle1:'',
                cycle2:'',
                cycle3:'',
                cycle4:'',
                cycle5:'',
                average_cycle:'',
                efficiency_level:'',
                earn_point:'',
                remarks:'',
            });
    },
    removeRow(index) {
        if (this.fields.skills.length > 1) {
            this.fields.skills.splice(index, 1);
        }
    },
    calculateAvgCycleTime(skill)
    {
        let cycle1 = skill.cycle1 ? parseInt(skill.cycle1) : 0;
        let cycle2 = skill.cycle2 ? parseInt(skill.cycle2) : 0;
        let cycle3 = skill.cycle3 ? parseInt(skill.cycle3) : 0;
        let cycle4 = skill.cycle4 ? parseInt(skill.cycle4) : 0;
        let cycle5 = skill.cycle5 ? parseInt(skill.cycle5) : 0;
        skill.average_cycle = parseInt((cycle1+cycle2+cycle3+cycle4+cycle5)/5);
        this.calculateEfficiencyLevel(skill);
        this.calculateTotalAvgCycle();
    },
    calculateEfficiencyLevel(skill)
    {
        let smv = skill.assemble ? parseFloat(skill.assemble) : 0;
        let average_cycle = skill.average_cycle ? parseInt(skill.average_cycle) : 0;
        skill.efficiency_level = average_cycle > 0 ? parseInt(((smv*60)/average_cycle)*100) : 0;
        this.calculateTotalAvgCycle();
    },
    calculateTotalAvgCycle()
    {
        let average_efficiency = 0;
        Object.values(this.fields.skills).forEach((skill) => {
            average_efficiency += skill.efficiency_level ? parseInt(skill.efficiency_level) : 0;
        });
        this.fields.average_efficiency = parseInt(average_efficiency/parseInt(this.fields.skills.length));
    },
    total_machine()
    {
        let machine_id = [];
        let skills = this.fields.skills;
        Object.values(this.fields.skills).forEach((skill) => {
            if(skill.machine_id)
            {
                machine_id.push(skill.machine_id);
            }
        });
        let noom = [...new Set(machine_id)];
        this.fields.noom = noom.length;
    },
    total_operation()
    {
        let operation_id = [];
        let skills = this.fields.skills;
        Object.values(this.fields.skills).forEach((skill) => {
            if(skill.operation_id)
            {
                operation_id.push(skill.operation_id);
            }
        });
        let noop = [...new Set(operation_id)];
        this.fields.noop = noop.length;
    },
    calculateGrossSalary()
    {
        let gross_salary = (this.fields.present_salary ? parseFloat(this.fields.present_salary) : 0) + (this.fields.proposed_increment ? parseFloat(this.fields.proposed_increment) : 0);
        this.fields.proposed_gross_salary = parseFloat(gross_salary);
    },
    save() {
        if (this.fields.skills.length > 0) 
        {
            if(!this.fields.employee_id)
            {
                $.notify('The employee field is required!','error');
            }else if(!this.fields.designation)
            {
                $.notify('The designation is required!','error');
            }else if(!this.fields.last_update_date)
            {
                $.notify('The last update date is required!','error');
            }else if(!this.fields.noom)
            {
                $.notify('The number of operating machine is required!','error');
            }else if(!this.fields.noop)
            {
                $.notify('The number of operation is required!','error');
            }else if(!this.fields.line_no)
            {
                $.notify('The line no is required!','error');
            }else{
                axios
                .post("/skill-matrix", this.fields)
                .then((res) => {
                    if (res.data.type === 'success') {
                        this.getDataLoad();
                        $.notify(res.data.message,res.data.type);
                        this.entryModal = false;
                    } else {
                        this.errors = res.data.errors;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }
            
            
        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },
    edit(item,index)
    {
        this.loader = true;
        this.errors={};
        this.editIndex= index;
        this.fields = {
            id:'',
            employee_id:'',
            designation:'',
            doj:'',
            total_experience:'',
            last_update_date:'',
            noom:'',
            noop:'',
            line_no:'',
            present_salary:'',
            proposed_increment:'',
            proposed_grade_id:'',
            proposed_gross_salary:'',
            average_efficiency:'',
            skills:[]
        };
        try {
            axios
                .get("/skill-matrix/" + item.id+"/edit")
                .then((response) => {
                    if(response.data.type == 'success')
                    {
                        let master = response.data.master;
                        let details = response.data.details;
                        this.fields.id=master.id;
                        this.fields.employee_id=master.employee_id;
                        this.fields.designation=master.hr_designation_name;
                        this.fields.doj=master.as_doj;
                        this.fields.total_experience=master.emp_adv_info_work_exp;
                        this.fields.last_update_date=master.last_update_date;
                        this.fields.noom=master.noom;
                        this.fields.noop=master.noop;
                        this.fields.line_no=master.line_no;
                        this.fields.present_salary=master.ben_current_salary;
                        this.fields.proposed_increment=master.proposed_increment;
                        this.fields.proposed_grade_id=master.proposed_grade_id;
                        this.fields.proposed_gross_salary=master.proposed_gross_salary;
                        this.fields.average_efficiency=master.average_efficiency;
                        this.fields.skills=details;
                        this.modalType = 'Edit';
                        this.entryModal = true;
                        this.modalTitle = `Edit ${this.fields.employee_id} Skill Matrix`;
                        setTimeout(() => {
                            this.loader = false;
                        }, 500);
                    }else{
                        $.notify(response.data.message,response.data.type);
                    }
                    
                });
        } catch (e) {
            console.log(e);
        }
        
        
    },
    update() {
        if (this.fields.skills.length > 0) 
        {
            if(!this.fields.employee_id)
            {
                $.notify('The employee field is required!','error');
            }else if(!this.fields.designation)
            {
                $.notify('The designation is required!','error');
            }else if(!this.fields.last_update_date)
            {
                $.notify('The last update date is required!','error');
            }else if(!this.fields.noom)
            {
                $.notify('The number of operating machine is required!','error');
            }else if(!this.fields.noop)
            {
                $.notify('The number of operation is required!','error');
            }else if(!this.fields.line_no)
            {
                $.notify('The line no is required!','error');
            }else{
                axios
                    .put(
                        "/skill-matrix/"+this.fields.id,
                        this.fields
                    )
                    .then((res) => {
                        if (res.data.type == 'success') {
                            this.getDataLoad();
                            this.editIndex = "";
                            this.entryModal = false;
                        } else {
                            this.errors = res.data.errors;
                        }
                        $.notify(
                            res.data.message,
                            res.data.type
                        );
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }
        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },
    view(item)
    {
        this.loader = true;
        this.viewData = {};
        try {
            axios
                .get(`/skill-matrix/${item.id}`)
                .then((response) => {
                    this.viewData = response.data;
                    this.viewModal = true;
                    setTimeout(() => {
                        this.loader = false;
                    }, 500);
                });
        } catch (e) {
            console.log(e);
        }
    },
    

}
};
</script>

<style scoped>
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
.modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}
.modal-footer {
  position: fixed;
  bottom: 0;
  right: 0;
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
}
.modal-footer {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-end;
  padding: 0.75rem;
  border-top: 1px solid #dee2e6;
  border-bottom-right-radius: calc(0.3rem - 1px);
  border-bottom-left-radius: calc(0.3rem - 1px);
  z-index: 99999;
}
</style>
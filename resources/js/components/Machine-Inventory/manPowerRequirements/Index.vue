<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body pb-0">
                    <div class="row">
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="query.unit_id" :options="hr_units" label="hr_unit_short_name"
                                    :reduce="unit => unit.hr_unit_id" id="unit_id" placeholder="Type to search unit ...">
                                    <template slot="no-options">
                                        Type to search unit ...
                                    </template>
                                </v-select>
                                <label for="unit_id">Unit</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="query.line_id"
                                    :options="query.unit_id ? attributes.lines[hr_units.find(u => parseInt(u.hr_unit_id) === parseInt(query.unit_id)).hr_unit_short_name] : []"
                                    label="line_name" :reduce="line => line.line_id" id="attributes."
                                    placeholder="Type to line ...">
                                    <template slot="no-options">
                                        Type to line ...
                                    </template>
                                </v-select>
                                <label for="attributes.">Line No</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="query.pg_id" :options="attributes.process_grade" label="name"
                                    :reduce="pg => pg.id" id="process_grade" placeholder="Type to search grade ...">
                                    <template slot="no-options">
                                        Type to search Grade ...
                                    </template>
                                </v-select>
                                <label for="process_grade">Process Grade</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label">
                                <input type="date" v-model="query.from_date" @change="setFromDate"
                                    class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d"
                                    autocomplete="off" />
                                <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label">
                                <input type="date" v-model="query.to_date" @change="setToDate"
                                    class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d"
                                    autocomplete="off" />
                                <label for="to_date">To Date</label>
                            </div>
                        </div>



                        <div class="col-sm-5 col-md-2">
                            <div class="form-group m-0 text-center" style="width: 50%;float: left;">
                                <button type="button" class="btn btn-success btn-sm mr-3 text-white" title="Search"
                                    @click="getData()">
                                    <i class="fa fa-search"></i>
                                </button>
                                <button type="button" class="btn btn-danger btn-sm  text-white" title="Reset"
                                    @click="reload()">
                                    <i class="fa fa-refresh"></i>
                                </button>
                            </div>
                            <div class="form-group m-0 text-right" v-if="!loader" style="width: 50%;float: left;">
                                <button type="button" @click="addItem" class="btn btn-primary btn-sm text-white"><i
                                        class="las la-plus-circle"></i> Add New</button>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body color-list">
                    <!-- <div class="panel panel-info"> -->
                    <!-- <div class="panel-body color-list" style="zoom: 95%;"> -->
                    <DataTable :dataUrl="dataUrl" :columns="columns" ref="inside" :exports="exports"
                        @clicked="operationModal" />
                    <!-- </div> -->
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="entryModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:30% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="closeModal" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{
                            modalType }}
                            Man Power Requirements</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3 pl-10 pr-10">
                                    <div class="row mt-4">
                                        <div class="col-md-6 p-1">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.unit_id" :options="hr_units"
                                                    label="hr_unit_short_name" :reduce="unit => unit.hr_unit_id"
                                                    id="unit_id" placeholder="Type to search unit ...">
                                                    <template slot="no-options">
                                                        Type to search unit ...
                                                    </template>
                                                </v-select>
                                                <label for="hr_unit_short_name">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 p-1">
                                            <div class="form-group has-float-label">
                                                <input type="date" v-model="fields.date" @change="setFromDate"
                                                    class="report_date datepicker form-control" id="from_date"
                                                    placeholder="Y-m-d" autocomplete="off" />
                                                <label for="doj">Date</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row" v-if="loader2">
                                        <div class="col">
                                            <div class="panel">
                                                <div class="panel-body pt-5">
                                                    <div class="pageload report-section-fixed">
                                                        <div class="animationLoading">
                                                            <div id="container-loader">
                                                                <div id="one"></div>
                                                                <div id="two"></div>
                                                                <div id="three"></div>
                                                            </div>
                                                            <div id="four"></div>
                                                            <div id="five"></div>
                                                            <div id="six"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else class="row">

                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr class="bg-primary">
                                                    <td class="text-center bg-primary font-weight-bold">Process Grade
                                                    </td>
                                                    <td class="text-center bg-primary font-weight-bold">Req</td>
                                                </tr>
                                                <tr v-show="fields.processGradeLists.length"
                                                    v-for="(skill, i) in fields.processGradeLists" :key="i">
                                                    <td style="width: 20%" class="text-center">
                                                        {{ skill.name }}
                                                        <input type="hidden" :id="`id_${i}`" class="form-control"
                                                            v-model="skill.id" />
                                                    </td>
                                                    <td style="width: 20%" class="text-center">
                                                        <input type="text" :id="`req_qty_${i}`" class="form-control"
                                                            v-model="skill.req_qty"
                                                            @input="calculateAvgCycleTime(skill)" />
                                                    </td>
                                                </tr>
                                                <tr v-show="!fields.processGradeLists.length">
                                                    <td colspan="14" class="text-center">
                                                        No Records
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="closeModal"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                    @click="modalType === 'Add' ? save() : update()">
                                    <i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- show po modal -->
        <div class="modal fade apps-modal" id="poModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 75%; left: 8%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 400px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                            class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center">New Employees List</h4>
                        <hr>
                        <div class="item_section quick-bom-table">
                            <div v-if="po_loading" class="animationLoading">
                                <div id="container-loader">
                                    <div id="one"></div>
                                    <div id="two"></div>
                                    <div id="three"></div>
                                </div>
                                <div id="four"></div>
                                <div id="five"></div>
                                <div id="six"></div>
                                <div id="seven"></div>
                            </div>
                            <div v-else>
                                <table class="table table-bordered table-hover table-fixed table-head table-quick"
                                    id="itemList" style="width:100%;">
                                    <thead>
                                        <tr class="text-center active">
                                            <th width="100" class="vertical-align bg-primary text-white">Name</th>
                                            <th width="100" class="vertical-align bg-primary text-white">Unit</th>
                                            <th width="100" class="vertical-align bg-primary text-white">Designation
                                            </th>
                                            <th width="100" class="vertical-align bg-primary text-white">Section</th>
                                            <th width="100" class="vertical-align bg-primary text-white">Sub Section
                                            </th>
                                            <th width="100" class="vertical-align bg-primary text-white">DOJ</th>
                                            <th width="100" class="vertical-align bg-primary text-white">Contract No
                                            </th>
                                            <th style="width:2% !important; z-index: 2;"
                                                class="vertical-align bg-primary">
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="xyz-body">
                                        <tr class="text-center" v-for="employee in employees"
                                            :class="employee.revision_status == '1' ? 'table-success' : ''">
                                            <td>{{ employee.as_name }}</td>
                                            <td>{{ employee.hr_unit_short_name }}</td>
                                            <td>{{ employee.hr_designation_name }}</td>
                                            <td>{{ employee.hr_section_name }}</td>
                                            <td>{{ employee.hr_subsec_name }}</td>
                                            <td>{{ employee.as_doj }}</td>
                                            <td>{{ employee.as_contact }}</td>
                                            <td>
                                                <div class="custom-control custom-radio custom-control-inline move-radio"
                                                    v-if="employee.revision_status != '1'">
                                                    <input type="radio" class="custom-control-input"
                                                        :id="'item-' + employee.associate_id" :value="employee"
                                                        v-model="select_employee"
                                                        @change="itemOnChange(employee, $event)">
                                                    <label class="custom-control-label control-labelbox"
                                                        :for="'item-' + employee.associate_id"></label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>

                        <div class="row" style="margin-top: 20px !important;">
                            <div class="col-sm-8"></div>
                            <div class="col-sm-2">

                            </div>
                            <div class="col-sm-2">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="setEmployeeData()"> <i
                                            class="fa fa-check"></i> OK &nbsp; </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- start :: modal -->
        <div id="splTrack-modal" v-if="operation" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show"
            style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white"
                            id="modal-title-right">
                            <i></i> Operation Name List
                        </h5>
                        <button type="button" class="close  text-white" @click="operation = false" data-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 10px 0 0 0;">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th class="text-center" scope="col text-center">Sl.No</th>
                                        <th class="text-center" scope="col text-center">Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(data, i) in operationData" :key="i">
                                        <td class="text-center">{{ i + 1 }}</td>
                                        <td class="text-left">{{ data.operation_name }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right pt-3">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="operation = false"><i class="las la-times"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end :: modal -->


        <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />
    </div><!-- /.page-content -->
</template>

<script>
import Pagination from '../../Pagination.vue';
import DataTable from '@/components/DataTable.vue';
import ViewModal from './ViewModal.vue';
export default {
    name: "OperationsConfiguration",
    props: ['attributes'],
    components: { ViewModal, Pagination, DataTable },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            viewModal: false,
            entryModal: false,
            operation: false,
            po_loading: false,
            isModalVisible: false,
            modalType: 'Add',
            modalTitle: '',
            tableData: [],
            operationData: [],
            select_employee: [],
            urldata: "",
            query: {
                employee_id: "",
                name: "",
                contact_no: "",
                designation_id: "",
                unit_id: "",
                from_date: "",
                to_date: "",
                line_no: "",
                grade_id: "",
                pg_id: '',
                line_id: ''
            },
            pagination: {
                current_page: 1
            },
            limit: 25,
            per_page_data: [5, 10, 15, 25, 50, 100, 1000, 10000, "All"],
            machines: [],
            pgrades: [],
            associates: [],
            operations: [],
            designations: [],
            proposedDesignations: [],
            employees: [],
            new_employees: [],
            views: true,
            edits: true,
            hr_units: [],
            viewData: {},
            loader: false,
            loader2: false,
            fields: {
                employee_id: '',
                hr_unit_short_name: '',
                designation: '',
                new_emp_designation_id: '',
                hr_section_name: '',
                hr_subsec_name: '',
                employee_type: false,
                date: '',
                total_experience: '',
                last_update_date: this.attributes.current_date,
                noom: '',
                noop: '',
                line_no: '',
                line_id: "",
                associate_id: '',
                present_salary: '',
                new_employee_salary: '',
                proposed_increment: 0,
                proposed_grade_id: '',
                proposed_gross_salary: '',
                average_efficiency: '',
                total_earn_point: '',
                grade: '',
                old_grade: '',

                processGradeLists: [{
                    process_grade: '',
                    req_qty: '',
                    unit_id: '',
                    pg_id: '',
                    date: '',
                }]
            },
            dataUrl: "/ind_eng/man-power-requirements-list",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '100px',

                },
                {
                    title: "Unit",
                    type: "text",
                    key: "unit_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'left',
                    width: '200px',
                },
                {
                    title: "Process Grade",
                    type: "text",
                    key: "grade_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '200px',
                },

                {
                    title: "Date",
                    type: "text",
                    key: "date",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'left',
                    width: '200px',
                },
                {
                    title: "Req",
                    type: "text",
                    key: "req_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '200px',
                },

                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    width: '200px',
                    render: row => '<button type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action"><i class="las la-cog action-icon-group"></i></button>',
                    icon: row => 'ace-icon fa fa-pencil bigger-120',
                    actions: [

                        {
                            label: "Edit",
                            icon: "fa-edit",
                            action: this.edit,
                            disabled: row => !this.edits
                        },
                    ],
                },
            ],


            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },
            getPointData: {
                skills: '',
                employee_type: '',
            },

            gradeWiseDesgination: {
                "3": "374",
                "4": "298",
                "5": "398",
                "6": "414"
            },

            errors: {}
        };
    },

    mounted() {
        // console.log('hi');
        // console.log(this.approvedlist);

    },

    created() {
        this.hr_units = this.attributes.hr_units;
        this.pgrades = this.attributes.process_grade;
        this.query.from_date = this.fields.date = this.attributes.from_date;
        this.query.to_date = this.attributes.to_date;
        this.fields.processGradeLists = this.attributes.pgData;

        // this.getData();
    },

    computed: {

    },
    methods: {
        async exportData() {
            $(".app-loader").show();
            const query = $.param(this.query);
            const limit = this.limit ? this.limit : "All"
            const dataUrl = "/skill-matrix-list-data?limit=" + limit + "&" + query + '&excel=download';
            await axios
                .get(dataUrl)
                .then((res) => {
                    // console.log("res.data.download", res.data.download);
                    window.open(res.data.download, '_blank');
                    $(".app-loader").hide();
                })
                .catch((err) => {
                    console.log(err);
                    $(".app-loader").hide();
                });
        },

        getData() {
            this.$refs.inside.filter('', this.query);
        },
        renderSentCommercial(row) {
            return `<a class="text-success" data-type="Order View"
                     data-toggle="tooltip" data-placement="top" title="Operation Details">
                         ${row.noop}
                    </a>`;
        },
        operationModal(row) {
            // console.log(row);
            axios
                .get("/operation-list-get/" + row.master_id)
                .then((res) => {
                    // axios.get('operation-list-get',row)
                    // .then(res => {
                    this.operationData = res.data.operationList;
                    this.operation = true;
                })
                .catch(err => {
                    console.log(err);
                    this.operation = true;
                });

            console.log(row.operation_name)
            // this.buttonType = 'Edit';
        },


        reload() {
            this.query = {
                unit_id: "",
                from_date: "",
                to_date: "",
                line_no: "",
                grade_id: ""

            };
            this.pagination = {
                current_page: 1
            },
                this.limit = 25;
            this.getData();
        },
        setFromDate() {
            if (this.query.from_date) {
                this.query.to_date = this.query.from_date;
            }
        },
        setToDate() {
            if (this.query.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.query.from_date && this.query.to_date) {
                if (
                    Date.parse(this.query.to_date) <
                    Date.parse(this.query.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },





        addItem() {
            this.employees = [];
            this.errors = {};
            this.editIndex = '';
            this.fields = {
                hr_unit_short_name: '',
                date: '',
                line_no: '',
                line_id: '',
                unit_id: '',
                process_grade: '',
                processGradeLists: this.attributes.pgData,
                skills: [{
                    process_grade: '',
                    req_qty: '',
                    unit_id: '',
                    pg_id: '',
                    date: '',
                }],

            };

            this.getPointData = {
                skills: '',
                employee_type: '',
            },
                this.modalType = 'Add';
            this.entryModal = true;
            this.modalTitle = '';
            this.errors = {};
            this.editIndex = '';
        },





        save() {
            if (this.fields.skills.length > 0) {
                if (!this.fields.unit_id) {
                    $.notify('The Unit field is required!', 'error');
                }
                else if (!this.fields.date) {
                    $.notify('The date is required!', 'error');

                } else {
                    axios
                        .post("man_power_requirements", this.fields)
                        .then(res => {
                            $.notify(res.data.message, res.data.status);
                            this.entryModal = false;
                            this.getData();
                        })
                        .catch(err => {
                            console.log(err);
                        });

                }


            } else {
                $.notify('Please add at least one row into table!', 'error');
            }
        },
        edit(item, index) {
            this.errors = {};
            this.editIndex = index;
            this.fields = {
                id: '',
                as_name: '',
                contact: '',
                employee_id: '',
                hr_unit_short_name: '',
                designation: '',
                new_emp_designation_id: '',
                hr_section_name: '',
                hr_subsec_name: '',
                doj: '',
                total_experience: '',
                last_update_date: '',
                noom: '',
                noop: '',
                line_no: '',
                line_id: '',
                present_salary: '',
                new_employee_salary: '',
                proposed_increment: 0,
                proposed_grade_id: '',
                proposed_gross_salary: '',
                average_efficiency: '',
                total_earn_point: '',
                employee_type: false,
                skills: []
            };
            try {
                axios
                    .get("/skill-matrix/" + item.id + "/edit")
                    .then((response) => {
                        if (response.data.type == 'success') {
                            let master = response.data.master;
                            let details = response.data.details;
                            this.fields.id = master.id;
                            this.fields.hr_unit_short_name = master.hr_unit_short_name;
                            this.fields.as_name = master.as_name;
                            this.fields.contact = master.contact;
                            this.fields.employee_id = master.employee_id;
                            this.fields.designation = master.hr_designation_name;
                            this.fields.new_emp_designation_id = master.new_emp_designation_id;
                            this.fields.new_employee_salary = master.new_employee_salary;
                            this.fields.doj = master.as_doj;
                            this.fields.last_update_date = master.last_update_date;
                            this.fields.noom = master.noom;
                            this.fields.noop = master.noop;
                            this.fields.line_no = master.line_no;
                            this.fields.line_id = master.line_id;
                            this.fields.associate_id = master.associate_id;
                            this.fields.process_grade = master.process_grade;


                            this.fields.average_efficiency = master.average_efficiency;
                            this.fields.total_earn_point = master.total_earn_point;
                            if (this.fields.employee_id) {
                                this.fields.total_experience = master.emp_adv_info_work_exp;
                                this.fields.present_salary = master.ben_current_salary;
                                this.fields.proposed_increment = master.proposed_increment;
                                this.fields.proposed_grade_id = master.proposed_grade_id;
                                this.fields.proposed_gross_salary = master.proposed_gross_salary;
                                this.fields.old_grade = master.hr_designation_grade;
                                this.designationWiseGradeOld();
                            } else {
                                this.fields.employee_type = true;
                                this.fields.hr_section_name = master.hr_section_name;
                                this.fields.hr_subsec_name = master.hr_subsec_name;
                                this.designationWiseGradeNew();
                            }

                            this.fields.skills = details;
                            //this.calculateTotalAvgCycle();
                            this.modalType = 'Edit';
                            this.entryModal = true;
                            this.modalTitle = `Edit ${this.fields.as_name} Skill Matrix`;
                        } else {
                            $.notify(response.data.message, response.data.type);
                        }

                    });
            } catch (e) {
                console.log(e);
            }


        },
        update() {
            if (this.fields.skills.length > 0) {
                if (!this.fields.last_update_date) {
                    $.notify('The last update date is required!', 'error');
                } else if (!this.fields.noom) {
                    $.notify('The number of operating machine is required!', 'error');
                } else if (!this.fields.noop) {
                    $.notify('The number of operation is required!', 'error');
                } else if (!this.fields.line_id) {
                    $.notify('The line no is required!', 'error');
                } else {
                    axios
                        .put(
                            "/skill-matrix/" + this.fields.id,
                            this.fields
                        )
                        .then((res) => {
                            if (res.data.type == 'success') {
                                this.getData();
                                this.entryModal = false;
                                this.fields.employee_type = false;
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
            } else {
                $.notify('Please add at least one row into table!', 'error');
            }
        },
        view(item) {
            this.viewData = {};
            try {
                axios
                    .get(`/skill-matrix/${item.id}`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        },
        toggleCheckbox() {
            this.fields.employee_type = !this.fields.employee_type;
            this.proposedDesignations = this.attributes.hr_designation;

            if (this.fields.employee_type === true) {
                this.employees = this.attributes.employees;
            }
            if (this.fields.employee_type === false) {
                this.employees = [];
            }

            this.fields.employee_id = '';
            this.fields.hr_unit_short_name = '';
            this.fields.designation = '';
            this.fields.new_emp_designation_id = '';
            this.fields.hr_section_name = '';
            this.fields.hr_subsec_name = '';
            this.fields.doj = '';
            this.fields.noom = '';
            this.fields.noop = '';
            this.fields.line_no = '';
            this.fields.line_id = '';
            this.fields.associate_id = '';
            this.fields.present_salary = '';
            this.fields.new_employee_salary = '';
            this.fields.proposed_increment = 0;
            this.fields.proposed_grade_id = '';
            this.fields.proposed_gross_salary = '';
            this.fields.average_efficiency = '';
            this.fields.total_earn_point = '';
            this.total_experience = '';
            this.fields.grade = '';
            this.fields.old_grade = '';
            this.fields.skills = [{
                machine_id: '',
                operation_id: '',
                assemble: '',
                cycle1: '',
                cycle2: '',
                cycle3: '',
                cycle4: '',
                cycle5: '',
                average_cycle: '',
                efficiency_level: '',
                earn_point: '',
                pg_id: '',
                remarks: '',
            }];

            this.calculateTotalAvgCycle();

        },

        closeModal() {
            this.entryModal = false;
            this.employees = [];
        },
        designationWiseGradeNew() {
            if (this.fields.new_emp_designation_id == '374') {
                this.fields.grade = 3;
            }
            else if (this.fields.new_emp_designation_id == '298') {
                this.fields.grade = 4;
            }
            else if (this.fields.new_emp_designation_id == '398') {
                this.fields.grade = 5;
            }
            else if (this.fields.new_emp_designation_id == '414') {
                this.fields.grade = 6;
            }
            else { }

        },
        designationWiseGradeOld() {

            if (this.fields.proposed_grade_id == '374') {
                this.fields.grade = 3;
            }
            else if (this.fields.proposed_grade_id == '298') {
                this.fields.grade = 4;
            }
            else if (this.fields.proposed_grade_id == '398') {
                this.fields.grade = 5;
            }
            else if (this.fields.proposed_grade_id == '414') {
                this.fields.grade = 6;
            }
            else { }

        },
        itemOnChange(item, event) {

            if (event.target.checked == true) {
                this.fields.employee_id = item.associate_id;
            }
            else {
                this.fields.employee_id = "";
            }

        },
        recruitmentList() {
            $("#poModal").modal('show');
        },



    }
};
</script>

<style scoped>
td.text-center {
    text-wrap: nowrap;
}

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

.sticky-head {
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
    width: 100%;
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

.switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 25px;
}

.switch input {
    display: none;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #101010;
    -webkit-transition: 0.4s;
    transition: 0.4s;
}

.slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked+.slider {
    background-color: #089bab;
}

input:focus+.slider {
    box-shadow: 0 0 1px #101010;
}

input:checked+.slider:before {
    -webkit-transform: translateX(24px);
    -ms-transform: translateX(24px);
    transform: translateX(24px);
}

.slider.round {
    border-radius: 34px;
}

.slider.round:before {
    border-radius: 50%;
}
</style>

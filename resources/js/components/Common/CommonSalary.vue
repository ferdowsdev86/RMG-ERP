<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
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
        <div v-else>
            <div class="panel">
                <div class="panel-body">

                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                        @add-new="addNew"
                    >
                    <template #header_btn="{ emitAddNew }"> <!-- Access slot prop -->
                        <button class="btn btn-primary btn-sm" @click="emitAddNew"> <!-- Use emitAddNew -->
                            <i class="las la-plus-circle"></i> Add New
                        </button>
                    </template>
                </DataTable>
                </div>
            </div>

        </div>

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="dialog=false;" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }} </h5>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="dialog=false;"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                    :disabled="btnDisable" @click="save()"><i v-if="btnLoader"
                                        class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>
                                    {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div v-if="loading" class="animationLoading row">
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
                                    <div class="row" v-else>
                                        <div class="col-md-4">
                                            <div class="form-group has-float-label has-required">
                                                <label for="month_year" class="control-label">Month Year</label>
                                                <input type="month" v-model="fields.month_year" class="form-control" id="month_year" @input="employee_list()" />
                                            </div>
                                        </div>
                                        <div class="col-md-12 pb-0">
                                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                                <li v-for="(item, k) in fields.salary_data" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                    <a @click="active_index = k" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                                        :href="`#tab_${k}`" :class="k === active_index ? 'active' : ''">
                                                        <i class="green ace-icon fa bigger-120" :class="k==='marketing_team' ? 'fa-users' : (k === 'doctors' ? 'fa-user-md' :'fa-user-secret')"></i>
                                                        <span style="font-weight: 600;">{{ stringUnderscoreReplace(k) }}</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <hr />
                                        <div class="col-md-12 pt-3">
                                            <div class="tabbable">
                                                <div class="tab-content no-border">
                                                    <div v-for="(item, k) in fields.salary_data" :key="k" :id="`#tab_${k}`" class="tab-pane" :class="k === active_index ? ' in active' : ''">
                                                        <div class="panel-body py-0">
                                                            <div class="row">
                                                                <template v-if="k==='marketing_team'">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group has-float-label">

                                                                            <v-select v-model="item.coa_id"
                                                                                :options="Object.values(ledgers)" :id="`coa_id_${k}`" label="value"
                                                                                :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                                placeholder="Select Please...">
                                                                            </v-select>
                                                                            <label :for="`coa_id_${k}`">Ledger Head</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <div class="form-group has-float-label">
                                                                            <label for="month">Currency</label>
                                                                            <div class="custom-input-div">
                                                                                <template v-for="(currency,i) in currencies">
                                                                                    <input :key="i+'_'+k" type="radio" :id="currency" v-model="item.currency" :value="currency" :style="currency === 'USD' ? 'margin-left: 3px;' : ''">
                                                                                    {{ currency }}
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 table-responsive" style="height: 400px;overflow: auto;">
                                                                        <table class="table table-sm table-bordered w-100">
                                                                            <thead>
                                                                                <tr class="text-center sticky-1">
                                                                                    <th>SL</th>
                                                                                    <th>Unit</th>
                                                                                    <th>Associate ID</th>
                                                                                    <th>Name</th>
                                                                                    <th>Designation</th>
                                                                                    <th>Department</th>
                                                                                    <th>Amount</th>
                                                                                    <th><i class="fa fa-trash"></i></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr v-for="(emp,i) in item.employees" :key="i">
                                                                                    <td class="text-center">{{ i+1 }}</td>
                                                                                    <td class="text-center">{{ emp.unit }}</td>
                                                                                    <td class="text-center">{{ emp.associate_id }}</td>
                                                                                    <td class="text-center">{{ emp.name }}</td>
                                                                                    <td class="text-center">{{ emp.designation }}</td>
                                                                                    <td class="text-center">{{ emp.department }}</td>
                                                                                    <td>
                                                                                        <input type="text" :id="`salary_${i}_${k}`" v-model="emp.salary" @input="sumSalary(k)" class="form-control text-right" />
                                                                                    </td>
                                                                                    <td class="text-center"><button @click="removeEmployee(k,i)" type="button" class="btn btn-xs btn-outline-danger"><i class="fa fa-trash"></i></button></td>
                                                                                </tr>
                                                                                <tr class="sticky-footer">
                                                                                    <td class="text-center" colspan="2"><button type="button" class="btn btn-sm btn-outline-success" @click="showEmployees('marketing')"><i class="fa fa-th-list" aria-hidden="true"></i></button></td>
                                                                                    <td class="text-right" colspan="4"><b>Total</b></td>
                                                                                    <td class="text-right"><b>{{ item.total_amount }}</b></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </template>
                                                                <template v-else-if="k==='doctors'">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group has-float-label">

                                                                            <v-select v-model="item.coa_id"
                                                                                :options="Object.values(ledgers)" :id="`coa_id_${k}`" label="value"
                                                                                :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                                placeholder="Select Please...">
                                                                            </v-select>
                                                                            <label :for="`coa_id_${k}`">Ledger Head</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <div class="form-group has-float-label">
                                                                            <label for="month">Currency</label>
                                                                            <div class="custom-input-div">
                                                                                <template v-for="(currency,i) in currencies">
                                                                                    <input :key="i+'_'+k" type="radio" :id="currency" v-model="item.currency" :value="currency" :style="currency === 'USD' ? 'margin-left: 3px;' : ''">
                                                                                    {{ currency }}
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <div class="form-group has-float-label">
                                                                            <label for="amount">Amount</label>
                                                                            <input type="text" v-model="item.total_amount" class="form-control text-right" :id="`amount_${k}`" />
                                                                        </div>
                                                                    </div>
                                                                </template>
                                                                <template v-else>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group has-float-label">
                                                                            <v-select v-model="item.coa_id"
                                                                                :options="Object.values(ledgers)" :id="`coa_id_${k}`" label="value"
                                                                                :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                                placeholder="Select Please...">
                                                                            </v-select>
                                                                            <label :for="`coa_id_${k}`">Ledger Head</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <div class="form-group has-float-label">
                                                                            <label for="month">Currency</label>
                                                                            <div class="custom-input-div">
                                                                                <template v-for="(currency,i) in currencies">
                                                                                    <input :key="i+'_'+k" type="radio" :id="currency" v-model="item.currency" :value="currency" :style="currency === 'USD' ? 'margin-left: 3px;' : ''">
                                                                                    {{ currency }}
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12 table-responsive" style="height: 400px;overflow: auto;">
                                                                        <table class="table table-sm table-bordered w-100">
                                                                            <thead>
                                                                                <tr class="text-center sticky-1">
                                                                                    <th>SL</th>
                                                                                    <th>Unit</th>
                                                                                    <th>Associate ID</th>
                                                                                    <th>Name</th>
                                                                                    <th>Designation</th>
                                                                                    <th>Department</th>
                                                                                    <th>Amount</th>
                                                                                    <th><i class="fa fa-trash"></i></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr v-for="(emp,i) in item.employees" :key="i">
                                                                                    <td class="text-center">{{ i+1 }}</td>
                                                                                    <td class="text-center">{{ emp.unit }}</td>
                                                                                    <td class="text-center">{{ emp.associate_id }}</td>
                                                                                    <td class="text-center">{{ emp.name }}</td>
                                                                                    <td class="text-center">{{ emp.designation }}</td>
                                                                                    <td class="text-center">{{ emp.department }}</td>
                                                                                    <td>
                                                                                        <input type="text" :id="`salary_${i}_${k}`" v-model="emp.salary" @input="sumSalary(k)" class="form-control text-right" />
                                                                                    </td>
                                                                                    <td class="text-center"><button @click="removeEmployee(k,i)" type="button" class="btn btn-xs btn-outline-danger"><i class="fa fa-trash"></i></button></td>
                                                                                </tr>
                                                                                <tr class="sticky-footer">
                                                                                    <td class="text-center" colspan="2"><button type="button" class="btn btn-sm btn-outline-success" @click="showEmployees('foreign')"><i class="fa fa-th-list" aria-hidden="true"></i></button></td>
                                                                                    <td class="text-right" colspan="4"><b>Total</b></td>
                                                                                    <td class="text-right"><b>{{ item.total_amount }}</b></td>
                                                                                    <td></td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--Start::Employee List modal-->
        <div id="right_modal_item" v-if="employeeModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="employeeModal=false;" data-toggle="tooltip"
                                    data-dismiss="modal" data-placement="top" title=""
                                    data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ employeeType === 'marketing' ? 'MARKETING & MERCHANDISING EMPLOYEE LIST' : 'FOREIGN EMPLOYEE LIST' }} </h5>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="employeeModal=false;"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="confirmEmployees()"><i class="las la-check"></i>
                                    Confirm
                                </button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <template v-if="employeeType === 'marketing' ? mkt_emplyoee : foreign_emplyoee">
                            <div class="container-fluid pt-3">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-sm table-bordered w-100">
                                            <thead>
                                                <tr  class="text-center sticky-1">
                                                    <th>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="select_all" v-model="checkAll" @click="select_all()">
                                                            <label class="custom-control-label" for="select_all"></label>
                                                        </div>
                                                    </th>
                                                    <th>SL</th>
                                                    <th>Unit</th>
                                                    <th>Associate ID</th>
                                                    <th>Name</th>
                                                    <th>Designation</th>
                                                    <th>Department</th>
                                                    <th>Salary</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="sticky-2">
                                                    <td></td>
                                                    <td></td>
                                                    <td><input type="text" v-model="search_params.unit" class="form-control" placeholder="Search Unit"/></td>
                                                    <td><input type="text" v-model="search_params.associate_id" class="form-control" placeholder="Search Associate ID"/></td>
                                                    <td><input type="text" v-model="search_params.name" class="form-control" placeholder="Search Name"/></td>
                                                    <td><input type="text" v-model="search_params.designation" class="form-control" placeholder="Search Designation"/></td>
                                                    <td><input type="text" v-model="search_params.department" class="form-control" placeholder="Search Department"/></td>
                                                    <td class="text-right"><button type="button" class="btn btn-sm btn-outline-danger" @click="resetSearch"><i class="fa fa-undo" aria-hidden="true"></i> Reset</button></td>
                                                </tr>
                                                <tr v-for="(emp,i) in employeeType === 'marketing' ? mkt_emplyoee : foreign_emplyoee" :key="i">
                                                    <td class="text-center">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" :id="`select_all_${emp.associate_id}`" :checked="selectedEmployees.includes(emp.associate_id) ? true : false" @change="select_single_item()" v-model="selectedEmployees" :value="emp.associate_id">
                                                            <label class="custom-control-label" :for="`select_all_${emp.associate_id}`"></label>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">{{ emp.unit }}</td>
                                                    <td class="text-center">{{ emp.associate_id }}</td>
                                                    <td class="text-center">{{ emp.name }}</td>
                                                    <td class="text-center">{{ emp.designation }}</td>
                                                    <td class="text-center">{{ emp.department }}</td>
                                                    <td class="text-right">{{ emp.salary }}</td>

                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </template>

                    </div>
                </div>
            </div>
        </div>
        <!--End::Employee List modal-->
    </div>
</template>
<script>
import { kebabCase } from 'lodash';
import DataTable from '../DataTable.vue';
import moment from 'moment-timezone';
export default {
    name: "CommonSalary",
    components: {
        DataTable
    },
    data() {
        return {
            attributes:[],
            pageLoader: false,
            dialog: false,
            btnLoader:false,
            btnDisable:false,
            loading: false,
            modalType:'Add',
            modalTitle:'',
            fields: {},
            ledgers:[],
            active_index:'marketing_team',
            dataUrl: "/accounting/monthly-common-salary-datatable",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '12px',
                },
                {
                    title: "Month",
                    type: "text",
                    key: "month",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Year",
                    type: "text",
                    key: "year",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Salary",
                    type: "text",
                    key: "salary_data",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'left',
                    render: this.salaryData
                },


                {
                    title: "Action",
                    type: "action",
                    key: "actions",
                    isVisible: true,
                    orderable: false,
                    componentName: "action-button",
                    textAlign: 'center',
                    width: '42px',
                    actions: [
                        {
                            label: "Edit",
                            icon: "fa-edit",
                            action: this.editItem,
                            disabled: row => false
                        },
                        {
                            label: "View",
                            icon: "fa-eye",
                            action: this.viewItem,
                            disabled: row => false
                        },

                    ],
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: true,
            },
            unitList: [],
            employees:{
                marketing:[],
                foreign:[]
            },
            currencies:['BDT','USD'],
            viewMenu: false,
            employeeModal:false,
            employeeType:null,
            top: '0px',
            left: '0px',
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>',
            search_params: {
                unit: null,
                associate_id: null,
                name: null,
                department:null,
                designation:null,
            },
            selectedEmployees:[],
            checkAll:false,
        };
    },
    created() {
        this.ledgerList();
    },
    computed: {
        mkt_emplyoee()
        {
            if (this.employees.marketing.length > 0) {
                const employeeData = Array.from(this.employees.marketing).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => (value || '').trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if ((conditionValue || '').trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return employeeData;
            }
            return [];
        },
        foreign_emplyoee()
        {
            if (this.employees.foreign.length > 0) {
                const employeeData = Array.from(this.employees.foreign).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.search_params).some(value => (value || '').trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if ((conditionValue || '').trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return employeeData;
            }
            return [];
        }
    },
    methods: {
        salaryData(row)
        {
            const salary_data = row.salary_data;
            return `<ul style="list-style-type: none;padding: 0;margin: 0;">
                <li><b>Marketing Team: </b>${salary_data.marketing_team.currency} ${salary_data.marketing_team.total_amount}</li>
                <li><b>Doctors: </b>${salary_data.doctors.currency} ${salary_data.doctors.total_amount}</li>
                <li><b>Foreign Employess: </b>${salary_data.foreigners.currency} ${salary_data.foreigners.total_amount}</li>
                </ul>`;
        },
        select_all()
        {
            this.checkAll = !this.checkAll;
            this.selectedEmployees = this.checkAll && (this.employeeType === 'marketing' ? this.mkt_emplyoee : this.foreign_emplyoee).length > 0 ? (this.employeeType === 'marketing' ? this.mkt_emplyoee : this.foreign_emplyoee).map(item => item.associate_id) : [];
        },
        select_single_item()
        {
            this.checkAll = this.selectedEmployees.length === (this.employeeType === 'marketing' ? this.mkt_emplyoee : this.foreign_emplyoee).length ? true : false;
        },
        confirmEmployees()
        {
            if(this.selectedEmployees.length > 0)
            {
                const employeeTypeKey = this.employeeType === 'marketing' ? 'marketing_team' : 'foreigners';
                const employeesList = this.employees?.[this.employeeType] || [];
                const selectedEmployees = this.selectedEmployees || [];
                const employee_data = employeesList.filter(item => selectedEmployees.includes(item.associate_id)).sort((a, b) => selectedEmployees.indexOf(a.associate_id) - selectedEmployees.indexOf(b.associate_id));
                if (Array.isArray(employee_data) && employee_data.length > 0) {
                    this.fields.salary_data[employeeTypeKey].employees.push(
                        ...employee_data.filter(
                            item => !this.fields.salary_data[employeeTypeKey].employees.some(emp => emp.associate_id === item.associate_id)
                        )
                    );
                }
                this.sumSalary(employeeTypeKey);
                this.employeeModal = false;
            }
        },
        removeEmployee(employeeTypeKey,index)
        {
            this.fields.salary_data[employeeTypeKey].employees.splice(index,1);
            this.sumSalary(employeeTypeKey);
        },
        sumSalary(employeeTypeKey)
        {
            this.fields.salary_data[employeeTypeKey].total_amount = this.fields.salary_data[employeeTypeKey].employees.reduce((acc, item) => parseFloat(acc) + parseFloat(item.salary), 0);
        },
        showEmployees(type)
        {
            this.checkAll = false;
            this.employeeType = type;
            const employeeTypeKey = this.employeeType === 'marketing' ? 'marketing_team' : 'foreigners';
            this.selectedEmployees = this.fields.salary_data[employeeTypeKey].employees.map(item => item.associate_id);
            this.checkAll = this.selectedEmployees.length === (this.employeeType === 'marketing' ? this.mkt_emplyoee : this.foreign_emplyoee).length ? true : false;
            this.resetSearch();
            this.employeeModal = true;
        },
        resetSearch()
        {
            this.search_params = {
                unit: null,
                associate_id: null,
                name: null,
                department:null,
                designation:null,
            };
        },
        stringUnderscoreReplace(value)
        {
            return value.replace(/_/g, ' ').replace(/\b\w/g, char => char.toUpperCase());
        },
        async ledgerList()
        {
            this.all_ledgers = [];
            this.ledgers = [];
            await axios
                    .get('/accounting/ledger-report-coa-list')
                    .then((res) => {
                        this.all_ledgers = res.data;
                        this.ledgers = this.all_ledgers;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
        },
        async employee_list()
        {
            this.employees = {
                marketing:[],
                foreign:[]
            }
            if(this.fields.month_year)
            {
                this.loading = true;
                await axios
                    .get('/accounting/employee-list/'+this.fields.month_year)
                    .then((res) => {
                        this.loading = false;
                        this.employees = res.data;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }else{
                $.notify('Please select month year first','error');
            }

        },
        resetForm()
        {
            this.fields = {
                id:"",
                month_year:null,
                salary_data:{
                    marketing_team:{
                        coa_id:452,
                        currency:'BDT',
                        employees:[],
                        total_amount:0
                    },
                    doctors:{
                        coa_id:407,
                        currency:'BDT',
                        total_amount:0
                    },
                    foreigners:{
                        coa_id:307,
                        currency:'BDT',
                        employees:[],
                        total_amount:0
                    },
                }
            }
            this.active_index = 'marketing_team';
        },
        addNew()
        {
            this.resetForm();
            this.fields.month_year = moment().format('YYYY-MM');
            this.employee_list();
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Monthly Common Salary';
        },
        async save()
        {
            if(this.btnDisable) return;
            this.btnLoader = this.btnDisable = true;
            await axios
                .post('/accounting/monthly-common-salary',this.fields)
                .then((res) => {
                    this.btnLoader = this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.dialog = false;
                        this.$refs.inside.getListData();
                    }
                })
                .catch((err) => {
                    this.btnLoader = this.btnDisable = false;
                    console.log(err);
                });
        },
        editItem(row)
        {
            this.resetForm();
            this.fields = row;
            this.employee_list();
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = 'Monthly Common Salary';
        }
    }
};
</script>
<style scoped>
    #operationModal .modal-content {
        box-shadow: none !important;
    }
    a.tooltip-container {
        position: relative;
    }
    .tooltip-text {
        display: none;
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        z-index: 99999999999999999999;
        font-family: sans-serif;
        padding: 5px 8px;
        background-color: black;
        color: #fff;
        border-radius: 6px;
        text-wrap: nowrap;
    }
    .tooltip-container:hover .tooltip-text {
        display: block;
    }
    .custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.sticky-1{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-2{
    position: sticky;
    top: 31px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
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
    z-index: 99999;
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
}
</style>

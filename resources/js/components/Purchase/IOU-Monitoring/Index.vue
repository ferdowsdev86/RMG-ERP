<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row" v-if="loader">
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
                    <div class="row" v-else>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-2 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="search.employee_ids" multiple :options="employee_data"
                                         id="employee_id" label="custom_name" :reduce="(employee) => employee.id"
                                         placeholder="Select Please">
                                        </v-select>
                                        <label for="employee_id">Employee</label>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="search.department" :options="departments"
                                         id="department"
                                         placeholder="Select Please">
                                        </v-select>
                                        <label for="department">Department</label>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="search.amount_type" :options="types"
                                         id="amount_type" label="key" :reduce="(type) => type.value"
                                         placeholder="Select Please">
                                        </v-select>
                                        <label for="amount_type">Type</label>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="search.min_amount" class="form-control text-right" />
                                        <label for="amount_type">Min Amount</label>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="search.max_amount" class="form-control text-right" />
                                        <label for="amount_type">Max Amount</label>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-12 px-1 pt-0 pb-3">
                                    <div class="form-group has-float-label mb-0 pt-1">
                                        <button type="button" class="btn btn-sm btn-outline-danger" @click="refreshTable">
                                            <i class="fa fa-refresh"></i>
                                        </button>
                                        <button @click="exportToExcel" class="btn btn-primary btn-sm mb-2 float-right">
                                            <i class="fa fa-download"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" style="height:70vh;overflow-y:scroll;">
                            <table class="table table-bordered table-sm employee-table">
                                <thead>
                                    <tr>
                                        <th class="sticky-head bg-primary" style="text-align:center;" rowspan="2">SL</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" rowspan="2">Employee</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" rowspan="2">Department</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" rowspan="2">Designation</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" rowspan="2">IOU Limit</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" rowspan="2">IOU Amount</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" rowspan="2">Waiting For <br>Gate In</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" rowspan="2">Waiting For <br>Bill Submit</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" colspan="3">Bill Submitted Stage</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" rowspan="2">Cash In Hand</th>
                                        <th class="sticky-head bg-primary" style="text-align:center;" v-if="iou_limit_edit" rowspan="2">Action</th>
                                    </tr>
                                    <tr>
                                        <th class="sticky-head2 bg-primary" style="text-align:center;">Initial</th>
                                        <th class="sticky-head2 bg-primary" style="text-align:center;">Audit</th>
                                        <th class="sticky-head2 bg-primary" style="text-align:center;">Finance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="employeeData.length > 0">
                                        <tr v-for="(employee,i) in employeeData" :key="i">
                                            <td style="text-align:center;">{{i+1}}</td>
                                            <td style="text-align:center;">{{employee.name}}<br>({{ employee.associate_id }})</td>
                                            <td style="text-align:center;">{{employee.hr_department_name}}</td>
                                            <td style="text-align:center;">{{employee.hr_designation_name}}</td>
                                            <td style="text-align:right;">
                                                <template v-if="editBtn && index === i">
                                                    <input type="text" v-model="iou_limit" class="form-control text-right" width="150px;">
                                                </template>
                                                <template v-else>
                                                    {{ numberFormat(employee.iou_limit) }}
                                                </template>

                                            </td>
                                            
                                            <td class="text-primary" style="text-align:right;cursor: pointer;" @click="parseInt(employee.iou_amount) > 0 ? showIOUList(employee.id) : null">{{ numberFormat(employee.iou_amount) }}</td>

                                            <td class="text-primary" style="text-align:right;cursor: pointer;" @click="parseInt(employee.ijo_list_sent_to_gate_in) > 0 ? showIjoList(employee.id,1) : null">{{ numberFormat(employee.ijo_list_sent_to_gate_in) }}</td>
                                            <td class="text-primary" style="text-align:right;cursor: pointer;" @click="parseInt(employee.ijo_list_has_gate_in) > 0 ? showIjoList(employee.id,2) : null">{{ numberFormat(employee.ijo_list_has_gate_in) }}</td>
                                            <td  class="text-primary" style="text-align:right;cursor: pointer;" @click="parseInt(employee.initial_stage_amount) > 0 ? showbillStageList(employee.initial_stage_records,1) : null">{{ numberFormat(employee.initial_stage_amount) }}</td>
                                            <td  class="text-primary" style="text-align:right;cursor: pointer;" @click="parseInt(employee.audit_stage_amount) > 0 ? showbillStageList(employee.audit_stage_records,2) : null">{{ numberFormat(employee.audit_stage_amount) }}</td>
                                            <td  class="text-primary" style="text-align:right;cursor: pointer;" @click="parseInt(employee.finance_stage_amount) > 0 ? showbillStageList(employee.finance_stage_records,3) : null">{{ numberFormat(employee.finance_stage_amount) }}</td>
                                            <td style="text-align:right;">{{ numberFormat(employee.cash_in_hand) }}</td>

                                            <td style="text-align:center;" v-if="iou_limit_edit">
                                                <template v-if="!editBtn && index !== i">
                                                    <button type="button" class="btn btn-sm btn-outline-primary" @click="editBtn=true;index=i;iou_limit=employee.iou_limit;"><i class="fa fa-edit"></i></button>
                                                </template>
                                                <template v-else-if="editBtn && index === i">
                                                    <button type="button" class="btn btn-sm btn-outline-success mr-2" @click="updateIOULimit(employee)">
                                                        <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                                                        <i v-else class="fa fa-check-circle"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger" @click="editBtn=!editBtn;index='';iou_limit='';"><i class="fa fa-times-circle-o"></i></button>
                                                </template>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr><td :colspan="iou_limit_edit ? 13 : 12" style="text-align:center;font-weight:bold;color:red;">No Data Available</td></tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <IJOListModal
            v-if="ijoListModal"
            :ijo_list="ijoList" :type="type"
            @hideModal="ijoListModal = false"
        />
        <BillStageModal
            v-if="billStageListModal"
            :bill_list="billList" :type="type"
            @hideModal="billStageListModal = false"
        />
        <IOUListModal
            v-if="iouListModal"
            :iou_list="iouList"
            @hideModal="iouListModal = false"
        />
    </div>
</template>

<script>
import moment from 'moment';
import IJOListModal from './IJOListModal.vue';
import BillStageModal from './BillStageModal.vue';
import IOUListModal from './IOUListModal.vue';
import * as XLSX from 'xlsx';
export default {
    name:'IOUMonitoring',
    components:{IJOListModal,BillStageModal,IOUListModal},
    data() {
        return {
            loader:false,
            btnLoader:false,
            editBtn:false,
            ijoListModal:false,
            billStageListModal:false,
            iouListModal:false,
            ijoListLoader:false,
            ijoList:[],
            billList:[],
            iouList:[],
            type:'',
            index:'',
            iou_limit:'',
            employee_data:[],
            departments:[],
            types:[
                {key:'IOU Limit',value:1},
                {key:'IOU Amount',value:2},
                {key:'Outstanding Amount',value:3},
            ],
            grns:[],
            bills:[],
            other_bills:[],
            employees:[],
            search:{
                employee_ids:[],
                department:'',
                min_amount:'',
                max_amount:'',
                amount_type:3
            }
        };
    },
    props: ['iou_limit_edit'],
    created() {
        // this.employees = this.attributes.employees;
    },
    mounted() {
        this.getListData();
    },
    computed:{
        employeeData()
        {
            let data = this.employee_data;
            if(this.search.employee_ids.length > 0)
            {
                data = data.filter(item => this.search.employee_ids.includes(item.id));
            }
            if(this.search.department)
            {
                data = data.filter(item => this.search.department == item.hr_department_name);
            }
            if(this.search.amount_type)
            {
                if(parseFloat(this.search.min_amount) > 0)
                {
                    if(this.search.amount_type == 1)
                    {
                        data = data.filter(item => parseFloat(item.iou_limit) >= parseFloat(this.search.min_amount));
                    }else if(this.search.amount_type == 2)
                    {
                        data = data.filter(item => parseFloat(item.iou_amount) >= parseFloat(this.search.min_amount));
                    }else if(this.search.amount_type == 3)
                    {
                        data = data.filter(item => parseFloat(item.due_amount) >= parseFloat(this.search.min_amount));
                    }
                }
                if(parseFloat(this.search.max_amount) > 0)
                {
                    if(this.search.amount_type == 1)
                    {
                        data = data.filter(item => parseFloat(item.iou_limit) <= parseFloat(this.search.max_amount));
                    }else if(this.search.amount_type == 2)
                    {
                        data = data.filter(item => parseFloat(item.iou_amount) <= parseFloat(this.search.max_amount));
                    }else if(this.search.amount_type == 3)
                    {
                        data = data.filter(item => parseFloat(item.due_amount) <= parseFloat(this.search.max_amount));
                    }
                }
            }
            return data;

        }
    },
    watch: {
        // "options.request.per_page": function () {
        //     this.getListData();
        // },
        // "options.request.search": function () {

        //     clearTimeout(this.delayTimeout);
        //         this.delayTimeout = setTimeout(() => {
        //             this.getListData();
        //         }, 700);
        // },

    },

    methods: {
        exportToExcel() {
            // Create a new workbook
            const wb = XLSX.utils.book_new();
            
            // Convert data to worksheet
            const ws = XLSX.utils.json_to_sheet(this.employee_data);
            
            // Append worksheet to workbook
            XLSX.utils.book_append_sheet(wb, ws, 'Sheet1');
            
            // Export the workbook to an Excel file
            XLSX.writeFile(wb, 'iou-limit-and-outstanding.xlsx');
        },
        async showIjoList(id,type) {
            this.ijoListModal = true;
            this.ijoListLoader = true;
            this.ijoList = [];
            this.type = type;
            await axios
                .post('employee-ijo-list', { id:id,type:type })
                .then((res) => {
                    this.ijoList = res.data;
                    this.ijoListLoader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        async showIOUList(id) {
            this.iouListModal = true;
            this.ijoListLoader = true;
            this.iouList = [];
            await axios
                .get(`employee-iou-list/${id}`)
                .then((res) => {
                    this.iouList = res.data;
                    this.ijoListLoader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        showbillStageList(records,type) {
            this.billStageListModal = true;
            this.billList = [...records];
            this.type = type;
        },
        async getListData() {
            this.loader = true;
            this.employee_data = [],this.departments = [];
            await axios
                .get('iou-monitoring-data', { params: Object.assign(this.search) })
                .then((res) => {
                    this.employee_data = res.data;
                    if(this.employee_data.length > 0)
                    {
                        const uniqueDepartments = new Set();
                        // Iterate through the array and add department names to the Set
                        this.employee_data.forEach(employee => {
                            uniqueDepartments.add(employee.hr_department_name);
                        });
                        // Convert Set back to an array if needed
                        this.departments = [...uniqueDepartments];
                    }
                    this.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },

        refreshTable() {
            for (let keyIndex in this.search) {
                if (this.search.hasOwnProperty(keyIndex)) {
                    if(keyIndex == 'employee_ids')
                    {
                        this.search[keyIndex] = [];
                    }else if(keyIndex == 'amount_type'){
                        this.search[keyIndex] = 3;
                    }else{
                        this.search[keyIndex] = "";
                    }
                }
            }
            this.getListData();
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN',{
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(parseFloat(value));
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        async updateIOULimit(employee)
        {
            if(parseFloat(this.iou_limit) > 0 && this.index !== '')
            {
                this.btnLoader = true;
                await axios
                .post('iou-limit-update', { id:employee.id,iou_limit:this.iou_limit})
                .then((res) => {
                    this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.employeeData[this.index].iou_limit = this.iou_limit;
                        this.iou_limit = '';
                        this.editBtn = false;
                        this.index = '';
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }
        }
    }
}
</script>

<style scoped>
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #089bab;
}
.sticky-head2{
    position: sticky;
    top: 30px;
    z-index: 999;
    background: #089bab;
}
.employee-table td:last-child{white-space: nowrap !important;}
</style>

<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <button type="button" @click="addItem" class="btn btn-primary btn-sm text-white"><i class="las la-plus-circle"></i> Add New</button>
        </div>
        <div class="row">

            <div class="col-sm-12">
                <div class="panel panel-info">
                    <div class="panel-body color-list">
                <!-- <div class="panel panel-info"> -->
                    <!-- <div class="panel-body color-list" style="zoom: 95%;"> -->
                        <DataTable
                            :dataUrl="dataUrl"
                            :columns="columns"
                            ref="inside"
                            :exports="exports"
                            @clicked="operationModal"
                        />
                    <!-- </div> -->
                </div>
                </div>
            </div>

            <div id="right_modal_item" v-if="entryModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:98% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="closeModal" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalType }} Operations Configuration</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0; padding: 5px 5px 5px;">
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 10px 0 0 0;">
                                    <div class="container-fluid pt-3 pl-10 pr-10">

                                        <!-- <div class="row mt-4"> -->
                                            <!-- <div class="col-md-6 p-1">
                                                <div class="form-group has-required has-float-label">
                                                    <v-select v-model="fields.unit_id" :options="hr_units" label="hr_unit_short_name"
                                                        :reduce="unit=>unit.hr_unit_id" id="unit_id" placeholder="Type to search unit ...">
                                                    <template slot="no-options">
                                                    Type to search unit ...
                                                    </template>
                                                    </v-select>
                                                    <label for="hr_unit_short_name">Unit</label>
                                                </div>
                                            </div> -->
                                            <!-- <div class="col-md-6 p-1">
                                                <div class="form-group has-float-label">
                                                    <input
                                                        type="date"
                                                        v-model="fields.date"
                                                        @change="setFromDate"
                                                        class="report_date datepicker form-control"
                                                        id="from_date"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <label for="doj">Date</label>
                                                </div>
                                            </div> -->
                                        <!-- </div> -->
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
                                        <div v-else class="row" >
                                            <!-- <div class="row"> -->
                                                <div class="col-2">
                                                    <div class="form-group has-required has-float-label mb-4">
                                                        <v-select class="select-data" id="unit" v-model="fields.hr_unit_id"
                                                            :options="hr_units" label="hr_unit_short_name"
                                                            :reduce="(unit) => unit.hr_unit_id" placeholder="Select Unit Name">
                                                        </v-select>
                                                        <label for="unit">Unit Name</label>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-6">
                                                    <div class="form-group has-required has-float-label ">
                                                        <input type="number" v-model="fields.main_operation_name" class="form-control"
                                                            id="main_operation_name" placeholder="Main Operation Name" />
                                                        <label for="main_operation_name">Main Operation Name</label>
                                                    </div>
                                                </div> -->
                                                <div class="col-4">
                                                    <div class="form-group has-required has-float-label d-flex align-items-center">
                                                        <v-select
                                                            class="select-data flex-grow-1"
                                                            id="part"
                                                            v-model="fields.part"
                                                            :options="operationPartList"
                                                            label="name"
                                                            :reduce="(operationPart) => operationPart.id"
                                                            placeholder="Select Part Name"
                                                        ></v-select>
                                                        <!-- Add Button -->
                                                        <button type="button" class="btn btn-primary btn-sm text-white"   @click="openModal">
                                                            <i data-v-918f0c9c="" class="las la-plus-circle"></i> New Part
                                                        </button>
                                                        <label for="part" class="ml-2">Part Name</label>
                                                    </div>
                                                </div>
                                                <div class="col-12 p-0 " style="margin-top: -6px;border-top: 1px solid #eee;">
                                                    <!-- <hr> -->
                                                </div>
                                                <div class="col-12">
                                                    <button type="button" class="btn btn-primary btn-sm text-white"   @click="addOperationLists">
                                                            <i data-v-918f0c9c="" class="las la-plus-circle"></i> Add
                                                    </button>
                                                    <table data-v-1ac5d90f="" class="table table-bordered">
                                                            <tbody data-v-1ac5d90f="">
                                                                <tr data-v-1ac5d90f="" class="bg-primary">
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Operation</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">M/C</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">SMV</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">P/RATE</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Capacity</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">SMV WS Time</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Avg. Cycle Time</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">NIT SMV</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Reference Style Name</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Process Video</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 5%;">Reason for Updating</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 5%;">Remarks</td>
                                                                    <td data-v-1ac5d90f="" class="text-center bg-primary font-weight-bold" style="width: 1%;">Action</td>
                                                                </tr>
                                                                <!-- v-show="fields.operationLists.length" -->
                                                                <tr v-show="fields.operationLists.length" v-for="(opList,i) in fields.operationLists" :key="i">

                                                                    <td class="text-center">
                                                                        <v-select id="operation_id"  style="width:150px;"  class="select-data" v-model="opList.operation_id"
                                                                            :options="operationList"
                                                                            label="operation_name" :reduce="(operation) => operation.id"
                                                                            placeholder="Choose operation ..."
                                                                        ></v-select>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <v-select id="machine_id" style="width:150px;"  class="select-data" v-model="opList.mc"
                                                                            :options="machineList"
                                                                            label="machine_short_name" :reduce="(machine) => machine.id"
                                                                            placeholder="Choose machine ..."
                                                                        ></v-select>
                                                                    </td>

                                                                    <td class="text-center">
                                                                        <input type="text" :id="`smv_${i}`" class="form-control text-center" style="width:100px;" v-model="opList.smv"  @input="smvWstime(opList)" />
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <input type="text" :id="`per_rate_${i}`" class="form-control text-center" style="width:100px;" v-model="opList.per_rate" />
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <input type="text" :id="`capacity_${i}`" class="form-control text-center" style="width:100px;" v-model="opList.capacity"  />
                                                                    </td>
                                                                    <td class="text-center">

                                                                        <input type="text" :id="`smv_ws_time_${i}`" class="form-control text-center" style="width:100px;" v-model="opList.smv_ws_time" readonly  @input="smvWstime(opList)" />
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <input type="text" :id="`avg_cycle_time_${i}`" class="form-control text-center" style="width:100px;" v-model="opList.avg_cycle_time" @input="calculateAvgCycleTime(opList)" />
                                                                    </td>

                                                                    <td class="text-center">
                                                                        <input type="text" :id="`nit_smv_${i}`" class="form-control text-center" read style="width:100px;" v-model="opList.nit_smv" readonly @input="calculateAvgCycleTime(opList)" />
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <input type="text" :id="`reference_style_name_${i}`" class="form-control" style="width:100px;" v-model="opList.reference_style_name" />
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <input type="file" :id="`process_video_${i}`" class="form-control1" style="width:100px;" @change="handleFileChange" accept="video/*" />
                                                                        <!-- <input type="file"  @change="handleFileChange" accept="video/*" /> -->
                                                                    </td>

                                                                    <td class="text-center">
                                                                        <input type="text" :id="`reason_for_updating_${i}`" class="form-control" style="width:100%;" v-model="opList.reason_for_updating"/>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <input type="text" :id="`remarks_${i}`" class="form-control" style="width:100%;" v-model="opList.remarks"/>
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
                                                                <!-- v-show="fields.operationLists.length" -->
                                                                <!-- <tr v-show="fields.operationLists.length">
                                                                    <td colspan="2">
                                                                        <button type="button" data-toggle="tooltip"
                                                                            data-placement="top" title="Add More"
                                                                            data-original-title="Add More"
                                                                            class="btn btn-xs btn-success text-white" @click="
                                                                                addOperationLists()
                                                                            ">
                                                                            <i class="ace-icon fa fa-plus-circle">
                                                                            </i>
                                                                        </button>
                                                                    </td>
                                                                    <td colspan="7" class="text-right">Average</td>
                                                                    <td class="text-center">{{ fields.average_efficiency }}%</td>
                                                                    <td class="text-center">{{ fields.total_earn_point }}</td>
                                                                    <td colspan="3"></td>
                                                                </tr> -->
                                                                <tr v-show="!fields.operationLists.length">
                                                                    <td
                                                                        colspan="14"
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
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="closeModal"><i class="las la-times"></i> Close</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                    <i class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>





            <div id="right_modal_item" v-if="entryModalPartName" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:50% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="closePartsModal" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalType }} Operations Configuration</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 10px 0 0 0;">
                                    <div class="container-fluid pt-3 pl-10 pr-10">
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
                                        <div v-else class="row" >
                                            <div class="col-12">
                                                <div class="form-group has-required has-float-label ">
                                                    <input type="text" v-model="pFields.name" class="form-control" id="part_name" placeholder="Part Name" />
                                                    <label for="part_name">Part Name</label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="closePartsModal"><i class="las la-times"></i> Close</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="saveParts()">
                                    <i class="las la-check"></i> Save
                                </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />
        </div><!-- /.page-content -->
    </div>
</template>

<script>
import Pagination from '../../Pagination.vue';
import DataTable from '@/components/DataTable.vue';
import ViewModal from './ViewModal.vue';
export default {
name: "OperationsConfiguration",
components: { ViewModal,Pagination,DataTable },
data() {
    return {
        url: window.location.origin,
        loading: true,
        viewModal: false,
        entryModal: false,
        operation: false,
        po_loading: false,
        isModalVisible: false,
        entryModalPartName: false,
        modalType:'Add',
        modalTitle:'',
        tableData:[],
        operationData:[],
        select_employee:[],
        urldata:"",
        query: {
            employee_id: "",
            name: "",
            contact_no: "",
            designation_id:"",
            unit_id:"",
            from_date: "",
            to_date: "",
            line_no:"",
            grade_id: "",
            pg_id:'',
            line_id:''
        },
        pagination: {
            current_page: 1
        },
        limit:25,
        per_page_data:[5, 10, 15, 25, 50, 100, 1000, 10000, "All"],
        machineList:[],
        operationList:[],
        operationPartList:[],
        hr_units:[],
        operations:[],
        designations:[],
        proposedDesignations:[],
        employees:[],
        new_employees:[],
        views:true,
        edits:true,
        hr_units:[],
        viewData:{},
        loader:false,
        loader2:false,
        pFields:{
            name:'',
        },
        fields:{
            hr_unit_id:'',
            main_operation_name:'',
            part:'',
            operationLists:[{
                operation_id:'',
                mc: '',
                smv: '',
                per_rate: '',
                capacity: '',
                smv_ws_time: '',
                avg_cycle_time: '',
                reference_style_name: '',
                nit_smv: '',
                reference_style_name: '',
                reason_for_updating: '',
                remarks:'',
            }]
        },
        dataUrl: "/industrial_engineering/operation-config-list",
        columns: [
            {
                title: "SL",
                type: "sl",
                key: "sl",
                isVisible: true,
                orderable: true,
                textAlign: 'center',
                width: '2%',

            },
            {
                title: "Unit",
                type: "text",
                key: "unit_name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'left',
                width: '230px',
            },
            {
                title: "Operation Name",
                type: "text",
                key: "name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'left',
                width: '90%',
            },
            // {
            //     title: "Sub Operation Name",
            //     type: "text",
            //     key: "operation_id",
            //     isVisible: true,
            //     isFilter: true,
            //     orderable: true,
            //     textAlign: 'left',
            //     width: '200px',
            // },
            // {
            //     title: "Code",
            //     type: "text",
            //     key: "code",
            //     isVisible: true,
            //     isFilter: true,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '100px',
            // },
            // {
            //     title: "Machine Name",
            //     type: "text",
            //     key: "mc",
            //     isVisible: true,
            //     isFilter: true,
            //     orderable: true,
            //     textAlign: 'left',
            //     width: '100px',
            // },
            // {
            //     title: "SMV",
            //     type: "text",
            //     key: "smv",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '100px',
            // },
            // {
            //     title: "P/RATE",
            //     type: "text",
            //     key: "per_rate",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },
            // {
            //     title: "Capacity",
            //     type: "text",
            //     key: "capacity",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },
            // {
            //     title: "SMV WS TIME",
            //     type: "text",
            //     key: "smv_ws_time",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },
            // {
            //     title: "AVG Cycle Time",
            //     type: "text",
            //     key: "avg_cycle_time",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },

            // {
            //     title: "NIT SMV",
            //     type: "text",
            //     key: "nit_smv",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '50px',
            // },
            // {
            //     title: "Req",
            //     type: "text",
            //     key: "req_qty",
            //     isVisible: true,
            //     isFilter: false,
            //     orderable: true,
            //     textAlign: 'center',
            //     width: '200px',
            // },

            {
                title: "Action",
                type: "action",
                key: "actions",
                isVisible: true,
                isFilter: false,
                orderable: false,
                textAlign: 'center',
                width: '5%',
                render: row => '<button type="button" class="action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Action"><i class="las la-cog action-icon-group"></i></button>',
                icon: row => 'ace-icon fa fa-pencil bigger-120',
                actions: [

                        {
                            label: "View",
                            icon: "fa-eye",
                            action: this.views,
                            disabled: row => !this.views
                        }
                    ],
            },
        ],


        exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },

        errors:{}
    };
},

mounted() {
    // console.log('hi');
},

created() {
    this.loadAttributes();
},

computed: {

},
methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/industrial_engineering/operation-attributes`)
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.machineList = this.attributes.machineList;
                    this.operationList = this.attributes.operationList;
                    this.operationPartList = this.attributes.operationPartList;
                    this.hr_units = this.attributes.hr_units;
                    this.pageLoader = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },

        handleFileChange(event) {
        this.videoFile = event.target.files[0];
        },
        addNewPart() {
            this.showPartModal = false;
        },
        openModal() {
            this.entryModalPartName = true;
        },
        closePartsModal() {
            this.entryModalPartName = false;
        },

        addOperationLists(){
                this.fields.operationLists.push({
                    operation_id:'',
                    mc: '',
                    smv: '',
                    per_rate: '',
                    capacity: '',
                    smv_ws_time: '',
                    avg_cycle_time: '',
                    reference_style_name: '',
                    nit_smv: '',
                    reference_style_name: '',
                    reason_for_updating: '',
                    remarks:'',
                });
        },
        removeRow(index) {
            if (this.fields.operationLists.length > 1) {
                this.fields.operationLists.splice(index, 1);
                // this.calculateTotalAvgCycle();
                // this. total_machine();
            }
        },
        smvWstime(row){
            // =60*(E14-0.05)
            row.smv_ws_time = 0;
            let smvs = row.smv ? parseFloat(row.smv) : 0;
            row.smv_ws_time = Math.round(60 *(smvs-0.05));
            console.log(smvs);
        },
        calculateAvgCycleTime(row){
            // =M14/60+0.05*100%
            row.nit_smv = 0;
            let avg_cycle_time = row.avg_cycle_time ? parseFloat(row.avg_cycle_time) : 0;
            row.nit_smv = parseFloat((avg_cycle_time / 60) + ((0.05*100)/100)).toFixed(2);


        },
        views(row){
            console.log(row);
            this.viewData = {};
            try {
                axios
                    .get(`operation-config/by-part/${row.part}`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        },


       async exportData() {
        $(".app-loader").show();
        const query = $.param(this.query);
        const limit = this.limit ? this.limit : "All"
        const dataUrl = "/operation-config-list-data?limit="+limit+"&"+ query+'&excel=download';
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
        // renderSentCommercial(row) {
        //         return `<a class="text-success" data-type="Order View"
        //              data-toggle="tooltip" data-placement="top" title="Operation Details">
        //                  ${row.noop}
        //             </a>`;
        // },
        operationModal(row){
            axios
                .get("/operation-list-get/" + row.master_id)
                .then((res) => {
                this.operationData = res.data.operationList;
                this.operation = true;
            })
            .catch(err=>{
                console.log(err);
                this.operation = true;
            });

            console.log(row.operation_name)
            // this.buttonType = 'Edit';
        },


        reload() {
            this.query = {
                unit_id:"",
                from_date: "",
                to_date: "",
                line_no:"",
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





    addItem()
    {
        this.employees = [];
        this.errors={};
        this.editIndex= '';
        this.fields = {
            hr_unit_id:'',
            main_operation_name:'',
            part:'',
            operationLists:[{
                operation_id:'',
                mc: '',
                smv: '',
                per_rate: '',
                capacity: '',
                smv_ws_time: '',
                avg_cycle_time: '',
                reference_style_name: '',
                nit_smv: '',
                reference_style_name: '',
                reason_for_updating: '',
                remarks:'',
            }],

        };

        this.getPointData={
            operationLists:'',
            employee_type:'',
            },
        this.modalType = 'Add';
        this.entryModal = true;
        this.modalTitle = '';
        this.errors={};
        this.editIndex = '';
    },
    saveParts() {
            if(!this.pFields.name)
            {
                $.notify('The Unit field is required!','error');
            }else{
                axios
                .post("part-name-add", this.pFields)
                .then(res => {
                    console.log(res.data.operationPartList);
                    $.notify(res.data.message,res.data.status);
                    this.operationPartList = res.data.operationPartList;
                    this.fields.part = res.data.id;
                    this.closePartsModal();
                    this.pFields.name = '';
                })
                .catch(err=>{
                    console.log(err);
                });
            }
    },



    save() {
        if (this.fields.operationLists.length > 0)
        {
            if(!this.fields.part)
            {
                $.notify('The Part Name field is required!','error');
            }
            else{
                axios
                .post("/industrial_engineering/operation-config", this.fields)
                .then(res => {
                    $.notify(res.data.message,res.data.status);
                    this.entryModal=false;
                    this.getData();
                })
                .catch(err=>{
                    console.log(err);
                });

            }


        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },
    edit(item,index)
    {
        this.errors={};
        this.editIndex= index;
        this.fields = {
            id:'',
            as_name:'',
            contact:'',
            employee_id:'',
            hr_unit_short_name:'',
            designation:'',
            new_emp_designation_id:'',
            hr_section_name:'',
            hr_subsec_name:'',
            doj:'',
            total_experience:'',
            last_update_date: '',
            noom:'',
            noop:'',
            line_no:'',
            line_id:'',
            present_salary:'',
            new_employee_salary:'',
            proposed_increment:0,
            proposed_grade_id:'',
            proposed_gross_salary:'',
            average_efficiency:'',
            total_earn_point:'',
            employee_type:false,
            skills:[]
        };
        try {
            axios
                .get("/operation-config/" + item.id+"/edit")
                .then((response) => {
                    if(response.data.type == 'success')
                    {
                        let master = response.data.master;
                        let details = response.data.details;
                        this.fields.id=master.id;
                        this.fields.hr_unit_short_name = master.hr_unit_short_name;
                        this.fields.as_name=master.as_name;
                        this.fields.contact=master.contact;
                        this.fields.employee_id=master.employee_id;
                        this.fields.designation=master.hr_designation_name;
                        this.fields.new_emp_designation_id = master.new_emp_designation_id;
                        this.fields.new_employee_salary = master.new_employee_salary;
                        this.fields.doj=master.as_doj;
                        this.fields.last_update_date=master.last_update_date;
                        this.fields.noom=master.noom;
                        this.fields.noop=master.noop;
                        this.fields.line_no=master.line_no;
                        this.fields.line_id=master.line_id;
                        this.fields.associate_id = master.associate_id;
                        this.fields.process_grade = master.process_grade;


                        this.fields.average_efficiency = master.average_efficiency;
                        this.fields.total_earn_point = master.total_earn_point;
                        if(this.fields.employee_id)
                        {
                            this.fields.total_experience=master.emp_adv_info_work_exp;
                            this.fields.present_salary=master.ben_current_salary;
                            this.fields.proposed_increment=master.proposed_increment;
                            this.fields.proposed_grade_id= master.proposed_grade_id;
                            this.fields.proposed_gross_salary=master.proposed_gross_salary;
                            this.fields.old_grade = master.hr_designation_grade;
                            this.designationWiseGradeOld();
                        }else{
                            this.fields.employee_type = true;
                            this.fields.hr_section_name = master.hr_section_name;
                            this.fields.hr_subsec_name = master.hr_subsec_name;
                            this.designationWiseGradeNew();
                        }

                        this.fields.skills=details;
                        //this.calculateTotalAvgCycle();
                        this.modalType = 'Edit';
                        this.entryModal = true;
                        this.modalTitle = `Edit ${this.fields.as_name} Skill Matrix`;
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
            if(!this.fields.last_update_date)
            {
                $.notify('The last update date is required!','error');
            }else if(!this.fields.noom)
            {
                $.notify('The number of operating machine is required!','error');
            }else if(!this.fields.noop)
            {
                $.notify('The number of operation is required!','error');
            }else if(!this.fields.line_id)
            {
                $.notify('The line no is required!','error');
            }else{
                axios
                    .put(
                        "/operation-config/"+this.fields.id,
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
        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },
    // view(item)
    // {
    //     this.viewData = {};
    //     try {
    //         axios
    //             .get(`/skill-matrix/${item.id}`)
    //             .then((response) => {
    //                 this.viewData = response.data;
    //                 this.viewModal = true;
    //             });
    //     } catch (e) {
    //         console.log(e);
    //     }
    // },

    closeModal(){
        this.entryModal = false;
        this.employees = [];
    },
//     designationWiseGradeNew()
//     {
//                if(this.fields.new_emp_designation_id == '374')
//                 {
//                  this.fields.grade = 3;
//                 }
//                 else if (this.fields.new_emp_designation_id == '298')
//                 {
//                  this.fields.grade = 4;
//                 }
//                 else if (this.fields.new_emp_designation_id == '398')
//                 {
//                  this.fields.grade = 5;
//                 }
//                 else if (this.fields.new_emp_designation_id == '414')
//                 {
//                  this.fields.grade = 6;
//                 }
//                else
//                {}

//     },
//     designationWiseGradeOld()
//     {

//             if(this.fields.proposed_grade_id == '374')
//             {
//             this.fields.grade = 3;
//             }
//             else if (this.fields.proposed_grade_id == '298')
//             {
//             this.fields.grade = 4;
//             }
//             else if (this.fields.proposed_grade_id == '398')
//             {
//             this.fields.grade = 5;
//             }
//             else if (this.fields.proposed_grade_id == '414')
//             {
//             this.fields.grade = 6;
//             }
//             else
//             {}

// },
    //   itemOnChange(item,event){

    //     if(event.target.checked==true)
    //     {
    //         this.fields.employee_id =  item.associate_id;
    //     }
    //     else
    //     {
    //         this.fields.employee_id = "";
    //     }

    //     },
    //     recruitmentList(){
    //         $("#poModal").modal('show');
    //      },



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
  background-color:  #101010;
  -webkit-transition: 0.4s;
  transition: 0.4s;
}
.table td {
    padding: 3px 3px !important;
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

input:checked + .slider {
  background-color: #089bab;
}

input:focus + .slider {
  box-shadow: 0 0 1px #101010;
}

input:checked + .slider:before {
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

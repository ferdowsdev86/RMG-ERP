<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <button type="button" @click="addItem" class="btn btn-primary btn-sm text-white"><i class="las la-plus-circle"></i> Add New</button>
        </div>
        <div class="row">

            <div class="col-sm-12">
                <div class="panel panel-info">
                    <div class="panel-body color-list">
                        <DataTable
                            :dataUrl="dataUrl"
                            :columns="columns"
                            ref="inside"
                            :exports="exports"
                            
                        />
                </div>
                </div>
            </div>

            <div id="right_modal_item" v-if="entryModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:98% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="row">
                                <div class="col-md-7 d-flex">
                                    <a class="view prev_btn-job" @click="entryModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                        <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Line Layout Plan</h5>
                                </div>
                                <div class="col-md-5 text-right">
                                    <button type="button" :disabled="btnDisable" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                        <i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                    </button>
                                </div>
                            </div>
                            
     
                        </div>
                        <div class="modal-body" style="padding-top: 0; padding: 5px 5px 5px;">
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 10px 0 0 0;">
                                    <div class="container-fluid pt-3 pl-10 pr-10">
                                        <div class="row" v-if="pageLoader">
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
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <v-select class="select-data" id="unit" :disabled="fields.id ? true : false" v-model="fields.hr_unit_id"
                                                            :options="hr_units" label="hr_unit_short_name"
                                                            :reduce="(unit) => unit.hr_unit_id" placeholder="Select Unit Name">
                                                        </v-select>
                                                        <label for="unit">Unit Name</label>
                                                    </div>
                                                </div>
                                                 <div class="col-2">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <v-select class="select-data" id="line_id" :disabled="fields.id ? true : false" v-model="fields.line_id"
                                                            :options="fields.hr_unit_id ? Object.values(lines[fields.hr_unit_id]) : []" @input="fetchLineStyle()" label="line_name"
                                                            :reduce="(line) => line.line_id" placeholder="Select Line Name">
                                                        </v-select>
                                                        <label for="line_id">Line No</label>
                                                    </div>
                                                </div>
                                                 <div class="col-2">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <input type="text" id="line_machine_capacity" v-model="fields.line_machine_capacity" class="form-control text-right" :disabled="true">
                                                        <label for="line_machine_capacity">Line Machine Capacity</label>
                                                    </div>
                                                </div>
                                                 <div class="col-3">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <v-select class="select-data" id="style_id" :disabled="fields.id ? true : false" v-model="fields.style_id"
                                                            :options="styles" label="stl_no" @input="fetchOperationBreakdownData()" :filterable="true"
                                                            :reduce="(style) => style.stl_id"  placeholder="Select Style Name">
                                                        </v-select>
                                                        <label for="style_id">Style</label>
                                                    </div>
                                                </div>
                                                 <div class="col-2">
                                                    <div class="form-group has-required has-float-label mb-2">
                                                        <v-select class="select-data" id="buyer" :disabled="true" v-model="fields.buyer_id"
                                                            :options="buyers" label="b_name"
                                                            :reduce="(buyer) => buyer.b_id" placeholder="Select Buyer Name">
                                                        </v-select>
                                                        <label for="buyer">Buyer</label>
                                                    </div>
                                                </div>
                                                  <div class="col-md-12 ">
                                                    <div class="row">
                                                        <div class="col-md-12 text-center border bg-primary py-1"><h5 class="font-weight-bold m-0 text-white">Line Layout</h5></div>
                                                        <div class="col-md-12 text-center border py-1 machine-container">
                                                            <div class="column border-0 py-0" style="min-height:30px !important;">
                                                                <div class="box mb-0" style="height:30px !important;">
                                                                    <!-- <div style="width: 15%;float: left;height:100%;text-align: center;"><b>Machine</b></div>
                                                                    <div style="width: 75%;float: left;height:100%;"><b>Operation</b></div>
                                                                    <div style="width: 10%;float: left;height:100%;"><b>SMV</b></div> -->
                                                                    <table class="table table-borderless table-sm" style="width:100%;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="15%" class="text-center"><b>Machine</b></td>
                                                                                <td width="65%" class="text-center"><b>Operation</b></td>
                                                                                <td width="10%" class="text-center"><b>SMV</b></td>
                                                                                <td width="20%" class="text-center"><div style="width:200px;"><b>Employee</b></div></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                            <div class="column border-0 py-0" style="min-height:30px !important;">
                                                                <div class="box mb-0" style="height:30px !important;">
                                                                    <!-- <div style="width: 15%;float: left;height:100%;text-align: center;"><b>Machine</b></div>
                                                                    <div style="width: 75%;float: left;height:100%;"><b>Operation</b></div>
                                                                    <div style="width: 10%;float: left;height:100%;"><b>SMV</b></div> -->
                                                                    <table class="table table-borderless table-sm" style="width:100%;">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td width="15%" class="text-center"><b>Machine</b></td>
                                                                                <td width="65%" class="text-center"><b>Operation</b></td>
                                                                                <td width="10%" class="text-center"><b>SMV</b></td>
                                                                                <td width="20%" class="text-center"><div style="width:200px;"><b>Employee</b></div></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 text-center" v-if="tableLoader">
                                                            <i class="fa fa-spinner fa-spin fa-2x text-primary"></i>
                                                        </div>
                                                        <div class="col-md-12 machine-container border" v-if="machines.length > 0 && tableLoader === false">
                                                            <!-- Column 1 -->
                                                            <draggable
                                                            v-model="column1"
                                                            group="machines"
                                                            class="column"
                                                            :options="dragOptions"
                                                            @end="updatemachines"
                                                            >
                                                            <div v-for="mc in column1" :key="mc.mc_id" class="box" :class="mc.mc_id ? 'machine-exist' : ''">
                                                                <template v-if="mc.mc_id">
                                                                    <table class="table table-borderless table-sm" style="width:100%;">
                                                                        <tbody>
                                                                            <tr v-for="(opr,j) in mc.operations" :key="j+'_1'">
                                                                                <td width="15%" class="text-center" v-if="j===0" :rowspan="mc.operations.length">
                                                                                    <span class="badge badge-primary">{{ mc.sl }}</span>
                                                                                    <img :src="`${url}/assets/images/${mc.mc_id === 59 ? 'user' : (mc.mc_id === 60 ? 'iron' : 'sewing-machine')}.png`" class="machine-icon" :alt="mc.mc_name"/>
                                                                                    <p>{{ mc.mc_name }}</p>
                                                                                </td>
                                                                                <td width="65%" class="text-left">{{ opr.operation_name }}</td>
                                                                                <td width="10%" class="text-right">{{ opr.smv }}</td>
                                                                               <td width="20%" class="text-left" v-if="j===0" :rowspan="mc.operations.length">
                                                                                    <div style="width:200px;align-items: center;" class="d-flex justify-content-between" v-if="Object.keys(mc.suggested_employee).length">
                                                                                        <img :src="`${url}${mc.suggested_employee?.as_pic}`" class="border" style="width: 65px;height: 65px;" />
                                                                                        <div style="width:145px;">
                                                                                            <p style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;width: 145px;">{{mc.suggested_employee?.name }}</p>
                                                                                            <span class="badge badge-success">{{ mc.suggested_employee?.efficiency_level }}%</span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div style="width:200px;"></div>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>

                                                                </template>
                                                            </div>
                                                            </draggable>

                                                            <!-- Column 2 -->
                                                            <draggable
                                                            v-model="column2"
                                                            group="machines"
                                                            class="column"
                                                            :options="dragOptions"
                                                            @end="updatemachines"
                                                            >
                                                            <div v-for="mc in column2" :key="mc.mc_id" class="box" :class="mc.mc_id ? 'machine-exist' : ''">
                                                               <template v-if="mc.mc_id">
                                                                    <table class="table table-borderless table-sm" style="width:100%;">
                                                                        <tbody>
                                                                            <tr v-for="(opr,j) in mc.operations" :key="j+'_1'">
                                                                                <td width="15%" class="text-center" v-if="j===0" :rowspan="mc.operations.length">
                                                                                    <span class="badge badge-primary">{{ mc.sl }}</span>
                                                                                    <img :src="`${url}/assets/images/${mc.mc_id === 59 ? 'user' : (mc.mc_id === 60 ? 'iron' : 'sewing-machine')}.png`" class="machine-icon" :alt="mc.mc_name"/>
                                                                                    <p>{{ mc.mc_name }}</p>
                                                                                </td>
                                                                                <td width="65%" class="text-left">{{ opr.operation_name }}</td>
                                                                                <td width="10%" class="text-right">{{ opr.smv }}</td>
                                                                                <td width="20%" class="text-left" v-if="j===0" :rowspan="mc.operations.length">
                                                                                    <div style="width:200px;align-items: center;" class="d-flex justify-content-between" v-if="Object.keys(mc.suggested_employee).length">
                                                                                        <img :src="`${url}${mc.suggested_employee?.as_pic}`" class="border" style="width: 65px;height: 65px;" />
                                                                                        <div style="width:145px;">
                                                                                            <p style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;width: 145px;">{{mc.suggested_employee?.name }}</p>
                                                                                            <span class="badge badge-success">{{ mc.suggested_employee?.efficiency_level }}%</span>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div style="width:200px;"></div>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                    <!-- <div style="width: 5%;float: left;height:100%;text-align: center;">
                                                                        <span class="badge badge-primary">{{ mc.sl }}</span>
                                                                    </div>
                                                                    <div style="width: 15%;float: left;height:100%;text-align: center;">
                                                                        <img :src="`${url}/assets/images/${mc.mc_id === 59 ? 'user' : (mc.mc_id === 60 ? 'iron' : 'sewing-machine')}.png`" class="machine-icon" :alt="mc.mc_name"/>
                                                                        <p>{{ mc.mc_name }}</p>
                                                                    </div>
                                                                    <div style="width: 70%;float: left;height:100%;">
                                                                        <ul style="padding: 0; margin: 0; list-style: none;text-align: left;">
                                                                            <li v-for="(opr,j) in mc.operations" :key="`${mc.id}_${j}`">{{ opr.operation_name }}</li>
                                                                        </ul>
                                                                    </div>
                                                                    <div style="width: 10%;float: left;height:100%;">
                                                                        <ul style="padding: 0; margin: 0; list-style: none;">
                                                                            <li v-for="(opr,j) in mc.operations" :key="`${mc.id}_${j}`">{{ opr.smv }}</li>
                                                                        </ul>
                                                                    </div> -->
                                                                </template>
                                                            </div>
                                                            </draggable>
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


        </div><!-- /.page-content -->
    </div>
</template>

<script>
import draggable from 'vuedraggable'
import Pagination from '../../Pagination.vue';
import DataTable from '@/components/DataTable.vue';
// import ViewModal from './ViewModal.vue';
import { forEach } from 'lodash';
export default {
name: "LineLayoutPlan",
components: { draggable ,Pagination,DataTable },
data() {
    return {
        machines: [],
        column1: [],
        column2: [],
        url: window.location.origin,
        // url: 'http://erp.mbm.group',
        loading: true,
        pageLoader: false,
        viewModal: false,
        entryModal: false,
        btnDisable:false,
        btnLoader:false,
        modalType:'Add',
        modalTitle:'',
        urldata:"",

        pagination: {
            current_page: 1
        },
        limit:25,
        per_page_data:[5, 10, 15, 25, 50, 100, 1000, 10000, "All"],
        hr_units:[],
        lines:[],
        styles:[],
        buyers:[],
        viewData:{},
        fields:{},
        dataUrl: "/industrial_engineering/line-layout-plan-list",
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
                textAlign: 'center',
            },
            {
                title: "Buyer",
                type: "text",
                key: "b_name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Style",
                type: "text",
                key: "stl_no",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Line",
                type: "text",
                key: "line_name",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Manpower",
                type: "text",
                key: "total_manpower",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "SMV",
                type: "text",
                key: "total_smv",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Pitch Time",
                type: "text",
                key: "pitch_time",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Effeiciency",
                type: "text",
                key: "efficiency",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Plan. Working Hr.",
                type: "text",
                key: "planed_working_hour",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Total Machine",
                type: "text",
                key: "total_machine",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },
            {
                title: "Total Employee",
                type: "text",
                key: "total_employee",
                isVisible: true,
                isFilter: true,
                orderable: true,
                textAlign: 'center',
            },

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
                            label: "Edit",
                            icon: "fa-edit",
                            action: this.editData,
                            disabled: row => false
                        },
                        // {
                        //     label: "View",
                        //     icon: "fa-eye",
                        //     action: this.viewDetails,
                        //     disabled: row => false
                        // }
                    ],
            },
        ],


        exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },

        errors:{},
        tableLoader:false,
        delayTimeout:null,
        numCols: 2

    };
},

mounted() {
    // console.log('hi');
},

created() {
    this.loadAttributes();
},

computed: {

        dragOptions() {
            return {
            animation: 200,
            scroll: true,               // Enable scrolling during drag
            scrollSensitivity: 60,      // How close to edge before scrolling (px)
            scrollSpeed: 20,            // Speed of scrolling
            forceFallback: true         // Needed sometimes for better behavior
            };
        }
},
watch: {
    
},
methods: {

    updatemachines() {
      this.machines = [...this.column1, ...this.column2];
    },
    loadAttributes() {
        this.pageLoader = true;
        axios.get(`/industrial_engineering/line-layout-plan-attributes`)
        .then((response) => {
            if(response.data.type == 'success'){
                const attributes = response.data.values;
                this.hr_units = attributes.hr_units;
                this.lines = attributes.lines;
                this.buyers = attributes.buyers;
                this.pageLoader = false;
            }else{
                $.notify(response.data.message, response.data.type);
            }
        })
        .catch((error) => {
            console.log(error);
        })
    },
    fetchLineStyle() {
        const line = this.lines[this.fields.hr_unit_id] ? this.lines[this.fields.hr_unit_id].find(l => parseInt(l.line_id) === parseInt(this.fields.line_id)) : null;
        this.fields.line_machine_capacity = line ? line.machine_capacity : '';
        this.styles = [];
        axios.get(`/industrial_engineering/line-layout-plan-styles/${this.fields.hr_unit_id}/${this.fields.line_id}`)
        .then((response) => {
            this.styles = response.data;
        })
        .catch((error) => {
            console.log(error);
        })
    },
    fetchOperationBreakdownData() {
        this.tableLoader = true;
        const style = this.styles.find(s => parseInt(s.stl_id) === parseInt(this.fields.style_id));
        this.fields.obm_id = style ? style.id : '';
        this.fields.buyer_id = style ? style.buyer_id : '';
        this.machines = [];
        this.column1 = [];
        this.column2 = [];
        axios
            .get(`/industrial_engineering/line-layout-plan-operation-breakdown-data/${this.fields.obm_id}`)
            .then((response) => {
                this.tableLoader = false;
                this.machines = response.data;
                // const mid = Math.ceil(this.machines.length / 2);
                const total = this.machines.length;
                this.column1 = this.machines.filter((_, index) => index % 2 === 1).map((mc,index) => ({ ...mc,sl: total - 1 - (index * 2) }));
                this.column2 = this.machines.filter((_, index) => index % 2 === 0).map((mc,index) => ({ ...mc,sl: total - (index * 2) }));
            });
    },

    addItem()
    {
        this.errors={};
        this.editIndex= '';
        this.fields = {
            obm_id:'',
            style_id:'',
            hr_unit_id:'',
            line_id:'',
            buyer_id:'',

        };
        this.machines = [];
        this.column1 = [];
        this.column2 = [];
        this.modalType = 'Add';
        this.entryModal = true;
        this.modalTitle = 'Line Layout Plan';
        this.errors={};
        this.editIndex = '';
    },

    save() {
        if(this.btnDisable) return;
        if(!this.fields.hr_unit_id)
        {
            $.notify("Please select unit","error");
            return;
        }
        if(!this.fields.line_id)
        {
            $.notify("Please select line","error");
            return;
        }
        if(!this.fields.style_id)
        {
            $.notify("Please select style","error");
            return;
        }
        if (this.machines.length > 0)
        {
            this.btnDisable = this.btnLoader = true;
            this.fields = {...this.fields,machines:this.machines};
            axios
            .post("/industrial_engineering/line-layout-plan", this.fields)
            .then(res => {
                this.btnDisable = this.btnLoader = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {
                    this.entryModal=false;
                    this.$refs.inside.getListData();
                    this.fields = {};
                    this.machines = [];
                    this.column1 = [];
                    this.column2 = [];
                }
            })
            .catch(err=>{
                console.log(err);
            });
        }else{
            $.notify('No machine data selected','error');
        }
    },
    update() {
        if(this.btnDisable) return;
        if (this.machines.length > 0)
        {
            this.btnDisable = this.btnLoader = true;
            this.fields = {...this.fields,machines:this.machines};
            axios
            .put("/industrial_engineering/line-layout-plan/"+this.fields.id, this.fields)
            .then(res => {
                 this.btnDisable = this.btnLoader = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {
                    this.entryModal=false;
                    this.$refs.inside.getListData();
                    this.fields = {};
                    this.machines = [];
                    this.column1 = [];
                    this.column2 = [];
                }

            })
            .catch(err=>{
                console.log(err);
            });
        }else{
            $.notify('Please add at least one row into table!','error');
        }
    },

    editData(row)
    {
        this.fields = {
            id:row.id,
            obm_id:row.obm_id,
            style_id:row.style_id,
            hr_unit_id:row.hr_unit_id,
            line_id:row.line_id,
            buyer_id:row.buyer_id,
        };
        this.styles = [{id:row.obm_id,buyer_id:row.buyer_id,stl_id:row.style_id,stl_no:row.stl_no+(row.se_name ? ' '+row.se_name : '')}];
        const line = this.lines[this.fields.hr_unit_id] ? this.lines[this.fields.hr_unit_id].find(l => parseInt(l.line_id) === parseInt(this.fields.line_id)) : null;
        this.fields.line_machine_capacity = line ? line.machine_capacity : '';
        this.machines = [];
        this.column1 = [];
        this.column2 = [];
        this.modalType = 'Edit';
        this.entryModal = true;
        this.modalTitle = 'Line Layout Edit';
        this.tableLoader = true;
        axios
            .get(`/industrial_engineering/line-layout-plan/${row.id}`)
            .then((response) => {
                this.tableLoader = false;
                this.machines = response.data;
                // const mid = Math.ceil(this.machines.length / 2);
                const total = this.machines.length;
                this.column1 = this.machines.filter((_, index) => index % 2 === 1).map((mc,index) => ({ ...mc,sl: total - 1 - (index * 2) }));
                this.column2 = this.machines.filter((_, index) => index % 2 === 0).map((mc,index) => ({ ...mc,sl: total - (index * 2) }));
            });
      
    },
    viewDetails(row)
    {
        this.viewData = row;
        this.viewModal = true;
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
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 9999;
}
.sticky-footer{
    position: sticky;
    bottom: 0;
    background: #0796a5;
    color: white;
    z-index: 9999;
}
.machine-container {
  display: flex;
  gap: 100px;
  padding: 20px;
}
.column {
  flex: 1;
  min-height: 300px;
  border: 1px dashed #ccc;
  padding: 10px;
  /* background-color: #f9f9f9; */
  width: 100px !important
}
.box {
  /* background-color: #e3f2fd; */
  /* border: 1px solid #64b5f6; */
    padding: 5px;
    margin-bottom: 10px;
    text-align: center;
    border-radius: 5px;
    /* width: 80px; */
    text-align: center;
    
    height: 90px;
}

.machine-exist{
    box-shadow:0px 0 2px rgba(0,0,0,0.5);
    cursor: move;
}
.machine-icon {
    width: 50px;
}
.box, .box * {
  user-select: none;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
}
.machine-container table td{vertical-align:top !important;}
</style>

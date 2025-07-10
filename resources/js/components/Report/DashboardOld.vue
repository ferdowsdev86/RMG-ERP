<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
           <ul class="breadcrumb">
                <li>
                   <a :href="url+'/'" class="f-25"><i class="ace-icon fa fa-home home-icon"></i></a>
                </li>
                <li>
                 <div class="main-circle  ml-5">
                     <a @click="onClickOpenNav"><i class="las la-ellipsis-h f-25"></i></a>
                 </div>
                </li>
                <li>
                    <div id="unitShow" class="sidepanel production-sidepa ml-5"> 
                        <div class="row">
                            <div class="col p-0 pr-1 mr-3">
                                <!-- <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                    <input type="checkbox" v-model="unit_check_all" class="custom-control-input bg-primary unit" id="unit_check_all" @change="unitCheckAll($event)">
                                    <label class="custom-control-label" for="unit_check_all"> <p>ALL</p></label>
                                  </div> -->
                                <a data-toggle="tooltip" @click="unitCheckAllBtn" data-placement="top" title="" data-original-title="ALL Unit" :class="unit_check_all === true?'nav-year-active':''" class="nav-year nav-year-all">
                                    ALL
                                </a>
                            </div>
                            <div class="col p-0 pr-1 mr-3" v-for="(unit, key) in unitList">
                                <!-- <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                    <input type="checkbox" v-model="fields.unit" class="custom-control-input bg-primary unit" :id="'unit-'+key" :value="unit.id" @change="unitChange">
                                    <label class="custom-control-label" :for="'unit-'+key"> <p>{{ unit.name }}</p></label>
                                </div> -->
                                <!-- fields.unit.includes(unit.id) -->
                                <!-- fields.unit.includes(unit.id) && fields.unit.length !== unitList.length -->
                                <a @click="unitChangeBtn(unit.id)" :class="['nav-year', { 'nav-year-active': fields.unit.includes(unit.id) && fields.unit.length !== unitList.length }]" data-toggle="tooltip" data-placement="top" title="" :data-original-title="unit.name">
                                   {{ unit.name }}
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="panel-body text-center">
                        <!-- <a data-toggle="tooltip" data-placement="top" title="" data-original-title="OverView" class="nav-year bg-primary text-white">
                            <i class="las la-binoculars f-16"></i> OverView
                        </a>  -->
                        <!-- <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Production Status" class="nav-year">
                            <i class="lab la-product-hunt f-16"></i> Production Status
                        </a>  -->
                    </div>
                </li>
           </ul>
       </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="month_selection">
                <input type="date" v-model="fields.report_date" class="form-control top-search-month" @input="onChangeDate" />
            </div>
            <div class="top_section mb-3">
                <div class="row">
                    <div class="col-sm-3 p-2">
                        <div class="panel">
                            <div class="panel-heading"><h4 class="">Human Resource </h4></div>
                            <div class="panel-body table-responsive">
                                <div class="position-relative">
                                    <table class="table table-sm table-bordered w-100 mb-1">
                                        <thead>
                                            <tr>
                                                <th class="text-center bg-custom text-white"></th>
                                                <th class="text-center bg-custom text-white">Total</th>
                                                <th nowrap class="text-center bg-custom text-white">Worker</th>
                                                <th nowrap class="text-center bg-custom text-white">Staff</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center table-active">Budget</td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                            </tr>
                                            <tr>
                                                <td class="text-center table-active">OnRoll</td>
                                                <td class="text-center">{{ load_data.summary.total_onroll }}</td>
                                                <td class="text-center">{{ load_data.summary.worker_onroll }}</td>
                                                <td class="text-center">{{ load_data.summary.staff_onroll }}</td>
                                            </tr>
                                            <tr>
                                                <td nowrap class="text-center table-active">Present</td>
                                                <td class="text-center">{{ load_data.summary.total_present }}</td>
                                                <td class="text-center">{{ load_data.summary.worker_present }}</td>
                                                <td class="text-center">{{ load_data.summary.staff_present }}</td>
                                            </tr>
                                            <tr>
                                                <td nowrap class="text-center table-active">Absent</td>
                                                <td class="text-center">{{ load_data.summary.total_absent }}</td>
                                                <td class="text-center">{{ load_data.summary.worker_absent }}</td>
                                                <td class="text-center">{{ load_data.summary.staff_absent }}</td>
                                            </tr>
                                            <tr>
                                                <td nowrap class="text-center table-active">Leave</td>
                                                <td class="text-center">{{ load_data.summary.total_leave }}</td>
                                                <td class="text-center">{{ load_data.summary.worker_leave }}</td>
                                                <td class="text-center">{{ load_data.summary.staff_leave }}</td>
                                            </tr>
                                            <tr>
                                                <td nowrap class="text-center table-active">Holiday</td>
                                                <td class="text-center">{{ load_data.summary.total_holiday }}</td>
                                                <td class="text-center">{{ load_data.summary.worker_holiday }}</td>
                                                <td class="text-center">{{ load_data.summary.staff_holiday }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-sm table-bordered w-100 mb-1">
                                        <tr>
                                            <td colspan="4" class="text-center">
                                                <h4 class="text-success">MMR - {{ load_data.summary.mmr }}</h4>
                                            </td>
                                        </tr>
                                    </table>
                                    <table class="table table-sm table-bordered w-100 mb-1">
                                        <thead>
                                            <tr>
                                                <th class="text-center bg-custom text-white">OverTime</th>
                                                <th class="text-center bg-custom text-white">Plan</th>
                                                <th nowrap class="text-center bg-custom text-white">Actual</th>
                                                <th nowrap class="text-center bg-custom text-white">Var(%)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center table-active">Day</td>
                                                <td class="text-center">{{ load_data.summary.day_plan_ot_hour }}</td>
                                                <td class="text-center">{{ load_data.summary.day_ot_hour }}</td>
                                                <td class="text-center">
                                                    <b :class="getShortfallClass(parseInt(load_data.summary.day_ot_hour)-parseInt(load_data.summary.day_plan_ot_hour))">
                                                        {{ load_data.summary.day_var_ot_hour }}%
                                                    </b>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-center table-active">MTD</td>
                                                <td class="text-center">{{ load_data.summary.mtd_plan_ot_hour }}</td>
                                                <td class="text-center">{{ load_data.summary.mtd_ot_hour }}</td>
                                                <td class="text-center">
                                                    <b :class="getShortfallClass(parseInt(load_data.summary.mtd_ot_hour)-parseInt(load_data.summary.mtd_plan_ot_hour))">
                                                        {{ load_data.summary.mtd_var_ot_hour }}%
                                                    </b>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-if="load_data.loader" class="overlay"></div>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-sm-4 p-2">
                        <div class="panel">
                            <div class="panel-heading"><h4 class="">Production </h4></div>
                            <div class="panel-body table-responsive">
                                <table class="table table-sm table-bordered w-100 mb-1">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-custom text-white"></th>
                                            <th class="text-center bg-custom text-white">Plan</th>
                                            <th nowrap class="text-center bg-custom text-white">Achieve</th>
                                            <th nowrap class="text-center bg-custom text-white">Short/Access</th>
                                            <th nowrap class="text-center bg-custom text-white">Achieve(%)</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-for="(prod, opr) in load_data.summary.prod">
                                            <tr>
                                                <td :class="opr == 'cutting'?'table-indigo':opr == 'sewing'?'table-success':'table-warning'" class="text-left" colspan="5" style="border: 1px solid #ccc;"><h5 class="capitalize fwb">{{ opr }}</h5></td>
                                            </tr>
                                            <tr class="middle-tr">
                                                <td class="text-center table-active">Day</td>
                                                <td class="text-center">{{ prod.daily_plan_target }}</td>
                                                <td class="text-center">{{ prod.daily_prod_qty }}</td>
                                                <td class="text-center">
                                                    <b :class="getShortfallClass(prod.daily_short)">
                                                        {{ Math.abs(prod.daily_short) }}
                                                    </b>
                                                </td>
                                                <td class="text-center">{{ calcAchievePercentage(prod.daily_plan_target, prod.daily_prod_qty) }}%</td>
                                            </tr>
                                            <tr>
                                                <td nowrap class="text-center table-active">MTD</td>
                                                <td class="text-center">{{ prod.mtd_plan_target }}</td>
                                                <td class="text-center">{{ prod.mtd_prod_qty }}</td>
                                                <td class="text-center">
                                                    <b :class="getShortfallClass(prod.mtd_short)">
                                                        {{ Math.abs(prod.mtd_short) }}
                                                    </b>
                                                </td>
                                                <td class="text-center">{{ calcAchievePercentage(prod.mtd_plan_target, prod.mtd_prod_qty) }}%</td>
                                            </tr>
                                            <tr v-if="opr != 'finishing'">
                                                <td colspan="5" style="padding: 5.5px; border: 0px;"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-5 p-2">
                        <div class="eff_section">
                            <div class="panel">
                                <div class="panel-heading"><h4 class="">Efficiency </h4></div>
                                <div class="panel-body table-responsive">
                                    <table class="table table-sm table-bordered w-100 mb-1">
                                        <thead>
                                            <tr>
                                                <th class="text-center bg-custom text-white"></th>
                                                <th class="text-center bg-custom text-white">ManPower</th>
                                                <th nowrap class="text-center bg-custom text-white">Avg W. H</th>
                                                <th nowrap class="text-center bg-custom text-white">Plan</th>
                                                <th nowrap class="text-center bg-custom text-white">Achieve</th>
                                                <th nowrap class="text-center bg-custom text-white">Man Hours</th>
                                                <!-- <th nowrap class="text-center bg-custom text-white">Avg SMV</th> 
                                                -->
                                                <th nowrap class="text-center bg-custom text-white">
                                                    <a data-toggle="tooltip" data-placement="top" title="Plan Efficiency (%)" data-original-title="Plan Efficiency (%)">Plan Eff.(%)</a>
                                                </th>
                                                <th nowrap class="text-center bg-custom text-white">
                                                    <a data-toggle="tooltip" data-placement="top" title="Achieve Efficiency (%)" data-original-title="Achieve Efficiency (%)">Ach. Eff.(%)</a>
                                                </th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center table-active">Day</td>
                                                <td class="text-center">{{ eff_data.summary.daily_number_worker }}</td>
                                                <td class="text-center">{{ eff_data.summary.daily_avg_w_h }}</td>
                                                <td class="text-center">{{ load_data.summary.prod.sewing.daily_plan_target }}</td>
                                                <td class="text-center">{{ load_data.summary.prod.sewing.daily_prod_qty }}</td>
                                                <td class="text-center">{{ eff_data.summary.daily_man_hrs }}</td>
                                                <td class="text-center">{{ parseFloat(eff_data.summary.daily_plan_eff).toFixed(2) }}%</td>
                                                <td class="text-center">{{ parseFloat(eff_data.summary.daily_actual_eff).toFixed(2) }}%</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center table-active">MTD</td>
                                                <td class="text-center">{{ eff_data.summary.mtd_number_worker }}</td>
                                                <td class="text-center">{{ eff_data.summary.mtd_avg_w_h }}</td>
                                                <td class="text-center">{{ load_data.summary.prod.sewing.mtd_plan_target }}</td>
                                                <td class="text-center">{{ load_data.summary.prod.sewing.mtd_prod_qty }}</td>
                                                <td class="text-center">{{ eff_data.summary.mtd_man_hrs }}</td>
                                                <td class="text-center">{{ parseFloat(eff_data.summary.mtd_plan_eff).toFixed(2) }}%</td>
                                                <td class="text-center">{{ parseFloat(eff_data.summary.mtd_actual_eff).toFixed(2) }}%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                            </div>
                            <div class="panel">
                                <div class="panel-body">
                                    <div ref="EfficiencyLineChart" style="width: 100%; height: 214px;"></div>
                                </div>
                            </div>
                            <div v-if="eff_data.loader" class="overlay"></div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</template>

<script>
import moment from 'moment';
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);

export default {
    name: "OverallGroupStatusOld",
    components: {
        // 
    },
    props: ["attributes"],
    data() {
        return {
            url: window.location.origin,
            modalLoading:false,
            pageLoader: false,
            unitList: [
                { id: 1, name: 'MBM'},
                { id: 2, name: 'CEIL'},
                { id: 3, name: 'AQL'},
            ],

            fields: {
                report_date: '',
                unit: [1,2,3]
            },
            modal_result:{
                unit: '',
                summary:{},
                data:[]
            },
            load_data: {
                loader: false,
                data: {},
                summary: {}
            },
            eff_data: {
                loader: false,
                data: {},
                summary: {},
                date_wise_data: {},
                date_wise_summary: {},
            },
            unit_check_all: true,
        };
    },
    created() {
        if(typeof this.attributes.report_date !== 'undefined') {
            this.fields.report_date = this.attributes.report_date;
        } else {
            var now = moment(new Date());
            this.fields.report_date = moment(now).subtract(1, 'day').format('YYYY-MM-DD');
        }
        this.loadData();
        this.loadEffData();
    },
    mounted() {
        
    },
    computed: {
        //
    },
    methods: {
        onClickOpenNav() {
            $('.iq-sidebar').addClass('sidebar-none');
            $('.iq-sidebar').removeClass('hide');
        },
        async loadData(){
            this.pageLoader = true;
            this.load_data.loader = true;
            await axios.get(this.url+'/production/overall-load-data', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.load_data.data = response.data.values;
                    this.loadUnitLoadWiseData();
                    this.load_data.loader = false;
                    this.pageLoader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.load_data.loader = false;
            })
        },
        async loadEffData() {
            this.eff_data.loader = true;
            await axios.get(this.url+'/production/overall-eff-data', {
                params: this.fields
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.eff_data.data = response.data.data.summary;
                    this.eff_data.date_wise_data = response.data.data.date_wise;
                    this.loadUnitEffWiseData();
                    this.eff_data.loader = false;
                }else{
                    console.log(response.data.type);
                }
            })
            .finally(error => {
                this.eff_data.loader = false;
            })
        },
        onChangeDate() {
            this.loadData();
            this.loadEffData();
        },
        unitChange() {
            this.unit_check_all = this.fields.unit.length === this.unitList.length;
            this.loadUnitWiseData();
        },
        unitChangeBtn(unitId) {
            this.fields.unit = [unitId];
            this.unit_check_all = this.fields.unit.length === this.unitList.length;
            this.loadUnitWiseData();
        },
        unitCheckAllBtn() {
            if(this.unit_check_all) {
                this.unit_check_all = false;
                this.fields.unit = [];
            } else {
                this.unit_check_all = true;
                this.fields.unit = [1,2,3];
            }
            
            this.loadUnitWiseData();
        },
        unitCheckAll(event) {
            const isChecked = event.target.checked;

            if (isChecked) {
                this.unit_check_all = true;
                this.fields.unit = [1,2,3];

            } else {
                this.unit_check_all = false;
                this.fields.unit = [];
            }
            this.loadUnitWiseData();
        },
        loadUnitWiseData() {
            this.loadUnitLoadWiseData();
            this.loadUnitEffWiseData();
        },
        calcAchievePercentage(plan, target) {
            if (plan > 0 && target > 0) {
                return ((target / plan) * 100).toFixed(2);
            }
            return "0.00";
        },
        getShortfallClass(value) {
            if (value > 0) return 'text-red';
            if (value === 0) return '';
            return 'text-success';
        },
        loadUnitLoadWiseDataOld() {
            /*if (this.fields.unit.length > 0) {
                this.load_data.summary = {};
                this.fields.unit.forEach(unit => {
                    let unitData = this.load_data.data[unit] || {};  // Default to an empty object if data is missing
                    Object.keys(unitData).forEach((key) => {
                        // Initialize summary[key] if it doesn't exist
                        if (!this.load_data.summary[key]) {
                            this.load_data.summary[key] = 0;
                        }
                        // Add the value to the summary
                        this.load_data.summary[key] += unitData[key];
                    });
                });
                if(this.load_data.summary.mmr > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.mmr = parseFloat(this.load_data.summary.mmr/this.fields.unit.length).toFixed(2);
                }
            }*/

            if (this.fields.unit.length > 0) {
                this.load_data.summary = {};

                this.fields.unit.forEach(unit => {
                    let unitData = this.load_data.data[unit] || {};

                    Object.keys(unitData).forEach((key) => {
                        if (typeof unitData[key] === 'object' && unitData[key] !== null && !Array.isArray(unitData[key])) {
                            if (!this.load_data.summary[key]) {
                                this.load_data.summary[key] = {};
                            }

                            Object.keys(unitData[key]).forEach(subKey => {
                                let subItem = unitData[key][subKey];
                                if (typeof subItem === 'object' && subItem !== null) {
                                    if (!this.load_data.summary[key][subKey]) {
                                        this.load_data.summary[key][subKey] = {};
                                    }
                                    Object.keys(subItem).forEach(innerKey => {
                                        let value = parseFloat(subItem[innerKey]) || 0;
                                        this.load_data.summary[key][subKey][innerKey] = 
                                            (this.load_data.summary[key][subKey][innerKey] || 0) + value;
                                    });
                                } else {
                                    let value = parseFloat(subItem) || 0;
                                    this.load_data.summary[key][subKey] = 
                                        (this.load_data.summary[key][subKey] || 0) + value;
                                }
                            });

                        } else {
                            let value = parseFloat(unitData[key]) || 0;
                            this.load_data.summary[key] = (this.load_data.summary[key] || 0) + value;
                        }
                    });
                });

                if (this.load_data.summary.mmr > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.mmr = parseFloat(this.load_data.summary.mmr / this.fields.unit.length).toFixed(2);
                }

            }
        },
        loadUnitLoadWiseData() {
            if (this.fields.unit.length > 0) {
                this.load_data.summary = {};

                this.fields.unit.forEach(unit => {
                    const unitData = this.load_data.data[unit] || {};

                    Object.keys(unitData).forEach(key => {
                        const item = unitData[key];
                        if (typeof item === 'object' && item !== null && !Array.isArray(item)) {
                            if (!this.load_data.summary[key]) {
                                this.load_data.summary[key] = {};
                            }

                            Object.keys(item).forEach(subKey => {
                                const subItem = item[subKey];
                                if (typeof subItem === 'object' && subItem !== null && !Array.isArray(subItem)) {
                                    if (!this.load_data.summary[key][subKey]) {
                                        this.load_data.summary[key][subKey] = {};
                                    }

                                    Object.keys(subItem).forEach(innerKey => {
                                        const value = parseFloat(subItem[innerKey]) || 0;
                                        this.load_data.summary[key][subKey][innerKey] =
                                            (this.load_data.summary[key][subKey][innerKey] || 0) + value;
                                    });
                                } else {
                                    const value = parseFloat(subItem) || 0;
                                    this.load_data.summary[key][subKey] =
                                        (this.load_data.summary[key][subKey] || 0) + value;
                                }
                            });

                        } else {
                            const value = parseFloat(item) || 0;
                            this.load_data.summary[key] = (this.load_data.summary[key] || 0) + value;
                        }
                    });
                });

                if (this.load_data.summary.mmr > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.mmr = parseFloat(this.load_data.summary.mmr / this.fields.unit.length).toFixed(2);
                }
                if (this.load_data.summary.day_var_ot_hour > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.day_var_ot_hour = parseFloat(this.load_data.summary.day_var_ot_hour / this.fields.unit.length).toFixed(2);
                }
                if (this.load_data.summary.mtd_var_ot_hour > 0 && this.fields.unit.length > 1) {
                    this.load_data.summary.mtd_var_ot_hour = parseFloat(this.load_data.summary.mtd_var_ot_hour / this.fields.unit.length).toFixed(2);
                }
            }
        },
        loadUnitEffWiseData() {
            if (this.fields.unit.length > 0) {
                this.eff_data.summary = {};
                this.fields.unit.forEach(unit => {
                    let unitData = this.eff_data.data[unit] || {};  // Default to an empty object if data is missing
                    Object.keys(unitData).forEach((key) => {
                        if (!this.eff_data.summary[key]) {
                            this.eff_data.summary[key] = 0;
                        }

                        this.eff_data.summary[key] += (unitData[key]);
                    });
                });
                if(this.eff_data.summary.daily_plan_eff > 0 && this.fields.unit.length > 1) {
                    this.eff_data.summary.daily_plan_eff = (this.eff_data.summary.daily_plan_eff/this.fields.unit.length);
                }
                if(this.eff_data.summary.mtd_plan_eff > 0 && this.fields.unit.length > 1) {
                    this.eff_data.summary.mtd_plan_eff = (this.eff_data.summary.mtd_plan_eff/this.fields.unit.length);
                }
                if(this.eff_data.summary.daily_actual_eff > 0 && this.fields.unit.length > 1) {
                    this.eff_data.summary.daily_actual_eff = (this.eff_data.summary.daily_actual_eff/this.fields.unit.length);
                }
                if(this.eff_data.summary.mtd_actual_eff > 0 && this.fields.unit.length > 1) {
                    this.eff_data.summary.mtd_actual_eff = (this.eff_data.summary.mtd_actual_eff/this.fields.unit.length);
                }
                if(this.eff_data.summary.daily_avg_man_hrs > 0 && this.fields.unit.length > 1) {
                    this.eff_data.summary.daily_avg_man_hrs = parseFloat(this.eff_data.summary.daily_avg_man_hrs/this.fields.unit.length).toFixed(2);
                }
                if(this.eff_data.summary.mtd_avg_man_hrs > 0 && this.fields.unit.length > 1) {
                    this.eff_data.summary.mtd_avg_man_hrs = parseFloat(this.eff_data.summary.mtd_avg_man_hrs/this.fields.unit.length).toFixed(2);
                }
                if(this.eff_data.summary.daily_avg_w_h > 0 && this.fields.unit.length > 1) {
                    this.eff_data.summary.daily_avg_w_h = parseFloat(this.eff_data.summary.daily_avg_w_h/this.fields.unit.length).toFixed(2);
                }
                if(this.eff_data.summary.mtd_avg_w_h > 0 && this.fields.unit.length > 1) {
                    this.eff_data.summary.mtd_avg_w_h = parseFloat(this.eff_data.summary.mtd_avg_w_h/this.fields.unit.length).toFixed(2);
                }
                
                this.efficiencyLineChart();
            }
        },
        efficiencyLineChart() {

            const effiChartContainer = this.$refs.EfficiencyLineChart;
            if (!effiChartContainer) return;

            const chart = echarts.init(effiChartContainer);

            this.eff_data.date_wise_summary = {};

            Object.keys(this.eff_data.date_wise_data).forEach(date => {
                if (!this.eff_data.date_wise_summary[date]) {
                    this.eff_data.date_wise_summary[date] = {
                        plan_eff: 0,
                        actual_eff: 0,
                    };
                }

                this.fields.unit.forEach(unit => {
                    const unitData = this.eff_data.date_wise_data[date][unit] || {};
                    this.eff_data.date_wise_summary[date].plan_eff += unitData.plan_eff || 0;
                    this.eff_data.date_wise_summary[date].actual_eff += unitData.actual_eff || 0;
                });

                const unitCount = this.fields.unit.length;
                if (unitCount > 0) {
                    this.eff_data.date_wise_summary[date].plan_eff = parseFloat(
                        (this.eff_data.date_wise_summary[date].plan_eff / unitCount).toFixed(2)
                    );
                    this.eff_data.date_wise_summary[date].actual_eff = parseFloat(
                        (this.eff_data.date_wise_summary[date].actual_eff / unitCount).toFixed(2)
                    );
                }
            });

            const labels = Object.keys(this.eff_data.date_wise_summary).sort();

            const actualData = labels.map(date => this.eff_data.date_wise_summary[date].actual_eff);
            const planData = labels.map(date => this.eff_data.date_wise_summary[date].plan_eff);
            
            const options = {
              tooltip: {
                trigger: 'axis',
                formatter: params => {
                  let tooltip = `${params[0].axisValue}<br/>`;
                  params.forEach(item => {
                    tooltip += `${item.marker} ${item.seriesName}: ${item.data}%<br/>`;
                  });
                  return tooltip;
                }
              },
              legend: {
                data: ['Actual Efficiency', 'Planned Efficiency']
              },
              grid: {
                left: '3%',
                right: '4%',
                bottom: '3%',
                containLabel: true
              },
              xAxis: {
                type: 'category',
                boundaryGap: false,
                data: labels,
                axisLabel: {
                  rotate: 60,
                  formatter: val => val.split('-')[2]
                }
              },
              yAxis: {
                type: 'value',
                name: 'Efficiency %',
                min: 0,
                max: 100
              },
              series: [
                {
                  name: 'Actual Efficiency',
                  type: 'line',
                  data: actualData,
                  smooth: true,
                  lineStyle: { color: '#4CAF50' },
                  markLine: {
                    silent: false,
                    symbol: 'none',
                    data: [
                      {
                        yAxis: 80,
                        lineStyle: {
                          color: 'red',
                          type: 'dashed',
                          width: 2
                        },
                        label: {
                          formatter: 'Target 80%',
                          position: 'end',
                          color: 'red',
                          fontWeight: 'bold'
                        }
                      }
                    ]
                  }
                },
                {
                  name: 'Planned Efficiency',
                  type: 'line',
                  data: planData,
                  smooth: true,
                  lineStyle: { color: '#2196F3' }
                }
              ]
            };

            chart.setOption(options);
            this.effiChart = chart;

            window.addEventListener('resize', () => chart.resize());
        }
    },
};
</script>
<style scoped>
    .position-relative {
        position: relative !important;
    }
    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
        width: 100%;
        height: 100%;
        background: #ccc;
        opacity: .6;
    }
    .panel-body {
        padding: 5px 5px;
    }
    .panel-heading {
        padding: 5px 15px;
    }
    .bg-custom {
        background: #0796a6;
        padding-left:5px;
        padding-right:5px;
    }
    .top-search-month{
        width: 200px;
        position: absolute;
        right: 0px;
        margin: 0 auto;
        right: 25px;
        margin-top: -43px;
    }
    .bg-primary-subtle {
        background-color: #ceebee !important;
        color: #089bab;
    }
    .bg-warning-subtle {
        background-color: #fce1d1 !important;
        color: #765b1a !important;
    }
    .bg-danger-subtle {
        background-color: #fbdddd !important;
        color: #eb5757;
    }
    .bg-info-subtle {
        background-color: #9eeaf9 !important;
        color: #089bab;
    }
    .bg-success-subtle {
        background-color: #20c997 !important;
        color: #089bab;
    }
    .bg-dark-subtle {
        background-color: #4dd2e1 !important;
        color: #fff;
    }
    .bg-light-subtle {
        background-color: #70afee !important;
        color: #fff;
    }
    .bg-dark1{
        background-color: #089bab !important;
    }
    .bg-light1 {
        background-color: #05519d !important;
    }
    .card-body {
        padding: 1rem;
    }
    .card-icon i{
        font-size: 40px;
        padding: 7px;
    }
    
    .bg-custom1 {
        padding-left:5px;
        padding-right:5px;
        vertical-align: middle;
        text-align: center;
    }
    @media (max-width: 479px) {
        .right-modal-width {
            width: 93% !important;
        }
        .top-search-month {
            width: 150px;
            position: absolute;
            right: 0px;
            margin: 0 auto;
            right: 2px;
            margin-top: 5.7px;
            z-index: 1;
        }
    }
    .breadcrumb {
        padding: 0.2rem 0.7rem;
        margin-bottom: 0px;

    }
   .breadcrumb>li+li:before {
      display: none;
    }
    .nav-year {
        border-radius: 5px;
        width: 60px;
        text-align: center;
    }
    .table-head-menu {
        font-size: 16px;
        padding: 5px;
    }
    .panel {
        border-radius: 7px;
    }
    .table-indigo {
        /*background-color: #b792ff;*/
        background-color: #bfa8ea;
        color: #fff;
        border: 1px solid #b188ff !important;
    }
    .middle-tr td {
        padding-top: 5px;
        padding-bottom: 5px;
    }
    .eff_section {
        position: relative
    }
    .nav-year-active {
        background: #0db5c8;
        background: -moz-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -webkit-gradient(left top,right top,color-stop(0,#0db5c8),color-stop(100%,#089bab));
        background: -webkit-linear-gradient(left, #0db5c8 0, #089bab 100%);
        background: -o-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: -ms-linear-gradient(left,#0db5c8 0,#089bab 100%);
        background: linear-gradient(to right, #0db5c8 0, #089bab 100%) !important;
        color: #fff !important;
    }
    .nav-year-all:hover {
        background: unset !important;
        color: unset !important;
    }
</style>

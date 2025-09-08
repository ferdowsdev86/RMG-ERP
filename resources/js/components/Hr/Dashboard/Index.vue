<template>
    <div class="container-fluid panel py-2">

        <div class="row mb-4">
            <div class="col-md-4 col-sm-12 col-xs-12 d-flex">
                <h4 class="font-weight-bold">OT Analysis Dashboard </h4>

                
            </div>
            <div class="col-md-8 col-sm-12 col-xs-12 text-right font-weight-bold d-flex justify-content-end">
                <div class="d-flex" style="align-items: center;">
                    <div class="form-check" v-for="(unit,i) in units" :key="i">
                        <input class="form-check-input" type="radio" name="exampleRadios" :id="`unit_${i}`" v-model="fields.unit_id" :value="unit.hr_unit_id" @change="fetchCombineData()">
                        <label class="form-check-label mr-3" :for="`unit_${i}`"><b style="font-size: 15px;">{{ unit.hr_unit_short_name }}</b></label>
                    </div>
                </div>
                <input type="date" class="form-control" v-model="fields.dailyDate" @change="fetchCombineData()" style="width: 120px;" />
                 <button @click="fetchCombineData()" type="button" class="btn btn-sm btn-outline-success ml-3" title="Refresh"><i class="fa fa-repeat"></i></button>
            </div>
        </div>

        <div class="row" v-if="loader">
            <div class="col">
                <div class="panel">
                    <div class="panel-body pt-5">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 px-1" v-else>
            <template v-if="Object.keys(dashboard).length">
                <div class="metric-container">
                    <div class="card pb-0 bg-white">
                        <div class="form-group has-float-label mb-0">
                            <div class="grid-row-2">
                                <div class=" card-box pb-0">
                                    <div class="highlight border"><span>{{ numberFormat(dashboard.month_plan_ot_hrs) ?? 0 }}</span></div>
                                    <div class="fs-10 font-weight-bold">Plan OT Hrs (Month)</div>
                                </div>
                                <div class=" card-box pb-0">
                                    <div class="highlight border"><span>{{ numberFormat(dashboard.month_plan_ot_cost) ?? 0 }}</span></div>
                                    <div class="fs-10 font-weight-bold">Plan Cost BDT (Month)</div>
                                </div>
                            </div>
                            <label class="text-dark">Monthly Cost</label>
                        </div>
                    </div>

                    <div class="card pb-0 bg-white">
                        <div class="form-group has-float-label mb-0">
                            <div class="grid-row-3">
                                <div class=" card-box pb-0">
                                    <div class="highlight border"><span>{{ numberFormat(dashboard.total.plan_cost) ?? 0 }}</span></div>
                                    <div class="fs-10 font-weight-bold">Plan Cost BDT (Month)</div>
                                </div>
                                <div class=" card-box pb-0">
                                    <div class="highlight border"><span>{{ numberFormat(dashboard.total.actual_cost) ?? 0 }}</span></div>
                                    <div class="fs-10 font-weight-bold">Actual Cost BDT (Month)</div>
                                </div>
                                <div class=" card-box pb-0">
                                    <div class="highlight border text-danger"><span>{{ numberFormat(dashboard.total.variance_cost) ?? 0 }}</span></div>
                                    <div class="fs-10 font-weight-bold">Variance BDT (+/-) (Month)</div>
                                </div>
                            </div>
                            <label class="text-dark">Cost MTD</label>
                        </div>
                    </div>

                    <div class="card pb-0 bg-white">
                        <div class="form-group has-float-label mb-0">
                            <div class="grid-row-4">
                                <div class=" card-box pb-0">
                                    <div class="highlight border"><span>{{ numberFormat(dashboard.total.plan_hrs) ?? 0 }}</span></div>
                                    <div class="fs-10 font-weight-bold">Plan OT Hrs (Month)</div>
                                </div>
                                <div class=" card-box pb-0">
                                    <div class="highlight border"><span>{{ numberFormat(dashboard.total.actual_ot) ?? 0 }}</span></div>
                                    <div class="fs-10 font-weight-bold">Achieve OT Hrs (Month)</div>
                                </div>
                                <div class=" card-box pb-0">
                                    <div class="highlight border text-danger"><span>{{ numberFormat(dashboard.total.variance_hrs) ?? 0 }}</span></div>
                                    <div class="fs-10 font-weight-bold">Variance Hrs (+/-) (Month)</div>
                                </div>
                                <div class=" card-box pb-0">
                                    <div class="highlight border"><span>{{ dashboard.avg_ot ?? 0 }}</span></div>
                                    <div class="fs-10 font-weight-bold">Today Avg OT Hrs</div>
                                </div>
                            </div>
                            <label class="text-dark">Hrs MTD</label>
                        </div>
                    </div>
                </div>
                <div class="metric-container pt-3">
                    <div class="card border" style="width: 24%;">
                        <div class="card-header bg-white text-center">
                            <h5 class="font-weight-bold">Daily OT Status {{ dateFormat(fields.dailyDate,'DD-MMM-YYYY') }}</h5>
                        </div>
                        <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                            <div ref="dayOTChart" style="width: 100%; height: 170px;"></div>
                        </div>
                    </div>
                    <div class="card border" style="width: 24%;">
                        <div class="card-header bg-white text-center">
                            <h5 class="font-weight-bold">Monthly OT Status {{ dateFormat(fields.dailyDate,'MMM-YYYY') }} (MTD)</h5>
                        </div>
                        <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                            <div ref="monthOTChart" style="width: 100%; height: 170px;"></div>
                        </div>
                    </div>
                    <div class="card border" style="width: 24%;">
                        <div class="card-header bg-white text-center">
                            <h5 class="font-weight-bold">Monthly OT Status Avg. till now</h5>
                        </div>
                        <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                            <div ref="avgOTChart" style="width: 100%; height: 170px;"></div>
                        </div>
                    </div>
                    <div class="card border" style="width: 24%;">
                        <div class="card-header bg-white text-center">
                            <h5 class="font-weight-bold">Date wise avg. variance</h5>
                        </div>
                        <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                            <div ref="dailyAvgVarLineChart" style="width: 100%; height: 170px;"></div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 table-responsive mt-3 px-0">
                        <table class="table table-bordered table-sm cost-table" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th class="bg-primary text-white" colspan="9">Daily OT Status({{dateFormat(fields.dailyDate,'DD-MMM-YYYY')}})</th>
                                    <th style="width: 15px;border-top: 1px solid white;border-bottom: 1px solid white;"></th>
                                    <th class="bg-primary text-white" colspan="7">Monthly OT status ({{dateFormat(fields.dailyDate,'MMM-YYYY')}}) (MTD)</th>
                                    <th style="width: 15px;border-top: 1px solid white;border-bottom: 1px solid white;"></th>
                                    <th class="bg-primary text-white" colspan="4">Monthly OT Status Avg. Till Now</th>
                                </tr>

                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <th>Floor</th>
                                    <th>Manpower</th>
                                    <th>Day Plan</th>
                                    <!-- <th>Daily Approval</th> -->
                                    <th>Plan OT Hrs</th>
                                    <th>Plan Cost</th>
                                    <th>Actual Hrs</th>
                                    <th>Actual Cost</th>
                                    <th>Variance Hrs</th>
                                    <th>Variance Cost</th>
                                    <th style="width: 15px;border-top: 1px solid white;border-bottom: 1px solid white;"></th>
                                    <th>Budget Manpower</th>
                                    <th>Plan Hrs</th>
                                    <th>Plan Cost</th>
                                    <th>Actual OT</th>
                                    <th>Actual Cost</th>
                                    <th>Variance Hrs</th>
                                    <th>Variance Cost</th>
                                    <th style="width: 15px;border-top: 1px solid white;border-bottom: 1px solid white;"></th>
                                    <th>Total OT</th>
                                    <th>Plan Hrs</th>
                                    <th>Achieve Hrs</th>
                                    <th>Var(+/-)</th>
                                </tr>
                                <template v-if="dashboard.floor_data.length">
                                    <tr class="text-center" v-for="(floor,i) in dashboard.floor_data" :key="i">
                                        <td class="text-left">{{ floor.floor_name }}</td>
                                        <td>{{ floor.given_date_man_power }}</td>
                                        <td>{{ floor.given_date_day_plan }}</td>
                                        <!-- <td>{{ floor.given_date_day_approval }}</td> -->
                                        <td>{{ floor.given_date_plan_ot_hrs }}</td>
                                        <td>{{ floor.given_date_plan_cost }}</td>
                                        <td>{{ floor.given_date_actual_hrs }}</td>
                                        <td>{{ floor.given_date_actual_cost }}</td>
                                        <td>{{ floor.given_date_variance_hrs }}</td>
                                        <td>{{ floor.given_date_variance_cost }}</td>
                                        <td style="width: 15px;border-top: 1px solid white;border-bottom: 1px solid white;"></td>
                                        <td>{{ floor.budget_manpower }}</td>
                                        <td>{{ floor.plan_hrs }}</td>
                                        <td>{{ floor.plan_cost }}</td>
                                        <td>{{ floor.actual_ot }}</td>
                                        <td>{{ floor.actual_cost }}</td>
                                        <td>{{ floor.variance_hrs }}</td>
                                        <td>{{ floor.variance_cost }}</td>
                                        <td style="width: 15px;border-top: 1px solid white;border-bottom: 1px solid white;"></td>
                                        <td>{{ floor.actual_ot }}</td>
                                        <td>{{ floor.avg_plan_hrs }}</td>
                                        <td>{{ floor.avg_achieve_hrs }}</td>
                                        <td>{{ floor.avg_variance }}</td>
                                    </tr>
                                    <tr class="text-center">
                                        <td class="font-weight-bold">Total</td>
                                        <td class="font-weight-bold">{{ dashboard.total.given_date_man_power }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.given_date_day_plan }}</td>
                                        <!-- <td class="font-weight-bold">{{ dashboard.total.given_date_day_approval }}</td> -->
                                        <td class="font-weight-bold">{{ dashboard.total.given_date_plan_ot_hrs }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.given_date_plan_cost }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.given_date_actual_hrs }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.given_date_actual_cost }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.given_date_variance_hrs }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.given_date_variance_cost }}</td>
                                        <td class="font-weight-bold" style="width: 15px;border-top: 1px solid white;border-bottom: 1px solid white;"></td>
                                        <td class="font-weight-bold">{{ dashboard.total.budget_manpower }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.plan_hrs }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.plan_cost }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.actual_ot }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.actual_cost }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.variance_hrs }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.variance_cost }}</td>
                                        <td class="font-weight-bold" style="width: 15px;border-top: 1px solid white;border-bottom: 1px solid white;"></td>
                                        <td class="font-weight-bold">{{ dashboard.total.actual_ot }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.avg_plan_hrs }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.avg_achieve_hrs }}</td>
                                        <td class="font-weight-bold">{{ dashboard.total.avg_variance }}</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-4 table-responsive mt-3 px-0" style="max-height: 400px;overflow: scroll;">
                        <table class="table table-bordered table-sm cost-table" style="width: 100%;">
                            <thead>
                                <tr class="sticky-head">
                                    <th class="bg-primary text-white" colspan="5">Date wise OT ({{dateFormat(fields.dailyDate,'MMM-YYYY')}}) (MTD)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center sticky-head2">
                                    <th>Date</th>
                                    <th>OT Hrs</th>
                                    <th>OT Employee</th>
                                    <th>Average OT</th>
                                    <th>Variance</th>
                                </tr>
                                <template v-if="dashboard.date_wise_data.length">
                                    <tr v-for="(day,i) in dashboard.date_wise_data" :key="i"  class="text-center">
                                        <td>{{ day.date }}</td>
                                        <td>{{ day.ot_hrs }}</td>
                                        <td>{{ day.ot_emp }}</td>
                                        <td>{{ day.ot_avg }}</td>
                                        <td>{{ day.variance }}</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-8 table-responsive mt-3 px-3 d-flex">
                        <div class="w-100 d-flex">

                        
                        <div class="col-md-8 d-flex justify-content-center">
                            <table class="table table-bordered table-sm cost-table" style="width: auto;margin-right: 20px;">
                                <tbody>
                                    <tr>
                                        <th class="bg-primary text-white" colspan="3">Monthly Recruitment ({{dateFormat(fields.dailyDate,'MMM-YYYY')}}) (MTD)</th>
                                    </tr>
                                    <tr class="text-center sticky-head2">
                                        <th>Total</th>
                                        <th>Worker</th>
                                        <th>Staff</th>
                                    </tr>
                                    <template v-if="Object.keys(recruitment_data).length">
                                        <tr class="text-center">
                                            <td>{{ recruitment_data.mtd_total_recruits }}</td>
                                            <td>{{ recruitment_data.mtd_total_recruits_worker }}</td>
                                            <td>{{ recruitment_data.mtd_total_recruits_staff }}</td>
                                        </tr>
                                    </template>
                                    <tr><td colspan="3" style="height: 20px;border-left: 1px solid white;border-right: 1px solid white;"></td></tr>
                                    <tr>
                                        <th class="bg-primary text-white" colspan="3">Monthly Left/Resign ({{dateFormat(fields.dailyDate,'MMM-YYYY')}}) (MTD)</th>
                                    </tr>
                                    <tr class="text-center sticky-head2">
                                        <th>Total</th>
                                        <th>Worker</th>
                                        <th>Staff</th>
                                    </tr>
                                    <template v-if="Object.keys(recruitment_data).length">
                                        <tr class="text-center">
                                            <td>{{ recruitment_data.mtd_total_left_or_resign }}</td>
                                            <td>{{ recruitment_data.mtd_total_left_or_resign_worker }}</td>
                                            <td>{{ recruitment_data.mtd_total_left_or_resign_staff }}</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                            <table class="table table-bordered table-sm cost-table" style="width: auto;">
                                <tbody>
                                    <tr>
                                        <th class="bg-primary text-white" colspan="3">Quaterly Recruitment ({{dateFormat(recruitment_data.quaterly_from_date,'DD-MMM-YYYY')+' To '+dateFormat(recruitment_data.quaterly_to_date,'DD-MMM-YYYY')}})</th>
                                    </tr>
                                    <tr class="text-center sticky-head2">
                                        <th>Total</th>
                                        <th>Worker</th>
                                        <th>Staff</th>
                                    </tr>
                                    <template v-if="Object.keys(recruitment_data).length">
                                        <tr class="text-center">
                                            <td>{{ recruitment_data.qtd_total_recruits }}</td>
                                            <td>{{ recruitment_data.qtd_total_recruits_worker }}</td>
                                            <td>{{ recruitment_data.qtd_total_recruits_staff }}</td>
                                        </tr>
                                    </template>
                                    <tr><td colspan="3" style="height: 20px;border-left: 1px solid white;border-right: 1px solid white;"></td></tr>
                                    <tr>
                                        <th class="bg-primary text-white" colspan="3">Quaterly Left/Resign ({{dateFormat(recruitment_data.quaterly_from_date,'DD-MMM-YYYY')+' To '+dateFormat(recruitment_data.quaterly_to_date,'DD-MMM-YYYY')}})</th>
                                    </tr>
                                
                                    <tr class="text-center sticky-head2">
                                        <th>Total</th>
                                        <th>Worker</th>
                                        <th>Staff</th>
                                    </tr>
                                    <template v-if="Object.keys(recruitment_data).length">
                                        <tr class="text-center">
                                            <td>{{ recruitment_data.qtd_total_left_or_resign }}</td>
                                            <td>{{ recruitment_data.qtd_total_left_or_resign_worker }}</td>
                                            <td>{{ recruitment_data.qtd_total_left_or_resign_staff }}</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-4 px-0">
                        <table class="table table-bordered table-sm cost-table" style="width: 100%;">
                            <tbody>
                                <tr>
                                    <th class="bg-primary text-white" colspan="7">Active Employee ({{dateFormat(fields.dailyDate,'DD-MMM-YYYY')}})</th>
                                </tr>
                                <tr class="text-center">
                                    <th>Type</th>
                                    <th>Total</th>
                                    <th>Present</th>
                                    <th>Absent</th>
                                    <th>Leave</th>
                                    <th>Male</th>
                                    <th>Female</th>
                                </tr>
                                 <template v-if="Object.keys(active_emp_data).length">
                                    <tr class="text-center">
                                        <th>Worker</th>
                                        <td>{{ active_emp_data.worker_onroll }}</td>
                                        <td>{{ active_emp_data.worker_present }}</td>
                                        <td>{{ active_emp_data.worker_absent }}</td>
                                        <td>{{ active_emp_data.worker_leave }}</td>
                                        <td>{{ active_emp_data.worker_male }}</td>
                                        <td>{{ active_emp_data.worker_female }}</td>
                                    </tr>
                                    <tr class="text-center">
                                        <th>Staff</th>
                                        <td>{{ active_emp_data.staff_onroll }}</td>
                                        <td>{{ active_emp_data.staff_present }}</td>
                                        <td>{{ active_emp_data.staff_absent }}</td>
                                        <td>{{ active_emp_data.staff_leave }}</td>
                                        <td>{{ active_emp_data.staff_male }}</td>
                                        <td>{{ active_emp_data.staff_female }}</td>
                                    </tr>
                                    <tr class="text-center">
                                        <th>Total</th>
                                        <td>{{ active_emp_data.total_onroll }}</td>
                                        <td>{{ active_emp_data.total_present }}</td>
                                        <td>{{ active_emp_data.total_absent }}</td>
                                        <td>{{ active_emp_data.total_leave }}</td>
                                        <td>{{ active_emp_data.total_male }}</td>
                                        <td>{{ active_emp_data.total_female }}</td>
                                    </tr>
                                </template>
                                
                            </tbody>
                        </table>
                        </div>
                        </div>
                    </div>
                </div>
            </template>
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
    name:"HRDashboard",
    props:['units','default_unit'],
    data() {
        return {
            loader:false,
            current_date:null,
            fields:{
                unit_id:null,
                dailyDate:null
            },
            dashboard:{},
            dayChart: null,
            monthChart: null,
            avgChart: null,
            avgVarLineChart:null,
            dayOTChartData: [
                { name: 'Plan OT Hrs', value: 0 },
                { name: 'Actual Hrs', value: 0 },
                { name: 'Variance Hrs', value: 0 }
            ],
            monthOTChartData: [
                { name: 'Plan Hrs', value: 0 },
                { name: 'Actual OT', value: 0 },
                { name: 'Variance Hrs', value: 0 }
            ],
            avgOTChartData: [
                { name: 'Plan Hrs', value: 0 },
                { name: 'Achieve Hrs', value: 0 },
                { name: 'Var (+/-)', value: 0 }
            ],
            dailyAvgVarLineChartData:[],
            recruitment_data:{},
            active_emp_data:{},
        }
    },
    created() {
        this.fields.unit_id = this.default_unit;
        this.fields.dailyDate = moment().subtract(1, 'days').format('YYYY-MM-DD');
        this.current_date = moment().format('YYYY-MM-DD');
    },
    mounted() {
        this.fetchCombineData()

        // window.addEventListener("resize", this.resizeChart);
    },
    beforeDestroy() {
        // window.removeEventListener("resize", this.resizeChart);
        if (this.dayChart) {
            this.dayChart.dispose();
        }
        if (this.monthChart) {
            this.monthChart.dispose();
        }
        if (this.avgChart) {
            this.avgChart.dispose();
        }
    },
    methods: {
        fetchCombineData()
        {
            this.recruitmentData();
            this.activeEmployeeData();
            this.fetchAll();
        },
        async recruitmentData()
        {
            this.recruitment_data = [];
            await axios.get('/hr/dashboard-recruitment-data', {
                params: {
                    unit_id: this.fields.unit_id,
                    date: this.fields.dailyDate
                }
            })
            .then((response) => {
                this.recruitment_data = response.data;
            })
            .catch(error => {
                console.error('API error:', error);
            });
        },
        async activeEmployeeData()
        {
            this.active_emp_data = [];
            await axios.get('/hr/dashboard-active-employee-data', {
                params: {
                    unit_id: this.fields.unit_id,
                    date: this.fields.dailyDate
                }
            })
            .then((response) => {
                this.active_emp_data = response.data;
            })
            .catch(error => {
                console.error('API error:', error);
            });
        },
        async fetchAll(){
            this.loader = true;
            await axios.get('/hr/dashboard-data', {
                params: {
                    unit_id: this.fields.unit_id,
                    date: this.fields.dailyDate
                }
            })
            .then((response) => {
                this.loader = false;
                this.dashboard = response.data;
                this.dayOTChartData= [
                    { name: 'Plan OT Hrs', value: this.dashboard.total.given_date_plan_ot_hrs },
                    { name: 'Actual Hrs', value: this.dashboard.total.given_date_actual_hrs },
                    { name: 'Variance Hrs', value: this.dashboard.total.given_date_variance_hrs }
                ];
                this.monthOTChartData= [
                    { name: 'Plan Hrs', value: this.dashboard.total.plan_hrs },
                    { name: 'Actual OT', value: this.dashboard.total.actual_ot },
                    { name: 'Variance Hrs', value: this.dashboard.total.variance_hrs }
                ];
                this.avgOTChartData= [
                    { name: 'Plan Hrs', value: this.dashboard.total.avg_plan_hrs },
                    { name: 'Achieve Hrs', value: this.dashboard.total.avg_achieve_hrs },
                    { name: 'Var (+/-)', value: this.dashboard.total.avg_variance }
                ];
                setTimeout(() => {
                    this.dayOTChart();
                    this.monthOTChart();
                    this.avgOTChart();
                    this.dailyAvgVarLineChart()
                }, 1000);
            })
            .catch(error => {
                console.error('API error:', error);
            });
        },
        dateFormat(date,formatType)
        {
            return moment(date).format(formatType);
        },
        dayOTChart() {
            this.dayChart = echarts.init(this.$refs.dayOTChart);
            const option = {
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    }
                },
                grid: {
                    top:'1%',
                    left: '3%',
                    right: '10%',
                    bottom: '3%',
                    containLabel: true
                },
                xAxis: {
                    type: 'value',
                    boundaryGap: [0, 0.01],
                    splitLine: { show: false },
                    axisLabel: { show: false },
                    axisTick: { show: false },
                    axisLine: { show: false }
                },
                yAxis: {
                    type: 'category',
                    data: this.dayOTChartData.map(item => item.name),
                    splitLine: { show: false }
                },
                series: [
                    {
                        name: 'OT Hours',
                        type: 'bar',
                        data: this.dayOTChartData.map((item, index) => ({
                            value: item.value,
                            itemStyle: {
                                color: [ '#1f4e79', '#000',  '#c00000'][index] // Green, Blue, Red
                            },
                            label: {
                                formatter: this.numberFormat(item.value) // For label formatting
                            }
                        })),
                        barWidth: '30%',
                        barCategoryGap: '5%',
                        barGap: '0%',
                        label: {
                            show: true,
                            position: 'right'
                        }
                    }
                ]
            };
            this.dayChart.setOption(option);
        },
        monthOTChart() {
            this.monthChart = echarts.init(this.$refs.monthOTChart);
            const option = {
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    }
                },
                grid: {
                    top:'1%',
                    left: '3%',
                    right: '10%',
                    bottom: '3%',
                    containLabel: true
                },
                xAxis: {
                    type: 'value',
                    boundaryGap: [0, 0.01],
                    splitLine: { show: false },
                    axisLabel: { show: false },
                    axisTick: { show: false },
                    axisLine: { show: false }
                },
                yAxis: {
                    type: 'category',
                    data: this.monthOTChartData.map(item => item.name),
                    splitLine: { show: false }
                },
                series: [
                    {
                        name: 'OT Hours',
                        type: 'bar',
                        data: this.monthOTChartData.map((item, index) => ({
                            value: item.value,
                            itemStyle: {
                                color: [ '#1f4e79', '#000',  '#c00000'][index] // Green, Blue, Red
                            },
                            label: {
                                formatter: this.numberFormat(item.value) // For label formatting
                            }
                        })),
                        barWidth: '30%',
                        barCategoryGap: '5%',
                        barGap: '0%',
                        label: {
                            show: true,
                            position: 'right'
                        }
                    }
                ]
            };
            this.monthChart.setOption(option);
            this.monthChart.resize();
        },
        avgOTChart() {
            this.avgChart = echarts.init(this.$refs.avgOTChart);
            const option = {
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    }
                },
                grid: {
                    top:'1%',
                    left: '3%',
                    right: '10%',
                    bottom: '3%',
                    containLabel: true
                },
                xAxis: {
                    type: 'value',
                    boundaryGap: [0, 0.01],
                    splitLine: { show: false },
                    axisLabel: { show: false },
                    axisTick: { show: false },
                    axisLine: { show: false }
                },
                yAxis: {
                    type: 'category',
                    data: this.avgOTChartData.map(item => item.name),
                    splitLine: { show: false }
                },
                series: [
                    {
                        name: 'OT Hours',
                        type: 'bar',
                        data: this.avgOTChartData.map((item, index) => ({
                        value: item.value,
                        itemStyle: {
                            color: [ '#1f4e79', '#000',  '#c00000'][index]
                        }
                        })),
                        barWidth: '30%',
                        barCategoryGap: '5%',
                        barGap: '0%',
                        label: {
                            show: true,
                            position: 'right'
                        }
                    }
                ]
            };
            this.avgChart.setOption(option);
            this.avgChart.resize();
        },
        dailyAvgVarLineChart()
        {
            this.avgVarLineChart = echarts.init(this.$refs.dailyAvgVarLineChart);
            const option = {
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    }
                },
                grid: {
                    top:'1%',
                    left: '3%',
                    right: '10%',
                    bottom: '3%',
                    containLabel: true
                },
                xAxis: {
                    type: 'category',
                    splitLine: { show: false },
                    data: this.dashboard.date_wise_data.map(day => parseInt(moment(day.date).format('DD')))
                },
                yAxis: {
                    type: 'value',
                    splitLine: { show: false }
                },
                series: [
                    {
                        data: this.dashboard.date_wise_data.map(day => day.variance),
                        type: 'line'
                    }
                ]
            };
            this.avgVarLineChart.setOption(option);
            this.avgVarLineChart.resize();
        },
        numberFormat(value) {
            if (!value) return 0; // optional: handle null/undefined/0
            return new Intl.NumberFormat('en-IN', {
                style: 'decimal',
                maximumFractionDigits: 0
            }).format(value);
        }
        // resizeChart() {
        //     if (this.dayChart) {
        //         this.dayChart.resize();
        //     }
        //     if (this.monthChart) {
        //         this.monthChart.resize();
        //     }
        //     if (this.avgChart) {
        //         this.avgChart.resize();
        //     }
        // }

    },
}
</script>

<style scoped>
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: white;
}
.sticky-head2{
    position: sticky;
    top: 28px;
    z-index: 999;
    background: white;
}
.card-box {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 10px;
    margin-bottom: 10px;
    text-align: center;
}
.label { font-size: 10px; color: #6c757d; }
.table td, .table th { padding: 0.3rem; vertical-align: middle; }
.bg-red { background-color: #f8d7da; }
.bg-green { background-color: #d4edda; }


.metric-container {
    display: flex;
    /* flex-wrap: wrap; */
    gap: 10px;
    justify-content: flex-start;
}
.metric-container .card {
    flex: 1 1 auto;
    min-width: 0;
    max-width: 100%;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
}
.metric-container .card-box {
    padding: 5px !important;
    text-align: center;
}

.highlight {
    padding: 5px;
    margin-bottom: 5px;
    text-align: center;
    border-radius: 5px;
    box-sizing: border-box;
    text-decoration: none;
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.3);
    /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    background: linear-gradient(0deg, #ddd, #fff);
    transition: .5s; */
}
.highlight:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        }
.highlight span{
    font-size: 1.2rem;
    font-weight: bold;
    width: 100%;
    height:100%;
    display:block;
    /* background: linear-gradient(0deg, #fff, #ddd); */
    border-radius: 5px;
    line-height: calc(60px - 12px);
    transition: .5s;
}
.fs-10 {
    font-size: 0.8rem;
    color: #000;
    white-space: nowrap;
}
.text-danger {
    color: #dc3545;
}

.form-group.has-float-label label {
    position: absolute;
    top: -10px;
    left: 15px;
    background: #f8f9fa;
    padding: 0 5px;
    font-size: 0.9rem;
    font-weight: bold;
}
.row.border {
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
}
.text-dark{color: #000 !important;}
@media (max-width: 768px) {
    .card {
        flex: 1 1 100%; /* Full width on mobile */
    }
}
.cost-table tbody th,
.cost-table tbody td{font-size: 10px;white-space: nowraps;}

.grid-row-4 {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 4 equal-width columns */
  gap: 15px;
}
.grid-row-3 {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* 4 equal-width columns */
  gap: 15px;
}
.grid-row-2 {
  display: grid;
  grid-template-columns: repeat(2, 1fr); /* 4 equal-width columns */
  gap: 15px;
}
@media (max-width: 767px) {
  .grid-row-4,.grid-row-3,.grid-row-2 {
    grid-template-columns: repeat(1, 1fr); /* stack on small screens */
  }
}

</style>

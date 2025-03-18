<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="group_paln_ship">
                <div class="row">
                    <div class="col pr-0">
                        <div class="panel ">
                            <div class="panel-header justify-content-between">
                                <div class="header-title">
                                    <div class="row">
                                        <div class="col-7 pt-1">
                                            <h4 class="panel-title">
                                                Group Plan Vs Shipment
                                            </h4>
                                        </div>
                                        <div class="col-5 pt-0">
                                            <input type="month" class="form-control" v-model="fields.group_plan_month_year" @input="loadDataMonthly">
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="panel-body ">
                                <div class="row">
                                    <div class="col-4">
                                       <!--  <h4 style="font-family: system-ui;">3,897 <span class="text-success font-size-14 ms-3 me-3"><i class="fa fa-arrow-up me-2"></i> +3.3%</span>
                                        </h4> -->
                                    </div>
                                    <!-- <div class="col-8 pl-0">
                                        <div class="progress mt-1">
                                            <div class="progress-bar bg-primary" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width:40%">
                                            </div>
                                            
                                            <div class="progress-bar bg-success" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width:20%">
                                            </div>
                                            <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width:40%">
                                            </div>
                                        </div>
                                    </div> -->
                                </div>
                                <div class="table-responsive mt-1">
                                    <table class="table mb-0 table-borderless" style="width: 100%; height: 150px;">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="profile-avatar status-away mt-4">
                                                    </div>
                                                </td>
                                                <td>
                                                    <h4>PLAN</h4>
                                                </td>
                                                <td><span class="text-muted">{{ result.total_plan }}</span></td>
                                                <td>100%</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="profile-avatar status-online mt-4">
                                                    </div>
                                                </td>
                                                <td>
                                                    <h4>SEWING</h4>
                                                </td>
                                                <td><span class="text-muted">{{ result.total_achieve }}</span></td>
                                                <td>{{ parseInt((result.total_achieve / result.total_plan) * 100) }} %</td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="profile-avatar status-primary mt-4">
                                                    </div>
                                                </td>
                                                <td>
                                                    <h4>SHIPMENT</h4>
                                                </td>
                                                <td><span class="text-muted">{{ result.total_ship }}</span></td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col p-0 pl-2 pr-2">
                        <div class="group_chart">
                            <div ref="group_plan_chart" style="width: 100%; height: 220px;"></div>
                        </div>
                    </div>
                    <div class="col pl-0 pt-1">
                        <div class="panel ">
                            <div class="panel-heading">
                                <h4>Efficiency - Month of {{ fields.group_plan_month_year }} </h4>
                            </div>
                            <div class="panel-body pt-1 pb-3">
                                <div v-if="!result_eff.loading" class="patient-steps">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="col-md-6">
                                            <div class="data-block">
                                                <h5>MBM - {{ result_eff.data.unit_wise_eff[1] || 0 }} %</h5>
                                            </div>
                                            <div class="data-block mt-1">
                                                <h5>CEIL - {{ result_eff.data.unit_wise_eff[2] || 0 }} %</h5>
                                            </div>
                                            <div class="data-block mt-1">
                                                <h5>AQL - {{ result_eff.data.unit_wise_eff[3] || 0 }} %</h5>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="progress-round patient-progress mx-auto" :data-value="(result_eff.data.avg_eff || 0)">
                                                <span class="progress-left">
                                                    <span class="progress-bar border-secondary" style="transform: rotate(108deg);"></span>
                                                </span>
                                                <span class="progress-right">
                                                    <span class="progress-bar border-success"></span>
                                                </span>
                                                <div class="progress-value w-100 h-100 rounded-circle d-flex align-items-center justify-content-center text-center">
                                                    <div class="h4 mb-0">{{ result_eff.data.avg_eff || 0 }}%<br> <span class="font-size-14">AVG</span></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <ul class="patient-role list-inline d-flex align-items-center justify-content-between p-0 mt-1 mb-0">
                                        <li class="text-start">
                                            <h6 class="text-primary">MBM</h6>
                                            <div class="progress-bar-linear  w-100">
                                                <div class="progress bg-primary-subtle shadow-none w-100" style="height: 6px">
                                                    <span class="progress-bar bg-primary" data-toggle="progress-bar" role="progressbar" :aria-valuenow="(result_eff.data.unit_wise_eff[1] || 0)" aria-valuemin="0" aria-valuemax="0" :style="'width: '+(result_eff.data.unit_wise_eff[1] || 0)+'%; transition: width 2s;'"></span>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="text-start">
                                            <h6 class="text-primary">CEIL</h6>
                                            <div class="progress bg-info-subtle shadow-none w-100" style="height: 6px">
                                               <span class="progress-bar bg-primary" data-toggle="progress-bar" role="progressbar" :aria-valuenow="(result_eff.data.unit_wise_eff[2] || 0)" aria-valuemin="0" aria-valuemax="0" :style="'width: '+(result_eff.data.unit_wise_eff[2] || 0)+'%; transition: width 2s;'"></span>
                                            </div>
                                        </li>
                                        <li class="text-start">
                                            <h6 class="text-primary">AQL</h6>
                                            <div class="progress bg-info-subtle shadow-none w-100" style="height: 6px">
                                                <span class="progress-bar bg-primary" data-toggle="progress-bar" role="progressbar" :aria-valuenow="(result_eff.data.unit_wise_eff[3] || 0)" aria-valuemin="0" aria-valuemax="0" :style="'width: '+(result_eff.data.unit_wise_eff[3] || 0)+'%; transition: width 2s;'"></span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="unit_plan_ship">
                <div class="row">
                    <div class="col p-2">
                        <div class="unit_chart">
                            <div class="panel ">
                                <div class="panel-heading">
                                    <h4>MBM Plan Vs Shipment - Month of {{ fields.group_plan_month_year }}</h4>
                                </div>
                                <div class="panel-body pt-1 pb-3 pl-0 pr-0">
                                    <div ref="mbm_plan_chart" style="width: 100%; height: 220px;"></div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col p-2">
                        <div class="unit_chart">
                            <div class="panel ">
                                <div class="panel-heading">
                                    <h4>CEIL Plan Vs Shipment - Month of {{ fields.group_plan_month_year }}</h4>
                                </div>
                                <div class="panel-body pt-1 pb-3 pl-0 pr-0">
                                    <div ref="ceil_plan_chart" style="width: 100%; height: 220px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col p-2">
                        <div class="unit_chart">
                            <div class="panel ">
                                <div class="panel-heading">
                                    <h4>AQL Plan Vs Shipment - Month of {{ fields.group_plan_month_year }}</h4>
                                </div>
                                <div class="panel-body pt-1 pb-3 pl-0 pr-0">
                                    <div ref="aql_plan_chart" style="width: 100%; height: 220px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="unit_last_plan">
                <div class="panel">
                    <div class="panel-heading">
                        <h4>Plan Vs Achievement Vs Shipment (4 Months) </h4>
                    </div>
                    <div class="panel-body">
                        <div ref="barChart" style="width: 100%; height: 257px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import moment from 'moment'
import * as echarts from 'echarts';
import { BarChart } from 'echarts/charts';
echarts.use([BarChart]);
export default {
    name: "PlanVsShipmentReport",
    data() {
        return {
            url: window.location.origin,
            loading: false,
            attributes:[],
            pageLoader: false,
            lastShipLoading: false,
            result:{},
            colorPlan: '#ffa500',
            colorTarget: '#2e90eb',
            colorAchieved: '#21a547',
            last_plan_ship:[],
            result_eff:{
                loading: true,
                data:{}
            },
            fields: {
                group_plan_month_year: '',
                unit_plan_month_year: '',
                from_month_year: '',
                to_month_year: '',
            },
        };
    },
    created() {
        var now = moment(new Date());
        this.fields.group_plan_month_year = moment(now).format('YYYY-MM');
        this.fields.from_month_year = moment(now).subtract(4, 'months').format('YYYY-MM-DD');
        this.fields.to_month_year = moment(now).format('YYYY-MM-DD');
    },
    computed:{
        // 
    },
    methods: {
        async loadPlanShip(){
            this.pageLoader = true;
            await axios.get(this.url+'/production/plan-vs-shipment-data', {
                params: {
                    plan_month_year: this.fields.group_plan_month_year
                }
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.result = response.data.values;
                    this.pageLoader = false;
                    this.$nextTick(() => {
                        this.groupChart();
                        this.mbmChart();
                        this.ceilChart();
                        this.aqlChart();
                    });
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                $('.app-loader').hide(); 
            })
        },
        async loadEfficiencyData(){
            this.result_eff.loading = true;
            await axios.get(this.url+'/production/monthly-archive-efficiency-data', {
                params: {
                    month_year: this.fields.group_plan_month_year
                }
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.result_eff.data = response.data.values;
                    this.result_eff.loading = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                $('.app-loader').hide(); 
            })
        },
        async lastLoadPlanShip(){
            this.lastShipLoading = true;
            await axios.get(this.url+'/production/plan-vs-shipment-range-data', {
                params: {
                    from_month_year: this.fields.from_month_year,
                    to_month_year: this.fields.to_month_year
                }
            })
            .then(response => {
                if(response.data.type === 'success'){
                    this.last_plan_ship = response.data.values;
                    this.lastShipLoading = false;
                    this.barChart();
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                // $('.app-loader').hide(); 
            })
        },
        
        groupChart() {
            if (!this.$refs.group_plan_chart) {
                console.error("Chart container ref is missing.");
                return;
            }
            const chart = echarts.init(this.$refs.group_plan_chart);
            const option = {
                backgroundColor: '#FFF', // White theme
                title: {
                    text: '',
                    left: 'center',
                    textStyle: { color: '#000', fontSize: 18, fontWeight: 'bold' },
                },
                tooltip: { trigger: 'item' },
                // legend: {
                //     orient: 'horizontal',
                //     left: 'center',
                //     bottom: '0px',
                //     textStyle: { 
                //         color: '#000',
                //         overflow: 'break',
                //         width: 90
                //     },
                //     formatter: function (name) {  
                //       const item = option.series[0].data.find(d => d.name === name);
                //       return `${name}: ${item.value}`;  // Format as "Label: Value"
                //     }
                // },
                series: [
                  {
                    type: 'pie',
                    radius: ['40%', '78%'],
                    center: ['50%', '42%'],
                    data: [
                        { value: this.result.total_plan, name: 'Plan', itemStyle: { color: '#fc9e5b' } },
                        { value: this.result.total_achieve, name: 'Sewing', itemStyle: { color: '#31c02c' } },
                        { value: this.result.total_ship, name: 'Shipment', itemStyle: { color: '#089bab' } },
                    ],
                    label: {
                      show: true,
                      color: '#000',
                      formatter: '{b}: {c}',
                    },
                    emphasis: {
                      itemStyle: {
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)',
                      },
                    },
                  },
                ],
            };
            chart.setOption(option);
            // 
            // const self = this;
            // chart.on('click', function (params) {
            //     if (params.seriesType === 'pie') {
            //         self.onChangeSearch(params.name);
            //     }
            // });
        },
        mbmChart() {
            const chart = echarts.init(this.$refs.mbm_plan_chart);
            const option = {
                backgroundColor: '#FFF', // White theme
                title: {
                    text: '',
                    left: 'center',
                    textStyle: { color: '#000', fontSize: 18, fontWeight: 'bold' },
                },
                tooltip: { trigger: 'item' },
                legend: {
                    orient: 'horizontal',
                    left: 'center',
                    bottom: '0px',
                    textStyle: { 
                        color: '#000',
                        overflow: 'break',
                        width: 90
                    },
                    formatter: function (name) {  
                      const item = option.series[0].data.find(d => d.name === name);
                      return `${name}: ${item.value}`;  // Format as "Label: Value"
                    }
                },
                series: [
                  {
                    type: 'pie',
                    radius: ['40%', '78%'],
                    center: ['50%', '42%'],
                    data: [
                        { value: this.result.unit_wise_plan[1].plan, name: 'Plan', itemStyle: { color: '#fc9e5b' } },
                        { value: this.result.unit_wise_achieve[1].achievement, name: 'Sewing', itemStyle: { color: '#31c02c' } },
                        { value: this.result.unit_wise_ship[1].shipment, name: 'Shipment', itemStyle: { color: '#089bab' } },
                    ],
                    label: {
                      show: true,
                      color: '#000',
                      formatter: '{b}: {c}',
                    },
                    emphasis: {
                      itemStyle: {
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)',
                      },
                    },
                  },
                ],
            };
            chart.setOption(option);
            // 
            // const self = this;
            // chart.on('click', function (params) {
            //     if (params.seriesType === 'pie') {
            //         self.onChangeSearch(params.name);
            //     }
            // });
        },
        ceilChart() {
            const chart = echarts.init(this.$refs.ceil_plan_chart);
            const option = {
                backgroundColor: '#FFF', // White theme
                title: {
                    text: '',
                    left: 'center',
                    textStyle: { color: '#000', fontSize: 18, fontWeight: 'bold' },
                },
                tooltip: { trigger: 'item' },
                legend: {
                    orient: 'horizontal',
                    left: 'center',
                    bottom: '0px',
                    textStyle: { 
                        color: '#000',
                        overflow: 'break',
                        width: 90
                    },
                    formatter: function (name) {  
                      const item = option.series[0].data.find(d => d.name === name);
                      return `${name}: ${item.value}`;  // Format as "Label: Value"
                    }
                },
                series: [
                  {
                    type: 'pie',
                    radius: ['40%', '78%'],
                    center: ['50%', '42%'],
                    data: [
                        { value: this.result.unit_wise_plan[2].plan, name: 'Plan', itemStyle: { color: '#fc9e5b' } },
                        { value: this.result.unit_wise_achieve[2].achievement, name: 'Sewing', itemStyle: { color: '#31c02c' } },
                        { value: this.result.unit_wise_ship[2].shipment, name: 'Shipment', itemStyle: { color: '#089bab' } },
                    ],
                    label: {
                      show: true,
                      color: '#000',
                      formatter: '{b}: {c}',
                    },
                    emphasis: {
                      itemStyle: {
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)',
                      },
                    },
                  },
                ],
            };
            chart.setOption(option);
            // 
            // const self = this;
            // chart.on('click', function (params) {
            //     if (params.seriesType === 'pie') {
            //         self.onChangeSearch(params.name);
            //     }
            // });
        },
        aqlChart() {
            const chart = echarts.init(this.$refs.aql_plan_chart);
            const option = {
                backgroundColor: '#FFF', // White theme
                title: {
                    text: '',
                    left: 'center',
                    textStyle: { color: '#000', fontSize: 18, fontWeight: 'bold' },
                },
                tooltip: { trigger: 'item' },
                legend: {
                    orient: 'horizontal',
                    left: 'center',
                    bottom: '0px',
                    textStyle: { 
                        color: '#000',
                        overflow: 'break',
                        width: 90
                    },
                    formatter: function (name) {  
                      const item = option.series[0].data.find(d => d.name === name);
                      return `${name}: ${item.value}`;  // Format as "Label: Value"
                    }
                },
                series: [
                  {
                    type: 'pie',
                    radius: ['40%', '78%'],
                    center: ['50%', '42%'],
                    data: [
                        { value: this.result.unit_wise_plan[3].plan, name: 'Plan', itemStyle: { color: '#fc9e5b' } },
                        { value: this.result.unit_wise_achieve[3].achievement, name: 'Sewing', itemStyle: { color: '#31c02c' } },
                        { value: this.result.unit_wise_ship[3].shipment, name: 'Shipment', itemStyle: { color: '#089bab' } },
                    ],
                    label: {
                      show: true,
                      color: '#000',
                      formatter: '{b}: {c}',
                    },
                    emphasis: {
                      itemStyle: {
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)',
                      },
                    },
                  },
                ],
            };
            chart.setOption(option);
            // 
            // const self = this;
            // chart.on('click', function (params) {
            //     if (params.seriesType === 'pie') {
            //         self.onChangeSearch(params.name);
            //     }
            // });
        },
        barChart() {
            const chartContainer = this.$refs.barChart;
            const chart = echarts.init(chartContainer);
            const options = {
                
                grid: {
                    
                    bottom: '30%',
                    top: '20%',
                },
                xAxis: {
                    type: 'category',
                    data: this.last_plan_ship.map(item => item.year_month),
                    axisLabel: {
                        interval: 0,
                        rotate: 0,
                    },
                },
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        interval: 0,
                        formatter: function (value) {
                            return '';
                        }
                    }
                },
                legend: {
                    top: 'bottom',
                    data: ['Plan', 'Achieved', 'Shipment'],
                },
                series: [
                    {
                        name: 'Plan',
                        type: 'bar',
                        data: this.last_plan_ship.map(item => item.plan),
                        itemStyle: {
                            color: this.colorPlan,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                            color: this.colorPlan,
                        },
                    },
                    {
                        name: 'Achieved',
                        type: 'bar',
                        data: this.last_plan_ship.map(item => item.achieve),
                        itemStyle: {
                            color: this.colorTarget,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                            color: this.colorTarget,
                        },
                    },
                    {
                        name: 'Shipment',
                        type: 'bar',
                        data: this.last_plan_ship.map(item => item.ship),
                        itemStyle: {
                            color: this.colorAchieved,
                        },
                        label: {
                            show: true,
                            position: 'top',
                            rotate: 90,
                            align: 'top',
                            offset: [0, 8],
                            color: this.colorAchieved,
                        },
                    },
                ],
                media: [
                    {
                        query: {
                            maxWidth: 500, // Mobile screen size
                        },
                        option: {
                            xAxis: {
                                axisLabel: {
                                    rotate: 45, // Rotate labels on mobile
                                    fontSize: 10, // Adjust font size for smaller screens
                                },
                            },
                            series: [
                                {
                                    label: {
                                        fontSize: 8, // Adjust label font size
                                        offset: [0, 4],
                                    },
                                },
                                {
                                    label: {
                                        fontSize: 8, // Adjust label font size
                                        offset: [0, 4],
                                    },
                                },
                                {
                                    label: {
                                        fontSize: 8, // Adjust label font size
                                        offset: [0, 4],
                                    },
                                },
                            ],
                        },
                    },
                ],
            };
            // chart.off('click').on('click', params => {
            //     this.secondLoading = true;
            //     const clickedDate = this.last_plan_ship[params.dataIndex].date;
            //     this.getSummaryData(clickedDate, params.seriesName, 'production');
            // });
            chart.setOption(options);
        },
        loadDataMonthly(){
            const now = new Date(this.fields.group_plan_month_year);
            this.fields.from_month_year = moment(now).subtract(4, 'months').format('YYYY-MM-DD');
            this.fields.to_month_year = moment(now).format('YYYY-MM-DD');
            this.loadPlanShip();
            this.loadEfficiencyData();
            this.lastLoadPlanShip();
        }
    },
    mounted() {
        this.loadPlanShip();
        this.loadEfficiencyData();
        this.lastLoadPlanShip();
    },
};
</script>
<style scoped>
    .profile-avatar {
        position: relative;
    }
    .profile-avatar.status-online:before {
        background-color: #0abb78;
    }
    .profile-avatar:before {
        content: "";
        position: absolute;
        -webkit-border-radius: 100%;
        border-radius: 100%;
        z-index: 1;
        border: 2px solid #fff;
        background-color: #374948;
        height: 16px;
        width: 16px;
        right: 0;
        bottom: 3px;
    }
    .panel-header {
        border-bottom: 1px solid #ccc;
    }
    .panel-header h2, .h2 {
        font-size: 1.375rem;
    }
    .progress {
        height: 1rem;
        border-radius: 15px;
    }
    .table-borderless>:not(caption)>*>* {
        padding: .5rem .5rem !important;
    }
    .profile-avatar {
        position: relative;
    }
    .profile-avatar.status-away:before {
        background-color: #ffb820;
    }
    .profile-avatar.status-primary:before {
        background-color: #089bab;
    }
</style>

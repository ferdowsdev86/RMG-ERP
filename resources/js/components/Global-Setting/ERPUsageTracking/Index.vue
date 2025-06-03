<template>
    <div class="container-fluid px-0">
        <div class="panel panel-info">
            <div class="panel-body px-0 pt-0">
                <template v-if="loader">
                    <div class="row">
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
                </template>
                <template v-else>
                    <div class="row mx-2">
                        <div class="col-md-12 pb-0 border-bottom">
                            <div class="row">
                                <div class="col-md-10 pb-0">
                                    <h4 class="text-primary font-weight-bold">ERP Usage Tracking</h4>
                                </div>
                                <div class="col-md-2 pb-0">
                                    <div class="form-group has-float-label">
                                        <input type="month" v-model="month" id="month" @change="getFromDate" class="form-control border-0">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="card border">
                                        <div class="card-header bg-white text-center">
                                            <h5 class="font-weight-bold">ERP Usage Breakdown</h5>
                                        </div>
                                        <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                            <div ref="usageBreakdownPieChart" style="width: 100%; height: 230px;"></div>
                                        </div>
                                        <div class="col-md-12">
                                            <table class="table table-borderless table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Module</th>
                                                        <th class="text-center">Core</th>
                                                        <th class="text-center">Advance</th>
                                                        <th class="text-center">Unused</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr><td colspan="4" style="height: 2px;border-top: 2px solid #dee2e6 !important;"></td></tr>
                                                    <tr v-for="(item,i) in dashboardData.modules" :key="i">
                                                        <td :style="{borderLeft:'4px solid '+item.bg,borderBottom:'5px solid white',borderTop:'5px solid white', }"><b style="cursor: pointer;" @click="moduleShow(item,i)">{{ i.toUpperCase() }}</b></td>
                                                        <td class="text-center" :style="{borderTop:'5px solid white',borderBottom:'5px solid white',width:'100px'}">
                                                            <div class="progress-bar-wrapper">
                                                                <div class="progress-label text-white">{{ (parseFloat(item.total_core_operation) > 0 && parseFloat(item.total_operation) > 0 ? (((parseFloat(item.total_core_operation)-parseFloat(item.total_unused_operation)) / parseFloat(item.total_operation))*100).toFixed(2) : 0) }}%</div>
                                                                <div class="progress-bar" :style="{ width: (parseFloat(item.total_core_operation) > 0 && parseFloat(item.total_operation) > 0 ? (((parseFloat(item.total_core_operation)-parseFloat(item.total_unused_operation)) / parseFloat(item.total_operation))*100).toFixed(2) : 0) + '%',backgroundColor: '#5470c6' }"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" :style="{borderTop:'5px solid white',borderBottom:'5px solid white',width:'100px'}">
                                                            <div class="progress-bar-wrapper">
                                                                <div class="progress-label">{{ (parseFloat(item.total_advance_operation) > 0 && parseFloat(item.total_operation) > 0 ? ((parseFloat(item.total_advance_operation) / parseFloat(item.total_operation))*100).toFixed(2) : 0) }}%</div>
                                                                <div class="progress-bar" :style="{ width: (parseFloat(item.total_advance_operation) > 0 && parseFloat(item.total_operation) > 0 ? ((parseFloat(item.total_advance_operation) / parseFloat(item.total_operation))*100).toFixed(2) : 0) + '%',backgroundColor: '#91cc75' }"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" :style="{borderTop:'5px solid white',borderBottom:'5px solid white',width:'100px'}">
                                                            <div class="progress-bar-wrapper">
                                                                <div class="progress-label">{{ (parseFloat(item.total_unused_operation) > 0 && parseFloat(item.total_operation) > 0 ? ((parseFloat(item.total_unused_operation) / parseFloat(item.total_operation))*100).toFixed(2) : 0) }}%</div>
                                                                <div class="progress-bar" :style="{ width: (parseFloat(item.total_unused_operation) > 0 && parseFloat(item.total_operation) > 0 ? ((parseFloat(item.total_unused_operation) / parseFloat(item.total_operation))*100).toFixed(2) : 0) + '%',backgroundColor: '#ee6666' }"></div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-7">
                                    <div class="card border">
                                        <div class="card-header bg-white text-center">
                                            <h5 class="font-weight-bold">Module Wise Usage</h5>
                                        </div>
                                        <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                            <div ref="moduleWiseUsagePieChart" style="width: 100%; height: 230px;"></div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="row">
                                                <template v-for="(item,i) in dashboardData.modules">
                                                    <div class="col-xl-3 col-md-3 col-sm-12 col-12" style="cursor: pointer;" :key="i" @click="operationModal = true; module_name = i; module_data = item;">
                                                        <div class="card shadow border-0">
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-auto pr-0 pb-0">
                                                                        <div class="icon icon-shape text-lg rounded-circle">
                                                                            <img :src="`${image_src}/assets/images/modules-icon/${i}.png`" :alt="`${i}`" style="width:100%;">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col text-right pl-0 pb-0">
                                                                        <span class="font-weight-bold text-muted text-sm d-block mb-2 text-uppercase">{{ i }}</span>
                                                                    </div>
                                                                    <div class="col-12 p-1">
                                                                        <div><b>Operation</b></div>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div class="text-bold"><b>Total / Unused</b></div>
                                                                            <div class="text-bold"><b><span class="text-success">{{item.total_operation}}</span> / <span class="text-danger">{{ item.total_unused_operation }}</span></b></div>
                                                                        </div>
                                                                        <div class="progress-bar-wrapper">
                                                                            <div class="progress-label">{{ item.usage_pct }}%</div>
                                                                            <div class="progress-bar" :style="{ width: item.usage_pct + '%',backgroundColor: item.bg }"></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- <div class="col-md-12">
                                    <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                        <li v-for="(item,i) in dashboardData.modules" :key="i" class="nav-item" style="position:relative;margin-right: 20px;">
                                            <a @click="activeTab = i" data-toggle="tab" class="amend-active-tav nav-link font-weight-bold" role="tab" aria-controls="home" aria-selected="true"
                                                :href="'#tab_' + i" :class="i === activeTab ? 'active' : ''">
                                               {{ i.toUpperCase() }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-12 pt-0">
                                    <div class="tabbable">
                                        <div class="tab-content no-border">
                                            <div v-for="(item, i) in dashboardData.modules" :key="i" :id="'tab_' + i" class="tab-pane" :class="i === activeTab ? ' in active' : ''">
                                                <div class="panel-body p-0"  :id="`report-section_${i}`">
                                                    <table class="table table-bordered table-sm custom-table" border="1"  style="width: 100%;">
                                                        <thead class="bg-primary">
                                                            <th>Photo</th>
                                                            <th>Employee Name</th>
                                                            <th>Employee ID</th>
                                                            <th>Designation</th>
                                                            <th>Department</th>
                                                            <th>Percentage</th>
                                                        </thead>
                                                        <tbody>
                                                                <tr v-for="(record, j) in userRecords(i)" :key="i+'_'+j" class="text-center">
                                                                    <td class="text-center">
                                                                        <img @error="handleImageError" :alt="`${dashboardData.all_users[record[0]]?.name}`" :src="`${image_src}${dashboardData.all_users[record[0]]?.as_pic || '/assets/images/modules-icon/user.png'}`" class="rounded-circle" style="width: 30px; height: 30px;">
                                                                    </td>
                                                                    <td>{{ dashboardData.all_users[record[0]]?.name }}</td>
                                                                    <td>{{ dashboardData.all_users[record[0]]?.associate_id }}</td>
                                                                    <td>{{ designations[dashboardData.all_users[record[0]]?.as_designation_id] }}</td>
                                                                    <td>{{ departments[dashboardData.all_users[record[0]]?.as_department_id] }}</td>
                                                                    <td>
                                                                        <div class="progress-bar-wrapper">
                                                                            <div class="progress-label">{{ parseFloat(record[1]) > 0 && parseFloat(item.total_records) > 0 ?   ((parseFloat(record[1])/parseFloat(item.total_records))*100).toFixed(2) : 0 }}%</div>
                                                                            <div class="progress-bar" :style="{ width: (parseFloat(record[1]) > 0 && parseFloat(item.total_records) > 0 ?   ((parseFloat(record[1])/parseFloat(item.total_records))*100).toFixed(4) : 0) + '%',backgroundColor: item.bg }"></div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
        <OperationUsageDetails v-if="operationModal" :operations="module_data" @hideModal="operationModal = false" />
        <OperationDetails v-if="operationDetailsModal" :item="module_operation" @hideModal="operationDetailsModal = false" />
    </div>
</template>

<script>
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);
import OperationUsageDetails from './OperationUsageDetails.vue';
import OperationDetails from './OperationDetails.vue';
export default {
    name:"ERPUsageTracking",
    components:{
        OperationUsageDetails,OperationDetails
    },
    data() {
        return {
            operationModal:false,
            operationDetailsModal:false,
            image_src:null,
            fields:{
                from_date:null,
                to_date:null,
            },
            usageBreakdownPiChartData: [],
            moduleWiseUsagePiChartData: [],
            loader:false,
            dashboardData:{},
            month:null,
            width:100,
            height:100,
            size: 80,
            radius: 50,
            strokeWidth: 25,
            color: '#089bab', // Green color, change as needed
            progress: 40, // Change this to update the progress
            activeTab:null,
            module_name:null,
            module_data:null,
            module_operation:{}
        }
    },
    props:['departments','designations','units'],
    created(){
        this.month = moment().format('YYYY-MM');
        this.fields.to_date = moment().format('YYYY-MM-DD');
        this.fields.from_date = moment(this.fields.to_date).startOf('month').format('YYYY-MM-DD');
        this.image_src = window.location.origin;
    },
    mounted() {
        this.fetchAll();
    },
    computed: {
        circumference() {
            return 2 * Math.PI * (this.radius - this.strokeWidth / 2);
        },
        dashOffset() {
            const progress = this.progress / 100;
            return this.circumference * (1 - progress);
        },
    },
    methods:{

        userRecords(module_name)
        {
            const userRecords = Object.entries(this.dashboardData.modules[module_name]?.user_records).sort((a, b) => b[1] - a[1]);
            console.log(userRecords);

            return userRecords;
        },
        getFromDate()
        {
            this.fields.to_date =  moment().format('YYYY-MM') === this.month ? moment().format('YYYY-MM-DD') : moment(this.month, 'YYYY-MM').endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.to_date).startOf('month').format('YYYY-MM-DD');
            this.fetchAll();
        },
        fetchAll()
        {
            this.loader = true;
            axios.get('/erp-usage-tracking-data',{params:this.fields})
            .then(response => {
                this.loader = false;
                this.dashboardData = response.data;
                this.moduleWiseUsagePiChartData = Object.entries(this.dashboardData.pie_chart).map(([module, pct]) => {
                    return {
                        value: parseFloat(pct),
                        name: module.toUpperCase(),
                        color: this.dashboardData.modules[module]?.bg || '#089bab',
                    };
                });
                this.usageBreakdownPiChartData = Object.entries(this.dashboardData.usage_breakdown_pi_chart).map(([module, pct]) => {
                    return {
                        value: parseFloat(pct),
                        name: module.replace(/_/g, ' ').toUpperCase(),
                    };
                });
                this.activeTab = Object.keys(this.dashboardData.modules)[0];
                setTimeout(() => {
                    this.moduleWiseERPUsagePieChart();
                    this.usageBreakdownPieChart();
                }, 1000);
            })
            .catch(error => {
                console.error('API error:', error);
            });
        },
        moduleWiseERPUsagePieChart() {
            const pieChartContainer = this.$refs.moduleWiseUsagePieChart;
            if (!pieChartContainer) {
                console.error("Pie chart container is not available.");
                return;
            }
            const chart = echarts.init(pieChartContainer);
            const options = {
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} <br />({d}%)',
                },
                legend: {
                    type: 'scroll',
                    orient: 'vertical',
                    right: 10,
                    top: 20,
                    bottom: 20,
                    data: this.moduleWiseUsagePiChartData.map(item => item.name),
                },
                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: ['40%', '70%'],
                        center: ['35%', '50%'], // Adjust position to create space for legend
                        avoidLabelOverlap: false,
                        padAngle: 5,
                        itemStyle: {
                            borderRadius: 10
                        },
                        data: this.moduleWiseUsagePiChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            formattedValue: item.value,
                        })),

                        label: {
                            show: true,
                            formatter: params => `${params.value}%`,
                            position: 'outside',
                            color: '#000',
                            fontWeight: 'bold',
                            align: 'center',         // Align text properly outside the chart
                            padding: [5,5],
                            fontSize: 13,
                            fontWeight: 'bold',
                            fontSize: 13,
                            overflow: 'break', // Break long lines
                            // width: 120,
                            // backgroundColor: 'rgba(255, 255, 255, 0.7)',
                            // borderRadius: 4,
                            // borderColor: 'rgba(0, 0, 0, 0.3)',
                            // borderWidth: 0.5,
                            // padding: [4, 6],
                        },
                        labelLine: {
                            show: true,
                            length: 25,
                            length2: 15,
                            smooth: true,
                        },
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)',
                            },
                        },
                        color: this.moduleWiseUsagePiChartData.map(item => item.color),
                         // Add animation properties
                         animation: true,
                        animationDuration: 1000,
                        animationEasing: 'bounceOut',
                        animationType: 'scale',
                        animationTypeUpdate: 'expansion',
                        labelLayout: {
                            hideOverlap: false,
                            moveOverlap: 'shiftY' // or 'shiftX'
                        }
                    },
                ],
            };

            chart.setOption(options);
        },
        usageBreakdownPieChart() {
            const pieChartContainer = this.$refs.usageBreakdownPieChart;
            if (!pieChartContainer) {
                console.error("Pie chart container is not available.");
                return;
            }
            const chart = echarts.init(pieChartContainer);
            const options = {
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} <br />({d}%)',
                },
                legend: {
                    orient: 'horizontal',
                    left: 'center',
                    bottom: '0%', // Add some space between the chart and the legend
                    itemGap: 20, // Adjust spacing between legend items
                    data: this.usageBreakdownPiChartData.map(item => item.name),
                },
                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: ['40%', '70%'],
                        center: ['50%', '50%'], // Adjust position to create space for legend
                        avoidLabelOverlap: false,
                        padAngle: 5,
                        itemStyle: {
                            borderRadius: 10
                        },
                        data: this.usageBreakdownPiChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            formattedValue: item.value,
                        })),

                        label: {
                            show: true,
                            formatter: params => `${params.value}%`,
                            position: 'outside',
                            color: '#000',
                            fontWeight: 'bold',
                            align: 'center',         // Align text properly outside the chart
                            padding: [2,2],
                            fontSize: 13,
                            overflow: 'break', // Ensure the full label is displayed
                            // backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                            // borderRadius: 5, // Rounded corners for the background
                            // borderWidth: 0.2, // Border width
                            // borderColor: 'rgba(0, 0, 0, 0.5', // Border color
                            // distance: 10,
                        },
                        labelLine: {
                            show: true,
                            length: 20,   // Adjust the line length from the pie slice
                            length2: 20,  // Adjust the horizontal line length to make more space for the label
                        },
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)',
                            },
                        },
                        color: ['#5470c6','#91cc75','#ee6666'],
                         // Add animation properties
                        animation: true, // Enable animation
                        animationDuration: 1000, // Animation duration in milliseconds
                        animationEasing: 'bounceOut', // Easing effect for the animation
                        animationType: 'scale', // Animation type (scale, expansion)
                        animationTypeUpdate: 'expansion', // Animation update type
                    },
                ],
            };

            chart.setOption(options);
        },
        moduleShow(item,i)
        {
            this.module_name = i;
            this.module_operation = item;
            this.operationDetailsModal = true;
        },
        numberFormat(value,digit)
        {
            return new Intl.NumberFormat('en-IN',{
                minimumFractionDigits: digit,
                maximumFractionDigits: digit
            }).format(value);
        },

        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
        },
    },
}
</script>

<style scoped>
.custom-modal-table th,
.custom-modal-table td{
    font-size: 10px !important;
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
.sticky-head{
    position: sticky;
    top: 0;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position: sticky;
    top: 28px;
    background: #fff;
    color: black;
    z-index: 999;
}
.sticky-head3{
    position: sticky;
    top: 32px;
    background: #089bab;
    color: white;
    z-index: 999;
}
.sticky-head4{
    position: sticky;
    top: 56px;
    background: #fff;
    color: black;
    z-index: 999;
}
.erp-received th,
.erp-received td{
    white-space: nowrap;
}
.card-counter{
    box-shadow: 2px 2px 10px #DADADA;
    margin: 5px;
    padding: 20px 10px;
    background-color: #fff;
    height: 90px;
    border-radius: 5px;
    transition: .3s linear all;
  }

  .card-counter:hover{
    box-shadow: 4px 4px 20px #DADADA;
    transition: .3s linear all;
  }

  .card-counter.primary{
    background-color: #007bff;
    color: #FFF;
  }

  .card-counter.danger{
    background-color: #ef5350;
    color: #FFF;
  }

  .card-counter.success{
    background-color: #66bb6a;
    color: #FFF;
  }

  .card-counter.info{
    background-color: #26c6da;
    color: #FFF;
  }
  .card-counter.chery{
    background-color: #c7368d;
    color: #FFF;
  }
  .card-counter.dark-blue{
    background-color: #4286f4;
    color: #FFF;
  }
  .card-counter.orange{
    background-color: #ffba56;
    color: #FFF;
  }
  .card-counter.dark-green{
    background-color: #00b2a2;
    color: #FFF;
  }
  .card-counter.deep-purple{
    background-color: #673AB7;
    color: #FFF;
  }
  .card-counter.dark-yellow{
    background-color: #ebd01f;
    color: #FFF;
  }
  .card-counter.grey{
    background-color: #607D8B;
    color: #FFF;
  }
  .card-counter.chocolate{
    background-color: #8D6E63;
    color: #FFF;
  }
  .card-counter.lime{
    background-color: #C0CA33;
    color: #FFF;
  }

  .card-counter i{
    font-size: 4em;
    opacity: 0.2;
  }

  .card-counter .count-numbers{
    position: absolute;
    right: 35px;
    top: 20px;
    font-size: 20px;
    display: block;
  }

  .card-counter .count-name{
    position: absolute;
    right: 35px;
    top: 55px;
    font-style: italic;
    text-transform: capitalize;
    opacity: 0.8;
    display: block;
    font-size: 16px;
    font-weight: bold;
    text-align:right;
    line-height: 1.2;
  }
  .card-counter .count-name small{font-size: 13px !important;}

@media (max-width: 768px) {

/* Hide the modals when in mobile */
    .modal
    {
        display: none !important;
    }
}
.icon-shape{
    width: 25px;
    height: 25px;
    text-align: center;
    font-size: 14px;
}
.date{
    border-bottom: 1px solid #d7dbda !important;
    border-radius: 0;
    border-top: 0;
    border-left: 0;
    border-right: 0;
}

.circle-progress {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      font-weight: bold;
      color: #333;
      position: relative;
    }

    .circle-progress::before {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      background-color: #fff;
      border-radius: 50%;
    }
    .progress-bar-wrapper {
  width: 100%;
  background-color: #e0e0e0;
  border-radius: 20px;
  overflow: hidden;
  height: 15px;
  position: relative;
}

.progress-bar {
  height: 100%;
  transition: width 0.5s ease-in-out;
}

.progress-label {
  position: absolute;
  width: 100%;
  text-align: center;
  line-height: 15px;
  font-weight: bold;
  color: #000;
  z-index: 1;
  pointer-events: none;
}

</style>

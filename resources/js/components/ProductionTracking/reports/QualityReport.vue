<template>
    <div>
        <div class="row">
            <div class="col-md-12 mbm-erp">
                <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                    <div class="panel-heading d-flex justify-content-between">
                        <h6 style="line-height: 37px;">Quality Report</h6>
                        <div class="float-right prod-unit">
                            <label v-for="(unit,i) in attributes.units" :key="i" class="">
                                <input type="radio" name="unit" v-model="fields.unit_id" :value="unit.unit_id" @change="handleUnitChange">
                                <span class="p-1">{{ unit.unit_name }}</span>
                            </label>
                        </div>
                    </div>
                    <div class="panel-body">
                        <div class="row" v-if="loading">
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
                            <div class="col-md-6 px-3">
                                <div class="panel mb-0">
                                    <div class="panel-heading text-center bg-primary py-2">
                                        <h5 class="font-weight-bold text-white"><i class="fa fa-pie-chart" aria-hidden="true"></i> Line Wise Defects</h5>
                                    </div>
                                    <div class="panel-body pb-0">
                                        <div class="row">
                                            <div class="col-md-7 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select required v-model="fields.fg_stl_id" :options="attributes.styles" @input="getLinePercentageData" label="stl_no" :reduce="stl=>stl.stl_id" id="fg_stl_id"
                                                        placeholder="Type to search style ..." >
                                                        <template slot="no-options">
                                                            Type to search style ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_floor">Style</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select required v-model="fields.fg_line_id" :options="unitWiseLines" @input="getLinePercentageData" label="hr_line_name" :reduce="line=>line.hr_line_id"
                                                        id="fg_line_id" placeholder="Type to search line ..." >
                                                        <template slot="no-options">
                                                            Type to search line ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_floor">Line</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <input type="date" v-model="fields.lineCurrentDate" class="form-control" @change="getLinePercentageData">
                                                    <label for="unit_floor">Date</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12 extra-25 pr-0 pl-0 pt-3" style="position: relative;">
                                                <div ref="linePercentageChart" style="width: 100%; height: 220px;"></div>
                                                <div class="font-weight-bold text-center" style="height: 37px;font-size: 16px;">{{line_no}}</div>
                                                <div class="font-weight-bold" style="position: absolute;top: 36%;left: 48%;font-size: 25px;">{{ line_pct }}</div>
                                                <div v-if="firstLoading" class="spinner-loader">
                                                    <center>
                                                        <div class="spinner-border text-warning" role="status">
                                                            <span class="sr-only">Loading...</span>
                                                        </div>
                                                    </center>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 px-3">
                                <div class="panel mb-0">
                                    <div class="panel-heading text-center bg-primary py-2">
                                        <h5 class="font-weight-bold text-white"><i class="fa fa-bar-chart" aria-hidden="true"></i> Daily Defects</h5>
                                    </div>
                                    <div class="panel-body pb-0">
                                        <div class="row">
                                            <div class="col-md-7 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select required v-model="fields.sg_stl_id" :options="attributes.styles" @input="getDailyDeffectData" label="stl_no" :reduce="stl=>stl.stl_id" id="fg_stl_id"
                                                        placeholder="Type to search style ..." >
                                                        <template slot="no-options">
                                                            Type to search style ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_floor">Style</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select required v-model="fields.sg_line_id" :options="unitWiseLines" @input="getDailyDeffectData" label="hr_line_name" :reduce="line=>line.hr_line_id"
                                                        id="fg_line_id" placeholder="Type to search line ..." >
                                                        <template slot="no-options">
                                                            Type to search line ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_floor">Line</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <input type="date" v-model="fields.deffectCurrentDate" class="form-control" @change="getDailyDeffectData">
                                                    <label for="unit_floor">Date</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12 extra-25 pr-0 pl-0 pt-3" style="position: relative;">
                                                <div ref="deffectBarChart" style="width: 100%; height: 257px;"></div>
                                                <div v-if="secondLoading" class="spinner-loader">
                                                    <center>
                                                        <div class="spinner-border text-warning" role="status">
                                                            <span class="sr-only">Loading...</span>
                                                        </div>
                                                    </center>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 px-3">
                                <div class="panel mb-0">
                                    <div class="panel-heading text-center bg-primary py-2">
                                        <h5 class="font-weight-bold text-white"><i class="fa fa-bar-chart" aria-hidden="true"></i> Month Wise Defects</h5>
                                    </div>
                                    <div class="panel-body pb-0">
                                        <div class="row">
                                            <div class="col-md-5 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select required v-model="fields.tg_stl_id" :options="attributes.styles" @input="getMonthlyDeffectData" label="stl_no" :reduce="stl=>stl.stl_id" id="fg_stl_id"
                                                        placeholder="Type to search style ..." >
                                                        <template slot="no-options">
                                                            Type to search style ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_floor">Style</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select required v-model="fields.tg_line_id" :options="unitWiseLines" @input="getMonthlyDeffectData" label="hr_line_name" :reduce="line=>line.hr_line_id"
                                                        id="fg_line_id" placeholder="Type to search line ..." >
                                                        <template slot="no-options">
                                                            Type to search line ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_floor">Line</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <input type="date" v-model="fields.deffectFromDate" class="form-control" @change="getMonthlyDeffectData">
                                                    <label for="unit_floor">From Date</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 pb-0 pr-0">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <input type="date" v-model="fields.deffectToDate" class="form-control" @change="getMonthlyDeffectData">
                                                    <label for="unit_floor">To Date</label>
                                                </div>
                                            </div>
                                            <div class="col-md-12 extra-25 pr-0 pl-0 pt-3" style="position: relative;">
                                                <div ref="deffectMonthlyBarChart" style="width: 100%; height: 257px;"></div>
                                                <div v-if="thirdLoading" class="spinner-loader">
                                                    <center>
                                                        <div class="spinner-border text-warning" role="status">
                                                            <span class="sr-only">Loading...</span>
                                                        </div>
                                                    </center>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="monthlyDefectModal" role="dialog" aria-labelledby="right_modal_item" id="right_modal_effi"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="monthlyDefectModal = false" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Monthly Defect Details</h5>
                    </div>
                    <div class="modal-body p-3">
                        <table class="table table-striped table-sm table-bordered w-100 custom-modal-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center bg-custom text-white sticky-head">Date</th>
                                    <th class="text-center bg-custom text-white sticky-head">Inspection Qty</th>
                                    <th class="text-center bg-custom text-white sticky-head">Defect Qty</th>
                                    <th class="text-center bg-custom text-white sticky-head">Defect Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="monthlyDefectData.length === 0">
                                    <tr>
                                        <td colspan="4" class="text-center">No data found</td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr :key="i" v-for="(item, i) in monthlyDefectData">
                                        <td class="text-center">{{ item.date }}</td>
                                        <td class="text-center">{{ item.total_inspection_qty }}</td>
                                        <td class="text-center">{{ item.total_defect_qty }}</td>
                                        <td class="text-center">{{ item.defect_pct }}%</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-sm text-white mr-2"
                            @click="monthlyDefectModal = false"><i class="las la-times"></i> Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import * as echarts from 'echarts/core';
import { BarChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);

export default {
    name: "ProductionQualityReport",
    props: ['attributes'],
    data() {
        return {
            loading: false,
            firstLoading: false,
            secondLoading: false,
            thirdLoading: false,
            monthlyDefectModal: false,
            floors:[],
            lines:[],
            fields:{
                fg_stl_id:'',//fg = first graph,sg=second graph,tg=third graph
                fg_floor_id:'',
                fg_line_id:'',
                sg_stl_id:'',
                sg_floor_id:'',
                sg_line_id:'',
                tg_stl_id:'',
                tg_floor_id:'',
                tg_line_id:'',
                unit_id:'',
                lineCurrentDate:'',
                deffectCurrentDate:'',
                deffectFromDate:'',
                deffectToDate:'',
                report_type:''
            },
            monthlyDefectData:[],
            line_no:'',
            line_pct:'',
        };
    },
    created() {
        this.loading = true;
        this.fields.unit_id = 1;
        // this.floors = this.attributes.floors;
        this.lines = this.attributes.lines;
        this.fields.lineCurrentDate = this.attributes.current_date;
        this.fields.deffectCurrentDate = this.attributes.current_date;
        this.fields.deffectFromDate = this.attributes.from_date;
        this.fields.deffectToDate = this.attributes.to_date;
        this.fields.fg_stl_id = this.attributes.styles.length > 0 ? '3953' : '';
        this.fields.sg_stl_id = this.attributes.styles.length > 0 ? '3953' : '';
        this.fields.tg_stl_id = this.attributes.styles.length > 0 ? '3953' : '';
        // this.fields.fg_stl_id = this.attributes.styles.length > 0 ? this.attributes.styles[0].stl_id : '';
        // this.fields.sg_stl_id = this.attributes.styles.length > 0 ? this.attributes.styles[0].stl_id : '';
        // this.fields.tg_stl_id = this.attributes.styles.length > 0 ? this.attributes.styles[0].stl_id : '';
    },
    mounted() {
        this.getLinePercentageData();
        this.getDailyDeffectData();
        this.getMonthlyDeffectData();
        this.loading = false;
    },
    computed:{
        // unitWiseFloors()
        // {
        //     return JSON.parse(JSON.stringify(this.floors)).filter(item => item.hr_floor_unit_id === "" || parseInt(item.hr_floor_unit_id) === parseInt(this.fields.unit_id));
        // },
        unitWiseLines()
        {
            return JSON.parse(JSON.stringify(this.lines)).filter(item => item.hr_line_unit_id === "" || (parseInt(item.hr_line_unit_id) === parseInt(this.fields.unit_id)));
        }
        // unitFloorWiseLines()
        // {
        //     return JSON.parse(JSON.stringify(this.lines)).filter(item => (item.hr_line_unit_id === "" && item.hr_line_floor_id === "") || (parseInt(item.hr_line_unit_id) === parseInt(this.fields.unit_id) && parseInt(item.hr_line_floor_id) === parseInt(this.fields.floor_id)));
        // }
    },
    methods: {
        handleUnitChange()
        {
            this.getLinePercentageData();
            this.getDailyDeffectData();
            this.getMonthlyDeffectData();
        },
        async getLinePercentageData()
        {
            if (this.fields.unit_id && this.fields.fg_stl_id) {
                this.line_no = '';
                this.line_pct = '';
                this.firstLoading = true;
                this.fields.report_type = 'line_percentage';
                let self = this;
                await axios
                .post('/production-tracking/quality-reports-data',this.fields)
                .then(function (response) {
                    self.linePercentageChart(response.data.result);
                    self.firstLoading = false;
                });
            }
        },
        linePercentageChart(data){
            const chartContainer = this.$refs.linePercentageChart;
            let chart = echarts.init(chartContainer);

            if (Object.values(data).length === 0) {
                if (chart) {
                    chart.dispose();
                }
                return;
            }

            const labels = data.map(item => item.hr_line_name);
            const defectValues = data.map(item => ({
            name: `Defect Qty: ${item.total_defect_qty}`,
            value: item.total_defect_qty
            }));
            const inspectionValues = data.map(item => ({
            name: `Inspection Qty: ${item.total_inspection_qty}`,
            value: item.total_inspection_qty
            }));
            this.line_no = 'Line No: '+data[0].hr_line_name;
            this.line_pct = data[0].defect_pct+'%';
            // Define the chart options
            const options = {
            // tooltip: {
            //     trigger: 'item',
            //     formatter: '{b}' // Display label and value in tooltip
            // },
            legend: {
                top: '5%',
                left: 'center',
                // data: data.map(item => item.hr_line_name)
            },
            series: [
                {
                    name: 'Doughnut Chart',
                    type: 'pie',
                    radius: ['50%', '70%'],
                    avoidLabelOverlap: false,
                    label: {
                        show: false,
                        formatter: '{b}', // Display label inside the doughnut
                        position: 'inside'
                    },
                    emphasis: {
                        label: {
                            show: true,
                            fontSize: '20',
                            fontWeight: 'bold'
                        }
                    },
                    labelLine: {
                        show: false
                    },
                    data: inspectionValues.concat(defectValues),
                    color:['#089bab','#ffa500']
                }
            ]
            // const options = {
            // tooltip: {
            //     trigger: 'item',
            //     formatter: params => {
            //     const dataItem = params.data;
            //     return `${dataItem.name}<br/>Inspection Qty: ${dataItem.total_inspection_qty}<br/>Defect Qty: ${dataItem.total_defect_qty}<br/>Defect Percentage: ${dataItem.value}%`;
            //     }
            // },
            // legend: {
            //     top: '5%',
            //     left: 'center'
            // },
            // series: [
            //     {
            //         name: 'Line Wise Defect Percentage',
            //         type: 'pie',
            //         // radius: '55%',
            //         radius: ['30%', '55%'],
            //         center: ['50%', '50%'],
            //         label: {
            //             show:true,
            //             formatter: function(params) {
            //                 return `Inspection Qty: ${params.data.total_inspection_qty}
            //                 \nDefect Qty: ${params.data.total_defect_qty}
            //                 \nDefect Percentage: ${params.data.value}%`;
            //             },
            //             // position: 'inside',
            //         },
            //         data: data.map(item => ({
            //             name: item.hr_line_name,
            //             value: item.defect_pct,
            //             total_inspection_qty: item.total_inspection_qty,
            //             total_defect_qty: item.total_defect_qty
            //         })),
            //         emphasis: {
            //             itemStyle: {
            //                 shadowBlur: 10,
            //                 shadowOffsetX: 0,
            //                 shadowColor: 'rgba(0, 0, 0, 0.5)'
            //             }
            //         },
            //         color:['#089bab']
            //     }
            // ]

            // series: [
            //     {
            //         name: 'Line Wise Defect Percentage',
            //         type: 'pie',
            //         radius: ['50%', '70%'],
            //         avoidLabelOverlap: false,
            //         label: {
            //             show: false,
            //             position: 'center'
            //         },
            //         emphasis: {
            //             label: {
            //             show: true,
            //             fontSize: '40',
            //             fontWeight: 'bold'
            //             }
            //         },
            //         labelLine: {
            //             show: false
            //         },
            //         data: data.map(item => ({
            //             name: item.hr_line_name,
            //             value: item.defect_pct,
            //             total_defect_qty: item.total_defect_qty,
            //             total_inspection_qty: item.total_inspection_qty
            //         }))
            //         }
            //     ]
            };

            // Set chart options
            chart.setOption(options);
        },
        // linePercentageChart(bar_chart_data) {
        //     // Get the chart container element
        //     const chartContainer = this.$refs.linePercentageChart;

        //     // Initialize ECharts instance
        //     const chart = echarts.init(chartContainer);

        //     // Define the chart options
        //     const options = {
        //         // title: {
        //         //     text: 'Bar Chart Example',
        //         // },
        //         xAxis: {
        //             type: 'category',
        //             data: bar_chart_data.map(item => item.hr_line_name),
        //             // axisLabel: {
        //             //     interval: 0, // Show all labels
        //             //     rotate: 45, // Rotate labels by 45 degrees
        //             // },
        //             axisLabel: {
        //                 interval: 0, // Show all labels
        //                 rotate: 0, // Default rotation
        //                 rich: {
        //                     narrow: {
        //                         width: 30,
        //                         align: 'center',
        //                         verticalAlign: 'middle',
        //                         text: '\n',
        //                     },
        //                 },
        //                 formatter: function (value) {
        //                     const labelWidth = chartContainer.clientWidth / 5; // Assume similar width for all labels

        //                     // If the width is less than a threshold, do not rotate
        //                     if (labelWidth < 30) {
        //                         return value;
        //                     } else {
        //                         return '{narrow|' + value + '}';
        //                     }
        //                 },
        //             },
        //         },
        //         yAxis: {
        //             type: 'value',
        //             axisLabel: {
        //                 formatter: '{value}%', // Concatenate '%' with value
        //             }
        //         },
        //         series: [
        //             {
        //                 name: 'Value',
        //                 type: 'bar',
        //                 data: bar_chart_data.map(item => item.defect_pct),
        //                 itemStyle: {
        //                     color: '#089bab',
        //                 },
        //                 label: {
        //                     show: true,
        //                     position: 'top', // Show labels on top of the bars
        //                     formatter: '{c}%', // Concatenate '%' with bar value
        //                 },
        //                 barWidth: bar_chart_data.length === 1 ? '10%' : 'auto',
        //             },
        //         ],
        //     };

        //     // Set the chart options
        //     chart.setOption(options);
        // },

        async getDailyDeffectData()
        {
            if (this.fields.unit_id && this.fields.sg_stl_id) {
                this.secondLoading = true;
                this.fields.report_type = 'daily_deffect_points';
                let self = this;
                await axios
                .post('/production-tracking/quality-reports-data',this.fields)
                .then(function (response) {
                    // console.log(response.data.result);
                    self.dailyDeffectPointChart(response.data.result);

                    self.secondLoading = false;
                });
            }
        },
        dailyDeffectPointChart(defectData)
        {

            const chartContainer = this.$refs.deffectBarChart;
            const chart = echarts.init(chartContainer);

            if (Object.values(defectData).length === 0) {
                // Destroy existing chart instance if it exists
                if (chart) {
                    chart.dispose();
                }
                return;
            }

            // const chart_data = Object.values(defectData).map(item => ({
            // name: item.name,
            // value: item.value
            // }));

            // Define the chart options

            // // Extract data for categories and series
            const names = Object.values(defectData).map(defect => defect.name);
            const values = Object.values(defectData).map(defect => defect.value);
            const colors = values.map(() => `rgb(${Math.random() * 255}, ${Math.random() * 255}, ${Math.random() * 255})`);
            // // Define the chart options
            const options = {
                toolbox: {
                    show: true,
                    feature: {
                    //   mark: { show: true },
                    //   dataView: { show: true, readOnly: false },
                    //   restore: { show: true },
                    saveAsImage: { show: true }
                    }
                },
                tooltip: {
                    trigger: 'axis',
                    axisPointer: { type: 'shadow' },
                    formatter: '{b}: {c}'
                },
                xAxis: [
                    {
                        type: 'category',
                        data: names,
                        axisLabel: {
                            rotate: 30, // Rotate labels by 45 degrees
                            fontSize: 7,
                            fontWeight: 'bold',
                            color:'#000'
                        }
                    },
                    {
                        type: 'category',
                        show: true,
                        position: 'bottom',
                        data: ['Defects'], // Add 'Day' as the only data point
                        axisTick: { show: false }, // Hide tick marks
                        axisLine: { show: false }, // Hide axis line
                        axisLabel: { show: true,margin:50,fontWeight: 'bold' } // Show axis label
                    }

                ],
                yAxis: {
                    type: 'value'
                },
                series: [
                    {
                        type: 'bar',
                        data: values,
                        label: {
                            show: true,
                            position: 'top' // Show labels on top of the bars
                        },
                        itemStyle: {
                            color: (params) => colors[params.dataIndex] // Set color dynamically based on index
                        }
                    }
                ]
            };
            /* Stack Bar Chart */
            // const categories = Object.keys(defectData);
            // const xAxisData = [...Array(12).keys()].map(hour => hour + 1);
            // const seriesData = categories.map(category => ({
            //     name: defectData[category].name,
            //     type: 'bar',
            //     stack: 'stack',
            //     label: {
            //         show: true, // Display the label
            //         position: 'inside', // Display the label inside the bar
            //         // formatter: '{c}', // Format the label value with '%' sign
            //         color: 'white',
            //         formatter: function(params) {
            //             if (params.value !== 0) {
            //                 return params.value;
            //             } else {
            //                 return '';
            //             }
            //         }
            //     },
            //     data: xAxisData.map(hour => {
            //         const defect = defectData[category];
            //         if (defect) {
            //             const hourData = defect.values.find(value => value.hour === hour);
            //             return hourData ? hourData.qty : 0;
            //         }
            //         return 0;
            //     })
            // }));

            // // Define the chart options
            // const options = {
            //     tooltip: {
            //         trigger: 'axis',
            //         axisPointer: { type: 'shadow' }
            //         // formatter: function(params) {
            //         // let content = params[0].name + '<br/>';
            //         // params.forEach(function(item) {
            //         //     content += item.seriesName + ': ' + item.value + '%' + '<br/>'; // Concatenate '%' sign
            //         // });
            //         // return content;
            //         // }
            //     },
            //     legend: { data: categories.map(category => defectData[category].name) },
            //     xAxis: { type: 'category', data: xAxisData },
            //     yAxis: { type: 'value' },
            //     series: seriesData
            // };

            // Set the chart options
            chart.setOption(options);
        },

        async getMonthlyDeffectData()
        {
            if (this.fields.unit_id && this.fields.sg_stl_id) {
                this.thirdLoading = true;
                this.fields.report_type = 'monthly_defect_points';
                this.monthlyDefectData = [];
                let self = this;
                await axios
                .post('/production-tracking/quality-reports-data',this.fields)
                .then(function (response) {
                    self.monthlyDefectData = response.data.result;
                    self.monthlyDeffectPointChart(response.data.result);
                    self.thirdLoading = false;
                });
            }
        },
        monthlyDeffectPointChart(bar_chart_data)
        {


            const chartContainer = this.$refs.deffectMonthlyBarChart;
            const chart = echarts.init(chartContainer);

            if (bar_chart_data.length === 0) {
                // Destroy existing chart instance if it exists
                if (chart) {
                    chart.dispose();
                }
                return;
            }

            const options = {
                // title: {
                //     text: 'Bar Chart Example',
                // },
//                 grid: {
//     top: '10%', // Adjust the top margin as needed
//     bottom: '10%' // Adjust other margins as needed
//   },
                toolbox: {
                    show: true,
                    feature: {
                    //   mark: { show: true },
                    //   dataView: { show: true, readOnly: false },
                    //   restore: { show: true },
                    saveAsImage: { show: true }
                    }
                },
                tooltip: {
                    trigger: 'item',
                    formatter: params => {
                    const dataItem = params.data;
                    const date = dataItem.date;
                    const inspectionQty = dataItem.inspection_qty;
                    const defectQty = dataItem.defect_qty;
                    return `Date: ${date}<br/>Inspection Qty: ${inspectionQty}<br/>Defect Qty: ${defectQty}`;
                    }
                },

                xAxis: [
                    {
                        type: 'category',
                        data: bar_chart_data.map(item => item.day),
                        axisLabel: {
                            interval: 0,
                            rotate: 0,
                            rich: {
                                narrow: {
                                    width: 30,
                                    align: 'center',
                                    verticalAlign: 'middle',
                                    text: '\n',
                                },
                            },
                            formatter: function (value) {
                                const labelWidth = chartContainer.clientWidth / 5; // Assume similar width for all labels
                                if (labelWidth < 30) {
                                    return value;
                                } else {
                                    return '{narrow|' + value + '}';
                                }
                            },
                        },
                    },
                    {
                        type: 'category',
                        show: true,
                        position: 'bottom',
                        data: ['Day'], // Add 'Day' as the only data point
                        axisTick: { show: false }, // Hide tick marks
                        axisLine: { show: false }, // Hide axis line
                        axisLabel: { show: true,margin:30,fontWeight: 'bold' } // Show axis label
                    }
                ],
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        formatter: '{value}%', // Concatenate '%' with value
                    }
                },
                series: [
                    {
                        name: 'Value',
                        type: 'bar',
                        // data: bar_chart_data.map(item => item.defect_pct),
                        data: bar_chart_data.map(item => ({
                        name: item.day,
                        date: item.date,
                        value: item.defect_pct,
                        inspection_qty: item.total_inspection_qty,
                        defect_qty: item.total_defect_qty,
                        })),
                        itemStyle: {
                            color: '#089bab',
                        },
                        label: {
                            show: true,
                            position: 'top', // Show labels on top of the bars
                            formatter: '{c}%', // Concatenate '%' with bar value
                        },

                        barWidth: 'auto',
                    },
                ],
            };
            chart.on('click', params => {
                this.monthlyDefectModal = true;
                return false;
            });
            chart.setOption(options);
        }
    },
};
</script>
<style scoped>
.chart-caption {
    margin: 0 auto;
}

.table-bordered thead th,
.table-bordered thead td {
    text-wrap: nowrap;
}

#right_modal_item .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

#right_modal_item .modal-header {
    display: flex;
    align-items: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
    justify-content: flex-start;
}

#right_modal_item .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}

#right_modal_item .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}

#right_modal_effi .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

#right_modal_effi .modal-header {
    display: flex;
    align-items: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}

#right_modal_effi .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}

#right_modal_effi .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}

.sticky-head {
    position: sticky;
    top: 63px;
}

.modal-body {
    margin-bottom: 63px;
}
.prod-unit label {
    display: inline-flex;
}
.bg-custom {
    background: #0796a6;
}
.panel-body{
    border-left: 1px solid #d7dbda;
    border-right: 1px solid #d7dbda;
    border-bottom: 1px solid #d7dbda;
    border-radius: 0 0 5px 5px;
}
.spinner-loader{
    position: absolute;top: 40%;left: 45%;
}
</style>

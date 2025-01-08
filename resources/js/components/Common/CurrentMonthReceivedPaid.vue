<template>
    <div>
        <div class="card border flex-grow-1 m-2" style="width: 380px;">
            <div class="card-header bg-primary">
                <h5 class="font-weight-bold text-white">{{ currentMonth }} Received VS Paid</h5>
            </div>
            <div class="card-body" style="align-items: center;display: flex;justify-content: center;position: relative;">
                <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                <div ref="receicedPaidPieChart" style="width: 100%; height: 300px;"></div>
            </div>
        </div>
        <!-- Start:: PO Details Modal-->
        <div id="right_modal_item" v-if="detailsModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-8">
                                <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                    title="" data-original-title="Back" class="view prev_btn"
                                    @click="detailsModal=false;"><i class="las la-chevron-left"></i></a>
                                <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">{{detailsData.name}} Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                <button type="button" class="btn btn-sm btn-success hidden-print"
                                    @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                    data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body">

                        <div class="col-md-12 p-0" id="printArea">
                            <div class="panel">
                                <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                    <table class="table table-bordered table-sm w-100" border="1" id="dataTable">
                                        <thead class="bg-primary">
                                            <tr class="sticky-head text-center">
                                                <th class="font-weight-bold">SL</th>
                                                <th class="font-weight-bold" style="text-transform: capitalize;" v-for="(column,i) in detailsData.columns" v-if="detailsData.columns.length > 0" :key="i">{{ column.replace(/_/g, ' ') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="sticky-head2" v-if="detailsData.name === 'Paid'">
                                                <td colspan="11" class="text-right"><b>Total</b></td>
                                                <td class="text-right"><b>{{ numberFormat(detailsData.invoices.reduce((total,{value}) => parseFloat(total) + parseFloat(value||0),0)) }}</b></td>
                                                <td colspan="3"></td>
                                                <td class="text-right"><b>{{ numberFormat(detailsData.invoices.reduce((total,{interest_amount}) => parseFloat(total) + parseFloat(interest_amount||0),0)) }}</b></td>
                                                <td class="text-right"><b>{{ numberFormat(detailsData.invoices.reduce((total,{paid_amount}) => parseFloat(total) + parseFloat(paid_amount||0),0)) }}</b></td>
                                                <td></td>
                                            </tr>
                                            <tr  class="sticky-head2" v-else>
                                                <td colspan="10" class="text-right"><b>Total</b></td>
                                                <td class="text-right"><b>{{ numberFormat(detailsData.invoices.reduce((total,{value}) => parseFloat(total) + parseFloat(value||0),0)) }}</b></td>
                                                <td class="text-right"><b>{{ numberFormat(detailsData.invoices.reduce((total,{rim}) => parseFloat(total) + parseFloat(rim||0),0)) }}</b></td>
                                                <td colspan="2"></td>
                                            </tr>
                                            <template v-if="detailsData.invoices.length > 0">
                                                <tr v-for="(inv,i) in detailsData.invoices" :key="i">
                                                    <td class="text-center">{{i+1}}</td>
                                                    <template  v-for="(column,j) in detailsData.columns">
                                                        <td :class="numericColumns.includes(column) ? 'text-right' : 'text-center'" :key="i+'_'+j">{{inv[column]}}</td>
                                                    </template>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End:: PO Details Modal-->
    </div>
</template>

<script>
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);
export default {
    name:"CurrentMonthReceivedPaid",
    data() {
        return {
            detailsData:{
                name:null,
                columns:{},
                invoices:[],
                totalValue:0,
            },
            detailsModal:false,
            loader:false,
            pieChartData: [
                { value: 0, name: 'Received',invoices:[],columns:{} },
                { value: 0, name: 'Paid',invoices:[],columns:{} }
            ],
            monthNames:["JAN", "FEB", "MAR", "APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV", "DEC"],
            currentMonth:null,
            numericColumns:['value','interest_amount','rim','paid_amount','days_of_int','exchange_rate']
        }
    },
    created() {
        const currentDate = new Date();
        this.currentMonth = `${this.monthNames[currentDate.getMonth()]}-${currentDate.getFullYear().toString().slice(-2)}`;
    },
    mounted() {
        this.fetchData();
        // this.pieChart();
    },
    computed:{

    },
    methods: {
        async fetchData()
        {
            this.loader = true;
            await axios.get(`/dashboard/current-month-received-paid`)
                .then((response) => {
                    this.loader = false;
                    this.pieChartData[0].value = response.data.total_received || 0;
                    this.pieChartData[0].invoices = response.data.received_data;
                    this.pieChartData[0].columns = response.data.export_columns;
                    this.pieChartData[1].value = response.data.total_paid || 0;
                    this.pieChartData[1].invoices = response.data.paid_data;
                    this.pieChartData[1].columns = response.data.import_columns;
                    this.pieChart();
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        pieChart() {
            const pieChartContainer = this.$refs.receicedPaidPieChart;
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
                    bottom: 0,
                    data: this.pieChartData.map(item => item.name),
                },

                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: ['35%', '70%'],
                        center: ['50%', '50%'],
                        data: this.pieChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            invoices: item.invoices,
                            columns: item.columns,
                            formattedValue: this.numberFormat(item.value),
                        })),
                        label: {
                            show: true,
                            formatter: params => `${this.numberFormat(params.value)} (${params.percent}%)`,
                            position: 'inside',
                            color: '#000',
                            fontWeight: 'bold',
                            align: 'center',         // Align text properly outside the chart
                            padding: [5,8],
                            fontSize: 15,
                            overflow: 'none', // Ensure the full label is displayed
                            backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                            borderRadius: 5, // Rounded corners for the background
                            borderWidth: 0.2, // Border width
                            borderColor: 'rgba(0, 0, 0, 0.5', // Border color
                            distance: 10,
                        },
                        labelLine: {
                            show: true,
                            length: 20,   // Adjust the line length from the pie slice
                            length2: 20,  // Adjust the horizontal line length to make more space for the label
                        },
                        // labelLayout: (params) => {
                        //     if (params.dataIndex === 0) {
                        //         console.log('0');
                        //         return {
                        //             x: 100,
                        //             y: 260,
                        //             textAlign: 'center',
                        //             textVerticalAlign: 'bottom',
                        //         };
                        //     }else {
                        //         console.log('1');
                        //         return {
                        //             x: 220,
                        //             y: 50,
                        //             textAlign: 'center',
                        //             textVerticalAlign: 'top',
                        //         };
                        //     }
                        //     return {}; // Default for other indices
                        // },
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)',
                            },
                        },
                        color: ['#eb9f5b', '#1e78b4'],
                         // Add animation properties
                        animation: true, // Enable animation
                        animationDuration: 1000, // Animation duration in milliseconds
                        animationEasing: 'bounceOut', // Easing effect for the animation
                        animationType: 'scale', // Animation type (scale, expansion)
                        animationTypeUpdate: 'expansion', // Animation update type
                    },
                ],
            };
            chart.off('click').on('click', params => {
                this.detailsModal = true;
                this.detailsData.columns = params.data.columns;
                this.detailsData.invoices = params.data.invoices;
                this.detailsData.name = params.data.name;
                this.detailsData.totalValue = params.data.value;
            });
            chart.setOption(options);
        },

        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = this.currentMonth+'-'+this.detailsData.name+"-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style scoped>
#dataTable th,
#dataTable td{
    white-space: nowrap;
    font-size: 10px;
}
#dataTable input{height:25px !important}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    background: linear-gradient(to right,#089bab 0,#0db5c8 100%)!important;
}
.sticky-head2{
    position: sticky;
    top: 28px;
    z-index: 999;
    background: white;
}
</style>

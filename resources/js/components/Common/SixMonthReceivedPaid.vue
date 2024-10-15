<template>
    <div>
        <div class="card border flex-grow-1 m-2" style="width: 700px;">
            <div class="card-header bg-primary">
                <h5 class="font-weight-bold text-white">Received VS Paid {{ lineChartData.length > 0 ? '('+lineChartData[0].month+' To '+lineChartData[5].month+')' : '' }}</h5>
            </div>
            <div class="card-body" style="align-items: center;display: flex;justify-content: center;position: relative;">
                <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                <div ref="lineChartContainer" style="width: 100%; height: 300px;"></div>
            </div>
        </div>
    </div>
</template>

<script>
import * as echarts from 'echarts/core';
import { LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, LegendComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([LineChart, TooltipComponent, GridComponent, LegendComponent, CanvasRenderer]);

export default {
    name:"SixMonthReceivedPaid",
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
            lineChartData: [],
        }
    },
    created() {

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
            await axios.get(`/dashboard/last-six-month-received-paid`)
                .then((response) => {
                    this.loader = false;
                    this.lineChartData = response.data;

                    this.lineChart();
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        lineChart() {
            const chartContainer = this.$refs.lineChartContainer;
            const chart = echarts.init(chartContainer);

            const options = {
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'cross', // This will show a vertical line on hover
                        label: {
                            backgroundColor: '#6a7985', // Optional: Styling for the pointer's label
                        },
                    },
                },
                legend: {
                    data: ['Total Received', 'Total Paid'],
                    top: '5%',
                },
                grid: {
                    left: '3%',
                    right: '4%',
                    bottom: '3%',
                    containLabel: true,
                },
                xAxis: {
                    type: 'category',
                    boundaryGap: false,
                    data: this.lineChartData.map(item => item.month),
                },
                yAxis: {
                    type: 'value',
                },
                series: [
                    {
                        name: 'Total Received',
                        type: 'line',
                        data: this.lineChartData.map(item => parseFloat(item.total_received)),
                        smooth: true,  // Smoothens the line curve
                        itemStyle: {
                            color: '#1e78b4',
                        },
                        label: {
                            show: true,                       // Show the label
                            position: 'top',                  // Position the label above the point
                            formatter: (params) => {
                                // Format the value using numberFormat
                                const formattedValue = this.numberFormat(params.data); // Ensure you have access to `this`
                                return formattedValue;         // Return the formatted value
                            },
                            color: '#fff',                    // Set label text color to white
                            backgroundColor: 'rgba(30, 120, 180, 0.7)', // Background color with transparency
                            borderColor: '#1e78b4',           // Border color matching the line color
                            borderWidth: 1,                    // Set border width
                            borderRadius: 4,                  // Round corners of the label
                            padding: [5, 10],                 // Add padding for better spacing
                            shadowColor: 'rgba(0, 0, 0, 0.5)', // Shadow color for text
                            shadowBlur: 4,                     // Shadow blur effect
                        },
                        markLine: {
                            silent: true, // Keeps it visible without hover
                            lineStyle: {
                                type: 'dashed',
                                color: '#aaa', // Line color
                            },
                            data: this.lineChartData.map((item, index) => ({
                                xAxis: index, // Position on each x-axis category
                            })),
                        },
                    },
                    {
                        name: 'Total Paid',
                        type: 'line',
                        data: this.lineChartData.map(item => parseFloat(item.total_paid)),
                        smooth: true,  // Smoothens the line curve
                        itemStyle: {
                            color: '#eb9f5b',
                        },
                        label: {
                            show: true,                       // Show the label
                            position: 'top',                  // Position the label above the point
                            formatter: (params) => {
                                // Format the value using numberFormat
                                const formattedValue = this.numberFormat(params.data); // Ensure you have access to `this`
                                return formattedValue;         // Return the formatted value
                            },
                            color: '#fff',                    // Set label text color to white
                            backgroundColor: 'rgba(235, 159, 91, 0.7)', // Background color with transparency
                            borderColor: '#eb9f5b',           // Border color matching the line color
                            borderWidth: 1,                    // Set border width
                            borderRadius: 4,                  // Round corners of the label
                            padding: [5, 10],                 // Add padding for better spacing
                            shadowColor: 'rgba(0, 0, 0, 0.5)', // Shadow color for text
                            shadowBlur: 4,                     // Shadow blur effect
                        },
                        markLine: {
                            silent: true,
                            lineStyle: {
                                type: 'dashed',
                                color: '#aaa',
                            },
                            data: this.lineChartData.map((item, index) => ({
                                xAxis: index,
                            })),
                        },
                    },
                ],
            };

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

<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="unit-input-div">
                                    <template v-for="(unit,i) in units">
                                        <input type="radio" :id="`unit_${i}`"
                                            :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.unit_id" :value="unit.hr_unit_id" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true"
                                    :options="styleList" label="stl_no" :reduce="style=>style.stl_id" id="ind_style_id"
                                    placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search style ...
                                    </template>
                                </v-select>
                                <label for="ind_style_id">Style</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 has-float-label">
                                <v-select v-model="fields.order_id" :filterable="true" :options="order_list"
                                    label="order_code" :reduce="(order) =>order.order_id" id="order_id"
                                    @search="onOrderSearch" placeholder="Search order No. ...">
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order_id">Order No.</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group has-float-label">
                                <label>Delivery Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="from_date" type="date"
                                            v-model="fields.from_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="to_date" type="date"
                                            v-model="fields.to_date"
                                            style="height: 28px !important;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="text-right" style="width: 150px;padding-left: 10px;padding-top: 10px;">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-outline-primary mr-3" @click="getData()"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-md btn-outline-danger" @click="refreshTable()"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
                        <div class="col-md-12 p-0" id="report-section-container" style="min-height: 450px;">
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
                            <div v-else class="row">
                                <div class="col-md-12" v-if="Object.keys(report_data).length !== 0">
                                    <div class="row">
                                        <div class="col-md-12 d-flex justify-content-between">
                                            <div class="card border mb-3" style="width: 30%;">
                                                <div class="card-header bg-primary">
                                                    <h5 class="font-weight-bold text-white">Import & Export Weight ({{ dateFormat(report_data.from_date)+' To '+dateFormat(report_data.to_date) }})</h5>
                                                </div>
                                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                                    <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                                                    <div ref="weightPieChart" style="width: 100%; height: 230px;"></div>
                                                </div>
                                            </div>
                                            <div class="card border mb-3" style="width: 68%;">
                                                <div class="card-header bg-primary">
                                                    <h5 class="font-weight-bold text-white">Delivery Month Wise Import & Export Weight ({{ dateFormat(report_data.from_date)+' To '+dateFormat(report_data.to_date) }})</h5>
                                                </div>
                                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                                    <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                                                    <div ref="weightBarChart" style="width: 100%; height: 230px;"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 pt-0">
                                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                                <li v-for="(item, k) in tabs" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                    <a @click="activeTab = item" data-toggle="tab" class="amend-active-tav nav-link font-weight-bold" role="tab" aria-controls="home" aria-selected="true"
                                                        :href="'#tab_' + item" :class="item === activeTab ? 'active' : ''">
                                                        <i class="fa" :class="item === 'import' ? 'fa-arrow-circle-down text-success' : 'fa-arrow-circle-up text-danger'" aria-hidden="true"></i>
                                                        {{ item === 'import' ? 'Import Weight List' : 'Export Weight List' }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="col-md-12 pt-0">
                                            <div class="tabbable">
                                                <div class="tab-content no-border">
                                                    <div v-for="(item, k) in tabs" :key="k" :id="'tab_' + item" class="tab-pane" :class="item === activeTab ? ' in active' : ''">
                                                        <div class="panel-body p-0">
                                                            <div class="report-section-fixed pb-0" :id="`report-section_${item}`">
                                                                <div style="width: 100%;text-align: center;position: relative;">
                                                                    <h4 class="unit_name" style="margin: 0;font-weight: bold;">{{ report_data.unit_id == -1 ? 'All Unit' : (report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_short_name : null) }}</h4>
                                                                    <h5 class="report_name" style="text-transform: capitalize;margin: 0;font-weight: bold;">{{ activeTab }} Weight Report</h5>
                                                                    <h6 class="date_range" style="text-transform: capitalize;margin: 0;font-weight: bold;">Date: {{  dateFormat(report_data.from_date)+' To '+dateFormat(report_data.to_date) }}</h6>
                                                                    <button type="button" :id="item+'_print_btn'" class="btn btn-sm btn-outline-warning mr-2 hidden-print" style="position: absolute;top: 0;right: 45px;" @click="printReport()" title="Print"><i class="fa fa-print"></i></button>
                                                                    <button type="button" :id="item+'_excel_btn'" class="btn btn-sm btn-outline-success hidden-print" style="position: absolute;top: 0;right: 10px;" @click="excelDownload()" title="Excel Download"><i class="fa fa-file-excel-o"></i></button>
                                                                </div>

                                                                <table class="table table-bordered table-sm custom-table" border="1"  style="width: 100%;">
                                                                    <thead>
                                                                        <tr class="sticky-head bg-primary">
                                                                            <th style="text-align: center;">SL</th>
                                                                            <th style="text-align: center;">Unit</th>
                                                                            <th style="text-align: center;">Buyer</th>
                                                                            <th style="text-align: center;">Style No.</th>
                                                                            <th style="text-align: center;">Order No.</th>
                                                                            <th style="text-align: center;">Delivery Date</th>
                                                                            <th style="text-align: center;">Order Qty</th>
                                                                            <th style="text-align: center;" v-if="item === 'export'">Invoice No</th>
                                                                            <th style="text-align: center;">Weight (KG)</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <template v-for="(chunk,i) in (item === 'import' ? chunkedImportWeightRecords : chunkedExportWeightRecords)">
                                                                        <!-- <template v-for="(chunk,i) in weightRecords"> -->
                                                                            <tr v-for="(order,j) in chunk" :key="i+'_'+j">
                                                                                <td style="text-align: center;">{{ parseInt((i*200))+parseInt(j+1) }}</td>
                                                                                <td style="text-align: center;">{{ order.unit_name }}</td>
                                                                                <td style="text-align: center;">{{ order.buyer_name }}</td>
                                                                                <td style="text-align: left;">{{ order.stl_no }}</td>
                                                                                <td style="text-align: center;white-space: nowrap;">{{ order.order_code }}</td>
                                                                                <td style="text-align: center;white-space: nowrap;">{{ dateFormat(order.order_delivery_date) }}</td>
                                                                                <td style="text-align: center;">{{ numberFormat(order.order_qty) }}</td>
                                                                                <td style="text-align: center;" v-if="item === 'export'" v-html="addNewLine(order.export_invoice_no)"></td>
                                                                                <td style="text-align: center;">{{ numberFormat(item === 'import' ? order.import_weight : order.export_weight) }}</td>
                                                                            </tr>
                                                                        </template>

                                                                        <tr class="sticky-footer bg-primary">
                                                                            <td :colspan="item === 'export' ? 8 : 7" class="text-right"><strong>Total</strong></td>
                                                                            <td style="text-align: center;"><strong>{{ numberFormat(item === 'import' ? importWeightTotal : exportWeightTotal) }}</strong></td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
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
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);
import moment from 'moment';
export default {
    name: 'ImportExportWeightReport',
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                unit_id:null,
                from_date:null,
                to_date:null,
                stl_id:null,
                order_id:null,
            },
            styleList:[],
            order_list:[],
            activeTab: 'import',
            tabs: ['import', 'export'],
            weightPieChartData:[
                {value: 0, name: 'Import'},
                {value: 0, name: 'Export'}
            ],
            weightBarChartData:[],
        };
    },
    props: ['units','default_unit'],
    mounted() {
        this.refreshTable();
        this.getData();
    },
    computed: {
        importWeightRecords()
        {
            return this.report_data.orders.length > 0 ? this.report_data.orders : [];
        },
        exportWeightRecords()
        {
            return this.report_data.orders.length > 0 ? this.report_data.orders.filter(order => order.export_invoice_no) : [];
        },
        chunkedImportWeightRecords() {
            return _.chunk(this.importWeightRecords, 200);
        },
        chunkedExportWeightRecords() {
            return _.chunk(this.exportWeightRecords, 200);
        },
        importWeightTotal()
        {
            return this.importWeightRecords.length > 0 ? this.importWeightRecords.reduce((acc, order) => acc + parseInt(order.import_weight), 0) : 0;
        },
        exportWeightTotal()
        {
            return this.exportWeightRecords.length > 0 ? this.exportWeightRecords.reduce((acc, order) => acc + parseInt(order.export_weight), 0) : 0;
        },
        // weightRecords()
        // {
        //     return this.report_data.orders.length > 0 ? _.chunk(this.report_data.orders, 200) : [];
        // },
        // importWeightTotal()
        // {
        //     return this.weightRecords.length > 0 ? this.weightRecords.flatMap(item => item).reduce((acc, order) => acc + parseInt(order.import_weight), 0) : 0;
        // },
        // exportWeightTotal()
        // {
        //     return this.weightRecords.length > 0 ? this.weightRecords.flatMap(item => item).reduce((acc, order) => acc + parseInt(order.export_weight), 0) : 0;
        // },
    },
    methods: {

        defaultValueSet()
        {
            this.fields.unit_id = this.default_unit;
            this.fields.from_date =  moment().startOf('year').format('YYYY-MM-DD');
            this.fields.to_date =  moment().endOf('year').format('YYYY-MM-DD');
        },
        refreshTable()
        {
            this.fields = {
                unit_id:null,
                from_date:null,
                to_date:null,
                stl_id:null,
                order_id:null,
            };
            this.defaultValueSet();
            this.styleList = [];
            this.order_list = [];
            this.report_data = {};
        },
        url() {
            // return new URLSearchParams(params).toString();
            const params = new URLSearchParams();
            Object.entries(this.fields).forEach(([key, value]) => {
                if (value !== null && value !== undefined) { // Exclude null or undefined
                    params.append(key, value);
                }
            });
            return params.toString();
        },
        async getData() {
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Please select unit!','error');
            }

            if(!flag)
            {
                this.loader = true;
                this.report_data = {};
                $("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );
                await axios
                    .get('/import-export-weight-report-data', {params:this.fields})
                    .then((res) => {
                        this.loader = false;
                        this.report_data = res.data;
                        this.weightPieChartData = [
                            {value: this.importWeightTotal, name: 'Import'},
                            {value: this.exportWeightTotal, name: 'Export'}
                        ];
                        this.weightBarChartData = res.data.month_year_weight;
                        setTimeout(() => {
                            this.pieChart();
                            this.barChart();
                        }, 500);

                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport() {
            this.$nextTick(() => {
                let reportSection = document.querySelector(`#report-section_${this.activeTab}`);

                if (!reportSection) {
                    console.error("Report section not found for:", this.activeTab);
                    return;
                }

                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/print/commercial/dynamic-report.css"],
                });

                print.render(reportSection);
            });
        },


        excelDownload() {
            this.$nextTick(() => {
                let reportSection = document.querySelector(`#report-section_${this.activeTab}`);

                if (!reportSection) {
                    console.error("Report section not found for:", this.activeTab);
                    return;
                }

                var myBlob = new Blob([reportSection.innerHTML], { type: "application/vnd.ms-excel" });
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download =
                    (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-') : '') +
                    '-' + this.activeTab + "-weight-report.xls";
                a.click();
                setTimeout(() => window.URL.revokeObjectURL(url), 0);
            });
        },


        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.styleList = [];
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            this.styleList = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                            this.order_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },

        pieChart() {
            const pieChartContainer = this.$refs.weightPieChart;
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
                    data: this.weightPieChartData.map(item => item.name),
                },

                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: ['35%', '70%'],
                        center: ['50%', '50%'],
                        data: this.weightPieChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            formattedValue: this.numberFormat(item.value),
                        })),
                        label: {
                            show: true,
                            formatter: params => `${this.numberFormat(params.value)} (KG)`,
                            position: 'inside',
                            color: '#000',
                            fontWeight: 'bold',
                            align: 'center',         // Align text properly outside the chart
                            padding: [5,5],
                            fontSize: 14,
                            // overflow: 'truncate',  // Ensures the text is truncated if it's too long
                            // width: 150,            // Sets a fixed width for the label
                            // ellipsis: '...',       // Adds ellipsis if the text is truncated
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
            chart.setOption(options);
        },
        barChart()
        {
            const chart = echarts.init(this.$refs.weightBarChart);

            const months = this.weightBarChartData.map(item => item.month_year);
            const importWeights = this.weightBarChartData.map(item => item.import_weight);
            const exportWeights = this.weightBarChartData.map(item => item.export_weight);

            const option = {
                tooltip: {
                trigger: "axis",
                axisPointer: { type: "shadow" },
                },
                legend: {
                data: ["Import Weight", "Export Weight"],
                bottom: 0,
                },
                grid: {
                left: "3%",
                right: "4%",
                bottom: "10%",
                containLabel: true,
                },
                xAxis: {
                type: "category",
                data: months,
                // axisLabel: {
                //     rotate: 45,
                // },
                },
                yAxis: {
                    type: "value",
                    name: "Weight (KG)",
                },
                series: [
                {
                    name: "Import Weight",
                    type: "bar",
                    data: importWeights,
                    itemStyle: { color: "#eb9f5b" },
                    label: {
                            show: true, // Show the labels
                            formatter: params => `${this.numberFormat(params.value)}`, // Format the label value
                            position: 'top', // Position labels at the top of each bar
                            fontSize: 11, // Font size for the labels
                            color: '#000', // Color of the labels
                            backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                            borderRadius: 5, // Rounded corners for the background
                            borderWidth: 0.2, // Border width
                            borderColor: 'rgba(0, 0, 0, 0.5)', // Border color
                            padding: [4, 6], // Padding for the label text
                        },
                },
                {
                    name: "Export Weight",
                    type: "bar",
                    data: exportWeights,
                    itemStyle: { color: "#1e78b4" },
                    label: {
                            show: true, // Show the labels
                            formatter: params => `${this.numberFormat(params.value)}`, // Format the label value
                            position: 'top', // Position labels at the top of each bar
                            fontSize: 11, // Font size for the labels
                            color: '#000', // Color of the labels
                            backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                            borderRadius: 5, // Rounded corners for the background
                            borderWidth: 0.2, // Border width
                            borderColor: 'rgba(0, 0, 0, 0.5)', // Border color
                            padding: [4, 6], // Padding for the label text
                        },
                },
                ],
            };

            chart.setOption(option);
            window.addEventListener("resize", () => {
                chart.resize();
            });
        },
        addNewLine(invoices)
        {
            // Split the invoices string by ', '
            let parts = invoices.split(', ');

            // Define the threshold for new line insertion
            // let threshold = containsMBLorHBL ? 2 : 3;
            let threshold = 3;

            // Join the parts array, adding a newline after every threshold element
            let result = parts.reduce((acc, cur, index) => {
            // Add current part to the accumulator
            acc += cur.trim();

            // Add newline after every threshold element
            if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                acc += '<br>';
            } else {
                acc += ', ';
            }

            return acc;
            }, '');

            return result;
        }
    },

};
</script>

<style scoped>
.show-print{
    display: none;
}
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-footer{
    position:sticky;
    bottom:0px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}

th, td{
    vertical-align: middle !important;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.unit-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
    width: 240px;
}
.amount-head{
    position: absolute;
    top: -2px;
    left: 1px !important;
    height: 15px;
    width: 30px;
    background: white;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
.custom-table th,
.custom-table td{
    font-size: 11px !important;
}
</style>

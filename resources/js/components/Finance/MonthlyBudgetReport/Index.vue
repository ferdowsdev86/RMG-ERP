<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-4 offset-md-3">
                            <div class="form-group has-float-label select-search-group has-required">
                                <v-select
                                    v-model="fields.unit_id"
                                    :options="units"
                                    label="hr_unit_name"
                                    :reduce="(unit) => unit.hr_unit_id"
                                    placeholder="Choose Unit..."
                                ></v-select>
                                <label for="unit"> Unit </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-primary mr-3" @click="getData" title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-md btn-danger" @click="refreshTable" title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
                        <div class="col-md-12 p-0" id="report-section-container">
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
                                    <div class="panel">
                                        <div class="panel-body" id="report-section">
                                            <div class="headline">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 28%;text-align: left;">
                                                                <button type="button" class="btn btn-md btn-warning mr-2 hidden-print" @click="printReport"><i class="fa fa-print"></i></button>
                                                                <button type="button" class="btn btn-md btn-success mr-2 hidden-print" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button>
                                                            </td>
                                                            <td colspan="5" style="text-align: center;padding: 0;width: 50%;">
                                                                <template v-if="report_data.unit_id">
                                                                    <h4 class="unit_name" style="font-weight:bold;margin: 0;" v-if="report_data.unit_id === -1">All Unit</h4>
                                                                    <h4 class="unit_name" style="font-weight:bold;margin: 0;" v-else>{{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}</h4>
                                                                </template>

                                                            </td>
                                                            <td style="width: 22%;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="5" style="text-align: center;padding: 0;">
                                                                <h5 class="report_name" style="font-weight:bold;margin: 0;">Monthly Budget Report</h5>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="5" style="text-align: center;padding: 0;">
                                                                <h6 class="date_range" style="font-weight:bold;margin: 0 0 5px 0;">Date: {{ fields.from_date && fields.to_date ? dateFormat(fields.from_date)+' To '+dateFormat(fields.to_date) : '' }}</h6>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0">
                                                <table class="table table-bordered table-hover table-sm" border="1" style="width:100%;">
                                                    <thead>
                                                        <tr>
                                                            <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Account Head</th>
                                                            <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;" v-for="(month,i) in report_data.months" :key="i">{{ month.month_name }}</th>
                                                            <th class="sticky-head bg-primary text-white" style="text-align: center;white-space: nowrap;">Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                            <tr>
                                                                <td><b>Shipment Value</b></td>
                                                                <td style="text-align: right;white-space: nowrap;font-weight: bold;" v-for="(month,i) in report_data.months" :key="i">{{ report_data.reservation_data[month.month_year].shipment_value }}</td>
                                                                <td style="text-align: right;white-space: nowrap;font-weight: bold;">{{ Object.values(report_data.reservation_data).reduce((total,{shipment_value}) => parseFloat(total)+parseFloat(shipment_value||0),0) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Less: Cost Of Material</b></td>
                                                                <td style="text-align: right;white-space: nowrap;font-weight: bold;" v-for="(month,i) in report_data.months" :key="i">{{ report_data.reservation_data[month.month_year].material_cost }}</td>
                                                                <td style="text-align: right;white-space: nowrap;font-weight: bold;">{{ Object.values(report_data.reservation_data).reduce((total,{material_cost}) => parseFloat(total)+parseFloat(material_cost||0),0) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="background: #daffda;"><b>Total Earning</b></td>
                                                                <td style="background: #daffda;text-align: right;white-space: nowrap;font-weight: bold;" v-for="(month,i) in report_data.months" :key="i">{{ report_data.reservation_data[month.month_year].total_eraning }}</td>
                                                                <td style="background: #daffda;text-align: right;white-space: nowrap;font-weight: bold;">{{ Object.values(report_data.reservation_data).reduce((total,{total_eraning}) => parseFloat(total)+parseFloat(total_eraning||0),0) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="background: #ffc9c7"><b>Total Expense</b></td>
                                                                <td style="background: #ffc9c7;text-align: right;white-space: nowrap;font-weight: bold;" v-for="(month,i) in report_data.months" :key="i">{{ report_data.expense_data[month.month_year] }}</td>
                                                                <td style="background: #ffc9c7;text-align: right;white-space: nowrap;font-weight: bold;">{{ Object.values(report_data.expense_data).reduce((total,expense) => parseFloat(total)+parseFloat(expense||0),0) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td style="background: #d2f4ff;"><b>Operating Profit/Loss</b></td>
                                                                <td style="background: #d2f4ff;text-align: right;white-space: nowrap;font-weight: bold;" v-for="(month,i) in report_data.months" :key="i" :style="parseFloat(report_data.reservation_data[month.month_year].total_eraning || 0) - parseFloat(report_data.expense_data[month.month_year]||0) < 0 ? 'color:red;' : ''">{{ parseFloat(report_data.reservation_data[month.month_year].total_eraning || 0) - parseFloat(report_data.expense_data[month.month_year]||0) }}</td>
                                                                <td style="background: #d2f4ff;text-align: right;white-space: nowrap;font-weight: bold;" :style="parseFloat(Object.values(report_data.reservation_data).reduce((total,{total_eraning}) => parseFloat(total)+parseFloat(total_eraning||0),0))  - parseFloat(Object.values(report_data.expense_data).reduce((total,expense) => parseFloat(total)+parseFloat(expense||0),0)) < 0 ? 'color:red;' : ''">{{ parseFloat(Object.values(report_data.reservation_data).reduce((total,{total_eraning}) => parseFloat(total)+parseFloat(total_eraning||0),0))  - parseFloat(Object.values(report_data.expense_data).reduce((total,expense) => parseFloat(total)+parseFloat(expense||0),0)) }}</td>
                                                            </tr>

                                                            <tr><td :colspan="report_data.months.length+2" style="border-left: 1px solid white;border-right: 1px solid white;border-bottom: 1px solid white;height: 30px;"></td></tr>
                                                            <tr><td :colspan="report_data.months.length+2" style="font-size:16px;background: #e9e9e9;border-left: 1px solid white;border-right: 1px solid white;"><b style="font-size:16px;">Head Wise Expense</b></td></tr>

                                                            <tr v-for="(ledger,i) in report_data.expense_ledger_data" :key="i+'_l'">
                                                                <td style="text-transform: capitalize;"><b style="text-transform: capitalize;">{{ ledger.name }}</b></td>
                                                                <td style="text-align: right;white-space: nowrap;" v-for="(month,j) in report_data.months" :key="i+'_'+j+'_l'">{{ ledger.months[month.month_year] }}</td>
                                                                <td style="text-align: right;white-space: nowrap;"><b>{{ ledger.total_expense }}</b></td>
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
</template>

<script>
import moment from 'moment';
export default {
    name:'MonthlyBudgetReport',
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                unit_id:'',
                from_date:'',
                to_date:''
            },
        };
    },
    props: ['units','from_date','to_date'],
    created() {
        this.units.push({hr_unit_id:-1,hr_unit_name:'All Unit'});
        this.fields.from_date = this.from_date;
        this.fields.to_date = this.to_date;
    },
    computed:{

    },
    methods: {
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
                    .post('/accounting/monthly-budget-data', this.fields)
                    .then((res) => {

                        this.report_data = res.data;
                        this.loader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },

        refreshTable() {
            this.fields.unit_id = null;
            this.report_data = {};
        },

        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_name.replace(/\s+/g, '-') : '')+"-Monthly-Budget-Report-("+(this.dateFormat(this.fields.from_date)+'-To-'+this.dateFormat(this.fields.to_date))+").xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    }
}
</script>

<style scoped>
/* .report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
} */
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.sticky-head2{
    position:sticky;
    bottom:0;
    background: #fff;
}
th, td{
    vertical-align: middle !important;
}
.p-top-30{
    top: 30px !important;
}
</style>

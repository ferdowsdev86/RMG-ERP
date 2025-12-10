<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="custom-input-div">
                                    <template v-for="(unit,i) in units">
                                        <input type="radio" :id="`unit_${i}`" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.unit_id" :value="unit.hr_unit_id"  @change="fields.sub_unit_id = null" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>

                        
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <input type="month" v-model="month" id="month" @change="getFromDate" class="form-control">
                                <label for="month">Month</label>
                            </div>
                        </div>

                        <div class="col-md-2 text-left">
                            <div class="form-group">
                                <button type="button" class="btn btn-sm btn-primary mr-3" @click="getData"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-sm btn-danger" @click="refreshTable"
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
                                    <div class="panel">
                                        <div class="panel-body " id="report-section">
                                            <div class="headline pl-40">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="5"
                                                                style="text-align: center;padding: 0;width: 50%;position: relative;">
                                                                <div style="position: absolute;top: 0;left: 0;">
                                                                    <button type="button"
                                                                    class="btn btn-sm btn-warning mr-2 hidden-print"
                                                                    @click="printReport"><i
                                                                        class="fa fa-print"></i></button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success mr-2 hidden-print"
                                                                    @click="excelDownload"><i
                                                                        class="fa fa-file-excel-o"></i></button>
                                                                </div>
                                                                <h5 class="unit_name"
                                                                    style="font-weight:bold;margin: 0;">{{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}
                                                                </h5>
                                                                
                                                            </td>

                                                        </tr>
                                                        <tr>
                                                            <td colspan="5" style="text-align: center;padding: 0;">
                                                                <h5 class="report_name"
                                                                    style="font-weight:bold;margin: 0;">Operational KPI
                                                                </h5>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                                <td colspan="7" style="text-align: center;padding: 0;">
                                                                    <h6 class="date_range"  style="font-weight:bold;margin: 0 0 5px 0;">Year - {{ report_data.year }}</h6>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="3" style="padding: 0;text-align: left;"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;">Generated At: {{ report_data.generated_at }}</h6></td>

                                                                <td colspan="2" style="padding: 0;text-align: right;"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">Generated By: {{ report_data.generated_by }}</h6></td>
                                                            </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0 pl-40">
                                                <table class="table table-bordered table-hover table-sm custom-table" border="1"
                                                    style="width:100%;">
                                                    <thead>
                                                        <tr >
                                                            <th class="bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;text-align: center;">KPI</th>
                                                           
                                                            <th class="bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-right: none;border-left: none;text-align: center;">
                                                                <b>{{report_data.month}}</b>
                                                            </th>
                                                             <th class="bg-primary text-white"
                                                                style="text-align: right;white-space: nowrap;border-right: none;text-align: center;">
                                                                <b>MTD</b>
                                                            </th>
                                                            <th class="bg-primary text-white"
                                                                style="text-align: left;white-space: nowrap;border-left: none;text-align: center;">
                                                                <b>{{report_data.month}}</b>
                                                            </th>
                                                            <th class="bg-primary text-white"
                                                                style="text-align: right;white-space: nowrap;border-right: none;text-align: center;">
                                                                <b>YTD</b>
                                                            </th>
                                                           
                                                        </tr>
                                                        <tr>
                                                            <th class="font-weight-bold"
                                                                style="text-align: center;white-space: nowrap;" rowspan="2">
                                                                Drivers
                                                            </th>
                                                            <th class="font-weight-bold"
                                                                style="text-align: center;white-space: nowrap;">
                                                                Budget
                                                            </th>
                                                            <th class="font-weight-bold"
                                                                style="text-align: center;white-space: nowrap;">
                                                                Actual
                                                            </th>
                                                            <th class="font-weight-bold"
                                                                style="text-align: center;white-space: nowrap;">
                                                                Budget
                                                            </th>
                                                            <th class="font-weight-bold"
                                                                style="text-align: center;white-space: nowrap;">
                                                                Actual
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                             <th class="font-weight-bold"
                                                                style="text-align: center;white-space: nowrap;">
                                                                Total/Per Unit
                                                            </th>
                                                            <th class="font-weight-bold"
                                                                style="text-align: center;white-space: nowrap;">
                                                                Total/Per Unit
                                                            </th>
                                                            <th class="font-weight-bold"
                                                                style="text-align: center;white-space: nowrap;">
                                                                Total/Per Unit
                                                            </th>
                                                            <th class="font-weight-bold"
                                                                style="text-align: center;white-space: nowrap;">
                                                                Total/Per Unit
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(item,name,i) in report_data.values" :key="i">

                                                            <td style="text-transform: capitalize;">{{ name.replace(/_/g, ' ') }}</td>
                                                            <td style="text-align: center;">
                                                                {{ numberFormat(item.month,item.decimal) }}</td>
                                                            <td style="text-align: center;">
                                                                {{ numberFormat(item.month,item.decimal) }}</td>
                                                            <td style="text-align: center;">
                                                                {{ numberFormat(item.year,item.decimal) }}</td>
                                                            <td style="text-align: center;">
                                                                {{ numberFormat(item.year,item.decimal) }}</td>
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
export default {
    name:'OperationalKPI',
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                unit_id:'',
                from_date:'',
                to_date:''
            },
            month:null,
        };
    },
    props: ['units','report_type'],
    created() {
       this.defaultSetValue();
       if(this.report_type)
       {
            this.fields.unit_id = 1;
            this.getData();
       }
    },
    methods: {
        defaultSetValue()
        {
            this.fields.to_date = moment().subtract(1, 'months').endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.to_date).startOf('year').format('YYYY-MM-DD');
            this.month = moment().subtract(1, 'months').format('YYYY-MM');
        },
        async getData() {
            if(!this.fields.unit_id)
            {
                $.notify('Please select unit!','error');
                return;
            }
            if(!this.month)
            {
                $.notify('Please select month!','error');
                return;
            }

            this.loader = true;
            this.report_data = {};
            if(!this.report_type)
            {
                $("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );
            }
            await axios
                .get('/accounting/operational-kpi-report-data', {params:this.fields})
                .then((res) => {
                    this.loader = false;
                    this.report_data = res.data;
                })
                .catch((err) => {
                     this.loader = false;
                    console.log(err);
                });
            

        },

        refreshTable() {
            this.fields = {
                unit_id:'',
                from_date:'',
                to_date:''
            };
            this.defaultSetValue();
            this.report_data = {};
        },
        getFromDate()
        {
            this.fields.to_date =  moment().subtract(1, 'months').format('YYYY-MM') === this.month ? moment().subtract(1, 'months').endOf('month').format('YYYY-MM-DD') : moment(this.month, 'YYYY-MM').endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.to_date).startOf('year').format('YYYY-MM-DD');
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        numberFormat(value,decimal=0)
        {
            return new Intl.NumberFormat('en-IN', {minimumFractionDigits: decimal}).format(value);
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
            a.download = (report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_short_name : '')+"-Operational-KPI-Report.xls";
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
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head-bottom{
    position:sticky;
    top:29px;
    color: #fff;
    background: #089bab;
    z-index: 999;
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
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.cursor-pointer{cursor: pointer;position: absolute;left: -45px;}
.fs-18{font-size: 18px;}
.pl-40{padding-left: 40px !important;}
.table-bordered th, .table-bordered td {
    border: 1px solid #888;
}
.ledger-text{cursor: pointer;}
.checkbox-container {
  display: block;
  margin-bottom: 10px;
}
.custom-table th,.custom-table td,.custom-table b,.custom-table strong,.custom-table span {
    white-space: nowrap !important;
    font-size: 13px !important;
    padding: 0px 2px !important;
}
</style>

<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group has-float-label select-search-group has-required">
                                <v-select
                                    v-model="fields.unit_id"
                                    :options="units"
                                    label="hr_unit_short_name" id="unit_id"
                                    :reduce="(unit) => unit.hr_unit_id"
                                    placeholder="Select Please..."
                                ></v-select>
                                <label for="unit_id"> Unit </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group has-float-label select-search-group">
                                <v-select
                                    v-model="fields.supplier"
                                    :options="suppliers" id="supplier"
                                    placeholder="Select Please..."
                                ></v-select>
                                <label for="supplier">Supplier</label>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.from_date" :max="current_date" id="form_date" class="form-control">
                                <label for="form_date">From Date </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label has-required">
                                <input type="date" v-model="fields.to_date" :max="current_date" id="to_date" @change="setToDate" class="form-control">
                                <label for="to_date">To Date </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-primary mr-3" @click="getReportData" title="Search"><i class="fa fa-search"></i></button>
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
                                <div class="col-md-12" v-if="Object.keys(reportData).length > 0">
                                    <div class="panel">
                                        <div class="panel-body" id="report-section">
                                            <div class="headline">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 28%;text-align: left;">
                                                                <button type="button" class="btn btn-md btn-warning mr-2 hidden-print" @click="printReport"><i class="fa fa-print"></i></button>
                                                                <button type="button" class="btn btn-md btn-success mr-2 hidden-print" @click="excelDownload"><i class="fa fa-file-excel-o"></i></button>
                                                                <!-- <button type="button" class="btn btn-md text-white hidden-print" style="background: darkred;"><i class="fa fa-file-pdf-o"></i></button> -->
                                                            </td>
                                                            <td style="text-align: center;padding: 0;width: 50%;">
                                                                <h4 class="unit_name" style="font-weight:bold;margin: 0;">{{ units?.find(u => parseInt(u.hr_unit_id) === parseInt(report_data.unit_id))?.hr_unit_name }}</h4>
                                                            </td>
                                                            <td style="width: 22%;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td style="text-align: center;padding: 0;">
                                                                <h5 class="report_name" style="font-weight:bold;margin: 0;">
                                                                    SUPPLIER CASH LEDGER REPORT
                                                                </h5>
                                                                <h6 style="font-weight:bold;margin: 0;">({{ report_data.supplier }})</h6>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td style="padding: 0;text-align: left;"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;">Generated At: {{ report_data.generated_at }}</h6></td>
                                                            <td style="text-align: center;padding: 0;">
                                                                <h6 class="date_range" style="font-weight:bold;margin: 0 0 5px 0;">Date: {{ report_data.from_date && report_data.to_date ? dateFormat(report_data.from_date)+' To '+dateFormat(report_data.to_date) : '' }}</h6>
                                                            </td>
                                                            <td style="padding: 0;text-align: right;"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">Generated By: {{ report_data.generated_by }}</h6></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0">
                                                <table class="table table-bordered table-hover table-sm" border="1" style="width:100%;">
                                                    <thead>
                                                        <tr class="sticky-head bg-primary">
                                                            <th style="text-align: center;white-space: nowrap;">Date</th>
                                                            <th style="text-align: center;white-space: nowrap;">Reference</th>
                                                            <th style="text-align: center;white-space: nowrap;">Cost Center</th>
                                                            <th style="text-align: center;white-space: nowrap;">Ledger</th>
                                                            <th style="text-align: center;white-space: nowrap;">Narration</th>
                                                            <th style="text-align: center;white-space: nowrap;">Amount (BDT)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="reportData.length > 0">
                                                            <template v-for="(chunk,i) in reportData">
                                                                <tr v-for="(entry,j) in chunk" :key="i+'_'+j">
                                                                    <td style="white-space: nowrap;vertical-align: top !important;">{{ dateFormat(entry.date) }}</td>
                                                                    <td style="white-space: nowrap;vertical-align: top !important;">{{ entry.code }}</td>
                                                                    <td style="white-space: nowrap;vertical-align: top !important;">{{ entry.cost_center }}</td>
                                                                    <td style="vertical-align: top !important;">{{ entry.coa_name }}</td>
                                                                    <td style="text-align: left;word-wrap: break-word; word-break: break-word;vertical-align: top !important;">{{ entry.narration }}</td>
                                                                    <td style="text-align: right;vertical-align: top !important;">{{ numberFormat(entry.amount) }}</td>
                                                                </tr>
                                                            </template>
                                                            <tr>
                                                                <td colspan="5" style="text-align: right;"><b>Grand Total</b></td>
                                                                <td style="text-align: right;"><b>{{ numberFormat(totalAmount) }}</b></td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr><td colspan="6" style="text-align: center;font-weight: bold;color: red;">No Records Available</td></tr>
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
                </div>
            </div>
        </div>
        <PaymentJournal v-if="journalModal" :item="journal_data" :entry_ids="entry_ids" :vat_tax="vat_tax_journal_data" @hideModal="journalModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import PaymentJournal from "./../../Bill-Booking/PaymentJournal.vue";
export default {
    name:'SupplierCashLedger',
    components:{PaymentJournal},
    data() {
        return {
            loader:false,
            journalModal:false,
            subCostCenterToggle:"",
            journal_data:{},
            vat_tax_journal_data:{},
            entry_ids:{},
            report_data:{},
            fields:{
                unit_id:'',
                supplier:'',
                from_date:'',
                to_date:''
            },
            current_date:null
        };
    },
    props: ['units','suppliers'],
    created() {
        this.current_date = moment().format('YYYY-MM-DD');
        this.fields.unit_id = -1;
    },
    computed:{
        reportData()
        {
            if(Object.keys(this.report_data).length)
            {
                return _.chunk(this.report_data.results,100);
            }
            return {};
        },
        totalAmount()
        {
            return Object.keys(this.report_data).length ? this.report_data.results.reduce((total,{amount}) => parseFloat(total)+parseFloat(amount),0) : 0;
        }
    },
    methods: {

        async getReportData() {
            let flag = 0;
            if(!this.fields.supplier)
            {
                flag++;
                $.notify('Please select supplier!','error');
            }

            if(!this.fields.from_date)
            {
                flag++;
                $.notify('Please select from date!','error');
            }
            if(!this.fields.to_date)
            {
                flag++;
                $.notify('Please select to date!','error');
            }
            if(flag === 0)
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
                    .post('/accounting/supplier-cash-ledger-data', this.fields)
                    .then((res) => {
                        this.loader = false;
                        this.report_data = res.data;
                        // this.processReportDataInChunks();
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },

        refreshTable() {
            for (let keyIndex in this.fields) {
                if (this.fields.hasOwnProperty(keyIndex)) {
                    this.fields[keyIndex] = "";
                }
            }
            this.report_data = {};
        },
        setToDate() {
            if (this.fields.from_date && this.fields.to_date) {
                if (
                    Date.parse(this.fields.to_date) <
                    Date.parse(this.fields.from_date)
                ) {
                    this.fields.to_date = '';
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-BD', {
                style: 'currency',
                currency: 'BDT',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(value);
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
            a.download = (parseInt(this.report_data.unit_id) > 0 ? this.report_data.unit_name.replace(/\s+/g, '-') : 'All-Unit')+"-"+this.report_data.supplier.replace(/\s+/g, '-')+"-Case-Ledger-Report-("+(this.dateFormat(this.report_data.start_date)+'-To-'+this.dateFormat(this.report_data.end_date))+").xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    }
}
</script>

<style scoped>
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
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
.text-center{
    text-align: center !important;
}
.cursor-pointer{
    cursor: pointer;
}
</style>

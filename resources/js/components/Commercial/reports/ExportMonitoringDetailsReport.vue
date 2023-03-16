<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Details Report</h5>
                        </div>
                        <div class="col-md-4 text-right">
                                <button
                                type="button"
                                class="btn btn-sm btn-primary hidden-print"
                                @click="printReport()"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Print Report"
                                style="font-size: 14px"
                            >
                                <i class="las la-print"></i>
                            </button>
                            <button @click="excelExportMonitoringDetailsReporDownload" type="button"
                                class="btn btn-sm btn-info hidden-print"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Excel Download"
                                style="font-size: 14px"
                            >
                                <i class="fa fa-file-excel-o"></i>
                            </button>

                        </div>
                    </div>

                </div>
                <div class="modal-body" id="printExportMonitoringDetailsReport">
                    <div class="row m-0">
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">

                                <tbody>
                                    <tr>
                                        <td class="text-center" colspan="12" style="border:1px solid white;text-align: center;">
                                            <h5 style="font-weight:bold;margin: 0;text-transform: uppercase;">Export Monitoring {{ report_data.stage }} stage</h5>
                                        </td>
                                    </tr>
                                    <template v-if="report_data.buyer">
                                        <tr>
                                            <td :colspan="colspan1" style="border:1px solid white !important;">Buyer: <b>{{ report_data.buyer }}</b></td>
                                            <td :colspan="colspan2" style="border:1px solid white !important;">Run Time: {{report_data.run_time}}</td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td :colspan="colspan2" style="border:1px solid white !important;">Run Time: {{report_data.run_time}}</td>
                                        </tr>
                                    </template>
                                    <tr><td :colspan="colspan2" style="border-top:1px solid white !important;border-left:1px solid white !important;border-right:1px solid white !important;"></td></tr>
                                    <template v-if="report_data.stage === 'dm'">
                                        <template v-if="!report_data.buyer">

                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td><b>FILE NO.</b></td>
                                                <td><b>INVOICE NO.</b></td>
                                                <td><b>COUNTRY</b></td>
                                                <td><b>QTY</b></td>
                                                <td><b>PKG</b></td>
                                                <td><b>VALUE</b></td>
                                                <td><b>DM</b></td>
                                                <td><b>DP</b></td>
                                            </tr>
                                            <template v-if="Object.values(report_data.files.length) > 0">
                                                <template v-for="(file,i) in Object.values(report_data.files)">
                                                    <tr v-for="(invoice,j) in Object.values(file.invoices)" :key="i+'_'+j">
                                                        <td style="text-align: center;" :rowspan="Object.values(file.invoices).length" v-if="j === 0">{{ file.file_no }}</td>
                                                        <td style="text-align: center;">{{ invoice.serial }}</td>
                                                        <td>{{ invoice.invoice_no }}</td>
                                                        <td>{{ invoice.country }}</td>
                                                        <td style="text-align: center;">{{ invoice.qty }}</td>
                                                        <td style="text-align: center;">{{ invoice.ctn_qty }}</td>
                                                        <td style="text-align: right;">{{ invoice.value }}</td>
                                                        <td style="text-align: center;">{{ invoice.invoice_date }}</td>
                                                        <td style="text-align: center;">{{ invoice.days_count }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </template>
                                    </template>
                                    <template v-if="report_data.stage === 'xf'">

                                    </template>
                                    <template v-if="report_data.stage === 'xbd'">

                                    </template>
                                    <template v-if="report_data.stage === 'sfp'">

                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "ExportMonitoringDetailsReport",
    props: ["report_data"],
    data() {
        return {
            colspan1:1,
            colspan2:1,
        };
    },
    created(){

    },
    methods: {
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/dad-report.css",
                ],
            });

            print.render(document.getElementById("printExportMonitoringDetailsReport"));
        },
        excelExportMonitoringDetailsReporDownload() {
            var myBlob =  new Blob( [$("#printExportMonitoringDetailsReport").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "export.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style scoped>
  .sticky-head2{
    position: sticky;
    top:0px;
    z-index: 999;
  }
</style>

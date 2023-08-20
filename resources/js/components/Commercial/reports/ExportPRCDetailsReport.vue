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
                            <table class="table table-borderless table-sm">
                                <tbody>
                                    <tr>
                                        <td colspan="13" style="text-align:center;"><h3 style="font-size:18px;font-weight:bold;margin:0;">EXPORT PRC DETAILS REPORT</h3></td>
                                    </tr>
                                    <tr>
                                        <td colspan="13" style="text-align:center;"><b>DATE: </b> {{ report_data.data.start_date+' TO '+report_data.data.end_date }}
                                            <template v-if="report_data.date_type === 1"> (Invoice Date)</template>
                                            <template v-if="report_data.date_type === 2"> (BL Date)</template>
                                            <template v-if="report_data.date_type === 3"> (RDT)</template>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" style="text-align: left;border:1px solid white;"><b>Unit: </b>{{ report_data.unit }}</td>
                                        <td colspan="5" style="text-align: center;border:1px solid white;"><b>Buyer: </b>{{ report_data.buyers }}</td>
                                        <td colspan="4" style="text-align: right;border:1px solid white;"><b>Bank: </b>{{ report_data.banks }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered table-sm">

                                <thead>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">Sl</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">FILE</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">BANK</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">BUYER</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">INVOICE NO</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">SC/LC NO</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">COUNTRY</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">QTY/DZN</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">{{ report_data.amount_type === 1 ? 'INVOICE' : 'RIM' }} VALUE (USD)</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">
                                        <template v-if="report_data.date_type === 1">Invoice Date</template>
                                        <template v-if="report_data.date_type === 2">BL Date</template>
                                        <template v-if="report_data.date_type === 3">RDT</template>
                                    </th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">EXCHANGE RATE</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;border: 1px solid #dee2e6;">{{ report_data.amount_type === 1 ? 'INVOICE' : 'RIM' }} AMOUNT (BDT)</th>
                                </thead>
                                <tbody>
                                    <template v-if="Object.values(report_data.data.export_data).length > 0">
                                        <tr v-for="(invoice,i) in Object.values(report_data.data.export_data)" :key="i">
                                            <td style="text-align:center;border: 1px solid #dee2e6;">{{ i+1 }}</td>
                                            <td style="text-align:center;border: 1px solid #dee2e6;">{{ invoice.file_no }}</td>
                                            <td style="text-align:center;border: 1px solid #dee2e6;">{{ invoice.bank }}</td>
                                            <td style="text-align:center;border: 1px solid #dee2e6;">{{ invoice.buyer }}</td>
                                            <td style="text-align:center;border: 1px solid #dee2e6;white-space: nowrap;">{{ invoice.invoice_no }}</td>
                                            <td style="text-align:center;border: 1px solid #dee2e6;white-space: nowrap;">{{ invoice.elc_no }}</td>
                                            <td style="text-align:center;border: 1px solid #dee2e6;white-space: nowrap;">{{ invoice.country }}</td>
                                            <td style="text-align:center;border: 1px solid #dee2e6;">{{ parseFloat(invoice.qty_dzn).toFixed(2) }}</td>
                                            <td style="text-align:right;border: 1px solid #dee2e6;">{{ report_data.amount_type === 1 ? parseFloat(invoice.value).toLocaleString('en-US') :  parseFloat(invoice.rim_value).toLocaleString('en-US')  }}</td>
                                            <td style="text-align:center;white-space: nowrap;border: 1px solid #dee2e6;">
                                                <template v-if="report_data.date_type === 1">{{ invoice.invoice_date }}</template>
                                                <template v-if="report_data.date_type === 2">{{ invoice.bl_date }}</template>
                                                <template v-if="report_data.date_type === 3">{{ invoice.rdt }}</template>
                                            </td>
                                            <td style="text-align:right;border: 1px solid #dee2e6;">{{ invoice.exrate }}</td>
                                            <td style="text-align:right;border: 1px solid #dee2e6;">{{ report_data.amount_type === 1 ? parseFloat(invoice.value_bdt).toLocaleString('en-US') : parseFloat(invoice.amount_bdt).toLocaleString('en-US')  }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="7" style="border: 1px solid #dee2e6;"><b>Total</b></td>
                                            <td style="text-align:center;border: 1px solid #dee2e6;"><b>{{ report_data.data.qty_dzn }}</b></td>
                                            <td style="text-align:right;border: 1px solid #dee2e6;"><b>{{ report_data.amount_type === 1 ? report_data.data.inv_value : report_data.data.amount_usd }}</b></td>
                                            <td colspan="2" style="border: 1px solid #dee2e6;"></td>
                                            <td style="text-align:right;border: 1px solid #dee2e6;"><b>{{ report_data.amount_type === 1 ? report_data.data.value_bdt : report_data.data.amount_bdt }}</b></td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr><td colspan="13" style="text-align: center;color: red;border: 1px solid #dee2e6;">NO DATA AVAILABLE</td></tr>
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
    name: "ExportPRCDetailsReport",
    props: ["report_data"],
    data() {
        return {

        };
    },
    mounted(){


    },
    methods: {
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/export-monitoring.css",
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
            a.download = `export-monitoring-${this.report_data.stage}-stage.xls`;
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style scoped>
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
.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
  .sticky-head{
    position: sticky;
    top:63px;
    z-index: 999;
  }
</style>

<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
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
                                        <td colspan="11" style="text-align:center;"><h3 style="font-size:18px;font-weight:bold;margin:0;">EXPORT ELC DETAILS REPORT</h3></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6"><b>ELC NO: </b>{{ report_data.elc_no }}</td>
                                        <td colspan="5" style="text-align:right;"><b>ELC DATE: </b>{{ report_data.elc_date }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="6"><b>BUYER: </b>{{ report_data.buyer }}</td>
                                        <td colspan="5" style="text-align:right;"><b>FILE NO: </b>{{ report_data.file_no }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered table-sm">

                                <thead>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Sl</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">PO NO.</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">ORDER NO</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">STYLE NO</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">COUNTRY</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">PO EX-FTY</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">INVOICE NO</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">EXPORT EX-FTY</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">PO QTY</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">PO VALUE</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">EXPORT QTY</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">EXPORT VALUE</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">QTY DUE</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">VALUE DUE</th>
                                </thead>
                                <tbody>
                                    <template v-if="Object.values(report_data.master_data).length > 0">
                                        <template v-for="(amend,amend_no) in report_data.master_data">
                                            <tr :key="amend_no">
                                                <td colspan="7"><b>Amend No.: </b>{{ amend_no }}</td>
                                                <td colspan="4" style="text-align:right;"><b>Amend Value: </b>${{ amend.total_value }}</td>
                                                <td colspan="3" style="text-align:right;"><b>Amend Remaining Value: </b>${{ parseFloat(amend.total_value) - parseFloat(amend.export_value || 0) }}</td>
                                            </tr>
                                            <tr v-for="(po,i) in amend.po_list" :key="amend_no+'_'+i" :style="parseFloat(po.export_qty) > 0 ? 'background:rgb(197 255 192);' : ''">
                                                <td style="text-align:center;">{{ i+1 }}</td>
                                                <td style="text-align:center;white-space: nowrap;">{{ po.po_no }}</td>
                                                <td style="text-align:center;white-space: nowrap;">{{ po.order_code }}</td>
                                                <td style="text-align:center;white-space: nowrap;">{{ po.stl_no }}</td>
                                                <td style="text-align:center;">{{ po.cnt_name }}</td>
                                                <td style="text-align:center;">{{ po.po_ex_fty }}</td>
                                                <td style="text-align:center;">{{ po.invoice_no }}</td>
                                                <td style="text-align:center;">{{ po.export_ex_fty }}</td>
                                                <td style="text-align:center;">{{ po.po_qty }}</td>
                                                <td style="text-align:right;">${{ po.po_value }}</td>
                                                <td style="text-align:center;">{{ po.export_qty }}</td>
                                                <td style="text-align:right;">${{ po.export_value }}</td>
                                                <td style="text-align:center;">{{ po.due_qty }}</td>
                                                <td style="text-align:right;">${{ po.due_value }}</td>
                                            </tr>
                                            <tr :key="amend_no+'_'+Object.values(amend.po_list).length">
                                                <td colspan="8"><b>Amend {{ amend_no }} Total</b></td>
                                                <td style="text-align:center;"><b>{{ amend.po_qty }}</b></td>
                                                <td style="text-align:right;"><b>${{ amend.po_value }}</b></td>
                                                <td style="text-align:center;"><b>{{ amend.export_qty }}</b></td>
                                                <td style="text-align:right;"><b>${{ amend.export_value }}</b></td>
                                                <td style="text-align:center;"><b>{{ amend.due_qty }}</b></td>
                                                <td style="text-align:right;"><b>${{ amend.due_value }}</b></td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td class="bg-primary" colspan="8"><b>Grand Total</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>{{ report_data.po_qty }}</b></td>
                                            <td class="bg-primary" style="text-align:right;"><b>${{ report_data.po_value }}</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>{{ report_data.export_qty }}</b></td>
                                            <td class="bg-primary" style="text-align:right;"><b>${{ report_data.export_value }}</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>{{ report_data.due_qty }}</b></td>
                                            <td class="bg-primary" style="text-align:right;"><b>${{ report_data.due_value }}</b></td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr><td colspan="14" style="text-align: center;color: red;">NO DATA AVAILABLE</td></tr>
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
    name: "ExportElcDetailsReport",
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

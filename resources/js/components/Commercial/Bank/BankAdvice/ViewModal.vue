<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-8 text-left d-flex">
                                <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{item.tracking_code}} Bank Advice Details</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                 <!-- <button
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
                               <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/excel`"
                                    target="_blank"
                                    class="btn btn-sm btn-info hidden-print"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Excel Download"
                                    style="font-size: 14px"
                                >
                                    <i class="fa fa-file-excel-o"></i>
                                </a>
                                <a :href="`/commercial/export/export-entry/download-invoice/${item.id}/pdf`"
                                    target="_blank"
                                    class="btn btn-sm btn-danger hidden-print"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="PDF Download"
                                    style="font-size: 14px"
                                >
                                    <i class="fa fa-file-pdf-o"></i>
                                </a> -->
                            </div>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div style="width:100%;"  id="printArea">
                            <table class="table table-borderless" width="100%">
                                <tbody>
                                    <tr>
                                        <td style="text-transform:uppercase;text-align:center;padding-bottom:10px;">
                                            <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;">Bank Advice</h5>
                                            <p><b>{{ item.invoice_list[0].bank }}</b></br><b>Date : </b>{{ item.bl_date }}</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                             <table class="table table-bordered" id="invoice_table">
                                <tbody>
                                    <tr>
                                        <td><b>Bill No. : </b>{{ item.bill_no }}</td>
                                        <td><b>Bank Name : </b>{{ item.bank_name }}</td>
                                        <td><b>File No. : </b>{{ item.file_no }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>FC (%) : </b>{{ item.fc_percentage }}</td>
                                        <td><b>CD (%) : </b>{{ item.cd_percentage }}</td>
                                        <td><b>FCY (%) : </b>{{ item.fcy_percentage }}</td>

                                    </tr>
                                    <tr>
                                        <td><b>Tax Rate (%) : </b>{{ item.tax_rate }}</td>
                                        <td><b>Rmg (%) : </b>{{ item.rmg_percentage }}</td>
                                        <td><b>Rate : </b>{{ item.dollar_rate }}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="table-responsive">
                                 <table class="table table-bordered" id="invoice_table">
                                    <tbody>
                                    <tr>
                                            <td class="text-center"><b>SL.</b></td>
                                            <td class="text-center"><b>Invoice No.</b></td>
                                            <td class="text-center"><b>Value ($)</b></td>
                                            <td class="text-center"><b>Rim Value ($)</b></td>
                                            <td class="text-center"><b>FC Amount ($)</b></td>
                                            <td class="text-center"><b>CD Amount ($)</b></td>
                                            <td class="text-center"><b>FCY Amount</b></td>
                                            <td class="text-center"><b>Tax At Source (৳)</b></td>
                                            <td class="text-center"><b>Rmg Fund (৳)</b></td>
                                            <td class="text-center"><b>Fcc Charge ($)</b></td>
                                            <td class="text-center"><b>Dad Amount ($)</b></td>
                                            <td class="text-center" style="width:95px;"><b>Disc. Amount($)</b></td>
                                            <td class="text-center" style="width:70px;"><b>Int. Rate (%) ($)</b></td>
                                            <td class="text-center"><b>Int. Amount ($)</b></td>
                                            <td class="text-center"><b>Rate (৳)</b></td>
                                            <td class="text-center"><b>RDT</b></td>
                                        </tr>
                                        <tr v-show="item.invoice_list.length" v-for="(invoice,i) in item.invoice_list" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ invoice.invoice_no }}</td>
                                            <td class="text-right">{{ invoice.invoice_value }}</td>
                                            <td class="text-right">{{ invoice.rim_value }}</td>
                                            <td class="text-right">{{ invoice.fc_amount }}</td>
                                            <td class="text-right">{{ invoice.cd_amount }}</td>
                                            <td class="text-right">{{ invoice.fcy_amount }}</td>
                                            <td class="text-right">{{ invoice.tax_at_source }}</td>
                                            <td class="text-right">{{ invoice.rmg_fund }}</td>
                                            <td class="text-right">{{ invoice.fcc_charge }}</td>
                                            <td class="text-right">{{ invoice.dad_amount }}</td>
                                            <td class="text-right">{{ invoice.discount_amount }}</td>
                                            <td class="text-right">{{ invoice.interest_rate }}</td>
                                            <td class="text-right">{{ invoice.interest_amount }}</td>
                                            <td class="text-right">{{ invoice.rate }}</td>
                                            <td class="text-center">{{ invoice.rdt }}</td>
                                        </tr>
                                        <tr v-show="!item.invoice_list.length">
                                            <td colspan="16" class="text-center text-danger">No Data Available</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2"><b>Total</b></td>
                                            <td class="text-right"><b>{{ item.total_invoice_value }}</b></td>
                                            <td class="text-right"><b>{{ item.total_rim_value }}</b></td>
                                            <td class="text-right"><b>{{ item.total_fc_amount }}</b></td>
                                            <td class="text-right"><b>{{ item.total_cd_amount }}</b></td>
                                            <td class="text-right"><b>{{ item.total_fcy_amount }}</b></td>
                                            <td class="text-right"><b>{{ item.total_tax_at_source }}</b></td>
                                            <td class="text-right"><b>{{ item.total_rmg_fund }}</b></td>
                                            <td class="text-right"><b>{{ item.total_fcc_charge }}</b></td>
                                            <td class="text-right"><b>{{ item.total_dad_amount }}</b></td>
                                            <td class="text-right"><b>{{ item.total_discount_amount }}</b></td>
                                            <td></td>
                                            <td class="text-right"><b>{{ item.total_interest_amount }}</b></td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tfoot>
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
    name:"ViewModal",
    props:['item'],
    created(){
        // console.log(this.item);
    },
    methods: {
        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/export-invoice.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        excelDownloadReport(){
            var url =
                    "data:application/vnd.ms-excel," +
                    encodeURIComponent($("#printArea").html());
                location.href = url;
                return false;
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
#invoice_table th,
#invoice_table td{
    white-space: nowrap;
    font-size: 11px;
}
</style>

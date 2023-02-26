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
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Bank Advise Stage Report</h5>
                        </div>
                        <div class="col-md-4 text-right">
                            <button @click="excelBankAdviseStageReportDownload"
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
                <div class="modal-body" id="printBankAdviseStageReportData">
                    <div class="row m-0">
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">

                                <tbody>
                                    <tr>
                                        <td class="text-center" colspan="9" style="border:1px solid white;text-align: center;">
                                            <h5 style="font-weight:bold;margin: 0;">Bank Advise Stage Report</h5>
                                            <p style="font-weight:bold;margin: 0;">Date: {{ start_date }} To {{ end_date }}</p>
                                            <p style="font-weight:bold;margin: 0;">Total Value: $ {{order_data.bank_advise_stage_orders_total}}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Received Date</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                    </tr>
                                    <template v-if="Object.values(order_data.bank_advise_stage_orders).length > 0">
                                        <template v-for="(data,i) in Object.values(order_data.bank_advise_stage_orders)">
                                            <template v-for="(bank,j) in Object.values(data.banks)">
                                                <tr :key="i+'_'+j+'_'+k" v-for="(inv,k) in Object.values(bank.orders)">
                                                    <td style="border: 1px solid #dee2e6;text-align: center;">{{ inv.fno }}</td>
                                                    <td style="border: 1px solid #dee2e6;text-align: center;">{{ inv.byr }}</td>
                                                    <td style="border: 1px solid #dee2e6;text-align: center;">{{ inv.bnk }}</td>
                                                    <td style="border: 1px solid #dee2e6;">{{ inv.invno }}</td>
                                                    <td style="border: 1px solid #dee2e6;text-align: center;">{{ inv.invdt }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ inv.expected_dt }}</td>
                                                    <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(inv.value).toFixed(2) }}</td>
                                                </tr>
                                            </template>
                                        </template>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="7" class="text-center text-danger"><b>No Data Found</b></td>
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
</template>

<script>
export default {
    name: "BankAdviseStageReport",
    props: ["order_data","start_date","end_date"],
    methods: {
        excelBankAdviseStageReportDownload() {
            var myBlob =  new Blob( [$("#printBankAdviseStageReportData").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "Bank-Advise-Stage-Details-Report.xls";
            a.click();
            //adding some delay in removing the dynamically created link solved the problem in FireFox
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

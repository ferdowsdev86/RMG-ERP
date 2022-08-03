<template>
  <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Bank Acceptance Details
                        </h5>
                        <button type="button" class="close" @click="$emit('hideModal')" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 40px;">
                        <div class="row">
                            <div class="col-sm-12 py-0">
                                <div class="panel-body py-0">

                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Invoice No.</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.invoice_no }}</td>
                                                <td style="border-right:0px !important;"><b>Paid Date</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.payment_date }}</td>
                                                <td style="border-right:0px !important;"><b>File No.</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.file_no }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Bank</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.bank_name }}</td>
                                                <td style="border-right:0px !important;"><b>ILC No.</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.lc_number }}</td>
                                                 <td style="border-right:0px !important;"><b>BBK Reference No.</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.bbk_reference_no }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Bill No.</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.entry_no }}</td>
                                                <td style="border-right:0px !important;"><b>Bill Value</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.payable_amount }}</td>
                                                <td style="border-right:0px !important;"><b>Exchange Rate</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.ex_rate }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Assesment Value</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.assesment_value }}</td>
                                                <td style="border-right:0px !important;"><b>Miscellaneous Cost</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.miscellaneous_cost }}</td>
                                                <td style="border-right:0px !important;"><b>C&F Commission</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.cnf_commission }}</td>
                                            </tr>
                                            <tr>
                                                <td style="border-right:0px !important;"><b>Vat</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.vat }}</td>
                                                <td style="border-right:0px !important;"><b>Part Delivery Charge</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.part_delivery_charge }}</td>
                                                <td style="border-right:0px !important;"><b>Total Paid Amount</b></td>
                                                <td style="border-left:0px !important;"><b>:</b> {{ item.amount }}</td>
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
</template>

<script>
export default {
    name:"ViewModal",
    props:['item'],
    created(){
        // console.log(this.item);    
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
</style>
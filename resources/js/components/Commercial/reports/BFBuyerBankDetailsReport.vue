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
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ buyer }} {{ type }} Bank Details</h5>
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
                            </button> -->
                            <button @click="excelBankDownload"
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
                <div class="modal-body" id="printBankData">
                    <div class="row m-0">
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">

                                <tbody>
                                    <tr>
                                        <td class="text-center" colspan="3" style="border:1px solid white;text-align: center;">
                                            <h5 style="font-weight:bold;margin: 0;">{{ buyer }} {{ type }} Bank Details</h5>
                                            <p style="font-weight:bold;margin: 0;">Date: {{ start_date }} To {{ end_date }}</p>
                                            <p style="font-weight:bold;margin: 0;">Total Value: $ {{parseFloat(total_value).toFixed(2)}}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                    </tr>
                                    <template v-if="Object.values(bank_data).length > 0">
                                            <tr  v-for="(data,i) in Object.values(bank_data)" :key="i">
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ i+1 }}</td>
                                                <td @click="viewReport(data)" style="border: 1px solid #dee2e6;text-align: center;cursor: pointer;">{{ data.bank }}</td>
                                                <td @click="viewReport(data)" style="border: 1px solid #dee2e6;text-align: right;cursor: pointer;">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                            </tr>
                                            <tr class="bg-primary text-white">
                                                <th colspan="2" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total</b></th>
                                                <th style="border: 1px solid #dee2e6;text-align: right;">$ {{parseFloat(total_value).toFixed(2)}}</th>
                                            </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <BankDetailsReport v-if="bankDetailsReport" :bank_order_data="bank_order_data" :start_date="start_date" :end_date="end_date"
         :buyer="buyer" :total_value="bank_total" :bank_po_value="bank_po_value" :bank_value_diff="bank_value_diff" :bank="bank_name" @hideModal="bankDetailsReport = false" />
    </div>
</template>

<script>
import BankDetailsReport from "./BankDetailsReport.vue";
export default {
    name: "BFBuyerDetailsReport",
    props: ["bank_data","start_date","end_date","buyer","type","total_value"],
    components: {
        BankDetailsReport
    },
    data() {
        return {
            bankDetailsReport:false,
            bank_order_data:[],
            bank_total:0,
            bank_po_value:0,
            bank_value_diff:0,
            bank_name:""
        }
    },
    methods: {
        viewReport(data)
        {
            this.bank_order_data = data.orders;
            this.bank_name = data.bank;
            this.bank_total = data.value;
            this.bank_po_value = data.po_value;
            this.bank_value_diff = data.inv_val_diff;
            this.bankDetailsReport = true;
        },
        excelBankDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printBankData").html());
            location.href = url;
            return false;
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

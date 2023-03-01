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
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Buyer Wise Summary</h5>
                        </div>
                        <div class="col-md-4 text-right">
                            <button @click="excelBuyerSummaryDownload"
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
                <div class="modal-body">

                    <div class="row m-0" id="printBuyerData">
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">
                                <tbody>
                                    <tr>
                                        <td class="text-center" colspan="3" style="border:1px solid white;text-align: center;">
                                            <h5 style="font-weight:bold;margin: 0;">Buyer Wise Summary Report</h5>
                                            <p style="font-weight:bold;margin: 0;">Date: {{ start_date }} To {{ end_date }}</p>
                                            <p style="font-weight:bold;margin: 0;">Total Value: $ {{order_data.total}}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Stage</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                    </tr>
                                    <template v-if="Object.values(order_data).length > 0">
                                        <tr v-for="(data,i) in Object.values(order_data.bank_advise_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.bank_advise_stage_orders).length" v-if="i == 0" class="text-center" style="border: 1px solid #dee2e6;">Bank Advise Stage</td>
                                            <td @click="viewBankReport(data.buyer,data.banks,data.value,1)" style="border: 1px solid #dee2e6;cursor: pointer;">{{ data.buyer }}</td>
                                            <td @click="viewBankReport(data.buyer,data.banks,data.value,1)" class="text-right" style="border: 1px solid #dee2e6;text-align: right;cursor: pointer;">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" @click="viewBankReceiveReport()" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Bank Advise Stage Total</b></td>
                                            <td class="text-right" @click="viewBankReceiveReport()" style="border: 1px solid #dee2e6;text-align: right;"><b>${{ order_data.bank_advise_stage_orders_total }}</b></td>
                                        </tr>

                                        <tr v-for="(data,i) in Object.values(order_data.not_received_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.not_received_stage_orders).length" v-if="i == 0" class="text-center" style="border: 1px solid #dee2e6;">Not Receive Stage</td>
                                            <td @click="viewBankReport(data.buyer,data.banks,data.value,2)" style="border: 1px solid #dee2e6;cursor: pointer;">{{ data.buyer }}</td>
                                            <td @click="viewBankReport(data.buyer,data.banks,data.value,2)" class="text-right" style="border: 1px solid #dee2e6;text-align: right;cursor: pointer;">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-right" style="border: 1px solid #dee2e6;text-align: right;">
                                                <b>Not Receive Stage Total (<span style="color:red;cursor: pointer;" title="Not Receive Stage Previous Data" @click="notReceivedStageDetailsReport(2)">{{ order_data.not_received_stage_two_total }}</span> + <span style="color:red;cursor: pointer;" title="Not Receive Stage Current Data"  @click="notReceivedStageDetailsReport(1)">{{ order_data.not_received_stage_one_total }}</span>)</b><br>
                                            </td>
                                            <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>${{ order_data.not_received_stage_orders_total }}</b></td>
                                        </tr>
                                        <tr v-for="(data,i) in Object.values(order_data.transit_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.transit_stage_orders).length" v-if="i == 0" class="text-center" style="border: 1px solid #dee2e6;">Transit Stage</td>
                                            <td @click="viewBankReport(data.buyer,data.banks,data.value,3)" style="border: 1px solid #dee2e6;cursor: pointer;">{{ data.buyer }}</td>
                                            <td @click="viewBankReport(data.buyer,data.banks,data.value,3)" class="text-right" style="border: 1px solid #dee2e6;text-align: right;cursor: pointer;">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Transit Stage Total</b></td>
                                            <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>${{ order_data.transit_stage_orders_total }}</b></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-right text-primary" style="border: 1px solid #dee2e6;text-align: right;"><b>Total</b></td>
                                            <td class="text-right text-primary" style="border: 1px solid #dee2e6;text-align: right;"><b>${{ order_data.buyer_expected_stage_total }}</b></td>
                                        </tr>

                                        <tr><td colspan="3" style="border-left:1px solid white;border-right:1px solid white;height: 20px;"></td></tr>
                                        <tr v-for="(data,i) in Object.values(order_data.po_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.po_stage_orders).length" v-if="i == 0" class="text-center" style="border: 1px solid #dee2e6;">PO Stage</td>
                                            <td @click="viewReport(data.buyer,data.orders,data.value,1)" style="border: 1px solid #dee2e6;cursor: pointer;">{{ data.buyer }}</td>
                                            <td @click="viewReport(data.buyer,data.orders,data.value,1)" class="text-right" style="border: 1px solid #dee2e6;text-align: right;cursor: pointer;">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-right text-primary" style="border: 1px solid #dee2e6;text-align: right;"><b>Total</b></td>
                                            <td class="text-right text-primary" style="border: 1px solid #dee2e6;text-align: right;"><b>${{ order_data.buyer_po_stage_total }}</b></td>
                                        </tr>

                                        <tr><td colspan="3" style="border-left:1px solid white;border-right:1px solid white;height: 20px;"></td></tr>
                                        <tr v-for="(data,i) in Object.values(order_data.order_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.order_stage_orders).length" v-if="i == 0" class="text-center" style="border: 1px solid #dee2e6;">Order Stage</td>
                                            <td @click="viewReport(data.buyer,data.orders,data.value,2)" style="border: 1px solid #dee2e6;cursor: pointer;">{{ data.buyer }}</td>
                                            <td @click="viewReport(data.buyer,data.orders,data.value,2)" class="text-right" style="border: 1px solid #dee2e6;text-align: right;cursor: pointer;">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" class="text-right text-primary" style="border: 1px solid #dee2e6;text-align: right;"><b>Total</b></td>
                                            <td class="text-right text-primary" style="border: 1px solid #dee2e6;text-align: right;"><b>${{ order_data.buyer_order_stage_total }}</b></td>
                                        </tr>

                                        <tr><td colspan="3" style="border-left:1px solid white;border-right:1px solid white;height: 20px;"></td></tr>
                                        <tr class="bg-primary text-white ">
                                            <td colspan="2" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Grand Total</b></td>
                                            <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>${{ order_data.total }}</b></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <BFBuyerDetailsReport v-if="bf_buyerDetailsReport" :order_data="buyer_order_data" :start_date="start_date" :end_date="end_date" :buyer="buyer" :type="type" :total_value="total_value" @hideModal="bf_buyerDetailsReport = false" />
        <BFBuyerBankDetailsReport v-if="bf_buyerbBankDetailsReport" :bank_data="bank_data" :start_date="start_date" :end_date="end_date" :buyer="buyer" :type="bank_report_type" :total_value="total_value" @hideModal="bf_buyerbBankDetailsReport = false" />
        <BankAdviseStageReport v-if="bankAdviseReport" :order_data="order_data" :start_date="start_date" :end_date="end_date"  @hideModal="bankAdviseReport = false" />
        <NotReceivedStageDetailsReport v-if="notReceiveDetailsReport" :not_stage_data="not_stage_data" :start_date="start_date" :end_date="end_date" :type="not_stage_type" :total_value="not_stage_total" :total_po_value="not_stage_total_po_value" :total_diff="not_stage_total_diff" @hideModal="notReceiveDetailsReport = false" />
    </div>
</template>

<script>
import BFBuyerDetailsReport from "./BFBuyerDetailsReport.vue";
import BFBuyerBankDetailsReport from "./BFBuyerBankDetailsReport.vue";
import BankAdviseStageReport from "./BankAdviseStageReport.vue";
import NotReceivedStageDetailsReport from "./NotReceivedStageDetailsReport.vue";
export default {
    name: "BuyerBFSummaryReport",
    props: ["order_data","start_date","end_date"],
    components: {
        BFBuyerDetailsReport,
        BFBuyerBankDetailsReport,
        BankAdviseStageReport,
        NotReceivedStageDetailsReport,
    },
    data() {
        return {
            bf_buyerDetailsReport:false,
            bf_buyerbBankDetailsReport:false,
            notReceiveDetailsReport:false,
            bankAdviseReport:false,
            buyer:"",
            buyer_order_data:[],
            type:"",
            total_value:0,
            total_po_value:0,
            total_value_diff:0,
            bank_data:[],
            bank_report_type:"",
            not_stage_data:[],
            not_stage_total:0,
            not_stage_total_po_value:0,
            not_stage_total_diff:0,
            not_stage_type:""
        }
    },
    methods: {
        viewReport(buyer,order_data,value,type)
        {
            this.buyer = buyer;
            this.buyer_order_data = order_data;
            this.type = type;
            this.total_value = value;
            this.bf_buyerDetailsReport = true;
        },
        viewBankReport(buyer,bank_data,value,type)
        {
            this.buyer = buyer;
            this.bank_data = bank_data;
            if(type === 1)
            {
                this.bank_report_type = "Bank Advise Stage";
            }else if(type === 2)
            {
                this.bank_report_type = "Not Receive Stage";
            }else{
                this.bank_report_type = "Transit Stage";
            }

            this.total_value = value;
            this.bf_buyerbBankDetailsReport = true;
        },
        viewBankReceiveReport(){
            this.bankAdviseReport = true;
        },
        notReceivedStageDetailsReport(type)
        {
            this.not_stage_data = [];
            this.not_stage_total = 0;
            if(type === 1)
            {
                this.not_stage_data = this.order_data.not_received_stage_one;
                this.not_stage_total = this.order_data.not_received_stage_one_total;
                this.not_stage_total_po_value = this.order_data.not_received_stage_one_total_po_value;
                this.not_stage_total_diff = this.order_data.not_received_stage_one_total_diff;
                this.not_stage_type = "Not Receive Stage Current Data";
            }else{
                this.not_stage_data = this.order_data.not_received_stage_two;
                this.not_stage_total = this.order_data.not_received_stage_two_total;
                this.not_stage_total_po_value = this.order_data.not_received_stage_two_total_po_value;
                this.not_stage_total_diff = this.order_data.not_received_stage_two_total_diff;
                this.not_stage_type = "Not Receive Stage Previous Data";
            }
            this.notReceiveDetailsReport = true;
        },
        excelBuyerSummaryDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printBuyerData").html());
            location.href = url;
            return false;
        },
    }
}
</script>

<style scoped>
  .sticky-head2{
    position: sticky;
    top:0px;
    z-index: 999;
  }
</style>

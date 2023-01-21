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
                            </a> -->

                        </div>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="row m-0">
                        <div class="col-md-12 text-center">
                            <p style="font-weight:bold;">Date: {{ start_date }} To {{ end_date }}</p>
                        </div>
                    </div>
                    <div class="row m-0">
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <th class="bg-primary text-white text-center sticky-head2">Stage</th>
                                    <th class="bg-primary text-white text-center sticky-head2">Buyer</th>
                                    <th class="bg-primary text-white text-center sticky-head2">Value</th>
                                </thead>
                                <tbody>
                                    <template v-if="Object.values(order_data).length > 0">
                                        <tr v-for="(data,i) in Object.values(order_data.bank_adivese_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.bank_adivese_stage_orders).length" v-if="i == 0" class="text-center">Bank Advise Stage</td>
                                            <td>{{ data.buyer }}</td>
                                            <td class="text-right">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr v-for="(data,i) in Object.values(order_data.not_received_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.not_received_stage_orders).length" v-if="i == 0" class="text-center">Not Receive Stage</td>
                                            <td>{{ data.buyer }}</td>
                                            <td class="text-right">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr v-for="(data,i) in Object.values(order_data.transit_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.transit_stage_orders).length" v-if="i == 0" class="text-center">Transit Stage</td>
                                            <td>{{ data.buyer }}</td>
                                            <td class="text-right">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr><td colspan="2" class="text-right"><b>Total</b></td><td class="text-right">${{ order_data.buyer_expected_stage_total }}</td></tr>

                                        <tr><td colspan="3" style="border-left:1px solid white;border-right:1px solid white;height: 20px;"></td></tr>
                                        <tr v-for="(data,i) in Object.values(order_data.po_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.po_stage_orders).length" v-if="i == 0" class="text-center">PO Stage</td>
                                            <td>{{ data.buyer }}</td>
                                            <td class="text-right">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr><td colspan="2" class="text-right"><b>Total</b></td><td class="text-right">${{ order_data.buyer_po_stage_total }}</td></tr>

                                        <tr><td colspan="3" style="border-left:1px solid white;border-right:1px solid white;height: 20px;"></td></tr>
                                        <tr v-for="(data,i) in Object.values(order_data.order_stage_orders)" :key="i">
                                            <td :rowspan="Object.values(order_data.order_stage_orders).length" v-if="i == 0" class="text-center">Order Stage</td>
                                            <td>{{ data.buyer }}</td>
                                            <td class="text-right">$ {{ parseFloat(data.value).toFixed(2) }}</td>
                                        </tr>
                                        <tr><td colspan="2" class="text-right"><b>Total</b></td><td class="text-right">${{ order_data.buyer_order_stage_total }}</td></tr>
                                        <tr><td colspan="3" style="border-left:1px solid white;border-right:1px solid white;height: 20px;"></td></tr>
                                        <tr class="bg-primary text-white "><td colspan="2" class="text-right"><b>Grand Total</b></td><td class="text-right">${{ order_data.total }}</td></tr>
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
    name: "BuyerBFSummaryReport",
    props: ["order_data","start_date","end_date"],
    mounted() {
        console.log('ok');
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

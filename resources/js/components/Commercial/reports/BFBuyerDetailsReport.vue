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
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ buyer }} {{ type === 1 ? 'PO Stage Details' : 'Order Stage Details' }}</h5>
                        </div>
                        <div class="col-md-4 text-right">
                                <button v-if="type === 1"
                                type="button"
                                class="btn btn-sm btn-primary hidden-print"
                                @click="showPoCodeUpdateModal = true"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Print Report"
                                style="font-size: 14px"
                            >
                                <i class="fa fa-plus-circle"></i>
                            </button>
                            <button @click="excelPODownload"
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
                <div class="modal-body" id="printPOData">
                    <div class="row m-0">
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">

                                <tbody>
                                    <tr>
                                        <td class="text-center" :colspan="type === 1 ? 8 : 6" style="border:1px solid white;text-align: center;">
                                            <h5 style="font-weight:bold;margin: 0;">{{ buyer }} {{ type === 1 ? 'PO Stage Details' : 'Order Stage Details' }}</h5>
                                            <p style="font-weight:bold;margin: 0;">Date: {{ start_date }} To {{ end_date }}</p>
                                            <p style="font-weight:bold;margin: 0;">Total Value: $ {{parseFloat(total_value).toFixed(2)}}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <!-- <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th> -->
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Quantity</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="type === 2">Delivery Date</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="type === 2">Expected Receive Date</th>
                                        <!-- <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">FOB</th> -->
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="type === 2">Value</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="type === 1">PO No.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="type === 1">PO Quantity</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="type === 1">PO Delivery Date</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="type === 1">Expected Receive Date</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="type === 1">Value</th>
                                    </tr>
                                    <template v-if="Object.values(order_data).length > 0">
                                        <template v-for="(data,i) in Object.values(order_data)">
                                            <template v-if="parseInt(data.total_po) > 0">
                                                <tr v-for="(po,k) in data.po_list" :key="i+'_'+k">
                                                    <!-- <td class="text-center" style="border: 1px solid #dee2e6;">{{ i+1 }}</td> -->
                                                    <td style="border: 1px solid #dee2e6;">{{ data.buyer }}</td>
                                                    <td style="border: 1px solid #dee2e6;">{{ data.order_code }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ data.order_qty }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;"  v-if="type === 2">{{ data.order_delivery_date }}</td>
                                                    <td class="text-center" v-if="type === 2" style="border: 1px solid #dee2e6;"></td>
                                                    <!-- <td class="text-right">{{ data.order_fob }}</td> -->
                                                    <td class="text-right" v-if="type === 2" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(data.order_value).toFixed(2) }}</td>
                                                    <td v-if="type === 1" style="border: 1px solid #dee2e6;">{{ po.erp_po }}</td>
                                                    <td v-if="type === 1" class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_qty }}</td>
                                                    <td v-if="type === 1" class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_delivery_date }}</td>
                                                    <td v-if="type === 1" class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.exp_date }}</td>
                                                    <td v-if="type === 1" class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(po.po_value).toFixed(2) }}</td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr :key="i">
                                                    <!-- <td style="border: 1px solid #dee2e6;">{{ i+1 }}</td> -->
                                                    <td style="border: 1px solid #dee2e6;">{{ data.buyer }}</td>
                                                    <td style="border: 1px solid #dee2e6;">{{ data.order_code }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ data.order_qty }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;"  v-if="type === 2">{{ data.order_delivery_date }}</td>
                                                    <td class="text-center" v-if="type === 2" style="border: 1px solid #dee2e6;text-align: center;">{{ data.exp_date }}</td>
                                                    <!-- <td class="text-right">{{ data.order_fob }}</td> -->
                                                    <td class="text-right"  v-if="type === 2" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(data.order_value).toFixed(2) }}</td>
                                                    <td v-if="type === 1" style="border: 1px solid #dee2e6;"></td>
                                                    <td v-if="type === 1" style="border: 1px solid #dee2e6;"></td>
                                                    <td v-if="type === 1" style="border: 1px solid #dee2e6;"></td>
                                                    <td v-if="type === 1" style="border: 1px solid #dee2e6;"></td>
                                                </tr>
                                            </template>
                                        </template>
                                        <tr class="bg-primary text-white">
                                            <th :colspan="type === 1 ? 7 : 5" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total</b></th>
                                            <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{parseFloat(total_value).toFixed(2)}}</th>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td :colspan="type === 1 ? 8 : 6" class="text-center text-danger"><b>No Data Found</b></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <OraclePOCodeUpdate v-if="showPoCodeUpdateModal" @hideModal="showPoCodeUpdateModal = false" />
    </div>
</template>

<script>
import OraclePOCodeUpdate from "./OraclePOCodeUpdate.vue";
export default {
    name: "BFBuyerDetailsReport",
    props: ["order_data","start_date","end_date","buyer","type","total_value"],
    components: {
        OraclePOCodeUpdate
    },
    data() {
      return {
        showPoCodeUpdateModal: false,
      };
    },
    methods: {
        excelPODownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printPOData").html());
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

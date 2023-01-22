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
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ type }}</h5>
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
                            <button @click="excelNotReceivedDownload"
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
                <div class="modal-body" id="printNotReceivedData">
                    <div class="row m-0">
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">

                                <tbody>
                                    <tr>
                                        <td class="text-center" colspan="11" style="border:1px solid white;text-align: center;">
                                            <h5 style="font-weight:bold;margin: 0;">{{ type }}</h5>
                                            <p style="font-weight:bold;margin: 0;">Date: {{ start_date }} To {{ end_date }}</p>
                                            <p style="font-weight:bold;margin: 0;">Total Value: $ {{total_value}}</p>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Receive Date</th>
                                        <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                    </tr>
                                    <template v-if="Object.values(not_stage_data).length > 0">
                                        <tr v-for="(data,i) in Object.values(not_stage_data)" :key="i">
                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ i+1 }}</td>
                                            <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.byr }}</td>
                                            <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.bnk }}</td>
                                            <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.fno }}</td>
                                            <td style="border: 1px solid #dee2e6;">{{ data.invno }}</td>
                                            <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.invdt }}</td>
                                            <td style="border: 1px solid #dee2e6;">{{ data.order_code }}</td>
                                            <td style="border: 1px solid #dee2e6;">{{ data.erp_po }}</td>
                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ data.vsl_sail }}</td>
                                            <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ data.exp_date }}</td>
                                            <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(data.po_value).toFixed(2) }}</td>
                                        </tr>
                                        <tr class="bg-primary text-white">
                                            <th colspan="10" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total</b></th>
                                            <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{total_value}}</th>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="11" class="text-center text-danger"><b>No Data Found</b></td>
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
    name: "BFBuyerDetailsReport",
    props: ["not_stage_data","start_date","end_date","type","total_value"],
    methods: {
        excelNotReceivedDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printNotReceivedData").html());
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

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
                            <button @click="excelBFDetailsDownload" type="button"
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
                <div class="modal-body" id="printBFDetailsData">
                    <div class="row m-0">
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">

                                <tbody>
                                    <tr>
                                        <td class="text-center" colspan="12" style="border:1px solid white;text-align: center;">
                                            <h5 style="font-weight:bold;margin: 0;">Details Report</h5>
                                            <p style="font-weight:bold;margin: 0;">Date: {{ start_date }} To {{ end_date }}</p>
                                            <p style="font-weight:bold;margin: 0;">Total Value: $ {{order_data.total}}</p>
                                        </td>
                                    </tr>
                                    <template v-if="Object.values(order_data.bank_receive_stage_data).length > 0">
                                        <tr><td style="font-weight:bold;" colspan="12"><b>Bank Advise Stage</b></td></tr>
                                        <tr>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Received Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Qty</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO Value</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Value</th>
                                        </tr>
                                        <template v-for="(data,i) in Object.values(order_data.bank_receive_stage_data)">
                                            <tr :key="i+'_'+j" v-for="(po,j) in Object.values(data.po_list)">
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.byr }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.bnk }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.fno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ data.invno }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.invdt }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.br4 ? po.br4 : po.febric_code }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.vsl_sail }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_date }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_dt }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.qty }}</td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(po.po_value).toFixed(2) }}</td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(po.value).toFixed(2) }}</td>
                                            </tr>
                                        </template>
                                        <tr><td style="font-weight:bold;height: 20px;" colspan="13"></td></tr>
                                    </template>
                                    <template v-if="Object.values(order_data.not_received_stage_data).length > 0">
                                        <tr><td style="font-weight:bold;" colspan="12"><b>Not Receive Stage</b></td></tr>
                                        <tr>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" colspan="2">PO No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Received Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Qty</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO Value</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Value</th>
                                        </tr>
                                        <template v-for="(data,i) in Object.values(order_data.not_received_stage_data)">
                                            <tr :key="i+'_'+j" v-for="(po,j) in Object.values(data.po_list)">
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.byr }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.bnk }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.fno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ data.invno }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.invdt }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                <td style="border: 1px solid #dee2e6;" colspan="2">{{ po.br4 ? po.br4 : po.febric_code }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.vsl_sail }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_dt }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.qty }}</td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(po.po_value).toFixed(2) }}</td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(po.value).toFixed(2) }}</td>
                                            </tr>
                                        </template>
                                        <tr><td style="font-weight:bold;height: 20px;" colspan="13"></td></tr>
                                    </template>
                                    <template v-if="Object.values(order_data.transit_stage_data).length > 0">
                                        <tr><td style="font-weight:bold;" colspan="12"><b>Transit Stage</b></td></tr>
                                        <tr>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" colspan="2">PO No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Received Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Qty</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO Value</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Value</th>
                                        </tr>
                                        <template v-for="(data,i) in Object.values(order_data.transit_stage_data)">
                                            <tr :key="i+'_'+j" v-for="(po,j) in Object.values(data.po_list)">
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.byr }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.bnk }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.fno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ data.invno }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ data.invdt }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                <td style="border: 1px solid #dee2e6;" colspan="2">{{ po.br4 ? po.br4 : po.febric_code }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.vsl_sail }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_dt }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.qty }}</td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(po.po_value).toFixed(2) }}</td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(po.value).toFixed(2) }}</td>
                                            </tr>
                                        </template>
                                        <tr><td style="font-weight:bold;height: 20px;" colspan="12"></td></tr>
                                    </template>
                                    <template v-if="Object.values(order_data.po_stage_data).length > 0">
                                        <tr><td style="font-weight:bold;" colspan="12"><b>PO Stage</b></td></tr>
                                        <tr>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO Delivery Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" colspan="2">Expected Receive Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Qty</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;"></th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;"></th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;"></th>
                                        </tr>
                                        <template v-if="Object.values(order_data.po_stage_data).length > 0">
                                            <template v-for="(data,i) in Object.values(order_data.po_stage_data)">
                                                <template v-if="parseInt(data.total_po) > 0">
                                                    <tr v-for="(po,k) in data.po_list" :key="i+'_'+k">
                                                        <!-- <td class="text-center" style="border: 1px solid #dee2e6;">{{ i+1 }}</td> -->
                                                        <td style="border: 1px solid #dee2e6;">{{ data.buyer }}</td>
                                                        <td style="border: 1px solid #dee2e6;">{{ po.bnk }}</td>
                                                        <td style="border: 1px solid #dee2e6;">{{ po.fno }}</td>
                                                        <td style="border: 1px solid #dee2e6;">{{ data.order_code }}</td>
                                                        <td style="border: 1px solid #dee2e6;">{{ po.erp_po }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_delivery_date }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;" colspan="2">{{ po.exp_date }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_qty }}</td>
                                                        <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(po.po_value).toFixed(2) }}</td>
                                                        <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;"></td>
                                                        <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;"></td>
                                                        <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;"></td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </template>
                                        <tr><td style="font-weight:bold;height: 20px;" colspan="12"></td></tr>
                                    </template>
                                    <template v-if="Object.values(order_data.order_stage_data).length > 0">
                                        <tr><td style="font-weight:bold;" colspan="12"><b>Order Stage</b></td></tr>
                                        <tr>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Delivery Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Receive Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" colspan="2">Quantity</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;"></th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;"></th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;"></th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;"></th>
                                        </tr>
                                        <template v-if="Object.values(order_data.order_stage_data).length > 0">
                                            <template v-for="(data,i) in Object.values(order_data.order_stage_data)">
                                                <tr :key="i">
                                                    <!-- <td class="text-center" style="border: 1px solid #dee2e6;">{{ i+1 }}</td> -->
                                                    <td style="border: 1px solid #dee2e6;">{{ data.buyer }}</td>
                                                    <td style="border: 1px solid #dee2e6;">{{ data.bnk }}</td>
                                                    <td style="border: 1px solid #dee2e6;">{{ data.fno }}</td>
                                                    <td style="border: 1px solid #dee2e6;">{{ data.order_code }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;" >{{ data.order_delivery_date }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ data.exp_date }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;" colspan="2">{{ data.order_qty }}</td>
                                                    <td class="text-right"  style="border: 1px solid #dee2e6;text-align: right;">$ {{ parseFloat(data.order_value).toFixed(2) }}</td>
                                                    <td class="text-right"  style="border: 1px solid #dee2e6;text-align: right;"></td>
                                                    <td class="text-right"  style="border: 1px solid #dee2e6;text-align: right;"></td>
                                                    <td class="text-right"  style="border: 1px solid #dee2e6;text-align: right;"></td>
                                                    <td class="text-right"  style="border: 1px solid #dee2e6;text-align: right;"></td>
                                                </tr>
                                            </template>
                                        </template>
                                        <tr><td style="font-weight:bold;height: 20px;" colspan="12"></td></tr>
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
    name: "BFDetailsReport",
    props: ["order_data","start_date","end_date"],
    created(){
        console.log(this.order_data);
    },
    methods: {
        excelBFDetailsDownload() {
            // alert('ok');
            // var url ="data:application/vnd.ms-excel,"+encodeURIComponent($("#printBFDetailsData").html());
            // location.href = url;
            // return false;

            var myBlob =  new Blob( [$("#printBFDetailsData").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "export.xls";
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

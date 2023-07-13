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
                                    <template v-if="type === 1">
                                        <tr :key="i+'_unit_name'">
                                            <td class="sticky-head" style="text-align:left;vertical-align:top !important;" colspan="10"><b>Unit: {{ sc_data.name }}</b></td>
                                        </tr>
                                        <tr :key="i+'_unit_heading'">
                                            <td class="bg-primary" style="text-align:center;"><b>BUYER</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>SC NO.</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>CONTRACT VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>ILC VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>ACCEPTANCE DOCUMENT VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>PAID VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>IMPORT DUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>EXPORT VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>RECEIVED VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>EXPORT DUE</b></td>
                                        </tr>
                                        <template v-for="(buyer, j) in Object.values(sc_data.buyers)">
                                            <tr v-for="(data, k) in Object.values(buyer.contracts)" :key="i+'_'+j+'_'+k">
                                                <td :rowspan="buyer.rows" v-if="parseInt(k) === 0" style="text-align:center;vertical-align:top !important;">{{ buyer.name }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">{{ data.sc_no }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.sc_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.imp_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.accpt_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.paid_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.imp_due_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.exp_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.exp_rim_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.exp_due_value }}</td>
                                            </tr>
                                            <tr :key="i+'_'+j+'_buyer_total'">
                                                <td style="text-align:center;border-right: 1px solid white;"><b>{{ buyer.name }} Total</b></td>
                                                <td style="border-left: 1px solid white;"></td>
                                                <td style="text-align:right;"><b>${{ buyer.sc_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ buyer.imp_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ buyer.accpt_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ buyer.paid_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ buyer.imp_due_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ buyer.exp_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ buyer.exp_rim_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ buyer.exp_due_value }}</b></td>
                                            </tr>
                                            <tr :key="i+'_'+j+'_buyer_gap'">
                                                <td style="text-align:left;vertical-align:top !important;height:25px;" colspan="10"></td>
                                            </tr>
                                        </template>
                                        <tr :key="i+'_unit_total'">
                                            <td style="text-align:left;" colspan="2"><b>Unit {{ sc_data.name }} Total</b></td>
                                            <td style="text-align:right;"><b>${{ sc_data.sc_value }}</b></td>
                                            <td style="text-align:right;"><b>${{ sc_data.imp_value }}</b></td>
                                            <td style="text-align:right;"><b>${{ sc_data.accpt_value }}</b></td>
                                            <td style="text-align:right;"><b>${{ sc_data.paid_value }}</b></td>
                                            <td style="text-align:right;"><b>${{ sc_data.imp_due_value }}</b></td>
                                            <td style="text-align:right;"><b>${{ sc_data.exp_value }}</b></td>
                                            <td style="text-align:right;"><b>${{ sc_data.exp_rim_value }}</b></td>
                                            <td style="text-align:right;"><b>${{ sc_data.exp_due_value }}</b></td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr :key="i+'_unit_heading'">
                                            <td class="bg-primary" style="text-align:center;"><b>BUYER</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>SC NO.</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>CONTRACT VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>ILC VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>ACCEPTANCE DOCUMENT VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>PAID VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>IMPORT DUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>EXPORT VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>RECEIVED VALUE</b></td>
                                            <td class="bg-primary" style="text-align:center;"><b>EXPORT DUE</b></td>
                                        </tr>
                                            <tr v-for="(data, k) in Object.values(sc_data.contracts)" :key="i+'_'+j+'_'+k">
                                                <td :rowspan="sc_data.rows" v-if="parseInt(k) === 0" style="text-align:center;vertical-align:top !important;">{{ sc_data.name }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">{{ data.sc_no }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.sc_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.imp_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.accpt_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.paid_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.imp_due_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.exp_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.exp_rim_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.exp_due_value }}</td>
                                            </tr>
                                            <tr :key="i+'_'+j+'_buyer_total'">
                                                <td style="text-align:center;border-right: 1px solid white;"><b>{{ sc_data.name }} Total</b></td>
                                                <td style="border-left: 1px solid white;"></td>
                                                <td style="text-align:right;"><b>${{ sc_data.sc_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ sc_data.imp_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ sc_data.accpt_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ sc_data.paid_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ sc_data.imp_due_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ sc_data.exp_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ sc_data.exp_rim_value }}</b></td>
                                                <td style="text-align:right;"><b>${{ sc_data.exp_due_value }}</b></td>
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
    name: "BuyerSalesContractDetails",
    props: ["sc_data","type"],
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

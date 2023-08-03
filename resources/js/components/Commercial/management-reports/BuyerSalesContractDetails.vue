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
                    <div class="row m-0" >
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">

                                <tbody>
                                    <template v-if="type === 1">
                                        <tr :key="i+'_unit_name'">
                                            <td class="sticky-head" style="text-align:left;vertical-align:top !important;" :colspan="imp_exp === 1 ? 8 : 5"><b>Unit: {{ sc_data.unit }}</b></td>
                                        </tr>
                                        <tr :key="i+'_unit_heading'">
                                            <td class="bg-primary sticky-head2" style="text-align:center;"><b>BUYER</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;"><b>SC NO.</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="columnShow"><b>FILE NO.</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="columnShow"><b>BANK</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;"><b>CONTRACT VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>ILC VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>SC VALUE USED (%)</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>IMPORT DUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>ACCEPTANCE DOCUMENT VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>PAID VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>PAYMENT DUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>EXPORT VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>RECEIVED VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>EXPORT DUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>CONTRACT QTY</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>EXPORT QTY</b></td>
                                        </tr>
                                        <template v-for="(buyer, j) in Object.values(sc_data.data.buyers)">
                                            <tr v-for="(data, k) in Object.values(buyer.contracts)" :key="i+'_'+j+'_'+k">
                                                <td :rowspan="buyer.rows" v-if="parseInt(k) === 0" style="text-align:center;vertical-align:top !important;">{{ buyer.name }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">{{ data.sc_no }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="columnShow">{{ data.fno }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="columnShow">{{ data.bnk }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.sc_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1">${{ data.imp_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1" :style="parseFloat(data.sc_percentage) > 75 ? 'color:red !important;' : ''">{{ data.sc_percentage }}%</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1" :style="parseFloat(data.imp_due) < 0 ? 'color:red !important;' : ''">${{ data.imp_due }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1">${{ data.accpt_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1">${{ data.paid_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1">${{ data.payment_due_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">${{ data.exp_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">${{ data.exp_rim_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">${{ data.exp_due_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">{{ data.sc_po_qty }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">{{ data.exp_po_qty }}</td>
                                            </tr>
                                            <tr :key="i+'_'+j+'_buyer_total'">
                                                <td style="border-right: 1px solid white;"><b>{{ buyer.name }} Total</b></td>
                                                <td style="border-left: 1px solid white;"  :colspan="columnShow === true ? 3 : 1"></td>
                                                <td style="text-align:right;"><b>${{ buyer.sc_value }}</b></td>

                                                <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ buyer.imp_value }}</b></td>
                                                <td v-if="imp_exp === 1"></td>
                                                <td style="text-align:right;" v-if="imp_exp === 1" :style="parseFloat(buyer.imp_due) < 0 ? 'color:red !important;' : ''"><b>${{ buyer.imp_due }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ buyer.accpt_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ buyer.paid_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ buyer.payment_due_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>${{ buyer.exp_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>${{ buyer.exp_rim_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>${{ buyer.exp_due_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>{{ buyer.sc_po_qty }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>{{ buyer.exp_po_qty }}</b></td>
                                            </tr>
                                            <tr :key="i+'_'+j+'_buyer_gap'">
                                                <td style="text-align:left;vertical-align:top !important;height:25px;" :colspan="imp_exp === 1 ? 8 : 5"></td>
                                            </tr>
                                        </template>
                                        <tr :key="i+'_unit_total'">
                                            <td style="text-align:left;"  :colspan="columnShow === true ? 4 : 2"><b>Unit {{ sc_data.unit }} Total</b></td>
                                            <td style="text-align:right;"><b>${{ sc_data.data.sc_value }}</b></td>
                                            <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ sc_data.data.imp_value }}</b></td>
                                            <td v-if="imp_exp === 1"></td>
                                            <td style="text-align:right;" v-if="imp_exp === 1" :style="parseFloat(sc_data.data.imp_due) < 0 ? 'color:red !important;' : ''"><b>${{ sc_data.data.imp_due }}</b></td>
                                            <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ sc_data.data.accpt_value }}</b></td>
                                            <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ sc_data.data.paid_value }}</b></td>
                                            <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ sc_data.data.payment_due_value }}</b></td>
                                            <td style="text-align:right;" v-if="imp_exp === 2"><b>${{ sc_data.data.exp_value }}</b></td>
                                            <td style="text-align:right;" v-if="imp_exp === 2"><b>${{ sc_data.data.exp_rim_value }}</b></td>
                                            <td style="text-align:right;" v-if="imp_exp === 2"><b>${{ sc_data.data.exp_due_value }}</b></td>
                                            <td style="text-align:right;" v-if="imp_exp === 2"><b>{{ sc_data.data.sc_po_qty }}</b></td>
                                            <td style="text-align:right;" v-if="imp_exp === 2"><b>{{ sc_data.data.exp_po_qty }}</b></td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr :key="i+'_unit_name'">
                                            <td class="sticky-head" style="text-align:left;vertical-align:top !important;" :colspan="imp_exp === 1 ? 8 : 5"><b>Unit: {{ sc_data.unit }}</b></td>
                                        </tr>
                                        <tr :key="i+'_unit_heading'">
                                            <td class="bg-primary sticky-head2" style="text-align:center;"><b>BUYER</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;"><b>SC NO.</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="columnShow"><b>FILE NO.</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="columnShow"><b>BANK</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;"><b>CONTRACT VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>ILC VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>SC VALUE USED (%)</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>IMPORT DUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>ACCEPTANCE DOCUMENT VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>PAID VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 1"><b>PAYMENT DUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>EXPORT VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>RECEIVED VALUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>EXPORT DUE</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>CONTRACT QTY</b></td>
                                            <td class="bg-primary sticky-head2" style="text-align:center;" v-if="imp_exp === 2"><b>EXPORT QTY</b></td>
                                        </tr>
                                            <tr v-for="(data, k) in Object.values(sc_data.data.contracts)" :key="i+'_'+j+'_'+k">
                                                <td :rowspan="sc_data.data.rows" v-if="parseInt(k) === 0" style="vertical-align:top !important;">{{ sc_data.data.name }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">{{ data.sc_no }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="columnShow">{{ data.fno }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="columnShow">{{ data.bnk }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.sc_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1">${{ data.imp_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1" :style="parseFloat(data.sc_percentage) > 75 ? 'color:red !important;' : ''">{{ data.sc_percentage }}%</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1" :style="parseFloat(data.imp_due) < 0 ? 'color:red !important;' : ''">${{ data.imp_due }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1">${{ data.accpt_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1">${{ data.paid_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 1">${{ data.payment_due_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">${{ data.exp_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">${{ data.exp_rim_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">${{ data.exp_due_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">{{ data.sc_po_qty }}</td>
                                                <td style="text-align:right;vertical-align:top !important;" v-if="imp_exp === 2">{{ data.exp_po_qty }}</td>
                                            </tr>
                                            <tr :key="i+'_'+j+'_buyer_total'">
                                                <td style="border-right: 1px solid white;" :colspan="columnShow === true ? 4 : 2"><b>{{ sc_data.data.name }} Total</b></td>
                                                <td style="text-align:right;"><b>${{ sc_data.data.sc_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ sc_data.data.imp_value }}</b></td>
                                                <td v-if="imp_exp === 1"></td>
                                                <td style="text-align:right;" v-if="imp_exp === 1" :style="parseFloat(sc_data.data.imp_due) < 0 ? 'color:red !important;' : ''"><b>${{ sc_data.data.imp_due }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ sc_data.data.accpt_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ sc_data.data.paid_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 1"><b>${{ sc_data.data.payment_due_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>${{ sc_data.data.exp_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>${{ sc_data.data.exp_rim_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>${{ sc_data.data.exp_due_value }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>{{ sc_data.data.sc_po_qty }}</b></td>
                                                <td style="text-align:right;" v-if="imp_exp === 2"><b>{{ sc_data.data.exp_po_qty }}</b></td>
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
    props: ["sc_data","type","imp_exp"],
    data() {
        return {
            columnShow: false,
        };
    },
    methods: {
        excelBFDetailsDownload() {
            this.columnShow = true;
            setTimeout(() => {
                var myBlob =  new Blob( [$("#printBFDetailsData").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "export.xls";
                a.click();
                //adding some delay in removing the dynamically created link solved the problem in FireFox
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            }, 500);
            setTimeout(() => {
                this.columnShow = false;
            }, 500);

        },
    },
}
</script>

<style scoped>
.sticky-head {
    position: sticky;
    top: 0;
    background: white;
}
.sticky-head2 {
    position: sticky;
    top: 25px;
    background: white;
}
</style>

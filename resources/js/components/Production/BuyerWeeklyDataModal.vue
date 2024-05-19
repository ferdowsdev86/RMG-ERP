<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col d-flex">
                            <a class="view prev_btn-job"  @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="ml-3 font-weight-bold">{{ type == 1 ? 'This Week Production Details' : 'Next Week Production Details' }}</h5>
                        </div>
                        <div class="col text-right">
                            <button type="button" class="btn btn-sm btn-warning hidden-print"
                                @click="printReport()" data-toggle="tooltip" data-placement="top" title=""
                                data-original-title="Print Report" style="font-size: 14px">
                                <i class="las la-print"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-success hidden-print"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                data-original-title="Excel Download" style="font-size: 14px">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-body" id="printarea">
                    <div class="row px-3" v-if="$parent.buyerModalLoading">
                        <div class="col">
                            <div class="panel">
                                <div class="panel-body pt-5">
                                    <div class="pageload report-section-fixed">
                                        <div class="animationLoading">
                                            <div id="container-loader">
                                                <div id="one"></div>
                                                <div id="two"></div>
                                                <div id="three"></div>
                                            </div>
                                            <div id="four"></div>
                                            <div id="five"></div>
                                            <div id="six"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row px-3" v-else>
                        <div class="col-sm-12 p-0">
                            <div class="panel">
                                <div class="panel-body p-0" id="report-section">
                                    <div class="col-md-12 text-center">
                                        <table class="table table-sm table-borderless w-100 mb-0">
                                            <tbody>
                                                <tr>
                                                    <td colspan="2" style="text-align: center;"><b>Date:{{ item.start+' To '+ item.end }}</b></td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: left;"><b>Total Deliverable Qty: {{ totalOrderQty }}</b></td>
                                                    <td style="text-align: right;"><b>Total Shipped Qty: {{ totalShipped }}</b></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-12 px-2 py-0" id="report-section-fixed">
                                        <table class="table table-sm table-bordered w-100" border="1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center bg-primary text-white sticky-head">Buyer</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Sl</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Style</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Order No.</th>
                                                    <th class="text-center bg-primary text-white sticky-head">PO</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Delivery Date</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Order Qty</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Cutting</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Sewing</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Wash</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Finishing</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Shipped</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="item.data.length > 0">
                                                    <template v-for="(buyer,i) in item.data">
                                                        <tr v-for="(po,j) in buyer.pos" :key="i+'_'+j">
                                                            <td v-if="j===0" :rowspan="buyer.pos.length" style="vertical-align: top;">{{ buyer.b_name }}</td>
                                                            <td style="text-align: center;">{{ j+1 }}</td>
                                                            <td style="text-align: center;">{{ po.stl_no }}</td>
                                                            <td style="text-align: center;">{{ po.order_code }}</td>
                                                            <td style="text-align: center;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;">{{ po.po_ex_fty }}</td>
                                                            <td style="text-align: center;">{{ po.po_qty }}</td>
                                                            <td style="text-align: center;">{{ po.cutting_qty }}</td>
                                                            <td style="text-align: center;">{{ po.sewing_qty }}</td>
                                                            <td style="text-align: center;">{{ po.wash_qty }}</td>
                                                            <td style="text-align: center;">{{ po.finish_qty }}</td>
                                                            <td style="text-align: center;">{{ po.ship_qty }}</td>
                                                        </tr>
                                                        <tr :key="i">
                                                            <td colspan="2" style="font-weight: bold;background: #bbeeff;">{{ buyer.b_name }} Total</td>
                                                            <td style="text-align: center;font-weight: bold;background: #bbeeff;">{{ buyer.total_style }}</td>
                                                            <td style="text-align: center;font-weight: bold;background: #bbeeff;">{{ buyer.total_order }}</td>
                                                            <td style="text-align: center;font-weight: bold;background: #bbeeff;">{{ buyer.total_po }}</td>
                                                            <td style="background: #bbeeff;"></td>
                                                            <td style="text-align: center;font-weight: bold;background: #bbeeff;">{{ numberFormat(buyer.po_qty) }}</td>
                                                            <td style="text-align: center;font-weight: bold;background: #bbeeff;">{{ numberFormat(buyer.cutting_qty) }}</td>
                                                            <td style="text-align: center;font-weight: bold;background: #bbeeff;">{{ numberFormat(buyer.sewing_qty) }}</td>
                                                            <td style="text-align: center;font-weight: bold;background: #bbeeff;">{{ numberFormat(buyer.wash_qty) }}</td>
                                                            <td style="text-align: center;font-weight: bold;background: #bbeeff;">{{ numberFormat(buyer.finish_qty) }}</td>
                                                            <td style="text-align: center;font-weight: bold;background: #bbeeff;">{{ numberFormat(buyer.ship_qty) }}</td>
                                                        </tr>
                                                    </template>
                                                    <tr>
                                                            <td class="sticky-footer" colspan="2" style="font-weight: bold;background: #d9ffd5;">Grand Total</td>
                                                            <td class="sticky-footer" style="text-align: center;font-weight: bold;background: #d9ffd5;">{{ totalStyle }}</td>
                                                            <td class="sticky-footer" style="text-align: center;font-weight: bold;background: #d9ffd5;">{{ totalOrder }}</td>
                                                            <td class="sticky-footer" style="text-align: center;font-weight: bold;background: #d9ffd5;">{{ totalPo }}</td>
                                                            <td class="sticky-footer" style="background: #d9ffd5;"></td>
                                                            <td class="sticky-footer" style="text-align: center;font-weight: bold;background: #d9ffd5;">{{ totalOrderQty }}</td>
                                                            <td class="sticky-footer" style="text-align: center;font-weight: bold;background: #d9ffd5;">{{ totalCutting }}</td>
                                                            <td class="sticky-footer" style="text-align: center;font-weight: bold;background: #d9ffd5;">{{ totalSewing }}</td>
                                                            <td class="sticky-footer" style="text-align: center;font-weight: bold;background: #d9ffd5;">{{ totalWash }}</td>
                                                            <td class="sticky-footer" style="text-align: center;font-weight: bold;background: #d9ffd5;">{{ totalFinish }}</td>
                                                            <td class="sticky-footer" style="text-align: center;font-weight: bold;background: #d9ffd5;">{{ totalShipped }}</td>
                                                        </tr>
                                                </template>
                                                <template v-else>
                                                    <tr><td colspan="12" style="text-align: center;">No Datqa Available</td></tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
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
    name:'BuyerWeeklyDataModal',
    props:['item','type'],
    data() {
        return {

        }
    },
    computed:{
        totalStyle()
        {
            return this.item.data.length > 0 ? this.numberFormat(this.item.data.reduce((total,b) => parseInt(total) + parseInt(b.total_style||0),0)) : 0;
        },
        totalOrder()
        {
            return this.item.data.length > 0 ? this.numberFormat(this.item.data.reduce((total,b) => parseInt(total) + parseInt(b.total_order||0),0)) : 0;
        },
        totalPo()
        {
            return this.item.data.length > 0 ? this.numberFormat(this.item.data.reduce((total,b) => parseInt(total) + parseInt(b.total_po||0),0)) : 0;
        },
        totalOrderQty()
        {
            return this.item.data.length > 0 ? this.numberFormat(this.item.data.reduce((total,b) => parseInt(total) + parseInt(b.po_qty||0),0)) : 0;
        },
        totalCutting()
        {
            return this.item.data.length > 0 ? this.numberFormat(this.item.data.reduce((total,b) => parseInt(total) + parseInt(b.cutting_qty||0),0)) : 0;
        },
        totalSewing()
        {
            return this.item.data.length > 0 ? this.numberFormat(this.item.data.reduce((total,b) => parseInt(total) + parseInt(b.sewing_qty||0),0)) : 0;
        },
        totalWash()
        {
            return this.item.data.length > 0 ? this.numberFormat(this.item.data.reduce((total,b) => parseInt(total) + parseInt(b.wash_qty||0),0)) : 0;
        },
        totalFinish()
        {
            return this.item.data.length > 0 ? this.numberFormat(this.item.data.reduce((total,b) => parseInt(total) + parseInt(b.finish_qty||0),0)) : 0;
        },
        totalShipped()
        {
            return this.item.data.length > 0 ? this.numberFormat(this.item.data.reduce((total,b) => parseInt(total) + parseInt(b.ship_qty||0),0)) : 0;
        },
    },
    methods: {
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },

        excelDownload() {
            var myBlob =  new Blob( [$("#report-section-fixed").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "import-payment-monitoring.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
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
.sticky-head{
    position: sticky;
    top:63px;
    z-index: 999;
}
.sticky-footer{
    position: sticky;
    bottom:0;
    z-index: 999;
    background: #d9ffd5;
}
.report-section-fixed {
    height: calc(100vh - 190px);
    overflow: auto;
}
</style>

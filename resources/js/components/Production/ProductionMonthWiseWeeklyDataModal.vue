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
                            <h5 class="ml-3 font-weight-bold">{{ type == 1 ? 'This Week Production Details' : 'Next Week Production Details' }} {{ $parent.productionDetailsModalLoader ? '' : (production_data.from_date+' To '+production_data.to_date) }}</h5>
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
                    <div class="row px-3" v-if="$parent.productionDetailsModalLoader">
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

                                    <div class="col-md-12 px-2 py-0" id="report-section-fixed">
                                        <div style="width:100%;text-align: center;">
                                            <h3 style="font-weight:bold;margin: 0;">{{ type == 1 ? 'This Week Production Details' : 'Next Week Production Details' }} </h3>
                                            <h5 style="font-weight:bold;margin: 0;">Date: {{ $parent.productionDetailsModalLoader ? '' : (production_data.from_date+' To '+production_data.to_date) }}</h5>
                                        </div>
                                        <table class="table table-sm table-bordered w-100 custom-table" border="1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center bg-primary text-white sticky-head">Sl</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Buyer</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Style</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Order No.</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Delivery Date</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Target Qty</th>

                                                    <th class="text-center bg-primary text-white sticky-head"></th>
                                                    <th class="text-center bg-primary text-white sticky-head">PO No.</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Color</th>
                                                    <th class="text-center bg-primary text-white sticky-head">PO Ex-Fty</th>
                                                    <th class="text-center bg-primary text-white sticky-head">PO Qty</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Cutting</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Cutting Sum</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Sewing</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Wash</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Finishing</th>
                                                    <th class="text-center bg-primary text-white sticky-head">Shipped</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="production_data.items.length > 0">
                                                    <tr>
                                                        <td class="sticky-header2" colspan="5" style="font-weight: bold;text-align: right;">Total</td>
                                                        <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ totalTargetQty }}</td>
                                                        <td class="sticky-header2" colspan="5"></td>
                                                        <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ totalCutting }}</td>
                                                        <td class="sticky-header2"></td>
                                                        <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ totalSewing }}</td>
                                                        <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ totalWash }}</td>
                                                        <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ totalFinish }}</td>
                                                        <td class="sticky-header2" style="text-align: center;font-weight: bold;">{{ totalShipped }}</td>
                                                    </tr>
                                                    <template v-for="(order,i) in production_data.items">
                                                        <tr v-for="(po,j) in order.po_list" :key="i+'_'+j">
                                                            <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ i+1 }}</td>
                                                            <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ order.b_name }}</td>
                                                            <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;overflow: hidden;text-overflow: ellipsis;max-width: 150px;white-space: nowrap;vertical-align: top;">{{ order.style_no }}</td>
                                                            <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ order.order_no }}</td>
                                                            <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;white-space: nowrap;">{{ dateFormat(order.order_delivery_date) }}</td>
                                                            <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ numberFormat(order.target_qty) }}</td>
                                                            <td style="text-align: center;vertical-align: top;">{{ j+1 }}</td>
                                                            <td style="text-align: center;vertical-align: top;white-space: nowrap;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;vertical-align: top;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;">{{ po.clr_name }}</td>
                                                            <td style="text-align: center;vertical-align: top;white-space: nowrap;">{{ dateFormat(po.po_ex_fty) }}</td>
                                                            <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.po_qty) }}</td>
                                                            <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.cutting) }}</td>
                                                            <td v-if="j===0" :rowspan="order.po_list.length" style="text-align: center;vertical-align: top;">{{ numberFormat(order.cutting) }}</td>
                                                            <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.sewing) }}</td>
                                                            <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.wash) }}</td>
                                                            <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.finishing) }}</td>
                                                            <td style="text-align: center;vertical-align: top;">{{ numberFormat(po.shipped) }}</td>
                                                        </tr>
                                                    </template>
                                                </template>
                                                <template v-else>
                                                    <tr><td colspan="16" style="text-align: center;">No Data Available</td></tr>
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
    name:'ProductionMonthWiseWeeklyDataModal',
    props:['production_data','type'],
    data() {
        return {

        }
    },
    computed:{

        totalTargetQty()
        {
            return this.production_data.items.length > 0 ? this.numberFormat(this.production_data.items.reduce((total,b) => parseInt(total) + parseInt(b.target_qty||0),0)) : 0;
        },
        totalCutting()
        {
            return this.production_data.items.length > 0 ? this.numberFormat(this.production_data.items.reduce((total,b) => parseInt(total) + parseInt(b.cutting||0),0)) : 0;
        },
        totalSewing()
        {
            return this.production_data.items.length > 0 ? this.numberFormat(this.production_data.items.reduce((total,b) => parseInt(total) + parseInt(b.sewing||0),0)) : 0;
        },
        totalWash()
        {
            return this.production_data.items.length > 0 ? this.numberFormat(this.production_data.items.reduce((total,b) => parseInt(total) + parseInt(b.wash||0),0)) : 0;
        },
        totalFinish()
        {
            return this.production_data.items.length > 0 ? this.numberFormat(this.production_data.items.reduce((total,b) => parseInt(total) + parseInt(b.finishing||0),0)) : 0;
        },
        totalShipped()
        {
            return this.production_data.items.length > 0 ? this.numberFormat(this.production_data.items.reduce((total,b) => parseInt(total) + parseInt(b.shipped||0),0)) : 0;
        },
    },
    methods: {
        dateFormat(value){
            return moment(value).format('DD-MMM-YYYY');
        },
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
.sticky-header2{
    position: sticky;
    top:115px;
    z-index: 999;
    background: #cdffe0;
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

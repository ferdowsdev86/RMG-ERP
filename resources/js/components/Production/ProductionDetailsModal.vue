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
                            <h5 class="ml-3 font-weight-bold">{{ type == 1 ? 'Based On Production Month Details' : 'Based On Shipment Details' }}</h5>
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
                                        <template v-if="production_data.operation == 'Order Pull'">
                                            <table class="table table-sm table-bordered w-100" border="1">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center bg-primary text-white sticky-head">SL</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Buyer</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Style</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Order</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Order Month</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">PO No.</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Color</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Ex-fty</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Order Qty</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Cutting</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Sewing</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Wash</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Finish</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Shipped</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="production_data.items.length > 0">
                                                        <tr>
                                                            <td class="text-right sticky-header2" colspan="8"><b>Total:</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(production_data.items.reduce((total,po) => parseInt(total) + parseInt(po.po_qty||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(production_data.items.reduce((total,po) => parseInt(total) + parseInt(po.cutting||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(production_data.items.reduce((total,po) => parseInt(total) + parseInt(po.sewing||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(production_data.items.reduce((total,po) => parseInt(total) + parseInt(po.wash||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(production_data.items.reduce((total,po) => parseInt(total) + parseInt(po.finishing||0),0)) }}</b></td>
                                                            <td class="text-center sticky-header2"><b>{{ numberFormat(production_data.items.reduce((total,po) => parseInt(total) + parseInt(po.shipped||0),0)) }}</b></td>
                                                        </tr>
                                                        <tr v-for="(item, i) in production_data.items" :key="i">
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td class="text-center">{{ item.b_shortname }}</td>
                                                            <td class="text-center">{{ item.stl_no }}</td>
                                                            <td class="text-right">{{ item.order_code }}</td>
                                                            <td class="text-right">{{ months[parseInt(item.order_month) - 1]+'-'+item.order_year }}</td>
                                                            <td class="text-center">{{ item.po_no }}</td>
                                                            <td class="text-center">{{ item.clr_name }}</td>
                                                            <td class="text-center">{{ item.po_ex_fty }}</td>
                                                            <td class="text-center">{{ numberFormat(item.po_qty) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.cutting) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.sewing) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.wash) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.finishing) }}</td>
                                                            <td class="text-center">{{ numberFormat(item.shipped) }}</td>
                                                        </tr>

                                                    </template>
                                                </tbody>
                                            </table>
                                        </template>
                                        <template v-else>
                                            <table class="table table-sm table-bordered w-100" border="1">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center bg-primary text-white sticky-head">SL</th>
                                                        <th class="text-center bg-primary text-white  sticky-head" v-if="!(['Shipment','PO']).includes(production_data.operation)">Line No</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Buyer</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Style</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Order</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">PO No.</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Color</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">PO Qty</th>
                                                        <th class="text-center bg-primary text-white  sticky-head" v-if="production_data.operation !== 'PO'">{{ production_data.operation }} Qty</th>
                                                        <th class="text-center bg-primary text-white  sticky-head">Ex-fty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(production_data.items).length > 0">
                                                        <tr v-for="(item, i) in Object.values(production_data.items)" :key="i">
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td class="text-center" v-if="!(['Shipment','PO']).includes(production_data.operation)">{{ item.hr_line_name }}</td>
                                                            <td class="text-center">{{ item.b_shortname }}</td>
                                                            <td class="text-center">{{ item.stl_no }}</td>
                                                            <td class="text-center">{{ item.clr_name }}</td>
                                                            <td class="text-right">{{ item.order_code   }}</td>
                                                            <td class="text-center">{{ item.po_no }}</td>
                                                            <td class="text-center">{{ numberFormat(item.po_qty) }}</td>
                                                            <td class="text-center" v-if="production_data.operation !== 'PO'">{{ numberFormat(item.qty) }}</td>
                                                            <td class="text-center">{{ item.po_ex_fty }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-right sticky-footer" v-if="production_data.operation == 'Shipment'" colspan="6"><b>Total:</b></td>
                                                            <td class="text-right sticky-footer" v-else-if="production_data.operation == 'PO'" colspan="6"><b>Total:</b></td>
                                                            <td class="text-right sticky-footer" v-else colspan="7"><b>Total:</b></td>
                                                            <td class="text-center sticky-footer" v-if="production_data.operation !== 'PO'"><b>{{ numberFormat(Object.values(production_data.items).reduce((total,po) => parseInt(total) + parseInt(po.po_qty||0),0)) }}</b></td>
                                                            <td class="text-center sticky-footer"><b>{{ numberFormat(production_data.total_qty) }}</b></td>
                                                            <td class="text-center sticky-footer"></td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td v-if="production_data.operation == 'Shipment'" colspan="9" style="text-align: center;">No Data Available</td>
                                                            <td v-else-if="production_data.operation == 'PO'" colspan="8" style="text-align: center;">No Data Available</td>
                                                            <td v-else colspan="10" style="text-align: center;">No Data Available</td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </template>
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
    name:'ProductionDetailsModal',
    props:['production_data','type'],
    data() {
        return {
            months:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
        }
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
.sticky-header2{
    position: sticky;
    top:87px;
    z-index: 999;
    background: white;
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

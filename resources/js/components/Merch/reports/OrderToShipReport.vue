<template>
    <div class="panel">
        <div class="panel-body" id="report-section">
            <div class="headline">
                <div class="row">
                    <div class="col-sm-3" style="width: 25%; float: left">
                        <button type="button" class="btn btn-sm btn-primary hidden-print" data-toggle="tooltip"
                            @click="printFunction()" data-placement="top" title="" data-original-title="Print Report"
                            style="font-size: 14px">
                            <i class="las la-print"></i>
                        </button>
                        <!-- <button type="button" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip"
                            data-placement="top" title="" data-original-title="Excel Download" style="font-size: 14px">
                            <i class="fa fa-file-excel-o"></i>
                        </button> -->
                    </div>
                    <div class="col-sm-6" style="width: 50%; float: left">
                        <h4 style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            ">
                            Order To Ship Report
                        </h4>
                    </div>
                </div>
            </div>
            <div class="report-section-fixed">
                <div class="table-responsive" id="printArea">
                    <table class="table table-bordered table-hover table-head table-sm" border="1" cellpadding="5">
                        <thead>
                            <tr>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">SL</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">UNIT</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">BUYER</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">PRODUCT TYPE</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">ORDER NO</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">STYLE</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">PCD</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">DELIVERY DATE</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">ORDER QTY</th>
                                <th colspan="6" class="sticky-head bg-primary text-white" style="text-align: center;">CUT TO SHIP</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">INVOICE QTY</th>
                                <th rowspan="2" class="sticky-head bg-primary text-white" style="text-align: center;">SALES VALUE</th>
                            </tr>
                            <tr>
                                <th class="sticky-head2 bg-primary text-white" style="text-align: center;">CUTTING</th>
                                <th class="sticky-head2 bg-primary text-white" style="text-align: center;">SWEING</th>
                                <th class="sticky-head2 bg-primary text-white" style="text-align: center;">WASH</th>
                                <th class="sticky-head2 bg-primary text-white" style="text-align: center;">FINISHING</th>
                                <th class="sticky-head2 bg-primary text-white" style="text-align: center;">PACKING</th>
                                <th class="sticky-head2 bg-primary text-white" style="text-align: center;">SHIP</th>
                            </tr>
                        </thead>
                        <tbody style="height: calc(100vh - 185px);overflow: auto;">
                            <template v-if="resultData.orders.length > 0">
                                <tr v-for="(order,i) in resultData.orders" :key="i">
                                    <td style="text-align: center;">{{ i+1 }}</td>
                                    <td style="text-align: center;">{{ order.unit }}</td>
                                    <td style="text-align: center;">{{ order.b_name }}</td>
                                    <td style="text-align: center;">{{ order.product_type }}</td>
                                    <td style="text-align: center;color:blue;" @click="showOrderBomDetails(order)">{{ order.order_code }}</td>
                                    <td style="text-align: center;color:blue;" @click="showOrderBomDetails(order)">{{ order.stl_no }}</td>
                                    <td style="text-align: center;">{{ order.pcd }}</td>
                                    <td style="text-align: center;">{{ order.order_delivery_date }}</td>
                                    <td style="text-align: center;">{{ order.order_qty }}</td>
                                    <td style="text-align: center;">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_cutting !== null ? resultData.order_po[order.order_id]?.po_cutting : 0 }}</td>
                                    <td style="text-align: center;">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_sewing !== null ? resultData.order_po[order.order_id]?.po_sewing : 0 }}</td>
                                    <td style="text-align: center;">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_wash !== null ? resultData.order_po[order.order_id]?.po_wash : 0 }}</td>
                                    <td style="text-align: center;">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_finishing !== null ? resultData.order_po[order.order_id]?.po_finishing : 0 }}</td>
                                    <td style="text-align: center;">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_packing !== null ? resultData.order_po[order.order_id]?.po_packing : 0 }}</td>
                                    <td style="text-align: center;">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_ship_qty !== null ? resultData.order_po[order.order_id]?.po_ship_qty : 0 }}</td>
                                    <td style="text-align: center;">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.sales_qty !== null ? resultData.order_po[order.order_id]?.sales_qty : 0 }}</td>
                                    <td style="text-align: center;">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.sales_value !== null ? resultData.order_po[order.order_id]?.sales_value : 0 }}</td>
                                </tr>
                            </template>
                            <template v-else>
                                <tr><td colspan="17" style="color:red;text-align:center;"><b>NO DATA FOUND</b></td></tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Start :: Order BOM Details Modal-->
        <div id="right_modal_item" v-if="orderBOMDetails" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center" id="modal-title-right"> &nbsp; </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="modal-content-result" id="content-result">
                        <div class="row" v-if="loader">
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
                        <div v-else class="row">
                            <div class="col-md-12">
                                <table>
                                    <thead>
                                        <th>SL</th>
                                        <th>ITEM</th>
                                        <th>UOM</th>
                                        <th>TOTAL CONSUMPTION</th>
                                        <th>BOOKING QTY</th>
                                        <th>BOOKING VALUE</th>
                                        <th>PI QTY</th>
                                        <th>PI VALUE</th>
                                        <th>BTB QTY</th>
                                        <th>BTB VALUE</th>
                                        <th>CONSIGNMENT QTY</th>
                                        <th>CONSIGNMENT VALUE</th>
                                        <th>RECEIVED QTY</th>
                                        <th>RECEIVED VALUE</th>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
         <!-- End :: Order BOM Details Modal-->
    </div>
</template>

<script>
export default {
    name: "OrderToShipReport",
    data() {
        return {
            orderBOMDetails:false,
            loader:false,
            orderData:{},
            orderBomData:{}
        };
    },
    filters: {

    },
    props: ["resultData"],
    mounted() {

    },
    methods: {
        printFunction() {

        },
        showOrderBomDetails(order)
        {
            this.orderBomData = {};
            this.orderData    = order;
            this.orderBOMDetails = true;
            this.loader = true;
            axios.get(`builder/order-bom-details/${order.order_id}`)
                .then((response) => {
                    this.loader = false;
                    this.orderBOMDetails = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });

        }
    },
};
</script>

<style scoped>
/* .sticky-head{
    position: sticky !important;
    top:0 !important;
    z-index:999;
} */
/* .sticky-head2{
    position: sticky !important;
    top:50 !important;
    z-index:999;
} */
/* .report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
} */

/* #report-section table thead tr th {
    position: static !important;

} */
</style>

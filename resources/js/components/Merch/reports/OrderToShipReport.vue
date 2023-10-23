<template>
    <div class="panel">
        <div class="panel-body" id="report-section">
            <div class="headline">
                <div class="row">
                    <div class="col-sm-3" style="width: 25%; float: left">
                        <button type="button" class="btn btn-sm btn-primary hidden-print" data-toggle="tooltip"
                            @click="printMainReport()" data-placement="top" title="" data-original-title="Print Report"
                            style="font-size: 14px">
                            <i class="las la-print"></i>
                        </button>
                        <!-- <button type="button" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip"
                            data-placement="top" title="" data-original-title="Excel Download" style="font-size: 14px">
                            <i class="fa fa-file-excel-o"></i>
                        </button> -->
                    </div>
                    <div class="col-sm-6 headline" style="width: 50%; float: left">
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
                                    <td style="text-align: center;">{{ order.order_code }}</td>
                                    <td style="text-align: center;color:#099faf;cursor: pointer;" @click="showOrderBomDetails(order)">{{ order.stl_no }}</td>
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
                                    <td style="text-align: right;">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.sales_value !== null ? resultData.order_po[order.order_id]?.sales_value : '0.00' }}</td>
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
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a @click="orderBOMDetails = false" class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                        <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="modal-title-right">Order BOM Details</h5>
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
                            <div v-else class="row" id="printSection">
                                <div class="col-md-12 pb-3">
                                    <div class="table-responsive details-section" style="border: 1px solid #dee2e6;">
                                        <table class="table table-sm table-borderless">
                                            <tbody>
                                                <tr>
                                                    <td><b>Unit</b></td>
                                                    <td><b>:</b> {{ orderData.unit }}</td>
                                                    <td><b>Buyer</b></td>
                                                    <td><b>:</b> {{ orderData.b_name }}</td>
                                                    <td><b>Product Type</b></td>
                                                    <td><b>:</b> {{ orderData.product_type }}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Order Code</b></td>
                                                    <td><b>:</b> {{ orderData.order_code }}</td>
                                                    <td><b>Style No</b></td>
                                                    <td><b>:</b> {{ orderData.stl_no }}</td>
                                                    <td><b>Order Qty</b></td>
                                                    <td><b>:</b> {{ orderData.order_qty }}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>PCS</b></td>
                                                    <td><b>:</b> {{ orderData.pcd }}</td>
                                                    <td><b>Delivery Date</b></td>
                                                    <td><b>:</b> {{ orderData.order_delivery_date }}</td>
                                                    <td colspan="2"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <br>
                                <div class="col-md-12 table-responsive" >
                                    <table class="table table-sm table-bordered custom-table">
                                        <thead>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">SL</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">ITEM</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">UOM</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">UNIT CONSUMPTION</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">REQUIRED QTY</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">BOOKING QTY</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">BOOKING VALUE</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">PI QTY</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">PI VALUE</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">BTB QTY</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">BTB VALUE</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">CONSIGNMENT QTY</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">CONSIGNMENT VALUE</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">RECEIVED QTY</th>
                                            <th style="text-align:center;" class="bg-primary text-white child-sticky-head">RECEIVED VALUE</th>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(orderBomData.bom_costing).length > 0">
                                                <tr v-for="(item,i) in Object.values(orderBomData.bom_costing)" :key="i">
                                                    <td style="text-align:center;">{{ i+1 }}</td>
                                                    <td style="text-align:center;">{{ item.item_name }}</td>
                                                    <td style="text-align:center;">{{ item.uom }}</td>
                                                    <td style="text-align:center;">{{ item.consumption }}</td>
                                                    <td style="text-align:center;">{{ parseInt(parseFloat(item.consumption) * parseInt(item.garments_qty)) }}</td>
                                                    <td style="text-align:center;">{{ orderBomData.booking_details.hasOwnProperty(item.id) && orderBomData.booking_details[item.id]?.booking_qty !== null ? orderBomData.booking_details[item.id]?.booking_qty : 0 }}</td>
                                                    <td style="text-align:right;">{{ orderBomData.booking_details.hasOwnProperty(item.id) && orderBomData.booking_details[item.id]?.booking_value !== null ? orderBomData.booking_details[item.id]?.booking_value : '0.00' }}</td>
                                                    <td style="text-align:center;">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0 }}</td>
                                                    <td style="text-align:right;">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_value !== null ? orderBomData.pi_details[item.id]?.pi_value : '0.00' }}</td>
                                                    <td style="text-align:center;">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.btb_qty !== null ? orderBomData.pi_details[item.id]?.btb_qty : 0 }}</td>
                                                    <td style="text-align:right;">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.btb_value !== null ? orderBomData.pi_details[item.id]?.btb_value : '0.00' }}</td>
                                                    <td style="text-align:center;">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.import_qty !== null ? orderBomData.pi_details[item.id]?.import_qty : 0 }}</td>
                                                    <td style="text-align:right;">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.imp_value !== null ? orderBomData.pi_details[item.id]?.imp_value : '0.00' }}</td>
                                                    <td style="text-align:center;">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.received_qty !== null ? orderBomData.pi_details[item.id]?.received_qty : 0 }}</td>
                                                    <td style="text-align:right;">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.received_value !== null ? orderBomData.pi_details[item.id]?.received_value : '0.00' }}</td>
                                                </tr>
                                            </template>
                                            <template v-else>

                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                    <div class="inner_buttons">
                        <a class=" prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="orderBOMDetails = false"><i class="las la-times"></i> Close </a>
                        <button type="button" class="btn btn-sm btn-warning hidden-print" data-toggle="tooltip"
                            @click="printChildReport()" data-placement="top" title="" data-original-title="Print Report"
                            style="font-size: 14px">
                            <i class="las la-print"></i> Print
                        </button>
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
        printMainReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/merch/order-to-ship-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
        printChildReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                    "/assets/css/print/merch/order-to-ship-report.css",
                ],
            });

            print.render(document.getElementById("printSection"));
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
                    this.orderBomData = response.data;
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
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
#report-section-fixed thead th {
    position: sticky !important;
    top: 0 !important;
    /* border-bottom: 1px solid #ccc; */
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
  }
  .modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
  }
  .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width:100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
  }
  .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
    z-index: 99999;
  }
  .child-sticky-head{
        position: sticky !important;
        top:0 !important;
        z-index:999;
    }
</style>

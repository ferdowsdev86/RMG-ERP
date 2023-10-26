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
                <div id="printArea"  style="max-height: calc(100vh - 185px);overflow: auto;">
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
                        <tbody>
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
                                    <td style="text-align: center;" :style="parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_sewing !== null ? resultData.order_po[order.order_id]?.po_sewing : 0) > parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_cutting !== null ? resultData.order_po[order.order_id]?.po_cutting : 0) ? 'background:#ffc8c8;' : ''">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_sewing !== null ? resultData.order_po[order.order_id]?.po_sewing : 0 }}</td>
                                    <td style="text-align: center;" :style="parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_wash !== null ? resultData.order_po[order.order_id]?.po_wash : 0) > parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_sewing !== null ? resultData.order_po[order.order_id]?.po_sewing : 0) ? 'background:#ffc8c8;' : ''">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_wash !== null ? resultData.order_po[order.order_id]?.po_wash : 0 }}</td>
                                    <td style="text-align: center;" :style="parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_finishing !== null ? resultData.order_po[order.order_id]?.po_finishing : 0) > parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_wash !== null ? resultData.order_po[order.order_id]?.po_wash : 0) ? 'background:#ffc8c8;' : ''">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_finishing !== null ? resultData.order_po[order.order_id]?.po_finishing : 0 }}</td>
                                    <td style="text-align: center;" :style="parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_packing !== null ? resultData.order_po[order.order_id]?.po_packing : 0) > parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_finishing !== null ? resultData.order_po[order.order_id]?.po_finishing : 0) ? 'background:#ffc8c8;' : ''">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_packing !== null ? resultData.order_po[order.order_id]?.po_packing : 0 }}</td>
                                    <td style="text-align: center;" :style="parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_ship_qty !== null ? resultData.order_po[order.order_id]?.po_ship_qty : 0) > parseFloat(resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_packing !== null ? resultData.order_po[order.order_id]?.po_packing : 0) ? 'background:#ffc8c8;' : ''">{{ resultData.order_po.hasOwnProperty(order.order_id) && resultData.order_po[order.order_id]?.po_ship_qty !== null ? resultData.order_po[order.order_id]?.po_ship_qty : 0 }}</td>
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
                                                    <td style="text-align:center;cursor:pointer;color:#089bab;" @click="showDetails(item)">{{ item.item_name }}</td>
                                                    <td style="text-align:center;">{{ item.uom }}</td>
                                                    <td style="text-align:center;">{{ item.consumption }}</td>
                                                    <td style="text-align:center;">{{ parseInt(parseFloat(item.consumption) * parseInt(item.garments_qty)) }}</td>
                                                    <td style="text-align:center;" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.booking_details.hasOwnProperty(item.id) && orderBomData.booking_details[item.id]?.booking_qty !== null ? orderBomData.booking_details[item.id]?.booking_qty : 0 }}</td>
                                                    <td style="text-align:right;" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.booking_details.hasOwnProperty(item.id) && orderBomData.booking_details[item.id]?.booking_value !== null ? orderBomData.booking_details[item.id]?.booking_value : '0.00' }}</td>
                                                    <td style="text-align:center;" @click="showDetails(item)" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0 }}</td>
                                                    <td style="text-align:right;" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_value !== null ? orderBomData.pi_details[item.id]?.pi_value : '0.00' }}</td>
                                                    <td style="text-align:center;" @click="showDetails(item)" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.btb_qty !== null ? orderBomData.pi_details[item.id]?.btb_qty : 0 }}</td>
                                                    <td style="text-align:right;" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.btb_value !== null ? orderBomData.pi_details[item.id]?.btb_value : '0.00' }}</td>
                                                    <td style="text-align:center;" @click="showDetails(item)" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.import_qty !== null ? orderBomData.pi_details[item.id]?.import_qty : 0 }}</td>
                                                    <td style="text-align:right;" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.imp_value !== null ? orderBomData.pi_details[item.id]?.imp_value : '0.00' }}</td>
                                                    <td style="text-align:center;" @click="showDetails(item)" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.received_qty !== null ? orderBomData.pi_details[item.id]?.received_qty : 0 }}</td>
                                                    <td style="text-align:right;" :style="parseInt(orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.pi_qty !== null ? orderBomData.pi_details[item.id]?.pi_qty : 0) > 0 ? '' : 'background:#ffc8c8;'">{{ orderBomData.pi_details.hasOwnProperty(item.id) && orderBomData.pi_details[item.id]?.received_value !== null ? orderBomData.pi_details[item.id]?.received_value : '0.00' }}</td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr><td colspan="15" class="text-center text-danger">No Data Found</td></tr>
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

        <!-- Start :: Item Details Modal-->
        <div id="right_modal_item" v-if="orederItemDetails" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a @click="orederItemDetails = false" class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                        <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="modal-title-right">Item {{ stage[type] }} Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-content-result" id="content-result">
                            <div class="row" v-if="itemLoader">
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
                                                    <td><b>Item</b></td>
                                                    <td><b>:</b> {{ itemData.item_name }}</td>
                                                    <td><b>UOM</b></td>
                                                    <td><b>:</b> {{ itemData.uom }}</td>
                                                    <td><b>Unit Consumption</b></td>
                                                    <td><b>:</b> {{ itemData.consumption }}</td>
                                                    <td><b>Required Qty</b></td>
                                                    <td><b>:</b> {{ parseInt(parseFloat(itemData.consumption) * parseInt(itemData.garments_qty)) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <br>
                                <div class="panel col-md-12">
                                    <div class="panel-heading font-weight-bold" style="background: #089bab;color: white;height:40px;padding-top:10px;">PI Information</div>
                                    <div class="panel-body" style="border:1px solid #dee2e6;">
                                        <template v-if="Object.values(itemDetails.pi_details).length > 0">
                                            <template v-for="(pi,i) in Object.values(itemDetails.pi_details)">
                                                <div class="col-md-12 py-2" :key="i" style="display:flex;flex-wrap:wrap;justify-content:space-between;border: 1px solid #dee2e6;">
                                                    <div><b>PI No:</b>{{ pi.pi_no }}</div>
                                                    <div><b>Supplier:</b>{{ pi.sup_name }}</div>
                                                </div>
                                                <template v-for="(item,j) in pi.items">
                                                    <template v-if="item.item_name == 'Zipper' || item.item_name == 'Hidden Zipper' || item.item_name == 'Drawcord' || item.item_name == 'Draw Cord'">
                                                        <table class="table table-sm table-bordered table-hover mb-3" style="display: table" :key="i+'_'+j">
                                                            <thead>
                                                                <tr class="sticky-top">
                                                                    <th scope="col" class="font-weight-bold text-center">Tape Color</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Size Measurement</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Teeth Color</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Puller Color</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Qty</th>
                                                                    <th scope="col" class="font-weight-bold text-right">Value</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <template v-for="(d,dk) in item.size_details">
                                                                    <tr :key="i+'_'+j+'_'+dk" class="sticky-heading-2">
                                                                        <td colspan="6" style="vertical-align: top !important;"> <span v-if="item.mr_buyer_b_id === '68'">{{ d.clr_name }} | {{ d.pc_nine }}</span> <span v-else>{{ d.clr_name }}</span></td>
                                                                    </tr>
                                                                    <template v-for="(t, tk) in d.tape">
                                                                        <template v-for="(s, sk) in t.sizes">
                                                                            <tr :key="dk+'_'+tk+'_'+sk">
                                                                                <td class="text-center" v-if="sk === 0" :rowspan="t.rowSpan" style="vertical-align: top !important;padding-top: 15px;">
                                                                                    {{t.tape_color}}
                                                                                </td>
                                                                                <td class="text-center">{{s.size_length}}</td>
                                                                                <td>{{s.teeth_color}}</td>
                                                                                <td>{{s.puller_color}}</td>
                                                                                <td class="text-center">{{s.pi_qty}}</td>
                                                                                <td class="text-right">{{ s.pi_value }}</td>
                                                                            </tr>
                                                                        </template>
                                                                        <tr :key="i+'_'+j+'_'+tk+'_total'">
                                                                            <td colspan="4">Total</td>
                                                                            <td class="text-center">
                                                                                {{ t.tape_qty }}
                                                                            </td>
                                                                            <td class="text-right">
                                                                                {{ t.tape_value }}
                                                                            </td>
                                                                        </tr>
                                                                    </template>
                                                                </template>
                                                                <tr :key="i+'_'+j+'_total'">
                                                                    <td colspan="4" class=" font-weight-bold">Total</td>
                                                                    <td class="text-center  font-weight-bold">
                                                                        {{ item.pi_qty }}
                                                                    </td>
                                                                    <td class="text-right  font-weight-bold">
                                                                        {{ item.pi_value }}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </template>
                                                    <template v-else-if="item.item_name == 'Thread' || item.item_name == 'D-core'">
                                                        <table class="table table-sm table-bordered table-hover mb-3" style="display: table" :key="i+'_'+j">
                                                            <thead>
                                                                <tr class="sticky-top">
                                                                    <th scope="col" class="font-weight-bold text-center">Color</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Shade</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Remarks</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Brand</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Tex</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Qty</th>
                                                                    <th scope="col" class="font-weight-bold text-center">Value</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <template v-for="(d,dk) in item.size_details">
                                                                    <template v-for="(t, tk) in d.shades">
                                                                        <template v-for="(s, sk) in t.texes">
                                                                            <tr :key="i+'_'+j+'_'+dk+'_'+tk+'_'+sk">
                                                                                <td class="text-center" v-if="sk === 0 && tk === 0" :rowspan="d.rowSpan" style="vertical-align: top !important;">
                                                                                    <template v-if="d.clr_name">
                                                                                        <span v-if="item.mr_buyer_b_id === '68'">{{ d.clr_name }} | {{ d.pc_nine }}</span>
                                                                                        <span v-else>{{ d.clr_name }}</span>
                                                                                    </template>

                                                                                </td>
                                                                                <td class="text-center" v-if="sk === 0" :rowspan="t.rowSpan" style="vertical-align: top !important;padding-top: 15px;">
                                                                                    {{t.shade_name}}
                                                                                </td>
                                                                                <td class="text-center" v-if="sk === 0" :rowspan="t.rowSpan" style="vertical-align: top !important;padding-top: 15px;">
                                                                                    {{t.remarks}}
                                                                                </td>

                                                                                <td class="text-center">{{s.brand_name}}</td>
                                                                                <td class="text-center">{{s.tex_name}} ({{s.length}}M)</td>
                                                                                <td class="text-center">{{s.pi_qty}}</td>
                                                                                <td class="text-right">{{ s.pi_value }}</td>
                                                                            </tr>
                                                                        </template>
                                                                    </template>
                                                                </template>
                                                                <tr :key="i+'_'+j+'_total'">
                                                                    <td colspan="5" class="font-weight-bold">Total</td>
                                                                    <td class="text-center font-weight-bold">
                                                                        {{ item.pi_qty }}
                                                                    </td>
                                                                    <td class="text-right font-weight-bold">
                                                                        {{ item.pi_value }}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </template>
                                                    <template v-else>
                                                        <template v-if="item.size_details.length">
                                                            <table class="table table-sm table-bordered table-hover mb-3" style="display: table" :key="i+'_'+j">
                                                                <thead>
                                                                    <tr class="sticky-top">
                                                                        <th scope="col" class="font-weight-bold text-center" width="30%">Item</th>
                                                                        <th scope="col" class="font-weight-bold text-center" width="15%" v-if="parseInt(item.depends_on) == 1 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">Color</th>
                                                                        <th scope="col" class="font-weight-bold text-center" width="15%" v-if="parseInt(item.depends_on) == 2 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">Size</th>
                                                                        <th scope="col" class="font-weight-bold text-center" width="10%">UOM</th>
                                                                        <th scope="col" class="font-weight-bold text-center" width="10%">Qty</th>
                                                                        <th scope="col" class="font-weight-bold text-center" width="15%">Value</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="(s,sk)  in item.size_details" :key="i+'_'+j+'_'+sk">
                                                                        <td class="text-center" width="30%" v-if="sk === 0" :rowspan="item.rowSpan" style="vertical-align: top !important;">{{item.item_name}}</td>
                                                                        <td class="text-center" width="15%"  v-if="parseInt(item.depends_on) == 1 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">
                                                                            <template v-if="s.clr_name">
                                                                                <span v-if="item.mr_buyer_b_id === '68'">{{ s.clr_name }} | {{ s.pc_nine }}</span>
                                                                                <span v-else>{{ s.clr_name }}</span>
                                                                            </template>
                                                                        </td>
                                                                        <td width="15%" class="text-center" v-if="parseInt(item.depends_on) == 2 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">{{s.size_name}}</td>
                                                                        <td width="10%" class="text-center">{{ s.uom_name }}</td>
                                                                        <td width="10%" class="text-center">{{ s.pi_qty }}</td>
                                                                        <td width="15%" class="text-right">{{ s.pi_value }}</td>
                                                                        
                                                                    </tr>
                                                                    <tr :key="i+'_'+j+'_total'">
                                                                        <td colspan="3" class="font-weight-bold">Total</td>
                                                                        <td class="text-center font-weight-bold">
                                                                            {{ item.pi_qty }}
                                                                        </td>
                                                                        <td class="text-right font-weight-bold">
                                                                            {{ item.pi_value }}
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </template>
                                                        <template v-else>
                                                            <table class="table table-sm table-bordered table-hover mb-3" style="display: table" :key="i+'_'+j">
                                                                <thead>
                                                                    <tr class="sticky-top">
                                                                        <th scope="col" class="font-weight-bold text-center" width="45%">Item</th>
                                                                        <th scope="col" class="font-weight-bold text-center" width="10%">UOM</th>
                                                                        <th scope="col" class="font-weight-bold text-center" width="10%">Qty</th>
                                                                        <th scope="col" class="font-weight-bold text-center" width="15%">Value</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="45%" class="text-center">{{item.item_name}}</td>
                                                                        <td width="10%" class="text-center">{{item.uom_name}}</td>
                                                                        <td width="10%" class="text-center">{{item.pi_qty}}</td>
                                                                        <td class="text-right">{{ item.pi_value }}</td>
                                                                    </tr>
                                                                    <!-- <tr v-if="i+1 === Object.keys(data).length">
                                                                        <th scope="col" class="bg-primary" colspan="3">Total</th>
                                                                        <th scope="col" class="bg-primary text-center"> {{ data_total_receive_qty }}</th>
                                                                    </tr> -->
                                                                </tbody>
                                                            </table>
                                                        </template>
                                                    </template>
                                                </template>
                                            </template>
                                        </template>
                                    </div>
                                </div>
                               
                                <div class="panel col-md-12">
                                    <div class="panel-heading font-weight-bold" style="background: #089bab;color: white;height:40px;padding-top:10px;">BTB Information</div>
                                    <div class="panel-body" style="border:1px solid #dee2e6;">
                                        <table class="table table-sm table-bordered custom-table">
                                            <thead>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">SL</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">BTB</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">SUPPLIER</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">AMEND</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">PI NO</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">QTY</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">VALUE</th>
                                            </thead>
                                            <tbody>
                                                <template v-if="Object.values(itemDetails.btb_details).length > 0">
                                                    <template v-for="(btb,i) in Object.values(itemDetails.btb_details)">
                                                        <template v-for="(amend,j) in Object.values(btb.amends)">
                                                            <tr v-for="(item,k) in Object.values(amend.pi_list)" :key="i+'_'+j+'_'+k">
                                                                <td style="text-align:center;">{{ i+1 }}</td>
                                                                <td style="text-align:center;">{{ btb.lc_no }}</td>
                                                                <td style="text-align:center;">{{ btb.sup_name }}</td>
                                                                <td style="text-align:center;">{{ amend.amend_no }}</td>
                                                                <td style="text-align:center;">{{ item.pi_no }}</td>
                                                                <td style="text-align:center;">{{ item.qty }}</td>
                                                                <td style="text-align:right;">{{ item.value }}</td>
                                                            </tr>
                                                        </template>
                                                    </template>
                                                </template>
                                                <template v-else>
                                                    <tr><td colspan="7" class="text-center text-danger">No Data Found</td></tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="panel col-md-12">
                                    <div class="panel-heading font-weight-bold" style="background: #089bab;color: white;height:40px;padding-top:10px;">Consignment Information</div>
                                    <div class="panel-body" style="border:1px solid #dee2e6;">
                                        <table class="table table-sm table-bordered custom-table">
                                            <thead>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">SL</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">BL NO</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">BTB</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">SUPPLIER</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">PI NO</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">QTY</th>
                                                <th style="text-align:center;" class="font-weight-bold child-sticky-head">VALUE</th>
                                            </thead>
                                            <tbody>
                                                <template v-if="Object.values(itemDetails.consignment_details).length > 0">
                                                        <tr v-for="(item,i) in Object.values(itemDetails.consignment_details)" :key="i">
                                                            <td style="text-align:center;">{{ i+1 }}</td>
                                                            <td style="text-align:center;">{{ item.bl_no }}</td>
                                                            <td style="text-align:center;">{{ item.lc_no }}</td>
                                                            <td style="text-align:center;">{{ item.sup_name }}</td>
                                                            <td style="text-align:center;">{{ item.pi_no }}</td>
                                                            <td style="text-align:center;">{{ item.qty }}</td>
                                                            <td style="text-align:right;">{{ parseFloat(item.value).toFixed(2) }}</td>
                                                        </tr>
                                                </template>
                                                <template v-else>
                                                    <tr><td colspan="7" class="text-center text-danger">No Data Found</td></tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="panel col-md-12">
                                    <div class="panel-heading font-weight-bold" style="background: #089bab;color: white;height:40px;padding-top:10px;">Store Information</div>
                                    <div class="panel-body" style="border:1px solid #dee2e6;">
                                        <div class="col-md-12 table-responsive" v-if="itemData.category === 'Fabric'">
                                            <table class="table table-sm table-bordered custom-table">
                                                <thead>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">SL</th>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">BUYER</th>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">SUPPLIER</th>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">INVIOCE NO</th>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">CHALLAN NO</th>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">COLOR</th>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">ARTICLE</th>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">PACKAGE QTY</th>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">TOTAL ROLL</th>
                                                    <th style="text-align:center;" class="font-weight-bold child-sticky-head">TOTAL INVOICE YDS</th>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(itemDetails.fabric_inspection).length > 0">
                                                            <tr v-for="(item,i) in Object.values(itemDetails.fabric_inspection)" :key="i">
                                                                <td style="text-align:center;">{{ i+1 }}</td>
                                                                <td style="text-align:center;">{{ item.b_name }}</td>
                                                                <td style="text-align:center;">{{ item.sup_name }}</td>
                                                                <td style="text-align:center;">{{ item.inv_no }}</td>
                                                                <td style="text-align:center;">{{ item.challan_no }}</td>
                                                                <td style="text-align:center;">{{ item.ref_clr_name }}</td>
                                                                <td style="text-align:center;">{{ item.art_name }}</td>
                                                                <td style="text-align:center;">{{ item.package }}</td>
                                                                <td style="text-align:center;">{{ item.total_roll }}</td>
                                                                <td style="text-align:center;">{{ item.total_inv_yds }}</td>
                                                            </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr><td colspan="10" class="text-center text-danger">No Data Found</td></tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12 table-responsive" v-else>
                                            <template v-if="Object.values(itemDetails.accessories_info).length > 0">
                                                <template v-for="(gi,i) in Object.values(itemDetails.accessories_info)">
                                                    <div class="col-md-12 py-3" :key="i" style="border: 1px solid #dee2e6;"><b>Challan No:</b>{{ gi.challan_no }}</div>
                                                    <template v-for="(item,j) in gi.items">
                                                        <template v-if="item.item_name == 'Zipper' || item.item_name == 'Hidden Zipper' || item.item_name == 'Drawcord' || item.item_name == 'Draw Cord'">
                                                            <table class="table table-sm table-bordered table-hover mb-3" style="display: table" :key="i+'_'+j">
                                                                <thead>
                                                                    <tr class="sticky-top">
                                                                        <th scope="col" class="font-weight-bold text-center">Tape Color</th>
                                                                        <th scope="col" class="font-weight-bold text-center">Size Measurement</th>
                                                                        <th scope="col" class="font-weight-bold text-center">Teeth Color</th>
                                                                        <th scope="col" class="font-weight-bold text-center">Puller Color</th>
                                                                        <th scope="col" class="font-weight-bold text-center">Qty</th>
                                                                        <th scope="col" class="font-weight-bold text-center"> Receive Qty</th>
                                                                        <th scope="col" class="font-weight-bold text-right"> Receive Value</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <template v-for="(d,dk) in item.size_details">
                                                                        <tr :key="i+'_'+j+'_'+dk" class="sticky-heading-2">
                                                                            <td colspan="7" style="vertical-align: top !important;"> <span v-if="item.mr_buyer_b_id === '68'">{{ d.clr_name }} | {{ d.pc_nine }}</span> <span v-else>{{ d.clr_name }}</span> | PI NO: {{d.tape[0].sizes[0].pi_no ?? null }}</td>
                                                                        </tr>
                                                                        <template v-for="(t, tk) in d.tape">
                                                                            <template v-for="(s, sk) in t.sizes">
                                                                                <tr :key="dk+'_'+tk+'_'+sk">
                                                                                    <td class="text-center" v-if="sk === 0" :rowspan="t.rowSpan" style="vertical-align: top !important;padding-top: 15px;">
                                                                                        {{t.tape_color}}
                                                                                    </td>
                                                                                    <td class="text-center">{{s.size_length}}</td>
                                                                                    <td>{{s.teeth_color}}</td>
                                                                                    <td>{{s.puller_color}}</td>
                                                                                    <td class="text-center">{{s.pi_qty}}</td>
                                                                                    <td class="text-center">{{ s.receive_qty }}</td>
                                                                                    <td class="text-right">{{ s.imp_value ? s.imp_value : s.pi_value }}</td>
                                                                                </tr>
                                                                            </template>
                                                                            <tr :key="i+'_'+j+'_total'">
                                                                                <td colspan="5" class="font-weight-bold">Total</td>
                                                                                <td class="text-center font-weight-bold">
                                                                                    {{ t.total_receive_qty }}
                                                                                </td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </template>
                                                                    </template>

                                                                </tbody>
                                                            </table>
                                                        </template>
                                                        <template v-else-if="item.item_name == 'Thread' || item.item_name == 'D-core'">
                                                            <table class="table table-sm table-bordered table-hover mb-3" style="display: table" :key="i+'_'+j">
                                                                <thead>
                                                                    <tr class="sticky-top">
                                                                        <th scope="col" class="font-weight-bold text-center">Color</th>
                                                                        <th scope="col" class="font-weight-bold text-center">Shade</th>
                                                                        <th scope="col" class="font-weight-bold text-center">Remarks</th>
                                                                        <th scope="col" class="font-weight-bold text-center">Brand</th>
                                                                        <th scope="col" class="font-weight-bold text-center">Tex</th>
                                                                        <th scope="col" class="font-weight-bold text-center">Qty</th>
                                                                        <th scope="col" class="font-weight-bold text-center"> Receive Qty</th>
                                                                        <th scope="col" class="font-weight-bold text-right"> Receive Value</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <template v-for="(d,dk) in item.size_details">
                                                                        <template v-for="(t, tk) in d.shades">
                                                                            <template v-for="(s, sk) in t.texes">
                                                                                <tr :key="i+'_'+j+'_'+dk+'_'+tk+'_'+sk">
                                                                                    <td class="text-center" v-if="sk === 0 && tk === 0" :rowspan="d.rowSpan" style="vertical-align: top !important;">
                                                                                        <template v-if="d.clr_name">
                                                                                            <span v-if="item.mr_buyer_b_id === '68'">{{ d.clr_name }} | {{ d.pc_nine }}</span>
                                                                                            <span v-else>{{ d.clr_name }}</span>
                                                                                        </template>

                                                                                    </td>
                                                                                    <td class="text-center" v-if="sk === 0" :rowspan="t.rowSpan" style="vertical-align: top !important;padding-top: 15px;">
                                                                                        {{t.shade_name}}
                                                                                    </td>
                                                                                    <td class="text-center" v-if="sk === 0" :rowspan="t.rowSpan" style="vertical-align: top !important;padding-top: 15px;">
                                                                                        {{t.remarks}}
                                                                                    </td>

                                                                                    <td class="text-center">{{s.brand}}</td>
                                                                                    <td class="text-center">{{s.tex_name}} ({{s.length}}M)</td>
                                                                                    <td class="text-center">{{s.pi_qty}}</td>
                                                                                    <td class="text-center">{{ s.receive_qty }}</td>
                                                                                    <td class="text-right">{{ s.imp_value ? s.imp_value : s.pi_value }}</td>
                                                                                </tr>
                                                                            </template>
                                                                        </template>
                                                                    </template>

                                                                </tbody>
                                                            </table>
                                                        </template>
                                                        <template v-else>
                                                            <template v-if="item.size_details.length">
                                                                <table class="table table-sm table-bordered table-hover mb-3" style="display: table" :key="i+'_'+j">
                                                                    <thead>
                                                                        <tr class="sticky-top">
                                                                            <th scope="col" class="font-weight-bold text-center" width="30%">Item</th>
                                                                            <th scope="col" class="font-weight-bold text-center" width="15%" v-if="parseInt(item.depends_on) == 1 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">Color</th>
                                                                            <th scope="col" class="font-weight-bold text-center" width="15%" v-if="parseInt(item.depends_on) == 2 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">Size</th>
                                                                            <th scope="col" class="font-weight-bold text-center" width="10%">UOM</th>
                                                                            <th scope="col" class="font-weight-bold text-center" width="10%">Qty</th>
                                                                            <th scope="col" class="font-weight-bold text-center" width="15%"> Receive Qty</th>
                                                                            <th scope="col" class="font-weight-bold text-right"> Receive Value</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-for="(s,sk)  in item.size_details" :key="i+'_'+j+'_'+sk">
                                                                            <td class="text-center" width="30%" v-if="sk === 0" :rowspan="item.rowSpan" style="vertical-align: top !important;">{{item.item_name}}</td>
                                                                            <td class="text-center" width="15%"  v-if="parseInt(item.depends_on) == 1 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">
                                                                                <template v-if="s.clr_name">
                                                                                    <span v-if="item.mr_buyer_b_id === '68'">{{ s.clr_name }} | {{ s.pc_nine }}</span>
                                                                                    <span v-else>{{ s.clr_name }}</span>
                                                                                </template>
                                                                            </td>
                                                                            <td width="15%" class="text-center" v-if="parseInt(item.depends_on) == 2 || parseInt(item.depends_on) == 3 || parseInt(item.depends_on) == 5">{{s.size_name}}</td>
                                                                            <td width="10%" class="text-center">{{ s.uom_name }}</td>
                                                                            <td width="10%" class="text-center">{{ s.pi_qty }}</td>
                                                                            <td width="15%" class="text-center">{{ s.receive_qty }}</td>
                                                                            <td width="15%" class="text-right">{{ s.imp_value ? s.imp_value : s.pi_value }}</td>
                                                                            
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </template>
                                                            <template v-else>
                                                                <table class="table table-sm table-bordered table-hover mb-3" style="display: table" :key="i+'_'+j">
                                                                    <thead>
                                                                        <tr class="sticky-top">
                                                                            <th scope="col" class="font-weight-bold text-center" width="45%">Item</th>
                                                                            <th scope="col" class="font-weight-bold text-center" width="10%">UOM</th>
                                                                            <th scope="col" class="font-weight-bold text-center" width="10%">Qty</th>
                                                                            <th scope="col" class="font-weight-bold text-center" width="15%"> Receive Qty</th>
                                                                            <th scope="col" class="font-weight-bold text-right"> Receive Value</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td width="45%" class="text-center">{{item.item_name}}</td>
                                                                            <td width="10%" class="text-center">{{item.uom_name}}</td>
                                                                            <td width="10%" class="text-center">{{item.pi_qty}}</td>
                                                                            <td class="text-center">{{ item.receive_qty }}</td>
                                                                            <td class="text-right">{{ item.imp_value ? item.imp_value : item.pi_value }}</td>
                                                                        </tr>
                                                                        <!-- <tr v-if="i+1 === Object.keys(data).length">
                                                                            <th scope="col" class="bg-primary" colspan="3">Total</th>
                                                                            <th scope="col" class="bg-primary text-center"> {{ data_total_receive_qty }}</th>
                                                                        </tr> -->
                                                                    </tbody>
                                                                </table>
                                                            </template>
                                                        </template>
                                                    </template>
                                                </template>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="inner_buttons">
                            <a class=" prev_btn btn btn-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="orederItemDetails = false"><i class="las la-times"></i> Close </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
         <!-- End :: Item Details Modal-->
    </div>
</template>

<script>
export default {
    name: "OrderToShipReport",
    data() {
        return {
            orderBOMDetails:false,
            orederItemDetails:false,
            loader:false,
            itemLoader:false,
            orderData:{},
            orderBomData:{},
            itemData:{},
            itemDetails:{},
            type:'',
            stage:{1:'PI',2:'BTB',3:'Consignment',4:'Store'}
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

        },
        showDetails(item,type)
        {
            this.itemData = item;
            this.itemDetails = {};
            this.type = type;//1=PI,2=BTB,3=Consignment,4=Gate In Details
            let flag = false;
            let data = {pi_ids:[],import_child_pi_ids:[],gate_in_details_id:[],bom_id:item.id,type:type,category:item.category};
            
            if(parseInt(this.orderBomData.pi_details.hasOwnProperty(item.id) && this.orderBomData.pi_details[item.id]?.pi_qty !== null ? this.orderBomData.pi_details[item.id]?.pi_qty : 0) > 0)
            {
                data.pi_ids = this.orderBomData.pi_details[item.id]?.pi_id;
            }

            if(parseInt(this.orderBomData.pi_details.hasOwnProperty(item.id) && this.orderBomData.pi_details[item.id]?.import_qty !== null ? this.orderBomData.pi_details[item.id]?.import_qty : 0) > 0)
            {
                data.import_child_pi_ids = this.orderBomData.pi_details[item.id]?.import_child_pi;
            }

            if(parseInt(this.orderBomData.pi_details.hasOwnProperty(item.id) && this.orderBomData.pi_details[item.id]?.received_qty !== null ? this.orderBomData.pi_details[item.id]?.received_qty : 0) > 0)
            {
                data.gate_in_details_id = this.orderBomData.pi_details[item.id]?.gate_in_details_id;
            }
           
            if(!flag)
            {
                this.itemLoader = true;
                this.orederItemDetails = true;
                axios.post(`builder/order-item-details`,data)
                .then((response) => {
                    this.itemLoader = false;
                    this.itemDetails = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
            }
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
.sticky-head2{
    position: sticky;
    top:30px !important;
    z-index:999;
}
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

<template>
     <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-12">
                            <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                title="" data-original-title="Back" class="view prev_btn"
                                @click="$emit('hideModal')"><i class="las la-chevron-left"></i></a>
                            <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">
                                <template v-if="unit.type == 'all'">{{ unit.unit_name }} All Orders</template>
                                <template v-else-if="unit.type == 'complete'">{{ unit.unit_name }} All BOM Complete Orders</template>
                                <template v-else>{{ unit.unit_name }} All BOM Incomplete Orders</template>
                            </h5>
                        </div>
                    </div>
                </div>
                <div class="modal-body">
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
                        <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                            <div class="panel">
                                <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                    <table class="table table-bordered table-sm w-100" id="dataTable">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th class="text-center sticky-head font-weight-bold">SL</th>
                                                <th class="text-center sticky-head font-weight-bold">Order Code</th>
                                                <th class="text-center sticky-head font-weight-bold">Buyer</th>
                                                <th class="text-center sticky-head font-weight-bold">Brand</th>
                                                <th class="text-center sticky-head font-weight-bold">Style</th>
                                                <th class="text-center sticky-head font-weight-bold">Product Type</th>
                                                <th class="text-center sticky-head font-weight-bold">Gender</th>
                                                <th class="text-center sticky-head font-weight-bold">Garment Type</th>
                                                <th class="text-center sticky-head font-weight-bold">Season</th>
                                                <th class="text-center sticky-head font-weight-bold">Order Qty</th>
                                                <th class="text-center sticky-head font-weight-bold">PCD Date</th>
                                                <th class="text-center sticky-head font-weight-bold">Delivery Date</th>
                                                <th class="text-center sticky-head font-weight-bold">PI Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="order_list.length > 0">
                                                <tr v-for="(order,i) in order_list" :key="i">
                                                    <td class="text-center">{{i+1}}</td>
                                                    <td class="text-center">
                                                        <a class="text-primary" @click="showBomDetails(order)">{{order.order_code}}</a>
                                                    </td>
                                                    <td class="text-center">{{order.buyer}}</td>
                                                    <td class="text-center">{{order.brand}}</td>
                                                    <td class="text-center">{{order.stl_no}}</td>
                                                    <td class="text-center">{{order.product_type}}</td>
                                                    <td class="text-center">{{order.gender}}</td>
                                                    <td class="text-center">{{order.garment_type}}</td>
                                                    <td class="text-center">{{order.season}}</td>
                                                    <td class="text-center">{{order.order_qty}}</td>
                                                    <td class="text-center">{{order.pcd_date}}</td>
                                                    <td class="text-center">{{order.order_delivery_date}}</td>
                                                    <td class="text-center">
                                                        <template v-if="unit.type == 'all'">
                                                            <button type="button" class="btn btn-sm" :class="parseInt(unit.total_order_ids[order.order_id]) == 1 ? 'btn-outline-success' : 'btn-outline-danger'">{{parseInt(unit.total_order_ids[order.order_id]) == 1 ? 'Complete' : 'Incomplete'}}</button>
                                                        </template>
                                                        <template v-else-if="unit.type == 'complete'"><button type="button" class="btn btn-outline-success btn-sm">Complete</button></template>
                                                        <template v-else><button type="button" class="btn btn-outline-danger btn-sm">Incomplete</button></template>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="inner_buttons">
                        <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip"
                            data-dismiss="modal" @click="$emit('hideModal')"><i class="las la-times"></i> Close
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!--Start:: Bom Details-->
        <div id="splTrack-modal" v-if="bomDetails" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width:90% !important;
                  margin: 50px auto;
                  left: 0;">
                <div class="modal-content" style="height: auto !important;">
                    <div class="modal-header">
                        <div class="container-fluid d-flex" style="justify-content: space-between;">
                            <div class="col-md-8"><h4 class="modal-title text-primary">Order {{order.order_code}} BOM Monitoring</h4></div>
                            <div class="col-md-4 text-right">
                                <div class="form-check d-inline mr-3">
                                    <input type="checkbox" id="qty-status" v-model="qty_show">
                                    <label for="qty-status font-weight-bold"> <b>Show Qty</b></label>
                                </div>
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="bomDetails = false"><i class="fa fa-window-close-o" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body px-0">
                            <div class="container-fluid" style="height:65vh;">
                                <div class="row" v-if="detailsLoader">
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
                                        <table class="table table-bordered table-hover table-sm" border="1" cellpadding="5">
                                            <thead class="bg-primary">
                                                <tr class="sticky-top" style="height: 45px; z-index: 0;">
                                                    <th scope="col" class="table-customization-flat">SL.</th>
                                                    <th scope="col" class="table-customization-flat">Item</th>
                                                    <th scope="col" class="table-customization-flat">UOM</th>
                                                    <th scope="col" class="table-customization-flat">
                                                        Unit Consumption
                                                    </th>
                                                    <th scope="col" class="table-customization-flat">Extra %</th>
                                                    <th scope="col" class="table-customization-flat">
                                                        Total Consumption
                                                    </th>
                                                    <th scope="col" class="table-customization-flat">
                                                        Booking
                                                    </th>
                                                    <th scope="col" class="table-customization-flat">
                                                        PI
                                                    </th>
                                                    <th scope="col" class="table-customization-flat">
                                                        BTB
                                                    </th>
                                                    <th scope="col" class="table-customization-flat">
                                                        Consignment
                                                    </th>
                                                    <th scope="col" class="table-customization-flat">
                                                        Receive
                                                    </th>
                                                    <th scope="col" class="table-customization-flat">
                                                        PI QTY
                                                    </th>
                                                    <th scope="col" class="table-customization-flat">
                                                        Received QTY
                                                    </th>
                                                    <th scope="col" class="table-customization-flat">
                                                        Received (%)
                                                    </th>
                                                </tr>

                                            </thead>

                                            <tbody>
                                                <tr class="sticky-top" style="top:45px;height: 35px; z-index: 0;">
                                                    <th scope="col" colspan="3" style="background-color: #b1dcff;">
                                                        Order NO: {{ order.order_code }}
                                                    </th>
                                                    <th scope="col" colspan="2" style="background-color: #b1dcff;">
                                                        Order QTY:{{ order.order_qty }}
                                                    </th>
                                                    <th scope="col" colspan="2" style="background-color: #b1dcff;">
                                                        Delivery Date: {{ order.order_delivery_date }}
                                                    </th>
                                                    <th scope="col" colspan="2" style="background-color: #b1dcff;">
                                                        PCD: {{ order.pcd }}
                                                    </th>
                                                    <th scope="col" colspan="2" style="background-color: #b1dcff;">
                                                        Buyer: {{ order.buyer }}
                                                    </th>
                                                    <th scope="col" colspan="3" style="background-color: #b1dcff;">
                                                        Style: {{ order.stl_no }}
                                                    </th>
                                                </tr>
                                                <template v-for="( cat_bm_data, b_key, b_index ) in order.ord_bom_cost_bk">
                                                    <template v-if="b_key == 'Fab'">
                                                        <tr class="sticky-top" style="top:80px; z-index: 0;">
                                                            <th colspan="14">Fabric</th>
                                                        </tr>
                                                        <template v-for="(bm_data, bm_key) in cat_bm_data">
                                                            <tr>
                                                                <th scope="row" style=" z-index: 0;">{{ bm_key + 1 }}</th>
                                                                <td>{{ bm_data.item_name }}</td>
                                                                <td>{{ bm_data.uom }}</td>
                                                                <td>{{ bm_data.consumption }}</td>
                                                                <td>{{ bm_data.extra_percent }}</td>
                                                                <td>
                                                                    {{
                                                                        parseFloat(
                                                                            parseFloat(
                                                                                bm_data.consumption
                                                                            ) +
                                                                            parseFloat(
                                                                                parseFloat(
                                                                                    parseFloat(
                                                                                        bm_data.consumption
                                                                                    ) *
                                                                                    parseFloat(
                                                                                        parseFloat(
                                                                                            bm_data.extra_percent
                                                                                        ) / 100
                                                                                    )
                                                                                )
                                                                            )
                                                                        ).toFixed(2)
                                                                    }}
                                                                </td>
                                                                <th class="text-center"
                                                                    :style="bm_data.booking_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.booking_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.booking_status == '1'"
                                                                        @click="bomModalClick(order, bm_data, 'booking')"><a>Done</a></a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>

                                                                </th>
                                                                <th class="text-center"
                                                                    :style="bm_data.pi_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.pi_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.pi_status == '1'" @click="bomModalClick(order, bm_data, 'pi')"> Done</a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>
                                                                </th>
                                                                <th class="text-center"
                                                                    :style="bm_data.btb_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.pi_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.btb_status == '1'" @click="bomModalClick(order, bm_data, 'btb')"> Done</a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>
                                                                </th>
                                                                <th class="text-center"
                                                                    :style="bm_data.consignment_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.consignment_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.consignment_status == '1'" @click="bomModalClick(order, bm_data, 'consignment')"> Done</a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>
                                                                </th>
                                                                <th class="text-center"
                                                                    :style="bm_data.received_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.received_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.received_status == '1'" @click="bomModalClick(order, bm_data, 'receive')"> Done</a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>

                                                                </th>
                                                                <td>{{ bm_data.pi_qty }}</td>
                                                                <td>{{ bm_data.received_qty }}</td>
                                                                <td class="text-center"
                                                                    :class="bm_data.receive_percentage == '100' ? 'bg-success' : ''">{{
                                                                        bm_data.receive_percentage + ' %' }}
                                                                </td>
                                                            </tr>
                                                        </template>
                                                    </template>
                                                    <template v-if="b_key == 'Trims'">
                                                        <tr class="sticky-top" style="top:80px; z-index: 0;">
                                                            <th colspan="14">Trims</th>
                                                        </tr>
                                                        <template v-for="(bm_data, bm_key) in cat_bm_data">
                                                            <tr>
                                                                <th scope="row" style=" z-index: 0;">{{ bm_key + 1 }}</th>
                                                                <td>{{ bm_data.item_name }}</td>
                                                                <td>{{ bm_data.uom }}</td>
                                                                <td>{{ bm_data.consumption }}</td>
                                                                <td>{{ bm_data.extra_percent }}</td>
                                                                <td>
                                                                    {{
                                                                        parseFloat(
                                                                            parseFloat(
                                                                                bm_data.consumption
                                                                            ) +
                                                                            parseFloat(
                                                                                parseFloat(
                                                                                    parseFloat(
                                                                                        bm_data.consumption
                                                                                    ) *
                                                                                    parseFloat(
                                                                                        parseFloat(
                                                                                            bm_data.extra_percent
                                                                                        ) / 100
                                                                                    )
                                                                                )
                                                                            )
                                                                        ).toFixed(2)
                                                                    }}
                                                                </td>
                                                                <th class="text-center"
                                                                    :style="bm_data.booking_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.booking_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.booking_status == '1'"
                                                                        @click="bomModalClick(order, bm_data, 'booking')">Done</a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>

                                                                </th>
                                                                <th class="text-center"
                                                                    :style="bm_data.pi_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.pi_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.pi_status == '1'" @click="bomModalClick(order, bm_data, 'pi')"> Done</a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>
                                                                </th>
                                                                <th class="text-center"
                                                                    :style="bm_data.btb_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.pi_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.btb_status == '1'" @click="bomModalClick(order, bm_data, 'btb')"> Done</a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>
                                                                </th>
                                                                <th class="text-center"
                                                                    :style="bm_data.consignment_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.consignment_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.consignment_status == '1'" @click="bomModalClick(order, bm_data, 'consignment')"> Done</a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>
                                                                </th>
                                                                <th class="text-center"
                                                                    :style="bm_data.received_status == '1' ? 'background-color: #5ddf33;' : 'background-color: #f4b0af;'" style="font-weight: 390;">
                                                                    <template v-if="qty_show">
                                                                        {{ bm_data.received_qty }}
                                                                    </template>
                                                                    <template v-else>
                                                                        <a v-if="bm_data.received_status == '1'" @click="bomModalClick(order, bm_data, 'receive')"> Done</a>
                                                                        <span v-else>Not&nbsp;Done</span>
                                                                    </template>
                                                                </th>
                                                                <td>{{ bm_data.pi_qty }}</td>
                                                                <td>{{ bm_data.received_qty }}</td>
                                                                <td class="text-center"
                                                                    :class="bm_data.receive_percentage == '100' ? 'bg-success' : ''">{{
                                                                        bm_data.receive_percentage + ' %' }}</td>
                                                            </tr>
                                                        </template>
                                                    </template>


                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--End:: Bom Details-->

        <!--Start:: Bom Sub Details-->
        <div class="modal fade apps-modal" id="bomModal" tabindex="-1" role="dialog" aria-labelledby="appsbomModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 60%; left: 10%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0">
                        <h4 class="font-weight-bold text-left">
                            Information
                        </h4>
                    </div>
                    <div class="modal-body-content" id="printId">
                        <div class="row1">
                            <div class="col">
                                <div v-if="bm_modal.loader">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                                <div v-else class="panel panel-info">
                                    <div class="col-lg-12 invoiceBody mt-0 pb-0" style="background: #eee; padding: 10px;">
                                        <div class="invoice-details mt25 row ">
                                            <div class="well col pb-0">
                                                <ul class="list-unstyled mb0">
                                                    <li><strong>Unit :</strong> {{ bm_modal.order_info.hr_unit_short_name }}</li>
                                                    <li><strong>Buyer :</strong> {{ bm_modal.order_info.buyer }}</li>
                                                    <li><strong>Style :</strong> {{ bm_modal.order_info.stl_no }}</li>
                                                    <li><strong>Order No:</strong> {{ bm_modal.order_info.order_code }}</li>
                                                </ul>
                                            </div>
                                            <div class="col pb-0">
                                                <ul class="list-unstyled mb0 ">
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>Booking No :</strong> {{ bm_modal.bom_info.booking_no }}</li>
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>PI No :</strong> {{ bm_modal.bom_info.pi_no }}</li>
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>PI Value :</strong> {{ bm_modal.bom_info.pi_value }}</li>
                                                    <li v-if="bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>L/C No :</strong> {{ bm_modal.bom_info.lc_no }}</li>
                                                    <li v-if="bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>Consignment Value :</strong> {{ bm_modal.bom_info.consignment_value }}</li>
                                                    <!-- <li><strong>Challan No :</strong> </li> -->
                                                </ul>
                                            </div>
                                            <div class="col pb-0">
                                                <ul class="list-unstyled mb0 pull-right issue-right">
                                                    <li><strong>Supplier :</strong> {{ bm_modal.bom_info.supplier_no }}</li>
                                                    <li v-if="bm_modal.type == 'booking'"><strong>Booking No :</strong> {{ bm_modal.bom_info.booking_no }}</li>
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>File No :</strong> {{ bm_modal.bom_info.file_no }}</li>
                                                    <li v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'"><strong>Contract :</strong> {{ bm_modal.bom_info.contract_no }}</li>
                                                    <!-- <li><strong>BL Date :</strong> </li> -->
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr class="text-center table-success">
                                                    <th>Item Description</th>
                                                    <th>UOM</th>
                                                    <th>Order Qty</th>
                                                    <th>Unit Consumption</th>
                                                    <th>Booking Qty</th>
                                                    <th v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'">PI Qty</th>
                                                    <th v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'">Unit Price</th>
                                                    <th v-if="bm_modal.type == 'consignment' || bm_modal.type == 'receive'">Consignment Qty</th>
                                                    <th v-if="bm_modal.type == 'receive'">Receive Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td>{{ bm_modal.bom_info.item_name }}</td>
                                                    <td>{{ bm_modal.bom_info.uom }}</td>
                                                    <td class="text-right stock-qty">{{ bm_modal.order_info.order_qty }}</td>
                                                    <td class="text-right stock-qty">{{ bm_modal.bom_info.unit_consumption }}</td>
                                                    <td class="text-right issue-qty">{{ bm_modal.bom_info.booking_qty }}</td>
                                                    <td v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'" class="text-right issue-qty">{{ bm_modal.bom_info.pi_qty }}</td>
                                                    <td v-if="bm_modal.type == 'pi' || bm_modal.type == 'btb' || bm_modal.type == 'consignment' || bm_modal.type == 'receive'" class="text-right issue-qty">{{ bm_modal.bom_info.pi_price }}</td>
                                                    <td v-if="bm_modal.type == 'consignment' || bm_modal.type == 'receive'" class="text-right issue-qty">{{ bm_modal.bom_info.consignment_qty }}</td>
                                                    <td v-if="bm_modal.type == 'receive'" class="text-right issue-qty">{{ bm_modal.bom_info.received_qty }}</td>
                                                </tr>

                                            </tbody>
                                        </table>

                                    </div>
                                    <div class="form-group">
                                        <label for="remarks"><strong>Notes</strong>:</label>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!--End:: Bom Sub Details-->
    </div>
</template>

<script>
export default {
    name: "BomOrderList",
    props: ["unit"],
    data() {
        return {
            url: window.location.origin,
            loader: true,
            detailsLoader: false,
            bomDetails: false,
            order_list: [],
            order:{},
            qty_show:false,
            bm_modal:{
                loader:true,
                order_info:{},
                bom_info:{},
                type:'',
            }
        };
    },
    created() {
        this.bomOrderList();
    },
    methods: {
        async bomOrderList()
        {
            this.loader = true;
            let orders = [];
            if(this.unit.type == 'all')
            {
                orders = Object.keys(this.unit.total_order_ids);
            }else if(this.unit.type == 'complete')
            {
                orders = this.unit.complete_order_ids;
            }else{
                orders = this.unit.incomplete_order_ids;
            }
            await axios.post(`/dashboard/unit-bom-order-list`,{orders: orders})
                .then((response) => {
                    this.loader = false;
                    this.order_list = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        async showBomDetails(order)
        {
            this.qty_show = false;
            this.detailsLoader = true;
            this.order = {};
            await axios.get(`/dashboard/order-bom-details/${order.order_id}`)
                .then((response) => {
                    this.detailsLoader = false;
                    this.order = response.data;
                    this.bomDetails = true;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        bomModalClick(order, bm_data, type) {
            this.bm_modal.loader = true;
            this.bm_modal.order_info = order;
            this.bm_modal.bom_info = bm_data;
            this.bm_modal.type = type;
            $("#bomModal").modal('show');
            this.bm_modal.loader = false;
            console.log(this.bm_modal)
        }
    },

};
</script>

<style scoped>
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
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
}

.icon-input {
    margin-bottom: 10px;
    position: relative;
    top: 0px;

}

.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.sticky-head{
    position: sticky;
    top:0 !important;
    z-index:999;
    background: #0796a5;
    color: white;
}
#dataTable thead th,
#dataTable tbody td{font-size: 11px;}
</style>

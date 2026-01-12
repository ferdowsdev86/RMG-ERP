<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pt-0" id="printarea">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div v-if="!fields.isMobile" class="row">
                                <div class="col-sm-3" style="width: 25%; float: left">
                                    <button type="button" class="btn btn-sm btn-primary"
                                        @click="$parent.$parent.filterSectionToggle()"><i class="fa"
                                            :class="!$parent.$parent.filterSection ? 'fa-filter' : 'fa-times'"
                                            aria-hidden="true"></i></button>
                                    <button type="button" class="btn btn-sm btn-success hidden-print"
                                        @click="excelDownload()" data-toggle="tooltip" data-placement="top"
                                        title="Download Details" data-original-title="Excel Download"
                                        style="font-size: 14px">
                                        <i class="fa fa-file-excel-o"></i>
                                    </button>
                                    <button v-if="fields.cut_to_ship_modify" type="button" class="btn btn-sm "
                                        :class="viewType == 'edit' ? 'btn-warning' : 'btn-primary'"
                                        @click="onChangeViewType()"><i class="fa"
                                            :class="viewType == 'edit' ? 'fa-eye' : 'fa-pencil-square-o'"
                                            aria-hidden="true"></i></button>
                                </div>
                                <div class="col-sm-6" style="width: 50%; float: left">
                                    <h4 style="
                                            margin: 4px 10px;
                                            font-weight: bold;
                                            text-align: center;
                                            text-transform: capitalize;
                                        ">
                                        {{ reportName }} Report
                                    </h4>
                                </div>
                            </div>
                            <div v-else class="">
                                <h4 style="text-align: center; text-transform: capitalize;">{{ reportName }} Report</h4>
                            </div>
                            <h6 v-if="fields.shipment_flag"
                                style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                Date: {{ fields.from_delivery_date }} To {{ fields.to_delivery_date }}
                            </h6>
                            <h6 v-if="!fields.shipment_flag"
                                style=" font-weight: bold; text-align: center; text-transform: capitalize;">
                                Production Date: {{ fields.production_date }}
                            </h6>
                        </div>
                        <div v-if="!fields.isMobile" class="table-responsive report-section-fixed" id="excelSection">
                            <table class="table table-bordered table-hover table-sm example-test results-data-table"
                                border="1" id="example">
                                <thead>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Unit</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">&nbsp;Buyer&nbsp;</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">
                                        &nbsp;&nbsp;&nbsp;&nbsp;Style&nbsp;Number&nbsp;&nbsp;&nbsp;&nbsp;</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Product</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Season</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Order No</th>
                                    <!-- <th class="sticky-head bg-primary" style="text-align:center;">Order Delivery Date</th> -->
                                    <th class="sticky-head bg-primary" style="text-align:center;">Order&nbsp;Qty</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">PI&nbsp;Cons.</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">PI&nbsp;Qty</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Receive Qty</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Issue Cons.</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Issue Qty</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;"
                                        v-if="result_data.category === 2">
                                        &nbsp;&nbsp;&nbsp;&nbsp;PO&nbsp;Number&nbsp;&nbsp;&nbsp;&nbsp;</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;width: 100px;"
                                        v-if="result_data.category === 2">
                                        &nbsp;&nbsp;&nbsp;&nbsp;Color&nbsp;Name&nbsp;&nbsp;&nbsp;&nbsp;</th>
                                    <th class="sticky-head bg-primary" style="text-align:center; width:140px;"
                                        v-if="result_data.category === 2">Ex&nbsp;Factory&nbsp;Date</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;"
                                        v-if="result_data.category === 2">PO Qty</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Daily Cutting</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Cutting</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Cutting WIP</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Daily Sewing</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Sewing</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Sewing WIP</th>
                                    <!-- <th class="sticky-head bg-primary" style="text-align:center;">Operation Cost</th> -->
                                    <th class="sticky-head bg-primary" style="text-align:center;">Daily Wash</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Wash</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Wash WIP</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Daily Finishing</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Finishing</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Finishing WIP</th>
                                    <!-- <th class="sticky-head bg-primary" style="text-align:center;">FG</th> -->
                                    <!-- <th class="sticky-head bg-primary" style="text-align:center;">Packing</th> -->
                                    <th class="sticky-head bg-primary" style="text-align:center;">Daily Ship</th>
                                    <th class="sticky-head bg-primary" style="text-align:center;">Ship</th>
                                    <!-- <th class="sticky-head bg-primary" style="text-align:center;">FG Stock</th> -->
                                    <!-- <th class="sticky-head bg-primary" style="text-align:center;">Countries</th> -->
                                </thead>
                                <tr>
                                    <td colspan="16" class="sticky"></td>
                                    <td class="text-center sticky">{{ DailyTotal.daily_cutting }}</td>
                                    <td class="sticky"></td>
                                    <td class="sticky"></td>
                                    <td class="text-center sticky">{{ DailyTotal.daily_sewing }}</td>
                                    <td class="sticky"></td>
                                    <td class="sticky"></td>
                                    <td class="text-center sticky">{{ DailyTotal.daily_wash }}</td>
                                    <td class="sticky"></td>
                                    <td class="sticky"></td>
                                    <td class="text-center sticky">{{ DailyTotal.daily_finishing }}</td>
                                    <td class="sticky"></td>
                                    <td class="sticky"></td>
                                    <td class="text-center sticky">{{ DailyTotal.daily_ship_qty }}</td>
                                    <td class="sticky"></td>

                                </tr>
                                <tbody>
                                    <template v-if="displayedRecords.length > 0">

                                        <!-- <template v-for="(master_data) in displayedRecords"> -->
                                            <template v-for="(order, i) in displayedRecords">
                                                <tr v-for="(po, j) in order.po_list" :key="i + '_' + j">
                                                    <td nowrap v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;text-align:center;">{{ order.unit }}
                                                    </td>
                                                    <td nowrap v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;text-align:center;">{{ order.buyer }}
                                                    </td>
                                                    <td v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;">{{ order.stl_no }}</td>
                                                    <td v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;">{{ order.product_type }}</td>
                                                    <td nowrap v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;">{{ order.season_name }}</td>
                                                    <td nowrap v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;text-align:center; cursor:pointer"
                                                        class="text-success" @click="orderHistory(order)">
                                                        <a data-toggle="tooltip" data-placement="top"
                                                            title="Order Details" data-original-title="">
                                                            {{ order.order_no }}
                                                        </a>
                                                    </td>
                                                    <!-- <td v-if="j===0" :rowspan="parseInt(order.rows)" style="vertical-align:top;text-align:center;">{{ order.order_delivery_date }}</td> -->
                                                    <td v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;text-align:center;">{{ order.order_qty
                                                        }}</td>
                                                    <td v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;text-align:center;">{{
                                                        order.pi_consumption }}</td>
                                                    <td v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;text-align:center;">{{ order.pi_qty }}
                                                    </td>
                                                    <td v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;text-align:center;">{{
                                                        order.receive_qty }}</td>
                                                    <td v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;text-align:center;">{{
                                                        order.issue_consumption }}</td>
                                                    <td v-if="j === 0" :rowspan="parseInt(order.rows)"
                                                        style="vertical-align:top;text-align:center;">{{ (order.issue_qty).toFixed(2)
                                                        }}</td>
                                                    <td v-if="po.ref_pos" data-toggle="tooltip" data-placement="right"
                                                        :title="`Ref Po: ${po.ref_pos}`"
                                                        style="text-align:center; cursor: pointer;" class="text-yellow"
                                                        :style="po.bg_color">{{ po.po_no }}</td>
                                                    <td v-else style="text-align:center;" :style="po.bg_color">{{
                                                        po.po_no }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.clr_name
                                                        }}</td>
                                                    <td style="text-align:center;" :style="po.bg_color">
                                                        {{ po.po_ex_fty }}
                                                    </td>
                                                    <td style="text-align:center;" :style="po.bg_color">{{ po.po_qty }}
                                                    </td>
                                                    <td style="text-align:center;">{{ po.daily_cutting ? po.daily_cutting : 0 }}</td>
                                                    <td style="text-align:center;"
                                                        :style="po.po_opr_color == '1' ? 'background:#f7f7d9;' : ''">
                                                        <a v-if="Math.abs(po.po_cutting) > 0 || viewType == 'edit'"
                                                            class="cursor-pointer" @click="chooseCuttingDetails(po)">
                                                            {{ Math.abs(po.po_cutting) > 0 ? po.po_cutting : 0 }}
                                                        </a>
                                                        <a v-else>0</a>
                                                    </td>
                                                    <td style="text-align:center;" :style="po.bg_color">
                                                        <a v-if="Math.abs(po.cutting_wip) > 0 || viewType == 'edit'"
                                                            class="cursor-pointer"
                                                            @click="onClickProductionHistory(po, '1')">
                                                            {{ Math.abs(po.cutting_wip) > 0 ? po.cutting_wip : 0 }}
                                                        </a>
                                                        <a v-else>0</a>
                                                    </td>
                                                    <td style="text-align:center;">{{ po.daily_sewing ? po.daily_sewing : 0 }}</td>
                                                    <td style="text-align:center;"
                                                        :style="po.po_opr_color == '2' ? 'background:#f7f7d9;' : ''">
                                                        <a v-if="Math.abs(po.po_cutting) > 0 || viewType == 'edit'"
                                                            @click="onClickProductionHistory(po, '2')"
                                                            :class="parseInt(po.po_cutting) > 0 && parseInt(po.po_sewing) > parseInt(po.po_cutting) ? 'text-red fwb' : ''"
                                                            class="cursor-pointer">
                                                            {{ Math.abs(po.po_sewing) > 0 ? po.po_sewing : 0 }}
                                                        </a>
                                                        <a v-else>0</a>
                                                    </td>
                                                    <td style="text-align:center;" :style="po.bg_color">
                                                        <a v-if="Math.abs(po.sewing_wip) > 0 || viewType == 'edit'"
                                                            class="cursor-pointer"
                                                            @click="onClickProductionHistory(po, '2')">
                                                            {{ Math.abs(po.sewing_wip) > 0 ? po.sewing_wip : 0 }}
                                                        </a>
                                                        <a v-else>0</a>
                                                    </td>
                                                    <td style="text-align:center;">{{ po.daily_wash ? po.daily_wash : 0 }}</td>
                                                    <td style="text-align:center;"
                                                        :style="po.po_opr_color == '9' ? 'background:#f7f7d9;' : ''">
                                                        <a v-if="Math.abs(po.po_wash) > 0 || viewType == 'edit'"
                                                            class="cursor-pointer" @click="onClickWashHistory(po, '9')"
                                                            style="text-align:center;"
                                                            :class="parseInt(po.po_cutting) > 0 && parseInt(po.po_wash) > parseInt(po.po_sewing) ? 'text-red fwb' : ''">
                                                            {{ Math.abs(po.po_wash) > 0 ? po.po_wash : 0 }}
                                                        </a>
                                                        <a v-else>0</a>
                                                    </td>
                                                    <td style="text-align:center;" :style="po.bg_color">
                                                        <a v-if="Math.abs(po.wash_wip) > 0 || viewType == 'edit'"
                                                            class="cursor-pointer" @click="onClickWashHistory(po, '9')">
                                                            {{ Math.abs(po.wash_wip) > 0 ? po.wash_wip : 0 }}
                                                        </a>
                                                        <a v-else>0</a>
                                                    </td>
                                                    <td style="text-align:center;">{{ po.daily_finishing ? po.daily_finishing : 0 }}</td>
                                                    <td style="text-align:center;"
                                                        :style="po.po_opr_color == '3' ? 'background:#f7f7d9;' : ''">
                                                        <a v-if="Math.abs(po.po_finishing) > 0 || viewType == 'edit'"
                                                            class="cursor-pointer"
                                                            @click="onClickProductionHistory(po, '3')"
                                                            :class="parseInt(po.po_wash) > 0 && parseInt(po.po_finishing) > parseInt(po.po_wash) ? 'text-red fwb' : ''">
                                                            {{ Math.abs(po.po_finishing) > 0 ? po.po_finishing : 0 }}
                                                        </a>
                                                        <a v-else>0</a>
                                                    </td>
                                                    <td style="text-align:center;" :style="po.bg_color">
                                                        <a v-if="Math.abs(po.finishing_wip) > 0 || viewType == 'edit'"
                                                            class="cursor-pointer"
                                                            @click="onClickProductionHistory(po, '3')">
                                                            {{ Math.abs(po.finishing_wip) > 0 ? po.finishing_wip : 0 }}
                                                        </a>
                                                        <a v-else>0</a>
                                                    </td>
                                                    <!-- <td style="text-align:center;background: #dcffdc;">
                                                        {{ po.po_finishing }}
                                                    </td> -->
                                                    <!-- <td style="text-align:center;background:#cdf3ff;"
                                                        :style="po.bg_color"
                                                        :class="parseInt(po.po_ship_qty) > parseInt(po.po_packing) ? 'text-red fwb' : ''">
                                                        {{ Math.abs(po.po_ship_qty) > 0 ? po.po_ship_qty : 0 }}</td> -->
                                                    <td style="text-align:center;">{{ po.daily_ship_qty ? po.daily_ship_qty : 0 }}</td>
                                                    <td style="text-align:center;background: #ffefd2;">{{ po.fg_stock }}
                                                    </td>
                                                    <!-- <td style="text-align:center;" :style="po.bg_color">{{ po.country }}
                                                    </td> -->
                                                </tr>
                                                <tr class="table-info" v-if="order.summary_flag">
                                                    <td colspan="3" class="text-center">Total</td>
                                                    <td style="text-align:center;" :style="order.bg_color">{{ order.po_qty }}
                                                    </td>
                                                    <td style="text-align:center;">{{ order.daily_cutting ? order.daily_cutting : 0 }}</td>
                                                    <td style="text-align:center;">
                                                        <a>
                                                            {{ Math.abs(order.order_cutting) > 0 ? order.order_cutting : 0 }}
                                                        </a>
                                                    </td>
                                                    <td style="text-align:center;" :style="order.bg_color">
                                                        <a>
                                                            {{ Math.abs(order.cutting_wip) > 0 ? order.cutting_wip : 0 }}
                                                        </a>
                                                    </td>
                                                    <td style="text-align:center;">{{ order.daily_sewing ? order.daily_sewing : 0 }}</td>
                                                    <td style="text-align:center;">
                                                        <a :class="parseInt(order.order_cutting) > 0 && parseInt(order.order_sewing) > parseInt(order.order_cutting) ? 'text-red fwb' : ''">
                                                            {{ Math.abs(order.order_sewing) > 0 ? order.order_sewing : 0 }}
                                                        </a>
                                                    </td>
                                                    <td style="text-align:center;" :style="order.bg_color">
                                                        <a>
                                                            {{ Math.abs(order.sewing_wip) > 0 ? order.sewing_wip : 0 }}
                                                        </a>
                                                    </td>
                                                    <td style="text-align:center;">{{ order.daily_wash ? order.daily_wash : 0 }}</td>
                                                    <td style="text-align:center;">
                                                        <a style="text-align:center;"
                                                            :class="parseInt(order.order_cutting) > 0 && parseInt(order.order_wash) > parseInt(order.order_sewing) ? 'text-red fwb' : ''">
                                                            {{ Math.abs(order.order_wash) > 0 ? order.order_wash : 0 }}
                                                        </a>
                                                    </td>
                                                    <td style="text-align:center;" :style="order.bg_color">
                                                        <a>
                                                            {{ Math.abs(order.wash_wip) > 0 ? order.wash_wip : 0 }}
                                                        </a>
                                                    </td>
                                                    <td style="text-align:center;">{{ order.daily_finishing ? order.daily_finishing : 0 }}</td>
                                                    <td style="text-align:center;">
                                                        <a :class="parseInt(order.order_wash) > 0 && parseInt(order.order_finishing) > parseInt(order.order_wash) ? 'text-red fwb' : ''">
                                                            {{ Math.abs(order.order_finishing) > 0 ? order.order_finishing : 0 }}
                                                        </a>
                                                    </td>
                                                    <td style="text-align:center;" :style="order.bg_color">
                                                        <a>
                                                            {{ Math.abs(order.finishing_wip) > 0 ? order.finishing_wip : 0 }}
                                                        </a>
                                                    </td>
                                                    <!-- <td style="text-align:center;background: #dcffdc;">
                                                        {{ order.order_finishing }}
                                                    </td> -->
                                                    <td style="text-align:center;">
                                                        {{ order.daily_shipping ? order.daily_shipping : 0 }}
                                                    </td>
                                                    <td style="text-align:center;background:#cdf3ff;"
                                                        :class="parseInt(order.order_ship_qty) > parseInt(order.order_packing) ? 'text-red fwb' : ''">
                                                        {{ Math.abs(order.order_ship_qty) > 0 ? order.order_ship_qty : 0 }}</td>
                                                    <!-- <td colspan="2"></td> -->
                                                </tr>
                                            </template>
                                        <!-- </template> -->
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td style="text-align:center;"
                                                :colspan="result_data.category === '1' ? 13 : 26">No Data Found</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                            <div v-if="isLoading">Loading...</div>
                        </div>
                        <template v-else>
                            <CutToShipCard :result_data="result_data" :orderHistory="orderHistory">
                            </CutToShipCard>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        <!-- details view modal -->
        <div class="modal fade apps-modal" id="viewModal" tabindex="-1" role="dialog"
            aria-labelledby="appsbomModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content"
                    style="height:auto; width: 70%; left: 10%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 100px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i
                            class="fa fa-times"></i></button>
                    <div class="content-area pt-4 pl-4 pb-0 flex justify-between">
                        <div>
                            <h4 class="font-weight-bold text-left">
                                <img v-if="viewInfo.opr == '1'"
                                    :src="base_url + '/assets/images/operation/cutting-opr-clr.png'" class="opr-image"
                                    alt="">
                                <img v-if="viewInfo.opr == '2'"
                                    :src="base_url + '/assets/images/operation/sewing-opr-clr.png'" class="opr-image"
                                    alt="">
                                <img v-if="viewInfo.opr == '3'"
                                    :src="base_url + '/assets/images/operation/finishing-opr-clr.png'" class="opr-image"
                                    alt="">
                                <img v-if="viewInfo.opr == '9'"
                                    :src="base_url + '/assets/images/operation/washing-opr-clr.png'" class="opr-image"
                                    alt=""> &nbsp;
                                <!-- <b v-if="viewInfo.opr == '2'">Sewing</b>
                            <b v-if="viewInfo.opr == '3'">Finishing</b>
                            <b v-if="viewInfo.opr == '9'">Wash</b>
                            <b v-if="viewInfo.opr == '1'">Cutting</b> -->
                                {{ viewInfo.po_no }} -
                                Details
                            </h4>
                        </div>
                        <div class="ml-4">
                            <a class="btn btn-sm btn-outline-primary" @click="onClickPrint"><i
                                    class="las la-print"></i></a>
                        </div>
                    </div>
                    <div class="modal-body-content" id="printId">
                        <div class="row1">
                            <div class="col pt-0">
                                <div v-if="viewInfo.loader">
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
                                <div v-else class="panel panel-info">
                                    <div class="panel-body p-0 table-responsive" style="height:400px;overflow:auto">
                                        <table class="table table-striped table-bordered">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th class="sticky-head-no-bg" scope="col">#</th>
                                                    <th class="sticky-head-no-bg" scope="col">
                                                        &nbsp;&nbsp;Date&nbsp;&nbsp;</th>
                                                    <th class="sticky-head-no-bg" scope="col">Floor</th>
                                                    <th class="sticky-head-no-bg" scope="col">Line</th>
                                                    <th class="sticky-head-no-bg" scope="col">Color</th>
                                                    <th class="sticky-head-no-bg" scope="col">Qty</th>
                                                    <th class="sticky-head-no-bg" scope="col">Created&nbsp;by</th>
                                                    <th class="sticky-head-no-bg" scope="col">Created&nbsp;date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-for="(lists, key) in viewInfo.info">
                                                    <tr class="sticky-top" style="top:45px;height: 35px; z-index: 0;">
                                                        <th scope="col" colspan="5"
                                                            style="background-color: #c6e0f5; padding:5px;">
                                                            <b v-if="viewInfo.opr == '2'">Sewing </b>
                                                            <b v-if="viewInfo.opr == '3'">Finishing </b>
                                                            <b v-if="viewInfo.opr == '9'">Wash </b>
                                                            <b v-if="viewInfo.opr == '1'">Cutting </b>
                                                            {{ key }} &nbsp; &nbsp;
                                                            <div v-if="viewType == 'edit' && viewInfo.opr != '9'"
                                                                class="add_item_new">
                                                                <button @click="onClickEntryProd(key, lists.values)"
                                                                    class="btn btn-sm btn-outline-primary"><i
                                                                        class="ace-icon fa fa-plus f-14"></i> Add New {{
                                                                    key }}</button>
                                                            </div>
                                                        </th>
                                                        <th scope="col" colspan="3"
                                                            style="background-color: #c6e0f5; padding:5px;">
                                                            {{ lists.total }}
                                                        </th>
                                                    </tr>
                                                    <tr v-for="(d, j) in lists.values">
                                                        <td>{{ ++j }}</td>
                                                        <td>
                                                            <input @input="onInputProdDate(d)"
                                                                v-if="viewType == 'edit' && d.edit_category == 'new' && viewInfo.opr != '9'"
                                                                type="date" class="form-control" v-model="d.prod_date">
                                                            <p v-else>{{ d.prod_date }}</p>
                                                        </td>
                                                        <td>
                                                            <p
                                                                v-if="viewType == 'view' || d.edit_category == 'existing'">
                                                                {{ viewInfo.opr == 9 && key == 'OUT' &&
                                                                viewInfo.out_line ? viewInfo.out_line.floor :
                                                                d.floor_name }}</p>
                                                        </td>
                                                        <td>
                                                            <p
                                                                v-if="viewType == 'view' || d.edit_category == 'existing'">
                                                                {{ viewInfo.opr == 9 && key == 'OUT' &&
                                                                viewInfo.out_line ? viewInfo.out_line.line : d.line_name
                                                                }}</p>
                                                            <template
                                                                v-else-if="viewType == 'edit' && d.edit_category == 'new' && viewInfo.opr != '9'">
                                                                <p v-if="d.loader_date_flag" class="text-red"
                                                                    v-html="d.loader_date_msg"></p>
                                                                <v-select v-else v-model="d.pt_daily_line_target_id"
                                                                    label="line_name"
                                                                    :reduce="line => line.pt_daily_line_target_id"
                                                                    :options="d.line_list" id="pt_line"
                                                                    placeholder="Type to search line ...">
                                                                </v-select>
                                                            </template>
                                                        </td>
                                                        <td>{{ d.e_clr_name }}</td>
                                                        <td>
                                                            <p v-if="viewType == 'view'">{{ d.prod_qty }}</p>
                                                            <input v-if="viewType == 'edit' && viewInfo.opr != '9'"
                                                                type="number" class="form-control" v-model="d.prod_qty"
                                                                @input="onInputQty(lists)"
                                                                :disabled="d.is_edit_disable || d.pt_daily_line_target_id == null">
                                                        </td>
                                                        <td>
                                                            <a class="text-success" v-if="d.history != null"
                                                                @click="modifyHistory(d.id)">
                                                                modify&nbsp; | &nbsp;
                                                            </a> {{ d.name }}
                                                            <div v-if="d.history != null" class="context-menu"
                                                                :id="'context-menu-modify-' + d.id"
                                                                style="display:none;position:absolute;">
                                                                <table class="table table-bordered">
                                                                    <thead class="table-info">
                                                                        <tr>
                                                                            <th class="sticky-head" scope="col">
                                                                                &nbsp;&nbsp;Date&nbsp;&nbsp;</th>
                                                                            <th class="sticky-head" scope="col">before
                                                                                qty</th>
                                                                            <th class="sticky-head" scope="col">after
                                                                                qty</th>
                                                                            <th class="sticky-head" scope="col">modify
                                                                                by</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-for="history in d.history">
                                                                            <td>{{ history.created_at }}</td>
                                                                            <td>{{ history.old_qty }}</td>
                                                                            <td>{{ history.new_qty }}</td>
                                                                            <td>{{ history.created_by }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </td>
                                                        <td>{{ d.created_at }}</td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="panel-footer" v-if="viewType == 'edit' && viewInfo.opr != '9'">
                                        <div class="btn-section">
                                            <div class="submit-invoice invoice-save-btn pull-left p-2">
                                                <button type="button" class="btn btn-outline-danger"
                                                    @click="onClickClose"> <i class="fa fa-times"></i> Close &nbsp;
                                                </button>
                                            </div>
                                            <div class="submit-invoice invoice-save-btn pull-right p-2">
                                                <button type="button" class="btn btn-outline-success"
                                                    @click="updateProduction">
                                                    <i class="fa fa-save"></i> Update &nbsp; </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-if="showPrintSection" id="cut2ship">
                        <div class="col-sm-12">
                            <div class="panel panel-bd lobidrag">
                                <div class="panel-heading">
                                    <div class="panel-title">
                                        <h4 class="text-center">PO NO : {{ viewInfo.po_no }}</h4>
                                        <table class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="sticky-head-no-bg" scope="col">#</th>
                                                    <th class="sticky-head-no-bg" scope="col">
                                                        &nbsp;&nbsp;Date&nbsp;&nbsp;</th>
                                                    <th class="sticky-head-no-bg" scope="col">Floor</th>
                                                    <th class="sticky-head-no-bg" scope="col">Line</th>
                                                    <th class="sticky-head-no-bg" scope="col">Color</th>
                                                    <th class="sticky-head-no-bg" scope="col">Qty</th>
                                                    <th class="sticky-head-no-bg" scope="col">Created&nbsp;by</th>
                                                    <th class="sticky-head-no-bg" scope="col">Created&nbsp;date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-for="(lists, key) in viewInfo.info">
                                                    <tr class="sticky-top" style="top:45px;height: 35px; z-index: 0;">
                                                        <th scope="col" colspan="5"
                                                            style="background-color: #c6e0f5; padding:5px;">
                                                            <b v-if="viewInfo.opr == '2'">Sewing </b>
                                                            <b v-if="viewInfo.opr == '3'">Finishing </b>
                                                            <b v-if="viewInfo.opr == '9'">Wash </b>
                                                            <b v-if="viewInfo.opr == '1'">Cutting </b>
                                                            {{ key }} &nbsp; &nbsp;
                                                            <div v-if="viewType == 'edit' && viewInfo.opr != '9'"
                                                                class="add_item_new">
                                                                <button @click="onClickEntryProd(key, lists.values)"
                                                                    class="btn btn-sm btn-outline-primary"><i
                                                                        class="ace-icon fa fa-plus f-14"></i> Add New {{
                                                                    key }}</button>
                                                            </div>
                                                        </th>
                                                        <th scope="col" colspan="3"
                                                            style="background-color: #c6e0f5; padding:5px;">
                                                            {{ lists.total }}
                                                        </th>
                                                    </tr>
                                                    <tr v-for="(d, j) in lists.values">
                                                        <td>{{ ++j }}</td>
                                                        <td>
                                                            <input @input="onInputProdDate(d)"
                                                                v-if="viewType == 'edit' && d.edit_category == 'new' && viewInfo.opr != '9'"
                                                                type="date" class="form-control" v-model="d.prod_date">
                                                            <p v-else>{{ d.prod_date }}</p>
                                                        </td>
                                                        <td>
                                                            <p
                                                                v-if="viewType == 'view' || d.edit_category == 'existing'">
                                                                {{ viewInfo.opr == 9 && key == 'OUT' &&
                                                                viewInfo.out_line ? viewInfo.out_line.floor :
                                                                d.floor_name }}</p>
                                                        </td>
                                                        <td>
                                                            <p
                                                                v-if="viewType == 'view' || d.edit_category == 'existing'">
                                                                {{ viewInfo.opr == 9 && key == 'OUT' &&
                                                                viewInfo.out_line ? viewInfo.out_line.line : d.line_name
                                                                }}</p>
                                                            <template
                                                                v-else-if="viewType == 'edit' && d.edit_category == 'new' && viewInfo.opr != '9'">
                                                                <p v-if="d.loader_date_flag" class="text-red"
                                                                    v-html="d.loader_date_msg"></p>
                                                                <v-select v-else v-model="d.pt_daily_line_target_id"
                                                                    label="line_name"
                                                                    :reduce="line => line.pt_daily_line_target_id"
                                                                    :options="d.line_list" id="pt_line"
                                                                    placeholder="Type to search line ...">
                                                                </v-select>
                                                            </template>
                                                        </td>
                                                        <td>{{ d.e_clr_name }}</td>
                                                        <td>
                                                            <p v-if="viewType == 'view'">{{ d.prod_qty }}</p>
                                                            <input v-if="viewType == 'edit' && viewInfo.opr != '9'"
                                                                type="number" class="form-control" v-model="d.prod_qty"
                                                                @input="onInputQty(lists)"
                                                                :disabled="d.is_edit_disable || d.pt_daily_line_target_id == null">
                                                        </td>
                                                        <td>
                                                            <a class="text-success" v-if="d.history != null"
                                                                @click="modifyHistory(d.id)">
                                                                modify&nbsp; | &nbsp;
                                                            </a> {{ d.name }}
                                                            <div v-if="d.history != null" class="context-menu"
                                                                :id="'context-menu-modify-' + d.id"
                                                                style="display:none;position:absolute;">
                                                                <table class="table table-bordered">
                                                                    <thead class="table-info">
                                                                        <tr>
                                                                            <th class="sticky-head" scope="col">
                                                                                &nbsp;&nbsp;Date&nbsp;&nbsp;</th>
                                                                            <th class="sticky-head" scope="col">before
                                                                                qty</th>
                                                                            <th class="sticky-head" scope="col">after
                                                                                qty</th>
                                                                            <th class="sticky-head" scope="col">modify
                                                                                by</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-for="history in d.history">
                                                                            <td>{{ history.created_at }}</td>
                                                                            <td>{{ history.old_qty }}</td>
                                                                            <td>{{ history.new_qty }}</td>
                                                                            <td>{{ history.created_by }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </td>
                                                        <td>{{ d.created_at }}</td>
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

            </div>
        </div>

        <div class="modal fade show" v-if="cuttingModal" id="smallModal" aria-modal="true"
            style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="smallModalLabel">Choose Anyone</h5>
                        <button type="button" @click="cuttingModal = false">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <button @click="poSizeBreakdownModal = true; cuttingModal = false;" type="button"
                            class="btn btn-sm btn-outline-success">PO Size Breakdown Reconciliation</button>
                        <button @click="onClickProductionHistory(po, '1'); cuttingModal = false;" type="button"
                            class="btn btn-sm btn-outline-warning pull-right">Cutting Details</button>
                    </div>
                </div>
            </div>
        </div>

        <PoSizeBreakdownReconciliation v-if="poSizeBreakdownModal" :item="po"
            @hideModal="poSizeBreakdownModal = false" />
    </div>

</template>
<script>
import moment from "moment";
import * as XLSX from "xlsx-js-style";
import CutToShipCard from "./CutToShipCard.vue";
import PoSizeBreakdownReconciliation from './PoSizeBreakdownReconciliation.vue';
export default {
    name: "CutShipReport",
    components: {
        CutToShipCard,
        PoSizeBreakdownReconciliation
    },
    data() {
        return {
            base_url: window.location.origin,
            showPrintSection: false,
            loader: true,
            cuttingModal: false,
            viewType: 'view',
            prod_date: null,
            date_wise_line: [],
            po: {},
            emptyItem: {
                id: null,
                edit_category: 'new',
                hr_line_id: null,
                line_name: null,
                prod_date: null,
                prod_qty: 0,
                pt_daily_line_target_id: null,
                status: null,
                e_clr_name: null,
                line_list: [],
                loader_date_flag: false,
                loader_date_msg: '',
            },

            viewInfo: {
                out_info: null,
                loader: true,
                info: [],
                po_no: '',
                opr: 0,
            },
            poSizeBreakdownModal: false,
            allRecords: [], // Will be frozen after fetch
            displayedRecords: [], // Subset of records to render
            isLoading: true,
            chunkSize: 50, // Adjust based on testing (e.g., 200-1000)
            currentIndex: 0
        };
    },
    props: ['fields', 'result_data'],
    created() {
        this.allRecords = Object.freeze(this.result_data.master_data);
        this.loadChunk();
    },
    mounted() {
        const container = this.$el.querySelector('.report-section-fixed');
        container.addEventListener('scroll', this.handleScroll);
    },
    computed: {

        reportName() {
            return this.fields.report_type.replace(/(?:_)/g, " ");
        },

        DailyTotal() {
        // Initialize totals
            const totals = {
                daily_cutting: 0,
                daily_sewing: 0,
                daily_wash: 0,
                daily_finishing: 0,
                daily_ship_qty: 0
            };
            
            // Sum up daily values from all displayed records
            this.displayedRecords.forEach(order => {
                if (order.po_list && order.po_list.length > 0) {
                    order.po_list.forEach(po => {
                        totals.daily_cutting += po.daily_cutting ? parseFloat(po.daily_cutting) : 0;
                        totals.daily_sewing += po.daily_sewing ? parseFloat(po.daily_sewing) : 0;
                        totals.daily_wash += po.daily_wash ? parseFloat(po.daily_wash) : 0;
                        totals.daily_finishing += po.daily_finishing ? parseFloat(po.daily_finishing) : 0;
                        totals.daily_ship_qty += po.daily_ship_qty ? parseFloat(po.daily_ship_qty) : 0;
                    });
                }
            });
            
            // Optional: Format to integers if needed
            // Object.keys(totals).forEach(key => {
            //     totals[key] = Math.round(totals[key]);
            // });
            
            return totals;
        }
    },

    methods: {
        loadChunk() {
            const start = this.currentIndex;
            const end = Math.min(start + this.chunkSize, this.allRecords.length);

            // Append, don't replace
            this.displayedRecords = [
                ...this.displayedRecords,
                ...this.allRecords.slice(start, end)
            ];

            this.currentIndex = end;
            this.isLoading = false;
        },
        handleScroll() {
            const container = this.$el.querySelector('.report-section-fixed'); // the scrollable container
            if (container.scrollHeight - container.scrollTop - container.clientHeight < 100) {
                if (this.currentIndex < this.allRecords.length) {
                    this.isLoading = true;
                    setTimeout(() => this.loadChunk(), 50); // small delay to prevent blocking
                }
            }
        },
        chooseCuttingDetails(po) {
            this.po = po;
            this.cuttingModal = true;
        },
        /*excelDownload() {
            var myBlob = new Blob([$("#excelSection").html()], { type: 'application/vnd.ms-excel' });
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "cut-to-ship.xls";
            a.click();
            setTimeout(function () { window.URL.revokeObjectURL(url); }, 0);
        },*/

        /*excelDownload() {
          const table = document.getElementById("excelSection");
          const worksheet = XLSX.utils.table_to_sheet(table);
          const workbook = XLSX.utils.book_new();

          const range = XLSX.utils.decode_range(worksheet["!ref"]);

          for (let R = range.s.r; R <= range.e.r; ++R) {
            for (let C = range.s.c; C <= range.e.c; ++C) {
              const cellRef = XLSX.utils.encode_cell({ r: R, c: C });
              const cell = worksheet[cellRef];
              if (!cell) continue;

              // ===== STYLE SETTINGS =====
              const baseBorder = {
                top: { style: "thin", color: { rgb: "000000" } },
                bottom: { style: "thin", color: { rgb: "000000" } },
                left: { style: "thin", color: { rgb: "000000" } },
                right: { style: "thin", color: { rgb: "000000" } },
              };

              // Summary header (first row)
              if (R === 0) {
                cell.s = {
                  fill: { fgColor: { rgb: "C6EFCE" } }, // light green
                  font: { bold: true, color: { rgb: "000000" } },
                  alignment: { horizontal: "center", vertical: "center", wrapText: true },
                  border: baseBorder,
                };
              }
              // Body rows
              else {
                cell.s = {
                  border: baseBorder,
                  alignment: { horizontal: "left", vertical: "center" },
                };
              }
            }
          }

          // Optional: Auto column width
          const colCount = range.e.c - range.s.c + 1;
          worksheet["!cols"] = Array.from({ length: colCount }, () => ({ wch: 15 }));

          XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");
          XLSX.writeFile(workbook, "cut-to-ship.xlsx");
        },*/
        excelDownload() {
            // Prepare headers
            const headers = [
                "Unit", "Buyer", "Style Number", "Product", "Season", "Order No", "Order Qty", "PI Cons.",
                "PI Qty", "Receive Qty", "Issue Cons.", "Issue Qty", "PO Number", "Color Name", "Ex Factory Date",
                "PO Qty", "Daily Cutting","Cutting", "Cutting WIP", "Daily Sewing", "Sewing", "Sewing WIP", "Daily Wash", "Wash", "Wash WIP", "Daily Finishing", "Finishing",
                "Finishing WIP", "Daily Ship", "Ship"
            ];

            // Prepare data rows
            let data = [];
            this.result_data.master_data.forEach(order => {
                order.po_list.forEach(po => {
                    let row = [
                        order.unit,
                        order.buyer,
                        order.stl_no,
                        order.product_type,
                        order.season_name,
                        order.order_no,
                        order.order_qty,
                        order.pi_consumption,
                        order.pi_qty,
                        order.receive_qty,
                        order.issue_consumption,
                        order.issue_qty,
                        po.po_no || '',
                        po.clr_name || '',
                        po.po_ex_fty || '',
                        po.po_qty || '',
                        po.daily_cutting || 0,
                        po.po_cutting || 0,
                        po.cutting_wip || 0,
                        po.daily_sewing || 0,
                        po.po_sewing || 0,
                        po.sewing_wip || 0,
                        po.daily_wash || 0,
                        po.po_wash || 0,
                        po.wash_wip || 0,
                        po.daily_finishing || 0,
                        po.po_finishing || 0,
                        po.finishing_wip || 0,
                        po.daily_ship_qty || 0,
                        po.po_ship_qty || 0
                    ];
                    data.push(row);
                });
            });

            // Convert to sheet format
            const ws = XLSX.utils.aoa_to_sheet([headers, ...data]);

            // Apply styles to each cell in the sheet
            const range = XLSX.utils.decode_range(ws['!ref']); // Get the range of the sheet
            for (let row = range.s.r; row <= range.e.r; row++) {
                for (let col = range.s.c; col <= range.e.c; col++) {
                    const cell = ws[XLSX.utils.encode_cell({ r: row, c: col })];
                    if (cell) {
                        // Set border style for every cell
                        cell.s = {
                            border: {
                                top: { style: 'thin' },
                                right: { style: 'thin' },
                                bottom: { style: 'thin' },
                                left: { style: 'thin' }
                            },
                            alignment: { vertical: 'center', horizontal: 'center' },
                            font: { size: 10 }
                        };
                    }
                }
            }
            const baseBorder = {
                top: { style: "thin", color: { rgb: "000000" } },
                bottom: { style: "thin", color: { rgb: "000000" } },
                left: { style: "thin", color: { rgb: "000000" } },
                right: { style: "thin", color: { rgb: "000000" } },
              };
            // Style the header row separately (bold and background color)
            for (let col = 0; col < headers.length; col++) {
                const headerCell = ws[XLSX.utils.encode_cell({ r: 0, c: col })];
                if (headerCell) {
                    headerCell.s = {
                        font: { bold: true },
                        fill: { fgColor: { rgb: 'C6EFCE' } }, // Blue background
                        font: { bold: true, color: { rgb: "000000" } },
                        alignment: { horizontal: "center", vertical: "center", wrapText: true },
                        border: baseBorder,
                        border: {
                            top: { style: 'thin' },
                            right: { style: 'thin' },
                            bottom: { style: 'thin' },
                            left: { style: 'thin' }
                        }
                    };
                } else {
                    cell.s = {
                      border: baseBorder,
                      alignment: { horizontal: "left", vertical: "center" },
                    };
                }
            }

            // Create a workbook object
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Orders");

            // Write the Excel file and trigger download
            XLSX.writeFile(wb, "cut-to-ship.xlsx");
        },

        orderHistory(data) {
            data.activeTab = 'production_count';
            this.$emit('orderInfoDetails', data);
        },
        onChangeViewType() {
            this.viewType = this.viewType == 'edit' ? 'view' : 'edit';
        },
        onClickProductionHistory(data, opr) {
            let self = this;
            self.viewInfo.opr = opr;
            self.viewInfo.prod_unit_id = self.fields.unit_id
            self.viewInfo.po_no = data.po_no;
            self.viewInfo.loader = true;
            $("#viewModal").modal('show');
            self.prod_date = null;
            axios.get("/production/reports/po-wise-production-history", {
                params: {
                    po_id: data.po_id,
                    opr_id: opr,
                    view_type: self.viewType,
                    prod_unit_id: self.fields.unit_id
                },
            })
                .then((response) => {
                    // console.log(response.data)
                    if (response.data.type === "success") {
                        self.viewInfo.info = response.data.values;
                        self.viewInfo.out_line = response.data.out_line
                        if (self.viewType == 'edit') {
                            self.viewInfo.data = data;
                        }
                        self.viewInfo.loader = false;
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        onClickWashHistory(data, opr) {
            let self = this;
            self.viewInfo.opr = opr;
            self.viewInfo.prod_unit_id = self.fields.unit_id
            self.viewInfo.po_no = data.po_no;
            self.viewInfo.loader = true;
            $("#viewModal").modal('show');
            self.prod_date = null;
            axios.get("/production/reports/po-unit-wise-production-history", {
                params: {
                    po_id: data.po_id,
                    opr_id: opr,
                    view_type: self.viewType,
                    prod_unit_id: self.fields.unit_id
                },
            })
                .then((response) => {
                    // console.log(response.data)
                    if (response.data.type === "success") {
                        self.viewInfo.info = response.data.values;
                        self.viewInfo.out_line = response.data.out_line
                        if (self.viewType == 'edit') {
                            self.viewInfo.data = data;
                        }
                        self.viewInfo.loader = false;
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        onClickEntryProd(status, values) {
            let newItem = JSON.parse(JSON.stringify(this.emptyItem));
            let self = this;
            newItem.status = status;
            newItem.prod_date = this.prod_date;
            if (this.prod_date != null) {
                if (typeof this.date_wise_line[this.prod_date] !== 'undefined' && this.date_wise_line[this.prod_date].length > 0) {
                    newItem.loader_date_flag = false;
                    newItem.loader_date_msg = '';
                    newItem.line_list = this.date_wise_line[this.prod_date];
                } else {
                    this.onInputProdDate(newItem);
                }
            } else {
                newItem.loader_date_flag = true;
                newItem.loader_date_msg = 'Choose&nbsp;Date';
            }
            // console.log(newItem);
            if (typeof self.viewInfo.info[status] === 'undefined' || typeof self.viewInfo.info[status].values === 'undefined' || self.viewInfo.info[status].values.length === 0) {
                self.viewInfo.info[status].values = [newItem];
            } else {
                self.viewInfo.info[status].values.push(newItem);
            }
            // console.log(self.viewInfo.info[status].values);
            // self.viewInfo.info[status].values.push(newItem);
            /*if(status === 'In'){
                this.viewInfo.info.In.values.push(newItem);
            }else{
                this.viewInfo.info.Out.values.push(newItem);
            }*/
        },
        onInputProdDate(value) {
            let self = this;
            value.loader_date_flag = true;
            value.loader_date_msg = 'Loading...';
            value.hr_line_id = null;
            value.prod_qty = 0;
            axios.get(self.base_url + "/production/reports/production-date-wise-pt-data", {
                params: {
                    opr_id: self.viewInfo.opr,
                    prod_date: value.prod_date,
                    prod_unit_id: self.fields.unit_id
                },
            })
                .then((response) => {
                    // console.log(response.data)
                    if (response.data.type === "success") {
                        self.prod_date = value.prod_date;
                        value.line_list = response.data.line_list;
                        value.loader_date_msg = '';
                        value.loader_date_flag = false;
                    } else {
                        // $.notify(response.data.message, response.data.type);
                        value.loader_date_msg = response.data.message;
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        onInputQty(lists) {
            let total = 0;
            $.each(lists.values, function (index, val) {
                if (parseInt(val.prod_qty) > 0) {
                    total += parseInt(val.prod_qty);
                }
            });
            lists.total = total;
        },
        updateProduction() {
            $('.app-loader').show();
            let self = this;
            axios.post("/production/reports/po-wise-production-update", self.viewInfo)
                .then((response) => {
                    // console.log(response.data)
                    if (response.data.type === "success") {
                        this.setUpdateData();
                        this.onClickProductionHistory(self.viewInfo.data, self.viewInfo.opr);
                    }
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        onClickClose() {
            $('.close').click();
        },
        setUpdateData() {
            let self = this;
            if (self.viewInfo.opr == 1) {
                self.viewInfo.data.po_cutting = self.viewInfo.info.Out.total;
                self.viewInfo.data.cutting_wip = self.viewInfo.data.po_cutting - self.viewInfo.data.sewing_in;
            } else if (self.viewInfo.opr == 2) {
                self.viewInfo.data.sewing_in = self.viewInfo.info.In.total;
                self.viewInfo.data.po_sewing = self.viewInfo.info.Out.total;
                self.viewInfo.data.sewing_wip = self.viewInfo.data.sewing_in - self.viewInfo.data.po_sewing;
                self.viewInfo.data.cutting_wip = self.viewInfo.data.po_cutting - self.viewInfo.data.sewing_in;
            } else if (self.viewInfo.opr == 3) {
                self.viewInfo.data.finishing_in = self.viewInfo.info.In.total;
                self.viewInfo.data.po_finishing = self.viewInfo.info.Out.total;
                self.viewInfo.data.finishing_wip = self.viewInfo.data.finishing_in - self.viewInfo.data.po_finishing;
            } else if (self.viewInfo.opr == 9) {
                self.viewInfo.data.wash_in = self.viewInfo.info.In.total;
                self.viewInfo.data.po_wash = self.viewInfo.info.Out.total;
                self.viewInfo.data.wash_wip = self.viewInfo.data.wash_in - self.viewInfo.data.po_wash;
            }

        },
        modifyHistory(id) {
            // $(".context-menu").hide();
            $("#context-menu-modify-" + id).toggle(100).css({
                display: "block"
            });
        },
        onClickPrint() {
            this.showPrintSection = true;

            this.$nextTick(() => {
                this.printFunction('cut2ship');

                // Optional: hide print section after printing
                setTimeout(() => {
                    this.showPrintSection = false;
                }, 500);
            });
        },

        printFunction(printArea) {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store_inventory/cut2ship-report.css",
                ],
            });

            print.render(document.getElementById(printArea));
        },
    },
    updated() {

    }
};
</script>
<style scoped>
.context-menu {
    z-index: 5;
    display: block;
    right: 25px;
    box-shadow: 1px 3px 5px 2px #ccc;
    background: #fff;
    border-radius: 10px;

}

.context-menu:before {
    display: none;
    content: "\D7";
    left: -9px;
    width: 18px;
    z-index: 5;
    font-size: 35px;
    color: red;
    top: -40px;
}

.context-menu:after,
.context-menu:before {
    display: none;
}

.opr-image {
    height: 40px;
    width: auto;
}

.sticky-top {
    z-index: 1 !important;
}

.panel-body {
    padding: 10px;
}

.empty-cell {
    border: none;
    background: white;
}

.total {
    background: yellow;
}

.delivery_date {
    width: 100px !important;
}

.custom-control-label {
    min-width: 45px;
}

.report-section-fixed {
    height: calc(100vh - 150px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

.cash-incentive-section {
    overflow: auto;
    top: 0;
    max-height: 500px;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}

.sticky {
    position: sticky;
    top: 45px;
    background: #edf4fb;
    z-index: 5;
}

.sticky-head {
    position: sticky;
    top: 0;
    background: white;
}

.sticky-head-no-bg {
    position: sticky;
    top: 0;
    background: black;
    z-index: 10;
}

.sticky-head2 {
    position: sticky;
    top: 25px;
    background: white;
    z-index: 5;
}

.sticky-head4 {
    position: sticky;
    top: 29px;
    background: white;
}

.sticky-head3 {
    position: sticky;
    top: 50px;
    background: white;
}

.sticky-footer {
    position: sticky;
    bottom: 0px;
    left: 0px;
}

#printArea table thead tr th {
    border-bottom: none !important;
}

.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}

.table-danger {
    background-color: #ff7775;
}

.table-success {
    background-color: #4ac223;
}

@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }

    .total {
        background: yellow;
    }

    .delivery_date {
        width: 100px !important;
    }

    .empty-cell {
        border: none;
    }
}

.text-block {
    white-space: nowrap;
    width: 80px;
}

.text-block-extra {
    width: 200px;
}

.bg-yellow {
    background: yellow;
}

.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}

.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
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

.fund-report td {
    white-space: nowrap;
}

.hover-bg:hover {
    background: rgb(255, 255, 0, 0.5);
    cursor: pointer;
}

.nav-pills .nav-link {
    color: #089bab;
    background: #ceebee;
    border-radius: 25px;
}

.nav-pills .nav-link.active,
.nav-pills .show>.nav-link,
.nav-pills .nav-link:hover {
    color: #ffffff;
    background: #099fb0;
    border-radius: 25px;
    box-shadow: 0px 0px 5px rgba(0, 0, 0, 0.5);
}

.table-footer {
    position: sticky;
    bottom: -10px;
    z-index: 99;
}

</style>

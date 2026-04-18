<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="unit-input-div">
                                    <template v-for="(unit,i) in units">
                                        <input type="radio" :id="`unit_${i}`"
                                            :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.unit_id" :value="unit.hr_unit_id" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.buyer_id"
                                    :options="buyer_list" label="name" :reduce="b=>b.id" id="buyer_id"
                                    placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search buyer ...
                                    </template>
                                </v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>


                        <div style="width:240px;padding-top: 5px;">
                            <div class="form-group has-float-label">
                                <label>{{Number(type) === 1 ? 'Cutting Close' : 'Vessel Sail'}} Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="from_date" type="date"
                                            v-model="fields.from_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 110px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="to_date" type="date"
                                            v-model="fields.to_date"
                                            style="height: 28px !important;margin-top: 5px;width: 110px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-right" style="width: 150px;padding-left: 10px;padding-top: 10px;">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-primary mr-3" @click="getData()"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-md btn-danger" @click="refreshTable()"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
                        <div class="col-md-12 p-0" id="report-section-container" style="min-height: 450px;">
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
                                <div class="col-md-12" v-if="Object.keys(report_data).length !== 0">
                                    <div class="panel">
                                        <div class="panel-body " id="report-section">
                                            <div class="headline pl-40">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 28%;text-align: left;">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-warning mr-2 hidden-print"
                                                                    @click="printReport"><i
                                                                        class="fa fa-print"></i></button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success mr-2 hidden-print"
                                                                    @click="excelDownload"><i
                                                                        class="fa fa-file-excel-o"></i></button>
                                                                <!-- <a :href="`/accounting/profit-loss-report-data?${url()}&pdf=download`" target="_blank"
                                                                    class="btn btn-sm btn-danger mr-2 hidden-print"><i
                                                                        class="fa fa-file-pdf-o"></i></a> -->
                                                            </td>
                                                            <td colspan="7"
                                                                style="text-align: center;padding: 0;width: 50%;">
                                                                <template v-if="report_data.unit_id">
                                                                    <h4 class="unit_name"
                                                                        style="font-weight:bold;margin: 0;"
                                                                        v-if="report_data.unit_id === '-1'">All Unit
                                                                    </h4>
                                                                    <h4 class="unit_name"
                                                                        style="font-weight:bold;margin: 0;" v-else>
                                                                        {{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}
                                                                    </h4>
                                                                </template>

                                                            </td>
                                                            <td style="width: 22%;text-align: right;">

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h5 class="report_name"
                                                                    style="font-weight:bold;margin: 0;">Fabric Saved/Excess Report
                                                                </h5>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h6 class="date_range"
                                                                    v-if="report_data.from_date && report_data.to_date"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;"> Date:
                                                                    {{ dateFormat(report_data.from_date)+' To '+dateFormat(report_data.to_date )}}
                                                                </h6>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" style="padding: 0;text-align: left;">
                                                                <h6 class="date_time"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;">
                                                                    Generated At: {{ report_data.generated_at }}</h6>
                                                            </td>
                                                            <td colspan="6" style="padding: 0;text-align: right;">
                                                                <h6 class="date_time"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">
                                                                    Generated By: {{ report_data.generated_by }}</h6>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0 pl-40">
                                                <table class="table table-bordered table-hover table-sm custom-table"
                                                    border="1" style="width:100%;">
                                                    <thead class="bg-primary text-center">
                                                        <tr>
                                                        <th>Sl</th>
                                                        <th>Unit</th>
                                                        <th>Buyer</th>
                                                        <th>Order Color Qty</th>
                                                        <th v-if="Number(fields.type) === 2">Shipped Qty</th>
                                                        <th>Cutting Plan Qty</th>
                                                        <th>Costing Consumption</th>
                                                        <th>Costing Fabric <br>Required Qty</th>
                                                        <th>Booking Consumption</th>
                                                        <th>Booking Fabric <br>Required Qty</th>
                                                        <th>Actual Fabric <br>Booking Qty</th>
                                                        <th>Costing To Booking<br> Fabric Saved/Excess</th>
                                                        <th>Received Qty</th>
                                                        <th>Bulk Consumption</th>
                                                        <th>Required Qty</th>
                                                        <th>Booking To Bulk<br> Fabric Saved/Excess</th>
                                                        <th>Issued Qty</th>
                                                        <th>Used Qty</th>
                                                        <th>Remaining Qty</th>
                                                        <th>Cutting Qty</th>
                                                        <th>Cutting Saved/Excess</th>
                                                        <th>Cutting Percentage (%)</th>
                                                        <th>Total Cut Plan</th>
                                                        <th>Cutting Incomplete</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="report_data.order_colors.length > 0">
                                                            <tr v-for="(oc,i) in report_data.order_colors" :key="i">
                                                                <td>{{ i+1 }}</td>
                                                                 <td style="text-align: center;">
                                                                    {{ units.find(u => parseInt(u.hr_unit_id) === parseInt(oc.unit_id))?.hr_unit_short_name }}
                                                                </td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ buyers[oc.buyer_id] }}</td>
                                                                <td style="text-align: center;white-space: nowrap;" class="text-primary cursor-pointer" @click="showCuttingReport(oc)">{{ oc.color_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;" class="text-primary cursor-pointer" v-if="Number(fields.type) === 2" @click="showPOReport(oc)">{{ oc.shipped_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.cut_plan_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.costing_consumption }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.as_per_costing_consumption_req_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.booking_consumption }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.as_per_booking_consumption_req_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.booking_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;font-weight: bold;" :style="Number(oc.costing_to_booking_diff) === 0 ? '' : (Number(oc.costing_to_booking_diff) > 0 ? 'color:red;' : 'color:green;')">{{ Math.abs(oc.costing_to_booking_diff) }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.received_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.bulk_consumption }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.as_per_bulk_consumption_req_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;font-weight: bold;" :style="Number(oc.booking_to_cad_diff) === 0 ? '' : (Number(oc.booking_to_cad_diff) > 0 ? 'color:red;' : 'color:green;')">{{ Math.abs(oc.booking_to_cad_diff) }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.issued_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.used_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.remaining_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.cutting_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;font-weight: bold;" :style="Number(oc.issued_to_cutting_diff) === 0 ? '' : (Number(oc.issued_to_cutting_diff) > 0 ? 'color:red;' : 'color:green;')">{{ oc.issued_to_cutting_diff ? (Number(oc.issued_to_cutting_diff) === 0 ? '' : Math.abs(oc.issued_to_cutting_diff)) : null }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.cutting_percentage }}%</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.total_cut_plan }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ oc.incomplete_cutting }}</td>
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
            </div>
        </div>

    <!--Start :: Cutting Report-->
    <div id="right_modal_item" v-if="cuttingReportModal" role="dialog" aria-labelledby="right_modal_item"
        class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-md-12 d-flex p-0 m-0">
                        <div class="col-md-3 text-left d-flex p-0">
                            <a class="view prev_btn-job" @click="cuttingReportModal=false" >
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Order Details</h5>
                        </div>
                    </div>

                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="report-section-fixed pb-0 pl-40">
                        <table class="table table-bordered table-hover table-sm custom-table"  border="1" style="width:100%;">
                            <thead>
                                <tr class="bg-primary sticky-head">
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">SL</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Unit</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Buyer</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Style</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Order</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Delivery Date</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Order Qty</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Color</th>

                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Color Qty <br>(Pcs)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Cutting Qty <br>(Pcs)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Approve Cutting (%)</th>

                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Costing<br>Consumption</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Order Wise <br>Booking Consumption</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Color Wise<br>Booking Consumption</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Bulk <br>Consumption</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Order Wise Booking<br>Fabric Qty (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Color Wise Booking<br>Fabric Qty (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Order Wise Received<br>Fabric Qty (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Color Wise Received<br>Fabric Qty (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Required Qty(Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Issued<br>Fabric Qty (Yds)</th>

                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap;" colspan="3">Cutting Breakdown</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">At Actual<br>Fabric Qty (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap;" colspan="3">Fabric usage Breakdown (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Unused Fabric (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Total Fabric Used (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">End Bit Qty (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Total Fabric Qty (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Mismatch Fabric Qty (Yds)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Cutting Qty (Pcs)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Achieve Cutting (%)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Achieve<br>Consumption</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Fabric <br>Access(+)/Short(-)</th>
                                    <!-- <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Last Shipment Date</th> -->
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Shipped Qty</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Start Date</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Close Date</th>
                                </tr>
                            

                                <tr class="bg-primary sticky-head2">
                                    <th style="text-align: center;background: #0aa7b8;color:white;">No of Panel</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">No of Defect</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Defect (%)</th>
                                    
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Cutting</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Part Replace</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="cutting_report.length > 0">
                                    <tr v-for="(oc,i) in cutting_report" :key="i">
                                        <td style="text-align: center;">{{ i+1 }}</td>
                                        <td style="text-align: center;">
                                            {{ units.find(u => parseInt(u.hr_unit_id) === parseInt(oc.unit_id))?.hr_unit_short_name }}
                                        </td>
                                        <td style="text-align: left;white-space: nowrap;">
                                            {{ buyers[oc.buyer_id] }}</td>
                                        <td style="text-align: left;white-space: nowrap;">
                                            {{ oc.stl_no }}</td>
                                        <td style="text-align: center;white-space: nowrap;">
                                            {{ oc.order_code }}</td>
                                        <td style="text-align: center;white-space: nowrap;">
                                            {{ oc.order_delivery_date }}</td>
                                        <td style="text-align: center;">{{ oc.order_qty }}</td>
                                        <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;"
                                            :title="oc.clr_name" >{{ oc.clr_name }}</td>

                                        <!-- Start :: Order Wise Cutting Information -->
                                        <td style="text-align: center;background: #deffb8;">{{ oc.order_clr_qty }}</td>
                                        <td style="text-align: center;background: #d1f7ff;">
                                            {{ oc.order_total_plan_cut_qty }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ oc.order_clr_qty_with_pct }}
                                        </td>
                                        <!-- End :: Order Wise Cutting Information -->


                                        <td style="text-align: center;">
                                            {{ parseFloat(oc.costing_consumption).toFixed(4) }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ parseFloat(oc.order_pi_consumption).toFixed(4) }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ parseFloat(oc.clr_pi_consumption).toFixed(4) }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ parseFloat(oc.consumption).toFixed(4) }}
                                        </td>
                                        <td style="text-align: center;" :class="Number(oc.order_pi_qty) > 0 ? 'text-primary cursor-pointer' :''" @click="Number(oc.order_pi_qty) > 0 ? showOrderDetails(oc,'Order Booking Details') : null">
                                            {{
                                                parseFloat(oc.order_pi_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{
                                                parseFloat(oc.clr_pi_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;" :class="Number(oc.order_rcv_qty) > 0 ? 'text-primary cursor-pointer' :''" @click="Number(oc.order_rcv_qty) > 0 ? showOrderDetails(oc,'Order Receive Details') : null">
                                            {{
                                                parseFloat(oc.order_rcv_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{
                                                parseFloat(oc.clr_rcv_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{
                                                parseFloat(oc.order_required_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ parseFloat(oc.issue_qty).toFixed(2) }}
                                        </td>

                                        <!-- Start :: Order Cutting Breakdown -->
                                        <td style="text-align: center;">{{ oc.order_total_panel }}</td>
                                        <td style="text-align: center;">{{ oc.order_defect_panel }}</td>
                                        <td style="text-align: center;">{{ oc.order_defect_pct }}</td>
                                        <td class="text-primary" style="cursor: pointer;text-align:center;" @click="showActualQtyDetails(oc,'order')">{{ (oc.order_total_fabric_length).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{ (oc.order_fabric_used_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;" :style="cutting_permission ? 'cursor:pointer;color: #ff7916;' : ''" @click="cutting_permission ? showPartReplaceRolls(oc,i) : null">{{ parseFloat(oc.order_replaced_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{ (oc.order_total_used_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{(oc.order_unused_end_bits).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{(oc.order_total_fabric_used_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;color:red;"> {{ (oc.order_end_bit).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{ (oc.order_total_fabric_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;" :style="parseInt(oc.order_acual_vs_used_diff) === 0 ? '' : (parseFloat(oc.order_acual_vs_used_diff) > 0 ? 'color:red' : '')"> {{ (parseInt(oc.order_acual_vs_used_diff) === 0 ? 0 :  oc.order_acual_vs_used_diff) }}</td>
                                        <td style="text-align: center;background: bisque;"> {{ (oc.order_total_cutting_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;background: #faffda;" :style="Number(oc.order_total_plan_cut_qty) === Number(oc.order_total_cutting_qty) ? 'color:green;font-weight:bold;':''"> {{ oc.order_cut_qty_with_pct }}</td>
                                        <td style="text-align: center;">{{ oc.order_achieve_consumption }}</td>
                                        <td style="text-align: center;white-space: nowrap;"  :style="parseFloat(oc.order_access_short) < 0 ? 'color:red' : ''"> {{ oc.order_access_short }}</td>
                                        <!-- End :: Order Cutting Breakdown -->

                                        <!-- <td style="text-align: center; white-space: nowrap;" :class="oc.alert_bg">  {{ dateFormat(oc.last_shipment_date) }}</td> -->
                                        <td style="text-align: center; white-space: nowrap;"> {{ oc.shipped_qty }}</td>
                                        <td style="text-align: center; white-space: nowrap;"  :class="oc.alert_bg"> {{ dateFormat(oc.start_date) }}</td>
                                        <td style="text-align: center; white-space: nowrap;"  :class="oc.alert_bg">

                                                {{ dateFormat(oc.close_date) }}
                                        </td>
                                    </tr>
                                </template>
                                <template v-else>
                                    <tr>
                                        <td colspan="31" style="text-align: center;color: red;">
                                            No Data Available</td>
                                    </tr>
                                </template>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End :: Cutting Report-->
    <!--Start :: PO Details Report-->
    <div id="right_modal_item" v-if="colorPoDetailsModal" role="dialog" aria-labelledby="right_modal_item"
        class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="col-md-12 d-flex p-0 m-0">
                        <div class="col-md-3 text-left d-flex p-0">
                            <a class="view prev_btn-job" @click="colorPoDetailsModal=false" >
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">PO Details</h5>
                        </div>
                    </div>

                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="report-section-fixed pb-0 pl-40">
                        <table class="table table-bordered table-hover table-sm custom-table"  border="1" style="width:100%;">
                            <thead>
                                <tr class="bg-primary sticky-head">
                                    <th style="text-align: center;background: #0aa7b8;color:white;">SL</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Unit</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Buyer</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Style</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Order</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Order Qty</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;">Color</th>

                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;">Color Qty <br>(Pcs)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;">PO No</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;">PO Qty <br>(Pcs)</th>
                                    <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;">Shipped Qty <br>(Pcs)</th>
                                    
                                    <th style="text-align: center;">Cutting Plan Qty</th>
                                    <th style="text-align: center;">Costing Consumption</th>
                                    <th style="text-align: center;">Costing Fabric <br>Required Qty</th>
                                    <th style="text-align: center;">Order Booking Consumption</th>
                                    <th style="text-align: center;">Color Booking Consumption</th>
                                    <th style="text-align: center;">Booking Fabric <br>Required Qty</th>
                                    <th style="text-align: center;">Actual Fabric <br>Booking Qty</th>
                                    <th style="text-align: center;">Costing To Booking<br> Fabric Saved/Excess</th>
                                    <th style="text-align: center;">Received Qty</th>
                                    <th style="text-align: center;">Bulk Consumption</th>
                                    <th style="text-align: center;">Required Qty</th>
                                    <th style="text-align: center;">Booking To Bulk<br> Fabric Saved/Excess</th>
                                    <th style="text-align: center;">Issued Qty</th>
                                    <th style="text-align: center;">Used Qty</th>
                                    <!-- <th style="text-align: center;">Cutting Saved/Excess</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="colorPoDetailsData.cutting_report.length > 0">
                                    <tr><td colspan="25"><b>Inside Data</b></td></tr>
                                    <template v-for="(oc,i) in colorPoDetailsData.cutting_report">
                                        <tr v-for="(po,j) in oc.po_data" :key="`${i}_${j}`">
                                            <td v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;">{{ i+1 }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;">
                                                {{ units.find(u => parseInt(u.hr_unit_id) === parseInt(oc.unit_id))?.hr_unit_short_name }}
                                            </td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: left;white-space: nowrap;">
                                                {{ buyers[oc.buyer_id] }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: left;white-space: nowrap;">
                                                {{ oc.stl_no }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;white-space: nowrap;">
                                                {{ oc.order_code }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;">{{ oc.order_qty }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;"
                                                :title="oc.clr_name" >{{ oc.clr_name }}</td>

                                            <!-- Start :: Order Wise Cutting Information -->
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;background: #deffb8;">{{ oc.order_clr_qty }}</td>
                                            <td style="text-align: center;">{{ po.po_no }}</td>
                                            <td style="text-align: center;">{{ po.po_qty }}</td>
                                            <td style="text-align: center;background: #F1F8E9;">{{ po.shipped_qty }}</td>
                                            <td style="text-align: center;">{{ po.plan_qty }}</td>
                                            <td style="text-align: center;">{{ Number(report_data.costing_data[oc.order_id] ?? 0).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ (Number(po.shipped_qty||0) * Number(report_data.costing_data[oc.order_id] ?? 0).toFixed(2)).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ Number(report_data.pi_data[oc.order_id]?.consumption ?? 0).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ Number(report_data.pi_data[oc.order_id]?.colors[oc.clr_id]?.consumption ?? 0).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ (Number(po.shipped_qty||0) * Number(report_data.pi_data[oc.order_id]?.colors[oc.clr_id]?.consumption ?? 0).toFixed(2)).toFixed(2) }}</td>
                                            <td style="text-align: center;" v-if="j===0" :rowspan="oc.po_data.length">{{ oc.clr_pi_qty }}</td>
                                            <td style="text-align: center;background: #FFF8E1;font-weight: bold;" :style="Number(costing_to_booking_diff(oc,po)) === 0 ? '' : (Number(costing_to_booking_diff(oc,po)) > 0 ? 'color:red;' : 'color:green;')">{{ Math.abs(costing_to_booking_diff(oc,po)) }}</td>
                                            <td style="text-align: center;" v-if="j===0" :rowspan="oc.po_data.length">{{ Number(oc.clr_rcv_qty).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ Number(oc.consumption).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ (Number(po.shipped_qty||0) * Number(oc.consumption||0).toFixed(2)).toFixed(2) }}</td>
                                            <td style="text-align: center;background: #E1F5FE;font-weight: bold;"  :style="Number(booking_to_cad_diff(oc,po)) === 0 ? '' : (Number(booking_to_cad_diff(oc,po)) > 0 ? 'color:red;' : 'color:green;')">{{ Math.abs(booking_to_cad_diff(oc,po)) }}</td>
                                            <!-- <td style="text-align: center;" v-if="j===0" :rowspan="oc.po_data.length">{{ oc.issue_qty }}</td> -->
                                            <td style="text-align: center;" >{{ Number(oc.issue_qty) > 0 && Number(oc.order_clr_qty) > 0 ? (Number(po.shipped_qty) * (Number(oc.issue_qty)/Number(oc.order_clr_qty))).toFixed(2) : 0 }}</td>
                                            <td style="text-align: center;" >{{ Number(oc.order_fabric_used_qty) > 0 && Number(oc.order_clr_qty) > 0 ? (Number(po.shipped_qty) * (Number(oc.order_fabric_used_qty)/Number(oc.order_clr_qty))).toFixed(2) : 0 }}</td>
                                           <!-- <td></td> -->
                                           <!-- <td></td> -->
                                        </tr>
                                    </template>
                                </template>
                                <template v-if="colorPoDetailsData.outside_data.length > 0">
                                    <tr><td colspan="26"><b>Outside Data</b></td></tr>
                                    <template v-for="(oc,i) in colorPoDetailsData.outside_data">
                                        <tr v-for="(po,j) in oc.po_data" :key="`${i}_${j}`">
                                            <td v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;">{{ i+1 }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;">
                                                {{ units.find(u => parseInt(u.hr_unit_id) === parseInt(colorPoDetailsData.unit_id))?.hr_unit_short_name }}
                                            </td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: left;white-space: nowrap;">
                                                {{ buyers[colorPoDetailsData.buyer_id] }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: left;white-space: nowrap;">
                                                {{ oc.stl_no }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;white-space: nowrap;">
                                                {{ oc.order_code }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;">{{ oc.order_qty }}</td>
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;"
                                                :title="oc.clr_name" >{{ oc.clr_name }}</td>

                                            <!-- Start :: Order Wise Cutting Information -->
                                            <td  v-if="j===0" :rowspan="oc.po_data.length" style="text-align: center;background: #deffb8;">{{ oc.order_clr_qty }}</td>
                                            <td style="text-align: center;">{{ po.po_no }}</td>
                                            <td style="text-align: center;">{{ po.po_qty }}</td>
                                            <td style="text-align: center;background: #F1F8E9;">{{ po.shipped_qty }}</td>
                                            <td style="text-align: center;"></td>
                                            <td style="text-align: center;">{{ Number(report_data.costing_data[oc.order_id] ?? 0).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ (Number(po.shipped_qty||0) * Number(report_data.costing_data[oc.order_id] ?? 0).toFixed(2)).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ Number(report_data.pi_data[oc.order_id]?.consumption ?? 0).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ Number(report_data.pi_data[oc.order_id]?.colors[oc.clr_id]?.consumption ?? 0).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ (Number(po.shipped_qty||0) * Number(report_data.pi_data[oc.order_id]?.colors[oc.clr_id]?.consumption ?? 0).toFixed(2)).toFixed(2) }}</td>
                                            <td style="text-align: center;" v-if="j===0" :rowspan="oc.po_data.length">{{ oc.clr_pi_qty }}</td>
                                            <td style="text-align: center;background: #FFF8E1;font-weight: bold;" :style="Number(costing_to_booking_diff(oc,po)) === 0 ? '' : (Number(costing_to_booking_diff(oc,po)) > 0 ? 'color:red;' : 'color:green;')">{{ Math.abs(costing_to_booking_diff(oc,po)) }}</td>
                                            <td style="text-align: center;" v-if="j===0" :rowspan="oc.po_data.length">{{ Number(oc.clr_rcv_qty).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ Number(oc.consumption).toFixed(2) }}</td>
                                            <td style="text-align: center;">{{ (Number(po.shipped_qty||0) * Number(oc.consumption||0).toFixed(2)).toFixed(2) }}</td>
                                            <td style="text-align: center;background: #E1F5FE;font-weight: bold;"  :style="Number(booking_to_cad_diff(oc,po)) === 0 ? '' : (Number(booking_to_cad_diff(oc,po)) > 0 ? 'color:red;' : 'color:green;')">{{ Math.abs(booking_to_cad_diff(oc,po)) }}</td>
                                            <!-- <td style="text-align: center;" >{{ Number(oc.order_fabric_used_qty) > 0 && Number(oc.order_clr_qty) > 0 ? (Number(po.shipped_qty) * (Number(oc.order_fabric_used_qty)/Number(oc.order_clr_qty))).toFixed(2) : 0 }}</td> -->
                                           <td></td>
                                           <td></td>
                                        </tr>
                                    </template>
                                </template>
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--End :: PO Details Report-->
    </div>
    
</template>

<script>
import moment from 'moment';
export default {
    name: 'FabricSavedExcessReport',
    data() {
        return {
            loader:false,
            orderDetailsModal:false,
            actualQtyModal:false,
            colorPoDetailsModal:false,
            colorPoDetailsData:{},
            order_title:null,
            order_details:null,
            order_allocated_data:[],
            actualQtyData:{},
            report_data:{},
            fields:{
                unit_id:null,
                buyer_id:null,
                from_date:null,
                to_date:null,
                type:null
            },
            buyer_list:[],
            btnDisable:false,
            btnLoader:false,
            unit_list:[],
            cutting_report:[],
            cuttingReportModal:false
        };
    },
    props: ['units','default_unit','buyers', 'input','type'],
    created() {
        this.fields.type = this.type;
        this.buyer_list = Object.entries(this.buyers).map(([key, value]) => ({
            name: value,
            id: key
        }));

    },
    mounted() {
        this.refreshTable();
        // this.getData();
    },
    computed:{

    },
    methods: {
        costing_to_booking_diff(oc,po){
            const as_per_costing_consumption_req_qty = (Number(this.report_data.costing_data[oc.order_id] ?? 0) * Number(po.shipped_qty||0)).toFixed(2);
            const as_per_booking_consumption_req_qty = (Number(this.report_data.pi_data[oc.order_id]?.colors[oc.clr_id]?.consumption ?? 0) * Number(po.shipped_qty||0)).toFixed(2);
            return Number(as_per_booking_consumption_req_qty) > 0 && Number(as_per_costing_consumption_req_qty) > 0 ? Number(as_per_booking_consumption_req_qty-as_per_costing_consumption_req_qty).toFixed(2) : 0;
        },
        booking_to_cad_diff(oc,po){
            const as_per_booking_consumption_req_qty = (Number(this.report_data.pi_data[oc.order_id]?.colors[oc.clr_id]?.consumption ?? 0) * Number(po.shipped_qty||0)).toFixed(2);
            const as_per_bulk_consumption_req_qty = (Number(oc.consumption||0) * Number(po.shipped_qty||0)).toFixed(2);
            
            return Number(as_per_booking_consumption_req_qty) > 0 && Number(as_per_bulk_consumption_req_qty) > 0 ? Number(as_per_bulk_consumption_req_qty-as_per_booking_consumption_req_qty).toFixed(2) : 0;
        },
        showCuttingReport(oc)
        {
            this.cutting_report = oc.cutting_report;
            this.cuttingReportModal = true;

        },
        showPOReport(oc)
        {
            this.colorPoDetailsData = oc;
            this.colorPoDetailsModal = true;
        },

        defaultValueSet()
        {
            this.fields.unit_id = this.default_unit;
            // this.fields.to_shipment_date =  moment().format('YYYY-MM-DD');
            // this.fields.from_shipment_date =  moment(this.fields.to_shipment_date).startOf('month').format('YYYY-MM-DD');
        },
        refreshTable()
        {
            this.fields = {
                unit_id:null,
                buyer_id:null,
                from_date:null,
                to_date:null,
                type:this.type
            };
            this.defaultValueSet();
            this.report_data = {};
        },


        url() {
            // return new URLSearchParams(params).toString();
            const params = new URLSearchParams();
            Object.entries(this.fields).forEach(([key, value]) => {
                if (value !== null && value !== undefined) { // Exclude null or undefined
                    params.append(key, value);
                }
            });
            return params.toString();
        },
        async getData() {
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Please select unit!','error');
            }
            if(!this.fields.from_date || !this.fields.to_date)
            {
                flag = true;
                $.notify('Please enter from and to date!','error');
            }

            if(!flag)
            {
                this.loader = true;
                this.report_data = {};
                $("html, body").animate(
                    {
                        scrollTop: $("#report-section-container").offset().top,
                    },
                    2000
                );
                await axios
                    .get('/fabric-saved-excess-report-data', {params:this.fields})
                    .then((res) => {
                        this.report_data = res.data;
                        this.loader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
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
            var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-') : '')+"-Fabric-Saved-Excess-Report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },

    },

};
</script>

<style scoped>
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    top:30px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-sub-head{
    position:sticky;
    top:28px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-1{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-4{
    position: sticky;
    top: 32px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-footer{
    position: sticky;
    bottom:0;
    z-index: 999;
    background: #089bab;
    color:white;
    border: 1px solid #dee2e6;
}
th, td{
    vertical-align: middle !important;
}
.report-section-fixed {
    height: calc(100vh - 150px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.unit-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
    width: 240px;
}
.amount-head{
    position: absolute;
    top: -2px;
    left: 1px !important;
    height: 15px;
    width: 30px;
    background: white;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
.custom-table th,
.custom-table td{
    font-size: 11px !important;
}
.order-table th,
.order-table b,
.order-table td{
     font-size: 10px !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 220px;
}
.align-top{
    vertical-align: top !important;
}
</style>

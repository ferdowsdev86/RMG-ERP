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
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true"
                                    :options="styleList" label="stl_no" :reduce="style=>style.stl_id" id="ind_style_id"
                                    placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search style ...
                                    </template>
                                </v-select>
                                <label for="ind_style_id">Style</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 ">
                            <div class="form-group mb-0 has-float-label">
                                <v-select v-model="fields.order_id" :filterable="true" :options="order_list"
                                    label="order_code" :reduce="(order) =>order.order_id" id="order_id"
                                    @search="onOrderSearch" placeholder="Search order No. ...">
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order_id">Order No.</label>
                            </div>
                        </div>
                        <!-- <div style="width:240px;padding-top: 5px;margin-right:15px;">
                            <div class="form-group has-float-label">
                                <label>Order Delivery Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="from_order_delivery_date" type="date"
                                            v-model="fields.from_order_delivery_date" @change="clearOthersDate()"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="to_order_delivery_date" type="date"
                                            v-model="fields.to_order_delivery_date" @change="clearOthersDate()"
                                            style="height: 28px !important;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <div style="width:240px;padding-top: 5px;margin-right:15px;">
                            <div class="form-group has-float-label">
                                <label>PO Ex-Fty Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="from_shipment_date" type="date"
                                            v-model="fields.from_shipment_date" @change="clearOthersDate()"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 110px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="to_shipment_date" type="date"
                                            v-model="fields.to_shipment_date" @change="clearOthersDate()"
                                            style="height: 28px !important;margin-top: 5px;width: 110px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div style="width:240px;padding-top: 5px;margin-right:15px;">
                            <div class="form-group has-float-label">
                                <label>Cutting Start Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="cut_from_start_date" type="date"
                                            v-model="fields.cut_from_start_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="cut_to_start_date" type="date"
                                            v-model="fields.cut_to_start_date"
                                            style="height: 28px !important;margin-top: 5px;width: 100px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <div style="width:240px;padding-top: 5px;">
                            <div class="form-group has-float-label">
                                <label>Cutting Close Date</label>
                                <div class="custom-input-div">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="cut_from_end_date" type="date"
                                            v-model="fields.cut_from_end_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 110px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="cut_to_end_date" type="date"
                                            v-model="fields.cut_to_end_date"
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
                                                                    style="font-weight:bold;margin: 0;">Cutting Reconciliation Report
                                                                </h5>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h6 class="date_range"
                                                                    v-if="report_data.cut_from_start_date && report_data.cut_to_start_date"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;">Cutting
                                                                    Start Date:
                                                                    {{ dateFormat(report_data.cut_from_start_date)+' To '+dateFormat(report_data.cut_to_start_date )}}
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
                                            <div v-if="input && input.category === 'summary'" class="report-section-fixed pb-0 pl-40">
                                                <table class="table table-bordered table-hover table-sm custom-table"
                                                    border="1" style="width:100%;">
                                                    <thead>
                                                        <tr class="bg-primary sticky-head">
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">SL</th>
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Unit</th>
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Buyer</th>
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Style</th>
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Order</th>
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Order Qty</th>
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Costing<br>Consumption</th>
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Booking<br>Consumption</th>
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Bulk<br>Consumption</th>
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Achieve<br>Consumption</th>
                                                            <th nowrap style="text-align: center;background: #0aa7b8;color:white;">Booking Fabric<br> Qty (Yds)</th>
                                                            
                                                            <th nowrap style="text-align: center;background: #0aa7b8;color:white;">Required<br> Qty(Yds)</th>
                                                            <th nowrap style="text-align: center;background: #0aa7b8;color:white;">Issued Fabric<br> Qty (Yds)</th>
                                                            <th nowrap style="text-align: center;background: #0aa7b8;color:white;">Cutting <br>Qty (Pcs)</th>
                                                            <th nowrap style="text-align: center;background: #0aa7b8;color:white;">Total Fabric<br> Used (Yds)</th>
                                                            
                                                            <th style="text-align: center;background: #0aa7b8;color:white;">Total Return</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="Object.values(report_data.orders).length > 0">
                                                            <template v-for="(oc,i) in Object.values(report_data.orders)">
                                                            <tr style="background:#eff7f8;">
                                                                <td nowrap style="text-align: center;">
                                                                    <b><i 
                                                                         style="font-size: 18px;margin-right: 5px;background:#ececec;" 
                                                                         class="fa" 
                                                                         @click="oc.collapsed = !oc.collapsed"
                                                                         :class="oc.collapsed ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'">
                                                                        </i>{{ i+1 }}</b>
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ units.find(u => parseInt(u.hr_unit_id) === parseInt(oc.unit_id))?.hr_unit_short_name }}
                                                                </td>
                                                                <td style="text-align: left;white-space: nowrap;">
                                                                    {{ buyers[oc.buyer_id] }}</td>
                                                                <td style="text-align: left;white-space: nowrap;">
                                                                    {{ oc.stl_no }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">
                                                                    <a class="text-primary" @click="onClickDetialsClr(oc.clr_data)">{{ oc.order_code }}</a>
                                                                </td>
                                                                
                                                                <td style="text-align: center;">{{ oc.order_qty }}</td>
                                                                
                                                                <td style="text-align: center;">
                                                                    {{ parseFloat(oc.costing_consumption).toFixed(4) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ parseFloat(oc.pi_consumption).toFixed(4) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <!-- <a @click="onClickRequisition(oc)" class="text-primary">{{ parseFloat(oc.consumption).toFixed(4) }}</a> -->
                                                                    {{ parseFloat(oc.consumption).toFixed(4) }}
                                                                </td>
                                                                <td style="text-align: center;" :class="{
                                                                  'text-red': oc.achieve_consumption > oc.consumption || oc.achieve_consumption <= oc.consumption * 0.7
                                                                }">
                                                                    {{
                                                                        parseFloat(oc.achieve_consumption).toFixed(4)
                                                                    }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{
                                                                        parseFloat(oc.pi_qty).toFixed(2)
                                                                    }}
                                                                </td>
                                                                
                                                                <td style="text-align: center;">
                                                                    {{
                                                                        parseFloat(oc.required_qty).toFixed(2)
                                                                    }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <a class="text-primary" @click="onClickIssueDetials(oc.issue_history)"> {{ parseFloat(oc.issue_qty).toFixed(2) }}
                                                                    </a>
                                                                </td>
                                                                
                                                                <td style="text-align: center;">
                                                                    {{ oc.total_cutting_qty }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ parseFloat(oc.total_fabric_qty).toFixed(2) }}
                                                                </td>
                                                                <td>
                                                                    {{ parseFloat(oc.issue_qty - oc.total_fabric_qty).toFixed(2) }}
                                                                </td>
                                                            </tr>
                                                            <tr v-if="oc.collapsed" v-for="clr in oc.clr_data" style="background:#fff;">
                                                                <td colspan="5" style="text-align: center;white-space: nowrap;">
                                                                    Color - {{ clr.color_name }}</td>
                                                                
                                                                <td style="text-align: center;">{{ clr.clr_qty }}</td>
                                                                
                                                                <td style="text-align: center;">
                                                                    {{ parseFloat(clr.costing_consumption).toFixed(4) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ parseFloat(clr.clr_pi_consumption).toFixed(4) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <!-- {{ parseFloat(clr.consumption).toFixed(4) }} -->
                                                                    <a @click="onClickRequisition(clr)" class="text-primary">{{ parseFloat(clr.consumption).toFixed(4) }}</a>
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{
                                                                        parseFloat(clr.achieve_consumption).toFixed(4)
                                                                    }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{
                                                                        parseFloat(clr.clr_pi_qty).toFixed(2)
                                                                    }}
                                                                </td>
                                                                
                                                                <td style="text-align: center;">
                                                                    {{
                                                                        parseFloat(clr.required_qty).toFixed(2)
                                                                    }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ parseFloat(clr.issue_qty).toFixed(2) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ Math.round(clr.total_cutting_qty) }}
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    {{ parseFloat(clr.total_fabric_qty).toFixed(2) }}
                                                                </td>
                                                                
                                                                <td>
                                                                    {{ parseFloat(clr.issue_qty - clr.total_fabric_qty).toFixed(2) }}
                                                                </td>
                                                            </tr>
                                                            </template>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="15" style="text-align: center;color: red;">
                                                                    No Data Available</td>
                                                            </tr>
                                                        </template>

                                                    </tbody>
                                                </table>
                                            </div>
                                            <div v-else class="report-section-fixed pb-0 pl-40">
                                                <table class="table table-bordered table-hover table-sm custom-table"
                                                    border="1" style="width:100%;">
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
                                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Last Shipment Date</th>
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
                                                        <template v-if="report_data.order_colors.length > 0">
                                                            <tr v-for="(oc,i) in report_data.order_colors" :key="i">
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
                                                                <td class="text-primary cursor-pointer" style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;"
                                                                    :title="oc.clr_name" @click="showColorPODetails(oc)">{{ oc.clr_name }}</td>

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

                                                                <td style="text-align: center; white-space: nowrap;" :class="oc.alert_bg">  {{ dateFormat(oc.last_shipment_date) }}</td>
                                                                <td style="text-align: center; white-space: nowrap;"> {{ oc.shipped_qty }}</td>
                                                                <td style="text-align: center; white-space: nowrap;"  :class="oc.alert_bg"> {{ dateFormat(oc.start_date) }}</td>
                                                                <td style="text-align: center; white-space: nowrap;"  :class="oc.alert_bg">
                                                                    <template v-if="cutting_permission && !oc.close_date">
                                                                        <div class="d-flex justify-content-between">
                                                                            <input type="datetime-local" v-model="oc.update_colse_date" class="form-control" :class="oc.alert_bg">
                                                                            <button type="button" class="btn btn-sm btn-success ml-3" :disabled="btnDisable && cutRowIndex===i"
                                                                            @click="cutComplete(oc,i)"><i class="fa" :class="btnLoader &&  cutRowIndex===i ? 'fa-spinner fa-spin' : 'fa-save'"></i></button>
                                                                        </div>
                                                                    </template>
                                                                    <template v-else>
                                                                        {{ dateFormat(oc.close_date) }}
                                                                    </template>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="32" style="text-align: center;color: red;">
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
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div id="right_modal_item" v-if="partReplaceModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="closePartReplaceModal()" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Roll Part Replacement</h5>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;">
                                <button type="button" class="btn btn-primary btn-sm text-white" @click="updatePartReplacedQty"><i class="fa" :class="partReplaceBtnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i> Save</button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="table-responsive" style="overflow: scroll;height: 600px;">
                            <table class="table table-bordered table-sm roll-table" style="width:100%;" border="1">
                                <thead>
                                    <tr class="text-center sticky-1 bg-primary">
                                        <th>SL</th>
                                        <th>Roll No</th>
                                        <th>Supplier Roll No</th>
                                        <th>Shade</th>
                                        <th>Shrinkage Group</th>
                                        <th>Qty (Yds)</th>
                                        <th>Replaced Qty (Yds)</th>
                                        <th>End Bit (Yds)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="sticky-4">
                                        <td></td>
                                        <td><input type="text" v-model="rollSearch.roll_no" class="form-control" placeholder="Search Roll No"/></td>
                                        <td><input type="text" v-model="rollSearch.sup_roll_no" class="form-control" placeholder="Search Supplier Roll No"/></td>
                                        <td><input type="text" v-model="rollSearch.shade" class="form-control" placeholder="Search Shade"/></td>
                                        <td><input type="text" v-model="rollSearch.shrinkage_group" class="form-control" placeholder="Search Shrinkage Group"/></td>
                                        <td colspan="3" class="text-right"><button type="button" class="btn btn-sm btn-outline-danger" @click="resetRollSearch"><i class="fa fa-undo" aria-hidden="true"></i> Reset</button></td>
                                    </tr>
                                    <template v-if="orderColorRollList.length > 0">
                                        <tr v-for="(roll,i) in orderColorRollList" :key="i" :class="roll.unused_flag ? 'table-warning' : ''">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ roll.roll_no }}</td>
                                            <td class="text-center">{{ roll.sup_roll_no }}</td>
                                            <td class="text-center">{{ roll.shade }}</td>
                                            <td class="text-center">{{ roll.shrinkage_group }}</td>
                                            <td class="text-center">{{ roll.qty }}</td>
                                            <td class="text-center">
                                                <input type="number" :min="0" v-model="roll.replaced_qty" class="form-control text-center">
                                            </td>
                                            <td class="text-center">
                                                <input type="number" :min="0" v-model="roll.remaining_qty" class="form-control text-center">
                                            </td>
                                        </tr>
                                        <tr class="sticky-footer">
                                            <td colspan="6" style="text-align: right;"><b>Total</b></td>
                                            <td style="text-align: center;"><b>{{ orderColorRollList.reduce((total,{replaced_qty}) => parseFloat(total)+parseFloat(replaced_qty||0),0).toFixed(2) }}</b></td>
                                            <td style="text-align: center;"><b>{{ orderColorRollList.reduce((total,{remaining_qty}) => parseFloat(total)+parseFloat(remaining_qty||0),0).toFixed(2) }}</b></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- order details -->
        <div id="right_modal_item" v-if="modal_orders.modalFlag" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="modal_orders.modalFlag=false" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Order Details</h5>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="report-section-fixed pb-0 pl-40">
                            <table class="table table-bordered table-hover table-sm custom-table"
                                border="1" style="width:100%;">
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
                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Color Qty <br>(Pcs)
                                        </th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Cutting Qty <br>(%)
                                            (Pcs)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Approve Cutting
                                            (%)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Costing<br>Consumption</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Order Wise <br>Booking Consumption</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Color Wise<br>Booking Consumption</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Bulk <br>Consumption</th>

                                            <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Order Wise Booking<br>Fabric Qty (Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Color Wise Booking<br>Fabric Qty (Yds)</th>

                                        

                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Order Wise Received<br>Fabric Qty (Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Color Wise Received<br>Fabric Qty (Yds)</th>
                                        <!-- <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap !important;" rowspan="2">Received<br>Fabric Qty (Yds)</th> -->
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Required Qty(Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Issued<br>Fabric Qty (Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap;" colspan="3">Cutting Breakdown</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">At Actual<br>Fabric Qty (Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap;" colspan="3">Fabric usage Breakdown (Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Unused Fabric (Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Total Fabric Used (Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">End Bit Qty (Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Total Fabric Qty (Yds)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Mismatch Fabric Qty (Yds)</th>
                                        <!-- <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Total Fabric Qty (Yds)</th> -->
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Cutting Qty (Pcs)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Achieve Cutting (%)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Achieve<br>Consumption</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Fabric <br>Access(+)/Short(-)</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Last Shipment Date</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Shipped Qty</th>
                                        <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Start Date</th>
                                        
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
                                    <template v-if="modal_orders.data?.length > 0">
                                        <tr v-for="(oc,i) in modal_orders.data" :key="i">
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
                                                :title="oc.clr_name">{{ oc.clr_name }}</td>
                                            <td style="text-align: center;background: #deffb8;">{{ oc.clr_qty }}</td>
                                            <td style="text-align: center;background: #d1f7ff;">
                                                {{ oc.total_plan_cut_qty }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ oc.clr_qty_with_pct }}
                                            </td>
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
                                                    parseFloat(oc.required_qty).toFixed(2)
                                                }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ parseFloat(oc.issue_qty).toFixed(2) }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ oc.total_panel }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ oc.defect_panel }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{
                                                    oc.defect_pct
                                                }}
                                            </td>
                                            <td class="text-primary"
                                                style="cursor: pointer;text-align:center;"
                                                @click="showActualQtyDetails(oc)">
                                                {{
                                                    (oc.total_fabric_length).toFixed(2)
                                                }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ (oc.fabric_used_qty).toFixed(2) }}
                                            </td>
                                            <td style="text-align: center;" :style="cutting_permission ? 'cursor:pointer;color: #ff7916;' : ''" @click="cutting_permission ? showPartReplaceRolls(oc,i) : null">

                                                    {{ parseFloat(oc.replaced_qty).toFixed(2) }}

                                            </td>
                                          
                                            <td style="text-align: center;">
                                                {{ (oc.total_used_qty).toFixed(2) }}
                                            </td>
                                              <td style="text-align: center;">
                                                {{(oc.unused_end_bits).toFixed(2) }}
                                            </td>
                                              <td style="text-align: center;">
                                                {{(oc.total_fabric_used_qty).toFixed(2) }}
                                            </td>
                                            
                                            <td style="text-align: center;color:red;">
                                                {{ (oc.end_bit).toFixed(2) }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ (oc.total_fabric_qty).toFixed(2) }}
                                            </td>
                                            <td style="text-align: center;" :style="parseFloat(oc.acual_vs_used_diff) > 0 ? 'color:red' : ''">
                                                {{ (oc.acual_vs_used_diff).toFixed(2) }}
                                            </td>
                                            <!-- <td style="text-align: center;">
                                                {{ oc.unused_rolls_qty }}
                                            </td> -->
                                            <td style="text-align: center;background: bisque;">
                                                {{ (oc.total_cutting_qty).toFixed(2) }}
                                            </td>
                                            <td style="text-align: center;background: #faffda;" :style="Number(oc.total_plan_cut_qty) === Number(oc.total_cutting_qty) ? 'color:green;font-weight:bold;':''">
                                                {{ oc.cut_qty_with_pct }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{
                                                    oc.achieve_consumption
                                                }}
                                            </td>
                                            <!-- <td style="text-align: center;color: red;">
                                                {{ (oc.unusable_end_bits).toFixed(2) }}
                                            </td> -->
                                            
                                            <!-- <td style="text-align: center;">
                                                {{
                                                    (parseFloat(oc.unusable_end_bits||0)+parseFloat(oc.end_bit||0)).toFixed(2)
                                                }}
                                            </td> -->
                                            <td style="text-align: center;white-space: nowrap;"  :style="parseFloat(oc.access_short) < 0 ? 'color:red' : ''">
                                                {{
                                                    oc.access_short
                                                }}
                                            </td>
                                            <td style="text-align: center; white-space: nowrap;" :class="oc.alert_bg">
                                                {{ dateFormat(oc.last_shipment_date) }}</td>
                                            <td style="text-align: center; white-space: nowrap;">
                                                {{ oc.shipped_qty }}</td>
                                            <td style="text-align: center; white-space: nowrap;"  :class="oc.alert_bg">
                                                {{ dateFormat(oc.start_date) }}</td>
                                            
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="30" style="text-align: center;color: red;">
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
        <div id="right_modal_item" v-if="modal_issue_history.modalFlag" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="height:350px;width: 600px !important;left: 25%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-12 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="modal_issue_history.modalFlag=false" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Issue Details</h5>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="report-section-fixed pb-0 pl-40">
                            <template v-if="modal_issue_history.category == 1">
                                <table class="table table-bordered table-hover table-fixed preview-po">
                                    <thead>
                                        <tr class="bg-success">
                                            <th>Order</th>
                                            <th>Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="row in modal_issue_history?.data?.history">
                                            <td>{{ row.order_no }}</td>
                                            <td>{{ row.total_issue_qty }}</td>
                                        </tr>
                                        <tr>
                                            <td >Total</td>
                                            <td >{{ parseFloat(modal_issue_history?.data?.total_issue_qty).toFixed(2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>
                            <template v-else>
                                <div v-if="modal_issue_history.loader">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                                <div v-else>
                                    <table class="table table-bordered table-hover table-fixed preview-po">
                                        <thead>
                                            <tr class="bg-success">
                                                <th>Requisition No</th>
                                                <th>Requisition Date</th>
                                                <th>Issue Qty</th>
                                                <th>Type</th>
                                                <th>Approve Consumption</th>
                                                <th>Approve By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="row in modal_issue_history?.data">
                                                <td>{{ row.requisition_no }}</td>
                                                <td>{{ row.requisition_date }}</td>
                                                <td>{{ Math.round(row.issue_qty) }}</td>
                                                <td>{{ row.requisition_type }}</td>
                                                <td>{{ parseFloat(row.consumption).toFixed(4) }}</td>
                                                <td>{{ row.approval_name }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4"></td>
                                                <td >{{ parseFloat(modal_issue_history?.info?.consumption).toFixed(4) }}</td>
                                                <td ></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

       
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
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Color PO Details</h5>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="report-section-fixed pb-0 pl-40">
                            <table class="table table-bordered table-hover table-sm custom-table"  border="1" style="width:100%;">
                                <thead>
                                        <tr class="bg-primary sticky-head">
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
                                             <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Fabric Used Qty (yds)</th>
                                            <!-- <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap;" colspan="3">Cutting Breakdown</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">At Actual<br>Fabric Qty (Yds)</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;white-space: nowrap;" colspan="3">Fabric usage Breakdown (Yds)</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Unused Fabric (Yds)</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Total Fabric Used (Yds)</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">End Bit Qty (Yds)</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Total Fabric Qty (Yds)</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Mismatch Fabric Qty (Yds)</th> -->
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Cutting Qty (Pcs)</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Achieve Cutting (%)</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Achieve<br>Consumption</th>
                                           
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Last Shipment Date</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;" rowspan="2">Shipped Qty</th>
                                        </tr>

                                        <!-- <tr class="bg-primary sticky-head2">
                                            <th style="text-align: center;background: #0aa7b8;color:white;">No of Panel</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;">No of Defect</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;">Defect (%)</th>
                                            
                                            <th style="text-align: center;background: #0aa7b8;color:white;">Cutting</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;">Part Replace</th>
                                            <th style="text-align: center;background: #0aa7b8;color:white;">Total</th>
                                        </tr> -->
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="text-align: center;">
                                            {{ units.find(u => parseInt(u.hr_unit_id) === parseInt(colorPoDetailsData.unit_id))?.hr_unit_short_name }}
                                        </td>
                                        <td style="text-align: left;white-space: nowrap;">
                                            {{ buyers[colorPoDetailsData.buyer_id] }}</td>
                                        <td style="text-align: left;white-space: nowrap;">
                                            {{ colorPoDetailsData.stl_no }}</td>
                                        <td style="text-align: center;white-space: nowrap;">
                                            {{ colorPoDetailsData.order_code }}</td>
                                        <td style="text-align: center;white-space: nowrap;">
                                            {{ colorPoDetailsData.order_delivery_date }}</td>
                                        <td style="text-align: center;">{{ colorPoDetailsData.order_qty }}</td>
                                        <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;"
                                            :title="colorPoDetailsData.clr_name" >{{ colorPoDetailsData.clr_name }}</td>

                                        <!-- Start :: Order Wise Cutting Information -->
                                        <td style="text-align: center;background: #deffb8;">{{ colorPoDetailsData.clr_qty }}</td>
                                        <td style="text-align: center;background: #d1f7ff;">
                                            {{ colorPoDetailsData.total_plan_cut_qty }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ colorPoDetailsData.clr_qty_with_pct }}
                                        </td>
                                        <!-- End :: Order Wise Cutting Information -->


                                        <td style="text-align: center;">
                                            {{ parseFloat(colorPoDetailsData.costing_consumption).toFixed(4) }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ parseFloat(colorPoDetailsData.order_pi_consumption).toFixed(4) }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ parseFloat(colorPoDetailsData.clr_pi_consumption).toFixed(4) }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ parseFloat(colorPoDetailsData.consumption).toFixed(4) }}
                                        </td>
                                        <td style="text-align: center;" :class="Number(colorPoDetailsData.order_pi_qty) > 0 ? 'text-primary cursor-pointer' :''" @click="Number(colorPoDetailsData.order_pi_qty) > 0 ? showOrderDetails(colorPoDetailsData,'Order Booking Details') : null">
                                            {{
                                                parseFloat(colorPoDetailsData.order_pi_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{
                                                parseFloat(colorPoDetailsData.clr_pi_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;" :class="Number(colorPoDetailsData.order_rcv_qty) > 0 ? 'text-primary cursor-pointer' :''" @click="Number(colorPoDetailsData.order_rcv_qty) > 0 ? showOrderDetails(colorPoDetailsData,'Order Receive Details') : null">
                                            {{
                                                parseFloat(colorPoDetailsData.order_rcv_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{
                                                parseFloat(colorPoDetailsData.clr_rcv_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{
                                                parseFloat(colorPoDetailsData.required_qty).toFixed(2)
                                            }}
                                        </td>
                                        <td style="text-align: center;">
                                            {{ Number(colorPoDetailsData.order_required_qty||0) > 0 ? ((Number(colorPoDetailsData.issue_qty||0) / Number(colorPoDetailsData.order_required_qty||0)) * Number(colorPoDetailsData.required_qty||0)).toFixed(2) : '' }}
                                        </td>

                                        <!-- Start :: Order Cutting Breakdown -->
                                        <!-- <td style="text-align: center;">{{ colorPoDetailsData.total_panel }}</td>
                                        <td style="text-align: center;">{{ colorPoDetailsData.defect_panel }}</td>
                                        <td style="text-align: center;">{{ colorPoDetailsData.defect_pct }}</td>
                                        <td class="text-primary" style="cursor: pointer;text-align:center;" @click="showActualQtyDetails(colorPoDetailsData,'po')">{{ (colorPoDetailsData.total_fabric_length).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{ (colorPoDetailsData.fabric_used_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;" :style="cutting_permission ? 'cursor:pointer;color: #ff7916;' : ''" @click="cutting_permission ? showPartReplaceRolls(colorPoDetailsData) : null">{{ parseFloat(colorPoDetailsData.replaced_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{ (colorPoDetailsData.total_used_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{(colorPoDetailsData.unused_end_bits).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{(colorPoDetailsData.total_fabric_used_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;color:red;"> {{ (colorPoDetailsData.end_bit).toFixed(2) }}</td>
                                        <td style="text-align: center;">{{ (colorPoDetailsData.total_fabric_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;" :style="parseFloat(colorPoDetailsData.acual_vs_used_diff) > 0 ? 'color:red' : ''"> {{ (colorPoDetailsData.acual_vs_used_diff).toFixed(2) }}</td> -->
                                        <td style="text-align: center;"> {{ (Number(colorPoDetailsData.achieve_consumption||0) * Number(colorPoDetailsData.total_cutting_qty||0)).toFixed(2) }}</td>
                                        <td style="text-align: center;background: bisque;"> {{ (colorPoDetailsData.total_cutting_qty).toFixed(2) }}</td>
                                        <td style="text-align: center;background: #faffda;" :style="Number(colorPoDetailsData.total_plan_cut_qty) === Number(colorPoDetailsData.total_cutting_qty) ? 'color:green;font-weight:bold;':''"> {{ colorPoDetailsData.cut_qty_with_pct }}</td>
                                        <td style="text-align: center;">{{ colorPoDetailsData.achieve_consumption }}</td>
                                        <!-- <td style="text-align: center;white-space: nowrap;"  :style="parseFloat(colorPoDetailsData.access_short) < 0 ? 'color:red' : ''"> {{ colorPoDetailsData.access_short }}</td> -->
                                        <!-- End :: Order Cutting Breakdown -->

                                        <td style="text-align: center; white-space: nowrap;" :class="colorPoDetailsData.alert_bg">  {{ dateFormat(colorPoDetailsData.last_shipment_date) }}</td>
                                        <td style="text-align: center; white-space: nowrap;"> {{ colorPoDetailsData.shipped_qty }}</td>

                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

         <div v-if="orderDetailsModal" role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header py-2">
                        <div class="col-md-6 d-flex py-0">
                            <a class="view prev_btn-job" @click="orderDetailsModal=false" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize font-weight-bold"  id="modal-title-right" style="text-transform: capitalize;">{{ order_title }} (Booking Qty : {{ booking_qty }})</h5>

                        </div>
                        <div class="col-md-6 text-right py-0"></div>
                    </div>
                    <div class="modal-body py-2">
                        <div class="col-md-12 p-0" style="height:calc(100vh - 80px);overflow: scroll;">
                            <template v-if="order_details_type == 'Order Receive Details'">
                                <table class="table table-bordered table-sm w-100 order-table">
                                    <thead class="bg-primary text-center">
                                        <tr class="sticky-head">
                                            <th>Order No</th>
                                            <th>Color</th>
                                            <th>Qty (Yds)</th>
                                            <th>Receive From Other's</th>
                                        </tr>
                                       
                                    </thead>
                                    <tbody>
                                        <template v-if="Object.values(order_details.colors).length">
                                            <template v-for="(clr,c) in Object.values(order_details.colors)">
                                                <tr class="text-center" :key="`${c}_clr`">
                                                    <td v-if="c===0" style="vertical-align: top;" :rowspan="Object.values(order_details.colors).length">{{ order_code }}</td>
                                                    <td >{{ clr.clr_name }}</td>
                                                    <td class="text-right">{{ clr.qty }}</td>
                                                    <td  v-if="c===0" style="vertical-align: top;padding: 0 !important;" :rowspan="Object.values(order_details.colors).length">
                                                        <table v-if="Object.values(order_details.received_orders).length" class="table table-bordered table-sm w-100 m-0">
                                                            <thead>
                                                                <tr class="bg-primary">
                                                                    <th>Order</th>
                                                                    <th>Color</th>
                                                                    <th>Qty (Yds)</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <template v-for="(ord,o) in Object.values(order_details.received_orders)">
                                                                    <tr v-for="(clr,c) in Object.values(ord.colors)">
                                                                        <td v-if="c===0" :rowspan="getOrderRowspan(ord)"> {{ ord.ref_order_code }}</td>
                                                                        <td>{{ clr.clr_name }}</td>
                                                                        <td class="text-right">{{ (clr.qty).toFixed(2) }}</td>
                                                                    </tr>
                                                                </template>
                                                            </tbody>
                                                        </table>
                                                    </td>
                                                </tr>
                                               
                                            </template>
                                             <tr class="table-info">
                                                <td colspan="2"><b>Total</b></td>
                                                <td class="text-right"><b>{{ (order_details.total_same_order_qty).toFixed(2) }}</b></td>
                                                <td class="text-right"><b>{{ (order_details.total_ref_order_qty).toFixed(2) }}</b></td>
                                            </tr>
                                            <tr class="table-success">
                                                <td colspan="2"><b>Grand Total</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{ (Number(order_details.total_same_order_qty) + Number(order_details.total_ref_order_qty)).toFixed(2) }}</b></td>
                                            </tr>
                                            <tr class="table-warning">
                                                <td colspan="2"><b>Balance</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{ (Number(booking_qty) > (Number(order_details.total_same_order_qty)+Number(order_details.total_ref_order_qty)) ?  
                                                         Number(booking_qty) - (Number(order_details.total_same_order_qty)+Number(order_details.total_ref_order_qty)) : 0).toFixed(2) }}</b></td>
                                            </tr>
                                        </template>
                                        <!-- <template v-for="(ord,o) in order_details" >
                                            <template v-for="(clr,c) in ord.colors" >
                                                <template v-if="clr.allocated_orders && clr.allocated_orders.length">
                                                    <template v-for="(color,i) in clr.allocated_orders">
                                                        <tr class="text-center">
                                                            <td v-if="c===0 && i===0" class="align-top"
                                                                :rowspan="getOrderRowspan(ord)">
                                                                {{ o+1 }}
                                                            </td>
                                                            <td v-if="c===0 && i===0" class="align-top"
                                                                :rowspan="getOrderRowspan(ord)">
                                                                {{ Number(ord.order_id) === Number(ord.ref_order_id)
                                                                    ? order_code
                                                                    : ord.ref_order_code }}
                                                            </td>
                                                            <td v-if="i===0" class="align-top"
                                                                :rowspan="clr.allocated_orders.length">
                                                                {{ clr.clr_name }}
                                                            </td>
                                                            <td v-if="i===0" class="align-top"
                                                                :rowspan="clr.allocated_orders.length">
                                                                {{ clr.qty }}
                                                            </td>

                                                            <td class="align-top">{{ color.to_order_code }}</td>
                                                            <td class="align-top">{{ color.from_clr_name }}</td>
                                                            <td class="align-top">{{ color.to_clr_name }}</td>
                                                            <td class="align-top">{{ color.qty }}</td>

                                                            <td class="align-top" v-if="c===0 && i===0"
                                                                :rowspan="getOrderRowspan(ord)+1">
                                                                <b>Total Booking Qty: {{ booking_qty }}</b><br>
                                                                <b>Total Qty: {{ getOrderTotal(ord) }}</b>
                                                            </td>

                                                        </tr>
                                                    </template>
                                                </template>
                                                <template v-else>

                                                    <tr class="text-center">

                                                        <td v-if="c===0"
                                                            :rowspan="getOrderRowspan(ord)">
                                                            {{ o+1 }}
                                                        </td>

                                                        <td v-if="c===0"
                                                            :rowspan="getOrderRowspan(ord)">
                                                            {{ Number(ord.order_id) === Number(ord.ref_order_id)
                                                                ? order_code
                                                                : ord.ref_order_code }}
                                                        </td>

                                                        <td>{{ clr.clr_name }}</td>
                                                        <td>{{ clr.qty }}</td>
                                                        <td colspan="4"></td>
                                                        <td v-if="c===0"
                                                            :rowspan="getOrderRowspan(ord)">

                                                        </td>

                                                    </tr>

                                                </template>
                                                <tr class="text-center"
                                                    v-if="isLastColor(ord, c)">
                                                    <td colspan="3" class="text-right"><b>Total</b></td>
                                                    <td><b>{{ getOrderTotal(ord) }}</b></td>
                                                    <td colspan="3"></td>
                                                    <td><b>{{ getAllocatedTotal(ord) }}</b></td>
                                                </tr>
                                            </template>
                                        </template>
                                        <tr  class="text-center">
                                            <td colspan="3" class="text-right"><b>Grand Total</b></td>
                                            <td><b>{{ (order_details.flatMap(ord => ord.colors).reduce((total,{qty}) => Number(total)+Number(qty||0),0)).toFixed(2) }}</b></td>
                                            <td colspan="5"></td>
                                        </tr> -->
                                    </tbody>
                                </table>
                               


                            </template>
                            <template v-else>
                                <table class="table table-bordered table-sm">
                                    <thead class="bg-primary text-center">
                                        <tr>
                                            <th>SL</th>
                                            <th>Color</th>
                                            <th>Qty (Yds)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(color,i) in order_details" class="text-center">
                                            <td>{{ i+1 }}</td>
                                            <td>{{ color.clr_name }}</td>
                                            <td>{{ color.qty }}</td>
                                        </tr>
                                        <tr  class="text-center">
                                            <td colspan="2" class="text-right"><b>Total</b></td>
                                            <td><b>{{ (order_details.reduce((total,{qty}) => Number(total)+Number(qty||0),0)).toFixed(2)}}</b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <LaysheetDetails v-if="actualQtyModal" :item="actualQtyData" :type="type" @hideModal="actualQtyModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import LaysheetDetails from './LaysheetDetails.vue';
export default {
    name: 'CuttingReconciliationReport',
    components:{LaysheetDetails},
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
                cut_from_start_date:null,
                cut_to_start_date:null,
                cut_from_end_date:null,
                cut_to_end_date:null,
                stl_id:null,
                order_id:null,
                clr_id:null,
                from_shipment_date:null,
                to_shipment_date:null,
                from_order_delivery_date:null,
                to_order_delivery_date:null
            },
            modal_orders:{
                modalFlag: false,
                data: []
            },
            modal_issue_history:{
                loader: false,
                info: null,
                modalFlag: false,
                data: [],
                category: 1
            },
            styleList:[],
            order_list:[],
            buyer_list:[],
            btnDisable:false,
            btnLoader:false,
            cutRowIndex:null,
            partReplacedIndex:null,
            partReplacedCpmId:null,
            partReplaceModal:false,
            partReplaceBtnLoader:false,
            partReplaceRolls:[],
            rollSearch:{
                roll_no:null,
                sup_roll_no:null,
                shade:null,
                shrinkage_group:null
            },
            order_details_type:null,
            order_code:null,
            booking_qty:null,
            type:null
        };
    },
    props: ['units','default_unit','buyers','cutting_permission', 'input'],
    created() {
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
        orderColorRollList()
        {
            if (this.partReplaceRolls.length > 0) {
                const rollData = Array.from(this.partReplaceRolls).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.rollSearch).some(value => (value || '').trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.rollSearch).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if ((conditionValue || '').trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return rollData;
            }
            return [];
        },

    },
    methods: {
        showColorPODetails(oc)
        {
            this.colorPoDetailsData = oc;
            this.colorPoDetailsModal = true;
        },
        getOrderRowspan(ord) {
            let rows = 0;

            ord.colors.forEach(clr => {
                if (clr.allocated_orders && clr.allocated_orders.length > 0) {
                    rows += clr.allocated_orders.length;
                } else {
                    rows += 1;
                }
            });

            return rows;
        },

        getOrderTotal(ord) {
            let allocated = 0;
            let colors = 0;

            ord.colors.forEach(clr => {
                colors += Number(clr.qty || 0);

                if (clr.allocated_orders && clr.allocated_orders.length) {
                    allocated += clr.allocated_orders.reduce(
                        (t, { qty }) => t + Number(qty || 0), 0
                    );
                }
            });

            return (allocated + colors).toFixed(2);
        },

        isLastColor(ord, c) {
            return c === ord.colors.length - 1;
        },
        getAllocatedTotal(ord) {
            let total = 0;

            ord.colors.forEach(clr => {
                if (clr.allocated_orders && clr.allocated_orders.length) {
                    total += clr.allocated_orders.reduce(
                        (t, { qty }) => t + Number(qty || 0), 0
                    );
                }
            });

            return total.toFixed(2);
        },
        showOrderDetails(oc,title)
        {
            this.order_details_type = title;
            this.order_code = oc.order_code;
            this.booking_qty = oc.order_pi_qty;
            this.order_title=oc.order_code+' '+title;
            this.orderDetailsModal=true;
            this.order_details = title==='Order Receive Details' ? {} : [];
            this.order_details= title==='Order Receive Details' ? oc.order_rcv_data : Object.values( oc.order_pi_data);
            // this.order_allocated_data = oc.order_allocated_data;
        },
        closePartReplaceModal()
        {
            if(confirm("Are sure to close this window"))
            {
                this.partReplacedIndex = null;
                this.partReplacedCpmId = null;
                this.partReplaceRolls = [];
                this.partReplaceModal = false;
            }
        },
        resetRollSearch()
        {
            this.rollSearch = {
                roll_no:null,
                shade:null,
                shrinkage_group:null
            };
        },
        async showPartReplaceRolls(row,index)
        {
            this.partReplacedIndex = index;
            this.partReplacedCpmId = row.cpm_id;
            await axios.post('/cutting-reconciliation-report/order-color-rolls',
            { order_id: row.order_id,clr_name: row.color_name,clr_addt_name: row.color_addt_name,cpm_id: row.cpm_id })
            .then(response => {
                this.partReplaceModal = true;
                this.partReplaceRolls = response.data;
            })
            .catch(error => {
                console.error(error);
            });
        },
        async updatePartReplacedQty()
        {

            this.partReplaceBtnLoader = true;

            await axios.post('/cutting-reconciliation-report/update-part-replaced-qty',
            { cpm_id: this.partReplacedCpmId, replaced_rolls:  this.partReplaceRolls })
            .then(response => {
                this.partReplaceBtnLoader = false;
                $.notify(response.data.message, response.data.status);
                if(response.data.status === 'success')
                {
                    this.getData();
                    this.partReplacedIndex = null;
                    this.partReplacedCpmId  = null;
                    this.partReplaceRolls  = [];
                    this.partReplaceModal = false;
                }

            })
            .catch(error => {
                console.error(error);
            });
        },
        async cutComplete(row,index)
        {
            if(this.btnDisable) return;
            if(!row.update_close_date)
            {
                $.notify("Close date is required","error");
            }
            this.cutRowIndex = index;
            this.btnDisable = this.btnLoader = true;

            await axios.post('/cutting-reconciliation-report/cutting-closed',
            { order_id: row.order_id,clr_id: row.clr_id, close_date: row.update_close_date })
            .then(response => {
                this.btnDisable = this.btnLoader = false;
                $.notify(response.data.message, response.data.status);
                if(response.data.status === 'success')
                {
                    this.cutRowIndex = null;
                    row.close_date = response.data.created_at;
                    row.update_close_date = null;
                }

            })
            .catch(error => {
                console.error(error);
            });
        },
        clearOthersDate()
        {
            this.fields.cut_from_start_date = null;
            this.fields.cut_to_start_date = null;
            this.fields.cut_from_end_date = null;
            this.fields.cut_to_end_date = null;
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
                cut_from_start_date:null,
                cut_to_start_date:null,
                cut_from_end_date:null,
                cut_to_end_date:null,
                stl_id:null,
                order_id:null,
                clr_id:null,
                from_shipment_date:null,
                to_shipment_date:null,
                from_order_delivery_date:null,
                to_order_delivery_date:null
            };
            this.defaultValueSet();
            this.report_data = {};
        },

        showActualQtyDetails(oc,type)
        {
            this.actualQtyData = {...oc,laysheet_data:[]};
            this.type = type;
            this.actualQtyModal = true;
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
                    .get('/cutting-reconciliation-report-data', {params:this.fields})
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
            a.download = (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-') : '')+"-Cutting-Reconciliation-Report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.styleList = [];
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            this.styleList = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        onClickDetialsClr(data) {
            this.modal_orders.data = data;
            this.modal_orders.modalFlag = true;
        },
        onClickIssueDetials(data) {
            this.modal_issue_history.data = data;
            this.modal_issue_history.modalFlag = true;
            this.modal_issue_history.category = 1;
        },
        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                            this.order_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        async onClickRequisition(row) {
            this.modal_issue_history.loader = true;
            this.modal_issue_history.info = row;
            this.modal_issue_history.modalFlag = true;
            this.modal_issue_history.category = 2;
            await axios
                .get('/cutting-reconciliation-requisition-history', {
                    params: {
                        unit_id: row.unit_id,
                        order_id: row.order_id,
                        clr_id: row.clr_id
                    }

                })
                .then((res) => {
                    if(res.data.type == 'success'){ 
                        this.modal_issue_history.data = res.data.data;
                        this.modal_issue_history.loader = false;
                    } else {
                        $.notify(res.data.message, res.data.type);
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
        }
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
    height: calc(100vh - 185px);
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

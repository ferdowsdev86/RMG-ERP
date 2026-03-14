<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">

                       <div class="col-md-2 pb-0">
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
                         <div class="col-md-2 px-1 pb-0">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.buyer_id"
                                    :options="Object.values(buyers)" label="b_shortname" :reduce="b=>b.b_id" id="buyer_id"
                                    placeholder="Type to search buyer ...">
                                    <template slot="no-options">
                                        Type to search buyer ...
                                    </template>
                                </v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>
                        <div class="col-md-2 pb-0 pb-0">
                            <div class="form-group mb-0 m-0 has-float-label select-search-group">
                                <v-select v-model="fields.stl_id" @search="onStyleSearch" :filterable="true"
                                    :options="style_list" label="stl_no" :reduce="style=>style.stl_id" id="style_id"
                                    placeholder="Type to search style ...">
                                    <template slot="no-options">
                                        Type to search style ...
                                    </template>
                                </v-select>
                                <label for="style_id">Style</label>
                            </div>
                        </div>
                        <div class="col-md-2 px-0 pb-0">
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
                        
                        <div style="width:170px;padding: 10px 10px 0 10px;">
                            <div class="form-group has-float-label mb-0">
                                <label for="unit"> Date Type </label>
                                <div class="custom-input-div" style="justify-content: flex-start;width: 170px;">
                                    <input type="radio" v-model="fields.date_type" id="shipment" value="shipment"> Vsl Sail
                                    <input type="radio" v-model="fields.date_type" id="production" value="production" style="margin-left:10px"> Production
                                </div>
                            </div>
                        </div>
                         <div style="width:250px;padding: 10px 10px 0 10px;margin-left: 10px;">
                            <div class="form-group has-float-label mb-0">
                                <label>Date Range</label>
                                <div class="custom-input-div" style="width: 250px;">
                                    <div style="position: relative;margin-right: 5px;">
                                        <input class="form-control text-right" id="from_shipment_date" type="date"
                                            v-model="fields.from_date"
                                            style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 110px;" />
                                        <span class="amount-head">From</span>
                                    </div>
                                    <div style="position: relative;">
                                        <input class="form-control text-right" id="to_shipment_date" type="date"
                                            v-model="fields.to_date"
                                            style="height: 28px !important;margin-top: 5px;width: 110px;" />
                                        <span class="amount-head">To</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        

                        <div class="col-md-12 text-right">
                            <div class="form-group">
                                <button type="button" class="btn btn-sm btn-primary mr-2" @click="getData()"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-sm btn-danger" @click="refreshTable()"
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
                                                            </td>
                                                            <td colspan="7" style="text-align: center;padding: 0;width: 50%;">
                                                                <h4 class="report_name" style="font-weight:bold;margin: 0;">{{ report_data.unit }}</h4>
                                                                <h5 class="report_name" style="font-weight:bold;margin: 0;">Shipment Cost Analysis Report</h5>
                                                            </td>
                                                            <td style="width: 22%;"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0 pl-40">
                                               <table class="table table-bordered table-sm w-100 custom-table" border="1">
                                                    <thead>
                                                        <tr style="text-align: center;" class="sticky-head">
                                                            <th colspan="9" style="background-color: #fff0cc;">Order Info</th>
                                                            <th colspan="23" style="background-color: #c7eed8;">Pre Costing Stage</th>
                                                            <th colspan="42" style="background-color: #B2EBF2;">Booking Stage</th>
                                                            <th colspan="25" style="background-color: #EDE7F6;">Final Stage (Post Costing)</th>
                                                        </tr>
                                                        <tr style="text-align: center;"  class="sticky-head2">
                                                            <th rowspan="3" style="background-color: white;">SL</th>
                                                            <th rowspan="3" style="background-color: white;">Unit</th>
                                                            <th rowspan="3" style="background-color: white;">Buyer</th>
                                                            <th rowspan="3" style="background-color: white;">Order No.</th>
                                                            <th rowspan="3" style="background-color: white;">Style</th>
                                                            <th rowspan="3" style="background-color: white;">File No.</th>
                                                            <th rowspan="3" style="background-color: white;">Contract No.</th>
                                                            <th rowspan="3" style="background-color: white;">Order Qty</th>
                                                            <th rowspan="3" style="background-color: white;">Order Value ($)</th>
                                                            <!--Start::Pre Costing-->
                                                            <th colspan="6" style="background-color: #DCEDC8;">Fabric Information</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Fabric Value ($)</th>
                                                            <th colspan="9" style="background-color: #FFE0B2;">Accessories Information</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Accessories Value ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total Value <br>Added Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Other Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Wash Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Stone <br>Attachment Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Material Cost ($)</th>
                                                            <th rowspan="3" style="background-color: white;">Total CM ($)</th>
                                                            <!--End::Pre Costing-->
                                                            <!--Start::PI Costing-->
                                                            <th colspan="12" style="background-color: #DCEDC8;">Fabric Information</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Fabric Value ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Fabric Actual Value ($)</th>
                                                            <th colspan="18" style="background-color: #FFE0B2;">Accessories Information</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Accessories Value ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Accessories Acutal Value ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total Value <br>Added Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Other Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Wash Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Stone <br>Attachment Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Material Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Actual <br>Material Cost ($)</th>
                                                            <th rowspan="3" style="background-color: white;">Total CM ($)</th>
                                                            <th rowspan="3" style="background-color: white;">Actual CM ($)</th>
                                                            <!--End::PI Costing-->
                                                            <!--Start::POST Costing-->
                                                            <th rowspan="3" style="background-color: white;">Ship Qty</th>
                                                            <th rowspan="3" style="background-color: white;">Ship Value</th>
                                                            <th colspan="6" style="background-color: #DCEDC8;">Fabric Information</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Fabric Value ($)</th>
                                                            <th colspan="9" style="background-color: #FFE0B2;">Accessories Information</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Accessories Value ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total Value <br>Added Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Other Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Wash Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Stone <br>Attachment Cost ($)</th>
                                                            <th rowspan="3"  style="background-color: white;">Total <br>Material Cost ($)</th>
                                                            <th rowspan="3" style="background-color: white;">Total CM ($)</th>
                                                            <!--End::POST Costing-->
                                                        </tr>
                                                        <tr style="text-align: center;"  class="sticky-head3">
                                                             <!--Start::Pre Costing-->
                                                            <th colspan="2">Fabric</th>
                                                            <th colspan="2">Pocketing</th>
                                                            <th colspan="2">Interlining</th>
                                                            <th colspan="2">Zipper</th>
                                                            <th colspan="2">Thread</th>
                                                            <th colspan="2">Button</th>
                                                            <th colspan="2">Label</th>
                                                            <th>Others</th>
                                                             <!--End::Pre Costing-->
                                                            <!--Start::PI Costing-->
                                                            <th colspan="4">Fabric</th>
                                                            <th colspan="4">Pocketing</th>
                                                            <th colspan="4">Interlining</th>
                                                            <th colspan="4">Zipper</th>
                                                            <th colspan="4">Thread</th>
                                                            <th colspan="4">Button</th>
                                                            <th colspan="4">Label</th>
                                                            <th>Others</th>
                                                            <th>Others Actual</th>
                                                            <!--End::PI Costing-->
                                                            <!--Start::POST Costing-->
                                                            <th colspan="2">Fabric</th>
                                                            <th colspan="2">Pocketing</th>
                                                            <th colspan="2">Interlining</th>
                                                            <th colspan="2">Zipper</th>
                                                            <th colspan="2">Thread</th>
                                                            <th colspan="2">Button</th>
                                                            <th colspan="2">Label</th>
                                                            <th>Others</th>
                                                            <!--End::POST Costing-->
                                                        </tr>
                                                        <tr style="text-align: center;"  class="sticky-head4">
                                                            <!--Start::Pre Costing-->
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Cone)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Value ($)</th>
                                                            <!--End::Pre Costing-->
                                                            <!--Start::PI Costing-->
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Cone)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Cone)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Value ($)</th>
                                                            <th>Value ($)</th>
                                                            <!--End::PI Costing-->
                                                            <!--Start::POST Costing-->
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Yds.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Cone)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Qty (Pcs.)</th>
                                                            <th>Value ($)</th>
                                                            <th>Value ($)</th>
                                                             <!--End::POST Costing-->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
              
                                                        <template v-if="report_data.orders.length">
                                                            <tr v-for="(order,i) in report_data.orders" :key="i">
                                                                <td class="text-center">{{ i+1 }}</td>
                                                                <td class="text-center">{{ unit_list[order.unit_id] }}</td>
                                                                <td class="text-center">{{ buyers[Number(order.buyer_id)].b_shortname }}</td>
                                                                <td class="text-center">
                                                                    <a class="text-primary" @click="costinView(order)">{{ order.order_code }}</a>
                                                                </td>
                                                                <td class="text-center">{{ order.stl_no }}</td>
                                                                <td class="text-center">{{ order.file_no }}</td>
                                                                <td class="text-center">{{ order.contract_no }}</td>
                                                                <td class="text-right">{{ numberFormat(order.order_qty) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.order_value,2) }}</td>
                                                                <!--Start::Precosting Fabrci & Accessories-->
                                                                <td class="text-right">{{ numberFormat(order.main_fabric_costing_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.main_fabric_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.pocketing_fabric_costing_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.pocketing_fabric_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.interlining_fabric_costing_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.interlining_fabric_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_fabric_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.zipper_acc_costing_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.zipper_acc_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.thread_acc_costing_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.thread_acc_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.button_acc_costing_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.button_acc_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.label_acc_costing_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.label_acc_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.others_acc_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_acc_costing_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.value_added_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.other_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_wash_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.stone_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_costing_value,2) }}</td>
                                                                <td class="text-right" :style="parseFloat(order.pre_costing_cm) < 0 ? 'color:red;font-weight:bold;' : ''">{{ numberFormat(order.pre_costing_cm,2) }}</td>
                                                                <!--End::Precosting Fabrci & Accessories-->
                                                                
                                                                <!--Start::PI Fabrci & Accessories-->
                                                                <td class="text-right">{{ numberFormat(order.main_fabric_pi_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.main_fabric_pi_value,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.main_fabric_actual_qty,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.main_fabric_actual_cost,2) }}</td>

                                                                <td class="text-right">{{ numberFormat(order.pocketing_fabric_pi_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.pocketing_fabric_pi_value,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.pocketing_fabric_actual_qty,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.pocketing_fabric_actual_cost,2) }}</td>

                                                                <td class="text-right">{{ numberFormat(order.interlining_fabric_pi_qty),2 }}</td>
                                                                <td class="text-right">{{ numberFormat(order.interlining_fabric_pi_value,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.interlining_fabric_actual_qty,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.interlining_fabric_actual_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_fabric_pi_value,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.total_fabric_actual_cost,2) }}</td>

                                                                <td class="text-right">{{ numberFormat(order.zipper_acc_pi_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.zipper_acc_pi_value,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.zipper_actual_qty,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.zipper_actual_cost,2) }}</td>

                                                                <td class="text-right">{{ numberFormat(order.thread_acc_pi_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.thread_acc_pi_value,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.thread_actual_qty,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.thread_actual_cost,2) }}</td>

                                                                <td class="text-right">{{ numberFormat(order.button_acc_pi_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.button_acc_pi_value,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.button_actual_qty,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.button_actual_cost,2) }}</td>

                                                                <td class="text-right">{{ numberFormat(order.label_acc_pi_qty,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.label_acc_pi_value,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.label_actual_qty,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.label_actual_cost,2) }}</td>

                                                                <td class="text-right">{{ numberFormat(order.others_acc_pi_value,2) }}</td>
                                                                <td class="text-right table-warning">{{ numberFormat(order.others_acc_actual_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_acc_pi_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_accessories_actual_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.value_added_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.other_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_wash_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.stone_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_pi_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.actual_material_cost,2) }}</td>

                                                                <td class="text-right"  :style="parseFloat(order.pi_cm) < 0 ? 'color:red;font-weight:bold;' : ''">{{ numberFormat(order.pi_cm,2) }}</td>
                                                                <!-- <td class="text-right">{{ numberFormat(order.actual_cost, 2, '.', ',') }}</td> -->
                                                                <td class="text-right">{{ numberFormat(order.actual_cm,2) }}</td>
                                                                <!--End::PI Fabrci & Accessories-->

                                                                <!--Start::POST Fabrci & Accessories-->
                                                                <td class="text-right">{{ numberFormat(order.shipped_qty) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.shipped_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.main_fabric_used_qty) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.main_fabric_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.pocketing_fabric_used_qty) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.pocketing_fabric_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.interlining_fabric_used_qty) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.interlining_fabric_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_fabric_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.zipper_acc_used_qty) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.zipper_acc_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.thread_acc_used_qty) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.thread_acc_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.button_acc_used_qty) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.button_acc_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.label_acc_used_qty) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.label_acc_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.others_acc_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_acc_used_value,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.post_value_added_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.post_other_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.post_total_wash_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.post_stone_cost,2) }}</td>
                                                                <td class="text-right">{{ numberFormat(order.total_used_value,2) }}</td>
                                                                <td class="text-right"  :style="parseFloat(order.post_cost_cm) < 0 ? 'color:red;font-weight:bold;' : ''">{{ numberFormat(order.post_cost_cm,2) }}</td>
                                                                <!--End::POST Fabrci & Accessories-->
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="sticky-footer">
                                                            <th colspan="7" class="text-right">Total</th>

                                                            <!-- Order Qty -->
                                                            <th class="text-right">{{ numberFormat(totals.order_qty,2) }}</th>

                                                            <!-- Order Value ($) -->
                                                            <th class="text-right">{{ numberFormat(totals.order_value,2) }}</th>

                                                            <!-- Pre Costing: Fabric -->
                                                            <th class="text-right">{{ numberFormat(totals.main_fabric_costing_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.main_fabric_costing_value,2) }}</th>

                                                            <!-- Pocketing -->
                                                            <th class="text-right">{{ numberFormat(totals.pocketing_fabric_costing_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.pocketing_fabric_costing_value,2) }}</th>

                                                            <!-- Interlining -->
                                                            <th class="text-right">{{ numberFormat(totals.interlining_fabric_costing_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.interlining_fabric_costing_value,2) }}</th>

                                                            <!-- Total Fabric Costing Value -->
                                                            <th class="text-right">{{ numberFormat(totals.total_fabric_costing_value,2) }}</th>

                                                            <!-- Pre Costing: Accessories -->
                                                            <th class="text-right">{{ numberFormat(totals.zipper_acc_costing_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.zipper_acc_costing_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.thread_acc_costing_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.thread_acc_costing_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.button_acc_costing_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.button_acc_costing_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.label_acc_costing_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.label_acc_costing_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.others_acc_costing_value,2) }}</th>

                                                            <!-- Total Accessories Costing Value -->
                                                            <th class="text-right">{{ numberFormat(totals.total_acc_costing_value,2) }}</th>

                                                            <!-- Value added & wash & total costing -->
                                                            <th class="text-right">{{ numberFormat(totals.value_added_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.other_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.total_wash_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.stone_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.total_costing_value,2) }}</th>

                                                            <!-- pre_costing_cm (leave blank per "total only" choice) -->
                                                            <th class="text-right">{{ numberFormat(totals.pre_costing_cm,2) }}</th>

                                                            <!-- Pre Costing PI (fabric PI) -->
                                                            <th class="text-right">{{ numberFormat(totals.main_fabric_pi_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.main_fabric_pi_value,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.main_fabric_actual_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.main_fabric_actual_cost,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.pocketing_fabric_pi_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.pocketing_fabric_pi_value,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.pocketing_fabric_actual_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.pocketing_fabric_actual_cost,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.interlining_fabric_pi_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.interlining_fabric_pi_value,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.interlining_fabric_actual_qty) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.interlining_fabric_actual_cost,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.total_fabric_pi_value,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.total_fabric_actual_cost,2) }}</th>

                                                            <!-- PI Accessories -->
                                                            <th class="text-right">{{ numberFormat(totals.zipper_acc_pi_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.zipper_acc_pi_value,2) }}</th>
                                                             <td class="text-right">{{ numberFormat(totals.zipper_actual_qty,2) }}</td>
                                                            <td class="text-right">{{ numberFormat(totals.zipper_actual_cost,2) }}</td>

                                                            <th class="text-right">{{ numberFormat(totals.thread_acc_pi_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.thread_acc_pi_value,2) }}</th>
                                                            <td class="text-right">{{ numberFormat(totals.thread_actual_qty,2) }}</td>
                                                            <td class="text-right">{{ numberFormat(totals.thread_actual_cost,2) }}</td>

                                                            <th class="text-right">{{ numberFormat(totals.button_acc_pi_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.button_acc_pi_value,2) }}</th>
                                                            <td class="text-right">{{ numberFormat(totals.button_actual_qty,2) }}</td>
                                                            <td class="text-right">{{ numberFormat(totals.button_actual_cost,2) }}</td>

                                                            <th class="text-right">{{ numberFormat(totals.label_acc_pi_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.label_acc_pi_value,2) }}</th>
                                                            <td class="text-right">{{ numberFormat(totals.label_actual_qty,2) }}</td>
                                                            <td class="text-right">{{ numberFormat(totals.label_actual_cost,2) }}</td>

                                                            <th class="text-right">{{ numberFormat(totals.others_acc_pi_value,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.others_acc_actual_cost,2) }}</th>

                                                            <!-- Total Accessories PI Value -->
                                                            <th class="text-right">{{ numberFormat(totals.total_acc_pi_value,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.total_accessories_actual_cost,2) }}</th>

                                                            <!-- value_added_cost & wash & total PI -->
                                                            <th class="text-right">{{ numberFormat(totals.value_added_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.other_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.total_wash_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.stone_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.total_pi_value,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.actual_material_cost,2) }}</th>

                                                            <!-- pi_cm (leave blank) -->
                                                            <th class="text-right">{{ numberFormat(totals.pi_cm,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.actual_cm,2) }}</th>


                                                            <!-- Shipped -->
                                                            <th class="text-right">{{ numberFormat(totals.shipped_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.shipped_value,2) }}</th>

                                                            <!-- Used Fabric -->
                                                            <th class="text-right">{{ numberFormat(totals.main_fabric_used_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.main_fabric_used_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.pocketing_fabric_used_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.pocketing_fabric_used_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.interlining_fabric_used_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.interlining_fabric_used_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.total_fabric_used_value,2) }}</th>

                                                            <!-- Used Accessories -->
                                                            <th class="text-right">{{ numberFormat(totals.zipper_acc_used_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.zipper_acc_used_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.thread_acc_used_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.thread_acc_used_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.button_acc_used_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.button_acc_used_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.label_acc_used_qty,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.label_acc_used_value,2) }}</th>

                                                            <th class="text-right">{{ numberFormat(totals.others_acc_used_value,2) }}</th>

                                                            <!-- Total Accessories Used Value -->
                                                            <th class="text-right">{{ numberFormat(totals.total_acc_used_value,2) }}</th>

                                                            <!-- totals for value added, wash and total used -->
                                                            <th class="text-right">{{ numberFormat(totals.post_value_added_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.post_other_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.post_total_wash_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.post_stone_cost,2) }}</th>
                                                            <th class="text-right">{{ numberFormat(totals.total_used_value,2) }}</th>

                                                            <!-- post_cost_cm (leave blank) -->
                                                             <th class="text-right">{{ numberFormat(totals.post_cost_cm,2) }}</th>
                                                        </tr>
                                                        </tfoot>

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
        <OrderCostingViewModal v-if="orderCostingModal" :order_data="order_data" @hideModal="orderCostingModal = false" />
    </div>
</template>

<script>
import { template } from 'lodash';
import moment from 'moment';
import OrderCostingViewModal from "../Merch/order_costing/View";
export default {
    name: 'ShipmentCostAnalysisReport',
    data() {
        return {
            loader:false,
            report_data:{},
            fields:{
                unit_id:null,
                buyer_id:null,
                stl_id:null,
                order_id:null,
                month:null,
                date_type:null,
                from_shipment_date:null,
                to_shipment_date:null,
                from_production_date:null,
                to_production_date:null,
            },
            style_list:[],
            order_list:[],
            order_data:{},
            orderCostingModal: false,
            totalFields: [
                "order_qty",
                "order_value",
                //Pre Costing
                "main_fabric_costing_qty",
                "main_fabric_costing_value",
                "pocketing_fabric_costing_qty",
                "pocketing_fabric_costing_value",
                "interlining_fabric_costing_qty",
                "interlining_fabric_costing_value",
                "total_fabric_costing_value",

                "zipper_acc_costing_qty",
                "zipper_acc_costing_value",
                "thread_acc_costing_qty",
                "thread_acc_costing_value",
                "button_acc_costing_qty",
                "button_acc_costing_value",
                "label_acc_costing_qty",
                "label_acc_costing_value",
                "others_acc_costing_value",
                "total_acc_costing_value",
                "value_added_cost",
                "other_cost",
                "total_wash_cost",
                "stone_cost",
                "total_costing_value",
                "pre_costing_cm",

                //PI Costing
                "main_fabric_pi_qty",
                "main_fabric_pi_value",
                "main_fabric_actual_qty",
                "main_fabric_actual_cost",
                "pocketing_fabric_pi_qty",
                "pocketing_fabric_pi_value",
                "pocketing_fabric_actual_qty",
                "pocketing_fabric_actual_cost",
                "interlining_fabric_pi_qty",
                "interlining_fabric_pi_value",
                "interlining_fabric_actual_qty",
                "interlining_fabric_actual_cost",
                "total_fabric_pi_value",
                "total_fabric_actual_cost",

                "zipper_acc_pi_qty",
                "zipper_acc_pi_value",
                "zipper_actual_qty",
                "zipper_actual_cost",
                "thread_acc_pi_qty",
                "thread_acc_pi_value",
                "thread_actual_qty",
                "thread_actual_cost",
                "button_acc_pi_qty",
                "button_acc_pi_value",
                "button_actual_qty",
                "button_actual_cost",
                "label_acc_pi_qty",
                "label_acc_pi_value",
                "label_actual_qty",
                "label_actual_cost",
                "others_acc_pi_value",
                "others_acc_actual_cost",
                "total_acc_pi_value",
                "total_accessories_actual_cost",
                "total_pi_value",
                "actual_material_cost",
                "pi_cm",
                'actual_cost',
                'actual_cm',

                //POST Costing
                "shipped_qty",
                "shipped_value",

                "main_fabric_used_qty",
                "main_fabric_used_value",
                "pocketing_fabric_used_qty",
                "pocketing_fabric_used_value",
                "interlining_fabric_used_qty",
                "interlining_fabric_used_value",
                "total_fabric_used_value",

                "zipper_acc_used_qty",
                "zipper_acc_used_value",
                "thread_acc_used_qty",
                "thread_acc_used_value",
                "button_acc_used_qty",
                "button_acc_used_value",
                "label_acc_used_qty",
                "label_acc_used_value",
                "others_acc_used_value",
                "total_acc_used_value",
                "post_value_added_cost",
                "post_other_cost",
                "post_total_wash_cost",
                "post_stone_cost",
                "total_used_value",
                "post_cost_cm"
            ]
        };
    },
    components:{
        OrderCostingViewModal
    },
    props: ['units','default_unit','buyers'],
    mounted() {
      this.refreshTable();
    },
    computed:{
        unit_list()
        {
            const arr = [ ...this.units ];
            return arr.reduce((acc, item) => {
                acc[item.hr_unit_id] = item.hr_unit_short_name;
                return acc;
            }, {});

        },
        totals() {
            let t = {};

            this.totalFields.forEach(field => {
                t[field] = this.report_data.orders.reduce((sum, row) => {
                    let v = Number(row[field]);
                    return sum + (isNaN(v) ? 0 : v);
                }, 0);
            });

            return t;
        }
    },
    methods: {
        refreshTable()
        {
            this.fields = {
                unit_id:null,
                buyer_id:null,
                stl_id:null,
                order_id:null,
                month:null,
                date_type:'shipment',
                from_date:null,
                to_date:null,
            };
            this.report_data        = {};
            this.style_list         = [];
            this.order_list         = [];
            this.fields.unit_id     = this.default_unit;
            this.fields.from_date   = moment().subtract(1, 'months').startOf('month').format('YYYY-MM-DD');
            this.fields.to_date     = moment().subtract(1, 'months').endOf('month').format('YYYY-MM-DD');
            // this.fields.month       = moment().format('YYYY-MM');
        },

        async getData() {
            if(!this.fields.unit_id)
            {
                $.notify('Please select unit!','error');
                return;
            }
            if(!this.fields.from_date)
            {
                $.notify('Please select from date!','error');
                return;
            }
            if(!this.fields.to_date)
            {
                $.notify('Please select to date!','error');
                return;
            }
            
            this.loader = true;
            this.report_data = {};
            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );
            await axios
                .get('/shipment-cost-analysis-report-data', {params:this.fields})
                .then((res) => {
                    this.report_data = res.data;
                    this.loader = false;
                })
                .catch((err) => {
                    this.loader = false;
                    console.log(err);
                });

        },
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
        },
         numberFormat(value,decimal=0)
        {
            return new Intl.NumberFormat('en-IN', {minimumFractionDigits: decimal}).format(value);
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
            a.download = "Shipment-Cost-Analysis-Report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },

        onStyleSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.style_list = [];
                    axios.get(`/production/ind-style-list?search_text=${search}`)
                        .then((response) => {
                            this.style_list = response.data;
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
        costinView(order) {
            this.order_data = order;
            this.orderCostingModal = true;
        }
    },

};
</script>

<style scoped>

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
    white-space: nowrap !important;
}
.sticky-head
{
    position: sticky;
    top: 0;
    z-index: 999;
    color: black;
}
.sticky-head2
{
    position: sticky;
    top: 30px;
    z-index: 999;
    color: black;
}
.sticky-head3
{
    position: sticky;
    top: 60px;
    z-index: 999;
    color: black;
    background-color: #fff;
}
.sticky-head4
{
    position: sticky;
    top: 90px;
    z-index: 999;
    color: black;
    background-color: #fff;
}
.sticky-footer
{
    position: sticky;
    bottom: 0;
    z-index: 999;
    color: black;
    background-color: #fff;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
</style>

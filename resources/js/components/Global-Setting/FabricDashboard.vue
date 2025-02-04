<template>
    <div class="container-fluid px-0">
        <div class="panel panel-info">
            <div class="panel-head">
                <div class="form-group d-flex py-2 mb-0 pl-3" style="border-bottom: 1px solid #dee2e6;">
                    <div class="form-check" v-for="(unit,i) in attributes.units" :key="i">
                        <input class="form-check-input" type="radio" name="exampleRadios" :id="`unit_${i}`" v-model="fields.unit_id" :value="i" @change="fetchAll()">
                        <label class="form-check-label mr-3" :for="`unit_${i}`"><b>{{ unit }}</b></label>
                    </div>
                </div>
            </div>
            <div class="panel-body px-0 pt-0">
                <div class="d-flex flex-wrap justify-content-start">
                    <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
                        <div class="card-header bg-primary">
                            <div class="row">
                                <div class="col-md-12 py-2">
                                    <h6 class="m-0 font-weight-bold text-white">Fabric Stock Summary</h6>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table fabric-dashboard-table-responsive table-borderless table-sm" style="width: 100%;">
                                <tbody>
                                    <template v-if="storeStockLoader">
                                        <tr><td colspan="3" class="text-center text-primary"><i class="fa fa-spinner fa-spin fa-2x"></i></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr class="text-center">
                                            <td  style="cursor: pointer;">
                                                <a :href="`/store_inventory/gate-in-to-inventory?unit=${fields.unit_id}&category=1`" target="_blank" style="text-decoration: none;">
                                                    <b class="text-success">
                                                        <i class="fa fa-cube fa-2x" aria-hidden="true"></i>
                                                        <br/>
                                                        {{ numberFormat(stock_summary_data.inventory_qty) }}
                                                    </b>
                                                </a>
                                            </td>
                                            <td  style="cursor: pointer;">
                                                <a :href="`/store_inventory/gate-in-to-inventory?unit=${fields.unit_id}&category=1`" target="_blank" style="text-decoration: none;">
                                                    <b style="color: #ce8603;">
                                                        <i class="fa fa-th-large fa-2x" aria-hidden="true"></i>
                                                        <br/>
                                                        {{ numberFormat(stock_summary_data.stock_qty) }}
                                                    </b>
                                                </a>
                                            </td>
                                            <td  style="cursor: pointer;">
                                                <a :href="`/store_inventory/gate-in-to-inventory?unit=${fields.unit_id}&category=1`" target="_blank" style="text-decoration: none;">
                                                    <b class="text-primary">
                                                        <i class="fa fa-archive fa-2x" aria-hidden="true"></i>
                                                        <br/>
                                                        {{ numberFormat(stock_summary_data.leftover) }}
                                                    </b>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr class="text-center">
                                            <td><b class="text-success">Total Inventory (Yds)</b></td>
                                            <td><b style="color: #ce8603;">Total Stock (Yds)</b></td>

                                            <td><b class="text-primary">Total Leftover (Yds)</b></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
                        <div class="card-header bg-primary">
                            <div class="d-flex justify-content-between align-items-center p-0 m-0">
                                <div class="col-md-6 m-0 p-0">
                                    <h6 class="m-0 font-weight-bold text-white">Fabric Issue & Receive Summary</h6>
                                </div>
                                <div class="col-md-6 m-0 p-0">
                                    <input type="month" class="form-control bg-white float-right" style="width: 150px;height: 25px;" id="cut_start_month" @change="storeSummaryData" v-model="fields.summary_month">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table fabric-dashboard-table-responsive table-borderless table-sm" style="width: 100%;">
                                <tbody>
                                    <template v-if="storeSummaryLoader">
                                        <tr><td colspan="3" class="text-center text-primary"><i class="fa fa-spinner fa-spin fa-2x"></i></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr class="text-center">
                                            <td style="cursor: pointer;" @click="detailsModalData('store_summary_details','receive_data')">
                                                <b class="text-success">
                                                    <i class="fa fa-cubes fa-2x" aria-hidden="true"></i>
                                                    <br/>
                                                    {{ numberFormat(summary_data.total_receive_qty) }}
                                                </b>
                                            </td>
                                            <td  style="cursor: pointer;" @click="detailsModalData('store_summary_details','issue_data')">
                                                <b style="color: #ce8603;">
                                                    <i class="fa fa-file-text-o fa-2x" aria-hidden="true"></i>
                                                    <br/>
                                                    {{ numberFormat(summary_data.total_issue_qty) }}
                                                </b>
                                            </td>

                                            <td  style="cursor: pointer;" @click="detailsModalData('store_summary_details','return_data')">
                                                <b class="text-primary">
                                                    <i class="fa fa-retweet fa-2x" aria-hidden="true"></i>
                                                    <br/>
                                                    {{ numberFormat(summary_data.total_return_qty) }}
                                                </b>
                                            </td>
                                        </tr>
                                        <tr class="text-center">
                                            <td><b class="text-success">Total Receive (Yds)</b></td>
                                            <td><b style="color: #ce8603;">Total Issue (Yds)</b></td>
                                            <td><b class="text-primary">Total Return (Yds)</b></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
                        <div class="card-header bg-primary">
                            <div class="d-flex justify-content-between align-items-center p-0 m-0">
                                <div class="col-md-6 p-0 m-0">
                                    <h6 class="m-0 font-weight-bold text-white">No Of Cutting Start</h6>
                                </div>
                                <div class="col-md-6 p-0 m-0">
                                    <input type="month" class="form-control bg-white float-right" style="width: 150px;height: 25px;" id="cut_start_month" @change="cutStartData()" v-model="fields.cut_start_month">
                                </div>
                            </div>

                        </div>
                        <div class="card-body">
                            <table class="table fabric-dashboard-table-responsive table-bordered table-sm" style="width: 100%;">
                                <thead>
                                    <tr class="text-center">
                                        <th>Order</th>
                                        <th>Qty</th>
                                        <th>Fabric Required (Yds)</th>
                                        <th>Fabric Requisition (Yds)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="cutStartLoader">
                                        <tr><td colspan="4" class="text-center text-primary"><i class="fa fa-spinner fa-spin fa-2x"></i></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr class="text-center"  @click="detailsModalData('cut_start_details')" style="cursor: pointer;">
                                            <td>{{ cut_start_data.total_order }}</td>
                                            <td>{{ cut_start_data.total_order_qty }}</td>
                                            <td>{{ cut_start_data.total_required_qty }}</td>
                                            <td>{{ cut_start_data.total_issue_qty }}</td>
                                        </tr>
                                    </template>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card border flex-grow-1 m-2" style="max-width: 465px;">

                        <div class="card-header bg-primary">
                            <div class="d-flex justify-content-between align-items-center p-0 m-0">
                                <div class="col-md-6 p-0 m-0">
                                    <h6 class="m-0 font-weight-bold text-white">No Of Cutting Complete</h6>
                                </div>
                                <div class="col-md-6 p-0 m-0">
                                    <input type="month" class="form-control bg-white float-right" style="width: 150px;height: 25px;" id="cut_start_month" @change="cutCompleteData()" v-model="fields.cut_complete_month">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table fabric-dashboard-table-responsive table-bordered table-sm" style="width: 100%;">
                                <thead>
                                    <tr class="text-center">
                                        <th>Order</th>
                                        <th>Qty</th>
                                        <th>Fabric Used (Yds)</th>
                                        <th>Fabric Short (Yds)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="cutCompleteLoader">
                                        <tr><td colspan="4" class="text-center text-primary"><i class="fa fa-spinner fa-spin fa-2x"></i></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr class="text-center"  @click="detailsModalData('cut_complete_details')" style="cursor: pointer;">
                                            <td>{{ cut_complete_data.total_order }}</td>
                                            <td>{{ cut_complete_data.total_order_qty }}</td>
                                            <td>{{ cut_complete_data.total_used_qty }}</td>
                                            <td>{{ cut_complete_data.total_short_qty }}</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 px-0">
                    <div class="card border flex-grow-1 m-2" style="min-width: 300px;">
                        <div class="card-header bg-primary">
                            <div class="d-flex justify-content-between align-items-center p-0 m-0">
                                <div class="col-md-6 p-0 m-0">
                                    <h6 class="m-0 font-weight-bold text-white">Cutting Summary</h6>
                                </div>
                                <div class="col-md-6 p-0 m-0">
                                    <input type="month" class="form-control bg-white float-right" style="width: 150px;height: 25px;" id="cut_start_month" @change="cutSummaryData" v-model="fields.cut_summary_month">
                                </div>
                            </div>
                        </div>
                        <div class="card-body px-0">
                            <div class="row px-3">
                                <template v-if="cutSummaryLoader">
                                    <div class="col-md-12 text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i></div>
                                </template>
                                <template v-else>
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter info">
                                            <i class="fa fa-scissors"></i>
                                            <span class="count-numbers">{{ numberFormat(cut_summary_data?.total_cutting_plan,0) }} Pcs</span>
                                            <span class="count-name">Cutting Plan</span>
                                        </div>
                                    </div>

                                    <div class="col-md-2 py-2">
                                        <div class="card-counter success">
                                            <i class="fa fa-arrow-circle-down"></i>
                                            <span class="count-numbers">{{ numberFormat(cut_summary_data?.total_cutting_achieve,0) }} Pcs</span>
                                            <span class="count-name">Cutting Achieve</span>
                                        </div>
                                    </div>

                                    <div class="col-md-2 py-2">
                                        <div class="card-counter danger">
                                            <i class="fa fa-arrow-circle-up"></i>
                                            <span class="count-numbers">{{ numberFormat(cut_summary_data?.total_cutting_incomplete,0) }} Pcs</span>
                                            <span class="count-name">Cutting Incomplete</span>
                                        </div>
                                    </div>

                                    <div class="col-md-2 py-2">
                                        <div class="card-counter dark-blue">
                                            <i class="fa fa-check-square-o"></i>
                                            <span class="count-numbers">{{ numberFormat(cut_summary_data?.booking_required_qty,0) }} Yrd</span>
                                            <span class="count-name">Fabric Required<br><small style="font-size: 11.5px !important;">As per bulk cons Cutting Achieve</small></span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter orange">
                                            <i class="fa fa-check-square-o"></i>
                                            <span class="count-numbers">{{ numberFormat(cut_summary_data?.bulk_required_qty,0) }} Yrd</span>
                                            <span class="count-name">Fabric Issue</span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter deep-purple">
                                            <i class="fa fa-check-square-o"></i>
                                            <span class="count-numbers">{{ numberFormat(cut_summary_data?.total_issue_qty,0) }} Yrd</span>
                                            <span class="count-name">ERP Issue</span>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-2 py-2">
                                        <div class="card-counter grey">
                                            <i class="fa fa-arrow-circle-down"></i>
                                            <span class="count-numbers">{{ numberFormat(cut_summary_data?.cutting_achieve,0) }} Pcs</span>
                                            <span class="count-name">Total Cutting Achieve</span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter chocolate">
                                            <i class="fa fa-check-square-o"></i>
                                            <span class="count-numbers">{{ numberFormat(cut_summary_data?.cutting_issue,0) }} Yrd</span>
                                            <span class="count-name">Total Fabric Issue</span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter lime">
                                            <i class="fa fa-th-large"></i>
                                            <span class="count-numbers">{{ numberFormat(cut_summary_data?.cutting_fabric_consumed,0) }} Yrd</span>
                                            <span class="count-name">Total Fabric Consumed</span>
                                        </div>
                                    </div> -->
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter dark-green">
                                            <i class="fa fa-th-large"></i>
                                            <span class="count-numbers">{{  numberFormat(cut_summary_data?.total_used_qty,0) }} Yrd</span>
                                            <span class="count-name">Fabric Consumed</span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter grey">
                                            <i class="fa fa-th-large"></i>
                                            <span class="count-numbers">{{  parseFloat(cut_summary_data.total_issue_qty||0) - parseFloat(cut_summary_data.total_used_qty||0) < 0 ? numberFormat(Math.abs(parseFloat(cut_summary_data.total_issue_qty||0) - parseFloat(cut_summary_data.total_used_qty||0)),0) : 0 }} Yrd</span>
                                            <span class="count-name">Outside Consumed</span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter chery">
                                            <i class="fa fa-code-fork"></i>
                                            <span class="count-numbers">{{  (parseFloat(cut_summary_data?.total_used_qty||0) - parseFloat(cut_summary_data?.bulk_required_qty||0)) > 0 ? numberFormat((parseFloat(cut_summary_data?.total_used_qty||0) - parseFloat(cut_summary_data?.bulk_required_qty||0)),0) : 0 }} Yrd</span>
                                            <span class="count-name">Fabric Overuse</span>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-2 py-2">
                                        <div class="card-counter dark-yellow">
                                            <i class="fa fa-percent"></i>
                                            <span class="count-numbers">0%</span>
                                            <span class="count-name">Marker Avg Effeciency</span>
                                        </div>
                                    </div> -->
                                    <!-- <div class="col-md-2 py-2">
                                        <div class="card-counter grey">
                                            <i class="fa fa-percent"></i>
                                            <span class="count-numbers">0%</span>
                                            <span class="count-name">Cutting DHU</span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter chocolate">
                                            <i class="fa fa-percent"></i>
                                            <span class="count-numbers">{{ cut_summary_data?.cutting_wastage_pct }}%</span>
                                            <span class="count-name">Cutting Wastage</span>
                                        </div>
                                    </div>
                                    <div class="col-md-2 py-2">
                                        <div class="card-counter lime">
                                            <i class="fa fa-percent"></i>
                                            <span class="count-numbers">{{ cut_summary_data?.access_short_cutting_pct }}%</span>
                                            <span class="count-name">Access/Short Cutting</span>
                                        </div>
                                    </div> -->
                                    <div class="col-md-2 py-2"></div>
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-5 border mx-2">
                                                <div ref="cuttingBarChart" style="width: 100%; height: 350px;"></div>
                                            </div>
                                            <div class="col-md-6 border mx-2">
                                                <div ref="fabricBarChart" style="width: 100%; height: 350px;"></div>
                                            </div>
                                        </div>
                                        <!-- <div class="border mx-2">
                                            <div ref="percentagePieChart" style="width: 100%; height: 350px;"></div>
                                        </div> -->
                                    </div>
                                </template>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Start:: Details Modal-->
        <div v-if="detailsModal" role="dialog" aria-labelledby="right_modal_item" id="right_modal_item"
            class="modal fade right show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-6 d-flex py-0">
                            <a class="view prev_btn-job" @click="detailsModal = false" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back to List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right" style="text-transform: capitalize;">{{modal_title.replace(/_/g, ' ')}}</h5>

                        </div>
                        <div class="col-md-6 text-right py-0">
                            <button type="button" class="btn btn-sm btn-success hidden-print pull-right"
                                @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Excel"
                                data-original-title="Excel Download">
                                <i class="fa fa-file-excel-o"></i>
                            </button>
                        </div>
                    </div>
                    <div class="modal-body p-3">
                        <div id="report-section-fixed" style="height: 85vh;overflow: scroll;width: 100% Im !important;">
                            <template v-if="modal_title === 'store_summary_details'">
                                <template v-if="type === 'receive_data'">
                                    <table class="table fabric-dashboard-table-responsive table-striped table-sm table-bordered w-100 custom-modal-table mb-0 w-100 erp-received" border="1">
                                        <thead class="bg-primary">
                                            <tr class="text-center">
                                                <th>SL</th>
                                                <th>Receive Date</th>
                                                <th>Supplier</th>
                                                <th>Buyer</th>
                                                <th>Invoice/Challan</th>
                                                <th>Style</th>
                                                <th>PO/PI</th>
                                                <th>LC Number</th>
                                                <th>Season</th>
                                                <th>Order</th>
                                                <th>Garments Qty</th>
                                                <th>PCD</th>
                                                <th>DCD</th>
                                                <th>Booking Consumption</th>
                                                <th>Booking Qty</th>
                                                <th>File No</th>
                                                <th>GRN No</th>
                                                <th>Item</th>
                                                <th>Description</th>
                                                <th>Color</th>
                                                <th>Fabric Article</th>
                                                <th>Roll</th>
                                                <th>PKG</th>
                                                <th>UOM</th>
                                                <th>Receive Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="detailsData.length === 0">
                                                <tr><td colspan="25" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                            </template>
                                            <template v-else>
                                                <tr class="sticky-head2 bg-white">
                                                    <td colspan="24" class="text-right"><b>Total:</b></td>
                                                    <td class="text-right"><b>{{ detailsData.reduce((total,{receive_qty}) => parseInt(total) + parseInt(receive_qty||0),0) }}</b></td>
                                                    <td></td>
                                                </tr>
                                                <tr v-for="(item,i) in detailsData" :key="i">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">{{ item.receive_date }}</td>
                                                    <td class="text-center">{{ item.supplier }}</td>
                                                    <td class="text-center">{{ item.buyer }}</td>
                                                    <td class="text-center">{{ item.challan_no }}</td>
                                                    <td class="text-center">{{ item.stl_no }}</td>
                                                    <td class="text-center">{{ item.pi_no }}</td>
                                                    <td class="text-center">{{ item.lc_number }}</td>
                                                    <td class="text-center">{{ item.se_id }}</td>
                                                    <td class="text-center">{{ item.order_code }}</td>
                                                    <td class="text-center">{{ item.order_qty }}</td>
                                                    <td class="text-center">{{ item.pcd }}</td>
                                                    <td class="text-center">{{ item.order_delivery_date }}</td>
                                                    <td class="text-center">{{ item.consumption }}</td>
                                                    <td class="text-center">{{ item.pi_qty }}</td>
                                                    <td class="text-center">{{ item.file_no }}</td>
                                                    <td class="text-center">{{ item.gate_in_code }}</td>
                                                    <td class="text-center">{{ item.item_name }}</td>
                                                    <td class="text-center"></td>
                                                    <td class="text-center">{{ item.color }}</td>
                                                    <td class="text-center">{{ item.art_name }}</td>
                                                    <td class="text-center">{{  item.roll  }}</td>
                                                    <td class="text-center">{{  item.package  }}</td>
                                                    <td class="text-center">{{  item.uom  }}</td>
                                                    <td class="text-center">{{  item.receive_qty  }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </template>
                                <template v-else>
                                    <table class="table fabric-dashboard-table-responsive table-striped table-sm table-bordered w-100 custom-modal-table mb-0 w-100" border="1">
                                        <thead>
                                            <tr class="sticky-head">
                                                <th class="text-center bg-primary text-white">SL</th>
                                                <th class="text-center bg-primary text-white">Unit</th>
                                                <th class="text-center bg-primary text-white">Buyer</th>
                                                <th class="text-center bg-primary text-white" v-if="type === 'receive_data'">Consignment/PI</th>
                                                <th class="text-center bg-primary text-white">Style</th>
                                                <th class="text-center bg-primary text-white" v-if="type !== 'receive_data'">Order</th>
                                                <th class="text-center bg-primary text-white" v-if="type !== 'receive_data'">Order Qty</th>
                                                <th class="text-center bg-primary text-white" v-if="type !== 'receive_data'">Delivery Date</th>
                                                <th class="text-center bg-primary text-white" v-if="type !== 'receive_data'">Color</th>
                                                <th class="text-center bg-primary text-white" v-if="type === 'issue_data'">Consumption</th>
                                                <th class="text-center bg-primary text-white">Qty (Yds)</th>
                                                <th class="text-center bg-primary text-white" style="white-space: nowrap;" v-if="type === 'issue_data'">Issue Date</th>
                                                <th class="text-center bg-primary text-white" style="white-space: nowrap;" v-else-if="type === 'receive_data'">Receive Date</th>
                                                <th class="text-center bg-primary text-white" style="white-space: nowrap;" v-else-if="type === 'return_data'">Return Date</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <tr class="sticky-head2 bg-white">
                                                <td :colspan="type === 'receive_data' ? 5 : (type === 'issue_data' ? 9 : 8)" class="text-right"><b>Total:</b></td>
                                                <td class="text-right"><b>{{ detailsData.reduce((total,{qty}) => parseInt(total) + parseInt(qty||0),0) }}</b></td>
                                                <td></td>
                                            </tr>
                                            <tr v-for="(item, i) in detailsData" :key="i">
                                                <td class="text-center">{{ i + 1 }}</td>
                                                <td class="text-center">{{ attributes.units[item.unit_id] }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ attributes.buyers[item.b_id] }}</td>
                                                <td class="text-center" v-if="type === 'receive_data'" v-html="item.reference_no ? addNewLine(item.reference_no) : null"></td>
                                                <td class="text-center" style="text-wrap: balance;" v-html="item.stl_no ? addNewLine(item.stl_no) : null"></td>
                                                <td class="text-center" v-if="type !== 'receive_data'">{{ item.order_code || '-'   }}</td>
                                                <td class="text-center" v-if="type !== 'receive_data'">{{ item.order_qty || '-'   }}</td>
                                                <td class="text-center" style="white-space: nowrap;" v-if="type !== 'receive_data'">{{ item.order_delivery_date || '-'   }}</td>
                                                <td class="text-center" style="white-space: nowrap;" v-if="type !== 'receive_data'">{{ item.clr_name || '-' }}</td>
                                                <td class="text-center" v-if="type === 'issue_data'">{{ item.approved_consumption }}</td>
                                                <td class="text-right">{{ Math.round(item.qty) }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ item.date }}</td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </template>
                            </template>
                            <template v-else-if="modal_title === 'cut_start_details'">
                                <table class="table fabric-dashboard-table-responsive table-striped table-sm table-bordered w-100 custom-modal-table mb-0 w-100" border="1">
                                    <thead>
                                        <tr class="sticky-head">
                                            <th class="text-center bg-primary text-white">SL</th>
                                            <th class="text-center bg-primary text-white">Unit</th>
                                            <th class="text-center bg-primary text-white">Buyer</th>
                                            <th class="text-center bg-primary text-white">Style</th>
                                            <th class="text-center bg-primary text-white">Order</th>
                                            <th class="text-center bg-primary text-white">Order Qty</th>
                                            <th class="text-center bg-primary text-white">Delivery Date</th>
                                            <th class="text-center bg-primary text-white">Color</th>
                                            <th class="text-center bg-primary text-white">Color Qty</th>
                                            <th class="text-center bg-primary text-white">Bulk Cons.</th>
                                            <th class="text-center bg-primary text-white">Required Qty (Yds)</th>
                                            <th class="text-center bg-primary text-white">Issue Cons.</th>
                                            <th class="text-center bg-primary text-white">Req. Qty (Yds)</th>
                                            <th class="text-center bg-primary text-white">Issue Qty (Yds)</th>
                                            <th class="text-center bg-primary text-white">Requisition Date</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr class="sticky-head2 bg-white">
                                            <td colspan="8" class="text-right"><b>Total:</b></td>
                                            <td class="text-right"><b>{{ detailsData.total_order_qty }}</b></td>
                                            <td></td>
                                            <td class="text-right"><b>{{ detailsData.total_required_qty }}</b></td>
                                            <td></td>
                                            <td class="text-right"><b>{{ detailsData.total_requisition_qty }}</b></td>
                                            <td class="text-right"><b>{{ detailsData.total_issue_qty }}</b></td>
                                            <td></td>
                                        </tr>
                                        <tr v-for="(item, i) in detailsData.requisition_data" :key="i">
                                            <td class="text-center">{{ i + 1 }}</td>
                                            <td class="text-center">{{ attributes.units[item.unit_id] }}</td>
                                            <td class="text-center">{{ attributes.buyers[item.b_id] }}</td>
                                            <td class="text-center">{{ item.stl_no || '-' }}</td>
                                            <td class="text-center">{{ item.order_code || '-'   }}</td>
                                            <td class="text-center">{{ item.order_qty || '-'   }}</td>
                                            <td class="text-center">{{ item.order_delivery_date || '-'   }}</td>
                                            <td class="text-center">{{ item.clr_name || '-' }}</td>
                                            <td class="text-right">{{ item.clr_qty }}</td>
                                            <td class="text-center">{{ item.bulk_consumption }}</td>
                                            <td class="text-right">{{ item.required_qty }}</td>
                                            <td class="text-center">{{ item.req_consumption }}</td>
                                            <td class="text-right">{{ item.qty }}</td>
                                            <td class="text-right">{{ item.issue_qty }}</td>
                                            <td class="text-center">{{ item.date }}</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </template>
                            <template v-else-if="modal_title === 'cut_complete_details'">
                                <table class="table fabric-dashboard-table-responsive table-striped table-sm table-bordered w-100 custom-modal-table mb-0 w-100" border="1">
                                    <thead>
                                        <tr class="sticky-head">
                                            <th class="text-center bg-primary text-white">SL</th>
                                            <th class="text-center bg-primary text-white">Unit</th>
                                            <th class="text-center bg-primary text-white">Buyer</th>
                                            <th class="text-center bg-primary text-white">Style</th>
                                            <th class="text-center bg-primary text-white">Order</th>
                                            <th class="text-center bg-primary text-white">Order Qty</th>
                                            <th class="text-center bg-primary text-white">Delivery Date</th>
                                            <th class="text-center bg-primary text-white">Color</th>
                                            <th class="text-center bg-primary text-white">Color Qty</th>
                                            <th class="text-center bg-primary text-white">Issue Cons.</th>
                                            <th class="text-center bg-primary text-white">Issue Qty (Yds)</th>
                                            <th class="text-center bg-primary text-white">Ach. Cons.</th>
                                            <th class="text-center bg-primary text-white">Used Qty (Yds)</th>
                                            <th class="text-center bg-primary text-white">Short Qty (Yds)</th>
                                            <th class="text-center bg-primary text-white">Complete Date</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr class="sticky-head2 bg-white">
                                            <td colspan="8" class="text-right"><b>Total:</b></td>
                                            <td class="text-right"><b>{{ detailsData.total_order_qty }}</b></td>
                                            <td></td>
                                            <td class="text-right"><b>{{ detailsData.total_issue_qty }}</b></td>
                                            <td></td>
                                            <td class="text-right"><b>{{ detailsData.total_used_qty }}</b></td>
                                            <td class="text-right"><b>{{ detailsData.total_short_qty }}</b></td>
                                            <td></td>
                                        </tr>
                                        <tr v-for="(item, i) in detailsData.cut_complete" :key="i">
                                            <td class="text-center">{{ i + 1 }}</td>
                                            <td class="text-center">{{ attributes.units[item.unit_id] }}</td>
                                            <td class="text-center">{{ attributes.buyers[item.b_id] }}</td>
                                            <td class="text-center">{{ item.stl_no || '-' }}</td>
                                            <td class="text-center">{{ item.order_code || '-'   }}</td>
                                            <td class="text-right">{{ item.order_qty || '-'   }}</td>
                                            <td class="text-center">{{ item.order_delivery_date || '-'   }}</td>
                                            <td class="text-center">{{ item.clr_name || '-' }}</td>
                                            <td class="text-right">{{ item.clr_qty }}</td>
                                            <td class="text-center">{{ item.consumption }}</td>
                                            <td class="text-right">{{ item.issue_qty }}</td>
                                            <td class="text-center">{{ item.achieve_consumption }}</td>
                                            <td class="text-right">{{ item.fabric_req_qty }}</td>
                                            <td class="text-right" :class="parseInt(item.short_qty) > 0 ? 'text-success' : 'text-danger'">{{ item.short_qty }}</td>
                                            <td class="text-center">{{ item.complete_date }}</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End:: Details Modal-->

    </div>
</template>

<script>
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);

function makeFabricDashboardTablesResponsive() {
        const tables = document.querySelectorAll('.fabric-dashboard-table-responsive'); // Select all tables
        console.log(tables);
        tables.forEach(table => {
            if (table.offsetWidth > (window.innerWidth - 30) || table.offsetWidth > (table.parentElement.offsetWidth - 20)) {

                table.classList.add('table-responsive');
            }
            // else {
            //     table.classList.remove('table-responsive');
            // }
        });
    }

    window.onload = makeFabricDashboardTablesResponsive;

export default {
    name:"FabricDashboard",
    data() {
        return {
            fields:{
                unit_id:null,
                summary_month:null,
                cut_start_month:null,
                cut_complete_month:null,
                cut_summary_month:null,
            },
            summary_data:[],
            stock_summary_data:[],
            cut_start_data:[],
            cut_complete_data:[],
            cut_summary_data:[],
            storeSummaryLoader:false,
            cutStartLoader:false,
            cutCompleteLoader:false,
            storeStockLoader:false,
            cutSummaryLoader:false,
            detailsModal:false,
            detailsData:[],
            modal_title:'',
            type:'',
            cuttingBarChartData: [
                { value: 0, name: 'Plan',pct:100},
                { value: 0, name: 'Achieve',pct:0},
                { value: 0, name: 'Incomplete',pct:0}
            ],
            fabricBarChartData: [
                { value: 0, name: 'Required'},
                { value: 0, name: 'Issue'},
                { value: 0, name: 'ERP Issue'},
                { value: 0, name: 'Consumed'},
                { value: 0, name: 'Outside'},
                { value: 0, name: 'Overuse'}
            ],
            percentagePieChartData: [
                { value: 0, name: 'Marker Avg. Eff.'},
                { value: 0, name: 'Cutting DHU'},
                { value: 0, name: 'Cutting Wastage'},
                { value: 0, name: 'Access/Short Cutting'}
            ],
        }
    },
    props:['attributes'],
    created(){
        this.fields.unit_id = this.attributes.default_unit;
        this.fields.summary_month = this.attributes.current_month;
        this.fields.cut_start_month = this.attributes.current_month;
        this.fields.cut_complete_month = this.attributes.current_month;
        this.fields.cut_summary_month = this.attributes.current_month;

    },
    mounted() {
        this.fetchAll();
    },

    methods:{
        fetchAll()
        {
            this.storeSummaryData();
            this.storeStockData();
            this.cutStartData();
            this.cutCompleteData();
            this.cutSummaryData();
        },
        storeSummaryData()
        {
            if(this.fields.summary_month)
            {
                this.storeSummaryLoader = true;
                axios.get('/fabric-usage-dashboard-data', {
                    params: {
                        unit_id: this.fields.unit_id,
                        summary_month: this.fields.summary_month,
                        type: 'store_summary'
                    }
                })
                .then(response => {
                    this.storeSummaryLoader = false;
                    this.summary_data = response.data;
                })
                .catch(error => {
                    console.error('API error:', error);
                });
            }
        },
        storeStockData()
        {
            this.storeStockLoader = true;
            axios.get('/store_inventory/gate-in-to-inventory-report', {
                params: {
                    unit: this.fields.unit_id,
                    category: 1,
                    has_inventory: true,
                    has_stock: true,
                    has_leftover: true,
                }
            })
            .then(response => {
                this.storeStockLoader = false;
                this.stock_summary_data = response.data.summary;
            })
            .catch(error => {
                console.error('API error:', error);
            });
        },
        cutStartData()
        {
            if(this.fields.cut_start_month)
            {
                this.cutStartLoader = true;
                axios.get('/fabric-usage-dashboard-data', {
                    params: {
                        unit_id: this.fields.unit_id,
                        cut_start_month: this.fields.cut_start_month,
                        type: 'cut_start'
                    }
                })
                .then(response => {
                    this.cutStartLoader = false;
                    this.cut_start_data = response.data;
                })
                .catch(error => {
                    console.error('API error:', error);
                });
            }
        },
        cutCompleteData()
        {
            if(this.fields.cut_complete_month)
            {
                this.cutCompleteLoader = true;
                axios.get('/fabric-usage-dashboard-data', {
                    params: {
                        unit_id: this.fields.unit_id,
                        cut_complete_month: this.fields.cut_complete_month,
                        type: 'cut_complete'
                    }
                })
                .then(response => {
                    this.cutCompleteLoader = false;
                    this.cut_complete_data = response.data;
                })
                .catch(error => {
                    console.error('API error:', error);
                });
            }
        },
        cutSummaryData()
        {
            if(this.fields.cut_start_month)
            {
                this.cutSummaryLoader = true;
                axios.get('/fabric-usage-dashboard-data', {
                    params: {
                        unit_id: this.fields.unit_id,
                        cut_summary_month: this.fields.cut_summary_month,
                        type: 'cutting_summary'
                    }
                })
                .then(response => {
                    this.cutSummaryLoader = false;
                    this.cut_summary_data = response.data;
                    //Cutting Bar Chart Data Assign
                    this.cuttingBarChartData[0].value = response.data.total_cutting_plan || 0;
                    this.cuttingBarChartData[1].value = response.data.total_cutting_achieve || 0;
                    this.cuttingBarChartData[2].value = response.data.total_cutting_incomplete || 0;
                    this.cuttingBarChartData[1].pct = parseFloat(response.data.total_cutting_achieve) > 0 && parseFloat(response.data.total_cutting_plan) > 0 ? Math.round((parseFloat(response.data.total_cutting_achieve) / parseFloat(response.data.total_cutting_plan))*100) : 0;
                    this.cuttingBarChartData[2].pct = parseInt(this.cuttingBarChartData[0].pct) - parseInt(this.cuttingBarChartData[1].pct);
                    //Fabric Bar Chart Data Assign
                    this.fabricBarChartData[0].value = response.data.booking_required_qty || 0;
                    this.fabricBarChartData[1].value = response.data?.bulk_required_qty || 0;
                    this.fabricBarChartData[2].value = response.data?.total_issue_qty || 0;
                    this.fabricBarChartData[3].value = response.data?.total_used_qty || 0;
                    this.fabricBarChartData[4].value =  (parseFloat(response.data?.total_issue_qty||0) - parseFloat(response.data?.total_used_qty||0)) < 0 ? Math.abs(parseFloat(response.data?.total_issue_qty||0) - parseFloat(response.data?.total_used_qty||0)) : 0;
                    this.fabricBarChartData[5].value =  (parseFloat(response.data?.total_used_qty||0) - parseFloat(response.data?.bulk_required_qty||0)) > 0 ? (parseFloat(response.data?.total_used_qty||0) - parseFloat(response.data?.bulk_required_qty||0)) : 0;
                    // //Cutting Bar Chart Data Assign
                    // this.percentagePieChartData[2].value = response.data.cutting_wastage_pct || 0;
                    // this.percentagePieChartData[3].value = response.data.access_short_cutting_pct || 0;
                    setTimeout(() => {
                        this.cutBarChart();
                        this.fabricBarChart();
                        // this.pctPieChart();
                    }, 500);

                })
                .catch(error => {
                    console.error('API error:', error);
                });
            }
        },
        cutBarChart() {
            const barChartContainer = this.$refs.cuttingBarChart;

            // Check if chart container and data are available
            if (!barChartContainer || !this.cuttingBarChartData || this.cuttingBarChartData.length === 0) {
                console.error("Bar chart container is not available or data is empty.");
                return;
            }

            const chart = echarts.init(barChartContainer);

            const options = {
                title: {
                    text: 'Cutting Status',
                    left: 'center',
                    top: '5%',
                    padding: [
                        5,  // up
                        10, // right
                        -15,  // down
                        10, // left
                    ],
                    textStyle: {
                        color: '#333',
                        fontSize: 16,
                        fontWeight: 'bold',
                    },
                },
                grid: {
                    top: '20%',
                },
                tooltip: {
                    trigger: 'axis',
                    formatter: params => {
                        const data = params[0].data;
                        return `${data.name} <br/>Value: ${data.value} <br/>Percentage: ${data.pct}%`;
                    }
                },
                xAxis: {
                    type: 'category',
                    data: this.cuttingBarChartData.map(item => item.name),
                    axisLabel: {
                        fontSize: 12,
                        fontWeight: 'bold',
                        color: '#333',
                    },
                },
                yAxis: {
                    type: 'value',

                    axisLabel: {
                        formatter: value => `${value}`,
                    },
                    splitLine: {
                        show: true,
                        lineStyle: {
                            color: '#ddd',
                        }
                    },
                },
                series: [
                    {
                        name: 'Cutting Data',
                        type: 'bar',
                        data: this.cuttingBarChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            pct: item.pct,
                        })),
                        label: {
                            show: true,
                            position: 'top',
                            formatter: params => `${this.numberFormat(params.data.value,0)} Pcs \n(${params.data.pct}%)`,
                            color: '#000',
                            fontSize: 10,
                            fontWeight: 'bold',
                        },
                        itemStyle: {
                            color: (params) => {
                                switch (params.data.name) {
                                    case 'Plan': return '#26c6da';
                                    case 'Achieve': return '#66bb6a';
                                    case 'Incomplete': return '#ef5350';
                                    default: return '#66bb6a';
                                }
                            },
                        },
                         // Animation properties
                        animation: true,               // Enable animation
                        animationDuration: 1500,       // Duration for initial load animation
                        animationEasing: 'elasticOut', // Easing function for the animation
                        animationDelay: (idx) => idx * 100, // Delay each bar animation by index for a staggered effect
                    }
                ],
                media: [
                    {
                        query: {
                            maxWidth: 500, // Mobile screen size
                        },

                        option: {
                            grid: {
                                top: '30%',
                                bottom: "20%",
                                left: "30%",
                                right: "5%",
                            },
                            xAxis: {
                                axisLabel: {
                                    fontSize: 9, // Adjust font size for smaller screens
                                    rotate: 45,
                                },
                            },
                            series: [
                                {
                                    label: {
                                        fontSize: 10, // Adjust label font size
                                        rotate: 45,
                                        offset: [20, -7],
                                    },
                                    barWidth:30,
                                },
                            ],
                        },
                    },
                ],
            };

            chart.setOption(options);
        },

        fabricBarChart() {
            const barChartContainer = this.$refs.fabricBarChart;

            // Check if chart container and data are available
            if (!barChartContainer || !this.fabricBarChartData || this.fabricBarChartData.length === 0) {
                console.error("Bar chart container is not available or data is empty.");
                return;
            }

            const chart = echarts.init(barChartContainer);

            const options = {
                title: {
                    text: 'Fabric Status',
                    left: 'center',
                    top: '5%',
                    padding: [
                        5,  // up
                        10, // right
                        -15,  // down
                        10, // left
                    ],
                    textStyle: {
                        color: '#333',
                        fontSize: 16,
                        fontWeight: 'bold',
                    },
                },
                grid: {
                    top: '20%',
                },
                tooltip: {
                    trigger: 'axis',
                    formatter: params => {
                        const data = params[0].data;
                        return `${data.name} <br/>Value: ${data.value}`;
                    }
                },
                xAxis: {
                    type: 'category',
                    data: this.fabricBarChartData.map(item => item.name),
                    axisLabel: {
                        fontSize: 12,
                        fontWeight: 'bold',
                        color: '#333',
                    },
                },
                yAxis: {
                    type: 'value',
                    axisLabel: {
                        formatter: value => `${value}`,
                    },
                    splitLine: {
                        show: true,
                        lineStyle: {
                            color: '#ddd',
                        }
                    },
                },
                series: [
                    {
                        name: 'Cutting Data',
                        type: 'bar',
                        data: this.fabricBarChartData.map(item => ({
                            value: item.value,
                            name: item.name
                        })),
                        label: {
                            show: true,
                            position: 'top',
                            formatter: params => `${this.numberFormat(params.data.value,0)} Yrd`,
                            color: '#000',
                            fontSize: 10,
                            fontWeight: 'bold',
                        },
                        itemStyle: {
                            color: (params) => {
                                switch (params.data.name) {
                                    case 'Required': return '#4286f4';
                                    case 'Issue': return '#ffba56';
                                    case 'ERP Issue': return '#673AB7';
                                    case 'Consumed': return '#00b2a2';
                                    case 'Outside': return '#607D8B';
                                    case 'Overuse': return '#c7368d';
                                    default: return '#66bb6a';
                                }
                            },
                        },
                         // Animation properties
                        animation: true,               // Enable animation
                        animationDuration: 1500,       // Duration for initial load animation
                        animationEasing: 'elasticOut', // Easing function for the animation
                        animationDelay: (idx) => idx * 100, // Delay each bar animation by index for a staggered effect
                    }
                ],
                media: [
                    {
                        query: {
                            maxWidth: 500, // Mobile screen size
                        },

                        option: {
                            grid: {
                                top: '30%',
                                bottom: "20%",
                                left: "30%",
                                right: "5%",
                            },
                            xAxis: {
                                axisLabel: {
                                    fontSize: 9, // Adjust font size for smaller screens
                                    rotate: 45,
                                },
                            },
                            series: [
                                {
                                    label: {
                                        fontSize: 10, // Adjust label font size
                                        rotate: 45,
                                        offset: [30, -7],
                                    },
                                    barWidth:25,
                                },
                            ],
                        },
                    },
                ],
            };

            chart.setOption(options);
        },
        // pctPieChart() {
        //     const pieChartContainer = this.$refs.percentagePieChart;
        //     if (!pieChartContainer) {
        //         console.error("Pie chart container is not available.");
        //         return;
        //     }
        //     const chart = echarts.init(pieChartContainer);
        //     const options = {
        //         title: {
        //             text: 'Cutting Percentage Chart',  // Chart title text
        //             left: 'center',                 // Center the title
        //             top: 10,                        // Position from the top
        //             textStyle: {
        //                 color: '#333',              // Title text color
        //                 fontSize: 16,
        //                 fontWeight: 'bold',
        //             },
        //         },
        //         tooltip: {
        //             trigger: 'item',
        //             formatter: '{a} <br/>{b}: {c} <br />({d}%)',
        //         },
        //         legend: {
        //             orient: 'horizontal',
        //             left: 'center',
        //             top: 40,
        //             data: this.percentagePieChartData.map(item => item.name),
        //         },
        //         series: [
        //             {
        //                 name: 'Data',
        //                 type: 'pie',
        //                 radius: ['35%', '55%'],
        //                 center: ['50%', '65%'],
        //                 data: this.percentagePieChartData.map(item => ({
        //                     value: item.value,
        //                     name: item.name,
        //                     formattedValue: this.numberFormat(item.value),
        //                 })),
        //                 label: {
        //                     show: true,
        //                     formatter: params => `${this.numberFormat(params.value)} (${params.percent}%)`,
        //                     position: 'outside',
        //                     color: '#000',
        //                     fontWeight: 'bold',
        //                     overflow: 'break',       // Allow the label to wrap to a new line if necessary
        //                     align: 'center',         // Align text properly outside the chart
        //                     padding: [5,8],
        //                     fontSize: 10,
        //                 },

        //                 itemStyle: {
        //                     emphasis: {
        //                         shadowBlur: 10,
        //                         shadowOffsetX: 0,
        //                         shadowColor: 'rgba(0, 0, 0, 0.5)',
        //                     },
        //                 },
        //                 color: ['#ebd01f', '#607D8B','#8D6E63','#C0CA33'],
        //                  // Add animation properties
        //                 animation: true, // Enable animation
        //                 animationDuration: 1000, // Animation duration in milliseconds
        //                 animationEasing: 'bounceOut', // Easing effect for the animation
        //                 animationType: 'scale', // Animation type (scale, expansion)
        //                 animationTypeUpdate: 'expansion', // Animation update type
        //             },
        //         ],
        //     };

        //     chart.setOption(options);
        // },
        detailsModalData(title,type=null)
        {
            this.modal_title = title;
            this.type = type;
            if(title === 'store_summary_details')
            {
                this.detailsData = this.summary_data[type];
            }else if(title === 'cut_start_details')
            {
                this.detailsData = this.cut_start_data;
            }else if(title === 'cut_complete_details')
            {
                this.detailsData = this.cut_complete_data;
            }
            this.detailsModal = true;
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#report-section-fixed").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = this.modal_title+".xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        numberFormat(value,digit)
        {
            return new Intl.NumberFormat('en-IN',{
                minimumFractionDigits: digit,
                maximumFractionDigits: digit
            }).format(value);
        },
        addNewLine(invoices)
        {
            // Split the invoices string by ', '
            let parts = invoices.split(', ');

            // Define the threshold for new line insertion
            // let threshold = containsMBLorHBL ? 2 : 3;
            let threshold = 3;

            // Join the parts array, adding a newline after every threshold element
            let result = parts.reduce((acc, cur, index) => {
            // Add current part to the accumulator
            acc += cur.trim();

            // Add newline after every threshold element
            if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                acc += '<br>';
            } else {
                acc += ', ';
            }

            return acc;
            }, '');

            return result;
        }
    },
}
</script>

<style scoped>
.custom-modal-table th,
.custom-modal-table td{
    font-size: 10px !important;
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
.sticky-head{
    position: sticky;
    top: 0;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position: sticky;
    top: 28px;
    background: #fff;
    color: black;
    z-index: 999;
}
.erp-received th,
.erp-received td{
    white-space: nowrap;
}
.card-counter{
    box-shadow: 2px 2px 10px #DADADA;
    margin: 5px;
    padding: 20px 10px;
    background-color: #fff;
    height: 90px;
    border-radius: 5px;
    transition: .3s linear all;
  }

  .card-counter:hover{
    box-shadow: 4px 4px 20px #DADADA;
    transition: .3s linear all;
  }

  .card-counter.primary{
    background-color: #007bff;
    color: #FFF;
  }

  .card-counter.danger{
    background-color: #ef5350;
    color: #FFF;
  }

  .card-counter.success{
    background-color: #66bb6a;
    color: #FFF;
  }

  .card-counter.info{
    background-color: #26c6da;
    color: #FFF;
  }
  .card-counter.chery{
    background-color: #c7368d;
    color: #FFF;
  }
  .card-counter.dark-blue{
    background-color: #4286f4;
    color: #FFF;
  }
  .card-counter.orange{
    background-color: #ffba56;
    color: #FFF;
  }
  .card-counter.dark-green{
    background-color: #00b2a2;
    color: #FFF;
  }
  .card-counter.deep-purple{
    background-color: #673AB7;
    color: #FFF;
  }
  .card-counter.dark-yellow{
    background-color: #ebd01f;
    color: #FFF;
  }
  .card-counter.grey{
    background-color: #607D8B;
    color: #FFF;
  }
  .card-counter.chocolate{
    background-color: #8D6E63;
    color: #FFF;
  }
  .card-counter.lime{
    background-color: #C0CA33;
    color: #FFF;
  }

  .card-counter i{
    font-size: 4em;
    opacity: 0.2;
  }

  .card-counter .count-numbers{
    position: absolute;
    right: 35px;
    top: 20px;
    font-size: 20px;
    display: block;
  }

  .card-counter .count-name{
    position: absolute;
    right: 35px;
    top: 55px;
    font-style: italic;
    text-transform: capitalize;
    opacity: 0.8;
    display: block;
    font-size: 16px;
    font-weight: bold;
    text-align:right;
    line-height: 1.2;
  }
  .card-counter .count-name small{font-size: 13px !important;}

@media (max-width: 768px) {

/* Hide the modals when in mobile */
    .modal
    {
        display: none !important;
    }
}

</style>

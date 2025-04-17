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
                <template v-if="loader">
                    <div class="row">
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
                </template>
                <template v-else>
                    <div class="d-flex flex-wrap justify-content-start">
                        <div class="card flex-grow-1 m-2" style="min-width: 300px;">
                            <div class="card-header bg-white border-bottom" style="height:50px;">
                                <div class="d-flex justify-content-between align-items-center p-0 m-0">
                                    <div class="col-md-12 m-0 p-0">
                                        <h4 class="m-0 font-weight-bold text-black">Fabric Stock Summary</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body px-1">
                                <div class="row px-3">
                                    <template v-if="storeStockLoader">
                                        <div class="col-md-12 text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i></div>
                                    </template>
                                    <template v-else>
                                        <div class="col-xl-3 col-md-3 col-sm-12 col-12">
                                            <div class="card shadow border-0">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-auto pr-0">
                                                            <div class="icon icon-shape text-lg rounded-circle">
                                                                <img :src="`${image_src}/assets/images/fabric-dashboard-icon/process.png`" alt="Po Close" style="width:100%;">
                                                            </div>
                                                        </div>
                                                        <div class="col text-right pl-0">
                                                            <span class="h6 font-semibold text-muted text-sm d-block mb-2">In Process</span>
                                                            <span class="h3 font-bold mb-0">
                                                                <a class="h4 font-bold text-black" :href="`/store_inventory/gate-in-to-inventory?unit=${fields.unit_id}&category=1`" target="_blank" style="text-decoration: none;cursor: pointer;">
                                                                {{ numberFormat(Math.round(stock_summary_data.incomplete_stock_qty)) }}
                                                                </a>
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-3 col-sm-12 col-12">
                                            <div class="card shadow border-0">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-auto pr-0">
                                                            <div class="icon icon-shape text-lg rounded-circle">
                                                                <img :src="`${image_src}/assets/images/fabric-dashboard-icon/inventory.png`" alt="Po Close" style="width:100%;">
                                                            </div>
                                                        </div>
                                                        <div class="col text-right pl-0">
                                                            <span class="h6 font-semibold text-muted text-sm d-block mb-2">Inventory</span>
                                                            <span class="h3 font-bold mb-0">
                                                                <a class="h4 font-bold text-black" :href="`/store_inventory/gate-in-to-inventory?unit=${fields.unit_id}&category=1`" target="_blank" style="text-decoration: none;cursor: pointer;">
                                                                {{ numberFormat(Math.round(stock_summary_data.inventory_qty)) }}
                                                                </a>
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-3 col-sm-12 col-12">
                                            <div class="card shadow border-0">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-auto pr-0">
                                                            <div class="icon icon-shape text-lg rounded-circle">
                                                                <img :src="`${image_src}/assets/images/fabric-dashboard-icon/stock.png`" alt="Po Close" style="width:100%;">
                                                            </div>
                                                        </div>
                                                        <div class="col text-right pl-0">
                                                            <span class="h6 font-semibold text-muted text-sm d-block mb-2">Stock</span>
                                                            <span class="h3 font-bold mb-0">
                                                                <a class="h4 font-bold text-black" :href="`/store_inventory/gate-in-to-inventory?unit=${fields.unit_id}&category=1`" target="_blank" style="text-decoration: none;cursor: pointer;">
                                                                {{ numberFormat(stock_summary_data.stock_qty) }}
                                                                </a>
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-3 col-sm-12 col-12">
                                            <div class="card shadow border-0">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-auto pr-0">
                                                            <div class="icon icon-shape text-lg rounded-circle">
                                                                <img :src="`${image_src}/assets/images/fabric-dashboard-icon/leftover.png`" alt="Po Close" style="width:100%;">
                                                            </div>
                                                        </div>
                                                        <div class="col text-right pl-0">
                                                            <span class="h6 font-semibold text-muted text-sm d-block mb-2">Leftover</span>
                                                            <span class="h3 font-bold mb-0">
                                                                <a class="h4 font-bold text-black" :href="`/store_inventory/gate-in-to-inventory?unit=${fields.unit_id}&category=1`" target="_blank" style="text-decoration: none;cursor: pointer;">
                                                                {{ numberFormat(stock_summary_data.leftover) }}
                                                                </a>
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="card flex-grow-1 m-2" style="min-width: 300px;">
                            <div class="card-header bg-white border-bottom"  style="height:50px;">
                                <div class="d-flex justify-content-between align-items-center p-0 m-0">
                                    <div class="col-md-6 col-sm-9 m-0 p-0">
                                        <h4 class="m-0 font-weight-bold text-black">Fabric Issue & Receive Summary</h4>
                                    </div>
                                    <div class="col-md-6 col-sm-3 m-0 p-0">
                                        <input type="month" class="form-control bg-white float-right date" style="width: 150px;height: 25px;" id="cut_start_month" @change="storeSummaryData" v-model="fields.summary_month">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body px-1">
                                <div class="row px-3">
                                    <template v-if="storeSummaryLoader">
                                        <div class="col-md-12 text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i></div>
                                    </template>
                                    <template v-else>
                                        <div class="col-xl-4 col-md-4 col-sm-12 col-12">
                                            <div class="card shadow border-0">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-auto pr-0">
                                                            <div class="icon icon-shape text-lg rounded-circle">
                                                                <img :src="`${image_src}/assets/images/fabric-dashboard-icon/received.png`" alt="Po Close" style="width:100%;">
                                                            </div>
                                                        </div>
                                                        <div class="col text-right pl-0">
                                                            <span class="h6 font-semibold text-muted text-sm d-block mb-2">Received</span>
                                                            <span class="h3 font-bold mb-0">
                                                                <a href="#" class="h4 font-bold text-black" style="cursor: pointer;" @click.prevent="detailsModalData('store_summary_details','receive_data')">
                                                                {{ numberFormat(summary_data.total_receive_qty) }}
                                                                </a>
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-md-4 col-sm-12 col-12">
                                            <div class="card shadow border-0">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-auto pr-0">
                                                            <div class="icon icon-shape text-lg rounded-circle">
                                                                <img :src="`${image_src}/assets/images/fabric-dashboard-icon/issue.png`" alt="Po Close" style="width:100%;">
                                                            </div>
                                                        </div>
                                                        <div class="col text-right pl-0">
                                                            <span class="h6 font-semibold text-muted text-sm d-block mb-2">Issue</span>
                                                            <span class="h3 font-bold mb-0">
                                                                <a href="#" class="h4 font-bold text-black" style="cursor: pointer;" @click.prevent="detailsModalData('store_summary_details','issue_data')">
                                                                {{ numberFormat(summary_data.total_issue_qty) }}
                                                                </a>
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-md-4 col-sm-12 col-12">
                                            <div class="card shadow border-0">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-auto pr-0">
                                                            <div class="icon icon-shape text-lg rounded-circle">
                                                                <img :src="`${image_src}/assets/images/fabric-dashboard-icon/return.png`" alt="Po Close" style="width:100%;">
                                                            </div>
                                                        </div>
                                                        <div class="col text-right pl-0">
                                                            <span class="h6 font-semibold text-muted text-sm d-block mb-2">Return</span>
                                                            <span class="h3 font-bold mb-0">
                                                                <a href="#" class="h4 font-bold text-black" style="cursor: pointer;" @click.prevent="detailsModalData('store_summary_details','return_data')">
                                                                {{ numberFormat(summary_data.total_return_qty) }}
                                                                </a>
                                                            </span>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 px-0">
                        <div class="card flex-grow-1 m-2" style="min-width: 300px;">
                            <div class="card-header bg-white border-bottom">
                                <div class="d-flex justify-content-between align-items-center p-0 m-0">
                                    <div class="col-md-6 p-0 m-0">
                                        <h4 class="m-0 font-weight-bold text-black">Cutting Summary</h4>
                                    </div>
                                    <div class="col-md-6 p-0 m-0">
                                        <input type="month" class="form-control bg-white float-right date" style="width: 150px;height: 25px;" id="cut_start_month" @change="cutSummaryData" v-model="fields.cut_summary_month">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body px-1">
                                <div class="row px-3">
                                    <template v-if="cutSummaryLoader">
                                        <div class="col-md-12 text-center"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i></div>
                                    </template>
                                    <template v-else>
                                        <div class="col-md-12">
                                            <div class="row">
                                                <!-- Start :: PO Close -->
                                                <div class="col">
                                                    <div class="card shadow border-0" @click="orderPoDetailsModal=true;order_po_flag=1;" style="cursor: pointer;">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-auto pr-0">
                                                                    <div class="icon icon-shape text-lg rounded-circle">
                                                                        <img :src="`${image_src}/assets/images/fabric-dashboard-icon/po-closed.png`" alt="Po Close" style="width:100%;">
                                                                    </div>
                                                                </div>
                                                                <div class="col text-right pl-0">
                                                                    <span class="h6 font-semibold text-muted text-sm d-block mb-2">PO Close</span>
                                                                    <span class="h4 font-bold mb-0">{{ cut_summary_data.closed_po }}</span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End :: PO Close -->
                                                <!-- Start :: PO Pending -->
                                                <div class="col">
                                                    <div class="card shadow border-0" @click="orderPoDetailsModal=true;order_po_flag=2;" style="cursor: pointer;">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-auto pr-0">
                                                                    <div class="icon icon-shape text-lg rounded-circle">
                                                                        <img :src="`${image_src}/assets/images/fabric-dashboard-icon/pending-po.png`" alt="Po Close" style="width:100%;">
                                                                    </div>
                                                                </div>
                                                                <div class="col text-right pl-0">
                                                                    <span class="h6 font-semibold text-muted text-sm d-block mb-2">PO Pending</span>
                                                                    <span class="h4 font-bold mb-0">{{ cut_summary_data.po_close_pending }}</span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End :: PO Pending -->
                                                <!-- Start :: Plan Cut Qty -->
                                                <div class="col">
                                                    <div class="card shadow border-0">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-auto pr-0">
                                                                    <div class="icon icon-shape text-lg rounded-circle">
                                                                        <img :src="`${image_src}/assets/images/fabric-dashboard-icon/cut-plan.png`" alt="Po Close" style="width:100%;">
                                                                    </div>
                                                                </div>
                                                                <div class="col text-right pl-0">
                                                                    <span class="h6 font-semibold text-muted text-sm d-block mb-2">Cut Plan Qty</span>
                                                                    <span class="h4 font-bold mb-0">{{ numberFormat(cut_summary_data.total_plan_cut_qty) }}</span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End :: Plan Cut Qty -->
                                                <!-- Start :: Cut Complete -->
                                                <div class="col">
                                                    <div class="card shadow border-0">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-auto pr-0">
                                                                    <div class="icon icon-shape text-lg rounded-circle">
                                                                        <img :src="`${image_src}/assets/images/fabric-dashboard-icon/cut-complete.png`" alt="Po Close" style="width:100%;">
                                                                    </div>
                                                                </div>
                                                                <div class="col text-right pl-0">
                                                                    <span class="h6 font-semibold text-muted text-sm d-block mb-2">Cut Complete</span>
                                                                    <span class="h4 font-bold mb-0" @click="showCuttingDetails('cut_complete')" style="cursor: pointer;">{{ numberFormat(cut_summary_data.total_cutting_qty) }}</span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End :: Cut Complete -->
                                                <!-- Start :: Wastage % -->
                                                <div class="col">
                                                    <div class="card shadow border-0">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-auto pr-0">
                                                                    <div class="icon icon-shape text-lg rounded-circle">
                                                                        <img :src="`${image_src}/assets/images/fabric-dashboard-icon/pct.png`" alt="Po Close" style="width:100%;">
                                                                    </div>
                                                                </div>
                                                                <div class="col text-right pl-0">
                                                                    <span class="h6 font-semibold text-muted text-sm d-block mb-2">Wastage %</span>
                                                                    <span class="h4 font-bold mb-0">{{ cut_summary_data.wastage_pct }}</span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End :: Wastage % -->
                                                <!-- Start :: AVG Cutting % -->
                                                <div class="col">
                                                    <div class="card shadow border-0">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-auto pr-0">
                                                                    <div class="icon icon-shape text-lg rounded-circle">
                                                                        <img :src="`${image_src}/assets/images/fabric-dashboard-icon/pct.png`" alt="Po Close" style="width:100%;">
                                                                    </div>
                                                                </div>
                                                                <div class="col text-right pl-0">
                                                                    <span class="h6 font-semibold text-muted text-sm d-block mb-2">AVG Cutting %</span>
                                                                    <span class="h4 font-bold mb-0">{{ cut_summary_data.avg_cut_pct }}</span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End :: AVG Cutting % -->
                                                <!-- Start :: Unutilize Fabric -->
                                                <div class="col">
                                                    <div class="card shadow border-0">
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-auto pr-0">
                                                                    <div class="icon icon-shape text-lg rounded-circle">
                                                                        <img :src="`${image_src}/assets/images/fabric-dashboard-icon/unutilized.png`" alt="Po Close" style="width: 100%;">
                                                                    </div>
                                                                </div>
                                                                <div class="col text-right pl-0">
                                                                    <span class="h6 font-semibold text-muted text-sm d-block mb-2">Unutilize Fabric</span>
                                                                    <span class="h4 font-bold mb-0">{{ Math.round(cut_summary_data.unused_end_bits) }}</span>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- End :: Unutilize Fabric -->
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-sm-12 d-flex justify-content-between">
                                            <div class="card border" style="width: 24%;">
                                                <div class="card-header bg-white text-center">
                                                    <h5 class="font-weight-bold">Fabric Utilization Summary</h5>
                                                </div>
                                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                                    <div ref="fabricUtilizedPieChart" style="width: 100%; height: 230px;"></div>
                                                </div>
                                            </div>
                                            <div class="card border" style="width: 24%;">
                                                <div class="card-header bg-white text-center">
                                                    <h5 class="font-weight-bold">Wastage Summary</h5>
                                                </div>
                                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                                    <div ref="wastageSummaryPieChart" style="width: 100%; height: 230px;"></div>
                                                </div>
                                            </div>
                                            <!-- Start :: Low Cut Percentage -->
                                            <div class="card border" style="width: 24%;">
                                                <div class="card-header bg-white text-center" style="position: relative;">
                                                    <h5 class="font-weight-bold">Low Cut Percent <span class="badge badge-success">{{ low_cut_percent.length }}</span></h5>
                                                    <button type="button" class="btn btn-sm btn-outline-success pull-right" style=" position: absolute;right: 20px;top: 10px;" @click="showCuttingDetails('low_cut_percent')"><i class="fa fa-list-ul"></i></button>
                                                </div>
                                                <div class="card-body" style="height: 230px;overflow-y: scroll;">
                                                    <div class="row">
                                                        <template v-for="(order,i) in low_cut_percent">
                                                            <div class="col-xl-12 col-md-12 col-sm-12 col-12 py-0" :key="i">
                                                                <div class="card rounded-0" :class="(low_cut_percent.length - 1) === i ? '' : 'border-bottom'">
                                                                    <div class="card-body">
                                                                        <div class="row" @click="showCuttingDetails('low_cut_percent',i)" style="cursor: pointer;">
                                                                            <div class="col py-1">
                                                                                <span class="h6 font-semibold  text-sm d-block mb-1" >{{ order.order_code }}</span>
                                                                                <span class="font-bold mb-0 text-muted" style="font-size: 10px;">{{ order.clr_name }}, {{ order.clr_qty }} Pcs</span>
                                                                            </div>
                                                                            <div class="col-auto" style=" white-space: nowrap !important;">
                                                                                <div class="icon icon-shape text-lg text-danger rounded-circle font-weight-bold" style="font-size: 15px;">
                                                                                    {{ order.cut_qty_with_pct }}%
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End :: Low Cut Percentage -->
                                            <!-- Start :: High Wastage -->
                                            <div class="card border" style="width: 24%;">
                                                <div class="card-header bg-white text-center" style="position: relative;">
                                                    <h5 class="font-weight-bold">High Wastage <span class="badge badge-success">{{ high_wastage.length }}</span></h5>
                                                    <button type="button" class="btn btn-sm btn-outline-success pull-right" style=" position: absolute;right: 20px;top: 10px;" @click="showCuttingDetails('high_wastage')"><i class="fa fa-list-ul"></i></button>
                                                </div>
                                                <div class="card-body" style="height: 230px;overflow-y: scroll;">
                                                    <div class="row">
                                                        <template v-for="(order,i) in high_wastage">
                                                            <div class="col-xl-12 col-md-12 col-sm-12 col-12 py-0" :key="i">
                                                                <div class="card rounded-0" :class="(high_wastage.length - 1) === i ? '' : 'border-bottom'">
                                                                    <div class="card-body">
                                                                        <div class="row" @click="showCuttingDetails('high_wastage',i)" style="cursor: pointer;">
                                                                            <div class="col py-1">
                                                                                <span class="h6 font-semibold  text-sm d-block mb-1">{{ order.order_code }}</span>
                                                                                <span class="font-bold mb-0 text-muted"  style="font-size: 10px;">{{ order.clr_name }}, {{ order.clr_qty }} Pcs</span>
                                                                            </div>
                                                                            <div class="col-auto" style=" white-space: nowrap !important;">
                                                                                <div class="icon icon-shape text-lg text-danger rounded-circle font-weight-bold"  style="font-size: 15px;">
                                                                                    {{ order.wastage_pct }}%
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End :: High Wastage -->

                                        </div>
                                        <div class="col-md-12 d-flex justify-content-between pt-3">
                                            <div class="card border" style="width: 24%;">
                                                <div class="card-header bg-white text-center">
                                                    <h5 class="font-weight-bold">High Marker Efficiency</h5>
                                                </div>
                                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                                    <div ref="markerHighEfficiencyBarChart" style="width: 100%; height: 230px;"></div>
                                                </div>
                                            </div>
                                            <div class="card border" style="width: 24%;">
                                                <div class="card-header bg-white text-center">
                                                    <h5 class="font-weight-bold">Low Marker Efficiency</h5>
                                                </div>
                                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                                    <div ref="markerLowEfficiencyBarChart" style="width: 100%; height: 230px;"></div>
                                                </div>
                                            </div>
                                             <!-- Start :: Increase in Consumption -->
                                             <div class="card border" style="width: 24%;">
                                                <div class="card-header bg-white text-center" style="position: relative;">
                                                    <h5 class="font-weight-bold">Increase in Consumption  <span class="badge badge-success">{{ increase_in_consumption.length }}</span></h5>
                                                    <button type="button" class="btn btn-sm btn-outline-success pull-right" style=" position: absolute;right: 20px;top: 10px;" @click="showCuttingDetails('increase_in_consumption')"><i class="fa fa-list-ul"></i></button>
                                                </div>
                                                <div class="card-body" style="height: 230px;overflow-y: scroll;">
                                                    <div class="row">
                                                        <template v-for="(order,i) in increase_in_consumption">
                                                            <div class="col-xl-12 col-md-12 col-sm-12 col-12 py-0" :key="i">
                                                                <div class="card rounded-0" :class="(increase_in_consumption.length - 1) === i ? '' : 'border-bottom'">
                                                                    <div class="card-body">
                                                                        <div class="row" @click="showCuttingDetails('increase_in_consumption',i)" style="cursor: pointer;">
                                                                            <div class="col py-1">
                                                                                <span class="h6 font-semibold  text-sm d-block mb-1">{{ order.order_code }} - <strong class="h6 font-semibold  text-sm text-success">{{ parseFloat(order.consumption).toFixed(2) }}</strong></span>
                                                                                <span class="font-bold mb-0 text-muted"  style="font-size: 10px;">{{ order.clr_name }}, {{ order.clr_qty }} Pcs</span>
                                                                            </div>
                                                                            <div class="col-auto" style=" white-space: nowrap !important;">
                                                                                <div class="icon icon-shape text-lg text-danger rounded-circle font-weight-bold"  style="font-size: 15px;">
                                                                                    {{ order.achieve_consumption }}
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End :: Increase in Consumption -->
                                            <!-- Start :: Decrease in Consumption -->
                                            <div class="card border" style="width: 24%;">
                                                <div class="card-header bg-white text-center" style="position: relative;">
                                                    <h5 class="font-weight-bold">Decrease in Consumption <span class="badge badge-success">{{ decrease_in_consumption.length }}</span></h5>
                                                    <button type="button" class="btn btn-sm btn-outline-success pull-right" style=" position: absolute;right: 20px;top: 10px;" @click="showCuttingDetails('decrease_in_consumption')"><i class="fa fa-list-ul"></i></button>
                                                </div>
                                                <div class="card-body" style="height: 230px;overflow-y: scroll;">
                                                    <div class="row">
                                                        <template v-for="(order,i) in decrease_in_consumption">
                                                            <div class="col-xl-12 col-md-12 col-sm-12 col-12 py-0" :key="i">
                                                                <div class="card rounded-0" :class="(decrease_in_consumption.length - 1) === i ? '' : 'border-bottom'">
                                                                    <div class="card-body">
                                                                        <div class="row" @click="showCuttingDetails('decrease_in_consumption',i)" style="cursor: pointer;">
                                                                            <div class="col py-1">
                                                                                <span class="h6 font-semibold  text-sm d-block mb-1">{{ order.order_code }} - <strong class="h6 font-semibold  text-sm text-success">{{ parseFloat(order.consumption).toFixed(2) }}</strong></span>
                                                                                <span class="font-bold mb-0 text-muted"  style="font-size: 10px;">{{ order.clr_name }}, {{ order.clr_qty }} Pcs</span>
                                                                            </div>
                                                                            <div class="col-auto" style=" white-space: nowrap !important;">
                                                                                <div class="icon icon-shape text-lg text-success rounded-circle font-weight-bold"  style="font-size: 15px;">
                                                                                    {{ order.achieve_consumption }}
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End :: Decrease in Consumption -->
                                        </div>

                                    </template>

                                </div>
                            </div>
                        </div>

                    </div>
                </template>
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
                                            <tr class="text-center sticky-head">
                                                <th>SL</th>
                                                <th>Receive Date</th>
                                                <th>Supplier</th>
                                                <th>Buyer</th>
                                                <th>Invoice/Challan</th>
                                                <th>Style</th>
                                                <th>Season</th>
                                                <th>PO/PI</th>
                                                <th>LC Number</th>

                                                <th>Order</th>
                                                <th>Garments Qty</th>
                                                <th>PCD</th>
                                                <th>DCD</th>
                                                <th>Booking Consumption</th>
                                                <th>Booking Qty</th>
                                                <th>File No</th>
                                                <th>GRN No</th>
                                                <th>Item</th>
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
                                                <tr><td colspan="24" class="text-center text-danger"><b>No Data Found</b></td></tr>
                                            </template>
                                            <template v-else>
                                                <tr class="sticky-head2 bg-white">
                                                    <td colspan="23" class="text-right"><b>Total:</b></td>
                                                    <td class="text-right"><b>{{ Math.round(receivedDetailsData.reduce((total,{receive_qty}) => parseFloat(total) + parseFloat(receive_qty||0),0)) }}</b></td>
                                                </tr>
                                                <tr class="sticky-head4">
                                                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" @click="resetFilter()"><i class="fa fa-undo"></i></button></td>
                                                    <td class="text-center">
                                                        <div class="btn-group column-hide-show" role="group">
                                                            <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                 <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                <div class="dropdown-item p-0">
                                                                    <div class="row">
                                                                        <div class="col-md-6 pl-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="receive_filter.from_receive_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 pl-1 pr-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="receive_filter.to_receive_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12 p-0 text-right">
                                                                            <button class="btn btn-sm btn-danger" type="button" @click="receive_filter.from_receive_date=null;receive_filter.to_receive_date=null;">Clear</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.supplier" class="form-control">
                                                    </td>
                                                    <td>
                                                        <v-select v-model="receive_filter.buyer"
                                                            :options="Object.values(buyerList)" label="name" :reduce="(u) => u.name" style="width: 150px;"
                                                            placeholder="Select Please...">
                                                        </v-select>
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.challan_no" class="form-control">
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.stl_no" class="form-control">
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.se_id" class="form-control" style="width: 55px;">
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.pi_no" class="form-control">
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.lc_number" class="form-control">
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.order_code" class="form-control">
                                                    </td>
                                                    <td></td>
                                                    <td class="text-center">
                                                        <div class="btn-group column-hide-show" role="group">
                                                            <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                 <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                <div class="dropdown-item p-0">
                                                                    <div class="row">
                                                                        <div class="col-md-6 pl-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="receive_filter.from_pcd_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 pl-1 pr-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="receive_filter.to_pcd_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12 p-0 text-right">
                                                                            <button class="btn btn-sm btn-danger" type="button" @click="receive_filter.from_pcd_date=null;receive_filter.to_pcd_date=null;">Clear</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="btn-group column-hide-show" role="group">
                                                            <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                 <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                <div class="dropdown-item p-0">
                                                                    <div class="row">
                                                                        <div class="col-md-6 pl-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="receive_filter.from_order_delivery_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 pl-1 pr-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="receive_filter.to_order_delivery_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12 p-0 text-right">
                                                                            <button class="btn btn-sm btn-danger" type="button" @click="receive_filter.from_order_delivery_date=null;receive_filter.to_order_delivery_date=null;">Clear</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td colspan="2"></td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.file_no" class="form-control" style="width: 60px;">
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.gate_in_code" class="form-control">
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.item_name" class="form-control" style="width: 60px;">
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.color" class="form-control">
                                                    </td>
                                                    <td>
                                                        <input type="text" v-model="receive_filter.art_name" class="form-control">
                                                    </td>
                                                    <td colspan="4"></td>
                                                </tr>
                                                <tr v-for="(item,i) in receivedDetailsData" :key="i">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">{{ item.receive_date }}</td>
                                                    <td class="text-left">{{ item.supplier }}</td>
                                                    <td class="text-center">{{ item.buyer }}</td>
                                                    <td class="text-center">{{ item.challan_no }}</td>
                                                    <td class="text-left">{{ item.stl_no }}</td>
                                                    <td class="text-center">{{ item.se_id }}</td>
                                                    <td class="text-center">{{ item.pi_no }}</td>
                                                    <td class="text-left">{{ item.lc_number }}</td>
                                                    <td class="text-center">{{ item.order_code }}</td>
                                                    <td class="text-center">{{ item.order_qty }}</td>
                                                    <td class="text-center">{{ item.pcd }}</td>
                                                    <td class="text-center">{{ item.order_delivery_date }}</td>
                                                    <td class="text-center">{{ item.consumption }}</td>
                                                    <td class="text-center">{{ item.pi_qty }}</td>
                                                    <td class="text-center">{{ item.file_no }}</td>
                                                    <td class="text-center">{{ item.gate_in_code }}</td>
                                                    <td class="text-center">{{ item.item_name }}</td>
                                                    <td class="text-center">{{ item.color }}</td>
                                                    <td class="text-center">{{ item.art_name }}</td>
                                                    <td class="text-center">{{  item.roll  }}</td>
                                                    <td class="text-center">{{  item.package  }}</td>
                                                    <td class="text-center">{{  item.uom || 'roll'  }}</td>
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
                                                <td class="text-right"><b>{{ othersData.reduce((total,{qty}) => parseInt(total) + parseInt(qty||0),0) }}</b></td>
                                                <td></td>
                                            </tr>
                                            <tr class="sticky-head4">
                                                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" @click="resetFilter()"><i class="fa fa-undo"></i></button></td>
                                                <td></td>
                                                <td>
                                                    <v-select v-model="other_filter.b_id"
                                                                                        :options="Object.values(buyerList)" label="name" :reduce="(u) => u.id" style="width: 150px;"
                                                                                        placeholder="Select Please...">
                                                                                    </v-select>
                                                </td>
                                                <td>
                                                    <input type="text" v-model="other_filter.stl_no" class="form-control">
                                                </td>
                                                <td>
                                                    <input type="text" v-model="other_filter.order_code" class="form-control">
                                                </td>
                                                <td></td>
                                                <td class="text-center">
                                                        <div class="btn-group column-hide-show" role="group">
                                                            <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                 <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                <div class="dropdown-item p-0">
                                                                    <div class="row">
                                                                        <div class="col-md-6 pl-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="other_filter.from_order_delivery_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 pl-1 pr-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="other_filter.to_order_delivery_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12 p-0 text-right">
                                                                            <button class="btn btn-sm btn-danger" type="button" @click="other_filter.from_order_delivery_date=null;other_filter.to_order_delivery_date=null;">Clear</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                <td>
                                                    <input type="text" v-model="other_filter.clr_name" class="form-control">
                                                </td>
                                                <td colspan="2"></td>
                                                <td class="text-center">
                                                        <div class="btn-group column-hide-show" role="group">
                                                            <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                 <i class="fa fa-calendar"></i>
                                                            </a>
                                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                <div class="dropdown-item p-0">
                                                                    <div class="row">
                                                                        <div class="col-md-6 pl-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="other_filter.from_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">From</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6 pl-1 pr-0">
                                                                            <div class="form-group has-float-label">
                                                                                <input type="date" class="form-control" v-model="other_filter.to_date">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">To</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-12 p-0 text-right">
                                                                            <button class="btn btn-sm btn-danger" type="button" @click="other_filter.from_date=null;other_filter.to_date=null;">Clear</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                            </tr>
                                            <tr v-for="(item, i) in othersData" :key="i">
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
                            <template v-else-if="['low_cut_percent','high_wastage','cut_complete','increase_in_consumption','decrease_in_consumption'].includes(modal_title)">
                                <table class="table table-bordered table-hover table-sm custom-table"
                                                    border="1" style="width:100%;">
                                    <thead>
                                        <tr class="bg-primary sticky-head">
                                            <th style="text-align: center;" rowspan="2">SL</th>
                                            <th style="text-align: center;" rowspan="2">Unit</th>
                                            <th style="text-align: center;" rowspan="2">Buyer</th>
                                            <th style="text-align: center;" rowspan="2">Style</th>
                                            <th style="text-align: center;" rowspan="2">Order</th>
                                            <th style="text-align: center;" rowspan="2">Order Qty</th>
                                            <th style="text-align: center;" rowspan="2">Color</th>
                                            <th style="text-align: center;" rowspan="2">Color Qty (Pcs)
                                            </th>
                                            <th style="text-align: center;" rowspan="2">Cutting Qty (%)
                                                (Pcs)</th>
                                            <th style="text-align: center;" rowspan="2">Approve Cutting
                                                (%)</th>
                                            <th style="text-align: center;" rowspan="2">Bulk
                                                <br>Consumption</th>
                                            <th style="text-align: center;" rowspan="2">Required Qty
                                                (Yds)</th>
                                            <th style="text-align: center;" rowspan="2">Issued
                                                <br>Fabric Qty (Yds)</th>

                                            <th style="text-align: center;white-space: nowrap;"
                                                colspan="3">Cutting Breakdown</th>
                                            <th style="text-align: center;" rowspan="2">Actual
                                                <br>Fabric Qty (Yds)</th>
                                            <th style="text-align: center;white-space: nowrap;"
                                                colspan="4">Fabric usage Breakdown including Westage
                                                (Yds)</th>
                                            <th style="text-align: center;" rowspan="2">Cutting Qty
                                                (Pcs)</th>
                                            <th style="text-align: center;" rowspan="2">Achieve Cutting
                                                (%)</th>
                                            <th style="text-align: center;" rowspan="2">Achieve
                                                <br>Consumption</th>
                                            <th style="text-align: center;white-space: nowrap;"
                                                colspan="2">Return Fabric Qty (Yds)</th>
                                            <th style="text-align: center;" rowspan="2">Start Date</th>
                                            <th style="text-align: center;" rowspan="2">Close Date</th>
                                        </tr>
                                        <tr class="bg-primary sticky-head3">
                                            <th class="text-white" style="text-align: center;">No of Panel</th>
                                            <th class="text-white" style="text-align: center;">No of Defect</th>
                                            <th class="text-white" style="text-align: center;">Defect (%)</th>
                                            <th class="text-white" style="text-align: center;">Cutting</th>
                                            <th class="text-white" style="text-align: center;">Part Replace</th>
                                            <th class="text-white" style="text-align: center;">Unused Fabric</th>
                                            <th class="text-white" style="text-align: center;">Total</th>
                                            <th class="text-white" style="text-align: center;">End Bit > Bulk consumption</th>
                                            <th class="text-white" style="text-align: center;">Roll Fabric <br>Access/Short</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="detailsData.length > 0">
                                            <tr v-for="(oc,i) in detailsData" :key="i">
                                                <td style="text-align: center;">{{ i+1 }}</td>
                                                <td style="text-align: center;">
                                                    {{ attributes.units[oc.unit_id] }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{ attributes.buyers[oc.buyer_id] }}
                                                </td>
                                                <td style="text-align: left;white-space: nowrap;">
                                                    {{ oc.stl_no }}</td>
                                                <td style="text-align: center;white-space: nowrap;">
                                                    {{ oc.order_code }}</td>
                                                <td style="text-align: center;">{{ oc.order_qty }}</td>
                                                <td style="text-align: left;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;"
                                                    :title="oc.clr_name">{{ oc.clr_name }}</td>
                                                <td style="text-align: center;">{{ oc.clr_qty }}</td>
                                                <td style="text-align: center;">
                                                    {{ oc.total_plan_cut_qty }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{ oc.clr_qty_with_pct }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{ oc.consumption }}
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
                                                <td style="text-align: center;">
                                                    {{ (oc.replaced_qty).toFixed(2) }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{( oc.unused_end_bits).toFixed(2) }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{ (oc.total_fabric_used_qty).toFixed(2) }}
                                                </td>
                                                <td style="text-align: center;">
                                                    {{ (oc.total_cutting_qty).toFixed(2) }}
                                                </td>
                                                <td style="text-align: center;">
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
                                                <td style="text-align: center;color:red;">
                                                    {{ (oc.end_bit).toFixed(2) }}
                                                </td>
                                                <!-- <td style="text-align: center;">
                                                    {{
                                                        (parseFloat(oc.unusable_end_bits||0)+parseFloat(oc.end_bit||0)).toFixed(2)
                                                    }}
                                                </td> -->
                                                <td style="text-align: center;white-space: nowrap;">
                                                    {{
                                                        (oc.access_short).toFixed(2)
                                                    }}
                                                </td>
                                                <td style="text-align: center; white-space: nowrap;">
                                                    {{ dateFormat(oc.start_date) }}</td>
                                                <td style="text-align: center; white-space: nowrap;">
                                                    {{ dateFormat(oc.close_date) }}</td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="25" style="text-align: center;color: red;">
                                                    No Data Available</td>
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
        <!-- End:: Details Modal-->
        <LaysheetDetails v-if="actualQtyModal" :item="actualQtyData" @hideModal="actualQtyModal = false" />
        <OrderPODetails v-if="orderPoDetailsModal" :item="order_po_flag === 1 ? closed_order_data : pending_order_data" @hideModal="orderPoDetailsModal = false" />
    </div>
</template>

<script>
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);
import LaysheetDetails from './LaysheetDetails.vue';
import OrderPODetails from './OrderPODetails.vue';

export default {
    name:"FabricDashboard",
    components:{LaysheetDetails,OrderPODetails},
    data() {
        return {
            image_src:null,
            actualQtyModal:false,
            orderPoDetailsModal:false,
            actualQtyData:{},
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
            closed_order_data:[],
            pending_order_data:[],
            cut_summary_data:[],
            low_cut_percent:[],
            high_wastage:[],
            increase_in_consumption:[],
            decrease_in_consumption:[],
            storeSummaryLoader:false,
            storeStockLoader:false,
            cutSummaryLoader:false,
            detailsModal:false,
            loader:true,
            detailsData:[],
            modal_title:'',
            type:'',
            markerHighEfficiencyChartData: [],
            markerLowEfficiencyChartData: [],
            fabricUtilizedPieChartData: [
                { value: 0, name: 'Utilized'},
                { value: 0, name: 'Wastage'}
            ],
            wastageSummaryPieChartData: [
                { value: 0, name: 'Unused'},
                { value: 0, name: 'Replaced'},
                { value: 0, name: 'Endloss'},
            ],
            loader1:false,
            loader2:false,
            loader3:false,
            receive_filter:{
                supplier:null,
                buyer:null,
                challan_no:null,
                stl_no:null,
                se_id:null,
                pi_no:null,
                lc_number:null,
                order_code:null,
                file_no:null,
                item_name:null,
                color:null,
                art_name:null,
                gate_in_code:null,
                from_receive_date:null,
                to_receive_date:null,
                from_pcd:null,
                to_pcd:null,
                from_order_delivery_date:null,
                to_order_delivery_date:null
            },
            other_filter:{
                b_id:null,
                reference_no:null,
                stl_no:null,
                order_code:null,
                clr_name:null,
                from_order_delivery_date:null,
                to_order_delivery_date:null,
                from_date:null,
                to_date:null
            },
            cutting_laysheets:[],
            order_po_flag:null
        }
    },
    props:['attributes'],
    created(){
        this.fields.unit_id = this.attributes.default_unit;
        this.fields.summary_month = this.attributes.current_month;
        this.fields.cut_start_month = this.attributes.current_month;
        this.fields.cut_complete_month = this.attributes.current_month;
        this.fields.cut_summary_month = this.attributes.current_month;
        this.image_src = window.location.origin;
    },
    mounted() {
        this.fetchAll();
    },
    computed:{
        receivedDetailsData()
        {
            let receivedData = JSON.parse(JSON.stringify(this.detailsData));
            return  Object.values(receivedData).filter(order => {
                            const matchesOrderFields = (
                            (!this.receive_filter.supplier || order.supplier.includes(this.receive_filter.supplier)) &&
                            (!this.receive_filter.buyer || order.buyer.includes(this.receive_filter.buyer)) &&
                            (!this.receive_filter.challan_no || order.challan_no.includes(this.receive_filter.challan_no)) &&
                            (!this.receive_filter.stl_no || order.stl_no.includes(this.receive_filter.stl_no)) &&
                            (!this.receive_filter.se_id || order.se_id.includes(this.receive_filter.se_id)) &&
                            (!this.receive_filter.pi_no || order.pi_no.includes(this.receive_filter.pi_no)) &&
                            (!this.receive_filter.lc_number || order.lc_number.includes(this.receive_filter.lc_number)) &&
                            (!this.receive_filter.order_code || order.order_code.includes(this.receive_filter.order_code)) &&
                            (!this.receive_filter.file_no || order.file_no.includes(this.receive_filter.file_no)) &&
                            (!this.receive_filter.item_name || order.item_name.includes(this.receive_filter.item_name)) &&
                            (!this.receive_filter.color || order.color.includes(this.receive_filter.color)) &&
                            (!this.receive_filter.art_name || order.art_name.includes(this.receive_filter.art_name)) &&
                            (!this.receive_filter.gate_in_code || order.gate_in_code.includes(this.receive_filter.gate_in_code)) &&
                            (!this.receive_filter.from_receive_date || new Date(order.receive_date) >= new Date(this.receive_filter.from_receive_date)) &&
                            (!this.receive_filter.to_receive_date || new Date(order.receive_date) <= new Date(this.receive_filter.to_receive_date)) &&
                            (!this.receive_filter.from_pcd || new Date(order.pcd) >= new Date(this.receive_filter.from_pcd)) &&
                            (!this.receive_filter.to_pcd || new Date(order.pcd) <= new Date(this.receive_filter.to_pcd)) &&
                            (!this.receive_filter.from_order_delivery_date || new Date(order.order_delivery_date) >= new Date(this.receive_filter.from_order_delivery_date)) &&
                            (!this.receive_filter.to_order_delivery_date || new Date(order.order_delivery_date) <= new Date(this.receive_filter.to_order_delivery_date))
                            );

                            if (!matchesOrderFields) {
                                return false;
                            }
                            return true;
                        });
        },
        othersData()
        {
            let othersData = JSON.parse(JSON.stringify(this.detailsData));
            return  Object.values(othersData).filter(order => {
                            const matchesOrderFields = (
                            (!this.other_filter.b_id || order.b_id.includes(this.other_filter.b_id)) &&
                            (!this.other_filter.reference_no || order.reference_no.includes(this.other_filter.reference_no)) &&
                            (!this.other_filter.stl_no || order.stl_no.includes(this.other_filter.stl_no)) &&
                            (!this.other_filter.order_code || order.order_code.includes(this.other_filter.order_code)) &&
                            (!this.other_filter.clr_name || order.clr_name.includes(this.other_filter.clr_name)) &&

                            (!this.other_filter.from_date || new Date(order.date) >= new Date(this.other_filter.from_date)) &&
                            (!this.other_filter.to_date || new Date(order.date) <= new Date(this.other_filter.to_date)) &&
                            (!this.other_filter.from_order_delivery_date || new Date(order.order_delivery_date) >= new Date(this.other_filter.from_order_delivery_date)) &&
                            (!this.other_filter.to_order_delivery_date || new Date(order.order_delivery_date) <= new Date(this.other_filter.to_order_delivery_date))
                            );

                            if (!matchesOrderFields) {
                                return false;
                            }
                            return true;
                        });
        },
        buyerList()
        {
            return Object.entries(this.attributes.buyers).map(([id, name]) => ({ id, name }));
        }
    },
    methods:{
        showActualQtyDetails(oc)
        {
            this.actualQtyModal = true;
            this.actualQtyData = {...oc,cutting_laysheets:this.cutting_laysheets[oc.order_color],laysheet_data:[]};
        },
        resetFilter()
        {
            this.receive_filter={
                supplier:null,
                buyer:null,
                challan_no:null,
                stl_no:null,
                se_id:null,
                pi_no:null,
                lc_number:null,
                order_code:null,
                file_no:null,
                item_name:null,
                color:null,
                art_name:null,
                gate_in_code:null,
                from_receive_date:null,
                to_receive_date:null,
                from_pcd:null,
                to_pcd:null,
                from_order_delivery_date:null,
                to_order_delivery_date:null
            };
            this.other_filter = {
                b_id:null,
                reference_no:null,
                stl_no:null,
                order_code:null,
                clr_name:null,
                from_order_delivery_date:null,
                to_order_delivery_date:null,
                from_date:null,
                to_date:null
            };

        },
        fetchAll()
        {
            this.loader = true;
            this.storeSummaryData();
            this.storeStockData();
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
                    this.loader1 = false;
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
                    has_incomplete:true
                }
            })
            .then(response => {
                this.loader2 = false;
                this.storeStockLoader = false;
                this.stock_summary_data = response.data.summary;
            })
            .catch(error => {
                console.error('API error:', error);
            });
        },
        // cutStartData()
        // {
        //     if(this.fields.cut_start_month)
        //     {
        //         this.cutStartLoader = true;
        //         axios.get('/fabric-usage-dashboard-data', {
        //             params: {
        //                 unit_id: this.fields.unit_id,
        //                 cut_start_month: this.fields.cut_start_month,
        //                 type: 'cut_start'
        //             }
        //         })
        //         .then(response => {
        //             this.cutStartLoader = false;
        //             this.cut_start_data = response.data;
        //         })
        //         .catch(error => {
        //             console.error('API error:', error);
        //         });
        //     }
        // },
        // cutCompleteData()
        // {
        //     if(this.fields.cut_complete_month)
        //     {
        //         this.cutCompleteLoader = true;
        //         axios.get('/fabric-usage-dashboard-data', {
        //             params: {
        //                 unit_id: this.fields.unit_id,
        //                 cut_complete_month: this.fields.cut_complete_month,
        //                 type: 'cut_complete'
        //             }
        //         })
        //         .then(response => {
        //             this.cutCompleteLoader = false;
        //             this.cut_complete_data = response.data;
        //         })
        //         .catch(error => {
        //             console.error('API error:', error);
        //         });
        //     }
        // },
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
                .then((response) => {

                    this.cutSummaryLoader = false;
                    this.cut_summary_data = response.data.summary;
                    this.low_cut_percent = response.data.low_cut_percent;
                    this.high_wastage = response.data.high_wastage;
                    this.cut_complete_data = response.data.cut_complete;
                    this.closed_order_data = response.data.closed_order_data;
                    this.pending_order_data = response.data.pending_order_data;
                    this.increase_in_consumption = response.data.increase_in_consumption;
                    this.decrease_in_consumption = response.data.decrease_in_consumption;
                    this.cutting_laysheets = response.data.cutting_laysheets;
                    //Cutting Bar Chart Data Assign
                    // this.fabricUtilizedPieChartData[0].value = this.cut_summary_data.closed_order > 0 ?  (100 - parseFloat(this.cut_summary_data.wastage_pct || 0)) : 0;
                    // this.fabricUtilizedPieChartData[1].value = parseFloat(this.cut_summary_data.wastage_pct || 0);
                    this.fabricUtilizedPieChartData[0].value = Math.round(parseFloat(this.cut_summary_data.total_fabric_used_qty || 0));
                    this.fabricUtilizedPieChartData[1].value = Math.round(parseFloat(this.cut_summary_data.totoal_wastage_fabric || 0));

                    // const wastageQty = parseFloat(this.cut_summary_data.wastage_fabric||0)+parseFloat(this.cut_summary_data.replaced_qty||0)+parseFloat(this.cut_summary_data.unused_end_bits||0);
                    this.wastageSummaryPieChartData[0].value = Math.round(parseFloat(this.cut_summary_data.unused_end_bits||0));
                    this.wastageSummaryPieChartData[1].value = Math.round(parseFloat(this.cut_summary_data.replaced_qty||0));
                    this.wastageSummaryPieChartData[2].value = Math.round(parseFloat(this.cut_summary_data.wastage_fabric||0));

                    this.markerHighEfficiencyChartData = response.data.high_marker_efficiency;
                    this.markerLowEfficiencyChartData = response.data.low_marker_efficiency;
                    this.loader = false;
                    setTimeout(() => {

                        this.fabricUtilizedPieChart();
                        this.wastageSummaryPieChart();
                        this.markerHighEfficiencyBarChart();
                        this.markerLowEfficiencyBarChart();
                    }, 1000);
                })
                .catch(error => {
                    console.error('API error:', error);
                });
            }
        },
        markerHighEfficiencyBarChart() {
            this.chart = echarts.init(this.$refs.markerHighEfficiencyBarChart);

            const option = {
                tooltip: {
                    trigger: "axis",
                    axisPointer: { type: "shadow" },
                    position: function (point, params, dom, rect, size) {
                        return [size.viewSize[0] - size.contentSize[0] - 10, point[1]];
                    },
                    formatter: (params) => {
                        let data = params[0].data; // Get the current data point
                        let item = this.markerHighEfficiencyChartData[params[0].dataIndex]; // Get full item details
                        return `
                            <b>Order Code:</b> ${item.order_code} <br/>
                            <b>Efficiency:</b> ${item.marker_efficiency}% <br/>
                            <b>Style No:</b> ${item.stl_no} <br/>
                            <b>Garment Type:</b> ${item.garment_type}
                        `;
                    }
                },
                grid: {
                    left: "3%",
                    right: "3%",
                    bottom: "10%",
                    containLabel: true
                },
                xAxis: {
                    type: "category",
                    data: this.markerHighEfficiencyChartData.map(item => item.order_code),
                    axisLabel: {
                        rotate: 45, // Rotates labels for better visibility
                        interval: 0 // Shows all labels
                    }
                },
                yAxis: {
                    type: "value",
                    name: "Efficiency (%)",
                    min: 0, // Adjusted scale for better readability
                    max: 100
                },
                series: [
                    {
                        name: "Marker Efficiency",
                        type: "bar",
                        data: this.markerHighEfficiencyChartData.map(item => item.marker_efficiency),
                        itemStyle: {
                            color: "#C0CA33"
                        },
                        barWidth: "50%", // Adjust bar width for better visibility
                        label: {
                            show: true,
                            position: "top",
                            formatter: "{c}%" // Show efficiency percentage
                        }
                    }
                ]
            };

            this.chart.setOption(option);

        },
        markerLowEfficiencyBarChart() {
            this.chart = echarts.init(this.$refs.markerLowEfficiencyBarChart);

            const option = {
                tooltip: {
                    trigger: "axis",
                    axisPointer: { type: "shadow" },
                    formatter: (params) => {
                        let data = params[0].data; // Get the current data point
                        let item = this.markerLowEfficiencyChartData[params[0].dataIndex]; // Get full item details

                        return `
                            <b>Order Code:</b> ${item.order_code} <br/>
                            <b>Efficiency:</b> ${item.marker_efficiency}% <br/>
                            <b>Style No:</b> ${item.stl_no} <br/>
                            <b>Garment Type:</b> ${item.garment_type}
                        `;
                    }
                },
                grid: {
                    left: "3%",
                    right: "3%",
                    bottom: "10%",
                    containLabel: true
                },
                xAxis: {
                    type: "category",
                    data: this.markerLowEfficiencyChartData.map(item => item.order_code),
                    axisLabel: {
                        rotate: 45, // Rotates labels for better visibility
                        interval: 0 // Shows all labels
                    }
                },
                yAxis: {
                    type: "value",
                    name: "Efficiency (%)",
                    min: 0, // Adjusted scale for better readability
                    max: 100
                },
                series: [
                    {
                        name: "Marker Efficiency",
                        type: "bar",
                        data: this.markerLowEfficiencyChartData.map(item => item.marker_efficiency),
                        itemStyle: {
                            color: "#ef5350" // Red color
                        },
                        barWidth: "50%", // Adjust bar width for better visibility
                        label: {
                            show: true,
                            position: "top",
                            formatter: "{c}%" // Show efficiency percentage
                        }
                    }
                ]
            };

            this.chart.setOption(option);

        },
        fabricUtilizedPieChart() {
            const pieChartContainer = this.$refs.fabricUtilizedPieChart;
            if (!pieChartContainer) {
                console.error("Pie chart container is not available.");
                return;
            }
            const chart = echarts.init(pieChartContainer);
            const options = {
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} <br />({d}%)',
                },
                legend: {
                    orient: 'horizontal',
                    left: 'center',
                    bottom: '10%', // Add some space between the chart and the legend
                    itemGap: 20, // Adjust spacing between legend items
                    data: this.fabricUtilizedPieChartData.map(item => item.name),
                },
                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: '70%', // Full pie chart (not donut)
                        center: ['50%', '45%'], // Adjust position to create space for legend
                        data: this.fabricUtilizedPieChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            formattedValue: this.numberFormat(item.value),
                        })),
                        label: {
                            show: true,
                            formatter: params => `${params.percent}% (${Math.round(params.value)} Yds)`,
                            position: 'inside',
                            color: '#000',
                            fontWeight: 'bold',
                            align: 'center',         // Align text properly outside the chart
                            padding: [5,5],
                            fontSize: 14,
                            // overflow: 'truncate',  // Ensures the text is truncated if it's too long
                            // width: 150,            // Sets a fixed width for the label
                            // ellipsis: '...',       // Adds ellipsis if the text is truncated
                            overflow: 'none', // Ensure the full label is displayed
                            backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                            borderRadius: 5, // Rounded corners for the background
                            borderWidth: 0.2, // Border width
                            borderColor: 'rgba(0, 0, 0, 0.5', // Border color
                            distance: 10,
                        },
                        labelLine: {
                            show: true,
                            length: 20,   // Adjust the line length from the pie slice
                            length2: 20,  // Adjust the horizontal line length to make more space for the label
                        },
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)',
                            },
                        },
                        color: ['#C0CA33', '#ef5350'],
                         // Add animation properties
                        animation: true, // Enable animation
                        animationDuration: 1000, // Animation duration in milliseconds
                        animationEasing: 'bounceOut', // Easing effect for the animation
                        animationType: 'scale', // Animation type (scale, expansion)
                        animationTypeUpdate: 'expansion', // Animation update type
                    },
                ],
            };

            chart.setOption(options);
        },
        wastageSummaryPieChart() {
            const pieChartContainer = this.$refs.wastageSummaryPieChart;
            if (!pieChartContainer) {
                console.error("Pie chart container is not available.");
                return;
            }
            const chart = echarts.init(pieChartContainer);
            const options = {
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} <br />({d}%)',
                },
                legend: {
                    orient: 'horizontal',
                    left: 'center',
                    bottom: '10%', // Add some space between the chart and the legend
                    itemGap: 20, // Adjust spacing between legend items
                    data: this.wastageSummaryPieChartData.map(item => item.name),
                },
                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: '70%', // Full pie chart (not donut)
                        center: ['50%', '45%'], // Adjust position to create space for legend
                        data: this.wastageSummaryPieChartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            formattedValue: this.numberFormat(item.value),
                        })),
                        label: {
                            show: true,
                            formatter: params => `${params.percent}% (${Math.round(params.value)} Yds)`,
                            position: 'inside',
                            color: '#000',
                            fontWeight: 'bold',
                            align: 'center',         // Align text properly outside the chart
                            padding: [5,5],
                            fontSize: 14,
                            // overflow: 'truncate',  // Ensures the text is truncated if it's too long
                            // width: 150,            // Sets a fixed width for the label
                            // ellipsis: '...',       // Adds ellipsis if the text is truncated
                            overflow: 'none', // Ensure the full label is displayed
                            backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                            borderRadius: 5, // Rounded corners for the background
                            borderWidth: 0.2, // Border width
                            borderColor: 'rgba(0, 0, 0, 0.5', // Border color
                            distance: 10,
                        },
                        labelLine: {
                            show: true,
                            length: 20,   // Adjust the line length from the pie slice
                            length2: 20,  // Adjust the horizontal line length to make more space for the label
                        },
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)',
                            },
                        },
                        color: ['#ef5350', '#607D8B', '#C0CA33'],
                         // Add animation properties
                        animation: true, // Enable animation
                        animationDuration: 1000, // Animation duration in milliseconds
                        animationEasing: 'bounceOut', // Easing effect for the animation
                        animationType: 'scale', // Animation type (scale, expansion)
                        animationTypeUpdate: 'expansion', // Animation update type
                    },
                ],
            };

            chart.setOption(options);
        },
        detailsModalData(title,type=null)
        {
            this.modal_title = title;
            this.type = type;
            if(title === 'store_summary_details')
            {
                this.detailsData = this.summary_data[type];
            }
            // else if(title === 'cut_start_details')
            // {
            //     this.detailsData = this.cut_start_data;
            // }else if(title === 'cut_complete_details')
            // {
            //     this.detailsData = this.cut_complete_data;
            // }
            this.resetFilter();
            this.detailsModal = true;
        },
        showCuttingDetails(title,index =null)
        {
            this.modal_title = title;
            if(title === 'low_cut_percent')
            {
                this.detailsData = parseInt(index) >= 0 ? this.low_cut_percent.filter((item,idx) => idx === index) : this.low_cut_percent;
            }else if(title === 'high_wastage')
            {
                this.detailsData = parseInt(index) >= 0 ? this.high_wastage.filter((item,idx) => idx === index) : this.high_wastage;
            }else if(title === 'increase_in_consumption')
            {
                this.detailsData = parseInt(index) >= 0 ? this.increase_in_consumption.filter((item,idx) => idx === index) : this.increase_in_consumption;
            }else if(title === 'decrease_in_consumption')
            {
                this.detailsData = parseInt(index) >= 0 ? this.decrease_in_consumption.filter((item,idx) => idx === index) : this.decrease_in_consumption;
            }else if(title === 'cut_complete')
            {
                this.detailsData = this.cut_complete_data;
            }
            this.resetFilter();
            this.detailsModal = true;
        },
        excelDownload() {
            // var myBlob =  new Blob( [$("#report-section-fixed").html()] , {type:'application/vnd.ms-excel'});
            // var url = window.URL.createObjectURL(myBlob);
            // var a = document.createElement("a");
            // document.body.appendChild(a);
            // a.href = url;
            // a.download = this.modal_title+".xls";
            // a.click();
            // setTimeout(function() {window.URL.revokeObjectURL(url);},0);

            this.$nextTick(() => {
                let reportSection = document.querySelector(`#report-section-fixed`);

                if (!reportSection) {
                    console.error("Report section not found for:", this.activeTab);
                    return;
                }

                // Clone the report section to avoid modifying the original
                let clonedReport = reportSection.cloneNode(true);

                // Remove all rows with class 'sticky-head2'
                clonedReport.querySelectorAll(".sticky-head4").forEach(row => row.remove());

                // Convert the cleaned-up HTML to a Blob
                var myBlob = new Blob([clonedReport.innerHTML], { type: "application/vnd.ms-excel" });
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = this.modal_title+".xls";
                a.click();
                setTimeout(() => window.URL.revokeObjectURL(url), 0);
            });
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
        },
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
        },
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
.sticky-head3{
    position: sticky;
    top: 32px;
    background: #089bab;
    color: white;
    z-index: 999;
}
.sticky-head4{
    position: sticky;
    top: 56px;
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
.icon-shape{
    width: 25px;
    height: 25px;
    text-align: center;
    font-size: 14px;
}
.date{
    border-bottom: 1px solid #d7dbda !important;
    border-radius: 0;
    border-top: 0;
    border-left: 0;
    border-right: 0;
}
</style>

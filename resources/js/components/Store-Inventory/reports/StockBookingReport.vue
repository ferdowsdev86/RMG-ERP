<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12">
                <div class="panel panel-info">
                    <v-app>
                        <v-main>
                            <v-row>
                                <v-col>
                                    <div class="panel-heading" style="position:relative;">
                                        <v-card-title class="custom-header">
                                            Stock Booking Report
                                        </v-card-title>
                                        <div class="btn-group column-hide-show" role="group" style="position:absolute; right:10px; top:10px;">
                                            <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="lar la-eye-slash"></i>
                                            </button>
                                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px" @click.stop>
                                                <div class="dropdown-item">
                                                    <h6 class="bold">
                                                        You can show or hide your specific column
                                                    </h6>
                                                </div>
                                                <hr>
                                                <div class="dropdown-item scroll">
                                                    <div class="row pt-2">
                                                        <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in availableColumn" :key="column_index" style="padding-bottom: 0px; padding-top: 3px">
                                                            <h6 :style="column.isDisabled ? 'text-decoration: line-through;' : ''">{{ column.name }}</h6>
                                                            <div
                                                                class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                                <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible; reflectOnCheckbox(column_index)" :id="column_index" :checked="column.isVisible" :disabled="column.isDisabled">
                                                                <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="dropdown-item">
                                                    <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">
                                                        Clear
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-md-2 pb-0" style="max-width: 11.666667%;">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <v-select
                                                        v-model="fields.unit"
                                                        label="label"
                                                        :reduce="unit => unit.value"
                                                        :filterable="false"
                                                        :options="attributes.units"
                                                        id="unit"
                                                        placeholder="Unit"
                                                    >
                                                    </v-select>
                                                    <label for="unit">Unit</label>
                                                </div>
                                            </div>

                                            <div class="col-md-2 pb-0" style="max-width: 11.666667%;">
                                                <div class="form-group has-float-label has-required select-search-group">
                                                    <v-select
                                                        v-model="fields.category"
                                                        label="label"
                                                        :reduce="category => category.value"
                                                        :filterable="false"
                                                        :options="attributes.categories"
                                                        id="category"
                                                        placeholder="Category"
                                                        @change="onCategoryChange($event, fields.category)"

                                                    >
                                                    </v-select>
                                                    <label for="category">Category</label>
                                                </div>
                                            </div>
<!--
                                            <div class="col-md-1">
                                                <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative; margin-top: -8px;">
                                                    <input type="checkbox" id="has_incomplete" class="custom-control-input bg-primary unit" v-model="fields.has_incomplete" @change="incompleteToggle()" value="1">
                                                    <label for="has_incomplete" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">In&nbsp;process</span></label>
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative; margin-top: -8px;">
                                                    <input type="checkbox" id="has_inventory" class="custom-control-input bg-primary unit" v-model="fields.has_inventory" @change="inventoryToggle()" value="1">
                                                    <label for="has_inventory" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Inventory</span></label>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative; margin-top: -8px;">
                                                    <input type="checkbox" id="has_stock" class="custom-control-input bg-primary unit" v-model="fields.has_stock" @change="stockToggle()" value="1">
                                                    <label for="has_stock" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Stock</span></label>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative; margin-top: -8px;">
                                                    <input type="checkbox" id="has_leftover" class="custom-control-input bg-primary unit" v-model="fields.has_leftover" @change="leftoverToggle()" value="1">
                                                    <label for="has_leftover" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Leftover</span></label>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative; margin-top: -8px;">
                                                    <input type="checkbox" id="has_receive" class="custom-control-input bg-primary unit" v-model="fields.has_receive" @change="receiveToggle()" value="1">
                                                    <label for="has_receive" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Receive</span></label>
                                                </div>
                                            </div>

                                            <div class="col-md-1">
                                                <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative; margin-top: -8px;">
                                                    <input type="checkbox" id="has_booking" class="custom-control-input bg-primary unit" v-model="fields.has_booking" @change="bookingToggle()" value="1">
                                                    <label for="has_booking" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Booking</span></label>
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="custom-control custom-checkbox custom-checkbox-color-check text-center" style="position: relative; margin-top: -8px;">
                                                    <input type="checkbox" id="has_issue" class="custom-control-input bg-primary unit" v-model="fields.has_issue" @change="issueToggle()" value="1">
                                                    <label for="has_issue" class="custom-control-label"><span style="position: absolute; top: 0.30rem;">Issue</span></label>
                                                </div>
                                            </div> -->



                                            <div class="col-md-2 pb-0" style="flex: 1 0 18.66666667%; max-width: 24.666667%;">
                                                <div class="form-group text-center pull-right">
                                                    <button type="button" class="btn btn-sm btn-success" @click="getReport('web', 1, true);" ref="generate"><i class="fa fa-cogs" aria-hidden="true"></i>Get Data</button>
                                                    &nbsp;&nbsp; &nbsp;&nbsp;
                                                    <!-- <button type="button" class="btn btn-sm btn-success" @click="getStockReport('web', 1, true);" ref="generate"><i class="fa fa-cogs" aria-hidden="true"></i>Stock Summary</button> -->
                                                    &nbsp;&nbsp; &nbsp;&nbsp;


                                                    <button  @click="getReport('excel')" target="_blank" class="btn btn-sm btn-primary hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download">
                                                        <i class="fa fa-file-excel-o" style="font-size: larger;"></i>
                                                    </button>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">

                                            <div class="table-responsive">
                                                <template>
                                                    <table class="table table-striped table-bordered  table-hover table-fixed item-table-head">
                                                        <thead>
                                                            <tr class="bg-primary">
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">SL</th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" >
                                                                    <input type="text" v-model="search.buyer" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="buyer" />

                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" >
                                                                    <input type="text" v-model="search.supplier" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Supplier" />

                                                                </th>

                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" >
                                                                    <input type="text" v-model="search.unit" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Unit" />

                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); width: 120px; position: relative; padding: 5px 3px;" >
                                                                    <input type="text" v-model="search.order_code" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Order Code" />
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%); width: 120px; position: relative; padding: 5px 3px;" >
                                                                    <input type="text" v-model="search.booking_id" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Booking ID" />
                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" >
                                                                    <input type="text" v-model="search.order_qty" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="order qty" />
                                                                </th>

                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">
                                                                    <input type="text" v-model="search.style" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="style" />

                                                                </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" >
                                                                    <input type="text" v-model="search.article" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="article" />

                                                                </th>


                                                                <th class="vertical-align" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" >
                                                                    <input type="text" v-model="search.item_name" style="width: 69px;" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Item" />
                                                                    </th>
                                                                <th class="vertical-align" rowspan="2" style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)">
                                                                    <input type="text" v-model="search.description" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Description" />
                                                                </th>
                                                                <th class="vertical-align"  style="background: linear-gradient(to right, #089bab 0, #0db5c8 100%)" >UOM</th>
                                                                <!-- <th class="vertical-align">
                                                                    <input type="text" v-model="search.subject_id" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Subject" />
                                                                    </th> -->
                                                                <!-- <th class="vertical-align">Subject Type</th> -->
                                                                <!-- <th class="vertical-align">
                                                                    <input type="text" v-model="search.booking_type" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Booking Type" />
                                                                    </th> -->
                                                                <th class="vertical-align" >Status</th>
                                                                <th class="vertical-align" >Booking Qty</th>
                                                                <th class="vertical-align" >Delivered Qty</th>
                                                                <th class="vertical-align">
                                                                    <input type="text" v-model="search.created_by" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Created By" />
                                                                    </th>
                                                                <th class="vertical-align">
                                                                    Created At
                                                                    <!-- <input type="text" v-model="search.created_at" @keyup.enter="getReport('web', 1, true)" class="form-control bg-white" placeholder="Created At" /> -->
                                                                </th>
                                                            </tr>

                                                        </thead>
                                                        <tbody v-if="loading" style="position: relative; width: 100%; height: 400px;">
                                                            <div class="animationLoading" id="report" style="width: 100%;position: absolute;">
                                                                <div id="container-loader">
                                                                    <div id="one"></div>
                                                                    <div id="two"></div>
                                                                    <div id="three"></div>
                                                                </div>
                                                                <div id="four"></div>
                                                                <div id="five"></div>
                                                                <div id="six"></div>
                                                                <div id="seven"></div>
                                                            </div>
                                                        </tbody>
                                                        <tbody v-else>
                                                            <template>
                                                                <template v-if="tableData.length > 0">
                                                                    <tr v-for="(data, key) in tableData" :key="key">
                                                                        <td>  {{ key+1 }} </td>
                                                                            <!-- {{ (meta.current_page * meta.per_page) - meta.per_page + key + 1  }} -->
                                                                        <td class="text-center"  style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.buyer">{{ data.buyer }}</td>
                                                                        <td class="text-center"  style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.buyer">{{ data.mr_supplier_sup_id }}</td>
                                                                        <td class="text-center" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.unit">{{ data.unit }}</td>
                                                                        <td class="text-center"  style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.order_code">{{ data.order_code }}</td>
                                                                        <td class="text-center"  style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.mr_booking_id">
                                                                            <a :href="'/merch/order_po_booking/booking_report/' + data.mr_booking_id" target="_blank">{{ data.mr_booking_id }}</a>
                                                                        </td>

                                                                        <td class="text-center" >{{ numberFormat(data.order_qty, 0, '.', ',') }}</td>
                                                                        <td class="text-center" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.color">{{ data.stl_no }}</td>
                                                                        <td class="text-center"  style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.stl_no">{{ data.art_name }}</td>
                                                                        <!-- <td class="text-center"  style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.sup_name">{{ data.sup_name }}</td> -->
                                                                        <td class="text-center"  style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px; background-color: white;" :title="data.item_name">
                                                                                {{ data.item_name }}
                                                                        </td>
                                                                        <td class="text-left"  style=" max-width: 200px; background-color: white;" >
                                                                                <p class="mb-0" v-for="descriptions in data.description"> <span v-html="descriptions"> </span> </p>
                                                                        </td>
                                                                        <td class="text-center" > {{ data.uom }}</td>

                                                                        <!-- <td class="text-center">{{ data.subject_id}}</td> -->
                                                                        <!-- <td class="text-left" >{{ data.subject_type }}</td> -->
                                                                        <!-- <td class="text-center" >{{ data.booking_type}}</td> -->
                                                                        <td class="text-center" >{{ data.delivery_status }}</td>
                                                                        <td v-if="data.json_data" class="text-center  btn-success"  @click="bookingQtyView(data.json_data)" >{{ data.booking_qty }}</td>
                                                                        <td v-else class="text-center">{{ data.booking_qty }}</td>
                                                                        <td class="text-center" >{{data.delivered_qty }}</td>
                                                                        <td class="text-center" >{{data.created_by }}</td>
                                                                        <td class="text-center" >{{data.created_at }}</td>
                                                                    </tr>
                                                                </template>
                                                                <tr v-else>
                                                                    <td colspan="24" class="text-center">
                                                                        <div class="alert alert-primary" role="alert">
                                                                            <div class="iq-alert-text">{{ fallbackMessge }} </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </template>

                                            </div>

                                            <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getPaginate"/>
                                        </div>
                                    </div>

                                    <!-- </v-card> -->
                                </v-col>
                            </v-row>
                            <div id="splTrack-modal"  v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                                class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
                                <div class="modal-dialog modal-dialog-centered right-modal-width" role="document" >
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i></i> {{ modalTitle }}   </h5>
                                            <button type="button" class="close  text-white"  @click="dialog = false" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body" style="padding-top: 0;">
                                                <div class="modal-body" style="padding: 10px 0 0 0;">
                                                    <table class="table table-bordered table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center" scope="col text-center">Sl.No</th>
                                                                <th class="text-center" scope="col text-center">Roll</th>
                                                                <th class="text-center" scope="col text-center">QTY</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(data,i) in bookingList" :key="i">
                                                                <td class="text-center">{{ i+1 }}</td>
                                                                <td class="text-center">{{ data.roll }}</td>
                                                                <td class="text-center">{{ data.qty }}</td>
                                                            </tr>
                                                            <tr>
                                                                <th class="text-right" colspan="2"> Total</th>
                                                                <th class="text-center" >
                                                                    {{totalBooking(bookingList) }}
                                                                </th>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 text-right pt-3">
                                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- </v-container> -->
                        </v-main>

                    </v-app>
                </div>
            </div>
        </div>
    </div>


    <!-- /.page-content -->
</template>

<script>

    import { http } from "@/http";
    import Pagination from 'vue-pagination-2';
    import { Tooltip } from 'bootstrap';

    export default {
        name: "GateInToInventory",
        components: { Pagination },
        data() {
            return {
                url: window.location.origin,
                attributes:[],
                pageLoader: true,
                stockReportData:false,
                stockReportCategory:false,
                loading: false,
                viewType:'view',
                dialog: false,
                modalTitle:'',
                bookingList:[],
                roll_info:{
                    loading: false,
                    fields:{},
                    data:[],
                    summary:{},
                    packages: null,
                },
                tableData: [],
                summary: null,
                prev_request: null,
                tab_active:'',
                area_check:{
                    inventory:{
                        check: false,
                        data:[]
                    },
                    stock:{
                        check: false,
                        data:[]
                    },
                    leftover:{
                        check: false,
                        data:[]
                    },
                },
                fields: {
                    category: null,
                    unit: null,
                    has_incomplete: true,
                    has_inventory: true,
                    has_stock: true,
                    has_leftover: true,
                    has_receive: false,
                    has_issue: false,
                    has_booking: true,
                },
                links: {},
                meta: {
                    per_page: 14,
                    total: 0
                },
                page: 1,
                search: {
                    buyer: null,
                    mill: null,
                    order_code: null,
                    color: null,
                    style: null,
                    article: null,
                    pi: null,
                    package: null,
                    odr_qty: null,
                    ex_fty_date: null,
                    challan_no: null,
                    item_name: null,
                },
                dialog: false,
                dialogData: null,
                dialogLoading: false,
                dialogOpenFor: {},
                fabricInspectionData: null,
                fabricInspectionModal: false,
                emptyRoll:{
                    id:null,
                    fab_id:null,
                    art_id: '',
                    art_name: '',
                    clr_id: '',
                    clr_name: '',
                    item_id: '',
                    item_name: '',
                    lot_no: '',
                    order_id: '',
                    qty: 0,
                    remaining_qty: 0,
                    roll: null,
                    roll_stage: '',
                    shade: '',
                    shrinkage_group: '',
                    stage_name: '',
                    sup_roll_no: null,
                    width: '',
                    challan_no: '',
                },
                availableColumn: [
                { sl: 1, name: "Serial", isVisible: true, isDisabled: true },
                    { sl: 2, name: "Buyer", isVisible: true, isDisabled: false },
                    { sl: 3, name: "Mill", isVisible: true, isDisabled: false },
                    { sl: 4, name: "Order Unit", isVisible: true, isDisabled: false },
                    { sl: 5, name: "Order Code", isVisible: true, isDisabled: false },
                    { sl: 6, name: "Garment Ex-Factory", isVisible: true, isDisabled: false },
                    { sl: 7, name: "PCD", isVisible: false, isDisabled: false },
                    { sl: 8, name: "Order Qty.", isVisible: true, isDisabled: false },
                    { sl: 9, name: "Color", isVisible: true, isDisabled: false },
                    { sl: 10, name: "Style", isVisible: true, isDisabled: false },
                    { sl: 11, name: "Article", isVisible: true, isDisabled: false },
                    { sl: 12, name: "Composition", isVisible: false, isDisabled: false },
                    { sl: 13, name: "PI", isVisible: false, isDisabled: false },
                    { sl: 14, name: "Gate In", isVisible: false, isDisabled: false },
                    { sl: 15, name: "Challan", isVisible: false, isDisabled: false },
                    { sl: 16, name: "Package", isVisible: true, isDisabled: false },
                    { sl: 17, name: "Item", isVisible: true, isDisabled: false },
                    { sl: 18, name: "UOM", isVisible: true, isDisabled: false },
                    { sl: 19, name: "Aging", isVisible: true, isDisabled: false },
                    { sl: 20, name: "In Process", isVisible: true, isDisabled: false },
                    { sl: 21, name: "Inventory", isVisible: true, isDisabled: false },
                    { sl: 22, name: "Stock", isVisible: true, isDisabled: false },
                    { sl: 23, name: "Leftover", isVisible: true, isDisabled: false },
                    { sl: 24, name: "Receive", isVisible: true, isDisabled: false },
                    { sl: 25, name: "Issue", isVisible: true, isDisabled: false },
                    { sl: 26, name: "Receive Date", isVisible: true, isDisabled: false },
                    { sl: 26, name: "Claimed Yds.", isVisible: true, isDisabled: false },
                    { sl: 26, name: "Claimed Roll Count", isVisible: true, isDisabled: false },
                    { sl: 28, name: "Booking", isVisible: true, isDisabled: false },
                ],
                inprocessingRolls: {},
                displayFixNow: false,
                fixableData: null,
                displayFixModal: false,
                assignable: {
                    order_id: null,
                    clr_id: null,
                    art_id: null,
                },
                loadingFixNowModal: false,
                loadingFixNowPost: false,
                enablePrintStyle: false,
            };
        },
        // props: ["attributes"],
        computed: {
            fallbackMessge() {
                if (this.tableData.length == 0) {
                    return "No Data Found!";
                }

                return 'Please fill up the form and click on generate button to view report!'
            },
            orderNArticleAssignable() {
                let rolls = this.fixableData.inv_raw.filter(inv => inv.checked);

                return rolls.length > 0;
            },
            syncable() {
                if (this.tab_active == 'inventory') {
                    // console.log(Object.values(this.roll_info.data['inventory']));
                    return this.viewType == 'edit' && this.roll_info.fields.inventory_qty != Object.values(this.roll_info.data['inventory']).reduce(
                    (a, b) => a + parseFloat(b.remaining_qty),
                    0,
                    )
                }
                if (this.tab_active == 'stock') {
                    // console.log(Object.values(this.roll_info.data['stock']));
                    return this.viewType == 'edit' && this.roll_info.fields.stock_qty != Object.values(this.roll_info.data['stock']).reduce(
                    (a, b) => a + parseFloat(b.remaining_qty),
                    0,
                    )
                }
                if (this.tab_active == 'leftover') {
                    // console.log(Object.values(this.roll_info.data['leftover']));
                    return this.viewType == 'edit' && this.roll_info.fields.leftover != Object.values(this.roll_info.data['leftover']).reduce(
                    (a, b) => a + parseFloat(b.remaining_qty),
                    0,
                    )
                }
                return false;
            }
        },
        created() {
            this.loadAttributes();
        },
        mounted() {
            new Tooltip(this.$refs.tooltipButton, {
                placement: 'top',
                trigger: 'hover focus',
            });
        },
        methods: {
            async claim () {

                let checkedRolls = [];
                if (this.area_check.inventory.data.length > 0) {
                    _.merge(checkedRolls, Object.assign({}, this.area_check.inventory.data.map(d => d.roll)));
                }
                if (this.area_check.stock.data.length > 0) {
                    _.merge(checkedRolls, Object.assign({}, this.area_check.stock.data.map(d => d.roll)));
                }
                if (this.area_check.leftover.data.length > 0) {
                    _.merge(checkedRolls, Object.assign({}, this.area_check.leftover.data.map(d => d.roll)));
                }
                if (checkedRolls.length == 0) {
                    $.notify("Please select at least one roll", 'error');
                } else {

                    if (confirm("Are you sure you want to claimed the checked rolls?")) {
                        await http.post("/store_inventory/claim-rolls", {
                            rolls: checkedRolls,
                            unit: this.fields.unit
                        })
                        .then(res => {
                            if (res.status == 200) {
                                $.notify(res.data.message, res.data.status);

                                // _.forEach(checkedRolls, function (val, key) {
                                //     console.log(val)
                                //     let index = this.roll_info.data.inventory.findIndex(x => {
                                //          console.log(x.roll);
                                //         return x.roll == val
                                //     });

                                //         console.log("index inv" + index);
                                //     if (index !== -1) {
                                //         // Remove from inventory
                                //         this.roll_info.data.inventory.splice(index, 1);
                                //         return; // Exit the loop for this value
                                //     }

                                //     index = this.roll_info.data.stock.findIndex(x => x.roll == val);

                                //     if (index !== -1) {
                                //         // Remove from stock
                                //         this.roll_info.data.stock.splice(index, 1);
                                //         return; // Exit the loop for this value
                                //     }

                                //     index = this.roll_info.data.leftover.findIndex(x => x.roll == val);

                                //     if (index !== -1) {
                                //         // Remove from leftover
                                //         this.roll_info.data.leftover.splice(index, 1);
                                //         return; // Exit the loop for this value
                                //     }

                                //     // If not found in any of the arrays, do nothing (implicit).
                                // });

                                // if (this.area_check.inventory.data.length > 0) {
                                //     this.area_check.inventory.data = [];
                                // }
                                // if (this.area_check.stock.data.length > 0) {
                                //     this.area_check.stock.data = [];
                                // }
                                // if (this.area_check.leftover.data.length > 0) {
                                //     this.area_check.leftover.data = [];
                                // }

                                setTimeout(() => {
                                    this.$refs.generate.click();
                                    this.$refs.rightModalClose.click();
                                    // this.$refs.generate.click();
                                    this.$emit('hideModal');
                                }, 500);
                            }
                        })
                        .catch(err => {
                            if (err && err.response && err.response.data && err.response.data.status == 400) {
                                $.notify(err.response.data.message, err.response.data.status);
                            }
                        });
                    }
                }
            },

            bookingQtyView(data){
                this.bookingList = data;
                this.dialog = true;
                this.modalTitle = `Booking Lists`;
            },

            totalBooking: function (data) {
                return data.reduce((i, val) => {
                    return i + parseInt(val.qty);
                }, 0);
            },

            // goToBooking(id) {
            //     window.location.href = `/merch/order_po_booking/booking_report/${id}`;
            // },

            onCategoryChange(event, data) {
                console.log("Selected Category:", selectedValue);
            },

            loadAttributes() {
                this.pageLoader = true;
                axios.get(`/store_inventory/gate-in-to-inventory-attributes`)
                .then((response) => {
                    if(response.data.type == 'success'){
                        this.attributes = response.data.values;
                        this.pageLoader = false;
                        if(typeof this.$route.query.unit != 'undefined' && typeof this.$route.query.category != 'undefined' && this.$route.query.unit != null && this.$route.query.category != null){
                            this.fields.unit = parseInt(this.$route.query.unit);
                            this.fields.category = parseInt(this.$route.query.category);
                            this.getReport('web', 1, true);
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
            },
            async syncTotal(stockType) {
                if (this.roll_info.data[stockType].length == 0 && !this.canAny(['Sync As Zero'])) {
                    $.notify("You don't have permission to sync as zero!", 'error');
                } else {
                    let concent = confirm("Are you sure you want to update the " + stockType + " qty?");

                    if (concent) {
                        await http.patch('/store_inventory/sync-total', {'stock_type': stockType, 'stock_id': this.roll_info.fields.stock_id, 'rolls': this.roll_info.data[stockType]})
                            .then(res => {
                                if (res.status == 200) {
                                    $.notify(res.data.message, res.data.status);

                                    if (stockType == 'inventory') {
                                        this.roll_info.fields.inventory_qty = res.data.total
                                    }
                                    if (stockType == 'stock') {
                                        this.roll_info.fields.stock_qty = res.data.total
                                    }
                                    if (stockType == 'leftover') {
                                        this.roll_info.fields.leftover = res.data.total
                                    }
                                }
                            })
                            .catch(err => {
                                // if (err && err.response && err.response.data && err.response.data.message) {
                                //     $.notify(err.response.data.message, err.response.data.status);
                                // }
                                console.log(err)
                            })
                    }
                }
            },




            toggling(val, key) {
                // console.log(Object.values(Object.values(this.availableColumn)[key]), key);
                this.availableColumn[key].isVisible = val;
            },

            reflectOnCheckbox(index) {
                switch(index) {
                    case 19:
                        this.fields.has_incomplete = this.fields.has_incomplete ? false : true;
                        break;
                    case 20:
                        this.fields.has_inventory = this.fields.has_inventory ? false : true;
                        break;
                    case 21:
                        this.fields.has_stock = this.fields.has_stock ? false : true;
                        break;
                    case 22:
                        this.fields.has_leftover = this.fields.has_leftover ? false : true;
                        break;
                    case 23:
                        this.fields.has_receive = this.fields.has_receive ? false : true;
                        break;
                    case 24:
                        this.fields.has_issue = this.fields.has_issue ? false : true;
                        break;

                }
            },
            resetColumnHide() {
                this.availableColumn.map(item => {
                    return item.isVisible = true
                })
            },
            getPaginate(page) {
                this.getReport('web');
            },
            async getReport(action, page = false, c) {
                this.stockReportData = false;
                this.fields.has_inventory_summary = '';
                if(this.fields.category == 2){
                    this.stockReportCategory = true;
                    this.fields.has_receive = true;
                    this.fields.has_issue = true;
                    this.fields.has_leftover = true;
                }else{
                    this.stockReportCategory = false;
                }
                if (this.fields.unit == null || this.fields.category == null) {
                    $.notify("Please select both company and category.")
                } else {
                    if (page) {
                        this.page = page;
                    }

                    let data = action != 'web' ?
                                            {action: action, unit: this.fields.unit, category: this.fields.category} :
                                            {unit: this.fields.unit, category: this.fields.category}

                    data.page = this.page;
                    data.search = this.search;
                    // data.has_incomplete = this.fields.has_incomplete;
                    // data.has_inventory = this.fields.has_inventory;
                    // data.has_stock = this.fields.has_stock;
                    // data.has_leftover = this.fields.has_leftover;
                    // data.has_receive = this.fields.has_receive;
                    // data.has_issue = this.fields.has_issue;
                    // data.has_booking = this.fields.has_booking;

                    if (action != 'web') {
                        const query = decodeURI($.param(data));

                        window.open(`/store_inventory/stock-booking-transaction-data?${query}`);
                    } else {
                        this.loading = true;

                        await http.get("/store_inventory/stock-booking-transaction-data", {
                                        params: data
                                    })
                                    .then(res => {
                                        console.log(res.data.data);
                                        // if (res.data.data) {
                                        //     // console.log(res.data.data.data);
                                        //     if (res.data.data.data.length == 0 && (this.search.order_code != null || this.search.order_code != '')) {
                                        //         this.displayFixNow = true;
                                        //     }
                                            this.tableData = res.data.data;
                                        //     // this.summary = res.data.summary;
                                        //     // this.prev_request = res.data.prev_request;
                                        // }

                                        // this.tableData = Object.values(this.tableData);
                                        // this.links = res.data.data.links;
                                        // this.meta = res.data.data.meta;

                                        this.loading = false;
                                        // console.log(res.data);
                                        // this.tableData = res.data
                                    })
                    }
                }
            },



            async fixNow() {
                this.loadingFixNowModal = true;

                let data = {unit: this.fields.unit, category: this.fields.category}

                data.page = this.page;
                data.search = this.search;
                data.has_incomplete = this.fields.has_incomplete;
                data.has_inventory = this.fields.has_inventory;
                data.has_stock = this.fields.has_stock;
                data.has_leftover = this.fields.has_leftover;

                // const query = decodeURI($.param(data));

                await http.get("/store_inventory/fix-order-stock", { params: data })
                    .then(res => {
                        $.notify(res.data.message, res.data.status ?? 'success')
                        this.fixableData = Object.assign({}, res.data.data)
                        this.displayFixModal = true;
                    })
                    .catch(err => {
                        if (err && err.response && err.response.data && err.response.data.message) {
                            $.notify(err.response.data.message, err.response.data.status ?? 'error')
                        }
                    })
                    .finally(() => {
                        this.loadingFixNowModal = false;
                    });
            },

            async fixNowPost() {
                this.loadingFixNowPost = true;
                let data = {unit: this.fields.unit, category: this.fields.category}

                data.search = this.search;
                data.assignable = this.assignable;
                data.rolls = this.fixableData.inv_raw

                await http.post("/store_inventory/fix-order-stock", { data })
                    .then(res => {
                        $.notify(res.data.message, res.data.status ?? 'success')
                    })
                    .catch(err => {
                        if (err && err.response && err.response.data && err.response.data.message) {
                            $.notify(err.response.data.message, err.response.data.status ?? 'error')
                        }
                    })
                    .finally(() => {
                        this.loadingFixNowPost = false;
                    });
            },

            async openTimeLine(data) {
                console.log(data);
                if (data.incomplete_stock_qty) {
                    this.dialogOpenFor = data;

                    let _data = {
                        "unit_id": data.roll_unit_id,
                        "order_id": data.order_id,
                        "gi_id": data.gi_id,
                        "clr_id": data.aw_clr_id,
                        "art_id": data.art_id,
                        // "inspection_id": data.inspection_id,
                        // "gi_child_id": data.gi_child_id,
                        // "after_clr_group_id": data.after_clr_group_id,
                        // "art_id": data.art_id,
                        "item_id": data.item_id,
                        "stock": data.bin_qty ?? 0
                    }

                    this.dialog = true;
                    this.dialogLoading = true;

                    await http.get("/store_inventory/open-time-line", { params: _data })
                        .then(res => {
                            this.dialogLoading = false;
                            this.dialogData = res.data;
                        })
                }
                // if (data.incomplete_stock_qty > 0) {
                    // if (data.inspection_id != undefined && data.gi_child_id != undefined) {

                    // } else {
                    //     $.notify("This record is directly inserted into stock", 'info');
                    // }

                // } else {
                //     $.notify("This value is 0", 'error');
                // }

            },
            modalClose() {
                this.dialogData = null;
                this.dialog = false;
            },
            async details(data) {
                // console.log(data);
                if (data.aw_clr_id == null || data.aw_clr_id.length == 0) {
                    $.notify('Color not yet defined by Fabric Inspection Team.', 'warning');
                } else {
                    await http.get("/store_inventory/details-from-inspection", { params: data }).then(res => {
                        this.fabricInspectionData = res.data.tableData[0];
                        this.fabricInspectionModal = true;
                        // console.log(this.fabricInspectionData);
                    });
                }

            },
            async getRollInfo(data, type, category){
                // console.log(data)
                this.resetRoll();
                $("#right_modal_common").modal('show');
                this.roll_info.loading = true;
                this.roll_info.fields = data;
                this.tab_active = category;
                data.roll_stage = type;
                data.unit_id = this.fields.unit;
                this.setEmptyRoll(data);
                await http.get("/store_inventory/order-wise-roll-info", { params: data }).then(res => {
                    if(res.data.type === 'success'){
                        this.roll_info.data = res.data.values;
                        this.roll_info.summary = res.data.summary;
                        this.roll_info.loading = false;
                        this.roll_info.packages = res.data.packages;
                    }else{
                        $.notify(res.data.message, res.data.type)
                    }
                });
            },
            addNewRoll(){
                let roll = JSON.parse(JSON.stringify(this.emptyRoll));
                if(this.tab_active == 'inventory'){
                    roll.roll_stage = '1';
                }else if(this.tab_active == 'stock'){
                    roll.roll_stage = '2';
                }else{
                    roll.roll_stage = '3';
                }
                roll.stage_name = this.tab_active;
                this.roll_info.data[this.tab_active].push(roll);
            },
            setEmptyRoll(data){
                this.emptyRoll.art_id = data.art_id;
                this.emptyRoll.art_name = data.art_name;
                this.emptyRoll.clr_id = data.clr_id;
                this.emptyRoll.clr_name = data.color;
                this.emptyRoll.item_id = data.item_id;
                this.emptyRoll.item_name = data.item_name;
                this.emptyRoll.order_id = data.order_id;
            },
            onChangeViewType(){
                this.viewType = this.viewType == 'edit'?'view':'edit';
            },
            excelDownload() {
                // this.enablePrintStyle = true;
                var myBlob =  new Blob( [$("#content-result-common").html()] , {type:'application/vnd.ms-excel'});
                var url = window.URL.createObjectURL(myBlob);
                var a = document.createElement("a");
                document.body.appendChild(a);
                a.href = url;
                a.download = "order-roll-details.xls";
                a.click();
                setTimeout(function() {window.URL.revokeObjectURL(url);},0);

                // setTimeout(function() { this.enablePrintStyle = false }, 500);
            },
            onChangeCheck(){
                if(this.area_check[this.tab_active].data.length > 0){
                    this.area_check[this.tab_active].check = true;
                }else{
                    this.area_check[this.tab_active].check = false;
                }
            },
            moveToInProcess() {
                let position = 0,
                    stage = 'inprocess'

                $('.app-loader').show();

                let self = this;
                self.area_check[self.tab_active].data
                this.inprocessingRolls = self.area_check[self.tab_active].data.map(function(value) {
                    value.roll_stage = position;
                    value.stage_name = stage;

                    return value;
                });
                if (this.inprocessingRolls.length > 0) {
                    let concent = confirm("Are you sure you want to move this rolls to in process?");

                    if (concent) {
                        http.post(`${this.url}/store_inventory/move-to-inprocess`, {rolls: this.inprocessingRolls, stock_id: this.roll_info.fields.stock_id})
                            .then(res => {
                                // console.log(res.data)

                                let index = this.tableData.findIndex(x => x.stock_id == this.roll_info.fields.stock_id);
                                if (index > -1) {
                                    this.tableData[index]['incomplete_stock_qty'] = String(parseFloat(this.tableData[index]['incomplete_stock_qty']) + parseFloat(res.data.data.redusable_stock));
                                    this.summary['incomplete_stock_qty'] = parseFloat(this.summary['incomplete_stock_qty']) + parseFloat(res.data.data.redusable_stock);

                                    this.tableData[index]['inventory_qty'] = String(parseFloat(this.tableData[index]['inventory_qty']) - parseFloat(res.data.data.redusable_stock));
                                    this.summary['inventory_qty'] = parseFloat(this.summary['inventory_qty']) - parseFloat(res.data.data.redusable_stock);
                                }

                                $.notify(res.data.message, 'success');
                            })
                            .then(err => {
                                console.log(err)
                                if (err && err.response && err.response.data && err.response.data.message) {
                                    $.notify(err.response.data.message, 'danger');
                                }
                            })

                        self.area_check[self.tab_active].data.map(function(value) {
                            value.roll_stage = position;
                            value.stage_name = stage;

                            // remove
                            let idx = self.roll_info.data[self.tab_active].indexOf(value);
                            if (idx > -1) {
                                self.roll_info.data[self.tab_active].splice(idx, 1);
                            }
                        });

                        this.calculateRollTotal(self.tab_active);
                        // this.calculateRollTotal(stage);
                    }
                }
                self.area_check[self.tab_active].data = [];
                // console.log(rolls);
                $('.app-loader').hide();
            },
            onClickMoveRoll(stage, position){

                $('.app-loader').show();
                let self = this;
                self.area_check[self.tab_active].data.map(function(value) {
                    value.roll_stage = position;
                    value.stage_name = stage;
                    // move
                    self.roll_info.data[stage].push(value);
                    // remove
                    let idx = self.roll_info.data[self.tab_active].indexOf(value);
                    if (idx > -1) {
                        self.roll_info.data[self.tab_active].splice(idx, 1);
                    }
                });
                self.area_check[self.tab_active].data = [];
                this.calculateRollTotal(self.tab_active);
                this.calculateRollTotal(stage);

                // console.log(self.roll_info.data[stage])
                $('.app-loader').hide();
            },
            markAsReject() {
                if (confirm("Are you sure you want to reject the selected rolls?")) {
                    let rollInfos = Object.assign({}, this.area_check[this.tab_active].data);

                    http.post('/store_inventory/mark-as-reject', {
                            params: rollInfos
                        })
                        .then(res => {
                            // console.log(res)
                            $.notify(res.data.message, res.data.status);
                            $("#right_modal_common").modal('hide');
                        })
                        .catch(err => {
                            if (err && err.response && err.response.data && err.response.data.message && err.response.data.status) {
                                $.notify(err.response.data.message, err.response.data.status);
                            }
                        });
                }
            },
            calculateRollTotal(stage){
                let self = this;
                let totalQty = 0;
                let totalRemainingQty = 0;
                self.roll_info.data[stage].map(function(roll) {
                    totalQty += parseFloat(roll.qty) > 0?parseFloat(roll.qty):0;
                    totalRemainingQty += parseFloat(roll.remaining_qty) > 0?parseFloat(roll.remaining_qty):0;
                });
                self.roll_info.summary[stage].total_qty = totalQty;
                self.roll_info.summary[stage].total_remaining_qty = totalRemainingQty;
            },
            async updateRollInfo(){
                $('.app-loader').show();
                // console.log(this.roll_info);
                await axios.post(this.url+'/store_inventory/order-wise-roll-update', this.roll_info)
                .then(response => {
                    $('.app-loader').hide();
                    $.notify(response.data.message, response.data.type);
                });
            },
            resetRoll(){
                this.area_check.inventory.check = true;
                this.area_check.inventory.data = [];
                this.area_check.stock.check = true;
                this.area_check.stock.data = [];
                this.area_check.leftover.check = true;
                this.area_check.leftover.data = [];
            }
        },
    };
</script>


<style scoped>
    .cost_making{
        height: calc(100vh - 200px);
        overflow: auto;
    }
    .type-active {
        box-shadow: 0 2px 2px -1px rgba(0, 0, 0, .4);
        color: #000;
    }
    .sub_cost_area td{
        background: white;
        position: sticky;
        top: 30px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 1;
    }
    .stock_regular {
        color: white !important;
        background: #0692a2 !important;
    }
    .vertical-align{
        padding: 5px 3px;
        text-align:center;
    }
    .table thead th {
        padding: 5px;
    }
    .text-white {
        color: white !important;
    }
    .elevation-2 td:nth-child(5) {
        padding: 0 !important;
    }

    .v-btn__content {
        color: white !important;
    }
    .modal-nav>li>a {
        position: relative;
        display: block;
        padding: 10px 15px;
        margin-right: 2px;
        line-height: 1.42857143;
        border: 1px solid transparent;
        border-radius: 4px 4px 0 0;
    }
    .modal-nav>li.active>a, .modal-nav>li.active>a:focus, .modal-nav>li.active>a:hover {
        color: #555;
        cursor: default;
        background-color: #fff;
        border: 1px solid #ddd;
        border-bottom-color: transparent;
    }

    .timeline-area:before {
        content: '';
        position: absolute;
        left: 46px;
        transform: translateX(-50%);
        width: 4px;
        height: 320px;
        background-color: #ccc;
    }

    .iq-timeline0 li .timeline-dots1 {
        position: absolute;
        top: 0;
        left: 0;
        border: 3px solid #05bbc9;
        border-radius: 90px;
        padding: 5px;
        background: white;
        height: 2.5rem;
        width: 2.5rem;
        line-height: 25px;
        text-align: center;
    }

    .hover-text-primary:hover {
        color: #0cb0c2;
    }

    .v-dialog.v-dialog--active.v-dialog--persistent {
        width: 900px;
    }

    .flex-parent {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      width: 100%;
      height: 100%;
    }

    .input-flex-container {
      display: flex;
      justify-content: space-around;
      align-items: center;
      width: 20vw;
      height: 100px;
      max-width: 1000px;
      position: relative;
      z-index: 0;
    }

    .input {
      width: 25px;
      height: 25px;
      background-color: #2C3E50;
      position: relative;
      border-radius: 50%;
    }
    .input:hover {
      cursor: pointer;
    }

    .input::after {
      content: "";
      display: block;
      position: absolute;
      z-index: -1;
      top: 50%;
      transform: translateY(-50%);
      width: 4vw;
      height: 5px;
      max-width: 50px;
    }

    .input:last-child::after {
      content: "";
      display: block;
      position: absolute;
      z-index: -1;
      top: 50%;
      transform: translateY(-50%);
      width: 0;
      height: 0;
      max-width: 0;
    }

    .input.has-value::before,
    .input.has-value::after {
      background-color: #2C3E50;
    }
    .input::before {
      left: calc(-4vw + 12.5px);
    }
    .input::after {
      right: calc(-4vw + 12.5px);
    }
    .input.active {
      background-color: #2C3E50;
    }
    .input.active::before {
      background-color: #2C3E50;
    }
    .input.active::after {
      background-color: #AEB6BF;
    }
    .input.active span {
      font-weight: 700;
    }
    .input.active span::before {
      font-size: 13px;
    }
    .input.active span::after {
      font-size: 15px;
    }
    .input.active ~ .input,
    .input.active ~ .input::before,
    .input.active ~ .input::after {
      background-color: #AEB6BF;
    }
    .input span {
      width: 1px;
      height: 1px;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      visibility: hidden;
    }
    .input span::before,
    .input span::after {
      visibility: visible;
      position: absolute;
      left: 50%;
    }
    .input span::after {
      content: attr(data-year);
      top: 25px;
      transform: translateX(-50%);
      font-size: 14px;
    }
    .input span::before {
      content: attr(data-info);
      top: -70px;
      width: 97px;
      transform: translateX(-5px) rotateZ(-45deg);
      font-size: 12px;
      text-indent: -10px;
    }

    .input.has-zero::before,
    .input.has-zero::after {
      background-color: #e1e1e1;
    }

    .description-flex-container {
      width: 80vw;
      font-weight: 400;
      font-size: 22px;
      margin-top: 100px;
      max-width: 1000px;
    }
    .description-flex-container p {
      margin-top: 0;
      display: none;
    }
    .description-flex-container p.active {
      display: block;
    }


    #per-page-dropdown:hover {
        background-color: #089bab !important;
        color: #ffffff !important;
    }

    .scroll {
        height: 140px;
        width: 100%;
        overflow-y: auto;
    }

    .scroll:active::-webkit-scrollbar-thumb,
    .scroll:focus::-webkit-scrollbar-thumb,
    .scroll:hover::-webkit-scrollbar-thumb {
        visibility: visible;
    }

    .scroll::-webkit-scrollbar-thumb {
        background-color: darkgrey;
        visibility: hidden;
    }

    .scroll::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .custom-checkbox {
        display: flex; /* Flexbox for alignment */
        align-items: center; /* Center checkbox and label vertically */
        justify-content: center; /* Center them horizontally if needed */
        text-align: center; /* Center the text within the div */
    }

    .custom-control-input {
        width: 20px; /* Define a consistent width for the checkbox */
        height: 20px; /* Define a consistent height for the checkbox */
        margin: 0; /* Remove any default margins */
        vertical-align: middle; /* Align checkbox with text */
    }

    .custom-control-label {
        margin: 0; /* Remove any unnecessary margins */
        font-size: 14px; /* Adjust the font size */
        line-height: 1.2; /* Make sure text aligns well with the checkbox */
        display: inline-block; /* Ensures label stays inline with the checkbox */
        white-space: nowrap; /* Prevent the label text from wrapping */
    }

    .col-md-1 {
        text-align: center; /* Center the entire content in the grid column */
    }

    button.btn-action {
        display: inline-flex; /* Use flexbox for easy centering */
        align-items: center; /* Center vertically */
        justify-content: center; /* Center horizontally */
        height: 30px; /* Adjust as needed */
        width: 160px; /* Adjust as needed */
        border-radius: 8px; /* Rounded corners */
        font-size: 16px; /* Adjust font size */
        font-weight: bold;
        cursor: pointer;
    }
    .col-md-1 {
        flex: 0 0 6.53333333%;
        padding-right: 0px;
        padding-left: 0px;
    }
</style>

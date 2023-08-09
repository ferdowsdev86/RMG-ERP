<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body approval-panel-body" style="display: none;" id="printArea">
                    <div class="col-md-4"></div>
                    <div class="col-md-4 text-center">
                        <div style="text-align: center; width: 100%;" class="report-header">
                            <h5 style="margin: 0;"><b>Store Stock Report</b></h5>
                            <b>Date:{{ currentDate() }}</b>
                        </div>
                    </div>
                    <div class="col-md-4"></div>
                    <div class="col-md-12">
                        <table class="table table-bordered text-center" id="printExcel">
                            <thead>
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Buyer</th>
                                    <th scope="col">Style</th>
                                    <th scope="col">Order</th>
                                    <th scope="col">Item</th>
                                    <th scope="col">Qty</th>
                                    <th scope="col">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(data, k) in options.responseData" :key="k">
                                    <td>{{k+1}}</td>
                                    <td>{{data.b_name}}</td>
                                    <td>{{data.stl_no}}</td>
                                    <td>{{data.order_code}}</td>
                                    <td>{{data.item_name}}</td>
                                    <td>{{data.qty}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <a target="_blank" class="btn btn-sm btn-info hidden-print m-1 text-white" id="excel" data-toggle="tooltip" data-placement="top" @click="excelDownload" title="" data-original-title="Excel Download">
                                <i class="fa fa-file-excel-o"></i>
                            </a>

                            <a target="_blank" class="btn btn-sm btn-danger hidden-print text-white" id="pdf" data-toggle="tooltip" data-placement="top" title="" @click="printReport" data-original-title="PDF Download">
                                <i class="fa fa-file-pdf-o"></i>
                            </a>
                        </div>
                        <div class="col-sm-12 col-md-10">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <div class="btn-group column-hide-show" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="lar la-eye-slash"></i>
                                </button>
                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                                    <div class="dropdown-item">
                                        <h6 class="bold">
                                            You can show or hide your specific column
                                        </h6>
                                    </div>
                                    <hr />
                                    <div class="dropdown-item scroll">
                                        <div class="row pt-2">
                                            <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in options.columns" :key="column_index" style="padding-bottom: 0px; padding-top: 3px;">
                                                <h6>{{ column.title }}</h6>
                                                <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                    <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible" :id="column_index" :checked="column.isVisible" />
                                                    <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="dropdown-item">
                                        <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">Clear</button>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2"> <i class="la la-refresh"></i> Refresh </a>
                        </div>

                        <div class="col-sm-12 col-md-2">
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                <!--<span class="fa fa-times form-control-clear"></span>-->
                            </div>
                        </div>
                    </div>
                    <br />
                    <template>
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="table-container">
                                    <table class="table table-bordered table-sm" id="app-table">
                                        <thead>
                                            <tr>
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                    {{ column.title }}

                                                    <template v-if="column.orderable">
                                                        <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                            &#8595;
                                                        </span>
                                                        <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                            &#8593;
                                                        </span>
                                                        <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                            &#8593; &#8595;
                                                        </span>
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(row_index) + parseInt(1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        {{ row[column.key] }}
                                                    </template>
                                                    <template v-else-if="column.type === 'link'">
                                                        <a :href="column.url">{{ row[column.key] }}</a>
                                                    </template>
                                                    <template v-else-if="column.type === 'object'">
                                                        {{ column.modifier(row[column.key], row) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'component'">
                                                        <component :is="column.componentName" :value="row[column.key]" />
                                                    </template>

                                                    <template v-else-if="column.type === 'button'">
                                                        <a class="btn btn-xs btn-link" @click="itemListViewMethod(row)">{{row.qty}}</a>
                                                        <small v-if="row.item_type === '1'">(Total Roll: {{ row.total_roll }})</small>
                                                    </template>
                                                    
                                                    <template v-else-if="column.type === 'custom-html'">
                                                        <span :class="column.className" v-html="column.modifier(row[column.key], row)"></span>
                                                    </template>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row row-pagination pt-3" v-if="options.loader === false">
                            <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.first)"> <i class="las la-angle-double-left"></i> First </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.prev)" title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                            <li class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                    {{ pagination.label }}
                                                </a>
                                            </li>
                                        </template>

                                        <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" title="Next" @click.prevent="getListData(options.links.next)">
                                                <i class="las la-angle-right"></i>
                                            </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.last)"> Last <i class="las la-angle-double-right"></i> </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </template>
                </div>
                <!-- model start-->
                <v-app>
                    <v-dialog v-if="itemModalZipper" v-model="itemModalZipper" persistent max-width="600px">
                        <v-card>
                            <v-card-title class="modal-card-title d-flex justify-content-between">
                                <h6 class="font-weight-bold modal-h4 text-center">Bin List</h6>
                                <span class="btn btn-link" @click="closeZipperModal()"><i class="las la-times"></i></span>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row">
                                        <div class="col">
                                            <div class="row" id="address">
                                                <div class="col-sm-12">
                                                    <div class="row">
                                                        <div class="col">
                                                            <table class="table table-bordered table-sm text-center">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Warehouse</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Bin No</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Measurement</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Qty</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="(item,i) in binList" :key="i">
                                                                        <td>{{i=i+1}}</td>
                                                                        <td>{{item.warehouse_name !=null ? item.warehouse_name:''}}</td>
                                                                        <td>{{item.bin_name !=null ? item.bin_name:''}}</td>
                                                                        <td>{{item.clr_name !=null ? item.clr_name:''}}</td>
                                                                        <td>{{item.size_length !=null ? item.size_length:''}}</td>
                                                                        <td>{{item.remaining_qty !=null ? item.remaining_qty:''}}</td>
                                                                    </tr>
                                                                    <tr v-if="binList != 0">
                                                                        <td colspan="5"><b>Total</b></td>
                                                                        <td>{{total !=null ? total:''}}</td>
                                                                    </tr>
                                                                    <tr v-if="binList == 0">
                                                                        <td colspan="6">No Record Found</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                                <v-btn color="blue darken-1" text @click="closeZipperModal()">
                                    Close
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>

                    <v-dialog v-else-if="itemModalFabric" v-model="itemModalFabric" persistent max-width="700px">
                        <v-card>
                            <v-card-title class="modal-card-title d-flex justify-content-between">
                                <h6 class="font-weight-bold modal-h4 text-center">Bin List</h6>
                                <span class="btn btn-link" @click="closeFabricModal()"><i class="las la-times"></i></span>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row">
                                        <div class="col">
                                            <div class="row" id="address">
                                                <div class="col-sm-12">
                                                    <div class="row">
                                                        <div class="col">
                                                            <table class="table table-bordered table-sm text-center" style="white-space: nowrap;">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Warehouse</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Bin No</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Factory Roll No</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Supplier Roll No</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Qty</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="(item,i) in binList" :key="i">
                                                                        <td>{{i=i+1}}</td>
                                                                        <td>{{item.warehouse_name !=null ? item.warehouse_name:''}}</td>
                                                                        <td>{{item.bin_name !=null ? item.bin_name:''}}</td>
                                                                        <td>{{item.clr_name !=null ? item.clr_name:''}}</td>
                                                                        <td>{{item.roll !=null ? item.roll:''}}</td>
                                                                        <td>{{ item.sup_roll_no != null ? item.sup_roll_no : '' }}</td>
                                                                        <td>{{item.remaining_qty !=null ? item.remaining_qty:''}}</td>
                                                                    </tr>
                                                                    <tr v-if="binList != 0">
                                                                        <td colspan="6"><b>Total</b></td>
                                                                        <td>{{total !=null ? total:''}}</td>
                                                                    </tr>
                                                                    <tr v-if="binList == 0">
                                                                        <td colspan="7">No Record Found</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                                <v-btn color="blue darken-1" text @click="closeFabricModal()">
                                    Close
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>

                    <v-dialog v-else-if="itemModalThread" v-model="itemModalThread" persistent max-width="600px">
                        <v-card>
                            <v-card-title class="modal-card-title d-flex justify-content-between">
                                <h6 class="font-weight-bold modal-h4 text-center">Bin List</h6>
                                <span class="btn btn-link" @click="closeThreadModal()"><i class="las la-times"></i></span>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row">
                                        <div class="col">
                                            <div class="row" id="address">
                                                <div class="col-sm-12">
                                                    <div class="row">
                                                        <div class="col">
                                                            <table class="table table-bordered table-sm text-center" style="white-space: nowrap;">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Warehouse</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Bin No</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Shade</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Tex</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Qty</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="(item,i) in binList" :key="i">
                                                                        <td>{{i=i+1}}</td>
                                                                        <td>{{item.warehouse_name !=null ? item.warehouse_name:''}}</td>
                                                                        <td>{{item.bin_name !=null ? item.bin_name:''}}</td>
                                                                        <td>{{item.clr_name !=null ? item.clr_name:''}}</td>
                                                                        <td>
                                                                            {{item.shade_name !=null ? item.shade_name:''}}
                                                                        </td>
                                                                        <td>
                                                                            {{item.tex_name !=null ? item.tex_name:''}}
                                                                        </td>
                                                                        <td>{{item.remaining_qty !=null ? item.remaining_qty:''}}</td>
                                                                    </tr>
                                                                    <tr v-if="binList != 0">
                                                                        <td colspan="6"><b>Total</b></td>
                                                                        <td>{{total !=null ? total:''}}</td>
                                                                    </tr>
                                                                    <tr v-if="binList == 0">
                                                                        <td colspan="7">No Record Found</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                                <v-btn color="blue darken-1" text @click="closeThreadModal()">
                                    Close
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>

                    <v-dialog v-else-if="itemListView" v-model="itemListView" persistent max-width="600px">
                        <v-card>
                            <v-card-title class="modal-card-title d-flex justify-content-between">
                                <h6 class="font-weight-bold modal-h4 text-center">Bin List</h6>
                                <span class="btn btn-link" @click="closeAction()"><i class="las la-times"></i></span>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row">
                                        <div class="col">
                                            <div class="row" id="address">
                                                <div class="col-sm-12">
                                                    <div class="row">
                                                        <div class="col">
                                                            <table class="table table-bordered table-sm text-center">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col" style="background-color: #e5faff;">Sl.</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Warehouse</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Bin No</th>
                                                                        <!--                                                                    <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                    <th scope="col" style="background-color: #e5faff;">Shade</th>-->
                                                                        <th scope="col" style="background-color: #e5faff;">Size Name</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Qty</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="(item,i) in binList" :key="i">
                                                                        <td>{{i=i+1}}</td>
                                                                        <td>{{item.warehouse_name !=null ? item.warehouse_name:''}}</td>
                                                                        <td>{{item.bin_name !=null ? item.bin_name:''}}</td>
                                                                        <!--                                                                    <td>{{item.clr_name !=null ? item.clr_name:''}}</td>
                                                                    <td>{{item.shade !=null ? item.shade:''}}</td>-->
                                                                        <td>{{item.mr_product_pallete_name !=null ? item.mr_product_pallete_name:''}}</td>
                                                                        <td>{{item.remaining_qty !=null ? item.remaining_qty:''}}</td>
                                                                    </tr>
                                                                    <tr v-if="binList != 0">
                                                                        <td colspan="4"><b>Total</b></td>
                                                                        <td>{{total !=null ? total:''}}</td>
                                                                    </tr>
                                                                    <tr v-if="binList == 0">
                                                                        <td colspan="5">No Record Found</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <!-- <v-btn color="blue darken-1" text @click="update()">
                                            Update
                                        </v-btn> -->
                                <v-btn color="blue darken-1" text @click="closeAction()">
                                    Close
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                </v-app>
                <!-- model end-->
            </div>
        </div>
    </div>

    <!-- /.page-content -->
</template>

<script>
    export default {
        name: "StoreStockList",
        data() {
            return {
                filterItemInput: "",
                filterRackInput: "",
                itemListView: false,
                itemModalZipper: false,
                itemModalFabric: false,
                itemModalThread: false,
                stockType: false,
                total: "",
                binList: "",
                itemDelete: {
                    id: "",
                },

                search: "",
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                showPerPage: [10, 20, 30, 50, 100, "All"],
                dataUrl: window.location.origin + "/store_inventory/stock_list",

                options: {
                    loader: false,
                    title: "Custom Datatable",
                    responseData: [],
                    columns: [
                        {
                            title: "SL",
                            type: "sl",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Buyer",
                            type: "text",
                            key: "b_name",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Style",
                            type: "text",
                            key: "stl_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Order",
                            type: "text",
                            key: "order_code",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Item",
                            type: "text",
                            key: "item_name",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Qty",
                            type: "button",
                            key: "qty",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                    ],
                    meta: {},
                    links: {},
                    request: {
                        per_page: 20,
                        search: "",
                        orderBy: "",
                        orderDir: "",
                    },
                    exports: {
                        csv: "",
                        excel: "",
                        pdf: "",
                        print: "",
                    },
                    filter: {
                        challan_no: "",
                        shipping_mode_name: "",
                    },
                },
                tableData: [],
            };
        },
        props: ["dbdata"],
        mounted() {
            this.getListData();

            this.$nextTick(() => {
                $(document).on("click.bs.dropdown", ".column-hide-show", function (e) {
                    e.stopPropagation();
                });
            });
        },

        watch: {
            "options.request.per_page": function () {
                this.getListData();
            },
            "options.request.search": function () {
                this.getListData();
            },
            "options.filter.challan_no": function () {
                this.getListData();
            },
            "options.filter.shipping_mode_name": function () {
                this.getListData();
            },
        },

        created() {
            this.tableData = this.dbdata.regular;
            // console.log(this.tableData);
        },
        computed: {
            resultMobileViewData: function () {
                let filteredPo = this.tableData;
                if (this.search && this.search.lenght != 0) {
                    filteredPo = filteredPo.filter((value) => {
                        return value.item_name?.toLowerCase().includes(this.search.toLowerCase().trim());
                    });
                }
                return filteredPo;
            },
        },
        methods: {
            //Start::DataTable
            async getListData(url) {
                this.options.loader = true;
                this.options.responseData = [];
                this.options.meta = {};
                this.options.links = {};
                await axios
                    .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                    .then((res) => {
                        this.options.responseData = res.data.data;
                        this.options.links = res.data.links;
                        this.options.meta = res.data.meta;
                        this.options.loader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            },
            setOrderable(orderBy, orderDir) {
                this.options.request.orderBy = orderBy;
                this.options.request.orderDir = orderDir;
                this.getListData();
            },
            loadPerPageData(value) {
                this.checkPerPage = value;
                this.options.request.per_page = value === "All" ? this.options.meta.total : value;
            },
            resetColumnHide() {
                this.options.columns.map((item) => {
                    return (item.isVisible = true);
                });
            },
            async exportData(url, type) {
                let params = {
                    columns: this.options.columns,
                    filter: Object.assign(this.options.filter, this.options.request),
                };

                if (type === "print") {
                    this.printFunction(url + "&q=" + JSON.stringify(params));
                } else {
                    window.open(url + "&q=" + JSON.stringify(params), "_blank");
                }
            },
            printFunction(url) {
                window.open(url, "_blank", "height=600,width=800");
            },
            refreshTable() {
                this.options.request.search = "";
                for (let keyIndex in this.options.filter) {
                    if (this.options.filter.hasOwnProperty(keyIndex)) {
                        if (keyIndex === "status") {
                            this.options.filter[keyIndex] = 1;
                        } else {
                            this.options.filter[keyIndex] = "";
                        }
                    }
                }
            },
            orderable(column) {
                if (this.defaultOrder === "") {
                    this.defaultOrder = "desc";
                    this.setOrderable(column.key, this.defaultOrder);
                } else if (this.defaultOrder === "desc") {
                    this.defaultOrder = "asc";
                    this.setOrderable(column.key, this.defaultOrder);
                } else {
                    this.defaultOrder = "";
                    this.setOrderable(column.key, this.defaultOrder);
                }
            },
            openDropDown(row_index) {
                this.closeAction();
                this.$nextTick(function () {
                    let e = event;
                    $("#open-dropdown-" + row_index).css({ left: e.pageX - 0, top: e.pageY - 300 });
                });

                document.getElementById("open-dropdown-" + row_index).classList.toggle("show");
            },
            closeAction() {
                let dropdownCollection = document.getElementsByClassName("dropdown-menu-right");
                for (let i = 0; i < dropdownCollection.length; ++i) {
                    let item = dropdownCollection[i];
                    item.classList.remove("show");
                }
            },
            //End::DataTable

            itemListViewMethod(item) {
                axios
                    .get("/store_inventory/stock_qty_list", {
                        params: {
                            order_id: item.order_id,
                            item_id: item.item_id,
                        },
                    })
                    .then((response) => {
                        console.log(item, "hi");

                        this.total = response.data.sum;
                        this.binList = response.data.value;
                        if (item.item_name === "Zipper") {
                            this.itemModalZipper = true;
                        } else if (item.item_name === "Thread") {
                            this.itemModalThread = true;
                        } else if (item.item_name === "Shell" || item.item_name === "Fabric") {
                            this.itemModalFabric = true;
                        } else {
                            this.itemListView = true;
                        }
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },

            closeZipperModal() {
                this.itemModalZipper = false;
                this.binList = [];
            },
            closeThreadModal() {
                this.itemModalThread = false;
                this.binList = [];
            },
            closeFabricModal() {
                this.itemModalFabric = false;
                this.binList = [];
            },
            closeAction() {
                this.itemListView = false;
                this.binList = [];
            },
            currentDate() {
                const current = new Date();
                const date = `${current.getDate()}-${current.getMonth() + 1}-${current.getFullYear()}`;
                return date;
            },
            printReport() {
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/store/stock.css"],
                });
                print.render(document.getElementById("printArea"));
            },
            excelDownload() {
                var tab_text = '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
                tab_text = tab_text + "<head><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>";
                tab_text = tab_text + "<x:Name>Test Sheet</x:Name>";
                tab_text = tab_text + "<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>";
                tab_text = tab_text + "</x:ExcelWorksheets></x:ExcelWorkbook></xml></head><body>";
                tab_text = tab_text + "<table border='1px'>";
                var exportTable = $("#printExcel").clone();
                exportTable.find("input").each(function (index, elem) {
                    $(elem).remove();
                });
                tab_text = tab_text + exportTable.html();
                tab_text = tab_text + "</table></body></html>";
                var fileName = "Store Stock Report.xlsx";

                //Save the file
                var blob = new Blob([tab_text], {
                    type: "application/vnd.ms-excel;charset=utf-8",
                });

                var link = window.URL.createObjectURL(blob);
                window.location = link;
            },
        },
    };
</script>

<style scoped>
    .report-header {
        display: none;
    }
    .wd100 {
        width: 100px !important;
    }
    .form-control {
        height: 35px !important;
    }
    .form-group label {
        color: black !important;
    }

    .vs__search {
        height: 16px !important;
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
    #amendment_section td {
        vertical-align: middle !important;
    }
    #amendment_section th,
    #amendment_section td {
        font-size: 11px;
    }
    #amendment_section th,
    #charge_section td {
        vertical-align: baseline !important;
    }
    .cancel_section {
        border: 1px solid #eee;
    }
    .cursor-pointer {
        cursor: pointer;
    }
    .font12 {
        font-size: 12px !important;
    }
    .v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
    .v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
    .v-data-table > .v-data-table__wrapper > table > thead > tr > td {
        font-size: 12px !important;
    }
    .delete_title {
        width: 400px;
        margin: 0 auto;
        font-weight: bold;
    }
    .action-btn::after {
        display: none !important;
    }
    .card {
        z-index: 0;
        border: none;
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border-radius: 0.25rem;
    }
    .card-body {
        flex: 1 1 auto;
        min-height: 1px;
        padding-top: 20px !important;
        padding-bottom: 0px !important;
    }
    .bordered {
        border: 1px #ccc solid;
    }
    .floating-title {
        position: absolute;
        top: -13px;
        left: 15px;
        background: white;
        padding: 0px 5px 5px 5px;
        font-weight: 500;
    }
    .form-group {
        margin-bottom: 0px !important;
    }
    .float-span {
        position: absolute;
        top: 0px;
        right: 16px;
        background: white;
        width: 35px;
        height: 35px;
        border-radius: 0 6px 6px 0;
        padding: 9px 0;
        font-size: 10px;
        text-align: center;
        border: 1px solid #d7dbda;
    }
    .w-80px {
        width: 80px !important;
    }
    .icon-input {
        position: relative;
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
    .remove-icon {
        position: absolute;
        left: -5px;
        top: -5px;
        z-index: 99;
        font-size: 17px;
        color: red;
        background: white;
        border-radius: 50%;
    }

    /* This bridges the gap so you can mouse into the tooltip without it disappearing */
    .tooltip-wrapper {
        position: relative;
    }

    .tooltip-wrapper .toolTip {
        background: #ff6f00;
        bottom: 100%;
        color: #fff;
        display: block;
        left: -65px;
        margin-bottom: 5px;
        opacity: 0;
        padding: 5px;
        pointer-events: none;
        position: absolute;
        width: 250px;
        transform: translateY(10px);
        transition: all 0.25s ease-out;
        -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        border-radius: 5px;
        text-align: center;
        z-index: 999;
    }

    .tooltip-wrapper .toolTip:before {
        bottom: -20px;
        content: " ";
        display: block;
        height: 20px;
        left: 0;
        position: absolute;
        width: 100%;
    }

    /* CSS Triangles - see Trevor's post */
    .tooltip-wrapper .toolTip:after {
        border-left: solid transparent 10px;
        border-right: solid transparent 10px;
        border-top: solid #ff6f00 10px;
        bottom: -10px;
        content: " ";
        height: 0;
        left: 50%;
        margin-left: -13px;
        position: absolute;
        width: 0;
    }

    .tooltip-wrapper:hover .toolTip {
        opacity: 1;
        pointer-events: auto;
        -webkit-transform: translateY(0px);
        -moz-transform: translateY(0px);
        -ms-transform: translateY(0px);
        -o-transform: translateY(0px);
        transform: translateY(0px);
    }
    .custom-bg {
        background: #e9ecef;
    }
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .c-table td {
        white-space: nowrap;
    }
    .custom-input-div {
        border: 1px solid #d7dbda;
        height: 35px;
        border-radius: 5px;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        padding-left: 10px;
    }
    .icon-input {
        position: relative;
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
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .table-title {
        background-color: #089bab;
        color: #ffffff;
    }

    .per_page {
        border: 1px solid #089bab;
    }

    .has-search {
        margin-bottom: -5px !important;
    }

    .has-search .form-control-feedback {
        position: absolute;
        width: 25px;
        height: 25px;
        pointer-events: none;
        color: #aaa;
        background: white;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 5px;
        margin-left: 2px;
        border-radius: 50%;
    }

    .has-search .form-control-clear {
        position: relative;
        /*z-index: 2;*/
        display: block;
        width: 27.375rem;
        height: 0;
        text-align: center;
        pointer-events: none;
        color: #aaa;
    }

    .search-input {
        border-radius: 5px !important;
        padding-left: 30px !important;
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

    .row-pagination {
        margin-top: 0px;
    }

    .dropdown-button-menu {
        left: -50px !important;
    }

    /*Scrollable and fixed column table*/
    .table-container {
        width: 100%;
        height: 550px;
        overflow: scroll;
    }

    table#app-table th,
    table#app-table td {
        white-space: nowrap;
    }

    table#app-table tr th:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 11;
        /* background: #089bab; */
    }

    table#app-table td:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 10;
        background: #fff;
    }

    table#app-table tr th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #089bab;
    }
    .custom-label-warning {
        background: orange !important;
        color: #fff !important;
    }
    .custom-label-success {
        background: #2fa360 !important;
        color: #fff !important;
    }
    .c-table {
    }

    table.c-table thead th {
        white-space: nowrap !important;
        vertical-align: middle !important;
    }

    table.c-table thead th span {
        position: absolute;
        right: 0;
    }

    th {
        white-space: nowrap !important;
    }
    td {
        white-space: nowrap !important;
    }
    .stock_regular {
        color: white !important;
        background: #0692a2 !important;
    }
</style>

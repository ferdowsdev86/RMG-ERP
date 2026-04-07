<template>
    <div class="panel panel-info">
        <div class="row">
            <div class="col-md-12">
                <!-- <div class="panel panel-info"> -->
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">

                            <div class="col-sm-12 col-md-8">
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
                                <template v-for="(export_info, export_index) in Object.keys(options.exports)">
                                    <a href="javascript:void(0)"
                                        v-if="export_info === 'csv'"
                                        @click.prevent="exportData('csv')"
                                        class="btn btn-outline-success btn-sm mr-1">{{
                                            export_info.toUpperCase()
                                        }}</a>

                                    <a href="javascript:void(0)"
                                        v-else-if="export_info === 'excel'"
                                        @click.prevent="exportData('excel')"
                                        class="btn btn-outline-warning btn-sm">{{
                                            export_info.toUpperCase()
                                        }}</a>
                                </template>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-4 d-flex justify-content-end">
                                <a class="btn btn-success btn-sm mr-3" href="/production/newchallan/list">Create</a>
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input" v-model.lazy="options.request.search" autofocus placeholder="Type here to search..." />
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
                                                        <template v-if="column.orderable && index == 1">
                                                            <input type="text" name="filter" id="filter_category" v-model.lazy="options.filter.challan_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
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
                                                        <template v-else-if="column.orderable && index == 2">
                                                            <!-- <input type="text" name="filter" id="filter_category" v-model="options.filter.challan_date" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" /> -->
                                                            <div class="btn-group column-hide-show" role="group">
                                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                                </a>
                                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                    <div class="dropdown-item">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">From:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="from" name="from" v-model="options.filter.from_date">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row my-2">
                                                                            <div class="col-md-3">
                                                                                <label for="to" class="text-dark" style="font-weight: bold;">To:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="to" name="to" v-model="options.filter.to_date">
                                                                            </div>
                                                                        </div>
                                                                        <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                                        <button class="btn btn-sm btn-primary float-right" type="button" @click="getListData()">Submit</button>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </template>
                                                        <template v-else-if="column.orderable && index == 3">
                                                            <v-select
                                                                :options="units"
                                                                label="name"
                                                                :placeholder="column.title"
                                                                class="table-select text-custom"
                                                                            :reduce="(unit) => unit.id"
                                                                :style="{ width: column.width || '100%' }"
                                                                v-model="options.filter.from_unit"
                                                            ></v-select>
                                                            <!-- <input type="text" name="filter" id="filter_category" v-model="options.filter.from_unit" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" /> -->

                                                        </template>
                                                        <template v-else-if="column.orderable && index == 4">
                                                            <v-select
                                                                :options="units"
                                                                label="name"
                                                                :placeholder="column.title"
                                                                class="table-select text-custom"
                                                                            :reduce="(unit) => unit.id"
                                                                :style="{ width: column.width || '100%' }"
                                                                v-model="options.filter.to_unit"
                                                            ></v-select>
                                                            <!-- <input type="text" name="filter" id="filter_category" v-model="options.filter.to_unit" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" /> -->

                                                        </template>

                                                        <template v-else-if="column.orderable && index == 7">
                                                            <v-select v-model="options.filter.receive_status"
                                                                :options="status"
                                                                label="key"
                                                                :reduce="(ct) => ct.value" id="receive_status"
                                                                placeholder="Select Status"
                                                                style="font-weight: normal;color: #758489;width: 150px;height: 39px;padding: 0;">
                                                            </v-select>

                                                        </template>
                                                        <template v-else>
                                                            {{ column.title }}
                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index">
                                                    <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'challan_no'">
                                                                <span class="text-primary cursor-pointer" @click="edit(row.id)">{{ row[column.key] }}</span>
                                                            </template>
                                                            
                                                            <template v-else-if="column.key === 'receive_status'">
                                                                <strong :class="parseInt(row.receive_status) === 1 ? 'badge badge-success' : 'badge badge-danger'">{{  parseInt(row.receive_status) === 1 ? 'Received' : 'Pending' }}</strong>
                                                            </template>
                                                            <template v-else-if="column.key === 'received_time'">
                                                                {{ row.received_time ? dateTimeFormat(row.received_time) : null }}
                                                            </template>
                                                            <template v-else>
                                                                {{ row[column.key] }}
                                                            </template>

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
                </div>

            </div>
        </div>
        <!-- /.page-content -->

        <div id="right_modal_item" v-if="editModal" aria-labelledby="right_modal_item" class="modal right fade show"
            aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="editModal = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to List">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Challan Details
                        </h5>
                        <v-spacer></v-spacer>
                        <template v-if="master_data && master_data.receive_status != 1">
                        <button :disabled="master_data ? (parseInt(totalReceivedQty) > 0 ? btnLoader : true) : false" type="button" class="btn btn-sm btn-primary" @click="save()" data-toggle="tooltip"
                            data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px">
                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Save
                        </button>
                        </template>
                    </div>
                    <div class="modal-body" style="padding-top: 10px">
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
                        <div class="px-4" v-else id="printArea">

                            <table class="table table-bordered table-sm w-100" >
                                <tr>
                                    <td>
                                        From Unit :
                                        {{ master_data.from_unit }}
                                    </td>
                                    <td>
                                        To Unit :
                                        {{ master_data.to_unit }}
                                    </td>

                                    <td>
                                        Challan No :
                                        {{ master_data.challan_no }}
                                    </td>
                                    <td>
                                        Challan Date :
                                    {{ master_data.challan_date }}
                                    </td>
                                

                                </tr>
                                <tr>
                                    <td>
                                        Driver Name :
                                        {{ master_data.driver_name }}
                                    </td>
                                    <td>
                                        Transport Name :
                                        {{ master_data.transport_name }}
                                    </td>
                                    <td>
                                        Lock No :
                                        {{ master_data.lock_no }}
                                    </td>
                                    <td>
                                        Driver Contact No :
                                        {{ master_data.contact }}
                                    </td>

                                </tr>
                                <tr>
                                    <td>
                                        Vechicle No  :
                                        {{ master_data.vehicle_no }}
                                    </td>
                                </tr>
                            </table>
                            <div class="col-md-12 table-responsive p-0" v-if="master_data.accessories.length" style="max-height: calc(80vh - 150px);">
                                <table class="table table-sm table-bordered table-hover mt-2" style="display: table" >
                                    <thead>
                                        <tr class="sticky-head bg-primary text-center acc-table">
                                            <th>Sl</th>
                                            <th>Buyer</th>
                                            <th>Challan No</th>
                                            <th>Acc Code</th>
                                            <th>Item</th>
                                            <th>Style</th>
                                            <th>Order No.</th>
                                            <template v-if="master_data.columns.length > 0">
                                                <th v-for="(column,l) in master_data.columns" :key="l" v-show="column.visible">{{ column.value }}</th>
                                            </template>
                                            <th>UOM</th>
                                            <th>Transfer Qty</th>
                                            <th style="overflow: visible !important;">Receive Qty <button v-if="master_data.receive_status != 1 && unitPermission.includes(master_data.to_unit_id)" type="button" class="btn btn-sm btn-warning" @click="copyAllReceiveQty()"><i class="fa fa-clone"></i></button></th>
                                            <th>Carton</th>
                                            <th>Remarks</th>
                                        </tr>
                                        <tr class="sticky-head2">
                                            <td style="font-weight: 600 !important;text-align: right;" :colspan="master_data.columns.filter(col => col.visible).length+8">Total</td>
                                            <td style="font-weight: 600 !important;text-align: center;">{{ master_data.accessories.reduce((total,item) => parseInt(total)+parseInt(item.transfer_qty||0),0) }}</td>
                                            <td style="font-weight: 600 !important;text-align: center;">{{ master_data.accessories.reduce((total,item) => parseInt(total)+parseInt(item.receive_qty||0),0) }}</td>
                                            <td style="font-weight: 600 !important;text-align: center;">{{ master_data.accessories.reduce((total,item) => parseInt(total)+parseInt(item.ctn_qty||0),0) }}</td>
                                            <td></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(acc, index) in master_data.accessories" :key="index">
                                            <td style="text-align: center;">{{ index + 1 }}</td>
                                            <td style="text-align: center;">{{ acc.b_name }}</td>
                                            <td style="text-align: center;">{{ acc.challan_no }}</td>
                                            <td style="text-align: center;">{{ acc.acc_code }}</td>
                                            <td style="text-align: center;">{{ acc.item_name }}</td>
                                            <td style="text-align: center;">{{ acc.stl_no }}</td>
                                            <td style="text-align: center;">{{ acc.order_code }}</td>
                                            <template v-if="master_data.columns.length > 0">
                                                <td v-for="(column,l) in master_data.columns" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 200px;" :key="`${column.key}_${index}_${l}`" v-show="column.visible" :title="acc[column.key]">{{ acc[column.key] }}</td>
                                            </template>
                                            <td  class="text-center" >{{ acc.uom_name }}</td>
                                            <td  class="text-center">{{ acc.transfer_qty }}</td>
                                            <td class="text-center" :class="Number(acc.receive_qty) > 0 ? 'table-success' : 'table-danger'">
                                                <template v-if="master_data.receive_status != 1 && unitPermission.includes(master_data.to_unit_id)">
                                                     <input type="text" v-model="acc.receive_qty" style="min-width:100px;" :ref="`acc_receive_qty_${index}`" @input="validateReceiveQty(acc)"
                                                @keydown.enter.prevent="focusNext('acc_receive_qty',index)"
                                                @keydown.up.prevent="focusPrev('acc_receive_qty', index)"
                                                @keydown.down.prevent="focusNext('acc_receive_qty', index)"
                                                :id="`acc_receive_qty_${index}`" class="form-control form-control-sm text-center bg-white" />
                                                </template>
                                                <template v-else>
                                                    {{ acc.receive_qty }}
                                                </template>
                                               
                                            </td>
                                            <td style="text-align: center;">{{ acc.ctn_qty }}</td>
                                            <td>{{ acc.remarks }}</td>
                                        </tr>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import moment from 'moment-timezone';

    export default {
        name: "ChallanReceiveList",
        components: {},
        data() {
            return {
                editModal: false,
                editData: {},
                viewModal: false,
                viewData: {},
                loader:false,
                btnLoader:false,
                filterPoNOInput: "",
                search: "",
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                status:[{key:'Receive',value:1},{key:'Pending',value:2}],
                showPerPage: [10, 15, 30, 50, 100, "All"],
                dataUrl: "/store_inventory/transfer-inventory-accessories-data",
                options: {
                    loader: false,
                    title: "Custom Datatable",
                    responseData: [],
                    columns: [
                        {
                            title: "SL",
                            type: "sl",
                            isVisible: true,
                            orderable: false,
                            textAlign: "center",
                        },
                        {
                            title: "Challan NO",
                            type: "text",
                            key: "challan_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Challan Date",
                            type: "text",
                            key: "challan_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "From Unit",
                            type: "text",
                            key: "from_unit",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "To Unit",
                            type: "text",
                            key: "to_unit",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },

                        {
                            title: "Total Qty",
                            type: "text",
                            key: "total_shift_qty",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Total Received Qty",
                            type: "text",
                            key: "received_qty",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Status",
                            type: "text",
                            key: "receive_status",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Send By",
                            type: "text",
                            key: "sender",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Receive By",
                            type: "text",
                            key: "receiver",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Receive At",
                            type: "text",
                            key: "received_time",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },

                    ],
                    meta: {},
                    links: {},
                    request: {
                        per_page: 15,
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
                        from_date: "",
                        to_date: "",
                        from_unit: "",
                        to_unit: "",
                        receive_status:"",
                    },
                },
                tableData: [],
                isReqActive: false,
                units:[{id:1,name:'MBM'},{id:2,name:'CEIL'},{id:3,name:'AQL'}],
                master_data:{},
                unitPermission:[]
            };
        },
        created()
        {
            this.userUnitPermission();
        },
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
            "options.filter.from_unit": function () {
                this.getListData();
            },
            "options.filter.to_unit": function () {
                this.getListData();
            },
            "options.filter.wash_type": function () {
                this.getListData();
            },
            "options.filter.receive_status": function () {
                this.getListData();
            }
        },

        computed: {
            totalReceivedQty(){
                if(this.master_data && this.master_data.accessories){
                    return this.master_data.accessories.reduce((total,item) => parseInt(total)+parseInt(item.receive_qty||0),0);
                }
                return 0;
            }
        },
        methods: {
            dateTimeFormat(date)
            {
                return moment.tz(date, 'Asia/Dhaka').format('DD-MM-YYYY h:mm A');
            },
            async userUnitPermission()
            {

                await axios.get("/store_inventory/transfer-inventory-accessories-user-unit-permission").then((response) => {
                    this.unitPermission = response.data;
                   
                });
                
            },
            copyAllReceiveQty()
            {
                if(this.master_data && this.master_data.accessories){
                    this.master_data.accessories.forEach(acc => {
                        acc.receive_qty = acc.transfer_qty;
                    });
                }
            },
            validateReceiveQty(acc)
            {
                if(Number(acc.receive_qty) > Number(acc.transfer_qty))
                {
                    acc.receive_qty = acc.transfer_qty;
                    $.notify("Receive quantity cannot be greater than transfer quantity.", "error");
                }
                else if(Number(acc.receive_qty) < 0)
                {
                    acc.receive_qty = 0;
                    $.notify("Receive quantity cannot be negative.", "error");
                }
            },
            //Start::DataTable
            async getListData(url) {
                this.options.loader = true;
                this.options.responseData = [];
                this.options.meta = {};
                this.options.links = {};
                await axios
                    .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter, this.options.exports) })
                    .then((res) => {
                        this.options.responseData = res.data.data;
                        this.options.links = res.data.links;
                        this.options.meta = res.data.meta;
                        this.options.loader = false;
                        if (this.options.responseData.length === 1 && this.options.request.search != '') {
                            const item = this.options.responseData[0];
                            if(item.id == this.options.request.search) {
                                this.viewChallanModal(item.id)
                            }
                        }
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
            async exportData(type) {
                this.options.exports.excel = type === 'excel';
                this.options.exports.csv = type === 'csv';
                const newTab = window.open('', '_blank');

                // Step 1: Show a loading message/spinner immediately in the new tab
                newTab.document.write(`
                <html>
                    <head>
                    <title>Loading...</title>
                    <style>
                        body {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        font-family: Arial, sans-serif;
                        font-size: 18px;
                        }
                    </style>
                    </head>
                    <body>
                    <div>🔄 Please wait, your download is being prepared...</div>
                    </body>
                </html>
                `);
                newTab.document.close();
                await axios.get("/production/challan/receive-list-data", { params: Object.assign(this.options.request, this.options.filter, this.options.exports) })
                    .then((response) => {
                        // if (response.data.download) {
                        //     window.open(response.data.download, '_blank');
                        //     this.options.exports.excel = "";
                        //     this.options.exports.csv = "";
                        // }
                        if (response.data.download) {
                            newTab.location.href = response.data.download;
                            this.options.exports.excel = "";
                            this.options.exports.csv = "";
                        } else {
                            newTab.document.body.innerHTML = '<div style="color: red;">❌ Failed to load the download link.</div>';
                        }
                    })
                    .catch((error) => {
                        newTab.document.body.innerHTML = '<div style="color: red;">❌ Something went wrong while preparing your file.</div>';
                        //  newTab.close();
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
            },
            printFunction(url) {
                window.open(url, "_blank", "height=600,width=800");
            },
            refreshTable() {
                this.options.request.search = "";
                for (let keyIndex in this.options.filter) {
                    if (this.options.filter.hasOwnProperty(keyIndex)) {
                        
                        this.options.filter[keyIndex] = "";
                        
                    }
                }
                this.getListData();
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
            filterPoNO(item) {
                return item.po_no?.toLowerCase().includes(this.filterPoNOInput.toLowerCase());
            },

            edit(challan_id) {
                this.editChallanId = challan_id;
                this.editModal = true;
                this.loader = true;
                this.master_data = {};
                axios.get("/store_inventory/transfer-inventory-accessories/" + challan_id).then((response) => {
                    this.loader = false;
                    this.master_data = response.data;
                   
                });
            },

            viewChallanModal(challan_id) {
                this.viewChallanId = challan_id;
                this.viewModal = true;
            },
            save() {
                if(this.btnLoader)
                {
                    return;
                }
                if(confirm("Are you sure to receive the items?"))
                {
                    this.btnLoader = true;
                    axios.post("/store_inventory/transfer-inventory-accessories", this.master_data)
                    .then((response) => {
                        this.btnLoader = false;
                        $.notify(response.data.message, response.data.status);
                        if (response.data.status === "success") {
                            
                            this.editModal = false;
                            this.getListData();
                        }
                    }).catch((error) => {
                        this.btnLoader = false;
                        $.notify("Something went wrong!", "error");
                        console.log(error);
                    });
                }
                
            },
            getRef(name) {
                return Array.isArray(name) ? name[0] : name;
            },
            focusNext(type, i) {
                this.$nextTick(() => {
                const el = this.$refs[`${type}_${i + 1}`];
                if (el) this.getRef(el).focus();
                });
            },
            focusPrev(type, i) {
                if (i === 0) return;
                this.$nextTick(() => {
                const el = this.$refs[`${type}_${i - 1}`];
                if (el) this.getRef(el).focus();
                });
            },
            focusSameRow(type, i) {
                this.$nextTick(() => {
                const el = this.$refs[`${type}_${i}`];
                if (el) this.getRef(el).focus();
                });
            }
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
    span.pull-right.cursor-pointer {
        position: absolute;
        right: 10px;
        top: 10px;
        color: #6a6a6a;
    }
    th.text-center.table-title {
        vertical-align: middle;
    }
    table th input {
        width: 100%;
    }
    div#challan_type_name div#vs1__combobox {
        padding: 0px !important;
    }
    .text-custom {
    color: #827979;
}

a#per-page-dropdown {
    padding: 0 5px;
    height: 30px !important;
    border: 1px solid #c4e5e8;
    border-radius: 5px !important;
    line-height: 30px;
}
a#per-page-dropdown:hover {
    background-color: white;
}
.dropdown-menu {
    margin: 0.4rem 0 0;
    padding-left: 0px !important;
}
.dropdown-button-menu div:not(:last-child) {
    border-bottom: 1px solid #ccc;
}
.dropdown-menu .btn i {
    padding-right: 10px;
    margin: 0;
}
.dropdown-menu span.text-black {
    line-height: 35px;
    font-size: 14px;
}
span.pull-right.cursor-pointer.position-absolute {
    position: absolute;
    right: 0;
    top: 20%;
}
a.dropdown-item.btn:hover {
    background: #f1f1f1;
}
.sticky-head2{
        position: sticky;
        top: 25px;
        z-index: 999;
        background-color: #fff;
    }
    .form-control-sm{
    height: 25px !important;
    border-radius: 4px;
}
.fabric-table th,
.fabric-table td{
    white-space: nowrap;
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
}
</style>

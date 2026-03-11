<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-10">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button"
                                    class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{
                                        checkPerPage !== '' ? checkPerPage : options.request.per_page
                                    }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                        :key="show_per_page_index" class="dropdown-item"
                                        @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <div class="btn-group column-hide-show" role="group">
                                <button id="per-page-dropdown" type="button"
                                    class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="lar la-eye-slash"></i>
                                </button>
                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                                    style="padding: 25px">
                                    <div class="dropdown-item">
                                        <h6 class="bold">
                                            You can show or hide your specific column
                                        </h6>
                                    </div>
                                    <hr>
                                    <div class="dropdown-item scroll">
                                        <div class="row pt-2">
                                            <div class="col-12 d-flex justify-content-between"
                                                v-for="(column, column_index) in options.columns" :key="column_index"
                                                style="padding-bottom: 0px; padding-top: 3px">
                                                <h6>{{ column.title }}</h6>
                                                <div
                                                    class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                    <input type="checkbox"
                                                        class="custom-control-input bg-primary float-right"
                                                        @change="column.isVisible = !column.isVisible"
                                                        :id="column_index" :checked="column.isVisible">
                                                    <label class="custom-control-label" style="min-width: 0px;"
                                                        :for="column_index"></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="dropdown-item">
                                        <button class="btn btn-sm btn-default float-right" type="button"
                                            @click="resetColumnHide">Clear
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <template v-for="(export_info, export_index) in Object.keys(options.exports)">
                                <a href="javascript:void(0)" v-if="export_info === 'csv'"
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-success btn-sm rounded-pill mr-1">{{
                                        export_info.toUpperCase()
                                    }}</a>

                                <a href="javascript:void(0)" v-else-if="export_info === 'excel'"
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-warning btn-sm rounded-pill mr-1">{{
                                        export_info.toUpperCase()
                                    }}</a>

                                <a href="javascript:void(0)" v-else-if="export_info === 'pdf'"
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-primary btn-sm rounded-pill mr-1">{{
                                        export_info.toUpperCase()
                                    }}</a>

                                <a href="javascript:void(0)" v-else-if="export_info === 'print'"
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-secondary btn-sm rounded-pill mr-1">{{
                                        export_info.toUpperCase()
                                    }}</a>

                                <a href="javascript:void(0)" v-else
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-dark btn-sm rounded-pill mr-1">{{ export_info.toUpperCase()
                                    }}</a>

                            </template>
                            <a href="javascript:void(0)" @click.prevent="refreshTable"
                                class="btn btn-primary btn-sm rounded-pill mr-1">
                                <i class="la la-refresh"></i> Refresh
                            </a>
                            <a href="/store_inventory/gate_in/download-details" target="_blank"
                                class="btn btn-outline-dark btn-sm rounded-pill" @click="downloanDetails">
                                <i class="las la-cloud-download-alt"></i>
                                EXCEL DETAILS
                            </a>
                        </div>
                        <div class="col-sm-12 col-md-2">
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input clearable"
                                    v-model.lazy="options.request.search" autofocus
                                    placeholder="Type here to search...">
                                <!--<span class="fa fa-times form-control-clear"></span>-->
                            </div>
                        </div>
                    </div>
                    <template>
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="table-container">
                                    <table class="table table-striped table-hover table-bordered" id="app-table">
                                        <thead>
                                            <tr>
                                                <th class="text-center table-title"
                                                    v-for="(column, index) in options.columns" v-if="column.isVisible"
                                                    :key="index">
                                                    <template v-if="column.key == 'lc_number'">
                                                        <input
                                                            style="background-color: white; width: 160px; margin: 0 auto !important;"
                                                            v-model="options.filter.lc_no"
                                                            @keyup.enter="getListData()"
                                                            type="text" class="form-control"
                                                            placeholder="Import LC No.">
                                                    </template>
                                                    <template v-else-if="column.key == 'inv_no'">
                                                        <input
                                                            style="background-color: white; width: 160px; margin: 0 auto !important;"
                                                            v-model="options.filter.inv_no"
                                                            @keyup.enter="getListData()"
                                                            type="text" class="form-control" placeholder="Invoice No.">
                                                    </template>
                                                    <template v-else-if="column.key == 'package'">
                                                        <input
                                                            style="background-color: white; width: 160px; margin: 0 auto !important;"
                                                            v-model="options.filter.package"
                                                            @keyup.enter="getListData()"
                                                            type="number" class="form-control" placeholder="Package">
                                                    </template>
                                                    <template v-else-if="column.key == 'transp_doc_no1'">
                                                        <input
                                                            style="background-color: white; width: 160px; margin: 0 auto !important;"
                                                            v-model="options.filter.bill_no"
                                                            @keyup.enter="getListData()"
                                                            type="text" class="form-control" placeholder="Bill No.">
                                                    </template>
                                                    <template v-else>
                                                        {{ column.title }}
                                                    </template>

                                                    <template
                                                        v-if="column.key == 'lc_number' || column.key == 'inv_no' || column.key == 'package' || column.key == 'transp_doc_no1'">
                                                        <template v-if="column.orderable">
                                                            <span class="pull-right cursor-pointer"
                                                                style="position: absolute; top: 16px; right: 5px"
                                                                v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer"
                                                                style="position: absolute; top: 16px; right: 5px"
                                                                v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer"
                                                                style="position: absolute; top: 16px; right: 5px" v-else
                                                                @click.prevent="orderable(column)">
                                                                &#8593;
                                                                &#8595;
                                                            </span>
                                                        </template>
                                                    </template>
                                                    <template v-else>
                                                        <template v-if="column.orderable">
                                                            <span class="pull-right cursor-pointer"
                                                                v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer"
                                                                v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else
                                                                @click.prevent="orderable(column)">
                                                                &#8593;
                                                                &#8595;
                                                            </span>
                                                        </template>
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <!--                            @contextmenu.prevent="openAction(row_index)"-->
                                            <!--                            @click="closeAction"-->
                                            <template v-else>
                                                <template v-if="options.responseData.length > 0">
                                                    <tr v-for="(row, row_index) in options.responseData"
                                                        :key="row_index">
                                                        <td class="text-center"
                                                            v-for="(column, column_index) in options.columns"
                                                            v-if="column.isVisible" :key="column_index">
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
                                                                <component :is="column.componentName"
                                                                    :value="row[column.key]" :item="row" />
                                                            </template>
                                                            <template v-else-if="column.type === 'action'">
                                                                <component :is="column.componentName" :item="row"
                                                                    :value="row[column.key]" :row_index="row_index" />
                                                            </template>
                                                            <template v-else-if="column.type === 'custom-html'">
                                                                <span :class="column.className"
                                                                    v-html="column.modifier(row[column.key], row)"></span>
                                                            </template>

                                                            <template v-else-if="column.type === 'button'">
                                                                <a style="color: #3490dc" @click="receive_qty(row)">{{
                                                                    row[column.key] }}</a>
                                                            </template>
                                                        </td>
                                                    </tr>
                                                </template>

                                                <template v-if="records.length > 0">
                                                    <tr v-for="record in records">
                                                        <td class="text-center"
                                                            style="background: #fefed2; padding: 10px 8px;"
                                                            :colspan="options.columns.length" v-html="record"></td>
                                                    </tr>
                                                </template>
                                            </template>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row row-pagination" v-if="options.loader === false">
                            <div class="col-sm-12 col-md-12">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item"
                                            :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.first)">
                                                <i class="las la-angle-double-left"></i> First
                                            </a>
                                        </li>
                                        <li class="page-item"
                                            :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                                title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template
                                            v-for="(pagination, pagination_index) in options.links.pagination_links">
                                            <li class="page-item"
                                                :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                    {{ pagination.label }}
                                                </a>
                                            </li>
                                        </template>


                                        <li class="page-item"
                                            :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" title="Next"
                                                @click.prevent="getListData(options.links.next)">
                                                <i class="las la-angle-right"></i>
                                            </a>
                                        </li>
                                        <li class="page-item"
                                            :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.last)">
                                                Last <i class="las la-angle-double-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>

                    </template>
                </div>
                <v-app>
                    <!-- receive  modal -->
                    <v-dialog v-model="dialog" persistent max-width="500px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6 class="font-weight-bold modal-h4 text-center">
                                    Receive Quantity - {{ inputField.invoice_no }}
                                </h6>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group has-float-label has-required">
                                                <input type="text" v-model="inputField.challan_no" class="form-control"
                                                    id="challan_no" autocomplete="off" placeholder="Enter Challan No" />

                                                <label for="challan_no">Challan No</label>
                                            </div>
                                            <div class="form-group has-float-label">
                                                <input type="date" v-model="inputField.receive_date
                                                    " class="datepicker form-control" id="receive_date"
                                                    autocomplete="off" readonly />
                                                <label for="receive_date">Receive Date :</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group has-float-label">
                                                <input type="number" v-model="inputField.package" class="form-control"
                                                    id="package" autocomplete="off" />

                                                <label for="package">Package Qty</label>
                                            </div>
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="inputField.pkg_uom" class="form-control"
                                                    id="pkg_uom" autocomplete="off" readonly="readonly" />

                                                <label for="pkg_uom">Package UOM</label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col">
                                            <div class="photo-section text-center">
                                                <div class="camera-button">
                                                    <button type="button"
                                                        class=" btn btn-sm- btn-outline-primary button is-rounded"
                                                        :class="{ 'is-primary': !isCameraOpen, 'is-danger': isCameraOpen }"
                                                        @click="toggleCamera">
                                                        <span v-if="!isCameraOpen">Open Camera</span>
                                                        <span v-else>Close Camera</span>
                                                    </button>
                                                </div>

                                                <div v-show="isCameraOpen && isLoading" class="camera-loading">
                                                    <ul class="loader-circle">
                                                        <li></li>
                                                        <li></li>
                                                        <li></li>
                                                    </ul>
                                                </div>

                                                <div v-if="isCameraOpen" v-show="!isLoading" class="camera-box mt-1"
                                                    :class="{ 'flash': isShotPhoto }">

                                                    <div class="camera-shutter" :class="{ 'flash': isShotPhoto }"></div>

                                                    <video v-show="!isPhotoTaken" ref="camera" :width="450"
                                                        :height="337.5" autoplay></video>


                                                </div>

                                                <div v-if="isCameraOpen && !isLoading" class="camera-shoot">
                                                    <button type="button" class="button" @click="takePhoto">
                                                        <img :src="url + '/assets/img/camera--v2.png'">
                                                    </button>
                                                </div>
                                                <canvas id="photoTaken" ref="canvas" :width="450" :height="337.5"
                                                    style="display:none"></canvas>
                                            </div>

                                            <div class="show-photo" v-if="imageData.length > 0">
                                                <div class="row">
                                                    <div v-for="(img, k) in imageData" class="col-2 p-0">
                                                        <a style="vertical-align: 1px !important;border:1px solid red; border-radius:25px !important; background: red !important; color:#fff !important; position:relative; top: 20px;"
                                                            type="button" @click="deleteFile(img, k)"
                                                            class="fa fa-times">
                                                        </a>
                                                        <img :src="img" style="width:auto; height:50px; margin:5px;">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="blue darken-1" text @click="modalClose">
                                    Close
                                </v-btn>
                                <v-btn color="blue darken-1" @click="store_receive_qty" style="color: white"
                                    :disabled="btnLoader === true || inputField.gate_in_id != null">
                                    <i v-if="btnLoader === true" class="fa fa-spinner fa-spin"></i> <i v-else
                                        class="fa fa-floppy-o"></i> Done
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- end receive modal -->
                </v-app>
            </div>
        </div>
        <slip_print :data="slip_data" v-if="printDialog" class="slippart" style="display:none;"></slip_print>

    </div>
</template>
<script>
import slip_print from "./SlipPrint.vue";
export default {
    name: "GateInList",
    components: {
        slip_print,
    },
    data() {
        return {
            imageData: [],
            btnLoader: false,
            dialog: false,
            printDialog: false,
            selectedItem: null,
            isCameraOpen: false,
            isPhotoTaken: false,
            isShotPhoto: false,
            isLoading: false,
            link: '#',
            inputField: {
                package: 0,
                pkg_uom: "",
                challan_no: "",
                receive_date: null,
                invoice_no: "",
                gate_in_id: null,
            },
            errors: {},
            slip_data: {},

            url: window.location.origin,
            dataUrl: window.location.origin + '/store_inventory/gate_in/list-data',
            viewMenu: false,
            top: '0px',
            left: '0px',
            defaultOrder: '',
            checkPerPage: '',
            oldRowIndex: '',
            showPerPage: [
                10, 20, 30, 50, 100, 'All'
            ],
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: false,
                        orderable: false
                    },
                    {
                        title: 'ILC No',
                        type: 'text',
                        key: 'lc_number',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'inv_no',
                        /*key: 'imp_code',*/
                        isVisible: true,
                        orderable: true
                    },
                    // {
                    //     title: 'Gate In No',
                    //     type: 'text',
                    //     key: 'gate_in_code',
                    //     isVisible: true,
                    //     orderable: false
                    // },
                    {
                        title: 'PKG Qty',
                        type: 'button',
                        key: 'package',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'PKG Uom',
                        type: 'text',
                        key: 'pkg_uom',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Value',
                        type: 'text',
                        key: 'pkg_value',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Ship Mode',
                        type: 'text',
                        key: 'shipping_mode_name',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'transp_doc_no1',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'BL Date',
                        type: 'text',
                        key: 'transp_doc_date',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Supplier',
                        type: 'text',
                        key: 'sup_name',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Receipt',
                        type: 'component',
                        key: 'receipt',
                        isVisible: true,
                        orderable: true,
                        componentName: 'gate-in-print-slip'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 30,
                    search: "",
                    orderBy: "",
                    orderDir: ""
                },
                exports: {
                    csv: window.location.origin + '/store_inventory/gate_in/gate-in-export-csv',
                    excel: window.location.origin + '/store_inventory/gate_in/gate-in-export-excel',
                    pdf: window.location.origin + '/store_inventory/gate_in/gate-in-export-pdf',
                    print: window.location.origin + '/store_inventory/gate_in/gate-in-export-print',
                },
                filter: {
                    lc_no: null,
                    inv_no: null,
                    package: null,
                    bill_no: null
                },
            },
            records: [],
        };
    },
    props: ["data"],
    mounted() {
        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show",
                function (e) {
                    e.stopPropagation();
                }
            );
        })
        this.getListData()
    },
    watch: {
        'options.request.per_page': function () {
            this.getListData()
        },
        'options.request.search': function () {
            this.getListData()
        },
        // 'options.filter.lc_no': function (p, n) {
        //     if (p != n && n.length == 0) {
        //         this.getListData();
        //     }
        // },
        // 'options.filter.inv_no': function (p, n) {
        //     if (p != n && n.length == 0) {
        //         this.getListData();
        //     }
        // },
        // 'options.filter.package': function (p, n) {
        //     if (p != n && n.length == 0) {
        //         this.getListData();
        //     }
        // },
        // 'options.filter.bill_no': function (p, n) {
        //     if (p != n && n.length == 0) {
        //         this.getListData();
        //     }
        // }
    },
    methods: {
        async downloanDetails() {
            await axios.get('store_inventory/gate_in/download-details')

        },
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios.get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                .then(res => {
                    this.options.responseData = Object.values(res.data.data)
                    this.options.links = res.data.links
                    this.options.meta = res.data.meta
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })

            if (this.options.request.search && this.options.request.search.length > 0) {
                await axios.get('/store_inventory/gate_in/search_already_gate_in_info', { params: { search: this.options.request.search } })
                    .then(res => {
                        this.records = res.data
                    })
                    .catch(err => {
                        console.log(err)
                        if (err && err.response && err.response.data && err.response.data.message && err.response.data.message.length > 0) {
                            $.notify(err.response.data.message, 'error');
                        }
                    })
            }
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData()
        },
        loadPerPageData(value) {
            this.checkPerPage = value
            this.options.request.per_page = (value === 'All' ? this.options.meta.total : value)
        },
        resetColumnHide() {
            this.options.columns.map(item => {
                return item.isVisible = true
            })
        },
        async exportData(url, type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request)
            };

            if (type === 'print') {
                this.printFunction(url + '?q=' + JSON.stringify(params))
            } else {
                window.open(url + '?q=' + JSON.stringify(params), '_blank')
            }
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    if (keyIndex === 'status') {
                        this.options.filter[keyIndex] = 1;
                    } else {
                        this.options.filter[keyIndex] = '';
                    }
                }
            }
        },
        orderable(column) {
            if (this.defaultOrder === '') {
                this.defaultOrder = 'desc';
                this.setOrderable(column.key, this.defaultOrder)
            } else if (this.defaultOrder === 'desc') {
                this.defaultOrder = 'asc';
                this.setOrderable(column.key, this.defaultOrder)
            } else {
                this.defaultOrder = '';
                this.setOrderable(column.key, this.defaultOrder)
            }
        },
        receive_qty(item) {
            this.inputField.receive_date = new Date()
                .toISOString()
                .slice(0, 10);

            this.selectedItem = item;
            this.inputField.gate_in_id = item.gate_in_id;
            this.inputField.challan_no = item.challan_no ? item.challan_no : "";
            this.inputField.package = item.package;
            this.inputField.pkg_uom = item.pkg_uom;
            this.inputField.invoice_no = item.imp_code;

            this.dialog = true;
        },
        store_receive_qty() {

            let self = this;
            try {
                if (this.inputField.challan_no.trim().length == 0) {
                    $.notify("Challan No is required!", "error");
                } else {
                    this.btnLoader = true;
                    this.inputField.images = this.imageData;
                    axios.put(this.url + "/store_inventory/gate_in/" + this.selectedItem.id, this.inputField)
                        .then(function (response) {

                            // console.log(response.data);
                            $.notify(response.data.message, response.data.type);
                            if (response.data.type === "success") {
                                Object.values(self.options.responseData).forEach(
                                    (val, index) => {
                                        if (val.id == self.selectedItem.id) {
                                            val.challan_no =
                                                self.inputField.challan_no;
                                            val.gate_in_code = response.data.gate_in_code;
                                            val.gate_in_id = response.data.gate_in_id;
                                        }
                                    }
                                );
                                self.modalClose();
                            }
                            this.btnLoader = false;
                        })
                        .catch(err => {
                            this.btnLoader = false;
                        });
                }
            } catch (e) {
                console.log(e);
            }
        },
        printSlip(item) {
            this.printDialog = false;
            axios
                .get(this.url + "/store_inventory/gate_in/slip_data/" + item.id)
                .then((response) => {
                    this.slip_data.challan_no = item.challan_no;
                    this.slip_data.gate_in_code = item.gate_in_code;
                    this.printDialog = true;
                    this.options.responseData.splice(this.options.responseData.indexOf(item), 1);
                });
        },
        modalClose() {
            this.isCameraOpen = false;
            this.isPhotoTaken = false;
            this.isShotPhoto = false;
            this.isLoading = false;
            this.imageData = [];
            this.dialog = false;
        },
        toggleCamera() {
            if (this.isCameraOpen) {
                this.isCameraOpen = false;
                this.isPhotoTaken = false;
                this.isShotPhoto = false;
                this.stopCameraStream();
            } else {
                this.isCameraOpen = true;
                this.createCameraElement();
            }
        },

        createCameraElement() {
            this.isLoading = true;

            const constraints = (window.constraints = {
                audio: false,
                video: {
                    exact: 'environment'
                },

            });


            navigator.mediaDevices
                .getUserMedia(constraints)
                .then(stream => {
                    this.isLoading = false;
                    this.$refs.camera.srcObject = stream;
                })
                .catch(error => {
                    this.isLoading = false;
                    alert("May the browser didn't support or there is some errors.");
                });
        },

        stopCameraStream() {
            let tracks = this.$refs.camera.srcObject.getTracks();

            tracks.forEach(track => {
                track.stop();
            });
        },

        takePhoto() {
            let self = this;
            if (!self.isPhotoTaken) {
                self.isShotPhoto = true;

                const FLASH_TIMEOUT = 50;

                setTimeout(() => {
                    self.isShotPhoto = false;
                }, FLASH_TIMEOUT);
            }

            // self.isPhotoTaken = !self.isPhotoTaken;

            const context = self.$refs.canvas.getContext('2d');
            context.drawImage(self.$refs.camera, 0, 0, 450, 337.5);

            const canvas = document.getElementById("photoTaken").toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
            self.imageData.push(canvas);
        },
        deleteFile(item, k) {
            this.imageData.splice(k, 1);
        }
    },
};
</script>
<style scoped>
.v-tag-custom-style .vue-tags-input .ti-input {
    width: 102% !important;
    border-radius: 6px !important;
    height: auto !important;
}

.vs__search,
.vs__search:focus {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background: none;
    border: 1px solid transparent;
    border-left: none;
    box-shadow: none;
    color: var(--vs-search-input-color);
    flex-grow: 1;
    font-size: var(--vs-font-size);
    line-height: var(--vs-line-height);
    margin: 4px 0 0;
    max-width: 100%;
    outline: none;
    padding: 0 7px;
    width: 0;
    z-index: 1;
    height: 20px;
}

.table-title {
    background-color: #089bab;
    color: #ffffff
}

.per_page {
    border: 1px solid #089bab;
}

.has-search {
    margin-bottom: -5px !important;
}

.has-search .form-control-feedback {
    position: absolute;
    z-index: 2;
    display: block;
    width: 2.375rem;
    height: 2.375rem;
    line-height: 2.2rem;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.has-search .form-control-clear {
    position: relative;
    z-index: 2;
    display: block;
    width: 27.375rem;
    height: 0;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.search-input {
    border-radius: 20px !important;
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
    margin-top: 0px
}




/*Scrollable and fixed column table*/

.table-container {
    width: 100%;
    height: 500px;
    overflow: scroll;
}

table th,
table td {
    white-space: nowrap;
}

table tr th {
    position: sticky;
    top: 0;
    z-index: 9;
    background: #089bab;
}
</style>

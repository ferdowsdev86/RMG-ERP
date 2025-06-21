<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right top-breadcrumbs">
                    <button class="btn btn-primary btn-sm" @click="addItem"><i class="las la-plus-circle"></i> Add New</button>
                    <a :href="base_url+'/production/cut-plan'" class="btn btn-outline-primary btn-sm"><i class="fa fa-cut"></i> Cut Plan</a>
                </div>
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-10">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
                                </div>
                            </div>
                        </div>
                        <br/>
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
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key == 'order_code'">
                                                                {{ row.order_data ? (JSON.parse(row.order_data).length > 0 ? JSON.parse(row.order_data).map(item => item.order_code).join(', ') : '') : row.order_code }}
                                                            </template>
                                                            <template v-else>
                                                                {{ row[column.key] }}
                                                            </template>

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

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <!-- <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editItem(row)"><i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                                    </a> -->
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="bundleRecord(row)"><i class="text-info fa fa-list bigger-120"></i> <span class="text-black">Bundle Record</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="bundleSlip(row)"><i class="text-success fa fa-th-large bigger-120"></i> <span class="text-black">Bundle Slip</span>
                                                                    </a>

                                                                </div>
                                                            </div>
                                                            <!-- </center> -->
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
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close  text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="cut_no" v-model="fields.cut_no" autocomplete="off" />
                                                <label for="cut_no">Cut No.</label>
                                                <small v-if="errors.cut_no" class="text-danger">{{ errors.cut_no[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.order_id" :filterable="false" :options="order_list" @input="getStyleList();getPOList();" label="order_code"
                                                    :reduce="(order) =>order.order_id"  @search="onOrderSearch" id="order_id" placeholder="Search Order No. ...">
                                                    <template slot="no-options">
                                                        Type to search order ...
                                                    </template>
                                                </v-select>
                                                <label for="order_id">Order</label>
                                                <small v-if="errors.order_id" class="text-danger">{{errors.order_id[0]}}</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.stl_id" @input="getStylePartsData" :options="style_list" label="stl_no"
                                                    :reduce="(stl) =>stl.stl_id" id="stl_no" placeholder="Search Style No. ...">
                                                    <template slot="no-options">
                                                        Type to search Style No. ...
                                                    </template>
                                                </v-select>
                                                <label for="stl_no">Style No.</label>
                                                <small v-if="errors.stl_id" class="text-danger">{{errors.stl_id[0]}}</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="stl_remarks" v-model="fields.stl_remarks" autocomplete="off" />
                                                <label for="stl_remarks">Style Remarks</label>
                                                <small v-if="errors.stl_remarks" class="text-danger">{{ errors.stl_remarks[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.po_id" @input="getPOSizeData" :options="po_list" label="po_no"
                                                    :reduce="(po) =>po.po_id"  id="po_no" placeholder="Search PO No. ...">
                                                    <template slot="no-options">
                                                        Type to search PO No. ...
                                                    </template>
                                                </v-select>
                                                <label for="po_no">PO No.</label>
                                                <small v-if="errors.po_id" class="text-danger">{{errors.po_id[0]}}</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="po_remarks" v-model="fields.po_remarks" autocomplete="off" />
                                                <label for="po_remarks">Color</label>
                                                <small v-if="errors.po_remarks" class="text-danger">{{ errors.po_remarks[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="body" v-model="fields.body" autocomplete="off" />
                                                <label for="body">Body</label>
                                                <small v-if="errors.body" class="text-danger">{{ errors.body[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="start_no" v-model="fields.start_no" autocomplete="off" />
                                                <label for="start_no">Start No</label>
                                                <small v-if="errors.start_no" class="text-danger">{{ errors.start_no[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="bundle_start_no" v-model="fields.bundle_start_no" autocomplete="off" />
                                                <label for="bundle_start_no">Bundle Start</label>
                                                <small v-if="errors.bundle_start_no" class="text-danger">{{ errors.bundle_start_no[0] }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-7 d-flex">
                                            <table class="table table-bordered table-sm" width="65%">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center bg-primary text-white">Size</th>
                                                        <th class="text-center bg-primary text-white">No of Sizes</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <tr v-for="(size,i) in fields.po_size" :key="i">
                                                        <td style="height:45px !important;" class="text-center">{{ size.size }}</td>
                                                        <td style="height:45px !important;">
                                                            <input type="text" v-model="size.no_of_size" class="form-control text-center" :id="`size_${i}`">
                                                        </td>
                                                    </tr>
                                                    <template v-if="fields.po_size.length < fields.parts.length">
                                                        <tr v-for="(row, index) in (fields.parts.length - fields.po_size.length)" :key="index+'_pp'">
                                                            <td style="height:45px !important;"></td>
                                                            <td style="height:45px !important;"></td>
                                                        </tr>
                                                    </template>
                                                    <tr v-if="fields.po_size.length > 0">
                                                        <td style="height:45px !important;"><b>Total</b></td>
                                                        <td style="height:45px !important;" class="text-center"><b>{{ fields.po_size.length > 0 ? fields.po_size.reduce((total, item) => parseInt(total) + parseInt(item.no_of_size || 0), 0) : 0 }}</b></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered table-sm" width="35%">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center bg-primary text-white">Parts</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(part,i) in fields.parts" :key="i">
                                                        <td style="height:45px !important;">({{ i+1 }}) {{ part.name }}</td>
                                                    </tr>
                                                    <template v-if="fields.po_size.length > fields.parts.length">
                                                        <tr v-for="(row, index) in (fields.po_size.length - fields.parts.length)" :key="index+'_pp'">
                                                            <td style="height:45px !important;"></td>
                                                        </tr>
                                                    </template>
                                                    <tr v-if="fields.po_size.length > 0">
                                                        <td style="height:45px !important;"><b>{{ fields.parts.length }}</b></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-5">

                                            <table class="table table-bordered table-sm" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center bg-primary text-white">Bundles</th>
                                                        <th class="text-center bg-primary text-white">Shade</th>
                                                        <th class="text-center bg-primary text-white">Delivery Date</th>
                                                        <th class="text-center bg-primary text-white"><i class="fa fa-trash"></i></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(shade,i) in fields.shades" :key="i">
                                                        <td>
                                                            <input type="text" v-model="shade.qty" @input="setDeliveryDate" class="form-control text-center" :id="`qty_${i}`">
                                                        </td>
                                                        <td>
                                                            <input type="text" v-model="shade.shade" class="form-control" :id="`shade_${i}`">
                                                        </td>
                                                        <td>
                                                            <input type="date" v-model="shade.delivery_dt" class="form-control" :id="`delivery_dt_${i}`">
                                                        </td>
                                                        <td class="text-center">
                                                            <button v-if="i !== 0" type="button" data-toggle="tooltip"
                                                                                data-placement="top" title="Remove"
                                                                                data-original-title="Remove"
                                                                                class="btn btn-xs btn-danger mb-1" @click="
                                                                                    removeRow(i)
                                                                                ">
                                                                                <i class="ace-icon fa fa-trash"></i>
                                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total</b>: <b>{{ fields.po_size.length > 0 && fields.shades.length > 0 ? parseInt(fields.po_size.reduce((total, item) => parseInt(total) + parseInt(item.no_of_size || 0), 0) * fields.shades.reduce((total, item) => parseInt(total) + parseInt(item.qty || 0), 0)) : 0 }}</b>
                                                        </td>
                                                        <td colspan="2"></td>
                                                        <td class="text-center">
                                                            <button type="button" data-toggle="tooltip"
                                                            data-placement="top" title="Remove"
                                                            data-original-title="Remove"
                                                            class="btn btn-xs btn-success mb-1" @click="
                                                                addRow()
                                                            ">
                                                            <i class="ace-icon fa fa-plus-circle"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-md-12 text-right">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <BundleRecord  v-if="bundleRecordModal" :bundle_recode="viewData"
        @hideModal="bundleRecordModal = false" />
        <BundleSlip v-if="bundleSlipModal" :item="viewData" :countries="countries" :bundleid="selected_id" @hideModal="bundleSlipModal = false" />

    </div>
</template>

<script>
import BundleRecord from './BundleRecord.vue';
import BundleSlip from './BundleSlip.vue';
export default {
    name:'BundleCut',
    components: {
        BundleRecord,BundleSlip
    },
    data() {
        return {
            base_url:window.location.origin,
            btnLoader:false,
            dialog: false,
            bundleRecordModal: false,
            bundleSlipModal: false,
            modalType:'Add',
            modalTitle:'',
            countries: [],
            selected_id:null,
            fields:{},
            errors:{},
            order_list:[],
            style_list:[],
            po_list:[],
            viewData:[],
            editIndex:'',
            delayTimeout:null,

            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/production/bundle-cut-data-list",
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
                        textAlign:'center'
                    },
                    {
                        title: "Code",
                        type: "text",
                        key: "code",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Cut No.",
                        type: "text",
                        key: "cut_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Style No",
                        type: "text",
                        key: "stl_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Season",
                        type: "text",
                        key: "se_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Order No",
                        type: "text",
                        key: "order_code",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    // {
                    //     title: "PO No",
                    //     type: "text",
                    //     key: "po_no",
                    //     isVisible: true,
                    //     orderable: true,
                    //     textAlign:'center'
                    // },
                    // {
                    //     title: "Country",
                    //     type: "text",
                    //     key: "cnt_name",
                    //     isVisible: true,
                    //     orderable: true,
                    //     textAlign:'center'
                    // },
                    // {
                    //     title: "PO Color",
                    //     type: "text",
                    //     key: "clr_name",
                    //     isVisible: true,
                    //     orderable: true,
                    //     textAlign:'center'
                    // },
                    {
                        title: "Style Remarks",
                        type: "text",
                        key: "stl_remarks",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Color Remarks",
                        type: "text",
                        key: "po_remarks",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Body",
                        type: "text",
                        key: "body",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Start No",
                        type: "text",
                        key: "start_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign:'center'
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
                filter: {},
            },
        };
    },
    mounted() {
        this.getListData();

    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getListData();
            }, 1000);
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
        removeRow(i)
        {
            this.fields.shades.splice(i, 1);
        },
        addRow(){
            this.fields.shades.push({qty:'',shade:'',delivery_dt:''});
        },
        addItem(){
            this.fields = {
                id:"",
                cut_no:"",
                order_id:"",
                stl_id:"",
                po_id:"",
                stl_remarks:"",
                po_remarks:"",
                body:"",
                start_no:"",
                bundle_start_no:"",
                parts: [],
                po_size:[],
                shades:[
                    {qty:'',shade:'',delivery_dt:''},
                    {qty:'',shade:'',delivery_dt:''},
                    {qty:'',shade:'',delivery_dt:''},
                    {qty:'',shade:'',delivery_dt:''},
                    {qty:'',shade:'',delivery_dt:''},
                    {qty:'',shade:'',delivery_dt:''},
                    {qty:'',shade:'',delivery_dt:''},
                    {qty:'',shade:'',delivery_dt:''},
                    {qty:'',shade:'',delivery_dt:''},
                    {qty:'',shade:'',delivery_dt:''}
                ],
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Bundle Cut`;
            this.editIndex = '';
        },
        editItem(data){
            this.fields = {
                id:data.id,
                bank_id:data.bank_id,
                exc_rate:data.exc_rate,
                lc_charge:data.lc_charge,
                exc_date: data.exc_date
            };
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Bank LC Charge Edit`;
        },

        save(){
            if(this.fields.cut_no)
            {
                if(this.fields.stl_id)
                {
                    if(this.fields.po_id)
                    {
                        if(this.fields.start_no)
                        {
                            if(this.fields.bundle_start_no)
                            {
                                this.btnLoader = true;
                                axios.post('/production/bundle-cut',this.fields)
                                .then(res => {
                                    this.btnLoader = false;
                                    $.notify(res.data.message,res.data.status);
                                    if(res.data.status === 'success')
                                    {
                                        this.dialog=false;
                                        this.getListData();
                                    }

                                })
                                .catch(err=>{
                                    console.log(err);
                                });
                            }else{
                                $.notify('The bundle start no is required','error');
                            }
                        }else{
                            $.notify('The start no is required','error');
                        }
                    }else{
                        $.notify('The po no is required','error');
                    }
                }else{
                    $.notify('The style no required','error');
                }
            }else{
                $.notify('The cut no is required','error');
            }
        },

        bundleRecord(data)
        {
            this.viewData = JSON.parse(JSON.stringify(data));
            this.bundleRecordModal = true;
            /*axios.get(`${this.dataUrl}/${data.id}/records`)
                .then(res => {
                    this.viewData = res.data;
                    this.bundleRecordModal = true;
                })
                .catch(err => console.log(err));*/
        },

        // saveNumOfItem(masterId, numberOfItem) {
        //     axios.patch(`${this.dataUrl}/${masterId}/records`, { 'num_of_item': numberOfItem })
        //         .then(res => {
        //             console.log(res);
        //             // this.viewData = res.data;
        //             // this.bundleRecordModal = true;
        //         })
        //         .catch(err => console.log(err));
        // },

        bundleSlip(data)
        {
            axios.get(`${this.dataUrl}/${data.id}/slips`)
                .then(res => {
                    this.viewData = res.data.value;
                    this.countries = res.data.countries;
                    this.selected_id = data.bundle_id;
                    this.bundleSlipModal = true;
                })
                .catch(err => console.log(err));
        },

        onOrderSearch(search, loading) {
            if (search.length) {
                loading(true);
                this.order_list = [];
                axios
                    .get(`/production/bundle-cut-order-list?search_text=${search}`)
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
            }
        },
        getStyleList() {
            if (this.fields.order_id) {
                this.style_list = [];
                let order = this.order_list.filter((order) => {
                                return parseInt(order.order_id) == parseInt(this.fields.order_id);
                            })[0];
                axios
                    .get(`/production/bundle-cut-style-list?stl_id=${order.stl_id}`)
                    .then((response) => {
                        this.style_list = response.data;
                        this.fields.stl_id = order.stl_id;
                        this.getStylePartsData();
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        getPOList() {
            if (this.fields.order_id) {
                this.po_list = [];
                axios
                    .get(`/production/bundle-cut-po-list?order_id=${this.fields.order_id}`)
                    .then((response) => {
                        this.po_list = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        getPOSizeData() {
            if (this.fields.po_id) {
                this.fields.po_size = [];
                axios
                    .get(`/production/bundle-cut-po-size-list?po_id=${this.fields.po_id}`)
                    .then((response) => {
                        this.fields.po_size = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        getStylePartsData() {
            if (this.fields.stl_id) {
                this.fields.parts = [];
                axios
                    .get(`/production/bundle-cut-style-parts-list?stl_id=${this.fields.stl_id}`)
                    .then((response) => {
                        this.fields.parts = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },
        setDeliveryDate()
        {
            if(this.fields.shades.length > 0 && this.fields.po_id)
            {
                let po = this.po_list.filter((po) => {
                                return parseInt(po.po_id) == parseInt(this.fields.po_id);
                            })[0];
                Object.values(this.fields.shades).forEach((item) => {
                    if(parseInt(item.qty) > 0)
                    {
                        item.delivery_dt = po ? po.delivery_date : '';
                    }
                });
            }
        }
    }
}
</script>

<style scoped>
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
.top-breadcrumbs{
    position: absolute;
    top: -55px;
    left: -20px;
}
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
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.c-table td{
    white-space:nowrap;
}
.custom-input-div{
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
.sticky-head{
    position:sticky;
    top:0;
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

table.c-table thead th{
    white-space: nowrap !important;
    vertical-align: middle !important;
}

table.c-table thead th span{
    position: absolute;
    right: 0;
}
</style>

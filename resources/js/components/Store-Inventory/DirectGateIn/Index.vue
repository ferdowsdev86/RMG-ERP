<template>
    <div>
        <div class="row">
            <div class="col-sm-12 col-md-12">
                <div class="panel panel-info">
                    <div class="panel-heading" style="padding: 0; border: 0;">
                        <a href="javascript:void(0)" class="btn btn-sm btn-primary top-right-btn" title="Add New Daily Line Target Setup" @click="create">
                            <i class="fa fa-plus"></i> Add New Direct Gate In
                        </a>
                    </div>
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
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2 text-white">
                                    <i class="la la-refresh"></i> Refresh </a>
                                <a href="javascript:void(0)" @click.prevent="downloadData('csv')" class="btn btn-success btn-sm  ml-2 text-white">
                                    <i class="la la-download"></i> CSV </a>
                                <a href="javascript:void(0)" @click.prevent="downloadData('excel')" class="btn btn-warning btn-sm  ml-2 text-white">
                                    <i class="la la-download"></i> EXCEL </a>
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
                                        <table class="table table-bordered table-sm c-table table-striped" id="app-table">
                                            <thead>
                                                <tr>
                                                    <template v-for="(column, index) in options.columns">
                                                        <th class="text-center table-title" v-if="column.isVisible && index == 1">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.challan_no" class="pull-left form-control p-1" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title" v-else-if="column.isVisible && index == 2">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.gate_in_code" class="pull-left form-control p-1" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title" v-else-if="column.isVisible && index == 3">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.unit_name" class="pull-left form-control p-1" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title" v-else-if="column.isVisible && index == 4">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.buyer_name" class="pull-left form-control p-1" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title" v-else-if="column.isVisible && index == 5">

                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.item_name" class="pull-left form-control p-1" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title" v-else-if="column.isVisible && index == 6">
                                                            <input type="date" name="filter" id="filter_category" v-model="options.filter.receive_date" class="pull-left form-control p-1" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title" v-else-if="column.isVisible && index == 7">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.sup_name" class="pull-left form-control p-1" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right text-dark cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right text-dark cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </th>
                                                        <th class="text-center table-title" v-else-if="column.isVisible">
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

                                                    </template>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index">
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            {{ row[column.key] }}
                                                        </template>
                                                        <template v-else-if="column.type === 'link'">
                                                            <a style=" color: #6900ff;">{{
                                                                        row[column.key] }}</a>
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
                                                                    <a @click="get_view(row.id)" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                        <i class="ace-icon fa fa-eye bigger-120"></i>
                                                                        <span class="text-black">View</span>
                                                                    </a>
                                                                    <a v-if="row.im_qty == null || row.im_qty == 0" @click="edit(row.id)" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                        <i class="ace-icon fa fa-edit bigger-120"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>
                                                                </div>
                                                            </div>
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

                            <div class="row row-pagination pt-0" v-if="options.loader === false">
                                <div class="col-sm-12 col-md-12 d-flex justify-content-center pb-0">
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination justify-content-end mb-0">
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
                                                <a class="page-link" @click.prevent="getListData(options.links.last)"> Last
                                                    <i class="las la-angle-double-right"></i> </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>

                        </template>
                    </div>
                </div>
            </div>
            <!-- View  modal -->
            <v-app>
                <v-dialog v-model="view_modal" persistent max-width="700px">
                    <v-card>
                        <v-card-title class="modal-card-title">
                            <h6 class="font-weight-bold modal-h4 text-center">
                                Gate IN Information
                            </h6>
                            <v-spacer></v-spacer>
                            <button type="button" class="btn btn-danger btn-sm" @click="view_modal = false">
                                <i class="fa fa-times" aria-hidden="true"></i>
                            </button>
                        </v-card-title>

                        <v-card-text class="card-padding">
                            <v-container>

                                <div class="row">
                                    <table class="table table-bordered table-hover table-sm">
                                        <tbody>
                                            <tr>
                                                <th scope="row">
                                                    Challan No

                                                </th>
                                                <td>{{ view_data.challan_no }}</td>
                                                <th scope="col">Gate In NO</th>
                                                <td>{{ view_data.gate_in_code }}</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    Item

                                                </th>
                                                <td>{{ view_data.item == '1' ? 'Fabric' : "Accessories" }}</td>
                                                <th scope="col">Receive Date</th>
                                                <td>{{ view_data.receive_date }}</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    Buyer

                                                </th>
                                                <td>{{ view_data.b_name }}</td>
                                                <th scope="col">Supplier</th>
                                                <td>{{ view_data.sup_name }}</td>
                                            </tr>
                                            <tr>
                                                <th scope="row">
                                                    Unit
                                                </th>
                                                <td>{{ view_data.hr_unit_short_name }}</td>
                                                <th scope="col">Created By</th>
                                                <td>{{ view_data.creator_name }}</td>
                                            </tr>

                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead style="background: #089bab;">
                                            <tr>
                                                <th scope="col">SL.</th>
                                                <th scope="col" nowrap>Source Point</th>
                                                <th scope="col" nowrap>Pi NO</th>
                                                <th scope="col" nowrap>Booking NO</th>
                                                <th scope="col">Category</th>
                                                <th scope="col">Mode</th>
                                                <th scope="col">Send By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="Object.values(view_data.child_data).length == 0">
                                                <td colspan="7" style="text-align: center;"> NO Data Found!</td>
                                            </tr>
                                            <tr v-else v-for="(c_d, index) in view_data.child_data" :key="index">
                                                <th scope="row">{{ index + 1 }}</th>
                                                <td class="capitalize">{{ c_d.source_point }}</td>
                                                <td>{{ c_d.pi_no }}</td>
                                                <td>{{ c_d.booking_no }}</td>
                                                <td>{{ c_d.pi_category }}</td>
                                                <td>{{ c_d.shipping_mode_name }}</td>
                                                <td>{{ c_d.sender }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </v-container>
                        </v-card-text>
                    </v-card>
                </v-dialog>
            </v-app>
            <!-- View modal -->
        </div>
        <CreateModal v-if="createModal" @hideModal="createModal = false" @tableReset="tableValue" :data="modal_data" />
        <EditModal v-if="editModal" @hideModal="editModal = false" @tableReset="tableValue" :modalTitle="modalTitle" :edit_data="view_data" />
    </div>
<!-- /.page-content -->
</template>

<script>
import CreateModal from "./Create";
import EditModal from "./Edit";
export default {
    name: "direct_gate_in",
    components: {
        CreateModal,
        EditModal,
    },
    data() {
        return {
            modalTitle: "Edit",
            view_modal: false,
            view_data: {
                child_data: {}
            },
            modal_data: {
                title: 'create',
                data: null,
            },
            createModal: false,
            editModal: false,
            url: window.location.origin,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/store_inventory/direct_gate_in/list",
            options: {
                loader: false,
                title: "Custom Datatable",
                responseData: [],
                columns: [{
                        title: "SL",
                        type: "sl",
                        isVisible: true,
                        orderable: false,
                        textAlign: 'center'
                    },
                    {
                        title: "Challan No.",
                        type: "text",
                        key: "challan_no",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Gate In No.",
                        type: "text",
                        key: "gate_in_code",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "unit_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'left'
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "buyer_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'left'
                    },
                    {
                        title: "Item",
                        type: "text",
                        key: "item_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Receive Date",
                        type: "text",
                        key: "receive_date",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Supplier",
                        type: "text",
                        key: "sup_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign: 'center'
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
                    gate_in_code: "",
                    unit_name: "",
                    buyer_name: "",
                    item_name: "",
                    receive_date: "",
                    sup_name: "",
                },

            },
        };
    },

    // props: ["dbdata"],

    mounted() {
        this.getListData();
    },
    created() {
        this.tableData = [];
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
        "options.filter.gate_in_code": function () {
            this.getListData();
        },
        "options.filter.unit_name": function () {
            this.getListData();
        },
        "options.filter.buyer_name": function () {
            this.getListData();
        },
        "options.filter.item_name": function () {
            this.getListData();
        },
        "options.filter.receive_date": function () {
            this.getListData();
        },
        "options.filter.sup_name": function () {
            this.getListData();
        },
    },
    computed: {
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
        

        create() {
            this.modal_data = {
                title: 'create',
                data: null
            };
            this.createModal = true;
        },
        edit(direct_id) {
            this.modal_data = {
                title: 'edit',
                data: null
            };
            let self = this;
            axios.get("/store_inventory/direct_gate_in/" + direct_id+"/edit")
                .then(function (response) {
                    self.modal_data.data = response.data;
                    self.createModal = true;
                });
        },
        tableValue(value) {
            this.getListData();
        },
        get_view(direct_id) {
            this.view_data = {
                child_data: {}
            };
            let self = this;
            axios.get("/store_inventory/direct_gate_in/show/" + direct_id)
                .then(function (response) {
                    self.view_data = response.data;
                    self.view_modal = true;
                });
        },
        async downloadData(action) {
            this.options.exports.excel = action === 'excel';
            this.options.exports.csv = action === 'csv';
            
            await axios.get("/store_inventory/direct_gate_in/list", { params: Object.assign(this.options.request, this.options.filter, this.options.exports) })
                .then((response) => {
                    console.log("response", response);
                    if (response.data.download) {
                        window.open(response.data.download, '_blank');
                    }
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
    },
};
</script>

<style scoped>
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

.c-table {}

table.c-table thead th {
    white-space: nowrap !important;
    vertical-align: middle !important;
}

table.c-table thead th span {
    position: absolute;
    right: 0;
}
.align-center {
    align-items: center;
}
</style>

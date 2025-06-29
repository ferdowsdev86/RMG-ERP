<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <!-- Start :: DataTable -->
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
                                        <table class="table table-bordered table-sm c-table" id="app-table">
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
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index">
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'type'">
                                                                <button type="button" class="btn btn-sm btn-primary" v-if="parseInt(row.type) === 0">Regular</button>
                                                                <button type="button" class="btn btn-sm btn-success" v-if="parseInt(row.type) === 1">Factoring</button>
                                                                <button type="button" class="btn btn-sm btn-warning" v-if="parseInt(row.type) === 2">Discounting</button>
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

                                                                    <a  type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="
                                                                        editBankSubmission(row)
                                                                        "><i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>

                                                                    <a  type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewBankSubmission(row)"><i
                                                                            class="text-success fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">View</span>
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
                 <!-- End :: DataTable -->

            </div>
        </div>

        <!-- Start :: Veiw Modal -->
        <div id="splTrack-modal" v-if="dialogView" role="dialogView"
            aria-labelledby="sizeLabel" class="modal fade show"
            style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">
                            Bank Document Submission - {{ fields.invoice_no  }}
                        </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container" id="printArea" style="width: 100%;">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered table-hover">
                                                <tbody>
                                                    <tr>
                                                        <th>
                                                            Bank Submission Date
                                                        </th>
                                                        <td>
                                                            {{ fields.bank_sub_date }}
                                                        </td>
                                                        <th>
                                                            Bank Bill No
                                                        </th>
                                                        <td>
                                                            {{ fields.bank_bill_no }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>
                                                            Courier No
                                                        </th>
                                                        <td>
                                                            {{ fields.courier_no }}
                                                        </td>
                                                        <th>
                                                            Courier Date
                                                        </th>
                                                        <td>
                                                            {{ fields.negotiation_date }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>
                                                            Discrepancy Date
                                                        </th>
                                                        <td>
                                                            {{ fields.description_date }}
                                                        </td>
                                                        <th>
                                                            Payment Due Date
                                                        </th>
                                                        <td>
                                                            {{ fields.payment_due_date }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>
                                                            Statement Date
                                                        </th>
                                                        <td>
                                                            {{ fields.statement_date }}
                                                        </td>
                                                        <th>
                                                            Value ($)
                                                        </th>
                                                        <td>
                                                            {{ fields.total_invoice_value }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialogView = false">
                                Close
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Veiw Modal -->

        <!-- Start :: Edit Modal -->
        <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">
                            Bank Submission - {{ fields.invoice_no }}
                        </h4>
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false">
                            <i class="fa fa-window-close text-white"></i>
                        </a>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input
                                                type="date"
                                                class="form-control"
                                                id="bank_sub_date"
                                                v-model="
                                                    fields.bank_sub_date
                                                "
                                                placeholder="B.S. Date"
                                                autocomplete="off"
                                            />
                                            <label for="bank_sub_date">Bank Doc Submission Date</label>
                                            <small
                                                v-if="
                                                    errors.bank_sub_date
                                                "
                                                class="text-danger"
                                            >
                                                {{ errors .bank_sub_date[0] }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="bank_bill_no"
                                                v-model="
                                                    fields.bank_bill_no
                                                "
                                                placeholder="Bank Bill No"
                                                autocomplete="off"
                                            />
                                            <label for="bank_bill_no">Bank Bill No</label>
                                            <small
                                                v-if="
                                                    errors.bank_bill_no
                                                "
                                                class="text-danger"
                                            >
                                                {{ errors .bank_bill_no[0] }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="courier_no"
                                                v-model="
                                                    fields.courier_no
                                                "
                                                placeholder="Courier No"
                                                autocomplete="off"
                                            />
                                            <label for="courier_no">Courier No</label>
                                            <small
                                                v-if="
                                                    errors.courier_no
                                                "
                                                class="text-danger"
                                            >
                                                {{ errors .courier_no[0] }}
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input
                                                type="date"
                                                class="form-control"
                                                id="negotiation_date"
                                                v-model="
                                                    fields.negotiation_date
                                                "
                                                placeholder="Negotiation Date"
                                                autocomplete="off"
                                            />
                                            <label for="negotiation_date">Courier Date</label>
                                            <small
                                                v-if="
                                                    errors.negotiation_date
                                                "
                                                class="text-danger"
                                            >
                                                {{ errors .negotiation_date[0] }}
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input
                                                type="date"
                                                class="form-control"
                                                id="description_date"
                                                v-model="
                                                    fields.description_date
                                                "
                                                placeholder="Discrepancy Date"
                                                autocomplete="off"
                                            />
                                            <label for="description_date">Discrepancy Date</label>
                                            <small
                                                v-if="
                                                    errors.description_date
                                                "
                                                class="text-danger"
                                            >
                                                {{ errors .description_date[0] }}
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input
                                                type="date"
                                                class="form-control"
                                                id="payment_due_date"
                                                v-model="
                                                    fields.payment_due_date
                                                "
                                                placeholder="Payment Due Date"
                                                autocomplete="off"
                                            />
                                            <label for="payment_due_date">Payment Due Date</label>
                                            <small
                                                v-if="
                                                    errors.description_date
                                                "
                                                class="text-danger"
                                            >
                                                {{ errors .description_date[0] }}
                                            </small>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input
                                                type="date"
                                                class="form-control"
                                                id="statement_date"
                                                v-model="
                                                    fields.statement_date
                                                "
                                                placeholder="Statement Date"
                                                autocomplete="off"
                                            />
                                            <label for="statement_date">Statement Date</label>
                                            <small
                                                v-if="
                                                    errors.statement_date
                                                "
                                                class="text-danger"
                                            >
                                                {{ errors .statement_date[0] }}
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input
                                                type="text"
                                                class="form-control text-right"
                                                id="statement_date"
                                                v-model="
                                                    fields.total_invoice_value
                                                "
                                                placeholder="Statement Date"
                                                autocomplete="off" readonly
                                            />
                                            <label for="statement_date">Value</label>
                                        </div>
                                    </div>


                                    <div class="col pb-0">
                                        <div class="form-group d-flex my-auto pt-2">
                                            <label>Status : </label>
                                            <div class="ml-3">
                                                <div class="form-check form-check-inline">
                                                    <input v-model="fields.type" disabled class="form-check-input"
                                                        type="radio" id="factoring" value="1">
                                                    <label class="form-check-label" for="factoring">Factoring</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input v-model="fields.type" disabled class="form-check-input"
                                                        type="radio" id="discounting" value="2">
                                                    <label class="form-check-label" for="discounting">Discounting</label>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="update()">
                                <i v-if="btnloader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Edit Modal -->
    </div>
</template>
<script>
    export default {
        name: "exportMaster",
        data() {
            return {
                btnloader: false,
                dialogDelete: false,
                dialog: false,
                dialogEdit: false,
                dialogView: false,
                modalType: "Add",
                modalTitle: "",
                message: "",
                units: "",
                fields: {
                    bank_sub_date: "",
                    bank_bill_no: "",
                    negotiation_date: "",
                    courier_no: "",
                    statement_date: "",
                    description_date: "",
                    payment_due_date: "",
                    type: 1,
                },
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                showPerPage: [10, 15, 25, 50, 100, "All"],
                dataUrl: window.location.origin + "/commercial/export/bank_submission_datatable",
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
                            title: "Buyer",
                            type: "text",
                            key: "b_name",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Bank",
                            type: "text",
                            key: "bank_name",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "File No.",
                            type: "text",
                            key: "file_no",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },

                        {
                            title: "Invoice No.",
                            type: "text",
                            key: "invoice_no",
                            isVisible: true,
                            orderable: true,
                            textAlign:'left'
                        },
                        {
                            title: "Invoice Value",
                            type: "text",
                            key: "total_invoice_value",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Bank Sub Date",
                            type: "text",
                            key: "bank_sub_date",
                            isVisible: true,
                            orderable: true,
                            textAlign:'left'
                        },

                        {
                            title: "Bank Bill No",
                            type: "text",
                            key: "bank_bill_no",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Courier No",
                            type: "text",
                            key: "courier_no",
                            isVisible: true,
                            orderable: false,
                            textAlign:'left'
                        },
                        {
                            title: "Courier Date",
                            type: "text",
                            key: "negotiation_date",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Discrepancy Date",
                            type: "text",
                            key: "description_date",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Payment Due Date",
                            type: "text",
                            key: "payment_due_date",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Statement Date",
                            type: "text",
                            key: "statement_date",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },

                        {
                            title: "Status",
                            type: "text",
                            key: "type",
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
                    filter: {},

                },
                errors: {},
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
                    }, 700);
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
            editBankSubmission(data) {
                this.fields = {...data};
                this.dialog = true;
                this.btnloader = false;
                // this.fields.id = data.id;
                // this.fields.invoice_no = data.invoice_no;
                // this.fields.bank_sub_date = data.bank_sub_date;
                // this.fields.bank_bill_no = data.bank_bill_no;
                // this.fields.negotiation_date = data.negotiation_date;
                // this.fields.courier_no = data.courier_no;
                // this.fields.statement_date = data.statement_date;
                // this.fields.description_date = data.description_date;
                // this.fields.payment_due_date = data.payment_due_date;
                // this.fields.total_invoice_value = data.total_invoice_value;
                // this.fields.type = data.type;
                // this.fields.index = k;
                // this.dialog = true;
            },
            viewBankSubmission(data) {
                this.fields = {...data};
                this.dialogView = true;
                // this.fields.id = data.id;
                // this.fields.invoice_no = data.invoice_no;
                // this.fields.bank_sub_date = data.bank_sub_date;
                // this.fields.bank_bill_no = data.bank_bill_no;
                // this.fields.negotiation_date = data.negotiation_date;
                // this.fields.courier_no = data.courier_no;
                // this.fields.statement_date = data.statement_date;
                // this.fields.description_date = data.description_date;
                // this.fields.payment_due_date = data.payment_due_date;
                // this.fields.total_invoice_value = data.total_invoice_value;
                // this.fields.type = data.type;
                // this.fields.index = k;

            },
            update() {
                try {
                    this.btnloader = true;
                    axios.put("/commercial/export/bank_submission/" + this.fields.id, this.fields).then((response) => {
                        this.btnloader = false;
                        if (response.data.status === 'success') {
                            this.getListData();
                            this.fields = {};
                            this.dialog = false;
                        }
                        $.notify(response.data.message, response.data.status);
                    });
                } catch (e) {
                    console.log(e);
                }
            },

        },
    };
</script>
<style scoped>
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
</style>

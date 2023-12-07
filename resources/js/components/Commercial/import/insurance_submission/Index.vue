<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">

                            <div class="col-12 text-right">
                                <button class="btn btn-primary btn-sm" @click="add"><i class="las la-plus-circle"></i> Add New</button>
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
                                        <div class="row">
                                        <div class="col-6"><button class="btn btn-sm btn-default " type="button" @click="clearColumnHide">Uncheck All</button></div>
                                        <div class="col-6"><button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">Clear</button></div>
                                        </div>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                  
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

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                 <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="view(row)">
                                                                        <i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                                    </a>
                                                                    <a v-if="row.sent_finance === '0'" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="edit(row,options.responseData.indexOf(row))">
                                                                        <i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a v-if="row.sent_finance === '0'" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="sendToFinance(row)">
                                                                        <i class="text-info fa fa-share-square-o bigger-120" aria-hidden="true"></i> <span class="text-black">Send To Finance</span>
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

            <!-- Add modal -->
            <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="dialog= false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                            <button type="button" class="close" @click="dialog= false" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="padding-top: 0;">
                            <div class="modal-body" style="padding: 20px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col">
                                            <div class="row mx-2" style="display: flex; justify-content: space-between;">
                                                <div class="col-3 pb-0">
                                                    <template v-if="modalType === 'Add'" >
                                                    <div class="form-group has-float-label">
                                                        <v-select
                                                            v-model="fields.insurance_company_id"
                                                            :filterable="false"
                                                            :options="insurance_company_data"
                                                            label="company_name" @input="getInvoiceList"
                                                            :reduce="(insurance_company) => insurance_company.id"
                                                            id="insurance_company"
                                                            placeholder="Search Insurance Company. ... ..."
                                                        >
                                                            <template slot="no-options">
                                                                Type to search Insurance Company. ...
                                                            </template>
                                                        </v-select>
                                                        <label for="insurance_company">Insurance Company</label>
                                                    </div>
                                                </template>
                                                </div>
                                                <div class="col-3 pb-0"></div>
                                            </div>
                                            <div class="row mt-0">
                                                <div class="col-12">
                                                    <div class="panel panel-info">
                                                        <div class="panel-body">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="table-responsive" style="padding-bottom: 0px; margin-bottom: 0px;">
                                                                        <table class="table table-sm table-bordered table-hover text-center">
                                                                            <thead>
                                                                                <tr class="sticky-top bg-primary">
                                                                                    <th scope="col" class="bg-primary text-center">SL</th>
                                                                                    <th scope="col" class="bg-primary text-center">MC - ADN.</th>
                                                                                    <th scope="col" class="bg-primary text-center">BTB No.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice Value</th>
                                                                                    <th scope="col" class="bg-primary text-center">Premium(BDT)</th>
                                                                                    <th scope="col" class="bg-primary text-center">COVER NO DT.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Receipt no.</th>
                                                                                    <th scope="col" class="bg-primary text-center"></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="fields.invoices.length > 0">
                                                                                    <tr v-for="(invoice,i) in fields.invoices" :key="i">
                                                                                        <td>{{i+1}}</td>
                                                                                        <td class="text-center">{{ invoice.marine_cover_no }}</td>
                                                                                        <td class="text-center">{{ invoice.lc_number }}</td>
                                                                                        <td class="text-right">$&nbsp;{{new Intl.NumberFormat('en-IN').format(invoice.total_amend_amount)}}</td>
                                                                                        <td class="text-right">{{ invoice.insurance_value }}</td>
                                                                                        <td class="text-center">{{ invoice.marine_cover_date }}</td>
                                                                                        <td class="text-center">{{ invoice.receipt_no }}</td>
                                                                                        <td class="text-center">
                                                                                            <button type="button" class="btn btn-danger btn-sm"  @click="removeInvoice(invoice,i)"><i class="ace-icon fa fa-trash text-white fa-sm"></i></button>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="text-right" colspan="3"><b>TOTAL</b></td>
                                                                                        <td class="text-right">$&nbsp;{{new Intl.NumberFormat('en-IN').format(fields.invoices.reduce((total,item) => parseFloat(total) + parseFloat(item.total_amend_amount),0)) }}</td>
                                                                                        <td class="text-right">TK&nbsp;{{new Intl.NumberFormat('en-IN').format(fields.invoices.reduce((total,item) => parseFloat(total) + parseFloat(item.insurance_value),0))}}</td>
                                                                                        <td class="text-center" colspan="3"></td>
                                                                                    </tr>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <tr>
                                                                                        <td colspan="8" class="text-center text-danger">No Record Inserted</td>
                                                                                    </tr>
                                                                                </template>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>

                                                              <template  v-if="modalType !== 'Add'" >
                                                                <br>
                                                                <br>

                                                                <div class="col-12" style="margin-bottom: -17px;">
                                                                <i class="fa fa-plus-square" aria-hidden="true"></i> <b>Available Invoices</b>
                                                            </div>
                                                                <div class="col-12">
                                                                    <div class="table-responsive" style="padding-bottom: 0px; margin-bottom: 0px;">
                                                                        <table class="table table-sm table-bordered table-hover text-center">
                                                                            <thead>
                                                                                <tr class="sticky-top bg-primary">
                                                                                    <th scope="col" class="bg-primary text-center">SL</th>
                                                                                    <th scope="col" class="bg-primary text-center">MC - ADN.</th>
                                                                                    <th scope="col" class="bg-primary text-center">BTB No.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice Value</th>
                                                                                    <th scope="col" class="bg-primary text-center">Premium(BDT)</th>
                                                                                    <th scope="col" class="bg-primary text-center">COVER NO DT.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Receipt no.</th>
                                                                                    <th scope="col" class="bg-primary text-center"></th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="available.length > 0">
                                                                                    <tr v-for="(invoice,i) in available" :key="i">
                                                                                        <td>{{i+1}}</td>
                                                                                        <td class="text-center">{{ invoice.marine_cover_no }}</td>
                                                                                        <td class="text-center">{{ invoice.lc_number }}</td>
                                                                                        <td class="text-right">$&nbsp;{{new Intl.NumberFormat('en-IN').format(invoice.total_amend_amount)}}</td>
                                                                                        <td class="text-right">{{ invoice.insurance_value }}</td>
                                                                                        <td class="text-center">{{ invoice.marine_cover_date }}</td>
                                                                                        <td class="text-center">{{ invoice.receipt_no }}</td>
                                                                                        <td class="text-center">
                                                                                            <button :disabled="fields.invoices.map(item => item.id).includes(invoice.id)" type="button" class="btn btn-success btn-sm" @click="addInvoice(invoice)"><i class="fa fa-plus-square fa-sm text-white" aria-hidden="true"></i></button>
                                                                                        </td>
                                                                                    </tr>
                                                                                
                                                                                </template>
                                                                                <template v-else>
                                                                                    <tr>
                                                                                        <td colspan="8" class="text-center text-danger">No Record Available</td>
                                                                                    </tr>
                                                                                </template>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                              </template>  
                                            
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                        <i v-if="save_btn_loading" class="fa fa-spinner fa-spin"></i> <i class="fa fa-floppy-o"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- start add modal -->
            <InsuranceSubmissionReport v-if="insuranceSubmissionReport" :item="insuranceSubmissionReportData" @hideModal="insuranceSubmissionReport = false" />
        </div>
    </div> 
</template>


<script>
    import InsuranceSubmissionReport from "./InsuranceSubmissionReport.vue";
    export default {
        name: "insuranceSubmission",
        components: {
            InsuranceSubmissionReport,
        },
        data() {
            return {
                url: window.location.origin,
                insuranceSubmissionReportData: {},
                insuranceSubmissionReport: false,
                dialog: false,
                loader: false,
                save_btn_loading: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    total_invoice_value: 0,
                    total_premium_amount: 0,
                    date: "",
                    invoices: [],
                    insurance_company_id: "",
                },
                search: "",
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                showPerPage: [10, 20, 30, 50, 100, "All"],
                dataUrl: window.location.origin + "/commercial/import/insurance_submission_list",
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
                            title: "Code",
                            type: "text",
                            key: "code",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Date",
                            type: "text",
                            key: "date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Invoice Value",
                            type: "text",
                            key: "total_invoice_value",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Premium Amount",
                            type: "text",
                            key: "total_premium_amount",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Marine Cover No",
                            type: "text",
                            key: "marine_cover_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Action",
                            type: "action",
                            key: "actions",
                            isVisible: true,
                            orderable: false,
                            componentName: "action-button",
                            textAlign: "center",
                        },
                    ],
                    meta: {},
                    links: {},
                    request: {
                        per_page: 100,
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
                        total_invoice_value: 0,
                        total_premium_amount: 0,
                        date: "",
                        invoices: [],
                        insurance_company_id: "",
                            },
                },
                tableData: [],
                errors: {},
                invoice_id: "",
                invoices: [],
                available: [],
                total_invoice_value: 0,
                total_premium_amount: 0,
                insurance_company_data: [],
            };
        },
        props: ["attributes"],
        created() {
            this.tableData = this.attributes.insurance_submission;
            this.fields.date = this.attributes.date;
            this.insurance_company_data = this.attributes.insurance_company_name;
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
            }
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
            clearColumnHide() {
                this.options.columns.map((item) => {
                    item.isVisible = false;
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
            
            getInvoiceList() {
                this.fields.invoices = [];
                let insurance_company_id = this.fields.insurance_company_id;
                if (insurance_company_id) {
                    axios.get(this.url + "/commercial/import/insurance_submission/invoice_list", {
                            params: {
                                insurance_company_id: insurance_company_id,
                            },
                        })
                        .then((response) => {
                            this.fields.invoices = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                        });
                }
            },

            setCalculationData() {
                this.total_invoice_value = 0;
                this.total_premium_amount = 0;
                this.fields.total_invoice_value = 0;
                this.fields.total_premium_amount = 0;

                this.fields.invoices.filter((invoice) => {
                    this.total_invoice_value = !isNaN(invoice.total_amend_amount) && invoice.total_amend_amount != null ? this.total_invoice_value + parseFloat(invoice.total_amend_amount) : this.total_invoice_value;
                    this.total_premium_amount = !isNaN(invoice.insurance_value) && invoice.insurance_value != null ? this.total_premium_amount + parseFloat(invoice.insurance_value) : this.total_premium_amount;
                });

                this.fields.total_invoice_value = this.total_invoice_value;
                this.fields.total_premium_amount = this.total_premium_amount;
            },
            removeInvoice(invoice,i) {
                this.fields.invoices.splice(i, 1);
                if(this.fields.id)
                {
                    if(!this.available.find(item =>  parseInt(item.id) === parseInt(invoice.id)))
                    {
                        this.available.push(invoice);
                    }
                }
            },
         
            addInvoice(data) 
            {
                    const found = this.fields.invoices.some(inv => inv.id === data.id);

                    if(found)
                    {
                        $.notify('This invoices is already enlisted','error');
                    }
                    if(!found)
                    {

                        this.fields.invoices.push(data); 
                    }
                    this.setCalculationData();
    
            },
            view(item) {
                this.insuranceSubmissionReportData = {};

                try {
                    axios.get("/commercial/import/insurance_submission/view/" + item.id).then((response) => {
                        this.insuranceSubmissionReportData = response.data;
                        this.insuranceSubmissionReport = true;
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            add() {
                this.fields = {
                    invoices: [],
                    date: this.attributes.date,
                    total_invoice_value: 0,
                    total_premium_amount: 0,
                };

                this.available= [],

                this.save_btn_loading = false;
                this.modalType = "Add";
                this.modalTitle = `Add Insurance Submission`;
                this.dialog = true;
            },
            edit(data) {
                this.fields = {
                    id: data.id,
                    date: data.date,
                    total_invoice_value: parseFloat(data.total_invoice_value),
                    total_premium_amount: parseFloat(data.total_premium_amount),
                    invoices: [],
                };
                this.save_btn_loading = false;
               

                try {
                    axios.get("/commercial/import/insurance_submission/edit/" + data.id).then((response) => {
                        console.log(response.data);
                        this.fields.invoices = response.data.edit;
                        this.available = response.data.available;
                        this.setCalculationData();
                        this.modalType = "Update";
                        this.modalTitle = `Edit Insurance Submission`;
                        this.dialog = true;
                    });
                } catch (e) {
                    console.log(e);
                }
            },

            update() {
                if (!this.fields.invoices.length === 0) {
                    $.notify("Please Insert Invoice", "error");
                } else if (this.fields.date === "" || this.fields.date === null) {
                    $.notify("Please select date", "error");
                } else {
                    this.save_btn_loading = true;
                    try {
                        axios.post("/commercial/import/insurance_submission/update", this.fields).then((response) => {
                            if (response.data.status === true) {
                                this.dialog = false;
                                this.save_btn_loading = false;
                              
                                this.getListData();
                            }

                            $.notify(response.data.message, response.data.status === true ? "success" : "error");
                        });
                    } catch (e) {
                        console.log(e);
                    }
                }
            },

            save() {
                if (!this.fields.invoices.length === 0) {
                    $.notify("Please Insert Invoice", "error");
                } else if (this.fields.date === "" || this.fields.date === null) {
                    $.notify("Please select date", "error");
                } else {
                    this.save_btn_loading = true;

                    axios.post("/commercial/import/insurance_submission/store", this.fields).then((response) => {
                        this.save_btn_loading = false;
                        if (response.data.status === true) {
                            this.dialog = false;
                            this.save_btn_loading = false;
                            this.getListData();
                        }

                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                }
            },

            sendToFinance(data){

                if (confirm("Are you sure?")) {
                    try {
                        axios.post("/commercial/import/insurance_submission_send", data).then((response) => {
                            if (response.data.status === true) {
                                
                                this.getListData();
                            }

                            $.notify(response.data.message, response.data.status === true ? "success" : "error");
                        });
                    } catch (e) {
                        console.log(e);
                    }
                }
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
</style>


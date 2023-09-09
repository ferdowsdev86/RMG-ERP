<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="add"><i class="las la-plus-circle"></i> Add New</button>
                </div>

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
                                    <input type="search" class="form-control border-primary search-input" v-model.lazy="options.request.search" autofocus placeholder="Type here to search..." />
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
                                                            <template v-if="column.key === 'bank'">
                                                                {{ row[column.key].bank_name }}
                                                            </template>
                                                            <template v-else-if="column.key === 'invoices'">
                                                                {{ row[column.key].map(inv => inv.invoice_no).toString() }}
                                                            </template>
                                                            <template v-else-if="column.key === 'type'">
                                                                {{ row[column.key] === '1' ? 'Bank Document' : 'Collection Document' }}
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
                                                                    <a class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="edit(row, options.responseData.indexOf(row))">
                                                                        <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="view(row)">
                                                                        <i class="text-success fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">View</span>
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
                 <!-- End :: DataTable -->
            </div>
        </div>

        <!-- Start :: Entry modal -->
        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
                <div class="modal-dialog modal-lg right-modal-width" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <a class="view prev_btn-job" @click="dialog= false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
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
                                            <div class="row mx-2">
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label">
                                                        <v-select v-model="invoice_id" :filterable="false" @input="setInvoiceData"
                                                         :options="invoices" label="invoice_no" :reduce="(invoice) => invoice.id" @search="onSearch" id="invoice_no"
                                                                    placeholder="Search Invoice No. ... ...">
                                                                    <template slot="no-options">
                                                                        Type to
                                                                        search
                                                                        Invoice No.
                                                                        ...
                                                                    </template>
                                                                </v-select>
                                                        <label for="invoice_no">Invoice</label>
                                                    </div>
                                                </div>
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label">
                                                        <label for="lc_type">Document Type</label>
                                                        <div class="custom-input-div">
                                                            <input type="radio" name="type" v-model="fields.type" value="1" class="mr-1"> Bank
                                                            <input type="radio" name="type" v-model="fields.type" value="2" class="ml-3 mr-1"> Collection
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-3 pb-0">
                                                    <div class="form-group has-float-label has-required">
                                                        <input type="date" id="date" v-model="fields.date" class="form-control">
                                                        <label for="date">Date</label>
                                                    </div>
                                                </div>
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
                                                                                    <th scope="col" class="bg-primary text-center">File No.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Bank</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice No</th>
                                                                                    <th scope="col" class="bg-primary text-center">Invoice Date</th>
                                                                                    <th scope="col" class="bg-primary text-center">Exp No.</th>
                                                                                    <th scope="col" class="bg-primary text-center">Exp Date</th>
                                                                                    <th scope="col" class="bg-primary text-center">Destination</th>
                                                                                    <th scope="col" class="bg-primary text-center">Notify Party</th>
                                                                                    <th scope="col" class="bg-primary text-center">Ship Mode</th>
                                                                                    <th scope="col" class="bg-primary text-center">Value</th>
                                                                                    <th scope="col" class="bg-primary text-center"><i class="ace-icon fa fa-trash text-white"></i></th>

                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="fields.invoices.length > 0">
                                                                                    <tr v-for="(invoice,i) in fields.invoices" :key="i">
                                                                                        <td class="text-center">{{ invoice.file_no }}</td>
                                                                                        <td>{{ invoice.bank_name }}</td>
                                                                                        <td class="text-center">{{ invoice.invoice_no }}</td>
                                                                                        <td class="text-center">{{ invoice.invoice_date }}</td>
                                                                                        <td class="text-center">{{ invoice.exp_no }}</td>
                                                                                        <td class="text-center">{{ invoice.exp_date }}</td>
                                                                                        <td class="text-center">{{ invoice.destination }}</td>
                                                                                        <td>{{ invoice.np_name }}</td>
                                                                                        <td>{{ invoice.shipping_mode_name }}</td>
                                                                                        <td class="text-right">{{ invoice.total_invoice_value }}</td>
                                                                                        <td class="text-center">
                                                                                            <button type="button" class="btn btn-danger btn-sm" @click="removeInvoice(i)"><i class="ace-icon fa fa-trash text-white"></i></button>
                                                                                        </td>
                                                                                    </tr>
                                                                                </template>
                                                                                <template v-else>
                                                                                    <tr><td colspan="10" class="text-center text-danger">No Record Inserted</td></tr>
                                                                                </template>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    <br />
                                                                    <div class="row" style="display: flex;justify-content: space-between;">
                                                                        <div class="col-3"><h4 style="padding: 5px; font-weight: bold;">Document Heading List :</h4></div>
                                                                        <div class="col-3"></div>
                                                                    </div>
                                                                    <div class="table-responsive" style="padding-bottom: 0px; margin-bottom: 0px;">
                                                                        <table class="table table-sm table-bordered table-hover text-center" style="width: 100%;">
                                                                            <thead>
                                                                                <tr class="sticky-heading">
                                                                                    <th class="bg-primary"></th>
                                                                                    <th class="bg-primary">Heading</th>
                                                                                    <th class="bg-primary">Copies</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <template v-if="doc_headings.length != 0" >
                                                                                    <tr v-for="( heading, index ) in doc_headings" :key="index">
                                                                                        <td style="width: 5%;">
                                                                                            <input type="checkbox" v-model="heading.checked" :id="'heading-'+index"  />
                                                                                        </td>

                                                                                        <td style="width: 65%; text-align: left;">
                                                                                            <input type="text" class="form-control" :readonly="heading.id ? true : false" v-model="heading.name" :id="'heading-'+index" style="margin:0 auto;" />
                                                                                        </td>
                                                                                        <td style="width: 30%; text-align: left;">
                                                                                            <input type="text" class="form-control" v-model="heading.copies" :id="'copies-'+index" style="margin:0 auto;" />
                                                                                        </td>
                                                                                    </tr>

                                                                                </template>

                                                                                <tr v-if="doc_headings.length == 0">
                                                                                    <td colspan="3">No Record Found</td>

                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                    <div class="col-md-12"><button type="button" @click="addMoreHeading" class="btn btn-success btn-sm"> <i class="fa fa-plus-circle"></i> </button></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                        @click="dialog = false">
                                       <i class="las la-times"></i> Close
                                    </button>
                                    <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white" @click="modalType === 'Add' ? save() : update()">
                                        <i v-if="save_btn_loading" class="fa fa-spinner fa-spin"></i> <i class="fa fa-floppy-o"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        <!-- End :: Entry modal -->
        <BankDocView v-if="bankDocView" :item="bankDocViewData" @hideModal="bankDocView = false" />
    </div>
</template>
<script>
    import BankDocView from "./BankDocView.vue";
    export default {
        name: "declaration",
        components: {
            BankDocView,
        },
        data() {
            return {
                url: window.location.origin,
                bankDocViewData: {},
                bankDocView: false,
                dialog: false,
                loader:false,
                save_btn_loading:false,
                modalType: "Add",
                modalTitle: "",
                type:2,
                fields: {
                    date:"",
                    type:1,
                    invoices: [],
                    heading_data: [],
                },
                errors: {},
                invoice_id:"",
                invoices:[],
                doc_headings:[],
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                showPerPage: [10, 20, 30, 50, 100, "All"],
                dataUrl: window.location.origin + "/commercial/export/bank_document_submission/list",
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
                            title: "Bank",
                            type: "text",
                            key: "bank",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Invoice No.",
                            type: "text",
                            key: "invoices",
                            isVisible: true,
                            orderable: false,
                            textAlign:'center'
                        },
                        {
                            title: "Submission Date",
                            type: "text",
                            key: "date",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Type",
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
        props: ["attributes"],
        created() {
            this.fields.date = this.attributes.date;
            this.doc_headings = this.attributes.doc_headings;
        },
        mounted() {
            this.getListData();

        },
        watch: {
            "options.request.per_page": function () {
                this.getListData();
            },
            "options.request.search": function () {
                this.getListData();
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
            onSearch(search, loading) {
                this.invoices = [];
                if (search.length) {
                    loading(true);
                    axios
                        .get(`/commercial/export/bank_document_submission/invoice_list/${search}`)
                        .then((response) => {
                            this.invoices = response.data;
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
            setInvoiceData()
            {
                if (this.invoices.filter((invoice) => parseInt(invoice.id) === parseInt(this.invoice_id)).length > 0) {
                    let invoice = this.invoices.filter((invoice) => { return ( parseInt(invoice.id) == parseInt(this.invoice_id));})[0];
                    const found = this.fields.invoices.some(inv => inv.id === this.invoice_id);
                    if(found)
                    {
                        $.notify('This invoices is already enlisted','error');
                    }
                    if(!found)
                    {
                        this.fields.invoices.push(invoice);
                        this.invoice_id = "";
                        if(parseInt(invoice.ship_mode_id) === 1)
                        {
                            this.type = 1;
                        }
                        if(parseInt(invoice.ship_mode_id) === 2)
                        {
                            this.type = 2;
                        }
                        const headings = [1,2,3,4,5];
                        Object.values(this.doc_headings).forEach((item) => {
                            if(headings.includes(parseInt(item.id)))
                            {
                                if(parseInt(this.type) === 1 && parseInt(item.id) === 2)
                                {
                                    item.checked = false;
                                }else if(parseInt(this.type) === 2 && parseInt(item.id) === 5){
                                    item.checked = false;
                                }else{
                                    item.checked = true;
                                }
                                console.log(this.type+' === '+item.id+' === '+item.checked);
                            }
                        });
                    }


                }

            },
            addMoreHeading(){
                this.attributes.doc_headings.push({id:"",name:"",checked:false,copies:""});
            },
            setHeading()
            {
                this.fields.heading_data = [];
                Object.values(this.attributes.doc_headings).forEach((item) => {
                    if(item.checked === true)
                    {
                        this.fields.heading_data.push(item);
                    }

                });
            },
            removeInvoice(i)
            {
                this.fields.invoices.splice(i, 1);
            },
            view(item) {
                this.bankDocViewData = {};

                try {
                    axios
                        .get("/commercial/export/bank_document_submission/view/"+item.id)
                        .then((response) => {
                            this.bankDocViewData = response.data;
                            this.bankDocView = true;
                        });
                } catch (e) {
                    console.log(e);
                }
            },

            add() {
                this.type = 2;
                this.fields.type = 1;
                this.doc_headings = this.attributes.doc_headings;
                this.save_btn_loading = false;
                this.modalType = "Add";
                this.modalTitle = `Add Bank Document Submission`;
                this.dialog = true;
                const headings = [1,2,3,4,5];
                Object.values(this.doc_headings).forEach((item) => {
                    if(headings.includes(parseInt(item.id)))
                    {

                        if(parseInt(this.type) === 1 && parseInt(item.id) === 2)
                        {
                            item.checked = false;
                        }else if(parseInt(this.type) === 2 && parseInt(item.id) === 5){
                            item.checked = false;
                        }else{
                            item.checked = true;
                        }
                        console.log(this.type+' === '+item.id+' === '+item.checked);
                    }
                });
            },
            
            edit(data, k) {
                this.fields =  {
                    id:data.id,
                    date:data.date,
                    invoices: [],
                    heading_data: [],
                    type: data.type
                };
                this.save_btn_loading = false;
                this.fields.index = k;

                try {
                    axios
                        .get("/commercial/export/bank_document_submission/edit/"+data.id)
                        .then((response) => {
                            this.fields.invoices = response.data;
                            this.modalType = "Update";
                            this.modalTitle = `Edit Bank Document Submission`;
                            this.dialog = true;
                            this.doc_headings = this.attributes.doc_headings;
                            Object.values(this.doc_headings).forEach((item) => {
                                Object.values(JSON.parse(data.documents_headings)).forEach((head) => {
                                    if(parseInt(item.id) === parseInt(head.id))
                                    {
                                        item.copies = head.copies;
                                        item.checked = true;
                                    }

                                    console.log(item.name+'==='+item.checked);
                                });
                            });
                        });
                } catch (e) {
                    console.log(e);
                }
            },

            update() {
                if(this.fields.invoices.length === 0){
                    $.notify('Please Insert Invoice','error');
                }else if(!this.fields.date){
                    $.notify('Date field is required','error');
                }else{
                    this.save_btn_loading = true;
                    this.setHeading();
                    try {
                        axios.post("/commercial/export/bank_document_submission/update",this.fields).then((response) => {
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

                if(this.fields.invoices.length === 0){
                    $.notify('Please Insert Invoice','error');
                }else if(!this.fields.date){
                    $.notify('Date field is required','error');
                }else{
                    this.save_btn_loading = true;
                    this.setHeading();
                    axios.post("/commercial/export/bank_document_submission/store", this.fields).then((response) => {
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

        },
    };
</script>
<style scoped>
    .v-tag-custom-style .vue-tags-input .ti-input {
        width: 102% !important;
        border-radius: 6px !important;
        height: auto !important;
    }
    .sticky-heading{
        position:sticky;
        top:0;
        background: #fff;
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
        width:100%;
        background-color: inherit;
        z-index: 1055;
        background: #fff;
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
        z-index: 99999;
    }
    .custom-input-div {
    border: 1px solid #d7dbda;
    height: 35px;
    border-radius: 5px;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding-left: 10px;
}.action-btn::after
{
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
.form-group{
    margin-bottom: 0px !important;
}
.bt-1 {
  border-top: 1px solid #000;
  width:137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td{
    border:1px solid #000;
}

.bb-2 {
  border-bottom: 2px solid #000;
}

.bb-2 p{
  margin-left: 10px !important;
  font-family: "Z003";
  font-size: 20px !important;
}

.br-2 {
  border-right: 3px solid #000;
  margin-top: 5px;
}

.fixed-a4-height{
  height:800px !important;
  min-height:800px !important;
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
</style>

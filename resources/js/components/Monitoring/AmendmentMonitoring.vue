<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="card-header mb-2">
                    <h3 class="card-title mb-0">Amendment Monitoring</h3>
                </div>
                <div class="panel">
                    <div class="panel-body py-1">
                        <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                            <li class="nav-item mr-2">
                                <a class="active bg-success text-white nav-link" href="/amendment-monitoring">Amendment Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/consignment-monitoring">
                                    Consignment Monitoring
                                </a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/import-payment-monitoring">Import Payment Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/export-receivable">Export Receivable Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/export-payment-receive">Export Payment Receive Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/export-discount-monitoring">Export Discount Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/grn-monitoring">GRN Monitoring</a>
                            </li>
                            <li class="nav-item">
                                <a class="active bg-success text-white nav-link" href="/po-payment-monitoring">PO Payment Monitoring</a>
                            </li>
                            <li class="nav-item ml-2">
                                <a class="active nav-link" href="/ait-monitoring">AIT Monitoring</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="row mx-2">
                    <div class="col-md-2 pb-0">
                        <label class="mb-0">From Date</label>
                        <input class="form-control" v-value="inputField.from_date" @change="inputField.from_date = $event.target.value" id="from_date" type="date" placeholder="From Date" v-model.lazy="inputField.from_date">
                    </div>
                    <div class="col-md-2 pb-0">
                        <label class="mb-0">To Date</label>
                        <input class="form-control" v-vale="inputField.to_date" @change="inputField.to_date = $event.target.value" id="to_date" type="date" placeholder="To Date" v-model.lazy="inputField.to_date">
                    </div>
                    <div class="col-md-2 pb-0">
                        <label class="mb-0">LC Number</label>
                        <input class="form-control" v-vale="inputField.lc_number" @change="inputField.lc_number = $event.target.value" id="lc_number" type="text" placeholder="LC Number" v-model.lazy="inputField.lc_number">
                    </div>
                    <div class="col-md-1 pb-0">
                        <label class="mb-0">.</label>
                        <button @click="getDataLoad()" class="btn btn-primary btn-block btn-sm">Search</button>
                    </div>
                </div> 
                 
                <div class="row mx-2">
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
                </div>
                <div class="row mt-2 mx-2">
                    <div class="col-md-12 pb-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered w-100 nowrap" id="dataTable">
                                <thead>
                                    <tr class="text-center">
                                        <th rowspan="2">Sl</th>
                                        <th rowspan="2">File No</th>
                                        <th rowspan="2">Bank</th>
                                        <th rowspan="2">LC Number</th>
                                        <th rowspan="2">LC Type</th>
                                        <th rowspan="2">LC Status</th>
                                        <th rowspan="2">Supplier</th>
                                        <th rowspan="2">Amendment No</th>
                                        <th rowspan="2">Amendment Value</th>
                                        <th rowspan="2">Amendment Date</th>
                                        <th rowspan="2">Ins. Company</th>
                                        <th rowspan="2">Marine Cover No</th>
                                        <th rowspan="2">Bank Charge (BDT)</th>
                                        <th rowspan="2">Ins. Amount (BDT)</th>
                                        <th colspan="2">Journal Code</th>
                                    </tr>
                                    <tr class="text-center">
                                        <th>Bank Charge</th>
                                        <th>Ins. Charge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="loading">
                                        <td colspan="16" class="text-center"><i class="fa fa-spin fa-spinner"></i> Please Wait...</td>
                                    </tr>
                                    <tr v-else v-for="(ftc, i) in attributes" :key="i">
                                        <td class="text-center">{{ ++i }}</td>
                                        <td class="text-center">{{ ftc.file_no }}</td>
                                        <td>{{ ftc.bank_name }}</td>
                                        <td class="text-center">{{ ftc.lc_number }}</td>
                                        <td class="text-center">{{ ftc.lc_type }}</td>
                                        <td class="text-center">{{ ftc.lc_status }}</td>
                                        <td>{{ ftc.supplier }}</td>
                                        <td class="text-center">{{ ftc.amend_no }}</td>
                                        <td class="text-right">{{ ftc.currency_symbol+''+ftc.amend_amount }}</td>
                                        <td class="text-center">{{ ftc.amend_date }}</td>
                                        <td>{{ ftc.insurance_company }}</td>
                                        <td>{{ ftc.marine_cover_no }}</td>
                                        <td class="text-right">{{ ftc.lc_charge }}</td>
                                        <td class="text-right">{{ ftc.insurance_charge }}</td>
                                        <td class="text-center">
                                            <a @click="getShortDetails(ftc.lc_crg_et, ftc.lc_crg_jc, ftc.lc_crg_id)" v-if="ftc.lc_charge > 0">
                                                <span class="text-primary" v-if="ftc.lc_crg_jc">{{ ftc.lc_crg_jc }}</span>
                                                <span v-else class="fa fa-times-circle fa-2x text-danger"></span>
                                            </a> 
                                        </td>
                                        <td class="text-center">
                                            <a @click="getShortDetails(ftc.ins_crg_et, ftc.ins_crg_jc, ftc.ins_crg_id)" v-if="ftc.insurance_charge > 0">
                                                <span class="text-primary" v-if="ftc.ins_crg_jc">{{ ftc.ins_crg_jc }}</span>
                                                <span v-else class="fa fa-times-circle fa-2x text-danger"></span>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div id="splTrack-modal" v-if="shortDetailsModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h3 class="modal-title">{{ entry_type }} Voucher # {{ journal_code }} </h3>
                                        <button type="button" @click="shortDetailsModal = false" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body pt-0">
                                        <div v-if="shortDetailsModalLoader" class="alert alert-warning">
                                            <span class="fa fa-spin fa-spinner fa-2x"></span> Please wait...
                                        </div>
                                        <div v-else v-html="shortDetailsContent.data"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from "moment";
export default {
    name: "consignmentMonitoring",
    data() {
        return {
            btnLoader: false,
            url: window.location.origin,
            loading: true,
            dialog: false,
            dialogBranch: false,
            permission: false,
            shortDetailsModal: false,
            shortDetailsModalLoader: false,
            shortDetailsContent: '',
            journal_code: '',
            entry_type: '',
            options: {},
            inputField: {
                from_date: "",
                to_date: "",
                lc_number: "",
            },
            search: "",
            defaultOrder: '',
            checkPerPage: '',
            oldRowIndex: '',
            showPerPage: [
                10, 15, 25, 50, 100, 'All'
            ],
            dataUrl: window.location.origin + '/amendment-monitoring',
            options: {
                loader: false,
                title: "Custom Datatable",
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'File No',
                        type: 'text',
                        key: 'file_no',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'LC Number',
                        type: 'text',
                        key: 'lc_number',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Supplier',
                        type: 'text',
                        key: 'supplier',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Consignment Number',
                        type: 'text',
                        key: 'consignment_no',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Date',
                        type: 'text',
                        key: 'date',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Shipping Mode',
                        type: 'text',
                        key: 'shipping_mode',
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: 'EPZ',
                        type: 'text',
                        key: 'epz_name',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Shipping Agency',
                        type: 'component',
                        key: 'shipping_company',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Cont. Unstaff Date',
                        type: 'text',
                        key: 'container_unstaff_date',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Delivery Date',
                        type: 'text',
                        key: 'delivered_date',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Action',
                        type: 'component',
                        key: 'actions',
                        componentName: 'ActionComponent',
                        isVisible: true,
                        orderable: false,
                    }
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
                    // unit_id:'',
                    // from_date: inputField.from_date,
                    // to_date: inputField.to_date,
                    // lc_number: inputField.lc_number,
                },
            },
        };
    },
    props: ["attributes", "fdt", "tdt", "lc_number"],
    mounted() {
        //this.getDataLoad();
        this.loading = false;
    },
    watch: {
        "options.request.per_page": function () {
            this.getDataLoad();
        },
        "options.filter.to_date": function () {
            if (this.options.filter.from_date && this.options.filter.to_date) {
                if (Date.parse(this.options.filter.from_date) > Date.parse(this.options.filter.to_date)) {
                    $.notify("The to date must be greater than or equal from date", "error");
                    this.options.filter.to_date = this.options.filter.from_date;
                } else {
                    this.getDataLoad();
                }
            }
        },
    },
    methods: {
        async getDataLoad(url) {
            this.loading = true;
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            var url = this.dataUrl; // + '/'+this.inputField.from_date+'/'+this.inputField.to_date+'/'+this.inputField.lc_number;
            console.log(url);
            await axios
                .get(this.dataUrl, { params: Object.assign(this.options.request, this.inputField) })
                //.get(url)
                .then((rsp) => {
                    console.log(rsp);
                    this.attributes = rsp.data.data;
                    this.loading = false;
                    // this.options.responseData = res.data.data;
                    // this.options.links = res.data.links;
                    // this.options.meta = res.data.meta;
                    // this.options.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getDataLoad();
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
            this.getDataLoad();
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

        async getShortDetails(type, code, id) {
            this.journal_code = code;
            this.entry_type = type;
            this.shortDetailsModal = true;
            this.shortDetailsModalLoader = true;
            let data_id = id;
            let short_details_url = "/accounting/entries/"+data_id+"?short-details";
            await axios
                .get(short_details_url)
                .then((rsp) => {
                    console.log(rsp);
                    this.shortDetailsModalLoader = false;
                    this.shortDetailsContent = rsp;
                })
                .catch((err) => {
                    console.log(err);
                });
        }
    },

    dateFormat(date){
        return moment(date).format('YYYY-MM-DD');
    },
}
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
.modal-main-containers {
    height: 238px;
    overflow: auto;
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
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}
</style>

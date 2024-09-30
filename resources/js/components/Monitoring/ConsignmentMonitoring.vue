<template>
    
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="card-header mb-2">
                    <h3 class="card-title mb-0">Consignment Monitoring</h3>
                </div>

                <div class="panel">
                    <div class="panel-body py-1">
                        <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                            <li class="nav-item mr-2">
                                <a class="active nav-link" href="/amendment-monitoring">Amendment Monitoring</a>
                            </li>
                            <li class="nav-item mr-2">
                                <a class="active bg-success text-white nav-link" href="/consignment-monitoring">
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
                                <a class="active nav-link" href="/po-payment-monitoring">PO Payment Monitoring</a>
                            </li>
                            <li class="nav-item ml-2">
                                <a class="active nav-link" href="/ait-monitoring">AIT Monitoring</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- <div class="panel">
                    <div class="panel-body py-1">
                        <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                            <li v-for="(item, k) in getType" :key="k" class="nav-item" style="position:relative;margin-right: 20px;margin-bottom: 10px;">
                                <a @click="reportChange(item.value)" data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                    :href="'#tab_' + item.value" :class="item.value === fields.report_type ? 'active' : ''">
                                {{ item.key }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div> -->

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
                                        <th>Sl</th>
                                        <th>File No</th>
                                        <th>LC NO</th>
                                        <th>Supplier</th>
                                        <th>Consignment No</th>
                                        <th>Consignmet Date</th>
                                        <th>Shipping Mode</th>
                                        <th>EPZ</th>
                                        <th>Shipping Comp.</th>
                                        <th>Cont. Unstaff Date</th>
                                        <th>Delivery Date</th>
                                        <th v-for="(type, j) in types" :key="j">
                                            <span>{{ type.type_name }}</span>    
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="loading">
                                        <td colspan="11" class="text-center"><i class="fa fa-spin fa-spinner"></i> Please Wait...</td>
                                    </tr>
                                    <tr v-else v-for="(ftc, i) in attributes" :key="i">
                                        <td class="text-center">{{ ++i }}</td>
                                        <td class="text-center">{{ ftc.file_no }}</td>
                                        <td class="text-center">{{ ftc.lc_number }}</td>
                                        <td>{{ ftc.supplier }}</td>
                                        <td>{{ ftc.consignment_no }}</td>
                                        <td class="text-center">{{ ftc.consignment_date }}</td>
                                        <td>{{ ftc.shipping_mode }}</td>
                                        <td class="text-center">{{ ftc.epz_name }}</td>
                                        <td>{{ ftc.shipping_company }}</td>
                                        <td class="text-center">{{ ftc.container_unstaff_date }}</td>
                                        <td class="text-center">{{ ftc.delivered_date }}</td>
                                        <td class="text-center" v-for="(type, k) in types" :key="k">
                                            <span v-for="(gtype, l) in JSON.parse(ftc.provision_data)" :key="l">
                                                <span v-if="type.id == gtype.ibct_id">
                                                    <a @click="getShortDetails(gtype.entry_type, gtype.journal_code, gtype.entry_id)" v-if="gtype.journal_code" class="text-primary">{{ gtype.journal_code }}</a>
                                                    <span v-else class="fa fa-times-circle fa-2x text-danger"></span>
                                                </span>
                                            </span>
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
            provisionData: [],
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
            dataUrl: window.location.origin + '/consignment-monitoring',
            options: {
                loader: false,
                title: 'Custom Datatable',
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
                    orderDir: ""
                },
                exports: {
                    
                },
                filter: {
                    from_date:'',
                    to_date:''
                },
            },
            timer: null,

            getType: [
                { key: "Import Consignment", value: "import_consignment" },
                { key: "Import LC", value: "import_lc"},
                { key: "Import Payment", value: "import_payment"},
                { key: "Export Receivable", value: "export_receivable"},
                { key: "Export Payment Receive", value: "export_payment_receive"},
                { key: "Export Discount", value: "export_discount" },
            ],
            static_layout_reports:['import_consignment','import_lc','import_payment','export_receivable',
            'export_payment_receive','export_discount'],
            dynamic_layout_reports:[]
        };
    },

    props: ["attributes", "types", "fdt", "tdt"],
    mounted() {
        //this.getDataLoad();
        this.loading = false;
        console.log(this.types);
    },

    methods: {
        getDataLoad() {
            this.loading = true;
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            //var url = this.dataUrl + '/'+this.inputField.from_date+'/'+this.inputField.to_date;
            //console.log(url);
            axios.get(this.dataUrl , {params: Object.assign(this.options.request, this.inputField)})
            //axios.get(url)
                .then((rsp) => {
                    console.log(rsp);
                    this.attributes = rsp.data.data;
                    //this.types = rsp.data.types;
                    this.loading = false;
                    // this.options.responseData = rsp.data
                    // console.log(this.options.responseData);
                    // this.options.links = rsp.data.links
                    // this.options.meta = rsp.data.meta
                    // this.options.loader = false
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },

        async getShortDetails(type, code, id) {
            this.shortDetailsModal = true;
            this.shortDetailsModalLoader = true;
            this.journal_code = code;
            this.entry_type = type;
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
        },

        reportChange(report_type) {
            console.log(report_type);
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
    },

    dateFormat(date){
        return moment(date).format('YYYY-MM-DD');
    },
}
</script>

            
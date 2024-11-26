<template>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h4 class="card-title font-weight-bold mb-0">Sub Contract Invoice List</h4>
                </div>
                <div class="card-body">
                    <div class="row">                        
                        <div class="col-sm-12 col-md-6">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button"
                                    class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                        :key="show_per_page_index" class="dropdown-item"
                                        @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable"
                                class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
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
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" :key="index">
                                                    <template v-if="column.orderable && index == 1">
                                                        <v-select
                                                            :options="attributes.units"
                                                            label="hr_unit_short_name"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom" :reduce="(unit) => unit.hr_unit_id"
                                                            v-model="options.filter.unit_id"
                                                        ></v-select>
                                                    </template>
                                                    <template v-else-if="column.orderable && index == 2">
                                                        <input type="text" name="filter" id="filter_category" v-model="options.filter.invoice_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                    </template>
                                                    <template v-else-if="column.orderable && index == 3">
                                                        <v-select
                                                            :options="Object.values(attributes.suppliers)"
                                                            label="sup_name"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom" :reduce="(sup) => sup.id"
                                                            v-model="options.filter.supplier_id"
                                                        ></v-select>
                                                    </template>
                                                    <template v-else-if="column.orderable && index == 4">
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
                                                    <template v-else>
                                                        {{ column.title }}
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <tr v-else v-for="(row, row_index) in options.responseData"
                                                :key="row_index">
                                                <td :style="`text-align:${column.textAlign}`"
                                                    v-for="(column, column_index) in options.columns"
                                                    :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(row_index) + parseInt(1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'unit'">
                                                            {{ row.unit_id ? attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(row.unit_id)).hr_unit_short_name : null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'supplier'">
                                                            {{ row.supplier_id ? Object.values(attributes.suppliers).find(sup => parseInt(sup.id) === parseInt(row.supplier_id)).sup_name : 'N/A' }}
                                                        </template>
                                                        <template v-else-if="column.key === 'amount'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.amount) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'invoice_status'">
                                                            <label class="badge badge-success" v-if="row[column.key] == 'paid'">Paid</label>
                                                            <label class="badge badge-danger" v-else>Unpaid</label>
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
                                                    <template v-else-if="column.type === 'action'">
                                                        <a @click="invoice_show_modal(row)" class="btn btn-sm btn-primary hidden-print">
                                                            <i class="ace-icon fa fa-eye bigger-120"></i>
                                                        </a>
                                                        <a @click="billReceiveHistory(row.id)"
                                                            class="btn btn-sm btn-warning hidden-print" title="History"
                                                            ><i class="ace-icon fa fa-history bigger-120"></i></a>
                                                    </template>
                                                    <template v-else-if="column.type === 'custom-html'">
                                                        <span :class="column.className"
                                                            v-html="column.modifier(row[column.key], row)"></span>
                                                    </template>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- start :: general modals -->
        <div id="modal-alert-view" v-if="dataModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0,0,0,0.5); overflow: scroll; z-index: 9999" aria-modal="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold">Sub Contract Invoice Details</h4>
                        <button @click="dataModal = false" type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <template v-if="modalLoader">
                                <div class="row">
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
                            </template>
                            <template v-else>
                                <div class="row">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th class="bg-aliceblue" width="125">Unit</th>
                                            <td>{{ inv_info.unit }}</td>
                                            <th class="bg-aliceblue" width="125">Invoice No</th>
                                            <td>{{ inv_info.no }}</td>
                                            <th class="bg-aliceblue" width="125">Supplier</th>
                                            <td>{{ inv_info.supplier }}</td>
                                        </tr>
                                    </table>

                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center bg-aliceblue">
                                                <th>Sl</th>
                                                <th>Order Code</th>
                                                <th>Billed Qty</th>
                                                <th>Order CM</th>
                                                <th>Billed Value</th>
                                                <th>Received Qty</th>
                                                <th>Received Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(dt, k) in modalData" :key="k">
                                                <td class="text-center">{{  k+1 }}</td>
                                                <td class="text-center">{{ dt.sc_order.order.order_code }}</td>
                                                <td class="text-center" width="125">{{ dt.qty }}</td>
                                                <td class="text-center" width="125">{{ dt.sc_order.order_cm }}</td>
                                                <td class="text-center" width="125">{{ dt.sc_order.order_cm * dt.qty }}</td>
                                                <td class="text-center" width="125">
                                                    <label v-if="qty_received">
                                                        {{ dt.received_qty }}
                                                    </label>
                                                    <input v-else-if="bill_paid == 16" type="text" class="form-control text-center" style="width:100px;" v-model="dt.received_qty" @input="rowCalculate(dt)">
                                                </td>
                                                <td class="text-right" width="125">{{ dt.received_qty * dt.sc_order.order_cm }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="modal-footer" v-if="bill_paid && parseFloat(bill_paid) != 16">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="bg-danger mb-0 p-2 text-center">Please wait till the payment</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" v-if="!qty_received && parseFloat(bill_paid) == 16">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                          @click="dataModal = false"><i class="las la-times"></i> Close</button>
                        <button type="button" class="btn btn-sm btn-primary" :disabled="billBtnDisable" @click="saveData()"><i
                            v-if="billBtnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i>Submit</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="billReceiveHistoryDialog" role="dialog" aria-labelledby="right_modal_item"
             class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 40% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title right-modal-title capitalize">
                            <i class="fa fa-history"></i> Sub Contract Bill Tracking History
                        </h5>
                        <a class="text-danger" @click="billReceiveHistoryDialog=false" data-toggle="tooltip"
                           data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                            <i class="fa fa-times-circle fa-3x"></i>
                        </a>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="container">
                            <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                                <div class="panel-body">
                                    <template v-if="billReceiveHistoryLoader">
                                        <div class="col-md-12 text-center py-5">
                                            <i class="fa fa-spinner fa-spin text-primary fa-3x"></i>
                                        </div>
                                    </template>
                                    <template v-else>
                                        <ul class="speciality-list m-0 p-0">
                                            <template v-if="billReceiveHistoryData.length > 0">
                                                <li v-for="(data,i) in billReceiveHistoryData" :key="i" class="d-flex mb-4 align-items-center">
                                                    <div class="user-img img-fluid">
                                                        <a href="#" :class="data.bg" style="padding-top:4px;">
                                                            <i :class="data.icon" style="font-size:20px;"></i>
                                                        </a>
                                                    </div>
                                                    <div class="media-support-info ml-3">
                                                        <h6 style="text-transform:uppercase;font-size:10px;">
                                                        {{data.stage}}
                                                        <small class="float-right mt-1 text-dark" style="font-size:9px;">{{ data.send_date }}</small>
                                                        </h6>
                                                        <small><b>Notified To:</b> {{data.notified_user}}</small>
                                                        <template v-if="data.status !== 'Pending'">
                                                            <h6  style="text-transform:capitalize !important;font-size:10px;"><b class="text-dark">{{ data.status }} By </b>- {{ data.approver }}
                                                                <small class="float-right mt-1 text-dark" style="font-size:9px;">{{ data.approve_date }}</small>
                                                            </h6>
                                                            <span class="mb-0">
                                                            <blockquote style="font-size:10px;"><b>Remarks:</b> {{ data.comment }}</blockquote>
                                                            </span>
                                                        </template>
                                                    </div>
                                                </li>
                                            </template>
                                            <template v-else>
                                                <li class="mb-4 text-center text-danger">No Data Available</li>
                                            </template>
                                        </ul>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end :: general modals -->

    </div>
</template>

<script>
import axios from 'axios';

export default {
    name:'SubContract',
    components:{

    },
    data() {
        return {
            loader:false,
            billBtnLoader:false,
            billBtnDisable:false,
            btnLoader:false,
            btnDisable:false,
            dialog: false,
            dataModal: false,
            auditModal: false,
            billModal: false,
            viewModal: false,
            orderModal: false,
            modalLoader:false,
            modalData:[],
            order_id:'',
            modalType:'Add',
            modalTitle:'',
            inv_info: {
                unit: '',
                no: '',
                supplier: ''
            },
            fields:{
                record_id: '',
                approval_id: '',
                comments: ''
            },
            qty_received: false,
            bill_paid: false,
            total_rcvd_value: 0,
            billData:{},
            viewData:{},
            receiveData:[],
            errors:{},
            selectedData:[],
            selectAll:false,
            billReceiveHistoryDialog: false,
            billReceiveHistoryLoader: false,
            billReceiveHistoryData:[],

            type:[{key:'Official',value:1},{key:'Unofficial',value:2}],
            status:[{key:'Open',value:0},{key:'Close',value:1}],
            editIndex:'',
            total_principle_amount:'',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/merch/sub-contract/get-invoices",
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
                        textAlign:'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: 'unit',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Invoice No",
                        type: "text",
                        key: 'invoice_no',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Supplier",
                        type: "text",
                        key: 'supplier',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Invoice Date",
                        type: "text",
                        key: "bill_of_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Bill Qty",
                        type: "text",
                        key: "qty",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Received Qty",
                        type: "text",
                        key: "received_qty",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },                    
                    {
                        title: "Amount",
                        type: "text",
                        key: "amount",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Status",
                        type: "text",
                        key: "invoice_status",
                        isVisible: true,
                        orderable: false,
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
                filter: {
                    invoice_no:'',
                    unit_id:'',
                    supplier_id:'',
                    from_date:'',
                    to_date:''
                },
            },
            search:{
                invoice_no:'',
                unit_id:'',
                supplier_id:'',
                from_date:'',
                to_date:''
            }
        };
    },
    props: ['attributes'],
    created() {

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
        "options.filter.invoice_no": function () {
                this.getListData();
            },
        "options.filter.unit_id": function () {
                this.getListData();
            },
        "options.filter.type": function () {
                this.getListData();
            },
        "options.filter.supplier_id": function () {
                this.getListData();
            },

    },

    methods: {
        async billReceiveHistory(bill_id) {
            this.billReceiveHistoryData = [];
            this.billReceiveHistoryDialog = true;
            this.billReceiveHistoryLoader = true;
            await axios.get("/bill-history/" + bill_id).then((response) => {
                this.billReceiveHistoryData = response.data;
                this.billReceiveHistoryLoader = false;

            });
        },
        async saveData(){
            this.billBtnLoader = true;
            this.billBtnDisable = true;
            console.log(this.modalData);
            await axios.post('/merch/sub-contract-received', this.modalData)
            .then((res) => {
                console.log(res.data.status);
                this.billBtnLoader = false;
                this.billBtnDisable = false;                               
                $.notify(res.data.message,res.data.status);                
                if(res.data.status === 'success'){
                    this.dataModal = false;
                    this.getListData(); 
                }
            })
            .catch(err=>{
                console.log(err);
            });
        },
        rowCalculate(data){
            console.log(data);
            data.received_value = (parseInt(data.received_qty||0) * data.sc_order.order_cm).toFixed(2);
            //this.item.total_rcvd_qty = this.item.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.received_qty||0),0);
            //this.total_rcvd_value = this.modalData.reduce((total,order) => parseFloat(total) + parseFloat(order.received_value||0),0);
        },
        async invoice_show_modal(row){
            //console.log(row);
            this.modalLoader = true;
            this.modalData = [];
            this.dataModal = true;
            this.inv_info.no = row.invoice_no;
            this.inv_info.unit = row.unit;
            this.inv_info.supplier = row.supplier;
            this.qty_received = false;
            this.bill_paid = "";
            await axios
            .get('/merch/sub-contract/get-invoice-wise-contract-list/'+row.invoice_no)
            .then((res) => {
                console.log(res.data);
                this.qty_received = res.data[0].received_qty;
                this.bill_paid = res.data[0].bill_receive.status;
                console.log(this.qty_received+', '+this.bill_paid);
                this.modalLoader = false;
                this.modalData = res.data;
                //console.log(this.modalData);
            })
            .catch((err) => {
                console.log(err);
            });
        },
        //Start::DataTable
        async getListData(url) {
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                .then((res) => {
                    console.log(res.data);
                    this.options.responseData = res.data;
                    //console.log(this.options.responseData);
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
        setOrderValue(data)
        {
            data.value = data.order_cm > 0 ? parseFloat(data.order_cm * data.order_qty).toFixed(2) : 0;
            this.calculateTotal();
        },
        calculateTotal()
        {
            this.fields.total_qty = this.fields.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.order_qty||0),0);
            this.fields.total_cm = this.fields.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.order_cm||0),0);
            this.fields.total_value = this.fields.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.value||0),0);
        },
        async viewItem(data){
            this.viewData = {...data,order_list:[]};
            this.viewData.unit_id = parseInt(data.unit_id);
            this.viewData.type = parseInt(data.type);
            this.viewData.status = parseInt(data.status);
            this.viewData.hr_line_id = parseInt(data.hr_line_id);
            await axios.get(`/merch/sub-contract/${this.viewData.id}`)
            .then(res => {
                this.viewData.order_list = res.data.order_list;
            })
            .catch(err=>{
                console.log(err);
            });
            this.viewModal = true;
        },
        resetOrder()
        {
            this.modalData = [];
            this.search = {
                invoice_no:'',
                unit_id:'',
                supplier_id:'',
                from_date:'',
                to_date:''
            };
        },
    }
}
</script>

<style scoped>
.report-header{display: none;}
.wd100{width: 100px !important;}
.form-control{
    height: 35px !important;
}
.form-group label{
    color:black !important;
}

.vs__search{
    height: 20px !important;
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
#amendment_section td{
    vertical-align: middle !important;
}
#amendment_section th,#charge_section td{
    vertical-align: baseline !important;
}
.cancel_section{border: 1px solid #eee;}
.cursor-pointer{
    cursor: pointer;
}
.font12{
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td{
    font-size: 12px !important;
}
.delete_title{
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after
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
    background: #089bab;
    z-index: 999;
}
.sticky-footer{
    position:sticky;
    bottom:0;
    background: #089bab;
    color: white;
    z-index: 999;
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
#damage-text
{
    color: red;
    font-weight: bold;
    font-size: 45px;
    transform: rotate(-50deg);
    -webkit-transform: rotate(-50deg);
    opacity: 0.4;
    position: absolute;
    top: 35%;
    left: 30%;
    border: 10px double red;
}
#print-text
{
    color: #089bab;
    font-weight: bold;
    font-size: 45px;
    transform: rotate(-50deg);
    -webkit-transform: rotate(-50deg);
    opacity: 0.4;
    position: absolute;
    top: 35%;
    left: 30%;
    border: 10px double #089bab;
}
.infoLabel{
    border: 2px solid #00b9ff;
    padding: 2px 5px;
    color: #00b9ff;
    border-radius: 5px;
}
.successLabel{
    border: 2px solid #38c172;
    padding: 2px 5px;
    color: #38c172;
    border-radius: 5px;
}
.primaryLabel{
    border: 2px solid #089bab;
    padding: 2px 5px;
    color: #089bab;
    border-radius: 5px;
}
.warningLabel{
    border: 2px solid orange;
    padding: 2px 5px;
    color: orange;
    border-radius: 5px;
}
.dangerLabel{
    border: 2px solid red;
    padding: 2px 5px;
    color: red;
    border-radius: 5px;
}
.violetLabel{
    border: 2px solid #2d3a9f;
    padding: 2px 5px;
    color: #2d3a9f;
    border-radius: 5px;
}
#app-table th,#app-table td{white-space: nowrap !important;}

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
.custom-input-div {
        border: 1px solid #d7dbda;
        border-radius: 5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px;
    }

.generatebtn{
    position: absolute;
    top: 4px;
    right: 20px;
    padding: 7px 5px;
    width: 25px;
    height: 25px;
    font-size: 15px;
    color: #089bab;
}
</style>

<template>
	<div class="card">
        <div class="card-header radius-top-5 d-flex align-items-center justify-content-between">
            <h3 class="card-title mb-0"><i class="fa fa-list"></i> Courier Sample Document </h3>
            <div class="card-tools">
                
            </div>
        </div>
        <div class="card-body py-4">
            <div class="row">
                <div class="col-sm-12 col-md-6">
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

                <div class="col-sm-12 col-md-6" style="display: flex; justify-content: end;align-items: baseline;">
                    <div class="form-group">
                        <a @click="add_new_order" class="btn btn-success border-0">
                            <i class="fa fa-plus-circle"></i> Create New Order
                        </a>
                        <a @click="add_new_document" class="btn btn-primary border-0">
                            <i class="fa fa-plus-circle"></i> Create New Document
                        </a>
                    </div>
                </div>
            </div>

        	<div class="form-group row">
                <div class="col-lg-12">
                    <table class="table table-bordered">
                        <thead>
                    		<tr>
                    			<th class="text-center table-title" v-for="(column, index) in options.columns" :key="index">
                    				{{ column.title }}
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
                                    <template v-if="column.type === 'sl'">{{ (parseInt(row_index) + parseInt(1)) }}</template>
                                    <template v-else-if="column.type === 'text'">{{  row[column.key] }}</template>
                                    <template v-else-if="column.type === 'sts'">
                                        <label v-if="row.status == 1" class="badge badge-warning">Sent to HOD</label>
                                        <label v-else-if="row.status == 2" class="badge badge-danger">HOD Rejected</label>
                                        <label v-else-if="row.status == 3" class="badge badge-success">HOD Approved</label>
                                        <label v-else-if="row.status == 4" class="badge badge-warning">Sent to Audit</label>
                                        <label v-else-if="row.status == 5" class="badge badge-danger">Audit Rejected</label>
                                        <label v-else-if="row.status == 6" class="badge badge-success">Audit Approved</label>
                                        <label v-else-if="row.status == 7" class="badge badge-danger">Finance Rejected</label>
                                        <label v-else-if="row.status == 8" class="badge badge-success">Finance Approved</label>
                                        <label v-else-if="row.status == 9" class="badge badge-success">Bill Settled</label>
                                        <label v-else class="badge badge-primary">Document Initiated</label>
                                    </template>

                                    <template v-else-if="column.type === 'action'">
                                        <span v-if="row.status == 0">
                                            <a class="btn btn-primary btn-sm border-0" @click="edit_item(row,options.responseData.indexOf(row))">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a class="btn btn-info btn-sm border-0 hidden-print" @click="send_to_hod(row)">
                                                <i class="fa fa-send"></i>
                                            </a>
                                        </span>

                                        <a class="btn btn-success btn-sm border-0 hidden-print" @click="view_item(row)">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </template> 
                                </td>
                            </tr>
                        </tbody> 
                    </table>
                </div>
            </div>

            <div class="row row-pagination pt-3" v-if="options.loader === false">
                <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-end">
                            <li class="page-item"
                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                <a class="page-link" @click.prevent="getListData(options.links.first)"> <i
                                        class="las la-angle-double-left"></i> First </a>
                            </li>
                            <li class="page-item"
                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                    title="Previous">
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

                            <li class="page-item"
                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                <a class="page-link" title="Next"
                                    @click.prevent="getListData(options.links.next)">
                                    <i class="las la-angle-right"></i>
                                </a>
                            </li>
                            <li class="page-item"
                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                <a class="page-link" @click.prevent="getListData(options.links.last)"> Last
                                    <i class="las la-angle-double-right"></i> </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
                    
            <div class="form-group row">
                <div class="col-lg-12"></div>
                    <div id="modal-alert-view" v-if="modalAlertView" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0,0,0,0.5); overflow: scroll; z-index: 9999" aria-modal="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content" style="top: 65px">
                                <div class="modal-header">
                                    <button @click="modalAlertView = false" type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body text-center">
                                    <form id="SendToHodForm">
                                        <h4 class="mb-4">Are you sure to send to HOD for approval?</h4>
                                        <div class="form-group mb-0">
                                            <button type="button" @click="modalAlertView = false" class="btn btn-danger" data-dismiss="modal">No</button>
                                            <button type="button" @click="SendToHod" :disabled="btnDisable" class="btn btn-success submit-btn">
                                                <span v-if="btnLoader" class="fa fa-spinner fa-spin"></span> <span v-else>Yes</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div v-if="create_update_document_modal" class="modal right fade show" id="sacr-modal-view"  aria-modal="true" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar" style="display: block; background: rgba(0, 0, 0, 0.5)">
                        <div class="modal-dialog modal-lg right-modal-width" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <a @click="create_update_document_modal = false" class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                                        <i class="las la-chevron-left"></i>
                                    </a>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group row mb-4">
                                        <div class="col-lg-2">
                                            <v-select v-model="fields.shipper"
                                            :options="Object.values(units)" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id" id="unit_id"
                                            placeholder="Select Please"></v-select>
                                            <label class="custom-input-label">Shipper</label>
                                        </div>
                                        <div class="col-lg-2">
                                            <v-select v-model="fields.buyer_id"
                                            :options="Object.values(buyers)" label="b_name"
                                            :reduce="(buyer) => buyer.b_id" id="buyer_id"
                                            placeholder="Select Please" @input="get_buyer_address"></v-select>
                                            <label class="custom-input-label">Buyer</label>
                                        </div>
                                        <div class="col-lg-2">
                                            <v-select v-model="fields.buyer_address_id"
                                            :options="Object.values(buyerAddress)" label="address"
                                            :reduce="(b_address) => b_address.id" id="buyer_address_id"
                                            placeholder="Select Please"></v-select>
                                            <label class="custom-input-label">Buyer Address</label>
                                        </div>
                                        <div class="col-lg-2">
                                            <input type="text" class="form-control" placeholder="Way Bill Number" v-model="fields.way_bill_number" required>
                                            <label class="custom-input-label">Way Bill Number <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-lg-2">
                                            <v-select v-model="fields.courier_company_id"
                                            :options="Object.values(couriers)" label="courier_code"
                                            :reduce="(courier) => courier.id" id="courier_id"
                                            placeholder="Select Please" required @input="get_destination"></v-select>
                                            <label class="custom-input-label">Courier <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-lg-2">
                                            <v-select v-model="fields.destination_id"
                                            :options="Object.values(getDestinations)" label="cnt_name"
                                            :reduce="(getDestination) => getDestination.cnt_id" id="destination_id"
                                            placeholder="Select Please" required></v-select>
                                            <label class="custom-input-label">Destination <span class="text-danger">*</span></label>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-4">
                                        <div class="col-lg-12">
                                            <a @click="add_order" href="javascript:" class="btn btn-success btn-sm">
                                                <i class="fa fa-plus-circle"></i> Add Order
                                            </a>
                                        </div>
                                    </div>
                                    <div class="form-group row" v-if="fields.single_order_checked">
                                        <div class="col-lg-12">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr class="text-center" style="background: aliceblue">
                                                        <td>Order Code</td>
                                                        <td>Style</td>
                                                        <td>Order Qty</td>
                                                    </tr>
                                                </thead>
                                                <tbody id="order-data">
                                                    <tr v-for="(order, vi2) in buyerOrders" :key="vi2" v-if="order.check">
                                                        <td>{{ order.order_code }}</td>
                                                        <td class="text-center">{{ order.stl_no }}</td>
                                                        <td class="text-center">{{ order.order_qty }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-if="orderCodePreview" class="modal right fade show" id="order-code-preview"  aria-modal="true" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar" style="display: block; background: rgba(0, 0, 0, 0.5)">
                        <div class="modal-dialog modal-lg right-modal-width" role="document">
                            <div class="modal-content">
                                <div class="modal-header fixed-head no-print">
                                    <a @click="orderCodePreview = false" class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                                        <i class="las la-chevron-left"></i>
                                    </a>
                                    <h5 class="modal-title right-modal-title text-center"> Order Numbers</h5>
                                </div>
                                <div class="modal-body p-4">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center bg-secondary">
                                                <td>
                                                    <input type="checkbox" v-model="fields.all_order_checked" @change="all_order_checked" />
                                                </td>
                                                <td>Order Code</td>
                                                <td>Style</td>
                                                <td>Order Qty</td>
                                            </tr>
                                        </thead>
                                        <tbody id="order-data"> 
                                            <tr v-for="(order, vi) in buyerOrders" :key="vi">
                                                <td class="text-center">
                                                    <input type="checkbox" v-model="order.check" @change="calculateOrderInfo(order)" />
                                                </td>
                                                <td>{{ order.order_code }}</td>
                                                <td class="text-center">{{ order.stl_no }}</td>
                                                <td class="text-center">{{ order.order_qty }}</td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right">Total</td>
                                                <td class="total-qty text-center">0</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <div class="modal-footer no-print">
                                    <button @click="orderCodePreview = false" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary order-code-selection">Select</button>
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
export default {
    name:'SampleCourier',
    components:{
        
    },
    data() {
        return {
            loader:false,
            btnLoader:false,
            btnDisable:false,
            dialog: false,
            modalAlertView: false,
            create_update_document_modal: false,
            orderCodePreview: false,
            record_id: '',
            modalType:'Add',
            modalTitle:'',
            fields:{
                all_order_checked: '',
                single_order_checked: false,
                buyer_id: ''
            },
            viewData:{},
            buyerAddress:{},
            buyerOrders:{},
            getDestinations:{},
            errors:{},
            selectedData:[],
            selectAll:false,
            status:[{key:'Open',value:0},{key:'Close',value:1}],
            editIndex:'',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [25, 50, 100, 250, 500, "All"],
            dataUrl: window.location.origin + "/merch/get-courier-sample-document-list",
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
                        key: 'shipper',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: 'buyer',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Destination",
                        type: "text",
                        key: 'country',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Order Code",
                        type: "text",
                        key: 'order_details',
                        isVisible: true,
                        orderable: true,
                        textAlign:''
                    },                    
                    {
                        title: "Way Bill Number",
                        type: "text",
                        key: "way_bill_number",
                        isVisible: true,
                        orderable: true,
                        textAlign:''
                    },
                    {
                        title: "Courier",
                        type: "text",
                        key: "courier",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Status",
                        type: "sts",
                        key: "status",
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
                    per_page: 25,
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
                    unit_id:'',
                    ss_no:'',
                    buyer_id:'',
                    from_date:'',
                    to_date:'',
                    type:''
                },
            },
            search:{
                stl_no:'',
                order_details:'',
                from_date:'',
                to_date:'',
                b_id:'',
                unit_id:'',
                type:'',
            },
        }
    },
    props: ['document_list', 'units', 'buyers', 'couriers'],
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
        "options.filter.ss_no": function () {
            this.getListData();
        },
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
    },
    computed: {
        
    },
    methods: {
        add_new_order() {

        },
        add_new_document(){
            console.log(this.units);
            this.create_update_document_modal = true;
        },
        edit_item(){

        },
        send_to_hod(row){
            console.log(row);
            this.modalAlertView = true;
            this.record_id = row.id; 
        },
        view_item(){

        },
        add_order(){
            console.log(this.fields.buyer_id);
            if(this.fields.buyer_id == ''){
                alert('Please select Buyer');
            } else {
                this.orderCodePreview = true;
            }
        },
        async get_buyer_address(e) {
            this.fields.single_order_checked = false;
            this.fields.all_order_checked = false;
            await axios
                .get('get-buyer-orders/'+e)
                .then((res) => {
                    console.log(res);
                    this.buyerAddress = res.data.address;
                    this.buyerOrders = res.data.orders;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        async get_destination(e){
            await axios
                .get('get-courier-countries/'+e)
                .then((res) => {
                    console.log(res);
                    this.getDestinations = res.data;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        getDropdownValues(keyword) {
            console.log("You could refresh options by querying the API with " + keyword);
        },
        resetForm(){
            this.fields = {
                id:'',
                shipper:'',
                buyer_id: '',
                unit_id: '',
                buyer_address_id: '',
                courier_company_id: '',
                destination_id:'',
                way_bill_number:'',
                total_value:'',
                order_list:[]
            };
        },
        SendToHod(){
            console.log(this.record_id);
            this.btnLoader = true;
            this.btnDisable = true;
            axios.get('/merch/courier-document-to-hod/'+this.record_id)
                .then((res) => {
                    console.log(res);
                    this.getListData();
                    this.btnDisable = false;
                    this.btnLoader = false;
                    this.modalAlertView = false;
                })
                .catch((err) => {
                    console.log(err);
                    this.btnDisable = false;
                    this.btnLoader = false;
                });
        },
        calculateOrderInfo(foc_d = null) {
            let unchecked_item = false;
            Object.values(this.buyerOrders).forEach(function (val) {
                if (val.check == false) {
                    unchecked_item = true;
                }
            });

            this.fields.all_order_checked = true;
            if (unchecked_item) {
                this.fields.all_order_checked = false;
            }

            if(this.fields.all_order_checked){
                this.fields.single_order_checked = true;
            } else {
                this.fields.single_order_checked = false;
            }
        },
        all_order_checked() {
            if (this.fields.all_order_checked) {
                Object.values(this.buyerOrders).forEach(function (val) {
                    val.check = true;
                });
                if(this.buyerOrders.length > 0){
                    this.fields.single_order_checked = true;
                    console.log(3);    
                } else {
                    this.fields.single_order_checked = false;
                }                
            } else {
                Object.values(this.buyerOrders).forEach(function (val) {
                    val.check = false;
                });
                this.fields.single_order_checked = false;
                console.log(4);
            }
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
                    console.log(res);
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
        //End::DataTable
    }
}
</script>

<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-3 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="options.filter.bill_type_id" 
                                            @input="set_search_bill_type()"
                                            :options="attributes.billType"
                                            label="bill_type" :reduce="bill=>bill.id"
                                            :id="'bill_type_id'"></v-select>
                                        <label :for="'bill_type_id'">Bill Type</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-0" v-if="parseInt(options.filter.bill_type_id) === 1">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <v-select v-model="options.filter.transport_bill_type" 
                                            id="transport_bill_type" :options="attributes.transport_bill_types"
                                            label="name" :reduce="(bill_type) => bill_type.id"
                                            placeholder="Choose Bill Name..."></v-select>
                                        <label :for="'transport_bill_type'">Bill Name</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-0">
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <input class="form-control" id="invoice_no" type="text" v-model.="options.filter.invoice_no" />
                                        <label for="invoice_no">Invoice No.</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-0">
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <input class="form-control" id="reference_no" type="text" v-model.lazy="options.filter.reference_no" />
                                        <label for="reference_no">Reference No <i class="fa fa-info-circle" title="Export Invoice No., Import Bl, HBL No."></i></label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-0">
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <input class="form-control text-right" id="amount" type="text"
                                            v-model="options.filter.amount" />
                                        <label for="amount">Amount</label>
                                    </div>
                                </div>
                            </div>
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
                                            <a
                                                v-for="(show_per_page, show_per_page_index) in showPerPage"
                                                :key="show_per_page_index"
                                                class="dropdown-item"
                                                @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                        </div>
                                    </div>
                                    <a :href="`${this.dataUrl}?${queryString}&excel=download`" target="_blank"
                                        class="btn btn-success btn-sm ml-2">
                                        <i class="las la-file-excel"></i> Excel
                                    </a>
                                    <a href="javascript:void(0)"
                                       @click.prevent="refreshTable"
                                       class="btn btn-danger btn-sm mr-1">
                                        <i class="la la-refresh"></i> Refresh
                                    </a>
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
    name: "billReceive",
    components: {StatusComponent, ActionComponent, CNFChargeImportModal,CNFChargeExportModal,VueTagsInput,InsuranceSubmissionReport,CNFChargeExportReport,CNFChargeImportReport},
    data() {
        return {
            supplierInvoice:false,
            CNFChargeImport: false,
            CNFChargeExport: false,
            confirmButton: false,
            commentBox: false,
            historyModal: false,
            btnLoader: false,
            btnDisable: false,
            expenseDialog: false,
            confirmDialog: false,
            invoiceDialog: false,
            insurance:false,
            insuranceListModal:false,
            checkAll:false,
            insuranceView:false,
            CNFChargeImportView:false,
            CNFChargeExportView:false,
            url: window.location.origin,
            loading: true,
            custom_supplier:false,
            viewDialog:false,
            insurance_search:false,
            totalDesserts: 0,
            // options: {},
            filterTypeInput: "",
            iou_adjust:[{key:'No',value:1},{key:'Yes',value:2}],
            enableExcel: false,
            billReceiveDialog: false,
            billReceiveHistoryDialog: false,
            billReceiveHistoryLoader: false,
            dialogDelete: false,
            dialog: false,
            truck_no: [],
            commercial_invoice: [],
            truck: "",
            com_invoice: "",
            tags: [],
            supplierList: [],
            insuranceList: [],
            commercial_invoice_list:[],
            viewData:{},
            dialogBranch: false,
            permission: false,
            modalType: "Add",
            modalTitle: "",
            urldata: "",
            urldata2: "",
            billReceiveHistoryData: "",
            selectedBill: "",
            source_id:"",
            costCenterToggle:"",
            subCostCenterToggle:"",
            inputField: {
                from_date: "",
                to_date: "",
            },
            statusList: [
                {key: 1, value: "Yes"},
                {key: 0, value: "No"},
            ],
            ttRtgsList: [
                {value: 1, key: "Select Please"},
                {value: 2, key: "TT"},
                {value: 3, key: "RTGS"},
            ],
            drafts: [
                {value: 1, key: "Yes"},
                {value: 2, key: "No"},
            ],
            iou_list:[],
            cost_center_list:[],
            sub_cost_center_list:[],
            fields: {
                id: "",
                invoice: "",
                invoice_no:"",
                bill_receive_type: "",
                transport_bill_type: "",
                amount: "",
                remarks: "",
                commercial_invoice: [],
                btb_master_id: "",
                insurance_company_id: "",
                chart_of_accounts: "",
                truck_no: "",
                supplier_id: "",
                unit_id: "",
                currency: "",
                truck: "",
                invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                insurance_list:[],
                bill_of_date:'',
                coa_id:'',
                supplier_name:'',
                department_id:'',
                iou_id:'',
                iou_adjust:1,
                exchange_rate:'',
                tt_rtgs:1,
                is_draft:2,
                cost_center_id:'',
                sub_cost_center_id:''
            },
            fieldsEdit: {
                id: "",
                invoice: "",
                bill_receive_type: "",
                amount: "",
                remarks: "",
                commercial_invoice: "",
                truck_no: "",
                supplier_id: "",
                unit_id: "",
                currency: "",
                truck: "",
                invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                bill_of_date:'',
            },
            fieldsConfirm: {
                id: "",
                receive_status: "",
                status: "",
                expense_head: "",
                cost_center: "",
                merchandiser_id: "",
            },
            search_params: {
                unit: [],
                items: [],
            },
            search: "",
            billType: [],
            transportNameList: [],
            unitList: [],


            defaultOrder: '',
            checkPerPage: '',
            oldRowIndex: '',
            showPerPage: [
                10, 15, 25, 50, 100, 'All'
            ],
            dataUrl: window.location.origin + '/bill-monitoring-list',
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
                        title: 'Unit',
                        type: 'object',
                        key: 'unit',
                        modifier: (item) => item?.hr_unit_short_name,
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Bill Type',
                        type: 'text',
                        key: 'bill_type',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'invoice_no',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Reference No',
                        type: 'text',
                        key: 'bill_no',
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
                        title: 'Amount',
                        type: 'text',
                        key: 'amount',
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: 'Date',
                        type: 'text',
                        key: 'bill_of_date',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Status',
                        type: 'component',
                        key: 'status',
                        componentName: 'StatusComponent',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Generated By',
                        type: 'text',
                        key: 'created_by',
                        isVisible:  this.attributes.super_admin || this.attributes.finance_user,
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
                    csv: '/bill-receive/export-csv',
                    excel: '/bill-receive/export-excel',
                    pdf: '/bill-receive/export-pdf',
                    print: '/bill-receive/export-print',
                },
                filter: {
                    bill_type_id:'',
                    unit_id:'',
                    from_date:'',
                    to_date:'',
                    invoice_no:'',
                    reference_no:'',
                    user_id:'',
                    min_amount:'',
                    max_amount:'',
                    amount:'',
                    transport_bill_type:'',
                    insurance_company_id:'',
                    vehicle_id:'',
                    tr_supplier_id:'',
                    other_supplier_id:'',
                    supplier_index:''
                },
            },
            timer: null,
            lcList:[],
            insurance_search_params:{
                lc_number:'',
                mc_prefix_code:'',
                receipt_no:''
            },
            delayTimeout:null,
            commercial_invoice_list:[],
        };
    },

    props: ["attributes"],
    created() {
        // this.tableData = this.attributes.billReceive;
        this.getUser = this.attributes.getUser;
        this.supplierList = this.attributes.supplier;
        this.billTypeList = this.attributes.billType;
        // this.transportNameList = this.attributes.transportName;
        this.unitList = this.attributes.unitList;
        this.getIOUList();

        let self = this;
        self.urldata = "billReceive/excel";
        self.urldata2 = "billReceive/pdf";
    },
    mounted() {
        this.getDataLoad();
    },
    watch: {
        'options.request.per_page': function () {
            this.getDataLoad()
        },
        'options.request.search': function () {
            clearTimeout(this.timer)
            this.timer = setTimeout(() => {
                this.options.request = {
                    per_page: 10,
                    search: this.options.request.search,
                    orderBy: "",
                    orderDir: ""
                }
                this.getDataLoad()
            }, 400)

        },
        "options.filter.bill_type_id": function () {
            this.getDataLoad();
        },
        "options.filter.transport_bill_type": function () {
            this.getDataLoad();
        },
        "options.filter.vehicle_id": function () {
            this.getDataLoad();
        },
        "options.filter.tr_supplier_id": function () {
            this.getDataLoad();
        },
        "options.filter.insurance_company_id": function () {
            this.getDataLoad();
        },
        "options.filter.unit_id": function () {
            this.getDataLoad();
        },

        "options.filter.invoice_no": function () {
            this.getDataLoad();
        },
        "options.filter.reference_no": function () {
            this.getDataLoad();
        },
        "options.filter.user_id": function () {
            this.getDataLoad();
        },
        "options.filter.supplier_index": function () {
            this.options.filter.other_supplier_id = this.supplier_list.find(item => parseInt(item.id) === this.options.filter.supplier_index)?.sup_group;
            if(this.options.filter.other_supplier_id)
            {
                this.getDataLoad();
            }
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
        'options.filter.amount': function(newValue) {
            this.getDataLoad();
        },
        "options.filter.min_amount": function () {
            if (parseFloat(this.options.filter.min_amount) >= 0 &&  parseFloat(this.options.filter.max_amount) >= 0) {
                if (parseFloat(this.options.filter.min_amount) <= parseFloat(this.options.filter.max_amount)) {
                    this.getDataLoad();
                } else {
                    $.notify("The minimum amount must be lower than or equal to maximum amount", "error");
                }
            }
        },
        "options.filter.max_amount": function () {
            if (parseFloat(this.options.filter.min_amount) >= 0 &&  parseFloat(this.options.filter.max_amount) >= 0) {
                if (parseFloat(this.options.filter.min_amount) <= parseFloat(this.options.filter.max_amount)) {
                    this.getDataLoad();
                } else {
                    $.notify("The minimum amount must be lower than or equal to maximum amount", "error");
                }
            }
        },

    },
    computed:{
        insuranceListData()
        {

            if (this.insuranceList.length > 0) {
                const insuranceData = Array.from(this.insuranceList).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.insurance_search_params).some(value => value.trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.insurance_search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue.trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return insuranceData;
            }
            return [];
        },
        billWiseSupplierList()
        {
            let suppliers = [];
            if(this.fields.bill_receive_type)
            {
                suppliers = this.supplierList.filter((item) => parseInt(item.st) === parseInt(this.billTypeList.find(item => parseInt(item.id) === parseInt(this.fields.bill_receive_type)).supplier_type));
            }else{
                suppliers = this.supplierList;
            }
            return suppliers;
        },
        supplier_list() {
            let i = 1;
            const suppliers = this.attributes.supplier.map(item => ({
                id: i++,name:item.name,sup_group:item.sup_group
            }));
            return suppliers;
        },
        searchBillWiseSupplierList()
        {
            let suppliers = [];
            if(this.options.filter.bill_type_id)
            {
                suppliers = this.supplierList.filter((item) => parseInt(item.st) === parseInt(this.billTypeList.find(item => parseInt(item.id) === parseInt(this.options.filter.bill_type_id)).supplier_type));
            }else{
                suppliers = this.supplierList;
            }
            return suppliers;
        },
        queryString() {
            // Merge the request and filter options
            const params = new URLSearchParams({
            ...this.options.request,
            ...this.options.filter
            });

            return params.toString(); // Generate query string
        }
    },
    methods: {
        async getCostCenter(){
            console.log(this.fields.unit_id);
            this.cost_center_list = [];
            this.sub_cost_center_list = [];
            if(this.fields.unit_id){
                await axios.get('/get-cost-centers/'+this.fields.unit_id)
                .then((rsp) => {
                    console.log(rsp);
                    this.cost_center_list = rsp.data.cost_center;
                    this.sub_cost_center_list = rsp.data.sub_cost_center;
                    this.costCenterToggle = true;
                })
                .catch((error) => {
                    console.log(error);
                });
            } else {
                this.costCenterToggle = false;
                this.subCostCenterToggle = false;    
            }
        },
        getSubCostCenter(event){
            var key = event;
            console.log(key);  
            if(this.fields.cost_center_id){
                this.subCostCenterToggle = true; 
            } else {
                this.subCostCenterToggle = false; 
            }
        },
        getDataLoad(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};

            axios.get(url ?? this.dataUrl , {params: Object.assign(this.options.request, this.options.filter)})
                .then((response) => {
                    this.options.responseData = response.data.data
                    this.options.links = response.data.links
                    this.options.meta = response.data.meta
                    this.options.loader = false
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        expenseCost(data, k) {
            this.fieldsConfirm.id = data.id;
            this.fieldsConfirm.expense_head = data.expense_head;
            this.fieldsConfirm.cost_center = data.cost_center;
            this.fieldsConfirm.index = k;
            this.expenseDialog = true;
        },
        onFileChange(event) {
            this.inputField.files = event.target.files;
        },
        async billReceiveHistory(bill) {
            this.billReceiveHistoryData = [];
            this.billReceiveHistoryDialog = true;
            this.billReceiveHistoryLoader = true;
            await axios.get("/bill-history/" + bill.id).then((response) => {
                this.billReceiveHistoryData = response.data;
                this.billReceiveHistoryLoader = false;

            });
        },
        invoice() {
            $("#billReceiveDialog").modal("hide");
            this.invoiceDialog = true;
        },
        addBillRecieveRow() {
            this.fields.invoice_information.push({invoice: "", invoice_date: "",description:"",amount:""});
        },
        removeBillRecieveRow(index) {
            if (this.fields.invoice_information.length !== 1) {
                this.fields.invoice_information.splice(index, 1);
            }
        },

        setToDate() {
            if (this.inputField.from_date === "") {
                $.notify("From date is required", "error");
                this.inputField.to_date = null;
            } else if (this.inputField.from_date && this.inputField.to_date) {
                if (Date.parse(this.inputField.to_date) < Date.parse(this.inputField.from_date)) {
                    $.notify("To date must be greater than or equal from date", "error");
                } else {
                    let self = this;
                    var query = $.param(self.inputField);
                    self.enableExcel = true;
                    self.urldata = "/excelDownload?" + query;
                    self.urldata2 = "/pdfDownload?" + query;
                }
            }
        },
        closeButton() {
            this.commentBox = false;
            this.confirmButton = false;
            this.confirmDialog = false;
            this.expenseDialog = false;
            this.invoiceDialog = false;
            if(this.fields.invoice_information.length > 0)
            {
                const invoice_amount = this.fields.invoice_information.reduce((total,invoice) => parseFloat(total) + parseFloat(invoice.amount||0),0);
                if(parseFloat(invoice_amount) > 0)
                {
                    this.fields.amount = parseFloat(invoice_amount).toFixed(2);
                }
            }
            $("#billReceiveDialog").modal("show");
        },
        expenseCostChange() {
            axios.patch("/bill-receive/expenseCostChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                console.log(this.options.responseData[this.fieldsConfirm.id]);

                if (response.data.status == "success") {
                    this.options.responseData[this.fieldsConfirm.index].expense_head = response.data.value.expense_head;
                    this.options.responseData[this.fieldsConfirm.index].cost_center = response.data.value.cost_center;
                    $.notify("Successfully Done!", "success");
                } else {
                    this.options.responseData.splice(this.fieldsConfirm.index, 1);
                    $.notify("Something Wrong !", "error");
                }

                this.expenseDialog = false;

                this.fieldsConfirm = {
                    id: "",
                    receive_status: "",
                    status: "",
                    expense_head: "",
                    cost_center: "",
                };
            });
        },

        addBillReceive() {
            this.custom_supplier = false;
            this.btnLoader = false;
            this.fields = {
                id: "",
                bill_receive_type: "",
                transport_bill_type: "",
                department_id: "",
                iou_id: "",
                iou_adjust:1,
                invoice_no: "",
                bill_of_date: this.attributes.current_date,
                amount: "",
                remarks: "",
                exchange_rate:"",
                commercial_invoice: [],
                truck_no: "",
                supplier_id: "",
                coa_id: "",
                supplier_name:'',
                unit_id: "",
                currency: 2,
                truck: "",
                tt_rtgs:1,
                is_draft:2,
                invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                insurance_list:[],
            };
            this.truck_no = [];
            this.commercial_invoice = [];

            this.modalType = "Add";
            this.modalTitle = `Bill Receive`;
            this.supplierInvoice = true;
        },
        deletebillReceive(data, k) {
            this.dialogDelete = true;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.invoice = data.invoice;
            this.fieldsEdit.index = k;
        },
        confirmBillReceive(data, k) {
            this.btnDisable = false;
            this.btnLoader  = false;
            this.fieldsConfirm.id = data.id;
            // this.fieldsConfirm.receive_status = data.bill_receive_history.receive_status;
            this.fieldsConfirm.status = data.status;
            this.fieldsConfirm.merchandiser_id = '';
            this.fieldsConfirm.bill_receive_type = data.bill_receive_type;
            this.fieldsConfirm.index = k;
            this.confirmDialog = true;
        },
        deleteConfirm() {
            try {
                axios.delete("/bill-receive/" + this.fieldsEdit.id).then((response) => {
                    if (response.data.type === "success") {
                        var k = this.fieldsEdit.index;
                        this.options.responseData.splice(k, 1);
                        this.dialogDelete = false;
                        this.getDataLoad();
                    }

                    $.notify(response.data.message, response.data.type);
                });
            } catch (e) {
                console.log(e);
            }
        },

        statusChange() {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if([10].includes(parseInt(this.fieldsConfirm.bill_receive_type)))
            {
                if(!this.fieldsConfirm.merchandiser_id)
                {
                    flag = true;
                }
            }
            if(!flag)
            {
                this.btnDisable = true;
                this.btnLoader =true;
                axios.patch("/bill-receive/statusChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    this.btnDisable = false;
                    this.btnLoader  = false;
                    if(response.data.status === 'success')
                    {
                        // this.options.responseData[this.fieldsConfirm.index].bill_receive_history = response.data.value.bill_receive_history;
                        this.options.responseData[this.fieldsConfirm.index].status = response.data.value.status;
                        this.confirmDialog = false;
                    }
                    $.notify(response.data.message, response.data.status);
                });
            }else{
                $.notify('Please select merchandiser for approval', 'error');
            }

        },

        editbillReceive(data, k) {
            // console.log('editbillReceive : ', data)
            const edit_truck_no = [];
            const edit_commercial_invoice = [];

            if (Object.values(data.truck_no).length) {
                for (let i = 0; i < Object.values(data.truck_no).length; i++) {
                    edit_truck_no.push({text: data.truck_no[i].truck_no});
                }
            }

            this.fields.id = data.id;
            this.fields.invoice_no = data.invoice_no;
            this.fields.bill_of_date = data.bill_of_date;
            this.fields.bill_receive_type = parseInt(data.bill_receive_type);
            this.fields.transport_bill_type = parseInt(data.transport_bill_type);
            this.fields.department_id = data.department_id;
            this.fields.unit_id = parseInt(data.unit_id);
            // this.fields.coa_id = parseInt(data.coa_id);
            this.fields.amount = data.amount;
            this.fields.invoice_information = [];
            this.fields.insurance_list = [];
            this.fields.invoice_information = data.invoice.length > 0 ? data.invoice : [{invoice: "", invoice_date: "",description:"",amount:""}];
            this.truck_no = edit_truck_no;
            this.fields.remarks = data.remarks;
            this.fields.exchange_rate = data.exchange_rate;
            this.fields.supplier_name = data.supplier_name;
            this.fields.currency = parseInt(data.currency);
            this.fields.commercial_invoice = data.com_invoice.length > 0 ? data.com_invoice : [];
            this.fields.supplier_id = data.supplier_id ? parseInt(data.supplier_id) : '';
            this.fields.subject_id = data.subject_id;
            this.fields.iou_id = parseInt(data.iou_id);
            this.fields.iou_adjust = parseInt(data.iou_adjust);
            this.fields.bill_receive_file = data.bill_receive_file;
            this.fields.tt_rtgs = parseInt(data.tt_rtgs);
            this.fields.is_draft = parseInt(data.is_draft);
            this.fields.index = k;

            this.custom_supplier = this.fields.supplier_name ? true : false;
            this.btnLoader = false;
            if(parseInt(data.bill_receive_type) == 22){
                this.CNFChargeImport = true;
            }else if(parseInt(data.bill_receive_type) == 23){
                this.CNFChargeExport = true;
            }else if(parseInt(data.bill_receive_type) == 13){
                this.insurance = true;
                this.fields.insurance_company_id = data.subject_id ? parseInt(data.subject_id) : '';
                this.fetchInsuranceList();
                this.fields.insurance_list = data.insurance_list.length > 0 ? data.insurance_list.map(item => item.id.toString()) : [];
            }else{
                this.modalType = "Update";
                this.modalTitle = `Edit Bill`;
                this.supplierInvoice = true;
            }
        },

        getIOUList()
        {
            if(this.attributes.user_id)
            {
                this.iou_list = [];
                axios.get("/employee-iou-list/" + this.attributes.user_id).then((response) => {
                    this.iou_list = response.data;
                });
            }
        },

        viewbillReceive(data)
        {
            this.viewData = {...data,billData:{}};
            if(parseInt(data.bill_receive_type) == 22){

                 axios
                    .get("/commercial/import/cf_import_bill_show/" + data.subject_id)
                    .then((response) => {
                        this.viewData.billData = response.data.bill;
                        this.CNFChargeImportView = true;
                    });
            }else if(parseInt(data.bill_receive_type) == 23){
                axios
                    .get("/commercial/export/cf_export_bill_show/" + data.subject_id)
                    .then((response) => {
                        this.viewData.billData = response.data.bill;
                        this.CNFChargeExportView = true;
                    });

             }else if(parseInt(data.bill_receive_type) == 13){
                 this.insuranceView = true;
             }else{
                this.viewDialog = true;
             }
        },

        update() {
            this.fields.truck_no = this.truck_no;
            // this.fields.commercial_invoice = this.commercial_invoice;
            try {
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };

                let formData = new FormData();

                if (this.inputField.files) {
                    for (var i = 0; i < this.inputField.files.length; i++) {
                        let file = this.inputField.files[i];

                        formData.append("files[" + i + "]", file);
                    }
                }

                formData.append("fields", JSON.stringify(this.fields));
                formData.append("_method", "PATCH");
                formData.append("fields", JSON.stringify(this.fields));
                this.btnLoader = true;
                axios.post("/bill-receive/" + this.fields.id, formData, config).then((response) => {
                    this.btnLoader = false;
                    if (response.data.status === true) {
                        this.getDataLoad();
                        this.billReceiveDialog = false;
                        $(".close").click();
                    }
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            } catch (e) {
                console.log(e);
            }
        },
        save() {

            this.fields.truck_no = this.truck_no;
            const config = {
                headers: {
                    "content-type": "multipart/form-data",
                },
            };
            let formData = new FormData();
            if(this.inputField.files)
            {
                for (var i = 0; i < this.inputField.files.length; i++) {
                    let file = this.inputField.files[i];

                    formData.append("files[" + i + "]", file);
                }
            }


            formData.append("fields", JSON.stringify(this.fields));
            this.btnLoader = true;
            axios.post("bill-receive", formData, config).then((response) => {
                this.btnLoader = false;
                if (response.data.status === 'success') {
                    this.truck_no = [];
                    this.commercial_invoice = [];
                    this.fields = {};
                    this.inputField = {
                        files: [],
                    };
                    this.getDataLoad();
                    this.supplierInvoice = false;
                }

                $.notify(response.data.message, response.data.status);
            });
        },
        getTransportInfo() {
            axios.get(this.url + "/transport-info").then(res => {
                this.transportNameList = res.data
            }).catch((err) => {
                console.log(err)
            })

        },

        onInvoiceSearch(search, loading) {
            // Clear the previous timeout to avoid rapid firing
            clearTimeout(this.delayTimeout);
            this.commercial_invoice_list = [];
            // Set a new timeout to delay the search
            this.delayTimeout = setTimeout(() => {
                if (search.length) {
                    loading(true);
                    axios
                        .get(`/commercial-invoice-list?type=${parseInt(this.billTypeList.find(item => parseInt(item.id) === parseInt(this.fields.bill_receive_type)).section_type)}&search_text=${search}`)
                        .then((response) => {
                            this.commercial_invoice_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }
            }, 500); // Adjust the delay time (in milliseconds) as needed

        },
        setSelected()
        {
            const invoice = this.commercial_invoice_list.find((item) => item.invoice_no === this.source_id);
            if(invoice)
            {
                this.fields.commercial_invoice.push(invoice);
                this.source_id = '';
            }
            this.fields.unit_id = this.fields.commercial_invoice.length > 0 ? parseInt(this.fields.commercial_invoice[0].unit_id) : '';
        },
        // for Data Table
        onSearchLC(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/import/search-lc-list/${search}`)
                    .then((response) => {
                        this.lcList = response.data;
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

        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getDataLoad()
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
        set_search_bill_type(){
            this.insurance_search = false;
            this.options.filter.supplier_id =  '';
            if(this.options.filter.bill_type_id !== '1'){
               this.options.filter.transport_bill_type = '';
            }
            if(this.options.filter.bill_type_id == '13'){
                this.insurance_search = true;
            }
        },
        set_bill_type(){
            this.insurance = false;
            this.insuranceList = false;
            this.fields.supplier_id =  '';
            this.fields.supplier_name =  '';
            if(this.fields.bill_receive_type !== '1'){
               this.fields.transport_bill_type = '';
            }
            if(this.fields.bill_receive_type=='22'){
                $("#billReceiveDialog").modal("hide");
                this.CNFChargeImport = true;
            }
            if(this.fields.bill_receive_type=='23'){
                $("#billReceiveDialog").modal("hide");
                this.CNFChargeExport = true;
            }
            if(this.fields.bill_receive_type=='13'){
                this.insurance = true;
            }
        },
        fetchInsuranceList()
        {
            if(this.fields.insurance_company_id)
            {
                this.insuranceList = [];
                this.fields.insurance_list = [];
                axios.get(`bill-tracking-insurance-list?insurance_company_id=${this.fields.insurance_company_id}&bill_rcv_id=${this.fields.id}`)
                    .then((response) => {
                        this.insuranceList = response.data;
                        $("#billReceiveDialog").modal("hide");
                        this.insuranceListModal = true;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
            }
        },
        generateInvoiceNo()
        {
            const length = 10;
            const currentDate = new Date();
            const year = currentDate.getFullYear().toString().slice(-2);
            const month = (currentDate.getMonth() + 1).toString().padStart(2, '0');
            const date = currentDate.getDate().toString().padStart(2, '0');

            const characters = '0123456789';
            let result = year + month + date;

            for (let i = result.length; i < length; i++) {
                const randomIndex = Math.floor(Math.random() * characters.length);
                result += characters.charAt(randomIndex);
            }

            this.fields.invoice_no = result;
        },
        checkAllInsurance()
        {
            this.checkAll = !this.checkAll;
            this.fields.insurance_list  = this.checkAll ? this.insuranceListData.map(item => item.id) : [];
        },
        checkInsurance()
        {
            this.checkAll = this.fields.insurance_list.length === this.insuranceListData.length ? true : false;
        },
        confirmInsurance()
        {
            if(this.fields.insurance_list.length > 0)
            {
               this.fields.amount = this.insuranceList.reduce((total,item) => parseFloat(total) + (this.fields.insurance_list.includes(item.id) ? parseFloat(item.insurance_charge || 0) : 0),0);
               const mc_data = this.insuranceList.find(item => this.fields.insurance_list.includes(item.id));

               this.fields.unit_id = mc_data ? parseInt(mc_data.unit_id) : '';
               this.fields.invoice_no = mc_data ? mc_data.mc_prefix_code : '';
               this.fields.bill_of_date = mc_data ? mc_data.mc_date : '';
               this.supplierInvoice = true;
               if(this.fields.id){
                this.modalType = "Update";
                this.modalTitle = `Edit Bill`;
               }
               this.insuranceListModal = false;
            }else{
                $.notify('Please select at least one invoice','error');
            }

        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        calculateTotalAmount()
        {
            this.fields.amount =  0;
            const invoice_amount = this.fields.invoice_information.reduce((total,invoice) => parseFloat(total) + parseFloat(invoice.amount||0),0);
            if(parseFloat(invoice_amount) > 0)
            {
                this.fields.amount = parseFloat(invoice_amount).toFixed(2);
            }
        },
        addNewLine(invoices)
        {
            // Check if the invoices string contains 'MBL:' or 'HBL:'
            let containsMBLorHBL = invoices.includes('MBL:') || invoices.includes('HBL:');

            // Split the invoices string by ', '
            let parts = invoices.split(', ');

            // Define the threshold for new line insertion
            // let threshold = containsMBLorHBL ? 2 : 3;
            let threshold = 1;

            // Join the parts array, adding a newline after every threshold element
            let result = parts.reduce((acc, cur, index) => {
            // Add current part to the accumulator
            acc += cur.trim();

            // Add newline after every threshold element
            if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                acc += '<br>';
            } else {
                acc += ', ';
            }

            return acc;
            }, '');

            return result;
        }
    },
};
</script>
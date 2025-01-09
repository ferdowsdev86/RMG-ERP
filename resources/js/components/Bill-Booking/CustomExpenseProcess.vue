<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-2 pb-0">
                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                            <v-select v-model="options.filter.bill_type_id" :options="attributes.billType"
                                label="bill_type" :reduce="bill=>bill.id" :id="'bill_type_id'"></v-select>
                            <label :for="'bill_type_id'">Bill Type</label>
                        </div>
                    </div>
                    <div class="col-md-2 pb-0">
                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                            <v-select v-model="options.filter.unit_id" :options="attributes.units" @input="getCostCenter"
                                label="hr_unit_name" :reduce="unit=>unit.hr_unit_id" :id="'unit_id'"></v-select>
                            <label :for="'unit_id'">Unit</label>
                        </div>
                    </div>
                    <div class="col-md-2 pb-0">
                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                            <v-select v-model="options.filter.cost_center" :options="cost_centers"
                                label="name" :reduce="cost_centers=>cost_centers.id" :id="'cost_center_id'"></v-select>
                            <label :for="'cost_center_id'">Cost Center</label>
                        </div>
                    </div>
                    <div class="col-md-2 pb-0">
                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                            <v-select v-model="options.filter.department_id" :options="attributes.departments"
                                label="hr_department_name" :reduce="department=>department.hr_department_id"
                                :id="'department_id'"></v-select>
                            <label :for="'department_id'">Department</label>
                        </div>
                    </div>
                    <div class="col-md-2 pb-0 mb-0">
                        <div class="form-group m-0 has-float-label select-search-group" style="margin-bottom: 0px;">
                            <input class="form-control" id="invoice_no" type="text"
                                v-model.lazy="options.filter.invoice_no" />
                            <label for="invoice_no">Invoice No.</label>
                        </div>
                    </div>
                    <div class="col-md-2 pb-0 mb-0">
                        <div class="form-group m-0 has-float-label select-search-group" style="margin-bottom: 0px;">
                            <input class="form-control" type="date" v-model.lazy="options.filter.bill_of_date_from">
                            <label>Bill Date From</label>
                        </div>
                    </div>
                    <div class="col-md-2 pb-0 mb-0">
                        <div class="form-group m-0 has-float-label select-search-group" style="margin-bottom: 0px;">
                            <input class="form-control" type="date" v-model.lazy="options.filter.bill_of_date_to" />
                            <label>Bill Date To</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12 col-md-12">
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
                        <a :href="`${this.dataUrl}?${queryString}&excel=download`" target="_blank" class="btn btn-success btn-sm ml-2">
                            <i class="las la-file-excel"></i> Excel
                        </a>
                        <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                    </div>
                </div>

                <template> 
                    <div class="row mt-3">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                            <div class="table-container table-fixed-custom">
                                <table class="table table-bordered table-sm" id="app-table">
                                    <thead>
                                        <tr>
                                            <th class="text-center table-title"
                                                v-for="(column, index) in options.columns" :key="index">
                                                {{ column.title }}
                                                <template v-if="column.orderable">
                                                    <span class="pull-right cursor-pointer"
                                                        v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                        @click.prevent="orderable(column)">
                                                        &#8595;
                                                    </span>
                                                    <span class="pull-right cursor-pointer"
                                                        v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                        @click.prevent="orderable(column)">
                                                        &#8593;
                                                    </span>
                                                    <span class="pull-right cursor-pointer" v-else
                                                        @click.prevent="orderable(column)">
                                                        &#8593; &#8595;
                                                    </span>
                                                </template>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <loader v-if="options.loader" :columns="options.columns" />
                                        <tr v-else v-for="(row, row_index) in options.responseData"
                                            :key="row_index">
                                            <td :style="`text-align:${column.textAlign};width:${column.type == 'debit' || column.type == 'credit' ? '300px' : ''};white-space:${column.type === 'action' ? 'nowrap' : 'normal'}`"
                                                v-for="(column, column_index) in options.columns"
                                                :key="column_index">
                                                <template v-if="column.type === 'sl'">
                                                    {{ (parseInt(options.meta.from) + (parseInt(row_index)+1)) }}
                                                </template>

                                                <template v-if="column.type === 'cost_center'">
                                                    <v-select v-model="row.cost_center" :options="attributes.cost_centres[row.unit_id]"
                                                        label="label" :reduce="item => item.value"
                                                        :id="`cost_centre${row.cost_center}`" :disabled="!row.checked"></v-select>
                                                    
                                                    <!-- {{ row.items.length > 0 ? row.items[0].chart_of_account_id : '-' }} -->
                                                </template>

                                                <template v-if="column.type === 'debit'">
                                                    <v-select v-model="row.bill_receive_dr" :options="attributes.coas"
                                                        label="name" :reduce="coa=>coa.id"
                                                        :id="'coa_id'" :disabled="!row.checked"></v-select>
                                                     
                                                    <!-- {{ row.items.length > 0 ? row.items[0].chart_of_account_id : '-' }} -->
                                                </template>
                                                <template v-if="column.type === 'credit'">
                                                    [3020103] Trade Payables - Local
                                                    <!-- <v-select v-model="row.bill_receive_cr" :options="attributes.liablities_coas"
                                                        label="name" :reduce="coa2=>coa2.id"
                                                        :id="'coa_id_cr'"></v-select> -->
                                                </template>

                                                <template v-if="column.type === 'checkbox'">
                                                    <input type="checkbox" v-model="row.checked">
                                                </template>

                                                <template v-else-if="column.type === 'text'">
                                                    <template v-if="column.key === 'unit'">
                                                        <span :title="row.unit.hr_unit_name">{{ row.unit.hr_unit_short_name }}</span>
                                                    </template>
                                                    <template v-else-if="column.key === 'department'">
                                                        {{ row.department.hr_department_name }}
                                                    </template>
                                                    
                                                    <!-- <template v-else-if="column.key === 'cost_center'">
                                                        [{{ row.costcenter.code }}] {{ row.costcenter.name }}
                                                    </template> -->
                                                    <template v-else-if="column.key === 'bill_type'">
                                                        {{ row.bill.bill_type + (row.tr_bill_type !== null ? ' ('+row.tr_bill_type?.name+')' : '') }}
                                                    </template>
                                                    <template v-else-if="column.key === 'invoice_no'">
                                                        {{ row.invoice_no }}
                                                    </template>
                                                    <template v-else-if="column.key === 'amount'">
                                                        <span style="float: left;">{{row.currency.currency_symbol}}</span>
                                                        <span style="float: right;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.amount)}}</span>
                                                    </template>
                                                    <template v-else-if="column.key === 'supplier'">
                                                        <span v-if="row.bill.bill_type == 'Transport'">
                                                            {{ row.supplier ? row.supplier.vehicle_no : '' }}
                                                        </span>
                                                        <span v-else-if="row.bill.bill_type == 'Service & Support'">
                                                            {{ row.supplier ? row.supplier.name : '' }}
                                                        </span>
                                                        
                                                        <!-- <template v-if="row.supplier_id">
                                                            <span v-if="(row.supplier.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ row.supplier?.ship_company_name }}</span>
                                                        </template> -->
                                                        <!-- { "id": 104, "ship_company_name": "FREIGHT OPTIONS LIMITED", "short_name": "FOL", "created_by": "273", "created_at": "2023-10-07T09:04:34.000000Z", "updated_at": "2024-01-02T18:38:00.000000Z", "status": "1", "updated_by": null, "license_no": null, "payable_account_id": "181", "address": null } -->
                                                        <!-- <template v-if="row.supplier_id">
                                                            <span v-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ row.supplier?.sup_name }}</span>
                                                            <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ row.supplier?.name  }}</span>
                                                            <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ row.supplier?.vehicle_no  }}</span>
                                                            <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ row.supplier?.ship_company_name }}</span>
                                                            <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ row.supplier?.name }}</span>
                                                            <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ row.supplier?.company_name }}</span>
                                                            <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ row.supplier?.agent_name }}</span>
                                                            <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Suppliers'">{{ row.supplier?.name }}</span>
                                                            <span v-else>{{ row.supplier_name }}</span>
                                                        </template> -->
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

                                    <template
                                        v-for="(pagination, pagination_index) in options.links.pagination_links">
                                        <li class="page-item"
                                            :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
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

                    <div class="row mt-3 text-right">
                        <div class="col-lg-9"></div>
                        <div class="col-lg-2">
                            <input class="form-control" type="date" v-model="fields.journal_date">
                        </div>
                        <div class="col-lg-1 col-md-12 col-sm-12 text-right">
                            <button  type="button" class="btn btn-primary"
                                @click="saveData" :disabled="btnDisable">
                                <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                                <i v-else class="las la-check"></i>Submit
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "CustomExpenseProcess",
    components: {

    },
    data() {
        return {
            dataModal: false,
            btnLoader: false,
            btnDisable: false,
            modalLoader: true,
            url: window.location.origin,
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/accounting/get-custom-expense-datatable",
            fields: {
                id: [],
                bill_receive_dr: [],
                bill_receive_cr: [],
                journal_date: null
            },
            cost_centers: [],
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
                        title: "Unit",
                        type: "text",
                        key: "unit",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Department",
                        type: "text",
                        key: "department",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "Cost Center",
                        type: "cost_center",
                        key: "actions",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "Bill Type",
                        type: "text",
                        key: "bill_type",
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
                        title: 'Supplier',
                        type: 'text',
                        key: 'supplier',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: "Amount",
                        type: "text",
                        key: "amount",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Bill Date",
                        type: "text",
                        key: "bill_of_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Entry Date",
                        type: "text",
                        key: "entry_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Debit Ledger",
                        type: "debit",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Credit Ledger",
                        type: "credit",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        textAlign:'left'
                    },
                    {
                        title: "Action",
                        type: "checkbox",
                        key: "checkbox",
                        isVisible: true,
                        orderable: false,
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
                    bill_type_id:'',
                    unit_id:'',
                    department_id:'',
                    user_id:'',
                    from_date:'',
                    to_date:'',
                    invoice_no:'',
                    min_amount:'',
                    max_amount:'',
                    amount:'',
                    causer_id:'',
                    transport_bill_type:'',
                    insurance_company_id:'',
                    vehicle_id:'',
                    tr_supplier_id:'',
                    other_supplier_id:'',
                    supplier_index:'',
                    bill_of_date_from:'',
                    bill_of_date_to:'',
                    cost_center:''
                },
            },
        }
    },
    props: ["attributes"],
    created() {
        this.fields.journal_date = this.currentDate();
    },
    mounted() {
        this.getListData();
    },
    computed:{
        queryString() {
            // Merge the request and filter options
            const params = new URLSearchParams({
            ...this.options.request,
            ...this.options.filter
            });

            return params.toString(); // Generate query string
        }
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
        "options.filter.bill_type_id": function () {
            this.getListData();
        },
        "options.filter.transport_bill_type": function () {
            this.getListData();
        },
        "options.filter.vehicle_id": function () {
            this.getListData();
        },
        "options.filter.tr_supplier_id": function () {
            this.getListData();
        },
        "options.filter.insurance_company_id": function () {
            this.getListData();
        },
        "options.filter.supplier_index": function () {
            this.options.filter.other_supplier_id = this.supplier_list.find(item => parseInt(item.id) === this.options.filter.supplier_index)?.sup_group;
            if(this.options.filter.other_supplier_id)
            {
                this.getListData();
            }
        },
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.department_id": function () {
            this.getListData();
        },
        "options.filter.user_id": function () {
            this.getListData();
        },
        "options.filter.causer_id": function () {
            this.getListData();
        },
        "options.filter.cost_center": function () {
            this.getListData();
        },
        "options.filter.invoice_no": function () {
            this.getListData();
        },
        "options.filter.amount": function (value) {
            if(value){
                this.options.filter.amount = parseFloat(String(value).replace(/,/g, ""));
            }
            this.getListData();
        },
        "options.filter.bill_of_date_from": function () {
            if (this.options.filter.bill_of_date_from && this.options.filter.bill_of_date_to) {
                if (Date.parse(this.options.filter.bill_of_date_from) > Date.parse(this.options.filter.bill_of_date_to)) {
                    $.notify("The to date must be greater than or equal from date", "error");
                    this.options.filter.bill_of_date_to = this.options.filter.bill_of_date_from;
                } else {
                    this.getListData();
                }
            }
        },
        "options.filter.bill_of_date_to": function () {
            if (this.options.filter.bill_of_date_from && this.options.filter.bill_of_date_to) {
                if (Date.parse(this.options.filter.bill_of_date_from) > Date.parse(this.options.filter.bill_of_date_to)) {
                    $.notify("The to date must be greater than or equal from date", "error");
                    this.options.filter.bill_of_date_to = this.options.filter.bill_of_date_from;
                } else {
                    this.getListData();
                }
            }
        },
        "options.filter.from_audit_date": function () {
            if (this.options.filter.from_audit_date && this.options.filter.to_audit_date) {
                if (Date.parse(this.options.filter.from_audit_date) > Date.parse(this.options.filter.to_audit_date)) {
                    $.notify("The to audit date must be greater than or equal from audit date", "error");
                    this.options.filter.to_audit_date = this.options.filter.from_audit_date;
                } else {
                    this.getListData();
                }
            }
        },
        "options.filter.to_audit_date": function () {
            if (this.options.filter.from_audit_date && this.options.filter.to_audit_date) {
                if (Date.parse(this.options.filter.from_audit_date) > Date.parse(this.options.filter.to_audit_date)) {
                    $.notify("The to audit date must be greater than or equal from audit date", "error");
                    this.options.filter.to_audit_date = this.options.filter.from_audit_date;
                } else {
                    this.getListData();
                }
            }
        },
        "options.filter.min_amount": function () {
            if (parseFloat(this.options.filter.min_amount) >= 0 &&  parseFloat(this.options.filter.max_amount) >= 0) {
                if (parseFloat(this.options.filter.min_amount) <= parseFloat(this.options.filter.max_amount)) {
                    this.getListData();
                } else {
                    $.notify("The minimum amount must be lower than or equal to maximum amount", "error");
                }
            }
        },
        "options.filter.max_amount": function () {
            if (parseFloat(this.options.filter.min_amount) >= 0 &&  parseFloat(this.options.filter.max_amount) >= 0) {
                if (parseFloat(this.options.filter.min_amount) <= parseFloat(this.options.filter.max_amount)) {
                    this.getListData();
                } else {
                    $.notify("The minimum amount must be lower than or equal to maximum amount", "error");
                }
            }
        },
    },
    methods: {
        async saveData(){
            if(this.btnDisable){
                return;
            }
            this.btnDisable = true;
            this.btnLoader =true;
            let data = {
                data: this.options.responseData,
                journal_date: this.fields.journal_date
            }
            axios.post("/accounting/custom-expense-process", data).then((response) => {
                console.log(response);
                this.btnDisable = false;
                this.btnLoader  = false;
                $.notify(response.data.msg, response.data.type);
                if(response.data.type == 'success') {
                    this.getListData();
                }
            });
        },
        async getCostCenter(){
            this.cost_centers = [];
            this.options.filter.cost_center = "";
            if(this.options.filter.unit_id){
                await axios.get('/get-cost-centers/'+this.options.filter.unit_id)
                .then((rsp) => {
                    console.log(rsp);
                    this.cost_centers = rsp.data.cost_center;
                })
                .catch((error) => {
                    console.log(error);
                });
            }
        },
        async getListData(url, type = 'web') {
            if (type == 'web') {
                this.options.loader = true;
                this.options.responseData = [];
                this.options.meta = {};
                this.options.links = {};
            }
            this.options.request.type = type;
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                .then((res) => {
                    this.options.responseData = res.data.data;
                    console.log(this.options.responseData);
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
        numberFormat(value,decimal){
            return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: decimal }).format(value);
        },
        dateFormat(date){
            return date ? moment(date).format('DD-MMM-YY') : null;
        },
        currentDate() {
            const currentD = new Date();
            const day = String(currentD.getDate()).padStart(2, '0');
            const month = String(currentD.getMonth() + 1).padStart(2, '0');
            const year = currentD.getFullYear();
            return `${year}-${month}-${day}`;
        },
    }    
}
</script>

<style scoped>
    .table-fixed-custom{
        height: calc(100vh - 320px);
        overflow: auto;
    }
    .table-sm thead tr th{
        position: sticky;
        top: -1px;
        background: #fff;
        z-index: 2;
    }
</style>
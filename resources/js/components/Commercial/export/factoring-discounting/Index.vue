<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-8">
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

                            <div class="col-sm-12 col-md-4 text-right">
                                <button class="btn btn-outline-primary btn-sm" @click="saveType('0')" :disabled="btnDisable" v-if="invoice_ids.length"><i class="fa" :class="btnLoader && fields.type === '0' ? 'fa-spinner fa-spin' : ''"></i> Default <span class="badge badge-primary">{{ invoice_ids.length }}</span></button>
                                <button class="btn btn-outline-success btn-sm mx-3" @click="saveType(1)" :disabled="btnDisable" v-if="invoice_ids.length"><i class="fa" :class="btnLoader && fields.type === 1 ? 'fa-spinner fa-spin' : ''"></i> Factoring <span class="badge badge-success">{{ invoice_ids.length }}</span></button>
                                <button class="btn btn-outline-warning btn-sm" @click="saveType(2)" :disabled="btnDisable" v-if="invoice_ids.length"><i class="fa" :class="btnLoader && fields.type === 2 ? 'fa-spinner fa-spin' : ''"></i> Discounting <span class="badge badge-warning">{{ invoice_ids.length }}</span></button>
                            </div>
                        </div>
                        <br/>
                        <template>
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="table-container">
                                        <table class="table table-bordered table-sm" id="app-table">
                                            <thead>
                                                <tr>
                                                    <th v-if="attributes.permission" class="text-center">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                            <label class="custom-control-label" for="select_all"></label>
                                                        </div>
                                                    </th>
                                                    <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                        <template v-if="index == 1">
                                                            <v-select v-model="options.filter.unit_id"
                                                                :options="Object.values(attributes.units)"
                                                                label="hr_unit_short_name"
                                                                :reduce="(u) => u.hr_unit_id" id="hr_unit_short_name"
                                                                placeholder="Unit"
                                                                style="font-weight: normal;color: #758489;width: 130px;height: 39px;padding: 0;">
                                                            </v-select>
                                                        </template>
                                                        <template v-else-if="index == 2">
                                                            <v-select v-model="options.filter.buyer_id"
                                                                :options="Object.values(attributes.buyers)"
                                                                label="b_name"
                                                                :reduce="(b) => b.b_id" id="buyer_id"
                                                                placeholder="Buyer"
                                                                style="font-weight: normal;color: #758489;width: 130px;height: 39px;padding: 0;">
                                                            </v-select>
                                                        </template>
                                                        <template v-else-if="index == 3">
                                                            <v-select v-model="options.filter.bank_id"
                                                                :options="Object.values(attributes.banks)"
                                                                label="short_code"
                                                                :reduce="(b) => b.id" id="bank_id"
                                                                placeholder="Bank"
                                                                style="font-weight: normal;width: 130px;color: #758489;height: 39px;padding: 0;">
                                                            </v-select>
                                                        </template>
                                                        <template v-else-if="index == 4">
                                                            <input type="text" id="file_no" v-model="options.filter.file_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width: 100px;" />
                                                        </template>
                                                        <template v-else-if="index == 5">
                                                            <input type="text" id="invoice_no" v-model="options.filter.invoice_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 8">
                                                            <input type="text" id="cnt_name" v-model="options.filter.bank_bill_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 9">
                                                            <v-select v-model="options.filter.cnt_id"
                                                                :options="Object.values(attributes.countries)"
                                                                label="cnt_name"
                                                                :reduce="(b) => b.cnt_id" id="cnt_id"
                                                                placeholder="Country"
                                                                style="font-weight: normal;width: 150px;color: #758489;height: 39px;padding: 0;">
                                                            </v-select>
                                                        </template>
                                                        <template v-else-if="index == 10">
                                                            <div class="btn-group column-hide-show" role="group">
                                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                                </a>
                                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                    <div class="dropdown-item">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <label for="from_exfty_date" class="text-dark" style="font-weight: bold;">From:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="from_exfty_date" name="from" v-model="options.filter.from_exfty_date">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row my-2">
                                                                            <div class="col-md-3">
                                                                                <label for="to_exfty_date" class="text-dark" style="font-weight: bold;">To:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="to_exfty_date" name="to" v-model="options.filter.to_exfty_date">
                                                                            </div>
                                                                        </div>
                                                                        <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                                        <button class="btn btn-sm btn-primary float-right" type="button" @click="getListData()">Submit</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template v-else-if="index == 11">
                                                            <div class="btn-group column-hide-show" role="group">
                                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                                </a>
                                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                    <div class="dropdown-item">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <label for="from_vessel_sail_date" class="text-dark" style="font-weight: bold;">From:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="from_vessel_sail_date" name="from" v-model="options.filter.from_vessel_sail_date">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row my-2">
                                                                            <div class="col-md-3">
                                                                                <label for="to_vessel_sail_date" class="text-dark" style="font-weight: bold;">To:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="to_vessel_sail_date" name="to" v-model="options.filter.to_vessel_sail_date">
                                                                            </div>
                                                                        </div>
                                                                        <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                                        <button class="btn btn-sm btn-primary float-right" type="button" @click="getListData()">Submit</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template v-else-if="index == 13">
                                                            <input type="text" id="bl_no" v-model="options.filter.bl_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 14">
                                                            <div class="btn-group column-hide-show" role="group">
                                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                                </a>
                                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                    <div class="dropdown-item">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <label for="from_bl_date" class="text-dark" style="font-weight: bold;">From:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="from_bl_date" name="from" v-model="options.filter.from_bl_date">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row my-2">
                                                                            <div class="col-md-3">
                                                                                <label for="to_bl_date" class="text-dark" style="font-weight: bold;">To:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="to_bl_date" name="to" v-model="options.filter.to_bl_date">
                                                                            </div>
                                                                        </div>
                                                                        <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                                        <button class="btn btn-sm btn-primary float-right" type="button" @click="getListData()">Submit</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template v-else-if="index == 15">
                                                            <div class="btn-group column-hide-show" role="group">
                                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                                </a>
                                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                    <div class="dropdown-item">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <label for="from_ps_date" class="text-dark" style="font-weight: bold;">From:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="from_ps_date" name="from" v-model="options.filter.from_ps_date">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row my-2">
                                                                            <div class="col-md-3">
                                                                                <label for="to_ps_date" class="text-dark" style="font-weight: bold;">To:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="to_ps_date" name="to" v-model="options.filter.to_ps_date">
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
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td v-if="attributes.permission" :key="row_index+'_checkbox'" class="text-center">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" :id="`select_all_${row.id}`" @change="select_single_item()" v-model="invoice_ids" :value="row.id">
                                                            <label class="custom-control-label" :for="`select_all_${row.id}`"></label>
                                                        </div>
                                                    </td>
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key == 'unit'">
                                                                {{ attributes.units[row.unit_id]?.hr_unit_short_name }}
                                                            </template>
                                                            <template v-else-if="column.key == 'buyer'">
                                                                {{ attributes.buyers[row.buyer_id]?.b_name }}
                                                            </template>
                                                            <template v-else-if="column.key == 'bank'">
                                                                {{ attributes.banks[row.bank_id]?.short_code }}
                                                            </template>
                                                            <template v-else-if="column.key == 'file'">
                                                                {{ row.file_no }}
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
            </div>
        </div>

    </div><!-- /.page-content -->
</template>

<script>
import moment from 'moment';
export default {
    name: "TTPayment",
    data() {
        return {
            btnLoader:false,
            dialog: false,
            viewModal: false,
            modalType:'Add',
            modalTitle:'',
            total_pi_qty:0,
            total_pi_value:0,
            fields:{},
            lc_list:[],
            viewData:[],
            editIndex:'',

            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/export/factoring-discounting-list",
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
                        title: "Buyer",
                        type: "text",
                        key: "buyer",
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
                        title: "File No.",
                        type: "text",
                        key: "file",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Invoice No",
                        type: "text",
                        key: "invoice_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Quantity",
                        type: "text",
                        key: "total_invoice_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Value",
                        type: "text",
                        key: "total_invoice_value",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Bank Bill No",
                        type: "text",
                        key: "bank_bill_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Country",
                        type: "text",
                        key: "cnt_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Ex-Factory Date",
                        type: "text",
                        key: "ex_factory_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Vessel Sail Date",
                        type: "text",
                        key: "vessel_sail",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Ageing",
                        type: "text",
                        key: "total_days",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "BL No.",
                        type: "text",
                        key: "bl_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "BL Date",
                        type: "text",
                        key: "bl_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Payment Submission Date",
                        type: "text",
                        key: "payment_inv_sd_date",
                        isVisible: true,
                        orderable: true,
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
                filter: {
                    unit_id:'',
                    file_no:'',
                    bank_id:'',
                    buyer_id:'',
                    invoice_no:'',
                    from_exfty_date:'',
                    to_exfty_date:'',
                    bl_no:'',
                    from_bl_date:'',
                    to_bl_date:'',
                    from_ps_date:'',
                    to_ps_date:'',
                    bank_bill_no:'',
                    cnt_id:'',
                    from_vessel_sail_date:'',
                    to_vessel_sail_date:''
                },
            },
            invoice_ids:[],
            selectAll:false,
            type:null,
            btnDisable:false,
            btnLoader:false
        };
    },
    props: ['attributes'],
    mounted() {
        this.getListData();

    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.bank_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
        "options.filter.file_no": function () {
            this.getListData();
        },
        "options.filter.invoice_no": function () {
            this.getListData();
        },
        "options.filter.bl_no": function () {
            this.getListData();
        },
        "options.filter.bank_bill_no": function () {
            this.getListData();
        },
        "options.filter.cnt_id": function () {
            this.getListData();
        },
    },

    methods: {
        select_all()
        {
            this.selectAll = !this.selectAll;
            this.invoice_ids = [];
            if(this.selectAll && this.options.responseData.length > 0)
            {
                this.invoice_ids = this.options.responseData.map(inv => inv.id);
            }
        },
        select_single_item()
        {
            this.selectAll = this.invoice_ids.length === this.options.responseData.length ? true : false;
        },
        saveType(type)
        {
            if(this.btndisable)
            {
                return;
            }

            if (confirm(`are you sure to change the type ${type === 1 ? 'factoring' : 'discounting'} for all the selected invoices?`))
            {
                this.type = type;
                this.btndisable = this.btnLoader = true;
                axios.post("/commercial/export/factoring-discounting-update",{invoice_ids:this.invoice_ids,type:type})
                    .then((res) => {
                        this.btndisable = this.btnLoader = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.getListData();
                            this.invoice_ids = [];
                            this.type = null;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                    });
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
                    this.options.filter[keyIndex] = "";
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
        numberFormat(value,decimal)
        {
            return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: decimal }).format(value);
        },
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YY') : null;
        }

    }
};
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
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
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
</style>

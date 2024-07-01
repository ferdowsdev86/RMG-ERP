<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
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

                        <div class="col-sm-12 col-md-6"
                            style="display: flex;justify-content: end;align-items: baseline;">
                            <div class="form-group mr-3">

                                <button class="btn btn-primary btn-sm" @click="addNewContract">
                                    <i class="las la-plus-circle"></i> Add New
                                </button>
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
                                                <th class="text-center table-title"
                                                    v-for="(column, index) in options.columns" v-if="column.isVisible"
                                                    :key="index">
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
                                                <td :style="`text-align:${column.textAlign}`"
                                                    v-for="(column, column_index) in options.columns"
                                                    :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(row_index) + parseInt(1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'unit_name'">
                                                            {{ row.unit_id ? attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(row.unit_id)).hr_unit_short_name : null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'sup_name'">
                                                            {{ row.supplier_id ? Object.values(attributes.suppliers).find(sup => parseInt(sup.sup_id) === parseInt(row.supplier_id)).sup_name : null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'total_qty'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.total_qty) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'total_value'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.total_value) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'type'">
                                                            <span v-if="parseInt(row.status) === 1"  class="badge badge-primary">Official</span>
                                                            <span v-else class="badge badge-warning">Unofficial</span>
                                                        </template>
                                                        <template v-else-if="column.key === 'status'">
                                                            <span v-if="parseInt(row.status) === 1"  class="badge badge-danger">Closed</span>
                                                            <span v-else class="badge badge-success">Open</span>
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
                                                        <div class="btn-group">
                                                            <a type="button" data-toggle="dropdown" aria-haspopup="true"
                                                                aria-expanded="true" title="Action"
                                                                @click.prevent="closeAction">
                                                                <i class="las la-cog icon-action action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-button-menu">
                                                                <a v-if="parseInt(row.status) === 1" type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="editItem(row,options.responseData.indexOf(row))"><i
                                                                        class="ace-icon fa fa-edit text-primary bigger-120"></i>
                                                                    <span class="text-black">Edit</span>
                                                                </a>
                                                                <a type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewItem(row)"><i
                                                                        class="ace-icon fa fa-eye text-warning bigger-120"></i>
                                                                    <span class="text-black">View</span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <!-- </center> -->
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

                                        <template v-for="(pagination, pagination_index) in options.links.pagination_links">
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

                    </template>
                </div>
            </div>
        </div>




        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white text-left">
                        <div class="col-md-5 d-flex">
                            <a class="view prev_btn-job text-white" @click="dialog = false" title="Hide Modal">
                                <i class="las la-chevron-right text-white" style="border: 1px solid #ffffff;"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize text-white"
                                id="modal-title-right">{{ modalTitle }}</h5>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid pt-3" style="padding-bottom: 100px;">
                            <div class="row"  style="display: grid; grid-template-columns: repeat(6, 1fr);">
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.unit_id" :disabled="fields.id ? true : false"
                                            :options="Object.values(attributes.units)" label="hr_unit_name"
                                            :reduce="(unit) => unit.hr_unit_id" id="unit_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="unit_id">Unit</label>
                                        <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.contract_no"  :disabled="fields.id ? true : false" class="form-control" id="reference_code">
                                        <label for="reference_code">Contract No</label>
                                        <small v-if="errors.contract_no" class="text-danger">{{ errors.contract_no[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.type"
                                            :options="type"
                                            label="key" :reduce="(t) => t.value" id="type"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="type">Type</label>
                                        <small v-if="errors.type" class="text-danger">{{ errors.type[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3" v-if="fields.type && fields.type === 2">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.line_ids" multiple :options="Object.values(attributes.unit_wise_lines.filter(item => parseInt(item.hr_line_unit_id) === parseInt(fields.unit_id)))"
                                            label="hr_line_name" :reduce="(line) => line.hr_line_id" id="line_ids"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="line_ids">Lines</label>
                                        <small v-if="errors.line_ids" class="text-danger">{{ errors.line_ids[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3" v-if="fields.type && fields.type === 1">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.supplier_id"
                                            :options="Object.values(attributes.suppliers)"
                                            label="sup_name" :reduce="(sup) => sup.sup_id" id="supplier_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="supplier_id">Suppliers</label>
                                        <small v-if="errors.supplier_id" class="text-danger">{{ errors.supplier_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.contract_date"  :disabled="fields.id ? true : false" class="form-control"
                                             id="contract_date">
                                        <label for="contract_date">Contract Date</label>
                                        <small v-if="errors.contract_date"
                                            class="text-danger">{{ errors.contract_date[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.expiry_date"  :disabled="fields.id ? true : false" class="form-control" id="expiry_date">
                                        <label for="expiry_date">Expiry Date</label>
                                        <small v-if="errors.expiry_date"
                                            class="text-danger">{{ errors.expiry_date[0] }}</small>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="order_id" :filterable="true" :options="orderData" @input="selectOrder" label="order_code" :reduce="(order) =>order.order_id" id="order_id" @search="onOrderSearch" placeholder="Search order No. ...">
                                            <template slot="no-options">
                                                Type to search Order No. ...
                                            </template>
                                        </v-select>
                                        <label for="remarks">Order</label>
                                    </div>
                                </div>

                                <div class="col-md-12 table-responsive" style="max-height: calc(100vh - 250px);">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="bg-primary sticky-head">
                                                <th class="text-center">SL</th>
                                                <th class="text-center">Buyer</th>
                                                <th class="text-center">Style</th>
                                                <th class="text-center">Order</th>
                                                <th class="text-center">Delivery Date</th>
                                                <th class="text-center">Quantity</th>
                                                <th class="text-center">CM</th>
                                                <th class="text-center">Value</th>
                                                <th class="text-center"><button class="btn btn-danger btn-sm" @click="removeAllOrder()"><i class="fa fa-trash"></i></button></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="fields.order_list.length > 0">
                                                <tr v-for="(data,i) in fields.order_list" :key="i">

                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">{{ data.b_shortname }}</td>
                                                    <td class="text-center">{{ data.stl_no }}</td>
                                                    <td class="text-center">{{ data.order_code }}</td>
                                                    <td class="text-center" style="white-space: nowrap;">{{ dateFormat(data.order_delivery_date) }}</td>
                                                    <td class="text-center">{{ data.order_qty }}
                                                        <!-- <input type="text" class="form-control" v-model="data.order_qty" :id="`order_qty_${i}`" style="width:120px;text-align: center;"> -->
                                                    </td>
                                                    <td class="text-center">{{ data.order_cm }}</td>
                                                    <td class="text-right">
                                                        {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.value) }}
                                                    </td>
                                                    <td class="text-center"><button class="btn btn-danger btn-sm" @click="removeOrder(data,i)"><i class="fa fa-trash"></i></button></td>
                                                </tr>
                                                <tr class="sticky-footer">
                                                    <td colspan="5" class="text-right"><b>Total</b></td>
                                                    <td class="text-center"><b>{{ new Intl.NumberFormat('en-IN').format(fields.total_qty) }}</b></td>
                                                    <td class="text-center"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 4 }).format(fields.total_cm) }}</b></td>
                                                    <td class="text-right"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(fields.total_value) }}</b></td>
                                                    <td></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="dialog = false"><i class="las la-times"></i> Close</button>
                        <button type="button" class="btn btn-sm btn-primary" @click="fields.id ? update() : save()" :disabled="btnDisable"><i
                                v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i>
                            {{fields.id ? 'Update' : 'Save'}}</button>
                    </div>
                </div>
            </div>
        </div>
        <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import ViewModal from './ViewModal.vue';
export default {
    name:'SubContract',
    components:{
        ViewModal
    },
    data() {
        return {
            loader:false,
            btnLoader:false,
            btnDisable:false,
            dialog: false,
            viewModal: false,
            paymentModal: false,
            newInterestModal: false,
            orderData:[],
            order_id:'',
            modalType:'Add',
            modalTitle:'',
            fields:{},
            viewData:{},
            errors:{},
            type:[{key:'Official',value:1},{key:'Unofficial',value:2}],
            editIndex:'',
            total_principle_amount:'',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/merch/sub-contract-data",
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
                        key: 'unit_name',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Contract No",
                        type: "text",
                        key: 'contract_no',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },

                    {
                        title: "Type",
                        type: "text",
                        key: 'type',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Supplier",
                        type: "text",
                        key: 'sup_name',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Contract Date",
                        type: "text",
                        key: "contract_date",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Expiry Date",
                        type: "text",
                        key: "expiry_date",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Total Qty",
                        type: "text",
                        key: "total_qty",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Total Value",
                        type: "text",
                        key: "total_value",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Status",
                        type: "text",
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
        removeAllOrder()
        {
            if(confirm('Are sure to remove all orders?'))
            {
                this.fields.order_list = [];
                this.calculateTotal();
            }
        },
        removeOrder(data,index)
        {
            if(confirm(`Are sure to remove order ${data.order_code}?`))
            {
                this.fields.order_list.splice(index,1);
                this.calculateTotal();
            }
        },
        resetForm()
        {
            this.orderData = [];
            this.order_id = '';
            this.fields = {
                id:'',
                unit_id: '',
                contract_no: '',
                contract_date: '',
                expiry_date: '',
                type:'',
                supplier_id:'',
                lines:[],
                total_qty:'',
                total_cm:'',
                total_value:'',
                order_list:[]
            };
        },
        selectOrder()
        {
            if(this.order_id && this.orderData.length > 0)
            {
                const order = this.orderData.find((order) => parseInt(order.order_id) === parseInt(this.order_id));
                if(!this.fields.order_list.some(ord => parseInt(ord.order_id) === parseInt(order.order_id)))
                {
                    this.fields.order_list.push(order);
                    this.order_id = '';
                }else{
                    $.notify('This order already added in list','error');
                }
                this.calculateTotal();
            }
        },
        calculateTotal()
        {
            this.fields.total_qty = this.fields.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.order_qty||0),0);
            this.fields.total_cm = this.fields.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.order_cm||0),0);
            this.fields.total_value = this.fields.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.value||0),0);
        },
        addNewContract()
        {
            this.resetForm();
            this.btnLoader=false;
            this.btnDisable=false;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Add New Sub Contract';
        },
        async save()
        {
            if(this.btnDisable)
            {
                return;
            }

                this.errors = {};
                this.btnDisable = true;
                this.btnLoader = true;

                await axios.post('/merch/sub-contract',this.fields)
                .then(res => {
                    this.btnLoader = false;
                    this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.resetForm();
                        this.dialog = false;
                    }else{
                        this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                    }
                })
                .catch(err=>{
                    console.log(err);
                });


        },

        editItem(data,index)
        {
            this.orderData = [];
            this.btnLoader=false;
            this.btnDisable=false;
            this.editIndex = index;
            this.fields = {...data};
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Sub Contract ${data.contract_no} Edit`;
        },

        async update()
        {
            if(this.btnDisable)
            {
                return;
            }
            this.errors = {};
            this.btnDisable = true;
            this.btnLoader = true;

            await axios.patch(`/merch/sub-contract/${this.fields.id}`,this.fields)
            .then(res => {
                this.btnLoader = false;
                this.btnDisable = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {
                    this.getListData();
                    this.resetForm();
                    this.dialog = false;
                }else{
                    this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                }
            })
            .catch(err=>{
                console.log(err);
            });
        },

        viewItem(data){
            this.viewData = {...data};
            this.viewModal = true;
        },

        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },

        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/merch/sub-contract-order-list?search_text=${search}`)
                        .then((response) => {
                            this.orderData = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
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

#right_modal_item .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
#right_modal_item .modal-header {
    display: flex;
    align-items: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
#right_modal_item .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
#right_modal_item .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
#app-table th,#app-table td{white-space: nowrap !important;}
</style>

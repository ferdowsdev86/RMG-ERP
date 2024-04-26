<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addBillType"><i class="las la-plus-circle"></i> Add New</button>
                </div>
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
                                    <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
                                </div>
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
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'cost_center'">
                                                                {{ row.costcenter?.hr_department_name }}
                                                            </template>
                                                            <template v-else-if="column.key === 'department'">
                                                                {{ row.many_departments.length > 0 ? (row.many_departments.map(item => item.department.hr_department_name)).join(', ') : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'payable_account'">
                                                                {{ row.hasOwnProperty('acc_head') ?  row.acc_head?.name+'['+row.acc_head?.code+']' : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'section_type'">
                                                                {{ row.section_type ?  section_type.find(item => parseInt(item.value) === parseInt(row.section_type))?.key : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'supplier_type'">
                                                                {{ row.supplier_type ?  supplier_type.find(item => parseInt(item.value) === parseInt(row.supplier_type))?.key : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'grir_status'">
                                                                {{ row.grir_status ?  grir_status.find(item => parseInt(item.value) === parseInt(row.grir_status))?.key : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'tt_rtgs'">
                                                                {{ row.tt_rtgs ?  tt_rtgs_status.find(item => parseInt(item.value) === parseInt(row.tt_rtgs))?.key : '' }}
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
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editBillType(row)"><i class="ace-icon fa fa-pencil bigger-120"></i> Edit</a>
                                                                    <!-- <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                         @click="deleteBillType(row, options.responseData.indexOf(row))"><i
                                                                            class="text-danger fa fa-trash bigger-120"></i>Delete</a> -->
                                                                </div>
                                                            </div>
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


        <!-- Start :: Add Edit Modal -->
        <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
            style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
            aria-modal="true">
            <div role="document" class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ modalTitle }}</h4>
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                            data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false"><i
                                class="fa fa-window-close text-white"></i></a>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group has-float-label has-required" style="">
                                            <input type="text" class="form-control" id="bill_type"
                                                v-model="fields.bill_type" placeholder="Bill Type" autocomplete="off" />
                                            <label for="bill_type">Bill Type</label>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="fields.coa_id" :options="attributes.chart_of_accounts" label="value" id="coa_id"
                                             :reduce="(acc) => acc.id" :selectable="acc => acc.selectable" placeholder="Select Please..."></v-select>
                                            <label for="head_code">Account Head</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="fields.cost_center" :options="attributes.department"
                                                label="hr_department_name" :reduce="(hr_department_name) => hr_department_name.hr_department_id"
                                                placeholder="Select Please..."></v-select>
                                            <label for="department">Cost Center</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label has-required">
                                            <v-select v-model="fields.department_id" :options="attributes.department"
                                                multiple label="hr_department_name"
                                                :reduce="(hr_department_name) => hr_department_name.hr_department_id"
                                                placeholder="Choose Department..."></v-select>
                                            <label for="department">Department</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label has-required" style="">
                                            <v-select v-model="fields.section_type" :options="section_type"
                                                label="key"
                                                :reduce="(st) => st.value"
                                                placeholder="Select Plaese..."></v-select>
                                            <label for="section_type">Section</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label has-required" style="">
                                            <v-select v-model="fields.supplier_type" :options="supplier_type"
                                                label="key"
                                                :reduce="(st) => st.value"
                                                placeholder="Select Plaese..."></v-select>
                                            <label for="supplier_type">Supplier Type</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label" style="">
                                            <v-select v-model="fields.grir_status" :options="grir_status"
                                                label="key"
                                                :reduce="(st) => st.value"
                                                placeholder="Select Plaese..."></v-select>
                                            <label for="grir_status">GR/IR</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label" style="">
                                            <v-select v-model="fields.tt_rtgs" :options="tt_rtgs_status"
                                                label="key"
                                                :reduce="(st) => st.value"
                                                placeholder="Select Plaese..."></v-select>
                                            <label for="tt_rtgs_status">TT/RTGS</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2"
                                @click="modalType === 'Add' ? save() : update()">{{ modalType === 'Add' ? 'Save' :
                                    'Update' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add Edit Modal -->
    </div>
</template>
<script>
export default {
    name: "BillTypeSetup",
    data() {
        return {
            filterNameInput: "",
            filterPhoneInput: "",
            filterShortCodeInput: "",
            filterEmailInput: "",
            filterTypeInput: "",
            dialogDelete: false,
            dialog: false,
            modalType: "Add",
            modalTitle: "",
            fields: {
                bill_type: "",
                department_id: [],
                coa_id: "",
                cost_center: "",
                supplier_type:'',
                section_type:'',
                grir_status:2,
                tt_rtgs:'0'
            },
            supplier_type:[
                {value:1,key:'Merchandise Supplier'},
                {value:2,key:'Transport Supplier'},
                {value:3,key:'Shipping Company'},
                {value:4,key:'Freight Forwarder'},
                {value:5,key:'Insurance Company'},
                {value:6,key:'Purchase Supplier'},
                {value:7,key:'C&F Agents'},
            ],
            section_type:[
                {value:1,key:'Commercial Import'},
                {value:2,key:'Commercial Export'},
                {value:3,key:'Others'},
            ],
            grir_status:[
                {value:1,key:'Yes'},
                {value:2,key:'No'}
            ],
            tt_rtgs_status:[
                {value:'0',key:'No'},
                {value:'1',key:'Yes'}
            ],
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/bill_tracking/setup/bill_type_datatable",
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
                        title: "Bill Type",
                        type: "text",
                        key: "bill_type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Cost Center",
                        type: "text",
                        key: "cost_center",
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
                        textAlign:'center'
                    },
                    {
                        title: "Section",
                        type: "text",
                        key: "section_type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Account Head",
                        type: "text",
                        key: "payable_account",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Supplier Type",
                        type: "text",
                        key: "supplier_type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "GR/IR",
                        type: "text",
                        key: "grir_status",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "TT/RTGS",
                        type: "text",
                        key: "tt_rtgs",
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
    props: ["attributes"],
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
        addBillType() {
            this.fields = {
                id: "",
                bill_type: "",
                department_id: [],
                coa_id: "",
                cost_center: "",
                supplier_type: "",
                section_type: "",
                grir_status:2
            };
            this.modalType = "Add";
            this.modalTitle = `Add Bill Type`;
            this.dialog = true;
        },
        deleteBillType(data, k) {
            this.dialogDelete = true;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.bill_type = data.bill_type;
            this.fieldsEdit.index = k;
        },
        deleteConfirm() {
            try {
                axios.delete("/bill_tracking/setup/bill_type/" + this.fieldsEdit.id).then((response) => {
                    if (response.data.type === "success") {
                        var k = this.fieldsEdit.index;
                        this.filteredData.splice(k, 1);
                        this.dialogDelete = false;
                    }
                    $.notify(response.data.message, response.data.type);
                });
            } catch (e) {
                console.log(e);
            }
        },

        editBillType(data) {
            this.fields = {
                id: data.id,
                bill_type: data.bill_type,
                department_id: data.many_departments.length ? data.many_departments.map(item => parseInt(item.department_id)) : [],
                coa_id: data.coa_id ? parseInt(data.coa_id) : '',
                cost_center: data.cost_center ? parseInt(data.cost_center) : '',
                supplier_type: data.supplier_type ? parseInt(data.supplier_type) : '',
                section_type: data.section_type ? parseInt(data.section_type) : '',
                grir_status: data.grir_status ? parseInt(data.grir_status) : '',
                tt_rtgs: data.tt_rtgs ?? '0',
            };
            this.modalType = "Update";
            this.modalTitle = `Edit Bill Type`;
            this.dialog = true;
        },

        update() {
            try {
                axios.patch("/bill_tracking/setup/bill_type/" + this.fields.id, this.fields).then((response) => {
                    if (response.data.status === true) {
                        this.getListData();
                        this.dialog = false;
                    }
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            } catch (e) {
                console.log(e);
            }
        },

        save() {
            axios.post("/bill_tracking/setup/bill_type", this.fields).then((response) => {
                if (response.data.status === true) {
                    this.getListData();
                    this.dialog = false;
                }
                $.notify(response.data.message, response.data.status === true ? "success" : "error");
            });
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
    left: -60px !important;
}

/*Scrollable and fixed column table*/
.table-container {
    width: 100%;
    height: 550px;
    overflow: scroll;
}

table th,
table td {
    white-space: nowrap;
}

table tr th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
    /* background: #089bab; */
}

table td:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 10;
    background: #fff;
}

table tr th {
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
</style>

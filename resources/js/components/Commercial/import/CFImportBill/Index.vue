<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem">
                        <i class="las la-plus-circle"></i> Add New
                    </button>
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
                                                            <template v-if="column.key === 'bill_type'">
                                                                <span v-if="parseInt(row.bill_type) === 1" class="label label-success">CONSIGNMENT</span>
                                                                <span v-if="parseInt(row.bill_type) === 2" class="label label-success" style="background:orange !important;">FOC</span>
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
                                                                        @click="editItem(row)"><i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewItem(row)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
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
            </div>
        </div>
        <!-- modal -->

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            {{ modalTitle }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0">
                                <div class="container-fluid pt-3" style="position: relative">
                                    <div class="row" v-if="loader">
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
                                    <div class="row" v-else>


                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3" v-if="modalType === 'Add'">
                                                    <div class="form-group has-required has-float-label">
                                                        <v-select v-model="fields.file_id" :filterable="false" @input="setFileData()" :options="files" label="file_no"
                                                            :reduce="file=>file.file_id" @search="onSearch" id="file_no" placeholder="Type to search File No. ...">
                                                        <template slot="no-options">
                                                        Type to search File No. ...
                                                        </template>
                                                        </v-select>
                                                        <label for="file_no" >File No.</label>
                                                        <small v-if="errors.file_id" class="text-danger">{{ errors.file_id[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3" v-else>
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control text-right" id="package_qty" v-model="fields.file_no" readonly>
                                                        <label for="import_master_id" >File No.</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3" v-if="modalType === 'Add'">
                                                    <div class="form-group has-required has-float-label">
                                                        <v-select v-model="fields.import_master_id" @input="setConsignmentData()" :options="consignments" label="bl_no"
                                                            :reduce="consignment=>consignment.import_master_id" id="bl_no" placeholder="Type to search BL No. ...">
                                                        <template slot="no-options">
                                                        Type to search BL No. ...
                                                        </template>
                                                        </v-select>
                                                        <label for="bl_no" >BL No.</label>
                                                        <small v-if="errors.import_master_id" class="text-danger">{{ errors.import_master_id[0] }}</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3" v-else>
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control text-right" id="bl_no" v-model="fields.bl_no" readonly>
                                                        <label for="bl_no" >BL No.</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control text-right" id="bl_date" v-model="fields.bl_date" readonly>
                                                        <label for="bl_date" >BL Date</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control text-right" id="package_qty" v-model="fields.package" readonly>
                                                        <label for="package_qty" >CTNS</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control text-right" id="package_value" v-model="fields.pkg_value" readonly>
                                                        <label for="package_value" >INV Value US $</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 px-1 py-0 pb-3">
                                                    <div class="form-group has-required has-float-label">
                                                        <input type="text" class="form-control text-left" id="be_no" v-model="fields.bill_no">
                                                        <label for="be_no" >B/E NO.</label>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <table class="table table-bordered table-sm" id="invoice_table">
                                                <tbody>
                                                    <tr>
                                                        <td class="text-left" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;"><b style="font-size: 16px;">Micellaneous</b></td>
                                                        <td class="text-center" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;"><b>Inc. (+) / Exc. (-)</b></td>
                                                        <td colspan="2" style="border-top:1px solid white;border-left:1px solid white;border-right:1px solid white;"></td>
                                                    </tr>
                                                    <template v-for="(group,i) in fields.category_groups">
                                                        <template v-for="(category,j) in group">
                                                            <tr :key="i+'_'+j">
                                                                <td style="font-weight:bold;" colspan="4"><span v-if="i === 0">{{ alphabets[j] }}) </span>{{ category.cat_name }}</td>
                                                            </tr>
                                                            <tr v-for="(type,k) in category.type_list" :key="i+'_'+j+'_'+k">
                                                                <td>{{ k+1 }}. {{ type.type_name }}</td>
                                                                <td class="text-center">
                                                                    <label class="switch">
                                                                        <input type="checkbox" @click="toggleCheckbox(type)" :checked="parseInt(type.calculation) === 2 ? true :false">
                                                                        <div class="slider round"></div>
                                                                    </label>
                                                                </td>
                                                                <td class="text-right" style="border-right:1px solid white;">TK</td>
                                                                <td style="border-left:1px solid white;">
                                                                    <input style="font-size:14px;" type="number" min="0" @keydown.enter="focusNext($event)" v-model.trim="type.amount" @input="calculateTotal()" class="form-control text-right input_size bg-white" :id="`micellaneous_${i+'_'+j+'_'+k}`"></input>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <tr :key="i">
                                                            <td class="text-right" colspan="2"><b style="font-size: 14px;">SUB TOTAL</b></td>
                                                            <td class="text-right" style="border-right:1px solid white;"><b style="font-size: 14px;">TK</b></td>
                                                            <td class="text-right" v-if="i === 0" style="border-left:1px solid white;"><b style="font-size: 14px;">{{ fields.total_micellaneous_cost }}</b></td>
                                                            <td class="text-right" v-if="i === 1" style="border-left:1px solid white;"><b style="font-size: 14px;">{{ fields.total_charge }}</b></td>
                                                        </tr>
                                                    </template>



                                                </tbody>
                                                <tfoot>
                                                    <tr class="bg-primary">
                                                        <td class="text-right" colspan="2"><b style="font-size: 14px;">GRAND TOTAL</b></td>
                                                        <td class="text-right" style="border-right:1px solid #089bab;"><b style="font-size: 14px;">TK</b></td>
                                                        <td class="text-right" style="border-left:1px solid #089bab;"><b style="font-size: 14px;">{{ fields.grand_total }}</b></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="dialog = false">
                                    <i class="las la-times"></i> Close
                                </button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                    @click="save()">
                                    <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>
                                    {{
                                        modalType === "Add" ? "Save" : "Update"
                                    }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->

        <ViewModal
            v-if="viewModal"
            :item="viewData" :groups="attributes.categories"
            @hideModal="viewModal = false"/>
    </div>
    <!-- /.page-content -->
</template>

<script>
import ViewModal from "./ViewModal.vue";
export default {
    name: "CFImportBill",
    components: {
        ViewModal,
    },
    data() {
        return {
            loading:false,
            loader: true,
            viewModal: false,
            btnLoader: false,
            totalDesserts: 0,
            options: {},
            modalType: "Add",
            modalTitle: "",
            dialog: false,
            searchValue: "",
            fields: {},
            errors: {},
            tableData: [],
            files: [],
            consignments: [],
            editIndex:'',
            alphabets:['A','B','C','D','E','F','G','H','I'],
            viewData:{},
            index:'',
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/import/cf_import_bill/list",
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
                        title: "B/E NO",
                        type: "text",
                        key: "bill_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "FILE NO",
                        type: "text",
                        key: "file_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "BL NO",
                        type: "text",
                        key: "bl_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "BL DATE",
                        type: "text",
                        key: "bl_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "CTN",
                        type: "text",
                        key: "package",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "BL VALUE",
                        type: "text",
                        key: "pkg_value",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "GRAND TOTAL (BDT)",
                        type: "text",
                        key: "grand_total",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "TYPE",
                        type: "text",
                        key: "bill_type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "DATE",
                        type: "text",
                        key: "date",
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
        focusNext(event) {
            const inputs = Array.from(event.target.form.querySelectorAll('input[type="text"]'));
            const index = inputs.indexOf(event.target);
            if (index < inputs.length) {
                    inputs[index + 1].focus();
            }
        },

        toggleCheckbox(type)
        {
            type.calculation = type.calculation === '1' ? '2' : '1';
            this.calculateTotal();
        },
        onSearch(search, loading){
            if(search.length) {
                this.files = [];
                loading(true);
                axios.get(`/commercial/import/cf_import_bill/file_list/${search}`)
                .then(response => {
                    this.files = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        setFileData()
        {
            this.fields.id = "";
            this.fields.import_master_id = "";
            this.fields.bill_no = "";
            this.fields.bl_no = "";
            this.fields.bl_date = "";
            this.fields.package = "";
            this.fields.pkg_value = "";
            this.fields.bill_type = "";
            this.consignments = [];
            this.consignments =  this.files.filter((file) => {
                    return (
                        parseInt(file.file_id) == parseInt(this.fields.file_id)
                    );
                })[0].consignments;

        },
        setConsignmentData(){
            this.fields.bl_no = "";
            this.fields.bl_date = "";
            this.fields.package = "";
            this.fields.pkg_value = "";
            let consignment = this.consignments.filter((consignment) => {
                    return (
                        parseInt(consignment.import_master_id) == parseInt(this.fields.import_master_id)
                    );
                })[0];
            this.fields.bl_no = consignment.bl_no;
            this.fields.bl_date = consignment.bl_date;
            this.fields.package = consignment.package;
            this.fields.pkg_value = consignment.pkg_value;
            this.fields.bill_type = consignment.bill_type;
        },
        addItem() {
            this.fields = {
                id: "",
                file_id:"",
                import_master_id:"",
                bill_no: "",
                bl_no: "",
                bl_date: "",
                package: "",
                pkg_value: "",
                bill_type:"",
                category_groups: this.attributes.categories,
                total_micellaneous_cost: 0,
                total_charge: 0,
                grand_total: 0,
            };
            this.dialog = true;
            this.modalType = "Add";
            this.modalTitle = `C&F Import Bill Add`;
            this.errors = {};
            this.loader = false;
        },



        calculateTotal() {
            let total_micellaneous_cost = 0;
            let total_charge = 0;
            let grand_total = 0;

            Object.values(this.fields.category_groups).forEach((group,key) => {
                Object.values(group).forEach((category) => {
                    Object.values(category.type_list).forEach((type) => {
                        if(parseFloat(type.amount) > 0)
                        {
                            if(key === 0)
                            {
                                total_micellaneous_cost += parseFloat(type.amount);
                            }else{
                                total_charge += parseFloat(type.amount);
                            }
                            grand_total += parseFloat(type.amount);
                            if(parseInt(type.calculation) === 2)
                            {
                                grand_total -= parseFloat(type.amount);
                            }
                        }

                    });
                });
            });
            this.fields.total_micellaneous_cost = parseFloat(total_micellaneous_cost).toFixed(2);
            this.fields.total_charge = parseFloat(total_charge).toFixed(2);
            this.fields.grand_total = parseFloat(grand_total).toFixed(2);
        },

        save() {
            if(!this.fields.bill_no)
            {
                $.notify('Bill No. field is required','error');
            }else if(!this.fields.file_id)
            {
                 $.notify('File No. is required','error');
            }else if(!this.fields.import_master_id)
            {
                 $.notify('BL No. is required','error');
            }else if(parseFloat(this.fields.grand_total) <= 0)
            {
                 $.notify('Grand Total value must be greater than 0!','error');
            }else{
                this.btnLoader = true;
                axios
                .post("/commercial/import/cf_import_bill", this.fields)
                .then((res) => {
                    this.btnLoader = false;
                    if (res.data.type === 'success') {
                        this.getListData();
                        this.dialog = false;
                    }
                    $.notify(res.data.message,res.data.type);
                }).catch((err) => {
                    console.log(err);
                });
            }
        },

        editItem(item)
        {
            this.loader = true;
            axios
                .get(`/commercial/import/cf_import_bill_show/${item.id}`)
                .then((response) => {
                    this.fields = {};
                    if(response.data.type === 'success')
                    {
                        const bill = response.data.bill;

                        this.fields = {
                            id: bill.id,
                            file_id:bill.file_id,
                            file_no:bill.file_no,
                            import_master_id:bill.import_master_id,
                            bill_no: bill.bill_no,
                            bl_no: bill.bl_no,
                            bl_date: bill.bl_date,
                            package: bill.package,
                            pkg_value: bill.pkg_value,
                            bill_type: bill.bill_type,
                            category_groups: this.attributes.categories,
                            total_micellaneous_cost: bill.total_micellaneous_cost,
                            total_charge: bill.total_charge,
                            grand_total: bill.grand_total,
                        };
                        let total_micellaneous_cost = 0;
                        let total_charge = 0;
                        let grand_total = 0;

                        Object.values(this.fields.category_groups).forEach((group,key) => {
                            Object.values(group).forEach((category) => {
                                Object.values(category.type_list).forEach((type) => {
                                    let bill_child = bill.childs[type.type_id];
                                    type.amount = bill_child ? parseFloat(bill_child.amount) : 0;
                                    type.calculation = bill_child ? bill_child.calculation : type.calculation;
                                    if(parseFloat(type.amount) > 0)
                                    {
                                        if(key === 0)
                                        {
                                            total_micellaneous_cost += parseFloat(type.amount);
                                        }else{
                                            total_charge += parseFloat(type.amount);
                                        }
                                        grand_total += parseFloat(type.amount);
                                        if(parseInt(type.calculation) === 2)
                                        {
                                            grand_total -= parseFloat(type.amount);
                                        }
                                    }

                                });
                            });
                        });
                        this.fields.total_micellaneous_cost = parseFloat(total_micellaneous_cost).toFixed(2);
                        this.fields.total_charge = parseFloat(total_charge).toFixed(2);
                        this.fields.grand_total = parseFloat(grand_total).toFixed(2);
                        this.dialog = true;
                        this.modalType = "Edit";
                        this.modalTitle = `${bill.bill_no} - C&F Import Bill Edit`;
                        this.errors = {};
                        this.loader = false;
                    }else{
                        $.notify(response.data.message,response.data.type);
                    }
                })
                .catch((error) => {
                    this.errors = true;
                });
        },

        viewItem(item)
        {
            this.viewData = {};
            try {
                axios
                    .get("/commercial/import/cf_import_bill_show/" + item.id)
                    .then((response) => {
                        this.viewData = response.data.bill;
                        this.viewModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        }
    },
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
.report-header {
    display: none;
}
.wd100 {
    width: 100px !important;
}
.form-control {
    height: 35px !important;
}
.form-group label {
    color: black !important;
}

.vs__search {
    height: 16px !important;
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
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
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
}
#amendment_section td {
    vertical-align: middle !important;
}
#amendment_section th,
#charge_section td {
    vertical-align: baseline !important;
}
.cancel_section {
    border: 1px solid #eee;
}
.cursor-pointer {
    cursor: pointer;
}
.font12 {
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td {
    font-size: 12px !important;
}
.delete_title {
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after {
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
.form-group {
    margin-bottom: 0px !important;
}
.float-span {
    position: absolute;
    top: 0px;
    right: 16px;
    background: white;
    width: 35px;
    height: 35px;
    border-radius: 0 6px 6px 0;
    padding: 9px 0;
    font-size: 10px;
    text-align: center;
    border: 1px solid #d7dbda;
}
.w-80px {
    width: 80px !important;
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
.remove-icon {
    position: absolute;
    left: -5px;
    top: -5px;
    z-index: 99;
    font-size: 17px;
    color: red;
    background: white;
    border-radius: 50%;
}

/* This bridges the gap so you can mouse into the tooltip without it disappearing */
.tooltip-wrapper {
    position: relative;
}

.tooltip-wrapper .toolTip {
    background: #ff6f00;
    bottom: 100%;
    color: #fff;
    display: block;
    left: 0;
    margin-bottom: 5px;
    opacity: 0;
    padding: 5px;
    pointer-events: none;
    position: absolute;
    width: 100%;
    transform: translateY(10px);
    transition: all 0.25s ease-out;
    -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    border-radius: 5px;
    text-align: center;
    z-index: 999;
}

.tooltip-wrapper .toolTip:before {
    bottom: -20px;
    content: " ";
    display: block;
    height: 20px;
    left: 0;
    position: absolute;
    width: 100%;
}

/* CSS Triangles - see Trevor's post */
.tooltip-wrapper .toolTip:after {
    border-left: solid transparent 10px;
    border-right: solid transparent 10px;
    border-top: solid #ff6f00 10px;
    bottom: -10px;
    content: " ";
    height: 0;
    left: 50%;
    margin-left: -13px;
    position: absolute;
    width: 0;
}

.tooltip-wrapper:hover .toolTip {
    opacity: 1;
    pointer-events: auto;
    -webkit-transform: translateY(0px);
    -moz-transform: translateY(0px);
    -ms-transform: translateY(0px);
    -o-transform: translateY(0px);
    transform: translateY(0px);
}
.custom-bg {
    background: #e9ecef;
}
#invoice_table .header{
    border: 1px solid white !important;
    padding-top: 15px;
}
#invoice_table td b{
    font-size:10px;
}
#invoice_table th,
#invoice_table th{
    white-space: nowrap;
}
.input_size{
    font-size:10px;
    height:30px !important;
}

.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 25px;
  margin: 0;
  vertical-align: middle;
}

.switch input {
  display: none;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color:  #101010;
  -webkit-transition: 0.4s;
  transition: 0.4s;
}

.slider:before {
  position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.4s;
}

input:checked + .slider {
  background-color: #089bab;
}

input:focus + .slider {
  box-shadow: 0 0 1px #101010;
}

input:checked + .slider:before {
  -webkit-transform: translateX(24px);
  -ms-transform: translateX(24px);
  transform: translateX(24px);
}

.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
</style>

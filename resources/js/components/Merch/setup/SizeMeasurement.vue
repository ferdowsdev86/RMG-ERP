<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <button class="btn btn-info btn-sm" @click="excelDataUpload"><i class="fa fa-file-excel-o"></i>Excel</button>
                            <button class="btn btn-primary btn-sm" @click="addSizeMeasurement"><i class="las la-plus-circle"></i> Add New</button>
                        </div>
                        <div class="col-sm-12 col-md-10">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <div class="btn-group column-hide-show" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="lar la-eye-slash"></i>
                                </button>
                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                                    <div class="dropdown-item">
                                        <h6 class="bold">
                                            You can show or hide your specific column
                                        </h6>
                                    </div>
                                    <hr />
                                    <div class="dropdown-item scroll">
                                        <div class="row pt-2">
                                            <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in options.columns" :key="column_index" style="padding-bottom: 0px; padding-top: 3px;">
                                                <h6>{{ column.title }}</h6>
                                                <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                    <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible" :id="column_index" :checked="column.isVisible" />
                                                    <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="dropdown-item">
                                        <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">Clear</button>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2"> <i class="la la-refresh"></i> Refresh </a>
                        </div>

                        <div class="col-sm-12 col-md-2">
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                <!--<span class="fa fa-times form-control-clear"></span>-->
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
                                                <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(row_index) + parseInt(1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        {{ row[column.key] }}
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
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="editSizeMeasurement(row)">
                                                                    <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                    <span class="text-black">Edit</span>
                                                                </a>
                                                                <a class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="deleteSizeMeasurement(row)">
                                                                    <i class="fa fa-trash text-danger"></i>
                                                                    <span class="text-black">Delete</span>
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

            <!-- excel modal -->
            <div id="dialogExcel-modal" v-if="dialogExcel" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                <div role="document" class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title text-primary">Excel File Upload</h4>
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-link btn-sm" @click="dialogExcel = false"><i class="fa fa-window-close text-drak"></i></a>
                        </div>
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 0px 15px;">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-8">
                                            <div class="form-group has-float-label has-required">
                                                <input type="file" class="form-control" style="line-height: 16px;" id="file_upload" v-on:change="onExcelFile" />
                                                <label for="file_upload">File Upload</label>
                                            </div>
                                        </div>
                                        <div class="col-4 mt-2">
                                            <a href="/assets/excel/sizeMeasurement/sampleSizeMeasurement.xlsx" download>
                                                Sample Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-outline-success btn-sm" @click="excelDataSave()"><i class="fa fa-save"></i> Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- excel modal -->

            <!-- Start :: Add Edit Modal -->
            <div id="splTrack-modal" v-if="dialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
                <div role="document" class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title text-primary">{{modalTitle}}</h4>
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="dialog = false"><i class="fa fa-window-close text-white"></i></a>
                        </div>
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 0px 15px;">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row" v-if="modalType === 'Add'">
                                                <div class="col-12">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <v-select v-model="fields.style_id" multiple :options="attributes.style" label="full_name" :reduce="style=>style.stl_id" id="style"> </v-select>
                                                        <label for="style">Style</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <v-select v-model="fields.style_reference" multiple :options="attributes.style_reference" label="stl_product_name" :reduce="style=>style.stl_product_name" id="style_reference">
                                                        </v-select>
                                                        <label for="style">Style Referance</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <v-select v-model="fields.supplier_id" multiple :options="supplierList" label="sup_name" :reduce="supplier=>supplier.sup_id" id="supplier"> </v-select>
                                                        <label for="supplier">Supplier</label>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="size" v-model="fields.size" placeholder="size" autocomplete="off" />
                                                        <label for="size">Size</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="number" class="form-control" id="measurement" v-model="fields.measurement" placeholder="Measurement" autocomplete="off" />
                                                        <label for="measurement">Measurement</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <input type="number" class="form-control" id="additional_measurement" v-model="fields.additional_measurement" placeholder="additional_measurement" autocomplete="off" />
                                                        <label for="additional_measurement">Additional Measurement</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <input type="number" class="form-control" id="drawcord_measurement" v-model="fields.drawcord_measurement" placeholder="Drawcord Measurement" autocomplete="off" />
                                                        <label for="drawcord_measurement">Drawcord Measurement</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" v-if="modalType === 'Update'">
                                                <div class="col-12" v-if="fieldsEdit.style_id">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <v-select v-model="fieldsEdit.style_id" :options="attributes.style" label="full_name" :reduce="style=>style.stl_id" id="style"> </v-select>
                                                        <label for="style">Style</label>
                                                    </div>
                                                </div>
                                                <div class="col-12" v-if="fieldsEdit.style_reference">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <v-select v-model="fieldsEdit.style_reference" :options="attributes.style_reference" label="stl_product_name" :reduce="style_r=>style_r.stl_product_name" id="style_reference">
                                                        </v-select>
                                                        <label for="style">Style Referance</label>
                                                    </div>
                                                </div>
                                                <div class="col-12" v-if="fieldsEdit.supplier_id">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <v-select v-model="fieldsEdit.supplier_id" :options="supplierList" label="sup_name" :reduce="supplier=>supplier.sup_id" id="supplier"> </v-select>
                                                        <label for="supplier">Supplier</label>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="text" class="form-control" id="size" v-model="fieldsEdit.size" placeholder="size" autocomplete="off" />
                                                        <label for="size">Size</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                        <input type="number" class="form-control" id="measurement" v-model="fieldsEdit.measurement" placeholder="Measurement" autocomplete="off" />
                                                        <label for="measurement">Measurement</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <input type="number" class="form-control" id="additional_measurement" v-model="fieldsEdit.additional_measurement" placeholder="additional_measurement" autocomplete="off" />
                                                        <label for="additional_measurement">Additional Measurement</label>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <input type="number" class="form-control" id="drawcord_measurement" v-model="fieldsEdit.drawcord_measurement" placeholder="Drawcord Measurement" autocomplete="off" />
                                                        <label for="drawcord_measurement">Drawcord Measurement</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-success btn-sm text-white mr-2" @click="modalType === 'Add' ? save() : update()">{{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- End :: Add Edit Modal -->
        </div>
    </div>
</template>
<script>
    export default {
        name: "sizeMeasurementSetup",
        data() {
            return {
                dialogDelete: false,
                dialog: false,
                dialogExcel: false,
                file_upload: "",
                modalType: "Add",
                modalTitle: "",
                key: "",
                fields: {
                    style_id: [],
                    supplier_id: [],
                    size: "",
                    style_reference: [],
                    measurement: "",
                    additional_measurement: "",
                    drawcord_measurement: "",
                },
                fieldsEdit: {
                    style_id: [],
                    supplier_id: [],
                    size: "",
                    style_reference: [],
                    measurement: "",
                    additional_measurement: "",
                    drawcord_measurement: "",
                },
                search: "",
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                showPerPage: [10, 20, 30, 50, 100, "All"],
                dataUrl: window.location.origin + "/merch/setup/size_measurement_list",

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
                            textAlign: "center",
                        },
                        {
                            title: "Style No",
                            type: "text",
                            key: "stl_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Style Reference",
                            type: "text",
                            key: "style_reference",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Supplier",
                            type: "text",
                            key: "sup_name",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Size",
                            type: "text",
                            key: "size",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Measurement",
                            type: "text",
                            key: "measurement",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Addt Measurement",
                            type: "text",
                            key: "additional_measurement",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Drawcord Measurement",
                            type: "text",
                            key: "drawcord_measurement",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Action",
                            type: "action",
                            key: "actions",
                            isVisible: true,
                            orderable: false,
                            componentName: "action-button",
                            textAlign: "center",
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
                        challan_no: "",
                        shipping_mode_name: "",
                    },
                },
                tableData: [],
                supplierList: [],
                errors: {},
            };
        },
        props: ["attributes"],
        mounted() {
            this.getListData();

            this.$nextTick(() => {
                $(document).on("click.bs.dropdown", ".column-hide-show", function (e) {
                    e.stopPropagation();
                });
            });
        },
        watch: {
            "options.request.per_page": function () {
                this.getListData();
            },
            "options.request.search": function () {
                this.getListData();
            },
        },

        created() {
            this.supplierList = this.attributes.supplier;
        },
        computed: {},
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
            excelDataUpload() {
                this.dialogExcel = true;
            },
            onExcelFile(e) {
                this.file_upload = e.target.files[0];
                console.log(this.file_upload);
            },
            addSizeMeasurement() {
                this.fields = {
                    style_id: [],
                    supplier_id: [],
                    style_reference: [],
                    size: "",
                    measurement: "",
                    additional_measurement: "",
                    drawcord_measurement: "",
                };
                this.dialog = true;
                this.modalType = "Add";
                this.modalTitle = `Size Measurement`;
            },
            deleteSizeMeasurement(data) {
                console.log(data);
                this.fields = {
                    style_id: [],
                    supplier_id: [],
                    style_reference: [],
                    size: "",
                    measurement: "",
                    additional_measurement: "",
                    drawcord_measurement: "",
                };
                this.dialogDelete = true;
                this.fields.id = data.id;
                this.fields.size = data.size;
               
                if (confirm("are you sure?")) this.deleteConfirm();
            },

            deleteConfirm() {
                try {
                    axios.delete("/merch/setup/size_measurement/" + this.fields.id).then((response) => {
                        if (response.data.type === "success") {
                            this.getListData();
                        }
                        $.notify(response.data.message, response.data.type);
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            editSizeMeasurement(data) {
                this.fieldsEdit.style_id = data.style_id;
                this.fieldsEdit.supplier_id = data.supplier_id != null ? parseInt(data.supplier_id) : null;
                this.fieldsEdit.id = data.id;
                this.fieldsEdit.size = data.size;
                this.fieldsEdit.style_reference = data.style_reference != null ? data.style_reference : null;
                this.fieldsEdit.measurement = data.measurement;
                this.fieldsEdit.additional_measurement = data.additional_measurement;
                this.fieldsEdit.drawcord_measurement = data.drawcord_measurement;
               
                this.dialog = true;
                this.modalType = "Update";
                this.modalTitle = `Edit`;
            },

            update() {
                try {
                    axios.patch("/merch/setup/size_measurement/" + this.fieldsEdit.id, this.fieldsEdit).then((response) => {
                        var k = this.fieldsEdit.index;
                        console.log(response.data.value);
                        if (response.data.status === true) {
                            this.getListData();
                            this.fieldsEdit = {
                                style_id: [],
                                supplier_id: [],
                                size: "",
                                measurement: "",
                                style_reference: "",
                                additional_measurement: "",
                                drawcord_measurement: "",
                            };
                        }
                        this.dialog = false;
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                    });
                } catch (e) {
                    console.log(e);
                }
            },
            excelDataSave() {
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };
                let formData = new FormData();
                formData.append("excelDataFile", this.file_upload);

                axios.post("/merch/setup/excel_data_upload", formData, config).then((response) => {
                    console.log(response.data.value);
                    if (response.data.status === true) {
                        for (let i = 0; i < Object.values(response.data.value).length; i++) {
                            this.filteredData.unshift(response.data.value[i]);
                        }
                        this.fields = {
                            style_id: [],
                            supplier_id: [],
                            style_reference: [],
                            size: "",
                            measurement: "",
                            style_reference: "",
                            additional_measurement: "",
                            drawcord_measurement: "",
                        };
                        this.dialogExcel = false;
                    }
                    window.location.reload();
                    //$.notify(response.data.message,response.data.status === true ? 'success' : 'error');
                });
            },
            save() {
                axios.post("/merch/setup/size_measurement", this.fields).then((response) => {
                    if (response.data.status === true) {
                        for (let i = 0; i < Object.values(response.data.value).length; i++) {
                            this.filteredData.unshift(response.data.value[i]);
                        }
                        this.fields = {
                            style_id: [],
                            supplier_id: [],
                            size: "",
                            measurement: "",
                            style_reference: "",
                            additional_measurement: "",
                            drawcord_measurement: "",
                        };
                        this.dialog = false;
                    }

                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            },
        },
    };
</script>
<style scoped>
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
    #amendment_section td {
        font-size: 11px;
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
        left: -65px;
        margin-bottom: 5px;
        opacity: 0;
        padding: 5px;
        pointer-events: none;
        position: absolute;
        width: 250px;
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
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .c-table td {
        white-space: nowrap;
    }
    .custom-input-div {
        border: 1px solid #d7dbda;
        height: 35px;
        border-radius: 5px;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        padding-left: 10px;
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
    .sticky-head {
        position: sticky;
        top: 0;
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
    .c-table {
    }

    table.c-table thead th {
        white-space: nowrap !important;
        vertical-align: middle !important;
    }

    table.c-table thead th span {
        position: absolute;
        right: 0;
    }

    th {
        white-space: nowrap !important;
    }
    td {
        white-space: nowrap !important;
    }
</style>

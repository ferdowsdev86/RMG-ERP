<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Store Inventory</a>
                </li>
                <li class="active">Direct Material Inventory</li>
                <li class="top-nav-btn">
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Add New Daily Line Target Setup"
                       @click="addNewDirectInventory(true)">
                        <i class="fa fa-plus"></i> Add New Direct Inventory
                    </a>
                </li>
            </ul>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-12">
                <div class="panel panel-info">
                    <div class="panel-body pb-0">
                        <v-app>
                            <v-main>
                                <!-- <v-container> -->
                                <v-row>
                                    <v-col>
                                        <!-- <v-card> -->
                                        <div class="panel-heading">
                                            <v-card-title class="custom-header">

                                                <button type="button" class="btn btn-outline-success mr-1" @click="exportWithCSV()">CSV</button>
                                                <button type="button" class="btn btn-outline-warning" @click="exportWithExcel()">EXCEL</button>
                                                <!-- <a href="javascript:void(0)" class="btn btn-outline-success btn-sm rounded-pill mr-1 text-success">CSV</a>
                                                <a href="javascript:void(0)" class="btn btn-outline-warning btn-sm rounded-pill mr-1 text-warning">EXCEL</a> -->
                                              
                                                <v-spacer></v-spacer>

                                                <div class="pull-right" style="display: inline-flex; justify-content: space-between;">
                                                    <input type="date"
                                                        v-model="passDataToForm.date_from"
                                                        class="report_date datepicker form-control"
                                                        id="to_date_from"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <input type="date"
                                                        v-model="passDataToForm.date_to"
                                                        class="report_date datepicker form-control"
                                                        id="to_date"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <a href="javascript:void(0)" class="btn btn-success btn-sm rounded-pill mr-1 text-white" style="height: 36px; width: 250px; line-height: 25px;" @click="searchByDates()"><i class="la la-search"></i> Search</a>
                                                    <a href="javascript:void(0)" class="btn btn-info btn-sm rounded-pill mr-1 text-white" style="height: 36px; width: 250px; line-height: 25px;" @click="reset()"><i class="la la-refresh"></i> Refresh</a>
                                                </div>
                                            </v-card-title>
                                        </div>

                                        <div class="panel-body approval-panel-body web-view horizontal-scroll">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.unit"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Unit"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.unit && search.unit.length > 0" @click="search.unit = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input
                                                                type="date"
                                                                v-model="search.receive_date"
                                                                @keyup.enter="searchByFilter"
                                                                class="report_date datepicker form-control"
                                                                placeholder="Receive Date"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.receive_date && search.receive_date.length > 0" @click="search.receive_date = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.challan_no"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Challan No."
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.challan_no && search.challan_no.length > 0" @click="search.challan_no = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.grn"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="GRN"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.grn && search.grn.length > 0" @click="search.grn = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 100px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.category"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Category"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.category && search.category.length > 0" @click="search.category = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.buyer"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Buyer"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.buyer && search.buyer.length > 0" @click="search.buyer = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 100px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.supplier"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Supplier"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.supplier && search.supplier.length > 0" @click="search.supplier = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.item"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Item"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.item && search.item.length > 0" @click="search.item = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.file"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="File"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.file && search.file.length > 0" @click="search.file = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.style"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Style"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.style && search.style.length > 0" @click="search.style = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.article"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Article"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.article && search.article.length > 0" @click="search.article = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.order"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Order"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.order && search.order.length > 0" @click="search.order = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.color"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Color"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.color && search.color.length > 0" @click="search.color = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative; min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.po"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="PO"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.po && search.po.length > 0" @click="search.po = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;  min-width: 80px;">
                                                            <input
                                                                type="text"
                                                                v-model="search.shade"
                                                                @keyup.enter="searchByFilter"
                                                                class="form-control"
                                                                placeholder="Shade" style="width:60px;"
                                                            />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;"
                                                            v-if="search.shade && search.shade.length > 0" @click="search.shade = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center">Size</th>
                                                        <th class="text-center">Width</th>
                                                        <th class="text-center">UOM</th>
                                                        <!-- <th class="text-center">Qty * Rate = Value</th> -->
                                                        <th class="text-center">Qty</th>
                                                        <th class="text-center">Rate</th>
                                                        <th class="text-center">Value</th>
                                                        <!-- <th class="text-center">Action</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    
                                                    <template v-if="loading">
                                                        <tr>
                                                            <td colspan="12">
                                                                <div class="panel">
                                                                    <div class="panel-body pt-5">
                                                                        <div class="pageload report-section-fixed">
                                                                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </template>
                                                        <template v-else>
                                                            <template v-if="tableData.length > 0">
                                                                <tr v-for="(row, index) in tableData" :key="index">
                                                                    <td class="text-center" v-html="row.hr_unit_short_name"></td>
                                                                    <td class="text-center" v-html="row.receive_date"></td>
                                                                    <td class="text-center" v-html="row.challan_no"></td>
                                                                    <td class="text-center">{{ !row.grn || row.grn == 'n/a' ?  '-' : row.grn  }}</td>
                                                                    <td class="text-center text-wrap">{{ !row.category || row.category == 'n/a' ?  '-' : row.category  }}</td>
                                                                    <td class="text-center text-wrap">{{ !row.b_name || row.b_name == 'n/a' ?  '-' : row.b_name  }}</td>
                                                                    <td class="text-center text-wrap">{{ !row.sup_name || row.sup_name == 'n/a' ?  '-' : row.sup_name  }}</td>
                                                                    <td class="text-center text-wrap">
                                                                        <span>{{ row.item_name }}</span><br />
                                                                        <small>{{ row.mr_item_description }}</small>
                                                                    </td>
                                                                    <td class="text-center text-wrap">{{ !row.cm_file_id || row.cm_file_id == 'n/a' ?  '-' : row.cm_file_id  }}</td>
                                                                    <td class="text-center text-wrap" v-html="row.mr_style_no"></td>
                                                                    <td class="text-center text-wrap">{{ !row.art_name || row.art_name == 'n/a' ?  '-' : row.art_name  }}</td>
                                                                    <td class="text-center text-wrap">{{ !row.mr_order_no || row.mr_order_no == 'n/a' ?  '-' : row.mr_order_no  }}</td>
                                                                    <td class="text-center text-wrap">{{ !row.clr_name || row.clr_name == 'n/a' ?  '-' : row.clr_name  }}</td>
                                                                    <td class="text-center text-wrap">{{ !row.mr_po_no || row.mr_po_no == 'n/a' ?  '-' : row.mr_po_no  }}</td>
                                                                    <td class="text-center text-wrap">{{ !row.shade || row.shade == 'n/a' ?  '-' : row.shade  }}</td>
                                                                    <td class="text-center text-wrap">{{ !row.size || row.size == 'n/a' ?  '-' : row.size  }}</td>
                                                                    <td class="text-center text-wrap">{{ !row.width || row.width == 'n/a' ?  '-' : row.width  }}</td>
                                                                    <!-- <td class="text-center text-wrap" v-html="`${row.quantity} * ${row.unit_price} = ${row.value}`"></td> -->
                                                                    <td class="text-center text-wrap">{{ !row.uom || row.uom == 'n/a' ?  '-' : row.uom  }}</td>
                                                                    <td class="text-center text-wrap" v-html="row.quantity"></td>
                                                                    <td class="text-center text-wrap" v-html="row.unit_price"></td>
                                                                    <td class="text-center text-wrap" v-html="row.value"></td>
                                                                    <td class="text-center">
                                                                        <button class="btn btn-info btn-sm" @click="edit(row)"><i class="las la-edit"></i></button>
                                                                        <!-- <button class="btn btn-danger btn-sm"><i class="las la-trash-alt"></i></button> -->
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                            <template v-else>
                                                                <tr>
                                                                    <td colspan="12" class="text-center">No record found!</td>
                                                                </tr>
                                                            </template>
                                                        </template>
                                                        
                                                </tbody>
                                            </table>
                                            <pagination v-model="page" :records="meta.total" :per-page="meta.per_page" @paginate="getDataLoad"/>
                                        </div>
                                        <!-- </v-card> -->
                                    </v-col>
                                </v-row>
                                <!-- </v-container> -->
                            </v-main>

                        </v-app>
                    </div>
                </div>
            </div>

            <!--Modal start-->

            <!-- add item modal -->
            <div id="addNewDirectMaterialModal" data-keyboard="false" data-backdrop="static" tabindex="-1" aria-labelledby="right_modal_navbar" class="modal right fade" aria-modal="true" role="dialog">
                <form
                    @submit.prevent="saveRcvMaterial()">
                    <div role="document" class="modal-dialog modal-dialog-right-full" :style="!isEditMode ? 'min-width : 70%' : ''">
                        <div class="modal-content">
                            <div class="modal-header">
                                <a class="view prev_btn-job" @click="" data-toggle="tooltip" data-dismiss="modal"
                                   data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize font-bolder"
                                    id="modal-title-right">
                                    {{
                                        isTarget ? `${isEditMode ? 'Edit' : 'Add'} Direct Material Inventory` : ''
                                    }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div v-if="itemLoading" class="animationLoading">
                                    <div id="container-loader">
                                        <div id="one"></div>
                                        <div id="two"></div>
                                        <div id="three"></div>
                                    </div>
                                    <div id="four"></div>
                                    <div id="five"></div>
                                    <div id="six"></div>
                                    <div id="seven"></div>
                                </div>
                                <div v-else id="content-result" class="modal-content-result row px-2">
                                    <div class="col-md-12">
                                        <AddDirectMaterialInventory :data="passDataToForm" ref="AddDirectMaterialInventoryComponent"/>
                                        <!-- <AddDailyProduction :fields="fields" v-else/> -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-warning" type="reset" @click="resetTheForm" v-if="!isEdit">
                                    <i class="las la-undo-alt"></i> Reset
                                </button>
                                <button class="btn btn-danger" type="reset" data-toggle="tooltip"
                                        data-dismiss="modal">
                                    <i class="fa fa-close"></i> Close
                                </button>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>
                                    {{ isEditMode ? 'Update' : 'Save' }}
                                </button>
                                <a href="javascript:void(0);" v-if="isEdit == false" class="btn btn-success" @click="saveNCopy()">
                                    <i class="fa fa-save"></i>
                                    Save & Copy
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>

import AddDirectMaterialInventory from "./components/AddDirectMaterialInventory.vue";
// import AddDailyProduction from "./components/AddDailyProduction.vue";
import Pagination from 'vue-pagination-2';

export default {
    name: "DirectMaterialInventory",
    components: { AddDirectMaterialInventory, Pagination },
    props: ['data'],
    data() {
        return {
            itemLoading: false,
            search: {
                unit: null,
                receive_date: null,
                challan_no: null,
                grn: null,
                category: null,
                buyer: null,
                supplier: null,
                item: null,
                file: null,
                style: null,
                shade: null,
                article: null,
                order: null,
                color: null,
                po: null
            },
            options: {},
            loading: true,
            tableData: [],
            errors: {},
            isEditMode: false,
            isTarget: true,
            page: 1,
            tableData: [],
            links: {},
            meta: {
                per_page: 10,
                total: 0,
            },
            passDataToForm: {
                data: this.data,
                categories: [
                    { // id 1
                        slug: "fabrics",
                        label: "Fabrics"
                    },
                    { // id 2
                        slug: "accessories",
                        label: "Accessories"
                    }
                ],
                date_from: null,
                date_to: null,  
                fields: {
                    category: 'fabrics',
                    receive_date: moment().format('YYYY-MM-D'),
                    challan_no: null,
                    grn: null,
                    hr_unit_id: null,
                    mr_buyer_id: null,
                    mr_supplier_id: null,
                    cm_file_id: null,
                    item_name: null,
                    mr_item_description: null,
                    art_name: null,
                    mr_style_no: null,
                    shade: null,
                    clr_name: null,
                    mr_order_no: null,
                    mr_po_no: null,
                    width: null,
                    size: null,
                    uom: null,
                    quantity: 1,
                    unit_price: 0,
                    value: 0,
                    remarks: null,
                    // details: [
                    //     {
                    //         label: null,
                    //         qty: null
                    //     }
                    // ],
                    additionals: [
                        {
                            column: null,
                            value: null
                        }
                    ]
                },
                isFabric: true,
                isAccessories: false,
                // isTex: false,
                selectedStyleIndex: 0,
                styleSuggestions: [],
            },
            isCopy: false,
            isEdit: false,
        }
    },
    created() {

        this.getDataLoad();
        this.passDataToForm.fields.receive_date = moment().format('YYYY-MM-D');
        // console.log(this.passDataToForm.fields.receive_date);
    },
    // mounted() {
    // },
    watch: {
        //
    },
    computed: {
        //
    },
    methods: {
        // filterShade() {

        // },

        closeModal() {
            this.isEdit = false;
            this.resetTheForm();
        },

        saveNCopy() {
            this.isCopy = true;
            this.saveRcvMaterial();
        },
        async saveRcvMaterial() {
            this.itemLoading = true;
            this.errors = {};
            if (this.passDataToForm.fields.id != undefined) {
                await axios
                        .put(`/direct-inventory/material-receives/${this.passDataToForm.fields.id}`, this.passDataToForm.fields)
                        .then(response => {
                            $.notify(response.data.message, response.data.type);
                            this.itemLoading = false;
                            if (this.isCopy == false) {
                                this.resetTheForm();
                            }
                            this.getDataLoad();
                            $("#addNewDirectMaterialModal").modal('hide');
                        })
                        .catch(error => {
                            this.itemLoading = false;
                            if (error && error.response && error.response.status == 422) {
                                this.errors = error.response.data.errors
                            }
                            if (error && error.response && error.response.data && error.response.data.message) {
                                $.notify(error.response.data.message, 'error');
                                // $("#addNewDirectMaterialModal").modal('hide');
                            }
                        });
            } else {
                await axios
                    .post('/direct-inventory/material-receives', this.passDataToForm.fields)
                    .then(response => {
                        $.notify(response.data.message, response.data.type);
                        this.itemLoading = false;
                        if (this.isCopy == false) {
                            this.resetTheForm();
                        }
                        this.getDataLoad();
                        $("#addNewDirectMaterialModal").modal('hide');
                    })
                    .catch(error => {
                        this.itemLoading = false;
                        if (error && error.response && error.response.status == 422) {
                            this.errors = error.response.data.errors
                        }
                        if (error && error.response && error.response.data && error.response.data.message) {
                            $.notify(error.response.data.message, 'error');
                            // $("#addNewDirectMaterialModal").modal('hide');
                        }
                    });
            }
            
        },
        async getDataLoad() {
            this.loading = true;
            let self = this;
            let filter = {};
            if (this.passDataToForm.date_from != null && this.passDataToForm.date_to != null) {
                filter.date_from = this.passDataToForm.date_from;
                filter.date_to = this.passDataToForm.date_to;
            }
            await axios.get("/direct-inventory/material-receives/get-all-with-pagination", {
                'search': this.search,
                params: {
                    page: this.page
                },
            })
                .then((response) => {
                    this.tableData = response.data.data;
                    this.links = response.data.links;
                    this.meta = response.data.meta;
                    this.loading = false;
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        resetTheForm() {
            this.passDataToForm = {
                data: this.data,
                categories: [
                    {
                        slug: "fabrics",
                        label: "Fabrics"
                    },
                    {
                        slug: "accessories",
                        label: "Accessories"
                    }
                ],
                fields: {
                    category: 'fabrics',
                    challan_no: null,
                    receive_date: moment().format('YYYY-MM-D'),
                    grn: null,
                    hr_unit_id: null,
                    mr_buyer_id: null,
                    mr_supplier_id: null,
                    cm_file_id: null,
                    item_name: null,
                    mr_item_description: null,
                    art_name: null,
                    mr_style_no: null,
                    clr_name: null,
                    mr_order_no: null,
                    mr_po_no: null,
                    width: null,
                    size: null,
                    uom: null,
                    quantity: 1,
                    unit_price: 0,
                    value: 0,
                    remarks: null,
                    // details: [
                    //     {
                    //         label: null,
                    //         qty: null
                    //     }
                    // ],
                    additionals: [
                        {
                            column: null,
                            value: null
                        }
                    ]
                },
                isFabric: true,
                isAccessories: false,
                // isTex: false,
                selectedStyleIndex: 0,
                styleSuggestions: [],
            }
        },
        addNewDirectInventory(isTarget) {
            $("#addNewDirectMaterialModal").modal('show');
            this.isEditMode = false;
            this.isTarget = isTarget;
            


            $("#addNewItemModal").modal('show');
        },

        async exportWithCSV() {
            let action = 'csv'
            let filter = {};
            if (this.passDataToForm.date_from != null && this.passDataToForm.date_to != null) {
                filter.date_from = this.passDataToForm.date_from;
                filter.date_to = this.passDataToForm.date_to;
            }
            await axios.post("/direct-inventory/material-receives/get-all-with-pagination", {'search': this.search, filter: filter, action: 'csv'})
                .then((response) => {
                    if (action == 'csv' && response.data.download) {
                        window.open(response.data.download, '_blank');
                    }

                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },

        async exportWithExcel() {
            let action = 'excel'
            let filter = {};
            if (this.passDataToForm.date_from != null && this.passDataToForm.date_to != null) {
                filter.date_from = this.passDataToForm.date_from;
                filter.date_to = this.passDataToForm.date_to;
            }
            await axios.post("/direct-inventory/material-receives/get-all-with-pagination", {'search': this.search, filter: filter, action: 'excel'})
                .then((response) => {
                    if (action == 'excel' && response.data.download) {
                        window.open(response.data.download, '_blank');
                    }

                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },

        async searchByFilter() {
            this.loading = true;
            let self = this;
            this.page = 1;
            let filter = {};
            if (this.passDataToForm.date_from != null && this.passDataToForm.date_to != null) {
                filter.date_from = this.passDataToForm.date_from;
                filter.date_to = this.passDataToForm.date_to;
            }
            // console.log(filter)
            await axios.post("/direct-inventory/material-receives/get-all-with-pagination", {'search': this.search, filter: filter, params: { page: this.page }})
                .then((response) => {
                    this.tableData = response.data.data;
                    this.links = response.data.links;
                    this.meta = response.data.meta;
                    this.loading = false;
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },

        async searchByDates() {
            this.loading = true;
            let self = this;
            this.page = 1;
            let filter = {};
            if (this.passDataToForm.date_from != null && this.passDataToForm.date_to != null) {
                filter.date_from = this.passDataToForm.date_from;
                filter.date_to = this.passDataToForm.date_to;
            }
            
            await axios.post("/direct-inventory/material-receives/get-all-with-pagination", {
                'search': this.search, 
                'filter': filter, 
                params: { 
                    page: this.page 
                }
            })
                .then((response) => {
                    this.tableData = response.data.data;
                    this.links = response.data.links;
                    this.meta = response.data.meta;
                    this.loading = false;
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        async reset() {
            this.passDataToForm.date_from = null;
            this.passDataToForm.date_to = null;
            this.search = {
                unit: null,
                receive_date: null,
                challan_no: null,
                grn: null,
                category: null,
                buyer: null,
                supplier: null,
                item: null,
                file: null,
                style: null,
                article: null,
                order: null,
                color: null,
                po: null
            }
            await this.getDataLoad()
        },
        edit(row) {
            this.isCopy = false;
            this.isEdit = true;
            this.resetTheForm();
            // this.passDataToForm.fields = {
            //     category: 'fabrics',
            //     receive_date: moment().format('YYYY-MM-D'),
            //     challan_no: null,
            //     grn: null,
            //     hr_unit_id: null,
            //     mr_buyer_id: null,
            //     mr_supplier_id: null,
            //     cm_file_id: null,
            //     item_name: null,
            //     mr_item_description: null,
            //     art_name: null,
            //     mr_style_no: null,
            //     shade: null,
            //     clr_name: null,
            //     mr_order_no: null,
            //     mr_po_no: null,
            //     width: null,
            //     size: null,
            //     uom: null,
            //     quantity: 1,
            //     unit_price: 0,
            //     value: 0,
            //     remarks: null,
            //     additionals: [
            //         {
            //             column: null,
            //             value: null
            //         }
            //     ]
            // }

            axios.get(`/direct-inventory/material-receives/${row.id}`)
                .then(response => {
                    let editData = response.data.data;
                    // console.log(editData)
                    if (editData.category == '1') {
                        this.passDataToForm.fields.category = 'fabrics';
                    } else {
                        this.passDataToForm.fields.category = 'accessories';
                    }
                    this.passDataToForm.fields.challan_no = editData.challan_no;
                    this.passDataToForm.fields.receive_date = editData.receive_date;
                    this.passDataToForm.fields.grn = editData.grn;
                    this.passDataToForm.fields.hr_unit_id = editData.hr_unit_id;
                    this.passDataToForm.fields.mr_buyer_id = editData.mr_buyer_id;
                    this.passDataToForm.fields.mr_supplier_id = editData.mr_supplier_id;
                    this.passDataToForm.fields.cm_file_id = editData.cm_file_id;
                    this.passDataToForm.fields.item_name = editData.item_name;
                    this.passDataToForm.fields.mr_item_description = editData.mr_item_description;
                    this.passDataToForm.fields.art_name = editData.art_name;
                    this.passDataToForm.fields.mr_style_no = editData.mr_style_no;
                    this.passDataToForm.fields.shade = editData.shade;
                    this.passDataToForm.fields.clr_name = editData.clr_name;
                    this.passDataToForm.fields.mr_order_no = editData.mr_order_no;
                    this.passDataToForm.fields.mr_po_no = editData.mr_po_no;
                    this.passDataToForm.fields.width = editData.width;
                    this.passDataToForm.fields.size = editData.size;
                    this.passDataToForm.fields.uom = editData.uom;
                    this.passDataToForm.fields.quantity = editData.quantity;
                    this.passDataToForm.fields.unit_price = editData.unit_price;
                    this.passDataToForm.fields.value = editData.value;
                    this.passDataToForm.fields.remarks = editData.remarks;
                    this.passDataToForm.fields.additionals = editData.additionals;
                    this.passDataToForm.fields.id = editData.id;

                    $("#addNewDirectMaterialModal").modal('show');
                })
                .catch(error => {
                    if (error && error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, 'error');
                        // $("#addNewDirectMaterialModal").modal('hide');
                    }
                })
            // if (row.category == 'Fabric') {
            //     this.passDataToForm.fields.category = row.category;
            // } else {
            //     this.passDataToForm.fields.category = 'Accessories';
            // }
            
            // this.passDataToForm.fields.challan_no = row.challan_no;
            // this.passDataToForm.fields.receive_date = row.receive_date;
            // this.passDataToForm.fields.grn = row.grn;
            // this.passDataToForm.fields.hr_unit_id = row.hr_unit_short_name;
            // this.passDataToForm.fields.mr_buyer_id = row.b_name;
            // this.passDataToForm.fields.mr_supplier_id = row.sup_name;
            // this.passDataToForm.fields.cm_file_id = row.cm_file_id;
            // this.passDataToForm.fields.item_name = row.item_name;
            // this.passDataToForm.fields.mr_item_description = row.mr_item_description;
            // this.passDataToForm.fields.art_name = row.art_name;
            // this.passDataToForm.fields.mr_style_no = row.mr_style_no;
            // this.passDataToForm.fields.clr_name = row.clr_name;
            // this.passDataToForm.fields.mr_order_no = row.mr_order_no;
            // this.passDataToForm.fields.mr_po_no = row.mr_po_no;
            // this.passDataToForm.fields.width = row.width;
            // this.passDataToForm.fields.size = row.size;
            // this.passDataToForm.fields.uom = row.uom;
            // this.passDataToForm.fields.quantity = row.quantity;
            // this.passDataToForm.fields.unit_price = row.unit_price;
            // this.passDataToForm.fields.value = row.value;
            // this.passDataToForm.fields.remarks = row.remarks;
            // this.passDataToForm.fields.additionals = row.additionals;
            // this.passDataToForm.fields.id = row.id;

            // $("#addNewDirectMaterialModal").modal('show');
        }
    }
}
</script>

<style scoped>


#content-result{
    height: 85vh;
    overflow-y: auto;
}
th {
    white-space: nowrap;
}

td {
    white-space: nowrap;
    padding: 10px;
}

.horizontal-scroll {
    width: 100%;
    overflow: auto;
}

</style>

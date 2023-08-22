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
                                                Direct Inventory Listing
                                              
                                                <v-spacer></v-spacer>

                                                <!-- <v-text-field class="search-modify" v-model="search"
                                                              append-icon="mdi-magnify"
                                                              label="Search" single-line hide-details></v-text-field> -->
                                            </v-card-title>
                                        </div>

                                        <div class="panel-body approval-panel-body web-view horizontal-scroll">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">Unit</th>
                                                        <th class="text-center">Challan No.</th>
                                                        <th class="text-center">Category</th>
                                                        <th class="text-center">Buyer</th>
                                                        <th class="text-center">Supplier</th>
                                                        <th class="text-center">Item</th>
                                                        <th class="text-center">File</th>
                                                        <th class="text-center">Style</th>
                                                        <th class="text-center">Article</th>
                                                        <th class="text-center">Order</th>
                                                        <th class="text-center">Color</th>
                                                        <th class="text-center">PO</th>
                                                        <th class="text-center">Size/ Width</th>
                                                        <th class="text-center">Qty * Rate = Value</th>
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
                                                                    <td class="text-center" v-html="row.challan_no"></td>
                                                                    <td class="text-center text-wrap" v-html="row.category"></td>
                                                                    <td class="text-center text-wrap" v-html="row.b_name"></td>
                                                                    <td class="text-center text-wrap" v-html="row.sup_name"></td>
                                                                    <td class="text-center text-wrap" v-html="row.item_name"></td>
                                                                    <td class="text-center text-wrap" v-html="row.cm_file_id"></td>
                                                                    <td class="text-center text-wrap" v-html="row.mr_style_no"></td>
                                                                    <td class="text-center text-wrap" v-html="row.art_name"></td>
                                                                    <td class="text-center text-wrap" v-html="row.mr_order_no"></td>
                                                                    <td class="text-center text-wrap" v-html="row.clr_name"></td>
                                                                    <td class="text-center text-wrap" v-html="row.mr_po_no"></td>
                                                                    <td class="text-center">{{ row.size != null ? `Size: ${row.size}`: '' }}{{ row.width != null ? `Width: ${row.width}`: '' }}</td>
                                                                    <td class="text-center text-wrap" v-html="`${row.quantity} * ${row.unit_price} = ${row.value}`"></td>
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
            <div id="addNewDirectMaterialModal" data-keyboard="false" data-backdrop="static" tabindex="-1" aria-labelledby="right_modal_navbar" class="modal right fade" style="padding-right: 8px;" aria-modal="true" role="dialog">
                <form
                    @submit.prevent="isEditMode ? updateDailyLineTarget() :(isTarget ? saveDailyLineTarget() : storeStyleInfo())">
                    <div role="document" class="modal-dialog modal-dialog-right-full" :style="!isEditMode ? 'min-width : 70%' : ''">
                        <div class="modal-content"  style="padding-right: 160px;">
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
                                    <div class="col-md-12 p-4">
                                        <AddDirectMaterialInventory :data="passDataToForm" ref="AddDirectMaterialInventoryComponent"/>
                                        <!-- <AddDailyProduction :fields="fields" v-else/> -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-danger" type="reset" data-toggle="tooltip"
                                        data-dismiss="modal">
                                    <i class="fa fa-close"></i> Close
                                </button>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>
                                    {{ isEditMode ? 'Update' : 'Save' }}
                                </button>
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
            search: "",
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
                fields: {
                    category: 'fabrics',
                    challan_no: null,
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
        }
    },
    created() {

        this.getDataLoad()
    },
    watch: {
        //
    },
    computed: {
        //
    },
    methods: {
        async saveDailyLineTarget() {
            this.itemLoading = true;
            this.errors = {};
            await axios
                .post('/direct-inventory/material-receives', this.passDataToForm.fields)
                .then(response => {
                    $.notify(response.data.message, response.data.type);
                    this.itemLoading = false;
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
        },
        async getDataLoad() {
            this.loading = true;
            let self = this;

            await axios.get("/direct-inventory/material-receives/get-all-with-pagination", {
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
        addNewDirectInventory(isTarget) {
            $("#addNewDirectMaterialModal").modal('show');
            this.isEditMode = false;
            this.isTarget = isTarget;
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

            $("#addNewItemModal").modal('show');
        },
    }
}
</script>

<style scoped>
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}

.modal-dialog.modal-dialog-right-full {
    min-width: 70%;
}

.modal-content {
    left: 32% !important;
    width: 80%;
}

.modal-dialog-right {
    width: 20% !important;
}

.modal-dialog-right-full {
    width: 70% !important;
}

.modal.right .modal-body {
    padding: 15px 15px 0;
}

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

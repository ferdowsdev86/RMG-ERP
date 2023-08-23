<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Store Inventory</a>
                </li>
                <li class="active">Direct Machinary Inventory</li>
                <li class="top-nav-btn">
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Add New Daily Line Target Setup"
                       @click="addNewDirectInventory(true)">
                        <i class="fa fa-plus"></i> Add New Machinary Inventory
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
                                                Machinary Inventory Listing
                                                
                                                <v-spacer></v-spacer>

                                                <!-- <v-text-field class="search-modify" v-model="search"
                                                              append-icon="mdi-magnify"
                                                              label="Search" single-line hide-details></v-text-field> -->
                                            </v-card-title>
                                        </div>

                                        <div class="panel-body approval-panel-body web-view">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center">Unit</th>
                                                        <th class="text-center">Challan No.</th>
                                                        <th class="text-center">Category</th>
                                                        <th class="text-center">Item</th>
                                                        <th class="text-center">Model</th>
                                                        <th class="text-center">Type</th>
                                                        <th class="text-center">UOM</th>
                                                        <th class="text-center">Quantity</th>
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
                                                                <td class="text-center" v-html="row.category"></td>
                                                                <td class="text-center" v-html="row.item_name"></td>
                                                                <td class="text-center" v-html="row.model"></td>
                                                                <td class="text-center" v-html="row.type"></td>
                                                                <td class="text-center" v-html="row.uom"></td>
                                                                <td class="text-center" v-html="row.quantity"></td>
                                                            </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr>
                                                                <td colspan="7" class="text-center">No record found!</td>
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
            <div id="addNewDirectMachinaryModal" data-keyboard="false" data-backdrop="static" tabindex="-1" aria-labelledby="right_modal_navbar" class="modal right fade" style="padding-right: 8px;" aria-modal="true" role="dialog">
                <form
                    @submit.prevent="addDirectMachinaryInventory()">
                    <div role="document" class="modal-dialog modal-dialog-right-full" :style="!isEditMode ? 'min-width : 90%' : ''">
                        <div class="modal-content"  style="padding-right: 175px;">
                            <div class="modal-header">
                                <a class="view prev_btn-job" @click="" data-toggle="tooltip" data-dismiss="modal"
                                   data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize font-bolder"
                                    id="modal-title-right">
                                    {{
                                        isTarget ? `${isEditMode ? 'Edit' : 'Add'} Direct Machinary Inventory` : ''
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
                                        <AddDirectMachinaryInventory :data="passDataToForm" ref="AddDirectMachinaryInventoryComponent"/>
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

import AddDirectMachinaryInventory from "./components/AddDirectMachinaryInventory.vue";
// import AddDailyProduction from "./components/AddDailyProduction.vue";
import Pagination from 'vue-pagination-2';

export default {
    name: "DirectMachinaryInventory",
    components: { AddDirectMachinaryInventory, Pagination },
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
                    {
                        slug: "niddle",
                        label: "Niddle"
                    },
                    {
                        slug: "electric",
                        label: "Electric"
                    },
                    {
                        slug: "spare",
                        label: "Spare"
                    }
                ],
                fields: {
                    category: 'niddle',
                    challan_no: null,
                    hr_unit_id: null,
                    item_name: null,
                    item_description: null,
                    model: null,
                    type: null,
                    uom: null,
                    quantity: 1,
                    value: 0,
                    additionals: [
                        {
                            column: null,
                            value: null
                        }
                    ]
                }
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
        async addDirectMachinaryInventory() {
            this.itemLoading = true;
            this.errors = {};
            await axios
                .post('/direct-inventory/machinary-receives', this.passDataToForm.fields)
                .then(response => {
                    $.notify(response.data.message, response.data.type);
                    this.itemLoading = false;
                    this.getDataLoad();
                    $("#addNewDirectMachinaryModal").modal('hide');
                })
                .catch(error => {
                    this.itemLoading = false;
                    if (error && error.response && error.response.status == 422) {
                        this.errors = error.response.data.errors
                    }
                    if (error && error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, 'error');
                        // $("#addNewDirectMachinaryModal").modal('hide');
                    }
                });
        },
        async getDataLoad() {
            this.loading = true;
            let self = this;

            await axios
                .get("/direct-inventory/machinary-receives/get-all-with-pagination", {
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
            $("#addNewDirectMachinaryModal").modal('show');
            this.isEditMode = false;
            this.isTarget = isTarget;
            this.passDataToForm = {
                data: this.data,
                categories: [
                    {
                        slug: "niddle",
                        label: "Niddle"
                    },
                    {
                        slug: "electric",
                        label: "Electric"
                    },
                    {
                        slug: "spare",
                        label: "Spare"
                    }
                ],
                fields: {
                    category: 'niddle',
                    challan_no: null,
                    hr_unit_id: null,
                    item_name: null,
                    item_description: null,
                    model: null,
                    type: null,
                    uom: null,
                    quantity: 1,
                    value: 0,
                    additionals: [
                        {
                            column: null,
                            value: null
                        }
                    ]
                }
            }

            $("#addNewDirectMachinaryModal").modal('show');
        },
    }
}
</script>

<style scoped>
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}

.modal-content {
    left: 40% !important;
    width: 70% !important;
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
</style>

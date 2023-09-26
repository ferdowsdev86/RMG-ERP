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

                                                <div class="pull-right" style="display: inline-flex; justify-content: space-between;">
                                                    <button type="button" class="btn btn-outline-success mr-1" @click="exportWithCSV()">CSV</button>
                                                    <button type="button" class="btn btn-outline-warning mr-1" @click="exportWithExcel()">EXCEL</button>
                                                    <a href="javascript:void(0)" class="btn btn-info btn-sm rounded-pill mr-1 text-white" style="height: 36px; width: 250px; line-height: 25px;" @click="reset()"><i class="la la-refresh"></i> Reset</a>
                                                </div>
                                            </v-card-title>
                                        </div>

                                        <div class="panel-body approval-panel-body web-view">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th class="text-right">Sl#</th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input type="text" v-model="search.unit" @keyup.enter="searchByFilter" class="form-control" placeholder="Unit" />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.unit && search.unit.length > 0" @click="search.unit = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input type="text" v-model="search.challan_no" @keyup.enter="searchByFilter" class="form-control" placeholder="Challan No." />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.challan_no && search.challan_no.length > 0" @click="search.challan_no = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input type="date" v-model="search.receive_date" @keyup.enter="searchByFilter" class="form-control" />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.receive_date && search.receive_date.length > 0" @click="search.receive_date = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input type="text" v-model="search.grn" @keyup.enter="searchByFilter" class="form-control" placeholder="GRN" />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.grn && search.grn.length > 0" @click="search.grn = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input type="text" v-model="search.category" @keyup.enter="searchByFilter" class="form-control" placeholder="Category" />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.category && search.category.length > 0" @click="search.category = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input type="text" v-model="search.item" @keyup.enter="searchByFilter" class="form-control" placeholder="Item" />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.item && search.item.length > 0" @click="search.item = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input type="text" v-model="search.model" @keyup.enter="searchByFilter" class="form-control" placeholder="Model" />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.model && search.model.length > 0" @click="search.model = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center" style="position: relative;">
                                                            <input type="text" v-model="search.type" @keyup.enter="searchByFilter" class="form-control" placeholder="Type" />
                                                            <i style="position: absolute; top: 17px; right: 17px; font-size: 20px; cursor: pointer;" 
                                                            v-if="search.type && search.type.length > 0" @click="search.type = null; searchByFilter()" class="las la-times-circle"></i>
                                                        </th>
                                                        <th class="text-center">UOM</th>
                                                        <th class="text-center">Quantity</th>
                                                        <th class="text-center">Action</th>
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
                                                                <td class="text-right">{{ (parseInt(page) * parseInt(meta.per_page)) - parseInt(meta.per_page) + (index + 1) }}</td>
                                                                <td class="text-center" v-html="row.hr_unit_short_name"></td>
                                                                <td class="text-center" v-html="row.challan_no"></td>
                                                                <td class="text-center" v-html="row.receive_date"></td>
                                                                <td class="text-center">{{ row.grn ? row.grn : '-' }}</td>
                                                                <td class="text-center" v-html="row.category"></td>
                                                                <td class="text-center" v-html="row.item_name"></td>
                                                                <td class="text-center">{{ !row.model || row.model == 'n/a' ?  '-' : row.model  }}</td>
                                                                <td class="text-center">{{ !row.type || row.type == 'n/a' ?  '-' : row.type  }}</td>
                                                                <td class="text-center" v-html="row.uom"></td>
                                                                <td class="text-center" v-html="row.quantity"></td>
                                                                <td class="text-center">
                                                                    <button class="btn btn-info btn-sm" @click="edit(row)"><i class="las la-edit"></i></button>
                                                                    <!-- <button class="btn btn-danger btn-sm"><i class="las la-trash-alt"></i></button> -->
                                                                </td>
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
                    <div role="document" class="modal-dialog modal-dialog-right-full" :style="!isEditMode ? 'min-width : 70%' : ''">
                        <div class="modal-content">
                            <div class="modal-header">
                                <a class="view prev_btn-job" @click="" data-toggle="tooltip" data-dismiss="modal"
                                   data-placement="top" title="" data-original-title="Back to Machinary Receive List">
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
                                    <div class="col-md-12">
                                        <AddDirectMachinaryInventory :data="passDataToForm" ref="AddDirectMachinaryInventoryComponent"/>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-warning" type="reset" @click="resetTheForm" v-if="!isEdit">
                                    <i class="las la-undo-alt"></i> Reset
                                </button>
                                <button class="btn btn-danger" type="reset" data-toggle="tooltip" @click="closeModal()">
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
            // search: "",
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
            search: {
                unit: null,
                category: null,
                challan_no: null,
                receive_date: null,
                grn: null,
                item: null,
                model: null,
                type: null,
                uom: null,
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
                    receive_date: moment().format('YYYY-MM-D'),
                    challan_no: null,
                    grn: null,
                    // mrr: null,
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
            },
            isCopy: false,
            isEdit: false,
        }
    },
    created() {
        this.getDataLoad()
        this.passDataToForm.fields.receive_date = moment().format('YYYY-MM-D');
    },
    methods: {
        closeModal() {
            $("#addNewDirectMachinaryModal").modal('hide');

            this.resetTheForm();
            setTimeout(() => {
                this.isEdit = false;
            }, 1000);
            
        },

        saveNCopy() {
            this.isCopy = true;
            this.addDirectMachinaryInventory();
        },

        async addDirectMachinaryInventory() {
            this.itemLoading = true;
            this.errors = {};
            if (this.passDataToForm.fields.id != undefined) {
                await axios
                    .put(`/direct-inventory/machinary-receives/${this.passDataToForm.fields.id}`, this.passDataToForm.fields)
                    .then(response => {
                        $.notify(response.data.message, response.data.type);
                        this.itemLoading = false;
                        if (this.isCopy == false) {
                            this.resetTheForm();
                        }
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
            } else {
                await axios
                    .post('/direct-inventory/machinary-receives', this.passDataToForm.fields)
                    .then(response => {
                        $.notify(response.data.message, response.data.type);
                        this.itemLoading = false;
                        if (this.isCopy == false) {
                            this.resetTheForm();
                        }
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
            }
            
        },
        async getDataLoad() {
            this.loading = true;
            let self = this;

            await axios
                .post("/direct-inventory/machinary-receives/get-all-with-pagination", {
                    'search': this.search,
                    'page': this.page,
                    // params: {
                    //     page: this.page
                    // },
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
                    receive_date: moment().format('YYYY-MM-D'),
                    challan_no: null,
                    grn: null,
                    // mrr: null,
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
                },
            }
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
                    receive_date: moment().format('YYYY-MM-D'),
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
        async searchByFilter() {
            this.loading = true;
            let self = this;
            this.page = 1;
            
            await axios.post("/direct-inventory/machinary-receives/get-all-with-pagination", {
                'search': this.search, 
                'page': this.page,
                // params: { page: this.page }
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

        async exportWithCSV() {
            let action = 'csv'
            await axios.post("/direct-inventory/machinary-receives/get-all-with-pagination", {'search': this.search, action: 'csv'})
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
            await axios.post("/direct-inventory/machinary-receives/get-all-with-pagination", {'search': this.search, action: 'excel'})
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

        async reset() {
            this.search = {
                unit: null,
                receive_date: null,
                challan_no: null,
                grn: null,
                category: null,
                model: null,
                type: null,
                item: null
            }
            await this.getDataLoad()
        },
        edit(row) {
            this.isCopy = false;
            this.isEdit = true;
            this.resetTheForm();

            axios.get(`/direct-inventory/machinary-receives/${row.id}`)
                .then(response => {
                    let editData = response.data.data;
                    this.passDataToForm.fields.category = editData.category
                    this.passDataToForm.fields.challan_no = editData.challan_no;
                    this.passDataToForm.fields.receive_date = editData.receive_date;
                    this.passDataToForm.fields.grn = editData.grn;
                    this.passDataToForm.fields.hr_unit_id = editData.hr_unit_id;
                    this.passDataToForm.fields.item_name = editData.item_name;
                    this.passDataToForm.fields.model = editData.model;
                    this.passDataToForm.fields.type = editData.type;
                    this.passDataToForm.fields.uom = editData.uom;
                    this.passDataToForm.fields.quantity = editData.quantity;
                    this.passDataToForm.fields.value = editData.value;
                    this.passDataToForm.fields.additionals = editData.additionals;
                    this.passDataToForm.fields.id = editData.id;

                    $("#addNewDirectMachinaryModal").modal('show');
                })
                .catch(error => {
                    if (error && error.response && error.response.data && error.response.data.message) {
                        $.notify(error.response.data.message, 'error');
                    }
                })
        }
    }
}
</script>

<style scoped>
/* .modal {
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
} */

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

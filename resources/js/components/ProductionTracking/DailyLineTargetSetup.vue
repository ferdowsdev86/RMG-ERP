<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Production Tracking</a>
                </li>
                <li class="active">Sewing Daily Line Target Setup</li>
                <li class="top-nav-btn">
                    <!-- <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Add New Daily Line Target Setup"
                       @click="addNew(true)">
                        <i class="fa fa-plus"></i> Add New Daily Line Target
                    </a> -->
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Add New Daily Line Target Setup"
                       @click="addDailyLineTarget(true)">
                        <i class="fa fa-plus"></i> New Daily Line Target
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
                                                Daily Line Target Setup
                                                <div class="ml-3 dropdown">
                                                    <button class="btn btn-sm btn-outline-success dropdown-toggle"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                        Choose Table Columns
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <div v-for="(header,index) in headers" class="form-check">
                                                            <input type="checkbox" v-model="header.checked"
                                                                   :id="`column-checkbox-${index}`">
                                                            <label role="button" class="form-check-label ml-2"
                                                                   :for="`column-checkbox-${index}`">
                                                                {{ header.text }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <v-spacer></v-spacer>

                                                <v-text-field class="search-modify" v-model="search"
                                                              append-icon="mdi-magnify"
                                                              label="Search" single-line hide-details></v-text-field>
                                            </v-card-title>
                                        </div>

                                        <div class="panel-body approval-panel-body web-view">
                                            <v-data-table :headers="filterHeader" :items="filteredData"
                                                          hide-default-header
                                                          :options.sync="options"
                                                          :items-per-page="10" :search="search"
                                                          :server-items-length="totalDesserts" :loading="loading"
                                                          class="elevation-2">
                                                <template #header="{ props: { headers } }">
                                                    <thead class="v-data-table-header">
                                                    <tr>
                                                        <th v-if="showHideColumn('SL')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <span>SL</span>
                                                        </th>
                                                        <th v-if="showHideColumn('Unit Name')"
                                                            width="15%"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <div class="d-flex justify-content-center">
                                                                <input
                                                                    v-model="filter.unit_name"
                                                                    class="report_date form-control font-weight-bolder w-75"
                                                                    placeholder="Unit Name"
                                                                    autocomplete="off"
                                                                    @input="getDataLoad"
                                                                />
                                                            </div>
                                                        </th>
                                                        <th v-if="showHideColumn('Floor')"
                                                            width="10%"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <div class="d-flex justify-content-center">
                                                                <input
                                                                    v-model="filter.floor"
                                                                    class="report_date form-control font-weight-bolder w-75"
                                                                    placeholder="Floor"
                                                                    autocomplete="off"
                                                                    @input="getDataLoad"
                                                                />
                                                            </div>
                                                        </th>
                                                        <th width="10%" v-if="showHideColumn('Lines')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <div class="d-flex justify-content-center">
                                                                <input
                                                                    v-model="filter.lines"
                                                                    class="report_date form-control font-weight-bolder w-75"
                                                                    placeholder="Lines"
                                                                    autocomplete="off"
                                                                    @input="getDataLoad"
                                                                />
                                                            </div>
                                                        </th>
                                                        <th v-if="showHideColumn('Production Date')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <div
                                                                class="form-group mx-auto position-relative my-auto">
                                                                <div>
                                                                <span
                                                                    @click="filter.production_date = ''; getDataLoad()"
                                                                    role="button" class="position-absolute text-muted"
                                                                    style="top: 5px;left: 5px"><i
                                                                    class="fa fa-times"></i></span>
                                                                    <input
                                                                        v-model="filter.production_date"
                                                                        style="min-width: 150px;max-width: 150px"
                                                                        type="text"
                                                                        class="report_date datepicker form-control font-weight-bolder"
                                                                        placeholder="Production Date"
                                                                        autocomplete="off"
                                                                        onfocus="(this.type='date')"
                                                                        onblur="(this.type='text')"
                                                                        @input="getDataLoad"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </th>
                                                        <th v-if="showHideColumn('Operation')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <span>Operation</span>
                                                        </th>
                                                        <th v-if="showHideColumn('Target Qty')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <span>Target Qty</span>
                                                        </th>
                                                        <th v-if="showHideColumn('Hour')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <span>Hour</span>
                                                        </th>
                                                        <th v-if="showHideColumn('Total Input Qty')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <span>Total Input Qty</span>
                                                        </th>
                                                        <th v-if="showHideColumn('Total Output Qty')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <span>Total Output Qty</span>
                                                        </th>
                                                        <th v-if="showHideColumn('Actions')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <span>Actions</span>
                                                        </th>
                                                    </tr>
                                                    </thead>
                                                </template>

                                                <template #item.index="{ item }">
                                                    {{ tableData.indexOf(item) + 1 }}
                                                </template>
                                                <template #item.totalInQty="{ item }">
                                                    <button role="button" class="btn btn-sm btn-outline-primary w-100 border-0"  @click.prevent="setTargetSetup(item,'In')" disabled>
                                                    <span class="font-weight-bold">{{item.totalInputQty}}</span>
                                                    </button>

                                                </template>
                                                <template #item.totalOutQty="{ item }">
                                                    <button  role="button" class="btn btn-sm btn-outline-dark w-100 border-0"  @click.prevent="setTargetSetup(item,'Out')" disabled>
                                                    <span class="font-weight-bold">{{item.totalOutputQty}}</span>
                                                    </button>

                                                </template>
                                                <template #item.operation_name="{ item }">
                                                     {{operationtype[item.opr_id]}}
                                                </template>
                                                <template v-slot:item.actions="{ item }">
                                                    <a class="btn btn-xs btn-secondary text-white"
                                                       title="Edit Daily Line target"
                                                       @click="item.editDeleteStatus? disableButton('Edit button disable for qty greater than zero'):editDailyTargetSetup(item, tableData.indexOf(item))"><i
                                                        class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                    <!-- <a class="btn btn-xs btn-danger text-white"
                                                       title="Delete Daily Line target"
                                                       @click="item.editDeleteStatus? disableButton('Delete button disable for qty greater than zero'):deleteDailyTargetSetup(item, tableData.indexOf(item))"><i
                                                        class="fa fa-trash"></i></a> -->
                                                </template>
                                            </v-data-table>
                                        </div>
                                        <!-- </v-card> -->
                                    </v-col>
                                </v-row>
                                <!-- </v-container> -->
                            </v-main>

                            <!-- delete modal -->
                            <v-dialog v-model="dialogDelete" max-width="500px">
                                <v-card>
                                    <v-card-title class="font-weight-bold text-center">Are you sure you want to delete
                                        this target?
                                    </v-card-title>
                                    <v-card-actions>
                                        <v-spacer></v-spacer>
                                        <v-btn color="blue darken-1" text @click="dialogDelete = false">Cancel</v-btn>
                                        <v-btn color="blue darken-1" text @click="deleteConfirm">OK</v-btn>
                                        <v-spacer></v-spacer>
                                    </v-card-actions>
                                </v-card>
                            </v-dialog>
                            <!-- delete modal -->
                        </v-app>
                    </div>
                </div>
            </div>

            <!--Modal start-->

            <!-- add item modal -->
            <div id="addNewItemModal" data-keyboard="false" data-backdrop="static" tabindex="-1"
                 aria-labelledby="right_modal_navbar" class="modal right fade" style="padding-right: 8px;"
                 aria-modal="true" role="dialog">
                <form
                    @submit.prevent="isEditMode ? updateDailyLineTarget() :(isTarget ? saveDailyLineTarget() : storeStyleInfo())">
                    <div role="document" class="modal-dialog modal-dialog-right-full" :style="!isEditMode ? 'min-width : 90%' : ''">
                        <div class="modal-content"  style="padding-right: 160px;">
                            <div class="modal-header">
                                <a class="view prev_btn-job" @click="" data-toggle="tooltip" data-dismiss="modal"
                                   data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize font-bolder"
                                    id="modal-title-right">
                                    {{
                                        isTarget ? `${isEditMode ? 'Edit' : 'Add'} Daily Line Target Setup` : 'Add Production Style Information'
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
                                        <AddDailyTargetSetup ref="AddDailyTargetSetupComponent" v-if="isTarget"/>
                                        <AddDailyProduction :fields="fields" v-else/>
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


            <div id="addDailyLineTargetModal" data-keyboard="false" data-backdrop="static" tabindex="-1"
                 aria-labelledby="right_modal_navbar" class="modal right fade" style="padding-right: 8px;"
                 aria-modal="true" role="dialog">
                <form
                    @submit.prevent="isEditMode ? updateDailyLineTarget() :(isTarget ? saveDailyLineTarget() : storeStyleInfo())">
                    <div role="document" class="modal-dialog modal-dialog-right-full" :style="!isEditMode ? 'min-width : 90%' : ''">
                        <div class="modal-content"  style="padding-right: 160px;">
                            <div class="modal-header">
                                <a class="view prev_btn-job" @click="" data-toggle="tooltip" data-dismiss="modal"
                                   data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize font-bolder"
                                    id="modal-title-right">
                                    {{
                                        isTarget ? `${isEditMode ? 'Edit' : 'Add'} Daily Line Targets` : 'Add Production Style Information'
                                    }}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div v-if="formLoading" class="animationLoading">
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
                                        <target-form-components></target-form-components>
                                        
                                        <!-- <AddDailyTargetSetup ref="AddDailyTargetSetupComponent" v-if="isTarget"/>
                                        <AddDailyProduction :fields="fields" v-else/> -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-danger" type="reset" data-toggle="tooltip"
                                        data-dismiss="modal" @click="closeDailyLineTargetModal()">
                                    <i class="fa fa-close"></i> Close
                                </button>
                                <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Generate line target" @click="generateLineTarget">
                                    Save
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

import AddDailyTargetSetup from "./components/AddDailyTargetSetup.vue";
import AddDailyProduction from "./components/AddDailyProduction.vue";
import TargetFormComponents from "./components/TargetFormComponents.vue"

export default {
    name: "DailyLineTargetSetup",
    components: {AddDailyProduction, AddDailyTargetSetup, TargetFormComponents},
    props: ['data'],
    data() {
        return {
            itemLoading: false,
            hr_units: [],
            mr_styles: [],
            purchase_orders: [],
            material_colors: [],
            product_sizes: [],
            lines: [],
            floors: [],
            attributes: {},
            operation_types: [],
            allowed_operation: [
                {
                    label: 'Cutting',
                    value: 1
                },
                {
                    label: 'Sewing',
                    value: 2
                },
                {
                    label: 'Wash',
                    value: 9
                },
                {
                    label: 'Finishing',
                    value: 3
                }
            ],
            fields: {
                production_date: null,
                lines_for_target: [],
                pt_daily_line_target_id: "",
                unit_id: "",
                target_qty: 0,
                floor_id: "",
                line_id: "",
                hour: 0,
                production_date: "",
                number_worker: 0,
                plan_target: 0,
                monthly_target: 0,
                line_Style_smv: 0,
                act_hour:0,
                act_worker:0,
                style_info_details: [
                    {
                        stl_id: "",
                        mr_operation_type_id: "",
                        status: "",
                        order_id: "",
                        po_id: "",
                        clr_id: "",
                        prod_qty: "",
                        clr_qty: 0,
                        remainQty: 0,
                        totalProdQty: 0,
                        prod_qty_duplicate: 0,
                        orders: [],
                        purchase_orders: [],
                        colors: [],
                        washing_status: "",
                    }
                ],
                item:{},
                totalQty: 0,
                shift_id: null
            },
            formLoading: false,
            search: "",
            options: {},
            loading: true,
            totalDesserts: 0,
            headers: [
                {
                    text: "SL",
                    align: "center",
                    checked: true,
                    sortable: false,
                    value: "index",
                    divider: true,
                    width: "10%",
                },
                {
                    text: "Unit Name",
                    value: "unit.hr_unit_short_name",
                    align: "center",
                    checked: true,
                    //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Floor",
                    value: "floor.hr_floor_name",
                    align: "center",
                    checked: true,
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Lines",
                    value: "line.hr_line_name",
                    align: "center",
                    checked: true,
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Production Date",
                    value: "production_date",
                    align: "center",
                    checked: true,
                    width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Operation",
                    value: "operation_name",
                    align: "center",
                    checked: true,
                    width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Target Qty",
                    value: "target_qty",
                    align: "center",
                    checked: true,
                    divider: true,
                    //   width: "25%",
                    filterable: true,
                },
                {
                    text: "Hour",
                    value: "hour",
                    align: "center",
                    checked: true,
                    filterable: true,
                    sortable: false,
                    divider: true,
                },
                {
                    text: "Total Input Qty",
                    value: "totalInQty",
                    align: "center",
                    checked: true,
                    // width: "15%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                },
                {
                    text: "Total Output Qty",
                    value: "totalOutQty",
                    align: "center",
                    checked: true,
                    // width: "15%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                },

                {
                    text: "Actions",
                    value: "actions",
                    width: "15%",
                    align: "center",
                    checked: true,
                    sortable: false,
                    divider: true
                },
            ],
            tableData: [],
            errors: {},
            dialogDelete: false,
            itemTempId: true,
            isEditMode: false,
            achieveHistory: [],
            operationtype:[],
            poNo: "",
            isTarget: true,
            filter: {
                unit_name: "",
                floor: "",
                lines: "",
                production_date: ""
            }
        }
    },
    created() {
        this.hr_units = this.data.hr_units;
        this.operation_types = this.data.operation_types;
        this.tableData = this.data.daily_line_targets;
        this.operationtype = this.data.operationtypes;
        // this.allowed_operation = this.data.allowed_operation;
        this.fields.production_date = moment().format('YYYY-MM-D');
    },
    watch: {
        options: {
            handler() {
                this.getDataLoad();
                
            },
            deep: true,
        },
        search() {
            this.getDataLoad();
          
        },
    },
    computed: {
        filteredData() {
            let conditions = [];

            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                    return conditions.every((condition) => {
                        return condition(data);
                    });
                });
            }
            
            return this.tableData;
        },
        filterHeader() {
            return this.headers.filter(header => header.checked == true);
        },
    },
    methods: {
        async saveDailyLineTarget() {
            await axios.post('/production-tracking/daily-line-target-setup', this.fields)
                .then(res => {
                    // console.log(res.data)
                    this.fields.style_info_details = [];
                    if (res.data.success === true) {
                        $.notify(res.data.message, 'success');
                        this.getDataLoad()
                        $("#addNewItemModal").modal('hide')
                        this.setEmptyValue()
                    } else {
                        $.notify('Something went wrong.', 'error');
                    }
                })
                .catch(err => {
                    if (err.response.data.success === false) {
                        this.errors = err.response.data.errors
                        $.notify(err.response.data.message, 'error');

                    } else {
                        console.log(err)
                    }
                })
        },
        async getDataLoad() {
            this.loading = true;
            let self = this;
            const {sortBy, sortDesc, page, itemsPerPage} = this.options;
            await axios.get("/production-tracking/daily-line-target-list", {
                params: {
                    search: self.search,
                    columns: self.headers,
                    sortBy: sortBy[0],
                    sortDesc: sortDesc[0],
                    page: page,
                    itemsPerPage: itemsPerPage,
                    filter: this.filter
                },
            })
                .then((response) => {
                    self.tableData = response.data.data;
                    self.qtyCalculation();
                    self.totalDesserts = response.data.total;
                    self.page = response.data.page;
                    self.next_page_url = response.data.next_page_url;
                    self.prev_page_url = response.data.prev_page_url;
                    self.to = response.data.to;
                    self.from = response.data.from;
                    self.currentPage = response.data.currentPage;
                    self.totalPages = response.data.totalPages;
                    self.loading = false;
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        async editDailyTargetSetup(item) {
            // console.log(item)
            this.isTarget = true
            $("#addNewItemModal").modal('show');
            this.itemLoading = true
            this.isEditMode = true;
            this.fields = {
                pt_daily_line_target_id: item.id,
                unit_id: parseInt(item.hr_unit_id),
                target_qty: item.target_qty,
                floor_id: parseInt(item.hr_floor_id),
                line_id: parseInt(item.hr_line_id),
                hour: item.hour,
                act_hour: item.act_hour,
                act_worker: item.act_worker,
                line_Style_smv: item.line_Style_smv,
                production_date: item.production_date,
                number_worker: item.number_worker,
                plan_target: item.plan_target,
                monthly_target: item.monthly_target,
                style_info_details: [],
                totalQty: 0,
                opr_id: String(item.opr_id)

            }
            this.getFloors();
            this.getFloorLines();
            this.itemLoading = false
        },
        async updateDailyLineTarget() {
            await axios.put('/production-tracking/daily-line-target-setup/' + this.fields.pt_daily_line_target_id, this.fields)
                .then(res => {
                    if (res.data.success === true) {
                        $.notify(res.data.message, 'success');
                        this.getDataLoad()
                        this.setEmptyValue()
                        this.isEditMode = false
                        $("#addNewItemModal").modal('hide')
                    } else {
                        $.notify('Something went wrong.', 'error');
                    }
                })
                .catch(err => {
                    if (err.response.data.success === false) {

                        this.errors = err.response.data.errors
                        $.notify(err.response.data.message, 'error');

                    } else {
                        console.log(err)
                    }
                })
        },
        deleteDailyTargetSetup(item) {
            this.dialogDelete = true
            this.itemTempId = item.id
        },
        async deleteConfirm() {
            await axios.delete('/production-tracking/daily-line-target-setup/' + this.itemTempId)
                .then(response => {
                    if (response.data.success == true) {
                        $.notify(response.data.message, "success");
                        this.dialogDelete = false
                        this.getDataLoad()
                    } else {
                        $.notify("Something wrong, please try again!", "error");
                    }
                })
                .catch(err => {
                    $.notify("Something wrong, please try again!", "error");
                    console.log(err);
                })
        },

        addDailyLineTarget(isTarget) {
            // this.isEditMode = false;
            // this.isTarget = isTarget;
            // this.fields.unit_id = "";
            // this.fields.target_qty = "";
            // this.fields.floor_id = "";
            // this.fields.line_id = "";
            // this.fields.hour = "";
            // this.fields.production_date = "";
            // this.fields.prod_qty = "";
            // this.fields.number_worker= "";
            // this.fields.plan_target= "";
            // this.fields.monthly_target= "";
            // this.fields.line_Style_smv = 0;
            // this.fields.act_hour = 0;
            // this.fields.act_worker = 0;
            // this.fields.style_info_details = [
            //     {
            //         stl_id: "",
            //         mr_operation_type_id: "",
            //         status: this.fields.style_info_details.length ? this.fields.style_info_details[0].status : 'In',
            //         order_id: "",
            //         po_id: "",
            //         clr_id: "",
            //         prod_qty: "",
            //         clr_qty: 0,
            //         remainQty: 0,
            //         totalProdQty: 0,
            //         prod_qty_duplicate: 0,
            //         orders: [],
            //         purchase_orders: [],
            //         colors: [],
            //         washing_status: "",
            //     }
            // ]

            $("#addDailyLineTargetModal").modal('show');
        },

        closeDailyLineTargetModal() {
            this.fields.lines_for_target = [];
            
            // $("#addDailyLineTargetModal").modal('hide')
            this.setEmptyValue();
            location.reload();
        },

        _getFloors() {
            this.fields.floor_id = null;
            this.floors = [];
            this.fields.unit_id ?  this.errors.unit_id = [] : null;
            let unit_id =  this.fields.unit_id;
            let opr_id = this.fields.opr_id;
            this.floors = [];
            if (unit_id !== null) {
                axios.post('/production-tracking/get-floors-by-opr-id', {
                    'unit_id': unit_id,
                    'opr_id': opr_id
                })
                    .then(response => {
                        this.floors = response.data
                    })
                    .catch(err => {
                        console.error(err)
                    })
            }
        },


        generate() {
            let unit_id = this.fields.unit_id;
            let opr_id = this.fields.opr_id;
            let prod_date = this.fields.production_date;
            let floor_id = this.fields.floor_id;
            let shift_id = this.fields.shift_id;
            this.fields.lines_for_target = [];

            axios.post('/production-tracking/get-available-lines-for-target', {
                "unit_id": unit_id,
                "opr_id": opr_id,
                "prod_date": prod_date,
                "floor_id": floor_id,
                "shift_id": shift_id
            })
                .then(response => {
                    this.$nextTick(() => {
                        let linesForTarget = response.data;
                        linesForTarget = linesForTarget.map(target => {
                            if (target.day_man_hrs.length > 0) {
                                target.day_man_hrs[0].calcTex = `${target.day_man_hrs[0].hour} x ${target.day_man_hrs[0].worker} = ${target.day_man_hrs[0].worker * target.day_man_hrs[0].hour}`
                                target.day_man_hrs[0].calcResHr = target.day_man_hrs[0].worker * target.day_man_hrs[0].hour;
                                target.day_man_hrs[0].calcResMin = target.day_man_hrs[0].worker * target.day_man_hrs[0].hour * 60;
                            }
                            if (target.night_man_hrs.length > 0) {
                                target.night_man_hrs[0].calcTex = `${target.night_man_hrs[0].hour} x ${target.night_man_hrs[0].worker} = ${target.night_man_hrs[0].worker * target.night_man_hrs[0].hour}`
                                target.night_man_hrs[0].calcResHr = target.night_man_hrs[0].worker * target.night_man_hrs[0].hour;
                                target.night_man_hrs[0].calcResMin = target.night_man_hrs[0].worker * target.night_man_hrs[0].hour * 60;
                            }
                            
                            return target;
                        })
                        this.fields.lines_for_target = linesForTarget;
                    });
                })
                .catch(error => {
                    console.log(error)
                });
        },

        generateLineTarget() {
            let unit_id = this.fields.unit_id;
            let opr_id = this.fields.opr_id;
            let prod_date = this.fields.production_date;
            let floor_id = this.fields.floor_id;
            let lines_for_target = this.fields.lines_for_target;
           
            this.formLoading = true;
            axios.post('/production-tracking/generate-available-lines-for-target', {
                "unit_id": unit_id,
                "opr_id": opr_id,
                "prod_date": prod_date,
                "floor_id": floor_id,
                "lines_for_target": lines_for_target
            })
                .then(response => {
                    this.formLoading = false;
                    // console.log(response.status)
                    // if (response.status == 200) {
                        $.notify(response.data.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 100);
                    // }
                    this.fields.lines_for_target = [];
                    this.getDataLoad()
                    $("#addDailyLineTargetModal").modal('hide')
                    this.setEmptyValue()
                })
                .catch(error => {
                    this.formLoading = false;
                    if (error && error.response && error.response.status == 400) {
                        $.notify(error.response.data.message, 'error');
                    }
                })
        },

        addNew(isTarget) {
            this.isEditMode = false;
            this.isTarget = isTarget;
            this.fields.unit_id = "";
            this.fields.target_qty = "";
            this.fields.floor_id = "";
            this.fields.line_id = "";
            this.fields.hour = "";
            this.fields.production_date = "";
            this.fields.prod_qty = "";
            this.fields.number_worker= "";
            this.fields.plan_target= "";
            this.fields.monthly_target= "";
            this.fields.line_Style_smv = 0;
            this.fields.act_hour = 0;
            this.fields.act_worker = 0;
            this.fields.style_info_details = [
                {
                    stl_id: "",
                    mr_operation_type_id: "",
                    status: this.fields.style_info_details.length ? this.fields.style_info_details[0].status : 'In',
                    order_id: "",
                    po_id: "",
                    clr_id: "",
                    prod_qty: "",
                    clr_qty: 0,
                    remainQty: 0,
                    totalProdQty: 0,
                    prod_qty_duplicate: 0,
                    orders: [],
                    purchase_orders: [],
                    colors: [],
                    washing_status: "",
                }
            ]

            $("#addNewItemModal").modal('show');
        },
        setEmptyValue() {
            this.fields = {
                pt_daily_line_target_id: "",
                unit_id: "",
                target_qty: 0,
                floor_id: "",
                line_id: "",
                hour: 0,
                production_date: this.data.attributes.current_date,
                number_worker: 0,
                plan_target: 0,
                monthly_target: 0,
                style_info_details: [
                    {
                        stl_id: "",
                        mr_operation_type_id: "",
                        status: "",
                        order_id: "",
                        po_id: "",
                        clr_id: "",
                        prod_qty: "",
                        clr_qty: 0,
                        remainQty: 0,
                        totalProdQty: 0,
                        prod_qty_duplicate: 0,
                        orders: [],
                        purchase_orders: [],
                        colors: [],
                        washing_status: "",
                    }
                ],
                totalQty: 0,
            }
        },
        storeStyleInfo() {
            axios.post('/production-tracking/daily-line-target-style-setup', this.fields)
                .then(res => {
                    this.fields.style_info_details = [];
                    if (res.data.success === true) {
                        $.notify(res.data.message, 'success');
                        this.getDataLoad()
                        $("#addNewItemModal").modal('hide')
                        this.setEmptyValue()
                    } else {
                        $.notify('Something went wrong.', 'error');
                    }
                })
                .catch(err => {
                    if (err.response.data.success === false) {
                        this.errors = err.response.data.errors
                        $.notify(err.response.data.message, 'error');

                    } else {
                        console.log(err)
                    }
                })
        },
        setTargetSetup(item, status) {
            // console.log(item, status)
            let flag = 0;
            let oprId = '';
            if(typeof item.line.hr_line_name === 'undefined'){
                flag = 1;
                $.notify('Please select line at first!', 'error');
            }
            let lineName = item.line.hr_line_name.toLowerCase();
            if(lineName.includes('cut')){
                oprId = '1';
                if(status === 'In'){
                    flag = 1;
                    $.notify(`You don't need to store Cutting In.`, 'error');
                } 
            }else if(lineName.includes('sew')){
                oprId = '2';
            }
            if(flag === 0){
                this.isEditMode = false;
                this.itemLoading = true;
                this.isTarget = false;
                $("#addNewItemModal").modal('show');
                axios.get(`/production-tracking/daily-line-target-setup/${item.id}?status=${status}`)
                    .then(async (response) => {
                        // console.log(response.data)
                        let dailyLineTarget = response.data.dailyLineTarget
                        this.fields.item = item;
                        this.fields.pt_daily_line_target_id = parseInt(item.id)
                        this.fields.unit_id = parseInt(dailyLineTarget.hr_unit_id)
                        this.fields.target_qty = dailyLineTarget.target_qty
                        this.fields.floor_id = parseInt(dailyLineTarget.hr_floor_id)
                        this.fields.line_id = parseInt(dailyLineTarget.hr_line_id)
                        this.fields.hour = dailyLineTarget.hour
                        this.fields.act_hour = dailyLineTarget.act_hour
                        this.fields.act_worker = dailyLineTarget.act_worker
                        this.fields.line_Style_smv = dailyLineTarget.line_Style_smv
                        this.fields.number_worker = dailyLineTarget.number_worker
                        this.fields.plan_target = dailyLineTarget.plan_target
                        this.fields.monthly_target = dailyLineTarget.monthly_target
                        this.fields.production_date = dailyLineTarget.production_date
                        if (response.data.target_details.length) {
                            this.fields.style_info_details = response.data.target_details
                        } else {
                            this.fields.style_info_details = [
                                {
                                    stl_id: "",
                                    mr_operation_type_id: oprId,
                                    status: status,
                                    order_id: "",
                                    po_id: "",
                                    clr_id: "",
                                    clr_qty: 0,
                                    remainQty: 0,
                                    totalProdQty: 0,
                                    prod_qty_duplicate: 0,
                                    orders: [],
                                    purchase_orders: [],
                                    colors: [],
                                    washing_status: "",
                                    prod_qty: 0,
                                }
                            ]
                        }
                        this.itemLoading = false;
                    })
            }
        },
        showHideColumn(text) {
            return this.headers.find(header => header.text == text).checked
        },
        getFloors() {
            this.fields.unit_id ?  this.errors.unit_id = [] : null;
            let unit_id =  this.fields.unit_id;
            this.floors = [];
            if (unit_id !== null) {
                axios.get('/production-tracking/floors?unit_id=' + unit_id)
                    .then(response => {
                        this.floors = response.data
                    })
                    .catch(err => {
                        console.error(err)
                    })
            }
        },
        getFloorLines() {
            this.fields.floor_id ?  this.errors.floor_id = [] : null
            let floor_id = this.fields.floor_id;
            this.lines = [];
            axios.get('/production-tracking/floor-lines?floor_id=' + floor_id)
                .then(response => {
                    this.lines = response.data
                })
                .catch(err => {
                    console.error(err)
                })
        },
       
        disableButton(message)
        { 
            $.notify(message, "error");      
        },
        qtyCalculation()
        { 
            Object.values(this.tableData).forEach((item) =>
            {
            item.totalOutputQty = item.daily_productions.reduce((total, style_info_detail) => parseInt(total) + parseInt((style_info_detail.prod_qty && style_info_detail.status == 'Out') ? style_info_detail.prod_qty : 0), 0);  
            item.totalInputQty = item.daily_productions.reduce((total, style_info_detail) => parseInt(total) + parseInt((style_info_detail.prod_qty && style_info_detail.status == 'In') ? style_info_detail.prod_qty : 0), 0);
            // item.editDeleteStatus = item.totalOutputQty>0 || item.totalInputQty>0? true : false;
            item.editDeleteStatus = false;
            });
          
        }
    }
}
</script>

<style scoped>
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}

.modal-content {
    left: 10% !important;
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
    }
</style>

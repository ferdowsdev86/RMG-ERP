<template>
    <div>
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Production Tracking</a>
                </li>
                <li class="active">Daily Production List</li>
                <li class="top-nav-btn">
                    <a href="javascript:void(0)" @click="goToReportPage()" class="btn btn-sm btn-primary"
                       title="Add New Daily Line Target Setup">
                        <i class="fa fa-file mr-2"></i>Report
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
                                                Daily Production List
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
<!--                                                <div class="mx-2" style="max-width: 10%">-->
<!--                                                    <input-->
<!--                                                        v-model="filter.unit_name"-->
<!--                                                        class="report_date form-control font-weight-bolder"-->
<!--                                                        placeholder="Unit"-->
<!--                                                        autocomplete="off"-->
<!--                                                        @input="getDataLoad"-->
<!--                                                    />-->
<!--                                                </div>-->
<!--                                                <div>-->
<!--                                                    <input-->
<!--                                                        style="min-width: 150px;max-width: 150px"-->
<!--                                                        v-model="filter.production_date"-->
<!--                                                        type="text"-->
<!--                                                        class="form-control font-weight-bolder"-->
<!--                                                        placeholder="Form Date"-->
<!--                                                        autocomplete="off"-->
<!--                                                        onfocus="(this.type='date')"-->
<!--                                                        onblur="(this.type='text')"-->
<!--                                                        @input="getDataLoad"-->
<!--                                                    />-->
<!--                                                </div>-->
                                                <v-spacer></v-spacer>
                                                <v-text-field style="max-width: 20%" class="search-modify"
                                                              v-model="search"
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
                                                            width="4%"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <span>SL</span>
                                                        </th>
                                                        <th v-if="showHideColumn('Unit Name')"
                                                            width="10%"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <div class="d-flex justify-content-center">
                                                                <input
                                                                    v-model="filter.unit_name"
                                                                    class="report_date form-control font-weight-bolder w-75"
                                                                    placeholder="Unit"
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
                                                        <th width="8%" v-if="showHideColumn('Lines')"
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
                                                                class="form-group d-flex justify-content-center position-relative my-auto">
                                                                <span
                                                                    @click="filter.production_date = ''; getDataLoad()"
                                                                    role="button" class="position-absolute text-muted"
                                                                    style="top: 5px;left: 8px"><i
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
                                                        </th>
                                                        <th v-if="showHideColumn('Production Qty')"
                                                            width="7%"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <input
                                                                v-model="filter.prod_qty"
                                                                class="report_date form-control font-weight-bolder"
                                                                placeholder="Qty"
                                                                autocomplete="off"
                                                                @input="getDataLoad"
                                                            />
                                                        </th>
                                                        <th v-if="showHideColumn('Operation Type')"
                                                            width="8%"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <input
                                                                v-model="filter.operation_type"
                                                                class="report_date form-control font-weight-bolder"
                                                                placeholder="type"
                                                                autocomplete="off"
                                                                @input="getDataLoad"
                                                            />
                                                        </th>
                                                        <th v-if="showHideColumn('Status')"
                                                            width="7%"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <input
                                                                v-model="filter.status"
                                                                class="report_date form-control font-weight-bolder"
                                                                placeholder="Status"
                                                                autocomplete="off"
                                                                @input="getDataLoad"
                                                            />
                                                        </th>
                                                        <th v-if="showHideColumn('Style')"
                                                            width="12%"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <input
                                                                v-model="filter.style"
                                                                class="report_date form-control font-weight-bolder"
                                                                placeholder="Style"
                                                                autocomplete="off"
                                                                @input="getDataLoad"
                                                            />
                                                        </th>
                                                        <th v-if="showHideColumn('Order')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <input
                                                                v-model="filter.order"
                                                                class="report_date form-control font-weight-bolder"
                                                                placeholder="Order No"
                                                                autocomplete="off"
                                                                @input="getDataLoad"
                                                            />
                                                        </th>
                                                        <th v-if="showHideColumn('PO No')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <input
                                                                v-model="filter.po"
                                                                class="report_date form-control font-weight-bolder"
                                                                placeholder="PO No"
                                                                autocomplete="off"
                                                                @input="getDataLoad"
                                                            />
                                                        </th>
                                                        <th v-if="showHideColumn('Color')"
                                                            class="text-center v-data-table__divider"
                                                            scope="col"
                                                        >
                                                            <input
                                                                v-model="filter.color"
                                                                class="report_date form-control font-weight-bolder"
                                                                placeholder="Color"
                                                                autocomplete="off"
                                                                @input="getDataLoad"
                                                            />
                                                        </th>
                                                        <!--                                                        <th-->
                                                        <!--                                                            class="text-center v-data-table__divider"-->
                                                        <!--                                                            scope="col"-->
                                                        <!--                                                        >-->
                                                        <!--                                                            <span>Actions</span>-->
                                                        <!--                                                        </th>-->
                                                    </tr>
                                                    </thead>
                                                </template>

                                                <template #item.index="{ item }">
                                                    {{ tableData.indexOf(item) + 1 }}
                                                </template>
                                            </v-data-table>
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
        </div>
    </div>
</template>

<script>

export default {
    name: "DailyProductionList",
    data() {
        return {
            fields: {
                pt_daily_line_target_id: "",
                unit_id: "",
                target_qty: 0,
                floor_id: "",
                line_id: "",
                hour: 0,
                production_date: "",
                style_info_details: [
                    {
                        stl_id: "",
                        type: "",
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
                    }
                ],
                totalQty: 0,
            },
            search: "",
            options: {},
            loading: true,
            totalDesserts: 0,
            headers: [
                {
                    text: "SL",
                    align: "center",
                    sortable: false,
                    value: "index",
                    divider: true,
                    width: "10%",
                    checked: true,
                },
                {
                    text: "Unit Name",
                    value: "unit.hr_unit_short_name",
                    align: "center",
                    //   width: "20%",
                    filterable: true,
                    divider: true,
                    checked: true
                },
                {
                    text: "Floor",
                    value: "daily_line_target.floor.hr_floor_name",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                    checked: true
                },
                {
                    text: "Lines",
                    value: "daily_line_target.line.hr_line_name",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                    checked: true
                },
                {
                    text: "Production Date",
                    value: "daily_line_target.production_date",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                    checked: true
                },
                {
                    text: "Production Qty",
                    value: "prod_qty",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                    checked: true
                },
                {
                    text: "Operation Type",
                    value: "operation_type.opr_name",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                    checked: true
                },
                {
                    text: "Status",
                    value: "status",
                    align: "center",
                    filterable: true,
                    sortable: false,
                    divider: true,
                    checked: true
                },
                {
                    text: "Style",
                    value: "style.stl_no",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                    checked: true
                },
                {
                    text: "Order",
                    value: "order.order_code",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                    checked: true
                },
                {
                    text: "PO No",
                    value: "purchase_order.po_no",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                    checked: true
                },
                {
                    text: "Color",
                    value: "material_color.clr_name",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                    checked: true
                },

                // {
                //     text: "Actions",
                //     value: "actions",
                //     width: "15%",
                //     align: "center",
                //     sortable: false,
                //     divider: true
                // },
            ],
            tableData: [],
            filter: {
                unit_name: "",
                floor: "",
                lines: "",
                production_date: "",
                status: "",
                operation_type: "",
                color: "",
                style: "",
                order: "",
                po: "",
                prod_qty: ""
            }
        }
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
        totalQty() {
            return this.fields.style_info_details.reduce((total, style_info_detail) => parseInt(total) + parseInt(style_info_detail.prod_qty ? style_info_detail.prod_qty : 0), 0)
        },
        filterHeader() {
            return this.headers.filter(header => header.checked == true);
        },
    },
    methods: {
        async getDataLoad() {
            this.loading = true;
            let self = this;
            const {sortBy, sortDesc, page, itemsPerPage} = this.options;
            await axios.get("/production-tracking/daily-production-list-data", {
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
        goToReportPage() {
            window.location = `${window.location.origin}/production-tracking/daily-production-list-report?search=${this.search}&filter=${JSON.stringify(this.filter)}`
        },
        showHideColumn(text) {
            return this.headers.find(header => header.text == text).checked
        },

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
</style>

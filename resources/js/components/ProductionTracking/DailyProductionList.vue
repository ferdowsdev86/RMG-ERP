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
                    <a href="/production-tracking/daily-line-target-setup" class="btn btn-sm btn-primary"
                       title="Add New Daily Production">
                        <i class="fa fa-plus"></i>
                    </a>
                    <!-- <a href="javascript:void(0)" @click="exportExcelDailyReport('pdf')" class="btn btn-sm btn-secondary"
                       title="Get table wise PDF">
                        <i class="fa fa-file-pdf-o mr-2"></i>PDF
                    </a> -->
                    <a href="javascript:void(0)" @click="exportExcelDailyReport('excel')" class="btn btn-sm btn-warning"
                       title="Get table wise excel">
                        <i class="fa fa-file-excel-o mr-2"></i>Excel
                    </a>
                    <a href="javascript:void(0)" @click="goToReportPage()" class="btn btn-sm btn-success"
                       title="To get full Report">
                        <i class="fa fa-file mr-2"></i>Color Wise Report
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
                                                <div class="row">
                                                    <div class="col-2"><h6>Daily Production List</h6></div>
                                                    <div class="col-2">
                                                        <div class="ml-3 dropdown">
                                                    <button class="btn btn-sm btn-outline-success dropdown-toggle"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                        Table Columns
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
                                                   </div>
                                                   <div class="col-2">
                                                    <div class="form-group m-0 has-float-label select-search-group">
                                                        <v-select v-model="filter.unit_name"
                                                                  :options="units"
                                                                  label="hr_unit_short_name"
                                                                  :reduce="hr_unit_short_name => hr_unit_short_name.hr_unit_short_name"
                                                                  id="unit_id"
                                                                  placeholder="Search Unit.."
                                                                  @input="getDataLoad"
                                                        >
                                                            <template slot="no-options">
                                                                Search Unit ...
                                                            </template>
                                                        </v-select>
                                                        <label for="unit_id">Unit</label>
                                                    </div>

                                                   </div>
                                                    <div class="col-2">
                                                        <div class="form-group m-0 has-float-label">
                                                        <input
                                                            v-model="filter.from_production_date"
                                                            type="text"
                                                            class="form-control font-weight-bolder"
                                                            placeholder="From Production Date"
                                                            autocomplete="off"
                                                            onfocus="(this.type='date')"
                                                            onblur="(this.type='text')"
                                                            @input="dateFilter()"
                                                            id="from-production-date"
                                                        />
                                                        <label for="from-production-date">From Production Date</label>
                                                    </div>
                                                    </div>
                                                    <div class="col-2">
                                                        <div class="form-group m-0 has-float-label">
                                                        <input
                                                            v-model="filter.to_production_date"
                                                            type="text"
                                                            class="form-control font-weight-bolder"
                                                            placeholder="To Production Date"
                                                            autocomplete="off"
                                                            onfocus="(this.type='date')"
                                                            onblur="(this.type='text')"
                                                            @input="dateFilter()"
                                                            id="to-production-date"
                                                        />
                                                        <label for="to-production-date">To Production Date</label>
                                                    </div>
                                                    </div>
                                                    <div class="col-2">
                                                    <v-text-field  class="search-modify"
                                                              v-model="search"
                                                              append-icon="mdi-magnify"
                                                              label="Search" single-line hide-details>
                                                    </v-text-field>
                                                    </div>
                                                </div>
                                                <!-- Daily Production List
                                                <div class="ml-3 dropdown">
                                                    <button class="btn btn-sm btn-outline-success dropdown-toggle"
                                                            type="button" data-toggle="dropdown" aria-expanded="false">
                                                        Table Columns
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
                                                <div class="mx-2" style="max-width: 10%">
                                                    <div class="form-group m-0 has-float-label">
                                                        <input
                                                            v-model="filter.unit_name"
                                                            class="report_date form-control font-weight-bolder"
                                                            placeholder="Unit"
                                                            autocomplete="off"
                                                            id="unit-filter"
                                                            @input="getDataLoad"
                                                        />
                                                        <label for="unit-filter">Unit</label>
                                                    </div>

                                                </div>
                                                <div>
                                                    <div class="form-group m-0 has-float-label">
                                                        <input
                                                            style="min-width: 150px;max-width: 150px"
                                                            v-model="filter.from_production_date"
                                                            type="text"
                                                            class="form-control font-weight-bolder"
                                                            placeholder="From Production Date"
                                                            autocomplete="off"
                                                            onfocus="(this.type='date')"
                                                            onblur="(this.type='text')"
                                                            @input="dateFilter()"
                                                            id="from-production-date"
                                                        />
                                                        <label for="from-production-date">From Production Date</label>
                                                    </div>
                                                </div>
                                                <div class="mx-2">
                                                    <div class="form-group m-0 has-float-label">
                                                        <input
                                                            style="min-width: 150px;max-width: 150px"
                                                            v-model="filter.to_production_date"
                                                            type="text"
                                                            class="form-control font-weight-bolder"
                                                            placeholder="To Production Date"
                                                            autocomplete="off"
                                                            onfocus="(this.type='date')"
                                                            onblur="(this.type='text')"
                                                            @input="dateFilter()"
                                                            id="to-production-date"
                                                        />
                                                        <label for="to-production-date">To Production Date</label>
                                                    </div>
                                                </div>
                                                <div class="mr-2" style="min-width: 12%;">
                                                    <div class="form-group m-0 has-float-label select-search-group">
                                                        <v-select v-model="filter.mr_operation_type_id"
                                                                  :options="operation_types"
                                                                  label="opr_name"
                                                                  :reduce="operation_type=>operation_type.opr_id"
                                                                  id="mr_operation_type_id"
                                                                  placeholder="Search operation type..."
                                                                  @input="getDataLoad"
                                                        >
                                                            <template slot="no-options">
                                                                Search type ...
                                                            </template>
                                                        </v-select>
                                                        <label for="mr_operation_type_id">Operation Type</label>
                                                    </div>
                                                </div>
                                                <div class="" style="min-width: 12%;">
                                                    <div class="form-group m-0 has-float-label select-search-group">
                                                        <v-select v-model="filter.status"
                                                                  :options="['In','Out']"
                                                                  label="status"
                                                                  :reduce="status=>status"
                                                                  placeholder="Search status ..."
                                                                  @input="getDataLoad"
                                                                  id="filter-status">
                                                            <template slot="no-options">
                                                                Search status ...
                                                            </template>
                                                        </v-select>
                                                        <label for="filter-status">Status</label>
                                                    </div>
                                                </div>

                                                <button @click="resetFilter"
                                                        class="btn btn-sm btn-outline-success ml-md-4"><i
                                                    class="fa fa-refresh"></i></button>
                                                <v-spacer></v-spacer>
                                                <v-text-field style="max-width: 20%" class="search-modify"
                                                              v-model="search"
                                                              append-icon="mdi-magnify"
                                                              label="Search" single-line hide-details></v-text-field> -->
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
                                                                placeholder="Type"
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
                                                <template #item.status="{ item }">
                                                    <span class="badge"
                                                          :class="item.status== 'In' ? 'badge-primary px-3' : 'badge-warning px-2'">{{
                                                            item.status
                                                        }}</span>
                                                </template>
                                                <template #footer="{ props: { headers } }" class="border-top">
                                                    <tfoot class="v-data-table-footer text-center">
                                                    <tr>
                                                        <th v-if="showHideColumn('SL')"
                                                            width="4%"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                        </th>
                                                        <th v-if="showHideColumn('Unit Name')"
                                                            width="10%"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                            <div class="d-flex justify-content-center">

                                                            </div>
                                                        </th>
                                                        <th v-if="showHideColumn('Floor')"
                                                            width="10%"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                            <div class="d-flex justify-content-center">

                                                            </div>
                                                        </th>
                                                        <th width="8%" v-if="showHideColumn('Lines')"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                            <div class="d-flex justify-content-center">
                                                                <input
                                                                    v-model="filter.lines"
                                                                    class=" form-control font-weight-bolder text-center w-75 border-0"
                                                                    autocomplete="off"
                                                                    @input="getDataLoad"
                                                                />
                                                            </div>
                                                        </th>
                                                        <th v-if="showHideColumn('Production Date')"
                                                            class="text-center border-top"
                                                            scope="col"
                                                            width="12%"
                                                        >
                                                            Total Production Qty
                                                        </th>
                                                        <th v-if="showHideColumn('Production Qty')"
                                                            width="7%"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                            {{ totalQty }}
                                                        </th>
                                                        <th v-if="showHideColumn('Operation Type')"
                                                            width="8%"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                        </th>
                                                        <th v-if="showHideColumn('Status')"
                                                            width="7%"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                        </th>
                                                        <th v-if="showHideColumn('Style')"
                                                            width="12%"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                        </th>
                                                        <th v-if="showHideColumn('Order')"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                        </th>
                                                        <th v-if="showHideColumn('PO No')"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >

                                                        </th>
                                                        <th v-if="showHideColumn('Color')"
                                                            class="text-center border-top"
                                                            scope="col"
                                                        >
                                                        </th>
                                                        <!--                                                        <th-->
                                                        <!--                                                            class="text-center v-data-table__divider"-->
                                                        <!--                                                            scope="col"-->
                                                        <!--                                                        >-->
                                                        <!--                                                            <span>Actions</span>-->
                                                        <!--                                                        </th>-->
                                                    </tr>
                                                    </tfoot>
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
    props: ['attributes'],
    data() {
        return {
            fields: {
                pt_daily_line_target_id: "",
                unit_id: "",
                target_qty: 0,
                floor_id: "",
                line_id: "",
                opr_id: "",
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
                prod_qty: "",
                from_production_date: "",
                to_production_date: "",
                mr_operation_type_id: ""
            },
            operation_types: this.attributes.operation_types,
            units: this.attributes.units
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
            return this.tableData.reduce((total, {prod_qty}) => parseInt(total) + parseInt(prod_qty), 0)
        },
        filterHeader() {
            return this.headers.filter(header => header.checked == true);
        },
    },
    methods: {
        dateFilter() {
            if (this.filter.from_production_date && this.filter.to_production_date) {
                this.getDataLoad()
            }
        },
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
            if(this.filter.unit_name ==="")
            {
                $.notify("Please Select Unit!", "error");
            }
            else if (this.filter.from_production_date==="")
            {
                $.notify("Please Select From Date!", "error");
            }
            else if (this.filter.to_production_date==="")
            {
                $.notify("Please Select To Date!", "error");
            }
            else
            {
                window.location = `${window.location.origin}/production-tracking/daily-production-list-report?search=${this.search}&filter=${JSON.stringify(this.filter)}`;
            }
           
        },
        exportExcelDailyReport(type = 'excel') {
            window.location = `${window.location.origin}/production-tracking/daily-production-list-export-excel?search=${this.search}&filter=${JSON.stringify(this.filter)}&filterHeader=${JSON.stringify(this.filterHeader)}&type=${type}`
        },
        showHideColumn(text) {
            return this.headers.find(header => header.text == text).checked
        },
        resetFilter() {
            this.filter = {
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
                prod_qty: "",
                from_production_date: "",
                to_production_date: "",
                mr_operation_type_id: ""
            };
            this.getDataLoad();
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

.vs__dropdown-toggle {
    height: 35px !important;
}
</style>

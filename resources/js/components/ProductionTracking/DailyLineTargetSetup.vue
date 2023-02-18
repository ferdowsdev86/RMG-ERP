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
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary" title="Add New Daily Line Target Setup"
                       @click="addNew(true)">
                        <i class="fa fa-plus"></i> Add New Sewing Daily Line Target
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
                                                Sewing Daily Line Target Setup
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
                                                                class="form-group position-relative my-auto">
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
                                                    <a href="#" @click.prevent="setTargetSetup(item,'In')">
                                                    <span class="font-weight-bold">{{
                                                            item.daily_productions.reduce((total, style_info_detail) => parseInt(total) + parseInt((style_info_detail.prod_qty && style_info_detail.status == 'In') ? style_info_detail.prod_qty : 0), 0)
                                                        }}</span>
                                                    </a>

                                                </template>
                                                <template #item.totalOutQty="{ item }">
                                                    <a href="#" @click.prevent="setTargetSetup(item,'Out')">
                                                    <span class="font-weight-bold">{{
                                                            item.daily_productions.reduce((total, style_info_detail) => parseInt(total) + parseInt((style_info_detail.prod_qty && style_info_detail.status == 'Out') ? style_info_detail.prod_qty : 0), 0)
                                                        }}</span>
                                                    </a>

                                                </template>
                                                <template #item.orders="{ item }">
                                                    <ol>
                                                        <li class="text-left"
                                                            v-for="(orderInfo, orderIndex) in item.daily_productions"
                                                            :key="orderIndex">
                                                            {{ orderInfo.order.order_code }} &#x2192;
                                                            <small>{{ orderInfo.style.stl_no }}</small>
                                                        </li>
                                                    </ol>

                                                </template>

                                                <template #item.po="{ item }">

                                                    <ol>
                                                        <li class="text-left"
                                                            v-for="(poInfo, poIndex) in item.daily_productions"
                                                            :key="poIndex">
                                                            {{ poInfo.purchase_order.po_no }} &#x2192;
                                                            <small>{{ poInfo.order.order_code }}</small>
                                                        </li>
                                                    </ol>

                                                </template>

                                                <template #item.colors="{ item }">

                                                    <ol>
                                                        <li class="text-left"
                                                            v-for="(colorInfo, colorIndex) in item.daily_productions"
                                                            :key="colorIndex">
                                                            {{ colorInfo.material_color.clr_name }} &#x2192;
                                                            <small>{{ colorInfo.purchase_order.po_no }}</small>
                                                        </li>
                                                    </ol>

                                                </template>

                                                <template #item.prod_qty_info="{ item }">
                                                    <ol>
                                                        <li class="text-left"
                                                            v-for="(achieveQty, prod_qty_Index) in item.daily_productions"
                                                            :key="prod_qty_Index">
                                                            {{ achieveQty.prod_qty }} &#x2192;
                                                            <small>{{ achieveQty.material_color.clr_name }}</small>
                                                        </li>
                                                    </ol>

                                                </template>
                                                <template v-slot:item.actions="{ item }">
                                                    <a class="btn btn-xs btn-secondary text-white"
                                                       title="Edit Daily Line target"
                                                       @click="editDailyTargetSetup(item, tableData.indexOf(item))"><i
                                                        class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                    <a class="btn btn-xs btn-danger text-white"
                                                       title="Delete Daily Line target"
                                                       @click="deleteDailyTargetSetup(item, tableData.indexOf(item))"><i
                                                        class="fa fa-trash"></i></a>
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

            <!--        Modal start-->

            <!-- add item modal -->
            <div id="addNewItemModal" data-keyboard="false" data-backdrop="static" tabindex="-1"
                 aria-labelledby="right_modal_navbar" class="modal right fade" style="padding-right: 8px;"
                 aria-modal="true" role="dialog">
                <form
                    @submit.prevent="isEditMode ? updateDailyLineTarget() :(isTarget ? saveDailyLineTarget() : storeStyleInfo())">
                    <div role="document" class="modal-dialog modal-dialog-right-full">
                        <div class="modal-content" style="padding-right: 160px">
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
                                        <div v-if="isTarget" class="row mb-4">
                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label">
                                                    <input
                                                        type="date"
                                                        v-model="fields.production_date"
                                                        class="report_date datepicker form-control"
                                                        id="production_date"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                        @change="errors.production_date = []"
                                                        required
                                                    />
                                                    <label for="from_date">Production Date <span
                                                        class="text-danger">*</span></label>
                                                    <small v-if="errors.production_date"
                                                           class="text-danger">{{
                                                            errors.production_date[0]
                                                        }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select required v-model="fields.unit_id" :options="hr_units"
                                                              label="hr_unit_short_name" @input="getFloors"
                                                              :reduce="unit=>unit.hr_unit_id" id="unit_id"
                                                              placeholder="Type to search unit ...">
                                                        <template slot="no-options">
                                                            Type to search unit ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_id">Unit <span
                                                        class="text-danger">*</span></label>
                                                    <small v-if="errors.unit_id"
                                                           class="text-danger">{{ errors.unit_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select required v-model="fields.floor_id" :options="floors"
                                                              label="hr_floor_name" @input="getFloorLines"
                                                              :reduce="floor=>floor.hr_floor_id" id="unit_floor"
                                                              placeholder="Type to search unit floor ...">
                                                        <template slot="no-options">
                                                            Type to search unit floor ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_floor">Unit Floors <span
                                                        class="text-danger">*</span></label>
                                                    <small v-if="errors.floor_id"
                                                           class="text-danger">{{ errors.floor_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select required v-model="fields.line_id" :options="lines"
                                                              label="hr_line_name"
                                                              :reduce="line=>line.hr_line_id" id="unit_lines"
                                                              @input="errors.line_id = []"
                                                              placeholder="Type to search unit lines ...">
                                                        <template slot="no-options">
                                                            Type to search unit lines ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_lines">Unit lines <span
                                                        class="text-danger">*</span></label>
                                                    <small v-if="errors.line_id"
                                                           class="text-danger">{{ errors.line_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label">
                                                    <input
                                                        type="number"
                                                        v-model="fields.hour"
                                                        class="form-control"
                                                        id="hour"
                                                        min="1"
                                                        @input="errors.hour =[]"
                                                        required
                                                    />
                                                    <label for="hour">Hour <span
                                                        class="text-danger">*</span></label>
                                                    <small v-if="errors.hour" class="text-danger">{{
                                                            errors.hour[0]
                                                        }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label">
                                                    <input
                                                        type="number"
                                                        v-model="fields.target_qty"
                                                        class="form-control"
                                                        id="target_qty"
                                                        min="1"
                                                        @input="errors.target_qty =[]"
                                                        required
                                                    />
                                                    <label for="target_qty">Target Quantity <span
                                                        class="text-danger">*</span></label>
                                                    <small v-if="errors.target_qty"
                                                           class="text-danger">{{ errors.target_qty[0] }}</small>
                                                </div>
                                            </div>

                                        </div>
                                        <div v-else class="">
                                            <div class="row mt-3 border-bottom"
                                                 v-for="(style_info, index) in fields.style_info_details" :key="index">
                                                <div class="col-sm-12 col-md-11">
                                                    <div class="row">
                                                        <div class="col-sm-12 col-md-6 px-1">
                                                            <div
                                                                class="form-group m-0 has-float-label select-search-group">
                                                                <v-select v-model="style_info.mr_operation_type_id"
                                                                          :options="operation_types"
                                                                          label="opr_name"
                                                                          :reduce="operation_type=>operation_type.opr_id"
                                                                          id="mr_operation_type_id"
                                                                          placeholder="Type to search type ..."
                                                                          required
                                                                          @input="setWashingType(style_info,index)"
                                                                >
                                                                    <template slot="no-options">
                                                                        Type to search type ...
                                                                    </template>
                                                                </v-select>
                                                                <label for="mr_operation_type_id">Operation Type <span
                                                                    class="text-danger">*</span></label>
                                                                <small
                                                                    v-if="errors[`style_info_details.${index}.mr_operation_type_id`]"
                                                                    class="text-danger">{{
                                                                        errors[`style_info_details.${index}.mr_operation_type_id`][0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div v-if="checkIsWash(style_info)"
                                                             class="col-sm-12 col-md-6 my-auto">
                                                            <div
                                                                class="form-group d-flex my-auto">
                                                                <label>Washing Status : </label>
                                                                <div class="ml-3">
                                                                    <div class="form-check form-check-inline">
                                                                        <input v-model="style_info.washing_status"
                                                                               class="form-check-input" type="radio"
                                                                               id="Send" value="Send" checked
                                                                               style="pointer-events: none;">
                                                                        <label class="form-check-label">Send</label>
                                                                    </div>
                                                                    <div class="form-check form-check-inline">
                                                                        <input v-model="style_info.washing_status"
                                                                               class="form-check-input" type="radio"
                                                                               id="Received" value="Received"
                                                                               style="pointer-events: none;">
                                                                        <label class="form-check-label">Received</label>
                                                                    </div>
                                                                </div>
                                                                <!--                                                                <v-select v-model="style_info.washing_status"-->
                                                                <!--                                                                          :options="['Send','Received']"-->
                                                                <!--                                                                          label="order_code"-->
                                                                <!--                                                                          :reduce="status=>status"-->
                                                                <!--                                                                          placeholder="Type to Status ..."-->
                                                                <!--                                                                          required-->
                                                                <!--                                                                          @input=" errors[`style_info_details.${index}.status`]=[]">-->
                                                                <!--                                                                    <template slot="no-options">-->
                                                                <!--                                                                        Type to search Status ...-->
                                                                <!--                                                                    </template>-->
                                                                <!--                                                                </v-select>-->

                                                                <small
                                                                    v-if="errors[`style_info_details.${index}.washing_status`]"
                                                                    class="text-danger">{{
                                                                        errors[`style_info_details.${index}.washing_status`][0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div v-else class="col-sm-12 col-md-6 my-auto">
                                                            <div
                                                                class="form-group d-flex my-auto">
                                                                <label>Status : </label>
                                                                <div class="ml-3">
                                                                    <div class="form-check form-check-inline">
                                                                        <input v-model="style_info.status"
                                                                               class="form-check-input" type="radio"
                                                                               id="In" value="In"
                                                                               style="pointer-events: none;">
                                                                        <label class="form-check-label">In</label>
                                                                    </div>
                                                                    <div class="form-check form-check-inline">
                                                                        <input v-model="style_info.status"
                                                                               class="form-check-input" type="radio"
                                                                               id="Out" value="Out"
                                                                               style="pointer-events: none;">
                                                                        <label class="form-check-label">Out</label>
                                                                    </div>

                                                                </div>
                                                                <small
                                                                    v-if="errors[`style_info_details.${index}.washing_status`]"
                                                                    class="text-danger">{{
                                                                        errors[`style_info_details.${index}.washing_status`][0]
                                                                    }}</small>
                                                            </div>
                                                            <!--                                                            <div-->
                                                            <!--                                                                class="form-group m-0 has-float-label select-search-group">-->
                                                            <!--                                                                <v-select v-model="style_info.status"-->
                                                            <!--                                                                          :options="['In','Out']"-->
                                                            <!--                                                                          label="order_code"-->
                                                            <!--                                                                          :reduce="status=>status"-->
                                                            <!--                                                                          placeholder="Type to Status ..."-->
                                                            <!--                                                                          required-->
                                                            <!--                                                                          disabled-->
                                                            <!--                                                                          @input=" errors[`style_info_details.${index}.status`]=[]">-->
                                                            <!--                                                                    <template slot="no-options">-->
                                                            <!--                                                                        Type to search Status ...-->
                                                            <!--                                                                    </template>-->
                                                            <!--                                                                </v-select>-->
                                                            <!--                                                                <label for="orders">Status <span-->
                                                            <!--                                                                    class="text-danger">*</span></label>-->
                                                            <!--                                                                <small-->
                                                            <!--                                                                    v-if="errors[`style_info_details.${index}.status`]"-->
                                                            <!--                                                                    class="text-danger">{{-->
                                                            <!--                                                                        errors[`style_info_details.${index}.status`][0]-->
                                                            <!--                                                                    }}</small>-->
                                                            <!--                                                            </div>-->
                                                        </div>
                                                        <div class="col-sm-12 col-md-6 px-1">
                                                            <div
                                                                class="form-group m-0 has-float-label select-search-group">
                                                                <v-select v-model="style_info.stl_id"
                                                                          :options="mr_styles"
                                                                          label="stl_no"
                                                                          @input="getOrders(style_info,index)"
                                                                          :reduce="mr_style=>mr_style.stl_id"
                                                                          id="stl_id"
                                                                          placeholder="Type to search style ..."
                                                                          required
                                                                >
                                                                    <template slot="no-options">
                                                                        Type to search style ...
                                                                    </template>
                                                                </v-select>
                                                                <label for="stl_id">Styles <span
                                                                    class="text-danger">*</span></label>
                                                                <small
                                                                    v-if="errors[`style_info_details.${index}.stl_id`]"
                                                                    class="text-danger">{{
                                                                        errors[`style_info_details.${index}.stl_id`][0]
                                                                    }}</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-6 px-1">
                                                            <div
                                                                class="form-group m-0 has-float-label select-search-group">
                                                                <v-select v-model="style_info.order_id"
                                                                          :disabled="style_info.orders.length === 0"
                                                                          :options="style_info.orders"
                                                                          label="order_code"
                                                                          @input="getPO(style_info,index)"
                                                                          :reduce="order=>order.order_id"
                                                                          id="orders"
                                                                          placeholder="Type to order ..."
                                                                          required>
                                                                    <template slot="no-options">
                                                                        Type to search order ...
                                                                    </template>
                                                                </v-select>
                                                                <label for="orders">Orders <span
                                                                    class="text-danger">*</span></label>
                                                                <small
                                                                    v-if="errors[`style_info_details.${index}.order_id`]"
                                                                    class="text-danger">{{
                                                                        errors[`style_info_details.${index}.order_id`][0]
                                                                    }}</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-6 px-1">
                                                            <div
                                                                class="form-group m-0 has-float-label select-search-group">
                                                                <v-select v-model="style_info.po_id"
                                                                          :disabled="style_info.purchase_orders.length === 0"
                                                                          :options="style_info.purchase_orders"
                                                                          label="po_no"
                                                                          @input="getColorsAndSizes(style_info,index)"
                                                                          :reduce="purchase_order=>purchase_order.po_id"
                                                                          id="orders" placeholder="Type to po ..."
                                                                          required>
                                                                    <template slot="no-options">
                                                                        Type to search po ...
                                                                    </template>
                                                                </v-select>
                                                                <label for="orders">PO <span
                                                                    class="text-danger">*</span></label>
                                                                <small
                                                                    v-if="errors[`style_info_details.${index}.po_id`]"
                                                                    class="text-danger">{{
                                                                        errors[`style_info_details.${index}.po_id`][0]
                                                                    }}</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-6 px-1">
                                                            <div
                                                                class="form-group m-0 has-float-label select-search-group">
                                                                <v-select v-model="style_info.clr_id"
                                                                          :disabled="style_info.colors.length === 0"
                                                                          :options="style_info.colors"
                                                                          label="clr_name"
                                                                          @input="getPoQtyColorWise(style_info,index)"
                                                                          :reduce="material_color=>material_color.clr_id"
                                                                          id="colors"
                                                                          placeholder="Type to color ..."
                                                                          required>
                                                                    <template slot="no-options">
                                                                        Type to search color ...
                                                                    </template>
                                                                </v-select>
                                                                <label for="colors">Colors <span
                                                                    class="text-danger">*</span></label>
                                                                <small
                                                                    v-if="errors[`style_info_details.${index}.clr_id`]"
                                                                    class="text-danger">{{
                                                                        errors[`style_info_details.${index}.clr_id`][0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 col-md-6 px-1">
                                                            <div class="form-group m-0 has-float-label">
                                                                <input
                                                                    disabled
                                                                    type="text"
                                                                    v-model="style_info.clr_qty"
                                                                    class="form-control"
                                                                    :id="`clr_qty-${index}`"
                                                                />
                                                                <label :for="`clr_qty-${index}`">Color Quantity<span
                                                                    class="text-danger">*</span></label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 col-md-6 px-1">
                                                            <div class="form-group m-0 has-float-label">
                                                                <input
                                                                    disabled
                                                                    type="number"
                                                                    v-model="style_info.totalProdQty"
                                                                    class="form-control"
                                                                    :id="`totalProdQty-${index}`"
                                                                    min="1"
                                                                />
                                                                <label title="Total Production Quantity"
                                                                       :for="`totalProdQty-${index}`">Total
                                                                    Production Quantity</label>

                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 col-md-6 px-1">
                                                            <div class="form-group m-0 has-float-label">
                                                                <input
                                                                    disabled
                                                                    type="number"
                                                                    class="form-control"
                                                                    :value="style_info.remainQty"
                                                                    :id="`remainQty-${index}`"
                                                                />
                                                                <label :for="`remainQty-${index}`">Remain Quantity <span
                                                                    class="text-danger">*</span></label>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 col-md-6 px-1">
                                                            <div class="form-group m-0 has-float-label">
                                                                <input
                                                                    @input="remainQtyCalculation(style_info,index)"
                                                                    type="number"
                                                                    v-model="style_info.prod_qty"
                                                                    class="form-control"
                                                                    :id="`prod_qty-${index}`"
                                                                    min="1"
                                                                    required
                                                                />
                                                                <label :for="`prod_qty-${index}`">Production Quantity
                                                                    <span
                                                                        class="text-danger">*</span></label>
                                                                <small
                                                                    v-if="errors[`style_info_details.${index}.prod_qty`]"
                                                                    class="text-danger">{{
                                                                        errors[`style_info_details.${index}.prod_qty`][0]
                                                                    }}</small>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="col-sm-12 col-md-1">
                                                    <button
                                                        class="btn btn-sm btn-outline-primary pull-right mb-3"
                                                        type="button"
                                                        @click="addNewStyleDetails()">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                    <button
                                                        class="btn btn-sm btn-outline-danger pull-right"
                                                        type="button"
                                                        @click="removeAddNewStyleDetails(style_info,index)">
                                                        <i class="fa fa-times"></i>
                                                    </button>

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-11">
                                                    <div class="row">
                                                        <div class="col-6 text-right"><h5>Total Quantity : </h5>
                                                        </div>
                                                        <div class="col-6"><h5>{{ totalQty }}</h5></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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

export default {
    name: "DailyLineTargetSetup",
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
            fields: {
                pt_daily_line_target_id: "",
                unit_id: "",
                target_qty: 0,
                floor_id: "",
                line_id: "",
                hour: 0,
                production_date: this.data.attributes.current_date,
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
            },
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
                    //   width: "25%",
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
        this.hr_units = this.data.hr_units
        this.mr_styles = this.data.mr_styles
        this.operation_types = this.data.operation_types
        this.tableData = this.data.daily_line_targets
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
        async getFloors() {
            this.fields.unit_id ? this.errors.unit_id = [] : null;
            let unit_id = this.fields.unit_id;
            this.floors = [];
            if (unit_id !== null) {
                await axios.get('/production-tracking/floors?unit_id=' + unit_id)
                    .then(response => {
                        this.floors = response.data
                    })
                    .catch(err => {
                        console.error(err)
                    })
            }
        },
        async getFloorLines() {
            this.fields.floor_id ? this.errors.floor_id = [] : null
            let floor_id = this.fields.floor_id;
            this.lines = [];
            await axios.get('/production-tracking/floor-lines?floor_id=' + floor_id)
                .then(response => {
                    this.lines = response.data
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async getOrders(style_info, index) {
            this.errors[`style_info_details.${index}.stl_id`] = []
            await axios.get('/production-tracking/orders?stl_id=' + style_info.stl_id)
                .then(response => {
                    style_info.orders = response.data
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async getPO(style_info, index) {
            this.errors[`style_info_details.${index}.order_id`] = []
            await axios.get('/production-tracking/po?order_id=' + style_info.order_id)
                .then(response => {
                    style_info.purchase_orders = response.data
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async getColorsAndSizes(style_info, index) {
            this.errors[`style_info_details.${index}.po_id`] = [];
            await axios.get('/production-tracking/colors?po_id=' + style_info.po_id)
                .then(response => {
                    style_info.colors = response.data.colors
                })
                .catch(err => {
                    console.error(err)
                })
        },
        getPoQtyColorWise(style_info, index) {
            style_info.unit_id = this.fields.unit_id;
            this.errors[`style_info_details.${index}.clr_id`] = []
            axios.post(`/production-tracking/colors-qty`, style_info)
                .then(response => {
                    style_info.clr_qty = response.data.clr_qty
                    style_info.totalProdQty = parseInt(response.data.totalProdQty);
                    style_info.remainQty = parseInt(style_info.clr_qty) - parseInt(response.data.totalProdQty);
                })
                .catch(err => {
                    console.error(err)
                })
        },
        remainQtyCalculation(style_info, index) {
            this.errors[`style_info_details.${index}.prod_qty`] = []
            const remainQty = parseInt(style_info.clr_qty) - parseInt(style_info.totalProdQty);
            style_info.remainQty = (parseInt(style_info.prod_qty_duplicate) - parseInt(style_info.prod_qty)) + remainQty;
        },
        async saveDailyLineTarget() {
            await axios.post('/production-tracking/daily-line-target-setup', this.fields)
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
            $("#addNewItemModal").modal('show');
            this.itemLoading = true
            this.isEditMode = true;
            this.isTarget = true
            this.fields = {
                pt_daily_line_target_id: item.id,
                unit_id: parseInt(item.hr_unit_id),
                target_qty: item.target_qty,
                floor_id: parseInt(item.hr_floor_id),
                line_id: parseInt(item.hr_line_id),
                hour: item.hour,
                production_date: item.production_date,
                style_info_details: [],
                totalQty: 0,
            }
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
        deleteDailyTargetSetup(item, tblIndex) {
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
        addNew(isTarget) {
            this.isEditMode = false
            this.isTarget = isTarget;
            this.fields.unit_id = ""
            this.fields.target_qty = ""
            this.fields.floor_id = ""
            this.fields.line_id = ""
            this.fields.hour = ""
            this.fields.production_date = ""
            this.fields.prod_qty = ""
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
        addNewStyleDetails() {
            this.fields.style_info_details.push({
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
            })
        },
        removeAddNewStyleDetails(style_info, index) {
            const status = style_info.status;
            if (style_info.id) {
                axios.delete('/production-tracking/daily-production-list/' + style_info.id)
                    .then(res => {
                        if (res.data.success === true) {
                            $.notify(res.data.message, 'success');
                            this.getDataLoad();
                        } else {
                            $.notify('Something went wrong.', 'error');
                        }
                    })
                    .catch(err => {
                        $.notify(err.response.data.message, 'error');
                    })
            }
            this.fields.style_info_details.splice(index, 1);
            if (this.fields.style_info_details.length == 0) {
                this.addNewStyleDetails()
                this.fields.style_info_details[0].status = status;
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
            this.itemLoading = true
            this.isTarget = false
            $("#addNewItemModal").modal('show');
            axios.get(`/production-tracking/daily-line-target-setup/${item.id}?status=${status}`)
                .then(async (response) => {
                    let dailyLineTarget = response.data.dailyLineTarget
                    this.fields.pt_daily_line_target_id = parseInt(item.id)
                    this.fields.unit_id = parseInt(dailyLineTarget.hr_unit_id)
                    this.fields.target_qty = dailyLineTarget.target_qty
                    this.fields.floor_id = parseInt(dailyLineTarget.hr_floor_id)
                    this.fields.line_id = parseInt(dailyLineTarget.hr_line_id)
                    this.fields.hour = dailyLineTarget.hour
                    this.fields.production_date = dailyLineTarget.production_date
                    if (response.data.target_details.length) {
                        this.fields.style_info_details = response.data.target_details
                    } else {
                        this.fields.style_info_details = [
                            {
                                stl_id: "",
                                mr_operation_type_id: "",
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

        },
        showHideColumn(text) {
            return this.headers.find(header => header.text == text).checked
        },
        checkIsWash(style_info) {
            if (style_info.mr_operation_type_id) {
                return this.operation_types.find(type => type.opr_id == style_info.mr_operation_type_id).opr_name === 'Wash';
            } else return false;
        },
        setWashingType(style_info, index) {
            this.errors[`style_info_details.${index}.mr_operation_type_id`] = [];
            style_info.washing_status = style_info.status == 'In' ? 'Received' : 'Send';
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
</style>

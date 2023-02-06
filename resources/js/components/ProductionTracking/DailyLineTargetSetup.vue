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
                    <a href="javascript:void(0)" class="btn btn-sm btn-info" title="Add New Daily Line Target Setup" @click="addNew">
                        <i class="fa fa-plus"></i> Add New Sewing  Daily Line Target
                    </a>
                    <a href="javascript:void(0)" class="btn btn-sm btn-info" title="Add New Daily Line Target Setup" @click="openHistoryModal({})">
                        <i class="fa fa-plus"></i> open test modal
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
                                            <v-spacer></v-spacer>
                                            <v-text-field class="search-modify" v-model="search"
                                                          append-icon="mdi-magnify"
                                                          label="Search" single-line hide-details></v-text-field>
                                        </v-card-title>
                                    </div>

                                    <div class="panel-body approval-panel-body web-view">
                                        <v-data-table :headers="headers" :items="filteredData" :options.sync="options"
                                                      :items-per-page="10" :search="search"
                                                      :server-items-length="totalDesserts" :loading="loading"
                                                      class="elevation-2">

                                            <template #item.index="{ item }">
                                                {{ tableData.indexOf(item) + 1 }}
                                            </template>
                                            <template #item.styles="{ item }">

                                                <ol>
                                                    <li class="text-left" v-for="(styleinfo, styleIndex) in item.daily_line_target_details" :key="styleIndex">
                                                        {{ styleinfo.style.stl_no }}
                                                    </li>
                                                </ol>

                                            </template>
                                            <template #item.orders="{ item }">

                                                <ol>
                                                    <li class="text-left" v-for="(orderInfo, orderIndex) in item.daily_line_target_details" :key="orderIndex">
                                                        {{ orderInfo.order.order_code }} &#x2192; <small>{{ orderInfo.style.stl_no }}</small>
                                                    </li>
                                                </ol>

                                            </template>

                                            <template #item.po="{ item }">

                                                <ol>
                                                    <li class="text-left" v-for="(poInfo, poIndex) in item.daily_line_target_details" :key="poIndex">
                                                        {{ poInfo.purchase_order.po_no }} &#x2192; <small>{{ poInfo.order.order_code }}</small>
                                                    </li>
                                                </ol>

                                            </template>

                                            <template #item.colors="{ item }">

                                                <ol>
                                                    <li class="text-left" v-for="(colorInfo, colorIndex) in item.daily_line_target_details" :key="colorIndex">
                                                        {{ colorInfo.material_color.clr_name }} &#x2192; <small>{{ colorInfo.purchase_order.po_no }}</small>
                                                    </li>
                                                </ol>

                                            </template>

                                            <template #item.achieve_qty_info="{ item }">

                                                <ol>
                                                    <li class="text-left" v-for="(achieveQty, achieve_qty_Index) in item.daily_line_target_details" :key="achieve_qty_Index">
                                                        {{ achieveQty.achieve_qty }} &#x2192; <small>{{ achieveQty.material_color.clr_name }}</small>
                                                    </li>
                                                </ol>

                                            </template>

                                            <template #item.achieve_qty="{ item }">
                                                <a href="javascript:void(0)" @click="openHistoryModal(item)">{{ item.achieve_qty }}</a>
                                            </template>
                                            <template v-slot:item.actions="{ item }">
                                                <a class="btn btn-xs btn-success text-white" title="Achievement Daily Line target"
                                                   @click="setAchievement(item, tableData.indexOf(item))"><i
                                                    class="ace-icon fa fa-trophy bigger-120"></i></a>
                                                <a class="btn btn-xs btn-info text-white" title="Edit Daily Line target"
                                                   @click="editDailyTargetSetup(item, tableData.indexOf(item))"><i
                                                    class="ace-icon fa fa-pencil bigger-120"></i></a>
                                                <a class="btn btn-xs btn-danger text-white" title="Delete Daily Line target"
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

            <div id="addNewItemModal" data-keyboard="false" data-backdrop="static" tabindex="-1" aria-labelledby="right_modal_navbar" class="modal right fade" style="padding-right: 8px;" aria-modal="true" role="dialog">
                <form @submit.prevent="saveDailyLineTarget">
                    <div role="document" class="modal-dialog modal-dialog-right-full modal-lg navbar-modal">
                        <div class="modal-content">
                            <div class="modal-header">
                                <a class="view prev_btn-job" @click="" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize font-bolder" id="modal-title-right"> Add New Daily Line Target Setup</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="padding-right: 150px">
                                <div id="content-result" class="modal-content-result row px-2">
                                    <div class="col-md-12 p-4">
                                        <div class="row mb-4">
                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label">
                                                    <input
                                                        type="date"
                                                        v-model="fields.production_date"
                                                        class="report_date datepicker form-control"
                                                        id="production_date"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <label for="from_date">Production Date <span class="text-danger">*</span></label>
                                                    <small v-if="errors.production_date" class="text-danger">{{ errors.production_date[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select v-model="fields.unit_id" :options="hr_units" label="hr_unit_short_name" @input="getFloors"
                                                              :reduce="unit=>unit.hr_unit_id" id="unit_id" placeholder="Type to search unit ...">
                                                        <template slot="no-options">
                                                            Type to search unit ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_id">Unit <span class="text-danger">*</span></label>
                                                    <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select v-model="fields.floor_id" :options="floors" label="hr_floor_name" @input="getFloorLines"
                                                              :reduce="floor=>floor.hr_floor_id" id="unit_floor" placeholder="Type to search unit floor ...">
                                                        <template slot="no-options">
                                                            Type to search unit floor ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_floor">Unit Floors <span class="text-danger">*</span></label>
                                                    <small v-if="errors.floor_id" class="text-danger">{{ errors.floor_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select v-model="fields.line_id" :options="lines" label="hr_line_name"
                                                              :reduce="line=>line.hr_line_id" id="unit_lines" placeholder="Type to search unit lines ...">
                                                        <template slot="no-options">
                                                            Type to search unit lines ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_lines">Unit lines <span class="text-danger">*</span></label>
                                                    <small v-if="errors.line_id" class="text-danger">{{ errors.line_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label">
                                                    <input
                                                        type="number"
                                                        v-model="fields.hour"
                                                        class="form-control"
                                                        id="target_qty"
                                                        min="1"
                                                    />
                                                    <label for="target_qty">Hour <span class="text-danger">*</span></label>
                                                    <small v-if="errors.hour" class="text-danger">{{ errors.hour[0] }}</small>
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
                                                    />
                                                    <label for="target_qty">Target Quantity <span class="text-danger">*</span></label>
                                                    <small v-if="errors.target_qty" class="text-danger">{{ errors.target_qty[0] }}</small>
                                                </div>
                                            </div>

                                        </div>
                                        <h3>
                                            Styles Information
                                        </h3>
                                        <hr class="mb-4">
                                        <div class="row" v-for="(style_info, index) in fields.style_info_details">
                                            <div class="col-sm-12 col-md-11">
                                                <div class="row">
                                                    <div class="col-sm-12 col-md-3 px-1">
                                                        <div class="form-group m-0 has-float-label select-search-group">
                                                            <v-select v-model="style_info.style_id" :options="mr_styles" label="stl_no" @input="getOrders(style_info.style_id, index)"
                                                                      :reduce="mr_style=>mr_style.stl_id" id="style_id" placeholder="Type to search style ...">
                                                                <template slot="no-options">
                                                                    Type to search style ...
                                                                </template>
                                                            </v-select>
                                                            <label for="style_id">Styles <span class="text-danger">*</span></label>
                                                            <small v-if="errors[`style_info_details.${index}.style_id`]" class="text-danger">{{ errors[`style_info_details.${index}.style_id`][0] }}</small>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-3 px-1">
                                                        <div class="form-group m-0 has-float-label select-search-group">
                                                            <v-select v-model="style_info.order_id" :options="dependentData[index]?.orders" label="order_code" @input="getPO(style_info.order_id, index)"
                                                                      :reduce="order=>order.order_id" id="orders" placeholder="Type to order ...">
                                                                <template slot="no-options">
                                                                    Type to search order ...
                                                                </template>
                                                            </v-select>
                                                            <label for="orders">Orders <span class="text-danger">*</span></label>
                                                            <small v-if="errors[`style_info_details.${index}.order_id`]" class="text-danger">{{ errors[`style_info_details.${index}.order_id`][0] }}</small>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-3 px-1">
                                                        <div class="form-group m-0 has-float-label select-search-group">
                                                            <v-select v-model="style_info.po_id" :options="dependentData[index]?.purchase_orders" label="po_no" @input="getColorsAndSizes(style_info.po_id, index)"
                                                                      :reduce="purchase_order=>purchase_order.po_id" id="orders" placeholder="Type to po ...">
                                                                <template slot="no-options">
                                                                    Type to search po ...
                                                                </template>
                                                            </v-select>
                                                            <label for="orders">PO <span class="text-danger">*</span></label>
                                                            <small v-if="errors[`style_info_details.${index}.po_id`]" class="text-danger">{{ errors[`style_info_details.${index}.po_id`][0] }}</small>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-3 px-1">
                                                        <div class="form-group m-0 has-float-label select-search-group">
                                                            <v-select v-model="style_info.color_id" :options="dependentData[index]?.material_colors" label="clr_name" @input="setColor(style_info.color_id, index)"
                                                                      :reduce="material_color=>material_color.clr_id" id="colors" placeholder="Type to color ...">
                                                                <template slot="no-options">
                                                                    Type to search color ...
                                                                </template>
                                                            </v-select>
                                                            <label for="colors">Colors <span class="text-danger">*</span></label>
                                                            <small v-if="errors[`style_info_details.${index}.color_id`]" class="text-danger">{{ errors[`style_info_details.${index}.color_id`][0] }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 col-md-1">
                                                <button  v-if="(index+1) !== fields.style_info_details.length" class="btn btn-sm btn-outline-danger pull-right" type="button" @click="removeAddNewStyleDetails(index)">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                                <button  v-if="(index+1) === fields.style_info_details.length" class="btn btn-sm btn-outline-primary pull-right" type="button" @click="addNewStyleDetails">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer" style="padding-right: 150px">
                                <button class="btn btn-danger" type="button" data-toggle="tooltip" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
                                <button class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!--            Edit item modal-->
            <div id="editItemModal" data-keyboard="false" data-backdrop="static" tabindex="-1" aria-labelledby="right_modal_navbar" class="modal right fade" style="padding-right: 8px;" aria-modal="true" role="dialog">
                <form @submit.prevent="updateDailyLineTarget">
                    <div role="document" class="modal-dialog modal-dialog-right-full modal-lg navbar-modal">
                        <div class="modal-content">
                            <div class="modal-header">
                                <a class="view prev_btn-job" @click="" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize font-bolder" id="modal-title-right"> Edit Daily Line Target Setup</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" style="padding-right: 150px">
                                <div id="content-result" class="modal-content-result row px-2">
                                    <div class="col-md-12 p-4">
                                        <div class="row mb-4">
                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label">
                                                    <input
                                                        type="date"
                                                        v-model="fields.production_date"
                                                        class="report_date datepicker form-control"
                                                        id="production_date"
                                                        placeholder="Y-m-d"
                                                        autocomplete="off"
                                                    />
                                                    <label for="from_date">Production Date <span class="text-danger">*</span></label>
                                                    <small v-if="errors.production_date" class="text-danger">{{ errors.production_date[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select v-model="fields.unit_id" :options="hr_units" label="hr_unit_short_name" @input="getFloors"
                                                              :reduce="unit=>unit.hr_unit_id" id="unit_id" placeholder="Type to search unit ...">
                                                        <template slot="no-options">
                                                            Type to search unit ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_id">Unit <span class="text-danger">*</span></label>
                                                    <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select v-model="fields.floor_id" :options="floors" label="hr_floor_name" @input="getFloorLines"
                                                              :reduce="floor=>floor.hr_floor_id" id="unit_floor" placeholder="Type to search unit floor ...">
                                                        <template slot="no-options">
                                                            Type to search unit floor ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_floor">Unit Floors <span class="text-danger">*</span></label>
                                                    <small v-if="errors.floor_id" class="text-danger">{{ errors.floor_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label select-search-group">
                                                    <v-select v-model="fields.line_id" :options="lines" label="hr_line_name"
                                                              :reduce="line=>line.hr_line_id" id="unit_lines" placeholder="Type to search unit lines ...">
                                                        <template slot="no-options">
                                                            Type to search unit lines ...
                                                        </template>
                                                    </v-select>
                                                    <label for="unit_lines">Unit lines <span class="text-danger">*</span></label>
                                                    <small v-if="errors.line_id" class="text-danger">{{ errors.line_id[0] }}</small>
                                                </div>
                                            </div>

                                            <div class="col-sm-12 col-md-6 px-1">
                                                <div class="form-group m-0 has-float-label">
                                                    <input
                                                        type="number"
                                                        v-model="fields.hour"
                                                        class="form-control"
                                                        id="target_qty"
                                                        min="1"
                                                    />
                                                    <label for="target_qty">Hour <span class="text-danger">*</span></label>
                                                    <small v-if="errors.hour" class="text-danger">{{ errors.hour[0] }}</small>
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
                                                    />
                                                    <label for="target_qty">Target Quantity <span class="text-danger">*</span></label>
                                                    <small v-if="errors.target_qty" class="text-danger">{{ errors.target_qty[0] }}</small>
                                                </div>
                                            </div>

                                        </div>
                                        <h3>
                                            Styles Information
                                        </h3>
                                        <hr class="mb-4">
                                        <div class="row" v-for="(style_info, index) in fields.style_info_details">
                                            <div class="col-sm-12 col-md-11">
                                                <div class="row">
                                                    <div class="col-sm-12 col-md-3 px-1">
                                                        <div class="form-group m-0 has-float-label select-search-group">
                                                            <v-select v-model="style_info.style_id" :options="mr_styles" label="stl_no" @input="getOrders(style_info.style_id, index)"
                                                                      :reduce="mr_style=>mr_style.stl_id" id="style_id" placeholder="Type to search style ...">
                                                                <template slot="no-options">
                                                                    Type to search style ...
                                                                </template>
                                                            </v-select>
                                                            <label for="style_id">Styles <span class="text-danger">*</span></label>
                                                            <small v-if="errors[`style_info_details.${index}.style_id`]" class="text-danger">{{ errors[`style_info_details.${index}.style_id`][0] }}</small>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-3 px-1">
                                                        <div class="form-group m-0 has-float-label select-search-group">
                                                            <v-select v-model="style_info.order_id" :options="dependentData[index]?.orders" label="order_code" @input="getPO(style_info.order_id, index)"
                                                                      :reduce="order=>order.order_id" id="orders" placeholder="Type to order ...">
                                                                <template slot="no-options">
                                                                    Type to search order ...
                                                                </template>
                                                            </v-select>
                                                            <label for="orders">Orders <span class="text-danger">*</span></label>
                                                            <small v-if="errors[`style_info_details.${index}.order_id`]" class="text-danger">{{ errors[`style_info_details.${index}.order_id`][0] }}</small>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-3 px-1">
                                                        <div class="form-group m-0 has-float-label select-search-group">
                                                            <v-select v-model="style_info.po_id" :options="dependentData[index]?.purchase_orders" label="po_no" @input="getColorsAndSizes(style_info.po_id, index)"
                                                                      :reduce="purchase_order=>purchase_order.po_id" id="orders" placeholder="Type to po ...">
                                                                <template slot="no-options">
                                                                    Type to search po ...
                                                                </template>
                                                            </v-select>
                                                            <label for="orders">PO <span class="text-danger">*</span></label>
                                                            <small v-if="errors[`style_info_details.${index}.po_id`]" class="text-danger">{{ errors[`style_info_details.${index}.po_id`][0] }}</small>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-3 px-1">
                                                        <div class="form-group m-0 has-float-label select-search-group">
                                                            <v-select v-model="style_info.color_id" :options="dependentData[index]?.material_colors" label="clr_name" @input="setColor(style_info.color_id, index)"
                                                                      :reduce="material_color=>material_color.clr_id" id="colors" placeholder="Type to color ...">
                                                                <template slot="no-options">
                                                                    Type to search color ...
                                                                </template>
                                                            </v-select>
                                                            <label for="colors">Colors <span class="text-danger">*</span></label>
                                                            <small v-if="errors[`style_info_details.${index}.color_id`]" class="text-danger">{{ errors[`style_info_details.${index}.color_id`][0] }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 col-md-1">
                                                <button  v-if="(index+1) !== fields.style_info_details.length" class="btn btn-sm btn-outline-danger pull-right" type="button" @click="removeAddNewStyleDetails(index)">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                                <button  v-if="(index+1) === fields.style_info_details.length" class="btn btn-sm btn-outline-primary pull-right" type="button" @click="addNewStyleDetails">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer" style="padding-right: 150px">
                                <button class="btn btn-danger" type="button" data-toggle="tooltip" data-dismiss="modal"><i class="fa fa-close"></i> Close</button>
                                <button class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>


<!--            Achievement Qty-->

<!--
            <div class="modal fade apps-modal apps-data-modal" id="setAchievementModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height: auto; width: 70%; border-radius: 10px; min-height: 400px; border: 1px solid rgb(204, 204, 204); box-shadow: rgb(204, 204, 204) 1px 1px 0px 0px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="closeModalAction()"><i class="fa fa-times"></i></button>
                        <div class="content-area p-4">
                            <h4 class="font-weight-bold text-center"> Set Achievement Quantity</h4>
                            <hr>
                            <form @submit.prevent="updateAchievementQty">
                                <div class="item_section">
                                    <div class="row pt-3">
                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label">
                                                <input
                                                    type="date"
                                                    v-model="fields.production_date"
                                                    class="report_date datepicker form-control"
                                                    id="production_date"
                                                    placeholder="Y-m-d"
                                                    autocomplete="off"
                                                    disabled
                                                />
                                                <label for="from_date">Production Date <span class="text-danger">*</span></label>
                                                <small v-if="errors.production_date" class="text-danger">{{ errors.production_date[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label select-search-group">
                                                <v-select v-model="fields.unit_id" value="5" :options="hr_units" label="hr_unit_short_name" @input="getFloors"
                                                          disabled
                                                          :reduce="unit=>unit.hr_unit_id" id="unit_id" placeholder="Type to search unit ...">
                                                </v-select>
                                                <label for="unit_id">Unit <span class="text-danger">*</span></label>
                                                <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label select-search-group">
                                                <v-select v-model="fields.floor_id" :options="floors" label="hr_floor_name" @input="getFloorLines" ref="floorSelectedEl"
                                                          disabled
                                                          :reduce="floor=>floor.hr_floor_id" id="unit_floor" placeholder="Type to search unit floor ...">
                                                </v-select>
                                                <label for="unit_floor">Unit Floors <span class="text-danger">*</span></label>
                                                <small v-if="errors.floor_id" class="text-danger">{{ errors.floor_id[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label select-search-group">
                                                <v-select v-model="fields.line_id" :options="lines" label="hr_line_name"
                                                          disabled
                                                          :reduce="line=>line.hr_line_id" id="unit_lines" placeholder="Type to search unit lines ...">
                                                </v-select>
                                                <label for="unit_lines">Unit lines <span class="text-danger">*</span></label>
                                                <small v-if="errors.line_id" class="text-danger">{{ errors.line_id[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label select-search-group">
                                                <v-select v-model="fields.style_id" :options="mr_styles" label="stl_no" @input="getOrders"
                                                          disabled
                                                          :reduce="mr_style=>mr_style.stl_id" id="style_id" placeholder="Type to search style ...">
                                                    <template slot="no-options">
                                                        Type to search style ...
                                                    </template>
                                                </v-select>
                                                <label for="style_id">Styles <span class="text-danger">*</span></label>
                                                <small v-if="errors.style_id" class="text-danger">{{ errors.style_id[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label select-search-group">
                                                <v-select v-model="fields.order_id" :options="orders" label="order_code" @input="getPO"
                                                          disabled
                                                          :reduce="order=>order.order_id" id="orders" placeholder="Type to order ...">
                                                    <template slot="no-options">
                                                        Type to search order ...
                                                    </template>
                                                </v-select>
                                                <label for="orders">Orders <span class="text-danger">*</span></label>
                                                <small v-if="errors.order_id" class="text-danger">{{ errors.order_id[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label select-search-group">
                                                <v-select v-model="fields.po_id" :options="purchase_orders" label="po_no" @input="getColorsAndSizes"
                                                          disabled
                                                          :reduce="purchase_order=>purchase_order.po_id" id="orders" placeholder="Type to po ...">
                                                    <template slot="no-options">
                                                        Type to search po ...
                                                    </template>
                                                </v-select>
                                                <label for="orders">PO <span class="text-danger">*</span></label>
                                                <small v-if="errors.po_id" class="text-danger">{{ errors.po_id[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label select-search-group">
                                                <v-select v-model="fields.color_id" :value="fields.color_id" :options="material_colors" label="clr_name"
                                                          disabled
                                                          :reduce="material_color=>material_color.clr_id" id="colors" placeholder="Type to color ...">
                                                </v-select>
                                                <label for="colors">Colors <span class="text-danger">*</span></label>
                                                <small v-if="errors.color_id" class="text-danger">{{ errors.color_id[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label select-search-group">
                                                <v-select v-model="fields.size_id" :options="product_sizes" label="mr_product_pallete_name"
                                                          disabled
                                                          :reduce="product_size=>product_size.id" id="product_sizes" placeholder="Type to size ...">
                                                    <template slot="no-options">
                                                        Type to search size ...
                                                    </template>
                                                </v-select>
                                                <label for="product_sizes">Sizes </label>
                                                <small v-if="errors.size_id" class="text-danger">{{ errors.size_id[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-4 px-1">
                                            <div class="form-group m-0 has-float-label">
                                                <input
                                                    type="number"
                                                    v-model="fields.target_qty"
                                                    class="form-control"
                                                    id="target_qty"
                                                    disabled
                                                />
                                                <label for="target_qty">Target Quantity <span class="text-danger">*</span></label>
                                                <small v-if="errors.target_qty" class="text-danger">{{ errors.target_qty[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-sm-12 col-md-8 px-1">
                                            <div class="form-group m-0 has-float-label">
                                                <input
                                                    type="number"
                                                    v-model="fields.achieve_qty"
                                                    class="form-control"
                                                    id="achieve_qty"
                                                    autofocus
                                                />
                                                <label for="target_qty">Achievement Quantity <span class="text-danger">*</span></label>
                                                <small v-if="errors.achieve_qty" class="text-danger">{{ errors.achieve_qty[0] }}</small>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-2 offset-sm-10">
                                        <div class="form-group m-0 has-float-label pull-right">
                                            <button class="btn btn-outline-primary" type="submit"><i class="fa fa-edit"></i> Update</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
-->

<!--            Right Modal Achievement History-->

<!--
            <div id="right_modal_navbar" data-keyboard="false" tabindex="-1" aria-labelledby="right_modal_navbar" class="modal right fade" style="padding-right: 8px;" aria-modal="true" role="dialog">

                <div role="document" class="modal-dialog modal-dialog-right modal-lg navbar-modal">
                    <div class="modal-content">
                        <div class="modal-header fixed-head"><a data-toggle="tooltip" data-dismiss="modal"
                                                                data-placement="top" title="" data-original-title="Back"
                                                                class="view prev_btn"><i
                            class="las la-chevron-left"></i></a> <h5 id="navbar-title-right"
                                                                     class="modal-title right-modal-title text-center">
                            &nbsp; </h5></div>
                        <div class="modal-body">
                            <div id="content-result" class="modal-content-result row px-2">
                                <div class="col-md-12 px-0">
                                    <ul class="speciality-list m-0 p-0">

                                        <template v-if="achieveHistory.length > 0">
                                            <li v-for="(history, index) in achieveHistory" :key="index" class="d-flex mb-4 align-items-center">
                                                <div class="user-img img-fluid">
                                                    <a href="#" class="iq-bg-success">
                                                        <i class="f-18 fa fa-trophy"></i>
                                                    </a>
                                                </div>
                                                <div class="media-support-info ml-3">

                                                    <h6 style="text-transform:uppercase;font-size:10px;">
                                                        {{ history.created_by?.management_restriction }}
                                                    </h6>
                                                    <h6 style="text-transform:capitalize !important;font-size:10px;">
                                                        - {{ history.created_by.name }}
                                                        <small class="float-right mt-1 mr-4" style="font-size:9px;"><br>  {{ history.created_time | moment('YYYY-MM-DD H:i:s A') }}</small>
                                                    </h6>
                                                    <span class="mb-0">
                                                            <blockquote style="padding: 0 5px;font-size:10px;" title="Achievement Quantity"> - {{ history.achievement_qty }}</blockquote>
                                                </span>
                                                </div>
                                            </li>
                                        </template>
                                        <template v-else>
                                            <li class="d-flex mb-4 align-items-center">
                                                <span class="text-danger text-center">No achievement added yet !</span>
                                            </li>
                                        </template>


                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
-->

            <!--        Modal End-->

    </div>
    </div>
</template>

<script>
import moment from 'moment'
export default {
    name: "DailyLineTargetSetup",
    props:['data'],
    data(){
        return{
            hr_units: [],
            mr_styles: [],
            purchase_orders: [],
            material_colors: [],
            product_sizes: [],
            lines: [],
            floors: [],
            attributes: {},
            fields:{
                unit_id: "",
                target_qty: 0,
                floor_id: "",
                line_id: "",
                hour: 0,
                production_date: this.data.attributes.current_date,
                achieve_qty:"",
                style_info_details:[
                    {
                        style_id: "",
                        order_id: "",
                        po_id: "",
                        color_id: "",
                    }
                ]
            },
            dependentData:[
                {
                    orders: [],
                    purchase_orders: [],
                    material_colors: [],
                }
            ],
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
                      width: "5%",
                    class: "custom-header",
                },
                {
                    text: "Unit Name",
                    value: "unit.hr_unit_short_name",
                    align: "center",
                    //   width: "20%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Floor",
                    value: "floor.hr_floor_name",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Lines",
                    value: "line.hr_line_name",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Production Date",
                    value: "production_date",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Target Qty",
                    value: "target_qty",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Hour",
                    value: "hour",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                },
                {
                    text: "Styles",
                    value: "styles",
                    align: "center",
                    // width: "15%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                },
                {
                    text: "Orders",
                    value: "orders",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                },
                {
                    text: "PO",
                    value: "po",
                    align: "center",
                    // width: "20%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                },
                {
                    text: "Colors",
                    value: "colors",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    sortable: false,
                    divider: true,
                },
                {
                    text: "Achieve Qty",
                    value: "achieve_qty_info",
                    align: "center",
                    //   width: "25%",
                    filterable: true,
                    divider: true,
                    sortable: false,
                    class: "custom-header",
                },

                {
                    text: "Actions",
                    value: "actions",
                    width: "10%",
                    align: "center",
                    sortable: false,
                    divider: true,
                },
            ],
            tableData:[],
            errors:{},
            dialogDelete:false,
            itemTempId:true,
            isEditMode:false,
            achieveHistory:[],
            poNo:""
        }
    },
    created() {
        this.hr_units = this.data.hr_units
        this.mr_styles = this.data.mr_styles
        this.tableData = this.data.daily_line_targets
    },
    mounted() {

    },
    watch:{
        'fields.production_date': function (){
            if (this.fields.production_date !== ""){
                this.errors.production_date = false
            }
        },
        'fields.unit_id': function (){
            if (this.fields.unit_id !== ""){
                this.errors.unit_id = false
            }
            if (this.isEditMode === false){
                this.fields.floor_id = '';
                this.floors = [];
                this.fields.line_id = '';
                this.lines = [];
            }
        },
        'fields.floor_id': function (){
            if (this.fields.floor_id !== ""){
                this.errors.floor_id = false
            }
            if (this.isEditMode === false) {
                this.fields.line_id = '';
                this.lines = [];
            }
        },
        'fields.line_id': function (){
            if (this.fields.line_id !== ""){
                this.errors.line_id = false
            }
        },
        'fields.target_qty': function (){
            if (this.fields.target_qty !== ""){
                this.errors.target_qty = false
            }
        },
        'fields.hour': function (){
            if (this.fields.hour !== ""){
                this.errors.hour = false
            }
        },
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
    computed:{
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
        }
    },
    methods:{
        async getFloors(){
            let unit_id = this.fields.unit_id;
            this.fields.floor_id = "";
            this.floors = [];
            if (unit_id !== null){
                await axios.get('/production-tracking/floors?unit_id='+unit_id)
                    .then(response => {
                        this.floors = response.data
                    })
                    .catch(err => {
                        console.error(err)
                    })
            }
        },
        async getFloorLines(){
            let floor_id = this.fields.floor_id;
            this.fields.line_id = "";
            this.lines = [];
            await axios.get('/production-tracking/floor-lines?floor_id='+floor_id)
                .then(response => {
                    this.lines = response.data
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async getOrders(style_id, index){
            this.fields.style_info_details[index].order_id = "";
            this.dependentData[index].orders = [];
            if (style_id){
                this.errors[`style_info_details.${index}.style_id`] = false;
            }
            await axios.get('/production-tracking/orders?style_id='+style_id)
                .then(response => {
                    this.dependentData[index].orders = response.data
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async getPO(order_id, index){
            if (order_id){
                this.errors[`style_info_details.${index}.order_id`] = false;
            }
            await axios.get('/production-tracking/po?order_id='+order_id)
                .then(response => {
                    this.dependentData[index].purchase_orders = response.data
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async getColorsAndSizes(po_id, index){
            if (po_id){
                this.errors[`style_info_details.${index}.po_id`] = false;
            }
            await axios.get('/production-tracking/colors?po_id='+po_id)
                .then(response => {
                    this.dependentData[index].material_colors = response.data.colors
                })
                .catch(err => {
                    console.error(err)
                })
        },
        setColor(color_id, index){
            if (color_id){
                this.errors[`style_info_details.${index}.color_id`] = false;
            }
        },
        async saveDailyLineTarget(){
            await axios.post('/production-tracking/daily-line-target-setup', this.fields)
                .then(res => {
                    this.fields.style_info_details = [];
                    if (res.data.success === true) {
                        $.notify(res.data.message, 'success');
                        this.getDataLoad()
                        $("#addNewItemModal").modal('hide')
                        this.setEmptyValue()
                    }else {
                       $.notify('Something went wrong.','error');
                   }
                })
                .catch(err => {
                    if (err.response.data.success === false){
                        this.errors = err.response.data.errors
                        $.notify(err.response.data.message,'error');

                    }else {
                        console.log(err)
                    }
                })
        },
        async getDataLoad(){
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
        async editDailyTargetSetup(item, tblIndex){
            this.loading = true;
            this.isEditMode = true;
            this.itemTempId = item.id
            let dependencyData = []
            this.floors = [];
            this.lines = [];

            await axios.get('/production-tracking/daily-line-target-setup/'+item.id)
                .then(response => {
                    dependencyData = response.data
                    this.floors = dependencyData.floors
                    this.lines = dependencyData.lines
                    this.fields.unit_id =  parseInt(item.hr_unit_id)
                    this.fields.floor_id = parseInt(item.hr_floor_id)
                    this.fields.line_id = parseInt(item.hr_line_id)
                    this.fields.production_date = item.production_date
                    this.fields.target_qty = item.target_qty
                    this.fields.hour = item.hour
                    this.fields.style_info_details = dependencyData.target_details.map((target_items, index) => {

                        target_items.style_id = parseInt(target_items.stl_id)
                        target_items.order_id = parseInt(target_items.order_id)
                        target_items.po_id = parseInt(target_items.po_id)
                        target_items.color_id = parseInt(target_items.clr_id)

                        return target_items
                    })

                    this.dependentData = dependencyData.target_details.map((dependentItem) => {
                        return {
                            orders: dependentItem.orders,
                            purchase_orders: dependentItem.purchase_orders,
                            material_colors: dependentItem.colors,
                        }
                    })

                    $("#editItemModal").modal('show');
                    this.loading = false
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async updateDailyLineTarget(){
            await axios.put('/production-tracking/daily-line-target-setup/'+this.itemTempId, this.fields)
                .then(res => {
                    if (res.data.success === true){
                        $.notify(res.data.message,'success');
                        this.getDataLoad()
                        $("#editItemModal").modal('hide')
                        this.setEmptyValue()
                    }else {
                        $.notify('Something went wrong.','error');
                    }
                })
                .catch(err => {
                    if (err.response.data.success === false){

                        this.errors = err.response.data.errors
                        $.notify(err.response.data.message,'error');

                    }else {
                        console.log(err)
                    }
                })
        },
        deleteDailyTargetSetup(item, tblIndex){
            this.dialogDelete = true
            this.itemTempId = item.id
        },
        async deleteConfirm(){
            await axios.delete('/production-tracking/daily-line-target-setup/'+this.itemTempId)
                .then(response => {
                    if (response.data.success == true){
                        $.notify(response.data.message, "success");
                        this.dialogDelete = false
                        this.getDataLoad()
                    }else {
                        $.notify("Something wrong, please try again!", "error");
                    }
                })
                .catch(err => {
                    $.notify("Something wrong, please try again!", "error");
                    console.log(err);
                })
        },
        addNew(){
            this.fields.unit_id = "",
            this.fields.target_qty = "",
            this.fields.floor_id = "",
            this.fields.line_id = "",
            this.fields.hour = "",
            this.fields.production_date = "",
            this.fields.achieve_qty = "",
            this.fields.style_info_details = [
                {
                    style_id: "",
                    order_id: "",
                    po_id: "",
                    color_id: "",
                }
            ],

            $("#addNewItemModal").modal('show');
        },
        setEmptyValue(){
            Object.keys(this.fields).forEach(v => {
                if (this.fields[v] == 'production_date'){
                    this.fields[v] = this.data.attributes.current_date
                }else {
                    this.fields[v] = ''
                }
            })
        },
        closeModalAction(){
            this.setEmptyValue()
        },
        async setAchievement(item, tblIndex){
            this.loading = true;
            this.isEditMode = true;
            this.itemTempId = item.id
            let dependencyData = []
            this.orders = [];
            this.purchase_orders = [];
            this.material_colors = [];
            this.product_sizes = [];
            this.floors = [];
            this.lines = [];

            await axios.get('/production-tracking/daily-line-target-setup/'+item.id)
                .then(response => {
                    dependencyData = response.data
                    this.orders = dependencyData.orders
                    this.purchase_orders = dependencyData.purchaseOrders
                    this.material_colors = dependencyData.colors
                    this.product_sizes = dependencyData.product_size
                    this.floors = dependencyData.floors
                    this.lines = dependencyData.lines

                    this.fields.unit_id =  parseInt(item.hr_unit_id),
                    this.fields.style_id = parseInt(item.stl_id),
                    this.fields.order_id = parseInt(item.order_id),
                    this.fields.po_id = parseInt(item.po_id),
                    this.fields.color_id = parseInt(item.clr_id),
                    this.fields.size_id = item.size_id !== null ? parseInt(item.size_id) : '',
                    this.fields.floor_id = parseInt(item.hr_floor_id),
                    this.fields.line_id = parseInt(item.hr_line_id),
                    this.fields.production_date = item.production_date
                    this.fields.target_qty = item.target_qty
                    this.fields.achieve_qty = item.achieve_qty

                    $("#setAchievementModal").modal('show');
                    this.loading = false
                })
                .catch(err => {
                    console.error(err)
                })
        },
        async updateAchievementQty(){
            await axios.put(`daily-line-target-setup/${this.itemTempId}/achieve`, this.fields)
                .then(response => {
                    if (response.data.success === true){
                        $.notify(response.data.message,'success');
                        this.getDataLoad()
                        $("#setAchievementModal").modal('hide')
                        this.setEmptyValue()
                    }else {
                        $.notify('Something went wrong.','error');
                    }
                })
                .catch(err => {
                    if (err.response.data.success === false){

                        this.errors = err.response.data.errors
                        $.notify(err.response.data.message,'error');

                    }else {
                        console.log(err)
                    }
                })
        },
        async openHistoryModal(item){
            await axios.get('/production-tracking/daily-line-target-achieve-history/'+item.id)
                .then(response => {
                    this.achieveHistory = response.data
                    $("#right_modal_navbar").modal('show');
                })
                .catch(error => {
                    console.log(error)
                })

        },
        addNewStyleDetails(){
            this.fields.style_info_details.push({
                style_id: "",
                order_id: "",
                po_id: "",
                color_id: "",
            })
            this.dependentData.push({
                orders: [],
                purchase_orders: [],
                material_colors: [],
            })
        },
        removeAddNewStyleDetails(index){
            this.fields.style_info_details.splice(index, 1)
        }
    }
}
</script>

<style scoped>
    .modal {
         background: rgba(0, 0, 0, 0.5) !important;
    }
    .modal-content{
        left: 10% !important;
    }
    .modal-dialog-right{
        width: 20% !important;
    }
    .modal-dialog-right-full{
        width: 70% !important;
    }
    .modal.right .modal-body {
        padding: 15px 15px 0px;
    }
</style>

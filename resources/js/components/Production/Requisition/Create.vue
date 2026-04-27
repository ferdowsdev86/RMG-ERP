<template>
    <div>
        <div class="panel panel-info border-panel">
            <div class="panel-body">
                <div class="row">

                    <div class="col-sm-2 pr-0 pb-0">
                        <div class="form-group has-float-label has-required">
                            <input type="hidden" class="form-control"  v-model="fields.req_type" readonly autocomplete="off" />
                            <v-select v-model="fields.unit_id" :options="unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                            <label for="unit">Unit</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0" v-if="rq_order == ''">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.type" :options="item_type" label="key" :reduce="(type) => type.value" placeholder="Choose Item..." id="item_type"></v-select>
                            <label for="item_type">Item</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0" v-if="fields.type == 1">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.requisition_type" :options="requisition_type" label="key" :reduce="(type) => type.value" placeholder="Requisition Type..." id="requisition_type"></v-select>
                            <label for="requisition_type">Type</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0" v-if="fields.type == 1 && fields.requisition_type == 2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.requisition_category" :options="requisition_category" label="key" :reduce="(type) => type.value" placeholder="Requisition Category..." id="requisition_category"></v-select>
                            <label for="requisition_category">Category</label>
                        </div>
                    </div>
                    <div class="col-sm-2 pr-0" v-if="fields.requisition_type == 2">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.requisition_for" :options="requisition_for" label="key" :reduce="(type) => type.value" placeholder="Requisition Category..." id="requisition_for"></v-select>
                            <label for="requisition_for">Requisition For</label>
                        </div>
                    </div>
                    <template v-if="fields.requisition_category == 2 || fields.requisition_type != 2">
                        <div class="col-sm-2 pr-0 pb-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.buyer_id" :options="buyerList" label="b_shortname" :reduce="(buyer) => buyer.b_id" @input="dataChange(1)" placeholder="Choose buyer..." id="buyer"></v-select>
                                <label for="buyer">Buyer</label>
                            </div>
                        </div>
                        <div v-if="rq_order" class="col-sm-2 pr-0">
                            <div class="form-group has-float-label">
                                <v-select v-model="fields.requisition_type" :options="requisition_type" label="key" :reduce="(type) => type.value" placeholder="Requisition Type..." id="requisition_type"></v-select>
                                <label for="requisition_type">Type</label>
                            </div>
                        </div>
                        <div class="col-md-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <v-select v-model="fields.order" :filterable="false" :options="order_list" label="order_code"
                                    :reduce="(order) =>order" id="order_id" @search="onOrderSearch" @input="setData('manual')" placeholder="Search order No. ...">
                                    <template slot="no-options">
                                        Type to search Order No. ...
                                    </template>
                                </v-select>
                                <label for="order_id">Order No.</label>
                                <small v-if="errors.order_id" class="text-danger">{{errors.order_id[0]}}</small>
                            </div>
                        </div>
                    </template>
                    <template v-else-if="fields.requisition_category == 1">
                        <div class="col-md-2 pr-0">
                            <div class="form-group has-float-label has-required">
                                <input type="text" class="form-control" id="cpm_id" v-model="fields.cpm_id" placeholder="Entry CPM Id" autocomplete="off" />
                                <label for="cpm_id">Cut Plan No</label>
                            </div>
                        </div>
                    </template>
                    
                    <div class="col-sm-2 pr-0" v-if="rq_order">
                        <div class="form-group has-float-label">
                            <v-select v-model="fields.type" :options="item_type" label="key" :reduce="(type) => type.value" placeholder="Choose Item..." id="item_type" @input="setData('manual')"></v-select>
                            <label for="item_type">Item</label>
                        </div>
                    </div>
                    
                    <div class="col-md-2 pr-0">
                        <div class="form-group has-float-label has-required">
                            <input type="text" class="form-control" id="stl_id" v-model="fields.stl_no" readonly autocomplete="off" />
                            <label for="stl_id">Style</label>
                        </div>
                    </div>
                    <div class="col-md-1 pr-0">
                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                            <input type="text" class="form-control" id="order_qty" v-model="fields.order_qty" readonly autocomplete="off" />
                            <label for="order_qty">Order Qty</label>
                            <small v-if="errors.order_qty" class="text-danger">{{ errors.order_qty[0] }}</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h4 class="text-danger text-center">Please select single color for requisition at a time.</h4>
                    </div>
                    <div v-if="fields.requisition_category != null || fields.requisition_type != 2" class="col-sm-2 pull-right">
                        <button type="button" class="btn btn-outline-success btn-sm" @click="onClickFilter('manual')"><i class="fa fa-search"></i> Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel panel-info border-panel" v-if="selectedItems.length > 0">
            <!-- <div class="panel-heading">Issue Details</div> -->
            <div class="panel-body panel-body-content">
                <div >
                    <div class="panel border-1">
                        <div class="panel-body pb-0 fixed_making">
                            <div class="row ">
                                <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                    <thead class="top_fixed_area">
                                        <tr class="text-center active ">
                                            <!-- <th class="vertical-align" width="120">Item</th> -->
                                            <!-- <th class="vertical-align" width="220">Item Description</th> -->
                                            <!-- <th class="vertical-align" width="120">UOM</th> -->
                                            <th class="vertical-align" width="100">Article</th>
                                            <th class="vertical-align" width="100">Garment Qty</th>
                                            <th class="vertical-align" width="80">Receive Qty</th>
                                            <th class="vertical-align" width="80">
                                                <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Consumption">Cons.</a>
                                            </th>
                                            <th class="vertical-align" width="80">Cutting Percent</th>
                                            <th class="vertical-align" width="80">Total Issued</th>
                                            <th class="vertical-align" width="100">Inventory</th>
                                            <th class="vertical-align" width="100">Stock</th>
                                            <th class="vertical-align" width="80">Shrinkage</th>
                                            <th class="vertical-align" width="80">Width</th>
                                            <th class="vertical-align" width="80">Pkg</th>
                                            <th class="vertical-align">Total&nbsp;Yds (Roll)</th>
                                            <th v-if="fields.requisition_type == 2" class="vertical-align">&nbsp;</th>
                                            <th class="vertical-align" width="80">
                                                <p v-if="fields.requisition_type == 2">Requisition Yds</p>
                                                <p v-else>Requisition Roll</p>
                                            </th>
                                            <th class="vertical-align" width="120">Shade(Roll)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="xyz-body">
                                        <template v-for="(value, i) in selectedItems">

                                        
                                        <tr class="type-active top_fixed_area">
                                            <td colspan="4">
                                                <h4 class="capilize text-primary" >
                                                    {{ value.item_name }}
                                                </h4>
                                            </td>
                                            <td>
                                                <!-- <input type="number" step="any" v-model="details.cutting_percentage" class="form-control cursor-pointer" @input="onGlobalChagne(details, 'cutting_percentage')"> -->
                                            </td>
                                            <td ></td>
                                            <td class="text-primary font-weight-bold">{{ value.qc_bin_qty }}</td>
                                            <td class="text-primary font-weight-bold">{{ value.stock_qty }}</td>
                                            <!-- <td colspan="7">{{ parseFloat(details.total_stock).toFixed(2) }}</td> -->
                                            <td v-if="fields.requisition_type == 2">&nbsp;</td>
                                            <td v-else colspan="6"></td>
                                        </tr>
                                        
                                            <tr class="top_fixed_color">
                                                <td colspan="12">{{ value.description }}</td>
                                                <td v-if="fields.requisition_type == 2">
                                                    <input v-if="value.shrinkage_row > 0" type="checkbox" id="check_all" v-model="value.checked" style="width:20px; height: 20px;" @click="updateCheckedStatus($event, value.shrinkage_width)">
                                                </td>
                                                <td colspan="2"></td>
                                                <!-- <td>{{ value.art_name }}</td> -->
                                            </tr>
                                            <tr style="white-space: nowrap;">
                                                <!-- <td :rowspan="value.shrinkage_row">{{ value.description }}</td> -->
                                                <td :style="value.shrinkage_row > 1 ? 'vertical-align:top;' : 'vartical-align:middle;'" :rowspan="value.shrinkage_row">{{ value.art_name }}</td>
                                                <td class="text-center" :style="value.shrinkage_row > 1 ? 'vertical-align:top;' : 'vartical-align:middle;'" :rowspan="value.shrinkage_row" :class="value.order_qty > 0?'table-success':'table-warning'">
                                                    <input type="number" step="any" v-model="value.garment_qty" class="form-control cursor-pointer bg-white text-center">
                                                </td>
                                                <td class="text-center" :style="value.shrinkage_row > 1 ? 'vertical-align:top;' : 'vartical-align:middle;'" :rowspan="value.shrinkage_row"> {{ value.receive_qty }}</td>
                                                <td class="text-center" :style="value.shrinkage_row > 1 ? 'vertical-align:top;' : 'vartical-align:middle;'" :rowspan="value.shrinkage_row">{{ value.consumption }}</td>
                                                <td class="text-center table-warning" :style="value.shrinkage_row > 1 ? 'vertical-align:top;' : 'vartical-align:middle;'" :rowspan="value.shrinkage_row">
                                                    <input type="number" step="any" v-model="value.cutting_percentage" class="form-control cursor-pointer bg-white text-center">
                                                </td>

                                                <td class="text-center" :style="value.shrinkage_row > 1 ? 'vertical-align:top;' : 'vartical-align:middle;'" :rowspan="value.shrinkage_row">{{ parseFloat(value.issue_qty).toFixed(2) }} {{ value.uom_name }}</td>
                                                <td class="text-center" :style="value.shrinkage_row > 1 ? 'vertical-align:top;' : 'vartical-align:middle;'" :rowspan="value.shrinkage_row">{{ value.qc_bin_qty }} {{ value.uom_name }}</td>
                                                <td class="text-center" :style="value.shrinkage_row > 1 ? 'vertical-align:top;' : 'vartical-align:middle;'" :rowspan="value.shrinkage_row">{{ value.stock_qty }} {{ value.uom_name }}</td>
                                            </tr>
                                            <template v-if="value.shrinkage_row > 0">
                                                <tr v-for="(shrink_wid,s) in value.shrinkage_width"  style="white-space: nowrap;" class="text-center">
                                                    <td :class="shrink_wid.shrinkage != null && shrink_wid.qty > 0?'table-success':'table-warning'">
                                                        <!-- <input type="text" step="any" v-model="shrink_wid.shrinkage" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()"> -->
                                                        {{ shrink_wid.shrinkage }}
                                                    </td>
                                                    <td :class="shrink_wid.width != null && shrink_wid.qty > 0?'table-success':'table-warning'">
                                                        <!-- <input type="text" step="any" v-model="shrink_wid.width" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @focus="$event.target.select()"> -->
                                                        {{ shrink_wid.width }}
                                                    </td>
                                                    <td :class="shrink_wid.width != null && shrink_wid.qty > 0?'table-success':'table-warning'">
                                                        {{ shrink_wid.package }}
                                                    </td>
                                                    <td>
                                                        <a @click="onClickRollDetails(value.description, shrink_wid, shrink_wid.available_qty, 'view', i, s)" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Roll" class="number fwb">{{ shrink_wid.available_qty }} ({{ shrink_wid.no_of_roll }})</a>
                                                    </td>
                                                    <td v-if="fields.requisition_type == 2">
                                                        <input v-if="parseInt(shrink_wid.no_of_roll) > 0" type="checkbox" v-model="shrink_wid.check" style="width:20px; height: 20px;" @click="updateCheckedStatus($event, [shrink_wid])">
                                                    </td>
                                                    <td>
                                                        <p v-if="shrink_wid.no_of_roll == 0">-</p>
                                                        <div v-else class="info-box1 has-float-text">
                                                            <input v-if="fields.requisition_type == 3" type="number" step="any" v-model="shrink_wid.pcs" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);">
                                                            <a v-else-if="fields.requisition_type == 4" @click="onClickRollDetails(value.description, shrink_wid, shrink_wid.available_qty, 'requisition', i, s)" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Roll" class="number fwb">{{ shrink_wid.pcs }}</a>
                                                            <a v-else @click="onClickRollDetails(value.description, shrink_wid, shrink_wid.available_qty, 'requisition', i, s)" data-toggle="tooltip" data-placement="top" title="" data-original-title="Click To Show Roll" class="number fwb">{{ shrink_wid.qty }}</a>

                                                        </div>
                                                    </td>
                                                    <td>
                                                        {{ shrink_wid.shade_info }}
                                                    </td>
                                                    <!-- <td v-if="shrink_wid.qty > 0" class="text-center" :class="shrink_wid.check?'table-success':'table-warning'">
                                                        <input type="checkbox" v-model="shrink_wid.check" :id="'checkbox_'+i+s" style="width:20px; height: 20px;">
                                                    </td>
                                                    <td v-else>
                                                        <p class="text-center">-</p>
                                                    </td> -->
                                                </tr>
                                            </template>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="panel panel-info border-panel">
                    <div class="panel-body">
                        <div class='row'>
                            <div class='col-sm-4'>
                                <div class="form-group has-float-label mb-0">
                                    <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="1"></textarea>
                                    <label for="remarks">Remarks</label>
                                </div>
                            </div>
                            <div class='col-sm-8'>
                                <div class='row'>

                                    <div class="col-sm-2 pr-0">
                                        <div class="form-group has-float-label has-required">
                                            <v-select v-model="fields.ref_order_id" :options="order_list" label="order_code" :reduce="(order) =>order.order_id" id="ref_order_id" @search="onOrderSearch" placeholder="Search order No. ...">
                                                <template slot="no-options">
                                                    Type to search Order No. ...
                                                </template>
                                            </v-select>
                                            <label for="ref_order_id">Ref Order No.</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="form-group has-float-label has-required mb-0">
                                            <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.requisition_date" required>
                                            <label for="issueDate"> Requisition Date</label>
                                        </div>
                                    </div>
                                    <!-- <div class="col-sm-3 pr-0">
                                        <div class="form-group has-float-label has-required">
                                            <v-select 
                                                v-model="fields.cutting_floor" 
                                                :options="cutting_floors" 
                                                label="label" 
                                                :reduce="(item) => item.value" 
                                                id="cutting_floor" 
                                                placeholder="cutting floor">
                                            </v-select>
                                            <label for="cutting_floor">Cutting Floor</label>
                                        </div>
                                    </div> -->
                                    <div class="col-sm-3 pr-0">
                                        <div class="form-group has-float-label has-required">
                                            <v-select 
                                                v-model="fields.sewing_floor" 
                                                :options="sewing_floors" 
                                                label="label" 
                                                :reduce="(item) => item.value" 
                                                id="sewing_floor" 
                                                placeholder="select a floor">
                                            </v-select>
                                            <label for="sewing_floor">Floor</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 pb-0">
                                        <div class="form-group has-required has-float-label">
                                            <div class="info-box1 has-float-text">
                                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total" class="number fwb">
                                                    {{ totalCalculate() }}
                                                </a>
                                                <p>Total
                                                    <span v-if="fields.requisition_type == 2"> Yds</span>
                                                    <span v-else>Roll</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class='col-sm-2 pr0'>
                                        <div class="submit-invoice invoice-save-btn pull-right">
                                            <button type="button" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div v-else class="panel panel-info border-panel">
            <div class="panel-body">
                <h4 v-if="fields.unit_id === ''" class="text-center text-red">Please Select Unit </h4>
                <h4 v-else-if="fields.buyer_id === ''" class="text-center text-red">Please Select Buyer </h4>
                <h4 v-else-if="fields.order_id === ''" class="text-center text-red">Please Select Order </h4>
                <h4 v-else class="text-center text-red">Please Select items for issue </h4>
            </div>
        </div>
        <!-- search load modal -->
        <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
          <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row w-100">
                        <div class="col-md-4 d-flex">
                            <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                            <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Item </h5>
                        </div>
                        <div class="col-4 p-0 text-center">

                        </div>
                        <div class="col-md-4 d-flex justify-content-end">
                            <!-- <div class="icon-input">
                                <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." @input="allItemChecked"/>
                                <i class="fa fa-search"></i>
                            </div> -->
                            <div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" >
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="h-min-400">
                      <div class="modal-content-result" id="content-result-common">
                        <div v-if="itemLoading" class="animationLoading">
                            <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                        </div>
                        <div v-else class="item_section">
                            <div class="panel">
                                <div class="panel-body pl-0 pr-0">
                                    <div class="table-responsive"  style="max-height: calc(100vh - 190px)">
                                    <table class="table table-bordered table-fixed table-head table-sm table-quick" id="itemList" style= "width:100%">
                                        <thead>
                                            <tr class="text-center sticky-top active">
                                                <th style="width:2% !important" rowspan="2"></th>
                                                <th class="vertical-align"  rowspan="2" style= " width:6% !important">Order</th>
                                                <th class="vertical-align"  rowspan="2" style= " width:6% !important">ITEM</th>
                                                <th class="vertical-align"  rowspan="2" style= " width:6% !important">COLOR</th>
                                                <th class="vertical-align"  rowspan="2" style= " width:6% !important">ARTICLE</th>
                                                <th class="vertical-align"  rowspan="2" style= " width:6% !important">CONSUMPTION</th>
                                                <th class="vertical-align"  rowspan="2" style= " width:6% !important">UOM </th>
                                                <th class="vertical-align"  rowspan="2" style= " width:6% !important">NON QC QTY </th>
                                                <th class="vertical-align"  style= " width:6% !important" colspan="2">QC QTY </th>
                                                <th class="vertical-align"  rowspan="2" style= " width:6% !important">Stock QTY </th>
                                                <th class="vertical-align"  rowspan="2" style= " width:6% !important">Relaxation Issued </th>
                                            </tr>
                                            <tr class="text-center">
                                                <th>NON BIN</th>
                                                <th>BIN</th>
                                            </tr>
                                            <tr>
                                                <td colspan="7" class="text-right"><b>Total</b></td>
                                                <td class="text-right"><b>{{ itemList.reduce((total,{non_qc_qty}) => parseFloat(total)+parseFloat(non_qc_qty||0),0).toFixed(2) }}</b></td>
                                                <td class="text-right"><b>{{ itemList.reduce((total,{qc_non_bin_qty}) => parseFloat(total)+parseFloat(qc_non_bin_qty||0),0).toFixed(2) }}</b></td>
                                                <td class="text-right"><b>{{ itemList.reduce((total,{qc_bin_qty}) => parseFloat(total)+parseFloat(qc_bin_qty||0),0).toFixed(2) }}</b></td>
                                                <td class="text-right"><b>{{ itemList.reduce((total,{stock_qty}) => parseFloat(stock_qty||0),0).toFixed(2) }}</b></td>
                                                <td class="text-right"><b>{{ itemList.reduce((total,{relaxation_qty}) => parseFloat(relaxation_qty||0),0).toFixed(2) }}</b></td>
                                            </tr>
                                        </thead>

                                        <tbody class="xyz-body">
                                            <tr v-for="(item, f) in itemList" :key="f" class="text-center" style="white-space: nowrap;">
                                                <td class="text-center">
                                                    <template >
                                                        <div v-if="item.clr_checking" class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                            <input type="checkbox" class="custom-control-input" :id="'item-'+f" v-model="selectedItems" :checked="selectedItems.map(fab => fab.group_key).includes(item.group_key) ? true : false" :value="item" :disabled="Number(item.qc_bin_qty) <= 0">
                                                            <label class="custom-control-label control-labelbox" :for="'item-'+f"></label>
                                                        </div>
                                                    </template>
                                                </td>
                                                <td> {{ item.order_code }}</td>
                                                <td> {{ item.item_name }}</td>
                                                <td> 
                                                    {{ item.clr_name }}
                                                    <p v-if="!item.clr_checking" class="text-red">This color does not match the PO color, please contact the "MIS" team to sync it.</p>
                                                </td>
                                                <td> {{ item.art_name }}</td>
                                                <td> {{ item.consumption }}</td>
                                                <td> {{ item.uom_name }}</td>
                                                <td class="table-warning text-right"> {{ item.non_qc_qty }}</td>
                                                <td class="table-info text-right"> {{ item.qc_non_bin_qty }}</td>
                                                <td class="table-success text-right"> {{ item.qc_bin_qty }}</td>
                                                <td class="table-success text-right"> {{ item.stock_qty }}</td>
                                                <td class="table-success text-right"> {{ item.relaxation_qty }}</td>
                                            </tr>
                                            <tr v-if="itemList.length === 0" >
                                                <td colspan="9"> <h4 class="text-center"> No item found! </h4></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                            </div>

                        </div>
                      </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div style="display: flex; justify-content: center;">

                    </div>
                    <div style="display: flex; justify-content: center;">

                    </div>
                  <div class="inner_buttons">

                    <button class=" btn btn-sm btn-outline-success confirm-disbursed" id="modal_data" type="submit" tabindex="0" @click="selectedOk">
                     <i class="las la-check"></i> Done
                    </button>
                    <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal"><i class="las la-times"></i> Cancel </a>

                  </div>
                </div>
            </div>
          </div>
        </div>

        <!-- roll details -->
        <div class="modal fade apps-modal apps-data-modal" id="sizeQtyModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height:auto;left:5%;width: 65%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h4 class="font-weight-bold text-center"> Roll Info</h4>
                        <h6>* {{ roll_info.description }}</h6>
                        <hr>
                        <div class="item_section row">
                            <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                                <template v-if="fields.requisition_type == 4 && roll_info.category != 'view'">
                                    <table v-if="!shade_flag" class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                        <thead>
                                            <tr>
                                                <th>Shrinkage</th>
                                                <th>Width</th>
                                                <th>Shade</th>
                                                <th>Total Rolls</th>
                                                <th>Roll Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="roll in roll_info.shade_data">

                                                <td>{{ roll_info.shrinkage }}</td>
                                                <td>{{ roll_info.width }}</td>
                                                <td>{{ roll.shade_name }}</td>
                                                <td>
                                                    <a @click="onClickShadData(roll.data)" class="text-sucess">{{ roll.total_roll }}</a>
                                                </td>
                                                <td>
                                                    <input type="number" step="any" v-model="roll.pcs" class="form-control cursor-pointer" onkeypress="return IsNumeric(event);" @input="onChangeCheckRoll()">
                                                </td>
                                            </tr>
                                            <tr v-if="roll_info.shade_data.length === 0">
                                                <td colspan="5" class="text-center">No roll found!</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <template v-if="shade_flag">
                                        <a @click="shade_flag = !shade_flag" class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                                        <i class="las la-chevron-left"></i> Back
                                        </a>
                                        <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                            <thead>
                                                <tr>
                                                    <th>Roll</th>
                                                    <th>Package</th>
                                                    <th>Shrinkage</th>
                                                    <th>Width</th>
                                                    <th>Shade</th>
                                                    <th>Qty</th>
                                                    <th>Remaining</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="roll in shade_roll">
                                                    <td>{{ roll.roll }}</td>
                                                    <td>{{ roll.package }}</td>
                                                    <td>{{ roll.shrinkage_group }}</td>
                                                    <td>{{ roll.fab_width }}</td>
                                                    <td>{{ roll.shade }}</td>
                                                    <td>{{ roll.qty }}</td>
                                                    <td>{{ roll.remaining_qty }}</td>
                                                </tr>
                                                <tr v-if="roll_info.data.length === 0">
                                                    <td colspan="7" class="text-center">No roll found!</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </template>
                                </template>
                                <template v-else>
                                    <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                        <thead>
                                            <tr>
                                                <th v-if="roll_info.category != 'view'">
                                                    <input type="checkbox" v-model="roll_info.checked" style="width:20px; height: 20px;" @change="onChangeCheckAll()">
                                                </th>
                                                <th>Roll</th>
                                                <th>Package</th>
                                                <th>Shrinkage</th>
                                                <th>Width</th>
                                                <th>Shade</th>
                                                <th>Qty</th>
                                                <th>
                                                    <template v-if="roll_info.category == 'view'">Remaining</template>
                                                    <template v-else>Requisition Yds</template>
                                                </th>
                                                <th>Requisition No</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="roll in roll_info.data">
                                                <td v-if="roll_info.category != 'view'">
                                                    <input type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.id" style="width:20px; height: 20px;" @change="onChangeCheckRoll()">
                                                </td>
                                                <td>{{ roll.roll }}</td>
                                                <td>{{ roll.package }}</td>
                                                <td>{{ roll.shrinkage_group }}</td>
                                                <td>{{ roll.fab_width }}</td>
                                                <td>{{ roll.shade }}</td>
                                                <td>{{ roll.qty }}</td>
                                                <td>
                                                    <template v-if="!roll.checked">
                                                        {{ roll.remaining_qty }}
                                                    </template>
                                                    <template v-else>
                                                        <input type="number" step="any" :id="'rem_'+roll.id" v-model="roll.remaining_qty" @input="onChangeCheckRoll()" class="form-control" :max="roll.qty">
                                                    </template>
                                                </td>
                                                <td>{{ roll.requisition_no }}</td>
                                            </tr>
                                            <tr v-if="roll_info.data.length === 0">
                                                <td colspan="8" class="text-center">No roll found!</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </template>

                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col">
                                <div class="info-box1 has-float-text">
                                    <a v-if="roll_info.category != 'view'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Qty"  class="number">
                                        <span v-if="fields.requisition_type == 4">
                                            {{ total_roll_pcs(roll_info.shade_data) }}
                                        </span>
                                        <span v-else>
                                            {{ total_roll_yds(roll_info.data) }}
                                        </span>
                                    </a>
                                    <a v-else class="number">{{ roll_info.total_yds }}</a>
                                    <p>Total Yds</p>
                                </div>
                            </div>
                            <div class="col pl-0">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="okModal"> <i class="fa fa-check"></i> OK &nbsp; </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
    export default {
        name: "CuttingRequisitionCreate",
        components: {
            //
        },
        data() {
            return {
                url: window.location.origin,
                order_list:[],
                clr_list:[],
                items:[],
                errors:{},
                total_yds: 0,
                total_pcs: 0,
                roll_info:{
                    checked: false,
                    description: '',
                    shrinkage: '',
                    width: '',
                    shade_data: [],
                    category: '',
                    total_yds: 0,
                    item_key: '',
                    clr_key: '',
                    shrinkage_key: '',
                    data:[]
                },
                fields:{
                    unit_id:"",
                    req_type:"",
                    order_id:"",
                    ref_order_id:"",
                    os_order_id:"",
                    style_id:"",
                    buyer_id:"",
                    remarks:"",
                    stl_no:"",
                    requisition_date: '',
                    type: "",
                    requisition_type: 2,
                    requisition_category: null,
                    requisition_for: 1,
                    cpm_id: null,
                    cutting_floor: '',
                    sewing_floor: ''
                },
                shade_flag: false,
                shade_roll: [],
                unitList: [],
                buyerList: [],
                itemList: [],
                selectedItems: [],
                uomList: [],
                employees: [],
                item_type: [{key:"Fabric",value:1},{key:"Accessories",value:2}],
                requisition_type: [{key:"Bulk",value:2},{key:"Size Side",value:3},{key:"FTL",value:4}],
                requisition_category: [{key:"Cutting No",value:1},{key:"Order No",value:2}],
                requisition_for: [{key:"Regular",value:1},{key:"Relaxation",value:2}],
                loading:false,
                itemLoading:false,
                req_flag:false,
                ord_search_flag:false,
                rq_order: "",
                rq_order_id: ""
            };
        },
        props: ["attributes"],
        created() {
            
            this.buyerList = this.attributes.buyerList;
            this.uomList = this.attributes.uomList;
            this.unitList = this.attributes.unitList;
            this.fields.requisition_date = this.attributes.current_date;
            // this.fields.type = 1;            
            this.fields.req_type = this.attributes.req_type;
            this.rq_order = this.attributes.rq_order;
            this.rq_order_id = this.attributes.rq_order_id;
            this.fields.order = this.rq_order ?? '';
            this.fields.order_id = this.rq_order ?  this.rq_order.order_id : "";          
            this.fields.unit_id = this.rq_order ? this.rq_order.msr_unit_id : this.attributes.unit_id;
            this.fields.buyer_id = this.rq_order ? this.rq_order.mr_buyer_b_id : this.attributes.buyer_id;
            this.fields.stl_no = this.rq_order ? this.rq_order.msr_stl_no : "";
            this.fields.order_qty = this.rq_order ? this.rq_order.msr_qty : "";
            this.fields.msr_req_id = this.attributes.req_rq;
            console.log(this.fields.msr_req_id);
            this.fields.type = this.rq_order ? '' : 1;
            this.fields.cutting_floor = '';
            this.fields.sewing_floor = '';
            const cpmId = this.attributes?.cpm_id;

            if (cpmId !== undefined && cpmId > 0) {
                this.fields.requisition_category = 1;
                this.fields.cpm_id = cpmId;
            }
        },
        mounted() {
            if (window.location.href.split('/')[5] == 'foc-requisitions') {
                this.requisition_type = [
                    {key:"Sample", value:5}
                ]
                this.fields.requisition_type = 5
            } else {
                this.requisition_type = [
                    {key:"Bulk", value:2},
                    {key:"Size Side", value:3},
                    {key:"FTL", value:4}
                ]
                this.fields.requisition_type = 2
            }

            // if(this.fields.order){
            //     this.onClickFilter('manual');
            // }
        },
        watch: {
            'fields.unit_id': function(newVal, oldVal) {
                this.fields.cutting_floor = this.cutting_floors[0].value || '';
            },
        },
        computed: {
            floors() {
                return this.attributes.floors[this.fields.unit_id] || [];
            },
            cutting_floors() {
                return this.floors['Cutting'] || [];
            },
            sewing_floors() {
                return this.floors['Sewing'] || [];
            },
        },
        methods: {
            dataChange(type){

            },

            onSearch(search, loading){
                if(this.fields.unit_id != '' && search.length) {
                    loading(true);
                    axios.get('/hr/unit-associate-search', {
                        params: {
                          keyword: search,
                          unit_id: this.fields.unit_id
                        }
                    })
                    .then(response => {
                        this.employees = response.data
                        // console.log(response.data)
                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true
                    })
                    .finally(() => {
                        loading(false);
                    })
                }
            },
            setData(loadType)
            {
                console.log(this.fields.order);
                this.fields.style_id = this.fields.order.stl_id;
                this.fields.order_qty = this.fields.order.order_qty;
                this.fields.stl_no = this.fields.order.stl_no;
                this.fields.order_id = this.fields.order.order_id;
                this.fields.os_order_id = this.fields.order.os_order_id;
                if(this.rq_order){
                    this.fields.stl_no = this.rq_order.msr_stl_no;
                    this.fields.order_qty = this.rq_order.msr_qty;
                    this.fields.style_id = this.rq_order.msr_style;
                }
                
                this.onClickFilter(loadType);
            },
            onOrderSearch(search, loading = null) {
                if (search.length) {
                    clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        loading(true);
                        this.order_list = [];
                        axios
                            .get(`/production/buyer-order-list?search_text=${search}&b_id=${this.fields.buyer_id}`)
                            .then((response) => {
                                // console.log(response);
                                this.order_list = response.data;
                                // console.log(this.order_list);
                            })
                            .catch((error) => {
                                console.log(error);
                                this.errors = true;
                            })
                            .finally(() => {
                                loading(false);
                            });
                    }, 1000);
                }
            },
            onClickFilter(loadType){
                let flag = 0;
                let message = 'Something wrong, please try again!';
                if(this.fields.unit_id === ''){
                    flag = 1;
                    message = 'Unit fields is required';
                }
                if(this.fields.requisition_category == 1) {
                    if(this.fields.cpm_id === null){
                        flag = 1;
                        message = 'Cut plan no fields is required';
                    }
                    /*if(flag === 0){
                        $("#right_modal_common").modal('show');
                        this.selectedItems = [];
                        this.filterCpmSearch(loadType);
                    }else{
                        console.log(message);
                        $.notify(message, 'error');
                    }*/
                } else {
                    if(this.fields.buyer_id === ''){
                        flag = 1;
                        message = 'Buyer fields is required';
                    }else if(this.fields.order_id === ''){
                        flag = 1;
                        message = 'Order fields is required';

                    }
                }
                if(flag === 0){
                    $("#right_modal_common").modal('show');
                    this.selectedItems = [];
                    console.log(this.fields);
                    this.filterIssueSearch(loadType);
                }else{
                    console.log(message);
                    $.notify(message, 'error');
                }
            },
            filterCpmSearch(loadType){
                this.itemLoading = true;

                axios.get(this.url+'/production/raw-material/cpm-info', {
                    params: this.fields,
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        this.itemList = response.data.value;
                        // this.itemList = Array.isArray(response.data.value)
                        //   ? response.data.value
                        //   : JSON.parse(JSON.stringify(response.data.value));
                        this.fields.ref_order_id = this.fields.order_id;
                        if(loadType == 'auto'){
                            this.setItemsAuto();
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }

                    setTimeout(() => this.itemLoading = false, 500);

                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            filterIssueSearch(loadType){
                this.itemLoading = true;

                axios.get(this.url+'/store_inventory/stock-order-wise-item-fabric', {
                    params: this.fields,
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        this.itemList = response.data.value;
                        // this.itemList = Array.isArray(response.data.value)
                        //   ? response.data.value
                        //   : JSON.parse(JSON.stringify(response.data.value));
                        this.fields.ref_order_id = this.fields.order_id;
                        if(loadType == 'auto'){
                            this.setItemsAuto();
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }

                    setTimeout(() => this.itemLoading = false, 500);

                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            setItemsAuto(){
                Object.values(this.fields.requisition.req_items).forEach(item_id => {
                    this.selectedItems.push(this.itemList[item_id]);
                });
                setTimeout(() => this.selectedOk(), 500);
            },
            selectedOk(){
                if (this.selectedItems && this.selectedItems.length) {
                    const item = this.selectedItems[0];

                    this.fields.stl_no = item?.stl_no || '';
                    this.fields.stl_id = item?.stl_id || '';
                    this.fields.order_qty = item?.order_qty || '';

                    $('.close').click();
                }else{
                    $.notify('No item choose!', 'error');
                }
            },
            /*onGlobalChagne(data, col){
                let self = this;
                $.each(data.values, function(key, val){
                    if(col == 'cutting_percentage'){
                        val.cutting_percentage = data.cutting_percentage;
                        this.onChangeReq(val)
                    }
                });
            },*/
            onChangeReq(value){
                if(parseFloat(value.cutting_percentage) > 0 && parseFloat(value.order_qty) > 0){

                    value.required_qty = parseFloat(parseFloat((value.cutting_percentage/100)*value.order_qty)+parseFloat(value.order_qty)).toFixed(2);
                    if(value.required_qty < 0){
                        value.required_qty = 0;
                    }
                }else{
                    value.required_qty = 0;
                }
            },

            onClickRollDetails(description, shrinkage_data, total_yds, category, itemkey, shrinkageKey){

                let checkedAll = false;
                if(shrinkage_data.available_qty == shrinkage_data.qty){
                    checkedAll = true;
                }
                this.roll_info = {
                    'checked': checkedAll,
                    'description': description,
                    'category': category,
                    'shrinkage': shrinkage_data.shrinkage,
                    'width': shrinkage_data.width,
                    'data': shrinkage_data.data,
                    'shade_data': shrinkage_data.shade_data,
                    'item_key': itemkey,
                    // 'clr_key': clrKey,
                    'clr_key': 0,
                    'shrinkage_key': shrinkageKey,
                    'total_yds': total_yds,
                };
                $('#sizeQtyModal').modal('show');
            },
            total_roll_yds(data){
                let total = 0;
                $.each(data, function(index, val){
                    if(val.checked){
                        total += parseFloat(val.remaining_qty);
                    }
                });
                return total;
            },
            total_roll_pcs(data){
                let total = 0;
                $.each(data, function(index, val){
                    total += parseInt(val.pcs) > 0?parseInt(val.pcs):0;
                });
                return total;
            },
            okModal(){
                $('#sizeQtyModal').modal('hide');
            },
            onChangeCheckAll(){
                if(this.roll_info.checked){
                    $.each(this.roll_info.data, function(index, val){
                        val.checked = true;
                    });
                }else{
                    $.each(this.roll_info.data, function(index, val){
                        val.checked = false;
                    });
                }
                this.onChangeCheckRoll();
            },
            updateCheckedStatus(event, data) {
                $.each(data, function(dKey, subItem){
                    let total = 0;
                    $.each(subItem.data, function(index, item){
                        item.checked = event.target.checked;
                        if (item.checked) {
                            total += parseFloat(item.remaining_qty);
                        }
                    });
                    subItem.qty = total;
                    subItem.check = event.target.checked;
                });
            },
            onChangeCheckRoll(){
                let total = 0;
                let count = 0;
                let item_key = this.roll_info.item_key;
                let clr_key = this.roll_info.clr_key;
                let shrinkage_key = this.roll_info.shrinkage_key;
                if(this.fields.requisition_type == 4){
                    $.each(this.roll_info.shade_data, function(index, val){
                        if(parseInt(val.pcs) > parseInt(val.total_roll)){
                            $.notify('Total roll can not be exists input roll', 'error');
                            val.pcs = parseInt(val.total_roll);
                        }
                        if(parseInt(val.pcs) > 0){
                            count += 1;
                            total += parseInt(val.pcs);
                        }
                    });

                    // this.selectedItems[item_key].values[clr_key].shrinkage_width[shrinkage_key].pcs = total;
                    this.selectedItems[item_key].shrinkage_width[shrinkage_key].pcs = total;
                }else{
                    $.each(this.roll_info.data, function(index, val){
                        if(val.checked){
                            count += 1;
                            total += parseFloat(val.remaining_qty);
                        }
                    });

                    this.selectedItems[item_key].shrinkage_width[shrinkage_key].pcs = count;
                    this.selectedItems[item_key].shrinkage_width[shrinkage_key].qty = total;
                    if(this.selectedItems[item_key].shrinkage_width[shrinkage_key].no_of_roll == count){
                        this.selectedItems[item_key].shrinkage_width[shrinkage_key].check = true;
                        this.roll_info.checked = true;
                    }else{
                        this.roll_info.checked = false;
                        this.selectedItems[item_key].shrinkage_width[shrinkage_key].check = false;
                    }

                }
                // this.roll_info.total_yds = total;
            },
            formSubmit(){
                if(this.selectedItems.length > 0)
                {
                    let count = 0;
                    let qty = 0;
                    let pcs = 0;
                    let msg = '';
                    Object.values(this.selectedItems).forEach((item) => {
                        
                            Object.values(item.shrinkage_width).forEach((s) => {
                                if(parseFloat(s.qty) > 0){
                                    qty = 1;
                                    if(parseInt(item.cutting_percentage) == 0){
                                        msg = 'Cutting percentage can not be null!';
                                        count++;
                                        return ;
                                    }
                                }
                                if(parseInt(s.pcs) > 0){
                                    pcs = 1;
                                    if(parseInt(item.cutting_percentage) == 0){
                                        msg = 'Cutting percentage can not be null!';
                                        count++;
                                        return ;
                                    }
                                }
                                if(parseFloat(s.qty) > 0 || parseInt(s.pcs) > 0) {
                                    if(parseInt(item.garment_qty) == 0){
                                        msg = 'Garment qty can not be null!';
                                        count++;
                                        return ;
                                    }
                                }
                            });
                        
                    });
                    // console.log(this.fields.requisition_type)
                    // console.log(pcs)
                    if(this.fields.requisition_type == 4 || this.fields.requisition_type == 3){
                        if(pcs == 0){
                            msg = 'Requisition Roll can not be null!';
                            count++;
                        }
                    }else{
                        if(qty == 0){
                            msg = 'Requisition item can not be null!';
                            count++;
                        }
                    }

                    if(this.fields.sewing_floor == '' && !this.fields.sewing_floor){
                        msg = 'Floor can not be null!';
                        count++;
                    }
                    
                    if(count === 0)
                    {
                        $('.app-loader').show();
                        this.fields.items = this.selectedItems;
                        axios.post(this.url + "/production/raw-material/requisitions", this.fields)
                        .then((response) => {
                            $('.app-loader').hide();
                            // console.log(response);
                            if (response.data.type === "success") {
                                window.location.href = response.data.url;
                            }
                            $.notify(response.data.message, response.data.type);
                        })
                        .catch((error) => {
                            $.notify("Something wrong, please try again!", "error");
                        });
                    }else{
                        $.notify(msg, "error");
                    }

                }else{
                    $.notify("Please select item!", "error");
                }
            },

            onClickShadData(data){
                this.shade_roll = data;
                this.shade_flag = true;

            },

            totalCalculate() {
                let totalYds = 0;
                let totalPcs = 0;

                Object.values(this.selectedItems).forEach(value => {
                    Object.values(value.shrinkage_width).forEach(val => {
                        totalYds += parseFloat(val.qty||0);
                        totalPcs += parseInt(val.pcs||0);
                    });
                });

                // Return totalYds or totalPcs based on requisition type
                return [2,5].includes(Number(this.fields.requisition_type))
                ? totalYds.toFixed(2)
                : totalPcs;
            }

        },
    };
</script>

<style scoped>
.info-box1 {
    margin-top: 0;
}
.info-box1 p {
    top: -5px;
}
.info-box1 {
    width: 100px;
    border: 1px solid #d1d1d1;
    border-radius: 5px;
    padding: 5px;
    text-align: center;
    margin: 5px;
}
.fixed_making{
    height: calc(50vh);
    overflow: auto;
}
.form-group {
    margin-bottom: 0px;
}
.panel{
    margin-bottom: 5px;
}
.panel-body-content{
    padding: 10px !important;
}
.type-active {
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}
.top_fixed_area td{
    background: #fff;
    position: sticky;
    top: 28px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 1;
}
.table-fiexed-section thead tr th{
    background: #ceebee;
    position: -webkit-sticky;
    position: sticky;
    top: -16px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 5;
}
.border-panel {
    border-radius: 7px;
    border: 1px solid #ccc;
}
.form-group input{
    height:33px !important;
}

#autosuggest__input {
    outline: none;
    position: relative;
    display: block;
    border: 1px solid #616161;
    padding: 5px;
    width: 100%;
    box-sizing: border-box;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
}

#autosuggest__input.autosuggest__input-open {
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
}

.autosuggest__results-container {
    position: relative;
    width: 100%;
}

.autosuggest__results {
    font-weight: 300;
    margin: 0;
    position: absolute;
    z-index: 10000001;
    width: 100%;
    border: 1px solid #e0e0e0;
    border-bottom-left-radius: 4px;
    border-bottom-right-radius: 4px;
    background: white;
    padding: 0px;
}

.autosuggest__results ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}

.autosuggest__results .autosuggest__results-item {
    cursor: pointer;
    padding: 15px;
}

#autosuggest ul:nth-child(1) > .autosuggest__results_title {
    border-top: none;
}

.autosuggest__results .autosuggest__results_title {
    color: gray;
    font-size: 11px;
    margin-left: 0;
    padding: 15px 13px 5px;
    border-top: 1px solid lightgray;
}

.autosuggest__results .autosuggest__results-item:active,
.autosuggest__results .autosuggest__results-item:hover,
.autosuggest__results .autosuggest__results-item:focus,
.autosuggest__results .autosuggest__results-item.autosuggest__results-item--highlighted {
    background-color: #f6f6f6;
}
.autosuggest__results ul {
    height: 200px;
    overflow: auto;
}
.top_fixed_color td{
    position: sticky;
    top: 51px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    z-index: 1;
    border-bottom: 1px solid #ccc;
    background: #ccc;
}
</style>

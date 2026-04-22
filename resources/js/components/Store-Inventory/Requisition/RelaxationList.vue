<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12">
                <div class="panel panel-info">
                    <div class="panel-heading">
                        <a class="btn btn-sm btn-outline-primary top-sec-right-btn" @click="onClickReqCreate"> <i class="fa fa-plus"></i> Add Requisition</a>
                        <a :href="url+'/store_inventory/requisition/relaxation-issue'" class="btn btn-sm btn-outline-success top-right-btn"> <i class="fa fa-list"></i> Issue List</a>
                    </div>
                    <div class="panel-body approval-list">
                        <DataTable
                            :dataUrl="dataUrl"
                            :columns="columns"
                            :screen_type="screen_type"
                            ref="inside"
                            :exports="exports"
                            @clicked="onClickIssued"
                        />
                    </div>
                </div>
            </div>
            <!-- modal -->
            <div class="modal right fade" id="right_modal_common" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
              <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> {{ open_modal_type }} Create </h5>
                            </div>
                            <div class="col-4 p-0 text-center">
                                
                            </div>
                            <div class="col-md-4 d-flex justify-content-end">
                                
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
                            <div v-if="open_modal_type == 'requisition'" class="item_section">
                                <div class="panel panel-info border-panel border-dashed mt-2">
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-sm-2 pb-0">
                                                <div class="form-group has-float-label has-required">
                                                    <v-select v-model="fields.unit_id" :disabled="roll_ids.length > 0 ? true : false" :options="attributes.unitList" label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id" placeholder="Choose unit..." id="unit"></v-select>
                                                    <label for="unit">Unit</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-2 pb-0">
                                                
                                                <div class="form-group has-float-label has-required">
                                                    <!-- <v-select v-model="challans" :filterable="false" :options="challan_list" label="challan_key"
                                                        :reduce="(challan) =>challan" id="challan_id" @search="onChallanSearch" @input="setData()" placeholder="Search challan/invoice No. ..." multiple>
                                                        <template slot="no-options">
                                                            Type to search Challan/Invoice No. ...
                                                        </template>
                                                    </v-select>
                                                    <label for="challan_id">Challan/Invoice No.</label> -->
                                                     <v-select v-model="fields.order_id" :filterable="false" :options="order_list" label="order_code"
                                                        :reduce="(order) =>order.order_id" id="order_id" @search="onOrderSearch" @input="fetchOrderColors()">
                                                        <template slot="no-options">
                                                            Type to search Order No. ...
                                                        </template>
                                                    </v-select>
                                                    <label for="order_id">Order No.</label> 
                                                </div>
                                            </div>
                                            
                                            
                                            <div class="col-sm-4 pb-0">
                                                <div class="form-group has-float-label">
                                                    <v-select v-model="fields.clr_id" multiple :options="colorList" label="clr_name" :reduce="(clr) =>clr.clr_id" id="clr_id" placeholder="Search Color ...">
                                                        <template slot="no-options">
                                                            Type to search color ...
                                                        </template>
                                                    </v-select>
                                                    <label for="clr_id">Color</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-4 pb-0">
                                                <button type="button" class="btn btn-outline-success btn-sm" @click="getAllRolls" :disabled="disableGetRollBtn"><i class="fa fa-search"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="resultFlag">

                                    <div class="panel panel-info border-panel border-dashed">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="form-group has-float-label has-required">
                                                        <input type="number" v-model="fields.order_qty" class="form-control text-right" readonly="">
                                                        <label for="">Order Qty (Yds)</label>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group has-float-label has-required">
                                                        <input type="number" :disabled="roll_ids.length > 0 ? true : false" v-model="fields.cutting_qty" @input="totalRequiredQty()" class="form-control text-right">
                                                        <label for="">Cutting Qty</label>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group has-float-label has-required">
                                                        <input type="number" :disabled="roll_ids.length > 0 ? true : false" v-model="fields.consumption" @input="totalRequiredQty()" class="form-control text-right">
                                                        <label for="">Gross Consumption</label>
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group has-float-label has-required">
                                                        <input type="number" v-model="fields.required_qty" class="form-control text-right" readonly="">
                                                        <label for="">Required Qty (Yds)</label>
                                                    </div>
                                                </div>
                                                <div class="col-2 text-right pa-7">
                                                    <div class="form-group has-float-label has-required mb-0" style="margin-top: 2px;">
                                                        <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.requisition_date" readonly>
                                                        <label for="issueDate"> Requisition Date</label>
                                                    </div>
                                                </div>
                                                <div class="col-2 text-right pa-7">
                                                    <div class="submit-invoice invoice-save-btn pull-right">
                                                        <button type="button" :disabled="roll_ids.length > 0 || btnLoader ? false : true" class="btn btn-outline-success" @click="formSubmit()"> <i class="fa fa-save"></i> Create</button>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-2">
                                                    Details
                                                </div>
                                                <div class="col-3 text-center">
                                                    <b class="text-success">Total Rolls: {{ result.rolls.length }}, Total yds: {{ total_filter_yds }}</b>
                                                </div>
                                                <div class="col-3 text-center" >
                                                    <b class="text-red">Selected Rolls: {{ roll_ids.length }}, Total selected yds: {{ total_selected_yds }}</b>
                                                </div> -->
                                                <div class="col-md-12">
                                                    <div class="roll-summary-bar">
                                                        <div class="summary-chip total-chip">
                                                            <div class="chip-label">Total Rolls</div>
                                                            <div class="chip-value">{{ Object.keys(result).length > 0  ? result.rolls.length : 0 }}</div>
                                                            <div class="chip-meta">{{ total_filter_yds }} yds</div>
                                                        </div>

                                                        <div class="summary-chip selected-chip">
                                                            <div class="chip-label">Selected Rolls</div>
                                                            <div class="chip-value">{{ roll_ids.length }}</div>
                                                            <div class="chip-meta">{{ total_selected_yds }} yds</div>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="roll-summary-wrapper">
                                                        <div class="summary-card total-card">
                                                            <div class="summary-icon">
                                                                <i class="las la-layer-group"></i>
                                                            </div>
                                                            <div class="summary-content">
                                                                <div class="summary-label">Total Rolls</div>
                                                                <div class="summary-value">{{ result.rolls.length }}</div>
                                                                <div class="summary-sub">Total yds: {{ total_filter_yds }}</div>
                                                            </div>
                                                        </div>

                                                        <div class="summary-card selected-card">
                                                            <div class="summary-icon">
                                                                <i class="las la-check-circle"></i>
                                                            </div>
                                                            <div class="summary-content">
                                                                <div class="summary-label">Selected Rolls</div>
                                                                <div class="summary-value">{{ roll_ids.length }}</div>
                                                                <div class="summary-sub">Total selected yds: {{ total_selected_yds }}</div>
                                                            </div>
                                                        </div>
                                                    </div> -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel-body pa-5"> 
                                            <div class="table-container" style="position: relative;">
                                                <div class="fixed_making">
                                                    <table class="table table-bordered table-hover table-fixed table-head table-sm" id="itemList">
                                                        <thead class="top_fixed_area bg-primary">
                                                            <tr class="text-center active">
                                                                <th nowrap class="capitalize cursor-pointer text-center bg-primary text-white" width="50">
                                                                    <input type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAllRelaxRoll($event)">
                                                                </th>
                                                                
                                                                <th nowrap class="vertical-align bg-primary text-white" width="120">
                                                                    
                                                                    <b :class="search.rolls != null && search.rolls.length > 0?'text-success':'text-default'">
                                                                        Roll
                                                                        <!-- <i @click="toggleFilterModal('rolls', result.rollList, $event)" class="las la-filter f-16"></i> -->
                                                                    </b>
                                                                </th>
                                                                <th nowrap class="vertical-align bg-primary text-white" width="80">
                                                                    Sup&nbsp;Roll
                                                                </th>
                                                                <th nowrap class="vertical-align bg-primary text-white" width="120">
                                                                    
                                                                    <b :class="search.orders != null && search.orders.length > 0?'text-success':'text-default'">
                                                                        Order
                                                                        <!-- <i @click="toggleFilterModal('orders', result.orderList, $event)" class="las la-filter f-16"></i> -->
                                                                    </b>
                                                                </th>
                                                                <th nowrap class="vertical-align bg-primary text-white" width="120">
                                                                    
                                                                    <b :class="search.colors != null && search.colors.length > 0?'text-success':'text-default'">
                                                                        Color
                                                                        <!-- <i @click="toggleFilterModal('colors', result.colorList, $event)" class="las la-filter f-16"></i> -->
                                                                    </b>
                                                                </th>
                                                                <th nowrap class="vertical-align bg-primary text-white" width="110">
                                                                    
                                                                    <b :class="search.shrinkages != null && search.shrinkages.length > 0?'text-success':'text-default'">
                                                                        Shrinkage
                                                                        <!-- <i @click="toggleFilterModal('shrinkages', result.shrinkageList, $event)" class="las la-filter f-16"></i> -->
                                                                    </b>
                                                                </th>
                                                                <th nowrap class="vertical-align bg-primary text-white" width="100">
                                                                    
                                                                    <b :class="search.shades != null && search.shades.length > 0?'text-success':'text-default'">
                                                                        Shade
                                                                        <!-- <i @click="toggleFilterModal('shades', result.shadeList, $event)" class="las la-filter f-16"></i> -->
                                                                    </b>
                                                                </th>
                                                                <th nowrap class="vertical-align bg-primary text-white" width="50">Yds</th>
                                                                <th nowrap class="vertical-align bg-primary text-white" width="80">B/Width</th>
                                                                
                                                                <th nowrap class="vertical-align bg-primary text-white" width="100">
                                                                    
                                                                    <b :class="search.widths != null && search.widths.length > 0?'text-success':'text-default'">
                                                                        A/Width
                                                                        <!-- <i @click="toggleFilterModal('widths', result.widthList, $event)" class="las la-filter f-16"></i> -->
                                                                    </b>
                                                                </th>
                                                                
                                                                
                                                                <th nowrap class="vertical-align bg-primary text-white" width="80">Article</th>
                                       
                                                                <th nowrap class="vertical-align bg-primary text-white" width="80">Req.&nbsp;Status</th>
                                                         
                                                            </tr>
                                                            
                                                        </thead>
                                                        <tbody class="xyz-body">
                                                            <template v-if="Object.keys(result).length > 0">
                                                                <tr  v-for="(roll, r) in result.rolls" :key="r" :class="Number(roll.relaxation_status) === 2?'table-success':(Number(roll.relaxation_status) === 1 ? 'table-warning' : '')">
                                                                    <td class="text-center">
                                                                        <input v-if="Number(roll.relaxation_status) === 0" type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.roll_no" @change="onChangeRelaxRoll($event, roll)" style="width:20px; height: 20px;">
                                                                    </td>
                                                                    <td class="text-center">{{ roll.roll_no }}</td>
                                                                    <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                                    <td class="text-center">{{ roll.order_no }}</td>
                                                                    <td class="text-center" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 150px;" :title="roll.aw_clr_name">{{ roll.aw_clr_name }}</td>
                                                                    <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                                    <td class="text-center">{{ roll.shade }}</td>
                                                                    <td class="text-center">{{ roll.inv_yds }}</td>
                                                                    <td class="text-center">{{ roll.inv_width }}</td>
                                                                    <td class="text-center">{{ roll.act_width }}</td>
                                                                    <td class="text-center">{{ roll.art_name }}</td>
                                                                    <td class="text-center" style="white-space: nowrap;">{{ roll.relaxation }}</td>
                                                                    
                                                                </tr>
                                                            </template>
                                                            <template v-else>
                                                                <tr>
                                                                    <td colspan="12" class="text-center">No data found!</td>
                                                                </tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                </div>
                                <div v-else class="panel panel-info">
                                    <div class="panel-body">
                                        <div v-if="itemLoading" class="animationLoading">
                                            <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else-if="open_modal_type == 'issue'" class="item_section">
                                <div v-if="itemLoading" class="animationLoading">
                                    <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                </div>
                                <div v-else>
                                    <div class="panel panel-info border-panel">
                                        <div class="panel-heading">
                                            <div class="row">
                                                <div class="col-2">
                                                    Details
                                                </div>
                                                <div class="col-3 text-center">
                                                    <b class="text-success">Total Rolls: {{ Object.keys(result).length > 0  ? result.rolls.length : 0 }}, Total yds: {{ total_filter_yds }}</b>
                                                </div>
                                                <div class="col-3 text-center" >
                                                    <b class="text-red">Selected Rolls: {{ roll_ids.length }}, Total selected yds: {{ total_issued_selected_yds }}</b>
                                                </div>
                                                <div class="col-2 text-right pa-7">
                                                    <div v-if="roll_ids.length > 0" class="form-group has-float-label has-required mb-0" style="margin-top: 2px;">
                                                        <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.requisition_date" required>
                                                        <label for="issueDate"> Issue Date</label>
                                                    </div>
                                                </div>
                                                <div class="col-2 text-right pa-7">
                                                    <div v-if="roll_ids.length > 0" class="submit-invoice invoice-save-btn pull-right">
                                                        <button type="button" class="btn btn-outline-success" @click="issueSubmit()"> <i class="fa fa-save"></i> Issue</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel-body pa-5"> 
                                            <div class="table-container" style="position: relative;">
                                                <div class="fixed_making">
                                                    <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                                        <thead class="top_fixed_area">
                                                            <tr class="text-center active">
                                                                <th nowrap class="capitalize cursor-pointer text-center" width="50">
                                                                    <input type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAll($event)">
                                                                </th>
                                                                
                                                                <th nowrap class="vertical-align" width="120">
                                                                    <b :class="search.rolls != null && search.rolls.length > 0?'text-success':'text-default'">
                                                                        Roll
                                                                        <!-- <i @click="toggleFilterModal('rolls', result.rollList, $event)" class="las la-filter f-16"></i> -->
                                                                    </b>
                                                                </th>
                                                                <th nowrap class="vertical-align" width="80">
                                                                    Sup&nbsp;Roll
                                                                </th>
                                                                
                                                                <th nowrap class="vertical-align" width="50">Yds</th>
                                                                <th nowrap class="vertical-align" width="80">B/Width</th>
                                                                <th nowrap class="vertical-align" width="80">
                                                                    Order&nbsp;No
                                                                </th>
                                                                <th nowrap class="vertical-align" width="120">
                                                                    Color
                                                                </th>
                                                                <th nowrap class="vertical-align" width="80">Status</th>
                                                            </tr>
                                                            
                                                        </thead>
                                                        <tbody class="xyz-body">
                                                            <template v-if="result.rolls && result.rolls.length > 0" v-for="(roll, r) in result.rolls">
                                                                <tr :class="Number(roll.status) === 2?'table-success':''">
                                                                    <td class="text-center">
                                                                        <input v-if="Number(roll.status) != 2" type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.roll_no" @change="onChangeRoll($event, roll)" style="width:20px; height: 20px;">
                                                                    </td>
                                                                    <td class="text-center">{{ roll.roll_no }}</td>
                                                                    <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                                    <td class="text-center">{{ roll.qty }}</td>
                                                                    <td class="text-center">{{ roll.inv_width }}</td>
                                                                    <td class="text-center">{{ roll.order_code }}</td>
                                                                    <td class="text-center">{{ roll.clr_name }}</td>
                                                                    <td class="text-center">
                                                                        <span v-if="Number(roll.status) === 2">Already Issued</span>
                                                                        <span v-else-if="roll.inv_id !== null">Ready For Regular Requisition</span>
                                                                        <span v-else>Ready For Issue</span>
                                                                    </td>
                                                                </tr>
                                                            </template>
                                                            <template v-else>
                                                                <tr>
                                                                    <td colspan="8" class="text-center">No data found!</td>
                                                                </tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                    
                </div>
              </div>
            </div>
            <!-- modal end -->
            <!-- Filter Modal -->
            <div v-if="showFilterModal" class="filter-modal" :style="{ top: modalPosition.top + 'px', left: modalPosition.left + 'px' }">
                <div v-if="filter_modal.loader">
                    Loading ...
                </div>
                <div v-else class="filter-modal-content">
                    <b class="text-center text-capitalize"> {{ filter_modal.column == 'widths'?'Actual Width':filter_modal.column }} </b>

                    <!-- Search Bar -->
                    <div class="search-container">
                      <input
                        type="text"
                        v-model="filter_modal.search"
                        placeholder="Search"
                        class="search-input"
                      />
                    </div>

                    <!-- Select All Option -->
                    <div class="custom-control custom-checkbox filter-option select-all">
                        <input type="checkbox" class="custom-control-input" id="filterCheckAll" v-model="filter_modal.select_all" @change="toggleSelectAll($event, 'all')">
                        <label class="custom-control-label" for="filterCheckAll">Select All</label>
                    </div>

                    <!-- Filter Options -->
                    <div class="filter-options" style="height: 170px; overflow: auto;">
                        <div v-for="(option, index) in filteredOptions" :key="index" class="custom-control custom-checkbox filter-option">
                            <input type="checkbox" class="custom-control-input" :id="'filterCheck'+index" v-model="option.checked" :value="option" @change="toggleSelectAll($event, 'single', option.item)">
                            <label class="custom-control-label" :for="'filterCheck'+index">{{ option.item }}</label>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="filter-action-buttons">
                      <button class="btn btn-sm btn-outline-success ok-btn" @click="applyFilter">&nbsp;<i class="fa fa-check" aria-hidden="true"></i> OK &nbsp;</button>
                      <button class="btn btn-sm btn-outline-danger cancel-btn" @click="toggleFilterModal"><i class="fa fa-times" aria-hidden="true"></i> Cancel</button>
                    </div>
                </div>
            </div>
            <!-- filter end -->
        </div>
    </div>

    <!-- /.page-content -->
</template>

<script>
import { isLength } from 'lodash';
import DataTable from '../../DataTable.vue';
export default {
    name: "StoreReqRelaxationList",
    components: {
        DataTable
    },
    data() {
        return {
            url: window.location.origin,
            attributes: [],
            pageLoader: false,
            loading: true,
            totalDesserts: 0,
            filter_modal:{
                loader: false,
                column: '',
                search: '',
                select_all: false,
                items: [],
                selected: [],
            },
            modalPosition: { top: 0, left: 0 }, // Modal position
            showFilterModal: false, // Show/Hide Filter Modal
            to:'',
            from:'',
            page:'',
            prev_page_url:'',
            next_page_url:'',
            currentPage:'',
            totalPages:'',
            options: {},
            filterUnitInput: "",
            filterDepartmentInput: "",
            filterInvoiceInput: "",
            dialogApproval: false,
            voicetext: "",
            slipdata: {},
            slipstatus: false,
            disableGetRollBtn: false,
            itemLoading: false,
            resultFlag: false,
            pi_expand: false,
            ord_expand: false,
            ord_clr_expand: false,
            summary_expand: false,
            filter_expand: false,
            isCheckAll: false,
            item: {
                id: "",
            },
            roll_ids: [],
            challans:[],
            challan_list:[],
            base_result:[],
            result:[],
            fields: {
                unit_id:null,
                order_id: null,
                clr_id: [],
                consumption:null,
                cutting_qty:null,
                required_qty:null,
                shrinkage_group: null,
                shade: null,
                group: null,
                remarks: null,
                requisition_date: null,
                requisition_id: null,
                requisition_qty: 0,
                order_qty:null
            },
            search: {
                colors: null,
                child_colors: null,
                orders: null,
                rolls: null,
                approved: null,
                groups: null,
                widths: null,
                shades: null,
                shrinkages: null,
                remarks: null,
            },
            dataUrl: "/store_inventory/requisition/relaxation-list-data",
            columns: [
                {
                    title: "SL",
                    type: "sl",
                    key: "sl",
                    isVisible: true,
                    orderable: true,
                    textAlign: 'center'
                },
                {
                    title: "Unit",
                    type: "text",
                    key: "unit_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Requisition No",
                    type: "custom-html",
                    key: "requisition_no",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        return '<a class="text-success" target="_blank" href="'+window.location.origin+'/store_inventory/requisition/relaxation/'+row.id+'?category=requisition">'+row.requisition_no+'</a>';
                    }
                },
                {
                    title: "Item",
                    type: "text",
                    key: "item_category",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Req. Date",
                    type: "daterange",
                    key: "requisition_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Req. By",
                    type: "text",
                    key: "requisition_by",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Req. Qty",
                    type: "text",
                    key: "requisition_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                {
                    title: "Issue",
                    type: "text",
                    key: "issue_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                },
                // {
                //     title: "Issue By",
                //     type: "text",
                //     key: "issue_by",
                //     isVisible: true,
                //     isFilter: false,
                //     orderable: true,
                //     textAlign: 'center',
                // },
                {
                    title: "Status",
                    type: "text",
                    key: "status_stage",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        if(row.status == 0){
                            return '<span class="badge badge-warning">Pending</span>';
                        }else if(row.status == 1){
                            return '<span class="badge badge-primary">Partial</span>';
                        }else{
                            return '<span class="badge badge-success">Done</span>';
                        }
                    }
                },
                {
                    title: "Action",
                    type: "custom-click",
                    key: "req_status",
                    isVisible: Number(this.screen_type) === 1 ? false : true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    render: this.renderStatus
                    // render: (h, { row }) => this.renderStatus(h, { row })
                },
            ],
            exports: {
                csv: "",
                excel: false,
                pdf: "",
                print: false,
            },
            headers: [
                
            ],
            tableData: [],
            open_modal_type:'',
            screen_type:2,
            order_list:[],
            delayTimeout:null,
            order_id:null,
            clr_id:[],
            colorList:[],
            autoCheckAllApplied: false,
            btnLoader: false,
        };
    },
    // props: ["attributes"],
    mounted() {
       
    },
    computed: {
        filteredOptions() {
          let options = [];
          const searchQuery = this.filter_modal.search.toLowerCase();
          return this.filter_modal.items.filter(option => option.item.toString().toLowerCase().includes(searchQuery));
        },
        total_selected_yds() {
            return this.base_result.rolls.reduce((yds, val) => {
                if (this.roll_ids.includes(val.roll_no)) {
                    yds += parseFloat(val.inv_yds||0);
                }
                return yds;
            }, 0).toFixed(2);

        },
        total_issued_selected_yds() {
            return this.result.rolls.reduce((yds, val) => {
                if (this.roll_ids.includes(val.roll_no)) {
                    yds += parseFloat(val.qty||0);
                }
                return yds;
            }, 0).toFixed(2);

        },
        total_filter_yds() {
            // if (typeof this.result.rolls !== 'undefined' && this.result.rolls.length > 0) {
            //     return this.result.rolls.reduce((yds, val) => {
            //         if (val.is_bin === 'No') {
            //             yds += parseFloat(val.act_yds) || 0;  // Ensure act_yds is a number
            //         }
            //         return yds; // Always return yds
            //     }, 0).toFixed(2);
            // } else {
            //     return '0.00';
            // }
            if (Object.keys(this.result).length > 0) {
                return this.result.rolls.reduce((yds, val) => {
                    yds += parseFloat(val.inv_yds||0) || parseFloat(val.qty||0);  // Ensure act_yds is a number
                    return yds; // Always return yds
                }, 0).toFixed(2);
            } else {
                return '0.00';
            }
        },
        total_filter_count() {
            return this.result?.rolls?.filter(val => val.is_bin === 'No').length || '0';
        },
    },
    created() {
         if (this.$route.query.screen_type) {
            this.screen_type = this.$route.query.screen_type;
        } else {
            this.screen_type = 2;
        }
        this.loadAttributes();
    },
    methods: {
        totalRequiredQty()
        {
            this.fields.required_qty = Math.ceil(Number(this.fields.consumption||0) * Number(this.fields.cutting_qty||0));
        },
        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios.get(`/production/buyer-order-list?search_text=${search}&b_id=`)
                        .then((response) => {
                            this.order_list = response.data;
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
        fetchOrderColors()
        {
            if(this.fields.order_id)
            {
                this.fields.order_qty = this.order_list.find(ord => Number(ord.order_id) === Number(this.fields.order_id))?.order_qty ?? 0;
                this.colorList = [];
                this.fields.consumption = null;
                axios.get(`/store_inventory/requisition/order-wise-colors/${this.fields.unit_id}/${this.fields.order_id}`)
                        .then((response) => {
                            this.colorList = response.data.colors;
                            this.fields.consumption = response.data.consumption;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
            }
        },
        loadAttributes() {
                this.pageLoader = true;
                axios.get(`/store_inventory/store-issue-attributes`)
                .then((response) => {
                    if(response.data.type == 'success'){
                        this.attributes = response.data.values;
                        this.fields.unit_id = this.attributes.unit_id;
                        this.fields.requisition_date = this.attributes.current_date;
                        this.pageLoader = false;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
            },
        renderStatus(row) {
            if(row.status != 2 && Number(this.screen_type) !== 1){
                return (
                    `<a data-toggle="tooltip" title="Issue for Action">
                        <i class="las la-plus-square text-yellow f-25"></i>
                    </a>`
                );
            }else{
                return null;
            }
        },
        
        setData()
        {
            //
        },
        async getAllRolls()
        {
            if(!this.fields.unit_id)
            {
                $.notify("Please select unit","error");
                return;
            }
            if(!this.fields.order_id)
            {
                $.notify("Please select order","error");
                return;
            }
            this.resultFlag = false;
            this.itemLoading = true;
            this.result = [];
            await axios.get(`/store_inventory/requisition/relaxation-roll-list`,{params:{
                    unit_id:this.fields.unit_id,
                    order_id:this.fields.order_id,
                    clr_id:this.fields.clr_id
                }})
                .then((response) => {
                    this.itemLoading = false;
                    this.resultFlag = true;
                    this.base_result = response.data;
                    this.result = JSON.parse(JSON.stringify(response.data));
                })
                .catch((error) => {
                    console.log(error);
                })
        },
        // async getAllRolls() {
        //     if(this.challans.length == 0){
        //         $.notify('No challan selected, please make sure it', 'error');
        //         return;
        //     }
        //     this.resultFlag = false;
        //     this.itemLoading = true;
        //     this.disableGetRollBtn = true;
        //     // this.base_result = [];
        //     // this.result = [];
        //     await axios.get(this.url+'/store_inventory/challan-roll-info', {
        //             params: {'challans':this.challans, 'unit_id': this.fields.unit_id}
        //         })
        //         .then(response => {
        //             // console.log(response.data)
        //             this.resultFlag = true;
        //             if(response.data.type === 'success'){
        //                 this.disableGetRollBtn = false;
        //                 this.roll_ids = [];
        //                 this.base_result = response.data.values;
        //                 this.shrinkage_sheet = response.data.shrinkage_sheet;
        //                 this.pi_info = response.data.pi_info;
        //                 this.order_clr_info = response.data.order_clr_info;
        //                 this.result = JSON.parse(JSON.stringify(this.base_result));
        //                 this.onChangeSearch();
        //                 this.itemLoading = false;
        //             }else{
        //                 $.notify(response.data.message, response.data.type);
        //             }
        //             $('.app-loader').hide();
        //         })
        //         .finally(error => {
        //             this.disableGetRollBtn = false;
        //             $('.app-loader').hide();
        //         })
        // },
        async onChangeSearch(){
            let flag = 0;
            if(this.search.colors != null){
                flag = 1;
            }else if(this.search.child_colors != null){
                flag = 1;
            }else if(this.search.approved != null){
                flag = 1;
            }else if(this.search.orders != null){
                flag = 1;
            }else if(this.search.shrinkages != null){
                flag = 1;
            }else if(this.search.shades != null){
                flag = 1;
            }else if(this.search.groups != null){
                flag = 1;
            }else if(this.search.widths != null){
                flag = 1;
            }else if(this.search.remarks != null){
                flag = 1;
            }else if(this.search.rolls != null){
                flag = 1;
            }
            if (flag === 1) {
                $('.app-loader').show();
                // let selectedRoll = [];
                // $.each(this.rolls, function(index, val){
                //     selectedRoll.push(val.roll_no);
                // });
                let data = {
                    search: this.search,
                    rolls: this.base_result.rolls,
                    order_list: this.base_result.orderData,
                    selected_rolls: this.roll_ids,
                };
                await axios.post(this.url+'/store_inventory/challan-filter-roll-info', data)
                .then(response => {
                    $('.app-loader').hide();
                    // console.log(this.search)
                    if(response.data.type === 'success'){
                        this.result.rolls = response.data.values.rolls;
                        this.checkStatus();
                        this.result.shrinkageWiseRoll = response.data.values.shrinkageWiseRoll;
                        this.result.roll_summary = response.data.values.roll_summary;
                        this.result.colorList = response.data.values.colorList;

                        if(this.search.orders == null || this.search.orders.length == 0){
                            this.result.orderList = response.data.values.orderList
                        }
                        if(this.search.approved == null || this.search.approved.length == 0){
                            this.result.approvalList = response.data.values.approvalList
                        }
                        if(this.search.rolls == null || this.search.rolls.length == 0){
                            this.result.rollList = response.data.values.rollList
                        }
                        if(this.search.shrinkages == null || this.search.shrinkages.length == 0){
                            this.result.shrinkageList = response.data.values.shrinkageList
                        }
                        if(this.search.shades == null || this.search.shades.length == 0){
                            this.result.shadeList = response.data.values.shadeList
                        }
                        if(this.search.widths == null || this.search.widths.length == 0){
                            this.result.widthList = response.data.values.widthList
                        }
                        if(this.search.groups == null || this.search.groups.length == 0){
                            this.result.groupList = response.data.values.groupList
                        }
                        if(this.search.remarks == null || this.search.remarks.length == 0){
                            this.result.remarksList = response.data.values.remarksList
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .finally(error => {
                    $('.app-loader').hide();
                    // this.disableGetRollBtn = false;
                })
            }
            
        },
        // onChangeRelaxRoll(event, roll) {
        //     const requiredQty = Number(this.fields.required_qty) || 0;
        //     const currentRollQty = Number(roll.inv_yds) || 0;

        //     // block extra roll after auto-check selection
        //     if (this.autoCheckAllApplied && event.target.checked && !this.roll_ids.includes(roll.roll_no)) {
        //         roll.checked = false;
        //         event.target.checked = false;

        //         $.notify(`You cannot select extra rolls after auto selection.`, 'error');
        //         return;
        //     }

        //     // manual selection restriction
        //     if (!this.autoCheckAllApplied && event.target.checked) {
        //         const selectedTotal = this.result.rolls
        //             .filter(item => item.checked && item.roll_no !== roll.roll_no)
        //             .reduce((sum, item) => sum + (Number(item.inv_yds) || 0), 0);

        //         // if already fulfilled before checking this roll, block new selection
        //         if (requiredQty > 0 && selectedTotal >= requiredQty) {
        //             roll.checked = false;
        //             event.target.checked = false;

        //             $.notify(`Required quantity already fulfilled. You cannot select extra rolls.`, 'error');
        //             return;
        //         }

        //         // optional: if required qty invalid
        //         if (requiredQty <= 0) {
        //             roll.checked = false;
        //             event.target.checked = false;

        //             $.notify(`Required quantity must be greater than 0`, 'error');
        //             return;
        //         }
        //     }

        //     if (event.target.checked) {
        //         if (!this.roll_ids.includes(roll.roll_no)) {
        //             this.roll_ids.push(roll.roll_no);
        //         }
        //     } else {
        //         const index = this.roll_ids.indexOf(roll.roll_no);
        //         if (index !== -1) {
        //             this.roll_ids.splice(index, 1);
        //         }
        //     }

        //     this.checkStatus();
        // },
        onChangeRelaxRoll(event, roll) {
            const requiredQty = Number(this.fields.required_qty) || 0;
            const currentRollQty = Number(roll.inv_yds) || 0;
            const maxExtraAllowed = 50;

            // required qty invalid
            if (requiredQty <= 0 && event.target.checked) {
                roll.checked = false;
                event.target.checked = false;

                $.notify(`Required quantity must be greater than 0`, 'error');
                return;
            }

            // auto check-all mode: block new extra roll selection
            if (this.autoCheckAllApplied && event.target.checked && !this.roll_ids.includes(roll.roll_no)) {
                roll.checked = false;
                event.target.checked = false;

                $.notify(`You cannot select extra rolls after auto selection.`, 'error');
                return;
            }

            // manual selection restriction
            if (!this.autoCheckAllApplied && event.target.checked) {
                const selectedTotal = this.result.rolls
                    .filter(item => item.checked && item.roll_no !== roll.roll_no)
                    .reduce((sum, item) => sum + (Number(item.inv_yds) || 0), 0);

                const newTotal = selectedTotal + currentRollQty;

                // if already fulfilled before selecting this roll, block
                if (selectedTotal >= requiredQty) {
                    roll.checked = false;
                    event.target.checked = false;

                    $.notify(`Required quantity already fulfilled. You cannot select extra rolls.`, 'error');
                    return;
                }

                // allow first crossing roll, but restrict too much excess
                if (newTotal > requiredQty && (newTotal - requiredQty) > maxExtraAllowed) {
                    roll.checked = false;
                    event.target.checked = false;

                    $.notify(`This roll exceeds the allowed extra quantity.`, 'error');
                    return;
                }
            }

            if (event.target.checked) {
                if (!this.roll_ids.includes(roll.roll_no)) {
                    this.roll_ids.push(roll.roll_no);
                }
            } else {
                const index = this.roll_ids.indexOf(roll.roll_no);
                if (index !== -1) {
                    this.roll_ids.splice(index, 1);
                }
            }

            this.checkStatus();
        },
        onChangeRoll(event, roll){
            if (event.target.checked) {
                this.roll_ids.push(roll.roll_no);
            }else{
                const index = this.roll_ids.indexOf(roll.roll_no);
                if (index !== -1) {
                    this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                }
            }
            this.checkStatus()
        },
        checkAll(event) {
            if (event.target.checked) {
                // User is checking all items
                this.isCheckAll = true;
                this.result.rolls.forEach((item) => {
                    if (Number(item.status) !== 2 && !item.checked) {
                        item.checked = true;
                        if (!this.roll_ids.includes(item.roll_no)) {
                            this.roll_ids.push(item.roll_no);
                        }
                    }
                });
            } else {
                // User is unchecking all items
                this.isCheckAll = false;
                this.result.rolls.forEach((item) => {
                    if (item.checked) {
                        item.checked = false;
                        const index = this.roll_ids.indexOf(item.roll_no);
                        if (index !== -1) {
                            this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                        }
                    }
                });
            }
        },
        // checkAllRelaxRoll(event) {
        //     const requiredQty = Number(this.fields.required_qty) || 0;

        //     if (requiredQty <= 0) {
        //         this.isCheckAll = false;

        //         this.result.rolls.forEach((item) => {
        //             item.checked = false;
        //         });

        //         this.roll_ids = [];

        //         $.notify(`Required quantity must be greater than 0`, 'warn');
        //         return;
        //     }

        //     if (event.target.checked) {
        //         this.isCheckAll = true;

        //         // Reset first
        //         this.result.rolls.forEach((item) => {
        //             item.checked = false;
        //         });
        //         this.roll_ids = [];

        //         // Only selectable rolls
        //         const availableRolls = this.result.rolls
        //             .filter(item => Number(item.relaxation_status) === 0)
        //             .map(item => ({
        //                 ...item,
        //                 inv_yds_num: Number(item.inv_yds) || 0
        //             }))
        //             .filter(item => item.inv_yds_num > 0);
        //             // .sort((a, b) => b.inv_yds_num - a.inv_yds_num); // descending

        //         let runningTotal = 0;
        //         let crossedTarget = false;

        //         for (const roll of availableRolls) {
        //             // once crossed target, stop
        //             if (crossedTarget) break;

        //             const originalRoll = this.result.rolls.find(r => r.roll_no === roll.roll_no);
        //             if (!originalRoll) continue;

        //             originalRoll.checked = true;
        //             if (!this.roll_ids.includes(originalRoll.roll_no)) {
        //                 this.roll_ids.push(originalRoll.roll_no);
        //             }

        //             runningTotal += roll.inv_yds_num;

        //             // first roll that crosses required qty is allowed
        //             if (runningTotal >= requiredQty) {
        //                 crossedTarget = true;
        //             }
        //         }

        //         // if even after selecting all rolls target is not reached, keep selected all possible
        //         // optional notify
        //         if (runningTotal < requiredQty) {
        //             $.notify(`Required qty ${requiredQty} পূরণ করার মতো পর্যাপ্ত roll পাওয়া যায়নি. Selected total: ${runningTotal}`, 'warn');
        //         }

        //     } else {
        //         this.isCheckAll = false;

        //         this.result.rolls.forEach((item) => {
        //             if (item.checked) {
        //                 item.checked = false;
        //             }
        //         });

        //         this.roll_ids = [];
        //     }
        // },
        checkAllRelaxRoll(event) {
            const requiredQty = Number(this.fields.required_qty) || 0;

            if (requiredQty <= 0) {
                this.isCheckAll = false;
                this.autoCheckAllApplied = false;
                event.target.checked = false;
                this.result.rolls.forEach(item => item.checked = false);
                this.roll_ids = [];
                $.notify(`Required quantity must be greater than 0`, 'error');
                return;
            }

            if (!event.target.checked) {
                this.isCheckAll = false;
                this.autoCheckAllApplied = false;
                this.result.rolls.forEach(item => item.checked = false);
                this.roll_ids = [];
                return;
            }

            this.isCheckAll = true;
            this.autoCheckAllApplied = true;
            this.result.rolls.forEach(item => item.checked = false);
            this.roll_ids = [];

            const availableRolls = this.result.rolls
                .filter(item => Number(item.relaxation_status) === 0)
                .map(item => ({
                    ref: item,
                    qty: Number(item.inv_yds) || 0,
                    id: item.roll_no
                }))
                .filter(item => item.qty > 0);

            const bestSelection = this.getSmartRollSelection(requiredQty, availableRolls);

            bestSelection.items.forEach(roll => {
                roll.ref.checked = true;
                this.roll_ids.push(roll.ref.roll_no);
            });

            this.result.rolls = [
                ...this.result.rolls.filter(r => r.checked),
                ...this.result.rolls.filter(r => !r.checked)
            ];

            if (bestSelection.total < requiredQty) {
                $.notify(
                    `Not enough rolls to meet the required quantity (${requiredQty}). Selected total: ${bestSelection.total}`,
                    'error'
                );
            }
        },
        getSmartRollSelection(target, rolls) {
            const sorted = [...rolls].sort((a, b) => b.qty - a.qty);

            // 1) Initial greedy selection
            let selected = [];
            let unselected = [...sorted];
            let total = 0;

            for (let i = 0; i < unselected.length; i++) {
                const roll = unselected[i];
                selected.push(roll);
                total += roll.qty;

                if (total >= target) {
                    unselected.splice(i, 1);
                    break;
                } else {
                    unselected.splice(i, 1);
                    i--;
                }
            }

            let best = {
                items: [...selected],
                total
            };

            const getExcess = (sum) => {
                if (sum < target) return Number.MAX_SAFE_INTEGER / 2 + (target - sum);
                return sum - target;
            };

            const isBetter = (candidateTotal, candidateItems, currentBest) => {
                const candidateExcess = getExcess(candidateTotal);
                const bestExcess = getExcess(currentBest.total);

                if (candidateExcess < bestExcess) return true;
                if (candidateExcess === bestExcess && candidateItems.length < currentBest.items.length) return true;
                return false;
            };

            // Limit optimization window for performance
            const selectedTail = selected.slice(-12);     // last selected rolls
            const unselectedHead = unselected.slice(0, 80); // top nearby candidates

            // 2) Try replace 1 selected with 1 unselected
            for (const s of selectedTail) {
                for (const u of unselectedHead) {
                    const candidateTotal = total - s.qty + u.qty;
                    const candidateItems = selected.filter(x => x.id !== s.id).concat(u);

                    if (candidateTotal >= target && isBetter(candidateTotal, candidateItems, best)) {
                        best = {
                            items: candidateItems,
                            total: candidateTotal
                        };
                    }
                }
            }

            // 3) Try replace 2 selected with 1 unselected
            for (let i = 0; i < selectedTail.length; i++) {
                for (let j = i + 1; j < selectedTail.length; j++) {
                    const s1 = selectedTail[i];
                    const s2 = selectedTail[j];

                    for (const u of unselectedHead) {
                        const candidateTotal = total - s1.qty - s2.qty + u.qty;
                        const candidateItems = selected
                            .filter(x => x.id !== s1.id && x.id !== s2.id)
                            .concat(u);

                        if (candidateTotal >= target && isBetter(candidateTotal, candidateItems, best)) {
                            best = {
                                items: candidateItems,
                                total: candidateTotal
                            };
                        }
                    }
                }
            }

            // 4) Try replace 1 selected with 2 unselected
            for (const s of selectedTail) {
                for (let i = 0; i < unselectedHead.length; i++) {
                    for (let j = i + 1; j < unselectedHead.length; j++) {
                        const u1 = unselectedHead[i];
                        const u2 = unselectedHead[j];

                        const candidateTotal = total - s.qty + u1.qty + u2.qty;
                        const candidateItems = selected
                            .filter(x => x.id !== s.id)
                            .concat([u1, u2]);

                        if (candidateTotal >= target && isBetter(candidateTotal, candidateItems, best)) {
                            best = {
                                items: candidateItems,
                                total: candidateTotal
                            };
                        }
                    }
                }
            }

            // 5) Also consider best under-target if nothing reaches target well
            // optional: pick nearest under target if overage is huge
            const underTargetCandidates = [];
            let running = 0;
            const asc = [...rolls].sort((a, b) => a.qty - b.qty);
            const underSelected = [];

            for (const roll of asc) {
                if (running + roll.qty <= target) {
                    underSelected.push(roll);
                    running += roll.qty;
                }
            }

            if (best.total - target > 100 && running > 0 && (target - running) < (best.total - target)) {
                best = {
                    items: underSelected,
                    total: running
                };
            }

            return best;
        },
        checkStatus(){
            this.isCheckAll = this.result.rolls.every(item => item.checked);
        },
        onChallanSearch(search, loading) {
            if(this.fields.unit_id == null){
                $.notify('Unit can not be null', 'error');
                return ;
            }
            if (search.length && search.length > 3) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.challan_list = [];
                    axios.get(`/store_inventory/challan-invoice-seach?search_text=${search}&unit_id=${this.fields.unit_id}`)
                        .then((response) => {
                            this.challan_list = response.data;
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
        onClickReqCreate() {
            this.open_modal_type = 'requisition';
            this.fields.order_id = null;
            this.fields.clr_id = [];
            this.result = [];
            this.resultFlag = false;
            this.roll_ids = [];
            $("#right_modal_common").modal('show')
        },
        toggleFilterModal(column = "", itemData = [], event = null) {
            this.showFilterModal = !this.showFilterModal;

            if (this.showFilterModal) {
                // Prepare filter modal and set initial loader state
                this.filter_modal = {
                    ...this.filter_modal,
                    loader: true,
                    column: column,
                };

                // Default to empty array if the column is not found in search
                const search_column = Array.isArray(this.search[column]) ? this.search[column] : [];

                // Check if itemData is a valid array, map values accordingly
                const itemList = Array.isArray(itemData) 
                    ? itemData.map(val => ({
                        item: val,
                        checked: search_column.includes(val),
                    }))
                    : [];

                // Set selected items and items list in the modal
                this.filter_modal = {
                    ...this.filter_modal,
                    selected: search_column,
                    items: itemList,
                };

                // Adjust modal position based on the filter icon's position if event is passed
                if (event) {
                    const rect = event.target.getBoundingClientRect();
                    const modalOffsetX = 10; // Adjust horizontal position
                    const modalOffsetY = 20; // Adjust vertical position

                    this.modalPosition = {
                        top: rect.bottom + modalOffsetY + window.scrollY - 10,  // Accurate Y position
                        left: rect.left + modalOffsetX + window.scrollX - 160,  // Accurate X position
                    };
                }
            } else {
                // Reset modal state when closing
                this.resetFilterModal();
            }

            // Ensure loader is turned off after the modal has loaded
            this.filter_modal.loader = false;
        },
        toggleSelectAll(event, category, value = null) {
            if(category == 'single'){
                if (event.target.checked) {
                    this.filter_modal.selected.push(value);
                }else{
                    const index = this.filter_modal.selected.indexOf(value);
                    if (index !== -1) {
                        this.filter_modal.selected.splice(index, 1); // Remove unchecked item from this.rolls
                    }
                }
            }else{
                if (event.target.checked) {
                    // User is checking all items
                    this.filter_modal.select_all = true;
                    this.filteredOptions.forEach((item) => {
                        if (!item.checked) {
                            item.checked = true;
                            if (!this.filter_modal.selected.includes(item.item)) {
                                this.filter_modal.selected.push(item.item);
                            }
                        }
                    });
                } else {
                    // User is unchecking all items
                    this.filter_modal.select_all = false;
                    this.filteredOptions.forEach((item) => {
                        if (item.checked) {
                            item.checked = false;
                            const index = this.filter_modal.selected.indexOf(item.item);
                            if (index !== -1) {
                                this.filter_modal.selected.splice(index, 1); // Remove unchecked item from this.rolls
                            }
                        }
                    });
                }
            }
        },
        applyFilter() {
            let selectedItem = Array.isArray(this.filter_modal.selected) ? this.filter_modal.selected : [];
            let column = this.filter_modal.column;
            this.search[column] = selectedItem;
            this.onChangeSearch();
            this.showFilterModal = false;
            this.resetFilterModal();
        },
        resetFilterModal(){
            this.filter_modal = {
                loader: false,
                column: '',
                search: '',
                select_all: false,
                items: [],
                selected: [],
            };
        },
        async formSubmit(){
            if(this.btnLoader) return;
            if(!this.fields.unit_id){
                $.notify('Unit is required', 'error');
                return;
            }
            if(!this.fields.order_id){
                $.notify('Order is required', 'error');
                return;
            }
            if(Number(this.fields.cutting_qty) <= 0){
                $.notify('Cutting qty is required', 'error');
                return;
            }
            if(Number(this.fields.consumption) <= 0){
                $.notify('Gross consumption qty is required', 'error');
                return;
            }
            if(Number(this.fields.required_qty) <= 0){
                $.notify('Required qty is required', 'error');
                return;
            }
            if(this.fields.requisition_date == null){
                $.notify('Requisition date can not be null!', 'error');
                return;
            }
            if(this.roll_ids.length === 0){
                $.notify('Please select roll', 'error');
                return;
            }
            let concent = confirm("Are you sure you want to create requisition?");
            if (concent) {
                $('.app-loader').show();
                let data = {
                    selected_roll_ids: this.roll_ids,
                    total_yds: this.total_selected_yds,
                    rolls: this.base_result.rolls,
                    fields: this.fields
                };
                this.btnLoader = true;
                await axios.post(this.url+'/store_inventory/requisition/relaxation', data)
                .then(response => {
                     this.btnLoader = false;
                    $('.app-loader').hide();
                    console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type == 'success'){
                        window.location.href = response.data.url;
                    }
                })
                .finally(error => {
                    $('.app-loader').hide(); 
                })
            }
        },
        onClickIssued(row) {
            this.open_modal_type = 'issue';
            $("#right_modal_common").modal('show');
            this.itemLoading = true;
            this.isCheckAll=false;
            axios.get(this.url+'/store_inventory/requisition/relaxation/'+row.id+'/edit')
            .then(response => {
                // console.log(response.data)
                if(response.data.type === 'success'){
                    this.roll_ids = [];
                    this.fields.requisition_id = row.id;
                    this.fields.requisition_qty = row.requisition_qty;
                    this.result = response.data.values;
                    this.itemLoading = false;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                //
            })
        },
        async issueSubmit(){
            if(this.fields.requisition_date == null){
                $.notify('issue date can not be null!', 'error');
                return;
            }
            let concent = confirm("Are you sure you want to create issue?");
            if (concent) {
                $('.app-loader').show();
                let data = {
                    selected_roll_ids: this.roll_ids,
                    total_yds: this.total_issued_selected_yds,
                    rolls: this.result.rolls,
                    fields: this.fields
                };
                await axios.post(this.url+'/store_inventory/requisition/relaxation-issue', data)
                .then(response => {
                    $('.app-loader').hide();
                    console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type == 'success'){
                        window.location.href = response.data.url;
                    }
                })
                .finally(error => {
                    $('.app-loader').hide(); 
                })
            }
        },
    },
};
</script>

<style scope>
    .fixed_making{
        height: calc(60vh);
        overflow: auto;
    }
    .top-right-btn{
        position: absolute;
        right: 20px;
        top: -55px;
    }
    .top-sec-right-btn{
        position: absolute;
        right: 130px;
        top: -55px;
    }
    .approval-list .row.mt-2 {
        margin-top: 0px !important;
    }
    .isseueslip {
        size: 78mm;
        width: 295px;
    }
    @media print {
        .isseueslip {
            size: 78mm;
            width: 295px;
            margin: 0;
        }
    }
    .form-group {
        margin-bottom: 5px;
    }
    .type-active {
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
    }
    .top_fixed_area td{
        background: #e5e5e5;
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
        top: -2px;
        box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
        color: #000;
        z-index: 5;
    }
    .table-fiexed-section.table th {
        padding: 7px 5px;
        padding-bottom: 2px;
    }
    .pa-5{
        padding: 5px !important;
    }
    .pa-7{
        padding: 7px !important;
    }
    .v-select-list {
        max-height: 300px;
        overflow-y: auto;
    }
    .v-select-list {
        z-index: 9999;
    }
    .filter-modal {
      position: absolute;
      background-color: white;
      border: 1px solid #ccc;
      padding: 20px;
      width: 250px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      z-index: 9999;
      border-radius: 4px;
    }

    .filter-modal-content {
      display: flex;
      flex-direction: column;
    }

    .search-container {
      margin-bottom: 10px;
    }

    .search-input {
      width: 100%;
      padding: 6px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .filter-option {
      margin-bottom: 10px;
      display: flex;
      align-items: center;
    }

    .filter-option input {
      margin-right: 10px;
    }

    .select-all {
      margin-bottom: 10px;
    }

    .filter-action-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    .filter-option label{
        margin-bottom: 0px;
    }

    .border-dashed {
    border: 1px dashed #d8d8d8 !important;
}
.border-bottom-dashed{
  border-bottom: 1px dashed #d8d8d8 !important;
}

.border-top-dashed{
  border-top: 1px dashed #d8d8d8 !important;
}
.bg-primary{background-color: #089bab !important;}
.roll-summary-bar {
    display: flex;
    gap: 12px;
    margin-bottom: 12px;
    flex-wrap: wrap;
    justify-content: space-between;
}

.summary-chip {
    min-width: 180px;
    padding: 5px 14px;
    background: #fff;
    border: 1px solid #e5e7eb;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    position: relative;
    overflow: hidden;
}

.summary-chip::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
}

.total-chip::before {
    background: #ff0000;
}

.selected-chip::before {
    background: #10b981;
}

.chip-label {
    font-size: 11px;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: .4px;
}

.chip-value {
    font-size: 20px;
    font-weight: 700;
    color: #111827;
    line-height: 1;
}

.chip-meta {
    font-size: 12px;
    color: #4b5563;
}
</style>

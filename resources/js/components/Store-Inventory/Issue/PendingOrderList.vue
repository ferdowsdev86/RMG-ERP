<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body approval-list">
                    <DataTable
                        :dataUrl="dataUrl"
                        :columns="columns"
                        ref="inside"
                        :exports="exports"
                        @clicked="onClickRequisitionInfo"
                    />
                </div>
            </div>
            <!-- modal -->
            <div class="modal right fade" id="right_modal_common" role="dialog" aria-labelledby="right_modal_common" aria-hidden="true" data-backdrop="static" data-keyboard="false">
              <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-9 d-flex pt-1 pb-0">
                                <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common">
                                    <span>
                                        Unit: {{ issueInfo.info.unit_name }},
                                        <template v-if="issueInfo.view_mode == 'select'">
                                            Style: {{ issueInfo.info.os_stl_no ? issueInfo.info.os_stl_no : issueInfo.info.stl_full_name }}, Order: {{ issueInfo.info.os_order_code ? issueInfo.info.os_order_code : issueInfo.info.order_code }}, Color: {{ issueInfo.info.full_clr_name }}
                                        </template>
                                        <template v-else>
                                            REQ#NO : &nbsp;{{ issueInfo.info.reqs_requisition_no}}
                                        </template>
                                        
                                    </span>

                                </h5>
                            </div>
                            <div class="col-md-3 d-flex justify-content-end pt-0 pb-0">
                                <button type="button" class="btn btn-xs btn-primary hidden-print" @click="printReport()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" >
                                    <i class="las la-print"></i>
                                </button>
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
                            <div class="panel panel-info border-panel mt-2 mb-0">
                                <div class="panel-body p-1">
                                    <div v-if="itemLoading" class="animationLoading">
                                        <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                                    </div>
                                    <div v-else-if="itemLoading == false && issueInfo.data != null" id="printArea">
                                        <div class="panel panel-info border-panel mb-0">
                                            <div class="panel-body pb-0" style="background-color: #eeeeee; border-radius: 5px;">
                                                <div class="row mb-0 w-100">
                                                    <div class="col-3 pt-0 pb-0" style="width:24%; float:left;background-color: #eeeeee; font-size: 10px;padding-left:5px;">
                                                        <p><b>BUYER NAME :</b>&nbsp;{{ issueInfo.info.buyer_name}}</p>
                                                        <p><b>STYLE : </b> &nbsp;{{issueInfo.info.os_stl_no ? issueInfo.info.os_stl_no : issueInfo.info.stl_full_name}}</p>
                                                        <p><b>ORDER NO : </b> &nbsp;{{ issueInfo.info.os_order_code ? issueInfo.info.os_order_code : issueInfo.info.order_code }}</p>
                                                        <p><b>GMT. DATE : </b> &nbsp;{{ issueInfo.info.order_delivery_date}}</p>
                                                        <p><b>GROUP QTY : </b> &nbsp;{{  issueInfo.info.order_qty }}</p>
                                                    </div>
                                                    <div class="col-5 pt-0 pb-0" style="width:41.66%; float:left;background-color: #eeeeee; font-size: 11px;">
                                                        <p><b>CHALLAN : </b> &nbsp;{{  issueInfo.data.top_summary.challan_no }}, <b>PKG : </b> &nbsp;{{ issueInfo.data.top_summary.package}}</p>
                                                        <!-- <p><b>RECEIVE DATE : </b> &nbsp;{{  issueInfo.info.group_qty }}</p> -->
                                                        <!-- <p><b>PKG : </b> &nbsp;{{ issueInfo.data.top_summary.package}}</p> -->
                                                        <p><b>SUPPLIER : </b> &nbsp;
                                                            {{
                                                                issueInfo?.data?.top_summary?.sup_name
                                                                  ? (issueInfo.data.top_summary.sup_name.length > 20
                                                                      ? issueInfo.data.top_summary.sup_name.substring(0, 20) + '...'
                                                                      : issueInfo.data.top_summary.sup_name)
                                                                  : ''
                                                            }}
                                                        </p>
                                                        <p><b>PC9/COLOR :</b>&nbsp;{{ issueInfo.info.full_clr_name }}</p>
                                                        <p><b>COLOR QTY : </b> &nbsp;{{ issueInfo.data.top_summary.clr_qty }}</p>
                                                        <p><b>APP. CONS. : </b> &nbsp;{{ issueInfo.data.top_summary.avg_consumption }}</p>
                                                    </div>
                                                    <div class="col-4 text-left pt-0 pb-0 p-0" style="width:34.34%; float:left;background-color: #eeeeee; font-size: 11px;">
                                                        <template v-if="issueInfo.view_mode== 'select'">
                                                            <p><b>REQ#NO :</b> &nbsp;{{ issueInfo.info.reqs_requisition_no}}</p>
                                                            <p><b>REVIEW#BY :</b> &nbsp;{{ issueInfo.info.approval_name}}</p>
                                                            <p><b>REQ#DATE :</b> &nbsp;{{ issueInfo.info.reqs_requisition_date}}</p>
                                                            <p><b>T.REQ#QTY :</b> &nbsp;{{ issueInfo.data.top_summary.total_req }}</p>
                                                            <p><b>T.ISSUE#QTY :</b> &nbsp;{{ issueInfo.data.top_summary.total_issue}}</p>
                                                        </template>
                                                        <template v-if="issueInfo.view_mode === 'barcode'">
                                                            <video
                                                                ref="qrVideo"
                                                                autoplay
                                                                muted
                                                                playsinline
                                                                style="width:100%; height:160px; background:#000"
                                                              ></video>
                                                              <div class="row">
                                                                  <div class="col-5 pr-0">
                                                                      <button
                                                                          class="btn btn-xs btn-success btn-block mt-0"
                                                                          :disabled="scanning"
                                                                          @click="startQrScan"
                                                                        >
                                                                          {{ scanning ? 'SCANNING...' : ' >> START QR SCAN' }}
                                                                        </button>
                                                                  </div>
                                                                  <div class="col-7">
                                                                      <p v-if="lastCode">Scanned: {{ lastCode }}</p>
                                                                  </div>
                                                              </div>
                                                        </template>
                                                    </div>
                                                </div>
                                                <div class="row mt-0">
                                                    <div class="col mt-0">
                                                        <h4 v-if="issueInfo.info.reqs_remarks != null">Remarks: {{ issueInfo.info.reqs_remarks }}</h4>
                                                        <h4 class="text-center text-red" v-if="this.issueInfo?.data?.top_summary?.special_approve == 1">CAD has given special authorization for additional issue</h4>
                                                    </div>
                                                    <div class="col mt-0" v-if="issueInfo.view_mode === 'barcode'">
                                                        <div class="input-group">
                                                            <input
                                                                type="text"
                                                                v-model.trim="barcode"
                                                                class="form-control"
                                                                placeholder="Type/scan barcode"
                                                                @keyup.enter="fetchRollData(barcode, 'barcode')"
                                                            >
                                                            <div class="input-group-append">
                                                                <button class="btn btn-outline-secondary" type="button" @click="fetchRollData(barcode, 'manual')"><i class="fa fa-search"></i></button>
                                                            </div>
                                                        </div>
                                                        <!-- <p v-if="lastCode">Scanned: {{ lastCode }}</p> -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel panel-info border-panel mb-0">
                                            <div class="panel-body p-0">
                                                <div class="panel border-1 p-1 m-0">
                                                    <div class="panel-heading p-1">
                                                        <div class="row">
                                                            <div class="col">
                                                                <b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="summary_expand = !summary_expand" :class="summary_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>Requisition for <b>{{ issueInfo.info.requisition_category }}, Requisition Qty: {{ issueInfo.data.top_summary.requisition_base_qty }},
                                                                Issue Qty: {{ issueInfo.data.top_summary.requisition_base_issue }}, Remaining Qty: {{ (issueInfo.data.top_summary.requisition_base_qty - issueInfo.data.top_summary.requisition_base_issue).toFixed(2) }}</b>
                                                                </b>
                                                            </div>
                                                            <div class="col p-0 hidden-print">
                                                                <ul class="color-bar m-0 pl-0 pr-0">
                                                                    <li><span class="color-label bg-default border-1"></span><span class="lib-label"> Not&nbsp;Issue </span></li>
                                                                    <li><span class="color-label bg-danger border-1"></span><span class="lib-label"> Not&nbsp;Match </span></li>
                                                                    <li><span class="color-label color-success"></span><span class="lib-label"> Issued</span></li>
                                                                    <li><span class="color-label color-warning"></span><span class="lib-label"> Relaxation</span></li>
                                                                </ul>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="panel-body p-0" v-if="summary_expand">
                                                        <table class="table table-bordered table-sm mb-0" id="app-table" >
                                                            <tr class="table-info">
                                                                <th style="text-align: center">Shrinkage</th>
                                                                <th style="text-align: center">Width</th>
                                                                <th style="text-align: center">Shade</th>
                                                                <th style="text-align: center">Unit Consumption</th>
                                                                <th style="text-align: center">Approved Consumption</th>
                                                                <th style="text-align: center">Require Qty</th>
                                                                <th style="text-align: center">Issue Qty</th>
                                                            </tr>
                                                            <tr v-for="(req, k) in issueInfo.data.requisition_summary" class="text-center">
                                                                <td style="text-align: center">{{ req.shrinkage }}</td>
                                                                <td style="text-align: center">{{ req.width }}</td>
                                                                <td style="text-align: center">{{ req.shade }}</td>
                                                                <td style="text-align: center">{{ req.unit_consumption }}</td>
                                                                <td style="text-align: center">{{ req.approved_consumption }}</td>
                                                                <td style="text-align: center">{{ req.total_require_qty }}</td>
                                                                <td style="text-align: center">{{ req.issued_qty }}</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="panel panel-info border-panel mb-0">
                                            <div class="panel-heading">
                                                <div class="row">
                                                    <div class="col-1 hidden-print">
                                                        Roll Details
                                                    </div>
                                                    <div class="col-3 pl-0 pr-0 text-center hidden-print">
                                                        <b class="text-success" style="font-size:10.5px;">Total Rolls: {{ issueInfo.data.rolls.length }}, Total yds: {{ total_filter_yds }}, </b>
                                                        <br>
                                                        <b class="text-red" style="font-size:10.5px;">Selected Rolls: {{ roll_ids.length }}, Total selected yds: {{ total_selected_yds }}</b>
                                                    </div>

                                                    <!-- <div class='col-sm-3 pr-0'>
                                                        <div class="form-group has-float-label mb-0">
                                                            <textarea v-model="fields.remarks" id="remarks" class="form-control" rows="1"></textarea>
                                                            <label for="remarks">Remarks</label>
                                                        </div>
                                                    </div> -->
                                                    <div class="col-md-2 pl-0 pr-0 pb-0 hidden-print">
                                                        <div v-if="roll_ids.length > 0" class="form-group m-0 has-float-label select-search-group has-required">
                                                            <v-select v-model="fields.employee_id" :options="employees" label="name" :reduce="employee=>employee.id" id="employee_id" @search="onSearch" placeholder="Type to search employee ...">
                                                                <template slot="no-options">
                                                                Type to search employee ...
                                                                </template>
                                                            </v-select>
                                                            <label for="employee_id">Employee ID</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-2 pr-0 pb-0 hidden-print">
                                                        <div v-if="roll_ids.length > 0" class="form-group has-float-label has-required">
                                                            <input type="date" class="form-control" id="issueDate" placeholder="Issue Date" v-model="fields.issue_date" readonly required>
                                                            <label for="issueDate"> Issue Date</label>
                                                        </div>
                                                    </div>

                                                    
                                                    <div class="col-sm-2 pr-0">
                                                        <div v-if="roll_ids.length > 0" class="form-group has-float-label has-required">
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

                                                    <div class="col-2 pa-7 text-right hidden-print">
                                                        <button v-if="roll_ids.length > 0" type="button" class="btn btn-sm btn-outline-success" @click="formSubmit"> <i class="fa fa-check"></i> Issue</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="panel-body pa-5">
                                                <div class="table-container" style="position: relative;">
                                                    <div class="fixed_making">
                                                        <table class="table table-bordered table-hover table-fixed table-head table-fiexed-section " id="itemList">
                                                            <thead class="top_fixed_area">
                                                                <tr class="text-center active">
                                                                    <th class="capitalize cursor-pointer text-center" width="50">
                                                                        <input type="checkbox" id="check_all" v-model="isCheckAll" style="width:20px; height: 20px;" @click="checkAll($event)">
                                                                    </th>

                                                                    <th nowrap class="vertical-align" width="120">
                                                                        <b :class="search.rolls != null && search.rolls.length > 0?'text-success':'text-default'">
                                                                            Roll
                                                                            <i @click="toggleFilterModal('rolls', issueInfo.data.rollList, $event)" class="las la-filter f-16"></i>
                                                                        </b>
                                                                    </th>
                                                                    <th nowrap class="vertical-align" width="80">
                                                                        Sup&nbsp;Roll
                                                                    </th>
                                                                    <th nowrap class="vertical-align" width="50">Remaining</th>
                                                                    <th nowrap class="vertical-align" width="50">Issuing</th>
                                                                    <th nowrap class="vertical-align" width="50">Yds</th>
                                                                    <th nowrap class="vertical-align" width="50">Mtr</th>
                                                                    <th nowrap class="vertical-align" width="70">
                                                                        <b :class="search.shrinkages != null && search.shrinkages.length > 0?'text-success':'text-default'">
                                                                            Shrinkage
                                                                            <i @click="toggleFilterModal('shrinkages', issueInfo.data.shrinkageList, $event)" class="las la-filter f-16"></i>
                                                                        </b>
                                                                    </th>
                                                                    <th nowrap class="vertical-align" width="70">
                                                                        <b :class="search.widths != null && search.widths.length > 0?'text-success':'text-default'">
                                                                            Width
                                                                            <i @click="toggleFilterModal('widths', issueInfo.data.widthList, $event)" class="las la-filter f-16"></i>
                                                                        </b>
                                                                    </th>
                                                                    <th nowrap class="vertical-align" width="70">
                                                                        <b :class="search.shades != null && search.shades.length > 0?'text-success':'text-default'">
                                                                            Shade
                                                                            <i @click="toggleFilterModal('shades', issueInfo.data.shadeList, $event)" class="las la-filter f-16"></i>
                                                                        </b>
                                                                    </th>
                                                                    <th nowrap class="vertical-align" width="50">Pkg</th>
                                                                    <th nowrap class="vertical-align" width="70">
                                                                        <b :class="search.issue_status != null && search.issue_status.length > 0?'text-success':'text-default'">
                                                                            Issue Status
                                                                            <i @click="toggleFilterModal('issue_status', issueInfo.data.issueStatusList, $event)" class="las la-filter f-16"></i>
                                                                        </b>
                                                                    </th>
                                                                    <th nowrap class="vertical-align" width="70">
                                                                        <b :class="search.req_status != null && search.req_status.length > 0?'text-success':'text-default'">
                                                                            Req. Status
                                                                            <i @click="toggleFilterModal('req_status', issueInfo.data.reqStatusList, $event)" class="las la-filter f-16"></i>
                                                                        </b>
                                                                    </th>
                                                                    <th nowrap class="vertical-align text-left" width="80">
                                                                        <b :class="search.status != null && search.status.length > 0?'text-success':'text-default'">
                                                                            Status
                                                                            <i @click="toggleFilterModal('status', issueInfo.data.statusList, $event)" class="las la-filter f-16"></i>
                                                                        </b>
                                                                    </th>
                                                                    <th nowrap class="vertical-align text-center" width="80">
                                                                      Warehouse
                                                                    </th>
                                                                    <th nowrap class="vertical-align text-center" width="80">
                                                                      Bin
                                                                    </th>
                                                                </tr>

                                                            </thead>
                                                            <tbody class="xyz-body">
                                                                <template v-if="issueInfo.data.rolls && issueInfo.data.rolls.length > 0" v-for="(roll, r) in issueInfo.data.rolls">
                                                                    <tr
                                                                      :class="{
                                                                        'table-success': roll.issue_status === 'Yes',
                                                                        'table-warning': roll.relaxation_status === 2,
                                                                        'table-danger': !roll.match_shinkage_width
                                                                      }"
                                                                      v-if="(issueInfo.view_mode === 'barcode' && roll.checked) || issueInfo.view_mode === 'select'"
                                                                    >
                                                                        <td class="text-center">
                                                                            <!-- <input v-if="roll.issue_status != 'Yes' || !roll.match_shinkage_width" type="checkbox" v-model="roll.checked" :id="'checkbox_'+roll.roll_no" @change="onChangeRoll($event, roll)" style="width:20px; height: 20px;"> -->
                                                                            <input
                                                                              v-if="roll.issue_status != 'Yes' || !roll.match_shinkage_width"
                                                                              type="checkbox"
                                                                              v-model="roll.checked"
                                                                              :id="'checkbox_'+roll.roll_no"
                                                                              :disabled="isRollDisabled(roll, r)"
                                                                              @change="onChangeRoll(roll)"
                                                                              style="width:20px; height: 20px;"
                                                                            >
                                                                        </td>
                                                                        <td class="text-center">{{ roll.roll_no }}</td>
                                                                        <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                                        <td class="text-center">{{ roll.remaining_qty }}</td>
                                                                        <td class="text-center">
                                                                            <template v-if="roll.checked">
                                                                                <input
                                                                                    type="text"
                                                                                    v-model="roll.issuing_qty"
                                                                                    class="form-control highlight-bg height-30"
                                                                                    :id="`issuing_${roll.roll_no}`"
                                                                                    style="width:80px;"
                                                                                    :max="roll.remaining_qty"
                                                                                    @input="validateIssuingQty(roll)"
                                                                                >
                                                                            </template>
                                                                            <template v-else>
                                                                                {{ roll.issuing_qty }}
                                                                            </template>
                                                                        </td>
                                                                        <td class="text-center">{{ roll.qty }}</td>
                                                                        <td class="text-center">{{ roll.inv_mtr }}</td>
                                                                        <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                                        <td class="text-center">{{ roll.width }}</td>
                                                                        <td class="text-center">{{ roll.shade }}</td>
                                                                        <td class="text-center">{{ roll.package }}</td>

                                                                        <td class="text-center">{{ roll.issue_status }}</td>
                                                                        <td class="text-center">{{ roll.req_status }}</td>
                                                                        <td nowrap class="text-left">
                                                                            {{ roll.status }}
                                                                        </td>
                                                                        <td nowrap class="text-left">
                                                                            {{ roll.warehouse_name }}
                                                                        </td>
                                                                        <td nowrap class="text-left">
                                                                            {{ roll.bin_name }}
                                                                        </td>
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
            </div>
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
        </div>
    </div>

    <!-- /.page-content -->
</template>

<script>
import moment from 'moment';
import { BrowserQRCodeReader } from '@zxing/browser'
import DataTable from '../../DataTable.vue';
export default {
    name: "StoreIssueOrdPendingList",
    components: {
        DataTable
    },
    data() {
        return {
            url: window.location.origin,
            loading: true,
            qrReader: null,
            qrStream: null,
            scanning: false,
            scanLocked: false,
            lastScanTime: 0,
            lastCode: null,
            barcode: null,
            filter_modal:{
                loader: false,
                column: '',
                search: '',
                select_all: false,
                items: [],
                selected: [],
            },
            employees: [],
            fields:{
                issue_date: '',
                employee_id:'',
                token: '',
                cutting_floor: '',
                sewing_floor: '',
            },
            modalPosition: { top: 0, left: 0 }, // Modal position
            showFilterModal: false, // Show/Hide Filter Modal
            options: {},
            summary_expand: false,
            isCheckAll: false,
            slipdata: {},
            itemLoading: false,
            issueInfo:{
                view_mode: 'select',
                info: {},
                data: null
            },
            search: {
                rolls: null,
                approved: null,
                widths: null,
                shades: null,
                shrinkages: null,
                issue_status: null,
                req_status: null,
                status: null,
            },
            dataUrl: "/store_inventory/store-issue-order-pending-list-data",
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
                    title: "Buyer",
                    type: "text",
                    key: "buyer_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px'
                },
                {
                    title: "Style",
                    type: "text",
                    key: "stl_no",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                     render: row => row.os_stl_no ? row.os_stl_no : row.stl_no
                },
                {
                    title: "Color",
                    type: "text",
                    key: "clr_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'left',
                },
                {
                    title: "Order",
                    type: "text",
                    key: "order_code",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => row.os_order_code ? row.os_order_code : row.order_code
                },
                {
                    title: "Group Qty",
                    type: "text",
                    key: "order_qty",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '45px'
                },

                // {
                //     title: "Item",
                //     type: "select",
                //     options: [
                //         { value: 1, label: 'Fabric' },
                //         { value: 2, label: 'Acc' },
                //     ],
                //     // type: "text",
                //     key: "item_category",
                //     isVisible: true,
                //     isFilter: true,
                //     orderable: true,
                //     textAlign: 'center',
                //     width: '50px',
                // },
                {
                    title: "Req. Date",
                    type: "daterange",
                    key: "reqs_requisition_date",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderReqData
                },
                {
                    title: "Review By",
                    type: "text",
                    key: "approval_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: row => {
                        if(row.status != '1'){
                            return '<span class="badge badge-warning">Pending</span>';
                        }else{
                            return row.approval_name;
                        }
                    }
                },
                {
                    title: "Category",
                    type: "select",
                    options: [
                        { value: 4, label: 'FTL' },
                        { value: 5, label: 'Sample' },
                        { value: 3, label: 'Size Side' },
                        { value: 0, label: 'Bulk' },
                    ],
                    key: "requisition_category",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    render: this.renderCategory,
                    width: '60px'
                },
                {
                    title: "Item Name",
                    type: "text",
                    key: "item_name",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px'
                },
                {
                    title: "Req. Qty",
                    type: "text",
                    key: "requisition_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px'
                },
                {
                    title: "Issue",
                    type: "text",
                    key: "issue_qty",
                    isVisible: true,
                    isFilter: false,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px'
                },
                {
                    title: "Floor",
                    type: "text",
                    key: "floor_name",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '50px'
                },
                {
                    title: "Status",
                    type: "select",
                    options: [
                        { value: 2, label: 'Pending' },
                        { value: 1, label: 'Partial' },
                    ],
                    key: "delivery_status",
                    isVisible: true,
                    isFilter: true,
                    orderable: true,
                    textAlign: 'center',
                    width: '80px',
                    render: row => {
                        if(row.delivery_status == 0){
                            return '<span class="badge badge-warning">Pending</span>';
                        }else{
                            return '<span class="badge badge-primary">Partial</span>';
                        }
                    }
                },
                {
                    title: "Action",
                    type: "custom-click",
                    key: "req_status",
                    isVisible: true,
                    isFilter: false,
                    orderable: false,
                    textAlign: 'center',
                    // render: this.renderStatus,
                    render: (row, index) => {
                        let html = '';

                        if (row.status == 1) {
                            html += `
                              <a data-toggle="tooltip" title="Issue for Scan" class="btn btn-sm btn-primary action-scan mr-2 tablet-only" 
                                data-index="${row.ord_clr}">
                                <i class="fa fa-qrcode"></i>
                              </a>`;
                        }
                        if(row.status == 1) {
                            html += `<a data-toggle="tooltip" title="Issue for Action" data-index="${row.ord_clr}" class="btn btn-sm btn-success action-select">
                                    🧾
                                </a>`;
                        }

                        return html;
                    },
                    stickyRight: true,
                },
            ],
            exports: {
                csv: "",
                excel: true,
                pdf: "",
                print: false,
            },
            headers: [

            ],
            base_result:[],
            roll_ids: [],
            floors: [],
            cutting_floors: [],
            sewing_floors: [],
        };
    },
    created() {
        axios.get(this.url+'/store_inventory/get-cutting-n-sewing-floors')
            .then(res => {
                this.floors = res.data.floors;
                
            })
    },
    mounted() {
        
    },
    watch: {
        //
    },
    computed: {
        filteredOptions() {
          let options = [];
          const searchQuery = this.filter_modal.search.toLowerCase();
          return this.filter_modal.items.filter(option => option.item.toString().toLowerCase().includes(searchQuery));
        },
        total_selected_yds() {
            if (!this.issueInfo.data || !this.issueInfo.data.rolls) {
                return '0.00';
            }

            return this.issueInfo.data.rolls.reduce((yds, roll) => {
                if (this.roll_ids.includes(roll.roll_no)) {
                    yds += parseFloat(roll.issuing_qty || 0);
                }
                return yds;
            }, 0).toFixed(2);
        },
        total_filter_yds() {
            if (typeof this.issueInfo.data.rolls !== 'undefined' && this.issueInfo.data.rolls.length > 0) {
                return this.issueInfo.data.rolls.reduce((yds, val) => {
                    yds += parseFloat(val.qty) || 0;
                    return yds; // Always return yds
                }, 0).toFixed(2);
            } else {
                return '0.00';
            }
        },
        total_filter_count() {
            return this.issueInfo.data?.rolls?.filter(val => val.issue_status === 'No').length || '0';
        },
    },
    methods: {
        renderStatus(row) {
            if(row.status == '1'){
                return (
                    `<a data-toggle="tooltip" title="Issue for Action">
                        <i class="las la-plus-square text-yellow f-25"></i>
                    </a>`
                );
            }else{
                return null;
            }

        },
        renderCategory(row) {
            if (row.requisition_type == 5) {
                return `<span class="badge badge-danger">Sample</span>`;
            } else if (row.requisition_type == 4) {
                return `<span class="badge badge-success">FTL</span>`;
            } else if (row.requisition_type == 3) {
                return `<span class="badge badge-warning">Size Side</span>`;
            } else {
                return `<span class="badge badge-primary">Bulk</span>`;
            }
        },

        printReport(){
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/merch/reports.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
        renderReqData(row) {
            if (!row.reqs_requisition_date || typeof row.reqs_requisition_date !== 'string') {
                return '';
            }
            const dates = row.reqs_requisition_date.split(',');

            // Initialize an array to store the grouped dates
            let groupedDates = [];
            let currentGroup = [];
            let currentMonthYear = ''; // To store the current year-month (YYYY-MM)

            // Loop through each date and group consecutive dates
            for (let i = 0; i < dates.length; i++) {
                const currentDate = dates[i];
                const currentMonth = currentDate.slice(0, 7); // Extract YYYY-MM part
                const currentDay = currentDate.slice(-2); // Extract day part (DD)

                // If the currentMonth is the same as the last one, group the days
                if (currentMonth === currentMonthYear) {
                  currentGroup.push(currentDay); // Add day to the current group
                } else {
                  // If the month is different, push the previous group with its month and reset the group
                  if (currentGroup.length > 0) {
                    groupedDates.push(`${currentMonthYear}-${currentGroup.join(',')}`);
                  }
                  currentMonthYear = currentMonth; // Update currentMonthYear to the new month
                  currentGroup = [currentDay]; // Start a new group with the current day
                }

                // If it's the last date, add the current group
                if (i === dates.length - 1) {
                  groupedDates.push(`${currentMonthYear}-${currentGroup.join(',')}`);
                }
            }

            // Join the grouped dates with commas and return the final formatted string
            return groupedDates.join(',');
        },
        generateUniqueToken() {
          const timeBase36 = Date.now().toString(36);
          const randomPart = Math.random().toString(36).substr(2, 6);
          this.fields.token = `${timeBase36}${randomPart}`;
        },
        async onChangeSearch(){
            let flag = 0;
            if(this.search.shrinkages != null){
                flag = 1;
            }else if(this.search.shades != null){
                flag = 1;
            }else if(this.search.widths != null){
                flag = 1;
            }else if(this.search.rolls != null){
                flag = 1;
            }else if(this.search.issue_status != null){
                flag = 1;
            }else if(this.search.req_status != null){
                flag = 1;
            }else if(this.search.status != null){
                flag = 1;
            }
            if (flag === 1) {
                $('.app-loader').show();
                let data = {
                    search: this.search,
                    rolls: this.base_result.rolls,
                    selected_rolls: this.roll_ids,
                };
                await axios.post(this.url+'/store_inventory/raw-material/issue-pending-group-filter', data)
                .then(response => {
                    // console.log(this.search)
                    if(response.data.type === 'success'){
                        const oldRolls = this.issueInfo.data.rolls || [];

                        response.data.values.rolls.forEach(newRoll => {
                            const oldRoll = oldRolls.find(old => String(old.roll_no) === String(newRoll.roll_no));

                            this.$set(newRoll, 'checked', oldRoll ? !!oldRoll.checked : !!newRoll.checked);
                            this.$set(
                                newRoll,
                                'issuing_qty',
                                oldRoll
                                    ? parseFloat(oldRoll.issuing_qty || oldRoll.remaining_qty || 0)
                                    : parseFloat(newRoll.issuing_qty || newRoll.remaining_qty || 0)
                            );
                        });

                        this.issueInfo.data.rolls = response.data.values.rolls;
                        this.checkStatus();
                        if(this.search.approved == null || this.search.approved.length == 0){
                            this.issueInfo.data.approvalList = response.data.values.approvalList
                        }
                        if(this.search.rolls == null || this.search.rolls.length == 0){
                            this.issueInfo.data.rollList = response.data.values.rollList
                        }
                        if(this.search.shrinkages == null || this.search.shrinkages.length == 0){
                            this.issueInfo.data.shrinkageList = response.data.values.shrinkageList
                        }
                        if(this.search.shades == null || this.search.shades.length == 0){
                            this.issueInfo.data.shadeList = response.data.values.shadeList
                        }
                        if(this.search.widths == null || this.search.widths.length == 0){
                            this.issueInfo.data.widthList = response.data.values.widthList
                        }
                        if(this.search.issue_status == null || this.search.issue_status.length == 0){
                            this.issueInfo.data.issueStatusList = response.data.values.issueStatusList
                        }if(this.search.req_status == null || this.search.req_status.length == 0){
                            this.issueInfo.data.reqStatusList = response.data.values.reqStatusList
                        }if(this.search.status == null || this.search.status.length == 0){
                            this.issueInfo.data.statusList = response.data.values.statusList
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                    $('.app-loader').hide();
                })
                .finally(error => {
                    $('.app-loader').hide();
                    // this.disableGetRollBtn = false;
                })
            }

        },
        onSearch(search, loading){
            if (search.length && search.length > 3) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.challan_list = [];
                    axios.get('/hr/unit-associate-search', {
                            params: {
                              keyword: search,
                              unit_id: this.issueInfo.info.unit_id
                            }
                        })
                        .then(response => {
                            this.employees = response.data
                            // console.log(response.data)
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
        async formSubmit(){
            let concent = confirm("Are you sure you want to issue the roll?");
                if (concent) {
                let count = 0;
                let qty = 0;
                let msg = '';
                if(parseFloat(this.total_selected_yds) < 0.1){
                    msg = 'Issue qty can not be null!';
                    count++;
                }
                if(this.fields.employee_id == null || this.fields.employee_id == ''){
                    msg = 'Please select employee';
                    count++;
                }
                if(this.fields.issue_date == null || this.fields.issue_date == ''){
                    msg = 'Please choose issue date';
                    count++;
                }
                if(this.fields.sewing_floor == null || this.fields.sewing_floor == ''){
                    msg = 'Please choose issue floor';
                    count++;
                }

                if(count === 0)
                {
                    $('.app-loader').show();

                    let data = {
                        issue_date: this.fields.issue_date,
                        employee_id: this.fields.employee_id,
                        selected_roll_ids: this.roll_ids,
                        // rolls: this.base_result.rolls,
                        rolls: this.issueInfo.data.rolls,
                        ord_clr: this.issueInfo.info.ord_clr,
                        reqs_id: this.issueInfo.info.reqs_id,
                        os_order_id: this.issueInfo.info.os_order_id,
                        order_no: this.issueInfo.info.order_code,
                        os_order_no: this.issueInfo.info.os_order_code,
                        style_no: this.issueInfo.info.stl_full_name,
                        os_style_no: this.issueInfo.info.os_stl_no,
                        total_req_qty: this.issueInfo.data.top_summary.requisition_qty,
                        total_issue_qty: this.issueInfo.data.top_summary.total_issue,
                        cutting_floor: this.fields.cutting_floor,
                        sewing_floor: this.fields.sewing_floor,
                        token: this.fields.token
                    };
                    await axios.post(this.url + "/store_inventory/store-issue-order-pending-issue", data)
                    .then((response) => {
                        $('.app-loader').hide();
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            window.location.href = response.data.url;
                            this.generateUniqueToken();
                        }
                    })
                    .catch((error) => {
                        $.notify("Something wrong, please try again!", "error");
                    });
                }else{
                    $.notify(msg, "error");
                }
            }
        },
        
        onChangeRoll(roll) {
            const rollNo = String(roll.roll_no);

            if (roll.checked) {
                if (!this.roll_ids.map(String).includes(rollNo)) {
                    this.roll_ids.push(roll.roll_no);
                }

                this.$set(roll, 'issuing_qty', parseFloat(roll.issuing_qty || roll.remaining_qty || 0));
            } else {
                this.roll_ids = this.roll_ids.filter(id => String(id) !== rollNo);
                this.$set(roll, 'issuing_qty', parseFloat(roll.remaining_qty || 0));
            }

            this.checkStatus();
        },
        isRollDisabled(roll) {
            if (roll.checked) return false;

            const specialApprove = this.issueInfo?.data?.top_summary?.special_approve || 0;
            if (specialApprove == 1) return false;

            const requisitionType = parseInt(this.issueInfo.info.requisition_type);
            if (requisitionType === 5) return false;

            const reqQty = parseFloat(this.issueInfo.data.top_summary.total_req || 0);
            const alreadyIssueQty = parseFloat(this.issueInfo.data.top_summary.total_issue || 0);

            if (requisitionType === 2) {
                const currentSelectedQty = parseFloat(this.total_selected_yds || 0);
                const currentRollQty = parseFloat(roll.remaining_qty || 0);

                return (alreadyIssueQty + currentSelectedQty) > reqQty;
            }

            const currentSelectedRoll = this.roll_ids.length;
            return (alreadyIssueQty + currentSelectedRoll + 1) > reqQty;
        },
        validateIssuingQty(roll) {
            let value = parseFloat(roll.issuing_qty || 0);
            let maxQty = parseFloat(roll.remaining_qty || 0);

            if (isNaN(value) || value < 0) {
                value = 0;
            }

            if (value > maxQty) {
                value = maxQty;
                $.notify('Issuing qty can not be greater than remaining qty', 'error');
            }

            this.$set(roll, 'issuing_qty', value);
        },
        checkAll(event) {
            let reqQty = parseFloat(this.issueInfo.data.top_summary.total_req || 0);
            let alreadyIssueQty = parseFloat(this.issueInfo.data.top_summary.total_issue || 0);
            let requisitionType = parseInt(this.issueInfo.info.requisition_type);
            let specialApprove = this.issueInfo?.data?.top_summary?.special_approve || 0;

            if (event.target.checked) {
                this.isCheckAll = false;
                let runningTotal = alreadyIssueQty;

                this.issueInfo.data.rolls.forEach(item => {
                    if (item.checked) {
                        runningTotal += (requisitionType === 2 || requisitionType === 5)
                            ? parseFloat(item.issuing_qty || item.remaining_qty || 0)
                            : 1;
                    }
                });

                this.issueInfo.data.rolls.forEach(item => {
                    if (item.issue_status === 'No' && !item.checked) {
                        let itemValue = (requisitionType === 2 || requisitionType === 5)
                            ? parseFloat(item.remaining_qty || 0)
                            : 1;

                        if ((runningTotal + itemValue <= reqQty) || specialApprove == 1 || requisitionType !== 2) {
                            this.$set(item, 'checked', true);
                            this.$set(item, 'issuing_qty', parseFloat(item.remaining_qty || 0));

                            runningTotal += itemValue;

                            if (!this.roll_ids.includes(item.roll_no)) {
                                this.roll_ids.push(item.roll_no);
                            }
                        }
                    }
                });

                // your warning here
                if (runningTotal >= reqQty && specialApprove == 0 && requisitionType === 2) {
                    $.notify('Roll selected up to requisition quantity limit', 'warning');
                }

            } else {
                this.isCheckAll = false;

                this.issueInfo.data.rolls.forEach(item => {
                    if (item.checked) {
                        this.$set(item, 'checked', false);
                        this.$set(item, 'issuing_qty', parseFloat(item.remaining_qty || 0));
                    }
                });

                this.roll_ids = [];
            }

            this.checkStatus();
        },
        /*checkAll(event) {
            let reqQty = parseFloat(this.issueInfo.data.top_summary.total_req || 0);
            let alreadyIssueQty = parseFloat(this.issueInfo.data.top_summary.total_issue || 0);

            if (event.target.checked) {
                this.isCheckAll = false;

                let runningTotal = alreadyIssueQty;

                this.issueInfo.data.rolls.forEach((item) => {
                    if (item.checked) {
                        runningTotal += parseFloat(item.remaining_qty || 0);
                    }
                });

                this.issueInfo.data.rolls.forEach((item) => {
                    if (item.issue_status === 'No' && !item.checked) {
                        let rollQty = parseFloat(item.remaining_qty || 0);

                        if ((runningTotal + rollQty) <= reqQty) {
                            item.checked = true;
                            runningTotal += rollQty;

                            if (!this.roll_ids.includes(item.roll_no)) {
                                this.roll_ids.push(item.roll_no);
                            }
                        }
                    }
                });

                if (runningTotal < reqQty) {
                    $.notify('Roll selected up to requisition quantity limit', 'warning');
                }
            } else {
                this.isCheckAll = false;

                this.issueInfo.data.rolls.forEach((item) => {
                    if (item.checked) {
                        item.checked = false;

                        const index = this.roll_ids.indexOf(item.roll_no);
                        if (index !== -1) {
                            this.roll_ids.splice(index, 1);
                        }
                    }
                });
            }

            this.checkStatus();
        },*/
        /*checkAll(event) {
            if (event.target.checked) {
                // User is checking all items
                this.isCheckAll = true;
                this.issueInfo.data.rolls.forEach((item) => {
                    if (item.issue_status === 'No' && !item.checked) {
                        item.checked = true;
                        if (!this.roll_ids.includes(item.roll_no)) {
                            this.roll_ids.push(item.roll_no);
                        }
                    }
                });
            } else {
                // User is unchecking all items
                this.isCheckAll = false;
                this.issueInfo.data.rolls.forEach((item) => {
                    if (item.checked) {
                        item.checked = false;
                        const index = this.roll_ids.indexOf(item.roll_no);
                        if (index !== -1) {
                            this.roll_ids.splice(index, 1); // Remove unchecked item from this.rolls
                        }
                    }
                });
            }
        },*/
        checkStatus(){
            this.isCheckAll = this.issueInfo.data.rolls.every(item => item.checked);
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
                    const modalWidth = 250;
                    // let left = rect.left + window.scrollX;
                    // left = left - 170;
                    let left = rect.left + window.scrollX;

                    if ((rect.left + modalWidth + modalOffsetX) > window.innerWidth) {
                        left = left - modalWidth - modalOffsetX - 30; // Align modal to the right edge
                    }else{
                        left = left - 170;
                    }
                    if (left < 0) {
                        left = modalOffsetX; // Push modal away from the left edge
                    }

                    this.modalPosition = {
                        top: rect.bottom + window.scrollY - 105,  // Accurate Y position
                        // left: rect.left + modalOffsetX + window.scrollX - 180,  // Accurate X position
                        left: left,  // Accurate X position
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
            // this.search = {
            //     rolls: null,
            //     approved: null,
            //     widths: null,
            //     shades: null,
            //     shrinkages: null,
            //     issue_status: null,
            //     req_status: null,
            //     status: null,
            // };
        },
        async onClickRequisitionInfo(row, event){
            const target = event.target.closest("a");
            if (!target) return;
            this.scanning = false;
            // barcode button
            if (target.classList.contains("action-scan")) {
                this.issueInfo.view_mode = 'barcode'
                setTimeout(() => {
                    // 
                }, 1000)
            }

            // SELECT BUTTON
            if (target.classList.contains("action-select")) {
                this.issueInfo.view_mode = 'select'
            }

            this.resetFilterModal();
            this.issueInfo.info = row;
            /*if(this.issueInfo.info.requisition_type != 2){
                this.summary_expand = true;
            }else{
                this.summary_expand = false;
            }*/
            
            this.lastCode = null;
            this.base_result = [];
            this.roll_ids = [];
            this.itemLoading = true;
            this.isCheckAll = false;
            this.fields.issue_date = moment(new Date()).format('YYYY-MM-DD')
            $("#right_modal_common").modal('show');
            let data = {
                ord_clr: row.ord_clr,
                reqs_id: row.reqs_id,
                os_order_id: row.os_order_id,
                // req_rolls: row.rolls_no,
            };
            await axios.post(this.url+'/store_inventory/raw-material/issue-pending-group-data',data)
            .then(response => {
                // console.log(response.data)
                if(response.data.type === 'success'){
                    this.issueInfo.data = response.data.values;

                    this.issueInfo.data.rolls.forEach(roll => {
                        this.$set(roll, 'checked', !!roll.checked);
                        this.$set(roll, 'issuing_qty', parseFloat(roll.issuing_qty || roll.remaining_qty || 0));
                    });
                    this.base_result = JSON.parse(JSON.stringify(response.data.values));
                    this.itemLoading = false;
                    let floors = this.floors[response.data.values.unit_id] || [];
                    // console.log(response.data.values.unit_id, this.floors, floors)
                    this.cutting_floors = floors['Cutting'] || [];
                    this.fields.cutting_floor = this.cutting_floors[0].value || '';
                    this.sewing_floors = floors['Sewing'] || [];
                    // console.log(this.cutting_floors, this.sewing_floors)
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .finally(error => {
                this.generateUniqueToken();
            })
        },
        /*async startQrScan() {
          if (this.scanning) return
          this.scanning = true;
          this.lastCode = null;
          await this.$nextTick()

          const video = this.$refs.qrVideo
          if (!video) {
            this.scanning = false
            return
          }

          //  HARD RESET VIDEO ELEMENT
          video.pause()
          video.srcObject = null
          video.load()

          // small delay allows browser to reset video pipeline
          await new Promise(r => setTimeout(r, 300))

          // request fresh camera stream
          this.qrStream = await navigator.mediaDevices.getUserMedia({
            video: {
              facingMode: { ideal: 'environment' },
              width: { ideal: 640 },
              height: { ideal: 480 }
            }
          })

          video.srcObject = this.qrStream
          await video.play()

          this.qrReader = new BrowserQRCodeReader()

          this.qrReader.decodeFromVideoDevice(
            null,
            video,
            (result) => {
              if (result) {
                this.onQrSuccess(result.getText())
              }
            }
          )
        },

        onQrSuccess(code) {
          if (this.scanLocked) return

          const cleanCode = String(code).trim()

          // ignore same code again
          if (cleanCode === this.lastCode) return

          this.scanLocked = true 
          this.lastCode = cleanCode

          this.stopQrScan()
          this.fetchRollData(cleanCode, 'qrcode')

          // unlock after short delay (optional re-scan)
          setTimeout(() => {
            this.scanLocked = false
          }, 800)
        },

        stopQrScan() {
          const video = this.$refs.qrVideo
          if (this.qrReader) {
            this.qrReader = null
          }
          if (this.qrStream) {
            this.qrStream.getTracks().forEach(track => track.stop())
            this.qrStream = null
          }
          if (video) {
            video.pause()
            video.srcObject = null
            video.load()
          }

          this.scanning = false
        },*/
        async startQrScan() {
          if (this.scanning) return
          this.scanning = true
          this.lastCode = null

          await this.$nextTick()

          const video = this.$refs.qrVideo
          if (!video) {
            this.scanning = false
            return
          }

          // HARD RESET VIDEO
          video.pause()
          video.srcObject = null
          video.load()

          await new Promise(r => setTimeout(r, 300))

          this.qrStream = await navigator.mediaDevices.getUserMedia({
            video: {
              facingMode: { ideal: 'environment' },
              width: { ideal: 640 },
              height: { ideal: 480 }
            }
          })

          video.srcObject = this.qrStream
          await video.play()

          // camera warm-up
          await new Promise(r => setTimeout(r, 500))

          this.qrReader = new BrowserQRCodeReader()

          this.qrReader
            .decodeOnceFromVideoDevice(null, video)
            .then(result => {
              this.onQrSuccess(result.getText())
            })
            .catch(() => {
              this.scanning = false
            })
        },
        onQrSuccess(code) {
          const cleanCode = String(code).trim()

          if (cleanCode === this.lastCode) return

          this.lastCode = cleanCode

          this.stopQrScan()
          this.fetchRollData(cleanCode, 'qrcode')
        },
        stopQrScan() {
          const video = this.$refs.qrVideo

          if (this.qrReader) {
            this.qrReader = null
          }

          if (this.qrStream) {
            this.qrStream.getTracks().forEach(t => t.stop())
            this.qrStream = null
          }

          if (video) {
            video.pause()
            video.srcObject = null
            video.load()
          }

          this.scanning = false
        },
        async fetchRollData(code, type = null) {
            console.log('Scanned:', code);

            const roll = this.issueInfo.data.rolls.find(
                r => String(r.roll_no) === String(code)
            );

            if (type !== 'qrcode') {
                this.lastCode = this.barcode;
            }

            this.barcode = null;

            if (!roll) {
                $.notify(code + " Roll not found!", "error");
                return;
            }

            if (roll.checked) {
                $.notify(code + " Roll already scanned", "error");
                return;
            }

            let reqQty = parseFloat(this.issueInfo.data.top_summary.total_req || 0);
            let alreadyIssueQty = parseFloat(this.issueInfo.data.top_summary.total_issue || 0);
            let requisitionType = parseInt(this.issueInfo.info.requisition_type);

            let runningTotal = alreadyIssueQty;

            // count already checked items
            this.issueInfo.data.rolls.forEach((item) => {
                if (item.checked) {
                    if (requisitionType === 2 || requisitionType === 5) {
                        runningTotal += parseFloat(item.remaining_qty || 0);
                    } else {
                        runningTotal += 1;
                    }
                }
            });

            let currentRollValue = (requisitionType === 2 || requisitionType === 5)
                ? parseFloat(roll.remaining_qty || 0)
                : 1;
            let checkSpecialPermissionFlag = this.issueInfo?.data?.top_summary?.special_approve || 0;
            if ((runningTotal) > reqQty && checkSpecialPermissionFlag == 0 && requisitionType === 2) {
                $.notify('Roll selected up to requisition quantity limit', 'error');
                return;
            }

            this.$set(roll, 'checked', true);

            const index = this.issueInfo.data.rolls.findIndex(
                r => String(r.roll_no) === String(code)
            );

            if (!this.roll_ids.includes(roll.roll_no)) {
                this.roll_ids.push(roll.roll_no);
            }

            if (
                this.base_result.rolls &&
                this.base_result.rolls[index] &&
                (requisitionType === 2 || requisitionType === 5)
            ) {
                this.$set(
                    this.base_result.rolls[index],
                    'issuing_qty',
                    parseFloat(roll.remaining_qty || 0)
                );
            }

            if (type === 'qrcode' || type === 'barcode') {
                $.notify(code + " Successfully roll scan", "success");
            }

            this.checkStatus();
        },
        /*async fetchRollData(code, type=null) {
            console.log('Scanned:', code)

            const roll = this.issueInfo.data.rolls.find(
                r => String(r.roll_no) === String(code)
            )
            if(type !== 'qrcode') {
                this.lastCode = this.barcode;
            }
            this.barcode = null;
            if (!roll) {
                $.notify(code+" Roll not found!", "error");
                return ;
            }

            if (roll.checked) {
                $.notify(code+" Roll already scanned", "error");
                return ;
            }

            this.$set(roll, 'checked', true)
            if(type == 'qrcode' || type == 'barcode') {
                $.notify(code+" Successfully roll scan", "success");
            }
            if (!this.roll_ids.includes(roll.roll_no)) {
                this.roll_ids.push(roll.roll_no)
            }
            // this.lastCode = null;
            this.checkStatus()
        }*/
    },
};
</script>

<style>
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
.filter-option label{
    margin-bottom: 0px;
}
.color-success{
    background:#c7eed8;
    color: #fff;
    border-color: #98dfb6;
}
.color-warning{
    background:#ffed4a;
    color: #fff;
    border-color: #ffed4a;
}
input[type="checkbox"] {
    accent-color: #673ab7;
    filter: sepia(100%) brightness(80%) hue-rotate(170deg) saturate(70%) contrast(300%);
}
input.highlight-bg {
    background-color: #fff8ca;
}
input.height-30 {
    height: 30px;
}
/*.tablet-only {
  display: none !important;
}

@media (min-width: 768px) and (max-width: 1200px) {
  .tablet-only {
    display: inline-flex !important;
    align-items: center;
  }
}*/
.scan-frame1 {
  position: absolute;
  top: 50%;
  left: 10%;
  width: 100%;
  height: 110px;
  border: 2px dashed #aeaeae;
  transform: translateY(-50%);
  pointer-events: none;
}
</style>

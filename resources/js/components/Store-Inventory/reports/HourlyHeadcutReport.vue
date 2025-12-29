<template>
  <div>
    <div class="row">
      <div class="col-sm-12">
        <div class="panel">
          <div class="panel-body" id="report-section">
            <div class="container-fluid py-4">
              <!-- <h3 class="mb-4">Headcut Report</h3> -->

              <h3 class="mb-4 d-flex justify-content-between align-items-center">
                Headcut Report
                <!-- DOWNLOAD BUTTON -->
                <button @click="exportToExcel" class="btn btn-success btn-sm">
                  <i class="fas fa-file-excel"></i> Download Excel
                </button>
              </h3>

              <div class="excel-workbook">
                <!-- Excel Tabs -->
                <div class="excel-tabs">
                  <button @click="activeTab = 'package_details'"
                          :class="['tab-button', { active: activeTab === 'package_details' }]">
                    Package Details
                  </button>

                  <button v-for="date in sortedDates" :key="date"
                          @click="activeTab = date"
                          :class="['tab-button', { active: activeTab === date }]">
                    {{ formatTabDate(date) }}
                  </button>
                </div>

                <!-- Active Sheet -->
                <div class="excel-sheet">

                  <!-- PACKAGE DETAILS SHEET -->
                  <div class="table-scroll-wrapper" v-if="activeTab === 'package_details'">
                    <table class="excel-table">
                      <thead>
                        <tr class="excel-header">
                          <th width="80">Priority</th>
                          <th>Challan No</th>
                          <th>Item</th>
                          <th>Buyer</th>
                          <th>Supplier</th>
                          <th>Style</th>
                          <th>Order No</th>
                          <th>Fabric Article</th>
                          <th>Pkg</th>
                          <th>Headcut Done (Rolls)</th>
                          <th>Headcut Done Yds</th>
                          <th>Headcut Pending (Rolls)</th>
                          <th>Headcut Pending Yds</th>
                          <th>Priority List (As Per PCD)</th>
                          <th>Goods Received Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(pkg, index) in sortedPackageDetails"
                            :key="index"
                            class="excel-row"
                            :class="{ 'odd-row': index % 2 === 0 }">
                          <td class="text-center font-weight-bold text-primary">{{ index + 1 }}</td>
                          <td>{{ pkg.challan_no }}</td>
                          <td>{{ pkg.item_type }}</td>
                          <td>{{ pkg.buyer }}</td>
                          <td>{{ pkg.supplier }}</td>
                          <td>{{ pkg.style }}</td>
                          <td>{{ pkg.order_code ? pkg.order_code : '-' }}</td>
                          <td>{{ pkg.article }}</td>
                          <td class="text-center">{{ pkg.package }}</td>
                          <td class="text-center achieve" style="cursor: pointer;" @click="getRollDetails(pkg.headcut_fcr_ids)">{{ pkg.headcut_rolls }}</td>
                          <td class="text-center achieve" style="cursor: pointer;" @click="getRollDetails(pkg.headcut_fcr_ids)">{{ formatYards(pkg.headcut_yards) }}</td>
                          <td class="text-center pending" style="cursor: pointer;" @click="getRollDetails(pkg.non_headcut_fcr_ids)">{{ pkg.remaining_rolls }}</td>
                          <td class="text-center pending" style="cursor: pointer;" @click="getRollDetails(pkg.non_headcut_fcr_ids)">{{ formatYards(pkg.remaining_yards) }}</td>
                          <td class="text-center priority">{{ pkg.pcd ? formatDate(pkg.pcd) : 'No PCD' }}</td>
                          <td>{{ formatDate(pkg.receive_date) }}</td>
                        </tr>
                        <tr v-if="packageDetails.length === 0">
                          <td colspan="15" class="no-data">No package details found</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- HOURLY SHEETS (Date Tabs) -->
                  <div class="table-scroll-wrapper" v-else>
                    <table class="excel-table">
                     <tbody>
                        <template v-if="currentDateTables || !currentDateTables">
                          <template v-for="tableId in ['1', '2']">
                            <!-- Title -->
                            <tr class="merged-title-row" :key="`header_${tableId}`">
                              <td :colspan="10" class="merged-title-cell">
                                <strong>
                                  Headcut Production Report {{ tableId === '1' ? 'Table-1' : 'Table-2' }}
                                  <span class="table-name" v-if="currentDateTables?.[tableId]?.[0]?.name">
                                    – {{ currentDateTables[tableId][0].name }}
                                  </span>
                                </strong>
                              </td>
                              <td class="merged-title-cell">
                                <template v-if="all_target[tableId] == null">&nbsp;</template>
                                <template v-else>
                                  <button type="button" class="btn btn-sm btn-success" @click="updateTableTarget(tableId)">Update</button>
                                </template>
                              </td>
                              <td colspan="3" class="merged-title-cell">
                                <button 
                                  class="btn btn-sm btn-primary mb-2"
                                  @click="item.data.mtd_summary[activeTab][tableId].collapse = !item.data.mtd_summary[activeTab][tableId].collapse">

                                  <i :class="[(item.data.mtd_summary[activeTab][tableId].collapse 
                                          ? 'las la-chevron-circle-down' 
                                          : 'las la-chevron-circle-up')
                                  ]"></i>

                                  <span class="ml-1">
                                    {{ (item.data.mtd_summary[activeTab][tableId].collapse 
                                            ? 'Expand' 
                                            : 'Collapse')
                                    }}
                                  </span>
                                </button>
                              </td>
                            </tr>

                            <!-- <tr>
                              <td colspan="7">&nbsp;</td>
                              <td>
                                <input type="text" class="form-control">
                              </td>
                              <td colspan="3">&nbsp;</td>
                            </tr> -->
                            <template v-if="item.data.mtd_summary[activeTab] && 
                                item.data.mtd_summary[activeTab][tableId] && 
                                !item.data.mtd_summary[activeTab][tableId].collapse">
                              <tr>
                                <td colspan="9">&nbsp;</td>
                              </tr>
                              <tr class="excel-header">
                                <th class="text-center">Buyer</th>
                                <th class="text-center">Target Achieve Roll</th>
                                <th class="text-center">Achieve Yds</th>
                                <th class="text-center">Day MTD Target Achieve Roll</th>
                                <th class="text-center">Day MTD Achieve Yds</th>
                              </tr>

                              <tr v-for="(value, b) in currentMtdDateTables[tableId]['details']"
                                  :key="`mtd_${tableId}_${b}`"
                                  class="excel-row"
                                  :class="{ 'odd-row': Object.keys(currentMtdDateTables[tableId]['details']).indexOf(b) % 2 === 0 }">
                                <template>
                                  <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 13px;">{{ b }}</td>
                                  <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 13px;">{{ value.achieve_roll }}</td>
                                  <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 13px;">{{ numberFormat(value.achieve_yards, 2, '.', ',') }}</td>
                                  <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 13px;">{{ value.mtd_roll }}</td>
                                  <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 13px;">{{ numberFormat(value.mtd_yds, 2, '.', ',') }}</td>
                                </template>
                              </tr>
                              <tr class="font-weight-bold bg-light">
                                <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 14px;">
                                  <strong>Total</strong>
                                </td>

                                <!-- Daily Achieve Roll Total -->
                                <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 13px;">
                                  <strong>
                                    {{ 
                                      Object.values(currentMtdDateTables[tableId]['details'] || {})
                                        .reduce((sum, item) => sum + (parseInt(item.achieve_roll) || 0), 0)
                                    }}
                                  </strong>
                                </td>

                                <!-- Daily Achieve Yards Total -->
                                <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 13px;">
                                  <strong>
                                    {{ 
                                      numberFormat(Object.values(currentMtdDateTables[tableId]['details'] || {})
                                        .reduce((sum, item) => sum + (parseFloat(item.achieve_yards) || 0), 0)
                                        .toFixed(2), '2', '.', ',')
                                    }}
                                  </strong>
                                </td>

                                <!-- MTD Roll Total -->
                                <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 13px;">
                                  <strong>
                                    {{ 
                                      Object.values(currentMtdDateTables[tableId]['details'] || {})
                                        .reduce((sum, item) => sum + (parseInt(item.mtd_roll) || 0), 0)
                                    }}
                                  </strong>
                                </td>

                                <!-- MTD Yards Total -->
                                <td class="text-center" style="padding: 10px; border: 1px solid #d0d0d0; font-size: 13px;">
                                  <strong>
                                    {{ 
                                      numberFormat(Object.values(currentMtdDateTables[tableId]['details'] || {})
                                        .reduce((sum, item) => sum + (parseFloat(item.mtd_yds) || 0), 0)
                                        .toFixed(2), 2, '.', ',')
                                    }}
                                  </strong>
                                </td>
                              </tr>
                              
                              <tr>
                                <td colspan="9">&nbsp;</td>
                              </tr>
                            </template>
                            <!-- Header -->
                            <tr class="excel-header" :key="`table_${tableId}`">
                              <th width="50">SL</th>
                              <th>Fabric Item</th>
                              <th>Buyer</th>
                              <th colspan="2">Style</th>
                              <th colspan="2">Fabric Article</th>
                              <th>PKG</th>
                              <th>Hour</th>
                              <th style="width: 190px;">
                                Total Target
                                <input type="text" v-model="all_target[tableId]" class="form-control" style="width: 80px; top: 10px; right: 10px; position: absolute;">
                              </th>
                              <th>Target Achieve</th>
                              <th>Achieve Yds.</th>
                              <th>Short/ Excess</th>
                              <th>Remarks</th>
                            </tr>

                            <!-- 16 HOUR SLOTS: 8 AM → 12 AM (midnight) -->
                            <template v-for="hourIndex in 16">
                              <tr :key="`${tableId}_hour_${hourIndex}`"
                                  class="excel-row"
                                  :class="{ 'odd-row': hourIndex % 2 === 0 }">

                                <!-- Expected time slot in server format -->
                                <template v-if="getHourDataForTable(tableId, hourIndex)">
                                  <td class="text-center">{{ serialNumber(activeTab, tableId, hourIndex - 1) }}</td>
                                  <td>{{ getHourDataForTable(tableId, hourIndex).item_type }}</td>
                                  <td>{{ getHourDataForTable(tableId, hourIndex).buyer }}</td>
                                  <td colspan="2">{{ getHourDataForTable(tableId, hourIndex).style }}</td>
                                  <td colspan="2">{{ getHourDataForTable(tableId, hourIndex).article }}</td>
                                  <td>{{ getHourDataForTable(tableId, hourIndex).package }}</td>
                                  <td class="hour-cell font-weight-bold">
                                    {{ formatHourSlotAMPM(hourIndex) }}
                                  </td>
                                  <td class="text-center">{{ getHourDataForTable(tableId, hourIndex).target_roll }}</td>
                                  <td class="text-center achieve" style="cursor: pointer;" @click="getRollDetails(getHourDataForTable(tableId, hourIndex).fcr_ids)">{{ getHourDataForTable(tableId, hourIndex).achieve_roll }}</td>
                                  <td class="text-center achieve" style="cursor: pointer;" @click="getRollDetails(getHourDataForTable(tableId, hourIndex).fcr_ids)">{{ numberFormat(getHourDataForTable(tableId, hourIndex).achieve_yards, 2, '.', ',') }}</td>
                                  <td class="text-center" 
                                      :class="getExcess(getHourDataForTable(tableId, hourIndex)) > 0 ? 'excess' : 'short'">
                                    {{ getExcess(getHourDataForTable(tableId, hourIndex)) > 0 
                                        ? '-' + getExcess(getHourDataForTable(tableId, hourIndex))
                                        : Math.abs(getExcess(getHourDataForTable(tableId, hourIndex))) }}
                                  </td>
                                  <td class="remarks hover-bg"
                                      style="cursor: pointer"
                                      @click="openRemarksModal(getHourDataForTable(tableId, hourIndex), tableId, hourIndex)"
                                  >
                                      {{ getHourDataForTable(tableId, hourIndex).remarks || '-' }}
                                  </td>
                                  <!-- <td class="remarks">{{ getHourDataForTable(tableId, hourIndex).remarks || '-' }}</td> -->
                                </template>

                                <!-- NO DATA → Empty row -->
                                <template v-else>
                                  <td class="text-center">{{ serialNumber(activeTab, tableId, hourIndex - 1) }}</td>
                                  <td class="text-muted">-</td>
                                  <td class="text-muted">-</td>
                                  <td colspan="2" class="text-muted">-</td>
                                  <td colspan="2" class="text-muted">-</td>
                                  <td class="text-muted">-</td>
                                  <td class="hour-cell font-weight-bold">
                                    {{ formatHourSlotAMPM(hourIndex) }}
                                  </td>
                                  <td class="text-center">0</td>
                                  <td class="text-center achieve">0</td>
                                  <td class="text-center achieve">0</td>
                                  <td class="text-center short">0</td>
                                  <td class="remarks hover-bg"
                                      style="cursor: pointer"
                                      @click="openRemarksModal(getHourDataForTable(tableId, hourIndex), tableId, hourIndex)">-</td>
                                </template>
                              </tr>
                            </template>

                            <!-- Total Row -->
                            <tr class="bg-light font-weight-bold">
                              <td colspan="9" class="text-right pr-3">Total</td>
                              <td class="text-center">
                                {{ getTableRows(tableId).reduce((s, i) => s + (Number(i.target_roll) || 0), 0) }}
                              </td>
                              <td class="text-center achieve">
                                {{ getTableRows(tableId).reduce((s, i) => s + (Number(i.achieve_roll) || 0), 0) }}
                              </td>
                              <td class="text-center achieve">
                                {{ numberFormat(getTableRows(tableId).reduce((s, i) => s + (Number(i.achieve_yards) || 0), 0), 2, '.', ',') }}
                              </td>
                              <!-- <td class="text-center" :class="(getTableRows(tableId).reduce((s, i) => s + (Number(i.achieve_roll) || 0), 0) - getTableRows(tableId).reduce((s, i) => s + (Number(i.target_roll) || 0), 0)) > 0 ? 'excess' : 'short'">
                                {{ getTableRows(tableId).reduce((s, i) => s + (Number(i.achieve_roll) || 0), 0) - getTableRows(tableId).reduce((s, i) => s + (Number(i.target_roll) || 0), 0) }}
                              </td> -->
                              <td class="text-center" 
                                  :data-achieve="getTableRows(tableId).reduce((s,i)=>s+(Number(i.achieve_roll)||0),0)"
                                  :data-target="getTableRows(tableId).reduce((s,i)=>s+(Number(i.target_roll)||0),0)"
                                  :class="[
                                    getTableRows(tableId).reduce((s,i)=>s+(Number(i.achieve_roll)||0),0) >
                                    getTableRows(tableId).reduce((s,i)=>s+(Number(i.target_roll)||0),0)
                                      ? 'short' : 'excess'
                                  ]"
                                  v-text="(() => {
                                    const a = getTableRows(tableId).reduce((s,i)=>s+(Number(i.achieve_roll)||0),0);
                                    const t = getTableRows(tableId).reduce((s,i)=>s+(Number(i.target_roll)||0),0);
                                    const d = a - t;
                                    return d > 0 ? Math.abs(d) : `-${d}`;
                                  })()">
                              </td>
                              <td>&nbsp;</td>
                            </tr>

                            <!-- Spacer -->
                            <tr><td colspan="10" style="height: 20px;"></td></tr>
                          </template>
                        </template>

                        <!-- No data for date -->
                        <tr v-else>
                          <td colspan="10" class="no-data">
                            No headcut data for {{ formatTabDate(activeTab) }}
                          </td>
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
    </div>

    <div v-if="showRemarksModal" class="modal fade show" id="remarksModal" tabindex="-1" aria-modal="true" role="dialog" style="display: block; background-color: #000000a1;">
      <div class="modal-dialog" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="remarksModalLabel">Remarks</h5>
                  <button @click="showRemarksModal = false; selectedRow = { 'remarks' : null, }; tableId = null" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                  </button>
              </div>
              <div class="modal-body">
                <div class="cust-form-elements">
                  <div class="form-group">
                      <label for="target"><b>Target:</b></label>
                      <input type="text" v-model="selectedRow.target_roll" class="form-control my-2" id="target">
                  </div>
                  <div class="form-group">
                      <label for="remarks"><b>Remarks:</b></label>
                      <input type="text" v-model="selectedRow.remarks" class="form-control my-2" id="remarks">
                  </div>

                  <button type="button" class="btn btn-danger mt-2" data-bs-dismiss="modal" @click="showRemarksModal = false; selectedRow = { 'remarks' : null, }; tableId = null">Close</button>
                  <button type="button" class="btn btn-success me-1 mt-2" @click="saveRemarks">Save</button>
                </div>
              </div>
          </div>
      </div>
    </div>

    <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common" data-backdrop="false"  aria-hidden="true">
      <div class="modal-dialog modal-lg right-modal-width" role="document" >
        <div class="modal-content">
            <div class="modal-header">
                <div class="row w-100">
                    <div class="col-md-4 d-flex">
                        <a class="view prev_btn-job" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" >
                        <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common" style="font-weight: 700;">
                          Headcut Rolls
                        </h5>
                        
                        &nbsp; &nbsp; &nbsp;
                        <button type="button" class="btn btn-xs btn-success hidden-print"
                            @click="headcutRollDownload" data-toggle="tooltip" data-placement="top"
                            title="Download Details" data-original-title="Excel Download"
                            style="font-size: 14px">
                            <i class="fa fa-file-excel-o"></i>
                        </button>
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
                    <div v-if="loading" class="animationLoading">
                        <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                    </div>
                    <div v-else class="item_section">
                        <div class="panel">
                            <div class="panel-body pl-0 pr-0" style="position: relative;">
                                <div class="table-responsive" id="roll-details">
                                    <table v-if="headcutRolls.summary != undefined" class="table table-borderless" border="1">
                                      <tr>
                                        <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                            <b>Item:</b> {{ headcutRolls.summary.item }}
                                        </td>
                                        <td style="text-align: center; font-size: 14px; font-weight: 600;">
                                            <b>Buyer:</b> {{ headcutRolls.summary.buyer }}
                                        </td>
                                        <td style="text-align: center; font-size: 14px; font-weight: 600;">
                                            <b>Style:</b> {{ headcutRolls.summary.style }}
                                        </td>
                                        <td style="text-align: center; font-size: 14px; font-weight: 600;">
                                            <b>Fabric Article:</b> {{ headcutRolls.summary.article }}
                                        </td>
                                        <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                            <b>Package:</b> {{ headcutRolls.summary.package }}
                                        </td>
                                        <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                            <b>Time Slot:</b> {{ headcutRolls.summary.time_slot }}
                                        </td>
                                        <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                            <b>Target:</b> {{ headcutRolls.summary.target }}
                                        </td>
                                        <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                            <b>Achieve:</b> {{ headcutRolls.summary.achieve }}
                                        </td>
                                        <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                            <b>Headcut Yds.:</b> {{ headcutRolls.summary.headcut_yds }}
                                        </td>
                                        <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                            <b>Short/ Excess:</b> {{ headcutRolls.summary.short_excess }}
                                        </td>
                                        <td style="text-align: left; font-size: 14px; font-weight: 600;">
                                            <b>Remarks:</b> {{ headcutRolls.summary.remarks }}
                                        </td>
                                      </tr>
                                    </table>

                                    <table class="table table-bordered table-sm" v-if="headcutRolls.details != undefined">
                                      <thead>
                                        <tr>
                                          <th>Serial</th>
                                          <th>ERP Roll</th>
                                          <th>Sup Roll</th>
                                          <th>Order</th>
                                          <th>Color</th>
                                          <th>Article</th>
                                          <th>Item</th>
                                          <th>Yds.</th>
                                          <th>Challan</th>
                                          <th>Package</th>
                                          <th>Receive Date</th>
                                          <th>Aging</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr v-if="headcutRolls.details.length > 0" v-for="(roll, r) in headcutRolls.details" :key="r">
                                          <td>{{ r + 1 }}</td>
                                          <td>{{ roll.roll_no }}</td>
                                          <td>{{ roll.sup_roll_no }}</td>
                                          <td>{{ roll.order_code }}</td>
                                          <td>{{ roll.color }}</td>
                                          <td>{{ roll.article }}</td>
                                          <td>{{ roll.item }}</td>
                                          <td>{{ roll.yds }}</td>
                                          <td>{{ roll.challan }}</td>
                                          <td>{{ roll.package }}</td>
                                          <td>{{ roll.receive_date }}</td>
                                          <td>{{ roll.aging }}</td>
                                        </tr>
                                        <tr v-else>
                                          <th colspan="11" class="text-center">No Roll Found!</th>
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
              
            </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
import { head } from 'lodash';
import { utils, writeFile } from 'xlsx'

export default {
  name: 'HourlyHeadcutReport',
  props: {
    item: {
      type: Object,
      required: true,
      default: () => ({ data: { summary: {}, package_details: [], mtd_summary: {} } })
    }
  },
  data() {
    return {
      activeTab: 'package_details',
      showRemarksModal: false, // modal visibility
      selectedRow: {
        'remarks' : null,
      },
      tableId: null,
      all_target: {
        1 : null,
        2 : null,
      },
      headcutRolls: {
        summary: {
          item: null,
          buyer: null,
          style: null,
          article: null,
          package: null,
          time_slot: null,
          target: null,
          achieve: null,
          headcut_yds: null,
          short_excess: null,
          remarks: null
        },
        details: [],
      },
      loading: false,
    }
  },
  computed: {
    summary() {
      return this.item.data.summary || {}
    },
    mtdSummary() {
      return this.item.data.mtd_summary || {}
    },
    packageDetails() {
      return this.item.data.package_details || []
    },
    sortedDates() {
      return Object.keys(this.summary).sort()
    },
    // This is the fix: use activeTab (which is the date) directly
    currentDateTables() {
      return this.summary[this.activeTab] || null
    },
    sortedPackageDetails() {
      return [...this.packageDetails].sort((a, b) => {
        if (!a.pcd) return 1
        if (!b.pcd) return -1
        return new Date(a.pcd) - new Date(b.pcd)
      })
    },
    currentMtdDateTables() {
      return this.mtdSummary[this.activeTab] || null
    },
  },
  methods: {
    //  numberFormat: function (number, decimals, decPoint, thousandsSep) {
    //     number = (number + '').replace(/[^0-9+\-Ee.]/g, '')
    //     const n = !isFinite(+number) ? 0 : +number
    //     const prec = !isFinite(+decimals) ? 0 : Math.abs(decimals)
    //     const sep = (typeof thousandsSep === 'undefined') ? ',' : thousandsSep
    //     const dec = (typeof decPoint === 'undefined') ? '.' : decPoint
    //     let s = ''
    //     const toFixedFix = function (n, prec) {
    //         if (('' + n).indexOf('e') === -1) {
    //             return +(Math.round(n + 'e+' + prec) + 'e-' + prec)
    //         } else {
    //             const arr = ('' + n).split('e')
    //             let sig = ''
    //             if (+arr[1] + prec > 0) {
    //                 sig = '+'
    //             }
    //             return (+(Math.round(+arr[0] + 'e' + sig + (+arr[1] + prec)) + 'e-' + prec)).toFixed(prec)
    //         }
    //     }
    //     // @todo: for IE parseFloat(0.55).toFixed(0) = 0;
    //     s = (prec ? toFixedFix(n, prec).toString() : '' + Math.round(n)).split('.')
    //     if (s[0].length > 3) {
    //         s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep)
    //     }
    //     if ((s[1] || '').length < prec) {
    //         s[1] = s[1] || ''
    //         s[1] += new Array(prec - s[1].length + 1).join('0')
    //     }
    //     return s.join(dec)
    // },
    async headcutRollDownload() {
      if (!this.headcutRolls?.summary) {
        alert('No data to export!');
        return;
      }

      // Create workbook
      const wb = utils.book_new();

      // ========== SHEET 1: SUMMARY ==========
      const summaryData = [
        ['HEADCUT REPORT SUMMARY', ''],
        [],
        ['Item',          this.headcutRolls.summary.item],
        ['Buyer',         this.headcutRolls.summary.buyer],
        ['Style',         this.headcutRolls.summary.style],
        ['Fabric Article',this.headcutRolls.summary.article],
        ['Package',       this.headcutRolls.summary.package],
        ['Time Slot',     this.headcutRolls.summary.time_slot],
        ['Target',        this.headcutRolls.summary.target],
        ['Achieve',       this.headcutRolls.summary.achieve],
        ['Headcut Yds.',  this.headcutRolls.summary.headcut_yds],
        ['Short/Excess',  this.headcutRolls.summary.short_excess],
        ['Remarks',       this.headcutRolls.summary.remarks],
      ];

      const wsSummary = utils.aoa_to_sheet(summaryData);
      
      // Make first column bold
      const range = utils.decode_range(wsSummary['!ref']);
      for (let i = range.s.r; i <= range.e.r; i++) {
        const cell = wsSummary[utils.encode_cell({ r: i, c: 0 })];
        if (cell) cell.s = { font: { bold: true } };
      }

      wsSummary['!cols'] = [{ wch: 18 }, { wch: 40 }];
      utils.book_append_sheet(wb, wsSummary, 'Summary');

      // ========== SHEET 2: ROLL DETAILS ==========
      const detailsData = (this.headcutRolls.details || []).map((roll, i) => ({
        'S/No': i + 1,
        'ERP Roll': roll.roll_no,
        'Sup Roll': roll.sup_roll_no,
        'Order': roll.order_code,
        'Color': roll.color,
        'Article': roll.article,
        'Item': roll.item,
        'Yds.': roll.yds,
        'Challan': roll.challan,
        'Package': roll.package,
        'Receive Date': roll.receive_date,
        'Aging': roll.aging,
      }));

      const wsDetails = utils.json_to_sheet(detailsData);
      wsDetails['!cols'] = [
        { wch: 6 }, { wch: 16 }, { wch: 16 }, { wch: 14 },
        { wch: 22 }, { wch: 28 }, { wch: 12 }, { wch: 10 },
        { wch: 12 }, { wch: 10 }, { wch: 15 }, { wch: 10 }
      ];

      utils.book_append_sheet(wb, wsDetails, 'Roll Details');

      // Generate filename
      const fileName = `Headcut_${this.headcutRolls.summary.package || 'All'}_${new Date().toISOString().slice(0,10)}.xlsx`;

      // Download!
      writeFile(wb, fileName);
    },
    async getRollDetails(fcrIds) {
      $("#right_modal_common").modal('show');
      this.loading = true;
      
      await axios.get('/store_inventory/get-headcut-roll-details', { 
          params: { fcrs: fcrIds },
        })
        .then(res => {
          this.headcutRolls = res.data;

          this.loading = false;
        })
    },
    async updateTableTarget (tableId) {
      this.currentDateTables[tableId].map(item => {
        item.target_roll = this.all_target[tableId]
      })

      let data = Object.assign({}, this.currentDateTables[tableId])

      await axios.put('/store_inventory/set-bulk-headcut-target', data)
        .then(res => {
          this.all_target[tableId] = null;
          $.notify("Update successful!", "success");
        });
      // console.log(this.currentDateTables[tableId]);
    },
    async saveRemarks () {
      await axios.put('/store_inventory/set-headcut-target-remarks', {
          fcr_ids: this.selectedRow.fcr_ids ?? '',
          headcut_remarks: this.selectedRow.remarks,
          headcut_id: this.selectedRow.headcut_id ?? '-1',
          time_slot: this.selectedRow.time_slot,
          unit_id: this.item.input.unit[0],
          headcutdate: this.selectedRow.headcutdate,
          headcut_table: this.selectedRow.headcut_table,
          target: this.selectedRow.target_roll,
        })
        .then(res => {
          if (res.status == 200) {
            $.notify("Remarks update successful!", "success");

            let table = this.currentDateTables[this.tableId];
            let idx = table.findIndex(item => item.time_slot == this.selectedRow.time_slot);
            // console.log(table, idx);

            if (idx != -1) {
              table[idx].remarks = this.selectedRow.remarks
            }

            if (idx == -1) { // if index not found, represents null record
              let appendableRecord = {
                achieve_roll: 0,
                achieve_yards: 0,
                article: "-",
                buyer: "-",
                excess_roll: 0,
                fcr_ids: null,
                headcut_id: res.data.id,
                headcut_table: this.tableId,
                headcutdate: this.selectedRow.headcutdate,
                item_type: "-",
                name: "-",
                remarks: this.selectedRow.remarks,
                style: "-",
                supplier: "-",
                target_roll: this.selectedRow.target_roll,
                time_slot: this.selectedRow.time_slot,
              };

              let specificDatePoint = this.$parent.getData.data.summary[this.activeTab]

              if (specificDatePoint[this.tableId] != undefined) { // if table exists on particular date
                this.$parent.getData.data.summary[this.activeTab][this.tableId].push(appendableRecord);
              } else { // if table not found 
                this.$parent.getData.data.summary[this.activeTab][this.tableId] = [appendableRecord]
              }
            }

            this.showRemarksModal = false;

            this.selectedRow = {
              'remarks' : null,
            };
            this.tableId = null
          }
        })
        .catch(err => {
          console.log(err)
        })
    },
    openRemarksModal(data, tableId, hourIndex) {
      if (data == undefined) {
        this.selectedRow = {
          remarks: null,
          headcut_id: -1,
          headcutdate: this.activeTab,
          headcut_table: tableId,
          time_slot: this.formatHourSlotAMPM(hourIndex)
        }
      } else {
        this.selectedRow = data;
      }
      
      this.tableId = tableId;

      this.showRemarksModal = true;
    },
    // Generate exact format: "8 AM - 9 AM", "12 PM - 1 PM", etc.
    formatHourSlotAMPM(hourIndex) {
      const hour24 = 7 + hourIndex;
      let hour12 = hour24 > 12 ? hour24 - 12 : hour24;
      if (hour24 === 24) hour12 = 12;
      const period = hour24 >= 12 ? 'PM' : 'AM';
      const nextHour24 = hour24 + 1;
      const nextHour12 = nextHour24 > 12 ? nextHour24 - 12 : (nextHour24 === 24 ? 12 : nextHour24);
      const nextPeriod = nextHour24 >= 12 ? 'PM' : 'AM';
      if (hour24 === 23) return '11 PM - 12 AM';
      return `${hour12} ${period} - ${nextHour12} ${nextPeriod}`;
    },
    // This matches ANY format: 8 AM, 08:00, 8-9, 8 AM - 9 AM, etc.
    normalizeHour(hourStr) {
      if (!hourStr) return null;
      const h = hourStr.toString().toLowerCase().trim();
      // Extract first number (8, 9, 10, ...)
      const match = h.match(/(\d{1,2})/);
      if (!match) return null;
      const hour = parseInt(match[1]);
      return hour >= 8 && hour <= 20 ? hour : null;
    },
    formatHourSlot(hourIndex) {
      const hour = 7 + hourIndex;
      return `${hour.toString().padStart(2,'0')}:00-${(hour+1).toString().padStart(2,'0')}:00`;
    },

    getHourData(rows, hourIndex) {
      const targetHour = 7 + hourIndex; // 1 → 8, 2 → 9, ..., 14 → 20

      return rows.find(item => {
        const itemHour = this.normalizeHour(item.time_slot);
        return itemHour === targetHour;
      });
    },

    // Match server data exactly: "10 AM - 11 AM"
    getHourDataForTable(tableId, hourIndex) {
      if (!this.currentDateTables || !this.currentDateTables[tableId]) return null;

      const expectedSlot = this.formatHourSlotAMPM(hourIndex); // e.g. "10 AM - 11 AM"

      return this.currentDateTables[tableId].find(item => 
        item.time_slot === expectedSlot
      );
    },

    getTableRows(tableId) {
      return (this.currentDateTables && this.currentDateTables[tableId]) 
        ? this.currentDateTables[tableId] 
        : [];
    },

    getExcess(item) {
      if (!item) return 0;
      return (Number(item.target_roll) || 0) - (Number(item.achieve_roll) || 0);
    },
    // getExcess(item) {
    //   if (!item) return 0;
    //   return (Number(item.target_roll) || 0) - (Number(item.achieve_roll) || 0);
    // },

    // exportToExcel() {
    //   const wb = utils.book_new()

    //   // ─────── SHEET 1: Package Details (WITH BOLD HEADERS) ───────
    //   const packageHeaders = [
    //     'Priority', 'Challan No', 'Item', 'Buyer', 'Supplier', 'Style', 'Order No',
    //     'Fabric Article', 'Pkg', 'Headcut Done (Rolls)', 'Headcut Done Yds',
    //     'Headcut Pending (Rolls)', 'Headcut Pending Yds', 'Priority List (As Per PCD)',
    //     'Goods Received Date'
    //   ]

    //   const packageData = this.sortedPackageDetails.map((pkg, index) => [
    //     index + 1,
    //     pkg.challan_no,
    //     pkg.item_type,
    //     pkg.buyer,
    //     pkg.supplier,
    //     pkg.style,
    //     pkg.pcd ? this.formatDate(pkg.pcd) : '-',
    //     pkg.article,
    //     pkg.package,
    //     pkg.headcut_rolls,
    //     parseFloat(pkg.headcut_yards || 0).toFixed(2),
    //     pkg.remaining_rolls,
    //     parseFloat(pkg.remaining_yards || 0).toFixed(2),
    //     pkg.pcd ? this.formatDate(pkg.pcd) : 'No PCD',
    //     this.formatDate(pkg.receive_date)
    //   ])

    //   const wsPackage = utils.aoa_to_sheet([packageHeaders, ...packageData])

    //   // Style Package Details headers (Row 0)
    //   for (let c = 0; c < packageHeaders.length; c++) {
    //     const cellRef = utils.encode_cell({ r: 0, c })
    //     if (wsPackage[cellRef]) {
    //       wsPackage[cellRef].s = {
    //         font: { bold: true, color: { rgb: 'FFFFFF' } },
    //         fill: { fgColor: { rgb: '1F497D' } },
    //         alignment: { horizontal: 'center', vertical: 'center' }
    //       }
    //     }
    //   }

    //   // Auto-size columns
    //   wsPackage['!cols'] = Array(packageHeaders.length).fill({ wch: 18 })

    //   utils.book_append_sheet(wb, wsPackage, 'Package Details')

    //   // ─────── DATE SHEETS (WITH BOLD HEADERS) ───────
    //   this.sortedDates.forEach(date => {
    //     const tables = this.summary[date] || {}
    //     const aoa = []

    //     Object.keys(tables).sort((a, b) => a - b).forEach(tableId => {
    //       const tableRows = tables[tableId]
    //       const operatorName = tableRows[0]?.name || 'Unknown'

    //       // Title Row
    //       aoa.push([`Headcut Production Report ${tableId === '1' ? 'Table-1' : 'Table-2'} – ${operatorName}`])

    //       // Column Headers
    //       aoa.push([
    //         'SL', 'Fabric Item', 'Buyer', 'Style', 'Fabric Article',
    //         'Hour', 'Total Target', 'Target Achieve', 'Short/ Excess', 'Remarks'
    //       ])

    //       // Data Rows
    //       tableRows.forEach((item, idx) => {
    //         const serial = this.serialNumber(date, tableId, idx)
    //         aoa.push([
    //           serial,
    //           item.item_type,
    //           item.buyer,
    //           item.style,
    //           item.article,
    //           item.time_slot,
    //           item.target_roll,
    //           item.achieve_roll,
    //           item.excess_roll > 0 ? `+${item.excess_roll}` : item.excess_roll,
    //           item.remarks || '-'
    //         ])
    //       })

    //       aoa.push([]) // Empty row
    //     })

    //     const ws = utils.aoa_to_sheet(aoa)

    //     // Merge title rows
    //     const merges = []
    //     aoa.forEach((row, i) => {
    //       if (row.length === 1 && row[0]?.includes('Headcut Production Report')) {
    //         merges.push({ s: { r: i, c: 0 }, e: { r: i, c: 9 } })
    //       }
    //     })
    //     if (merges.length) ws['!merges'] = merges

    //     // Style title + headers
    //     aoa.forEach((row, i) => {
    //       const isTitle = row.length === 1 && row[0]?.includes('Headcut Production Report')
    //       const isHeader = i > 0 && aoa[i-1]?.length === 1 && aoa[i-1][0]?.includes('Headcut Production Report')

    //       if (isTitle) {
    //         const cell = ws[utils.encode_cell({ r: i, c: 0 })]
    //         if (cell) {
    //           cell.s = {
    //             font: { bold: true, sz: 14, color: { rgb: '1F497D' } },
    //             alignment: { horizontal: 'center', vertical: 'center' },
    //             fill: { fgColor: { rgb: 'D0E6FF' } }
    //           }
    //         }
    //       }

    //       if (isHeader) {
    //         for (let c = 0; c < 10; c++) {
    //           const cellRef = utils.encode_cell({ r: i, c })
    //           if (ws[cellRef]) {
    //             ws[cellRef].s = {
    //               font: { bold: true, color: { rgb: 'FFFFFF' } },
    //               fill: { fgColor: { rgb: '1F497D' } },
    //               alignment: { horizontal: 'center', vertical: 'center' }
    //             }
    //           }
    //         }
    //       }
    //     })

    //     ws['!cols'] = Array(10).fill({ wch: 18 })
    //     const sheetName = this.formatTabDate(date).replace(/[/]/g, '-')
    //     utils.book_append_sheet(wb, ws, sheetName)
    //   })

    //   // DOWNLOAD
    //   const fileName = `Headcut_Report_${new Date().toISOString().slice(0,10)}.xlsx`
    //   writeFile(wb, fileName)
    // },

    exportToExcel() {
      const wb = utils.book_new();

      // ─────── SHEET 1: Package Details ───────
      const packageHeaders = [
        'Priority', 'Challan No', 'Item', 'Buyer', 'Supplier', 'Style', 'Order No',
        'Fabric Article', 'Pkg', 'Headcut Done (Rolls)', 'Headcut Done Yds',
        'Headcut Pending (Rolls)', 'Headcut Pending Yds', 'Priority List (As Per PCD)',
        'Goods Received Date'
      ];

      const packageData = this.sortedPackageDetails.map((pkg, i) => [
        i + 1,
        pkg.challan_no || '-',
        pkg.item_type || '-',
        pkg.buyer || '-',
        pkg.supplier || '-',
        pkg.style || '-',
        pkg.pcd ? this.formatDate(pkg.pcd) : '-',
        pkg.article || '-',
        pkg.package || '-',
        pkg.headcut_rolls || 0,
        parseFloat(pkg.headcut_yards || 0).toFixed(2),
        pkg.remaining_rolls || 0,
        parseFloat(pkg.remaining_yards || 0).toFixed(2),
        pkg.pcd ? this.formatDate(pkg.pcd) : 'No PCD',
        this.formatDate(pkg.receive_date) || '-'
      ]);

      const wsPackage = utils.aoa_to_sheet([packageHeaders, ...packageData]);
      this.styleHeaderRow(wsPackage, packageHeaders.length);
      wsPackage['!cols'] = Array(packageHeaders.length).fill({ wch: 18 });
      utils.book_append_sheet(wb, wsPackage, 'Package Details');

      // ─────── DATE SHEETS (8 AM – 12 AM, 16 Hours) ───────
      this.sortedDates.forEach(date => {
        const tables = this.summary[date] || {};
        const mtdSummary = this.mtdSummary[date] || {};
        const aoa = [];

        ['1', '2'].forEach(tableId => {
          const rows = tables[tableId] || [];
          const tableName = rows[0]?.name || 'Unknown';

          // Title
          aoa.push([`Headcut Production Report ${tableId === '1' ? 'Table-1' : 'Table-2'} – ${tableName}`]);
          aoa.push([]);

          // Header
          aoa.push(['Buyer', 'Daily Achieve Roll', 'Daily Achieve Yds', 'MTD Achieve Roll', 'MTD Achieve Yds']);

          // Get the details object safely
          const mtdTable = mtdSummary[tableId] || {};
          const details = mtdTable.details || {};  // <-- this is your {ITX: {...}, JCP: {...}, ...}

          // Check if there is any buyer data
          if (Object.keys(details).length > 0) {
            // Loop over each buyer (key = buyer name, value = data)
            Object.entries(details).forEach(([buyer, value]) => {
              aoa.push([
                buyer || '-',                              // Buyer name
                value.achieve_roll || 0,                   // Daily Achieve Roll
                this.formatYards(value.achieve_yards),     // Daily Achieve Yds
                value.mtd_roll || 0,                       // MTD Roll
                this.formatYards(value.mtd_yds)            // MTD Yds
              ]);
            });

            // Calculate Totals
            const totalDailyRoll = Object.values(details).reduce((sum, v) => sum + (Number(v.achieve_roll) || 0), 0);
            const totalDailyYds = Object.values(details).reduce((sum, v) => sum + (parseFloat(v.achieve_yards) || 0), 0);
            const totalMtdRoll = Object.values(details).reduce((sum, v) => sum + (Number(v.mtd_roll) || 0), 0);
            const totalMtdYds = Object.values(details).reduce((sum, v) => sum + (parseFloat(v.mtd_yds) || 0), 0);

            // Total Row
            aoa.push([
              'Total',
              totalDailyRoll,
              this.formatYards(totalDailyYds),
              totalMtdRoll,
              this.formatYards(totalMtdYds)
            ]);
          }

          aoa.push([]); // spacer row

          // aoa.push(['Buyer, Target Achieve Roll', 'Achieve Yds', 'Day Mtd Target Achieve Roll', 'Day Mtd Achieve Yds']);

          // const mtdTable = mtdSummary[tableId] || {};

          // const actualMtd = Object.assign({}, mtdTable.details);

          // // console.table(Object.assign({}, mtdTable.details))

          // console.log(actualMtd)
          // if (actualMtd.length > 0) {
          //   // console.log ('MTD Table:', Object.assign({}, mtdTable.details));
          //   actualMtd.map((v, i) => {
          //     console.log(i, v)
          //     aoa.push([i || '-', this.formatYards(v.achieve_yards), v.mtd_target_roll || 0, this.formatYards(v.mtd_achieve_yards)]);
          //   });

          //   const totalMtdTarget = mtdTable.details.reduce((s, i) => s + (Number(i.mtd_target_roll) || 0), 0);
          //   const totalMtdAchieveYards = mtdTable.details.reduce((s, i) => s + (Number(i.mtd_achieve_yards) || 0), 0);
          //   aoa.push(['Total', this.formatYards(mtdTable.total_achieve_yards), totalMtdTarget, this.formatYards(totalMtdAchieveYards)]);
          // }

          // aoa.push([]);

          // Header
          aoa.push([
            'SL', 'Fabric Item', 'Buyer', 'Style', 'Fabric Article', 'PKG',
            'Hour', 'Total Target', 'Target Achieve', 'Achieve Yds', 'Short/ Excess', 'Remarks'
          ]);

          // 16 HOUR SLOTS: 8 AM → 12 AM
          for (let h = 1; h <= 16; h++) {
            const expectedSlot = this.formatHourSlotAMPM(h);
            const item = rows.find(r => r.time_slot === expectedSlot);

            // Correct Serial Number (critical!)
            const serial = this.serialNumber(date, tableId, h - 1);

            if (item) {
              const excess = (Number(item.target_roll) || 0) - (Number(item.achieve_roll) || 0);
              aoa.push([
                serial,
                item.item_type || '-',
                item.buyer || '-',
                item.style || '-',
                item.article || '-',
                item.package || '-',
                expectedSlot,
                item.target_roll || 0,
                item.achieve_roll || 0,
                item.achieve_yards || 0,
                excess > 0 ? `-${excess}` : Math.abs(excess),
                item.remarks || '-'
              ]);
            } else {
              aoa.push([
                serial,
                '-', '-', '-', '-', '-','-',
                expectedSlot,
                0, 0, 0, '-'
              ]);
            }
          }

          // Total Row
          const totalTarget = rows.reduce((s, i) => s + (Number(i.target_roll) || 0), 0);
          const totalAchieve = rows.reduce((s, i) => s + (Number(i.achieve_roll) || 0), 0);
          const totalAchieveYds = rows.reduce((s, i) => s + (Number(i.achieve_yards) || 0), 0);
          aoa.push(['', '', '', '', '', '', 'Total', totalTarget, totalAchieve, totalAchieveYds, totalTarget - totalAchieve, '']);
          aoa.push([]); // spacer
          aoa.push([]); // extra spacer
        });

        const ws = utils.aoa_to_sheet(aoa);

        // Merge title rows
        const merges = [];
        aoa.forEach((row, i) => {
          if (row.length === 1 && row[0]?.includes('Headcut Production Report')) {
            merges.push({ s: { r: i, c: 0 }, e: { r: i, c: 9 } });
          }
        });
        if (merges.length) ws['!merges'] = merges;

        // Apply styling
        this.styleDateSheet(ws, aoa);
        ws['!cols'] = Array(10).fill({ wch: 18 });

        const sheetName = this.formatTabDate(date).replace(/[/]/g, '-');
        utils.book_append_sheet(wb, ws, sheetName);
      });

      // Download
      const fileName = `Headcut_Report_${new Date().toISOString().slice(0,10)}.xlsx`;
      writeFile(wb, fileName);
    },
    // ─────── Helper Methods (Keep These) ───────
    styleHeaderRow(ws, count) {
      for (let c = 0; c < count; c++) {
        const ref = utils.encode_cell({ r: 0, c });
        if (ws[ref]) {
          ws[ref].s = {
            font: { bold: true, color: { rgb: 'FFFFFF' } },
            fill: { fgColor: { rgb: '1F497D' } },
            alignment: { horizontal: 'center' }
          };
        }
      }
    },

    styleDateSheet(ws, aoa) {
      aoa.forEach((row, i) => {
        const isTitle = row.length === 1 && row[0]?.includes('Headcut Production Report');
        const isHeader = row.length === 10 && row[5] === 'Hour';

        if (isTitle) {
          const cell = ws[utils.encode_cell({ r: i, c: 0 })];
          if (cell) {
            cell.s = {
              font: { bold: true, sz: 14, color: { rgb: '1F497D' } },
              alignment: { horizontal: 'center' },
              fill: { fgColor: { rgb: 'D0E6FF' } }
            };
          }
        }

        if (isHeader) {
          for (let c = 0; c < 10; c++) {
            const ref = utils.encode_cell({ r: i, c });
            if (ws[ref]) {
              ws[ref].s = {
                font: { bold: true, color: { rgb: 'FFFFFF' } },
                fill: { fgColor: { rgb: '1F497D' } },
                alignment: { horizontal: 'center' }
              };
            }
          }
        }
      });
    },
    formatTabDate(date) {
      return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      })
    },
    formatDate(date) {
      return date ? new Date(date).toLocaleDateString('en-GB') : '-'
    },
    formatYards(yards) {
      return parseFloat(yards || 0).toFixed(2)
    },
    serialNumber(date, tableId, hourIndex) {
      return hourIndex + 1;
    }
    // serialNumber(date, tableId, hourIndex) {
    //   const tables = this.summary[date] || {};
    //   let count = 0;

    //   // Count all rows from previous tables (Table-1 before Table-2)
    //   ['1', '2'].forEach(tid => {
    //     if (tid < tableId) {
    //       // Always count 16 rows per table (even if empty)
    //       count += 16;
    //     }
    //   });

    //   // Count current table's previous hour slots
    //   // Even if no data → still count the slot!
    //   count += hourIndex; // hourIndex starts from 0 → so at hourIndex=0 → count = 0, hourIndex=1 → count = 1, etc.

    //   return count + 1; // +1 because serial starts from 1
    // }
  }
}
</script>

<style scoped>
/* Your original beautiful Excel style — unchanged */
.excel-workbook { font-family: Calibri, 'Segoe UI', sans-serif; background: #f1f1f1; border-radius: 8px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15); margin: 20px 0; }
.excel-tabs { display: flex; background: #0db4c7; border-bottom: 1px solid #1f3a6b; flex-wrap: nowrap; overflow-x: auto; }
.tab-button { padding: 12px 24px; background: #089bab; color: white; border: none; cursor: pointer; font-size: 13px; font-weight: 600; white-space: nowrap; transition: all 0.2s; }
.tab-button:hover { background: #65d4e0; }
.tab-button.active { background: white; color: #1f3a6b; border-top: 3px solid #ffc000; margin-top: -3px; z-index: 10; }
.excel-sheet { background: white; padding: 10px; }
.excel-table { width: 100%; border-collapse: collapse; }
.excel-header th { background: linear-gradient(#089bab, #03616b); color: white; font-weight: 600; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; padding: 14px 10px; border: 1px solid #1f497d; position: sticky; top: 0; z-index: 10; }
.table-group-header { background: #e6f0fa !important; }
.group-title { padding: 16px 20px !important; background: #d0e6ff; color: #1f497d; font-weight: bold; font-size: 15px; border: 1px solid #9fc5f8; position: relative; }
.group-title .table-name { color: #e67e22; margin-left: 8px; }
.badge { background: #5b9bd5; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.float-right { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); }
.excel-row:hover { background-color: #fff2cc !important; }
.excel-row td { padding: 10px; border: 1px solid #d0d0d0; font-size: 13px; }
.odd-row { background-color: #f9f9f9; }
.hour-cell { background-color: #f0f8ff; font-weight: 600; color: #1f497d; }
.achieve { font-weight: bold; color: #006400; }
.pending { color: #c00000; font-weight: bold; }
.excess { color: #c00000; font-weight: bold; }
.short { color: #006400; font-weight: bold; }
.priority { background-color: #fff2cc; font-weight: bold; color: #b45f06; }
.remarks { color: #666; font-style: italic; }
.no-data { text-align: center; padding: 40px !important; color: #999; font-size: 16px; }
i { margin-right: 10px; font-size: 16px; }

/* MERGED TITLE ROW - LOOKS EXACTLY LIKE EXCEL */
.merged-title-row {
  background: #c2f3f8 !important;
}

.merged-title-cell {
  padding: 16px 10px !important;
  text-align: center;
  font-size: 15px;
  font-weight: bold;
  color: #1F497D;
  background: #c2f3f8;
  /* border: 2px solid #9FC5F8; */
}

.merged-title-cell strong {
  font-size: 16px;
}

.table-name {
  color: #E67E22;
  font-weight: normal;
  margin-left: 8px;
}

.hover-bg:hover {
    background: #65d4e0 !important;
}

/* SCROLLABLE TABLE WRAPPER */
.table-scroll-wrapper {
  max-height: 70vh;           /* Adjust height as needed */
  overflow: auto;             /* Enables both vertical & horizontal scroll */
  border: 1px solid #ddd;
  border-radius: 6px;
  background: white;
  position: relative;
}

/* Keep header fixed while scrolling */
.table-scroll-wrapper table {
  margin-bottom: 0;
}

.table-scroll-wrapper thead th {
  position: sticky;
  top: 0;
  z-index: 20;
  background: linear-gradient(#089bab, #03616b) !important;
}

/* Optional: Sticky first column (SL) */
/* .table-scroll-wrapper td:first-child,
.table-scroll-wrapper th:first-child {
  position: sticky;
  left: 0;
  background: #f8f9fa;
  z-index: 10;
  border-right: 2px solid #1f497d;
} */

/* Optional: Sticky Hour column */
/* .table-scroll-wrapper td:nth-child(7),
.table-scroll-wrapper th:nth-child(7) {
  position: sticky;
  left: 60px;
  background: #f0f8ff;
  z-index: 10;
  border-right: 2px solid #1f497d;
} */

/* Scrollbar styling (optional) */
.table-scroll-wrapper::-webkit-scrollbar {
  height: 12px;
  width: 12px;
}
.table-scroll-wrapper::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}
.table-scroll-wrapper::-webkit-scrollbar-thumb {
  background: #089bab;
  border-radius: 10px;
}
.table-scroll-wrapper::-webkit-scrollbar-corner {
  background: #f1f1f1;
}
</style>
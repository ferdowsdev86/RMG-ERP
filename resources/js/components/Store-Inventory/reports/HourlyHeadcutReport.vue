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
                  <div v-if="activeTab === 'package_details'">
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
                          <td>{{ pkg.pcd ? formatDate(pkg.pcd) : '-' }}</td>
                          <td>{{ pkg.article }}</td>
                          <td class="text-center">{{ pkg.package }}</td>
                          <td class="text-center achieve">{{ pkg.headcut_rolls }}</td>
                          <td class="text-center achieve">{{ formatYards(pkg.headcut_yards) }}</td>
                          <td class="text-center pending">{{ pkg.remaining_rolls }}</td>
                          <td class="text-center pending">{{ formatYards(pkg.remaining_yards) }}</td>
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
                  <div v-else>
                    <table class="excel-table">
                      <!-- <thead>
                        <tr class="excel-header">
                          <th width="50">SL</th>
                          <th>Fabric Item</th>
                          <th>Buyer</th>
                          <th>Style</th>
                          <th>Fabric Article</th>
                          <th>Hour</th>
                          <th>Total Target</th>
                          <th>Target Achieve</th>
                          <th>Short/ Excess</th>
                          <th>Remarks</th>
                        </tr>
                      </thead> -->

                     <tbody>
                        <template v-if="currentDateTables || !currentDateTables">
                          <template v-for="tableId in ['1', '2']">
                            <!-- Title -->
                            <tr class="merged-title-row" :key="`header_${tableId}`">
                              <td :colspan="11" class="merged-title-cell">
                                <strong>
                                  Headcut Production Report {{ tableId === '1' ? 'Table-1' : 'Table-2' }}
                                  <span class="table-name" v-if="currentDateTables?.[tableId]?.[0]?.name">
                                    – {{ currentDateTables[tableId][0].name }}
                                  </span>
                                </strong>
                              </td>
                            </tr>

                            <!-- Header -->
                            <tr class="excel-header" :key="`table_${tableId}`">
                              <th width="50">SL</th>
                              <th>Fabric Item</th>
                              <th>Buyer</th>
                              <th>Style</th>
                              <th>Fabric Article</th>
                              <th>PKG</th>
                              <th>Hour</th>
                              <th>Total Target</th>
                              <th>Target Achieve</th>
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
                                  <td>{{ getHourDataForTable(tableId, hourIndex).style }}</td>
                                  <td>{{ getHourDataForTable(tableId, hourIndex).article }}</td>
                                  <td>{{ getHourDataForTable(tableId, hourIndex).package }}</td>
                                  <td class="hour-cell font-weight-bold">
                                    {{ formatHourSlotAMPM(hourIndex) }}
                                  </td>
                                  <td class="text-center">{{ getHourDataForTable(tableId, hourIndex).target_roll }}</td>
                                  <td class="text-center achieve">{{ getHourDataForTable(tableId, hourIndex).achieve_roll }}</td>
                                  <td class="text-center" 
                                      :class="getExcess(getHourDataForTable(tableId, hourIndex)) > 0 ? 'excess' : 'short'">
                                    {{ getExcess(getHourDataForTable(tableId, hourIndex)) > 0 
                                        ? '-' + getExcess(getHourDataForTable(tableId, hourIndex))
                                        : Math.abs(getExcess(getHourDataForTable(tableId, hourIndex))) }}
                                  </td>
                                  <td class="remarks"
                                      :class="(d = getHourDataForTable(tableId, hourIndex)).achieve_roll ? 'hover-bg' : ''"
                                      :style="{ cursor: d.achieve_roll ? 'pointer' : 'inherit' }"
                                      @click="d.achieve_roll ? openRemarksModal(getHourDataForTable(tableId, hourIndex), tableId, hourIndex) : null"
                                  >
                                      {{ d.remarks || '-' }}
                                  </td>
                                  <!-- <td class="remarks">{{ getHourDataForTable(tableId, hourIndex).remarks || '-' }}</td> -->
                                </template>

                                <!-- NO DATA → Empty row -->
                                <template v-else>
                                  <td class="text-center">{{ serialNumber(activeTab, tableId, hourIndex - 1) }}</td>
                                  <td class="text-muted">-</td>
                                  <td class="text-muted">-</td>
                                  <td class="text-muted">-</td>
                                  <td class="text-muted">-</td>
                                  <td class="text-muted">-</td>
                                  <td class="hour-cell font-weight-bold">
                                    {{ formatHourSlotAMPM(hourIndex) }}
                                  </td>
                                  <td class="text-center">0</td>
                                  <td class="text-center achieve">0</td>
                                  <td class="text-center short">0</td>
                                  <td class="remarks">-</td>
                                </template>
                              </tr>
                            </template>

                            <!-- Total Row -->
                            <tr class="bg-light font-weight-bold">
                              <td colspan="7" class="text-right pr-3">Total</td>
                              <td class="text-center">
                                {{ getTableRows(tableId).reduce((s, i) => s + (Number(i.target_roll) || 0), 0) }}
                              </td>
                              <td class="text-center achieve">
                                {{ getTableRows(tableId).reduce((s, i) => s + (Number(i.achieve_roll) || 0), 0) }}
                              </td>
                              <td class="text-center short">
                                {{ getTableRows(tableId).reduce((s, i) => s + (Number(i.target_roll) || 0), 0) 
                                  - getTableRows(tableId).reduce((s, i) => s + (Number(i.achieve_roll) || 0), 0) }}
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
                  <input type="text" v-model="selectedRow.remarks" class="form-control" />

                  <button type="button" class="mt-5 pull-right btn btn-sm btn-success" @click="saveRemarks">Save</button>
                  <button type="button" class="mt-5 pull-right btn btn-sm btn-danger" data-bs-dismiss="modal" @click="showRemarksModal = false; selectedRow = { 'remarks' : null, }; tableId = null">Close</button>
                  
              </div>
          </div>
      </div>
  </div>

  </div>
</template>

<script>
import { utils, writeFile } from 'xlsx'

export default {
  name: 'HourlyHeadcutReport',
  props: {
    item: {
      type: Object,
      required: true,
      default: () => ({ data: { summary: {}, package_details: [] } })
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
    }
  },
  computed: {
    summary() {
      return this.item.data.summary || {}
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
    }
  },
  methods: {
    async saveRemarks () {
      await axios.put('/store_inventory/set-headcut-remarks', {
          fcr_ids: this.selectedRow.fcr_ids,
          headcut_remarks: this.selectedRow.remarks
        })
        .then(res => {
          if (res.status == 204) {
            $.notify("Remarks update successful!", "success");

            let table = this.currentDateTables[this.tableId];
            let idx = table.findIndex(item => item.time_slot = this.selectedRow.time_slot);

            if (idx != -1) {
              table[idx].remarks = this.selectedRow.remarks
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
      this.selectedRow = data;
      this.tableId = tableId;

      this.showRemarksModal = true;

      
      // console.log(this.currentDateTables[tableId][hourIndex])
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
        const aoa = [];

        ['1', '2'].forEach(tableId => {
          const rows = tables[tableId] || [];
          const tableName = rows[0]?.name || 'Unknown';

          // Title
          aoa.push([`Headcut Production Report ${tableId === '1' ? 'Table-1' : 'Table-2'} – ${tableName}`]);
          aoa.push([]);

          // Header
          aoa.push([
            'SL', 'Fabric Item', 'Buyer', 'Style', 'Fabric Article', 'PKG',
            'Hour', 'Total Target', 'Target Achieve', 'Short/ Excess', 'Remarks'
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
                excess > 0 ? `-${excess}` : Math.abs(excess),
                item.remarks || '-'
              ]);
            } else {
              aoa.push([
                serial,
                '-', '-', '-', '-', '-',
                expectedSlot,
                0, 0, 0, '-'
              ]);
            }
          }

          // Total Row
          const totalTarget = rows.reduce((s, i) => s + (Number(i.target_roll) || 0), 0);
          const totalAchieve = rows.reduce((s, i) => s + (Number(i.achieve_roll) || 0), 0);
          aoa.push(['', '', '', '', '', '', 'Total', totalTarget, totalAchieve, totalTarget - totalAchieve, '']);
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
.excel-tabs { display: flex; background: #2b579a; border-bottom: 1px solid #1f3a6b; flex-wrap: nowrap; overflow-x: auto; }
.tab-button { padding: 12px 24px; background: #4472c4; color: white; border: none; cursor: pointer; font-size: 13px; font-weight: 600; white-space: nowrap; transition: all 0.2s; }
.tab-button:hover { background: #5b8ed8; }
.tab-button.active { background: white; color: #1f3a6b; border-top: 3px solid #ffc000; margin-top: -3px; z-index: 10; }
.excel-sheet { background: white; padding: 10px; }
.excel-table { width: 100%; border-collapse: collapse; }
.excel-header th { background: linear-gradient(#4472c4, #2b579a); color: white; font-weight: 600; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; padding: 14px 10px; border: 1px solid #1f497d; position: sticky; top: 0; z-index: 10; }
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
  background: #D0E6FF !important;
}

.merged-title-cell {
  padding: 16px 10px !important;
  text-align: center;
  font-size: 15px;
  font-weight: bold;
  color: #1F497D;
  background: #D0E6FF;
  border: 2px solid #9FC5F8;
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
    background: #d7e6f9 !important;
}
</style>
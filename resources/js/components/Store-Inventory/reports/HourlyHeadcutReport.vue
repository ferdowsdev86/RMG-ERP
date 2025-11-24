<!-- <template>
  <div>
    <div class="row">
      <div class="col-sm-12">
        <div class="panel">
          <div class="panel-body" id="report-section">
            <div class="container-fluid py-4">
              <h3 class="mb-4">Headcut Report</h3>
              <div class="excel-workbook">
                <!-- Excel Tabs -->
                <div class="excel-tabs">
                  <button
                    v-for="date in sortedDates"
                    @click="setActiveTab(date)"
                    :class="['tab-button', { active: activeTab === date }]"
                  >
                    {{ formatTabDate(date) }}
                  </button>
                </div>

                <!-- Active Sheet -->
                <div class="excel-sheet">
                  <table class="excel-table">
                    <thead>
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
                    </thead>
                    <tbody>
                      <template v-if="currentTables">
                        <template v-for="(rows, tableId) in currentTables">
                          <!-- Table Header - Centered Title + Right Count -->
                          <tr class="table-group-header" @click.stop="toggleTable(activeTab, tableId)">
                            <td colspan="10" class="group-title text-center position-relative">
                              <i :class="isTableExpanded(activeTab, tableId) ? 'fas fa-caret-down' : 'fas fa-caret-right'"></i>
                              <strong>
                                Headcut Production Report {{ tableId === '1' ? 'Table-1' : 'Table-2' }}
                                <span class="table-name" v-if="rows[0] && rows[0].name">
                                  {{ rows[0].name }}
                                </span>
                              </strong>
                              <span class="badge badge-light float-right">
                                {{ rows.length }} items
                              </span>
                            </td>
                          </tr>

                          <!-- Data Rows -->
                          <tr
                            v-for="(item, idx) in rows"
                            v-show="isTableExpanded(activeTab, tableId)"
                            class="excel-row"
                            :class="{ 'odd-row': idx % 2 === 0 }"
                          >
                            <td class="text-center">{{ serialNumber(activeTab, tableId, idx) }}</td>
                            <td>{{ item.item_type }}</td>
                            <td>{{ item.buyer }}</td>
                            <td>{{ item.style }}</td>
                            <td>{{ item.article }}</td>
                            <td class="hour-cell">{{ item.time_slot }}</td>
                            <td class="text-center">{{ item.target_roll }}</td>
                            <td class="text-center achieve">{{ item.achieve_roll }}</td>
                            <td class="text-center" :class="item.excess_roll > 0 ? 'excess' : 'short'">
                              {{ item.excess_roll > 0 ? '+' + item.excess_roll : item.excess_roll }}
                            </td>
                            <td class="remarks">{{ item.remarks || '-' }}</td>
                          </tr>
                        </template>
                      </template>

                      <!-- No Data -->
                      <tr v-if="!currentTables || Object.keys(currentTables).length === 0">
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
</template>

<script>
export default {
  name: 'HourlyHeadcutReport',
  props: {
    item: {
      type: Object,
      required: true,
      default: () => ({ data: {} })
    }
  },
  data() {
    return {
      activeTab: null,
      expandedTables: {}  // e.g., "2025-11-23_1": true
    }
  },
  computed: {
    reportData() {
      return this.item.data.summary || {}
    },
    sortedDates() {
      return Object.keys(this.reportData).sort()
    },
    currentTables() {
      return this.reportData[this.activeTab] || {}
    }
  },
  methods: {
    formatTabDate(date) {
      return new Date(date).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      })
    },
    setActiveTab(date) {
      this.activeTab = date
      // Auto-expand both tables when switching tabs
      this.$set(this.expandedTables, `${date}_1`, true)
      this.$set(this.expandedTables, `${date}_2`, true)
    },
    toggleTable(date, tableId) {
      const key = `${date}_${tableId}`
      this.$set(this.expandedTables, key, !this.expandedTables[key])
    },
    isTableExpanded(date, tableId) {
      return !!this.expandedTables[`${date}_${tableId}`]
    },
    serialNumber(date, tableId, idx) {
      let count = 0
      const tables = this.reportData[date]
      const tableIds = Object.keys(tables).sort((a, b) => a - b)
      for (const tid of tableIds) {
        if (tid < tableId) {
          count += tables[tid].length
        } else if (tid === tableId) {
          return count + idx + 1
        }
      }
      return count + idx + 1
    }
  },
  mounted() {
    if (this.sortedDates.length > 0) {
      this.setActiveTab(this.sortedDates[0])
    }
  }
}
</script>

<style scoped>
.excel-workbook {
  font-family: Calibri, 'Segoe UI', sans-serif;
  background: #f1f1f1;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  margin: 20px 0;
}

.excel-tabs {
  display: flex;
  background: #2b579a;
  border-bottom: 1px solid #1f3a6b;
}

.tab-button {
  padding: 12px 24px;
  background: #4472c4;
  color: white;
  border: none;
  cursor: pointer;
  font-size: 13px;
  font-weight: 600;
  transition: all 0.2s;
}

.tab-button:hover { background: #5b8ed8; }
.tab-button.active {
  background: white;
  color: #1f3a6b;
  border-top: 3px solid #ffc000;
  margin-top: -3px;
  z-index: 10;
}

.excel-sheet { background: white; }
.excel-table { width: 100%; border-collapse: collapse; }

.excel-header th {
  background: linear-gradient(#4472c4, #2b579a);
  color: white;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 11px;
  letter-spacing: 1px;
  padding: 14px 10px;
  border: 1px solid #1f497d;
  position: sticky;
  top: 0;
  z-index: 10;
}

.table-group-header {
  cursor: pointer;
  background: #e6f0fa !important;
}

.group-title {
  padding: 16px 20px !important;
  background: #d0e6ff;
  color: #1f497d;
  font-weight: bold;
  font-size: 15px;
  border: 1px solid #9fc5f8;
  position: relative;
}

.group-title .table-name {
  color: #e67e22;
  font-weight: normal;
  margin-left: 8px;
}

.badge {
  background: #5b9bd5;
  color: white;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.float-right {
  position: absolute;
  right: 20px;
  top: 50%;
  transform: translateY(-50%);
}

.excel-row:hover { background-color: #fff2cc !important; }
.excel-row td { padding: 10px; border: 1px solid #d0d0d0; font-size: 13px; }
.odd-row { background-color: #f9f9f9; }

.hour-cell { background-color: #f0f8ff; font-weight: 600; color: #1f497d; }
.achieve { font-weight: bold; color: #006400; }
.excess { color: #c00000; font-weight: bold; }
.short { color: #006400; font-weight: bold; }
.remarks { color: #666; font-style: italic; }
.no-data { text-align: center; padding: 40px !important; color: #999; font-size: 16px; }

i { margin-right: 10px; font-size: 16px; }
</style> -->

<template>
  <div>
    <div class="row">
      <div class="col-sm-12">
        <div class="panel">
          <div class="panel-body" id="report-section">
            <div class="container-fluid py-4">
              <h3 class="mb-4">Headcut Report</h3>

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
                      <thead>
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
                      </thead>
                      <tbody>
                        <template v-if="currentDateTables">
                          <template v-for="(rows, tableId) in currentDateTables">
                            <!-- Header Row -->
                            <tr class="table-group-header">
                              <td colspan="10" class="group-title text-center position-relative">
                                <i class="fas fa-caret-down"></i>
                                <strong>
                                  Headcut Production Report {{ tableId === '1' ? 'Table-1' : 'Table-2' }}
                                  <span class="table-name" v-if="rows[0] && rows[0].name">
                                    {{ rows[0].name }}
                                  </span>
                                </strong>
                                <span class="badge badge-light float-right">
                                  {{ rows.length }} items
                                </span>
                              </td>
                            </tr>

                            <!-- Data Rows – ALWAYS VISIBLE -->
                            <tr v-for="(item, idx) in rows"
                                :key="idx"
                                class="excel-row"
                                :class="{ 'odd-row': idx % 2 === 0 }">
                              <td class="text-center">{{ serialNumber(activeTab, tableId, idx) }}</td>
                              <td>{{ item.item_type }}</td>
                              <td>{{ item.buyer }}</td>
                              <td>{{ item.style }}</td>
                              <td>{{ item.article }}</td>
                              <td class="hour-cell">{{ item.time_slot }}</td>
                              <td class="text-center">{{ item.target_roll }}</td>
                              <td class="text-center achieve">{{ item.achieve_roll }}</td>
                              <td class="text-center" :class="item.excess_roll > 0 ? 'excess' : 'short'">
                                {{ item.excess_roll > 0 ? '+' + item.excess_roll : item.excess_roll }}
                              </td>
                              <td class="remarks">{{ item.remarks || '-' }}</td>
                            </tr>
                          </template>
                        </template>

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
  </div>
</template>

<script>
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
      activeTab: 'package_details'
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
    serialNumber(date, tableId, idx) {
      const tables = this.summary[date]
      if (!tables) return idx + 1

      let count = 0
      const tableIds = Object.keys(tables).sort((a, b) => a - b)
      for (const tid of tableIds) {
        if (tid < tableId) {
          count += tables[tid].length
        } else if (tid === tableId) {
          return count + idx + 1
        }
      }
      return count + idx + 1
    }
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
</style>
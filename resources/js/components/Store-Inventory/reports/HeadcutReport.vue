<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
  <div class="container-fluid py-4">
    <h3 class="mb-4">Headcut Report</h3>

    <div class="d-flex gap-2 mb-3">
      <button @click="collapseAll" class="btn btn-outline-secondary btn-sm">
        Collapse All
      </button>
      <button @click="expandAll" class="btn btn-outline-secondary btn-sm">
        Expand All
      </button>
      <button @click="downloadExcel" class="btn btn-success btn-sm">
        Download Excel
      </button>
    </div>

    <!-- No Data -->
    <div v-if="!challans || challans.length === 0" class="alert alert-info text-center">
      No headcut data found.
    </div>

    <!-- Main Table -->
    <div v-else class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="thead-light">
          <tr>
            <th width="40"></th>
            <th>Challan</th>
            <th>Gate In</th>
            <th>Buyer</th>
            <th>Supplier</th>
            <th>Package</th>
            <th>Total Rolls in <span class="font-weight-bold">{{ unitLabel }}</span></th>
            <th>Headcut Rolls</th>
            <th>%</th>
            <th>Total Yds</th>
            <th>Headcut Yds</th>
          </tr>
        </thead>

        <tbody v-for="challan in challans" :key="challan.gate_in">
          <!-- Summary Row -->
          <tr
            @click="toggleCollapse(challan.gate_in)"
            class="challan-row cursor-pointer"
            :class="{ 'table-primary': expanded.includes(challan.gate_in) }"
          >
            <td class="text-center">
              <i :class="expanded.includes(challan.gate_in) ? 'las la-chevron-down' : 'las la-chevron-right'"></i>
            </td>
            <td><strong>{{ challan.challan }}</strong></td>
            <td>{{ challan.gate_in_code }}</td>
            <td>{{ challan.buyer }}</td>
            <td>{{ challan.supplier }}</td>
            <td>{{ challan.package }}</td>
            <td>{{ challan.challan_total_rolls }}</td>
            <td>{{ challan.challan_headcut_rolls }}</td>
            <td><strong>{{ challan.challan_headcut_percentage }}</strong></td>
            <td>{{ challan.challan_total_yds }}</td>
            <td>{{ challan.challan_headcut_yds }}</td>
          </tr>

          <!-- Details Row - Perfectly aligned with colspan=11 -->
          <tr v-if="expanded.includes(challan.gate_in)">
            <td colspan="11" class="p-0 bg-light">
              <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                  <thead class="bg-light">
                    <tr>
                      <th>Roll</th>
                      <th>Sup Roll</th>
                      <th>Order</th>
                      <th>Color</th>
                      <th>Article</th>
                      <th>Item</th>
                      <th>Headcut Date</th>
                      <th>Cut Width</th>
                      <th>Width</th>
                      <th>Qty (Yds)</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="roll in challan.rolls" :key="roll.roll">
                      <td>{{ roll.roll }}</td>
                      <td>{{ roll.sup_roll || '-' }}</td>
                      <td>{{ roll.order_code || '-' }}</td>
                      <td>{{ [roll.color, roll.color_add].filter(Boolean).join(' ') }}</td>
                      <td>{{ roll.article || '-' }}</td>
                      <td>{{ roll.item_name || '-' }}</td>
                      <td>{{ roll.headcut_date || '-' }}</td>
                      <td>{{ roll.cutable_width || '-' }}</td>
                      <td>{{ roll.width || '-' }}</td>
                      <td>{{ roll.qty }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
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
</template>

<script>
import * as XLSX from 'xlsx'

export default {
  props: {
    item: {
      type: Object,
      required: true,
      default: () => ({ data: [] })
    },
    fields: {
        type: Object,
        required: true,
    }
  },

  computed: {
    challans() {
      return Array.isArray(this.item.data) ? this.item.data : []
    },
    unitLabel() {
      const unitId = this.fields?.unit?.[0]

      const units = {
        1:  'MBM',
        2:  'CEIL',
        3:  'AQL',
        16: 'GSL'
      }

      return units[unitId] || ''  // fallback if unknown
    }
  },

  data() {
    return {
      expanded: []
    }
  },

  mounted() {
    this.$nextTick(() => {
      if (this.challans.length > 0) {
        this.expanded = [this.challans[0].gate_in]
      }
    })
  },

  methods: {
    toggleCollapse(gateIn) {
      const i = this.expanded.indexOf(gateIn)
      i > -1 ? this.expanded.splice(i, 1) : this.expanded.push(gateIn)
    },
    collapseAll() { this.expanded = [] },
    expandAll() { this.expanded = this.challans.map(c => c.gate_in) },

    downloadExcel() {
      if (!this.challans.length) return

      const wb = XLSX.utils.book_new()

      // Summary
      const summary = [['Challan','Gate In','Buyer','Supplier','Total Rolls','Headcut Rolls','%','Total Yds','Headcut Yds']]
      this.challans.forEach(c => summary.push([
        c.challan, c.gate_in_code, c.buyer, c.supplier,
        c.challan_total_rolls, c.challan_headcut_rolls, c.challan_headcut_percentage,
        c.challan_total_yds, c.challan_headcut_yds
      ]))
      XLSX.utils.book_append_sheet(wb, XLSX.utils.aoa_to_sheet(summary), 'Summary')

      // Per challan sheets
      this.challans.forEach(challan => {
        const rows = [['Roll','Sup Roll','Order','Color','Article','Item','Headcut Date','Cut Width','Width','Qty (Yds)']]
        challan.rolls.forEach(r => rows.push([
          r.roll, r.sup_roll||'', r.order_code||'', `${r.color||''} ${r.color_add||''}`.trim(),
          r.article||'', r.item_name||'', r.headcut_date||'', r.cutable_width||'', r.width||'', r.qty
        ]))
        const ws = XLSX.utils.aoa_to_sheet(rows)
        const name = (challan.challan || 'Challan').replace(/[\\\/*[\]:?]/g, '_').substring(0,31)
        XLSX.utils.book_append_sheet(wb, ws, name)
      })

      XLSX.writeFile(wb, `Headcut_Report_${new Date().toISOString().slice(0,10)}.xlsx`)
    }
  }
}
</script>

<style scoped>
.challan-row {
  background: #f8f9fa;
  font-weight: 500;
}
.challan-row:hover {
  background: #e9ecef !important;
}
.cursor-pointer { cursor: pointer; }
</style>
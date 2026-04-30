<template>
  <div class="dash-section mb-3">
    <div class="section-header" @click="expanded = !expanded">
      <div class="d-flex align-items-center">
        <span class="sec-icon bg-danger"><i class="las la-exclamation-triangle"></i></span>
        <span class="sec-title">PCD Failed</span>
        <span v-if="!loading" class="badge badge-danger ml-2">{{ data.summary ? data.summary.count : 0 }}</span>
        <span v-if="!loading && data.summary" class="text-muted small ml-3">
          Total Qty: <strong>{{ data.summary.total_qty }}</strong>
        </span>
      </div>
      <div class="d-flex align-items-center">
        <button class="btn btn-outline-secondary btn-xs mr-2" @click.stop="exportExcel" v-if="!loading && rows.length">
          <i class="las la-file-excel"></i> Export
        </button>
        <i :class="['las', expanded ? 'la-angle-up' : 'la-angle-down', 'toggle-icon']"></i>
      </div>
    </div>
    <div v-show="expanded" class="section-body">
      <div v-if="loading" class="skel-rows">
        <div v-for="i in 4" :key="i" class="skel-row"></div>
      </div>
      <div v-else-if="!rows.length" class="empty-msg">No PCD failed orders for this period.</div>
      <div v-else class="table-responsive">
        <table class="dash-table">
          <thead>
            <tr>
              <th>#</th><th>Req No</th><th>Buyer</th><th>Style</th>
              <th>Brand</th><th>Qty</th><th>PCD</th><th>Days Over</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(r, i) in rows" :key="i"
                :class="r.days_overdue > 7 ? 'row-critical' : 'row-warning'">
              <td>{{ i + 1 }}</td>
              <td class="font-weight-bold">{{ r.req_no }}</td>
              <td>{{ r.buyer }}</td>
              <td>{{ r.style }}</td>
              <td>{{ r.brand || '—' }}</td>
              <td>{{ r.quantity }}</td>
              <td>{{ r.pcd }}</td>
              <td><span :class="r.days_overdue > 7 ? 'badge badge-danger' : 'badge badge-warning'">
                {{ r.days_overdue }}d
              </span></td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="5" class="text-right font-weight-bold">Total</td>
              <td class="font-weight-bold">{{ data.summary ? data.summary.total_qty : 0 }}</td>
              <td colspan="2"></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import * as XLSX from 'xlsx';
export default {
  name: 'PcdFailTable',
  props: {
    data:    { type: Object, default: () => ({ summary: null, details: [] }) },
    loading: Boolean,
  },
  data: () => ({ expanded: true }),
  computed: {
    rows() { return this.data.details || []; },
  },
  methods: {
    exportExcel() {
      const ws = XLSX.utils.json_to_sheet(this.rows);
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, 'PCD Failed');
      XLSX.writeFile(wb, 'pcd_failed.xlsx');
    },
  },
};
</script>

<style scoped>
@import './section.css';
.row-critical { background: #fff5f5 !important; }
.row-warning  { background: #fffde7 !important; }
</style>

<template>
  <div class="dash-section mb-3">
    <div class="section-header" @click="expanded = !expanded">
      <div class="d-flex align-items-center">
        <span class="sec-icon bg-warning"><i class="las la-times-circle"></i></span>
        <span class="sec-title">Rejections</span>
        <span v-if="!loading" class="badge badge-warning ml-2">{{ data.summary ? data.summary.count : 0 }}</span>
        <span v-if="!loading && data.summary" class="text-muted small ml-3">
          Total Rejected: <strong>{{ data.summary.total_reject_qty }}</strong>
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
      <div v-else-if="!rows.length" class="empty-msg">No rejections for this period.</div>
      <div v-else class="table-responsive">
        <table class="dash-table">
          <thead>
            <tr>
              <th>#</th><th>Req No</th><th>Buyer</th><th>Style</th>
              <th>Brand</th><th>Stage</th><th>Reject Qty</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(r, i) in rows" :key="i">
              <td>{{ i + 1 }}</td>
              <td class="font-weight-bold">{{ r.req_no }}</td>
              <td>{{ r.buyer }}</td>
              <td>{{ r.style }}</td>
              <td>{{ r.brand || '—' }}</td>
              <td><span class="stage-pill">{{ r.stage }}</span></td>
              <td class="text-danger font-weight-bold">{{ r.reject_qty }}</td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="6" class="text-right font-weight-bold">Total</td>
              <td class="font-weight-bold text-danger">
                {{ data.summary ? data.summary.total_reject_qty : 0 }}
              </td>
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
  name: 'RejectionTable',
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
      XLSX.utils.book_append_sheet(wb, ws, 'Rejections');
      XLSX.writeFile(wb, 'rejections.xlsx');
    },
  },
};
</script>

<style scoped>
@import './section.css';
.stage-pill { background:#e3f2fd; color:#1e88e5; padding:2px 8px; border-radius:12px; font-size:11px; font-weight:600; white-space:nowrap; }
</style>

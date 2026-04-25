<template>
  <div class="dash-section mb-3">
    <div class="section-header" @click="expanded = !expanded">
      <div class="d-flex align-items-center">
        <span class="sec-icon" style="background:#7b1fa2"><i class="las la-tint"></i></span>
        <span class="sec-title">Wash Tracking</span>
        <span v-if="!loading && wash.summary" class="ml-3 text-muted small">
          Send: <strong>{{ wash.summary.total_send }}</strong> &nbsp;|&nbsp;
          Recv: <strong>{{ wash.summary.total_receive }}</strong> &nbsp;|&nbsp;
          Bal: <strong class="text-danger">{{ wash.summary.balance }}</strong>
          <span v-if="wash.summary.overdue_count" class="badge badge-danger ml-2">
            {{ wash.summary.overdue_count }} overdue
          </span>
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

      <!-- Summary stat mini-cards -->
      <div v-if="!loading && wash.summary" class="row mb-3">
        <div class="col-6 col-md-3 mb-2" v-for="s in statCards" :key="s.k">
          <div class="mini-card" :style="`border-left:3px solid ${s.c}`">
            <div class="mini-label">{{ s.l }}</div>
            <div class="mini-val" :style="`color:${s.c}`">{{ wash.summary[s.k] ?? 0 }}</div>
          </div>
        </div>
      </div>

      <div v-if="loading" class="skel-rows">
        <div v-for="i in 5" :key="i" class="skel-row"></div>
      </div>
      <div v-else-if="!rows.length" class="empty-msg">No wash records for this period.</div>
      <div v-else class="table-responsive">
        <table class="dash-table">
          <thead>
            <tr>
              <th>#</th><th>Req No</th><th>Buyer</th><th>Style</th><th>Brand</th>
              <th>Send Qty</th><th>Recv Qty</th><th>Balance</th>
              <th>Send Date</th><th>Days</th><th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(r, i) in rows" :key="i" :class="rowClass(r)">
              <td>{{ i + 1 }}</td>
              <td class="font-weight-bold">{{ r.requisition_no }}</td>
              <td>{{ r.buyer }}</td>
              <td>{{ r.style }}</td>
              <td>{{ r.brand || '—' }}</td>
              <td>{{ r.send_qty }}</td>
              <td>{{ r.receive_qty }}</td>
              <td :class="r.balance > 0 ? 'text-danger font-weight-bold' : 'text-success font-weight-bold'">
                {{ r.balance }}
              </td>
              <td>{{ r.send_date }}</td>
              <td>
                <span v-if="r.balance > 0" :class="r.days_pending >= 3 ? 'text-danger' : 'text-warning'">
                  {{ r.days_pending }}d
                </span>
                <span v-else class="text-success">—</span>
              </td>
              <td>
                <span :class="statusClass(r.status)">{{ r.status }}</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import * as XLSX from 'xlsx';
export default {
  name: 'WashTrackingTable',
  props: {
    wash:    { type: Object, default: () => ({ summary: null, details: [] }) },
    loading: Boolean,
  },
  data: () => ({
    expanded: true,
    statCards: [
      { k: 'total_send',    l: 'Total Send',    c: '#7b1fa2' },
      { k: 'total_receive', l: 'Total Received', c: '#00897b' },
      { k: 'balance',       l: 'Balance',        c: '#e53935' },
      { k: 'overdue_count', l: 'Overdue (>3d)',  c: '#fb8c00' },
    ],
  }),
  computed: {
    rows() { return this.wash.details || []; },
  },
  methods: {
    rowClass(r) {
      if (r.status === 'overdue')  return 'row-overdue';
      if (r.status === 'pending')  return 'row-pending';
      return '';
    },
    statusClass(s) {
      return {
        'status-pill': true,
        'status-overdue':  s === 'overdue',
        'status-pending':  s === 'pending',
        'status-complete': s === 'complete',
      };
    },
    exportExcel() {
      const ws = XLSX.utils.json_to_sheet(this.rows);
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, 'Wash Tracking');
      XLSX.writeFile(wb, 'wash_tracking.xlsx');
    },
  },
};
</script>

<style scoped>
@import './section.css';
.mini-card { background:#fff; border-radius:6px; padding:10px 14px; box-shadow:0 1px 4px rgba(0,0,0,.07); }
.mini-label { font-size:11px; font-weight:600; text-transform:uppercase; color:#888; }
.mini-val { font-size:22px; font-weight:700; margin-top:3px; }
.row-overdue { background:#fff0f0 !important; }
.row-pending { background:#fffbf0 !important; }
.status-pill { padding:2px 8px; border-radius:12px; font-size:11px; font-weight:600; }
.status-overdue  { background:#ffebee; color:#c62828; }
.status-pending  { background:#fff8e1; color:#f57f17; }
.status-complete { background:#e8f5e9; color:#2e7d32; }
</style>

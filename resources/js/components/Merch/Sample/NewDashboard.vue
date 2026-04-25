<template>
  <div class="sample-new-dashboard">
    <!-- Filter Bar -->
    <div class="card filter-card mb-4">
      <div class="card-body py-3">
        <div class="row align-items-center">
          <div class="col-auto">
            <label class="mb-0 font-weight-bold text-muted small">MONTH</label>
            <select v-model="filter.month" class="form-control form-control-sm mt-1" style="width:130px">
              <option v-for="m in months" :key="m.value" :value="m.value">{{ m.label }}</option>
            </select>
          </div>
          <div class="col-auto">
            <label class="mb-0 font-weight-bold text-muted small">YEAR</label>
            <select v-model="filter.year" class="form-control form-control-sm mt-1" style="width:100px">
              <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
            </select>
          </div>
          <div class="col-auto mt-3">
            <button class="btn btn-primary btn-sm px-4" @click="load" :disabled="loading">
              <span v-if="loading"><i class="las la-spinner la-spin"></i> Loading...</span>
              <span v-else><i class="las la-filter"></i> Apply</span>
            </button>
          </div>
          <div class="col-auto mt-3 ml-auto">
            <span class="text-muted small">
              Showing: <strong>{{ monthLabel }} {{ filter.year }}</strong>
            </span>
          </div>
        </div>
      </div>
    </div>

    <div v-if="loading" class="text-center py-5">
      <i class="las la-spinner la-spin" style="font-size:36px;color:#1e88e5"></i>
      <div class="mt-2 text-muted">Loading dashboard...</div>
    </div>

    <template v-if="!loading && data">

      <!-- Section 1: Summary Cards -->
      <div class="row mb-4">
        <div class="col-md-4">
          <div class="summary-card" style="border-left:4px solid #1e88e5">
            <div class="label">Total Orders</div>
            <div class="value" style="color:#1e88e5">{{ data.summary.total_orders }}</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="summary-card" style="border-left:4px solid #43a047">
            <div class="label">Submitted</div>
            <div class="value" style="color:#43a047">{{ data.summary.submitted }}</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="summary-card" style="border-left:4px solid #fb8c00">
            <div class="label">Balance</div>
            <div class="value" style="color:#fb8c00">{{ data.summary.balance }}</div>
          </div>
        </div>
      </div>

      <!-- Section 2: PCD Failed -->
      <div class="dash-section mb-4">
        <div class="section-header" @click="toggle('pcd')">
          <div class="d-flex align-items-center">
            <span class="section-icon bg-danger"><i class="las la-exclamation-triangle"></i></span>
            <span class="section-title">PCD Failed</span>
            <span class="badge badge-danger ml-2">{{ data.pcd_failed.length }}</span>
          </div>
          <i :class="['las', open.pcd ? 'la-angle-up' : 'la-angle-down', 'toggle-icon']"></i>
        </div>
        <div v-show="open.pcd" class="section-body">
          <div v-if="data.pcd_failed.length === 0" class="empty-msg">No PCD failed orders for this period.</div>
          <table v-else class="dash-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Req No</th>
                <th>Buyer</th>
                <th>Style</th>
                <th>Brand</th>
                <th>Qty</th>
                <th>PCD</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(r, i) in data.pcd_failed" :key="i">
                <td>{{ i + 1 }}</td>
                <td>{{ r.req_no }}</td>
                <td>{{ r.buyer }}</td>
                <td>{{ r.style }}</td>
                <td>{{ r.brand || '—' }}</td>
                <td>{{ r.quantity }}</td>
                <td class="text-danger font-weight-bold">{{ r.pcd }}</td>
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="5" class="text-right font-weight-bold">Total</td>
                <td class="font-weight-bold">{{ sumField(data.pcd_failed, 'quantity') }}</td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <!-- Section 3: Submissions -->
      <div class="dash-section mb-4">
        <div class="section-header" @click="toggle('sub')">
          <div class="d-flex align-items-center">
            <span class="section-icon bg-success"><i class="las la-check-circle"></i></span>
            <span class="section-title">Submissions</span>
            <span class="badge badge-success ml-2">{{ data.submissions.length }}</span>
            <span class="ml-3 text-muted small">Total Qty: <strong>{{ sumField(data.submissions, 'qty') }}</strong></span>
          </div>
          <i :class="['las', open.sub ? 'la-angle-up' : 'la-angle-down', 'toggle-icon']"></i>
        </div>
        <div v-show="open.sub" class="section-body">
          <div v-if="data.submissions.length === 0" class="empty-msg">No submissions for this period.</div>
          <table v-else class="dash-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Req No</th>
                <th>Buyer</th>
                <th>Style</th>
                <th>Brand</th>
                <th>Qty</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(r, i) in data.submissions" :key="i">
                <td>{{ i + 1 }}</td>
                <td>{{ r.req_no }}</td>
                <td>{{ r.buyer }}</td>
                <td>{{ r.style }}</td>
                <td>{{ r.brand || '—' }}</td>
                <td>{{ r.qty }}</td>
                <td>{{ r.action_date }}</td>
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="5" class="text-right font-weight-bold">Total</td>
                <td class="font-weight-bold">{{ sumField(data.submissions, 'qty') }}</td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <!-- Section 4: Rejections -->
      <div class="dash-section mb-4">
        <div class="section-header" @click="toggle('rej')">
          <div class="d-flex align-items-center">
            <span class="section-icon bg-warning"><i class="las la-times-circle"></i></span>
            <span class="section-title">Rejections</span>
            <span class="badge badge-warning ml-2">{{ data.rejections.length }}</span>
            <span class="ml-3 text-muted small">Total Rejected: <strong>{{ sumField(data.rejections, 'reject_qty') }}</strong></span>
          </div>
          <i :class="['las', open.rej ? 'la-angle-up' : 'la-angle-down', 'toggle-icon']"></i>
        </div>
        <div v-show="open.rej" class="section-body">
          <div v-if="data.rejections.length === 0" class="empty-msg">No rejections for this period.</div>
          <table v-else class="dash-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Req No</th>
                <th>Buyer</th>
                <th>Style</th>
                <th>Brand</th>
                <th>Stage</th>
                <th>Reject Qty</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(r, i) in data.rejections" :key="i">
                <td>{{ i + 1 }}</td>
                <td>{{ r.req_no }}</td>
                <td>{{ r.buyer }}</td>
                <td>{{ r.style }}</td>
                <td>{{ r.brand || '—' }}</td>
                <td><span class="stage-badge">{{ r.stage }}</span></td>
                <td class="text-danger font-weight-bold">{{ r.reject_qty }}</td>
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="6" class="text-right font-weight-bold">Total</td>
                <td class="font-weight-bold text-danger">{{ sumField(data.rejections, 'reject_qty') }}</td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>

      <!-- Section 5: Wash -->
      <div class="dash-section mb-4">
        <div class="section-header" @click="toggle('wash')">
          <div class="d-flex align-items-center">
            <span class="section-icon" style="background:#7b1fa2"><i class="las la-tint"></i></span>
            <span class="section-title">Wash</span>
          </div>
          <i :class="['las', open.wash ? 'la-angle-up' : 'la-angle-down', 'toggle-icon']"></i>
        </div>
        <div v-show="open.wash" class="section-body">

          <!-- Wash summary cards -->
          <div class="row mb-3">
            <div class="col-md-4">
              <div class="summary-card" style="border-left:4px solid #7b1fa2">
                <div class="label">Total Send</div>
                <div class="value" style="color:#7b1fa2">{{ data.wash.total_send }}</div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="summary-card" style="border-left:4px solid #00897b">
                <div class="label">Total Received</div>
                <div class="value" style="color:#00897b">{{ data.wash.total_recv }}</div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="summary-card" style="border-left:4px solid #e53935">
                <div class="label">Balance (Not Received)</div>
                <div class="value" style="color:#e53935">{{ data.wash.balance }}</div>
              </div>
            </div>
          </div>

          <!-- Wash detail table -->
          <h6 class="text-muted mb-2" style="font-size:13px;font-weight:600">SEND / RECEIVE DETAIL</h6>
          <div v-if="data.wash.details.length === 0" class="empty-msg">No wash records for this period.</div>
          <table v-else class="dash-table mb-4">
            <thead>
              <tr>
                <th>#</th>
                <th>Req No</th>
                <th>Buyer</th>
                <th>Style</th>
                <th>Brand</th>
                <th>Send Qty</th>
                <th>Recv Qty</th>
                <th>Balance</th>
                <th>Send Date</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(r, i) in data.wash.details" :key="i">
                <td>{{ i + 1 }}</td>
                <td>{{ r.req_no }}</td>
                <td>{{ r.buyer }}</td>
                <td>{{ r.style }}</td>
                <td>{{ r.brand || '—' }}</td>
                <td>{{ r.send_qty }}</td>
                <td>{{ r.receive_qty }}</td>
                <td :class="r.send_qty - r.receive_qty > 0 ? 'text-danger font-weight-bold' : 'text-success'">
                  {{ r.send_qty - r.receive_qty }}
                </td>
                <td>{{ r.send_date }}</td>
              </tr>
            </tbody>
          </table>

          <!-- Wash pending > 3 days -->
          <h6 class="text-danger mb-2" style="font-size:13px;font-weight:600">
            <i class="las la-exclamation-circle"></i> NOT RECEIVED AFTER 3 DAYS
            <span class="badge badge-danger ml-1">{{ data.wash.pending.length }}</span>
          </h6>
          <div v-if="data.wash.pending.length === 0" class="empty-msg text-success">
            All washes received within 3 days.
          </div>
          <table v-else class="dash-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Req No</th>
                <th>Buyer</th>
                <th>Style</th>
                <th>Brand</th>
                <th>Send Qty</th>
                <th>Send Date</th>
                <th>Days Pending</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(r, i) in data.wash.pending" :key="i" class="bg-danger-light">
                <td>{{ i + 1 }}</td>
                <td>{{ r.req_no }}</td>
                <td>{{ r.buyer }}</td>
                <td>{{ r.style }}</td>
                <td>{{ r.brand || '—' }}</td>
                <td>{{ r.send_qty }}</td>
                <td>{{ r.send_date }}</td>
                <td><span class="badge badge-danger">{{ r.days_pending }} days</span></td>
              </tr>
            </tbody>
          </table>

        </div>
      </div>

    </template>
  </div>
</template>

<script>
export default {
  name: 'SampleNewDashboard',
  data() {
    const now = new Date();
    return {
      filter: {
        month: now.getMonth() + 1,
        year:  now.getFullYear(),
      },
      loading: false,
      data: null,
      open: { pcd: true, sub: true, rej: true, wash: true },
      months: [
        { value: 1,  label: 'January'   }, { value: 2,  label: 'February'  },
        { value: 3,  label: 'March'     }, { value: 4,  label: 'April'     },
        { value: 5,  label: 'May'       }, { value: 6,  label: 'June'      },
        { value: 7,  label: 'July'      }, { value: 8,  label: 'August'    },
        { value: 9,  label: 'September' }, { value: 10, label: 'October'   },
        { value: 11, label: 'November'  }, { value: 12, label: 'December'  },
      ],
    };
  },
  computed: {
    years() {
      const y = new Date().getFullYear();
      return Array.from({ length: 5 }, (_, i) => y - i);
    },
    monthLabel() {
      const m = this.months.find(m => m.value === this.filter.month);
      return m ? m.label : '';
    },
  },
  mounted() {
    this.load();
  },
  methods: {
    async load() {
      this.loading = true;
      try {
        const res = await axios.get('/merch/sample/new-dashboard-data', { params: this.filter });
        this.data = res.data;
      } catch (e) {
        console.error(e);
      } finally {
        this.loading = false;
      }
    },
    toggle(key) {
      this.open[key] = !this.open[key];
    },
    sumField(arr, field) {
      return arr.reduce((s, r) => s + (parseFloat(r[field]) || 0), 0);
    },
  },
};
</script>

<style scoped>
.sample-new-dashboard { font-family: inherit; }

.filter-card { border: none; box-shadow: 0 1px 6px rgba(0,0,0,.08); border-radius: 8px; }

.summary-card {
  background: #fff;
  border-radius: 8px;
  padding: 18px 20px;
  box-shadow: 0 1px 6px rgba(0,0,0,.08);
}
.summary-card .label { font-size: 12px; font-weight: 600; text-transform: uppercase; color: #888; }
.summary-card .value { font-size: 32px; font-weight: 700; margin-top: 4px; }

.dash-section {
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 1px 6px rgba(0,0,0,.08);
  overflow: hidden;
}
.section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 14px 20px;
  cursor: pointer;
  user-select: none;
  background: #fafafa;
  border-bottom: 1px solid #f0f0f0;
}
.section-header:hover { background: #f5f5f5; }
.section-icon {
  width: 30px; height: 30px; border-radius: 6px;
  display: inline-flex; align-items: center; justify-content: center;
  color: #fff; font-size: 16px; margin-right: 10px; flex-shrink: 0;
}
.section-title { font-weight: 600; font-size: 15px; }
.toggle-icon { font-size: 16px; color: #aaa; }

.section-body { padding: 16px 20px; overflow-x: auto; }

.dash-table {
  width: 100%; border-collapse: collapse; font-size: 13px;
}
.dash-table th {
  background: #f5f5f5; padding: 8px 10px;
  text-align: left; font-weight: 600; color: #555;
  border-bottom: 2px solid #e0e0e0; white-space: nowrap;
}
.dash-table td {
  padding: 7px 10px; border-bottom: 1px solid #f0f0f0; vertical-align: middle;
}
.dash-table tbody tr:hover { background: #f9f9f9; }
.dash-table tfoot td { background: #f5f5f5; border-top: 2px solid #e0e0e0; }

.stage-badge {
  background: #e3f2fd; color: #1e88e5;
  padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600;
}
.bg-danger-light { background: #fff5f5 !important; }
.empty-msg { padding: 20px 0; color: #aaa; font-style: italic; font-size: 13px; }
</style>

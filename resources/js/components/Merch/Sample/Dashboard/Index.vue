<template>
  <div class="gpd">


    <!-- ── Header ── -->
    <div class="gpd-header">
      <div class="gpd-title">
        <i class="las la-tachometer-alt"></i>
        Sample Dashboard
      </div>
      <div class="gpd-controls">
        <div class="gpd-select-wrap">
          <label>Month</label>
          <select v-model="filter.month" class="gpd-select picker-false">
            <option v-for="m in months" :key="m.v" :value="m.v">{{ m.l }}</option>
          </select>
        </div>
        <div class="gpd-select-wrap">
          <label>Year</label>
          <select v-model="filter.year" class="gpd-select picker-false">
            <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
          </select>
        </div>
        <div class="gpd-select-wrap">
          <label>Unit</label>
          <select v-model="filter.unit" class="gpd-select picker-false">
            <option value="">All Units</option>
            <option v-for="u in units" :key="u.id" :value="u.id">{{ u.name }}</option>
          </select>
        </div>
        <div class="gpd-select-wrap">
          <label>Buyer</label>
          <select v-model="filter.buyer" class="gpd-select picker-false">
            <option value="">All Buyers</option>
            <option v-for="b in buyers" :key="b.id" :value="b.id">{{ b.name }}</option>
          </select>
        </div>
        <button class="gpd-apply-btn" @click="fetchAll" :disabled="anyLoading" title="Refresh">
          <i :class="anyLoading ? 'las la-spinner la-spin' : 'las la-sync'"></i>
        </button>
      </div>
    </div>

    <!-- ── Tab Nav ── -->
    <div class="gpd-tabs">
      <a v-for="t in tabs" :key="t.id" class="gpd-tab"
         :class="{ active: activeTab === t.id }"
         @click="scrollTo(t.id)">
        {{ t.label }}
      </a>
    </div>

    <!-- ── Section: Overview (Summary Cards) ── -->
    <div id="sec-overview" class="gpd-section">
      <div class="gpd-cards-row">

        <!-- Total Orders -->
        <div class="gpd-card metric-card mc-blue">
          <div v-if="loading.summary" class="skel-block"></div>
          <template v-else>
            <div class="mc-label">Total Orders</div>
            <div class="mc-value">{{ summary.total_orders || 0 }}</div>
            <div class="mc-badges">
              <span class="badge-pill pill-blue">
                {{ filter.month === now.month && filter.year === now.year ? 'This month' : monthLabel }}
              </span>
            </div>
          </template>
        </div>

        <!-- Submission -->
        <div class="gpd-card metric-card mc-teal">
          <div v-if="loading.summary" class="skel-block"></div>
          <template v-else>
            <div class="mc-label">Submission</div>
            <div class="mc-dual-val">
              <div class="mc-dual-item">
                <span class="mc-dual-sub">This Mth</span>
                <span class="mc-dual-num text-success-dark">{{ bbTotals.present_month_sub || 0 }}</span>
              </div>
              <span class="mc-dual-sep">|</span>
              <div class="mc-dual-item">
                <span class="mc-dual-sub">Total Sub</span>
                <span class="mc-dual-num text-success-dark">{{ summary.total_submissions || 0 }}</span>
              </div>
            </div>
            <div class="mc-badges">
              <span class="badge-pill pill-green" v-if="summary.total_orders">
                {{ submissionRate }}% rate
              </span>
            </div>
          </template>
        </div>

        <!-- Balance -->
        <div class="gpd-card metric-card mc-amber">
          <div v-if="loading.summary" class="skel-block"></div>
          <template v-else>
            <div class="mc-label">Balance</div>
            <div class="mc-value" :class="summary.balance > 0 ? 'text-danger-dark' : 'text-success-dark'">
              {{ summary.balance || 0 }}
            </div>
            <div class="mc-badges">
              <span class="badge-pill" :class="summary.balance > 0 ? 'pill-amber' : 'pill-green'">
                {{ summary.balance > 0 ? 'Pending' : 'All submitted' }}
              </span>
            </div>
          </template>
        </div>

        <!-- PCD Failed -->
        <div class="gpd-card metric-card mc-red" style="cursor:pointer" @click="pcdModal.show=true">
          <div v-if="loading.summary" class="skel-block"></div>
          <template v-else>
            <div class="mc-label">PCD Failed No of SRF</div>
            <div class="mc-value" :class="summary.pcd_fail_count > 0 ? 'text-danger-dark' : ''">
              {{ summary.pcd_fail_count || 0 }}
            </div>
            <div class="mc-badges">
              <span class="badge-pill pill-red" v-if="summary.pcd_fail_count > 0">
                {{ pcdRate }}% fail rate
              </span>
              <span class="badge-pill pill-green" v-else>On track</span>
            </div>
          </template>
        </div>

        <!-- Rejection -->
        <div class="gpd-card metric-card mc-rose" style="cursor:pointer" @click="rejModal.show=true">
          <div v-if="loading.summary" class="skel-block"></div>
          <template v-else>
            <div class="mc-label">Rejection</div>
            <div class="mc-value" :class="summary.rejection_count > 0 ? 'text-danger-dark' : ''">
              {{ summary.rejection_count || 0 }}
            </div>
            <div class="mc-badges">
              <span class="badge-pill pill-red" v-if="summary.rejection_count > 0">
                {{ rejectionRate }}% rejection
              </span>
              <span class="badge-pill pill-green" v-else>No rejection</span>
            </div>
          </template>
        </div>

        <!-- Wash Pending -->
        <div class="gpd-card metric-card mc-purple">
          <div v-if="loading.summary" class="skel-block"></div>
          <template v-else>
            <div class="mc-label">Wash Pending</div>
            <div class="mc-value" :class="summary.wash_pending > 0 ? 'text-warning-dark' : ''">
              {{ washTracking.summary ? washTracking.summary.balance : 0 }}
            </div>
            <div class="mc-badges">
              <span class="badge-pill pill-amber" v-if="summary.wash_pending > 0">Awaiting</span>
              <span class="badge-pill pill-green" v-else>All received</span>
            </div>
          </template>
        </div>

      </div>
    </div>

    <!-- ── Section: Order vs Submission Bar Chart ── -->

    <div id="sec-pcd" class="gpd-section">
          <div class="gpd-card">
            <div class="gpd-card-header">
              <span class="gpd-card-title">Buyer wise Order vs Submission — {{ monthLabel }} {{ filter.year }}</span>
              <div class="d-flex align-items-center gap-2">
                <button v-if="buyerBrand.length" class="gpd-export-btn" @click="exportExcel(buyerBrand,'buyer_brand_summary')">
                  <i class="las la-file-excel"></i>
                </button>
                <a class="gpd-view-detail" @click="showBBDetail = !showBBDetail">
                  Detail <i :class="showBBDetail ? 'las la-angle-up' : 'las la-angle-down'"></i>
                </a>
              </div>
            </div>
            <div class="gpd-card-body">
              <div v-if="loading.buyerBrand">
                <div v-for="i in 5" :key="i" class="row-skel mb-1"></div>
              </div>
              <div v-else-if="!buyerBrand.length" class="gpd-empty">No data for {{ monthLabel }} {{ filter.year }}.</div>
              <template v-else>
                <table class="gpd-table table-bordered">
                  <thead>
                    <tr>
                      <th rowspan="2">Buyer</th>
                      <th rowspan="2">Brand</th>
                      <th colspan="3" class="text-center">This Month</th>
                      <th rowspan="2">Sub-Prev-mnth</th>
                      <th rowspan="2">T.Submission</th>
                      <th rowspan="2">T.Balance Yet Today</th>
                    </tr>
                    <tr>
                      <th>Required</th>
                      <th>Sububmission</th>
                      <th>Balance</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(r,i) in (showBBDetail ? buyerBrand : buyerBrand.slice(0,8))" :key="i"
                        :class="r.balance > 0 ? 'row-pending' : ''">
                      <td class="font-weight-bold">{{ r.buyer }}</td>
                      <td>{{ r.brand }}</td>
                      <td>{{ r.required_qty }}</td>
                      <td>{{ r.present_month_sub }}</td>
                      <td class="text-success font-weight-bold">{{ r.this_month_balance }}</td>
                      <td>{{ r.prev_month_sub }}</td>
                      <td>
                        <span v-if="r.total_submission > 0"
                              class="bal-link text-success font-weight-bold"
                              @click="openSubModal(r)">
                          {{ r.total_submission }}
                        </span>
                        <span v-else>0</span>
                      </td>
                      <td>
                        <span v-if="r.allbalance > 0"
                              class="bal-link text-danger font-weight-bold"
                              @click="openBalanceModal(r)">
                          {{ r.allbalance }}
                        </span>
                        <span v-else class="text-success">{{ r.allbalance }}</span>
                      </td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr v-if="buyerBrand.length > 8 && !showBBDetail">
                      <td colspan="8" class="text-center">
                        <a @click="showBBDetail=true" class="gpd-more">+ {{ buyerBrand.length - 8 }} more rows</a>
                      </td>
                    </tr>
                    <tr>
                      <td colspan="2" class="text-right font-weight-bold">Total</td>
                      <td class="font-weight-bold">{{ bbTotals.required_qty }}</td>
                      <td class="font-weight-bold text-success">{{ bbTotals.present_month_sub }}</td>
                      <td class="font-weight-bold" :class="bbTotals.this_month_balance > 0 ? 'text-danger' : 'text-success'">{{ bbTotals.this_month_balance }}</td>
                      <td class="font-weight-bold">{{ bbTotals.prev_month_sub }}</td>
                      <td>
                        <span v-if="bbTotals.total_submission > 0"
                              class="bal-link font-weight-bold text-success"
                              @click="openSubModal(null)">
                          {{ bbTotals.total_submission }}
                        </span>
                        <span v-else class="font-weight-bold text-success">0</span>
                      </td>
                      <td>
                        <span v-if="bbTotals.allbalance > 0"
                              class="bal-link font-weight-bold text-danger"
                              @click="openBalanceModal(null)">
                          {{ bbTotals.allbalance }}
                        </span>
                        <span v-else class="font-weight-bold text-success">{{ bbTotals.allbalance }}</span>
                      </td>
                    </tr>
                  </tfoot>
                </table>
              </template>
            </div>
          </div>
    </div>
    <div id="sec-production" class="gpd-section">
      <div class="gpd-card">
            <div class="gpd-card-header">
              <span class="gpd-card-title">Production &amp; Efficiency — {{ monthLabel }} {{ filter.year }}</span>
              <div class="d-flex align-items-center gap-2">
                <button v-if="prodRows.length" class="gpd-export-btn" @click="exportExcel(prodRows,'production_efficiency')">
                  <i class="las la-file-excel"></i>
                </button>
                <a class="gpd-view-detail" @click="showProdDetail = !showProdDetail">
                  Detail <i :class="showProdDetail ? 'las la-angle-up' : 'las la-angle-down'"></i>
                </a>
              </div>
            </div>
            <div class="gpd-card-body">
              <!-- Summary mini-stats -->
              <div v-if="!loading.production && production.summary" class="prod-stats-row mb-3">
                <div class="prod-stat">
                  <span class="ps-label">Planned</span>
                  <span class="ps-val" style="color:#3b82f6">{{ production.summary.totalTarget }}</span>
                </div>
                <div class="prod-stat">
                  <span class="ps-label">Completed</span>
                  <span class="ps-val" style="color:#22c55e">{{ production.summary.total_production }}</span>
                </div>
                <div class="prod-stat">
                  <span class="ps-label">Balance</span>
                  <span class="ps-val" style="color:#dc2626">{{ production.summary.balance }}</span>
                </div>
                <div class="prod-stat">
                  <span class="ps-label">Efficiency</span>
                  <span class="ps-val" :style="production.summary.efficiency >= 90 ? 'color:#22c55e' : production.summary.efficiency >= 70 ? 'color:#d97706' : 'color:#dc2626'">
                    {{ production.summary.efficiency }}%
                  </span>
                </div>
              </div>

              <div v-if="loading.production">
                <div v-for="i in 4" :key="i" class="row-skel mb-1"></div>
              </div>
              <div v-else-if="!prodRows.length" class="gpd-empty">No sewing completed records for this period.</div>
              <template v-else>
                <table class="gpd-table prod-table">
                  <thead>
                    <tr>
                      <th>Date</th>
                      <th>Required Qty</th>
                      <th>Target</th>
                      <th>Achievement (w/Lag Panel)</th>
                      <th>Achievement</th>
                      <th>AVG SMV</th>
                      <th>MP</th>
                      <th>Output/Person</th>
                      <th>WH</th>
                      <th>Effi(%)</th>
                      <th>Remarks</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(r,i) in (showProdDetail ? prodRows : prodRows.slice(0,5))" :key="i"
                        :class="r.efficiency < 70 ? 'row-overdue' : ''">
                      <td class="font-weight-bold">{{ formatDate(r.date) }}</td>
                      <td>{{ r.required_qty }}</td>
                      <td>{{ r.target }}</td>
                      <td>{{ r.total_achievement }}</td>
                      <td class="text-success font-weight-bold">{{ r.sewing_completed }}</td>
                      <td class="text-muted">{{ r.avg_smv || '—' }}</td>
                      <td>{{ r.mp || 0 }}</td>
                      <td>{{ r.output_person || 0 }}</td>
                      <td>{{ r.wh || 0 }}</td>
                      <td>
                        <span class="badge-pill" :class="r.efficiency >= 90 ? 'pill-green' : r.efficiency >= 70 ? 'pill-amber' : 'pill-red'">
                          {{ r.efficiency }}%
                        </span>
                      </td>
                      <td class="text-muted bm-remarks">{{ r.remarks || '—' }}</td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr v-if="prodRows.length > 5 && !showProdDetail">
                      <td colspan="11" class="text-center">
                        <a @click="showProdDetail=true" class="gpd-more">+ {{ prodRows.length - 5 }} more rows</a>
                      </td>
                    </tr>
                    <tr>
                      <td class="font-weight-bold">Total</td>
                      <td class="font-weight-bold">{{ production.summary ? production.summary.total_required : 0 }}</td>
                      <td class="font-weight-bold">{{ production.summary ? production.summary.totalTarget : 0 }}</td>
                      <td class="font-weight-bold">{{ production.summary ? production.summary.total_achievement : 0 }}</td>
                      <td class="font-weight-bold text-success">{{ production.summary ? production.summary.total_production : 0 }}</td>
                      <td class="font-weight-bold">{{ production.summary ? production.summary.avg_smv : 0 }}</td>
                      <td class="font-weight-bold">{{ prodTotals.mp }}</td>
                      <td class="font-weight-bold">{{ prodTotals.output_person }}</td>
                      <td class="font-weight-bold">{{ prodTotals.wh }}</td>
                      <td class="font-weight-bold">{{ production.summary ? production.summary.efficiency : 0 }}%</td>
                      <td>—</td>
                    </tr>
                  </tfoot>
                </table>
              </template>
            </div>
          </div><!--production end -->
    </div> 

    <!-- ── Section: Wash Tracking ── -->
    <div id="sec-wash" class="gpd-section">
      <div class="gpd-card">
        <div class="gpd-card-header">
          <span class="gpd-card-title">
            <i class="las la-tint" style="color:#7b1fa2"></i> Wash Tracking
          </span>
          <div class="d-flex align-items-center gap-2">
            <button v-if="washRows.length" class="gpd-export-btn" @click="exportExcel(washRows,'wash_tracking')">
              <i class="las la-file-excel"></i>
            </button>
            <a class="gpd-view-detail" @click="showWashDetail = !showWashDetail">
              Detail <i :class="showWashDetail ? 'las la-angle-up' : 'las la-angle-down'"></i>
            </a>
          </div>
        </div>
        <div class="gpd-card-body">

          <!-- Wash mini stats -->
          <div v-if="!loading.wash && washTracking.summary" class="wash-stats-row mb-3">
            <div class="wash-stat">
              <span class="ws-label">Total Send</span>
              <span class="ws-val" style="color:#7b1fa2">{{ washTracking.summary.total_send }}</span>
            </div>
            <div class="wash-stat">
              <span class="ws-label">Partial Received</span>
              <span class="ws-val" style="color:#15803d">{{ washTracking.summary.total_receive }}</span>
            </div>
            <div class="wash-stat">
              <span class="ws-label">Balance</span>
              <span class="ws-val" style="color:#dc2626">{{ washTracking.summary.balance }}</span>
            </div>
            <div class="wash-stat">
              <span class="ws-label">Overdue (&gt;3d)</span>
              <span class="ws-val" style="color:#d97706">{{ washTracking.summary.overdue_count }}</span>
            </div>
          </div>

          <div v-if="loading.wash">
            <div v-for="i in 5" :key="i" class="row-skel mb-1"></div>
          </div>
          <div v-else-if="!washRows.length" class="gpd-empty">No wash records for this period.</div>
          <div v-else class="table-responsive">
            <table class="gpd-table">
              <thead>
                <tr>
                  <th>#</th><th>Req No</th><th>Buyer</th><th>Style</th><th>Brand</th>
                  <th>Send</th><th>Partial Rcv</th><th>Bal</th><th>Send Date</th><th>Days</th><th>Status</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(r,i) in (showWashDetail ? washRows : washRows.slice(0,5))" :key="i"
                    :class="r.status==='overdue'?'row-overdue':r.status==='pending'?'row-pending':''">
                  <td class="text-muted">{{ i+1 }}</td>
                  <td class="font-weight-bold">{{ r.requisition_no }}</td>
                  <td>{{ r.buyer }}</td>
                  <td>{{ r.style }}</td>
                  <td>{{ r.brand || '—' }}</td>
                  <td>{{ r.send_qty }}</td>
                  <td>{{ r.receive_qty }}</td>
                  <td :class="r.balance>0?'text-danger font-weight-bold':'text-success'">{{ r.balance }}</td>
                  <td class="text-muted">{{ r.send_date }}</td>
                  <td>
                    <span v-if="r.balance>0"
                          :class="r.days_pending>=3?'text-danger':'text-warning'">
                      {{ r.days_pending }}d
                    </span>
                    <span v-else class="text-muted">—</span>
                  </td>
                  <td>
                    <span :class="{
                      'status-pill status-overdue':  r.status==='overdue',
                      'status-pill status-pending':  r.status==='pending',
                      'status-pill status-complete': r.status==='complete',
                    }">{{ r.status }}</span>
                  </td>
                </tr>
              </tbody>
              <tfoot>
                <tr v-if="washRows.length > 5 && !showWashDetail">
                  <td colspan="11" class="text-center">
                    <a @click="showWashDetail=true" class="gpd-more">+ {{ washRows.length - 5 }} more rows</a>
                  </td>
                </tr>
                <tr>
                  <td colspan="5" class="font-weight-bold text-right">Total</td>
                  <td class="font-weight-bold" style="color:#7b1fa2">{{ washTracking.summary ? washTracking.summary.total_send : 0 }}</td>
                  <td class="font-weight-bold" style="color:#15803d">{{ washTracking.summary ? washTracking.summary.total_receive : 0 }}</td>
                  <td class="font-weight-bold" :class="(washTracking.summary && washTracking.summary.balance > 0) ? 'text-danger' : 'text-success'">{{ washTracking.summary ? washTracking.summary.balance : 0 }}</td>
                  <td colspan="3"></td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ── PCD Fail Modal ── -->
    <div v-if="pcdModal.show" class="bm-overlay" @click.self="pcdModal.show=false">
      <div class="bm-dialog">
        <div class="bm-header">
          <div>
            <div class="bm-title" style="color:#dc2626">PCD Failed Requisitions</div>
            <div class="bm-sub">
              All overdue PCD &nbsp;·&nbsp;
              <span class="text-danger font-weight-bold">{{ pcdFails.details.length }} requisitions</span>
            </div>
          </div>
          <button class="bm-close" @click="pcdModal.show=false">✕</button>
        </div>
        <div class="bm-body">
          <div v-if="loading.pcdFails" class="text-center py-4">
            <i class="las la-spinner la-spin" style="font-size:24px;color:#dc2626"></i>
          </div>
          <div v-else-if="!pcdFails.details.length" class="gpd-empty">No PCD failed requisitions.</div>
          <div v-else class="table-responsive">
            <table class="gpd-table bm-stage-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Req No</th>
                  <th>Buyer</th>
                  <th>Style</th>
                  <th>Qty</th>
                  <th>PCD Date</th>
                  <th>Sewing Start</th>
                  <th>Sewing Completed</th>
                  <th>Remarks</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(r,i) in pcdFails.details" :key="i" class="row-overdue">
                  <td class="text-muted">{{ i+1 }}</td>
                  <td class="font-weight-bold" style="color:#3b82f6">{{ r.req_no }}</td>
                  <td>{{ r.buyer }}</td>
                  <td>{{ r.style }}</td>
                  <td class="font-weight-bold">{{ r.quantity }}</td>
                  <td class="text-danger font-weight-bold">{{ r.pcd }}</td>
                  <td class="text-muted">{{ r.sewing_start_date || '—' }}</td>
                  <td class="text-muted">{{ r.sewing_completed_date || '—' }}</td>
                  <td class="text-muted bm-remarks">{{ r.remark || '—' }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Rejection Modal ── -->
    <div v-if="rejModal.show" class="bm-overlay" @click.self="rejModal.show=false">
      <div class="bm-dialog">
        <div class="bm-header">
          <div>
            <div class="bm-title" style="color:#dc2626">Rejection Details</div>
            <div class="bm-sub">
              {{ monthLabel }} {{ filter.year }} &nbsp;·&nbsp;
              <span class="text-danger font-weight-bold">{{ rejections.details.length }} requisitions</span>
            </div>
          </div>
          <button class="bm-close" @click="rejModal.show=false">✕</button>
        </div>
        <div class="bm-body">
          <div v-if="loading.rejections" class="text-center py-4">
            <i class="las la-spinner la-spin" style="font-size:24px;color:#dc2626"></i>
          </div>
          <div v-else-if="!rejections.details.length" class="gpd-empty">No rejection records for this period.</div>
          <div v-else class="table-responsive">
            <table class="gpd-table bm-stage-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Req No</th>
                  <th>Buyer</th>
                  <th>Style</th>
                  <th>Qty</th>
                  <th>Remarks</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(r,i) in rejections.details" :key="i" class="row-pending">
                  <td class="text-muted">{{ i+1 }}</td>
                  <td class="font-weight-bold" style="color:#3b82f6">{{ r.req_no }}</td>
                  <td>{{ r.buyer }}</td>
                  <td>{{ r.style }}</td>
                  <td class="text-danger font-weight-bold">{{ r.reject_qty }}</td>
                  <td class="text-muted bm-remarks">{{ r.stage || '—' }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ── Submission Detail Modal ── -->
    <div v-if="subModal.show" class="bm-overlay" @click.self="subModal.show=false">
      <div class="bm-dialog">
        <div class="bm-header">
          <div>
            <div class="bm-title">Submission Details — {{ subModal.buyer }}<span v-if="subModal.brand && subModal.brand !== '—'"> / {{ subModal.brand }}</span></div>
            <div class="bm-sub">{{ monthLabel }} {{ filter.year }} &nbsp;·&nbsp;
              <span class="text-success font-weight-bold">{{ subModal.rows.length }} requisitions submitted</span>
            </div>
          </div>
          <button class="bm-close" @click="subModal.show=false">✕</button>
        </div>
        <div class="bm-body">
          <div v-if="subModal.loading" class="text-center py-4">
            <i class="las la-spinner la-spin" style="font-size:24px;color:#3b82f6"></i>
          </div>
          <div v-else-if="!subModal.rows.length" class="gpd-empty">No submissions found.</div>
          <template v-else>
            <div class="sub-stats-row mb-3">
              <div class="prod-stat">
                <span class="ps-label">Requisitions</span>
                <span class="ps-val" style="color:#3b82f6">{{ subModal.rows.length }}</span>
              </div>
              <div class="prod-stat">
                <span class="ps-label">Total Qty</span>
                <span class="ps-val">{{ subTotals.quantity }}</span>
              </div>
              <div class="prod-stat">
                <span class="ps-label">Total Submitted</span>
                <span class="ps-val" style="color:#16a34a">{{ subTotals.submitted_qty }}</span>
              </div>
            </div>
            <div class="table-responsive">
              <table class="gpd-table bm-stage-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Req No</th>
                    <th>Required Date</th>
                    <th>Sub Date</th>
                    <th>Buyer</th>
                    <th>Style</th>
                    <th>Brand</th>
                    <th>Req Qty</th>
                    <th>Submitted Qty</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(r,i) in subModal.rows" :key="i">
                    <td class="text-muted">{{ i+1 }}</td>
                    <td class="font-weight-bold" style="color:#3b82f6">{{ r.req_no }}</td>
                    <td class="text-muted">{{ r.required_date }}</td>
                    <td class="text-muted">{{ r.submission_date }}</td>
                    <td>{{ r.buyer }}</td>
                    <td>{{ r.style }}</td>
                    <td>{{ r.brand }}</td>
                    <td class="font-weight-bold">{{ r.quantity }}</td>
                    <td class="text-success font-weight-bold">{{ r.submitted_qty }}</td>
                  </tr>
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="7" class="font-weight-bold text-right">Total</td>
                    <td class="font-weight-bold">{{ subTotals.quantity }}</td>
                    <td class="font-weight-bold text-success">{{ subTotals.submitted_qty }}</td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </template>
        </div>
      </div>
    </div>

    <!-- ── Balance Detail Modal ── -->
    <div v-if="balModal.show" class="bm-overlay" @click.self="balModal.show=false">
      <div class="bm-dialog">
        <div class="bm-header">
          <div>
            <div class="bm-title">Balance Details — {{ balModal.buyer }}<span v-if="balModal.brand && balModal.brand !== '—'"> / {{ balModal.brand }}</span></div>
            <div class="bm-sub">{{ monthLabel }} {{ filter.year }} &nbsp;·&nbsp;
              <span class="text-danger font-weight-bold">{{ balModal.rows.length }} requisitions pending</span>
            </div>
          </div>
          <button class="bm-close" @click="balModal.show=false">✕</button>
        </div>
        <div class="bm-body">
          <div v-if="balModal.loading" class="text-center py-4">
            <i class="las la-spinner la-spin" style="font-size:24px;color:#3b82f6"></i>
          </div>
          <div v-else-if="!balModal.rows.length" class="gpd-empty">No pending balance found.</div>
          <template v-else>
            <div class="bal-stats-row mb-3">
              <div class="prod-stat">
                <span class="ps-label">Total Qty</span>
                <span class="ps-val">{{ balTotals.quantity }}</span>
              </div>
              <div class="prod-stat">
                <span class="ps-label">Cutting</span>
                <span class="ps-val">{{ balTotals.cutting }}</span>
              </div>
              <div class="prod-stat">
                <span class="ps-label">Sewing</span>
                <span class="ps-val">{{ balTotals.sewing }}</span>
              </div>
              <div class="prod-stat">
                <span class="ps-label">Wash Send</span>
                <span class="ps-val">{{ balTotals.wash_send }}</span>
              </div>
              <div class="prod-stat">
                <span class="ps-label">Wash Recv</span>
                <span class="ps-val">{{ balTotals.wash_recv }}</span>
              </div>
              <div class="prod-stat">
                <span class="ps-label">Finishing</span>
                <span class="ps-val">{{ balTotals.finishing }}</span>
              </div>
              <div class="prod-stat">
                <span class="ps-label">Submitted</span>
                <span class="ps-val" style="color:#16a34a">{{ balTotals.submitted_qty }}</span>
              </div>
              <div class="prod-stat">
                <span class="ps-label">Balance</span>
                <span class="ps-val" style="color:#dc2626">{{ balTotals.balance }}</span>
              </div>
            </div>
            <div class="table-responsive">
              <table class="gpd-table bm-stage-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Req No</th>
                    <th>Required Date</th>
                    <th>Buyer</th>
                    <th>Style</th>
                    <th>Brand</th>
                    <th>Qty</th>
                    <th>Cutting</th>
                    <th>Sewing</th>
                    <th>Wash Send</th>
                    <th>Wash Recv</th>
                    <th>Finishing</th>
                    <th>Submission</th>
                    <th>Balance</th>
                    <th>Remarks</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(r,i) in balModal.rows" :key="i"
                      :class="r.balance === r.quantity ? 'row-overdue' : 'row-pending'">
                    <td class="text-muted">{{ i+1 }}</td>
                    <td class="font-weight-bold" style="color:#3b82f6">{{ r.req_no }}</td>
                    <td class="text-muted">{{ r.required_date }}</td>
                    <td>{{ r.buyer }}</td>
                    <td>{{ r.style }}</td>
                    <td>{{ r.brand }}</td>
                    <td class="font-weight-bold">{{ r.quantity }}</td>
                    <td>{{ r.cutting || 0 }}</td>
                    <td>{{ r.sewing || 0 }}</td>
                    <td>{{ r.wash_send || 0 }}</td>
                    <td>{{ r.wash_recv || 0 }}</td>
                    <td>{{ r.finishing || 0 }}</td>
                    <td class="text-success font-weight-bold">{{ r.submitted_qty }}</td>
                    <td class="text-danger font-weight-bold">{{ r.balance }}</td>
                    <td class="text-muted bm-remarks">{{ r.remarks || '—' }}</td>
                  </tr>
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="6" class="font-weight-bold text-right">Total</td>
                    <td class="font-weight-bold">{{ balTotals.quantity }}</td>
                    <td class="font-weight-bold">{{ balTotals.cutting }}</td>
                    <td class="font-weight-bold">{{ balTotals.sewing }}</td>
                    <td class="font-weight-bold">{{ balTotals.wash_send }}</td>
                    <td class="font-weight-bold">{{ balTotals.wash_recv }}</td>
                    <td class="font-weight-bold">{{ balTotals.finishing }}</td>
                    <td class="font-weight-bold text-success">{{ balTotals.submitted_qty }}</td>
                    <td class="font-weight-bold text-danger">{{ balTotals.balance }}</td>
                    <td></td>
                  </tr>
                </tfoot>
              </table>
            </div>
          </template>
        </div>
      </div>
    </div>

  </div>
</template>

<script>
import * as XLSX from 'xlsx';

const BASE = '/merch/sample-dashboard';
const NOW  = new Date();
const MONTHS = [
  {v:1,l:'January'},{v:2,l:'February'},{v:3,l:'March'},{v:4,l:'April'},
  {v:5,l:'May'},{v:6,l:'June'},{v:7,l:'July'},{v:8,l:'August'},
  {v:9,l:'September'},{v:10,l:'October'},{v:11,l:'November'},{v:12,l:'December'},
];

export default {
  name: 'SampleDashboard',
  data() {
    return {
      filter: { month: NOW.getMonth() + 1, year: NOW.getFullYear(), unit: '', buyer: '' },
      buyers: [],
      units: [],
      summary: {},
      buyerBrand: [],
      prevRequired: { prev_month: '', summary: null, details: [] },
      pcdFails:     { summary: null, details: [] },
      submissions:  { summary: null, details: [] },
      rejections:   { summary: null, details: [] },
      washTracking: { summary: null, details: [] },
      production:   { summary: null, details: [] },
      loading: { summary:false, buyerBrand:false, prevRequired:false, pcdFails:false, submissions:false, rejections:false, wash:false, production:false },
      balModal: { show: false, loading: false, buyer: '', brand: '', rows: [] },
      subModal: { show: false, loading: false, buyer: '', brand: '', rows: [] },
      pcdModal: { show: false },
      rejModal: { show: false },
      showBBDetail:    false,
      showPrevReqDetail: false,
      showPcdDetail:   false,
      showRejDetail:   false,
      showSubDetail:   false,
      showWashDetail:  false,
      showProdDetail:  false,
      activeTab: 'overview',
      months: MONTHS,
      now: { month: NOW.getMonth()+1, year: NOW.getFullYear() },
      tabs: [
        { id:'overview',    label:'Overview' },
        { id:'chart',       label:'Order vs Submission' },
        { id:'production',  label:'Production & Efficiency' },
        { id:'submission',  label:'Submission Detail' },
        { id:'wash',        label:'Wash Tracking' },
      ],
    };
  },
  computed: {
    anyLoading() { return Object.values(this.loading).some(Boolean); },
    years()       { return Array.from({length:5},(_,i)=>NOW.getFullYear()-i); },
    monthLabel()  { return (MONTHS.find(m=>m.v===this.filter.month)||{}).l||''; },
    submissionRate() {
      if (!this.summary.total_orders) return 0;
      return (this.bbTotals.present_month_sub / this.summary.total_orders * 100).toFixed(1);
    },
    pcdRate() {
      if (!this.summary.total_orders) return 0;
      return (this.summary.pcd_fail_count / this.summary.total_orders * 100).toFixed(1);
    },
    rejectionRate() {
      if (!this.summary.total_orders) return 0;
      return (this.summary.rejection_count / this.summary.total_orders * 100).toFixed(1);
    },
    pcdRows()  { return this.pcdFails.details    || []; },
    subRows()  { return this.submissions.details  || []; },
    rejRows()  { return this.rejections.details   || []; },
    washRows() { return this.washTracking.details || []; },
    prodRows() { return this.production.details   || []; },
    bbTotals() {
      const fields = ['required_qty','present_month_sub','this_month_balance','prev_month_sub','total_submission','allbalance'];
      const t = {};
      fields.forEach(f => { t[f] = (this.buyerBrand || []).reduce((s, r) => s + (r[f] || 0), 0); });
      return t;
    },
    balTotals() {
      const rows = this.balModal.rows || [];
      return {
        quantity:      rows.reduce((s,r) => s + r.quantity,      0),
        cutting:       rows.reduce((s,r) => s + r.cutting,       0),
        sewing:        rows.reduce((s,r) => s + r.sewing,        0),
        wash_send:     rows.reduce((s,r) => s + r.wash_send,     0),
        wash_recv:     rows.reduce((s,r) => s + r.wash_recv,     0),
        finishing:     rows.reduce((s,r) => s + r.finishing,     0),
        submitted_qty: rows.reduce((s,r) => s + r.submitted_qty, 0),
        balance:       rows.reduce((s,r) => s + r.balance,       0),
      };
    },
    subTotals() {
      const rows = this.subModal.rows || [];
      return {
        quantity:      rows.reduce((s,r) => s + r.quantity,      0),
        submitted_qty: rows.reduce((s,r) => s + r.submitted_qty, 0),
      };
    },
    prodTotals() {
      const rows = this.prodRows || [];
      const avg = (key) => rows.length ? (rows.reduce((s, r) => s + (parseFloat(r[key]) || 0), 0) / rows.length).toFixed(2) : '0.00';
      return {
        avg_smv: avg('avg_smv'),
        mp: avg('mp'),
        output_person: avg('output_person'),
        wh: avg('wh'),
      };
    },
  },
  watch: {
    filter: {
      handler() { this.fetchAll(); },
      deep: true,
    },
  },
  mounted() {
    this.loadBuyers();
    this.loadUnits();
    this.fetchAll();
  },
  methods: {
    scrollTo(id) {
      this.activeTab = id;
      const el = document.getElementById(`sec-${id}`);
      if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    },
    async loadBuyers() {
      try { const {data} = await axios.get(`${BASE}/buyers`); this.buyers = data; }
      catch(e) { console.error(e); }
    },
    async loadUnits() {
      try { const {data} = await axios.get(`${BASE}/units`); this.units = data; }
      catch(e) { console.error(e); }
    },
    async fetchAll() {
      this.showSubDetail = false;
      this.showWashDetail = false;
      const p = this.filter;
      await Promise.all([
        this.fetch('summary',     `${BASE}/summary`,          p),
        this.fetch('buyerBrand',    `${BASE}/buyer-brand`,      p),
        this.fetch('prevRequired',  `${BASE}/prev-required`,   p),
        this.fetch('pcdFails',    `${BASE}/pcd-fails`,         p),
        this.fetch('submissions', `${BASE}/submissions`,       p),
        this.fetch('rejections',  `${BASE}/rejections`,        p),
        this.fetch('wash',        `${BASE}/wash-tracking`,     p),
        this.fetch('production',  `${BASE}/production`,        p),
      ]);
    },
    async fetch(key, url, params) {
      this.loading[key] = true;
      try {
        const {data} = await axios.get(url, {params});
        if      (key==='summary')     this.summary      = data;
        else if (key==='buyerBrand')    this.buyerBrand   = data;
        else if (key==='prevRequired')  this.prevRequired = data;
        else if (key==='pcdFails')    this.pcdFails     = data;
        else if (key==='submissions') this.submissions  = data;
        else if (key==='rejections')  this.rejections   = data;
        else if (key==='wash')        this.washTracking = data;
        else if (key==='production')  this.production   = data;
      } catch(e) { console.error(`[Dashboard] ${key}`, e); }
      finally    { this.loading[key] = false; }
    },
    async openSubModal(row) {
      this.subModal = { show: true, loading: true, buyer: row ? row.buyer : 'All', brand: row ? row.brand : '', rows: [] };
      try {
        const { data } = await axios.get(`${BASE}/submission-details`, {
          params: {
            month:    this.filter.month,
            year:     this.filter.year,
            unit:     this.filter.unit || null,
            buyer_id: row ? (row.buyer_id || null) : null,
            brand_id: row ? (row.brand_id || null) : null,
          },
        });
        this.subModal.rows = data;
      } catch(e) { console.error('[SubModal]', e); }
      finally    { this.subModal.loading = false; }
    },
    async openBalanceModal(row) {
      this.balModal = { show: true, loading: true, buyer: row ? row.buyer : 'All', brand: row ? row.brand : '', rows: [] };
      try {
        const { data } = await axios.get(`${BASE}/balance-details`, {
          params: {
            month:    this.filter.month,
            year:     this.filter.year,
            unit:     this.filter.unit || null,
            buyer_id: row ? (row.buyer_id || null) : null,
            brand_id: row ? (row.brand_id || null) : null,
          },
        });
        this.balModal.rows = data;
      } catch(e) { console.error('[BalanceModal]', e); }
      finally    { this.balModal.loading = false; }
    },
    isOutOfMonth(dateStr) {
      if (!dateStr) return false;
      const d = new Date(dateStr);
      return d.getFullYear() !== this.filter.year || (d.getMonth() + 1) !== this.filter.month;
    },
    formatDate(d) {
      if (!d) return '—';
      const dt = new Date(d);
      return dt.getDate().toString().padStart(2,'0') + '-' +
        ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'][dt.getMonth()];
    },
    exportExcel(rows, name) {
      const ws = XLSX.utils.json_to_sheet(rows);
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, name);
      XLSX.writeFile(wb, `${name}.xlsx`);
    },
  },
};
</script>

<style scoped>
/* ── Root ── */
.gpd { background:#f7f7f4; min-height:100vh; padding:0 0 40px; font-family:inherit; position:relative; }

/* ── Header ── */
.gpd-header {
  display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;
  background:linear-gradient(135deg,#1e40af 0%,#2563eb 50%,#0ea5e9 100%);
  padding:14px 24px; border-bottom:none;
  position:sticky; top:0; z-index:100;
  box-shadow:0 4px 16px rgba(37,99,235,.35);
}
.gpd-title { font-size:18px; font-weight:700; color:#fff; white-space:nowrap; letter-spacing:.3px; }
.gpd-title i { color:rgba(255,255,255,.85); margin-right:8px; font-size:20px; }
.gpd-controls { display:flex; align-items:flex-end; gap:10px; flex-wrap:wrap; }
.gpd-select-wrap { display:flex; flex-direction:column; }
.gpd-select-wrap label { font-size:10px; font-weight:700; text-transform:uppercase; color:rgba(255,255,255,.75); margin-bottom:3px; letter-spacing:.5px; }
.gpd-select {
  border:1.5px solid rgba(255,255,255,.5); border-radius:8px; padding:6px 28px 6px 10px;
  font-size:13px; font-weight:600; background:rgba(255,255,255,.25); color:#fff;
  cursor:pointer; outline:none; appearance:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23fff'/%3E%3C/svg%3E");
  background-repeat:no-repeat; background-position:right 8px center;
  text-shadow:0 1px 2px rgba(0,0,0,.2);
}
.gpd-select option { background:#1e40af; color:#fff; }
.gpd-select:focus { border-color:#fff; background:rgba(255,255,255,.35); }
.gpd-apply-btn {
  background:#fff; color:#2563eb; border:none;
  border-radius:8px; padding:7px 14px; font-size:15px; font-weight:700; cursor:pointer;
  box-shadow:0 2px 8px rgba(0,0,0,.15); transition:background .2s, transform .1s;
}
.gpd-apply-btn:hover { background:#e8f0fe; transform:scale(1.05); }
.gpd-apply-btn:disabled { opacity:.5; cursor:not-allowed; }

/* ── Tabs ── */
.gpd-tabs {
  display:flex; gap:4px; padding:10px 20px 0;
  background:#fff; border-bottom:1px solid #e8e8e4; overflow-x:auto;
}
.gpd-tab {
  padding:8px 14px; font-size:13px; font-weight:500; color:#666; cursor:pointer;
  border-radius:6px 6px 0 0; border:1px solid transparent; border-bottom:none;
  white-space:nowrap; transition:all .15s;
}
.gpd-tab:hover  { color:#3b82f6; background:#f0f7ff; }
.gpd-tab.active { color:#3b82f6; background:#fff; border-color:#e8e8e4; font-weight:700; }

/* ── Sections ── */
.gpd-section { padding:16px 20px 0; }

/* ── Cards Row (summary) ── */
.gpd-cards-row { display:grid; grid-template-columns:repeat(6,1fr); gap:12px; }
@media(max-width:1100px){ .gpd-cards-row{ grid-template-columns:repeat(3,1fr); } }
@media(max-width:640px){ .gpd-cards-row{ grid-template-columns:repeat(2,1fr); } }
@media(max-width:360px){ .gpd-cards-row{ grid-template-columns:1fr; } }

/* ── Metric Card ── */
.gpd-card {
  background:#fff; border-radius:16px;
  box-shadow:0 2px 12px rgba(0,0,0,.07);
  border:none; transition:box-shadow .2s, transform .2s;
}
.gpd-card:hover { box-shadow:0 6px 24px rgba(0,0,0,.11); transform:translateY(-2px); }
.metric-card { padding:20px 20px 15px; border-left:4px solid transparent; border-radius:16px; }

/* Per-card accent colours */
.mc-blue   { background:linear-gradient(135deg,#eff6ff 0%,#dbeafe 100%); border-left-color:#3b82f6; }
.mc-teal   { background:linear-gradient(135deg,#f0fdf9 0%,#ccfbef 100%); border-left-color:#14b8a6; }
.mc-amber  { background:linear-gradient(135deg,#fffbeb 0%,#fef3c7 100%); border-left-color:#f59e0b; }
.mc-red    { background:linear-gradient(135deg,#fff1f2 0%,#ffe4e6 100%); border-left-color:#f43f5e; }
.mc-rose   { background:linear-gradient(135deg,#fef2f2 0%,#fde8e8 100%); border-left-color:#ef4444; }
.mc-purple { background:linear-gradient(135deg,#faf5ff 0%,#ede9fe 100%); border-left-color:#8b5cf6; }

.mc-blue   .mc-label { color:#1d4ed8; }
.mc-teal   .mc-label { color:#0f766e; }
.mc-amber  .mc-label { color:#b45309; }
.mc-red    .mc-label { color:#be123c; }
.mc-rose   .mc-label { color:#dc2626; }
.mc-purple .mc-label { color:#6d28d9; }

.mc-blue   .mc-value { color:#1e40af; }
.mc-teal   .mc-value { color:#0d9488; }
.mc-amber  .mc-value { color:#92400e; }
.mc-red    .mc-value { color:#9f1239; }
.mc-rose   .mc-value { color:#b91c1c; }
.mc-purple .mc-value { color:#5b21b6; }

.mc-top { display:flex; align-items:center; gap:14px; margin-bottom:12px; }
.mc-right { flex:1; min-width:0; }
.mc-label { font-size:11px; font-weight:700; text-transform:uppercase; margin-bottom:4px; letter-spacing:.5px; }
.mc-value { font-size:32px; font-weight:800; line-height:1; margin-bottom:8px; }
.mc-footer { font-size:12px; color:#aaa; border-top:1px solid rgba(0,0,0,.06); padding-top:8px; }
.mc-trend-green { color:#16a34a; font-weight:600; }
.mc-trend-red   { color:#dc2626; font-weight:600; }
.mc-trend-text  { color:#888; }

/* Icon boxes */
.mc-icon-box { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:22px; flex-shrink:0; }
.mc-icon-blue   { background:#e0e7ff; color:#4f46e5; }
.mc-icon-green  { background:#dcfce7; color:#16a34a; }
.mc-icon-amber  { background:#fef3c7; color:#d97706; }
.mc-icon-red    { background:#fee2e2; color:#dc2626; }
.mc-icon-orange { background:#ffedd5; color:#ea580c; }
.mc-icon-teal   { background:#ccfbf1; color:#0d9488; }

/* Card background tints */
.mc-blue   { background:linear-gradient(135deg,#f0f4ff 0%,#fff 60%); }
.mc-green  { background:linear-gradient(135deg,#f0fdf4 0%,#fff 60%); }
.mc-amber  { background:linear-gradient(135deg,#fffbeb 0%,#fff 60%); }
.mc-red    { background:linear-gradient(135deg,#fff5f5 0%,#fff 60%); }
.mc-orange { background:linear-gradient(135deg,#fff7ed 0%,#fff 60%); }
.mc-teal   { background:linear-gradient(135deg,#f0fdfa 0%,#fff 60%); }

.mc-dual-val { display:flex; align-items:center; gap:8px; }
.mc-dual-item { display:flex; flex-direction:column; }
.mc-dual-sub { font-size:9px; font-weight:700; text-transform:uppercase; color:#999; margin-bottom:1px; }
.mc-dual-num { font-size:22px; font-weight:800; line-height:1; color:inherit; }
.mc-dual-sep { color:#ddd; font-size:18px; font-weight:300; align-self:center; }
.mc-badges { display:flex; flex-wrap:wrap; gap:6px; align-items:center; }
.mc-sub-text { font-size:12px; color:#666; margin-right:4px; }
.badge-pill {
  display:inline-block; padding:3px 9px; border-radius:12px;
  font-size:11px; font-weight:600;
}
.pill-green  { background:#dcfce7; color:#15803d; }
.pill-amber  { background:#fef9c3; color:#b45309; }
.pill-red    { background:#fee2e2; color:#dc2626; }
.pill-blue   { background:#dbeafe; color:#1d4ed8; }
.text-success-dark { color:#15803d; }
.text-danger-dark  { color:#dc2626; }
.text-warning-dark { color:#b45309; }
.skel-block { height:60px; background:linear-gradient(90deg,#f0f0f0 25%,#e8e8e8 50%,#f0f0f0 75%); background-size:200%; animation:sh 1.4s infinite; border-radius:6px; }

/* ── Card shared ── */
.gpd-card-header {
  display:flex; align-items:center; justify-content:space-between;
  padding:12px 16px; border-bottom:1px solid #f0f0ec;
}
.gpd-card-title { font-size:14px; font-weight:700; color:#1a1a1a; }
.gpd-view-detail { font-size:12px; color:#3b82f6; cursor:pointer; font-weight:600; white-space:nowrap; }
.gpd-view-detail:hover { text-decoration:underline; }
.gpd-card-body { padding:14px 16px; }
.gpd-export-btn {
  background:#f0f9ff; border:1px solid #bae6fd; color:#0369a1;
  padding:4px 10px; border-radius:6px; font-size:12px; cursor:pointer;
}
.gap-2 { gap:8px; }

/* ── Bar Chart ── */
.bar-row { display:flex; align-items:center; gap:10px; margin-bottom:10px; }
.bar-month { width:28px; font-size:12px; font-weight:600; color:#555; flex-shrink:0; }
.bar-track { flex:1; background:#f0f0ec; border-radius:6px; height:18px; position:relative; overflow:visible; }
.bar-orders {
  position:absolute; left:0; top:0; height:100%; border-radius:6px;
  background:#93c5fd; transition:width .5s ease;
}
.bar-subs {
  position:absolute; left:0; top:3px; height:12px; border-radius:4px;
  background:#22c55e; transition:width .5s ease;
}
.bar-num { width:36px; text-align:right; font-size:13px; font-weight:700; color:#333; flex-shrink:0; }
.bar-skel { height:18px; background:linear-gradient(90deg,#f0f0f0 25%,#e8e8e8 50%,#f0f0f0 75%); background-size:200%; animation:sh 1.4s infinite; border-radius:6px; }
.bar-legend { font-size:11px; color:#888; display:flex; align-items:center; gap:4px; }
.legend-dot { width:10px; height:10px; border-radius:50%; display:inline-block; }

/* ── Two column layout ── */
.gpd-two-col { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
@media(max-width:768px){ .gpd-two-col{ grid-template-columns:1fr; } }

/* ── Tables ── */
.gpd-table { width:100%; border-collapse:collapse; font-size:13px; border:1px solid #dde3ec; border-radius:8px; overflow:hidden; }
.gpd-table th { padding:11px 13px; text-align:left; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.55px; color:#fff; background:#4087ee; border-right:1.5px solid rgba(255,255,255,.45); text-align:center; border-bottom:none; text-shadow:0 1px 2px rgba(0,0,0,.15); }
.gpd-table th:last-child { border-right:none; }
.gpd-table td { padding:9px 13px; border-bottom:1px solid #eef1f6; border-right:1px solid #eef1f6; vertical-align:middle; color:#374151; text-align:center; }
.gpd-table td:last-child { border-right:none; }
.gpd-table tbody tr:nth-child(even) { background:#f8fafd; }
.gpd-table tbody tr:last-child td { border-bottom:none; }
.gpd-table tbody tr:hover { background:#eff6ff; }
.gpd-table tfoot td { background:#f0f4ff; border-top:2px solid #bfdbfe; font-size:12px; font-weight:600; color:#1e40af; }

.row-skel { height:32px; background:linear-gradient(90deg,#f0f0f0 25%,#e8e8e8 50%,#f0f0f0 75%); background-size:200%; animation:sh 1.4s infinite; border-radius:4px; }
.gpd-empty { text-align:center; padding:24px; color:#aaa; font-style:italic; font-size:13px; }
.gpd-more { font-size:12px; color:#3b82f6; cursor:pointer; font-weight:600; }
.summary-row { font-size:12px; color:#666; }

/* ── PCD scroll ── */
.pcd-scroll-wrap {
  max-height: 320px;
  overflow-y: auto;
  overflow-x: auto;
}
.pcd-scroll-wrap::-webkit-scrollbar { width:5px; height:5px; }
.pcd-scroll-wrap::-webkit-scrollbar-track { background:#f7f7f4; }
.pcd-scroll-wrap::-webkit-scrollbar-thumb { background:#d0d0cc; border-radius:4px; }
.gpd-table-sticky thead th {
  position: sticky;
  top: 0;
  background: #fff;
  z-index: 2;
  box-shadow: 0 1px 0 #e8e8e4;
}
.gpd-row-count {
  font-size:11px; font-weight:600; background:#fee2e2;
  color:#dc2626; padding:2px 8px; border-radius:10px;
}
.p-0 { padding:0 !important; }
.p-3 { padding:14px 16px; }
.pt-2 { padding-top:8px !important; }

/* ── Status pills ── */
.status-fail    { color:#dc2626; font-weight:700; }
.status-partial { color:#d97706; font-weight:700; }
.status-pill { padding:2px 8px; border-radius:10px; font-size:11px; font-weight:600; }
.status-overdue  { background:#fee2e2; color:#dc2626; }
.status-pending  { background:#fef9c3; color:#b45309; }
.status-complete { background:#dcfce7; color:#15803d; }
.row-overdue { background:#fff5f5 !important; }
.row-pending { background:#fffdf0 !important; }
.row-out-of-month { background:#fff8e1 !important; border-left:3px solid #f59e0b; }

/* ── Wash stats ── */
.wash-stats-row { display:grid; grid-template-columns:repeat(4,1fr); gap:10px; }
@media(max-width:600px){ .wash-stats-row{ grid-template-columns:repeat(2,1fr); } }
.wash-stat { background:#f7f7f4; border-radius:8px; padding:10px 14px; }
.ws-label { display:block; font-size:10px; font-weight:700; text-transform:uppercase; color:#999; margin-bottom:4px; }
.ws-val { font-size:22px; font-weight:800; }

/* ── Production stats ── */
.prod-stats-row { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; }
@media(max-width:600px){ .prod-stats-row{ grid-template-columns:repeat(2,1fr); } }

/* ── Balance modal stats ── */
.bal-stats-row { display:grid; grid-template-columns:repeat(8,1fr); gap:8px; }
@media(max-width:900px){ .bal-stats-row{ grid-template-columns:repeat(4,1fr); } }
@media(max-width:500px){ .bal-stats-row{ grid-template-columns:repeat(2,1fr); } }

/* ── Submission modal stats ── */
.sub-stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:8px; }
.prod-stat { background:#f7f7f4; border-radius:8px; padding:8px 12px; }
.ps-label { display:block; font-size:10px; font-weight:700; text-transform:uppercase; color:#999; margin-bottom:2px; }
.ps-val   { font-size:20px; font-weight:800; }

/* ── Bar Chart Tooltip ── */
.bar-tooltip {
  position: absolute;
  z-index: 999;
  background: #1e293b;
  color: #f1f5f9;
  border-radius: 8px;
  padding: 10px 14px;
  pointer-events: none;
  box-shadow: 0 4px 16px rgba(0,0,0,.25);
  min-width: 160px;
  font-size: 12px;
}
.bt-month {
  font-size: 13px; font-weight: 700; color: #93c5fd;
  margin-bottom: 8px; border-bottom: 1px solid #334155; padding-bottom: 5px;
}
.bt-table { width: 100%; border-collapse: collapse; }
.bt-table td { padding: 3px 0; }
.bt-table td:first-child { color: #94a3b8; padding-right: 12px; }
.bt-val { font-weight: 700; text-align: right; }
.bt-green { color: #4ade80; }
.bt-red   { color: #f87171; }
.bt-amber { color: #fbbf24; }

/* ── Animation ── */
@keyframes sh { 0%{background-position:200% 0} 100%{background-position:-200% 0} }

/* ── Balance Modal ── */
.bm-overlay {
  position:fixed; inset:0; background:rgba(0,0,0,.45);
  z-index:2000; display:flex; align-items:center; justify-content:center; padding:16px;
}
.bm-dialog {
  background:#fff; border-radius:12px; width:100%; max-width:1200px;
  max-height:90vh; display:flex; flex-direction:column;
  box-shadow:0 20px 60px rgba(0,0,0,.25);
}
.bm-stage-table th, .bm-stage-table td { padding:6px 8px; font-size:12px; }
.bm-remarks { max-width:160px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.bm-header {
  display:flex; align-items:flex-start; justify-content:space-between;
  padding:18px 22px 14px; border-bottom:1px solid #f0f0ec;
}
.bm-title { font-size:15px; font-weight:700; color:#1a1a1a; }
.bm-sub   { font-size:12px; color:#888; margin-top:3px; }
.bm-close {
  background:none; border:none; font-size:18px; color:#888; cursor:pointer;
  padding:0 4px; line-height:1; flex-shrink:0;
}
.bm-close:hover { color:#dc2626; }
.bm-body  { flex:1; overflow-y:auto; padding:16px 22px 20px; }
.bal-link { cursor:pointer; text-decoration:underline; text-underline-offset:2px; }

/* ── Section highlight cards ── */
.gpd-card-hl-danger  { border:1.5px solid #fca5a5; box-shadow:0 2px 10px rgba(220,38,38,.10); }
.gpd-card-hl-warning { border:1.5px solid #fcd34d; box-shadow:0 2px 10px rgba(217,119,6,.10); }
.gpd-card-hl-purple  { border:1.5px solid #c4b5fd; box-shadow:0 2px 10px rgba(124,58,237,.10); }
.gpd-card-hl-green   { border:1.5px solid #6ee7b7; box-shadow:0 2px 10px rgba(22,163,74,.10); }

.gpd-header-hl-danger  { background:#fff5f5; border-bottom:2px solid #fca5a5; }
.gpd-header-hl-warning { background:#fffbeb; border-bottom:2px solid #fcd34d; }
.gpd-header-hl-purple  { background:#faf5ff; border-bottom:2px solid #c4b5fd; }
.gpd-header-hl-green   { background:#f0fdf4; border-bottom:2px solid #6ee7b7; }

.hl-danger  { color:#dc2626 !important; }
.hl-warning { color:#d97706 !important; }
.hl-purple  { color:#7c3aed !important; }
.hl-green   { color:#15803d !important; }
.mr-1 { margin-right:4px; }
</style>

<template>
  <div class="row mb-3">
    <div v-for="card in cards" :key="card.key" class="col-6 col-md-3 mb-3">
      <div v-if="loading" class="skel-card">
        <div class="skel-line skel-short"></div>
        <div class="skel-line skel-long mt-2"></div>
      </div>
      <div v-else class="metric-card" :style="`border-top: 3px solid ${card.color}`">
        <div class="metric-label">{{ card.label }}</div>
        <div class="metric-value" :style="`color:${card.color}`">
          {{ summary[card.key] ?? 0 }}
        </div>
        <div class="metric-icon"><i :class="card.icon" :style="`color:${card.color}`"></i></div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'SummaryCards',
  props: {
    summary: { type: Object, default: () => ({}) },
    loading: Boolean,
  },
  data: () => ({
    cards: [
      { key: 'total_orders',      label: 'Total Orders',     color: '#1e88e5', icon: 'las la-file-alt' },
      { key: 'total_submissions', label: 'Submissions',      color: '#43a047', icon: 'las la-check-circle' },
      { key: 'balance',           label: 'Balance',          color: '#fb8c00', icon: 'las la-balance-scale' },
      { key: 'pcd_fail_count',    label: 'PCD Fails',        color: '#e53935', icon: 'las la-exclamation-triangle' },
    ],
  }),
};
</script>

<style scoped>
.metric-card {
  background: #fff; border-radius: 8px; padding: 16px 18px; position: relative;
  box-shadow: 0 1px 6px rgba(0,0,0,.08); overflow: hidden;
}
.metric-label { font-size: 12px; font-weight: 600; text-transform: uppercase; color: #888; }
.metric-value { font-size: 30px; font-weight: 700; margin-top: 6px; line-height: 1; }
.metric-icon { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); font-size: 32px; opacity: .15; }
.skel-card { background: #fff; border-radius: 8px; padding: 16px 18px; box-shadow: 0 1px 6px rgba(0,0,0,.08); }
.skel-line { background: linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; border-radius: 4px; height: 12px; }
.skel-short { width: 60%; }
.skel-long  { width: 40%; height: 28px; }
@keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
</style>

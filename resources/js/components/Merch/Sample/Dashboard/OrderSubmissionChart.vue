<template>
  <div class="chart-card mb-3">
    <div class="chart-header">
      <span class="chart-title"><i class="las la-chart-bar"></i> Orders vs Submissions — {{ filter.year }}</span>
    </div>
    <div class="chart-body">
      <div v-if="loading" class="skel-chart">
        <div v-for="i in 12" :key="i" class="skel-bar" :style="`height:${30+Math.random()*50}%`"></div>
      </div>
      <bar-chart v-else-if="chartData" :chart-data="chartData" :options="chartOptions" :height="110"></bar-chart>
      <div v-else class="empty-state">No data available.</div>
    </div>
  </div>
</template>

<script>
import { Bar } from 'vue-chartjs';

export default {
  name: 'OrderSubmissionChart',
  components: {
    BarChart: {
      extends: Bar,
      props: ['chartData', 'options'],
      mounted() { this.renderChart(this.chartData, this.options); },
      watch: {
        chartData(v) { this._chart && this._chart.destroy(); this.renderChart(v, this.options); },
      },
    },
  },
  props: {
    data:    { type: Object, default: null },
    filter:  { type: Object, default: () => ({}) },
    loading: Boolean,
  },
  computed: {
    chartData() {
      if (!this.data) return null;
      return {
        labels: this.data.labels,
        datasets: [
          {
            label: 'Orders',
            data: this.data.orders,
            backgroundColor: 'rgba(30,136,229,.7)',
            borderColor: '#1e88e5',
            borderWidth: 1,
          },
          {
            label: 'Submissions',
            data: this.data.submissions,
            backgroundColor: 'rgba(67,160,71,.7)',
            borderColor: '#43a047',
            borderWidth: 1,
          },
        ],
      };
    },
    chartOptions() {
      return {
        responsive: true,
        maintainAspectRatio: true,
        legend: { position: 'top' },
        scales: {
          yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }],
          xAxes: [{ gridLines: { display: false } }],
        },
        tooltips: { mode: 'index', intersect: false },
      };
    },
  },
};
</script>

<style scoped>
.chart-card { background:#fff; border-radius:8px; box-shadow:0 1px 6px rgba(0,0,0,.08); overflow:hidden; }
.chart-header { padding:12px 18px; background:#fafafa; border-bottom:1px solid #f0f0f0; }
.chart-title { font-weight:600; font-size:14px; color:#444; }
.chart-body { padding:16px 18px; }
.skel-chart { display:flex; align-items:flex-end; gap:6px; height:180px; }
.skel-bar { flex:1; background:linear-gradient(90deg,#f0f0f0 25%,#e0e0e0 50%,#f0f0f0 75%); background-size:200% 100%; animation:shimmer 1.5s infinite; border-radius:3px 3px 0 0; }
.empty-state { text-align:center; padding:40px; color:#aaa; font-style:italic; }
@keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }
</style>

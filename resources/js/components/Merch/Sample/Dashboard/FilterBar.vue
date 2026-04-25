<template>
  <div class="filter-bar card mb-3">
    <div class="card-body py-2">
      <div class="d-flex flex-wrap align-items-end gap-2">
        <div class="filter-group">
          <label>Month</label>
          <select v-model="local.month" class="form-control form-control-sm">
            <option v-for="m in months" :key="m.v" :value="m.v">{{ m.l }}</option>
          </select>
        </div>
        <div class="filter-group">
          <label>Year</label>
          <select v-model="local.year" class="form-control form-control-sm">
            <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
          </select>
        </div>
        <div class="filter-group">
          <label>Buyer</label>
          <select v-model="local.buyer" class="form-control form-control-sm">
            <option value="">All Buyers</option>
            <option v-for="b in buyers" :key="b.id" :value="b.id">{{ b.name }}</option>
          </select>
        </div>
        <div class="filter-group">
          <button class="btn btn-primary btn-sm" @click="apply" :disabled="loading">
            <i class="las la-filter"></i>
            {{ loading ? 'Loading…' : 'Apply' }}
          </button>
          <button class="btn btn-outline-secondary btn-sm ml-1" @click="reset">Reset</button>
        </div>
        <div class="ml-auto align-self-center text-muted small">
          <strong>{{ activeLabel }}</strong>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
const NOW = new Date();
export default {
  name: 'FilterBar',
  props: {
    loading: Boolean,
    buyers:  { type: Array, default: () => [] },
  },
  data() {
    return {
      local: { month: NOW.getMonth() + 1, year: NOW.getFullYear(), buyer: '' },
      months: [
        {v:1,l:'January'},{v:2,l:'February'},{v:3,l:'March'},{v:4,l:'April'},
        {v:5,l:'May'},{v:6,l:'June'},{v:7,l:'July'},{v:8,l:'August'},
        {v:9,l:'September'},{v:10,l:'October'},{v:11,l:'November'},{v:12,l:'December'},
      ],
    };
  },
  computed: {
    years() {
      const y = NOW.getFullYear();
      return Array.from({ length: 5 }, (_, i) => y - i);
    },
    activeLabel() {
      const m = this.months.find(x => x.v === this.local.month);
      return `${m ? m.l : ''} ${this.local.year}`;
    },
  },
  methods: {
    apply() { this.$emit('change', { ...this.local }); },
    reset() {
      this.local = { month: NOW.getMonth() + 1, year: NOW.getFullYear(), buyer: '' };
      this.apply();
    },
  },
};
</script>

<style scoped>
.filter-bar { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.08); border-radius: 8px; }
.filter-group { display: flex; flex-direction: column; }
.filter-group label { font-size: 11px; font-weight: 600; text-transform: uppercase; color: #888; margin-bottom: 3px; }
.gap-2 { gap: 10px; }
</style>

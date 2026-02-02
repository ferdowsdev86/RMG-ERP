<template>
  <div class="col-md-12" style="padding: 0px 20px;">
    <h6><b>Thread:</b></h6>
    <table class="table table-bordered mb-3">
      <thead>
        <tr>
          <th v-for="(column, index) in columns" :key="index">{{ column.title }}</th>
        </tr>
      </thead>
      <tbody>
        <template v-if="groupedData.length === 0">
          <tr>
            <td :colspan="columns.length" class="text-center">No data found!</td>
          </tr>
        </template>

        <template v-else>
          <template v-for="(group, groupIndex) in groupedData">

            <!-- DETAIL ROWS -->
            <tr v-for="(item, idx) in group.rows" :key="`${groupIndex}-${idx}`">
              <td v-if="idx === 0" :rowspan="group.rowspan">{{ groupIndex + 1 }}</td>

              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.item ?? '' }}
              </td>

              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.color1 ?? '' }} <br>
                {{ item.color2 ?? '' }}
              </td>

              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.shade_name ?? '' }}
              </td>

              <!-- <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.remarks ?? '' }}
              </td> -->

              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.brand_name ?? '' }}
              </td>

              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.tex_name ?? '' }}
              </td>

              <td>{{ item.qty ?? 0 }}</td>

              <!-- <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.uom ?? '' }}
              </td> -->

              <td>{{ item.price ?? '' }}</td>
              <td>{{ item.value ?? '' }}</td>
            </tr>

            <!-- SUB TOTAL -->
            <tr class="font-weight-bold">
              <th colspan="6" class="text-right">Sub Total</th>
              <th>{{ group.totalQty }}</th>
              <th>&nbsp;</th>
              <th>{{ group.totalValue }}</th>
            </tr>

          </template>

          <!-- FINAL TOTAL -->
          <tr class="table-primary font-weight-bold">
            <th colspan="6" class="text-right">Total</th>
            <th>{{ totalQty }}</th>
              <th>&nbsp;</th>
            <th>{{ totalValue }}</th>
          </tr>
        </template>
      </tbody>

    </table>
  </div>
</template>

<script>
export default {
  name: 'ThreadItem',
  props: {
    data: {
      type: Array,
      required: true,
      default: () => []
    }
  },
  data() {
    return {
      columns: [
        { key: 'serial', title: 'Serial' },
        { key: 'item', title: 'Item' },
        { key: 'color', title: 'Color' },
        { key: 'shade_name', title: 'Shade' },
        // { key: 'remarks', title: 'Remarks' },
        { key: 'brand_name', title: 'Thread Brand' },
        { key: 'tex_name', title: 'Tex' },
        { key: 'qty', title: 'qty' },
        // { key: 'uom', title: 'UOM' },
        { key: 'price', title: 'Price' },
        { key: 'value', title: 'Value' }
      ]
    }
  },
  computed: {
    groupedData() {
      if (!Array.isArray(this.data) || this.data.length === 0) return [];

      const groups = [];
      let currentGroup = null;

      this.data.forEach(item => {
        const groupKey = `${item.item}|${item.uom}|${item.color1 ?? ''}|${item.shade_name ?? ''}`;

        if (!currentGroup || currentGroup.key !== groupKey) {
          currentGroup = {
            key: groupKey,
            item: item.item,
            uom: item.uom,
            color1: item.color1 ?? '',
            color2: item.color2 ?? '',
            shade_name: item.shade_name ?? '',
            remarks: item.remarks ?? '',
            brand_name: item.brand_name ?? '',
            tex_name: item.tex_name ?? '',
            rows: [],
            totalQty: 0,
            totalValue: 0
          };
          groups.push(currentGroup);
        }

        currentGroup.rows.push(item);
        currentGroup.totalQty += parseFloat(item.qty) || 0;
        currentGroup.totalValue += parseFloat(item.value) || 0;
      });

      return groups.map(g => ({
        ...g,
        rowspan: g.rows.length
      }));
    },

    totalQty() {
      return this.groupedData.reduce((sum, g) => sum + g.totalQty, 0);
    },

    totalValue() {
      return this.groupedData.reduce((sum, g) => sum + g.totalValue, 0);
    }
  },
  methods: {
    getSerial(groupIndex, rowIndex) {
      let count = 0;

      for (let i = 0; i < groupIndex; i++) {
        count += this.groupedData[i].rows.length;
      }

      return count + rowIndex + 1;
    }
  }
}
</script>

<style scoped>
.table {
  margin-bottom: 0;
  font-size: 14px;
}

.table th,
.table td {
  vertical-align: middle;
  text-align: center;
  padding: 10px;
}

.table thead th {
  background-color: #f8f9fa;
  font-weight: 600;
  color: #495057;
}

/* .table tbody tr:nth-child(even) {
  background-color: #f2f2f2;
} */

.table tbody tr:hover {
  background-color: #e9ecef;
}
</style>
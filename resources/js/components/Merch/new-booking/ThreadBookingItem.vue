<template>
  <div class="col-md-12" style="padding: 0px 40px;">
    <h6><b>Thread:</b></h6>
    <table class="table table-bordered mb-3">
      <thead>
        <tr>
          <th v-for="(column, index) in columns" :key="index">{{ column.title }}</th>
        </tr>
      </thead>
      <tbody>
        <template v-if="groupedData.length > 0">
          <template v-for="(group, groupIndex) in groupedData">
            <!-- Detail rows -->
            <tr v-for="(item, idx) in group.rows" :key="`${groupIndex}-${idx}`">
              <td>{{ item.serial }}</td>

              <!-- Item (merged) -->
              <td v-if="idx === 0" :rowspan="group.rowspan">{{ item.item }}</td>

              <!-- Color (merged) -->
              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.color1 ?? '' }} <br />
                {{ item.color2 ?? '' }}
              </td>

              <!-- Shade (merged) -->
              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.shade_name ?? '' }}
              </td>

              <td>{{ item.remarks ?? '' }}</td>
              <td>{{ item.brand_name ?? '' }}</td>
              <td>{{ item.tex_name ?? '' }}</td>
              <td class="display-percentage-sign">{{ item.percentage ?? 0 }}</td>

              <!-- Required Qty -->
              <td>{{ item.req_qty ?? '' }}</td>

              <!-- Booking Qty -->
              <td>{{ item.qty }}</td>

              <!-- Stock Qty -->
              <td>{{ item.stock_booking_qty ?? '' }}</td>

              <!-- UOM (merged) -->
              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.uom ?? '' }}
              </td>

              <!-- Garment Qty (no total needed, just display) -->
              <td>{{ item.garment_qty }}</td>

              <td>{{ item.trade_term ?? '' }}</td>
            </tr>

            <!-- Sub Total Row -->
            <tr class="font-weight-bold">
              <th :colspan="colspanBeforeTotals" class="text-right">Sub Total</th>
              <th>{{ group.totalReqQty }}</th>
              <th>{{ group.totalBookingQty }}</th>
              <th>{{ group.totalStockQty }}</th>
              <th colspan="3"></th> <!-- Empty for UOM, Garment Qty, Trade Term -->
            </tr>
          </template>

          <!-- Grand Total Row -->
          <tr class="table-primary font-weight-bold">
            <th :colspan="colspanBeforeTotals" class="text-right">Grand Total</th>
            <th>{{ grandTotalReqQty }}</th>
            <th>{{ grandTotalBookingQty }}</th>
            <th>{{ grandTotalStockQty }}</th>
            <th colspan="3"></th>
          </tr>
        </template>

        <!-- No data -->
        <template v-else>
          <tr>
            <td :colspan="columns.length" class="text-center">No data found!</td>
          </tr>
        </template>
      </tbody>
    </table>
  </div>
</template>

<script>
export default {
  name: 'ThreadBookingItem',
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
        { key: 'remarks', title: 'Remarks' },
        { key: 'brand_name', title: 'Thread Brand' },
        { key: 'tex_name', title: 'Tex' },
        { key: 'percentage', title: 'Extra' },
        { key: 'req_qty', title: 'Required Qty' },
        { key: 'qty', title: 'Booking Qty' },
        { key: 'stock_booking_qty', title: 'Stock Qty' },
        { key: 'uom', title: 'UOM' },
        { key: 'garment_qty', title: 'Garment qty' },
        { key: 'trade_term', title: 'Trade Term' }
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
            color1: item.color1 ?? '-',
            color2: item.color2 ?? '-',
            shade_name: item.shade_name ?? '-',
            rows: [],
            totalReqQty: 0,
            totalBookingQty: 0,
            totalStockQty: 0
          };
          groups.push(currentGroup);
        }

        currentGroup.rows.push(item);
        currentGroup.totalReqQty += parseFloat(item.req_qty) || 0;
        currentGroup.totalBookingQty += parseFloat(item.qty) || 0;
        currentGroup.totalStockQty += parseFloat(item.stock_booking_qty) || 0;
      });

      return groups.map(g => ({
        ...g,
        rowspan: g.rows.length
      }));
    },

    colspanBeforeTotals() {
      // Columns before "Required Qty": Serial + Item + Color + Shade + Remarks + Brand + Tex = 7
      return 8;
    },

    // Grand Totals
    grandTotalReqQty() {
      return this.groupedData.reduce((sum, g) => sum + g.totalReqQty, 0);
    },
    grandTotalBookingQty() {
      return this.groupedData.reduce((sum, g) => sum + g.totalBookingQty, 0);
    },
    grandTotalStockQty() {
      return this.groupedData.reduce((sum, g) => sum + g.totalStockQty, 0);
    }
  }
}
</script>

<style scoped>
.table {
  margin-bottom: 0;
  font-size: 14px;
}
.table th, .table td {
  vertical-align: middle;
  text-align: center;
  padding: 10px;
}
.table thead th {
  background-color: #f8f9fa;
  font-weight: 600;
  color: #495057;
}
.table tbody tr:nth-child(even) {
  background-color: #f2f2f2;
}
.table tbody tr:hover {
  background-color: #e9ecef;
}
.display-percentage-sign:after {
  content: "%";
}
</style>
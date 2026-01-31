<template>
  <div class="col-md-12" style="padding: 0px 20px;">
    <h6><b>Zipper:</b></h6>
    <table class="table table-bordered mb-3">
      <thead>
        <tr>
          <th v-for="(column, index) in columns" :key="index">
            <template v-if="column.key === 'teeth_color' || column.key === 'puller_color'">
              {{ column.title }} {{ headerColorSuffix }}
            </template>
            <template v-else>
              {{ column.title }}
            </template>
          </th>
        </tr>
      </thead>
      <tbody>
        <template v-if="groupedData.length > 0">
          <template v-for="(group, groupIndex) in groupedData">
            <!-- Detail rows -->
            <tr v-for="(item, idx) in group.rows" :key="`${groupIndex}-${idx}`">
              <!-- Serial -->
              <td v-if="idx === 0" :rowspan="group.rowspan">{{ groupIndex + 1 }}</td>

              <!-- Item (merged) -->
              <td v-if="idx === 0" :rowspan="group.rowspan">{{ item.item }}</td>
              <td v-if="idx === 0" :rowspan="group.rowspan">{{ item.hs_code }}</td>

              <!-- Article (merged) -->
              <td v-if="idx === 0" :rowspan="group.rowspan">{{ item.article }}</td>

              <!-- PO No. (merged) -->
              <td v-if="idx === 0" :rowspan="group.rowspan">{{ item.po }}</td>

              <!-- Color (merged) -->
              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.color1 ?? '-' }} <br />
                {{ item.color2 ?? '-' }}
              </td>

              <!-- Tape Color (merged) -->
              <td v-if="idx === 0" :rowspan="group.rowspan">
                {{ item.tape_color ?? '-' }}
              </td>

              <!-- Size -->
              <td>{{ item.size ?? '-' }}</td>
			  
              <!-- Size Length -->
              <td>{{ item.size_length ?? '-' }}</td>

              <!-- Booking Qty -->
              <td>{{ item.qty }}</td>

              <!-- Price -->
              <td>{{ item.price }}</td>
              <!-- Value -->
              <td>{{ numberFormat(item.value, 2, '.', ',') }}</td>

              <!-- Consumption -->
              <td>{{ item.consumption ?? '-' }}</td>

              <!-- Teeth Color -->
              <td>{{ item.garments_qty ?? '-' }}</td>
            </tr>

          </template>

          <!-- Grand Total Row -->
          <tr class="table-primary font-weight-bold">
            <th :colspan="colspanBeforeQty" class="text-right">Total</th>
            <th>{{ grandTotalBookingQty }}</th>
            <th></th>
            <th>{{ numberFormat(grandTotalValueQty, 2, '.', ',') }}</th>
            <th colspan="2"></th>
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
  name: 'ZipperItem',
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
        // { key: 'style', title: 'Style' },
        // { key: 'season', title: 'Season' },
        // { key: 'order', title: 'Order Ref No.' },
        { key: 'item', title: 'Item' },
        { key: 'hs_code', title: 'HS Code' },
        { key: 'article', title: 'Article' },
        { key: 'po', title: 'PO No.' },
        // { key: 'construction', title: 'Construction' },
        // { key: 'consumption', title: 'Consumption' },
        { key: 'color', title: 'Color' },
        { key: 'tape_color', title: 'Tape Color' },
        { key: 'size', title: 'Size' },
        { key: 'size_length', title: 'Measurement' },
        { key: 'qty', title: 'PI qty' },
        { key: 'price', title: 'Price' },
        { key: 'value', title: 'Value' },
        { key: 'consumption', title: 'Consumption' },
        { key: 'garments_qty', title: 'Garment Qty' },
      ]
    }
  },
  computed: {
    headerColorSuffix() {
      return this.data.length > 0 ? (this.data[0].color_suffix || '') : '';
    },

    groupedData() {
      if (!Array.isArray(this.data) || this.data.length === 0) return [];

      const groups = [];
      let currentGroup = null;

      this.data.forEach(item => {
        const groupKey = [
          item.item ?? '',
          item.article ?? '',
          item.construction ?? '',           // linked to article
          item.season ?? '',                 // linked to style
          (item.color1 ?? '') + '|' + (item.color2 ?? ''),
          item.tape_color ?? '',
          item.uom ?? '',
          item.style ?? '',
          item.order ?? '',
          item.po ?? '',
          item.trade_term ?? ''
        ].join('|||');

        if (!currentGroup || currentGroup.key !== groupKey) {
          currentGroup = {
            key: groupKey,
            style: item.style,
            season: item.season,
            order: item.order,
            po: item.po,
            item: item.item,
            article: item.article,
            construction: item.construction,
            color1: item.color1,
            color2: item.color2,
            tape_color: item.tape_color,
            uom: item.uom,
            trade_term: item.trade_term,
            rows: [],
            totalBookingQty: 0,
            totalGarmentQty: 0
          };
          groups.push(currentGroup);
        }

        currentGroup.rows.push(item);
        currentGroup.totalBookingQty += parseFloat(item.qty) || 0;
        currentGroup.totalGarmentQty += parseFloat(item.garment_qty) || 0;
      });

      return groups.map(g => ({
        ...g,
        rowspan: g.rows.length
      }));
    },

    colspanBeforeQty() {
      const qtyIndex = this.columns.findIndex(col => col.key === 'qty');
      return qtyIndex >= 0 ? qtyIndex : 14;
    },

    grandTotalBookingQty() {
      return this.groupedData.reduce((sum, g) => sum + g.totalBookingQty, 0);
    },
    grandTotalValueQty() {
      // return 0;
      return this.data.reduce((sum, g) => sum + parseFloat(g.value), 0);
    }
  },

  watch: {
    grandTotalGarmentQty(newVal) {
      this.$emit('update:zipper-garments-qty', newVal);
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

.table tbody tr:nth-child(even) {
  background-color: #f2f2f2;
}

.table tbody tr:hover {
  background-color: #e9ecef;
}
</style>
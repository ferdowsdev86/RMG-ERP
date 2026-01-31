<template>
	<div class="col-md-12" style="padding: 0px 40px;">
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
					<template v-for="(group, gIndex) in groupedData">

						<tr v-for="(row, idx) in group.rows" :key="`${gIndex}-${idx}`">

							<!-- Serial -->
							<td v-if="idx === 0" :rowspan="group.rowspan">{{ gIndex + 1 }}</td>

							<!-- MERGED COLUMNS -->
							<td v-if="idx === 0" :rowspan="group.rowspan">{{ group.item }}</td>
							<td v-if="idx === 0" :rowspan="group.rowspan">{{ group.article }}</td>
							<td v-if="idx === 0" :rowspan="group.rowspan">{{ group.description }}</td>
							<td v-if="idx === 0" :rowspan="group.rowspan">{{ group.po }}</td>

							<td v-if="idx === 0" :rowspan="group.rowspan">
								{{ group.color1 ?? '-' }}<br>
								{{ group.color2 ?? '-' }}
							</td>

							<td v-if="idx === 0" :rowspan="group.rowspan">{{ group.tape_color ?? '-' }}</td>
							<td v-if="idx === 0" :rowspan="group.rowspan">{{ group.teeth_color ?? '-' }}</td>
							<td v-if="idx === 0" :rowspan="group.rowspan">{{ group.puller_color ?? '-' }}</td>

							<!-- ROW-WISE COLUMNS -->
							<td>{{ row.size ?? '-' }}</td>
							<td>{{ row.size_length ?? '-' }}</td>
							<td>{{ row.qty ?? 0 }}</td>
							<td>{{ row.construction ?? '-' }}</td>
							<td v-if="idx === 0" :rowspan="group.rowspan">{{ group.uom ?? '-' }}</td>
							<td>{{ row.consumption ?? '-' }}</td>
							<td>{{ row.garment_qty ?? 0 }}</td>
							<td>{{ row.trade_term ?? 0 }}</td>

							<!-- MERGED -->

						</tr>

					</template>

					<!-- Grand Total Row -->
					<tr class="table-primary font-weight-bold">
						<th :colspan="colspanBeforeQty" class="text-right">Total</th>
						<th>{{ grandTotalBookingQty }}</th>
						<th colspan="5"></th>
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
	name: 'ZipperBookingItem',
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
				{ key: 'article', title: 'Article' },
				{ key: 'description', title: 'Description' },
				{ key: 'po', title: 'PO No.' },
				{ key: 'color', title: 'Color' },
				{ key: 'tape_color', title: 'Tape Color' },
				{ key: 'teeth_color', title: 'Teeth Color' },
				{ key: 'puller_color', title: 'Puller Color' },
				{ key: 'size', title: 'Size' },
				{ key: 'size_length', title: 'Measurement (cm)' },
				{ key: 'qty', title: 'Booking qty' },
				{ key: 'construction', title: 'Construction' },
				{ key: 'uom', title: 'UOM' },
				{ key: 'consumption', title: 'Consumption' },
				{ key: 'garment_qty', title: 'Garment qty' },
				{ key: 'trade_term', title: 'Trade Term' }
			]
		}
	},
	computed: {
		headerColorSuffix() {
			return this.data.length > 0 ? (this.data[0].color_suffix || '') : '';
		},

		// groupedData() {
		//   if (!Array.isArray(this.data) || this.data.length === 0) return [];

		//   const groups = [];
		//   let currentGroup = null;

		//   this.data.forEach(item => {
		//     const groupKey = [
		//     //   item.item ?? '',
		//     //   item.article ?? '',
		//     //   item.construction ?? '',           // linked to article
		//     //   item.season ?? '',                 // linked to style
		//     //   (item.color1 ?? '') + '|' + (item.color2 ?? ''),
		//     //   item.tape_color ?? '',
		//     //   item.uom ?? '',
		//     //   item.style ?? '',
		//     //   item.order ?? '',
		//     //   item.po ?? '',
		//     //   item.trade_term ?? '',
		// 	  item.size_length ?? ''
		//     ].join('|||');

		//     if (!currentGroup || currentGroup.key !== groupKey) {
		//       currentGroup = {
		//         key: groupKey,
		//         style: item.style,
		//         season: item.season,
		//         order: item.order,
		//         po: item.po,
		//         item: item.item,
		//         article: item.article,
		//         construction: item.construction,
		//         color1: item.color1,
		//         color2: item.color2,
		//         tape_color: item.tape_color,
		//         uom: item.uom,
		//         trade_term: item.trade_term,
		//         rows: [],
		//         totalBookingQty: 0,
		//         totalGarmentQty: 0
		//       };
		//       groups.push(currentGroup);
		//     }

		//     currentGroup.rows.push(item);
		//     currentGroup.totalBookingQty += parseFloat(item.qty) || 0;
		//     currentGroup.totalGarmentQty += parseFloat(item.garment_qty) || 0;
		//   });

		//   return groups.map(g => ({
		//     ...g,
		//     rowspan: g.rows.length
		//   }));
		// },

		groupedData() {
			if (!Array.isArray(this.data) || this.data.length === 0) return [];

			const map = new Map();

			this.data.forEach(item => {
				const key = [
					item.item ?? '',
					item.article ?? '',
					item.description ?? '',
					item.po ?? '',
					(item.color1 ?? '') + '|' + (item.color2 ?? ''),
					item.tape_color ?? '',
					item.teeth_color ?? '',
					item.puller_color ?? '',
					item.uom ?? ''
				].join('|||');

				if (!map.has(key)) {
					map.set(key, {
						key,
						item: item.item,
						article: item.article,
						description: item.description,
						po: item.po,
						color1: item.color1,
						color2: item.color2,
						tape_color: item.tape_color,
						teeth_color: item.teeth_color,
						puller_color: item.puller_color,
						uom: item.uom,
						rows: [],
						rowspan: 0,
						totalBookingQty: 0,
						totalGarmentQty: 0
					});
				}

				const group = map.get(key);
				group.rows.push(item);
				group.rowspan++;
				group.totalBookingQty += Number(item.qty) || 0;
				group.totalGarmentQty += Number(item.garment_qty) || 0;
			});

			return Array.from(map.values());
		},

		colspanBeforeQty() {
			const qtyIndex = this.columns.findIndex(col => col.key === 'qty');
			return qtyIndex >= 0 ? qtyIndex : 14;
		},

		grandTotalBookingQty() {
			return this.groupedData.reduce((sum, g) => sum + g.totalBookingQty, 0);
		},
		grandTotalGarmentQty() {
			return this.groupedData.reduce((sum, g) => sum + g.totalGarmentQty, 0);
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
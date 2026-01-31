<template>
	<div class="col-md-12" style="padding: 0px 20px;">
		<h6><b>Other: </b></h6>
		<table class="table table-bordered mb-3">
			<thead>
				<tr>
					<th v-for="(column, index) in columns" :key="index">
						{{ column.title }}
					</th>
				</tr>
			</thead>
			<tbody>
				<!-- When there is data -->
				<template v-if="data.length > 0">
					<tr v-for="(item, index) in data" :key="index">
						<td v-for="(column, colIndex) in columns" :key="`col_${colIndex}`">
							<template v-if="column.key == 'color'">
								{{ item['color1'] ?? '' }} <br /> {{ item['color2'] ?? '' }}
							</template>
							<template v-else>
								{{ item[column.key] }}
							</template>
						</td>
					</tr>
					<tr class="table-primary font-weight-bold">
						<th :colspan="getColspanBeforeQty" class="text-right">Total</th>
						<th>{{ totalBookingQty }}</th>
						<th colspan="2">&nbsp;</th>
						<th>{{ numberFormat(grandTotalValueQty, 2, '.', ',') }}</th>
					</tr>
				</template>

				<!-- No data -->
				<template v-else>
					<tr>
						<td :colspan="columns.length" class="text-center">
							No data found!
						</td>
					</tr>
				</template>

			</tbody>
		</table>
	</div>
</template>

<script>
export default {
	name: 'OthersItem',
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
				{ key: 'article', title: 'Article' },
				{ key: 'description', title: 'Description' },
				{ key: 'color', title: 'Color Code' },
				{ key: 'qty', title: 'PI Qty' },
				{ key: 'uom', title: 'UOM' },
				{ key: 'price', title: 'PI Price' },
				{ key: 'value', title: 'PI Value' }
			]
		}
	},
	watch: {
		// 
	},
	computed: {
		totalBookingQty() {
			return this.data.reduce((sum, item) => {
				const qty = parseFloat(item.qty) || 0;
				return sum + qty;
			}, 0);
		},
		
		grandTotalValueQty() {
			return this.data.reduce((sum, g) => sum + parseFloat(g.value), 0);
		},
		// Number of columns before 'Booking qty' column
		getColspanBeforeQty() {
			const qtyIndex = this.columns.findIndex(col => col.key === 'qty');
			return qtyIndex >= 0 ? qtyIndex : 12;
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

.text-center {
	text-align: center !important;
}

/* Optional: Zebra striping for better readability */
.table tbody tr:nth-child(even) {
	background-color: #f2f2f2;
}

.table tbody tr:hover {
	background-color: #e9ecef;
}
</style>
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
				<template v-if="data.length > 0">
					<!-- Detail rows -->
					<tr v-for="(item, idx) in data" :key="`${idx}`">
						<!-- Serial -->
						<td>{{ item.serial }}</td>

						<!-- Order Ref No. (merged) -->
						<td class="text-center">
							<!-- <span :class="request.view_type == 'commercial_view' ? 'badge badge-info text-center cursor-pointer' : ''">
								{{ item.order ?? '' }}
							</span> -->

							<span @click="openAuditModal(item.pi_details_id)" v-if="request.view_type == 'commercial_view'" class="badge badge-info text-center cursor-pointer">
								{{ item.order ?? '' }}
							</span>
							<template v-else>{{ item.order }}</template>
						</td>

						<!-- Item (merged) -->
						<td>{{ item.item }}</td>

						<!-- Article (merged) -->
						<td>
							{{ item.article }} <br />
							{{ item.composition }} <br />
							{{ item.construction }} <br />
						</td>

						<td>{{ item.description ?? '-' }}</td>

						<!-- Size -->
						<td>{{ item.width ?? '-' }}</td>

						<!-- Color (merged) -->
						<td>
							{{ item.color1 ?? '-' }} <br />
							{{ item.color2 ?? '-' }}
						</td>

						<!-- Booking Qty -->
						<td>{{ item.qty }}</td>

						<!-- UOM (merged) -->
						<td>
							{{ item.uom ?? '-' }}
						</td>

						<!-- Price -->
						<td>{{ item.price }}</td>
						<!-- Value -->
						<td>{{ numberFormat(item.value, 2, '.', ',') }}</td>
					</tr>

					<!-- Grand Total Row -->
					<tr class="table-primary font-weight-bold">
						<th :colspan="colspanBeforeQty" class="text-right">Total</th>
						<th>{{ grandTotalBookingQty }}</th>
						<th></th>
						<th></th>
						<th>{{ numberFormat(grandTotalValueQty, 2, '.', ',') }}</th>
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

		<div class="modal fade bd-example-modal-xl" id="audit-modal" tabindex="-1" aria-modal="true" role="dialog" style="display: none; padding-left: 0px;">
			<div class="modal-dialog modal-xl">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title"><b>PI Audit</b></h4>
						<button type="button" class="btn-close close-modal" data-bs-dismiss="modal" data-target="audit-modal" aria-label="Close" style="border: none; background: inherit;">
							<i style="font-size: 24px;" class="las la-times-circle text-danger"></i>
						</button>
					</div>
					<div class="modal-body" id="audit-modal-body">
						
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger close-modal" data-bs-dismiss="modal" data-target="audit-modal">Close</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
export default {
	name: 'ZipperItemDetails',
	props: [
		'data',
		'request'
	],
	data() {
		return {
			columns: [
				{ key: 'serial', title: 'Serial' },
				{ key: 'order', title: 'Order Ref No.' },
				{ key: 'item', title: 'Item' },
				{ key: 'article', title: 'Article' },
				{ key: 'description', title: 'Description' },
				{ key: 'width', title: 'Width' },
				{ key: 'color', title: 'Color Code' },
				{ key: 'qty', title: 'PI QTY' },
				{ key: 'uom', title: 'UOM' },
				{ key: 'price', title: 'PI Price' },
				{ key: 'value', title: 'PI Value' },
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
	},
	methods: {
		async openAuditModal(detailsId) {
			try {
				const response = await axios.get(`/commercial/import/pi/order-item-costing?pi_details_id=${detailsId}`);
				const auditData = response.data.data; // assuming this is the actual data

				// Clear previous content
				const modalBody = document.getElementById('audit-modal-body');
				modalBody.innerHTML = '';

				// Create table with Bootstrap classes
				const table = document.createElement('table');
				table.className = 'table table-bordered table-sm table-striped';

				// === THEAD ===
				const thead = document.createElement('thead');
				thead.className = 'table-dark';

				const headerRow = document.createElement('tr');
				const headers = [
					'Item', 'Order', 'Order Qty', 'Costing Consumption', 
					'Costing Price', 'Booking Qty', 'Booking Consumption', 
					'Booking Price', 'UOM'
				];

				headers.forEach(text => {
					const th = document.createElement('th');
					th.textContent = text;
					th.style.textAlign = 'center';
					headerRow.appendChild(th);
				});

				thead.appendChild(headerRow);
				table.appendChild(thead);

				// === TBODY ===
				const tbody = document.createElement('tbody');

				// Handle both single object and array
				const rows = Array.isArray(auditData) ? auditData : [auditData];

				rows.forEach(row => {
					const tr = document.createElement('tr');

					// Define cells in order
					const cells = [
						row.item || '',
						row.order || '',
						row.order_qty || row.order || '', // fallback if field name wrong
						row.unit_consumption || '',
						row.costing_price || '',
						row.booking_qty || '',
						row.booking_consumption || '',
						row.booking_unit_price || '',
						row.pi_uom || row.uom || ''
					];

					cells.forEach(value => {
						const td = document.createElement('td');
						td.textContent = value;
						td.style.textAlign = 'center';
						tr.appendChild(td);
					});

					tbody.appendChild(tr);
				});

				table.appendChild(tbody);

				// Append to modal
				modalBody.appendChild(table);

				// Show modal (Bootstrap 5 syntax)
				$("#audit-modal").modal('show');

			} catch (error) {
				console.error('Error loading audit data:', error);
				alert('Failed to load audit details. Please try again.');
			}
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
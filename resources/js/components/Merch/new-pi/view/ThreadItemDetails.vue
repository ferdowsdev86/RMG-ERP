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
        <template v-if="data.length === 0">
          <tr>
            <td :colspan="columns.length" class="text-center">No data found!</td>
          </tr>
        </template>

        <template v-else>
          <!-- DETAIL ROWS -->
          <tr v-for="(item, idx) in data" :key="idx">
            <td>{{ idx + 1 }}</td>

            <td class="text-center">
              <!-- <span :class="request.view_type == 'commercial_view' ? 'badge badge-info text-center cursor-pointer' : ''">
                {{ item.order ?? '' }}
              </span> -->
              <span @click="openAuditModal(item.pi_details_id)" v-if="request.view_type == 'commercial_view'" class="badge badge-info text-center cursor-pointer">
                {{ item.order ?? '' }}
              </span>
              <template v-else>{{ item.order }}</template>
            </td>
            <td>{{ item.item ?? '' }}</td>

            <td>{{ item.article ?? '' }}</td>

            <td>{{ item.description ?? '' }}</td>

            <td>
              {{ item.color1 ?? '' }} <br>
              {{ item.color2 ?? '' }}
            </td>

            <td>{{ item.qty ?? 0 }}</td>

            <td>{{ item.uom ?? '' }}</td>

            <td>{{ item.price ?? '' }}</td>

            <td>{{ item.value ?? '' }}</td>
          </tr>

          <!-- FINAL TOTAL -->
          <tr class="table-primary font-weight-bold">
            <th colspan="6" class="text-right">Total</th>
            <th>{{ totalQty }}</th>
            <th colspan="2"></th>
            <th>{{ totalValue }}</th>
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
  name: 'ThreadItemDetails',
  props: [
    'data',
    'request'
  ],
  data() {
    return {
      columns: [
        { key: 'serial', title: 'Serial' },
        { key: 'order', title: 'Order Ref No' },
        { key: 'item', title: 'Item' },
        { key: 'article', title: 'Article' },
        { key: 'description', title: 'Description' },
        { key: 'color', title: 'Color' },
        { key: 'qty', title: 'qty' },
        { key: 'uom', title: 'UOM' },
        { key: 'price', title: 'Price' },
        { key: 'value', title: 'Value' }
      ]
    }
  },
  computed: {
    totalQty() {
      return this.data.reduce((sum, item) => sum + (parseFloat(item.qty) || 0), 0);
    },

    totalValue() {
      return this.data.reduce((sum, item) => sum + (parseFloat(item.value) || 0), 0);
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

/* .table tbody tr:nth-child(even) {
  background-color: #f2f2f2;
} */

.table tbody tr:hover {
  background-color: #e9ecef;
}

.cursor-pointer {
  cursor: pointer;
}
</style>
<!-- resources/js/components/Production/NewChallan/WashSlip.vue -->
<template>
  <div class="wash-slip-container">
    <!-- Print Button -->
    <div class="text-center mb-3" style="position: absolute; top: -50px; right: 10%;display: inline-flex;">
        <button @click="printPreview" class="btn btn-success btn-sm" style="margin-right: 5px;">
            👁️ Preview
        </button>
        <button @click="printSlip" class="btn btn-success btn-sm">
            🖨️ Print
        </button>
    </div>

    <!-- Each sticker/page -->
    <div v-show="preview"
      v-for="(page, pageIndex) in paginatedData"
      :key="pageIndex"
      class="sticker-page"
      style="page-break-after: always; width: 100mm; margin: 0 auto"
    >
      <div style="width: 260pt; margin: 0 auto; font-family: Arial, sans-serif;">
        <table
          class="table table-bordered"
          style="
            width: 100%;
            border: 1px solid #000;
            font-size: 11px;
            border-collapse: collapse;
            line-height: 1.2;
          "
        >
          <!-- FROM / TO HEADER -->
          <tr>
            <td colspan="3" style="padding: 3px 5px; border: 1px solid #000;">
              <strong>FROM:</strong> {{ fromUnit }}
            </td>
            <td colspan="3" style="padding: 3px 5px; border: 1px solid #000;">
              <strong>TO:</strong> {{ toUnit }}
            </td>
          </tr>

          <!-- Barcode -->
          <tr>
            <td colspan="6" style="padding: 8px 5px; text-align: center; border: 1px solid #000;">
              <barcode
                :value="challanId"
                tag="svg"
                :options="barcodeOptions"
              />
            </td>
          </tr>

          <!-- Table Headers -->
          <tr style="background-color: #f5f5f5;">
            <th style="padding: 4px 5px; border: 1px solid #000; font-size: 10px;">Order No.</th>
            <th colspan="2" style="padding: 4px 5px; border: 1px solid #000; font-size: 10px;">Style</th>
            <th style="padding: 4px 5px; border: 1px solid #000; font-size: 10px;">Color</th>
            <th style="padding: 4px 5px; border: 1px solid #000; font-size: 10px;">PO</th>
            <th style="padding: 4px 5px; border: 1px solid #000; font-size: 10px;">Qty</th>
          </tr>

          <!-- Data rows -->
          <tr v-for="(item, idx) in page" :key="idx">
            <td style="padding: 3px 5px; border: 1px solid #000;">{{ item.order_code }}</td>
            <td colspan="2" style="padding: 3px 5px; border: 1px solid #000;">{{ item.stl_no }}</td>
            <td style="padding: 3px 5px; border: 1px solid #000;">{{ item.clr_name }}</td>
            <td style="padding: 3px 5px; border: 1px solid #000;">{{ item.po_no }}</td>
            <td style="padding: 3px 5px; border: 1px solid #000; text-align: right;">{{ item.shift_qty }}</td>
          </tr>

          <!-- TOTAL QTY ROW - ONLY ON THE LAST PAGE -->
          <tr v-if="isLastPage(pageIndex)">
            <td colspan="5" style="padding: 4px 5px; border: 1px solid #000; text-align: right;">
              <strong>Total Qty:</strong>
            </td>
            <td style="padding: 4px 5px; border: 1px solid #000; text-align: center;">
              <strong>{{ totalShiftQty }}</strong>
            </td>
          </tr>

          <!-- Page Number -->
          <tr>
            <td colspan="6" style="padding: 4px 5px; border: 1px solid #000; text-align: center; font-size: 10px;">
              <strong>Page {{ pageIndex + 1 }} of {{ paginatedData.length }}</strong>
            </td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'WashSlip',

  props: {
    resultData: {
      type: Object,
      required: true,
      default: () => ({
        master_data: {},
        child_data: []
      })
    }
  },

  data() {
    return {
      rowsPerPage: 8, // Adjust 6–10 based on your sticker height
      barcodeOptions: {
        height: 30,
        width: 1.5,
        displayValue: true,
        fontSize: 12,
        margin: 5
      },
      preview: false,
    }
  },

  computed: {
    childDataLength() {
      return this.resultData.child_data ? this.resultData.child_data.length : 0
    },

    totalShiftQty() {
      return this.resultData.master_data?.total_shift_qty || 0
    },

    challanId() {
      return this.resultData.master_data?.id?.toString() || ''
    },

    fromUnit() {
      return this.resultData.master_data?.factory_information?.hr_unit_short_name || ''
    },

    toUnit() {
      return this.resultData.master_data?.to_unit_short_name || ''
    },

    paginatedData() {
      const items = this.resultData.child_data || []

      if (items.length === 0) return []

      const pages = []
      for (let i = 0; i < items.length; i += this.rowsPerPage) {
        pages.push(items.slice(i, i + this.rowsPerPage))
      }
      return pages
    }
  },

  methods: {
    printPreview() {
        this.preview = !this.preview;
    },
    // printSlip() {
    //   window.print()
    // },

    printSlip() {
        this.preview = true;
        this.view_type = 'print';

        this.$nextTick(() => {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/fontawesome.css",
                    base_url + "/assets/css/print/production/challanview.css",
                ],
            });

            if (this.resultData.master_data.challan_type == 1) {
                // Existing logic: Print main challan + single slip below with scissors line
                var combined = document.createElement('div');
                combined.innerHTML = 
                    document.getElementById("printArea").outerHTML + 
                    '<br/>' +
                    '<p style="white-space: nowrap; text-align:center;">' +
                        '<i class="fa fa-scissors" aria-hidden="true" style="font-size:16px"></i>' +
                        '--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------' +
                    '</p>' +
                    '<br/><br/>' +
                    document.getElementById("slip_print_area").outerHTML;

                combined.id = 'combined_print';
                print.render(combined);

            } else if (this.resultData.master_data.challan_type == 2) {
                // NEW: Print ALL sticker pages (multi-page support)
                const container = document.querySelector('.wash-slip-container');

                if (!container) {
                    console.error('Wash slip container not found');
                    return;
                }

                // Clone the container to avoid modifying the live DOM
                const printContent = container.cloneNode(true);

                // Optional: Remove buttons and debug info before printing
                const buttons = printContent.querySelectorAll('button');
                buttons.forEach(btn => btn.remove());

                const alerts = printContent.querySelectorAll('.alert');
                alerts.forEach(alert => alert.remove());

                // Ensure print-specific CSS is applied (SimplePrint should respect @media print)
                print.render(printContent);

            } else {
                // Fallback
                const slipArea = document.getElementById("slip_print_area");
                if (slipArea) {
                    print.render(slipArea);
                }
            }
        });

        setTimeout(() => {
            this.preview = false;
        }, 8000);
    },

    // NEW: Check if current page is the last one
    isLastPage(pageIndex) {
      return pageIndex === this.paginatedData.length - 1
    }
  }
}
</script>

<style scoped>
/* For screen testing - shows all pages stacked */
.sticker-page {
  margin-bottom: 50px;
  border: 2px dashed #aaa;
  padding: 5px;
  background: #f9f9f9;
}

/* Print styles */
@media print {
  body * {
    visibility: hidden;
  }

  .wash-slip-container,
  .wash-slip-container * {
    visibility: visible;
  }

  .wash-slip-container {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  }

  .sticker-page {
    page-break-after: always;
    border: none !important;
    margin: 0;
    padding: 0;
    background: white;
  }

  .alert,
  button {
    display: none !important;
  }
}
</style>
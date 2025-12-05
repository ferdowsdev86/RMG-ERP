<template>
    <div class="row">
        <div class="col-sm-12" id="printarea">
            <div class="panel">
                <div class="panel-body" id="report-section">
                    <div class="headline">
                        <div class="row">
                            <div class="col-sm-3" style="width: 25%; float: left">
                                <button type="button" class="btn btn-sm btn-warning hidden-print"
                                    @click="printFunction()" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Print Report" style="font-size: 14px">
                                    <i class="las la-print"></i>
                                </button>
                                <button @click="excelDownload()"
                                            type="button"
                                            class="btn btn-sm btn-success hidden-print"
                                            
                                            style="font-size: 14px"
                                        >
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                            </div>
                            <div class="col-sm-6" style="width: 50%; float: left">
                                <h4 style="
                                                margin: 4px 10px;
                                                font-weight: bold;
                                                text-align: center;
                                                text-transform: capitalize;
                                            ">
                                    Asset Monitoring Report
                                </h4>
                            </div>
                            <div class="col-md-3"></div>
                        </div>
                    </div>
                    <div class="report-section-fixed">
                        <table class="table table-bordered table-sm w-100 custom-table" border="1">
                            <thead>
                                <tr class="bg-primary text-white text-center sticky-head">
                                    <th>SL</th>
                                    <th>Major Category</th>
                                    <th>Minor Category</th>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th></th>
                                    <th>Batch No</th>
                                    <th>Serial No</th>
                                    <th>Model</th>
                                    <th>Brand</th>
                                    <th>Unit</th>
                                    <th></th>
                                    <th>Batch Item No</th>
                                    <th>Floor</th>
                                    <th>Line No</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-for="(product,i) in displayedRecords">
                                    <template v-for="(batch,j) in product.batches">
                                        <tr v-for="(item,k) in batch.items" :key="`${i}_${j}_${k}`"
                                            class="text-center">
                                            <td v-if="j===0&&k===0" :rowspan="product.qty">
                                                {{ i+1 }}</td>
                                            <td v-if="j===0&&k===0" :rowspan="product.qty">
                                                {{ product.major_category_id ? $parent.attributes.major_categories[product.major_category_id]?.name : null }}
                                            </td>
                                            <td v-if="j===0&&k===0" :rowspan="product.qty">
                                                {{ product.minor_category_id ? $parent.attributes.minor_categories[product.minor_category_id]?.name : null }}
                                            </td>
                                            <td v-if="j===0&&k===0" :rowspan="product.qty">
                                                {{ product.product_name }}</td>
                                            <td v-if="j===0&&k===0" :rowspan="product.qty">
                                                {{ product.qty }}</td>
                                            <td v-if="k===0" :rowspan="batch.items.length">
                                                {{ j+1 }}</td>
                                            <td v-if="k===0" :rowspan="batch.items.length">
                                                {{ batch.batch_no }}</td>
                                            <td v-if="k===0" :rowspan="batch.items.length">
                                                {{ batch.serial_no }}</td>
                                            <td v-if="k===0" :rowspan="batch.items.length">
                                                {{ batch.model_no }}</td>
                                            <td v-if="k===0" :rowspan="batch.items.length">
                                                {{ batch.brand }}</td>
                                            <td v-if="k===0" :rowspan="batch.items.length">
                                                {{ $parent.unit_list[batch.unit_id] }}</td>
                                            <td>{{ k+1 }}</td>
                                            <td>{{ item.asset_code }}</td>
                                            <td>{{ item.floor_id ? $parent.attributes.floors[item.floor_id]?.hr_floor_name : null }}
                                            </td>
                                            <td>{{ item.line_id ? $parent.attributes.lines[item.line_id]?.hr_line_name : null }}
                                            </td>
                                        </tr>
                                    </template>
                                </template>

                            </tbody>
                        </table>
                        <div v-if="isLoading">Loading...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import * as XLSX from "xlsx-js-style";
    export default {
        name:"AssetMonitoring",
        props: ["item", "fields"],
        data() {
            return {
                base_url: window.location.origin,
                allRecords: [], // Will be frozen after fetch
                displayedRecords: [], // Subset of records to render
                isLoading: true,
                chunkSize: 20, // Adjust based on testing (e.g., 200-1000)
                currentIndex: 0
            };
        },
        created() {
            this.allRecords = Object.freeze(this.item);
            this.loadChunk();
        },
        mounted() {
            const container = this.$el.querySelector('.report-section-fixed');
            container.addEventListener('scroll', this.handleScroll);
        },

        methods: {
            loadChunk() {
                const start = this.currentIndex;
                const end = Math.min(start + this.chunkSize, this.allRecords.length);

                // Append, don't replace
                this.displayedRecords = [
                    ...this.displayedRecords,
                    ...this.allRecords.slice(start, end)
                ];

                this.currentIndex = end;
                this.isLoading = false;
            },
            handleScroll() {
                const container = this.$el.querySelector('.report-section-fixed'); // the scrollable container
                if (container.scrollHeight - container.scrollTop - container.clientHeight < 100) {
                    if (this.currentIndex < this.allRecords.length) {
                        this.isLoading = true;
                        setTimeout(() => this.loadChunk(), 50); // small delay to prevent blocking
                    }
                }
            },
            excel() {
                var query = $.param(this.fields);
                return "/commercial/reports/builder/data?" + query +"&export=excel";
            },
            onScroll: function (event) {

            },
            printFunction() {
                let printWindow = window.open("", "PRINT", "height=600,width=800");

                printWindow.document.write(
                    "<html><head><title>" + document.title + "</title>"
                );
                printWindow.document.write("</head><body >");
                //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
                // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
                printWindow.document.write(
                    document.getElementById("printarea").innerHTML
                );
                printWindow.document.write("</body></html>");

                printWindow.document.close(); // IE >= 10
                printWindow.focus(); //  IE >= 10*/

                printWindow.print();
                printWindow.close();

                return true;
            },

           excelDownload() {
  if (!this.allRecords || !this.allRecords.length) {
    $.notify("Nothing to export", "error");
    return;
  }

  // 1. Header row (match your table columns)
  const header = [
    "SL",
    "Major Category",
    "Minor Category",
    "Item",
    "Qty",
    "",                // empty column in your table
    "Batch No",
    "Serial No",
    "Model",
    "Brand",
    "Unit",
    "",                // empty column in your table
    "Batch Item No",
    "Floor",
    "Line No"
  ];

  // 2. Build rows (array of arrays) and merges
  const aoa = [];
  aoa.push(header);
  const merges = [];

  // keep a running row index in the worksheet (0-based). Header occupies row 0,
  // so first data row index is 1.
  let rowIndex = 1;

  this.allRecords.forEach((product, prodIdx) => {
    // If product.qty is not actually the number of rows, consider computing sum of batch items.
    const productRowCount = product.qty || 0;

    let productPlaced = false;

    (product.batches || []).forEach((batch, batchIdx) => {
      const items = batch.items || [];
      const batchRowCount = items.length || 0;

      items.forEach((item, itemIdx) => {
        const row = new Array(header.length).fill("");

        // product-level values (only on first product row)
        if (!productPlaced) {
          row[0] = prodIdx + 1; // SL
          row[1] = product.major_category_id ? (this.$parent.attributes.major_categories[product.major_category_id]?.name || "") : "";
          row[2] = product.minor_category_id ? (this.$parent.attributes.minor_categories[product.minor_category_id]?.name || "") : "";
          row[3] = product.product_name || "";
          row[4] = product.qty || "";
          productPlaced = true;

          // merge product-level cells vertically if productRowCount > 1
          if (productRowCount > 1) {
            const start = rowIndex;
            const end = rowIndex + productRowCount - 1;
            for (let c = 0; c <= 4; c++) {
              merges.push({ s: { r: start, c }, e: { r: end, c } });
            }
          }
        }

        // batch-level columns only on first item of the batch (rowspan = items.length)
        if (itemIdx === 0) {
          row[6] = batch.batch_no || "";
          row[7] = batch.serial_no || "";
          row[8] = batch.model_no || "";
          row[9] = batch.brand || "";
          row[10] = (this.$parent.unit_list && this.$parent.unit_list[batch.unit_id]) ? this.$parent.unit_list[batch.unit_id] : "";

          if (batchRowCount > 1) {
            const start = rowIndex;
            const end = rowIndex + batchRowCount - 1;
            row[5] = batchIdx + 1; // batch serial (j+1)
            for (let c = 5; c <= 10; c++) merges.push({ s: { r: start, c }, e: { r: end, c } });
          } else {
            row[5] = batchIdx + 1;
          }
        }

        // per-item columns
        row[11] = itemIdx + 1;
        row[12] = item.asset_code || "";
        row[13] = item.floor_id ? (this.$parent.attributes.floors[item.floor_id]?.hr_floor_name || "") : "";
        row[14] = item.line_id ? (this.$parent.attributes.lines[item.line_id]?.hr_line_name || "") : "";

        aoa.push(row);
        rowIndex++;
      });
    });
  });

  // 3. Convert AOA -> worksheet
  const ws = XLSX.utils.aoa_to_sheet(aoa);

  // 4. Apply merges (xlsx-js-style supports same !merges format)
  if (!ws["!merges"]) ws["!merges"] = [];
  merges.forEach(m => ws["!merges"].push(m));

  // 5. Styling: center horizontally, top vertical, black thin borders, header bold
  // Make sure XLSX is imported from "xlsx-js-style"
  const range = XLSX.utils.decode_range(ws['!ref']);

  // helper border object (xlsx-js-style expects color as { rgb: "000000" })
  const thinBlack = {
    style: "thin",
    color: { rgb: "000000" }
  };

  for (let R = range.s.r; R <= range.e.r; ++R) {
    for (let C = range.s.c; C <= range.e.c; ++C) {
      const ref = XLSX.utils.encode_cell({ r: R, c: C });
      let cell = ws[ref];
      // create empty cell if missing so style applies uniformly
      if (!cell) {
        cell = { t: "s", v: "" };
        ws[ref] = cell;
      }
      cell.s = cell.s || {};

      // alignment: center horizontally, top vertically
      cell.s.alignment = {
        horizontal: "center",
        vertical: "top",
        wrapText: true
      };

      // borders: thin black on all sides
      cell.s.border = {
        top: thinBlack,
        bottom: thinBlack,
        left: thinBlack,
        right: thinBlack
      };

      // header row (row 0) - make bold and vertical center
      if (R === 0) {
        cell.s.font = Object.assign({}, cell.s.font, { bold: true });
        // header vertically center
        cell.s.alignment.vertical = "center";
      }
    }
  }

  // 6. Optional: set column widths for nicer output
  ws["!cols"] = [
    { wch: 6 },  // SL
    { wch: 20 }, // Major Category
    { wch: 20 }, // Minor Category
    { wch: 30 }, // Item
    { wch: 8 },  // Qty
    { wch: 6 },  // blank
    { wch: 14 }, // Batch No
    { wch: 14 }, // Serial No
    { wch: 14 }, // Model
    { wch: 14 }, // Brand
    { wch: 10 }, // Unit
    { wch: 6 },  // batch item index
    { wch: 18 }, // Batch Item No / asset_code
    { wch: 18 }, // Floor
    { wch: 18 }  // Line No
  ];

  // 7. Build workbook and download
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, "Asset Report");

  const filename = `asset-monitoring-report.xlsx`;
  XLSX.writeFile(wb, filename);
},


        },
    }
</script>

<style scoped>
.table th{text-align: center;}
.table th,.table td{white-space: nowrap;}
.vertical-align-top{vertical-align: top;}
.sticky-head
{
    position: sticky;
    top: 0;
    z-index: 999;
    color: black;
}
.custom-table td{
    font-size: 11px !important;
    vertical-align: top !important;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
</style>

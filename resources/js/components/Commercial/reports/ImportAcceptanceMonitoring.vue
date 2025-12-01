<template>
    <div>
        <div class="row" v-if="$parent.loader">
            <div class="col">
                <div class="panel">
                    <div class="panel-body pt-5">
                        <div class="pageload report-section-fixed">
                            <div class="animationLoading">
                                <div id="container-loader">
                                    <div id="one"></div>
                                    <div id="two"></div>
                                    <div id="three"></div>
                                </div>
                                <div id="four"></div>
                                <div id="five"></div>
                                <div id="six"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-sm-12" id="printarea">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 25%; float: left">
                                    <button type="button" class="btn btn-sm btn-warning hidden-print"
                                        @click="$parent.printDynamicReport" data-toggle="tooltip" data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                    <button @click="downloadExcel()"
                                                type="button"
                                                class="btn btn-sm btn-success hidden-print"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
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
                                        Import Acceptance Monitoring Report
                                    </h4>
                                </div>
                                <div class="col-md-3"></div>
                            </div>
                        </div>
                        <div class="report-section-fixed">
                            <table class="table table-bordered table-sm w-100" border="1">
                                <thead>
                                    <tr class="text-center">
                                    <th class="bg-primary">SL</th>
                                    <th class="bg-primary">Unit</th>
                                    <th class="bg-primary">Bank</th>
                                    <th class="bg-primary">File No.</th>
                                    <th class="bg-primary">Supplier</th>
                                    <th class="bg-primary">Country</th>
                                    <th class="bg-primary">L/C No.</th>
                                    <th class="bg-primary">L/C Date</th>
                                    <th class="bg-primary">Local/Foreign</th>
                                    <th class="bg-primary">LC Type</th>
                                    <th class="bg-primary">Item</th>
                                    <th class="bg-primary">Tenor</th>
                                    <th class="bg-primary">Payment Term</th>
                                    <th class="bg-primary">Currency</th>
                                    <th class="bg-primary">L/C Value</th>
                                    <th class="bg-primary">Bank Bill No</th>
                                    <th class="bg-primary">Acpt. Date</th>
                                    <th class="bg-primary">Due Date</th>
                                    <th class="bg-primary">Supplier Due Date</th>
                                    <th class="bg-primary">Exc. Rate</th>
                                    <th class="bg-primary">Acpt. Value</th>
                                    <th class="bg-primary">Acpt. Commission</th>
                                    <th class="bg-primary">Days Of Interest</th>
                                    <th class="bg-primary">Interest Rate</th>
                                    <th class="bg-primary">Inerest Amount</th>
                                    <th class="bg-primary">Paid Amount</th>
                                    <th class="bg-primary">Paid Date</th>
                                    <th class="bg-primary">Reimbursement Charge</th>
                                    <th class="bg-primary">B/L No</th>
                                    <th class="bg-primary">B/L Date</th>
                                    <th class="bg-primary">Shipping Mode</th>
                                    <th class="bg-primary">Value</th>
                                    <th class="bg-primary">Fab Qty</th>
                                    <th class="bg-primary">Assesment Date</th>
                                    <th class="bg-primary">Container Unstaff Date</th>
                                    <th class="bg-primary">Delivery Date</th>
                                    </tr>
                                </thead>
                            <tbody>
                                <template v-for="(record,i) in displayedRecords">
                                <tr v-for="(inv,j) in record.consignments" :key="`${i+'_'+j}`">
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length" :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ i+1 }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.unit }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.bank }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.file_no }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.supplier_name }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.country }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.lc_number }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.lc_date }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.status }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.lc_type }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.item }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.tenor }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.applicant_payment_term_at_bank }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.currency }}</td>
                                    <td style="text-align: right;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.lc_value }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.bank_bill_no }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.acceptance_date }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.due_date }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.supplier_due_date }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.exchange_rate }}</td>
                                    <td style="text-align: right;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.value }}</td>
                                    <td style="text-align: right;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.acceptance_comm }}</td>
                                    <td style="text-align: right;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.days_of_int }}</td>
                                    <td style="text-align: right;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.interest_rate }}</td>
                                    <td style="text-align: right;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.interest_amount }}</td>
                                    <td style="text-align: right;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.dad_amount }}</td>
                                    <td style="text-align: center;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.dad_date }}</td>
                                    <td style="text-align: right;" v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.reimbursement_charge }}</td>
                                   
                                    <td style="text-align: center;">{{ inv.bl_no }}</td>
                                    <td style="text-align: center;">{{ inv.bl_date }}</td>
                                    <td style="text-align: center;">{{ inv.ship_mode }}</td>
                                    <td style="text-align: right;">{{ inv.value }}</td>
                                    <td style="text-align: center;">{{ inv.fabric_qty }}</td>
                                    <td style="text-align: center;">{{ inv.assesment_date }}</td>
                                    <td style="text-align: center;">{{ inv.container_unstaff_date }}</td>
                                    <td style="text-align: center;">{{ inv.delivery_date }}</td>
                                </tr>
                                </template>
                            </tbody>
                            </table>
                            <div v-if="isLoading">Loading...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import XLSX from "xlsx-js-style";
    export default {
        name:"ImportAcceptanceMonitoring",
        props: ["item", "fields"],
        data() {
            return {
                base_url: window.location.origin,
                allRecords: [], // Will be frozen after fetch
                displayedRecords: [], // Subset of records to render
                isLoading: true,
                chunkSize: 500, // Adjust based on testing (e.g., 200-1000)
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

           downloadExcel() {
      const headers = [
        "SL","Unit","Bank","File No.","Supplier","Country","L/C No.","L/C Date","Local/Foreign","LC Type",
        "Item","Tenor","Payment Term","Currency","L/C Value","Bank Bill No","Acpt. Date","Due Date",
        "Supplier Due Date","Exc. Rate","Acpt. Value","Acpt. Commission","Days Of Interest","Interest Rate",
        "Inerest Amount","Paid Amount","Paid Date","Reimbursement Charge","B/L No","B/L Date","Shipping Mode",
        "Value","Fab Qty","Assesment Date","Container Unstaff Date","Delivery Date"
      ];

      // Build AOA (array of arrays) and compute merges for grouped rows
      const aoa = [];
      aoa.push(headers);
      const merges = [];
      let excelRowIndex = 1; // header is row 0

      const addMerge = (startRow, startCol, len) => {
        if (len > 1) {
          merges.push({
            s: { r: startRow, c: startCol },
            e: { r: startRow + len - 1, c: startCol }
          });
        }
      };

      // Build rows
      for (let i = 0; i < this.allRecords.length; i++) {
        const record = this.allRecords[i];
        const cons = Array.isArray(record.consignments) ? record.consignments : [];
        const len = Math.max(1, cons.length);

        for (let j = 0; j < len; j++) {
          const inv = cons[j] || {};
          const row = new Array(headers.length).fill("");

          if (j === 0) {
            row[0]  = i + 1;                        // SL
            row[1]  = record.unit;
            row[2]  = record.bank;
            row[3]  = record.file_no;
            row[4]  = record.supplier_name;
            row[5]  = record.country;
            row[6]  = record.lc_number;
            row[7]  = record.lc_date;
            row[8]  = record.status;
            row[9]  = record.lc_type;
            row[10] = record.item;
            row[11] = record.tenor;
            row[12] = record.applicant_payment_term_at_bank;
            row[13] = record.currency;
            row[14] = record.lc_value;
            row[15] = record.bank_bill_no;
            row[16] = record.acceptance_date;
            row[17] = record.due_date;
            row[18] = record.supplier_due_date;
            row[19] = record.exchange_rate;
            row[20] = record.value;                  // Acpt. Value
            row[21] = record.acceptance_comm;
            row[22] = record.days_of_int;
            row[23] = record.interest_rate;
            row[24] = record.interest_amount;
            row[25] = record.dad_amount;             // Paid Amount
            row[26] = record.dad_date;               // Paid Date
            row[27] = record.reimbursement_charge;
          }

          // consignment-specific columns
          row[28] = inv.bl_no ?? "";
          row[29] = inv.bl_date ?? "";
          row[30] = inv.ship_mode ?? "";
          row[31] = inv.value ?? "";
          row[32] = inv.fabric_qty ?? "";
          row[33] = inv.assesment_date ?? "";
          row[34] = inv.container_unstaff_date ?? "";
          row[35] = inv.delivery_date ?? "";

          aoa.push(row);
        }

        // Add merges for grouped columns (0..27) when multiple consignments
        if (len > 1) {
          const start = excelRowIndex;
          for (let colIndex = 0; colIndex <= 27; colIndex++) {
            addMerge(start, colIndex, len);
          }
        }

        excelRowIndex += len;
      }

      // Build worksheet & attach merges
      const ws = XLSX.utils.aoa_to_sheet(aoa);
      ws["!merges"] = merges;

      // --- Auto column width based on content (wch = approx character width) ---
      const colWidths = headers.map(() => ({ wch: 10 }));
      for (let r = 0; r < aoa.length; r++) {
        for (let c = 0; c < headers.length; c++) {
          const val = aoa[r][c] == null ? "" : String(aoa[r][c]);
          // Treat multi-byte characters slightly wider: approximate by counting bytes
          const len = val.replace(/[^\x00-\xff]/g, "MM").length;
          const preferred = Math.min(Math.max(len + 2, 10), 60); // clamp 10..60
          if (!colWidths[c].wch || preferred > colWidths[c].wch) {
            colWidths[c].wch = preferred;
          }
        }
      }
      ws["!cols"] = colWidths;

      // --- Styling to match template inline alignments ---
      // Header style
      for (let c = 0; c < headers.length; c++) {
        const addr = XLSX.utils.encode_cell({ r: 0, c });
        if (!ws[addr]) continue;
        ws[addr].s = {
          font: { bold: true, sz: 11 },
          alignment: { horizontal: "center", vertical: "center", wrapText: true },
          fill: { fgColor: { rgb: "FFB3D9FF" } } // optional header fill
        };
      }

      // Columns that were center / right in your template
      const centerCols = [
        0,1,2,3,4,5,6,7,8,9,10,11,12,13,15,16,17,18,19,26,28,29,30,32,33,34,35
      ];
      const rightCols = [
        14,20,21,22,23,24,25,27,31
      ];

      // Apply alignment and wrapText for each data cell
      const totalRows = aoa.length;
      for (let r = 1; r < totalRows; r++) {
        for (let c = 0; c < headers.length; c++) {
          const addr = XLSX.utils.encode_cell({ r, c });
          const cell = ws[addr];
          if (!cell) continue;
          cell.s = cell.s || {};
          cell.s.alignment = cell.s.alignment || {};

          if (centerCols.includes(c)) {
            cell.s.alignment.horizontal = "center";
          } else if (rightCols.includes(c)) {
            cell.s.alignment.horizontal = "right";
          } else {
            cell.s.alignment.horizontal = "left";
          }
          cell.s.alignment.vertical = "center";
          // keep wrapText true for long text except numeric right-aligned cells
          cell.s.alignment.wrapText = !rightCols.includes(c);
        }
      }

      // Ensure merged top-left cells have proper alignment (mirrors column mapping)
      for (let m = 0; m < merges.length; m++) {
        const merge = merges[m];
        const topLeftAddr = XLSX.utils.encode_cell({ r: merge.s.r, c: merge.s.c });
        const topCell = ws[topLeftAddr];
        if (!topCell) continue;
        topCell.s = topCell.s || {};
        topCell.s.alignment = topCell.s.alignment || {};
        if (centerCols.includes(merge.s.c)) {
          topCell.s.alignment.horizontal = "center";
        } else if (rightCols.includes(merge.s.c)) {
          topCell.s.alignment.horizontal = "right";
        } else {
          topCell.s.alignment.horizontal = "left";
        }
        topCell.s.alignment.vertical = "center";
        topCell.s.alignment.wrapText = !rightCols.includes(merge.s.c);
      }

      // Coerce numeric-like values in rightCols to numbers and apply format
      for (let r = 1; r < totalRows; r++) {
        for (let k = 0; k < rightCols.length; k++) {
          const c = rightCols[k];
          const addr = XLSX.utils.encode_cell({ r, c });
          const cell = ws[addr];
          if (!cell) continue;
          const raw = cell.v;
          if (raw !== null && raw !== undefined && raw !== "") {
            const cleaned = typeof raw === "string" ? raw.replace(/,/g, "") : raw;
            if (!isNaN(Number(cleaned))) {
              cell.v = Number(cleaned);
              cell.t = "n";
              cell.s = cell.s || {};
              cell.s.numFmt = "#,##0.00";
            }
          }
        }
      }

      // Create workbook and write file
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, "Import Acceptance Monitoring");
      XLSX.writeFile(wb, "ImportAcceptanceMonitoring.xlsx");
    },
            numberFormat(value)
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(value);
            },
            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            }
        },
    }
</script>

<style scoped>
.table th{text-align: center;}
.table th,.table td{white-space: nowrap;}
.vertical-align-top{vertical-align: top;}
</style>

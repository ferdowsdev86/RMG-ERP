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
                                    <button @click="downloadExcel()" target="_blank"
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
                                        Import Oustanding Report
                                    </h4>
                                    <h6 style="margin: 4px 10px; font-weight: bold; text-align: center;text-transform: capitalize;">
                                        <span class="text-primary">Total Acpt. Value: {{ numberFormat($parent.getData.total_value) }}</span>
                                    &nbsp;&nbsp;&nbsp; |&nbsp;&nbsp;&nbsp; 
                                     <span class="text-success">Total Paid: {{ numberFormat($parent.getData.total_paid) }} &nbsp;&nbsp;&nbsp;</span>
                                    |&nbsp;&nbsp;&nbsp;
                                      <span class="text-danger">  Total Oustanding: {{ numberFormat($parent.getData.total_outstanding) }}</span>
                                    </h6>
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
                                    <td v-if="j===0" :rowspan="record.consignments.length" :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ i+1 }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.unit }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.bank }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.file_no }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.supplier_name }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.country }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.lc_number }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.lc_date }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.status }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.lc_type }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.item }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.tenor }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.applicant_payment_term_at_bank }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.currency }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.lc_value }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.bank_bill_no }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.acceptance_date }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.due_date }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.supplier_due_date }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.exchange_rate }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.value }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.acceptance_comm }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.days_of_int }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.interest_rate }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.interest_amount }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.dad_amount }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.dad_date }}</td>
                                    <td v-if="j===0" :rowspan="record.consignments.length"  :class="record.consignments.length > 1 ? 'vertical-align-top':''">{{ record.reimbursement_charge }}</td>
                                   
                                    <td>{{ inv.bl_no }}</td>
                                    <td>{{ inv.bl_date }}</td>
                                    <td>{{ inv.ship_mode }}</td>
                                    <td>{{ inv.value }}</td>
                                    <td>{{ inv.fabric_qty }}</td>
                                    <td>{{ inv.assesment_date }}</td>
                                    <td>{{ inv.container_unstaff_date }}</td>
                                    <td>{{ inv.delivery_date }}</td>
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
        name:"ImportOutstanding",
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
        // mounted() {
        //     this.scrollInterval = setInterval(() => {
        //         const container = this.$el.querySelector('.report-section-fixed');
        //         if (container &&
        //             container.scrollHeight - container.scrollTop - container.clientHeight < 100 &&
        //             this.currentIndex < this.allRecords.length
        //         ) {
        //             this.isLoading = true;
        //             this.loadChunk(); // load immediately instead of waiting for scroll
        //         }
        //     }, 200); // check every 200ms
        // },

        // beforeDestroy() {
        //     clearInterval(this.scrollInterval);
        // },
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
    "SL","Unit","Bank","File No.","Supplier","Country","L/C No.","L/C Date",
    "Local/Foreign","LC Type","Item","Tenor","Payment Term","Currency","L/C Value",
    "Bank Bill No","Acpt. Date","Due Date","Supplier Due Date","Exc. Rate",
    "Acpt. Value","Acpt. Commission","Days Of Interest","Interest Rate","Inerest Amount",
    "Paid Amount","Paid Date","Reimbursement Charge","B/L No","B/L Date",
    "Shipping Mode","Value","Fab Qty","Assesment Date","Container Unstaff Date","Delivery Date"
  ];

  const totalCols = headers.length;

  // Build rows: title (full length), totals (full length), header (full length)
  const rows = [];

  // Title row (fill to totalCols)
  const titleRow = Array(totalCols).fill("");
  titleRow[0] = "Import Oustanding Report";
  rows.push(titleRow);

  // Totals values from parent (fallback to empty string)
  const totalValue = (this.$parent && this.$parent.getData) ? this.numberFormat(this.$parent.getData.total_value) : "";
  const totalPaid = (this.$parent && this.$parent.getData) ? this.numberFormat(this.$parent.getData.total_paid) : "";
  const totalOutstanding = (this.$parent && this.$parent.getData) ? this.numberFormat(this.$parent.getData.total_outstanding) : "";

  // Place totals at 3 positions: left, middle, right (full-length row)
  const totalsRow = Array(totalCols).fill("");
  const leftIndex = 0;
  const midIndex = Math.floor(totalCols / 3);
  const rightIndex = Math.floor((totalCols * 2) / 3);
  totalsRow[leftIndex] = `Total Acpt. Value: ${totalValue}`;
  totalsRow[midIndex] = `Total Paid: ${totalPaid}`;
  totalsRow[rightIndex] = `Total Oustanding: ${totalOutstanding}`;
  rows.push(totalsRow);

  // Header row
  rows.push(headers);

  // collect merges for record-level rowspans in data part
  const recordLevelMerges = [];

  // Data rows start at row index 3 (0-based)
  let dataRowIndex = 3;

  (this.allRecords || []).forEach((record, recIndex) => {
    const cons = (record.consignments && record.consignments.length) ? record.consignments : [ {} ];
    const start = dataRowIndex;
    const end = dataRowIndex + cons.length - 1;

    cons.forEach((inv, j) => {
      const recordFields = [
        recIndex + 1,
        record.unit ?? "",
        record.bank ?? "",
        record.file_no ?? "",
        record.supplier_name ?? "",
        record.country ?? "",
        record.lc_number ?? "",
        record.lc_date ?? "",
        record.status ?? "",
        record.lc_type ?? "",
        record.item ?? "",
        record.tenor ?? "",
        record.applicant_payment_term_at_bank ?? "",
        record.currency ?? "",
        record.lc_value ?? "",
        record.bank_bill_no ?? "",
        record.acceptance_date ?? "",
        record.due_date ?? "",
        record.supplier_due_date ?? "",
        record.exchange_rate ?? "",
        record.value ?? "",
        record.acceptance_comm ?? "",
        record.days_of_int ?? "",
        record.interest_rate ?? "",
        record.interest_amount ?? "",
        record.dad_amount ?? "",
        record.dad_date ?? "",
        record.reimbursement_charge ?? ""
      ];

      const leftPart = (j === 0) ? [...recordFields] : Array(recordFields.length).fill("");
      const consignmentPart = [
        inv.bl_no ?? "",
        inv.bl_date ?? "",
        inv.ship_mode ?? "",
        inv.value ?? "",
        inv.fabric_qty ?? "",
        inv.assesment_date ?? "",
        inv.container_unstaff_date ?? "",
        inv.delivery_date ?? ""
      ];

      const row = leftPart.concat(consignmentPart);
      rows.push(row);
      dataRowIndex++;
    });

    // add merges for fields that should have rowspan (if multiple consignments)
    if (cons.length > 1) {
      const blNoColIndex = headers.indexOf("B/L No"); // index where consignment columns begin
      const lastRecordColIndex = blNoColIndex - 1;
      for (let c = 0; c <= lastRecordColIndex; c++) {
        recordLevelMerges.push({
          s: { r: start, c },
          e: { r: end, c }
        });
      }
    }
  });

  // create worksheet from rows
  const ws = XLSX.utils.aoa_to_sheet(rows);

  // prepare merges: title merge across all columns
  ws["!merges"] = ws["!merges"] || [];
  ws["!merges"].push({
    s: { r: 0, c: 0 },
    e: { r: 0, c: totalCols - 1 }
  });

  // totals merges into thirds (use the same indices used to place totals)
  const firstEnd = midIndex - 1;
  const secondEnd = rightIndex - 1;
  ws["!merges"].push({ s: { r: 1, c: leftIndex }, e: { r: 1, c: firstEnd } });
  ws["!merges"].push({ s: { r: 1, c: midIndex }, e: { r: 1, c: secondEnd } });
  ws["!merges"].push({ s: { r: 1, c: rightIndex }, e: { r: 1, c: totalCols - 1 } });

  // apply record-level merges
  if (recordLevelMerges.length) ws["!merges"] = ws["!merges"].concat(recordLevelMerges);

  // column widths
  ws["!cols"] = headers.map(h => ({ wch: Math.max(12, h.length + 2) }));

  // Title style (row 0)
  const titleCellAddr = XLSX.utils.encode_cell({ r: 0, c: 0 });
  if (ws[titleCellAddr]) {
    ws[titleCellAddr].s = {
      font: { name: "Calibri", sz: 14, bold: true },
      alignment: { horizontal: "center", vertical: "center" }
    };
  }

  // Totals styles (apply to left-most cell in each merged region)
  const totalStyleLeftCells = [ leftIndex, midIndex, rightIndex ];
  const totalStyles = [
    { font: { bold: true, color: { rgb: "FF089BAB" } }, alignment: { horizontal: "center", vertical: "center" } }, // blue-ish
    { font: { bold: true, color: { rgb: "FF008000" } }, alignment: { horizontal: "center", vertical: "center" } }, // green
    { font: { bold: true, color: { rgb: "FFB22222" } }, alignment: { horizontal: "center", vertical: "center" } }  // red
  ];
  totalStyleLeftCells.forEach((c, idx) => {
    const addr = XLSX.utils.encode_cell({ r: 1, c });
    if (ws[addr]) ws[addr].s = totalStyles[idx] || totalStyles[0];
  });

  // Header style (row 2)
  const headerStyle = {
    font: { bold: true, color: { rgb: "FFFFFFFF" } },
    fill: { fgColor: { rgb: "FF089BAB" } }, // your #089bab
    alignment: { horizontal: "center", vertical: "center" },
    border: {
      top: { style: "thin", color: { rgb: "FF000000" } },
      bottom: { style: "thin", color: { rgb: "FF000000" } },
      left: { style: "thin", color: { rgb: "FF000000" } },
      right: { style: "thin", color: { rgb: "FF000000" } }
    }
  };
  for (let c = 0; c < totalCols; c++) {
    const addr = XLSX.utils.encode_cell({ r: 2, c });
    if (!ws[addr]) ws[addr] = { t: "s", v: headers[c] };
    ws[addr].s = headerStyle;
  }

  // Basic body styling for data rows (row >= 3)
  const totalRows = rows.length;
  for (let r = 3; r < totalRows; r++) {
    for (let c = 0; c < totalCols; c++) {
      const addr = XLSX.utils.encode_cell({ r, c });
      const cell = ws[addr];
      if (!cell) continue;
      cell.s = cell.s || {};
      cell.s.font = cell.s.font || { name: "Calibri", sz: 11 };
      cell.s.alignment = cell.s.alignment || { vertical: "center", horizontal: typeof cell.v === "number" ? "right" : "left", wrapText: true };
      cell.s.border = cell.s.border || {
        top: { style: "thin", color: { rgb: "FF000000" } },
        bottom: { style: "thin", color: { rgb: "FF000000" } },
        left: { style: "thin", color: { rgb: "FF000000" } },
        right: { style: "thin", color: { rgb: "FF000000" } }
      };
    }
  }

  // write workbook
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, "Report");
  XLSX.writeFile(wb, "Import-Outstanding.xlsx");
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

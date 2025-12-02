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
                                        Cash Incentive Monitoring Report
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
                                    <th class="bg-primary">Buyer</th>
                                    <th class="bg-primary">Exp No.</th>
                                    <th class="bg-primary">Country</th>
                                    <th class="bg-primary">Invoice No.</th>
                                    <th class="bg-primary">Invoice Value ($)</th>
                                    <th class="bg-primary">Realization Value ($)</th>
                                    <th class="bg-primary">Fread Value ($)</th>
                                    <th class="bg-primary">Insurance Value ($)</th>
                                    <th class="bg-primary">Realization Date</th>
                                    <th class="bg-primary">Shipment Date</th>
                                    <th class="bg-primary">Net FOB Value ($)</th>
                                    <th class="bg-primary">Cash Incentive %</th>
                                    <th class="bg-primary">Incentive Amount ($)</th>
                                    <th class="bg-primary">Application Amoun ($)t</th>
                                    <th class="bg-primary">Application Date</th>
                                    <th class="bg-primary">Differents Amount ($)</th>
                                    <th class="bg-primary">Certificate Received Amount (৳)</th>
                                    <th class="bg-primary">Certificate Received Date</th>
                                    <th class="bg-primary">Fund Credit Date</th>
                                    <th class="bg-primary">Audit Firm</th>
                                    <th class="bg-primary">Status</th>
                                    </tr>
                                </thead>
                            <tbody>
                                <tr class="table-warning sticky-head2">
                                    <th colspan="8" style="text-align: right;"><b>Total</b></th>
                                    <th style="text-align: right;">{{ item.total_invoice_value }}</th>
                                    <th style="text-align: right;">{{ item.total_rim_value }}</th>
                                    <th style="text-align: right;">{{ item.total_fread_value }}</th>
                                    <th style="text-align: right;">{{ item.total_insurance_value }}</th>
                                    <th colspan="2"></th>
                                    <th style="text-align: right;">{{ item.total_net_fob_value }}</th>
                                    <th></th>
                                    <th style="text-align: right;">{{ item.otal_incentive_value }}</th>
                                    <th style="text-align: right;">{{ item.total_application_amount }}</th>
                                    <th></th>
                                    <th style="text-align: right;">{{ item.total_diiferents_amount }}</th>
                                    <th style="text-align: right;">{{ item.total_certificate_rcv_amount_bdt }}</th>
                                    <th colspan="4"></th>
                                </tr>
                                <template v-for="(record,i) in displayedRecords">
                                    <tr v-for="(inv,j) in Object.values(record)" :key="`${i+'_'+j}`">
                                        <td v-if="j===0" :rowspan="Object.values(record).length" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ i+1 }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.unit }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.bank }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.file_no }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.buyer }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.exp_no }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.country }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.invoice_no }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.invoice_value }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.rim_value }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.fread_amount }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.insurance_amount }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.rdt }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: center;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.vsl_sail }}</td>
                                        <td v-if="j===0" :rowspan="Object.values(record).length" style="text-align: right;" :style="Object.values(record).length > 1 ? 'vertical-align:top;':''">{{ inv.net_fob_value }}</td>
                                    
                                        <td style="text-align: center;">{{ inv.incentive_type }}</td>
                                        <td style="text-align: right;">{{ inv.incentive_value }}</td>
                                        <td style="text-align: right;">{{ inv.application_amount }}</td>
                                        <td style="text-align: center;">{{ inv.application_date }}</td>
                                        <td style="text-align: right;">{{ inv.diiferents_amount }}</td>
                                        <td style="text-align: right;">{{ inv.certificate_rcv_amount_bdt }}</td>
                                        <td style="text-align: center;">{{ inv.certificate_rcv_date }}</td>
                                        <td style="text-align: center;">{{ inv.fund_credit_date }}</td>
                                        <td style="text-align: center;">{{ inv.audit_firm }}</td>
                                        <td style="text-align: center;">{{ inv.status }}</td>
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
import * as XLSX from "xlsx";
    export default {
        name:"CashIncentiveMonitoring",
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
            this.allRecords = Object.freeze(this.item.invoices);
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
      const wb = XLSX.utils.book_new();

      // 1️⃣ Table headers
      const headers = [
        "SL","Unit","Bank","File No.","Buyer","Exp No.","Country","Invoice No",
        "Invoice Value ($)","Realization Value ($)","Fread Value ($)","Insurance Value ($)","Realization Date","Shipment Date","Net FOB Value ($)",
        "Cash Incentive %","Incentive Amount ($)","Application Amount ($)","Application Date",
        "Differents Amount ($)","Certificate Received Amount (৳)","Certificate Received Date",
        "Fund Credit Date","Audit Firm","Status"
      ];

      const wsData = [headers];

      // 2️⃣ Add total row first (optional, like your table)
      wsData.push([
        "", "", "", "", "", "", "", "Total",
        this.item.total_invoice_value,
        this.item.total_rim_value,
        this.item.total_fread_value,
        this.item.total_insurance_value,
        "", "",
        this.item.total_net_fob_value,
        "",
        this.item.otal_incentive_value,
        this.item.total_application_amount,
        "",
        this.item.total_diiferents_amount,
        this.item.total_certificate_rcv_amount_bdt,
        "", "", "", ""
      ]);

      // 3️⃣ Flatten allRecords (item.invoices) for Excel
      this.item.invoices.forEach((record, i) => {
        Object.values(record).forEach((inv, j) => {
            wsData.push([
            i + 1,                      // SL
            inv.unit,                    // Unit
            inv.bank,                    // Bank
            inv.file_no,                 // File No.
            inv.buyer,                   // Buyer
            inv.exp_no,                  // Exp No.
            inv.country,                 // Country
            inv.invoice_no,              // Invoice No.
            inv.invoice_value,           // Invoice Value
            inv.rim_value,               // Realization Value
            inv.fread_amount,               // Fread Value
            inv.insurance_amount,               // Insurance Value
            inv.rdt,                     // Realization Date
            inv.vsl_sail,                // Shipment Date
            inv.net_fob_value,           // Net FOB Value
            inv.incentive_type,          // Cash Incentive %
            inv.incentive_value,         // Incentive Amount
            inv.application_amount,      // Application Amount
            inv.application_date,        // Application Date
            inv.diiferents_amount,       // Differents Amount
            inv.certificate_rcv_amount_bdt, // Certificate Received Amount
            inv.certificate_rcv_date,    // Certificate Received Date
            inv.fund_credit_date,        // Fund Credit Date
            inv.audit_firm,              // Audit Firm
            inv.status                   // Status
            ]);
        });
        });

      // 4️⃣ Convert array to worksheet
      const ws = XLSX.utils.aoa_to_sheet(wsData);

      // 5️⃣ Append worksheet to workbook
      XLSX.utils.book_append_sheet(wb, ws, "Cash Incentive");

      // 6️⃣ Export Excel
      XLSX.writeFile(wb, "cash-incentive-monitoring.xlsx");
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
.sticky-head2{
    position: sticky;
    top: 30px;
    z-index: 999;
}
</style>

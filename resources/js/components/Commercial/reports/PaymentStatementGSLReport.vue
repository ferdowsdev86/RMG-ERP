<template>
    <div>
        <!-- Your header buttons and title (unchanged) -->
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div class="col-sm-3" style="width: 50%; float: left">
                                    <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printTable()" title="Print Report" style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-primary hidden-print" @click="downloadExcel()" title="Word File Download" style="font-size: 14px">
                                        <i class="fa fa-file-excel-o"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <h4 class="text-center">PAYMENT STATEMENT OF GREAT SYNERGY LTD</h4>
                        <hr />
                        <div class="report-gsp-fixed" id="printArea" style="margin: 0 auto; border: 1px solid #efefef; padding-left: 5mm; padding-right: 5mm;">
                            <div class="col" id="brac-bank-first-page" style="padding-top: 0px; padding-bottom: 0px;">
                                <div class="row fixed-a4-height" id="firstPageOnly">
                                    <div class="col">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th colspan="16" class="text-center">PAYMENT STATEMENT OF GREAT SYNERGY LTD VALUE DATE:</th>
                                                </tr>
                                                <tr>
                                                    <th rowspan="2">TRANSACTION #</th>
                                                    <th rowspan="2">TRANSACTION DATE</th>
                                                    <th rowspan="2">INV</th>
                                                    <th rowspan="2">PO</th>
                                                    <th rowspan="2">QTY</th>
                                                    <th rowspan="2">U. PRICE</th>
                                                    <th rowspan="2">ORIGINAL PO VALUE</th>
                                                    <th rowspan="2">SPECIAL PROGRAM 2.5%</th>
                                                    <th rowspan="2">PLI (PRODUCT LIABILITY INSURANCE) 0.5%</th>
                                                    <th rowspan="2">SPECIAL HANDLING FEE</th>
                                                    <th rowspan="2">OTHER CHARGES</th>
                                                    <th rowspan="2">DEBIT NOTE</th>
                                                    <th rowspan="2">DISCOUNT N30X.01</th>
                                                    <th rowspan="2">NET GS FOB VALUE</th>
                                                    <th rowspan="2">CEI FOB VALUE</th>
                                                    <th rowspan="2">GS COMMISSION</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(row, r) in data" :key="r">
                                                    <td>{{ r + 1 }}</td>
                                                    <td v-if="r === 0" :rowspan="data.length">HSBC</td>
                                                    <td nowrap>{{ row.invoice_no }}</td>
                                                    <td>{{ row.po }}</td>
                                                    <td nowrap class="text-right">{{ row.qty }} Pcs</td>
                                                    <td class="text-right">{{ '$' + numberFormat(row.gs_unit_price, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(row.gs_value, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(row.sp_value, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(row.pli_value, 2) }}</td>

                                                    <!-- Editable SHF -->
                                                    <td class="text-right editable shf" @click="editCell(r, 'shf_value', $event)">
                                                        {{ '$' + numberFormat(row.shf_value || 0, 2) }}
                                                    </td>

                                                    <!-- Editable OC -->
                                                    <td class="text-right editable oc" @click="editCell(r, 'oc_value', $event)">
                                                        {{ '$' + numberFormat(row.oc_value || 0, 2) }}
                                                    </td>

                                                    <!-- Editable DN -->
                                                    <td class="text-right editable dn" @click="editCell(r, 'dn_value', $event)">
                                                        {{ '$' + numberFormat(row.dn_value || 0, 2) }}
                                                    </td>

                                                    <td class="text-right"></td> <!-- Discount -->

                                                    <!-- NET GS FOB VALUE - NOW CALCULATED LIVE -->
                                                    <td class="text-right">
                                                        {{ '$' + numberFormat(calculateNetGsFob(row), 2) }}
                                                    </td>

                                                    <!-- CEI FOB VALUE -->
                                                    <td class="text-right">{{ '$' + numberFormat(row.value || 0, 2) }}</td>

                                                    <!-- GS COMMISSION - NOW CALCULATED LIVE -->
                                                    <td class="text-right">
                                                        {{ '$' + numberFormat(calculateGsCommission(row), 2) }}
                                                    </td>
                                                </tr>

                                                <!-- Total Row -->
                                                <tr class="font-weight-bold bg-light">
                                                    <td colspan="4" class="text-center">TOTAL</td>
                                                    <td class="text-right">{{ totalQty }} Pcs</td>
                                                    <td></td>
                                                    <td class="text-right">{{ '$' + numberFormat(totalOriginalValue, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(totalSpecialProgram, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(totalPLI, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(totalHandlingFee, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(totalOtherCharges, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(totalDebitNote, 2) }}</td>
                                                    <td></td>
                                                    <td class="text-right">{{ '$' + numberFormat(totalNetGSFOB, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(totalCEIFOB, 2) }}</td>
                                                    <td class="text-right">{{ '$' + numberFormat(totalGSCommission, 2) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import * as XLSX from 'xlsx';
export default {
    name: "PaymentStatementGSLReport",
    props: {
        data: {
            type: Array,
            required: true,
            default: () => []
        }
    },

    data() {
        return {
            base_url: window.location.origin,
        };
    },

    created() {
        $(".app-loader").hide();
    },

    computed: {
        // Row-level calculated values (automatically update on edit)
        processedData() {
            return this.data.map(row => {
                const originalValue = parseFloat(row.gs_value || 0);
                const sp = parseFloat(row.sp_value || 0);
                const pli = parseFloat(row.pli_value || 0);
                const shf = parseFloat(row.shf_value || 0);
                const oc = parseFloat(row.oc_value || 0);
                const ceiFob = parseFloat(row.value || 0);

                const netGsFob = originalValue - (sp + pli + shf + oc);
                const gsCommission = netGsFob - ceiFob;

                return {
                    ...row,
                    netGsFobValue: netGsFob,
                    gsCommission: gsCommission
                };
            });
        },

        // Totals (based on processed data)
        totalQty() {
            return this.processedData.reduce((sum, row) => sum + parseFloat(row.qty || 0), 0);
        },
        totalOriginalValue() {
            return this.processedData.reduce((sum, row) => sum + parseFloat(row.gs_value || 0), 0);
        },
        totalSpecialProgram() {
            return this.processedData.reduce((sum, row) => sum + parseFloat(row.sp_value || 0), 0);
        },
        totalPLI() {
            return this.processedData.reduce((sum, row) => sum + parseFloat(row.pli_value || 0), 0);
        },
        totalHandlingFee() {
            return this.processedData.reduce((sum, row) => sum + parseFloat(row.shf_value || 0), 0);
        },
        totalOtherCharges() {
            return this.processedData.reduce((sum, row) => sum + parseFloat(row.oc_value || 0), 0);
        },
        totalDebitNote() {
            return this.processedData.reduce((sum, row) => sum + parseFloat(row.dn_value || 0), 0);
        },
        totalNetGSFOB() {
            return this.processedData.reduce((sum, row) => sum + row.netGsFobValue, 0);
        },
        totalCEIFOB() {
            return this.processedData.reduce((sum, row) => sum + parseFloat(row.value || 0), 0);
        },
        totalGSCommission() {
            return this.processedData.reduce((sum, row) => sum + row.gsCommission, 0);
        }
    },

    methods: {

        // Calculate NET GS FOB VALUE for a row
        calculateNetGsFob(row) {
            const original = parseFloat(row.gs_value || 0);
            const sp = parseFloat(row.sp_value || 0);
            const pli = parseFloat(row.pli_value || 0);
            const shf = parseFloat(row.shf_value || 0);
            const oc = parseFloat(row.oc_value || 0);

            return original - (sp + pli + shf + oc);
        },

        // Calculate GS COMMISSION for a row
        calculateGsCommission(row) {
            const netFob = this.calculateNetGsFob(row);
            const ceiFob = parseFloat(row.value || 0);

            return netFob - ceiFob;
        },

        editCell(index, field, event) {
            const td = event.currentTarget;
            const currentValue = this.data[index][field] || 0;

            if (td.querySelector('input')) return;

            const input = document.createElement('input');
            input.type = 'number';
            input.step = '0.01';
            input.value = currentValue;
            input.style.width = '100%';
            input.style.textAlign = 'right';
            input.style.border = '2px solid #007bff';
            input.style.padding = '4px';
            input.style.fontSize = '12px';

            td.innerHTML = '';
            td.appendChild(input);
            input.focus();
            input.select();

            const save = () => {
                const newValue = parseFloat(input.value) || 0;
                this.$set(this.data[index], field, newValue);
                td.innerHTML = '$' + this.numberFormat(newValue, 2);
            };

            input.addEventListener('blur', save);
            input.addEventListener('keyup', (e) => {
                if (e.key === 'Enter') input.blur();
                if (e.key === 'Escape') {
                    td.innerHTML = '$' + this.numberFormat(currentValue, 2);
                }
            });
        },

        // NEW: Print only the table
        printTable() {
            const printContent = document.getElementById('printArea').innerHTML;
            const originalContent = document.body.innerHTML;

            document.body.innerHTML = `
                <html>
                    <head><title>Payment Statement</title></head>
                    <body onload="window.print(); window.close();">
                        ${printContent}
                    </body>
                </html>
            `;
            window.print();
            document.body.innerHTML = originalContent;
            this.$nextTick(() => this.$forceUpdate());
        },

        // NEW: Download Excel
        downloadExcel() {
            // Create workbook and worksheet
            const wb = XLSX.utils.book_new();

            // Prepare data as array of arrays
            const tableData = [
                // Main Title - merged and bold
                ["PAYMENT STATEMENT OF GREAT SYNERGY LTD VALUE DATE:"],
                [], // empty row for spacing
                [
                    "TRANSACTION #", "TRANSACTION DATE", "INV", "PO", "QTY", "U. PRICE",
                    "ORIGINAL PO VALUE", "SPECIAL PROGRAM 2.5%", "PLI 0.5%",
                    "SPECIAL HANDLING FEE", "OTHER CHARGES", "DEBIT NOTE",
                    "DISCOUNT N30X.01", "NET GS FOB VALUE", "CEI FOB VALUE", "GS COMMISSION"
                ]
            ];

            // Add data rows
            this.data.forEach((row, i) => {
                tableData.push([
                    i + 1,
                    i === 0 ? "HSBC" : "",
                    row.invoice_no || '',
                    row.po || '',
                    (row.qty || 0) + " Pcs",
                    parseFloat(row.gs_unit_price || 0),
                    parseFloat(row.gs_value || 0),
                    parseFloat(row.sp_value || 0),
                    parseFloat(row.pli_value || 0),
                    parseFloat(row.shf_value || 0),
                    parseFloat(row.oc_value || 0),
                    parseFloat(row.dn_value || 0),
                    "", // Discount
                    this.calculateNetGsFob(row),
                    parseFloat(row.value || 0),
                    this.calculateGsCommission(row)
                ]);
            });

            // Add total row
            tableData.push([
                "TOTAL", "", "", "", this.totalQty + " Pcs", "",
                this.totalOriginalValue,
                this.totalSpecialProgram,
                this.totalPLI,
                this.totalHandlingFee,
                this.totalOtherCharges,
                this.totalDebitNote,
                "",
                this.totalNetGSFOB,
                this.totalCEIFOB,
                this.totalGSCommission
            ]);

            // Create worksheet
            const ws = XLSX.utils.aoa_to_sheet(tableData);

            // Define column widths (optional - makes it look better)
            ws['!cols'] = [
                { wch: 12 }, // TRANSACTION #
                { wch: 18 }, // DATE
                { wch: 15 }, // INV
                { wch: 20 }, // PO
                { wch: 12 }, // QTY
                { wch: 12 }, // U. PRICE
                { wch: 16 }, // ORIGINAL VALUE
                { wch: 16 }, // SP
                { wch: 12 }, // PLI
                { wch: 16 }, // SHF
                { wch: 16 }, // OC
                { wch: 12 }, // DN
                { wch: 12 }, // DISCOUNT
                { wch: 16 }, // NET GS FOB
                { wch: 16 }, // CEI FOB
                { wch: 16 }  // GS COMMISSION
            ];

            // Merge title cell (A1 to P1)
            ws['!merges'] = [
                { s: { r: 0, c: 0 }, e: { r: 0, c: 15 } } // Merge first row across all columns
            ];

            // Styling object
            const boldCenter = {
                font: { bold: true },
                alignment: { horizontal: "center", vertical: "center" }
            };

            const headerStyle = {
                font: { bold: true, color: { rgb: "FFFFFF" } },
                fill: { fgColor: { rgb: "366092" } }, // Dark blue background
                alignment: { horizontal: "center" },
                border: {
                    top: { style: "thin" },
                    bottom: { style: "thin" },
                    left: { style: "thin" },
                    right: { style: "thin" }
                }
            };

            const totalStyle = {
                font: { bold: true },
                fill: { fgColor: { rgb: "E2E2E2" } },
                alignment: { horizontal: "right" }
            };

            const numberStyle = {
                alignment: { horizontal: "right" },
                border: {
                    top: { style: "thin" },
                    bottom: { style: "thin" },
                    left: { style: "thin" },
                    right: { style: "thin" }
                }
            };

            // Apply styles
            const range = XLSX.utils.decode_range(ws['!ref']);

            for (let R = range.s.r; R <= range.e.r; ++R) {
                for (let C = range.s.c; C <= range.e.c; ++C) {
                    const cell_address = { c: C, r: R };
                    const cell_ref = XLSX.utils.encode_cell(cell_address);

                    if (!ws[cell_ref]) continue;

                    if (R === 0) {
                        // Title row
                        ws[cell_ref].s = boldCenter;
                        ws[cell_ref].s.font.sz = 14;
                    } else if (R === 2) {
                        // Header row
                        ws[cell_ref].s = headerStyle;
                    } else if (R === range.e.r) {
                        // Total row
                        ws[cell_ref].s = totalStyle;
                    } else {
                        // Data rows - add borders and right align numbers
                        ws[cell_ref].s = numberStyle;
                    }
                }
            }

            // Add worksheet to workbook
            XLSX.utils.book_append_sheet(wb, ws, "Payment Statement");

            // Download
            XLSX.writeFile(wb, "Payment_Statement_Great_Synergy_Ltd.xlsx");
        }
    }
}
</script>

<style scoped>
.editable {
    cursor: pointer;
    background-color: #f8f9fa !important;
    transition: background-color 0.2s;
}
.editable:hover {
    background-color: #e3f2fd !important;
}
.font-weight-bold { font-weight: bold !important; }
.bg-light { background-color: #f8f9fa !important; }
@media print { .hidden-print { display: none !important; } }
</style>
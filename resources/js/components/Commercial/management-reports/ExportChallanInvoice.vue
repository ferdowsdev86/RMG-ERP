<template>                                           
    <div class="panel">
        <div class="panel-body " id="report-section">
            <div class="headline">
                <table class="table table-borderless table-sm" style="width:100%;">
                    <tbody>
                        <tr>
                            <td :colspan="13" style="text-align: center;padding: 0;position: relative;">
                                <div style="position: absolute;top: 0;left: 0;">
                                    <button type="button"
                                    class="btn btn-sm btn-warning mr-2 hidden-print"
                                    @click="printReport"><i
                                        class="fa fa-print"></i></button>
                                <button type="button"
                                    class="btn btn-sm btn-success mr-2 hidden-print"
                                    @click="excelDownload"><i
                                        class="fa fa-file-excel-o"></i></button>
                                </div>
                                <h5 class="report_name"
                                    style="font-weight:bold;margin: 0;">Export {{ report_data.type }} Report
                                </h5>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>
            <div class="report-section-fixed pb-0">
                <table class="table table-bordered table-hover table-sm custom-table" border="1" style="width:100%;">
                    <thead>
                            <tr class="sticky-head">
                                <th class="text-center bg-primary" rowspan="2" style="vertical-align: middle;">{{ report_data.unit_type }}</th>
                                <th class="text-center bg-primary" rowspan="2" style="vertical-align: middle;">Buyer</th>
                                <template v-if="report_data.months.length > 0">
                                    <th colspan="2" class="text-center bg-primary"  style="vertical-align: top;" v-for="(month,i) in report_data.months" :key="i"><i class="fa fa-calendar" aria-hidden="true"></i> {{ month.month_year }}</th>
                                </template>
                                <th colspan="2" class="text-center bg-primary"  style="vertical-align: top;">Sub Total</th>
                            </tr>
                            <tr class="sticky-head-bottom">
                                <template v-if="report_data.months.length > 0">
                                    <template v-for="(month,i) in report_data.months">
                                        <th class="text-center bg-primary"  style="vertical-align: top;" :key="i+'_1'"> Quantity (Pcs)</th>
                                        <th class="text-center bg-primary"  style="vertical-align: top;" :key="i+'_2'"> Value ($)</th>
                                    </template>
                                </template>
                                <th class="text-center bg-primary"  style="vertical-align: top;"> Quantity (Pcs)</th>
                                <th class="text-center bg-primary"  style="vertical-align: top;"> Value ($)</th>
                            </tr>
                        </thead>
                        <tbody>
                                <template v-for="(unit,u) in report_data.unit_data">
                                <template v-for="(buyer,b) in Object.values(unit.buyers)">
                                <tr :key="`${u}_${b}`">
                                    <td style="text-align: center;vertical-align: top !important;" v-if="b===0" :rowspan="Object.values(unit.buyers).length">{{ unit.unit_name }}</td>
                                    <td style="text-align: center;"> {{buyer.buyer_name }}</td>
                                    <template v-if="report_data.months.length > 0">
                                        <template v-for="(month,i) in report_data.months">
                                            <td @click="(buyer.months?.[month.month_year]?.total_qty || 0) > 0 ? showDetails(unit.unit_id,buyer.buyer_id,month.month_year) : null" style="text-align: right;" class="link-text"  :key="`${u}_${b}_${i}_rcv`">{{ numberFormat(buyer.months[month.month_year]?.total_qty) }}</td>
                                            <td @click="(buyer.months?.[month.month_year]?.total_value || 0) > 0 ? showDetails(unit.unit_id,buyer.buyer_id,month.month_year) : null" style="text-align: right;" class="link-text" :key="`${u}_${b}_${i}_pay`">{{ numberFormat(buyer.months[month.month_year]?.total_value,2) }}</td>
                                        </template>
                                    </template>
                                    <td @click="Number(buyer.total_qty) > 0 ? showDetails(unit.unit_id,buyer.buyer_id,'all_month') : null" class="link-text" style="text-align: right;">{{ numberFormat(buyer.total_qty) }}</td>
                                    <td @click="Number(buyer.total_qty) > 0 ? showDetails(unit.unit_id,buyer.buyer_id,'all_month') : null" class="link-text" style="text-align: right;">{{ numberFormat(buyer.total_value,2) }}</td>
                                </tr>
                                </template>
                                <td style="text-align: center;" colspan="2"><b>{{ unit.unit_name }} Total</b></td>
                                <template v-if="report_data.months.length > 0">
                                    <template v-for="(month,i) in report_data.months">
                                        <td @click="(unit.months?.[month.month_year]?.total_qty || 0) > 0 ? showDetails(unit.unit_id,'all_buyer',month.month_year) : null" class="link-text" style="text-align: right;"  :key="`${u}_${i}_rcv`"><b>{{ numberFormat(unit.months[month.month_year]?.total_qty) }}</b></td>
                                        <td @click="(unit.months?.[month.month_year]?.total_value || 0) > 0 ? showDetails(unit.unit_id,'all_buyer',month.month_year) : null" class="link-text" style="text-align: right;"  :key="`${u}_${i}_pay`"><b>{{ numberFormat(unit.months[month.month_year]?.total_value,2) }}</b></td>
                                    </template>
                                </template>
                                <td @click="Number(unit.total_qty) > 0 ? showDetails(unit.unit_id,'all_buyer','all_month') : null" class="link-text" style="text-align: right;"><b>{{ numberFormat(unit.total_qty) }}</b></td>
                                <td @click="Number(unit.total_value) > 0 ? showDetails(unit.unit_id,'all_buyer','all_month') : null" class="link-text" style="text-align: right;"><b>{{ numberFormat(unit.total_value,2) }}</b></td>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr class="sticky-footer">
                                <th colspan="2">Grand Total</th>
                                    <template v-if="report_data.months.length > 0">
                                    <template v-for="(month,i) in report_data.months">
                                        <td @click="(report_data.months_total?.[month.month_year]?.total_qty || 0) > 0 ? showDetails('all_unit','all_buyer',month.month_year) : null" class="link-text" style="text-align: right;"  :key="`${i}_rcv`"><b>{{ numberFormat(report_data.months_total[month.month_year]?.total_qty) }}</b></td>
                                        <td @click="(report_data.months_total?.[month.month_year]?.total_value || 0) > 0 ? showDetails('all_unit','all_buyer',month.month_year) : null" class="link-text" style="text-align: right;"  :key="`${i}_pay`"><b>{{ numberFormat(report_data.months_total[month.month_year]?.total_value,2) }}</b></td>
                                    </template>
                                </template>
                                <td @click="Number(report_data.total_qty) > 0 ? showDetails('all_unit','all_buyer','all_month') : null" class="link-text" style="text-align: right;"><b>{{ numberFormat(report_data.total_qty) }}</b></td>
                                <td @click="Number(report_data.total_value) > 0 ? showDetails('all_unit','all_buyer','all_month') : null" class="link-text" style="text-align: right;"><b>{{ numberFormat(report_data.total_value,2) }}</b></td>
                            </tr>
                        </tfoot>
                </table>
            </div>
        </div>

        <ExportChallanInvoiceDetails :fields="fields" v-if="detailsModal"  @hideModal="detailsModal = false" />
    </div>
</template>

<script>
import moment from 'moment-timezone';
import XLSX from 'xlsx-js-style';
import ExportChallanInvoiceDetails from './ExportChallanInvoiceDetails.vue';
export default {
    name:'ExportChallanInvoice',
    components:{ExportChallanInvoiceDetails},
    props:['report_data'],
    data() {
        return {
            detailsModal:false,
            fields:{}
        };
    },
    
    methods: {
         printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
        showDetails(unit_id,buyer_id,month)
        {
            let from_date = null;
            let to_date = null;
            if(month === 'all_month')
            {
                from_date = this.report_data.from_date;
                to_date = this.report_data.to_date;
            }else{
                from_date = moment(month).startOf('month').format('YYYY-MM-DD');
                to_date = moment(month).endOf('month').format('YYYY-MM-DD');
            }
            this.fields = {
                type: this.report_data.type === 'Invoice' ? 1 : 2,
                unit_type: this.report_data.unit_type === 'Contract Unit' ? 1 : 2,
                unit_id: unit_id === 'all_unit' ? -1 : unit_id,
                buyers: buyer_id !== 'all_buyer' ? [buyer_id] : (unit_id !== 'all_unit' ? Object.values(this.report_data.unit_data[unit_id].buyers).map(item => item.buyer_id) : []),
                from_date:from_date,
                to_date:to_date,
            }
            this.detailsModal = true;
            
        },
         numberFormat(value,decimal=0)
        {
            return new Intl.NumberFormat('en-IN', {minimumFractionDigits: decimal}).format(value);
        },
        excelDownload() {
            const report = this.report_data;
            if (!report || !report.unit_data) return;

            // Build header rows (as arrays)
            const header1 = ['Unit', 'Buyer'];
            const header2 = ['', ''];

            // For each month add two columns (Quantity, Value)
            report.months.forEach(m => {
                header1.push(m.month_name, ''); // merge these two later
                header2.push('Quantity (Pcs)', 'Value ($)');
            });

            // Sub total columns (Quantity, Value)
            header1.push('Sub Total', '');
            header2.push('Quantity (Pcs)', 'Value ($)');

            // Data rows
            const rows = [];
            rows.push(header1);
            rows.push(header2);

            // Keep track of merge ranges (0-based row/col)
            const merges = [];

            // Merge Unit and Bank header vertically (row 0-1, col 0 and 1)
            merges.push({ s: { r: 0, c: 0 }, e: { r: 1, c: 0 } }); // Unit
            merges.push({ s: { r: 0, c: 1 }, e: { r: 1, c: 1 } }); // Bank

            // Merge each month header across its two columns
            const monthCount = report.months.length;
            for (let i = 0; i < monthCount; i++) {
                const startCol = 2 + i * 2;
                merges.push({ s: { r: 0, c: startCol }, e: { r: 0, c: startCol + 1 } });
            }
            // Merge Sub Total across two columns (last two cols) on header row 0
            const totalStartCol = 2 + monthCount * 2;
            merges.push({ s: { r: 0, c: totalStartCol }, e: { r: 0, c: totalStartCol + 1 } });

            // Build data rows and compute unit-level row merges
            let currentRowIndex = 2; // because we already pushed 2 header rows

            Object.values(report.unit_data).forEach(unit => {
                const buyers = Object.values(unit.buyers || {});
                const buyerCount = Math.max(1, buyers.length);

                const unitStart = currentRowIndex;
                // For each buyer row
                buyers.forEach(buyer => {
                const row = [];
                row.push(unit.unit_name);
                row.push(buyer.buyer_name);

                // For each month push receivable and payable
                report.months.forEach(month => {
                    const mKey = month.month_year;
                    const monthObj = (buyer.months && buyer.months[mKey]) || { total_qty: 0, total_value: 0 };
                    row.push(monthObj.total_qty ?? 0);
                    row.push(monthObj.total_value ?? 0);
                });

                // buyer subtotals
                row.push(buyer.total_qty ?? 0);
                row.push(buyer.total_value ?? 0);

                rows.push(row);
                currentRowIndex++;
                });

                const unitEnd = currentRowIndex - 1;
                // If the unit has more than 1 buyer, add a merge for the Unit column
                if (unitEnd > unitStart) {
                merges.push({ s: { r: unitStart, c: 0 }, e: { r: unitEnd, c: 0 } });
                }

                // After buyers, add a unit-subtotal row
                const totalRow = [];
                totalRow.push(`${unit.unit_name} Total`);
                totalRow.push(''); // blank buyer cell
                report.months.forEach(month => {
                const mKey = month.month_year;
                const m = unit.months && unit.months[mKey] ? unit.months[mKey] : { total_qty: 0, total_value: 0 };
                totalRow.push(m.total_qty ?? 0);
                totalRow.push(m.total_value ?? 0);
                });
                totalRow.push(unit.total_qty ?? 0);
                totalRow.push(unit.total_value ?? 0);

                rows.push(totalRow);
                currentRowIndex++;
            });

            // Finally push Grand Total row (footer)
            const grandRow = [];
            grandRow.push('Grand Total');
            grandRow.push('');
            report.months.forEach(month => {
                const mKey = month.month_year;
                const gm = report.months_total && report.months_total[mKey] ? report.months_total[mKey] : { total_qty: 0, total_value: 0 };
                grandRow.push(gm.total_qty ?? 0);
                grandRow.push(gm.total_value ?? 0);
            });
            grandRow.push(report.total_qty ?? 0);
            grandRow.push(report.total_value ?? 0);

            rows.push(grandRow);

            // Convert to sheet
            const ws = XLSX.utils.aoa_to_sheet(rows);

            // attach merges
            ws['!merges'] = merges;

            // Styling: header row styles (rows 0 and 1)
            const range = XLSX.utils.decode_range(ws['!ref']);

            // shared black border definition
            const blackBorder = {
                top:    { style: "thin", color: { rgb: "FF000000" } },
                bottom: { style: "thin", color: { rgb: "FF000000" } },
                left:   { style: "thin", color: { rgb: "FF000000" } },
                right:  { style: "thin", color: { rgb: "FF000000" } }
            };

            // Helper to set style for a cell (address like 'A1')
            function setCellStyle(addr, style) {
                const cell = ws[addr];
                if (!cell) return;
                cell.s = Object.assign({}, cell.s || {}, style);
            }

            // Header style (row 0 and 1): remove background, bold, center horizontally, top vertically
            for (let C = range.s.c; C <= range.e.c; ++C) {
                const addr1 = XLSX.utils.encode_cell({ r: 0, c: C });
                const addr2 = XLSX.utils.encode_cell({ r: 1, c: C });

                const headerStyle = {
                font: { bold: true, color: { rgb: 'FF000000' } }, // black text
                alignment: { horizontal: 'center', vertical: 'top', wrapText: true },
                border: blackBorder
                // NOTE: no fill property -> no background color
                };

                setCellStyle(addr1, headerStyle);
                setCellStyle(addr2, headerStyle);
            }

            // Data cell styling & number formatting: apply top vertical align and black borders everywhere
            for (let R = 2; R <= range.e.r; ++R) {
                for (let C = 0; C <= range.e.c; ++C) {
                const addr = XLSX.utils.encode_cell({ r: R, c: C });
                const cell = ws[addr];
                if (!cell) continue;

                // If this is a numeric column (columns index >= 2), format as number
                if (C >= 2) {
                    // ensure numeric type
                    const v = Number(cell.v ?? 0);
                    cell.v = isNaN(v) ? 0 : v;
                    cell.t = 'n';
                    cell.s = Object.assign({}, cell.s || {}, {
                    alignment: { horizontal: 'right', vertical: 'top' },
                    numFmt: '#,##0.00',
                    border: blackBorder
                    });
                } else {
                    // left/center align for unit/buyer columns, top vertical
                    cell.s = Object.assign({}, cell.s || {}, {
                    alignment: { horizontal: C === 0 ? 'left' : 'center', vertical: 'top' },
                    border: blackBorder
                    });
                }

                // Make unit/subtotal/grand rows bold if the first column text endsWith " Total" or equals 'Grand Total'
                if (C === 0 && typeof cell.v === 'string' && (cell.v.endsWith(' Total') || cell.v === 'Grand Total')) {
                    // apply bold to entire row C..end
                    for (let c2 = 0; c2 <= range.e.c; ++c2) {
                    const addrRow = XLSX.utils.encode_cell({ r: R, c: c2 });
                    if (ws[addrRow]) {
                        ws[addrRow].s = Object.assign({}, ws[addrRow].s || {}, {
                        font: Object.assign({}, (ws[addrRow].s && ws[addrRow].s.font) || {}, { bold: true }),
                        border: blackBorder,
                        alignment: Object.assign({}, (ws[addrRow].s && ws[addrRow].s.alignment) || {}, { vertical: 'top' })
                        });
                    }
                    }
                }
                }
            }

            // Optionally set column widths (nice look)
            const colCount = range.e.c + 1;
            const colWidths = [];
            for (let c = 0; c < colCount; c++) {
                if (c === 0) colWidths.push({ wch: 25 }); // Unit
                else if (c === 1) colWidths.push({ wch: 18 }); // buyer
                else colWidths.push({ wch: 14 }); // numbers
            }
            ws['!cols'] = colWidths;

            // Build workbook and save
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Report');
            XLSX.writeFile(wb, `Export-${this.report_data.type}-Report.xlsx`);
            }

    }
}
</script>

<style scoped>

.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head-bottom{
    position:sticky;
    top:23px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-footer{
    position:sticky;
    bottom:0;
     color: #fff;
    background: #089bab;
    z-index: 999;
}
th, td{
    vertical-align: middle !important;
}
.p-top-30{
    top: 30px !important;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.cursor-pointer{cursor: pointer;position: absolute;left: -45px;}
.fs-18{font-size: 18px;}
.pl-40{padding-left: 40px !important;}
.table-bordered th, .table-bordered td {
    border: 1px solid #888;
}
.link-text{cursor: pointer !important;}
.checkbox-container {
  display: block;
  margin-bottom: 10px;
}
.custom-table th,.custom-table td,.custom-table b,.custom-table strong,.custom-table span {
    white-space: nowrap !important;
    font-size: 12px !important;
    padding: 0px 2px !important;
}

</style>

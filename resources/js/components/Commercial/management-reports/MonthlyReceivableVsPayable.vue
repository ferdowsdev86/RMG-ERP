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
                                        style="font-weight:bold;margin: 0;">Monthly Receivable Vs Payable
                                    </h5>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
                <div class="report-section-fixed pb-0">
                    <table class="table table-bordered table-hover table-sm custom-table" border="1" style="width:100%;">
                        <thead>
                                <tr>
                                    <th class="text-center" rowspan="2" style="vertical-align: middle;"><i class="fa fa-industry" aria-hidden="true"></i> Unit</th>
                                    <th class="text-center" rowspan="2" style="vertical-align: middle;"><i class="fa fa-university" aria-hidden="true"></i> Bank</th>
                                    <template v-if="report_data.months.length > 0">
                                        <th colspan="2" class="text-center"  style="vertical-align: top;" v-for="(month,i) in report_data.months" :key="i"><i class="fa fa-calendar" aria-hidden="true"></i> {{ month.month_name }}</th>
                                    </template>
                                    <th colspan="2" class="text-center"  style="vertical-align: top;">Sub Total</th>
                                </tr>
                                <tr>
                                    <template v-if="report_data.months.length > 0">
                                        <template v-for="(month,i) in report_data.months">
                                            <th class="text-center"  style="vertical-align: top;" :key="i+'_1'"><i class="fa fa-arrow-circle-down text-success" aria-hidden="true"></i> Receivable ($)</th>
                                            <th class="text-center"  style="vertical-align: top;" :key="i+'_2'"><i class="fa fa-arrow-circle-up text-danger" aria-hidden="true"></i> Payable ($)</th>
                                        </template>
                                    </template>
                                    <th class="text-center"  style="vertical-align: top;"><i class="fa fa-arrow-circle-down text-success" aria-hidden="true"></i> Receivable ($)</th>
                                    <th class="text-center"  style="vertical-align: top;"><i class="fa fa-arrow-circle-up text-danger" aria-hidden="true"></i> Payable ($)</th>
                                </tr>
                            </thead>
                            <tbody>
                                 <template v-for="(unit,u) in report_data.unit_data">
                                    <template v-for="(bank,b) in Object.values(unit.banks)">
                                    <tr :key="`${u}_${b}`">
                                        <td style="text-align: center;vertical-align: top;" v-if="b===0" :rowspan="Object.values(unit.banks).length">{{ unit.unit_name }}</td>
                                        <td style="text-align: center;"> {{bank.bank_name }}</td>
                                        <template v-if="report_data.months.length > 0">
                                            <template v-for="(month,i) in report_data.months">
                                                <td style="text-align: right;" :class="(bank.months?.[month.month_year]?.total_receivable || 0) > 0 ? 'link-text' : ''"  :key="`${u}_${b}_${i}_rcv`">{{ numberFormat(bank.months[month.month_year]?.total_receivable) }}</td>
                                                <td style="text-align: right;" :class="(bank.months?.[month.month_year]?.total_payable || 0) > 0 ? 'link-text' : ''" :key="`${u}_${b}_${i}_pay`">{{ numberFormat(bank.months[month.month_year]?.total_payable) }}</td>
                                            </template>
                                        </template>
                                        <td style="text-align: right;">{{ numberFormat(bank.total_receivable) }}</td>
                                        <td style="text-align: right;">{{ numberFormat(bank.total_payable) }}</td>
                                    </tr>
                                    </template>
                                    <td style="text-align: center;" colspan="2"><b>{{ unit.unit_name }} Total</b></td>
                                    <template v-if="report_data.months.length > 0">
                                        <template v-for="(month,i) in report_data.months">
                                            <td style="text-align: right;"  :key="`${u}_${i}_rcv`"><b>{{ numberFormat(unit.months[month.month_year]?.total_receivable) }}</b></td>
                                            <td style="text-align: right;"  :key="`${u}_${i}_pay`"><b>{{ numberFormat(unit.months[month.month_year]?.total_payable) }}</b></td>
                                        </template>
                                    </template>
                                    <td style="text-align: right;"><b>{{ numberFormat(unit.total_receivable,2) }}</b></td>
                                    <td style="text-align: right;"><b>{{ numberFormat(unit.total_payable,2) }}</b></td>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2">Grand Total</th>
                                     <template v-if="report_data.months.length > 0">
                                        <template v-for="(month,i) in report_data.months">
                                            <td style="text-align: right;"  :key="`${i}_rcv`"><b>{{ numberFormat(report_data.months_total[month.month_year]?.total_receivable) }}</b></td>
                                            <td style="text-align: right;"  :key="`${i}_pay`"><b>{{ numberFormat(report_data.months_total[month.month_year]?.total_payable) }}</b></td>
                                        </template>
                                    </template>
                                    <td style="text-align: right;"><b>{{ numberFormat(report_data.total_receivable) }}</b></td>
                                    <td style="text-align: right;"><b>{{ numberFormat(report_data.total_payable) }}</b></td>
                                </tr>
                            </tfoot>
                    </table>
                </div>
            </div>
    </div>
</template>

<script>
import XLSX from 'xlsx-js-style';
export default {
    name:'MonthlyReceivableVsPayableReport',
    props:['report_data'],
    data() {
        return {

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
        // excelDownload() {
        //     var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
        //     var url = window.URL.createObjectURL(myBlob);
        //     var a = document.createElement("a");
        //     document.body.appendChild(a);
        //     a.href = url;
        //     a.download = "Production-VS-Export-Performance-Report.xls";
        //     a.click();
        //     setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        // },
         numberFormat(value,decimal=0)
        {
            return new Intl.NumberFormat('en-IN', {minimumFractionDigits: decimal}).format(value);
        },
        excelDownload() {
    const report = this.report_data;
    if (!report || !report.unit_data) return;

    // Build header rows
    const header1 = ['Unit', 'Bank'];
    const header2 = ['', ''];

    report.months.forEach(m => {
        header1.push(m.month_name, '');
        header2.push('Receivable ($)', 'Payable ($)');
    });

    header1.push('Sub Total', '');
    header2.push('Receivable ($)', 'Payable ($)');

    const rows = [];
    rows.push(header1);
    rows.push(header2);

    const merges = [];

    merges.push({ s: { r: 0, c: 0 }, e: { r: 1, c: 0 } });
    merges.push({ s: { r: 0, c: 1 }, e: { r: 1, c: 1 } });

    const monthCount = report.months.length;
    for (let i = 0; i < monthCount; i++) {
        const startCol = 2 + i * 2;
        merges.push({ s: { r: 0, c: startCol }, e: { r: 0, c: startCol + 1 } });
    }

    const totalStartCol = 2 + monthCount * 2;
    merges.push({ s: { r: 0, c: totalStartCol }, e: { r: 0, c: totalStartCol + 1 } });

    // Build data rows
    let currentRowIndex = 2;

    Object.values(report.unit_data).forEach(unit => {
        const banks = Object.values(unit.banks || {});
        const bankCount = Math.max(1, banks.length);

        const unitStart = currentRowIndex;

        banks.forEach(bank => {
            const row = [];
            row.push(unit.unit_name);
            row.push(bank.bank_name);

            report.months.forEach(month => {
                const mKey = month.month_year;
                const monthObj =
                    (bank.months && bank.months[mKey]) ||
                    { total_receivable: 0, total_payable: 0 };

                row.push(monthObj.total_receivable ?? 0);
                row.push(monthObj.total_payable ?? 0);
            });

            row.push(bank.total_receivable ?? 0);
            row.push(bank.total_payable ?? 0);

            rows.push(row);
            currentRowIndex++;
        });

        const unitEnd = currentRowIndex - 1;

        if (unitEnd > unitStart) {
            merges.push({ s: { r: unitStart, c: 0 }, e: { r: unitEnd, c: 0 } });
        }

        // Add Unit Subtotal Row
        const totalRow = [];
        totalRow.push(`${unit.unit_name} Total`);
        totalRow.push('');

        report.months.forEach(month => {
            const mKey = month.month_year;
            const m =
                (unit.months && unit.months[mKey]) ||
                { total_receivable: 0, total_payable: 0 };

            totalRow.push(m.total_receivable ?? 0);
            totalRow.push(m.total_payable ?? 0);
        });

        totalRow.push(unit.total_receivable ?? 0);
        totalRow.push(unit.total_payable ?? 0);

        rows.push(totalRow);
        currentRowIndex++;
    });

    // Grand Total Row
    const grandRow = [];
    grandRow.push('Grand Total');
    grandRow.push('');

    report.months.forEach(month => {
        const mKey = month.month_year;
        const gm =
            (report.months_total && report.months_total[mKey]) ||
            { total_receivable: 0, total_payable: 0 };

        grandRow.push(gm.total_receivable ?? 0);
        grandRow.push(gm.total_payable ?? 0);
    });

    grandRow.push(report.total_receivable ?? 0);
    grandRow.push(report.total_payable ?? 0);

    rows.push(grandRow);

    // Convert rows to sheet
    const ws = XLSX.utils.aoa_to_sheet(rows);
    ws['!merges'] = merges;

    const range = XLSX.utils.decode_range(ws['!ref']);

    const blackBorder = {
        top: { style: "thin", color: { rgb: "FF000000" } },
        bottom: { style: "thin", color: { rgb: "FF000000" } },
        left: { style: "thin", color: { rgb: "FF000000" } },
        right: { style: "thin", color: { rgb: "FF000000" } }
    };

    function setCellStyle(addr, style) {
        const cell = ws[addr];
        if (!cell) return;
        cell.s = Object.assign({}, cell.s || {}, style);
    }

    // Style header
    for (let C = 0; C <= range.e.c; ++C) {
        const addr1 = XLSX.utils.encode_cell({ r: 0, c: C });
        const addr2 = XLSX.utils.encode_cell({ r: 1, c: C });

        const headerStyle = {
            font: { bold: true },
            alignment: { horizontal: 'center', vertical: 'top', wrapText: true },
            border: blackBorder
        };

        setCellStyle(addr1, headerStyle);
        setCellStyle(addr2, headerStyle);
    }

    // Style data rows + number formatting
    for (let R = 2; R <= range.e.r; ++R) {
        for (let C = 0; C <= range.e.c; ++C) {
            const addr = XLSX.utils.encode_cell({ r: R, c: C });
            const cell = ws[addr];
            if (!cell) continue;

            if (C >= 2) {
                const v = Number(cell.v ?? 0);
                cell.v = isNaN(v) ? 0 : v;
                cell.t = 'n';

                // Styling
                cell.s = Object.assign({}, cell.s || {}, {
                    alignment: { horizontal: 'right', vertical: 'top' },
                    border: blackBorder
                });

                // ✔ Correct Excel number format
                cell.z = '#,##0';
            } else {
                cell.s = Object.assign({}, cell.s || {}, {
                    alignment: { horizontal: C === 0 ? 'left' : 'center', vertical: 'top' },
                    border: blackBorder
                });
            }

            // Bold subtotal rows
            if (C === 0 && typeof cell.v === 'string' &&
                (cell.v.endsWith(' Total') || cell.v === 'Grand Total')) {

                for (let c2 = 0; c2 <= range.e.c; ++c2) {
                    const boldAddr = XLSX.utils.encode_cell({ r: R, c: c2 });
                    if (ws[boldAddr]) {
                        ws[boldAddr].s = Object.assign({}, ws[boldAddr].s || {}, {
                            font: { bold: true },
                            border: blackBorder
                        });
                    }
                }
            }
        }
    }

    // Column widths
    const colWidths = [];
    for (let c = 0; c < range.e.c + 1; c++) {
        if (c === 0) colWidths.push({ wch: 25 });
        else if (c === 1) colWidths.push({ wch: 18 });
        else colWidths.push({ wch: 14 });
    }
    ws['!cols'] = colWidths;

    // Build workbook
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, 'Report');
    XLSX.writeFile(wb, 'monthly-receivable-vs-payable.xlsx');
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
    top:29px;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    bottom:0;
    background: #fff;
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
.link-text{cursor: pointer;}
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

<template>
    <div>
        <div class="row">
            <div class="col-sm-12">
                <div class="panel">
                    <div class="panel-body" id="report-section">
                        <div class="headline">
                            <div class="row">
                                <div
                                    class="col-sm-3"
                                    style="width: 50%; float: left"
                                >
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-primary hidden-print"
                                        @click="printIssueReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px"
                                    >
                                        <i class="las la-print"></i>
                                    </button>
                                    <a
                                        @click="downloadDailyFabricDeliveryExcel"
                                        class="btn btn-sm btn-info hidden-print"
                                        id="excel"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Excel Download 1"

                                        ><i class="fa fa-file-excel-o"></i
                                    ></a>
                                </div>
                            </div>
                        </div>
                        <table class="table table-borderless table-sm" style="width: 100%;">
                            <tbody>
                                <tr>
                                    <td :colspan="8" style="text-align: center;font-weight: 16px;">
                                        <b>{{ units[fields.unit[0]] }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td :colspan="8" style="text-align: center;font-weight: 14px;">
                                        <b>Daily Fabric Delivery to Cutting</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td :colspan="8"  style="text-align: center;font-weight: 10px;">
                                        <b>Date: {{ fields.from_date }} to {{ fields.to_date }}</b>
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                        <div class="report-section-fixed table-container" id="printArea">
                            <table class="table table-sm table-bordered table-responsive" border="1">
                                <thead>
                                    <tr class="text-center bg-primary">
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" rowspan="2">Working Day</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" rowspan="2">Date</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" colspan="4">Team-1 (2nd Floor)</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" colspan="4">Team-2 (4th Floor)</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" colspan="4">Team-3 (5th Floor)</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" colspan="4">Sample</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" rowspan="2">Total Fabric Delivery</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" rowspan="2">Total Pocketing Delivery</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" rowspan="2">Total Lining Delivery</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" rowspan="2">Total Contrast Delivery</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" rowspan="2">Total Qty</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" rowspan="2">Day Garments Qty</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;" rowspan="2">Remarks</th>
                                    </tr>
                                    <tr>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Fabric</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Pocketing</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Interlining</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Contrast</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Fabric</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Pocketing</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Interlining</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Contrast</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Fabric</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Pocketing</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Interlining</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Contrast</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Fabric</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Pocketing</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Interlining</th>
                                        <th style="text-align: center; vertical-align: middle; background-color: #0aa9ba; color: white;">Contrast</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="item.length">
                                        <tr v-for="(row, i) in item" :key="i">
                                            <td style="text-align: center; vertical-align: middle;">{{ row.working_day }}</td>
                                            <td style="text-align: center; vertical-align: middle; white-space: nowrap;">{{ row.date }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_1.fabric, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_1.pocketing, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_1.interlining, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_1.contrast, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_2.fabric, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_2.pocketing, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_2.interlining, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_2.contrast, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_3.fabric, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_3.pocketing, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_3.interlining, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.team_3.contrast, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.sample.fabric, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.sample.pocketing, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.sample.interlining, 2, '.', ',') }}</td>
                                            <td style="text-align: center; vertical-align: middle;">{{ numberFormat(row.sample.contrast, 2, '.', ',') }}</td>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(row.total_fabric_delivery, 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(row.total_pocketing_delivery, 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(row.total_lining_delivery, 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(row.total_contrast_delivery, 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(row.total_qty, 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(row.garment_qty, 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ row.remarks }}</th>
                                        </tr>
                                        <tr>
                                            <th colspan="2" style="text-align: center;">Total</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_1?.fabric) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_1?.pocketing) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_1?.interlining) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_1?.contrast) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_2?.fabric) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_2?.pocketing) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_2?.interlining) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_2?.contrast) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_3?.fabric) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_3?.pocketing) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_3?.interlining) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.team_3?.contrast) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.sample?.fabric) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.sample?.pocketing) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.sample?.interlining) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.sample?.contrast) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.total_fabric_delivery) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.total_pocketing_delivery) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.total_lining_delivery) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.total_contrast_delivery) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.total_qty) || 0), 0), 2, '.', ',') }}</th>
                                            <th style="text-align: center; vertical-align: middle;">{{ numberFormat(item.reduce((s, r) => s + (Number(r?.garment_qty) || 0), 0), 2, '.', ',') }}</th>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr><td colspan="16" class="text-center text-danger">No Data Available</td></tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
<script>

import * as XLSX from 'xlsx'

export default {
    name: "DayFabricDeliveryToCutting",
    data() {
        return {
            base_url: window.location.origin,
            date: new Date(),
            units: {
                1:"MBM GARMENTS LTD.",
                2:"CUTTING EDGE INDUSTRIES LTD.",
                3:"ABSOLUTE QUALITYWEAR LTD."
            },
            unit_shorts: {
                1:"MBM",
                2:"CEIL",
                3:"AQL"
            },
            roll_data:{
                warehouse:null,
                buyer:null,
                rolls:[]
            },
            table_loader:false,
            dialog:false,
            rollStatusMap:{
                0: 'In Process',
                1: 'Inventory',
                2: 'Stock',
                3: 'Leftover',
                4: 'Rejected',
                5: 'Stock Booked',
                6: 'Mark as zero due to unbin and create roll'
            },
            rollModalOpened: false,
            passedDataToModal: null,
            loading: false,
            responseData: null,
            collapsed: {}, // Tracks collapsed state per stage
            columns: [
                { sl: 1, key: 'warehouse', name: "Warehouse", isVisible: true, isDisabled: true },
                { sl: 2, key: 'buyer', name: "Buyer", isVisible: true, isDisabled: true },
                { sl: 3, key: 'opening', name: "Opening", isVisible: true, isDisabled: false },
                { sl: 4, key: 'day_fabric_received_yds', name: "Day Fabric Receive Yds", isVisible: true, isDisabled: false },
                { sl: 5, key: 'day_cutting_issue_yds', name: "Day Cutting Issue Yds", isVisible: true, isDisabled: false },
                { sl: 6, key: 'day_gsl_issue_yds', name: "Day GSL Issue Yds", isVisible: true, isDisabled: false },
                { sl: 7, key: 'total_day_issue_yds', name: "Total Day Issue Yds", isVisible: true, isDisabled: false },
                { sl: 8, key: 'cutting_return', name: "Cutting Return", isVisible: false, isDisabled: false },
                { sl: 9, key: 'gsl_return', name: "GSL Return", isVisible: false, isDisabled: false },
                { sl: 10, key: 'transfer_from', name: "Transfer From (this)", isVisible: false, isDisabled: false },
                { sl: 11, key: 'receive_into', name: "Receive into (this)", isVisible: false, isDisabled: false },
                { sl: 12, key: 'closing', name: "Closing", isVisible: true, isDisabled: false },
            ],
            isOpen: false,
        };
    },
    props: ["item", "fields", "download"],

    created() {},
    mounted() {
        document.addEventListener('click', this.handleClickOutside)
    },
    beforeDestroy() {
        document.removeEventListener('click', this.handleClickOutside)
    },

    computed: {
        //
    },

    methods: {
        // Close dropdown when clicking outside
        handleClickOutside(e) {
            if (!this.$el.contains(e.target)) {
                this.isOpen = false
            }
        },

        downloadDailyFabricDeliveryExcel() {
            axios.get(this.download, this.fields, {
                    responseType: 'blob'
                })
                .then(response => {
                    const url = window.URL.createObjectURL(new Blob([response.data]));
                    const link = document.createElement('a');

                    link.href = url;
                    link.setAttribute('download', 'daily_fabric_delivery_to_cutting.xlsx');
                    document.body.appendChild(link);
                    link.click();

                    link.remove();
                    window.URL.revokeObjectURL(url);
                })
                .catch(error => {
                    console.log(error);
                    this.errors = true;
                });
        },

        excelDownload() {
            if (!this.item || !this.item.length) {
                alert('No data available to export');
                return;
            }

            const rows = [];

            const unitName = this.units[this.fields.unit[0]] || '';
            const title = 'Daily Fabric Delivery to Cutting';
            const dateRange = `Date: ${this.fields.from_date} to ${this.fields.to_date}`;

            // Title rows
            rows.push([unitName]);
            rows.push([title]);
            rows.push([dateRange]);
            rows.push([]);

            // Header row 1
            rows.push([
                'Working Day',
                'Date',
                'Team-1 (2nd Floor)', '', '',
                'Team-2 (4th Floor)', '', '',
                'Team-3 (5th Floor)', '', '',
                'Sample', '', '',
                'Total Fabric Delivery',
                'Total Pocketing Delivery',
                'Total Lining Delivery',
                'Total Qty',
                'Day Garments Qty',
                'Remarks'
            ]);

            // Header row 2
            rows.push([
                '',
                '',
                'Fabric', 'Pocketing', 'Interlining', 'contrast',
                'Fabric', 'Pocketing', 'Interlining', 'contrast',
                'Fabric', 'Pocketing', 'Interlining', 'contrast',
                'Fabric', 'Pocketing', 'Interlining', 'contrast',
                '', '', '', '', '', ''
            ]);

            // Data rows
            this.item.forEach(row => {
                rows.push([
                    row.working_day,
                    row.date,

                    Number(row?.team_1?.fabric) || 0,
                    Number(row?.team_1?.pocketing) || 0,
                    Number(row?.team_1?.interlining) || 0,
                    Number(row?.team_1?.contrast) || 0,

                    Number(row?.team_2?.fabric) || 0,
                    Number(row?.team_2?.pocketing) || 0,
                    Number(row?.team_2?.interlining) || 0,
                    Number(row?.team_2?.contrast) || 0,

                    Number(row?.team_3?.fabric) || 0,
                    Number(row?.team_3?.pocketing) || 0,
                    Number(row?.team_3?.interlining) || 0,
                    Number(row?.team_3?.contrast) || 0,

                    Number(row?.sample?.fabric) || 0,
                    Number(row?.sample?.pocketing) || 0,
                    Number(row?.sample?.interlining) || 0,
                    Number(row?.sample?.contrast) || 0,

                    Number(row?.total_fabric_delivery) || 0,
                    Number(row?.total_pocketing_delivery) || 0,
                    Number(row?.total_lining_delivery) || 0,
                    Number(row?.total_contrast_delivery) || 0,
                    Number(row?.total_qty) || 0,
                    Number(row?.garment_qty) || 0,
                    row.remarks || ''
                ]);
            });

            // Total row
            const sum = (callback) => {
                return this.item.reduce((s, r) => s + (Number(callback(r)) || 0), 0);
            };

            rows.push([
                'Total',
                '',

                sum(r => r?.team_1?.fabric),
                sum(r => r?.team_1?.pocketing),
                sum(r => r?.team_1?.interlining),
                sum(r => r?.team_1?.contrast),

                sum(r => r?.team_2?.fabric),
                sum(r => r?.team_2?.pocketing),
                sum(r => r?.team_2?.interlining),
                sum(r => r?.team_2?.contrast),

                sum(r => r?.team_3?.fabric),
                sum(r => r?.team_3?.pocketing),
                sum(r => r?.team_3?.interlining),
                sum(r => r?.team_3?.contrast),

                sum(r => r?.sample?.fabric),
                sum(r => r?.sample?.pocketing),
                sum(r => r?.sample?.interlining),
                sum(r => r?.sample?.contrast),

                sum(r => r?.total_fabric_delivery),
                sum(r => r?.total_pocketing_delivery),
                sum(r => r?.total_lining_delivery),
                sum(r => r?.total_contrast_delivery),
                sum(r => r?.total_qty),
                sum(r => r?.garment_qty),
                ''
            ]);

            const ws = XLSX.utils.aoa_to_sheet(rows);

            const lastCol = 23; // A:X = 24 columns
            const totalRowIndex = rows.length - 1;

            ws['!merges'] = [
                { s: { r: 0, c: 0 }, e: { r: 0, c: lastCol } },
                { s: { r: 1, c: 0 }, e: { r: 1, c: lastCol } },
                { s: { r: 2, c: 0 }, e: { r: 2, c: lastCol } },

                { s: { r: 4, c: 0 }, e: { r: 5, c: 0 } },
                { s: { r: 4, c: 1 }, e: { r: 5, c: 1 } },

                { s: { r: 4, c: 2 }, e: { r: 4, c: 5 } },
                { s: { r: 4, c: 6 }, e: { r: 4, c: 9 } },
                { s: { r: 4, c: 10 }, e: { r: 4, c: 13 } },
                { s: { r: 4, c: 14 }, e: { r: 4, c: 17 } },

                { s: { r: 4, c: 18 }, e: { r: 5, c: 18 } },
                { s: { r: 4, c: 19 }, e: { r: 5, c: 19 } },
                { s: { r: 4, c: 20 }, e: { r: 5, c: 20 } },
                { s: { r: 4, c: 21 }, e: { r: 5, c: 21 } },
                { s: { r: 4, c: 22 }, e: { r: 5, c: 22 } },
                { s: { r: 4, c: 23 }, e: { r: 5, c: 23 } },

                { s: { r: totalRowIndex, c: 0 }, e: { r: totalRowIndex, c: 1 } },
            ];

            ws['!cols'] = Array.from({ length: 24 }, (_, i) => {
                if (i === 0) return { wch: 12 };
                if (i === 1) return { wch: 14 };
                if (i >= 18 && i <= 22) return { wch: 20 };
                return { wch: 14 };
            });

            const border = {
                top: { style: 'thin' },
                bottom: { style: 'thin' },
                left: { style: 'thin' },
                right: { style: 'thin' },
            };

            const titleStyle = {
                font: { bold: true, sz: 14 },
                alignment: { horizontal: 'center', vertical: 'center' },
                border,
            };

            const headerStyle = {
                font: { bold: true, color: { rgb: 'FFFFFF' } },
                fill: { fgColor: { rgb: '0AA9BA' } },
                alignment: { horizontal: 'center', vertical: 'center', wrapText: true },
                border,
            };

            const normalStyle = {
                alignment: { horizontal: 'center', vertical: 'center' },
                border,
            };

            const totalStyle = {
                font: { bold: true },
                alignment: { horizontal: 'center', vertical: 'center' },
                border,
            };

            Object.keys(ws).forEach(cell => {
                if (cell[0] === '!') return;

                const ref = XLSX.utils.decode_cell(cell);

                if (ref.r <= 2) {
                    ws[cell].s = titleStyle;
                } else if (ref.r === 4 || ref.r === 5) {
                    ws[cell].s = headerStyle;
                } else if (ref.r === totalRowIndex) {
                    ws[cell].s = totalStyle;
                } else {
                    ws[cell].s = normalStyle;
                }

                if (ref.r >= 6 && ref.c >= 2 && ref.c <= 22 && typeof ws[cell].v === 'number') {
                    ws[cell].z = '#,##0.00';
                }
            });

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Floor Wise Issue');

            XLSX.writeFile(wb, 'floor_wise_issue_report.xlsx');
        },

        printIssueReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/btb-cirtificate-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
    },

    mounted() {
        //
    },
};
</script>

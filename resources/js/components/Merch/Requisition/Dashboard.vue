<template>
    <div>
        <!-- Loader -->
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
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

        <div v-else>
            <!-- Month Selector & Export Button -->
            <div class="d-flex justify-content-between align-items-center mb-3 top-search-month">
                <div class="month_selection">
                    <input type="month" v-model="fields.month_year" @input="loadData" class="form-control" />
                </div>
                <button @click="exportToExcel" :disabled="groupedRows.length === 0" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </div>

            <!-- Month Title -->
            <div class="month_showing">
                <h5 class="text-center month-title">
                    <span class="text-primary fw-bold uppercase">
                        Month of {{ getMonthYearName(fields.month_year) }}
                    </span>
                </h5>
            </div>

            <!-- Dynamic Table -->
            <div class="sample-scroll-wrapper" ref="scrollWrapper" v-if="groupedRows.length > 0">
                <table class="sample-table">
                    <thead>
                        <!-- ===== ROW 1 : FIXED COLUMNS + WEEK GROUPS ===== -->
                        <tr>
                            <th class="sticky-col col-1 text-center" rowspan="3">Unit</th>
                            <th class="sticky-col col-2 text-center" rowspan="3">Buyer</th>
                            <th class="sticky-col col-3 text-center" rowspan="3">Requisition Qty</th>
                            <th class="sticky-col col-4 text-center" rowspan="3">Delivery Qty</th>

                            <!-- Generate Week groups -->
                            <th v-for="(week, index) in weekGroups" :key="'week-' + index"
                                class="text-center bg-gray-200 font-bold border" :colspan="week.length + 2">
                                Week {{ index + 1 }}
                            </th>

                            <th class="text-center" rowspan="3">Pending</th>
                        </tr>

                        <!-- ===== ROW 2 : WEEK TOTALS SUB-HEADER ===== -->
                        <tr>
                            <template v-for="(week, weekIndex) in weekGroups">
                                <th v-for="d in week" :key="'day-' + d" class="text-center day-header"
                                    :ref="d === todayDay ? 'todayCol' : null"
                                    :class="{ 'today-highlight': d === todayDay }">
                                    {{ getDayHeader(d) }}
                                </th>
                                <!-- Week Total columns -->
                                <th class="text-center week-total-header" :colspan="2">Week {{ weekIndex + 1 }} Total</th>
                            </template>
                        </tr>

                        <!-- ===== ROW 3 : SUB-HEADERS FOR DAYS AND WEEK TOTALS ===== -->
                        <tr>
                            <template v-for="week in weekGroups">
                                <th v-for="d in week" :key="'subday-' + d" class="text-center sub-header"
                                    :class="{ 'today-highlight': d === todayDay }">
                                    Req / Del
                                </th>
                                <!-- Week Total sub-headers -->
                                <th class="text-center sub-header week-total-sub">Req</th>
                                <th class="text-center sub-header week-total-sub">Del</th>
                            </template>
                        </tr>
                    </thead>

                    <tbody>
                        <template v-for="(unitBlock, uIndex) in groupedByUnit">
                            <!-- Normal Data Rows -->
                            <tr v-for="(row, rIndex) in unitBlock.rows" :key="uIndex + '-' + rIndex">
                                <td v-if="rIndex === 0" :rowspan="unitBlock.rows.length + 1"
                                    class="sticky-col col-1 unit-col text-center">
                                    {{ unitBlock.unit_name }}
                                </td>

                                <td class="sticky-col col-2 text-center">{{ row.buyer_short }}</td>
                                <td class="sticky-col col-3 text-center">{{ row.totalQuantity }}</td>
                                <td class="sticky-col col-4 text-center">{{ row.totalDelivery }}</td>

                                <!-- Day-wise data -->
                                <template v-for="(week, weekIndex) in weekGroups">
                                    <td v-for="d in week" :key="d" class="text-center day-cell"
                                        :ref="d === todayDay ? 'todayCol' : null"
                                        :class="{ 'today-highlight': d === todayDay }">
                                        <span v-if="row.dayQuantity[d] || row.dayDeliveryQty[d]">
                                            <strong>{{ row.dayQuantity[d] ?? 0 }}</strong> /
                                            <span>{{ row.dayDeliveryQty[d] ?? 0 }}</span>
                                        </span>
                                        <span v-else class="text-primary">-</span>
                                    </td>
                                    <!-- Week totals for this row -->
                                    <td class="text-center week-total-cell">
                                        {{ row.weekTotals?.[weekIndex]?.req || 0 }}
                                    </td>
                                    <td class="text-center week-total-cell">
                                        {{ row.weekTotals?.[weekIndex]?.del || 0 }}
                                    </td>
                                </template>

                                <td class="text-center">{{ row.pending }}</td>
                            </tr>

                            <!-- Unit Summary Row -->
                            <tr class="summary-row">
                                <td class="sticky-col col-2 text-center" style="background:#FFF7CC;">TOTAL</td>
                                <td class="sticky-col col-3 text-center" style="background:#FFF7CC;">
                                    {{ unitBlock.summary.totalQuantity }}
                                </td>
                                <td class="sticky-col col-4 text-center" style="background:#FFF7CC;">
                                    {{ unitBlock.summary.totalDelivery }}
                                </td>

                                <!-- Day-wise summary -->
                                <template v-for="(week, weekIndex) in weekGroups">
                                    <td v-for="d in week" :key="'sum-' + d" class="text-center">
                                        <span v-if="unitBlock.summary.dayQuantity[d] || unitBlock.summary.dayDeliveryQty[d]">
                                            {{ unitBlock.summary.dayQuantity[d] ?? 0 }} /
                                            {{ unitBlock.summary.dayDeliveryQty[d] ?? 0 }}
                                        </span>
                                        <span v-else class="text-primary">-</span>
                                    </td>
                                    <!-- Week totals for summary -->
                                    <td class="text-center week-total-cell" style="background:#FFF7CC;">
                                        {{ unitBlock.summary.weekTotals?.[weekIndex]?.req || 0 }}
                                    </td>
                                    <td class="text-center week-total-cell" style="background:#FFF7CC;">
                                        {{ unitBlock.summary.weekTotals?.[weekIndex]?.del || 0 }}
                                    </td>
                                </template>

                                <td class="text-center" style="background:#FFF7CC;">{{ unitBlock.summary.pending }}</td>
                            </tr>
                        </template>

                        <!-- ===== OVERALL GROSS TOTAL ROW ===== -->
                        <tr class="gross-total-row">
                            <td class="sticky-col col-1 text-center" style="background:#f7dcdd; color: #000;" colspan="2">GRAND TOTAL</td>
                            <td class="sticky-col col-3 text-center" style="background:#f7dcdd; color: #000;">
                                {{ overallTotal.totalQuantity }}
                            </td>
                            <td class="sticky-col col-4 text-center" style="background:#f7dcdd; color: #000;">
                                {{ overallTotal.totalDelivery }}
                            </td>

                            <!-- Day-wise grand totals -->
                            <template v-for="(week, weekIndex) in weekGroups">
                                <td v-for="d in week" :key="'grand-day-' + d" class="text-center" style="background:#f7dcdd; color: #000;">
                                    <span v-if="overallTotal.dayQuantity[d] || overallTotal.dayDeliveryQty[d]">
                                        {{ overallTotal.dayQuantity[d] ?? 0 }} /
                                        {{ overallTotal.dayDeliveryQty[d] ?? 0 }}
                                    </span>
                                    <span v-else class="text-primary">-</span>
                                </td>
                                <!-- Week-wise grand totals -->
                                <td class="text-center" style="background:#f7dcdd; color: #000;">
                                    {{ overallTotal.weekTotals?.[weekIndex]?.req || 0 }}
                                </td>
                                <td class="text-center" style="background:#f7dcdd; color: #000;">
                                    {{ overallTotal.weekTotals?.[weekIndex]?.del || 0 }}
                                </td>
                            </template>

                            <td class="text-center" style="background:#f7dcdd; color: #000;">
                                {{ overallTotal.pending }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- No Data -->
            <div v-else class="text-center text-muted mt-5 fs-5">
                No sample requisition found for this month.
            </div>
        </div>
    </div>
</template>

<script>
import * as XLSX from 'xlsx';

export default {
    name: "SampleDashboard",
    data() {
        return {
            url: window.location.origin,
            pageLoader: false,
            fields: { month_year: null },
            rawData: [],
            monthDays: [],
            todayDay: new Date().getDate(),
        };
    },

    created() {
        const now = new Date();
        this.fields.month_year = now.toISOString().slice(0, 7);
        this.loadData();
    },

    computed: {
        // Group days into weeks
        weekGroups() {
            const groups = []
            let week = []

            this.monthDays.forEach((d, i) => {
                week.push(d)

                if ((i + 1) % 7 === 0 || i === this.monthDays.length - 1) {
                    groups.push(week)
                    week = []
                }
            })

            return groups
        },

        groupedRows() {
            const rows = {};
            this.rawData.forEach(item => {
                const key = `${item.hr_unit_id}_${item.b_shortname}`;
                if (!rows[key]) {
                    rows[key] = {
                        unit_id: item.hr_unit_id,
                        unit_name: item.hr_unit_short_name,
                        buyer_short: item.b_shortname,
                        dayQuantity: {},
                        dayDeliveryQty: {},
                        totalQuantity: 0,
                        totalDelivery: 0,
                        pending: 0,
                        weekTotals: []
                    };
                }
                const day = parseInt(item.required_date.slice(-2));
                const quantity = Number(item.quantity) || 0;
                const delivery_qty = Number(item.delivery_qty) || 0;

                rows[key].dayQuantity[day] = (rows[key].dayQuantity[day] || 0) + quantity;
                rows[key].dayDeliveryQty[day] = (rows[key].dayDeliveryQty[day] || 0) + delivery_qty;

                rows[key].totalQuantity += quantity;
                rows[key].totalDelivery += delivery_qty;
            });

            // Calculate week totals for each row
            Object.values(rows).forEach(row => {
                row.pending = row.totalQuantity - row.totalDelivery;
                
                // Calculate week-wise totals
                row.weekTotals = this.weekGroups.map((weekDays, weekIndex) => {
                    let weekReq = 0;
                    let weekDel = 0;
                    
                    weekDays.forEach(day => {
                        weekReq += row.dayQuantity[day] || 0;
                        weekDel += row.dayDeliveryQty[day] || 0;
                    });
                    
                    return {
                        req: weekReq,
                        del: weekDel
                    };
                });
            });

            return Object.values(rows);
        },

        groupedByUnit() {
            const map = {};

            this.groupedRows.forEach(row => {
                if (!map[row.unit_id]) {
                    map[row.unit_id] = {
                        unit_id: row.unit_id,
                        unit_name: row.unit_name,
                        rows: []
                    };
                }
                map[row.unit_id].rows.push(row);
            });

            return Object.values(map).map(unit => {
                const summary = {
                    buyer_short: "TOTAL",
                    totalQuantity: 0,
                    totalDelivery: 0,
                    pending: 0,
                    dayQuantity: {},
                    dayDeliveryQty: {},
                    weekTotals: []
                };

                unit.rows.forEach(r => {
                    summary.totalQuantity += r.totalQuantity;
                    summary.totalDelivery += r.totalDelivery;

                    // Aggregate day-wise data
                    Object.keys(r.dayQuantity).forEach(day => {
                        summary.dayQuantity[day] = (summary.dayQuantity[day] || 0) + r.dayQuantity[day];
                    });

                    Object.keys(r.dayDeliveryQty).forEach(day => {
                        summary.dayDeliveryQty[day] = (summary.dayDeliveryQty[day] || 0) + r.dayDeliveryQty[day];
                    });

                    // Aggregate week totals
                    if (r.weekTotals) {
                        r.weekTotals.forEach((weekTotal, weekIndex) => {
                            if (!summary.weekTotals[weekIndex]) {
                                summary.weekTotals[weekIndex] = { req: 0, del: 0 };
                            }
                            summary.weekTotals[weekIndex].req += weekTotal.req;
                            summary.weekTotals[weekIndex].del += weekTotal.del;
                        });
                    }
                });

                summary.pending = summary.totalQuantity - summary.totalDelivery;
                unit.summary = summary;
                return unit;
            });
        },

        // Compute overall grand totals
        overallTotal() {
            const total = {
                totalQuantity: 0,
                totalDelivery: 0,
                pending: 0,
                dayQuantity: {},
                dayDeliveryQty: {},
                weekTotals: []
            };

            // Aggregate all unit summaries
            this.groupedByUnit.forEach(unitBlock => {
                const summary = unitBlock.summary;
                
                total.totalQuantity += summary.totalQuantity;
                total.totalDelivery += summary.totalDelivery;
                total.pending += summary.pending;

                // Aggregate day-wise totals
                Object.keys(summary.dayQuantity).forEach(day => {
                    total.dayQuantity[day] = (total.dayQuantity[day] || 0) + summary.dayQuantity[day];
                });

                Object.keys(summary.dayDeliveryQty).forEach(day => {
                    total.dayDeliveryQty[day] = (total.dayDeliveryQty[day] || 0) + summary.dayDeliveryQty[day];
                });

                // Aggregate week totals
                if (summary.weekTotals) {
                    summary.weekTotals.forEach((weekTotal, weekIndex) => {
                        if (!total.weekTotals[weekIndex]) {
                            total.weekTotals[weekIndex] = { req: 0, del: 0 };
                        }
                        total.weekTotals[weekIndex].req += weekTotal.req;
                        total.weekTotals[weekIndex].del += weekTotal.del;
                    });
                }
            });

            return total;
        }
    },

    methods: {
        async loadData() {
            if (!this.fields.month_year) return;
            this.pageLoader = true;

            const [year, month] = this.fields.month_year.split("-");
            const lastDay = new Date(year, month, 0).getDate();
            this.monthDays = Array.from({ length: lastDay }, (_, i) => i + 1);

            try {
                const response = await axios.get(
                    this.url + "/merch/sample/month-wise-sample-requisition-data",
                    { params: { month_year: this.fields.month_year } }
                );
                this.rawData = response.data.data;
            } catch {
                this.rawData = [];
            } finally {
                this.pageLoader = false;
                this.scrollToToday();
            }
        },

        scrollToToday() {
            this.$nextTick(() => {
                const wrapper = this.$refs.scrollWrapper;
                const todayCol = this.$refs.todayCol?.[0];

                if (wrapper && todayCol) {
                    const offset = todayCol.offsetLeft - 390;
                    wrapper.scrollTo({ left: offset, behavior: "smooth" });
                }
            });
        },

        getMonthYearName(monthYear) {
            const [year, month] = monthYear.split("-");
            return new Date(year, month - 1).toLocaleString("default", { month: "long" }) + " " + year;
        },

        getDayHeader(day) {
            const [year, month] = this.fields.month_year.split("-");
            const date = new Date(year, month - 1, day);
            return `${date.toLocaleString("default", { month: "short" })}-${day}`;
        },

        exportToExcel() {
            const wb = XLSX.utils.book_new();
            const monthYear = this.getMonthYearName(this.fields.month_year);

            const excelData = [];

            // 1) Title
            excelData.push([`Sample Requisition Report - ${monthYear}`]);
            excelData.push([]); // Empty row

            // 2) Headers
            const headers = ['Unit', 'Buyer', 'Requisition Qty', 'Delivery Qty'];

            // Add day columns and week total columns
            this.weekGroups.forEach((week, weekIndex) => {
                // Day columns for this week
                week.forEach(day => {
                    headers.push(this.getDayHeader(day));
                });
                // Week total columns
                headers.push(`Week ${weekIndex + 1} Req Total`);
                headers.push(`Week ${weekIndex + 1} Del Total`);
            });

            headers.push('Pending');
            excelData.push(headers);

            // 3) Data rows
            this.groupedByUnit.forEach(unitBlock => {
                // Normal rows
                unitBlock.rows.forEach(row => {
                    const rowData = [
                        unitBlock.unit_name,
                        row.buyer_short,
                        row.totalQuantity,
                        row.totalDelivery
                    ];

                    // Add day data and week totals
                    this.weekGroups.forEach((week, weekIndex) => {
                        // Day data
                        week.forEach(day => {
                            const qty = row.dayQuantity[day] || 0;
                            const del = row.dayDeliveryQty[day] || 0;
                            rowData.push(`${qty}/${del}`);
                        });
                        // Week totals
                        const weekTotal = row.weekTotals?.[weekIndex] || { req: 0, del: 0 };
                        rowData.push(weekTotal.req);
                        rowData.push(weekTotal.del);
                    });

                    rowData.push(row.pending);
                    excelData.push(rowData);
                });

                // Unit summary row
                const summaryData = [
                    '',
                    unitBlock.summary.buyer_short,
                    unitBlock.summary.totalQuantity,
                    unitBlock.summary.totalDelivery
                ];

                this.weekGroups.forEach((week, weekIndex) => {
                    // Day summary
                    week.forEach(day => {
                        const qty = unitBlock.summary.dayQuantity[day] || 0;
                        const del = unitBlock.summary.dayDeliveryQty[day] || 0;
                        summaryData.push(`${qty}/${del}`);
                    });
                    // Week summary totals
                    const weekSummary = unitBlock.summary.weekTotals?.[weekIndex] || { req: 0, del: 0 };
                    summaryData.push(weekSummary.req);
                    summaryData.push(weekSummary.del);
                });

                summaryData.push(unitBlock.summary.pending);
                excelData.push(summaryData);

                // Empty separator row
                excelData.push(['']);
            });

            // 4) Overall Grand Total Row
            const grandTotalRow = [
                'GRAND TOTAL',
                '',
                this.overallTotal.totalQuantity,
                this.overallTotal.totalDelivery
            ];

            this.weekGroups.forEach((week, weekIndex) => {
                // Day grand totals
                week.forEach(day => {
                    const qty = this.overallTotal.dayQuantity[day] || 0;
                    const del = this.overallTotal.dayDeliveryQty[day] || 0;
                    grandTotalRow.push(`${qty}/${del}`);
                });
                // Week grand totals
                const weekGrandTotal = this.overallTotal.weekTotals?.[weekIndex] || { req: 0, del: 0 };
                grandTotalRow.push(weekGrandTotal.req);
                grandTotalRow.push(weekGrandTotal.del);
            });

            grandTotalRow.push(this.overallTotal.pending);
            excelData.push(grandTotalRow);

            const ws = XLSX.utils.aoa_to_sheet(excelData);

            // Merge title row
            ws['!merges'] = [
                { s: { r: 0, c: 0 }, e: { r: 0, c: headers.length - 1 } }
            ];

            // Column widths
            ws['!cols'] = headers.map(h => ({ wch: Math.max(h.length, 12) }));

            XLSX.utils.book_append_sheet(wb, ws, `Sample Report - ${monthYear}`);
            const filename = `Sample_Requisition_${monthYear.replace(' ', '_')}.xlsx`;
            XLSX.writeFile(wb, filename);
        }
    }
};
</script>

<style scoped>
.sample-scroll-wrapper {
    overflow-x: auto;
    width: 100%;
    border: 1px solid #eee;
    border-radius: 6px;
}

.sample-table {
    width: max-content;
    border-collapse: separate !important;
    border-spacing: 0;
    font-size: 13px;
    background: white;
}

.sample-table th {
    background: #4b98a7;
    color: white;
    font-weight: 600;
    white-space: nowrap;
    padding: 8px 12px;
    text-align: center;
    border-right: 1px solid #fff;
}

.sample-table td {
    border: 1px solid #ddd;
    padding: 8px 12px;
    white-space: nowrap;
}

.sticky-col {
    position: sticky;
    background: #fff;
    z-index: 5;
}

/* Corrected sticky positions */
.col-1 {
    left: 0;
    width: 80px;
    z-index: 10;
}

.col-2 {
    left: 80px;
    width: 100px;
    z-index: 10;
}

.col-3 {
    left: 180px;
    width: 100px;
    z-index: 20;
}

.col-4 {
    left: 297px;
    width: 100px;
    z-index: 10;
}

.unit-col {
    background: #eef3ff !important;
    font-weight: 600;
}

.summary-row {
    background: #FFF7CC !important;
    font-weight: 700;
}

.gross-total-row {
    background: #f7dcdd !important;
    color: white !important;
    font-weight: 800 !important;
    font-size: 14px;
}

.gross-total-row td {
    border-color: #f0f9f8 !important;
}

.today-highlight {
    background: #e0885b !important;
    color: #fff !important;
    font-weight: 600 !important;
}

/* Week total styling */
.week-total-header {
    background: #2c7873 !important;
    color: white;
    font-weight: bold;
}

.week-total-sub {
    background: #2c7873 !important;
    color: white;
    font-size: 12px;
}

.week-total-cell {
    background: #f0f9f8 !important;
    font-weight: 600;
    border-left: 2px solid #2c7873 !important;
    border-right: 2px solid #2c7873 !important;
}

.day-header {
    background: #5ba4a7 !important;
}

.sub-header {
    background: #5ba4a7 !important;
    font-size: 12px;
}

.top-search-month {
    position: absolute;
    gap: 10px;
    right: 25px;
    margin-top: -65px;
}

.month-title span {
    font-size: 24px !important;
}

/* Ensure proper borders */
.sample-table th, .sample-table td {
    border: 1px solid #dee2e6;
}
</style>
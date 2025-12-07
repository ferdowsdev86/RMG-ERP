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
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="month_selection"> <input type="month" v-model="fields.month_year" @input="loadData"
                        class="form-control top-search-month" /> </div>
                <button @click="exportToExcel" :disabled="groupedRows.length === 0" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
            </div>

            <!-- Month Title -->
            <div class="month_showing">
                <h5 class="text-center month-title">
                    <span class="text-primary fw-bold text-capitalize">
                        {{ getMonthYearName(fields.month_year) }}
                    </span>
                </h5>
            </div>

            <!-- Dynamic Table -->
            <div class="sample-scroll-wrapper" v-if="groupedRows.length > 0">

                <table class="sample-table">
                    <thead>
                        <tr>
                            <th class="sticky-col col-1 text-center">Unit</th>
                            <th class="sticky-col col-2 text-center">Buyer</th>
                            <th class="sticky-col col-3 text-center">Capacity</th>
                            <th class="sticky-col col-4 text-center">Requisition Qty</th>
                            <th class="sticky-col col-5 text-center">Delivery Qty</th>
                            <th class="sticky-col col-6 text-center">Pending</th>

                            <th v-for="d in monthDays" :key="d" class="text-center"
                                :class="{ 'today-highlight': d === todayDay }">
                                {{ getDayHeader(d) }}
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        <template v-for="(unitBlock, uIndex) in groupedByUnit">

                            <tr v-for="(row, rIndex) in unitBlock.rows" :key="uIndex + '-' + rIndex">

                                <td v-if="rIndex == 0" :rowspan="unitBlock.rows.length + 1"
                                    class="sticky-col col-1 unit-col text-center">

                                    {{ unitBlock.unit_name }}
                                </td>

                                <td class="sticky-col col-2 text-center">{{ row.buyer_short }}</td>
                                <td class="sticky-col col-3 text-center">—</td>
                                <td class="sticky-col col-4 text-center">{{ row.totalQuantity }}</td>
                                <td class="sticky-col col-5 text-center">{{ row.totalDelivery }}</td>
                                <td class="sticky-col col-6 text-center">{{ row.pending }}</td>

                                <td v-for="d in monthDays" :key="d" class="text-center"
                                    :class="{ 'today-highlight': d === todayDay }">
                                    <span v-if="row.dayQuantity[d] || row.dayDeliveryQty[d]">
                                        <strong>{{ row.dayQuantity[d] ?? 0 }}</strong> /
                                        <span>{{ row.dayDeliveryQty[d] ?? 0 }}</span>
                                    </span>
                                    <span v-else>—</span>
                                </td>

                            </tr>

                            <!-- Summary -->
                            <tr class="summary-row">

                                <td class="sticky-col col-2 text-center" style="background:#FFF7CC;">TOTAL</td>
                                <td class="sticky-col col-3 text-center" style="background:#FFF7CC;">—</td>
                                <td class="sticky-col col-4 text-center" style="background:#FFF7CC;">{{
                                    unitBlock.summary.totalQuantity }}</td>
                                <td class="sticky-col col-5 text-center" style="background:#FFF7CC;">{{
                                    unitBlock.summary.totalDelivery }}</td>
                                <td class="sticky-col col-6 text-center" style="background:#FFF7CC;">{{
                                    unitBlock.summary.pending }}</td>

                                <td v-for="d in monthDays" :key="'sum-' + d" class="text-center">
                                    {{ unitBlock.summary.dayQuantity[d] ?? "—" }}
                                    /
                                    {{ unitBlock.summary.dayDeliveryQty[d] ?? "—" }}
                                </td>
                            </tr>

                        </template>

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
                        pending: 0
                    };
                }
                const day = parseInt(item.required_date.slice(-2));
                const quantity = Number(item.quantity) || 0;
                const delivery_qty = Number(item.delivery_qty) || 0;
                if (!rows[key].dayQuantity[day]) rows[key].dayQuantity[day] = 0;
                rows[key].dayQuantity[day] += quantity;
                if (!rows[key].dayDeliveryQty[day]) rows[key].dayDeliveryQty[day] = 0;
                rows[key].dayDeliveryQty[day] += delivery_qty;
                rows[key].totalQuantity += quantity;
                rows[key].totalDelivery += delivery_qty;
            });
            Object.values(rows).forEach(r => {
                r.pending = r.totalQuantity - r.totalDelivery;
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
                    dayDeliveryQty: {}
                };
                unit.rows.forEach(r => {
                    summary.totalQuantity += r.totalQuantity;
                    summary.totalDelivery += r.totalDelivery;
                    Object.keys(r.dayQuantity).forEach(day => {
                        if (!summary.dayQuantity[day]) summary.dayQuantity[day] = 0;
                        summary.dayQuantity[day] += r.dayQuantity[day];
                    });
                    Object.keys(r.dayDeliveryQty).forEach(day => {
                        if (!summary.dayDeliveryQty[day]) summary.dayDeliveryQty[day] = 0;
                        summary.dayDeliveryQty[day] += r.dayDeliveryQty[day];
                    });
                });
                summary.pending = summary.totalQuantity - summary.totalDelivery;
                unit.summary = summary;
                return unit;
            });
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
            } catch (err) {
                console.error(err);
                this.rawData = [];
            } finally {
                this.pageLoader = false;
            }
        },
        getMonthYearName(monthYear) {
            if (!monthYear) return "";
            const [year, month] = monthYear.split("-");
            const name = new Date(year, month - 1)
                .toLocaleString("default", { month: "long" });
            return `${name} ${year}`;
        },
        getDayHeader(day) {
            const [year, month] = this.fields.month_year.split("-");
            const date = new Date(year, month - 1, day);
            const shortMonth = date.toLocaleString("default", { month: "short" });
            return `${shortMonth}-${day}`;
        },
        isToday(day) {
            const [year, month] = this.fields.month_year.split("-");

            const d = new Date();
            return d.getDate() == day &&
                d.getMonth() + 1 == Number(month) &&
                d.getFullYear() == Number(year);
        },
        exportToExcel() {
            const wb = XLSX.utils.book_new();
            const monthYear = this.getMonthYearName(this.fields.month_year);

            const excelData = [];

            // 1) Headers: fixed part first
            const headers = ['Unit', 'Buyer', 'Capacity', 'Requisition Qty', 'Delivery Qty'];

            // 2) Day columns in ASC order: Sep-1, Sep-2, ..., Sep-30
            this.monthDays.forEach(day => {
                headers.push(this.getDayHeader(day));   // e.g. "Sep-1"
            });

            // 3) Pending at the end
            headers.push('Pending');

            excelData.push(headers);

            // 4) Data rows in same order
            this.groupedByUnit.forEach(unitBlock => {
                // Normal rows
                unitBlock.rows.forEach(row => {
                    const rowData = [
                        unitBlock.unit_name,
                        row.buyer_short,
                        '',
                        row.totalQuantity,
                        row.totalDelivery
                    ];

                    // Day wise qty/delivery in ASC order
                    this.monthDays.forEach(day => {
                        const qty = row.dayQuantity[day] || 0;
                        const del = row.dayDeliveryQty[day] || 0;
                        rowData.push(`${qty}/${del}`);
                    });

                    // Pending at the end
                    rowData.push(row.pending);
                    excelData.push(rowData);
                });

                // Summary row (TOTAL)
                const summaryData = [
                    '',
                    unitBlock.summary.buyer_short,
                    '',
                    unitBlock.summary.totalQuantity,
                    unitBlock.summary.totalDelivery
                ];

                this.monthDays.forEach(day => {
                    const qty = unitBlock.summary.dayQuantity[day] || 0;
                    const del = unitBlock.summary.dayDeliveryQty[day] || 0;
                    summaryData.push(`${qty}/${del}`);
                });

                summaryData.push(unitBlock.summary.pending);
                excelData.push(summaryData);

                // Optional empty separator row
                excelData.push(['']);
            });

            const ws = XLSX.utils.aoa_to_sheet(excelData);

            // Column widths
            ws['!cols'] = headers.map(h => ({ wch: Math.max(h.length, 12) }));

            // Title row above header
            XLSX.utils.sheet_add_aoa(ws, [[`Sample Requisition Report - ${monthYear}`]], { origin: -1 });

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
    min-height: 45px;
}

/* Sticky base */
.sticky-col {
    position: sticky;
    background: #fff;
    z-index: 5;
}

/* widths */
.col-1 {
    left: 0;
    width: 80px;
    z-index: 10;
}

.col-2 {
    left: 80px;
    width: 100px;
}

.col-3 {
    left: 180px;
    width: 90px;
}

.col-4 {
    left: 270px;
    width: 110px;
}

.col-5 {
    left: 380px;
    width: 100px;
}

.col-6 {
    left: 480px;
    width: 100px;
}

/* Highlight grouped label */
.unit-col {
    background: #eef3ff !important;
    font-weight: 600;
}

/* Summary */
.summary-row {
    background: #FFF7CC !important;
    font-weight: 700;
}

/* Month title fix */
.month-title span {
    font-size: 18px !important;
}

.today-highlight {
    background: #e0885b !important;
    color: #fff !important;
    /* yellow */
    font-weight: 600 !important;
}

.top-search-month {
    width: 200px;
    position: absolute;
    right: 25px;
    margin-top: -84px;
}
</style>

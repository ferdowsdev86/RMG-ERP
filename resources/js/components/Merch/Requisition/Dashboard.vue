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
                <div class="month_selection">
                    <input type="month" v-model="fields.month_year" @input="loadData"
                        class="form-control top-search-month" />
                </div>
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
            <div class="table-responsive fixed-table-wrapper" v-if="groupedRows.length > 0">
                <table class="table table-bordered table-hover table-fixed">
                    <thead class="bg-primary text-center text-white">
                        <tr>
                            <th class="col-unit">Unit</th>
                            <th class="col-buyer">Buyer</th>
                            <th class="col-capacity">Capacity</th>
                            <th class="col-request">Request Qty</th>
                            <th class="col-actual">Actual Qty</th>
                            <th v-for="d in monthDays" :key="'head-' + d" class="date-col">
                                {{ getDayHeader(d) }}
                            </th>
                            <th class="col-pending">Pending</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <!-- GROUPED BY UNIT -->
                        <template v-for="(unitBlock, uIndex) in groupedByUnit">
                            <!-- Normal rows -->
                            <tr v-for="(row, rIndex) in unitBlock.rows" :key="'row-' + uIndex + '-' + rIndex">
                                <td v-if="rIndex === 0" :rowspan="unitBlock.rows.length + 1"
                                    class="align-middle fw-bold">
                                    {{ unitBlock.unit_name }}
                                </td>
                                <td>{{ row.buyer_short }}</td>
                                <td>—</td>
                                <td class="fw-bold">{{ row.totalQuantity }}</td>
                                <td class="fw-bold">{{ row.totalDelivery }}</td>
                                <td v-for="d in monthDays" :key="'cell-' + rIndex + '-' + d" class="date-col">
                                    <span v-if="row.dayQuantity[d] || row.dayDeliveryQty[d]">
                                        {{ row.dayQuantity[d] ?? 0 }} / {{ row.dayDeliveryQty[d] ?? 0 }}
                                    </span>
                                    <span v-else class="text-muted">—</span>
                                </td>
                                <td class="fw-bold text-danger">{{ row.pending }}</td>
                            </tr>
                            <!-- Summary Row -->
                            <tr class="bg-warning fw-bold">
                                <td>{{ unitBlock.summary.buyer_short }}</td>
                                <td>—</td>
                                <td>{{ unitBlock.summary.totalQuantity }}</td>
                                <td>{{ unitBlock.summary.totalDelivery }}</td>
                                <td v-for="d in monthDays" :key="'sum-' + uIndex + '-' + d" class="date-col">
                                    <span
                                        v-if="unitBlock.summary.dayQuantity[d] || unitBlock.summary.dayDeliveryQty[d]">
                                        {{ unitBlock.summary.dayQuantity[d] ?? 0 }} / {{
                                            unitBlock.summary.dayDeliveryQty[d] ?? 0 }}
                                    </span>
                                    <span v-else>—</span>
                                </td>
                                <td>{{ unitBlock.summary.pending }}</td>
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
        exportToExcel() {
            const wb = XLSX.utils.book_new();
            const monthYear = this.getMonthYearName(this.fields.month_year);

            const excelData = [];

            // 1) Headers: fixed part first
            const headers = ['Unit', 'Buyer', 'Capacity', 'Request Qty', 'Actual Qty'];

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
.top-search-month {
    width: 200px;
    position: absolute;
    right: 25px;
    margin-top: -84px;
}


/* Month title fix */
.month-title span {
    font-size: 18px !important;
}


/* Table Fix */
.table-fixed {
    table-layout: fixed !important;
    width: 100%;
    white-space: nowrap;
}


.fixed-table-wrapper {
    overflow-x: auto;
    width: 100%;
}


/* Column widths */
.col-unit {
    width: 110px;
}


.col-buyer {
    width: 110px;
}


.col-capacity {
    width: 110px;
}


.col-request {
    width: 120px;
}


.col-actual {
    width: 120px;
}


.col-pending {
    width: 120px;
}


.date-col {
    width: 100px;
    text-align: center;
}
</style>

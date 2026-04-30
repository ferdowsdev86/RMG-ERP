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
            <!-- Top Bar -->
            <div class="top-search-month">
                <div class="month_selection">
                    <input type="month" v-model="fields.month_year" @input="loadData" class="form-control" />
                </div>
            </div>

            <!-- Month Title -->
            <div class="month_showing">
                <h5 class="text-center month-title">
                    <span class="fw-bold uppercase">
                        Month of {{ getMonthYearName(fields.month_year) }}
                    </span>
                </h5>
            </div>

            <!-- Dynamic Table -->
            <div class="sample-scroll-wrapper" ref="scrollWrapper" v-if="groupedRows.length > 0">
                <table class="sample-table table table-bordered table-sm">
                    <thead>
                        <!-- ===== ROW 1 : FIXED COLUMNS + WEEK GROUPS ===== -->
                        <tr>
                            <th 
                                class="sticky-col col-1 text-center bg-primary cursor-pointer" 
                                rowspan="3"
                                @click="openUnitSampleProductionDetails(fields.month_year)"
                            >
                                Unit
                            </th>
                            <th class="sticky-col col-2 text-center bg-primary" rowspan="3">Buyer</th>
                            <th class="sticky-col col-3 text-center bg-primary" rowspan="3">Requisition Qty</th>
                            <th class="sticky-col col-4 text-center bg-primary" rowspan="3">Production Qty</th>

                            <!-- Generate Week groups -->
                            <th v-for="(week, index) in weekGroups" :key="'week-' + index"
                                class="text-center bg-primary font-bold" :colspan="week.length + 2" style="z-index:10">
                                Week {{ index + 1 }}
                            </th>

                            <th class="text-center bg-primary vertical-center" rowspan="3">Pending</th>
                        </tr>

                        <!-- ===== ROW 2 : WEEK TOTALS SUB-HEADER ===== -->
                        <tr>
                            <template v-for="(week, weekIndex) in weekGroups">
                                <th v-for="d in week" :key="'day-' + d" class="text-center bg-primary"
                                    :ref="d === todayDay ? 'todayCol' : null"
                                    :class="{ 'today-highlight': d === todayDay }">
                                    {{ getDayHeader(d) }}
                                </th>
                                <!-- Week Total columns -->
                                <th class="text-center week-total-header bg-primary" :colspan="2">Week {{ weekIndex + 1
                                    }} Total
                                </th>
                            </template>
                        </tr>

                        <!-- ===== ROW 3 : SUB-HEADERS FOR DAYS AND WEEK TOTALS ===== -->
                        <tr>
                            <template v-for="week in weekGroups">
                                <th v-for="d in week" :key="'subday-' + d" class="text-center bg-primary"
                                    :class="{ 'today-highlight': d === todayDay }">
                                    Req / Prod
                                </th>
                                <!-- Week Total sub-headers -->
                                <th class="text-center week-total-sub">Req</th>
                                <th class="text-center week-total-sub">Prod</th>
                            </template>
                        </tr>
                    </thead>

                    <tbody>
                        <template v-for="(unitBlock, uIndex) in groupedByUnit">
                            <!-- Normal Data Rows -->
                            <tr v-for="(row, rIndex) in unitBlock.rows" :key="uIndex + '-' + rIndex">
                                <td v-if="rIndex === 0" :rowspan="unitBlock.rows.length + 1"
                                    class="sticky-col col-1 unit-col text-center cursor-pointer"
                                    @click="openSampleProductionDetails(row.unit_id, fields.month_year)">
                                    {{ unitBlock.unit_name }}
                                </td>

                                <td class="sticky-col col-2 text-center">{{ row.buyer_short }}</td>
                                <td class="sticky-col col-3 text-center cursor-pointer"
                                    @click="openMonthDetails(unitBlock.unit_id, row.buyer, fields.month_year)">{{
                                        row.totalQuantity }}</td>
                                <td class="sticky-col col-4 text-center cursor-pointer"
                                    @click="openMonthDetails(unitBlock.unit_id, row.buyer, fields.month_year)">{{
                                        row.totalDelivery }}</td>

                                <!-- Day-wise data -->
                                <template v-for="(week, weekIndex) in weekGroups">
                                    <td v-for="d in week" :key="d" class="text-center day-cell"
                                        :ref="d === todayDay ? 'todayCol' : null"
                                        :class="{ 'row-today-highlight': d === todayDay }">
                                        <span v-if="row.dayQuantity[d] || row.dayDeliveryQty[d]"
                                            @click="openDayDetails(row.unit_id, row.buyer, d)" class="cursor-pointer">
                                            <span>{{ row.dayQuantity[d] ?? 0 }}</span> /
                                            <span>{{ row.dayDeliveryQty[d] ?? 0 }}</span>
                                        </span>
                                        <span v-else class="text-primary">-</span>
                                    </td>
                                    <!-- Week totals for this row -->
                                    <td class="text-center week-total-cell cursor-pointer"
                                        @click="openWeekDetails(row.unit_id, row.buyer, weekIndex)">
                                        {{ row.weekTotals?.[weekIndex]?.req || 0 }}
                                    </td>
                                    <td class="text-center week-total-cell cursor-pointer"
                                        @click="openWeekDetails(row.unit_id, row.buyer, weekIndex)">
                                        {{ row.weekTotals?.[weekIndex]?.del || 0 }}
                                    </td>
                                </template>

                                <td class="text-center">{{ row.pending }}</td>
                            </tr>

                            <!-- Unit Summary Row -->
                            <tr class="summary-row table-success">
                                <td class="sticky-col-us col-2 text-center table-success font-weight-bold">TOTAL</td>
                                <td class="sticky-col-us col-3 text-center table-success font-weight-bold cursor-pointer"
                                    @click="openMonthDetails(unitBlock.unit_id, null, fields.month_year)">
                                    {{ unitBlock.summary.totalQuantity }}
                                </td>
                                <td class="sticky-col-us col-4 text-center table-success font-weight-bold cursor-pointer"
                                    @click="openMonthDetails(unitBlock.unit_id, null, fields.month_year)">
                                    {{ unitBlock.summary.totalDelivery }}
                                </td>

                                <!-- Day-wise summary -->
                                <template v-for="(week, weekIndex) in weekGroups">
                                    <td v-for="d in week" :key="'sum-' + d" class="text-center font-weight-bold">
                                        <span
                                            v-if="unitBlock.summary.dayQuantity[d] || unitBlock.summary.dayDeliveryQty[d]"
                                            @click="openDayDetails(unitBlock.unit_id, null, d)" class="cursor-pointer">
                                            {{ unitBlock.summary.dayQuantity[d] ?? 0 }} /
                                            {{ unitBlock.summary.dayDeliveryQty[d] ?? 0 }}
                                        </span>
                                        <span v-else class="text-primary">-</span>
                                    </td>
                                    <!-- Week totals for summary -->
                                    <td class="text-center week-total-cell table-success font-weight-bold cursor-pointer"
                                        @click="openWeekDetails(unitBlock.unit_id, null, weekIndex)">
                                        {{ unitBlock.summary.weekTotals?.[weekIndex]?.req || 0 }}
                                    </td>
                                    <td class="text-center week-total-cell table-success font-weight-bold cursor-pointer"
                                        @click="openWeekDetails(unitBlock.unit_id, null, weekIndex)">
                                        {{ unitBlock.summary.weekTotals?.[weekIndex]?.del || 0 }}
                                    </td>
                                </template>

                                <td class="text-center table-success font-weight-bold">{{ unitBlock.summary.pending }}
                                </td>
                            </tr>
                        </template>

                        <!-- ===== OVERALL GROSS TOTAL ROW ===== -->
                        <tr class="gross-total-row">
                            <td class="sticky-col col-1 text-center" colspan="2">GRAND TOTAL</td>
                            <td class="sticky-col col-3 text-center">
                                {{ overallTotal.totalQuantity }}
                            </td>
                            <td class="sticky-col col-4 text-center">
                                {{ overallTotal.totalDelivery }}
                            </td>

                            <!-- Day-wise grand totals -->
                            <template v-for="(week, weekIndex) in weekGroups">
                                <td v-for="d in week" :key="'grand-day-' + d" class="text-center">
                                    <span v-if="overallTotal.dayQuantity[d] || overallTotal.dayDeliveryQty[d]">
                                        {{ overallTotal.dayQuantity[d] ?? 0 }} /
                                        {{ overallTotal.dayDeliveryQty[d] ?? 0 }}
                                    </span>
                                    <span v-else class="text-primary">-</span>
                                </td>
                                <!-- Week-wise grand totals -->
                                <td class="text-center">
                                    {{ overallTotal.weekTotals?.[weekIndex]?.req || 0 }}
                                </td>
                                <td class="text-center">
                                    {{ overallTotal.weekTotals?.[weekIndex]?.del || 0 }}
                                </td>
                            </template>

                            <td class="text-center">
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

        <!-- Popup for Details -->
        <div v-if="showPopup" class="popup-layer">
            <div class="popup-box">
                <div class="flex items-center justify-between">
                    <div class="text-left">
                        <h4>{{ popupTitle }}</h4>
                        <div class="popup-subtitle" v-if="popupSubtitle">
                            {{ popupSubtitle }}
                        </div>
                        <!-- Requisition Qty: {{this.modalData.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0)}} -->
                        Requisition Qty: {{ filteredTotalQty() }}
                        |
                        Production Qty:
                        {{ filteredProdQty() }}
                        |
                        Lag Panel Qty:
                        {{ filteredTotalProdLagQty() }}
                        |
                        Total Production Qty:
                        {{ filteredTotalProdQty() }}
                        |
                        Delivery Qty: {{this.modalData.reduce((sum, item) => sum + (Number(item.delivery_qty) || 0),
                            0)}}
                    </div>

                    <div class="ml-auto text-right">
                        <button class="btn btn-success me-2" @click="exportPopupToExcel"
                            :disabled="modalData.length === 0">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered mt-2">
                        <thead>
                            <tr>
                                <th class="bg-primary text-center text-white nowrap">Sample No</th>
                                <th class="bg-primary text-center text-white nowrap">Sample Type</th>
                                <th class="bg-primary text-center text-white nowrap">Order No</th>
                                <th class="bg-primary text-center text-white nowrap">Unit</th>
                                <th class="bg-primary text-center text-white nowrap">Buyer</th>
                                <th class="bg-primary text-center text-white nowrap">Style</th>
                                <th class="bg-primary text-center text-white nowrap">Color</th>
                                <th class="bg-primary text-center text-white nowrap">Size - Size Qty</th>
                                <th class="bg-primary text-center text-white nowrap">SMV</th>
                                <th class="bg-primary text-center text-white nowrap">Requisition Qty</th>
                                <th class="bg-primary text-center text-white nowrap">Requisition Date</th>
                                <th class="bg-primary text-center text-white nowrap">Required Date</th>
                                <th class="bg-primary text-center text-white nowrap">Production Date</th>
                                <th class="bg-primary text-center text-white nowrap">Production Qty</th>
                                <!-- <th class="bg-primary text-center text-white nowrap">Lag Panel Qty</th> -->
                                <th class="bg-primary text-center text-white nowrap">Delivery Qty</th>
                                <th class="bg-primary text-center text-white nowrap">Delivery Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="r in modalData" :key="r.req_no">
                                <td class="text-center nowrap">{{ r.req_no ? r.req_no : '-' }}</td>
                                <td class="text-center nowrap">{{ r.sample_name ? r.sample_name : '-' }}</td>
                                <td class="text-center nowrap">{{ r.order_code ? r.order_code : '-' }}</td>
                                <td class="text-center nowrap">{{ r.hr_unit_short_name ? r.hr_unit_short_name : '-' }}
                                </td>
                                <td class="text-center nowrap">{{ r.b_shortname ? r.b_shortname : '-' }}</td>
                                <td class="nowrap">{{ r.stl_no ? r.stl_no : '-' }}</td>

                                <td class="nowrap">{{ r.color ? r.color : '-' }}</td>
                                <td class="nowrap">{{ r.size ? r.size : '-' }}</td>
                                <td class="nowrap">
                                    {{ r.stl_smv ? r.stl_smv : '-' }}
                                    <span v-if="r.exclude_status == 1" class="text-red">(Lag Panel)</span>
                                </td>
                                <td class="text-center nowrap">{{ r.quantity ? r.quantity : '-' }}</td>
                                <td class="text-center nowrap">{{ r.requisition_date ? r.requisition_date : '-' }}</td>
                                <td class="text-center nowrap">{{ r.required_date ? r.required_date : '-' }}</td>
                                <td class="text-center nowrap">{{ r.action_date ? r.action_date : '-' }}</td>
                                <td class="text-center nowrap">{{ r.sewing_qty ? r.sewing_qty : '-' }}</td>
                                <!-- <td class="text-center nowrap">{{ (r.exclude_status == 1?r.sewing_qty:'-') }}</td> -->
                                <td class="text-center nowrap">{{ r.delivery_qty ? r.delivery_qty : '-' }}</td>
                                <td class="text-center nowrap">{{ r.sample_delevary_date ? r.sample_delevary_date : '-'
                                    }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button class="btn btn-danger" @click="closePopup">Close</button>
                </div>
            </div>
        </div>

        <!-- production wise popup for details -->
        <div v-if="showSampleProductionPopup" class="popup-layer">
            <div class="popup-box">
                <div class="flex items-center justify-between">
                    <div class="text-left">
                        <h4>{{ popupTitle }}</h4>
                        <div class="popup-subtitle" v-if="popupSubtitle">
                            {{ popupSubtitle }}
                        </div>
                    </div>

                    <div class="ml-auto text-right">
                        <button class="btn btn-success me-2" @click="exportProductionPopupToExcel"
                            :disabled="modalSampleProduction.length === 0">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered mt-2 popup-table" id="popupProductionTable">
                        <thead>
                            <tr>
                                <th class="bg-primary text-center text-white nowrap">Date</th>
                                <th class="bg-primary text-center text-white nowrap">Required Qty</th>
                                <th class="bg-primary text-center text-white nowrap">Target</th>
                                <th class="bg-primary text-center text-white nowrap">Achievement (w/Lag Panel)</th>
                                <th class="bg-primary text-center text-white nowrap">Achievement</th>
                                <th class="bg-primary text-center text-white nowrap">AVG SMV</th>
                                <th class="bg-primary text-center text-white nowrap">MP</th>
                                <th class="bg-primary text-center text-white nowrap">Output/Person</th>
                                <th class="bg-primary text-center text-white nowrap">WH</th>
                                <th class="bg-primary text-center text-white nowrap">Effi(%)</th>
                                <th class="bg-primary text-center text-white nowrap">Remarks</th>
                            </tr>

                            <!-- TOTAL ROW -->
                            <tr class="bg-light fw-bold">
                                <td class="text-center nowrap">TOTAL</td>
                                <td class="text-center nowrap">{{ totalRow.sum_required_qty }}</td>
                                <td class="text-center nowrap">{{ totalRow.sum_target }}</td>
                                <td class="text-center nowrap">{{ totalRow.sum_total_achievement }}</td>
                                <td class="text-center nowrap">{{ totalRow.sum_achievement }}</td>
                                <td class="text-center nowrap">{{ totalRow.avg_smv }}</td>
                                <td class="text-center nowrap">{{ totalRow.avg_mp }}</td>
                                <td class="text-center nowrap">{{ totalRow.avg_output_person }}</td>
                                <td class="text-center nowrap">{{ totalRow.avg_wh }}</td>
                                <td class="text-center nowrap" style="background:#dbeafe;color:#1d4ed8">
                                  {{ totalRow.avg_monthly_efficiency }}%
                                </td>
                                <td class="text-center nowrap">-</td>
                            </tr>
                        </thead>

                        <tbody>
                            <tr v-for="m in modalSampleProduction" :key="m.date" :class="m.bg_color">
                                <td class="text-center nowrap">{{ m.date ?? '-' }}</td>
                                <td class="text-center nowrap">{{ m.required_qty ?? '-' }}</td>
                                <td class="text-center nowrap">{{ m.target || '-' }}</td>
                                <td class="text-center nowrap">{{ m.total_achievement || '-' }}</td>
                                <td class="text-center nowrap">{{ m.achievement || '-' }}</td>
                                <td class="text-center nowrap">{{ m.avg_smv ?? '-' }}</td>
                                <td class="text-center nowrap">{{ m.mp || '-' }}</td>
                                <td class="text-center nowrap">{{ m.output_person > 0 ? m.output_person : '-' }}</td>
                                <td class="text-center nowrap">{{ m.wh || '-' }}</td>
                                <td class="text-center nowrap">{{ m.efficiency > 0 ? m.efficiency : '-' }}</td>
                                <td class="text-center nowrap">{{ m.remarks ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button class="btn btn-danger" @click="closeSampleProductionPopup">Close</button>
                </div>
            </div>
        </div>

        <!-- production unit wise popup for details -->
        <div v-if="showUnitSampleProductionPopup" class="popup-layer">
            <div class="popup-box unit-production-popup">
                <div class="flex items-center justify-between mb-3">
                    <div class="text-left">
                        <h4>{{ popupTitle }} - Unit Wise Daily Production</h4>
                        <div class="popup-subtitle" v-if="popupSubtitle">
                            {{ popupSubtitle }}
                        </div>
                    </div>

                    <div class="ml-auto text-right">
                        <button class="btn btn-success me-2" @click="exportUnitProductionPopupToExcel"
                            :disabled="!modalUnitSampleProduction || modalUnitSampleProduction.length === 0">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </button>
                    </div>
                </div>

                <div class="unit-production-wrapper" ref="unitProductionWrapper">
                    <!-- Units Container with Horizontal Scroll -->
                    <div class="units-container" v-if="modalUnitSampleProduction && modalUnitSampleProduction.length > 0">
                        <div v-for="(unit, unitIndex) in modalUnitSampleProduction" :key="unitIndex" class="unit-card">
                            <!-- Unit Header -->
                            <div class="unit-header">
                                <h5>Unit: {{ getUnitName(unit.unit_id) }}</h5>
                            </div>

                            <!-- Unit Table -->
                            <div class="unit-table-container">
                                <table class="table table-bordered unit-production-table">
                                    <thead>
                                        <tr>
                                            <th class="bg-primary text-center text-white nowrap">Date</th>
                                            <th class="bg-primary text-center text-white nowrap">Required<br>Qty</th>
                                            <th class="bg-primary text-center text-white nowrap">Target</th>
                                            <th class="bg-primary text-center text-white nowrap">Achievement<br>(w/Lag Panel)</th>
                                            <th class="bg-primary text-center text-white nowrap">Achievement</th>
                                            <th class="bg-primary text-center text-white nowrap">AVG<br>SMV</th>
                                            <th class="bg-primary text-center text-white nowrap">MP</th>
                                            <th class="bg-primary text-center text-white nowrap">Output/<br>Person</th>
                                            <th class="bg-primary text-center text-white nowrap">WH</th>
                                            <th class="bg-primary text-center text-white nowrap">Effi(%)</th>
                                            <th class="bg-primary text-center text-white nowrap">Remarks</th>
                                        </tr>

                                        <!-- Unit Total Row -->
                                        <tr class="bg-light fw-bold unit-total-row">
                                            <td class="text-center nowrap">TOTAL</td>
                                            <td class="text-center nowrap">{{ getUnitTotal(unit, 'required_qty') }}</td>
                                            <td class="text-center nowrap">{{ getUnitTotal(unit, 'target') }}</td>
                                            <td class="text-center nowrap">{{ getUnitTotal(unit, 'total_achievement') }}</td>
                                            <td class="text-center nowrap">{{ getUnitTotal(unit, 'achievement') }}</td>
                                            <td class="text-center nowrap">{{ getUnitAvg(unit, 'avg_smv') }}</td>
                                            <td class="text-center nowrap">{{ getUnitAvg(unit, 'mp') }}</td>
                                            <td class="text-center nowrap">{{ getUnitAvgOutputPerson(unit) }}</td>
                                            <td class="text-center nowrap">{{ getUnitAvg(unit, 'wh') }}</td>
                                            <td class="text-center nowrap">{{ getUnitAvgEffi(unit) }}</td>
                                            <td class="text-center nowrap">-</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr v-for="(row, rowIndex) in unit.data" :key="rowIndex" :class="row.bg_color">
                                            <td class="text-center nowrap">{{ row.date ?? '-' }}</td>
                                            <td class="text-center nowrap">{{ row.required_qty ?? '-' }}</td>
                                            <td class="text-center nowrap">{{ row.target ?? '-' }}</td>
                                            <td class="text-center nowrap">{{ row.total_achievement ?? '-' }}</td>
                                            <td class="text-center nowrap">{{ row.achievement ?? '-' }}</td>
                                            <td class="text-center nowrap">{{ row.avg_smv ?? '-' }}</td>
                                            <td class="text-center nowrap">{{ row.mp ?? '-' }}</td>
                                            <td class="text-center nowrap">{{ row.mp > 0 ? (row.achievement / row.mp).toFixed(2) : '-' }}</td>
                                            <td class="text-center nowrap">{{ row.wh ?? '-' }}</td>
                                            <td class="text-center nowrap">{{ calculateEfficiency(row) }}</td>
                                            <td class="text-center nowrap">{{ row.remarks ?? '-' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Gap between units (only if not last unit) -->
                            <div v-if="unitIndex < modalUnitSampleProduction.length - 1" class="unit-gap"></div>
                        </div>
                    </div>

                    <!-- No Data Message -->
                    <div v-else class="text-center text-muted py-5">
                        No production data available for any unit.
                    </div>
                </div>

                <div class="text-end mt-3">
                    <button class="btn btn-danger" @click="closeUnitSampleProductionPopup">Close</button>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import * as XLSX from "xlsx-js-style";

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
            showPopup: false,
            showSampleProductionPopup: false,
            showUnitSampleProductionPopup: false,
            modalData: [],
            modalSampleProduction: [],
            modalSampleProductionSummary: null,
            modalUnitSampleProduction: [],
            popupTitle: '',
            popupSubtitle: '',
            popupType: '', // 'day', 'week', 'summary', 'grand'
            filterContext: {
                mode: null,        // "day" | "week" | "month"
                date: null,        // yyyy-mm-dd
                weekRange: null,   // {start, end}
                monthPrefix: null  // yyyy-mm
            },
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
            /*const rows = {};
            const monthPrefix = this.fields.month_year;
            this.rawData.forEach(item => {
                const key = `${item.hr_unit_id}_${item.b_shortname}`;
                if (!rows[key]) {
                    rows[key] = {
                        unit_id: item.hr_unit_id,
                        unit_name: item.hr_unit_short_name,
                        buyer_short: item.b_shortname,
                        buyer: item.buyer,
                        dayQuantity: {},
                        dayDeliveryQty: {},
                        totalQuantity: 0,
                        totalDelivery: 0,
                        pending: 0,
                        weekTotals: []
                    };
                }
                const requiredDate = item.required_date?.toString().slice(0, 10);
                const actionDate   = item.action_date?.toString().slice(0, 10);

                const day = parseInt(item.required_date.slice(-2));
                const sewDay = item.action_date?parseInt(item.action_date.slice(-2)):parseInt(item.required_date.slice(-2));
                const quantity = Number(item.quantity) || 0;
                const delivery_qty = Number(item.sewing_qty) || 0;

                // rows[key].dayQuantity[day] = (rows[key].dayQuantity[day] || 0) + quantity;
                // rows[key].totalQuantity += quantity;
                if (requiredDate?.startsWith(monthPrefix)) {
                    rows[key].dayQuantity[day] =
                        (rows[key].dayQuantity[day] || 0) + quantity;

                    rows[key].totalQuantity += quantity;
                }

                // rows[key].dayDeliveryQty[sewDay] = (rows[key].dayDeliveryQty[sewDay] || 0) + delivery_qty;
                // rows[key].totalDelivery += delivery_qty;

                if (actionDate?.startsWith(monthPrefix)) {
                    rows[key].dayDeliveryQty[sewDay] =
                        (rows[key].dayDeliveryQty[sewDay] || 0) + delivery_qty;

                    rows[key].totalDelivery += delivery_qty;
                }
            });*/
            const rows = {};
            const monthPrefix = this.fields.month_year;

            this.rawData.forEach(item => {
                const key = `${item.hr_unit_id}_${item.b_shortname}`;

                if (!rows[key]) {
                    rows[key] = {
                        unit_id: item.hr_unit_id,
                        unit_name: item.hr_unit_short_name,
                        buyer_short: item.b_shortname,
                        buyer: item.buyer,
                        dayQuantity: {},
                        dayDeliveryQty: {},
                        totalQuantity: 0,
                        totalDelivery: 0,
                        pending: 0,
                        weekTotals: [],
                        monthSeen: new Set(),   // <-- unique req_id month
                        daySeen: {}             // <-- unique req_id per day
                    };
                }

                const requiredDate = item.required_date?.toString().slice(0, 10);
                const actionDate = item.action_date?.toString().slice(0, 10);

                const day = parseInt(item.required_date.slice(-2));
                const sewDay = item.action_date
                    ? parseInt(item.action_date.slice(-2))
                    : day;

                const quantity = Number(item.quantity) || 0;
                const delivery_qty = Number(item.sewing_qty) || 0;
                const reqId = item.req_id;

                /** -------- REQUIRED QTY (req_id wise) -------- */
                if (requiredDate?.startsWith(monthPrefix)) {

                    // --- per-day unique ---
                    if (!rows[key].daySeen[day]) rows[key].daySeen[day] = new Set();
                    if (!rows[key].daySeen[day].has(reqId)) {
                        rows[key].dayQuantity[day] =
                            (rows[key].dayQuantity[day] || 0) + quantity;

                        rows[key].daySeen[day].add(reqId);
                    }

                    // --- monthly total unique ---
                    if (!rows[key].monthSeen.has(reqId)) {
                        rows[key].totalQuantity += quantity;
                        rows[key].monthSeen.add(reqId);
                    }
                }

                /** -------- DELIVERY (unchanged, if needed unique do same logic) -------- */
                if (actionDate?.startsWith(monthPrefix)) {
                    rows[key].dayDeliveryQty[sewDay] =
                        (rows[key].dayDeliveryQty[sewDay] || 0) + delivery_qty;

                    rows[key].totalDelivery += delivery_qty;
                }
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
        },
        totalRow() {
            const data = this.modalSampleProduction;

            // SUM helper
            const sum = (field) =>
                parseFloat(
                    data.reduce((acc, row) => acc + (parseFloat(row[field]) || 0), 0).toFixed(2)
                );

            // AVG helper (ignores 0 & NaN)
            const avg = (field) => {
                const valid = data
                    .map(row => parseFloat(row[field]))
                    .filter(val => !isNaN(val) && val !== 0);

                if (!valid.length) return 0;

                return parseFloat(
                    (valid.reduce((a, b) => a + b, 0) / valid.length).toFixed(2)
                );
            };

            // AVG output/person = avg(achievement/mp)
            const avgOutputPerson = () => {
                const valid = data
                    .map(row =>
                        row.mp > 0 ? row.achievement / row.mp : null
                    )
                    .filter(v => v !== null && !isNaN(v));

                if (!valid.length) return 0;

                return parseFloat(
                    (valid.reduce((a, b) => a + b, 0) / valid.length).toFixed(2)
                );
            };

            // AVG efficiency
            const avgEffi = () => {
                const valid = data
                    .map(row =>
                        row.wh > 0 && row.mp > 0 && row.achievement > 0
                            ? ((row.avg_smv * row.achievement) / ((row.wh * row.mp) * 60)) * 100
                            : null
                    )
                    .filter(v => v !== null && !isNaN(v));

                if (!valid.length) return 0;

                return parseFloat(
                    (valid.reduce((a, b) => a + b, 0) / valid.length).toFixed(2)
                );
            };

            return {
                sum_required_qty: sum("required_qty"),
                sum_target: sum("target"),
                sum_achievement: sum("achievement"),
                sum_total_achievement: sum("total_achievement"),

                avg_mp: avg("mp"),
                avg_wh: avg("wh"),
                avg_smv: avg("avg_smv"),
                avg_output_person: avgOutputPerson(),
                avg_monthly_efficiency: this.modalSampleProductionSummary?.avg_monthly_efficiency ?? avgEffi()
            };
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

        filteredTotalQty() {
            if (!this.modalData || !this.filterContext.mode) return 0;

            return this.modalData
                .filter(item => {
                    const date = item.required_date?.toString().slice(0, 10);
                    if (!date) return false;

                    // DAY FILTER
                    if (this.filterContext.mode === "day") {
                        return date === this.filterContext.date;
                    }

                    // WEEK FILTER
                    if (this.filterContext.mode === "week") {
                        return (
                            date >= this.filterContext.weekRange.start &&
                            date <= this.filterContext.weekRange.end
                        );
                    }

                    // MONTH FILTER
                    if (this.filterContext.mode === "month") {
                        return date.startsWith(this.filterContext.monthPrefix);
                    }

                    return false;
                })
                .reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
        },

        filteredProdQty() {
            if (!this.modalData || !this.filterContext.mode) return 0;

            return this.modalData
                .filter(item => {
                    const date = item.action_date?.toString().slice(0, 10);
                    if (!date) return false;

                    // DAY FILTER
                    if (this.filterContext.mode === "day") {
                        return date === this.filterContext.date;
                    }

                    // WEEK FILTER
                    if (this.filterContext.mode === "week") {
                        return (
                            date >= this.filterContext.weekRange.start &&
                            date <= this.filterContext.weekRange.end
                        );
                    }

                    // MONTH FILTER
                    if (this.filterContext.mode === "month") {
                        return date.startsWith(this.filterContext.monthPrefix);
                    }

                    return false;
                })
                .reduce((sum, item) => {
                    if (item.exclude_status != 0) return sum;
                    return sum + (Number(item.sewing_qty) || 0);
                }, 0);
        },

        filteredTotalProdQty() {
            if (!this.modalData || !this.filterContext.mode) return 0;

            return this.modalData
                .filter(item => {
                    const date = item.action_date?.toString().slice(0, 10);
                    if (!date) return false;

                    // DAY FILTER
                    if (this.filterContext.mode === "day") {
                        return date === this.filterContext.date;
                    }

                    // WEEK FILTER
                    if (this.filterContext.mode === "week") {
                        return (
                            date >= this.filterContext.weekRange.start &&
                            date <= this.filterContext.weekRange.end
                        );
                    }

                    // MONTH FILTER
                    if (this.filterContext.mode === "month") {
                        return date.startsWith(this.filterContext.monthPrefix);
                    }

                    return false;
                })
                .reduce((sum, item) => sum + (Number(item.sewing_qty) || 0), 0);
        },

        filteredTotalProdLagQty() {
            if (!this.modalData || !this.filterContext.mode) return 0;

            return this.modalData
                .filter(item => {
                    const date = item.action_date?.toString().slice(0, 10);
                    if (!date) return false;

                    // DAY FILTER
                    if (this.filterContext.mode === "day") {
                        return date === this.filterContext.date;
                    }

                    // WEEK FILTER
                    if (this.filterContext.mode === "week") {
                        return (
                            date >= this.filterContext.weekRange.start &&
                            date <= this.filterContext.weekRange.end
                        );
                    }

                    // MONTH FILTER
                    if (this.filterContext.mode === "month") {
                        return date.startsWith(this.filterContext.monthPrefix);
                    }

                    return false;
                })
                .reduce((sum, item) => {
                    if (item.exclude_status != 1) return sum;
                    return sum + (Number(item.sewing_qty) || 0);
                }, 0);
        },

        async openDayDetails(unit_id, buyer, day, type = 'normal') {
            const [year, month] = this.fields.month_year.split('-');
            const date = `${year}-${month}-${day.toString().padStart(2, '0')}`;

            let params = { date };

            if (type === 'summary') {
                params = { ...params, unit_id, type: 'unit_summary' };
                this.popupTitle = `Day-wise Details - ${this.getDayHeader(day)}`;
                this.popupSubtitle = `Unit: ${this.getUnitName(unit_id)} | Date: ${date}`;
            } else if (type === 'grand') {
                params = { ...params, type: 'grand_total' };
                this.popupTitle = `Day-wise Details - ${this.getDayHeader(day)}`;
                this.popupSubtitle = `All Units | Date: ${date}`;
            } else {
                params = { ...params, unit_id, buyer };
                this.popupTitle = `Day-wise Details - ${this.getDayHeader(day)}`;
                this.popupSubtitle = `Unit: ${this.getUnitName(unit_id)} | Date: ${date}`;
            }

            this.popupType = 'day';
            this.filterContext = {
                mode: "day",
                date,
                weekRange: null,
                monthPrefix: null
            };
            try {
                const res = await axios.get(
                    this.url + "/merch/sample/day-wise-details",
                    { params }
                );
                this.modalData = res.data.data;
                this.showPopup = true;
            } catch (error) {
                console.error("Error fetching day details:", error);
                alert("Failed to load day details");
            }
        },
        getWeekRange(year, month, weekIndex) {
            const week = this.weekGroups[weekIndex]; // example: [1,2,3,4,5,6,7]
            const startDay = week[0];
            const endDay = week[week.length - 1];

            const m = String(month).padStart(2, '0');

            return {
                start: `${year}-${m}-${String(startDay).padStart(2, '0')}`,
                end: `${year}-${m}-${String(endDay).padStart(2, '0')}`
            };
        },

        async openWeekDetails(unit_id, buyer, weekIndex, type = 'normal') {
            const [year, month] = this.fields.month_year.split('-');
            const weekRange = this.getWeekRange(year, month, weekIndex);
            // Prepare week data
            const weekData = {
                week: weekIndex + 1,
                year: parseInt(year),
                month: parseInt(month)
            };

            console.log(weekData);

            let params = {
                month_year: this.fields.month_year,
                week_data: JSON.stringify(weekData)
            };

            if (type === 'summary') {
                params = { ...params, unit_id, type: 'unit_summary' };
                this.popupTitle = `Week ${weekIndex + 1} Details`;
                this.popupSubtitle = `Unit: ${this.getUnitName(unit_id)} | ${this.getMonthYearName(this.fields.month_year)}`;
            } else if (type === 'grand') {
                params = { ...params, type: 'grand_total' };
                this.popupTitle = `Week ${weekIndex + 1} Details`;
                this.popupSubtitle = `All Units | ${this.getMonthYearName(this.fields.month_year)}`;
            } else {
                params = { ...params, unit_id, buyer };
                this.popupTitle = `Week ${weekIndex + 1} Details`;
                this.popupSubtitle = `Unit: ${this.getUnitName(unit_id)} | ${this.getMonthYearName(this.fields.month_year)}`;
            }

            this.popupType = 'week';
            this.filterContext = {
                mode: "week",
                date: null,
                weekRange,
                monthPrefix: null
            };
            try {
                const res = await axios.get(
                    this.url + "/merch/sample/week-wise-details",
                    { params }
                );
                this.modalData = res.data.data;
                this.showPopup = true;
            } catch (error) {
                console.error("Error fetching week details:", error);
                alert("Failed to load week details");
            }
        },

        async openMonthDetails(unit_id, buyer = null, month) {
            this.popupType = 'unit';
            this.popupTitle = `Month Wise Details`;
            this.popupSubtitle = `Unit: ${this.getUnitName(unit_id)} | ${this.getMonthYearName(month)}`;
            this.filterContext = {
                mode: "month",
                date: null,
                weekRange: null,
                monthPrefix: month
            };
            try {
                const res = await axios.get(
                    this.url + "/merch/sample/month-wise-details",
                    { params: { unit_id, buyer, month } }
                );
                this.modalData = res.data.data;
                this.showPopup = true;
            } catch (error) {
                console.error("Error fetching unit details:", error);
                alert("Failed to load unit details");
            }

        },

        async openSampleProductionDetails(unit_id, month) {
            this.popupType = 'unit';
            this.popupTitle = `Daily Sample Production`;
            this.popupSubtitle = `Unit: ${this.getUnitName(unit_id)} | ${this.getMonthYearName(month)}`;

            try {
                const res = await axios.get(
                    this.url + "/merch/sample/daily-sample-production",
                    { params: { unit_id, month } }
                );
                this.modalSampleProduction = res.data.data;
                this.modalSampleProductionSummary = res.data.summary ?? null;
                this.showSampleProductionPopup = true;
            } catch (error) {
                console.error("Error fetching unit details:", error);
                alert("Failed to load unit details");
            }

        },

        async openUnitSampleProductionDetails(month) {
            this.popupTitle = `Daily Sample Production`;

            try {
                const res = await axios.get(
                    this.url + "/merch/sample/unit-wise-daily-sample-production",
                    { params: { month } }
                );
                this.modalUnitSampleProduction = res.data.units;
                this.showUnitSampleProductionPopup = true;
            } catch (error) {
                console.error("Error fetching unit details:", error);
                alert("Failed to load unit details");
            }
        },

        getUnitName(unitId) {
            const unit = this.groupedByUnit.find(u => u.unit_id === unitId);
            return unit ? unit.unit_name : 'Unknown Unit';
        },

        getBuyerName(buyerId) {
            const row = this.groupedRows.find(r => r.buyer === buyerId);
            return row ? row.buyer_short : 'Unknown Buyer';
        },

        closePopup() {
            this.showPopup = false;
            this.modalData = [];
            this.popupTitle = '';
            this.popupSubtitle = '';
            this.popupType = '';
        },

        closeSampleProductionPopup() {
            this.showSampleProductionPopup = false;
            this.modalSampleProduction = [];
            this.modalSampleProductionSummary = null;
            this.popupTitle = '';
            this.popupSubtitle = '';
            this.popupType = '';
        },

        scrollToToday() {
            this.$nextTick(() => {
                const wrapper = this.$refs.scrollWrapper;
                const todayCol = this.$refs.todayCol?.[0];

                if (wrapper && todayCol) {
                    const offset = todayCol.offsetLeft - 400;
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
            const headers = ['Unit', 'Buyer', 'Requisition Qty', 'Product Qty'];

            // Add day columns and week total columns
            this.weekGroups.forEach((week, weekIndex) => {
                // Day columns for this week
                week.forEach(day => {
                    headers.push(this.getDayHeader(day));
                });
                // Week total columns
                headers.push(`Week ${weekIndex + 1} Req Total`);
                headers.push(`Week ${weekIndex + 1} Prod Total`);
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
        },

        exportPopupToExcel() {
            if (this.modalData.length === 0) {
                alert("No data to export");
                return;
            }

            const wb = XLSX.utils.book_new();
            const excelData = [];

            // Title
            excelData.push([this.popupTitle]);
            if (this.popupSubtitle) {
                excelData.push([this.popupSubtitle]);
            }
            excelData.push([]);

            // Headers (matching your popup table)
            const headers = [
                'Sample No',
                'Sample Type',
                'Order No',
                'Unit',
                'Buyer',
                'Style',
                'SMV',
                'Color',
                'Size',
                'Requisition Qty',
                'Requisition Date',
                'Required Date',
                'Sewing Qty',
                'Lag Panel Qty',
                'Delivery Qty',
                'Delivery Date'
            ];
            excelData.push(headers);

            // Data rows
            this.modalData.forEach(item => {
                const row = [
                    item.req_no || '-',
                    item.sample_name || '-',
                    item.order_code || '-',
                    item.hr_unit_short_name || '-',
                    item.b_shortname || '-',
                    item.stl_no || '-',
                    item.stl_smv || '-',
                    item.color || '-',
                    item.size || '-',
                    item.quantity || 0,
                    item.requisition_date || '-',
                    item.required_date || '-',
                    // item.sewing_qty || 0,
                    (item.exclude_status == 0?item.sewing_qty:0),
                    (item.exclude_status == 1?item.sewing_qty:0),
                    item.delivery_qty || 0,
                    item.sample_delevary_date || '-'
                ];
                excelData.push(row);
            });

            // Add summary row
            excelData.push([]);
            const totalReq = this.modalData.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);
            const totalSew = this.modalData.reduce((sum, item) => sum + (Number(item.sewing_qty) || 0), 0);
            const totalLagSew = this.modalData.reduce(
                (sum, item) =>
                    sum + (Number((item.exclude_status == 1 ? item.sewing_qty : 0)) || 0),
                0
            );
            const totalDel = this.modalData.reduce((sum, item) => sum + (Number(item.delivery_qty) || 0), 0);
            const pending = totalReq - totalDel;

            excelData.push(['SUMMARY', '', '', '', '', '', '', '', '', this.filteredTotalQty(), '', '', this.filteredProdQty(), totalLagSew, totalDel, '']);

            const ws = XLSX.utils.aoa_to_sheet(excelData);

            // Merge title rows
            const merges = [
                { s: { r: 0, c: 0 }, e: { r: 0, c: headers.length - 1 } }
            ];
            if (this.popupSubtitle) {
                merges.push({ s: { r: 1, c: 0 }, e: { r: 1, c: headers.length - 1 } });
            }
            ws['!merges'] = merges;

            // Set column widths
            ws['!cols'] = headers.map((h, i) => {
                const widths = [12, 15, 12, 10, 15, 15, 12, 15, 12, 12, 12, 12, 12];
                return { wch: widths[i] || 12 };
            });

            XLSX.utils.book_append_sheet(wb, ws, 'Details');

            // Generate filename based on popup type
            let filename = 'Sample_Details';
            if (this.popupType === 'day') {
                filename = `Day_Details_${this.popupTitle.replace(/[^a-zA-Z0-9]/g, '_')}`;
            } else if (this.popupType === 'week') {
                filename = `Week_Details_${this.popupTitle.replace(/[^a-zA-Z0-9]/g, '_')}`;
            }

            XLSX.writeFile(wb, `${filename}.xlsx`);
        },
        exportProductionPopupToExcel() {
            if (this.modalSampleProduction.length === 0) {
                alert("No data to export");
                return;
            }

            const wb = XLSX.utils.book_new();
            const excelData = [];

            // ===== Title =====
            excelData.push([this.popupTitle]);
            if (this.popupSubtitle) {
                excelData.push([this.popupSubtitle]);
            }
            excelData.push([]);

            // ===== Header Row =====
            const headers = [
                "Date",
                "Required Qty",
                "Target",
                "Achievement With Leg Panel",
                "Achievement",
                "AVG SMV",
                "MP",
                "Output/Person",
                "WH",
                "Effi",
                "Remarks",
            ];
            excelData.push(headers);

            // ===== Total Row =====
            const t = this.totalRow; // using computed

            excelData.push([
                "TOTAL",
                t.sum_required_qty,
                t.sum_target,
                t.sum_total_achievement,
                t.sum_achievement,
                t.avg_smv,
                t.avg_mp,
                t.avg_output_person,
                t.avg_wh,
                t.avg_monthly_efficiency,
                "-", // remarks
            ]);

            // ===== Data Rows =====
            this.modalSampleProduction.forEach(row => {
                excelData.push([
                    row.date ?? "-",
                    row.required_qty ?? "-",
                    row.target ?? "-",
                    row.total_achievement ?? "-",
                    row.achievement ?? "-",
                    row.avg_smv ?? "-",
                    row.mp ?? "-",
                    row.mp > 0 ? (row.achievement / row.mp).toFixed(2) : "-",
                    row.wh ?? "-",
                    row.wh > 0 && row.mp > 0 ? (((row.avg_smv * row.achievement) / ((row.wh * row.mp) * 60)) * 100).toFixed(2) : "-",
                    row.remarks ?? "-",
                ]);
            });

            // Convert array → sheet
            const ws = XLSX.utils.aoa_to_sheet(excelData);

            // Add sheet to workbook
            XLSX.utils.book_append_sheet(wb, ws, "Daily Production");

            // Save Excel file
            XLSX.writeFile(wb, "Daily_Sample_Production.xlsx");
        },
         closeUnitSampleProductionPopup() {
        this.showUnitSampleProductionPopup = false;
        this.modalUnitSampleProduction = [];
        this.popupTitle = '';
        this.popupSubtitle = '';
    },

    // Helper methods for unit totals
    getUnitTotal(unit, field) {
        if (!unit.data || unit.data.length === 0) return 0;
        
        const total = unit.data.reduce((sum, row) => {
            return sum + (parseFloat(row[field]) || 0);
        }, 0);
        
        return parseFloat(total.toFixed(2));
    },

    getUnitAvg(unit, field) {
        if (!unit.data || unit.data.length === 0) return 0;
        
        const validValues = unit.data
            .map(row => parseFloat(row[field]))
            .filter(val => !isNaN(val) && val > 0);
        
        if (validValues.length === 0) return 0;
        
        const avg = validValues.reduce((a, b) => a + b, 0) / validValues.length;
        return parseFloat(avg.toFixed(2));
    },

    getUnitAvgOutputPerson(unit) {
        if (!unit.data || unit.data.length === 0) return 0;
        
        const validValues = unit.data
            .map(row => row.mp > 0 ? row.achievement / row.mp : null)
            .filter(v => v !== null && !isNaN(v));
        
        if (validValues.length === 0) return 0;
        
        const avg = validValues.reduce((a, b) => a + b, 0) / validValues.length;
        return parseFloat(avg.toFixed(2));
    },

    getUnitAvgEffi(unit) {
        if (!unit.data || unit.data.length === 0) return 0;
        
        const validValues = unit.data
            .map(row => this.calculateEfficiency(row, true))
            .filter(v => v !== null && !isNaN(v));
        
        if (validValues.length === 0) return 0;
        
        const avg = validValues.reduce((a, b) => a + b, 0) / validValues.length;
        return parseFloat(avg.toFixed(2));
    },

    calculateEfficiency(row, returnNull = false) {
        if (row.wh > 0 && row.mp > 0 && row.avg_smv > 0 && row.achievement > 0) {
            const effi = ((row.avg_smv * row.achievement) / ((row.wh * row.mp) * 60)) * 100;
            return parseFloat(effi.toFixed(2));
        }
        return returnNull ? null : '-';
    },

    scrollToTodayInUnitPopup() {
        // This is a placeholder - you can implement scrolling to today's date
        // if you want to highlight the current day in the unit popup
    },

    exportToPdf() {
        const monthYear = this.getMonthYearName(this.fields.month_year);

        // Build flat header columns
        const cols = ['Unit', 'Buyer', 'Req Qty', 'Prod Qty'];
        this.weekGroups.forEach((week, wi) => {
            week.forEach(d => cols.push(this.getDayHeader(d)));
            cols.push(`Wk${wi + 1} Req`);
            cols.push(`Wk${wi + 1} Prod`);
        });
        cols.push('Pending');

        const buildRow = (cells, cls = '') =>
            `<tr class="${cls}">${cells.map(c => `<td>${c}</td>`).join('')}</tr>`;

        let bodyHtml = '';
        this.groupedByUnit.forEach(unitBlock => {
            unitBlock.rows.forEach((row, ri) => {
                const cells = [
                    ri === 0 ? unitBlock.unit_name : '',
                    row.buyer_short,
                    row.totalQuantity,
                    row.totalDelivery
                ];
                this.weekGroups.forEach((week, wi) => {
                    week.forEach(d => {
                        const q = row.dayQuantity[d] || 0;
                        const p = row.dayDeliveryQty[d] || 0;
                        cells.push(q || p ? `${q}/${p}` : '-');
                    });
                    cells.push(row.weekTotals?.[wi]?.req || 0);
                    cells.push(row.weekTotals?.[wi]?.del || 0);
                });
                cells.push(row.pending);
                bodyHtml += buildRow(cells);
            });
            // Unit summary row
            const sc = ['', 'TOTAL', unitBlock.summary.totalQuantity, unitBlock.summary.totalDelivery];
            this.weekGroups.forEach((week, wi) => {
                week.forEach(d => {
                    const q = unitBlock.summary.dayQuantity[d] || 0;
                    const p = unitBlock.summary.dayDeliveryQty[d] || 0;
                    sc.push(q || p ? `${q}/${p}` : '-');
                });
                sc.push(unitBlock.summary.weekTotals?.[wi]?.req || 0);
                sc.push(unitBlock.summary.weekTotals?.[wi]?.del || 0);
            });
            sc.push(unitBlock.summary.pending);
            bodyHtml += buildRow(sc, 'unit-summary');
        });

        // Grand total row
        const gc = ['GRAND TOTAL', '', this.overallTotal.totalQuantity, this.overallTotal.totalDelivery];
        this.weekGroups.forEach((week, wi) => {
            week.forEach(d => {
                const q = this.overallTotal.dayQuantity[d] || 0;
                const p = this.overallTotal.dayDeliveryQty[d] || 0;
                gc.push(q || p ? `${q}/${p}` : '-');
            });
            gc.push(this.overallTotal.weekTotals?.[wi]?.req || 0);
            gc.push(this.overallTotal.weekTotals?.[wi]?.del || 0);
        });
        gc.push(this.overallTotal.pending);
        bodyHtml += buildRow(gc, 'grand-total');

        const html = `<!DOCTYPE html><html><head><meta charset="utf-8">
        <title>Sample Requisition - ${monthYear}</title>
        <style>
          body { font-family: Arial, sans-serif; font-size: 10px; margin: 12px; }
          h3 { text-align: center; margin-bottom: 8px; font-size: 13px; }
          table { width: 100%; border-collapse: collapse; }
          th { background: #089bab; color: #fff; padding: 4px 5px; text-align: center; border: 1px solid #ccc; white-space: nowrap; }
          td { border: 1px solid #ccc; padding: 3px 5px; text-align: center; white-space: nowrap; }
          .unit-summary td { background: #c7eed8; font-weight: bold; }
          .grand-total td { background: #e0f7fa; font-weight: 800; }
          @media print { @page { size: landscape; margin: 8mm; } }
        </style></head><body>
        <h3>Sample Requisition Report — ${monthYear}</h3>
        <table>
          <thead><tr>${cols.map(c => `<th>${c}</th>`).join('')}</tr></thead>
          <tbody>${bodyHtml}</tbody>
        </table>
        <script>window.onload=function(){window.print();window.onafterprint=function(){window.close();};}<\/script>
        </body></html>`;

        const blob = new Blob([html], { type: 'text/html' });
        const url = URL.createObjectURL(blob);
        const win = window.open(url, '_blank', 'width=1200,height=800');
        win.onload = () => URL.revokeObjectURL(url);
    },

    exportUnitProductionPopupToExcel() {

        if (!this.modalUnitSampleProduction || this.modalUnitSampleProduction.length === 0) {
            alert("No data to export");
            return;
        }

        const wb = XLSX.utils.book_new();
        const excelData = [];

        // ===== TITLE =====
        excelData.push([`${this.popupTitle} - ${this.popupSubtitle}`]);
        excelData.push([]);

        // ===== UNIT HEADER ROW (Row index 2) =====
        const headerRow1 = [];
        this.modalUnitSampleProduction.forEach(unit => {
            const unitName = this.getUnitName(unit.unit_id);
            headerRow1.push(unitName);
            for (let i = 0; i < 10; i++) headerRow1.push('');
        });
        excelData.push(headerRow1);

        // ===== COLUMN HEADER ROW (Row index 3) =====
        const headerRow2 = [];
        this.modalUnitSampleProduction.forEach(() => {
            headerRow2.push(
                'Date',
                'Required Qty',
                'Target',
                'Achievement (w/Lag)',
                'Achievement',
                'AVG SMV',
                'MP',
                'Output/Person',
                'WH',
                'Efficiency (%)',
                'Remarks'
            );
        });
        excelData.push(headerRow2);

        // ===== DATA ROWS =====
        const rowCount = this.modalUnitSampleProduction[0]?.data.length || 0;

        for (let rowIndex = 0; rowIndex < rowCount; rowIndex++) {
            const row = [];

            this.modalUnitSampleProduction.forEach(unit => {
                const d = unit.data[rowIndex] || {};

                row.push(
                    d.date ?? '-',
                    d.required_qty ?? 0,
                    d.target ?? 0,
                    d.total_achievement ?? 0,
                    d.achievement ?? 0,
                    d.avg_smv ?? 0,
                    d.mp ?? 0,
                    d.mp > 0 ? (d.achievement / d.mp).toFixed(2) : 0,
                    d.wh ?? 0,
                    this.calculateEfficiency(d) !== '-' ? this.calculateEfficiency(d) : 0,
                    d.remarks ?? '-'
                );
            });

            excelData.push(row);
        }

        // ===== EMPTY ROW =====
        excelData.push([]);

        // ===== TOTAL ROW =====
        const totalsRow = [];

        this.modalUnitSampleProduction.forEach(unit => {
            totalsRow.push(
                'TOTAL',
                this.getUnitTotal(unit, 'required_qty'),
                this.getUnitTotal(unit, 'target'),
                this.getUnitTotal(unit, 'total_achievement'),
                this.getUnitTotal(unit, 'achievement'),
                this.getUnitAvg(unit, 'avg_smv'),
                this.getUnitAvg(unit, 'mp'),
                this.getUnitAvgOutputPerson(unit),
                this.getUnitAvg(unit, 'wh'),
                this.getUnitAvgEffi(unit),
                '-'
            );
        });

        excelData.push(totalsRow);

        // ===== CREATE SHEET =====
        const ws = XLSX.utils.aoa_to_sheet(excelData);

        const totalColumns = this.modalUnitSampleProduction.length * 11;
        const totalRows = excelData.length;

        // ===== MERGE UNIT HEADER ROW =====
        const merges = [];
        let mergeStartCol = 0;

        this.modalUnitSampleProduction.forEach(() => {
            merges.push({
                s: { r: 2, c: mergeStartCol },
                e: { r: 2, c: mergeStartCol + 10 }
            });
            mergeStartCol += 11;
        });

        ws['!merges'] = merges;

        // ===== COLUMN WIDTH =====
        ws['!cols'] = Array(totalColumns).fill({ wch: 14 });

        // ===== UNIT COLORS (Only for Unit Name Row) =====
        const unitColors = {
            'MBM': 'FFF4B084',   // Orange
            'CEIL': 'FF92D050',  // Green
            'AQL': 'FF9DC3E6',   // Blue
            'FCL-2': 'FFFFC000'  // Yellow
        };

        // ===== APPLY DEFAULT STYLE TO ALL CELLS =====
        for (let r = 0; r < totalRows; r++) {
            for (let c = 0; c < totalColumns; c++) {

                const cellRef = XLSX.utils.encode_cell({ r, c });
                if (!ws[cellRef]) continue;

                ws[cellRef].s = {
                    font: {
                        bold: r === 3 || r === totalRows - 1 // column header + total row
                    },
                    alignment: {
                        vertical: "center",
                        horizontal: "center",
                        wrapText: true
                    },
                    border: {
                        top: { style: "thin" },
                        bottom: { style: "thin" },
                        left: { style: "thin" },
                        right: { style: "thin" }
                    }
                };
            }
        }

        // ===== COLOR ONLY UNIT HEADER ROW (Row 2) =====
        let startCol = 0;

        this.modalUnitSampleProduction.forEach(unit => {

            const unitName = this.getUnitName(unit.unit_id);
            const bgColor = unitColors[unitName] || 'FFFFFFFF';

            for (let c = startCol; c < startCol + 11; c++) {

                const cellRef = XLSX.utils.encode_cell({ r: 2, c });
                if (!ws[cellRef]) continue;

                ws[cellRef].s.fill = {
                    fgColor: { rgb: bgColor }
                };

                ws[cellRef].s.font.bold = true;
            }

            startCol += 11;
        });

        XLSX.utils.book_append_sheet(wb, ws, "Unit Wise Production");

        XLSX.writeFile(wb, `Unit_Wise_Production_${this.fields.month_year}.xlsx`);
    }
}
};
</script>

<style scoped>
.sample-scroll-wrapper {
    overflow-x: auto;
    width: 100%;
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
    color: white;
    font-weight: 600;
    white-space: nowrap;
    padding: 8px 12px;
    text-align: center;
}

.vertical-center {
    vertical-align: middle !important;
}

.sample-table td {
    padding: 8px 12px;
    white-space: nowrap;
}

.sticky-col {
    position: sticky;
    background: #fff;
    vertical-align: middle;
    z-index: 5;
}

.sticky-col-us {
    position: sticky;
    background: #c7eed8;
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
    left: 290px;
    width: 100px;
    z-index: 10;
}

.unit-col {
    background: #fff !important;
    font-weight: 600;
}

.gross-total-row {
    background: #fff !important;
    color: #000 !important;
    font-weight: 800 !important;
    font-size: 14px;
}

.today-highlight {
    background: #FFF7CC !important;
    color: #ffee90 !important;
    font-weight: 600 !important;
}

.row-today-highlight {
    background: #FFF7CC !important;
    color: #000 !important;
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
    background: #dcf4ed !important;
    /*#f0f9f8 !important;*/
    font-weight: 600;
}

.top-search-month {
    position: absolute;
    right: 25px;
    margin-top: -65px;
}

.month-title span {
    font-size: 24px !important;
}

.popup-layer {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1050;
    padding: 20px;
}

.popup-box {
    width: 100%;
    max-width: 1400px;
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
}

.table-responsive {
    overflow-x: auto;
    overflow-y: auto;
    max-height: 65vh;
    border-radius: 4px;
}

.popup-table {
    min-width: 1200px;
    margin-bottom: 0;
    width: 100%;
    table-layout: fixed;
    /* Add this for better column control */
}

/* Sticky header */
.popup-table thead {
    position: sticky;
    top: 0;
    z-index: 10;
}

.popup-table thead th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
    color: #495057;
    padding: 12px 8px;
    white-space: normal;
    /* Changed from nowrap */
    word-wrap: break-word;
    vertical-align: top;
    /* Align text to top for multi-line headers */
}

.popup-table tbody td {
    padding: 10px 8px;
    vertical-align: middle;
    border-color: #e9ecef;
    word-wrap: break-word;
    /* Allow text to wrap */
    overflow-wrap: break-word;
    /* Modern property for word breaking */
    white-space: normal;
    /* Allow text to wrap to multiple lines */
}

/* Add ellipsis for very long content if needed */
.popup-table tbody td.ellipsis {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 150px;
    /* Adjust as needed */
}

.popup-table tbody tr:hover {
    background-color: #f8f9fa;
}

/* Better column width distribution */

/* Make headers multi-line friendly */
.popup-table thead th {
    line-height: 1.3;
    padding: 8px 6px;
}

/* Optional: Add tooltip for truncated content */
.popup-table tbody td[title] {
    cursor: help;
}

/* Status badge styling */
.status-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    display: inline-block;
}

.status-pending {
    background-color: #fff3cd;
    color: #856404;
}

.status-completed {
    background-color: #d4edda;
    color: #155724;
}

.status-inprogress {
    background-color: #d1ecf1;
    color: #0c5460;
}

.sample-scroll-wrapper {
    max-height: 80vh;
    overflow: auto;
    position: relative;
}

.sample-table thead tr:nth-child(1) th {
    position: sticky;
    top: 0;
    background: #0796a5 !important;
    z-index: 50;
}

.sample-table thead tr:nth-child(2) th {
    position: sticky;
    top: 29px;
    background: #0796a5 !important;
    z-index: 49;
}

.sample-table thead tr:nth-child(3) th {
    position: sticky;
    top: 58px;
    ;
    background: #0796a5 !important;
    z-index: 48;
}

.table-bordered thead th,
.table-bordered thead td {
    border-bottom-width: 0px;
}

.sample-table th {
    padding: 3px 12px;
}

.sample-table td {
    padding: 5px 12px;
}
/* Unit Production Popup Styles */
.unit-production-popup {
    max-width: 95vw !important;
    width: 95% !important;
}

.unit-production-wrapper {
    overflow-x: auto;
    overflow-y: auto;
    max-height: 70vh;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    background: #f8f9fa;
}

.units-container {
    display: flex;
    flex-direction: row;
    gap: 20px;
    padding: 15px;
    min-width: min-content;
}

.unit-card {
    flex: 0 0 auto;
    width: 900px; /* Fixed width for each unit table */
    background: white;
    border-radius: 6px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
}

.unit-gap {
    flex: 0 0 auto;
    width: 30px; /* Gap between units */
}

.unit-header {
    background: #e9ecef;
    padding: 12px 15px;
    border-bottom: 2px solid #0796a5;
}

.unit-header h5 {
    margin: 0;
    color: #0796a5;
    font-weight: 600;
}

.unit-table-container {
    overflow-x: auto;
    max-width: 100%;
}

.unit-production-table {
    width: 100%;
    margin-bottom: 0;
    font-size: 12px;
    border-collapse: collapse;
}

.unit-production-table th {
    white-space: nowrap;
    padding: 8px 6px;
    font-size: 11px;
    text-align: center;
    vertical-align: middle;
    background-color: #0796a5 !important;
    color: white;
}

.unit-production-table td {
    padding: 6px 4px;
    white-space: nowrap;
    text-align: center;
    vertical-align: middle;
}

.unit-total-row {
    background-color: #e2f0e8 !important;
}

.unit-total-row td {
    font-weight: 700;
    color: #0d3b3a;
}

/* Responsive adjustments */
@media (max-width: 1600px) {
    .unit-card {
        width: 800px;
    }
}

@media (max-width: 1400px) {
    .unit-card {
        width: 750px;
    }
}

/* Sticky header inside unit tables */
.unit-production-table thead {
    position: sticky;
    top: 0;
    z-index: 5;
}

.unit-production-table thead th {
    position: sticky;
    top: 0;
    background: #0796a5 !important;
    z-index: 10;
}

/* Today highlight if needed */
.today-highlight-unit {
    background-color: #FFF7CC !important;
    font-weight: 600;
}

/* Alternate row coloring for better readability */
.unit-production-table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

.unit-production-table tbody tr:hover {
    background-color: #f1f9ff;
}

/* Warning background for rows with issues */
.table-warning {
    background-color: #fff3cd !important;
}
</style>
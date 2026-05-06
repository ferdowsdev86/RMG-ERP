<template>
    <div>
        <!-- ===== FILTER PANEL ===== -->
        <div class="card mb-3" style="border:none; border-radius:10px; box-shadow:0 2px 12px rgba(44,111,173,.10); overflow:visible;">
            <div class="card-body py-3 px-3">

                <!-- Header -->
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center" style="gap:8px;">
                        <span style="display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:8px; background:linear-gradient(135deg,#2c6fad,#1a4f8a);">
                            <i class="las la-filter" style="color:#fff; font-size:15px;"></i>
                        </span>
                        <span style="font-weight:700; font-size:15px; color:#1a3a5c; letter-spacing:.3px;">GSL / OS Information</span>
                    </div>
                    <button v-if="tableData.length > 0" class="btn btn-sm" @click="exportExcel"
                        style="background:linear-gradient(135deg,#1a7a4a,#145c38); color:#fff; border:none; border-radius:6px; font-weight:600; padding:5px 14px; font-size:12px;">
                        <i class="las la-file-excel"></i> Export Excel
                    </button>
                </div>

                <div style="height:1px; background:linear-gradient(90deg,#2c6fad22,#2c6fad55,#2c6fad22); margin-bottom:12px;"></div>

                <!-- Single Filter Row -->
                <div class="row align-items-end" style="margin-left:-6px; margin-right:-6px;">

                    <div class="col" style="padding-left:6px; padding-right:6px; min-width:130px;">
                        <label style="font-size:10px; font-weight:700; color:#7a8fa6; letter-spacing:.7px; margin-bottom:4px; display:block; text-transform:uppercase;">
                            <i class="las la-calendar-alt" style="color:#2c6fad;"></i> Sail From
                        </label>
                        <div class="input-group input-group-sm" style="flex-wrap:nowrap;">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background:#2c6fad; color:#fff; border-color:#2c6fad; border-radius:6px 0 0 6px;">
                                    <i class="las la-calendar"></i>
                                </span>
                            </div>
                            <input type="date" v-model="filters.from_date" class="form-control form-control-sm"
                                style="border-color:#d0dce8; border-radius:0 6px 6px 0; font-size:12px;" />
                        </div>
                    </div>

                    <div class="col" style="padding-left:6px; padding-right:6px; min-width:130px;">
                        <label style="font-size:10px; font-weight:700; color:#7a8fa6; letter-spacing:.7px; margin-bottom:4px; display:block; text-transform:uppercase;">
                            <i class="las la-calendar-alt" style="color:#2c6fad;"></i> Sail To
                        </label>
                        <div class="input-group input-group-sm" style="flex-wrap:nowrap;">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background:#2c6fad; color:#fff; border-color:#2c6fad; border-radius:6px 0 0 6px;">
                                    <i class="las la-calendar"></i>
                                </span>
                            </div>
                            <input type="date" v-model="filters.to_date" class="form-control form-control-sm"
                                style="border-color:#d0dce8; border-radius:0 6px 6px 0; font-size:12px;" />
                        </div>
                    </div>

                    <div class="col" style="padding-left:6px; padding-right:6px; min-width:140px;">
                        <label style="font-size:10px; font-weight:700; color:#7a8fa6; letter-spacing:.7px; margin-bottom:4px; display:block; text-transform:uppercase;">
                            <i class="las la-industry" style="color:#e67e22;"></i> Unit
                        </label>
                        <v-select v-model="filters.unit_id" :options="attributes.unit_list || []"
                            label="unit_name" :reduce="u => u.id" placeholder="All Units" multiple
                            :appendToBody="true" :style="vSelectStyle" />
                    </div>

                    <div class="col" style="padding-left:6px; padding-right:6px; min-width:140px;">
                        <label style="font-size:10px; font-weight:700; color:#7a8fa6; letter-spacing:.7px; margin-bottom:4px; display:block; text-transform:uppercase;">
                            <i class="las la-user-tie" style="color:#8e44ad;"></i> Buyer
                        </label>
                        <v-select v-model="filters.buyer_id" :options="attributes.buyer_list || []"
                            label="b_name" :reduce="b => b.b_id" placeholder="All Buyers" multiple
                            :appendToBody="true" :style="vSelectStyle" />
                    </div>

                    <div class="col" style="padding-left:6px; padding-right:6px; min-width:140px;">
                        <label style="font-size:10px; font-weight:700; color:#7a8fa6; letter-spacing:.7px; margin-bottom:4px; display:block; text-transform:uppercase;">
                            <i class="las la-tshirt" style="color:#16a085;"></i> Style
                        </label>
                        <v-select v-model="filters.style" :options="styleOptions"
                            placeholder="All Styles" multiple
                            :appendToBody="true" :style="vSelectStyle" />
                    </div>

                    <div class="col" style="padding-left:6px; padding-right:6px; min-width:140px;">
                        <label style="font-size:10px; font-weight:700; color:#7a8fa6; letter-spacing:.7px; margin-bottom:4px; display:block; text-transform:uppercase;">
                            <i class="las la-file-contract" style="color:#c0392b;"></i> OS Order
                        </label>
                        <v-select v-model="filters.os_order_id" :options="attributes.os_orders || []"
                            label="os_order_code" :reduce="o => o.id" placeholder="All OS Orders" multiple
                            :appendToBody="true" :style="vSelectStyle" />
                    </div>

                    <div class="col-auto d-flex align-items-end" style="padding-left:6px; padding-right:6px; gap:6px;">
                        <button class="btn btn-sm" @click="search" :disabled="loading"
                            style="background:linear-gradient(135deg,#2c6fad,#1a4f8a); color:#fff; border:none; border-radius:6px; font-weight:600; padding:6px 16px; white-space:nowrap;">
                            <i class="las la-search"></i> Search
                        </button>
                        <button class="btn btn-sm" @click="reset" :disabled="loading"
                            style="background:#f0f4f8; color:#5a6a7a; border:1px solid #d0dce8; border-radius:6px; font-weight:600; padding:6px 14px;">
                            <i class="las la-redo-alt"></i> Reset
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <!-- ===== LOADER ===== -->
        <div v-if="loading" class="panel">
            <div class="panel-body text-center py-4">
                <div class="animationLoading">
                    <div id="container-loader">
                        <div id="one"></div><div id="two"></div><div id="three"></div>
                    </div>
                    <div id="four"></div><div id="five"></div><div id="six"></div>
                </div>
            </div>
        </div>

        <!-- ===== REPORT ===== -->
        <div v-if="!loading && tableData.length > 0" class="panel" style="border-top:3px solid #1a7a4a;">

            <!-- Report Header -->
            <div class="panel-heading d-flex justify-content-between align-items-center" style="background:#1a7a4a;">
                <span style="color:#fff; font-weight:700; font-size:14px;">
                    <i class="las la-table"></i> OS Information Report
                    <small v-if="filters.from_date && filters.to_date" style="font-size:11px; font-weight:400; margin-left:8px;">
                        | Vessel Sail: {{ filters.from_date }} &rarr; {{ filters.to_date }}
                    </small>
                </span>
                <button class="btn btn-sm" @click="exportExcel" style="background:#fff; color:#1a7a4a; font-weight:600;">
                    <i class="las la-file-excel"></i> Export Excel
                </button>
            </div>

            <!-- ===== SUMMARY CARDS ===== -->
            <div class="panel-body" style="background:#f8fffe; border-bottom:1px solid #d0ece3;">
                <div class="row text-center">
                    <div class="col" v-for="(card, i) in summaryCards" :key="i">
                        <div style="border:1px solid #d0ece3; border-radius:6px; padding:8px 4px; background:#fff;">
                            <div style="font-size:10px; font-weight:600; color:#666; letter-spacing:.5px; text-transform:uppercase;">{{ card.label }}</div>
                            <div style="font-size:16px; font-weight:700;" :style="{ color: card.color }">{{ card.value | number }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== REPORT TABLE ===== -->
            <div class="panel-body p-0">
                <div class="table-responsive">
                    <table ref="reportTable" id="osInfoTable" class="table table-bordered table-sm mb-0" style="font-size:12px; border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th colspan="11" class="text-center" style="background:#2c6fad; color:#fff;">ERP / MR Information</th>
                                <th colspan="11" class="text-center" style="background:#1a7a4a; color:#fff;">OS / GSL Information</th>
                            </tr>
                            <tr style="background:#f5e199;">
                                <th style="min-width:36px; text-align:center;">Serial</th>
                                <th style="min-width:80px;">Contract Unit</th>
                                <th style="min-width:130px;">Production Unit</th>
                                <th style="min-width:80px;">Buyer Name</th>
                                <th style="min-width:110px;">ERP Order No.</th>
                                <th style="min-width:130px;">Style</th>
                                <th style="min-width:85px; text-align:right;">Order Qty. (Pcs.)</th>
                                <th style="min-width:80px; text-align:right; border-right:2px solid #999;">Ship Qty. (Pcs.)</th>
                                <th style="min-width:120px;">ERP PO No.</th>
                                <th style="min-width:85px; text-align:right;">PO Qty (Pcs.)</th>
                                <th style="min-width:85px; text-align:right; border-right:2px solid #999;">PO Ship Qty (Pcs.)</th>
                                <th style="min-width:100px;">OS Order No</th>
                                <th style="min-width:75px;">OS Factory</th>
                                <th style="min-width:120px;">GSL Style</th>
                                <th style="min-width:85px; text-align:right;">GSL Order Qty</th>
                                <th style="min-width:90px; text-align:right;">GSL Original CM</th>
                                <th style="min-width:70px; text-align:right;">OS Rate</th>
                                <th style="min-width:60px; text-align:center;">Type</th>
                                <th style="min-width:100px; text-align:right;">Order Ship Qty. (Pcs.)</th>
                                <th style="min-width:120px; border-left:2px solid #999;">PO No</th>
                                <th style="min-width:80px; text-align:right;">PO Sewing</th>
                                <th style="min-width:80px; text-align:right;">PO Ship</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-for="(row, index) in tableData">
                                <tr :key="index">
                                    <template v-if="row.erp_rowspan > 0">
                                        <td :rowspan="row.erp_rowspan" class="text-center align-middle" style="font-weight:bold;">{{ row.serial }}</td>
                                        <td :rowspan="row.erp_rowspan" class="align-middle">{{ row.contract_unit }}</td>
                                        <td :rowspan="row.erp_rowspan" class="align-middle">{{ row.production_unit }}</td>
                                        <td :rowspan="row.erp_rowspan" class="align-middle">{{ row.buyer_name }}</td>
                                        <td :rowspan="row.erp_rowspan" class="align-middle" style="font-weight:600;">{{ row.erp_order_no }}</td>
                                        <td :rowspan="row.erp_rowspan" class="align-middle">{{ row.style }}</td>
                                        <td :rowspan="row.erp_rowspan" class="align-middle text-right">{{ row.order_qty | number }}</td>
                                        <td :rowspan="row.erp_rowspan" class="align-middle text-right" style="border-right:2px solid #999; font-weight:600; color:#1a7a4a;">{{ row.ship_qty | number }}</td>
                                    </template>
                                    <td>{{ row.erp_po_no }}</td>
                                    <td class="text-right">{{ row.erp_po_qty | number }}</td>
                                    <td class="text-right" style="border-right:2px solid #999; font-weight:600; color:#1a7a4a;">{{ row.po_ship | number }}</td>
                                    <template v-if="row.os_rowspan > 0">
                                        <td :rowspan="row.os_rowspan" class="align-middle" style="font-weight:600; color:#2c6fad;">{{ row.os_order_code }}</td>
                                        <td :rowspan="row.os_rowspan" class="align-middle">{{ row.os_factory }}</td>
                                        <td :rowspan="row.os_rowspan" class="align-middle">{{ row.gsl_style }}</td>
                                        <td :rowspan="row.os_rowspan" class="align-middle text-right">{{ row.gsl_order_qty | number }}</td>
                                        <td :rowspan="row.os_rowspan" class="align-middle text-right">{{ row.gsl_original_cm }}</td>
                                        <td :rowspan="row.os_rowspan" class="align-middle text-right">{{ row.os_rate }}</td>
                                        <td :rowspan="row.os_rowspan" class="align-middle text-center">
                                            <span style="padding:2px 6px; border-radius:3px; background:#e8f4fd; color:#2c6fad; font-weight:600; font-size:11px;">{{ row.order_type }}</span>
                                        </td>
                                        <td :rowspan="row.os_rowspan" class="align-middle text-right" style="font-weight:700; color:#1a7a4a;">{{ row.os_ship_qty | number }}</td>
                                    </template>
                                    <td style="border-left:2px solid #999;">{{ row.po_no }}</td>
                                    <td class="text-right">{{ row.po_sewing | number }}</td>
                                    <td class="text-right" style="font-weight:600;">{{ row.po_ship | number }}</td>
                                </tr>
                            </template>
                        </tbody>
                        <tfoot>
                            <tr style="font-weight:bold; background:#f5e199;">
                                <td colspan="6" class="text-right">Total :</td>
                                <td class="text-right">{{ totalOrderQty | number }}</td>
                                <td class="text-right" style="border-right:2px solid #999;">{{ totalShipQty | number }}</td>
                                <td></td>
                                <td class="text-right">{{ totalErpPoQty | number }}</td>
                                <td class="text-right" style="border-right:2px solid #999;">{{ totalPoShip | number }}</td>
                                <td colspan="3" class="text-right">Total :</td>
                                <td class="text-right">{{ totalGslQty | number }}</td>
                                <td colspan="2"></td>
                                <td></td>
                                <td class="text-right">{{ totalOsShipQty | number }}</td>
                                <td class="text-right" style="border-left:2px solid #999;">Total :</td>
                                <td class="text-right">{{ totalPoSewing | number }}</td>
                                <td class="text-right">{{ totalPoShip | number }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div v-if="!loading && searched && tableData.length === 0" class="panel">
            <div class="panel-body text-center text-muted py-4">
                <i class="las la-search" style="font-size:40px; opacity:.3;"></i>
                <p class="mt-2">No data found for the selected filters.</p>
            </div>
        </div>
    </div>
</template>

<script>
import * as XLSX from 'xlsx-js-style';

export default {
    props: ['attributes'],

    data() {
        return {
            loading:   false,
            searched:  false,
            tableData: [],
            filters: {
                from_date:   '',
                to_date:     '',
                unit_id:     [],
                buyer_id:    [],
                style:       [],
                os_order_id: [],
            },
        };
    },

    computed: {
        vSelectStyle() {
            return '--vs-font-size:12px; --vs-line-height:1.4; --vs-border-color:#d0dce8; --vs-border-radius:6px;';
        },
        styleOptions() {
            return (this.attributes.style_list || []).map(s => s.style);
        },
        totalOrderQty() {
            return this.tableData.filter(r => r.erp_rowspan > 0).reduce((s, r) => s + (parseInt(r.order_qty) || 0), 0);
        },
        totalShipQty() {
            return this.tableData.filter(r => r.erp_rowspan > 0).reduce((s, r) => s + (parseInt(r.ship_qty) || 0), 0);
        },
        totalGslQty() {
            return this.tableData.filter(r => r.os_rowspan > 0).reduce((s, r) => s + (parseInt(r.gsl_order_qty) || 0), 0);
        },
        totalOsShipQty() {
            return this.tableData.filter(r => r.os_rowspan > 0).reduce((s, r) => s + (parseInt(r.os_ship_qty) || 0), 0);
        },
        totalErpPoQty() {
            return this.tableData.reduce((s, r) => s + (parseInt(r.erp_po_qty) || 0), 0);
        },
        totalPoSewing() {
            return this.tableData.reduce((s, r) => s + (parseInt(r.po_sewing) || 0), 0);
        },
        totalPoShip() {
            return this.tableData.reduce((s, r) => s + (parseInt(r.po_ship) || 0), 0);
        },
        totalErpOrders() {
            return this.tableData.filter(r => r.erp_rowspan > 0).length;
        },
        totalOsOrders() {
            return this.tableData.filter(r => r.os_rowspan > 0).length;
        },
        summaryCards() {
            return [
                { label: 'ERP Orders',      value: this.totalErpOrders,  color: '#2c6fad' },
                { label: 'Order Qty',        value: this.totalOrderQty,   color: '#2c6fad' },
                { label: 'Ship Qty (ERP)',   value: this.totalShipQty,    color: '#1a7a4a' },
                { label: 'OS Orders',        value: this.totalOsOrders,   color: '#2c6fad' },
                { label: 'GSL Order Qty',    value: this.totalGslQty,     color: '#555'    },
                { label: 'OS Ship Qty',      value: this.totalOsShipQty,  color: '#1a7a4a' },
                { label: 'PO Sewing',        value: this.totalPoSewing,   color: '#e67e22' },
                { label: 'PO Ship',          value: this.totalPoShip,     color: '#1a7a4a' },
            ];
        },
    },

    filters: {
        number(val) {
            if (val === null || val === undefined || val === '') return '-';
            return Number(val).toLocaleString();
        },
    },

    methods: {
        search() {
            this.loading  = true;
            this.searched = false;
            axios.get('/merch/os-information/datatable', { params: this.filters })
                .then(res => {
                    this.tableData = res.data.type === 'success' ? (res.data.data || []) : [];
                    if (res.data.type !== 'success') alert(res.data.message || 'Error');
                    this.searched = true;
                })
                .catch(() => { this.tableData = []; this.searched = true; })
                .finally(() => { this.loading = false; });
        },

        reset() {
            this.filters   = { from_date: '', to_date: '', unit_id: [], buyer_id: [], style: [], os_order_id: [] };
            this.tableData = [];
            this.searched  = false;
        },

        exportExcel() {
            const table = document.getElementById('osInfoTable');
            if (!table) return;

            const worksheet = XLSX.utils.table_to_sheet(table);
            const workbook  = XLSX.utils.book_new();
            const range     = XLSX.utils.decode_range(worksheet['!ref']);

            const border = {
                top:    { style: 'thin', color: { rgb: '999999' } },
                bottom: { style: 'thin', color: { rgb: '999999' } },
                left:   { style: 'thin', color: { rgb: '999999' } },
                right:  { style: 'thin', color: { rgb: '999999' } },
            };

            for (let R = range.s.r; R <= range.e.r; ++R) {
                for (let C = range.s.c; C <= range.e.c; ++C) {
                    const ref  = XLSX.utils.encode_cell({ r: R, c: C });
                    const cell = worksheet[ref];
                    if (!cell) continue;

                    if (R === 0) {
                        // Section header row
                        cell.s = { fill: { fgColor: { rgb: '2C6FAD' } }, font: { bold: true, color: { rgb: 'FFFFFF' } }, alignment: { horizontal: 'center' }, border };
                    } else if (R === 1) {
                        // Column header row
                        cell.s = { fill: { fgColor: { rgb: 'F5E199' } }, font: { bold: true, color: { rgb: '000000' } }, alignment: { horizontal: 'center', wrapText: true }, border };
                    } else if (R === range.e.r) {
                        // Footer total row
                        cell.s = { fill: { fgColor: { rgb: 'F5E199' } }, font: { bold: true }, alignment: { horizontal: 'right' }, border };
                    } else {
                        cell.s = { alignment: { horizontal: 'left', vertical: 'center', wrapText: true }, border };
                    }
                }
            }

            const colCount = range.e.c - range.s.c + 1;
            worksheet['!cols'] = Array.from({ length: colCount }, () => ({ wch: 14 }));

            const dateStr = this.filters.from_date && this.filters.to_date
                ? `_${this.filters.from_date}_to_${this.filters.to_date}`
                : '';

            XLSX.utils.book_append_sheet(workbook, worksheet, 'OS Information');
            XLSX.writeFile(workbook, `OS-Information-Report${dateStr}.xlsx`);
        },
    },
};
</script>

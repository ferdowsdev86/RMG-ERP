<template>
    <div>
        <div class="iq-card iq-accordion-block accordion-active">
            <div class="active-mat clearfix">
                <div class="container-fluid">
                    <p class="accordion-title">
                    <div class="row">
                        <div class="col-2 pb-0 pr-0">
                            <span class="header-title"> Production Data Bank </span>
                        </div>

                        <!-- From Date -->
                        <div class="col-2 pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <input id="from_date" type="date" class="text form-control" placeholder="From Date"
                                    v-model="fields.from_date" autocomplete="off">
                                <label for="from_date"> From Date</label>
                            </div>
                        </div>

                        <!-- To Date -->
                        <div class="col-2 pb-0">
                            <div class="form-group has-float-label has-required select-search-group">
                                <input id="to_date" type="date" class="text form-control" placeholder="To Date"
                                    v-model="fields.to_date" :min="fields.from_date" autocomplete="off">
                                <label for="to_date"> To Date</label>
                            </div>
                        </div>

                        <!-- Search Button -->
                        <div class="col-1 pb-0 pl-0">
                            <div class="form-group text-center pull-right">
                                <button type="button" class="btn btn-success" @click="searchDataHistory">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Export Button -->
                        <div class="col-5 pb-0 pl-0 d-flex justify-content-end align-items-end"
                            v-if="prodData.length > 0">
                            <button type="button" class="btn btn-sm btn-success mb-3 pull-right" @click="exportExcel">
                                <i class="fa fa-file-excel-o"></i> Export Excel
                            </button>
                        </div>
                    </div>
                    </p>
                </div>
            </div>
            <hr>
            <div class="accordion-details">
                <div class="panel">
                    <!-- MAIN LOADER (full data fetch) -->
                    <div v-if="loading" class="animationLoading">
                        <div id="container-loader">
                            <div id="one"></div>
                            <div id="two"></div>
                            <div id="three"></div>
                        </div>
                        <div id="four"></div>
                        <div id="five"></div>
                        <div id="six"></div>
                        <div id="seven"></div>
                    </div>
                    <div v-else class="panel-body">
                        <div v-if="prodData.length > 0" class="text-center my-2">
                            <button v-if="hasMore" type="button" class="btn btn-primary btn-sm" @click="loadMore"
                                :disabled="loadingMore">
                                <span v-if="loadingMore">
                                    <i class="fa fa-spinner fa-spin"></i> Loading...
                                </span>
                                <span v-else>
                                    Load More ({{ prodData.length }} / {{ total }})
                                </span>
                            </button>

                            <span v-else class="text-muted">
                                Showing all {{ total }} records.
                            </span>
                        </div>

                        <div>
                            <div class="cost_making">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th colspan="16" rowspan="2" class="text-center"></th>
                                            <th colspan="5" rowspan="2" class="text-center">Cutting Section</th>
                                            <th colspan="8" class="text-center">Sewing Section</th>
                                            <th colspan="7" class="text-center">Wash Section</th>
                                            <th colspan="7" class="text-center">Finishing & Packing Section</th>
                                            <th colspan="12" rowspan="2" class="text-center"></th>
                                        </tr>
                                        <tr>
                                            <th colspan="4" class="text-center">Input</th>
                                            <th colspan="4" class="text-center">Output</th>
                                            <th colspan="4" class="text-center">Wash Send</th>
                                            <th colspan="3" class="text-center">Wash Receive</th>
                                            <th colspan="2" class="text-center">Input</th>
                                            <th colspan="2" class="text-center">Output</th>
                                            <th colspan="3" class="text-center">Balance</th>
                                        </tr>
                                        <tr>
                                            <th colspan="16" class="text-center"></th>
                                            <th></th>
                                            <th :class="isSingleDaySearch()
                                                ? 'bg-success text-white text-center'
                                                : ''"> {{ getAllDayCuttingSum() }} </th>
                                            <th class="text-center">{{ getAllCuttingTotalSum() }}</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th :class="isSingleDaySearch()
                                                ? 'bg-success text-white text-center'
                                                : ''">{{ getAllDaySewingInSum() }}</th>
                                            <th class="text-center">{{ getAllSewingInTotalSum() }}</th>
                                            <th></th>
                                            <th :class="isSingleDaySearch()
                                                ? 'bg-success text-white text-center'
                                                : ''">{{ getAllDaySewingOutSum() }}</th>
                                            <th class="text-center">{{ getAllSewingOutTotalSum() }}</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th :class="isSingleDaySearch()
                                                ? 'bg-success text-white text-center'
                                                : ''">{{ getAllDayWashInSum() }}</th>
                                            <th class="text-center">{{ getAllWashInTotalSum() }}</th>
                                            <th></th>
                                            <th :class="isSingleDaySearch()
                                                ? 'bg-success text-white text-center'
                                                : ''">{{ getAllDayWashOutSum() }}</th>
                                            <th class="text-center">{{ getAllWashOutTotalSum() }}</th>
                                            <th></th>
                                            <th :class="isSingleDaySearch()
                                                ? 'bg-success text-white text-center'
                                                : ''">{{ getAllDayFinishingInSum() }}</th>
                                            <th class="text-center">{{ getAllFinishingInTotalSum() }}</th>
                                            <th :class="isSingleDaySearch()
                                                ? 'bg-success text-white text-center'
                                                : ''">{{ getAllDayFinishingOutSum() }}</th>
                                            <th class="text-center">{{ getAllFinishingOutTotalSum() }}</th>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th colspan="12" class="text-center"></th>
                                        </tr>
                                        <tr class="text-center sticky-head ">
                                            <th>Month of Shipmet Schedue</th>
                                            <th>Buyer</th>
                                            <th>MBMOrderNo</th>
                                            <th>Group Qty</th>
                                            <th>Brand</th>
                                            <th>Style No</th>
                                            <th>Color</th>
                                            <th>Country</th>
                                            <th>Contract/Po</th>
                                            <th>Finish Name</th>
                                            <th>Order Qty</th>
                                            <th>FOB DATE</th>
                                            <th>Inspection Status / Date</th>
                                            <th>Early Shipment</th>
                                            <th>Planned Ship Date</th>
                                            <th>Goods Status</th>
                                            <th>Actual Cutting Start Date</th>
                                            <th>Day Cutting</th>
                                            <th>Total Cutting</th>
                                            <th>Cutting Balance</th>
                                            <th>Cutting Balance 2</th>
                                            <th>Line No</th>
                                            <th>Day Sew Input</th>
                                            <th>Total Sew Input</th>
                                            <th>Input Balance</th>
                                            <th>Day Sewing</th>
                                            <th>Total Sewing</th>
                                            <th>Line WIP</th>
                                            <th>Sewing Balance</th>
                                            <th>Wash Plan</th>
                                            <th>Day W. Send</th>
                                            <th>Total W. Send</th>
                                            <th>W. Send Balance</th>
                                            <th>Day W. Receive</th>
                                            <th>Total Wash Receive</th>
                                            <th>Wash WIP</th>
                                            <th>Day Finish Input</th>
                                            <th>Total Finish Input</th>
                                            <th>Day Finishing</th>
                                            <th>Total Finishing</th>
                                            <th>Finishing Balance</th>
                                            <th>Finishing WIP</th>
                                            <th>Finishing Back-Log</th>
                                            <th>Actual Shipout Date</th>
                                            <th>Ship Qty</th>
                                            <th>Inspection Qty</th>
                                            <th>Deviation of Shipment</th>
                                            <th>Invoice No.</th>
                                            <th>Finishing Goods</th>
                                            <th>Day OP Total</th>
                                            <th>2nd Quality Ship Qty</th>
                                            <th>Order To Cut Ratio</th>
                                            <th>Order To Ship Ratio</th>
                                            <th>Cut To Ship Ratio</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        <tr v-for="(data, i) in prodData" :key="i">
                                            <td>{{ formatPoDate(data.po_ex_fty) }}</td>
                                            <td>{{ data.b_shortname }}</td>
                                            <td>{{ data.order_code }}</td>
                                            <td>{{ data.order_qty }}</td>
                                            <td>{{ data.br_name }}</td>
                                            <td>{{ data.stl_no }}</td>
                                            <td>{{ data.clr_name }}</td>
                                            <td>{{ data.cnt_name }}</td>
                                            <td>{{ data.po_no }}</td>
                                            <td>{{ data.clr_addt_name }}</td>
                                            <td>{{ data.po_qty }}</td>
                                            <td>{{ data.po_ex_fty }}</td>
                                            <td>{{ data.audit_status }}</td>
                                            <td>{{ getMinus7Date(data.po_ex_fty) }}</td>
                                            <td>{{ getMinus7Date(data.po_ex_fty) }}</td>
                                            <td>{{ getShipQtyTotal(data.challan) > 0 ? "ShipOut" : "" }}</td>

                                            <!-- Actual Cutting Start Date -->
                                            <td>
                                                {{ data.cutting_out && data.cutting_out.length > 0
                                                    ? data.cutting_out[0].prod_date
                                                    : '' }}
                                            </td>

                                            <!-- Day Cutting -->
                                            <td :class="isSingleDaySearch() && data.is_first_time_prod
                                                    ? 'bg-warning'
                                                    : (isSingleDaySearch() && getCuttingDayTotal(data.cutting_out, fields.from_date) > 0
                                                        ? 'bg-success'
                                                        : ''
                                                    )
                                                ">
                                                {{
                                                    isSingleDaySearch()
                                                        ? getCuttingDayTotal(data.cutting_out, fields.from_date)
                                                        : ''
                                                }}
                                            </td>

                                            <!-- Total Cutting -->
                                            <td>{{ getCuttingTotal(data.cutting_out) }}</td>

                                            <td>{{ data.po_qty - getCuttingTotal(data.cutting_out) }}</td>
                                            <td>{{ (getCuttingTotal(data.cutting_out) / (data.po_qty || 1)).toFixed(2)
                                            }}</td>

                                            <td>
                                                {{
                                                    data.sewing_in &&
                                                        data.sewing_in.length &&
                                                        data.sewing_in[0].pt_details &&
                                                        data.sewing_in[0].pt_details.length
                                                        ? data.sewing_in[0].pt_details[0].target_line_name
                                                        : ''
                                                }}
                                            </td>

                                            <!-- Day Sew Input -->
                                            <td :class="isSingleDaySearch() && data.is_first_time_prod
                                                    ? 'bg-warning'
                                                    : (isSingleDaySearch() && getSewingInDayTotal(data.sewing_in, fields.from_date) > 0
                                                        ? 'bg-success'
                                                        : ''
                                                    )
                                                ">
                                                {{
                                                    isSingleDaySearch()
                                                        ? getSewingInDayTotal(data.sewing_in, fields.from_date)
                                                        : ''
                                                }}
                                            </td>

                                            <!-- Total Sew Input -->
                                            <td>{{ getSewingInTotal(data.sewing_in) }}</td>

                                            <td>{{ getCuttingTotal(data.cutting_out) - getSewingInTotal(data.sewing_in)
                                            }}</td>

                                            <!-- Day Sewing (out) -->
                                            <td :class="isSingleDaySearch() && data.is_first_time_prod
                                                    ? 'bg-warning'
                                                    : (isSingleDaySearch() && getSewingOutDayTotal(data.sewing_out, fields.from_date) > 0
                                                        ? 'bg-success'
                                                        : ''
                                                    )
                                                ">
                                                {{
                                                    isSingleDaySearch()
                                                        ? getSewingOutDayTotal(data.sewing_out, fields.from_date)
                                                        : ''
                                                }}
                                            </td>

                                            <!-- Total Sewing (out) -->
                                            <td>{{ getSewingOutTotal(data.sewing_out) }}</td>

                                            <td>{{ getSewingInTotal(data.sewing_in) - getSewingOutTotal(data.sewing_out)
                                            }}</td>

                                            <td>
                                                {{
                                                    (getCuttingTotal(data.cutting_out) - getSewingInTotal(data.sewing_in)) +
                                                    (getSewingInTotal(data.sewing_in) - getSewingOutTotal(data.sewing_out))
                                                }}
                                            </td>

                                            <td>CE</td>

                                            <!-- Day W. Send (assuming wash_in has prod_date list, not just total) -->
                                            <td :class="isSingleDaySearch() && data.is_first_time_prod
                                                    ? 'bg-warning'
                                                    : (isSingleDaySearch() && getWashInDayTotal(data.wash_in_day, fields.from_date) > 0
                                                        ? 'bg-success'
                                                        : ''
                                                    )
                                                ">
                                                {{ isSingleDaySearch() ? getWashInDayTotal(data.wash_in_day,
                                                    fields.from_date) : '' }}
                                            </td>

                                            <!-- Total W. Send -->
                                            <td>{{ data.wash_in?.total || 0 }}</td>

                                            <td>{{ getSewingOutTotal(data.sewing_out) - (data.wash_in?.total || 0) }}
                                            </td>

                                            <!-- Day W. Receive -->
                                            <td :class="isSingleDaySearch() && data.is_first_time_prod
                                                    ? 'bg-warning'
                                                    : (isSingleDaySearch() && getWashOutDayTotal(data.wash_out_day, fields.from_date) > 0
                                                        ? 'bg-success'
                                                        : ''
                                                    )
                                                ">
                                                {{ isSingleDaySearch() ? getWashOutDayTotal(data.wash_out_day,
                                                    fields.from_date) : '' }}
                                            </td>

                                            <!-- Total Wash Receive -->
                                            <td>{{ data.wash_out?.total || 0 }}</td>

                                            <td>{{ (data.wash_in?.total || 0) - (data.wash_out?.total || 0) }}</td>

                                            <!-- Day Finish Input -->
                                            <td :class="isSingleDaySearch() && data.is_first_time_prod
                                                    ? 'bg-warning'
                                                    : (isSingleDaySearch() && getFinishingInDayTotal(data.finishing_in, fields.from_date) > 0
                                                        ? 'bg-success'
                                                        : ''
                                                    )
                                                ">

                                                {{
                                                    isSingleDaySearch()
                                                        ? getFinishingInDayTotal(data.finishing_in, fields.from_date)
                                                        : ''
                                                }}
                                            </td>

                                            <!-- Total Finish Input -->
                                            <td>{{ getFinishingInTotal(data.finishing_in) }}</td>

                                            <!-- Day Finishing -->
                                            <td :class="isSingleDaySearch() && data.is_first_time_prod
                                                    ? 'bg-warning'
                                                    : (isSingleDaySearch() && getFinishingOutDayTotal(data.finishing_out, fields.from_date) > 0
                                                        ? 'bg-success'
                                                        : ''
                                                    )
                                                ">
                                                {{
                                                    isSingleDaySearch()
                                                        ? getFinishingOutDayTotal(data.finishing_out, fields.from_date)
                                                        : ''
                                                }}
                                            </td>

                                            <!-- Total Finishing -->
                                            <td>{{ getFinishingOutTotal(data.finishing_out) }}</td>

                                            <td>{{ (data.wash_out?.total || 0) -
                                                getFinishingOutTotal(data.finishing_out) }}</td>

                                            <td>{{ getFinishingInTotal(data.finishing_in) -
                                                getFinishingOutTotal(data.finishing_out) }}</td>

                                            <td>
                                                {{
                                                    getSewingOutTotal(data.sewing_out) -
                                                    getFinishingOutTotal(data.finishing_out) -
                                                    (getFinishingInTotal(data.finishing_in) -
                                                        getFinishingOutTotal(data.finishing_out))
                                                }}
                                            </td>

                                            <td>{{ data.challan.length ? data.challan[0].challan_date : '' }}</td>
                                            <td>{{ getShipQtyTotal(data.challan) }}</td>
                                            <td>{{ getShipQtyTotal(data.challan) }}</td>
                                            <td>{{ getShipQtyTotal(data.challan) - data.po_qty }}</td>

                                            <td>
                                                {{
                                                    data.invoice && data.invoice.length
                                                        ? data.invoice.map(inv => inv.invoice_no).join(', ')
                                                        : ''
                                                }}
                                            </td>

                                            <td>{{ getShipQtyTotal(data.challan) > 0 ? 0 :
                                                getFinishingOutTotal(data.finishing_out) }}</td>

                                            <!-- Day OP Total (sum of all day columns) -->
                                            <td>
                                                {{
                                                    isSingleDaySearch()
                                                        ? getDayTotalSum(data, fields.from_date)
                                                        : ''
                                                }}
                                            </td>

                                            <td>{{ getFinishingOutTotal(data.finishing_out) -
                                                getShipQtyTotal(data.challan) }}</td>

                                            <td>
                                                {{
                                                    data.po_qty
                                                        ? ((getCuttingTotal(data.cutting_out) / data.po_qty) * 100).toFixed(2) +
                                                        '%'
                                                        : '0.00%'
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    data.po_qty
                                                        ? ((getShipQtyTotal(data.challan) / data.po_qty) * 100).toFixed(2) + '%'
                                                        : '0.00%'
                                                }}
                                            </td>
                                            <td>
                                                {{
                                                    getCuttingTotal(data.cutting_out)
                                                        ? ((getShipQtyTotal(data.challan) / getCuttingTotal(data.cutting_out)) *
                                                            100).toFixed(2) + '%'
                                                        : '0.00%'
                                                }}
                                            </td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- </div> -->
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import { get } from 'jquery';
import * as XLSX from "xlsx";

export default {
    name: "ProductionDataBank",
    data() {
        return {
            url: window.location.origin,
            lineLoadingLoader: false,
            loading: false,
            loadingMore: false,
            po_loading: false,
            fields: {
                from_date: null,
                to_date: null,
            },
            prodData: [],
            page: 1,
            per_page: 1000,
            total: 0,
            hasMore: true,
        }
    },
    methods: {
        searchDataHistory() {
            if (this.fields.from_date && this.fields.to_date && this.fields.from_date > this.fields.to_date) {
                $.notify("From Date cannot be greater than To Date", "error");
                return;
            }

            this.loading = true;
            this.page = 1;
            this.hasMore = true;
            this.prodData = [];

            const isDateRange = this.fields.from_date && this.fields.to_date ? 1 : 0;

            axios.post(`${this.url}/production/production-data-bank-list`, {
                from_date: this.fields.from_date,
                to_date: this.fields.to_date,
                is_date_range: isDateRange,
                page: this.page,
                per_page: this.per_page,
            })
                .then(res => {
                    this.loading = false;
                    const respData = res.data || {};
                    const list = respData.data || [];

                    this.prodData = list;
                    this.total = respData.total || 0;
                    this.hasMore = this.prodData.length < this.total;
                })
                .catch(err => {
                    this.loading = false;
                    console.error(err);
                    $.notify("Failed to fetch data", "error");
                });
        },

        loadMore() {
            if (!this.hasMore || this.loadingMore) return;

            this.loadingMore = true;
            this.page += 1;

            const isDateRange = this.fields.from_date && this.fields.to_date ? 1 : 0;

            axios.post(`${this.url}/production/production-data-bank-list`, {
                from_date: this.fields.from_date,
                to_date: this.fields.to_date,
                is_date_range: isDateRange,
                page: this.page,
                per_page: this.per_page,
            })
                .then(res => {
                    this.loadingMore = false;
                    const respData = res.data || {};
                    const list = respData.data || [];

                    this.prodData = this.prodData.concat(list);
                    this.total = respData.total || this.total;

                    if (this.prodData.length >= this.total || list.length === 0) {
                        this.hasMore = false;
                    }
                })
                .catch(err => {
                    this.loadingMore = false;
                    console.error(err);
                    $.notify("Failed to load more data", "error");
                });
        },

        // Aggregations (total)
        getCuttingTotal(cuttingOut) {
            if (!cuttingOut || !cuttingOut.length) return 0;
            return cuttingOut.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getSewingInTotal(sewingIn) {
            if (!sewingIn || !sewingIn.length) return 0;
            return sewingIn.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getSewingOutTotal(sewingOut) {
            if (!sewingOut || !sewingOut.length) return 0;
            return sewingOut.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getFinishingInTotal(finishingIn) {
            if (!finishingIn || !finishingIn.length) return 0;
            return finishingIn.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getFinishingOutTotal(finishingOut) {
            if (!finishingOut || !finishingOut.length) return 0;
            return finishingOut.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getWashInTotal(washIn) {
            // washIn should be an object with a 'values' array
            if (!washIn || !Array.isArray(washIn.values)) return 0;

            return washIn.values.reduce((sum, item) => {
                // change 'prod_qty' if your quantity field name is different
                return sum + Number(item.prod_qty || 0);
            }, 0);
        },

        getWashOutTotal(washOut) {
            if (!washOut || !Array.isArray(washOut.values)) return 0;
            return washOut.values.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getShipQtyTotal(shipQty) {
            if (!shipQty || !shipQty.length) return 0;
            return shipQty.reduce((sum, item) => sum + Number(item.shift_qty || item.shiftQty || 0), 0);
        },

        formatPoDate(dateStr) {
            if (!dateStr) return '';
            const [year, month] = dateStr.split('-');
            const d = new Date(Number(year), Number(month) - 1);
            const monthName = d.toLocaleString('en-US', { month: 'long' });
            const shortYear = year.slice(-2);
            return `${monthName} ${shortYear}`;
        },

        getMinus7Date(dateStr) {
            if (!dateStr) return '';
            const [year, month, day] = dateStr.split('-').map(Number);
            const d = new Date(year, month - 1, day);
            d.setDate(d.getDate() - 7);
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${dd}`;
        },

        isSingleDaySearch() {
            return (
                this.fields.from_date &&
                this.fields.to_date &&
                this.fields.from_date === this.fields.to_date
            );
        },

        // generic day filter helper
        filterByDate(list, dateKey, targetDate) {
            if (!list || !list.length || !targetDate) return [];
            return list.filter(item => item[dateKey] === targetDate);
        },

        // day wise helpers
        getCuttingDayTotal(cuttingOut, date) {
            const filtered = this.filterByDate(cuttingOut, 'prod_date', date);
            return filtered.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getSewingInDayTotal(sewingIn, date) {
            const filtered = this.filterByDate(sewingIn, 'prod_date', date);
            return filtered.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getSewingOutDayTotal(sewingOut, date) {
            const filtered = this.filterByDate(sewingOut, 'prod_date', date);
            return filtered.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getFinishingInDayTotal(finishingIn, date) {
            const filtered = this.filterByDate(finishingIn, 'prod_date', date);
            return filtered.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },
        getFinishingOutDayTotal(finishingOut, date) {
            const filtered = this.filterByDate(finishingOut, 'prod_date', date);
            return filtered.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },

        getWashInDayTotal(washIn, date) {
            const filtered = this.filterByDate(washIn, 'prod_date', date);
            return filtered.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },

        getWashOutDayTotal(washOut, date) {
            const filtered = this.filterByDate(washOut, 'prod_date', date);
            return filtered.reduce((sum, item) => sum + Number(item.prod_qty || 0), 0);
        },

        // total day sum for "Day OP Total"
        getDayTotalSum(row, date) {
            if (!date) return 0;

            const cutting = Number(this.getCuttingDayTotal(row.cutting_out, date) || 0);
            const sewingIn = Number(this.getSewingInDayTotal(row.sewing_in, date) || 0);
            const sewingOut = Number(this.getSewingOutDayTotal(row.sewing_out, date) || 0);
            const finishingIn = Number(this.getFinishingInDayTotal(row.finishing_in, date) || 0);
            const finishingOut = Number(this.getFinishingOutDayTotal(row.finishing_out, date) || 0);
            const washIn = Number(this.getWashInDayTotal(row.wash_in_day, date) || 0);
            const washOut = Number(this.getWashOutDayTotal(row.wash_out_day, date) || 0);

            return cutting + sewingIn + sewingOut + finishingIn + finishingOut + washIn + washOut;
        },

        getAllDayCuttingSum() {
            if (!this.isSingleDaySearch()) return 0;

            const date = this.fields.from_date;
            return this.prodData.reduce((sum, row) => {
                return sum + this.getCuttingDayTotal(row.cutting_out, date);
            }, 0);
        },
        getAllCuttingTotalSum() {
            return this.prodData.reduce((sum, row) => {
                return sum + this.getCuttingTotal(row.cutting_out);
            }, 0);
        },

        getAllDaySewingInSum() {
            if (!this.isSingleDaySearch()) return 0;

            const date = this.fields.from_date;
            return this.prodData.reduce((sum, row) => {
                return sum + this.getSewingInDayTotal(row.sewing_in, date);
            }, 0);
        },
        getAllSewingInTotalSum() {
            return this.prodData.reduce((sum, row) => {
                return sum + this.getSewingInTotal(row.sewing_in);
            }, 0);
        },

        getAllDaySewingOutSum() {
            if (!this.isSingleDaySearch()) return 0;

            const date = this.fields.from_date;
            return this.prodData.reduce((sum, row) => {
                return sum + this.getSewingOutDayTotal(row.sewing_out, date);
            }, 0);
        },
        getAllSewingOutTotalSum() {
            return this.prodData.reduce((sum, row) => {
                return sum + this.getSewingOutTotal(row.sewing_out);
            }, 0);
        },

        getAllDayFinishingInSum() {
            if (!this.isSingleDaySearch()) return 0;

            const date = this.fields.from_date;
            return this.prodData.reduce((sum, row) => {
                return sum + this.getFinishingInDayTotal(row.finishing_in, date);
            }, 0);
        },
        getAllFinishingInTotalSum() {
            return this.prodData.reduce((sum, row) => {
                return sum + this.getFinishingInTotal(row.finishing_in);
            }, 0);
        },

        getAllDayFinishingOutSum() {
            if (!this.isSingleDaySearch()) return 0;

            const date = this.fields.from_date;
            return this.prodData.reduce((sum, row) => {
                return sum + this.getFinishingOutDayTotal(row.finishing_out, date);
            }, 0);
        },
        getAllFinishingOutTotalSum() {
            return this.prodData.reduce((sum, row) => {
                return sum + this.getFinishingOutTotal(row.finishing_out);
            }, 0);
        },

        getAllDayWashInSum() {
            if (!this.isSingleDaySearch()) return 0;

            const date = this.fields.from_date;
            return this.prodData.reduce((sum, row) => {
                return sum + this.getWashInDayTotal(row.wash_in_day, date);

            }, 0);
        },

        getAllWashInTotalSum() {
            return this.prodData.reduce((sum, row) => {
                return sum + this.getWashInTotal(row.wash_in);
            }, 0);
        },

        getAllDayWashOutSum() {
            if (!this.isSingleDaySearch()) return 0;

            const date = this.fields.from_date;
            return this.prodData.reduce((sum, row) => {
                return sum + this.getWashOutDayTotal(row.wash_out_day, date);
            }, 0);
        },

        getAllWashOutTotalSum() {
            return this.prodData.reduce((sum, row) => {
                return sum + this.getWashOutTotal(row.wash_out);
            }, 0);
        },

        exportExcel() {
            if (!this.prodData || this.prodData.length === 0) {
                $.notify("No data available for export", "error");
                return;
            }

            const fromDate = this.fields.from_date;
            const isSingleDay = this.isSingleDaySearch();

            // ===== 1) Build the TOP SUMMARY ROW (like table header totals) =====
            const summaryRow = {
                "Month of Shipment Schedule": "TOTAL", // label cell

                // empty columns to align with detail columns
                "Buyer": "",
                "MBMOrderNo": "",
                "Group Qty": "",
                "Brand": "",
                "Style No": "",
                "Color": "",
                "Country": "",
                "Contract/Po": "",
                "Finish Name": "",
                "Order Qty": "",
                "FOB DATE": "",
                "Inspection Status / Date": "",
                "Early Shipment": "",
                "Planned Ship Date": "",
                "Goods Status": "",

                // Cutting section
                "Actual Cutting Start Date": "",
                "Day Cutting": isSingleDay ? this.getAllDayCuttingSum() : "",
                "Total Cutting": this.getAllCuttingTotalSum(),
                "Cutting Balance": "",
                "Cutting Balance 2": "",

                // Sewing section
                "Line No": "",
                "Day Sew Input": isSingleDay ? this.getAllDaySewingInSum() : "",
                "Total Sew Input": this.getAllSewingInTotalSum(),
                "Input Balance": "",
                "Day Sewing": isSingleDay ? this.getAllDaySewingOutSum() : "",
                "Total Sewing": this.getAllSewingOutTotalSum(),
                "Line WIP": "",
                "Sewing Balance": "",

                // Wash section
                "Wash Plan": "",
                "Day W. Send": isSingleDay ? this.getAllDayWashInSum() : "",
                "Total W. Send": this.getAllWashInTotalSum(),
                "W. Send Balance": "",
                "Day W. Receive": isSingleDay ? this.getAllDayWashOutSum() : "",
                "Total Wash Receive": this.getAllWashOutTotalSum(),
                "Wash WIP": "",

                // Finishing section
                "Day Finish Input": isSingleDay ? this.getAllDayFinishingInSum() : "",
                "Total Finish Input": this.getAllFinishingInTotalSum(),
                "Day Finishing": isSingleDay ? this.getAllDayFinishingOutSum() : "",
                "Total Finishing": this.getAllFinishingOutTotalSum(),
                "Finishing Balance": "",
                "Finishing WIP": "",
                "Finishing Back-Log": "",

                // Shipment / ratios
                "Actual Shipout Date": "",
                "Ship Qty": this.prodData.reduce((sum, row) => sum + this.getShipQtyTotal(row.challan), 0),
                "Inspection Qty": "",
                "Deviation of Shipment": "",
                "Invoice No.": "",
                "Finishing Goods": "",
                "Day OP Total": isSingleDay
                    ? this.prodData.reduce((sum, row) => sum + this.getDayTotalSum(row, fromDate), 0)
                    : "",
                "2nd Quality Ship Qty": "",
                "Order To Cut Ratio": "",
                "Order To Ship Ratio": "",
                "Cut To Ship Ratio": "",
                "Remarks": ""
            };

            // ===== 2) Build the DETAIL ROWS (per PO) =====
            const dataRows = this.prodData.map((row) => {
                const cuttingTotal = this.getCuttingTotal(row.cutting_out);
                const sewingInTotal = this.getSewingInTotal(row.sewing_in);
                const sewingOutTotal = this.getSewingOutTotal(row.sewing_out);
                const washInTotal = this.getWashInTotal(row.wash_in);
                const washOutTotal = this.getWashOutTotal(row.wash_out);
                const washInDayTotal = this.getWashInDayTotal(row.wash_in_day);
                const washOutDayTotal = this.getWashOutDayTotal(row.wash_out_day);
                const finishingIn = this.getFinishingInTotal(row.finishing_in);
                const finishingOut = this.getFinishingOutTotal(row.finishing_out);
                const shipQty = this.getShipQtyTotal(row.challan);
                const poQty = row.po_qty || 0;

                const orderToCutRatio = poQty ? ((cuttingTotal / poQty) * 100).toFixed(2) + '%' : '0.00%';
                const orderToShipRatio = poQty ? ((shipQty / poQty) * 100).toFixed(2) + '%' : '0.00%';
                const cutToShipRatio = cuttingTotal ? ((shipQty / cuttingTotal) * 100).toFixed(2) + '%' : '0.00%';

                const targetLineName =
                    row.sewing_in &&
                        row.sewing_in.length &&
                        row.sewing_in[0].pt_details &&
                        row.sewing_in[0].pt_details.length
                        ? row.sewing_in[0].pt_details[0].target_line_name
                        : '';

                return {
                    "Month of Shipment Schedule": this.formatPoDate(row.po_ex_fty),
                    "Buyer": row.b_shortname || "",
                    "MBMOrderNo": row.order_code || "",
                    "Group Qty": row.order_qty || "",
                    "Brand": row.br_name || "",
                    "Style No": row.stl_no || "",
                    "Color": row.clr_name || "",
                    "Country": row.cnt_name || "",
                    "Contract/Po": row.po_no || "",
                    "Finish Name": row.clr_addt_name || "",
                    "Order Qty": row.po_qty || "",
                    "FOB DATE": row.po_ex_fty || "",
                    "Inspection Status / Date": row.audit_status || "",
                    "Early Shipment": this.getMinus7Date(row.po_ex_fty) || "",
                    "Planned Ship Date": this.getMinus7Date(row.po_ex_fty) || "",
                    "Goods Status": shipQty > 0 ? "ShipOut" : "",
                    "Actual Cutting Start Date": (row.cutting_out && row.cutting_out.length > 0 ? row.cutting_out[0].prod_date : ""),
                    "Day Cutting": isSingleDay ? cuttingTotal : "",
                    "Total Cutting": cuttingTotal,
                    "Cutting Balance": poQty - cuttingTotal,
                    "Cutting Balance 2": poQty ? (cuttingTotal / poQty).toFixed(2) : "0.00",
                    "Line No": targetLineName,
                    "Day Sew Input": isSingleDay ? sewingInTotal : "",
                    "Total Sew Input": sewingInTotal,
                    "Input Balance": cuttingTotal - sewingInTotal,
                    "Day Sewing": isSingleDay ? sewingOutTotal : "",
                    "Total Sewing": sewingOutTotal,
                    "Line WIP": sewingInTotal - sewingOutTotal,
                    "Sewing Balance": (cuttingTotal - sewingInTotal) + (sewingInTotal - sewingOutTotal),
                    "Wash Plan": "CE",
                    "Day W. Send": isSingleDay ? washInDayTotal : "",
                    "Total W. Send": washInTotal,
                    "W. Send Balance": sewingOutTotal - washInTotal,
                    "Day W. Receive": isSingleDay ? washOutDayTotal : "",
                    "Total Wash Receive": washOutTotal,
                    "Wash WIP": washInTotal - washOutTotal,
                    "Day Finish Input": isSingleDay ? finishingIn : "",
                    "Total Finish Input": finishingIn,
                    "Day Finishing": isSingleDay ? finishingOut : "",
                    "Total Finishing": finishingOut,
                    "Finishing Balance": washOutTotal - finishingOut,
                    "Finishing WIP": finishingIn - finishingOut,
                    "Finishing Back-Log": sewingOutTotal - finishingOut - (finishingIn - finishingOut),
                    "Actual Shipout Date": (row.challan && row.challan.length ? row.challan[0].challan_date : ""),
                    "Ship Qty": shipQty,
                    "Inspection Qty": shipQty,
                    "Deviation of Shipment": shipQty - poQty,
                    "Invoice No.": (row.invoice && row.invoice.length ? row.invoice.map(inv => inv.invoice_no).join(', ') : ""),
                    "Finishing Goods": shipQty > 0 ? 0 : finishingOut,
                    "Day OP Total": isSingleDay ? (cuttingTotal + sewingInTotal + sewingOutTotal + finishingIn + finishingOut + washInDayTotal + washOutDayTotal) : "",
                    "2nd Quality Ship Qty": finishingOut - shipQty,
                    "Order To Cut Ratio": orderToCutRatio,
                    "Order To Ship Ratio": orderToShipRatio,
                    "Cut To Ship Ratio": cutToShipRatio,
                    "Remarks": ""
                };
            });

            // ===== 3) Combine summary row + data rows =====
            const allRows = [summaryRow, ...dataRows];

            const worksheet = XLSX.utils.json_to_sheet(allRows);
            const workbook = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(workbook, worksheet, "Production Data Bank");

            const fileName = `ProductionDataBank_${new Date().toISOString().slice(0, 10)}.xlsx`;
            XLSX.writeFile(workbook, fileName);
        }

    },

    mounted() {
        this.searchDataHistory();
    }
}
</script>

<style scoped>
.modal-open .apps-modal .modal-dialog {
    max-width: 89%;
    left: 140px;
}

.add-new-line {
    padding-top: 4px !important;
}

.prod-relative {
    position: relative;
}

.prod-relative button {
    position: absolute;
    left: -8px;
    top: 7px;
    color: #089bab;
    cursor: pointer;
}

.table-quick thead tr th {
    position: sticky;
    top: 0;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
}

.auto_fixed_sec {
    position: sticky;
    top: 45px;
    box-shadow: 0 2px 2px -1px rgb(0 0 0 / 40%);
    color: #000;
    background: #f9f9f9;
    z-index: 2;
    border-bottom: 1px solid #ccc;
}

.cost_making {
    height: calc(100vh - 305px);
    overflow: auto;
}

th {
    white-space: nowrap !important;
}

td {
    white-space: nowrap !important;
}

.flex-space-between {
    display: flex;
    justify-content: space-between;
}

.flex-space-between>span {
    line-height: 31px;
}

@media print {
    .pagebreak {
        page-break-before: always !important;
    }
}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 9999;
    background: #089bab;
    color: white;
}
</style>

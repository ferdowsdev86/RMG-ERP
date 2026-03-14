<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-4 text-left d-flex py-0 align-items-center">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                Log Details
                            </h5>
                        </div>
                        <div class="col-md-8 text-right d-flex py-0">
                            <div class="col">
                                <div class="form-group mb-0 has-float-label">
                                    <input type="date" v-model="search.from_date"
                                        class="form-control"
                                        id="from_date"
                                        readonly
                                    />
                                    <label for="from_date">From Expected Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group mb-0 has-float-label">
                                    <input type="date" v-model="search.to_date"
                                        class="form-control"
                                        id="to_date"
                                        readonly
                                    />
                                    <label for="to_date">To Expected Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group mb-0 has-float-label">
                                    <v-select
                                        v-model="search.log_date_id"
                                        :options="log_dates" id="log_date"
                                        label="snap_date"
                                        :reduce="(dt) => dt.id"
                                        placeholder="Choose Log Date..."
                                    ></v-select>
                                    <label for="log_date">Log Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary"
                                    @click="logFilter()" :disabled="btnLoader"
                                >
                                    <i :class="btnLoader ? 'fa fa-spinner fa-spin' : 'fa fa-search'"></i> Generate
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-body" id="printNotReceivedData">
                    <template  v-if="Object.keys(report_data).length">
                         <table class="table table-sm table-bordered" style="width: 50%;margin: auto;">
                            <thead>
                                <tr class="text-center bg-primary">
                                    <th>Month</th>
                                    <th>Previous Total ($)</th>
                                    <th>Current Total ($)</th>
                                    <th>Difference ($)</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                 <tr  class="text-center" v-for="(month,i) in report_data.month_wise_data" :key="i">
                                    <th>{{ month.month+'-'+month.year }}</th>
                                    <th><span>$</span>{{ numberFormat(month.summary.all_stage_prev_value,2) }} ({{ toMillion(month.summary.all_stage_prev_value) }}M)</th>
                                    <th><span>$</span>{{ numberFormat(month.summary.all_stage_curr_value,2) }} ({{ toMillion(month.summary.all_stage_curr_value) }}M)</th>
                                    <th  :class="Number(month.summary.all_stage_value_diff) < 0 ? 'text-danger' : ''"><span>$</span>{{ numberFormat(Math.abs(month.summary.all_stage_value_diff),2) }} ({{ numberFormat(Math.abs(toMillion(month.summary.all_stage_curr_value)-toMillion(month.summary.all_stage_prev_value)),2) }}M)</th>
                                    <th><span class="badge" :class="month.summary.status_badge">{{ month.summary.status}}</span></th>
                                    <th><button type="button" class="btn btn-xs btn-outline-success" @click="showSummary(month)">View</button></th>
                                </tr>
                            </tbody>
                        </table>
                        <div class="row px-5 mt-3 mx-5" v-if="showSummaryData">
                            <div class="col-md-12">
                                <div class="py-2 font-weight-bold text-center">{{ monthData.month+'-'+monthData.year }} Difference Summary <button type="button" class="btn btn-xs btn-outline-success" @click="showDetails = !showDetails">{{showDetails ? 'Hide' : 'Show'}} Details</button></div>
                                <div class="pt-0 pb-2">
                                    <table class="table-bordered table-sm" style="margin: 0 auto;width: auto;">
                                        <thead>
                                            <tr class="text-center bg-primary">
                                                <th>Stage</th>
                                                <th>Month</th>
                                                <th>Qty</th>
                                                <th>Value ($)</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(monthData.receive_from_previous_month).length">
                                                <tr v-for="(data,i) in Object.values(monthData.receive_from_previous_month)" :key="`receive_from_previous_month_${i}`">
                                                    <td v-if="i===0" :rowspan="Object.values(monthData.receive_from_previous_month).length" :style="Object.values(monthData.receive_from_previous_month).length > 1 ? 'vertical-align:top;' : ''">Receive From Previous Months</td>
                                                    <td class="text-center">{{ data.month }}</td>
                                                    <td class="text-center">{{ data.total_qty }}</td>
                                                    <td class="text-right">{{ numberFormat(data.total_value,2) }}</td>
                                                    <td class="text-center">Carry Forwarded</td>
                                                </tr>
                                            </template>
                                            <template v-if="Object.values(monthData.receive_from_upcoming_month).length">
                                                <tr v-for="(data,i) in Object.values(monthData.receive_from_upcoming_month)" :key="`receive_from_upcoming_month_${i}`">
                                                    <td v-if="i===0" :rowspan="Object.values(monthData.receive_from_upcoming_month).length" :style="Object.values(monthData.receive_from_upcoming_month).length > 1 ? 'vertical-align:top;' : ''">Receive From Next Months</td>
                                                    <td class="text-center">{{ data.month }}</td>
                                                    <td class="text-center">{{ data.total_qty }}</td>
                                                    <td class="text-right">{{ numberFormat(data.total_value,2) }}</td>
                                                    <td class="text-center">Shift</td>
                                                </tr>
                                            </template>
                                            
                                            <template v-if="Object.values(monthData.month_wise_value_increase).length">
                                                <tr v-for="(data,i) in Object.values(monthData.month_wise_value_increase)" :key="`month_wise_value_increase_${i}`">
                                                    <td v-if="i===0" :rowspan="Object.values(monthData.month_wise_value_increase).length" :style="Object.values(monthData.month_wise_value_increase).length > 1 ? 'vertical-align:top;' : ''">Value Increase</td>
                                                    <td class="text-center">{{ data.month }}</td>
                                                    <td class="text-center">{{ data.total_qty }}</td>
                                                    <td class="text-right">{{ numberFormat(data.total_value,2) }}</td>
                                                    <td class="text-center">{{ Number(data.new.total_value) > 0 ? 'New' : 'Increase' }}</td>
                                                </tr>
                                            </template>
                                            <template v-if="Object.values(monthData.month_wise_value_decrease).length">
                                                <tr v-for="(data,i) in Object.values(monthData.month_wise_value_decrease)" :key="`month_wise_value_decrease_${i}`">
                                                    <td v-if="i===0" :rowspan="Object.values(monthData.month_wise_value_decrease).length" :style="Object.values(monthData.month_wise_value_decrease).length > 1 ? 'vertical-align:top;' : ''">Value Decrease</td>
                                                    <td class="text-center">{{ data.month }}</td>
                                                    <td class="text-center">{{ data.total_qty }}</td>
                                                    <td class="text-right">{{ numberFormat(data.total_value,2) }}</td>
                                                    <td class="text-center">{{ Number(data.shift.total_value) > 0 ? 'Shift' : 'Decrease' }}</td>
                                                </tr>
                                            </template>
                                            
                                        </tbody>
                                    
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-3 booking-card border-dashed mt-3" v-if="showDetails">

                            <div class="card-body pt-0 pb-2">
                                <div class="col-md-12 text-right">
                                     <button @click="downloadExcel()"
                                                type="button"
                                                class="btn btn-sm btn-success hidden-print"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                style="font-size: 14px"
                                            >
                                                <i class="fa fa-file-excel-o"></i>
                                            </button>
                                </div>
                                <div class="col-md-12 p-0 my-scroll" id="detailArea" style="max-height: 500px;">
                                    <table class="table table-sm table-bordered po-table" border="1">
                                        <thead>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Unit</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">File No</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">As Unit</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Contract No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Country</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Export Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Diff Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Diff Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Stage</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(monthData.receive_from_previous_month).length">
                                                <tr><td colspan="25" class="table-info"><b>Receive From Previous Month</b></td></tr>
                                                <template v-for="(month,m) in Object.values(monthData.receive_from_previous_month)">
                                                <tr v-for="(po,j) in month.data" :key="`previous_${m}_${j}`">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ j+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.qty }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ po?.diff_qty }} </td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                    <td style="text-align:right;font-size:11px;">{{ numberFormat(po?.diff_value,2) }} </td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_factory_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage }}</td>
                                                </tr>
                                                </template>
                                            </template>
                                            <template v-if="Object.values(monthData.receive_from_upcoming_month).length">
                                                <tr><td colspan="25" class="table-warning"><b>Receive From Upcoming Month</b></td></tr>
                                                <template v-for="(month,m) in Object.values(monthData.receive_from_upcoming_month)">
                                                <tr v-for="(po,j) in month.data" :key="`upcoming_${m}_${j}`">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ j+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.qty }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ po?.diff_qty }} </td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ numberFormat(po?.diff_value,2) }} </td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_factory_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage }}</td>
                                                </tr>
                                                </template>
                                            </template>
                                            <template v-if="Object.values(monthData.month_wise_value_increase).length">
                                                <tr><td colspan="25" class="table-success"><b>Value Increase</b></td></tr>
                                                <template v-for="(month,m) in Object.values(monthData.month_wise_value_increase)">
                                                <tr v-for="(po,j) in month.data.new" :key="`increase_new_${m}_${j}`">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ j+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.qty }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ po?.diff_qty }} </td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                    <td style="text-align:right;font-size:11px;">{{ numberFormat(po?.diff_value,2) }} </td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_factory_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage }}</td>
                                                </tr>
                                                <tr v-for="(po,j) in month.data.increase" :key="`increase_${m}_${j}`">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ j+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.qty }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ po?.diff_qty }} </td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ numberFormat(po?.diff_value,2) }} </td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_factory_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage }}</td>
                                                </tr>
                                                </template>
                                            </template>
                                            <template v-if="Object.values(monthData.month_wise_value_decrease).length">
                                                <tr><td colspan="25" class="table-danger"><b>Value Decrease</b></td></tr>
                                                <template v-for="(month,m) in Object.values(monthData.month_wise_value_decrease)">
                                                <tr v-for="(po,j) in month.data.shift" :key="`decrease_new_${m}_${j}`">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ j+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.qty }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ po?.diff_qty }} </td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                    <td style="text-align:right;font-size:11px;">{{ numberFormat(po?.diff_value,2) }} </td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_factory_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage }}</td>
                                                </tr>
                                                <tr v-for="(po,j) in month.data.decrease" :key="`decrease_${m}_${j}`">
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ j+1 }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                    <td style="text-align: center;font-size:11px;">{{ po.qty }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ po?.diff_qty }} </td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                    <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                    <td style="text-align: center;font-size:11px;">{{ numberFormat(po?.diff_value,2) }} </td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_factory_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                    <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage }}</td>
                                                </tr>
                                                </template>
                                            </template>
                                            
                                        
                                            
                                           
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>



                       
                    </template>
                    
                       
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from "moment";
import XLSX from "xlsx-js-style";
export default {
    name: "MonthlyReceivableLogComparison",
    props:['fields','resultData'],
    data() {
        return {
            btnLoader:false,
            order_stage_expand:false,
            po_stage_expand:false,
            inv_stage_expand:false,
            bl_stage_expand:false,
            rcv_stage_expand:false,
            order_po_stage:false,
            inv_bl_rim_stage:false,
            inv_bl_rim_stage_expand:false,
            order_po_stage_expand:false,
            search:{
                from_date:null,
                to_date:null,
                log_date_id:null,
            },
            report_data:{},
            log_dates:[],
            stages:{
                'order_stage': 'Order',
                'po_stage': 'PO',
                'inv_stage': 'Invoice',
                'bl_stage': 'BL',
                'rim_stage': 'Received',
                'courier_stage': 'Courier',
            },
            showSummaryData:false,
            monthData:{},
            showDetails:false
        };
    },

    methods: {
        showSummary(month)
        {
            this.showDetails = false;
            this.monthData = month;
            this.showSummaryData=true;
        },
        toMillion(value, decimals = 2)
        {
            if (!value) return '0.00' + suffix;
            return (value / 1000000).toFixed(decimals);
        },
        async fetchLogDates()
        {
            await axios
                .get("/commercial/management-reports/monthly-receivable-log-dates", {params:this.search})
                .then((res) => {
                    this.log_dates = res.data;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        logFilter()
        {
            if(this.btnLoader) return;
            if(!this.search.log_date_id)
            {
                $.notify("Please select log date","warning");
                return;
            }
            this.report_data = {};
            this.btnLoader = true;
            axios
                .post("/commercial/management-reports/monthly-receivable-log-data", {
                    from_date: this.search.from_date,
                    to_date: this.search.to_date,
                    log_date_id: this.search.log_date_id,
                    current_report_data: JSON.parse(JSON.stringify(this.$parent.resultData))
                })
                .then((res) => {
                    this.monthData = {};
                    this.showDetails = false;
                    this.showSummaryData=false;
                    this.btnLoader = false;
                    this.report_data = res.data;
                })
                .catch((error) => {
                    this.btnLoader = false;
                    console.log(error);
                });
        },
        numberFormat(value,decimal=0,locale = 'en-IN') {
            if (value === null || value === undefined || isNaN(value)) return '';
            return new Intl.NumberFormat(locale, {minimumFractionDigits: decimal}).format(value); // optional custom symbol
        },
     
        downloadExcel() {
            var myBlob =  new Blob( [$("#detailArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "payment-overdue-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
    created()  {
        this.search.from_date = this.fields.from_date;
        this.search.to_date   = this.fields.to_date;
        this.fetchLogDates();
    },
}
</script>

<style scoped>
  .sticky-head2{
    position: sticky;
    top:30px;
    z-index: 999;
    background: white;
  }
  .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
.table-success {
    background-color: #c7eed8;
}
.po-table th,.po-table td{white-space: nowrap;}
.border-dashed {
  border: 1px dashed #d8d8d8 !important;
}
.border-bottom-dashed{
  border-bottom: 1px dashed #d8d8d8 !important;
}

.border-top-dashed{
  border-top: 1px dashed #d8d8d8 !important;
}
.card-header{
  background: #fff;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
}
.booking-card {
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
.fade-enter-active,
.fade-leave-active {
  transition: all 0.3s ease;
}
.fade-enter,
.fade-leave-to {
  opacity: 0;
  max-height: 0;
}
.my-scroll {
  overflow: auto;
  scrollbar-width: thin; /* Firefox */
  scrollbar-color: #eeeeee transparent;
}

.my-scroll::-webkit-scrollbar {
  width: 5px;
}
.summary-info {
  font-size: 0.9rem;
}

@media (max-width: 768px) {
  .summary-info span {
    display: block;
    margin-right: 0 !important;
    margin-bottom: 2px;
  }
}
.table-info{
    background: #c0faff !important;
}
.table-warning{
    background: #fffacc !important;;
}
</style>

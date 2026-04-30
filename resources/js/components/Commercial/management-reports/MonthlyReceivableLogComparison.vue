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
                                    <th><span>$</span>{{ numberFormat(month.summary.all_stage_prev_value) }} ({{ toMillion(month.summary.all_stage_prev_value) }}M)</th>
                                    <th><span>$</span>{{ numberFormat(month.summary.all_stage_curr_value) }} ({{ toMillion(month.summary.all_stage_curr_value) }}M)</th>
                                    <th  :class="Number(month.summary.all_stage_value_diff) < 0 ? 'text-danger' : ''"><span>$</span>{{ numberFormat(Math.abs(month.summary.all_stage_value_diff)) }} ({{ numberFormat(Math.abs(toMillion(month.summary.all_stage_curr_value)-toMillion(month.summary.all_stage_prev_value))) }}M)</th>
                                    <th><span class="badge" :class="month.summary.status_badge">{{ month.summary.status}}</span></th>
                                    <th><button type="button" class="btn btn-xs btn-outline-success" @click="showSummary(month)">View</button></th>
                                </tr>
                            </tbody>
                        </table>
                        <div class="row px-5 mt-3 mx-5" v-if="showSummaryData">
                            <div class="col-md-12">
                                <div class="py-2 font-weight-bold text-center">{{ monthData.month+'-'+monthData.year }} Difference Summary </div>
                                <div class="pt-0 pb-2">
                                    <table class="table-bordered table-sm" style="margin: 0 auto;width: auto;">
                                        <thead>
                                            <tr class="text-center bg-primary">
                                                <th>Stage</th>
                                                <th>Month</th>
                                                <th>(+)/(-)</th>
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
                                                    <td class="text-center">(+)</td>
                                                    <td class="text-center">{{ data.total_qty }}</td>
                                                    <td class="text-right text-primary cursor-pointer" @click="showDetailsModal('receive_from_previous_month',data.month)">{{ numberFormat(Math.round(data.total_value)) }}</td>
                                                    <td class="text-center">Shift</td>
                                                </tr>
                                                <tr>
                                                    <th colspan="3" class="text-right">Total</th>
                                                    <th class="text-center">{{ Object.values(monthData.receive_from_previous_month).reduce((total,{total_qty}) => Number(total) + Number(total_qty||0),0) }}</th>
                                                    <th class="text-right">{{ numberFormat(Object.values(monthData.receive_from_previous_month).reduce((total,{total_value}) => Number(total) + Number(Math.round(total_value)),0)) }}</th>
                                                    <th></th>
                                                </tr>
                                            </template>
                                            <template v-if="Object.values(monthData.receive_from_upcoming_month).length">
                                                <tr v-for="(data,i) in Object.values(monthData.receive_from_upcoming_month)" :key="`receive_from_upcoming_month_${i}`">
                                                    <td v-if="i===0" :rowspan="Object.values(monthData.receive_from_upcoming_month).length" :style="Object.values(monthData.receive_from_upcoming_month).length > 1 ? 'vertical-align:top;' : ''">Receive From Next Months</td>
                                                    <td class="text-center">{{ data.month }}</td>
                                                    <td class="text-center">(+)</td>
                                                    <td class="text-center">{{ data.total_qty }}</td>
                                                    <td class="text-right text-primary cursor-pointer" @click="showDetailsModal('receive_from_upcoming_month',data.month)">{{ numberFormat(Math.round(data.total_value)) }}</td>
                                                    <td class="text-center">Shift</td>
                                                </tr>
                                                <tr>
                                                    <th colspan="3" class="text-right">Total</th>
                                                    <th class="text-center">{{ Object.values(monthData.receive_from_upcoming_month).reduce((total,{total_qty}) => Number(total) + Number(total_qty||0),0) }}</th>
                                                    <th class="text-right">{{ numberFormat(Object.values(monthData.receive_from_upcoming_month).reduce((total,{total_value}) => Number(total) + Number(Math.round(total_value)),0)) }}</th>
                                                    <th></th>
                                                </tr>
                                            </template>
            
                                            <template v-if="increaseRows.length">
                                                <tr v-for="(row,i) in increaseRows" :key="`increase_${i}`">

                                                    <td v-if="i===0" :rowspan="increaseRows.length" style="vertical-align:top;">
                                                    Value Increase
                                                    </td>

                                                    <td class="text-center">{{ row.month }}</td>
                                                    <td class="text-center">(+)</td>
                                                    <td class="text-center">{{ row.qty }}</td>

                                                    <td class="text-right text-primary cursor-pointer"
                                                        @click="showDetailsModal('month_wise_value_increase',row.month,row.type.toLowerCase())">
                                                        {{ numberFormat(Math.round(row.value)) }}
                                                    </td>

                                                    <td class="text-center">{{ row.type }}</td>

                                                </tr>
                                                <tr>
                                                    <th colspan="3" class="text-right">Total</th>
                                                    <th class="text-center">{{ Object.values(increaseRows).reduce((total,{qty}) => Number(total) + Number(qty||0),0) }}</th>
                                                    <th class="text-right">{{ numberFormat(Object.values(increaseRows).reduce((total,{value}) => Number(total) + Number(Math.round(value)),0)) }}</th>
                                                    <th></th>
                                                </tr>
                                            </template>
                                            <template v-if="decreaseRows.length">
                                                <tr v-for="(row,i) in decreaseRows" :key="`decrease_${i}`" >

                                                    <td v-if="i===0" :rowspan="decreaseRows.length" style="vertical-align:top;">
                                                    Value Decrease
                                                    </td>

                                                    <td class="text-center" :class="row.type === 'Cancel' ? 'table-danger' : ''">{{ row.month }}</td>
                                                    <td class="text-center" :class="row.type === 'Cancel' ? 'table-danger' : ''">(-)</td>
                                                    <td class="text-center" :class="row.type === 'Cancel' ? 'table-danger' : ''">{{ row.qty }}</td>

                                                    <td class="text-right text-primary cursor-pointer" :class="row.type === 'Cancel' ? 'table-danger' : ''"
                                                        @click="showDetailsModal('month_wise_value_decrease',row.month,row.type.toLowerCase())">
                                                        {{ numberFormat(Math.round(row.value)) }}
                                                    </td>

                                                    <td class="text-center" :class="row.type === 'Cancel' ? 'table-danger' : ''">{{ row.type }}</td>

                                                </tr>
                                                <tr>
                                                    <th colspan="3" class="text-right">Total</th>
                                                    <th class="text-center">{{ Object.values(decreaseRows).reduce((total,{qty}) => Number(total) + Number(qty||0),0) }}</th>
                                                    <th class="text-right">{{ numberFormat(Object.values(decreaseRows).reduce((total,{value}) => Number(total) + Number(Math.round(value)),0)) }}</th>
                                                    <th></th>
                                                </tr>
                                            </template>


                                            
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-primary">
                                                <th colspan="3" class="text-right">Grand Total</th>
                                                <th class="text-center">{{ monthData.total_qty }}</th>
                                                <th class="text-right">{{ numberFormat(Math.round(monthData.total_val)) }}</th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    
                                    </table>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="showDetails" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 940% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row w-100">
                            <div class="col-md-8">
                                <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                    title="" data-original-title="Back" class="view prev_btn"
                                    @click="showDetails=false;"><i class="las la-chevron-left"></i></a>
                                <h5 id="modal-title-right" class="modal-title right-modal-title text-center font-weightr-bold" style="text-transform: capitalize;float:left;">
                                    {{ stages[details_key] }} {{ details_stage ? `(${details_stage})` : '' }}
                                   
                                </h5>
                            </div>
                            <div class="col-md-4 text-right">
                                <button type="button" class="btn btn-sm btn-success hidden-print"
                                    @click="downloadExcel" data-toggle="tooltip" data-placement="top" title="Download Details"
                                    data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12 p-0" id="printAreaOutside">
                            <div class="panel">
                                <div class="panel-body pt-0" id="detailArea" style="height:80vh;overflow-y:scroll;">
                                    <template v-if="['receive_from_previous_month'].includes(details_key)">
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
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr .Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr. BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr. Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Shipment Failed</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">User</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Date</th>
                                                 <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Carry Days</th>
                                                 <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Remarks</th>
                                            </tr>
                                            <tr>
                                                <td colspan="11"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ (monthData[details_key][monthKey]?.data).reduce((total,{qty}) => Number(total)+Number(qty||0),0) }}</b></td>
                                                <td></td>
                                                <td style="text-align: right;"><b>{{ numberFormat((monthData[details_key][monthKey]?.data).reduce((total,{value}) => Number(total)+Number(value||0),0),2) }}</b></td>
                                                <td colspan="19"></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(monthData[details_key][monthKey].data).length">
                                                    <tr v-for="(po,j) in (monthData[details_key][monthKey]?.data)" :key="`previous_${j}`" style="text-align: center;">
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
                                                        <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="highlighter(po) === 'po' ? 'table-warning' : ''">{{ po.po_ex_fty }} 
                                                            <!-- {{ po.carry_forwarded === 'yes' && po.po_ex_fty && !po.invoice_ex_factory_date ? ' (Carry Forwarded)' : '' }} -->
                                                        </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;background: #FFECB3;">{{ po.actual_expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;background: #C8E6C9;">{{ po.expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_invoice_ex_factory_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="highlighter(po) === 'invoice' ? 'table-warning' : ''">{{ po.invoice_ex_factory_date }} 
                                                            <!-- {{ po.carry_forwarded === 'yes' && po.invoice_ex_factory_date && !po.bl_date ? ' (Carry Forwarded)' : '' }} -->
                                                        </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="highlighter(po) === 'bl' ? 'table-warning' : ''">{{ po.bl_date }} 
                                                            <!-- {{ po.carry_forwarded === 'yes' && po.bl_date && !po.rdt ? ' (Carry Forwarded)' : '' }} -->
                                                        </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="highlighter(po) === 'rdt' ? 'table-warning' : ''">{{ po.rdt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_stage }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;" :class="po.prev_stage != po.stage ? 'table-warning' : ''">{{ po.stage }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;text-transform: uppercase;" :style="po.shipment_failed === 'yes' ? 'background:#FFCDD2' : ''">{{ po.shipment_failed }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ po?.user }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ dateFormat(po?.created_at) }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{  (po.shipment_failed === 'yes' || po.carry_forwarded === 'yes') ? totalDays(po) : totalDays(po) }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{  (po.shipment_failed === 'yes' || po.carry_forwarded === 'yes') ? 'Carry Forwarded' : shipmentStatus(po) }}</td>
                                                    </tr>
                                                </template>
                                        </tbody>
                                        </table>
                                    </template>
                                    <template v-if="['receive_from_upcoming_month'].includes(details_key)">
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
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr .Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr. BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr. Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Shipment Failed</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">User</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Remarks</th>
                                            </tr>
                                            <tr>
                                                <td colspan="11"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ (monthData[details_key][monthKey]?.data).reduce((total,{qty}) => Number(total)+Number(qty||0),0) }}</b></td>
                                                <td></td>
                                                <td style="text-align: right;"><b>{{ numberFormat((monthData[details_key][monthKey]?.data).reduce((total,{value}) => Number(total)+Number(value||0),0),2) }}</b></td>
                                                <td colspan="18"></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(monthData[details_key][monthKey].data).length">
                                                    <tr v-for="(po,j) in (monthData[details_key][monthKey]?.data)" :key="`previous_${j}`" style="text-align: center;">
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
                                                        <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="highlighter(po) === 'po' ? 'table-warning' : ''">{{ po.po_ex_fty }} {{ po.carry_forwarded === 'yes' && po.po_ex_fty && !po.invoice_ex_factory_date ? ' (Carry Forwarded)' : '' }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;background: #FFECB3;">{{ po.actual_expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;background: #C8E6C9;">{{ po.expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_invoice_ex_factory_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="highlighter(po) === 'invoice' ? 'table-warning' : ''">{{ po.invoice_ex_factory_date }} {{ po.carry_forwarded === 'yes' && po.invoice_ex_factory_date && !po.bl_date ? ' (Carry Forwarded)' : '' }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="highlighter(po) === 'bl' ? 'table-warning' : ''">{{ po.bl_date }} {{ po.carry_forwarded === 'yes' && po.bl_date && !po.rdt ? ' (Carry Forwarded)' : '' }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="highlighter(po) === 'rdt' ? 'table-warning' : ''">{{ po.rdt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_stage }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;" :class="po.prev_stage != po.stage ? 'table-warning' : ''">{{ po.stage }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;text-transform: uppercase;" :style="po.shipment_failed === 'yes' ? 'background:#FFCDD2' : ''">{{ po.shipment_failed }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ po?.user }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ dateFormat(po?.created_at) }}</td>
                                                         <td style="font-size:11px;">
                                                            <button class="btn btn-sm btn-outline-success" v-if="po.prev_carry_forwarded == 'yes'" @click="showNote(po)">Note</button>
                                                         </td>
                                                    </tr>
                                                </template>
                                        </tbody>
                                        </table>
                                    </template>
                                    <template v-if="['month_wise_value_decrease'].includes(details_key) && details_stage === 'shift'">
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
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr .Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr. BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr. Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Stage</th>
                                                 <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Shipment Failed</th>
                                                 <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">User</th>
                                                 <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Date</th>
                                                 <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Carry Days</th>
                                                 <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Remarks</th>
                                            </tr>
                                            <tr>
                                                <td colspan="11"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ (monthData[details_key][monthKey]?.data[details_stage]).reduce((total,{qty}) => Number(total)+Number(qty||0),0) }}</b></td>
                                                <td></td>
                                                <td style="text-align: right;"><b>{{ numberFormat((monthData[details_key][monthKey]?.data[details_stage]).reduce((total,{value}) => Number(total)+Number(value||0),0),2) }}</b></td>
                                                <td colspan="20"></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(monthData[details_key][monthKey].data[details_stage]).length">
                                                    <tr v-for="(po,j) in (monthData[details_key][monthKey]?.data[details_stage])" :key="`cancel_${j}`" style="text-align: center;">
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
                                                        <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;"  :class="increaseHighlighter(po) === 'po' ? 'table-warning' : (po.prev_po_ex_fty !== po.po_ex_fty ? 'table-warning' : '')">{{ po.po_ex_fty }} 
                                                            <!-- {{ po.carry_forwarded === 'yes' && !po.bl_date && !po.invoice_ex_factory_date && po.po_ex_fty ? ' (Carry Forwarded)' : '' }} -->
                                                        </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;background: #FFECB3;">{{ po.actual_expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;background: #C8E6C9;">{{ po.expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_invoice_ex_factory_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'invoice' ? 'table-warning' : ''">{{ po.invoice_ex_factory_date }} 
                                                            <!-- {{ po.carry_forwarded === 'yes' && !po.bl_date && po.invoice_ex_factory_date ? ' (Carry Forwarded)' : '' }} -->
                                                        </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'bl' ? 'table-warning' : ''">{{ po.bl_date }} 
                                                            <!-- {{ po.carry_forwarded === 'yes' && po.bl_date && !po.rdt ? ' (Carry Forwarded)' : '' }} -->
                                                        </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'rdt' ? 'table-warning' : ''">{{ po.rdt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;" :class="(po.prev_invoice_no && po.invoice_no) && (po.prev_invoice_no != po.invoice_no) ? 'table-warning' : ''">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;" :class="Number(po.prev_buyer_ageing) !== Number(po.buyer_ageing) ? 'table-warning' : ''">{{ po.buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_stage }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;" :class="po.prev_stage !== po.stage ? 'table-warning' : ''">{{ po.stage }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;text-transform: uppercase;" :style="po.shipment_failed === 'yes' ? 'background:#FFCDD2' : ''">{{ po.shipment_failed }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{  po?.user }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ dateFormat(po?.created_at) }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{  (po.shipment_failed === 'yes' || po.carry_forwarded === 'yes') ? totalDays(po) : totalDays(po) }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{  (po.shipment_failed === 'yes' || po.carry_forwarded === 'yes') ? 'Carry Forwarded' : shipmentStatus(po) }}</td>
                                                    </tr>
                                                </template>
                                        </tbody>
                                        </table>
                                    </template>
                                    <template v-if="['month_wise_value_decrease'].includes(details_key) && details_stage === 'cancel'">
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
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">User</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Remarks</th>
                                            </tr>
                                            <tr>
                                                <td colspan="11"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ (monthData[details_key][monthKey]?.data[details_stage]).reduce((total,{qty}) => Number(total)+Number(qty||0),0) }}</b></td>
                                                <td></td>
                                                <td style="text-align: right;"><b>{{ numberFormat((monthData[details_key][monthKey]?.data[details_stage]).reduce((total,{value}) => Number(total)+Number(value||0),0),2) }}</b></td>
                                                <td colspan="11"></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(monthData[details_key][monthKey].data[details_stage]).length">
                                                    <tr v-for="(po,j) in (monthData[details_key][monthKey]?.data[details_stage])" :key="`cancel_${j}`" style="text-align: center;">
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
                                                        <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_factory_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po?.user }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ dateFormat(po?.created_at) }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;background: #FFCDD2;">{{ po.stage === 'BL' ? 'Transfer To Overdue' : 'Cancel' }}</td>
                                                    </tr>
                                                </template>
                                        </tbody>
                                        </table>
                                    </template>
                                    <template v-if="['month_wise_value_increase'].includes(details_key) && details_stage === 'new'">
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
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">User</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Date</th>
                                            </tr>
                                            <tr>
                                                <td colspan="11"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ (monthData[details_key][monthKey]?.data[details_stage]).reduce((total,{qty}) => Number(total)+Number(qty||0),0) }}</b></td>
                                                <td></td>
                                                <td style="text-align: right;"><b>{{ numberFormat((monthData[details_key][monthKey]?.data[details_stage]).reduce((total,{value}) => Number(total)+Number(value||0),0),2) }}</b></td>
                                                <td colspan="10"></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(monthData[details_key][monthKey].data[details_stage]).length">
                                                    <tr v-for="(po,j) in (monthData[details_key][monthKey]?.data[details_stage])" :key="`new_${j}`" style="text-align: center;">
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
                                                        <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.value }} </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_factory_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.stage }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ po?.user }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ dateFormat(po?.created_at) }}</td>
                                                    </tr>
                                                </template>
                                        </tbody>
                                        </table>
                                    </template>
                                    <template v-if="['month_wise_value_increase'].includes(details_key) && details_stage === 'increase'">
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
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price Diff</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Qty Diff</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value Diff</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">User</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Date</th>
                                            </tr>
                                            <tr>
                                                <td colspan="14"><b>Total</b></td>
                                                <td colspan="3" style="text-align: center;"><b><b>
                                                    {{ numberFormat((monthData[details_key][monthKey]?.data[details_stage]).reduce((total,po) => Number(total)+ Number(Math.abs(po.diff_qty)),0),2) }}
                                                </b></b></td>
                                                
                                                <td colspan="3" style="text-align: right;"><b>
                                                    {{ numberFormat((monthData[details_key][monthKey]?.data[details_stage]).reduce((total,po) => Number(total)+ Number(Math.abs(po.diff_value)),0),2) }}
                                                </b></td>
                                                <td colspan="17"></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(monthData[details_key][monthKey].data[details_stage]).length">
                                                    <tr v-for="(po,j) in (monthData[details_key][monthKey]?.data[details_stage])" :key="`increase_${j}`" style="text-align: center;">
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
                                                        <td style="text-align:right;font-size:11px;">{{ po.prev_price }}</td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.curr_price }}</td>
                                                        <td style="text-align:right;font-size:11px;" :class="Number(Math.abs(po.diff_price)) > 0 ? 'table-danger' : ''">{{ Number(Math.abs(po.diff_price)).toFixed(2) }}</td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.prev_qty }} </td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.curr_qty }} </td>
                                                        <td style="text-align:right;font-size:11px;" :class="Number(Math.abs(po.diff_qty)) > 0 ? 'table-danger' : ''">{{ Math.abs(po.diff_qty) }} </td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.prev_value }} </td>
                                                        <td style="text-align:right;font-size:11px;" :class="increaseHighlighter(po) === 'value' ? 'table-warning' : ''">{{ po.curr_value }} </td>
                                                        <td style="text-align:right;font-size:11px;" :class="Number(Math.abs(po.diff_value)) > 0 ? 'table-danger' : ''">{{ Number(Math.abs(po.diff_value)).toFixed(2) }} </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'po' ? 'table-warning' : ''">{{ po.po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_invoice_ex_factory_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'invoice' ? 'table-warning' : ''">{{ po.invoice_ex_factory_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'bl' ? 'table-warning' : ''">{{ po.bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'rdt' ? 'table-warning' : ''">{{ po.rdt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;" :class="(po.prev_invoice_no && po.invoice_no) && (po.prev_invoice_no != po.invoice_no) ? 'table-warning' : ''">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;" :class="Number(po.prev_buyer_ageing) !== Number(po.buyer_ageing) ? 'table-warning' : ''">{{ po.buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_stage }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;;" :class="po.prev_stage !== po.stage ? 'table-warning' : ''">{{ po.stage }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ po?.user }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ dateFormat(po?.created_at) }}</td>
                                                    </tr>
                                                </template>
                                        </tbody>
                                        </table>
                                    </template>
                                    
                                    <template v-if="['month_wise_value_decrease'].includes(details_key) && details_stage === 'decrease'">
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
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price Diff</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Qty Diff</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value Diff</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr PO Ex-Fty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Expected Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Inv Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Buyer Ageing</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Curr Stage</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">User</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Date</th>
                                            </tr>
                                            <tr>
                                                <td colspan="14"><b>Total</b></td>
                                                <td colspan="3" style="text-align: center;"><b><b>
                                                    {{ numberFormat((monthData[details_key][monthKey]?.data[details_stage]).reduce((total,po) => Number(total)+Number(Math.abs(po.diff_qty)),0),2) }}
                                                </b></b></td>
                                                <td colspan="3" style="text-align: right;"><b>
                                                  {{ numberFormat((monthData[details_key][monthKey]?.data[details_stage]).reduce((total,po) => Number(total)+Number(Math.abs(po.diff_value)),0),2) }}
                                                </b></td>
                                                <td colspan="17"></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.values(monthData[details_key][monthKey].data[details_stage]).length">
                                                    <tr v-for="(po,j) in (monthData[details_key][monthKey]?.data[details_stage])" :key="`decrease_${j}`" style="text-align: center;">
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
                                                        <td style="text-align:right;font-size:11px;">{{ po.prev_price }}</td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.price }}</td>
                                                        <td style="text-align:right;font-size:11px;" :class="Number(Math.abs(po.diff_price)) > 0 ? 'table-danger' : ''">{{ Number(Math.abs(po.diff_price)).toFixed(2) }}</td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.prev_qty }} </td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.curr_qty }} </td>
                                                        <td style="text-align:right;font-size:11px;" :class="Number(Math.abs(po.diff_qty)) > 0 ? 'table-danger' : ''">{{ Math.abs(po.diff_qty) }} </td>
                                                        <td style="text-align:right;font-size:11px;">{{ po.prev_value }} </td>
                                                        <td style="text-align:right;font-size:11px;" :class="increaseHighlighter(po) === 'value' ? 'table-warning' : ''">{{ po.curr_value }} </td>
                                                        <td style="text-align:right;font-size:11px;" :class="Number(Math.abs(po.diff_value)) > 0 ? 'table-danger' : ''">{{ Number(Math.abs(po.diff_value)).toFixed(2) }} </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'po' ? 'table-warning' : ''">{{ po.po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_invoice_ex_factory_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'invoice' ? 'table-warning' : ''">{{ po.invoice_ex_factory_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.prev_bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'bl' ? 'table-warning' : ''">{{ po.bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :class="increaseHighlighter(po) === 'rdt' ? 'table-warning' : ''">{{ po.rdt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;" :class="(po.prev_invoice_no && po.invoice_no) && (po.prev_invoice_no != po.invoice_no) ? 'table-warning' : ''">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.prev_buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;" :class="Number(po.prev_buyer_ageing) !== Number(po.buyer_ageing) ? 'table-warning' : ''">{{ po.buyer_ageing }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;background: #FFECB3;">{{ po.prev_stage }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;background: #C8E6C9;" :class="po.prev_stage !== po.stage ? 'table-warning' : ''">{{ po.stage }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ po?.user }}</td>
                                                         <td class="text-center" style="text-align: center;font-size:11px;">{{ dateFormat(po?.created_at) }}</td>
                                                    </tr>
                                                </template>
                                        </tbody>
                                        </table>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>  

        <div class="modal fade show" v-if="noteModal" id="carryForwardModal" tabindex="-1" style="display: block;">
            <div class="modal-dialog modal-md">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Remarks</h5>
                    </div>

                    <div class="modal-body">
                        <p v-html="carryForwardMessage"></p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" @click="noteModal=false">
                        Close
                        </button>
                    </div>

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
            carryForwardMessage:null,
            report_data:{},
            log_dates:[],
            stages:{
                'receive_from_previous_month': 'Receive From Previous Months',
                'receive_from_upcoming_month': 'Receive From Next Months',
                'month_wise_value_increase': 'Value Increase',
                'month_wise_value_decrease': 'Value Decrease',
            },
            showSummaryData:false,
            monthData:{},
            showDetails:false,
            details_key:null,
            details_stage:null,
            monthKey:null,
            noteModal:false,
        };
    },
    computed: {
        increaseRows() {
            let rows = [];

            if (Object.values(this.monthData.month_wise_value_increase).length) {
                Object.values(this.monthData.month_wise_value_increase).forEach(d => {
                    if (Number(d.new.total_value) > 0) {
                        rows.push({ ...d, type: 'New', qty: d.new.total_qty, value: d.new.total_value });
                    }
                    if (Number(d.increase.total_value) > 0) {
                        rows.push({ ...d, type: 'Increase', qty: d.increase.total_qty, value: d.increase.total_value });
                    }
                });
            }

            return rows;
        },

        decreaseRows() {
            let rows = [];

            if (Object.values(this.monthData.month_wise_value_decrease).length) {
                Object.values(this.monthData.month_wise_value_decrease).forEach(d => {
                    if (Number(d.shift.total_value) > 0) {
                        rows.push({ ...d, type: 'Shift', qty: d.shift.total_qty, value: d.shift.total_value });
                    }
                    if (Number(d.decrease.total_value) > 0) {
                        rows.push({ ...d, type: 'Decrease', qty: d.decrease.total_qty, value: d.decrease.total_value });
                    }
                    if (Number(d.cancel.total_value) > 0) {
                        rows.push({ ...d, type: 'Cancel', qty: d.cancel.total_qty, value: d.cancel.total_value });
                    }
                });
            }

            return rows;
        }
    },


    methods: {
        showNote(po)
        {
            this.carryForwardMessage = po.prev_carry_forwarded == 'yes' && (po.actual_expected_dt !== po.prev_carry_forwarded_actual_expected_dt) ? 
                                                                `During system backup, this record was already carry-forwarded as the system data did not update on time. 
                                                                At that moment, the previous expected date was <b>${po.actual_expected_dt}</b>, 
                                                                whereas the actual previous expected date was <b>${po.prev_carry_forwarded_actual_expected_dt}</b>.` : '';
            this.noteModal = true;
        },
        shipmentStatus(po) {
            const { po_ex_fty, invoice_ex_factory_date } = po;

            if (!po_ex_fty || !invoice_ex_factory_date) return '';

            const poDate      = moment(po_ex_fty, 'YYYY-MM-DD');
            const invoiceDate = moment(invoice_ex_factory_date, 'YYYY-MM-DD');

            // return poDate.isAfter(invoiceDate) ? 'Early Shipment' : '';
            return poDate.isAfter(invoiceDate, 'month') ? 'Early Shipment' : '';
        },
        totalDays(po)
        {
            const currentDate = moment();
            let expectedDate = '';
            if(po.carry_forwarded === 'yes' || po.shipment_failed === 'yes')
            {
                if(po.bl_date)
                {
                     expectedDate = moment(po.bl_date, 'YYYY-MM-DD').add(Number(po.buyer_ageing||0), 'days').format('YYYY-MM-DD');
                }else if(po.invoice_ex_factory_date)
                {
                    expectedDate = moment(po.invoice_ex_factory_date, 'YYYY-MM-DD').add(Number(po.buyer_ageing||0), 'days').format('YYYY-MM-DD');
                }else if(po.po_ex_fty)
                {
                    expectedDate = moment(po.po_ex_fty, 'YYYY-MM-DD').add(Number(po.buyer_ageing||0), 'days').format('YYYY-MM-DD');
                }
                return  Math.abs(moment(currentDate).diff(moment(expectedDate), 'days'));
            }else{
                if(this.shipmentStatus(po) === 'Early Shipment')
                {
                    return  Math.abs(moment(po.invoice_ex_factory_date).diff(moment(po.po_ex_fty), 'days'));
                }
                return null;
            }

            
        },
        dateFormat(date)
        {
            return date ? moment(date).format('YYYY-MM-DD') : null;
        },
        highlighter(po){
            return po.rdt ? 'rdt' : (po.bl_date ? 'bl' : (po.invoice_ex_factory_date ? 'invoice' : 'po'));
        },
        increaseHighlighter(po)
        {
            let stage = '';
            if(po.rdt)
            {
                stage = 'rdt';
            }else if(po.bl_date)
            {
                stage = (po.prev_bl_date !== po.bl_date) || (!po.prev_bl_date && po.bl_date) ?  'bl' : '';
            }else if(po.invoice_ex_factory_date)
            {
                stage = (po.prev_invoice_ex_factory_date !== po.invoice_ex_factory_date) || (!po.prev_invoice_ex_factory_date && po.invoice_ex_factory_date) ?  'invoice' : '';
            }else if(po.po_ex_fty)
            {
                stage = (po.prev_po_ex_fty !== po.po_ex_fty) || (!po.prev_po_ex_fty && po.po_ex_fty) ?  'po' : '';
            }else{
                po.modification_status === 'yes' ? 'value' : '';
            }
            return stage;
        },
        monthYear(date)
        {
            return date ? moment(date).format('MMM-YYYY') : null;
        },
        showSummary(month)
        {
            this.showDetails = false;
            this.monthData = month;
            this.showSummaryData=true;
        },
        showDetailsModal(key,month,stage=null)
        {
            this.monthKey = moment(month, "MMM-YYYY").format("YYYY-MM");
            this.details_key = key;
            this.details_stage=stage;
            this.showDetails = true;
        },
        toMillion(value, decimals = 2)
        {
            if (!value) return '0.00' + suffix;
            return (value / 1000000).toFixed(decimals);
        },
        async fetchLogDates()
        {
            this.log_dates = [];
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
                    this.monthKey = null;
                    this.details_key = null;
                    this.details_stage=null;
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

<template>
    <div>
        <div class="row">
            <div class="col-sm-12 pt-0" id="printarea">
                <div class="panel">
                    <div class="panel-body" id="report-section pt-0">
                        <div class="headline">
                            <div class="row" style="width: 100%;">
                                <div class="col-sm-3 pt-0" style="width: 25%; float: left">
                                    <button type="button" class="btn btn-sm btn-primary"  @click="$parent.$parent.filterSectionToggle()"><i class="fa" :class="!$parent.$parent.filterSection ? 'fa-filter' : 'fa-times'" aria-hidden="true"></i></button>
                                    <button type="button" class="btn btn-sm btn-warning hidden-print"
                                        @click="printReport()" data-toggle="tooltip" data-placement="top" title=""
                                        data-original-title="Print Report" style="font-size: 14px">
                                        <i class="las la-print"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success hidden-print"
                                        @click="excelDownload()" data-toggle="tooltip" data-placement="top"
                                        title="Download Details" data-original-title="Excel Download"
                                        style="font-size: 14px">
                                        <i class="fa fa-file-excel-o"></i>
                                    </button>
                                </div>
                                <div class="col-sm-6 pt-0" style="width: 50%; float: left;text-align:center;">
                                    <h3 style="font-weight: bold; text-align: center;text-transform: capitalize;margin:0">
                                        {{ $parent.$parent.attributes.units.find(item => parseInt(item.hr_unit_id) === parseInt(fields.unit_id))?.hr_unit_name }}
                                    </h3>
                                    <h4 style="font-weight: bold; text-align: center;text-transform: capitalize;margin:0;">
                                        Color Wise Report
                                    </h4>
                                    <p style="font-weight: bold;margin:0;">Date: {{ dateFormat(fields.production_date) }}</p>
                                </div>
                                <div class="col-sm-3 pt-0" style="width: 25%; float: left;"></div>
                            </div>
                        </div>
                        <div class="table-responsive report-section-fixed" id="excelSection">
                            <table class="table table-bordered table-hover table-sm" border="1" cellpadding="5" id="example">
                                <thead>
                                    <tr class="sticky-head-top">
                                        <th style="font-size:10px;text-align: center;" class="bg-primary text-white custom-border" colspan="8"><b style="font-size:10px;">Order Information</b></th>
                                        <th style="font-size:10px;text-align: center;" class="bg-primary text-white custom-border" colspan="3"><b style="font-size:10px;">Cutting</b></th>
                                        <th style="font-size:10px;text-align: center;" class="bg-primary text-white custom-border" colspan="3"><b style="font-size:10px;">Input</b></th>
                                        <th style="font-size:10px;text-align: center;" class="bg-primary text-white custom-border" colspan="3"><b style="font-size:10px;">Sewing</b></th>
                                        <th style="font-size:10px;text-align: center;" class="bg-primary text-white custom-border" colspan="6"><b style="font-size:10px;">Washing</b></th>
                                        <th style="font-size:10px;text-align: center;" class="bg-primary text-white custom-border" colspan="3"><b style="font-size:10px;">Finishing</b></th>
                                    </tr>
                                    <tr class="sticky-head-bottom">
                                        <th style="font-size:10px;text-align: center;width: 100px;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Buyer</b></th>
                                        <th style="font-size:10px;text-align: center;width: 120px;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Style</b></th>
                                        <th style="font-size:10px;text-align: center;width: 100px;" class="bg-primary text-white custom-border"><b style="font-size:10px;">MBM NO</b></th>
                                        <th style="font-size:10px;text-align: center;width: 100px;" class="bg-primary text-white custom-border"><b style="font-size:10px;">PO NO</b></th>
                                        <th style="font-size:10px;text-align: center;width: 100px;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Color</b></th>

                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Order Qty</b></th>
                                        <th style="font-size:10px;text-align: center;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Plan Qty</b></th>
                                        <th style="font-size:10px;text-align: center;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Plan %</b></th>

                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Cutting Day</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Cutting Total</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Cutting %</b></th>

                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Input Day</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Input Total</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Input Bal.</b></th>

                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Sewing Day</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Sewing Total</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Sewing WIP</b></th>

                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Day Wash<br>Sent</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Total Wash<br> Sent</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Sent to <br>Wash WIP</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Washing Recv<br> Day</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Washing Recv<br> Total</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Wash Recv<br> WIP</b></th>

                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Finishing Day</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Finishing Total</b></th>
                                        <th style="font-size:10px;text-align: center;white-space: nowrap;" class="bg-primary text-white custom-border"><b style="font-size:10px;">Finishing WIP</b></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="result_data.length > 0">
                                            <template v-for="(buyer,i) in result_data">
                                                <template v-for="(style,j) in buyer.styles">
                                                    <template v-for="(order,k) in style.orders">
                                                        <tr v-for="(po,l) in order.po_list" :key="i+'_'+j+'_'+k+'_'+l">
                                                            <td v-if="l === 0 && k === 0 && j === 0" :rowspan="parseInt(buyer.total_row)+parseInt(buyer.total_style)" style="font-size:10px;text-align: center;vertical-align: top;width: 100px;">{{ buyer.b_shortname }}</td>
                                                            <td v-if="l === 0 && k === 0" :rowspan="parseInt(style.total_row)" style="font-size:10px;text-align: center;vertical-align: top;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;width: 120px;">{{ style.stl_no }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;width: 100px;">{{ order.order_no }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;width: 100px;">{{ po.po_no }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;width: 100px;">{{ po.clr_name }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;">{{ po.po_qty }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;">{{ po.plan_qty }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;">{{ po.plan_pct }}%</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #DEF5E5;">{{ po.cutting_out }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #DEF5E5;">{{ po.total_cutting_out }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #DEF5E5;">{{ po.cutting_pct }}%</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #FFFFD2;">{{ po.sewing_in }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #FFFFD2;">{{ po.total_sewing_in }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #FFFFD2;">{{ po.sewing_in_wip }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #eff7f8;">{{ po.sewing_out }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #eff7f8;">{{ po.total_sewing_out }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #eff7f8;">{{ po.sewing_out_wip }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #E3FCBF;">{{ po.wash_in }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #E3FCBF;">{{ po.total_wash_in }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #E3FCBF;">{{ po.wash_in_wip }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #E3FCBF;">{{ po.wash_out }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #E3FCBF;">{{ po.total_wash_out }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #E3FCBF;">{{ po.wash_out_wip }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #ccf3ff;">{{ po.finish_out }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #ccf3ff;">{{ po.total_finish }}</td>
                                                            <td style="font-size:10px;text-align: center;vertical-align: top;background: #ccf3ff;">{{ po.finish_wip }}</td>
                                                        </tr>
                                                        <!-- <tr :key="i+'_'+j+'_'+k">
                                                            <td colspan="3" style="text-align: left;"><b>{{ order.order_no }} Total</b></td>
                                                            <td style="text-align: center;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.po_qty||0),0) }}</b></td>
                                                            <td style="text-align: center;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.plan_qty||0),0) }}</b></td>
                                                            <td style="text-align: center;"><b>{{ Math.round(order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.plan_pct||0),0)/order.total_row) }}%</b></td>
                                                            <td style="text-align: center;background: #DEF5E5;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.cutting_out||0),0) }}</b></td>
                                                            <td style="text-align: center;background: #DEF5E5;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.total_cutting_out||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #DEF5E5;"><b>{{ parseFloat(order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.cutting_pct||0),0)/order.total_row).toFixed(2) }}%</b></td>
                                                            <td style="text-align: center;background: #FFFFD2"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.sewing_in||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #FFFFD2"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.total_sewing_in||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #FFFFD2"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.sewing_in_wip||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #eff7f8;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.sewing_out||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #eff7f8;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.total_sewing_out||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #eff7f8;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.sewing_out_wip||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #E3FCBF;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.wash_in||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #E3FCBF;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.total_wash_in||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #E3FCBF;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.wash_in_wip||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #E3FCBF;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.wash_out||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #E3FCBF;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.total_wash_out||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #E3FCBF;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.wash_out_wip||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #ccf3ff;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.finish_out||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #ccf3ff;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.total_finish||0),0)  }}</b></td>
                                                            <td style="text-align: center;background: #ccf3ff;"><b>{{ order.po_list.reduce((total,po) => parseFloat(total) + parseFloat(po.finish_wip||0),0)  }}</b></td>
                                                        </tr> -->
                                                    </template>
                                                    <tr :key="i+'_'+j">
                                                        <td colspan="4" style="font-size:10px;text-align: left;"><b style="font-size:10px;">{{ style.stl_no }} Total</b></td>
                                                        <td style="font-size:10px;text-align: center;"><b style="font-size:10px;">{{ style.total.order_qty }}</b></td>
                                                        <td style="font-size:10px;text-align: center;"><b style="font-size:10px;">{{ style.total.plan_qty }}</b></td>
                                                        <td style="font-size:10px;text-align: center;"><b style="font-size:10px;">{{ stylePlanPct(style) }}%</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #DEF5E5;"><b style="font-size:10px;">{{ style.total.cutting_out }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #DEF5E5;"><b style="font-size:10px;">{{ style.total.total_cutting_out }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #DEF5E5;"><b style="font-size:10px;">{{ styleCuttingPct(style) }}%</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #FFFFD2;"><b style="font-size:10px;">{{ style.total.sewing_in }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #FFFFD2;"><b style="font-size:10px;">{{ style.total.total_sewing_in }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #FFFFD2;"><b style="font-size:10px;">{{ style.total.sewing_in_wip }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #eff7f8;"><b style="font-size:10px;">{{ style.total.sewing_out }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #eff7f8;"><b style="font-size:10px;">{{ style.total.total_sewing_out }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #eff7f8;"><b style="font-size:10px;">{{ style.total.sewing_out_wip }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ style.total.wash_in }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ style.total.total_wash_in }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ style.total.wash_in_wip }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ style.total.wash_out }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ style.total.total_wash_out }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ style.total.wash_out_wip }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #ccf3ff;"><b style="font-size:10px;">{{ style.total.finish_out }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #ccf3ff;"><b style="font-size:10px;">{{ style.total.total_finish }}</b></td>
                                                        <td style="font-size:10px;text-align: center;background: #ccf3ff;"><b style="font-size:10px;">{{ style.total.finish_wip }}</b></td>
                                                    </tr>
                                                </template>
                                                <tr :key="i">
                                                    <td colspan="5" style="font-size:10px;text-align: left;"><b style="font-size:10px;">{{ buyer.b_shortname }} Total</b></td>
                                                    <td style="font-size:10px;text-align: center;"><b style="font-size:10px;">{{ buyer.total.order_qty }}</b></td>
                                                    <td style="font-size:10px;text-align: center;"><b style="font-size:10px;">{{ buyer.total.plan_qty }}</b></td>
                                                    <td style="font-size:10px;text-align: center;"><b style="font-size:10px;">{{ buyerPlanPct(buyer) }}%</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #DEF5E5;"><b style="font-size:10px;">{{ buyer.total.cutting_out }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #DEF5E5;"><b style="font-size:10px;">{{ buyer.total.total_cutting_out }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #DEF5E5;"><b style="font-size:10px;">{{ buyerCuttingPct(buyer) }}%</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #FFFFD2;"><b style="font-size:10px;">{{ buyer.total.sewing_in }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #FFFFD2;"><b style="font-size:10px;">{{ buyer.total.total_sewing_in }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #FFFFD2;"><b style="font-size:10px;">{{ buyer.total.sewing_in_wip }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #eff7f8;"><b style="font-size:10px;">{{ buyer.total.sewing_out }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #eff7f8;"><b style="font-size:10px;">{{ buyer.total.total_sewing_out }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #eff7f8;"><b style="font-size:10px;">{{ buyer.total.sewing_out_wip }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ buyer.total.wash_in }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ buyer.total.total_wash_in }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ buyer.total.wash_in_wip }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ buyer.total.wash_out }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ buyer.total.total_wash_out }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ buyer.total.wash_out_wip }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #ccf3ff;"><b style="font-size:10px;">{{ buyer.total.finish_out }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #ccf3ff;"><b style="font-size:10px;">{{ buyer.total.total_finish }}</b></td>
                                                    <td style="font-size:10px;text-align: center;background: #ccf3ff;"><b style="font-size:10px;">{{ buyer.total.finish_wip }}</b></td>
                                                </tr>
                                            </template>
                                            <tr class="sticky-footer">
                                                <td colspan="5" style="font-size:10px;text-align: left;background: white;"><b style="font-size:10px;">Grand Total</b></td>
                                                <td style="font-size:10px;text-align: center;background: white;"><b style="font-size:10px;">{{ totalOrderQty }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: white;"><b style="font-size:10px;">{{ totalPlanQty }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: white;"><b style="font-size:10px;">{{totalPlanPct}}%</b></td>
                                                <td style="font-size:10px;text-align: center;background: #DEF5E5;"><b style="font-size:10px;">{{ cutting }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #DEF5E5;"><b style="font-size:10px;">{{ totalCutting }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #DEF5E5;"><b style="font-size:10px;">{{ totalCuttingPct }}%</b></td>
                                                <td style="font-size:10px;text-align: center;background: #FFFFD2;"><b style="font-size:10px;">{{ sewingIn }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #FFFFD2;"><b style="font-size:10px;">{{ totalSewingIn }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #FFFFD2;"><b style="font-size:10px;">{{ totalSewingInWIP }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #eff7f8;"><b style="font-size:10px;">{{ sewingOut }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #eff7f8;"><b style="font-size:10px;">{{ totalSewingOut }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #eff7f8;"><b style="font-size:10px;">{{ totalSewingOutWIP }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ washIn }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ totalWashIn }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ totalWashInWIP }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ washOut }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ totalWashOut }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #E3FCBF;"><b style="font-size:10px;">{{ totalWashOutWIP }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #ccf3ff;"><b style="font-size:10px;">{{ finishOut }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #ccf3ff;"><b style="font-size:10px;">{{ totalFinishOut }}</b></td>
                                                <td style="font-size:10px;text-align: center;background: #ccf3ff;"><b style="font-size:10px;">{{ totalFinishWIP }}</b></td>
                                            </tr>
                                    </template>
                                    <template v-else>
                                        <tr><td style="text-align:center;" colspan="26">No Data Found</td></tr>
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
import moment from "moment";
export default {
    name: "ColorWiseReport",
    components: {
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
        };
    },
    props: ['fields', 'result_data'],

    computed: {

        reportName() {
            return this.fields.report_type.replace(/(?:_)/g, " ");
        },
        totalOrderQty()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.po_qty||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalPlanQty()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.plan_qty||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        cutting()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.cutting_out||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalCutting()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.total_cutting_out||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        sewingIn()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.sewing_in||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalSewingIn()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.total_sewing_in||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalSewingInWIP()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.sewing_in_wip||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        sewingOut()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.sewing_out||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalSewingOut()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.total_sewing_out||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalSewingOutWIP()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.sewing_out_wip||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        washIn()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.wash_in||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalWashIn()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.total_wash_in||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalWashInWIP()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.wash_in_wip||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        washOut()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.wash_out||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalWashOut()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.total_wash_out||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalWashOutWIP()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.wash_out_wip||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        finishOut()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.finish_out||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalFinishOut()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.total_finish||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalFinishWIP()
        {
            let totalQty = 0;
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalQty += parseInt(po.finish_wip||0);
                        });
                    });
                });
            });
            return totalQty;
        },
        totalPlanPct()
        {
            let [totalPct,totalPo] = [0,0];
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalPct += parseInt(po.plan_pct||0);
                            totalPo++;
                        });
                    });
                });
            });
            return totalPct > 0 && totalPo > 0 ? Math.round(totalPct/totalPo) : 0;
        },
        totalCuttingPct()
        {
            let [totalPct,totalPo] = [0,0];
            this.result_data.forEach(buyer => {
                buyer.styles.forEach(style => {
                    style.orders.forEach(order => {
                        order.po_list.forEach(po => {
                            totalPct += parseFloat(po.cutting_pct||0);
                            totalPo++;
                        });
                    });
                });
            });
            return totalPct > 0 && totalPo > 0 ? parseFloat(totalPct/totalPo).toFixed(2) : 0;
        },
    },

    methods: {
        stylePlanPct(style)
        {
            let [totalPct,totalPo] = [0,0];
            style.orders.forEach(order => {
                order.po_list.forEach(po => {
                    totalPct += parseInt(po.plan_pct||0);
                    totalPo++;
                });
            });
            return totalPct > 0 && totalPo > 0 ? Math.round(totalPct/totalPo) : 0;
        },
        styleCuttingPct(style)
        {
            let [totalPct,totalPo] = [0,0];
            style.orders.forEach(order => {
                order.po_list.forEach(po => {
                    totalPct += parseFloat(po.cutting_pct||0);
                    totalPo++;
                });
            });
            return totalPct > 0 && totalPo > 0 ? parseFloat(totalPct/totalPo).toFixed(2) : 0;
        },
        buyerPlanPct(buyer)
        {
            let [totalPct,totalPo] = [0,0];
            buyer.styles.forEach(style => {
                style.orders.forEach(order => {
                    order.po_list.forEach(po => {
                        totalPct += parseInt(po.plan_pct||0);
                        totalPo++;
                    });
                });
            });
            return totalPct > 0 && totalPo > 0 ? Math.round(totalPct/totalPo) : 0;
        },
        buyerCuttingPct(buyer)
        {
            let [totalPct,totalPo] = [0,0];
            buyer.styles.forEach(style => {
                style.orders.forEach(order => {
                    order.po_list.forEach(po => {
                        totalPct += parseFloat(po.cutting_pct||0);
                        totalPo++;
                    });
                });
            });
            return totalPct > 0 && totalPo > 0 ? parseFloat(totalPct/totalPo).toFixed(2) : 0;
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#excelSection").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "color-wise-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        printReport()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("printarea"));
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        }
    },
};
</script>
<style scoped>

.empty-cell {
    border: none;
    background: white;
}
.total {
    background: yellow;
}
.delivery_date {
    width: 100px !important;
}
.custom-control-label {
    min-width: 45px;
}

.report-section-fixed {
    height: calc(100vh - 185px);
    overflow: auto;
    top: 0;
}

.cash-incentive-section{
    overflow: auto;
    top: 0;
    max-height: 500px;
}

#report-section table thead tr th {
    position: sticky;
    top: 0;
    border-bottom: 1px solid #ccc;
}
.sticky-head {
    position: sticky;
    top: 0;
    background: white;
}
.sticky-head2 {
    position: sticky;
    top: 25px;
    background: white;
}
.sticky-head4 {
    position: sticky;
    top: 29px;
    background: white;
}
.sticky-head3 {
    position: sticky;
    top: 50px;
    background: white;
}
.sticky-footer {
    position: sticky;
    bottom: 0px;
    left:0px;
}

#printArea table thead tr th {
    border-bottom: none !important;
}
.custom-control {
    padding-top: 4px;
}

.table-warning {
    background-color: #fff271;
}
.table-danger {
    background-color: #ff7775;
}
.table-success {
    background-color: #4ac223;
}
@media print {
    .text-block {
        white-space: nowrap !important;
        width: 80px !important;
    }
    .total {
        background: yellow;
    }
    .delivery_date {
        width: 100px !important;
    }
    .empty-cell {
        border: none;
    }
}
.text-block {
    white-space: nowrap;
    width: 80px;
}
.text-block-extra {
    width: 200px;
}
.bg-yellow {
    background: yellow;
}
.modal {
    background: rgba(0, 0, 0, 0.5) !important;
}
.icon-input {
    margin-bottom: 10px;
    position: relative;
    float: right;
}
.icon-input i {
    position: absolute;
    top: 0;
    right: 0px;
    width: 30px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 0 6px 6px 0;
    color: white;
}
.fund-report td{
    white-space:nowrap;
}
.hover-bg:hover{
    background: rgb(255,255,0,0.5);
    cursor: pointer;
}
.nav-pills .nav-link {
    color: #089bab;
    background: #ceebee;
    border-radius: 25px;
}
.nav-pills .nav-link.active, .nav-pills .show>.nav-link,.nav-pills .nav-link:hover {
    color: #ffffff;
    background: #099fb0;
    border-radius: 25px;
    box-shadow: 0px 0px 5px rgba(0,0,0,0.5);
}
.table-footer{
    position: sticky;
    bottom: -10px;
    z-index: 99;
}
.sticky-head-top{
    position: sticky;
    top: 0;
    z-index:999;
    border-bottom: 1px solid #09a1b1 !important;
    border-top: 1px solid #09a1b1 !important;
    border-left: 1px solid #09a1b1 !important;
    border-right: 1px solid #09a1b1 !important;
}
.sticky-head-bottom{
    position: sticky;
    top: 28px;
    z-index:999;
    border-bottom: 1px solid #09a1b1 !important;
    border-top: 1px solid #09a1b1 !important;
    border-left: 1px solid #09a1b1 !important;
    border-right: 1px solid #09a1b1 !important;
}
.sticky-footer{
    position: sticky;
    bottom:0;
    z-index: 999;
    background: #099fb0;
}
.custom-border{
    border-bottom: 1px solid #09a1b1 !important;
    border-top: 1px solid #09a1b1 !important;
    border-left: 1px solid #09a1b1 !important;
    border-right: 1px solid #09a1b1 !important;
}

</style>

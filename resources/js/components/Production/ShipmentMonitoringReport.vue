<template>
    <div>
        <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header d-flex py-0">
                            <div class="col-4 d-flex">
                                <a class="view prev_btn-job"  @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal"
                                    data-placement="top" title="" data-original-title="Back to List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="ml-3 font-weight-bold modal-head-mobile">Shipment Monitoring</h5>
                            </div>
                            <div class="col-8 text-right">
                                <a class="btn btn-sm btn-dark mr-3" @click="previewShipData">
                                    <i class="fa fa-eye"></i> Preview
                                </a>
                                &nbsp; &nbsp; &nbsp; &nbsp;
                                <button v-if="!edit" type="button" class="btn btn-sm btn-info hidden-print"
                                    @click="edit=true" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Edit Data" style="font-size: 14px">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button v-if="edit" type="button" class="btn btn-sm btn-primary hidden-print"
                                    @click="saveData()" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Save Data" style="font-size: 14px" :disabled="btnLoader">
                                    <i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-save'"></i> Save
                                </button>
                                <button type="button" class="btn btn-sm btn-warning hidden-print"
                                    @click="printReport()" data-toggle="tooltip" data-placement="top" title=""
                                    data-original-title="Print Report" style="font-size: 14px">
                                    <i class="las la-print"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-success hidden-print"
                                    @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                    data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                </button>
                            </div>
                    </div>
                    <div class="modal-body" id="printarea">
                        <div class="row px-3" v-if="loader">
                            <div class="col">
                                <div class="panel">
                                    <div class="panel-body pt-5">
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
                            </div>
                        </div>
                        <div class="row" v-else>
                            <div class="col-sm-12 p-2">
                                <div class="row pt-2">
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="search.b_id" :options="$parent.buyers"
                                                label="b_shortname" :reduce="(buyer) => buyer.b_id" id="buyer" placeholder="Choose Buyer...">
                                            </v-select>
                                            <label for="buyer">Buyer</label>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="search.style_no" id="style" class="form-control" />
                                            <label for="style">Style</label>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="search.order_no" id="order" class="form-control" />
                                            <label for="order">Order</label>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="search.po_no" id="po" class="form-control" />
                                            <label for="po">PO NO</label>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <input type="text" v-model="search.clr_name" id="color" class="form-control" />
                                            <label for="color">Color</label>
                                        </div>
                                    </div>
                                    <div class="col pb-0">
                                        <div class="form-group has-float-label">
                                            <label>Order Delivery Date</label>
                                            <div class="custom-input-div">
                                                <input class="form-control float-right" id="from_date" type="date" placeholder="From..." v-model="search.order_from_delivery_date" style="width:115px;height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                                <input class="form-control float-right" id="to_date" type="date" placeholder="To..." v-model="search.order_to_delivery_date" style="width:115px;height: 28px !important;margin-top: 5px;"  />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col pb-0">
                                        <div class="form-group has-float-label">
                                            <label>PO Ex-Fty Date</label>
                                            <div class="custom-input-div">
                                                <input class="form-control float-right" id="po_from_ex_fty" type="date" placeholder="From..." v-model="search.po_from_ex_fty" style="width:115px;height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                                <input class="form-control float-right" id="po_to_ex_fty" type="date" placeholder="To..." v-model="search.po_to_ex_fty" style="width:115px;height: 28px !important;margin-top: 5px;"  />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="form-group has-float-label">
                                            <button type="button" class="btn btn-sm btn-outline-danger" title="Reset All" @click="resetAll"><i class="fa fa-refresh"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 p-2">
                                <div class="panel">
                                    <div class="panel-body p-0" id="report-section">
                                        <div class="report-section-fixed pb-0">
                                            <table class="table table-sm table-bordered w-100 custom-table" border="1">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Sl</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Buyer</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Style</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Order No.</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Order Month</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Type</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Delivery Date</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Order Qty</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">PO No.</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Color</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">PO Ex-Fty</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">PO Qty</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Split PO</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Split PO Qty</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Cutting</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Sewing</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Wash</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Finishing</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Packing</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Shipped</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Short/Excess</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Shipped (%)</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Audit</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Inspection Dt.</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Actual Shipped Dt.</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Pack Quantity/<br>Scan Complete Qty</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td style="background-color: #c7eed8;" colspan="11"><strong style="font-size:14px;">Running Week {{ report_data.current_week_data.week_no }} ({{ report_data.current_week_data.start+' To '+report_data.current_week_data.end }})</strong></td>
                                                        <td style="text-align: center;background-color: #c7eed8;"><strong>{{ currentWeekTotalPoQty(report_data.current_week_data,'all') }}</strong></td>
                                                        <td colspan="2" style="background-color: #c7eed8;"></td>
                                                        <td style="text-align: center;background-color: #c7eed8;"><strong>{{ currentWeekTotalCutting(report_data.current_week_data,'all') }}</strong></td>
                                                        <td style="text-align: center;background-color: #c7eed8;"><strong>{{ currentWeekTotalSewing(report_data.current_week_data,'all') }}</strong></td>
                                                        <td style="text-align: center;background-color: #c7eed8;"><strong>{{ currentWeekTotalWash(report_data.current_week_data,'all') }}</strong></td>
                                                        <td style="text-align: center;background-color: #c7eed8;"><strong>{{ currentWeekTotalFinishing(report_data.current_week_data,'all') }}</strong></td>
                                                        <td style="text-align: center;background-color: #c7eed8;"><strong>{{ currentWeekTotalPacking(report_data.current_week_data,'all') }}</strong></td>
                                                        <td style="text-align: center;background-color: #c7eed8;"><strong>{{ currentWeekTotalShipped(report_data.current_week_data,'all') }}</strong></td>
                                                        <td style="text-align: center;background-color: #c7eed8;"><strong :style="{color: currentWeekTotalShortAccess(report_data.current_week_data,'all') < 0 ? 'red' : ''}">{{ currentWeekTotalShortAccess(report_data.current_week_data,'all') }}</strong></td>
                                                        <td style="text-align: center;background-color: #c7eed8;"><strong>{{ currentWeekTotalShippedPct(report_data.current_week_data,'all') }}%</strong></td>
                                                        <td colspan="4" style="background-color: #c7eed8;"></td>
                                                    </tr>
                                                    <template v-if="(report_data.current_week_data.po_list?.audited || []).length > 0">
                                                        
                                                        <tr>
                                                            <td colspan="11" style="background-color: #daffda;">
                                                                <strong style="font-size:14px;">
                                                                     <i class="fa hidden-print cursor-pointer fs-18 mr-3"
                                                                            :class="audit_po_list ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                            @click="audit_po_list = !audit_po_list"></i>
                                                                    Audit Complete
                                                                </strong>
                                                            </td>
                                                            <td style="text-align: center;background-color: #daffda;"><strong>{{ currentWeekTotalPoQty(report_data.current_week_data,'audited') }}</strong></td>
                                                            <td colspan="2" style="background-color: #daffda;"></td>
                                                            <td style="text-align: center;background-color: #daffda;"><strong>{{ currentWeekTotalCutting(report_data.current_week_data,'audited') }}</strong></td>
                                                            <td style="text-align: center;background-color: #daffda;"><strong>{{ currentWeekTotalSewing(report_data.current_week_data,'audited') }}</strong></td>
                                                            <td style="text-align: center;background-color: #daffda;"><strong>{{ currentWeekTotalWash(report_data.current_week_data,'audited') }}</strong></td>
                                                            <td style="text-align: center;background-color: #daffda;"><strong>{{ currentWeekTotalFinishing(report_data.current_week_data,'audited') }}</strong></td>
                                                            <td style="text-align: center;background-color: #daffda;"><strong>{{ currentWeekTotalPacking(report_data.current_week_data,'audited') }}</strong></td>
                                                            <td style="text-align: center;background-color: #daffda;"><strong>{{ currentWeekTotalShipped(report_data.current_week_data,'audited') }}</strong></td>
                                                            <td style="text-align: center;background-color: #daffda;"><strong :style="{color: currentWeekTotalShortAccess(report_data.current_week_data,'audited') < 0 ? 'red' : ''}">{{ currentWeekTotalShortAccess(report_data.current_week_data,'audited') }}</strong></td>
                                                            <td style="text-align: center;background-color: #daffda;"><strong>{{ currentWeekTotalShippedPct(report_data.current_week_data,'audited') }}%</strong></td>
                                                            <td colspan="4" style="background-color: #daffda;"></td>
                                                        </tr>
                                                        <tr  v-show="audit_po_list" v-for="(po,j) in (report_data.current_week_data.po_list?.audited || [])" :key="i+'_'+j+'_audited'">
                                                            <td style="text-align: center;">{{ j+1 }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ po.b_name }}</td>
                                                            <td style="text-align: center;overflow: hidden;text-overflow: ellipsis;max-width: 150px;white-space: nowrap;" :title="po.stl_no">{{ po.stl_no }}</td>
                                                            <td style="text-align: center;">{{ po.order_code }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ months[parseInt(po.order_month) - 1]+'-'+po.order_year }}</td>
                                                            <td style="text-align: center;">{{ po.order_type }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ po.order_delivery_date }}</td>
                                                            <td style="text-align: center;">{{ po.order_qty }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 180px;">{{ po.clr_name }}</td>
                                                            <td style="text-align: center;white-space: nowrap;background: #daffda;">{{ po.po_ex_fty }}</td>
                                                            <td style="text-align: center;">{{ po.po_qty }}</td>
                                                            <td style="text-align: center;">{{ po.ref_po_no }}</td>
                                                            <td style="text-align: center;">{{ po.ref_po_qty }}</td>
                                                            <td style="text-align: center;">{{ po.cutting }}</td>
                                                            <td style="text-align: center;">{{ po.sewing }}</td>
                                                            <td style="text-align: center;">{{ po.wash }}</td>
                                                            <td style="text-align: center;">{{ po.finishing }}</td>
                                                            <td style="text-align: center;">{{ po.packing }}</td>
                                                            <td style="text-align: center;">{{ po.shipped }}</td>
                                                            <td style="text-align: center;" :style="parseFloat(po.short_excess) < 0 ? 'color:red;' : ''">{{ po.short_excess }}</td>
                                                            <td style="text-align: center;">{{ po.shipped_pct }}%</td>
                                                            <td style="text-align: center;">Yes</td>
                                                            <!-- <td style="text-align: center;">{{ po.inspection_date }}</td> -->
                                                            <!-- <td style="text-align: center;">{{ po.actual_shipped_date }}</td> -->
                                                            <td style="text-align: center;">
                                                                <template v-if="!edit">{{ po.inspection_date }}</template>
                                                                <template v-else>
                                                                    <input type="date" class="form-control" v-model="po.inspection_date" />
                                                                </template>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <template v-if="!edit">{{ po.actual_shipped_date }}</template>
                                                                <template v-else>
                                                                    <input type="date" class="form-control" v-model="po.actual_shipped_date" />
                                                                </template>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <template v-if="!edit">{{ po.scan_qty }}</template>
                                                                <template v-else>
                                                                    <input type="text" class="form-control" v-model="po.scan_qty" />
                                                                </template>
                                                            </td>
                                                            
                                                        </tr>
                                                    </template>
                                                    <template v-if="(report_data.current_week_data.po_list?.non_audited || []).length > 0">
                                                        <tr>
                                                            <td colspan="11" style="background-color: bisque;">
                                                                <strong style="font-size:14px;">
                                                                     <i class="fa hidden-print cursor-pointer fs-18 mr-3"
                                                                            :class="non_audit_po_list ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                            @click="non_audit_po_list = !non_audit_po_list"></i>
                                                                    Audit Pending
                                                                </strong>
                                                            </td>
                                                            <td style="text-align: center;background-color: bisque;"><strong>{{ currentWeekNonAuditedTotalPoQty }}</strong></td>
                                                            <td colspan="2" style="background-color: bisque;"></td>
                                                            <td style="text-align: center;background-color: bisque;"><strong>{{ currentWeekNonAuditedTotalCutting }}</strong></td>
                                                            <td style="text-align: center;background-color: bisque;"><strong>{{ currentWeekNonAuditedTotalSewing }}</strong></td>
                                                            <td style="text-align: center;background-color: bisque;"><strong>{{ currentWeekNonAuditedTotalWash }}</strong></td>
                                                            <td style="text-align: center;background-color: bisque;"><strong>{{ currentWeekNonAuditedTotalFinishing }}</strong></td>
                                                            <td style="text-align: center;background-color: bisque;"><strong>{{ currentWeekNonAuditedTotalPacking }}</strong></td>
                                                            <td style="text-align: center;background-color: bisque;"><strong>{{ currentWeekNonAuditedTotalShipped }}</strong></td>
                                                            <td style="text-align: center;background-color: bisque;"><strong :style="{color: currentWeekNonAuditedTotalShortAccess < 0 ? 'red' : ''}">{{ currentWeekNonAuditedTotalShortAccess }}</strong></td>
                                                            <td style="text-align: center;background-color: bisque;"><strong>{{ currentWeekNonAuditedTotalShippedPct }}%</strong></td>
                                                            <td colspan="4" style="background-color: bisque;"></td>
                                                        </tr>
                                                        <tr v-show="non_audit_po_list" v-for="(po,j) in currentWeekNonAditPoList" :key="i+'_'+j+'_non_audited'">
                                                            <td style="text-align: center;">{{ j+1 }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ po.b_name }}</td>
                                                            <td style="text-align: center;overflow: hidden;text-overflow: ellipsis;max-width: 150px;white-space: nowrap;" :title="po.stl_no">{{ po.stl_no }}</td>
                                                            <td style="text-align: center;">{{ po.order_code }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ months[parseInt(po.order_month) - 1]+'-'+po.order_year }}</td>
                                                            <td style="text-align: center;">{{ po.order_type }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ po.order_delivery_date }}</td>
                                                            <td style="text-align: center;">{{ po.order_qty }}</td>
                                                            <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 180px;">{{ po.clr_name }}</td>
                                                            <td style="text-align: center;white-space: nowrap;background: #daffda;">{{ po.po_ex_fty }}</td>
                                                            <td style="text-align: center;">{{ po.po_qty }}</td>
                                                            <td style="text-align: center;">{{ po.ref_po_no }}</td>
                                                            <td style="text-align: center;">{{ po.ref_po_qty }}</td>
                                                            <td style="text-align: center;">{{ po.cutting }}</td>
                                                            <td style="text-align: center;">{{ po.sewing }}</td>
                                                            <td style="text-align: center;">{{ po.wash }}</td>
                                                            <td style="text-align: center;">{{ po.finishing }}</td>
                                                            <td style="text-align: center;">{{ po.packing }}</td>
                                                            <td style="text-align: center;">{{ po.shipped }}</td>
                                                            <td style="text-align: center;" :style="parseFloat(po.short_excess) < 0 ? 'color:red;' : ''">{{ po.short_excess }}</td>
                                                            <td style="text-align: center;">{{ po.shipped_pct }}%</td>
                                                            <td style="text-align: center;">
                                                                <input v-if="edit" type="checkbox" @change="e => setChecked(po, e.target.checked)" :checked="parseInt(po.audit_status) === 2 ? true : false" />
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <template v-if="!edit">{{ po.inspection_date }}</template>
                                                                <template v-else>
                                                                    <input type="date" class="form-control" v-model="po.inspection_date" />
                                                                </template>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <template v-if="!edit">{{ po.actual_shipped_date }}</template>
                                                                <template v-else>
                                                                    <input type="date" class="form-control" v-model="po.actual_shipped_date" />
                                                                </template>
                                                            </td>
                                                            <td style="text-align: center;">
                                                                <template v-if="!edit">{{ po.scan_qty }}</template>
                                                                <template v-else>
                                                                    <input type="text" class="form-control" v-model="po.scan_qty" />
                                                                </template>
                                                            </td>
                                                            
                                                        </tr>
                                                    </template>
                                                    <!-- Start :: Upcoming Week -->
                                                    <template v-if="report_data.next_week_data.length > 0">
                                                        <tr><td colspan="26" style="background-color: #b5edff;"><strong style="font-size:14px;">Upcoming Week</strong></td></tr>
                                                        <template v-for="(week,i) in report_data.next_week_data">
                                                            <tr :key="`${i}_week`">
                                                                <td style="background-color: #fffacc;" colspan="8">
                                                                    <strong style="font-size:14px;">
                                                                        <i class="fa hidden-print cursor-pointer fs-18 mr-3"
                                                                            :class="week.expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                            @click="week.expand = !week.expand"></i>
                                                                        Week {{ week.week_no }} ({{ week.start+' To '+week.end }})
                                                                    </strong>
                                                                </td>
                                                                <td style="background-color: #fffacc;" colspan="3">
                                                                    <strong style="font-size:14px;">
                                                                        Shipment Balance - {{ week.non_ship_qty }}
                                                                    </strong>
                                                                </td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalPoQty(week) }}</strong></td>
                                                                <td colspan="2" style="background-color: #fffacc;"></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalCutting(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalSewing(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalWash(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalFinishing(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalPacking(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalShipped(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong :style="{color: weekTotalShortAccess(week) < 0 ? 'red' : ''}">{{ weekTotalShortAccess(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalShippedPct(week) }}%</strong></td>
                                                                <td colspan="4" style="background-color: #fffacc;"></td>
                                                            </tr>
                                                            <tr v-show="week.expand" v-for="(po,j) in week.po_list" :key="i+'_'+j">
                                                                <td style="text-align: center;">{{ j+1 }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ po.b_name }}</td>
                                                                <td style="text-align: center;overflow: hidden;text-overflow: ellipsis;max-width: 150px;white-space: nowrap;" :title="po.stl_no">{{ po.stl_no }}</td>
                                                                <td style="text-align: center;">{{ po.order_code }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ months[parseInt(po.order_month) - 1]+'-'+po.order_year }}</td>
                                                                <td style="text-align: center;">{{ po.order_type }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ po.order_delivery_date }}</td>
                                                                <td style="text-align: center;">{{ po.order_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                                                <td style="text-align: center;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 180px;">{{ po.clr_name }}</td>
                                                                <td style="text-align: center;white-space: nowrap;background: #daffda;">{{ po.po_ex_fty }}</td>
                                                                <td style="text-align: center;">{{ po.po_qty }}</td>
                                                                <td style="text-align: center;">{{ po.ref_po_no }}</td>
                                                                <td style="text-align: center;">{{ po.ref_po_qty }}</td>
                                                                <td style="text-align: center;">{{ po.cutting }}</td>
                                                                <td style="text-align: center;">{{ po.sewing }}</td>
                                                                <td style="text-align: center;">{{ po.wash }}</td>
                                                                <td style="text-align: center;">{{ po.finishing }}</td>
                                                                <td style="text-align: center;">{{ po.packing }}</td>
                                                                <td style="text-align: center;">{{ po.shipped }}</td>
                                                                <td style="text-align: center;" :style="parseFloat(po.short_excess) < 0 ? 'color:red;' : ''">{{ po.short_excess }}</td>
                                                                <td style="text-align: center;">{{ po.shipped_pct }}%</td>
                                                                <td style="text-align: center;">
                                                                    <input v-if="edit" type="checkbox" @change="e => setChecked(po, e.target.checked)" :checked="parseInt(po.audit_status) === 2 ? true : false" />
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <template v-if="!edit">{{ po.inspection_date }}</template>
                                                                    <template v-else>
                                                                        <input type="date" class="form-control" v-model="po.inspection_date" />
                                                                    </template>
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <template v-if="!edit">{{ po.actual_shipped_date }}</template>
                                                                    <template v-else>
                                                                        <input type="date" class="form-control" v-model="po.actual_shipped_date" />
                                                                    </template>
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <template v-if="!edit">{{ po.scan_qty }}</template>
                                                                    <template v-else>
                                                                        <input type="text" class="form-control" v-model="po.scan_qty" />
                                                                    </template>
                                                                </td>
                                                                
                                                            </tr>
                                                        </template>
                                                    </template>
                                                    <!-- End :: Upcoming Week -->

                                                    <!-- Start :: Previous Week -->
                                                    <template v-if="report_data.previous_week_data.length > 0">
                                                        <tr><td colspan="26" style="background-color: #ffd68c;"><strong style="font-size:14px;">Previous Week</strong></td></tr>
                                                        <template v-for="(week,i) in report_data.previous_week_data">
                                                            <tr :key="`${i}_week`">
                                                                <td style="background-color: #fffacc;" colspan="8">
                                                                    <strong style="font-size:14px;">
                                                                        <i class="fa hidden-print cursor-pointer fs-18 mr-3"
                                                                            :class="week.expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                            @click="week.expand = !week.expand"></i>
                                                                        Week {{ week.week_no }} ({{ week.start+' To '+week.end }})</strong>
                                                                </td>
                                                                <td style="background-color: #fffacc;" colspan="3">
                                                                    <strong style="font-size:14px;">
                                                                        Shipment Balance - {{ week.non_ship_qty }}
                                                                    </strong>
                                                                </td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalPoQty(week) }}</strong></td>
                                                                <td colspan="2" style="background-color: #fffacc;"></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalCutting(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalSewing(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalWash(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalFinishing(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalPacking(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalShipped(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong :style="{color: weekTotalShortAccess(week) < 0 ? 'red' : ''}">{{ weekTotalShortAccess(week) }}</strong></td>
                                                                <td style="text-align: center;background-color: #fffacc;"><strong>{{ weekTotalShippedPct(week) }}%</strong></td>
                                                                <td colspan="4" style="background-color: #fffacc;"></td>
                                                            </tr>
                                                            <tr v-show="week.expand" v-for="(po,j) in week.po_list" :key="i+'_'+j">
                                                                <td style="text-align: center;">{{ j+1 }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ po.b_name }}</td>
                                                                <td style="text-align: center;overflow: hidden;text-overflow: ellipsis;max-width: 150px;white-space: nowrap;" :title="po.stl_no">{{ po.stl_no }}</td>
                                                                <td style="text-align: center;">{{ po.order_code }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ months[parseInt(po.order_month) - 1]+'-'+po.order_year }}</td>
                                                                <td style="text-align: center;">{{ po.order_type }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ po.order_delivery_date }}</td>
                                                                <td style="text-align: center;">{{ po.order_qty }}</td>
                                                                <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                                                <td style="text-align: center;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 180px;">{{ po.clr_name }}</td>
                                                                <td style="text-align: center;white-space: nowrap;background: #daffda;">{{ po.po_ex_fty }}</td>
                                                                <td style="text-align: center;">{{ po.po_qty }}</td>
                                                                <td style="text-align: center;">{{ po.ref_po_no }}</td>
                                                                <td style="text-align: center;">{{ po.ref_po_qty }}</td>
                                                                <td style="text-align: center;">{{ po.cutting }}</td>
                                                                <td style="text-align: center;">{{ po.sewing }}</td>
                                                                <td style="text-align: center;">{{ po.wash }}</td>
                                                                <td style="text-align: center;">{{ po.finishing }}</td>
                                                                <td style="text-align: center;">{{ po.packing }}</td>
                                                                <td style="text-align: center;">{{ po.shipped }}</td>
                                                                <td style="text-align: center;" :style="parseFloat(po.short_excess) < 0 ? 'color:red;' : ''">{{ po.short_excess }}</td>
                                                                <td style="text-align: center;">{{ po.shipped_pct }}%</td>
                                                                <td style="text-align: center;">
                                                                    <input v-if="edit" type="checkbox" @change="e => setChecked(po, e.target.checked)" :checked="parseInt(po.audit_status) === 2 ? true : false" />
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <template v-if="!edit">{{ po.inspection_date }}</template>
                                                                    <template v-else>
                                                                        <input type="date" class="form-control" v-model="po.inspection_date" />
                                                                    </template>
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <template v-if="!edit">{{ po.actual_shipped_date }}</template>
                                                                    <template v-else>
                                                                        <input type="date" class="form-control" v-model="po.actual_shipped_date" />
                                                                    </template>
                                                                </td>
                                                                <td style="text-align: center;">
                                                                    <template v-if="!edit">{{ po.scan_qty }}</template>
                                                                    <template v-else>
                                                                        <input type="text" class="form-control" v-model="po.scan_qty" />
                                                                    </template>
                                                                </td>
                                                                
                                                            </tr>
                                                        </template>
                                                    </template>
                                                    <!-- End :: Previous Week -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="right_modal_preview" v-if="shipment_preview_flag" role="dialog" aria-labelledby="right_modal_preview" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header d-flex py-0">
                            <div class="col-4 d-flex">
                                <a class="view prev_btn-job" @click="shipment_preview_flag=false" data-toggle="tooltip" data-dismiss="modal"
                                    data-placement="top" title="" data-original-title="Back to List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="ml-3 font-weight-bold modal-head-mobile">Shipment Monitoring</h5>
                            </div>
                            <div class="col-8 text-right">
                                
                            </div>
                    </div>
                    <div class="modal-body" id="printarea">
                        
                        <div class="row">
                            
                            <div class="col-md-12 p-2">
                                <div class="panel">
                                    <div class="panel-body p-0" id="report-section">
                                        <div class="report-section-fixed pb-0">
                                            <table class="table table-sm table-bordered w-100 custom-table" border="1">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Sl</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Buyer</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Style</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Order No.</th>
                                                        
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Order Qty</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">PO No.</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Color</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">PO Ex-Fty</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">PO Qty</th>
                                                        <th style="text-align: center;white-space: nowrap;" class="bg-primary text-white sticky-head">Scan Complete Qty</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(po, k) in report_data.preview_scan_data">
                                                        <td>{{ ++k }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ po.b_name }}</td>
                                                        <td style="text-align: center;overflow: hidden;text-overflow: ellipsis;max-width: 150px;white-space: nowrap;" :title="po.stl_no">{{ po.stl_no }}</td>
                                                        <td style="text-align: center;">{{ po.order_code }}</td>
                                                        
                                                        <td style="text-align: center;">{{ po.order_qty }}</td>
                                                        <td style="text-align: center;white-space: nowrap;">{{ po.po_no }}</td>
                                                        <td style="text-align: center;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;max-width: 180px;">{{ po.clr_name }}</td>
                                                        <td style="text-align: center;white-space: nowrap;background: #daffda;">{{ po.po_ex_fty }}</td>
                                                        <td style="text-align: center;">{{ po.po_qty }}</td>
                                                        <td style="text-align: center;">{{ po.scan_qty }}</td>
                                                    </tr>
                                                    
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="8" class="text-center"><b>Total</b></td>
                                                        <td>
                                                            <b>{{ report_data.preview_summary.total_po_qty }}</b>
                                                        </td>
                                                        <td>
                                                            <b>{{ report_data.preview_summary.total_scan_qty }}</b>
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name:"ShipmentMonitoringReport",
    props:['search_data'],
    data() {
        return {
            loader:false,
            report_data:{
                values:[],
                unit:null
            },
            months:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
            search:{
                b_id:null,
                style_no:null,
                order_no:null,
                po_no:null,
                clr_name:null,
                order_from_delivery_date:null,
                order_to_delivery_date:null,
                po_from_ex_fty:null,
                po_to_ex_fty:null
            },
            edit:false,
            btnLoader:false,
            audit_po_list:true,
            non_audit_po_list:true,
            upcoming_po_list:false,
            previous_po_list:false,
            shipment_preview_flag:false,
        }
    },
    computed: {
        currentWeekNonAditPoList() {
            const data = this.report_data.current_week_data.po_list?.non_audited || [];
            if (!data.length) return [];
            const hasSearch = Object.values(this.search).some(val => val !== null && val !== '');
            if (!hasSearch) {
                return data;
            }
            return data.filter(po => {
                return (
                    (this.search.b_id === null || po.b_id == this.search.b_id) &&
                    (this.search.style_no === null || po.stl_no?.toLowerCase().includes(this.search.style_no.toLowerCase())) &&
                    (this.search.order_no === null || po.order_code?.toLowerCase().includes(this.search.order_no.toLowerCase())) &&
                    (this.search.po_no === null || po.po_no?.toLowerCase().includes(this.search.po_no.toLowerCase())) &&
                    (this.search.clr_name === null || po.clr_name?.toLowerCase().includes(this.search.clr_name.toLowerCase())) &&
                    (this.search.order_from_delivery_date === null || new Date(po.order_delivery_date) >= new Date(this.search.order_from_delivery_date)) &&
                    (this.search.order_to_delivery_date === null || new Date(po.order_delivery_date) <= new Date(this.search.order_to_delivery_date)) &&
                    (this.search.po_from_ex_fty === null || new Date(po.po_ex_fty) >= new Date(this.search.po_from_ex_fty)) &&
                    (this.search.po_to_ex_fty === null || new Date(po.po_ex_fty) <= new Date(this.search.po_to_ex_fty))
                );
            });
        },
        currentWeekNonAuditedTotalPoQty()
        {
            return parseFloat(this.currentWeekNonAditPoList.reduce((total,{po_qty}) => parseFloat(total)+parseFloat(po_qty||0),0));
        },
        currentWeekNonAuditedTotalCutting()
        {
            return this.currentWeekNonAditPoList.reduce((total,{cutting}) => parseFloat(total)+parseFloat(cutting||0),0);
        },
        currentWeekNonAuditedTotalSewing()
        {
            return this.currentWeekNonAditPoList.reduce((total,{sewing}) => parseFloat(total)+parseFloat(sewing||0),0);
        },
        currentWeekNonAuditedTotalWash()
        {
            return this.currentWeekNonAditPoList.reduce((total,{wash}) => parseFloat(total)+parseFloat(wash||0),0);
        },
        currentWeekNonAuditedTotalFinishing()
        {
            return this.currentWeekNonAditPoList.reduce((total,{finishing}) => parseFloat(total)+parseFloat(finishing||0),0);
        },
        currentWeekNonAuditedTotalPacking()
        {
            return this.currentWeekNonAditPoList.reduce((total,{packing}) => parseFloat(total)+parseFloat(packing||0),0);
        },
        currentWeekNonAuditedTotalShipped()
        {
            return parseFloat(this.currentWeekNonAditPoList.reduce((total,{shipped}) => parseFloat(total)+parseFloat(shipped||0),0));
        },
        currentWeekNonAuditedTotalShortAccess()
        {
            const po_qty = this.currentWeekNonAuditedTotalPoQty;
            const shipped_qty = this.currentWeekNonAuditedTotalShipped;
            return shipped_qty > 0 ? (shipped_qty - po_qty) : 0;
        },
        currentWeekNonAuditedTotalShippedPct()
        {
            const po_qty = this.currentWeekNonAuditedTotalPoQty;
            const shipped_qty = this.currentWeekNonAuditedTotalShipped;
            return po_qty > 0 ? Math.round((shipped_qty/po_qty)*100) : 0;
        },
    },
    created() {
        this.fetchData();
    },
    methods:{
        setChecked(po, checked) {
            po.audit_status = checked ? 2 : 1;
        },
        weekTotalPoQty(week)
        {
            return parseFloat(week.po_list.reduce((total,{po_qty}) => parseFloat(total)+parseFloat(po_qty||0),0));
        },
        weekTotalCutting(week)
        {
            return week.po_list.reduce((total,{cutting}) => parseFloat(total)+parseFloat(cutting||0),0);
        },
        weekTotalSewing(week)
        {
            return week.po_list.reduce((total,{sewing}) => parseFloat(total)+parseFloat(sewing||0),0);
        },
        weekTotalWash(week)
        {
            return week.po_list.reduce((total,{wash}) => parseFloat(total)+parseFloat(wash||0),0);
        },
        weekTotalFinishing(week)
        {
            return week.po_list.reduce((total,{finishing}) => parseFloat(total)+parseFloat(finishing||0),0);
        },
        weekTotalPacking(week)
        {
            return week.po_list.reduce((total,{packing}) => parseFloat(total)+parseFloat(packing||0),0);
        },
        weekTotalShipped(week)
        {
            return parseFloat(week.po_list.reduce((total,{shipped}) => parseFloat(total)+parseFloat(shipped||0),0));
        },
        weekTotalShortAccess(week)
        {
            const po_qty = this.weekTotalPoQty(week);
            const shipped_qty = this.weekTotalShipped(week);
            return shipped_qty > 0 ? (shipped_qty - po_qty) : 0;
        },
        weekTotalShippedPct(week)
        {
            const po_qty = this.weekTotalPoQty(week);
            const shipped_qty = this.weekTotalShipped(week);
            return po_qty > 0 ? Math.round((shipped_qty/po_qty)*100) : 0;
        },


        //Current Week
        currentWeekTotalPoQty(week,type)
        {
            const audited_po_qty = parseFloat((week.po_list?.audited || []).reduce((total,{po_qty}) => parseFloat(total)+parseFloat(po_qty||0),0));
            let non_audit_po_qty = 0;
            if(type === 'all')
            {
                non_audit_po_qty += parseFloat(this.currentWeekNonAuditedTotalPoQty);
            }
            return parseFloat(audited_po_qty)+parseFloat(non_audit_po_qty);
            
        },
        currentWeekTotalCutting(week,type)
        {
            const audited_cut_qty = (week.po_list?.audited || []).reduce((total,{cutting}) => parseFloat(total)+parseFloat(cutting||0),0);
            let non_audit_cut_qty = 0;
            if(type === 'all')
            {
                non_audit_cut_qty += parseFloat(this.currentWeekNonAuditedTotalCutting);
            }
            return parseFloat(audited_cut_qty)+parseFloat(non_audit_cut_qty);
        },
        currentWeekTotalSewing(week,type)
        {
            const audited_sewing_qty = (week.po_list?.audited || []).reduce((total,{sewing}) => parseFloat(total)+parseFloat(sewing||0),0);
            let non_audit_sewing_qty = 0;
            if(type === 'all')
            {
                non_audit_sewing_qty += parseFloat(this.currentWeekNonAuditedTotalSewing);
            }
            return parseFloat(audited_sewing_qty)+parseFloat(non_audit_sewing_qty);
        },
        currentWeekTotalWash(week,type)
        {
            const audited_wash_qty = (week.po_list?.audited || []).reduce((total,{wash}) => parseFloat(total)+parseFloat(wash||0),0);
            let non_audit_wash_qty = 0;
            if(type === 'all')
            {
                non_audit_wash_qty += parseFloat(this.currentWeekNonAuditedTotalWash);
            }
            return parseFloat(audited_wash_qty)+parseFloat(non_audit_wash_qty);
        },
        currentWeekTotalFinishing(week,type)
        {
            const audited_finishing_qty = (week.po_list?.audited || []).reduce((total,{finishing}) => parseFloat(total)+parseFloat(finishing||0),0);
            let non_audit_finishing_qty = 0;
            if(type === 'all')
            {
                non_audit_finishing_qty += parseFloat(this.currentWeekNonAuditedTotalFinishing);
            }
            return parseFloat(audited_finishing_qty)+parseFloat(non_audit_finishing_qty);
        },
        currentWeekTotalPacking(week,type)
        {
            const audited_packing_qty = (week.po_list?.audited || []).reduce((total,{packing}) => parseFloat(total)+parseFloat(packing||0),0);
            let non_audit_packing_qty = 0;
            if(type === 'all')
            {
                non_audit_packing_qty += parseFloat(this.currentWeekNonAuditedTotalPacking);
            }
            return parseFloat(audited_packing_qty)+parseFloat(non_audit_packing_qty);
        },
        currentWeekTotalShipped(week,type)
        {
            const audited_shipped_qty = parseFloat((week.po_list?.audited || []).reduce((total,{shipped}) => parseFloat(total)+parseFloat(shipped||0),0));
            let non_audit_shipped_qty = 0;
            if(type === 'all')
            {
                non_audit_shipped_qty += parseFloat(this.currentWeekNonAuditedTotalShipped);
            }
            return parseFloat(audited_shipped_qty)+parseFloat(non_audit_shipped_qty);
        },
        currentWeekTotalShortAccess(week,type)
        {
            const po_qty = this.currentWeekTotalPoQty(week,type);
            const shipped_qty = this.currentWeekTotalShipped(week,type);
            return shipped_qty > 0 ? (shipped_qty - po_qty) : 0;
        },
        currentWeekTotalShippedPct(week,type)
        {
            const po_qty = this.currentWeekTotalPoQty(week,type);
            const shipped_qty = this.currentWeekTotalShipped(week,type);
            return po_qty > 0 ? Math.round((shipped_qty/po_qty)*100) : 0;
        },

        resetAll(){
            this.search={
                b_id:null,
                style_no:null,
                order_no:null,
                po_no:null,
                clr_name:null,
                order_from_delivery_date:null,
                order_to_delivery_date:null,
                po_from_ex_fty:null,
                po_to_ex_fty:null
            };
        },
        async fetchData()
        {
            this.loader = true;
            await axios.get('/production/shipment-monitoring-data', {
                    params: this.search_data
                }).then(response => {
                    this.report_data   = response.data;
                    this.loader = false;
                }).catch(error => {
                    console.error('error:', error);
                });
        },
        dateFormat(value){
            return moment(value).format('DD-MMM-YYYY');
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },

        excelDownload() {
            var myBlob =  new Blob( [$("#report-section").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "shipment-monitoring.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        async saveData()
        {
            if(this.btnLoader) return;
            if(confirm("Are you sure to save this data"))
            {
                const currentWeekNonAuditedPOs = this.report_data?.current_week_data?.po_list?.non_audited?.filter(po =>
                  (po.inspection_date !== null && po.inspection_date !== '') ||
                  (po.actual_shipped_date !== null && po.actual_shipped_date !== '') ||
                  (po.scan_qty !== null && po.scan_qty !== '') ||
                  parseInt(po.audit_status) === 2
                ) || [];

                const currentWeekAuditedPOs = this.report_data?.current_week_data?.po_list?.audited?.filter(po =>
                  (po.inspection_date !== null && po.inspection_date !== '') ||
                  (po.actual_shipped_date !== null && po.actual_shipped_date !== '') ||
                  (po.scan_qty !== null && po.scan_qty !== '') ||
                  parseInt(po.audit_status) === 2
                ) || [];

                const nextWeekPOs = this.report_data?.next_week_data
                  ?.flatMap(week => week.po_list || [])
                  .filter(po =>
                    (po.inspection_date !== null && po.inspection_date !== '') ||
                    (po.actual_shipped_date !== null && po.actual_shipped_date !== '') ||
                    (po.scan_qty !== null && po.scan_qty !== '') ||
                    parseInt(po.audit_status) === 2
                  ) || [];

                const previousWeekPOs = this.report_data?.previous_week_data
                  ?.flatMap(week => week.po_list || [])
                  .filter(po =>
                    (po.inspection_date !== null && po.inspection_date !== '') ||
                    (po.actual_shipped_date !== null && po.actual_shipped_date !== '') ||
                    (po.scan_qty !== null && po.scan_qty !== '') ||
                    parseInt(po.audit_status) === 2
                  ) || [];

                const po_data = [
                  ...currentWeekNonAuditedPOs,
                  ...currentWeekAuditedPOs,
                  ...nextWeekPOs,
                  ...previousWeekPOs
                ];
                
                if(!po_data.length)
                {
                    $.notify('Please modify any data','error');
                    return;
                }

                this.btnLoader = true;
                await axios.post('/production/shipment-monitoring-data-update', {
                        po_data: po_data
                    }).then(response => {
                        this.btnLoader = false;
                        $.notify(response.data.message,response.data.status);
                        if(response.data.status === 'success')
                        {
                            this.edit = false;
                            this.fetchData();
                        }
                    }).catch(error => {
                        console.error('error:', error);
                    });
            }
            
        },
        previewShipData() {
            this.shipment_preview_flag = true;
        }
    }
}
</script>


<style scoped>
.report-section-fixed::-webkit-scrollbar {
  height: 16px;
  width: 13px;
}
.modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
.sticky-head{
    position: sticky;
    top:0px;
    z-index: 999;
}
.sticky-header2{
    position: sticky;
    top:115px;
    z-index: 999;
    background: white;
}
.sticky-footer{
    position: sticky;
    bottom:0;
    z-index: 999;
    background: #d9ffd5;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}
#right_modal_item .modal-header {
    display: flex;
    align-items: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
    justify-content: flex-start;
}

</style>
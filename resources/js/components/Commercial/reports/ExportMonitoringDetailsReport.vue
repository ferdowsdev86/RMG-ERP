<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Details Report</h5>
                        </div>
                        <div class="col-md-4 text-right">
                                <button
                                type="button"
                                class="btn btn-sm btn-primary hidden-print"
                                @click="printReport()"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Print Report"
                                style="font-size: 14px"
                            >
                                <i class="las la-print"></i>
                            </button>
                            <button @click="excelExportMonitoringDetailsReporDownload" type="button"
                                class="btn btn-sm btn-info hidden-print"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Excel Download"
                                style="font-size: 14px"
                            >
                                <i class="fa fa-file-excel-o"></i>
                            </button>

                        </div>
                    </div>

                </div>
                <div class="modal-body" id="printExportMonitoringDetailsReport">
                    <div class="row m-0">
                        <div class="col-md-12 px-0">
                            <table class="table table-borderless table-sm">

                                <tbody>
                                    <tr>
                                        <td class="text-center" :colspan="parseInt(colspan2)+parseInt(colspan1)" style="border:1px solid white;text-align: center;">
                                            <h6 style="font-size:18px;font-weight:bold;margin: 0;text-transform: uppercase;text-align: center;">Export Monitoring {{ report_data.stage }} Stage</h6>
                                        </td>
                                    </tr>
                                    <template v-if="report_data.buyer">
                                        <tr>
                                            <td :colspan="colspan1" style="border:1px solid white !important;">Buyer: <b>{{ report_data.buyer }}</b></td>
                                            <td :colspan="colspan2" style="border:1px solid white !important;text-align: right;">Run Time: {{report_data.run_time}}</td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td :colspan="colspan2" style="border:1px solid white !important;">Run Time: {{report_data.run_time}}</td>
                                        </tr>
                                    </template>
                                    <tr><td :colspan="parseInt(colspan2)+parseInt(colspan1)" style="border-top:1px solid white !important;border-left:1px solid white !important;border-right:1px solid white !important;border-bottom: 1px solid black !important;"></td></tr>
                                    <template v-if="report_data.stage === 'dm'">
                                        <template v-if="!report_data.buyer">
                                            <template v-if="Object.values(report_data.invoice_data).length > 0">
                                                <template v-for="(buyer_files,buyer) in report_data.invoice_data">
                                                    <tr :key="buyer"><td colspan="11" style="border: 1px solid #000 !important;">Buyer: <b>{{ buyer }}</b></td></tr>
                                                    <tr :key="buyer+'_heading'">
                                                        <td class="sticky-head" style="text-align: center;width:8%;border: 1px solid #000 !important;"><b>FILE NO.</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:5%;border: 1px solid #000 !important;"></td>
                                                        <td class="sticky-head" style="text-align: center;width:15%;border: 1px solid #000 !important;"><b>BANK</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:15%;border: 1px solid #000 !important;"><b>INVOICE NO.</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:17%;border: 1px solid #000 !important;"><b>COUNTRY</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>SHIP MODE</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>QTY</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>PKG</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>VALUE</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>DM</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:5%;border: 1px solid #000 !important;"><b>DP</b></td>
                                                    </tr>
                                                    <template v-for="(file_invoices,file) in buyer_files.files">
                                                        <tr v-for="(invoice,j) in file_invoices.invoices" :key="buyer+'_'+file+'_'+j+'_data'">
                                                            <td style="border: 1px solid #000 !important;text-align: center;vertical-align: top !important;" :rowspan="Object.values(file_invoices.invoices).length" v-if="j === 0">{{ file }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.serial }}</td>
                                                            <td style="border: 1px solid #000 !important;">{{ invoice.lc_open_bank_id ? $parent.$parent.attributes.erp_banks.find(bank => parseInt(bank.id) === parseInt(invoice.lc_open_bank_id))?.short_code : null }}</td>
                                                            <td style="border: 1px solid #000 !important;">{{ invoice.invoice_no }}</td>
                                                            <td style="border: 1px solid #000 !important;">{{ invoice.country }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.ship_mode }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.qty }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.ctn_qty }}</td>
                                                            <td style="text-align: right;border: 1px solid #000 !important;">{{ invoice.value }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.invoice_date }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.dm_days_count }}</td>
                                                        </tr>
                                                        <tr :key="buyer+'_'+file+'_total'">
                                                            <td colspan="6" style="border: 1px solid #000 !important;"><b>File {{ file }} Total</b></td>
                                                            <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file_invoices.total_qty }}</b></td>
                                                            <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file_invoices.total_ctn_qty }}</b></td>
                                                            <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ file_invoices.total_amount }}</b></td>
                                                            <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="buyer+'_total'">
                                                        <td colspan="6" style="border: 1px solid #000 !important;"><b>Buyer {{ buyer }} Total</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ buyer_files.total_qty }}</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ buyer_files.total_ctn_qty }}</b></td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ buyer_files.total_amount }}</b></td>
                                                        <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td colspan="6" style="border: 1px solid #000 !important;"><b>Grand Total</b></td>
                                                    <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_qty }}</b></td>
                                                    <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_ctn_qty }}</b></td>
                                                    <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ report_data.total_amount }}</b></td>
                                                    <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr><td colspan="11" style="text-align: center;color:red;">No Data Found</td></tr>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td class="sticky-head" style="text-align: center;width:8%;border: 1px solid #000 !important;"><b>FILE NO.</b></td>
                                                <td class="sticky-head" style="text-align: center;width:5%;border: 1px solid #000 !important;"></td>
                                                <td class="sticky-head" style="text-align: center;width:15%;border: 1px solid #000 !important;"><b>BANK</b></td>
                                                <td class="sticky-head" style="text-align: center;width:15%;border: 1px solid #000 !important;"><b>INVOICE NO.</b></td>
                                                <td class="sticky-head" style="text-align: center;width:17%;border: 1px solid #000 !important;"><b>COUNTRY</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>SHIP MODE</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>QTY</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>PKG</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>VALUE</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>DM</b></td>
                                                <td class="sticky-head" style="text-align: center;width:5%;border: 1px solid #000 !important;"><b>DP</b></td>
                                            </tr>
                                            <template v-if="Object.values(report_data.invoice_data).length > 0">
                                                <template v-for="(file,i) in report_data.invoice_data">
                                                    <tr v-for="(invoice,j) in file.invoices" :key="i+'_'+j">
                                                        <td style="border: 1px solid #000 !important;text-align: center;vertical-align: top !important;" :rowspan="Object.values(file.invoices).length" v-if="j === 0">{{ i }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.serial }}</td>
                                                        <td style="border: 1px solid #000 !important;">{{ invoice.lc_open_bank_id ? $parent.$parent.attributes.erp_banks.find(bank => parseInt(bank.id) === parseInt(invoice.lc_open_bank_id))?.short_code : null }}</td>
                                                        <td style="border: 1px solid #000 !important;">{{ invoice.invoice_no }}</td>
                                                        <td style="border: 1px solid #000 !important;">{{ invoice.country }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.ship_mode }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.qty }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.ctn_qty }}</td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;">{{ invoice.value }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.invoice_date }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.dm_days_count }}</td>
                                                    </tr>
                                                    <tr :key="i">
                                                        <td style="text-align: center;border-right: 1px solid white;border-left: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"><b>Total</b></td>
                                                        <td colspan="5" style="border-left: 1px solid white;border-right: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file.total_qty }}</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file.total_ctn_qty }}</b></td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ file.total_amount }}</b></td>
                                                        <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr>
                                                <td colspan="4" style="padding-left: 10px;border-left: 1px solid #000 !important;border-bottom: 1px solid #000 !important;border-right: 1px solid white;"><b>Grand Total</b></td>
                                                <td colspan="2" style="border-left: 1px solid white;border-right: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"></td>
                                                <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_qty }}</b></td>
                                                <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_ctn_qty }}</b></td>
                                                <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ report_data.total_amount }}</b></td>
                                                <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                            </tr>
                                        </template>
                                    </template>
                                    <template v-if="report_data.stage === 'xf'">
                                        <template v-if="!report_data.buyer">
                                            <template v-if="Object.values(report_data.invoice_data).length > 0">
                                                <template v-for="(buyer_files,buyer) in report_data.invoice_data">
                                                    <tr :key="buyer"><td colspan="11" style="border: 1px solid #000 !important;">Buyer: <b>{{ buyer }}</b></td></tr>
                                                    <tr :key="buyer+'_heading'">
                                                        <td class="sticky-head" style="text-align: center;width:8%;border: 1px solid #000 !important;"><b>FILE NO.</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:5%;border: 1px solid #000 !important;"></td>
                                                        <td class="sticky-head" style="text-align: center;width:15%;border: 1px solid #000 !important;"><b>BANK</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:15%;border: 1px solid #000 !important;"><b>INVOICE NO.</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:17%;border: 1px solid #000 !important;"><b>COUNTRY</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>SHIP MODE</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>QTY</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>PKG</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>VALUE</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>EX FTY</b></td>
                                                        <td class="sticky-head" style="text-align: center;width:5%;border: 1px solid #000 !important;"><b>DP</b></td>
                                                    </tr>
                                                    <template v-for="(file_invoices,file) in buyer_files.files">
                                                        <tr v-for="(invoice,j) in file_invoices.invoices" :key="buyer+'_'+file+'_'+j+'_data'">
                                                            <td style="border: 1px solid #000 !important;text-align: center;vertical-align: top !important;" :rowspan="Object.values(file_invoices.invoices).length" v-if="j === 0">{{ file }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.serial }}</td>
                                                            <td style="border: 1px solid #000 !important;">{{ invoice.lc_open_bank_id ? $parent.$parent.attributes.erp_banks.find(bank => parseInt(bank.id) === parseInt(invoice.lc_open_bank_id))?.short_code : null }}</td>
                                                            <td style="border: 1px solid #000 !important;">{{ invoice.invoice_no }}</td>
                                                            <td style="border: 1px solid #000 !important;">{{ invoice.country }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.ship_mode }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.qty }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.ctn_qty }}</td>
                                                            <td style="text-align: right;border: 1px solid #000 !important;">{{ invoice.value }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.ex_factory_date }}</td>
                                                            <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.xf_days_count }}</td>
                                                        </tr>
                                                        <tr :key="buyer+'_'+file+'_total'">
                                                            <td colspan="6" style="border: 1px solid #000 !important;"><b>File {{ file }} Total</b></td>
                                                            <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file_invoices.total_qty }}</b></td>
                                                            <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file_invoices.total_ctn_qty }}</b></td>
                                                            <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ file_invoices.total_amount }}</b></td>
                                                            <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="buyer+'_total'">
                                                        <td colspan="6" style="border: 1px solid #000 !important;"><b>Buyer {{ buyer }} Total</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ buyer_files.total_qty }}</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ buyer_files.total_ctn_qty }}</b></td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ buyer_files.total_amount }}</b></td>
                                                        <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td colspan="6" style="border: 1px solid #000 !important;"><b>Grand Total</b></td>
                                                    <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_qty }}</b></td>
                                                    <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_ctn_qty }}</b></td>
                                                    <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ report_data.total_amount }}</b></td>
                                                    <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td class="sticky-head" style="text-align: center;width:8%;border: 1px solid #000 !important;"><b>FILE NO.</b></td>
                                                <td class="sticky-head" style="text-align: center;width:5%;border: 1px solid #000 !important;"></td>
                                                <td class="sticky-head" style="text-align: center;width:15%;border: 1px solid #000 !important;"><b>BANK</b></td>
                                                <td class="sticky-head" style="text-align: center;width:15%;border: 1px solid #000 !important;"><b>INVOICE NO.</b></td>
                                                <td class="sticky-head" style="text-align: center;width:17%;border: 1px solid #000 !important;"><b>COUNTRY</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>SHIP MODE</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>QTY</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>PKG</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>VALUE</b></td>
                                                <td class="sticky-head" style="text-align: center;width:10%;border: 1px solid #000 !important;"><b>EX FTY</b></td>
                                                <td class="sticky-head" style="text-align: center;width:5%;border: 1px solid #000 !important;"><b>DP</b></td>
                                            </tr>
                                            <template v-if="Object.values(report_data.invoice_data).length > 0">
                                                <template v-for="(file,i) in report_data.invoice_data">
                                                    <tr v-for="(invoice,j) in file.invoices" :key="i+'_'+j">
                                                        <td style="border: 1px solid #000 !important;text-align: center;vertical-align: top !important;" :rowspan="Object.values(file.invoices).length" v-if="j === 0">{{ i }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.serial }}</td>
                                                        <td style="border: 1px solid #000 !important;">{{ invoice.lc_open_bank_id ? $parent.$parent.attributes.erp_banks.find(bank => parseInt(bank.id) === parseInt(invoice.lc_open_bank_id))?.short_code : null }}</td>
                                                        <td style="border: 1px solid #000 !important;">{{ invoice.invoice_no }}</td>
                                                        <td style="border: 1px solid #000 !important;">{{ invoice.country }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.ship_mode }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.qty }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.ctn_qty }}</td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;">{{ invoice.value }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.ex_factory_date }}</td>
                                                        <td style="border: 1px solid #000 !important;text-align: center;">{{ invoice.xf_days_count }}</td>
                                                    </tr>
                                                    <tr :key="i">
                                                        <td  style="text-align: center;border-right: 1px solid white;border-left: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"><b>Total</b></td>
                                                        <td colspan="5" style="border-left: 1px solid white;border-right: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file.total_qty }}</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file.total_ctn_qty }}</b></td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ file.total_amount }}</b></td>
                                                        <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr>
                                                <td colspan="4" style="padding-left: 10px;border-left: 1px solid #000 !important;border-bottom: 1px solid #000 !important;border-right: 1px solid white;"><b>Grand Total</b></td>
                                                <td colspan="2" style="border-left: 1px solid white;border-right: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"></td>
                                                <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_qty }}</b></td>
                                                <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_ctn_qty }}</b></td>
                                                <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ report_data.total_amount }}</b></td>
                                                <td colspan="2" style="border: 1px solid #000 !important;"></td>
                                            </tr>
                                        </template>
                                    </template>
                                    <template v-if="report_data.stage === 'xbd'">
                                        <template v-if="!report_data.buyer">
                                            <template v-if="Object.values(report_data.invoice_data).length > 0">
                                                <template v-for="(buyer_files,buyer) in report_data.invoice_data">
                                                    <tr :key="buyer"><td colspan="13" style="border: 1px solid #000 !important;">Buyer: <b>{{ buyer }}</b></td></tr>
                                                    <tr :key="buyer+'_heading'">
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>FILE NO.</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>BANK</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>INVOICE NO.</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>COUNTRY</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>SHIP MODE</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>QTY</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>PKG</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>VALUE</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>XBD</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DOC. SUB. TO BUYER</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>C.O. DATE</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DP</b></td>
                                                    </tr>
                                                    <template v-for="(file_invoices,file) in buyer_files.files">
                                                        <tr v-for="(invoice,j) in file_invoices.invoices" :key="buyer+'_'+file+'_'+j+'_data'">
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;vertical-align: top !important;" :rowspan="Object.values(file_invoices.invoices).length" v-if="j === 0">{{ file }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.serial }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.lc_open_bank_id ? $parent.$parent.attributes.erp_banks.find(bank => parseInt(bank.id) === parseInt(invoice.lc_open_bank_id))?.short_code : null }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.invoice_no }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.country }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.ship_mode }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.qty }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.ctn_qty }}</td>
                                                            <td style="white-space: nowrap;text-align: right;border: 1px solid #000 !important;">{{ invoice.value }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.vessel_sail }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.doc_sub_buyer_date }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.co_date }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.xbd_days_count }}</td>
                                                        </tr>
                                                        <tr :key="buyer+'_'+file+'_total'">
                                                            <td colspan="6" style="border: 1px solid #000 !important;"><b>File {{ file }} Total</b></td>
                                                            <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file_invoices.total_qty }}</b></td>
                                                            <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file_invoices.total_ctn_qty }}</b></td>
                                                            <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ file_invoices.total_amount }}</b></td>
                                                            <td colspan="4" style="border: 1px solid #000 !important;"></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="buyer+'_total'">
                                                        <td colspan="6" style="border: 1px solid #000 !important;"><b>Buyer {{ buyer }} Total</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ buyer_files.total_qty }}</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ buyer_files.total_ctn_qty }}</b></td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ buyer_files.total_amount }}</b></td>
                                                        <td colspan="4" style="border: 1px solid #000 !important;"></td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td colspan="6" style="border: 1px solid #000 !important;"><b>Grand Total</b></td>
                                                    <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_qty }}</b></td>
                                                    <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_ctn_qty }}</b></td>
                                                    <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ report_data.total_amount }}</b></td>
                                                    <td colspan="4" style="border: 1px solid #000 !important;"></td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>FILE NO.</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>BANK</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>INVOICE NO.</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>COUNTRY</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>SHIP MODE</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>QTY</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>PKG</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>VALUE</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>XBD</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DOC. SUB. TO BUYER</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>C.O. DATE</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DP</b></td>
                                            </tr>
                                            <template v-if="Object.values(report_data.invoice_data).length > 0">
                                                <template v-for="(file,i) in report_data.invoice_data">
                                                    <tr v-for="(invoice,j) in file.invoices" :key="i+'_'+j">
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;vertical-align: top !important;" :rowspan="Object.values(file.invoices).length" v-if="j === 0">{{ i }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.serial }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.lc_open_bank_id ? $parent.$parent.attributes.erp_banks.find(bank => parseInt(bank.id) === parseInt(invoice.lc_open_bank_id))?.short_code : null }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.invoice_no }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.country }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.ship_mode }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.qty }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.ctn_qty }}</td>
                                                        <td style="white-space: nowrap;text-align: right;border: 1px solid #000 !important;">{{ invoice.value }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.vessel_sail }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.doc_sub_buyer_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.co_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.xbd_days_count }}</td>
                                                    </tr>
                                                    <tr :key="i">
                                                        <td  style="text-align: center;border-right: 1px solid white;border-left: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"><b>Total</b></td>
                                                        <td colspan="5" style="border-left: 1px solid white;border-right: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file.total_qty }}</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file.total_ctn_qty }}</b></td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ file.total_amount }}</b></td>
                                                        <td colspan="4" style="border: 1px solid #000 !important;"></td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr>
                                                <td colspan="4" style="padding-left: 10px;border-left: 1px solid #000 !important;border-bottom: 1px solid #000 !important;border-right: 1px solid white;"><b>Grand Total</b></td>
                                                <td colspan="2" style="border-left: 1px solid white;border-right: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"></td>
                                                <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_qty }}</b></td>
                                                <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_ctn_qty }}</b></td>
                                                <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ report_data.total_amount }}</b></td>
                                                <td colspan="4" style="border: 1px solid #000 !important;"></td>
                                            </tr>
                                        </template>
                                    </template>
                                    <template v-if="report_data.stage === 'sfp'">
                                        <template v-if="!report_data.buyer">
                                            <template v-if="Object.values(report_data.invoice_data).length > 0">
                                                <template v-for="(buyer_files,buyer) in report_data.invoice_data">
                                                    <tr :key="buyer"><td colspan="18" style="border: 1px solid #000 !important;">Buyer: <b>{{ buyer }}</b></td></tr>
                                                    <tr :key="buyer+'_heading'">
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>FILE NO.</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>BANK</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>INVOICE NO.</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>COUNTRY</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>SHIP MODE</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>QTY</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>PKG</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>VALUE</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>BL DT</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DOC SUB DT</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>PAYMENT SUB DT</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>BANK SUB DT</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>PAY. DUE DT</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>FR DT</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>ST DT</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DP(SEF)</b></td>
                                                        <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DP(BLD)</b></td>
                                                    </tr>
                                                    <template v-for="(file_invoices,file) in buyer_files.files">
                                                        <tr v-for="(invoice,j) in file_invoices.invoices" :key="buyer+'_'+file+'_'+j+'_data'">
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;vertical-align: top !important;" :rowspan="Object.values(file_invoices.invoices).length" v-if="j === 0">{{ file }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.serial }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.lc_open_bank_id ? $parent.$parent.attributes.erp_banks.find(bank => parseInt(bank.id) === parseInt(invoice.lc_open_bank_id))?.short_code : null }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.invoice_no }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.country }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.ship_mode }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.qty }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.ctn_qty }}</td>
                                                            <td style="white-space: nowrap;text-align: right;border: 1px solid #000 !important;">{{ invoice.value }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.bl_date }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.doc_sub_buyer_date }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.payment_inv_sd_date }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.bank_sub_date }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.pd_date }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.fr_date }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.st_date }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.sef_days_count }}</td>
                                                            <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.bld_days_count }}</td>
                                                        </tr>
                                                        <tr :key="buyer+'_'+file+'_total'">
                                                            <td colspan="6" style="border: 1px solid #000 !important;"><b>File {{ file }} Total</b></td>
                                                            <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file_invoices.total_qty }}</b></td>
                                                            <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file_invoices.total_ctn_qty }}</b></td>
                                                            <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ file_invoices.total_amount }}</b></td>
                                                            <td colspan="9" style="border: 1px solid #000 !important;"></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="buyer+'_total'">
                                                        <td colspan="6" style="border: 1px solid #000 !important;"><b>Buyer {{ buyer }} Total</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ buyer_files.total_qty }}</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ buyer_files.total_ctn_qty }}</b></td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ buyer_files.total_amount }}</b></td>
                                                        <td colspan="9" style="border: 1px solid #000 !important;"></td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td colspan="6" style="border: 1px solid #000 !important;"><b>Grand Total</b></td>
                                                    <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_qty }}</b></td>
                                                    <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_ctn_qty }}</b></td>
                                                    <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ report_data.total_amount }}</b></td>
                                                    <td colspan="9" style="border: 1px solid #000 !important;"></td>
                                                </tr>
                                            </template>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>FILE NO.</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>BANK</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>INVOICE NO.</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>COUNTRY</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>SHIP MODE</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>QTY</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>PKG</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>VALUE</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>BL DT</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DOC SUB DT</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>PAYMENT SUB DT</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;" v-if="report_data.buyer === 'LEVIS'"><b>ETA DT</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>BANK SUB DT</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>PAY. DUE DT</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>FR DT</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>ST DT</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DP(SEF)</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;" v-if="report_data.buyer === 'LEVIS'"><b>DP(PSEF)</b></td>
                                                <td class="sticky-head" style="text-align: center;border: 1px solid #000 !important;"><b>DP(BLD)</b></td>
                                            </tr>
                                            <template v-if="Object.values(report_data.invoice_data).length > 0">
                                                <template v-for="(file,i) in report_data.invoice_data">
                                                    <tr v-for="(invoice,j) in file.invoices" :key="i+'_'+j">
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;vertical-align: top !important;" :rowspan="Object.values(file.invoices).length" v-if="j === 0">{{ i }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.serial }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.lc_open_bank_id ? $parent.$parent.attributes.erp_banks.find(bank => parseInt(bank.id) === parseInt(invoice.lc_open_bank_id))?.short_code : null }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.invoice_no }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;">{{ invoice.country }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.ship_mode }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.qty }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.ctn_qty }}</td>
                                                        <td style="white-space: nowrap;text-align: right;border: 1px solid #000 !important;">{{ invoice.value }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.bl_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.doc_sub_buyer_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.payment_inv_sd_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;" v-if="report_data.buyer === 'LEVIS'">{{ invoice.eta_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.bank_sub_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.pd_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.fr_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;white-space: nowrap;">{{ invoice.st_date }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.sef_days_count }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;" v-if="report_data.buyer === 'LEVIS'">{{ invoice.psef_days_count > 0 ? invoice.psef_days_count : '' }}</td>
                                                        <td style="white-space: nowrap;border: 1px solid #000 !important;text-align: center;">{{ invoice.bld_days_count }}</td>
                                                    </tr>
                                                    <tr :key="i">
                                                        <td  style="text-align: center;border-right: 1px solid white;border-left: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"><b>Total</b></td>
                                                        <td colspan="5" style="border-left: 1px solid white;border-right: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file.total_qty }}</b></td>
                                                        <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ file.total_ctn_qty }}</b></td>
                                                        <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ file.total_amount }}</b></td>
                                                        <td :colspan="report_data.buyer === 'LEVIS' ? 11 : 9" style="border: 1px solid #000 !important;"></td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr>
                                                <td colspan="4" style="padding-left:5px;border-left: 1px solid #000 !important;border-bottom: 1px solid #000 !important;border-right: 1px solid white;"><b>Grand Total</b></td>
                                                <td colspan="2" style="border-left: 1px solid white;border-right: 1px solid #000 !important;border-bottom: 1px solid #000 !important;"></td>
                                                <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_qty }}</b></td>
                                                <td style="text-align: center;border: 1px solid #000 !important;"><b>{{ report_data.total_ctn_qty }}</b></td>
                                                <td style="text-align: right;border: 1px solid #000 !important;"><b>{{ report_data.total_amount }}</b></td>
                                                <td :colspan="report_data.buyer === 'LEVIS' ? 11 : 9" style="border: 1px solid #000 !important;"></td>
                                            </tr>
                                        </template>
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
import { find } from 'lodash';

export default {
    name: "ExportMonitoringDetailsReport",
    props: ["report_data"],
    data() {
        return {
            colspan1:'',
            colspan2:'',
        };
    },
    mounted(){
        if(this.report_data.stage === 'dm' || this.report_data.stage === 'xf')
        {
            this.colspan2 = !this.report_data.buyer ? 10 : 6;
            this.colspan1 = !this.report_data.buyer ? 0 : 4;
        }else if(this.report_data.stage === 'xbd')
        {
            this.colspan2 = !this.report_data.buyer ? 11 : 7;
            this.colspan1 = !this.report_data.buyer ? 0 : 4;
        }else{
            this.colspan2 = !this.report_data.buyer ? 15 : (this.report_data.buyer === 'LEVIS' ? 12 : 11);
            this.colspan1 = !this.report_data.buyer ? 0 : (this.report_data.buyer === 'LEVIS' ? 5 : 4);
        }

    },
    methods: {
        printReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/export-monitoring.css",
                ],
            });

            print.render(document.getElementById("printExportMonitoringDetailsReport"));
        },
        excelExportMonitoringDetailsReporDownload() {
            var myBlob =  new Blob( [$("#printExportMonitoringDetailsReport").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = `export-monitoring-${this.report_data.stage}-stage.xls`;
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
    },
}
</script>

<style scoped>
  .sticky-head2{
    position: sticky;
    top:0px;
    z-index: 999;
  }
  .sticky-head {
    position: sticky;
    top: 63px;
    background: #0aa8b9 !important;
    color: white;
    padding: 2px !important;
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
</style>

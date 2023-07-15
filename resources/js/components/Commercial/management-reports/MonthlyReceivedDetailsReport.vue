<template>
    <div id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document" >
            <div class="modal-content">
                <div class="modal-header">
                    <div class="row">
                        <div class="col-md-8 text-left d-flex">
                            <a class="view prev_btn-job" @click="$emit('hideModal')" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                <i class="las la-chevron-left"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                <b v-if="received_data.report_type === 1">Receivable Details</b>
                                <b v-if="received_data.report_type === 2">Overdue Details</b>
                                <b v-if="received_data.report_type === 3">Expected Details</b>
                                <b v-if="received_data.report_type === 4">Received Details</b>
                                <b v-if="received_data.report_type === 5">All Details</b>
                            </h5>
                        </div>
                        <div class="col-md-4 text-right">
                                <!-- <button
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
                            </button> -->
                            <button @click="excelNotReceivedDownload"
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
                <div class="modal-body" id="printNotReceivedData">
                    <div class="row" v-if="loader">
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
                    <div class="row m-0" v-else>
                        <div class="col-md-12 px-0">
                            <table class="table table-bordered table-sm">
                                <template v-if="received_data.show_type === 2">
                                    <tbody>
                                        <template v-if="Object.values(received_data.data.all_receivable_data.overdue.master_data).length > 0">
                                            <tr>
                                                <td class="text-center" colspan="12" style="border:1px solid white;text-align: center;">
                                                    <b>Overdue Details</b>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Receive Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Overdue Days</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                            </tr>
                                            <tr v-for="(po,i) in Object.values(received_data.data.all_receivable_data.overdue.master_data)" :key="i">
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ i+1 }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.byr }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.bnk }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.fno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.invno }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.invdt }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.br4 ? po.br4 : po.febric_code }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.vsl_sail }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_dt }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;" :class="countDays(po.expected_dt) > 7 ? 'text-danger' : ''">{{ countDays(po.expected_dt) }}</td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{ parseFloat(po.po_value).toFixed(2) }}</td>
                                            </tr>

                                            <tr class="bg-primary text-white">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total PO Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.all_receivable_data.overdue.data.po_value}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Invoice Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.all_receivable_data.overdue.data.invoice_value}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Difference</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.all_receivable_data.overdue.data.diff_value}}</th>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td class="text-center" colspan="12" style="border:1px solid white;text-align: center;">
                                                    <b>Overdue Details</b>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Receive Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Overdue Days</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                            </tr>
                                            <tr>
                                                <td :colspan="12" class="text-center text-danger" style="text-align: center;"><b>No Data Found</b></td>
                                            </tr>
                                        </template>
                                        <tr><td style="height:30px;" colspan="12"></td></tr>
                                        <template v-if="Object.values(received_data.data.all_receivable_data.receivable.master_data).length > 0">
                                            <tr>
                                                <td class="text-center" colspan="12" style="border:1px solid white;text-align: center;">
                                                    <b>Receivable Details</b>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Receive Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Overdue Days</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                            </tr>
                                            <tr v-for="(po,i) in Object.values(received_data.data.all_receivable_data.receivable.master_data)" :key="i">
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ i+1 }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.byr }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.bnk }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.fno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.invno }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.invdt }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.br4 ? po.br4 : po.febric_code }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.vsl_sail }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_dt }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;"></td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{ parseFloat(po.po_value).toFixed(2) }}</td>
                                            </tr>

                                            <tr class="bg-primary text-white">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total PO Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.all_receivable_data.receivable.po_value}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Invoice Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.all_receivable_data.receivable.invoice_value}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Difference</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.all_receivable_data.receivable.diff_value}}</th>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td class="text-center" colspan="12" style="border:1px solid white;text-align: center;">
                                                    <b>Receivable Details</b>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Receive Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Overdue Days</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                            </tr>
                                            <tr>
                                                <td :colspan="12" class="text-center text-danger" style="text-align: center;"><b>No Data Found</b></td>
                                            </tr>
                                        </template>
                                        <tr><td style="height:30px;" colspan="12"></td></tr>
                                        <template v-if="Object.values(received_data.data.all_receivable_data.expected.master_data).length > 0">
                                            <tr>
                                                <td class="text-center" colspan="12" style="border:1px solid white;text-align: center;">
                                                    <b>Expected Details</b>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Receive Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Overdue Days</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                            </tr>
                                            <tr v-for="(po,i) in Object.values(received_data.data.all_receivable_data.expected.master_data)" :key="i">
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ i+1 }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.byr }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.bnk }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.fno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.invno }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.invdt }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.br4 ? po.br4 : po.febric_code }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;"></td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_dt }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;"></td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{ parseFloat(po.po_value).toFixed(2) }}</td>
                                            </tr>

                                            <tr class="bg-primary text-white">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total PO Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.all_receivable_data.expected.po_value}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Invoice Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.all_receivable_data.expected.invoice_value}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Difference</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.all_receivable_data.expected.diff_value}}</th>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td class="text-center" colspan="12" style="border:1px solid white;text-align: center;">
                                                    <b>Expected Details</b>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Expected Receive Date</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Overdue Days</th>
                                                <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                            </tr>
                                            <tr>
                                                <td :colspan="12" class="text-center text-danger" style="text-align: center;"><b>No Data Found</b></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </template>
                                <template v-else>
                                    <tbody>
                                        <tr>
                                            <td class="text-center" :colspan="colspan" style="border:1px solid white;text-align: center;">
                                                <h5 style="font-weight:bold;margin: 0;">
                                                    <b v-if="received_data.report_type === 1">Receivable Details</b>
                                                    <b v-if="received_data.report_type === 2">Overdue Details</b>
                                                    <b v-if="received_data.report_type === 3">Expected Details</b>
                                                    <b v-if="received_data.report_type === 4">Received Details</b>
                                                    <b v-if="received_data.report_type === 5">All Details</b>
                                                </h5>
                                                <p style="font-weight:bold;margin: 0;">Month: {{ received_data.month }}</p>
                                                <!-- <p style="font-weight:bold;margin: 0;">Total Value: $ {{total_value}}</p> -->
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">SL.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Buyer</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Bank</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">File No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Invoice Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Order No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">PO No.</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="received_data.report_type !== 3">BL Date</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">{{ received_data.report_type === 4 ? 'Received Date' : 'Expected Receive Date' }}</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;" v-if="received_data.report_type === 2">Overdue Days</th>
                                            <th class="bg-primary text-white text-center sticky-head2" style="border: 1px solid #dee2e6;text-align: center;">Value</th>
                                        </tr>
                                        <template v-if="Object.values(received_data.data.master_data).length > 0">
                                            <tr v-for="(po,i) in Object.values(received_data.data.master_data)" :key="i">
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ i+1 }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.byr }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.bnk }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.fno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.invno }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.invdt }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.br4 ? po.br4 : po.febric_code }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;" v-if="received_data.report_type !== 3">{{ po.vsl_sail }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_dt }}</td>
                                                <td v-if="received_data.report_type === 2" class="text-center" style="border: 1px solid #dee2e6;text-align: center;" :class="countDays(po.expected_dt) > 7 ? 'text-danger' : ''">{{ countDays(po.expected_dt) }}</td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{ parseFloat(po.po_value).toFixed(2) }}</td>
                                            </tr>

                                            <tr class="bg-primary text-white">
                                                <th :colspan="colspan - 1" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total PO Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.po_value}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white">
                                                <th :colspan="colspan - 1" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Invoice Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.invoice_value}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white">
                                                <th :colspan="colspan - 1" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Difference</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{received_data.data.diff_value}}</th>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td :colspan="colspan" class="text-center text-danger" style="text-align: center;"><b>No Data Found</b></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </template>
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
    name: "MonthlyReceivedDetailsReport",
    props: ["received_data","loader"],
    data() {
        return {
            colspan:11,
        };
    },
    methods: {
        excelNotReceivedDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printNotReceivedData").html());
            location.href = url;
            return false;
        },
        countDays(exp_date)
        {
            var now = moment(new Date()); //todays date
            var end = moment(exp_date); // another date
            var duration = moment.duration(now.diff(end));
            var days = duration.asDays();
            return parseInt(days);
        }
    },
    created()  {
        if(parseInt(this.received_data.report_type) === 1)
        {
            alert(this.received_data.report_type);
            this.colspan = 11;
        }else if(parseInt(this.received_data.report_type) === 2)
        {
            alert(this.received_data.report_type);
            this.colspan = 12;
        }else if(parseInt(this.received_data.report_type) === 3)
        {
            alert(this.received_data.report_type);
            this.colspan = 10;
        }else{
            alert(this.received_data.report_type);
            this.colspan = 11;
        }
    },
}
</script>

<style scoped>
  .sticky-head2{
    position: sticky;
    top:65px;
    z-index: 999;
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

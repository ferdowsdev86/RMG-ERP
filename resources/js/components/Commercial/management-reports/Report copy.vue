<template>
    <div>
        <div v-if="loader">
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
        <div v-else>

            <!-- Start :: Sales Contract Status -->
            <div v-if="fields.report_type === 'sales_contract_monitoring'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">
                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td width="60%" colspan="3" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                    text-align: center;
                                                    text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5"><b>Run Time:</b> {{resultData.run_time}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>UNIT</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>BUYER</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>CONTRACT VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>ILC VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>IMPORT DUE</b><br><small>Contract 75%</small></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>ACCEPTANCE DOCUMENT VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>PAID VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>PAYMENT DUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>EXPORT VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>RECEIVED VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>EXPORT DUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>CONTRACT QTY</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>EXPORT QTY</b></td>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <template v-for="(unit, i) in Object.values(resultData.sales_contracts)">
                                                <template v-for="(buyer, j) in Object.values(unit.buyers)">
                                                    <tr :key="i+'_'+j+'_buyer_total'">
                                                        <td style="text-align:center;" :rowspan="Object.values(unit.buyers).length" v-if="j==0">{{ unit.name }}</td>
                                                        <td style="text-align:center;">{{ buyer.name }}</td>
                                                        <td style="text-align:right;">${{ buyer.sc_value }}</td>
                                                        <td class="hover-bg" @click="buyer_sales_contract(unit.name,buyer,2,1)" style="text-align:right;cursor: pointer;color:rgb(0 130 205) !important;">${{ buyer.imp_value }}</td>
                                                        <td style="text-align:right;"  :style="parseFloat(buyer.imp_due) < 0 ? 'color:red !important;' : ''">${{ buyer.imp_due }}</td>
                                                        <td class="hover-bg" @click="buyer_sales_contract(unit.name,buyer,2,1)" style="text-align:right;cursor: pointer;">${{ buyer.accpt_value }}</td>
                                                        <td class="hover-bg" @click="buyer_sales_contract(unit.name,buyer,2,1)" style="text-align:right;cursor: pointer;">${{ buyer.paid_value }}</td>
                                                        <td class="hover-bg" @click="buyer_sales_contract(unit.name,buyer,2,1)" style="text-align:right;cursor: pointer;">${{ buyer.payment_due_value }}</td>
                                                        <td class="hover-bg" @click="buyer_sales_contract(unit.name,buyer,2,2)" style="text-align:right;cursor: pointer;color:rgb(0 130 205) !important;">${{ buyer.exp_value }}</td>
                                                        <td class="hover-bg" @click="buyer_sales_contract(unit.name,buyer,2,2)" style="text-align:right;cursor: pointer;">${{ buyer.exp_rim_value }}</td>
                                                        <td class="hover-bg" @click="buyer_sales_contract(unit.name,buyer,2,2)" style="text-align:right;cursor: pointer;">${{ buyer.exp_due_value }}</td>
                                                        <td class="hover-bg" @click="buyer_sales_contract(unit.name,buyer,2,2)" style="text-align:right;cursor: pointer;">{{ buyer.sc_po_qty }}</td>
                                                        <td class="hover-bg" @click="buyer_sales_contract(unit.name,buyer,2,2)" style="text-align:right;cursor: pointer;">{{ buyer.exp_po_qty }}</td>
                                                    </tr>
                                                </template>
                                                <tr :key="i+'_unit_total'">
                                                    <td style="text-align:left;" colspan="2"><b>{{ unit.name }} Total</b></td>
                                                    <td style="text-align:right;"><b>${{ unit.sc_value }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,1)" style="text-align:right;cursor: pointer;"><b>${{ unit.imp_value }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,1)" style="text-align:right;cursor: pointer;" :style="parseFloat(unit.imp_due) < 0 ? 'color:red !important;' : ''"><b>${{ unit.imp_due }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,1)" style="text-align:right;cursor: pointer;"><b>${{ unit.accpt_value }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,1)" style="text-align:right;cursor: pointer;"><b>${{ unit.paid_value }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,1)" style="text-align:right;cursor: pointer;"><b>${{ unit.payment_due_value }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,2)" style="text-align:right;cursor: pointer;"><b>${{ unit.exp_value }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,2)" style="text-align:right;cursor: pointer;"><b>${{ unit.exp_rim_value }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,2)" style="text-align:right;cursor: pointer;"><b>${{ unit.exp_due_value }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,2)" style="text-align:right;cursor: pointer;"><b>{{ unit.sc_po_qty }}</b></td>
                                                    <td class="hover-bg" @click="buyer_sales_contract(unit.name,unit,1,2)" style="text-align:right;cursor: pointer;"><b>{{ unit.exp_po_qty }}</b></td>
                                                </tr>
                                                <tr :key="i+'_unit_name_gap'">
                                                    <td style="text-align:left;vertical-align:top !important;height:25px;" colspan="13"></td>
                                                </tr>
                                            </template>
                                            <tr>
                                                <td class="bg-primary" style="text-align:left;" colspan="2"><b>Grand Total</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.sc_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.imp_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;" :style="parseFloat(resultData.imp_due) < 0 ? 'color:red !important;' : ''"><b>${{ resultData.imp_due }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.accpt_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.paid_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.payment_due_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.exp_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.exp_rim_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.exp_due_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.sc_po_qty }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.exp_po_qty }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Sales Contract Status -->

            <!-- Start :: Monthly Payable Monitoring Status -->
            <div v-else-if="fields.report_type === 'monthly_payable_monitoring'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">
                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td width="60%" colspan="3" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                    text-align: center;
                                                    text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" style="text-align: center;"><b>Month:</b> {{ resultData.month }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5"><b>Run Time:</b> {{resultData.run_time}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>BANK</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>FILE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>SUPPLIER</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>ILC</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>ILC VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>PAYABLE AMOUNT</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>PAID AMOUNT</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>DUE AMOUNT</b></td>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <template v-for="(unit, i) in Object.values(resultData.bank_acceptances)">
                                                <tr :key="i">
                                                    <td colspan="8" class="sticky-head2"><b>Unit: {{ unit.name }}</b></td>
                                                </tr>
                                                <template v-for="(bank, j) in Object.values(unit.banks)">
                                                    <template v-for="(file, k) in Object.values(bank.files)">
                                                        <template v-for="(supplier, l) in Object.values(file.suppliers)">
                                                            <tr  v-for="(data, m) in Object.values(supplier.imports)" :key="i+'_'+j+'_'+k+'_'+l+'_'+m">
                                                                <td style="text-align:center;vertical-align: top !important;" :rowspan="parseInt(bank.rows)+Object.values(bank.files).length" v-if="m==0 && l == 0 && k==0">{{ bank.name }}</td>
                                                                <td style="text-align:center;vertical-align: top !important;" :rowspan="file.rows" v-if="m==0 && l == 0">{{ file.file_no }}</td>
                                                                <td style="text-align:left;vertical-align: top !important;text-transform: uppercase;" :rowspan="supplier.rows" v-if="m==0">{{ supplier.name }}</td>
                                                                <td style="text-align:left;">{{ data.lc_no }}</td>
                                                                <td style="text-align:right;">${{ data.lc_value }}</td>
                                                                <td style="text-align:right;">${{ data.payable_amount }}</td>
                                                                <td style="text-align:right;">${{ data.paid_amount }}</td>
                                                                <td style="text-align:right;">${{ data.due_amount }}</td>
                                                            </tr>
                                                        </template>
                                                        <tr :key="i+'_'+j+'_'+k+'_file_total'">
                                                            <td style="text-align:left;" colspan="3"><b>{{ file.file_no }} Total</b></td>
                                                            <td style="text-align:right;"><b>${{ file.lc_value }}</b></td>
                                                            <td style="text-align:right;"><b>${{ file.payable_amount }}</b></td>
                                                            <td style="text-align:right;"><b>${{ file.paid_amount }}</b></td>
                                                            <td style="text-align:right;"><b>${{ file.due_amount }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="i+'_'+j+'_bank_total'">
                                                        <td style="text-align:left;" colspan="4"><b style="margin-left: 10px;">{{ bank.name }} Total</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.lc_value }}</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.payable_amount }}</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.paid_amount }}</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.due_amount }}</b></td>
                                                    </tr>
                                                </template>
                                                <tr :key="i+'_unit_total'">
                                                    <td style="text-align:left;" colspan="4"><b>{{ unit.name }} Total</b></td>
                                                    <td style="text-align:right;"><b>${{ unit.lc_value }}</b></td>
                                                    <td style="text-align:right;"><b>${{ unit.payable_amount }}</b></td>
                                                    <td style="text-align:right;"><b>${{ unit.paid_amount }}</b></td>
                                                    <td style="text-align:right;"><b>${{ unit.due_amount }}</b></td>
                                                </tr>
                                                <tr :key="i+'_unit_name_gap'">
                                                    <td style="text-align:left;vertical-align:top !important;height:25px;" colspan="8"></td>
                                                </tr>
                                            </template>
                                            <tr>
                                                <td class="bg-primary" style="text-align:left;" colspan="4"><b>Grand Total</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.lc_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.payable_amount }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.paid_amount }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.due_amount }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Monthly Payable Monitoring Status -->

             <!-- Start :: Import Payment History -->
             <div v-else-if="fields.report_type === 'import_payment_history'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">
                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td width="60%" colspan="3" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                    text-align: center;
                                                    text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr v-if="resultData.date_range">
                                                <td colspan="5" style="text-align: center;"><b>Payment Date:</b> {{ resultData.date_range }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3"><b>Run Time:</b> {{resultData.run_time}}</td>
                                                <td colspan="2" style="text-align:right;"><b>Total Paid:</b> {{new Intl.NumberFormat('en-IN').format(Object.values(resultData.imports).reduce((total,imp) => parseFloat(total) + parseFloat(imp.amt_pd||0),0))}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <th class="bg-primary sticky-head" style="text-align:center;">SL</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Unit</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Bank</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">File No</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Supplier</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">LC No</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">LC Type</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Item</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">BL No</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Acceptance Date</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Due Date</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Value</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Interest Amount</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Amount Paid</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Payment Date</th>
                                                <th class="bg-primary sticky-head" style="text-align:center;">Exchange Rate</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <template v-if="Object.values(resultData.imports)">
                                                <tr v-for="(imp, i) in Object.values(resultData.imports)" :key="i">
                                                    <td style="text-align:center;">{{ i+1 }}</td>
                                                    <td style="text-align:center;">{{ imp.hr_unit_short_name }}</td>
                                                    <td style="text-align:center;">{{ imp.bnk }}</td>
                                                    <td style="text-align:center;">{{ imp.fno }}</td>
                                                    <td style="text-align:center;text-transform:uppercase;">{{ imp.supp_name }}</td>
                                                    <td style="text-align:center;">{{ imp.ilc_nbr }}</td>
                                                    <td style="text-align:center;">{{ imp.lc_type }}</td>
                                                    <td style="text-align:center;">{{ imp.item }}</td>
                                                    <td style="text-align:center;">{{ imp.tdno1 }}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{ imp.acpdt }}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{ imp.duedt }}</td>
                                                    <td style="text-align:right;">{{ new Intl.NumberFormat('en-IN').format(imp.value) }}</td>
                                                    <td style="text-align:right;">{{ imp.dpi }}</td>
                                                    <td style="text-align:right;">{{ new Intl.NumberFormat('en-IN').format(imp.amt_pd) }}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{ imp.pmtdt }}</td>
                                                    <td style="text-align:right;">{{ imp.exrate }}</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Import Payment History -->

            <!-- Start :: Monthly Receivable Monitoring Report -->
            <div v-else-if="fields.report_type === 'monthly_receivable_monitoring'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">
                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td width="60%" colspan="3" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" style="text-align: center;"><b>Month:</b> {{ resultData.month }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5"><b>Run Time:</b> {{resultData.run_time}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <td class="bg-primary sticky-head" style="text-align:center;" rowspan="2"><b>BANK</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;" rowspan="2"><b>BUYER</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;" rowspan="2"><b>FILE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;" colspan="4"><b>RECEIVABLE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;" rowspan="2"><b>RECEIVED</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;" rowspan="2"><b>TOTAL</b></td>
                                            </tr>
                                            <tr>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>OVERDUE</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>RECEIVABLE</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>EXPECTED</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>TOTAL</b></td>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <template v-for="(unit, i) in Object.values(resultData.master_data)">
                                                <tr :key="i">
                                                    <td colspan="9" class="sticky-head3"><b>Unit: {{ unit.name }}</b></td>
                                                </tr>
                                                <template v-for="(bank, j) in Object.values(unit.banks)">
                                                    <template v-for="(buyer, k) in Object.values(bank.buyers)">
                                                            <tr v-for="(file, l) in Object.values(buyer.files)" :key="i+'_'+j+'_'+k+'_'+l">
                                                                <td :rowspan="parseInt(bank.rows)+Object.values(bank.buyers).length" v-if="l===0 && k===0" style="text-align:center;vertical-align:top !important;">{{ bank.name }}</td>
                                                                <td :rowspan="parseInt(buyer.rows)" v-if="l===0" style="text-align:center;vertical-align:top !important;">{{ buyer.name }}</td>
                                                                <td style="text-align:center;vertical-align:top !important;">{{ file.file_no }}</td>
                                                                <td style="text-align:right;vertical-align:top !important;color:red;" :style="parseFloat(file.overdue) > 0 ? 'cursor: pointer;' : ''" @click="parseFloat(file.overdue) > 0 ? monthlyReceivedDetailsReport(unit.name,bank.name,buyer.name,file.file_no,1,2) : null">
                                                                    ${{ file.overdue }}
                                                                </td>
                                                                <td style="text-align:right;vertical-align:top !important;color:green;" :style="parseFloat(file.receivable) > 0 ? 'cursor: pointer;' : ''" @click="parseFloat(file.receivable) > 0 ? monthlyReceivedDetailsReport(unit.name,bank.name,buyer.name,file.file_no,1,1) : null">
                                                                    ${{ file.receivable }}
                                                                </td>
                                                                <td style="text-align:right;vertical-align:top !important;color:chocolate;" @click="parseFloat(file.expected) > 0 ? monthlyReceivedDetailsReport(unit.name,bank.name,buyer.name,file.file_no,1,3) : null">
                                                                    ${{ file.expected }}
                                                                </td>
                                                                <td style="text-align:right;vertical-align:top !important;color: rgb(0 130 205) !important;" :style="parseFloat(file.total_receivable) > 0 ? 'cursor: pointer;' : ''"  @click="parseFloat(file.total_receivable) > 0 ? monthlyReceivedDetailsReport(unit.name,bank.name,buyer.name,file.file_no,2,5) : null">
                                                                    ${{ file.total_receivable }}
                                                                </td>
                                                                <td style="text-align:right;vertical-align:top !important;color: rgb(0 130 205) !important;" :style="parseFloat(file.received) > 0 ? 'cursor: pointer;' : ''" @click="parseFloat(file.received) > 0 ? monthlyReceivedDetailsReport(unit.name,bank.name,buyer.name,file.file_no,1,4) : null">${{ file.received }}</td>
                                                                <td style="text-align:right;vertical-align:top !important;">${{ file.total }}</td>
                                                            </tr>
                                                            <tr :key="i+'_'+j+'_'+k+'_buyer_total'">
                                                                <td style="text-align:left;" colspan="2"><b style="margin-left: 10px;">{{ buyer.name }} Total</b></td>
                                                                <td style="text-align:right;"><b>${{ buyer.overdue }}</b></td>
                                                                <td style="text-align:right;"><b>${{ buyer.receivable }}</b></td>
                                                                <td style="text-align:right;"><b>${{ buyer.expected }}</b></td>
                                                                <td style="text-align:right;"><b>${{ buyer.total_receivable }}</b></td>
                                                                <td style="text-align:right;"><b>${{ buyer.received }}</b></td>
                                                                <td style="text-align:right;"><b>${{ buyer.total }}</b></td>
                                                            </tr>
                                                    </template>
                                                    <tr :key="i+'_'+j+'_bank_total'">
                                                        <td style="text-align:left;" colspan="3"><b style="margin-left: 10px;">{{ bank.name }} Total</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.overdue }}</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.receivable }}</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.expected }}</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.total_receivable }}</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.received }}</b></td>
                                                        <td style="text-align:right;"><b>${{ bank.total }}</b></td>
                                                    </tr>
                                                </template>
                                                <tr :key="i+'_unit_total'">
                                                    <td style="text-align:left;background-color: #eee;" colspan="3"><b>{{ unit.name }} Total</b></td>
                                                    <td style="text-align:right;background-color: #eee"><b>${{ unit.overdue }}</b></td>
                                                    <td style="text-align:right;background-color: #eee"><b>${{ unit.receivable }}</b></td>
                                                    <td style="text-align:right;background-color: #eee"><b>${{ unit.expected }}</b></td>
                                                    <td style="text-align:right;background-color: #eee"><b>${{ unit.total_receivable }}</b></td>
                                                    <td style="text-align:right;background-color: #eee;"><b>${{ unit.received }}</b></td>
                                                    <td style="text-align:right;background-color: #eee;"><b>${{ unit.total }}</b></td>
                                                </tr>
                                                <tr :key="i+'_unit_name_gap'">
                                                    <td style="text-align:left;vertical-align:top !important;height:25px;" colspan="9"></td>
                                                </tr>
                                            </template>

                                            <tr>
                                                <td class="bg-primary" style="text-align:left;" colspan="3"><b>Grand Total</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.overdue }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.receivable }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.expected }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_receivable }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.received }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Monthly Receivable Monitoring Report -->

            <!-- Start :: Cash Incentive Monitoring Report -->
            <div v-else-if="fields.report_type === 'cash_incentive_monitoring'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">

                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td width="60%" colspan="3" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5"><b>Run Time:</b> {{resultData.run_time}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="cash-incentive-section">
                                    <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>FILE</b></td>
                                                <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BANK</b></td>
                                                <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BUYER</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;" colspan="2"><b>AVAILABLE INVOICE</b></td>
                                                <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>RECEIVED<br> AMOUNT</b></td>
                                                <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>FREIGHT<br> CHARGE</b></td>
                                                <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INSURANCE<br> CHARGE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;" colspan="3"><b>INCENTIVE AMOUNT</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;" colspan="2"><b>MISSED INVOICE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;" colspan="2"><b>APPLIED INVOICE</b></td>
                                                <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>APPLIED<br> INCENTIVE VALUE</b></td>
                                            </tr>
                                            <tr>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>1%</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>4%</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>1%</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>4%</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>TOTAL</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>1%</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>4%</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>1%</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>4%</b></td>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <template v-for="(file, i) in Object.values(resultData.incentives)">
                                                <tr :key="i">
                                                    <td style="text-align:center;vertical-align:top !important;">{{ file.file_no }}</td>
                                                    <td style="text-align:center;vertical-align:top !important;">{{ file.bank }}</td>
                                                    <td style="text-align:center;vertical-align:top !important;">{{ file.buyer }}</td>
                                                    <td style="text-align:center;vertical-align:top !important;background: beige;">{{ file.total_one_percent_invoices }}</td>
                                                    <td style="text-align:center;vertical-align:top !important;background: beige;">{{ file.total_four_percent_invoices }}</td>
                                                    <td style="text-align:right;vertical-align:top !important;background: beige;">${{ parseFloat(file.total_rim_value).toLocaleString('en-US') }}</td>
                                                    <td style="text-align:right;vertical-align:top !important;background: beige;">${{ parseFloat(file.total_freight_value).toLocaleString('en-US') }}</td>
                                                    <td style="text-align:right;vertical-align:top !important;background: beige;">${{ parseFloat(file.total_insurance_value).toLocaleString('en-US') }}</td>
                                                    <td style="text-align:right;vertical-align:top !important;background: beige;">${{ parseFloat(file.total_one_percent_incentive_value).toLocaleString('en-US') }}</td>
                                                    <td style="text-align:right;vertical-align:top !important;background: beige;">${{ parseFloat(file.total_four_percent_incentive_value).toLocaleString('en-US') }}</td>
                                                    <td style="text-align:right;vertical-align:top !important;background: beige;">${{ parseFloat(file.total_incentive_value).toLocaleString('en-US') }}</td>
                                                    <td style="text-align:center;vertical-align:top !important;background: #ffc1d3;">{{ file.one_percent_missed_invoices }}</td>
                                                    <td style="text-align:center;vertical-align:top !important;background: #ffc1d3;">{{ file.four_percent_missed_invoices }}</td>
                                                    <td style="text-align:right;vertical-align:top !important;background: #d3ffd3;">{{ file.one_percent_applied_invoices }}</td>
                                                    <td style="text-align:right;vertical-align:top !important;background: #d3ffd3;">{{ file.four_percent_applied_invoices }}</td>
                                                    <td style="text-align:right;vertical-align:top !important;background: #d3ffd3;">${{ parseFloat(file.applied_incentive_value).toLocaleString('en-US') }}</td>
                                                </tr>

                                            </template>

                                            <tr class="sticky-footer">
                                                <td class="bg-primary" style="text-align:left;" colspan="3"><b>Total</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>{{ resultData.total_one_percent_invoices }}</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>{{ resultData.total_four_percent_invoices }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_rim_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_freight_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_insurance_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_one_percent_incentive_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_four_percent_incentive_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_incentive_value }}</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>{{ resultData.one_percent_missed_invoices }}</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>{{ resultData.four_percent_missed_invoices }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>{{ resultData.one_percent_applied_invoices }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>{{ resultData.four_percent_applied_invoices }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.applied_incentive_value }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 pt-0">
                        <div class="col-md-12 pt-0">
                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                <li class="nav-item" style="position:relative;margin-right: 20px;">
                                    <a data-toggle="tab" class="active amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                        href="#tab_1">
                                        WIP (Applicable To Submit)
                                    </a>
                                </li>
                                <li class="nav-item" style="position:relative;margin-right: 20px;">
                                    <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                        href="#tab_2">
                                        Submitted To Lean Bank
                                    </a>
                                </li>
                                <li class="nav-item" style="position:relative;margin-right: 20px;">
                                    <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                        href="#tab_3">
                                        Submitted To Audit
                                    </a>
                                </li>
                                <li class="nav-item" style="position:relative;margin-right: 20px;">
                                    <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                        href="#tab_4">
                                        Submitted To Bangladesh Bank
                                    </a>
                                </li>
                                <li class="nav-item" style="position:relative;margin-right: 20px;">
                                    <a data-toggle="tab" class="amend-active-tav nav-link" role="tab" aria-controls="home" aria-selected="true"
                                        href="#tab_5">
                                        Cash Received
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="cash-incentive-section">
                            <div class="tabbable">
                                <div class="tab-content no-border">
                                    <div id="tab_1" class="tab-pane in active">
                                        <div class="panel-body pt-0">
                                            <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                                <thead>
                                                    <tr>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>FILE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BANK</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BUYER</b></td>
                                                        <td class="bg-primary sticky-head" style="text-align:center;" colspan="2"><b>AVAILABLE INVOICE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INVOICE AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>RECEIVED AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INCENTIVE AMOUNT</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>1%</b></td>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>4%</b></td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(resultData.wip_incentives).length > 0">
                                                        <tr v-for="(file, i) in Object.values(resultData.wip_incentives)" :key="i">
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.file_no }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.bank }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.buyer }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.one_percent_remaining_invoices }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.four_percent_remaining_invoices }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.total_remaining_invoice_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.total_remaining_rim_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.total_remaining_incentive_value).toLocaleString('en-US') }}</td>
                                                        </tr>

                                                        <tr class="sticky-footer">
                                                            <td class="bg-primary" style="text-align:left;" colspan="3"><b>Total</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.one_percent_remaining_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.four_percent_remaining_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_remaining_invoice_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_remaining_rim_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.total_remaining_incentive_value }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr><td colspan="8" class="text-center text-danger">No Data Found</td></tr>
                                                    </template>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div id="tab_2" class="tab-pane">
                                        <div class="panel-body pt-0">
                                            <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                                <thead>
                                                    <tr>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>FILE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BANK</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BUYER</b></td>
                                                        <td class="bg-primary sticky-head" style="text-align:center;" colspan="2"><b>INVOICE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INVOICE AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>RECEIVED AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INCENTIVE AMOUNT</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>1%</b></td>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>4%</b></td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(resultData.bs_incentives).length > 0">
                                                        <tr v-for="(file, i) in Object.values(resultData.bs_incentives)" :key="i">
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.file_no }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.bank }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.buyer }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.bs_one_percent_applied_invoices }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.bs_four_percent_applied_invoices }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.bs_total_invoice_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.bs_total_rim_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.bs_total_incentive_value).toLocaleString('en-US') }}</td>
                                                        </tr>

                                                        <tr class="sticky-footer">
                                                            <td class="bg-primary" style="text-align:left;" colspan="3"><b>Total</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.bs_one_percent_applied_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.bs_four_percent_applied_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.bs_total_invoice_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.bs_total_rim_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.bs_total_incentive_value }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr><td colspan="8" class="text-center text-danger">No Data Found</td></tr>
                                                    </template>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div id="tab_3" class="tab-pane">
                                        <div class="panel-body pt-0">
                                            <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                                <thead>
                                                    <tr>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>FILE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BANK</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BUYER</b></td>
                                                        <td class="bg-primary sticky-head" style="text-align:center;" colspan="2"><b>INVOICE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INVOICE AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>RECEIVED AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INCENTIVE AMOUNT</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>1%</b></td>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>4%</b></td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(resultData.as_incentives).length > 0">
                                                        <tr v-for="(file, i) in Object.values(resultData.as_incentives)" :key="i">
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.file_no }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.bank }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.buyer }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.as_one_percent_applied_invoices }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.as_four_percent_applied_invoices }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.as_total_invoice_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.as_total_rim_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.as_total_incentive_value).toLocaleString('en-US') }}</td>
                                                        </tr>

                                                        <tr class="sticky-footer">
                                                            <td class="bg-primary" style="text-align:left;" colspan="3"><b>Total</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.as_one_percent_applied_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.as_four_percent_applied_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.as_total_invoice_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.as_total_rim_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.as_total_incentive_value }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr><td colspan="8" class="text-center text-danger">No Data Found</td></tr>
                                                    </template>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div id="tab_4" class="tab-pane">
                                        <div class="panel-body pt-0">
                                            <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                                <thead>
                                                    <tr>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>FILE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BANK</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BUYER</b></td>
                                                        <td class="bg-primary sticky-head" style="text-align:center;" colspan="2"><b>INVOICE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INVOICE AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>RECEIVED AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INCENTIVE AMOUNT</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>1%</b></td>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>4%</b></td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(resultData.bbs_incentives).length > 0">
                                                        <tr v-for="(file, i) in Object.values(resultData.bbs_incentives)" :key="i">
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.file_no }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.bank }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.buyer }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.bbs_one_percent_applied_invoices }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.bbs_four_percent_applied_invoices }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.bbs_total_invoice_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.bbs_total_rim_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.bbs_total_incentive_value).toLocaleString('en-US') }}</td>
                                                        </tr>

                                                        <tr class="sticky-footer">
                                                            <td class="bg-primary" style="text-align:left;" colspan="3"><b>Total</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.bbs_one_percent_applied_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.bbs_four_percent_applied_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.bbs_total_invoice_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.bbs_total_rim_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.bbs_total_incentive_value }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr><td colspan="8" class="text-center text-danger">No Data Found</td></tr>
                                                    </template>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div id="tab_5" class="tab-pane">
                                        <div class="panel-body pt-0">
                                            <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                                <thead>
                                                    <tr>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>FILE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BANK</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>BUYER</b></td>
                                                        <td class="bg-primary sticky-head" style="text-align:center;" colspan="2"><b>INVOICE</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INVOICE AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>RECEIVED AMOUNT</b></td>
                                                        <td rowspan="2" class="bg-primary sticky-head" style="text-align:center;"><b>INCENTIVE AMOUNT</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>1%</b></td>
                                                        <td class="bg-primary sticky-head2" style="text-align:center;"><b>4%</b></td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(resultData.crs_incentives).length > 0">
                                                        <tr v-for="(file, i) in Object.values(resultData.crs_incentives)" :key="i">
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.file_no }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.bank }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.buyer }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.crs_one_percent_applied_invoices }}</td>
                                                            <td style="text-align:center;vertical-align:top !important;">{{ file.crs_four_percent_applied_invoices }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.crs_total_invoice_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.crs_total_rim_value).toLocaleString('en-US') }}</td>
                                                            <td style="text-align:right;vertical-align:top !important;">${{ parseFloat(file.crs_total_incentive_value).toLocaleString('en-US') }}</td>
                                                        </tr>

                                                        <tr class="sticky-footer">
                                                            <td class="bg-primary" style="text-align:left;" colspan="3"><b>Total</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.crs_one_percent_applied_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:center;"><b>{{ resultData.crs_four_percent_applied_invoices }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.crs_total_invoice_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.crs_total_rim_value }}</b></td>
                                                            <td class="bg-primary" style="text-align:right;"><b>${{ resultData.crs_total_incentive_value }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr><td colspan="8" class="text-center text-danger">No Data Found</td></tr>
                                                    </template>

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
            <!-- End :: Cash Incentive Monitoring Report -->

            <!-- Start :: Fund Position Summary Report -->
            <div v-else-if="fields.report_type === 'fund_position_summary'">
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
                <div v-else class="row">
                    <div class="col-sm-12" id="printarea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td width="60%" colspan="3" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5"><b>Run Time:</b> {{resultData.run_time}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head fund-report custom-table" border="1" cellpadding="5">
                                        <thead>

                                            <tr>
                                                <td colspan="3" class="bg-primary sticky-head"></td>
                                                <td colspan="8" class="bg-primary sticky-head" style="text-align:center;"><b>Import</b></td>
                                                <td colspan="10" class="bg-primary sticky-head" style="text-align:center;"><b>Export</b></td>
                                                <td colspan="7" class="bg-primary sticky-head" style="text-align:center;"> <b>Fund Position</b></td>
                                            </tr>
                                            <tr>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Unit</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>File No.</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Buyer</b></td>

                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>BTB Opened</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>BTB %</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>EX Per 75%</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Paid Amount</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Payment Due</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Accp Due</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>BTB Available Amount</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Total Liability</b></td>

                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Exp Order Value</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Export Done</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Export Realized</b></td>
                                                <!-- <td class="bg-primary sticky-head2" style="text-align:center;"><b>Export %</b></td> -->
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Submit For Payment</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Ex-BD</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Ex-Factory</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Document Made</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Shipment Dropped</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Export Due</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Total Receivable</b></td>

                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>PSF</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Encashment</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>DAD</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Total Available Fund</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Net Available Fund</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>Reconciled BTB %</b></td>
                                                <td class="bg-primary sticky-head2" style="text-align:center;"><b>L.S.D</b></td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="resultData.banks.length === 0">
                                                <td colspan="28">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <template v-for="(bank, bankey) in resultData.banks">
                                                    <tr :key="bankey">
                                                        <td colspan="27" class="sticky-head3"><b>{{bank.name}}</b></td>
                                                    </tr>

                                                    <template v-for="(unit, unitkey) in bank.units">
                                                        <tr v-for="(file, fileKey) in unit.files" :key="bankey+unitkey+fileKey">
                                                                <td v-if="fileKey === 0" :rowspan="unit.files.length > 0 ? unit.files.length : 1"  style="text-align:center;">{{ unit.unit_name }}</td>
                                                                <td style="text-align:center;">{{ file.fno }}</td>
                                                                <td style="text-align:center;">{{ file.byr }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.btb_opened).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:center;">{{ file.btb_percentage }}%</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.ex_percentage).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.bills_paid).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.bills_due).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.accp_due).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.btb_due).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;background: #d6f5b0;">${{ parseFloat(file.total_lib).toLocaleString('en-US') }}</td>

                                                                <td style="text-align:right;">${{ parseFloat(file.exp_order_value).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.export_done).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.export_realize).toLocaleString('en-US') }}</td>
                                                                <!-- <td style="text-align:right;">{{ parseFloat(file.exp_percentage) }}%</td> -->
                                                                <td style="text-align:right;">${{ parseFloat(file.sfp).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.xbd).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.xf).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.dm).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.exp_s_ship).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.export_due).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;background: #d6f5b0;">${{ parseFloat(file.total_receivable).toLocaleString('en-US') }}</td>

                                                                <td style="text-align:right; background: #ffcb6c;">${{ parseFloat(file.psf).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right; background: #ffc1d5;">${{ parseFloat(file.others_withdraw).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.dad_balance).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;background: #a6c5ff;">${{ parseFloat(file.total_fund).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:right;">${{ parseFloat(file.net_position).toLocaleString('en-US') }}</td>
                                                                <td style="text-align:center;">{{ file.reconciled_btb }}%</td>
                                                                <td style="text-align:center;">{{ file.lsd }}</td>
                                                        </tr>
                                                        <tr :key="bankey+unitkey+'1'+unit.unit_total_btb_opened">
                                                            <td colspan="3"><b>{{ unit.unit_name }} UNIT TOTAL</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_btb_opened).toLocaleString('en-US') }}</b></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_bills_paid).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_bills_due).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_accp_due).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_btb_due).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;background: #d6f5b0;"><b>${{ parseFloat(unit.unit_total_lib).toLocaleString('en-US') }}</b></td>

                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_exp_order_value).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_export_done).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_export_realize).toLocaleString('en-US') }}</b></td>

                                                            <!-- <td></td> -->
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_sfp).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_xbd).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_xf).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_dm).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_exp_s_ship).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_export_due).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;background: #d6f5b0;"><b>${{ parseFloat(unit.unit_total_receivable).toLocaleString('en-US') }}</b></td>

                                                            <td style="text-align:right; background: #ffcb6c;"><b>${{ parseFloat(unit.unit_total_psf).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right; background: #ffc1d5;"><b>${{ parseFloat(unit.unit_total_others_withdraw).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_dad_balance).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;background: #a6c5ff;"><b>${{ parseFloat(unit.unit_total_total_fund).toLocaleString('en-US') }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(unit.unit_total_net_position).toLocaleString('en-US') }}</b></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="bankey+'2'">
                                                        <td colspan="3" style="background:#eee;"><b>{{bank.name}} BANK TOTAL</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_btb_opened).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;"></td>
                                                        <td style="background:#eee;"></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_bills_paid).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_bills_due).toLocaleString('en-US') }}</b></td>

                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_accp_due).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_btb_due).toLocaleString('en-US') }}</b></td>
                                                        <td style="text-align:right;background: #d6f5b0;"><b>${{ parseFloat(bank.bank_total_lib).toLocaleString('en-US') }}</b></td>

                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_exp_order_value).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_export_done).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_export_realize).toLocaleString('en-US') }}</b></td>

                                                        <!-- <td style="background:#eee;"></td> -->
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_sfp).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_xbd).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_xf).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_dm).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_exp_s_ship).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_export_due).toLocaleString('en-US') }}</b></td>
                                                        <td style="text-align:right;background: #d6f5b0;"><b>${{ parseFloat(bank.bank_total_receivable).toLocaleString('en-US') }}</b></td>

                                                        <td style="text-align:right; background: #ffcb6c;"><b>${{ parseFloat(bank.bank_total_psf).toLocaleString('en-US') }}</b></td>
                                                        <td style="text-align:right; background: #ffc1d5;"><b>${{ parseFloat(bank.bank_total_others_withdraw).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_dad_balance).toLocaleString('en-US') }}</b></td>
                                                        <td style="background: #a6c5ff;text-align:right;"><b>${{ parseFloat(bank.bank_total_total_fund).toLocaleString('en-US') }}</b></td>
                                                        <td style="background:#eee;text-align:right;"><b>${{ parseFloat(bank.bank_total_net_position).toLocaleString('en-US') }}</b></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td class="bg-primary" colspan="3" style=""><b>GRAND TOTAL</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_btb_opened).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"></td>
                                                    <td class="bg-primary" style="text-align:right;"></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_bills_paid).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_bills_due).toLocaleString('en-US') }}</b></td>

                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_accp_due).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_btb_due).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_lib).toLocaleString('en-US') }}</b></td>

                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_exp_order_value).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_export_done).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_export_realize).toLocaleString('en-US') }}</b></td>

                                                    <!-- <td class="bg-primary" style="text-align:right;"></td> -->
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_sfp).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_xbd).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_xf).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_dm).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_exp_s_ship).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_export_due).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_receivable).toLocaleString('en-US') }}</b></td>

                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_psf).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_others_withdraw).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_dad_balance).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_total_fund).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary" style="text-align:right;"><b>${{ parseFloat(resultData.grand_total_net_position).toLocaleString('en-US') }}</b></td>
                                                    <td class="bg-primary"></td>
                                                    <td class="bg-primary"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Fund Position Summary Report -->

            <!-- Start :: Overdue Monitoring Report -->
            <div v-else-if="fields.report_type === 'overdue_monitoring'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">
                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td width="60%" colspan="3" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><b>Run Time:</b> {{resultData.run_time}}</td>
                                                <td colspan="3" style="text-align:right;"><b style="color:red;">Jennyfer Bankruptcy:  ${{resultData.jnf_invoice_value}} Overdue</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">File No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Receive Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Overdue Days</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(po,i) in Object.values(resultData.master_data)" :key="i">
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ i+1 }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.byr }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.bnk }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.fno }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.invno }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.invdt }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.mbm_order }}</td>
                                                <td style="border: 1px solid #dee2e6;">{{ po.po_no }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.bl_date }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_dt }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;" :class="parseInt(po.overdue_days) > 15 ? 'text-danger' : ''">{{ po.overdue_days }}</td>
                                                <td class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{ parseFloat(po.po_value).toLocaleString('en-US') }}</td>
                                            </tr>

                                            <tr class="bg-primary text-white ft1">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total PO Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{parseFloat(resultData.po_value).toLocaleString('en-US')}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white ft2">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Invoice Value</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{parseFloat(resultData.invoice_value).toLocaleString('en-US')}}</th>
                                            </tr>
                                            <tr class="bg-primary text-white ft3">
                                                <th colspan="11" class="text-right" style="border: 1px solid #dee2e6;text-align: right;"><b>Total Difference</b></th>
                                                <th class="text-right" style="border: 1px solid #dee2e6;text-align: right;">${{parseFloat(resultData.diff_value).toLocaleString('en-US')}}</th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Overdue Monitoring Report -->

            <!-- Start :: Monthly Plan Report -->
            <div v-else-if="fields.report_type === 'monthly_plan'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">
                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="25%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td width="50%" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="25%"></td>
                                            </tr>
                                            <tr>
                                                <td width="25%"><b>Run Time:</b> {{resultData.run_time}}</td>
                                                <td width="50%" style="text-align:right;"><b>{{ resultData.from_month }} Total Value:</b> ${{ parseFloat(resultData.from_month_value).toLocaleString('en-US') }}</td>
                                                <td width="25%" style="text-align:right;"><b>After {{ resultData.from_month }} Total Value:</b> ${{ parseFloat(resultData.next_month_value).toLocaleString('en-US') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Unit</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Country</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(po,i) in Object.values(resultData.master_data)" :key="i">
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ i+1 }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.unit }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.buyer }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.order_code }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_no }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.cnt_name }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_qty }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align:right;">${{ po.selling_fob }}</td>
                                                <td style="border: 1px solid #dee2e6;text-align:right;">${{ parseFloat(po.value).toLocaleString('en-US') }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_ex_fty }}</td>
                                                <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ po.expected_dt }}</td>
                                            </tr>

                                            <tr class="bg-primary text-white table-footer">
                                                <th colspan="6" style="text-align:right;"><b>Total</b></th>
                                                <th style="text-align:center;">{{parseFloat(resultData.total_qty).toLocaleString('en-US')}}</th>
                                                <th></th>
                                                <th style="text-align:right;">${{parseFloat(resultData.total_value).toLocaleString('en-US')}}</th>
                                                <th colspan="2"></th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End ::  Monthly Plan Report -->

            <!-- Start :: Monthly Receivable As Per Plan Report -->
            <div v-else-if="fields.report_type === 'monthly_receivable_as_per_plan'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">
                                <div class="col-md-12 pb-0 pl-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                     <button  type="button" class="btn btn-success btn-sm" @click="poLogComparisonModal = true"> <i class="fa fa-history" aria-hidden="true"></i> Log</button>
                                                    <!-- <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a> -->
                                                </td>
                                                <td width="60%" colspan="3" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr>
                                                <td class="pr-0"><b>Run Time:</b> {{resultData.run_time}}</td>
                                                <td class="text-align:center;" colspan="3">
                                                    <div class="d-flex hidden-print justify-content-center" style="margin: 0 auto;">
                                                        <span style="width:15px;height:15px;background:#c7eed8;box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.5);margin-right:5px;"></span>
                                                        <span>Received</span>
                                                        <span style="width:15px;height:15px;background:#f7f3c6;margin-left:10px;margin-right:5px;box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.5);"></span>
                                                        <span>Partial</span>
                                                        <span style="width:15px;height:15px;background:#fff;margin-left:10px;margin-right:5px;box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.5);"></span>
                                                        <span>Receivable</span>
                                                        <span style="width:15px;height:15px;background:#f7c6c5;margin-left:10px;margin-right:5px;box-shadow: 0 1px 1px 0 rgba(0, 0, 0, 0.5);"></span>
                                                        <span>Shipment Failed</span>
                                                    </div>
                                                </td>
                                                <td class="text-right">
                                                    <button @click="outsideMonthDataModal = true" type="button"
                                                    class="btn btn-sm btn-outline-success hidden-print">Receivable Pre/Post Month</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row">
                                    <div class="col-6 pr-0">
                                        <div class="panel border-1 p-1 m-0 mb-1">
                                            <div class="panel-heading p-1 text-center">
                                                <b class="">Order, PO & Invoice Details</b>
                                            </div>
                                            <div class="panel-body p-0">
                                                <table class="table table-bordered table-sm mb-0" id="app-table" >
                                                    <tr class="table-primary">
                                                        <th class="text-center" colspan="2">Stage</th>
                                                        <th class="text-center">Qty</th>
                                                        <th class="text-center">Value</th>
                                                        <!-- <th class="text-center">%</th> -->
                                                    </tr>
                                                    <!-- <tr>
                                                        <td rowspan="5" class="text-center"><b>PO</b></td>
                                                        <td class="text-left">
                                                            Not Yet Ship
                                                        </td>
                                                        <td class="text-center text-danger">
                                                            <a @click="onClickReceiveDetails('po_stage_current_data', 'Not Yet Ship')">{{ resultData.summary.po_stage_current_qty }}</a>
                                                        </td>

                                                        <td rowspan="5" class="text-center ">
                                                            ${{ parseFloat(resultData.summary.po_stage_value).toLocaleString('en-US') }}
                                                        </td>

                                                        <td rowspan="5" class="text-center">
                                                            {{ resultData.summary.po_stage_percent }}%
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Short Ship</td>
                                                        <td class="text-center text-danger">
                                                            <a @click="onClickReceiveDetails('po_short_data', 'Short Ship')">{{ resultData.summary.po_stage_short_qty }}</a>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Pre month Ship</td>
                                                        <td class="text-center">
                                                            <a @click="onClickReceiveDetails('po_stage_previous_data', 'Previous month Ship')">{{ resultData.summary.po_stage_previous_qty }}</a>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Next month Ship</td>
                                                        <td class="text-center">
                                                            <a @click="onClickReceiveDetails('po_stage_next_data', 'Next month Ship')">{{ resultData.summary.po_stage_next_qty }}</a>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Total</b></td>
                                                        <td class="text-center"><b>
                                                            <a @click="onClickReceiveDetails('po_stage_total', 'PO Stage Total')">{{ resultData.summary.po_stage_qty }}</a>
                                                        </b></td>

                                                    </tr> -->

                                                    <tr>
                                                        <td class="text-center" rowspan="5"><b>Confirm</b></td>
                                                        <td class="text-center">Invoice</td>
                                                        <td>
                                                            {{ resultData.summary.invoice_stage_qty }}
                                                            <!-- <br>
                                                            <span style="font-size:11px;">(PO: {{ resultData.summary.invoice_stage_without_excess_qty }} + Excess: {{ resultData.summary.invoice_stage_excess_qty}},&nbsp;Short:&nbsp;{{ resultData.summary.po_stage_short_qty }})</span> -->
                                                        </td>
                                                        <td class="text-right">
                                                            ${{ parseFloat(resultData.summary.invoice_stage_value).toLocaleString('en-US') }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">BL</td>
                                                        <td>
                                                            {{ resultData.summary.bl_stage_qty }}
                                                        </td>
                                                        <td class="text-right">
                                                            ${{ parseFloat(resultData.summary.bl_stage_value).toLocaleString('en-US') }}
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">Received</td>
                                                        <td>
                                                            {{ resultData.summary.export_receive_qty }}
                                                        </td>
                                                        <td class="text-right">
                                                            ${{ parseFloat(resultData.summary.export_receive_value).toLocaleString('en-US') }}
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td class="text-center">Courier</td>
                                                        <td>
                                                            {{ parseInt(resultData.summary.courier_stage_po_qty) + parseInt(resultData.summary.courier_stage_order_qty) }}
                                                        </td>
                                                        <td class="text-right">
                                                            ${{ parseFloat(resultData.summary.courier_stage_po_value+resultData.summary.courier_stage_order_value).toLocaleString('en-US') }}
                                                        </td>

                                                    </tr>

                                                    <tr>
                                                        <td class="text-center"><b>Total</b></td>
                                                        <td  style="white-space: nowrap;">
                                                            <b>{{ parseInt(resultData.summary.invoice_stage_qty) + parseInt(resultData.summary.bl_stage_qty) + parseInt(resultData.summary.export_receive_qty)
                                                             + parseInt(resultData.summary.courier_stage_po_qty) + parseInt(resultData.summary.courier_stage_order_qty) }}</b>
                                                            &nbsp; &nbsp;
                                                            <a @click="onClickBankDetails(['invoice', 'bl', 'received','sample_courier'], 'PO & Invoice Details', 'po')" class="btn btn-success btn-xs">Bank Details</a>
                                                            <a @click="showMonthWiseBuyerReceivable = true;showAllBuyerData=false;" class="btn btn-primary btn-xs pull-right" >Buyer Details</a>
                                                        </td>

                                                        <td class="text-right">
                                                            <b class="text-dark">${{ parseFloat(resultData.summary.invoice_stage_value + resultData.summary.bl_stage_value + resultData.summary.export_receive_value + resultData.summary.courier_stage_po_value + resultData.summary.courier_stage_order_value).toLocaleString('en-US') }}</b>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="text-center" rowspan="3"><b>PO</b></td>
                                                        <td class="text-left" rowspan="3">
                                                            Not Yet Ship
                                                        </td>
                                                        <td>Shipment On Time: {{ resultData.summary.shipmentOnTimeQty }}</td>
                                                        <td class="text-right"  style="white-space: nowrap;">${{ parseFloat(resultData.summary.shipmentOnTimeValue).toLocaleString('en-US') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td  class="text-danger">Shipment Failed: {{ resultData.summary.shipmentFailedQty }}</td>
                                                        <td class="text-right text-danger"  style="white-space: nowrap;">${{ parseFloat(resultData.summary.shipmentFailedValue).toLocaleString('en-US') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-left text-danger" style="white-space: nowrap;">
                                                            <a style="font-weight:bold;color: #f14336!important;" @click="notShippedModalShow('po_stage_current_data')">{{ resultData.summary.po_stage_current_qty }}</a><br>
                                                            <!-- &nbsp;&nbsp;
                                                            <button @click="showChangedData('po_stage_changed_data')" v-if="parseInt(resultData.summary.po_stage_changed_qty) > 0" class="btn btn-xs btn-success">Increase: {{ resultData.summary.po_stage_changed_qty }}</button>
                                                            <button @click="showChangedData('po_stage_changed_data')" v-else-if="parseInt(resultData.summary.po_stage_changed_qty) < 0" class="btn btn-xs btn-danger">Decrease: {{ resultData.summary.po_stage_changed_qty }}</button>
                                                            <button v-else class="btn btn-xs btn-secondary">Deviation: 0</button> -->
                                                            <small class="text-dark">({{resultData.po_confirm_data['PO'].toatl_not_shipped_qty}} + Partial Not Shipped: {{resultData.po_confirm_data['PO'].total_short_qty}})</small>
                                                        </td>

                                                        <td class="text-right"  style="white-space: nowrap;">
                                                            <b>${{ parseFloat(resultData.summary.po_stage_current_value).toLocaleString('en-US') }}</b><br>
                                                            <small>({{resultData.po_confirm_data['PO'].toatl_not_shipped_value}} + Partial Not Shipped: {{resultData.po_confirm_data['PO'].total_short_value}})</small>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center"><b>Order</b></td>
                                                        <td class="text-left">
                                                            Not&nbsp;Yet&nbsp;PO
                                                        </td>
                                                        <td class="text-left text-danger">
                                                            <a @click="notShippedModalShow('order_stage_data')">{{ resultData.summary.order_stage_qty }}</a>
                                                            <!-- &nbsp;&nbsp;
                                                            <button @click="showChangedData('order_stage_changed_data')" v-if="parseInt(resultData.summary.order_stage_changed_qty) > 0" class="btn btn-xs btn-success">Increase: {{ resultData.summary.order_stage_changed_qty }}</button>
                                                            <button @click="showChangedData('order_stage_changed_data')" v-else-if="parseInt(resultData.summary.order_stage_changed_qty) < 0" class="btn btn-xs btn-danger">Decrease: {{ resultData.summary.order_stage_changed_qty }}</button>
                                                            <button v-else class="btn btn-xs btn-secondary">Deviation: 0</button> -->

                                                        </td>

                                                        <td class="text-right ">
                                                            ${{ parseFloat(resultData.summary.order_stage_value).toLocaleString('en-US') }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" class="text-center"><b>Grand Total</b></td>
                                                        <td class="text-left font-weight-bold">
                                                            <a class="cursor-pointer fwb" @click="onClickBankDetails([], 'Shipment Plan', 'exfactory_month')">{{ parseInt(resultData.summary.order_stage_qty) + parseInt(resultData.summary.po_stage_current_qty) + parseInt(resultData.summary.invoice_stage_qty) + parseInt(resultData.summary.bl_stage_qty) + parseInt(resultData.summary.export_receive_qty) }}</a>
                                                            <a @click="showMonthWiseBuyerReceivable = true;showAllBuyerData=true;" class="btn btn-primary btn-xs pull-right" >Buyer Details</a>
                                                        </td>
                                                        <td class="text-right font-weight-bold">
                                                            ${{parseFloat(resultData.summary.order_stage_value+resultData.summary.po_stage_current_value+resultData.summary.invoice_stage_value + resultData.summary.bl_stage_value + resultData.summary.export_receive_value + resultData.summary.courier_stage_po_value + resultData.summary.courier_stage_order_value).toLocaleString('en-US')}}
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 pr-0">
                                        <div class="panel border-1 p-1 m-0 mb-1 text-center">
                                            <div class="panel-heading p-1"><b class="">Receivable Details </b></div>
                                            <div class="panel-body p-0">

                                                <table class="table table-bordered table-sm mb-0" id="app-table" >
                                                    <tr class="table-success">
                                                        <th class="text-left">Stage</th>
                                                        <th class="text-left">Value</th>
                                                    </tr>

                                                    <tr>
                                                        <td class="text-left" > Received</td>
                                                        <td class="text-right">${{ parseFloat(resultData.summary.total_rim_received_value).toLocaleString('en-US') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-left" > Receivable (Confirm)</td>
                                                        <td class="text-right">${{ parseFloat(resultData.summary.invoice_bl_value).toLocaleString('en-US') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-left" >Receivable (Not&nbsp;Yet&nbsp;Ship)</td>
                                                        <td class="text-right">${{ parseFloat(resultData.summary.po_stage_current_value).toLocaleString('en-US') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-left" >Receivable (Not&nbsp;Yet&nbsp;PO)</td>
                                                        <td class="text-right">${{ parseFloat(resultData.summary.order_stage_value).toLocaleString('en-US') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-left" >Overdue<small v-if="parseFloat(resultData.summary.overdue_statement_rcv_value) > 0"><br>(Statement Received)</small></br></td>
                                                        <td class="text-right text-primary" @click="showOverDueDetails" style="cursor:pointer">
                                                            ${{ parseFloat(resultData.summary.overdue_value).toLocaleString('en-US') }}
                                                            <small style="color:black !important;"  v-if="parseFloat(resultData.summary.overdue_statement_rcv_value) > 0"><br>(${{ parseFloat(resultData.summary.overdue_statement_rcv_value).toLocaleString('en-US') }})</small>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-left" ><b>Grant Total</b></td>
                                                        <td class="text-right"><b>${{ parseFloat(resultData.summary.total_rim_received_value + resultData.summary.invoice_bl_value + resultData.summary.po_stage_current_value + resultData.summary.order_stage_value + resultData.summary.overdue_value).toLocaleString('en-US') }}</b></td>
                                                    </tr>

                                                </table>
                                            </div>
                                            <div class="panel-footer p-1 text-danger font-weight-bold" v-if="parseFloat(resultData.summary.jnf_overdue_value) > 0">
                                                {{ 'Jennyfer Bankruptcy: $' + parseFloat(resultData.summary.jnf_overdue_value).toLocaleString('en-US') + ' Overdue' }}
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-3">
                                        <div class="panel border-1 p-1 m-0 mb-1 text-center">
                                            <div class="panel-heading p-1"><b class="">Received Details </b></div>
                                            <div class="panel-body p-0">
                                                <table class="table table-bordered table-sm mb-0" id="app-table" >
                                                    <tr class="table-success">
                                                        <th class="text-left">Stage</th>
                                                        <th class="text-left">Value</th>
                                                    </tr>

                                                    <tr>
                                                        <td class="text-left" >
                                                            Received
                                                            <!-- <br>
                                                            <span class="font-size: 11px;">
                                                                (Base of current month receivable invoice)
                                                            </span> -->
                                                        </td>
                                                        <td class="text-right">${{ parseFloat(resultData.summary.received_stage_value + resultData.summary.current_rim_value + resultData.summary.advance_rim_value).toLocaleString('en-US') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-left" > Due Received (overdue)</td>
                                                        <td class="text-right">${{ parseFloat(resultData.summary.due_rim_value).toLocaleString('en-US') }}</td>
                                                    </tr>
                                                    <!-- <tr>
                                                        <td class="text-left" >Advance Received</td>
                                                        <td class="text-right">${{ parseFloat(resultData.summary.advance_rim_value).toLocaleString('en-US') }}</td>
                                                    </tr> -->

                                                    <tr>
                                                        <td class="text-left" ><b>Grant Total</b></td>
                                                        <td class="text-right"><b>${{ parseFloat(resultData.summary.received_stage_value + resultData.summary.current_rim_value + resultData.summary.due_rim_value + resultData.summary.advance_rim_value).toLocaleString('en-US') }}</b></td>
                                                    </tr>

                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-12 text-right">
                                    <button class="btn btn-success btn-sm mb-2" @click="exportExcel"><i class="fa fa-download" aria-hidden="true"></i> All Stage Excel</button>
                                </div>
                                <div v-for="(received_plan, key) in resultData.po_confirm_data" class="panel border-1 ">
                                    <div class="panel-heading p-1 pl-2">
                                        <div class="row">
                                            <div class="col-3">
                                                <b v-if="key == 'PO'"><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="PO_extend_status = !PO_extend_status" :class="PO_extend_status ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>{{ key }} Stage Details</b>
                                                <b v-else-if="key == 'order'"><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="order_extend_status = !order_extend_status" :class="order_extend_status ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>{{ key }} Stage Details</b>
                                            </div>
                                            <div class="col-7">
                                                <!-- <div class="row" style="padding-top:10px">
                                                    <div v-if="key == 'PO'" class="col p-0 pr-1" v-for="(status, key) in po_status">
                                                      <div class="custom-control custom-checkbox custom-checkbox-color-check text-center">
                                                        <input type="checkbox" class="custom-control-input bg-primary unit" :id="'po-status-'+key" v-model="status.value" :value="status.value" @change="unitChange">
                                                        <label class="custom-control-label" :for="'po-status-'+key"> <p>{{ status.label }}</p></label>
                                                      </div>
                                                    </div>
                                                </div> -->
                                            </div>
                                            <div class="col-2">
                                                <button type="button" v-if="key == 'PO'?PO_extend_status:order_extend_status" class="btn btn-xs btn-outline-success pull-right" @click="onClickExcel('result-section-'+key)"> <i class="fa fa-file-excel-o"></i> {{key}} Excel</button>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="panel-body p-0" v-if="key == 'PO'?PO_extend_status:order_extend_status">
                                        <div :class="Object.values(received_plan.data).length > 8?'report-section-fixed':'min-section-height'" :id="'result-section-'+key">
                                            <table class="table table-bordered table-sm custom-table rcv-data table-head" style="width:100%;margin:0 !important;" border="1">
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
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Short Qty</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Excess Qty</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Act. Ex-Fty Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                        <!-- <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Status</th> -->
                                                        <!-- <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Status</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(po,i) in Object.values(received_plan.data)" :key="i" :style="`background:${po.shipment_failed ? '#f7c6c5' : po.bg};`" class="table-body">
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ i+1 }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.po_qty ?? null }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.short_qty || 0 }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ (po.po_qty - po.actual_po_qty) > 0?(po.po_qty - po.actual_po_qty):0 }}</td>
                                                        <td style="text-align:right;font-size:11px;">${{ po.selling_fob }}</td>
                                                        <td style="text-align:right;font-size:11px;">
                                                            <p v-if="key == 'PO'">
                                                                ${{ parseFloat(po.po_value).toLocaleString('en-US') }}
                                                            </p>
                                                            <p v-else>
                                                                ${{ parseFloat(po.value).toLocaleString('en-US') }}
                                                            </p>
                                                        </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :title="po.shipment_failed ? 'Actual Expected Date: '+po.actual_expected_dt : null">{{ po.expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                        <!-- <td class="text-center" style="text-align: center;font-size:11px;">
                                                            <span class="text-center capitalize">{{ po.po_month_status }}</span>
                                                            <span v-if="(po.actual_po_qty - po.po_qty) > 0">Short</span>
                                                            <span v-else-if="(po.po_qty - po.actual_po_qty) > 0">Excess</span>
                                                        </td> -->
                                                        <!-- <td class="text-center" style="text-align: center;font-size:11px;">{{ po.status }}</td> -->
                                                    </tr>

                                                    <tr class="bg-primary text-white table-footer">
                                                        <th colspan="10" style="text-align:right;"><b>Total</b></th>
                                                        <th style="text-align:center;">{{parseFloat(received_plan.total_qty).toLocaleString('en-US')}}</th>
                                                        <th colspan="2"></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th style="text-align:right;">${{parseFloat(received_plan.total_value).toLocaleString('en-US')}}</th>
                                                        <th colspan="7"></th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel border-1 ">
                                    <div class="panel-heading p-1 pl-2">
                                        <div class="row">
                                            <div class="col-3">
                                                <b><i style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="confirm_extend_status = !confirm_extend_status" :class="confirm_extend_status ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>Confirm Stage Details</b>
                                            </div>
                                            <div class="col-5">

                                            </div>
                                            <div class="col-4 text-right">

                                                <button v-if="confirm_extend_status" type="button" class="btn btn-xs btn-outline-success pull-right" @click="onClickExcel('result-section-Confirm')"> <i class="fa fa-file-excel-o"></i> Confirm Excel</button>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="panel-body p-0" v-if="confirm_extend_status">
                                        <div class="report-section-fixed" :id="'result-section-Confirm'">
                                            <table class="table table-bordered table-sm custom-table rcv-data table-head" style="width:100%;margin:0 !important;" border="1">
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
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Ship Mode</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Qty</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Export Qty</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Short Qty</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Excess Qty</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Act. Ex-Fty Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                        <!-- <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Status</th> -->
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(po,i) in Object.values(resultData.details_data.invoice_bl_stage_data)" :key="i+'_bl'"  class="table-body" :class="po.carry_status === 'yes' ? 'table-info' : ''">
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ i+1 }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.ship_mode }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ (po.actual_po_qty - po.po_qty) > 0?(po.actual_po_qty - po.po_qty):0 }}</td>
                                                        <td style="text-align: center;font-size:11px;">{{ (po.po_qty - po.actual_po_qty) > 0?(po.po_qty - po.actual_po_qty):0 }}</td>
                                                        <td style="text-align:right;font-size:11px;">${{ po.selling_fob }}</td>
                                                        <td style="text-align:right;font-size:11px;">
                                                            ${{ parseFloat(po.value).toLocaleString('en-US') }}
                                                        </td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_fty }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :title="po.carry_status === 'yes' ? 'Actual Expected Date: '+(po.bl_date ? po.actual_bl_expected_dt : po.actual_invoice_expected_dt): null">{{ po.bl_date ? po.bl_expected_dt : po.invoice_expected_dt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                        <!-- <td class="text-center" style="text-align: center;font-size:11px;">
                                                            <span class="text-center capitalize">{{ po.po_month_status }}</span>
                                                            <span v-if="(po.actual_po_qty - po.po_qty) > 0">Short</span>
                                                            <span v-else-if="(po.po_qty - po.actual_po_qty) > 0">Excess</span>
                                                        </td> -->
                                                        <td class="text-center" style="text-align: center;font-size:11px;">
                                                            {{ po.stage_status }}
                                                        </td>
                                                    </tr>
                                                    <template v-for="(inv, invk) in Object.values(resultData.details_data.received_rim_stage_data)">
                                                        <tr v-for="(po, i) in inv.po_data" :key="i+'_'+invk+'_rim'" style="background:#c7eed8;">
                                                            <td class="text-center" style="text-align: center;font-size:11px;">
                                                                {{ po.serial }}
                                                            </td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.ship_mode }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ (po.actual_po_qty - po.po_qty) > 0?(po.actual_po_qty - po.po_qty):0 }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ (po.po_qty - po.actual_po_qty) > 0?(po.po_qty - po.actual_po_qty):0 }}</td>
                                                            <td style="text-align:right;font-size:11px;">${{ po.selling_fob }}</td>
                                                            <td v-if="i === 0" :rowspan="inv.no_of_item" style="text-align:right;font-size:11px;">
                                                                ${{ parseFloat(inv.value).toLocaleString('en-US') }}
                                                            </td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.ex_factory_date }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_expected_dt }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                            <td v-if="i === 0" :rowspan="inv.no_of_item" class="text-center" style="text-align: center;font-size:11px;">
                                                                {{ po.invoice_no }}
                                                            </td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                            <!-- <td class="text-center" style="text-align: center;font-size:11px;">
                                                                <span class="text-center capitalize">{{ po.po_month_status }}</span>
                                                                <span v-if="(po.actual_po_qty - po.po_qty) > 0">Short</span>
                                                                <span v-else-if="(po.po_qty - po.actual_po_qty) > 0">Excess</span>
                                                            </td> -->
                                                            <td class="text-center" style="text-align: center;font-size:11px;">Received</td>
                                                        </tr>
                                                    </template>
                                                    <template v-if="Object.values(resultData.details_data.sample_courier_po_stage_data).length > 0">
                                                        <tr v-for="(po, i) in Object.values(resultData.details_data.sample_courier_po_stage_data)" :key="i+'_courier'">
                                                            <td class="text-center" style="text-align: center;font-size:11px;">
                                                                {{ po.serial }}
                                                            </td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.ship_mode }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ (po.actual_po_qty - po.qty) > 0?(po.actual_po_qty - po.qty):0 }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ (po.qty - po.actual_po_qty) > 0?(po.qty - po.actual_po_qty):0 }}</td>
                                                            <td style="text-align:right;font-size:11px;">${{ po.selling_fob }}</td>
                                                            <td style="text-align:right;font-size:11px;">
                                                                ${{ parseFloat(po.po_value).toLocaleString('en-US') }}
                                                            </td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.ex_factory_date }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">
                                                                {{ po.invoice_no }}
                                                            </td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">Courier</td>
                                                        </tr>
                                                    </template>
                                                    <template v-if="Object.values(resultData.details_data.sample_courier_order_stage_data).length > 0">
                                                        <tr v-for="(po, i) in Object.values(resultData.details_data.sample_courier_order_stage_data)" :key="i+'_courier'">
                                                            <td class="text-center" style="text-align: center;font-size:11px;">
                                                                {{ po.serial }}
                                                            </td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.ship_mode }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.order_qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ (po.actual_po_qty - po.order_qty) > 0?(po.actual_po_qty - po.order_qty):0 }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ (po.order_qty - po.actual_po_qty) > 0?(po.order_qty - po.actual_po_qty):0 }}</td>
                                                            <td style="text-align:right;font-size:11px;">${{ po.selling_fob }}</td>
                                                            <td style="text-align:right;font-size:11px;">
                                                                ${{ parseFloat(po.po_value).toLocaleString('en-US') }}
                                                            </td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.ex_factory_date }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">
                                                                {{ po.invoice_no }}
                                                            </td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">Courier</td>
                                                        </tr>
                                                    </template>
                                                    <tr class="bg-primary text-white table-footer">
                                                        <th colspan="11" style="text-align:right;"><b>Total</b></th>
                                                        <th></th>
                                                        <th style="text-align:center;">{{parseFloat(resultData.summary.invoice_bl_qty + resultData.summary.export_receive_qty + resultData.summary.courier_stage_po_qty + resultData.summary.courier_stage_order_qty).toLocaleString('en-US')}}</th>
                                                        <th colspan="2"></th>
                                                        <th></th>
                                                        <th style="text-align:right;">${{parseFloat(resultData.summary.invoice_bl_value + resultData.summary.export_receive_value + resultData.summary.courier_stage_po_value + resultData.summary.courier_stage_order_value).toLocaleString('en-US')}}</th>
                                                        <th colspan="8"></th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="panel border-1 ">
                                    <div class="panel-heading p-1"><b>Details</b></div>
                                    <div class="panel-body p-0">
                                        <div class="report-section-fixed">
                                            <table class="table table-bordered table-sm custom-table rcv-data" style="width:100%;margin:0 !important;">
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
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Short Qty</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Excess Qty</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Act. Ex-Fty Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                        <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(po,i) in Object.values(resultData.master_data)" :key="i" :style="`background:${po.bg};`">
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ i+1 }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.qty }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ (po.qty - po.po_qty) > 0?(po.qty - po.po_qty):0 }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ (po.po_qty - po.qty) > 0?(po.po_qty - po.qty):0 }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align:right;font-size:11px;">${{ po.selling_fob }}</td>
                                                        <td style="border: 1px solid #dee2e6;text-align:right;font-size:11px;">${{ parseFloat(po.value).toLocaleString('en-US') }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_fty }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                        <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;font-size:11px;">{{ po.status }}</td>
                                                    </tr>

                                                    <tr class="bg-primary text-white table-footer">
                                                        <th colspan="10" style="text-align:right;"><b>Total</b></th>
                                                        <th style="text-align:center;">{{parseFloat(resultData.total_qty).toLocaleString('en-US')}}</th>
                                                        <th></th>
                                                        <th style="text-align:right;">${{parseFloat(resultData.total_value).toLocaleString('en-US')}}</th>
                                                        <th colspan="8"></th>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div> -->

                            </div>
                        </div>
                    </div>
                </div>
                 <!-- Start:: Receivable Order & PO Not Shipped Summary Modal -->
                 <div id="right_modal_item" v-if="notShippedModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 940% !important;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="row w-100">
                                    <div class="col-md-8">
                                        <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                            title="" data-original-title="Back" class="view prev_btn"
                                            @click="notShippedModal=false;"><i class="las la-chevron-left"></i></a>
                                        <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">{{ report_title === 'po_stage_current_data' ? 'Not Yet Ship' : 'Not Yet PO' }} - Summary </h5>
                                        <button type="button" class="btn btn-sm btn-warning ml-3"
                                            @click="showNotShippedDetails(report_title,null,null)">
                                            Show Details
                                        </button>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelNotShippedDownload(report_title)" data-toggle="tooltip" data-placement="top" title="Download Details"
                                            data-original-title="Excel Download" style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-body">
                                <div class="col-md-12 p-0" id="printArea">
                                    <div class="panel">
                                        <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                            <table class="table table-bordered table-sm" border="1" id="dataTable" style="width: auto;margin:0 auto;">
                                                <thead class="bg-primary">
                                                    <tr class="sticky-head-with-bg">
                                                        <th class="text-center font-weight-bold">Month</th>
                                                        <th class="text-center font-weight-bold">Unit</th>
                                                        <th class="text-center font-weight-bold">Total {{ report_title === 'po_stage_current_data' ? 'PO' : 'Order' }}</th>

                                                        <th class="text-center font-weight-bold">Qty</th>
                                                        <th class="text-center font-weight-bold">Total Qty</th>

                                                        <th class="text-center font-weight-bold">Value ($)</th>
                                                        <th class="text-center font-weight-bold">Total Value ($)</th>
                                                        <th class="text-center font-weight-bold">Buyer (Qty)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(shortShippedSummaryData).length > 0">
                                                        <template v-for="(month,i) in Object.values(shortShippedSummaryData)">
                                                            <tr v-for="(unit,j) in Object.values(month.units)" :key="i+'_'+j">
                                                                <td style="text-align:left;vertical-align: top;" v-if="j===0" :rowspan=" Object.values(month.units).length">{{ month.month }}</td>
                                                                <td style="text-align:center;">{{ unit.unit }}</td>
                                                                <td style="text-align:center;">{{ unit.total }}</td>
                                                                <td style="text-align:right;">{{ unit.qty }}</td>
                                                                <td style="text-align:right;vertical-align: top;" v-if="j===0" :rowspan=" Object.values(month.units).length"><b>{{ month.qty }}</b></td>
                                                                <td style="text-align:right;">{{ unit.value }}</td>
                                                                <td style="text-align:right;vertical-align: top;" v-if="j===0" :rowspan=" Object.values(month.units).length"><b>{{ month.value }}</b></td>

                                                                <td style="text-align:left;">{{Object.values(unit.buyers).map(item => item.buyer + ' (' + item.qty+')').join(', ')}}</td>
                                                            </tr>
                                                        </template>
                                                        <tr>
                                                            <td style="text-align:left;" colspan="2"><b>Grand Total</b></td>
                                                            <td style="text-align:center;"><b>{{Object.values(shortShippedSummaryData).reduce((total,item) => parseFloat(total)+parseFloat(item.total||0),0)}}</b></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>{{Object.values(shortShippedSummaryData).reduce((total,item) => parseFloat(total)+parseFloat(item.qty||0),0)}}</b></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>{{Object.values(shortShippedSummaryData).reduce((total,item) => parseFloat(total)+parseFloat(item.value||0),0).toFixed(2)}}</b></td>
                                                            <td></td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End:: Receivable Order & PO Not Shipped Summary Modal -->
                 <!-- Start:: Outside Month Data Modal -->
                 <div id="right_modal_item" v-if="outsideMonthDataModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="row w-100">
                                    <div class="col-md-8">
                                        <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                            title="" data-original-title="Back" class="view prev_btn"
                                            @click="outsideMonthDataModal=false;"><i class="las la-chevron-left"></i></a>
                                        <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">Receivable Pre/Post Month</h5>

                                    </div>
                                    <div class="col-md-4 text-right">
                                        <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelOutsideMonthDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                            data-original-title="Excel Download" style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-body">
                                <div class="col-md-12 p-0" id="printAreaOutsideMonth">
                                    <div class="panel">
                                        <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                            <template v-if="carryOutInvoiceList.shipment_failed.length > 0">
                                                <h4>Shipment Failed</h4>
                                                <table class="table table-bordered table-sm custom-table rcv-data table-head" style="width:100%;margin:0 !important;" border="1">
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
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Short Qty</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Excess Qty</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Act. Ex-Fty Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Expected Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Expected Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Expected Month</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Days<br><small>Due/Advanced</small></th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <tr v-for="(po,i) in carryOutInvoiceList.shipment_failed" :key="i">
                                                            <td class="text-center" style="text-align: center;font-size:11px;">{{ i+1 }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.short_qty || 0 }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ (po.po_qty - po.actual_po_qty) > 0?(po.po_qty - po.actual_po_qty):0 }}</td>
                                                            <td style="text-align:right;font-size:11px;">${{ po.selling_fob }}</td>
                                                            <td style="text-align:right;font-size:11px;">${{ parseFloat(po.po_value).toLocaleString('en-US') }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_fty }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt || po.invoice_expected_dt }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.actual_invoice_expected_dt || po.actual_expected_dt }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ expectedMonth(po.actual_invoice_expected_dt || po.actual_expected_dt) }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;" :style="`color:${daysCalculation(po.expected_dt || po.invoice_expected_dt,po.actual_invoice_expected_dt || po.actual_expected_dt).bg}`">{{ daysCalculation(po.expected_dt || po.invoice_expected_dt,po.actual_invoice_expected_dt || po.actual_expected_dt).daysBetween }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="10"><b>Total</b></td>
                                                            <td style="text-align: right;"><b>{{ carryOutInvoiceList.shipment_failed.reduce((total,{qty}) => parseFloat(total)+parseFloat(qty),0) }}</b></td>
                                                            <td colspan="4"></td>
                                                            <td style="text-align: right;"><b>{{ carryOutInvoiceList.shipment_failed.reduce((total,{po_value}) => parseFloat(total)+parseFloat(po_value),0).toLocaleString('en-US') }}</b></td>
                                                            <td colspan="7"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </template>

                                            <template v-if="carryOutInvoiceList.bl_outside_invoice.length > 0">
                                                <h4 class="mt-3">BL Stage</h4>
                                                <table class="table table-bordered table-sm custom-table rcv-data table-head" style="width:100%;margin:0 !important;" border="1">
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
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Short Qty</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Excess Qty</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Act. Ex-Fty Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Current Expected Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Expected Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Prev. Expected Month</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Days<br><small>Due/Advanced</small></th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(po,i) in carryOutInvoiceList.bl_outside_invoice" :key="i">
                                                            <td class="text-center" style="text-align: center;font-size:11px;">{{ i+1 }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ (po.actual_po_qty - po.po_qty) > 0?(po.actual_po_qty - po.po_qty):0 }}</td>
                                                            <td style="text-align: center;font-size:11px;">{{ (po.po_qty - po.actual_po_qty) > 0?(po.po_qty - po.actual_po_qty):0 }}</td>
                                                            <td style="text-align:right;font-size:11px;">${{ po.selling_fob }}</td>
                                                            <td style="text-align:right;font-size:11px;"> ${{ parseFloat(po.value).toLocaleString('en-US') }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_fty }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_expected_dt }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_expected_dt }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ expectedMonth(po.invoice_expected_dt) }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;" :style="`color:${daysCalculation(po.bl_expected_dt,po.invoice_expected_dt).bg}`">{{ daysCalculation(po.bl_expected_dt,po.invoice_expected_dt).daysBetween }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                            <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="11"><b>Total</b></td>
                                                            <td style="text-align: right;"><b>{{ carryOutInvoiceList.bl_outside_invoice.reduce((total,{po_qty}) => parseFloat(total)+parseFloat(po_qty),0) }}</b></td>
                                                            <td colspan="3"></td>
                                                            <td style="text-align: right;"><b>{{ carryOutInvoiceList.bl_outside_invoice.reduce((total,{value}) => parseFloat(total)+parseFloat(value),0).toLocaleString('en-US') }}</b></td>
                                                            <td colspan="9"></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </template>
                                            <template v-if="carryOutInvoiceList.rim_outside_invoices.flatMap(item => item.po_date).length > 0">
                                                <h4 class="mt-3">Received Stage</h4>
                                                <table class="table table-bordered table-sm custom-table rcv-data table-head" style="width:100%;margin:0 !important;" border="1">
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
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Short Qty</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Excess Qty</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Price</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Value</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">PO Ex-Fty Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Act. Ex-Fty Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">BL Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Date</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Expected Month</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">RDT</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Days<br><small>Due/Advanced</small></th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Invoice No.</th>
                                                            <th class="bg-primary text-white text-center sticky-head" style="text-align: center;">Buyer Ageing</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-for="(inv,invk) in carryOutInvoiceList.rim_outside_invoices">
                                                            <tr v-for="(po,i) in inv.po_data" :key="i+'_'+invk">
                                                                <td class="text-center" style="text-align: center;font-size:11px;">{{ po.serial }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.order_code }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.actual_po_qty }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ (po.actual_po_qty - po.po_qty) > 0?(po.actual_po_qty - po.po_qty):0 }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ (po.po_qty - po.actual_po_qty) > 0?(po.po_qty - po.actual_po_qty):0 }}</td>
                                                                <td style="text-align:right;font-size:11px;">${{ po.selling_fob }}</td>
                                                                <td style="text-align:right;font-size:11px;" v-if="i === 0" :rowspan="inv.po_data.length"> ${{ inv.po_data.reduce((total,{value}) => parseFloat(total)+parseFloat(value||0),0).toLocaleString('en-US') }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.ex_factory_date }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_expected_dt }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ expectedMonth(po.bl_expected_dt) }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;"  :style="`color:${daysCalculation(po.rdt,po.bl_expected_dt).bg}`">{{ daysCalculation(po.rdt,po.bl_expected_dt).daysBetween }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;" v-if="i === 0" :rowspan="inv.po_data.length">{{ po.invoice_no }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                            </tr>
                                                        </template>
                                                        <tr>
                                                            <td colspan="11"><b>Total</b></td>
                                                            <td style="text-align: right;"><b>{{ carryOutInvoiceList.rim_outside_invoices.flatMap(inv => inv.po_data).reduce((total,{po_qty}) => parseFloat(total)+parseFloat(po_qty),0) }}</b></td>
                                                            <td colspan="3"></td>
                                                            <td style="text-align: right;"><b>{{ carryOutInvoiceList.rim_outside_invoices.flatMap(inv => inv.po_data).reduce((total,{value}) => parseFloat(total)+parseFloat(value),0).toLocaleString('en-US') }}</b></td>
                                                            <td colspan="9"></td>
                                                        </tr>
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
                <!-- End:: Outside Month Data Modal -->
                <!-- on click details modal -->
                <div class="modal right fade" id="viewModal" tabindex="-1" role="dialog"
                    aria-labelledby="viewModal" aria-hidden="true" data-backdrop="false">
                    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                        <div class="modal-content">

                            <div class="modal-header">
                                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                    title="" data-original-title="Back to Report">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center" id="modal-title-right">{{ viewInfo.title }} - Details </h5>
                                &nbsp; &nbsp;
                                <button type="button" class="btn btn-sm btn-outline-success pull-right" @click="onClickExcel('as_per_receive_details')"> <i class="fa fa-file-excel-o"></i> Excel</button>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body" id="printId">
                                <div class="row1">
                                    <div class="col p-0">
                                        <div v-if="viewInfo.loader">
                                            <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                        </div>
                                        <div v-else class="panel panel-info" id="as_per_receive_details">
                                            <div class="panel-body p-0 table-responsive" style="height:calc(89vh);overflow:auto">
                                                <div class="row" v-if="viewInfo.summary != null">
                                                    <div class="col"></div>
                                                    <div class="col"></div>
                                                    <div class="col">
                                                        <div class="panel border-1 p-1 m-0 mb-1">
                                                            <div class="panel-heading p-1"><b>Payment Summary</b></div>
                                                            <div class="panel-body p-0">
                                                                <table class="table table-bordered table-sm mb-0" id="app-table" >
                                                                    <tr class="table-primary">
                                                                        <th class="text-center">Stage</th>
                                                                        <th class="text-center">Month</th>
                                                                        <th class="text-center">Amount</th>
                                                                    </tr>
                                                                    <template v-if="typeof viewInfo.summary.received != 'undefined' && typeof viewInfo.summary.received.data != 'undefined'">
                                                                        <tr v-for="(pay, k) in viewInfo.summary.received.data">
                                                                            <td>Received</td>
                                                                            <td>{{ pay.month }}</td>
                                                                            <td>{{ pay.amount }}</td>
                                                                        </tr>
                                                                    </template>
                                                                    <template v-if="typeof viewInfo.summary.not_receive != 'undefined' && typeof viewInfo.summary.not_receive.data != 'undefined'">
                                                                        <tr v-for="(pay, k) in viewInfo.summary.not_receive.data">
                                                                            <td>Not Receive</td>
                                                                            <td>{{ pay.month }}</td>
                                                                            <td>{{ pay.amount }}</td>
                                                                        </tr>
                                                                    </template>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <table class="table table-striped table-bordered" border="1" id="poTable">
                                                    <thead class="">
                                                        <tr class="table-success text-black sticky-head-with-bg">
                                                            <th class="text-center" style="text-align: center;">SL.</th>
                                                            <th class="text-center" style="text-align: center;">Unit</th>
                                                            <th class="text-center" style="text-align: center;">Buyer</th>
                                                            <th class="text-center" style="text-align: center;">Bank</th>
                                                            <th class="text-center" style="text-align: center;">File No</th>
                                                            <th class="text-center" style="text-align: center;">As Unit</th>
                                                            <th class="text-center" style="text-align: center;">Contract No.</th>

                                                            <th class="text-center" style="text-align: center;">Order No.</th>
                                                            <th class="text-center" style="text-align: center;">PO No.</th>
                                                            <th class="text-center" style="text-align: center;">Country</th>
                                                            <th class="text-center" style="text-align: center;">PO Qty</th>
                                                            <th class="text-center" style="text-align: center;">Export Qty</th>
                                                            <th class="text-center" style="text-align: center;">Short Qty</th>
                                                            <th v-if="" class="text-center" style="text-align: center;">Excess Qty</th>
                                                            <th class="text-center" style="text-align: center;">Price ($)</th>
                                                            <th class="text-center" style="text-align: center;">Value ($)</th>
                                                            <th class="text-center" style="text-align: center;">PO Ex-Fty Date</th>
                                                            <th class="text-center" style="text-align: center;">Act.&nbsp;Ex&nbsp;Fty Date</th>
                                                            <th class="text-center" style="text-align: center;">Expected Date</th>
                                                            <th class="text-center" style="text-align: center;">BL Date</th>
                                                            <th class="text-center" style="text-align: center;">RDT</th>
                                                            <th class="text-center" style="text-align: center;">Invoice No.</th>
                                                            <th class="text-center" style="text-align: center;">Buyer Ageing</th>
                                                            <!-- <th class="text-center" style="text-align: center;">PO Status</th> -->
                                                            <!-- <th class="text-center" style="text-align: center;">Status</th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template >
                                                            <tr v-for="(po,i) in viewInfo.data" :style="`background:${po.bg};`" class="table-body">
                                                                <td class="text-center" style="text-align: center;font-size:11px;">{{ i+1 }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.unit }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.buyer }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.bank }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.file_no }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.file_unit }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.contract_no }}</td>
                                                                <td style="text-align: center;font-size:11px;">
                                                                    <a v-if="po.po_no" class="text-success" data-toggle="tooltip" data-placement="top" title="Order Details" data-original-title="" @click="orderHistory(po)">
                                                                        {{ po.order_code }}
                                                                    </a>
                                                                    <a v-else>{{ po.order_code }}</a>
                                                                </td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.po_no }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.cnt_name }}</td>
                                                                <td style="text-align: center;font-size:11px;">
                                                                    <p>
                                                                        {{ po.actual_po_qty }}
                                                                    </p>
                                                                </td>
                                                                <td style="text-align: center;font-size:11px;">{{ po.po_qty }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ (po.actual_po_qty - po.po_qty) > 0?(po.actual_po_qty - po.po_qty):0 }}</td>
                                                                <td style="text-align: center;font-size:11px;">{{ (po.po_qty - po.actual_po_qty) > 0?(po.po_qty - po.actual_po_qty):0 }}</td>
                                                                <td style="text-align:right;font-size:11px;">{{ po.selling_fob }}</td>
                                                                <td style="text-align:right;font-size:11px;">
                                                                    <p v-if="viewInfo.category == 'po_value'">
                                                                        {{ parseFloat(po.po_value).toLocaleString('en-US') }}
                                                                    </p>
                                                                    <p v-else>
                                                                        {{ parseFloat(po.value).toLocaleString('en-US') }}
                                                                    </p>
                                                                </td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.invoice_ex_fty }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.bl_date }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;white-space:nowrap;">{{ po.rdt }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;">{{ po.invoice_no }}</td>
                                                                <td class="text-center" style="text-align: center;font-size:11px;">{{ po.buyer_ageing }}</td>
                                                                <!-- <td class="text-center" style="text-align: center;font-size:11px;">
                                                                    <span class="text-center capitalize">{{ po.po_month_status }}</span>
                                                                    <span v-if="(po.actual_po_qty - po.po_qty) > 0">Short</span>
                                                                    <span v-else-if="(po.po_qty - po.actual_po_qty) > 0">Excess</span>
                                                                </td> -->
                                                                <!-- <td class="text-center" style="text-align: center;font-size:11px;">{{ po.status }}</td> -->
                                                            </tr>

                                                            <tr class="table-footer" style="background:#fff">
                                                                <th colspan="10" style="text-align:right;"><b>Total</b></th>
                                                                <th v-if="viewInfo.title != 'Short Ship'" style="text-align:center;">{{ viewInfo.total_qty }}</th>
                                                                <!-- <th colspan="2"></th> -->
                                                                <th></th>
                                                                <th></th>
                                                                <th v-if="viewInfo.title == 'Short Ship'" style="text-align:center;">{{ viewInfo.total_qty }}</th>
                                                                <th></th>
                                                                <th style="text-align:right;"></th>
                                                                <th colspan="8"></th>
                                                            </tr>
                                                        </template>
                                                    </tbody>
                                               </table>
                                            </div>
                                            <!-- <div class="panel-footer">
                                                <div class="btn-section">
                                                    <div class="submit-invoice invoice-save-btn pull-left p-2">
                                                        <button type="button" class="btn btn-outline-danger" @click="onClickClose"> <i class="fa fa-times"></i> Close &nbsp; </button>
                                                    </div>

                                                </div>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Start:: PO Details Modal-->
                <div id="right_modal_item" v-if="detailsModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 940% !important;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="row w-100">
                                    <div class="col-md-8">
                                        <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                            title="" data-original-title="Back" class="view prev_btn"
                                            @click="detailsModal=false;"><i class="las la-chevron-left"></i></a>
                                        <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">Invoice List</h5>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                            data-original-title="Excel Download" style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-body">
                                <div class="col-md-12">
                                    <div class="row" style="display: grid; grid-template-columns: repeat(9, 1fr);">
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="text" v-model="search.b_name" class="form-control">
                                                <label>Buyer</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="text" v-model="search.bnk" class="form-control">
                                                <label>Bank</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="text" v-model="search.fno" class="form-control">
                                                <label>File</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="text" v-model="search.invno" class="form-control">
                                                <label>Invoice No.</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="text" v-model="search.cnt_name" class="form-control">
                                                <label>Country</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="date" v-model="search.bl_from_date" class="form-control">
                                                <label>BL From Date</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="date" v-model="search.bl_to_date" class="form-control">
                                                <label>BL TO Date</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="date" v-model="search.expected_from_date" class="form-control">
                                                <label>Expected From Date</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="date" v-model="search.expected_to_date" class="form-control">
                                                <label>Expected TO Date</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="text" v-model="search.stl_no" class="form-control">
                                                <label>Style</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="text" v-model="search.order_code" class="form-control">
                                                <label>Order No.</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label">
                                                <input type="text" v-model="search.po_no" class="form-control">
                                                <label>PO No.</label>
                                            </div>
                                        </div>
                                        <div class="col pb-2">
                                            <div class="form-group mb-0 has-float-label text-right">
                                                <button type="button" class="btn btn-sm btn-outline-danger" title="Reset All" @click="resetAll"><i class="fa fa-refresh"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 p-0" id="printArea">
                                    <div class="panel">
                                        <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                            <table class="table table-bordered table-sm w-100" border="1" id="dataTable">
                                                <thead class="bg-primary">
                                                    <tr class="sticky-head-with-bg">
                                                        <th class="text-center font-weight-bold">SL</th>
                                                        <th class="text-center font-weight-bold">Unit</th>
                                                        <th class="text-center font-weight-bold">Buyer</th>
                                                        <th class="text-center font-weight-bold">Bank</th>
                                                        <th class="text-center font-weight-bold">File</th>
                                                        <th class="text-center font-weight-bold">Invoice No.</th>
                                                        <th class="text-center font-weight-bold">Invoice Date</th>
                                                        <th class="text-center font-weight-bold">Country</th>
                                                        <th class="text-center font-weight-bold">BL Date</th>
                                                        <th class="text-center font-weight-bold">Expected Rcv. Date</th>
                                                        <th class="text-center font-weight-bold">Statement Date</th>
                                                        <th class="text-center font-weight-bold">Overdue Days</th>
                                                        <th class="text-center font-weight-bold">Style</th>
                                                        <th class="text-center font-weight-bold">Order</th>
                                                        <th class="text-center font-weight-bold">PO NO.</th>
                                                        <th class="text-center font-weight-bold">Qty</th>
                                                        <th class="text-center font-weight-bold">Price ($)</th>
                                                        <th class="text-center font-weight-bold">Value ($)</th>
                                                        <th class="text-center font-weight-bold">Total Value ($)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="sticky-head3">
                                                        <td colspan="18" style="text-align: right;"><b>Total</b></td>
                                                        <td class="text-right"><b>{{ totalValue }}</b></td>
                                                    </tr>
                                                    <template v-if="invoiceList.length > 0">
                                                        <template v-if="invoiceList.filter(inv => inv.statement_date).length">
                                                            <tr class="table-success">
                                                                <td  colspan="18"><b>Statement Received</b></td>
                                                                <td  class="text-right"><b>{{ Object.values(invoiceList.filter(inv => inv.statement_date)).reduce((total,{value}) => parseFloat(total)+parseFloat(value||0),0)}}</b></td>
                                                            </tr>
                                                            <template v-for="(invoice,i) in invoiceList.filter(inv => inv.statement_date).sort((a, b) => b.overdue_days - a.overdue_days)">
                                                                <tr v-for="(po,j) in invoice.po_list" :key="i+'_'+j">
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length" class="text-center">{{i+1}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.unit_name}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.b_name}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.bnk}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.fno}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.invno}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.invdt}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.cnt_name}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.bl_date}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.expected_dt}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.statement_date}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center" :class="parseInt(invoice.overdue_days) > 15 ? 'text-danger' : ''">{{invoice.overdue_days}}</td>
                                                                    <td style="vertical-align: top;" class="text-center">{{po.stl_no}}</td>
                                                                    <td style="vertical-align: top;" class="text-center">{{po.order_code}}</td>
                                                                    <td style="vertical-align: top;" class="text-center">{{po.po_no}}</td>
                                                                    <td style="vertical-align: top;" class="text-center">{{po.qty}}</td>
                                                                    <td style="vertical-align: top;" class="text-right">{{po.unit_price}}</td>
                                                                    <td style="vertical-align: top;" class="text-right">{{po.po_value}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length" class="text-right">{{invoice.value}}</td>
                                                                </tr>
                                                            </template>
                                                        </template>
                                                        <template v-if="invoiceList.filter(inv => !inv.statement_date).length">
                                                             <tr class="table-warning">
                                                                <td colspan="18"><b>Statement Not Received</b></td>
                                                                <td class="text-right"><b>{{ Object.values(invoiceList.filter(inv => !inv.statement_date)).reduce((total,{value}) => parseFloat(total)+parseFloat(value||0),0)}}</b></td>
                                                            </tr>
                                                            <template v-for="(invoice,i) in invoiceList.filter(inv => !inv.statement_date).sort((a, b) => b.overdue_days - a.overdue_days)">
                                                                <tr v-for="(po,j) in invoice.po_list" :key="i+'_'+j">
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length" class="text-center">{{i+1}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.unit_name}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.b_name}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.bnk}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.fno}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.invno}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.invdt}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.cnt_name}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.bl_date}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.expected_dt}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center">{{invoice.statement_date}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length"  class="text-center" :class="parseInt(invoice.overdue_days) > 15 ? 'text-danger' : ''">{{invoice.overdue_days}}</td>
                                                                    <td style="vertical-align: top;" class="text-center">{{po.stl_no}}</td>
                                                                    <td style="vertical-align: top;" class="text-center">{{po.order_code}}</td>
                                                                    <td style="vertical-align: top;" class="text-center">{{po.po_no}}</td>
                                                                    <td style="vertical-align: top;" class="text-center">{{po.qty}}</td>
                                                                    <td style="vertical-align: top;" class="text-right">{{po.unit_price}}</td>
                                                                    <td style="vertical-align: top;" class="text-right">{{po.po_value}}</td>
                                                                    <td style="vertical-align: top;" v-if="j===0" :rowspan="invoice.po_list.length" class="text-right">{{invoice.value}}</td>
                                                                </tr>
                                                            </template>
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
                </div>
                <!-- End:: overdue Details Modal-->
                <!-- Start:: Outside PO Details Modal-->
                <div id="right_modal_item" v-if="showMonthWiseBuyerReceivable" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 940% !important;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="row w-100">
                                    <div class="col-md-8">
                                        <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                            title="" data-original-title="Back" class="view prev_btn"
                                            @click="showMonthWiseBuyerReceivable=false;"><i class="las la-chevron-left"></i></a>
                                        <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center font-weightr-bold">Buyer Month Wise Receivable Summary</h5>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-warning hidden-print"
                                            @click="printMonthlyReceivedReport()"
                                            data-toggle="tooltip"
                                            data-placement="top"
                                            title=""
                                            data-original-title="Print Report"
                                            style="font-size: 14px"
                                        >
                                            <i class="las la-print"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelOutsideInvoiceDownload" data-toggle="tooltip" data-placement="top" title="Download Details"
                                            data-original-title="Excel Download" style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-body">
                                <div class="col-md-12 p-0" id="printAreaOutside">
                                    <div class="panel">
                                        <div class="panel-body pt-0" id="monthlyBuyerWiseReceivable" style="height:90vh;overflow-y:scroll;">
                                            <table class="table table-borderless" style="width:100%;">
                                                <tbody>
                                                    <tr><td style="text-align:center;"><h3 style="font-weight:bold;margin:0;">Buyer Month Wise Receivable Summary</h3></td></tr>
                                                    <tr><td style="text-align:center;"><h5 style="font-weight:bold;margin:0;">Generated At: {{ resultData.run_time }}</h5></td></tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered table-sm outside-po" border="1" style="margin: 0 auto;width:80%;">
                                                <thead>
                                                    <tr class="sticky-head">
                                                        <th style="text-align: center;">Buyer</th>
                                                        <th style="text-align: center;" v-for="(month_year,j) in outsideInvoice.month_years" :key="j"><i class="fa fa-calendar text-success" aria-hidden="true"></i> {{ month_year }}</th>
                                                        <th style="text-align: center;"><i class="fa fa-usd text-white bg-warning" style="padding: 3px 6px;border-radius: 50%;" aria-hidden="true"></i> Total</th>
                                                        <th style="text-align: center;"> Buyer Percentage <i class="fa fa-percent bg-danger" style="padding: 3px 4px;border-radius: 50%;font-size:10px;" aria-hidden="true"></i></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-for="(buyer,i) in outsideInvoice.buyers">
                                                        <tr :key="i">
                                                            <td style="text-align: center;">{{ buyer }}</td>
                                                            <td style="text-align: right;" v-for="(month_year,j) in outsideInvoice.month_years" :key="i+'_'+j">${{ numberFormat(outsideInvoice.buyer_month_wise_Data[buyer][month_year]||0) }}</td>
                                                            <td style="text-align: right;">${{ numberFormat(Object.values(outsideInvoice.buyer_month_wise_Data[buyer]).reduce((total,value) => parseFloat(total)+parseFloat(value||0),0)) }}</td>
                                                            <td style="text-align: center;">{{ parseFloat(outsideInvoice.grand_total) > 0 ? ((parseFloat(Object.values(outsideInvoice.buyer_month_wise_Data[buyer]).reduce((total,value) => parseFloat(total)+parseFloat(value||0),0))/parseFloat(outsideInvoice.grand_total))*100).toFixed(2) : 0 }}%</td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td style="text-align: right;"><b>Total</b></td>
                                                        <td style="text-align: right;" v-for="(month_year,j) in outsideInvoice.month_years" :key="j"><b>${{ numberFormat(outsideInvoice.month_wise_value[month_year]||0) }}</b></td>
                                                        <td style="text-align: right;"><b>${{ numberFormat(outsideInvoice.grand_total) }}</b></td>
                                                        <td rowspan="2"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: right;"><b>Month Percentage <i class="fa fa-percent bg-danger" style="padding: 3px 4px;border-radius: 50%;font-size:10px;" aria-hidden="true"></i></b></td>
                                                        <td style="text-align: center;" v-for="(month_year,j) in outsideInvoice.month_years" :key="j"><b>{{ parseFloat(outsideInvoice.grand_total) > 0 ? (parseFloat(outsideInvoice.month_wise_value[month_year]||0)/parseFloat(outsideInvoice.grand_total)*100).toFixed(2) : 0 }}%</b></td>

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
                <!-- End:: Outside PO Details Modal-->
                <!-- start:: summary modal -->
                <div class="modal fade apps-modal apps-data-modal" id="bankSummaryModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                    <div class="modal-dialog modal-dialog-centered" role="document" style="left:10% !important;">
                        <div class="modal-content" style="height:auto;left:0%;width: 100% !important; border-radius: 10px;min-height: 100px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                            <div class="content-area p-4">
                                <h4 class="font-weight-bold text-center"> {{ bank_details.title }}</h4>
                                <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelSummaryDownload()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                            data-original-title="Excel Download" style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                <hr>
                                <div v-if="bank_details.category == 'exfactory_month'" class="item_section row">
                                    <!-- <div class="col-2"></div>
                                    <div class='col-8 quick-bom-table table-custom-scrollbar' id="po-list-section" style="height:500px;">
                                        <table class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                            <tr class="bg-primary sticky-head-with-bg">
                                                <th width="20px">Delivery&nbsp;Month</th>
                                                <th>Qty</th>
                                                <th>Value</th>
                                            </tr>
                                            <template v-for="(data, uk) in bank_details.data">
                                                <tr>
                                                    <td>{{ data.year_month }}</td>
                                                    <td>{{ data.qty }}</td>
                                                    <td>{{ parseFloat(data.value).toFixed(2) }}</td>
                                                </tr>
                                            </template>
                                            <tr>
                                                <td><b>Grand&nbsp;Total</b></td>
                                                <td><b>{{ bank_details.total_qty }}</b></td>
                                                <td>
                                                    <b>{{ bank_details.total_value }}</b>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-2"></div> -->
                                    <table class="table table-bordered table-sm" border="1" id="dataTable" style="width: auto;margin:0 auto;">
                                                <thead>
                                                    <tr>
                                                        <th class="text-center font-weight-bold" colspan="7" style="background-color: #c6e0f5;border-color: #c6e0f5;">Shipment Plan</th>
                                                        <th class="text-center font-weight-bold" colspan="5" style="background-color: #c7eed8;border-color: #98dfb6;">Outside Expected</th>
                                                    </tr>
                                                    <tr class="bg-primary">
                                                        <th class="text-center font-weight-bold">Month</th>
                                                        <th class="text-center font-weight-bold">Unit</th>
                                                        <th class="text-center font-weight-bold">Qty</th>
                                                        <th class="text-center font-weight-bold">Total Qty</th>
                                                        <th class="text-center font-weight-bold">Value ($)</th>
                                                        <th class="text-center font-weight-bold">Total Value ($)</th>
                                                        <th class="text-center font-weight-bold">Buyer (Qty)</th>
                                                        <th class="text-center font-weight-bold">Qty</th>
                                                        <th class="text-center font-weight-bold">Total Qty</th>
                                                        <th class="text-center font-weight-bold">Value ($)</th>
                                                        <th class="text-center font-weight-bold">Total Value ($)</th>
                                                        <th class="text-center font-weight-bold">Buyer (Qty)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(bank_details.data).length > 0">
                                                        <template v-for="(month,i) in Object.values(bank_details.data)">
                                                            <tr v-for="(unit,j) in Object.values(month.units)" :key="i+'_'+j">
                                                                <td style="white-space:nowrap;text-align:left;vertical-align: top;" v-if="j===0" :rowspan=" Object.values(month.units).length">{{ month.month }}</td>
                                                                <td style="white-space:nowrap;text-align:center;">{{ unit.unit }}</td>
                                                                <td style="white-space:nowrap;text-align:right;">{{ unit.qty }}</td>
                                                                <td style="white-space:nowrap;text-align:right;vertical-align: top;" v-if="j===0" :rowspan=" Object.values(month.units).length"><b>{{ month.qty }}</b></td>
                                                                <td style="white-space:nowrap;text-align:right;">{{ unit.value }}</td>
                                                                <td style="white-space:nowrap;text-align:right;vertical-align: top;" v-if="j===0" :rowspan=" Object.values(month.units).length"><b>{{ month.value }}</b></td>
                                                                <td style="white-space:nowrap;text-align:left;">{{Object.values(unit.buyers).map(item => item.buyer + ' (' + item.qty+')').join(', ')}}</td>
                                                                <td style="white-space:nowrap;text-align:right;">{{ unit.out_qty }}</td>
                                                                <td style="white-space:nowrap;text-align:right;vertical-align: top;" v-if="j===0" :rowspan=" Object.values(month.units).length"><b>{{ month.out_qty }}</b></td>
                                                                <td style="white-space:nowrap;text-align:right;">{{ unit.out_value }}</td>
                                                                <td style="white-space:nowrap;text-align:right;vertical-align: top;" v-if="j===0" :rowspan=" Object.values(month.units).length"><b>{{ month.out_value }}</b></td>
                                                                <td style="white-space:nowrap;text-align:left;">{{Object.values(unit.buyers).filter(item => parseInt(item.out_qty) > 0).map(item => item.buyer + ' (' + item.out_qty+')').join(', ')}}</td>
                                                            </tr>
                                                        </template>
                                                        <tr class="bg-primary">
                                                            <td style="text-align:left;" colspan="2"><b>Grand Total</b></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>{{Object.values(bank_details.data).reduce((total,item) => parseFloat(total)+parseFloat(item.qty||0),0)}}</b></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>{{Object.values(bank_details.data).reduce((total,item) => parseFloat(total)+parseFloat(item.value||0),0).toFixed(2)}}</b></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>{{Object.values(bank_details.data).reduce((total,item) => parseFloat(total)+parseFloat(item.out_qty||0),0)}}</b></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>{{Object.values(bank_details.data).reduce((total,item) => parseFloat(total)+parseFloat(item.out_value||0),0).toFixed(2)}}</b></td>
                                                            <td></td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                </div>
                                <div v-else class="item_section row">
                                    <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section" style="height:500px;">
                                        <table class="table table-bordered table-hover table-fixed modal-table" border="1r" id="itemList" style="width:70%;margin:0 auto;">
                                            <tr class="bg-primary sticky-head-with-bg text-center">
                                                <!-- <th>Stage</th> -->
                                                <th width="20px">Unit</th>
                                                <th>Bank</th>
                                                <th v-for="col in bank_details.columns" style="text-transform: capitalize;">{{ col.replace(/_/g, " ") }}</th>
                                                <th>Total</th>
                                            </tr>
                                            <template v-for="(unit_data, uk) in bank_details.data">
                                                <tr v-for="(bank_data, ubk) in unit_data.data">
                                                    <td v-if="ubk === 0" :rowspan="unit_data.count" class="vertical-align text-center"> {{ bank_data.unit }} </td>
                                                    <td class="text-center"> {{ bank_data.bank }} </td>
                                                    <td v-for="col in bank_details.columns" class="text-right">
                                                        {{ bank_data.data[col]?parseFloat(bank_data.data[col]).toFixed(2):0 }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ parseFloat(bank_data.total_value).toFixed(2) }}
                                                    </td>
                                                </tr>
                                                <tr class="table-active">
                                                    <td class="text-right"><b>Sub&nbsp;Total</b></td>
                                                    <td></td>
                                                    <td v-for="unit_col in bank_details.columns"  class="text-right">
                                                        <b>{{ unit_data.summary[unit_col]?parseFloat(unit_data.summary[unit_col]).toFixed(2):0}}</b>
                                                    </td>

                                                    <td class="text-right"><b>{{ parseFloat(unit_data.total).toFixed(2) }}</b></td>
                                                </tr>
                                            </template>
                                            <tr class="table-success">
                                                <td class="text-right"><b>Grand&nbsp;Total</b></td>
                                                <td></td>
                                                <td v-for="t_col in bank_details.columns"  class="text-right">
                                                    <b>{{ bank_details.summary[t_col]?parseFloat(bank_details.summary[t_col]).toFixed(2):0}}</b>
                                                </td>
                                                <td  class="text-right">
                                                    <b>{{ bank_details.total_value }}</b>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- end:: summary modal -->

                <div id="right_modal_item" v-if="changedModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 940% !important;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="row w-100">
                                    <div class="col-md-8">
                                        <a style="float:left;" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                                            title="" data-original-title="Back" class="view prev_btn"
                                            @click="changedModal=false;"><i class="las la-chevron-left"></i></a>
                                        <h5 style="float:left;" id="modal-title-right" class="modal-title right-modal-title text-center">{{ changedTitle === 'order_stage_changed_data' ? 'Order Stage Changed Details' : 'PO Stage Changed Details' }} - Summary </h5>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excelChangedDownload(changedTitle)" data-toggle="tooltip" data-placement="top" title="Download Details"
                                            data-original-title="Excel Download" style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-body">
                                <div class="col-md-12 p-0" id="printArea">
                                    <div class="panel">
                                        <div class="panel-body pt-0" id="report-section" style="height:80vh;overflow:scroll;">
                                            <table class="table table-bordered table-sm" border="1" id="dataTable" style="width: 100%;margin:0 auto;">
                                                <thead class="bg-primary">
                                                    <tr class="sticky-head-with-bg">
                                                        <template v-if="changedTitle == 'order_stage_changed_data'">
                                                            <th style="text-align: center;" class="font-weight-bold">SL</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Unit</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Buyer</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Bank</th>
                                                            <th style="text-align: center;" class="font-weight-bold">File No</th>
                                                            <th style="text-align: center;" class="font-weight-bold">As unit</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Contract No.</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Order No.</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Current Qty</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Old Qty</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Deviation Qty</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Current Value ($)</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Old Value ($)</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Deviation Value ($)</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Delivery Date</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Expected Date</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Changed Date</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Buyer Ageing</th>
                                                        </template>
                                                        <template v-else>
                                                            <th style="text-align: center;" class="font-weight-bold">SL</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Unit</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Buyer</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Bank</th>
                                                            <th style="text-align: center;" class="font-weight-bold">File No</th>
                                                            <th style="text-align: center;" class="font-weight-bold">As unit</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Contract No.</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Order No.</th>
                                                            <th style="text-align: center;" class="font-weight-bold">PO No.</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Current Qty</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Old Qty</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Deviation Qty</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Current Value ($)</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Old Value ($)</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Deviation Value ($)</th>
                                                            <th style="text-align: center;" class="font-weight-bold">PO Ex-Fty</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Expected Date</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Changed Date</th>
                                                            <th style="text-align: center;" class="font-weight-bold">Buyer Ageing</th>
                                                        </template>


                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="changedTitle == 'order_stage_changed_data'">
                                                        <tr v-for="(order,i) in  changedData" :key="i">
                                                            <td style="text-align: center;">{{ i+1 }}</td>
                                                            <td style="text-align: center;">{{ order.unit }}</td>
                                                            <td style="text-align: center;">{{ order.buyer }}</td>
                                                            <td style="text-align: center;">{{ order.bank }}</td>
                                                            <td style="text-align: center;">{{ order.file_no }}</td>
                                                            <td style="text-align: center;">{{ order.file_unit }}</td>
                                                            <td style="text-align: center;">{{ order.contract_no }}</td>
                                                            <td style="text-align: center;">{{ order.order_code }}</td>
                                                            <td style="text-align: center;">{{ order.po_no }}</td>
                                                            <td style="text-align: center;">{{ order.order_qty }}</td>
                                                            <td style="text-align: center;">{{ order.old_qty }}</td>
                                                            <td style="text-align: center;">{{ order.changed_qty }}</td>
                                                            <td style="text-align: right;">{{ order.value }}</td>
                                                            <td style="text-align: right;">{{ order.old_value }}</td>
                                                            <td style="text-align: right;">{{ order.changed_value }}</td>
                                                            <td style="text-align: center;">{{ order.po_ex_fty }}</td>
                                                            <td style="text-align: center;">{{ order.expected_dt }}</td>
                                                            <td style="text-align: center;">{{ order.changed_date }}</td>
                                                            <td style="text-align: center;">{{ order.buyer_ageing }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="8" style="text-align:right;"><b>Total</b></td>
                                                            <td style="text-align:center;"><b>{{ changedData.reduce((total,{order_qty}) => parseInt(total) + parseInt(order_qty||0),0) }}</b></td>
                                                            <td style="text-align:center;"><b>{{ changedData.reduce((total,{old_qty}) => parseInt(total) + parseInt(old_qty||0),0) }}</b></td>
                                                            <td style="text-align:center;"><b>{{ changedData.reduce((total,{changed_qty}) => parseInt(total) + parseInt(changed_qty||0),0) }}</b></td>
                                                            <td style="text-align:right;"><b>{{ changedData.reduce((total,{value}) => parseInt(total) + parseInt(value||0),0) }}</b></td>
                                                            <td style="text-align:right;"><b>{{ changedData.reduce((total,{old_value}) => parseInt(total) + parseInt(old_value||0),0) }}</b></td>
                                                            <td style="text-align:right;"><b>{{ changedData.reduce((total,{changed_value}) => parseInt(total) + parseInt(changed_value||0),0) }}</b></td>
                                                            <td colspan="4"></td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr v-for="(order,i) in  changedData" :key="i">
                                                            <td style="text-align: center;">{{ i+1 }}</td>
                                                            <td style="text-align: center;">{{ order.unit }}</td>
                                                            <td style="text-align: center;">{{ order.buyer }}</td>
                                                            <td style="text-align: center;">{{ order.bank }}</td>
                                                            <td style="text-align: center;">{{ order.file_no }}</td>
                                                            <td style="text-align: center;">{{ order.file_unit }}</td>
                                                            <td style="text-align: center;">{{ order.contract_no }}</td>
                                                            <td style="text-align: center;">{{ order.order_code }}</td>
                                                            <td style="text-align: center;">{{ order.po_no }}</td>
                                                            <td style="text-align: center;">{{ order.qty }}</td>
                                                            <td style="text-align: center;">{{ order.old_qty }}</td>
                                                            <td style="text-align: center;">{{ order.changed_qty }}</td>
                                                            <td style="text-align: right;">{{ order.value }}</td>
                                                            <td style="text-align: right;">{{ order.old_value }}</td>
                                                            <td style="text-align: right;">{{ order.changed_value }}</td>
                                                            <td style="text-align: center;">{{ order.po_ex_fty }}</td>
                                                            <td style="text-align: center;">{{ order.expected_dt }}</td>
                                                            <td style="text-align: center;">{{ order.changed_date }}</td>
                                                            <td style="text-align: center;">{{ order.buyer_ageing }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="9" style="text-align:right;"><b>Total</b></td>
                                                            <td style="text-align:center;"><b>{{ changedData.reduce((total,{qty}) => parseInt(total) + parseInt(qty||0),0) }}</b></td>
                                                            <td style="text-align:center;"><b>{{ changedData.reduce((total,{old_qty}) => parseInt(total) + parseInt(old_qty||0),0) }}</b></td>
                                                            <td style="text-align:center;"><b>{{ changedData.reduce((total,{changed_qty}) => parseInt(total) + parseInt(changed_qty||0),0) }}</b></td>
                                                            <td style="text-align:right;"><b>{{ changedData.reduce((total,{value}) => parseInt(total) + parseInt(value||0),0) }}</b></td>
                                                            <td style="text-align:right;"><b>{{ changedData.reduce((total,{old_value}) => parseInt(total) + parseInt(old_value||0),0) }}</b></td>
                                                            <td style="text-align:right;"><b>{{ changedData.reduce((total,{changed_value}) => parseInt(total) + parseInt(changed_value||0),0) }}</b></td>
                                                            <td colspan="4"></td>
                                                        </tr>
                                                    </template>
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
            <!-- End ::  Monthly Receivable As Per Plan Report -->

            <!-- Start :: Monthly Receivable As Per Plan Report -->
            <div v-else-if="fields.report_type === 'receivable_vs_shipped'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">
                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <a :href="urldata" target="_blank"
                                                        type="button"
                                                        class="btn btn-sm btn-success hidden-print"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Excel Download"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="fa fa-file-excel-o"></i>
                                                    </a>
                                                </td>
                                                <td width="60%" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr>
                                                <td width="100%" colspan="3"><b>Run Time:</b> {{resultData.run_time}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm custom-table" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">SL.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Unit</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Bank</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Buyer</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Order No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">PO No.</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Country</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Price</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">PO Ex-Fty Date</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Expected Date AS PO</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Invoice</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Shipped Qty</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Shipped Value</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Expected Date AS Invoice</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">Invoice Stage</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(po,i) in Object.values(resultData.master_data)">
                                                <tr v-for="(inv,j) in Object.values(po.invoice_list)" :key="i+'_'+j">
                                                    <td v-if="j === 0" :rowspan="po.rows" class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ i+1 }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" style="border: 1px solid #dee2e6;text-align: center;">{{ po.unit }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" style="border: 1px solid #dee2e6;text-align: center;">{{ po.bank }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" style="border: 1px solid #dee2e6;text-align: center;">{{ po.buyer }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">{{ po.order_code }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">{{ po.po_no }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">{{ po.cnt_name }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" style="border: 1px solid #dee2e6;text-align: center;">{{ po.po_qty }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" style="border: 1px solid #dee2e6;text-align:right;">${{ po.selling_fob }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" style="border: 1px solid #dee2e6;text-align:right;">${{ parseFloat(po.value).toLocaleString('en-US') }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" class="text-center" style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">{{ po.po_ex_fty }}</td>
                                                    <td v-if="j === 0" :rowspan="po.rows" class="text-center" style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">{{ po.expected_dt }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ inv.inv_no }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;">{{ inv.inv_qty }}</td>
                                                    <td style="border: 1px solid #dee2e6;text-align: right;">{{ parseFloat(inv.inv_value).toLocaleString('en-US') }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">{{ inv.inv_exfty ? inv.inv_exfty : 'X' }}</td>
                                                    <td class="text-center" style="border: 1px solid #dee2e6;text-align: center;white-space:nowrap;">{{ inv.stage ? inv.stage : 'X' }}</td>
                                                </tr>
                                            </template>


                                            <tr class="bg-primary text-white table-footer">
                                                <th colspan="7" style="text-align:right;"><b>Total</b></th>
                                                <th style="text-align:center;">{{parseFloat(resultData.total_qty).toLocaleString('en-US')}}</th>
                                                <th></th>
                                                <th style="text-align:right;">${{parseFloat(resultData.total_value).toLocaleString('en-US')}}</th>
                                                <th colspan="3"></th>
                                                <th style="text-align:center;">{{parseFloat(resultData.shipped_qty).toLocaleString('en-US')}}</th>
                                                <th style="text-align:right;">${{parseFloat(resultData.shipped_value).toLocaleString('en-US')}}</th>
                                                <th colspan="2"></th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End ::  Monthly Receivable As Per Plan Report -->

            <!-- Start :: Monthly Receivable Vs Payable Report -->
            <div v-else-if="fields.report_type === 'monthly_receivable_payable'">
                <MonthlyReceivableVsPayable :report_data="resultData" />
            </div>
            <!-- End ::  Monthly Receivable Vs Payable Report -->
            <!-- Start :: Monthly Export Challan & Invoice Report -->
            <div v-else-if="fields.report_type === 'export_challan_vs_invoice'">
                <ExportChallanInvoice :report_data="resultData" />
            </div>
            <!-- End ::  Monthly Export Challan & Invoice Report -->

            <!-- Start :: Monthly Receivable As Per Plan Report -->
            <div v-else-if="fields.report_type === 'file_wise_bank_account'">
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
                <div v-else class="row">
                    <div class="col-sm-12 pt-0" id="printArea">
                        <div class="panel">
                            <div class="panel-body pt-0" id="report-section">
                                <div class="col-md-12 pb-0" style="width:100%;">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printCustomReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-success hidden-print"
                                            @click="excel2Download()" data-toggle="tooltip" data-placement="top" title="Download Details"
                                            data-original-title="Excel Download" style="font-size: 14px">
                                            <i class="fa fa-file-excel-o"></i>
                                        </button>
                                                </td>
                                                <td width="60%" style="text-align:center;" class="report-head">
                                                    <h5 class="report-title"
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: uppercase;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td width="20%"></td>
                                            </tr>
                                            <tr>
                                                <td width="100%" colspan="3"><b>Run Time:</b> {{resultData.run_time}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm custom-table" border="1" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">UNIT</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">FILE NO</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">BANK</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;" v-for="(acc,i) in resultData.accounts" :key="i">($) {{acc}}</th>
                                                <th class="bg-primary text-white text-center sticky-head" style="text-align: center;white-space:nowrap;">($) TOTAL</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-id="Object.values(resultData.master_data).length > 0">
                                                <tr v-for="(file,i) in Object.values(resultData.master_data)" :key="i">
                                                   <td style="text-align: center;">{{ file.unit }}</td>
                                                   <td style="text-align: center;">{{ file.file_no }}</td>
                                                   <td style="text-align: center;">{{ file.bank }}</td>
                                                   <td style="text-align: right;" v-for="(acc,i) in resultData.accounts" :key="i">{{ numberFormat(file['accounts'][i]) }}</td>
                                                   <td style="text-align: right;">{{ numberFormat(file.total_amount) }}</td>
                                                </tr>
                                            </template>

                                            <tr class="bg-primary text-white table-footer">
                                                <th colspan="3" style="text-align:right;"><b>Total</b></th>
                                                <th style="text-align:right;" v-for="(acc,i) in resultData.accounts" :key="i">{{numberFormat(resultData['accounts_total'][i])}}</th>
                                                <th style="text-align:right;">{{numberFormat(resultData.total_amount)}}</th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End ::  Monthly Receivable As Per Plan Report -->

            <!-- Start :: Dynamic Report Builder (Arman)-->
            <div v-else>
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
                <div v-else class="row">
                    <div
                        class="pr-0"
                        :class="
                            availableColumnSection === true ? 'col-md-2' : ''
                        "
                        v-if="availableColumnSection"
                    >
                        <div class="panel" style="height: 98%">
                            <div class="panel-body">
                                <div
                                    class="form-group mb-2 report-section-fixed"
                                >
                                    <label for="" class="m-0 fwb"
                                        ><h6 class="font-weight-bold">Available Column</h6></label
                                    >
                                    <hr class="mt-2" />
                                    <div
                                        class="custom-control custom-checkbox custom-checkbox-color-check"
                                        v-for="column in availcolumn"
                                        :key="column.sl"
                                    >
                                        <input
                                            type="checkbox"
                                            v-model="fields.columns"
                                            :value="column"
                                            :id="column.sl"
                                            checked="checked"
                                            class="custom-control-input bg-primary sta"
                                            @change="availableColumnChagne"
                                        />
                                        <label
                                            :for="column.sl"
                                            class="custom-control-label capitalize"
                                            v-html="columnName(column)"
                                        ></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        :class="
                            availableColumnSection === true
                                ? 'col-md-10'
                                : 'col-md-12'
                        "
                    >
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">
                                    <div class="row">
                                        <div class="col-sm-3" style="width: 25%; float: left">
                                            <button type="button" class="btn btn-sm btn-primary hidden-print" @click="
                                                    availableColumnSection =
                                                        !availableColumnSection
                                                " data-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Available Column" style="font-size: 14px">
                                                <i :class="availableColumnSection ? 'las la-times' : 'las la-bars'"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning hidden-print"
                                                @click="printDynamicReport()" data-toggle="tooltip"
                                                data-placement="top" title="" data-original-title="Print Report"
                                                style="font-size: 14px">
                                                <i class="las la-print"></i>
                                            </button>

                                            <a :href="urldata" target="_blank" class="btn btn-sm btn-success hidden-print"
                                                id="excel" data-toggle="tooltip" data-placement="top" title=""
                                                data-original-title="Excel Download"><i
                                                    class="fa fa-file-excel-o"></i></a>
                                        </div>
                                        <div class="col-sm-6 report-title" :class="fields.report_type === 'po_wise_ex_fty' || fields.report_type === 'po_wise_ex_bd' || fields.report_type === 'export_history' ? 'w-100 text-center' : ''" style="width: 50%; float: left;">
                                            <h4 style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: uppercase;
                                                ">
                                                {{ reportName }} Report
                                            </h4>
                                            <h5 v-if="
                                                    (fields.report_type ===
                                                    'import_bill_due_monitoring' || fields.report_type === 'export_bill_receive') && getData.date_range
                                                " style="text-align: center">
                                                Date
                                                <b>:
                                                    {{ getData.date_range }}</b>
                                            </h5>
                                            <h5 v-if="
                                                    fields.report_type ===
                                                    'import_bill_due_monitoring' || fields.report_type === 'export_bill_receive'
                                                " style="text-align: center">
                                                Total Value
                                                <b>:
                                                    $ {{ getData.total_value }}</b>
                                            </h5>

                                        </div>
                                        <div class="col-sm-3" style="width: 25%; float: left"></div>
                                        <div class="col-md-12" v-if="
                                                fields.report_type ===
                                                'shipment_schedule'
                                            ">
                                            <div class="row">
                                                <div class="col-md-4 text-left">
                                                    <b>Unit: </b>
                                                    <b v-if="getData.unit">{{
                                                        getData.unit
                                                    }}</b>
                                                    <b v-else>ALL Unit</b>
                                                </div>
                                                <div v-if="
                                                        getData.input
                                                            .date_type ===
                                                        'month'
                                                    " class="col-md-4 text-center">
                                                    <b>Month: </b><b v-if="getData.month">{{
                                                        getData.month
                                                    }}</b><b v-else>ALL Month</b>
                                                </div>
                                                <div v-else class="col-md-4 text-center">
                                                    <template v-if="
                                                            getData.input
                                                                .from_date &&
                                                            getData.input
                                                                .to_date
                                                        ">
                                                        <b>From: </b><b v-if="
                                                                getData.input
                                                                    .from_date
                                                            ">{{
                                                                getData.input
                                                                    .from_date
                                                            }}
                                                            , </b><b v-else>
                                                            &nbsp;&nbsp;&nbsp;&nbsp;,
                                                        </b>
                                                        <b>To: </b><b v-if="
                                                                getData.input
                                                                    .to_date
                                                            ">{{
                                                                getData.input
                                                                    .to_date
                                                            }}</b><b v-else>&nbsp;&nbsp;&nbsp;&nbsp;</b>
                                                    </template>
                                                </div>
                                                <div v-if="
                                                        getData.input
                                                            .date_type ===
                                                        'month'
                                                    " class="col-md-4 text-right">
                                                    <b>Year: </b><b v-if="getData.year">{{
                                                        getData.year
                                                    }}</b><b v-else>ALL</b>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 mb-3" v-if="
                                                fields.report_type ===
                                                    'style_details' ||
                                                fields.report_type ===
                                                    'production_status' ||
                                                fields.report_type ===
                                                    'order_details' ||
                                                fields.report_type ===
                                                    'shipment_schedule'
                                            ">
                                            <div class="icon-input">
                                                <input class="form-control float-right" style="width: 250px" type="text"
                                                    v-model="searchValue" @input="
                                                        setSearchBoxTextToUrlParam
                                                    " />
                                                <i class="fa fa-search"></i>
                                            </div>

                                            <!-- <input type="text" v-model="searchValue" @input="setSearchBoxTextToUrlParam" class="form-control float-right" style="width:250px;" /> -->
                                        </div>
                                        <div class="w-100 col-md-12" style="margin-bottom: 10px;">
                                            <div style="width:50%;float:left;text-transform: uppercase;"><b>Run TIme: </b>{{  getDateTime() }}</div>
                                            <div style="width:50%;float:left;text-align: right;text-transform: uppercase;"><b>Generated By:</b> {{ attributes.generator_name }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head table-sm" style="
                                            width: 100%;
                                            border: 0 !important;
                                            margin-bottom: 0;
                                            font-size: 14px;
                                            text-align: left;
                                        " border="1" cellpadding="5">
                                        <thead>
                                            <th v-for="(col, key) in columnSequence" :key="key"
                                                class="cursor-pointer text-center bg-primary text-white" style="white-space: nowrap;"
                                                @click="sortBy(col.name)">
                                                <span :style="fields.report_type === 'export_history' ? 'text-transform:uppercase;' : 'text-transform:capitalize;'" v-html="columnName(col)"></span>
                                                <span class="dataTables_filter" style="position: absolute;right: 0;">
                                                    <i :class="
                                                            sort.field ===
                                                                col.name &&
                                                            sort.desc
                                                                ? 'las la-sort-amount-down'
                                                                : 'las la-sort-amount-up'
                                                        "></i>
                                                </span>
                                            </th>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(d, key) in sortedData" :key="key">
                                                <td  style="white-space: nowrap;" :style="numeric_columns.includes(col.name) ? 'text-align:right;' : (center_columns.includes(col.name) ? 'text-align:center;' : 'text-align:left;') " v-for="(
                                                        col, key2
                                                    ) in columnSequence" :key="key2">
                                                    <p>
                                                        {{ d[col.name] }}
                                                    </p>
                                                </td>
                                            </tr>
                                            <tr v-if="resultData.length === 0">
                                                <td :colspan="
                                                        fields.columns.length
                                                    ">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Dynamic Report Builder-->
        </div>
        <BuyerSalesContractDetails v-if="BSCDetails" :sc_data="sc_data" :type="sc_report_type" :imp_exp="imp_exp" @hideModal="BSCDetails = false" />
        <MonthlyReceivedDetailsReport v-if="MonthlyReceivedDetails" :received_data="received_data" :loader="subloader" @hideModal="MonthlyReceivedDetails = false" />
        <OrderSummaryModal v-if="orderSummaryFlag" :item="invoice_data" @hideModal="orderSummaryFlag = false" />
        <MonthlyReceivableLogComparison v-if="poLogComparisonModal" :fields="fields" :resultData="resultData" @hideModal="poLogComparisonModal = false"  />
    </div>

</template>
<script>
import moment from "moment";
import BuyerSalesContractDetails from "./BuyerSalesContractDetails.vue";
import MonthlyReceivedDetailsReport from "./MonthlyReceivedDetailsReport.vue";
import MonthlyReceivableVsPayable from "./MonthlyReceivableVsPayable.vue";
import ExportChallanInvoice from "./ExportChallanInvoice.vue";
import MonthlyReceivableLogComparison from "./MonthlyReceivableLogComparison.vue";
import OrderSummaryModal from "../../Merch/reports/OrderSummaryModal.vue";
import * as XLSX from 'xlsx-js-style';
export default {
    name: "filterCommercialManagementReport",
    components: {
        BuyerSalesContractDetails,
        MonthlyReceivedDetailsReport,
        OrderSummaryModal,
        MonthlyReceivableVsPayable,
        ExportChallanInvoice,MonthlyReceivableLogComparison
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            orderSummaryFlag: false,
            subloader: true,
            bfloader: false,
            availableColumnSection: false,
            BSCDetails: false,
            MonthlyReceivedDetails: false,
            poLogComparisonModal:false,
            resultData: [],
            getData: [],
            buyerDetails:[],
            detailsModal:false,
            order_extend_status: false,
            PO_extend_status: false,
            confirm_extend_status: false,
            showMonthWiseBuyerReceivable: false,
            search:{
                b_name:'',
                bnk:'',
                fno:'',
                invno:'',
                cnt_name:'',
                bl_from_date:'',
                bl_to_date:'',
                expected_from_date:'',
                expected_to_date:'',
                stl_no:'',
                order_code:'',
                po_no:'',
            },
            viewInfo: {
                loader: false,
                category: 'po_value',
                total_qty: '',
                title: '',
                summary: null,
                data: []
            },
            bank_details: {
                'category': null,
                'title': null,
                'columns': [],
                'data': [],
                'summary': null,
                'total_value' : 0,
                'total_qty' : 0
            },
            po_status:[
                {label: 'All', value: 'all', checked: true},
                {label: 'Not Yet Ship', value: 'current', checked: true},
                {label: 'Short Ship', value: 'short'},
                {label: 'Pre month Ship', value: 'previous', checked: true},
                {label: 'Next month Ship', value: 'next', checked: true},
            ],
            numeric_columns:['ship_qty','ship_value','po_qty','po_value','excess_short','excess_short_value','actual_fob','discount_fob','pkg','qty','gross_weight','net_weight','cbm','value','ram','insurance_charge','fc_amount','cd_amount','fcy_amount','fcc_charge','ex_rate'],
            center_columns:['file_no','buyer','invoice_no','ex_fty','bl_date','production_unit','bank','invoice_date','exp_date','shipping_mode','ex_factory_date','vessel_sail','staffing_date','eta_bd','etd_bd','examine_date','assessment_date','bl_date','etd_hub','eta_dest','cus_noting','vessel_berth','ship_bill_date','fcr_date','courier_date','doc_sub_to_buyer','payment_sub_date','bl_surrender_date','bank_sub_date','rdt','payment_due_date'],
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
            searchValue: "",
            urldata: "",
            sc_data:{},
            received_data:{},
            sc_report_type:'',
            imp_exp:'',
            notShippedModal:false,
            shortShippedSummaryData:[],
            report_title:'',
            changedData:[],
            changedModal:false,
            changedTitle:null,
            outsideMonthDataModal:false,
            showAllBuyerData:false
        };
    },
    props: ["attributes", "fields", "availcolumn","static_reports"],

    computed: {
        columnSequence() {
            $(".app-loader").hide();
            return _.orderBy(this.fields.columns, "sl", "asc");
        },

        sortedData: function () {
            let self = this;
            let field = self.sort.field;
            // if (field === "designation") {
            //   field = "grade_sequence";
            // } else if (field === "unit") {
            //   field = "unit_sequence";
            // } else if (field === "service_length") {
            //   field = "service_count";
            // }
            $(".app-loader").hide();
            this.$nextTick(() => {
                $('[data-toggle="tooltip"]').tooltip();
            });
            try {
                let resultArray = $.map(
                    self.resultData,
                    function (value, index) {
                        return [value];
                    }
                );

                $(".app-loader").hide();
                return resultArray.sort((a, b) => {
                    let modifier = 1;
                    if (self.sort.desc) modifier = -1;
                    if (self.sort.format === "digit") {
                        if (self.sort.desc) {
                            return a[field] - b[field];
                        } else {
                            return b[field] - a[field];
                        }
                    } else {
                        if (a[field] < b[field]) return -1 * modifier;
                        if (a[field] > b[field]) return 1 * modifier;
                        return 0;
                    }
                });
            } catch (error) {
                console.log(error);
            }
        },
        reportName() {
            return this.fields.report_type.replace(/(?:_)/g, " ");
        },
        invoiceList()
        {
            let invoiceData = JSON.parse(JSON.stringify(this.buyerDetails));
            if(invoiceData.length > 0)
            {
                if(this.search.b_name || this.search.stl_no || this.search.order_code ||
                    this.search.po_no || this.search.cnt_name || this.search.bnk || this.search.fno || this.search.invno ||
                    this.search.bl_from_date || this.search.bl_to_date || this.search.expected_from_date || this.search.expected_to_date
                )
                {
                    return  Object.values(invoiceData).filter(invoice => {
                        const matchesFields = (
                        (!this.search.b_name || invoice.b_name.includes(this.search.b_name)) &&
                        (!this.search.bnk || invoice.bnk.includes(this.search.bnk)) &&
                        (!this.search.fno || invoice.fno.includes(this.search.fno)) &&
                        (!this.search.invno || invoice.invno.includes(this.search.invno)) &&
                        (!this.search.cnt_name || invoice.cnt_name.includes(this.search.cnt_name)) &&
                        (!this.search.bl_from_date || new Date(invoice.bl_date) >= new Date(this.search.bl_from_date)) &&
                        (!this.search.bl_to_date || new Date(invoice.bl_date) <= new Date(this.search.bl_to_date)) &&
                        (!this.search.expected_from_date || new Date(invoice.expected_dt) >= new Date(this.search.expected_from_date)) &&
                        (!this.search.expected_to_date || new Date(invoice.expected_dt) <= new Date(this.search.expected_to_date))
                        );

                        if (!matchesFields) {
                            return false;
                        }
                        if(this.search.po_no || this.search.stl_no || this.search.order_code)
                        {
                            invoice.po_list =  Object.values(invoice.po_list).filter(po => (
                                (!this.search.po_no || po.po_no.includes(this.search.po_no)) &&
                                (!this.search.stl_no || po.stl_no.includes(this.search.stl_no)) &&
                                (!this.search.order_code || po.order_code.includes(this.search.order_code))
                            ));
                            return invoice.po_list.length > 0;
                        }
                        return true;
                    });
                }else{
                    return Object.values(invoiceData);
                }
            }
            return [];
        },
        totalValue()
        {
            return this.invoiceList.length > 0 ? this.numberFormat(this.invoiceList.reduce((total,{value}) => parseFloat(total) + parseFloat(value||0),0)) : 0;
        },
        carryOutInvoiceList()
        {
            if (this.fields.report_type === 'monthly_receivable_as_per_plan') {
                const fromDate = new Date(this.resultData.from_date);
                const toDate = new Date(this.resultData.to_date);
                const shipment_failed = Object.values(this.resultData.po_confirm_data['PO'].data).filter(po => {
                    if(!po.shipment_failed) return false;
                    const expectedDt = new Date(po.actual_expected_dt);
                    const invoiceExpectedDt = new Date(po.actual_invoice_expected_dt);

                    return (
                        (expectedDt < fromDate || expectedDt > toDate) ||
                        (invoiceExpectedDt < fromDate || invoiceExpectedDt > toDate)
                    );
                });

                const bl_outside_invoice = Object.values(this.resultData.details_data.invoice_bl_stage_data).filter(po => {
                    if (!po.invoice_expected_dt) return false;
                    const invoice_expected_dt = new Date(po.invoice_expected_dt);
                    return invoice_expected_dt < fromDate || invoice_expected_dt > toDate;
                });
                let serial = 0;
                // const rim_outside_invoices = Object.values(this.resultData.details_data.received_rim_stage_data).filter(item => {
                //     return item.po_data.some(po => {
                //         serial++;
                //         po.serial = serial;
                //         const bl_expected_dt = new Date(po.bl_expected_dt);
                //         return !isNaN(bl_expected_dt) && (bl_expected_dt < fromDate || bl_expected_dt > toDate);
                //     });
                // });
                const rim_outside_invoices = Object.values(this.resultData.details_data.received_rim_stage_data)
                .map(item => ({
                    ...item,
                    po_data: item.po_data.filter(po => {
                        const bl_expected_dt = new Date(po.bl_expected_dt);
                        if (!isNaN(bl_expected_dt) && (bl_expected_dt < fromDate || bl_expected_dt > toDate)) {
                            po.serial = ++serial; // Increment serial only for filtered results
                            return true;
                        }
                        return false;
                    })
                }))
                .filter(item => item.po_data.length > 0);


                return {
                    shipment_failed,
                    bl_outside_invoice,
                    rim_outside_invoices
                };
            }
        },
        outsideInvoice() {
            if (this.fields.report_type === 'monthly_receivable_as_per_plan') {
                const monthNames = [
                    "JAN", "FEB", "MAR", "APR", "MAY", "JUN",
                    "JUL", "AUG", "SEP", "OCT", "NOV", "DEC"
                ];

                const formatMonthYear = (date) => moment(date).format('MMM-YYYY').toUpperCase();

                // Process BL invoices
                const blInvoices = Object.values(this.resultData.details_data.invoice_bl_stage_data).map(po => ({
                    buyer: po.buyer,
                    expectedDate: po.po_ex_fty,
                    value: parseFloat(po.value),
                    monthYear: formatMonthYear(po.po_ex_fty)
                }));

                // Process RIM invoices
                const rimInvoices = Object.values(this.resultData.details_data.received_rim_stage_data).flatMap(inv =>
                    inv.po_data.slice(0, 1).map(po => ({
                        buyer: po.buyer,
                        expectedDate: po.po_ex_fty,
                        value: parseFloat(inv.value),
                        monthYear: formatMonthYear(po.po_ex_fty)
                    }))
                );

                // Process Sample Courier PO Stage
                const sampleCourierPoStage = Object.values(this.resultData.details_data.sample_courier_po_stage_data).map(po => ({
                    buyer: po.buyer,
                    expectedDate: po.po_ex_fty,
                    value: parseFloat(po.po_value),
                    monthYear: formatMonthYear(po.po_ex_fty)
                }));

                // Process Sample Courier Order Stage
                const sampleCourierOrderStage = Object.values(this.resultData.details_data.sample_courier_order_stage_data).map(po => ({
                    buyer: po.buyer,
                    expectedDate: po.po_ex_fty,
                    value: parseFloat(po.po_value),
                    monthYear: formatMonthYear(po.po_ex_fty)
                }));
                let allInvoices = [];
                if(this.showAllBuyerData)
                {
                    const poStageData = Object.values(this.resultData.po_confirm_data['PO'].data).map(po => ({
                        buyer: po.buyer,
                        expectedDate: po.po_ex_fty,
                        value: parseFloat(po.po_value),
                        monthYear: formatMonthYear(po.po_ex_fty)
                    }));
                    const orderStageData = Object.values(this.resultData.po_confirm_data['order'].data).map(po => ({
                        buyer: po.buyer,
                        expectedDate: po.po_ex_fty,
                        value: parseFloat(po.value),
                        monthYear: formatMonthYear(po.po_ex_fty)
                    }));

                    allInvoices = [...blInvoices, ...rimInvoices, ...sampleCourierPoStage, ...sampleCourierOrderStage, ...poStageData, ...orderStageData];
                }else{
                    allInvoices = [...blInvoices, ...rimInvoices, ...sampleCourierPoStage, ...sampleCourierOrderStage];
                }

                // Extract unique buyers and months
                const buyers = [...new Set(allInvoices.map(po => po.buyer))];
                const monthYears = [...new Set(allInvoices.map(po => po.monthYear))]
                    .sort((a, b) => {
                        const [monthA, yearA] = a.split("-");
                        const [monthB, yearB] = b.split("-");
                        return parseInt(yearA) - parseInt(yearB) || monthNames.indexOf(monthA) - monthNames.indexOf(monthB);
                    });

                // Group data by buyer and calculate totals
                const dataByBuyer = allInvoices.reduce((acc, po) => {
                    const { buyer, monthYear, value } = po;

                    if (!acc[buyer]) {
                        acc[buyer] = { months: {}, total: 0 };
                    }

                    acc[buyer].months[monthYear] = (acc[buyer].months[monthYear] || 0) + value;
                    acc[buyer].total += value;
                    acc.grandTotal += value;

                    return acc;
                }, { grandTotal: 0 });

                 // Sort buyers by total value (descending order)
                const sortedBuyers = Object.keys(dataByBuyer)
                    .filter(buyer => buyer !== "grandTotal")
                    .sort((a, b) => dataByBuyer[b].total - dataByBuyer[a].total);

                // Extract month-wise totals
                const monthWiseTotals = monthYears.reduce((acc, month) => {
                    acc[month] = buyers.reduce((sum, buyer) => sum + (dataByBuyer[buyer]?.months[month] || 0), 0);
                    return acc;
                }, {});

                // Prepare buyer month-wise data
                const buyerMonthWiseData = Object.fromEntries(
                    buyers.map(buyer => [buyer, dataByBuyer[buyer]?.months || {}])
                );

                return {
                    buyers:sortedBuyers,
                    month_years: monthYears,
                    month_wise_value: monthWiseTotals,
                    buyer_month_wise_Data: buyerMonthWiseData,
                    grand_total: dataByBuyer.grandTotal
                };
            }

            // Default return structure when conditions aren't met
            return {
                buyers: [],
                month_years: [],
                month_wise_value: {},
                buyer_month_wise_Data: {},
                grand_total: 0
            };
        }

    },

    methods: {
        daysCalculation(currentExpectedDt,prevExpectedDt)
        {
            const date1 = new Date(currentExpectedDt);
            const date2 = new Date(prevExpectedDt);
            const daysBetween = Math.abs(Math.ceil((date1 - date2) / (1000 * 60 * 60 * 24)));
            let bg = '#000';
            if(new Date(prevExpectedDt) < new Date(this.resultData.from_date))
            {
                bg = '#f14336';
            }
            if(new Date(prevExpectedDt) > new Date(this.resultData.to_date))
            {
                bg = '#27b345';
            }
            return {daysBetween,bg};
        },
        expectedMonth(date)
        {
            return moment(date).format('MMM-YY');
        },
        showChangedData(title)
        {
            this.changedTitle = title;
            this.changedData = this.resultData.details_data[title];
            this.changedModal = true;
        },
        notShippedModalShow(title)
        {
            alert('ok');
            this.report_title = title;
            const rawData = this.resultData[title] || [];
            console.log(rawData);
            
            // this.shortShippedSummaryData = this.formatSummaryData(rawData);
            // console.log(this.shortShippedSummaryData);
            
            // this.notShippedModal = true;
        },
        formatSummaryData(data)
        {
            const monthMap = {};
            data.forEach(row => {
                const monthKey = row.po_ex_month;
                if(!monthMap[monthKey]){
                    monthMap[monthKey] = [];
                }
                monthMap[monthKey].push(row);
            });

            return Object.keys(monthMap).map(monthKey => {
                const m = monthMap[monthKey];
                const month = {};
                month.month = this.formatMonth(monthKey);
                const unitMap = {};
                m.forEach(r => {
                    if(!unitMap[r.unit]){
                        unitMap[r.unit] = [];
                    }
                    unitMap[r.unit].push(r);
                });
                month.units = Object.keys(unitMap).map(unitKey => {
                    const u = unitMap[unitKey];
                    const unit = {};
                    unit.unit = unitKey;
                    unit.unit_id = unitKey === 'MBM' ? 1 : (unitKey === 'CEIL' ? 2 : 3);
                    unit.pos = u;
                    const buyerMap = {};
                    u.forEach(r => {
                        if(!buyerMap[r.buyer]){
                            buyerMap[r.buyer] = [];
                        }
                        buyerMap[r.buyer].push(r);
                    });
                    unit.buyers = Object.keys(buyerMap).map(buyerKey => {
                        const b = buyerMap[buyerKey];
                        return {
                            buyer: buyerKey,
                            qty: b.reduce((sum,i)=> sum + Number(i.qty || 0),0)
                        };

                    }).sort((a,b)=>a.qty-b.qty);
                    unit.total = u.length;
                    unit.qty = u.reduce((sum,i)=>sum + Number(i.qty || 0),0);
                    unit.value = u.reduce((sum,i)=>sum + Number(i.value || 0),0).toFixed(2);
                    return unit;

                }).sort((a,b)=>a.unit_id - b.unit_id);

                month.total = month.units.reduce((s,u)=>s + u.total,0);
                month.qty = month.units.reduce((s,u)=>s + u.qty,0);
                month.value = month.units.reduce((s,u)=>s + Number(u.value),0).toFixed(2);
                return month;
            });
        },
        formatMonth(dateStr)
        {
            const d = new Date(dateStr);
            const month = d.toLocaleString('default',{month:'short'});
            const year = d.getFullYear().toString().slice(-2);

            return month + '-' + year;
        },
        showNotShippedDetails(title,unit_id=null,buyer_id = null)
        {
            $("#viewModal").modal('show');
            this.viewInfo.loader = true;
            this.viewInfo.title = title === 'po_stage_current_data' ? 'Not Yet Ship' : 'Not Yet PO';
            this.viewInfo.summary = null;
            this.viewInfo.category = 'po_value';
            if(unit_id && buyer_id)
            {
                this.viewInfo.data = title === 'po_stage_current_data' ?  Object.values(this.resultData.details_data[title][unit_id].buyers[buyer_id].pos) : Object.values(this.resultData.details_data[title][unit_id].buyers[buyer_id].orders);

            }else if(unit_id !== null && buyer_id === null){

                this.viewInfo.data = title === 'po_stage_current_data' ? Object.values(this.resultData.details_data[title][unit_id].buyers).flatMap(buyer => buyer.pos) :  Object.values(this.resultData.details_data[title][unit_id].buyers).flatMap(buyer => buyer.orders);
            }else{
                this.viewInfo.data = title === 'po_stage_current_data' ? Object.values(this.resultData.details_data[title]).flatMap(month =>
                Object.values(month.units).flatMap(unit => unit.pos.map(po => ({...po})))) : Object.values(this.resultData.details_data[title]).flatMap(month =>
                Object.values(month.units).flatMap(unit => unit.orders.map(order => ({...order}))));
            }
            this.viewInfo.total_qty = title === 'po_stage_current_data' ? this.viewInfo.data.reduce((total,{qty}) => parseInt(total)+parseInt(qty||0),0) : this.viewInfo.data.reduce((total,{order_qty}) => parseInt(total)+parseInt(order_qty||0),0);
            this.viewInfo.loader = false;
        },
        reportPreview() {
            $("html, body").animate(
                {
                    scrollTop: $("#report-section-container").offset().top,
                },
                2000
            );

            let self = this;
            self.fields.export = "";
            self.reportShow = true;
            self.loader = true;
            this.previous_balance = 0;
            this.current_balance = 0;
            this.deposit_balance = 0;
            this.withdrawl_balance = 0;
            axios
                .get("/commercial/management-reports/builder/data", {
                    params: self.fields,
                })
                .then((response) => {
                    self.resultData = [];
                    if (response.data.type === "success") {
                        setTimeout(function () {
                            self.availableColumnChagne();
                            self.getData = response.data;
                         //  console.log(Object.values(response.data));
                            self.resultData = response.data.data;
                            self.loader = false;
                            self.dataCount = self.dataLimit;

                            var query = $.param(self.fields);
                            self.urldata =
                                "/commercial/management-reports/builder/data?" +
                                query +
                                "&global_search=" +
                                encodeURIComponent(this.searchValue) +
                                "&export=excel";

                            if (
                                self.static_reports.includes(
                                    self.getData.input.report_type
                                )
                            ) {
                                //Check report name exist
                                $(".app-loader").hide();
                            }

                        }, 1000);
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        availableColumnChagne() {
            $(".app-loader").show();
            let self = this;
            var query = $.param(self.fields);
            self.urldata =
                "/commercial/management-reports/builder/data?" +
                query +
                "&global_search=" +
                encodeURIComponent(this.searchValue) +
                "&export=excel";
        },
        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },
        sortBy: function (field) {
            $(".app-loader").show();
            if (field == this.sort.field) {
                this.sort.desc = !this.sort.desc;
            } else {
                this.sort.field = field;
                this.sort.desc = true;
            }
        },
        onScroll: function (event) {
            // let content = event.target;
            // let st = content.scrollTop;
            // let sh = content.scrollHeight;
            // let ch = content.clientHeight;
            // let scrollHeight = Math.ceil(st + ch);
            // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
            //     this.clientHeight = scrollHeight;
            //     this.infinityScroll();
            // }
        },
        dateFormat(date = null) {
            let formatedDate = "";
            if (date) {
                var datePart = date.match(/\d+/g),
                    year = datePart[0],
                    month = datePart[1],
                    day = datePart[2];
                formatedDate = day + "-" + month + "-" + year;
            }
            return formatedDate;
        },

        getDateTime() {
            var now     = new Date();
            var year    = now.getFullYear();
            var month   = now.getMonth()+1;
            var day     = now.getDate();
            var hour    = now.getHours();
            var minute  = now.getMinutes();
            var second  = now.getSeconds();
            let mon = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']
            if(month.toString().length == 1) {
                month = mon[month];
            }
            if(day.toString().length == 1) {
                day = '0'+day;
            }
            if(hour.toString().length == 1) {
                hour = '0'+hour;
            }
            if(minute.toString().length == 1) {
                minute = '0'+minute;
            }
            if(second.toString().length == 1) {
                second = '0'+second;
            }
            var dateTime = day+'-'+month+'-'+year+' '+hour+':'+minute+':'+second;
            return dateTime;
        },
        buyer_sales_contract(unit_name,data,type,imp_exp){
            this.sc_data = {
                unit:unit_name,
                data:data
            };
            this.sc_report_type = type;
            this.imp_exp = imp_exp;
            this.BSCDetails = true;
        },
        monthlyReceivedDetailsReport(unit,bank,buyer,file,show_type,report_type)
        {
            this.received_data = {
                unit:unit,
                bank:bank,
                buyer:buyer,
                file:file,
                show_type:show_type,
                report_type:report_type,
                month:this.fields.month,
                data:{}
            };
            this.MonthlyReceivedDetails = true;
            this.subloader = true;
            axios.get("/commercial/management-reports/monthly-received-details-report", {params:{
                unit:unit,
                bank:bank,
                buyer:buyer,
                file:file,
                show_type:show_type,
                report_type:report_type,
                month:this.fields.month
            }})
            .then((response) => {
                this.subloader = false;

                this.received_data.data = response.data;

                // console.log(this.received_data);

            })
            .catch((error) => {
                console.log(error);
            });
        },
        printCustomReport()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },
        printMonthlyReceivedReport()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("monthlyBuyerWiseReceivable"));
        },
        countDays(exp_date)
        {
            var now = moment(new Date()); //todays date
            var end = moment(exp_date); // another date
            var duration = moment.duration(now.diff(end));
            var days = duration.asDays();
            return parseInt(days);
        },
        onClickExcel(sectionId){
            // var myBlob =  new Blob( [$("#"+sectionId).html()] , {type:'application/vnd.ms-excel'});
            // var url = window.URL.createObjectURL(myBlob);
            // var a = document.createElement("a");
            // document.body.appendChild(a);
            // a.href = url;
            // a.download = sectionId+".xls";
            // a.click();
            // setTimeout(function() {window.URL.revokeObjectURL(url);},0);
            var location = 'data:application/vnd.ms-excel;base64,';
            var excelTemplate = '<html>' +
                '<head>' +
                '<meta http-equiv="content-type" content="text/plain; charset=UTF-8"/>' +
                '</head>' +
                '<body>' +
                document.getElementById(sectionId).innerHTML +
                '</body>' +
                '</html>';

            // Convert to Base64 with UTF-8 encoding
            function utf8ToBase64(str) {
                return window.btoa(unescape(encodeURIComponent(str)));
            }

            var base64ExcelTemplate = utf8ToBase64(excelTemplate);

            // Create a download link
            var downloadLink = document.createElement("a");
            downloadLink.href = location + base64ExcelTemplate;
            downloadLink.download = sectionId+".xls"; // Set the file name

            // Append the link to the document body (required for Firefox)
            document.body.appendChild(downloadLink);

            // Trigger the download
            downloadLink.click();

            // Remove the link after triggering the download
            document.body.removeChild(downloadLink);
        },
        onClickReceiveDetails(category, title){
            // console.log(category)
            $("#viewModal").modal('show');
            this.viewInfo.loader = true;
            this.viewInfo.title = title;
            this.viewInfo.summary = null;
            if(category == 'po_stage_current_data'){
                this.viewInfo.category = 'po_value';
                this.viewInfo.total_qty = this.resultData.summary.po_stage_current_qty;
            }else if(category == 'order_stage_data'){
                this.viewInfo.category = 'po_value';
                this.viewInfo.total_qty = this.resultData.summary.order_stage_qty;
            }else if(category == 'po_short_data'){
                this.viewInfo.category = 'po_value';
                this.viewInfo.total_qty = this.resultData.summary.po_stage_short_qty;
            }else if(category == 'po_stage_previous_data'){
                this.viewInfo.category = 'po_value';
                this.viewInfo.summary = this.resultData.details_data.po_stage_previous_summary;
                this.viewInfo.total_qty = this.resultData.summary.po_stage_previous_qty;
            }else if(category == 'po_stage_next_data'){
                this.viewInfo.category = 'po_value';
                this.viewInfo.total_qty = this.resultData.summary.po_stage_next_qty;
                this.viewInfo.summary = this.resultData.details_data.po_stage_next_summary;
            }
            if(category == 'po_stage_total'){
                this.viewInfo.category = 'po_value';
                this.viewInfo.total_qty = this.resultData.summary.po_stage_qty;
                this.viewInfo.data = this.resultData.po_confirm_data.PO.data;
            }else{
                this.viewInfo.data = this.resultData.details_data[category];
            }
            this.viewInfo.loader = false;
        },
        showOverDueDetails()
        {
            this.buyerDetails = this.resultData.details_data.overdue_data.flatMap(item => item.invoices).sort((a, b) => b.overdue_days - a.overdue_days);

            this.detailsModal = true;
        },
        resetAll(){
            this.search={
                b_name:'',
                bnk:'',
                fno:'',
                invno:'',
                cnt_name:'',
                bl_from_date:'',
                bl_to_date:'',
                expected_from_date:'',
                expected_to_date:'',
                stl_no:'',
                order_code:'',
                po_no:'',
            };
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
        orderHistory(data){
            data.activeTab = 'production_count';
            data.stl_flag = 0;
            this.invoice_data = data;
            this.orderSummaryFlag = true;
        },
        excelDownload() {
            var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "payment-overdue-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        excel2Download() {
            var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "file_wise_bank_account_report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        excelOutsideInvoiceDownload() {
            var myBlob =  new Blob( [$("#printAreaOutside").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "buyer-month-wise-receivable.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        excelSummaryDownload() {
            var myBlob =  new Blob( [$("#po-list-section").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "unit-wise-bank-summary.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        excelNotShippedDownload(report_title) {
            var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = (report_title === 'po_stage_current_data' ? 'not-yet-ship' : 'not-yet-po')+".xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        excelChangedDownload(report_title) {
            var myBlob =  new Blob( [$("#printArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = (report_title === 'order_stage_changed_data' ? 'order-stage-changed-details' : 'po-stage-changed-details')+".xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        excelOutsideMonthDownload() {
            var myBlob =  new Blob( [$("#printAreaOutsideMonth").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "receivable-pre-post-month.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        onClickBankDetails(types, title, category){
            this.bank_details.title = title;
            this.bank_details.columns = types;
            this.bank_details.category = category;
            if(category == 'exfactory_month'){
                this.bank_details.data = this.resultData.receivable_exfactory_summary.data;
                this.bank_details.total_value = parseFloat(this.resultData.receivable_exfactory_summary.value).toFixed(2);
                this.bank_details.total_qty = this.resultData.receivable_exfactory_summary.qty;
                // 6 month shipment plan, receivable

            }else{
                if(category == 'po'){
                    this.bank_details.data = this.resultData.po_stage_bank;
                    this.bank_details.summary = {
                        'invoice': parseFloat(this.resultData.summary.invoice_stage_value).toFixed(2),
                        'bl': parseFloat(this.resultData.summary.bl_stage_value).toFixed(2),
                        'received': parseFloat(this.resultData.summary.export_receive_value).toFixed(2),
                        'sample_courier': parseFloat(this.resultData.summary.courier_stage_po_value+this.resultData.summary.courier_stage_order_value).toFixed(2),
                    }
                    this.bank_details.total_value = parseFloat(this.resultData.summary.invoice_stage_value + this.resultData.summary.bl_stage_value + this.resultData.summary.export_receive_value+this.resultData.summary.courier_stage_po_value+this.resultData.summary.courier_stage_order_value).toFixed(2);
                }
            }

            $("#bankSummaryModal").modal('show');

            // console.log(types);
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },
//         exportExcel() {
//             const toRGB = (hex) => {
//   if (!hex) return null;

//   // remove #
//   hex = hex.replace('#', '').trim();

//   // support shorthand (#abc)
//   if (hex.length === 3) {
//     hex = hex.split('').map(c => c + c).join('');
//   }

//   return hex.toUpperCase();
// };

// const safeRGB = (hex) => {
//   if (!hex || typeof hex !== 'string') return null;

//   hex = hex.replace('#', '').trim();

//   // expand shorthand
//   if (hex.length === 3) {
//     hex = hex.split('').map(c => c + c).join('');
//   }

//   // only allow valid 6-char hex
//   if (!/^[0-9A-Fa-f]{6}$/.test(hex)) {
//     return null;
//   }

//   return hex.toUpperCase();
// };


//     const wsData = [];

//     /* =========================
//        STYLES
//     ==========================*/
//     const headerStyle = {
//       font: { bold: true, color: { rgb: "FFFFFF" } },
//       fill: { fgColor: { rgb: "4472C4" } },
//       alignment: { horizontal: "center", vertical: "center" },
//       border: {
//         top: { style: "thin" },
//         bottom: { style: "thin" },
//         left: { style: "thin" },
//         right: { style: "thin" }
//       }
//     };

//     const titleStyle = { font: { bold: true } };
//     const center = { alignment: { horizontal: "center" } };
//     const right  = { alignment: { horizontal: "right" } };

//     const addRow = (row = []) => wsData.push(row);

//     /* =====================================================
//        SECTION 1 : PO + ORDER (po_confirm_data)
//     ======================================================*/
//     Object.entries(this.resultData.po_confirm_data || {}).forEach(
//   ([key, received_plan]) => {

//     addRow([{ v: `${key}`, s: titleStyle }]);
//     addRow([]);

//     const headers = [
//       'SL','Unit','Buyer','Bank','File No','As Unit','Contract No','Order No','PO No',
//       'Country','PO Qty','Export Qty','Short Qty','Excess Qty','Price','Value',
//       'PO Ex-Fty','Act Ex-Fty','Expected','BL Date','RDT','Invoice No','Buyer Ageing'
//     ].map(h => ({ v: h, s: headerStyle }));

//     addRow(headers);

//     Object.values(received_plan.data || {}).forEach((po, i) => {

//       // ===== determine background =====
//       let rowBg = null;

//       if (po.shipment_failed) {
//         rowBg = 'F7C6C5'; // red
//       } else if (po.bg) {
//         rowBg = toRGB(po.bg);
//       }

//       const rowStyle = rowBg
//         ? { fill: { fgColor: { rgb: rowBg } } }
//         : {};

//       addRow([
//         { v: i + 1, s: { ...center, ...rowStyle } },
//         { v: po.unit, s: rowStyle },
//         { v: po.buyer, s: rowStyle },
//         { v: po.bank, s: rowStyle },
//         { v: po.file_no, s: rowStyle },
//         { v: po.file_unit, s: rowStyle },
//         { v: po.contract_no, s: rowStyle },
//         { v: po.order_code, s: rowStyle },
//         { v: po.po_no, s: rowStyle },
//         { v: po.cnt_name, s: rowStyle },
//         { v: Number(po.actual_po_qty || 0), s: rowStyle },
//         { v: Number(po.po_qty || 0), s: rowStyle },
//         { v: Number(po.short_qty || 0), s: rowStyle },
//         { v: Math.max(Number(po.po_qty || 0) - Number(po.actual_po_qty || 0), 0), s: rowStyle },
//         { v: Number(po.selling_fob || 0), s: { ...right, ...rowStyle } },
//         { v: Number(po.po_value ?? po.value ?? 0), s: { ...right, ...rowStyle } },
//         { v: po.po_ex_fty, s: rowStyle },
//         { v: po.invoice_ex_fty, s: rowStyle },
//         { v: po.expected_dt, s: rowStyle },
//         { v: po.bl_date, s: rowStyle },
//         { v: po.rdt, s: rowStyle },
//         { v: po.invoice_no, s: rowStyle },
//         { v: po.buyer_ageing, s: rowStyle }
//       ]);
//     });

//     addRow([]);
//   }
// );


//     /* =====================================================
//        SECTION 2 : INVOICE / BL STAGE
//     ======================================================*/
//     addRow([{ v: 'INVOICE / BL STAGE', s: titleStyle }]);
//     addRow([]);

//     const headers2 = [
//       'SL','Unit','Buyer','Bank','File No','As Unit','Contract No','Order No','PO No',
//       'Country','Ship Mode','PO Qty','Export Qty','Short Qty','Excess Qty',
//       'Price','Value','PO Ex-Fty','Act Ex-Fty','Expected','BL Date','RDT',
//       'Invoice No','Buyer Ageing','Status'
//     ].map(h => ({ v: h, s: headerStyle }));

//     addRow(headers2);

//     Object.values(this.resultData.details_data.invoice_bl_stage_data || {})
//       .forEach((po, i) => {
//         addRow([
//           { v: i + 1, s: center },
//           po.unit,
//           po.buyer,
//           po.bank,
//           po.file_no,
//           po.file_unit,
//           po.contract_no,
//           po.order_code,
//           po.po_no,
//           po.cnt_name,
//           po.ship_mode,
//           Number(po.actual_po_qty || 0),
//           po.po_qty,
//           Math.max(Number(po.actual_po_qty || 0) - Number(po.po_qty || 0), 0),
//           Math.max(Number(po.po_qty || 0) - Number(po.actual_po_qty || 0), 0),
//           { v: po.selling_fob, s: right },
//           { v: po.value, s: right },
//           po.po_ex_fty,
//           po.invoice_ex_fty,
//           po.bl_expected_dt || po.invoice_expected_dt,
//           po.bl_date,
//           po.rdt,
//           po.invoice_no,
//           po.buyer_ageing,
//           po.stage_status
//         ]);
//       });

//     addRow([]);

//     /* =====================================================
//        SECTION 3 : RECEIVED RIM STAGE
//     ======================================================*/
//     const rimRowStyle = {
//   fill: { fgColor: { rgb: 'C7EED8' } }
// };
//     addRow([{ v: 'RIM STAGE', s: titleStyle }]);
// addRow([]);

// Object.values(this.resultData.details_data.received_rim_stage_data || {})
//   .forEach(inv => {
//     inv.po_data.forEach(po => {
//       addRow([
//         { v: po.serial, s: rimRowStyle },
//         { v: po.unit, s: rimRowStyle },
//         { v: po.buyer, s: rimRowStyle },
//         { v: po.bank, s: rimRowStyle },
//         { v: po.file_no, s: rimRowStyle },
//         { v: po.file_unit, s: rimRowStyle },
//         { v: po.contract_no, s: rimRowStyle },
//         { v: po.order_code, s: rimRowStyle },
//         { v: po.po_no, s: rimRowStyle },
//         { v: po.cnt_name, s: rimRowStyle },
//         { v: po.ship_mode, s: rimRowStyle },
//         { v: Number(po.actual_po_qty || 0), s: rimRowStyle },
//         { v: Number(po.po_qty || 0), s: rimRowStyle },
//         { v: Math.max(Number(po.actual_po_qty || 0) - Number(po.po_qty || 0), 0), s: rimRowStyle },
//         { v: Math.max(Number(po.po_qty || 0) - Number(po.actual_po_qty || 0), 0), s: rimRowStyle },
//         { v: po.selling_fob, s: { ...right, ...rimRowStyle } },
//         { v: inv.value, s: { ...right, ...rimRowStyle } },
//         { v: po.po_ex_fty, s: rimRowStyle },
//         { v: po.ex_factory_date, s: rimRowStyle },
//         { v: po.bl_expected_dt, s: rimRowStyle },
//         { v: po.bl_date, s: rimRowStyle },
//         { v: po.rdt, s: rimRowStyle },
//         { v: po.invoice_no, s: rimRowStyle },
//         { v: po.buyer_ageing, s: rimRowStyle },
//         { v: 'Received', s: rimRowStyle }
//       ]);
//     });
//   });


//     /* =====================================================
//        SECTION 4 & 5 : SAMPLE COURIER (PO + ORDER)
//     ======================================================*/
//     const courierSections = [
//       { title: 'SAMPLE COURIER (PO)', data: this.resultData.details_data.sample_courier_po_stage_data },
//       { title: 'SAMPLE COURIER (ORDER)', data: this.resultData.details_data.sample_courier_order_stage_data }
//     ];

//     courierSections.forEach(sec => {
//       if (!Object.values(sec.data || {}).length) return;

//       addRow([]);
//       addRow([{ v: sec.title, s: titleStyle }]);
//       addRow([]);

//       Object.values(sec.data).forEach(po => {
//         addRow([
//           po.serial,
//           po.unit,
//           po.buyer,
//           po.bank,
//           po.file_no,
//           po.file_unit,
//           po.contract_no,
//           po.order_code,
//           po.po_no,
//           po.cnt_name,
//           po.ship_mode,
//           Number(po.actual_po_qty || 0),
//           po.qty || po.order_qty,
//           Math.max(Number(po.actual_po_qty || 0) - (Number(po.qty || 0) || Number(po.order_qty || 0)), 0),
//           Math.max((Number(po.qty || 0) || Number(po.order_qty || 0)) - Number(po.actual_po_qty || 0), 0),
//           { v: po.selling_fob, s: right },
//           { v: po.po_value, s: right },
//           po.po_ex_fty,
//           po.ex_factory_date,
//           po.expected_dt,
//           po.bl_date,
//           po.rdt,
//           po.invoice_no,
//           po.buyer_ageing,
//           'Courier'
//         ]);
//       });
//     });

//     /* =========================
//        CREATE & DOWNLOAD
//     ==========================*/
//     const ws = XLSX.utils.aoa_to_sheet(wsData);
//     ws['!cols'] = Array(26).fill({ wch: 18 });

//     const wb = XLSX.utils.book_new();
//     XLSX.utils.book_append_sheet(wb, ws, 'Shipment Report');

//     const buffer = XLSX.write(wb, { bookType: 'xlsx', type: 'array' });
//     const blob = new Blob([buffer], {
//       type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
//     });

//     const link = document.createElement('a');
//     link.href = URL.createObjectURL(blob);
//     link.download = `Monthly_Receivable_Stage_Wise_Report_${new Date().toISOString().slice(0,10)}.xlsx`;
//     link.click();
//     URL.revokeObjectURL(link.href);
//   }
exportExcel() {

  /* =====================================================
     SAFE HELPERS (CRITICAL)
  ======================================================*/
  const safeRGB = (hex) => {
    if (!hex || typeof hex !== 'string') return null;

    hex = hex.replace('#', '').trim();
    if (hex.length === 3) {
      hex = hex.split('').map(c => c + c).join('');
    }
    if (!/^[0-9A-Fa-f]{6}$/.test(hex)) return null;
    return hex.toUpperCase();
  };

  const cell = (value, baseStyle = null, bg = null) => {
  // normalize empty values → blank cell
  const cellValue =
    value === null || value === undefined ? '' : value;

  const style = {};

  if (baseStyle) Object.assign(style, baseStyle);
  if (bg) style.fill = { fgColor: { rgb: bg } };

  return Object.keys(style).length
    ? { v: cellValue, s: style }
    : { v: cellValue };
};


  const wsData = [];
  const addRow = (row = []) => wsData.push(row);

  /* =====================================================
     STYLES
  ======================================================*/
  const headerStyle = {
    font: { bold: true, color: { rgb: "FFFFFF" } },
    fill: { fgColor: { rgb: "4472C4" } },
    alignment: { horizontal: "center", vertical: "center" },
    border: {
      top: { style: "thin" },
      bottom: { style: "thin" },
      left: { style: "thin" },
      right: { style: "thin" }
    }
  };

  const titleStyle = { font: { bold: true } };
  const center = { alignment: { horizontal: "center" } };
  const right  = { alignment: { horizontal: "right" } };

  /* =====================================================
     SECTION 1 : PO + ORDER
  ======================================================*/
  Object.entries(this.resultData.po_confirm_data || {}).forEach(
    ([key, received_plan]) => {

      addRow([{ v: key === 'order' ? 'ORDER STAGE' : 'PO STAGE' , s: titleStyle }]);
      const headers = [
        'SL','Unit','Buyer','Bank','File No','As Unit','Contract No','Order No','PO No',
        'Country','PO Qty','Export Qty','Short Qty','Excess Qty','Price','Value',
        'PO Ex-Fty','Act Ex-Fty','Expected','BL Date','RDT','Invoice No','Buyer Ageing'
      ].map(h => ({ v: h, s: headerStyle }));

      addRow(headers);

      Object.values(received_plan.data || {}).forEach((po, i) => {

        let bg = po.shipment_failed
          ? 'F7C6C5'
          : safeRGB(po.bg);

        addRow([
          cell(i + 1, center, bg),
          cell(po.unit, null, bg),
          cell(po.buyer, null, bg),
          cell(po.bank, null, bg),
          cell(po.file_no, null, bg),
          cell(po.file_unit, null, bg),
          cell(po.contract_no, null, bg),
          cell(po.order_code, null, bg),
          cell(po.po_no, null, bg),
          cell(po.cnt_name, null, bg),
          cell(Number(po.actual_po_qty || 0), null, bg),
          cell(Number(po.po_qty || 0), null, bg),
          cell(Number(po.short_qty || 0), null, bg),
          cell(Math.max(po.po_qty - po.actual_po_qty, 0), null, bg),
          cell(Number(po.selling_fob || 0), right, bg),
          cell(Number(po.po_value ?? po.value ?? 0), right, bg),
          cell(po.po_ex_fty, null, bg),
          cell(po.invoice_ex_fty, null, bg),
          cell(po.expected_dt, null, bg),
          cell(po.bl_date, null, bg),
          cell(po.rdt, null, bg),
          cell(po.invoice_no, null, bg),
          cell(po.buyer_ageing, null, bg)
        ]);
      });

      addRow([]);
    }
  );

  /* =====================================================
     SECTION 2 : INVOICE / BL STAGE
  ======================================================*/
  addRow([{ v: 'INVOICE / BL STAGE', s: titleStyle }]);

  const headers2 = [
    'SL','Unit','Buyer','Bank','File No','As Unit','Contract No','Order No','PO No',
    'Country','Ship Mode','PO Qty','Export Qty','Short Qty','Excess Qty',
    'Price','Value','PO Ex-Fty','Act Ex-Fty','Expected','BL Date','RDT',
    'Invoice No','Buyer Ageing','Status'
  ].map(h => ({ v: h, s: headerStyle }));

  addRow(headers2);

  Object.values(this.resultData.details_data.invoice_bl_stage_data || {})
    .forEach((po, i) => {
      addRow([
        cell(i + 1, center),
        po.unit, po.buyer, po.bank, po.file_no, po.file_unit,
        po.contract_no, po.order_code, po.po_no, po.cnt_name,
        po.ship_mode,
        Number(po.actual_po_qty || 0),
        po.po_qty,
        Math.max(po.actual_po_qty - po.po_qty, 0),
        Math.max(po.po_qty - po.actual_po_qty, 0),
        cell(po.selling_fob, right),
        cell(po.value, right),
        po.po_ex_fty,
        po.invoice_ex_fty,
        po.bl_expected_dt || po.invoice_expected_dt,
        po.bl_date,
        po.rdt,
        po.invoice_no,
        po.buyer_ageing,
        po.stage_status
      ]);
    });

  /* =====================================================
     SECTION 3 : RIM STAGE
  ======================================================*/
  const rimBg = 'C7EED8';
  addRow([]);
  addRow([{ v: 'RIM STAGE', s: titleStyle }]);

  Object.values(this.resultData.details_data.received_rim_stage_data || {})
    .forEach(inv => {
      inv.po_data.forEach(po => {
        addRow([
          cell(po.serial, center, rimBg),
          cell(po.unit, null, rimBg),
          cell(po.buyer, null, rimBg),
          cell(po.bank, null, rimBg),
          cell(po.file_no, null, rimBg),
          cell(po.file_unit, null, rimBg),
          cell(po.contract_no, null, rimBg),
          cell(po.order_code, null, rimBg),
          cell(po.po_no, null, rimBg),
          cell(po.cnt_name, null, rimBg),
          cell(po.ship_mode, null, rimBg),
          cell(po.actual_po_qty, null, rimBg),
          cell(po.po_qty, null, rimBg),
          cell(Math.max(po.actual_po_qty - po.po_qty, 0), null, rimBg),
          cell(Math.max(po.po_qty - po.actual_po_qty, 0), null, rimBg),
          cell(po.selling_fob, right, rimBg),
          cell(inv.value, right, rimBg),
          cell(po.po_ex_fty, null, rimBg),
          cell(po.ex_factory_date, null, rimBg),
          cell(po.bl_expected_dt, null, rimBg),
          cell(po.bl_date, null, rimBg),
          cell(po.rdt, null, rimBg),
          cell(po.invoice_no, null, rimBg),
          cell(po.buyer_ageing, null, rimBg),
          cell('Received', null, rimBg)
        ]);
      });
    });

  /* =====================================================
     CREATE & DOWNLOAD
  ======================================================*/
  const ws = XLSX.utils.aoa_to_sheet(wsData);
  ws['!cols'] = Array(26).fill({ wch: 18 });

  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, 'Shipment Report');

  const buffer = XLSX.write(wb, { bookType: 'xlsx', type: 'array' });
  const blob = new Blob([buffer], {
    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
  });

  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = `Monthly_Receivable_Stage_Wise_Report_${new Date().toISOString().slice(0,10)}.xlsx`;
  a.click();
  URL.revokeObjectURL(a.href);
}
    },
    mounted() {
        this.loader = true;
        // console.log(this.fields);
        this.reportPreview();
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
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}

.cash-incentive-section{
    overflow: auto;
    top: 0;
    max-height: 500px;
}
.min-section-height{
    padding-bottom: 10px;
    overflow: auto;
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
.sticky-head-with-bg {
    position: sticky;
    top: 0;
    background: #089bab;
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
    background-color: #c7eed8;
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
.rcv-data th,
.rcv-data td{font-size:10px !important;white-space: nowrap;}

.ft3{
    position: sticky;
    bottom: 0;
    z-index: 999;
    color: #ffffff;
    background: #099fb0;
}
.ft2{
    position: sticky;
    bottom: 25px;
    z-index: 999;
    color: #ffffff;
    background: #099fb0;
}
.ft1{
    position: sticky;
    bottom: 50px;
    z-index: 999;
    color: #ffffff;
    background: #099fb0;
}
#poTable th,#poTable td{
    font-size: 10px !important;
}
.outside-po th,.outside-po td{white-space: nowrap;}
</style>

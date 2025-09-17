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
            <!-- Start :: Import Due Summary Report -->
            <div v-if="fields.report_type === 'import_bill_due_summary'">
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
                                <div class="headline">
                                    <div class="row">
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-warning hidden-print"
                                                @click="printFunction()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Print Report"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-print"></i>
                                            </button>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success hidden-print"
                                                @click="excelDownload()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                style="font-size: 14px"
                                            >
                                                <i class="fa fa-file-excel-o"></i>
                                            </button>
                                        </div>
                                        <div
                                            class="col-sm-6"
                                            style="width: 50%; float: left"
                                        >
                                            <h4
                                                style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                                {{ reportName }} Report
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head" border="1" cellpadding="5">
                                        <tbody>
                                            <tr v-if="resultData.length === 0">
                                                <td colspan="12">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <template v-for="(file, key) in resultData">
                                                    <tr :key="key+'1'">
                                                        <td colspan="3"><b>File No.: {{file.fno}}</b></td>
                                                        <td colspan="9"><b>Sales Contracts: </b> {{file.sales_contracts}}</td>
                                                    </tr>
                                                    <tr :key="key+'2'">
                                                        <td class="text-center"><b>L/C Number</b></td>
                                                        <td class="text-center"><b>Supplier</b></td>
                                                        <td class="text-center"><b>Bank</b></td>
                                                        <td class="text-center"><b>Item</b></td>
                                                        <td class="text-center"><b>Fab Qty</b></td>
                                                        <td class="text-center"><b>Inv No.</b></td>
                                                        <td class="text-center"><b>Pkg</b></td>
                                                        <td class="text-center"><b>MOD</b></td>
                                                        <td class="text-center"><b>UP</b></td>
                                                        <td class="text-center"><b>Accept Date</b></td>
                                                        <td class="text-center"><b>Due Date</b></td>
                                                        <td class="text-right"><b>Value</b></td>
                                                    </tr>
                                                    <template v-for="(item, lckey) in file.items">
                                                        <tr :key="key+lckey+item.ilc_nbr">
                                                            <td>{{item.ilc_nbr}}</td>
                                                            <td>{{item.supplier}}</td>
                                                            <td>{{item.bnk}}</td>
                                                            <td>{{item.item}}</td>
                                                            <td class="text-center">{{item.fab_qty}}</td>
                                                            <td>{{item.inv_no}}</td>
                                                            <td class="text-center">{{item.pkg}}</td>
                                                            <td class="text-center">{{item.s_mode}}</td>
                                                            <td class="text-center">{{item.up}}</td>
                                                            <td class="text-center">{{ dateFormat(item.acpdt) }}</td>
                                                            <td class="text-center">{{dateFormat(item.duedt)}}</td>
                                                            <td class="text-right">{{parseFloat(item.value).toFixed(2)}}</td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="key+'4'" class="bg-secondary text-white">
                                                        <td colspan="11"><b>Total Due</b></td>
                                                        <td class="text-right"><b>{{parseFloat(file.total_value).toFixed(2)}}</b></td>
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
            <!-- End :: Import Due Summary Report -->
            <!-- Start :: Import Due Summary Report -->
            <div v-else-if="fields.report_type === 'import_payment_monitoring'">
                <ImportPaymentMonitoring  :item="getData.data" :fields="fields" />
            </div>
            <!-- End :: Import Due Summary Report -->
            <!-- Start :: Export Apparel History Report -->
            <div v-else-if="fields.report_type === 'export_apparel_history'">
                <ApparelExportHistory  :item="getData.data" :fields="fields" />
            </div>
            <!-- End :: Export Apparel History Report -->
            <!-- Start :: Export Apparel Payment Monitoring Report -->
            <div v-else-if="fields.report_type === 'export_apparel_payment_monitoring'">
                <ExportApparelPaymentMonitoring  :item="getData.data" :fields="fields" />
            </div>
            <!-- End :: Export Apparel Payment Monitoring Report -->
            <!-- Start :: Import Export Performance Report -->
            <div v-else-if="fields.report_type === 'import_export_performance'">
                <ImportExportPerformance  :item="getData.data" :fields="fields" />
            </div>
            <!-- End :: Import Export Performance Report -->
            <!-- Start :: Import Bank Charge Monitoring Report -->
            <div v-else-if="fields.report_type === 'import_bank_charge_monitoring'">
                <ImportBankChargeMonitoring  :item="getData.data" :fields="fields" />
            </div>
            <!-- End :: Import Bank Charge Monitoring Report -->

            <!-- Start :: Import Bank Charge Monitoring Report -->
            <div v-else-if="fields.report_type === 'import_acceptance_monitoring'">
                <ImportAcceptanceMonitoring  :item="getData.data" :fields="fields" />
            </div>
            <!-- End :: Import Bank Charge Monitoring Report -->
            <!-- Start :: Import Bank Charge Monitoring Report -->
            <div v-else-if="fields.report_type === 'export_hub_monitoring'">
                <ExportHubMonitoring  :item="getData.data" :fields="fields" />
            </div>
            <!-- End :: Import Bank Charge Monitoring Report -->

            <!-- Start :: Contract Monitoring Report -->
            <div v-else-if="fields.report_type === 'sales_contract_monitoring'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="report-section-fixed">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td width="20%">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printImportMonitoringReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <button @click="excelImportMonitoringReport" target="_blank"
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
                                                </td>
                                                <td width="60%" colspan="3" style="text-align:center;" class="report-head">
                                                    <h5
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: capitalize;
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
                                    <br>
                                    <table class="table table-bordered table-sm" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>BUYER</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>SC NO.</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>SC VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>IMPORT VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;"><b>EXPORT VALUE</b></td>
                                            </tr>
                                            <template v-for="(unit, i) in Object.values(resultData.sales_contracts)">
                                                <tr :key="i+'_unit_name'">
                                                    <td style="text-align:left;vertical-align:top !important;background-color: #eee;" colspan="5"><b>{{ unit.name }}</b></td>
                                                </tr>
                                                <template v-for="(buyer, j) in Object.values(unit.buyers)">
                                                    <tr v-for="(data, k) in Object.values(buyer.contracts)" :key="i+'_'+j+'_'+k">
                                                        <td :rowspan="buyer.rows" v-if="parseInt(k) === 0" style="text-align:left;vertical-align:top !important;">{{ buyer.name }}</td>
                                                        <td style="text-align:right;vertical-align:top !important;">{{ data.sc_no }}</td>
                                                        <td style="text-align:right;vertical-align:top !important;">${{ data.sc_value }}</td>
                                                        <td style="text-align:right;vertical-align:top !important;">${{ data.imp_value }}</td>
                                                        <td style="text-align:right;vertical-align:top !important;">${{ data.exp_value }}</td>
                                                    </tr>
                                                    <tr :key="i+'_'+j+'_buyer_total'">
                                                        <td style="text-align:left;" colspan="2"><b>{{ buyer.name }} Total</b></td>
                                                        <td style="text-align:right;"><b>${{ buyer.sc_value }}</b></td>
                                                        <td style="text-align:right;"><b>${{ buyer.imp_value }}</b></td>
                                                        <td style="text-align:right;"><b>${{ buyer.exp_value }}</b></td>
                                                    </tr>
                                                    <tr :key="i+'_'+j+'_buyer_gap'">
                                                        <td style="text-align:left;vertical-align:top !important;height:25px;" colspan="5"></td>
                                                    </tr>
                                                </template>
                                                <tr :key="i+'_unit_total'">
                                                    <td style="text-align:left;background-color: lightblue;" colspan="2"><b>{{ unit.name }} Total</b></td>
                                                    <td style="text-align:right;background-color: lightblue;"><b>${{ unit.sc_value }}</b></td>
                                                    <td style="text-align:right;background-color: lightblue;"><b>${{ unit.imp_value }}</b></td>
                                                    <td style="text-align:right;background-color: lightblue;"><b>${{ unit.exp_value }}</b></td>
                                                </tr>
                                                <tr :key="i+'_unit_name_gap'">
                                                    <td style="text-align:left;vertical-align:top !important;height:25px;" colspan="5"></td>
                                                </tr>
                                            </template>

                                            <tr>
                                                <td class="bg-primary" style="text-align:left;" colspan="2"><b>Grand Total</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.sc_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.imp_value }}</b></td>
                                                <td class="bg-primary" style="text-align:right;"><b>${{ resultData.exp_value }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Contract Monitoring Report -->

            <!-- Start :: File Wise Sales Contract Monitoring Report -->
            <div v-else-if="fields.report_type === 'file_wise_sales_contract_monitoring'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="report-section-fixed">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printImportMonitoringReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <button @click="excelImportMonitoringReport" target="_blank"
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
                                                </td>
                                                <td colspan="3" style="text-align:center;" class="report-head">
                                                    <h5
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: capitalize;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3"><b>Run Time:</b> {{resultData.run_time}}</td>
                                                <td colspan="2" style="text-align:right;"><b>Generated By:</b> {{resultData.username}}</td>
                                            </tr>
                                            <tr>
                                                <td style="width:20%;"><b>File No.: </b>{{ resultData.file.file_no }}</td>
                                                <td style="width:20%;text-align:center;"><b>Unit: </b>{{ resultData.file.unit }}</td>
                                                <td style="width:20%;text-align:center;"><b>Buyer: </b>{{ resultData.buyer }}</td>
                                                <td style="width:20%;text-align:center;"><b>Closed On: </b>{{ resultData.file.close_date }}</td>
                                                <td style="width:20%;text-align:right;"><b>Closed By: </b>{{ resultData.file.closed_by }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <br>
                                    <table class="table table-bordered table-sm" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td class="bg-primary" style="text-align:center;"><b>SL.</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>SC NO.</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>BANK</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>SC DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>SC VALUE</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>BTB VALUE</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>SC VALUE USED (%) </b></td>
                                            </tr>
                                            <tr v-for="(data, k) in Object.values(resultData.sales_contracts)" :key="k">
                                                <td style="text-align:center;vertical-align:top !important;">{{ k+1 }}</td>
                                                <td style="text-align:left;vertical-align:top !important;">{{ data.sc_no }}</td>
                                                <td style="text-align:center;vertical-align:top !important;">{{ data.bank }}</td>
                                                <td style="text-align:center;vertical-align:top !important;">{{ data.contract_date }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.sc_value }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">${{ data.btb_value }}</td>
                                                <td style="text-align:center;vertical-align:top !important;" :style="parseFloat(data.percentage) >= 80 ? 'color:red;' : ''">{{ data.percentage }}%</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" style="text-align:right;"><b>Total</b></td>
                                                <td style="text-align:right;"><b>{{ resultData.total_sc_value }}</b></td>
                                                <td style="text-align:right;"><b>{{ resultData.total_btb_value }}</b></td>
                                                <td style="text-align:center;"><b  :style="parseFloat(resultData.percentage) >= 80 ? 'color:red;' : ''">{{ resultData.percentage }}%</b></td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: File Wise Sales Contract Monitoring Report -->

             <!-- Start :: File Wise Import Monitoring Report -->
             <div v-else-if="fields.report_type === 'file_wise_import_monitoring'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printImportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="report-section-fixed">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printImportMonitoringReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <button @click="excelImportMonitoringReport" target="_blank"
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
                                                </td>
                                                <td colspan="3" style="text-align:center;" class="report-head">
                                                    <h5
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: capitalize;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td></td>
                                            </tr>
                                            <tr><td colspan="3"><b>Run Time:</b> {{resultData.run_time}}</td><td colspan="2" style="text-align:right;"><b>Generated By:</b> {{resultData.username}}</td></tr>
                                            <tr>
                                                <td style="width:20%;"><b>File No.: </b>{{ resultData.file.file_no }}</td>
                                                <td style="width:20%;text-align:center;"><b>Unit: </b>{{ resultData.file.unit }}</td>
                                                <td style="width:20%;text-align:center;"><b>Buyer: </b>{{ resultData.buyer }}</td>
                                                <td style="width:20%;text-align:center;"><b>Closed On: </b>{{ resultData.file.close_date }}</td>
                                                <td style="width:20%;text-align:right;"><b>Closed By: </b>{{ resultData.file.closed_by }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <br>
                                    <table class="table table-bordered table-sm" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td class="bg-primary" style="text-align:center;"><b>SL.</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>SC NO.</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>BANK</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>BANK ADDRESS</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>SC DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>VALUE</b></td>
                                            </tr>
                                            <tr v-for="(data, k) in Object.values(resultData.sales_contracts)" :key="k">
                                                <td style="text-align:center;vertical-align:top !important;">{{ k+1 }}</td>
                                                <td style="text-align:left;vertical-align:top !important;">{{ data.sc_no }}</td>
                                                <td style="text-align:left;vertical-align:top !important;">{{ data.bank }}</td>
                                                <td style="text-align:left;vertical-align:top !important;" v-html="data.bank_address"></td>
                                                <td style="text-align:center;vertical-align:top !important;">{{ data.contract_date }}</td>
                                                <td style="text-align:right;vertical-align:top !important;">{{ data.sc_value }}</td>
                                            </tr>
                                            <tr><td colspan="5"><b>Total</b></td><td style="text-align:right;"><b>{{ resultData.total_sc_value }}</b></td></tr>
                                        </tbody>
                                    </table>
                                    <br>
                                    <table class="table table-bordereless table-sm" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;border:0 !important;" class="sub-head"><b>BTB</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm table-data" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>S/L</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>BENIFICIARY</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>IMPORT L/C</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>ILC DATE</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>ILC AMOUNT</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>ITEM</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>L.S.D</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>FAB QTY</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>SHIPPING AMOUNT</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>% SHIPED</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>F.SHORT</b></th>
                                        </thead>
                                        <tbody>

                                            <tr v-if="Object.values(resultData.btb_list).length === 0">
                                                <td colspan="11" style="border:1px solid #dee2e6;white-space:nowrap;text-align:center;">
                                                        No Data Found!
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <tr v-for="(data, k) in Object.values(resultData.btb_list)" :key="k">
                                                    <td style="text-align:center;white-space:nowrap;">{{k+1}}</td>
                                                    <td style="text-align:left;white-space:nowrap;">{{data.supplier_name}}</td>
                                                    <td style="text-align:left;white-space:nowrap;">{{data.lc_number}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.lc_date}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.lc_value}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.item}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.lsd}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.fab_qty}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.ship_amount}} ({{ data.total_ship }})</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.ship_percentage}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.fab_short}}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="4" style="text-align:center;white-space:nowrap;"><b>Total</b></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_lc_value}}</b></td>
                                                    <td colspan="2" style="white-space:nowrap;"></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_fab_qty}}</b></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_ship_value}}</b></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.avg_percentage}}</b></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_fab_short}}</b></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                    <br>
                                    <table class="table table-bordereless table-sm" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;white-space:nowrap;border:0 !important;" class="sub-head"><b>IMPORT</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm table-data" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>S/L</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>IMPORT L/C</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>BL NO.</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>VALUE</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>SUPPLIER</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>FAB QTY</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>ITEM</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>PKG</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>SHIP. DATE</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>F. ARRIVED</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>DUE DATE</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>AMOUNT PAID</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>INT. PAID</b></th>
                                            <th class="bg-primary sticky-top" style="text-align:center;white-space:nowrap;"><b>PAYMENT DATE</b></th>

                                        </thead>
                                        <tbody>

                                            <tr v-if="Object.values(resultData.import_list).length === 0">
                                                <td colspan="14" style="white-space:nowrap;text-align:center;">
                                                        No Data Found!
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <tr v-for="(data, k) in Object.values(resultData.import_list)" :key="k">
                                                    <td style="text-align:center;white-space:nowrap;">{{k+1}}</td>
                                                    <td style="text-align:left;white-space:nowrap;">{{data.lc_number}}</td>
                                                    <td style="text-align:left;white-space:nowrap;">{{data.bl_no}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.pkg_value}}</td>
                                                    <td style="text-align:left;white-space:nowrap;">{{data.supplier_name}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.fab_qty}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.item}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.pkg_qty}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.ship_date}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.factory_arrived}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.due_date}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.amount_paid}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.interest_paid}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.payment_date}}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" style="text-align:center;white-space:nowrap;"><b>Total</b></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_consignment_value}}</b></td>
                                                    <td style="white-space:nowrap;;"></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_consignment_qty}}</b></td>
                                                    <td colspan="5" style="white-space:nowrap;;"></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_consignment_paid_value}}</b></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_consignment_interest_paid}}</b></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_consignment_dad_amount}}</b></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                    <br>
                                    <table class="table table-bordereless table-sm" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td style="text-align:center;border:0 !important;" class="sub-head"><b>FOC</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm table-data" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>S/L</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>DOCUMENT</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>SUPPLIER</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>VALUE</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>PKG</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>ITEM</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>FAB QTY</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>HAWB</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>HAWB DATE</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>MAWB</b></th>
                                            <th class="bg-primary" style="text-align:center;white-space:nowrap;"><b>IN HOUSE</b></th>
                                        </thead>
                                        <tbody>

                                            <tr v-if="Object.values(resultData.foc_list).length === 0">
                                                <td colspan="11" style="border:1px solid #dee2e6;text-align:center;">
                                                        No Data Found!
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <tr v-for="(data, k) in Object.values(resultData.import_list)" :key="k">
                                                    <td style="text-align:center;white-space:nowrap;">{{k+1}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">FOC</td>
                                                    <td style="text-align:left;white-space:nowrap;">{{data.supplier_name}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.value}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.package}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.item}}</td>
                                                    <td style="text-align:right;white-space:nowrap;">{{data.quantity}}</td>
                                                    <td style="text-align:left;white-space:nowrap;">{{data.hbl_no}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.hbl_date}}</td>
                                                    <td style="text-align:left;white-space:nowrap;">{{data.bl_no}}</td>
                                                    <td style="text-align:center;white-space:nowrap;">{{data.delivery_date}}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="6" style="text-align:center;white-space:nowrap;"><b>Total</b></td>
                                                    <td style="text-align:right;white-space:nowrap;"><b>{{resultData.total_foc_qty}}</b></td>
                                                    <td colspan="4" style="white-space:nowrap;"></td>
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
            <!-- End :: File Wise Import Monitoring Report -->
             <!-- Start :: Import History Report -->
            <div v-else-if="fields.report_type === 'import_history'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printImportHistoryArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="report-section-fixed">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td style="width:20%;">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printImportMonitoringReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <button @click="import_history_excel" target="_blank"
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
                                                </td>
                                                <td style="text-align:center;width:60%;" class="report-head">
                                                    <h5
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: capitalize;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td style="width:20%;"></td>
                                            </tr><tr>
                                                <td style="text-align: center;" colspan="3"><b>Total Value: </b>{{ parseFloat(resultData.total_value).toFixed(2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <br>
                                    <table class="table table-bordered table-sm" style="width:100%;margin:0 !important;" border="1">
                                        <tbody>
                                            <tr>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>SL.</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Unit</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Bank</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>File No</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>ILC No</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Supplier</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Country</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>BL No</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>BL Date</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Pkg</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Value</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Exc. Rate</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Amount (BDT)</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Fabric Qty</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Shipping Company</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Bill Of Entry</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Bill Of Entry Date</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Item</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>HS Code</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Delivery Date</b></td>
                                            </tr>
                                            <tr v-for="(data, k) in Object.values(resultData.imports)" :key="k">
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ k+1 }}</td>
                                                <td style="white-space:nowrap;text-align:left;vertical-align:top !important;">{{ data.unit }}</td>
                                                <td style="white-space:nowrap;text-align:left;vertical-align:top !important;">{{ data.bank }}</td>
                                                <td style="white-space:nowrap;text-align:left;vertical-align:top !important;">{{ data.file_no }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.ilc_number }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.supplier_name }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.country }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.bl_no }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.bl_date }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.pkg }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.value }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.exc_rate }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.bdt_value }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.fabric_qty }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.company }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.ben }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.bed }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.item }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.hscode }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.delivery_date }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Import History Report -->
             <!-- Start :: Import History Report -->
            <div v-else-if="fields.report_type === 'import_delivery_not_done'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printImportDeliveryNotDoneArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">

                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td style="width:20%;">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printImportMonitoringReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <button @click="import_delivery_not_done_excel" target="_blank"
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
                                                </td>
                                                <td style="text-align:center;width:60%;" class="report-head">
                                                    <h5
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: capitalize;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                </td>
                                                <td style="width:20%;"></td>
                                            </tr><tr>
                                                <td style="text-align: center;" colspan="3"><b>Total Value: </b>{{ parseFloat(resultData.total_value).toFixed(2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                 <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm table-head" style="width:100%;margin:0 !important;" border="1">
                                        <tbody>
                                            <tr class="sticky-head">
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>SL.</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Unit</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Bank</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>File No</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Supplier</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>ILC No</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>ILC Date</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Local/Foreign</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>LC Type</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Amend No</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Amend Date</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>BL No</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>BL Date</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Pkg</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Currency</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Value</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Payment Value (BDT)</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Fabric Qty</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Shipping Company</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Bill Of Entry</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Bill Of Entry Date</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Item</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>HS Code</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Receive Date</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Acceptance Date</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Bank Bill No</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Due Date</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space:nowrap;"><b>Supplier Due Date</b></td>
                                            </tr>
                                            <tr v-for="(data, k) in Object.values(resultData.imports)" :key="k">
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ k+1 }}</td>
                                                <td style="white-space:nowrap;text-align:left;vertical-align:top !important;">{{ data.unit }}</td>
                                                <td style="white-space:nowrap;text-align:left;vertical-align:top !important;">{{ data.bank }}</td>
                                                <td style="white-space:nowrap;text-align:left;vertical-align:top !important;">{{ data.file_no }}</td>
                                                <td style="white-space:nowrap;text-align:left;vertical-align:top !important;">{{ data.supplier_name }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.ilc_number }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.lc_date }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.lc_status }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ resultData.lc_types[data.lc_type_id] ?? null }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ resultData.amend_data[data.id]?.amend_no }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ resultData.amend_data[data.id]?.amend_date }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.bl_no }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.bl_date }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.pkg }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ resultData.currencies[data.lc_currency] ?? null  }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ data.value }}</td>
                                                <td style="white-space:nowrap;text-align:right;vertical-align:top !important;">{{ paymentValue(data) }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.fabric_qty }}</td>
                                                <td style="white-space:nowrap;text-align:left;vertical-align:top !important;">{{ data.company }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.ben }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.bed }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.item }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.hscode }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.delivery_date }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.acceptance_date }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.bank_bill_no }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.due_date }}</td>
                                                <td style="white-space:nowrap;text-align:center;vertical-align:top !important;">{{ data.supplier_due_date }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Import History Report -->

            <!-- Start :: Chiles Certificate Of Origin Report -->
            <div v-else-if="fields.report_type === 'chiles_certificate_of_origin'">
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
                    <div class="col-sm-12">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">
                                    <div class="row">
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-warning hidden-print"
                                                @click="printchCoO()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Print Report"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-print"></i>
                                            </button>
                                        </div>
                                        <div
                                            class="col-sm-6"
                                            style="width: 50%; float: left"
                                        >
                                            <h4
                                                style="
                                                    margin: 15px 10px 30px 10px;

                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                                {{ reportName }} Report
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="report-section-fixed m-0 p-0"
                                    v-on:scroll="onScroll"
                                    id="printArea"
                                >
                                    <table style="margin-top: 2.1in; margin-left: 0.65in; width: 6.8in; font-weight: 600;">
                                        <tr style="height: 0.925in; vertical-align: baseline;">
                                            <td colspan="4" style="font-size: 11px; line-height: 1;">
                                                <p style="padding-left: 1.9in; font-size: 11px;">
                                                    EPB REG NO :
                                                    <span v-if="resultData.hr_unit_id == 1" style="font-size: 11px;">BD00208</span>
                                                    <span v-if="resultData.hr_unit_id == 2" style="font-size: 11px;">BD05326</span>
                                                    <span v-if="resultData.hr_unit_id == 3" style="font-size: 11px;">BD03334</span>
                                                </p>
                                                {{ resultData.unit_name }}
                                                <br />
                                                {{ resultData.unit_address }}
                                            </td>
                                        </tr>
                                        <tr style="height: 1.2in; vertical-align: baseline;">
                                            <td colspan="4" style="padding-top: 0.35in; font-size: 11px; line-height: 1;" v-html="resultData.address">
                                            </td>
                                        </tr>
                                        <tr style="height: 0.729in; vertical-align: baseline;">
                                            <td colspan="4"></td>
                                        </tr>
                                        <tr style="height: 1.75in; vertical-align: baseline;">
                                            <td style="width: 3in; font-size: 11px; line-height: 1;">
                                                <p style="text-align: center; font-size: 11px;">
                                                    {{ resultData.total_carton_qty }} CTNS
                                                </p>
                                                <span v-for="(gd, gd_key) in Object.values(resultData.garment_descriptions)" :key="gd_key" style="font-size: 11px;">
                                                    {{ gd }}
                                                    <span v-if="gd_key != Object.keys(resultData.garment_descriptions).length - 2 && gd_key + 1 != Object.keys(resultData.garment_descriptions).length" style="font-size: 11px;">
                                                        ,
                                                    </span>
                                                    <span v-else>
                                                        <span v-if="Object.keys(resultData.garment_descriptions).length != 1 && gd_key + 1 != Object.keys(resultData.garment_descriptions).length" style="font-size: 11px;">
                                                            &
                                                        </span>
                                                    </span>
                                                </span>
                                                <br/>
                                                STYLE NO :
                                                <span v-for="(clr_name, cl_key) in Object.values(resultData.clr_names)" :key="cl_key" style="font-size: 11px;">
                                                    {{ clr_name }}
                                                    <span v-if="cl_key != Object.keys(resultData.clr_names).length - 2 && cl_key + 1 != Object.keys(resultData.clr_names).length" style="font-size: 11px;">
                                                        ,
                                                    </span>
                                                    <span v-else>
                                                        <span v-if="Object.keys(resultData.clr_names).length != 1 && cl_key + 1 != Object.keys(resultData.clr_names).length" style="font-size: 11px;">
                                                            &
                                                        </span>
                                                    </span>
                                                </span>
                                                <br/>
                                                PO NO :
                                                <span v-for="(po_no, PO_key) in Object.values(resultData.po_nos)" :key="PO_key" style="font-size: 11px;">
                                                    {{ po_no }}
                                                    <span v-if="PO_key != Object.keys(resultData.po_nos).length - 2 && PO_key + 1 != Object.keys(resultData.po_nos).length" style="font-size: 11px;">
                                                        ,
                                                    </span>
                                                    <span v-else>
                                                        <span v-if="Object.keys(resultData.po_nos).length != 1 && PO_key + 1 != Object.keys(resultData.po_nos).length" style="font-size: 11px;">
                                                            &
                                                        </span>
                                                    </span>
                                                </span>
                                                <br/>
                                                INVOICE NO :
                                                {{ resultData.invoice_no }}
                                                DT.
                                                {{ resultData.invoice_date }}
                                                <br />
                                                EXP NO. :
                                                {{ resultData.exp_no }} DT.
                                                {{ resultData.exp_date
                                                }}<br />CONTRACT NO.:{{
                                                    resultData.lc_contract_no
                                                }}
                                                DT.
                                                {{
                                                    resultData.contract_issue_date
                                                }}<br />
                                                BL NO:
                                                {{ resultData.bl_no }} DT.
                                                {{ resultData.bl_date }}
                                                <br />
                                                VESSEL:
                                                {{ resultData.feeder_vessel }} v-{{ resultData.feeder_voyage_no }}
                                            </td>
                                            <td style="width: 1.26in; line-height: 1;">
                                                <br />
                                                <br />
                                                <br />
                                                <p v-for="(hs_code, hs_key) in Object.values(resultData.hs_codes)" :key="hs_key" style="font-size: 11px; padding-left: 13px;">
                                                    {{ hs_code }}
                                                    <span v-if="hs_key != Object.keys(resultData.hs_codes).length - 2 && hs_key + 1 != Object.keys(resultData.hs_codes).length">
                                                        ,
                                                    </span>
                                                    <span v-else>
                                                        <span v-if="Object.keys(resultData.hs_codes).length != 1 && hs_key + 1 != Object.keys(resultData.hs_codes).length">
                                                            &
                                                        </span>
                                                    </span>
                                                </p>
                                            </td>
                                            <td style="font-size: 11px; padding-left: 12px; width: 1.26in;">
                                                <br />
                                                "B"
                                                <br />
                                                <br />
                                                48%
                                            </td>
                                            <td style="font-size: 11px; padding-left: 18px;">
                                                <br />
                                                {{ resultData.total_inv_qty }}
                                                PCS
                                                <br />
                                                <br />
                                                G.W.:
                                                {{ parseFloat((resultData.total_gross_weight == null || isNaN(resultData.total_gross_weight) ? 0 : resultData.total_gross_weight)).toFixed(2) }}
                                                KG
                                            </td>
                                        </tr>
                                        <tr style="height: 0.75in; vertical-align: baseline;">
                                            <td colspan="4" style="padding-top: 0.25in; padding-left: 1.5in;">
                                                AS PER INVOICE
                                            </td>
                                        </tr>
                                        <tr style="height: 3.28in; vertical-align: baseline;">
                                            <td colspan="2">
                                                <p style="padding-top: 1.002in; padding-left: 1.125in;">
                                                    BANGLADESH
                                                </p>
                                                <p style="padding-top: 0.35in; padding-left: 1in;">
                                                    DHAKA,
                                                    {{ resultData.current_date }}
                                                </p>
                                            </td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Chiles Certificate Of Origin Report -->

           <!-- Start :: Export Due Summary Report -->
            <div v-else-if="fields.report_type === 'export_bill_receive_summary'">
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
                                <div class="headline">
                                    <div class="row">
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-warning hidden-print"
                                                @click="printFunction()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Print Report"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-print"></i>
                                            </button>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success hidden-print"
                                                @click="excelDownload()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                style="font-size: 14px"
                                            >
                                                <i class="fa fa-file-excel-o"></i>
                                            </button>
                                        </div>
                                        <div
                                            class="col-sm-6"
                                            style="width: 50%; float: left"
                                        >
                                            <h4
                                                style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                                {{ reportName }} Report
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head" border="1" cellpadding="5">
                                        <tbody>
                                            <tr v-if="resultData.length === 0">
                                                <td colspan="14">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <template v-for="(file, key) in resultData">
                                                    <tr :key="key+'1'">
                                                        <td colspan="5"><b>File No.: {{file.fno}}</b></td>
                                                        <td colspan="4"><b>Buyer: {{file.buyer}}</b></td>
                                                        <td colspan="5"><b>Bank: {{file.bank}}</b></td>
                                                    </tr>
                                                    <tr :key="key+'2'">
                                                        <td class="text-center"><b>Inv No.</b></td>
                                                        <td class="text-center"><b>Inv Date</b></td>
                                                        <td class="text-center"><b>Exp No.</b></td>
                                                        <td class="text-center"><b>Exp Date</b></td>
                                                        <td class="text-center"><b>E L/C No.</b></td>
                                                        <td class="text-center"><b>Q Cat</b></td>
                                                        <td class="text-center"><b>Item</b></td>
                                                        <td class="text-center"><b>Pkg</b></td>
                                                        <td class="text-center"><b>Qty</b></td>
                                                        <td class="text-center"><b>BL Date</b></td>
                                                        <td class="text-center"><b>Ship Bill No.</b></td>
                                                        <td class="text-center"><b>Ship Bill Date</b></td>
                                                        <td class="text-center"><b>Exp Estimate Date</b></td>
                                                        <td class="text-center"><b>Value</b></td>
                                                    </tr>
                                                    <template v-for="(item, lckey) in file.items">
                                                        <tr :key="key+lckey+item.expno">
                                                            <td>{{item.invno}}</td>
                                                            <td>{{dateFormat(item.invdt)}}</td>
                                                            <td>{{item.expno}}</td>
                                                            <td class="text-center">{{dateFormat(item.expdt)}}</td>
                                                            <td class="text-center">{{item.elcno}}</td>
                                                            <td class="text-center">{{item.qcat}}</td>
                                                            <td class="text-center">{{item.item}}</td>
                                                            <td class="text-center">{{item.pkg}}</td>
                                                            <td class="text-center">{{item.qty}}</td>
                                                            <td class="text-center">{{ dateFormat(item.vsl_sail) }}</td>
                                                            <td class="text-center">{{item.ship_bill_no}}</td>
                                                            <td class="text-center">{{dateFormat(item.ship_bill_dt)}}</td>
                                                            <td class="text-center">{{dateFormat(item.expected_estimate_date)}}</td>
                                                            <td class="text-right">{{parseFloat(item.value).toFixed(2)}}</td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="key+'4'" class="bg-secondary text-white">
                                                        <td colspan="13"><b>Total Due</b></td>
                                                        <td class="text-right"><b>{{parseFloat(file.total_value).toFixed(2)}}</b></td>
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
            <!-- End :: Export Due Summary Report -->

            <!-- Start :: Bank Advise Monitoring Report -->
            <div v-else-if="fields.report_type === 'bank_advise_monitoring'">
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
                                <div class="headline">
                                    <div class="row">
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-warning hidden-print"
                                                @click="printFunction()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Print Report"
                                                style="font-size: 14px"
                                            >
                                                <i class="las la-print"></i>
                                            </button>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success hidden-print"
                                                @click="excelDownload()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                style="font-size: 14px"
                                            >
                                                <i class="fa fa-file-excel-o"></i>
                                            </button>
                                        </div>
                                        <div
                                            class="col-sm-6"
                                            style="width: 50%; float: left"
                                        >
                                            <h4
                                                style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                                {{ reportName }} Report
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head" border="1" cellpadding="5">
                                        <tbody>
                                            <tr v-if="resultData.length === 0">
                                                <td colspan="10">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <template v-for="(file, key) in resultData">
                                                    <tr :key="key+'1'">
                                                        <td colspan="12"><b>File No.: {{file.fno}}</b></td>
                                                        <!-- <td colspan="7"><b>Sales Contracts: </b> {{file.sales_contracts}}</td> -->
                                                    </tr>
                                                    <tr :key="key+'2'">
                                                        <td class="text-center"><b>L/C Number</b></td>
                                                        <td class="text-center"><b>Supplier</b></td>
                                                        <td class="text-center"><b>Item</b></td>
                                                        <td class="text-center"><b>Fab Qty</b></td>
                                                        <td class="text-center"><b>Inv No.</b></td>
                                                        <td class="text-center"><b>Pkg</b></td>
                                                        <td class="text-center"><b>MOD</b></td>
                                                        <td class="text-center"><b>UP</b></td>
                                                        <td class="text-center"><b>NND Date</b></td>
                                                        <td class="text-center"><b>Accept Date</b></td>
                                                        <td class="text-center"><b>Due Date</b></td>
                                                        <td class="text-right"><b>Value</b></td>
                                                    </tr>
                                                    <template v-for="(item, lckey) in file.items">
                                                        <tr :key="key+lckey+item.ilc_nbr">
                                                            <td>{{item.ilc_nbr}}</td>
                                                            <td>{{item.supplier}}</td>
                                                            <td>{{item.item}}</td>
                                                            <td class="text-center">{{item.fab_qty}}</td>
                                                            <td>{{item.inv_no}}</td>
                                                            <td class="text-center">{{item.pkg}}</td>
                                                            <td class="text-center">{{item.s_mode}}</td>
                                                            <td class="text-center">{{item.up}}</td>
                                                            <td class="text-center">{{ dateFormat(item.nnddt) }}</td>
                                                            <td class="text-center">{{ dateFormat(item.acpdt) }}</td>
                                                            <td class="text-center">{{dateFormat(item.duedt)}}</td>
                                                            <td class="text-right">{{parseFloat(item.value).toFixed(2)}}</td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="key+'4'" class="bg-secondary text-white">
                                                        <td colspan="11"><b>Total Due</b></td>
                                                        <td class="text-right"><b>{{parseFloat(file.total_value).toFixed(2)}}</b></td>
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
            <!-- End :: Bank Advise Monitoring Report -->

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
                                <div class="headline">
                                    <div class="row">
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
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
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-success hidden-print"
                                                @click="excelDownload()"
                                                data-toggle="tooltip"
                                                data-placement="top"
                                                title=""
                                                data-original-title="Excel Download"
                                                style="font-size: 14px"
                                            >
                                                <i class="fa fa-file-excel-o"></i>
                                            </button>
                                        </div>
                                        <div
                                            class="col-sm-6"
                                            style="width: 50%; float: left"
                                        >
                                            <h4
                                                style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                                {{ reportName }} Report
                                            </h4>
                                            <h6
                                                style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                                Report Print Date & Time: {{getData.data_time}}
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head custom-table" border="1" cellpadding="5">
                                        <tbody>
                                            <tr v-if="resultData.banks.length === 0">
                                                <td colspan="10">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <template v-for="(bank, bankey) in resultData.banks">
                                                    <tr :key="bankey">
                                                        <td colspan="24" style="background-color: #089bab !important;color:white;background:linear-gradient(to right,#089bab 0,#0db5c8 100%)!important;" class="border-black"><b>{{bank.name}}</b></td>
                                                    </tr>
                                                    <tr :key="bankey+'1'">
                                                        <td style="text-align:center;"><b>Unit</b></td>
                                                        <td style="text-align:center;"><b>File No.</b></td>
                                                        <td style="text-align:center;"><b>Buyer</b></td>
                                                        <td style="text-align:center;"><b>BTB Opened</b></td>
                                                        <td style="text-align:center;"><b>BTB %</b></td>
                                                        <td style="text-align:center;"><b>EX Per %</b></td>
                                                        <td style="text-align:center;"><b>Bills Due</b></td>
                                                        <td style="text-align:center;"><b>Bills Paid</b></td>
                                                        <td style="text-align:center;"><b>Accp Due</b></td>
                                                        <td style="text-align:center;"><b>BTB Due</b></td>
                                                        <td style="text-align:center;"><b>Total Liability</b></td>
                                                        <td style="text-align:center;"><b>Exp Order Value</b></td>
                                                        <td style="text-align:center;"><b>Export Done</b></td>
                                                        <td style="text-align:center;"><b>Export Realize</b></td>
                                                        <td style="text-align:center;"><b>Export %</b></td>
                                                        <td style="text-align:center;"><b>SFP</b></td>
                                                        <td style="text-align:center;"><b>XBD</b></td>
                                                        <td style="text-align:center;"><b>XF</b></td>
                                                        <td style="text-align:center;"><b>DM</b></td>
                                                        <td style="text-align:center;"><b>Short Shipment</b></td>
                                                        <td style="text-align:center;"><b>Export Due</b></td>
                                                        <td style="text-align:center;"><b>DAD Balance</b></td>
                                                        <td style="text-align:center;"><b>Total Fund</b></td>
                                                        <td style="text-align:center;"><b>Net Position</b></td>
                                                    </tr>
                                                    <template v-for="(unit, unitkey) in bank.units">
                                                        <tr v-for="(file, fileKey) in unit.files" :key="bankey+unitkey+fileKey">
                                                                <td v-if="fileKey === 0" :rowspan="unit.files.length > 0 ? unit.files.length : 1"  style="text-align:center;">{{ unit.unit_name }}</td>
                                                                <td style="text-align:center;">{{ file.fno }}</td>
                                                                <td style="text-align:center;">{{ file.byr }}</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.btb_opened) }} k</td>
                                                                <td style="text-align:right;">{{ parseFloat(file.btb_percentage) }}%</td>
                                                                <td style="text-align:right;">{{ parseFloat(file.ex_percentage) }}%</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.bills_due) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.bills_paid) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.accp_due) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.btb_due) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.total_lib) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.exp_order_value) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.export_done) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.export_realize) }} k</td>
                                                                <td style="text-align:right;">{{ parseFloat(file.exp_percentage) }}%</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.sfp) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.xbd) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.xf) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.dm) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.exp_s_ship) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.export_due) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.dad_balance) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.total_fund) }} k</td>
                                                                <td style="text-align:right;">$ {{ parseFloat(file.net_position) }} k</td>
                                                        </tr>
                                                        <tr :key="bankey+unitkey+'1'+unit.unit_total_btb_opened">
                                                            <td colspan="3"><b>{{ unit.unit_name }} UNIT TOTAL</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_btb_opened) }} k</b></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_bills_due) }} k</b></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_lib) }} k</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_exp_order_value) }} k</b></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_sfp) }} k</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_xbd) }} k</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_xf) }} k</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_dm) }} k</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_exp_s_ship) }} k</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_export_due) }} k</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_dad_balance) }} k</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_total_fund) }} k</b></td>
                                                            <td style="text-align:right;"><b>$ {{ parseFloat(unit.unit_total_net_position) }} k</b></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="bankey+'2'">
                                                        <td colspan="3" style="background:#bbdefb;"><b>{{bank.name}} BANK TOTAL</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_btb_opened) }} k</b></td>
                                                        <td style="background:#bbdefb;"></td>
                                                        <td style="background:#bbdefb;"></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_bills_due) }} k</b></td>
                                                        <td style="background:#bbdefb;"></td>
                                                        <td style="background:#bbdefb;"></td>
                                                        <td style="background:#bbdefb;"></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_lib) }} k</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_exp_order_value) }} k</b></td>
                                                        <td style="background:#bbdefb;"></td>
                                                        <td style="background:#bbdefb;"></td>
                                                        <td style="background:#bbdefb;"></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_sfp) }} k</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_xbd) }} k</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_xf) }} k</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_dm) }} k</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_exp_s_ship) }} k</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_export_due) }} k</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_dad_balance) }} k</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_total_fund) }} k</b></td>
                                                        <td style="background:#bbdefb;text-align:right;"><b>$ {{ parseFloat(bank.bank_total_net_position) }} k</b></td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td colspan="3" style="background:#a5d6a7;"><b>GRAND TOTAL</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_btb_opened) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"></td>
                                                    <td style="background:#a5d6a7;text-align:right;"></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_bills_due) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"></td>
                                                    <td style="background:#a5d6a7;text-align:right;"></td>
                                                    <td style="background:#a5d6a7;text-align:right;"></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_lib) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_exp_order_value) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"></td>
                                                    <td style="background:#a5d6a7;text-align:right;"></td>
                                                    <td style="background:#a5d6a7;text-align:right;"></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_sfp) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_xbd) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_xf) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_dm) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_exp_s_ship) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_export_due) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_dad_balance) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_total_fund) }} k</b></td>
                                                    <td style="background:#a5d6a7;text-align:right;"><b>$ {{ parseFloat(resultData.grand_total_net_position) }} k</b></td>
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

            <!-- Start :: Budget And Forcasting Report -->
            <div v-else-if="fields.report_type === 'budgeting_and_forcasting'">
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
                                <div class="headline">
                                    <div class="row" style="padding-top: 30px;">
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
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
                                        </div>
                                        <div class="col-sm-6" style="width: 50%; float: left;text-align:center;">
                                            <h4
                                                style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                            Budgeting And Forecasting Report
                                            </h4>
                                            <p><b>Date:</b> {{resultData.start_month}} To {{resultData.end_month}}</p>
                                        </div>
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head bfr-table" border="1" cellpadding="5">
                                        <tbody>
                                            <tr v-if="resultData.data.length === 0">
                                                <td :colspan="resultData.role ? 11 : 10">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <tr>
                                                    <td style="text-align:center;"><b>Month</b></td>
                                                    <td style="text-align:center;"><b>Planed EXF Qty</b></td>
                                                    <td style="text-align:center;"><b>FOB Value</b></td>
                                                    <td style="text-align:center;"><b>Expected Payment Received Amount</b></td>
                                                    <td style="text-align:center;"><b>B2B Liability</b></td>
                                                    <td style="text-align:center;" v-if="resultData.role"><b>Oracle B2B Liability</b></td>
                                                    <td style="text-align:center;"><b>Opening DAD Balance</b></td>
                                                    <td style="text-align:center;"><b>Monthly Expense</b></td>
                                                    <td style="text-align:center;"><b>Month End Balance</b></td>
                                                </tr>
                                                <template v-for="(data, k) in resultData.data">
                                                    <tr :key="k">
                                                        <td style="text-align:center;">{{k}}</td>
                                                        <td style="text-align:right;">{{data.planed_exp_qty}} Pcs</td>
                                                        <td style="text-align:right;">$ {{data.fob_value}}</td>
                                                        <td style="text-align:right;cursor: pointer;" title="Click To See Order Details" @click="report_preview(data.start_date,data.end_date,data.from_date)">$ {{data.expected_receive_amount}}</td>
                                                        <td style="text-align:right;">$ {{data.payable_amount}}</td>
                                                        <td style="text-align:right;" v-if="resultData.role">$ {{data.oracle_payable_amount}}</td>
                                                        <td style="text-align:right;">$ {{data.opening_dad_balance}}</td>
                                                        <td style="text-align:right;">$ {{data.expense_amount}}</td>
                                                        <td style="text-align:right;">$ {{data.current_balance}}</td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td style="text-align:center;"><b>Total</b></td>
                                                    <td style="text-align:right;"><b>{{resultData.total_planed_exp_qty}} Pcs</b></td>
                                                    <td style="text-align:right;"><b>$ {{resultData.total_fob_value}}</b></td>
                                                    <td style="text-align:right;"><b>$ {{resultData.total_expected_receive_amount}}</b></td>
                                                    <td style="text-align:right;"><b>$ {{resultData.total_btb_payable_amount}}</b></td>
                                                    <td style="text-align:right;" v-if="resultData.role"><b>$ {{resultData.total_oracle_btb_payable_amount}}</b></td>
                                                    <td></td>
                                                    <td style="text-align:right;"><b>$ {{resultData.total_expense_amount}}</b></td>
                                                    <td></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                    <div class="col-md-12">
                                        <div class="row" v-if="bfloader">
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
                                        <div v-else class="row m-0" >
                                            <BFOrderReport v-if="bfOrderReport" :order_data="bf_orders" :start_date="start_date" :end_date="end_date" :from_date="bf_from_date" @showBuyerBFModal="buyerBFSummaryReport = true" @showFullDetailsModal="bfDetailsReport = true"  />
                                        </div>
                                    </div>

                                </div>


                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- End :: Budget And Forcasting Report -->

            <!-- Start :: Export PRC Report -->
            <div v-else-if="fields.report_type === 'export_prc'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printExportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="report-section-fixed">
                                    <table class="table table-bordered table-sm" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td colspan="3" style="border:1px solid white;">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printMonitoringReport()"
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
                                                <td colspan="3" style="text-align:center;border:1px solid white;">
                                                    <h5 style=" margin: 0;font-weight: bold;text-align: center;text-transform: uppercase;">{{ reportName }} Report</h5>
                                                    <p>
                                                        <b>Date Range: </b>{{ resultData.day_range }}
                                                        <template v-if="resultData.date_type === 1"> (Invoice Date)</template>
                                                        <template v-if="resultData.date_type === 2"> (BL Date)</template>
                                                        <template v-if="resultData.date_type === 3"> (RDT)</template>
                                                    </p>
                                                </td>
                                                <td colspan="2" style="border:1px solid white;"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" style="text-align: left;border:1px solid white;"><b>Unit: </b>{{ resultData.unit }}</td>
                                                <td colspan="3" style="text-align: center;border:1px solid white;"><b>Buyer: </b>{{ resultData.buyers }}</td>
                                                <td colspan="2" style="text-align: right;border:1px solid white;"><b>Bank: </b>{{ resultData.banks }}</td>
                                            </tr>
                                            <tr><td colspan="8" style="border-left:1px solid white;border-top:1px solid white;border-right:1px solid white;">Run Time: {{resultData.run_time}}</td></tr>

                                            <tr>
                                                <td class="bg-primary" style="text-align:center;"><b>SL</b></td>
                                                <td class="bg-primary" style="text-align:center;" colspan="2"><b>MONTH & YEAR</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>{{ resultData.amount_type === 1 ? 'INVOICE' : 'RIM' }} AMOUNT (USD)</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>QUANTITY/DOZ</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>NO. DOC</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>{{ resultData.amount_type === 1 ? 'INVOICE' : 'RIM' }} AMOUNT (BDT)</b></td>
                                                <td class="bg-primary" style="text-align:center;"><b>PERCENT</b></td>
                                            </tr>
                                            <tr v-if="Object.values(resultData.master_data).length === 0">
                                                <td colspan="8">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>

                                                <template v-for="(data, k) in Object.values(resultData.master_data)">
                                                    <tr :key="k">
                                                        <td width="5%" style="text-align:center;">{{k+1}}</td>
                                                        <td width="10%" style="text-align:left;cursor: pointer;color:blue;" @click="showPRCDetailsReport(data,resultData)">{{data.month}}</td>
                                                        <td width="10%" style="text-align:center;">{{data.year}}</td>
                                                        <td width="20%" style="text-align:right;">{{resultData.amount_type === 1 ? data.inv_value : data.amount_usd}}</td>
                                                        <td width="15%" style="text-align:right;">{{data.qty_dzn}}</td>
                                                        <td width="10%" style="text-align:center;">{{data.total_doc}}</td>
                                                        <td width="25%" style="text-align:right;">{{resultData.amount_type === 1 ? data.value_bdt : data.amount_bdt}}</td>
                                                        <td width="5%" style="text-align:right;">{{data.percent}}%</td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td style="text-align:left;" colspan="3"><b>Total</b></td>
                                                    <td style="text-align:right;"><b>{{ resultData.amount_type === 1 ? resultData.total_inv_value : resultData.total_amount_usd}}</b></td>
                                                    <td style="text-align:right;"><b>{{resultData.total_qty_dzn}}</b></td>
                                                    <td style="text-align:center;"><b>{{resultData.total_doc}}</b></td>
                                                    <td style="text-align:right;"><b>{{resultData.amount_type === 1 ? resultData.total_value_bdt : resultData.total_amount_bdt}}</b></td>
                                                    <td style="text-align:right;"><b>{{resultData.total_percent}}%</b></td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align:left;" colspan="3"><b>Grand Total</b></td>
                                                    <td style="text-align:right;"><b>US$ {{resultData.amount_type === 1 ? resultData.total_inv_value_text  : resultData.total_amount_usd_text}}</b></td>
                                                    <td colspan="2"></td>
                                                    <td style="text-align:right;"><b>Tk. {{ resultData.amount_type === 1 ? resultData.total_value_bdt_text  : resultData.total_amount_bdt_text }}</b></td>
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
            <!-- End :: Export PRC Report -->

            <!-- Start :: Export Monitoring Report -->
            <div v-else-if="fields.report_type === 'export_monitoring'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printExportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="report-section-fixed">
                                    <table class="table table-borderless" style="width:100%;margin:0 !important;">
                                        <tbody>
                                            <tr>
                                                <td colspan="2">
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printMonitoringReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>
                                                    <button @click="excelMonitoringReport" target="_blank"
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
                                                </td>
                                                <td colspan="3" style="text-align:center;">
                                                    <h5
                                                    style="
                                                        margin: 0;
                                                        font-weight: bold;
                                                        text-align: center;
                                                        text-transform: capitalize;
                                                    "
                                                >
                                                    {{ reportName }} Report
                                                </h5>
                                                <h5 style="font-size:14px;margin: 0;">
                                                    <b>Type:</b>
                                                    <template v-if="parseInt(getData.input.export_invoice_type) === 1">
                                                        BULK
                                                    </template>
                                                    <template v-else-if="parseInt(getData.input.export_invoice_type) === 2">
                                                        SMS
                                                    </template>
                                                    <template v-else-if="parseInt(getData.input.export_invoice_type) === 3">
                                                        Photo Sample
                                                    </template>
                                                    <template v-else>
                                                        SMS & Photo Sample
                                                    </template>
                                                </h5>
                                                </td>
                                                <td colspan="2"></td>
                                            </tr>
                                            <tr><td colspan="7">Run Time: {{resultData.run_time}}</td></tr>

                                            <tr>
                                                <td class="bg-primary" style="text-align:center;border:1px solid black;"><b>BUYER</b></td>
                                                <td class="bg-primary" style="text-align:center;border:1px solid black;"><b>DM</b></td>
                                                <td class="bg-primary" style="text-align:center;border:1px solid black;"><b>XF</b></td>
                                                <td class="bg-primary" style="text-align:center;border:1px solid black;"><b>XBD</b></td>
                                                <td class="bg-primary" style="text-align:center;border:1px solid black;"><b>BUYER TOTAL</b></td>
                                                <td class="bg-primary" style="text-align:center;border:1px solid black;"><b>SFP</b></td>
                                                <td class="bg-primary" style="text-align:center;border:1px solid black;"><b>BUYER TOTAL</b></td>
                                            </tr>
                                            <tr v-if="Object.values(resultData.buyers).length === 0">
                                                <td colspan="7" style="border:1px solid black;">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>

                                                <template v-for="(data, k) in Object.values(resultData.buyers)">
                                                    <tr :key="k" v-if="parseInt(data.dm) > 0 || parseInt(data.xf) > 0 || parseInt(data.xbd) > 0 || parseInt(data.sfp) > 0">
                                                        <td style="text-align:center;border:1px solid black;">{{data.buyer}}</td>
                                                        <td @click="parseInt(data.dm) > 0 ? showExportMonitoringDetails('dm',parseInt(getData.input.export_invoice_type),data.b_id) : ''" :class="parseInt(data.dm) > 0 ? 'hover-bg' : ''" style="text-align:center;border:1px solid black;">{{data.dm}}</td>
                                                        <td @click="parseInt(data.xf) > 0 ? showExportMonitoringDetails('xf',parseInt(getData.input.export_invoice_type),data.b_id) : ''" :class="parseInt(data.xf) > 0 ? 'hover-bg' : ''" style="text-align:center;border:1px solid black;">{{data.xf}}</td>
                                                        <td @click="parseInt(data.xbd) > 0 ? showExportMonitoringDetails('xbd',parseInt(getData.input.export_invoice_type),data.b_id) : ''" :class="parseInt(data.xbd) > 0 ? 'hover-bg' : ''" style="text-align:center;border:1px solid black;">{{data.xbd}}</td>
                                                        <td style="text-align:center;border:1px solid black;">{{parseInt(data.dm) + parseInt(data.xf) + parseInt(data.xbd)}}</td>
                                                        <td @click="parseInt(data.sfp) > 0 ? showExportMonitoringDetails('sfp',parseInt(getData.input.export_invoice_type),data.b_id) : ''" :class="parseInt(data.sfp) > 0 ? 'hover-bg' : ''" style="text-align:center;border:1px solid black;">{{data.sfp}}</td>
                                                        <td style="text-align:right;border:1px solid black;">${{data.total_amount}}K</td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td style="text-align:center;border:1px solid black;"><b>Total</b></td>
                                                    <td @click="parseInt(resultData.total_dm) > 0 ? showExportMonitoringDetails('dm',parseInt(getData.input.export_invoice_type)) : ''" :class="parseInt(resultData.total_dm) > 0 ? 'hover-bg' : ''" style="text-align:center;border:1px solid black;"><b>{{resultData.total_dm}}</b></td>
                                                    <td @click="parseInt(resultData.total_xf) > 0 ? showExportMonitoringDetails('xf',parseInt(getData.input.export_invoice_type)) : ''" :class="parseInt(resultData.total_xf) > 0 ? 'hover-bg' : ''" style="text-align:center;border:1px solid black;"><b>{{resultData.total_xf}}</b></td>
                                                    <td @click="parseInt(resultData.total_xbd) > 0 ? showExportMonitoringDetails('xbd',parseInt(getData.input.export_invoice_type)) : ''" :class="parseInt(resultData.total_xbd) > 0 ? 'hover-bg' : ''" style="text-align:center;border:1px solid black;"><b>{{resultData.total_xbd}}</b></td>
                                                    <td style="text-align:center;border:1px solid black;"><b>{{resultData.buyer_total}}</b></td>
                                                    <td @click="parseInt(resultData.total_sfp) > 0 ? showExportMonitoringDetails('sfp',parseInt(getData.input.export_invoice_type)) : ''" :class="parseInt(resultData.total_sfp) > 0 ? 'hover-bg' : ''" style="text-align:center;border:1px solid black;"><b>{{resultData.total_sfp}}</b></td>
                                                    <td style="text-align:right;border:1px solid black;"><b>${{resultData.total_amount}}K</b></td>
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
            <!-- End :: Export Monitoring Report -->

            <!-- Start :: Export ELC Monitoring Report -->
            <div v-else-if="fields.report_type === 'export_elc_monitoring'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printExportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <table class="table table-borderless table-sm" style="width:100%;margin:0 !important;">
                                    <tbody>
                                        <tr>
                                            <td style="border:1px solid white;width:25%;">
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-warning hidden-print"
                                                    @click="printMonitoringReport()"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title=""
                                                    data-original-title="Print Report"
                                                    style="font-size: 14px"
                                                >
                                                    <i class="las la-print"></i>
                                                </button>
                                                <button @click="excelMonitoringReport" target="_blank"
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
                                            </td>
                                            <td style="text-align:center;border:1px solid white;width:50%;">
                                                <h5
                                                style="
                                                    margin: 0;
                                                    font-weight: bold;
                                                    font-size:16px;
                                                    text-align: center;
                                                    text-transform: uppercase;
                                                "
                                            >
                                                {{ reportName }} Report
                                            </h5>
                                            </td>
                                            <td style="border:1px solid white;width:25%;"></td>
                                        </tr>
                                        <tr><td colspan="7" style="border:1px solid white;width:100%;"><b>Run Time: </b> {{resultData.run_time}}</td></tr>
                                    </tbody>
                                </table>
                                <div class="report-section-fixed">

                                    <table class="table table-bordered table-sm" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>FILE</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>ELC NO.</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>ELC DATE</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>EXPIRY DATE</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>BANK</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>ELC QTY</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>EXPORT QTY</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>EXPORT QTY DUE</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>ELC VALUE</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>EXPORT VALUE</b></th>
                                                <th class="bg-primary sticky-head" style="text-align:center;"><b>EXPORT DUE</b></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="Object.values(resultData.master_data).length === 0">
                                                <td colspan="8" style="text-align:center;">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <template v-for="(buyer, b) in resultData.master_data">
                                                    <tr :key="b"><td colspan="8"><b>Buyer: </b> {{ b }}</td></tr>
                                                    <template v-for="(file, fno) in buyer.files">
                                                        <tr v-for="(elc, i) in file.elc_list" :key="b+'_'+fno+'_'+i">
                                                            <td v-if="i===0" :rowspan="file.rows" style="text-align:center;vertical-align:top !important;">{{ fno }}</td>
                                                            <td style="text-align:center;">{{ i+1 }}</td>
                                                            <td style="text-align:center;" :style="parseFloat(elc.total_value) > 0 ? 'color:#008f9f;cursor:pointer;' : ''" @click="parseFloat(elc.total_value) > 0 ? showElcDetailsReport(b,fno,elc) : null">{{ elc.elc_no }}</td>
                                                            <td style="text-align:center;">{{ elc.elc_date }}</td>
                                                            <td style="text-align:center;">{{ elc.expiry_date }}</td>
                                                            <td style="text-align:center;">{{ elc.bank }}</td>
                                                            <td style="text-align:center;" :style="parseInt(elc.total_qty) <= 0 || elc.total_qty === null ? 'color:red;' : ''">{{ elc.total_qty ? elc.total_qty : 0 }}</td>
                                                            <td style="text-align:center;">{{ elc.export_qty ? elc.export_qty : 0 }}</td>
                                                            <td style="text-align:center;">{{ (elc.total_qty ? elc.total_qty : 0) - (elc.export_qty ? elc.export_qty : 0) }}</td>
                                                            <td style="text-align:right;">${{ parseFloat(elc.total_value) > 0 ? parseFloat(elc.total_value).toLocaleString('en-US') : 0 }}</td>
                                                            <td style="text-align:right;">${{ parseFloat(elc.export_value) > 0 ? parseFloat(elc.export_value).toLocaleString('en-US') : 0 }}</td>
                                                            <td style="text-align:right;">${{ parseFloat(((elc.total_value ? elc.total_value : 0) - (elc.export_value ? elc.export_value : 0))).toLocaleString('en-US') }}</td>
                                                        </tr>
                                                        <tr :key="fno">
                                                            <td style="text-align:center;border-right:1px solid white;"><b>{{ fno }} Total</b></td>
                                                            <td colspan="5" style="border-left:1px solid white;"></td>
                                                            <td style="text-align:center;"><b>{{ file.total_qty ? file.total_qty : 0 }}</b></td>
                                                            <td style="text-align:center;"><b>{{ file.export_qty ? file.export_qty : 0 }}</b></td>
                                                            <td style="text-align:center;"><b>{{ file.remaining_qty ? file.remaining_qty : 0 }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(file.total_value) > 0 ? parseFloat(file.total_value).toLocaleString('en-US') : 0 }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(file.export_value) > 0 ? parseFloat(file.export_value).toLocaleString('en-US') : 0 }}</b></td>
                                                            <td style="text-align:right;"><b>${{ parseFloat(file.remaining_value) > 0 ? parseFloat(file.remaining_value).toLocaleString('en-US') : 0 }}</b></td>
                                                        </tr>
                                                    </template>
                                                    <tr :key="b+'_1'">
                                                        <td style="text-align:left;border-right:1px solid white;"><b>{{ b }} Total</b></td>
                                                        <td colspan="5" style="border-left:1px solid white;"></td>
                                                        <td style="text-align:center;"><b>{{ buyer.total_qty ? buyer.total_qty : 0 }}</b></td>
                                                        <td style="text-align:center;"><b>{{ buyer.export_qty ? buyer.export_qty : 0 }}</b></td>
                                                        <td style="text-align:center;"><b>{{ buyer.remaining_qty ? buyer.remaining_qty : 0 }}</b></td>
                                                        <td style="text-align:right;"><b>${{ parseFloat(buyer.total_value) > 0 ? parseFloat(buyer.total_value).toLocaleString('en-US') : 0 }}</b></td>
                                                        <td style="text-align:right;"><b>${{ parseFloat(buyer.export_value) > 0 ? parseFloat(buyer.export_value).toLocaleString('en-US') : 0 }}</b></td>
                                                        <td style="text-align:right;"><b>${{ parseFloat(buyer.remaining_value) > 0 ? parseFloat(buyer.remaining_value).toLocaleString('en-US') : 0 }}</b></td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td style="text-align:left;border-right:1px solid white;"><b>Grand Total</b></td>
                                                    <td colspan="5" style="border-left:1px solid white;"></td>
                                                    <td style="text-align:center;"><b>{{ resultData.total_qty ? resultData.total_qty : 0 }}</b></td>
                                                    <td style="text-align:center;"><b>{{ resultData.export_qty ? resultData.export_qty : 0 }}</b></td>
                                                    <td style="text-align:center;"><b>{{ resultData.remaining_qty ? resultData.remaining_qty : 0 }}</b></td>
                                                    <td style="text-align:right;"><b>${{ parseFloat(resultData.total_value) > 0 ? parseFloat(resultData.total_value).toLocaleString('en-US') : 0 }}</b></td>
                                                    <td style="text-align:right;"><b>${{ parseFloat(resultData.export_value) > 0 ? parseFloat(resultData.export_value).toLocaleString('en-US') : 0 }}</b></td>
                                                    <td style="text-align:right;"><b>${{ parseFloat(resultData.remaining_value) > 0 ? parseFloat(resultData.remaining_value).toLocaleString('en-US') : 0 }}</b></td>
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
            <!-- End :: Export ELC Monitoring Report -->

            <!-- Start :: File Wise Export Monitoring Report -->
            <div v-else-if="fields.report_type === 'file_wise_export_monitoring'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printExportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">
                                    <div class="row">
                                        <div class="col-sm-3" style="width: 25%; float: left">
                                            <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printDynamicReport()"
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
                                        </div>
                                        <div class="col-sm-6 report-title w-100 text-center" style="width: 50%; float: left;">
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

                                        <div class="w-100 col-md-12" style="margin-bottom: 10px;">
                                            <div style="width:35%;float:left;text-transform: uppercase;"><b>Run TIme: </b>{{  getDateTime() }}</div>
                                            <div style="width:30%;float:left;text-transform: uppercase;text-align: center;"><b>File No. : </b>{{ resultData.file_no }}</div>
                                            <div style="width:35%;float:left;text-align: right;text-transform: uppercase;"><b>Generated By:</b> {{ attributes.generator_name }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered" style="width:100%;margin:0 !important;">
                                        <tbody>

                                            <tr>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>ELC NO.</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>INVOICE NO.</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>EX-FTY DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>EXP NO.</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>EXP DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>COUNTRY</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>QTY</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>CARTON</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>SHIPMENT DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>SHIP MODE</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>BL SURRENDER DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>SHIPPING BILL NO</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>SHIPPING BILL DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>BANK SUB. DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>PAYMENT DUE DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>STATEMENT DATE</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>BANK BILL NO</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>BILL AMOUNT ($)</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>REALISED AMOUNT ($)</b></td>
                                                <td class="bg-primary" style="text-align:center;white-space: nowrap;"><b>DATE OF REALIZATION</b></td>
                                            </tr>
                                            <template v-if="Object.values(resultData.exports).length > 0">
                                                <template v-for="(sc,i) in resultData.exports">
                                                    <tr v-for="(invoice,j) in Object.values(sc)" :key="i+'_'+j">
                                                        <td :rowspan="Object.values(sc).length" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;">{{ i }}</td>
                                                        <td style="white-space: nowrap;">{{ invoice.invoice_no }}</td>
                                                        <td style="text-align:center;white-space: nowrap;">{{ invoice.ex_factory_date }}</td>
                                                        <td style="white-space: nowrap;">{{ invoice.exp_no }}</td>
                                                        <td style="text-align:center;white-space: nowrap;">{{ invoice.exp_date }}</td>
                                                        <td style="white-space: nowrap;">{{ invoice.destination }}</td>
                                                        <td style="white-space: nowrap;text-align: right;">{{ invoice.qty }}</td>
                                                        <td style="white-space: nowrap;text-align: right;">{{ invoice.carton_qty }}</td>
                                                        <td style="text-align:center;white-space: nowrap;">{{ invoice.vessel_sail }}</td>
                                                        <td style="text-align:center;white-space: nowrap;text-transform: uppercase;">{{ invoice.shipping_mode }}</td>
                                                        <td style="text-align:center;white-space: nowrap;">{{ invoice.bl_surrender_date }}</td>
                                                        <td style="white-space: nowrap;">{{ invoice.ship_bill_no }}</td>
                                                        <td style="text-align:center;white-space: nowrap;">{{ invoice.ship_bill_date }}</td>
                                                        <td style="white-space: nowrap;text-align:center;">{{ invoice.bank_sub_date }}</td>
                                                        <td style="white-space: nowrap;text-align:center;">{{ invoice.payment_due_date }}</td>
                                                        <td style="white-space: nowrap;text-align:center;">{{ invoice.statement_date }}</td>
                                                        <td style="white-space: nowrap;">{{ invoice.bank_bill_no }}</td>
                                                        <td style="text-align:right;white-space: nowrap;">{{ invoice.value }}</td>
                                                        <td style="text-align:right;white-space: nowrap;">{{ invoice.ram }}</td>
                                                        <td style="text-align:center;white-space: nowrap;">{{ invoice.rdt }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <td colspan="20" style="border:1px solid black;">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: File Wise Export Monitoring Report -->

            <!-- Start :: ERP & Oracle Export Monitoring Report -->
            <div v-else-if="fields.report_type === 'erp_oracle_export_monitoring'">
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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printExportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">
                                    <div class="row">
                                        <div class="col-sm-3" style="width: 25%; float: left">
                                            <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printDynamicReport()"
                                                        data-toggle="tooltip"
                                                        data-placement="top"
                                                        title=""
                                                        data-original-title="Print Report"
                                                        style="font-size: 14px"
                                                    >
                                                        <i class="las la-print"></i>
                                                    </button>

                                                    <button @click="downloadERPOracleExcel()" target="_blank"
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
                                        <div class="col-sm-6 report-title w-100 text-center" style="width: 50%; float: left;">
                                            <h4 style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: uppercase;
                                                ">
                                                {{ reportName }} Report
                                            </h4>



                                        </div>
                                        <div class="col-sm-3" style="width: 25%; float: left"></div>

                                        <div class="w-100 col-md-12" style="margin-bottom: 10px;">
                                            <div style="width:35%;float:left;text-transform: uppercase;"><b>Run TIme: </b>{{ resultData.run_time }}</div>
                                            <div style="width:30%;float:left;text-transform: uppercase;text-align: center;"><b>Total Qty : </b>{{ resultData.total_qty }} Pcs</div>
                                            <div style="width:35%;float:left;text-align: right;text-transform: uppercase;"><b>Total Value:</b> ${{ resultData.total_value }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered" border="1" style="width:100%;margin:0 !important;">
                                        <thead>
                                            <tr>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>SL</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>BUYER</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>BANK</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>FILE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>INVOICE NO</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>INVOICE DATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>GS INVOICE NO</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>EXP NO.</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>EXP DATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>ELC NO.</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>COUNTRY</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>EX-FTY DATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>VSL SAIL DATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>BL DATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>INVOICE QTY</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>INVOICE VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>INVOICE ACTUAL VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>RDT</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>RAM</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>EXCHANGE RATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>INCENTIVE (%)</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>PO NO</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>PO SHIPPED QTY</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>GS FOB</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>GS VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>EX-FTY DATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>EXPECTED DATE</b></td>
                                            </tr>
                                        </thead>
                                        <tbody>


                                            <template v-if="Object.values(resultData.master).length > 0">
                                                <template v-for="(invoice,i) in resultData.master">
                                                    <tr v-for="(po,j) in Object.values(invoice.po_list)" :key="i+'_'+j">
                                                        <td :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ i+1 }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;" v-html="invoice.buyer"></td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ invoice.bank }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ invoice.file_no }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ invoice.invoice_no }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;text-transform:uppercase;">{{ invoice.invoice_date }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ invoice.gs_invoice_no }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ invoice.exp_no }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;text-transform:uppercase;">{{ invoice.exp_date }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;" v-html="invoice.elc_no"></td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ invoice.destination }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;text-transform:uppercase;">{{ invoice.ex_factory_date }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;text-transform:uppercase;">{{ invoice.vessel_sail }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;text-transform:uppercase;">{{ invoice.bl_date }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ invoice.qty }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:right;">{{ invoice.value }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:right;">{{ invoice.actual_value }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;text-transform:uppercase;">{{ invoice.rdt }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:right;">{{ invoice.ram ? invoice.ram : '0.00' }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:right;">{{ invoice.ex_rate ? invoice.ex_rate : '0.00' }}</td>
                                                        <td  :rowspan="invoice.rowspan" v-if="j === 0" style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ parseInt(invoice.pct) === 4 ? 4 : 1 }}</td>
                                                        <td style="white-space: nowrap;text-align:center;">{{ po.po_no }}</td>
                                                        <td style="white-space: nowrap;text-align:center;">{{ po.inv_qty }}</td>
                                                        <td style="white-space: nowrap;text-align:right;">{{ po.gs_unit_price }}</td>
                                                        <td style="white-space: nowrap;text-align:right;">{{ po.gs_value }}</td>
                                                        <td style="white-space: nowrap;text-align:center;">{{ po.po_ex_fty }}</td>
                                                        <td style="white-space: nowrap;text-align:center;">{{ po.expected_dt }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <template v-else>
                                                <td colspan="25" style="border:1px solid black;">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: ERP & Oracle Export Monitoring Report -->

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
                <div v-else class="row pt-5">
                    <div class="col-sm-12" id="printExportMonitoringArea">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">
                                    <div class="row">
                                        <div class="col-sm-3" style="width: 25%; float: left">
                                            <button
                                                        type="button"
                                                        class="btn btn-sm btn-warning hidden-print"
                                                        @click="printDynamicReport()"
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
                                        </div>
                                        <div class="col-sm-6 report-title w-100 text-center" style="width: 50%; float: left;">
                                            <h4 style="
                                                    margin: 4px 10px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: uppercase;
                                                ">
                                                {{ reportName }} Report
                                            </h4>

                                        </div>
                                        <div class="col-sm-3" style="width: 25%; float: left"></div>

                                        <div class="w-100 col-md-12" style="margin-bottom: 10px;">
                                            <div style="width:50%;float:left;text-transform: uppercase;"><b>Run TIme: </b>{{ resultData.run_time }}</div>
                                            <div style="width:50%;float:left;text-align: right;text-transform: uppercase;"><b>Generated By:</b> {{ attributes.generator_name }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered" style="width:100%;margin:0 !important;">
                                        <tbody>

                                            <tr>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>FILE NO.</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>BUYER</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>BANK</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>CODE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>INVOICE VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>RIM VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>NET FOB VALUE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>INCENTIVE (%)</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>INCENTIVE AMOUNT</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>BANK SUB. DATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>WORK IN PROCESS</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>CERTIFICATE RECEIVE DATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>CERTIFICATE AMOUNT</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>FUND CREDIT DATE</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>AUDIT FIRM</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>JOB STATUS</b></td>
                                                <td class="bg-primary sticky-head" style="text-align:center;white-space: nowrap;"><b>FIRST SHIPPED DATE</b></td>
                                            </tr>
                                            <template v-if="Object.values(resultData.incentives).length > 0">
                                                <template v-for="(file,i) in resultData.incentives">
                                                    <tr v-for="(incentive,j) in Object.values(file.applied_incentives)" :key="i+'_'+j">
                                                        <td :rowspan="file.rowspan" v-if="j === 0" style="vertical-align: top !important;text-align:center;white-space: nowrap;">{{ file.file_no }}</td>
                                                        <td :rowspan="file.rowspan" v-if="j === 0" style="vertical-align: top !important;text-align:center;white-space: nowrap;">{{ file.buyer }}</td>
                                                        <td :rowspan="file.rowspan" v-if="j === 0" style="vertical-align: top !important;text-align:center;white-space: nowrap;">{{ file.bank }}</td>
                                                        <td style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ incentive.code }}</td>
                                                        <td style="vertical-align: top !important;text-align:center;white-space: nowrap;text-align: right;">${{ incentive.total_invoice_value }}</td>
                                                        <td style="vertical-align: top !important;white-space: nowrap;text-align: right;">${{ incentive.total_rim_value }}</td>
                                                        <td style="vertical-align: top !important;text-align:center;white-space: nowrap;text-align: right;">${{ incentive.total_net_fob_value }}</td>
                                                        <td style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ incentive.incentive_type }}</td>
                                                        <td style="vertical-align: top !important;white-space: nowrap;text-align: right;">${{ incentive.total_incentive_value }}</td>
                                                        <td style="vertical-align: top !important;white-space: nowrap;text-align: center;">{{ incentive.bs_dt }}</td>
                                                        <td :rowspan="file.rowspan" style="vertical-align: top !important;" v-if="j === 0" >
                                                            <ul style="list-style:none;margin:0;display:flex;flex-direction:column;">
                                                                <li style="text-align:center;"><span style="float:left;">1%:</span>{{ file.incentive_one_under_process }}</li>
                                                                <li style="text-align:center;"><span style="float:left;">4%:</span>{{ file.incentive_four_under_process }}</li>
                                                            </ul>
                                                        </td>
                                                        <td style="vertical-align: top !important;white-space: nowrap;text-align: center;">{{ incentive.cr_dt }}</td>
                                                        <td style="vertical-align: top !important;text-align:center;white-space: nowrap;text-transform: uppercase;text-align: right;">BDT {{ incentive.rcv_amount_bdt ? incentive.rcv_amount_bdt : '0.00' }}</td>
                                                        <td style="vertical-align: top !important;text-align:center;white-space: nowrap;text-align:center;">{{ incentive.fc_dt }}</td>
                                                        <td style="vertical-align: top !important;white-space: nowrap;">{{ incentive.afn }}</td>
                                                        <td style="vertical-align: top !important;text-align:center;white-space: nowrap;text-align:center;">{{ incentive.status }}</td>
                                                        <td style="vertical-align: top !important;white-space: nowrap;text-align:center;">{{ incentive.first_shipped_dt }}</td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td colspan="4" style="text-align:center;"><b>TOTAL</b></td>
                                                    <td style="text-align: right;"><b>${{ resultData.total_invoice_value }}</b></td>
                                                    <td style="text-align: right;"><b>${{ resultData.total_rim_value }}</b></td>
                                                    <td style="text-align: right;"><b>${{ resultData.total_net_fob_value }}</b></td>
                                                    <td></td>
                                                    <td style="text-align: right;"><b>${{ resultData.total_incentive_value }}</b></td>
                                                    <td colspan="3"></td>
                                                    <td style="text-align: right;"><b>BDT {{ resultData.total_rcv_amount_bdt }}</b></td>
                                                    <td colspan="4"></td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <td colspan="14" style="border:1px solid black;">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Cash Incentive Monitoring Report -->

             <!-- Start :: Proceeds Realization Certificate Report -->
             <div v-else-if="fields.report_type === 'proceeds_realization_certificate'">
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
                                <div class="headline">
                                    <div class="row" style="padding-top: 30px;">
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-warning hidden-print"
                                                @click="printPRCReport()"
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
                                        </div>
                                        <div class="col-sm-6" style="width: 50%; float: left;text-align:center;">

                                        </div>
                                        <div
                                            class="col-sm-3"
                                            style="width: 25%; float: left"
                                        >
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll">
                                    <table class="table table-bordered table-hover table-head bfr-table" border="1" cellpadding="5">
                                        <tbody>
                                            <tr v-if="resultData.length === 0">
                                                <td :colspan="10">
                                                    <p class="text-center">
                                                        No Data Found!
                                                    </p>
                                                </td>
                                            </tr>
                                            <template v-else>
                                                <tr><td :colspan="10" style="text-align:center;"><b>EXPORT PROCEEDS REALISATION CERTIFICATE AGAINST DIRECT EXPORTS {{getData.file[0]}}</b></td>

                                                </tr>
                                                <tr>
                                                    <td style="text-align:center;"><b>SL</b></td>
                                                    <td style="text-align:center;"><b>ELCNO</b></td>
                                                    <td style="text-align:center;"><b>EXPNO</b></td>
                                                    <td style="text-align:center;"><b>EXPDT</b></td>
                                                    <td style="text-align:center;"><b>INVNO</b></td>
                                                    <td style="text-align:center;"><b>INVDT</b></td>
                                                    <td style="text-align:center;"><b>VALUE</b></td>
                                                    <td style="text-align:center;"><b>RAM</b></td>
                                                    <td style="text-align:center;"><b>RDT</b></td>
                                                    <td style="text-align:center;"><b>BILLNO</b></td>
                                                </tr>
                                                <template v-for="(data, k) in resultData">
                                                    <tr :key="k">
                                                        <td style="text-align:center;">{{k+1}}</td>
                                                        <td style="text-align:center;">{{data.elc_no }}</td>
                                                        <td style="text-align:center;">{{data.exp_no }}</td>
                                                        <td style="text-align:center;">{{data.exp_date }}</td>
                                                        <td style="text-align:center;">{{data.invoice_no }}</td>
                                                        <td style="text-align:center;">{{data.invoice_date }}</td>
                                                        <td style="text-align:center;">{{data.invoice_value }}</td>
                                                        <td style="text-align:center;">{{data.rim_value }}</td>
                                                        <td style="text-align:center;">{{data.rdt }}</td>
                                                        <td style="text-align:center;">{{data.bank_bill_no }}</td>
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
            <!-- End :: Proceeds Realization Certificate Report -->

            <!-- Start :: GSP -->
            <div v-else-if="fields.report_type === 'GSP'">
                <gsp-report :data="getData.data" :fields="fields"></gsp-report>
            </div>
            <!-- End :: GSP -->

            <!-- Start :: Certificate Of Origin Report -->
            <div v-else-if="fields.report_type === 'certificate_of_origin'">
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
                    <div class="col-sm-12">
                        <div class="panel">
                            <div class="panel-body" id="report-section">
                                <div class="headline">
                                    <div class="row">
                                        <div class="col-sm-3" style="width: 25%; float: left;">
                                            <button type="button" class="btn btn-sm btn-warning hidden-print" @click="printCo()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px;">
                                                <i class="las la-print"></i>
                                            </button>
                                        </div>
                                        <div class="col-sm-6" style="width: 50%; float: left;">
                                            <h4
                                                style="
                                                    margin: 15px 10px 30px 10px;

                                                    font-weight: bold;
                                                    text-align: center;
                                                    text-transform: capitalize;
                                                "
                                            >
                                                {{ reportName }} Report
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="report-section-fixed" v-on:scroll="onScroll" id="printArea">
                                    <div v-if="resultData.b_id == 47" class="row" style="height: 370px !important; max-height: 370px !important;">
                                        <div class="col">
                                            <div class="row">
                                                <div class="col-3"></div>
                                                <div class="col-9">
                                                    <h6 class="text-center">
                                                        {{resultData.garment_description}}
                                                    </h6>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"></div>
                                                <div class="col-10">
                                                    <table v-if="resultData.size_group_status == 1" class="table table-borderless" style="width: 100%;">
                                                        <tbody>
                                                            <tr v-for="po in resultData.po_info">
                                                                <td></td>
                                                                <td>
                                                                    {{ po.carton_qty }} CTNS
                                                                </td>

                                                                <td>
                                                                    <table class="table table-borderless" style="width: 100%;">
                                                                        <tbody>
                                                                            <tr v-for="size in po.size_group">
                                                                                <td>{{size.group_name}}</td>
                                                                                <td>{{size.size}}</td>
                                                                                <td>{{size.size_value}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td></td>
                                                                                <td>{{po.po_qty}}</td>
                                                                                <td>US${{po.po_value}}</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table v-else class="table table-borderless" style="width: 100%;">
                                                        <tbody>
                                                            <tr v-for="po in resultData.po_info">
                                                                <td></td>
                                                                <td>
                                                                    {{ po.carton_qty }} CTNS
                                                                </td>

                                                                <td>
                                                                    ORDER NO: {{ po.po_no }}
                                                                </td>
                                                                <td>
                                                                    {{ po.po_qty }} PCS
                                                                </td>
                                                                <td>
                                                                    US$ {{ po.po_value }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 20px !important;">
                                                <div class="col-6">
                                                    <h6 class="text-left text-uppercase">1. EPORTER'S NAME AND ADDRESS:</h6>
                                                    <h6 class="text-left text-uppercase">{{resultData.hr_unit_name}}</h6>
                                                    <h6 class="text-left text-uppercase" v-html="resultData.hr_unit_address"></h6>
                                                </div>
                                                <div class="col-6">
                                                    <h6 class="text-left text-uppercase">2. CONSIGNEE:</h6>
                                                    <h6 class="text-left text-uppercase" v-html="resultData.notify_party"></h6>
                                                </div>
                                            </div>
                                            <br />
                                            <br />
                                            <div class="row">
                                                <div class="col-6">
                                                    <table class="table table-borderless" style="width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td>TO</td>
                                                                <td>
                                                                    :{{ resultData.dc_code }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    ORDER NO
                                                                </td>
                                                                <td>
                                                                    :{{ resultData.po_no }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>SIZE</td>
                                                                <td>:</td>
                                                            </tr>
                                                            <tr>
                                                                <td>COLOUR</td>
                                                                <td>:</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    NO OF PCS IN CRTN
                                                                </td>
                                                                <td>:</td>
                                                            </tr>
                                                            <tr>
                                                                <td>CRTN NO</td>
                                                                <td>:</td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    CRTN MSRMNT
                                                                </td>
                                                                <td>:</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <div class="col-6">
                                                    <table class="table table-borderless" style="width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td>INVOICE NO:</td>
                                                                <td>
                                                                    {{ resultData.invoice_no }}
                                                                </td>
                                                                <td>DT:</td>
                                                                <td>
                                                                    {{ resultData.invoice_date | moment("DD-MM-YYYY") }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    CONTRACT NO:
                                                                </td>
                                                                <td>
                                                                    {{ resultData.lc_contract_no }}
                                                                </td>
                                                                <td>DT:</td>
                                                                <td>
                                                                    {{ resultData.contract_issue_date | moment("DD-MM-YYYY") }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td v-if="resultData.ship_mode_id == 1">HAWB NO:</td>
                                                                <td v-if="resultData.ship_mode_id == 2">B/L NO:</td>
                                                                <td>
                                                                    {{ resultData.bl_no }}
                                                                </td>
                                                                <td>DT:</td>
                                                                <td>
                                                                    {{ resultData.bl_date | moment("DD-MM-YYYY") }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else-if="resultData.b_id == 49" class="row" style="height: 370px !important; max-height: 370px !important;">
                                        <div class="col">
                                            <div class="row">
                                                <div class="col-2"></div>
                                                <div class="col-10">
                                                    <table class="table table-borderless" style="width: 100%;">
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-right"></td>
                                                                <td>
                                                                    {{ this .total_carton }} CTNS
                                                                </td>
                                                                <td></td>
                                                                <td></td>
                                                                <td>
                                                                    {{ this .total_po }} PCS
                                                                </td>
                                                                <td>
                                                                    US$ {{ parseFloat(this .total_value).toFixed(2) }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-4">
                                                    <h6 class="text-left text-uppercase"><u>SHIPPING MARK</u></h6>
                                                    <h6 class="text-left text-uppercase">G.S</h6>
                                                    <h6 class="text-left text-uppercase">ORDER NO.</h6>
                                                    <h6 class="text-left text-uppercase">STYLE NO.</h6>
                                                    <h6 class="text-left text-uppercase">{{resultData.cnt_name}}</h6>
                                                    <h6 class="text-left text-uppercase">C/NO.</h6>
                                                </div>

                                                <div class="col-8">
                                                    <h6 class="text-left text-uppercase">{{resultData.garment_description}}</h6>
                                                    <h6 class="text-left text-uppercase">PO NO.:{{resultData.po_no}}</h6>
                                                    <h6 class="text-left text-uppercase">STYLE NO.:{{resultData.style_no}}</h6>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col">
                                                    <h6 class="text-left text-uppercase"><u>SHIPPER</u></h6>
                                                    <h6 class="text-left text-uppercase">{{resultData.hr_unit_name}}</h6>
                                                    <h6 class="text-left text-uppercase" v-html="resultData.hr_unit_address"></h6>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <h6 class="text-left text-uppercase"><u>INVOICE ORDERS</u></h6>
                                                    <h6 class="text-left text-uppercase" v-html="resultData.address"></h6>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-6"></div>

                                                <div class="col-6">
                                                    <table class="table table-borderless" style="width: 100%; margin-top: -40px;">
                                                        <tbody>
                                                            <tr>
                                                                <td>INVOICE NO:</td>
                                                                <td>
                                                                    {{ resultData.invoice_no }}
                                                                </td>
                                                                <td>DT:</td>
                                                                <td>
                                                                    {{ resultData.invoice_date | moment("DD-MM-YYYY") }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    CONTRACT NO:
                                                                </td>
                                                                <td>
                                                                    {{ resultData.lc_contract_no }}
                                                                </td>
                                                                <td>DT:</td>
                                                                <td>
                                                                    {{ resultData.contract_issue_date | moment("DD-MM-YYYY") }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>EXP NO:</td>
                                                                <td>
                                                                    {{ resultData.exp_no }}
                                                                </td>
                                                                <td>DT:</td>
                                                                <td>
                                                                    {{ resultData.exp_date | moment("DD-MM-YYYY") }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td v-if="resultData.ship_mode_id == 1">HAWB NO:</td>
                                                                <td v-if="resultData.ship_mode_id == 2">BL NO:</td>
                                                                <td>
                                                                    {{ resultData.bl_no}}
                                                                </td>
                                                                <td>DT:</td>
                                                                <td>
                                                                    {{ resultData.bl_date | moment("DD-MM-YYYY") }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else-if="resultData.b_id == 68" class="row" style="height: 370px !important; max-height: 370px !important;">
                                        <div class="col">
                                            <div class="row">
                                                <div class="col-3"></div>
                                                <div class="col-9">
                                                    <div class="col-9">
                                                        <h6 class="text-center">
                                                            {{resultData.garment_description}}
                                                        </h6>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"></div>
                                                <div class="col-10">
                                                    <table
                                                        class="table table-borderless"
                                                        style="width: 100%;"
                                                        v-if="
                                                                        resultData.cnt_id !=
                                                                        142
                                                                    "
                                                    >
                                                        <thead>
                                                            <tr>
                                                                <th></th>
                                                                <th></th>
                                                                <th>
                                                                    MATERIAL
                                                                </th>
                                                                <th>PO NO</th>
                                                                <th>QTY</th>
                                                                <th>Value</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="po in resultData.po_info">
                                                                <td></td>
                                                                <td>
                                                                    {{ po.carton_qty }} CTNS
                                                                </td>
                                                                <td>
                                                                    {{ po.material }}
                                                                </td>
                                                                <td>
                                                                    {{ po.po_no }}
                                                                </td>
                                                                <td>
                                                                    {{ po.po_qty }} PCS
                                                                </td>
                                                                <td>
                                                                    US$ {{ po.po_value }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="text-right">
                                                                    TOTAL:
                                                                </td>
                                                                <td>
                                                                    {{ this .total_carton }} CTNS
                                                                </td>
                                                                <td></td>
                                                                <td></td>
                                                                <td>
                                                                    {{ this .total_po }} PCS
                                                                </td>
                                                                <td>
                                                                    US$ {{ parseFloat(this .total_value).toFixed(2) }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <table class="table table-borderless" style="width: 100%;" v-else>
                                                        <tbody>
                                                            <tr>
                                                                <td class="text-right"></td>
                                                                <td>
                                                                    {{ this .total_carton }} CTNS
                                                                </td>
                                                                <td></td>
                                                                <td></td>
                                                                <td style="text-align:right;">
                                                                    {{ this .total_po }} PCS
                                                                </td>
                                                                <td style="text-align:right;width:150px;">
                                                                    US$ {{ parseFloat(this .total_value).toFixed(2) }}
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 20px !important;">
                                                <div class="col-3"></div>
                                                <div class="col-9">
                                                    <h6 class="text-center">
                                                        COUNTRY OF ORIGIN: BANGLADESH
                                                    </h6>
                                                </div>
                                            </div>
                                            <div class="row" style="margin-top: 10px !important;">
                                                <div class="col-6">
                                                    <h6 class="">
                                                        SHIPPING MARK:
                                                    </h6>
                                                    <h6 class="text-uppercase">
                                                        {{ resultData.cnt_name }}
                                                    </h6>
                                                    <h6 class="">C/NO:</h6>
                                                    <h6 class="">
                                                        MADE IN BANGLADESH
                                                    </h6>
                                                </div>
                                                <div class="col-6">
                                                    <div class="row">
                                                        <div class="col">
                                                            <h6 class="">
                                                                CONSIGNEE:
                                                            </h6>

                                                            <h6 class="text-left text-uppercase" v-html="resultData.notify_party"></h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-3"></div>
                                                <div class="col-9">
                                                    <table class="table table-borderless" style="width: 100%;">
                                                        <tr>
                                                            <td>INVOICE NO:</td>
                                                            <td>
                                                                {{ resultData.invoice_no }}
                                                            </td>
                                                            <td>DT:</td>
                                                            <td>
                                                                {{ resultData.invoice_date | moment("DD-MM-YYYY") }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                CONTRACT NO:
                                                            </td>
                                                            <td>
                                                                {{ resultData.lc_contract_no }}
                                                            </td>
                                                            <td>DT:</td>
                                                            <td>
                                                                {{ resultData.contract_issue_date | moment("DD-MM-YYYY") }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td v-if="resultData.ship_mode_id == 1">HAWB NO:</td>
                                                            <td v-if="resultData.ship_mode_id == 2">B/L NO:</td>
                                                            <td>
                                                                {{ resultData.bl_no }}
                                                            </td>
                                                            <td>DT:</td>
                                                            <td>
                                                                {{ resultData.bl_date | moment("DD-MM-YYYY") }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row port-info">
                                        <div class="col">
                                            <p class="text-uppercase" style="margin-left: 300px !important; margin-top: -3px !important;">
                                                {{ resultData.cnt_name }}
                                            </p>
                                            <p class="text-uppercase" style="margin-left: 110px !important; margin-top:11px !important;">
                                                <span style="margin-top: 10px !important;">
                                                    {{resultData.port_of_loading}} , BANGLADESH
                                                </span>

                                                <span v-if="resultData.ship_mode_id == 2" style="margin-left: 150px !important;  color: #000 !important; margin-top: 5px !important;">
                                                    {{ resultData.feeder_vessel }} {{ resultData.feeder_voyage_no }}
                                                </span>
                                                <span v-if="resultData.ship_mode_id == 1" style="margin-left: 200px !important; color: #000 !important; margin-top: 5px !important;">BY AIR </span>
                                            </p>
                                            <p style="margin-left: 180px !important;margin-top: 8px !important;">
                                                {{ resultData.vessel_sail | moment("DD-MM-YYYY") }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End :: Certificate Of Origin Report -->

            <!-- Start :: Manufacturer's Report -->
            <div v-else-if="fields.report_type === 'manufacturers_decleration'">
                <manufacturer-report
                    :data="getData.data"
                    :fields="fields"
                ></manufacturer-report>
            </div>
            <!-- End :: Manufacturer's Report -->

            <!-- Start :: DAD Transaction Report -->
            <div v-else-if="fields.report_type === 'dad_transaction'">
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
                    <div class="col-sm-12">
                        <div class="panel">
                            <div class="panel-body" id="printDad">
                                <div class="headline">
                                    <div
                                        class="col-md-12"
                                        style="padding: 0px; width: 100%"
                                    >
                                        <table
                                            class="table table-borderless"
                                            style="
                                                width: 100%;
                                                margin-bottom: 0;
                                            "
                                        >
                                            <thead>
                                                <tr>
                                                    <td width="25%">
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-warning hidden-print"
                                                            @click="
                                                                printDadReport()
                                                            "
                                                            data-toggle="tooltip"
                                                            data-placement="top"
                                                            title=""
                                                            data-original-title="Print Report"
                                                            style="
                                                                font-size: 14px;
                                                            "
                                                        >
                                                            <i
                                                                class="las la-print"
                                                            ></i>
                                                        </button>
                                                        <a
                                                            :href="urldata"
                                                            target="_blank"
                                                            class="btn btn-sm btn-success hidden-print"
                                                            data-toggle="tooltip"
                                                            data-placement="top"
                                                            title=""
                                                            data-original-title="Excel Download"
                                                            style="
                                                                font-size: 14px;
                                                            "
                                                        >
                                                            <i
                                                                class="fa fa-file-excel-o"
                                                            ></i>
                                                        </a>
                                                    </td>

                                                    <td
                                                        width="50%"
                                                        style="
                                                            text-align: center;
                                                        "
                                                    >
                                                        <h4
                                                            class="report-title"
                                                            style="
                                                                margin: 0;

                                                                font-weight: bold;
                                                                text-align: center;
                                                                text-transform: uppercase;
                                                            "
                                                        >
                                                            {{ reportName }}
                                                        </h4>
                                                        <p
                                                            v-if="
                                                                resultData.unit
                                                            "
                                                            class="font10pt"
                                                            style="
                                                                margin: 0;
                                                                font-weight: bold;
                                                            "
                                                        >
                                                            {{
                                                                resultData.unit
                                                            }}
                                                        </p>
                                                        <p
                                                            v-if="
                                                                resultData.bank
                                                            "
                                                            class="font10pt"
                                                            style="margin: 0"
                                                        >
                                                            {{
                                                                resultData.bank
                                                            }}
                                                        </p>
                                                        <p
                                                            v-if="
                                                                resultData.date
                                                            "
                                                            class="font10pt"
                                                            style="
                                                                margin: 0;
                                                                margin-bottom: 5px !important;
                                                            "
                                                        >
                                                            <span
                                                                style="
                                                                    font-weight: bold;
                                                                "
                                                                >Date:
                                                            </span>
                                                            {{
                                                                resultData.date
                                                            }}
                                                        </p>
                                                        <p
                                                            class="font10pt"
                                                            style="
                                                                margin: 5px auto
                                                                    0 auto;
                                                                border-top: double
                                                                    black;
                                                                color: black;
                                                                width: 200px;
                                                                font-style: italic;
                                                            "
                                                        >
                                                            (Amount in US
                                                            Dollars)
                                                        </p>
                                                    </td>

                                                    <td width="25%"></td>
                                                </tr>
                                                <tr>
                                                    <td
                                                        colspan="2"
                                                        style="text-align: left"
                                                    >
                                                        <p
                                                            class="font10pt"
                                                            style="margin: 0"
                                                        >
                                                            Run Time:
                                                            {{
                                                                resultData.run_time
                                                            }}
                                                        </p>
                                                    </td>
                                                    <td
                                                        id="count-page"
                                                        style="
                                                            text-align: right;
                                                        "
                                                    ></td>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                                <div v-on:scroll="onScroll">
                                    <table
                                        class="table table-borderless"
                                        style="width: 100%"
                                    >
                                        <thead>
                                            <tr>
                                                <td
                                                    class="text-center"
                                                    style="
                                                        padding: 2px;
                                                        text-align: center;
                                                        border: 1px solid black;
                                                    "
                                                >
                                                    <b>Date</b>
                                                </td>
                                                <td
                                                    class="text-center"
                                                    style="
                                                        padding: 2px;
                                                        text-align: center;
                                                        border: 1px solid black;
                                                    "
                                                >
                                                    <b
                                                        >Transaction
                                                        Particulars</b
                                                    >
                                                </td>
                                                <td
                                                    class="text-center"
                                                    style="
                                                        padding: 2px;
                                                        text-align: center;
                                                        border: 1px solid black;
                                                    "
                                                >
                                                    <b>Deposit</b>
                                                </td>
                                                <!-- <th  style="width:15px;padding:2px;" ></th> -->
                                                <td
                                                    class="text-center"
                                                    style="
                                                        padding: 2px;
                                                        text-align: center;
                                                        border: 1px solid black;
                                                    "
                                                >
                                                    <b>Withdraw</b>
                                                </td>
                                                <!-- <th style="width:15px;padding:2px;"></th> -->
                                                <td
                                                    class="text-center"
                                                    style="
                                                        padding: 2px;
                                                        text-align: center;
                                                        border: 1px solid black;
                                                    "
                                                >
                                                    <b>Balance</b>
                                                </td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template
                                                v-if="
                                                    Object.keys(
                                                        resultData.transactions
                                                    ).length > 0
                                                "
                                            >
                                                <template
                                                    v-for="(
                                                        transaction, date
                                                    ) in resultData.transactions"
                                                >
                                                    <tr
                                                        v-for="(
                                                            item, key
                                                        ) in transaction.items"
                                                        :key="date + '_' + key"
                                                    >
                                                        <td
                                                            :rowspan="
                                                                transaction
                                                                    .items
                                                                    .length
                                                            "
                                                            v-if="
                                                                parseInt(
                                                                    key
                                                                ) === 0
                                                            "
                                                            style="
                                                                vertical-align: top !important;
                                                                text-align: center;
                                                            "
                                                        >
                                                            {{ date }}
                                                        </td>
                                                        <td>
                                                            {{
                                                                item.particular
                                                            }}
                                                        </td>
                                                        <td
                                                            style="
                                                                text-align: right;
                                                            "
                                                        >
                                                            {{
                                                                parseFloat(
                                                                    item.amount
                                                                ) > 0
                                                                    ? parseFloat(
                                                                          item.amount
                                                                      ).toFixed(
                                                                          2
                                                                      )
                                                                    : ""
                                                            }}
                                                        </td>
                                                        <!-- <td style="width:15px;"></td> -->
                                                        <td
                                                            style="
                                                                text-align: right;
                                                            "
                                                        >
                                                            {{
                                                                parseFloat(
                                                                    item.amount
                                                                ) < 0
                                                                    ? parseFloat(
                                                                          Math.abs(
                                                                              item.amount
                                                                          )
                                                                      ).toFixed(
                                                                          2
                                                                      )
                                                                    : ""
                                                            }}
                                                        </td>
                                                        <!-- <td style="width:15px;"></td> -->
                                                        <td
                                                            style="
                                                                text-align: right;
                                                            "
                                                            :rowspan="
                                                                transaction
                                                                    .items
                                                                    .length
                                                            "
                                                            v-if="
                                                                parseInt(
                                                                    key
                                                                ) === 0
                                                            "
                                                        ></td>
                                                    </tr>
                                                    <tr
                                                        :key="date + '_balance'"
                                                    >
                                                        <!-- <td colspan="6"></td> -->
                                                        <td
                                                            style="
                                                                text-align: right;
                                                            "
                                                            colspan="5"
                                                        >
                                                            <b>{{
                                                                parseFloat(
                                                                    transaction.balance
                                                                ).toFixed(2)
                                                            }}</b>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td
                                                        style="
                                                            text-align: center;
                                                            border: 1px solid
                                                                black;
                                                            border-right: 1px
                                                                solid white;
                                                        "
                                                    >
                                                        <b>Total</b>
                                                    </td>
                                                    <td
                                                        style="border:1px solid black;border-left 1px solid white;"
                                                    ></td>
                                                    <td
                                                        style="
                                                            text-align: right;
                                                            border: 1px solid
                                                                black;
                                                        "
                                                    >
                                                        <b>{{
                                                            parseFloat(
                                                                resultData.total_deposit
                                                            ).toFixed(2)
                                                        }}</b>
                                                    </td>
                                                    <!-- <td style="width:15px;"></td> -->
                                                    <td
                                                        style="
                                                            text-align: right;
                                                            border: 1px solid
                                                                black;
                                                        "
                                                    >
                                                        <b>{{
                                                            parseFloat(
                                                                Math.abs(
                                                                    resultData.total_withdrawl
                                                                )
                                                            ).toFixed(2)
                                                        }}</b>
                                                    </td>
                                                    <!-- <td style="width:15px;"></td> -->
                                                    <td
                                                        style="
                                                            text-align: right;
                                                            border: 1px solid
                                                                black;
                                                        "
                                                    >
                                                        <b>{{
                                                            parseFloat(
                                                                resultData.current_balance
                                                            ).toFixed(2)
                                                        }}</b>
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                    <td
                                                        colspan="7"
                                                        class="text-danger text-center"
                                                    >
                                                        No Data Available
                                                    </td>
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
            <!-- End :: DAD Transaction Report -->

            <!-- Start :: DAD Transaction Report -->
            <div v-else-if="fields.report_type === 'fcy_transaction'">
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
                    <div class="col-sm-12">
                        <div class="panel">
                            <div class="panel-body" id="printFcyReport">
                                <div class="headline">
                                    <div
                                        class="col-md-12"
                                        style="padding: 0px; width: 100%"
                                    >
                                        <table
                                            class="table table-borderless"
                                            style="
                                                width: 100%;
                                                margin-bottom: 0;
                                            "
                                        >
                                            <thead>
                                                <tr>
                                                    <td width="25%">
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-warning hidden-print"
                                                            @click="
                                                                printFcyReport()
                                                            "
                                                            data-toggle="tooltip"
                                                            data-placement="top"
                                                            title=""
                                                            data-original-title="Print Report"
                                                            style="
                                                                font-size: 14px;
                                                            "
                                                        >
                                                            <i
                                                                class="las la-print"
                                                            ></i>
                                                        </button>
                                                        <!-- <a
                                                            :href="urldata"
                                                            target="_blank"
                                                            class="btn btn-sm btn-info hidden-print"
                                                            data-toggle="tooltip"
                                                            data-placement="top"
                                                            title=""
                                                            data-original-title="Excel Download"
                                                            style="
                                                                font-size: 14px;
                                                            "
                                                        >
                                                            <i
                                                                class="fa fa-file-excel-o"
                                                            ></i>
                                                        </a> -->
                                                    </td>

                                                    <td
                                                        width="50%"
                                                        style="
                                                            text-align: center;
                                                        "
                                                    >
                                                        <h4
                                                            class="report-title"
                                                            style="
                                                                margin: 0;

                                                                font-weight: bold;
                                                                text-align: center;
                                                                text-transform: uppercase;
                                                            "
                                                        >
                                                            {{ reportName }}
                                                        </h4>
                                                        <p
                                                            v-if="
                                                                resultData.unit
                                                            "
                                                            class="font10pt"
                                                            style="
                                                                margin: 0;
                                                                font-weight: bold;
                                                            "
                                                        >
                                                            {{
                                                                resultData.unit
                                                            }}
                                                        </p>
                                                        <p
                                                            v-if="
                                                                resultData.bank
                                                            "
                                                            class="font10pt"
                                                            style="margin: 0"
                                                        >
                                                            {{
                                                                resultData.bank
                                                            }}
                                                        </p>
                                                        <p
                                                            v-if="
                                                                resultData.date
                                                            "
                                                            class="font10pt"
                                                            style="
                                                                margin: 0;
                                                                margin-bottom: 5px !important;
                                                            "
                                                        >
                                                            <span
                                                                style="
                                                                    font-weight: bold;
                                                                "
                                                                >Date:
                                                            </span>
                                                            {{
                                                                resultData.date
                                                            }}
                                                        </p>
                                                        <p
                                                            class="font10pt"
                                                            style="
                                                                margin: 5px auto
                                                                    0 auto;
                                                                border-top: double
                                                                    black;
                                                                color: black;
                                                                width: 200px;
                                                                font-style: italic;
                                                            "
                                                        >
                                                            (Amount in US
                                                            Dollars)
                                                        </p>
                                                    </td>

                                                    <td width="25%"></td>
                                                </tr>
                                                <tr>
                                                    <td
                                                        colspan="2"
                                                        style="text-align: left"
                                                    >
                                                        <p
                                                            class="font10pt"
                                                            style="margin: 0"
                                                        >
                                                            Run Time:
                                                            {{
                                                                resultData.run_time
                                                            }}
                                                        </p>
                                                    </td>
                                                    <td
                                                        id="count-page"
                                                        style="
                                                            text-align: right;
                                                        "
                                                    ></td>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                                <div v-on:scroll="onScroll">
                                    <table
                                        class="table table-borderless"
                                        style="width: 100%"
                                    >
                                        <thead>
                                            <tr>
                                                <td
                                                    class="text-center"
                                                    style="
                                                        padding: 2px;
                                                        text-align: center;
                                                        border: 1px solid black;
                                                    "
                                                >
                                                    <b>Date</b>
                                                </td>
                                                <td
                                                    class="text-center"
                                                    style="
                                                        padding: 2px;
                                                        text-align: center;
                                                        border: 1px solid black;
                                                    "
                                                >
                                                    <b
                                                        >Transaction
                                                        Particulars</b
                                                    >
                                                </td>
                                                <td
                                                    class="text-center"
                                                    style="
                                                        padding: 2px;
                                                        text-align: center;
                                                        border: 1px solid black;
                                                    "
                                                >
                                                    <b>Amount</b>
                                                </td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="Object.keys(resultData.transactions).length > 0">
                                                <template v-for="(transaction, date) in resultData.transactions">
                                                    <tr v-for="(item, key) in transaction.items" :key="date + '_' + key">
                                                        <td :rowspan="transaction.items.length" v-if="parseInt(key) === 0"
                                                            style="vertical-align: top !important;text-align: center;">
                                                            {{ date }}
                                                        </td>
                                                        <td>{{item.particular}}</td>
                                                        <td style=" text-align: right;">
                                                            {{parseFloat(item.amount) > 0 ? parseFloat(item.amount).toFixed(2) : "" }}
                                                        </td>
                                                    </tr>
                                                    <tr :key="date + '_balance'" >
                                                        <td style="text-align: right;" colspan="3">
                                                            <b>{{
                                                                parseFloat(
                                                                    transaction.balance
                                                                ).toFixed(2)
                                                            }}</b>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr>
                                                    <td style="text-align: center;border: 1px solid black;border-right: 1px solid white;">
                                                        <b>Total</b>
                                                    </td>
                                                    <td style="border: 1px solid black;"></td>
                                                    <td style="text-align: right;border: 1px solid black;">
                                                        <b>{{ parseFloat(resultData.total_amount).toFixed(2)}}</b>
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                    <td
                                                        colspan="3"
                                                        class="text-danger text-center"
                                                    >
                                                        No Data Available
                                                    </td>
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
            <!-- End :: DAD Transaction Report -->

            <!-- Start :: B255E -->
            <div v-else-if="fields.report_type === 'B255E'">
                <B255E-report
                    :data="getData.data"
                    :fields="fields"
                ></B255E-report>
            </div>
            <!-- End :: B255E -->
             <!-- Start :: canada_customs_invoice -->
             <div v-else-if="fields.report_type === 'canada_customs_invoice'">
                <Canada_customs_invoice_report
                    :data="getData.data"
                    :fields="fields"
                ></Canada_customs_invoice_report>
            </div>
            <!-- End :: canada_customs_invoice -->
            <!-- Start :: ldc Report -->
            <div v-else-if="fields.report_type === 'ldc'">
                <LDCReport
                    :data="getData.data"
                    :fields="fields"
                ></LDCReport>
            </div>
            <!-- End :: ldc Report -->

            <div v-else-if="fields.report_type === 'import_vat_report'">
                <ImportVatReport
                    :data="getData.data"
                    :excelDownloadLink="getData.url_data"
                    :fields="fields"
                ></ImportVatReport>
            </div>

            <div v-else-if="fields.report_type === 'export_vat_report'">
                <ExportVatReport
                    :data="getData.data"
                    :excelDownloadLink="getData.url_data"
                    :fields="fields"
                ></ExportVatReport>
            </div>

            <!-- Start :: btb certificate Report -->
            <div v-else-if="fields.report_type === 'btb_certificate'">
                <BtbReport
                    :data="getData.data"
                    :fields="fields"
                ></BtbReport>
            </div>
            <!-- Start :: Main UD Forwarding Report -->
            <div v-else-if="fields.report_type === 'main_ud_forwarding'">
                <mainUdForwardingReport
                    :data="getData.data"
                    :fields="fields"
                ></mainUdForwardingReport>
            </div>
            <!-- Start :: UD Amendment Certificate -->
            <div v-else-if="fields.report_type === 'ud_amendment_certificate'">
                <UdAmendmentCertificate
                    :data="getData.data"
                    :fields="fields"
                ></UdAmendmentCertificate>
            </div>
            <div v-else-if="fields.report_type === 'lcaf'">
                <LcafReport :data="getData.data" :fields="fields"></LcafReport>
            </div>
            <div v-else-if="fields.report_type === 'lc'">
                <LcReport :data="getData.data" :fields="fields"></LcReport>
            </div>
            <!-- End :: btb certificate Report -->

            <!-- Start :: Shipping Guarantee Submission Report -->
            <div v-else-if="fields.report_type === 'Shipping_Guarantee_Submission'">
                <ShippingGuaranteeSubmissionReport
                    :data="getData.data"
                    :fields="fields"
                ></ShippingGuaranteeSubmissionReport>
            </div>
            <!-- End :: Shipping Guarantee Submission Report -->
            <div v-else-if="fields.report_type === 'consignment_import_monitoring'">
                <template v-if="fields.monitoring_type === 'buyer_wise_report'">
                    <BuyerWiseImportMonitoring
                        :data="getData.data"
                        :fields_columns="fields.columns"
                        :fields="fields"
                        :urldata="urldata"
                        :availcolumn="availcolumn"
                        :monitoring_type="fields.monitoring_type"
                    ></BuyerWiseImportMonitoring>
                </template>
                <template v-else-if="fields.monitoring_type === 'air_wise_report'">
                    <ConsignmentMonitoringReportAir
                        :data="getData.data"
                        :fields_columns="fields.columns"
                        :fields="fields"
                        :availcolumn="availcolumn"
                        :urldata="urldata"
                        :monitoring_type="fields.monitoring_type"
                    >
                    </ConsignmentMonitoringReportAir>
                </template>
                <template v-else>
                    <ShipModeWiseImportMonitoring
                        :data="getData.data"
                        :fields_columns="fields.columns"
                        :fields="fields"
                        :availcolumn="availcolumn"
                        :urldata="urldata"
                        :monitoring_type="fields.monitoring_type"
                    >
                    </ShipModeWiseImportMonitoring>
                </template>
                <template v-if="withFoc">
                    <FocOfImportMonitoring
                        :data="getData.foc_data"
                        :fields_columns="fields.columns"
                        :fields="fields"
                        :availcolumn="focColumn"
                        :urldata="urldata"
                        :monitoring_type="fields.monitoring_type"
                        :isBuyerWise="isBuyerWise"
                    >
                    </FocOfImportMonitoring>
                </template>

            </div>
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
                                            <template v-if="fields.report_type === 'export_outstanding'">
                                                <div style="width:30%;float:left;text-transform: uppercase;"><b>Run TIme: </b>{{  getDateTime() }}</div>
                                                <div style="width:40%;float:left;text-transform: uppercase;"><b>Total Outstanding Value: </b>{{  getData.total_invoice_value }}</div>
                                                <div style="width:30%;float:left;text-align: right;text-transform: uppercase;"><b>Generated By:</b> {{ attributes.generator_name }}</div>
                                            </template>
                                            <template v-else-if="fields.report_type === 'export_epp_charge'">
                                                <div style="width:20%;float:left;text-transform: uppercase;"><b>Run TIme: </b>{{  getDateTime() }}</div>
                                                <div style="width:20%;float:left;text-transform: uppercase;text-align:center;"><b>Total Value: </b>{{  getData.total_invoice_value }}</div>
                                                <div style="width:20%;float:left;text-transform: uppercase;text-align:center;"><b>Total RAM: </b>{{  getData.total_ram_value }}</div>
                                                <div style="width:20%;float:left;text-transform: uppercase;text-align:right;"><b>Total EPP Charge: </b>{{  getData.total_epp_value }}</div>
                                                <div style="width:20%;float:left;text-transform: uppercase;text-align:right;"><b>Total FCC Charge: </b>{{  getData.total_fcc_value }}</div>
                                            </template>
                                            <template v-else-if="fields.report_type === 'po_wise_ex_fty' || fields.report_type === 'po_wise_ex_bd'">
                                                <div style="width:20%;float:left;text-transform: uppercase;"><b>Run TIme: </b>{{  getDateTime() }}</div>
                                                <div style="width:20%;float:left;text-transform: uppercase;text-align:center;"><b>Total Ship Value: </b>{{  getData.total_ship_value }}</div>
                                                <div style="width:20%;float:left;text-transform: uppercase;text-align:center;" v-if="parseFloat(getData.current_month_value) > 0"><b>Current Month Ship Value: </b>{{  getData.current_month_value }}</div>
                                                <div style="width:20%;float:left;text-transform: uppercase;text-align:center;" v-if="parseFloat(getData.current_month_value) > 0"><b>Ohters Month Ship Value: </b>{{  getData.others_month_value }}</div>
                                                <div style="width:20%;float:left;text-transform: uppercase;text-align:right;"><b>Generated By:</b>{{  attributes.generator_name }}</div>
                                            </template>
                                            <template v-else>
                                                <div style="width:50%;float:left;text-transform: uppercase;"><b>Run TIme: </b>{{  getDateTime() }}</div>
                                                <div style="width:50%;float:left;text-align: right;text-transform: uppercase;"><b>Generated By:</b> {{ attributes.generator_name }}</div>
                                            </template>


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
                                                <span :style="(['export_history','export_outstanding']).includes(fields.report_type) ? 'text-transform:uppercase;' : 'text-transform:capitalize;'" v-html="columnName(col)"></span>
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
        <BuyerBFSummaryReport v-if="buyerBFSummaryReport" :order_data="bf_buyer_data" :start_date="start_date" :end_date="end_date" @hideModal="buyerBFSummaryReport = false" />
        <BFDetailsReport v-if="bfDetailsReport" :order_data="bf_buyer_data" :start_date="start_date" :end_date="end_date" @hideModal="bfDetailsReport = false" />
        <ExportMonitoringDetailsReport v-if="exportMonitoringReport" :report_data="export_monitoring_data"  @hideModal="exportMonitoringReport = false" />
        <ExportElcDetailsReport v-if="exportElcDetailsReport" :report_data="export_elc_data"  @hideModal="exportElcDetailsReport = false" />
        <ExportPRCDetailsReport v-if="exportPRCDetailsReport" :report_data="export_prc_data"  @hideModal="exportPRCDetailsReport = false" />
    </div>

</template>
<script>
import moment from "moment";
import GspReport from "./GspReport";
import ManufacturerReport from "./ManufacturerReport";
import B255EReport from "./B255EReport";
import Canada_customs_invoice_report from "./Canada_customs_invoice_report";
import LDCReport from "./LdcReport";
import BtbReport from "./BtbReport";
import mainUdForwardingReport from "./mainUdForwardingReport";
import UdAmendmentCertificate from "./udAmendmentCertificate";
import ShippingGuaranteeSubmissionReport from "./ShippingGuaranteeSubmissionReport";
import LcafReport from "./LcafReport";
import LcReport from "./LcReport";
import BFOrderReport from "./BFOrderReport";
import BuyerBFSummaryReport from "./BuyerBFSummaryReport";
import ShipModeWiseImportMonitoring from "./ShipModeWiseImportMonitoring.vue";
import BuyerWiseImportMonitoring from "./BuyerWiseImportMonitoring.vue";
import BFDetailsReport from "./BFDetailsReport.vue";
import ExportMonitoringDetailsReport from "./ExportMonitoringDetailsReport.vue";
import FocOfImportMonitoring from "./FocOfImportMonitoring.vue";
import ConsignmentMonitoringReportAir from "./ConsignmentMonitoringReportAir.vue";
import ExportElcDetailsReport from "./ExportElcDetailsReport.vue";
import ExportPRCDetailsReport from "./ExportPRCDetailsReport.vue";
import ImportPaymentMonitoring from "./ImportPaymentMonitoring.vue";
import ImportExportPerformance from "./ImportExportPerformance.vue";
import ExportApparelPaymentMonitoring from "./ExportApparelPaymentMonitoring.vue";
import ImportBankChargeMonitoring from "./ImportBankChargeMonitoring.vue";
import ImportVatReport from "./ImportVatReport.vue";
import ExportVatReport from "./ExportVatReport.vue";
import ExportHubMonitoring from "./ExportHubMonitoring.vue";
import ApparelExportHistory from "./ApparelExportHistory.vue";
import ImportAcceptanceMonitoring from "./ImportAcceptanceMonitoring.vue";
// import { xhrReq } from "../../../http";

export default {
    name: "filterReport",
    components: {
        BuyerWiseImportMonitoring,
        ShipModeWiseImportMonitoring,
        FocOfImportMonitoring,
        ConsignmentMonitoringReportAir,
        GspReport,
        ManufacturerReport,
        B255EReport,
        Canada_customs_invoice_report,
        LDCReport,
        BtbReport,
        mainUdForwardingReport,
        UdAmendmentCertificate,
        LcafReport,
        LcReport,
        ShippingGuaranteeSubmissionReport,
        BFOrderReport,
        BuyerBFSummaryReport,
        BFDetailsReport,
        ExportMonitoringDetailsReport,
        ExportElcDetailsReport,
        ExportPRCDetailsReport,ImportPaymentMonitoring,ImportExportPerformance,
        ExportApparelPaymentMonitoring,ImportBankChargeMonitoring,
        ImportVatReport,
        ExportVatReport,
        ExportHubMonitoring,
        ApparelExportHistory,
        ImportAcceptanceMonitoring
    },
    data() {
        return {
            base_url: window.location.origin,
            loader: true,
            bfloader: false,
            availableColumnSection: false,
            buyerBFSummaryReport: false,
            bfDetailsReport: false,
            exportMonitoringReport:false,
            exportElcDetailsReport:false,
            exportPRCDetailsReport:false,
            export_monitoring_data:{},
            export_elc_data:{},
            export_prc_data:{},
            resultData: [],
            focData: [],
            getData: [],
            numeric_columns:['ship_qty','ship_value','po_qty','po_value','excess_short','excess_short_value','actual_fob',
            'discount_fob','pkg','qty','gross_weight','net_weight','cbm','value','ram','epp_charge','insurance_charge',
            'fc_amount','cd_amount','fcy_amount','fcc_charge','ex_rate','lc_value','consignment_value','acceptance_value','paid_amount','actual_value'],
            center_columns:['file_no','buyer','invoice_no','ex_fty','bl_date','production_unit','bank','invoice_date',
            'exp_date','shipping_mode','ex_factory_date','vessel_sail','staffing_date','eta_bd','etd_bd','examine_date',
            'assessment_date','bl_date','etd_hub','eta_dest','cus_noting','vessel_berth','ship_bill_date','fcr_date',
            'courier_date','doc_sub_to_buyer','payment_sub_date','bl_surrender_date','bank_sub_date','rdt','payment_due_date','unit','item',
            'supplier_payment_term','applicant_payment_term_at_bank','tenor','fabric_qty','payment_date','currency','status','type'],
            sort: {
                field: "",
                format: "text",
                desc: false,
            },
            bfOrderReport:false,
            searchValue: "",
            total_carton: "",
            total_po: "",
            total_value: "",
            dataCount: 0,
            dataLimit: 100,
            clientHeight: 0,
            urldata: "",
            staticReports: [
                "import_bill_due_summary",
                "export_bill_receive_summary",
                "bank_advise_monitoring",
                "fund_position_summary",
                "certificate_of_origin",
                "chiles_certificate_of_origin",
                "dad_transaction",
                "import_history",
                "import_delivery_not_done",
                "fcy_transaction",
                "GSP",
                "B255E",
                "canada_customs_invoice",
                "manufacturers_decleration",
                "ldc",
                "btb_certificate",
                'lcaf',
                'lc',
                "Shipping_Guarantee_Submission",
                "budgeting_and_forcasting",
                "consignment_import_monitoring",
                "proceeds_realization_certificate",
                "export_monitoring","file_wise_export_monitoring",
                "file_wise_import_monitoring",
                "cash_incentive_monitoring",
                "file_wise_sales_contract_monitoring",
                "sales_contract_monitoring",
                'export_prc',
                'export_elc_monitoring',
                'erp_oracle_export_monitoring',
                'import_payment_monitoring',
                'import_export_performance',
                'export_apparel_payment_monitoring',
                'import_bank_charge_monitoring',
                'import_vat_report',
                'export_vat_report',
                'export_hub_monitoring',
                'export_apparel_history',
                'import_acceptance_monitoring'
            ],
            previous_balance: 0,
            current_balance: 0,
            deposit_balance: 0,
            withdrawl_balance: 0,
            count: 0,
            bf_order:[],
            start_date:"",
            end_date:"",
            bf_from_date:"",
            bf_buyer_data:[],
            withFoc: true,
            isBuyerWise: false,
        };
    },
    props: ["attributes", "fields", "availcolumn", "focColumn"],

    computed: {
        columnSequence() {
            $(".app-loader").hide();
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        slide1image() {
            var base_url = window.location.origin;
            return base_url + "/assets/images/certificate-origin.jpg";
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
    },

    methods: {
        paymentValue(import_data)
        {
            const import_id = import_data.id;
            const import_values = parseFloat(import_data.value) || 0;
            const accp_commission = parseFloat(import_data.acceptance_comm) || 0;
            const accp_value = parseFloat(import_data.accp_value) || 0;
            const amend_value = parseFloat(this.resultData.amend_data[import_id]?.amend_value) || 0;
            const lc_charge = parseFloat(this.resultData.amend_data[import_id]?.lc_charge) || 0;
            const ins_charge = parseFloat(this.resultData.insurance_data[this.resultData.amend_data[import_id]?.amend_id]?.insurance_charge) || 0;

            let lc_value = 0, ins_value = 0, comm_value = 0;

            if (amend_value > 0) {
                lc_value = (import_values / amend_value) * lc_charge;
                ins_value = (import_values / amend_value) * ins_charge;
            }

            if (accp_value > 0) {
                comm_value = (import_values / accp_value) * accp_commission;
            }

            // Final result with safe fallback
            const total = [lc_value, ins_value, comm_value]
                .map(val => isNaN(val) ? 0 : val)
                .reduce((sum, val) => sum + val, 0)
                .toFixed(2);

            return total;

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
            axios.get("/commercial/reports/builder/data", {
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
                            self.focData = response.data.foc_data;
                            self.isBuyerWise = response.data.input.monitoring_type == 'buyer_wise_report'
                            // console.log(response.data.foc_data);
                            this.loader = false;
                            self.loader = false;
                            self.dataCount = self.dataLimit;

                            var query = $.param(self.fields);
                            self.urldata =
                                "/commercial/reports/builder/data?" +
                                query +
                                "&global_search=" +
                                encodeURIComponent(this.searchValue) +
                                "&export=excel";

                            if (
                                self.staticReports.includes(
                                    self.getData.input.report_type
                                )
                            ) {
                                //Check report name exist
                                $(".app-loader").hide();
                            }
                            if (
                                self.getData.input.report_type ===
                                "certificate_of_origin"
                            ) {
                                // console.log(self.resultData);
                                self.calculateTotalCartons(self.resultData);
                            }
                            if (
                                self.getData.input.report_type ===
                                "dad_transaction"
                            ) {
                                this.previous_balance = parseFloat(
                                    self.resultData.previous_balance
                                ).toFixed(2);
                            }
                        }, 1000);
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
            // axios
            //     .get("/commercial/reports/builder/data", {
            //         params: self.fields,
            //     })
            //     .then((response) => {
            //         self.resultData = [];
            //         if (response.data.type === "success") {
            //             setTimeout(function () {
            //                 self.availableColumnChagne();
            //                 self.getData = response.data;
            //              //  console.log(Object.values(response.data));
            //                 self.resultData = response.data.data;
            //                 self.focData = response.data.foc_data;
            //                 // console.log(response.data.foc_data);
            //                 self.loader = false;
            //                 self.dataCount = self.dataLimit;

            //                 var query = $.param(self.fields);
            //                 self.urldata =
            //                     "/commercial/reports/builder/data?" +
            //                     query +
            //                     "&global_search=" +
            //                     encodeURIComponent(this.searchValue) +
            //                     "&export=excel";

            //                 if (
            //                     self.staticReports.includes(
            //                         self.getData.input.report_type
            //                     )
            //                 ) {
            //                     //Check report name exist
            //                     $(".app-loader").hide();
            //                 }
            //                 if (
            //                     self.getData.input.report_type ===
            //                     "certificate_of_origin"
            //                 ) {
            //                     console.log(self.resultData);
            //                     self.calculateTotalCartons(self.resultData);
            //                 }
            //                 if (
            //                     self.getData.input.report_type ===
            //                     "dad_transaction"
            //                 ) {
            //                     this.previous_balance = parseFloat(
            //                         self.resultData.previous_balance
            //                     ).toFixed(2);
            //                 }
            //             }, 1000);
            //         } else {
            //             $.notify(response.data.message, response.data.type);
            //         }
            //     })
            //     .catch((error) => {
            //         console.log(error);
            //     });
        },
        availableColumnChagne() {
            $(".app-loader").show();
            let self = this;
            var query = $.param(self.fields);
            self.urldata =
                "/commercial/reports/builder/data?" +
                query +
                "&global_search=" +
                encodeURIComponent(this.searchValue) +
                "&export=excel";
        },
        availableFocColumnChagne() {
            $(".app-loader").show();
            let self = this;
            var query = $.param(self.fields);
            self.urldata =
                "/commercial/reports/builder/data?" +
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
            // if (this.fields.report_type === "style_details") {
            //     if (["year", "smv"].includes(field)) {
            //         this.sort.format = "digit";
            //     } else {
            //         this.sort.format = "text";
            //     }
            // }
            // if (this.fields.report_type === "production_status") {
            //     if (
            //         [
            //             "year",
            //             "po_no",
            //             "ex_factory_date",
            //             "po_quantity",
            //             "total_cutting",
            //             "total_sewing",
            //             "total_wash_send",
            //             "total_wash_receive",
            //             "total_finishing",
            //             "total_packing",
            //             "total_ship",
            //         ].includes(field)
            //     ) {
            //         this.sort.format = "digit";
            //     } else {
            //         this.sort.format = "text";
            //     }
            // }
            // if (this.fields.report_type === "order_details") {
            //     if (
            //         [
            //             "year",
            //             "order_qty",
            //             "pcd_date",
            //             "ex_factory_date",
            //             "smv",
            //             "cm",
            //             "wash_cm",
            //             "total_fob",
            //             "sah",
            //         ].includes(field)
            //     ) {
            //         this.sort.format = "digit";
            //     } else {
            //         this.sort.format = "text";
            //     }
            // }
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

        printFunction() {
            let printWindow = window.open("", "PRINT", "height=600,width=800");

            printWindow.document.write(
                "<html><head><title>" + document.title + "</title>"
            );
            printWindow.document.write("</head><body >");
            //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
            // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
            printWindow.document.write(
                document.getElementById("printarea").innerHTML
            );
            printWindow.document.write("</body></html>");

            printWindow.document.close(); // IE >= 10
            printWindow.focus(); //  IE >= 10*/

            printWindow.print();
            printWindow.close();

            return true;
        },
        printCustomReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/custom-report.css",
                ],
            });

            print.render(document.getElementById("printarea"));
        },
        printImportMonitoringReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/import-monitoring.css",
                ],
            });

            print.render(document.getElementById("printImportMonitoringArea"));
        },
        excelImportMonitoringReport() {
            var myBlob =  new Blob( [$("#printImportMonitoringArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "Bank-Advise-Stage-Details-Report.xls";
            a.click();
            //adding some delay in removing the dynamically created link solved the problem in FireFox
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        import_history_excel() {
            var myBlob =  new Blob( [$("#printImportHistoryArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "Import-History.xls";
            a.click();
            //adding some delay in removing the dynamically created link solved the problem in FireFox
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        import_delivery_not_done_excel() {
            var myBlob =  new Blob( [$("#printImportDeliveryNotDoneArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "Import-Delivery-Not-Done.xls";
            a.click();
            //adding some delay in removing the dynamically created link solved the problem in FireFox
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        printMonitoringReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/export-monitoring.css",
                ],
            });

            print.render(document.getElementById("printExportMonitoringArea"));
        },
        excelMonitoringReport() {
            var myBlob =  new Blob( [$("#printExportMonitoringArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "export.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },
        printCo() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/certificate-of-origin.css",
                ],
            });

            print.render(document.getElementById("printArea"));

            // window.print(document.getElementById("printArea"));
        },
        printchCoO() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/chile_certificate-of-origin.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },
        printPRCReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/custom-prc-report.css",
                ],
            });

            print.render(document.getElementById("printarea"));
        },
        excelDownload() {
            var url =
                "data:application/vnd.ms-excel," +
                encodeURIComponent($("#printarea").html());
            location.href = url;
            return false;
        },

        downloadERPOracleExcel()
        {
            var myBlob =  new Blob( [$("#printExportMonitoringArea").html()] , {type:'application/vnd.ms-excel'});
            var url = window.URL.createObjectURL(myBlob);
            var a = document.createElement("a");
            document.body.appendChild(a);
            a.href = url;
            a.download = "erp-oracle-exportmonitoring-report.xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },

        calculateTotalCartons(data) {
            let sum_carton_value = 0;
            let sum_pcs_value = 0;
            let sum_price_value = 0;
            if (typeof data.po_info !== "undefined") {
                Object.values(data.po_info).forEach((item) => {
                    sum_carton_value += item.carton_qty
                        ? parseInt(item.carton_qty)
                        : 0;
                });
                Object.values(data.po_info).forEach((item) => {
                    sum_pcs_value += item.po_qty ? parseInt(item.po_qty) : 0;
                });
                Object.values(data.po_info).forEach((item) => {
                    sum_price_value += item.po_value
                        ? parseFloat(item.po_value)
                        : 0;
                });
            }

            this.total_carton = sum_carton_value;
            this.total_po = sum_pcs_value;
            this.total_value = sum_price_value;

            // console.log(data);
        },

        printDadReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dad-report.css",
                ],
            });

            print.render(document.getElementById("printDad"));
        },
        printFcyReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dad-report.css",
                ],
            });

            print.render(document.getElementById("printFcyReport"));
        },
        printDynamicReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/print/commercial/dynamic-report.css",
                ],
            });

            print.render(document.getElementById("report-section"));
        },

        printGSP() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url +
                        "/assets/css/print/commercial/gsp-print-report.css",
                ],
            });

            print.render(document.getElementById("printArea"));
        },

        report_preview(start_date,end_date,from_date) {
            this.start_date=start_date;
            this.end_date=end_date;
            this.bf_from_date=from_date;
            this.bfOrderReport = false;
            this.bfloader = true;
            axios
            .get("budget-and-costing-order-report", {params:{
                start_date:start_date,
                end_date: end_date,
                from_date: from_date,
                excel: "",
            }})
            .then((response) => {
                this.bf_orders = [];
                this.bf_buyer_data = [];
                if (response.data.type === "success") {
                    this.bf_orders = response.data;
                    this.bf_buyer_data = response.data.buyer_wise_summary;
                    this.bfOrderReport = true;
                    this.bfloader = false;

                } else {
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            });
        },
        showExportMonitoringDetails(stage,invoice_type,buyer_id = '')
        {
            this.exportMonitoringReport = false;
            axios.get("export-monitoring-details-report", {params:{
                stage:stage,
                invoice_type:invoice_type,
                buyer_id: buyer_id,
                excel: "",
            }})
            .then((response) => {
                this.export_monitoring_data = [];
                if (response.data.status === "success") {
                    this.export_monitoring_data = response.data;
                    this.exportMonitoringReport = true;
                } else {
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            });
        },
        showElcDetailsReport(buyer,file_no,elc)
        {
            this.exportElcDetailsReport = false;
            axios.get("export-elc-details-report", {params:{
                elc_id: elc.id,
                buyer:buyer,
                file_no:file_no,
                elc_no:elc.elc_no,
                elc_date:elc.elc_date,
                excel: "",
            }})
            .then((response) => {
                this.export_elc_data = {};
                this.export_elc_data = response.data;
                this.exportElcDetailsReport = true;
            })
            .catch((error) => {
                console.log(error);
            });
        },
        showPRCDetailsReport(data,result_data)
        {
            this.export_prc_data = {
                unit:result_data.unit,
                buyers:result_data.buyers,
                banks:result_data.banks,
                amount_type:result_data.amount_type,
                date_type:result_data.date_type,
                data:data
            };
            this.exportPRCDetailsReport = true;
        },
        getDateTime() {
            var now     = new Date();
            var year    = now.getFullYear();
            var month   = now.getMonth();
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
        currentDateTime() {
            const date = new Date();

            const day = String(date.getDate()).padStart(2, '0');
            const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            const month = monthNames[date.getMonth()];
            const year = date.getFullYear();

            let hours = date.getHours();
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const seconds = String(date.getSeconds()).padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12; // the hour '0' should be '12'
            const strHours = String(hours).padStart(2, '0');

            return `${day}-${month}-${year} ${strHours}:${minutes}:${seconds} ${ampm}`;
        }
    },
    mounted() {
        this.loader = true;
        this.reportPreview();
    },
};
</script>
<style scoped>
/* table,
th,
tr,
td {
    border: 1px solid black;
} */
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
.custom-table td{
    white-space:nowrap;
}
.hover-bg:hover{
    background: rgb(255,255,0,0.5);
    cursor: pointer;
}
</style>

<template>
    <div class="container-fluid p-0 report-section">
        <div class="col-md-12 p-0">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group has-float-label select-search-group has-required">
                                <label for="unit"> Unit </label>
                                <div class="custom-input-div">
                                    <template v-for="(unit,i) in units">
                                        <input type="radio" :id="`unit_${i}`" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                            v-model="fields.unit_id" :value="unit.hr_unit_id"  @change="fields.sub_unit_id = null" :key="`unit_${i}`">
                                        {{ unit.hr_unit_short_name }}
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <input type="month" v-model="month" id="month" @change="getFromDate" class="form-control">
                                <label for="month">Month</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                <input type="checkbox" class="custom-control-input" id="show_ledger" v-model="fields.show_ledger" />
                                <label class="custom-control-label" for="show_ledger" style="padding-left: 15px;font-weight: bold;"> Show With Ledger Details</label>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group has-float-label">
                                <label for="month">Currency</label>
                                <div class="custom-input-div">
                                    <input type="radio" id="usd" v-model="fields.currency" value="USD">
                                    USD
                                    <input type="radio" id="bdt" v-model="fields.currency" value="BDT"  style="margin-left: 3px;">
                                    BDT
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 text-right">
                            <div class="form-group">
                                <button type="button" class="btn btn-md btn-primary mr-3" @click="getData"
                                    title="Search"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-md btn-danger" @click="refreshTable"
                                    title="Reset"><i class="fa fa-undo"></i></button>
                            </div>
                        </div>
                        <div class="col-md-12 p-0" id="report-section-container" style="min-height: 450px;">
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
                                <div class="col-md-12" v-if="Object.keys(report_data).length !== 0">
                                    <div class="panel">
                                        <div class="panel-body " id="report-section">
                                            <div class="headline pl-40">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="width: 28%;text-align: left;">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-warning mr-2 hidden-print"
                                                                    @click="printReport"><i
                                                                        class="fa fa-print"></i></button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success mr-2 hidden-print"
                                                                    @click="excelDownload"><i
                                                                        class="fa fa-file-excel-o"></i></button>
                                                                <a :href="`/accounting/profit-loss-report-data?${url()}&pdf=download`" target="_blank"
                                                                    class="btn btn-sm btn-danger mr-2 hidden-print"><i
                                                                        class="fa fa-file-pdf-o"></i></a>
                                                            </td>
                                                            <td colspan="7"
                                                                style="text-align: center;padding: 0;width: 50%;">
                                                                <template v-if="report_data.unit_id">
                                                                    <h4 class="unit_name"
                                                                        style="font-weight:bold;margin: 0;"
                                                                        v-if="report_data.unit_id === '-1'">All Unit</h4>

                                                                    <h4 class="unit_name" style="font-weight:bold;margin: 0;" v-else>
                                                                        <template v-if="report_data.unit_id === '-2'">
                                                                            <template v-if="report_data.sub_unit_id">
                                                                                {{ report_data.sub_unit_id === '8' ? 'CUTTING EDGE INDUSTRIES LTD. (WASHING PLANT UNIT-1)' : 'CUTTING EDGE INDUSTRIES LTD. (WASHING PLANT UNIT-2)'}}
                                                                            </template>
                                                                            <template v-else>{{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}</template>
                                                                        </template>
                                                                        <template v-else>{{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}</template>
                                                                    </h4>
                                                                </template>

                                                            </td>
                                                            <td style="width: 22%;">
                                                                <template v-if="report_data.unit_id === '-2'">
                                                                    <div class="hidden-print d-flex justify-content-end">
                                                                        <label v-for="option in options" :key="option.id" class="checkbox-container mr-3">
                                                                        <input
                                                                            type="checkbox"
                                                                            :value="option.id"
                                                                            :checked="fields.sub_unit_id === option.id"
                                                                            @change="selectOption(option.id)"
                                                                        />
                                                                        {{ option.name }}
                                                                        </label>
                                                                    </div>
                                                                </template>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h5 class="report_name"
                                                                    style="font-weight:bold;margin: 0;">Actual Profit And Loss Details Report
                                                                </h5>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td></td>
                                                            <td colspan="7" style="text-align: center;padding: 0;">
                                                                <h6 class="date_range"
                                                                    style="font-weight:bold;margin: 0 0 5px 0;">Month:
                                                                    {{ report_data.month }}  (Figure In {{ report_data.currency }})</h6>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="3" style="padding: 0;text-align: left;"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;">Generated At: {{ report_data.generated_at }}</h6></td>

                                                            <td colspan="6" style="padding: 0;text-align: right;"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">Generated By: {{ report_data.generated_by }}</h6></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0 pl-40">
                                                <table class="table table-bordered table-hover table-sm custom-table" border="1"
                                                    style="width:100%;">
                                                    <thead>
                                                        <tr class="sticky-head">
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;"
                                                                colspan="2">Account Description</th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-right: none;" :style="i !== 0 ? 'border-left: none;' : ''"
                                                                v-for="(month,i) in report_data.months" :key="i">
                                                                {{month.month_year}}
                                                            </th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-left: none;">Total
                                                            </th>
                                                        </tr>
                                                        <tr v-if="exchange_rate_view && report_data.currency === 'USD'">
                                                            <td style="white-space: nowrap;font-weight: bold;"
                                                            colspan="2">Exchange Rate</td>
                                                            <td
                                                                style="text-align: right;white-space: nowrap;border-right: none;font-weight: bold;" :style="i !== 0 ? 'border-left: none;' : ''"
                                                                v-for="(month,i) in report_data.months" :key="i">
                                                                {{numberFormat(month.rate)}}
                                                            </td>
                                                            <td style="border-left: none;font-weight: bold;"></td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template
                                                            v-for="(ledger,i) in Object.values(report_data.shipment_ledger_data.ledgers)">
                                                            <tr :key="i+'_r'" v-if="parseFloat(ledger.total_amount) > 0">
                                                                <td style="border-right: none;border-bottom: none;cursor: pointer;" class="text-primary" @click="showLedger(ledger)" :style="i !== 0 ? 'border-top: none;' : ''">{{ ledger.code }}</td>
                                                                <td style="border-bottom: none;border-left: none;cursor: pointer;" class="text-primary" @click="showLedger(ledger)" :style="i !== 0 ? 'border-top: none;' : ''">{{ ledger.name }}</td>
                                                                <td style="text-align: right;white-space: nowrap;border-right: none;border-bottom: none;border-top: none;"
                                                                    v-for="(month,j) in report_data.months" :key="j" :style="j !== 0 ? 'border-left: none;' : ''">
                                                                    {{ numberFormat(ledger['months'][month.month_year]) }}</td>
                                                                <td style="text-align: right;white-space: nowrap;border-bottom: none;border-top: none;border-left: none;">
                                                                    {{ numberFormat(ledger.total_amount) }}</td>
                                                            </tr>
                                                        </template>

                                                        <tr>
                                                            <td colspan="2" style="border-top: none"><b>Total Revenue</b></td>
                                                            <td style="text-align: right;white-space: nowrap;font-weight: bold;border-right: none;"
                                                                v-for="(month,i) in report_data.months" :key="i" :style="i !== 0 ? 'border-left: none;' : ''">
                                                                {{ numberFormat(report_data.shipment_ledger_data['months'][month.month_year]) }}
                                                            </td>
                                                            <td
                                                                style="text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                                                                {{ numberFormat(report_data.shipment_ledger_data.total_amount) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="report_data.months.length+3"
                                                                style="border-left: 1px solid white;border-right: 1px solid white;height: 10px;">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="cursor: pointer;" @click="showLedger({id:1120,code:'5010108',name:'Discount/Penalty'})"><b>Discount/Penalty (5010108)</b></td>
                                                            <td style="text-align: right;white-space: nowrap;font-weight: bold;border-right: none;"
                                                                v-for="(month,i) in report_data.months" :key="i" :style="i !== 0 ? 'border-left: none;' : ''">
                                                                {{ numberFormat(report_data.discount_transaction[month.month_year]?.amount ?? 0) }}
                                                            </td>
                                                            <td
                                                                style="text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                                                                {{ numberFormat(report_data.discount_transaction_total_amount) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="report_data.months.length+3"
                                                                style="border-left: 1px solid white;border-right: 1px solid white;height: 10px;">
                                                            </td>
                                                        </tr>
                                                        <template
                                                            v-for="(ledger,i) in Object.values(report_data.cost_ledger_data.ledgers)">
                                                            <tr :key="i+'_c'" v-if="parseFloat(ledger.total_amount) > 0">
                                                                <td style="border-right: none;border-bottom: none;cursor: pointer;" class="text-primary" @click="showLedger(ledger)" :style="i !== 0 ? 'border-top: none;' : ''">{{ ledger.code }}</td>
                                                                <td style="border-bottom: none;border-left: none;cursor: pointer;" class="text-primary" @click="showLedger(ledger)" :style="i !== 0 ? 'border-top: none;' : ''">{{ ledger.name }}</td>
                                                                <td style="text-align: right;white-space: nowrap;border-right: none;border-bottom: none;border-top: none;"
                                                                    v-for="(month,j) in report_data.months" :key="j" :style="j !== 0 ? 'border-left: none;' : ''">
                                                                    {{ numberFormat(ledger['months'][month.month_year]) }}</td>
                                                                <td style="text-align: right;white-space: nowrap;border-bottom: none;border-top: none;border-left: none;">
                                                                    {{ numberFormat(ledger.total_amount) }}</td>
                                                            </tr>
                                                        </template>

                                                        <tr>
                                                            <td colspan="2" style="border-top: none"><b>Cost Of Sales</b></td>
                                                            <td style="text-align: right;white-space: nowrap;font-weight: bold;border-right: none;"
                                                                v-for="(month,i) in report_data.months" :key="i" :style="i !== 0 ? 'border-left: none;' : ''">
                                                                {{ numberFormat(report_data.cost_ledger_data['months'][month.month_year]) }}
                                                            </td>
                                                            <td
                                                                style="text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                                                                {{ numberFormat(report_data.cost_ledger_data.total_amount) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="report_data.months.length+3"
                                                                style="border-left: 1px solid white;border-right: 1px solid white;height: 10px;">
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td colspan="2" style="background: #d2f4ff;"><b>Total Earning</b></td>
                                                            <td style="background: #d2f4ff;text-align: right;white-space: nowrap;font-weight: bold;border-right: none;"
                                                                v-for="(month,i) in report_data.months" :key="i" :style="i !== 0 ? 'border-left: none;' : ''">
                                                                {{ numberFormat(report_data.earning_data[month.month_year]) }}</td>
                                                            <td
                                                                style="background: #d2f4ff;text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                                                                {{ numberFormat(Object.values(report_data.earning_data).reduce((total,earning) => parseFloat(total)+parseFloat(earning||0),0)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="background: #fff7c7;"><b>Total
                                                                    Expense</b></td>
                                                            <td style="background: #fff7c7;text-align: right;white-space: nowrap;font-weight: bold;border-right: none;"
                                                                v-for="(month,i) in report_data.months" :key="i" :style="i !== 0 ? 'border-left: none;' : ''">
                                                                {{ numberFormat(report_data.expense_data[month.month_year]) }}</td>
                                                            <td
                                                                style="background: #fff7c7;text-align: right;white-space: nowrap;font-weight: bold;border-left: none;">
                                                                {{ numberFormat(Object.values(report_data.expense_data).reduce((total,expense) => parseFloat(total)+parseFloat(expense||0),0)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="report_data.months.length+3"
                                                                style="border-left: 1px solid white;border-right: 1px solid white;height: 10px;">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="background: #daffda;border-bottom: none;"><b>Profit/Loss</b></td>
                                                            <td style="background: #daffda;text-align: right;white-space: nowrap;font-weight: bold;border-bottom: none;border-right: none;"
                                                                v-for="(month,i) in report_data.months" :key="i"
                                                                :style="{color: parseFloat(report_data.profit_loss_data[month.month_year]) < 0 ? 'red' : '',borderLeft: i !== 0 ? 'none' : ''}">
                                                                {{ numberFormat(report_data.profit_loss_data[month.month_year]) }}
                                                            </td>
                                                            <td style="background: #daffda;text-align: right;white-space: nowrap;font-weight: bold;border-bottom: none;border-left: none;"
                                                                :style="parseFloat(Object.values(report_data.profit_loss_data).reduce((total,value) => parseFloat(total)+parseFloat(value||0),0)) < 0 ? 'color:red;' : ''">
                                                                {{ numberFormat(Object.values(report_data.profit_loss_data).reduce((total,value) => parseFloat(total)+parseFloat(value||0),0)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" style="background: #daffda;border-top: none;"><b>Profit/Loss Margin</b></td>
                                                            <td style="background: #daffda;text-align: right;white-space: nowrap;font-weight: bold;border-right: none;border-top: none;"
                                                                v-for="(month,i) in report_data.months" :key="i"
                                                                :style="{color:parseFloat(report_data.profit_loss_data[month.month_year]) < 0 ? 'red' : '',borderLeft: i !== 0 ? 'none' : ''}">
                                                                {{ parseFloat(report_data.profit_loss_data[month.month_year]) > 0 && parseFloat(report_data.shipment_ledger_data['months'][month.month_year]) > 0 ?
                                                                Math.round((parseFloat(report_data.profit_loss_data[month.month_year])/parseFloat(report_data.shipment_ledger_data['months'][month.month_year])) * 100) : 0 }}%
                                                            </td>
                                                            <td style="background: #daffda;text-align: right;white-space: nowrap;font-weight: bold;border-top: none;border-left: none;"
                                                                :style="parseFloat(Object.values(report_data.profit_loss_data).reduce((total,value) => parseFloat(total)+parseFloat(value||0),0)) < 0 ? 'color:red;' : ''">
                                                                {{ Object.values(report_data.profit_loss_data).reduce((total,value) => parseFloat(total)+parseFloat(value||0),0) > 0 && report_data.shipment_ledger_data.total_amount > 0 ?
                                                                Math.round((Object.values(report_data.profit_loss_data).reduce((total,value) => parseFloat(total)+parseFloat(value||0),0) / report_data.shipment_ledger_data.total_amount) * 100): 0 }}%
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td :colspan="report_data.months.length+3"
                                                                style="border-left: 1px solid white;border-right: 1px solid white;height: 15px;">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td :colspan="report_data.months.length+3"
                                                                style="font-size:16px;background: #ffe2c2;">
                                                                <b style="font-size:16px;">Head Wise Expense</b></td>
                                                        </tr>
                                                        <template v-for="(group,i) in report_data.expense_ledger_data">
                                                            <tr v-for="(ledger,k) in group.ledgers" :key="i+'_1_'+k" v-if="group.expand">
                                                                <template v-if="['501010301','5020101','5020201'].includes(ledger.code)">
                                                                    <td style="border-right: none;border-bottom: none;" :class="parseInt(report_data.unit_id) === -1 ? 'text-primary ledger-text' : ''" @click="parseInt(report_data.unit_id) === -1 ? showLedger(ledger) : null" :style="k !== 0 ? 'border-top: none;' : ''">{{ ledger.code }}</td>
                                                                    <td style="border-bottom: none;border-left: none;" :class="parseInt(report_data.unit_id) === -1 ? 'text-primary ledger-text' : ''" @click="parseInt(report_data.unit_id) === -1 ? showLedger(ledger) : null" :style="k !== 0 ? 'border-top: none;' : ''">{{ ledger.name }}</td>
                                                                </template>
                                                                <template v-else>
                                                                    <td style="border-right: none;border-bottom: none;" :class="ledger.account_group_id ? 'text-primary ledger-text' : (parseInt(report_data.unit_id) === -1 ? 'text-primary ledger-text' : '')" @click="ledger.account_group_id ? showLedger(ledger) : (parseInt(report_data.unit_id) === -1 ? showGroup(ledger) : null)" :style="k !== 0 ? 'border-top: none;' : ''">{{ ledger.code }}</td>
                                                                    <td style="border-bottom: none;border-left: none;" :class="ledger.account_group_id ? 'text-primary ledger-text' : (parseInt(report_data.unit_id) === -1 ? 'text-primary ledger-text' : '')" @click="ledger.account_group_id ? showLedger(ledger) : (parseInt(report_data.unit_id) === -1 ? showGroup(ledger) : null)" :style="k !== 0 ? 'border-top: none;' : ''">{{ ledger.name }}</td>
                                                                </template>

                                                                <td style="text-align: right;white-space: nowrap;border-right: none;border-bottom: none;border-top: none;"
                                                                    v-for="(month,j) in report_data.months"
                                                                    :key="i+'_'+j+'_'+k" :style="k !== 0 ? 'border-left: none;' : ''">
                                                                    {{ numberFormat(ledger.months[month.month_year]) }}</td>
                                                                <td style="text-align: right;white-space: nowrap;border-bottom: none;border-top: none;border-left: none;">
                                                                    {{ numberFormat(ledger.total_expense) }}</td>
                                                            </tr>
                                                            <tr :key="i+'_2'">
                                                                <td colspan="2" style="text-transform: capitalize;" :style="group.expand ? 'border-top: none;' : ''">
                                                                    <b style="text-transform: capitalize;position: relative;">
                                                                        <i class="fa hidden-print cursor-pointer fs-18"
                                                                        :class="group.expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"
                                                                        @click="group.expand = !group.expand"></i> {{ group.name }} <span v-if="parseInt(group.id) === 29" class="text-danger">(Not Include In Total Expense)</span>
                                                                    </b>
                                                                </td>
                                                                <td style="text-align: right;white-space: nowrap;border-right: none;"
                                                                    v-for="(month,j) in report_data.months"
                                                                    :key="i+'_'+j+'_l'" :style="j !== 0 ? 'border-left: none;' : ''">
                                                                    <b>{{ numberFormat(group.months[month.month_year]) }}</b></td>
                                                                <td style="text-align: right;white-space: nowrap;border-left: none;">
                                                                    <b>{{ numberFormat(group.total_expense) }}</b></td>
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
            </div>
        </div>



        <div v-if="groupDetailsModal" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
            aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job float-left" @click="groupDetailsModal = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize float-left" id="modal-title-right">Account Group Ledger Details</h5>
                        <!-- <button class="btn btn-outline-warning btn-sm mr-2 float-right"
                            @click="printLedgerReport"><i class="fa fa-print"></i>
                        </button>
                        <button class="btn btn-outline-success btn-sm mr-2 float-right"
                            @click="excelLedgerDownload"><i class="fa fa-file-excel-o"></i>
                        </button> -->
                    </div>
                    <div class="modal-body">
                        <div class="col-md-12 p-0" id="report-section-container">
                            <div class="row" v-if="groupLoader">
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
                                <div class="col-md-12">
                                    <div class="panel">
                                        <div class="panel-body p-0" id="report-section-ledger">
                                            <div class="headline">
                                                <table class="table table-borderless table-sm" style="width:100%;">
                                                    <tbody>
                                                        <tr>
                                                            <td style="text-align: center;padding: 0;width: 100%;" colspan="9">
                                                                <h4 class="unit_name" style="font-weight:bold;margin: 0;">ACCOUNT GROUP LEDGER DETAILS</h4>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align: center;padding: 0;width: 100%;" colspan="9">
                                                                <h5 class="report_name" style="font-weight:bold;margin: 0;">ALL UNIT</h5>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align: center;padding: 0;width: 100%;" colspan="9">
                                                                <h5 class="report_name" style="font-weight:bold;margin: 0;">{{ groupData.name+' ('+groupData.code+')' }}</h5>
                                                            </td>
                                                        </tr>
                                                        <!-- <tr>
                                                            <td style="padding: 0;text-align: left;width: 33%;" colspan="3"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;">Generated At: {{ report_data.generated_at }}</h6></td>
                                                            <td style="text-align: center;padding: 0;width: 34%;" colspan="3">
                                                                <h6 class="date_range" style="font-weight:bold;margin: 0 0 5px 0;">Date: {{ report_data.start_date && report_data.end_date ? dateFormat(report_data.start_date)+' To '+dateFormat(report_data.end_date) : '' }}</h6>
                                                            </td>
                                                            <td style="padding: 0;text-align: right;width: 33%;" colspan="3"><h6 class="date_time" style="font-weight:bold;margin: 0 0 5px 0;text-transform: capitalize !important;">Generated By: {{ report_data.generated_by }}</h6></td>
                                                        </tr> -->
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="report-section-fixed pb-0">
                                                <table class="table table-bordered table-hover table-sm" border="1" style="width:100%;">
                                                    <thead>
                                                        <tr class="sticky-head bg-primary">
                                                            <th style="text-align: center;white-space: nowrap;border-right: none;">Code</th>
                                                            <th style="text-align: center;white-space: nowrap;border-left: none;">Name</th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-right: none;" :style="i !== 0 ? 'border-left: none;' : ''"
                                                                v-for="(month,i) in groupData.months" :key="i">
                                                                {{month.month_year}} ({{ groupData.currency }})
                                                            </th>
                                                            <th class="sticky-head bg-primary text-white"
                                                                style="text-align: center;white-space: nowrap;border-left: none;">Total
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <template v-if="Object.values(groupData.ledger_data).length > 0">
                                                            <template v-for="(ledger,i) in Object.values(groupData.ledger_data)">
                                                                <tr :key="i">
                                                                    <td :style="i !== 0 ? 'border-top:none;' : ''" style="border-right: none;border-bottom: none;" :class="ledger.code ? 'text-primary ledger-text' : ''" @click="ledger.account_group_id ? showLedger(ledger) : null">{{ ledger.code }}</td>
                                                                    <td :style="i !== 0 ? 'border-top:none;' : ''" style="border-bottom: none;border-left: none;" :class="ledger.code ? 'text-primary ledger-text' : ''" @click="ledger.account_group_id ? showLedger(ledger)  : null">{{ ledger.name }}</td>
                                                                    <td style="text-align: right;white-space: nowrap;border-right: none;border-bottom: none;border-top: none;"
                                                                        v-for="(month,j) in groupData.months"
                                                                        :key="i+'_'+j" :style="j !== 0 ? 'border-left: none;' : ''">
                                                                        {{ numberFormat(ledger.months[month.month_year]) }}
                                                                    </td>
                                                                    <td style="text-align: right;white-space: nowrap;border-bottom: none;border-top: none;border-left: none;">
                                                                        {{ numberFormat(ledger.total_amount) }}
                                                                    </td>
                                                                </tr>



                                                            </template>
                                                            <tr>
                                                                    <td colspan="2" style="text-transform: capitalize;">
                                                                        <b>Total</b>
                                                                    </td>
                                                                    <td style="text-align: right;white-space: nowrap;border-right: none;"
                                                                        v-for="(month,j) in groupData.months"
                                                                        :key="j+'_l'" :style="j !== 0 ? 'border-left: none;' : ''">
                                                                        <b>{{ numberFormat(groupData.month_wise_total[month.month_year]) }}</b></td>
                                                                    <td style="text-align: right;white-space: nowrap;border-left: none;">
                                                                        <b>{{ numberFormat(Object.values(groupData.month_wise_total).reduce((total,value) => parseFloat(total)+parseFloat(value||0),0)) }}</b></td>
                                                                </tr>
                                                        </template>
                                                        <template v-else>
                                                            <tr><td :colspan="groupData.months.length+3" style="text-align: center;font-weight: bold;color: red;">No Records Available</td></tr>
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
            </div>
        </div>

        <ledger-details v-if="ledgerDetailsModal" :item="ledgerData" @hideModal="ledgerDetailsModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import LedgerDetails from './LedgerDetails.vue';
export default {
  components: { LedgerDetails },
    name:'ProfitAndLossDetailsReport',
    data() {
        return {
            loader:false,
            groupLoader:false,
            ledgerDetailsModal:false,
            groupDetailsModal:false,
            report_data:{},
            fields:{
                unit_id:'',
                sub_unit_id:'',
                from_date:'',
                to_date:'',
                currency:'',
                show_ledger:false
            },
            ledgerData:{},
            groupData:{},
            month:null,
            options:[
                { id: 8, name: "CEW-1" },
                { id: 17, name: "CEW-2" }
            ]
        };
    },
    props: ['units','exchange_rate_view','report_type'],
    created() {
       this.defaultSetValue();
       
    },
    mounted() {
        this.fields.unit_id = -1;
        if(this.report_type)
       {
        this.fields.unit_id = 1;
            this.getData();
       }
    },
    watch: {
        'fields.show_ledger': function(newVal, oldVal) {
            this.report_data.expense_ledger_data.forEach(group=>{
                group.expand = newVal;
            });
        }
    },
    methods: {
        selectOption(optionId) {
            this.fields.sub_unit_id = this.fields.sub_unit_id === optionId ? null : optionId;
            this.getData();
        },
        url() {
            // return new URLSearchParams(params).toString();
            const params = new URLSearchParams();
            Object.entries(this.fields).forEach(([key, value]) => {
                if (value !== null && value !== undefined) { // Exclude null or undefined
                    params.append(key, value);
                }
            });
            return params.toString();
        },
        defaultSetValue()
        {
            this.fields.to_date = moment().subtract(1, 'months').endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.to_date).startOf('year').format('YYYY-MM-DD');
            //this.fields.from_date = moment(this.fields.to_date).subtract(5, 'months').startOf('month').format('YYYY-MM-DD');
            this.fields.currency = 'USD';
            this.month = moment().subtract(1, 'months').format('YYYY-MM');
        },
        async getData() {
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Please select unit!','error');
            }

            if(!flag)
            {
                this.loader = true;
                this.report_data = {};
                if(!this.report_type)
                {
                    $("html, body").animate(
                        {
                            scrollTop: $("#report-section-container").offset().top,
                        },
                        2000
                    );
                }
                await axios
                    .get('/accounting/profit-loss-report-data', {params:this.fields})
                    .then((res) => {
                        this.report_data = res.data;
                        this.loader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }

        },

        refreshTable() {
            this.fields = {
                unit_id: -1,
                from_date:'',
                to_date:'',
                currency: '',
                show_ledger:false
            };
            this.defaultSetValue();
            this.report_data = {};
        },
        getFromDate()
        {
            this.fields.to_date =  moment().subtract(1, 'months').format('YYYY-MM') === this.month ? moment().subtract(1, 'months').endOf('month').format('YYYY-MM-DD') : moment(this.month, 'YYYY-MM').endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.to_date).startOf('year').format('YYYY-MM-DD');
            // this.fields.from_date = moment(this.fields.to_date).subtract(5, 'months').startOf('month').format('YYYY-MM-DD');
        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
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
            a.download = (this.report_data.unit_id ? this.units.find(item => item.hr_unit_id == this.report_data.unit_id).hr_unit_short_name.replace(/\s+/g, '-') : '')+"-Profit-And-Loss-Details-Report-"+this.report_data.month+".xls";
            a.click();
            setTimeout(function() {window.URL.revokeObjectURL(url);},0);
        },

        showLedger(ledger)
        {
            this.ledgerDetailsModal = true;
            this.ledgerData = {
                coa_id:ledger.id,
                code:ledger.code,
                name:ledger.name,
                unit_id:this.report_data.unit_id,
                from_date:moment(this.fields.to_date).startOf('month').format('YYYY-MM-DD'),
                to_date:this.fields.to_date,
                currency:this.report_data.currency,
                cost_center_id:'',
                sub_cost_center_id:'',
                account_group_id:'',
            };
        },
        async showGroup(ledger)
        {
            this.groupDetailsModal = true;
            this.groupLoader = true;
            this.groupData = {
                coa_id:ledger.id,
                code:ledger.code,
                name:ledger.name,
                unit_id:this.report_data.unit_id,
                from_date:moment(this.fields.to_date).startOf('month').format('YYYY-MM-DD'),
                to_date:this.fields.to_date,
                currency:this.report_data.currency,
                months:this.report_data.months
            };
            await axios
                    .post('/accounting/profit-loss-report-data/group-ledgers', this.groupData)
                    .then((res) => {
                        this.groupData = {...this.groupData,...res.data};
                        this.groupLoader = false;
                    })
                    .catch((err) => {
                        console.log(err);
                    });


        }
    }
}
</script>

<style scoped>
/* .report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
} */
.sticky-head{
    position:sticky;
    top:0;
    color: #fff;
    background: #089bab;
    z-index: 999;
}
.sticky-head2{
    position:sticky;
    bottom:0;
    background: #fff;
}
th, td{
    vertical-align: middle !important;
}
.p-top-30{
    top: 30px !important;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
}
.report-section-fixed {
    height: calc(100vh - 185px);
    padding-bottom: 10px;
    overflow: auto;
    top: 0;
}
.cursor-pointer{cursor: pointer;position: absolute;left: -30px;}
.fs-18{font-size: 18px;}
.pl-40{padding-left: 40px !important;}
.table-bordered th, .table-bordered td {
    border: 1px solid #888;
}
.ledger-text{cursor: pointer;}
.checkbox-container {
  display: block;
  margin-bottom: 10px;
}
.custom-table th,.custom-table td,.custom-table b,.custom-table strong,.custom-table span {
    white-space: nowrap !important;
    font-size: 12px !important;
    padding: 0px 2px !important;
}
</style>

<template>
    <div>
        <div class="panel">
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group has-float-label select-search-group has-required">
                            <label for="unit"> Unit </label>
                            <div class="custom-input-div">
                                <template v-for="(unit,i) in units">
                                    <input type="radio" :id="`unit_${i}`" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                        v-model="fields.unit_id" @change="getData" :value="unit.hr_unit_id" :key="`unit_${i}`">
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
                    <div class="col-md-1">
                        <div class="form-group has-float-label">
                            <label for="month">Currency</label>
                            <div class="custom-input-div">
                                <input type="radio" id="usd" @change="getData()" v-model="fields.currency" value="USD">
                                USD
                                <input type="radio" id="bdt" @change="getData()" v-model="fields.currency" value="BDT"  style="margin-left: 3px;">
                                BDT
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                            <input type="checkbox" class="custom-control-input" id="show_ledger" v-model="fields.show_ledger" />
                            <label class="custom-control-label" for="show_ledger" style="padding-left: 15px;font-weight: bold;"> Show With Ledger Details</label>
                        </div>
                    </div>
                    <div class="col-md-1 offset-md-2">
                        <button type="button" class="btn btn-sm btn-outline-success mr-3" title="Show Chart" @click="showChart(true)" :class="show_chart === true ? 'active' : ''"><i class="las la-chart-pie"></i></button>
                        <button type="button" class="btn btn-sm btn-outline-success" title="Show Table" @click="showChart(false)" :class="show_chart === false ? 'active' : ''"><i class="las la-table"></i></button>

                    </div>
                </div>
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
                    <div class="col-md-12" v-if="show_chart">
                        <div class="row">
                            <div class="col-md-8 d-flex flex-wrap" style="justify-content: space-between;">
                            <div class="card border mb-3" style="width: 45%;">
                                <div class="card-header bg-primary">
                                    <h5 class="font-weight-bold text-white">Revenue</h5>
                                </div>
                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                    <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                                    <div ref="revenuePieChart" style="width: 100%; height: 230px;"></div>
                                </div>
                            </div>
                            <div class="card border mb-3" style="width: 45%;">
                                <div class="card-header bg-primary">
                                    <h5 class="font-weight-bold text-white">Total Earning</h5>
                                </div>
                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                    <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                                    <div ref="earningPieChart" style="width: 100%; height: 230px;"></div>
                                </div>
                            </div>
                            <div class="card border mb-3" style="width: 45%;">
                                <div class="card-header bg-primary">
                                    <h5 class="font-weight-bold text-white">Cost Of Sales</h5>
                                </div>
                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                    <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                                    <div ref="costPieChart" style="width: 100%; height: 230px;"></div>
                                </div>
                            </div>
                            <div class="card border mb-3" style="width: 45%;">
                                <div class="card-header bg-primary">
                                    <h5 class="font-weight-bold text-white">Total Expense</h5>
                                </div>
                                <div class="card-body pt-0" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                    <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                                    <div ref="expensePieChart" style="width: 100%; height: 230px;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border mb-3">
                                <div class="card-header bg-primary">
                                    <h5 class="font-weight-bold text-white">Profit/Loss</h5>
                                </div>
                                <div class="card-body" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                    <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                                    <div ref="profitLossBarChart" style="width: 100%; height: 510px;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card border mb-3">
                                <div class="card-header bg-primary">
                                    <h5 class="font-weight-bold text-white">{{ to_month }} Head Wise Expense</h5>
                                </div>
                                <div class="card-body" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                    <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                                    <div ref="currentMonthBarChart" style="width: 100%; height: 350px;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card border mb-3">
                                <div class="card-header bg-primary">
                                    <h5 class="font-weight-bold text-white">{{ from_month }} Head Wise Expense</h5>
                                </div>
                                <div class="card-body" style="align-items: center;display: flex;justify-content: center;position: relative;">
                                    <div v-if="loader" style="width:100%;margin: 0 auto;text-align: center;position: absolute;top:100px;"><i class="fa fa-spinner fa-spin fa-3x fa-fw text-primary"></i></div>
                                    <div ref="previousMonthBarChart" style="width: 100%; height: 350px;"></div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="col-md-12" v-else>
                        <div class="panel"  v-if="Object.keys(report_data).length !== 0">
                            <div class="panel-body " id="report-section">
                                <div class="headline pl-40">
                                    <table class="table table-borderless table-sm" style="width:100%;">
                                        <tbody>
                                            <tr>
                                                <td style="width: 28%;text-align: left;">
                                                    <button type="button"
                                                        class="btn btn-md btn-warning mr-2 hidden-print"
                                                        @click="printReport"><i
                                                            class="fa fa-print"></i></button>
                                                    <button type="button"
                                                        class="btn btn-md btn-success mr-2 hidden-print"
                                                        @click="excelDownload"><i
                                                            class="fa fa-file-excel-o"></i></button>
                                                </td>
                                                <td colspan="7"
                                                    style="text-align: center;padding: 0;width: 50%;">
                                                    <template v-if="report_data.unit_id">
                                                        <h4 class="unit_name"
                                                            style="font-weight:bold;margin: 0;"
                                                            v-if="report_data.unit_id === -1">All Unit</h4>
                                                        <h4 class="unit_name"
                                                            style="font-weight:bold;margin: 0;" v-else>
                                                            {{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}
                                                        </h4>
                                                    </template>

                                                </td>
                                                <td style="width: 22%;"></td>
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
                                                        {{ report_data.month }}</h6>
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
                                                    {{month.month_year}} ({{ report_data.currency }})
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
                                                    {{month.rate}}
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
                                                        v-for="(month,i) in report_data.months" :key="i" :style="i !== 0 ? 'border-left: none;' : ''">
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
                                            <template
                                                v-for="(ledger,i) in Object.values(report_data.cost_ledger_data.ledgers)">
                                                <tr :key="i+'_c'" v-if="parseFloat(ledger.total_amount) > 0">
                                                    <td style="border-right: none;border-bottom: none;cursor: pointer;" class="text-primary" @click="showLedger(ledger)" :style="i !== 0 ? 'border-top: none;' : ''">{{ ledger.code }}</td>
                                                    <td style="border-bottom: none;border-left: none;cursor: pointer;" class="text-primary" @click="showLedger(ledger)" :style="i !== 0 ? 'border-top: none;' : ''">{{ ledger.name }}</td>
                                                    <td style="text-align: right;white-space: nowrap;border-right: none;border-bottom: none;border-top: none;"
                                                        v-for="(month,i) in report_data.months" :key="i" :style="i !== 0 ? 'border-left: none;' : ''">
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
                                                <td colspan="2" style="background: #d2f4ff;"><b>Total
                                                        Earning</b></td>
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
                                                        <td style="border-right: none;border-bottom: none;" :class="ledger.code ? 'text-primary ledger-text' : ''" @click="ledger.code ? showLedger(ledger) : null" :style="k !== 0 ? 'border-top: none;' : ''">{{ ledger.code }}</td>
                                                        <td style="border-bottom: none;border-left: none;" :class="ledger.code ? 'text-primary ledger-text' : ''" @click="ledger.code ? showLedger(ledger) : null" :style="k !== 0 ? 'border-top: none;' : ''">{{ ledger.name }}</td>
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
                                                            @click="group.expand = !group.expand"></i> {{ group.name }}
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
        <ledger-details v-if="ledgerDetailsModal" :item="ledgerData" @hideModal="ledgerDetailsModal = false" />
    </div>
</template>

<script>
import * as echarts from 'echarts/core';
import { BarChart, PieChart, LineChart } from 'echarts/charts';
import { TooltipComponent, GridComponent, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
echarts.use([BarChart, PieChart, LineChart, TooltipComponent, GridComponent, CanvasRenderer, TitleComponent, LegendComponent, DataZoomComponent, ToolboxComponent, VisualMapComponent ]);
import LedgerDetails from '../MonthlyBudgetReport/LedgerDetails.vue';
export default {
    name: "MonthlyFinancialAnalysis",
    components: {
        LedgerDetails
    },
    data() {
        return {
            loader:false,
            ledgerDetailsModal:false,
            report_data:{},
            fields:{
                unit_id:'',
                from_date:'',
                to_date:'',
                currency:'',
                show_ledger:false
            },
            ledgerData:{},
            month:null,
            revenueChartData: [],
            costChartData: [],
            earningChartData: [],
            expenseChartData: [],
            profitLossBarChartData:[],
            currentMonthBarChartData: [],
            previousMonthBarChartData: [],
            from_month:null,
            to_month:null,
            show_chart:true
        };
    },
    props: ['units','exchange_rate_view'],
    created() {
       this.defaultSetValue();
    },
    mounted() {
        this.fields.unit_id = -1;
        this.getData();
    },
    watch: {
        'fields.show_ledger': function(newVal, oldVal) {
            this.report_data.expense_ledger_data.forEach(group=>{
                group.expand = newVal;
            });
        }
    },
    methods: {
        showChart(flag)
        {
            this.show_chart = flag;
            if(this.show_chart === true)
            {
                setTimeout(() => {
                    this.pieChart('revenue');
                    this.pieChart('cost');
                    this.pieChart('earning');
                    this.pieChart('expense');
                    this.profitLossBarChart();
                    this.currentMonthbarChart();
                    this.previousMonthBarChart();
                }, 500);
            }
        },
        defaultSetValue()
        {
            this.fields.to_date = moment().subtract(1, 'months').endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.to_date).subtract(1, 'months').startOf('month').format('YYYY-MM-DD');
            this.fields.currency = 'BDT';
            this.month = moment().subtract(1, 'months').format('YYYY-MM');
            this.from_month = moment(this.fields.from_date).format('MMMM');
            this.to_month = moment(this.fields.to_date).format('MMMM');
            const default_month = [
                { value: 0, name: this.from_month},
                { value: 0, name: this.to_month }
            ];
            this.revenueChartData = this.costChartData = this.earningChartData = this.expenseChartData = default_month;
        },
        async getData() {
            this.loader = true;
            this.report_data = {};
            this.revenueChartData = [];
            this.costChartData = [];
            this.earningChartData = [];
            this.expenseChartData = [];
            this.profitLossBarChartData = [];
            this.currentMonthBarChartData=  [];
            this.previousMonthBarChartData=  [];
            await axios
                .post('/accounting/profit-loss-report-data', this.fields)
                .then((res) => {
                    this.loader = false;
                    this.report_data = res.data;
                    this.report_data.months.forEach((month,index) => {
                        const month_name = month.month_name;
                        this.revenueChartData.push({value: this.report_data.shipment_ledger_data['months'][month.month_year],name: month_name});
                        this.costChartData.push({value: this.report_data.cost_ledger_data['months'][month.month_year],name: month_name});
                        this.earningChartData.push({value: this.report_data.earning_data[month.month_year],name: month_name});
                        this.expenseChartData.push({value: this.report_data.expense_data[month.month_year],name: month_name});
                        this.profitLossBarChartData.push({value: this.report_data.profit_loss_data[month.month_year],name: month_name});
                        if(index === 0)
                        {
                            this.previousMonthBarChartData = this.report_data.expense_ledger_data.map(item => ({
                                name: item.name, value: item.months[month.month_year]
                            }));
                        }else{
                            this.currentMonthBarChartData = this.report_data.expense_ledger_data.map(item => ({
                                name: item.name, value: item.months[month.month_year]
                            }));
                        }
                    });
                    setTimeout(() => {
                        this.pieChart('revenue');
                        this.pieChart('cost');
                        this.pieChart('earning');
                        this.pieChart('expense');
                        this.profitLossBarChart();
                        this.currentMonthbarChart();
                        this.previousMonthBarChart();
                    }, 500);

                })
                .catch((err) => {
                    console.log(err);
                });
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
            this.fields.to_date =  moment().format('YYYY-MM') === this.month ? moment().format('YYYY-MM-DD') : moment(this.month, 'YYYY-MM').endOf('month').format('YYYY-MM-DD');
            this.fields.from_date = moment(this.fields.to_date).subtract(1, 'months').startOf('month').format('YYYY-MM-DD');
            this.getData();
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

        pieChart(pieChartName) {
            let chartData = [];
            let pieChartContainer = null;
            if(pieChartName == 'revenue')
            {
                pieChartContainer = this.$refs.revenuePieChart;
                chartData = this.revenueChartData;
            }else if(pieChartName == 'cost')
            {
                pieChartContainer = this.$refs.costPieChart;
                chartData = this.costChartData;
            }else if(pieChartName == 'earning')
            {
                pieChartContainer = this.$refs.earningPieChart;
                chartData = this.earningChartData;
            }else if(pieChartName == 'expense')
            {
                pieChartContainer = this.$refs.expensePieChart;
                chartData = this.expenseChartData;
            }

            if (!pieChartContainer) {
                console.error("Pie chart container is not available.");
                return;
            }
            const chart = echarts.init(pieChartContainer);

            const options = {
                tooltip: {
                    trigger: 'item',
                    formatter: '{a} <br/>{b}: {c} <br />({d}%)',
                },
                legend: {
                    orient: 'horizontal',
                    left: 'center',
                    bottom: 0,
                    data: chartData.map(item => item.name),
                },

                series: [
                    {
                        name: 'Data',
                        type: 'pie',
                        radius: ['35%', '70%'],
                        center: ['50%', '50%'],
                        data: chartData.map(item => ({
                            value: item.value,
                            name: item.name,
                            invoices: item.invoices,
                            columns: item.columns,
                            formattedValue: this.numberFormat(item.value),
                        })),
                        label: {
                            show: true,
                            formatter: params => `${this.numberFormat(params.value)}`,
                            position: 'inside',
                            color: '#000',
                            fontWeight: 'bold',
                            align: 'center',         // Align text properly outside the chart
                            padding: [5,5],
                            fontSize: 14,
                            // overflow: 'truncate',  // Ensures the text is truncated if it's too long
                            // width: 150,            // Sets a fixed width for the label
                            // ellipsis: '...',       // Adds ellipsis if the text is truncated
                            overflow: 'none', // Ensure the full label is displayed
                            backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                            borderRadius: 5, // Rounded corners for the background
                            borderWidth: 0.2, // Border width
                            borderColor: 'rgba(0, 0, 0, 0.5', // Border color
                            distance: 10,
                        },
                        labelLine: {
                            show: true,
                            length: 20,   // Adjust the line length from the pie slice
                            length2: 20,  // Adjust the horizontal line length to make more space for the label
                        },
                        itemStyle: {
                            emphasis: {
                                shadowBlur: 10,
                                shadowOffsetX: 0,
                                shadowColor: 'rgba(0, 0, 0, 0.5)',
                            },
                        },
                        color: ['#eb9f5b', '#1e78b4'],
                         // Add animation properties
                        animation: true, // Enable animation
                        animationDuration: 1000, // Animation duration in milliseconds
                        animationEasing: 'bounceOut', // Easing effect for the animation
                        animationType: 'scale', // Animation type (scale, expansion)
                        animationTypeUpdate: 'expansion', // Animation update type
                    },
                ],
            };
            // chart.off('click').on('click', params => {
            //     this.detailsModal = true;
            //     this.detailsData.columns = params.data.columns;
            //     this.detailsData.invoices = params.data.invoices;
            //     this.detailsData.name = params.data.name;
            //     this.detailsData.totalValue = params.data.value;
            // });
            chart.setOption(options);
        },

        profitLossBarChart() {
            this.chart = echarts.init(this.$refs.profitLossBarChart);
            const option = {
                tooltip: {},
                grid: {
                    top: '5%',    // Space for the title (you can adjust this value)
                    bottom: '10%', // Space for xAxis labels
                    left: '25%',
                    right: '5%',
                },
                xAxis: {
                    type: 'category',
                    data: this.profitLossBarChartData.map(item => item.name),
                },
                yAxis: {
                    type: 'value',
                },
                series: [
                    {
                        name: this.to_month,
                        type: 'bar',
                        data: this.profitLossBarChartData.map(item => item.value),
                        itemStyle: {
                            color: function (params) {
                                // Apply colors based on the index of the bar
                                return params.dataIndex === 0 ? '#eb9f5b' : '#1e78b4';  // First bar color: '#eb9f5b', second bar color: '#1e78b4'
                            },
                        },
                        label: {
                            show: true, // Show the labels
                            formatter: params => `${this.numberFormat(params.value)}`, // Format the label value
                            position: 'top', // Position labels at the top of each bar
                            fontSize: 11, // Font size for the labels
                            color: '#000', // Color of the labels
                            backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                            borderRadius: 5, // Rounded corners for the background
                            borderWidth: 0.2, // Border width
                            borderColor: 'rgba(0, 0, 0, 0.5)', // Border color
                            padding: [4, 6], // Padding for the label text
                        },
                    },
                ],
            };
            this.chart.setOption(option);
        },
        currentMonthbarChart() {
            this.chart = echarts.init(this.$refs.currentMonthBarChart);
            const option = {
                tooltip: {},
                grid: {
                    top: '20%',    // Space for the title (you can adjust this value)
                    bottom: '35%', // Space for xAxis labels
                    left: '10%',
                    right: '5%',
                },
                xAxis: {
                    type: 'category',
                    data: this.currentMonthBarChartData.map(item => item.name),
                    axisLabel: {
                        interval: 0,  // Show all labels
                        rotate: 90,   // Rotate labels to avoid overlap
                        align: 'right',  // Align labels to the right
                        verticalAlign: 'middle', // Align labels vertically in the middle
                        padding: [10, 0, 0, 0],  // Add padding to adjust label position
                        formatter: function (value) {
                            return value.length > 15 ? value.substring(0, 15) + '...' : value; // Truncate long labels
                        },
                    },
                },
                yAxis: {
                    type: 'value',
                },
                series: [
                    {
                        name: this.to_month,
                        type: 'bar',
                        data: this.currentMonthBarChartData.map(item => item.value),
                        itemStyle: {
                            color: '#1e78b4', // Set a single color for all bars
                        },
                        label: {
                            show: true, // Show the labels
                            formatter: params => `${this.numberFormat(params.value)}`, // Format the label value
                            position: 'top', // Position labels at the top of each bar
                            fontSize: 11, // Font size for the labels
                            color: '#000', // Color of the labels
                            rotate: 60, // Rotate the label by 60 degrees
                            offset: [25, 5], // Increased offset to fully position label outside the bar
                            backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                            borderRadius: 5, // Rounded corners for the background
                            borderWidth: 0.2, // Border width
                            borderColor: 'rgba(0, 0, 0, 0.5)', // Border color
                            padding: [4, 6], // Padding for the label text
                        },
                    },
                ],
            };
            this.chart.setOption(option);
        },

        previousMonthBarChart() {
            this.chart = echarts.init(this.$refs.previousMonthBarChart);
            const option = {
                tooltip: {},
                grid: {
                    top: '20%',    // Space for the title (you can adjust this value)
                    bottom: '35%', // Space for xAxis labels
                    left: '10%',
                    right: '5%',
                },
                xAxis: {
                    type: 'category',
                    data: this.previousMonthBarChartData.map(item => item.name),
                    axisLabel: {
                        interval: 0,  // Show all labels
                        rotate: 90,   // Rotate labels to avoid overlap
                        align: 'right',  // Align labels to the right
                        verticalAlign: 'middle', // Align labels vertically in the middle
                        padding: [10, 0, 0, 0],  // Add padding to adjust label position
                        formatter: function (value) {
                            return value.length > 15 ? value.substring(0, 15) + '...' : value; // Truncate long labels
                        },
                    },
                },
                yAxis: {
                    type: 'value',
                },
                series: [
                {
                    name: this.from_month,
                    type: 'bar',
                    data: this.previousMonthBarChartData.map(item => item.value),
                    itemStyle: {
                        color: '#eb9f5b' // Set a single color for all bars
                    },
                    label: {
                        show: true, // Show the labels
                        formatter: params => `${this.numberFormat(params.value)}`, // Format the label value
                        position: 'top', // Position labels at the top of each bar
                        fontSize: 11, // Font size for the labels
                        color: '#000', // Color of the labels
                        rotate: 60, // Rotate the label by 60 degrees
                        offset: [25, 5], // Increased offset to fully position label outside the bar
                        backgroundColor: 'rgba(255, 255, 255, 0.7)', // Semi-transparent white background
                        borderRadius: 5, // Rounded corners for the background
                        borderWidth: 0.2, // Border width
                        borderColor: 'rgba(0, 0, 0, 0.5)', // Border color
                        padding: [4, 6], // Padding for the label text
                    },
                },
                ],
            };
            this.chart.setOption(option);
        },
    }
};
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
.cursor-pointer{cursor: pointer;position: absolute;left: -45px;}
.fs-18{font-size: 18px;}
.pl-40{padding-left: 40px !important;}
.table-bordered th, .table-bordered td {
    border: 1px solid #888;
}
.ledger-text{cursor: pointer;}
</style>

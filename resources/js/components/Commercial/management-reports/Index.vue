<template>
    <div>
        <div class="panel">
            <div class="panel-body py-1">
                <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                    <li v-for="(item, k) in getType" :key="k" class="nav-item" style="position:relative;margin-right: 10px;margin-bottom: 10px;">
                        <a @click="reportChange(item.value)" data-toggle="tab" class="amend-active-tav nav-link" style="padding: 0.4rem !important;" role="tab" aria-controls="home" aria-selected="true"
                            :href="'#tab_' + item.value" :class="item.value === fields.report_type ? 'active' : ''">
                           {{ item.key }}

                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="report-section bg-white" id="report-section-container" style="min-height: 500px;">
            <div class="row px-3">
                 <div class="pb-0" style="width: 140px;padding-top: 12px;margin: 0 10px;" v-if="fields.report_type === 'export_challan_vs_invoice'">
                    <div class="form-group has-float-label mb-0">
                        <label for="unit">Type</label>
                        <div class="custom-input-div" style="justify-content: flex-start;">
                            <input type="radio" v-model="fields.type" id="invoice" value="1" @change="setUnitType(1)"> Invoice
                            <input type="radio" v-model="fields.type" id="challan" value="2" style="margin-left:10px"  @change="setUnitType(2)"> Challan
                        </div>
                    </div>
                </div>
                 <div class="pb-0" style="width: 140px;padding-top: 12px;margin: 0 10px;" v-if="fields.report_type === 'export_challan_vs_invoice'">
                    <div class="form-group has-float-label mb-0">
                        <label for="unit">Unit Type</label>
                        <div class="custom-input-div" style="justify-content: flex-start;">
                            <input type="radio" v-model="fields.unit_type" id="contract" value="1" :disabled="Number(fields.type) === 2 ? true  : false"> Contract
                            <input type="radio" v-model="fields.unit_type" id="factory" value="2" style="margin-left:10px"> Factory
                        </div>
                    </div>
                </div>

                <div class=" pb-0" :class="fields.report_type !== 'export_challan_vs_invoice' ? 'col-md-2' : ''" :style="fields.report_type === 'export_challan_vs_invoice' ? 'width:120px;margin:0 10px;padding-top:12px;': ''" v-if="!(['cash_incentive_monitoring','fund_position_summary','overdue_monitoring','import_payment_history','file_wise_bank_account','fund_position_forecasting_report']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.unit_id"
                            :options="attributes.units"
                            label="hr_unit_short_name"
                            :reduce="(unit) => unit.hr_unit_id"
                            placeholder="Choose Unit..."
                        ></v-select>
                        <label for="unit"> Unit </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="(['import_payment_history']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.units" multiple
                            :options="attributes.units"
                            label="hr_unit_short_name"
                            :reduce="(unit) => unit.hr_unit_id"
                            placeholder="Choose Unit..."
                        ></v-select>
                        <label for="unit"> Unit </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="fields.report_type === 'fund_position_summary'">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.units" multiple
                            :options="attributes.units"
                            label="hr_unit_short_name"
                            :reduce="(unit) => unit.hr_unit_short_name"
                            placeholder="Choose Unit..."
                        ></v-select>
                        <label for="unit"> Unit </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="(['fund_position_summary','overdue_monitoring']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.files"
                            multiple
                            :options="Object.values(attributes.files)"
                            placeholder="Type To Search File No. ..."
                        >
                            <template slot="no-options"
                                >Type To Search File No.
                                ...</template
                            >
                        </v-select>
                        <label for="buyer">File No. </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="['cash_incentive_monitoring','import_payment_history','file_wise_bank_account'].includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.file_id" multiple
                            :options="Object.values(attributes.erp_files)"
                            label="file_no"
                                        :reduce="(file) => file.id"
                            placeholder="Type To Search File No. ..."
                        >
                            <template slot="no-options"
                                >Type To Search File No.
                                ...</template
                            >
                        </v-select>
                        <label for="buyer">File No. </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="fields.report_type === 'fund_position_summary'">
                    <div class="form-group has-float-label select-search-group">
                        <v-select  v-model="fields.banks" multiple
                                        :options="attributes.banks"
                                        label="bank"
                                        :reduce="(bank) => bank.bank"
                                        placeholder="Choose Banks..."
                                    ></v-select>
                        <label for="buyer"> Bank </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="['import_payment_history','monthly_receivable_payable'].includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select  v-model="fields.bank_id" multiple
                                        :options="attributes.erp_banks"
                                        label="short_code"
                                        :reduce="(bank) => bank.id"
                                        placeholder="Choose Banks..."
                                    ></v-select>
                        <label for="buyer"> Bank </label>
                    </div>
                </div>

                <div class="col-md-2 pb-0" v-if="!(['monthly_payable_monitoring','fund_position_summary','import_payment_history','file_wise_bank_account','monthly_receivable_payable','fund_position_forecasting_report']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.buyers" multiple
                            :options="Object.values(attributes.buyers)"
                            label="b_shortname"
                            :reduce="(b) => b.b_id"
                            placeholder="Choose Buyer..."
                        ></v-select>
                        <label for="buyer"> Buyer </label>
                    </div>
                </div>
                <div class="col-md-2 pb-0" v-if="['monthly_payable_monitoring','import_payment_history'].includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.suppliers" multiple
                            :options="Object.values(attributes.suppliers)"
                            label="sup_name"
                            :reduce="(sup) => sup.sup_id"
                            placeholder="Choose Supplier..."
                        ></v-select>
                        <label for="supplier"> Supplier </label>
                    </div>
                </div>


                <div class="col-md-2 pb-0" v-if="(['monthly_payable_monitoring','monthly_receivable_monitoring']).includes(fields.report_type)">
                    <div class="form-group has-float-label select-search-group">
                        <v-select
                            v-model="fields.month"
                            :options="Object.values(attributes.months)"
                            placeholder="Choose Month..."
                        ></v-select>
                        <label for="buyer">Month</label>
                    </div>
                </div>
                <div class="col-md-2" v-if="fields.report_type === 'overdue_monitoring'">
                    <div class="form-group has-float-label">
                        <input type="date" v-model="fields.to_date" id="to_Date" class="form-control">
                        <label for="to_Date">To Expected Date</label>
                    </div>
                </div>
                <div class="col-md-1" v-if="fields.report_type === 'receivable_vs_shipped'">
                    <div class="form-group has-float-label">
                        <input type="radio" v-model="fields.date_type" name="date_type" value="1"> PO<br>
                        <input type="radio" v-model="fields.date_type" name="date_type" value="2"> Invoice
                    </div>
                </div>
                <template v-if="fields.report_type === 'export_challan_vs_invoice'">
                    <div class="col-md-2">
                        <div class="form-group has-float-label mb-0">
                            <label for="unit">Ex-Factory Type</label>
                            <div class="custom-input-div" style="justify-content: flex-start;">
                                <input type="radio" v-model="fields.date_type" id="year" value="1"> Year
                                <input type="radio" v-model="fields.date_type" id="month" value="2" style="margin-left:10px"> Month
                                <input type="radio" v-model="fields.date_type" id="date_range" value="3" style="margin-left:10px"> Date Range
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2"  v-if="Number(fields.date_type) === 1">
                        <div class="form-group has-float-label mb-0">
                            <label for="unit">Year</label>
                            <v-select
                            v-model="fields.year"
                            :options="years"
                            placeholder="Choose Year..."
                        ></v-select>
                        <label for="year"> Year </label>
                            
                        </div>
                    </div>
                    <div class="col-md-2"  v-if="Number(fields.date_type) === 2">
                        <div class="form-group has-float-label mb-0">
                            <label for="unit">Month</label>
                             <div class="custom-input-div" style="width: 250px;">
                                <div style="position: relative;margin-right: 5px;">
                                    <input class="form-control text-right" id="from_month" type="month"
                                        v-model="fields.from_month" :max="current_month"
                                        style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 110px;" />
                                    <span class="amount-head">From</span>
                                </div>
                                <div style="position: relative;">
                                    <input class="form-control text-right" id="to_month" type="month"
                                        v-model="fields.to_month"  :max="current_month"
                                        style="height: 28px !important;margin-top: 5px;width: 110px;" />
                                    <span class="amount-head">To</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="width:250px;padding: 10px 10px 0 10px;margin-left: 10px;" v-if="Number(fields.date_type) === 3">
                        <div class="form-group has-float-label mb-0">
                            <label>Date Range</label>
                            <div class="custom-input-div" style="width: 250px;">
                                <div style="position: relative;margin-right: 5px;">
                                    <input class="form-control text-right" id="from_shipment_date" type="date"
                                        v-model="fields.from_date"  :max="current_date"
                                        style="height: 28px !important;margin-right: 5px;margin-top: 5px;width: 110px;" />
                                    <span class="amount-head">From</span>
                                </div>
                                <div style="position: relative;">
                                    <input class="form-control text-right" id="to_shipment_date" type="date"
                                        v-model="fields.to_date" :max="current_date"
                                        style="height: 28px !important;margin-top: 5px;width: 110px;" />
                                    <span class="amount-head">To</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                
                <div class="col-md-4 pb-0 pt-4" v-if="(['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped','import_payment_history','monthly_receivable_payable', 'fund_position_forecasting_report']).includes(fields.report_type)">
                    <div class="row">
                        <div class="col py-0">
                            <div class="form-group has-float-label">
                                <input
                                    type="date"
                                    v-model="fields.from_date"
                                    @change="setFromDate()"
                                    class="report_date datepicker form-control"
                                    id="from_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="from_date" v-if="fields.report_type === 'receivable_vs_shipped'">From Expected Date</label>
                                <label for="from_date" v-else-if="fields.report_type === 'import_payment_history'">From Payment Date</label>
                                <label for="from_date" v-else-if="(['monthly_receivable_as_per_plan', 'fund_position_forecasting_report']).includes(fields.report_type)">From Expected Date</label>
                                <label for="from_date" v-else-if="fields.report_type === 'monthly_receivable_payable'">From Date</label>
                                <label for="from_date" v-else>From Ex-Fty</label>
                            </div>
                        </div>
                        <div class="col py-0">
                            <div class="form-group has-float-label">
                                <input
                                    type="date"
                                    v-model="fields.to_date"
                                    @change="setToDate()"
                                    class="report_date datepicker form-control"
                                    id="to_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="to_date" v-if="fields.report_type === 'receivable_vs_shipped'">To Expected Date</label>
                                <label for="to_date" v-else-if="fields.report_type === 'import_payment_history'">To Payment Date</label>
                                <label for="to_date" v-else-if="(['monthly_receivable_as_per_plan', 'fund_position_forecasting_report']).includes(fields.report_type)">To Expected Date</label>
                                <label for="to_date" v-else-if="fields.report_type === 'monthly_receivable_payable'">To Date</label>
                                <label for="to_date" v-else>To Ex-Fty</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div :class="GenrtBtnClass" :style="fields.report_type === 'export_challan_vs_invoice' ? 'width: 120px;padding-top: 15px;margin-left: 15px;' : ''">
                    <div class="form-group text-center pull-right mt-0">
                       
                        <button
                            type="button"
                            class="btn btn-primary"
                            @click="filter()"
                        >
                            <i class="fa fa-search"></i> Generate.
                        </button>
                    </div>
                </div>
            </div>
            <router-view
                :key="$route.path"
                :attributes="attributes"
                :fields="fields"
                :availcolumn="availableColumn"
                :static_reports="static_layout_reports"
                ref="Report"
                v-if="reportShow">
            </router-view>
        </div>

        <!-- modal log -->
        <div class="modal right fade" id="logViewModal" tabindex="-1" role="dialog"
            aria-labelledby="viewModal" aria-hidden="true" data-backdrop="false">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">

                    <div class="modal-header">
                        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top"
                            title="" data-original-title="Back to Report">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="modal-title-right"> Log Details </h5>
                        &nbsp; &nbsp;
                        
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="printId">
                        <div class="row">
                            <div class="col"></div>
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input
                                        type="date"
                                        v-model="log_fields.from_date"
                                        class="report_date datepicker form-control"
                                        id="from_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                        @input="log_fields.last_run_date = log_fields.from_date"
                                        readonly
                                    />
                                    <label for="from_date">From Expected Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input
                                        type="date"
                                        v-model="log_fields.to_date"
                                        class="report_date datepicker form-control"
                                        id="to_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                        readonly
                                    />
                                    
                                    <label for="to_date">To Expected Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group has-float-label">
                                    <input
                                        type="date"
                                        v-model="log_fields.from_log_date"
                                        class="report_date datepicker form-control"
                                        id="to_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    
                                    <label for="to_date">From Log Date</label>
                                </div>
                            </div>
                             <div class="col">
                                <div class="form-group has-float-label">
                                    <input
                                        type="date"
                                        v-model="log_fields.to_log_date"
                                        class="report_date datepicker form-control"
                                        id="to_date"
                                        placeholder="Y-m-d"
                                        autocomplete="off"
                                    />
                                    
                                    <label for="to_date">To Log Date</label>
                                </div>
                            </div>
                            <div class="col">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary"
                                    @click="logFilter()"
                                >
                                    <i class="fa fa-search"></i> Generate
                                </button>
                            </div>
                            <div class="col"></div>
                        </div>
                        <div class="row1">
                            <div class="col p-0">
                                <div v-if="logInfo.loader">
                                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                </div>
                                <div v-else >
                                    <h4 v-if="logInfo?.data?.final_total" class="text-center fwb">
                                        Total Value: ${{ parseFloat(Math.abs(logInfo.data.final_total)).toLocaleString('en-US') }}
                                        (
                                            <!-- Increase -->
                                            <span class="badge badge-success" 
                                                  v-if="logInfo.data.final_total > 0">
                                                Increase
                                            </span>

                                            <!-- Decrease -->
                                            <span class="badge badge-danger" 
                                                  v-else-if="logInfo.data.final_total < 0">
                                                Decrease
                                            </span>

                                            <!-- Zero change -->
                                            <span class="badge badge-secondary" 
                                                  v-else>
                                                No Change
                                            </span>
                                        )
                                    </h4>
                                    <div v-if="logInfo.data.data" v-for="(stage_data, stageKey) in logInfo.data.data" class="panel panel-primary">
                                        <div class="panel-heading">
                                            <h4 class="fwb">{{ stage_data.name }} - Total Value: ${{ parseFloat(stage_data.total_value).toLocaleString('en-US') }} </h4>
                                        </div>
                                        <div class="panel-body p-0 table-responsive">
                                            <!-- expected -->
                                            <div class="panel panel-info" id="as_per_receive_details" style="border: 1px solid #ccc;">
                                                <div class="panel-heading">
                                                    <b>
                                                        <i v-if="stageKey == 'increase'" style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="increase_expected_extend_status = !increase_expected_extend_status" :class="increase_expected_extend_status ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                                        <i v-else style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="expected_extend_status = !expected_extend_status" :class="expected_extend_status ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                                        Order/PO Stage Change Log - Total Value: ${{ parseFloat(stage_data.po_value).toLocaleString('en-US') || 0 }}
                                                    </b>
                                                </div>
                                                <div v-if="stageKey == 'increase'?increase_expected_extend_status:expected_extend_status" class="panel-body p-0 table-responsive" style="overflow:auto" :style="stage_data.po_stage && stage_data.po_stage.length > 18?'height:calc(89vh);':'height:auto;'">
                                                    <table class="table table-bordered table-sm custom-table rcv-data table-head" style="width:100%;margin:0 !important;" border="1">
                                                        <thead class="table-primary">
                                                            <tr>
                                                                <!-- <th class="text-center vertical-align" rowspan="2">SL</th> -->
                                                                <th class="text-center vertical-align" rowspan="2">Order</th>
                                                                <th class="text-center vertical-align" rowspan="2">PO</th>
                                                                <th class="text-center vertical-align" rowspan="2">Buyer</th>
                                                                <th class="text-center vertical-align" rowspan="2">Country</th>
                                                                <th class="text-center vertical-align" rowspan="2" nowrap>PO Ex-fty</th>
                                                                <th class="text-center vertical-align" rowspan="2">PO Qty</th>
                                                                <th class="text-center vertical-align" rowspan="2">Selling Fob</th>
                                                                <th class="text-center vertical-align" rowspan="2">Total Value</th>
                                                                <th class="text-center vertical-align" rowspan="2">Action</th>
                                                                <th class="text-center vertical-align" colspan="2">PO Qty</th>
                                                                <th class="text-center vertical-align" colspan="2">Selling FOB</th>
                                                                <th class="text-center vertical-align" colspan="2">Ex-factory</th>
                                                                <th class="text-center vertical-align" rowspan="2">Ageing</th>
                                                                <th class="text-center vertical-align" colspan="2">Expected Date</th>
                                                                <th class="text-center vertical-align" rowspan="2">Modify Date</th>
                                                            </tr>
                                                            <tr class="second-head">
                                                                <th class="text-center vertical-align">Old</th>
                                                                <th class="text-center vertical-align">New</th>
                                                                <th class="text-center vertical-align">Old</th>
                                                                <th class="text-center vertical-align">New</th>
                                                                <th class="text-center vertical-align">Old</th>
                                                                <th class="text-center vertical-align">New</th>
                                                                <th class="text-center vertical-align">Old</th>
                                                                <th class="text-center vertical-align">New</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <template v-if="stage_data.po_stage" v-for="row in stage_data.po_stage">
                                                                <tr>
                                                                    <!-- <td></td> -->
                                                                    <td>{{ row.order_code }}</td>
                                                                    <td>{{ row.po_no }}</td>
                                                                    <td>{{ row.b_shortname }}</td>
                                                                    <td>{{ row.cnt_name }}</td>
                                                                    <td>{{ row.po_ex_fty }}</td>
                                                                    <td>{{ row.po_qty }}</td>
                                                                    <td>{{ parseFloat(row.selling_fob).toFixed(2) }}</td>
                                                                    <td>{{ parseFloat(row.total_value).toFixed(2) }}</td>
                                                                    <!-- <td>{{ row.ex_fty }}</td> -->
                                                                    <td>{{ row.action_type }}</td>
                                                                    <td>{{ row.po_qty_old }}</td>
                                                                    <td>{{ row.po_qty_new }}</td>
                                                                    <td>{{ row.selling_old }}</td>
                                                                    <td>{{ row.selling_new }}</td>
                                                                    <td nowrap="">{{ row.exfty_old }}</td>
                                                                    <td nowrap="">{{ row.exfty_new }}</td>
                                                                    <td>{{ row.ageing_days }}</td>
                                                                    <td nowrap="">{{ row.expected_dt }}</td>
                                                                    <td nowrap="">{{ row.expected_dt_new }}</td>
                                                                    <td nowrap="">{{ row.created_at }}</td>
                                                                </tr>
                                                            </template>
                                                            <template v-if="stage_data.po_stage && stage_data.po_stage.length == 0">
                                                                <tr>
                                                                    <td class="text-center" colspan="20"><h4>No data found!</h4></td>
                                                                </tr>
                                                            </template>
                                                            <template v-else-if="stage_data.po_stage && stage_data.po_stage.length > 1">
                                                                <tr>
                                                                    <td class="text-center" colspan="7"><h4>Total</h4></td>
                                                                    <td class="text-center"><h4>{{ parseFloat(stage_data.po_value).toFixed(2) || 0 }}</h4></td>
                                                                    <td class="text-center" colspan="12"></td>
                                                                </tr>
                                                            </template>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            
                                            <!-- confirm -->
                                            <div class="panel panel-info" id="as_per_receive_details" style="border: 1px solid #ccc;">
                                                <div class="panel-heading">
                                                    <b>
                                                        <i v-if="stageKey == 'increase'" style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="increase_invoice_extend_status = !increase_invoice_extend_status" :class="increase_invoice_extend_status ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                                        <i v-else style="font-size: 18px;margin-right: 20px;background:#ececec;" class="fa" @click="invoice_extend_status = !invoice_extend_status" :class="invoice_extend_status ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                                        Invoice Stage Value Change Log - Total Value : ${{ parseFloat(stage_data.invoice_value).toLocaleString('en-US') || 0 }} &nbsp; &nbsp; 
                                                        <template v-if="stageKey == 'increase'">
                                                            Overdue Value: ${{ parseFloat(stage_data.overdue_value).toLocaleString('en-US') || 0 }} &nbsp; &nbsp; 
                                                            Earlier Receive Value: ${{ parseFloat(stage_data.earlier_value).toLocaleString('en-US') || 0 }}
                                                        </template>
                                                        
                                                    </b>
                                                </div>
                                                <div v-if="stageKey == 'increase'?increase_invoice_extend_status:invoice_extend_status" class="panel-body p-0 table-responsive" style="overflow:auto" :style="stage_data.invoice_stage && stage_data.invoice_stage.length > 18?'height:calc(89vh);':'height:auto;'">
                                                    <table class="table table-bordered table-sm custom-table rcv-data table-head" style="width:100%;margin:0 !important;" border="1">
                                                        <thead class="table-primary">
                                                            <tr>
                                                                <!-- <th class="text-center vertical-align" rowspan="2">SL</th> -->
                                                                <th class="text-center vertical-align" rowspan="2">Invoice</th>
                                                                <th class="text-center vertical-align" rowspan="2">PO</th>
                                                                
                                                                <th class="text-center vertical-align" rowspan="2">PO Qty</th>
                                                                <th class="text-center vertical-align" rowspan="2">Inv Qty</th>
                                                                <th class="text-center vertical-align" rowspan="2">Unit Price</th>
                                                                <th class="text-center vertical-align" rowspan="2">Total Value</th>
                                                                <!-- <th class="text-center vertical-align" rowspan="2">Action</th> -->
                                                                <th class="text-center vertical-align" colspan="2" nowrap>Ex-Factory</th>
                                                                <th class="text-center vertical-align" colspan="2">BL</th>
                                                                <th class="text-center vertical-align" colspan="2">RDT</th>
                                                                <th class="text-center vertical-align" colspan="2">Expected Date</th>
                                                                <th class="text-center vertical-align" rowspan="2">PO Ex-fty</th>
                                                                <th class="text-center vertical-align" rowspan="2">PO Expected</th>
                                                                <th class="text-center vertical-align" rowspan="2" nowrap>Invoice Ex-fty</th>
                                                                <th class="text-center vertical-align" rowspan="2">Invoice Expected</th>
                                                                <th class="text-center vertical-align" rowspan="2">BL Ex-fty</th>
                                                                <th class="text-center vertical-align" rowspan="2"> Expected</th>
                                                                <th class="text-center vertical-align" rowspan="2">Buyer Again</th>
                                                                <th class="text-center vertical-align" rowspan="2">Modify Date</th>
                                                            </tr>
                                                            <tr class="second-head">
                                                                <th class="text-center vertical-align">Old</th>
                                                                <th class="text-center vertical-align">New</th>
                                                                <th class="text-center vertical-align">Old</th>
                                                                <th class="text-center vertical-align">New</th>
                                                                <th class="text-center vertical-align">Old</th>
                                                                <th class="text-center vertical-align">New</th>
                                                                <th class="text-center vertical-align">Old</th>
                                                                <th class="text-center vertical-align">New</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <template v-if="stage_data.invoice_stage" v-for="row in stage_data.invoice_stage">
                                                                <tr :class="stageKey == 'increase' && row.old_expected_date < fields.from_date?'table-warning':stageKey == 'increase' && row.old_expected_date > fields.to_date?'table-success':''">
                                                                    <!-- <td></td> -->
                                                                    <td nowrap>{{ row.invoice_no }}</td>
                                                                    <td nowrap>{{ row.po_no }}</td>

                                                                    <td>{{ row.po_qty }}</td>
                                                                    <td>{{ row.inv_qty }}</td>
                                                                    <td>{{ parseFloat(row.selling_fob).toFixed(2) }}</td>
                                                                    <td>{{ parseFloat(row.total_value).toFixed(2) }}</td>
                                                                    
                                                                    <td nowrap="">{{ row.ex_factory_date_old }}</td>
                                                                    <td nowrap="">{{ row.ex_factory_date_new }}</td>
                                                                    
                                                                    <td nowrap="">{{ row.bl_date_old }}</td>
                                                                    <td nowrap="">{{ row.bl_date_new }}</td>
                                                                    <!-- rdt -->
                                                                    <td nowrap="">{{ row.rdt_date_old }}</td>
                                                                    <td nowrap="">{{ row.rdt_date_new }}</td>
                                                                    <!-- expected date -->
                                                                    <td nowrap="">{{ row.old_expected_date }}</td>
                                                                    <td nowrap="">{{ row.new_expected_date }}</td>
                                                                    <!-- po -->
                                                                    <td nowrap="">{{ row.po_ex_fty }}</td>
                                                                    <td nowrap="">{{ row.expected_dt }}</td>
                                                                    <!-- invoice -->
                                                                    <td nowrap="">{{ row.invoice_ex_fac_date }}</td>
                                                                    <td nowrap="">{{ row.invoice_expected_dt }}</td>
                                                                    <!-- bl -->
                                                                    <td nowrap="">{{ row.bl_date }}</td>
                                                                    <td nowrap="">{{ row.bl_expected_dt }}</td>

                                                                    <td nowrap="">{{ row.buyer_ageing_day }}</td>
                                                                    <td nowrap="">{{ row.created_at }}</td>
                                                                </tr>
                                                            </template>
                                                            <template v-if="stage_data.invoice_stage && stage_data.invoice_stage.length == 0">
                                                                <tr>
                                                                    <td class="text-center" colspan="22"><h4>No data found!</h4></td>
                                                                </tr>
                                                            </template>
                                                            <template v-else-if="stage_data.invoice_stage && stage_data.invoice_stage.length > 1">
                                                                <tr>
                                                                    <td class="text-center" colspan="5"><h4>Total</h4></td>
                                                                    <td class="text-center"><h4>{{ parseFloat(stage_data.invoice_value).toFixed(2) || 0 }}</h4></td>
                                                                    <td class="text-center" colspan="16"></td>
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
        </div>
    </div>
</template>
<script>
import moment from "moment";
import VueRouter from "vue-router";
import Report from "./Report";
const router = new VueRouter({
    mode: "history",
    routes: [
        {
            path: "?:report_type",
            name: "filterCommercialManagementReport",
            component: Report,
            props: true,
        },
    ],
    linkActiveClass: "active",
});
const originalPush = VueRouter.prototype.push;
VueRouter.prototype.push = function push(location) {
    return originalPush.call(this, location).catch((err) => err);
};
export default {
    name: "CommercialManagementReport",
    data() {
        return {
            base_url: window.location.origin,
            errors: [],
            reportShow: true,
            expected_extend_status: false,
            increase_expected_extend_status: false,
            value_extend_status: false,
            invoice_extend_status: false,
            increase_invoice_extend_status: false,
            monthSection: false,
            yearSection: true,
            supplierSection: false,
            columnSection: true,
            showAttributes: {
                file_no: { show: false },
                supplier: { show: false },
                bank: { show: false },
                export_invoice: { show: false },
            },
            files: [],
            suppliers: [],
            logInfo: {
                loader: false,
                data: []
            },
            dialog:false,
            export_invoices:[],
            log_fields: {
                from_date:'',
                to_date:'',
                last_run_date:'',
                from_log_date:'',
                to_log_date:'',
                po_ids: [],
                bl_po_ids: [],
            },
            years: [],
            current_date:'',
            current_month:'',
            current_year:'',
            fields: {
                report_type: "sales_contract_monitoring",
                type:'',
                unit_type:"",
                unit_id:"",
                units:[],
                buyers:[],
                banks:[],
                suppliers:[],
                month:"",
                file_id:[],
                files:[],
                bank_id:[],
                year:'',
                from_month:'',
                to_month:'',
                from_date:'',
                to_date:'',
                date_type:1,
                columns: [
                    { sl: 1, name: "file_no" },
                    { sl: 2, name: "import_l_c_number" },
                    { sl: 3, name: "supplier" },
                    { sl: 4, name: "value" },
                    { sl: 5, name: "item" },
                    { sl: 6, name: "fab_qty" },
                    { sl: 7, name: "inv_no" },
                    { sl: 8, name: "pkg" },
                    { sl: 9, name: "ship_date" },
                    { sl: 10, name: "f_acv_dt" },
                    { sl: 11, name: "mod" },
                    { sl: 12, name: "acpt_date" },
                    { sl: 13, name: "up" },
                    { sl: 14, name: "due_date" },
                ],
            },
            availableColumn: [ ],
            reportWiseColumn: [],
            getType: [
                { key: "Sales Contract Monitoring", value: "sales_contract_monitoring" },
                { key: "Monthly Payable Monitoring", value: "monthly_payable_monitoring"},
                { key: "Import Payment History", value: "import_payment_history"},
                { key: "Monthly Receivable Monitoring", value: "monthly_receivable_monitoring"},
                { key: "Cash Incentive Monitoring", value: "cash_incentive_monitoring"},
                { key: "Fund Position Summary", value: "fund_position_summary" },
                { key: "Overdue Monitoring", value: "overdue_monitoring" },
                { key: "Monthly Plan", value: "monthly_plan" },
                { key: "Monthly Receivable As Per Plan", value: "monthly_receivable_as_per_plan" },
                { key: "Receivable VS Shipped", value: "receivable_vs_shipped" },
                { key: "File Wise Bank Account", value: "file_wise_bank_account" },
                { key: "Monthly Receivable Vs Payable", value: "monthly_receivable_payable" },
                { key: "Monthly/Yearly Export Summary", value: "export_challan_vs_invoice" },
                { key: "Fund Position Forecasting Report", value: "fund_position_forecasting_report" },
            ],
            static_layout_reports:['sales_contract_monitoring','monthly_payable_monitoring','monthly_receivable_monitoring','import_payment_history', 'cash_incentive_monitoring', 'fund_position_summary','overdue_monitoring','monthly_plan', 'monthly_receivable_as_per_plan', 'receivable_vs_shipped', 'file_wise_bank_account','monthly_receivable_payable','export_challan_vs_invoice','fund_position_forecasting_report'],
            dynamic_layout_reports:[]
        };
    },
    props: ["attributes"],
    router,
    computed: {
        columnSequence() {
            return _.orderBy(this.fields.columns, "sl", "asc");
        },
        GenrtBtnClass()
        {
            let gnrtBtnClass = 'col-md-12 pb-0';
            if((['monthly_payable_monitoring','monthly_receivable_monitoring','fund_position_summary','overdue_monitoring']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'col-md-6 pb-0';
            }else if((['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped','fund_position_forecasting_report']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'col-md-3 pb-0';
            }else if((['import_payment_history']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'col-md-12 pb-0';
            }else if((['file_wise_bank_account']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'col-md-10 pb-0';
            }else if((['monthly_receivable_payable']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'col-md-4 pb-0';
            }else if((['export_challan_vs_invoice']).includes(this.fields.report_type))
            {
                gnrtBtnClass = 'pb-0';
            }else{
                gnrtBtnClass = 'col-md-8 pb-0';
            }
            return gnrtBtnClass;
        }
    },
    created() {
        this.current_date = moment().format('YYYY-MM-DD');
        this.current_month = moment().format('YYYY-MM');
        this.current_year = moment().format('YYYY');
        const currentYear = new Date().getFullYear();
        for (let y = 2023; y <= currentYear; y++) {
            this.years.push(y);
        }
    },
    methods: {
        setUnitType(type)
        {
            this.fields.unit_type = Number(type) === 2 ? 2 : 1;
        },
        openNav(type, category) {
            let flag = 0;
            let set = 0;
            if (category === "click") {
                flag = 1;
            }
            if (this.showAttributes[type].flag === 1) {
                set = 1;
            }
            if (flag === 1 || set === 0) {
                if (flag === 1 && set === 0) {
                    this.showAttributes[type].show = true;
                } else {
                    if (category === "mouseover") {
                        this.showAttributes[type].show = true;
                    } else if (category === "mouseleave") {
                        this.showAttributes[type].show = false;
                    } else {
                        this.showAttributes[type].show = this.showAttributes[
                            type
                        ].show
                            ? false
                            : true;
                    }
                }

                if (category === "click") {
                    this.showAttributes[type].flag = this.showAttributes[type]
                        .show
                        ? 1
                        : 0;
                }
            }
        },

        columnName(text) {
            return text.name.replace(/(?:_)/g, " ");
        },

        filter() {
            let data = $.param(this.fields);
            let flag = true;

            if(this.fields.report_type == 'file_wise_bank_account' && this.fields.file_id.length == 0)
            {
                flag  = false;
            }
            if(this.fields.report_type === 'export_challan_vs_invoice')
            {
                if(this.fields.date_type === 1 && !this.fields.year)
                {
                    $.notify("Please select year","error");
                    return;
                }
                if(this.fields.date_type === 2 && !this.fields.from_month && !this.fields.to_month)
                {
                    $.notify("Please select month","error");
                    return;
                }
                if(this.fields.date_type === 3 && !this.fields.from_date && !this.fields.to_date)
                {
                    $.notify("Please select date","error");
                    return;
                }
            }
            if (flag) {
                this.reportShow = true;
                this.$router.push({
                    name: "filterCommercialManagementReport",
                    params: { report_type: data },
                });
            }
        },
        poInvLog() {
            var today = moment().format('YYYY-MM-DD');
            this.logInfo.loader = false;
            this.log_fields.from_date = this.fields.from_date;
            this.log_fields.to_date = this.fields.to_date;
            this.log_fields.last_run_date = this.fields.from_date;
            this.log_fields.from_log_date = this.fields.from_date;
            this.log_fields.to_log_date = today;
            let data = this.$refs.Report.getData.data;
            let poData = Object.values(data.po_confirm_data.PO.data);
            this.log_fields.po_ids = poData.map(item => item.po_id);
            // BL Stage
            let blPoData = Object.values(data.details_data.invoice_bl_stage_data)
                .map(item => item.po_id);

            // RIM Stage
            let rimPoData = Object.values(data.details_data.received_rim_stage_data)
                .flatMap(item => item.po_data.map(p => p.po_id));

            // Merge arrays correctly
            this.log_fields.bl_po_ids = [...blPoData, ...rimPoData];
            this.logInfo.data = [];
            $("#logViewModal").modal('show');

        },
        logFilter() {
            let self = this;
            this.logInfo.loader = true;
            this.logInfo.data = [];
            axios
                .post("/commercial/management-reports/po_invoice_log", self.log_fields)
                .then((response) => {
                    self.resultData = [];
                    if (response.data.type === "success") {
                        self.logInfo.data = response.data.values;
                        setTimeout(function () {
                            self.logInfo.loader = false;
                        }, 500);
                    } else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        //On Change Report Type Show Available Columns Checked According to Report Types
        reportChange(report_type) {
            this.reportShow = false;
            this.fields.report_type = report_type;
            this.fields.unit_id="";
            this.fields.buyers=[];
            this.fields.units=[];
            this.fields.banks=[];
            this.fields.files=[];
            this.fields.file_id=[];
            this.fields.bank_id=[];


            if(this.static_layout_reports.includes(this.fields.report_type))
            {
                this.columnSection = false;
            }

            if((['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped','import_payment_history','fund_position_forecasting_report']).includes(this.fields.report_type))
            {
                this.fields.date_type = 1;
                this.fields.from_date = this.attributes.from_date;
                this.fields.to_date   = this.attributes.to_date;
            }

            if(this.fields.report_type === 'overdue_monitoring')
            {
                this.fields.to_date   = this.attributes.current_date;
            }

            if(['monthly_receivable_payable', 'fund_position_forecasting_report'].includes(this.fields.report_type))
            {
                this.fields.from_date = moment().startOf('month').format('YYYY-MM-DD');
                this.fields.to_date = moment().add(2, 'months').endOf('month').format('YYYY-MM-DD');

            }
            if(this.fields.report_type === 'export_challan_vs_invoice')
            {
                this.fields.type = 1;
                this.fields.unit_type = 1;
                this.fields.year = moment().format('YYYY');

            }

            setTimeout(() => {
                this.fields.month = this.attributes.current_month;
                this.filter();
            }, 500);


        },
        setFromDate() {
            if (this.fields.from_date) {
                this.fields.to_date = moment(moment(this.fields.from_date).add(1, 'M').format('YYYY-MM-DD')).subtract(1,'d').format('YYYY-MM-DD');;
            }
        },
        setToDate() {
            if (this.fields.from_date && this.fields.to_date) {
                if (Date.parse(this.fields.to_date) < Date.parse(this.fields.from_date)) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                    this.setFromDate();
                }
            }
        },


        formatDate(input) {
            var datePart = input.match(/\d+/g),
                year = datePart[0], // get only two digits
                month = datePart[1],
                day = datePart[2];
            console.log(month + "/" + day + "/" + year);
            return month + "/" + day + "/" + year;
        },
        onSearchSupplier(search, loading) {
            if(search.length > 0)
            {
                loading(true);
                axios
                    .get(
                        `/commercial/reports/supplier-list/oracle?search_text=${search}`
                    )
                    .then((response) => {
                        this.suppliers = [];
                        this.suppliers = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
            }

        },

        onSearchFile(search, loading) {
            loading(true);
            let type = "eoracle";
            if (
                this.fields.report_type === "import_bill_due_monitoring" ||
                this.fields.report_type === "import_bill_due_summary" ||
                this.fields.report_type === "bank_advise_monitoring" ||
                this.fields.report_type === "fund_position_summary"
            ) {
                type = "ioracle";
            } else if (
                this.fields.report_type === "dad_transaction" ||
                this.fields.report_type === "btb_certificate" ||
                this.fields.report_type === "Shipping_Guarantee_Submission"
            ) {
                type = "erp";
            }
            axios
                .get(
                    `/commercial/reports/file-list/${type}?search_text=${search}`
                )
                .then((response) => {
                    this.files = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },
        select_btb_lc() {
            this.fields.btb=[];
            if (this.fields.file_no) {
                // loading(true);
                axios
                    .get(
                        `/commercial/reports/btb-list/${this.fields.file_no}`
                    )
                    .then((response) => {
                        this.btb = response.data;
                        this.dialog = true;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        // loading(false);
                    });
            }
        },

    },

    mounted() {
        this.fields.month = this.attributes.current_month;
        if (this.attributes.input.report_type !== undefined && this.attributes.input.report_type !== "") {
            this.fields.report_type = this.attributes.input.report_type;
            // this.reportChange(this.fields.report_type);
        } else {
            this.fields.report_type = this.getType[0]["value"];
            // this.reportChange(this.fields.report_type);
        }
        if((['monthly_plan','monthly_receivable_as_per_plan','receivable_vs_shipped','monthly_receivable_payable','fund_position_forecasting_report']).includes(this.fields.report_type))
        {
            this.fields.date_type = this.attributes.input.date_type ? this.attributes.input.date_type : 1;
            this.fields.from_date = this.attributes.input.from_date ? this.attributes.input.from_date : this.attributes.from_date;
            this.fields.to_date   = this.attributes.input.to_date ? this.attributes.input.to_date : this.attributes.to_date;
            if(['monthly_receivable_as_per_plan','monthly_receivable_payable','fund_position_forecasting_report'].includes(this.fields.report_type))
            {
                this.reportChange(this.fields.report_type);
            }
        }
        if(this.fields.report_type === 'export_challan_vs_invoice')
        {
            this.fields.type = this.attributes.input.type ? this.attributes.input.type : 1;
            this.fields.unit_type = this.attributes.input.unit_type ? this.attributes.input.unit_type : 1;
            this.fields.unit_id = this.attributes.input.unit_id ? this.attributes.input.unit_id : null;
            this.fields.buyers = this.attributes.input.buyers ? this.attributes.input.buyers : [];
            this.fields.date_type = this.attributes.input.date_type ? this.attributes.input.date_type : null;
            if(this.attributes.input.year)
            {
                this.fields.year = this.attributes.input.year;
            }
            if(this.attributes.input.from_month && this.attributes.input.to_month)
            {
                this.fields.from_month = this.attributes.input.from_month;
                this.fields.to_month = this.attributes.input.to_month;
            }
            if(this.attributes.input.from_date && this.attributes.input.to_date)
            {
                this.fields.from_date = this.attributes.input.from_date;
                this.fields.to_date = this.attributes.input.to_date;
            }
            this.filter();
        }

        if(this.fields.report_type === 'overdue_monitoring')
        {
            this.fields.to_date   = this.attributes.input.to_date ? this.attributes.input.to_date : this.attributes.current_date;
        }
    },
};
</script>
<style scoped>
.custom-control-label {
    min-width: 45px;
}
.sidepanel {
    width: auto;
    position: absolute;
    z-index: 1;
    height: auto;
    top: 0;
    left: 0;
    display: inline-block;
}
.form-control {
    height: 28px;
}
.custom-control {
    padding-top: 4px;
}
.report-top-section {
    border-right: 1px solid #ccc;
}
.input-col {
    z-index: 0;
}
.z-index-1 {
    z-index: 1;
}
.z-index-2 {
    z-index: 2;
}
.z-index-3 {
    z-index: 3;
}
.column_section_content {
    height: 355px;
    overflow: auto;
    width: auto;
}
.scolumn_section_content {
    height: 278px;
    overflow: auto;
    width: auto;
}
.v-expansion-panel-header {
    background: white;
    border: 1px solid #ccc;
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 10px;
}
.form-group.required label::after {
    content: "*";
    color: red;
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
#pills-tab li{
    min-width: 220px;
}
#pills-tab li a{
    text-align: center;
}
.second-head th{
    background: white;
    position: sticky;
    top: 32px;
    box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
    color: #000;
    z-index: 1;
}
.table-warning td{
    border: 1px solid #d8d8d8;
    background-color: #f7f3cb;
}
.table-success > td {
    background-color: #e1f3e9;
    border: 1px solid #d8d8d8;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}
.amount-head{
    position: absolute;
    top: -2px;
    left: 1px !important;
    height: 15px;
    width: 30px;
    background: white;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}
</style>

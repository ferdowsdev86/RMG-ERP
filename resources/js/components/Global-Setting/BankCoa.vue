<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem"><i class="las la-plus-circle"></i> Add
                        New</button>
                </div>
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-10">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button"
                                        class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                            :key="show_per_page_index" class="dropdown-item"
                                            @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable"
                                    class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input"
                                        v-model.trim="options.request.search" autofocus
                                        placeholder="Type here to search..." />
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
                                </div>
                            </div>
                        </div>
                        <br />
                        <template>
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="table-container">
                                        <table class="table table-bordered table-sm" id="app-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center table-title"
                                                        v-for="(column, index) in options.columns" v-if="column.isVisible"
                                                        :key="index">
                                                        {{ column.title }}


                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="options.loader">
                                                    <tr>
                                                        <td :colspan="options.columns.length">
                                                            <div class="d-flex justify-content-center">
                                                                <div class="spinner-border"
                                                                    style="width: 3rem; height: 3rem;" role="status">
                                                                    <span class="sr-only">Loading...</span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index"
                                                    :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="`text-align:${column.textAlign}`"
                                                        v-for="(column, column_index) in options.columns"
                                                        :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'bank_charge_acc'">
                                                                {{ row.bank_charge_acc ? '['+attributes.coa[row.bank_charge_acc]?.code+'] '+attributes.coa[row.bank_charge_acc]?.name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'import_ledger_head'">
                                                                <div class="d-flex">
                                                                    <ul style="margin:0;">
                                                                        <li><b>LC Charge:</b>{{ row.lc_charge_acc_id ? '['+attributes.coa[row.lc_charge_acc_id]?.code+'] '+attributes.coa[row.lc_charge_acc_id]?.name : '' }}</li>
                                                                        <li><b>UPAS:</b>{{ row.upas_acc_id ? '['+attributes.coa[row.upas_acc_id]?.code+'] '+attributes.coa[row.upas_acc_id]?.name : '' }}</li>
                                                                        <li><b>UPAS Interest:</b>{{ row.upas_int_acc_id ? '['+attributes.coa[row.upas_int_acc_id]?.code+'] '+attributes.coa[row.upas_int_acc_id]?.name : '' }}</li>
                                                                        <li><b>UPAS Interest Payable:</b>{{ row.upas_int_payable_acc_id ? '['+attributes.coa[row.upas_int_payable_acc_id]?.code+'] '+attributes.coa[row.upas_int_payable_acc_id]?.name : '' }}</li>
                                                                    </ul>
                                                                    <ul style="margin:0 20px;">
                                                                        <li><b>LC Commission (%):</b>{{ row.lc_commission }}</li>
                                                                        <li><b>Acceptance Commission (%):</b>{{ row.acceptance_commission }}</li>
                                                                        <li><b>Minimum Charge (BDT):</b>{{ row.min_charge }}</li>
                                                                    </ul>
                                                                </div>
                                                            </template>
                                                            <template v-else-if="column.key === 'export_ledger_head'">
                                                                <div class="d-flex">
                                                                    <ul style="margin: 0;">
                                                                        <li><b>Discount Loan:</b>{{ row.discount_acc_id ? '['+attributes.coa[row.discount_acc_id]?.code+'] '+attributes.coa[row.discount_acc_id]?.name : '' }}</li>
                                                                        <li><b>Discount Interest:</b>{{ row.discount_int_acc_id ? '['+attributes.coa[row.discount_int_acc_id]?.code+'] '+attributes.coa[row.discount_int_acc_id]?.name : '' }}</li>
                                                                        <li><b>RF Loan:</b>{{ row.rf_acc_id ? '['+attributes.coa[row.rf_acc_id]?.code+'] '+attributes.coa[row.rf_acc_id]?.name : '' }}</li>
                                                                        <li><b>Central Fund:</b>{{ row.cf_acc_id ? '['+attributes.coa[row.cf_acc_id]?.code+'] '+attributes.coa[row.cf_acc_id]?.name : '' }}</li>
                                                                        <li><b>FCC:</b>{{ row.fcc_acc_id ? '['+attributes.coa[row.fcc_acc_id]?.code+'] '+attributes.coa[row.fcc_acc_id]?.name : '' }}</li>
                                                                        <li><b>EPP:</b>{{ row.epp_acc_id ? '['+attributes.coa[row.epp_acc_id]?.code+'] '+attributes.coa[row.epp_acc_id]?.name : '' }}</li>
                                                                        <li><b>Cash Security:</b>{{ row.cash_security_acc_id ? '['+attributes.coa[row.cash_security_acc_id]?.code+'] '+attributes.coa[row.cash_security_acc_id]?.name : '' }}</li>
                                                                    </ul>
                                                                </div>
                                                            </template>
                                                            <template v-else-if="column.key === 'stl_ledger_head'">
                                                                <div class="d-flex">
                                                                    <ul style="margin:0;">
                                                                        <li><b>STL:</b>{{ row.stl_acc_id ? '['+attributes.coa[row.stl_acc_id]?.code+'] '+attributes.coa[row.stl_acc_id]?.name : '' }}</li>
                                                                        <li><b>STL Interest:</b>{{ row.stl_interest_acc_id ? '['+attributes.coa[row.stl_interest_acc_id]?.code+'] '+attributes.coa[row.stl_interest_acc_id]?.name : '' }}</li>
                                                                        <li><b>STL Interest Payable:</b>{{ row.stl_interest_payable_acc_id ? '['+attributes.coa[row.stl_interest_payable_acc_id]?.code+'] '+attributes.coa[row.stl_interest_payable_acc_id]?.name : '' }}</li>
                                                                    </ul>
                                                                </div>
                                                            </template>
                                                            <template v-else-if="column.key === 'ltl_ledger_head'">
                                                                <div class="d-flex">
                                                                    <ul style="margin:0;">
                                                                        <li><b>LTL:</b>{{ row.ltl_acc_id ? '['+attributes.coa[row.ltl_acc_id]?.code+'] '+attributes.coa[row.ltl_acc_id]?.name : '' }}</li>
                                                                        <li><b>LTL Interest:</b>{{ row.ltl_interest_acc_id ? '['+attributes.coa[row.ltl_interest_acc_id]?.code+'] '+attributes.coa[row.ltl_interest_acc_id]?.name : '' }}</li>
                                                                        <li><b>LTL Interest Payable:</b>{{ row.ltl_interest_payable_acc_id ? '['+attributes.coa[row.ltl_interest_payable_acc_id]?.code+'] '+attributes.coa[row.ltl_interest_payable_acc_id]?.name : '' }}</li>
                                                                    </ul>
                                                                </div>
                                                            </template>
                                                            <template v-else-if="column.key === 'fdr_ledger_head'">
                                                                <div class="d-flex">
                                                                    <ul style="margin:0;">
                                                                        <li><b>FDR:</b>{{ row.fdr_acc_id ? '['+attributes.coa[row.fdr_acc_id]?.code+'] '+attributes.coa[row.fdr_acc_id]?.name : '' }}</li>
                                                                        <li><b>FDR Interest Receivable:</b>{{ row.fdr_int_rcvbl_acc_id ? '['+attributes.coa[row.fdr_int_rcvbl_acc_id]?.code+'] '+attributes.coa[row.fdr_int_rcvbl_acc_id]?.name : '' }}</li>
                                                                        <li><b>FDR Interest Income:</b>{{ row.fdr_int_income_acc_id ? '['+attributes.coa[row.fdr_int_income_acc_id]?.code+'] '+attributes.coa[row.fdr_int_income_acc_id]?.name : '' }}</li>
                                                                        <li><b>Advance Income Tax:</b>{{ row.fdr_ait_acc_id ? '['+attributes.coa[row.fdr_ait_acc_id]?.code+'] '+attributes.coa[row.fdr_ait_acc_id]?.name : '' }}</li>
                                                                    </ul>
                                                                </div>
                                                            </template>
                                                            <template v-else-if="column.key === 'lease_ledger_head'">
                                                                <div class="d-flex">
                                                                    <ul style="margin:0;">
                                                                        <li><b>Lease:</b>{{ row.lease_acc_id ? '['+attributes.coa[row.lease_acc_id]?.code+'] '+attributes.coa[row.lease_acc_id]?.name : '' }}</li>
                                                                        <li><b>Lease Expense:</b>{{ row.int_exp_acc_id ? '['+attributes.coa[row.int_exp_acc_id]?.code+'] '+attributes.coa[row.int_exp_acc_id]?.name : '' }}</li>
                                                                        <li><b>Interest On Lease Liability:</b>{{ row.int_lease_finance_acc_id ? '['+attributes.coa[row.int_lease_finance_acc_id]?.code+'] '+attributes.coa[row.int_lease_finance_acc_id]?.name : '' }}</li>
                                                                        <li><b>Interest Lease Payable:</b>{{ row.int_lease_pbl_acc_id ? '['+attributes.coa[row.int_lease_pbl_acc_id]?.code+'] '+attributes.coa[row.int_lease_pbl_acc_id]?.name : '' }}</li>
                                                                    </ul>
                                                                </div>
                                                            </template>
                                                            <template v-else-if="column.key === 'salry_ledger_head'">
                                                                <div class="d-flex">
                                                                    <ul style="margin:0;">
                                                                        <li><b>Iftar Bill:</b>{{ row.iftar_bill_acc_id ? '['+attributes.coa[row.iftar_bill_acc_id]?.code+'] '+attributes.coa[row.iftar_bill_acc_id]?.name : '' }}</li>
                                                                        <li><b>Dinner Bill:</b>{{ row.dinner_bill_acc_id ? '['+attributes.coa[row.dinner_bill_acc_id]?.code+'] '+attributes.coa[row.dinner_bill_acc_id]?.name : '' }}</li>
                                                                        <li><b>Tiffin Bill:</b>{{ row.tiffin_bill_acc_id ? '['+attributes.coa[row.tiffin_bill_acc_id]?.code+'] '+attributes.coa[row.tiffin_bill_acc_id]?.name : '' }}</li>
                                                                        <li><b>Production Incentive:</b>{{ row.production_incentive_acc_id ? '['+attributes.coa[row.production_incentive_acc_id]?.code+'] '+attributes.coa[row.production_incentive_acc_id]?.name : '' }}</li>
                                                                    </ul>
                                                                    <ul style="margin:0 20px;">
                                                                        <li><b>Attendance Bonus:</b>{{ row.attendance_bonus_acc_id ? '['+attributes.coa[row.attendance_bonus_acc_id]?.code+'] '+attributes.coa[row.attendance_bonus_acc_id]?.name : '' }}</li>
                                                                        <li><b>Salary for MKT:</b>{{ row.salary_mkt_acc_id ? '['+attributes.coa[row.salary_mkt_acc_id]?.code+'] '+attributes.coa[row.salary_mkt_acc_id]?.name : '' }}</li>
                                                                        <li><b>Salary for Admin:</b>{{ row.salary_admin_acc_id ? '['+attributes.coa[row.salary_admin_acc_id]?.code+'] '+attributes.coa[row.salary_admin_acc_id]?.name : '' }}</li>
                                                                        <li><b>Salary for Factory:</b>{{ row.salary_factory_acc_id ? '['+attributes.coa[row.salary_factory_acc_id]?.code+'] '+attributes.coa[row.salary_factory_acc_id]?.name : '' }}</li>
                                                                    </ul>
                                                                    <ul style="margin:0;">
                                                                        <li><b>OT:</b>{{ row.ot_acc_id ? '['+attributes.coa[row.ot_acc_id]?.code+'] '+attributes.coa[row.ot_acc_id]?.name : '' }}</li>
                                                                        <li><b>Wages:</b>{{ row.wages_acc_id ? '['+attributes.coa[row.wages_acc_id]?.code+'] '+attributes.coa[row.wages_acc_id]?.name : '' }}</li>

                                                                    </ul>
                                                                </div>
                                                            </template>
                                                            <!-- <template v-if="column.key === 'fdr_acc_id'">
                                                                {{ row.fdr_acc_id ? '['+attributes.coa[row.fdr_acc_id].code+'] '+attributes.coa[row.fdr_acc_id].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'fdr_int_rcvbl_acc_id'">
                                                                {{ row.fdr_int_rcvbl_acc_id ? '['+attributes.coa[row.fdr_int_rcvbl_acc_id].code+'] '+attributes.coa[row.fdr_int_rcvbl_acc_id].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'fdr_int_income_acc_id'">
                                                                {{ row.fdr_int_income_acc_id ? '['+attributes.coa[row.fdr_int_income_acc_id].code+'] '+attributes.coa[row.fdr_int_income_acc_id].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'fdr_ait_acc_id'">
                                                                {{ row.fdr_ait_acc_id ? '['+attributes.coa[row.fdr_ait_acc_id].code+'] '+attributes.coa[row.fdr_ait_acc_id].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'bank_charge_acc'">
                                                                {{ row.bank_charge_acc ? '['+attributes.coa[row.bank_charge_acc].code+'] '+attributes.coa[row.bank_charge_acc].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'lease_acc_id'">
                                                                {{ row.lease_acc_id ? '['+attributes.coa[row.lease_acc_id].code+'] '+attributes.coa[row.lease_acc_id].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'upas_int_payable_acc'">
                                                                {{ row.upas_int_payable_acc_id ? '['+attributes.coa[row.upas_int_payable_acc_id].code+'] '+attributes.coa[row.upas_int_payable_acc_id].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'int_exp_acc_id'">
                                                                {{ row.int_exp_acc_id ? '['+attributes.coa[row.int_exp_acc_id].code+'] '+attributes.coa[row.int_exp_acc_id].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'int_lease_finance_acc_id'">
                                                                {{ row.int_lease_finance_acc_id ? '['+attributes.coa[row.int_lease_finance_acc_id].code+'] '+attributes.coa[row.int_lease_finance_acc_id].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'int_lease_pbl_acc_id'">
                                                                {{ row.int_lease_pbl_acc_id ? '['+attributes.coa[row.int_lease_pbl_acc_id].code+'] '+attributes.coa[row.int_lease_pbl_acc_id].name : '' }}
                                                            </template>
                                                            <template v-else-if="column.key === 'epp_acc_id'">
                                                                {{ row.epp_acc_id ? '['+attributes.coa[row.epp_acc_id].code+'] '+attributes.coa[row.epp_acc_id].name : '' }}
                                                            </template> -->
                                                            <template v-else>
                                                                {{ row[column.key] }}
                                                            </template>

                                                        </template>
                                                        <template v-else-if="column.type === 'link'">
                                                            <a :href="column.url">{{ row[column.key] }}</a>
                                                        </template>
                                                        <template v-else-if="column.type === 'object'">
                                                            {{ column.modifier(row[column.key], row) }}
                                                        </template>

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="true" title="Action"
                                                                    @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">

                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editItem(row, options.responseData.indexOf(row))"><i
                                                                            class="ace-icon fa fa-pencil bigger-120"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>

                                                                </div>
                                                            </div>
                                                            <!-- </center> -->
                                                        </template>
                                                        <template v-else-if="column.type === 'custom-html'">
                                                            <span :class="column.className"
                                                                v-html="column.modifier(row[column.key], row)"></span>
                                                        </template>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row row-pagination pt-3" v-if="options.loader === false">
                                <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                                    <nav aria-label="Page navigation example">
                                        <ul class="pagination justify-content-end">
                                            <li class="page-item"
                                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.first)"> <i
                                                        class="las la-angle-double-left"></i> First </a>
                                            </li>
                                            <li class="page-item"
                                                :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                                    title="Previous">
                                                    <i class="las la-angle-left"></i>
                                                </a>
                                            </li>

                                            <template
                                                v-for="(pagination, pagination_index) in options.links.pagination_links">
                                                <li class="page-item"
                                                    :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                    <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                        {{ pagination.label }}
                                                    </a>
                                                </li>
                                            </template>

                                            <li class="page-item"
                                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" title="Next"
                                                    @click.prevent="getListData(options.links.next)">
                                                    <i class="las la-angle-right"></i>
                                                </a>
                                            </li>
                                            <li class="page-item"
                                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                <a class="page-link" @click.prevent="getListData(options.links.last)"> Last
                                                    <i class="las la-angle-double-right"></i> </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>


                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- start :: modal -->
        <div id="right_modal_item" v-if="dialog"  role="dialog" aria-labelledby="right_modal_item" class="modal right fade show"
            aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-8 p-0  d-flex">
                            <a class="view prev_btn-job float-left" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal"
                                data-placement="top" title="" data-original-title="Back">
                                <i class="las la-chevron-right"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize font-weight-bold" id="modal-title-right"> {{ modalTitle }} </h5>
                        </div>
                        <div class="col-md-4 text-right p-0">

                            <button type="button" id="splTrackDone"
                                class="btn btn-primary btn-sm text-white" @click="save()"><i
                                    v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else
                                    class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update'
                                    }}</button>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.unit_id"
                                                    :options="Object.values(attributes.units)" label="hr_unit_short_name"
                                                    :reduce="(unit) => unit.hr_unit_id" id="unit_id"
                                                    placeholder="Select Please">
                                                </v-select>
                                                <label for="unit_id">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.bank_id" :options="attributes.banks"
                                                    label="bank_name" :reduce="(bank) => bank.id" id="bank_id"
                                                    placeholder="Select Please">
                                                </v-select>
                                                <label for="bank_id">Bank</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group has-float-label">
                                                <v-select v-model="fields.bank_charge_acc"
                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                    placeholder="Select Account...">
                                                </v-select>
                                                <label for="bank_charge_acc">Bank Charge</label>
                                            </div>
                                        </div>
                                        <!--Start::Import Ledger Head-->
                                        <div class="col-md-8">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Import Ledger Head</h5>
                                                    <div class="row pb-3" style="display: grid; grid-template-columns: repeat(2, 1fr);">
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.lc_charge_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="lc_charge_acc_id">LC Charge</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.upas_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="upas_acc_id">UPAS</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.upas_int_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="upas_int_acc_id">UPAS Interest</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.upas_int_payable_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="upas_int_payable_acc_id">UPAS Interest Payable</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" v-model="fields.lc_commission" id="lc_commission" class="form-control text-right">
                                                                <label for="lc_commission">LC Commission (%)</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" v-model="fields.acceptance_commission" id="acceptance_commission" class="form-control text-right">
                                                                <label for="acceptance_commission">Acceptance Commission (%)</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" v-model="fields.min_charge" id="min_charge" class="form-control text-right">
                                                                <label for="min_charge">Minimum Charge (BDT)</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--End::Import Ledger Head-->
                                        <!--Start::Export Ledger Head-->
                                        <div class="col-md-4">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Export Ledger Head</h5>
                                                    <div class="row pb-3" style="display: grid; grid-template-columns: repeat(1, 1fr);">
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.discount_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="discount_acc_id">Discount Loan</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.discount_int_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="discount_int_acc_id">Discount Interest</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.rf_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="rf_acc_id">RF Loan</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.cf_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="cf_acc_id">Central Fund</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.fcc_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="fcc_acc_id">FCC</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.epp_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="fdr_ait_acc_id">EPP</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.cash_security_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="cash_security_acc_id">Cash Security (STL)</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--End::Export Ledger Head-->

                                        <!--Start::STL Ledger Head-->
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">STL Ledger Head</h5>
                                                    <div class="row pb-3" style="display: grid; grid-template-columns: repeat(1, 1fr);">
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.stl_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="stl_acc_id">STL</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.stl_interest_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="stl_interest_acc_id">STL Interest</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.stl_interest_payable_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="stl_interest_payable_acc_id">STL Interest Payable</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       <!--END::STL Ledger Head-->

                                        <!--Start::LTL Ledger Head-->
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">LTL Ledger Head</h5>
                                                    <div class="row pb-3" style="display: grid; grid-template-columns: repeat(1, 1fr);">
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.ltl_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="ltl_acc_id">LTL</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.ltl_interest_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="ltl_interest_acc_id">LTL Interest</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.ltl_interest_payable_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="ltl_interest_payable_acc_id">LTL Interest Payable</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       <!--END::LTL Ledger Head-->

                                        <!-- Start :: FDR Ledger Head-->
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">FDR Ledger Head</h5>
                                                    <div class="row pb-3" style="display: grid; grid-template-columns: repeat(1, 1fr);">
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.fdr_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="fdr_acc_id">FDR</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.fdr_int_rcvbl_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="fdr_int_rcvbl_acc_id">FDR Interest Receivable</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.fdr_int_income_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="fdr_int_income_acc_id">FDR Interest Income</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.fdr_ait_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="fdr_ait_acc_id">Advance Income Tax</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End :: FDR Ledger Head-->

                                        <!-- Start :: Lease Ledger Head-->
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Lease Ledger Head</h5>
                                                    <div class="row pb-3" style="display: grid; grid-template-columns: repeat(1, 1fr);">
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.lease_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="lease_acc_id">Lease</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.int_exp_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="int_exp_acc_id">Interest Expense</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.int_lease_finance_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="int_lease_finance_acc_id">Interest On Lease Liability</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.int_lease_pbl_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="int_lease_pbl_acc_id">Interest Lease Payable</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End :: Lease Ledger Head-->

                                        <!-- Start :: Salary Ledger Head-->
                                        <div class="col-md-12">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Salary Ledger Head</h5>
                                                    <div class="row pb-3" style="display: grid; grid-template-columns: repeat(3, 1fr);">
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.iftar_bill_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="iftar_bill_acc_id">Iftar</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.dinner_bill_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="dinner_bill_acc_id">Dinner</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.tiffin_bill_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="tiffin_bill_acc_id">Tiffin</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.production_incentive_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="production_incentive_acc_id">Production Incentive</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.attendance_bonus_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="attendance_bonus_acc_id">Attendance Bonus</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.salary_mkt_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="salary_mkt_acc_id">Salary For MKT</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.salary_admin_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="salary_admin_acc_id">Salary For Admin</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.salary_factory_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="salary_factory_acc_id">Salary For Factory</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.ot_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="ot_acc_id">OT</label>
                                                            </div>
                                                        </div>
                                                        <div class="col">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.wages_acc_id"
                                                                    :options="Object.values(attributes.chart_of_accounts)" label="value"
                                                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                                                    placeholder="Select Account...">
                                                                </v-select>
                                                                <label for="wages_acc_id">Wages</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End :: Lease Ledger Head-->
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- end :: modal -->

        >

    </div><!-- /.page-content -->
</template>

<script>
import moment from 'moment';
export default {
    name: "BankCoa",
    data() {
        return {
            btnLoader: false,
            dialog: false,
            viewModal: false,
            modalType: 'Add',
            modalTitle: '',

            fields: {},
            editIndex: '',

            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/bank-coa-list",
            options: {
                loader: false,
                title: "Custom Datatable",
                responseData: [],
                columns: [
                    {
                        title: "SL",
                        type: "sl",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },

                    {
                        title: "Bank",
                        type: "text",
                        key: "bank_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "hr_unit_short_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Bank Charge",
                        type: "text",
                        key: "bank_charge_acc",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Import Ledger Head",
                        type: "text",
                        key: "import_ledger_head",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Export Ledger Head",
                        type: "text",
                        key: "export_ledger_head",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "STL Ledger Head",
                        type: "text",
                        key: "stl_ledger_head",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "LTL Ledger Head",
                        type: "text",
                        key: "ltl_ledger_head",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "FDR Ledger Head",
                        type: "text",
                        key: "fdr_ledger_head",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Lease Ledger Head",
                        type: "text",
                        key: "lease_ledger_head",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },
                    {
                        title: "Salary Ledger Head",
                        type: "text",
                        key: "salry_ledger_head",
                        isVisible: true,
                        orderable: true,
                        textAlign: 'center'
                    },

                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign: 'center'
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 20,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                },
                exports: {
                    csv: "",
                    excel: "",
                    pdf: "",
                    print: "",
                },
                filter: {},
            },
        };
    },
    props: ['attributes'],
    mounted() {
        this.getListData();
    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            this.getListData();
        },
    },

    methods: {
        //Start::DataTable
        async getListData(url) {
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                .then((res) => {
                    this.options.responseData = res.data.data;
                    this.options.links = res.data.links;
                    this.options.meta = res.data.meta;
                    this.options.loader = false;
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData();
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        resetColumnHide() {
            this.options.columns.map((item) => {
                return (item.isVisible = true);
            });
        },
        async exportData(url, type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request),
            };

            if (type === "print") {
                this.printFunction(url + "&q=" + JSON.stringify(params));
            } else {
                window.open(url + "&q=" + JSON.stringify(params), "_blank");
            }
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    if (keyIndex === "status") {
                        this.options.filter[keyIndex] = 1;
                    } else {
                        this.options.filter[keyIndex] = "";
                    }
                }
            }
        },
        orderable(column) {
            if (this.defaultOrder === "") {
                this.defaultOrder = "desc";
                this.setOrderable(column.key, this.defaultOrder);
            } else if (this.defaultOrder === "desc") {
                this.defaultOrder = "asc";
                this.setOrderable(column.key, this.defaultOrder);
            } else {
                this.defaultOrder = "";
                this.setOrderable(column.key, this.defaultOrder);
            }
        },
        openDropDown(row_index) {
            this.closeAction();
            this.$nextTick(function () {
                let e = event;
                $("#open-dropdown-" + row_index).css({ left: e.pageX - 0, top: e.pageY - 300 });
            });

            document.getElementById("open-dropdown-" + row_index).classList.toggle("show");
        },
        closeAction() {
            let dropdownCollection = document.getElementsByClassName("dropdown-menu-right");
            for (let i = 0; i < dropdownCollection.length; ++i) {cf_acc_id
                let item = dropdownCollection[i];
                item.classList.remove("show");
            }
        },
        //End::DataTable

        addItem() {
            this.fields = {
                id: "",
                bank_id: null,
                unit_id: null,
                lc_charge_acc_id: null,
                upas_acc_id: null,
                upas_int_acc_id: null,
                upas_int_payable_acc_id: null,
                upas_expense_acc_id: null,
                rf_acc_id: null,
                discount_acc_id: null,
                discount_int_acc_id: null,
                cf_acc_id: null,
                stl_acc_id: null,
                stl_interest_acc_id: null,
                stl_interest_payable_acc_id: null,
                ltl_acc_id: null,
                ltl_interest_acc_id: null,
                ltl_interest_payable_acc_id: null,
                fdr_acc_id: null,
                fdr_int_rcvbl_acc_id: null,
                fdr_int_income_acc_id: null,
                fdr_ait_acc_id: null,
                bank_charge_acc: null,
                lease_acc_id: null,
                int_exp_acc_id: null,
                int_lease_finance_acc_id: null,
                int_lease_pbl_acc_id: null,
                lc_commission: null,
                acceptance_commission: null,
                min_charge: null,
                epp_acc_id:null,
                iftar_bill_acc_id:null,
                dinner_bill_acc_id:null,
                tiffin_bill_acc_id:null,
                production_incentive_acc_id:null,
                attendance_bonus_acc_id:null,
                salary_mkt_acc_id:null,
                salary_admin_acc_id:null,
                salary_factory_acc_id:null,
                ot_acc_id:null,
                wages_acc_id:null
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Bank COA`;
            this.editIndex = '';
        },


        save() {
            this.btnLoader = true;
            // if (!this.fields.bank_id) {
            //     $.notify('Please select bank', 'error');
            //     this.btnLoader = false;

            // } else if (!this.fields.unit_id) {
            //     $.notify('Please select Unit', 'error');
            //     this.btnLoader = false;

            // } else if (!this.fields.upas_acc_id) {
            //     $.notify('Please select UPAS', 'error');
            //     this.btnLoader = false;

            // } else if (!this.fields.upas_int_acc_id) {
            //     $.notify('Please select UPAS Interest', 'error');
            //     this.btnLoader = false;
            // } else {
                axios.post('bank-coa', this.fields)
                    .then(res => {
                        this.btnLoader = false;
                        $.notify(res.data.message, res.data.status);
                        this.dialog = false;
                        this.getListData();
                    })
                    .catch(err => {
                        console.log(err);
                    });
            // }
        },
        editItem(data) {
            this.fields = {
                id: data.id,
                bank_id: parseInt(data.bank_id),
                unit_id: parseInt(data.unit_id),
                lc_charge_acc_id: data.lc_charge_acc_id ? parseInt(data.lc_charge_acc_id) : null,
                upas_acc_id: parseInt(data.upas_acc_id),
                upas_int_acc_id: parseInt(data.upas_int_acc_id),
                upas_int_payable_acc_id: data.upas_int_payable_acc_id ? parseInt(data.upas_int_payable_acc_id) : null,
                cf_acc_id: data.cf_acc_id ? parseInt(data.cf_acc_id) : null,
                fcc_acc_id: data.fcc_acc_id ? parseInt(data.fcc_acc_id) : null,
                epp_acc_id: data.epp_acc_id ? parseInt(data.epp_acc_id) : null,
                rf_acc_id: data.rf_acc_id ? parseInt(data.rf_acc_id) : null,
                discount_acc_id: data.discount_acc_id ? parseInt(data.discount_acc_id) : null,
                discount_int_acc_id: data.discount_int_acc_id ? parseInt(data.discount_int_acc_id) : null,
                upas_expense_acc_id: data.upas_expense_acc_id ? parseInt(data.upas_expense_acc_id) : null,
                stl_acc_id: data.stl_acc_id ? parseInt(data.stl_acc_id) : null,
                stl_interest_acc_id: data.stl_interest_acc_id ? parseInt(data.stl_interest_acc_id) : null,
                stl_interest_payable_acc_id: data.stl_interest_payable_acc_id ? parseInt(data.stl_interest_payable_acc_id) : null,
                ltl_acc_id: data.ltl_acc_id ? parseInt(data.ltl_acc_id) : null,
                ltl_interest_acc_id: data.ltl_interest_acc_id ? parseInt(data.ltl_interest_acc_id) : null,
                ltl_interest_payable_acc_id: data.ltl_interest_payable_acc_id ? parseInt(data.ltl_interest_payable_acc_id) : null,
                fdr_acc_id: data.fdr_acc_id ? parseInt(data.fdr_acc_id) : null,
                fdr_int_rcvbl_acc_id: data.fdr_int_rcvbl_acc_id ? parseInt(data.fdr_int_rcvbl_acc_id) : null,
                fdr_int_income_acc_id: data.fdr_int_income_acc_id ? parseInt(data.fdr_int_income_acc_id) : null,
                fdr_ait_acc_id: data.fdr_ait_acc_id ? parseInt(data.fdr_ait_acc_id) : null,
                bank_charge_acc: data.bank_charge_acc ? parseInt(data.bank_charge_acc) : null,
                lease_acc_id: data.lease_acc_id ? parseInt(data.lease_acc_id) : null,
                int_exp_acc_id: data.int_exp_acc_id ? parseInt(data.int_exp_acc_id) : null,
                int_lease_finance_acc_id: data.int_lease_finance_acc_id ? parseInt(data.int_lease_finance_acc_id) : null,
                int_lease_pbl_acc_id: data.int_lease_pbl_acc_id ? parseInt(data.int_lease_pbl_acc_id) : null,
                lc_commission: data.lc_commission,
                acceptance_commission: data.acceptance_commission,
                min_charge: data.min_charge,
                iftar_bill_acc_id:data.iftar_bill_acc_id ? parseInt(data.iftar_bill_acc_id) : null,
                dinner_bill_acc_id:data.dinner_bill_acc_id ? parseInt(data.dinner_bill_acc_id) : null,
                tiffin_bill_acc_id:data.tiffin_bill_acc_id ? parseInt(data.tiffin_bill_acc_id) : null,
                production_incentive_acc_id:data.production_incentive_acc_id ? parseInt(data.production_incentive_acc_id) : null,
                attendance_bonus_acc_id:data.attendance_bonus_acc_id ? parseInt(data.attendance_bonus_acc_id) : null,
                salary_mkt_acc_id:data.salary_mkt_acc_id ? parseInt(data.salary_mkt_acc_id) : null,
                salary_admin_acc_id:data.salary_admin_acc_id ? parseInt(data.salary_admin_acc_id) : null,
                salary_factory_acc_id:data.salary_factory_acc_id ? parseInt(data.salary_factory_acc_id) : null,
                ot_acc_id:data.ot_acc_id ? parseInt(data.ot_acc_id) : null,
                wages_acc_id:data.wages_acc_id ? parseInt(data.wages_acc_id) : null,
            };
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Bank COA`;
        },

    }
};
</script>

<style scoped>
.report-header {
    display: none;
}

.wd100 {
    width: 100px !important;
}

.form-control {
    height: 35px !important;
}

.form-group label {
    color: black !important;
}

.vs__search {
    height: 20px !important;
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

.modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
}

.modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
    z-index: 99999;
}

#amendment_section td {
    vertical-align: middle !important;
}

#amendment_section th,
#charge_section td {
    vertical-align: baseline !important;
}

.cancel_section {
    border: 1px solid #eee;
}

.cursor-pointer {
    cursor: pointer;
}

.font12 {
    font-size: 12px !important;
}

.v-data-table>.v-data-table__wrapper>table>tbody>tr>td,
.v-data-table>.v-data-table__wrapper>table>tfoot>tr>td,
.v-data-table>.v-data-table__wrapper>table>thead>tr>td {
    font-size: 12px !important;
}

.delete_title {
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}

.action-btn::after {
    display: none !important;
}

.card {
    z-index: 0;
    border: none;
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    word-wrap: break-word;
    background-color: #fff;
    background-clip: border-box;
    border-radius: 0.25rem;
}

.card-body {
    flex: 1 1 auto;
    min-height: 1px;
    padding-top: 20px !important;
    padding-bottom: 0px !important;
}

.bordered {
    border: 1px #ccc solid;
}

.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}

.form-group {
    margin-bottom: 0px !important;
}

.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-2 p {
    margin-left: 10px !important;
    font-family: "Z003";
    font-size: 20px !important;
}

.br-2 {
    border-right: 3px solid #000;
    margin-top: 5px;
}

.fixed-a4-height {
    height: 800px !important;
    min-height: 800px !important;
}

.icon-input {
    position: relative;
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

.sticky-head {
    position: sticky;
    top: 0;
    background: #fff;
}

.table-title {
    background-color: #089bab;
    color: #ffffff;
}

.per_page {
    border: 1px solid #089bab;
}

.has-search {
    margin-bottom: -5px !important;
}

.has-search .form-control-feedback {
    position: absolute;
    width: 25px;
    height: 25px;
    pointer-events: none;
    color: #aaa;
    background: white;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 5px;
    margin-left: 2px;
    border-radius: 50%;
}

.has-search .form-control-clear {
    position: relative;
    /*z-index: 2;*/
    display: block;
    width: 27.375rem;
    height: 0;
    text-align: center;
    pointer-events: none;
    color: #aaa;
}

.search-input {
    border-radius: 5px !important;
    padding-left: 30px !important;
}

#per-page-dropdown:hover {
    background-color: #089bab !important;
    color: #ffffff !important;
}

.scroll {
    height: 140px;
    width: 100%;
    overflow-y: auto;
}

.scroll:active::-webkit-scrollbar-thumb,
.scroll:focus::-webkit-scrollbar-thumb,
.scroll:hover::-webkit-scrollbar-thumb {
    visibility: visible;
}

.scroll::-webkit-scrollbar-thumb {
    background-color: darkgrey;
    visibility: hidden;
}

.scroll::-webkit-scrollbar {
    width: 4px;
    height: 4px;
}

.row-pagination {
    margin-top: 0px;
}

.dropdown-button-menu {
    left: -50px !important;
}

/*Scrollable and fixed column table*/
.table-container {
    width: 100%;
    height: 550px;
    overflow: scroll;
}

table#app-table th,
table#app-table td {
    white-space: nowrap;
}

table#app-table tr th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
    /* background: #089bab; */
}

table#app-table td:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 10;
    background: #fff;
}

table#app-table tr th {
    position: sticky;
    top: 0;
    z-index: 10;
    background: #089bab;
}

.custom-label-warning {
    background: orange !important;
    color: #fff !important;
}

.custom-label-success {
    background: #2fa360 !important;
    color: #fff !important;
}
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: #9c0000;
    padding: 0px 5px;
    color: white;
}
ul {
    list-style:none;
    text-align: left;
}
</style>

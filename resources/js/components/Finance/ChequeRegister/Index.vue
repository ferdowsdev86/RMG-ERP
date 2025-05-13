<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row filter-form-custom-container">
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <v-select multiple
                                    :options="attributes.units"
                                    label="hr_unit_short_name" placeholder="Select Please"
                                    id="unit_id" :reduce="(unit) => unit.hr_unit_id"
                                    v-model="options.filter.unit_id"
                                ></v-select>
                                <label for="unit_id">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <v-select multiple
                                    :options="attributes.banks"
                                    label="bank" placeholder="Select Please"
                                    id="bank_id" :reduce="(bank) => bank.id"
                                    v-model="options.filter.bank_id"
                                ></v-select>
                                <label for="bank_id">Bank</label>
                            </div>
                        </div>

                        <div class="col-md-3 pb-0">
                            <div class="form-group has-required has-float-label">
                                <label>Create Date</label>
                                <div class="custom-input-div">
                                    <input class="form-control float-right" id="from_create_date" type="date" v-model.lazy="options.filter.from_create_date" style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                    <input class="form-control float-right" id="to_create_date" type="date"  v-model.lazy="options.filter.to_create_date" style="height: 28px !important;margin-top: 5px;"  />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-required has-float-label">
                                <label>Cheque Date</label>
                                <div class="custom-input-div">
                                    <input class="form-control float-right" id="from_date" type="date" v-model.lazy="options.filter.from_date" style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                    <input class="form-control float-right" id="to_date" type="date"  v-model.lazy="options.filter.to_date" style="height: 28px !important;margin-top: 5px;"  />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <input type="text" id="journal_code" v-model="options.filter.journal_code" class="form-control">
                                <label for="journal_code">Journal No</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3 filter-form-custom-container">
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <input type="text" id="cheque_no" v-model="options.filter.cheque_no" class="form-control">
                                <label for="cheque_no">Cheque No</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <input type="text" id="cheque_amount" v-model="options.filter.cheque_amount" class="form-control">
                                <label for="cheque_amount">Cheque Amount</label>
                            </div>
                        </div>
                        <div class="col-md-1 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" id="tax_amount" v-model="options.filter.tax_amount" class="form-control">
                                <label for="tax_amount">Tax Amount</label>
                            </div>
                        </div>
                        <div class="col-md-1 pr-0">
                            <div class="form-group has-float-label">
                                <input type="text" id="vat_amount" v-model="options.filter.vat_amount" class="form-control">
                                <label for="vat_amount">VAT Amount</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <v-select multiple
                                    :options="attributes.cheque_written_users"
                                    label="name" placeholder="Select Please"
                                    id="created_by" :reduce="(users) => users.id"
                                    v-model="options.filter.created_by"
                                ></v-select>
                                <label for="created_by">Prepared By</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <v-select
                                    :options="chequeTypes"
                                    label="key" placeholder="Select Please" id="cheque_type" :reduce="(t) => t.value"
                                    v-model="options.filter.type"
                                ></v-select>
                                <label for="cheque_type">Cheque Type</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <input type="text" id="narration" v-model="options.filter.narration" class="form-control">
                                <label for="narration">Narration</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-sm-12 col-md-6">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                                <div id="filter-button-div"></div>
                            </div>
                            <a :href="`${this.dataUrl}?${queryString}&excel=download`" target="_blank"
                                class="btn btn-success btn-sm ml-2">
                                <i class="las la-file-excel"></i> Excel
                            </a>
                            <a :href="`${this.dataUrl}?${queryString}&pdf=download`" target="_blank"
                                class="btn btn-danger btn-sm ml-2">
                                <i class="las la-file-pdf"></i> Pdf
                            </a>
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            
                        </div>

                        <div class="col-sm-12 col-md-6 custom-section-bottom-mobile" style="display: flex;justify-content: end;align-items: baseline;">

                            <div class="form-group mr-3">
                                <button type="button" class="btn btn-sm btn-success mr-3 text-white" v-if="approvalData.ids.length" @click="changeApprovalStatus(1)"><i class="fa fa-check-circle"></i> Approve All <span class="badge badge-light">{{ approvalData.ids.length }}</span></button>
                                <button type="button" class="btn btn-sm btn-danger text-white" v-if="approvalData.ids.length" @click="changeApprovalStatus(2)"><i class="fa fa-times-circle"></i> Reject All <span class="badge badge-light">{{ approvalData.ids.length }}</span></button>
                            </div>
                            <div class="form-group mr-3">
                                <button class="btn btn-primary btn-sm" @click="addCashCheque">
                                    <i class="las la-plus-circle"></i> New Cash Cheque
                                </button>
                            </div>
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                <!--<span class="fa fa-times form-control-clear"></span>-->
                            </div>
                            
                        </div>
                    </div>
                    <br/>
                    <template>
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="table-container">
                                    <table class="table table-bordered table-sm" id="app-table">
                                        <thead>
                                            <tr>
                                                <th v-if="attributes.cheque_approve" class="text-center">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                        <label class="custom-control-label" for="select_all"></label>
                                                    </div>
                                                </th>
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                    {{ column.title }}
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                <td v-if="attributes.cheque_approve" :key="row_index+'_checkbox'" class="text-center">
                                                    <div class="custom-control custom-checkbox" v-if="parseInt(row.approval_status) === 0">
                                                        <input type="checkbox" class="custom-control-input" :id="`select_all_${row.id}`" @change="select_single_item()" v-model="approvalData.ids" :value="row.id">
                                                        <label class="custom-control-label" :for="`select_all_${row.id}`"></label>
                                                    </div>
                                                </td>
                                                <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(row_index) + parseInt(1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'bank'">
                                                            <span v-html="row.bank_account.bank_name+' (A/C No.: '+row.bank_account.number+')'"></span>
                                                        </template>
                                                        <template v-else-if="column.key === 'unit'">
                                                           {{ row.bank_account.unit.hr_unit_short_name }}
                                                        </template>
                                                        <template v-else-if="column.key === 'prepared_by'">
                                                           {{ row.creator.name }}
                                                        </template>
                                                        <template v-else-if="column.key === 'is_journal'">
                                                            <template v-if="row.json_journal">
                                                                <label v-for="(jc, jci) in JSON.parse(row.json_journal)" :key="jci">
                                                                    <a class="text-primary" @click="journalView(jc.entry_id)">{{ jc.code }}</a>, &nbsp;&nbsp;
                                                                </label>
                                                            </template>
                                                            <a v-else-if="row.entry_id" class="text-primary" @click="journalView(row.entry.id)">{{ row.entry.code }}</a>
                                                        </template>
                                                        <template v-else-if="column.key === 'created_at'">
                                                           {{ dateFormat(row.created_at) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'supplier'">
                                                            <template v-if="!row.beneficiary && !row.subject_id">
                                                                <span>CASH</span>
                                                            </template>
                                                            <template v-else>
                                                                <template v-if="row.beneficiary">
                                                                    {{ row.beneficiary }}
                                                                </template>
                                                               <template v-else>
                                                                <span v-if="(row.subject_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ row.subject?.sup_name }}</span>
                                                                <span v-else-if="(row.subject_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ row.subject?.name  }}</span>
                                                                <span v-else-if="(row.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ row.subject?.ship_company_name }}</span>
                                                                <span v-else-if="(row.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ row.subject?.name }}</span>
                                                                <span v-else-if="(row.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ row.subject?.company_name }}</span>
                                                                <span v-else-if="(row.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ row.subject?.agent_name }}</span>
                                                                <span v-else-if="(row.subject_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Accounts-BankAccount'">{{ row.subject?.bank_name }}</span>
                                                                <span v-else>{{ row.subject.name }}</span>
                                                               </template>
                                                            </template>
                                                        </template>
                                                        <template v-else-if="column.key === 'cheque_book_no'">
                                                            {{ row.cheque_book_page.cheque_book.book_number }}
                                                        </template>
                                                        <template v-else-if="column.key === 'cheque_book_page_no'">
                                                            {{ row.cheque_book_page.page_number }}
                                                        </template>
                                                        <template v-else-if="column.key === 'cheque_date'">
                                                            {{ dateFormat(row.cheque_date) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'amount'">
                                                           <span style="float:right !important;"> {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.amount) }}</span>
                                                        </template>
                                                        <template v-else-if="column.key === 'tax'">
                                                           <span style="float:right !important;"> {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.tax) }}</span>
                                                        </template>
                                                        <template v-else-if="column.key === 'vat'">
                                                           <span style="float:right !important;"> {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.vat) }}</span>
                                                        </template>
                                                        <template v-else-if="column.key === 'type'">
                                                            <template v-if="row.type === 'cash'">
                                                                <span class="badge badge-primary"> CASH</span>
                                                            </template>
                                                            <template v-else>
                                                                <span class="badge badge-success">A/C PAYEE</span>
                                                            </template>
                                                        </template>
                                                        <template v-else-if="column.key === 'status'">
                                                            <template v-if="parseInt(row.cheque_book_page.print_status) === 1 && parseInt(row.cheque_book_page.is_damaged) === 0">
                                                                <span class="badge badge-primary"><i class="fa fa-print" aria-hidden="true"></i> Printed</span>
                                                            </template>
                                                            <template v-else-if="parseInt(row.cheque_book_page.print_status) === 1 && parseInt(row.cheque_book_page.is_damaged) === 1">
                                                                <span class="badge badge-danger"><i class="fa fa-exclamation-triangle"></i>Damaged</span>
                                                            </template>
                                                            <template v-else>
                                                                <span class="badge badge-warning"><i class="fa fa-clock-o" aria-hidden="true"></i> Pending</span>
                                                            </template>
                                                        </template>
                                                        <template v-else-if="column.key === 'approval_status'">
                                                            <template v-if="parseInt(row.approval_status) === 1">
                                                                <span class="badge badge-success" :title="row.approver_remarks">Approved</span>
                                                            </template>
                                                            <template v-else-if="parseInt(row.approval_status) === 2">
                                                                <span class="badge badge-danger" :title="row.approver_remarks">Reject</span>
                                                            </template>
                                                            <template v-else>
                                                                <span class="badge badge-warning">Pending</span>
                                                            </template>
                                                        </template>
                                                        <template v-else>
                                                            <template v-if="column.hasTooltip != undefined && column.hasTooltip == true">
                                                                <span data-bs-toggle="tooltip" data-bs-placement="bottom" :data-bs-original-title="row[column.key]" :title="row[column.key]">{{ row[column.key] }}</span>
                                                            </template>
                                                            <template v-else>
                                                                {{ row[column.key] }}
                                                            </template>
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
                                                            <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                <i class="las la-cog icon-action action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-button-menu">
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewItem(row)"><i class="ace-icon fa fa-eye text-primary bigger-120"></i> <span class="text-black">View</span>
                                                                </a>
                                                                <a v-if="parseInt(row.cheque_book_page.print_status) === 1 && parseInt(row.cheque_book_page.is_damaged) !== 1" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="damageItem(row)"><i class="fa fa-exclamation-triangle text-danger bigger-120"></i> <span class="text-black">Damage</span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <!-- </center> -->
                                                    </template>
                                                    <template v-else-if="column.type === 'custom-html'">
                                                        <span :class="column.className" v-html="column.modifier(row[column.key], row)"></span>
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
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.first)"> <i class="las la-angle-double-left"></i> First </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.prev)" title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                            <li class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                    {{ pagination.label }}
                                                </a>
                                            </li>
                                        </template>

                                        <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" title="Next" @click.prevent="getListData(options.links.next)">
                                                <i class="las la-angle-right"></i>
                                            </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.last)"> Last <i class="las la-angle-double-right"></i> </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>

                    </template>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="cashChequeModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-md right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i class="fa fa-plus-square"></i> Register Cash Cheque </h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="card" style="z-index: 9 !important">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <label for="cheque_date">Create Voucher</label>
                                                <div class="custom-input-div" style="justify-content: flex-start !important;">
                                                    <input type="radio" v-model="fields.is_journal" id="is_journal_1" value="1"> Yes
                                                    <input type="radio" v-model="fields.is_journal" id="is_journal_2" value="2" class="ml-2"> No
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="date" v-model="fields.cheque_date" class="form-control text-right" id="cheque_date">
                                                <label for="cheque_date">Date</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select
                                                    :options="chequeTypes"
                                                    label="key" placeholder="Select Please" id="cheque_type" :reduce="(t) => t.value"
                                                    v-model="fields.type"
                                                ></v-select>
                                                <label for="cheque_date">Type</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.bank_account_id" :options="attributes.banks" label="bank"
                                                 :reduce="(bank) => bank.id" id="bank_account_id" @input="getChequeNumber" placeholder="Select Please">
                                                </v-select>
                                                <label for="bank_account_id">Bank</label>
                                            </div>
                                            <label class="font-weight-bold" v-html="cheque_number"></label>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.amount" class="form-control text-right" min="1" id="amount">
                                                <label for="amount">Withdraw Amount</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label">
                                                <input type="number" v-model="fields.vat" class="form-control text-right" min="0" id="amount">
                                                <label for="amount">Vat</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label">
                                                <input type="number" v-model="fields.tax" class="form-control text-right" min="0" id="amount">
                                                <label for="amount">Tax</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="fields.beneficiary" class="form-control">
                                                <label :for="'beneficiary'">Beneficiary Name</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group has-float-label has-required">
                                                <textarea v-model="fields.remarks" class="form-control" min="1" style="height:120px !important;" id="remarks"></textarea>
                                                <label for="remarks">Remarks</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row pt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="cashChequeModal = false"><i class="las la-times"></i> Close</button>
                                        <button type="button" class="btn btn-sm btn-success mr-2"  @click="saveCashCheque(1)" :disabled="btnDisable"><i v-if="btnLoader && cashChequeBtn === 1" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Save & Print</button>
                                        <button type="button" class="btn btn-sm btn-primary"  @click="saveCashCheque(2)" :disabled="btnDisable"><i v-if="btnLoader && cashChequeBtn === 2" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Save Only</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i class="las la-file-invoice"></i> {{ modalTitle }} </h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="row mb-5" v-if="parseInt(viewData.cheque_book_page.print_status) === 0" >
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label">
                                            <template v-if="chequeDateEditMode">
                                                <input type="date" v-model="cheque_date" class="form-control" id="cheque_date" />
                                            </template>
                                            <template v-else>
                                                <input type="text" v-model="cheque_date" class="form-control" id="cheque_date" readonly />
                                            </template>

                                            <label for="cheque_date">Date {{ chequeDateEditMode ? '(mm/dd/yyyy)' :'' }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" title="Close" class="btn btn-sm btn-danger mr-3" v-if="chequeDateEditMode" @click="chequeDateEditMode = !chequeDateEditMode"><i class="fa fa-window-close"></i></button>
                                        <button type="button" v-if="!chequeDateEditMode" title="Edit" class="btn btn-sm btn-primary" @click="chequeDateEditMode = !chequeDateEditMode"><i class="fa fa-edit"></i></button>
                                        <button type="button" v-else title="Update" class="btn btn-sm btn-success" @click="chequeDateUpdate"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-check-square"></i></button>
                                    </div>
                                </div>
                                <div class="card" style="z-index: 9 !important">
                                    <div style="width:190mm;height:89mm;border:1px solid #bbb;position: relative;font-weight: bold;" id="printArea">
                                        <div style="position: absolute;top: 22mm;left: 16mm;font-size: 12px;border-top: 1px solid black;border-bottom: 1px solid black;rotate: -35deg;font-weight: bold;" v-if="viewData.type == 'cheque'">A/C PAYEE</div>
                                        <div style="position: absolute;top: 18mm;right: 16mm;letter-spacing: 4.3mm;font-size: 12px;font-weight: bold;">{{ chequeDateFormat(viewData.cheque_date) }}</div>
                                        <div style="position: absolute;top: 33mm;left: 30mm;text-transform: uppercase;font-size: 12px;font-weight: bold;">
                                            <template v-if="!viewData.beneficiary && !viewData.subject_id">
                                                <span style="font-size: 12px;font-weight: bold;">
                                                    {{ 'CASH' }}
                                                </span>
                                            </template>
                                            <template v-else>
                                                <template v-if="viewData.beneficiary">
                                                    <span style="font-size: 12px;">{{ viewData.beneficiary }}</span>
                                                </template>
                                                <template v-else>
                                                    <span style="font-size: 12px;" v-if="(viewData.subject_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ viewData.subject?.sup_name }}</span>
                                                    <span style="font-size: 12px;" v-else-if="(viewData.subject_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ viewData.subject?.name  }}</span>
                                                    <span style="font-size: 12px;" v-else-if="(viewData.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ viewData.subject?.ship_company_name }}</span>
                                                    <span style="font-size: 12px;" v-else-if="(viewData.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ viewData.subject?.name }}</span>
                                                    <span style="font-size: 12px;" v-else-if="(viewData.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ viewData.subject?.company_name }}</span>
                                                    <span style="font-size: 12px;" v-else-if="(viewData.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ viewData.subject?.agent_name }}</span>
                                                    <span style="font-size: 12px;" v-else-if="(viewData.subject_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Accounts-BankAccount'">{{ viewData.subject?.bank_name }}</span>
                                                    <span style="font-size: 12px;" v-else>{{ viewData.subject.name }}</span>
                                                </template>
                                            </template>

                                        </div>
                                        <div style="position: absolute;top: 40mm;left: 45mm;width:80mm;text-transform: uppercase;font-size: 12px;line-height: 20px;font-weight: bold;">
                                           {{ convertNumberToWords(parseFloat(viewData.amount).toFixed(2),'BDT')}} ONLY
                                        </div>
                                        <div style="position: absolute;top: 43mm;right: 30mm;font-size: 14px;"><span style="font-weight: bold;"> </span><span style="font-weight: bold;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(viewData.amount) }}</span></div>
                                        <div style="position: absolute;top: 54mm;left: 85mm;font-size: 10px;text-align: center;">
                                            <p style="margin: 10px 0 10mm 0;padding:0;font-size: 10px;font-weight: bold;">
                                                {{ viewData.bank_account.bank_name == 'Premier Bank Ltd.' && viewData.bank_account.unit?.hr_unit_id == 20 ? 'FOR' : '' }}
                                                {{ viewData.bank_account.name }}
                                            </p>
                                            <p style="margin: 0;padding:0;font-size: 10px;font-weight: bold;">
                                                {{ viewData.bank_account.bank_name == 'Premier Bank Ltd.' && viewData.bank_account.unit?.hr_unit_id == 20 ? 'Authorised' : 'Authorized' }} Signature
                                            </p>
                                        </div>
                                        <div style="position: absolute;top: 54mm;left: 140mm;font-size: 10px;text-align: center;">
                                            <p style="margin: 10px 0 10mm 0;padding:0;font-size: 10px;font-weight: bold;">
                                                {{ viewData.bank_account.bank_name == 'Premier Bank Ltd.' && viewData.bank_account.unit?.hr_unit_id == 20 ? 'FOR' : '' }}
                                                {{ viewData.bank_account.name }}
                                            </p>
                                            <p style="margin: 0;padding:0;font-size: 10px;font-weight: bold;">
                                                {{ viewData.bank_account.bank_name == 'Premier Bank Ltd.' && viewData.bank_account.unit?.hr_unit_id == 20 ? 'Authorised' : 'Authorized' }} 
                                                Signature
                                            </p>
                                        </div>
                                        <div id="print-text" v-if="parseInt(viewData.cheque_book_page.print_status) === 1 && parseInt(viewData.cheque_book_page.is_damaged) === 0">PRINTED</div>
                                        <div id="damage-text" v-if="parseInt(viewData.cheque_book_page.is_damaged) === 1">DAMAGED</div>
                                    </div>
                                </div>
                                <div class="row pt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                        <button v-if="parseInt(viewData.cheque_book_page.print_status) === 0" type="button" id="splTrackDone"
                                         class="btn btn-primary btn-sm text-white" @click="printCheque()">
                                           <i class="las la-print"></i> Print</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="confirmDialog" tabindex="-1"  role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-md right-modal-width">
                <div class="modal-content">

                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center py-5">
                                    <h4 class="font-weight-bold text-black">Are you sure you want to void the check on page {{ viewData.cheque_book_page.page_number }} of this checkbook and replace it with a new page?</h4>

                                </div>
                                <div class="col-md-12">
                                    <div class="form-group has-float-label has-required">
                                        <textarea v-model="damage_reason" class="form-control" @input="btnDisable = damage_reason.length > 0 ? false : true" style="height:120px !important;"></textarea>
                                        <label>Damage Reason</label>
                                    </div><br>
                                    <div class="form-group">
                                        <input type='checkbox' v-model="reuse" id="reuse_check">
                                        <label for="reuse_check">Reuse</label>
                                    </div>
                                </div>
                                <div class="col-12 text-right py-5">
                                    <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                            data-original-title="Back" class="btn btn-danger btn-sm" @click="confirmDialog = false"><i class="fa fa-window-close"></i> Close</button>

                        <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" :disabled="btnDisable"
                            data-original-title="Back" class="btn btn-success btn-sm"
                            @click="changeChequeDamageStatus()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-check-square"></i> Yes, Please Proceed</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="newChequeBookPage" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-md">
                <div class="modal-content">
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 text-center py-5">
                                        <h4 class="font-weight-bold text-black">Your cheque book new page no is {{ newChequeBookPageNo }}</h4>
                                    </div>
                                    <div class="col-12 text-center pb-5">
                                        <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                               data-original-title="Back" class="btn btn-danger btn-sm" @click="newChequeBookPage = false"><i class="fa fa-window-close"></i> Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Start :: All Approval/Reject Modal -->
        <div id="splTrack-modal" v-if="approvalStatusChangeModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center pt-3">
                                    <h4 class="m-0 text-dark font-weight-bold">Are you sure to {{ approvalData.status == 1 ? 'approve' : 'reject' }} {{ approvalData.ids.length }} cheques?</h4>
                                    <h5 class="text-dark font-weight-bold">You won't be able to revert this!</h5>
                                </div>
                                <div class="col-12 pt-3">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <textarea class="form-control" row="5" v-model="approvalData.comment" id="comment" style="height: 100px !important"></textarea>
                                        <label for="comment">Comment</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 d-flex justify-content-between py-5">
                                <button type="button"
                                class="btn btn-danger btn-sm text-white" @click="approvalStatusChangeModal = false"><i class="fa fa-times"></i> Close</button>
                                <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back"
                                class="btn btn-success btn-sm text-white" :disabled="approvalStatusBtnDisable" @click="changeSelectedBillApprovalStatus">
                                <i v-if="approvalStatusBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Yes, Proceed</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- End :: All Approval/Reject Modal -->

        <PaymentJournal v-if="paymentJournalModal" :item="journal_data" :entry_ids="entry_ids" :vat_tax="vat_tax_journal_data" @hideModal="paymentJournalModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import PaymentJournal from "./../../Bill-Booking/PaymentJournal.vue";
export default {
    name:'ChequeRegister',
    components:{PaymentJournal},
    data() {
        return {
            btnLoader:false,
            btnDisable:true,
            dialog: false,
            printForm: false,
            damageForm: false,
            confirmDialog: false,
            chequeDateEditMode: false,
            newChequeBookPage: false,
            cashChequeModal: false,
            cashChequeBtn:1,
            newChequeBookPageNo:'',

            paymentJournalModal:false,
            journal_data:{},
            vat_tax_journal_data:{},
            entry_ids: [],

            damage_reason:'',
            reuse:'',
            modalType:'Print',
            modalTitle:'',
            cheque_date:'',
            fields:{},
            files: [],
            consignments: [],
            viewData:{},
            errors:{},
            types:[{key:'Vehicle',value:1},{key:'Supplier',value:2}],
            editIndex:'',
            cheque_number: '',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/accounting/cheque-register-data",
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
                        textAlign:'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: 'unit',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Bank",
                        type: "text",
                        key: 'bank',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Benificiary",
                        type: "text",
                        key: "supplier",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Book No.",
                        type: "text",
                        key: "cheque_book_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Cheque No.",
                        type: "text",
                        key: "cheque_book_page_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Issue Date",
                        type: "text",
                        key: "cheque_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Amount (BDT)",
                        type: "text",
                        key: "amount",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "TAX (BDT)",
                        type: "text",
                        key: "tax",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "VAT (BDT)",
                        type: "text",
                        key: "vat",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Cheque Type",
                        type: "text",
                        key: "type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Print Status",
                        type: "text",
                        key: "status",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Approval Status",
                        type: "text",
                        key: "approval_status",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Narration",
                        type: "text",
                        key: "narration",
                        isVisible: true,
                        orderable: false,
                        textAlign:'left',
                        hasTooltip: true
                    },
                    {
                        title: "Prepared By",
                        type: "text",
                        key: "prepared_by",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Generate At",
                        type: "text",
                        key: "created_at",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Journal",
                        type: "text",
                        key: "is_journal",
                        isVisible: true,
                        orderable: false,
                        textAlign:'left'
                    },
                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign:'center'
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
                filter: {
                    unit_id:[],
                    bank_id:[],
                    from_date:'',
                    to_date:'',
                    from_create_date:'',
                    to_create_date:'',
                    type:'',
                    cheque_no:'',
                    cheque_amount: '',
                    narration:'',
                    created_by: []
                },
            },
            chequeTypes:[{key:'Cash',value:'cash'},{key:'A/C Payee',value:'cheque'}],
            selectAll:false,
            approvalStatusBtnDisable:false,
            approvalStatusBtnLoader:false,
            approvalStatusChangeModal:false,
            approvalData:{
                ids:[],
                status:'',
                comment:''
            },
        };
    },
    props: ['attributes'],
    mounted() {
        this.getListData();

    },
    computed: {
        queryString() {
            // Merge the request and filter options
            const params = new URLSearchParams({
            ...this.options.request,
            ...this.options.filter
            });

            return params.toString(); // Generate query string
        }
    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {

            clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    this.getListData();
                }, 700);
        },
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.bank_id": function () {
            this.getListData();
        },
        "options.filter.created_by": function () {
            this.getListData();
        },
        "options.filter.type": function () {
            this.getListData();
        },
        "options.filter.cheque_no": function () {
            this.getListData();
        },
        "options.filter.cheque_amount": function () {
            this.getListData();
        },
        "options.filter.narration": function () {
            this.getListData();
        },
        "options.filter.tax_amount": function () {
            this.getListData();
        },
        "options.filter.vat_amount": function () {
            this.getListData();
        },
        "options.filter.journal_code": function () {
            this.getListData();
        },
        "options.filter.to_date": function () {
            if (this.options.filter.from_date && this.options.filter.to_date) {
                if (Date.parse(this.options.filter.from_date) > Date.parse(this.options.filter.to_date)) {
                    $.notify("The to date must be greater than or equal from date", "error");
                    this.options.filter.to_date = this.options.filter.from_date;
                } else {
                    this.getListData();
                }
            }
        },
        "options.filter.to_create_date": function () {
            if (this.options.filter.from_create_date && this.options.filter.to_create_date) {
                if (Date.parse(this.options.filter.from_create_date) > Date.parse(this.options.filter.to_create_date)) {
                    $.notify("The cheque create to date must be greater than or equal cheque create from date", "error");
                    this.options.filter.to_create_date = this.options.filter.from_create_date;
                } else {
                    this.getListData();
                }
            }
        },

    },

    methods: {
        journalView(data){
            this.entry_ids = [data];
            this.vat_tax_journal_data = 0;
            this.paymentJournalModal = true;
            this.journal_data = data;
        },
        getChequeNumber(){
            this.cheque_number = "<i class='fa fa-spin fa-spinner'></i>";
            axios.get('/accounting/get-cheque-number/'+this.fields.bank_account_id)
                .then((res) => {
                    this.cheque_number = 'Cheque Number: '+ (res.data ? res.data : 'Not Found');
                    console.log(this.cheque_number);
                })
                .catch((err) => {
                    console.log(err);
                });
        },
        changeApprovalStatus(status)
            {
                this.approvalData.status = status;
                this.approvalStatusChangeModal = true;
            },
        select_all()
        {
            this.selectAll = !this.selectAll;
            this.approvalData.ids = [];
            if(this.selectAll && this.options.responseData.length > 0)
            {
                this.approvalData.ids = this.options.responseData.filter(item => parseInt(item.approval_status) == 0).map(item => item.id);
            }
        },
        select_single_item()
        {
            this.selectAll = this.approvalData.ids.length === this.options.responseData.length ? true : false;
        },
        changeSelectedBillApprovalStatus()
            {
                if(this.approvalStatusBtnDisable)
                {
                    return;
                }
                this.approvalStatusBtnDisable = true;
                this.approvalStatusBtnLoader = true;
                axios.post("/accounting/cheque-register/change-approval-status",this.approvalData)
                .then((response) => {
                    this.approvalStatusBtnLoader = false;
                    this.approvalStatusBtnDisable = false;
                    $.notify(response.data.message,response.data.status);
                    if (response.data.status === 'success') {
                        this.getListData();
                        this.selectAll = false;
                        this.approvalStatusChangeModal = false;
                        this.approvalData={
                            ids:[],
                            status:'',
                            comment:''
                        };

                    }

                });
            },
        //Start::DataTable
        async getListData(url) {
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                .then((res) => {
                    console.log(res);
                    console.log(res.data.entry);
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
                    if (keyIndex === "unit_id") {
                        this.options.filter[keyIndex] = [];
                    }else if (keyIndex === "bank_id") {
                        this.options.filter[keyIndex] = [];
                    } else {
                        this.options.filter[keyIndex] = "";
                    }
                }
            }
            this.getListData();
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
            for (let i = 0; i < dropdownCollection.length; ++i) {
                let item = dropdownCollection[i];
                item.classList.remove("show");
            }
        },
        //End::DataTable
        addCashCheque()
        {
            this.btnLoader=false;
            this.btnDisable=false;
            this.fields = {
                id:'',
                cheque_date:'',
                type:'',
                bank_account_id:'',
                amount:'',
                beneficiary:'',
                vat:'',
                tax:'',
                remarks:'',
                is_journal:'1'
            };
            this.cashChequeModal = true;
        },
        async saveCashCheque(type)
        {
            this.cashChequeBtn = parseInt(type);
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.cheque_date)
            {
                $.notify("Cheque date is required");
                flag = true;
            }
            if(!this.fields.type)
            {
                $.notify("Cheque type is required");
                flag = true;
            }
            if(!this.fields.bank_account_id)
            {
                $.notify("Bank is required");
                flag = true;
            }
            if(!this.fields.amount || parseFloat(this.fields.amount) <= 0)
            {
                $.notify("Withdraw amount is required");
                flag = true;
            }
            if(!flag)
            {
                this.btnDisable = true;
                this.btnLoader = true;
                await axios.post('cheque-register',this.fields)
                .then(res => {
                    this.btnLoader = false;
                    this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.cheque_number = "";
                        if(type === 1)
                        {
                            this.viewItem(res.data.value);
                        }
                        this.cashChequeModal = false;
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }
        },
        viewItem(data){
            console.log(data);
            this.viewData = {};
            this.viewData = {...data};
            this.dialog = true;
            this.chequeDateEditMode= false;
            this.newChequeBookPage= false;
            this.newChequeBookPageNo='';
            this.printForm = true;
            this.cheque_date = data.cheque_date;
            this.modalType = 'Print';
            this.modalTitle = `Cheque Page NO. ${data.cheque_book_page.page_number}`;
        },
        damageItem(data){
            this.viewData = {};
            this.viewData = {...data};
            this.confirmDialog = true;
            this.btnDisable = true;
            this.btnLoader = false;
        },
        async changeChequeDamageStatus()
        {
            if(this.btnDisable)
            {
                return;
            }
            try {
                this.btnDisable = true;
                this.btnLoader = true;
                await axios.post('cheque-damage-status-update',{id:this.viewData.id,cheque_book_page_id:this.viewData.cheque_book_page.id,damage_reason:this.damage_reason,reuse:this.reuse})
                .then(res => {
                    this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.confirmDialog=false;
                        this.newChequeBookPageNo = res.data.page_no;
                        this.newChequeBookPage = true;
                        this.damage_reason = "";
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            } catch (error) {
                console.log(error);
            } finally {
                this.btnDisable = false;
            }

        },
        chequeDateUpdate()
        {
            if(this.cheque_date)
            {
                const currentDate = new Date();
                const chequeDate = new Date(this.cheque_date);
                if (chequeDate.setHours(0, 0, 0, 0) < currentDate.setHours(0, 0, 0, 0)) {
                    $.notify("Please select the current date or a date in the future.","error");
                } else {
                    this.btnLoader = true;
                    axios.post('cheque-date-update',{id:this.viewData.id,cheque_date:this.cheque_date})
                    .then(res => {
                        this.btnLoader = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.viewData.cheque_date =  this.cheque_date;
                            this.chequeDateEditMode = false;
                        }
                    })
                    .catch(err=>{
                        console.log(err);
                    });
                }
            }
        },

        printCheque()
        {
            axios.post('cheque-print-status-update',{cheque_book_page_id:this.viewData.cheque_book_page.id})
                .then(res => {
                    if(res.data.status === 'success')
                    {
                        this.viewData.cheque_date = this.cheque_date;
                        this.viewData.cheque_book_page.print_status = 1;
                        var base_url = window.location.origin;
                        var print = new SimplePrint({
                            styles: [
                                // base_url + "/assets/css/bootstrap-5-2-0.css",
                                base_url + "/assets/css/print/finance/cheque-book.css",
                            ],
                        });
                        print.render(document.getElementById("printArea"));
                    }else{
                        $.notify('Error on print!','error');
                    }
                })
                .catch(err=>{
                    console.log(err);
                });

        },

        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        chequeDateFormat(date)
        {
            return moment(date).format('DDMMYYYY');
        },
        convertNumberToWords(number, currency) {
            const hyphen = ' ';
            const conjunction = ' and ';
            const separator = ' ';
            const negative = 'negative ';
            const decimal = ' point ';

            let cents;
            switch (currency) {
                case "USD":
                case "GBP":
                case "EUR":
                cents = ' cent';
                break;
                case "TK":
                case "BDT":
                cents = ' poysha';
                break;
                default:
                cents = ' cent';
            }

            const dictionary = {
                0: 'zero',
                1: 'one',
                2: 'two',
                3: 'three',
                4: 'four',
                5: 'five',
                6: 'six',
                7: 'seven',
                8: 'eight',
                9: 'nine',
                10: 'ten',
                11: 'eleven',
                12: 'twelve',
                13: 'thirteen',
                14: 'fourteen',
                15: 'fifteen',
                16: 'sixteen',
                17: 'seventeen',
                18: 'eighteen',
                19: 'nineteen',
                20: 'twenty',
                30: 'thirty',
                40: 'forty', // Corrected the spelling error from 'fourty' to 'forty'
                50: 'fifty',
                60: 'sixty',
                70: 'seventy',
                80: 'eighty',
                90: 'ninety',
                100: 'hundred',
                1000: 'thousand',
                1000000: 'million',
                1000000000: 'billion',
                1000000000000: 'trillion',
                1000000000000000: 'quadrillion',
                1000000000000000000: 'quintillion'
            };

            if (!this.isNumeric(number)) {
    return false;
  }

  if ((number >= 0 && parseInt(number) < 0) || parseInt(number) < 0 - Number.MAX_SAFE_INTEGER) {
    // overflow
    console.error('convertNumberToWords only accepts numbers between -' + Number.MAX_SAFE_INTEGER + ' and ' + Number.MAX_SAFE_INTEGER);
    return false;
  }

  if (number < 0) {
    return negative + this.convertNumberToWords(Math.abs(number), currency);
  }

  // Format number with 2 decimal places
  number = parseFloat(number).toFixed(2);

  let string = '';
  let fraction = null;

  if (number.toString().includes('.')) {
    [number, fraction] = number.toString().split('.');
  }

  switch (true) {
    case number < 21:
      string = dictionary[number];
      break;
    case number < 100:
      const tens = Math.floor(number / 10) * 10;
      const units = number % 10;
      string = dictionary[tens];
      if (units) {
        string += hyphen + dictionary[units];
      }
      break;
    case number < 1000:
      const hundreds = Math.floor(number / 100);
      const remainder1 = number % 100;
      string = dictionary[hundreds] + ' ' + dictionary[100];
      if (remainder1) {
        string += ' ' + this.convertNumberToWords(remainder1, currency);
      }
      break;
    default:
      const baseUnit = Math.pow(1000, Math.floor(Math.log(number) / Math.log(1000)));
      const numBaseUnits = Math.floor(number / baseUnit);
      const remainder2 = number % baseUnit;
      string = this.convertNumberToWords(numBaseUnits, currency) + ' ' + dictionary[baseUnit];
      if (remainder2) {
        string += separator + this.convertNumberToWords(remainder2, currency);
      }
  }

  if (fraction !== null && this.isNumeric(fraction)) {
    // Check if the decimal part is .00 and exclude it
    if (fraction === '00' || fraction === '0') {
      // Do nothing
    } else {
      string += conjunction;

      const isZero = fraction.toString().charAt(0) === '0';

      if (isZero) {
        const words = Array.from(fraction.toString()).map(number => dictionary[number]);
        string += words.join(' ');
      } else {
        switch (true) {
          case fraction < 21:
            string += dictionary[fraction];
            break;
          case fraction < 100:
            const tens = Math.floor(fraction / 10) * 10;
            const units = fraction % 10;
            string += dictionary[tens];
            if (units) {
              string += hyphen + dictionary[units];
            }
            break;
        }
      }

      if (currency !== 'BDT' && currency !== 'TK') {
        if (fraction < 10) {
          string += cents;
        } else {
          string += cents + 's';
        }
      } else {
        string += cents;
      }
    }
}

return string;
        },
        isNumeric(value) {
            return !isNaN(parseFloat(value)) && isFinite(value);
        }
    }
}
</script>

<style scoped>
.report-header{display: none;}
.wd100{width: 100px !important;}
.form-control{
    height: 35px !important;
}
.form-group label{
    color:black !important;
}

.vs__search{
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
  width:100%;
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
#amendment_section td{
    vertical-align: middle !important;
}
#amendment_section th,#charge_section td{
    vertical-align: baseline !important;
}
.cancel_section{border: 1px solid #eee;}
.cursor-pointer{
    cursor: pointer;
}
.font12{
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td{
    font-size: 12px !important;
}
.delete_title{
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after
{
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
.form-group{
    margin-bottom: 0px !important;
}
.bt-1 {
  border-top: 1px solid #000;
  width:137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td{
    border:1px solid #000;
}

.bb-2 {
  border-bottom: 2px solid #000;
}

.bb-2 p{
  margin-left: 10px !important;
  font-family: "Z003";
  font-size: 20px !important;
}

.br-2 {
  border-right: 3px solid #000;
  margin-top: 5px;
}

.fixed-a4-height{
  height:800px !important;
  min-height:800px !important;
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
.sticky-head{
    position:sticky;
    top:0;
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
table#app-table tr th:nth-child(12), table#app-table tr td:nth-child(12) {
    max-width: 200px !important;
}
table#app-table tr td:nth-child(12) {
    /* display: -webkit-box; */
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.custom-label-warning {
    background: orange !important;
    color: #fff !important;
}
.custom-label-success {
    background: #2fa360 !important;
    color: #fff !important;
}
#damage-text
{
    color: red;
    font-weight: bold;
    font-size: 45px;
    transform: rotate(-50deg);
    -webkit-transform: rotate(-50deg);
    opacity: 0.4;
    position: absolute;
    top: 35%;
    left: 30%;
    border: 10px double red;
}
span.pull-right.cursor-pointer {
    position: absolute;
    right: 10px;
    top: 10px;
    color: #6a6a6a;
}
th.text-center.table-title {
    vertical-align: middle;
}
table th input {
    width: 100%;
}
div#challan_type_name div#vs1__combobox {
    padding: 0px !important;
}
.text-custom {
color: #827979;
}
#print-text
{
    color: #089bab;
    font-weight: bold;
    font-size: 45px;
    transform: rotate(-50deg);
    -webkit-transform: rotate(-50deg);
    opacity: 0.4;
    position: absolute;
    top: 35%;
    left: 30%;
    border: 10px double #089bab;
}
a#per-page-dropdown {
    padding: 0 5px;
    height: 30px !important;
    border: 1px solid #c4e5e8;
    border-radius: 5px !important;
    line-height: 30px;
}
a#per-page-dropdown:hover {
    background-color: white;
}
.dropdown-menu {
    margin: 0.4rem 0 0;
    padding-left: 0px !important;
}
.dropdown-button-menu div:not(:last-child) {
    border-bottom: 1px solid #ccc;
}
.dropdown-menu .btn i {
    padding-right: 10px;
    margin: 0;
}
.dropdown-menu span.text-black {
    line-height: 35px;
    font-size: 14px;
}
span.pull-right.cursor-pointer.position-absolute {
    position: absolute;
    right: 0;
    top: 20%;
}
a.dropdown-item.btn:hover {
    background: #f1f1f1;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}

</style>

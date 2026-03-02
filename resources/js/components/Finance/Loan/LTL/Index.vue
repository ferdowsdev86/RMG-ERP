<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                        </div>

                        <div class="col-sm-12 col-md-6" style="display: flex;justify-content: end;align-items: baseline;">

                            <div class="form-group mr-3">
                                
                                <!-- <a class="btn btn-primary btn-sm" href="ltl/process-payments">
                                    <i class="las la-plus-circle"></i> Installment Payment
                                </a> -->
                            </div>
                            <div class="form-group mr-3">
                                
                                <button class="btn btn-success btn-sm" @click="addLTL">
                                    <i class="las la-plus-circle"></i> Add New
                                </button>
                            </div>
                            <!-- <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                            </div> -->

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
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                    {{ column.title }}

                                                    <template v-if="column.orderable">
                                                        <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                            &#8595;
                                                        </span>
                                                        <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                            &#8593;
                                                        </span>
                                                        <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                            &#8593; &#8595;
                                                        </span>
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <template v-else>
                                                <template v-if="options.responseData.length > 0">
                                                    <tr v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.renew_alert) == 1 ? 'background:#ffdddd;' : (parseInt(row.encash_type) === 2 ? 'background:rgb(222, 255, 236, 0.5);' : (parseInt(row.encash_type) === 3 ? 'background:rgb(210, 215, 255, 0.5);' : ''))">
                                                        <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                            <template v-if="column.type === 'sl'">
                                                                {{ (parseInt(row_index) + parseInt(1)) }}
                                                            </template>
                                                            <template v-else-if="column.type === 'text'">
                                                                <template v-if="column.key === 'amount'">
                                                                    {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.amount) }}
                                                                </template>
                                                                <template v-else-if="column.key === 'interest_rate'">
                                                                    {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.interest_rate) }}%
                                                                </template>
                                                                <template v-else-if="column.key === 'interest_amount'">
                                                                    {{ row.final_interest_amount ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.final_interest_amount) : new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.interest_amount) }}
                                                                </template>
                                                                <template v-else-if="column.key === 'opening_date'">
                                                                    {{ dateFormat(row.opening_date) }}
                                                                </template>
                                                                <template v-else-if="column.key === 'maturity_date'">
                                                                    {{ dateFormat(row.maturity_date) }}
                                                                </template>
                                                                <template v-else-if="column.key === 'owner_type'">
                                                                    <span :class="parseInt(row.owner_type) === 1 ? 'warningLabel' : 'dangerLabel'">{{ parseInt(row.owner_type) === 1 ? 'Company' : 'Md. Sir' }}</span>
                                                                </template>
                                                                <template v-else-if="column.key === 'unit_name'">
                                                                    {{ attributes.units[row.unit_id].hr_unit_short_name }}
                                                                </template>
                                                                <template v-else-if="column.key === 'encash_type'">
                                                                    <span v-if="parseInt(row.encash_type) === 1" class="infoLabel">Continuing</span>
                                                                    <span v-else-if="parseInt(row.encash_type) === 2" class="successLabel">Encashed</span>
                                                                    <span class="violetLabel" v-else>Renewed</span>
                                                                </template>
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
                                                                    <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                        <i class="las la-cog icon-action action-icon-group"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-button-menu">
                                                                        <!-- <a v-if="parseInt(row.encash_type) === 1 && parseInt(row.renew_alert) !== 1" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="editItem(row,options.responseData.indexOf(row))"><i class="ace-icon fa fa-edit text-primary bigger-120"></i> <span class="text-black">Edit</span>
                                                                        </a> -->
                                                                        <!-- <a v-if="row.status == 'inactive'" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="activateModal(row)"><i class="las la-check-square text-success bigger-120"></i> <span class="text-black">Activate</span>
                                                                        </a> -->
                                                                        <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="viewDraws(row)"><i class="ace-icon fa fa-eye text-success bigger-120"></i> <span class="text-black">Draws</span>
                                                                        </a>
                                                                        <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="viewItem(row, '')"><i class="ace-icon fa fa-eye text-warning bigger-120"></i> <span class="text-black">View</span>
                                                                        </a>
                                                                        <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="editItem(row)"><i class="ace-icon fa fa-edit text-info bigger-120"></i> <span class="text-black">Edit</span>
                                                                        </a>
                                                                        <a v-if="!row.is_settled" href="javascript:" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="viewItem(row, 1)"><i class="ace-icon fa fa-exchange text-success bigger-120"></i> <span class="text-black">Early Settlement</span>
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
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td class="text-center" colspan="17">No record found</td>
                                                    </tr>
                                                </template>
                                            </template>
                                            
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

        <!-- Loan Create Modal -->
        <div id="create-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-xl right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i class="fa fa-plus-square"></i> {{ modalTitle }} </h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="card" style="z-index: 9 !important">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.unit_id" :disabled="fields.id ? true : false" :options="Object.values(attributes.units)" label="hr_unit_short_name"
                                                 :reduce="(unit) => unit.hr_unit_id" id="unit_id"
                                                 @input="getUnitWiseBankAcc" placeholder="Select Please">
                                                </v-select>
                                                <label for="unit_id">Unit</label>
                                                <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.bank_id" :disabled="fields.id ? true : false" :options="Object.values(banks)" label="bank"
                                                    :reduce="(bank) => bank.id" id="bank_name" placeholder="Select Please">
                                                </v-select>
                                                <label for="bank_name">Bank</label>
                                                <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.loan_type" :disabled="fields.id ? true : false" :options="[{label: 'DEG', value: 'deg'}, {label: 'Non-DEG', value: 'non deg'}]" label="label"
                                                    :reduce="(item) => item.value" id="loan_type" placeholder="Select Please a Type">
                                                </v-select>
                                                <label for="payment_frequency">Loan Type</label>
                                                <small v-if="errors.loan_type" class="text-danger">{{ errors.loan_type[0] }}</small>
                                            </div>
                                        </div> 
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.payment_frequency" :disabled="fields.id ? true : false" :options="[{label: 'Monthly', value: 'monthly'}, {label: 'Quarterly', value: 'quarterly'}]" label="label"
                                                    :reduce="(item) => item.value" id="payment_frequency" placeholder="Select Please a Frequency">
                                                </v-select>
                                                <label for="payment_frequency">Payment Frequency</label>
                                                <small v-if="errors.payment_frequency" class="text-danger">{{ errors.payment_frequency[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.loan_periods" class="form-control text-right" min="1" id="loan_periods">
                                                <label for="amount">Loan Periods (In Years)</label>
                                                <small v-if="errors.loan_periods" class="text-danger">{{ errors.loan_periods[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="date" v-model="fields.start_date" class="form-control" @change="setEndDate" id="opening_date">
                                                <label for="opening_date">Start Date</label>
                                                <small v-if="errors.start_date" class="text-danger">{{ errors.start_date[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="date" v-model="fields.end_date" class="form-control" id="end_date" readonly>
                                                <label for="opening_date">End Date</label>
                                                <small v-if="errors.end_date" class="text-danger">{{ errors.end_date[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.total_number_of_quarter" class="form-control text-right" min="1" id="total_number_of_quarter" readonly>
                                                <label for="total_number_of_quarter">Total Number of {{ fields.payment_frequency == 'quarterly' ? 'Quarters' : 'Months' }}</label>
                                                <small v-if="errors.total_number_of_quarter" class="text-danger">{{ errors.total_number_of_quarter[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.principal" class="form-control text-right" min="1" id="principal">
                                                <label for="principal">Loan Amount</label>
                                                <small v-if="errors.principal" class="text-danger">{{ errors.principal[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.currency_id" :options="Object.values(currencies)" label="label"
                                                    :reduce="(currency) => currency.value" id="currency" placeholder="Select Please">
                                                </v-select>
                                                <label for="currency">Currency</label>
                                                <small v-if="errors.currency_id" class="text-danger">{{ errors.currency_id[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.interest_rate_fixed" class="form-control text-right" min="1" id="interest_rate">
                                                <label for="interest_rate_fixed">Interest Rate (Fixed)</label>
                                                <small v-if="errors.interest_rate_fixed" class="text-danger">{{ errors.interest_rate_fixed[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.interest_rate_sofr" class="form-control text-right" min="1" id="interest_rate">
                                                <label for="interest_rate_fixed">Interest Rate (SOFR)</label>
                                                <small v-if="errors.interest_rate_sofr" class="text-danger">{{ errors.interest_rate_sofr[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.interest_rate" class="form-control text-right" min="1" id="interest_rate" readonly>
                                                <label for="interest_rate">Interest Rate</label>
                                                <small v-if="errors.interest_rate" class="text-danger">{{ errors.interest_rate[0] }}</small>
                                            </div>
                                        </div>                                        
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.grace_period"  class="form-control text-right" min="1" id="grace_period">
                                                <label for="grace_period">Grace Period (In years)</label>
                                                <small v-if="errors.grace_period" class="text-danger">{{ errors.grace_period[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.only_interest_payable_quarter" readonly class="form-control text-right" min="1" id="only_interest_payable_quarter">
                                                <label for="only_interest_payable_quarter">{{ fields.payment_frequency == 'quarterly' ? 'Only Interest Payable' : 'Monthly Interest Payable' }}</label>
                                                <small v-if="errors.only_interest_payable_quarter" class="text-danger">{{ errors.only_interest_payable_quarter[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="text" v-model="fields.reference_no" class="form-control" id="reference_no">
                                                <label for="reference_no">Referance No.</label>
                                                <small v-if="errors.reference_no" class="text-danger">{{ errors.reference_no[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <button type="button" class="btn btn-sm btn-primary" @click="generate"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Generate</button>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="draftArea==true" style="border-top: 1px solid #efefef; margin-top: 30px; padding-top: 30px;">
                                    <h3 class="text-center">Loan Details</h3>
                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Code</th>
                                                <td colspan="2">[auto]</td>
                                                <th colspan="1" class="text-left">Start Date</th>
                                                <td colspan="2">{{ fields.start_date }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Unit</th>
                                                <td colspan="2">CEIL</td>
                                                <th colspan="1" class="text-left">End Date</th>
                                                <td colspan="2">{{ fields.end_date }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Bank Name</th>
                                                <td colspan="2">HSBC</td>
                                                <th colspan="1" class="text-left">Loan Amount</th>
                                                <td colspan="2">{{ currencyFormat(fields.principal, currencyCode, 'en-US') }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Period</th>
                                                <td colspan="2">{{ fields.loan_periods }} Years</td>
                                                <th colspan="1" class="text-left">Interest Rate</th>
                                                <td colspan="2">{{ fields.interest_rate }}%</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Grace Period</th>
                                                <td colspan="2">{{ fields.grace_period }} Years</td>
                                                <th colspan="1" class="text-left">Interest Amount</th>
                                                <td colspan="2">{{ currencyFormat(this.totalInterestAmount, currencyCode, 'en-US') }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">{{ fields.payment_frequency == 'quarterly' ? 'Only Interest Payable' : 'Monthly Interset Payable' }}</th>
                                                <td colspan="2">{{ quarterTillGracePeriod }}</td>
                                                <th colspan="1" class="text-left">Total Number of Instalments</th>
                                                <td colspan="2">{{ totalNumberOfQuarter }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th class="text-right table-title">Installment No.</th>
                                                <th class="text-right table-title">Date</th>
                                                <th class="text-right table-title">Interest</th>
                                                <th class="text-right table-title">Principal</th>
                                                <th class="text-right table-title">Out Standing</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="paymentTable.length == 0">
                                                <td colspan="5" class="text-center">Data is Processing</td>
                                            </tr>
                                            <template v-else>
                                                <tr v-for="(payment, p) in paymentTable">
                                                    <td class="text-right">{{ payment.serial }}</td>
                                                    <td class="text-right">{{ payment.date }}</td>
                                                    <td class="text-right">{{ currencyFormat(payment.interest_amount, currencyCode, 'en-US') }}</td>
                                                    <td class="text-right">{{ currencyFormat(payment.principal, currencyCode, 'en-US') }}</td>
                                                    <td class="text-right">{{ currencyFormat(payment.outstanding_amount, currencyCode, 'en-US') }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">&nbsp;</td>
                                                    <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(this.totalInterestAmount, currencyCode, 'en-US') }}</th>
                                                    <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(this.totalPrincipalAmount, currencyCode, 'en-US') }}</th>
                                                    <td>&nbsp;</td>
                                                </tr>
                                                <template v-if="principalRoundingDiff > 0">
                                                    <tr >
                                                        <td>&nbsp;</td>
                                                        <th class="text-right" style="padding-right: 10px;">Adjustment:</th>
                                                        <td>&nbsp;</td>
                                                        <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(this.principalRoundingDiff, currencyCode, 'en-US') }}</th>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2">&nbsp;</td>
                                                        <td>&nbsp;</td>
                                                        <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(this.adjustedPrincipal, currencyCode, 'en-US') }}</th>
                                                        <td>&nbsp;</td>
                                                    </tr>
                                                </template>
                                                
                                                <tr>
                                                    <td>&nbsp;</td>
                                                    <th class="text-right" style="padding-right: 10px;">Total:</th>
                                                        <td>&nbsp;</td>
                                                    <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(totalInterestWithTotalPrincipal, currencyCode, 'en-US') }}</th>
                                                    <td></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row pt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                        <button type="button" class="btn btn-sm btn-primary"  @click="save()" :disabled="btnLoader"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Save</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Loan Create Modal -->
        
        <!-- Loan View Modal -->
        <div id="view-modal" v-if="viewModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-xl right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i class="fa fa-plus-square"></i> {{ modalTitle }} </h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div v-if="viewData" style="border-top: 1px solid #efefef; margin-top: 30px; padding-top: 30px;">
                                    <h3 class="text-center">Loan Details</h3>
                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Code</th>
                                                <td colspan="2">{{ viewData.code }}</td>
                                                <th colspan="1" class="text-left">Start Date</th>
                                                <td colspan="2">{{ viewData.start_date }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Unit</th>
                                                <td colspan="2">{{ viewData.unit_name }}</td>
                                                <th colspan="1" class="text-left">End Date</th>
                                                <td colspan="2">{{ viewData.end_date }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Bank Name</th>
                                                <td colspan="2">{{ viewData.bank_name }}</td>
                                                <th colspan="1" class="text-left">Loan Amount</th>
                                                <td colspan="2">{{ currencyFormat(viewData.principal, viewData.currency, 'en-US') }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Period</th>
                                                <td colspan="2">{{ viewData.loan_period }} Years</td>
                                                <th colspan="1" class="text-left">Grace Period</th>
                                                <td colspan="2">{{ viewData.grace_period }} Years</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Interest Rate Fixed</th>
                                                <td colspan="2">{{ viewData.interest_rate_fixed }}%</td>
                                                <th colspan="1" class="text-left">Interest Rate SOFR</th>
                                                <td colspan="2">{{ viewData.interest_rate_sofr }}%</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Interest Rate</th>
                                                <td colspan="2">{{ viewData.interest_rate }}%</td>
                                                <th colspan="1" class="text-left">Interest Amount</th>
                                                <td colspan="2">{{ currencyFormat(viewData.interest_amount, viewData.currency, 'en-US') }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Only Interest Payable</th>
                                                <td colspan="2">{{ viewData.grace_period_quarter }}</td>
                                                <th colspan="1" class="text-left">Total Number of Installment</th>
                                                <td colspan="2">{{ viewData.total_quarter }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Type</th>
                                                <td colspan="2" style="text-transform: uppercase;">{{ viewData.loan_type }}</td>
                                                <th colspan="1" class="text-left">Frequency</th>
                                                <td colspan="2" style="text-transform: uppercase;">{{ viewData.payment_frequency }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm" v-if="early_settlement_view == ''">
                                        <thead>
                                            <tr>
                                                <th class="text-right table-title">Installment No.</th>
                                                <th class="text-right table-title">Date</th>
                                                <th class="text-right table-title">Interest Rate</th>
                                                <th class="text-right table-title">Interest</th>
                                                <th class="text-right table-title">Principal</th>
                                                <th class="text-right table-title">Out Standing</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(payment, p) in viewData.installments">
                                                <td class="text-right">{{ payment.installment_no }}</td>
                                                <td class="text-right">{{ payment.installment_date }}</td>
                                                <td class="text-right">{{ payment.interest_rate }}%</td>
                                                <td class="text-right">{{ currencyFormat(payment.interest, viewData.currency, 'en-US') }}</td>
                                                <td class="text-right">{{ currencyFormat(payment.principal, viewData.currency, 'en-US') }}</td>
                                                <td class="text-right">{{ currencyFormat(payment.outstanding, viewData.currency, 'en-US') }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3">&nbsp;</td>
                                                <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(viewData.interest_amount, viewData.currency, 'en-US') }}</th>
                                                <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(viewData.principal - viewData.adjustment, viewData.currency, 'en-US') }}</th>
                                                <td>&nbsp;</td>
                                            </tr>
                                            <tr >
                                                <td>&nbsp;</td>
                                                <th class="text-right" style="padding-right: 10px;">Adjustment:</th>
                                                <td colspan="2">&nbsp;</td>
                                                <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(viewData.adjustment, viewData.currency, 'en-US') }}</th>
                                                <td>&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4">&nbsp;</td>
                                                <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(viewData.principal, viewData.currency, 'en-US') }}</th>
                                                <td>&nbsp;</td>
                                            </tr>
                                            <!--<template v-if="principalRoundingDiff > 0">
                                            </template> -->
                                            
                                            <tr>
                                                <td>&nbsp;</td>
                                                <th class="text-right" style="padding-right: 10px;">Total:</th>
                                                <td colspan="2">&nbsp;</td>
                                                <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(parseFloat(viewData.principal) + parseFloat(viewData.interest_amount), viewData.currency, 'en-US') }}</th>
                                                <td>&nbsp;</td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                </div>

                                <template v-if="early_settlement_view">
                                    <div class="row pt-3"> 
                                        <label class="col-md-4 col-form-label text-right">Settlement Date</label>
                                        <div class="col-md-8">
                                            <input type="date" class="form-control" v-model="fields.early_settlement_date">
                                        </div>
                                    </div>
                                    <div class="row pt-2">
                                        <label class="col-md-4 col-form-label text-right">Excise Due</label>
                                        <div class="col-md-8">
                                            <input class="form-control" v-model="fields.excise_duty">
                                        </div>
                                    </div>    
                                </template>
                                
                                <div class="row pt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="viewModal = false"><i class="las la-times"></i> Close</button>
                                        <button type="button" class="btn btn-sm btn-success"  @click="earlySettle()" :disabled="btnLoader" v-if="early_settlement_view == 1"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Save</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Loan View Modal -->
        <!-- Loan View Draws Modal -->
        <div id="view-draw-modal" v-if="viewDrawsModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-xl right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i class="fa fa-plus-square"></i> {{ modalTitle }} </h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div v-if="viewData" style="border-top: 1px solid #efefef; margin-top: 30px; padding-top: 30px;">
                                    <h3 class="text-center">Loan Details</h3>
                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Code</th>
                                                <td colspan="2">{{ viewDrawsData.code }}</td>
                                                <th colspan="1" class="text-left">Start Date</th>
                                                <td colspan="2">{{ viewDrawsData.start_date }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Unit</th>
                                                <td colspan="2">{{ viewDrawsData.unit_name }}</td>
                                                <th colspan="1" class="text-left">End Date</th>
                                                <td colspan="2">{{ viewDrawsData.end_date }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Bank Name</th>
                                                <td colspan="2">{{ viewDrawsData.bank_name }}</td>
                                                <th colspan="1" class="text-left">Loan Amount</th>
                                                <td colspan="2">{{ currencyFormat(viewDrawsData.principal, viewDrawsData.currency, 'en-US') }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Period</th>
                                                <td colspan="2">{{ viewDrawsData.loan_period }} Years</td>
                                                <th colspan="1" class="text-left">Grace Period</th>
                                                <td colspan="2">{{ viewDrawsData.grace_period }} Years</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Interest Rate Fixed</th>
                                                <td colspan="2">{{ viewDrawsData.interest_rate_fixed }}%</td>
                                                <th colspan="1" class="text-left">Interest Rate SOFR</th>
                                                <td colspan="2">{{ viewDrawsData.interest_rate_sofr }}%</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Interest Rate</th>
                                                <td colspan="2">{{ viewDrawsData.interest_rate }}%</td>
                                                <th colspan="1" class="text-left">Interest Amount</th>
                                                <td colspan="2">{{ currencyFormat(viewDrawsData.interest_amount, viewDrawsData.currency, 'en-US') }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Only Interest Payable</th>
                                                <td colspan="2">{{ viewDrawsData.grace_period_quarter }}</td>
                                                <th colspan="1" class="text-left">Total Number of Installment</th>
                                                <td colspan="2">{{ viewDrawsData.total_quarter }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Type</th>
                                                <td colspan="2" style="text-transform: uppercase;">{{ viewDrawsData.loan_type }}</td>
                                                <th colspan="1" class="text-left">Frequency</th>
                                                <td colspan="2" style="text-transform: uppercase;">{{ viewDrawsData.payment_frequency }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <button type="button" class="btn btn-sm btn-success pull-right" v-if="viewDrawsData.loan_type == 'deg'" @click="createNewDrawFields">New Draw</button>
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th class="text-left table-title">Serial</th>
                                                <th class="text-right table-title">Date</th>
                                                <th class="text-right table-title">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="viewDrawsData.draws.length > 0">
                                                <tr v-for="(item, p) in viewDrawsData.draws">
                                                    <td class="text-right">{{ p + 1 }}</td>
                                                    <td class="text-right">{{ item.draw_date }}</td>
                                                    <td class="text-right">{{ currencyFormat(item.draw_amount, viewDrawsData.currency, 'en-US') }}</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="text-right" style="font-weight: 700;">Total</td>
                                                    <td class="text-right" style="font-weight: 700;">{{ currencyFormat(viewDrawsData.draw_amount, viewDrawsData.currency, 'en-US') }}</td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                    <td colspan="3" class="text-center text-warning">No Draw Found!</td>
                                                </tr>
                                            </template>
                                            <tr v-if="newDrawField != null">
                                                <td class="text-right">
                                                    <input type="date" class="form-control" v-model="newDrawField.draw_date">
                                                </td>
                                                <td class="text-right">
                                                    <input type="text" class="form-control" v-model="newDrawField.draw_amount">
                                                </td>
                                                <td class="text-right">
                                                    <button type="button" class="btn btn-sm btn-danger" @click="newDrawField = null">Cancel</button>
                                                    <button type="button" class="btn btn-sm btn-success" @click="createNewDraw(viewDrawsData)">Create New Draw</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row pt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="viewDrawsModal = false; newDrawField = null"><i class="las la-times"></i> Close</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Loan View Draws Modal -->
        
        <!-- Loan Edit Modal -->
        <div id="edit-modal" v-if="editModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-xl right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i class="fa fa-plus-square"></i> {{ modalTitle }} </h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div v-if="editData" style="border-top: 1px solid #efefef; margin-top: 30px; padding-top: 30px;">
                                    <h3 class="text-center">Loan Details</h3>
                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Code</th>
                                                <td colspan="2">{{ editData.code }}</td>
                                                <th colspan="1" class="text-left">Start Date</th>
                                                <td colspan="2">{{ editData.start_date }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Unit</th>
                                                <td colspan="2">{{ editData.unit_name }}</td>
                                                <th colspan="1" class="text-left">End Date</th>
                                                <td colspan="2">{{ editData.end_date }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Bank Name</th>
                                                <td colspan="2">{{ editData.bank_name }}</td>
                                                <th colspan="1" class="text-left">Loan Amount</th>
                                                <td colspan="2">{{ currencyFormat(editData.principal, editData.currency, 'en-US') }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Period</th>
                                                <td colspan="2">{{ editData.loan_period }} Years</td>
                                                <th colspan="1" class="text-left">Grace Period</th>
                                                <td colspan="2">{{ editData.grace_period }} Years</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Interest Rate Fixed</th>
                                                <td colspan="2">{{ editData.interest_rate_fixed }}%</td>
                                                <th colspan="1" class="text-left">Interest Rate SOFR</th>
                                                <td colspan="2">{{ editData.interest_rate_sofr }}%</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Interest Rate</th>
                                                <td colspan="2">{{ editData.interest_rate }}%</td>
                                                <th colspan="1" class="text-left">Interest Amount</th>
                                                <td colspan="2">{{ currencyFormat(editData.interest_amount, editData.currency, 'en-US') }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Only Interest Payable</th>
                                                <td colspan="2">{{ editData.grace_period_quarter }}</td>
                                                <th colspan="1" class="text-left">Total Number of Installment</th>
                                                <td colspan="2">{{ editData.total_quarter }}</td>
                                            </tr>
                                            <tr>
                                                <th colspan="1" class="text-left">Loan Type</th>
                                                <td colspan="2" style="text-transform: uppercase;">{{ editData.loan_type }}</td>
                                                <th colspan="1" class="text-left">Frequency</th>
                                                <td colspan="2" style="text-transform: uppercase;">{{ editData.payment_frequency }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th colspan="6">
                                                    <h4 class="text-center">Installments</h4>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th class="text-right table-title">Installment No.</th>
                                                <th class="text-right table-title">Date</th>
                                                <th class="text-right table-title">Interest Rate</th>
                                                <th class="text-right table-title">Interest</th>
                                                <th class="text-right table-title">Principal</th>
                                                <th class="text-right table-title">Out Standing</th>
                                                <th class="text-center table-title">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(payment, p) in editData.installments" :style="`background-color: ${payment.is_edited == 1 || payment.is_changed ? 'beige' : 'inherit'}`">
                                                <td class="text-right">{{ payment.installment_no }}</td>
                                                <td class="text-right">
                                                    <template v-if="!payment.edit_mode">
                                                        <span :class="{'text-red': editData.installments[p].is_date_edited == 1 || editData.installments[p].installment_date != editData.installments[p].backup.installment_date}">{{ editData.installments[p].installment_date }}</span>
                                                    </template>
                                                    <input v-else :disabled="!payment.edit_mode" type="date" v-model="editData.installments[p].installment_date" class="form-control" :id="`installment_date_${p}`" @input="effectChangeOnInstallments(p)">
                                                </td>
                                                <td class="text-right">
                                                    <template v-if="!payment.edit_mode">
                                                        <span :class="{'text-red': editData.installments[p].is_interest_edited == 1 || editData.installments[p].interest_rate != editData.installments[p].backup.interest_rate}">{{ editData.installments[p].interest_rate }}%</span>
                                                    </template>
                                                    <input v-else :disabled="!payment.edit_mode" style="text-align: right;" type="number" v-model="editData.installments[p].interest_rate" class="form-control" :id="`interest_${p}`" @input="effectChangeOnInstallments(p)">
                                                </td>
                                                <td class="text-right">
                                                    <template v-if="!payment.edit_mode">
                                                        <span :class="{'text-red': editData.installments[p].is_interest_edited == 1 || editData.installments[p].interest != editData.installments[p].backup.interest}">{{ currencyFormat(editData.installments[p].interest, editData.currency, 'en-US') }}</span>
                                                    </template>
                                                    <input v-else :disabled="!payment.edit_mode" style="text-align: right;" type="number" v-model="editData.installments[p].interest" class="form-control" :id="`interest_${p}`">
                                                </td>
                                                <td class="text-right">
                                                    {{ currencyFormat(editData.installments[p].principal, editData.currency, 'en-US') }}
                                                    
                                                </td>
                                                <td class="text-right">{{ currencyFormat(payment.outstanding, editData.currency, 'en-US') }}</td>
                                                <td v-if="payment.editable">
                                                    <button type="button" class="btn btn-sm btn-info" v-if="!payment.edit_mode" @click="editAction(p)">Edit</button>
                                                    <template v-else>
                                                        <button type="button" class="btn btn-sm btn-warning" @click="cancelAction(p)">Cancel</button>
                                                        <button type="button" class="btn btn-sm btn-success" @click="saveAction(p)">Save</button>
                                                    </template>
                                                </td>
                                                <td v-else>&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td colspan="3">&nbsp;</td>
                                                <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(totalInterest, editData.currency, 'en-US') }}</th>
                                                <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(parseFloat(editData.principal) - parseFloat(editData.adjustment), editData.currency, 'en-US') }}</th>
                                                <td>&nbsp;</td>
                                            </tr>
                                            <tr >
                                                <td>&nbsp;</td>
                                                <th class="text-right" style="padding-right: 10px;">Adjustment:</th>
                                                <td colspan="2">&nbsp;</td>
                                                <th class="text-right text-bold" style="padding-right: 10px;">
                                                    <input style="text-align: right !important; width: 100px; float: right;" type="number" v-model="editData.adjustment" class="form-control" :id="`adjustment`">
                                                </th>
                                                <td>&nbsp;</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4">&nbsp;</td>
                                                <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(editData.principal, editData.currency, 'en-US') }}</th>
                                                <td>&nbsp;</td>
                                            </tr>
                                            
                                            <tr>
                                                <td>&nbsp;</td>
                                                <th class="text-right" style="padding-right: 10px;">Total:</th>
                                                <td colspan="2">&nbsp;</td>
                                                <th class="text-right text-bold" style="padding-right: 10px;">{{ currencyFormat(parseFloat(editData.principal) + parseFloat(editData.interest_amount), editData.currency, 'en-US') }}</th>
                                                <td>&nbsp;</td>
                                            </tr>
                                            
                                        </tbody>
                                    </table>
                                </div>
                                <div class="row pt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="editModal = false"><i class="las la-times"></i> Close</button>
                                        <button type="button" class="btn btn-sm btn-primary"  @click="update()" :disabled="btnLoader"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Save</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Loan Edit Modal -->

        <div id="splTrack-modal" v-if="confirmModal" tabindex="-1"  role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;z-index: 99999 !important;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-sm right-modal-width">
                <div class="modal-content">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center py-3">
                                    <h4 class="font-weight-bold">Are your sure?</h4>
                                </div>
                                <div class="col-12 text-center pb-3">
                                    <button type="button" class="btn btn-outline-danger btn-sm mr-5" @click="confirmModal = false">
                                        <i class="fa fa-window-close"></i> Close
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm" @click="update">
                                        <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-check-square"></i> Yes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loan Activation Modal -->
        <div id="activation-modal" v-if="activation.length" tabindex="-1"  role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;z-index: 99999 !important;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-sm right-modal-width">
                <div class="modal-content">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center py-3">
                                    <p class="font-weight-bold"><span class="text-red">Are your sure</span> you want to activate the Long Term Loan '{{ activation[0].code }}' having amount {{ activation[0].principal }}</p>
                                </div>
                                <div class="col-12 text-center pb-3">
                                    <button type="button" class="btn btn-outline-danger btn-sm mr-5" @click="activation = []">
                                        <i class="fa fa-window-close"></i> No
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm" @click="activateLoan">
                                        <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-check-square"></i> Yes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Loan Activation Modal -->

    </div>
</template>

<script>
import { error } from 'jquery';
import moment from 'moment';
export default {
    name:'LTL',
    data() {
        return {
            btnLoader: false,
            rbtnLoader: false,
            ebtnLoader: false,
            btnDisable: true,
            draftArea: false,
            quarterDates: [],
            monthDates: [],
            paymentTable: [],
            totalInterestAmount: 0,
            totalPrincipalAmount: 0,
            principalRoundingDiff: 0,
            adjustedPrincipal: 0,
            totalInterestWithTotalPrincipal: 0,
            dialog: false,
            viewModal: false,
            viewDrawsModal: false,
            renewAlertModal: false,
            confirmModal: false,
            renewalData: [],
            modalType: 'Add',
            modalTitle: '',
            fields: {
                id: '',
                unit_id: '',
                loan_type: 'deg',
                payment_frequency: 'quarterly',
                // payment_frequency_limit: 90,
                loan_periods: 7,
                start_date: '',
                end_date: '',
                total_number_of_quarter: '',
                principal: '',
                interest_rate_fixed: 0,
                interest_rate_sofr: 0,
                interest_rate: 0,
                grace_period: 1.5,
                only_interest_payable_quarter: '',
                interest_amount: '',
                currency_id: '',
                early_settlement_date: '',
                excise_duty: '',
                reference_no: '',
            },
            payment_frequency_limit: 90,
            early_settlement_view: '',
            viewData: {},
            viewDrawsData: {},
            editData: {},
            editModal: false,
            updateData: {},
            updateIndex: '',
            updateType: '',
            renewCode: '',
            renewCodeModal: false,
            errors:{},
            types: [{key:'Company',value:1},{key:'Md. Sir',value:2}],
            editIndex: '',
            delayTimeout: null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/accounting/ltl-data",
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
                        title: "Loan Code",
                        type: "text",
                        key: 'code',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Bank Reference",
                        type: "text",
                        key: 'reference_no',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: 'unit_name',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Bank",
                        type: "text",
                        key: 'bank_name',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Loan Type",
                        type: "text",
                        key: 'loan_type',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Frequency",
                        type: "text",
                        key: 'payment_frequency',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Start Date",
                        type: "text",
                        key: 'start_date',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "End Date",
                        type: "text",
                        key: "end_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Loan Period",
                        type: "text",
                        key: "loan_period",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Grace Period",
                        type: "text",
                        key: "grace_period",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Loan Amount",
                        type: "text",
                        key: "principal",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Draw Amount",
                        type: "text",
                        key: "draw_amount",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Currency",
                        type: "text",
                        key: "currency",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Interest Rate",
                        type: "text",
                        key: "interest_rate",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Interest Amount",
                        type: "text",
                        key: "interest_amount",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Adjustment",
                        type: "text",
                        key: "adjustment",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Total Installments",
                        type: "text",
                        key: "total_quarter",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Quarter In Grace Period",
                        type: "text",
                        key: "grace_period_quarter",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Status",
                        type: "text",
                        key: "status",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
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
                    per_page: 15,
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
            activation: [],
            newDrawField: null,
        };
    },
    props: ['attributes'],
    created() {

    },
    computed: {
        currencyCode() {
            let currencies = Object.values(this.currencies);
            let index = currencies.findIndex(i => {
                return i.value == this.fields.currency_id
            })

            if (index != -1) {
                return currencies[index].label
            }

            return Object.values(this.currencies)[0].label;
        },
        currencies() {
            let currencies = Object.values(this.attributes.currencies)

            return currencies;
        },
        banks() {
            let bank = Object.values(this.attributes.banks)
            console.log(bank);
            if (this.fields.unit_id) {
                bank = bank.filter(r => parseInt(r.unit_id) === parseInt(this.fields.unit_id) )
            }

            return bank;
        },
        totalNumberOfQuarter() {
            let freequency_period = 90;
            if(this.fields.payment_frequency == 'monthly'){
                freequency_period = 30;
            }
            if (this.fields.loan_periods != '' || this.fields.loan_periods != null) {
                let x = parseFloat(this.fields.loan_periods || 0) * 360 / freequency_period;

                this.fields.total_number_of_quarter = x;

                return x;
            }

            this.fields.total_number_of_quarter = 0;

            return 0;
        },
        quarterTillGracePeriod() {

            let freequency_period = 90;
            if(this.fields.payment_frequency == 'monthly'){
                freequency_period = 30;
            }

            if (this.fields.grace_period != '' || this.fields.grace_period != null) {
                let x = parseFloat(this.fields.grace_period || 0) * 360 / freequency_period;

                // this.$nextTick(() => {
                    this.fields.only_interest_payable_quarter = x
                // });
                
                return x;
            }

            // this.$nextTick(() => {
                this.fields.only_interest_payable_quarter = 0
            // });

            // this.fields.only_interest_payable_quarter = 0sd;

            return 0;
        },
        totalInterest() {
            if (this.editData && this.editData.installments && this.editData.installments.length > 0) {
                this.editData.interest_amount = this.editData.installments.reduce((a, b) => a + parseFloat(b.interest), 0);

                return this.editData.interest_amount;
            }
            
            this.editData.interest_amount = 0;

            return 0;
        },
        // totalPrincipal() {
        //     if (this.editData && this.editData.installments && this.editData.installments.length > 0) {
        //         this.editData.interest_amount = this.numberFormat(this.editData.installments.reduce((a, b) => a + parseFloat(b.principal), 0), 2, '.', ',');
        //     }

        //     return 0;
        // }
    },
    mounted() {
        this.getListData();
        this.renewAlertModal = false;
        this.renewalData = [];
        // if(this.attributes.renewal_fdr.length > 0)
        // {
        //     setTimeout(() => {
        //         this.renewAlertModal = true;
        //         this.renewalData = this.attributes.renewal_fdr;
        //     }, 1000);

        // }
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
        "fields.interest_rate_fixed": function () {
            this.fields.interest_rate = (parseFloat(this.fields.interest_rate_fixed) != NaN ? parseFloat(this.fields.interest_rate_fixed) : 0) + (parseFloat(this.fields.interest_rate_sofr) != NaN? parseFloat(this.fields.interest_rate_sofr) : 0);
            if (this.fields.interest_rate == NaN) {
                this.fields.interest_rate = 0;
            }
            // console.log(parseFloat(this.fields.interest_rate_fixed) != NaN ? parseFloat(this.fields.interest_rate_fixed) : 0);
            // console.log(parseFloat(this.fields.interest_rate_sofr) != NaN? parseFloat(this.fields.interest_rate_sofr) : 0);
            // console.log(this.fields.interest_rate);
        },
        "fields.interest_rate_sofr": function () {
            this.fields.interest_rate = (parseFloat(this.fields.interest_rate_fixed) != NaN ? parseFloat(this.fields.interest_rate_fixed) : 0) + (parseFloat(this.fields.interest_rate_sofr) != NaN? parseFloat(this.fields.interest_rate_sofr) : 0);
            if (this.fields.interest_rate == NaN) {
                this.fields.interest_rate = 0;
            }
        },
        "fields.payment_frequency": function () {
            this.fields.payment_frequency = this.fields.payment_frequency;
            console.log(this.fields.payment_frequency);
            if(this.fields.payment_frequency == 'quarterly'){
                this.payment_frequency_limit = 90;
            }

            if(this.fields.payment_frequency == 'monthly'){
                this.payment_frequency_limit = 30;
            }
        },
    },

    methods: {
        async getUnitWiseBankAcc(){
            // await axios
            // .post(`/accounting/ltl-bank-accounts/`+this.fields.unit_id)
            // .then((res) => {
            //     if (res.status == 200) {
                    
            //     } else {
            //         console.log(res.data);
            //     }                
            // })
            // .catch((err) => {
            //     if (err && err.response && err.response.data && err.response.data.message) {
            //         $.notify(err.response.data.message, err.response.data.status)
            //     }

            //     this.activation = [];
            //     console.log(err);
            // });
        },
        effectChangeOnInstallments(key) {
            console.log("fires: " + key)

            if(this.editData.payment_frequency == 'quarterly') {
                this.payment_frequency_limit = 90;
            }

            if(this.editData.payment_frequency == 'monthly') {
                this.payment_frequency_limit = 30;
            }

            console.log(this.editData.payment_frequency);

            // let data = Object.values(this.editData);
            let prevKey = key > 0 ? key - 1 : 0;
            let installments = this.editData.installments;            

            let previousQuarter = installments[prevKey];
            let previousQuarterDate = key == 0 ? this.editData.start_date : previousQuarter.installment_date;
            let momentifyPreviousQuarterDate = moment(previousQuarterDate);

            let currentQuarter = installments[key];
            let currentQuarterDate = currentQuarter.installment_date;
            let momentifyCurrentQuarterDate = moment(currentQuarterDate);

            let currentQuarterDays = momentifyCurrentQuarterDate.diff(momentifyPreviousQuarterDate, 'days') 

            // let interestAmount = (parseFloat(previousQuarter.outstanding) * parseFloat(this.editData.interest_rate) / 100) / 360 * currentQuarterDays

            // this.editData.installments[key].installment_date = currentQuarterDate;
            // this.editData.installments[key].interest = this.floating2Point(interestAmount);
            // this.editData.installments[key].is_changed = true;
            
            // let lastKey = installments.length - 1
            // for(let x = key + 1; x <= lastKey; x++) {
            //     let prevKey = x - 1;
            //     let previousQuarter = installments[prevKey];
            //     let previousQuarterDate = previousQuarter.installment_date;
            //     let momentifyPreviousQuarterDate = moment(previousQuarterDate);

            //     let currentQuarter = installments[x];
            //     let currentQuarterDate = currentQuarter.installment_date;
            //     let momentifyCurrentQuarterDate = moment(currentQuarterDate);

            //     let interestAmount = (parseFloat(previousQuarter.outstanding) * parseFloat(this.editData.interest_rate) / 100) / 360 * 90

            //     this.editData.installments[x].installment_date = momentifyCurrentQuarterDate.add(90, 'days').format('YYYY-MM-DD');
            //     this.editData.installments[x].interest = this.floating2Point(interestAmount);
            //     this.editData.installments[x].is_changed = true;
            // }

            // this.editData.installments[key].edit_mode = false;

            let data = Object.values(this.editData);
            // let installments = this.editData.installments;

            let interestRate = this.editData.installments[key].interest_rate;
            let interestAmount = (parseFloat(this.editData.installments[key > 0 ? key - 1 : 0].outstanding) * parseFloat(interestRate) / 100) / 360 * currentQuarterDays
            this.editData.installments[key].interest = this.floating2Point(interestAmount);

            this.editData.installments[key].is_changed = true;

            let lastKey = installments.length - 1
            for(let x = key + 1; x <= lastKey; x++) {
                let prevKey = x > 0 ? x - 1 : 0;
                let previousQuarter = installments[prevKey];
                let previousQuarterDate = previousQuarter.installment_date;
                let momentifyPreviousQuarterDate = moment(previousQuarterDate);

                this.editData.installments[x].interest_rate = interestRate;

                let interestAmount = (parseFloat(previousQuarter.outstanding) * parseFloat(interestRate) / 100) / 360 * this.payment_frequency_limit
                this.editData.installments[x].interest = this.floating2Point(interestAmount);

                this.editData.installments[x].installment_date = momentifyPreviousQuarterDate.add(this.payment_frequency_limit, 'days').format('YYYY-MM-DD');
                this.editData.installments[x].is_changed = true;
            }
        },

        async createNewDraw(data) {
            await axios.post(`ltl/${data.id}/draws`, this.newDrawField)
                        .then(res => {
                            if (res.status == 201) {
                                this.viewDrawsData.draws.push(res.data.data);

                                this.viewDrawsData.draw_amount = parseFloat(this.viewDrawsData.draw_amount) + parseFloat(res.data.data.draw_amount);

                                this.newDrawField = null;
                                $.notify('New draws created', 'success');
                            }
                        })
                        .catch(err => {
                            console.log(err)
                            if (err && err.response && err.response.data && err.response.data.message) {
                                $.notify(err.response.data.message, 'error');
                            }
                        })
        },
        createNewDrawFields() {
            this.newDrawField = {
                'draw_date': '',
                'draw_amount': 0
            }
        },
        editAction(key) {
            console.log('nuk: '+key);
            this.editData.installments[key].edit_mode = true;
        },
        cancelAction(key) {
            this.editData.installments[key].edit_mode = false;
            this.editData.installments[key].installment_date = this.editData.installments[key].backup.installment_date;
            this.editData.installments[key].interest = this.editData.installments[key].backup.interest;
            this.editData.installments[key].interest_rate = this.editData.installments[key].backup.interest_rate;

            let installments = this.editData.installments;
            this.editData.installments[key].is_changed = false;

            let lastKey = installments.length - 1
            for(let x = key + 1; x <= lastKey; x++) {
                let prevKey = x - 1;
                // console.log(prevKey)
                let previousQuarter = installments[prevKey];
                let previousQuarterDate = previousQuarter.installment_date;
                let momentifyPreviousQuarterDate = moment(previousQuarterDate);
                this.editData.installments[x].interest_rate = this.editData.installments[key].interest_rate

                let interestAmount = (parseFloat(previousQuarter.outstanding) * parseFloat(this.editData.installments[key].interest_rate) / 100) / 360 * this.payment_frequency_limit
                this.editData.installments[x].interest = this.floating2Point(interestAmount);

                this.editData.installments[x].installment_date = momentifyPreviousQuarterDate.add(this.payment_frequency_limit, 'days').format('YYYY-MM-DD');
                this.editData.installments[x].is_changed = false;
            }
        },
        saveAction(key) {
            this.editData.installments[key].edit_mode = false;

            // let data = Object.values(this.editData);
            // let installments = this.editData.installments;

            // this.editData.installments[key].is_changed = true;

            // let lastKey = installments.length - 1
            // for(let x = key + 1; x <= lastKey; x++) {
            //     let prevKey = x - 1;
            //     let previousQuarter = installments[prevKey];
            //     let previousQuarterDate = previousQuarter.installment_date;
            //     let momentifyPreviousQuarterDate = moment(previousQuarterDate);

            //     this.editData.installments[x].installment_date = momentifyPreviousQuarterDate.add(90, 'days').format('YYYY-MM-DD');
            //     this.editData.installments[x].is_changed = true;
            // }
        },
        // installmentDateChange(key) {
        //     let data = Object.values(this.editData);
        //     let prevKey = key - 1;
        //     let installments = this.editData.installments;

        //     let previousQuarter = installments[prevKey];
        //     let previousQuarterDate = previousQuarter.installment_date;
        //     let momentifyPreviousQuarterDate = moment(previousQuarterDate);

        //     let currentQuarter = installments[key];
        //     let currentQuarterDate = currentQuarter.installment_date;
        //     let momentifyCurrentQuarterDate = moment(currentQuarterDate);

        //     let currentQuarterDays = momentifyCurrentQuarterDate.diff(momentifyPreviousQuarterDate, 'days') 

        //     let interestAmount = (parseFloat(previousQuarter.outstanding) * parseFloat(this.editData.interest_rate) / 100) / 360 * currentQuarterDays

        //     this.editData.installments[key].installment_date = currentQuarterDate;
        //     this.editData.installments[key].interest = this.floating2Point(interestAmount);
        //     this.editData.installments[key].is_changed = true;
            
        //     let lastKey = installments.length - 1
        //     for(let x = key + 1; x <= lastKey; x++) {
        //         let prevKey = x - 1;
        //         let previousQuarter = installments[prevKey];
        //         let previousQuarterDate = previousQuarter.installment_date;
        //         let momentifyPreviousQuarterDate = moment(previousQuarterDate);

        //         let currentQuarter = installments[x];
        //         let currentQuarterDate = currentQuarter.installment_date;
        //         let momentifyCurrentQuarterDate = moment(currentQuarterDate);

        //         let interestAmount = (parseFloat(previousQuarter.outstanding) * parseFloat(this.editData.interest_rate) / 100) / 360 * 90

        //         this.editData.installments[x].installment_date = momentifyCurrentQuarterDate.add(90, 'days').format('YYYY-MM-DD');
        //         this.editData.installments[x].interest = this.floating2Point(interestAmount);
        //         this.editData.installments[x].is_changed = true;
        //     }
        // },
        async activateLoan() {
            let self = this;
            await axios
                .post(`/accounting/ltl/${this.activation[0].id}/active`)
                .then((res) => {
                    if (res.status == 200) {
                        $.notify(res.data.message, res.data.status)

                        let index = self.options.responseData.findIndex(i => {
                            return i.id == self.activation[0].id
                        })
                        // console.log(index)

                        if (index != -1) {
                            // console.log(self.options.responseData[index])
                            self.options.responseData[index].status = 'active';
                        }
                        this.activation = [];
                    } else {
                        console.log(res.data);
                    }
                    
                })
                .catch((err) => {
                    if (err && err.response && err.response.data && err.response.data.message) {
                        $.notify(err.response.data.message, err.response.data.status)
                    }

                    this.activation = [];
                    console.log(err);
                });
            
        },
        validateForm() {
            let error = 0;

            if (this.fields.unit_id.length == 0) {
                this.errors.unit_id = ['Please select an unit'];
                error++;
            }
            if (this.fields.bank_id == undefined || this.fields.bank_id.length == 0) {
                this.errors.bank_id = ['Please select a bank'];
                error++;
            }
            if (this.fields.loan_periods.length == 0) {
                this.errors.loan_periods = ['Please mention loan period'];
                error++;
            }
            if (this.fields.start_date.length == 0) {
                this.errors.start_date = ['Please select loan start date'];
                error++;
            }
            if (this.fields.end_date.length == 0) {
                this.errors.end_date = ['End date is not defined']
                error++;
            }
            if (this.fields.total_number_of_quarter.length == 0) {
                this.errors.total_number_of_quarter = ['Instalment number is not defined']
                error++;
            }
            // if (this.fields.only_interest_payable_quarter.length == 0) {
            //     this.errors.only_interest_payable_quarter = ['Only interest payable quarter is not defined']
            //     error++;
            // }
            if (this.fields.principal.length == 0) {
                this.errors.principal = ['Principal amount is not defined']
                error++;
            }
            if (this.fields.interest_rate.length == 0) {
                this.errors.interest_rate = ['Interest rate is not defined']
                error++;
            }
            if (this.fields.grace_period.length == 0) {
                this.errors.grace_period = ['Grace period is not defined']
                error++;
            }

            return error == 0;
        },
        generate() {
            if (this.validateForm()) {
                this.paymentTable = [];

                let outStandingBalance = this.floating2Point(parseFloat(this.fields.principal));
                let interestRate = this.floating2Point(parseFloat(this.fields.interest_rate));

                if (this.fields.payment_frequency == 'quarterly') {
                    let onlyPrincipalQuarter = this.totalNumberOfQuarter - this.quarterTillGracePeriod;
                    // console.log(outStandingBalance);
                    for (let i = 0; i <= this.quarterTillGracePeriod - 1; i++) {
                        let x = {
                            'serial': i + 1,
                            'date': this.quarterDates[i],
                            'interest_amount': (outStandingBalance * interestRate / 100) / 360 * this.payment_frequency_limit,
                            'principal': 0,
                            'outstanding_amount': outStandingBalance
                        };

                        this.paymentTable.push(x);
                    }

                    let principalQuarterAmount = this.floating2Point((outStandingBalance / parseFloat(onlyPrincipalQuarter)));

                    let paymentPayableLength = this.paymentTable.length;

                    for (let i = paymentPayableLength; i <= this.totalNumberOfQuarter - 1; i++) {
                        let x = {
                            'serial': i + 1,
                            'date': this.quarterDates[i],
                            'interest_amount': this.floating2Point((outStandingBalance * this.fields.interest_rate / 100) / 360 * this.payment_frequency_limit),
                            'principal': principalQuarterAmount,
                            'outstanding_amount': this.floating2Point(outStandingBalance - principalQuarterAmount)
                        }
                        outStandingBalance = this.floating2Point(outStandingBalance - principalQuarterAmount);

                        this.paymentTable.push(x);
                    }
                }

                if (this.fields.payment_frequency == 'monthly') {
                    // write your code here
                    let monthly_principal = this.totalNumberOfQuarter - this.quarterTillGracePeriod;
                    // console.log(outStandingBalance);
                    for (let i = 0; i <= this.quarterTillGracePeriod - 1; i++) {
                        let x = {
                            'serial': i + 1,
                            'date': this.monthDates[i],
                            'interest_amount': (outStandingBalance * interestRate / 100) / 360 * this.payment_frequency_limit,
                            'principal': 0,
                            'outstanding_amount': outStandingBalance
                        };

                        this.paymentTable.push(x);
                    }

                    let monthlyPrincipalAmount = this.floating2Point((outStandingBalance / parseFloat(monthly_principal)));

                    let paymentPayableLength = this.paymentTable.length;

                    for (let i = paymentPayableLength; i <= this.totalNumberOfQuarter - 1; i++) {
                        let x = {
                            'serial': i + 1,
                            'date': this.monthDates[i],
                            'interest_amount': this.floating2Point((outStandingBalance * this.fields.interest_rate / 100) / 360 * this.payment_frequency_limit),
                            'principal': monthlyPrincipalAmount,
                            'outstanding_amount': this.floating2Point(outStandingBalance - monthlyPrincipalAmount)
                        }
                        outStandingBalance = this.floating2Point(outStandingBalance - monthlyPrincipalAmount);

                        this.paymentTable.push(x);
                    }
                }
                
                this.totalInterestAmount = this.floating2Point(Object.values(this.paymentTable).reduce(function (result, item) { return result + item.interest_amount; }, 0));
                
                this.fields.interest_amount = this.totalInterestAmount;

                this.totalPrincipalAmount = this.floating2Point(Object.values(this.paymentTable).reduce(function (result, item) { return result + item.principal; }, 0));

                this.principalRoundingDiff = parseFloat(this.fields.principal) - this.totalPrincipalAmount;

                this.fields.adjustment = this.floating2Point(this.principalRoundingDiff);

                this.adjustedPrincipal = this.totalPrincipalAmount + this.principalRoundingDiff;

                this.totalInterestWithTotalPrincipal = this.adjustedPrincipal + this.totalInterestAmount

                this.draftArea = true;
            } else {
                $.notify('Invalidate form', 'error');
            }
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
            // for (let i = 0; i < dropdownCollection.length; ++i) {
            //     let item = dropdownCollection[i];
            //     item.classList.remove("show");
            // }
        },
        //End::DataTable
        resetForm()
        {
            // this.fields = {
            //     id: '',
            //     unit_id: '',
            //     loan_periods: 7,
            //     start_date: '',
            //     end_date: '',
            //     total_number_of_quarter: '',
            //     principal: '',
            //     interest_rate: '',
            //     grace_period: 1.5,
            //     only_interest_payable_quarter: '',
            //     interest_amount: ''
            // };

            this.payment_frequency_limit = 90;

            this.fields = {
                id: '',
                unit_id: '',
                loan_type: 'deg',
                payment_frequency: 'quarterly',
                loan_periods: 7,
                start_date: '',
                end_date: '',
                total_number_of_quarter: '',
                principal: '',
                interest_rate_fixed: 0,
                interest_rate_sofr: 0,
                interest_rate: 0,
                grace_period: 1.5,
                only_interest_payable_quarter: '',
                interest_amount: '',
                currency_id: ''
            }
        },
        addLTL()
        {
            this.resetForm();
            this.btnLoader=false;
            // this.btnDisable=false;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Add New LTL';
        },
        async save()
        {
            // console.log("i am hit");
            // if(this.btnDisable)
            // {
            //     return;
            // }
            // console.log(this.validateForm())
            // console.log({...this.fields, ...{payment_table: this.paymentTable}})
            // if (this.validateForm()) {
                this.errors = {};
                this.btnDisable = true;
                this.btnLoader = true;
                await axios.post('ltl', {...this.fields, ...{payment_table: this.paymentTable}})
                            .then(res => {
                                this.btnLoader = false;
                                this.btnDisable = false;
                                $.notify(res.data.message,res.data.status);
                                if(res.data.status === 'success')
                                {
                                    this.getListData();
                                    this.resetForm();
                                    this.dialog = false;
                                }else{
                                    this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                                }
                            })
                            .catch(err=>{
                                console.log(err);
                            });
            // } else {
            //     this.$notify("Something went wrong while processing your data to the database", "error");
            // }
            
        },
        editItem(data,index)
        {
            console.log('nuk: '+index);
            this.btnLoader=false;
            this.btnDisable=false;
            this.editIndex = index;
            this.fields = {...data};
            this.fields.unit_id = parseInt(this.fields.unit_id);
            this.fields.owner_type = parseInt(this.fields.owner_type);
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `FDR ${data.code} Edit`;
        },
        viewDraws(data) {
            this.viewDrawsData = {};
            this.modalType = 'Details';
            this.modalTitle = `LTL ${data.code} Draws Details`;

            axios.get(`ltl/${data.id}/draws`)
                .then(res => {
                    this.viewDrawsData = res.data.data
                    this.viewDrawsModal = true;
                })
                .catch(err => {
                    console.log(err)
                })
        },
        viewItem(data, ev_sts = null) {
            console.log(ev_sts);
            this.early_settlement_view = ev_sts;

            this.viewData = {};
            this.modalType = 'Details';
            this.modalTitle = `LTL ${data.code} Details`;

            axios.get(`ltl/${data.id}`)
                .then(res => {
                    console.log(res);
                    this.viewData = res.data
                    this.viewModal = true;
                })
                .catch(err => {
                    console.log(err)
                })
        },
        activateModal(row) {
            this.activation.push(row);
        },
        editItem(data) {
            this.editData = {};
            this.modalType = 'Edit';
            this.modalTitle = `LTL ${data.code} Edit`;

            axios.get(`ltl/${data.id}`)
                .then(res => {
                    // console.log(res.data);
                    this.editData = res.data;
                    this.editModal = true;
                })
                .catch(err => {
                    console.log(err)
                })
        },
        async earlySettle(){
            //console.log(this.fields.early_settlement_date+", "+this.fields.excise_duty+", "+this.viewData.id);

            this.btnLoader = true;
            this.btnDisable = true;

            await axios.post(`ltl/early-settle/${this.viewData.id}`, {
                'early_settlement_date': this.fields.early_settlement_date,
                'excise_duty': this.fields.excise_duty
            })
                .then(res => {
                    if (res.data.type == 'success' && res.status == 200) {
                        $.notify(res.data.message, res.data.type);
                        this.viewData = {};
                        this.viewModal = false;

                        this.btnLoader = false;
                        this.btnDisable = false;  
                        this.getListData();
                    }
                })
                .catch(err => {
                    $.notify('Unable to update', 'error')
                    console.log(err);
                });

        },
        async update()
        {
            await axios.put(`ltl/${this.editData.id}`, this.editData.installments)
                        .then(res => {
                            console.log(res); 
                            if (res.data.status == 'success' && res.status == 200) {
                                $.notify(res.data.message, res.data.status);

                                this.editModal = false;
                                this.editData = {}; 
                            }
                            // this.btnLoader = false;
                            // this.btnDisable = false;
                            // $.notify(res.data.message,res.data.status);
                            // if(res.data.status === 'success')
                            // {
                            //     this.getListData();
                            //     this.updateData = {};
                            //     this.renewalData.splice(this.updateIndex,1);
                            //     this.updateType = '';
                            //     this.updateIndex = '';
                            //     this.confirmModal = false;
                            //     this.renewAlertModal = false;
                            //     if(parseInt(this.updateType) === 2)
                            //     {
                            //         this.renewCode = res.data.code;
                            //         this.renewCodeModal = true;
                            //     }
                            // }else{
                            //     this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                            // }
                        })
                        .catch(err => {
                            $.notify('Unable to update', 'error')
                            console.log(err);
                        });

        },
        setUpdateData(fdr,index,type)
        {
            this.updateIndex = index;
            this.updateData = {...fdr};
            this.updateType = type;
            this.confirmModal = true;
        },

        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },

        // calculateInterestAmount()
        // {
        //     this.fields.interest_amount = 0;

        //     if(this.fields.principal && this.fields.interest_rate) {
        //         this.fields.interest_amount = (this.fields.principal * (this.fields.interest_rate / 100) / 360) * this.fields.loan_periods;
        //     }
        // },
        calculateAitAmount(fdr)
        {
            if(parseFloat(fdr.bank_interest_amount) > 0 && parseFloat(fdr.ait_rate) > 0)
            {
                fdr.ait_amount = parseFloat(fdr.bank_interest_amount * (fdr.ait_rate/100)).toFixed(2);
            }else{
                fdr.ait_amount = '';
            }
        },
        setEndDate()
        {
            
            // if(this.fields.start_date) {
                let startDate = moment(this.fields.start_date),
                    endDate = startDate.clone();
                
                if (this.fields.payment_frequency == 'quarterly') {
                    for (let i = 0; i <= this.totalNumberOfQuarter - 1; i++) {
                        endDate = endDate.add(this.payment_frequency_limit, 'days')
                        this.quarterDates.push(endDate.format('YYYY-MM-DD'));
                        // console.log(endDate.format('YYYY-MM-DD'))
                    }
                    
                    this.fields.end_date = this.quarterDates[this.quarterDates.length - 1];
                }

                if (this.fields.payment_frequency == 'monthly') {
                    for (let i = 0; i <= this.totalNumberOfQuarter - 1; i++) {
                        endDate = endDate.add(this.payment_frequency_limit, 'days')
                        this.monthDates.push(endDate.format('YYYY-MM-DD'));
                        // console.log(endDate.format('YYYY-MM-DD'))
                    }

                    this.fields.end_date = this.monthDates[this.monthDates.length - 1];
                }
                
                // console.log(endDate)
                // this.fields.maturity_date = moment(this.fields.opening_date).add(parseInt(this.fields.tenor_days),'days').format('YYYY-MM-DD');
            // }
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
.infoLabel{
    border: 2px solid #00b9ff;
    padding: 2px 5px;
    color: #00b9ff;
    border-radius: 5px;
}
.successLabel{
    border: 2px solid #38c172;
    padding: 2px 5px;
    color: #38c172;
    border-radius: 5px;
}
.primaryLabel{
    border: 2px solid #089bab;
    padding: 2px 5px;
    color: #089bab;
    border-radius: 5px;
}
.warningLabel{
    border: 2px solid orange;
    padding: 2px 5px;
    color: orange;
    border-radius: 5px;
}
.dangerLabel{
    border: 2px solid red;
    padding: 2px 5px;
    color: red;
    border-radius: 5px;
}
.violetLabel{
    border: 2px solid #2d3a9f;
    padding: 2px 5px;
    color: #2d3a9f;
    border-radius: 5px;
}

#right_modal_item .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
#right_modal_item .modal-header {
    display: flex;
    align-items: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
#right_modal_item .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
#right_modal_item .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
</style>

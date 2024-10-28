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
                                <button v-if="renewalData.length > 0" class="btn btn-success btn-sm mr-3" @click="renewAlertModal = true;btnDisable=false;btnLoader=false;">
                                    <i class="fa fa-th-list"></i> Renew List
                                </button>
                                <button class="btn btn-primary btn-sm" @click="addFDR">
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
                                            <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.renew_alert) == 1 ? 'background:#ffdddd;' : (parseInt(row.encash_type) === 2 ? 'background:rgb(222, 255, 236, 0.5);' : (parseInt(row.encash_type) === 3 ? 'background:rgb(210, 215, 255, 0.5);' : ''))">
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
                                                        <template v-else-if="column.key === 'credit_bank'">
                                                            {{ attributes.banks[row.cb_id].bank }}
                                                        </template>
                                                        <template v-else-if="column.key === 'debit_bank'">
                                                            {{ attributes.banks[row.db_id].bank }}
                                                        </template>
                                                        <template v-else-if="column.key === 'renewal_ref_id'">
                                                            {{ row.renewal_ref_id ? row.reference_fdr : '' }}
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
                                                                <a type="button" v-if="parseInt(row.encash_type) === 1" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="encashItem(row)"><i class="ace-icon fa fa-money text-success bigger-120"></i> <span class="text-black">Encash</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewItem(row)"><i class="ace-icon fa fa-eye text-warning bigger-120"></i> <span class="text-black">View</span>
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

        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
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
                                                 :reduce="(unit) => unit.hr_unit_id" id="unit_id" placeholder="Select Please">
                                                </v-select>
                                                <label for="unit_id">Unit</label>
                                                <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label">
                                                <v-select v-model="fields.cb_id" :options="fields.unit_id ? Object.values(attributes.credit_banks).filter(item => parseInt(item.unit_id) === parseInt(fields.unit_id)) : Object.values(attributes.credit_banks)" label="bank"
                                                 :reduce="(bank) => bank.id" id="cb_id" placeholder="Select Please">
                                                </v-select>
                                                <label for="cb_id">Bank</label>
                                                <small v-if="errors.cb_id" class="text-danger">{{ errors.cb_id[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.db_id" :options="fields.unit_id ? Object.values(attributes.debit_banks).filter(item => parseInt(item.unit_id) === parseInt(fields.unit_id)) : Object.values(attributes.debit_banks)" label="bank"
                                                 :reduce="(bank) => bank.id" id="db_id" placeholder="Select Please">
                                                </v-select>
                                                <label for="db_id">FDR Create To</label>
                                                <small v-if="errors.db_id" class="text-danger">{{ errors.db_id[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.owner_type" :options="types" label="key"
                                                 :reduce="(type) => type.value" id="owner_type" placeholder="Select Please">
                                                </v-select>
                                                <label for="owner_type">Owner</label>
                                                <small v-if="errors.owner_type" class="text-danger">{{ errors.owner_type[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="date" v-model="fields.opening_date" class="form-control" @change="setMaturityDate" id="opening_date">
                                                <label for="opening_date">Opening Date</label>
                                                <small v-if="errors.opening_date" class="text-danger">{{ errors.opening_date[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="date" v-model="fields.maturity_date" @change="setMaturityDate" class="form-control" id="maturity_date">
                                                <label for="maturity_date">Maturity Date</label>
                                                <small v-if="errors.maturity_date" class="text-danger">{{ errors.maturity_date[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.tenor_days" class="form-control text-right" min="1" id="tenor_days">
                                                <!--  @input="calculateInterestAmount();setMaturityDate();" -->
                                                <label for="tenor_days">Tenor Days</label>
                                                <small v-if="errors.tenor_days" class="text-danger">{{ errors.tenor_days[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="fields.fund_source" class="form-control" id="fund_source">
                                                <label for="fund_source">Source Of Fund</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.amount" @input="calculateInterestAmount" class="form-control text-right" min="1" id="amount">
                                                <label for="amount">FDR Amount</label>
                                                <small v-if="errors.amount" class="text-danger">{{ errors.amount[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.interest_rate" @input="calculateInterestAmount" class="form-control text-right" min="1" id="interest_rate">
                                                <label for="interest_rate">Interest Rate</label>
                                                <small v-if="errors.interest_rate" class="text-danger">{{ errors.interest_rate[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.interest_amount" readonly class="form-control text-right" min="1" id="interest_amount">
                                                <label for="interest_amount">Interest Amount</label>
                                                <small v-if="errors.interest_amount" class="text-danger">{{ errors.interest_amount[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="fields.bank_ref_no" class="form-control" id="bank_ref_no">
                                                <label for="bank_ref_no">Reference No.</label>
                                            </div>
                                        </div>                                        
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label">
                                                <v-select v-model="fields.lb_id" :options="fields.unit_id ? Object.values(attributes.banks).filter(item => parseInt(item.unit_id) === parseInt(fields.unit_id)) : Object.values(attributes.banks)" label="bank"
                                                 :reduce="(bank) => bank.id" id="lb_id" placeholder="Select Please">
                                                </v-select>
                                                <label for="lb_id">Lien Bank</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="fields.lien_purpose" class="form-control" id="lien_purpose">
                                                <label for="lien_purpose">Lien Purpose</label>
                                            </div>
                                        </div>                                        
                                    </div>
                                </div>
                                <div class="row pt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                        <button type="button" class="btn btn-sm btn-primary"  @click="save()" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Save</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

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
                                    <button type="button" class="btn btn-outline-success btn-sm" @click="update" :disabled="btnDisable">
                                        <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-check-square"></i> Yes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="renewCodeModal" tabindex="-1"  role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;z-index: 999999 !important;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-sm right-modal-width">
                <div class="modal-content">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center py-3 px-0">
                                    <h6 class="font-weight-bold">New FDR ERP Code is {{ renewCode }}</h6>
                                </div>
                                <div class="col-12 text-center pb-3">
                                    <button type="button" class="btn btn-outline-danger btn-sm" @click="renewCodeModal = false">
                                        <i class="fa fa-window-close"></i> Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Start :: Renew/Encash Alert Modal-->
        <div id="right_modal_item" v-if="renewAlertModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white text-left">
                        <div class="col-md-5 d-flex">
                            <a class="view prev_btn-job text-white" @click="renewAlertModal = false" title="Hide Modal">
                            <i class="las la-chevron-left text-white" style="border: 1px solid #ffffff;"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right">FDR Auto Renew List </h5>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid pt-3">
                            <div class="row">
                                <div class="col-md-12 table-responsive" style="height: 80vh;">
                                    <table class="table table-sm table-bordered" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="text-center">SL</th>
                                                <th class="text-center">ERP Code</th>
                                                <th class="text-center">Unit</th>
                                                <th class="text-center">Bank</th>
                                                <th class="text-center">FDR Create To</th>
                                                <th class="text-center">Opening Date</th>
                                                <th class="text-center">FDR Amount (BDT)</th>
                                                <th class="text-center">Interest Rate</th>
                                                <th class="text-center">Tenor Days</th>
                                                <th class="text-center">Interest Amount (BDT)</th>
                                                <th class="text-center">Maturity Date</th>
                                                <th class="text-center">Owner</th>
                                                <th class="text-center">Final Interest Amount (BDT)</th>
                                                <th class="text-center">AIT Rate</th>
                                                <th class="text-center">AIT Amount (BDT)</th>
                                                <th class="text-center">Renew Interest Rate</th>
                                                <th class="text-center">Excise Duty (BDT)</th>
                                                <th class="text-center">Encash To</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="renewalData.length > 0">
                                                <tr v-for="(fdr,i) in renewalData" :key="i">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center" style="white-space: nowrap;"><span class="text-primary font-weight-bold">{{ fdr.code }}</span></td>
                                                    <td class="text-center" style="white-space: nowrap;">{{ attributes.units[fdr.unit_id].hr_unit_short_name }}</td>
                                                    <td class="text-center" style="white-space: nowrap;">{{ attributes.banks[fdr.cb_id].bank }}</td>
                                                    <td class="text-center" style="white-space: nowrap;">{{ attributes.banks[fdr.db_id].bank }}</td>
                                                    <td class="text-center" style="white-space: nowrap;">{{ dateFormat(fdr.opening_date) }}</td>
                                                    <td style="white-space: nowrap;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(fdr.amount) }}</td>
                                                    <td class="text-right">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(fdr.interest_rate) }}%</td>
                                                    <td class="text-center">{{ fdr.tenor_days }}</td>
                                                    <td style="white-space: nowrap;">
                                                        {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(fdr.interest_amount) }}
                                                    </td>
                                                    <td class="text-center" style="white-space: nowrap;">{{ dateFormat(fdr.maturity_date) }}</td>
                                                    <td class="text-center">
                                                        <span :class="parseInt(fdr.owner_type) === 1 ? 'warningLabel' : 'dangerLabel'">{{ parseInt(fdr.owner_type) === 1 ? 'Company' : 'Md. Sir' }}</span>
                                                    </td>
                                                    <td>
                                                        <input type="number" v-model="fdr.bank_interest_amount" @input="calculateAitAmount(fdr)" class="form-control text-right" style="width:100px;" />
                                                    </td>
                                                    <td>
                                                        <input type="number" v-model="fdr.ait_rate" @input="calculateAitAmount(fdr)" class="form-control text-right" style="width:100px;" />
                                                    </td>
                                                    <td>
                                                        <input type="number" v-model="fdr.ait_amount" class="form-control text-right" style="width:100px;" />
                                                    </td>
                                                    <td>
                                                        <input type="number" v-model="fdr.renew_interest_rate" class="form-control text-right" style="width:100px;" />
                                                    </td>
                                                    <td>
                                                        <input type="number" v-model="fdr.excise_duty" class="form-control text-right" style="width:100px;" />
                                                    </td>
                                                    <td>
                                                    <v-select v-model="fdr.eb_id" :value="fdr.cb_id" style="width:250px;" :options="Object.values(attributes.banks).filter(item => parseInt(item.unit_id) === parseInt(fdr.unit_id))" label="bank"
                                                    :reduce="(bank) => bank.id" :id="`eb_id_${i}`" placeholder="Select Please">
                                                    </v-select>
                                                    </td>
                                                    <td class="text-center" style="white-space: nowrap;">
                                                        <button type="button" class="btn btn-sm btn-outline-primary mr-3" @click="setUpdateData(fdr,i,2)">Renew</button>
                                                        <button type="button" class="btn btn-sm btn-outline-success" @click="setUpdateData(fdr,i,1)">Encash</button>
                                                    </td>
                                                </tr>
                                            </template>
                                            <template v-else>
                                                <tr>
                                                    <td colspan="15" class="text-center text-danger">No Data Availbale</td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                            data-original-title="Back" class="btn btn-danger btn-sm" @click="renewAlertModal = false">
                            <i class="fa fa-window-close"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Renew/Encash Alert Modal-->

        <!-- Start :: Encash Modal-->
        <div id="right_modal_item" v-if="encashModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white text-left">
                        <div class="col-md-5 d-flex">
                            <a class="view prev_btn-job text-white" @click="encashModal = false" title="Hide Modal">
                            <i class="las la-chevron-left text-white" style="border: 1px solid #ffffff;"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right">FDR Encash</h5>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid pt-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-sm table-bordered" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="text-center">ERP Code</th>
                                                <th class="text-center">Unit</th>
                                                <th class="text-center">Bank</th>
                                                <th class="text-center">FDR Create To</th>
                                                <th class="text-center">Opening Date</th>
                                                <th class="text-center">FDR Amount (BDT)</th>
                                                <th class="text-center">Interest Rate</th>
                                                <th class="text-center">Tenor Days</th>
                                                <th class="text-center">Interest Amount (BDT)</th>
                                                <th class="text-center">Maturity Date</th>
                                                <th class="text-center">Owner</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center" style="white-space: nowrap;"><span class="text-primary font-weight-bold">{{ encashData.code }}</span></td>
                                                <td class="text-center" style="white-space: nowrap;">{{ attributes.units[encashData.unit_id].hr_unit_short_name }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ attributes.banks[encashData.cb_id].bank }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ attributes.banks[encashData.db_id].bank }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ dateFormat(encashData.opening_date) }}</td>
                                                <td style="white-space: nowrap;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(encashData.amount) }}</td>
                                                <td class="text-right">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(encashData.interest_rate) }}%</td>
                                                <td class="text-center">{{ encashData.tenor_days }}</td>
                                                <td style="white-space: nowrap;">
                                                    {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(encashData.interest_amount) }}
                                                </td>
                                                <td class="text-center" style="white-space: nowrap;">{{ dateFormat(encashData.maturity_date) }}</td>
                                                <td class="text-center">
                                                    <span :class="parseInt(encashData.owner_type) === 1 ? 'warningLabel' : 'dangerLabel'">{{ parseInt(encashData.owner_type) === 1 ? 'Company' : 'Md. Sir' }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <br>
                                    <table class="table table-sm table-bordered" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Final Interest Amount (BDT)</th>
                                                <th class="text-center">AIT Rate</th>
                                                <th class="text-center">AIT Amount (BDT)</th>
                                                <th class="text-center">Excise Duty (BDT)</th>
                                                <th class="text-center">Encash To</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <input type="number" v-model="encashData.bank_interest_amount" @input="calculateAitAmount(encashData)" class="form-control text-right"  />
                                                </td>
                                                <td>
                                                    <input type="number" v-model="encashData.ait_rate" @input="calculateAitAmount(encashData)" class="form-control text-right"  />
                                                </td>
                                                <td>
                                                    <input type="number" v-model="encashData.ait_amount" class="form-control text-right"  />
                                                </td>
                                                <td>
                                                    <input type="number" v-model="encashData.excise_duty" class="form-control text-right"  />
                                                </td>
                                                <td>
                                                <v-select v-model="encashData.eb_id" :value="encashData.cb_id" :options="Object.values(attributes.banks).filter(item => parseInt(item.unit_id) === parseInt(encashData.unit_id))" label="bank"
                                                :reduce="(bank) => bank.id" id="eb_id" placeholder="Select Please" style="width: 300px;">
                                                </v-select>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                            data-original-title="Back" class="btn btn-danger btn-sm" @click="encashModal = false">
                            <i class="fa fa-window-close"></i> Close
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" :disabled="encashBtnDisable" @click="saveEncash()">
                            <i v-if="encashBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-check-square"></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Encash Modal-->

        <!-- Start :: Encash Modal-->
        <div id="right_modal_item" v-if="viewModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white text-left">
                        <div class="col-md-5 d-flex">
                            <a class="view prev_btn-job text-white" @click="viewModal = false" title="Hide Modal">
                            <i class="las la-chevron-left text-white" style="border: 1px solid #ffffff;"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right">FDR Encash</h5>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid pt-3">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-sm table-bordered" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="text-center">ERP Code</th>
                                                <th class="text-center">Unit</th>
                                                <th class="text-center">Bank</th>
                                                <th class="text-center">FDR Create To</th>
                                                <th class="text-center">Opening Date</th>
                                                <th class="text-center">FDR Amount (BDT)</th>
                                                <th class="text-center">Interest Rate</th>
                                                <th class="text-center">Tenor Days</th>
                                                <th class="text-center">Interest Amount (BDT)</th>
                                                <th class="text-center">Maturity Date</th>
                                                <th class="text-center">Owner</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center" style="white-space: nowrap;"><span class="text-primary font-weight-bold">{{ encashData.code }}</span></td>
                                                <td class="text-center" style="white-space: nowrap;">{{ attributes.units[encashData.unit_id].hr_unit_short_name }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ attributes.banks[encashData.cb_id].bank }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ attributes.banks[encashData.db_id].bank }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ dateFormat(encashData.opening_date) }}</td>
                                                <td style="white-space: nowrap;">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(encashData.amount) }}</td>
                                                <td class="text-right">{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(encashData.interest_rate) }}%</td>
                                                <td class="text-center">{{ encashData.tenor_days }}</td>
                                                <td style="white-space: nowrap;">
                                                    {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(encashData.interest_amount) }}
                                                </td>
                                                <td class="text-center" style="white-space: nowrap;">{{ dateFormat(encashData.maturity_date) }}</td>
                                                <td class="text-center">
                                                    <span :class="parseInt(encashData.owner_type) === 1 ? 'warningLabel' : 'dangerLabel'">{{ parseInt(encashData.owner_type) === 1 ? 'Company' : 'Md. Sir' }}</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <br>
                                    <table class="table table-sm table-bordered" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Final Interest Amount (BDT)</th>
                                                <th class="text-center">AIT Rate</th>
                                                <th class="text-center">AIT Amount (BDT)</th>
                                                <th class="text-center">Excise Duty (BDT)</th>
                                                <th class="text-center">Encash To</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <input type="number" v-model="encashData.bank_interest_amount" @input="calculateAitAmount(encashData)" class="form-control text-right"  />
                                                </td>
                                                <td>
                                                    <input type="number" v-model="encashData.ait_rate" @input="calculateAitAmount(encashData)" class="form-control text-right"  />
                                                </td>
                                                <td>
                                                    <input type="number" v-model="encashData.ait_amount" class="form-control text-right"  />
                                                </td>
                                                <td>
                                                    <input type="number" v-model="encashData.excise_duty" class="form-control text-right"  />
                                                </td>
                                                <td>
                                                <v-select v-model="encashData.eb_id" :value="encashData.cb_id" :options="Object.values(attributes.banks).filter(item => parseInt(item.unit_id) === parseInt(encashData.unit_id))" label="bank"
                                                :reduce="(bank) => bank.id" id="eb_id" placeholder="Select Please" style="width: 300px;">
                                                </v-select>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                            data-original-title="Back" class="btn btn-danger btn-sm" @click="viewModal = false">
                            <i class="fa fa-window-close"></i> Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Encash Modal-->
    </div>
</template>

<script>
import moment from 'moment';
export default {
    name:'FDR',
    data() {
        return {
            btnLoader:false,
            rbtnLoader:false,
            ebtnLoader:false,
            btnDisable:false,
            dialog: false,
            viewModal: false,
            renewAlertModal: false,
            confirmModal: false,
            encashModal:false,
            encashBtnDisable:false,
            encashBtnLoader:false,
            encashData:{},
            renewalData:[],
            modalType:'Add',
            modalTitle:'',
            fields:{},
            viewData:{},
            updateData:{},
            updateIndex:'',
            updateType:'',
            renewCode:'',
            renewCodeModal:false,
            errors:{},
            types:[{key:'Company',value:1},{key:'Md. Sir',value:2}],
            editIndex:'',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/accounting/fdr-data",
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
                        title: "ERP Code",
                        type: "text",
                        key: 'code',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Reference No.",
                        type: "text",
                        key: 'bank_ref_no',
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
                        key: 'credit_bank',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "FDR Create To",
                        type: "text",
                        key: 'debit_bank',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Opening Date",
                        type: "text",
                        key: "opening_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "FDR Amount (BDT)",
                        type: "text",
                        key: "amount",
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
                        title: "Tenor Days",
                        type: "text",
                        key: "tenor_days",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Interest Amount (BDT)",
                        type: "text",
                        key: "interest_amount",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Maturity Date",
                        type: "text",
                        key: "maturity_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Owner",
                        type: "text",
                        key: "owner_type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Status",
                        type: "text",
                        key: "encash_type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Ref. ERP Code",
                        type: "text",
                        key: "renewal_ref_id",
                        isVisible: true,
                        orderable: true,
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
        };
    },
    props: ['attributes'],
    created() {

    },
    mounted() {
        this.getListData();
        this.renewAlertModal = false;
        this.renewalData = [];
        if(this.attributes.renewal_fdr.length > 0)
        {
            setTimeout(() => {
                this.renewAlertModal = true;
                this.renewalData = this.attributes.renewal_fdr;
            }, 1000);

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
        resetForm()
        {
            this.fields = {
                id:'',
                unit_id:'',
                db_id:'',
                cb_id:'',
                lb_id:'',
                lien_purpose:'',
                opening_date:'',
                maturity_date:'',
                tenor_days:'',
                amount:'',
                interest_rate:'',
                interest_amount:'',
                owner_type:1,
                fund_source:'',
                per_day_interest:'',
                bank_ref_no:''
            };
        },
        addFDR()
        {
            this.resetForm();
            this.btnLoader=false;
            this.btnDisable=false;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Add New FDR';
        },
        async save()
        {
            if(this.btnDisable)
            {
                return;
            }
            this.errors = {};
            this.btnDisable = true;
            this.btnLoader = true;
            await axios.post('fdr',this.fields)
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
        },
        editItem(data,index)
        {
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
        encashItem(data){
            this.encashData = {};
            this.encashData = {...data,bank_interest_amount:'',ait_rate:'',ait_amount:'',excise_duty:'',eb_id:''};
            this.encashModal = true;
            this.encashBtnDisable = false;
            this.encashBtnLoader = false;
        },
        async saveEncash()
        {
            if(this.encashBtnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.encashData.bank_interest_amount)
            {
                flag = true;
                $.notify('Please enter bank interest amount','error');
            }
            if(!this.encashData.eb_id)
            {
                flag = true;
                $.notify('Please select encash to amount','error');
            }
            if(!flag){
                this.encashBtnDisable = true;
                this.encashBtnLoader = true;
                // const url = parseInt(this.updateType) === 1 ? 'fdr-encash' : 'fdr-renew';
                await axios.post('fdr-encash',this.encashData)
                .then(res => {
                    this.encashBtnDisable = false;
                    this.encashBtnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.encashData = {};
                        this.encashModal = false;
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }

        },
        viewItem(data){
            this.viewData = {};
            this.viewData = {...data};
            this.viewModal = true;
            this.modalType = 'Details';
            this.modalTitle = `FDR ${data.code} Details`;
        },
        async update()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.updateData.bank_interest_amount)
            {
                flag = true;
                $.notify('Please enter bank interest amount','error');
            }
            if(parseInt(this.updateType) === 1 && !this.updateData.eb_id)
            {
                flag = true;
                $.notify('Please select encash to amount','error');
            }
            if(!flag){
                this.btnDisable = true;
                this.btnLoader = true;
                const url = parseInt(this.updateType) === 1 ? 'fdr-encash' : 'fdr-renew';
                await axios.post(url,this.updateData)
                .then(res => {
                    this.btnLoader = false;
                    this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.updateData = {};
                        this.renewalData.splice(this.updateIndex,1);
                        this.updateType = '';
                        this.updateIndex = '';
                        this.confirmModal = false;
                        this.renewAlertModal = false;
                        if(parseInt(this.updateType) === 2)
                        {
                            this.renewCode = res.data.code;
                            this.renewCodeModal = true;
                        }
                    }else{
                        this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }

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

        calculateInterestAmount()
        {
            if(this.fields.amount && this.fields.interest_rate && this.fields.tenor_days)
            {
                const per_day_interest = (parseFloat(this.fields.amount) * parseFloat(this.fields.interest_rate/100))/360;
                this.fields.interest_amount = parseFloat(this.fields.tenor_days * per_day_interest).toFixed(2);
                this.fields.per_day_interest = per_day_interest;
            }
        },
        calculateAitAmount(fdr)
        {
            if(parseFloat(fdr.bank_interest_amount) > 0 && parseFloat(fdr.ait_rate) > 0)
            {
                fdr.ait_amount = parseFloat(fdr.bank_interest_amount * (fdr.ait_rate/100)).toFixed(2);
            }else{
                fdr.ait_amount = '';
            }
        },
        setMaturityDate()
        {
            if(this.fields.opening_date && this.fields.maturity_date)
            {
                //this.fields.maturity_date = moment(this.fields.opening_date).add(parseInt(this.fields.tenor_days),'days').format('YYYY-MM-DD');
                let date1 = new Date(this.fields.opening_date);
                let date2 = new Date(this.fields.maturity_date);
                let Difference_In_Time = date2.getTime() - date1.getTime();
                let Difference_In_Days = Math.round(Difference_In_Time / (1000 * 3600 * 24));
                this.fields.tenor_days = Difference_In_Days;
            }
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

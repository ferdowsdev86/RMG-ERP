<template>
    <div class="panel panel-info">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="options.filter.file_id" :options="dbdata.files" label="file_no"
                                        :reduce="file => file.id" id="file_id" placeholder="file no ..." multiple>
                                    </v-select>
                                    <label for="file_id">File No</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="options.filter.unit_id" :options="dbdata.units"
                                        label="hr_unit_short_name" :reduce="unit => unit.hr_unit_id" id="unit_id"
                                        placeholder="unit ..." multiple> </v-select>
                                    <label for="buyer_id">Unit</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="options.filter.buyer_id" :options="dbdata.buyers" label="b_name"
                                        :reduce="buyer => buyer.b_id" id="buyer_id" placeholder="buyer ..." multiple>
                                    </v-select>
                                    <label for="buyer_id">Buyer</label>
                                </div>
                            </div>
                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <v-select v-model="options.filter.bank_id" :options="dbdata.banks" label="bank_name"
                                        :reduce="b => b.id" id="bank_id" placeholder="bank ...">
                                    </v-select>
                                    <label for="bank_id">Lien Bank</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="ex_factory_date_from" type="date"
                                        placeholder="Issue Date From..."
                                        v-model.lazy="options.filter.issue_date_from" />
                                    <label for="ex_factory_date_from">Issue Date From</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="ex_factory_date_to" type="date"
                                        placeholder="Issue Date To..." v-model.lazy="options.filter.issue_date_to" />
                                    <label for="ex_factory_date_to">Issue Date To</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="ex_factory_date_from" type="date"
                                        placeholder="Expiry Date From..."
                                        v-model.lazy="options.filter.expiry_date_from" />
                                    <label for="ex_factory_date_from">Expiry Date From</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="ex_factory_date_to" type="date"
                                        placeholder="Expiry Date To..." v-model.lazy="options.filter.expiry_date_to" />
                                    <label for="ex_factory_date_to">Expiry Date To</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="ex_factory_date_from" type="date"
                                        placeholder="Last Shipment Date From..."
                                        v-model.lazy="options.filter.last_shipment_date_from" />
                                    <label for="ex_factory_date_from">Last Shipment Date From</label>
                                </div>
                            </div>

                            <div class="col-sm-4 col-md-2 px-1">
                                <div class="form-group m-0 has-float-label select-search-group">
                                    <input class="form-control float-right" id="ex_factory_date_to" type="date"
                                        placeholder="Last Shipment Date To..."
                                        v-model.lazy="options.filter.last_shipment_date_to" />
                                    <label for="ex_factory_date_to">Last Shipment Date To</label>
                                </div>
                            </div>


                            <div class="col-sm-12 col-md-10">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button"
                                        class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                            :key="show_per_page_index" class="dropdown-item"
                                            @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <div class="btn-group column-hide-show" role="group">
                                    <button id="per-page-dropdown" type="button"
                                        class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        <i class="lar la-eye-slash"></i>
                                    </button>
                                    <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                                        style="padding: 25px;">
                                        <div class="dropdown-item">
                                            <h6 class="bold">
                                                You can show or hide your specific column
                                            </h6>
                                        </div>
                                        <hr />
                                        <div class="dropdown-item scroll">
                                            <div class="row pt-2">
                                                <div class="col-12 d-flex justify-content-between"
                                                    v-for="(column, column_index) in options.columns"
                                                    :key="column_index" style="padding-bottom: 0px; padding-top: 3px;">
                                                    <h6>{{ column.title }}</h6>
                                                    <div
                                                        class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                        <input type="checkbox"
                                                            class="custom-control-input bg-primary float-right"
                                                            @change="column.isVisible = !column.isVisible"
                                                            :id="column_index" :checked="column.isVisible" />
                                                        <label class="custom-control-label" style="min-width: 0px;"
                                                            :for="column_index"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr />
                                        <div class="row">
                                            <div class="col-6"><button class="btn btn-sm btn-default" type="button"
                                                    @click="clearColumnHide">Uncheck All</button></div>
                                            <div class="col-6"><button class="btn btn-sm btn-default float-right"
                                                    type="button" @click="resetColumnHide">Clear</button></div>
                                        </div>
                                    </div>
                                </div>
                                <template>
                                    <a :href="getListDataExcel" class="btn btn-success btn-sm" target="_blank"> <i
                                            class="fa fa-file-excel-o"></i> Excel</a>
                                </template>
                                <a href="javascript:void(0)" @click.prevent="refreshTable"
                                    class="btn btn-primary btn-sm ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input"
                                        v-model.trim="options.request.search" autofocus
                                        placeholder="Type here to search..." />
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
                                                        :style="column.colType != undefined || column.colType == 'select_input' ? 'color: #000000' : ''"
                                                        v-for="(column, index) in options.columns"
                                                        v-if="column.isVisible" :key="index">
                                                        <template v-if="column.colType == undefined">
                                                            {{ column.title }}

                                                            <template v-if="column.orderable">
                                                                <span class="pull-right cursor-pointer"
                                                                    v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8595;
                                                                </span>
                                                                <span class="pull-right cursor-pointer"
                                                                    v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593;
                                                                </span>
                                                                <span class="pull-right cursor-pointer" v-else
                                                                    @click.prevent="orderable(column)">
                                                                    &#8593; &#8595;
                                                                </span>
                                                            </template>
                                                        </template>
                                                        <template
                                                            v-if="column.colType != undefined || column.colType == 'select_input'">
                                                            <div class="form-group m-0 has-float-label select-search-group"
                                                                style="min-width: 180px;">
                                                                <v-select v-model="options.filter.file_closing_status"
                                                                    :options="column.options" label="label"
                                                                    :reduce="item => item.value"
                                                                    id="file_closing_status"
                                                                    placeholder="file closing status ..."
                                                                    @input="getListData(dataUrl)"> </v-select>
                                                                <label for="buyer_id">File Closing Status</label>
                                                            </div>
                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData"
                                                    :key="row_index"
                                                    :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">

                                                    <td :style="`text-align:${column.textAlign}`"
                                                        v-if="column.isVisible"
                                                        v-for="(column, column_index) in options.columns"
                                                        :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>

                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'lc_contract_no'">
                                                                <span>{{ row[column.key] }}</span>
                                                            </template>

                                                            <template v-else-if="column.key === 'contract_qty'">
                                                                <span>{{ row.last_locked_amend ?
                                                                    row.last_locked_amend.contract_qty :'' }}</span>
                                                            </template>
                                                            <template v-else-if="column.key === 'contract_issue_date'">
                                                                <span>{{ parseInt(row.lsa_status) === 1 ? row.apparel_issue_date : row.contract_issue_date }}</span>
                                                            </template>
                                                            <template v-else-if="column.key === 'shipped_qty'">
                                                                <span>{{ row.total_invoice_qty ? row.total_invoice_qty :
                                                                    0 }}</span>
                                                            </template>
                                                            <template v-else-if="column.key === 'shipped_percentage'">
                                                                <span>{{ row.last_locked_amend && row.total_invoice_qty
                                                                    ?
                                                                    Math.round((row.total_invoice_qty/row.last_locked_amend.contract_qty)
                                                                    * 100) : 0 }}%</span>
                                                            </template>
                                                            <template v-else-if="column.key === 'remaining_qty'">
                                                                <span>{{ row.last_locked_amend ?
                                                                    ((row.last_locked_amend.contract_qty -
                                                                        (row.total_invoice_qty ? row.total_invoice_qty : 0))
                                                                    > 0 ? (row.last_locked_amend.contract_qty -
                                                                    (row.total_invoice_qty ? row.total_invoice_qty : 0))
                                                                    : 0) : 0 }}</span>
                                                            </template>

                                                            <template v-else-if="column.key === 'contract_value'">
                                                                <template v-if="row.mr_buyer_b_id === '44'">
                                                                    <span>{{ row.last_locked_amend ?
                                                                        numberFormat((row.last_locked_amend.contract_value)-((6/100)*(row.last_locked_amend.contract_value)), 2, '.', ','):''}}</span>
                                                                </template>
                                                                <template
                                                                    v-else-if="row.mr_buyer_b_id == 68 && row.lsa_status == 1">
                                                                    <span>{{ row.last_locked_amend ?
                                                                        numberFormat(row.last_locked_amend.lsa_value, 2, '.', ','):''}}</span>
                                                                </template>
                                                                <template v-else>
                                                                    <span>{{ row.last_locked_amend ?
                                                                        numberFormat(row.last_locked_amend.contract_value, 2, '.', ','):''
                                                                        }}</span>
                                                                </template>
                                                            </template>

                                                            <template v-else-if="column.key === 'shipped_value'">
                                                                <span>{{ row.total_invoice_value ?
                                                                    numberFormat(row.total_invoice_value, 2, '.', ',') : 0 }}</span>
                                                            </template>
                                                            <template v-else-if="column.key === 'remaining_value'">
                                                                <span>{{ row.last_locked_amend ?
                                                                    (((row.last_locked_amend.contract_value) - ((6 / 100) * (row.last_locked_amend.contract_value))
                                                                        - (row.total_invoice_value ? row.total_invoice_value
                                                                            : 0)) > 0 ?
                                                                        ((row.last_locked_amend.contract_value) - ((6 / 100) * (row.last_locked_amend.contract_value))
                                                                            - (row.total_invoice_value ? row.total_invoice_value
                                                                                : 0)) : 0).toFixed(2) :
                                                                    (
                                                                    (row.last_locked_amend.contract_value -
                                                                    (row.total_invoice_value ? row.total_invoice_value :
                                                                    0)) > 0 ?
                                                                    (row.last_locked_amend.contract_value -
                                                                    (row.total_invoice_value ? row.total_invoice_value :
                                                                    0)) : 0).toFixed(2)}}</span>
                                                            </template>

                                                            <template v-else-if="column.key === 'amend_info'">
                                                                <span class="label label-primary">{{
                                                                    row.last_locked_amend ?
                                                                    row.last_locked_amend.amend_no :'' }} ({{
                                                                    row.last_locked_amend ?
                                                                    row.last_locked_amend.elc_amend_date:'' }})</span>
                                                            </template>
                                                            <template v-else-if="column.key === 'lsd'">
                                                                <span class="label-danger"
                                                                    v-if="row.lsd > row.close_date">{{ row.lsd }}</span>
                                                                <span class="label-warning"
                                                                    v-else-if="row.lsd_count <= 15">{{ row.lsd }}</span>
                                                                <span class="label" v-else>{{ row.lsd }}</span>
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
                                                        <template v-else-if="column.type === 'component'">
                                                            <component :is="column.componentName"
                                                                :value="row[column.key]" />
                                                        </template>

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group">
                                                                <a type="button" data-toggle="dropdown"
                                                                    aria-haspopup="true" aria-expanded="true"
                                                                    title="Action" @click.prevent="closeAction">
                                                                    <i
                                                                        class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a type="button"
                                                                        :href="'/commercial/export/sales_contract/sales_contract_edit/' + row.id"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                        <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>

                                                                    <a type="button"
                                                                        :href="'/commercial/export/sales_contract/sales_contract_view/' + row.id"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                        <i
                                                                            class="text-warning fa fa-eye bigger-120"></i>
                                                                        <span class="text-black">View</span>
                                                                    </a>
                                                                    <template
                                                                        v-if="Object.values(row.sc_files).length > 0">
                                                                        <a :href="'/commercial/export/sales_contract/sales_contract_download/' + row.id"
                                                                            class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                            <i class="fa fa-download"
                                                                                :class="'text-success'"></i><span
                                                                                class="text-black">Download</span>
                                                                        </a>

                                                                    </template>

                                                                    <template v-if="row.last_locked_amend && row.last_locked_amend.sending_bank == 0">
                                                                        <a @click="returnAmendmentModal(row, row_index)"
                                                                            class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                            <i class="fa fa-arrow-circle-left"></i>
                                                                            <span class="text-black">Return</span>
                                                                        </a>
                                                                    </template>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        data-toggle="tooltip" data-placement="top"
                                                                        title="Sales Contract Forwarding"
                                                                        @click="viewLCAmendmentForwarding(row)">
                                                                        <i
                                                                            class="text-warning fa fa-file bigger-120"></i>
                                                                        <span class="text-black">{{ row.lc_contract_type
                                                                            === 'ELC' ? 'LC' : 'SC' }} Forwarding</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        data-toggle="tooltip" data-placement="top"
                                                                        title="Sales Contract Bank Guarantee"
                                                                        @click="scbgDialog = true; selectedItemForSCBG = row;">
                                                                        <i
                                                                            class="text-warning fa fa-file bigger-120"></i>
                                                                        <span class="text-black">Sales Contract Bank
                                                                            Guarantee</span>
                                                                    </a>
                                                                    <a v-if="[44, 170].includes(parseInt(row.mr_buyer_b_id))"
                                                                        :href="url + '/merch/sales_contract/report_pdf_download/' + row.id + '?type=comm_sales_contract'"
                                                                        type="button" target="_blank"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                        <i
                                                                            class="text-warning fa fa-file bigger-120"></i>
                                                                        <span class="text-black">Sales Contract (Commercial)</span>
                                                                    </a>
                                                                    <a v-if="row.mr_buyer_b_id == 68"
                                                                        :href="url + '/merch/sales_contract/report_pdf_download/' + row.id + '?type=lsa_sales_contract'"
                                                                        type="button" target="_blank"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                        <i
                                                                            class="text-warning fa fa-file bigger-120"></i>
                                                                        <span class="text-black">Sales Contract (Commercial)</span>
                                                                    </a>
                                                                    <a v-if="[197].includes(parseInt(row.mr_buyer_b_id))"
                                                                        :href="url + '/merch/sales_contract/amendment_report_pdf_download_centric/' + row.id + '?lsa=1'"
                                                                        type="button" target="_blank"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                        <i
                                                                            class="text-warning fa fa-file bigger-120"></i>
                                                                        <span class="text-black">Sales Contract (Commercial)</span>
                                                                    </a>
                                                                    <a :href="url + '/merch/sales_contract/report_pdf_download/' + row.id"
                                                                        type="button" target="_blank"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                        <i
                                                                            class="text-warning fa fa-file bigger-120"></i>
                                                                        <span class="text-black">Sales Contract
                                                                            (Merchandising)</span>
                                                                    </a>
                                                                    <template v-if="row.last_locked_amend">
                                                                        <a v-if="row.mr_buyer_b_id == 47 && row.last_locked_amend?.last_amend_no != 0"
                                                                            :href="url + '/merch/sales_contract/report_amend_pdf_download/' + row.id"
                                                                            type="button" target="_blank"
                                                                            class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                            <i
                                                                                class="text-warning fa fa-file bigger-120"></i>
                                                                            <span class="text-black">Amendment
                                                                                Report</span>
                                                                        </a>
                                                                    </template>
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
                                                <a class="page-link" @click.prevent="getListData(options.links.first)">
                                                    <i class="las la-angle-double-left"></i> First </a>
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
                                                <a class="page-link" @click.prevent="getListData(options.links.last)">
                                                    Last <i class="las la-angle-double-right"></i> </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Start :: Return to Merchandiser modal -->
                <div id="splTrack-modal" v-if="returnAmendmentModalDialog" role="dialog" aria-labelledby="sizeLabel"
                    class="modal fade show"
                    style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
                    aria-modal="true">
                    <div role="document" class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title text-primary">Return to Merchandiser</h4>
                                <button type="button" class="close" @click="returnAmendmentModalDialog = false">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 0px 15px;">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group has-required has-float-label">
                                                    <textarea rows="3" cols="50" v-model="inputField.commentAmendment"
                                                        class="form-control" autocomplete="off"
                                                        style="height: 127px !important;">
                                    </textarea>
                                                    <label for="comment">Comment</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer text-right">
                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                                        data-original-title="Back" class="btn btn-primary btn-sm"
                                        @click="returnAmendmentToMerch">Return</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- End :: Return to Merchandiser modal -->

                <!-- Submission of bank Guarantee modal -->

                <div id="splTrack-modal" v-if="scbgDialog" role="dialog" aria-labelledby="sizeLabel"
                    class="modal fade show"
                    style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
                    aria-modal="true">
                    <div role="document" class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title text-primary">Sales Contract Bank Guarantee</h4>

                            </div>
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 0px 15px;">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group has-required has-float-label">
                                                    <v-select class="select-data" v-model="scbgInput.bank
                                                        " :options="[
                                                    'Citibank'
                                                ]" placeholder="Choose bank..."></v-select>

                                                    <label for="bank"> Bank </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer text-right">
                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                                        data-original-title="Back" class="btn btn-primary btn-sm"
                                        @click="viewScbg()">Done</a>
                                    <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                                        data-original-title="Back" class="btn btn-danger btn-sm"
                                        @click="scbgDialog = false">Close</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Submission of bank Guarantee modal -->

                <!-- Return modal -->
                <LCForwarding v-if="lcForwardingModal" :item="lcForwardingData"
                    @hideModal="lcForwardingModal = false" />
                <LCAmendmentForwarding v-if="lcAmendmentForwardingModal" :item="lcAmendmentForwardingData"
                    @hideModal="lcAmendmentForwardingModal = false" />
                <SalesContractBankGuaranteeModal v-if="ScbgModal" :item="ScbgData" :scbgInput="scbgInput"
                    @hideModal="ScbgModal = false" />

            </div>
        </div>
        <!-- /.page-content -->
    </div>
</template>

<script>
import moment from "moment";
import LCForwarding from "./LCForwarding";
import LCAmendmentForwarding from "./LCAmendmentForwarding";
import SalesContractBankGuaranteeModal from "./SalesContractBankGuaranteeModal";

export default {
    name: "SalesContract",
    components: {
        LCForwarding,
        LCAmendmentForwarding,
        SalesContractBankGuaranteeModal,
    },
    data() {
        return {
            urlData: '',
            url: window.location.origin,
            filterLcContractNo: "",
            filterBuyer: "",
            dialogDelete: false,
            dialog: false,
            returnAmendmentModalDialog: false,
            lcForwardingModal: false,
            lcAmendmentForwardingModal: false,
            lcForwardingData: {},
            lcAmendmentForwardingData: {},
            selectedIndex: "",
            scbgDialog: false,
            selectedItemForSCBG: null,
            scbgInput: {
                bank: "",
            },
            ScbgData: {},
            ScbgModal: false,
            inputField: {
                comment: "",
                commentAmendment: "",
                selected_sales_contact_id: null,
            },
            fields: {
                name: "",
                symbol: "",
            },
            fieldsEdit: {
                name: "",
                symbol: "",
                id: "",
            },

            search: "",
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/export/sales_contract/datatable",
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
                        textAlign: "center",
                    },
                    {
                        title: "Export LC / Contract No",
                        type: "text",
                        key: "lc_contract_no",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "File No",
                        type: "text",
                        key: "file_no",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "unit_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "b_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Contract Qty",
                        type: "text",
                        key: "contract_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Shipped Qty",
                        type: "text",
                        key: "shipped_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Shipped Percentage",
                        type: "text",
                        key: "shipped_percentage",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Remaining Qty",
                        type: "text",
                        key: "remaining_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Contract Value",
                        type: "text",
                        key: "contract_value",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Shipped Value",
                        type: "text",
                        key: "shipped_value",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Remaining Value",
                        type: "text",
                        key: "remaining_value",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Contract Issue Date",
                        type: "text",
                        key: "contract_issue_date",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    // {
                    //     title: "BTB Value",
                    //     type: "text",
                    //     key: "btb_value",
                    //     isVisible: true,
                    //     orderable: true,
                    //     textAlign: "center",
                    // },
                    // {
                    //     title: "Value Used (%)",
                    //     type: "text",
                    //     key: "percentage",
                    //     isVisible: true,
                    //     orderable: true,
                    //     textAlign: "center",
                    // },
                    {
                        title: "Contract Type",
                        type: "text",
                        key: "lc_contract_type",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Expiry Date",
                        type: "text",
                        key: "close_date",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Last Shipment Date",
                        type: "text",
                        key: "lsd",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "File Closing Status",
                        type: "text",
                        colType: "select_input",
                        options: [
                            { label: 'Open', value: 'Open' },
                            { label: 'Initial File Closed', value: 'Initial File Closed' },
                        ],
                        callback: 'getListData',
                        key: "file_closing_status",
                        isVisible: true,
                        textAlign: "center",
                    },
                    {
                        title: "Buyer Bank",
                        type: "text",
                        key: "buyer_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },

                    {
                        title: "Lien Bank",
                        type: "text",
                        key: "lien_bank",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Amend Status",
                        type: "text",
                        key: "amend_info",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Created By",
                        type: "text",
                        key: "creator",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },

                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
                        textAlign: "center",
                    },
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 15,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                    document: "",
                },
                exports: {
                    csv: "",
                    excel: "",
                    pdf: "",
                    print: "",
                },
                filter: {
                    file_id: [],
                    buyer_id: [],
                    unit_id: [],
                    bank_id:'',
                    invoice_no: "",
                    last_shipment_date_from: "",
                    last_shipment_date_to: "",
                    expiry_date_from: "",
                    expiry_date_to: "",
                    issue_date_from: "",
                    issue_date_to: "",
                    file_closing_status: null,
                },

            },
            tableData: [],
            fileList: []
        };
    },

    props: ["dbdata"],

    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            this.getListData();
        },
        "options.filter.file_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.bank_id": function () {
            this.getListData();
        },

        "options.filter.last_shipment_date_to": function () {
            if (this.options.filter.last_shipment_date_from === "" || this.options.filter.last_shipment_date_from === null) {
                if (this.options.filter.last_shipment_date_to != null) {
                    $.notify("Last Shipment Date From is required", "error");
                    this.options.filter.last_shipment_date_to = null;
                }
            }

            if (this.options.filter.last_shipment_date_from && this.options.filter.last_shipment_date_to) {
                if (Date.parse(this.options.filter.last_shipment_date_from) > Date.parse(this.options.filter.last_shipment_date_to)) {
                    if (this.options.filter.last_shipment_date_to != null) {
                        $.notify("To date must be greater than or equal from date", "error");
                        this.options.filter.last_shipment_date_to = null;
                    }
                } else {
                    this.getListData();
                }
            }
        },

        "options.filter.expiry_date_to": function () {
            if (this.options.filter.expiry_date_from === "" || this.options.filter.expiry_date_from === null) {
                if (this.options.filter.expiry_date_to != null) {
                    $.notify("Expiry Date From is required", "error");
                    this.options.filter.expiry_date_to = null;
                }
            }

            if (this.options.filter.expiry_date_from && this.options.filter.expiry_date_to) {
                if (Date.parse(this.options.filter.expiry_date_from) > Date.parse(this.options.filter.expiry_date_to)) {
                    if (this.options.filter.expiry_date_to != null) {
                        $.notify("To date must be greater than or equal from date", "error");
                        this.options.filter.expiry_date_to = null;
                    }
                } else {
                    this.getListData();
                }
            }
        },

        "options.filter.issue_date_to": function () {
            if (this.options.filter.issue_date_from === "" || this.options.filter.issue_date_from === null) {
                if (this.options.filter.issue_date_to != null) {
                    $.notify("Issue Date From is required", "error");
                    this.options.filter.issue_date_to = null;
                }
            }

            if (this.options.filter.issue_date_from && this.options.filter.issue_date_to) {
                if (Date.parse(this.options.filter.issue_date_from) > Date.parse(this.options.filter.issue_date_to)) {
                    if (this.options.filter.issue_date_to != null) {
                        $.notify("To date must be greater than or equal from date", "error");
                        this.options.filter.issue_date_to = null;
                    }
                } else {
                    this.getListData();
                }
            }
        },
    },

    mounted() {
        this.getListData();
        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show", function (e) {
                e.stopPropagation();
            });
        });
    },
    created() {
        //this.fileList = this.dbdata.salesContractFile;
        //console.log(this.fileList[27].length);

    },
    computed: {
        getListDataExcel() {
            var query = $.param(this.options.request) + $.param(this.options.filter);
            return this.dataUrl + "?" + query + "&document=excel";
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
        clearColumnHide() {
            this.options.columns.map((item) => {
                return (item.isVisible = false);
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

        filterLcContractNoData(item) {
            return item.lc_contract_no.toLowerCase().includes(this.filterLcContractNo.toLowerCase());
        },
        filterBuyerData(item) {
            return item.b_name.toLowerCase().includes(this.filterBuyer.toLowerCase());
        },

        returnAmendmentModal(item, index) {
            console.log(item);
            this.selectedIndex = index;
            this.inputField.contractInfo = item;
            this.returnAmendmentModalDialog = true;
        },

        returnAmendmentToMerch() {
            if (("return", this.inputField.commentAmendment.trim() == "")) {
                $.notify("Provide a valid Reason", "error");
            } else {
                try {
                    axios.post("/commercial/export/sales_contract/return_amend_to_merch", this.inputField).then((response) => {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type == "success") {
                            this.getListData();

                            this.returnAmendmentModalDialog = false;
                        }
                    });
                } catch (e) {
                    console.log(e);
                }
            }
        },

        viewLCForwarding(item) {
            this.lcForwardingData = {};
            try {
                axios.get("/commercial/export/sales_contract/lc_forwarding/" + item.id).then((response) => {
                    this.lcForwardingData = response.data;
                    this.lcForwardingModal = true;
                });
            } catch (e) {
                console.log(e);
            }
        },
        viewLCAmendmentForwarding(item) {
            this.lcAmendmentForwardingData = {};
            this.lcAmendmentForwardingData = item;
            this.lcAmendmentForwardingModal = true;
        },
        viewScbg() {
            let data = this.selectedItemForSCBG;
            this.ScbgData = [];
            try {
                axios.get("/commercial/export/sales_contract/scbg-letter/" + data.id).then((response) => {
                    if (response.data.type === "success") {
                        this.ScbgData = response.data;
                        this.scbgDialog = false;
                        this.ScbgModal = true;
                    }
                });
            } catch (e) {
                console.log(e);
            }
        },
    },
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
    height: 16px !important;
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
    position: static;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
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
}

#amendment_section td {
    vertical-align: middle !important;
}

#amendment_section th,
#amendment_section td {
    font-size: 11px;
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

.float-span {
    position: absolute;
    top: 0px;
    right: 16px;
    background: white;
    width: 35px;
    height: 35px;
    border-radius: 0 6px 6px 0;
    padding: 9px 0;
    font-size: 10px;
    text-align: center;
    border: 1px solid #d7dbda;
}

.w-80px {
    width: 80px !important;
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

.remove-icon {
    position: absolute;
    left: -5px;
    top: -5px;
    z-index: 99;
    font-size: 17px;
    color: red;
    background: white;
    border-radius: 50%;
}

/* This bridges the gap so you can mouse into the tooltip without it disappearing */
.tooltip-wrapper {
    position: relative;
}

.tooltip-wrapper .toolTip {
    background: #ff6f00;
    bottom: 100%;
    color: #fff;
    display: block;
    left: -65px;
    margin-bottom: 5px;
    opacity: 0;
    padding: 5px;
    pointer-events: none;
    position: absolute;
    width: 250px;
    transform: translateY(10px);
    transition: all 0.25s ease-out;
    -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
    border-radius: 5px;
    text-align: center;
    z-index: 999;
}

.tooltip-wrapper .toolTip:before {
    bottom: -20px;
    content: " ";
    display: block;
    height: 20px;
    left: 0;
    position: absolute;
    width: 100%;
}

/* CSS Triangles - see Trevor's post */
.tooltip-wrapper .toolTip:after {
    border-left: solid transparent 10px;
    border-right: solid transparent 10px;
    border-top: solid #ff6f00 10px;
    bottom: -10px;
    content: " ";
    height: 0;
    left: 50%;
    margin-left: -13px;
    position: absolute;
    width: 0;
}

.tooltip-wrapper:hover .toolTip {
    opacity: 1;
    pointer-events: auto;
    -webkit-transform: translateY(0px);
    -moz-transform: translateY(0px);
    -ms-transform: translateY(0px);
    -o-transform: translateY(0px);
    transform: translateY(0px);
}

.custom-bg {
    background: #e9ecef;
}

.sticky-head {
    position: sticky;
    top: 0;
    background: #fff;
}

.c-table td {
    white-space: nowrap;
}

.custom-input-div {
    border: 1px solid #d7dbda;
    height: 35px;
    border-radius: 5px;
    display: flex;
    justify-content: flex-start;
    align-items: center;
    padding-left: 10px;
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

.c-table {}

table.c-table thead th {
    white-space: nowrap !important;
    vertical-align: middle !important;
}

table.c-table thead th span {
    position: absolute;
    right: 0;
}

th {
    white-space: nowrap !important;
}

td {
    white-space: nowrap !important;
}

.label-danger {
    margin: 2px;
    padding: 2px 5px;
    background: #b40a0a;
    color: #fff;
    display: inline-block;
    border-radius: 5px;
    font-weight: bold;
}

.label-warning {
    margin: 2px;
    padding: 2px 5px;
    background: #fcf565;
    color: #000000;
    display: inline-block;
    border-radius: 5px;
    font-weight: bold;
}
</style>

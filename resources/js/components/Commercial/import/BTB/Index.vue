<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addBTB"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-10">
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

                            <div class="col-sm-12 col-md-2">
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
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'btb_type'">
                                                                <span v-if="parseInt(row.btb_type) === 0" class="label label-success">REGULAR</span>
                                                                <span v-if="parseInt(row.btb_type) === 1" class="label label-success" style="background:green !important;">TT</span>
                                                                <span v-else-if="parseInt(row.btb_type) === 2" class="label label-warning" style="background:orange !important;">TT</span>
                                                                <span v-else-if="parseInt(row.btb_type) === 3"  class="label label-danger"  style="background:darkred !important;">CHEMICAL</span>
                                                                <span v-else-if="parseInt(row.btb_type) === 4"  class="label label-info"  style="background:chocolate !important;">MACHINARIES</span>
                                                                <span v-else-if="parseInt(row.btb_type) === 5"  class="label label-secondary"  style="background:#00b0ff !important">RTGS</span>
                                                                <span v-else-if="parseInt(row.btb_type) === 6"  class="label label-secondary"  style="background:grey !important;">OTHERS</span>
                                                                <span v-else-if="parseInt(row.btb_type) === 7"  class="label label-secondary"  style="background:grey !important;">TRADING</span>
                                                            </template>
                                                            <template v-else-if="column.key === 'btb_status'">
                                                                <button type="button" class="btn btn-sm btn-outline-danger" v-if="row.cancel_date" :title="row.cancel_date">Cancelled</button>
                                                                <button type="button" class="btn btn-sm btn-outline-warning" v-else-if="row.close_date" :title="row.close_date">Closed</button>
                                                                <button type="button" class="btn btn-sm btn-outline-success" v-else>Opened</button>
                                                            </template>
                                                            <template v-else>
                                                                <span v-if="parseInt(row.btb_type) === 7 && column.key == 'item'">TRADING</span>
                                                                <span v-else>{{ row[column.key] }}</span>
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
                                                                        @click="editBTB(row, options.responseData.indexOf(row))"><i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewBTB(row)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewBankTermsConditions(row)"><i class="text-primary fa fa-eye bigger-120"></i> <span class="text-black">Bank Terms &amp; Conditions</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip" data-placement="top" title="Amendment Latter" @click="amendmentLetterModal = true; amendmentLetterData = row">
                                                                        <i class="text-warning fa fa-file bigger-120"></i>
                                                                        <span class="text-black">Amendment Letter</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip" data-placement="top" title="Amendment Cancel Latter" @click="amendmentCancelLetterModal = true; amendmentCancelLetterData = row">
                                                                        <i class="text-warning fa fa-file bigger-120"></i>
                                                                        <span class="text-black">Amendment Cancel Letter</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip" data-placement="top" title="Amendment Cancel Latter" @click="uploadFiles(row)">
                                                                        <i class="ace-icon fa fa-upload bigger-120"></i>
                                                                        <span class="text-black">File Upload</span>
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
        </div>
        <!-- modal -->

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document"  style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-5 d-flex pb-0">
                                <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal"
                                    data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                    {{ modalTitle }}
                                </h5>
                            </div>
                            <div class='col-md-7 pb-0' v-if="warning_msg">
                                <div class="alert alert-danger alert-dismissible fade show m-0" style="border:1px solid white !important;" role="alert">
                                    <marquee behavior="scroll" direction="left"><strong>{{warning_msg}}</strong></marquee>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12 px-0">
                                            <div class="card" style="z-index: 9 !important;z-index:999;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Information</h5>
                                                    <div class="row pt-3 pb-2 mx-1">
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select id="btb_type" v-model="fields.btb_type" @input="setLCType" :options="btb_types" label="key" :reduce="btb_type=>btb_type.value">

                                                                </v-select>
                                                                <label for="btb_type" >BTB Type</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select id="lc_type_id" v-model="fields.lc_type_id" :options="attributes.lc_types" label="lc_type_name" :reduce="lc_type=>lc_type.id">

                                                                </v-select>
                                                                <label for="lc_type_id" >L/C Type</label>
                                                                <small v-if="errors.lc_type_id" class="text-danger">{{ errors.lc_type_id[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select :disabled="fields.lc_type_id ? false : true" v-model="fields.file_id" :filterable="false" @input="getFileData" :options="files" label="file_no"
                                                                 :reduce="file=>file.id" @search="onSearch" id="file_no" placeholder="Type to search File No. ...">
                                                                <template slot="no-options">
                                                                Type to search File No. ...
                                                                </template>
                                                                </v-select>
                                                                <label for="file_no" >File No..</label>
                                                                <small v-if="errors.file_id" class="text-danger">{{ errors.file_id[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.lc_status" id="lc_status" :options="lcStatus" label="value" :reduce="status=>status.key" placeholder="Select L/C Status">

                                                                </v-select>
                                                                <label for="lc_status" >Status</label>
                                                                <small v-if="errors.lc_status" class="text-danger">{{ errors.lc_status[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3" v-if="fields.lc_status === 'Foreign'">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.epz_status" id="epz_status" :options="epz_status" label="key" :reduce="status=>status.value" placeholder="Select EPZ Status">

                                                                </v-select>
                                                                <label for="epz_status" >EPZ Status</label>
                                                                <small v-if="errors.epz_status" class="text-danger">{{ errors.epz_status[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="bank" class="form-control" v-model="fields.bank" autocomplete="off" readonly />
                                                                <label for="bank">Bank</label>
                                                                <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group  has-float-label">
                                                                <input type="text" id="bank" class="form-control" v-model="fields.branch_name" autocomplete="off" readonly />
                                                                <label for="bank">Bank Branch</label>
                                                                <small v-if="errors.bank_branch_id" class="text-danger">{{ errors.bank_branch_id[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="hidden" id="item_id" class="form-control" v-model="fields.item_id" autocomplete="off" />
                                                                <input type="text" id="item" class="form-control" v-model="fields.item" autocomplete="off" readonly />
                                                                <label for="item" >Item</label>
                                                                <small v-if="errors.item" class="text-danger">{{ errors.item[0] }}</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="hidden" id="supplier_id" class="form-control" v-model="fields.mr_supplier_id" autocomplete="off" />
                                                                <input type="text" id="mr_supplier_id" class="form-control" v-model="fields.mr_supplier" autocomplete="off" @click="supplier_dialog = suppliers.length > 0 ? true : false"  readonly />
                                                                <label for="mr_supplier_id" >Supplier</label>
                                                                <small v-if="errors.mr_supplier_id" class="text-danger">{{ errors.mr_supplier_id[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="lc_number" :disabled="fields.is_dummy" class="form-control" v-model="fields.lc_number" autocomplete="off" />
                                                                <label for="lc_number" >{{ parseInt(fields.lc_type_id) === 4 ? 'TT' : 'L/C' }} number</label>
                                                                <small v-if="errors.lc_number" class="text-danger">{{ errors.lc_number[0] }}</small>
                                                                <input type="checkbox" v-model="fields.is_dummy" /> Dummy {{ parseInt(fields.lc_type_id) === 4 ? 'TT' : 'L/C' }} No.
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="date" id="lc_date" :disabled="fields.is_dummy" class="form-control" v-model="fields.lc_date" autocomplete="off" />
                                                                <label for="lc_date" >{{ parseInt(fields.lc_type_id) === 4 ? 'TT' : 'L/C' }} Date</label>
                                                                <small v-if="errors.lc_date" class="text-danger">{{ errors.lc_date[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.lc_currency" :options="lc_currencies" label="currency_name" :reduce="currency=>currency.id" id="lc_currency">
                                                                </v-select>
                                                                <label for="lc_currency" >Payment By</label>
                                                                <small v-if="errors.lc_currency" class="text-danger">{{ errors.lc_currency[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.lc_period" :options="periods" id="lc_period">
                                                                </v-select>
                                                                <label for="lc_period" >Period</label>
                                                                <small v-if="errors.lc_period" class="text-danger">{{ errors.lc_period[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select id="from_date_id" v-model="fields.from_date_id" :options="attributes.btb_from_dates" label="name" :reduce="from_date=>from_date.id">

                                                                </v-select>
                                                                <label for="from_date_id" >From The Date Of</label>
                                                                <small v-if="errors.from_date_id" class="text-danger">{{ errors.from_date_id[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.interest_type" :options="lc_interest" label="value" :reduce="interest=>interest.key" id="interest_type">
                                                                </v-select>
                                                                <label for="interest_type" >Interest</label>
                                                                <small v-if="errors.interest_type" class="text-danger">{{ errors.interest_type[0] }}</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2 col-sm-4 py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="supplier_period" class="form-control" v-model="fields.supplier_period" autocomplete="off" />
                                                                <label for="supplier_period" >Supplier Period</label>
                                                                <small v-if="errors.supplier_period" class="text-danger">{{ errors.supplier_period[0] }}</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2 py-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="bbk_reference_no" class="form-control" v-model="fields.bbk_reference_no" autocomplete="off" />
                                                                <label for="bbk_reference_no" >BBK Ref. No.</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-12 py-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="remarks" class="form-control" v-model="fields.remarks" autocomplete="off" />
                                                                <label for="remarks" >Remarks</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 py-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="cancel_amount"  class="form-control text-right" v-model="fields.cancel_amount" autocomplete="off" />
                                                                <label for="cancel_amount" >Cancel Amount</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 py-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="date" id="cancel_date"  class="form-control" v-model="fields.cancel_date" autocomplete="off" />
                                                                <label for="cancel_date" >Cancel Date</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 py-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="date" id="close_date"  class="form-control" v-model="fields.close_date" autocomplete="off" />
                                                                <label for="close_date" >File Close Date</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 py-0 pb-3">
                                                            <div class="form-group has-float-label " :class="fields.lc_status === 'Foreign' && fields.epz_status === 2 ? 'has-required' : ''">
                                                                <v-select v-model="fields.insurance_company_id" :options="attributes.insurance_companies" label="company_name" :reduce="company=>company.id" id="insurance_company_id">
                                                                </v-select>
                                                                <label for="insurance_company_id" >Insurance Company</label>
                                                                <small v-if="errors.insurance_company_id" class="text-danger">{{ errors.insurance_company_id[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 py-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.from_port_id" :options="attributes.port_list" label="port_address" :reduce="port=>port.id" id="from_port_id">
                                                                </v-select>
                                                                <label for="from_port_id" >From Address</label>
                                                                <small v-if="errors.from_port_id" class="text-danger">{{ errors.from_port_id[0] }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 py-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.to_port_id" :options="attributes.port_list" label="port_address" :reduce="port=>port.id" id="to_port_id">
                                                                </v-select>
                                                                <label for="to_port_id" >To Address</label>
                                                                <small v-if="errors.to_port_id" class="text-danger">{{ errors.to_port_id[0] }}</small>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 px-0">
                                            <div class="card" style="z-index:99;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Amendmend Information</h5>
                                                    <div class="row py-3 px-2 mx-1">
                                                        <table class="table table-sm table-bordered" id="amendment_section">
                                                            <thead class="bg-primary">
                                                                <tr>
                                                                    <th class="text-center">Action</th>
                                                                    <th class="text-center" style="width:100px;">Amend No<sup class="text-danger">*</sup></th>
                                                                    <th class="text-center" style="width:150px;">Amend Date<sup class="text-danger">*</sup></th>
                                                                    <!-- <th class="text-center" style="width:150px;">Insurance Charge</th> -->
                                                                    <th class="text-center">Bank Charge (BDT)</th>
                                                                    <th class="text-center" style="width:150px;">Bank Charge Date</th>
                                                                    <!-- <th class="text-center" style="width:150px;">Bank Charge Exc. Rate</th> -->
                                                                    <th class="text-center" style="width:200px;">TOT L/C Amount ({{ fields.lc_currency ? attributes.currencies.find(item => parseInt(item.id) == parseInt(fields.lc_currency)).currency_name : null }})<sup class="text-danger">*</sup></th>
                                                                    <th class="text-center">Increase/Decrease<sup class="text-danger">*</sup></th>
                                                                    <th class="text-center"  style="width:200px;">Amount ({{ fields.lc_currency ? attributes.currencies.find(item => parseInt(item.id) == parseInt(fields.lc_currency)).currency_name : null }})<sup class="text-danger">*</sup></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr  v-for="(btb_child,i) in fields.btb_child" :key="i">
                                                                    <td>
                                                                        <button type="button" class="btn btn-xs btn-primary text-white mr-2"
                                                                            data-toggle="tooltip" data-placement="top" :title="`Add ${btb_child.amend_no} Amendmend Information`"
                                                                            @click="editRow(btb_child,i)"
                                                                            ><i
                                                                                class="ace-icon fa fa-pencil bigger-120"
                                                                            ></i
                                                                        ></button>
                                                                        <button type="button" v-if="i !== 0"  data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title="Remove"
                                                                        data-original-title="Remove" class="btn btn-xs btn-danger" @click="removeChild(i)">
                                                                        <i class="ace-icon fa fa-trash"> </i>
                                                                        </button>

                                                                    </td>
                                                                    <td>
                                                                        <input type="hidden" v-model="btb_child.id" class="form-control" />
                                                                        <input type="hidden" v-model="btb_child.btb_master_id" class="form-control" />
                                                                        <input type="text" v-model="btb_child.amend_no"  class="form-control text-center" :class="errors[`btb_child.${i}.amend_no`] ? 'is-invalid' : ''" />
                                                                    </td>
                                                                    <td>
                                                                        <input type="date" v-model="btb_child.amend_date" class="form-control" style="width:180px;" :class="errors[`btb_child.${i}.amend_date`] ? 'is-invalid' : ''" />
                                                                    </td>
                                                                    <!-- <td>
                                                                        <input type="text" v-model="btb_child.insurance_charge" @input="calculateToalInsuranceCharge" class="form-control text-right" style="width:180px;" :class="errors[`btb_child.${i}.insurance_chrage`] ? 'is-invalid' : ''" />
                                                                    </td> -->
                                                                    <td>
                                                                        <input type="text" v-model="btb_child.lc_charge" class="form-control text-right" style="width:180px;"  />
                                                                    </td>
                                                                    <td>
                                                                        <input type="date" v-model="btb_child.lc_charge_date" class="form-control text-right" style="width:180px;" />
                                                                    </td>
                                                                    <!-- <td>
                                                                        <input type="text" v-model="btb_child.lc_charge_exc_rate" class="form-control text-right" style="width:180px;"  />
                                                                    </td> -->
                                                                    <td>
                                                                        <input type="text" v-model="btb_child.amend_value" :disabled="!btb_child.amend_no" @input="setAmendAmount(i)"  class="form-control text-right"  :class="errors[`btb_child.${i}.amend_value`] ? 'is-invalid' : ''" />
                                                                    </td>
                                                                    <td>
                                                                        <v-select v-model="btb_child.amend_reason" :disabled="!btb_child.amend_no" @input="setAmendAmount(i)" :options="amend_reason" class="is-invalid" >
                                                                            <small v-if="errors[`btb_child.${i}.amend_reason`]" class="text-danger">{{ errors[`btb_child.${i}.amend_reason`][0] }}</small>

                                                                        </v-select>
                                                                    </td>
                                                                    <td>
                                                                        <input type="text" v-model="btb_child.amount" :disabled="!btb_child.amend_no" @keyup="calculateTotalValue()" class="form-control text-right"  :class="errors[`btb_child.${i}.amount`] ? 'is-invalid' : ''" />
                                                                    </td>

                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <button type="button" :disabled="fields.mr_supplier_id ? false : true"
                                                                        class="btn btn-xs btn-success"
                                                                        @click="pi_dialog = true"
                                                                        data-toggle="tooltip"
                                                                        data-placement="top"
                                                                        title="Show PI List"
                                                                        data-original-title="Show PI List"
                                                                        >
                                                                        <i class="ace-icon fa fa-th-list"></i>
                                                                        </button>
                                                                    </td>
                                                                    <td colspan="2" class="text-right"><b>Total</b></td>
                                                                    <td class="text-right pr-4"><b>{{ fields.total_lc_charge }}</b></td>
                                                                    <td colspan="3"></td>
                                                                    <td class="text-right pr-4"><b>{{ fields.total_amend_amount }}</b></td>
                                                                    <!-- <td colspan="8"></td> -->
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 px-0">
                                            <div class="card" style="z-index:9;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Charge Information</h5>
                                                    <div class="col-md-12 py-3" style="display: flex;justify-content: space-between;flex-wrap: wrap;">
                                                        <div class="form-group has-float-label pb-3">
                                                            <label for="lc_open_charge" >LC Open USD</label>
                                                            <input type="text" id="lc_open_charge" class="form-control text-right" style="width: 110px;" v-model="fields.lc_open_charge" autocomplete="off" />
                                                            <small v-if="errors.lc_open_charge" class="text-danger">{{ errors.lc_open_charge[0] }}</small>
                                                        </div>

                                                        <div class="form-group has-float-label pb-3">
                                                            <label for="stamp_charge" >Stamp BDT</label>
                                                            <input type="text" id="stamp_charge" class="form-control text-right" style="width: 110px;" v-model="fields.stamp_charge" autocomplete="off" />
                                                            <small v-if="errors.stamp_charge" class="text-danger">{{ errors.stamp_charge[0] }}</small>
                                                        </div>

                                                        <div class="form-group has-float-label pb-3">
                                                            <label for="credit_report_charge" >Credit Report USD</label>
                                                            <input type="text" id="credit_report_charge" class="form-control text-right" style="width: 140px;" v-model="fields.credit_report_charge" autocomplete="off" />
                                                            <small v-if="errors.credit_report_charge" class="text-danger">{{ errors.credit_report_charge[0] }}</small>
                                                        </div>

                                                        <div class="form-group has-float-label pb-3">
                                                            <label for="vat_on_credit_report_charge" >Vat on Credit BDT</label>
                                                            <input type="text" id="vat_on_credit_report_charge" class="form-control text-right" style="width: 135px;" v-model="fields.vat_on_credit_report_charge" autocomplete="off" />
                                                            <small v-if="errors.vat_on_credit_report_charge" class="text-danger">{{ errors.vat_on_credit_report_charge[0] }}</small>
                                                        </div>

                                                        <div class="form-group has-float-label pb-3">
                                                            <label for="lc_clause_charge" >LC Clause BDT</label>
                                                            <input type="text" id="lc_clause_charge" class="form-control text-right" style="width: 120px;" v-model="fields.lc_clause_charge" autocomplete="off" />
                                                            <small v-if="errors.lc_clause_charge" class="text-danger">{{ errors.lc_clause_charge[0] }}</small>
                                                        </div>

                                                        <div class="form-group has-float-label pb-3">
                                                            <label for="dc_amendment_charge" >DC Amendment</label>
                                                            <input type="text" id="dc_amendment_charge" class="form-control text-right" style="width: 130px;" v-model="fields.dc_amendment_charge" autocomplete="off" />
                                                            <small v-if="errors.dc_amendment_charge" class="text-danger">{{ errors.dc_amendment_charge[0] }}</small>
                                                        </div>

                                                        <div class="form-group has-float-label pb-3">
                                                            <label for="minimum_charge" >Minimum</label>
                                                            <input type="text" id="minimum_charge" class="form-control text-right" style="width: 100px;" v-model="fields.minimum_charge" autocomplete="off" />
                                                            <small v-if="errors.minimum_charge" class="text-danger">{{ errors.minimum_charge[0] }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="modalType === 'Add' ? save() : update()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->

        <!-- Start :: PI Amend Info Modal -->
        <div id="splTrack-modal" v-if="editRowDataModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Amend {{ editRowData.amend_no }} Information</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row pt-3">
                                     <table class="table table-sm table-bordered" id="amendment_section">
                                            <thead class="bg-primary">
                                                <tr>
                                                    <th class="text-center">Amend No</th>
                                                    <th class="text-center">Amend Date</th>
                                                    <th class="text-center">Total L/C Amount</th>
                                                    <th class="text-center">Increase/Decrease</th>
                                                    <th class="text-center">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center">{{ editRowData.amend_no }}</td>
                                                    <td class="text-center">{{ editRowData.amend_date }}</td>
                                                    <td class="text-right">{{ editRowData.amend_value }}</td>
                                                    <td class="text-center">{{ editRowData.amend_reason }}</td>
                                                    <td class="text-right">{{ editRowData.amount }}</td>
                                                </tr>
                                            </tbody>
                                     </table>
                                   <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="exchange_rate" class="form-control text-right" v-model="editRowData.exchange_rate" autocomplete="off" />
                                            <label for="exchange_rate">Exchange Rate</label>
                                        </div>
                                    </div>
                                   <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-required has-float-label">
                                            <v-select v-model="editRowData.credit_report" :options="credit_report" ></v-select>
                                            <label for="credit_report">Credit Report</label>
                                        </div>
                                        <small v-if="errorsRow.credit_report" class="text-danger">{{ errorsRow.credit_report }}</small>
                                    </div>
                                   <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-required has-float-label">
                                            <v-select id="currency_id" v-model="editRowData.currency_id" :options="amend_currencies" label="currency_name" :reduce="currency=>currency.id" placeholder="Select Currency"></v-select>
                                            <label for="currency_id">Currency</label>
                                        </div>
                                        <small v-if="errorsRow.currency_id" class="text-danger">{{ errorsRow.currency_id }}</small>
                                    </div>

                                   <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="lca_no" class="form-control" v-model="editRowData.lca_no" autocomplete="off" />
                                            <label for="lca_no">LCA No.</label>
                                        </div>
                                    </div>
                                   <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-required has-float-label">
                                            <input type="date" id="last_ship_date" class="form-control" v-model="editRowData.last_ship_date" autocomplete="off" />
                                            <label for="last_ship_date">Last Shipment Date</label>
                                        </div>
                                        <small v-if="errorsRow.last_ship_date" class="text-danger">{{ errorsRow.last_ship_date }}</small>
                                    </div>
                                    <div class="col-md-2 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-required has-float-label">
                                            <input type="date" id="expiry_date" class="form-control" v-model="editRowData.expiry_date" autocomplete="off" />
                                            <label for="expiry_date">Expiry Date</label>
                                        </div>
                                        <small v-if="errorsRow.expiry_date" class="text-danger">{{ errorsRow.expiry_date }}</small>
                                    </div>

                                    <table class="table table-sm table-bordered" id="amendment_section">
                                        <thead class="bg-primary">
                                            <tr>
                                                <th class="text-center font-weight-bold">Action</th>
                                                <th class="text-center font-weight-bold">Marine Cover No.</th>
                                                <th class="text-center font-weight-bold">Marine Cover Date</th>
                                                <th class="text-center font-weight-bold">Receipt No</th>
                                                <th class="text-center font-weight-bold">Premium (BDT)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(value,i) in editRowData.insurance" :key="i">
                                                <td class="text-center"><button @click="editRowData.insurance.splice(i,1)" type="button" class="btn btn-sm btn-danger text-center"><i class="fa fa-trash"></i></button></td>
                                                <td class="text-center">
                                                    <input type="text" :id="`marine_cover_no_${i}}`" class="form-control" v-model="value.marine_cover_no" autocomplete="off" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="date" :id="`marine_cover_date_${i}}`" class="form-control" v-model="value.marine_cover_date" autocomplete="off" />
                                                </td>
                                                <td class="text-center">
                                                    <input type="text" :id="`receipt_no_${i}}`" class="form-control" v-model="value.receipt_no" autocomplete="off" />
                                                </td>
                                                <td class="text-right">
                                                    <input type="number" :id="`insurance_charge_${i}}`" min="0" class="form-control text-right" v-model="value.insurance_charge" autocomplete="off" />
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-center"><button @click="editRowData.insurance.push({id:'',marine_cover_no:'',marine_cover_date:'',receipt_no:'',insurance_charge:''})" type="button" class="btn btn-sm btn-success text-center"><i class="fa fa-plus-circle"></i></button></td>
                                                <td class="text-right font-weight-bold" colspan="3">Total</td>
                                                <td class="text-right font-weight-bold">{{ parseFloat(editRowData.insurance.reduce((total,mc) => parseFloat(total) + parseFloat(mc.insurance_charge || 0),0)).toFixed(2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="editRowDataModal = false">Close</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="updateRowData()">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: PI Amend Info Modal -->

        <!-- Start :: Supplier Modal -->
        <div id="splTrack-modal" v-if="supplier_dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg" style="width: 800px !important">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h4 class="modal-title text-white">Supplier</h4>
                        <a data-toggle="tooltip"
                            data-dismiss="modal"
                            data-placement="top"
                            title=""
                            data-original-title="Back"
                            class="btn btn-danger btn-sm"
                            @click="supplier_dialog = false"><i class="fa fa-window-close text-white"></i></a>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th class="text-center bg-primary">SL</th>
                                            <th class="text-center bg-primary">Supplier</th>
                                            <th class="text-center bg-primary">Item</th>
                                            <th class="text-center bg-primary"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="suppliers.length === 0">
                                            <tr colspan="6" class="text-center text-danger">No PI Data Found</tr>
                                        </template>
                                        <template v-else>
                                            <tr v-for="(supplier,index) in suppliers" :key="index">
                                                <td class="text-center cursor-pointer">{{ index+1 }}</td>
                                                <td class="text-center cursor-pointer">{{ supplier.supplier_name }}</td>
                                                <td class="text-center cursor-pointer">{{ supplier.item_name }}</td>
                                                <td class="text-center cursor-pointer" >
                                                    <input type="checkbox" name="supplier" @click="selectSupplier(supplier)">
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
        <!-- End :: Supplier Modal -->

        <!-- Start :: PI List Modal -->
        <div id="splTrack-modal" v-if="pi_dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important">
                <div class="modal-content">
                    <div class="modal-header row m-0 bg-primary">
                        <div class="col-md-8 p-0 m-0">
                            <h4 class="modal-title text-white">
                             {{ fields.mr_supplier }} PI List
                            </h4>
                        </div>
                        <div class="icon-input col-md-4 p-0 m-0">
                            <input class="form-control float-right bg-white" style="width: 250px" type="text"
                                v-model="searchValue" placeholder="Search..." />
                            <i class="fa fa-search"></i>
                        </div>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="
                                padding: 0px;
                               height: 50vh;overflow: scroll;
                            ">
                            <div class="container p-o">
                                <table class="table table-bordered m-0 c-table table-sm">
                                    <thead>
                                        <tr>
                                            <th class="text-center sticky-head bg-primary" width="25px">SL</th>
                                            <th class="text-center sticky-head bg-primary">File No.</th>
                                            <th class="text-center sticky-head bg-primary">SC/ELC No.</th>
                                            <th class="text-center sticky-head bg-primary">PI No.</th>
                                            <th class="text-center sticky-head bg-primary">PI Qty</th>
                                            <th class="text-center sticky-head bg-primary">PI Value</th>
                                            <th class="text-center sticky-head bg-primary">PI Type</th>
                                            <th class="text-center sticky-head bg-primary" style="padding-bottom: 0px;">
                                                <input type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAll()' />
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!pi_list.length">
                                            <td colspan="10" class="text-center text-danger">
                                                No Records Found
                                            </td>
                                        </tr>
                                        <tr v-show="pi_list.length" v-for="(pi, i) in piList" :key="i">
                                            <td class="text-center">
                                                {{ i + 1 }}
                                            </td>
                                            <td class="text-left">
                                                {{ pi.file_no }}
                                            </td>
                                            <td class="text-left">
                                                {{ pi.lc_contract_no }}
                                            </td>
                                            <td class="text-left">
                                                {{ pi.pi_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ pi.total_pi_qty }}
                                            </td>
                                            <td class="text-right">
                                                {{ pi.pi_lc_portion && pi.pi_lc_portion > 0 ? pi.pi_lc_portion : parseFloat(pi.total_pi_value) + parseFloat(pi.freight_charge||0) }}
                                            </td>
                                            <td class="text-center">
                                                <template v-if="parseInt(pi.block_status) === 1">
                                                    <span class="label label-primary">BLOCK PI</span>
                                                </template>
                                                <template v-else>
                                                    <span v-if="parseInt(pi.tt_foc_type) === 1 && parseInt(pi.pi_type) === 0" class="label label-success" style="background:green !important;">TT</span>
                                                    <!-- <span v-else-if="parseInt(pi.tt_foc_type) === 2 && parseInt(pi.pi_type) === 0" class="label label-warning" style="background:orange !important;">FOC TT</span> -->
                                                    <span v-else-if="parseInt(pi.tt_foc_type) === 2 && parseInt(pi.pi_type) === 0" class="label label-warning" style="background:orange !important;">TT</span>
                                                    <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 0"  class="label label-primary">REGULAR PI</span>
                                                    <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 1"  class="label label-primary">DIRECT PI</span>
                                                    <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 2"  class="label label-primary" style="background:darkred !important;">CHEMICAL PI</span>
                                                    <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 3"  class="label label-primary" style="background:chocolate !important;">MACHINARIS PI</span>
                                                    <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 4"  class="label label-primary" style="background:grey !important;">OTHERS PI</span>
                                                    <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 5"  class="label label-primary" style="background:grey !important;">Trading PI</span>
                                                    <span v-else-if="parseInt(pi.tt_foc_type) === 0 && parseInt(pi.pi_type) === 6"  class="label label-primary" style="background:grey !important;">Stone Attachment PI</span>
                                                </template>
                                            </td>
                                            <td class="text-center">
                                                <input type="checkbox" v-model="checkedPI" :value="pi.pi_id" @change="updateCheckAll"
                                                    name="pi_no" :id="`pi_no_${pi.pi_id}`" />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                            <table class="table table-borderless m-0 c-table table-sm">
                                <tbody>
                                    <tr>
                                        <td width="25%"></td>
                                        <td width="50%">
                                            <div class="col-md-12 p-0">
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <div class="form-group has-float-label m-0">
                                                            <label for="total_qty" >Total Qty</label>
                                                            <input type="text" id="total_qty" class="form-control text-right" v-model="total_pi_qty" autocomplete="off" readonly />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2"></div>
                                                    <div class="col-md-5">
                                                        <div class="form-group has-float-label m-0">
                                                            <label for="total_qty" >Total Value</label>
                                                            <input type="text" id="total_qty" class="form-control text-right" v-model="total_pi_value" autocomplete="off" readonly />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td width="25%">
                                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                                @click="pi_dialog = false">
                                                Close
                                            </button>
                                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                                @click="confirmSelectedPI()">
                                                Confirm
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: PI List Modal -->

        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"><h6 class="delete_title">Are you sure you want to delete <br> {{ fields.lc_number }}?</h6></v-card-title>
                <v-card-actions>
                <v-spacer></v-spacer>
                <button text @click="dialogDelete = false" class="btn btn-danger btn-sm text-white mr-5"><i class="fa fa-times-circle"></i> Cancel</button>
                <button text @click="deleteConfirm" class="btn btn-primary btn-sm text-white"><i class="fa fa-check-circle"></i>Yes</button>
                <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->
        <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false"  />
        <ODCFromBankModal v-if="ODCFromBankModal" :item="viewODCFromBankData" @hideModal="ODCFromBankModal = false"  />
        <ODCCopyFromBankModal v-if="ODCCopyFromBankModal" :item="viewODCCopyFromBankData" @hideModal="ODCCopyFromBankModal = false"  />
        <EditModal v-if="editModal" :item="editData" :insurance_companies="attributes.insurance_companies" :btb_from_dates="attributes.btb_from_dates" :lc_types="attributes.lc_types" :index="editIndex" :amend_currencies="amend_currencies" :port_list="attributes.port_list" @update="update"  @hideModal="editModal = false"  />

         <div id="right_modal_item" v-if="bankTermsConditionsViewModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="bankTermsConditionsViewModal=false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ bank_terms_conditions.bank_name }} Terms &amp; Conditions </h5>
                        <button type="button" class="close"  @click="bankTermsConditionsViewModal=false" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="modal-body" style="padding: 20px 0 0 0;">
                            <div class="panel">
                                <div class="panel-body">
                                    <div class="row" id="printAreaConditions">
                                        <div  class="col">
                                            <div class="row">
                                                <div class="col">
                                                    <div
                                                        style="
                                                            text-align: right !important;
                                                        "
                                                    >
                                                        <img
                                                            class=""
                                                            :src="bank_terms_conditions.unit_image"
                                                            alt="Image Not Found"
                                                            style="max-height: 70px"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row fixed-a4-height">
                                                <div class="col" style="margin-top:10mm;3">
                                                    <table class="table table-borderless">
                                                            <tbody>
                                                                <template v-for="(tc,i) in bank_terms_conditions.terms_conditions">
                                                                    <tr :key="i+''+1">
                                                                        <td style="padding-bottom:0;"><b>{{ tc.title }}</b></td>
                                                                    </tr>
                                                                    <tr :key="i+''+2" style="text-align:justify;">
                                                                        <td>{{ tc.description }}</td>
                                                                    </tr>
                                                                </template>

                                                            </tbody>
                                                        </table>
                                                </div>
                                            </div>
                                            <div class="row bb-2">

                                                <p>{{bank_terms_conditions.hr_unit_name}}</p>

                                            </div>
                                            <div class="row footer-address-section">
                                            <div class="col br-2">
                                                <p>Factory:{{bank_terms_conditions.hr_unit_address}}</p>
                                                <p>{{bank_terms_conditions.hr_unit_telephone}}</p>
                                                <p>Email:mbmcomm@mbmdhaka.com</p>
                                            </div>
                                            <div class="col">
                                                <p>Corporate Office: Plot: # 1358, Road # 50 (old),9 (new)</p>
                                                <p>Avenue # 11, Mirpur DOHS,Dhaka, PABX: +8809611 411 411</p>
                                                <p>Email:info@mbmdhaka.com</p>
                                            </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="modal-footer">
                    <a
                        class="prev_btn btn btn-danger btn-sm"
                        data-toggle="tooltip"
                        data-dismiss="modal"
                        @click="bankTermsConditionsViewModal=false"
                        ><i class="las la-times"></i> Close
                    </a>
                    <button
                        type="button"
                        class="btn btn-primary btn-sm"
                        @click="printFunction()"
                        tabindex="0"
                    >
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
                </div>
            </div>
        </div>
        <AmendmentLetterModal v-if="amendmentLetterModal" :item="amendmentLetterData"
                                    @hideModal="amendmentLetterModal = false" />
        <AmendmentCancelLetterModal v-if="amendmentCancelLetterModal" :item="amendmentCancelLetterData"
                                    @hideModal="amendmentCancelLetterModal = false" />

        <!-- file upload modal -->
        <v-app>
            <v-dialog v-model="file_dialog" persistent max-width="500px">
                <v-card>
                    <v-card-title class="modal-card-title">
                        <h6>{{ file_dialog_title }} - Amend Files</h6>
                        <v-spacer></v-spacer>
                        <button type="button" class="close" @click="inputField.files = null; file_dialog = false;">
                            <i class="fa fa-times"></i>
                        </button>
                    </v-card-title>

                    <v-card-text class="card-padding">
                        <v-container>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group has-required has-float-label">
                                        <v-select class="select-data" id="amend_id" :filterable="true" v-model="inputField.selected_amend_id"
                                            :options="all_amend" label="amend_no" :reduce="(amend) => amend.id" placeholder="Choose Amend...">
                                            <template slot="no-options">
                                                Type to search Amend No. ...
                                            </template>
                                        </v-select>

                                        <label for="amend_id"> Amend No</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group file-zone py-0">
                                        <label>File Upload</label>
                                        <input @change="onFileChange($event)" type="file" id="files" ref="files"/>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style=" padding: 0px 15px;">
                                <table class="table table-bordered table-hover table-sm text-center" style="margin-bottom: 0 !important">
                                    <tbody>
                                        <tr>
                                            <th scope="col" style="background: #089bab;">Amend No</th>
                                            <th scope="col" style="background: #089bab;">File</th>
                                        </tr>
                                        <tr v-if="all_files.length==0">
                                            <td colspan="2">No File Found!</td>
                                        </tr>
                                        <template v-for="(items, index) in all_files">
                                            <tr v-for="(filedata, filedataindex ) in items" :key="filedataindex">
                                                <th scope="row">Amend No - {{ filedata.amend_no }}</th>
                                                <td>
                                                    <a :href="'/commercial/import/btb_list/downloadFile/' +
                                                        filedata.id
                                                        " target="blank" data-placement="bottom" data-toggle="tooltip"
                                                        :title="filedata.filename">
                                                        <i style="color: cadetblue" class="fa fa-file fa-2x"></i>
                                                    </a>

                                                    <a style="vertical-align: 5px !important; border: 1px solid red; border-radius: 25px !important; background: red !important; color: #fff !important;"
                                                        type="button" class="fa fa-times" @click="deleteFile(filedata.id, index, filedataindex)">
                                                    </a>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>

                        <v-btn color="cyan darken-1" style="color: white" @click="saveFile">
                            Save
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </v-app>
        <!-- file upload modal -->
    </div><!-- /.page-content -->
</template>

<script>
import moment from 'moment';
import ViewModal from './ViewModal';
import ODCFromBankModal from './ODCFromBankModal';
import ODCCopyFromBankModal from './ODCCopyFromBankModal';
import EditModal from './EditModal';
import AmendmentLetterModal from "./AmendmentLetterModal";
import AmendmentCancelLetterModal from "./AmendmentCancelLetterModal";
import { find } from 'lodash';
export default {
    name: "BTB",
    components: {
        ViewModal,
        EditModal,
        ODCFromBankModal,
        ODCCopyFromBankModal,
        AmendmentLetterModal,
        AmendmentCancelLetterModal
    },
    data() {
        return {
            btnLoader:false,
            amendmentLetterData: [],
            amendmentLetterModal: false,
            amendmentCancelLetterData: [],
            amendmentCancelLetterModal: false,
            filterLCNumberInput: "",
            dialogDelete: false,
            dialog: false,
            pi_dialog: false,
            supplier_dialog: false,
            modalType:'Add',
            modalTitle:'',
            tableClass:false,
            viewModal:false,
            ODCFromBankModal:false,
            ODCCopyFromBankModal:false,
            bankTermsConditionsViewModal:false,
            editModal:false,
            editRowDataModal:false,
            isCheckAll: false,
            total_pi_qty:0,
            total_pi_value:0,
            freight_charge: 0,
            warning_msg:'',
            btb_types:[
                {key:'Regular',value:0},
                {key:'TT',value:1},
                // {key:'FOC TT',value:2},
                {key:'Chemical',value:3},
                {key:'Machinaries',value:4},
                {key:'RTGS',value:5},
                {key:'Others',value:6},
                {key:'Trading',value:7},
            ],
            epz_status:[{key:'Yes',value:1},{key:'No',value:2}],
            fields:{
                id:"",
                file_id:"",
                lc_status:"Foreign",
                epz_status:2,
                bank:"",
                bank_id:"",
                branch_name:"",
                bank_branch_id:"",
                lc_number:"",
                lc_date:"",
                item_id:[],
                item:"",
                mr_supplier_id:"",
                mr_supplier:"",
                lc_currency:'1',
                lc_period:"",
                from_date_id:"",
                interest_type:2,
                lc_type_id:"",
                supplier_period:"",
                remarks:"",
                bbk_reference_no:"",
                cancel_amount:"",
                cancel_date:"",
                close_date:"",
                insurance_company_id:"",
                btb_child:[{
                    id:'',btb_master_id:'',pi_id:[],amend_no:'',amend_date:'',insurance_chrage:'',amend_value:'',amend_reason:'',
                    amount:"",exchange_rate:"",credit_report:"",currency_id:"1",marine_cover_no:"",
                    marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:"",insurance:[]
                    }],
                total_amend_amount:"",
                total_ic:"",
                lc_open_charge:"",
                stamp_charge:"",
                credit_report_charge:"",
                vat_on_credit_report_charge:"",
                lc_clause_charge:"",
                dc_amendment_charge:"",
                minimum_charge:"",
                from_port_id:"",
                to_port_id:"",
                btb_type:0,
                is_dummy:true
            },
            files:[],
            lc_currencies:[],
            lc_interest:[{'key':1,'value':'With Interest'},{'key':2,'value':'Without Interest'}],
            lcStatus:[{'key':'Local','value':'Local'},{'key':'Foreign','value':'Foreign'}],
            selectdFileData:[],
            amend_reason:['New','Increase','Decrease','Others','Cancel'],
            credit_report:['Yes','No'],
            periods:['0','30','60','90','120','150','180','360'],
            items:[],
            suppliers:[],
            pi_list:[],
            checkedPI: [],
            amend_currencies:[],
            amend_index:0,
            errors:{},
            viewData:[],
            editData:[],
            viewODCFromBankData:[],
            viewODCCopyFromBankData:[],
            editIndex:'',
            editRowData:{},
            errorsRow:{},
            searchValue: "",
            bank_terms_conditions:{
                bank_name:'',
                unit_image:'',
                hr_unit_name:'',
                hr_unit_telephone:'',
                hr_unit_address:'',
                terms_conditions:[]
            },

            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/import/btb/lc_list",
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
                        title: "File No.",
                        type: "text",
                        key: "file_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Bank",
                        type: "text",
                        key: "short_code",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Supplier",
                        type: "text",
                        key: "sup_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "BTB Type",
                        type: "text",
                        key: "btb_type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "L/C NO.",
                        type: "text",
                        key: "lc_number",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },

                    {
                        title: "L/C Date",
                        type: "text",
                        key: "btb_lc_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "LC Status",
                        type: "text",
                        key: "lc_status",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Type",
                        type: "text",
                        key: "lc_type_name",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Item",
                        type: "text",
                        key: "item",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Value",
                        type: "text",
                        key: "total_amend_amount",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "BTB Status",
                        type: "text",
                        key: "btb_status",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    // {
                    //     title: "PI No",
                    //     type: "text",
                    //     key: "pi_no",
                    //     isVisible: true,
                    //     orderable: false,
                    //     textAlign:'right'
                    // },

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
                filter: {},
            },
            file_dialog: false,
            file_dialog_title: null,
            all_files: [],
            all_amend: [],
            inputField: { files: null, selected_amend_id: null },
        };
    },
    props: ['attributes'],
    mounted() {
        this.getListData();
        this.lc_currencies = this.attributes.currencies;
        // console.log(this.bank);
        // this.$refs.searchbar.$v-text-field.focus();
        // this.fields.lc_currency = "USD";

    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            this.getListData();
        },
        "options.filter.lc_code": function () {
            this.getListData();
        },
        "options.filter.file_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
        "fields.file_id": function () {
            this.filePercentage();
        },
    },
    created() {
        // this.tableData = this.attributes.btb_master;
        this.amend_currencies = this.attributes.currencies;

    },
    computed: {

        filteredData() {
            let conditions = [];

            if (this.filterLCNumberInput) {
                conditions.push(this.filterLCNumber);
            }

            if (conditions.length > 0) {
                return this.tableData.filter((data) => {
                return conditions.every((condition) => {
                    return condition(data);
                });
                });
            }

            return this.tableData;
        },
        piList() {
            let resultArray = this.pi_list;
            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.pi_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        },
    },

    methods: {
         async filePercentage()
         {
            if(this.fields.file_id)
            {
                this.warning_msg = '';
                await axios
                .get('/commercial/import/btb_list/file-percentage/'+this.fields.file_id)
                .then((res) => {
                    this.warning_msg = res.data > 0 ? 'This file has a total usage of  '+res.data+'%' : null;
                })
                .catch((err) => {
                    console.log(err);
                });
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
            for (let i = 0; i < dropdownCollection.length; ++i) {
                let item = dropdownCollection[i];
                item.classList.remove("show");
            }
        },
        //End::DataTable

        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },

        setLCType(){
            if( parseInt(this.fields.btb_type) === 1 || parseInt(this.fields.btb_type) === 2)
            {
                this.fields.lc_type_id = '7';
            }else if(parseInt(this.fields.btb_type) === 5)
            {
                this.fields.lc_type_id = '9';
            }else{
                this.fields.lc_type_id = '';
            }
            console.log(this.fields.btb_type+', '+this.fields.lc_type_id);
        },

        addBTB(){
            this.files = [];
            this.editRowData={};
            this.fields = {
                id:"",
                file_id:"",
                lc_status:"Foreign",
                epz_status:2,
                bank:"",
                bank_id:"",
                branch_name:"",
                bank_branch_id:"",
                lc_number:"",
                lc_date:"",
                item_id:[],
                item:"",
                mr_supplier_id:"",
                mr_supplier:"",
                lc_currency:'1',
                lc_period:"",
                from_date_id:"",
                interest_type:2,
                lc_type_id:"",
                supplier_period:"",
                remarks:"",
                bbk_reference_no:"",
                cancel_amount:"",
                cancel_date:"",
                close_date:"",
                insurance_company_id:"",
                btb_child:[{
                    id:'',btb_master_id:'',pi_id:[],amend_no:'',amend_date:'',insurance_chrage:'',lc_charge:'',amend_value:'',amend_reason:'',
                    amount:"",exchange_rate:"",credit_report:"",currency_id:"1",marine_cover_no:"",
                    marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:"",insurance:[]
                    }],
                total_amend_amount:"",
                total_ic:"",
                total_lc_charge:"",
                lc_open_charge:"",
                stamp_charge:"",
                credit_report_charge:"",
                vat_on_credit_report_charge:"",
                lc_clause_charge:"",
                dc_amendment_charge:"",
                minimum_charge:"",
                from_port_id:"",
                to_port_id:"",
                btb_type:0,
                is_dummy:true

            };
            this.isCheckAll = false;
            this.checkedPI = [];
            this.total_pi_qty = 0;
            this.total_pi_value = 0;
            this.freight_charge = 0;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `BTB ENTRY`;
            if(this.attributes.btb_from_dates.length > 0) {
                this.fields.from_date_id = this.attributes.btb_from_dates[0].id;
            }
            if(this.attributes.lc_types.length > 0) {
                this.fields.lc_type_id = this.attributes.lc_types[0].id;
            }
            this.amend_index = 0;
            this.errors={};
            this.editIndex = '';
            this.fields.lc_open_charge = this.attributes.lc_charge.lc_open_charge;
            this.fields.stamp_charge=this.attributes.lc_charge.stamp_charge;
            this.fields.credit_report_charge=this.attributes.lc_charge.credit_report_charge;
            this.fields.vat_on_credit_report_charge=this.attributes.lc_charge.vat_on_credit_report_charge;
            this.fields.lc_clause_charge=this.attributes.lc_charge.lc_clause_charge;
            this.fields.dc_amendment_charge=this.attributes.lc_charge.dc_amendment_charge;
            this.fields.minimum_charge=this.attributes.lc_charge.minimum_charge;
        },


        addMoreChild()
        {
            this.fields.btb_child.push({id:'',btb_master_id:'',pi_id:[],amend_no:'',amend_date:'',amend_value:'',amend_reason:'',
                    amount:"",exchange_rate:"",credit_report:"",currency_id:"1",marine_cover_no:"",
                    marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:"",insurance:[]});
        },
        removeChild(index)
        {
            if (this.fields.btb_child.length !== 1) {
                this.fields.btb_child.splice(index, 1);
                this.calculateTotalValue();
            }
        },
        editRow(btb_child,index)
        {
            if(btb_child.amend_no && btb_child.amend_date && btb_child.amend_value && btb_child.amend_reason && btb_child.amount)
            {
                this.errorsRow = {};
                this.editRowData={};
                this.editRowData = btb_child;
                this.editRowData.index = index;
                this.editRowDataModal = true;
            }else{
                 $.notify('Fill up amendmend information first!','error');
            }

        },
        updateRowData()
        {
            this.errorsRow = {
                credit_report:'',
                currency_id:'',
                last_ship_date:'',
                expiry_date:'',
            };
            if(!this.editRowData.credit_report)
            {
                this.errorsRow.credit_report = "The field is required";
            }
            if(!this.editRowData.currency_id)
            {
                this.errorsRow.currency_id = "The field is required";
            }
            if(!this.editRowData.last_ship_date)
            {
                this.errorsRow.last_ship_date = "The field is required";
            }
            if(!this.editRowData.expiry_date)
            {
                this.errorsRow.expiry_date = "The field is required";
            }
            if(this.editRowData.credit_report && this.editRowData.currency_id && this.editRowData.last_ship_date && this.editRowData.expiry_date)
            {
                this.errorsRow = {};
                const index = this.editRowData.index;
                this.fields.btb_child[index].credit_report = this.editRowData.credit_report;
                this.fields.btb_child[index].currency_id = this.editRowData.currency_id;
                if(this.fields.lc_status === 'Foreign')
                {
                    this.fields.btb_child[index].marine_cover_no = this.editRowData.marine_cover_no;
                    this.fields.btb_child[index].marine_cover_date = this.editRowData.marine_cover_date;
                }
                this.fields.btb_child[index].lca_no = this.editRowData.lca_no;
                this.fields.btb_child[index].last_ship_date = this.editRowData.last_ship_date;
                this.fields.btb_child[index].expiry_date = this.editRowData.expiry_date;
                this.fields.btb_child[index].insurance = this.editRowData.insurance;
                this.editRowDataModal = false;
            }else{
                $.notify('Fill up the required field!','error');
            }

        },
        setAmendAmount(i){
            if (this.fields.btb_child[i].amend_reason) {
                this.fields.btb_child[i].amount = parseFloat(this.fields.btb_child[i].amend_value).toFixed(2);
                this.calculateTotalValue();
            }
        },


        onSearch(search, loading){
            if(search.length) {
                loading(true);
                axios.get(`/commercial/import/btb/file_list/${search}`)
                .then(response => {
                    this.files = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        getFileData()
        {

            this.fields.lc_status= "Foreign";
            this.fields.bank="";
            this.fields.bank_id="";
            this.fields.branch_name="";
            this.fields.bank_branch_id="";
            this.fields.lc_number="";
            this.fields.lc_date="";
            this.fields.item_id=[];
            this.fields.item="";
            this.fields.mr_supplier_id="";
            this.fields.mr_supplier="";
            this.fields.lc_currency='1',
            this.fields.lc_period="";
            this.fields.from_date_id="";
            this.fields.bl_date="";
            this.fields.airway_bl_date="";
            this.fields.interest_type=2,
            // this.fields.lc_type_id="";
            this.fields.supplier_period="";
            this.fields.remarks="";
            this.fields.bbk_reference_no="";
            this.fields.cancel_amount="";
            this.fields.cancel_date="";
            this.fields.close_date="";
            this.fields.insurance_company_id="";
            this.fields.btb_child=[{
                id:'',btb_master_id:'',pi_id:[],amend_no:'',amend_date:'',insurance_chrage:'',lc_charge:'',amend_value:'',amend_reason:'',
                amount:"",exchange_rate:"",credit_report:"",currency_id:"1",marine_cover_no:"",
                marine_cover_date:"",lca_no:"",last_ship_date:"",expiry_date:"",insurance:[]
                }];
            this.fields.total_amend_amount="";
            if(this.attributes.btb_from_dates.length > 0) {
                this.fields.from_date_id = this.attributes.btb_from_dates[0].id;
            }
            if(this.attributes.lc_types.length > 0 && !this.fields.lc_type_id) {
                alert(this.fields.lc_type_id);
                this.fields.lc_type_id = this.attributes.lc_types[0].id;
            }

            this.items = [];
            this.suppliers = [];
            this.pi_list = [];
            this.editRowData={};
            this.amend_index = 0;

            axios.get(`/commercial/import/btb/file_information/${this.fields.file_id}/${this.fields.btb_type}`)
                .then(response => {
                    console.log('niamat');
                    console.log(response);
                    if(response.data.bank_id)
                    {
                        this.selectdFileData = response.data;
                        this.fields.bank_id = response.data.bank_id;
                        this.fields.bank = response.data.bank_name;
                        this.fields.bank_branch_id = response.data.bank_branch_id;
                        this.fields.branch_name = response.data.branch_name;
                        this.suppliers = response.data.supplier_list;
                        this.supplier_dialog = true;
                    }else{
                        $.notify('No Data Found','error');
                    }

                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                });
        },


        selectSupplier(supplier){
            this.fields.mr_supplier_id = supplier.supplier_id;
            this.fields.mr_supplier = supplier.supplier_name;
            this.fields.item_id = supplier.item;
            this.fields.item = supplier.item_name;
            this.fields.lc_number = supplier.lc_no;
            this.fields.lc_date = supplier.lc_date;
            this.fields.supplier_period  = supplier.tenor_day;
            // this.fields.btb_child[0].pi_id = supplier.pi_id;
            this.fields.btb_child[0].amend_no = '0';
            this.fields.btb_child[0].amend_date = supplier.lc_date;
            // this.fields.btb_child[0].amend_value = parseFloat(supplier.total_pi_value).toFixed(2);
            this.fields.btb_child[0].amend_reason = 'New';
            // this.fields.btb_child[0].amount = parseFloat(supplier.total_pi_value).toFixed(2);
            this.fields.btb_child[0].credit_report = 'No';
            this.fields.btb_child[0].last_ship_date = supplier.last_shipment_date;
            // this.fields.btb_child[0].expiry_date = supplier.expiry_date;
            this.pi_list = [];
            this.pi_list = supplier.pi_data;
            this.supplier_dialog = false;
            this.pi_dialog = true;
            // this.calculateTotalValue();
        },

        checkAll(){
            this.isCheckAll = !this.isCheckAll;
            this.checkedPI = [];
            if(this.isCheckAll){ // Check all
                Object.values(this.pi_list).forEach((item) => {
                    this.checkedPI.push(item.pi_id);
                });
            }else{
                Object.values(this.pi_list).forEach((item) => {
                    this.checkedPI = [];
                });
            }
            this.calculateCheckedPIValue();
        },
        updateCheckAll()
        {
            if(this.pi_list.length === this.checkedPI.length){
                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
            this.calculateCheckedPIValue();
        },
        calculateCheckedPIValue()
        {
            this.total_pi_qty = 0;
            this.total_pi_value = 0;
            this.freight_charge = 0;
            if (this.checkedPI.length > 0) {
                Object.values(this.checkedPI).forEach((item) => {
                    let pi_data = this.pi_list.filter((pi) => {
                        return parseInt(pi.pi_id) == parseInt(item);
                    })[0];
                    this.total_pi_qty += parseFloat(pi_data.total_pi_qty);
                    this.total_pi_value += parseFloat(pi_data.pi_lc_portion && pi_data.pi_lc_portion > 0 ? pi_data.pi_lc_portion : pi_data.total_pi_value) + parseFloat(pi_data.freight_charge||0);
                    this.freight_charge += parseFloat(pi_data.freight_charge||0);
                });
            }
            this.total_pi_value = (this.total_pi_value).toFixed(2);
        },
        confirmSelectedPI() {

            if (this.checkedPI.length > 0) {
                this.fields.btb_child[0].pi_id = [];
                let amount = 0;
                Object.values(this.checkedPI).forEach((item) => {
                    let pi_data = this.pi_list.filter((pi) => {
                        return parseInt(pi.pi_id) == parseInt(item);
                    })[0];
                    this.fields.btb_child[0].pi_id.push(pi_data);
                    amount += parseFloat(pi_data.pi_lc_portion && pi_data.pi_lc_portion > 0 ? pi_data.pi_lc_portion : pi_data.total_pi_value) + parseFloat(pi_data.freight_charge||0);
                });
                this.fields.btb_child[0].amend_value = parseFloat(amount).toFixed(2);
                this.fields.btb_child[0].amount = parseFloat(amount).toFixed(2);
                this.calculateTotalValue();
                this.pi_dialog = false;
            } else {
                this.pi_list = [];
                $.notify("Please checked at least one PI!", "error");
            }
        },


        calculateTotalValue()
        {
            let sum_value = 0;
            Object.values(this.fields.btb_child).forEach((item) => {
                sum_value += item.amount ? parseFloat(item.amount) : 0;
            });
            this.fields.total_amend_amount = parseFloat(sum_value).toFixed(2);
        },
        calculateToalInsuranceCharge(){
            let total = 0;
            Object.values(this.fields.btb_child).forEach((item) => {
                total += item.insurance_charge ? parseFloat(item.insurance_charge) : 0;
            });
            this.fields.total_ic = parseFloat(total).toFixed(2);

        },
        calculateToalLcCharge (){
            let total = 0;
            Object.values(this.fields.btb_child).forEach((item) => {
                total += item.lc_charge ? parseFloat(item.lc_charge) : 0;
            });
            this.fields.total_lc_charge = parseFloat(total).toFixed(2);
        },
        save(){
            if(this.fields.is_dummy === false)
            {
                if(!this.fields.lc_number)
                {
                    $.notify("Please fill up the LC number!","error");
                    return;
                }
                if(!this.fields.lc_date)
                {
                    $.notify("Please fill up the LC date!","error");
                    return;
                }
                if(!this.fields.btb_child[0].lc_charge || parseFloat(this.fields.btb_child[0].lc_charge) <= 0)
                {
                    $.notify("Please fill up the LC charge!","error");
                    return;
                }
                if(!this.fields.btb_child[0].lc_charge_date)
                {
                    $.notify("Please fill up the LC charge date!","error");
                    return;
                }
            }
            if(this.fields.btb_child[0].currency_id && this.fields.btb_child[0].expiry_date)
            {
                this.errors = {};
                this.btnLoader = true;
                axios.post('btb/store',this.fields)
                .then(res => {
                    console.log(res);
                    this.btnLoader = false;
                    $.notify(res.data.message,res.data.status === true ? 'success' : 'error');
                    if(res.data.status === true)
                    {
                        this.dialog=false;
                        this.getListData();
                    }else{
                        this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }else{
                $.notify('Please fill up the amendmend others information by clickng the edit icon','error');
            }
        },
        editBTB(data, k)
        {
            try{
                axios.get('btb/edit/'+data.id)
                .then(response => {
                        if(response.data.status === true){
                            this.editData = response.data.data;
                            console.log(this.editData);
                            this.editIndex = k;
                            this.editModal = true;
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },
        update(data)
        {
            this.editModal = false;
            this.getListData();
        },
        viewBTB(data)
        {
            this.viewData = [];
            try{
                axios.get('btb/show/'+data.id)
                .then(response => {
                        if(response.data.status === true){
                            this.viewData = response.data.data;
                            this.viewModal = true;
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },
        viewODCFromBank(data)
        {
            this.viewODCFromBankData = [];
            try{
                axios.get('btb/odcfrom-bank/'+data.id)
                .then(response => {
                        if(response.data.status === true){
                            this.viewODCFromBankData = response.data.data;
                            this.ODCFromBankModal = true;
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },

        viewODCCopyFromBank(data)
        {
            this.viewODCCopyFromBankData = [];
            try{
                axios.get('btb/odcfrom-bank/'+data.id)
                .then(response => {
                        if(response.data.status === true){
                            this.viewODCCopyFromBankData = response.data.data;
                            this.ODCCopyFromBankModal = true;
                        }
                    })
            } catch (e){
                console.log(e)
            }
        },

        deleteBTB(data, k){
            this.dialogDelete = true
            this.fields.id = data.id;
            this.fields.lc_number = data.lc_number;
            this.fields.index = k;
        },
        deleteConfirm(){
            try{
                axios.delete('btb/delete/'+this.fields.id)
                .then(response => {
                        if(response.data.status === true){
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(response.data.message, response.data.status === true ? 'success' : 'error');
                    })
            } catch (e){
                console.log(e)
            }
        },
         viewBankTermsConditions(item,index)
        {
            this.bank_terms_conditions={
                bank_name:'',
                unit_image:'',
                hr_unit_name:'',
                hr_unit_telephone:'',
                hr_unit_address:'',
                terms_conditions:[]
            }
            try{
                axios.get('btb/bank_terms_conditions/'+item.id)
                .then(response => {

                    if(response.data.terms_conditions.length > 0)
                    {
                        this.bank_terms_conditions={
                            bank_name:response.data.bank_name,
                            unit_image: window.location.origin + response.data.hr_unit_logo,
                            hr_unit_name:response.data.hr_unit_name,
                            hr_unit_telephone:response.data.hr_unit_telephone,
                            hr_unit_address:response.data.hr_unit_address,
                            terms_conditions:response.data.terms_conditions
                        };
                        this.bankTermsConditionsViewModal = true;
                    }else{
                        $.notify('No terms & condition found!', 'error');
                    }

                })
            } catch (e){
                console.log(e)
            }
        },
        printFunction()
        {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/bank-terms-conditions.css",
                ],
            });

            print.render(document.getElementById("printAreaConditions"));
        },
        uploadFiles(item) {
            axios
                .get("/commercial/import/btb_list/getFiles/" + item.id)
                .then((response) => {
                    if (response.data.type === "success") {
                        this.all_files = response.data.value;
                        this.all_amend = response.data.amend;
                    }
                });

            $("#files").val(null);
            this.inputField.selected_amend_id = null;
            this.file_dialog_title = item.lc_number;
            this.file_dialog = true;
        },
        onFileChange(event) {
            this.inputField.files = event.target.files;
        },
        saveFile(e) {
            if (this.inputField.selected_amend_id == null) {
                $.notify("Select Amend No!", "error");
            }else if (this.inputField.files == null) {
                $.notify("insert file first!", "error");
            } else {
                let self = this;
                e.preventDefault();
                let formData = new FormData();

                for (var i = 0; i < this.inputField.files.length; i++) {
                    let file = this.inputField.files[i];

                    formData.append("files[" + i + "]", file);
                }
                formData.append(
                    "amend_id",
                    this.inputField.selected_amend_id
                );

                axios
                    .post("/commercial/import/btb_list/uploadFiles", formData, {
                        headers: {
                            "Content-Type": "multipart/form-data",
                        },
                    })
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.file_dialog = false;
                            self.all_files = [];
                            self.all_amend = [];
                        }
                    })
                    .catch(function () {
                        console.log("FAILURE!!");
                    });
            }
        },
        deleteFile(amend_id, row, col) {
            let self = this;
            if (confirm("Want to delete?")) {
                axios
                    .delete("/commercial/import/btb_list/deleteFile/" + amend_id)
                    .then(function (response) {
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === "success") {
                            self.all_files[row].splice(col, 1);
                        }
                    })
                    .catch(function () {
                        console.log("FAILURE!!");
                    });
            }
        },
    }
};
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
</style>

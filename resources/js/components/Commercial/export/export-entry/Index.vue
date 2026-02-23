<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">

                <!-- Start :: DataTable -->
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-7">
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

                            <div class="col-sm-12 col-md-5 d-flex justify-content-end">
                                <div class="form-group has-search mr-3">
                                    <button class="btn btn-primary btn-sm" @click="addItem" v-if="attributes.invoice_add">
                                        <i class="las la-plus-circle"></i> Add New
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
                                        <table class="table table-bordered table-sm c-table" id="app-table">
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
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index">
                                                    <td :style="{textAlign:column.textAlign,backgroundColor:(column.key === 'total_actual_invoice_value' ? '#d9ffd9' : '')}" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                                {{ row[column.key] }}
                                                        </template>
                                                        <template v-else-if="column.type === 'link'">
                                                            <a :href="column.url">{{ row[column.key] }}</a>
                                                        </template>
                                                        <template v-else-if="column.type === 'object'">
                                                            {{ column.modifier(row[column.key], row) }}
                                                        </template>

                                                        <template v-else-if="column.type === 'action'">
                                                            <div class="btn-group" v-if="row.file_id">
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <template v-if="parseInt(row.status) === 0 && attributes.invoice_edit">
                                                                        <a  type="button"
                                                                            class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="editItem(row, options.responseData.indexOf(row))">
                                                                            <i class="ace-icon fa fa-edit text-primary bigger-120"></i>
                                                                            <span class="text-black">Edit</span>
                                                                        </a>
                                                                    </template>
                                                                    <!-- <a v-if="
                                                                            parseInt(
                                                                                item.status
                                                                            ) === 0
                                                                        " type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="
                                                                            showLockConfirmModal(
                                                                                item,
                                                                                tableData.indexOf(
                                                                                    item
                                                                                )
                                                                            )
                                                                        "><i class="text-red fa fa-lock bigger-120"></i>
                                                                        <span class="text-black">Lock</span>
                                                                    </a> -->
                                                                    <a v-if="attributes.invoice_view" type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewItem(row.id)"><i
                                                                            class="text-success fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">View</span>
                                                                    </a>
                                                                    <!-- <a v-if="attributes.invoice_view && parseInt(row.b_id) === 51" type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewWeightListReport(row)"><i
                                                                            class="text-info fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">Weight List Report</span>
                                                                    </a> -->
                                                                    <a v-if="attributes.invoice_view && parseInt(row.b_id) === 51" type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="ovsAllReport(row.id)"><i
                                                                            class="text-info fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">ALL Report</span>
                                                                    </a>
                                                                    <a v-if="attributes.invoice_view && parseInt(row.b_id) === 56" type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewSanmarReport(row)"><i
                                                                            class="text-info fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">All Reports</span>
                                                                    </a>
                                                                    <a v-if="attributes.invoice_view && parseInt(row.b_id) === 44" type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewJCPReport(row)"><i
                                                                            class="text-info fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">All Reports</span>
                                                                    </a>
                                                                    <!-- <a v-if="item.b_id=='51'" type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="
                                                                            ovsAllReport(
                                                                                item.id
                                                                            )
                                                                        "><i class="text-warning fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">OVS ALL REPORT</span>
                                                                    </a> -->
                                                                    <a v-if="attributes.invoice_edit" type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="
                                                                            showUploadFileModal(
                                                                                row
                                                                            )
                                                                        "><i class="text-warning fa fa-upload bigger-120"></i>
                                                                        <span class="text-black">Upload File</span>
                                                                    </a>
                                                                    <a v-if="attributes.invoice_edit" type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="
                                                                            showLodingAdviceUploadFileModal(
                                                                                row
                                                                            )
                                                                        "><i class="text-warning fa fa-upload bigger-120"></i>
                                                                        <span class="text-black">Loding Advice</span>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="btn-group" v-else>
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="viewItem(row.id)">
                                                                        <i class="text-success fa fa-file-text bigger-120"></i>
                                                                        <span class="text-black">View</span>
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
                 <!-- End :: DataTable -->
            </div>
        </div>





        <div id="splTrack-modal" v-if="showUnlockPOConfirm" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;z-index: 999999999;
            " aria-modal="true" >
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content text-center" style="width: 600px;margin: 150px auto;">
                    <h5 class="delete_title font-weight-bold" style="margin:10px auto;width:590px !important;">
                        Are you sure you want to unlock po no.
                        {{ unlock_po_no }}?
                    </h5>
                    <div style="border-top: 1px solid #d7dbda;padding: 5px 30px;text-align: center; ">
                        <button text @click="showUnlockPOConfirm = false" class="btn btn-danger btn-sm text-white mr-5" style="width:100px;">
                            <i class="fa fa-times-circle"></i> Cancel
                        </button>
                        <button text @click="unlockConfirm" class="btn btn-primary btn-sm text-white" style="width:100px;">
                            <i class="fa fa-check-circle"></i>Yes
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 100% !important;">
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
                            <div class='col-md-7 pb-0' v-if="sc_msg">
                                <div class="alert alert-danger alert-dismissible fade show m-0" style="border:1px solid white !important;" role="alert">
                                    <marquee behavior="scroll" direction="left"><strong>{{sc_msg}}</strong></marquee>
                                </div>
                            </div>
                            <div class='col-md-7 pb-0' v-if="sc_warning_msg">
                                <div class="alert alert-danger alert-dismissible fade show m-0" style="border:1px solid white !important;" role="alert">
                                    <marquee behavior="scroll" direction="left"><strong>{{sc_warning_msg}}</strong></marquee>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0">
                                <div class="container-fluid pt-3" style="position: relative">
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
                                    <div class="row" v-else>
                                        <div class="col-md-9 px-0">
                                            <div class="card" style="z-index: 9 !important">
                                                <div class="card-body bordered" style="padding:0 15px;">
                                                    <h5 class="floating-title">
                                                        Contract/ELC Information
                                                    </h5>
                                                    <div class="row pt-3">

                                                        <div class="col-md-4 col-sm-12 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <label for="lc_type">Type</label>
                                                                <div class="custom-input-div">
                                                                    <input type="radio" :disabled="modalType ==='Edit' ? true : false" v-model="fields.lc_type" value="1" class="mr-1"> Contract
                                                                    <input type="radio" :disabled="modalType ==='Edit' ? true : false" v-model="fields.lc_type" value="2" class="ml-3 mr-1"> ELC
                                                                    <input type="radio" :disabled="modalType ==='Edit' ? true : false" v-model="fields.lc_type" value="3" class="ml-3 mr-1"> SMS
                                                                    <input type="radio" :disabled="modalType ==='Edit' ? true : false" v-model="fields.lc_type" value="4" class="ml-3 mr-1"> Photo Sample
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-4 px-1 pt-0 pb-3" v-if="modalType ==='Add'">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="po_id" :filterable="false" @input="getPOData" :options="pos" label="po_no"
                                                                 :reduce="(po) =>po.po_id" @search="onPOSearch" id="po_no" placeholder="Search PO No. ...">
                                                                    <template slot="no-options">
                                                                        Type to search PO No. ...
                                                                    </template>
                                                                </v-select>
                                                                <label for="po_no">PO No.</label>
                                                                <small v-if="errors.po_id" class="text-danger">{{errors.po_id[0]}}</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3" v-if="modalType ==='Add'">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.file_id" :filterable="false" @input="getFileData" :options="files" label="file_no"
                                                                     :reduce="(file) =>file.id" @search="onSearch" id="file_no" placeholder="Search File No. ... ...">
                                                                    <template slot="no-options">
                                                                        Type to search File No. ...
                                                                    </template>
                                                                </v-select>
                                                                <label for="file_no">File No.</label>
                                                                <small v-if="errors.file_id" class="text-danger">{{errors.file_id[0]}}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3" v-else>
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="hidden" id="file_id" class="form-control"
                                                                    v-model="
                                                                        fields.file_id
                                                                    " autocomplete="off" readonly />
                                                                <input type="text" id="file_no" class="form-control"
                                                                    v-model="
                                                                        fields.file_no
                                                                    " autocomplete="off" readonly />
                                                                <label for="file_no">File
                                                                    No.</label>
                                                                <small v-if="
                                                                        errors.file_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .file_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row pb-3">

                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3"  v-if="modalType ==='Edit'">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="invoice_no" class="form-control"
                                                                    v-model="
                                                                        fields.invoice_no
                                                                    " autocomplete="off" readonly />
                                                                <label for="invoice_no">Invoice
                                                                    No.</label>
                                                                <small v-if="
                                                                        errors.invoice_no
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .invoice_no[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="date" id="invoice_date"
                                                                    class="form-control" v-model="
                                                                        fields.invoice_date
                                                                    " autocomplete="off" />
                                                                <label for="invoice_date">Invoice
                                                                    Date</label>
                                                                <small v-if="
                                                                        errors.invoice_date
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .invoice_date[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="px-1 pt-0 pb-3" :class="modalType ==='Add' ? 'col-md-3' : 'col-md-2'">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="exp_no" class="form-control"
                                                                    v-model="
                                                                        fields.exp_no
                                                                    " autocomplete="off" />
                                                                <label for="exp_no">Exp.
                                                                    No.</label>
                                                                <small v-if="
                                                                        errors.exp_no
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .exp_no[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="date" id="exp_date" class="form-control"
                                                                    v-model="
                                                                        fields.exp_date
                                                                    " autocomplete="off" />
                                                                <label for="exp_date">Exp.
                                                                    Date</label>
                                                                <small v-if="
                                                                        errors.exp_date
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .exp_date[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="px-1 pt-0 pb-3" :class="modalType ==='Add' ? 'col-md-3' : 'col-md-2'">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="elc_no" class="form-control"
                                                                    :style="parseInt(fields.buyer_id) !== 51 &&
                                                                        lc_list.length &&
                                                                        modalType ===
                                                                            'Add'
                                                                            ? 'background: #e9ecef;'
                                                                            : ''
                                                                    "  v-model="fields.elc_no"
                                                                     autocomplete="off" :readonly="parseInt(fields.buyer_id) === 51 ? false : true" />
                                                                <label for="elc_no" v-if="parseInt(fields.lc_type) !== 2">Contract No. <i @click="lcDataModal = (modalType === 'Add' && lc_list.length) ? true : false" v-if="lc_list.length" class="text-primary fa fa-th-list" style="cursor:pointer;" title="Show List"></i></label>
                                                                <label for="elc_no" v-if="parseInt(fields.lc_type) === 2">ELC No. <i @click="lcDataModal = (modalType === 'Add' && lc_list.length) ? true : false" v-if="lc_list.length" class="text-primary fa fa-th-list" style="cursor:pointer;" title="Show List"></i></label>
                                                                <small v-if="
                                                                        errors.elc_no
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .elc_no[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input :type="parseInt(fields.buyer_id) === 51 ? 'date' : 'text'" id="elc_date" class="form-control"
                                                                    v-model="
                                                                        fields.elc_date
                                                                    " autocomplete="off"  :readonly="parseInt(fields.buyer_id) === 51 ? false : true" />
                                                                <label for="elc_date" v-if="parseInt(fields.lc_type) !== 2">Contract Date</label>
                                                                <label for="elc_date" v-if="parseInt(fields.lc_type) === 2">ELC Date</label>
                                                                <small v-if="
                                                                        errors.elc_date
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .elc_date[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="bank" class="form-control"
                                                                    v-model="
                                                                        fields.bank
                                                                    " autocomplete="off" readonly />
                                                                <label for="bank" v-if="parseInt(fields.lc_type) !== 2">Contract Open Bank</label>
                                                                <label for="bank" v-if="parseInt(fields.lc_type) === 2">ELC Open Bank</label>
                                                                <small v-if="
                                                                        errors.bank
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .bank[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="hidden" id="buyer_id" class="form-control"
                                                                    v-model="
                                                                        fields.buyer_id
                                                                    " autocomplete="off" />
                                                                <input type="text" id="buyer" class="form-control"
                                                                    v-model="
                                                                        fields.buyer
                                                                    " autocomplete="off" readonly />
                                                                <label for="buyer">Buyer</label>
                                                                <small v-if="
                                                                        errors.buyer
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .buyer[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="buyer_bank" class="form-control"
                                                                    v-model="
                                                                        fields.buyer_bank
                                                                    " autocomplete="off" readonly />
                                                                <label for="buyer_bank">Buyer
                                                                    Bank</label>
                                                                <small v-if="
                                                                        errors.buyer_bank
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .buyer_bank[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="
                                                                        fields.ship_mode_id
                                                                    " :options="
                                                                        ship_mode
                                                                    " label="shipping_mode_name" :reduce="
                                                                        (
                                                                            mode
                                                                        ) =>
                                                                            mode.id
                                                                    " id="ship_mode_id" placeholder="Select Mode" @input="setLoadingPorts()">
                                                                </v-select>
                                                                <label for="ship_mode_id">Shipping
                                                                    Mode</label>
                                                                <small v-if="
                                                                        errors.ship_mode_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .ship_mode_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="px-1 pt-0 pb-3 col-md-2">
                                                            <div class="form-group has-required has-float-label">
                                                                 <v-select v-model="
                                                                        fields.port_of_loading
                                                                    " :options="
                                                                        loading_ports
                                                                    " label="name" :reduce="
                                                                        (
                                                                            port
                                                                        ) =>
                                                                            port.name
                                                                    " id="port_of_loading" placeholder="Select Loading Port">
                                                                </v-select>
                                                                <label for="port_of_loading">Port Of
                                                                    Loading</label>
                                                                <small v-if="
                                                                        errors.port_of_loading
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .port_of_loading[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="
                                                                        fields.inco_term_id
                                                                    " :options="
                                                                        incoterms
                                                                    " label="name" :reduce="
                                                                        (
                                                                            incoterm
                                                                        ) =>
                                                                            incoterm.id
                                                                    " id="inco_term_id" placeholder="Select Incoterms">
                                                                </v-select>
                                                                <label for="inco_term_id">Incoterms</label>
                                                                <small v-if="
                                                                        errors.inco_term_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .inco_term_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="item" class="form-control"
                                                                    v-model="
                                                                        fields.item
                                                                    " autocomplete="off" />
                                                                <label for="item">Item</label>
                                                                <small v-if="
                                                                        errors.item
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .item[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="
                                                                        fields.country_id
                                                                    " @input="getBuyerNotifyParty();buyerAddress();" :options="
                                                                        countries
                                                                    " id="country_id" label="cnt_name" :reduce="
                                                                        (
                                                                            country
                                                                        ) =>
                                                                            country.cnt_id
                                                                    " placeholder="Select Country">
                                                                </v-select>
                                                                <label for="country_id">Destination</label>
                                                                <small v-if="
                                                                        errors.country_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .country_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4 col-sm-12 px-1 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.mr_port_id" :options="ports" @input="getDeliveryAddress" id="mr_port_id" label="port_name"
                                                                :reduce="(port) => port.id" placeholder="Select Port">
                                                                </v-select>
                                                                <label for="mr_port_id">Port Of Discharge</label>
                                                                <small v-if="errors.mr_port_id" class="text-danger">{{errors.mr_port_id[0]}}</small>
                                                            </div>
                                                        </div>

                                                        <div class="px-1 pt-0 pb-3 col-md-6">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="fabric_description"
                                                                    class="form-control" v-model="
                                                                        fields.fabric_description
                                                                    " @input="setGoodsDescription('fc')" autocomplete="off"  />
                                                                <label for="fabric_description">Fabric
                                                                    Composition</label>
                                                                <small v-if="
                                                                        errors.fabric_description
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .fabric_description[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="garment_description"
                                                                    class="form-control" v-model="
                                                                        fields.garment_description
                                                                    " @input="setGoodsDescription('dg')" autocomplete="off"  />
                                                                <label for="garment_description">
                                                                    Description Of Goods</label>
                                                                <small v-if="
                                                                        errors.garment_description
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .garment_description[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>


                                                        <div class="col-md-3 col-sm-12 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="
                                                                        fields.country_dccode_id
                                                                    " :options="
                                                                        country_dccodes
                                                                    " id="country_dccode_id" label="dc_code" :reduce="
                                                                        (
                                                                            cdecode
                                                                        ) =>
                                                                            cdecode.id
                                                                    " placeholder="Select Decode">
                                                                </v-select>
                                                                <label for="country_dccode_id">Country Dc Code</label>
                                                                <small v-if="
                                                                        errors.country_dccode_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .country_dccode_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-6 px-1 pt-0 pb-3" v-if="parseInt(fields.buyer_id) === 51">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="inspection_charge"
                                                                    class="form-control text-right" v-model="
                                                                        fields.inspection_charge
                                                                    " autocomplete="off" @input="calculateInspectionCharge()" />
                                                                <label for="inspection_charge">Inspection Charge (%)</label>
                                                                <small v-if="
                                                                        errors.inspection_charge
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .inspection_charge[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <template v-if="parseInt(fields.buyer_id) === 102">
                                                            <div class="col-md-2 col-sm-6 px-1 pt-0 pb-3">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="master_lc"  class="form-control" v-model="fields.master_lc" autocomplete="off"  />
                                                                    <label for="master_lc">Master LC</label>
                                                                    <small v-if="
                                                                            errors.master_lc
                                                                        " class="text-danger">{{
                                                                            errors
                                                                                .master_lc[0]
                                                                        }}</small>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2 col-sm-6 px-1 pt-0 pb-3" >
                                                                <div class="form-group has-float-label">
                                                                    <input type="date" id="master_lc_dt"  class="form-control" v-model="fields.master_lc_dt" autocomplete="off"  />
                                                                    <label for="master_lc_dt">Master LC Date</label>
                                                                    <small v-if="
                                                                            errors.master_lc_dt
                                                                        " class="text-danger">{{
                                                                            errors
                                                                                .master_lc_dt[0]
                                                                        }}</small>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template v-else>
                                                            <div class="col-md-2 col-sm-6 px-1 pt-0 pb-3" v-if="parseInt(fields.buyer_id) !== 51">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="pli_discount"
                                                                        class="form-control text-right" v-model="
                                                                            fields.pli_discount
                                                                        " autocomplete="off" @input="calculateTotalValue()" />
                                                                    <label for="pli_discount">PLI Discount (%)</label>
                                                                    <small v-if="
                                                                            errors.pli_discount
                                                                        " class="text-danger">{{
                                                                            errors
                                                                                .pli_discount[0]
                                                                        }}</small>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-2 col-sm-6 px-1 pt-0 pb-3"  v-if="parseInt(fields.buyer_id) !== 51">
                                                                <div class="form-group has-float-label">
                                                                    <input type="text" id="spl_discount"
                                                                        class="form-control text-right" v-model="
                                                                            fields.spl_discount
                                                                        " autocomplete="off" @input="calculateTotalValue()" />
                                                                    <label for="spl_discount">SPL Discount (%)</label>
                                                                    <small v-if="
                                                                            errors.spl_discount
                                                                        " class="text-danger">{{
                                                                            errors
                                                                                .spl_discount[0]
                                                                        }}</small>
                                                                </div>
                                                            </div>
                                                        </template>

                                                        <div class="col-md-2 col-sm-6 px-1 pt-0 pb-3"  v-if="parseInt(fields.country_id) === 101">
                                                            <div class="form-group has-float-label">
                                                                <input type="text" id="io_no"
                                                                    class="form-control" v-model="
                                                                        fields.io_no
                                                                    " autocomplete="off" />
                                                                <label for="io_no">IO No.</label>
                                                                <small v-if="
                                                                        errors.io_no
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .io_no[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                         <div class="col-sm-12 px-1 pt-0 pb-3" :class="parseInt(fields.country_id) === 101 ? 'col-md-3 ' :'col-md-5'">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="
                                                                        fields.cm_shipping_documents_id
                                                                    " :options="
                                                                        shipping_documents
                                                                    " id="cm_shipping_documents_id" label="documents_address" :reduce="
                                                                        (
                                                                            shipping_document
                                                                        ) =>
                                                                            shipping_document.id
                                                                    " placeholder="Select Decode">
                                                                </v-select>
                                                                <label for="cm_shipping_documents_id">Original Shipping Documents</label>
                                                                <small v-if="
                                                                        errors.cm_shipping_documents_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .cm_shipping_documents_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 px-1 pt-0 pb-3" :class="fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 'col-md-6' : 'col-md-12'">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.buyer_address_id"
                                                                 :options="buyer_address" label="address" :reduce="(address) =>address.id"
                                                                  id="buyer_address_id" placeholder="Select Address">
                                                                </v-select>
                                                                <label for="buyer_address_id">Buyer Address</label>
                                                                <small v-if="
                                                                        errors.buyer_address_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .buyer_address_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-12 px-1 pt-0 pb-3" v-if="fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="fields.buyer_apparel_address_id"
                                                                 :options="buyer_apparel_address" label="address" :reduce="(address) =>address.id"
                                                                  id="buyer_apparel_address_id" placeholder="Select Address">
                                                                </v-select>
                                                                <label for="buyer_apparel_address_id">Buyer Apparel Address</label>
                                                                <small v-if="
                                                                        errors.buyer_apparel_address_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .buyer_apparel_address_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 pr-0">
                                            <div class="card" style="z-index: 9 !important">
                                                <div class="card-body bordered" style="min-height: 390px;padding:0 15px;">
                                                    <h5 class="floating-title">
                                                        Notify Party & Delivery
                                                        Address
                                                    </h5>
                                                    <div class="row py-3">
                                                        <div class="col-md-12 col-sm-12 px-1 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <v-select v-model="
                                                                        fields.notify_party_id
                                                                    " :options="
                                                                        parties
                                                                    " @input="
                                                                        getNotifyPartyContacts()
                                                                    " id="notify_party_id" label="name" :reduce="
                                                                        (
                                                                            party
                                                                        ) =>
                                                                            party.id
                                                                    " placeholder="Select Notify Party">
                                                                </v-select>
                                                                <label for="notify_party_id">Notify
                                                                    Party</label>
                                                                <small v-if="
                                                                        errors.notify_party_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .notify_party_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="
                                                                        fields.notify_party_contact_id
                                                                    " multiple :options="
                                                                        contacts
                                                                    " id="notify_party_contact_id" label="name"
                                                                    :reduce="
                                                                        (
                                                                            party
                                                                        ) =>
                                                                            party.id
                                                                    " placeholder="Select Also Notify Party">
                                                                </v-select>
                                                                <label for="notify_party_contact_id">Also Notify
                                                                    Party</label>
                                                                <small v-if="
                                                                        errors.notify_party_contact_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .notify_party_contact_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.delivery_address_id" :options="delivery_addresses" id="delivery_address_id" label="delivery_address"
                                                                :reduce="(address) => address.id" placeholder="Select Delivery Address">
                                                                </v-select>
                                                                <label for="delivery_address_id">Delivery Address</label>
                                                                <small v-if="errors.delivery_address_id" class="text-danger">{{errors.delivery_address_id[0]}}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 px-1 pt-0 pb-3">
                                                            <div class="form-group has-float-label">
                                                                <v-select v-model="fields.warehouse_address_id" :options="warehouse_addresses"
                                                                 id="warehouse_address_id" label="warehouse_address" :reduce="(warehouse) => warehouse.id" placeholder="Select Warehouse Address">
                                                                </v-select>
                                                                <label for="warehouse_address_id">Warehouse Address</label>
                                                                <small v-if="
                                                                        errors.warehouse_address_id
                                                                    " class="text-danger">{{
                                                                        errors
                                                                            .warehouse_address_id[0]
                                                                    }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 px-1 pt-0 pb-3">
                                                            <input type="checkbox" v-model="fields.is_hub"> <b>HUB Invoice</b>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ===== -->
                                        <div class="col-md-12 px-0">
                                            <div class="card">
                                                <div class="card-body bordered" style="padding:0 15px;">
                                                    <h5 class="floating-title">
                                                        PO Information
                                                    </h5>
                                                    <div class="row py-3 px-2" style="
                                                            overflow-x: scroll;margin-bottom: 50px;
                                                        ">
                                                        <table class="table table-sm table-bordered c-table"
                                                            id="amendment_section">
                                                            <thead class="bg-primary">
                                                                <tr>
                                                                    <th class="text-center">PO No. <span v-if="Number(fields.buyer_id) !== 68">/ Style No.</span></th>
                                                                    <th class="text-center">Order No.</th>
                                                                    <th class="text-center">Fob Date</th>
                                                                    <th class="text-center">Country</th>
                                                                    <th class="text-center">Color</th>
                                                                    <th class="text-center" style="width: 80px;" v-if="parseInt(fields.buyer_id) === 72">FOB $</th>
                                                                    <th class="text-center" v-if="fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0">Actual UPX $</th>
                                                                    <th class="text-center" style="width: 80px;">UPX $</th>
                                                                    <th></th>
                                                                    <th class="text-center" style="width: 100px;">Order Qty</th>
                                                                    <th class="text-center" style="width: 100px;">Export Qty</th>
                                                                    <th></th>
                                                                    <th class="text-center" style="width: 100px;">Invoice Qty</th>
                                                                    <th class="text-center" style="width: 100px;" v-if="fields.id && fields.is_hub">Remaining Qty</th>
                                                                    <th class="text-center" style="width: 100px;" v-if="fields.id && fields.is_hub">Transfer Qty</th>
                                                                    <th class="text-center" style="width:65px;">Cartons</th>
                                                                    <th class="text-center" style="width: 100px;" v-if="fields.id && fields.is_hub">Remaining<br> Ctn Qty</th>
                                                                    <th class="text-center" style="width: 100px;" v-if="fields.id && fields.is_hub">Transfer Ctn <br>Qty</th>
                                                                    <th class="text-center" style="width: 105px;">Value $</th>
                                                                    <th class="text-center" style="width: 105px;" v-if="fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0">Actual Value $</th>
                                                                    <th class="text-center" style="width: 120px;">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <template v-if="fields.po_list.length > 0">
                                                                    <tr v-for="(po_list,i) in fields.po_list" :key="po_list.rand_code">
                                                                        <td class="text-center" :class="po_list.unit_id ? '' : 'table-danger'">
                                                                            <template v-if="po_list.id">
                                                                                <input v-if="!ex_fty" type="checkbox" v-model="transferPo" :id="`po_no_${po_list.id}`" :value="po_list" />
                                                                            </template>

                                                                            {{ po_list.po_no }}  <span v-if="Number(fields.buyer_id) !== 68">/ {{ po_list.stl_no}}</span>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{
                                                                                po_list.order_no
                                                                            }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{
                                                                                po_list.fob_date
                                                                            }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{
                                                                                po_list.cnt_name
                                                                            }}
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{
                                                                                po_list.clr_name
                                                                            }}
                                                                        </td>
                                                                        <td v-if="parseInt(fields.buyer_id) === 72">
                                                                            <input type="text" :disabled="ex_fty_dt_status" class="form-control text-right" style="width: 60px;" v-model="po_list.custom_price"  />
                                                                        </td>
                                                                        <td class="text-center" v-if="fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0">
                                                                            <input type="number"  :disabled="ex_fty_dt_status" class="form-control text-right" @keyup="
                                                                                    calculateActualValue(po_list)" style="width: 60px;" v-model="po_list.actual_upx" />
                                                                        </td>
                                                                        <td class="text-right"  :class="
                                                                                po_list.price_status ===
                                                                                true
                                                                                    ? 'tooltip-wrapper'
                                                                                    : ''
                                                                            ">
                                                                            <div class="toolTip">
                                                                                {{
                                                                                    po_list.price_status ===
                                                                                    true
                                                                                        ? `Please update actual PO price ${po_list.old_price}`
                                                                                        : ""
                                                                                }}
                                                                            </div>
                                                                            <input type="text" @keyup="
                                                                                    calculateValue(
                                                                                        i,
                                                                                        1
                                                                                    )
                                                                                " class="form-control text-right" style="
                                                                                    width: 60px;
                                                                                "  :disabled="ex_fty_dt_status" v-model="
                                                                                    po_list.upx
                                                                                " :style="
                                                                                    po_list.price_status ===
                                                                                    true
                                                                                        ? 'background:#ff6f00;color:white;'
                                                                                        : ''
                                                                                " />
                                                                            <small v-if="
                                                                                    errors[
                                                                                        `po_list.${i}.upx`
                                                                                    ]
                                                                                " class="text-danger">{{
                                                                                    errors[
                                                                                        `po_list.${i}.upx`
                                                                                    ][0]
                                                                                }}</small>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{
                                                                                po_list.upx
                                                                                    ? po_list.upx_uom
                                                                                    : ""
                                                                            }}
                                                                        </td>
                                                                        <td class="text-right">
                                                                            <input :readonly="true" type="text"
                                                                                class="form-control text-right" style="
                                                                                    width: 80px;
                                                                                " v-model="
                                                                                    po_list.actual_qty
                                                                                " />
                                                                        </td>
                                                                        <td class="text-right">
                                                                            <input :readonly="true" type="text"
                                                                                class="form-control text-right" style="
                                                                                    width: 80px;
                                                                                " v-model="
                                                                                    po_list.po_qty
                                                                                " />
                                                                            <small v-if="
                                                                                    errors[
                                                                                        `po_list.${i}.po_qty`
                                                                                    ]
                                                                                " class="text-danger">{{
                                                                                    errors[
                                                                                        `po_list.${i}.po_qty`
                                                                                    ][0]
                                                                                }}</small>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            {{
                                                                                po_list.po_qty
                                                                                    ? po_list.order_uom
                                                                                    : ""
                                                                            }}
                                                                        </td>
                                                                        <!-- <td class="text-right">
                                                                            <input :readonly="parseInt(fields.buyer_id) === 51 ? true : false" type="text"
                                                                                class="form-control text-right" style="
                                                                                    width: 120px;
                                                                                " v-model="
                                                                                    po_list.total_export_qty
                                                                                " />
                                                                        </td> -->
                                                                        <td class="text-right" :class="
                                                                                po_list.qty_changed ===
                                                                                true
                                                                                    ? 'tooltip-wrapper'
                                                                                    : ''
                                                                            ">
                                                                            <div class="toolTip">
                                                                                {{
                                                                                    po_list.qty_changed ===
                                                                                    true
                                                                                        ? `Quantity changed from ${po_list.old_inv_qty} to ${po_list.invoice_qty}`
                                                                                        : ""
                                                                                }}
                                                                            </div>
                                                                            <input type="text" @keyup="
                                                                                    calculateValue(
                                                                                        i,
                                                                                        1
                                                                                    )
                                                                                " class="form-control text-right" style="
                                                                                    width: 80px;
                                                                                " :style="
                                                                                    po_list.qty_changed ===
                                                                                    true
                                                                                        ? 'background:#ff6f00;color:white;'
                                                                                        : ''
                                                                                " :disabled="ex_fty_dt_status" v-model="
                                                                                    po_list.invoice_qty
                                                                                " />
                                                                            <small v-if="
                                                                                    errors[
                                                                                        `po_list.${i}.invoice_qty`
                                                                                    ]
                                                                                " class="text-danger">{{
                                                                                    errors[
                                                                                        `po_list.${i}.invoice_qty`
                                                                                    ][0]
                                                                                }}</small>
                                                                        </td>
                                                                        <td class="text-center" v-if="fields.id && fields.is_hub">{{ parseInt(po_list.invoice_qty) - parseInt(po_list.prev_transfer_qty||0) }}</td>
                                                                        <td class="text-center" v-if="fields.id && fields.is_hub">
                                                                            <input type="number" :disabled="parseInt(po_list.invoice_qty) - parseInt(po_list.prev_transfer_qty||0) > 0 && move_type === 2 ? false : true" v-model="po_list.transfer_qty" @input="checkTransferableQty(po_list)" :id="`transfer_qty_${i}`" class="form-control text-center">

                                                                        </td>
                                                                        <td class="text-right">
                                                                            <input type="text"
                                                                                class="form-control text-right" style="width:60px;"
                                                                                v-model="
                                                                                    po_list.carton_qty
                                                                                " />
                                                                        </td>
                                                                        <td class="text-center" v-if="fields.id && fields.is_hub">{{ parseFloat(po_list.carton_qty) - parseFloat(po_list.prev_transfer_ctn_qty||0) > 0 ? (parseFloat(po_list.carton_qty) - parseFloat(po_list.prev_transfer_ctn_qty||0)) : 0 }}</td>
                                                                        <td class="text-center" v-if="fields.id && fields.is_hub">
                                                                            <input type="number" :disabled="parseFloat(po_list.carton_qty) - parseFloat(po_list.prev_transfer_ctn_qty||0) > 0  && move_type === 2 ? false : true" v-model="po_list.transfer_ctn_qty" @input="checkTransferableCtnQty(po_list)" :id="`transfer_qty_${i}`" class="form-control text-center">

                                                                        </td>
                                                                        <td class="text-right">
                                                                            <input type="text"
                                                                                class="form-control wd100 text-right"
                                                                                v-model="
                                                                                    po_list.value
                                                                                " readonly />
                                                                            <small v-if="
                                                                                    errors[
                                                                                        `po_list.${i}.value`
                                                                                    ]
                                                                                " class="text-danger">{{
                                                                                    errors[
                                                                                        `po_list.${i}.value`
                                                                                    ][0]
                                                                                }}</small>
                                                                        </td>
                                                                        <td class="text-right" v-if="fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0">
                                                                            <input type="text"
                                                                                class="form-control wd100 text-right"
                                                                                v-model="
                                                                                    po_list.actual_value
                                                                                " readonly />
                                                                            <small v-if="
                                                                                    errors[
                                                                                        `po_list.${i}.value`
                                                                                    ]
                                                                                " class="text-danger">{{
                                                                                    errors[
                                                                                        `po_list.${i}.value`
                                                                                    ][0]
                                                                                }}</small>
                                                                        </td>
                                                                        <td class="text-center" style="white-space: nowrap;">

                                                                            <button v-if="[49,171].includes(parseInt(fields.buyer_id))" @click="po_list.tc_status = (parseInt(po_list.tc_status) === 1 ? 0 : 1)" type="button"
                                                                                class="btn btn-xs text-white mr-2 mb-1" style="background:purple;border:1px solid purple;padding: 2px 1px 0px 1px !important;"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="TC">
                                                                                <i class="fa " style="font-size:18px;" :class="parseInt(po_list.tc_status) === 1 ? 'fa-check-square' : 'fa-square'" aria-hidden="true"></i>
                                                                            </button>

                                                                            <button v-if="parseInt(fields.buyer_id) === 68 && !ex_fty" type="button"
                                                                                class="btn btn-xs btn-success text-white mr-2 mb-1"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Copy" @click="copyRow(po_list)">
                                                                                <i class="fa fa-clone" aria-hidden="true"></i>
                                                                            </button>
                                                                            <button v-if="parseInt(fields.buyer_id) === 51 && !ex_fty" type="button"
                                                                                class="btn btn-xs text-white mr-2 mb-1" :class="parseInt(po_list.pk_status) === 1 ? 'btn-success' : 'btn-secondary'"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Update PO Gender and Size" @click="editSizeGender(po_list,i)">
                                                                                <i class="fa fa-spinner fa-spin" aria-hidden="true" v-if="po_loader && po_index === i"></i>
                                                                                <i class="fa fa-users" aria-hidden="true" v-else></i>
                                                                            </button>
                                                                            <button v-if="po_list.po_id" type="button"
                                                                                class="btn btn-xs btn-primary text-white mr-2 mb-1"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Edit" @click="
                                                                                    editRow(
                                                                                        po_list,
                                                                                        i
                                                                                    )
                                                                                ">
                                                                                <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                            </button>
                                                                            <template v-if="fields.id &&  !ex_fty_dt_status">
                                                                                <button v-if="parseFloat(po_list.prev_transfer_qty||0) <= 0" type="button" data-toggle="tooltip"
                                                                                    data-placement="top" title="Remove"
                                                                                    data-original-title="Remove"
                                                                                    class="btn btn-xs btn-danger mb-1" @click="removeRow(i,po_list.id)">
                                                                                    <i class="fa fa-spinner fa-spin" v-if="po_remove_loader && i === parseInt(po_remove_index)"></i>
                                                                                    <i class="ace-icon fa fa-trash" v-else></i>
                                                                                </button>
                                                                            </template>
                                                                            <template v-else>
                                                                                <button v-if="!ex_fty" type="button" data-toggle="tooltip"
                                                                                    data-placement="top" title="Remove"
                                                                                    data-original-title="Remove"
                                                                                    class="btn btn-xs btn-danger mb-1" @click="
                                                                                        removeRow(i,po_list.id)
                                                                                    ">
                                                                                    <i class="fa fa-spinner fa-spin" v-if="po_remove_loader && i === parseInt(po_remove_index)"></i>
                                                                                    <i class="ace-icon fa fa-trash" v-else></i>
                                                                                </button>
                                                                            </template>

                                                                            <button v-if="parseInt(po_list.lock_status) === 1" type="button" data-toggle="tooltip"
                                                                                data-placement="top" title="Unlock PO"
                                                                                data-original-title="Unlock PO"
                                                                                class="btn btn-xs btn-warning mb-1 ml-2" @click="
                                                                                    unlockPo(i,po_list)
                                                                                ">
                                                                                <i class="ace-icon fa fa-lock">
                                                                                </i>
                                                                            </button>
                                                                            <button v-if="parseInt(fields.buyer_id) === 47"  type="button" data-toggle="tooltip"
                                                                                data-placement="top" title="PO Size Group"
                                                                                data-original-title="PO Size Group"
                                                                                class="btn btn-xs btn-success ml-1 mb-1" @click="poSizeGroup(i,po_list)">
                                                                                <i class="ace-icon fa fa-sitemap">
                                                                                </i>
                                                                            </button>
                                                                            <button v-if="parseInt(fields.buyer_id) === 51 && parseInt(po_list.packing_length) > 0"  type="button" data-toggle="tooltip"
                                                                                data-placement="top" title="PO Details"
                                                                                data-original-title="PO Size Group"
                                                                                class="btn btn-xs btn-info ml-1 mb-1" @click="poPackingDetails(po_list)">
                                                                                <i class="ace-icon fa fa-eye">
                                                                                </i>
                                                                            </button>

                                                                        </td>
                                                                    </tr>
                                                                    <template v-if="parseInt(fields.buyer_id) === 44">
                                                                        <tr>
                                                                            <td :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : 12)+(fields.id && fields.is_hub ? 4 : 0)"></td>
                                                                            <td>
                                                                                <input type="text"  :disabled="ex_fty_dt_status"
                                                                                    class="form-control wd100 text-right"
                                                                                    v-model="
                                                                                        fields.invoice_value
                                                                                    " readonly />
                                                                            </td>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : 12)+(fields.id && fields.is_hub ? 4 : 0)">DEDUCT {{ fields.pli_discount }} PERCENT FOR P.L.I. ( - )</td>
                                                                            <td>
                                                                                <input type="text"  :disabled="ex_fty_dt_status"
                                                                                    class="form-control wd100 text-right"
                                                                                    v-model="
                                                                                        fields.pli_discount_amount
                                                                                    " readonly />
                                                                            </td>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td  :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : 12)+(fields.id && fields.is_hub ? 4 : 0)">DEDUCT {{ fields.spl_discount }} PERCENT FOR SPECIAL PROGRAM ( - )</td>
                                                                            <td>
                                                                                <input type="text"
                                                                                    class="form-control wd100 text-right"  :disabled="ex_fty_dt_status"
                                                                                    v-model="
                                                                                        fields.spl_discount_amount
                                                                                    " readonly />
                                                                            </td>
                                                                            <td></td>
                                                                        </tr>
                                                                        <template v-if="parseInt(fields.buyer_id) === 44">
                                                                            <tr>
                                                                                <td  :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : 12)+(fields.id && fields.is_hub ? 4 : 0)">Subtotal</td>
                                                                                <td><span class="form-control wd100 text-right">{{ totalInvoiceValue }}</span> </td>
                                                                                <td></td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td  :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : 12)+(fields.id && fields.is_hub ? 4 : 0)">
                                                                                    <p style="display: flex;align-items: center;">
                                                                                        Inland Transport Charge:
                                                                                        <input type="text" class="form-control wd100 text-right ml-2"
                                                                                            v-model="fields.transport_charge"  :disabled="ex_fty_dt_status"
                                                                                            @keyup="calculateTransportCost()" />
                                                                                        <span class="ml-1">/pc</span>
                                                                                    </p>
                                                                                </td>
                                                                                <td>
                                                                                    <input type="text"
                                                                                        class="form-control wd100 text-right"  :disabled="ex_fty_dt_status"
                                                                                        v-model="
                                                                                            fields.transport_value
                                                                                        " readonly />
                                                                                </td>
                                                                                <td></td>
                                                                            </tr>
                                                                        </template>
                                                                    </template>

                                                                    <template v-if="parseInt(fields.buyer_id) === 51">
                                                                        <tr>
                                                                            <td  :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : 12)+(fields.id && fields.is_hub ? 4 : 0)"></td>
                                                                            <td>
                                                                                <input type="text"
                                                                                    class="form-control wd100 text-right"  :disabled="ex_fty_dt_status"
                                                                                    v-model="
                                                                                        fields.invoice_value
                                                                                    " readonly />
                                                                            </td>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td  :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : 12)+(fields.id && fields.is_hub ? 4 : 0)"><b>Less {{fields.inspection_charge}} % Inspection Charge</b></td>
                                                                            <td>
                                                                                <input type="text"  :disabled="ex_fty_dt_status"
                                                                                    class="form-control wd100 text-right"
                                                                                    v-model="
                                                                                        fields.total_discount_amount
                                                                                    " readonly />
                                                                            </td>
                                                                            <td></td>
                                                                        </tr>
                                                                    </template>
                                                                    <template v-if="![44,51].includes(parseInt(fields.buyer_id))">
                                                                        <tr>
                                                                            <td  :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : (parseInt(fields.buyer_id) === 72 ? 13 : 12))+(fields.id && fields.is_hub ? 4 : 0)"></td>
                                                                            <td>
                                                                                <input type="text"  :disabled="ex_fty_dt_status"
                                                                                    class="form-control wd100 text-right"
                                                                                    v-model="
                                                                                        fields.invoice_value
                                                                                    " readonly />
                                                                            </td>
                                                                            <td>
                                                                                <input type="text"  :disabled="ex_fty_dt_status"
                                                                                    class="form-control wd100 text-right"
                                                                                    v-model="
                                                                                        fields.actual_invoice_value
                                                                                    " readonly />
                                                                            </td>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td  :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : (parseInt(fields.buyer_id) === 72 ? 13 : 12))+(fields.id && fields.is_hub ? 4 : 0)">
                                                                                <div class="form-group">
                                                                                    <input type="text" v-model="fields.discount_remarks" class="form-control" placeholder="Discount Remarks" />
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <input type="text"
                                                                                    class="form-control wd100 text-right"  :disabled="ex_fty_dt_status"
                                                                                    v-model="fields.total_discount_amount" @input="discountValue()" />
                                                                            </td>
                                                                            <td></td>
                                                                        </tr>
                                                                        <tr v-if="parseInt(fields.buyer_id) === 171">
                                                                            <td  :colspan="(fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? 13 : 12)+(fields.id && fields.is_hub ? 4 : 0)">
                                                                                <div class="form-group">
                                                                                    <input type="text" v-model="fields.prc_remarks" class="form-control" placeholder="Discount Remarks" />
                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <input type="text"  :disabled="ex_fty_dt_status" class="form-control wd100 text-right" v-model="fields.total_prc_amount" readonly />
                                                                            </td>
                                                                            <td></td>
                                                                        </tr>
                                                                    </template>


                                                                </template>
                                                                <tr>
                                                                    <td>
                                                                        <button v-show="poList.length > 0 && !ex_fty_dt_status" type="button"
                                                                            class="btn btn-sm btn-success"
                                                                            title="Show PO List" @click="
                                                                                showSelectLCPOList
                                                                            ">
                                                                            <i class="fa fa-list"></i>
                                                                        </button>
                                                                    </td>
                                                                    <td :colspan="fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0 ? (parseInt(fields.buyer_id) === 72 ? 8 : 7) : (parseInt(fields.buyer_id) === 72 ? 7 : 6)"><b>Total</b></td>
                                                                    <td>
                                                                        <input type="text"
                                                                            class="form-control text-right" style="
                                                                                width: 80px;
                                                                            " v-model="
                                                                                fields.total_po_qty
                                                                            " readonly />
                                                                    </td>

                                                                    <td>
                                                                        <input type="text"
                                                                            class="form-control text-right" style="
                                                                                width: 80px;
                                                                            " v-model="
                                                                                fields.total_export_qty
                                                                            " readonly />
                                                                    </td>
                                                                    <td></td>
                                                                    <td>
                                                                        <input type="text"
                                                                            class="form-control text-right" style="width:80px;"
                                                                            v-model="
                                                                                fields.total_invoice_qty
                                                                            " readonly />
                                                                    </td>
                                                                    <td class="text-center" v-if="fields.id && fields.is_hub">{{ parseFloat(fields.po_list.reduce((total,{invoice_qty,prev_transfer_qty}) => parseFloat(total)+(parseFloat(invoice_qty||0) - parseFloat(prev_transfer_qty||0) > 0 ? (parseFloat(invoice_qty||0) - parseFloat(prev_transfer_qty||0)) : 0),0)) }}</td>
                                                                    <td class="text-center" v-if="fields.id && fields.is_hub">
                                                                        {{ fields.po_list.reduce((total,{transfer_qty}) => parseFloat(total)+parseFloat(transfer_qty||0),0) }}
                                                                    </td>
                                                                    <td class="text-center" > {{ fields.po_list.reduce((total,{carton_qty}) => parseFloat(total)+parseFloat(carton_qty||0),0) }}</td>
                                                                    <td class="text-center" v-if="fields.id && fields.is_hub">{{ parseFloat(fields.po_list.reduce((total,{carton_qty,prev_transfer_ctn_qty}) => parseFloat(total)+(parseFloat(carton_qty||0) - parseFloat(prev_transfer_ctn_qty||0) > 0 ? (parseFloat(carton_qty||0) - parseFloat(prev_transfer_ctn_qty||0)) : 0),0))}}</td>
                                                                    <td class="text-center" v-if="fields.id && fields.is_hub">
                                                                        {{ fields.po_list.reduce((total,{transfer_ctn_qty}) => parseFloat(total)+parseFloat(transfer_ctn_qty||0),0) }}
                                                                    </td>
                                                                    <td>
                                                                        <input type="text"
                                                                            class="form-control wd100 text-right bg-primary text-white"
                                                                            v-model="fields.total_invoice_value" readonly />
                                                                    </td>
                                                                    <td v-if="fields.po_list.filter(po=>po.lsa_status === 'LSA').length > 0">
                                                                        <input type="text"
                                                                            class="form-control wd100 text-right"
                                                                            v-model="fields.total_actual_invoice_value" readonly />
                                                                    </td>
                                                                    <td></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">

                                <div class="row">
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-2"  v-if="transferPo.length > 0">
                                                <template v-for="(type,i) in move_types">
                                                    <input  type="radio" v-model="move_type" :id="`move_type_${i}`" :value="type.value" :key="i" :class="i === 1 ? 'ml-2' : ''"> {{ type.key }}
                                                </template>

                                            </div>
                                            <div class="col-md-4" v-if="transferPo.length > 0">
                                                <div class="form-group has-required has-float-label m-0">
                                                    <v-select v-model="invoice_type" :options="fields.is_hub === true ? invoice_types : invoice_types.filter(inv => [1,3].includes(inv.value))" label="key"
                                                            :reduce="(invoice) =>invoice.value" id="invoice_type"
                                                            placeholder="Search Invoice No. ... ..."
                                                            @open="adjustDropdownPosition"
                                                            :append-to-body="false" ref="select"
                                                            @update:search="adjustDropdownPosition"
                                                            @update:options="adjustDropdownPosition"
                                                            :dropdown-should-open-upwards="true">
                                                    </v-select>
                                                    <label for="invoice_type">Type</label>
                                                </div>
                                            </div>

                                            <div class="col-md-4" v-if="[3,4].includes(invoice_type)">
                                                <div class="form-group has-required has-float-label m-0">
                                                    <v-select v-model="transfer_invoice_id" :filterable="false" :options="export_invoices" label="invoice_no"
                                                            :reduce="(invoice) =>invoice.id" @search="onSearchInvoice" id="transfer_invoice"
                                                            placeholder="Search Invoice No. ... ..."
                                                            @open="adjustDropdownPosition"
                                                            :append-to-body="false" ref="select"
                                                            @update:search="adjustDropdownPosition"
                                                            @update:options="adjustDropdownPosition"
                                                            :dropdown-should-open-upwards="true">
                                                    </v-select>
                                                    <label for="transfer_invoice">Invoice No.</label>
                                                </div>
                                            </div>
                                            <div class="col-md-2 text-left">

                                                <button :disabled="invoiceBtnDisable" v-if="transferPo.length > 0" type="button" class="btn btn-success btn-sm text-white pull-left mr-2"
                                                    @click="moveOrTransferPo()">
                                                    <i v-if="invoiceBtnloader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-check-circle"></i> Confirm
                                                </button>
                                            </div>
                                        </div>
                                        <!-- <div class="transfer-hub-toggle mr-2" v-if="transferPo.length > 0">
                                            <input type="checkbox" v-model="transerHubToggle" class="mr-2"> Transfer to HUB Invoice
                                        </div>
                                        <button :disabled="invoiceBtnDisable" v-if="transferPo.length > 0" type="button" class="btn btn-primary hub-btn btn-sm text-white pull-left mr-2"
                                            @click="createNewHubInvoice()">
                                            <i v-if="hubInvoiceBtnloader" class="fa fa-spinner fa-spin"></i> <i v-else class="las la-file"></i> Generate New Hub Invoice
                                        </button>

                                        <div class="transfer-invoice-toggle mr-2" v-if="transferPo.length > 0">
                                            <input type="checkbox" v-model="transerInvoiceToggle" class="mr-2"> Transfer to Export Invoice
                                        </div>
                                        <button :disabled="invoiceBtnDisable" v-if="transferPo.length > 0" type="button" class="btn btn-success btn-sm text-white pull-left mr-2"
                                            @click="createNewInvoice()">
                                            <i v-if="invoiceBtnloader" class="fa fa-spinner fa-spin"></i> <i v-else class="las la-file"></i> Generate New Export Invoice
                                        </button>
                                        <div class="p-0" style="width:185px;" v-if="transerInvoiceToggle || transerHubToggle">
                                            <div class="form-group has-required has-float-label m-0">
                                                <v-select v-model="transfer_invoice_id" :filterable="false" :options="export_invoices" label="invoice_no"
                                                        :reduce="(invoice) =>invoice.id" @search="onSearchInvoice" id="transfer_invoice" style="width:185px;"
                                                        placeholder="Search Invoice No. ... ..."
                                                        @open="adjustDropdownPosition"
                                                        :append-to-body="false" ref="select"
                                                        @update:search="adjustDropdownPosition"
                                                        @update:options="adjustDropdownPosition"
                                                        :dropdown-should-open-upwards="true">
                                                </v-select>
                                                <label for="transfer_invoice">Invoice No.</label>
                                            </div>
                                        </div>
                                        <button :disabled="transferBtnDisable" v-if="transfer_invoice_id && transerHubToggle" type="button" class="btn btn-warning btn-sm text-white ml-2 pull-left"
                                            @click="transferHubData()">
                                            <i v-if="transferBtnloader" class="fa fa-spinner fa-spin"></i> <i v-else class="las la-exchange-alt"></i> Transfer
                                        </button>
                                        <button :disabled="transferBtnDisable" v-if="transfer_invoice_id && transerInvoiceToggle" type="button" class="btn btn-warning btn-sm text-white ml-2 pull-left"
                                            @click="transferInvoiceData()">
                                            <i v-if="transferBtnloader" class="fa fa-spinner fa-spin"></i> <i v-else class="las la-exchange-alt"></i> Transfer
                                        </button> -->
                                    </div>
                                    <div class="col-md-3 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                            @click="dialog = false">
                                            <i class="las la-times"></i> Close
                                        </button>
                                        <button type="button" :disabled="btnDisable" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                            @click="
                                                modalType === 'Add' ? save() : update()
                                            ">
                                            <i v-if="btnloader" class="fa fa-spinner fa-spin"></i> <i v-else class="las la-check"></i>
                                            {{
                                                modalType === "Add" ? "Save" : "Update"
                                            }}
                                        </button>
                                    </div>
                                </div>


                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- edit-modal -->



        <!-- Edit PO Table Row Data Modal -->
        <div id="splTrack-modal" v-if="editRowDataModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">
                            Edit PO No. {{ editRowData.po_no }} Information
                        </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px">
                            <div class="container">
                                <div class="row pt-3">
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="po_no" class="form-control"
                                                v-model="editRowData.po_no" autocomplete="off" readonly />
                                            <label for="po_no">PO No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="order_no" class="form-control"
                                                v-model="editRowData.order_no" autocomplete="off" readonly />
                                            <label for="order_no">Order No.</label>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="isd" class="form-control" v-model="editRowData.isd" autocomplete="off" />
                                            <label for="isd">ISD</label>
                                        </div>
                                    </div>  -->
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="cbm" class="form-control text-right"
                                                v-model="editRowData.cbm" autocomplete="off"  />
                                            <label for="cbm">CBM</label>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="cbm" class="form-control" v-model="editRowData.qty_dzn" autocomplete="off" />
                                            <label for="cbm">Qty Dozen</label>
                                        </div>
                                    </div>  -->
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="gross_weight"
                                                class="form-control text-right" v-model="
                                                    editRowData.gross_weight
                                                " autocomplete="off"  />
                                            <label for="gross_weight">Gross Weight</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="net_weight" class="form-control text-right"
                                                v-model="editRowData.net_weight" autocomplete="off"  />
                                            <label for="net_weight">Net Weight</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="n_n_weight" class="form-control text-right"
                                                v-model="editRowData.n_n_weight" autocomplete="off"  />
                                            <label for="n_n_weight">N N Weight</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="ffc_code" class="form-control"
                                                v-model="editRowData.ffc_code" autocomplete="off" />
                                            <label for="ffc_code">FFC Code</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="fob_date" class="form-control"
                                                v-model="editRowData.fob_date" autocomplete="off" readonly />
                                            <label for="fob_date">Fob Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3" style="position: relative">
                                        <div class="form-group has-float-label w-80px">
                                            <input type="text" id="upx"  class="form-control text-right" v-model="editRowData.upx"
                                                autocomplete="off" readonly />

                                            <label for="upx">UPX $</label>
                                        </div>
                                        <span class="float-span">{{
                                            editRowData.upx_uom
                                        }}</span>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3" style="position: relative">
                                        <div class="form-group has-float-label w-80px">
                                            <input type="text" id="order_qty" class="form-control text-right"
                                                v-model="editRowData.actual_qty" autocomplete="off"  :readonly="parseInt(editRowData.lock_status) === 0 && parseInt(fields.buyer_id) !== 51 ? false : true" />
                                            <label for="order_qty">Order Qty</label>
                                        </div>
                                        <span class="float-span">{{
                                            editRowData.order_uom
                                        }}</span>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="total_export_qty"
                                                class="form-control text-right" v-model="
                                                    editRowData.po_qty
                                                " autocomplete="off"  :readonly="parseInt(editRowData.lock_status) === 0 && parseInt(fields.buyer_id) !== 51 ? false : true" />
                                            <label for="total_export_qty">Export Qty</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label" :class="
                                                editRowData.qty_changed === true
                                                    ? 'tooltip-wrapper'
                                                    : ''
                                            ">
                                            <div class="toolTip">
                                                {{
                                                    editRowData.qty_changed ===
                                                    true
                                                        ? `Quantity changed from ${editRowData.old_inv_qty} to ${editRowData.invoice_qty}`
                                                        : ""
                                                }}
                                            </div>
                                            <input :style="
                                                    editRowData.qty_changed ===
                                                    true
                                                        ? 'background:#ff6f00;color:white;'
                                                        : ''
                                                " type="text" id="invoice_qty" @keyup="
                                                    calculateValue(
                                                        editRowData.index,
                                                        1
                                                    )
                                                " class="form-control text-right"  :disabled="ex_fty_dt_status" v-model="
                                                    editRowData.invoice_qty
                                                " autocomplete="off" :readonly="parseInt(editRowData.lock_status) === 0 && parseInt(fields.buyer_id) !== 51 ? false : true" />
                                            <label for="invoice_qty">Invoice Qty</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="carton_qty" class="form-control text-right"
                                                v-model="editRowData.carton_qty" autocomplete="off" />
                                            <label for="carton_qty">Cartons</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="value" class="form-control text-right"
                                                v-model="editRowData.value" autocomplete="off" readonly />
                                            <label for="value">Value $</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="gs_upx" class="form-control text-right"
                                                v-model="editRowData.gs_upx" @input="calculateGsValue(editRowData)" autocomplete="off" />
                                            <label for="gs_upx">GS UPX $</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="gs_value" class="form-control text-right"
                                                v-model="editRowData.gs_value" autocomplete="off" />
                                            <label for="gs_value">GS Value $</label>
                                        </div>
                                    </div>

                                    <!-- <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="editRowData.type" id="type" :options="type" placeholder="Select Type">

                                            </v-select>
                                            <label for="type" >Type</label>
                                        </div>
                                    </div>  -->
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="hidden" id="clr_id" class="form-control"
                                                v-model="editRowData.clr_id" autocomplete="off" readonly />
                                            <input type="text" id="clr_code" class="form-control"
                                                v-model="editRowData.clr_code" autocomplete="off" readonly />
                                            <label for="clr_code">Color Code</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="size" class="form-control"
                                                v-model="editRowData.size" autocomplete="off" />
                                            <label for="size">Size</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-4 pt-0 pb-3 pr-3">
                                        <div class="form-group has-float-label">
                                            <v-select v-model="editRowData.hs_code_id" multiple id="hs_code_id"
                                                :options="hs_codes" label="hs_code" :reduce="
                                                    (hs_code) => hs_code.id
                                                " placeholder="Type to search HS Code ...">
                                            </v-select>
                                            <label for="hs_code_id">{{ (['30','283'].includes(fields.country_id) && parseInt(fields.buyer_id) === 68) ? 'NCM Code' : 'HS Code' }}</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="fabric_code" class="form-control" v-model="
                                                    editRowData.fabric_code
                                                " autocomplete="off" />
                                            <label for="fabric_code">Fabric Code</label>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="mon" class="form-control" v-model="editRowData.mon" autocomplete="off" />
                                            <label for="mon">Mon</label>
                                        </div>
                                    </div>  -->
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="cat_no" class="form-control"
                                                v-model="editRowData.cat_no" autocomplete="off" />
                                            <label for="cat_no">Cat No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="ware_id" class="form-control"
                                                v-model="editRowData.ware_id" autocomplete="off" />
                                            <label for="ware_id">Ware ID</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-required has-float-label">
                                            <v-select v-model="editRowData.unit_id" :disabled="ex_fty_dt_status" id="unit_id" :options="units"
                                                label="hr_unit_short_name" :reduce="
                                                    (unit) => unit.hr_unit_id
                                                " placeholder="Select Unit">
                                            </v-select>
                                            <label for="unit_id">Production Unit</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="fob_date" class="form-control"
                                                v-model="editRowData.fabric_description" autocomplete="off"  />
                                            <label for="fob_date">Fabric Composition</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-6 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="fob_date" class="form-control"
                                                v-model="editRowData.garment_description" autocomplete="off"  />
                                            <label for="fob_date">Description Of Goods</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="lot_no" class="form-control"
                                                v-model="editRowData.lot_no" autocomplete="off" />
                                            <label for="lot_no">Lot No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="sl_no" class="form-control"
                                                v-model="editRowData.sl_no" autocomplete="off" />
                                            <label for="sl_no">SL No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="delivery_id" class="form-control"
                                                v-model="editRowData.delivery_id" autocomplete="off" />
                                            <label for="delivery_id">Delivery ID</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="material_group" class="form-control"
                                                v-model="editRowData.material_group" autocomplete="off" />
                                            <label for="material_group">Material Group</label>
                                        </div>
                                    </div>

                                    <div class="col-md-3 col-sm-4 pt-0 pb-3" v-if="parseInt(fields.country_id) === 99">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="material_group" class="form-control"
                                                v-model="editRowData.inr" autocomplete="off" />
                                            <label for="material_group">MRP-Rs/PCS</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 pt-0 pb-3" v-if="parseInt(fields.country_id) === 99">
                                        <div class="form-group has-float-label">
                                            <input type="text" id="material_group" class="form-control"
                                                :value="parseFloat((editRowData.inr ? editRowData.inr : 0) * (editRowData.invoice_qty ? editRowData.invoice_qty : 0)).toFixed(2)" autocomplete="off" />
                                            <label for="material_group">Total Value (Rs.)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px 30px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="editRowDataModal = false">
                                Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="updateRowData()">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- LC List Modal -->
        <div id="splTrack-modal" v-if="lcDataModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-lg" style="width:800px !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">ELC List</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px;height: 50vh;overflow: scroll;">
                            <div class="container p-o">
                                <table class="table table-bordered m-0 c-table">
                                    <thead>
                                        <tr>
                                            <th class="text-center sticky-head" width="25px">
                                                SL
                                            </th>
                                            <th class="text-center sticky-head">ELC No.</th>
                                            <th class="text-center sticky-head">Contract Issue Date</th>
                                            <th class="text-center sticky-head">Buyer</th>
                                            <th class="text-center sticky-head">Bank</th>
                                            <th class="text-center sticky-head"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!lc_list.length">
                                            <td colspan="6" class="text-center text-danger">
                                                No Records Found
                                            </td>
                                        </tr>
                                        <tr v-show="lc_list.length" v-for="(lc, i) in lc_list" :key="i">
                                            <td class="text-center">
                                                {{ i + 1 }}
                                            </td>
                                            <td class="text-left">
                                                {{ lc.elc_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ lc.elc_date }}
                                            </td>
                                            <td class="text-center">
                                                {{ lc.buyer_name }}
                                            </td>
                                            <td class="text-center">
                                                {{ lc.bank_name }}
                                            </td>
                                            <td class="text-center">
                                                <input type="radio" name="elc_no" v-model="checkedLC" :value="lc.elc_id"
                                                @click="getPOData(lc.elc_id)" :id="`elc_no_${lc.elc_id}`" />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="lcDataModal = false">
                                Close
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- PO List Modal -->
        <div id="splTrack-modal" v-if="poListDataModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" style="width: 1250px !important;margin:1.75rem auto !important;">
                <div class="modal-content">
                    <div class="modal-header row m-0">
                        <div class="col-md-12 px-0">
                            <h4 class="modal-title text-primary" style="border-bottom: 1px solid #eee;">
                                ELC {{ fields.elc_no }} PO List
                            </h4>
                        </div>

                        <div class="col-md-8 col-sm-8 p-0" >
                            <div class="form-group has-float-label">
                                <v-select v-model="checkedPO" multiple  :options="poList" label="po_no" :reduce="
                                        (po) => po.rand_code"  id="po_no" placeholder="Search PO No. ...">
                                </v-select>
                                <label for="po_no">PO No.</label>
                            </div>
                        </div>
                        <div class="icon-input col-md-4 p-0">
                            <input class="form-control float-right" style="width: 250px" type="text"
                                v-model="searchValue" placeholder="Search..." />
                            <i class="fa fa-search"></i>
                        </div>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="
                                padding: 0px;
                               height: 50vh;overflow: scroll;
                            ">
                            <div class="col-md-12">
                                <table class="table table-bordered table-sm m-0 c-table">
                                    <thead>
                                        <tr class="bg-primary">
                                            <th class="bg-primary text-center sticky-head" width="25px">
                                                SL
                                            </th>
                                            <th class="bg-primary text-center sticky-head">PO No.</th>
                                            <th class="bg-primary text-center sticky-head">Order No.</th>
                                            <th class="bg-primary text-center sticky-head">Style No.</th>
                                            <th class="bg-primary text-center sticky-head">Country</th>
                                            <th class="bg-primary text-center sticky-head">Color</th>
                                            <th class="bg-primary text-center sticky-head">Fob Date</th>
                                            <th class="bg-primary text-center sticky-head">UPX $</th>
                                            <th class="bg-primary text-center sticky-head"></th>
                                            <th class="bg-primary text-center sticky-head">Order Qty</th>
                                            <th class="bg-primary text-center sticky-head">Export Qty</th>
                                            <th class="bg-primary text-center sticky-head"></th>
                                            <!-- <th class="bg-primary text-center sticky-head">Total Export Qty</th> -->
                                            <th class="bg-primary text-center sticky-head">Check</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!po_list.length">
                                            <td colspan="10" class="text-center text-danger">
                                                No Records Found
                                            </td>
                                        </tr>
                                        <tr v-show="po_list.length" v-for="(po, i) in poList" :key="po.rand_code">
                                            <td class="text-center">
                                                {{ i + 1 }}
                                            </td>
                                            <td class="text-left">
                                                {{ po.po_no }}
                                            </td>
                                            <td class="text-left">
                                                {{ po.order_no }}
                                            </td>
                                            <td class="text-left">
                                                {{ po.stl_no }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.cnt_name }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.clr_name }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.fob_date }}
                                            </td>
                                            <td class="text-right">
                                                {{ po.upx }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.upx_uom }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.actual_qty }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.po_qty }}
                                            </td>
                                            <td class="text-center">
                                                {{ po.order_uom }}
                                            </td>
                                            <!-- <td class="text-right">
                                                {{ po.total_export_qty }}
                                            </td> -->
                                            <td class="text-center">
                                                <input type="checkbox" v-model="checkedPO" :value="po.rand_code"
                                                    name="po_no" :id="`po_no_${po.rand_code}`" />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="poListDataModal = false">
                                Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="confirmSelectedPo()">
                                Confirm
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- PO Size Group Modal -->
        <div id="splTrack-modal" v-if="poGroupSizeModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width: 900px !important">
                <div class="modal-content">
                    <div class="modal-header row m-0">
                        <div class="col-md-12 px-0">
                            <h4 class="modal-title text-primary">
                                PO No. {{ po_size_group.po_no }} Size Group
                            </h4>
                        </div>


                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="
                                padding: 0px;
                               height: 50vh;overflow: scroll;
                            ">
                            <div class="container">
                                <div class="row m-0 p-0" v-show="po_size_group.size_group.length" v-for="(size_group,i) in po_size_group.size_group" :key="i">
                                    <div class="col-md-4">
                                        <div class="form-group has-float-label">
                                            <input class="form-control float-right" style="width: 250px" type="text"
                                                v-model="size_group.group_name" :id="`group_name_${i}`" />
                                            <label :for="`group_name_${i}`">Group Name</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6" >
                                        <div class="form-group has-float-label">
                                            <v-select v-model="size_group.size" multiple  :options="po_size_group.size_list" label="size_name" :reduce="
                                                    (size) => size.size_id"  :id="`size_id_${i}`" placeholder="Search PO Size ...">
                                            </v-select>
                                            <label :for="`size_id_${i}`">Size</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label" v-if="parseInt(i) === 0">
                                            <button type="button" class="btn btn-success btn-sm" @click="addMoreSizeGroup(po_size_group)"><i class="fa fa-plus-circle"></i></button>
                                        </div>
                                        <div class="form-group has-float-label" v-if="parseInt(i) !== 0">
                                            <button type="button" class="btn btn-danger btn-sm" @click="removeSizeGroup(i,po_size_group)"><i class="fa fa-minus-circle"></i></button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="poGroupSizeModal = false">
                                Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="savePoSizeGroup()">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- PO Size Gender Group Modal -->
        <div id="splTrack-modal" v-if="poGenderSizeModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width: 1100px !important">
                <div class="modal-content">
                    <div class="modal-header row m-0 py-0 bg-primary">
                        <div class="col-md-12 px-0">
                            <h4 class="modal-title text-white">
                                PO No. {{ po_size_gender.po_no }} Gender and Size
                            </h4>
                        </div>


                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="
                                padding: 0px;
                               height: 50vh;overflow: scroll;
                            ">
                            <div class="container">
                                <table class="table table-sm table-bordered">
                                    <thead  class="text-center">
                                        <tr>
                                            <th>Gender</th>
                                            <th style="width:80px;">Carton Qty</th>
                                            <th style="width:80px;">CBM</th>
                                            <th style="width:100px;">Gross Weight</th>
                                            <th style="width:100px;">Net Weight</th>
                                            <th>Size</th>
                                            <th style="width:70px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="po_size_gender.packing_data.length">
                                            <tr v-for="(gender_size,i) in po_size_gender.packing_data" :key="i">
                                                <td>
                                                    <v-select v-model="gender_size.gender"  :options="attributes.po_gender_list" label="name" :reduce="
                                                            (gender) => gender.name"  :id="`gender_${i}`" placeholder="Search Gender ...">
                                                    </v-select>
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control text-right" style="margin: 0 auto;" v-model="gender_size.carton" :id="`carton_${i}`" />
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control text-right" style="margin: 0 auto;" v-model="gender_size.cbm" :id="`cbm_${i}`" />
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control text-right" style="margin: 0 auto;" v-model="gender_size.gross_weight" :id="`gross_weight_${i}`" />
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control text-right" style="margin: 0 auto;" v-model="gender_size.net_weight" :id="`net_weight_${i}`" />
                                                </td>
                                                <td>
                                                    <v-select v-model="gender_size.pr_po_packing" multiple  :options="po_size_list" label="size_name" :reduce="
                                                            (size) => size.size_id"  :id="`size_id_${i}`" placeholder="Search PO Size ...">
                                                    </v-select>
                                                </td>
                                                <td class="text-center">
                                                    <button v-if="parseInt(i) === 0" type="button" class="btn btn-success btn-sm" @click="addMoreGenderSize(po_size_gender)"><i class="fa fa-plus-circle"></i></button>
                                                    <button  v-else type="button" class="btn btn-danger btn-sm" @click="removeGenderSize(i,po_size_gender)"><i class="fa fa-minus-circle"></i></button>

                                                </td>
                                            </tr>
                                        </template>

                                    </tbody>
                                </table>
                                <table class="table table-sm table-bordered" style="width:auto;" v-if="po_size_list.length > 0">
                                    <thead>
                                        <tr class="text-center">
                                            <th>Size</th>
                                            <th v-for="(size,i) in po_size_list" :key="i">{{size.size_name}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="text-center">
                                            <th>Qty</th>
                                            <td v-for="(size,i) in po_size_list" :key="i">
                                                <input type="text" v-model="size.packing_qty" class="form-control text-center" />
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="poGenderSizeModal = false">
                                Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="savePoGenderSize()">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- PO Packing Modal -->
        <div id="splTrack-modal" v-if="poPackingModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width: 900px !important">
                <div class="modal-content">
                    <div class="modal-header row m-0">
                        <div class="col-md-12 px-0">
                            <h4 class="modal-title text-primary">
                                PO No. {{ packing_data.po_no }} Details
                            </h4>
                        </div>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px;height: 50vh;overflow: scroll;">
                            <div class="container">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <th class="bg-primary text-center">HEADING</th>
                                        <th class="bg-primary text-center">ITEM</th>
                                        <th class="bg-primary text-center">CTN</th>
                                        <th class="bg-primary text-center">PC</th>
                                        <th class="bg-primary text-center">NET WEIGHT</th>
                                        <th class="bg-primary text-center">GROSS WEIGHT</th>
                                        <th class="bg-primary text-center">CBM</th>
                                    </thead>
                                    <tbody>
                                        <template v-if="parseInt(packing_data.packing_length) > 0">
                                            <template v-for="(data,i) in packing_data.list">
                                                <tr v-for="(packing,k) in data.packing_list" :key="i+'_'+k">
                                                    <td :rowspan="data.rowspan" v-if="k === 0" class="text-center">{{data.headline}}</td>
                                                    <td>{{packing.description}}</td>
                                                    <td :rowspan="data.rowspan" v-if="k === 0" class="text-right">{{data.carton}} Ctns.</td>
                                                    <td  class="text-right">{{packing.total_qty}} Pcs</td>
                                                    <td  class="text-right">{{parseFloat(packing.net_weight).toFixed(2)}} Kgs.</td>
                                                    <td  class="text-right">{{parseFloat(packing.gross_weight).toFixed(2)}} Kgs.</td>
                                                    <td  class="text-right">{{parseFloat(packing.cbm).toFixed(2)}} CBM.</td>
                                                </tr>
                                            </template>
                                            <tr>
                                                <td><b>Total</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{packing_data.carton}} Ctns.</b></td>
                                                <td class="text-right"><b>{{packing_data.qty}} Pcs</b></td>
                                                <td class="text-right"><b>{{parseFloat(packing_data.net_weight).toFixed(2)}} Kgs.</b></td>
                                                <td class="text-right"><b>{{parseFloat(packing_data.gross_weight).toFixed(2)}} Kgs.</b></td>
                                                <td class="text-right"><b>{{parseFloat(packing_data.cbm).toFixed(2)}} CBM.</b></td>
                                            </tr>
                                        </template>
                                        <tr v-else>
                                            <td class="text-center text-danger">No Data Available</td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="poPackingModal = false">
                                Close
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- File Upload Modal -->
        <div id="splTrack-modal" v-if="uploadFileModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-md" style="width: 800px !important">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">
                            {{ upload_export_info.invoice_no }} File Upload
                        </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body px-2" style="padding-top: 20px">
                            <div class="col-md-12 col-sm-12 pt-0 pb-3 px-1">
                                <div class="form-group has-required has-float-label">
                                    <v-select v-model="upload_export_info.file_type" @input="type_wise_file_show()"
                                        id="file_type" :options="export_file_types" placeholder="Select File Type">
                                    </v-select>
                                    <label for="file_type">File Type</label>
                                    <small v-if="errors.file_type" class="text-danger">{{ errors.file_type[0] }}</small>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 pt-0 pb-3 px-1">
                                <div class="form-group has-required has-float-label">
                                    <input type="file" class="form-control" style="height: 45px !important"
                                        @change="fileChange" id="upload_file" />
                                    <label for="upload_file">{{
                                            upload_export_info.file_type
                                        }}
                                        File</label>
                                    <small class="text-danger">You can only upload
                                        <strong style="font-size: 10px">docx, doc, pdf, xlsx, csv, jpeg,
                                            jpg or png</strong>
                                        type file and size must &lt;= 5 MB.</small>
                                            <small v-if="errors.file_type"
                                                class="text-danger">{{ errors.file_type[0] }}</small>
                                </div>
                            </div>
                            <div v-if="fileShow" class="col-md-2 col-sm-2 pt-0 pb-3 px-1" style="padding-left: 5px">
                                <div style="position: relative">
                                    <span v-html="file.icon"></span>
                                    <i @click="
                                            export_upload_file_delete(file.id)
                                        " class="fa fa-times-circle remove-icon" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="uploadFileModal = false">
                                Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="uploadFile()">
                                Upload
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

         <!--Loding Advice File Upload Modal -->
         <div id="splTrack-modal" v-if="lodingAdviceUploadFileModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-md" style="width: 800px !important">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">
                           File Upload
                        </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body px-2" style="padding-top: 20px">
                            <div class="col-md-12 col-sm-12 pt-0 pb-3 px-1">
                                <div class="form-group has-required has-float-label">
                                    <input type="file" class="form-control" style="height: 45px !important;line-height: 26px;"
                                        @change="fileChange" id="upload_file" />
                                    <label for="upload_file">{{
                                            upload_export_info.file_type
                                        }}
                                        File</label>
                                    <small class="text-danger">Size must be &lt;= 5 MB.</small>
                                            <small v-if="errors.file_type"
                                                class="text-danger">{{ errors.file_type[0] }}</small>
                                </div>
                            </div>
                            <div v-if="fileShow" class="col-md-2 col-sm-2 pt-0 pb-3 px-1" style="padding-left: 5px">
                                <div style="position: relative">
                                    <span v-html="file.icon"></span>
                                    <i @click="
                                            export_upload_file_delete(file.id)
                                        " class="fa fa-times-circle remove-icon" aria-hidden="true"></i>
                                </div>
                            </div>
                        </div>
                        <div style="
                                border-top: 1px solid #d7dbda;
                                padding: 10px;
                                text-align: right;
                            ">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="lodingAdviceUploadFileModal = false">
                                Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="loadingAdviceUploadFile()">
                                Upload
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>



        <v-dialog v-model="showLockConfirm" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center">
                    <h6 class="delete_title">
                        Are you sure you want to lock invoice no.
                        {{ deleteItem.invoice_no }}?
                    </h6>
                </v-card-title>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <button text @click="showLockConfirm = false" class="btn btn-danger btn-sm text-white mr-5">
                        <i class="fa fa-times-circle"></i> Cancel
                    </button>
                    <button text @click="lockConfirm" class="btn btn-primary btn-sm text-white">
                        <i class="fa fa-check-circle"></i>Yes
                    </button>
                    <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>


        <ViewModal v-if="viewModal" :item="viewData"
        @hideModal="viewModal = false" @showAllReport="ovsReportShow" />

        <SanmarReportModal v-if="viewSanmarReportModal" :item="viewReportData"
        @hideModal="viewSanmarReportModal = false" />

        <ViewWeightReportModal v-if="viewWeightReportModal" :item="weightReportData" @hideModal="viewWeightReportModal = false" @showAllReport="ovsReportShow" />

        <azoFreeCertificate v-if="azoFreeCertificateModal"
        :item="azoFreeCertificateData"
            @hideModal="azoFreeCertificateModal = false" />

        <beneficiarysStatement v-if="beneficiarysStatementModal"
        :item="beneficiarysStatementData"
            @hideModal="beneficiarysStatementModal = false" />

            <beneficiarysCertificateOne v-if="beneficiarysCertificateOneModal"
        :item="beneficiarysCertificateOneData"
            @hideModal="beneficiarysCertificateOneModal = false" />

            <beneficiarysCertificateTwo v-if="beneficiarysCertificateTwoModal"
        :item="azoFreeCertificateData"
            @hideModal="beneficiarysCertificateTwoModal = false" />

            <beneficiarysCertificateThree v-if="beneficiarysCertificateThreeModal"
        :item="beneficiarysCertificateThreeData"
            @hideModal="beneficiarysCertificateThreeModal = false" />

            <producerCertificate v-if="producerCertificateModal"
        :item="producerCertificateData"
            @hideModal="producerCertificateModal = false" />
            <lodingAdvice v-if="lodingAdviceModal"
        :item="lodingAdviceData"
            @hideModal="lodingAdviceModal = false" />
            <antiMoldBagsStatement v-if="antiMoldBagsStatementModal"
        :item="antiMoldBagsStatementData"
            @hideModal="antiMoldBagsStatementModal = false" />

            <statementOfAcceptance v-if="statementOfAcceptanceModal"
        :item="statementOfAcceptanceData"
            @hideModal="statementOfAcceptanceModal = false" />

            <ovsAllReport v-if="ovsAllReportModal"
        :item="ovsAllReportData"
            @hideModal="ovsAllReportModal = false" />

            <JCPReportModal v-if="viewJCPReportModal" :item="viewJCPReportData" @hideModal="viewJCPReportModal = false" />


            <div id="splTrack-modal" v-if="invoiceModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
                class="modal fade show" style="
                    display: block;
                    padding-left: 0px;
                    background: rgba(0, 0, 0, 0.5);
                    overflow: scroll;
                " aria-modal="true">
                <div role="document" class="modal-dialog modal-lg">
                    <div class="modal-content text-center" style="width: 500px;margin: 150px auto;">
                        <h5 class="delete_title font-weight-bold" style="margin:10px auto">Your invoice no. is {{ invoice_no }}</h5>
                        <div style="border-top: 1px solid #d7dbda;padding: 5px 30px;text-align: center; ">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="invoiceModal = false">
                                    <i class="fa fa-times-circle"></i> Close
                                </button>
                            </div>
                    </div>
                </div>
            </div>

        </div>

    <!-- /.page-content -->
</template>

<script>
import ViewModal from "./ViewModal.vue";
import SanmarReportModal from "./SanmarReportModal.vue";
import ViewWeightReportModal from "./ViewWeightReportModal.vue";
import azoFreeCertificate from "./AZOFreeCertificate.vue";
import beneficiarysStatement from "./BeneficiarysStatement.vue";
import beneficiarysCertificateOne from "./BeneficiarysCertificateOne.vue";
import beneficiarysCertificateTwo from "./BeneficiarysCertificateTwo.vue";
import beneficiarysCertificateThree from "./BeneficiarysCertificateThree.vue";
import producerCertificate from "./ProducerCertificate.vue";
import lodingAdvice from "./LodingAdvice.vue";
import antiMoldBagsStatement from "./AntiMoldBagsStatement.vue";
import statementOfAcceptance from "./StatementOfAcceptance.vue";
import ovsAllReport from "./OvsAllReport.vue";
import JCPReportModal from "./JCPReportModal.vue";
import Create from "../../Bank/ApparelInvoice/Create.vue";
import moment from "moment-timezone";



export default {
    name: "ExportEntry",
    components: {
        ViewModal,SanmarReportModal,ViewWeightReportModal,azoFreeCertificate,beneficiarysStatement,beneficiarysCertificateOne,beneficiarysCertificateTwo,beneficiarysCertificateThree,producerCertificate,lodingAdvice,antiMoldBagsStatement,statementOfAcceptance,ovsAllReport,JCPReportModal

    },
    data() {
        return {
            loader: true,
            btnloader: false,
            btnDisable: false,
            po_remove_loader: false,
            filterLCNumberInput: "",
            modalType: "Add",
            modalTitle: "",
            dialog: false,
            invoiceModal:false,
            poGenderSizeModal:false,
            azoFreeCertificateModal: false,
            azoFreeCertificateData: {},
            beneficiarysStatementModal: false,
            beneficiarysStatementData: {},
            beneficiarysCertificateOneModal: false,
            beneficiarysCertificateOneData: {},
            beneficiarysCertificateTwoModal: false,
            beneficiarysCertificateTwoData: {},
            beneficiarysCertificateThreeModal: false,
            beneficiarysCertificateThreeData: {},
            producerCertificateModal: false,
            producerCertificateData: {},
            lodingAdviceModal: false,
            lodingAdviceData: {},
            antiMoldBagsStatementData : {},
            antiMoldBagsStatementModal : false,
            statementOfAcceptanceData : {},
            statementOfAcceptanceModal : false,
            ovsAllReportData: {},
            ovsAllReportModal: false,
            tableClass: false,
            viewModal: false,
            editModal: false,
            editRowDataModal: false,
            lcDataModal: false,
            poListDataModal: false,
            uploadFileModal: false,
            showLockConfirm: false,
            showUnlockPOConfirm: false,
            poGroupSizeModal: false,
            poPackingModal:false,
            viewWeightReportModal:false,
            lodingAdviceUploadFileModal:false,
            transferBtnDisable:false,
            invoiceBtnDisable:false,
            transferBtnloader:false,
            invoiceBtnloader:false,
            hubInvoiceBtnloader:false,
            hubInvoiceBtnDisable:false,
            transerInvoiceToggle:false,
            transerHubToggle:false,
            transfer_invoice_id:'',
            searchValue: "",
            fields: {},
            delivery_addresses:[],
            files: [],
            lc_list: [],
            banks: [],
            units: [],
            hs_codes: [],
            countries: [],
            ports: [],
            country_dccodes: [],
            shipping_documents: [],
            po_list: [],
            pos: [],
            po_id: "",
            checkedPO: [],
            parties: [],
            ship_mode: [],
            type: ["PQ", "FQ", "NQ"],
            incoterms: [],
            errors: {},
            tableData: [],
            search: "",
            po_size_gender:{},
            viewData: {},
            weightReportData: {},
            editData: [],
            editIndex: "",
            editRowData: {},
            checkedLC: "",
            invoice_no:"",
            upload_export_info: {
                export_master_id: "",
                invoice_no: "",
                file_type: "",
                old_file_delete: false,
            },
            upload_file: "",
            export_file_types: [
                "Export Invoice",
                "Bill Of Exchange",
                "Shipping Order",
                "Bill Of Lading"
            ],
            fileShow: false,
            file: {
                id: "",
                icon: "",
                path: "",
            },
            deleteItem: {
                id: "",
                invoice_no: "",
                index: "",
            },
            unlock_po_index:'',
            unlock_po_id:'',
            unlock_po_no:'',
            loading_ports:[],
            warehouse_addresses:[],
            po_size_group:{},
            po_index:"",
            packing_data:{},
            contacts:[],
            viewReportData:{},
            viewSanmarReportModal:false,
            viewJCPReportData:{},
            viewJCPReportModal:false,
            buyer_address:[],
            buyer_apparel_address:[],
            ex_fty:'',
            invoice_stage:'',
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/export/export-entry/invoice-list",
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
                        title: "Buyer",
                        type: "text",
                        key: "buyer",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Invoice No.",
                        type: "text",
                        key: "invoice_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "Invoice Date",
                        type: "text",
                        key: "invdate",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Exp No",
                        type: "text",
                        key: "exp_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },

                    {
                        title: "Exp Date",
                        type: "text",
                        key: "expdate",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "SC/LC No",
                        type: "text",
                        key: "elc_no",
                        isVisible: true,
                        orderable: false,
                        textAlign:'left'
                    },
                    {
                        title: "SC/LC Date",
                        type: "text",
                        key: "elcdate",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Country",
                        type: "text",
                        key: "country",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Lean Bank",
                        type: "text",
                        key: "lean_bank",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Buyer Bank",
                        type: "text",
                        key: "buyer_bank",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Quantity",
                        type: "text",
                        key: "total_invoice_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Value",
                        type: "text",
                        key: "total_invoice_value",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Stage",
                        type: "text",
                        key: "invoice_stage",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Actual Value",
                        type: "text",
                        key: "total_actual_invoice_value",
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
            po_size_list:[],
            po_loader:false,
            po_remove_index:'',
            update_btn_required:false,
            delayTimeout:null,
            sc_value:0,
            sc_export_value:0,
            sc_msg:'',
            sc_warning_msg:'',
            transferPo:[],
            export_invoices:[],
            invoice_types:[
                {value:1,key:'New Export Invoice'},
                {value:2,key:'New Hub Invoice'},
                {value:3,key:'Existing Export Invoice'},
                {value:4,key:'Existing Hub Invoice'},
            ],
            invoice_type:null,
            move_types:[
                {value:1,key:'Move'},
                {value:2,key:'Transfer'}
            ],
            move_type:1,
            ex_fty_dt_status:false
        };
    },
    props: ["attributes"],
    mounted() {
        this.getListData();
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
        "options.filter.lc_code": function () {
            this.getListData();
        },
        "options.filter.file_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
        // checkedLC: function(){
        //     this.sc_balance_check();
        // }
    },
    created() {
        // this.tableData = this.attributes.export;
        this.banks = this.attributes.banks;
        this.units = this.attributes.units;
        this.hs_codes = this.attributes.hs_codes;
        this.countries = this.attributes.countries;
        this.incoterms = this.attributes.incoterms;
        this.ship_mode = this.attributes.ship_mode;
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
        poList() {
            let resultArray = this.po_list;
            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.po_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.order_code
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.cnt_name
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.stl_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.clr_name
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.fob_date
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        },
        totalInvoiceValue()
        {
            return (parseFloat(this.fields.invoice_value||0) - (parseFloat(this.fields.pli_discount_amount||0) + parseFloat(this.fields.spl_discount_amount||0))).toFixed(2);
        },

    },

    methods: {
        calculateTransportCost(){
            this.fields.transport_value = (parseFloat(this.fields.transport_charge||0) * Object.values(this.fields.po_list).reduce((total,{invoice_qty}) => parseInt(total) + parseInt(invoice_qty||0),0)).toFixed(2);
            this.calculateTotalValue();
        },
        checkTransferableQty(po)
        {
            const total_qty = parseFloat(po.invoice_qty||0) - parseFloat(po.prev_transfer_qty||0);
            if(parseFloat(po.transfer_qty) > parseFloat(total_qty))
            {
                $.notify(`You can transfer only ${total_qty}`,'error');
                po.transfer_qty = total_qty;
            }
        },
        checkTransferableCtnQty(po)
        {
            const total_qty = parseFloat(po.carton_qty||0)-parseFloat(po.prev_transfer_ctn_qty||0);
            if(parseFloat(po.transfer_ctn_qty) > parseFloat(total_qty))
            {
                $.notify(`You can transfer only ${total_qty}`,'error');
                po.transfer_ctn_qty = total_qty;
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
        buyerAddress()
        {
            if(this.fields.buyer_id && this.fields.country_id)
            {
                axios
                .get(
                    `/commercial/export/export-entry/buyer-address/${this.fields.buyer_id}/${this.fields.country_id}`
                )
                .then((response) => {
                    this.buyer_address = response.data.length > 0 ? response.data.filter(item => item.type.toLowerCase() !== 'apparel') : [];
                    this.buyer_apparel_address = response.data.length > 0 ? response.data.filter(item => item.type.toLowerCase() === 'apparel') : [];
                    if(!this.fields.id && response.data.length === 1)
                    {
                        this.fields.buyer_address_id = response.data[0].id;
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
            }
        },
        viewAZOFreeCertificate(item) {
            this.azoFreeCertificateData = {};
            try {
                axios
                .get("/commercial/export/export-entry/show/" + item.id)
                    .then((response) => {
                        this.azoFreeCertificateData = response.data;
                        // console.log(this.azoFreeCertificateData);
                        this.azoFreeCertificateModal = true;

                     });
            } catch (e) {
                console.log(e);
            }
        },

        viewBeneficiarysStatement(item) {
            this.azoFreeCertificateData = {};
            try {
                axios
                 .get("/commercial/export/export-entry/beneficiarys-statement-data/" + item.id)
                //   .get("/commercial/export/export-entry/show/" + item.id)
                    .then((response) => {

                        this.beneficiarysStatementData = response.data;
                    //    console.log(this.beneficiarysStatementData);
                        this.beneficiarysStatementModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },

        viewBeneficiarysCertificateOne(item) {
            this.beneficiarysCertificateOneData = {};
            try {
                axios
                // .get("/commercial/export/export-entry/beneficiarys-certificate-one/" + item.id)
                .get("/commercial/export/export-entry/beneficiarys-statement-data/" + item.id)
                .then((response) => {
                        this.beneficiarysCertificateOneData = response.data;
                        this.beneficiarysCertificateOneModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },

        viewBeneficiarysCertificateTwo(item) {
            this.beneficiarysCertificateTwoData = {};
            try {
                axios
                .get("/commercial/export/export-entry/beneficiarys-statement-data/" + item.id)
                    .then((response) => {
                        this.beneficiarysCertificateTwoData = response.data;
                        this.beneficiarysCertificateTwoModal = true;

                     });
            } catch (e) {
                console.log(e);
            }
        },

        viewBeneficiarysCertificateThree(item) {
            this.beneficiarysCertificateTwoData = {};
            try {
                axios
                .get("/commercial/export/export-entry/beneficiarys-statement-data/" + item.id)
                    .then((response) => {
                        this.beneficiarysCertificateThreeData = response.data;
                        this.beneficiarysCertificateThreeModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },

        viewProducerCertificate(item) {
            this.producerCertificateData = {};
            try {
                axios
                .get("/commercial/export/export-entry/beneficiarys-statement-data/" + item.id)
                    .then((response) => {
                        this.producerCertificateData = response.data;
                        this.producerCertificateModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewLodingAdvice(item) {
            this.lodingAdviceData = {};
            try {
                axios
                .get("/commercial/export/export-entry/loding-advice/" + item.id)
                    .then((response) => {
                        this.lodingAdviceData = response.data;
                        this.lodingAdviceModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewAntiMoldBagsStatement(item) {
            this.antiMoldBagsStatementData = {};
            try {
                axios
                .get("/commercial/export/export-entry/show/" + item.id)
                    .then((response) => {
                        this.antiMoldBagsStatementData = response.data;
                        this.antiMoldBagsStatementModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },

        viewStatementOfAcceptance(item) {
            this.statementOfAcceptanceData = {};
            try {
                axios
                .get("/commercial/export/export-entry/beneficiarys-statement-data/" + item.id)
                    .then((response) => {
                        this.statementOfAcceptanceData = response.data;
                        this.statementOfAcceptanceModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },

        ovsAllReport(item) {
            this.ovsAllReportData = {};
            try {
                axios
                .get("/commercial/export/export-entry/loding-advice/" + item)
                    .then((response) => {
                        this.ovsAllReportData = response.data;
                        this.ovsAllReportModal = true;
                        this.viewWeightReportModal = false;
                    });
            } catch (e) {
                console.log(e);
            }
        },
        ovsReportShow(id)
        {
            this.ovsAllReport(id);
        },
        sc_balance_check()
        {
            this.sc_value = '';
            this.sc_export_value = '';
            this.sc_warning_msg = '';
            if(this.checkedLC)
            {
                axios
                .get(
                    `/commercial/export/export-entry/sc-balance-check/${this.checkedLC}/${this.fields.lc_type}`
                )
                .then((response) => {
                    this.sc_value = response.data.sc_value;
                    this.sc_export_value = response.data.sc_export_value;
                    this.sc_warning_msg = response.data.warning_msg;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
            }
        },
        addItem() {
            this.sc_value=0;
            this.sc_export_value=0;
            this.sc_msg='';
            this.sc_warning_msg='';
            this.btnloader = false;
            this.invoiceModal=false;
            this.ex_fty = '';
            this.files = [];
            this.lc_list = [];
            this.ports = [];
            this.po_list = [];
            this.ports = [];
            this.pos = [];
            this.country_dccodes = [];
            this.shipping_documents = [];
            this.checkedPO = [];
            this.parties = [];
            this.contacts = [];
            this.buyer_address=[];
            this.checkedLC = "";
            this.checkedParty = "";
            this.po_size_group={};
            this.po_index="";
            this.po_id = "";
            this.transferPo = [];
            this.export_invoices = [];
            this.transerInvoiceToggle=false;
            this.transerHubToggle=false;
            this.transfer_invoice_id='';
            this.fields = {
                id: "",
                code: moment().format('YYYYMMDDHHmmss'),
                lc_type:1,
                file_id: "",
                file_no: "",
                invoice_no: "",
                invoice_date: "",
                exp_no: "",
                exp_date: "",
                ship_mode_id: "",
                port_of_loading: "",
                inco_term_id: "",
                buyer_id: "",
                buyer: "",
                bank: "",
                buyer_bank: "",
                country_id: "",
                mr_port_id: "",
                country_dccode_id:"",
                cm_shipping_documents_id:"",
                elc_id: "",
                elc_no: "",
                elc_date: "",
                lc_open_bank_id: "",
                item: "",
                fabric_description: "",
                garment_description: "",
                notify_party_id: "",
                notify_party_contact_id: [],
                delivery_address_id: "",
                warehouse_address_id: "",
                buyer_apparel_address_id:"",
                inspection_charge:0,
                pli_discount:0,
                spl_discount:0,
                total_po_qty: 0,
                total_export_qty: 0,
                total_invoice_qty: 0,
                total_invoice_value: 0,
                total_actual_invoice_value: 0,
                invoice_value: 0,
                actual_invoice_value: 0,
                discount_remarks: '',
                total_discount_amount: 0,
                prc_remarks: '',
                total_prc_amount: 0,
                pli_discount_amount: 0,
                spl_discount_amount: 0,
                transport_charge: 0,
                transport_value: 0,
                size_group_status:0,
                po_list: [],
                io_no:"",
                buyer_address_id:"",
                master_lc:"",
                master_lc_dt:"",
                is_hub:false
            };
            this.dialog = true;
            this.modalType = "Add";
            this.modalTitle = `Export Entry Form`;
            this.errors = {};
            this.editIndex = "";
            this.loader = false;
        },

        reset_form()
        {
            // this.lc_list = [];
            this.ex_fty = '';
            this.ports = [];
            this.po_list = [];
            this.ports = [];
            this.country_dccodes = [];
            this.shipping_documents = [];
            this.po_size_group={};
            this.po_index="";
            this.checkedPO = [];
            this.parties = [];
            this.contacts = [];
            this.buyer_address = [];
            // this.checkedLC = "";
            this.checkedParty = "";
            this.fields.po_list = [];
            this.fields.invoice_no = "";
            this.fields.invoice_date = "";
            // this.fields.file_id = "";
            this.fields.file_no = "";
            this.fields.exp_no = "";
            this.fields.exp_date = "";
            this.fields.ship_mode_id = "";
            this.fields.port_of_loading = "";
            this.fields.inco_term_id = "";
            this.fields.buyer_id = "";
            this.fields.buyer = "";
            this.fields.bank = "";
            this.fields.buyer_bank = "";
            this.fields.country_id = "";
            this.fields.mr_port_id = "";
            this.fields.elc_id = "";
            this.fields.contract_pi_id = "";
            this.fields.elc_no = "";
            this.fields.elc_date = "";
            this.fields.lc_open_bank_id = "";
            this.fields.item = "";
            this.fields.fabric_description = "";
            this.fields.garment_description = "";
            this.fields.country_dccode_id = "";
            this.fields.cm_shipping_documents_id = "";
            this.fields.notify_party_id = "";
            this.fields.notify_party_contact_id = [];
            this.fields.notify_party_name = "";
            this.fields.discount_remarks = "";
            this.fields.notify_party_address = "";
            this.fields.delivery_address_id = "";
            this.fields.warehouse_address_id = "";
            this.fields.total_po_qty = 0;
            this.fields.total_export_qty = 0;
            this.fields.total_invoice_qty = 0;
            this.fields.total_invoice_value = 0;
            this.fields.total_actual_invoice_value = 0;
            this.fields.invoice_value = 0;
            this.fields.actual_invoice_value = 0;
            this.fields.total_discount_amount= 0;
            this.fields.pli_discount_amount= 0;
            this.fields.spl_discount_amount= 0;
            this.fields.inspection_charge=0;
            this.fields.spl_discount=0;
            this.fields.spl_discount=0;
            this.fields.size_group_status = 0;
            this.fields.io_no = "";
            this.fields.buyer_address_id = "";
            this.fields.master_lc = "";
            this.fields.master_lc_dt = "";
            this.fields.prc_remarks = "";
            this.fields.buyer_apparel_address_id = "";
            this.fields.total_prc_amount = 0;
            this.fields.is_hub = false;
        },
        invoice_info(contract_id)
        {
            this.lcDataModal = false;
            this.reset_form();
            axios
                .get(
                    `/commercial/export/export-entry/invoice_info/${this.fields.lc_type}/${contract_id}`
                )
                .then((response) => {
                    let data = response.data;
                    if(this.po_id)
                    {
                        this.files = [
                            {
                                id: data.file_id,
                                file_no: data.file_no,
                            },
                        ];
                        this.lc_list = [{
                            elc_id: this.checkedLC,
                            elc_no:data.elc_no,
                            elc_date:data.elc_date,
                            buyer_name:data.buyer_name,
                            bank_name:data.bank_name,
                            buyer_bank:data.buyer_bank_name
                        }];
                        this.fields.file_id = data.file_id;
                        this.fields.file_no = data.file_no;
                    }


                    this.fields.invoice_no = data.invoice_no;
                    this.fields.invoice_date = data.invoice_date;
                    this.fields.exp_date = data.exp_date;
                    this.fields.buyer_id = data.buyer_id;
                    this.fields.buyer = data.buyer_name;
                    this.fields.bank = data.bank_name;
                    this.fields.buyer_bank = data.buyer_bank_name;
                    this.fields.elc_id = data.elc_id;
                    this.fields.contract_pi_id = data.contract_pi_id;
                    this.fields.elc_no = data.elc_no;
                    this.fields.elc_date = data.elc_date;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        getPoList()
        {
            this.searchValue = "";
            axios
                .get(
                    `/commercial/export/export-entry/po_information/${this.fields.lc_type}/${this.checkedLC}`
                )
                .then((response) => {

                    if(Object.values(response.data.po_list).length > 0)
                    {
                        this.po_list = Object.values(response.data.po_list);

                        if(this.po_id)
                        {
                            this.poListDataModal = false;
                            let po_data = this.po_list.filter((po) => {
                                return parseInt(po.po_id) == parseInt(this.po_id);
                            })[0];
                            this.checkedPO.push(po_data.rand_code);
                            this.confirmSelectedPo();
                        }
                    }else{
                        $.notify('No PO Data Found','error');
                    }

                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },
        onPOSearch(search, loading) {
            // Clear the previous timeout to avoid rapid firing
            clearTimeout(this.delayTimeout);

            // Set a new timeout to delay the search
            this.delayTimeout = setTimeout(() => {
                if (search.length) {
                    loading(true);
                    axios
                        .get(`/commercial/export/export-entry/po_list/${this.fields.lc_type}/${search}`)
                        .then((response) => {
                            this.pos = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }
            }, 500); // Adjust the delay time (in milliseconds) as needed

        },
        getPOData(elc_id = '') {

            if(this.po_id)
            {
                let po_data = this.pos.filter((po) => {
                        return parseInt(po.po_id) == parseInt(this.po_id);
                    })[0];
                this.checkedLC = po_data.contract_id;
                this.sc_balance_check();
                this.invoice_info(po_data.contract_id);
                this.getPoList();

            }else{
                this.checkedLC = elc_id ? elc_id : '';
                this.sc_balance_check();
                this.invoice_info(this.checkedLC);
                this.getPoList();
            }

        },
        onSearch(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/export/export-entry/file_list/${search}`)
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
            }
        },
        onSearchInvoice(search, loading) {
            if (search.length >= 3) {
                loading(true);
                axios
                    .get(`/commercial/export/export-entry/invoice_list/${this.fields.file_id}/${this.invoice_type == 4 ? 1 : 2}/${search}`)
                    .then((response) => {
                        this.export_invoices = response.data;
                        setTimeout(() => {
                            this.adjustDropdownPosition();
                        }, 100);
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

        getFileData() {
            this.reset_form();
            this.lc_list = [];
            this.checkedLC = "";
            axios
                .get(
                    `/commercial/export/export-entry/file_information/${this.fields.lc_type}/${this.fields.file_id}`
                )
                .then((response) => {
                    if (Object.values(response.data).length) {
                        this.lc_list = Object.values(response.data);
                        this.lcDataModal = true;
                    } else {
                        $.notify("No ELC Data Found", "error");
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },

        save() {
            if(this.btnDisable) return;
            let count = 0;
            if(parseInt(this.fields.buyer_id) !== 51)
            {
                if (this.fields.po_list.length > 0) {
                    Object.values(this.fields.po_list).forEach((item) => {
                        if(!item.unit_id)
                        {
                            count++;
                        }
                    });
                }
            }
            if(parseInt(count) === 0)
            {
                this.btnDisable = this.btnloader = true;
                axios
                .post("/commercial/export/export-entry/store", this.fields)
                .then((res) => {
                    this.btnDisable = this.btnloader = false;
                    $.notify(res.data.message, res.data.type);
                    if (res.data.type === 'success') {
                        this.invoice_no = res.data.invoice_no;
                        this.options.request.search = res.data.invoice_no;
                        this.dialog = false;
                        this.invoiceModal = true;
                        this.getListData();
                        //this.viewItem(res.data.invoice_id);
                    } else {
                        this.errors = res.data.errors;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }else{
                $.notify('Please update red marked row of po production unit','error');
            }

        },
        editItem(data, k) {

        
            this.transferPo = [];
            this.export_invoices = [];
            this.transerInvoiceToggle=false;
            this.transerHubToggle=false;
            this.transfer_invoice_id='';
            this.sc_value=0;
            this.sc_export_value=0;
            this.sc_msg='';
            this.sc_warning_msg='';
            this.btnloader = false;
            this.invoiceModal=false;
            this.ex_fty = '';
            this.invoice_stage = '';
            this.loader = true;
            this.po_id = "";
            this.pos = [];
            this.lc_list = [];
            this.ports = [];
            this.po_list = [];
            this.ports = [];
            this.delivery_addresses = [];
            this.buyer_address = [];
            this.country_dccodes = [];
            this.shipping_documents = [];
            this.checkedPO = [];
            this.parties = [];
            this.contacts = [];
            this.ex_fty_dt_status = parseInt(data.ex_fty_dt_status) === 1 ? true  : false;
            this.checkedLC = parseInt(data.lc_type) === 2 ? data.elc_id :  data.cm_sales_contract_id;
            this.fields = {
                id: data.id,
                lc_type: parseInt(data.lc_type),
                file_id: data.file_id,
                file_no: data.file_no,
                invoice_no: data.invoice_no,
                invoice_date: data.invoice_date,
                exp_no: data.exp_no,
                exp_date: data.exp_date,
                ship_mode_id: data.ship_mode_id,
                port_of_loading: "",
                inco_term_id: data.inco_term_id,
                buyer_id: parseInt(data.b_id),
                buyer: data.b_name,
                bank: data.bank_name,
                buyer_bank: data.buyer_bank_name,
                country_id: data.country_id,
                elc_id: data.cm_sales_contract_id || data.elc_id,
                elc_no: data.elc_no,
                elc_date: data.elc_date,
                contract_pi_id: data.contract_pi_id,
                item: data.item,
                fabric_description: "",
                garment_description: "",
                notify_party_id: data.notify_party_id,
                notify_party_contact_id: [],
                mr_port_id: data.mr_port_id,
                country_dccode_id: data.country_dccode_id,
                cm_shipping_documents_id: data.cm_shipping_documents_id,
                warehouse_address_id: data.warehouse_address_id,
                delivery_address_id: data.delivery_address_id,
                total_po_qty: data.total_po_qty,
                total_export_qty: data.total_export_qty,
                total_invoice_qty: data.total_invoice_qty,
                discount_remarks: data.discount_remarks,
                total_invoice_value: parseFloat(data.total_invoice_value).toFixed(2),
                invoice_value: parseFloat(data.invoice_value).toFixed(2),
                total_actual_invoice_value: parseFloat(data.total_actual_invoice_value).toFixed(2),
                actual_invoice_value: parseFloat(data.actual_invoice_value).toFixed(2),
                total_discount_amount: parseFloat(data.total_discount_amount).toFixed(2),
                pli_discount_amount: parseFloat(data.pli_discount_amount).toFixed(2),
                spl_discount_amount: parseFloat(data.spl_discount_amount).toFixed(2),
                inspection_charge:data.inspection_charge,
                pli_discount:data.pli_discount,
                spl_discount:data.spl_discount,
                size_group_status:data.size_group_status,
                po_list: [],
                io_no:data.io_no,
                buyer_address_id:data.buyer_address_id,
                buyer_apparel_address_id:data.buyer_apparel_address_id,
                master_lc:data.master_lc,
                master_lc_dt:data.master_lc_dt,
                transport_charge:data.transport_charge,
                transport_value:data.transport_value,
                is_hub:parseInt(data.is_hub) === 1 ? true : false
            };
            console.log(data.total_discount_amount,parseFloat(data.total_discount_amount).toFixed(2),this.fields);
            
            this.ex_fty = data.ex_factory_date;
            this.invoice_stage = data.invoice_stage;
            this.setLoadingPorts();
            this.sc_balance_check();
            this.fields.port_of_loading = data.port_of_loading;
            axios
                .get(
                    `/commercial/export/export-entry/notify-party-list/${this.fields.country_id}/${this.fields.buyer_id}`
                )
                .then((response) => {
                    if (response.data.status === true) {
                        this.parties = response.data.value;
                        this.getNotifyPartyContacts();
                    }
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
            if (
                this.countries.filter(
                    (cnt) =>
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                )[0].ports.length > 0
            ) {
                this.ports = this.countries.filter((cnt) => {
                    return (
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                    );
                })[0].ports;
            }
            if (this.ports.filter(
                    (port) =>
                        parseInt(port.id) ==
                        parseInt(this.fields.mr_port_id)
                )[0].delivery_addresses.length > 0
            ) {
                this.delivery_addresses = this.ports.filter(
                    (port) =>
                        parseInt(port.id) ==
                        parseInt(this.fields.mr_port_id)
                )[0].delivery_addresses;
            }
            if (
                this.countries.filter(
                    (cnt) =>
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                )[0].country_dccodes.length > 0
            ) {
                this.country_dccodes =  this.countries.filter((cnt) => {
                    return (
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                    );
                })[0].country_dccodes;
            }
            if (
                this.countries.filter(
                    (cnt) =>
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                )[0].shipping_documents.length > 0
            ) {
                this.shipping_documents =  this.countries.filter((cnt) => {
                    return (
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                    );
                })[0].shipping_documents;
            }
            if (
                this.countries.filter(
                    (cnt) =>
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                )[0].warehouse_addresses.length > 0
            ) {
                this.warehouse_addresses =  this.countries.filter((cnt) => {
                    return (
                        parseInt(cnt.cnt_id) == parseInt(this.fields.country_id)
                    );
                })[0].warehouse_addresses;
            }


            this.fields.item = data.item;
            this.fields.fabric_description = data.fabric_description;
            this.fields.garment_description = data.garment_description;
            this.dialog = true;
            this.modalType = "Edit";
            this.modalTitle = `Edit Invoice No. ${data.invoice_no} Data`;
            this.errors = {};
            this.editIndex = k;
            this.buyerAddress();
            axios.get("/commercial/export/export-entry/edit/" + data.id)
                    .then((response) => {
                        this.checkedPO = response.data.checked_po_list;
                        this.fields.notify_party_contact_id = response.data.notify_party_contacts;
                        this.po_list = response.data.po_list;
                        this.confirmSelectedPo();
                        setTimeout(() => {
                            this.loader = false;
                        }, 500);
                    });

            setTimeout(() => {
                axios
                .get(
                    `/commercial/export/export-entry/po_information/${parseInt(this.fields.lc_type)}/${parseInt(this.checkedLC)}?export_id=${data.id}`
                )
                .then((response) => {

                    if(Object.values(response.data.po_list).length > 0)
                    {
                        Object.values(response.data.po_list).forEach((item) => {
                            this.po_list.push(item);
                        });
                    }else{
                        console.log('No more po data');
                    }

                })
                .catch((error) => {
                    console.log(error);
                });
            }, 500);
        },
        update() {
            let count = 0;
            if(parseInt(this.fields.buyer_id) !== 51)
            {
                if (this.fields.po_list.length > 0) {
                    Object.values(this.fields.po_list).forEach((item) => {
                        if(!item.unit_id)
                        {
                            count++;
                        }
                    });
                }
            }

            if(parseInt(count) === 0)
            {
                this.btnloader = true;
                axios
                    .put(
                        "/commercial/export/export-entry/update/" + this.fields.id,
                        this.fields
                    )
                    .then((res) => {
                        this.btnloader = false;
                        $.notify(res.data.message,res.data.type);
                        if (res.data.type === 'success') {
                            this.getListData();
                            // var k = this.editIndex;
                            // this.filteredData[k].invoice_date = res.data.value.invoice_date;
                            // this.filteredData[k].exp_no = res.data.value.exp_no;
                            // this.filteredData[k].exp_date = res.data.value.exp_date;
                            // this.filteredData[k].elc_no = res.data.value.elc_no;
                            // this.filteredData[k].elc_date = res.data.value.elc_date;
                            // this.filteredData[k].ship_mode_id = res.data.value.ship_mode_id;
                            // this.filteredData[k].port_of_loading = res.data.value.port_of_loading;
                            // this.filteredData[k].inco_term_id = res.data.value.inco_term_id;
                            // this.filteredData[k].country_id = res.data.value.country_id;
                            // this.filteredData[k].item = res.data.value.item;
                            // this.filteredData[k].fabric_description = res.data.value.fabric_description;
                            // this.filteredData[k].garment_description = res.data.value.garment_description;
                            // this.filteredData[k].mr_port_id = res.data.value.mr_port_id;
                            // this.filteredData[k].total_po_qty = res.data.value.total_po_qty;
                            // this.filteredData[k].total_export_qty = res.data.value.total_export_qty;
                            // this.filteredData[k].total_invoice_qty = res.data.value.total_invoice_qty;
                            // this.filteredData[k].total_invoice_value = res.data.value.total_invoice_value;
                            // this.filteredData[k].port_of_loading = res.data.value.port_of_loading;
                            // this.filteredData[k].warehouse_address_id = res.data.value.warehouse_address_id;
                            // this.filteredData[k].size_group_status = res.data.value.size_group_status;
                            // this.filteredData[k].country_dccode_id = res.data.value.country_dccode_id;
                            // this.filteredData[k].cm_shipping_documents_id = res.data.value.cm_shipping_documents_id;
                            // this.filteredData[k].io_no = res.data.value.io_no;
                            // this.filteredData[k].notify_party_id = res.data.value.notify_party_id;
                            // this.filteredData[k].delivery_address_id = res.data.value.delivery_address_id;
                            // this.filteredData[k].invoice_value = res.data.value.invoice_value;
                            // this.filteredData[k].total_discount_amount = res.data.value.total_discount_amount;
                            // this.filteredData[k].pli_discount_amount = res.data.value.pli_discount_amount;
                            // this.filteredData[k].spl_discount_amount = res.data.value.spl_discount_amount;
                            // this.filteredData[k].inspection_charge = res.data.value.inspection_charge;
                            // this.filteredData[k].pli_discount = res.data.value.pli_discount;
                            // this.filteredData[k].spl_discount = res.data.value.spl_discount;
                            // // this.filteredData[k].size_group_status = res.data.value.size_group_status;
                            this.dialog = false;
                            this.editIndex = "";
                        } else {
                            this.errors = res.data.errors;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }else{
                $.notify('Please update red marked row of po production unit','error');
            }

        },

        viewItem(id) {
            this.viewData = {};
            try {
                axios
                    .get("/commercial/export/export-entry/show/" + id)
                    .then((response) => {
                        var file_id = response.data.file_id;
                        //if(file_id){
                            this.viewData = response.data;
                            this.viewModal = true;
                        //} else {
                            //alert('Under construction');
                        //}
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewWeightListReport(data) {
            this.weightReportData = {};
            try {
                axios
                    .get("/commercial/export/export-entry/weight-list-report/" + data.id)
                    .then((response) => {
                        this.weightReportData = response.data;
                        this.viewWeightReportModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewSanmarReport(data)
        {
            this.viewReportData = {};
            try {
                axios
                    .get("/commercial/export/export-entry/show/" + data.id)
                    .then((response) => {
                        this.viewReportData = response.data;
                        this.viewSanmarReportModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        },
        copyRow(po)
        {
            const clone_po = JSON.parse(JSON.stringify(po));
            console.log(po.rand_code);
            const rand_code = po.rand_code+this.fields.po_list.length;
            clone_po.rand_code = rand_code;
            clone_po.id = '';
            this.fields.po_list.push(clone_po);
            this.po_list.push(clone_po);
            this.checkedPO.push(clone_po.rand_code);
            console.log(rand_code);
        },
        editRow(po, index) {
            this.editRowData = {};
            this.editRowData = po;
            this.editRowData.index = index;
            this.editRowDataModal = true;
        },

        updateRowData() {
            if(this.editRowData.unit_id)
            {
                const index = this.editRowData.index;
                this.fields.po_list[index].isd = this.editRowData.isd;
                this.fields.po_list[index].cbm = this.editRowData.cbm;
                this.fields.po_list[index].qty_dzn = this.editRowData.qty_dzn;
                this.fields.po_list[index].gross_weight =this.editRowData.gross_weight;
                this.fields.po_list[index].net_weight = this.editRowData.net_weight;
                this.fields.po_list[index].n_n_weight = this.editRowData.n_n_weight;
                this.fields.po_list[index].ffc_code = this.editRowData.ffc_code;
                this.fields.po_list[index].fob_date = this.editRowData.fob_date;
                this.fields.po_list[index].po_qty = this.editRowData.po_qty;
                this.fields.po_list[index].total_export_qty = this.editRowData.total_export_qty;
                this.fields.po_list[index].invoice_qty =this.editRowData.invoice_qty;
                this.fields.po_list[index].carton_qty = this.editRowData.carton_qty;
                this.fields.po_list[index].value = this.editRowData.value;
                this.fields.po_list[index].discount_amount = this.editRowData.discount_amount;
                this.fields.po_list[index].gs_upx = this.editRowData.gs_upx;
                this.fields.po_list[index].gs_value = this.editRowData.gs_value;
                this.fields.po_list[index].type = this.editRowData.type;
                this.fields.po_list[index].clr_code = this.editRowData.clr_code;
                this.fields.po_list[index].size = this.editRowData.size;
                this.fields.po_list[index].hs_code_id = this.editRowData.hs_code_id;
                this.fields.po_list[index].fabric_code =this.editRowData.fabric_code;
                this.fields.po_list[index].mon = this.editRowData.mon;
                this.fields.po_list[index].cat_no = this.editRowData.cat_no;
                this.fields.po_list[index].ware_id = this.editRowData.ware_id;
                this.fields.po_list[index].unit_id = this.editRowData.unit_id;
                this.fields.po_list[index].fabric_description = this.editRowData.fabric_description;
                this.fields.po_list[index].garment_description = this.editRowData.garment_description;
                this.fields.po_list[index].lot_no = this.editRowData.lot_no;
                this.fields.po_list[index].sl_no = this.editRowData.sl_no;
                this.fields.po_list[index].delivery_id = this.editRowData.delivery_id;
                this.fields.po_list[index].material_group = this.editRowData.material_group;
                this.calculateTotalValue();
                this.editRowDataModal = false;
            }else{
                $.notify('Please select production unit!','error');
            }
        },

        async moveOrTransferPo()
        {
            if(this.invoiceBtnDisable)
            {
                return;
            }

            if(confirm("Are you sure?"))
            {

                const hasError = this.move_type === 1 ? false : this.transferPo.some(po => {
                    if (parseFloat(po.transfer_qty) <= 0) {
                        $.notify(`${po.po_no} transfer quantity is required`, 'error');
                        return true; // Stops further iterations
                    }
                    return false; // Continue checking
                });
                if (!hasError)
                {
                    let newInvoiceData = JSON.parse(JSON.stringify(this.fields));
                    newInvoiceData.po_list = this.transferPo;
                    newInvoiceData.total_po_qty = Object.values(this.transferPo).reduce((total,{po_qty}) => parseFloat(total)+parseFloat(po_qty||0),0);
                    newInvoiceData.total_export_qty = Object.values(this.transferPo).reduce((total,{total_export_qty}) => parseFloat(total)+parseFloat(total_export_qty||0),0);
                    newInvoiceData.total_invoice_qty = Object.values(this.transferPo).reduce((total,{invoice_qty}) => parseFloat(total)+parseFloat(invoice_qty||0),0);
                    newInvoiceData.total_invoice_value = Object.values(this.transferPo).reduce((total,{value}) => parseFloat(total)+parseFloat(value||0),0);
                    newInvoiceData.invoice_value = newInvoiceData.total_invoice_value;
                    newInvoiceData.total_discount_amount = 0;
                    newInvoiceData.pli_discount_amount = 0;
                    newInvoiceData.spl_discount_amount = 0;
                    newInvoiceData.inspection_charge = 0;
                    newInvoiceData.pli_discount = 0;
                    newInvoiceData.spl_discount = 0;
                    newInvoiceData.transport_charge = 0;
                    newInvoiceData.transport_value = 0;
                    newInvoiceData.hub_new_invoice = this.invoice_type === 1 ? 'yes' : 'no';
                    newInvoiceData.exp_no = '';
                    newInvoiceData.exp_date = '';
                    newInvoiceData.invoice_date = moment().format('YYYY-MM-DD');
                    newInvoiceData.transfer_invoice_id = this.transfer_invoice_id;
                    newInvoiceData.move_type = this.move_type;
                    newInvoiceData.invoice_type = this.invoice_type;
                    this.invoiceBtnDisable = this.invoiceBtnloader = true;
                    await axios
                        .post(
                            `/commercial/export/export-entry/move-or-transfer-po`,newInvoiceData
                        )
                        .then((response) => {
                            this.invoiceBtnDisable = this.invoiceBtnloader = false;
                            $.notify(response.data.message,response.data.status);
                            if(response.data.status === 'success')
                            {
                                if(this.move_type === 1)
                                {
                                    this.fields.po_list = this.fields.po_list.filter(po => {
                                        return !this.transferPo.some(tpo => tpo.rand_code === po.rand_code);
                                    });
                                    this.calculateTotalValue();
                                }else{
                                    this.fields.po_list.forEach(po => {
                                        if(this.transferPo.some(tpo => tpo.rand_code === po.rand_code))
                                        {
                                            po.prev_transfer_qty = parseFloat(po.prev_transfer_qty) + parseFloat(po.transfer_qty||0);
                                            po.prev_transfer_ctn_qty = parseFloat(po.prev_transfer_ctn_qty) + parseFloat(po.transfer_ctn_qty||0);
                                            po.transfer_qty = 0;
                                            po.transfer_ctn_qty = 0;
                                        }
                                    });
                                }
                                this.transferPo = [];
                                if([1,2].includes(this.invoice_type))
                                {
                                    this.invoice_no = response.data.invoice_no;
                                    this.invoiceModal = true;
                                }
                                this.invoice_type = this.transfer_invoice_id = null;
                                this.move_type = 1;
                                this.getListData();
                            }
                        });
                }

            }
        },

        removeRow(index,id='') {
            if (confirm(`Are you sure for remove po - ${this.fields.po_list[index].po_no} from invoice permanently? You won't revert it.`)) {
                this.po_remove_index = index;
                this.po_remove_loader = true;
                if(id)
                {
                    axios
                    .get(
                        `/commercial/export/export-entry/remove-invoice-po/${id}`,
                    )
                    .then((response) => {
                        this.po_remove_loader = false;
                        $.notify(response.data.message,response.data.type);
                        if (response.data.type === "success") {
                            const checked_po_array_index = this.checkedPO.indexOf(
                                this.fields.po_list[index].rand_code
                            );
                            if (checked_po_array_index > -1) {
                                // only splice array when item is found
                                this.checkedPO.splice(checked_po_array_index, 1); // 2nd parameter means remove one item only
                                this.fields.po_list.splice(index, 1);
                                this.po_remove_loader = false;
                                this.po_remove_index = '';
                                this.calculateTotalValue();
                            }
                        }
                    });
                }else{
                    const checked_po_array_index = this.checkedPO.indexOf(
                        this.fields.po_list[index].rand_code
                    );
                    if (checked_po_array_index > -1) {
                        // only splice array when item is found
                        this.checkedPO.splice(checked_po_array_index, 1); // 2nd parameter means remove one item only
                        this.fields.po_list.splice(index, 1);
                        this.po_remove_loader = false;
                        this.po_remove_index = '';
                        this.calculateTotalValue();
                    }
                }

            }
        },
        showPOList(lc) {
            this.searchValue = "";
            this.fields.invoice_no = lc.invoice_no;
            this.fields.elc_id = lc.elc_id;
            this.fields.elc_no = lc.elc_no;
            this.fields.elc_date = lc.elc_date;
            this.fields.buyer_id = lc.buyer_id;
            this.fields.buyer = lc.buyer_name;
            this.fields.bank = lc.bank_name;
            this.fields.buyer_bank = lc.buyer_bank_name;
            this.lcDataModal = false;
            this.po_list = [];
            this.fields.po_list = [];
            this.checkedPO = [];
            if (
                this.lc_list.filter(
                    (lc) => parseInt(lc.elc_id) == parseInt(this.fields.elc_id)
                )[0].po_list.length > 0
            ) {
                this.po_list = this.lc_list.filter((lc) => {
                    return parseInt(lc.elc_id) == parseInt(this.fields.elc_id);
                })[0].po_list;

                this.poListDataModal = true;
            } else {
                $.notify("No PO Data Found!", "error");
                this.poListDataModal = false;
            }
        },
        showSelectLCPOList() {
            this.searchValue = "";
            if (this.fields.elc_id) {
                if (this.po_list.length > 0) {
                    this.poListDataModal = true;
                } else {
                    $.notify("No Po Data Found!", "error");
                }
            } else {
                $.notify("Please choose ELC!!", "error");
            }
        },
        confirmSelectedPo() {
            if (this.checkedPO.length > 0) {
                this.fields.po_list = [];
                Object.values(this.checkedPO).forEach((item) => {
                    let po_data = this.po_list.filter((po) => {
                        return po.rand_code == item;
                    })[0];
                    this.fields.po_list.push(po_data);
                });
                if (this.fields.po_list.length > 0) {
                    this.fields.item = this.fields.po_list[0].item;
                    this.fields.fabric_description = this.fields.fabric_description ? this.fields.fabric_description : this.fields.po_list[0].fabric_description;
                    this.fields.garment_description = this.fields.garment_description ? this.fields.garment_description : this.fields.po_list[0].garment_description;
                }
                console.log('1');

                this.calculateTransportCost();
                // this.calculateTotalValue();
                this.poListDataModal = false;
            } else {
                this.fields.po_list = [];
                $.notify("Please checked at least one PO!", "error");
            }
        },
        calculateInspectionCharge()
        {
            let inspection_charge = this.fields.inspection_charge ? parseFloat(this.fields.inspection_charge) : 0;
            let invoice_value = this.fields.invoice_value ? parseFloat(this.fields.invoice_value).toFixed(2) : 0;
            this.fields.total_discount_amount = invoice_value > 0 && inspection_charge > 0 ? parseFloat(invoice_value * (inspection_charge/100)).toFixed(2) : 0;
            this.fields.total_invoice_value = parseFloat(invoice_value - this.fields.total_discount_amount).toFixed(2);
            this.calculateSalesContractbalance();
        },
        calculateSalesContractbalance()
        {
            this.sc_msg = '';
            let sc_value = this.sc_value;
            let sc_export_value = this.sc_export_value;
            let sc_tolerance_value = parseFloat(sc_value) + parseFloat(sc_value * 0.05);
            let total_sc_export_value = this.fields.id ? parseFloat(sc_export_value) : (parseFloat(sc_export_value) + parseFloat(this.fields.total_invoice_value));
            // console.log('sc_value'+sc_value,'sc_export_value'+sc_export_value,'total_sc_export_value'+total_sc_export_value, 'sc_tolerance_value'+sc_tolerance_value);
            if(parseFloat(total_sc_export_value) > parseFloat(sc_tolerance_value))
            {
                this.sc_msg = `Your total export value $${parseFloat(total_sc_export_value).toFixed(2)} crossing the sales contract exportable value. Your sales contract current exportable value with 5% tolerance is $${parseFloat(sc_tolerance_value).toFixed(2)}.`;
            }
        },
        calculateActualValue(po)
        {
            po.upx = parseFloat(po.actual_upx) > 0 ? (parseFloat(po.actual_upx) * 0.03).toFixed(2) : 0;
            po.value = parseFloat(po.upx || 0) * parseFloat(po.invoice_qty || 0);
            po.actual_value = parseFloat(po.actual_upx || 0) * parseFloat(po.invoice_qty || 0);
            this.calculateTotalValue();
        },
        calculateValue(index, type) {
            let value = 0;
            let actual_value = 0;
            let discount_amount = 0;
            if (type === 1) {
                if (this.fields.po_list[index].invoice_qty) {
                    if (
                        isNaN(
                            parseFloat(this.fields.po_list[index].invoice_qty)
                        ) ||
                        parseFloat(this.fields.po_list[index].invoice_qty) <= 0
                    ) {
                        this.fields.po_list[index].invoice_qty = 0;
                        $.notify(
                            "Invoice quantity must be greater than 0",
                            "error"
                        );
                    }

                    value = parseFloat(this.fields.po_list[index].upx || 0) * parseFloat(this.fields.po_list[index].invoice_qty || 0);
                    actual_value = parseFloat(this.fields.po_list[index].actual_upx || 0) * parseFloat(this.fields.po_list[index].invoice_qty || 0);

                }

                this.fields.po_list[index].value = value.toFixed(2);
                this.fields.po_list[index].actual_value = actual_value.toFixed(2);
                this.fields.po_list[index].discount_amount = discount_amount;
            } else {
                if (this.editRowData.invoice_qty) {
                    if (isNaN(parseFloat(this.editRowData.invoice_qty)) || parseFloat(this.editRowData.invoice_qty) <= 0) {
                        this.editRowData.invoice_qty = 0;
                        $.notify(
                            "Invoice quantity must be greater than 0",
                            "error"
                        );
                    }

                    value = parseFloat(this.editRowData.upx || 0) * parseFloat(this.editRowData.invoice_qty || 0);
                    actual_value = parseFloat(this.editRowData.actual_upx || 0) * parseFloat(this.editRowData.invoice_qty || 0);

                }
                this.editRowData.value = value.toFixed(2);
                this.editRowData.actual_value = actual_value.toFixed(2);
                this.editRowData.discount_amount = discount_amount;
            }
            this.calculateTotalValue();
        },
        discountValue()
        {
            this.fields.total_invoice_value = parseFloat(this.fields.total_discount_amount) > 0 ? parseFloat(this.fields.invoice_value) - parseFloat(this.fields.total_discount_amount) : this.fields.invoice_value
            this.fields.total_actual_invoice_value = parseFloat(this.fields.total_discount_amount) > 0 ? parseFloat(this.fields.actual_invoice_value) - parseFloat(this.fields.total_discount_amount) : this.fields.actual_invoice_value
        },
        calculateTotalValue() {
            let total_po_qty = 0;
            let total_export_qty = 0;
            let total_invoice_qty = 0;
            let total_invoice_value = 0;
            let total_invoice_actual_value = 0;
            let total_discount_amount = 0;
            let total_spl_discount_amount = 0;
            let total_pli_discount_amount = 0;
            if (this.fields.po_list.length > 0) {
                Object.values(this.fields.po_list).forEach((item) => {
                    total_po_qty += item.actual_qty ? parseFloat(item.actual_qty) : 0;
                    total_export_qty += item.po_qty
                        ? parseFloat(item.po_qty)
                        : 0;
                    total_invoice_qty += item.invoice_qty
                        ? parseFloat(item.invoice_qty)
                        : 0;
                    total_invoice_value += item.value
                        ? parseFloat(item.value)
                        : 0;
                    total_invoice_actual_value += item.actual_value
                        ? parseFloat(item.actual_value)
                        : 0;
                    // total_discount_amount += item.discount_amount
                    //     ? parseFloat(item.discount_amount)
                    //     : 0;
                });
            }
            let pli_discount = parseFloat(this.fields.pli_discount) > 0 ? parseFloat(this.fields.pli_discount)/100 : 0;
            let spl_discount = parseFloat(this.fields.spl_discount) > 0 ? parseFloat(this.fields.spl_discount)/100 : 0;
            this.fields.invoice_value = total_invoice_value.toFixed(2);
            this.fields.actual_invoice_value = total_invoice_actual_value.toFixed(2);
            this.fields.total_po_qty = total_po_qty;
            this.fields.total_export_qty = total_export_qty;
            this.fields.total_invoice_qty = total_invoice_qty;
            this.fields.pli_discount_amount = (parseFloat(this.fields.invoice_value) * parseFloat(pli_discount)).toFixed(2);
            this.fields.spl_discount_amount = (parseFloat(this.fields.invoice_value) * parseFloat(spl_discount)).toFixed(2);
            this.fields.total_discount_amount = parseFloat(this.fields.pli_discount_amount) > 0 || parseFloat(this.fields.spl_discount_amount) > 0 ? (parseFloat(this.fields.pli_discount_amount||0) + parseFloat(this.fields.spl_discount_amount||0)).toFixed(2) : this.fields.total_discount_amount;
            if(parseInt(this.fields.buyer_id) === 171)
            {
                this.fields.discount_remarks = "Less 5.0% Bonus";
                this.fields.total_discount_amount = (parseFloat(this.fields.invoice_value) * 0.05).toFixed(2);
                this.fields.prc_remarks = "1.1% PRC";
                this.fields.total_prc_amount = parseFloat(parseFloat(this.fields.invoice_value) * 0.011).toFixed(2);
            }
            console.log(this.fields.invoice_value,this.fields.total_discount_amount,this.fields.total_prc_amount,this.fields.transport_value);

            this.fields.total_invoice_value = (parseFloat(this.fields.invoice_value) - (parseFloat(this.fields.total_discount_amount || 0) + parseFloat(this.fields.total_prc_amount||0)) + parseFloat(this.fields.transport_value||0)).toFixed(2);
            this.fields.total_actual_invoice_value = (parseFloat(this.fields.actual_invoice_value) - parseFloat(this.fields.total_discount_amount || 0)).toFixed(2);


            if(parseInt(this.fields.buyer_id) === 51)
            {
                this.calculateInspectionCharge();
            }else{
                this.calculateSalesContractbalance();
            }
        },
        getBuyerNotifyParty() {
            if (this.fields.buyer) {
                this.ports = [];
                this.delivery_addresses = [];
                this.country_dccodes = [];
                this.shipping_documents = [];
                this.parties = [];
                this.fields.mr_port_id = "";
                this.fields.delivery_address_id = "";
                this.fields.country_dccode_id = "";
                this.fields.notify_party_id = "";
                this.fields.notify_party_name = "";
                this.fields.notify_party_address = "";
                if (
                    this.countries.filter(
                        (cnt) =>
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                    )[0].ports.length > 0
                ) {
                    this.ports = this.countries.filter((cnt) => {
                        return (
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                        );
                    })[0].ports;
                }
                if (
                    this.countries.filter(
                        (cnt) =>
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                    )[0].country_dccodes.length > 0
                ) {

                    this.country_dccodes = this.countries.filter((cnt) => {
                        return (
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                        );
                    })[0].country_dccodes;
                }
                if (
                    this.countries.filter(
                        (cnt) =>
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                    )[0].shipping_documents.length > 0
                ) {

                    this.shipping_documents = this.countries.filter((cnt) => {
                        return (
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                        );
                    })[0].shipping_documents;
                }
                if (
                    this.countries.filter(
                        (cnt) =>
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                    )[0].warehouse_addresses.length > 0
                ) {

                    this.warehouse_addresses = this.countries.filter((cnt) => {
                        return (
                            parseInt(cnt.cnt_id) ==
                            parseInt(this.fields.country_id)
                        );
                    })[0].warehouse_addresses;
                }

                axios
                    .get(
                        `/commercial/export/export-entry/notify-party-list/${this.fields.country_id}/${this.fields.buyer_id}`
                    )
                    .then((response) => {
                        if (response.data.status === true) {
                            this.parties = response.data.value;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            } else {
                this.fields.country_id = "";
                this.fields.mr_port_id = "";
                this.fields.delivery_address_id = "";
                $.notify("Please select ELC first", "error");
            }
        },
        getDeliveryAddress() {
            if (this.fields.mr_port_id) {
                this.delivery_addresses = [];
                this.fields.delivery_address_id = "";
                if (this.ports.filter(
                        (port) =>
                            parseInt(port.id) ==
                            parseInt(this.fields.mr_port_id)
                    )[0].delivery_addresses.length > 0
                ) {
                    this.delivery_addresses = this.ports.filter(
                        (port) =>
                            parseInt(port.id) ==
                            parseInt(this.fields.mr_port_id)
                    )[0].delivery_addresses;
                    if(this.delivery_addresses.length === 1)
                    {
                        this.fields.delivery_address_id = this.delivery_addresses[0].id;
                    }
                }

            } else {
                this.fields.delivery_address_id = "";
                $.notify("Please select port first", "error");
            }
        },
        getNotifyPartyContacts() {
            if (this.parties.length > 0) {
                this.contacts = [];
                if (
                    this.parties.filter(
                        (party) =>
                            parseInt(party.id) ==
                            parseInt(this.fields.notify_party_id)
                    )[0].contacts.length > 0
                ) {
                    this.contacts = this.parties.filter((party) => {
                        return (
                            parseInt(party.id) ==
                            parseInt(this.fields.notify_party_id)
                        );
                    })[0].contacts;
                }
            }
        },
        showUploadFileModal(item) {
            this.upload_export_info = {
                export_master_id: "",
                invoice_no: "",
                file_type: "",
                old_file_delete: false,
            };
            this.upload_file = "";
            this.upload_export_info.export_master_id = item.id;
            this.upload_export_info.invoice_no = item.invoice_no;
            this.uploadFileModal = true;
        },
        fileChange(e) {
            this.upload_file = e.target.files[0];
        },
        uploadFile() {
            try {
                if (!this.upload_export_info.file_type) {
                    $.notify("Please select file type!", "error");
                } else if (!this.upload_file) {
                    $.notify("Please upload file!", "error");
                } else {
                    const config = {
                        headers: {
                            "content-type": "multipart/form-data",
                        },
                    };

                    let formData = new FormData();
                    formData.append("exp_file", this.upload_file);
                    formData.append(
                        "export_data",
                        JSON.stringify(this.upload_export_info)
                    );
                    axios
                        .post(
                            "/commercial/export/export-entry/file-upload",
                            formData,
                            config
                        )
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.uploadFileModal = false;
                            }
                            $.notify(response.data.message, response.data.type);
                        });
                }
            } catch (e) {
                console.log(e);
            }
        },
        loadingAdviceUploadFile() {
            try {
                 if (!this.upload_file) {
                    $.notify("Please upload file!", "error");
                } else {
                    const config = {
                        headers: {
                            "content-type": "multipart/form-data",
                        },
                    };

                    let formData = new FormData();
                    formData.append("exp_file", this.upload_file);
                    formData.append(
                        "export_data",
                        JSON.stringify(this.upload_export_info)
                    );
                    axios
                        .post(
                            "/commercial/export/export-entry/loding-advice-file-upload",
                            formData,
                            config
                        )
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.lodingAdviceUploadFileModal = false;
                            }
                            $.notify(response.data.message, response.data.type);
                        });
                }
            } catch (e) {
                console.log(e);
            }
        },
        type_wise_file_show() {
            if (
                this.upload_export_info.export_master_id &&
                this.upload_export_info.file_type
            ) {
                axios
                    .post(
                        "/commercial/export/export-entry/type-wise-file-show",
                        this.upload_export_info
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.fileShow = true;
                            this.file.id = response.data.export_file.id;
                            this.file.icon = response.data.export_file.icon;
                            this.file.path = response.data.export_file.path;
                        } else {
                            this.fileShow = false;
                            this.file = {
                                id: "",
                                icon: "",
                                path: "",
                            };
                        }
                    });
            }
        },
        export_upload_file_delete(id) {
            axios
                .get(`/commercial/export/export-entry/export-file-delete/${id}`)
                .then((response) => {
                    if (response.data.type === "success") {
                        this.fileShow = false;
                        this.file = {
                            id: "",
                            icon: "",
                            path: "",
                        };
                    }
                    $.notify(response.data.message, response.data.type);
                });
        },
        showLockConfirmModal(item, index) {
            this.deleteItem = {
                id: "",
                invoice_no: "",
                index: "",
            };
            this.deleteItem.id = item.id;
            this.deleteItem.invoice_no = item.invoice_no;
            this.deleteItem.index = index;
            this.showLockConfirm = true;
        },
        showLodingAdviceUploadFileModal(item) {
            this.upload_export_info = {
                export_master_id: "",
                invoice_no: "",
                file_type: "",
                old_file_delete: false,
            };
            this.upload_file = "";
            this.upload_export_info.export_master_id = item.id;
            this.upload_export_info.invoice_no = item.invoice_no;
            this.lodingAdviceUploadFileModal = true;
        },
        lockConfirm() {
            try {
                axios
                    .get(
                        `/commercial/export/export-entry/export-file-lock/${this.deleteItem.id}`
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            var k = this.deleteItem.index;
                            this.filteredData[k].status = 1;
                            this.showLockConfirm = false;
                        }
                        $.notify(response.data.message, response.data.type);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        unlockPo(index,po)
        {
            this.unlock_po_index = index;
            this.unlock_po_id = po.id;
            this.unlock_po_no = po.po_no;
            this.showUnlockPOConfirm = true;
        },
        unlockConfirm()
        {

            if(this.unlock_po_id)
            {
                try {
                    axios
                    .get(
                        `/commercial/export/export-entry/export-child-po-unlock/${this.unlock_po_id}`
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.fields.po_list[this.unlock_po_index].lock_status = '0';
                            this.showUnlockPOConfirm = false;
                            this.unlock_po_index = '';
                            this.unlock_po_id = '';
                            this.unlock_po_no = '';
                        }
                        $.notify(response.data.message, response.data.type);
                    });
                } catch (e) {
                    console.log(e);
                }
            }

        },
        setLoadingPorts()
        {
            if (this.ship_mode.filter((mode) => parseInt(mode.id) == parseInt(this.fields.ship_mode_id))[0].ports.length > 0) {
                this.loading_ports = this.ship_mode.filter((mode) => {
                    return (
                        parseInt(mode.id) ==
                        parseInt(this.fields.ship_mode_id)
                    );
                })[0].ports;
            }
        },
        setGoodsDescription(type)
        {
            if(type === 'fc')
            {
                Object.values(this.fields.po_list).forEach((item) => {
                    item.fabric_description = this.fields.fabric_description;
                });
            }else if(type === 'dg'){
                Object.values(this.fields.po_list).forEach((item) => {
                    item.garment_description = this.fields.garment_description;
                });
            }
        },
        poSizeGroup(i,po_list)
        {
            this.po_size_group = [];
            this.po_index = i;
            this.po_size_group = po_list;
            this.poGroupSizeModal=true;
        },
        addMoreSizeGroup(po_size_group)
        {
            po_size_group.size_group.push({group_name:"",size:[]});
        },
        removeSizeGroup(i,po_size_group)
        {
            if (po_size_group.size_group.length > 1) {
                po_size_group.size_group.splice(i, 1);
            }
        },

        savePoSizeGroup()
        {
            if(this.po_size_group.size_group[0].group_name && this.po_size_group.size_group[0].size.length > 0)
            {
                this.fields.size_group_status = 1;
            }else{
                this.fields.size_group_status = 0;
            }
            this.fields.po_list[this.po_index].size_group = this.po_size_group.size_group;
            this.po_size_group = [];
            this.po_index = "";
            this.poGroupSizeModal = false;

        },
        poPackingDetails(po_list)
        {
            this.packing_data = {};
            this.packing_data = {
                po_no:po_list.po_no,
                packing_length:po_list.packing_length,
                list:po_list.packing_data.list,
                carton:po_list.packing_data.carton,
                qty:po_list.packing_data.qty,
                net_weight:po_list.packing_data.net_weight,
                gross_weight:po_list.packing_data.gross_weight,
                cbm:po_list.packing_data.cbm,
            };
            // console.log(this.packing_data);
            this.poPackingModal = true;


        },
        viewJCPReport(data)
        {
            this.viewReportData = {};
            try {
                axios
                    .get("/commercial/export/export-entry/show/" + data.id)
                    .then((response) => {
                        this.viewJCPReportData = response.data;
                        this.viewJCPReportModal = true;
                    });
            } catch (e) {
                console.log(e);
            }
        },
        calculateGsValue(data)
        {
            data.gs_value = parseFloat((data.gs_upx ? data.gs_upx : 0) * (data.invoice_qty ? data.invoice_qty : 0)).toFixed(2);
        },
        editSizeGender(po,index)
        {
            this.po_size_gender = {};
            this.po_size_list = [];
            this.po_size_gender = po;
            this.po_index = index;
            this.po_loader = true;
            axios
            .get(
                `/commercial/export/export-entry/po-size-gender/${po.po_id}?id=${po.id}`,
            )
            .then((response) => {
                this.po_loader = false;
                if (response.data.type === "success") {
                    this.po_size_list = this.fields.po_list[this.po_index].packing_size.length > 0 ? this.fields.po_list[this.po_index].packing_size : response.data.sizes;
                    if(!this.po_size_gender.packing_data[0].gender && this.po_size_gender.packing_data[0].pr_po_packing.length === 0 && response.data.packing_data.length > 0)
                    {
                        this.po_size_gender.packing_data = response.data.packing_data;
                    }
                    this.poGenderSizeModal = true;
                }else{
                    $.notify('No Packing Data Found!','warning');
                }
            });


        },
        addMoreGenderSize(po_size_gender)
        {
            po_size_gender.packing_data.push({gender:"",pr_po_packing:[],carton:"",cbm:"",gross_weight:"",net_weight:""});
        },
        removeGenderSize(i,po_size_gender)
        {
            if (po_size_gender.packing_data.length > 1) {
                po_size_gender.packing_data.splice(i, 1);
            }
        },
        savePoGenderSize()
        {
            if(this.po_size_gender.packing_data[0].gender && this.po_size_gender.packing_data[0].pr_po_packing.length > 0)
            {
                this.fields.po_list[this.po_index].packing_size = [];
                this.fields.po_list[this.po_index].packing_data = this.po_size_gender.packing_data;
                this.fields.po_list[this.po_index].pk_status = 1;
                this.fields.po_list[this.po_index].carton_qty = this.po_size_gender.packing_data.reduce((total, {carton}) => parseFloat(total) + parseFloat(carton), 0);
                this.fields.po_list[this.po_index].cbm = this.po_size_gender.packing_data.reduce((total, {cbm}) => parseFloat(total) + parseFloat(cbm), 0);
                this.fields.po_list[this.po_index].gross_weight = this.po_size_gender.packing_data.reduce((total, {gross_weight}) => parseFloat(total) + parseFloat(gross_weight), 0);
                this.fields.po_list[this.po_index].net_weight = this.po_size_gender.packing_data.reduce((total, {net_weight}) => parseFloat(total) + parseFloat(net_weight), 0);
                this.fields.po_list[this.po_index].packing_size = this.po_size_list;
                this.fields.po_list[this.po_index].invoice_qty = this.po_size_list.length > 0 ? this.po_size_list.reduce((total, {packing_qty}) => parseFloat(total) + parseFloat(packing_qty||0), 0) : this.fields.po_list[this.po_index].invoice_qty;
                this.calculateValue(this.po_index,1);
                this.po_size_gender = {};
                this.po_index = "";
                this.poGenderSizeModal = false;
            }else{
                $.notify('Please select gender and size','error');
            }

        },
        adjustDropdownPosition() {
            this.$nextTick(() => {
                const selectWrapper = this.$refs.select?.$el;
                const dropdown = selectWrapper?.querySelector('.vs__dropdown-menu');

                if (!dropdown) return;

                const selectBox = selectWrapper.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                const spaceAbove = selectBox.top;
                const spaceBelow = windowHeight - selectBox.bottom;

                // Check if there's more space above
                if (spaceAbove > spaceBelow) {
                    dropdown.style.bottom = `${selectBox.height}px`;
                    dropdown.style.top = "auto";
                } else {
                    dropdown.style.top = `${selectBox.height}px`;
                    dropdown.style.bottom = "auto";
                }

                // Ensure dropdown stays on top of other elements
                dropdown.style.position = "absolute";
                dropdown.style.zIndex = "9999";
                dropdown.style.maxHeight = "200px"; // Prevents excessive dropdown height
                dropdown.style.overflowY = "auto"; // Allows scrolling if needed
            });
        }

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
    position: fixed;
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
    font-size:11px;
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
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td {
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
.sticky-head{
    position:sticky;
    top:0;
    background: #fff;
}
.c-table td{
    white-space:nowrap;
}
.custom-input-div{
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

table.c-table thead th{
    white-space: nowrap !important;
    vertical-align: middle !important;
}

table.c-table thead th span{
    position: absolute;
    right: 0;
}
.transfer-hub-toggle{
    background: #607D8B;
    padding: 0.38rem 0.5rem;
    font-size: 0.7875rem;
    line-height: 1.5;
    border-radius: 0.2rem;
    font-weight: 400;
    color: #fff;
    text-align: center;
    vertical-align: middle;
    display: flex;
    justify-content: center;
}

.hub-btn{
    background: #5E35B1 !important;
    padding: 0.38rem 0.5rem;
    font-size: 0.7875rem;
    line-height: 1.5;
    border-radius: 0.2rem;
    font-weight: 400;
    color: #fff;
    text-align: center;
    vertical-align: middle;
    display: flex;
    justify-content: center;
}
.transfer-invoice-toggle{
    background: #893f00;
    padding: 0.38rem 0.5rem;
    font-size: 0.7875rem;
    line-height: 1.5;
    border-radius: 0.2rem;
    font-weight: 400;
    color: #fff;
    text-align: center;
    vertical-align: middle;
    display: flex;
    justify-content: center;
}
#transfer_invoice.vs__dropdown-menu {
  bottom: 100% !important;
  top: auto !important;
}
.disabled-link {
  pointer-events: none;
  color: gray;
  text-decoration: none;
}
</style>

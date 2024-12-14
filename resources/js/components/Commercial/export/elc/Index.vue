<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <div>
                    <div class="row">
                        <div class="col-md-12 px-1 text-right">
                            <button class="btn btn-primary btn-sm" @click="addItem" style="position: absolute; right: 10px; top: -60px;"><i class="las la-plus-circle"></i> Add New</button>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-sm-2 col-md-2 px-1 pb-0">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.file_id" :filterable="false" :options="files" label="file_no"
                                 :reduce="(file) => file.id" @search="onSearchFile" id="file_no" placeholder="Search File No. ... ...">
                                    <template slot="no-options">
                                        Type to
                                        search
                                        file no.
                                        ...
                                    </template>
                                </v-select>
                                <label for="file_no">File No.</label>
                            </div>
                        </div>

                        <div class="col-sm-2 col-md-2 px-1 pb-0">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.buyer_id" id="buyer_id" :options="attributes.buyers" label="b_name" :reduce="(buyer) => buyer.b_id" placeholder="Choose Buyer ..."></v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>

                        <div class="col-sm-2 col-md-2 px-1 pb-0">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control" id="lc_code" type="text" v-model.lazy="options.filter.lc_code" />
                                <label for="lc_code">ELC No.</label>
                            </div>
                        </div>

                        <div class="col-md-3 pb-0 px-1">
                            <div class="form-group has-required has-float-label">
                                <label>Expiry Date</label>
                                <div class="custom-input-div">
                                    <input class="form-control float-right" id="ex_factory_date_from" type="date" placeholder="Last Shipment Date From..." v-model.lazy="options.filter.expiry_date_from" style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                    <input class="form-control float-right" id="ex_factory_date_to" type="date" placeholder="Last Shipment Date To..." v-model.lazy="options.filter.expiry_date_to" style="height: 28px !important;margin-top: 5px;"  />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0 px-1">
                            <div class="form-group has-required has-float-label">
                                <label>Last Shipment Date</label>
                                <div class="custom-input-div">
                                    <input class="form-control float-right" id="ex_factory_date_from" type="date" placeholder="Last Shipment Date From..." v-model.lazy="options.filter.last_shipment_date_from" style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                    <input class="form-control float-right" id="ex_factory_date_to" type="date" placeholder="Last Shipment Date To..." v-model.lazy="options.filter.last_shipment_date_to" style="height: 28px !important;margin-top: 5px;"  />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br />
        <div class="panel panel-info">
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-12 col-md-10">
                        <div class="btn-group" role="group">
                            <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                            </button>
                            <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                            </div>
                        </div>

                        <!-- <template v-for="(export_info, export_index) in Object.keys(options.exports)">
                            <a href="javascript:void(0)" v-if="export_info === 'csv'" @click="exportData(options.exports[export_info], export_info)" class="btn btn-outline-success btn-sm rounded-pill mr-1">
                                {{ export_info.toUpperCase() }}
                            </a>

                            <a href="javascript:void(0)" v-else-if="export_info === 'excel'" @click="exportData(options.exports[export_info], export_info)" class="btn btn-outline-warning btn-sm rounded-pill mr-1">
                                {{ export_info.toUpperCase() }}
                            </a>

                            <a href="javascript:void(0)" v-else-if="export_info === 'pdf'" @click="exportData(options.exports[export_info], export_info)" class="btn btn-outline-primary btn-sm rounded-pill mr-1">
                                {{ export_info.toUpperCase() }}
                            </a>

                            <a href="javascript:void(0)" v-else-if="export_info === 'print'" @click="exportData(options.exports[export_info], export_info)" class="btn btn-outline-secondary btn-sm rounded-pill mr-1">
                                {{ export_info.toUpperCase() }}
                            </a>

                            <a href="javascript:void(0)" v-else @click="exportData(options.exports[export_info], export_info)" class="btn btn-outline-dark btn-sm rounded-pill mr-1">{{ export_info.toUpperCase() }}</a>
                        </template> -->
                        <a :href="`${this.dataUrl}?${queryString}&excel=download`" target="_blank"
                                class="btn btn-success btn-sm ml-2">
                                <i class="las la-file-excel"></i> Excel
                            </a>
                        <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm mr-1"> <i class="la la-refresh"></i> Refresh </a>
                    </div>

                    <div class="col-sm-12 col-md-2">
                        <div class="form-group has-search">
                            <span class="fa fa-search form-control-feedback"></span>
                            <input type="search" class="form-control border-primary search-input" v-model.lazy="options.request.search" autofocus placeholder="Type here to search..." />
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
                                            <th class="text-center table-title" :style="column.colType != undefined || column.colType == 'select_input' ? 'color: #000000' : ''" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                <template v-if="column.colType == undefined">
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
                                        <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index">
                                            <td class="text-center" v-for="(column, column_index) in options.columns" v-if="column.isVisible" @contextmenu.prevent="openDropDown(row_index)" @click.prevent="closeAction" :key="column_index">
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
                                                    <div class="btn-group">
                                                        <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                            <i class="las la-cog icon-action action-icon-group"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-button-menu">
                                                            <a
                                                                type="button"
                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                data-toggle="tooltip"
                                                                data-placement="top"
                                                                title="Original Document Latter"
                                                                @click="editItem(row, options.responseData.indexOf(row))"
                                                            >
                                                                <i class="ace-icon fa fa-pencil text-primary bigger-120"></i>
                                                                <span class="text-black">{{ row[column.key].edit.name }}</span>
                                                            </a>
                                                            <a type="button" class="dropdown-item btn btn-sm  btn-secondary hidden-print" data-toggle="tooltip" data-placement="top" title="View" @click="viewItem(row)">
                                                                <i class="ace-icon fa fa-file-text text-warning bigger-120"></i>
                                                                <span class="text-black">{{ row[column.key].view.name }}</span>
                                                            </a>
                                                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip" data-placement="top" title="View"
                                                             @click="elcForwardingReport(row)">
                                                                <i class="ace-icon fa fa-file-text text-success bigger-120"></i>
                                                                <span class="text-black">ELC Forwarding</span>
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

        <!-- Start :: ELC Amend -->
        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            {{ modalTitle }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3" style="position: relative;">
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
                                        <div class="col-md-12 px-0">
                                            <div class="card" style="z-index: 9 !important;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">
                                                        ELC Information
                                                    </h5>
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <div class="row  py-3">
                                                                <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                                    <div class="form-group has-required m-0 has-float-label select-search-group">
                                                                        <v-select v-model="fields.file_id" :filterable="false" :options="files" label="file_no"
                                                                        :reduce="(file) => file.id" @search="onSearchFile" @input="getContractList" id="file_no" placeholder="Search File No. ... ...">
                                                                            <template slot="no-options">
                                                                                Type to
                                                                                search
                                                                                file no.
                                                                                ...
                                                                            </template>
                                                                        </v-select>
                                                                        <label for="file_no">File No.</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3 col-sm-4 px-1 pt-0 pb-3">
                                                                    <div class="form-group has-required m-0 has-float-label select-search-group">
                                                                        <v-select v-model="fields.buyer_id" id="buyer_id" :options="attributes.buyers" label="b_name" :reduce="(buyer) => buyer.b_id" placeholder="Choose Buyer ..."></v-select>
                                                                        <label for="buyer_id">Buyer</label>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-sm-4 px-1 pt-0 pb-3">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="text" id="code" class="form-control"
                                                                            v-model="fields.elc_no" autocomplete="off" />
                                                                        <label for="code">ELC NO.</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="date" id="code" class="form-control"
                                                                            v-model="fields.elc_date" autocomplete="off" />
                                                                        <label for="code">ELC Date</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="date" id="expiry" class="form-control"
                                                                            v-model="fields.expiry_date" autocomplete="off" />
                                                                        <label for="expiry">Expiry Date</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <input type="date" id="expiry" class="form-control"
                                                                            v-model="fields.lsd" autocomplete="off" />
                                                                        <label for="expiry">Last Shipment Date</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-10 col-sm-4 px-1 pt-0 pb-3">
                                                                    <div class="form-group has-required m-0 has-float-label select-search-group">
                                                                        <v-select v-model="fields.sc_id" multiple id="sc_id" :options="sc_list" label="sc_no" :reduce="(sc) => sc.sc_id" placeholder="Choose S/C ..."></v-select>
                                                                        <label for="sc_id">Sales Contract</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="row py-3">
                                                                <div class="col-md-6 col-sm-4 px-1 pt-0 pb-3">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <v-select
                                                                            class="select-data"
                                                                            id="buyer_bank"
                                                                            v-model="fields.buyer_bank_id"
                                                                            :options="attributes.banks"
                                                                            label="bank_name"
                                                                            :reduce="(bank) => bank.id"
                                                                            placeholder="Choose Bank..."
                                                                            @input="bankToBranch(fields.buyer_bank_id,1)"
                                                                        ></v-select>
                                                                        <label for="buyer_bank">Buyer Bank</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 col-sm-4 px-1 pt-0 pb-3">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <v-select
                                                                            class="select-data"
                                                                            id="buyer_bank_branch_id"
                                                                            v-model="fields.buyer_bank_branch_id"
                                                                            :options="buyer_bank_branches"
                                                                            label="branch_name"
                                                                            :reduce="(branch) => branch.id"
                                                                        ></v-select>

                                                                        <label for="buyer_bank_branch_id">Buyer Bank Branch</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 col-sm-4 px-1 pb-3" style="padding-top: 6px !important;">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <v-select
                                                                            class="select-data"
                                                                            id="lean_bank_id"
                                                                            v-model="fields.lean_bank_id"
                                                                            :options="attributes.banks"
                                                                            label="bank_name"
                                                                            :reduce="(bank) => bank.id"
                                                                            placeholder="Choose Bank..."
                                                                            @input="bankToBranch(fields.lean_bank_id,2)"
                                                                        ></v-select>
                                                                        <label for="lean_bank_id">Lean Bank</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 col-sm-4 px-1 pb-3"  style="padding-top: 6px !important;">
                                                                    <div class="form-group has-required has-float-label">
                                                                        <v-select
                                                                            class="select-data"
                                                                            id="lean_bank_branch_id"
                                                                            v-model="fields.lean_bank_branch_id"
                                                                            :options="lean_bank_branches"
                                                                            label="branch_name"
                                                                            :reduce="(branch) => branch.id"
                                                                        ></v-select>
                                                                        <label for="lean_bank_branch_id">Lean Bank Branch</label>
                                                                    </div>
                                                                </div>


                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 px-0 pt-2">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">ELC Amend List</h5>
                                                    <div class="row">
                                                        <div class="col-md-11">
                                                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                                                <li v-for="(item, k) in fields.amends" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                                    <a @click="amend_index = k" data-toggle="tab" class="amend-active-tav nav-link" style="margin-bottom:5px;" role="tab" aria-controls="home" aria-selected="true"
                                                                        :href="'#tab_' + item.amend_no" :class="k === amend_index ? 'active' : ''">
                                                                        <i class="green ace-icon fa fa-list bigger-120"></i>
                                                                        Amend:
                                                                        <span style="font-weight: 600;">{{ item.amend_no }}</span>
                                                                    </a>
                                                                    <button v-if="k !== 0 && k === (fields.amends.length - 1)" type="button" class="btn btn-danger btn-sm" @click="removeAmend(k)" :title="`Remove Amend: ${item.amend_no}`" style="position: absolute;top: -10px; right: -10px;border-radius: 50%;padding: 0px;width: 25px;height: 25px;"><i class="fa fa-close"></i></button>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <div class="col-md-1 text-right" style="display: flex;justify-content: end;align-items: center;">
                                                            <button v-if="modalType === 'Edit'" type="button" class="btn btn-success btn-sm" @click="addMoreAmend" title="Add More Amend"><i class="fa fa-plus-circle"></i></button>
                                                        </div>
                                                        <div class="col-md-12 m-0" style="border-top:1px solid #eee;"></div>
                                                        <div class="col-md-12 pt-0">
                                                            <div class="tabbable">
                                                                <div class="tab-content no-border">
                                                                    <div v-for="(amend, k) in fields.amends" :key="k" :id="'tab_' + amend.amend_no" class="tab-pane" :class="k === amend_index ? ' in active' : ''">
                                                                        <div class="panel">
                                                                            <div class="panel-body p-0">
                                                                                <div class="row">
                                                                                    <div class="col-md-3 offset-md-9">
                                                                                        <div class="form-group has-required has-float-label">
                                                                                            <label for="elc_value">Amend Value</label>
                                                                                            <input type="text" id="elc_value" class="form-control text-right" v-model="amend.total_value">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-12 table-responsive">
                                                                                        <table class="table table-bordered table-striped c-table table-sm" cellpadding="0"
                                                                                                cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <tr>
                                                                                                        <th class="table-head-sticky bg-primary text-center" width="25px">SL</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">PO No.</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">S/C No.</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">Order No.</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">Style No.</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">Country</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">Color</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">Delivery Date</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">Qty</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">Price</th>
                                                                                                        <th class="table-head-sticky bg-primary text-center">Value</th>
                                                                                                        <th style="vertical-align: middle" class="text-center bg-primary"><i class="fa fa-trash text-white"></i></th>
                                                                                                    </tr>

                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <template v-if="Object.values(amend.items).length > 0">
                                                                                                        <tr v-for="(po, k) in amend.items" :key="k">
                                                                                                            <td class="text-center">{{ k + 1 }}</td>
                                                                                                            <td class="text-left">{{ po.po_no }}</td>
                                                                                                            <td class="text-left">{{ po.sc_no }}</td>
                                                                                                            <td class="text-left">{{ po.order_code }}</td>
                                                                                                            <td class="text-left">{{ po.stl_no }}</td>
                                                                                                            <td class="text-center">{{ po.cnt_name }}</td>
                                                                                                            <td class="text-center">{{ po.clr_name }}</td>
                                                                                                            <td class="text-center">{{ po.fob_date }}</td>
                                                                                                            <td style="width:100px;">
                                                                                                                <input type="text" style="width:100px;" @input="calculatePoRow(po,1)" class="form-control text-center" :id="`elc_po_qty_${po.po_id}`" v-model="po.elc_po_qty" />
                                                                                                            </td>
                                                                                                            <td style="width:100px;">
                                                                                                                <input type="text" style="width:100px;" @input="calculatePoRow(po,1)" class="form-control text-right" :id="`elc_po_price_${po.po_id}`" v-model="po.elc_po_price" />
                                                                                                            </td>
                                                                                                            <td class="text-right" style="width:100px;">
                                                                                                                {{ po.elc_po_value }}
                                                                                                            </td>
                                                                                                            <td class="text-center"><button type="button" class="btn btn-sm btn-danger" @click="removePO(amend,k)"><i class="fa fa-trash text-white"></i></button></td>
                                                                                                        </tr>
                                                                                                    </template>
                                                                                                    <template v-else>
                                                                                                        <tr><td colspan="12" class="text-center text-danger">No Data Found</td></tr>
                                                                                                    </template>
                                                                                                    <tr>
                                                                                                        <td class="text-center">
                                                                                                            <button type="button"
                                                                                                                class="btn btn-sm btn-success"
                                                                                                                title="Show Sales Contract List" @click="contractPOList()" :disabled="parseFloat(amend.total_value) > 0 ? false : true">
                                                                                                                <i class="fa fa-list"></i>
                                                                                                            </button>
                                                                                                        </td>
                                                                                                        <td colspan="7"><b>Total</b></td>
                                                                                                        <td class="text-center"><b>{{amend.total_po_qty}}</b></td>
                                                                                                        <td></td>
                                                                                                        <td class="text-right"><b>{{amend.total_po_value}}</b></td>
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
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="row">
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-4 offset-md-3">
                                                <div class="form-group has-required has-float-label">
                                                    <label for="elc_value">Total ELC Value</label>
                                                    <input type="text" id="elc_value" class="form-control text-right" disabled :value="totalELCValue">
                                                </div>
                                            </div>
                                            <div class="col-md-5 text-right">
                                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                                <button
                                                    type="button"
                                                    id="splTrackDone"
                                                    class="btn btn-primary btn-sm text-white"
                                                    @click="modalType === 'Add' ? save() : update()">
                                                    <i v-if="btnloader" class="fa fa-spinner fa-spin"></i> <i v-else class="las la-check"></i> {{modalType === 'Add' ? 'Save' : 'Update'}}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: ELC Amend -->


        <!-- Start :: PO List Modal -->
        <div v-if="po_modal" id="right_modal_item" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="po_modal = false" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Payment Planning">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            Amend {{ fields.amends[amend_index].amend_no }} PO List
                        </h5>
                        <button type="button" class="close" @click="po_modal = false" data-dismiss="modal"
                            aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body pb-2" style="padding-top: 20px">
                        <div class="row" v-if="po_loader">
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
                        <div class="row mt-2" v-else>
                            <div class="col-md-12 py-0 sticky-search">
                                <div class="icon-input">
                                    <input class="form-control float-right bg-white" style="width: 250px;margin-bottom:0 !important;" type="text"
                                        v-model="poSearchValue" placeholder="Search..." />
                                    <i class="fa fa-search"></i>
                                </div>
                            </div>
                            <div class="col-md-12 table-responsive" style="margin-bottom:100px;">
                                <table class="table table-bordered m-0 c-table table-sm">
                                    <thead>
                                        <tr>
                                            <th class="table-head-sticky bg-primary text-center" width="25px">SL</th>
                                            <th class="table-head-sticky bg-primary text-center">PO No.</th>
                                            <th class="table-head-sticky bg-primary text-center">S/C No.</th>
                                            <th class="table-head-sticky bg-primary text-center">Order No.</th>
                                            <th class="table-head-sticky bg-primary text-center">Style No.</th>
                                            <th class="table-head-sticky bg-primary text-center">Country</th>
                                            <th class="table-head-sticky bg-primary text-center">Color</th>
                                            <th class="table-head-sticky bg-primary text-center">Delivery Date</th>
                                            <th class="table-head-sticky bg-primary text-center">PO Qty</th>
                                            <th class="table-head-sticky bg-primary text-center">Price</th>
                                            <th class="table-head-sticky bg-primary text-center">ELC PO Qty</th>
                                            <th class="table-head-sticky bg-primary text-center">ELC PO Price</th>
                                            <th class="table-head-sticky bg-primary text-center">ELC PO Value</th>
                                            <th class="table-head-sticky bg-primary text-center">

                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!poList.length">
                                            <td colspan="10" class="text-center text-danger">
                                                No Records Found
                                            </td>
                                        </tr>
                                        <tr v-show="poList.length" v-for="(po, i) in poList" :key="i">
                                            <td class="text-center">
                                                {{ i + 1 }}
                                            </td>
                                            <td class="text-left">
                                                {{ po.po_no }}
                                            </td>
                                            <td class="text-left">
                                                {{ po.sc_no }}
                                            </td>
                                            <td class="text-left">
                                                {{ po.order_code }}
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
                                            <td class="text-center">
                                                {{ po.po_qty }}
                                            </td>
                                            <td class="text-right">
                                                {{ po.upx }}
                                            </td>
                                            <td style="width:100px;">
                                                <input type="text" style="width:100px;" @input="calculatePoRow(po,2)" class="form-control text-center" :id="`elc_po_qty_${po.po_id}`" v-model="po.elc_po_qty" />
                                            </td>
                                            <td style="width:100px;">
                                                <input type="text" style="width:100px;" @input="calculatePoRow(po,2)" class="form-control text-right" :id="`elc_po_price_${po.po_id}`" v-model="po.elc_po_price" />
                                            </td>
                                            <td class="text-right" style="width:100px;">
                                                {{ po.elc_po_value }}
                                            </td>
                                            <td class="text-center">
                                                <div class="custom-control custom-checkbox custom-control-inline move-checkbox" style="margin-left: 10px;">
                                                    <input type="checkbox" class="custom-control-input" :id="`po_no_${po.po_id}`" v-model="amend_sc_po_list"
                                                     :value="po.po_id" @change="selectPO()" />
                                                    <label class="custom-control-label" :for="`po_no_${po.po_id}`"></label>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <div class="col-md-6 col-sm-6 px-1 py-0 mr-5"  style="display: flex;justify-content: space-between;">
                                <div class="form-group has-required has-float-label mb-0">
                                    <input type="text" v-model="fields.amends[amend_index].total_value" id="amend_value" style="width:135px;"
                                        class="form-control text-right" readonly placeholder="0.00">
                                    <label for="amend_value">Amend Value</label>
                                </div>
                                <div class="form-group has-required has-float-label mb-0">
                                    <input type="text" v-model="total_selected_value" id="po_value" style="width:135px;"
                                        class="form-control text-right" readonly placeholder="0.00">
                                    <label for="po_value">PO Value</label>
                                </div>

                                <div class="form-group has-required has-float-label mb-0">
                                    <input type="text" :value="(parseFloat(fields.amends[amend_index].total_value) - parseFloat(total_selected_value)).toFixed(2)" id="amend_value" style="width:135px;"
                                        class="form-control text-right" readonly placeholder="0.00">
                                    <label for="amend_value">Remaining Value</label>
                                </div>
                                <div class="form-group has-required has-float-label mb-0">
                                    <input type="text" v-model="total_selected_qty" id="po_value" style="width:135px;"
                                        class="form-control text-right" readonly placeholder="0.00">
                                    <label for="po_value">PO Qty</label>
                                </div>
                            </div>
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="po_modal = false">
                                <i class="las la-times"></i> Close
                            </button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                            :disabled="(parseFloat(fields.amends[amend_index].total_value) - parseFloat(total_selected_value)) >= 0 ? false : true"
                                @click="confirmSelectedPo()">
                                <i class="las la-check"></i> Confirm
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- End :: PO List Modal -->

        <!-- Start :: ELC View -->
        <div id="right_modal_item" v-if="view_dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="view_dialog = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            {{ modalTitle }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3" style="position: relative;">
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
                                        <div class="col-md-12 px-0">
                                            <div class="card" style="z-index: 9 !important;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">
                                                        ELC Information
                                                    </h5>
                                                    <div class="row py-3">
                                                        <table class="table table-borderless">
                                                            <tbody>
                                                                <tr>
                                                                    <td><b>File No.</b></td>
                                                                    <td><b>:</b> {{ viewData.file_no }}</td>
                                                                    <td><b>ELC No.</b></td>
                                                                    <td><b>:</b> {{ viewData.elc_no }}</td>
                                                                    <td><b>ELC Date</b></td>
                                                                    <td><b>:</b> {{ viewData.elc_date }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td><b>Buyer</b></td>
                                                                    <td><b>:</b> {{ viewData.b_shortname }}</td>
                                                                    <td><b>Buyer Bank</b></td>
                                                                    <td><b>:</b> {{ viewData.buyer_bank }}</td>
                                                                    <td><b>Lean Bank</b></td>
                                                                    <td><b>:</b> {{ viewData.lean_bank }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 px-0 pt-2">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">ELC Amend List</h5>
                                                    <h5 class="elc_value_title"><b>ELC Value: ${{ parseFloat(viewData.total_value).toLocaleString('en-US') }}</b></h5>
                                                    <div class="row">
                                                        <div class="col-md-11">
                                                            <ul class="nav nav-pills mb-2 mt-2" id="pills-tab" role="tablist">
                                                                <li v-for="(item, k) in viewData.amends" :key="k" class="nav-item" style="position:relative;margin-right: 20px;">
                                                                    <a @click="amend_index = k;view_po_list = []" data-toggle="tab" class="amend-active-tav nav-link" style="margin-bottom:5px;" role="tab" aria-controls="home" aria-selected="true"
                                                                        :href="'#tab_' + item.amend_no" :class="k === amend_index ? 'active' : ''">
                                                                        <i class="green ace-icon fa fa-list bigger-120"></i>
                                                                        Amend:
                                                                        <span style="font-weight: 600;">{{ item.amend_no }}</span>
                                                                    </a>

                                                                </li>
                                                            </ul>
                                                        </div>
                                                        <div class="col-md-1 text-right" style="display: flex;justify-content: end;align-items: center;">

                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="tabbable">
                                                                <div class="tab-content no-border">
                                                                    <div v-for="(amend, k) in viewData.amends" :key="k" :id="'tab_' + amend.amend_no" class="tab-pane" :class="k === amend_index ? ' in active' : ''">
                                                                        <div class="panel">
                                                                            <div class="panel-body p-0">
                                                                                <div class="row">
                                                                                    <div class="col-md-3 offset-md-9">
                                                                                        <div class="form-group has-required has-float-label">
                                                                                            <label for="elc_value">Amend Value</label>
                                                                                            <input type="text" id="elc_value" class="form-control text-right" readonly v-model="amend.total_value">
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-12 table-responsive">
                                                                                        <table class="table table-bordered table-striped c-table table-sm" cellpadding="0"
                                                                                                cellspacing="0" border="0">
                                                                                                <thead>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary"></th>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary">Sl No.</th>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary">PO No.</th>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary">SC No.</th>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary">SC Issue Date</th>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary">SC Expire Date</th>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary">SC Value</th>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary">Total PO</th>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary">Total PO Qty</th>
                                                                                                    <th style="vertical-align: middle" class="text-center bg-primary">Total PO Value</th>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    <template v-if="Object.values(amend.items).length > 0">
                                                                                                        <tr v-for="(sc, k) in amend.items" :key="k">
                                                                                                            <td class="text-center">
                                                                                                                <button type="button" @click="contractPOList()" :disabled="parseFloat(amend.total_value) > 0 ? false : true" class="btn btn-sm btn-warning"><i class="fa fa-list-ol"></i></button>
                                                                                                            </td>
                                                                                                            <td class="text-center">{{ k+1 }}</td>
                                                                                                            <td class="text-center">{{ sc.sc_no }}</td>
                                                                                                            <td class="text-center">{{sc.sc_date}}</td>
                                                                                                            <td class="text-center">{{sc.close_date}}</td>
                                                                                                            <td class="text-right">${{parseFloat(sc.sc_value).toLocaleString('en-US')}}</td>
                                                                                                            <td class="text-center">{{sc.sc_po.length}}</td>
                                                                                                            <td class="text-center">{{sc.total_po_qty}}</td>
                                                                                                            <td class="text-right">${{parseFloat(sc.total_po_value).toLocaleString('en-US')}}</td>
                                                                                                        </tr>
                                                                                                    </template>
                                                                                                    <template v-else>
                                                                                                        <tr><td colspan="9" class="text-center text-danger">No Data Found</td></tr>
                                                                                                    </template>
                                                                                                    <tr>
                                                                                                        <td colspan="5"><b>Total</b></td>
                                                                                                        <td  class="text-right"><b>${{parseFloat(amend.total_sc_value).toLocaleString('en-US')}}</b></td>
                                                                                                        <td class="text-center"><b>{{amend.total_po}}</b></td>
                                                                                                        <td class="text-center"><b>{{amend.total_qty}}</b></td>
                                                                                                        <td class="text-right"><b>${{parseFloat(amend.total_po_value).toLocaleString('en-US')}}</b></td>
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
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-12 px-0 pt-2" v-if="Object.values(view_po_list).length > 0">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">PO List</h5>
                                                    <div class="row">
                                                        <div class="col-md-12 table-responsive" style="margin-bottom:100px;">
                                                            <table class="table table-bordered m-0 c-table table-sm">
                                                                <thead>
                                                                    <tr class="sticky-head">
                                                                        <th class="bg-primary text-center" width="25px">SL</th>
                                                                        <th class="bg-primary text-center">PO No.</th>
                                                                        <th class="bg-primary text-center">S/C No.</th>
                                                                        <th class="bg-primary text-center">Order No.</th>
                                                                        <th class="bg-primary text-center">Style No.</th>
                                                                        <th class="bg-primary text-center">Country</th>
                                                                        <th class="bg-primary text-center">Color</th>
                                                                        <th class="bg-primary text-center">Delivery Date</th>
                                                                        <th class="bg-primary text-center">PO Qty</th>
                                                                        <th class="bg-primary text-center">Price</th>
                                                                        <th class="bg-primary text-center">ELC PO Qty</th>
                                                                        <th class="bg-primary text-center">ELC PO Price</th>
                                                                        <th class="bg-primary text-center">ELC PO Value</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-show="!Object.values(view_po_list).length">
                                                                        <td colspan="9" class="text-center text-danger">
                                                                            No Records Found
                                                                        </td>
                                                                    </tr>
                                                                    <tr v-show="Object.values(view_po_list).length" v-for="(po, i) in Object.values(view_po_list)" :key="i">
                                                                        <td class="text-center">{{ i + 1 }}</td>
                                                                        <td class="text-left">{{ po.po_no }}</td>
                                                                        <td class="text-left">{{ po.sc_no }}</td>
                                                                        <td class="text-left">{{ po.order_code }}</td>
                                                                        <td class="text-left">{{ po.stl_no }}</td>
                                                                        <td class="text-center">{{ po.cnt_name }}</td>
                                                                        <td class="text-center">{{ po.clr_name }}</td>
                                                                        <td class="text-center">{{ po.fob_date }}</td>
                                                                        <td class="text-center">{{ po.po_qty }}</td>
                                                                        <td class="text-right">{{ po.upx }}</td>
                                                                        <td style="width:100px;">{{ po.elc_po_qty }}</td>
                                                                        <td style="width:100px;">{{ po.elc_po_price }}</td>
                                                                        <td class="text-right" style="width:100px;">{{ po.elc_po_value }}</td>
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
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="view_dialog = false"><i class="las la-times"></i> Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: ELC Amend -->
        <ElcForwarding v-if="lcForwardingModal" :item="elcData" @hideModal="lcForwardingModal = false" />
    </div>

    <!-- /.page-content -->
</template>

<script>
import ElcForwarding from "./ElcForwarding.vue";
export default {
    name: "ELC",
    components: {
        ElcForwarding
    },
    data() {
        return {
            loader: false,
            sc_loader: false,
            lcForwardingModal:false,
            po_loader: false,
            btnloader: false,
            modalType: "Add",
            modalTitle: "",
            dialog: false,
            view_dialog: false,
            contract_modal: false,
            po_modal: false,
            searchValue: "",
            poSearchValue: "",
            files:[],
            sc_list:[],
            buyer_bank_branches:[],
            lean_bank_branches:[],
            fields: {},
            editIndex:"",
            amend_index:0,
            errors:{},
            amend_sc_list:[],
            isCheckAll:false,
            isPOCheckAll:false,
            viewData:{},
            amend_sc_index:'',
            amend_sc_po_list:[],
            sc_po_list:[],
            elc_invoice_po_list:[],
            total_selected_value:0,
            total_selected_qty:0,
            view_po_list:[],
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/export/elc-list",
            options: {
                loader: false,
                title: "Custom Datatable",
                responseData: [],
                columns: [
                    {
                        title: "SL",
                        type: "sl",
                        isVisible: true,
                        orderable: false,
                    },
                    {
                        title: "File No.",
                        type: "text",
                        key: "file_no",
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "b_shortname",
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: "ELC No.",
                        type: "text",
                        key: "elc_no",
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: "ELC Date",
                        type: "text",
                        key: "elc_date",
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: "Expiry Date",
                        type: "text",
                        key: "expiry_date",
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: "Last Shipment Date",
                        type: "text",
                        key: "lsd",
                        isVisible: true,
                        orderable: true,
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
                        title: "ELC Value",
                        type: "text",
                        key: "total_value",
                        isVisible: true,
                        orderable: true,
                    },

                    {
                        title: "Buyer Bank",
                        type: "text",
                        key: "buyer_bank",
                        isVisible: true,
                        orderable: false,
                    },
                    {
                        title: "Negotiating Bank",
                        type: "text",
                        key: "lean_bank",
                        isVisible: true,
                        orderable: false,
                    },

                    {
                        title: "Action",
                        type: "action",
                        key: "actions",
                        isVisible: true,
                        orderable: false,
                        componentName: "action-button",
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
                    csv: "/commercial/export/elc-list?type=csv",
                    excel: "/commercial/export/elc-list?type=excel",
                    pdf: "/commercial/export/elc-list?type=pdf",
                    print: "/commercial/export/elc-list?type=print",
                },
                filter: {
                    file_id: "",
                    buyer_id: "",
                    code: "",
                    lc_code: "",
                    sc_id: "",
                    last_shipment_date_from: "",
                    last_shipment_date_to: "",
                    expiry_date_from: "",
                    expiry_date_to: "",
                    file_closing_status: "",
                },
            },
            elcData:{}
        };
    },
    props: ["attributes"],
    mounted() {
        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show", function (e) {
                e.stopPropagation();
            });

            $(document).on("contextmenu", "#app-table tr", function (event) {
                return false;
            });

            $(document).on("click", "body", function (event) {
                if (event.target.id !== "open-dropdown") {
                    $("#open-dropdown").removeClass("show");
                }
            });

            $(document).on("contextmenu", "#app-table tr", function (e) {
                let htmldata = $(this).find(".dropdown-menu-right").html();
                $("#open-dropdown").html(htmldata);
                $("#open-dropdown").css({ left: e.pageX - 40, top: e.pageY - 300 });
                $("#open-dropdown").toggleClass("show");
            });
        });
        this.getListData();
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

        "options.filter.last_shipment_date_to": function () {

            if (this.options.filter.last_shipment_date_from && this.options.filter.last_shipment_date_to) {
                if (Date.parse(this.options.filter.last_shipment_date_from) > Date.parse(this.options.filter.last_shipment_date_to)) {
                    $.notify("The last shipment to date must be greater than or equal from date", "error");
                    this.options.filter.last_shipment_date_to = this.options.filter.last_shipment_date_from;
                } else {
                    this.getListData();
                }
            }
        },

        "options.filter.expiry_date_to": function () {
            if (this.options.filter.expiry_date_from && this.options.filter.expiry_date_to) {
                if (Date.parse(this.options.filter.expiry_date_from) > Date.parse(this.options.filter.expiry_date_to)) {
                    $.notify("The expiry to date must be greater than or equal from date", "error");
                    this.options.filter.expiry_date_to = this.options.filter.expiry_date_from;
                } else {
                    this.getListData();
                }
            }
        },
    },

    created() {

    },
    computed: {
        poList() {
            let resultArray = this.sc_po_list;
            if (this.poSearchValue != "" && this.poSearchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.po_no
                            ?.toLowerCase()
                            .includes(this.poSearchValue.toLowerCase().trim()) ||
                        item.order_code
                            ?.toLowerCase()
                            .includes(this.poSearchValue.toLowerCase().trim()) ||
                        item.cnt_name
                            ?.toLowerCase()
                            .includes(this.poSearchValue.toLowerCase().trim()) ||
                        item.stl_no
                            ?.toLowerCase()
                            .includes(this.poSearchValue.toLowerCase().trim()) ||
                        item.clr_name
                            ?.toLowerCase()
                            .includes(this.poSearchValue.toLowerCase().trim()) ||
                        item.fob_date
                            ?.toLowerCase()
                            .includes(this.poSearchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        },
        totalELCValue() {
            this.fields.total_value = parseFloat(this.fields.amends.reduce((total, {total_value}) => parseFloat(total) + parseFloat(total_value), 0)).toFixed(2);
            return this.fields.total_value;
        },
        queryString() {
            // Merge the request and filter options
            const params = new URLSearchParams({
            ...this.options.request,
            ...this.options.filter
            });

            return params.toString(); // Generate query string
        }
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
                $("#open-dropdown-" + row_index).css({ left: e.pageX - 40, top: e.pageY - 300 });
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
        onSearchFile(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/export/elc-file-list/${search}`)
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
        getContractList()
        {
            if(this.fields.file_id)
            {
                this.sc_list = [];
                axios.get(`/commercial/export/elc-contract-list/${this.fields.file_id}`)
                    .then((response) => {
                        this.sc_list = Object.values(response.data);
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }else{
                $.notify('Please select file first','error');
            }

        },
        contractPOList()
        {
            if(this.fields.sc_id.length)
            {
                this.poSearchValue= "";
                this.po_loader = true;
                this.sc_po_list = [];
                this.amend_sc_po_list = [];
                this.isPOCheckAll = false;
                this.po_modal = true;
                // this.amend_sc_index = index;
                this.total_selected_value = 0;
                this.total_selected_qty = 0;
                axios.post(`/commercial/export/elc-contract-po-list`,{
                    sc_id:this.fields.sc_id,elc_id:this.fields.id,elc_amend_id:this.fields.amends[this.amend_index].id})
                    .then((response) => {

                        this.sc_po_list = Object.values(response.data);
                        this.amend_sc_po_list =  this.fields.amends[this.amend_index].items.length > 0 ?  this.fields.amends[this.amend_index].items.map(po => po.po_id) : [];
                        if(this.fields.amends[this.amend_index].items.length === 0)
                        {
                            this.amend_sc_po_list = this.sc_po_list.filter(po => parseInt(po.elc_id) === parseInt(this.fields.id) && parseInt(po.amend_id) === parseInt(this.fields.amends[this.amend_index].id)).map(po => po.po_id);
                        }
                        // if (this.sc_po_list.length === this.amend_sc_po_list.length) {
                        //     this.isPOCheckAll = true;
                        // }
                        this.po_loader = false;
                        this.calculateSelectedPOValue();
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }else{
                $.notify('Please select S/C','error');
            }


        },

        selectAllPO() {
            this.isPOCheckAll = !this.isPOCheckAll;
            this.amend_sc_po_list = [];
            if (this.poList.length > 0 && this.isPOCheckAll === true) {
                Object.values(this.poList).forEach((po) => {
                    this.amend_sc_po_list.push(po.po_id);
                });
            }
        },
        selectPO() {
            if (this.poList.length === this.amend_sc_po_list.length) {
                this.isCheckAll = true;
            }else {
                this.isCheckAll = false;
            }
            this.calculateSelectedPOValue();
        },

        calculatePoRow(po,type)
        {
            if(parseInt(this.fields.buyer_id) === 51)
            {
                let elc_po_value = ((po.elc_po_qty > 0 ? parseFloat(po.elc_po_qty) : 0) * (po.elc_po_price > 0 ? parseFloat(po.elc_po_price) : 0));
                po.elc_po_value = (elc_po_value - (elc_po_value * 0.07)).toFixed(2);
            }else{
                po.elc_po_value = ((po.elc_po_qty > 0 ? parseFloat(po.elc_po_qty) : 0) * (po.elc_po_price > 0 ? parseFloat(po.elc_po_price) : 0)).toFixed(2);
            }
            if(type === 1)
            {
                this.calculate_amend_data();
            }else{
                this.calculateSelectedPOValue();
            }

        },
        calculateSelectedPOValue()
        {
            let total_value = 0;
            let total_qty = 0;
            if (this.amend_sc_po_list.length > 0) {
                Object.values(this.sc_po_list).forEach((item) => {
                    if(this.amend_sc_po_list.includes(item.po_id))
                    {
                        total_value += parseFloat(item.elc_po_value);
                        total_qty += parseFloat(item.elc_po_qty);
                    }
                });
            }
            this.total_selected_value = parseFloat(total_value).toFixed(2);
            this.total_selected_qty = parseInt(total_qty);
        },
        removePO(amend,k)
        {
            amend.items.splice(k,1);
            this.calculate_amend_data();
        },
        calculate_amend_data()
        {
            this.fields.amends[this.amend_index].total_po_qty = parseFloat(this.fields.amends[this.amend_index].items.reduce((total, {elc_po_qty}) => parseInt(total) + parseInt(elc_po_qty), 0)).toFixed(2);
            this.fields.amends[this.amend_index].total_po_value = parseFloat(this.fields.amends[this.amend_index].items.reduce((total, {elc_po_value}) => parseFloat(total) + parseFloat(elc_po_value), 0)).toFixed(2);
        },
        confirmSelectedPo()
        {
            let total_qty = 0;
            let total_value = 0;
            this.fields.amends[this.amend_index].items = [];
            if (this.amend_sc_po_list.length > 0) {
                Object.values(this.sc_po_list).forEach((po) => {
                    if(this.amend_sc_po_list.includes(po.po_id))
                    {
                        this.fields.amends[this.amend_index].items.push(po);
                        total_qty += parseInt(po.elc_po_qty);
                        total_value += parseFloat(po.elc_po_value);
                    }
                });

            }
            this.fields.amends[this.amend_index].total_po_qty = parseInt(total_qty);
            this.fields.amends[this.amend_index].total_po_value = parseFloat(total_value).toFixed(2);
            this.po_modal = false;
        },

        bankToBranch(data,condition){
            axios.get('/commercial/export/sales_contract/branch/'+data)
                .then((response) => {

                    if(condition==1){
                        this.buyer_bank_branches=response.data;
                        // this.fields.buyer_bank_branch_id='';
                    }else{
                        this.lean_bank_branches=response.data;
                        // this.fields.lean_bank_branch_id='';
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },

        addMoreAmend(){
            let amend = 0;
            if(this.fields.amends.length > 0)
            {
                amend = parseInt(this.fields.amends[this.fields.amends.length - 1].amend_no) + 1;
            }
            this.amend_index = this.fields.amends.length;
            this.fields.amends.push({
                id:"",
                amend_no: amend,
                items:[],
                total_po:0,
                total_po_qty:0,
                total_po_value:0,
                total_value:0,
                // total_sc_value:0,
            });
        },
        removeAmend(index){
            this.fields.amends.splice(index, 1);
            this.amend_index = 0;
        },
        addItem()
        {
            this.searchValue= "";
            this.poSearchValue= "";
            this.btnloader = false;
            this.sc_list = [];
            this.files = [];
            this.amend_sc_list=[];
            this.isCheckAll=false;
            this.viewData = {};
            this.view_po_list = [];
            this.fields = {
                id:"",
                file_id: "",
                file_no: "",
                buyer_id: '',
                buyer: '',
                buyer_bank_id: '',
                buyer_bank_branch_id: '',
                lean_bank_id: '',
                lean_bank_branch_id: '',
                sc_id:[],
                elc_no:'',
                elc_date:'',
                expiry_date:'',
                lsd:'',
                total_value:0,
                amends:[{
                    id:"",
                    amend_no:0,
                    items:[],
                    total_po:0,
                    total_po_qty:0,
                    total_po_value:0,
                    total_value:0,
                }],
            };
            this.dialog = true;
            this.modalType = "Add";
            this.modalTitle = `Add ELC`;
            this.errors = {};
            this.loader = false;
        },

        editItem(data, k) {

            this.searchValue= "";
            this.poSearchValue= "";
            this.btnloader = false;
            this.loader = true;
            this.dialog = true;
            this.modalType = "Edit";
            this.modalTitle = `Edit ELC ${data.elc_no} Data`;
            this.errors = {};
            this.viewData = {};
            this.editIndex = k;
            this.sc_list = [];
            this.files = [{id:data.file_id,file_no:data.file_no}];
            this.amend_sc_list=[];
            this.view_po_list = [];
            this.isCheckAll=false;
            this.isPOCheckAll=false;
            this.buyer_bank_branches=[];
            this.lean_bank_branches=[];
            this.amend_index=0;
            this.amend_sc_index='';
            this.amend_sc_po_list=[];
            this.sc_po_list=[];
            this.elc_invoice_po_list=[];
            this.bankToBranch(data.buyer_bank_id,1);
            this.bankToBranch(data.lean_bank_id,2);
            this.fields = {
                id:data.id,
                file_id: data.file_id,
                file_no: data.file_no,
                buyer_id: data.buyer_id,
                buyer: data.b_shortname,
                buyer_bank_id: data.buyer_bank_id,
                buyer_bank_branch_id: parseInt(data.buyer_bank_branch_id),
                lean_bank_id: data.lean_bank_id,
                lean_bank_branch_id: parseInt(data.lean_bank_branch_id),
                elc_no:data.elc_no,
                elc_date:data.elc_date,
                expiry_date:data.expiry_date,
                lsd:data.lsd,
                total_value:data.total_value,
                sc_id: [],
                amends:[],
            };
            this.getContractList();
            try {
                axios.get("/commercial/export/elc/" + data.id).then((response) => {
                    this.loader = false;
                    if(response.data.type === 'success')
                    {
                        this.fields.sc_id = response.data.master.sc_id;
                        this.fields.amends = response.data.master.amends;
                    }else{
                        $.notify(response.data.message,response.data.type);
                    }
                });

            } catch (e) {
                console.log(e);
            }
        },
        viewItem(data) {
            this.loader = true;
            this.view_dialog = true;
            this.modalType = "VIew";
            this.modalTitle = `ELC ${data.elc_no} Data`;
            this.viewData = {};
            this.fields = {};
            this.view_po_list = [];
            try {
                axios.get("/commercial/export/elc/" + data.id).then((response) => {
                    if(response.data.type === 'success')
                    {
                        this.viewData = response.data.master;
                        this.loader = false;
                    }
                });
            } catch (e) {
                console.log(e);
            }
        },
        save() {
            if(!this.fields.file_id)
            {
                $.notify('File No. is required!','error');
            }else if(!this.fields.buyer_id)
            {
                $.notify('Buyer is requried!','error');
            }else if(!this.fields.elc_no)
            {
                $.notify('ELC No. is requried!','error');
            }else if(!this.fields.elc_date)
            {
                $.notify('ELC date is requried!','error');
            }else if(!this.fields.buyer_bank_id)
            {
                $.notify('Buyer bank is requried!','error');
            }else if(!this.fields.buyer_bank_branch_id)
            {
                $.notify('Buyer bank branch is requried!','error');
            }else if(!this.fields.lean_bank_id)
            {
                $.notify('Lean bank is requried!','error');
            }else if(!this.fields.lean_bank_branch_id)
            {
                $.notify('Lean bank branch is requried!','error');
            }else if(!this.fields.total_value)
            {
                $.notify('ELC total value is requried!','error');
            }else{
                let counter = 0;
                this.fields.amends.forEach((amend)=> {
                    if(!amend.total_value || parseFloat(amend.total_value) <= 0)
                    {
                        counter++;
                        $.notify(`Amend ${amend.amend_no} value is required and greater than zero`,'error');
                    }
                })
                if(counter === 0){
                    try {
                        this.btnloader = true;
                        axios
                        .post("/commercial/export/elc", this.fields)
                        .then((response) => {
                            $.notify(response.data.message, response.data.type);
                            this.btnloader = false;
                            if (response.data.type === "success") {
                                this.getListData();
                                this.dialog = false;
                            }
                        });
                    } catch (e) {
                        console.log(e);
                    }
                }

            }
        },
        update() {
            if(!this.fields.file_id)
            {
                $.notify('File No. is required!','error');
            }else if(!this.fields.buyer_id)
            {
                $.notify('Buyer is requried!','error');
            }else if(!this.fields.elc_no)
            {
                $.notify('ELC No. is requried!','error');
            }else if(!this.fields.elc_date)
            {
                $.notify('ELC date is requried!','error');
            }else if(!this.fields.buyer_bank_id)
            {
                $.notify('Buyer bank is requried!','error');
            }else if(!this.fields.buyer_bank_branch_id)
            {
                $.notify('Buyer bank branch is requried!','error');
            }else if(!this.fields.lean_bank_id)
            {
                $.notify('Lean bank is requried!','error');
            }else if(!this.fields.lean_bank_branch_id)
            {
                $.notify('Lean bank branch is requried!','error');
            }else if(!this.fields.expiry_date)
            {
                $.notify('ELC expiry date is requried!','error');
            }else if(!this.fields.lsd)
            {
                $.notify('ELC last shipment date is requried!','error');
            }else if(!this.fields.total_value)
            {
                $.notify('ELC total value is requried!','error');
            }else{
                let counter = 0;
                this.fields.amends.forEach((amend)=> {
                    if(!amend.total_value || parseFloat(amend.total_value) <= 0)
                    {
                        counter++;
                        $.notify(`Amend ${amend.amend_no} value is required and greater than zero`,'error');
                    }
                })
                if(counter === 0){
                    try {
                        this.btnloader = true;
                        axios
                        .put("/commercial/export/elc/"+this.fields.id, this.fields)
                        .then((response) => {
                            $.notify(response.data.message, response.data.type);
                            this.btnloader = false;
                            if (response.data.type === "success") {
                                this.getListData();
                                this.editIndex = '';
                                this.dialog = false;
                            }
                        });
                    } catch (e) {
                        console.log(e);
                    }
                }
            }
        },
        showElcScPOList(amend_id,sc_id)
        {
            this.view_po_list = [];
            try {
                axios.get(`/commercial/export/elc-amend-po-list?amend_id=${amend_id}&sc_id=${sc_id}`).then((response) => {
                    if(response.data.status === 'success')
                    {
                        this.view_po_list = response.data.master;
                    }
                });
            } catch (e) {
                console.log(e);
            }
        },

        elcForwardingReport(item)
        {
            this.elcData = item;
            this.lcForwardingModal = true;
        }
    },
};
</script>

<style scoped>
.sticky-head{
    position: sticky;
    top: 0 !important;
    z-index: 999 !important;
}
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

    .c-table td {
        white-space: nowrap;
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
        left: -60px !important;
    }

    /*Scrollable and fixed column table*/
    .table-container {
        width: 100%;
        height: 550px;
        overflow: scroll;
    }

    table th,
    table td {
        white-space: nowrap;
    }

    #app-table tr th:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 11;
        /* background: #089bab; */
    }

    #app-table td:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 10;
        background: #fff;
    }

    table tr th {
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
    .custom-control-input:checked~.custom-control-label::before{
        border-color: #ff6a00 !important;
        background-color: #ff6a00 !important;
    }
    .elc_value_title{
        position: absolute;
        top: -13px;
        right: 15px;
        background: white;
        padding: 0px 5px 5px 5px;
        font-weight: 500;
        border: 1px solid #eee;
    }
    .table-head-sticky {
        position: sticky;
        top: 0px;
        z-index: 10;
        background: #089bab;
    }
    .sticky-search {
        position: sticky;
        top: 63px;
        z-index: 15;
        background:#fff;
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

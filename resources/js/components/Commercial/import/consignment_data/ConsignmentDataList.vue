<template>
    <div>
        <div class="panel panel-info">
            <div class="panel-body">
                <!--                <app-datatable :options="options" :dialog="dialog" :selectedItemForSubmission="selectedItemForSubmission"/>-->

                <div>
                    <div class="row">
                        <div class="col-md-12 px-1">
                            <a class="btn btn-primary btn-sm float-right" :href="`entry`"
                                style="position: absolute; right: 10px; top: -60px;">
                                <i class="las la-plus-circle"></i> Add New
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to File No..."
                                    v-model.lazy="options.filter.file_no" />
                                <label for="buyer">File No</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to Ilc No..."
                                    v-model.lazy="options.filter.ilc_no" />
                                <label for="buyer">Ilc No</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to Type..."
                                    v-model.lazy="options.filter.type" />
                                <label for="buyer">Type</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <!--                            <div class="form-group m-0 has-float-label select-search-group">-->
                            <!--                                <input class="form-control float-right" type="text" placeholder="Type to Ship Mode..."-->
                            <!--                                       v-model.lazy="options.filter.ship_mode" />-->
                            <!--                                <label for="buyer">Ship Mode</label>-->
                            <!--                            </div>-->
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.ship_mode" :options="ship_modes"
                                    label="shipping_mode_name" :reduce="ship_mode => ship_mode.id" id="ship_mode"
                                    placeholder="Type to ship mode ...">
                                    <template slot="no-options">
                                        Type to search ship mode ...
                                    </template>
                                </v-select>
                                <label for="ship_mode">Ship Mode</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to S.G Invoice No..."
                                    v-model.lazy="options.filter.sg_invoice_no" />
                                <label for="buyer">S.G Invoice No</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to Invoice No..."
                                    v-model.lazy="options.filter.invoice_no" />
                                <label for="buyer">Invoice No</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to BL No..."
                                    v-model.lazy="options.filter.bl_no" />
                                <label for="buyer">BL No</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="text" placeholder="Type to House BL No..."
                                    v-model.lazy="options.filter.house_bl" />
                                <label for="buyer">House BL No</label>
                            </div>
                        </div>


                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="date" placeholder="Type to BL Date..."
                                    v-model.lazy="options.filter.bl_date" />
                                <label for="buyer">BL Date</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="number" placeholder="Type to Pkg..."
                                    v-model.lazy="options.filter.pkg" />
                                <label for="buyer">Pkg</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" step="0.01" type="number"
                                    placeholder="Type to Value..." v-model.lazy="options.filter.value" />
                                <label for="buyer">Value</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="date"
                                    placeholder="Type to Bill Of Entry Sub Date..."
                                    v-model.lazy="options.filter.bill_of_entry_sub_date" />
                                <label for="buyer">Bill Of Entry Sub Date</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control float-right" type="date" placeholder="Type to Delivery Date..."
                                    v-model.lazy="options.filter.delivery_date" />
                                <label for="buyer">Delivery Date</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <!--                            <div class="form-group m-0 has-float-label select-search-group">-->
                            <!--                                <input class="form-control float-right" type="text" placeholder="Type to Supplier..."-->
                            <!--                                       v-model.lazy="options.filter.supplier" />-->
                            <!--                                <label for="buyer">Supplier</label>-->
                            <!--                            </div>-->
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.supplier" :options="suppliers" label="sup_name"
                                    :reduce="supplier => supplier.sup_id" id="supplier_id"
                                    placeholder="Type to supplier ...">
                                    <template slot="no-options">
                                        Type to search supplier ...
                                    </template>
                                </v-select>
                                <label for="supplier_id">Supplier</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label">                                
                                <label><input type="checkbox" v-model="options.filter.packing_status"> Show Packing Pending</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-7">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button"
                                    class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{
                                        checkPerPage !== '' ? checkPerPage : options.request.per_page
                                    }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                        :key="show_per_page_index" class="dropdown-item"
                                        @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <div class="btn-group column-hide-show" role="group">
                                <button id="per-page-dropdown" type="button"
                                    class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="lar la-eye-slash"></i>
                                </button>
                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1"
                                    style="padding: 25px">
                                    <div class="dropdown-item">
                                        <h6 class="bold">
                                            You can show or hide your specific column
                                        </h6>
                                    </div>
                                    <hr>
                                    <div class="dropdown-item scroll">
                                        <div class="row pt-2">
                                            <div class="col-12 d-flex justify-content-between"
                                                v-for="(column, column_index) in options.columns" :key="column_index"
                                                style="padding-bottom: 0px; padding-top: 3px">
                                                <h6>{{ column.title }}</h6>
                                                <div
                                                    class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                    <input type="checkbox"
                                                        class="custom-control-input bg-primary float-right"
                                                        @change="column.isVisible = !column.isVisible" :id="column_index"
                                                        :checked="column.isVisible">
                                                    <label class="custom-control-label" style="min-width: 0px;"
                                                        :for="column_index"></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="dropdown-item">
                                        <button class="btn btn-sm btn-default float-right" type="button"
                                            @click="resetColumnHide">Clear
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <template v-for="(export_info, export_index) in Object.keys(options.exports)">
                                <a href="javascript:void(0)" v-if="export_info === 'csv'"
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-success btn-sm rounded-pill mr-1">{{
                                        export_info.toUpperCase()
                                    }}</a>

                                <a href="javascript:void(0)" v-else-if="export_info === 'excel'"
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-warning btn-sm rounded-pill mr-1">{{
                                        export_info.toUpperCase()
                                    }}</a>

                                <a href="javascript:void(0)" v-else-if="export_info === 'pdf'"
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-primary btn-sm rounded-pill mr-1">{{
                                        export_info.toUpperCase()
                                    }}</a>

                                <a href="javascript:void(0)" v-else-if="export_info === 'print'"
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-secondary btn-sm rounded-pill mr-1">{{
                                        export_info.toUpperCase()
                                    }}</a>

                                <a href="javascript:void(0)" v-else
                                    @click="exportData(options.exports[export_info], export_info)"
                                    class="btn btn-outline-dark btn-sm rounded-pill mr-1">{{ export_info.toUpperCase()
                                    }}</a>
                            </template>
                            <a href="javascript:void(0)" @click.prevent="refreshTable"
                                class="btn btn-primary btn-sm rounded-pill mr-1">
                                <i class="la la-refresh"></i> Refresh
                            </a>
                            <a href="javascript:void(0)" @click.prevent="lcr_checkbox_enabled = !lcr_checkbox_enabled"
                                class="btn btn-sm rounded-pill mr-1" :class="!lcr_checkbox_enabled ? 'btn-info' : 'btn-danger'">
                                <i class="la la-refresh"></i> {{ !lcr_checkbox_enabled ? 'Enable LCR' : 'Disable LCR' }}
                            </a>
                            <a v-if="lcr_checkbox_enabled" href="javascript:void(0)" @click.prevent="downloadLCR"
                                class="btn btn-success btn-sm rounded-pill mr-1">
                                <i class="la la-refresh"></i> Download LCR
                            </a>
                            <a href="javascript:void(0)" @click.prevent="marine_policy_checkbox_enabled = !marine_policy_checkbox_enabled"
                                class="btn btn-sm rounded-pill mr-1" :class="marine_policy_checkbox_enabled ? 'btn-outline-danger' : 'btn-outline-success'">
                                <i class="fa" :class="marine_policy_checkbox_enabled ? 'fa-toggle-off' : 'fa-toggle-on'"></i> {{ marine_policy_checkbox_enabled ? 'Disable Marine Policy' : 'Enable Marine Policy' }}
                            </a>



                        </div>
                        <div class="col-sm-12 col-md-5 d-flex justify-content-end">
                            <div class="d-flex">
                                <div class="form-group has-float-label" v-if="marine_policy_checkbox_enabled">
                                    <input type="date" v-model="options.filter.from_doc_entry_date" id="from_policy_date" class="form-control">
                                    <label for="from_policy_date">From Date</label>
                                </div>
                                <div class="form-group has-float-label mx-3" v-if="marine_policy_checkbox_enabled">
                                    <input type="date" v-model="options.filter.to_doc_entry_date" id="to_policy_date" class="form-control">
                                    <label for="to_policy_date">To Date</label>
                                </div>
                                <div class="form-group has-float-label mr-3">
                                    <button type="button" class="btn btn-sm btn-outline-primary" :disabled="btnDisable || marince_policy_checked_list.length === 0" @click="sendMail()"><i class="fa" :class="btnLoader ? 'fa-spinner fa-spin' : 'fa-paper-plane-o'"></i>Send</button>
                                </div>
                            </div>
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input clearable"
                                    v-model.lazy="options.request.search" autofocus placeholder="Type here to search...">
                                <!--<span class="fa fa-times form-control-clear"></span>-->
                            </div>
                        </div>
                    </div>
                    <template>
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="table-container">
                                    <table class="table table-striped table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th v-if="lcr_checkbox_enabled || marine_policy_checkbox_enabled">&nbsp;</th>
                                                <th class="text-center table-title"
                                                    v-for="(column, index) in options.columns" v-if="column.isVisible"

                                                    :key="index">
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
                                                            &#8593;
                                                            &#8595;
                                                        </span>
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- <loader v-if="options.loader" :columns="options.columns" /> -->
                                            <tr v-if="options.loader">
                                                <td :colspan="options.columns.length ">
                                                    <div>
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
                                                </td>
                                            </tr>
                                            <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index"
                                                :class="row.delivery ? 'consignment-delivery-date' : ''"
                                                @dblclick="goEdit(row)">

                                                <td v-if="lcr_checkbox_enabled">
                                                    <input type="checkbox" name="consignment[]" :id="`consignment_${row_index}`" v-model="row.checked">
                                                </td>
                                                <td v-if="marine_policy_checkbox_enabled">
                                                    <!-- <div class="chiller_cb"> -->
                                                        <input v-if="row.lc_status === 'Foreign' && parseInt(row.policy_mail_status) !== 1" :id="`marince_policy_${row_index}`" type="checkbox" :value="row.id" v-model="marince_policy_checked_list">
                                                        <!-- <label  :for="`marince_policy_${row_index}`"></label>
                                                        <span></span>
                                                    </div> -->
                                                </td>

                                                <template v-for="(column, column_index) in options.columns">
                                                    <template v-if="column.type === 'action'">

                                                        <td class="text-center" v-if="column.isVisible" :key="column_index">

                                                            <template v-if="column.type === 'sl'">
                                                                {{ (parseInt(row_index) + parseInt(1)) }}
                                                            </template>
                                                            <template v-else-if="column.type === 'text'">
                                                                <label v-if="column.key === 'packing_status'">
                                                                    <span class="badge badge-success" v-if="parseInt(row[column.key]) == 2">Completed</span>
                                                                    <span class="badge badge-warning" v-else-if="parseInt(row[column.key]) == 1">Draft</span>
                                                                    <span class="badge badge-danger" v-else-if="parseInt(row[column.key]) == 0">No</span>
                                                                </label>
                                                                <span v-else>{{ row[column.key] }}</span>
                                                            </template>
                                                            <template v-else-if="column.type === 'link'">
                                                                <a :href="column.url">{{ row[column.key] }}</a>
                                                            </template>
                                                            <template v-else-if="column.type === 'object'">
                                                                {{ column.modifier(row[column.key], row) }}
                                                            </template>
                                                            <template v-else-if="column.type === 'component'">
                                                                <component :is="column.componentName" :value="row[column.key]" />
                                                            </template>
                                                            <template v-else-if="column.type === 'action'">
                                                                <center>
                                                                    <div class="btn-group">
                                                                        <a type="button" data-toggle="dropdown"
                                                                            aria-haspopup="true" aria-expanded="true"
                                                                            title="Action" @click.prevent="closeAction">
                                                                            <i
                                                                                class="las la-cog icon-action action-icon-group"></i>
                                                                        </a>
                                                                        <div class="dropdown-menu dropdown-button-menu">
                                                                            <!-- <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip" data-placement="top"
                                                                                title="MCon Dispatch" v-if="row.delivery && parseInt(row.btb_type) === 7" :href="`/commercial/import/local_chalan/dispatch/${row.id}`"><i
                                                                                    class="ace-icon fa fa-eye bigger-120"></i>
                                                                                <span class="text-black">Dispatch</span> </a> -->
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Consignment View"
                                                                                :href="row[column.key].view.url"><i
                                                                                    class="ace-icon fa fa-eye bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].view.name }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Consignment Edit"
                                                                                @click="goEdit(row)"><i
                                                                                    class="ace-icon fa fa-pencil bigger-12"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].edit.name }}</span>
                                                                            </a>

                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Consignment on High Seas"
                                                                                :href="row[column.key].consignment_on_high_seas.url">
                                                                                <i
                                                                                    class="btn btn-xs btn-success text-white ace-icon fa fa-pencil bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].consignment_on_high_seas.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                :title="row.vsl_berth ? 'Consignment on Port' : 'Insert vsl berth first'"
                                                                                :href="row.vsl_berth ? row[column.key].consignment_on_port.url : '#'">
                                                                                <i class="btn btn-xs  text-white ace-icon fa fa-pencil bigger-120"
                                                                                    :class="row.vsl_berth ? 'btn-primary' : 'btn-secondary'"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].consignment_on_port.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="High Seas/Port View"
                                                                                :href="row[column.key].high_seas_port_view.url">
                                                                                <i
                                                                                    class="btn btn-xs btn-warning text-white ace-icon fa fa-eye bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].high_seas_port_view.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Original Document Latter"
                                                                                @click="viewOriginalDocument(row)"><i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].original_document.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="LTR" @click="viewLtrDocument(row)"><i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].ltr.name }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                :title="row.cnf_agent_child_id && row.document_dsp ? 'C&F Forwarding Latter' : 'Insert C&F agent and dispatch DT first'"
                                                                                @click="viewCFForwardingDocument(row)"><i
                                                                                    class="fa fa-file bigger-120"
                                                                                    :class="row.cnf_agent_child_id && row.document_dsp ? 'text-warning' : 'text-muted'"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].c_and_f_forwarding_document.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Original Document Latter"
                                                                                @click="viewFreightCertificateDocument(row)"><i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].freight_certificate.name
                                                                                }}</span>
                                                                            </a>

                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Shipping Guarantee Latter"
                                                                                @click="viewShippingGuarantee(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].shipping_grantee.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Indemnity Bonds Latter"
                                                                                @click="viewIndemnityBonds(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].indemnity_bonds.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Submission of Bank Guarantee"
                                                                                @click="dialog = true; selectedItemForSubmission = row">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].submission_of_bank_guarantee.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Indemnity for Shipping Guarantee"
                                                                                @click="viewIndemnityForShippingGuarantee(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].indemnity_for_shipping_guarantee.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Inspection Certificate"
                                                                                @click="viewInspectionCertificate(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].inspection_certificate.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Freight Charges Certificate"
                                                                                @click="viewFreightchargesCertificate(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].freight_charges_certificate.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Assessment
                                                            Purpose Latter" @click="viewAssessmentPurpose(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].assesment_purpose.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button" v-if="row.status == '1'"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Consignment Edit Unlock"
                                                                                @click="editOptionUnlock(row)"><i
                                                                                    class="ace-icon fa fa-lock bigger-12"></i>
                                                                                <span class="text-black">Unlock</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                v-if="permission.packing_entry && row.status == '1' && row.store_receive_status == '0' && (row.btb_item == 'FAB' || row.btb_item == 'FAB & ACC')"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Packing Entry"
                                                                                @click="packing_entry(row)"><i
                                                                                    class="ace-icon fa fa-bars bigger-12"></i>
                                                                                <span class="text-black">Packing
                                                                                    Entry</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                v-if="permission.carton_entry && row.status == '1' && row.store_receive_status == '0' && (row.btb_item == 'ACC' || row.btb_item == 'FAB & ACC')"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Carton Entry"
                                                                                @click="carton_entry(row)"><i
                                                                                    class="ace-icon fa fa-bars bigger-12"></i>
                                                                                <span class="text-black">Carton
                                                                                    Entry</span>
                                                                            </a>

                                                                        </div>
                                                                    </div>
                                                                </center>

                                                            </template>
                                                            <template v-else-if="column.type === 'custom-html'">
                                                                <span :class="column.className"
                                                                    v-html="column.modifier(row[column.key], row)"></span>
                                                            </template>
                                                        </td>

                                                    </template>
                                                    <template v-else>

                                                        <td class="text-center" v-if="column.isVisible"
                                                            @contextmenu.prevent="openDropDown(row_index)"
                                                            @click.prevent="closeAction" :key="column_index">

                                                            <template v-if="column.type === 'sl'">
                                                                {{ (parseInt(row_index) + parseInt(1)) }}
                                                            </template>
                                                            <template v-else-if="column.type === 'text'">
                                                                <template v-if="column.key === 'sup_name'">
                                                                    <span v-if="row.btb_type == 7">
                                                                        {{ mcon_suppliers_list[parseInt(row.mr_supplier_id)]?.sup_name }}
                                                                    </span>
                                                                    <span v-else>{{ supplier_list[parseInt(row.mr_supplier_id)]?.sup_name }}</span>
                                                                </template>
                                                                <template v-else-if="column.key === 'inco_term'">
                                                                    {{ row.inco_term_id ? incoterm_list[parseInt(row.inco_term_id)]?.name : '' }}
                                                                </template>
                                                                <template v-else-if="column.key === 'shipping_mode_name'">
                                                                    {{ row.ship_mode_id ? shiiping_mode_list[parseInt(row.ship_mode_id)]?.shipping_mode_name : '' }}
                                                                </template>
                                                                <template v-else>
                                                                    <label v-if="column.key === 'packing_status'">
                                                                        <span class="badge badge-success" v-if="parseInt(row[column.key]) == 2">Completed</span>
                                                                        <span class="badge badge-warning" v-else-if="parseInt(row[column.key]) == 1">Draft</span>
                                                                        <span class="badge badge-danger" v-else-if="parseInt(row[column.key]) == 0">No</span>
                                                                    </label>
                                                                    <span v-else> {{ row[column.key] }} </span>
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

                                                                <center>
                                                                    <div class="btn-group">
                                                                        <a type="button" data-toggle="dropdown"
                                                                            aria-haspopup="true" aria-expanded="true"
                                                                            title="Action" @click.prevent="closeAction">
                                                                            <i
                                                                                class="las la-cog icon-action action-icon-group"></i>
                                                                        </a>
                                                                        <div class="dropdown-menu dropdown-button-menu">
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Consignment View"
                                                                                :href="row[column.key].view.url"><i
                                                                                    class="ace-icon fa fa-eye bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].view.name }}</span>
                                                                            </a>

                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Consignment Edit"
                                                                                @click="goEdit(row)"><i
                                                                                    class="ace-icon fa fa-pencil bigger-12"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].edit.name }}</span>
                                                                            </a>

                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Consignment on High Seas"
                                                                                :href="row[column.key].consignment_on_high_seas.url">
                                                                                <i
                                                                                    class="btn btn-xs btn-success text-white ace-icon fa fa-pencil bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].consignment_on_high_seas.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                :title="row.vsl_berth ? 'Consignment on Port' : 'Insert vsl berth first'"
                                                                                :href="row.vsl_berth ? row[column.key].consignment_on_port.url : '#'">
                                                                                <i class="btn btn-xs  text-white ace-icon fa fa-pencil bigger-120"
                                                                                    :class="row.vsl_berth ? 'btn-primary' : 'btn-secondary'"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].consignment_on_port.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="High Seas/Port View"
                                                                                :href="row[column.key].high_seas_port_view.url">
                                                                                <i
                                                                                    class="btn btn-xs btn-warning text-white ace-icon fa fa-eye bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].high_seas_port_view.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Original Document Latter"
                                                                                @click="viewOriginalDocument(row)"><i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].original_document.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="LTR" @click="viewLtrDocument(row)"><i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].ltr.name }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                :title="row.cnf_agent_child_id && row.document_dsp ? 'C&F Forwarding Latter' : 'Insert C&F agent and dispatch DT first'"
                                                                                @click="viewCFForwardingDocument(row)"><i
                                                                                    class="fa fa-file bigger-120"
                                                                                    :class="row.cnf_agent_child_id && row.document_dsp ? 'text-warning' : 'text-muted'"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].c_and_f_forwarding_document.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Original Document Latter"
                                                                                @click="viewFreightCertificateDocument(row)"><i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].freight_certificate.name
                                                                                }}</span>
                                                                            </a>

                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Shipping Guarantee Latter"
                                                                                @click="viewShippingGuarantee(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].shipping_grantee.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Indemnity Bonds Latter"
                                                                                @click="viewIndemnityBonds(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].indemnity_bonds.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Submission of Bank Guarantee"
                                                                                @click="dialog = true; selectedItemForSubmission = row">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].submission_of_bank_guarantee.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Indemnity for Shipping Guarantee"
                                                                                @click="viewIndemnityForShippingGuarantee(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].indemnity_for_shipping_guarantee.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Inspection Certificate"
                                                                                @click="viewInspectionCertificate(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].inspection_certificate.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Freight Charges Certificate"
                                                                                @click="viewFreightchargesCertificate(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].freight_charges_certificate.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Assessment
                                                            Purpose Latter" @click="viewAssessmentPurpose(row)">
                                                                                <i
                                                                                    class="text-warning fa fa-file bigger-120"></i>
                                                                                <span class="text-black">{{
                                                                                    row[column.key].assesment_purpose.name
                                                                                }}</span>
                                                                            </a>
                                                                            <a type="button" v-if="row.status == '1'"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Consignment Edit Unlock"
                                                                                @click="editOptionUnlock(row)"><i
                                                                                    class="ace-icon fa fa-lock bigger-12"></i>
                                                                                <span class="text-black">Unlock</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                v-if="permission.packing_entry && row.status == '1' && row.store_receive_status == '0' && (row.btb_item == 'FAB' || row.btb_item == 'FAB & ACC')"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Packing Entry"
                                                                                @click="packing_entry(row)"><i
                                                                                    class="ace-icon fa fa-bars bigger-12"></i>
                                                                                <span class="text-black">Packing
                                                                                    Entry</span>
                                                                            </a>
                                                                            <a type="button"
                                                                                v-if="permission.carton_entry && row.status == '1' && row.store_receive_status == '0' && (row.btb_item == 'ACC' || row.btb_item == 'FAB & ACC')"
                                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                                data-toggle="tooltip" data-placement="top"
                                                                                title="Carton Entry"
                                                                                @click="carton_entry(row)"><i
                                                                                    class="ace-icon fa fa-bars bigger-12"></i>
                                                                                <span class="text-black">Carton
                                                                                    Entry</span>
                                                                            </a>

                                                                        </div>
                                                                    </div>
                                                                </center>

                                                            </template>
                                                            <template v-else-if="column.type === 'custom-html'">
                                                                <span :class="column.className"
                                                                    v-html="column.modifier(row[column.key], row)"></span>
                                                            </template>
                                                        </td>
                                                    </template>
                                                </template>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="row row-pagination" v-if="options.loader === false">
                            <div class="col-sm-12 col-md-12">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.first)">
                                                <i class="las la-angle-double-left"></i> First
                                            </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                                title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template v-for="(pagination, pagination_index) in options.links.pagination_links">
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
                                                Last <i class="las la-angle-double-right"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </template>

                    <template v-for="(row, row_index) in options.responseData">
                        <div class="dropdown-menu dropdown-menu-right" :id="'open-dropdown-' + row_index"
                            style="position:absolute; transform: translate3d(-24px, 25px, 0px); top: 0px; left: 0px; will-change: transform;"
                            x-placement="bottom-start">
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Consignment View"
                                :href="row.actions.view.url"><i class="ace-icon fa fa-eye bigger-120"></i>
                                <span class="text-black">{{ row.actions.view.name }}</span>
                            </a>

                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Consignment Edit" @click="goEdit(row)"><i
                                    class="ace-icon fa fa-pencil bigger-12"></i>
                                <span class="text-black">{{ row.actions.edit.name }}</span>
                            </a>

                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Consignment on High Seas"
                                :href="row.actions.consignment_on_high_seas.url">
                                <i class="btn btn-xs btn-success text-white ace-icon fa fa-pencil bigger-120"></i>
                                <span class="text-black">{{ row.actions.consignment_on_high_seas.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top"
                                :title="row.vsl_berth ? 'Consignment on Port' : 'Insert vsl berth first'"
                                :href="row.vsl_berth ? row.actions.consignment_on_port.url : '#'">
                                <i class="btn btn-xs  text-white ace-icon fa fa-pencil bigger-120"
                                    :class="row.vsl_berth ? 'btn-primary' : 'btn-secondary'"></i>
                                <span class="text-black">{{ row.actions.consignment_on_port.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="High Seas/Port View"
                                :href="row.actions.high_seas_port_view.url">
                                <i class="btn btn-xs btn-warning text-white ace-icon fa fa-eye bigger-120"></i>
                                <span class="text-black">{{ row.actions.high_seas_port_view.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Original Document Latter"
                                @click="viewOriginalDocument(row)"><i class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.original_document.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="LTR" @click="viewLtrDocument(row)"><i
                                    class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.ltr.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top"
                                :title="row.cnf_agent_child_id && row.document_dsp ? 'C&F Forwarding Latter' : 'Insert C&F agent and dispatch DT first'"
                                @click="viewCFForwardingDocument(row)"><i class="fa fa-file bigger-120"
                                    :class="row.cnf_agent_child_id && row.document_dsp ? 'text-warning' : 'text-muted'"></i>
                                <span class="text-black">{{ row.actions.c_and_f_forwarding_document.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Original Document Latter"
                                @click="viewFreightCertificateDocument(row)"><i
                                    class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.freight_certificate.name }}</span>
                            </a>

                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Shipping Guarantee Latter"
                                @click="viewShippingGuarantee(row)">
                                <i class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.shipping_grantee.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Indemnity Bonds Latter"
                                @click="viewIndemnityBonds(row)">
                                <i class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.indemnity_bonds.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Submission of Bank Guarantee"
                                @click="dialog = true; selectedItemForSubmission = row">
                                <i class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.submission_of_bank_guarantee.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Indemnity for Shipping Guarantee"
                                @click="viewIndemnityForShippingGuarantee(row)">
                                <i class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.indemnity_for_shipping_guarantee.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Inspection Certificate"
                                @click="viewInspectionCertificate(row)">
                                <i class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.inspection_certificate.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Freight Charges Certificate"
                                @click="viewFreightchargesCertificate(row)">
                                <i class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.freight_charges_certificate.name }}</span>
                            </a>
                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                data-toggle="tooltip" data-placement="top" title="Assessment
                                                            Purpose Latter" @click="viewAssessmentPurpose(row)">
                                <i class="text-warning fa fa-file bigger-120"></i>
                                <span class="text-black">{{ row.actions.assesment_purpose.name }}</span>
                            </a>
                            <a type="button" v-if="row.status == '1'"
                                class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip"
                                data-placement="top" title="Consignment Edit Unlock" @click="editOptionUnlock(row)"><i
                                    class="ace-icon fa fa-lock bigger-12"></i>
                                <span class="text-black">Unlock</span>
                            </a>
                            <a type="button"
                                v-if="permission.packing_entry && row.status == '1' && row.store_receive_status == '0'"
                                class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip"
                                data-placement="top" title="Packing Entry" @click="packing_entry(row)"><i
                                    class="ace-icon fa fa-bars bigger-12"></i>
                                <span class="text-black">Packing Entry</span>
                            </a>
                            <a type="button"
                                v-if="permission.carton_entry && row.status == '1' && row.store_receive_status == '0'"
                                class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip"
                                data-placement="top" title="Carton Entry" @click="carton_entry(row)"><i
                                    class="ace-icon fa fa-bars bigger-12"></i>
                                <span class="text-black">Carton
                                    Entry</span>
                            </a>
                        </div>
                    </template>
                </div>
                <v-app>
                    <!-- Submission of bank Guarantee modal -->
                    <v-dialog v-model="dialog" persistent max-width="500px">
                        <v-card>
                            <v-card-title class="modal-card-title">
                                <h6 class="font-weight-bold modal-h4 text-center">
                                    Submission of bank Guarantee
                                </h6>
                            </v-card-title>

                            <v-card-text class="card-padding">
                                <v-container>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group has-float-label">
                                                <input type="text" id="attn" v-model="submissionOfBankGuaranteeInput.attn"
                                                    class="form-control" autocomplete="off" />
                                                <label for="attn">ATTN</label>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group has-required has-float-label">
                                                <v-select class="select-data" v-model="submissionOfBankGuaranteeInput.type"
                                                    :options="['RELEASED', 'CANCELED',]" placeholder="Choose Type...">
                                                </v-select>

                                                <label for="type"> Type </label>
                                            </div>
                                        </div>
                                    </div>
                                </v-container>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="blue darken-1" text @click="dialog = false">
                                    Close
                                </v-btn>
                                <v-btn color="blue darken-1" style="color: white" @click="viewSubmissionOfBankGuarantee()">
                                    Done
                                </v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-dialog>
                    <!-- Submission of bank Guarantee modal -->
                </v-app>
            </div>
            <ShippingGuaranteeModal v-if="ShippingGuaranteeModal" :item="viewShippingGuaranteeData"
                @hideModal="ShippingGuaranteeModal = false" />
            <IndemnityBondsModal v-if="IndemnityBondsModal" :item="viewIndemnityBondsData"
                @hideModal="IndemnityBondsModal = false" />
            <SubmissionOfBankGuaranteeModal v-if="SubmissionOfBankGuaranteeModal" :item="viewSubmissionOfBankGuaranteeData"
                :inputData="submissionOfBankGuaranteeInput" @hideModal="SubmissionOfBankGuaranteeModal = false" />
            <IndemnityForShippingGuaranteeModal v-if="IndemnityForShippingGuaranteeModal"
                :item="viewIndemnityForShippingGuaranteeData" @hideModal="IndemnityForShippingGuaranteeModal = false" />
            <InspectionCertificateModal v-if="InspectionCertificateModal" :item="viewInspectionCertificateData"
                @hideModal="InspectionCertificateModal = false" />
            <freightchargesCertificateModal v-if="freightchargesCertificateModal" :item="viewFreightchargesCertificateData"
                @hideModal="freightchargesCertificateModal = false" />
            <FreightCertificate v-if="freightCertificateModal" :item="freightCertificateData"
                @hideModal="freightCertificateModal = false" />
            <CFForwardingDocument v-if="cfForwardingModal" :item="cfForwardingData"
                @hideModal="cfForwardingModal = false" />
            <OriginalDocumentModal v-if="originalDocumentModal" :item="viewOriginalDocumentData"
                @hideModal="originalDocumentModal = false" />
            <LtrDocumentModal v-if="ltrDocumentModal" :item="viewLtrDocumentData" @hideModal="ltrDocumentModal = false" />
            <AssessmentPurposeModal v-if="assessmentPurposeModal" :item="viewAssessmentPurposeData"
                @hideModal="assessmentPurposeModal = false" />
            <PackingEntryModal v-if="packingEntryModal" :row_data="packingEntryData"
                @hideModal="packingEntryModal = false" />
            <CartonEntryModal v-if="cartonEntryModal" :row_data="cartonEntryData" @hideModal="cartonEntryModal = false" />
        </div>
    </div>
</template>

<script>
import ShippingGuaranteeModal from "./ShippingGuaranteeModal";
import OriginalDocumentModal from "./OriginalDocumentModal";
import LtrDocumentModal from "./LtrDocumentModal";
import AssessmentPurposeModal from "./AssessmentPurposeModal";
import FreightCertificate from "./FreightCertificate";
import CFForwardingDocument from "./CFForwardingDocument";
import IndemnityBondsModal from "./IndemnityBondsModal";
import SubmissionOfBankGuaranteeModal from "./SubmissionOfBankGuaranteeModal";
import IndemnityForShippingGuaranteeModal from "./IndemnityForShippingGuaranteeModal";
import InspectionCertificateModal from "./InspectionCertificateModal";
import freightchargesCertificateModal from "./freightchargesCertificateModal";
import PackingEntryModal from "./packingEntryModal";
import CartonEntryModal from "./cartonEntryModal";

export default {
    name: "Consignment_Data_List",
    props: ["ship_modes", "suppliers", "mcon_suppliers", "permission",'incoterms'],
    components: {
        ShippingGuaranteeModal,
        OriginalDocumentModal,
        AssessmentPurposeModal,
        FreightCertificate,
        CFForwardingDocument,
        IndemnityBondsModal,
        SubmissionOfBankGuaranteeModal,
        IndemnityForShippingGuaranteeModal,
        InspectionCertificateModal,
        freightchargesCertificateModal,
        LtrDocumentModal,
        PackingEntryModal,
        CartonEntryModal,
    },
    data() {
        return {
            viewMenu: false,
            top: '0px',
            left: '0px',
            defaultOrder: '',
            checkPerPage: '',
            oldRowIndex: '',
            showPerPage: [
                10, 20, 30, 50, 100, 'All'
            ],
            supplier_list:[],
            mcon_suppliers_list: [],
            shiiping_mode_list:[],
            incoterm_list:[],
            packingEntryModal: false,
            packingEntryData: [],
            cartonEntryModal: false,
            cartonEntryData: [],
            dialog: false,
            filterIlcNbrInput: "",
            ShippingGuaranteeModal: false,
            IndemnityBondsModal: false,
            SubmissionOfBankGuaranteeModal: false,
            originalDocumentModal: false,
            ltrDocumentModal: false,
            assessmentPurposeModal: false,
            freightCertificateModal: false,
            InspectionCertificateModal: false,
            IndemnityForShippingGuaranteeModal: false,
            freightchargesCertificateModal: false,
            cfForwardingModal: false,
            viewShippingGuaranteeData: [],
            viewOriginalDocumentData: [],
            viewLtrDocumentData: [],
            freightCertificateData: [],
            cfForwardingData: [],
            viewIndemnityBondsData: [],
            viewSubmissionOfBankGuaranteeData: [],
            selectedItemForSubmission: null,
            viewInspectionCertificateData: [],
            viewIndemnityForShippingGuaranteeData: [],
            viewFreightchargesCertificateData: [],
            viewAssessmentPurposeData: [],
            submissionOfBankGuaranteeInput: {
                attn: "",
                type: "",
            },

            dataUrl: "/commercial/import/local_chalan/list-data-get",
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'File No',
                        type: 'text',
                        key: 'file_no',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'LC No',
                        type: 'text',
                        key: 'lc_number',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Supplier',
                        type: 'text',
                        key: 'sup_name',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Incoterm',
                        type: 'text',
                        key: 'inco_term',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'HS Code',
                        type: 'text',
                        key: 'hscode',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'pkg',
                        type: 'text',
                        key: 'package',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'BL No',
                        type: 'text',
                        key: 'transp_doc_no1',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'BL Date',
                        type: 'text',
                        key: 'transp_doc_date',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Freight',
                        type: 'text',
                        key: 'freight',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'House BL',
                        type: 'text',
                        key: 'transp_doc_no2',
                        isVisible: false,
                        orderable: true,
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'inv_no',
                        isVisible: false,
                        orderable: true,
                    },
                    {
                        title: 'Ship Mode',
                        type: 'text',
                        key: 'shipping_mode_name',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Type',
                        type: 'text',
                        key: 'lc_status',
                        isVisible: false,
                        orderable: true,
                    },
                    {
                        title: 'S. G. Invoice No',
                        type: 'text',
                        key: 'imp_code',
                        isVisible: false,
                        orderable: true,
                    },

                    {
                        title: 'Value',
                        type: 'text',
                        key: 'pkg_value',
                        isVisible: true,
                        orderable: true,
                    },
                    // {
                    //     title: 'Bill Of Entry Bank Sub Date',
                    //     type: 'text',
                    //     key: 'control_bank_sub_date',
                    //     isVisible: true,
                    //     orderable: true,
                    // },
                    {
                        title: 'Delivery Date',
                        type: 'text',
                        key: 'delivery',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Packing Status',
                        type: 'text',
                        key: 'packing_status',
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Action',
                        type: 'action',
                        key: 'actions',
                        isVisible: true,
                        orderable: false, 
                        componentName: 'consignment-action'
                    }
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 20,
                    search: localStorage.getItem('consignment_search'),
                    orderBy: "",
                    orderDir: ""
                },
                exports: {
                    csv: '/commercial/import/local_chalan/export-consignment-list-csv',
                    excel: '/commercial/import/local_chalan/export-consignment-list-excel',
                    pdf: '/commercial/import/local_chalan/export-consignment-list-print',
                    print: '/commercial/import/local_chalan/export-consignment-list-pdf',
                },
                filter: {
                    file_no: '',
                    ilc_no: '',
                    type: '',
                    ship_mode: '',
                    sg_invoice_no: '',
                    invoice_no: '',
                    bl_no: '',
                    house_bl: '',
                    bl_date: '',
                    pkg: '',
                    value: '',
                    bill_of_entry_sub_date: '',
                    delivery_date: '',
                    supplier: '',
                    from_doc_entry_date:'',
                    to_doc_entry_date:'',
                    packing_status: ''
                },
            },

            lcr_checkbox_enabled: false,
            marine_policy_checkbox_enabled: false,
            marince_policy_checked_list:[],
            from_policy_date:'',
            to_policy_date:'',
            btnDisable:false,
            btnLoader:false

        }
    },
    created(){
        console.log('ok');

        this.supplier_list = this.suppliers.reduce((acc, item) => {
            acc[item.sup_id] = item;
            return acc;
        }, {});
        this.mcon_suppliers_list = this.mcon_suppliers.reduce((acc, item) => {
            acc[item.sup_id] = item;
            return acc;
        }, {});
        this.shiiping_mode_list = this.ship_modes.reduce((acc, item) => {
            acc[item.id] = item;
            return acc;
        }, {});
        this.incoterm_list = this.incoterms.reduce((acc, item) => {
            acc[item.id] = item;
            return acc;
        }, {});

    },
    mounted() {
        this.getListData()

        this.$nextTick(() => {
            $(document).on("click.bs.dropdown", ".column-hide-show",
                function (e) {
                    e.stopPropagation();
                }
            );
        })
    },
    watch: {
        'options.request.per_page': function () {
            this.getListData()
        },
        'options.request.search': function (value) {
            this.options.request.search = String(value).replace(/,/g, "");
            localStorage.setItem('consignment_search', this.options.request.search)
            this.getListData()
        },

        // filter options

        'options.filter.file_no': function () {
            this.getListData()
        },
        'options.filter.ilc_no': function () {
            this.getListData()
        },
        'options.filter.type': function () {
            this.getListData()
        },
        'options.filter.ship_mode': function () {
            this.getListData()
        },
        'options.filter.sg_invoice_no': function () {
            this.getListData()
        },
        'options.filter.invoice_no': function () {
            this.getListData()
        },
        'options.filter.bl_no': function () {
            this.getListData()
        },
        'options.filter.house_bl': function () {
            this.getListData()
        },
        'options.filter.bl_date': function () {
            this.getListData()
        },
        'options.filter.pkg': function () {
            this.getListData()
        },
        'options.filter.value': function () {
            this.getListData()
        },
        'options.filter.bill_of_entry_sub_date': function () {
            this.getListData()
        },
        'options.filter.delivery_date': function () {
            this.getListData()
        },
        'options.filter.supplier': function () {
            this.getListData()
        },
        'options.filter.packing_status': function () {
            this.getListData()
        },
        "options.filter.from_doc_entry_date": function () {
            if (this.options.filter.from_doc_entry_date && this.options.filter.to_doc_entry_date) {
                    this.getListData();
            }
        },
        "options.filter.to_doc_entry_date": function () {
            if (this.options.filter.from_doc_entry_date && this.options.filter.to_doc_entry_date) {
                    this.getListData();
            }
        },
    },
    methods: {
        sendMail()
        {
            if(this.btnDisable) return;
            // if(!this.options.filter.from_doc_entry_date)
            // {
            //     $.notify("Please enter from policy date","error");
            //     return;
            // }
            // if(!this.options.filter.to_doc_entry_date)
            // {
            //     $.notify("Please enter to policy date","error");
            //     return;
            // }
            if(confirm("Are you to send selected data via mail?"))
            {
                this.btnDisable = this.btnLoader = true;
                axios.post('/commercial/import/local_chalan/send-marine-policy-mail', {
                    from_date:this.options.filter.from_doc_entry_date,
                    to_date:this.options.filter.to_doc_entry_date,
                    ids:this.marince_policy_checked_list,
                })
                .then(res => {
                    this.btnDisable = this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.marince_policy_checked_list = [];
                        this.options.filter.from_doc_entry_date = this.options.filter.to_doc_entry_date = '';
                        this.getListData();

                    }
                })
                .catch(error => {
                    console.error(error);
                });
            }
        },
        async downloadLCR() {
            let invoiceIds = this.options.responseData.filter(data => {
                return data.checked;
            }).map(data => data.id)

            let filename = `local-challan-register.xlsx`;

            let formData = new FormData();
            formData.append('filename', filename);
            formData.append('invoice_ids', JSON.stringify(invoiceIds));

            axios.post('/commercial/import/local_chalan/generate-local-challan-register-docx', formData, { responseType: 'blob' })
            .then(response => {
                // Create a download link
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;

                // Extract filename if available
                const contentDisposition = response.headers['content-disposition'];
                if (contentDisposition) {
                    const matches = contentDisposition.match(/filename="(.+)"/);
                    if (matches && matches.length > 1) {
                        filename = matches[1];
                    }
                }

                link.setAttribute('download', filename);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            })
            .catch(error => {
                console.error('Error generating Word file:', error);
            });
        },
        async getListData(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios.get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                .then(res => {
                    this.options.responseData = res.data.data

                    this.options.responseData = this.options.responseData.map(data => {
                        data.checked = false;

                        return data;
                    })

                    this.options.links = res.data.links
                    this.options.meta = res.data.meta
                    this.options.loader = false
                })
                .catch(err => {
                    console.log(err)
                })
        },
        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getListData()
        },
        viewShippingGuarantee(data) {
            this.viewShippingGuaranteeData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewShippingGuaranteeData = response.data;
                            this.ShippingGuaranteeModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewIndemnityBonds(data) {
            this.viewIndemnityBondsData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/ib-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewIndemnityBondsData = response.data;
                            this.IndemnityBondsModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewSubmissionOfBankGuarantee() {
            let data = this.selectedItemForSubmission;
            this.viewSubmissionOfBankGuaranteeData = [];
            try {
                axios
                    .get(
                        "/commercial/import/local_chalan/sobg-letter/" + data.id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewSubmissionOfBankGuaranteeData =
                                response.data;
                            this.dialog = false;
                            this.SubmissionOfBankGuaranteeModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewIndemnityForShippingGuarantee(data) {
            this.viewIndemnityForShippingGuaranteeData = [];
            try {
                axios
                    .get(
                        "/commercial/import/local_chalan/ifsg-letter/" + data.id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewIndemnityForShippingGuaranteeData =
                                response.data;
                            this.IndemnityForShippingGuaranteeModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewInspectionCertificate(data) {
            this.viewInspectionCertificateData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/ic-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewInspectionCertificateData = response.data;
                            this.InspectionCertificateModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFreightchargesCertificate(data) {
            this.viewFreightchargesCertificateData = [];
            try {
                axios
                    .get(
                        "/commercial/import/local_chalan/fcc-letter/" + data.id
                    )
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewFreightchargesCertificateData =
                                response.data;
                            this.freightchargesCertificateModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewOriginalDocument(data) {
            this.viewOriginalDocumentData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewOriginalDocumentData = response.data;
                            this.originalDocumentModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewLtrDocument(data) {
            this.viewLtrDocumentData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewLtrDocumentData = response.data;
                            this.ltrDocumentModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewCFForwardingDocument(data) {
            if (data.cnf_agent_child_id && data.document_dsp) {
                this.cfForwardingData = [];
                try {
                    axios
                        .get(
                            "/commercial/import/local_chalan/cf-forwarding/" +
                            data.id
                        )
                        .then((response) => {
                            if (response.data.type === "success") {
                                this.cfForwardingData = response.data;
                                this.cfForwardingModal = true;
                            }
                        });
                } catch (e) {
                    console.log(e);
                }
            } else {
                if (!data.cnf_agent_child_id) {
                    $.notify("Insert C&F agent on High Seas stage!", "error");
                }

                if (!data.document_dsp) {
                    $.notify("Insert Document dispatch DT on Port Stage!", "error");
                }
            }
        },
        viewFreightCertificateDocument(data) {
            this.freightCertificateData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.freightCertificateData = response.data;
                            this.freightCertificateModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewAssessmentPurpose(data) {
            this.viewAssessmentPurposeData = [];
            try {
                axios
                    .get("/commercial/import/local_chalan/sg-letter/" + data.id)
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.viewAssessmentPurposeData = response.data;
                            this.assessmentPurposeModal = true;
                        }
                    });
            } catch (e) {
                console.log(e);
            }
        },

        goEdit(row) {
            window.location.href = `/commercial/import/local_chalan/edit/${row.id}`
        },

        //Datatable
        loadPerPageData(value) {
            this.checkPerPage = value
            this.options.request.per_page = (value === 'All' ? this.options.meta.total : value)
        },
        resetColumnHide() {
            this.options.columns.map(item => {
                return item.isVisible = true
            })
        },
        async exportData(url, type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request)
            };

            if (type === 'print') {
                this.printFunction(url + '?q=' + JSON.stringify(params))
            } else {
                window.open(url + '?q=' + JSON.stringify(params), '_blank')
            }
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.options.request.search = "";
            for (let keyIndex in this.options.filter) {
                if (this.options.filter.hasOwnProperty(keyIndex)) {
                    if (keyIndex === 'status') {
                        this.options.filter[keyIndex] = 1;
                    } else {
                        this.options.filter[keyIndex] = '';
                    }
                }
            }
        },
        orderable(column) {
            if (this.defaultOrder === '') {
                this.defaultOrder = 'desc';
                this.setOrderable(column.key, this.defaultOrder)
            } else if (this.defaultOrder === 'desc') {
                this.defaultOrder = 'asc';
                this.setOrderable(column.key, this.defaultOrder)
            } else {
                this.defaultOrder = '';
                this.setOrderable(column.key, this.defaultOrder)
            }
        },


        openDropDown(row_index) {
            this.closeAction()
            this.$nextTick(function () {
                let e = event;
                $("#open-dropdown-" + row_index).css({ "left": e.pageX - 220, 'top': e.pageY - 100, 'overflow': e.scroll });
            })

            document.getElementById('open-dropdown-' + row_index).classList.toggle('show')
        },
        closeAction() {
            let dropdownCollection = document.getElementsByClassName('dropdown-menu-right');
            for (let i = 0; i < dropdownCollection.length; ++i) {
                let item = dropdownCollection[i];
                item.classList.remove('show')
            }
            // document.getElementsByClassName('dropdown-menu-right').classList.remove('show');
        },
        editOptionUnlock(row) {
            if (confirm("Are you sure you want to Unlock?")) {
                axios
                    .post(
                        "/commercial/import/local_chalan/unlock/" +
                        row.id

                    )
                    .then(function (response) {
                        if (response.data.type === "success") {
                            setTimeout(function () {
                                window.location.href =
                                    window.location.href = `/commercial/import/local_chalan/edit/${row.id}`
                            }, 500);
                        }

                        $.notify(response.data.message, response.data.type);
                    });
            }
        },
        packing_entry(row) {
            this.packingEntryModal = true;
            this.packingEntryData = row;
        },
        carton_entry(row) {
            this.cartonEntryModal = true;
            this.cartonEntryData = row;
        }
    },
};
</script>
<style scoped>
.consignment-delivery-date {
    background-color: #ceebee !important;
}

.table-title {
    background-color: #089bab;
    color: #ffffff
}

.per_page {
    border: 1px solid #089bab;
}

.has-search {
    margin-bottom: -5px !important;
}

.has-search .form-control-feedback {
    position: absolute;
    /*z-index: 2;*/
    display: block;
    width: 2.375rem;
    height: 2.375rem;
    line-height: 2.2rem;
    text-align: center;
    pointer-events: none;
    color: #aaa;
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
    border-radius: 20px !important;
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
    margin-top: 0px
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


table tr th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
    background: #089bab;
}

table td:last-child {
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

.col_width_170 {
    min-width: 170px !important;
}

.col_width_210 {
    min-width: 210px !important;
}
table tr th,
table tr td{white-space:nowrap;}

table tr th:nth-child(2){min-width: 83px !important;}
table tr th:nth-child(5){min-width: 100px !important;}
table tr th:nth-child(6){min-width: 100px !important;}
table tr th:nth-child(7){min-width: 67px !important;}
table tr th:nth-child(10){min-width: 92px !important;}
table tr th:nth-child(11){min-width: 110px !important;}
table tr th:nth-child(13){min-width: 125px !important;}
.span_pseudo, .chiller_cb span:before, .chiller_cb span:after {
  content: "";
  display: inline-block;
  background: #fff;
  width: 0;
  height: 0.2rem;
  position: absolute;
  transform-origin: 0% 0%;
}
.chiller_cb {
  position: relative;
  height: 2rem;
  display: flex;
  align-items: center;
}
.chiller_cb input {
  display: none;
}
.chiller_cb input:checked ~ span {
  background: #0796a5;
  border-color: #0796a5;
}
.chiller_cb input:checked ~ span:before {
  width: 1rem;
  height: 0.15rem;
  transition: width 0.1s;
  transition-delay: 0.3s;
}
.chiller_cb input:checked ~ span:after {
  width: 0.4rem;
  height: 0.15rem;
  transition: width 0.1s;
  transition-delay: 0.2s;
}
.chiller_cb input:disabled ~ span {
  background: #ececec;
  border-color: #dcdcdc;
}
.chiller_cb input:disabled ~ label {
  color: #dcdcdc;
}
.chiller_cb input:disabled ~ label:hover {
  cursor: default;
}
.chiller_cb label {
  padding-left: 2rem;
  position: relative;
  z-index: 2;
  cursor: pointer;
  margin-bottom:0;
}
.chiller_cb span {
  display: inline-block;
  width: 1.2rem;
  height: 1.2rem;
  border: 2px solid #ccc;
  position: absolute;
  left: 0;
  transition: all 0.2s;
  z-index: 1;
  box-sizing: content-box;
}
.chiller_cb span:before {
  transform: rotate(-55deg);
  top: 1rem;
  left: 0.37rem;
}
.chiller_cb span:after {
  transform: rotate(35deg);
  bottom: 0.35rem;
  left: 0.2rem;
}
</style>


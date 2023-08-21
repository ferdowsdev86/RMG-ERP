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

                        <div class="col-sm-4 col-md-2 px-1">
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

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.sc_id" :filterable="false" :options="sc_list" label="lc_contract_no"
                                 :reduce="(sc) => sc.id" @search="onSearchSC" id="sc_id" placeholder="Search File No. ... ...">
                                    <template slot="no-options">
                                        Type to
                                        search
                                        sales contract no.
                                        ...
                                    </template>
                                </v-select>
                                <label for="sc_id">Sales Contract No.</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model.lazy="options.filter.buyer_id" id="buyer_id" :options="attributes.buyers" label="b_shortname" :reduce="(buyer) => buyer.b_id" placeholder="Choose Buyer ..."></v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control" id="code" type="text" v-model.lazy="options.filter.code" />
                                <label for="code">Code</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control" id="lc_code" type="text" v-model.lazy="options.filter.lc_code" />
                                <label for="lc_code">LC No.</label>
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
                            <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                        <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm rounded-pill mr-1"> <i class="la la-refresh"></i> Refresh </a>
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
                                            <td class="text-center" v-for="(column, column_index) in options.columns" v-if="column.isVisible" @contextmenu.prevent="openDropDown(row_index)" @click.prevent="closeAction" :key="column_index">
                                                <template v-if="column.type === 'sl'">
                                                    {{ (parseInt(row_index) + parseInt(1)) }}
                                                </template>
                                                <template v-else-if="column.type === 'text'">
                                                    <template v-if="column.key === 'status_label'">
                                                        <span v-if="row[column.key] === 'SENT'" class="label custom-label-primary"><i class="fa fa-paper-plane"></i> {{ row[column.key] }}</span>
                                                        <span v-else-if="row[column.key] === 'RETURNED'" class="label bg-danger"><i class="fa fa-undo"></i> {{ row[column.key] }}</span>
                                                        <span v-else class="label custom-label-warning"><i class="fa fa-info-circle"></i> {{ row[column.key] }}</span>
                                                    </template>
                                                    <template v-else-if="column.key === 'lock_status_label'">
                                                        <span :class="row[column.key] === 'LOCKED' ? 'label bg-danger' : 'label custom-label-success'"><i :class="row[column.key] === 'LOCKED' ? 'fa fa-lock' : 'fa fa-unlock'"></i> {{ row[column.key] }}</span>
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
                                                    <component :is="column.componentName" :value="row[column.key]" />
                                                </template>

                                                <template v-else-if="column.type === 'action'">
                                                    <div class="btn-group">
                                                        <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                            <i class="las la-cog icon-action action-icon-group"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-button-menu">
                                                            <a v-if="row['status_label'] !== 'SENT'"
                                                                type="button"
                                                                class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                data-toggle="tooltip"
                                                                data-placement="top"
                                                                title="Original Document Latter"
                                                                @click="editItem(row, options.responseData.indexOf(row))"
                                                            >
                                                                <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                <span class="text-black">{{ row[column.key].edit.name }}</span>
                                                            </a>
                                                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip" data-placement="top" title="View" @click="viewItem(row)">
                                                                <i class="ace-icon fa fa-file-text bigger-120"></i>
                                                                <span class="text-black">{{ row[column.key].view.name }}</span>
                                                            </a>
                                                            <a v-if="row['status_label'] !== 'SENT'" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" data-toggle="tooltip" data-placement="top" title="Send To Commercial" @click="send_to_commercial(row, options.responseData.indexOf(row))">
                                                                <i class="ace-icon fa fa-share-square-o bigger-120"></i>
                                                                <span class="text-black">{{ row[column.key].send_to_commercial.name }}</span>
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

        <!-- Start :: Entry modal -->
        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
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
                                                        LC Information
                                                    </h5>
                                                    <div class="row py-3">
                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3" v-if="modalType === 'Add'">
                                                            <div class="form-group has-float-label has-required">
                                                                <v-select v-model="fields.cm_sales_contract_id" :filterable="false" :options="sc_list" label="lc_contract_no"
                                                                :reduce="(sc) => sc.id" @search="onSearchSC" @input="getOrderList" id="sc_id" placeholder="Search File No. ... ...">
                                                                    <template slot="no-options">
                                                                        Type to
                                                                        search
                                                                        sales contract no.
                                                                        ...
                                                                    </template>
                                                                </v-select>
                                                                <label for="sc_id">Sales Contract No.</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3" v-else>
                                                            <div class="form-group has-float-label has-required">
                                                                <input type="text" id="code" class="form-control"
                                                                    v-model="fields.sc_no" autocomplete="off" readonly />
                                                                <label for="sc_id">Sales Contract No.</label>
                                                            </div>
                                                        </div>


                                                        <div class="col-md-2 col-sm-4 px-1 pt-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="code" class="form-control"
                                                                    v-model="fields.code" autocomplete="off" />
                                                                <label for="code">Code</label>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ===== -->
                                        <div class="col-md-12 px-0 pt-5">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Order Information <i class="fa fa-th-list ml-2 text-primary" title="Show Order List" style="cursor:pointer;padding: 7px 7px 2px;border-radius: 5px;box-shadow: 0px 1px 3px rgb(0,0,0,0.5);font-size: 15px;" v-if="orders.length > 0" @click="orderListDataModal= true"></i></h5>
                                                    <div class="row py-3 px-2" style="overflow-x: scroll;">
                                                        <table class="table table-sm table-bordered c-table">
                                                            <thead class="bg-primary">
                                                                <tr>
                                                                    <th class="text-center">SL</th>
                                                                    <th class="text-center">Order No.</th>
                                                                    <th class="text-center">Style</th>
                                                                    <th class="text-center">Destination</th>
                                                                    <th class="text-center">FOB</th>
                                                                    <th class="text-center">Qty</th>
                                                                    <th class="text-center">Value</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-show="!fields.orders.length">
                                                                    <td colspan="7" class="text-center text-danger">
                                                                        No Records Found
                                                                    </td>
                                                                </tr>
                                                                <tr v-show="fields.orders.length" v-for="(order, i) in fields.orders" :key="i">
                                                                    <td class="text-center">{{ i + 1 }}</td>
                                                                    <td>{{  order.order_code }}</td>
                                                                    <td>{{  order.stl_no }}</td>
                                                                    <td>{{  order.destination }}</td>
                                                                    <td class="text-center"> {{  order.contract_fob }}</td>
                                                                    <td class="text-center">{{  order.order_qty }}</td>
                                                                    <td class="text-right">$ {{  order.contract_value }}</td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <td colspan="5" class="bg-primary"><b>Total</b></td>
                                                                    <td class="text-center bg-primary"><b> {{ fields.lc_qty }}</b></td>
                                                                    <td class="text-right bg-primary"><b>$ {{ fields.lc_value }}</b></td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                <button
                                    type="button"
                                    id="splTrackDone"
                                    class="btn btn-primary btn-sm text-white"
                                    @click="
                                        modalType === 'Add' ? save() : update()
                                    "
                                >
                                <i v-if="btnloader" class="fa fa-spinner fa-spin"></i> <i v-else class="las la-check"></i>
                                    {{ modalType === "Add" ? "Save" : "Update" }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Entry modal -->

        <!-- Start :: View modal -->
        <div id="right_modal_item" v-if="viewDialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="viewDialog = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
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
                                                        LC Information
                                                    </h5>
                                                    <div class="row py-3">
                                                        <table class="table table-borderless">
                                                            <tr>
                                                                <td width="15%"><b>Sales Contract</b></td>
                                                                <td width="35%"><b>: </b>{{ viewData.lc_contract_no }}</td>
                                                                <td width="15%"><b>Code</b></td>
                                                                <td width="35%"><b>: </b>{{ viewData.code }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>LC No.</b></td>
                                                                <td><b>: </b>{{ viewData.elc_no }}</td>
                                                                <td><b>LC Date</b></td>
                                                                <td><b>: </b>{{ viewData.elc_date }}</td>
                                                            </tr>
                                                        </table>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ===== -->
                                        <div class="col-md-12 px-0 pt-5">
                                            <div class="card">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">Order Information </h5>
                                                    <div class="row py-3 px-2" style="overflow-x: scroll;">
                                                        <table class="table table-sm table-bordered c-table">
                                                            <thead class="bg-primary">
                                                                <tr>
                                                                    <th class="text-center">SL</th>
                                                                    <th class="text-center">Order No.</th>
                                                                    <th class="text-center">Style</th>
                                                                    <th class="text-center">Destination</th>
                                                                    <th class="text-center">FOB</th>
                                                                    <th class="text-center">Qty</th>
                                                                    <th class="text-center">Value</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr v-show="!viewData.orders.length">
                                                                    <td colspan="7" class="text-center text-danger">
                                                                        No Records Found
                                                                    </td>
                                                                </tr>
                                                                <tr v-show="viewData.orders.length" v-for="(order, i) in viewData.orders" :key="i">
                                                                    <td class="text-center">{{ i + 1 }}</td>
                                                                    <td>{{  order.order_code }}</td>
                                                                    <td>{{  order.stl_no }}</td>
                                                                    <td>{{  order.destination }}</td>
                                                                    <td class="text-center"> {{  order.contract_fob }}</td>
                                                                    <td class="text-center">{{  order.order_qty }}</td>
                                                                    <td class="text-right">$ {{  order.contract_value }}</td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <td colspan="5" class="bg-primary"><b>Total</b></td>
                                                                    <td class="text-center bg-primary"><b>{{ viewData.lc_qty }}</b></td>
                                                                    <td class="text-right bg-primary"><b>$ {{ viewData.lc_value }}</b></td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="viewDialog = false"><i class="las la-times"></i> Close</button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: View modal -->

        <!-- Order List Modal -->
        <div id="splTrack-modal" v-if="orderListDataModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl" style="width: 1050px !important">
                <div class="modal-content">
                    <div class="modal-header row m-0">
                        <div class="col-md-12 px-0">
                            <h4 class="modal-title text-primary">
                                Order List
                            </h4>
                        </div>

                        <div class="col-md-8 col-sm-4 p-0" ></div>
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
                            <div class="container p-o">
                                <table class="table table-bordered m-0 c-table table-sm">
                                    <thead>
                                        <tr>
                                            <th class="text-center sticky-head bg-primary">SL</th>
                                            <th class="text-center sticky-head bg-primary">Order No.</th>
                                            <th class="text-center sticky-head bg-primary">Style</th>
                                            <th class="text-center sticky-head bg-primary">Destination</th>
                                            <th class="text-center sticky-head bg-primary">FOB</th>
                                            <th class="text-center sticky-head bg-primary">Qty</th>
                                            <th class="text-center sticky-head bg-primary">Value</th>
                                            <th class="text-center sticky-head bg-primary" style="padding-bottom: 0px;">
                                                <input type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAll()' />
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-show="!Object.values(orderList).length">
                                            <td colspan="8" class="text-center text-danger">
                                                No Records Found
                                            </td>
                                        </tr>
                                        <tr v-show="Object.values(orderList).length" v-for="(order, i) in Object.values(orderList)" :key="i">
                                            <td class="text-center">{{ i + 1 }}</td>
                                            <td>{{  order.order_code }}</td>
                                            <td>{{  order.stl_no }}</td>
                                            <td>{{  order.destination }}</td>
                                            <td class="text-center"> {{  order.contract_fob }}</td>
                                            <td class="text-center">{{  order.order_qty }}</td>
                                            <td class="text-right">{{  order.contract_value }}</td>
                                            <td class="text-center">
                                                <input type="checkbox" v-model="checkedOrder" :value="order.order_id" @change="updateCheckAll"
                                                    name="order_code" :id="`order_code_${order.order_id}`" />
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
                                                            <input type="text" id="total_qty" class="form-control text-right" v-model="total_order_qty" autocomplete="off" readonly />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2"></div>
                                                    <div class="col-md-5">
                                                        <div class="form-group has-float-label m-0">
                                                            <label for="total_qty" >Total Value</label>
                                                            <input type="text" id="total_qty" class="form-control text-right" v-model="total_order_value" autocomplete="off" readonly />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td width="25%">
                                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                                @click="orderListDataModal = false">
                                                Close
                                            </button>
                                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                                @click="confirmSelectedOrder()">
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
    </div>

    <!-- /.page-content -->
</template>

<script>
export default {
    name: "ContractPI",
    data() {
        return {
            loader: true,
            filterLCNumberInput: "",
            modalType: "Add",
            modalTitle: "",
            dialog: false,
            viewDialog: false,
            btnloader:false,
            orderListDataModal:false,
            searchValue: "",
            files:[],
            sc_list:[],
            fields: {},
            editIndex:"",
            errors:{},
            orders:[],
            checkedOrder:[],
            isCheckAll:false,
            total_order_qty:0,
            total_order_value:0,
            viewData:{},

            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/merch/contract-pi-list",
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
                        title: "Code",
                        type: "text",
                        key: "code",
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
                        title: "SC Value",
                        type: "text",
                        key: "lc_value",
                        isVisible: true,
                        orderable: true,
                    },

                    {
                        title: "SC NO.",
                        type: "text",
                        key: "lc_contract_no",
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: "Status",
                        type: "text",
                        key: "status_label",
                        isVisible: true,
                        orderable: false,
                    },
                    {
                        title: "Lock Status",
                        type: "text",
                        key: "lock_status_label",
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
                    per_page: 10,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                },
                exports: {
                    csv: "/merch/contract-pi-list?type=csv",
                    excel: "/merch/contract-pi-list?type=excel",
                    pdf: "/merch/contract-pi-list?type=pdf",
                    print: "/merch/contract-pi-list?type=print",
                },
                filter: {
                    file_id: "",
                    buyer_id: "",
                    code: "",
                    lc_code: "",
                    sc_id: "",
                },
            },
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
                // $("#dialog-box").toggleClass('show');
                $("#open-dropdown").toggleClass("show");
                // return false;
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
        "options.filter.code": function () {
            this.getListData();
        },
        "options.filter.lc_code": function () {
            this.getListData();
        },
        "options.filter.file_id": function () {
            this.getListData();
        },
        "options.filter.sc_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
    },

    created() {

    },
    computed: {
        orderList() {
            let resultArray = Object.values(this.orders);
            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.order_code
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.stl_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.destination
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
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

        addItem() {
            this.btnloader = false;
            this.orders = [];
            this.sc_list = [];
            this.checkedOrder=[];
            this.isCheckAll=false;
            this.total_order_qty=0;
            this.total_order_value=0;
            this.fields = {
                id: "",
                orders:[],
                code:"",
                cm_sales_contract_id:"",
                cm_sales_contract_amend_id:"",
                contract_amend_value:0,
                lc_value:0,
                lc_qty:0,
            };
            this.dialog = true;
            this.modalType = "Add";
            this.modalTitle = `Add Contract PI`;
            this.errors = {};
            this.editIndex = "";
            this.loader = false;
        },


        calculateTotalValue() {
            let sum_value = 0;
            let sum_qty = 0;
            if(Object.values(this.fields.orders).length > 0)
            {
                sum_qty += Object.values(this.fields.orders).reduce((n, {order_qty}) => parseInt(n) + parseInt(order_qty), 0);
                sum_value += Object.values(this.fields.orders).reduce((n, {contract_value}) => parseFloat(n) + parseFloat(contract_value), 0)
            }
            this.fields.lc_qty = sum_qty;
            this.fields.lc_value = sum_value.toFixed(2);
        },
        onSearchFile(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/merch/contract-pi-file-list/${search}`)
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

        onSearchSC(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/merch/contract-pi-sc-list?search_text=${encodeURIComponent(search)}`)
                    .then((response) => {
                        this.sc_list = response.data;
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
        getOrderList() {
           let sales_contract =  this.sc_list.filter((sc) => {
                return (
                    parseInt(sc.id) === parseInt(this.fields.cm_sales_contract_id)
                );
            })[0];
            this.fields.cm_sales_contract_amend_id = sales_contract.amend_id;
            this.fields.contract_amend_value = sales_contract.contract_amend_value;
                axios
                    .get(`/merch/contract-pi-order-list/${this.fields.cm_sales_contract_amend_id}`)
                    .then((response) => {
                        this.isCheckAll = false;
                        this.checkedOrder = [];
                        this.orders = response.data;
                        this.orderListDataModal = true;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
        },

        checkAll(){
            this.isCheckAll = !this.isCheckAll;
            this.checkedOrder = [];
            if(this.isCheckAll){ // Check all
                Object.values(this.orderList).forEach((item) => {
                    this.checkedOrder.push(item.order_id);
                });
            }
            this.calculateCheckedOrderValue();
        },
        updateCheckAll()
        {
            if(this.orderList.length === this.checkedOrder.length){
                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
            this.calculateCheckedOrderValue();
        },
        calculateCheckedOrderValue()
        {
            this.total_order_qty = 0;
            this.total_order_value = 0;
            if (this.checkedOrder.length > 0) {
                let data = Object.values(this.orders).filter((order) => {
                    return this.checkedOrder.includes(order.order_id);
                });
                if(data.length > 0)
                {
                    this.total_order_qty += data.reduce((n, {order_qty}) => parseInt(n) + parseInt(order_qty), 0);
                    this.total_order_value += data.reduce((n, {contract_value}) => parseFloat(n) + parseFloat(contract_value), 0)
                }
            }
            this.total_order_value = (this.total_order_value).toFixed(2);
        },
        confirmSelectedOrder() {

            if (this.checkedOrder.length > 0) {
                this.fields.orders = [];
                this.fields.orders = Object.values(this.orders).filter((order) => {
                    return this.checkedOrder.includes(order.order_id);
                });
                this.calculateTotalValue();
                this.orderListDataModal = false;
            } else {
                $.notify("Please checked at least one order!", "error");
            }
        },

        save() {
            this.btnloader = true;
            if (this.fields.orders.length === 0) {
                $.notify("Please add orders", "error");
            }else if(!this.fields.cm_sales_contract_id){
                $.notify("Sales contract is required", "error");
            }else if(!this.fields.code){
                $.notify("Contract PI code is required", "error");
            }else{
                axios.post("/merch/contract-pi", this.fields)
                .then((res) => {
                    if (res.data.type === 'success') {
                        this.getListData();
                        $.notify(res.data.message, res.data.type);
                        this.btnloader = false;
                        this.dialog = false;
                    } else {
                        this.errors = res.data.errors;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }
        },

        send_to_commercial(data,index){
            try {
                axios.get("/merch/contract-pi-send-to-commercial/" + data.id).then((res) => {
                    $.notify(res.data.message, res.data.type);
                    if (res.data.type === 'success') {
                        this.options.responseData[index].status = '1';
                        this.options.responseData[index].status_label = 'SENT';
                        this.options.responseData[index].lock_status = '1';
                        this.options.responseData[index].lock_status_label = 'LOCKED';
                    }
                });
            } catch (e) {
                console.log(e);
            }

        },
        editItem(data, k) {
            this.btnloader = false;
            this.loader = true;
            this.dialog = true;
            this.modalType = "Edit";
            this.modalTitle = `Edit ${data.code} Contract PI Data`;
            this.errors = {};
            this.editIndex = k;
            this.orders = [];
            this.sc_list = [];
            this.checkedOrder=[];
            this.isCheckAll=false;
            this.total_order_qty=0;
            this.total_order_value=0;
            this.fields = {
                id: data.id,
                sc_no:data.lc_contract_no,
                orders:[],
                code:data.code,
                cm_sales_contract_id:data.cm_sales_contract_id,
                cm_sales_contract_amend_id:data.cm_sales_contract_amend_id,
                contract_amend_value:data.contract_amend_value,
                lc_value:0,
                lc_qty:0,
            };
            try {
                axios.get("/merch/contract-pi/" + data.id).then((response) => {
                    this.loader = false;
                    this.fields.orders = response.data.orders;

                    this.calculateTotalValue();

                    Object.values(this.fields.orders).forEach((item) => {
                        this.checkedOrder.push(item.order_id);
                    });
                    Object.values(this.fields.orders).forEach((item) => {
                            this.orders.push(item);
                        });
                    this.updateCheckAll();
                });

            } catch (e) {
                console.log(e);
            }

            axios
                .get(`/merch/contract-pi-order-list/${this.fields.cm_sales_contract_amend_id}`)
                .then((response) => {
                    if(Object.values(response.data).length > 0)
                    {
                        Object.values(response.data).forEach((item) => {
                            this.orders.push(item);
                        });
                    }
                    this.updateCheckAll();

                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
            

        },
        update() {
            this.btnloader = true;
            let index = this.editIndex;
            if (this.fields.orders.length === 0) {
                $.notify("Please add orders", "error");
            }else if(!this.fields.code){
                $.notify("Contract PI code is required", "error");
            }else{
                axios.put("/merch/contract-pi/"+this.fields.id, this.fields)
                .then((res) => {
                    if (res.data.type === 'success') {

                        this.options.responseData[index].code = this.fields.code;
                        this.options.responseData[index].lc_value = this.fields.lc_value;
                        this.editIndex = '';
                        $.notify(res.data.message, res.data.type);
                        this.btnloader = false;
                        this.dialog = false;
                    } else {
                        this.errors = res.data.errors;
                    }
                })
                .catch((err) => {
                    console.log(err);
                });
            }
        },

        viewItem(data) {
            this.loader = true;
            this.viewData = {};
            try {
                axios.get("/merch/contract-pi/" + data.id).then((response) => {
                    this.viewData = response.data;
                    this.viewDialog = true;
                    this.loader = false;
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
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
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

    table tr th:last-child {
        position: sticky;
        width: 10px !important;
        right: 0;
        z-index: 11;
        /* background: #089bab; */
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
    .custom-label-warning {
        background: orange !important;
        color: #fff !important;
    }
    .custom-label-success {
        background: #2fa360 !important;
        color: #fff !important;
    }
</style>

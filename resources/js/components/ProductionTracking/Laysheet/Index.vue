<template>
    <div class="row">
        <div class="col-md-12 p-0">
            <div class="to_section top-nav-btn top-nav-adjust">
                <RollDetails />
                <a v-if="attributes.can_approve" @click="rollReAllocation = true" title="Roll Reallocation another order" class="btn btn-sm btn-warning" style="top: 0; position: absolute; right: 98px; width: 140px; height: 32px; line-height: 23px;">
                    <i class="fa fa-exchange"></i> Roll Reallocation
                </a>
            </div>
        </div>
        <!-- <div v-show="isScanning" id="scanner" style="width: 500px; margin-top: 10px;"></div> -->
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-3 col-lg-3">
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
                                    class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh
                                </a>


                            </div>
                            <div class="col-md-4 col-lg-4 d-flex justify-content-center">
                                <div class="camera-icon" @click="toggleScanner">
                                <i class="fa" :class="isScanning ? 'fa-times' : 'fa-camera'"></i>
                                </div>
                                <div class="icon-input p-0 float-right">
                                    <input autofocus ref="barcode" class="form-control float-right" style="width: 300px" type="text"
                                        v-model="barcode" @input="getLaysheetSearch" placeholder="Search By Barcode For Part Replacement" />
                                    <i class="fa fa-barcode"></i>
                                </div>
                                <button class="btn btn-primary btn-sm ml-3" @click="rollView">Roll View</button>
                            </div>

                            <div class="col-sm-12 col-md-5 col-lg-5 d-flex" style="    justify-content: end;">
                                <button v-if="attributes.can_approve === true" class="btn btn-success btn-sm mr-3" @click="showTempRoll()"><i
                                        class="fa fa-shopping-basket"></i>Temporary Locked Roll</button>
                                <button class="btn btn-primary btn-sm mr-3" @click="addItem"><i
                                        class="las la-plus-circle"></i> Add New</button>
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
                                                        v-for="(column, index) in options.columns"
                                                        v-if="column.isVisible" :key="index">
                                                        <template v-if="index == 1">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.ls_code" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:80px;" />
                                                        </template>
                                                        <template v-else-if="index == 2">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.hr_unit_short_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:80px;" />
                                                        </template>
                                                        <template v-else-if="index == 3">
                                                            <v-select v-model="options.filter.mr_buyer_b_id"
                                                                :options="Object.values(attributes.buyers)"
                                                                label="b_shortname"
                                                                :reduce="(b) => b.b_id" id="b_shortname"
                                                                placeholder="Buyer"
                                                                style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                            </v-select>

                                                        </template>
                                                        <template v-else-if="index == 4">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.stl_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 5">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.order_code" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:100px;" />
                                                        </template>
                                                        <template v-else-if="index == 6">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.order_qty" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:85px;" />
                                                        </template>
                                                        <template v-else-if="index == 7">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.clr_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:200px;" />
                                                        </template>
                                                        <template v-else-if="index == 8">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.clr_qty" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:85px;" />
                                                        </template>
                                                        <template v-else-if="index == 9">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.marker_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:85px;" />
                                                        </template>
                                                        <template v-else-if="index == 10">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.cut_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:85px;" />
                                                        </template>
                                                        <template v-else-if="index == 14">
                                                            <div class="btn-group column-hide-show" role="group">
                                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                                </a>
                                                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;width:250px;">
                                                                    <div class="dropdown-item">
                                                                        <div class="row">
                                                                            <div class="col-md-3">
                                                                                <label for="from" class="text-dark" style="font-weight: bold;">From:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="from" name="from" v-model="options.filter.from_date">
                                                                            </div>
                                                                        </div>
                                                                        <div class="row my-2">
                                                                            <div class="col-md-3">
                                                                                <label for="to" class="text-dark" style="font-weight: bold;">To:</label>
                                                                            </div>
                                                                            <div class="col-md-9 text-right">
                                                                                <input type="date" id="to" name="to" v-model="options.filter.to_date">
                                                                            </div>
                                                                        </div>
                                                                        <button class="btn btn-sm btn-success float-left" type="button" @click="refreshTable()">Clear</button>
                                                                        <button class="btn btn-sm btn-primary float-right" type="button" @click="getListData()">Submit</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template v-else-if="index == 15">
                                                            <v-select v-model="options.filter.status"
                                                                :options="laysheet_status"
                                                                label="key"
                                                                :reduce="(ct) => ct.value" id="laysheet_status"
                                                                placeholder="Status"
                                                                style="font-weight: normal;color: #758489;width: 180px;height: 39px;padding: 0;">
                                                            </v-select>
                                                        </template>
                                                        <template v-else>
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

                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData"
                                                    :key="row_index"
                                                    :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="column_index === 7
                                                        ? `text-align: left; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;`
                                                        : `text-align: ${column.textAlign};`" :title="column_index === 7 ? (JSON.parse(row.clr_data).length > 0 ? JSON.parse(row.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ') : '') : ''"
                                                        v-for="(column, column_index) in options.columns"
                                                        :key="column_index" >
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key == 'order_code'">
                                                                {{ JSON.parse(row.order_data).length > 0 ? JSON.parse(row.order_data).map(item => item.order_code).join(', ') : '' }}
                                                            </template>
                                                            <template v-else-if="column.key == 'order_qty'">
                                                                {{ JSON.parse(row.order_data).length > 0 ? JSON.parse(row.order_data).reduce((total,item) => parseInt(total) + parseInt(item.order_qty||0),0) : 0 }}
                                                            </template>
                                                            <template v-else-if="column.key == 'clr_name'">
                                                                {{ JSON.parse(row.clr_data).length > 0 ? JSON.parse(row.clr_data).map(item => item.clr_name+(item.clr_addt_name ? ` (${item.clr_addt_name})` : '')).join(', ') : '' }}

                                                            </template>
                                                            <template v-else-if="column.key == 'b_name'">
                                                                {{ attributes.buyers[row.mr_buyer_b_id]?.b_shortname }}
                                                            </template>
                                                            <template v-else-if="column.key == 'stl_no'">
                                                                {{ row.gsl_style ?  row.gsl_style :  (row.stl_no+' '+row.se_name) }}
                                                            </template>
                                                            <template v-else-if="column.key == 'id'">
                                                                LS-{{ row.id }}
                                                            </template>
                                                            <template v-else-if="column.key == 'laysheet_date'">
                                                                <template v-if="parseInt(row.status) === 1 && attributes.can_approve === true && date_change === true && lay_index === options.responseData.indexOf(row)">
                                                                    <input type="date" :max="currentDate" v-model="row.laysheet_date" :id="`laysheet_date_${row.id}`" class="form-control">
                                                                    <button type="button" class="btn btn-sm btn-outline-primary mr-2 mt-2" @click="changeLaysheetDate(row)"><i class="fa fa-check-circle"></i></button>
                                                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" @click="date_change = !date_change;lay_index = null;"><i class="fa fa-times-circle"></i></button>
                                                                </template>
                                                                <template v-else>{{ row.laysheet_date }}</template>
                                                            </template>
                                                            <template v-else-if="column.key == 'status'">
                                                                <template
                                                                    v-if="parseInt(row.status) === 1 && attributes.can_approve === true">
                                                                    <template
                                                                        v-if="approvalBtnLoader && approvalIndex === options.responseData.indexOf(row)">
                                                                        <i class="fa fa-spinner fa-spin text-primary"
                                                                            style="font-size: 16px;;"></i>
                                                                    </template>
                                                                    <template v-else>
                                                                        <button
                                                                            @click="changeStatus(2,row,options.responseData.indexOf(row))"
                                                                            type="button"
                                                                            class="btn btn-sm btn-outline-success mr-3"
                                                                            title="Approve"><i
                                                                                class="fa fa-check-circle"></i></button>
                                                                        <button
                                                                            @click="changeStatus(3,row,options.responseData.indexOf(row))"
                                                                            type="button"
                                                                            class="btn btn-sm btn-outline-danger"
                                                                            title="Reject"><i
                                                                                class="fa fa-times-circle"></i></button>
                                                                    </template>
                                                                </template>
                                                                <template v-else>
                                                                    <span v-if="parseInt(row.status) === 1"
                                                                        class="badge badge-primary">Sent</span>
                                                                    <span v-else-if="parseInt(row.status) === 2"
                                                                        class="badge badge-success">Approved</span>
                                                                    <span v-else-if="parseInt(row.status) === 3"
                                                                        class="badge badge-danger">Rejected</span>
                                                                    <span v-else
                                                                        class="badge badge-warning">Pending</span>
                                                                </template>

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
                                                                <a type="button" data-toggle="dropdown"
                                                                    aria-haspopup="true" aria-expanded="true"
                                                                    title="Action" @click.prevent="closeAction">
                                                                    <i
                                                                        class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a v-if="!([1,2]).includes(parseInt(row.status))"
                                                                        type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editItem(row,options.responseData.indexOf(row))"><i
                                                                            class="ace-icon fa fa-pencil bigger-120 text-primary"></i>
                                                                        <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a v-if="([1,2]).includes(parseInt(row.status)) && attributes.can_approve === true"
                                                                        type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="laysheetRollback(row,2)"><i
                                                                            class="ace-icon fa fa-arrow-left bigger-120 text-primary"></i>
                                                                        <span class="text-black">Back to Draft</span>
                                                                    </a>
                                                                    <a v-if="parseInt(row.status) === 2 && attributes.can_approve === true"
                                                                        type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="laysheetRollback(row,1)"><i
                                                                            class="ace-icon fa fa-check-circle bigger-120 text-success"></i>
                                                                        <span class="text-black">Back to Approval</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewItem(row)"><i
                                                                            class="ace-icon fa fa-eye bigger-120 text-warning"></i>
                                                                        <span class="text-black">View</span>
                                                                    </a>
                                                                    <a v-if="!([1,2]).includes(parseInt(row.status))"
                                                                        type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="sendForApproval(row,options.responseData.indexOf(row))"><i
                                                                            class="ace-icon fa fa-paper-plane-o bigger-120 text-success"></i>
                                                                        <span class="text-black">Send To Approve</span>
                                                                    </a>
                                                                    <a type="button" v-if="parseInt(row.status) === 1 && attributes.can_approve === true" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="StatementEntry(row)"><i class="ace-icon fa fa-calendar-plus-o bigger-120 text-danger"></i> <span class="text-black">Bundle Entry</span>
                                                                    </a>
                                                                    <!-- <a type="button" v-if="parseInt(row.status) === 1 && attributes.can_approve === true"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="bundleGenerate(row)"><i
                                                                            class="ace-icon fa fa-file-archive-o bigger-120 text-chery"></i>
                                                                        <span class="text-black">Bundle Generate</span>
                                                                    </a> -->
                                                                    <a type="button" v-if="parseInt(row.status) === 1 && attributes.can_approve === true"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="date_change = !date_change;lay_index = options.responseData.indexOf(row)"><i
                                                                            class="ace-icon fa fa-calendar bigger-120 text-primary"></i>
                                                                        <span class="text-black">Change Date</span>
                                                                    </a>
                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="panelReplacementSheet(row)"><i
                                                                            class="ace-icon fa fa-columns bigger-120 text-chocolate"></i>
                                                                        <span class="text-black">Panel Replacement Sheet</span>
                                                                    </a>

                                                                    <a type="button"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="partReplacement(row)"><i
                                                                            class="ace-icon fa fa-th bigger-120 text-info"></i>
                                                                        <span class="text-black">Part Replacement</span>
                                                                    </a>
                                                                    <a type="button" v-if="parseInt(row.status) === 2 && attributes.can_approve === true"
                                                                        class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="poSizeBreakdown(row)"><i
                                                                            class="ace-icon fa fa-scissors bigger-120 text-black"></i>
                                                                        <span class="text-black">PO Size Cutting Breakdown</span>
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
            </div>
        </div>

        <div id="right_modal_item" v-if="rollViewModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="rollViewModal = false" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                    {{ modalTitle }} </h5>
                                <button type="button" class="close  text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;align-items: center;">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="rollViewModal = false"><i class="las la-times"></i> Close</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div v-if="loading" class="animationLoading row">
                                        <div id="container-loader">
                                            <div id="one"></div>
                                            <div id="two"></div>
                                            <div id="three"></div>
                                        </div>
                                        <div id="four"></div>
                                        <div id="five"></div>
                                        <div id="six"></div>
                                        <div id="seven"></div>
                                    </div>
                                    <div class="row" v-else>
                                        <div class="col-md-12" v-if="errorMessage">
                                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <strong>Warning! </strong> {{ errorMessage }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                        </div>
                                        <div class="col-md-10 col-lg-8 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.cpm_id" :disabled="fields.id ? true : false" :filterable="true"
                                                    @input="cutPlanData()" :options="order_list"
                                                    label="order_info" :reduce="(order) =>order.cpm_id" id="order_id"
                                                    @search="onOrderSearch" placeholder="Search order No. ...">
                                                    <template slot="no-options">
                                                        Type to search Order No. ...
                                                    </template>
                                                </v-select>
                                                <label for="order_id" class="fs-11">Order No.</label>
                                                <small v-if="errors.order_id"
                                                    class="text-danger">{{errors.order_id[0]}}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-lg-2 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required">
                                                <template>
                                                    <v-select v-model="fields.cpms_id2" @input="getMarkerSizeData()"
                                                        :options="markers" label="cut_no" :reduce="(marker) =>marker.id"
                                                        id="cut_plan" placeholder="Search Cut No ...">
                                                        <template slot="no-options">
                                                            Type to search cut no ...
                                                        </template>
                                                    </v-select>
                                                </template>
                                                <label for="cut_plan" class="fs-11">Marker No.</label>
                                                <small v-if="errors.cut_plan"
                                                    class="text-danger">{{errors.cut_plan[0]}}</small>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-primary btn-sm ml-2" style="height: 32px" @click="roll_search">
                                            <i class="las la-search"></i>
                                        </button>
                                        <!-- <div class="col-md-12 col-lg-12 table-responsive pt-0"
                                            v-if="Object.keys(markerData).length > 0">
                                            <table class="table table-bordered table-sm" id="cut-table">
                                                <thead>
                                                    <tr
                                                        v-if="typeof markerData.size_category !== 'undefined' && Object.values(markerData.size_category).length > 1">
                                                        <th colspan="2" class="text-right sticky-head">&nbsp;</th>
                                                        <th class="text-center sticky-head" :colspan="cols"
                                                            v-for="(cols,k) in markerData.size_colspan" :key="k"
                                                            :style="k=== 'REG'?'background:#fffbe6; border:1px solid #d7cc88':'background:#e6e8ff; border: 1px solid #a8ade3'">
                                                            {{ k }}</th>
                                                        <th></th>
                                                    </tr>
                                                    <tr v-if="Object.values(markerData.inseams).length > 0">
                                                        <th colspan="2" class="text-right sticky-head"><b>Inseam</b>
                                                        </th>
                                                        <th v-for="(inseam,i) in markerData.inseams" :key="i"
                                                            :colspan="inseam.colspan" class="text-center sticky-head">
                                                            {{ inseam.group_no }}</th>
                                                        <th></th>
                                                    </tr>
                                                    <tr v-else>
                                                        <th colspan="2" class="text-right sticky-head"><b>Inseam</b>
                                                        </th>
                                                        <th :colspan="markerData.sizes.length"
                                                            class="text-center sticky-head"></th>
                                                        <th></th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="2" class="text-right sticky-head1"><b><i
                                                            style="font-size: 18px;margin-right: 32px;" class="fa"
                                                            @click="po_show = !po_show"
                                                            :class="po_show ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Size</b></th>
                                                        <th v-for="(size,i) in markerData.sizes" :key="i"
                                                            class="text-center sticky-head1">{{ size.size_no }}</th>
                                                        <th class="text-center"><b>Total</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(markerData.po_sizes).length > 0 && po_show">
                                                        <tr v-for="(item,i) in Object.values(markerData.po_sizes)"
                                                            :key="i" class="drag-handle" style="cursor:grabbing;">
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td>{{ item.ref_po_no != null?item.ref_po_no:item.po_no }}
                                                            </td>
                                                            <td v-for="(size,j) in item.sizes" :key="i+'_'+j"
                                                                class="text-center"
                                                                :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">
                                                                {{ size.size_qty }}</td>
                                                            <td class="text-center" style="font-weight:bold;">
                                                                {{ item.ref_po_qty > 0?item.ref_po_qty:item.total_qty }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" class="text-right"
                                                                style="background:#ececec;"><b><i
                                                                        style="font-size: 18px;margin-right: 32px;"
                                                                        class="fa" @click="po_expand = !po_expand"
                                                                        :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                                                    Total Order Qty</b></td>
                                                            <td v-for="(size,i) in markerData.sizes" :key="i"
                                                                class="text-center"
                                                                style="font-weight:bold;background:#ececec;">
                                                                {{ size.size_order_qty }}</td>
                                                            <td class="text-center"
                                                                style="font-weight:bold;background:#ececec;">
                                                                {{ Object.values(markerData.sizes).reduce((sum, size) => parseInt(sum) + parseInt(size.size_order_qty), 0) }}
                                                            </td>
                                                        </tr>
                                                        <template v-if="po_expand">
                                                            <tr v-for="(item,i) in Object.values(markerData.po_sizes)"
                                                                :key="i+'_extra'">
                                                                <td class="text-center" style="background:#ffd68b;">
                                                                    {{ i+1 }}</td>
                                                                <td style="background:#ffd68b;">
                                                                    {{ item.ref_po_no != null?item.ref_po_no:item.po_no }}
                                                                </td>
                                                                <td v-for="(size,j) in item.sizes" :key="i+'_'+j"
                                                                    class="text-center p-0" style="background:#ffebc7;">
                                                                    {{ size.size_extra_qty }}
                                                                </td>
                                                                <td class="text-center"
                                                                    style="background:#ffd68b;font-weight:bold;">
                                                                    {{ item.total_extra_qty }}</td>
                                                            </tr>
                                                        </template>
                                                    </template>
                                                    <tr>
                                                        <td class="text-right p-0" colspan="2"><b>Ratio</b></td>
                                                        <td v-for="(size,i) in markerData.marker_sizes" :key="i+'_msize'" :style="size.cut_qty > 0 ? '' : 'background:rgb(255, 186, 186);'"  class="text-center">{{ size.cut_qty ? size.cut_qty : '' }}</td>
                                                        <td class="text-center"><b>{{ markerData.marker.total_cut_qty }} Pcs</b></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="hideEntryModal()" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                    {{ modalTitle }} </h5>
                                <button type="button" class="close  text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;align-items: center;">
                                <strong>{{ fields.st_ls }}</strong>
                                <div class="form-group has-float-label has-required mr-2">
                                    <input type="date" class="form-control bg-white font-weight-bold text-right"
                                        style="width:100px;" id="laysheet_date" v-model="fields.laysheet_date"  />
                                    <label for="laysheet_date">Date</label>
                                </div>
                                <div class="form-group has-float-label has-required mr-2">
                                    <input type="text" class="form-control bg-white font-weight-bold text-right"
                                        style="width:100px;" id="start_time" v-model="fields.start_time" readonly
                                        autocomplete="off" />
                                    <label for="start_time">Start Time</label>
                                </div>
                                <div class="form-group has-float-label has-required mr-2">
                                    <input type="text" class="form-control bg-white font-weight-bold text-right"
                                        style="width:100px;" id="end_time" v-model="fields.end_time" readonly
                                        autocomplete="off" />
                                    <label for="end_time">End Time</label>
                                </div>
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="hideEntryModal()"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                    :disabled="btnDisable" @click="modalType === 'Add' ? save() : update()"><i v-if="btnLoader"
                                        class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>
                                    {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div v-if="loading" class="animationLoading row">
                                        <div id="container-loader">
                                            <div id="one"></div>
                                            <div id="two"></div>
                                            <div id="three"></div>
                                        </div>
                                        <div id="four"></div>
                                        <div id="five"></div>
                                        <div id="six"></div>
                                        <div id="seven"></div>
                                    </div>
                                    <div class="row" v-else>
                                        <div class="col-md-12" v-if="errorMessage">
                                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <strong>Warning! </strong> {{ errorMessage }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                            </div>
                                        </div>
                                        <div class="col-md-12 pt-0">
                                            <strong class="text-danger">(*) চিহ্নিত ফিল্ডগুলো পূরণ করা বাধ্যতামূলক।</strong>
                                        </div>
                                        <div class="col-md-10 col-lg-8 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.cpm_id" :disabled="fields.id ? true : false" :filterable="true"
                                                    @input="cutPlanData()" :options="order_list"
                                                    label="order_info" :reduce="(order) =>order.cpm_id" id="order_id"
                                                    @search="onOrderSearch" placeholder="Search order No. ...">
                                                    <template slot="no-options">
                                                        Type to search Order No. ...
                                                    </template>
                                                </v-select>
                                                <label for="order_id" class="fs-11">Order No.</label>
                                                <small v-if="errors.order_id"
                                                    class="text-danger">{{errors.order_id[0]}}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-lg-2 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required">
                                                <template v-if="fields.id && modalType === 'Edit'">
                                                    <input type="text" class="form-control" id="cut_no"
                                                    :value="fields.cut_no" readonly />
                                                </template>
                                                <template v-else>
                                                    <v-select v-model="fields.cpms_id" @input="getMarkerSizeData()"
                                                        :options="markers" label="cut_no" :reduce="(marker) =>marker.id"
                                                        id="cut_plan" placeholder="Search Cut No ...">
                                                        <template slot="no-options">
                                                            Type to search cut no ...
                                                        </template>
                                                    </v-select>
                                                </template>

                                                <label for="cut_plan" class="fs-11">Marker No.</label>
                                                <small v-if="errors.cut_plan"
                                                    class="text-danger">{{errors.cut_plan[0]}}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required">
                                                <input type="text" class="form-control" id="table_no"
                                                    :value="fields.cp_table_id ? attributes.cutting_tables[fields.cp_table_id].type : null"
                                                    autocomplete="off" />
                                                <label for="table_no" class="fs-11">Table</label>
                                                <small v-if="errors.table_no"
                                                    class="text-danger">{{ errors.table_no[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required">
                                                <input type="text" class="form-control" id="table_width"
                                                    :value="fields.cp_table_id ? attributes.cutting_tables[fields.cp_table_id].width : null"
                                                    autocomplete="off" />
                                                <label for="table_width" class="fs-11">Table Width</label>
                                                <small v-if="errors.table_width"
                                                    class="text-danger">{{ errors.table_no[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                <input type="number" class="form-control" id="consumption"
                                                    v-model="fields.consumption" autocomplete="off" />
                                                <label for="consumption" class="fs-11">Consumption</label>
                                                <small v-if="errors.consumption"
                                                    class="text-danger">{{ errors.consumption[0] }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="number" class="form-control" id="marker_width"
                                                    v-model="fields.marker_width" autocomplete="off" />
                                                <label for="marker_width" class="fs-11">Marker Width</label>
                                                <small v-if="errors.marker_width"
                                                    class="text-danger">{{ errors.marker_width[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <input type="number" class="form-control" id="marker_efficiency"
                                                    v-model="fields.marker_efficiency" autocomplete="off" />
                                                <label for="marker_efficiency" class="fs-11">Marker Efficiency</label>
                                                <small v-if="errors.marker_efficiency"
                                                    class="text-danger">{{ errors.marker_efficiency[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-2 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px;padding-top: 4px;">
                                                <label for="marker_length" class="fs-11">Marker Length</label>
                                                <div class="custom-input-div">
                                                    <div style="position: relative;margin-right: 5px;">
                                                        <input type="number" class="form-control" id="marker_length"
                                                            v-model="fields.marker_length_yds"
                                                            @input="markerLengthCalculation" />
                                                        <span class="custom-input-tag">Yds</span>
                                                    </div>
                                                    <div style="position: relative;">
                                                        <input type="number" class="form-control" id="marker_length"
                                                            v-model="fields.marker_length_inch"
                                                            @input="markerLengthCalculation" />
                                                        <span class="custom-input-tag">Inch</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-2 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px;padding-top: 4px;">
                                                <label for="marker_length" class="fs-11">Lay Length</label>
                                                <div class="custom-input-div">
                                                    <div style="position: relative;margin-right: 5px;">
                                                        <input type="text" class="form-control" id="marker_length"
                                                            v-model="fields.lay_length_yds" readonly />
                                                        <span class="custom-input-tag">Yds</span>
                                                    </div>
                                                    <div style="position: relative;">
                                                        <input type="text" class="form-control" id="marker_length"
                                                            v-model="fields.lay_length_inch" readonly />
                                                        <span class="custom-input-tag">Inch</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="pattern_group"
                                                    v-model="fields.pattern_group" autocomplete="off" />
                                                <label for="pattern_group" class="fs-11">Pattern Group</label>
                                                <small v-if="errors.pattern_group"
                                                    class="text-danger">{{ errors.pattern_group[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="sg_group" readonly
                                                    :value="fields.sg_group.join('+')" autocomplete="off" />
                                                <label for="sg_group" class="fs-11">S.G. Group</label>
                                                <small v-if="errors.sg_group"
                                                    class="text-danger">{{ errors.sg_group[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="parimeter"
                                                    v-model="fields.parimeter" autocomplete="off" />
                                                <label for="parimeter" class="fs-11">Parimeter</label>
                                                <small v-if="errors.parimeter"
                                                    class="text-danger">{{ errors.parimeter[0] }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <div class="custom-input-div">
                                                    <input type="radio" id="shade_type_1"
                                                    v-model="fields.shade_type" autocomplete="off" value="1" /> Twill
                                                    <input type="radio" id="shade_type_2" class="ml-3"
                                                    v-model="fields.shade_type" autocomplete="off" value="2" /> Cot
                                                </div>
                                                <label for="parimeter" class="fs-11">Lay Type</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-lg-1 pr-0 pt-0">
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fields.marker_type"
                                                                :options="Object.values(marker_types)"
                                                                label="key"
                                                                :reduce="(b) => b.value" id="marker_type"
                                                                placeholder="Marker Type"
                                                                style="font-weight: normal;color: #758489;">
                                                            </v-select>
                                                <label for="parimeter" class="fs-11">Marker Type</label>
                                            </div>
                                        </div>

                                        <div class="col-md-12 col-lg-12 table-responsive pt-0"
                                            v-if="Object.keys(markerData).length > 0">
                                            <table class="table table-bordered table-sm" id="cut-table">
                                                <thead>
                                                    <tr
                                                        v-if="typeof markerData.size_category !== 'undefined' && Object.values(markerData.size_category).length > 1">
                                                        <th colspan="2" class="text-right sticky-head">&nbsp;</th>
                                                        <th class="text-center sticky-head" :colspan="cols"
                                                            v-for="(cols,k) in markerData.size_colspan" :key="k"
                                                            :style="k=== 'REG'?'background:#fffbe6; border:1px solid #d7cc88':'background:#e6e8ff; border: 1px solid #a8ade3'">
                                                            {{ k }}</th>
                                                        <th></th>
                                                    </tr>
                                                    <tr v-if="Object.values(markerData.inseams).length > 0">
                                                        <th colspan="2" class="text-right sticky-head"><b>Inseam</b>
                                                        </th>
                                                        <th v-for="(inseam,i) in markerData.inseams" :key="i"
                                                            :colspan="inseam.colspan" class="text-center sticky-head">
                                                            {{ inseam.group_no }}</th>
                                                        <th></th>
                                                    </tr>
                                                    <tr v-else>
                                                        <th colspan="2" class="text-right sticky-head"><b>Inseam</b>
                                                        </th>
                                                        <th :colspan="markerData.sizes.length"
                                                            class="text-center sticky-head"></th>
                                                        <th></th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="2" class="text-right sticky-head1"><b><i
                                                            style="font-size: 18px;margin-right: 32px;" class="fa"
                                                            @click="po_show = !po_show"
                                                            :class="po_show ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i> Size</b></th>
                                                        <th v-for="(size,i) in markerData.sizes" :key="i"
                                                            class="text-center sticky-head1">{{ size.size_no }}</th>
                                                        <th class="text-center"><b>Total</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="Object.values(markerData.po_sizes).length > 0 && po_show">
                                                        <tr v-for="(item,i) in Object.values(markerData.po_sizes)"
                                                            :key="i" class="drag-handle" style="cursor:grabbing;">
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td>{{ item.ref_po_no != null?item.ref_po_no:item.po_no }}
                                                            </td>
                                                            <td v-for="(size,j) in item.sizes" :key="i+'_'+j"
                                                                class="text-center"
                                                                :style="parseInt(size.size_qty) === 0 ? 'background:#ffbaba;' : ''">
                                                                {{ size.size_qty }}</td>
                                                            <td class="text-center" style="font-weight:bold;">
                                                                {{ item.ref_po_qty > 0?item.ref_po_qty:item.total_qty }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2" class="text-right"
                                                                style="background:#ececec;"><b><i
                                                                        style="font-size: 18px;margin-right: 32px;"
                                                                        class="fa" @click="po_expand = !po_expand"
                                                                        :class="po_expand ? 'fa-minus-square text-danger' : 'fa-plus-square text-success'"></i>
                                                                    Total Order Qty</b></td>
                                                            <td v-for="(size,i) in markerData.sizes" :key="i"
                                                                class="text-center"
                                                                style="font-weight:bold;background:#ececec;">
                                                                {{ size.size_order_qty }}</td>
                                                            <td class="text-center"
                                                                style="font-weight:bold;background:#ececec;">
                                                                {{ Object.values(markerData.sizes).reduce((sum, size) => parseInt(sum) + parseInt(size.size_order_qty), 0) }}
                                                            </td>
                                                        </tr>
                                                        <template v-if="po_expand">
                                                            <tr v-for="(item,i) in Object.values(markerData.po_sizes)"
                                                                :key="i+'_extra'">
                                                                <td class="text-center" style="background:#ffd68b;">
                                                                    {{ i+1 }}</td>
                                                                <td style="background:#ffd68b;">
                                                                    {{ item.ref_po_no != null?item.ref_po_no:item.po_no }}
                                                                </td>
                                                                <td v-for="(size,j) in item.sizes" :key="i+'_'+j"
                                                                    class="text-center p-0" style="background:#ffebc7;">
                                                                    {{ size.size_extra_qty }}
                                                                </td>
                                                                <td class="text-center"
                                                                    style="background:#ffd68b;font-weight:bold;">
                                                                    {{ item.total_extra_qty }}</td>
                                                            </tr>
                                                        </template>
                                                    </template>
                                                    <tr>
                                                        <td class="text-right p-0" colspan="2"><b>Ratio</b></td>
                                                        <td v-for="(size,i) in markerData.marker_sizes" :key="i+'_msize'" :style="size.cut_qty > 0 ? '' : 'background:rgb(255, 186, 186);'"  class="text-center">{{ size.cut_qty ? size.cut_qty : '' }}</td>
                                                        <td class="text-center"><b>{{ markerData.marker.total_cut_qty }} Pcs</b></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12  col-lg-12 table-responsive pt-0" style="height: 500px;">
                                            <table class="table table-bordered table-sm roll-table" style="width:100%;">
                                                <thead>
                                                    <!-- <tr class="sticky-1">
                                                        <td class="text-center"><i class="search-icon fa"
                                                                :class="roll_loader ? 'fa-spin fa-spinner' : 'fa-search'"></i>
                                                        </td>
                                                        <td colspan="10">
                                                            <input ref="rolls" type="text" class="form-control"
                                                                v-model="rolls" @keyup="searchRoll"
                                                                placeholder="Search Roll No." />
                                                        </td>
                                                    </tr> -->
                                                    <tr class="sticky-1">
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-sm btn-outline-success" @click="rollListModalShow()" title="Show Rolls"><i class="fa fa-th-list"></i></button>
                                                        </td>
                                                        <td colspan="4" class="text-center"><b>Total</b></td>
                                                        <td class="text-center"><b>{{ fields.total_fabric_qty }}</b></td>
                                                        <td class="text-center"><b>{{ fields.total_lay }}</b></td>
                                                        <td class="text-center"><b></b></td>
                                                        <td class="text-center"><b>{{ fields.total_fabric_used_qty }}</b></td>
                                                        <td class="text-center"><b>{{ fields.total_fabric_remaining_qty }}</b></td>
                                                        <td class="text-center"><b>{{ fields.total_fabric_short_qty }}</b></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr class="text-center sticky-2">
                                                        <th>
                                                            <!-- <button class="btn btn-sm btn-outline-danger" type="button"
                                                                @click="removeAllRolls()"><i
                                                                    class="fa fa-trash"></i></button> -->
                                                        </th>
                                                        <th>SL</th>
                                                        <th>Roll No</th>
                                                        <th>Shade</th>
                                                        <th>Shrinkage</th>
                                                        <th>Yard Qty</th>
                                                        <th style="width: 175px;">No. Of Lay</th>
                                                        <th>Total Lay</th>
                                                        <th>Fabric Use In Lay (Yds)</th>
                                                        <th style="width:150px;">Balance End Bit (Yds)</th>
                                                        <th style="width: 110px;white-space: nowrap;">Access(+)/Short(-) (Yds)</th>
                                                        <th>Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <template v-if="fields.rolls.length > 0">
                                                        <tr v-for="(roll,i) in fields.rolls" :key="i">
                                                            <td class="text-center">
                                                                <div class="d-flex justify-content-between">
                                                                    <button type="button" :disabled="(rollBtnDisable && i===rollIndex) || (sameRollFirstIndex.includes(i))"
                                                                    class="btn btn-sm btn-outline-warning mr-2" title="Reuse Roll"
                                                                    @click="reuseRoll(roll,i)"><i class="fa fa-arrow-circle-o-down"></i></button>
                                                                <button type="button" title="Remove Roll" :disabled="(rollBtnDisable && i===rollIndex) || (sameRollFirstIndex.includes(i))"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    @click="removeRoll(roll,i)"><i
                                                                        class="fa fa-trash"></i></button>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td class="text-center">{{ roll.roll_no }}</td>
                                                            <td class="text-center">{{ roll.shade }}</td>
                                                            <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                            <td class="text-center">{{ roll.qty }}</td>
                                                            <td class="text-center">
                                                                <div class="d-flex">
                                                                    <button type="button"
                                                                        class="btn btn-outline-danger btn-sm" 
                                                                        @click="(roll.lay > 0 ? roll.lay-- : 0);calculateRollData(roll)"
                                                                        :disabled="parseInt(roll.lay) === 0 || sameRollFirstIndex.includes(i) ? true : false"><i
                                                                            class="fa fa-chevron-down"></i></button>
                                                                    <input type="number" v-model="roll.lay"
                                                                        class="form-control text-center" :disabled="sameRollFirstIndex.includes(i)"
                                                                        @input="calculateRollData(roll)"
                                                                        :id="`lay_${i}`"
                                                                        style="width: 80px;margin:0 3px;">
                                                                    <button type="button" :disabled="sameRollFirstIndex.includes(i)"
                                                                        class="btn btn-outline-success btn-sm"
                                                                        @click="roll.lay++;calculateRollData(roll)"><i
                                                                            class="fa fa-chevron-up"></i></button>
                                                                </div>
                                                            </td>
                                                            <td class="text-center">{{ roll.total_lay }}</td>
                                                            <td class="text-center">{{ roll.used_qty }}</td>
                                                            <td class="text-center">
                                                                <input type="number" v-model.number="roll.remaining_qty"
                                                                        class="form-control text-center" :disabled="sameRollFirstIndex.includes(i)"
                                                                        @input="calculateRollUsedData(roll)"
                                                                        :id="`remaining_qty_${i}`" :min="0"
                                                                        style="width: 150px;margin:0 3px;">

                                                            </td>
                                                            <td class="text-center">
                                                               {{ roll.short_qty }}
                                                            </td>
                                                            <td>
                                                                <input type="text" v-model="roll.remarks"
                                                                    class="form-control" :id="`remarks_${i}`">
                                                            </td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td colspan="12" class="text-center text-danger">কোনো রোল নির্বাচিত হয়নি</td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-12 col-lg-12 pr-0 pt-4">
                                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                <textarea class="form-control" id="remarks"
                                                    v-model="fields.remarks" autocomplete="off"></textarea>
                                                <label for="remarks">Remarks</label>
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
        <div id="right_modal_item" v-if="rollListModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="rollListModal = false" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Roll List</h5>
                                
                            </div>
                            <div class="col-md-7 p-0" v-if="show_me">
                                <strong class="text-danger">অর্ডার/কালার বা রোলের পরিমাণে সমস্যা হলে ঠিক করে ‘Roll Refresh’ ক্লিক করুন—পেজ রিফ্রেশ দরকার নেই।</strong>
                            </div>
                            <div class="col-md-2 text-right p-0" style="display: flex;justify-content: end;">
                                <button v-if="show_me" type="button" class="btn btn-success btn-sm text-white mr-3" @click="resyncRoll"><i class="fa fa-refresh"></i> Refresh Roll</button>
                                <!-- <button type="button" class="btn btn-primary btn-sm text-white" @click="confirmRolls"><i class="las la-check"></i> Confirm</button> -->
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12  col-lg-12 table-responsive pt-0" style="height: 650px;">
                                            <table class="table table-bordered table-sm roll-table" style="width:100%;">
                                                <thead>
                                                    <tr class="text-center sticky-1">
                                                        <th>
                                                            <!-- <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input" id="select_all" v-model="checkAll" @click="select_all()">
                                                                <label class="custom-control-label" for="select_all"></label>
                                                            </div> -->
                                                        </th>
                                                        <th>SL</th>
                                                        <th>Roll No</th>
                                                        <th>Supplier Roll No</th>
                                                        <th>Shade</th>
                                                        <th>Shrinkage Group</th>
                                                        <th>Qty (Yds)</th>
                                                        <th>Order No.</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="sticky-4">
                                                        <td></td>
                                                        <td></td>
                                                        <td><input type="text" v-model="rollSearch.roll_no" class="form-control" placeholder="Search Roll No"/></td>
                                                        <td><input type="text" v-model="rollSearch.sup_roll_no" class="form-control" placeholder="Search Supplier Roll No"/></td>
                                                        <td><input type="text" v-model="rollSearch.shade" class="form-control" placeholder="Search Shade"/></td>
                                                        <td><input type="text" v-model="rollSearch.shrinkage_group" class="form-control" placeholder="Search Shrinkage Group"/></td>
                                                        <td colspan="2" class="text-right"><button type="button" class="btn btn-sm btn-outline-danger" @click="resetRollSearch"><i class="fa fa-undo" aria-hidden="true"></i> Reset</button></td>
                                                    </tr>
                                                    <template v-if="orderColorRollList.length > 0">
                                                        <tr v-for="(roll,i) in orderColorRollList" :key="i" :class="roll.temp_stage === 'yes' ? 'table-danger' : ''">
                                                            <td class="text-center">
                                                                
                                                                <template v-if="addedRolls.includes(roll.roll_no)">
                                                                    <i class="fa fa-check-square text-primary check-icon"></i>
                                                                </template>
                                                                <template v-else>
                                                                    <div class="custom-control custom-checkbox" v-if="roll.temp_stage === 'no' && show_me">
                                                                        <input type="checkbox" class="custom-control-input" :id="`select_all_${roll.roll_no}`" @change="select_single_item(roll.roll_no)">
                                                                        <label class="custom-control-label" :for="`select_all_${roll.roll_no}`"></label>
                                                                    </div>
                                                                </template>
                                                                    
                                                                

                                                            </td>
                                                            <td class="text-center">{{ i+1 }}</td>
                                                            <td class="text-center">{{ roll.roll_no }} {{ roll.temp_stage === 'yes' ? `(এই রোলটি ব্যবহৃত হচ্ছে ${roll.roll_using_by}) দ্বারা` : '' }}</td>
                                                            <td class="text-center">{{ roll.sup_roll_no }}</td>
                                                            <td class="text-center">{{ roll.shade }}</td>
                                                            <td class="text-center">{{ roll.shrinkage_group }}</td>
                                                            <td class="text-center">{{ roll.qty }}</td>
                                                            <td class="text-center">{{ roll.os_order_code ? roll.os_order_code : roll.order_code }}</td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td colspan="8" class="text-center text-danger">No Roll Data Found</td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div id="right_modal_item" v-if="isScanning" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-3 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="isScanning = false;stopScanner();" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Scan Barcode For Part Replacement</h5>
                                <button type="button" class="close  text-white" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="col-md-9 text-right p-0" style="display: flex;justify-content: end;">
                                <button @click="toggleCamera" type="button" class="btn btn-sm btn-success">{{ this.currentFacingMode === 'user' ? 'Show Back Camera' : 'Show Front Camera' }}</button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div v-show="isScanning" id="scanner" style="width: 75%; margin: 0 auto;"></div>
                    </div>
                </div>
            </div>
        </div>

        <ViewModal v-if="viewModal" :item="view_data" @hideModal="viewModal = false"  />
        <PanelReplacementModal v-if="panelModal" :item="view_data" @hideModal="panelModal = false"  />
        <PartReplacementModal v-if="partModal" :item="view_data" @hideModal="partModal = false"  />
        <BundleEntryModal  v-if="statementModal" :item="statementData" @hideModal="statementModal = false" />
        <BundleGenerateModal v-if="bundleGenerateModal" :item="statementData"  @hideModal="bundleGenerateModal = false" />
        <PoSizeBreakdownReconciliation v-if="poSizeBreakdownModal" :item="view_data" @hideModal="poSizeBreakdownModal = false" />
        <RollReAllocation v-if="rollReAllocation" :attributes="attributes" @hideModal="rollReAllocation = false"></RollReAllocation>


        <div id="right_modal_item" v-if="rollIssueModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-5 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="rollIssueModal = false" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Laysheet Rolls Qty and End bit Mismatch</h5>
                            </div>
                            <div class="col-md-7 text-right p-0" style="display: flex;justify-content: end;">
                                <button @click="updateRollQtyandEndbit()" type="button" class="btn btn-sm btn-primary" :disabled="btnLoader"><i v-if="btnLoader"
                                        class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Update</button>
                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="col-md-12">
                            <strong class="text-danger">আপনি এই লেইশিটটি অনুমোদন করতে পারবেন না, কারণ এটি ব্যাক করে ডাটা পরিবর্তন করা হয়েছে। এর ফলে নিচে উল্লেখিত রোলগুলোর পরিমাণ (Roll Qty) এবং অবশিষ্ট পরিমাণ (End Bit Qty)-এ সমস্যা দেখা দিয়েছে। উক্ত রোলগুলোর ডাটা সংশোধন করলে আপনি লেইশিটটি অনুমোদন করতে পারবেন।</strong>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th>Roll No</th>
                                        <th>Laysheet No</th>
                                        <th>Roll Qty (Yds)</th>
                                        <th>Lay</th>
                                        <th>Used Qty (Yds)</th>
                                        <th>End Bit Qty (Yds)</th>
                                        <th>Access(+)/Short(-) (Yds)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="Object.values(rollIssueData).length">
                                        <template v-for="(roll,roll_no) in rollIssueData">
                                            <tr v-for="(lr,i) in roll" :key="`${roll_no}_${i}`">
                                                <td class="text-center" v-if="i===0" :rowspan="roll.length" style="vertical-align: top !important;">{{ roll_no }}</td>
                                                <td class="text-center">{{ lr.ls_id }}</td>
                                                <td class="text-center" :class="Number(lr.first_status) === 1 ? 'table-danger' : ''">
                                                    <template v-if="i===0">{{ lr.qty }}</template>
                                                    <template v-else>
                                                        <input type="number" v-model="lr.qty" @input="updateRollQty(roll,i)" class="form-control bg-white text-center" :id="`${roll_no}_${i}_qty`">
                                                    </template>
                                                    
                                                </td>
                                                <td class="text-center">{{ lr.lay }}</td>
                                                <td><input type="number" v-model="lr.used_qty" @input="updateRollQty(roll,i)" class="form-control bg-white text-center" :id="`${roll_no}_${i}_used_qty`"></input></td>
                                                <td :class="Number(lr.last_status) === 1 ? 'table-danger' : ''"><input type="number" @input="updateRollEndBitQty(roll,i)" v-model="lr.remaining_qty" class="form-control bg-white text-center" :id="`${roll_no}_${i}_remaining_qty`"></input></td>
                                                <td><input type="number" v-model="lr.short_qty" class="form-control bg-white text-center" :id="`${roll_no}_${i}_short_qty`"></input></td>

                                            </tr>
                                            <tr>
                                                <td colspan="2" class="text-right"><b>{{ roll_no }} Total</b></td>
                                                <td class="text-center"><b>{{ roll[0]?.qty }}</b></td>
                                                <td class="text-center"><b>{{ (roll.reduce((total,{lay}) => Number(total)+Number(lay||0),0)) }}</b></td>
                                                <td class="text-center"><b>{{ (roll.reduce((total,{used_qty}) => Number(total)+Number(used_qty||0),0)).toFixed(2) }}</b></td>
                                                <td class="text-center"><b>{{ roll[roll.length-1]?.remaining_qty }}</b></td>
                                                <td class="text-center"><b>
                                                    {{ rollShortAccess(roll) }}
                                                </b></td>
                                            </tr>
                                        </template>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="right_modal_item" v-if="tempRollModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 d-flex p-0 m-0">
                            <div class="col-md-5 text-left d-flex p-0">
                                <a class="view prev_btn-job" @click="tempRollModal = false" >
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Temporary Locked Roll List</h5>
                            </div>
                            <div class="col-md-7 text-right p-0" style="display: flex;justify-content: end;">

                            </div>
                        </div>

                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        
                        <div class="col-md-12">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th>Roll No</th>
                                        <th>Added By</th>
                                        <th>Date & TIme</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    <template v-if="tempRollLoader">
                                        <tr><td class="text-center" colspan="4"><i class="fa fa-spinner fa-spin text-primary"></i></td></tr>
                                    </template>
                                    <template v-else>
                                        <tr class="sticky-4">
                                            <td colspan="4"><input type="search" v-model="tempRollSearch.roll_no"  class="form-control" placeholder="Search Roll No"/></td>
                                           
                                        </tr>
                                        <template v-if="tempRollList.length">
                                            <tr v-for="(roll,i) in tempRollList" :key="`${i}`">
                                                <td class="text-center">{{ roll.roll_no }}</td>
                                                <td class="text-center">{{ roll.username }}</td>
                                                <td class="text-center">{{ roll.datetime }}</td>
                                                <td class="text-center">
                                                    <button type="button" title="Remove Roll" :disabled="(rollBtnDisable && i===rollIndex) || (sameRollFirstIndex.includes(i))"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    @click="removeTempRoll(roll.roll_no)"><i
                                                                        class="fa fa-trash"></i></button>
                                                </td>
                                            </tr>
                                    </template>
                                    </template>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from 'moment-timezone';
import { Html5Qrcode } from "html5-qrcode";
import ViewModal from './ViewModal.vue';
import PanelReplacementModal from './PanelReplacementModal.vue';
import PartReplacementModal from './PartReplacementModal.vue';
import BundleGenerateModal from './BundleGenerateModal.vue';
import BundleEntryModal from './BundleEntryModal.vue';
import PoSizeBreakdownReconciliation from './PoSizeBreakdownReconciliation.vue';
import RollDetails from '@/components/Store-Inventory/RollDetails.vue';
import RollReAllocation from './RollReAllocation.vue';
export default {
    name:'Laysheet',
    props: ['attributes'],
    components: {ViewModal,PanelReplacementModal,PartReplacementModal,BundleEntryModal,BundleGenerateModal,PoSizeBreakdownReconciliation,RollDetails, RollReAllocation},
    data() {
        return {
            base_url:window.location.origin,
            loading:false,
            show_me: true,
            rollViewModal: false,
            btnLoader:false,
            btnDisable:false,
            approvalBtnLoader:false,
            rollReAllocation:false,
            approvalIndex:null,
            dialog: false,
            viewModal: false,
            bundleGenerateModal: false,
            statementModal: false,
            statementData: {},
            poSizeBreakdownModal: false,
            currentDate:null,
            modalType:'Add',
            modalTitle:'',
            order_consumption:'',
            fields:{},
            markerData:{},
            view_data:{},
            errors:{},
            order_list:[],
            markers:[],
            laysheet_id:null,
            date_change:false,
            lay_index:null,
            editIndex:'',
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/production/laysheet-data-list",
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
                        textAlign:'center'
                    },
                    {
                        title: "ERP Code",
                        type: "text",
                        key: "id",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center',
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "hr_unit_short_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "b_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Style",
                        type: "text",
                        key: "stl_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },

                    {
                        title: "Order",
                        type: "text",
                        key: "order_code",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Order Qty",
                        type: "text",
                        key: "order_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Color",
                        type: "text",
                        key: "clr_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "Color Qty",
                        type: "text",
                        key: "clr_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Marker No",
                        type: "text",
                        key: "marker_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Cut No",
                        type: "text",
                        key: "cut_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Cut SL",
                        type: "text",
                        key: "st_ls",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Cut Qty",
                        type: "text",
                        key: "total_fabric_cutting_qty",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Total Lay",
                        type: "text",
                        key: "total_lay",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Date",
                        type: "text",
                        key: "laysheet_date",
                        isVisible: true,
                        orderable: false,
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
                        title: "Generated By",
                        type: "text",
                        key: "creator",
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
                filter: {
                    ls_code:null,
                    hr_unit_short_name:null,
                    mr_buyer_b_id:null,
                    stl_no:null,
                    order_code:null,
                    order_qty:null,
                    clr_name:null,
                    clr_qty:null,
                    marker_no:null,
                    cut_no:null,
                    status:null,
                    from_date:null,
                    to_date:null
                },
            },
            rolls:"",
            roll_loader:false,
            po_expand:false,
            po_show:false,
            intervalId: null,
            keepAliveInterval:null,
            orderRolls:[],
            selectedOrderRolls:null,
            checkAll:false,
            rollListModal:false,
            panelModal:false,
            partModal:false,
            rollSearch:{
                roll_no:null,
                sup_roll_no:null,
                shade:null,
                shrinkage_group:null
            },
            poSizeData:[],
            laysheet_status:[{key:'Sent For Approval',value:1},{key:'Approved',value:2},{key:'Reject',value:3},{key:'Pending',value:4}],
            marker_types:[{key:'Regular',value:1},{key:'Salvage',value:2},{key:'Block',value:3}],
            barcode:'',
            html5QrCode: null,
            currentFacingMode: 'user',
            isScanning: false,
            errorMessage:null,
            rollIndex:null,
            rollBtnDisable:false,
            lockedRollIndex:[],
            sameRollFirstIndex:[],
            sameRoll:[],
            orders_ids:[],
            os_order_ids:[],
            clr_id:[],
            rollIssueModal:false,
            rollIssueData:[],
            rollIssueLayId:null,
            temp_roll_list:[],
            tempRollModal:false,
            tempRollSearch:{
                roll_no:null
            },
            tempRollLoader:false
        };
    },
    created(){

    },
    computed:{
        orderColorRollList()
        {
            if (this.orderRolls.length > 0) {
                const rollData = Array.from(this.orderRolls).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.rollSearch).some(value => (value || '').trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.rollSearch).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if ((conditionValue || '').trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return rollData;
            }
            return [];
        },
        tempRollList()
        {
            if (this.temp_roll_list.length > 0) {
                const rollData = Array.from(this.temp_roll_list).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.tempRollSearch).some(value => (value || '').trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.tempRollSearch).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if ((conditionValue || '').trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return rollData;
            }
            return [];
        },
        addedRolls()
        {
            return this.fields.rolls.length > 0 ? this.fields.rolls.map(roll => roll.roll_no) : [];
        }
    },
    mounted() {

        this.getListData();
        this.currentDate = moment().format('YYYY-MM-DD');
        // let touchStartY = 0;

        // const onTouchStart = (e) => {
        //     touchStartY = e.touches[0].clientY;
        // };

        // const onTouchMove = (e) => {
        //     const currentY = e.touches[0].clientY;
        //     const scrollTop = document.body.scrollTop || document.documentElement.scrollTop;

        //     if (scrollTop <= 0 && currentY > touchStartY) {
        //         // User is pulling down from top — block it
        //         e.preventDefault();
        //     }
        // };

        // // Add listeners to the body, not just window
        // document.body.addEventListener('touchstart', onTouchStart, { passive: false });
        // document.body.addEventListener('touchmove', onTouchMove, { passive: false });

        // // Clean up to avoid memory leaks
        // this.$once('hook:beforeDestroy', () => {
        //     document.body.removeEventListener('touchstart', onTouchStart);
        //     document.body.removeEventListener('touchmove', onTouchMove);
        // });
    },

    watch: {
        "fields.rolls": function () {
            this.fields.sg_group = this.fields.rolls.length > 0 ? [...new Set(this.fields.rolls.map(item => item.shrinkage_group).filter(group => group && group.trim() !== ''))].sort() : [];

        },
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getListData();
            }, 1000);
        },
        "options.filter.ls_code": function () {
                this.getListData();
            },
        "options.filter.hr_unit_short_name": function () {
                this.getListData();
            },
        "options.filter.mr_buyer_b_id": function () {
                this.getListData();
            },
        "options.filter.stl_no": function () {
                this.getListData();
            },
        "options.filter.order_code": function () {
                this.getListData();
            },
        "options.filter.order_qty": function () {
                this.getListData();
            },
        "options.filter.clr_name": function () {
                this.getListData();
            },
        "options.filter.clr_qty": function () {
                this.getListData();
            },
        "options.filter.marker_no": function () {
                this.getListData();
            },
        "options.filter.cut_no": function () {
                this.getListData();
            },
        "options.filter.status": function () {
                this.getListData();
            },
    },

    methods: {
        rollShortAccess(roll)
        {
            const qty = (Number(roll[0]?.qty) - (Number(roll.reduce((total,{used_qty}) => Number(total)+Number(used_qty||0),0))+Number(roll[roll.length-1]?.remaining_qty))).toFixed(2);
            return Number(qty) > 0 ? -qty : Math.abs(qty);
        },
        toggleScanner() {
            this.isScanning = !this.isScanning;
            if (this.isScanning) {
                this.$nextTick(() => {
                    this.startScanner();
                });
            } else {
                this.stopScanner();
            }
        },
        startScanner() {
            const scannerId = "scanner";
            this.html5QrCode = new Html5Qrcode(scannerId);
            const config = {
                fps: 30, // Adjusted for optimal performance
                qrbox: (viewfinderWidth, viewfinderHeight) => {
                const minEdgePercentage = 1; // 70% of the smaller edge
                const minEdgeSize = Math.min(viewfinderWidth, viewfinderHeight);
                const qrboxSize = Math.floor(minEdgeSize * minEdgePercentage);
                return {
                    width: qrboxSize,
                    height: qrboxSize
                };
                },
                aspectRatio: 16 / 9,
                videoConstraints: {
                    facingMode: this.currentFacingMode // Use "environment" for back camera
                }
            };

            this.html5QrCode
                .start(
                { facingMode: this.currentFacingMode },
                config,
                (decodedText) => {
                    this.barcode = decodedText;
                    this.getLaysheetSearch(); // Invoke the search method after scanning
                    this.toggleScanner(); // Auto-close after scan
                },
                (error) => {
                    // console.warn("QR Scan Error:", error);
                }
                )
                .catch((err) => {
                    console.error("Scanner start failed:", err);
                });
        },
        stopScanner() {
            if (this.html5QrCode) {
                this.html5QrCode.stop().then(() => {
                this.html5QrCode.clear();
                }).catch((err) => {
                console.error("Failed to stop scanner", err);
                });
            }
        },
        async toggleCamera() {
            try {
                await this.stopScanner();
                this.currentFacingMode = this.currentFacingMode === 'user' ? 'environment' : 'user';
                await this.startScanner();
            } catch (err) {
                console.error("Error toggling camera:", err);
            }
        },
        getLaysheetSearch()
        {
            if(this.barcode.length >= 3)
            {
                axios.post(`/production/laysheet-barcode-scan`,{barcode:this.barcode})
                    .then((res) => {

                        if(res.data.status === 'success')
                        {
                            this.view_data = res.data.value;
                            this.partModal = true;
                        }else{
                            $.notify(res.data.message,res.data.status);
                        }
                    });
            }
        },
        changeLaysheetDate(row)
        {
            if(confirm(`Are you sure to change laysheet date Order ${JSON.parse(row.order_data).length > 0 ? JSON.parse(row.order_data).map(item => item.order_code).join(', ') : ''} Color ${JSON.parse(row.clr_data).length > 0 ? JSON.parse(row.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ') : ''} Color Qty: ${row.clr_qty} Cut No. ${row.cut_no}`))
            {
                axios.post(`/production/laysheet-date-change`,{id:row.id,laysheet_date:row.laysheet_date})
                    .then((res) => {
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.date_change = false;
                            this.lay_index = null;
                        }
                    });
            }
        },
        poSizeBreakdown(row)
        {
            this.view_data = row;
            this.poSizeBreakdownModal = true;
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
                    this.options.filter[keyIndex] = "";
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
        resetRollSearch()
        {
            this.rollSearch = {
                roll_no:null,
                shade:null,
                shrinkage_group:null
            };
        },

        roll_search(){
            this.resetRollSearch();
            this.rollListModal = true;
            this.selectedOrderRolls = null;
            this.show_me = false;
        },

        rollListModalShow()
        {
            if(!this.fields.marker_width || !this.fields.marker_efficiency || !this.fields.marker_length_yds || !this.fields.lay_length_yds || !this.fields.marker_type)
            {
                $.notify("তারকা (*) চিহ্নযুক্ত ইনপুট ফিল্ডগুলো আগে পূরণ করুন।","error");
                return;
            }
            this.resetRollSearch();
            this.checkAll = false;
            this.rollListModal = true;
            this.selectedOrderRolls = null;
            this.show_me = true;
        },
        // select_all()
        // {
        //     this.checkAll = !this.checkAll;
        //     this.selectedOrderRolls = this.checkAll && this.orderColorRollList.length > 0 ? this.orderColorRollList.map(item => item.roll_no) : [];
        // },
        select_single_item(roll_no)
        {
            
                const roll_data = this.orderRolls.find(item => roll_no === item.roll_no);
                const lastIndex = this.fields.rolls.length - 1;
                if(this.fields.rolls.length > 1)
                {
                    
                    if(Number(this.fields.rolls[lastIndex].lay) <= 0 || Number(this.fields.rolls[lastIndex].used_qty) <= 0)
                    {
                        $.notify(`${this.fields.rolls[lastIndex].roll_no} উক্ত রোলের লে এবং ব্যবহৃত কাপড়ের পরিমাণ উল্লেখ করুন আগে।`,'error');
                        return;
                    }
                }
                if(this.fields.rolls.length > 0 && !this.fields.id)
                {
                    this.rollIndex=0;
                    this.captureLaysheetDataImmediately();
                }else if(this.fields.rolls.length > 0 && this.fields.id){
                    this.rollIndex = lastIndex;
                    const lastRoll = this.fields.rolls[lastIndex];
                    if (lastRoll && !lastRoll.id)
                    {
                        this.storeLaysheetRollData(lastRoll);
                    }
                }
                const exists = this.fields.rolls.some(r => r.roll_no === roll_data.roll_no);

                if (!exists) {
                    this.fields.rolls.push({ ...roll_data }); // shallow copy (ok if no deep nested)
                }
                this.rollTempStage(this.fields.rolls[this.fields.rolls.length - 1].roll_no,'add');
                this.calculateLay();
                this.rollListModal = false;
            
        },
        calculateLay()
        {
            if(parseFloat(this.fields.lay_length) > 0)
            {

                this.fields.rolls.forEach(roll => {
                    if(parseInt(roll.lay) === 0 || roll.lay === null)
                    {
                        roll.lay = parseFloat(this.fields.lay_length) > 0 ? Math.floor(parseFloat(roll.qty)/parseFloat(this.fields.lay_length)) : null;
                        roll.used_qty = (parseFloat(this.fields.lay_length||0) * parseFloat(roll.lay||0)).toFixed(2);
                        if(Number(roll.used_qty) <= 0) return;
                        roll.remaining_qty = parseFloat(roll.qty||0) - parseFloat(roll.used_qty||0) > 0 ? (parseFloat(roll.qty||0) - parseFloat(roll.used_qty||0)).toFixed(2) : 0;
                        const short_qty = parseFloat(roll.qty||0) - (parseFloat(roll.used_qty||0) + parseFloat(roll.remaining_qty||0));
                        roll.short_qty = parseFloat(short_qty) > 0 ? -Number(short_qty).toFixed(2) : Number(Math.abs(short_qty)).toFixed(2);
                    }

                });
                this.rollLayCalculate();
                this.calculateTotal();
            }
        },
        rollLayCalculate()
        {
            let ttl_lay = 0;
            this.fields.rolls.forEach(roll => {
                ttl_lay = parseInt(ttl_lay) + parseInt(roll.lay||0);
                roll.total_lay = ttl_lay;
            });
        },
        resetForm()
        {
            this.po_show= false;
            this.fields = {
                id:"",
                laysheet_date:this.attributes.current_date,
                cpm_id:"",
                cp_marker_id:"",
                cpms_id:"",
                cpms_id2: "",
                table_no:"",
                marker_no:"",
                marker_width:"",
                marker_length_yds:"",
                marker_length_inch:"",
                marker_length:"",
                lay_length_yds:"",
                lay_length_inch:"",
                lay_length:"",
                pattern_group:"",
                sg_group:[],
                cp_table_id:"",
                cp_table_width:"",
                consumption:"",
                po_no:"",
                start_time:"",
                end_time:"",
                marker_efficiency:"",
                total_fabric_qty:0,
                total_lay:0,
                total_fabric_used_qty:0,
                total_fabric_remaining_qty:0,
                parimeter:'',
                total_cut_qty:'',
                total_fabric_cutting_qty:'',
                marker_total_plies:'',
                shade_type:1,
                remarks:null,
                marker_type:null,
                rolls:[]
            };
            this.fields.start_time = moment().tz("Asia/Dhaka").format("hh:mm:ss A");
            this.markerData = {};
            this.order_list = [];
            this.markers = [];
            this.rolls = "";
            this.roll_loader = false;
            this.dialog = true;
        },
        addItem(){
            this.errorMessage = null;
            this.loading = false;
            this.btnLoader = this.btnDisable = false;
            this.resetForm();
            this.startClock();
            this.startKeepAlive();
            this.modalType = 'Add';
            this.modalTitle = `Laysheet`;
            this.editIndex = '';
            
        },
        rollView(){
            this.rollViewModal = true;
            this.modalType = 'View';
            this.modalTitle = `Roll`;
        },
        startClock() {
            this.updateClock(); // Initial update
            this.intervalId = setInterval(this.updateClock, 1000);
        },
        stopClock() {
            clearInterval(this.intervalId);
        },
        updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${hours}:${minutes}:${seconds}`;

            // Get the current date in 'YYYY-MM-DD' format
            const currentDate = moment().format('YYYY-MM-DD');

            // Create the full datetime string in 'YYYY-MM-DDTHH:mm:ss' format
            const dateTimeString = `${currentDate}T${timeString}`;

            // Parse the datetime string with the correct timezone
            this.fields.end_time = moment.tz(dateTimeString, "YYYY-MM-DDTHH:mm:ss", "Asia/Dhaka").format("hh:mm:ss A");

        },
        hideEntryModal() {
            this.errorMessage = null;
            const lastIndex = this.fields.rolls.length-1;
            const roll_info = this.fields.rolls[lastIndex];
            if(roll_info && !roll_info.id)
            {
                this.errorMessage = `আপনি এই লে-শিটে কিছু তথ্য পরিবর্তন করেছেন। দয়া করে আগে লে-শিটের তথ্য সেভ করুন।`;
            }else{
                if(confirm("আপনি কি নিশ্চিত এই উইন্ডোটি বন্ধ করতে চান?"))
                {
                    this.dialog = false;
                    this.stopClock();
                    clearInterval(this.keepAliveInterval);
                }
            }
            
        },
        onOrderSearch(search, loading)
        {
            if (search.length >= 3) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.order_list = [];
                    axios
                        .get(`/production/laysheet-order-list?search_text=${search}`)
                        .then((response) => {
                            this.fields.cpm_id = '';
                            this.markerData = {};
                            this.order_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        }).finally(() => {
                            loading(false);
                        });;
                }, 1000);
            }
        },

        getCutPlanMarker()
        {
            if(this.fields.cpm_id)
            {
                this.errorMessage = null;
                return new Promise((resolve, reject) =>  {
                    const order = this.order_list.find(o => parseInt(o.cpm_id) === parseInt(this.fields.cpm_id));
                    this.fields.consumption = order.consumption;
                    this.fields.cp_table_width = order.cp_table_width;
                    this.fields.cp_table_id = order.cp_table_id;
                    axios.get(`/production/laysheet-cut-marker-list/${this.fields.cpm_id}`)
                        .then((response) => {
                            if(response.data.status === 'success')
                            {
                                this.fields.cpms_id = '';
                                this.markers = response.data.markers;
                            }else{
                                this.errorMessage = response.data.message;
                            }
                            
                            resolve();
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                            reject(error);
                        });
                });
            }else {
                return Promise.resolve(); // Always return a promise
            }
        },

        cutPlanData(){
            this.getCutPlanMarker().then(() => {
                this.searchOrderColorRoll();
            });
        },

        getMarkerSizeData()
        {
            if(this.fields.cpm_id && this.fields.cpms_id)
            {
                const marker = this.markers.find(o => parseInt(o.id) === parseInt(this.fields.cpms_id));
                this.fields.cp_marker_id = marker.cp_marker_id;
                this.fields.marker_total_plies = marker.total_plies;
                this.fields.marker_total_cut_qty = marker.total_cut_qty;
                this.fields.marker_width = marker.st_marker_cw;
                this.fields.lay_length_yds = marker.st_yds;
                this.fields.lay_length_inch = marker.st_inches;
                this.fields.marker_efficiency = marker.st_m_eff;
                this.fields.pattern_group = marker.st_pattern;
                this.fields.parimeter = marker.parimeter;
                this.fields.st_ls = marker.st_ls;
                // if(parseFloat(this.fields.lay_length_yds) > 0 && parseFloat(this.fields.lay_length_inch) > 0)
                // {
                    this.fields.marker_length_yds = parseFloat(this.fields.lay_length_yds);
                    this.fields.marker_length_inch = parseFloat(this.fields.lay_length_inch);
                // }
                this.fields.lay_length = parseFloat(this.fields.lay_length_yds||0) + parseFloat(parseFloat(this.fields.lay_length_inch||0) * 0.02777778);

                this.fields.marker_length = parseFloat(this.fields.marker_length_yds||0) + parseFloat(parseFloat(this.fields.marker_length_inch||0) * 0.02777778);
                axios.get(`/production/laysheet-cut-plan-marker-size-ratio/${this.fields.cpm_id}/${this.fields.cp_marker_id}`)
                    .then((response) => {
                        this.markerData = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }
        },

        searchOrderColorRoll()
        {
            this.fields.rolls = [];
            if(this.fields.cpm_id)
            {
                return new Promise((resolve, reject) =>  {
                    this.orderRolls = [];
                    this.selectedOrderRolls = [];
                    this.checkAll = false;
                    const order = this.order_list.find(o => parseInt(o.cpm_id) === parseInt(this.fields.cpm_id));
                    axios.post(`/production/order-color-issued-rolls`, {order_ids:order.order_ids,os_order_ids:order.os_order_ids,clr_id:order.clr_id})
                                .then((response) => {
                                    this.orderRolls = response.data;
                                    const validConsumption = this.orderRolls.find(roll => roll.avg_consumption > 0);
                                    this.fields.consumption = parseFloat(
                                      validConsumption ? validConsumption.avg_consumption : this.fields.consumption
                                    ).toFixed(2);
                                    resolve();
                                })
                                .catch((error) => {
                                    console.log(error);
                                    this.errors = true;
                                    reject(error);
                                });

                });
            }else {
                return Promise.resolve(); // Always return a promise
            }
        },
        resyncRoll()
        {
            if(this.fields.cpm_id)
            {
                return new Promise((resolve, reject) =>  {
                    this.orderRolls = [];
                    this.checkAll = false;
                    const order = this.order_list.find(o => parseInt(o.cpm_id) === parseInt(this.fields.cpm_id));
                    if(this.modalType === 'Add')
                    {
                        axios.post(`/production/order-color-issued-rolls`, {order_ids:order.order_ids,os_order_ids:order.os_order_ids,clr_id:order.clr_id})
                                    .then((response) => {
                                        this.orderRolls = response.data;
                                        resolve();
                                    })
                                    .catch((error) => {
                                        console.log(error);
                                        this.errors = true;
                                        reject(error);
                                    });
                    }else{
                        axios.post(`/production/order-color-issued-rolls`, {order_ids:this.order_ids,os_order_ids:this.os_order_ids,clr_id:this.clr_id})
                                    .then((response) => {
                                        this.orderRolls = response.data;
                                        resolve();
                                    })
                                    .catch((error) => {
                                        console.log(error);
                                        this.errors = true;
                                        reject(error);
                                    });
                    }
                    

                });
            }else {
                return Promise.resolve(); // Always return a promise
            }
        },

        markerLengthCalculation()
        {
            this.fields.marker_length = 0;
            this.fields.marker_length = parseFloat(this.fields.marker_length_yds||0) + parseFloat(parseFloat(this.fields.marker_length_inch||0) * 0.02777778);
            this.fields.lay_length_yds = parseFloat(this.fields.marker_length_yds||0);
            this.fields.lay_length_inch = parseFloat(this.fields.marker_length_inch||0) + 1;
            this.fields.lay_length = parseFloat(this.fields.lay_length_yds||0) + parseFloat(parseFloat(this.fields.lay_length_inch||0) * 0.02777778);
            // this.calculateLay();
        },


        searchRoll()
        {
            if(this.rolls.length > 0)
            {
                this.roll_loader = true;
                axios.post(`/production/laysheet-roll-list`, {rolls:this.rolls})
                            .then((response) => {
                                this.roll_loader = false;
                                if(response.data.length > 0)
                                {
                                    this.fields.rolls.push(
                                        ...response.data.filter(item => !this.fields.rolls.some(roll => roll.roll_no === item.roll_no))
                                    );
                                }
                            });
            }
        },

        removeAllRolls()
        {
            if(fields.rolls.length === 0) return;
            if(confirm("Are you sure to remove all rolls?"))
            {
                this.bulkRemoveRollTempStage();
                this.fields.rolls = [];
                this.orderRolls.forEach(roll => {
                    roll.lay = null;
                    roll.used_qty = null;
                    roll.remaining_qty = null;
                    roll.short_qty = null;
                    roll.remarks = null;
                });
                this.calculateTotal();
            }
        },
        reuseRoll(roll,index)
        {
            if(Number(roll.lay) <= 0 || Number(roll.used_qty) <= 0)
            {
                $.notify(`অনুগ্রহ করে ${roll.roll_no} এই রোলের লে (lay) এবং ব্যবহৃত কাপড়ের পরিমাণ উল্লেখ করুন।`,'error');
                return;
            }
            if(Number(roll.remaining_qty) <= 0)
            {
                $.notify(`${roll.roll_no} এই রোলে আর কোনো কাপড় অবশিষ্ট নেই`,'error');
                return;
            }
            const lastIndex = this.fields.rolls.length - 1;
            if(this.fields.rolls.length > 0 && !this.fields.id)
            {
                this.rollIndex = 0;
                this.captureLaysheetDataImmediately();
            }else if(this.fields.rolls.length > 0 && this.fields.id){
                this.rollIndex = lastIndex;
                const lastRoll = this.fields.rolls[lastIndex];
                if (lastRoll && !lastRoll.id)
                {
                    this.storeLaysheetRollData(lastRoll);
                }
            }
            let rollData = JSON.parse(JSON.stringify(roll));
            
            rollData.qty=roll.remaining_qty;
            rollData.lay=null;
            rollData.used_qty=null;
            rollData.remaining_qty=null;
            rollData.short_qty=null;
            rollData.remarks=null;
            rollData.total_lay=null;
            rollData.actual_qty = null;
            rollData.remarks = null;
            rollData.created_at = null;
            rollData.updated_at = null;
            rollData.part = null;
            rollData.extra_roll_no = null;
            rollData.extra_roll_qty = null;
            rollData.extra_roll_remaining_qty = null;
            rollData.replaced_qty = null;
            rollData.replaced_by = null;
            rollData.replace_date = null;
            rollData.size_data = null;
            rollData.defect_panel = null;
            rollData.stock_qty = null;
            rollData.stock_remaining_qty = null;
            rollData.os_order_id = null;
            rollData.os_order_code = null;
            rollData.part_replace_history = null;
            rollData.total_panel = null;
            rollData.id = null;
            delete rollData.id;
            console.log(rollData);
            
            this.fields.rolls.push(rollData);
            this.sameRollFirstIndex.push(index);
            this.calculateLay();
        },
        removeRoll(roll,index)
        {
            if(confirm(`Are you sure to remove roll ${roll.roll_no}?`))
            {
                this.rollTempStage(roll.roll_no,'delete');
                const roll_info = this.fields.rolls[index];
                if(roll_info && roll_info.id)
                {
                    console.log(index,roll_info);
                    
                    this.rollIndex = index;
                    this.removeRollFromLaysheet(roll_info);
                }
                this.fields.rolls.splice(index,1);

                // 🔥 Check remaining same roll count
                const remainingSameRolls = this.fields.rolls.filter(item => item.roll_no === roll.roll_no);

                // 👉 If only 1 left → it's original → unlock it
                if(remainingSameRolls.length === 1)
                {
                    const originalIndex = this.sameRollFirstIndex.findIndex(i => {
                        return this.fields.rolls[i]?.roll_no === roll.roll_no;
                    });

                    if(originalIndex !== -1)
                    {
                        this.sameRollFirstIndex.splice(originalIndex, 1);
                    }
                }
                
                let rollIndex = this.orderRolls.findIndex(item => item.roll_no === roll.roll_no);
                if(rollIndex !== -1)
                {
                    this.orderRolls[rollIndex].lay = null;
                    this.orderRolls[rollIndex].used_qty = null;
                    this.orderRolls[rollIndex].remaining_qty = null;
                    this.orderRolls[rollIndex].short_qty = null;
                    this.orderRolls[rollIndex].remarks = null;
                }
                
                this.calculateTotal();
                setTimeout(() => {
                    this.resyncRoll();
                }, 1000);
            }
        },

        calculateRollUsedData(roll)
        {

            if(parseFloat(roll.used_qty) <= 0)
            {
                this.calculateRollData(roll);
            }
            if(parseFloat(roll.remaining_qty) < 0)
            {
                roll.remaining_qty = 0;
            }
            const short_qty = (parseFloat(roll.qty||0) - (parseFloat(roll.used_qty||0) + parseFloat(roll.remaining_qty||0))).toFixed(2);
            const total_qty = parseFloat(roll.used_qty||0) + parseFloat(roll.remaining_qty||0);
            const max_qty = parseFloat(roll.qty||0) + (parseFloat(roll.qty||0) * 0.2);
            if(parseFloat(total_qty) > parseFloat(max_qty))
            {
                $.notify(`${roll.roll_no} সর্বোচ্চ অনুমোদিত পরিমাণ হচ্ছে ${(max_qty).toFixed(2)}`,'error');
                roll.remaining_qty = (parseFloat(roll.qty||0) - parseFloat(roll.used_qty||0)).toFixed(2);
                if(Number(roll.remaining_qty) < 0)
                {
                    roll.remaining_qty = 0;
                }
                roll.short_qty = null;
                this.calculateTotal();
                // this.debounceUpdateRollEndBit(roll,'update');
                return;
            }
            roll.short_qty = parseFloat(short_qty) > 0 ? -Number(short_qty).toFixed(2) : Number(Math.abs(short_qty)).toFixed(2);
            this.calculateTotal();
            // this.debounceUpdateRollEndBit(roll,'update');
        },

        calculateRollData(roll)
        {
            roll.used_qty = (parseFloat(this.fields.lay_length||0) * parseFloat(roll.lay||0)).toFixed(2);
            roll.remaining_qty = parseFloat(roll.qty||0) - parseFloat(roll.used_qty||0) > 0 ? (parseFloat(roll.qty||0) - parseFloat(roll.used_qty||0)).toFixed(2) : 0;
            const short_qty = (parseFloat(roll.qty||0) - (parseFloat(roll.used_qty||0) + parseFloat(roll.remaining_qty||0))).toFixed(2);
            const total_qty = parseFloat(roll.used_qty||0) + parseFloat(roll.remaining_qty||0);
            const max_qty = parseFloat(roll.qty||0) + (parseFloat(roll.qty||0) * 0.2);
            if(parseFloat(total_qty) > parseFloat(max_qty))
            {
                $.notify(`Maximum allowed qty is ${max_qty}`,'error');
                roll.lay = null;
                roll.used_qty = null;
                roll.remaining_qty = null;
                roll.short_qty = null;
                 let ttl_lay = 0;
                this.fields.rolls.forEach(roll => {
                    ttl_lay += parseInt(roll.lay||0);
                    roll.total_lay = ttl_lay;
                });
                this.calculateTotal();
                return;
            }
            roll.short_qty = parseFloat(short_qty) > 0 ? -Number(short_qty).toFixed(2) : Number(Math.abs(short_qty)).toFixed(2);
            let ttl_lay = 0;
            this.fields.rolls.forEach(roll => {
                ttl_lay += parseInt(roll.lay||0);
                roll.total_lay = ttl_lay;
            });
            this.calculateTotal();
        },
        calculateTotal()
        {
            this.fields.total_fabric_qty = (this.fields.rolls.reduce((total,item) => parseFloat(total) + parseFloat(item.qty||0),0)).toFixed(2);
            this.fields.total_lay = this.fields.rolls.reduce((total,item) => parseFloat(total) + parseFloat(item.lay||0),0);
            this.fields.total_fabric_used_qty = (this.fields.rolls.reduce((total,item) => parseFloat(total) + parseFloat(item.used_qty||0),0)).toFixed(2);
            this.fields.total_fabric_remaining_qty = (this.fields.rolls.reduce((total,item) => parseFloat(total) + parseFloat(item.remaining_qty||0),0)).toFixed(2);
            this.fields.total_fabric_short_qty = (this.fields.rolls.reduce((total,item) => parseFloat(total) + parseFloat(item.short_qty||0),0)).toFixed(2);
        },
        rollTempStage(roll_no,type)
        {
            if(!roll_no) return;
            axios.get(`/production/roll-temp-stage/${roll_no}/${type}`)
                .then((res) => {
                    if(res.data.status === 'error')
                    {
                        $.notify(res.data.message,res.data.status);
                    }
                    
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        removeTempRoll(roll_no)
        {
            if(!roll_no) return;
            axios.get(`/production/roll-temp-stage/${roll_no}/delete`)
                .then((res) => {
                    if(res.data.status === 'success')
                    {
                        this.showTempRoll();
                    }
                    
                })
                .catch((error) => {
                    console.log(error);
                });
        },

        bulkRemoveRollTempStage()
        {
            if(this.fields.rolls.length === 0) return;
            const rolls = this.fields.rolls.map(roll => roll.roll_no);
            axios.post(`/production/bulk-remove-roll-from-temp-stage`,{
                id:this.fields.id,
                total_fabric_qty:this.fields.total_fabric_qty,
                total_lay:this.fields.total_lay,
                total_fabric_used_qty:this.fields.total_fabric_used_qty,
                total_fabric_remaining_qty:this.fields.total_fabric_remaining_qty,
                rolls:rolls
            })
                .then((res) => {
                    if(res.data.status === 'error')
                    {
                        $.notify(res.data.message,res.data.status);
                    }
                })
                .catch((error) => {
                    console.log(error);
                });
        },

        storeLaysheetRollData(roll)
        {
            this.rollBtnDisable = true;
            axios.put(`/production/store-laysheet-roll-data/${this.fields.id}`,{
                total_fabric_qty:this.fields.total_fabric_qty,
                total_lay:this.fields.total_lay,
                total_fabric_used_qty:this.fields.total_fabric_used_qty,
                total_fabric_remaining_qty:this.fields.total_fabric_remaining_qty,
                roll_info:roll
            }).then((res) => {
                this.rollBtnDisable = false;
                
                if(res.data.status === 'error')
                {
                    $.notify(res.data.message,res.data.status);
                }else{
                    this.fields.rolls[this.rollIndex].id = res.data.id;
                    // this.lockedRollIndex.push(this.rollIndex);
                }
                this.rollIndex = null;
            })
            .catch((error) => {
                console.log(error);
                this.errors = true;
            });
        },
        removeRollFromLaysheet(roll)
        {
            this.rollBtnDisable = true;
            axios.put(`/production/remove-laysheet-roll-data/${this.fields.id}`,{
                total_fabric_qty:this.fields.total_fabric_qty,
                total_lay:this.fields.total_lay,
                total_fabric_used_qty:this.fields.total_fabric_used_qty,
                total_fabric_remaining_qty:this.fields.total_fabric_remaining_qty,
                roll_info:roll
            }).then((res) => {
                this.rollBtnDisable = false;
                
                if(res.data.status === 'error')
                {
                    $.notify(res.data.message,res.data.status);
                }
                this.rollIndex = null;
            })
            .catch((error) => {
                console.log(error);
                this.errors = true;
            });
        },

        captureLaysheetDataImmediately()
        {
            if(!this.fields.cpm_id)
            {
                $.notify("Please select order",'error');
                return;
            }
            if(!this.fields.cpms_id)
            {
                $.notify("Please select cut no",'error');
                return;
            }
            if(!this.fields.consumption || this.fields.consumption <= 0)
            {
                $.notify("Please enter consumption",'error');
                return;
            }
            if(!this.fields.marker_width)
            {
                $.notify("Please enter marker width",'error');
                return;
            }
            if(!this.fields.marker_length)
            {
                $.notify("Please enter marker length",'error');
                return;
            }
            if(!this.fields.marker_type)
            {
                $.notify("Please select marker type",'error');
                return;
            }
            if(!this.fields.marker_efficiency)
            {
                $.notify("Marker efficiency is required",'error');
                return;
            }
            if(this.fields.total_lay <= 0)
            {
                $.notify("Total lay must be greater than zero",'error');
                return;
            }
            if(this.fields.rolls.length === 0)
            {
                $.notify("Please select roll",'error');
                return;
            }
            this.fields.total_fabric_cutting_qty = parseInt(this.fields.total_cut_qty) * parseInt(this.fields.total_lay);
            this.btnDisable = true;
            axios.post(`/production/laysheet_data_capture`,this.fields)
                    .then((res) => {
                        this.btnDisable = false;
                        if(res.data.status === 'success')
                        {
                            this.fields.id = res.data.id;
                            this.fields.rolls.forEach((roll,i) => {
                                const rollId = res?.data?.roll_ids?.[roll.roll_no];

                                if (rollId && (Number(i)===Number(this.rollIndex))) {
                                    roll.id = rollId;
                                }
                                
                            });
                            
                            this.getListData();
                        }else{
                            $.notify(res.data.message,res.data.status);
                        }
                        
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
        },

        save()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.cpm_id)
            {
                flag = true;
                $.notify("Please select order",'error');
            }
            if(!this.fields.cpms_id)
            {
                flag = true;
                $.notify("Please select cut no",'error');
            }
            if(!this.fields.consumption || this.fields.consumption <= 0)
            {
                flag = true;
                $.notify("Please enter consumption",'error');
            }
            if(!this.fields.marker_width)
            {
                flag = true;
                $.notify("Please enter marker width",'error');
            }
            if(!this.fields.marker_length)
            {
                flag = true;
                $.notify("Please enter marker length",'error');
            }
            if(!this.fields.marker_type)
            {
                flag = true;
                $.notify("Please select marker type",'error');
            }
            // if(!this.fields.pattern_group)
            // {
            //     flag = true;
            //     $.notify("Please enter pattern group",'error');
            // }
            // if(this.fields.sg_group.length === 0)
            // {
            //     flag = true;
            //     $.notify("Shrinkage group is required",'error');
            // }
            if(!this.fields.marker_efficiency)
            {
                flag = true;
                $.notify("Marker efficiency is required",'error');
            }
            if(this.fields.total_lay <= 0)
            {
                flag = true;
                $.notify("Total lay must be greater than zero",'error');
            }
            if(this.fields.rolls.length === 0)
            {
                flag = true;
                $.notify("Please select roll",'error');
            }
            if(this.fields.rolls.length > 0)
            {
               let counter = 0;
                this.fields.rolls.forEach(roll => {
                    if(!roll.lay)
                    {
                        counter++;
                    }
                });
                if(counter > 0)
                {
                    flag = true;
                    $.notify("Please enter roll lay",'error');
                }
            }
            if(!flag)
            {
                this.fields.total_fabric_cutting_qty = parseInt(this.fields.total_cut_qty) * parseInt(this.fields.total_lay);
                this.fields = {...this.fields,marker_sizes:this.markerData.marker_sizes};
                this.btnDisable = this.btnLoader = true;
                axios.post(`/production/laysheet`,this.fields)
                        .then((res) => {
                            this.btnDisable = this.btnLoader = false;
                            $.notify(res.data.message,res.data.status);
                            if(res.data.status === 'success')
                            {
                                this.getListData();
                                this.stopClock();
                                this.resetForm();
                                this.dialog = false;
                            }
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
            }

        },

        sendForApproval(row,index)
        {
            if(confirm(`Are you sure to send for approval Order ${JSON.parse(row.order_data).length > 0 ? JSON.parse(row.order_data).map(item => item.order_code).join(', ') : ''} Color ${JSON.parse(row.clr_data).length > 0 ? JSON.parse(row.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ') : ''} Color Qty: ${row.clr_qty} Cut No. ${row.cut_no}`))
            {
                axios.get(`/production/laysheet-send-for-approval/${row.id}`)
                    .then((res) => {
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.options.responseData[index].status = 1;
                        }
                    });
            }
        },

        updateRollQty(roll,i)
        {
            const remaining_qty = (Number(roll[i].qty) - Number(roll[i].used_qty||0)).toFixed(2);
            roll[i].remaining_qty = Number(remaining_qty) > 0 ? remaining_qty : 0;
            const short_qty = Number(roll[i].qty) - (Number(roll[i].used_qty||0) + Number(roll[i].remaining_qty||0));
            roll[i].short_qty = Number(short_qty) ? -(short_qty).toFixed(2) : Math.abs(short_qty).toFixed(2);
            for (let index = i; index < roll.length-1; index++) {
                roll[index+1].qty = roll[index].remaining_qty;
                const remaining_qty = (Number(roll[index+1].qty) - Number(roll[index+1].used_qty||0)).toFixed(2);
                roll[index+1].remaining_qty = Number(remaining_qty) > 0 ? remaining_qty : 0;
                const short_qty = Number(roll[index+1].qty) - (Number(roll[index+1].used_qty||0) + Number(roll[index+1].remaining_qty||0));
                roll[index+1].short_qty = Number(short_qty) ? -(short_qty).toFixed(2) : Math.abs(short_qty).toFixed(2);
            }
        },
        updateRollEndBitQty(roll,i)
        {
            const short_qty = Number(roll[i].qty) - (Number(roll[i].used_qty||0) + Number(roll[i].remaining_qty||0));
            roll[i].short_qty = Number(short_qty) ? -(short_qty).toFixed(2) : Math.abs(short_qty).toFixed(2);
            for (let index = i; index < roll.length-1; index++) {
                roll[index+1].qty = roll[index].remaining_qty;
                const remaining_qty = (Number(roll[index+1].qty) - Number(roll[index+1].used_qty||0)).toFixed(2);
                roll[index+1].remaining_qty = Number(remaining_qty) > 0 ? remaining_qty : 0;
                const short_qty = Number(roll[index+1].qty) - (Number(roll[index+1].used_qty||0) + Number(roll[index+1].remaining_qty||0));
                roll[index+1].short_qty = Number(short_qty) ? -(short_qty).toFixed(2) : Math.abs(short_qty).toFixed(2);
            }
        },

        updateRollQtyandEndbit()
        {
            if(this.btnLoader) return;
            if(confirm("Are you sure to update this data?"))
            {
                this.btnLoader = true;
                axios.post(`/production/laysheet-roll-mismatch-data-update`,{roll_data:this.rollIssueData})
                .then((res) => {
                    this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    this.approvalBtnLoader = true;
                    axios.get(`/production/laysheet-change-status/${this.rollIssueLayId}/2`)
                        .then((res) => {
                            this.approvalBtnLoader = false;
                            $.notify(res.data.message,res.data.status);
                            if(res.data.status === 'success')
                            {
                                this.approvalIndex = null;
                                this.rollIssueLayId = null;
                                this.rollIssueModal = false;
                                this.options.responseData[this.approvalIndex].status = 2;
                            }
                        });
                });
            }
            
        },

        changeStatus(status,row,index)
        {
            if(confirm(`Are you sure to ${status === 2 ? 'approve' : 'reject'} laysheet Order ${JSON.parse(row.order_data).length > 0 ? JSON.parse(row.order_data).map(item => item.order_code).join(', ') : ''} Color ${JSON.parse(row.clr_data).length > 0 ? JSON.parse(row.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', ') : ''} Color Qty: ${row.clr_qty} Cut No. ${row.cut_no}`))
            {
                this.approvalBtnLoader = true;
                this.approvalIndex = index;
                if(Number(status) === 2)
                {
                    this.rollIssueLayId = row.id;
                    this.rollIssueData = [];
                    axios.get(`/production/laysheet-roll-data/${row.id}`)
                    .then((res) => {
                        this.approvalBtnLoader = false;
                        this.approvalIndex = null;
                        if(res.data.status === 'success'&& Object.values(res.data.rolls).length > 0)
                        {
                            this.rollIssueData = res.data.rolls;
                            this.rollIssueModal = true;
                        }else if(res.data.status === 'success' && Object.values(res.data.rolls).length === 0){
                            axios.get(`/production/laysheet-change-status/${row.id}/${status}`)
                            .then((res) => {
                                
                                this.approvalIndex = null;
                                $.notify(res.data.message,res.data.status);
                                this.approvalBtnLoader = false;
                                if(res.data.status === 'success')
                                {
                                    this.options.responseData[index].status = status;
                                }
                                
                            });
                        }else{
                            $.notify(res.data.message,res.data.status);
                        }
                    });
                }else{
                    axios.get(`/production/laysheet-change-status/${row.id}/${status}`)
                    .then((res) => {
                        
                        this.approvalIndex = null;
                        $.notify(res.data.message,res.data.status);
                        this.approvalBtnLoader = false;
                        if(res.data.status === 'success')
                        {
                            this.options.responseData[index].status = status;
                        }
                    });
                }
                
            }
        },

        laysheetRollback(row,type)
        {
            if(confirm(`Are you sure to back laysheet LS-${row.id} ${type === 2 ? 'draft' : 'approval'} stage`))
            {
                this.options.loader = true;
                axios.get(`/production/laysheet-rollback/${row.id}/${type}`)
                    .then((res) => {
                        this.options.loader = false;
                        $.notify(res.data.message,res.data.status);
                        if(res.data.status === 'success')
                        {
                            this.getListData();
                        }
                    });
            }
        },
        viewItem(row)
        {
            this.view_data = row;
            this.viewModal = true;
        },
        panelReplacementSheet(row)
        {
            this.view_data = row;
            this.panelModal = true;
        },

        partReplacement(row)
        {
            this.view_data = row;
            this.partModal = true;
        },

        showTempRoll()
        {
            this.temp_roll_list = [];
            this.tempRollLoader = true;
            this.tempRollModal = true;
            this.tempRollSearch.roll_no = null;
            axios.get(`/production/temp-roll-list`)
                    .then((res) => {
                        this.tempRollLoader = false;
                        this.temp_roll_list = res.data;
                        
                    });
        },

        editItem(row,index)
        {
            this.errorMessage = null;
            this.loading = true;
            this.fields = {
                id:row.id,
                laysheet_date:row.laysheet_date,
                cpm_id:row.cpm_id,
                cp_marker_id:row.cp_marker_id,
                cpms_id:row.cpms_id,
                table_no:this.attributes.cutting_tables[row.cp_table_id].type,
                marker_no:row.marker_no,
                cut_no:row.cut_no,
                st_ls:row.st_ls,
                marker_width:row.marker_width,
                marker_length_yds:row.marker_length_yds,
                marker_length_inch:row.marker_length_inch,
                marker_length:row.marker_length,
                lay_length_yds:row.lay_length_yds,
                lay_length_inch:row.lay_length_inch,
                lay_length:row.lay_length,
                pattern_group:row.pattern_group,
                sg_group: row.sg_group ? JSON.parse(row.sg_group) : [],
                cp_table_id:row.cp_table_id,
                cp_table_width:"",
                consumption:"",
                po_no:"",
                start_time: moment.tz(row.start_time, "HH:mm:ss", "Asia/Dhaka").format("hh:mm:ss A"),
                end_time:"",
                total_fabric_qty:row.total_fabric_qty,
                total_lay:row.total_lay,
                total_fabric_used_qty:row.total_fabric_used_qty,
                total_fabric_remaining_qty:row.total_fabric_remaining_qty,
                marker_efficiency:row.marker_efficiency,
                parimeter:row.parimeter,
                total_cut_qty:row.total_cut_qty,
                total_fabric_cutting_qty:row.total_fabric_cutting_qty,
                st_total_plies:row.st_total_plies,
                shade_type:row.shade_type,
                marker_type:row.marker_type ? parseInt(row.marker_type) : null,
                rolls:[]
            };

            this.markerData = {};
            this.order_list = [];
            this.markers = [];
            this.rolls = "";
            this.roll_loader = false;
            this.btnLoader = this.btnDisable = false;
            this.startClock();
            this.orderRolls = [];
            this.selectedOrderRolls = [];
            this.lockedRollIndex = [];
            this.sameRollFirstIndex = [];
            this.checkAll = false;
            this.modalType = 'Edit';
            this.modalTitle = `Laysheet`;
            this.editIndex = index;
            this.dialog = true;

            let same_rolls = [];

            axios.get(`/production/laysheet/${this.fields.id}`)
                    .then(res => {
                        let total_lay = 0;
                        this.fields.rolls = res.data.rolls;
                        this.fields.rolls.forEach((item,index) => {
                            console.log(index);
                            
                            total_lay  += parseInt(item.lay||0);
                            item.total_lay = parseInt(total_lay);
                            this.selectedOrderRolls.push(item.roll_no);
                            this.lockedRollIndex.push(index);
                            if(same_rolls.includes(item.roll_no))
                            {
                            
                                // find first index of this roll_no
                                const firstIndex = this.fields.rolls.findIndex(r => r.roll_no === item.roll_no);

                                // avoid duplicate push
                                if (!this.sameRollFirstIndex.includes(firstIndex)) {
                                    this.sameRollFirstIndex.push(firstIndex);
                                }
                            }else{
                                same_rolls.push(item.roll_no);
                            }
                        });
                        this.fields.consumption = res.data.cut_plan.order_consumption;
                        this.fields.cp_table_width = res.data.cut_plan.cp_table_width;
                        this.order_list.push({
                            cpm_id:row.cpm_id,
                            order_info: JSON.parse(row.order_data).map(item => item.order_code).join(', ')+' | Buyer: '+this.attributes.buyers[row.mr_buyer_b_id].b_shortname+' | Style: '+row.stl_no+' '+row.se_name+' | Color: '+JSON.parse(row.clr_data).map(item => item.clr_name+' ('+item.clr_addt_name+')').join(', ')+' | Qty: '+row.clr_qty,
                            clr_name: JSON.parse(row.clr_data).map(item => item.clr_name+' | '+item.clr_addt_name).join(', '),
                            clr_qty:row.clr_qty,
                            consumption:res.data.cut_plan.order_consumption,
                            cp_table_width:res.data.cut_plan.cp_table_width,
                            cp_table_id:row.cp_table_id
                        });

                        const order = this.order_list.find(o => parseInt(o.cpm_id) === parseInt(this.fields.cpm_id));
                        this.order_ids = [...new Set(JSON.parse(row.order_data).map(order => order.order_id))];
                        this.os_order_ids = [...new Set(JSON.parse(row.order_data).map(order => order.os_order_id))];
                        this.clr_id = [...new Set(JSON.parse(row.clr_data).map(clr => clr.clr_id))];
                        axios.post(`/production/order-color-issued-rolls`, {order_ids:this.order_ids,os_order_ids:this.os_order_ids,clr_id:this.clr_id})
                                .then((response) => {
                                    this.orderRolls = response.data;
                                })
                                .catch((error) => {
                                    console.log(error);
                                    this.errors = true;
                                    reject(error);
                                });

                    })
                    .catch(err => console.log(err));

            axios.get(`/production/laysheet-cut-plan-marker-size-ratio/${this.fields.cpm_id}/${this.fields.cp_marker_id}`)
                .then((response) => {
                    this.markerData = response.data;
                    this.loading = false;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });
        },

        update()
        {
            if(this.btnDisable)
            {
                return;
            }

            let flag = false;
            if(!this.fields.cpm_id)
            {
                flag = true;
                $.notify("Please select order",'error');
            }
            if(!this.fields.cpms_id)
            {
                flag = true;
                $.notify("Please select cut no",'error');
            }
            if(!this.fields.consumption || this.fields.consumption <= 0)
            {
                flag = true;
                $.notify("Please enter consumption",'error');
            }
            if(!this.fields.marker_width)
            {
                flag = true;
                $.notify("Please enter marker width",'error');
            }
            if(!this.fields.marker_length)
            {
                flag = true;
                $.notify("Please enter marker length",'error');
            }
            if(!this.fields.pattern_group)
            {
                flag = true;
                $.notify("Please enter pattern group",'error');
            }
            if(!this.fields.marker_type)
            {
                flag = true;
                $.notify("Please select marker type",'error');
            }
            // if(this.fields.sg_group.length === 0)
            // {
            //     flag = true;
            //     $.notify("Shrinkage group is required",'error');
            // }
            if(!this.fields.marker_efficiency)
            {
                flag = true;
                $.notify("Marker efficiency is required",'error');
            }
            if(this.fields.total_lay <= 0)
            {
                flag = true;
                $.notify("Total lay must be greater than zero",'error');
            }
            if(this.fields.rolls.length === 0)
            {
                flag = true;
                $.notify("Please select roll",'error');
            }
            if(this.fields.rolls.length > 0)
            {
               let counter = 0;
                this.fields.rolls.forEach(roll => {
                    if(!roll.lay)
                    {
                        counter++;
                    }
                });
                if(counter > 0)
                {
                    flag = true;
                    $.notify("Please enter roll lay",'error');
                }
            }
            if(!flag)
            {
                this.fields.total_cut_qty = this.markerData.marker.sizes.reduce((total,st) => parseInt(total) + parseInt(st.cut_qty||0),0)
                this.fields.total_fabric_cutting_qty = parseInt(this.fields.total_cut_qty) * parseInt(this.fields.total_lay);
                this.btnDisable = this.btnLoader = true;
                axios.patch(`/production/laysheet/${this.fields.id}`,this.fields)
                        .then((res) => {
                            this.btnDisable = this.btnLoader = false;
                            $.notify(res.data.message,res.data.status);
                            if(res.data.status === 'success')
                            {
                                this.getListData();
                                this.stopClock();
                                this.resetForm();
                                this.dialog = false;
                            }
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
            }

        },

        startKeepAlive() {
            // Send a request every 5 minutes (300000 ms) to keep the session alive
            this.keepAliveInterval = setInterval(() => {
                axios.post('/production/keep-alive')
                .then(response => {
                    console.log('Session kept alive:', response.data);
                })
                .catch(error => {
                    console.error('Error keeping session alive:', error);
                });
            }, 300000); // 5 minutes
        },

        StatementEntry(data)
        {
            this.statementData = data;
            delete this.statementData.actions;
            this.statementModal = true;
        },
        bundleGenerate(data)
        {
            this.statementData = data;
            delete this.statementData.actions;
            this.bundleGenerateModal = true;
        },

    },
    beforeDestroy() {
        this.stopScanner();
    }
}
</script>

<style scoped>
.custom-input{
    /* width: 35px;
    box-shadow: 0 0px 3px 0 rgba(0,0,0,0.5) !important;
    border-radius: 5px !important; */
    margin: 0;
    background: #f1f1f1;
    height: 27px;
    text-align: center;
    width: 100%;
}

#cut-table th,
#cut-table td{
    white-space: nowrap !important;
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
.top-breadcrumbs{
    position: absolute;
    top: -55px;
    left: -20px;
}
.dropdown-item{
    border-bottom: 1px solid #ccc;
}
.dropdown-item:hover{
    color: #f3f3f3;
}
.dropdown-item:last-child{
    border-bottom: 0px solid #ccc;
}
.shrinkage-section{
    position: fixed;
    z-index: 999999;
    right: 10px;
    top: 63px;
    width: 430px;
    padding: 0 0 0 30px;
}
.shrinkage-section table{
    box-shadow: 0 1px 2px 0 rgba(0,0,0,0.5);
    background: white;
}
.shrinkage-section i {
    position: absolute;
    left: 4px;
    top: 0px;
    font-size: 20px;
    margin: 0;
    padding: 2px;
    background: white;
    border: 1px solid #dedede;
}
.sticky-head{
    position: sticky;
    top: 0;
    z-index: 999;
    border: 1px solid #dee2e6;
    background: #fff;
}
.sticky-head1{
    position: sticky;
    top: 32px;
    z-index: 999;
    border: 1px solid #dee2e6;
    background: #e8e8e8;
}
.back-success{
    background:#bce5ad;
}
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px;
}
.custom-input-div input{height:25px !important;}
.custom-input-tag{
    position: absolute;
    top: 0px;
    right: 0px;
    width: 35px;
    height: 25px;
    background: #d7dbda;
    text-align: center;
    box-sizing: border-box;
    padding-top: 2px;
    border-radius: 0 5px 5px 0;
    color: #8c8c8c;
}

.sticky-1{
    position: sticky;
    top: 0;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-2{
    position: sticky;
    top: 36px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-3{
    position: sticky;
    top: 75px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
.sticky-4{
    position: sticky;
    top: 33px;
    z-index: 999;
    background: #fff;
    border: 1px solid #dee2e6;
}
tr.sticky-1 td,tr.sticky-2 td,tr.sticky-3 td,tr.sticky-4 td,tr.sticky-1 th,tr.sticky-2 th,tr.sticky-3 th,tr.sticky-4 th {
    border: 1px solid #dee2e6 !important; /* Match Bootstrap's table border color */
}
.search-icon{
    padding: 10px;
    background: #dee2e6;
    border-radius: 50%;
}

.text-chery{
    color: #c7368d;
  }
.text-chocolate{
    color: #8D6E63;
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
.camera-icon{
    width: 35px;
    height: 35px;
    background: #0796a5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 5px;
    color: white;
    margin-right: 5px;
}
.camera-icon:hover{
    background: #333;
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
.fs-11{
    font-size: 11px !important;
    background-color: white !important;
    z-index: 999 !important;
}
.has-float-label label, .has-float-label>span{left: 7px !important;}
.check-icon{
        font-size: 18px;
    margin-top: 7px;
    margin-left: -5px;
    padding: 0;
}
</style>
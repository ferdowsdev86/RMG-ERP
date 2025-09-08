<template>
    <div>
        <div class="row" v-if="dataUrl.includes('shrinkage-group-data')">
            <div class="col-md-8 pb-0"></div>
            <div class="col-md-2 pb-0">
                <div class="form-group has-float-label has-required select-search-group">
                    <v-select v-model="stage" :options="stages" label="name" :reduce="(sheet) => sheet.id" id="stage"
                        placeholder="" @input="filter('stage', $event)"> </v-select>
                    <label for="stage">Stage</label>
                </div>
            </div>
            <div class="col-md-2 pb-0">
                <div class="form-group has-float-label has-required select-search-group">
                    <v-select :options="shrinkage_sheets" label="name" @input="filter('buyer_id', $event)"
                        :reduce="(sheet) => sheet.id" id="shrinkage_sheet" placeholder=""> </v-select>
                    <label for="shrinkage_sheet">Sheet</label>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <div class="btn-group" role="group">
                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                    </button>
                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                        <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index"
                            class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page
                            }}</a>
                    </div>
                </div>
                <div class="btn-group column-hide-show" role="group">
                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="lar la-eye-slash"></i>
                    </button>
                    <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                        <div class="dropdown-item">
                            <h6 class="bold">
                                You can show or hide your specific column
                            </h6>
                        </div>
                        <hr />
                        <div class="dropdown-item scroll">
                            <div class="row pt-2">
                                <div class="col-12 d-flex justify-content-between"
                                    v-for="(column, column_index) in columns" :key="column_index"
                                    style="padding-bottom: 0px; padding-top: 3px;">
                                    <h6>{{ column.title }}</h6>
                                    <div
                                        class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                        <input type="checkbox" class="custom-control-input bg-primary float-right"
                                            @change="column.isVisible = !column.isVisible" :id="column_index"
                                            :checked="column.isVisible" />
                                        <label class="custom-control-label" style="min-width: 0px;"
                                            :for="column_index"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr />
                        <div class="row">
                            <div class="col-6"><button class="btn btn-sm btn-default " type="button"
                                    @click="clearColumnHide">Uncheck All</button></div>
                            <div class="col-6"><button class="btn btn-sm btn-default float-right" type="button"
                                    @click="resetColumnHide">Clear</button></div>
                        </div>
                    </div>
                </div>
                <a href="javascript:void(0)" v-show="exports.excel" @click.prevent="exportData('excel')"
                    class="btn btn-outline-warning btn-sm mr-1">
                    <i class="la la-file-excel"></i> EXCEL
                </a>
                <a href="javascript:void(0)" v-if="typeof exports.excelpro !== 'undefined'" v-show="exports.excelpro"
                    @click.prevent="exportData('excelpro')" class="btn btn-outline-success btn-sm mr-1">
                    <i class="la la-file-excel"></i> EXCEL
                </a>
                <a href="javascript:void(0)" v-show="exports.print" @click.prevent="exportData('print')"
                    class="btn btn-outline-secondary btn-sm mr-1">
                    <i class="la la-print"></i> PRINT
                </a>
                <a href="javascript:void(0)" @click.prevent="refreshTable"
                    class="btn btn-primary btn-sm ml-2 text-white"><i class="la la-refresh"></i> Refresh </a>
                <p class="btn btn-transparent" v-show="daterange_filtered.value">{{ daterange_filtered.label }} From: {{
                    daterange.from }} To: {{ daterange.to }}</p>
            </div>
            <div class="col-sm-12 col-md-4">
                <button type="button" class="btn btn-primary btn-sm text-white" @click="emitMultipleBundleCut"><i
                        class="las la-plus"></i> Multiple Bundle Statement</button>
                <slot name="header_btn" :emitAddNew="emitAddNew"></slot>
                <div class="form-group has-search" style="width: 300px; float: right;">
                    <span class="fa fa-search form-control-feedback"></span>
                    <input type="search" class="form-control border-primary search-input filter-input"
                        @input.prevent="search($event.target.value)" autofocus placeholder="Type here to search..." />
                </div>
            </div>
        </div>
        <template>
            <div class="row mt-2">
                <div class="col-sm-12 col-md-12">
                    <div class="table-container" ref="scrollableElement">
                        <table class="table table-striped table-bordered table-sm datatable-custom-grid" id="app-table"
                            @click="closeOption" @contextmenu="handleContextMenu">
                            <thead>
                                <tr>
                                    <th class="text-center table-title pr-4" v-for="(column, index) in columns"
                                        v-if="column.isVisible" :key="index"
                                        :style="{ width: column.width || 'unset' }">

                                        <template v-if="column.isFilter">


                                            <input v-if="column.type === 'text' || column.type === 'date'"
                                                :type="column.type" :placeholder="column.title"
                                                :style="{ width: column.width || '100%' }" class="bg-white filter-input"
                                                @input="filter(column.key, $event.target.value)" ref="inputRef" />
                                            <input
                                                v-else-if="column.type === 'custom-link' || column.type === 'custom-html'"
                                                type="text" :placeholder="column.title"
                                                :style="{ width: column.width || '100%' }" class="bg-white filter-input"
                                                @input="filter(column.key, $event.target.value)" ref="inputRef" />
                                            <v-select v-else-if="column.type === 'select'" :options="column.options"
                                                label="label" :placeholder=column.title class="table-select text-custom"
                                                @input="filter(column.key, $event ? $event.value : null)"
                                                :style="{ width: column.width || '100%' }"
                                                v-model="column.selectedValue"></v-select>
                                            <div class="btn-group column-hide-show" role="group"
                                                v-else-if="column.type === 'daterange'">
                                                <a id="per-page-dropdown" type="button"
                                                    class="dropdown-toggle bg-white text-custom" data-toggle="dropdown"
                                                    aria-haspopup="true" aria-expanded="false">
                                                    {{ column.title }} <i class="fa fa-calendar"></i>
                                                </a>
                                                <div class="dropdown-menu hide-show-column"
                                                    aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                                                    <div class="dropdown-item">
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <label for="from" class="text-dark"
                                                                    style="font-weight: bold;">From:</label>
                                                            </div>
                                                            <div class="col-md-9 text-right">
                                                                <input type="date" id="from" name="from"
                                                                    v-model="daterange.from"
                                                                    @change="dateRangeFrom($event)">
                                                            </div>
                                                        </div>
                                                        <div class="row my-2">
                                                            <div class="col-md-3">
                                                                <label for="to" class="text-dark"
                                                                    style="font-weight: bold;">To:</label>
                                                            </div>
                                                            <div class="col-md-9 text-right">
                                                                <input type="date" id="to" name="to"
                                                                    v-model="daterange.to">
                                                            </div>
                                                        </div>
                                                        <button class="btn btn-sm btn-success float-left" type="button"
                                                            @click="refreshTable()">Clear</button>
                                                        <button class="btn btn-sm btn-primary float-right" type="button"
                                                            @click="filterRange(column.title)">Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-else>
                                            {{ column.title }}
                                        </template>

                                        <template v-if="column.orderable">
                                            <span class="pull-right cursor-pointer position-absolute"
                                                v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                @click.prevent="orderable(column)">
                                                &#8595;
                                            </span>
                                            <span class="pull-right cursor-pointer position-absolute"
                                                v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                @click.prevent="orderable(column)">
                                                &#8593;
                                            </span>
                                            <span class="pull-right cursor-pointer position-absolute" v-else
                                                @click.prevent="orderable(column)">
                                                &#8593; &#8595;
                                            </span>
                                        </template>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <loader v-if="options.loader" :columns="columns" />
                                <tr v-else v-for="(row, row_index) in options.responseData"
                                    :id="row.order_id ? 'id_' + row.order_id : (row.id ? 'id_' + row.id : undefined)"
                                    :key="row_index"
                                    :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : (row?.employee_id && !row?.temp_id && row?.attendance === 'A' ? 'background:#f8d7da;' : '')">
                                    <td :style="`text-align:${column.textAlign || 'center'}`" @click="closeOption"
                                        @contextmenu="openDropDown($event, row_index)"
                                        v-for="(column, column_index) in columns" v-if="column.isVisible"
                                        :key="column_index">
                                        <template v-if="column.type === 'sl'">
                                            {{ options.meta.current_page > 1 ? options.meta.per_page *
                                                (options.meta.current_page - 1) + row_index + 1 : row_index + 1 }}
                                        </template>
                                        <template v-else-if="column.key === 'lock_status'">
                                            <i class="las  f-25"
                                                :class="row[column.key] ? 'la-check-circle text-green' : 'la-exclamation-triangle text-yellow'"></i>
                                        </template>
                                        <template v-else-if="column.key === 'batch'">
                                            <span class="text-primary" @click="$parent.showBatchItem(row)"
                                                style="cursor: pointer;">{{ row.batch }}</span>
                                        </template>
                                        <template v-else-if="column.key === 'journal'">
                                            <button type="button" class="btn btn-outline-success btn-sm"
                                                @click="$parent.showJournal(row)" style="cursor: pointer;"><i
                                                    class="fa fa-file-o"></i></button>
                                        </template>
                                        <template v-else-if="column.key === 'po_no'">
                                            <span type="button" class="text-primary" @click="$parent.showPoDetails(row)"
                                                style="cursor: pointer;">{{ row.po_no }}</span>
                                        </template>
                                        <template v-else-if="column.key === 'gate_in_no'">
                                            <span type="button" class="text-primary"
                                                @click="$parent.showGateInDetails(row)" style="cursor: pointer;">{{
                                                    row.gate_in_no }}</span>
                                        </template>
                                        <template v-else-if="column.key === 'grn_no'">
                                            <a :href="`/pms/grn-slip/${row.id}`" target="_blank" class="text-primary"
                                                style="cursor: pointer;">{{ row.grn_no }}</a>
                                        </template>
                                        <template v-else-if="column.key === 'subject_type'">
                                            <span
                                                v-if="row.subject_type && (row.subject_type).replace(/\\/g, '-') == 'App-Models-Hr-Department'"
                                                class="badge badge-success">Department</span>
                                            <span
                                                v-else-if="row.subject_type && (row.subject_type).replace(/\\/g, '-') == 'App-Models-Employee'"
                                                class="badge badge-info">Employee</span>
                                            <span
                                                v-else-if="row.subject_type && (row.subject_type).replace(/\\/g, '-') == 'App-Models-Hr-Line'"
                                                class="badge badge-warning">Line</span>
                                        </template>
                                        <template v-else-if="column.key === 'subject_id'">
                                            <span
                                                v-if="row.subject_type && (row.subject_type).replace(/\\/g, '-') == 'App-Models-Hr-Department'">{{
                                                    row.subject.hr_department_name }}</span>
                                            <span
                                                v-else-if="row.subject_type && (row.subject_type).replace(/\\/g, '-') == 'App-Models-Employee'">
                                                {{ row.subject?.as_name }}<br>({{ row.subject?.associate_id }})<br>({{
                                                    row.subject?.department?.hr_department_name }})
                                            </span>
                                            <span
                                                v-else-if="row.subject_type && (row.subject_type).replace(/\\/g, '-') == 'App-Models-Hr-Line'">{{
                                                    row.subject.hr_line_name }} | {{ row.subject.floor.hr_floor_name
                                                }}</span>
                                        </template>
                                        <template v-else-if="column.key === 'paths'">
                                            <span type="span" class="badge badge-sm "
                                                :class="row[column.key] ? 'badge-success' : 'badge-danger'">{{
                                                    row[column.key] ? 'Exist' :
                                                        'Not Exist'
                                                }}</span>
                                        </template>
                                        <template
                                            v-else-if="column.type === 'text' || column.type === 'select' || column.type === 'daterange' || column.type === 'date'">
                                            <template v-if="column.key === 'order_consumption_code'">
                                                <span class="text-success" style="cursor: pointer;"
                                                    @click="$parent.showOrderPOSize(row, options.responseData.indexOf(row))">{{
                                                        row.order_code }}</span>
                                            </template>
                                            <template v-else-if="column.key === 'product'">
                                                {{ row.product.name }}
                                            </template>
                                            <template v-else>
                                                <span :class="[column.className, column.key]"
                                                    v-if="typeof column.render === 'function'"
                                                    v-html="column.render(row)"></span>
                                                <span :class="[column.className, column.key]" v-else-if="column.limit">
                                                    {{ row[column.key] ? (row[column.key].length > column.limit ?
                                                        row[column.key].substring(0, column.limit) + '...' :
                                                        row[column.key]) : '' }}
                                                </span>
                                                <span :class="[column.className, column.key]" v-else>{{ row[column.key]
                                                    }}</span>
                                            </template>

                                        </template>
                                        <template v-else-if="column.type === 'link'">
                                            <a :href="column.url">{{ row[column.key] }}</a>
                                        </template>
                                        <template v-else-if="column.type === 'image'">
                                            <img v-if="row[column.key]" :src="row[column.key]"
                                                onerror="this.onerror=null; this.src='/assets/files/style/placeholder.png'"
                                                alt="Image" width="30" height="40">
                                            <img v-else :src="row[column.key]" src="/assets/files/style/placeholder.png"
                                                onerror="this.onerror=null; this.src='/assets/files/style/placeholder.png'"
                                                alt="Image" width="30" height="40">
                                        </template>
                                        <template v-else-if="column.type === 'object'">
                                            {{ column.modifier(row[column.key], row) }}
                                        </template>
                                        <template v-else-if="column.type === 'component'">
                                            <component :is="column.componentName" :value="row[column.key]" />
                                        </template>
                                        <template v-else-if="column.type === 'action'">
                                            <div class="btn-group">
                                                <a type="button" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="true" title="Action">
                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-button-menu"
                                                    :id="'open-dropdown-' + row_index">
                                                    <div class="text-black"
                                                        v-for="(action, action_index) in column.actions"
                                                        :key="action_index">
                                                        <a v-if="(typeof action.visible === 'function' ? action.visible(row) : true) && action.url"
                                                            :href="baseUrl + '/' + action.url(row)"
                                                            :target="action.target || '_self'"
                                                            class="dropdown-item btn btn-sm hidden-print"
                                                            :class="action.disabled(row)"
                                                            :disabled="action.disabled(row)" @click.stop="">
                                                            <i class="text-primary ace-icon fa"
                                                                :class="action.icon"></i>
                                                            <span class="text-black">{{ typeof action.label ===
                                                                'function' ? action.label(row) : action.label }}</span>
                                                        </a>
                                                        <a v-else-if="action.action"
                                                            class="dropdown-item btn btn-sm hidden-print"
                                                            @click="action.action(row, row_index)"
                                                            :disabled="action.disabled(row)">
                                                            <i class="text-primary ace-icon fa"
                                                                :class="action.icon"></i>
                                                            <span class="text-black">{{ typeof action.label ===
                                                                'function' ? action.label(row) : action.label }}</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-else-if="column.type === 'custom-link'">
                                            <a v-if="column.render(row) == 'inspection_fabric'" style="color: #3490dc;"
                                                @click.prevent="column.action(row)" class="tooltip-container">
                                                <i :class="column.icon(row)"></i>
                                                <span class="tooltip-text-if">Inspection Fabric</span>
                                            </a>
                                            <a v-else-if="column.render(row) == 'complain'" style="color: #3490dc;"
                                                @click.prevent="column.action(row)" class="tooltip-container">
                                                <i :class="column.icon(row)"></i>
                                            </a>
                                            <a v-else style="color: #3490dc;" @click.prevent="column.action(row)">
                                                <span v-html="column.render(row)"></span>
                                            </a>
                                        </template>
                                        <template v-else-if="column.type === 'custom-html'">
                                            <span :class="column.className">
                                                <template v-if="typeof column.render === 'function'">
                                                    <span :class="[column.className, column.key]"
                                                        v-html="column.render(row)"></span>
                                                </template>
                                            </span>
                                        </template>
                                        <template v-else-if="column.type === 'custom-click'">
                                            <span :class="column.className">
                                                <template v-if="typeof column.render === 'function'">
                                                    <span :class="[column.className, column.key]"
                                                        v-html="column.render(row)"
                                                        @click="handleClickRow($event, row)"></span>
                                                </template>
                                            </span>
                                        </template>
                                        <template v-else-if="column.type === 'custom-btn'">
                                            <div v-html="column.render(row)"></div>
                                        </template>
                                    </td>
                                </tr>
                                <tr v-if="!options.loader && options.responseData.length == 0">
                                    <td :colspan="columns.length">
                                        <center class="p-2">
                                            No data found!
                                        </center>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row row-pagination pt-3" v-if="options.loader === false">
                <div class="col-sm-6 col-md-6">
                    <div class="dataTables_info" id="example_info" role="status" aria-live="polite">
                        Showing
                        {{ (options.meta.current_page - 1) * options.meta.per_page + 1 }}
                        to
                        {{ Math.min(options.meta.total, options.meta.current_page * options.meta.per_page) }}
                        of
                        {{ options.meta.total }} entries
                    </div>
                </div>
                <div class="col-sm-6 col-md-6">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination justify-content-end">
                            <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                <a class="page-link" @click.prevent="getListData(options.links.first)"> <i
                                        class="las la-angle-double-left"></i> First </a>
                            </li>
                            <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                <a class="page-link" @click.prevent="getListData(options.links.prev)" title="Previous">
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
                                <a class="page-link" title="Next" @click.prevent="getListData(options.links.next)">
                                    <i class="las la-angle-right"></i>
                                </a>
                            </li>
                            <li class="page-item"
                                :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                <a class="page-link" @click.prevent="getListData(options.links.last)"> Last <i
                                        class="las la-angle-double-right"></i> </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- Multiple Bundle Cut -->
            <div v-if="showMultipleBundleCutModal" id="right_modal_item" role="dialog"
                aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true"
                style="display: block">
                <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                    <div v-if="loader" class="modal-content">
                        <div class="row">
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
                    </div>
                    <div v-else class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Multiple Bundle Statement</h5>
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="showMultipleBundleCutModal = false">
                                <i class="fa fa-times-circle"></i> Close
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="sampleModal">
                                <div class="container-fluid">

                                    <div class="row">
                                        <div class="col-lg-2">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.unit_id" :options="$parent?.units ?? []"
                                                    label="name" :reduce="unit => unit.id" :id="'unit_id'"
                                                    placeholder="Unit ..."></v-select>
                                                <label :for="'unit_id'">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.order" :filterable="false"
                                                    :options="orderList" label="order_code" :reduce="(order) => order"
                                                    @search="onOrderSearch" @input="onChangeOrd"
                                                    placeholder="Search order No. ...">
                                                </v-select>
                                                <label>Order No</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3" v-if="parseFloat(order_clr_list.length) > 0">
                                            <div class="form-group has-float-label">
                                                <v-select v-model="fields.clr_id" :options="order_clr_list"
                                                    label="clr_name" :reduce="(clr) => clr" id="filter-clr-id"
                                                    placeholder="Select Color ...">
                                                    <template slot="no-options">
                                                        Type to search color ...
                                                    </template>
                                                </v-select>
                                                <label for="filter-clr-id">PO Color </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-3" v-if="parseFloat(style_clr_list.length) > 0">
                                            <div class="form-group has-float-label">
                                                <v-select v-model="fields.stl_clr_id" :options="style_clr_list"
                                                    label="clr_name" :reduce="(clr) => clr" id="filter-stl-clr-id"
                                                    placeholder="Select style Color ..." append-to-body>
                                                    <template slot="no-options">
                                                        Type to search style color ...
                                                    </template>
                                                </v-select>
                                                <label for="filter-stl-clr-id">Style Color </label>
                                            </div>
                                        </div>
                                        <div class="col-lg-2">
                                            <button type="button" class="btn btn-sm btn-primary"
                                                @click.prevent="searchMultipleBundleCut">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </div>
                                        <div class="col-lg-2 text-right">
                                            <button type="button" class="btn btn-sm btn-success"
                                                v-if="selectedIds.length > 0" @click.prevent="selectedView">
                                                <i class="fa fa-eye"></i> View
                                            </button>
                                        </div>
                                    </div>
                                    <hr class="mt-4 mb-6" />
                                    <div class="row">
                                        <div class="px-3 w-100 table-responsive"
                                            style="max-height: calc(100vh - 345px); z-index: 99;">
                                            <table class="table table-sm table-bordered table-hover"
                                                style="display: table">
                                                <thead>
                                                    <tr class="sticky-top" style="background: aliceblue;">
                                                        <th scope="col">#</th>
                                                        <th scope="col">SL.</th>
                                                        <th scope="col">Code</th>
                                                        <th scope="col">Unit</th>
                                                        <th scope="col">Buyer</th>
                                                        <th scope="col">Order</th>
                                                        <th scope="col">Color</th>
                                                        <th scope="col">Cut No</th>
                                                        <th scope="col">Date</th>
                                                        <th scope="col">Line</th>
                                                        <th scope="col">Qty</th>
                                                        <th scope="col">Created By</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(item, index) in dataList" :key="item.id">
                                                        <td>
                                                            <input type="checkbox"
                                                                :value="{ statement_id: item.id, cpm_id: item.cpm_id, hr_unit_id: item.unit_id, unit_name: item.hr_unit_short_name, buyer_id: item.b_id, buyer_name: item.b_shortname, order_data: item.order_data, clr_data: item.clr_data, cut_no: item.cut_no, statement_date: item.statement_date, hr_line_name: item.hr_line_name, line_id: item.line_id, total_qty: item.total_qty, created_by: item.created_by, name: item.name, clr_qty: item.clr_qty, stl_id: item.stl_id, style_name: item.stl_no, excess_cut_prctg: item.excess_cut_prctg, stl_description: item.stl_description, order_qty:item.order_qty, hr_unit_logo:item.hr_unit_logo }"
                                                                v-model="selectedIds">
                                                        </td>
                                                        <td>{{ index + 1 }}</td>
                                                        <td>{{ `ST-${item.id}` }}</td>
                                                        <td>{{ item.hr_unit_short_name }}</td>
                                                        <td>{{ item.b_shortname }}</td>
                                                        <td>
                                                            <span v-for="(order, i) in JSON.parse(item.order_data)"
                                                                :key="i">
                                                                {{ order.order_code }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span v-for="(clr, i) in JSON.parse(item.clr_data)"
                                                                :key="i">
                                                                {{ clr.clr_name }} - {{ clr.clr_addt_name }}
                                                            </span>
                                                        </td>
                                                        <td>{{ item.cut_no }}</td>
                                                        <td>{{ item.statement_date }}</td>
                                                        <td>{{ item.hr_line_name }}</td>
                                                        <td>{{ item.total_qty }}</td>
                                                        <td>{{ item.name }}</td>
                                                    </tr>
                                                    <tr v-if="!dataList.length">
                                                        <td colspan="12" class="text-center text-muted">No data found
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <MultipleStView v-if="multipleStModal" :statement="multiple_statement" @hideModal="multipleStModal = false" />
            <!-- End Multiple Bundle Cut -->
        </template>
    </div>
</template>

<script>
import MultipleStView from './MultipleStView.vue';
export default {
    name: "DataTable",
    components: {
        MultipleStView
    },
    data() {
        return {
            baseUrl: window.location.origin,
            multipleStModal: false,
            defaultOrder: "",
            showMultipleBundleCutModal: false,
            unitList: [],
            orderList: [],
            order_clr_list: [],
            style_clr_list: [],
            dataList: [],
            selectedIds: [],
            fields: {
                unit_id: "",
                order_id: "",
                style_id: "",
                clr_id: "",
                stl_clr_id: "",
                article_id: "",
                order: {},
            },
            daterange: {
                from: "",
                to: ""
            },
            showPerPage: [10, 20, 30, 50, 100, "All"],
            options: {
                loader: false,
                title: "Custom Datatable",
                responseData: [],
                columns: [],
                meta: {},
                links: {},
                request: {
                    per_page: 20,
                    search: "",
                    orderBy: "",
                    orderDir: "",
                },
                filter: {},
            },
            checkPerPage: "",
            delayTimeout: null,
            dropdown_menu: false,
            daterange_filtered: {
                value: false,
                label: "",
            },
            stage: 'one',
            stages: [
                { 'id': 'one', 'name': 'One' },
                { 'id': 'many', 'name': 'Many' },
            ],
            shrinkage_sheets: [
                { 'id': '0', 'name': 'All Cotton & Spandex' },
                { 'id': '68', 'name': 'Bi-stretch' },
            ],
            multiple_statement: {}
        };
    },
    props: {
        dataUrl: String,
        columns: Array,
        exports: Object,
    },
    emits: ['add-new'],
    mounted() {
        this.getListData();
        document.addEventListener('click', this.onClickOutside);
    },
    beforeDestroy() {
        document.removeEventListener('click', this.onClickOutside);
    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.filter": function () {
            this.getListData();
        },
    },
    created() {
        this.columns = this.columns;
    },
    computed: {

    },
    methods: {
        emitAddNew() {
            console.log('emit');

            this.$emit('add-new'); // Emit the event to CommonSalary.vue
        },
        emitMultipleBundleCut() {
            this.showMultipleBundleCutModal = true;
        },
        onChangeOrd() {
            //console.log(this.fields.order);
            this.order_clr_list = [];
            this.style_clr_list = [];
            let stl_id = this.fields.order.mr_style_stl_id;
            axios.get('/merch/search/style-wise-color-info/' + stl_id).then((rsp) => {
                //console.log(rsp);
                if (rsp.data.po_colors.length > 0) {
                    this.order_clr_list = rsp.data.po_colors;
                } else if (rsp.data.stl_colors.length > 0) {
                    this.style_clr_list = rsp.data.stl_colors;
                }
            })
                .catch((error) => {
                    console.log(error);
                });
        },
        onOrderSearch(search, loading) {
            if (search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    this.orderList = [];
                    axios.get(`/merch/search/buyer-order-info-list?search_text=${search}`)
                        .then((rsp) => {
                            this.orderList = rsp.data;
                            console.log(this.orderList);
                        })
                        .catch((error) => {
                            console.log(error);
                        })
                        .finally(() => {
                            loading(false);
                        });
                }, 1000);
            }
        },
        searchMultipleBundleCut(event) {
            if (event) event.preventDefault();
            this.showMultipleBundleCutModal = true;
            console.log('searchMultipleBundleCut', this.fields);

            axios.get(`/production/order-color-wise-statement-list?order_id=${this.fields.order.order_id}&color_id=${this.fields.clr_id.clr_id}&unit_id=${this.fields.unit_id}`)
                .then((rsp) => {
                    console.log(rsp);
                    this.dataList = rsp.data;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
        selectedView() {
            // `selectedIds` already contains all checked IDs
            console.log('Selected IDs:', this.selectedIds);

            axios.post('/production/multiple-statement-list-view', { selected: this.selectedIds }, {
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(res => {
                console.log(res.data)
                this.multiple_statement = res.data.statements; 
                this.multipleStModal = true;
            })
            .catch(err => console.error(err));
        },
        closeMultipleBundleCutModal() {
            this.showMultipleBundleCutModal = false;
        },
        handleContextMenu(event) {
            event.stopPropagation();
        },
        dateRangeFrom(event) {
            event.stopPropagation();
            const value = event.target.value;
            if (value) {
                if (!this.daterange.to) {
                    this.daterange.to = value;
                }
            }
        },
        openDropDown(event, row_index) {
            if (!event.target.classList.contains('dropdown-item') && !event.target.classList.contains('text-black')) {
                event.preventDefault();
                this.closeOption();
                const isFromBottom = event.clientY > window.innerHeight - 300;
                var menus = document.querySelectorAll('.dropdown-menu');
                menus.forEach((menu) => menu.classList.remove('show'));
                var left = $(window).width() - (event.clientX + 90);

                if (this.dataUrl.includes('getPIListDataNew') || this.dataUrl.includes('getPoOrderListDataNew') || this.dataUrl.includes('getPoOrderListDataNew')) {
                    const scrollableElement = this.$refs.scrollableElement;
                    if (scrollableElement.scrollLeft == 0) {
                        left = left + 200;
                    } else {
                        left = left + scrollableElement.scrollLeft + 100;
                    }
                }

                if (isFromBottom) {
                    $("#open-dropdown-" + row_index).css({ "left": -left + "px", "top": "-240px" });
                } else {
                    $("#open-dropdown-" + row_index).css({ "left": -left + "px", "top": "0px" });
                }
                const dropdown = document.getElementById('open-dropdown-' + row_index);
                if (dropdown) {
                    dropdown.classList.add('show');
                }
            }
        },
        closeOption() {
            var menus = document.querySelectorAll('.dropdown-menu');
            menus.forEach((menu) => menu.classList.remove('show'));
        },
        onClickOutside(event) {
            if (!event.target.classList.contains('dropdown-item') && !event.target.classList.contains('text-black')) {
                var menus = document.querySelectorAll('.dropdown-button-menu');
                menus.forEach((menu) => menu.classList.remove('show'));
            }
        },
        search(value) {
            this.options.request.search = value;
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                if (typeof this.exports.back_response !== 'undefined' && this.exports.back_response == true) {
                    this.getListData().then(() => {
                        if (this.options.responseData.length === 1) {
                            this.$emit('data-fetched', this.options.responseData[0]);
                        }
                    });
                } else {
                    this.getListData();
                }

            }, 1000);
        },
        async filterRange(column_title) {
            if (this.daterange.from != '' && this.daterange.to != '') {
                const dataUrl = window.location.origin + this.dataUrl;
                this.options.loader = true;
                this.options.responseData = [];
                this.options.meta = {};
                this.options.links = {};
                await axios
                    .get(dataUrl, { params: Object.assign(this.options.request, this.options.filter, { export: '' }, { range: this.daterange }) })
                    .then((res) => {
                        this.options.loader = false;
                        this.options.responseData = res.data.data;
                        this.options.links = res.data.links;
                        this.options.meta = res.data.meta;
                        this.daterange_filtered.value = true;
                        this.daterange_filtered.label = column_title;
                    })
                    .catch((err) => {
                        this.options.loader = false;
                        console.log(err);
                    });
            }
        },
        clearColumnHide() {
            this.columns.map((item) => {
                item.isVisible = false;
            });
        },
        resetColumnHide() {
            this.columns.map((item) => {
                return (item.isVisible = true);
            });
        },
        // filter(name, value) {
        //     // console.log(name, value);
        //     if (!this.options.request.filter) {
        //         this.options.request.filter = {};
        //     }
        //     this.options.request.filter[name] = value;
        //     clearTimeout(this.delayTimeout);
        //     this.delayTimeout = setTimeout(() => {
        //         this.getListData();
        //     }, 1000);
        // },
        filter(name, value) {
            if (name) {
                if (!this.options.request.filter) {
                    this.options.request.filter = {};
                }
                this.options.request.filter[name] = value;
            } else {
                this.options.request.filter = value;
            }
            // console.log( this.options.request.filter);
            // console.log( value);

            //    alert('ss');
            clearTimeout(this.delayTimeout);
            this.delayTimeout = setTimeout(() => {
                this.getListData();
            }, 1000);
        },
        // filter(name, value) {
        //     this.options.request.filter = {
        //         "name": name,
        //         "value": value
        //     }
        //     clearTimeout(this.delayTimeout);
        //     this.delayTimeout = setTimeout(() => {
        //         this.getListData();
        //     }, 1000);
        // },
        updateInside(id, value) {
            this.options.responseData = this.options.responseData.map(val => {
                if (val.id === id) {
                    return { ...val, ...value };
                }
                return val;
            });
        },
        deleteInside(id) {
            this.options.responseData = this.options.responseData.filter(val => val.id !== id);
        },
        reset() {
            this.getListData();
        },
        async getListData(url) {
            const dataUrl = window.location.origin + this.dataUrl;
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
                .get(url ?? dataUrl, { params: Object.assign(this.options.request, this.options.filter, { export: '' }, { range: this.daterange }) })
                .then((res) => {
                    console.log(res);
                    this.options.loader = false;
                    this.options.responseData = res.data.data;
                    this.options.links = res.data.links;
                    this.options.meta = res.data.meta;
                })
                .catch((err) => {
                    this.options.loader = false;
                    console.log(err);
                });
        },
        async exportData(type) {
            $(".app-loader").show();
            const dataUrl = window.location.origin + this.dataUrl;
            let params = {};
            if (type == 'print') {
                params = Object.assign(this.options.request, this.options.filter, { export: type }, { columns: JSON.stringify(this.columns) });
            } else if (type == 'excelpro') {
                params = Object.assign(this.options.request, this.options.filter, { export: type });
                const query = decodeURI($.param(params));
                window.open(`${dataUrl}?${query}`, '_blank');
                $(".app-loader").hide();
            } else {
                params = Object.assign(this.options.request, this.options.filter, { export: type });
            }
            // console.log('dataUrl', dataUrl);
            await axios
                .get(dataUrl, {
                    params: params
                })
                .then((res) => {
                    $(".app-loader").hide();
                    // console.log("res", res);
                    if (res.data.download) {
                        window.open(res.data.download, '_blank');
                        // console.log("res.data.download", res.data.download);
                        // window.open(window.location.origin + '/' + res.data.download, '_blank');
                    } else if (res.data.html) {
                        const printWindow = window.open('', '_blank');
                        printWindow.document.write(res.data.html);
                        printWindow.document.close();
                        printWindow.print();
                    }
                })
                .catch((err) => {
                    $(".app-loader").hide();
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
            this.columns.map((item) => {
                return (item.isVisible = true);
            });
        },
        printFunction(url) {
            window.open(url, "_blank", "height=600,width=800");
        },
        refreshTable() {
            this.daterange_filtered.value = false;
            this.daterange_filtered.label = "";
            this.options.request.search = "";
            this.options.request.filter = {};
            let elements = document.getElementsByClassName("filter-input");
            for (let i = 0; i < elements.length; i++) {
                elements[i].value = "";
            }
            this.daterange = {
                from: "",
                to: "",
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
        closeOption() {
            let dropdownCollection = document.getElementsByClassName("dropdown-menu-right");
            for (let i = 0; i < dropdownCollection.length; ++i) {
                let item = dropdownCollection[i];
                item.classList.remove("show");
            }
        },
        handleClickRow(event, row) {
            this.$emit('clicked', row)
            // const target = event.target;
            // if (target.matches('.your-clickable-class')) {
            //     // Your click handler logic here
            //     const rowId = target.getAttribute('data-id'); // Adjust as needed
            //     this.onClickAction(rowId);
            // }
        },
    }
};
</script>

<style scoped>
.datatable-custom-grid .dropdown-menu {
    width: max-content;
    min-width: 250px;
}

a.dropdown-item[disabled] span,
a.dropdown-item[disabled] i {
    color: gray !important;
}

.text-custom {
    color: #827979;
}

.vs__search,
.vs__search:focus {
    display: none !important;
}

.vs__actions {
    display: inline-flex !important;
    height: fit-content !important;
}

.vs__selected-options {
    display: contents !important;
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

.page-item:first-child .page-link,
.page-item:last-child .page-link {
    display: flex;
}

.has-search {
    margin-bottom: 0px !important;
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

/*Scrollable and fixed column table*/
.table-container {
    width: 100%;
    height: 550px;
    overflow: scroll;
}

/* table#app-table tr th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
}*/

table#app-table td:last-child {
    background: transparent;
}

table#app-table tr th {
    position: sticky;
    top: 0;
    z-index: 10;
    background: #089bab;
    padding: 0.7rem;
}

th.text-center.table-title {
    vertical-align: middle;
}

input.vs__search {
    display: none !important;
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
</style>
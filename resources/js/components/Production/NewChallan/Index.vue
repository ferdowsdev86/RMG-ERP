<template>
    <div class="panel panel-info">
        <div class="row">
            <div class="col-md-12">
                <!-- <div class="panel panel-info"> -->
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">

                            <div class="col-sm-5">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <div class="btn-group column-hide-show" role="group">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in options.columns" :key="column_index" style="padding-bottom: 0px; padding-top: 3px;">
                                                    <h6>{{ column.title }}</h6>
                                                    <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                        <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible" :id="column_index" :checked="column.isVisible" />
                                                        <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr />
                                        <div class="dropdown-item">
                                            <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">Clear</button>
                                        </div>
                                    </div>
                                </div>
                                <template v-for="(export_info, export_index) in Object.keys(options.exports)">
                                    <a href="javascript:void(0)"
                                        v-if="export_info === 'csv'"
                                        @click.prevent="exportData('csv')"
                                        class="btn btn-outline-success btn-sm mr-1">{{
                                            export_info.toUpperCase()
                                        }}</a>

                                    <a href="javascript:void(0)"
                                        v-else-if="export_info === 'excel'"
                                        @click.prevent="exportData('excel')"
                                        class="btn btn-outline-warning btn-sm">{{
                                            export_info.toUpperCase()
                                        }}</a>
                                </template>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm"> <i class="la la-refresh"></i> Refresh </a>
                                
                                <p class="pull-right" style="color: crimson; padding-top: 5px;"><b>Total Shipped Qty: </b>{{ totalShippedQty }}</p>
                            </div>
                            <!-- <div class="col-md-12 text-right">
                                <a class="btn btn-primary btn-sm" @click="create"> <i class="las la-plus-circle"></i> Add New </a>
                            </div> -->

                            <div class="col-sm-7 d-flex justify-content-end">
                                 <a class="btn btn-success btn-sm mr-3" @click="create"> <i class="las la-plus-circle"></i> Add New </a>
                                <a class="btn btn-primary btn-xs mr-3 d-flex align-items-center" @click="poProcess"> Size Segregate </a>
                               
                                <a v-if="attributes.wash_production" class="btn btn-success btn-xs mr-3  d-flex align-items-center" @click="washProduction=true"> Wash Production </a>
                                <a v-if="attributes.wash_challan_tracking" class="btn btn-warning btn-xs mr-3  d-flex align-items-center" @click="washChallanTracking=true">Wash Challan Tracking </a>
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input style="height: 30px !important;" type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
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
                                                    <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                        <template v-if="column.orderable && index == 1">
                                                            <input type="text" name="filter" id="filter_category" v-model.lazy="options.filter.challan_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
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
                                                        <template v-else-if="column.orderable && index == 2">
                                                            <input type="text" name="filter" id="filter_category" v-model.lazy="options.filter.unit_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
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
                                                        <template v-else-if="column.orderable && index == 4">
                                                            <!-- <input type="text" name="filter" id="filter_category" v-model="options.filter.challan_date" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" /> -->
                                                            <div class="btn-group column-hide-show bg-transparent" role="group">
                                                                <a id="per-page-dropdown" type="button" class="dropdown-toggle text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                            <!-- <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span> -->
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 5">
                                                            <input type="text" name="filter" id="filter_category" v-model.lazy="options.filter.buyer_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                            <!-- <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span> -->
                                                        </template>
                                                        <!-- <template v-else-if="column.orderable && index == 8">
                                                            <input type="text" name="filter" id="filter_category" v-model="options.filter.shipping_mode_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" /> -->
                                                            <!-- <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span> -->
                                                        <!-- </template> -->
                                                        <template v-else-if="column.orderable && index == 6">
                                                            <v-select v-model="options.filter.challan_type_name"
                                                                :options="challan_types"
                                                                label="key"
                                                                :reduce="(ct) => ct.value" id="challan_type_name"
                                                                placeholder="Select Challan Type"
                                                               
                                                                style="font-weight: normal;color: #758489;width: 150px;height: 39px;padding: 0;">
                                                            </v-select>
                                                            <!-- <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span> -->
                                                        </template>
                                                         <template v-else-if="column.orderable && index == 7">
                                                            <v-select v-model="options.filter.wash_type"
                                                                :options="wash_challan_types"
                                                                label="key"
                                                                :reduce="(ct) => ct.value" id="wash_type"
                                                                placeholder="Select Wash Type"
                                                                style="font-weight: normal;color: #758489;width: 150px;height: 39px;padding: 0;">
                                                            </v-select>

                                                        </template>
                                                        <template v-else-if="column.orderable && index == 8">
                                                            <input type="text" name="filter" id="filter_category" v-model.lazy="options.filter.destination" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                            <!-- <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span> -->
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 11">
                                                            <input type="text" name="filter" id="order_code_search" v-model.lazy="options.filter.order_code" @keyup.enter="getListData" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white; width: 150px; justify-self: center;">
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 12">
                                                            <input type="text" name="filter" id="po_no_search" v-model.lazy="options.filter.po_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white; width: 150px">
                                                            <!-- <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span> -->
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 13">
                                                            <input type="text" name="filter" id="created_by" v-model.lazy="options.filter.created_by" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white; width: 150px">
                                                        </template>
                                                        <template v-else-if="column.orderable">
                                                            {{ column.title }}
                                                            <!-- <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                                &#8593; &#8595;
                                                            </span> -->
                                                        </template>
                                                        <template v-else>
                                                            {{ column.title }}
                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <template v-else>
                                                    <tr  v-for="(row, row_index) in options.responseData" :key="row_index" :class="Number(row.draft_status) === 1 ? 'table-warning' : ''" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                        <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
                                                            <template v-if="column.type === 'sl'">
                                                                {{ (parseInt(row_index) + parseInt(1)) }}
                                                            </template>
                                                            <template v-else-if="column.type === 'text'">
                                                                <template v-if="column.key === 'destination'">
                                                                    {{ row.to_unit_id && parseInt(row.to_unit_id) > 0 && !row.os_unit_id ? attributes.unit.find(item => parseInt(item.hr_unit_id) === parseInt(row.to_unit_id))?.hr_unit_short_name : (parseInt(row.to_unit_id) === -1 ? 'Others' : row[column.key])  }}
                                                                </template>
                                                                <template v-else-if="column.key === 'dispatch_by'">
                                                                    {{ row.dispatch_datetime ? dateTime(row.dispatch_datetime) : null }}
                                                                </template>
                                                                 <template v-else-if="column.key === 'wash_type'">
                                                                     <span v-if="[1,2].includes(parseInt(row.wash_return_type))">{{ parseInt(row.wash_return_type) === 1 ? 'Wash ' : 'Rhinestone ' }}</span>
                                                                {{ wash_challan_types.find(item => parseInt(item.value) === parseInt(row.wash_type))?.key }} 
                                                               
                                                                <span v-if="parseInt(row.challan_type) === 2" :class="parseInt(row.receive_status) === 1 ? 'text-success' : 'text-danger'">({{ parseInt(row.receive_status) === 1 ? 'Received' : 'Pending' }})</span>
                                                            </template>
                                                                <template v-else-if="column.key === 'po_numbers'">
                                                                    <span v-for="(val, i) in getVisibleValues(row, row_index)" :key="i">
                                                                        {{ val }}<span v-if="i !== getVisibleValues(row, row_index).length - 1">, </span>
                                                                    </span>

                                                                    <!-- Show "..." if not expanded and there's more -->
                                                                    <span v-if="!expandedRows[row_index] && row.po_numbers?.length > 2">
                                                                        <a href="#" @click="toggleRow(row)"> ...</a>
                                                                    </span>

                                                                    <!-- Show "show less" if expanded -->
                                                                    <!-- <span v-if="expandedRows[row_index] && row.po_numbers.length > 2">
                                                                        <a href="#" @click.prevent="toggleRow(row_index)"> show less</a>
                                                                    </span> -->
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
                                                                       
                                                                        <template v-if="parseInt(row.challan_type) === 2 && parseInt(row.receive_status) !== 1">
                                                                            <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="edit(row.id)">
                                                                                <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                                <span class="text-black">Edit </span>
                                                                            </a>
                                                                        </template>
                                                                        <template v-if="(parseInt(row.challan_type) === 3 && [1,2].includes(parseInt(row.material_type)) && parseInt(row.os_unit_id) > 0)">
                                                                            <a v-if="Number(row.draft_status) === 1" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="edit(row.id)">
                                                                                <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                                <span class="text-black">Edit </span>
                                                                            </a>
                                                                        </template>
                                                                        <button  class="dropdown-item btn btn-sm btn-secondary hidden-print" style="cursor: pointer;" @click="viewChallanModal(row.id)">
                                                                            <i class="ace-icon fa fa-eye bigger-120"></i>
                                                                            <span class="text-black">View </span>
                                                                        </button>

                                                                        <a v-if="[0,1].includes(parseInt(row.challan_type))" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="clone(row.id)">
                                                                            <i class="ace-icon fa fa-clone bigger-120"></i>
                                                                            <span class="text-black">Clone</span>
                                                                        </a>

                                                                        <template v-if="![2,3,4].includes(parseInt(row.challan_type))">
                                                                            <a v-if="parseInt(row.dispatch_status) !== 1 && attributes.edit || attributes.user_id === row.created_by" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="edit(row.id)">
                                                                                <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                                <span class="text-black">Edit </span>
                                                                            </a>
                                                                            
                                                                            <a  v-if="parseInt(row.dispatch_status) !== 1 && (attributes.delete || attributes.user_id === row.created_by)"  class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="deleteChallan(row.id,tableData.indexOf(row))">
                                                                                <i class="fa fa-trash text-danger"></i>
                                                                                <span class="text-black">Delete </span>
                                                                            </a>
                                                                            <a  v-if="parseInt(row.dispatch_status) !== 1"  class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="dispatchChallan(row,tableData.indexOf(row))">
                                                                                <i class="fa fa-check-square-o text-success" aria-hidden="true"></i>
                                                                                <span class="text-black">Challan Dispatch </span>
                                                                            </a>

                                                                        </template>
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
                <ViweModal v-if="viewModal" :data="viewData" :challan_id="viewChallanId" @hideModal="viewModal = false" />
                <CreateModal v-if="createModal" :data="createData" @hideModal="createModal = false" />
                <PoProcessModal v-if="poProcessModal" :data="createData" @hideModal="poProcessModal = false" />
                <EditModal v-if="editModal" :data="editData" :challan_id="editChallanId" @hideModal="editModal = false" />
                <CloneModal v-if="cloneModal" :data="editData" :challan_id="cloneChallanId" @hideModal="cloneModal = false" />
                <WashProduction v-if="washProduction" @hideModal="washProduction = false" />
                <WashChallanTracking v-if="washChallanTracking" @hideModal="washChallanTracking = false" />
            </div>
        </div>
        <!-- /.page-content -->
        <!-- <div class="modal fade" v-if="poNumbersModal" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"> -->
        <div id="po_number_modal" v-if="poNumbersModal" role="dialog" aria-labelledby="po_number_modal" class="modal fade show"
        aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="po_number_modal_title">PO Numbers</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" @click="poModalClose">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <tr>
                                <th class="py-1">Challan No</th>
                                <td class="py-1">{{ poInfo?.challan_no }}</td>
                            </tr>
                            <tr>
                                <th class="py-1">Challan Date</th>
                                <td class="py-1">{{ poInfo?.challan_date }}</td>
                            </tr>
                            <tr>
                                <th class="py-1">Unit</th>
                                <td class="py-1">{{ poInfo?.hr_unit_short_name }}</td>
                            </tr>
                        </table>
                        <ul style="column-count: 3; padding-left: 20px;">
                            <li v-for="(po, i) in poNumbers" :key="i">{{ po }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>


    </div>
</template>

<script>
import ViweModal from "./View";
import CreateModal from "./Create";
import PoProcessModal from "./PoProcessed";
import EditModal from "./Edit";
import CloneModal from "./Clone";
import moment from "moment-timezone";
import WashProduction from "./WashProduction.vue";
import WashChallanTracking from "./WashChallanTracking.vue";

    export default {
        name: "NewChallan_List",
        components: {
            ViweModal,
            CreateModal,
            PoProcessModal,
            EditModal,
            CloneModal,
            WashProduction,
            WashChallanTracking
        },
        props: [ 'attributes' ],
        data() {
            return {
                viewChallanId: null,
                editChallanId: null,
                cloneChallanId: null,
                expandedRows: {},
                viewModal: false,
                poNumbersModal: false,
                washProduction: false,
                washChallanTracking: false,
                poNumbers: "",
                poInfo: {},
                viewData: {},
                createModal: false,
                poProcessModal: false,
                createData: {},
                editModal: false,
                cloneModal: false,
                editData: {},
                filterPoNOInput: "",
                search: "",
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                challan_types:[{key:'Export', value:0},{key:'General/Get Pass',value:1},{key:'Wash',value:2},{key:'RM/Garments',value:3}],
                wash_challan_types:[{key:'Wash',value:1},{key:'Rewash',value:2},{key:'Reinstone',value:3},{key:'Return Production',value:4},{key:'Return Sewing',value:5}],
                showPerPage: [10, 20, 30, 50, 100, "All"],
                dataUrl: window.location.origin + "/production/newchallan/challan_list",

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
                            title: "Challan NO",
                            type: "text",
                            key: "challan_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Unit",
                            type: "text",
                            key: "hr_unit_short_name",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Date",
                            type: "text",
                            key: "challan_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Input Time",
                            type: "text",
                            key: "create_time",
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
                            title: "Challan Type",
                            type: "text",
                            key: "challan_type_name",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Wash Type",
                            type: "text",
                            key: "wash_type",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Destination",
                            type: "text",
                            key: "destination",
                            isVisible: true,
                            isFilter: true,
                            orderable: true,
                            textAlign: "center",
                        },

                        {
                            title: "Total Shipped Qty",
                            type: "text",
                            key: "total_shift_qty",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Total Carton Qty",
                            type: "text",
                            key: "total_carton_qty",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Order Code",
                            type: "text",
                            key: "order_codes",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "PO Numbers",
                            type: "text",
                            key: "po_numbers",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Generated By",
                            type: "text",
                            key: "created_by",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Dispatch By",
                            type: "text",
                            key: "dispatch_by",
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
                    filter: {
                        challan_no: "",
                        unit_name: "",
                        buyer_name: "",
                        shipping_mode_name: "",
                        challan_type_name: "",
                        from_date:'',
                        destination:'',
                        to_date:'',
                        order_code: '',
                        po_no: '',
                        created_by:'',
                        wash_type:''
                    },
                },
                tableData: [],
                isReqActive: false,
                req_type: '',
                os_units: [],
                delayTimer: null,
            };
        },

        mounted() {
            // this.getListData();
            const params = new URLSearchParams(window.location.search);
            const att = params.get('att');

            if (att === 'size-segregate') {
                this.poProcess();
            } else {
                this.getListData();
            }

            this.$nextTick(() => {
                $(document).on("click.bs.dropdown", ".column-hide-show", function (e) {
                    e.stopPropagation();
                });
            });
        },

        watch: {
            // "options.request.per_page": function () {
            //     this.getListData();
            // },
            // "options.request.search": function () {
            //     this.getListData();
            // },
            // "options.filter.challan_no": function () {
            //     this.getListData();
            // },
            // "options.filter.po_no": function () {
            //     this.getListData();
            // },
            // "options.filter.unit_name": function () {
            //     this.getListData();
            // },
            // "options.filter.buyer_name": function () {
            //     this.getListData();
            // },
            // "options.filter.shipping_mode_name": function () {
            //     this.getListData();
            // },
            // "options.filter.created_by": function () {
            //     this.getListData();
            // },
            "options.request.per_page": "delayedGetListData",
            "options.request.search": "delayedGetListData",
            "options.filter.challan_no": "delayedGetListData",
            // 'options.filter.order_code': function (newVal) {
            //     // call debounced version
            //     this.debouncedGetListData()
            // },
            "options.filter.po_no": "delayedGetListData",
            "options.filter.unit_name": "delayedGetListData",
            "options.filter.buyer_name": function (newVal) {
                // call debounced version
                this.debouncedGetListData()
            },
            "options.filter.challan_type_name": "delayedGetListData",
            "options.filter.wash_type": "delayedGetListData",
            "options.filter.shipping_mode_name": "delayedGetListData",
            "options.filter.created_by": "delayedGetListData",
            "options.filter.destination": "delayedGetListData",
        },

        created() {
            this.req_type = this.attributes.req_type;
            this.os_units = this.attributes.os_units;
            this.options.filter.req_type = this.req_type;
            this.debouncedGetListData = this.debounce(this.delayedGetListData, 1000)
        },
        computed: {
            totalShippedQty() {
                return Object.values(this.options.responseData).length ? Object.values(this.options.responseData).reduce((sum, item) => 
                    sum + (Number(item.total_shift_qty) || 0), 0
                ) : 0;
            },
            // visibleValues(values) {
            //     let val = [values];
            //     return this.showAllPOs ? val : val.slice(0, 2);
            // },
            // remainingValues(values) {
            //     let val = [values];
            //     return val.slice(2);
            // }
        },
        methods: {
            debounce(fn, delay) {
                let timer
                return function (...args) {
                    const context = this
                    clearTimeout(timer)
                    timer = setTimeout(() => fn.apply(context, args), delay)
                }
            },
            delayedGetListData() {
                clearTimeout(this.delayTimer);
                this.delayTimer = setTimeout(() => {
                    this.getListData();
                }, 500); // 500ms delay
            },
            dateTime(value)
            {
                return moment(value).format('DD-MMM-YY  hh:mm A');
            },
            async dispatchChallan(row,index)
            {
                if(confirm(`Are you sure to dispatch this challan ${row.challan_no}?`))
                {
                    $(".app-loader").show();
                    await axios.get("/production/newchallan/dispatch/"+row.id)
                        .then((response) => {
                            $(".app-loader").hide();
                            $.notify(response.data.message,response.data.status);
                            if(response.data.status === 'success')
                            {
                                this.getListData();
                            }
                        })
                        .catch((error) => {
                            $(".app-loader").hide();
                            $.notify("Something wrong, please try again!", "error");
                            console.log(error);
                        });
                }
            },
            challanTypeChange(){
                this.getListData();
            },
            //Start::DataTable
            // async getListData(url) {
            //     this.options.loader = true;
            //     this.options.responseData = [];
            //     this.options.meta = {};
            //     this.options.links = {};
            //     await axios
            //         .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter, this.options.exports) })
            //         .then((res) => {
            //             this.options.responseData = res.data.data;
            //             this.options.links = res.data.links;
            //             this.options.meta = res.data.meta;
            //             this.options.loader = false;
            //         })
            //         .catch((err) => {
            //             console.log(err);
            //         });
            // },
            async getListData(url) {
                try {
                    this.options.loader = true;
                    this.options.responseData = [];
                    this.options.meta = {};
                    this.options.links = {};

                    const finalUrl = typeof url === 'string' ? url : this.dataUrl;

                    if (!finalUrl || typeof finalUrl !== 'string') {
                        // console.error('Invalid URL passed to getListData:', url);
                        this.options.loader = false;
                        return;
                    }

                    const params = Object.assign({}, this.options.request, this.options.filter, this.options.exports);

                    const res = await axios.get(finalUrl, { params });

                    this.options.responseData = res.data.data;
                    this.options.links = res.data.links;
                    this.options.meta = res.data.meta;
                } catch (err) {
                    console.error('Error fetching list data:', err);
                } finally {
                    this.options.loader = false;
                }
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
            async exportData(type) {
                this.options.exports.excel = type === 'excel';
                this.options.exports.csv = type === 'csv';
                await axios.get("/production/newchallan/challan_list", { params: Object.assign(this.options.request, this.options.filter, this.options.exports) })
                    .then((response) => {
                        if (response.data.download) {
                            window.open(response.data.download, '_blank');
                            this.options.exports.excel = "";
                            this.options.exports.csv = "";
                        }
                    })
                    .catch((error) => {
                        $(".app-loader").hide();
                        $.notify("Something wrong, please try again!", "error");
                        console.log(error);
                    });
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
            filterPoNO(item) {
                return item.po_no?.toLowerCase().includes(this.filterPoNOInput.toLowerCase());
            },
            create() {
                // axios.get("/production/newchallan/list/create").then((response) => {
                //     if (response.data.type === "success") {
                //         this.createData = response.data.value;
                //     } else {
                //         this.createData = [];
                //     }
                // });
                this.createModal = true;
            },
            poProcess() {
                this.poProcessModal = true;
            },
            edit(challan_id) {
                this.editChallanId = challan_id;
                this.editModal = true;
            },
            clone(challan_id) {
                this.cloneChallanId = challan_id;
                this.cloneModal = true;
            },
            deleteChallan(challan_id, index) {
                if (confirm("are you sure?"))
                    axios
                        .delete("/production/newchallan/list/" + challan_id)
                        .then((resp) => {
                            $.notify("SuccessFully Challan delete", "success");
                            // this.tableData.splice(index, 1);
                            this.getListData();
                        })
                        .catch((error) => {
                            console.log(error);
                        });
            },
            viewChallanModal(challan_id) {
                this.viewChallanId = challan_id;

                this.viewModal = true;
            },
            toggleRow(row) {
                this.poNumbersModal = true;
                this.poNumbers = row.po_numbers;
                this.poInfo = row;
                console.log(this.poInfo);
                // this.$set(this.expandedRows, index, !this.expandedRows[index]);
            },
            getVisibleValues(row, index) {
                // if (this.expandedRows[index]) {
                //     return row.po_numbers;
                // }
                // return row.po_numbers.slice(0, 2);
                const poNumbers = Array.isArray(row.po_numbers) ? row.po_numbers : [];

                if (this.expandedRows[index]) {
                    return poNumbers;
                }
                return poNumbers.slice(0, 2);
            },
            poModalClose(){
                this.poNumbersModal = false;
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
    .c-table {
    }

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
    span.pull-right.cursor-pointer {
        position: absolute;
        right: 0;
    }
    th.text-center.table-title {
        vertical-align: middle;
    }
    table th input {
        width: 100%;
    }
    div#challan_type_name div#vs1__combobox {
        padding: 0px !important;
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

.fa.fa-search.form-control-feedback::before {
    margin-top: -5px;
}
</style>

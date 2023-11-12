<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select v-model="options.filter.b_name" :options="Object.values(data.buyer)" label="b_shortname" :reduce="buyer => buyer.b_shortname" id="buyer_id" placeholder="Select Buyer..."> </v-select>
                                <label for="buyer_id">Buyer</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                             <div class="form-group has-required has-float-label">
                             <input type="date" v-model="options.filter.excel_from_date"  class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d" autocomplete="off" />
                             <label for="from_date">From Date</label>
                              </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group has-required has-float-label">
                        <input type="date" v-model="options.filter.excel_to_date" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d" autocomplete="off" />
                        <label for="to_date">To Date</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <a :href="urldata" target="_blank" class="btn btn-sm btn-info hidden-print" id="excel" data-toggle="tooltip" data-placement="top" title="" data-original-title="Excel Download" v-if="enableReport">
                        <i class="fa fa-file-excel-o"></i>
                        </a>
                        </div>

                        <div class="col-md-4 text-right">
                            
                            <button class="btn btn-primary btn-sm" @click="addVesselBooking"><i class="las la-plus-circle"></i> Add New</button>
                        </div>

                        <div class="col-sm-12 col-md-10">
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
                                    <div class="row">
                                    <div class="col-6"><button class="btn btn-sm btn-default " type="button" @click="clearColumnHide">Uncheck All</button></div>
                                    <div class="col-6"><button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">Clear</button></div>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm ml-2"> <i class="la la-refresh"></i> Refresh </a>
                        </div>

                        <div class="col-sm-12 col-md-2">
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                              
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
                                                <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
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
                                                    <template v-else-if="column.type === 'component'">
                                                        <component :is="column.componentName" :value="row[column.key]" />
                                                    </template>

                                                    <template v-else-if="column.type === 'action'">
                                                        <div class="btn-group">
                                                            <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                <i class="las la-cog icon-action action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-button-menu">
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="editVesselBooking(row,options.responseData.indexOf(row))">
                                                                    <i class="ace-icon fa fa-pencil bigger-120"></i>
                                                                    <span class="text-black">Edit</span>
                                                                </a>
                                                                <a  v-if="row.deleteButton == true" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="deleteConfirm(row,options.responseData.indexOf(row))">
                                                                    <i class="fa fa-trash text-danger"></i>
                                                                    <span class="text-black">Delete</span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <!-- </center> -->
                                                    </template>

                                                    <template v-else-if="column.type === 'button'">
                                                        <template v-if="row.line_status==1">
                                                        {{row.key_value}}
                                                        </template>
                                                        <template v-else>
                                                        {{row.booking_no}}
                                                        </template>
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
      <!--Start Add modal -->
    <div id="right_modal_item" v-if="vesselBookingModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
        <div class="modal-dialog modal-lg right-modal-width" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <a class="view prev_btn-job" @click="closeModel" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                        <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                    <button type="button" class="close" @click="closeModel" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding-top: 0;">
                    <div class="modal-body" style="padding: 20px 0 0 0;">
                        <div class="container-fluid pt-3">
                            <div class="row">
                                <div class="col">
                                    <form enctype="multipart/form-data">
                                        <div class="row ml-3">
                                            <div class="col-2">
                                                <div class="form-group has-float-label">
                                                    <v-select
                                                        id="unit"
                                                        class="select-data"
                                                        v-model="inputField.unit"
                                                        :options="Object.values(resultData.unit)"
                                                        label="hr_unit_short_name"
                                                        :reduce="
                                                            (hr_unit_short_name) =>
                                                                hr_unit_short_name.hr_unit_id
                                                        "
                                                        placeholder="Select Unit..."
                                                    ></v-select>
                                                    <label for="unit">Unit</label>
                                                </div>
                                            </div>
                                            <div class="col-2">
                                                <div class="form-group has-required has-float-label">
                                                    <v-select
                                                        id="buyer"
                                                        class="select-data"
                                                        v-model="inputField.buyer"
                                                        :options="Object.values(resultData.buyer)"
                                                        label="b_name"
                                                        :reduce="(b_name) => b_name.b_id"
                                                        @input="poFiltter"
                                                        placeholder="Select Buyer..."
                                                    ></v-select>
                                                    <label for="buyer">Buyer</label>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="form-group has-float-label">
                                                    <v-select v-model="inputField.po_no" multiple :options="resultData.po_list" label="po_no" :reduce="(po) => po.po_id" placeholder="Choose PO..."></v-select>
                                                    <label for="po_no">PO No.</label>
                                                </div>
                                            </div>
                                            <div class="col-2 text-center">
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="form-week" class="date_type custom-control-input" v-model="inputField.date_type" value="1" checked />
                                                    <label class="custom-control-label cursor-pointer" for="form-week">
                                                        Week
                                                    </label>
                                                </div>

                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="form-range" class="date_type custom-control-input" v-model="inputField.date_type" value="2" />
                                                    <label class="custom-control-label cursor-pointer" for="form-range">
                                                        Range
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-3">
                                                <div class="form-group has-float-label" v-if="inputField.date_type === '1' ">
                                                    <input type="week" id="week" v-model="inputField.week_no" placeholder="Enter week" required="required" autocomplete="off" class="form-control" />
                                                    <label for="week">Week</label>
                                                </div>
                                                <div id="range-form" v-if="inputField.date_type === '2'">
                                                    <div class="form-group has-float-label" style="margin-bottom: 5px !important;">
                                                        <input type="date" v-model="inputField.from_date" @change="setFromDate" class="report_date datepicker form-control" id="from_date" placeholder="Y-m-d" autocomplete="off" />
                                                        <label for="from_date">From Date</label>
                                                    </div>
                                                    
                                                    <div class="form-group has-float-label">
                                                        <input type="date" v-model="inputField.to_date" @change="setToDate" class="report_date datepicker form-control" id="to_date" placeholder="Y-m-d" autocomplete="off" />
                                                        <label for="to_date">To Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mr-3">
                                                <div class="col-12">
                                                    <div class="form-group text-center pull-right">
                                                        <button type="button" class="btn btn-success btn-sm" @click="generate"><i class="fa fa-search"></i> Generate</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="panel panel-info">
                                                <div class="panel-heading"></div>
                                                <div class="panel-body">
                                                    <div class="row">
                                                        <div class="col-9 border-right border-info" style="height: 400px;">
                                                            <div class="d-flex justify-content-between" style="align-items: center; padding-bottom: 5px;">
                                                                <div></div>
                                                                <div>
                                                                    <input v-model="searchValue" type="text" name="filter" id="filter_no" class="form-control" autocomplete="off" placeholder="Search" />
                                                                </div>
                                                            </div>
                                                            <div class="table-responsive" style="height: 400px;">
                                                                <table class="table table-sm table-bordered table-hover text-center">
                                                                    <thead>
                                                                        <tr class="sticky-top">
                                                                            <th scope="col" style="background-color: #e5faff;">Style</th>
                                                                            <th scope="col" style="background-color: #e5faff;">Order</th>
                                                                            <th scope="col" style="background-color: #e5faff;">Country</th>
                                                                            <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                            <th scope="col" style="background-color: #e5faff;">Date</th>
                                                                            <th scope="col" style="background-color: #e5faff;" v-if="inputField.buyer==49">Store Location</th>
                                                                            <th scope="col" style="background-color: #e5faff;">PO NO</th>
                                                                            <th scope="col" style="background-color: #e5faff;">PO Qty</th>
                                                                            <th scope="col" style="width: 5% !important; background-color: #e5faff;">
                                                                                <input v-if="po_data.length != 0" type="checkbox" v-model="po_all_check" @change="checkAll()" :id="'checkAll'" />
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-if="po_data.length != 0" v-for="( po, index ) in filteredPoData" :key="index">
                                                                            <td>{{ po.stl_no}}</td>
                                                                            <td>{{ po.order_code}}</td>
                                                                            <td>{{ po.po_delivery_country !=null?data.getCountry[po.po_delivery_country]:'' }}</td>
                                                                            <td>{{ po.clr_id !=null?data.getColor[po.clr_id]:'' }}</td>
                                                                            <td>{{ po.po_ex_fty}}</td>
                                                                            <td v-if="inputField.buyer==49">{{ po.country_address?po.country_address.split(",")[1]:''}}</td>
                                                                            <td>{{ po.po_no }}</td>
                                                                            <td>{{ po.po_qty }}</td>
                                                                            <td>
                                                                                <input type="checkbox" v-model="select_po_data" :id="'po-'+index" :value="po" @change="selectedPo()" />
                                                                            </td>
                                                                        </tr>
                                                                        <tr v-if="po_data.length == 0">
                                                                            <td colspan="9" v-if="inputField.buyer==49">No Record Found</td>
                                                                            <td colspan="9" v-else>No Record Found</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="col-3 text-center">
                                                            <form enctype="multipart/form-data">
                                                                <div class="row">
                                                                    <div class="col-12 pb-0">
                                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                            <input type="date" class="form-control" id="good_handover_date" v-model="fields.good_handover_date" placeholder="Good Handover Date" autocomplete="off" />
                                                                            <label for="good_handover_date">Good Handover Date</label>
                                                                            <small v-if="errors.good_handover_date" class="text-danger">{{ errors.good_handover_date[0] }}</small>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12 pb-0">
                                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                            <input type="text" class="form-control" id="shipping_name" v-model="fields.shipping_name" placeholder="Shipping Name" autocomplete="off" />
                                                                            <label for="shipping_name">Shipping Name</label>
                                                                            <small v-if="errors.shipping_name" class="text-danger">{{ errors.shipping_name[0] }}</small>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-12 pb-0">
                                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                            <input type="text" class="form-control" id="shipping_line" v-model="fields.shipping_line" placeholder="Shipping Line" autocomplete="off" />
                                                                            <label for="shipping_line">Shipping Line</label>
                                                                            <small v-if="errors.shipping_line" class="text-danger">{{ errors.shipping_line[0] }}</small>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                            <input type="number" class="form-control" id="booking_qty" v-model="fields.booking_qty" placeholder="Booking Qty" autocomplete="off" readonly />
                                                                            <label for="booking_qty">Booking Qty</label>
                                                                            <small v-if="errors.booking_qty" class="text-danger">{{ errors.booking_qty[0] }}</small>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-6">
                                                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                                            <input type="numer" class="form-control" id="total_po" v-model="fields.total_po" placeholder="Total PO Qty" autocomplete="off" readonly />
                                                                            <label for="total_po">Total PO</label>
                                                                            <small v-if="errors.total_po" class="text-danger">{{ errors.total_po[0] }}</small>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mr-3">
                                                                        <div class="col-12">
                                                                            <div class="form-group text-center pull-right">
                                                                                <button type="button" class="btn btn-success btn-sm" @click="save"><i class="fa fa-floppy-o"></i> Save</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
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
    <!--End Add modal -->

     
     <!-- Start :: Edit modal -->
    <div id="splTrack-modal" v-if="dialogEdit" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
        <div role="document" class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-primary">Edit</h4>
                </div>
                <form id="sampleModal">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                        <div class="col">
                                            <div class="row" id="address">
                                                <div class="col-sm-6 col-md-6">
                                                            <div class="form-group has-float-label" style="margin-bottom: 0px">
                                                            <v-select v-model="poDetails.line_status" :options="line_status" label="value" :reduce="types=>types.key" id="line_status">
                                                            </v-select>
                                                            <label for="line_status">Line Status</label>
                                                            </div>
                                                </div>
                                                <div class="col-sm-6 col-md-6">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px">
                                                        <input type="date" v-model="poDetails.good_handover_date" class="form-control" />
                                                    <label for="line_status">Good Handover Date</label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="row">
                                                        <div class="col">
                                                            <table class="table table-bordered table-sm text-center">
                                                                <thead>
                                                                    <tr>
                                                                        <th scope="col" style="background-color: #e5faff;">Country</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Color</th>
                                                                        <th scope="col" style="background-color: #e5faff;">PO NO</th>
                                                                        <th scope="col" style="background-color: #e5faff;">PO Qty</th>
                                                                        <th v-if="poDetails.line_status==1" scope="col" style="background-color: #e5faff;">Line No</th>
                                                                        <th scope="col" style="background-color: #e5faff;">Booking No</th>
                                                                        <th v-if="poDetails.line_status==1" scope="col" style="background-color: #e5faff;">
                                                                            <button  type="button" class="btn btn-xs btn-success text-white" @click="addLineBooking"> <i class="ace-icon fa fa-plus"></i></button>
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-if="poDetails.line_status==1" v-for="(lineBooking,i) in poDetails.line_booking_no" >
                                                                        <td>{{poDetails.po_delivery_country !=null?data.getCountry[poDetails.po_delivery_country]:''}}</td>
                                                                        <td>{{poDetails.clr_id !=null?data.getColor[poDetails.clr_id]:''}}</td>
                                                                        <td>{{poDetails.po_no}}</td>
                                                                        <td>{{poDetails.po_qty}}</td>
                                                                        <td v-if="poDetails.line_status==1">
                                                                            <input type="text" v-model="lineBooking.key" class="form-control" />
                                                                        </td>
                                                                        <td v-if="poDetails.line_status==1">
                                                                            <input type="text" v-model="lineBooking.value" class="form-control" />
                                                                        </td>
                                                                        <td v-if="poDetails.line_status==0">
                                                                            <input type="text" v-model="poDetails.booking_no" class="form-control" />
                                                                        </td>
                                                                        <td v-if="i!=0 && poDetails.line_status==1">
                                                                            <button type="button" class="btn btn-xs btn-danger text-white" @click="removeLineBooking(i)" ><i class="ace-icon fa fa-trash"></i></button>
                                                                        </td>
                                                                    </tr>

                                                                    <tr v-if="poDetails.line_status==0">
                                                                        <td>{{poDetails.po_delivery_country !=null?data.getCountry[poDetails.po_delivery_country]:''}}</td>
                                                                        <td>{{poDetails.clr_id !=null?data.getColor[poDetails.clr_id]:''}}</td>
                                                                        <td>{{poDetails.po_no}}</td>
                                                                        <td>{{poDetails.po_qty}}</td>
                                                                        <td>
                                                                            <input type="text" v-model="poDetails.booking_no" class="form-control" />
                                                                        </td>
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
                    <div class="modal-footer text-right">
                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-success btn-sm" @click="update()">Update</a>

                        <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="closeModel()">Close</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End :: Edit modal -->

             
            <!-- </div> -->
        </div>
    </div>
    <!-- /.page-content -->

</template>
<script>
export default {
    name: "poWiseVesselBooking",
    data() {
        return {
            url: window.location.origin,
            resultData: null,
            enableReport: false,
            increment: 1,
            searchValue: "",
            vesselBookingModal: false,
            dialogDelete: false,
            dialog: false,
            dialogEdit: false,
            dialogView: false,
            modalType: "Add",
            modalTitle: "",
            po_data: [],
            select_po_data: [],
            line_status:0,
            fields: {
                good_handover_date: "",
                shipping_name: "",
                shipping_line: "",
                booking_qty: "",
                total_po: "",
            },
            fieldsEdit: {
                good_handover_date: "",
                shipping_name: "",
                shipping_line: "",
                booking_qty: "",
                total_po: "",
            },
            info: {
                po_id: "",
                po_no: "",
                order_code: "",
                po_delivery_date: "",
                po_qty: "",
                qty: "",
            },
            inputField: {
                unit: null,
                buyer: null,
                date_type: "1",
                week_no: "",
                from_date: "",
                to_date: "",
                po_no: [],
            },
            po_all_check: false,

            inputFieldExcel: {
                excel_from_date: "",
                excel_to_date: "",
            },

            viewField: {
                total_po: "",
                booking_qty: "",
                details: [],
            },
            editField: {
                details: [],
            },
            poDetails: {
                po_delivery_country: "",
                clr_id: "",
                po_no: "",
                po_qty: "",
                line_no:"",
                line_status:0,
                booking_no: "",
                good_handover_date: "",
                line_booking_no:[{
                    key:'',
                    value:''
                }]
            },
            line_status:[{'key':0,'value':'Without Line'},{'key':1,'value':'With Line'}],
            search: "",
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/export/vessel_booking_list",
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
                        title: "Unit",
                        type: "text",
                        key: "unit",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "buyer",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Country",
                        type: "text",
                        key: "country",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "PO No",
                        type: "text",
                        key: "po_no",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "PO Ex-factory Date",
                        type: "text",
                        key: "po_ex_fty",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Good Handover Date",
                        type: "text",
                        key: "good_handover_date",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Ship Mode",
                        type: "text",
                        key: "ship_mode",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Shipping Name",
                        type: "text",
                        key: "shipping_name",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Shipping Line",
                        type: "text",
                        key: "shipping_line",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "PO Qty",
                        type: "text",
                        key: "po_qty",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Booking No",
                        type: "button",
                        key: "booking_no",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Booking Date",
                        type: "text",
                        key: "booking_date",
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
                    per_page: 100,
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
                    b_name: "",
                    excel_from_date: "",
                    excel_to_date: ""
                },
            },
            tableData: [],
            filteredData:[],
            errors: {},
        };
    },
    props: ["data"],
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            this.getListData();
        },
        "options.filter.b_name": function () {
            this.getListData();
        },
        "options.filter.excel_from_date": function () {
            this.options.filter.excel_to_date = null;
        },
        "options.filter.excel_to_date": function () {
            if (this.options.filter.excel_from_date === "" || this.options.filter.excel_from_date === null) {
                $.notify("Date is required", "error");
                this.options.filter.excel_to_date = null;
            }
            if (this.options.filter.excel_from_date && this.options.filter.excel_to_date) {
                if (Date.parse(this.options.filter.excel_from_date) > Date.parse(this.options.filter.excel_to_date)) {
                    $.notify("To date must be greater than or equal from date", "error");
                    this.options.filter.excel_to_date = null;
                } else {
                    var query = $.param(this.options.filter);
                    this.enableReport = true;
                    this.urldata = this.url + "/commercial/export/excel?" + query;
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
        this.resultData = this.data;
        this.tableData = this.data.vesselBooking;
        this.filteredData = this.tableData;
        let currentDate = new Date();
        let startDate = new Date(currentDate.getFullYear(), 0, 1);
        let days = Math.floor((currentDate - startDate) / (24 * 60 * 60 * 1000));
        let weekNumber = Math.ceil(days / 7);
    },
    computed: {
        filteredPoData: function () {
            let filteredPo = this.po_data;
            if (this.searchValue && this.searchValue.lenght != 0) {
                filteredPo = filteredPo.filter((value) => {
                    return (
                        value.stl_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        value.order_code?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        value.po_no?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        this.data.getCountry[value.po_delivery_country]?.toLowerCase().includes(this.searchValue.toLowerCase().trim()) ||
                        this.data.getColor[value.clr_id]?.toLowerCase().includes(this.searchValue.toLowerCase().trim())
                    );
                });
            }
            return filteredPo;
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
                    this.options.links = res.data.links;[]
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
        
        closeModel() {
            this.fields = {
                good_handover_date: new Date().toJSON().slice(0, 10).replace(/-/g, "-"),
                shipping_name: "",
                shipping_line: "",
                booking_qty: 0,
                total_po: 0,
            };
            (this.info = {
                po_id: "",
                po_no: "",
                order_code: "",
                po_delivery_date: "",
                po_qty: "",
                qty: "",
            }),
                (this.inputField = {
                    unit: null,
                    buyer: null,
                    date_type: "1",
                    week_no: "",
                    from_date: "",
                    to_date: "",
                    po_no: [],
                }),
                (this.poDetails= {
                po_delivery_country: "",
                clr_id: "",
                po_no: "",
                po_qty: "",
                line_no:"",
                line_status:0,
                booking_no: "",
                good_handover_date: "",
                line_booking_no:[{
                    key:'',
                    value:''
                }]
            }),
                (this.po_data = []);
            this.select_po_data = [];

            this.vesselBookingModal = false;
            this.dialogEdit= false;
        },
        editVesselBooking(data, k) {
                this.poDetails.po_delivery_country = data.po_delivery_country;
                this.poDetails.clr_id = data.clr_id;
                this.poDetails.po_no = data.po_no;
                this.poDetails.po_qty = data.po_qty;
                this.poDetails.booking_no = data.booking_no;
                this.poDetails.line_status = parseInt(data.line_status);

                if(data.line_booking_no != null)
                {
                    this.poDetails.line_booking_no = data.line_booking_no;
                }
               
            
            this.poDetails.good_handover_date = data.good_handover_date;
            this.fields.id = data.id;
            this.fields.index = k;
            this.dialogEdit = true;
        },
        addVesselBooking() {
            this.fields = {
                good_handover_date: new Date().toJSON().slice(0, 10).replace(/-/g, "-"),
                shipping_name: "",
                shipping_line: "",
                booking_qty: 0,
                total_po: 0,
            };
            this.vesselBookingModal = true;
            this.modalType = "Add";
            this.modalTitle = `Vessel Booking`;
        },
        viewVesselBooking(data, k) {
            this.viewField.total_po = data.total_po;
            this.viewField.booking_qty = data.booking_qty;
            this.viewField.details = data.vessel_booking_details;
            this.dialogView = true;
        },
        deleteVesselBooking(data, k) {
            this.dialogDelete = true;
            this.fields.id = data.vb_id;
            this.fields.booking_no = data.booking_no;
            this.fields.index = k;
        },
        deleteConfirm(data, k) {
            if (confirm("Are you sure?")) {
            this.fields.id = data.vb_id;
            this.fields.booking_no = data.booking_no;
            this.fields.index = k;

            try {
            axios.delete("/commercial/export/vessel_booking/" + this.fields.id).then((response) => {
                if (response.data.type === "success") {
                    this.getListData();
                }
                $.notify(response.data.message, response.data.type);
            });
            } catch (e) {
                console.log(e);
            }
    
        }
       
        },

        setFromDate() {
            if (this.inputField.from_date) {
                this.inputField.to_date = this.inputField.from_date;
            }
        },
        setToDate() {
            if (this.inputField.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.inputField.from_date && this.inputField.to_date) {
                if (Date.parse(this.inputField.to_date) < Date.parse(this.inputField.from_date)) {
                    $.notify("To date must be greater than or equal from date", "error");
                }
            }
        },
        generate() {
            if (!this.inputField.buyer) {
                $.notify("Buyer is required", "error");
            } else {
                axios
                    .get("/commercial/export/get_po_data", {
                        params: {
                            unit: this.inputField.unit,
                            buyer: this.inputField.buyer,
                            date_type: this.inputField.date_type,
                            week: this.inputField.week_no,
                            from_date: this.inputField.from_date,
                            to_date: this.inputField.to_date,
                            po_no: this.inputField.po_no,
                        },
                    })
                    .then((response) => {
                        if (response.data.type === "success") {
                            this.fields = {
                                good_handover_date: new Date().toJSON().slice(0, 10).replace(/-/g, "-"),
                                shipping_name: "",
                                shipping_line: "",
                                booking_qty: 0,
                                total_po: 0,
                            };
                            this.po_all_check = false;
                            this.po_data = [];
                            this.po_data = response.data.value;
                            if (response.data.value.length == 0) {
                                $.notify("No Record Find", "error");
                            }
                        } else {
                            this.po_data = [];
                            this.closeModel();
                        }
                    });
            }
        },
        checkAll() {
            if (this.po_all_check) {
                this.select_po_data = [];
                Object.values(this.po_data).forEach((item) => {
                    item.checked = "1";
                    this.select_po_data.push(item);
                });
            } else {
                Object.values(this.po_data).forEach((item) => {
                    item.checked = "0";
                });
                this.select_po_data = [];
            }
            this.selectedPOSum();
        },
        selectedPo() {
            if (Object.values(this.po_data).length == Object.values(this.select_po_data).length) {
                this.po_all_check = true;
            } else {
                this.po_all_check = false;
            }
            this.selectedPOSum();
        },
        selectedPOSum() {
            this.fields.booking_qty = 0;
            this.fields.total_po = 0;
            Object.values(this.select_po_data).forEach((item) => {
                this.fields.booking_qty = parseInt(parseInt(this.fields.booking_qty) + parseInt(item.po_qty));
                this.fields.total_po = parseInt(parseInt(this.fields.total_po) + parseInt(1));
            });
        },
        save() {
            if (!this.fields.good_handover_date) {
                $.notify("Good handover Date is required", "error");
            } else if (!this.fields.shipping_name) {
                $.notify("Shipping Name is required", "error");
            } else if (!this.fields.shipping_line) {
                $.notify("Shipping line is required", "error");
            } else if (this.fields.booking_qty == 0) {
                $.notify("Booking qty is required", "error");
            } else if (this.fields.total_po == 0) {
                $.notify("Total PO is required", "error");
            } else {
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };
                let formData = new FormData();
                formData.append("booking", JSON.stringify(this.fields));
                formData.append("po", JSON.stringify(this.select_po_data));
                formData.append("inputField", JSON.stringify(this.inputField));
                this.errors = {};
                axios.post("/commercial/export/vessel_booking", formData, config).then((response) => {
                    console.log(this.filteredData);
                    if (response.data.status === true) {
                        window.location.reload();
                    }
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            }
        },
        update() {
            try {
                axios.patch("/commercial/export/po_wise_booking/" + this.fields.id, this.poDetails).then((response) => {
                    var k = this.fields.index;
                    if (response.data.status === true) {
                        this.getListData();
                        this.dialogEdit = false;
                    }
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            } catch (e) {
                console.log(e);
            }
        },
        addLineBooking() {
            this.poDetails.line_booking_no.push({key:'',value:''});
        },
        removeLineBooking(index) {
            console.log(index);
            if (this.poDetails.line_booking_no.length !== 1) {
                this.poDetails.line_booking_no.splice(index, 1);
            }
        },
        poFiltter(){
            axios.get("/commercial/export/po_data_filter", {
                        params: {
                            buyer: this.inputField.buyer,
                        },
                    })
                    .then((response) => {
                        this.resultData.po_list =  Object.values(response.data);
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
/* .modal-footer {
position: fixed;
bottom: 0;
right: 0;
width: 100%;
background-color: inherit;
z-index: 1055;
background: #fff;
z-index: 99999;
} */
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
</style>

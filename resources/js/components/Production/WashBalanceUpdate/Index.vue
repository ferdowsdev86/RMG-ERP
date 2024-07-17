<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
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
                                class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                        </div>

                        <div class="col-sm-12 col-md-6"
                            style="display: flex;justify-content: end;align-items: baseline;">
                            <div class="form-group mr-3">

                                <button class="btn btn-primary btn-sm" @click="addNew">
                                    <i class="las la-plus-circle"></i> Add New
                                </button>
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
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" :key="index">
                                                    <template v-if="column.orderable && index == 1">
                                                        <input type="text" name="filter" id="code" v-model="options.filter.code" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                    </template>
                                                    <template v-else-if="column.orderable && index == 2">
                                                        <v-select
                                                            :options="attributes.units.filter(unit => [8,17].includes(parseInt(unit.hr_unit_id)))"
                                                            label="hr_unit_short_name"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom"
                                                                        :reduce="(unit) => unit.hr_unit_id"

                                                            v-model="options.filter.wash_unit_id"
                                                        ></v-select>
                                                    </template>
                                                    <template v-else-if="column.orderable && index == 3">
                                                        <v-select
                                                            :options="attributes.units.filter(unit => [1,2,3].includes(parseInt(unit.hr_unit_id)))"
                                                            label="hr_unit_short_name"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom"
                                                                        :reduce="(unit) => unit.hr_unit_id"

                                                            v-model="options.filter.factory_unit_id"
                                                        ></v-select>
                                                    </template>

                                                    <template v-else-if="column.orderable && index == 4">
                                                        <div class="btn-group column-hide-show" role="group">
                                                            <a id="per-page-dropdown" type="button" class="dropdown-toggle bg-white text-custom" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                    <template v-else>
                                                        {{ column.title }}
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <tr v-else v-for="(row, row_index) in options.responseData"
                                                :key="row_index" >
                                                <td :style="`text-align:${column.textAlign}`"
                                                    v-for="(column, column_index) in options.columns"
                                                    :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(row_index) + parseInt(1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'wash_unit_id'">
                                                            {{ row.wash_unit_id ? attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(row.wash_unit_id)).hr_unit_short_name : null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'factory_unit_id'">
                                                            {{ row.factory_unit_id ? attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(row.factory_unit_id)).hr_unit_short_name : null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'date'">
                                                            {{ dateFormat(row.date) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'created_by'">
                                                            {{ row.creator.name }}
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
                                                            <a type="button" data-toggle="dropdown" aria-haspopup="true"
                                                                aria-expanded="true" title="Action"
                                                                @click.prevent="closeAction">
                                                                <i class="las la-cog icon-action action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-button-menu">
                                                                <a v-if="parseInt(row.status) !== 1" type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="editItem(row,options.responseData.indexOf(row))"><i
                                                                        class="ace-icon fa fa-edit text-primary bigger-120"></i>
                                                                    <span class="text-black">Edit</span>
                                                                </a>
                                                                <a  type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewItem(row)"><i
                                                                        class="ace-icon fa fa-eye text-warning bigger-120"></i>
                                                                    <span class="text-black">View</span>
                                                                </a>
                                                                <a type="button" v-if="parseInt(row.received_status) !== 2 && parseInt(row.status) !== 1"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="receiveItem(row,options.responseData.indexOf(row))"><i
                                                                        class="ace-icon fa fa-cube text-success bigger-120"></i>
                                                                    <span class="text-black">Receive</span>
                                                                </a>
                                                                <a type="button" v-if="parseInt(row.status) === 1 && parseInt(row.bill_status) === 0"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="submitBill(row,options.responseData.indexOf(row))"><i
                                                                        class="ace-icon fa fa-file-o text-primary bigger-120"></i>
                                                                    <span class="text-black">Submit Bill</span>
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
                                            <a class="page-link" @click.prevent="getListData(options.links.first)"> <i
                                                    class="las la-angle-double-left"></i> First </a>
                                        </li>
                                        <li class="page-item"
                                            :class="options.meta.current_page === 1 ? 'disabled' : ''">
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
                                            <a class="page-link" @click.prevent="getListData(options.links.last)"> Last
                                                <i class="las la-angle-double-right"></i> </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>

                    </template>
                </div>
            </div>
        </div>

        <!-- Start ::  Wash Balance Form Modal -->
        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header text-left">
                        <div class="col-md-5 d-flex p-0">
                            <a class="view prev_btn-job" @click="dialog = false" title="Hide Modal">
                                <i class="las la-chevron-right"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                                {{ modalTitle }}</h5>
                        </div>
                        <div class="col-md-7 text-right p-0">
                            <button type="button" class="btn btn-sm btn-primary" @click="fields.id ? update() : save()"
                                :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else
                                    class="fa fa-save"></i>
                                {{fields.id ? 'Update' : 'Save'}}</button>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid pt-3" style="padding-bottom: 100px;">
                            <div class="row" style="display: grid;"
                                :style="fields.id ? 'grid-template-columns: repeat(7, 1fr);' : 'grid-template-columns: repeat(6, 1fr);'">
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.wash_unit_id"
                                            :options="Object.values(attributes.units).filter(unit => [8,17].includes(parseInt(unit.hr_unit_id)))"
                                            label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id"
                                            id="wash_unit_id" placeholder="Select Please">
                                        </v-select>
                                        <label for="wash_unit_id">Wash Unit</label>
                                        <small v-if="errors.wash_unit_id"
                                            class="text-danger">{{ errors.wash_unit_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.factory_unit_id"
                                            :options="Object.values(attributes.units).filter(unit => [1,2,3].includes(parseInt(unit.hr_unit_id)))"
                                            label="hr_unit_short_name" :reduce="(unit) => unit.hr_unit_id"
                                            id="factory_unit_id" placeholder="Select Please">
                                        </v-select>
                                        <label for="factory_unit_id">Factory</label>
                                        <small v-if="errors.wash_unit_id"
                                            class="text-danger">{{ errors.wash_unit_id[0] }}</small>
                                    </div>
                                </div>

                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.date" class="form-control" id="date">
                                        <label for="date">Date</label>
                                        <small v-if="errors.date" class="text-danger">{{ errors.date[0] }}</small>
                                    </div>
                                </div>

                            </div>
                            <div class="row">

                                <div class="col-md-12 table-responsive p-0"
                                    style="max-height: calc(100vh - 180px);overflow: scroll;">
                                    <table class="table table-sm table-bordered" style="margin: 0;">
                                        <thead>
                                            <tr class="sticky-head">
                                                <th class="text-center" style="font-size:10px;">SL</th>
                                                <th class="text-center" style="font-size:10px;">Unit</th>
                                                <th class="text-center" style="font-size:10px;">Buyer</th>
                                                <th class="text-center" style="font-size:10px;">Style</th>
                                                <th class="text-center" style="font-size:10px;">PO No.</th>
                                                <th class="text-center" style="font-size:10px;">Country</th>
                                                <th class="text-center" style="font-size:10px;">Color</th>
                                                <th class="text-center" style="font-size:10px;">Shipment Date</th>
                                                <th class="text-center" style="font-size:10px;">Order Qty</th>
                                                <th class="text-center" style="font-size:10px;">Current Rcvd Qty</th>
                                                <th class="text-center" style="font-size:10px;width:100px;">Adjusted
                                                    Rcvd Qty</th>
                                                <th class="text-center" style="font-size:10px;">Total Rcvd Qty</th>
                                                <th class="text-center" style="font-size:10px;">Current Del. Qty</th>
                                                <th class="text-center" style="font-size:10px;width:100px;">Adjusted
                                                    Del. Qty</th>
                                                <th class="text-center" style="font-size:10px;">Total Del. Qty</th>
                                                <th class="text-center" style="font-size:10px;"><button
                                                        class="btn btn-danger btn-sm" @click="removeAll()"
                                                        title="Remove All"><i class="fa fa-trash"></i></button></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="tableLoader">
                                                <tr><td class="text-center" :colspan="16"><i class="fa fa-spinner fa-spin text-primary fa-3x"></i></td></tr>
                                            </template>
                                            <template v-else>
                                                <template v-if="fields.po_list.length > 0">
                                                    <tr v-for="(data,i) in fields.po_list" :key="i">
                                                        <td class="text-center" style="font-size:10px;">{{ i+1 }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.unit }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.buyer }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.stl_no }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.po_no }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.cnt_name }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.clr_name }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;white-space: nowrap;">
                                                            {{ dateFormat(data.po_ex_fty) }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.po_qty }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">
                                                            {{ data.current_rcvd_qty }}</td>
                                                        <td class="text-center" style="font-size:10px;">
                                                            <input type="text" class="form-control" v-model="data.rcvd_qty"
                                                                :id="`rcvd_qty_${i}`"
                                                                style="width:100px;text-align: center;">
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">
                                                            {{ parseInt(data.current_rcvd_qty||0) + parseInt(data.rcvd_qty||0) }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">
                                                            {{ data.current_send_qty }}</td>
                                                        <td class="text-center" style="font-size:10px;">
                                                            <input type="text" class="form-control" v-model="data.send_qty"
                                                                :id="`send_qty_${i}`"
                                                                style="width:100px;text-align: center;">
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">
                                                            {{ parseInt(data.current_send_qty||0) + parseInt(data.send_qty||0) }}
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;"><button
                                                                class="btn btn-danger btn-sm"
                                                                @click="removeOrder(data,i)"><i
                                                                    class="fa fa-trash"></i></button></td>
                                                    </tr>
                                                </template>
                                                <tr class="sticky-footer">
                                                    <td class="text-center" style="font-size:10px;"><button type="button"
                                                            class="btn btn-warning btn-sm" @click="poModalShow"><i
                                                                class="fa fa-th-list"></i></button></td>
                                                    <td colspan="8" class="text-right"><b>Total</b></td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(fields.po_list.reduce((total,{current_rcvd_qty}) => parseInt(total) + parseInt(current_rcvd_qty||0),0)) }}</b>
                                                    </td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(fields.po_list.reduce((total,{rcvd_qty}) => parseInt(total) + parseInt(rcvd_qty||0),0)) }}</b>
                                                    </td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(parseInt(fields.po_list.reduce((total,{current_rcvd_qty}) => parseInt(total) + parseInt(current_rcvd_qty||0),0))+parseInt(fields.po_list.reduce((total,{rcvd_qty}) => parseInt(total) + parseInt(rcvd_qty||0),0))) }}</b>
                                                    </td>

                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(fields.po_list.reduce((total,{current_send_qty}) => parseInt(total) + parseInt(current_send_qty||0),0)) }}</b>
                                                    </td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(fields.po_list.reduce((total,{send_qty}) => parseInt(total) + parseInt(send_qty||0),0)) }}</b>
                                                    </td>
                                                    <td class="text-center" style="font-size:10px;">
                                                        <b>{{ numberFormat(parseInt(fields.po_list.reduce((total,{current_send_qty}) => parseInt(total) + parseInt(current_send_qty||0),0))+parseInt(fields.po_list.reduce((total,{send_qty}) => parseInt(total) + parseInt(send_qty||0),0))) }}</b>
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
         <!-- End ::  Wash Balance Form Modal -->

         <!-- Start :: Order Selection Modal -->
         <div id="splTrack-modal" v-if="poModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl">
                <div class="modal-content" style="width:1250px !important;">
                    <div class="modal-header p-2">
                        <h4 class="modal-title text-primary">PO List</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-2 my-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="search.stl_no" class="form-control" id="stl_no">
                                                <label for="expiry_date">Style No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 my-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="search.po_no" class="form-control" id="po_no">
                                                <label for="expiry_date">PO No.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2 my-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="search.clr_name" class="form-control" id="clr_name">
                                                <label for="expiry_date">Color</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 my-3">
                                            <div class="form-group has-float-label">
                                                <label>Date</label>
                                                <div class="custom-input-div">
                                                    <input class="form-control float-right" id="from_date" type="date" placeholder="From Delivery Date" v-model="search.from_date" style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                                    <input class="form-control float-right" id="to_date" type="date" placeholder="To Delivery Date" v-model="search.to_date" style="height: 28px !important;margin-top: 5px;"  />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 my-3">
                                            <div class="form-group has-required has-float-label">
                                                <button type="button" class="btn btn-sm btn-outline-success mr-3" @click="searchPO"><i class="fa fa-search"></i></button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" title="Reset All" @click="resetPo"><i class="fa fa-refresh"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12" style="max-height: 500px;overflow-y: scroll;">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="bg-primary sticky-head">
                                                <th class="text-center">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                        <label class="custom-control-label" for="select_all"></label>
                                                    </div>
                                                </th>
                                                <th class="text-center" style="font-size:10px;">Unit</th>
                                                <th class="text-center" style="font-size:10px;">Buyer</th>
                                                <th class="text-center" style="font-size:10px;">Style</th>
                                                <th class="text-center" style="font-size:10px;">PO No.</th>
                                                <th class="text-center" style="font-size:10px;">Country</th>
                                                <th class="text-center" style="font-size:10px;">Color</th>
                                                <th class="text-center" style="font-size:10px;">Shipment Date</th>
                                                <th class="text-center" style="font-size:10px;">Order Qty</th>
                                                <th class="text-center" style="font-size:10px;">Current Rcvd Qty</th>
                                                <th class="text-center" style="font-size:10px;">Current Del. Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="poLoader">
                                                <tr><td colspan="11" class="text-center"><i class="fa fa-spin fa-spinner fa-3x text-primary"></i></td></tr>
                                            </template>

                                            <template v-else>
                                                <template v-if="poData.length > 0">
                                                    <tr v-for="(data,i) in poData" :key="i">
                                                        <td class="text-center">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input" :id="`select_all_${data.po_id}`" @change="select_single_item()" v-model="selectedData" :value="data">
                                                                <label class="custom-control-label" :for="`select_all_${data.po_id}`"></label>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.unit }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.buyer }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.stl_no }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.po_no }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.cnt_name }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.clr_name }}</td>
                                                        <td class="text-center" style="font-size:10px;white-space: nowrap;">{{ dateFormat(data.po_ex_fty) }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.po_qty }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.current_rcvd_qty }}</td>
                                                        <td class="text-center" style="font-size:10px;">{{ data.current_send_qty }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="poModal = false">Close</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="addPO()">Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End ::Order Selection Modal -->
        <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />

    </div>
</template>

<script>
import moment from 'moment';
import ViewModal from './ViewModal.vue';
export default {
    name:'WashBalance',
    components:{
        ViewModal
    },
    data() {
        return {
            loader:false,
            btnLoader:false,
            btnDisable:false,
            dialog: false,
            receiveModal: false,
            billModal: false,
            viewModal: false,
            poModal: false,
            poLoader:false,
            tableLoader:false,
            poData:[],
            order_id:'',
            modalType:'Add',
            modalTitle:'',
            fields:{},
            billData:{},
            viewData:{},
            receiveData:{},
            errors:{},
            selectedData:[],
            selectAll:false,
            editIndex:'',
            total_principle_amount:'',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: "/production/wash-balance-data",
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
                        title: "Code",
                        type: "text",
                        key: 'code',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Wash Unit",
                        type: "text",
                        key: 'wash_unit_id',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Factory",
                        type: "text",
                        key: 'factory_unit_id',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Date",
                        type: "text",
                        key: 'date',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Created By",
                        type: "text",
                        key: "created_by",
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
                    wash_unit_id:'',
                    factory_unit_id:'',
                    code:'',
                    from_date:'',
                    to_date:''
                },
            },
            search:{
                wash_unit_id:'',
                stl_no:'',
                po_no:'',
                clr_name:'',
                from_date:'',
                to_date:'',
                date:''
            }
        };
    },
    props: ['attributes'],
    created() {

    },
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
        "options.filter.code": function () {
                this.getListData();
            },
        "options.filter.wash_unit_id": function () {
                this.getListData();
            },
        "options.filter.factory_unit_id": function () {
                this.getListData();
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
        select_all()
        {
            this.selectAll = !this.selectAll;
            this.selectedData = [];
            if(this.selectAll)
            {
                this.selectedData = this.poData;
            }
        },
        select_single_item()
        {
            this.selectAll = this.selectedData.length === this.poData.length ? true : false;
        },

        addPO()
        {
            const po_ids = this.fields.po_list.map(item => parseInt(item.po_id));
            Object.values(this.selectedData).forEach((item) => {
                if(po_ids.length > 0)
                {
                    if(!po_ids.includes(parseInt(item.po_id)))
                    {
                        this.fields.po_list.push(item);
                    }
                }else{
                    this.fields.po_list.push(item);
                }
            });
            this.selectedData = [];
            this.poData    = [];
            this.selectAll    = false;
            this.poModal   = false;
        },
        removeAll()
        {
            if(confirm('Are sure to remove all orders?'))
            {
                this.fields.po_list = [];
            }
        },
        removeOrder(data,index)
        {
            if(confirm(`Are sure to remove order ${data.order_code}?`))
            {
                this.fields.po_list.splice(index,1);
            }
        },
        resetForm()
        {
            this.poData = [];
            this.fields = {
                id:'',
                wash_unit_id: '',
                factory_unit_id: '',
                date: '',
                po_list:[]
            };
        },


        addNew()
        {
            this.resetForm();
            this.btnLoader=false;
            this.btnDisable=false;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Add New Wash Balance';
        },
        async save()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.wash_unit_id)
            {
                flag = true;
                $.notify('Wash Unit is required','error');
            }
            if(!this.fields.factory_unit_id)
            {
                flag = true;
                $.notify('Factory is required','error');
            }
            if(!this.fields.date)
            {
                flag = true;
                $.notify('Date is required','error');
            }

            if(this.fields.po_list.length === 0)
            {
                flag = true;
                $.notify('Please select po','error');
            }

            if(!flag)
            {
                this.errors = {};
                this.btnDisable = true;
                this.btnLoader = true;

                await axios.post('/production/wash-balance',this.fields)
                .then(res => {
                    this.btnLoader = false;
                    this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.resetForm();
                        this.dialog = false;
                    }else{
                        this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }


        },

        async editItem(data,index)
        {
            this.poData = [];
            this.btnLoader=false;
            this.btnDisable=false;
            this.editIndex = index;
            this.fields = {...data,po_list:[]};
            this.fields.wash_unit_id = parseInt(data.wash_unit_id);
            this.fields.factory_unit_id = parseInt(data.factory_unit_id);

            this.getWashBalancePO();
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Wash Balance ${data.code} Edit`;
        },

        async getWashBalancePO()
        {
            this.tableLoader = true;
            await axios.get(`/production/wash-balance/${this.fields.id}`)
            .then(res => {
                this.fields.po_list = res.data.po_list;
                this.tableLoader = false;
            })
            .catch(err=>{
                console.log(err);
            });
        },

        async update()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.wash_unit_id)
            {
                flag = true;
                $.notify('Wash Unit is required','error');
            }
            if(!this.fields.factory_unit_id)
            {
                flag = true;
                $.notify('Factory is required','error');
            }
            if(!this.fields.date)
            {
                flag = true;
                $.notify('Date is required','error');
            }

            if(this.fields.po_list.length === 0)
            {
                flag = true;
                $.notify('Please select po','error');
            }
            if(!flag)
            {
                this.errors = {};
                this.btnDisable = true;
                this.btnLoader = true;

                await axios.patch(`/production/wash-balance/${this.fields.id}`,this.fields)
                .then((res) => {
                    this.btnLoader = false;
                    this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.resetForm();
                        this.dialog = false;
                    }else{
                        this.errors = res.data.hasOwnProperty('errors') ? res.data.errors : {};
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }
        },

        viewItem(data){
            this.viewData = {...data,po_list:[]};
            this.viewData.wash_unit_id = parseInt(data.wash_unit_id);
            this.viewData.factory_unit_id = parseInt(data.factory_unit_id);
            this.getWashBalancePO();
            this.viewModal = true;
        },


        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },
        numberFormat(value)
        {
            return new Intl.NumberFormat('en-IN').format(value);
        },

        searchPO() {
            if (this.search.stl_no || this.search.po_no || this.search.clr_name || this.search.from_date || this.search.to_date) {
                    this.poData = [];
                    this.poLoader = true;
                    axios.post(`/production/wash-balance-po-list`,this.search)
                        .then((response) => {
                            this.poData = response.data;
                            this.poLoader = false;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
            }
        },
        resetPo()
        {
            this.poData = [];
            this.search = {
                wash_unit_id:'',
                stl_no:'',
                po_no:'',
                clr_name:'',
                from_date:'',
                to_date:'',
                date:''
            };
        },
        poModalShow()
        {
            if(this.fields.wash_unit_id && this.fields.date)
            {
                this.resetPo();
                this.search.wash_unit_id = this.fields.wash_unit_id;
                this.search.date = this.fields.date;
                this.poModal = true;
            }else{
                $.notify('Please select wash unit and date','error');
            }
        }

    }
}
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
    z-index: 999;
}
.sticky-footer{
    position:sticky;
    bottom:0;
    background: #fff;
    color: black;
    z-index: 999;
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
#damage-text
{
    color: red;
    font-weight: bold;
    font-size: 45px;
    transform: rotate(-50deg);
    -webkit-transform: rotate(-50deg);
    opacity: 0.4;
    position: absolute;
    top: 35%;
    left: 30%;
    border: 10px double red;
}
#print-text
{
    color: #089bab;
    font-weight: bold;
    font-size: 45px;
    transform: rotate(-50deg);
    -webkit-transform: rotate(-50deg);
    opacity: 0.4;
    position: absolute;
    top: 35%;
    left: 30%;
    border: 10px double #089bab;
}
.infoLabel{
    border: 2px solid #00b9ff;
    padding: 2px 5px;
    color: #00b9ff;
    border-radius: 5px;
}
.successLabel{
    border: 2px solid #38c172;
    padding: 2px 5px;
    color: #38c172;
    border-radius: 5px;
}
.primaryLabel{
    border: 2px solid #089bab;
    padding: 2px 5px;
    color: #089bab;
    border-radius: 5px;
}
.warningLabel{
    border: 2px solid orange;
    padding: 2px 5px;
    color: orange;
    border-radius: 5px;
}
.dangerLabel{
    border: 2px solid red;
    padding: 2px 5px;
    color: red;
    border-radius: 5px;
}
.violetLabel{
    border: 2px solid #2d3a9f;
    padding: 2px 5px;
    color: #2d3a9f;
    border-radius: 5px;
}

#right_modal_item .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
#right_modal_item .modal-header {
    display: flex;
    align-items: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
#right_modal_item .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
#right_modal_item .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
#app-table th,#app-table td{white-space: nowrap !important;}

th {
    white-space: nowrap !important;
}
td {
    white-space: nowrap !important;
}
span.pull-right.cursor-pointer {
    position: absolute;
    right: 10px;
    top: 10px;
    color: #6a6a6a;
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
.text-custom {
color: #827979;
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
.custom-input-div {
        border: 1px solid #d7dbda;
        border-radius: 5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px;
    }

.generatebtn{
    position: absolute;
    top: 4px;
    right: 20px;
    padding: 7px 5px;
    width: 25px;
    height: 25px;
    font-size: 15px;
    color: #089bab;
}
</style>

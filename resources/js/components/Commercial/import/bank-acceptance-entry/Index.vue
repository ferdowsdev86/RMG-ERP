<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-6 col-lg-6">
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


                            <div class="col-sm-12 col-md-6 col-lg-6 d-flex" style="justify-content: end;">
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
                                                        v-show="column.isVisible" :key="index">
                                                        <!-- <template v-if="index == 1">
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
                                                        <template v-else-if="index == 13">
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
                                                        <template v-else-if="index == 14">
                                                            <v-select v-model="options.filter.status"
                                                                :options="laysheet_status"
                                                                label="key"
                                                                :reduce="(ct) => ct.value" id="laysheet_status"
                                                                placeholder="Status"
                                                                style="font-weight: normal;color: #758489;width: 180px;height: 39px;padding: 0;">
                                                            </v-select>
                                                        </template>
                                                        <template v-else> -->
                                                            {{ column.title }}
                                                               
                                                        <!-- </template> -->

                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <template v-else>
                                                    <tr v-for="(row, row_index) in options.responseData" :key="row_index" :class="parseInt(row.dad_status) === 1 ? 'table-success' : (parseFloat(row.exchange_rate) > 0 ? 'table-warning' : '')">
                                                        <td  v-for="(column, column_index) in options.columns" :key="column_index" :style="{ textAlign: column.textAlign ? column.textAlign : 'left' }" v-show="column.isVisible">
                                                            <template v-if="column.type === 'sl'">
                                                                {{ (parseInt(row_index) + parseInt(1)) }}
                                                            </template>
                                                            <template v-else-if="column.type === 'text'">
                                                                <template v-if="column.key == 'hr_unit'">
                                                                    {{ attributes.units[row.hr_unit]?.name }}
                                                                </template>
                                                                <template v-else-if="column.key == 'btb_type'">
                                                                    {{ attributes.btb_types[row.btb_type] }}
                                                                </template>
                                                                <template v-else-if="column.key == 'lc_type_id'">
                                                                    {{ attributes.lc_types[row.lc_type_id]?.name }}
                                                                </template>
                                                                <template v-else-if="column.key == 'from_date_id'">
                                                                    {{ attributes.tenor[row.from_date_id]?.name }}
                                                                </template>
                                                                <template v-else-if="column.key == 'currency_id'">
                                                                    {{ attributes.currencies[row.currency_id]?.name }}
                                                                </template>
                                                                <template v-else-if="column.key == 'lc_number'">
                                                                    <strong class="text-primary cursor-pointer" @click="get_bill_payment(row,options.responseData.indexOf(row))">{{ row.lc_number }}</strong>
                                                                </template>
                                                                <template v-else-if="column.key == 'bl_no'">
                                                                   <span v-html="addNewLine(row.bl_no)"></span>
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
                                                                        <a v-if="parseInt(row.dad_status) !== 1"
                                                                            type="button"
                                                                            class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="editItem(row,options.responseData.indexOf(row))"><i
                                                                                class="ace-icon fa fa-pencil bigger-120 text-primary"></i>
                                                                            <span class="text-black">Edit</span>
                                                                        </a>
                                                                        
                                                                        <a type="button"
                                                                            class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="viewItem(row)"><i
                                                                                class="ace-icon fa fa-eye bigger-120 text-warning"></i>
                                                                            <span class="text-black">View</span>
                                                                        </a>
                                                                    
                                                                        <a v-if="parseInt(row.dad_status) !== 1"
                                                                            type="button"
                                                                            class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                            @click="get_bill_payment(row,options.responseData.indexOf(row))"><i
                                                                                class="ace-icon fa fa-usd bigger-120 text-success"></i>
                                                                            <span class="text-black">Payment Entry</span>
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
        

        <!-- Start :: Entry Modal-->
        <div id="right_modal_item" v-if="bankAcceptanceModal" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document"  style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="bankAcceptanceModal = false" data-toggle="tooltip"
                            data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">
                            {{ modalTitle }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-3 col-sm-4">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.btb_master_id" :filterable="false"
                                                    @input="setLCData" :options="lcList" label="lc_number"
                                                    :reduce="(lc) => lc.id" @search="onSearchLC" id="lc_number"
                                                    placeholder="Type to search ILC No ...">
                                                    <template slot="no-options">
                                                        Type to search ILC No.
                                                        ...
                                                    </template>
                                                </v-select>
                                                <label for="bank_id">ILC Number..</label>
                                                <small v-if="errors.btb_master_id" class="text-danger">{{
                                                        errors.btb_master_id[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-4">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" id="bank_id" class="form-control"
                                                    v-model="fields.bank" readonly autocomplete="off" />
                                                <label for="bank_id">Bank</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-4">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" id="lc_type_name" class="form-control"
                                                    v-model="fields.lc_type_name" readonly autocomplete="off" />
                                                <label for="lc_type_name">L/C Type</label>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-4">
                                            <div class="form-group has-required has-float-label">
                                                <input type="text" id="bank_id" class="form-control"
                                                    v-model="fields.from_date" readonly autocomplete="off" />
                                                <label for="bank_id">From The Date Of</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="container-fluid mt-3">
                                    <div class="row mx-1" style="overflow-y: scroll">
                                        <table class="table table-bordered table-sm">
                                            <thead class="bg-primary">
                                                <tr>
                                                    <th class="text-center">
                                                        File NO.
                                                    </th>
                                                    <th class="text-center">
                                                        Supplier
                                                    </th>
                                                    <th class="text-center">
                                                        B/L Number
                                                    </th>
                                                    <th class="text-center">
                                                        B/L Date
                                                    </th>
                                                    <th class="text-center">
                                                        Delivery Date
                                                    </th>
                                                    <th class="text-center">
                                                        Value
                                                    </th>
                                                    <th class="text-center">
                                                        <i class="ace-icon fa fa-trash text-white">
                                                        </i>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template v-if="
                                                        fields.invoice_list.length > 0
                                                    ">
                                                    <tr v-for="(
                                                            bill, i
                                                        ) in fields.invoice_list" :key="i">
                                                        <td class="text-center">
                                                            {{ bill.file_no }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ bill.sup_name }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ bill.bl_no }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{
                                                                bill.bl_date
                                                            }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{
                                                                bill.delivery
                                                            }}
                                                        </td>
                                                        <td class="text-right">
                                                            $ {{ bill.value }}
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" data-toggle="tooltip"
                                                                data-placement="top" title="Remove"
                                                                data-original-title="Remove"
                                                                class="btn btn-xs btn-danger" @click="
                                                                                removeInvoice(
                                                                                    i
                                                                                )
                                                                            ">
                                                                <i class="ace-icon fa fa-trash">
                                                                </i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-else>
                                                    <tr>
                                                        <td colspan="6" class="text-center">
                                                            No Records
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr v-show="invoice_list.length > 0">
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-success"
                                                            title="Show PO List" @click="invoiceModal = true">
                                                            <i class="fa fa-list"></i>
                                                        </button>
                                                    </td>
                                                    <td class="text-right" colspan="4"><b>Total</b></td>
                                                    <td class="text-right"><b>$ {{ fields.value }}</b></td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="container-fluid mt-3">
                                    <div class="row py-3">
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="bill_ex_rec_date">Bill Ex. Rec. Date</label>
                                                <input type="date" id="bill_ex_rec_date" :disabled="Number(fields.from_date_id) !== 9" class="form-control" v-model="
                                                        fields.bill_ex_rec_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.bill_ex_rec_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .bill_ex_rec_date[0]
                                                    }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="discre_date">Discre. Date</label>
                                                <input type="date" id="discre_date" class="form-control"
                                                    v-model="fields.discre_date" autocomplete="off" />
                                                <small v-if="errors.discre_date" class="text-danger">{{
                                                        errors.discre_date[0]
                                                    }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="discre_acp_date">Discre. Acpt. Date</label>
                                                <input type="date" id="discre_acp_date" class="form-control" v-model="
                                                        fields.discre_acp_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.discre_acp_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .discre_acp_date[0]
                                                    }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="acceptance_date">Acceptance Date</label>
                                                <input type="date"
                                                    id="acceptance_date" class="form-control"
                                                    v-model="fields.acceptance_date" @change="dueDate"
                                                    autocomplete="off" />
                                                <small v-if="
                                                        errors.acceptance_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .acceptance_date[0]
                                                    }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="negotiation_date">Negotitation Date</label>
                                                <input type="date" :disabled="Number(fields.from_date_id) !== 8" id="negotiation_date" @change="dueDate" class="form-control" v-model="
                                                        fields.negotiation_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.negotiation_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .negotiation_date[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="bl_date">B/L Date</label>
                                                <input type="date" id="bl_date"  disabled @change="dueDate" class="form-control" v-model="
                                                        fields.bl_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.bl_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .bl_date[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="delivery_date">Delivery Date</label>
                                                <input type="date" id="delivery_date"  disabled @change="dueDate"  class="form-control" v-model="
                                                        fields.delivery_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.delivery_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .delivery_date[0]
                                                    }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="days">Days</label>
                                                <input type="text" id="days" class="form-control text-right"
                                                    v-model="fields.days" autocomplete="off" readonly />
                                                <small v-if="errors.days"
                                                    class="text-danger">{{ errors.days[0] }}</small>
                                            </div>
                                        </div>
                                         <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="mix_period">Supplier Period</label>
                                                <input type="text" id="mix_period" class="form-control text-right"
                                                    v-model="fields.mix_period" autocomplete="off" readonly />
                                                <small v-if="errors.mix_period" class="text-danger">{{
                                                        errors.mix_period[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label has-required">
                                                <label for="actual_due_date">Actual Due Date</label>
                                                <input type="date" id="actual_due_date" class="form-control"
                                                    v-model="fields.actual_due_date" disabled autocomplete="off" />
                                                <small v-if="errors.actual_due_date" class="text-danger">{{
                                                        errors.actual_due_date[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label has-required">
                                                <label for="actual_supplier_due_date">Actual Supplier Due Date</label>
                                                <input type="date" id="actual_supplier_due_date" disabled class="form-control" v-model="
                                                        fields.actual_supplier_due_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.actual_supplier_due_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .actual_supplier_due_date[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label has-required">
                                                <label for="due_date">Due Date</label>
                                                <input type="date" id="due_date" class="form-control"
                                                    v-model="fields.due_date" autocomplete="off" />
                                                <small v-if="errors.due_date" class="text-danger">{{
                                                        errors.due_date[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label has-required">
                                                <label for="supplier_due_date">Supplier Due Date</label>
                                                <input type="date" id="supplier_due_date" class="form-control" v-model="
                                                        fields.supplier_due_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.supplier_due_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .supplier_due_date[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="exchange_rate">Exchange Rate</label>
                                                <input type="text" id="exchange_rate" class="form-control text-right"
                                                    v-model="
                                                        fields.exchange_rate
                                                    " autocomplete="off" />
                                                <small v-if="errors.exchange_rate" class="text-danger">{{
                                                        errors.exchange_rate[0]
                                                    }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="bank_bill_no">Bank Bill</label>
                                                <input type="text" id="bank_bill_no" class="form-control text-right"
                                                    v-model="
                                                        fields.bank_bill_no
                                                    " autocomplete="off" />
                                                <small v-if="errors.bank_bill_no" class="text-danger">{{
                                                        errors.bank_bill_no[0]
                                                    }}</small>
                                            </div>
                                        </div>

                                        <!-- <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="acceptance_comm">Acpt
                                                    Commission (BDT)</label>
                                                <input type="text" id="acceptance_comm" class="form-control" v-model="
                                                        fields.acceptance_comm
                                                    " @input="RemoveComma" autocomplete="off" />
                                                <small v-if="
                                                        errors.acceptance_comm
                                                    " class="text-danger">{{
                                                        errors
                                                            .acceptance_comm[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="acceptance_comm_date">Acpt
                                                    Commission Date</label>
                                                <input type="date" id="acceptance_comm_date" class="form-control" v-model="
                                                        fields.acceptance_comm_date
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.acceptance_comm_date
                                                    " class="text-danger">{{
                                                        errors
                                                            .acceptance_comm_date[0]
                                                    }}</small>
                                            </div>
                                        </div> -->
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <v-select v-model="
                                                        fields.bank_frd_receive
                                                    " :options="yes_no">
                                                </v-select>
                                                <label for="bank_frd_receive">Bank FRD Receive</label>
                                                <small v-if="
                                                        errors.bank_frd_receive
                                                    " class="text-danger">{{
                                                        errors
                                                            .bank_frd_receive[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <v-select v-model="
                                                        fields.libor_rate_present
                                                    " :options="yes_no">
                                                </v-select>
                                                <label for="libor_rate_present">Libor Rate Present</label>
                                                <small v-if="
                                                        errors.libor_rate_present
                                                    " class="text-danger">{{
                                                        errors
                                                            .libor_rate_present[0]
                                                    }}</small>
                                            </div>
                                        </div>

                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="libor_rate">Libor Rate</label>
                                                <input type="text" id="libor_rate" class="form-control text-right"
                                                    v-model="fields.libor_rate" autocomplete="off" />
                                                <small v-if="errors.libor_rate" class="text-danger">{{
                                                        errors.libor_rate[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <v-select v-model="
                                                        fields.due_provided_by
                                                    " :options="bank_calculate">
                                                </v-select>
                                                <label for="due_provided_by">Due Date Provided By
                                                    Bank/Calculate</label>
                                                <small v-if="
                                                        errors.due_provided_by
                                                    " class="text-danger">{{
                                                        errors
                                                            .due_provided_by[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                       
                                        <div class="col-md-2 col-sm-3">
                                            <div class="form-group mb-0 has-float-label">
                                                <label for="bill_ex_drawn_by">Bill Ex Drawn By</label>
                                                <input type="text" id="bill_ex_drawn_by" class="form-control" v-model="
                                                        fields.bill_ex_drawn_by
                                                    " autocomplete="off" />
                                                <small v-if="
                                                        errors.bill_ex_drawn_by
                                                    " class="text-danger">{{
                                                        errors
                                                            .bill_ex_drawn_by[0]
                                                    }}</small>
                                            </div>
                                        </div>
                                    </div>

                                     <div class="row">
                                <div class="col-md-12 text-center">
                                    <h4 class="font-weight-bold">Acceptance Commission</h4>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-bordered table-sm" style="width: auto;margin: 0 auto;">
                                        <thead>
                                            <th class="text-center">Account</th>
                                            <th class="text-center">Amount (BDT)</th>
                                            <th class="text-center">Date</th>
                                            <th class="text-center">Action</th>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(acc,i) in fields.acceptance_commission_accounts" :key="i">
                                                <td>
                                                    <v-select style="width: 200px;"
                                                        v-model="acc.coa_id"
                                                        :options="cdBankAccounts" @input="acc.type = cdBankAccounts.find(item => parseInt(item.coa_id) == parseInt(acc.coa_id)).bat_id"
                                                        label="account_number"
                                                        :reduce="(coa) => coa.coa_id"
                                                        placeholder="Choose Account..."
                                                    ></v-select>
                                                </td>
                                                <td><input type="text" v-model="acc.acceptance_comm" @input="removeCdAmountComma(acc)" class="form-control text-right" :id="`acceptance_comm${i}`" /></td>
                                                <td><input type="date" :max="currentDate" v-model="acc.acceptance_comm_date" class="form-control text-right" :id="`acceptance_comm_date${i}`" /></td>
                                                <td class="text-center"><button v-if="i !== 0" type="button" class="btn btn-sm btn-danger" @click="fields.acceptance_commission_accounts.splice(i,1)"><i class="fa fa-trash"></i></button></td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td class="text-right"><b>Total</b></td>
                                                <td class="text-right"><b>{{ fields.acceptance_comm }}</b></td>
                                                <td></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm btn-success" @click="addNewAcc()"><i class="fa fa-plus-square"></i></button></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                    @click="bankAcceptanceModal = false">
                                    <i class="las la-times"></i> Close
                                </button>
                                <button type="button" id="splTrackDone" :disabled="btnDisable" class="btn btn-primary btn-sm text-white"
                                    @click="modalType === 'Add' ? save() : update()">
                                    <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i>
                                    <i class="las la-check" v-else></i>
                                    {{
                                        modalType === "Add" ? "Save" : "Update"
                                    }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Entry Modal -->

        <div id="splTrack-modal" v-if="invoiceModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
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
                                B/L List
                            </h4>
                        </div>

                        <div class="col-md-4 col-sm-4 p-0" >
                            <div class="form-group has-float-label">
                                <v-select v-model="checkedInvoice" multiple  :options="invoiceList" label="bl_no" :reduce="
                                        (bill) => bill.id"  id="cm_imp_data_entry_id" placeholder="Search B/L No. ...">
                                </v-select>
                                <label for="cm_imp_data_entry_id">B/L No.</label>
                            </div>
                        </div>
                        <div class="col-md-4"></div>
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
                                <div class="col-md-12" v-if="invoiceList.filter(item => item.status).length > 0">
                                    <p class="text-danger">The following B/L acceptance cannot be created because its PI remains unaudited</p>
                                    <table class="table table-bordered table-sm w-100">
                                        <thead>
                                            <tr class="text-center">
                                                <th>B/L No.</th>
                                                <th>PI Not Audited</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(bill,i) in invoiceList.filter(item => item.status)" :key="i">
                                                <td class="text-center">
                                                    {{ bill.bl_no }}
                                                </td>
                                                <td class="text-center">
                                                    {{ bill.message }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <table class="table table-bordered table-sm">

                                    <tbody>
                                        <tr class="bg-primary">
                                            <td class="text-center">
                                                File NO.
                                            </td>
                                            <td class="text-center">
                                                Supplier
                                            </td>
                                            <td class="text-center">
                                                B/L Number
                                            </td>
                                            <td class="text-center">
                                                B/L Date
                                            </td>
                                            <td class="text-center">
                                                Delivery Date
                                            </td>
                                            <td class="text-center">
                                                Value
                                            </td>
                                            <td class="text-center">
                                                <input type="checkbox" v-model="isCheckAll" @click='checkAll()'>
                                            </td>
                                        </tr>
                                        <template v-if="invoiceList.length > 0">
                                            <tr v-for="(bill, i) in invoiceList" :key="i">
                                                <td class="text-center">
                                                    {{ bill.file_no }}
                                                </td>
                                                <td class="text-center">
                                                    {{ bill.sup_name }}
                                                </td>
                                                <td class="text-center">
                                                    {{ bill.bl_no }}
                                                </td>
                                                <td class="text-center">
                                                    {{ bill.bl_date }}
                                                </td>
                                                <td class="text-center">
                                                    {{ bill.delivery }}
                                                </td>
                                                <td class="text-right">
                                                    {{ bill.value }}
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" v-model="checkedInvoice" :value="bill.id" :disabled="bill.status"
                                             :id="`bill_${bill.id}`" @change="updateCheckAll()" />
                                                </td>
                                            </tr>
                                        </template>
                                        <template v-else>
                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    No Records
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group has-float-label mb-0">
                                        <input type="text" class="form-control text-right" v-model="target">
                                        <label>Target Value</label>
                                    </div>
                                </div>
                                <div class="col-md-4 text-left">
                                    <button class="btn btn-sm btn-success" type="button" @click="findBestCombination()">Find Combination</button>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group has-float-label mb-0">
                                        <input type="text" class="form-control text-right" readonly :value="invoiceList.filter(item => checkedInvoice.includes(item.id)).reduce((total,{value}) => parseFloat(total) + parseFloat(value||0),0).toFixed(2)">
                                        <label>Total</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                        @click="invoiceModal = false">
                                        Close
                                    </button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                        @click="confirmSelectedInvoice()">
                                        Confirm
                                    </button>
                                </div>
                            </div>


                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- delete modal -->
        <v-dialog v-model="dialogDelete" max-width="500px">
            <v-card>
                <v-card-title class="font-weight-bold text-center"
                    ><h6 class="delete_title">
                        Are you sure you want to delete <br />
                        {{ fields.lc_number }}?
                    </h6></v-card-title
                >
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <button
                        text
                        @click="dialogDelete = false"
                        class="btn btn-danger btn-sm text-white mr-5"
                    >
                        <i class="fa fa-times-circle"></i> Cancel
                    </button>
                    <button
                        text
                        @click="deleteConfirm"
                        class="btn btn-primary btn-sm text-white"
                    >
                        <i class="fa fa-check-circle"></i>Yes
                    </button>
                    <v-spacer></v-spacer>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <!-- delete modal -->


         <!-- Start :: DAD ENTRY Modal -->
         <div id="splTrack-modal" v-if="bill_payment_dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="
                display: block;
                padding-left: 0px;
                background: rgba(0, 0, 0, 0.5);
                overflow: scroll;
            " aria-modal="true">
            <div role="document" class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header row m-0 bg-primary">
                            <h4 class="modal-title text-white">
                            Bill Payment - {{ inputPaymentBillField.bank_bill_no }}
                            </h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body">
                            <div class="container p-o">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group has-float-label select-search-group has-required">
                                            <label for="unit"> Account Type </label>
                                            <div class="custom-input-div">
                                                <template v-for="(inc,i) in dad_erq">
                                                    <input type="radio" :id="`dad_erq_${i}`" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                                        v-model="inputPaymentBillField.dad_erq" :value="inc.value" :key="`dad_erq_${i}`" /> {{ inc.key }}

                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label has-required">
                                            <input
                                                type="date"
                                                v-model="inputPaymentBillField.date" :max="currentDate"
                                                class="datepicker form-control text-right"
                                                id="date"
                                                autocomplete="off"
                                                :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="date">Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label has-required">
                                            <v-select
                                                class="select-data"
                                                v-model="
                                                    inputPaymentBillField.currency_id
                                                "
                                                :options="Object.values(attributes.currencies)"
                                                label="name"
                                                :reduce="
                                                    (currency_name) => currency_name.id
                                                "
                                                placeholder="Currency"
                                                :disabled="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            ></v-select>

                                            <label for="currency_id">Currency</label>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.days_of_int"
                                                class="form-control text-right"
                                                autocomplete="off" :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="int_days">Days Of Int</label>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group has-float-label has-required">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.value"
                                                class="form-control text-right"
                                                autocomplete="off"
                                                readonly
                                            />
                                            <label for="amount">Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.interest_rate"
                                                class="form-control text-right"
                                                autocomplete="off" :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="int_rate">Int Rate</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.interest_amount"
                                                class="form-control  text-right"
                                                autocomplete="off" :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="int_rate">Int Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label">
                                            <input
                                                type="number"
                                                v-model="inputPaymentBillField.reimbursement_charge"
                                                class="form-control  text-right"
                                                autocomplete="off" :readonly="parseInt(inputPaymentBillField.dad_status) === 1 ? true : false"
                                            />
                                            <label for="int_rate">Reimbursement Charge</label>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group has-float-label">
                                            <input v-model="inputPaymentBillField.sup_name" class="form-control" type="text" id="sup_name" readonly />
                                            <label for="sup_name">Supplier</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label">
                                            <input v-model="inputPaymentBillField.bank_name" class="form-control" type="text" id="bank_name" readonly />
                                            <label for="bank_name">Bank</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label">
                                            <input v-model="inputPaymentBillField.lc_number" class="form-control" type="text" id="lc_number" readonly />
                                            <label for="lc_number">L/C No.</label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group has-float-label">
                                            <input v-model="inputPaymentBillField.bl_no" class="form-control" type="text" id="bl_no" readonly />
                                            <label for="bl_no">B/L No.</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <table class="table table-bordered table-sm" style="width: auto;margin: 0 auto;">
                                            <thead>
                                                <th class="text-center">Account</th>
                                                <th class="text-center">Amount</th>
                                                <th class="text-center">Interest Included</th>
                                                <th class="text-center">Action</th>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(acc,i) in inputPaymentBillField.accounts" :key="i">
                                                    <td>
                                                        <v-select style="width: 200px;"
                                                            v-model="acc.coa_id"
                                                            :options="bankAccounts" @input="acc.type = bankAccounts.find(item => parseInt(item.coa_id) == parseInt(acc.coa_id)).bat_id"
                                                            label="account_number"
                                                            :reduce="(coa) => coa.coa_id"
                                                            placeholder="Choose Account..."
                                                        ></v-select>
                                                    </td>
                                                    <td><input type="text" v-model="acc.dad_amount" @input="removeDadAmountComma(acc)" class="form-control text-right" :id="`dad_amount${i}`" /></td>
                                                    <td class="text-center"><input type="checkbox" v-model="acc.interest_include" :id="`interest_include${i}`" /></td>
                                                    <td class="text-center"><button v-if="i !== 0" type="button" class="btn btn-sm btn-danger" @click="inputPaymentBillField.accounts.splice(i,1)"><i class="fa fa-trash"></i></button></td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td class="text-right"><b>Total</b></td>
                                                    <td class="text-right"><b>{{ inputPaymentBillField.dad_amount }}</b></td>
                                                    <td></td>
                                                    <td class="text-center"><button type="button" class="btn btn-sm btn-success" @click="inputPaymentBillField.accounts.push({coa_id:null,dad_amount:null,interest_include:false})"><i class="fa fa-plus-square"></i></button></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                                @click="bill_payment_dialog = false">
                                Close
                            </button>
                            <button v-if="parseInt(inputPaymentBillField.dad_status) !== 1" :disabled="saveBtnDisable" type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white"
                                @click="billPaymentStore()">
                                <i v-if="saveBtnLoading" class="fa fa-spinner fa-spin"></i>
                                <i v-else class="fa fa-save"></i> Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: DAD ENTRY Modal -->


        <ViewModal
            v-if="viewModal"
            :item="viewData"
            @hideModal="viewModal = false"
        />
        <EditModal
            v-if="editModal"
            :item="editData"
            :errors="errors"
            @update="update"
            @hideModal="editModal = false"
        />
    </div>
    <!-- /.page-content -->
</template>

<script>
import moment from "moment";
import ViewModal from "./ViewModal";
import EditModal from "./EditModal";
export default {
    name: "BankAcceptanceEntry",
    components: {
        ViewModal,
        EditModal,
    },
    data() {
        return {
            disable_payment_entry: false,
            filterLCNumberInput: "",
            bill_payment_dialog: false,
            dialogDelete: false,
            dialog: false,
            bankAcceptanceModal: false,
            saveBtnDisable:false,
            saveBtnLoading:false,
            invoiceModal: false,
            modalType: "Add",
            modalTitle: "",
            viewModal: false,
            editModal: false,
            disabled: true,
            btnDisable:false,
            btnLoader:false,
            fields: {},
            yes_no: ["Yes", "No"],
            paymentDueDateLockedStatus: [
                { id: 1, name: 'Payment Due Date Locked Data' },
                { id: 2, name: 'Payment Due Date Unlocked Data' }
            ],
            bank_calculate: ["Bank", "Calculate"],
            lcList: [],
            invoice_list: [],
            errors: {},
            search: "",
            payment_due_date_lock_status: "",
            selected_bill_payment_index: null,
            target:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/import/bank-acceptance-entry-list",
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
                        key: "code",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center',
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "hr_unit",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Bank",
                        type: "text",
                        key: "bank",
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
                        title: "L/C No.",
                        type: "text",
                        key: "lc_number",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Local/Foreign",
                        type: "text",
                        key: "lc_status",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "BTB Type",
                        type: "text",
                        key: "btb_type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "L/C Type",
                        type: "text",
                        key: "lc_type_id",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "L/C Period",
                        type: "text",
                        key: "lc_period",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Supplier Period",
                        type: "text",
                        key: "supplier_period",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Tenor",
                        type: "text",
                        key: "from_date_id",
                        isVisible: true,
                        orderable: true,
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
                        title: "Bank Bill No",
                        type: "text",
                        key: "bank_bill_no",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "BL No.",
                        type: "text",
                        key: "bl_no",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Currency",
                        type: "text",
                        key: "currency_id",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Value",
                        type: "text",
                        key: "value",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Acceptance Date",
                        type: "text",
                        key: "acceptance_date",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Due Date",
                        type: "text",
                        key: "due_date",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Supplier Due Date",
                        type: "text",
                        key: "supplier_due_date",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Exc. Rate",
                        type: "text",
                        key: "exchange_rate",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Acceptance Commisssion (BDT)",
                        type: "text",
                        key: "acceptance_comm",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Days Of Interest",
                        type: "text",
                        key: "days_of_int",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Interest Rate",
                        type: "text",
                        key: "interest_rate",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Interest Value",
                        type: "text",
                        key: "interest_amount",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Paid Value",
                        type: "text",
                        key: "dad_amount",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Paid Date",
                        type: "text",
                        key: "dad_date",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Reimbursement Charge",
                        type: "text",
                        key: "reimbursement_charge",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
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
            viewData: {},
            editData: {},
            editIndex: "",
            dad_erq:[{key:'DAD',value:3},{key:'ERQ',value:2},{key:'CD',value:1},{key:'DAD & ERQ',value:4},{key:"DAD & CD",value:5}],
            inputPaymentBillField: {
                id: "",
                date: null,
                currency_id: null,
                exchange_rate:"",
                days_of_int:"",
                interest_rate:"",
                interest_amount:"",
                value:"",
                dad_amount:"",
                dad_erq:3,
            },
            checkedInvoice:[],
            isCheckAll:false,
            searchValue:"",
            currentDate:null,
            attributes:{},
        };
    },
    props: ["payment_due_date_approver"],

    created() {
        this.loadAttributes();
    },
    mounted() {
        this.currentDate = moment().format('YYYY-MM-DD');
        this.getListData();
    },
    watch:{
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function (value) {
            clearTimeout(this.delayTimeout);
            const cleanedValue = String(value).replace(/,/g, "");
            if (cleanedValue !== value) {
                this.options.request.search = cleanedValue;
                return;
            }
            this.delayTimeout = setTimeout(() => {
                this.getListData();
            }, 1000);
        },
        "options.filter.code": function () {
            this.getListData();
        },
        "options.filter.invoice_no": function () {
            this.getListData();
        },
        "inputPaymentBillField.interest_rate": function (value) {
            this.inputPaymentBillField.interest_rate =  parseFloat(String(value).replace(/,/g, ""));
        },
        "inputPaymentBillField.value": function (value) {
            this.inputPaymentBillField.value = parseFloat(String(value).replace(/,/g, ""));
        },
        "inputPaymentBillField.interest_amount": function (value) {
            this.inputPaymentBillField.interest_amount = parseFloat(String(value).replace(/,/g, ""));
        },
        "inputPaymentBillField.dad_amount": function (value) {
            this.inputPaymentBillField.dad_amount = parseFloat(String(value).replace(/,/g, ""));
        },
        payment_due_date_lock_status: function (value) {
            this.inputPaymentBillField.dad_lock_status = parseFloat(String(value).replace(/,/g, ""));
        },
        search(value) {
            this.search = String(value).replace(/,/g, "");
        },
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
        invoiceList() {
            let resultArray = this.invoice_list;
            if (this.searchValue != "" && this.searchValue) {
                resultArray = resultArray.filter((item) => {
                    return (
                        item.file_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.sup_name
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.bl_no
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim()) ||
                        item.bl_date
                            ?.toLowerCase()
                            .includes(this.searchValue.toLowerCase().trim())
                    );
                });
            }
            return resultArray;
        },
        bankAccounts()
        {
            const key = this.inputPaymentBillField.bank_id+'_'+this.inputPaymentBillField.unit_id;
            if(this.inputPaymentBillField.dad_erq === 4)
            {
                return this.attributes.bank_accounts[key].filter(item => [2,3].includes(parseInt(item.bat_id)));
            }else if(this.inputPaymentBillField.dad_erq === 5)
            {
                return this.attributes.bank_accounts[key].filter(item => [1,3].includes(parseInt(item.bat_id)));
            }else{
                return this.attributes.bank_accounts[key].filter(item => parseInt(item.bat_id) === parseInt(this.inputPaymentBillField.dad_erq));
            }
        },
        cdBankAccounts()
        {
            if(!this.fields.bank_id || !this.fields.hr_unit)
            {
                return [];
            }
            const key = this.fields.bank_id+'_'+this.fields.hr_unit;
            return this.attributes.bank_accounts[key].filter(item => parseInt(item.bat_id) === 1);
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
                    this.options.filter[keyIndex] = "";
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
        async loadAttributes() {
            await axios.get('/commercial/import/bank-acceptance-entry-attributes')
                .then(response => {
                    this.attributes = response.data;
                })
                .catch(error => {
                    console.error("Error loading attributes:", error);
                });
        },
        removeCdAmountComma(acc)
        {
            acc.acceptance_comm = acc.acceptance_comm.replace(/,/g,"");
            this.fields.acceptance_comm = this.fields.acceptance_commission_accounts.reduce((total,{acceptance_comm}) => parseFloat(total) + parseFloat(acceptance_comm||0),0);
        },
        addNewAcc()
        {
            const coa_id = this.cdBankAccounts.length === 1 ? this.cdBankAccounts[0].coa_id : null;
            const type = this.cdBankAccounts.length === 1 ? this.cdBankAccounts[0].bat_id : null;
            this.fields.acceptance_commission_accounts.push({id:this.fields.acceptance_commission_accounts.length + 1,coa_id:coa_id,acceptance_comm:null,acceptance_comm_date:false,type:type,status:'new'});
        },
        RemoveComma()
        {
            this.fields.acceptance_comm = this.fields.acceptance_comm.replace(/,/g,"");
        },
        removeDadAmountComma(acc)
        {
            acc.dad_amount = acc.dad_amount.replace(/,/g,"");
            this.inputPaymentBillField.dad_amount = this.inputPaymentBillField.accounts.reduce((total,{dad_amount}) => parseFloat(total) + parseFloat(dad_amount||0),0);
        },
        findBestCombination() {
            // Call the function when the button is clicked
            const bestIds = this.target && this.invoiceList.length > 0 ? this.findBestSumWithIds(this.target.replace(/,/g, ''), this.invoiceList.filter(item => !item.status)) : [];
            if(bestIds.length > 0)
            {
                this.checkedInvoice = bestIds;
            }
        },
        findBestSumWithIds(target, items) {
            let closestSum = null;
            let bestCombination = [];

            // Helper function to generate all possible sums with the corresponding IDs
            const findSums = (currentSum, currentIds, index) => {
                if (index === items.length) {
                    // If we find a sum that's closer or exactly the target, or if it's an equal match but has fewer items
                    if (
                        closestSum === null ||
                        Math.abs(target - currentSum) < Math.abs(target - closestSum) ||
                        (Math.abs(target - currentSum) === Math.abs(target - closestSum) && currentIds.length < bestCombination.length)
                    ) {
                        closestSum = currentSum;
                        bestCombination = [...currentIds];
                    }
                    return;
                }

                // Include the current item in the sum
                findSums(currentSum + parseFloat(items[index].value), [...currentIds, items[index].id], index + 1);

                // Exclude the current item from the sum
                findSums(currentSum, currentIds, index + 1);
            };

            findSums(0, [], 0); // Start from sum 0 and an empty ID array
            return bestCombination;
        },
        filterLCNumber(item) {
            return item.lc_number
                ?.toLowerCase()
                .includes(this.filterLCNumberInput.toLowerCase());
        },

        addItem() {
            this.modalType = "Add",
            this.modalTitle = "Bank Acceptance Entry Form",
            this.disabled = true;
            this.isCheckAll = false;
            this.lcList = [];
            this.invoice_list = [];
            this.checkedInvoice = [];
            this.errors = {};
            this.viewData = [];
            this.editData = [];
            this.editIndex = "";
            this.fields = {
                btb_master_id: "",
                from_date_id:"",
                from_date:"",
                lc_type_name:"",
                bill_ex_rec_date: "",
                acceptance_date: "",
                negotiation_date: "",
                bl_date: "",
                delivery_date: "",
                bank_bill_no: "",
                discre_date: "",
                discre_acp_date: "",
                days: "",
                actual_due_date: "",
                actual_supplier_due_date: "",
                due_date: "",
                supplier_due_date: "",
                exchange_rate: "",
                acceptance_comm: "",
                acceptance_comm_date: "",
                due_provided_by: "",
                bank_frd_receive: "",
                libor_rate_present: "",
                libor_rate: "",
                mix_period: "",
                bill_ex_drawn_by: "",
                invoice_list:[],
                value:0,
                bank_id: "",
                hr_unit: "",
                acceptance_commission_accounts: []
            };
            this.fields.acceptance_commission_accounts.push({id:this.fields.acceptance_commission_accounts.length + 1,coa_id:null,acceptance_comm:null,acceptance_comm_date:false,type:null,status:'new'});

            this.bankAcceptanceModal = true;
        },

        save() {
            if(this.btnDisable)
            {
                return;
            }
             let error = 0;
            if(this.fields.acceptance_commission_accounts.length > 0)
            {
                this.fields.acceptance_commission_accounts.forEach(item => {
                    if(parseFloat(item.acceptance_comm) > 0 && !item.acceptance_comm_date)
                    {
                        $.notify("Please select acceptance commission date", "error");
                        error++;
                    }
                });
            }
            if(error > 0)
            {
                return;
            }
            if (this.fields.invoice_list.length > 0) {
                this.btnDisable = this.btnLoader = true;
                axios
                    .post(
                        "/commercial/import/bank-acceptance-entry",
                        this.fields
                    )
                    .then((res) => {
                        this.btnDisable = this.btnLoader = false;
                        $.notify(
                                res.data.message,
                                res.data.status === true ? "success" : "error"
                            );
                        if (res.data.status === true) {
                            this.getListData();


                            this.bankAcceptanceModal = false;
                        } else {
                            this.errors = res.data.errors;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            } else {
                $.notify("Please checked at least one B/L No.", "error");
            }
        },
        async editItem(data, k) {
            this.editData = {...data,imports:[]};
            await axios
                .get(`/commercial/import/bank-acceptance-entry-consignments/${data.id}`)
                .then((res) => {
                    this.editData.imports = res.data;
                    this.editIndex = k;
                    this.editModal = true;
                    this.errors = {};
                })
                .catch((err) => {
                    console.error(err);
                });
            
        },
        update(data) {
            var k = this.editIndex;
            this.getListData();
            this.editModal = false;
        },
        async viewItem(data) {
            this.viewData = {...data,imports:[]};
            await axios
                .get(`/commercial/import/bank-acceptance-entry-consignments/${data.id}`)
                .then((res) => {
                    this.viewData.imports = res.data;
                    this.viewModal = true;
                })
                .catch((err) => {
                    console.error(err);
                });
            
        },

        deleteItem(data, k) {
            this.dialogDelete = true;
            this.fields.id = data.id;
            this.fields.lc_number = data.lc_number;
            this.fields.index = k;
        },
        deleteConfirm() {
            try {
                axios
                    .delete(
                        "/commercial/import/bank-acceptance-entry/" +
                            this.fields.id
                    )
                    .then((response) => {
                        if (response.data.status === true) {
                            var k = this.fields.index;
                            this.filteredData.splice(k, 1);
                            this.dialogDelete = false;
                        }
                        $.notify(
                            response.data.message,
                            response.data.status === true ? "success" : "error"
                        );
                    });
            } catch (e) {
                console.log(e);
            }
        },

        onSearchLC(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/import/search-lc-list/${search}`)
                    .then((response) => {
                        this.lcList = response.data;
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
        setLCData() {
            this.fields.invoice_list = [];
            this.fields.bank = "";
            this.fields.bank_id = "";
            this.fields.hr_unit = "";
            this.invoice_list = [];
            this.checkedInvoice = [];
            this.fields.bank = "";
            this.fields.days = "";
            this.fields.mix_period = "";
            if (this.lcList.length) {
                if (this.fields.btb_master_id) {

                    let btb_data = this.lcList.filter(
                        (item) =>
                            parseInt(item.id) ===
                            parseInt(this.fields.btb_master_id)
                    )[0];
                    this.fields.bank = btb_data.bank_name;
                    this.fields.bank_id = btb_data.bank_id;
                    this.fields.hr_unit = btb_data.hr_unit;
                    this.fields.days = btb_data.lc_period;
                    this.fields.mix_period = btb_data.supplier_period;
                    this.fields.from_date_id = btb_data.from_date_id;
                    this.fields.lc_type_name = btb_data.lc_type_name;
                    this.fields.from_date = btb_data.from_date;
                     if(this.cdBankAccounts.length === 1 && this.fields.acceptance_commission_accounts.length === 1)
                    {
                        this.fields.acceptance_commission_accounts[0].coa_id = this.cdBankAccounts[0].coa_id;
                        this.fields.acceptance_commission_accounts[0].type = this.cdBankAccounts[0].bat_id;
                    }
                    axios
                    .get(`/commercial/import/search-lc-invoice-list/${this.fields.btb_master_id}`)
                    .then((response) => {
                        this.invoice_list = response.data;
                        if(this.invoice_list.length > 0)
                        {
                            this.invoiceModal = true;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });

                }
            }

        },
        dueDate()
        {
            this.fields.due_date ='';
            this.fields.supplier_due_date ='';
            this.fields.actual_due_date = '';
            this.fields.actual_supplier_due_date = '';
            let from_date = null;
            if(Number(this.fields.from_date_id) == 3)//Delivery Date
            {
                from_date = this.fields.delivery_date;
                this.fields.actual_due_date = moment(this.fields.delivery_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.delivery_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }else if(Number(this.fields.from_date_id) == 9)//At Sight
            {
                from_date = this.fields.bill_ex_rec_date;
                this.fields.actual_due_date = moment(this.fields.bill_ex_rec_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.bill_ex_rec_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }else if([2,6,7,10].includes(Number(this.fields.from_date_id)))
            {
                from_date = this.fields.bl_date;
                this.fields.actual_due_date = moment(this.fields.bl_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.bl_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }else if(Number(this.fields.from_date_id) == 8)//Negotiation Date
            {
                from_date = this.fields.negotiation_date;
                this.fields.actual_due_date = moment(this.fields.negotiation_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.negotiation_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }else{
                from_date = this.fields.acceptance_date;
                this.fields.actual_due_date = moment(this.fields.acceptance_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
                this.fields.due_date = moment(this.fields.acceptance_date).add(parseInt(this.fields.days), 'd').format('YYYY-MM-DD');
            }

            if(this.fields.due_date)
            {
                this.fields.actual_supplier_due_date = moment(from_date).add(parseInt(this.fields.from_date_id ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
                this.fields.supplier_due_date = moment(from_date).add(parseInt(this.fields.from_date_id ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
            }

        },
        // supplierDueDate()
        // {
        //     if(this.fields.due_date)
        //     {
        //         this.fields.supplier_due_date = moment(this.fields.acceptance_date).add(parseInt(this.fields.from_date_id ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
        //         // this.fields.supplier_due_date = moment(this.fields.due_date).subtract(parseInt(this.fields.mix_period ? this.fields.mix_period : 0), 'd').format('YYYY-MM-DD');
        //     }
        // },
        checkAll(){
            this.isCheckAll = !this.isCheckAll;
            this.checkedInvoice = [];
            if(this.isCheckAll && this.invoice_list.length > 0){ // Check all
                Object.values(this.invoice_list).forEach((item) => {
                    if(!item.status)
                    {
                        this.checkedInvoice.push(item.id);
                    }
                });
            }
        },
        updateCheckAll(){
            console.log(this.checkedInvoice.length,this.fields.invoice_list.length);
            if(this.checkedInvoice.length == this.invoice_list.length){

                this.isCheckAll = true;
            }else{
                this.isCheckAll = false;
            }
        },
        confirmSelectedInvoice()
        {
            if (this.checkedInvoice.length > 0) {
                this.fields.invoice_list = [];
                let invoices = [];
                this.fields.value = 0;
                let value = 0;
                Object.values(this.checkedInvoice).forEach((item) => {
                    let invoice = this.invoice_list.filter((bill) => {
                        return parseInt(bill.id) == parseInt(item);
                    })[0];
                    value += parseFloat(invoice.value);
                    invoices.push(invoice);
                });
                if(Number(this.fields.from_date_id) == 3)
                {
                    if(invoices.some(inv => !inv.delivery))
                    {
                        $.notify("Delivery date is missing","error");
                        return;
                    }
                    this.fields.delivery_date = invoices[invoices.length-1].delivery;
                }
                if([2,6,7,10].includes(Number(this.fields.from_date_id)))
                {
                    if(invoices.some(inv => !inv.bl_date))
                    {
                        $.notify("B/L date is missing","error");
                        return;
                    }
                    this.fields.bl_date = invoices[invoices.length-1].bl_date;
                }

                this.fields.invoice_list = invoices;
                

                this.fields.value = value.toFixed(2);
                this.fields.acceptance_date = [1,9].includes(parseInt(this.fields.from_date_id)) ? '' : this.fields.invoice_list.slice(-1)[0].bl_date;
                if(this.fields.acceptance_date)
                {
                    this.dueDate();
                }

                this.invoiceModal = false;
            } else {
                this.fields.invoice_list = [];
                $.notify("Please checked at least one B/L!", "error");
            }
        },
        removeInvoice(index) {
             const checked_inv_array_index = this.checkedInvoice.indexOf(
                this.fields.invoice_list[index].id
            );
            if (checked_inv_array_index > -1) {
                // only splice array when item is found
                this.checkedInvoice.splice(checked_inv_array_index, 1); // 2nd parameter means remove one item only
                this.fields.invoice_list.splice(index, 1);
            }
        },
        setType(data)
        {
            this.inputPaymentBillField.dad_erq = data.value;
        },
        get_bill_payment(item, index) {
            this.saveBtnDisable = this.saveBtnLoading = false;
            this.inputPaymentBillField =  {
                id: item.id,
                bank_bill_no:item.bank_bill_no,
                date: item.dad_date ? item.dad_date : null,
                exchange_rate:item.exchange_rate,
                days_of_int: item.days_of_int ? item.days_of_int : parseInt(item.days),
                interest_rate: item.interest_rate ? item.interest_rate : 0,
                interest_amount: item.interest_amount ? item.interest_amount : 0,
                value:item.value,
                dad_amount: item.dad_amount ? item.dad_amount : 0,
                index:index,
                currency_id: item.currency_id ? item.currency_id : 1,
                dad_status:item.dad_status ? parseInt(item.dad_status) : 0,
                dad_erq:item.dad_erq ? parseInt(item.dad_erq) : 3,
                unit_id:item.hr_unit,
                bank_id:item.bank_id,
                lc_number:item.lc_number,
                bank_name:item.bank_name,
                bl_no:item.bl_no,
                sup_name:item.sup_name,
                reimbursement_charge:item.reimbursement_charge ?? null,
                accounts: item.accounts ? JSON.parse(item.accounts) : [{coa_id:null,dad_amount:null,interest_include:false,type:null}]
            };
            this.bill_payment_dialog = true;
        },
        dadAmountCalculation()
        {
            this.inputPaymentBillField.interest_rate = this.inputPaymentBillField.interest_rate ? parseFloat(this.inputPaymentBillField.interest_rate) : 0;
            this.inputPaymentBillField.interest_amount = (((parseFloat(this.inputPaymentBillField.value) * parseInt(this.inputPaymentBillField.days_of_int) * this.inputPaymentBillField.interest_rate)/360)/100).toFixed(2);
            this.inputPaymentBillField.dad_amount = (parseFloat(this.inputPaymentBillField.value) + parseFloat(this.inputPaymentBillField.interest_amount)).toFixed(2);
        },
        sumTotal()
        {
            this.inputPaymentBillField.dad_amount = parseFloat(this.inputPaymentBillField.value||0) + parseFloat(this.inputPaymentBillField.interest_amount||0);
        },
        billPaymentStore() {
            if(this.saveBtnDisable)
            {
                return;
            }

            if(this.inputPaymentBillField.accounts.filter(acc => !acc.coa_id).length > 0)
            {
                $.notify('Please select bank account','error');
                return;
            }
            if(this.inputPaymentBillField.accounts.reduce((total,{dad_amount}) => parseFloat(total) + parseFloat(dad_amount||0),0) == 0)
            {
                $.notify('Please enter amount','error');
                return;
            }
            if(parseFloat(this.inputPaymentBillField.interest_amount) > 0 && this.inputPaymentBillField.accounts.filter(acc => acc.interest_include).length === 0)
            {
                $.notify('Please select which account included the interest amount','error');
                return;
            }

            if(this.inputPaymentBillField.accounts.map(account => account.coa_id)
            .some((coa_id, index, array) => array.indexOf(coa_id) !== index))
            {
                $.notify("Duplicate account selected",'error');
                    return;
            }

            if(this.inputPaymentBillField.date)
            {
                this.saveBtnDisable = this.saveBtnLoading = true;
                axios
                    .post(
                        "/commercial/import/bill_payment_store",
                        this.inputPaymentBillField
                    )
                    .then((res) => {
                        this.saveBtnDisable = this.saveBtnLoading = false;
                        $.notify(res.data.message, res.data.type);
                        if (res.data.type === "success") {
                            this.getListData();
                            this.bill_payment_dialog = false;
                        }
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            }else{
                $.notify('Date is requried!', 'error');
            }


        },
        addNewLine(invoices) {
            let parts = invoices.split(',').map(p => p.trim());
            let threshold = 2;

            return parts.reduce((acc, cur, index) => {
                acc += cur;

                // add <br> after every threshold items (except last)
                if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                    acc += '<br>';
                } 
                // otherwise add comma if not last element
                else if (index !== parts.length - 1) {
                    acc += ', ';
                }

                return acc;
            }, '');
        }

    },
};
</script>

<style scoped>
.vs__dropdown-menu {
    overflow: visible;
    z-index: 2000;
    position: relative;
}

.select-data .vs__selected-options {
    white-space: nowrap;
    flex-wrap: nowrap;
    overflow: hidden;
}
.consignment-pi-table {
    padding-top: 15px;
    padding-left: 15px;
    padding-right: 15px;
}
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Firefox */
input[type="number"] {
    -moz-appearance: textfield;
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
    width: 100%;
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
}
#amendment_section td {
    vertical-align: middle !important;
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
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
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
.table-container {
    width: 100%;
    height: 550px;
    overflow-x: scroll;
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
</style>

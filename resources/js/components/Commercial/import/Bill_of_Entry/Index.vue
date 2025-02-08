<template>
    <div class="panel panel-info">
        <div class="row">
            <div class="col-md-12">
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
                                            <div class="col-6"><button class="btn btn-sm btn-default" type="button" @click="clearColumnHide">Uncheck All</button></div>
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
                                                        <template v-if="column.orderable && index == 1">
                                                            <input type="text" name="filter" id="file_no" v-model.lazy="options.filter.file_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 2">
                                                            <input type="text" name="filter" id="lc_number" v-model.lazy="options.filter.lc_number" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 3">
                                                            <input type="text" name="filter" id="bl_no" v-model.lazy="options.filter.bl_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 4">
                                                            <v-select
                                                                :options="attributes.suppliers"
                                                                label="name"
                                                                :placeholder="column.title"
                                                                class="table-select text-custom"
                                                                            :reduce="(sup) => sup.id"
                                                                v-model="options.filter.supplier_id"
                                                            ></v-select>
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 5">
                                                            <input type="text" name="filter" id="pkg_value" v-model.lazy="options.filter.pkg_value" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 7">
                                                            <v-select
                                                                :options="attributes.shipmodes"
                                                                label="name"
                                                                :placeholder="column.title"
                                                                class="table-select text-custom"
                                                                            :reduce="(sup) => sup.id"
                                                                v-model="options.filter.shipping_mode_id"
                                                            ></v-select>
                                                        </template>
                                                        <template v-else-if="column.orderable && index == 8">
                                                            <input type="text" name="filter" id="entry_no" v-model.lazy="options.filter.entry_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else>
                                                            {{ column.title }}

                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" >
                                                    <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'supplier'">
                                                                {{ attributes.suppliers.find(sup => parseInt(sup.id) === parseInt(row.mr_supplier_id))?.name }}
                                                            </template>
                                                            <template v-else-if="column.key === 'shipping_mode'">
                                                                {{ attributes.shipmodes.find(s => parseInt(s.id) === parseInt(row.ship_mode_id))?.name }}
                                                            </template>
                                                            <template v-else-if="column.key === 'entry_date'">
                                                                {{ dateFormat(row.entry_date) }}
                                                            </template>
                                                            <template v-else-if="column.key === 'control_bank_sub_date'">
                                                                {{ dateFormat(row.control_bank_sub_date) }}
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
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="formData(row)">
                                                                        <i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                                    </a>

                                                                    <a v-if="row.bill_id" type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print" @click="viewData(row)">
                                                                        <i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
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

                <!-- Model View Start -->
                <div
                    id="splTrack-modal"
                    v-if="billEntryModal"
                    tabindex="-1"
                    role="dialog"
                    aria-labelledby="sizeLabel"
                    class="modal fade show"
                    style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
                    aria-modal="true"
                >
                    <div role="document" class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title text-primary">Bill Of Entry</h4>
                            </div>
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 0px 15px;">
                                    <div class="container">
                                        <div class="row pt-3">
                                            <div class="col-md-6">
                                                <div class="form-group m-0 has-required has-float-label">
                                                    <input type="text" id="entry_no" class="form-control" v-model="fields.entry_no" autocomplete="off" required />
                                                    <label for="entry_no">Bill Of Entry</label>
                                                    <small v-if="errors.entry_no" class="text-danger">{{ errors.entry_no[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group m-0 has-required has-float-label">
                                                    <input type="date" id="entry_date" class="form-control" v-model="fields.entry_date" autocomplete="off" required />
                                                    <label for="entry_date">Bill Of Entry Date </label>
                                                    <small v-if="errors.entry_date" class="text-danger">{{ errors.entry_date[0] }}</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group m-0 has-float-label">
                                                    <input type="text" id="bond" class="form-control" v-model="fields.bond" autocomplete="off" />
                                                    <label for="bond">Bond</label>
                                                    <!-- <small v-if="errors.bond" class="text-danger">{{ errors.bond[0] }}</small> -->
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group m-0 has-float-label">
                                                    <input type="date" id="bond_date" class="form-control" v-model="fields.bond_date" autocomplete="off" />
                                                    <label for="bond_date">Bond Date</label>
                                                    <!-- <small v-if="errors.bond_date" class="text-danger">{{ errors.bond_date[0] }}</small> -->
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group m-0 has-float-label">
                                                    <input type="date" id="trip_rcv_date" class="form-control" v-model="fields.trip_rcv_date" autocomplete="off" />
                                                    <label for="trip_rcv_date">Bill Of Entry Trip Receive Date</label>
                                                    <!-- <small v-if="errors.trip_rcv_date" class="text-danger">{{ errors.trip_rcv_date[0] }}</small> -->
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group m-0 has-float-label">
                                                    <input type="date" id="control_bank_sub_date" class="form-control" v-model="fields.control_bank_sub_date" autocomplete="off" />
                                                    <label for="control_bank_sub_date">Bill Of Entry Bank Sub Date</label>
                                                    <!-- <small v-if="errors.control_bank_sub_date" class="text-danger">{{ errors.control_bank_sub_date[0] }}</small> -->
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group m-0 has-float-label">
                                                    <input type="text" id="duty_amount" class="form-control text-right" v-model="fields.duty_amount" autocomplete="off" required />
                                                    <label for="duty_amount">Duty Amount Tk</label>
                                                    <!-- <small v-if="errors.duty_amount" class="text-danger">{{ errors.duty_amount[0] }}</small> -->
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group m-0 has-float-label">
                                                    <input type="text" id="hs_code" class="form-control" v-model="fields.hs_code" autocomplete="off" required />
                                                    <label for="hs_code">HS CODE</label>
                                                    <!-- <small v-if="errors.hs_code" class="text-danger">{{ errors.hs_code[0] }}</small> -->
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group m-0 has-float-label">
                                                    <input type="text" id="assesment_value" class="form-control text-right" v-model="fields.assesment_value" autocomplete="off" required />
                                                    <label for="assesment_value">Assesment Value</label>
                                                    <!-- <small v-if="errors.assesment_value" class="text-danger">{{ errors.assesment_value[0] }}</small> -->
                                                </div>
                                            </div>
                                        </div>
                                        <template v-if="piNDutyInfo">
                                            <div class="row mt-2 mb-2" style="border: 1px solid #efefef;" v-for="(pi, p) in piNDutyInfo" :key="p">
                                                <div class="col-md-12">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <th colspan="4">ITEM: {{ pi.item_name }}</th>
                                                        </tr>
                                                        <tr>
                                                            <td class="p-2">
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="text" id="dec_unit_price" class="form-control text-right" v-model="pi.dec_unit_price" autocomplete="off" required />
                                                                    <label for="dec_unit_price">Dec Unit Price</label>
                                                                </div>
                                                            </td>
                                                            <td class="p-2">
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="text" id="dec_unit_price" class="form-control text-right" v-model="pi.ass_unit_price" autocomplete="off" required />
                                                                    <label for="dec_unit_price">Ass Unit Price</label>
                                                                </div>
                                                            </td>
                                                            <td class="p-2">
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="text" id="adjustment" class="form-control text-right" v-model="pi.adjustment" autocomplete="off" required />
                                                                    <label for="adjustment">Adjustment</label>
                                                                </div>
                                                            </td>
                                                            <td class="p-2">
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="text" id="ass_value" class="form-control text-right" v-model="pi.ass_value" autocomplete="off" required />
                                                                    <label for="ass_value">Ass Value</label>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Item Taxes</th>
                                                            <th>Tax Base</th>
                                                            <th>Rate</th>
                                                            <th>Amount</th>
                                                        </tr>
                                                        <tr :key="`${p}_1`">
                                                            <td>Custom Duty (CD)</td>
                                                            <td>{{ pi.duties[0].base }}</td>
                                                            <td>
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="number" :id="`rate_${p}_1`" class="form-control text-right" v-model="pi.duties[0].rate" autocomplete="off" required />
                                                                    <label :for="`rate_${p}_1`">Rate</label>
                                                                </div>
                                                            </td>
                                                            <td>{{ pi.duties[0].amount }}</td>
                                                        </tr>
                                                        <tr :key="`${p}_2`">
                                                            <td>Regulatory Duty (RD)</td>
                                                            <td>{{ pi.duties[1].base }}</td>
                                                            <td>
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="number" :id="`rate_${p}_2`" class="form-control text-right" v-model="pi.duties[1].rate" autocomplete="off" required />
                                                                    <label :for="`rate_${p}_2`">Rate</label>
                                                                </div>
                                                            </td>
                                                            <td>{{ pi.duties[2].amount }}</td>
                                                        </tr>
                                                        <tr :key="`${p}_3`">
                                                            <td>Supplimentory Duty (SD)</td>
                                                            <td>{{ pi.duties[2].base }}</td>
                                                            <td>
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="number" :id="`rate_${p}_3`" class="form-control text-right" v-model="pi.duties[2].rate" autocomplete="off" required />
                                                                    <label :for="`rate_${p}_3`">Rate</label>
                                                                </div>
                                                            </td>
                                                            <td>{{ pi.duties[2].amount }}</td>
                                                        </tr>
                                                        <tr :key="`${p}_4`">
                                                            <td>Value Added Tax (VAT)</td>
                                                            <td>{{ pi.duties[3].base }}</td>
                                                            <td>
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="number" :id="`rate_${p}_4`" class="form-control text-right" v-model="pi.duties[3].rate" autocomplete="off" required />
                                                                    <label :for="`rate_${p}_4`">Rate</label>
                                                                </div>
                                                            </td>
                                                            <td>{{ pi.duties[3].amount }}</td>
                                                        </tr>
                                                        <tr :key="`${p}_5`">
                                                            <td>Advance Income Tax (AIT)</td>
                                                            <td>{{ pi.duties[4].base }}</td>
                                                            <td>
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="number" :id="`rate_${p}_5`" class="form-control text-right" v-model="pi.duties[4].rate" autocomplete="off" required />
                                                                    <label :for="`rate_${p}_5`">Rate</label>
                                                                </div>
                                                            </td>
                                                            <td>{{ pi.duties[4].amount }}</td>
                                                        </tr>
                                                        <tr :key="`${p}_6`">
                                                            <td>Advance Tax (AT)</td>
                                                            <td>{{ pi.duties[5].base }}</td>
                                                            <td>
                                                                <div class="form-group m-0 has-float-label mt-2">
                                                                    <input type="number" :id="`rate_${p}_6`" class="form-control text-right" v-model="pi.duties[5].rate" autocomplete="off" required />
                                                                    <label :for="`rate_${p}_6`">Rate</label>
                                                                </div>
                                                            </td>
                                                            <td>{{ pi.duties[5].amount }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="container">
                                        <div class="row pt-3">
                                            <div class="form-group col-md-2 has-required has-float-label">
                                                <input type="text" id="file_no" class="form-control" v-model="file_no" autocomplete="off" readonly />
                                                <label for="file_no">File No.</label>
                                            </div>
                                            <div class="form-group col-md-4 has-required has-float-label">
                                                <input type="text" id="lc_no" class="form-control" v-model="lc_no" autocomplete="off" readonly />
                                                <label for="lc_no">L/C No.</label>
                                            </div>
                                            <div class="form-group col-md-3 has-required has-float-label">
                                                <input type="text" id="sup_name" class="form-control" v-model="sup_name" autocomplete="off" readonly />
                                                <label for="sup_name">Supplier</label>
                                            </div>
                                            <div class="form-group col-md-3 has-required has-float-label">
                                                <input type="text" id="value" class="form-control text-right" v-model="value" autocomplete="off" readonly />
                                                <label for="value">Value</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="billEntryModal = false">Close</button>
                                    <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()" :disabled="btn_loader">
                                        <i class="fa fa-save" v-if="!btn_loader"></i>
                                        <i class="fa fa-spinner fa-spin" v-else></i>
                                        {{ fields.id ? 'Update' : 'Save' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div
                    id="splTrack-modal"
                    v-if="billEntryModalView"
                    tabindex="-1"
                    role="dialog"
                    aria-labelledby="sizeLabel"
                    class="modal fade show"
                    style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
                    aria-modal="true"
                >
                    <div role="document" class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title text-primary">Bill Of Entry Details</h4>
                                <button type="button" class="btn btn-sm btn-primary hidden-print" @click="printReport()" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="font-size: 14px;">
                                    <i class="las la-print"></i>
                                </button>
                            </div>
                            <form id="sampleModal">
                                <div class="modal-body" style="padding: 0px 15px;">
                                    <div class="container" id="printArea" style="width: 100%;">
                                        <div class="row pt-3" style="width: 100%;">
                                            <table class="table table-borderless show-print d-none" style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align: center;"><h3 style="margin: 0 auto; font-weight: bold;">Bill Of Entry</h3></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br />
                                            <table class="table table-bordered" style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td style="text-align: center;"><b>File No.</b></td>
                                                        <td style="text-align: center;"><b>L/C No.</b></td>
                                                        <td style="text-align: center;"><b>Supplier</b></td>
                                                        <td style="text-align: center;"><b>Value</b></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="text-align: center;">{{ file_no }}</td>
                                                        <td style="text-align: center;">{{ lc_no }}</td>
                                                        <td style="text-align: center;">{{ sup_name }}</td>
                                                        <td style="text-align: right;">{{ parseFloat(value).toFixed(2) }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br />
                                            <table class="table table-bordered" style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td width="50%"><b>Bill Of Entry</b></td>
                                                        <td width="50%">{{ fields.entry_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Bill Of Entry Date</b></td>
                                                        <td>{{ fields.entry_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Bond</b></td>
                                                        <td>{{ fields.bond }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Bond Date</b></td>
                                                        <td>{{ fields.bond_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>B.E. Trip Rcv. Date</b></td>
                                                        <td>{{ fields.trip_rcv_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>B.E. Control Copy Rcv. Date</b></td>
                                                        <td>{{ fields.control_copy_rcv_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>B.E. Control Bank Sub Date</b></td>
                                                        <td>{{ fields.control_bank_sub_date }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Duty Amount Tk</b></td>
                                                        <td>{{ parseFloat(fields.duty_amount).toFixed(2) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>HS CODE</b></td>
                                                        <td>{{ fields.hs_code }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Assesment Value</b></td>
                                                        <td>{{ parseFloat(fields.assesment_value).toFixed(2) }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="billEntryModalView = false">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Model View End -->
                </div>
                <!-- </div> -->
            </div>
        </div>
        <!-- /.page-content -->
    </div>
</template>

<script>
import { http } from '@/http';
    export default {
        name: "Bill_Of_Entry_List",
        data() {
            return {
                btn_loader: false,
                filterLCNumberInput: "",
                filteFileNoInput: "",
                filterSupplierNameInput: "",
                billEntryModal: false,
                billEntryModalView: false,
                BillOfEntryReport: false,
                search: "",
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                showPerPage: [15, 25, 50, 100, "All"],
                dataUrl: window.location.origin + "/commercial/import/bill-of-entry-list",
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
                            title: "File No.",
                            type: "text",
                            key: "file_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "L/C No.",
                            type: "text",
                            key: "lc_number",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "BL No.",
                            type: "text",
                            key: "bl_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Supplier",
                            type: "text",
                            key: "supplier",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Value $",
                            type: "text",
                            key: "pkg_value",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Package",
                            type: "text",
                            key: "package",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },

                        {
                            title: "Ship Mode",
                            type: "text",
                            key: "shipping_mode",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Entry No.",
                            type: "text",
                            key: "entry_no",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Entry Date",
                            type: "text",
                            key: "entry_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "Bank Sub Date",
                            type: "text",
                            key: "control_bank_sub_date",
                            isVisible: true,
                            orderable: true,
                            textAlign: "center",
                        },
                        {
                            title: "HS Code",
                            type: "text",
                            key: "hs_code",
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
                        file_no: "",
                        lc_number: "",
                        bl_no: "",
                        pkg_value: "",
                        supplier_id: "",
                        shipping_mode_id: "",
                        entry_no: "",
                    },
                },
                tableData: [],
                fields: {
                    id: "",
                    import_master_id: "",
                    entry_no: "",
                    entry_date: "",
                    bond: "",
                    bond_date: "",
                    trip_rcv_date: "",
                    control_copy_rcv_date: "",
                    control_bank_sub_date: "",
                    duty_amount: "",
                    hs_code: "",
                    assesment_value: "",
                },
                file_no: "",
                lc_no: "",
                sup_name: "",
                value: "",
                errors: {},
                editIndex: "",
                chemicalBillOfEntry: false,
                piNDutyInfo: null,
            };
        },

        props: ["attributes"],

        watch: {
            "options.request.per_page": function () {
                this.getListData();
            },
            "options.request.search": function () {
                this.getListData();
            },
            "options.filter.file_no": function () {
                this.getListData();
            },
            "options.filter.lc_number": function () {
                this.getListData();
            },
            "options.filter.bl_no": function () {
                this.getListData();
            },
            "options.filter.pkg_value": function () {
                this.getListData();
            },
            "options.filter.entry_no": function () {
                this.getListData();
            },
            "options.filter.supplier_id": function () {
                this.getListData();
            },
            "options.filter.shipping_mode_id": function () {
                this.getListData();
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
            //   this.tableData = this.attributes.bill_entry;
            this.fields.entry_date = this.attributes.entry_date;
            this.editIndex = "";
        },
        computed: { },
        methods: {
            dateFormat(date)
            {
                return date ? moment(date).format('DD-MMM-YYYY') : null;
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
            clearColumnHide() {
                this.options.columns.map((item) => {
                    if (item.title == "SL" || item.title == "Action") {
                    } else {
                        return (item.isVisible = false);
                    }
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

            filterLCNumber(item) {
                return item.lc_number?.toLowerCase().includes(this.filterLCNumberInput.toLowerCase());
            },
            filterFileNo(item) {
                return item.file_no?.toLowerCase().includes(this.filteFileNoInput.toLowerCase());
            },
            filterSupplierName(item) {
                return item.sup_name?.toLowerCase().includes(this.filterSupplierNameInput.toLowerCase());
            },
            formData(item) {
                this.chemicalBillOfEntry = false;
                console.log(item);
                if (item.is_chemical == '1') {
                    this.chemicalBillOfEntry = true;

                    http.get(`/commercial/import/bill-of-entry/${item.id}/get-pi-n-duty-info`)
                        .then(res => {
                            this.piNDutyInfo = res.data.data;
                        })
                        .catch(err => {
                            console.log(err)
                        })
                }
                (this.fields = {
                    id: "",
                    import_master_id: "",
                    entry_no: "",
                    entry_date: this.attributes.entry_date,
                    bond: "",
                    bond_date: "",
                    trip_rcv_date: "",
                    control_copy_rcv_date: "",
                    control_bank_sub_date: "",
                    duty_amount: "",
                    hs_code: "",
                    assesment_value: "",
                }),
                    (this.errors = {});
                this.file_no = item.file_no;
                this.lc_no = item.lc_number;
                this.sup_name = this.attributes.suppliers.find(sup => parseInt(sup.id) === parseInt(item.mr_supplier_id))?.name;
                this.value = item.value;
                this.fields.import_master_id = item.id;
                axios
                    .get(`/commercial/import/bill-of-entry/${item.id}/data`)
                    .then((response) => {
                        if (response.data.status == true) {
                            const data = response.data.value;
                            this.fields.id = data.id;
                            this.fields.entry_no = data.entry_no;
                            this.fields.entry_date = data.entry_date;
                            this.fields.bond = data.bond;
                            this.fields.bond_date = data.bond_date;
                            this.fields.trip_rcv_date = data.trip_rcv_date;
                            this.fields.control_copy_rcv_date = data.control_copy_rcv_date;
                            this.fields.control_bank_sub_date = data.control_bank_sub_date;
                            this.fields.duty_amount = data.duty_amount;
                            this.fields.hs_code = data.hs_code;
                            this.fields.assesment_value = data.assesment_value;
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });

                this.billEntryModal = true;
            },
            viewData(item) {
                (this.fields = {
                    id: "",
                    import_master_id: "",
                    entry_no: "",
                    entry_date: this.attributes.entry_date,
                    bond: "",
                    bond_date: "",
                    trip_rcv_date: "",
                    control_copy_rcv_date: "",
                    control_bank_sub_date: "",
                    duty_amount: "",
                    hs_code: "",
                    assesment_value: "",
                }),
                    axios
                        .get(`/commercial/import/bill-of-entry/${item.id}/data`)
                        .then((response) => {
                            if (response.data.status == true) {
                                this.file_no = item.file_no;
                                this.lc_no = item.lc_number;
                                this.sup_name = this.attributes.suppliers.find(sup => parseInt(sup.id) === parseInt(item.mr_supplier_id))?.name;
                                this.value = item.value;
                                this.fields.import_master_id = item.id;
                                const data = response.data.value;
                                this.fields.id = data.id;
                                this.fields.entry_no = data.entry_no;
                                this.fields.entry_date = data.entry_date;
                                this.fields.bond = data.bond;
                                this.fields.bond_date = data.bond_date;
                                this.fields.trip_rcv_date = data.trip_rcv_date;
                                this.fields.control_copy_rcv_date = data.control_copy_rcv_date;
                                this.fields.control_bank_sub_date = data.control_copy_rcv_date;
                                this.fields.duty_amount = data.duty_amount;
                                this.fields.hs_code = data.hs_code;
                                this.fields.assesment_value = data.assesment_value;
                                this.billEntryModalView = true;
                            } else {
                                $.notify("No Data Found", "error");
                            }
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        });
            },
            save() {
                this.btn_loader = true;
                try {
                    axios.post("/commercial/import/bill-of-entry/store", this.fields).then((response) => {
                        if (response.data.status === true) {
                            this.getListData();
                            this.billEntryModal = false;
                        } else {
                            console.log(response.data.errors);
                            this.errors = response.data.errors;
                        }
                        $.notify(response.data.message, response.data.status === true ? "success" : "error");
                        this.btn_loader = false;
                    });
                } catch (e) {
                    // console.log('ERROR');
                    console.log(e);
                }
            },
            billOfEntryReport() {
                this.BillOfEntryReport = true;
            },
            printReport() {
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [
                        // base_url + "/assets/css/bootstrap-5-2-0.css",
                        base_url + "/assets/css/print/commercial/export-invoice.css",
                    ],
                });
                print.render(document.getElementById("printArea"));
            },
            printBillOfEntryReport() {
                var base_url = window.location.origin;
                // console.log(base_url + "/assets/css/your.css");
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/commercial/bill-entry-report.css"],
                });
                print.render(document.getElementById("printArea"));
            },
            rowClass(cellData) {
                if (cellData.control_bank_sub_date != null) {
                    return "Bill_control_bank_sub_date";
                }
            },
        },
    };
</script>

<style scoped>
    .Bill_control_bank_sub_date {
        background-color: #ceebee;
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
        position: static;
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

</style>

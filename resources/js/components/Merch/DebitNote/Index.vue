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
                                                        <v-select
                                                            :options="attributes.units"
                                                            label="hr_unit_short_name"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom"
                                                                        :reduce="(unit) => unit.hr_unit_id"

                                                            v-model="options.filter.unit_id"
                                                        ></v-select>
                                                    </template>
                                                    <template v-else-if="column.orderable && index == 2">
                                                        <input type="text" name="filter" id="filter_debit_note_no" v-model="options.filter.debit_note_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />

                                                    </template>
                                                    <template v-else-if="column.orderable && index == 3">
                                                        <v-select
                                                            :options="Object.values(attributes.buyers)"
                                                            label="b_name"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom"
                                                                        :reduce="(b) => b.b_id"
                                                            v-model="options.filter.buyer_id"
                                                        ></v-select>
                                                    </template>
                                                    <template v-else-if="column.orderable && index == 4">
                                                        <v-select
                                                            :options="Object.values(attributes.banks)"
                                                            label="bank_name"
                                                            :placeholder="column.title"
                                                            class="table-select text-custom"
                                                                        :reduce="(b) => b.id"
                                                            v-model="options.filter.bank_id"
                                                        ></v-select>
                                                    </template>
                                                    <template v-else-if="column.orderable && index == 5">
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
                                                    <template v-else-if="column.orderable && index == 6">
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
                                                                            <input type="date" id="from" name="from" v-model="options.filter.from_rcv_date">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row my-2">
                                                                        <div class="col-md-3">
                                                                            <label for="to" class="text-dark" style="font-weight: bold;">To:</label>
                                                                        </div>
                                                                        <div class="col-md-9 text-right">
                                                                            <input type="date" id="to" name="to" v-model="options.filter.to_rcv_date">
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
                                                :key="row_index">
                                                <td :style="`text-align:${column.textAlign}`"
                                                    v-for="(column, column_index) in options.columns"
                                                    :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(row_index) + parseInt(1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'unit_name'">
                                                            {{ row.unit_id ? attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(row.unit_id)).hr_unit_short_name : null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'b_name'">
                                                            {{ row.buyer_id ? Object.values(attributes.buyers).find(b => parseInt(b.b_id) === parseInt(row.buyer_id)).b_name : 'N/A' }}
                                                        </template>
                                                        <template v-else-if="column.key === 'lien_bank'">
                                                            {{ row.lien_bank_id ? Object.values(attributes.banks).find(b => parseInt(b.id) === parseInt(row.lien_bank_id)).bank_name : 'N/A' }}
                                                        </template>
                                                        <template v-else-if="column.key === 'total_qty'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.total_qty) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'total_fob'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.total_fob) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'total_value'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.total_value) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'debit_note_date'">
                                                            {{ dateFormat(row.debit_note_date) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'payment_rcv_date'">
                                                            {{ dateFormat(row.payment_rcv_date) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'status'">
                                                            <span class="badge badge-success" v-if="parseInt(row.status) === 1">Sent</span>
                                                            <span class="badge badge-warning" v-else>Pending</span>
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
                                                                <a  v-if="parseInt(row.status) !== 1" type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="sendItem(row)"><i
                                                                        class="ace-icon fa fa-paper-plane text-success bigger-120"></i>
                                                                    <span class="text-black">Send</span>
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



        <!-- Start :: Debit Note Entry Form Modal -->
        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header text-left">
                        <div class="col-md-5 d-flex">
                            <a class="view prev_btn-job" @click="dialog = false" title="Hide Modal">
                                <i class="las la-chevron-right" style="border: 1px solid #ffffff;"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize"
                                id="modal-title-right">{{ modalTitle }}</h5>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid pt-3" style="padding-bottom: 100px;">
                            <div class="row"  style="display: grid;grid-template-columns: repeat(5, 1fr);">
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.unit_id"
                                            :options="Object.values(attributes.units)" label="hr_unit_short_name"
                                            :reduce="(unit) => unit.hr_unit_id" id="unit_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="unit_id">Unit</label>
                                        <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3"  style="position:relative;">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.debit_note_no"  :disabled="fields.id ? true : false" class="form-control" id="reference_code">
                                        <label for="reference_code">Debit Note No</label>
                                        <small v-if="errors.debit_note_no" class="text-danger">{{ errors.debit_note_no[0] }}</small>
                                    </div>
                                    <i class="fa fa-refresh generatebtn" @click="generateDebitNoteNo" v-if="!fields.id"></i>
                                </div>

                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.buyer_id"
                                            :options="Object.values(attributes.buyers)"
                                            label="b_name" :reduce="(b) => b.b_id" id="buyer_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="buyer_id">Buyer</label>
                                        <small v-if="errors.buyer_id" class="text-danger">{{ errors.buyer_id[0] }}</small>
                                    </div>
                                </div>

                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.debit_note_date" class="form-control"
                                             id="debit_note_date">
                                        <label for="debit_note_date">Date</label>
                                        <small v-if="errors.debit_note_date"
                                            class="text-danger">{{ errors.debit_note_date[0] }}</small>
                                    </div>
                                </div>

                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.lien_bank_id"
                                            :options="Object.values(attributes.banks)"
                                            label="bank_name" :reduce="(b) => b.id" id="bank_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="bank_id">Bank</label>
                                        <small v-if="errors.bank_id" class="text-danger">{{ errors.bank_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.lien_bank_branch_id"
                                            :options="fields.lien_bank_id ? attributes.bank_branches.filter(b => parseInt(b.bank_id) === parseInt(fields.lien_bank_id)) : []"
                                            label="branch_name" :reduce="(b) => b.id" id="bank_branch_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="bank_branch_id">Bank Branch</label>
                                        <small v-if="errors.bank_branch_id" class="text-danger">{{ errors.bank_branch_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.payment_rcv_date" class="form-control"
                                             id="payment_rcv_date">
                                        <label for="payment_rcv_date">Payment Receive Date</label>
                                        <small v-if="errors.payment_rcv_date"
                                            class="text-danger">{{ errors.payment_rcv_date[0] }}</small>
                                    </div>
                                </div>


                            </div>
                            <div class="row">

                                <div class="col-md-12 table-responsive" style="max-height: calc(100vh - 250px);">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="bg-primary sticky-head">
                                                <th class="text-center">SL</th>
                                                <th class="text-center">Sample Shipment No.</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Quantity</th>
                                                <!-- <th class="text-center" style="width:100px;">FOB</th> -->
                                                <th class="text-center">Value ($)</th>
                                                <th class="text-center"><button class="btn btn-danger btn-sm" @click="removeAllSS()" title="Remove All"><i class="fa fa-trash"></i></button></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="fields.ss_list.length > 0">
                                                <tr v-for="(data,i) in fields.ss_list" :key="i">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-center">{{ data.ss_no }}</td>
                                                    <td class="text-center" style="white-space: nowrap;">{{ dateFormat(data.sample_date) }}</td>
                                                    <td class="text-center">{{ data.total_qty }}</td>
                                                    <!-- <td class="text-center">{{data.total_fob}}</td> -->
                                                    <td class="text-right">
                                                        {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.total_value) }}
                                                    </td>
                                                    <td class="text-center"><button class="btn btn-danger btn-sm" @click="removeSS(data,i)"><i class="fa fa-trash"></i></button></td>
                                                </tr>

                                            </template>
                                            <tr class="sticky-footer">
                                                    <td class="text-center"><button type="button" class="btn btn-warning btn-sm" @click="showOrderModal()"><i class="fa fa-th-list"></i></button></td>
                                                    <td colspan="2" class="text-right"><b>Total</b></td>
                                                    <td class="text-center"><b>{{ new Intl.NumberFormat('en-IN').format(fields.total_qty) }}</b></td>
                                                    <!-- <td class="text-center"></td> -->
                                                    <td class="text-right"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(fields.total_value) }}</b></td>
                                                    <td></td>
                                                </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2"
                            @click="dialog = false"><i class="las la-times"></i> Close</button>
                        <button type="button" class="btn btn-sm btn-primary" @click="fields.id ? update() : save()" :disabled="btnDisable"><i
                                v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i>
                            {{fields.id ? 'Update' : 'Save'}}</button>
                    </div>
                </div>
            </div>
        </div>
         <!-- End :: Debit Note Entry Form Modal -->

         <!-- Start :: Sample Shipment Selection Modal -->
         <div id="splTrack-modal" v-if="ssModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Order List</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-3 offset-md-3 my-3">
                                            <div class="form-group has-float-label">
                                                <input type="text" v-model="ss_no" class="form-control" id="ss_no" placeholder="Sample Shipment No">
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
                                                <th class="text-center">Sample Shipment No</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Quantity</th>
                                                <!-- <th class="text-center">FOB</th> -->
                                                <th class="text-center">Value ($)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="ssLoader">
                                                <tr><td colspan="6" class="text-center"><i class="fa fa-spin fa-spinner fa-3x text-primary"></i></td></tr>
                                            </template>

                                            <template v-else>
                                                <template v-if="SampleShipmentList.length > 0">
                                                    <tr v-for="(data,i) in SampleShipmentList" :key="i"  :style="selectedSSIds.includes(data.id) ? 'background:#ffd0d0;' : ''">
                                                        <td class="text-center">
                                                            <div class="custom-control custom-checkbox">
                                                                <input type="checkbox" class="custom-control-input" :id="`select_all_${data.id}`" @change="select_single_item()"
                                                                 v-model="selectedData" :value="data" :disabled="selectedSSIds.includes(data.id) ? true  : false">
                                                                <label class="custom-control-label" :for="`select_all_${data.id}`"></label>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">{{ data.ss_no }}</td>
                                                        <td class="text-center">{{ dateFormat(data.sample_date) }}</td>
                                                        <td class="text-center">{{ data.total_qty }}</td>
                                                        <!-- <td class="text-right">{{ data.total_fob }}</td> -->
                                                        <td class="text-right">{{ data.total_value }}</td>
                                                    </tr>
                                                </template>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #d7dbda;padding: 10px 30px;text-align: right;">
                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="ssModal = false">Close</button>
                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="addSample()">Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End ::Sample Shipment Selection Modal -->
        <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import ViewModal from './ViewModal.vue';
export default {
    name:'DebitNote',
    components:{
        ViewModal
    },
    data() {
        return {
            loader:false,
            btnLoader:false,
            btnDisable:false,
            dialog: false,
            viewModal: false,
            ssModal: false,
            ssLoader:false,
            ssData:[],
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
            status:[{key:'Open',value:0},{key:'Close',value:1}],
            editIndex:'',
            total_principle_amount:'',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/merch/debit-note-data",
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
                        title: "Unit",
                        type: "text",
                        key: 'unit_name',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Debit Note No",
                        type: "text",
                        key: 'debit_note_no',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: 'b_name',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Bank",
                        type: "text",
                        key: 'lien_bank',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Date",
                        type: "text",
                        key: "debit_note_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Payment Rcv. Date",
                        type: "text",
                        key: "payment_rcv_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Total Qty",
                        type: "text",
                        key: "total_qty",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    // {
                    //     title: "Total FOB",
                    //     type: "text",
                    //     key: "total_fob",
                    //     isVisible: true,
                    //     orderable: false,
                    //     textAlign:'right'
                    // },
                    {
                        title: "Total Value ($)",
                        type: "text",
                        key: "total_value",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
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
                    unit_id:'',
                    debit_note_no:'',
                    buyer_id:'',
                    from_date:'',
                    to_date:'',
                    bank_id:'',
                    from_rcv_date:'',
                    to_rcv_date:'',
                },
            },
            ss_no:'',
            search:{
                b_id:'',
                unit_id:''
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
        "options.filter.debit_note_no": function () {
                this.getListData();
            },
        "options.filter.unit_id": function () {
                this.getListData();
            },
        "options.filter.buyer_id": function () {
                this.getListData();
            },
        "options.filter.bank_id": function () {
                this.getListData();
            },

    },
    computed:{
        SampleShipmentList()
        {
            let ssList = this.ssData.length > 0 ? JSON.parse(JSON.stringify(this.ssData)) : [];
            if(this.ss_no)
            {
                ssList = ssList.filter(item => item.ss_no.includes(this.ss_no));
            }
            return ssList;
        },
        selectedSSIds()
        {
            return this.fields.ss_list.length > 0 ? this.fields.ss_list.map(ss => ss.id) : [];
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
                this.selectedData = this.ssData;
            }
        },
        select_single_item()
        {
            this.selectAll = this.selectedData.length === this.ssData.length ? true : false;
        },

        addSample()
        {
            const data = this.fields.ss_list.map(ss => parseInt(ss.id));
            Object.values(this.selectedData).forEach((item) => {
                console.log(data.includes(parseInt(item.id)));
                if(!data.includes(parseInt(item.id)))
                {
                    this.fields.ss_list.push(item);
                }
            });
            this.selectedData = [];
            this.ssData    = [];
            this.selectAll    = false;
            this.ssModal   = false;
            this.calculateTotal();
        },
        removeAllSS()
        {
            if(confirm('Are sure to remove all sample shipments?'))
            {
                this.fields.ss_list = [];
                this.calculateTotal();
            }
        },
        removeSS(data,index)
        {
            if(confirm(`Are sure to remove sample shipment ${data.ss_no}?`))
            {
                this.fields.ss_list.splice(index,1);
                this.calculateTotal();
            }
        },
        resetForm()
        {
            this.ssData = [];
            this.fields = {
                id:'',
                unit_id: '',
                debit_note_no: '',
                debit_note_date: '',
                buyer_id:'',
                lien_bank_id:'',
                lien_bank_branch_id:'',
                payment_rcv_date:'',
                total_qty:'',
                total_fob:'',
                total_value:'',
                ss_list:[]
            };
        },

        calculateTotal()
        {
            this.fields.total_qty = this.fields.ss_list.reduce((total,{total_qty}) => parseFloat(total) + parseFloat(total_qty||0),0);
            this.fields.total_fob = this.fields.ss_list.reduce((total,{total_fob}) => parseFloat(total) + parseFloat(total_fob||0),0);
            this.fields.total_value = this.fields.ss_list.reduce((total,{total_value}) => parseFloat(total) + parseFloat(total_value||0),0);
        },
        addNew()
        {
            this.resetForm();
            this.btnLoader=false;
            this.btnDisable=false;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Add Debit Note';
        },
        async save()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Unit is required','error');
            }
            if(!this.fields.debit_note_no)
            {
                flag = true;
                $.notify('Debit Note no is required','error');
            }
            if(!this.fields.buyer_id)
            {
                flag = true;
                $.notify('Buyer is required','error');
            }

            if(!this.fields.debit_note_date)
            {
                flag = true;
                $.notify('Date is required','error');
            }

            if(this.fields.ss_list.length === 0)
            {
                flag = true;
                $.notify('Please select order','error');
            }

            if(!flag)
            {
                this.errors = {};
                this.btnDisable = true;
                this.btnLoader = true;

                await axios.post('/merch/debit-note',this.fields)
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
            this.ssData = [];
            this.btnLoader=false;
            this.btnDisable=false;
            this.editIndex = index;
            this.fields = {...data,ss_list:[]};
            this.fields.unit_id = parseInt(data.unit_id);
            await axios.get(`/merch/debit-note/${this.fields.id}`)
            .then(res => {
                this.fields.ss_list = res.data.sample_shipments;
            })
            .catch(err=>{
                console.log(err);
            });
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Debit Note ${data.debit_note_no} Edit`;
        },
        async update()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Unit is required','error');
            }
            if(!this.fields.debit_note_no)
            {
                flag = true;
                $.notify('Contract no is required','error');
            }
            if(!this.fields.buyer_id)
            {
                flag = true;
                $.notify('Supplier is required','error');
            }

            if(!this.fields.debit_note_date)
            {
                flag = true;
                $.notify('Contract date is required','error');
            }

            if(this.fields.ss_list.length === 0)
            {
                flag = true;
                $.notify('Please select order','error');
            }

            if(!flag)
            {
                this.errors = {};
                this.btnDisable = true;
                this.btnLoader = true;

                await axios.patch(`/merch/debit-note/${this.fields.id}`,this.fields)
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

        async viewItem(data){
            this.viewData = {...data,ss_list:[]};
            this.viewData.unit_id = parseInt(data.unit_id);
            this.viewData.status = parseInt(data.status);
            await axios.get(`/merch/debit-note/${this.viewData.id}`)
            .then(res => {
                this.viewData.ss_list = res.data.sample_shipments;
            })
            .catch(err=>{
                console.log(err);
            });
            this.viewModal = true;
        },
        async sendItem(data){
            if(confirm(`Are you sure to send this ${data.debit_note_no}?`))
            {
                await axios.get(`/merch/debit-note-send/${data.id}`)
                .then(res => {
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }
        },


        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YYYY') : null;
        },

        resetOrder()
        {
            this.ssData = [];
            this.ss_no  = '';
        },
        generateDebitNoteNo()
        {
            if(this.fields.unit_id)
            {
                const length = 10;
                const currentDate = new Date();
                const year = currentDate.getFullYear().toString().slice(-2);
                const month = (currentDate.getMonth() + 1).toString().padStart(2, '0');
                const date = currentDate.getDate().toString().padStart(2, '0');

                const characters = '0123456789';
                let result = year + month + date;

                for (let i = result.length; i < length; i++) {
                    const randomIndex = Math.floor(Math.random() * characters.length);
                    result += characters.charAt(randomIndex);
                }
                this.fields.debit_note_no = (this.attributes.units.find(unit => parseInt(unit.hr_unit_id) === parseInt(this.fields.unit_id)).hr_unit_short_name).replace(/-/g, '')+'-DN-'+result;
            }else{
                $.notify("Please select unit","error");
            }

        },

        showOrderModal(){
            if(this.fields.unit_id && this.fields.buyer_id)
            {
                this.ssModal = true;
                this.resetOrder();
                this.search.unit_id = this.fields.unit_id;
                this.search.b_id = this.fields.buyer_id;
                this.ssLoader = true;
                axios.post(`/merch/debit-note-ss-list`,this.search)
                    .then((response) => {
                        this.ssData = response.data;
                        this.ssLoader = false;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }else{
                $.notify("Please select unit and buyer","error");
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
    background: #089bab;
    z-index: 999;
}
.sticky-footer{
    position:sticky;
    bottom:0;
    background: #089bab;
    color: white;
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

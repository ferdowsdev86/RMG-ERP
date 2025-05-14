<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-10">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2 text-right">
                                <button class="btn btn-primary btn-sm" @click="addTTpayment"><i class="las la-plus-circle"></i> Add New</button>
                                <!-- <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />

                                </div> -->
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
                                                        <template v-if="index == 1">
                                                            <v-select v-model="options.filter.unit_id"
                                                                :options="Object.values(attributes.units)"
                                                                label="hr_unit_short_name"
                                                                :reduce="(u) => u.hr_unit_id" id="hr_unit_short_name"
                                                                placeholder="Unit"
                                                                style="font-weight: normal;color: #758489;width: 120px;height: 39px;padding: 0;">
                                                            </v-select>
                                                        </template>
                                                        <template v-else-if="index == 2">
                                                            <input type="text" id="bank_name" v-model="options.filter.bank_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 3">
                                                            <input type="text" id="file_no" v-model="options.filter.file_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 4">
                                                            <input type="text" id="sup_name" v-model="options.filter.sup_name" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 5">
                                                            <input type="text" id="tt_no" v-model="options.filter.tt_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;" />
                                                        </template>
                                                        <template v-else-if="index == 6">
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
                                                        <template v-else>
                                                            {{ column.title }}
                                                        </template>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <loader v-if="options.loader" :columns="options.columns" />
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key == 'unit'">
                                                                {{ attributes.units[row.file.hr_unit]?.hr_unit_short_name }}
                                                            </template>
                                                            <template v-else-if="column.key == 'bank'">
                                                                {{ row.bank?.bank_name }}
                                                            </template>
                                                            <template v-else-if="column.key == 'file'">
                                                                {{ row.file?.file_no }}
                                                            </template>
                                                            <template v-else-if="column.key == 'supplier'">
                                                                {{ row.supplier?.sup_name }}
                                                            </template>
                                                            <template v-else-if="column.key == 'transaction_date'">
                                                                {{ dateFormat(row.transaction_date) }}
                                                            </template>
                                                            <template v-else-if="column.key == 'tt_no'">
                                                                {{ (row.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-BTBMaster' ? row.subject.lc_number : row.subject.post_tt_no }}
                                                            </template>
                                                            <template v-else-if="column.key == 'amount'">
                                                               <span style="float:left;"> {{ (row.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-BTBMaster' ? attributes.currencies[row.subject.lc_currency]?.currency_symbol : '$' }}</span>
                                                               <span> {{ numberFormat(row.amount) }}</span>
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

                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editTTPayment(row, options.responseData.indexOf(row))"><i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewTTPayment(row)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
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
            </div>
        </div>

        <!-- start :: modal -->
        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="dialog = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card" style="z-index: 9 !important;z-index:999;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">TT Information</h5>
                                                    <div class="row pt-3 pb-2 mx-1">
                                                        <div class="col-md-2 py-0 pb-3">
                                                            <div class="form-group has-float-label select-search-group has-required">
                                                                <label for="tt"> Type </label>
                                                                <div class="custom-input-div">
                                                                    <template v-for="(tt,i) in tt_types">
                                                                        <input type="radio" :id="`tt_${i}`" :disabled="fields.id ? true  :false" :style="i !== 0 ? 'margin-left:7px;margin-right:2px;' : 'margin-right:2px;'"
                                                                            v-model="fields.subject_type" :value="tt.value"  :key="`tt_${i}`">
                                                                        {{ tt.key }}
                                                                    </template>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4  py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <template v-if="fields.id">
                                                                    <input type="text" id="tt_no" v-model="fields.tt_no" class="form-control" disabled>
                                                                </template>
                                                                <template v-else>
                                                                     <v-select :disabled="!fields.subject_type ? true : false" v-model="fields.subject_id" :filterable="false" @input="setData" :options="lc_list" label="tt_no"
                                                                    :reduce="lc=>lc.id" @search="onSearch" id="btb_master_id" placeholder="Type to search TT No. ...">
                                                                    <template slot="no-options">
                                                                    Type to search TT No. ...
                                                                    </template>
                                                                    </v-select>
                                                                </template>

                                                                <label for="btb_master_id" >TT No.</label>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2 col-sm-4  py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="bank" class="form-control" v-model="fields.file_no" autocomplete="off" readonly />
                                                                <label for="bank">File No.</label>

                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4  py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="bank" class="form-control" v-model="fields.bank" autocomplete="off" readonly />
                                                                <label for="bank">Bank</label>

                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4  py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="mr_supplier_id" class="form-control" v-model="fields.supplier" autocomplete="off" readonly />
                                                                <label for="mr_supplier_id" >Supplier</label>

                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4  py-0 pb-3" v-if="parseInt(fields.subject_type) === 1">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="text" id="lc_number" class="form-control" v-model="fields.bacpt_no" autocomplete="off" />
                                                                <label for="lc_number" >Bank Acceptance No.</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 col-sm-4  py-0 pb-3">
                                                            <div class="form-group has-required has-float-label">
                                                                <input type="date" id="transaction_date" class="form-control" v-model="fields.transaction_date" autocomplete="off" />
                                                                <label for="transaction_date" >Date</label>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="card" style="z-index:99;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">PI Information</h5>
                                                    <div class="row py-3 mx-1">
                                                        <table class="table table-sm table-bordered" id="amendment_section">
                                                            <thead class="bg-primary">
                                                                <tr>
                                                                    <th class="text-center">SL</th>
                                                                    <th class="text-center">PI No.</th>
                                                                    <th class="text-center">PI Qty</th>
                                                                    <th class="text-center">PI Value</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr  v-for="(pi,i) in fields.pi_list" :key="i">
                                                                    <td class="text-center">{{ i+1 }}</td>
                                                                    <td>{{ pi.pi_no }}</td>
                                                                    <td class="text-center">{{ pi.total_pi_qty }}</td>
                                                                    <td class="text-right">${{ pi.total_pi_value }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="3" class="text-right"><b>Total</b></td>
                                                                    <td class="text-right"><b>${{ fields.amount }}</b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="3" class="text-right"><b>Bank Charge (BDT)</b></td>
                                                                    <td class="text-right">
                                                                        <input type="number" min="0" class="form-control text-right" @input="calculateTotal" v-model="fields.bank_charge">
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
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- end :: modal -->

        <!-- start :: view modal -->
        <div id="right_modal_item" v-if="viewModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="viewModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card" style="z-index: 9 !important;z-index:999;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">TT Information</h5>
                                                    <div class="row pt-3 pb-2 mx-1">
                                                        <table class="table table-bordered table-sm">
                                                            <tbody>
                                                                <tr>
                                                                    <th width="20%">TT NO.</th>
                                                                    <td width="30%">{{ viewData.tt_no }}</td>
                                                                    <th width="20%">File NO.</th>
                                                                    <td width="30%">{{ viewData.file_no }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Bank</th>
                                                                    <td>{{ viewData.bank }}</td>
                                                                    <th>Supplier</th>
                                                                    <td>{{ viewData.supplier }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Bank Acceptance No.</th>
                                                                    <td>{{ viewData.bacpt_no }}</td>
                                                                    <th>Date</th>
                                                                    <td>{{ viewData.transaction_date }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="card" style="z-index:99;">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">PI Information</h5>
                                                    <div class="row py-3 mx-1">
                                                        <table class="table table-sm table-bordered" id="amendment_section">
                                                            <thead class="bg-primary">
                                                                <tr>
                                                                    <th class="text-center">SL</th>
                                                                    <th class="text-center">PI No.</th>
                                                                    <th class="text-center">PI Qty</th>
                                                                    <th class="text-center">PI Value</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr  v-for="(pi,i) in viewData.pi_list" :key="i">
                                                                    <td class="text-center">{{ i+1 }}</td>
                                                                    <td>{{ pi.pi_no }}</td>
                                                                    <td class="text-center">{{ pi.total_pi_qty }}</td>
                                                                    <td class="text-right">${{ pi.total_pi_value }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="3" class="text-right"><b>Total</b></td>
                                                                    <td class="text-right"><b>${{ viewData.amount }}</b></td>
                                                                </tr>
                                                                <tr v-if="parseFloat(viewData.bank_charge) > 0">
                                                                    <td colspan="3" class="text-right"><b>Bank Charge (BDT)</b></td>
                                                                    <td class="text-right"><b>{{ viewData.bank_charge }}</b></td>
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
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="viewModal = false"><i class="las la-times"></i> Close</button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- end :: view modal -->

    </div><!-- /.page-content -->
</template>

<script>
import moment from 'moment';
export default {
    name: "TTPayment",
    data() {
        return {
            btnLoader:false,
            dialog: false,
            viewModal: false,
            modalType:'Add',
            modalTitle:'',
            total_pi_qty:0,
            total_pi_value:0,
            fields:{},
            lc_list:[],
            viewData:[],
            editIndex:'',

            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/import/tt-payment-list",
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
                        textAlign:'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "unit",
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
                        title: "File No.",
                        type: "text",
                        key: "file",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Supplier",
                        type: "text",
                        key: "supplier",
                        isVisible: true,
                        orderable: true,
                        textAlign:'left'
                    },
                    {
                        title: "TT NO.",
                        type: "text",
                        key: "tt_no",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Date",
                        type: "text",
                        key: "transaction_date",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },

                    {
                        title: "Amount",
                        type: "text",
                        key: "amount",
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: "Bank Charge (BDT)",
                        type: "text",
                        key: "bank_charge",
                        isVisible: true,
                        orderable: true,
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
                    sup_name:'',
                    file_no:'',
                    bank_name:'',
                    unit_id:'',
                    from_date:'',
                    to_date:'',
                    tt_no:''
                },
            },
            tt_types:[{key:"TT",value:1},{key:"POST TT",value:2}]
        };
    },
    props: ['attributes'],
    mounted() {
        this.getListData();

    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.filter.sup_name": function () {
            this.getListData();
        },
        "options.filter.file_no": function () {
            this.getListData();
        },
        "options.filter.bank_name": function () {
            this.getListData();
        },
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.tt_no": function () {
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

        addTTpayment(){
            this.lc_list = [];
            this.fields = {
                id:"",
                tt_no:'',
                subject_type:"",
                bacpt_no:"",
                file_id:"",
                file_no:"",
                bank:"",
                bank_id:"",
                subject_id:"",
                transaction_date:"",
                supplier:"",
                supplier_id:"",
                amount:"",
                bank_charge:"",
                grand_total:"",
                pi_list:[]
            };
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `TT Payment ENTRY`;
            this.editIndex = '';
        },


        onSearch(search, loading){
            if(search.length) {
                loading(true);
                axios.get(`/commercial/import/btb-lc-list?search=${search}&type=${this.fields.subject_type}`)
                .then(response => {
                    this.lc_list = [];
                    this.lc_list = response.data;
                })
                .catch(error => {
                    console.log(error)
                    this.errors = true
                })
                .finally(() => {
                    loading(false);
                })
            }
        },
        setData()
        {
            this.fields.file_id="";
            this.fields.file_no="";
            this.fields.bank="";
            this.fields.bank_id="";
            this.fields.supplier="";
            this.fields.pi_list=[];
            let btb_data = this.lc_list.filter((lc) => {
                        return parseInt(lc.id) == parseInt(this.fields.subject_id);
                    })[0];

            this.fields.file_id=btb_data.file_id;
            this.fields.file_no=btb_data.file_no;
            this.fields.bank=btb_data.bank;
            this.fields.bank_id=btb_data.bank_id;
            this.fields.supplier=btb_data.supplier;
            this.fields.pi_list=btb_data.pi_list;
            this.fields.amount=btb_data.value;
            this.fields.tt_no=btb_data.tt_no;
            this.fields.supplier_id=btb_data.sup_id;

        },
        calculateTotal()
        {
            let amount = this.fields.amount > 0 ? parseFloat( this.fields.amount) : 0
            let bank_charge = this.fields.bank_charge > 0 ? parseFloat( this.fields.bank_charge) : 0
            this.fields.grand_total = parseFloat(amount + bank_charge).toFixed(2);
        },
        save(){
            if(this.fields.subject_id)
            {
                if(this.fields.transaction_date)
                {
                    if(parseFloat(this.fields.amount) > 0)
                    {
                        this.btnLoader = true;
                        axios.post('tt-payment',this.fields)
                        .then(res => {
                            this.btnLoader = false;
                            $.notify(res.data.message,res.data.status);
                            this.dialog=false;
                            this.getListData();
                        })
                        .catch(err=>{
                            console.log(err);
                        });
                    }else{
                        $.notify('The TT payment amount must be greater than 0','error');
                    }
                }else{
                    $.notify('Date is required','error');
                }
            }else{
                $.notify('Please select TT No','error');
            }
        },
        editTTPayment(data, k)
        {
            this.fields = {
                id:data.id,
                tt_no:(data.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-BTBMaster' ? data.subject.lc_number : data.subject.post_tt_no,
                subject_type:(data.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-BTBMaster' ? 1 : 2,
                bacpt_no:data.bacpt_no,
                file_id:data.file_id,
                file_no:data.file?.file_no,
                bank:data.bank?.bank_name,
                bank_id:data.bank_id,
                subject_id:data.subject_id,
                transaction_date:data.transaction_date,
                supplier:data.supplier?.sup_name,
                supplier_id:data.supplier_id,
                amount:data.amount,
                bank_charge:data.bank_charge,
                pi_list:[]
            };
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = this.fields.tt_no+` - Edit TT Payment`;
            try{
                axios.get(`tt-payment-pi-data/${data.subject_id}/${(data.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-BTBMaster' ? 1 : 2}`)
                .then(response => {
                        this.fields.pi_list = response.data;

                    })
            } catch (e){
                console.log(e)
            }
        },

        viewTTPayment(data)
        {
            this.viewData = {
                id:data.id,
                tt_no:(data.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-BTBMaster' ? data.subject.lc_number : data.subject.post_tt_no,
                subject_type:(data.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-BTBMaster' ? 1 : 2,
                bacpt_no:data.bacpt_no,
                file_id:data.file_id,
                file_no:data.file?.file_no,
                bank:data.bank?.bank_name,
                bank_id:data.bank_id,
                subject_id:data.subject_id,
                transaction_date:data.transaction_date,
                supplier:data.supplier?.sup_name,
                supplier_id:data.supplier_id,
                amount:data.amount,
                bank_charge:data.bank_charge,
                pi_list:[]
            };
            this.viewModal = true;
            this.modalTitle = this.fields.tt_no+` - TT Payment Details`;
            try{
                axios.get(`tt-payment-pi-data/${data.subject_id}/${(data.subject_type).replace(/\\/g, '-') == 'App-Models-Commercial-BTBMaster' ? 1 : 2}`)
                .then(response => {
                        this.viewData.pi_list = response.data;

                    })
            } catch (e){
                console.log(e)
            }
        },
        numberFormat(value,decimal)
        {
            return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: decimal }).format(value);
        },
        dateFormat(date)
        {
            return date ? moment(date).format('DD-MMM-YY') : null;
        }

    }
};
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
.custom-input-div {
    border: 1px solid #d7dbda;
    border-radius: 5px;
    display: flex;
    align-items: center;
    padding: 5px;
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

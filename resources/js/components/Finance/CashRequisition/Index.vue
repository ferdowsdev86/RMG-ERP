<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <v-select multiple
                                    :options="Object.values(attributes.units)"
                                    label="hr_unit_short_name" placeholder="Select Please"
                                    id="unit_id" :reduce="(unit) => unit.hr_unit_id"
                                    v-model="options.filter.unit_id"
                                ></v-select>
                                <label for="unit_id">Unit</label>
                            </div>
                        </div>

                        <div class="col-md-3 pb-0">
                            <div class="form-group has-required has-float-label">
                                <label>Date</label>
                                <div class="custom-input-div">
                                    <input class="form-control float-right" id="from_date" type="date" placeholder="Last Shipment Date From..." v-model.lazy="options.filter.from_date" style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                    <input class="form-control float-right" id="to_date" type="date" placeholder="Last Shipment Date To..." v-model.lazy="options.filter.to_date" style="height: 28px !important;margin-top: 5px;"  />
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <v-select
                                    :options="chequeTypes"
                                    label="key" placeholder="Select Please" id="cheque_type" :reduce="(t) => t.value"
                                    v-model="options.filter.type"
                                ></v-select>
                                <label for="cheque_type">Cheque Type</label>
                            </div>
                        </div> -->
                    </div>
                    <div class="row mt-3">
                        <div class="col-sm-12 col-md-6">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <!-- <a :href="`${this.dataUrl}?${queryString}&excel=download`" target="_blank"
                                class="btn btn-success btn-sm ml-2">
                                <i class="las la-file-excel"></i> Excel
                            </a> -->
                            <!-- <a :href="`${this.dataUrl}?${queryString}&pdf=download`" target="_blank"
                                class="btn btn-danger btn-sm ml-2">
                                <i class="las la-file-pdf"></i> Pdf
                            </a> -->
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                        </div>

                        <div class="col-sm-12 col-md-6" style="display: flex;justify-content: end;align-items: baseline;">

                            <div class="form-group mr-3">
                                <button type="button" class="btn btn-sm btn-success mr-3 text-white" v-if="approvalData.ids.length" @click="changeApprovalStatus(1)"><i class="fa fa-check-circle"></i> Approve All <span class="badge badge-light">{{ approvalData.ids.length }}</span></button>
                                <button type="button" class="btn btn-sm btn-danger text-white" v-if="approvalData.ids.length" @click="changeApprovalStatus(2)"><i class="fa fa-times-circle"></i> Reject All <span class="badge badge-light">{{ approvalData.ids.length }}</span></button>
                            </div>
                            <div class="form-group mr-3">
                                <button class="btn btn-primary btn-sm" @click="addNew">
                                    <i class="las la-plus-circle"></i> Add New
                                </button>
                            </div>
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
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
                                                <th v-if="attributes.department_approve || attributes.management_approve" class="text-center">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="select_all" v-model="selectAll" @click="select_all()">
                                                        <label class="custom-control-label" for="select_all"></label>
                                                    </div>
                                                </th>
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                    {{ column.title }}
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                <td v-if="attributes.department_approve || attributes.management_approve" :key="row_index+'_checkbox'" class="text-center">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" :id="`select_all_${row.id}`" @change="select_single_item()" v-model="approvalData.ids" :value="row.id">
                                                        <label class="custom-control-label" :for="`select_all_${row.id}`"></label>
                                                    </div>
                                                </td>
                                                <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(row_index) + parseInt(1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'status'">
                                                            <template v-if="attributes.department_approve">
                                                                <span class="badge badge-warning" v-if="parseInt(row.status) === 2">Pending</span>
                                                                <span class="badge badge-success" v-else-if="parseInt(row.status) === 4">Approved</span>
                                                                <span class="badge badge-danger" v-else-if="parseInt(row.status) === 5">Rejected</span>
                                                                <span class="badge badge-success" v-else-if="parseInt(row.status) === 6">Complete</span>
                                                                <span class="badge badge-warining" v-else-if="parseInt(row.status) === 0">Pending</span>
                                                                <span class="badge badge-warining" v-else-if="parseInt(row.status) === 1">Pending</span>
                                                            </template>
                                                            <template v-else-if="attributes.management_approve">
                                                                <span class="badge badge-warning" v-if="parseInt(row.status) === 0">Pending</span>
                                                                <span class="badge badge-warning" v-else-if="parseInt(row.status) === 1">Pending</span>
                                                                <span class="badge badge-success" v-else-if="parseInt(row.status) === 2">Approved</span>
                                                                <span class="badge badge-danger" v-else-if="parseInt(row.status) === 3">Rejected</span>
                                                                <span class="badge badge-success" v-else-if="parseInt(row.status) === 4">Management Approved</span>
                                                                <span class="badge badge-danger" v-else-if="parseInt(row.status) === 5">Management Rejected</span>
                                                                <span class="badge badge-success" v-else-if="parseInt(row.status) === 6">Complete</span>
                                                            </template>
                                                            <template v-else>
                                                                <span class="badge badge-warning" v-if="parseInt(row.status) === 0">Pending</span>
                                                                <span class="badge badge-primary" v-else-if="parseInt(row.status) === 1">Sent To Finance</span>
                                                                <span class="badge badge-success" v-else-if="parseInt(row.status) === 2">Finance approved & sent to management</span>
                                                                <span class="badge badge-danger" v-else-if="parseInt(row.status) === 3">Finance Rejected</span>
                                                                <span class="badge badge-success" v-else-if="parseInt(row.status) === 4">Management Approved</span>
                                                                <span class="badge badge-danger" v-else-if="parseInt(row.status) === 5">Management Rejected</span>
                                                                <span class="badge badge-success" v-else-if="parseInt(row.status) === 6">Complete</span>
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
                                                            <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                <i class="las la-cog icon-action action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-button-menu">
                                                                <a type="button" v-if="parseInt(row.status) === 0" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="editItem(row)"><i class="ace-icon fa fa-edit text-primary bigger-120"></i> <span class="text-black">Edit</span>
                                                                </a>
                                                                <a type="button" v-if="parseInt(row.status) === 0" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="sendToApprove(row)"><i class="ace-icon fa fa-check-circle text-success bigger-120"></i> <span class="text-black">Send To Approve</span>
                                                                </a>
                                                                <a type="button" v-if="parseInt(row.status) === 4 && parseInt(row.status) !== 6" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="withDrawCash(row)"><i class="ace-icon fa fa-check-circle text-success bigger-120"></i> <span class="text-black">Withdraw Cash</span>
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

        <div id="splTrack-modal" v-if="cashRequisitionModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-md right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i class="fa fa-plus-square"></i> Requisition For Cash</h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="card" style="z-index: 9 !important">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.unit_id" :disabled="fields.id ? true : false" :options="Object.values(attributes.units)" label="hr_unit_name"
                                                 :reduce="(unit) => unit.hr_unit_id" id="hr_unit_id" placeholder="Select Please">
                                                </v-select>
                                                <label for="hr_unit_id">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.amount" class="form-control text-right" min="1" id="amount">
                                                <label for="amount">Requisition Amount</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3 pr-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="date" v-model="fields.requisition_date" class="form-control text-right" min="0" id="amount">
                                                <label for="amount">Requisition Date</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group has-float-label has-required">
                                                <textarea v-model="fields.author_remarks" class="form-control" min="1" style="height:120px !important;" id="remarks"></textarea>
                                                <label for="remarks">Remarks</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row pt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="cashRequisitionModal = false"><i class="las la-times"></i> Close</button>
                                        <button type="button" class="btn btn-sm btn-success mr-2"  @click="saveRequisition(1)" :disabled="btnDisable"><i v-if="btnLoader && requisitionBtn === 1" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Save Only</button>
                                        <button type="button" class="btn btn-sm btn-primary"  @click="saveRequisition(2)" :disabled="btnDisable"><i v-if="btnLoader && requisitionBtn === 2" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Save & Send For Approval</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div id="splTrack-modal" v-if="cashWithdrawModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog modal-md right-modal-width" role="document" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"><i class="fa fa-plus-square"></i> Cash Withdraw</h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="card" style="z-index: 9 !important">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.unit_id" :disabled="fields.id ? true : false" :options="Object.values(attributes.units)" label="hr_unit_name"
                                                 :reduce="(unit) => unit.hr_unit_id" id="hr_unit_id" placeholder="Select Please">
                                                </v-select>
                                                <label for="hr_unit_id">Unit</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select
                                                    :options="chequeTypes"
                                                    label="key" placeholder="Select Please" id="cheque_type" :reduce="(t) => t.value"
                                                    v-model="fields.type"
                                                ></v-select>
                                                <label for="cheque_type">Cheque Type</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <v-select v-model="fields.bank_account_id" :options="attributes.banks" label="bank"
                                                 :reduce="(bank) => bank.id" id="bank_account_id" placeholder="Select Please">
                                                </v-select>
                                                <label for="bank_account_id">Bank</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <div class="form-group has-float-label">
                                                <!-- <v-select v-model="fields.beneficiary" :options="attributes.beneficiary" label="name" :reduce="beneficiary=>beneficiary.id" :id="'beneficiary'"></v-select> -->
                                                <input type="text" v-model="fields.beneficiary" class="form-control">
                                                <label :for="'beneficiary'">Beneficiary Name</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="number" v-model="fields.amount" class="form-control text-right" min="1" id="amount">
                                                <label for="amount">Withdraw Amount</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3 pr-3">
                                            <div class="form-group has-float-label has-required">
                                                <input type="date" v-model="fields.withdraw_date" class="form-control text-right" min="0" id="amount">
                                                <label for="amount">Withdraw Date</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group has-float-label has-required">
                                                <textarea v-model="fields.narration" class="form-control" style="height:120px !important;" id="narration"></textarea>
                                                <label for="remarks">Remarks</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row pt-3">
                                    <div class="col-md-12 text-right">
                                        <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="cashWithdrawModal = false"><i class="las la-times"></i> Close</button>
                                        <button type="button" class="btn btn-sm btn-success mr-2"  @click="saveWithdraw()" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i> Save</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div id="splTrack-modal" v-if="newChequeBookPage" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-md">
                <div class="modal-content">
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 text-center py-5">
                                        <h4 class="font-weight-bold text-black">Your cheque book new page no is {{ newChequeBookPageNo }}</h4>
                                    </div>
                                    <div class="col-12 text-center pb-5">
                                        <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                                         data-original-title="Back" class="btn btn-danger btn-sm" @click="newChequeBookPage = false"><i class="fa fa-window-close"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Start :: All Approval/Reject Modal -->
        <div id="splTrack-modal" v-if="approvalStatusChangeModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center pt-3">
                                    <h4 class="m-0 text-dark font-weight-bold">Are you sure to {{ approvalData.status == 1 ? 'approve' : 'reject' }} {{ approvalData.ids.length }} requisition?</h4>
                                    <h5 class="text-dark font-weight-bold">You won't be able to revert this!</h5>
                                </div>
                                <div class="col-12 pt-3">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <textarea class="form-control" row="5" v-model="approvalData.comment" id="comment" style="height: 100px !important"></textarea>
                                        <label for="comment">Comment</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 d-flex justify-content-between py-5">
                                <button type="button"
                                class="btn btn-danger btn-sm text-white" @click="approvalStatusChangeModal = false"><i class="fa fa-times"></i> Close</button>
                                <button type="button" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back"
                                class="btn btn-success btn-sm text-white" :disabled="approvalStatusBtnDisable" @click="changeSelectedBillApprovalStatus">
                                <i v-if="approvalStatusBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Yes, Proceed</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- End :: All Approval/Reject Modal -->
    </div>
</template>

<script>
import moment from 'moment';
export default {
    name:'ChequeRegister',
    data() {
        return {
            btnLoader:false,
            btnDisable:true,
            dialog: false,
            printForm: false,
            damageForm: false,
            confirmDialog: false,
            chequeDateEditMode: false,
            newChequeBookPage: false,
            cashRequisitionModal: false,
            cashWithdrawModal: false,
            requisitionBtn:1,
            newChequeBookPageNo:'',
            damage_reason:'',
            modalType:'Print',
            modalTitle:'',
            cheque_date:'',
            fields:{},
            files: [],
            consignments: [],
            viewData:{},
            errors:{},
            types:[{key:'Vehicle',value:1},{key:'Supplier',value:2}],
            editIndex:'',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/accounting/cash-requisition-data",
            chequeTypes:[{key:'Cash',value:'cash'},{key:'A/C Payee',value:'cheuque'}],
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
                        key: 'hr_unit_short_name',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Prepared By",
                        type: "text",
                        key: 'author_name',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center',
                        render: row => row.author_name+"("+row.author_id+")"
                    },
                    {
                        title: "Requisition Date",
                        type: "text",
                        key: "requisition_date",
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
                        title: "Bank",
                        type: "text",
                        key: "bank_name",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center',
                        render: row => row?.bank_name+"("+row?.number+")"
                    },
                    {
                        title: "Status",
                        type: "text",
                        key: "status",
                        isVisible: true,
                        orderable: true,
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
                    unit_id:[],
                    bank_id:[],
                    from_date:'',
                    to_date:'',
                    type:'',
                    cheque_no:''
                },
            },
            chequeTypes:[{key:'Cash',value:'cash'},{key:'A/C Payee',value:'cheuque'}],
            selectAll:false,
            approvalStatusBtnDisable:false,
            approvalStatusBtnLoader:false,
            approvalStatusChangeModal:false,
            approvalData:{
                ids:[],
                status:'',
                comment:''
            },
            newChequeBookPage:false,
            newChequeBookPageNo:null
        };
    },
    props: ['attributes'],
    mounted() {
        this.getListData();

    },
    computed: {
        queryString() {
            // Merge the request and filter options
            const params = new URLSearchParams({
            ...this.options.request,
            ...this.options.filter
            });

            return params.toString(); // Generate query string
        }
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
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.bank_id": function () {
            this.getListData();
        },
        "options.filter.type": function () {
            this.getListData();
        },
        "options.filter.cheque_no": function () {
            this.getListData();
        },
        "options.filter.to_date": function () {
            if (this.options.filter.from_date && this.options.filter.to_date) {
                if (Date.parse(this.options.filter.from_date) > Date.parse(this.options.filter.to_date)) {
                    $.notify("The to date must be greater than or equal from date", "error");
                    this.options.filter.to_date = this.options.filter.from_date;
                } else {
                    this.getListData();
                }
            }
        },

    },

    methods: {
        changeApprovalStatus(status)
            {
                this.approvalData.status = status;
                this.approvalStatusChangeModal = true;
            },
        select_all()
        {
            this.selectAll = !this.selectAll;
            this.approvalData.ids = [];
            if(this.selectAll && this.options.responseData.length > 0)
            {
                this.approvalData.ids = this.options.responseData.map(item => item.id);
            }
        },
        select_single_item()
        {
            this.selectAll = this.approvalData.ids.length === this.options.responseData.length ? true : false;
        },
        changeSelectedBillApprovalStatus()
            {
                if(this.approvalStatusBtnDisable)
                {
                    return;
                }
                this.approvalStatusBtnDisable = true;
                this.approvalStatusBtnLoader = true;
                axios.post("/accounting/cash-requisition-change-approval-status",this.approvalData)
                .then((response) => {
                    this.approvalStatusBtnLoader = false;
                    this.approvalStatusBtnDisable = false;
                    $.notify(response.data.message,response.data.status);
                    if (response.data.status === 'success') {
                        this.getListData();
                        this.selectAll = false;
                        this.approvalStatusChangeModal = false;
                        this.approvalData={
                            ids:[],
                            status:'',
                            comment:''
                        };

                    }

                });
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
                    if (keyIndex === "unit_id") {
                        this.options.filter[keyIndex] = [];
                    }else if (keyIndex === "bank_id") {
                        this.options.filter[keyIndex] = [];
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
        addNew()
        {
            this.btnLoader=false;
            this.btnDisable=false;
            this.fields = {
                id:'',
                unit_id:'',
                amount:'',
                requisition_date:this.attributes.date,
                author_remarks:'',
            };
            this.cashRequisitionModal = true;
        },
        async saveRequisition(type)
        {
            this.requisitionBtn = parseInt(type);
            if(this.btnDisable)
            {
                return;
            }
            this.btnDisable = true;
            this.btnLoader = true;
            await axios.post('cash-requisition-store',{...this.fields,type:type})
            .then(res => {
                this.btnLoader = false;
                this.btnDisable = false;
                $.notify(res.data.message,res.data.status);
                if(res.data.status === 'success')
                {
                    this.getListData();
                    this.cashRequisitionModal = false;
                }
            })
            .catch(err=>{
                console.log(err);
            });
        },
        withDrawCash(row)
        {
            this.fields = {
                id:row.id,
                unit_id:parseInt(row.unit_id),
                department_id:parseInt(row.department_id),
                author_id:parseInt(row.author_id),
                bank_account_id:null,
                type:null,
                amount:row.amount,
                withdraw_date:row.requisition_date,
                narration:null,
                beneficiary:null
            };
            this.btnDisable =false;
            this.btnLoader =false;
            this.newChequeBookPage = false;
            this.newChequeBookPageNo = null;
            this.cashWithdrawModal = true;
        },
        async saveWithdraw()
        {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if(!this.fields.unit_id)
            {
                flag = true;
                $.notify('Please select unit','error');
            }
            if(!this.fields.bank_account_id)
            {
                flag = true;
                $.notify('Please select bank','error');
            }
            if(!this.fields.type)
            {
                flag = true;
                $.notify('Please select cheque type','error');
            }

            if(!this.fields.amount)
            {
                flag = true;
                $.notify('Please amount','error');
            }else if(parseFloat(this.fields.amount) < 0)
            {
                flag = true;
                $.notify('Amount must be greater then zero','error');
            }
            if(!this.fields.withdraw_date)
            {
                flag = true;
                $.notify('Please enter withdraw date','error');
            }
            if(!this.fields.narration)
            {
                flag = true;
                $.notify('Please enter remarks','error');
            }
            if(!flag)
            {
                this.btnDisable = true;
                this.btnLoader = true;
                await axios.post('cash-requisition-withdraw',this.fields)
                .then(res => {
                    this.btnLoader = false;
                    this.btnDisable = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.cashWithdrawModal = false;
                        this.newChequeBookPage = true;
                        this.newChequeBookPageNo = res.data.message;
                        this.getListData();
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }

        },
        viewItem(data){
            console.log(data);
            this.viewData = {};
            this.viewData = {...data};
            this.dialog = true;
            this.chequeDateEditMode= false;
            this.newChequeBookPage= false;
            this.newChequeBookPageNo='';
            this.printForm = true;
            this.cheque_date = data.cheque_date;
            this.modalType = 'Print';
            this.modalTitle = `Cheque Page NO. ${data.cheque_book_page.page_number}`;
        },
        damageItem(data){
            this.viewData = {};
            this.viewData = {...data};
            this.confirmDialog = true;
            this.btnDisable = true;
            this.btnLoader = false;
        },
        async changeChequeDamageStatus()
        {
            if(this.btnDisable)
            {
                return;
            }
            try {
                this.btnDisable = true;
                this.btnLoader = true;
                await axios.post('cheque-damage-status-update',{id:this.viewData.id,cheque_book_page_id:this.viewData.cheque_book_page.id,damage_reason:this.damage_reason})
                .then(res => {
                    this.btnLoader = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.getListData();
                        this.confirmDialog=false;
                        this.newChequeBookPageNo = res.data.page_no;
                        this.newChequeBookPage = true;

                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            } catch (error) {
                console.log(error);
            } finally {
                this.btnDisable = false;
            }

        },
        editItem(row)
        {
            this.fields = {
                id:row.id,
                unit_id:parseInt(row.unit_id),
                amount:row.amount,
                requisition_date:row.requisition_date,
                author_remarks:row.author_remarks
            };
            this.btnDisable =false;
            this.btnLoader =false;
            this.requisitionBtn = null;
            this.cashRequisitionModal = true;
        },

        async sendToApprove(row)
        {
            if(confirm(`Are you sure to sent ${row.code} for approve?`))
            {
                await axios.get(`cash-requisition-send-to-approve/${row.id}`)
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
            return moment(date).format('DD-MMM-YYYY');
        },

        isNumeric(value) {
            return !isNaN(parseFloat(value)) && isFinite(value);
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

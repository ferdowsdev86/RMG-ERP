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
                                <button class="btn btn-success btn-sm mr-3" @click="paymentModal = true">
                                    <i class="fa fa-th-list"></i> Payment List
                                </button>
                                <button class="btn btn-primary btn-sm" @click="addNewLease">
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
                                                <th class="text-center table-title"
                                                    v-for="(column, index) in options.columns" v-if="column.isVisible"
                                                    :key="index">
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
                                                        <template v-if="column.key === 'amount'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.amount) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'interest_rate'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.interest_rate) }}%
                                                        </template>
                                                        <template v-else-if="column.key === 'total_installment_amount'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.total_installment_amount) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'interest_amount'">
                                                            {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.interest_amount) }}
                                                        </template>

                                                        <template v-else-if="column.key === 'opening_date'">
                                                            {{ dateFormat(row.opening_date) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'maturity_date'">
                                                            {{ dateFormat(row.maturity_date) }}
                                                        </template>

                                                        <template v-else-if="column.key === 'unit_name'">
                                                            {{ attributes.units[row.unit_id].hr_unit_short_name }}
                                                        </template>
                                                        <template v-else-if="column.key === 'da_id'">
                                                            {{ attributes.assets[row.da_id].name }}
                                                        </template>
                                                        <template v-else-if="column.key === 'cb_id'">
                                                            {{ attributes.banks[row.cb_id].bank }}
                                                        </template>

                                                        <template v-else-if="column.key === 'status'">
                                                            <span v-if="parseInt(row.status) === 1" class="successLabel">Open</span>
                                                            <span v-else class="dangerLabel">Closed</span>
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
                                                                <a v-if="parseInt(row.status) === 1" type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="editItem(row,options.responseData.indexOf(row))"><i
                                                                        class="ace-icon fa fa-edit text-primary bigger-120"></i>
                                                                    <span class="text-black">Edit</span>
                                                                </a>
                                                                <a type="button"
                                                                    class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewItem(row)"><i
                                                                        class="ace-icon fa fa-eye text-warning bigger-120"></i>
                                                                    <span class="text-black">View</span>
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




        <div id="right_modal_item" v-if="dialog" role="dialog" aria-labelledby="right_modal_item"
            class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5)">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white text-left">
                        <div class="col-md-5 d-flex">
                            <a class="view prev_btn-job text-white" @click="dialog = false" title="Hide Modal">
                                <i class="las la-chevron-left text-white" style="border: 1px solid #ffffff;"></i>
                            </a>
                            <h5 class="modal-title right-modal-title text-center capitalize text-white"
                                id="modal-title-right">{{ modalTitle }}</h5>
                        </div>
                    </div>
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container-fluid pt-3" style="padding-bottom: 100px;">
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.reference_code"  :disabled="fields.id ? true : false" class="form-control"
                                            id="reference_code">
                                        <label for="reference_code">Reference Code</label>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.unit_id" :disabled="fields.id ? true : false"
                                            :options="Object.values(attributes.units)" label="hr_unit_name"
                                            :reduce="(unit) => unit.hr_unit_id" id="unit_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="unit_id">Unit</label>
                                        <small v-if="errors.unit_id" class="text-danger">{{ errors.unit_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.da_id" :disabled="fields.id ? true : false" :options="Object.values(attributes.assets)"
                                            label="name" :reduce="(coa) => coa.id" id="da_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="da_id">Asset Account</label>
                                        <small v-if="errors.da_id" class="text-danger">{{ errors.da_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.cb_id" :disabled="fields.id ? true : false"
                                            :options="fields.unit_id ? Object.values(attributes.banks).filter(item => parseInt(item.unit_id) === parseInt(fields.unit_id)) : Object.values(attributes.banks)"
                                            label="bank" :reduce="(bank) => bank.id" id="cb_id"
                                            placeholder="Select Please">
                                        </v-select>
                                        <label for="cb_id">Lease Account</label>
                                        <small v-if="errors.cb_id" class="text-danger">{{ errors.cb_id[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.opening_date"  :disabled="fields.id ? true : false" class="form-control"
                                            @change="generatePaymentList" id="opening_date">
                                        <label for="opening_date">Draw Date</label>
                                        <small v-if="errors.opening_date"
                                            class="text-danger">{{ errors.opening_date[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="number" v-model="fields.amount" :disabled="fields.id ? true : false" @input="generatePaymentList"
                                            class="form-control text-right" min="1" id="amount">
                                        <label for="amount">Lease Amount</label>
                                        <small v-if="errors.amount" class="text-danger">{{ errors.amount[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="number" v-model="fields.interest_rate" :disabled="fields.id ? true : false" @input="generatePaymentList"
                                            class="form-control text-right" min="1" id="interest_rate">
                                        <label for="interest_rate" :style="fields.id ? 'width:90%;' : ''"><span>Interest Rate</span> <span v-if="fields.id" class="text-primary" style="cursor: pointer;float: right;" @click="newInterest()"><i class="fa fa-plus-circle"></i> Add New</span></label>
                                        <small v-if="errors.interest_rate" class="text-danger">{{ errors.interest_rate[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.total_years" :disabled="fields.id ? true : false" class="form-control"
                                            @input="generatePaymentList" id="total_years">
                                        <label for="total_years">Total Years</label>
                                        <small v-if="errors.total_years"
                                            class="text-danger">{{ errors.total_years[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.total_installment" 
                                            class="form-control" id="total_installment" readonly>
                                        <label for="total_installment">Total Installment</label>
                                        <small v-if="errors.total_installment"
                                            class="text-danger">{{ errors.total_installment[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="text" v-model="fields.tenor_days" readonly class="form-control"
                                            id="tenor_days">
                                        <label for="tenor_days">Tenor Days</label>
                                        <small v-if="errors.tenor_days"
                                            class="text-danger">{{ errors.tenor_days[0] }}</small>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label has-required">
                                        <input type="date" v-model="fields.maturity_date" :disabled="fields.id ? true : false" class="form-control"
                                            id="maturity_date">
                                        <label for="maturity_date">Maturity Date</label>
                                        <small v-if="errors.maturity_date"
                                            class="text-danger">{{ errors.maturity_date[0] }}</small>
                                    </div>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <div class="form-group has-float-label">
                                        <input type="text" v-model="fields.remarks" class="form-control" id="remarks">
                                        <label for="remarks">Remarks</label>
                                    </div>
                                </div>

                                <div class="col-md-12 table-responsive">
                                    <table class="table table-sm table-bordered" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th class="text-center">SL</th>
                                                <th class="text-center">Payment Date</th>
                                                <th class="text-center">Interest Rate</th>
                                                <th class="text-center">Interest</th>
                                                <th class="text-center">Opening Amount</th>
                                                <th class="text-center">Installment Amount</th>
                                                <th class="text-center">Principle</th>
                                                <th class="text-center">Closing Amount</th>
                                                <!-- <th class="text-center">Action</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="paymentData.length > 0">
                                                <tr v-for="(data,i) in paymentData" :key="i" :style="fields.id && data.status == 1 ? 'background:#dcf7dc;' : ''">
                                                    <td class="text-center">{{ i+1 }}</td>
                                                    <td class="text-right">{{ dateFormat(data.end_date) }}
                                                        <!-- <input v-if="data.edit_mode" type="date" v-model="data.end_date" class="form-control" :id="`end_date_${i}`" @input="effectChangeOnInstallments(data, i)">
                                                        <template v-else>{{ dateFormat(data.end_date) }}</template> -->
                                                    </td>
                                                    <td class="text-center">
                                                        <input v-if="data.edit_mode" type="number" v-model="data.interest_rate" class="form-control text-right" :id="`interest_rate_${i}`" @input="effectChangeOnInstallments(data, i)">
                                                        <template v-else>{{ data.interest_rate }}</template>
                                                    </td>
                                                    <td class="text-right">
                                                        <input v-if="data.edit_mode" type="number" v-model="data.interest_amount" class="form-control text-right" :id="`interest_amount_${i}`" @input="effectChangeOnInstallments(data, i)">
                                                        <template v-else>{{ Number(data.interest_amount).toFixed(2) }}</template>
                                                    </td>
                                                    <!-- <td class="text-center" style="white-space: nowrap;">{{ dateFormat(data.end_date) }}</td> -->
                                                    <td class="text-right">
                                                        {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.opening_amount) }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.installment_amount) }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.principle_amount) }}
                                                    </td>                                                    
                                                    <td class="text-right">
                                                        {{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(data.closing_amount) }}
                                                    </td>
                                                    <!-- <td>
                                                        <button type="button" class="btn btn-sm btn-info" v-if="!data.edit_mode" @click="editAction(data)">Edit</button>
                                                        <template v-else>
                                                            <button type="button" class="btn btn-sm btn-warning" @click="data.edit_mode = false">Cancel</button>
                                                            <button type="button" class="btn btn-sm btn-success" @click="saveAction(data)">Save</button>
                                                        </template>
                                                    </td> -->
                                                </tr>
                                                <tr>
                                                    <td colspan="3" class="text-right"><b>Total</b></td>
                                                    <td class="text-right"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(fields.interest_amount) }}</b></td>
                                                    <td class="text-right"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(fields.total_installment_amount) }}</b></td>
                                                    <td class="text-right"><b>{{ new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(total_principle_amount) }}</b></td>
                                                    <td></td>
                                                </tr>
                                            </template>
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
        <div id="splTrack-modal" v-if="newInterestModal" tabindex="-1"  role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;z-index: 999999 !important;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-md right-modal-width">
                <div class="modal-content">
                    <div class="modal-body" style="padding: 0px 15px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center py-3 px-0">
                                    <h6 class="font-weight-bold">Interest Rate List</h6>
                                </div>
                                <div class="col-12 text-center py-3 px-0">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Interest Rate</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(interest,i) in interestData" :key="i">

                                                <template v-if="(interestData.length - 1) !== 0 && interestData.length > 1 && ((interestData.length - 1) == i)">
                                                    <td><input type="text" v-model="interest.interest_rate" class="form-control text-center" :id="`interest_rate_${i}`" /></td>
                                                    <td><input type="date" v-model="interest.date" class="form-control" :id="`interest_date_${i}`" /></td>
                                                    <td class="text-center"><button type="button" class="btn btn-sm btn-danger" @click="interestData.splice(i,1)"><i class="fa fa-minus-square"></i></button></td>
                                                </template>
                                                <template v-else>
                                                    <td>{{ interest.interest_rate }}</td>
                                                    <td>{{ dateFormat(interest.date) }}</td>
                                                    <td></td>
                                                </template>
                                            </tr>
                                            <tr>
                                                <td colspan="2"></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm btn-success" @click="interestData.push({interest_rate:'',date:''})"><i class="fa fa-plus-square"></i></button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-12 text-right pb-3">
                                    <button type="button" class="btn btn-outline-danger btn-sm mr-3" @click="newInterestModal = false">
                                        <i class="fa fa-window-close"></i> Close
                                    </button>
                                    <button type="button" class="btn btn-outline-primary btn-sm" @click="saveInterestData">
                                        <i class="fa fa-save"></i> Save
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <PaymentList v-if="paymentModal" :banks="attributes.banks" @hideModal="paymentModal = false" />
        <ViewModal v-if="viewModal" :item="viewData" @hideModal="viewModal = false" />
    </div>
</template>

<script>
import moment from 'moment';
import PaymentList from './PaymentList.vue';
import ViewModal from './ViewModal.vue';
export default {
    name:'Lease',
    components:{
        PaymentList,ViewModal
    },
    data() {
        return {
            loader:false,
            btnLoader:false,
            btnDisable:false,
            dialog: false,
            viewModal: false,
            paymentModal: false,
            newInterestModal: false,
            interestData:[],
            paymentData:[],
            modalType:'Add',
            modalTitle:'',
            fields:{},
            viewData:{},
            editData: {},
            errors:{},
            status:[{key:'Open',value:1},{key:'Closed',value:2}],
            editIndex:'',
            total_principle_amount:'',
            delayTimeout:null,
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 15, 25, 50, 100, "All"],
            dataUrl: window.location.origin + "/accounting/lease-data",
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
                        key: 'code',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Reference Code",
                        type: "text",
                        key: 'reference_code',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: 'unit_name',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Asset Account",
                        type: "text",
                        key: 'da_id',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Lease Account",
                        type: "text",
                        key: 'cb_id',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Opening Date",
                        type: "text",
                        key: "opening_date",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Lease Amount (BDT)",
                        type: "text",
                        key: "amount",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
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
                        title: "Total Years",
                        type: "text",
                        key: "total_years",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Total Installment",
                        type: "text",
                        key: "total_installment",
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: "Total Installment (BDT)",
                        type: "text",
                        key: "total_installment_amount",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Total Interest (BDT)",
                        type: "text",
                        key: "interest_amount",
                        isVisible: true,
                        orderable: false,
                        textAlign:'right'
                    },
                    {
                        title: "Maturity Date",
                        type: "text",
                        key: "maturity_date",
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
                filter: {},
            },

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

    },

    methods: {
        editAction(data) {
            console.log('nuk: '+data);
            data.edit_mode = true;
            console.log(data.edit_mode);
        },

        effectChangeOnInstallments(dt, key) {
            console.log("fires: " + key)
            // if(this.editData.payment_frequency == 'monthly') {
                this.payment_frequency_limit = 30;
            // }

            // let dt = Object.values(this.editData);
            let prevKey = key > 0 ? key - 1 : 0;
            let payment_data = this.paymentData;
            // console.log(prevKey);
            // console.log(payment_data);
            // return;

            let previousQuarter = payment_data[prevKey];
            let previousQuarterDate = key == 0 ? this.paymentData.start_date : previousQuarter.end_date;
            let momentifyPreviousQuarterDate = moment(previousQuarterDate);

            let currentQuarter = payment_data[key];
            let currentQuarterDate = currentQuarter.end_date;
            let momentifyCurrentQuarterDate = moment(currentQuarterDate);

            let currentQuarterDays = momentifyCurrentQuarterDate.diff(momentifyPreviousQuarterDate, 'days') 
            let data = Object.values(this.paymentData);
            let interestRate = this.paymentData[key].interest_rate;
            console.log(interestRate);
            let interestAmount = (parseFloat(this.paymentData[key > 0 ? key - 1 : 0].outstanding) * parseFloat(interestRate) / 100) / 360 * currentQuarterDays
            this.paymentData[key].interest = this.floating2Point(interestAmount);

            this.paymentData[key].is_changed = true;

            let lastKey = payment_data.length - 1
            for(let x = key; x <= lastKey; x++) {
                let prevKey = x > 0 ? x - 1 : 0;
                let previous_rocord = payment_data[prevKey];
                console.log(previous_rocord.closing_amount);
                // let previousQuarterDate = previous_rocord.end_date;
                // let momentifyPreviousQuarterDate = moment(previousQuarterDate);

                this.paymentData[x].interest_rate = interestRate;

                let interest_amount = (parseFloat(previous_rocord.closing_amount) * parseFloat(interestRate) / 100) / 360 * this.paymentData[x].tenor_days;
                this.paymentData[x].interest_amount = this.floating2Point(interest_amount);

                // this.paymentData[x].end_date = momentifyPreviousQuarterDate.add(this.payment_frequency_limit, 'days').format('YYYY-MM-DD');
                // this.paymentData[x].is_changed = true;
            }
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
        resetForm()
        {
            this.paymentData = [];
            this.total_principle_amount = '';
            this.fields = {
                id:'',
                unit_id: '',
                reference_code: '',
                da_id: '',
                cb_id: '',
                opening_date:'',
                maturity_date:'',
                tenor_days:'',
                total_years:'',
                total_installment:'',
                amount:'',
                interest_rate:'',
                interest_amount:'',
                remarks:'',
                total_installment_amount:'',
                // paymentData:[]
            };
        },
        addNewLease()
        {
            this.resetForm();
            this.btnLoader=false;
            this.btnDisable=false;
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = 'Add New Lease';
        },
        async save()
        {
            if(this.btnDisable)
            {
                return;
            }
            if(this.paymentData.length > 0)
            {
                this.errors = {};
                this.btnDisable = true;
                this.btnLoader = true;
                this.fields = {...this.fields, paymentData: this.paymentData};
                await axios.post('lease',this.fields)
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
            }else{
                $.notify('No payment data added','error');
            }

        },

        editItem(data,index)
        {
            this.paymentData = [];
            this.paymentData = data.installments.map(item => ({
                ...item,
                edit_mode: false
            }));
            this.btnLoader=false;
            this.btnDisable=false;
            this.editIndex = index;
            this.fields = {...data};
            this.fields.unit_id = parseInt(this.fields.unit_id);
            this.fields.da_id = parseInt(this.fields.da_id);
            this.total_principle_amount = Math.round(this.paymentData.reduce((total,item) => parseFloat(total) + parseFloat(item.principle_amount),0));
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Lease ${data.code} Edit`;
        },

        async update()
        {
            if(this.btnDisable)
            {
                return;
            }
            this.errors = {};
            this.btnDisable = true;
            this.btnLoader = true;
            this.fields = {...this.fields, installments: this.paymentData};
            await axios.patch(`lease/${this.fields.id}`,this.fields)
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
        },

        viewItem(data){
            this.viewData = {...data};
            this.viewModal = true;
        },

        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YYYY');
        },

        generatePaymentList()
        {
            if(this.fields.opening_date && this.fields.total_years)
            {
                let total_installment = parseFloat(this.fields.total_years) * 12;
                this.fields.total_installment = total_installment;
                console.log(this.fields.total_installment, total_installment);
                this.fields.maturity_date = moment(this.fields.opening_date).add(parseInt(this.fields.total_installment),'months').format('YYYY-MM-DD');
                this.fields.tenor_days = moment(this.fields.maturity_date).diff(moment(this.fields.opening_date), 'days');
                let total_interest_amount = 0;
                let total_principle_amount = 0;
                let total_installment_amount = 0;
                if(this.fields.amount && this.fields.interest_rate && parseFloat(this.fields.interest_rate) > 0)
                {
                    setTimeout(() => {
                        this.paymentData = [];
                        let installment_rate = 0;
                        let per_year_installment = parseInt(this.fields.total_installment)/parseFloat(this.fields.total_years);
                        let per_year_interest_rate = (parseFloat(this.fields.interest_rate)/parseFloat(per_year_installment))/100;

                        if(parseFloat(per_year_installment) > 0 && parseFloat(per_year_interest_rate) > 0)
                        {
                            installment_rate = (1- Math.pow((1/(1+parseFloat(per_year_interest_rate))),parseInt(this.fields.total_installment)))/parseFloat(per_year_interest_rate);
                        }
                        // console.log(`per_year_installment: ${per_year_installment}\nper_year_interest_rate: ${per_year_interest_rate}\ninstallment_rate: ${installment_rate}`);
                        let first_date = this.fields.opening_date;
                        let end_date = this.fields.maturity_date;
                        let opening_amount = this.fields.amount;
                        let installment_amount = parseFloat(installment_rate) > 0 ? (parseFloat(opening_amount)/parseFloat(installment_rate)).toFixed(2) : 0;

                        let i=1;
                        while (Date.parse(first_date) <= Date.parse(end_date)) {
                            let data = {
                                opening_amount:opening_amount,
                                installment_amount:installment_amount,
                                interest_amount:0,
                                principle_amount:0,
                                closing_amount:0,
                                start_date:first_date,
                                end_date:'',
                                tenor_days:0,
                                interest_rate: this.fields.interest_rate,
                                per_day_interest:0
                            };

                            data.interest_amount = (((parseFloat(opening_amount) * parseFloat(this.fields.interest_rate))/100)/parseFloat(per_year_installment)).toFixed(2);
                            data.principle_amount = parseFloat(installment_amount) - parseFloat(data.interest_amount);
                            data.closing_amount = (parseFloat(opening_amount) - parseFloat(data.principle_amount)) > 1 ?
                            (parseFloat(opening_amount) - parseFloat(data.principle_amount)).toFixed(2) : 0;

                            let startDt = moment(first_date);
                            first_date = moment(first_date).add(parseInt(12/per_year_installment), 'months').format('YYYY-MM-DD');
                            data.tenor_days = moment(first_date).diff(startDt, 'days');
                            data.per_day_interest = parseFloat(data.interest_amount/data.tenor_days);
                            data.end_date = first_date;
                            // console.log(`first_date: ${moment(startDt).format('YYYY-MM-DD')} === end_date: ${data.end_date} === tenor_days: ${data.tenor_days} === opening_amount : ${data.opening_amount} == principle_amount: ${data.principle_amount} === installment_amount: ${data.installment_amount} === interest_amount: ${data.interest_amount} === closing_amount: ${data.closing_amount}`);

                            if(parseFloat(opening_amount) > 0)
                            {
                                opening_amount = data.closing_amount;
                                total_interest_amount += parseFloat(data.interest_amount);
                                total_principle_amount += parseFloat(data.principle_amount);
                                total_installment_amount += parseFloat(data.installment_amount);
                                this.paymentData.push(data);
                                i++;
                            }
                            // console.log(this.paymentData.reduce((total,item) => parseInt(total) + parseInt(item.tenor_days),0));
                        }
                        this.fields.interest_amount = parseFloat(total_interest_amount);
                        this.fields.total_installment_amount = parseFloat(total_installment_amount);
                        this.total_principle_amount = Math.round(total_principle_amount);
                    }, 1000);
                }
            }
        },

        newInterest()
        {
            this.interestData = [];
            this.interestData = this.fields.interest_info;
            this.newInterestModal = true;
        },

        saveInterestData()
        {
            this.fields.interest_info = this.interestData;
            this.fields.interest_rate = this.fields.interest_info[this.fields.interest_info.length - 1].interest_rate;
            let new_int_rate_date = this.fields.interest_info[this.fields.interest_info.length - 1].date;
            const baseDate = new Date(new_int_rate_date);
            const last_status_index = this.paymentData.findIndex(item =>
                new Date(item.end_date) > baseDate
            );

            this.newInterestModal = false;
            let installment_rate = 0;
            let per_year_installment = parseInt(this.fields.total_installment - last_status_index)/parseFloat(this.fields.total_years);
            let per_year_interest_rate = (parseFloat(this.fields.interest_rate)/parseFloat(per_year_installment))/100;

            if(parseFloat(per_year_installment) > 0 && parseFloat(per_year_interest_rate) > 0){
                installment_rate = (1- Math.pow((1/(1+parseFloat(per_year_interest_rate))),
                parseInt(Object.values(this.paymentData).filter(item => parseInt(item.status) === 0).length - last_status_index)))/parseFloat(per_year_interest_rate);

                // console.log(parseInt(Object.values(this.paymentData).filter(item => parseInt(item.status) === 0).length));
            }
            
            let opening_amount = this.paymentData[last_status_index > 0 ? last_status_index-1 : last_status_index].closing_amount;
            
            console.log(last_status_index+', '+opening_amount+', '+installment_rate+', '+per_year_installment+', '+per_year_interest_rate);

            let installment_amount = parseFloat(installment_rate) > 0 ? (parseFloat(opening_amount)/parseFloat(installment_rate)).toFixed(2) : 0;
            // console.log(`per_year_installment: ${per_year_installment}\nper_year_interest_rate: ${per_year_interest_rate}\ninstallment_rate: ${installment_rate}\nopening_amount:${opening_amount}\ninstallment_amount: ${installment_amount}`);            

            this.paymentData.forEach((item, i) => {
                console.log(i);
                // console.log(item.end_date, new_int_rate_date, opening_amount);
                if(i >= last_status_index && parseInt(item.status) === 0){
                    item.opening_amount = opening_amount;
                    item.installment_amount = installment_amount;
                    item.interest_rate = this.fields.interest_rate;
                    item.interest_amount = (((parseFloat(opening_amount) * parseFloat(this.fields.interest_rate))/100)/parseFloat(per_year_installment)).toFixed(2);
                    item.principle_amount = parseFloat(installment_amount) - parseFloat(item.interest_amount);
                    item.closing_amount = (parseFloat(opening_amount) - parseFloat(item.principle_amount)) > 1 ?
                    (parseFloat(opening_amount) - parseFloat(item.principle_amount)).toFixed(2) : 0;
                    item.per_day_interest = parseFloat(item.interest_amount/item.tenor_days);
                    if(parseFloat(opening_amount) > 0){
                        opening_amount = item.closing_amount;
                    }
                }
            });
            this.fields.interest_amount = Object.values(this.paymentData).reduce((total,item) => parseFloat(total) + parseFloat(item.interest_amount),0);
            this.fields.total_installment_amount = Object.values(this.paymentData).reduce((total,item) => parseFloat(total) + parseFloat(item.installment_amount),0);
            this.total_principle_amount = Math.round(Object.values(this.paymentData).reduce((total,item) => parseFloat(total) + parseFloat(item.principle_amount),0));
            
        },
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
</style>

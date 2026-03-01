<template>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="font-weight-bold">Entry Items</h4>
                    <button class="btn btn-primary" @click="newVoucherCreate">
                        <i class="fa fa-plus"></i>
                    </button>
                </div>
                <div class="card-body">
                    <div class="row filter-form-custom-container">
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <v-select multiple :options="attributes.units"
                                    label="hr_unit_short_name" placeholder="Select Please"
                                    id="unit_id" :reduce="(unit) => unit.hr_unit_id"
                                    v-model="options.filter.unit_id"
                                ></v-select>
                                <label for="unit_id">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>Reference/Code</label>
                                <input class="form-control" type="text" placeholder="Reference/Code" v-model.lazy="options.filter.code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>Cheque No</label>
                                <input class="form-control" type="text" placeholder="Cheque No" v-model.lazy="options.filter.cheque_no">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>Amount</label>
                                <input class="form-control" type="text" placeholder="Amount" v-model.lazy="options.filter.amount">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>USD</label>
                                <input class="form-control" type="text" placeholder="Amount" v-model.lazy="options.filter.usd">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>Narration</label>
                                <input class="form-control" type="text" placeholder="Narration" v-model.lazy="options.filter.narration">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>Ledger Code</label>
                                <input class="form-control" type="text"  placeholder="Ledger Code" v-model.lazy="options.filter.ledger_code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>From Date</label>
                                <input class="form-control" placeholder="From Date" type="date" v-model.lazy="options.filter.from_date">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group has-float-label">
                                <label>To Date</label>
                                <input class="form-control" placeholder="To Date" type="date" v-model.lazy="options.filter.to_date">
                            </div>
                        </div>
                        <div class="col-md-6 text-right">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                                <div id="filter-button-div"></div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-bordered table-hover table-striped mb-0">
                                <thead>
                                    <tr class="text-center">
                                        <th>Sl</th>
                                        <th>Unit</th>
                                        <th>Date</th>
                                        <th>Code</th>
                                        <th>Dr Ledger</th>
                                        <th>Cr Ledger</th>
                                        <th width="500">Source</th>
                                        <th>Dr Amount</th>
                                        <th>Cr Amount</th>
                                        <th>#</th>
                                    </tr>    
                                </thead>
                                <tbody>
                                    <tr class="text-center" v-if="dataLoading">
                                        <th colspan="10">Data Loading. Please wait...</th>
                                    </tr>
                                    <tr v-else v-for="(dt, i) in entryData" :key="i">
                                        <td class="text-center">{{ i+1 }}</td>
                                        <td class="text-center">{{ dt.unit?.hr_unit_short_name }}</td>
                                        <td class="text-center">{{ dt.date }}</td>
                                        <td class="text-center">{{ dt.code }}</td>
                                        <td><a class="text-primary" @click="journalView(dt.id)">{{ getCodes(dt.items, 'D') }}</a></td>
                                        <td><a class="text-primary" @click="journalView(dt.id)">{{ getCodes(dt.items, 'C') }}</a></td>
                                        <td>{{ dt.notes }}</td>
                                        <td class="text-right">{{ dt.debit }}</td>
                                        <td class="text-right">{{ dt.credit }}</td>
                                        <td class="text-center">
                                            <a v-if="attributes.entry_edit" @click="editJournal(dt.id)" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i></a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row row-pagination pt-3" v-if="dataLoading === false">
                        <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-end">
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getEntryList(options.links.first)"> <i class="las la-angle-double-left"></i> First </a>
                                    </li>
                                    <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getEntryList(options.links.prev)" title="Previous">
                                            <i class="las la-angle-left"></i>
                                        </a>
                                    </li>

                                    <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                        <li class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                            <a class="page-link" @click.prevent="getEntryList(pagination.url)">
                                                {{ pagination.label }}
                                            </a>
                                        </li>
                                    </template>

                                    <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                        <a class="page-link" title="Next" @click.prevent="getEntryList(options.links.next)">
                                            <i class="las la-angle-right"></i>
                                        </a>
                                    </li>
                                    <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                        <a class="page-link" @click.prevent="getEntryList(options.links.last)"> Last <i class="las la-angle-double-right"></i> </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <PaymentJournal v-if="journalModal" :item="journal_data" :entry_ids="entry_ids" :vat_tax="vat_tax_journal_data" @hideModal="journalModal = false" />

        <div
            v-if="createVoucherModal"
            id="right_modal_item_2"
            role="dialog"
            aria-labelledby="right_modal_item_2"
            class="modal right fade show"
            aria-modal="true"
            style="display: block; background: rgba(0, 0, 0, 0.5)"
        >
            <div class="modal-dialog modal-xl right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header align-items-center">
                        <h5 class="modal-title capitalize" id="modal-title-right">
                        <i class="fa fa-edit"></i> Create Voucher
                        </h5>
                        <a @click="createVoucherModal = false">
                        <i class="fa fa-times-circle text-danger fa-2x"></i>
                        </a>
                    </div>
                    <div class="modal-body pt-0">
                        <div class="modal-content-result content-result" id="body_result_section">
                            <div class="row" v-if="createVoucherModalLoader">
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
                            <template v-else>
                                <div class="row mt-4">
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <v-select
                                                :options="journalTypes"
                                                label="label"
                                                placeholder="Select Please"
                                                :reduce="(dt) => dt.value"
                                                v-model="fields.journal_type"
                                            ></v-select>
                                            <label>Type</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <v-select
                                                :options="attributes.units"
                                                label="hr_unit_short_name"
                                                placeholder="Select Please"
                                                id="fields_unit_id"
                                                :reduce="(unit) => unit.hr_unit_id"
                                                @input="getUnitCostCenter"
                                                v-model="fields.unit_id"
                                            ></v-select>
                                            <label for="fields_unit_id">Unit</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <label>Reference No</label>
                                            <input
                                                class="form-control"
                                                placeholder="Reference No"
                                                type="text"
                                                v-model="fields.number"
                                            />
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label">
                                            <label>Date</label>
                                            <input
                                                class="form-control"
                                                :max="fields.max_date"
                                                placeholder="Date"
                                                type="date"
                                                v-model="fields.date"
                                            />
                                        </div>
                                    </div>                    
                                </div>
                                <template v-if="parseFloat(fields.entries.length) > 0">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr class="text-center">
                                                <th class="py-1">Cost Center</th>
                                                <th class="py-1">Ledger</th>
                                                <th class="py-1"></th>
                                                <th class="py-1"></th>
                                                <th class="py-1">Debit</th>
                                                <th class="py-1">Credit</th>
                                                <th class="py-1">#</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row, i) in fields.entries" :key="i">
                                                <td width="250">
                                                    <v-select
                                                        v-model="row.cost_center_id"
                                                        placeholder="Choose Cost Center..."
                                                        :options="unit_cost_centers"
                                                        label="name"
                                                        :reduce="(cc) => cc.id"
                                                        @input="handleCostCenterChange(i, $event)"
                                                    ></v-select>
                                                </td>
                                                <td>
                                                    <v-select
                                                        :options="attributes.coa_ids"
                                                        label="name"
                                                        placeholder="Select Please"
                                                        :reduce="(coa) => coa.id"
                                                        v-model="row.coa_id"
                                                        @input="toggle_supplier(row)"
                                                    ></v-select>
                                                </td>
                                                <td>
                                                    <v-select v-if="row.supplier_show_hide"
                                                        :options="attributes.suppliers"
                                                        label="sup_name"
                                                        placeholder="Select Please"
                                                        :reduce="(sp) => sp.sup_id"
                                                        v-model="row.supplier_id"
                                                    ></v-select>
                                                    <v-select v-if="row.employee_show_hide"
                                                        :options="attributes.employees"
                                                        label="name"
                                                        placeholder="Select Please"
                                                        :reduce="(emp) => emp.id"
                                                        v-model="row.employee_id"
                                                    ></v-select>
                                                </td>
                                                <td>
                                                    <v-select v-if="row.vehicle_show_hide"
                                                        :options="attributes.vehicles"
                                                        label="vehicle_no"
                                                        placeholder="Select Please"
                                                        :reduce="(v) => v.id"
                                                        v-model="row.vehicle_id"
                                                    ></v-select>
                                                </td>
                                                <td width="150">
                                                    <input
                                                        v-model="row.debit"
                                                        type="number"
                                                        class="form-control text-right px-0"
                                                    />
                                                </td>
                                                <td width="150">
                                                    <input
                                                        v-model="row.credit"
                                                        type="number"
                                                        class="form-control text-right px-0"
                                                    />
                                                </td>
                                                <td class="text-center" width="65">
                                                    <a @click="removeEntryItem(i)">
                                                        <i class="fa fa-times-circle fa-2x text-danger"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-right font-weight-bold">Total</td>
                                                <td>
                                                    <input
                                                    v-model="totalDebit"
                                                    readonly
                                                    disabled
                                                    class="form-control font-weight-bold text-right"
                                                    :class="{
                                                        'bg-danger': parseFloat(totalDebit) != parseFloat(totalCredit),
                                                        'bg-success': parseFloat(totalDebit) == parseFloat(totalCredit)
                                                    }"
                                                    />
                                                </td>
                                                <td>
                                                    <input
                                                    v-model="totalCredit"
                                                    readonly
                                                    disabled
                                                    class="form-control font-weight-bold text-right"
                                                    :class="{
                                                        'bg-danger': parseFloat(totalDebit) != parseFloat(totalCredit),
                                                        'bg-success': parseFloat(totalDebit) == parseFloat(totalCredit)
                                                    }"
                                                    />
                                                </td>
                                                <td class="text-center">
                                                    <a @click="addMoreEntryItem">
                                                        <i class="fa fa-plus-circle fa-2x text-primary"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="text-right font-weight-bold">Different</td>
                                                <td class="text-right">
                                                    {{ totalCredit - totalDebit > 0 ? totalCredit - totalDebit : '' }}
                                                </td>
                                                <td class="text-right">
                                                    {{ totalDebit - totalCredit > 0 ? totalDebit - totalCredit : '' }}
                                                </td>
                                                <td class="text-center"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="4">
                                                    <div class="form-group has-float-label mb-0">
                                                        <label>Narration</label>
                                                        <textarea v-model="fields.notes" class="form-control h-100"></textarea>
                                                    </div>
                                                </td>
                                                <td colspan="3">
                                                    <button
                                                        class="btn btn-primary btn-sm btn-block"
                                                        :disabled="dataSubmitLoader"
                                                        @click="dataSubmit"
                                                    >
                                                        <i class="fa fa-spin fa-spinner" v-if="dataSubmitLoader"></i>
                                                        Submit
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </template>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import PaymentJournal from "./../../Bill-Booking/PaymentJournal.vue";
export default {
    name: "AssetCategory",
    components:{PaymentJournal},
    data() {
        const today = new Date().toISOString().split("T")[0];
        return {
            today: today,
            journalModal:false,
            dataLoading: false,
            createVoucherModal: false,
            createVoucherModalLoader: false,
            dataSubmitLoader: false,
            unit_cost_centers: [],
            md_sir_cost_centers: [],
            toggle_sup: [],
            toggle_vehicle: [],
            toggle_employee: [],
            journalTypes: [
                { label: "Journal", value: 5 },
                { label: "Payment", value: 4 },
                { label: "Receipt", value: 3 },
            ],
            fields: {
                unit_id: "",
                notes: "",
                journal_type: "",
                date: today,
                max_date: today,
                number: "",
                entries: [
                    { label: "test-1", supplier_show_hide: false, vehicle_show_hide: false, employee_show_hide: false }, 
                    { label: "test-2", supplier_show_hide: false, vehicle_show_hide: false, employee_show_hide: false }
                ],
            },
            entryData: [],
            checkPerPage: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            options:{
                meta: {},
                links: {},
                request: {
                    per_page: 100,
                    search: "",
                },
                filter: {
                    unit_id:[],
                    from_date:'',
                    to_date:'',
                    cheque_no:'',
                    amount: '',
                    narration:'',
                    code:'',
                    ledger_code:''
                },
            }
        }
    },
    props: ['attributes'],
    created() {
        this.toggle_sup = this.attributes.supplier_ledger_selection_coa_ids;
        this.toggle_vehicle = this.attributes.vehicle_selection_coa_ids;
        this.toggle_employee = this.attributes.employee_selection_coa_ids;
        this.md_sir_cost_centers = this.attributes.md_sir_cost_centers;
        this.getEntryList();
    },
    watch: {
        "options.request.per_page": function () {
            this.getEntryList();
        },
        "options.filter.unit_id": function () {
            this.getEntryList();
        },
        "options.filter.from_date": function () {
            this.getEntryList();
        },
        "options.filter.to_date": function () {
            this.getEntryList();
        },
        "options.filter.cheque_no": function () {
            this.getEntryList();
        },
        "options.filter.amount": function () {
            this.getEntryList();
        },
        "options.filter.usd": function () {
            this.getEntryList();
        },
        "options.filter.narration": function () {
            this.getEntryList();
        },
        "options.filter.code": function () {
            this.getEntryList();
        },
        "options.filter.ledger_code": function () {
            this.getEntryList();
        },
    },
    computed: {
        totalDebit() {
            return this.fields.entries
            .reduce((sum, row) => {
                return sum + (parseFloat(row.debit) || 0);
            }, 0)
            .toFixed(2);
        },

        // Grand total across all rows and all cost centers
        totalCredit() {
            return this.fields.entries
            .reduce((sum, row) => {
                return sum + (parseFloat(row.credit) || 0);
            }, 0)
            .toFixed(2);
        },
    },
    methods: {
        handleCostCenterChange(index, value) {
            // যদি প্রথম row change হয়
            if (index === 0) {
                this.fields.entries.forEach((row, i) => {
                    if (i !== 0) {
                        row.cost_center_id = value;
                    }
                });
            }
        },
        toggle_supplier(row){
            console.log(row.coa_id);
            if(this.toggle_sup.includes(parseInt(row.coa_id))){
                row.supplier_show_hide = true;
            } else {
                row.supplier_show_hide = false;
                row.supplier_id = null;
            }

            if(this.toggle_vehicle.includes(parseInt(row.coa_id))){
                row.vehicle_show_hide = true;
            } else {
                row.vehicle_show_hide = false;
                row.vehicle_id = null;
            }

            if(this.toggle_employee.includes(parseInt(row.coa_id))){
                row.employee_show_hide = true;
            } else {
                row.employee_show_hide = false;
                row.employee_id = null;
            }
        },
        async newVoucherCreate() {
            this.createVoucherModal = true;
            console.log(this.today);
            this.fields = {
                unit_id: "",
                journal_type: "",
                date: this.today,
                max_date: this.today,
                notes: "",
                number: "",
                entries: [
                    { label: "test-1", supplier_show_hide: false, vehicle_show_hide: false, employee_show_hide: false },
                    { label: "test-2", supplier_show_hide: false, vehicle_show_hide: false, employee_show_hide: false }
                ],
            };
        },
        async dataSubmit() {
            let flag = 0;
            if (this.fields.journal_type == "") {
                return $.notify("Voucher Type is required", "error");
            }
            if (this.fields.unit_id == "") {
                return $.notify("Unit is required", "error");
            }
            if (this.fields.date == "") {
                return $.notify("Date is required", "error");
            }
            if (this.totalDebit == 0) {
                return $.notify("Debit value must be greater than 0", "error");
            }
            if (this.totalCredit == 0) {
                return $.notify("Credit value must be greater than 0", "error");
            }
            if (
                parseInt(this.totalDebit) > 0 &&
                parseInt(this.totalCredit) > 0 &&
                parseInt(this.totalDebit) != parseInt(this.totalCredit)
            ) {
                return $.notify("Debit and Credit value not same", "error");
            }
            this.dataSubmitLoader = true;
            await axios .post("/accounting/entry-save", this.fields).then((rsp) => {
                console.log(rsp);
                if (rsp.data.status === "success") {
                    this.dataSubmitLoader = false;
                    // this.createVoucherModal = false;
                    console.log(rsp.data.ids);
                    this.getEntryList();
                    this.journalView(rsp.data.ids);
                    console.log(this.fields.entries);
                    this.fields.entries = this.fields.entries.map(item => ({
                        ...item,
                        debit: "",
                        credit: ""
                    }));

                    this.fields = {
                        unit_id: this.fields.unit_id,
                        journal_type: this.fields.journal_type,
                        date: this.fields.date,
                        max_date: this.today,
                        notes: this.fields.notes,
                        number: "",
                        entries: this.fields.entries
                    };
                } else {
                    $.notify(rsp.data.message, "error");
                    this.dataSubmitLoader = false;
                }
            }).catch((err) => {
                this.dataSubmitLoader = false;
                console.log(err);
            });
        },
        addMoreEntryItem() {
            this.fields.entries.push({cost_center_id: this.fields.entries[0].cost_center_id, label: "test", supplier_show_hide: false, vehicle_show_hide: false, employee_show_hide: false });
        },
        removeEntryItem(index) {
            this.fields.entries.splice(index, 1);
        },
        getUnitCostCenter() {
            this.unit_cost_centers = this.attributes.cost_centers.filter(
                (item) => parseInt(item.hr_unit_id) === parseInt(this.fields.unit_id)
            );

            if(parseInt(this.fields.unit_id) > 1){
                const extra = this.md_sir_cost_centers.slice(0, 5);
                this.unit_cost_centers.push(...extra);
            }
        },
        async getEntryList(url){
            this.dataLoading = true;
            this.entryData = [];
            await axios.get((url ? url : '/accounting/get-entry-list'), { params: Object.assign(this.options.request, this.options.filter) })
            .then((rsp) => {
                console.log(rsp);
                this.dataLoading = false;
                this.entryData = rsp.data.data;
                this.options.links = rsp.data.links;
                this.options.meta = rsp.data.meta;
                console.log(this.entryData);
            });
        },
        getCodes(items, type){
            if(type == 'D'){
                const codes = items.map(i => (i.debit_credit == 'D' ? i.chart_of_account?.code : '')).filter(Boolean).join(', ');
                return codes;
            } else if(type == 'C'){
                const codes = items.map(i => (i.debit_credit == 'C' ? i.chart_of_account?.code : '')).filter(Boolean).join(', ');
                return codes;
            }
        },
        journalView(data){
            this.entry_ids = [data];
            this.vat_tax_journal_data = 0;
            this.journalModal = true;
            this.journal_data = data;
        },
        loadPerPageData(value) {
            this.checkPerPage = value;
            this.options.request.per_page = value === "All" ? this.options.meta.total : value;
        },
        refreshTable() {
            this.options.request.search = "";
            this.options.filter = {
                unit_id:[],
                from_date:'',
                to_date:'',
                cheque_no:'',
                amount: '',
                narration:'',
                code:'',
                ledger_code:''
            },
            this.getEntryList();
        },
        editJournal(id){
            window.location = '/accounting/entries/'+id+'/edit?type=manual';
        }
    }
}
</script>
<style scoped>
.form-control, .btn{
    border-radius: 0 !important;
    height: 33px !important;
    overflow: hidden !important;
}
.right-modal-width{
    width: 100% !important;
}
:deep(.v-select .vs__selected){
    flex: 0 0 auto;
    width: max-content;
    white-space: nowrap;
    padding: 3px 5px;
}
:deep(.vs__dropdown-toggle){
    border-radius: 0 !important;
    overflow: hidden !important;
    height: 33px !important;
}
.h-100{height: 100px !important;}
</style>
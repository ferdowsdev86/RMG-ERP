<template>
  <div class="row">
    <div class="col-md-12">
      <div class="card card-info">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="font-weight-bold">Voucher List</h4>
          <button class="btn btn-primary" @click="newVoucherCreate">
            <i class="fa fa-plus"></i>
          </button>
        </div>
        <div class="card-body">
          <div class="row filter-form-custom-container">
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <v-select
                  multiple
                  :options="attributes.units"
                  label="hr_unit_short_name"
                  placeholder="Select Please"
                  id="unit_id"
                  :reduce="(unit) => unit.hr_unit_id"
                  v-model="options.filter.unit_id"
                ></v-select>
                <label for="unit_id">Unit</label>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <label>Reference/Code</label>
                <input
                  class="form-control"
                  type="text"
                  placeholder="Reference/Code"
                  v-model.lazy="options.filter.code"
                />
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <label>Cheque No</label>
                <input
                  class="form-control"
                  type="text"
                  placeholder="Cheque No"
                  v-model.lazy="options.filter.cheque_no"
                />
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <label>Amount</label>
                <input
                  class="form-control"
                  type="text"
                  placeholder="Amount"
                  v-model.lazy="options.filter.amount"
                />
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <label>USD</label>
                <input
                  class="form-control"
                  type="text"
                  placeholder="Amount"
                  v-model.lazy="options.filter.usd"
                />
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <label>Narration</label>
                <input
                  class="form-control"
                  type="text"
                  placeholder="Narration"
                  v-model.lazy="options.filter.narration"
                />
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <label>From Date</label>
                <input
                  class="form-control"
                  placeholder="From Date"
                  type="date"
                  v-model.lazy="options.filter.from_date"
                />
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <label>To Date</label>
                <input
                  class="form-control"
                  placeholder="To Date"
                  type="date"
                  v-model.lazy="options.filter.to_date"
                />
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group has-float-label">
                <v-select
                  multiple
                  :options="attributes.coa_ids"
                  label="name"
                  placeholder="Select Please"
                  id="coa_id"
                  :reduce="(coa) => coa.id"
                  v-model="options.filter.coa_id"
                ></v-select>
                <label for="coa_id">Ledger</label>
              </div>
            </div>
            <div class="col-md-3">
              <button
                class="btn btn-danger"
                @click="getEntryIds"
                v-if="parseFloat(this.approvalData.ids.length) > 0"
                :disabled="saveBtnDisable"
              >
                <i class="fa fa-spin fa-spinner" v-if="saveBtnLoader"></i>
                <i class="fa fa-save" v-else></i> Delete
              </button>
            </div>
            <div class="col-md-2 text-right">
              <div class="btn-group" role="group">
                <button
                  id="per-page-dropdown"
                  type="button"
                  class="btn btn-outline-primary btn-sm dropdown-toggle"
                  data-toggle="dropdown"
                  aria-haspopup="true"
                  aria-expanded="false"
                >
                  {{ checkPerPage !== "" ? checkPerPage : options.request.per_page }}
                </button>
                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                  <a
                    v-for="(show_per_page, show_per_page_index) in showPerPage"
                    :key="show_per_page_index"
                    class="dropdown-item"
                    @click.prevent="loadPerPageData(show_per_page)"
                    >{{ show_per_page }}</a
                  >
                </div>
                <div id="filter-button-div"></div>
              </div>
              <a
                href="javascript:void(0)"
                @click.prevent="refreshTable"
                class="btn btn-primary btn-sm ml-2"
              >
                <i class="la la-refresh"></i> Refresh
              </a>
            </div>
          </div>

          <div
            class="row"
            v-if="
              parseFloat(this.approvalData.ids.length) > 0 &&
              parseFloat(this.options.filter.coa_id.length) === 1
            "
          >
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <v-select
                  :options="attributes.coa_ids"
                  label="name"
                  placeholder="Select Please"
                  id="dr_coa_id"
                  :reduce="(coa) => coa.id"
                  v-model="ledger_change.dr_coa_id"
                ></v-select>
                <label for="dr_coa_id">Debit Ledger</label>
              </div>
            </div>
            <div class="col-md-2">
              <button
                class="btn btn-primary"
                @click="headChange"
                :disabled="headChangeLoader"
              >
                <i class="fa fa-spin fa-spinner" v-if="headChangeLoader"></i> Submit
              </button>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <table class="table table-bordered table-hover table-striped mb-0">
                <thead>
                  <tr class="text-center">
                    <th>Sl</th>
                    <th>
                      <div class="custom-control custom-checkbox">
                        <input
                          type="checkbox"
                          class="custom-control-input"
                          id="select_all"
                          v-model="selectAll"
                          @click="select_all()"
                        />
                        <label
                          class="custom-control-label font-weight-bold"
                          for="select_all"
                        ></label>
                      </div>
                    </th>
                    <th>Unit</th>
                    <th>Date</th>
                    <th>Code</th>
                    <th>Dr Ledger</th>
                    <th>Cr Ledger</th>
                    <th width="500">Source</th>
                    <th>Dr</th>
                    <th>Cr</th>
                    <th>#</th>
                  </tr>
                </thead>
                <tbody>
                  <tr class="text-center" v-if="dataLoading">
                    <th colspan="10">Data Loading. Please wait...</th>
                  </tr>
                  <template v-else>
                    <tr v-for="(dt, i) in entryData" :key="i">
                      <td class="text-center">{{ i + 1 }}</td>
                      <td class="text-center">
                        <div class="custom-control custom-checkbox">
                          <input
                            type="checkbox"
                            class="custom-control-input"
                            :id="`select_all_${dt.id}`"
                            @change="select_single_item()"
                            v-model="approvalData.ids"
                            :value="dt.id"
                          />
                          <label
                            class="custom-control-label"
                            :for="`select_all_${dt.id}`"
                          ></label>
                        </div>
                      </td>
                      <td class="text-center">{{ dt.unit?.hr_unit_short_name }}</td>
                      <td class="text-center">{{ dt.date }}</td>
                      <td class="text-center">{{ dt.code }}</td>
                      <td>
                        <a class="text-primary" @click="journalView(dt.id)">{{
                          getCodes(dt.items, "D")
                        }}</a>
                      </td>
                      <td>
                        <a class="text-primary" @click="journalView(dt.id)">{{
                          getCodes(dt.items, "C")
                        }}</a>
                      </td>
                      <td>{{ dt.notes }}</td>
                      <td class="text-right">{{ dt.debit }}</td>
                      <td class="text-right">{{ dt.credit }}</td>
                      <td class="text-center">
                        <a class="text-primary" @click="journalView(dt.id, 'edit')"
                          ><i class="fa fa-edit"></i
                        ></a>
                      </td>
                    </tr>
                  </template>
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
                  <li
                    class="page-item"
                    :class="options.meta.current_page === 1 ? 'disabled' : ''"
                  >
                    <a
                      class="page-link"
                      @click.prevent="getEntryList(options.links.first)"
                    >
                      <i class="las la-angle-double-left"></i> First
                    </a>
                  </li>
                  <li
                    class="page-item"
                    :class="options.meta.current_page === 1 ? 'disabled' : ''"
                  >
                    <a
                      class="page-link"
                      @click.prevent="getEntryList(options.links.prev)"
                      title="Previous"
                    >
                      <i class="las la-angle-left"></i>
                    </a>
                  </li>

                  <template
                    v-for="(pagination, pagination_index) in options.links
                      .pagination_links"
                  >
                    <li
                      class="page-item"
                      :class="[
                        pagination.active === true
                          ? 'active'
                          : pagination.url === null
                          ? 'disabled'
                          : '',
                      ]"
                      :key="pagination_index"
                    >
                      <a class="page-link" @click.prevent="getEntryList(pagination.url)">
                        {{ pagination.label }}
                      </a>
                    </li>
                  </template>

                  <li
                    class="page-item"
                    :class="
                      options.meta.last_page === options.meta.current_page
                        ? 'disabled'
                        : ''
                    "
                  >
                    <a
                      class="page-link"
                      title="Next"
                      @click.prevent="getEntryList(options.links.next)"
                    >
                      <i class="las la-angle-right"></i>
                    </a>
                  </li>
                  <li
                    class="page-item"
                    :class="
                      options.meta.last_page === options.meta.current_page
                        ? 'disabled'
                        : ''
                    "
                  >
                    <a
                      class="page-link"
                      @click.prevent="getEntryList(options.links.last)"
                    >
                      Last <i class="las la-angle-double-right"></i>
                    </a>
                  </li>
                </ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div
      v-if="createVoucherModal"
      id="right_modal_item"
      role="dialog"
      aria-labelledby="right_modal_item"
      class="modal right fade show"
      aria-modal="true"
      style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
      <div class="modal-dialog modal-lg right-modal-width" role="document">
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
                      <v-select
                        :options="attributes.currencies"
                        label="code"
                        placeholder="Select Please"
                        id="currency_id"
                        :reduce="(c) => c.id"
                        v-model="fields.currency_id"
                      ></v-select>
                      <label for="currency_id">Currency</label>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group has-float-label">
                      <label>Date</label>
                      <input
                        class="form-control"
                        :max="fields.date"
                        placeholder="Date"
                        type="date"
                        v-model="fields.date"
                      />
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group has-float-label">
                      <label>Narration</label>
                      <input
                        class="form-control"
                        placeholder="Narration"
                        type="text"
                        v-model="fields.notes"
                      />
                    </div>
                  </div>
                </div>
                <template v-if="parseFloat(fields.entries.length) > 0">
                  <fieldset class="border-1 p-4">
                    <div
                      class="form-group row align-items-center"
                      v-for="(row, i) in fields.entries"
                      :key="i"
                    >
                      <div class="col-lg-1 text-center">
                        <a @click="removeEntryItem(i)">
                          <i class="fa fa-times-circle fa-2x text-danger"></i>
                        </a>
                      </div>
                      <div class="col-lg-2">
                        <div class="form-group has-float-label select-search-group mb-0">
                          <v-select
                            v-model="row.cost_center_id"
                            placeholder="Choose Cost Center..."
                            :options="unit_cost_centers"
                            label="name"
                            :reduce="(cc) => cc.id"
                          ></v-select>
                          <label>Cost Center</label>
                        </div>
                      </div>
                      <div class="col-md-3">
                        <div class="form-group has-float-label mb-0">
                          <v-select
                            :options="attributes.coa_ids"
                            label="name"
                            placeholder="Select Please"
                            :reduce="(coa) => coa.id"
                            v-model="row.coa_id"
                            @input="toggle_supplier(row)"
                          ></v-select>
                          <label for="coa_id">Ledger</label>
                        </div>
                      </div>
                      <div class="col-md-2">
                        <div class="form-group has-float-label mb-0" v-if="row.supplier_show_hide">
                          <v-select
                            :options="attributes.suppliers"
                            label="sup_name"
                            placeholder="Select Please"
                            :reduce="(sp) => sp.sup_id"
                            v-model="row.supplier_id"
                          ></v-select>
                          <label for="supplier_id">Supplier</label>
                        </div>
                      </div>
                      <div class="col-lg-2">
                        <div class="form-group has-float-label mb-0">
                          <input
                            v-model="row.debit"
                            type="number"
                            class="form-control text-right"
                          />
                          <label>Debit</label>
                        </div>
                      </div>
                      <div class="col-lg-2">
                        <div class="form-group has-float-label mb-0">
                          <input
                            v-model="row.credit"
                            type="number"
                            class="form-control text-right"
                          />
                          <label>Credit</label>
                        </div>
                      </div>
                    </div>
                    <div class="form-group row align-items-center">
                      <div class="col-lg-1 text-center">
                        <a @click="addMoreEntryItem">
                          <i class="fa fa-plus-circle fa-2x text-primary"></i>
                        </a>
                      </div>
                      <div class="col-lg-2"></div>
                      <div class="col-md-3 font-weight-bold text-right">Total</div>
                      <div class="col-lg-2">
                        <input
                          v-model="totalDebit"
                          readonly
                          disabled
                          class="form-control font-weight-bold text-right"
                        />
                      </div>
                      <div class="col-lg-2 font-weight-bold text-right">
                        <input
                          v-model="totalCredit"
                          readonly
                          disabled
                          class="form-control font-weight-bold text-right"
                        />
                      </div>
                    </div>
                  </fieldset>
                  <div class="row pt-2 align-items-center">
                    <div class="col-md-1"></div>
                    <div class="col-md-2">
                      <button
                        class="btn btn-primary btn-sm btn-block"
                        :disabled="dataSubmitLoader"
                        @click="dataSubmit"
                      >
                        <i class="fa fa-spin fa-spinner" v-if="dataSubmitLoader"></i>
                        Submit
                      </button>
                    </div>
                  </div>
                </template>
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
    <AuditEntryView
      v-if="journalModal"
      :item="journal_data"
      :entry_ids="entry_ids"
      :vat_tax="vat_tax_journal_data"
      @hideModal="journalModal = false"
    />

    <JournalView
      v-if="journalViewModal"
      :item="journal_data"
      :entry_ids="entry_ids"
      :vat_tax="vat_tax_journal_data"
      @hideModal="journalViewModal = false"
    />
  </div>
</template>

<script>
import AuditEntryView from "./../Bill-Booking/AuditEntryView.vue";
import JournalView from "./Report/JournalView.vue";
export default {
  name: "AuditDataTransfer",
  components: { AuditEntryView, JournalView },
  data() {
    const today = new Date().toISOString().split("T")[0];
    return {
      saveBtnLoader: false,
      headChangeLoader: false,
      saveBtnDisable: false,
      createVoucherModal: false,
      createVoucherModalLoader: false,
      dataSubmitLoader: false,
      journalModal: false,
      journalViewModal: false,
      dataLoading: false,
      entryData: [],
      ledger_change: {},
      unit_cost_centers: [],
      toggle_sup: [],
      journalTypes: [
        { label: "Journal", value: 5 },
        { label: "Payment", value: 4 },
        { label: "Receipt", value: 3 },
      ],
      selectAll: false,
      approvalData: {
        ids: [],
      },
      fields: {
        unit_id: "",
        notes: "",
        journal_type: "",
        date: today,
        entries: [{ label: "test-1", supplier_show_hide: false }, { label: "test-2", supplier_show_hide: false }],
      },
      checkPerPage: "",
      showPerPage: [10, 20, 30, 50, 100, "All"],
      options: {
        meta: {},
        links: {},
        request: {
          per_page: 100,
          search: "",
        },
        filter: {
          unit_id: [],
          from_date: "",
          to_date: "",
          cheque_no: "",
          amount: "",
          narration: "",
          code: "",
          coa_id: "",
        },
      },
    };
  },
  props: ["attributes"],
  created() {
    this.toggle_sup = this.attributes.supplier_ledger_selection_coa_ids;
    this.getEntryList();
  },
  watch: {
    "options.request.per_page": function () {
      this.getEntryList();
    },
    "options.filter.unit_id": function () {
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
    "options.filter.coa_id": function () {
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
    toggle_supplier(row){
      console.log(row.coa_id);
      if(this.toggle_sup.includes(parseInt(row.coa_id))){
        row.supplier_show_hide = true;
      } else {
        row.supplier_show_hide = false
      }
    },
    async headChange() {
      this.headChangeLoader = true;
      this.ledger_change.ids = this.approvalData.ids;
      this.ledger_change.from_id = this.options.filter.coa_id;
      await axios
        .post("/audit/entry-head-change", this.ledger_change)
        .then((rsp) => {
          console.log(rsp);
          if (rsp.data == 1) {
            this.getEntryList();
            this.ledger_change = {};
          } else {
            $.notify("Something wrong, please try later", "error");
          }

          this.headChangeLoader = false;
        })
        .catch((err) => {
          this.headChangeLoader = false;
          console.log(err);
        });
    },
    async newVoucherCreate() {
      this.createVoucherModal = true;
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
        this.totalDebit > 0 &&
        this.totalCredit > 0 &&
        this.totalDebit != this.totalCredit
      ) {
        return $.notify("Debit and Credit value not same", "error");
      }
      this.dataSubmitLoader = true;
      await axios
        .post("/audit/entry-save", this.fields)
        .then((rsp) => {
          console.log(rsp);
          if (rsp.data.status === "success") {
            this.dataSubmitLoader = false;
            // this.createVoucherModal = false;
            this.getEntryList();
            this.fields = {
              unit_id: "",
              notes: "",
              journal_type: "",
              date: this.today,
              entries: [{ label: "test-1", supplier_show_hide: false }, { label: "test-2", supplier_show_hide: false }],
            };
          } else {
            $.notify(rsp.data.message, "error");
            this.dataSubmitLoader = false;
          }
        })
        .catch((err) => {
          this.dataSubmitLoader = false;
          console.log(err);
        });
    },
    addMoreEntryItem() {
      this.fields.entries.push({ label: "test", supplier_show_hide: false });
    },
    removeEntryItem(index) {
      this.fields.entries.splice(index, 1);
    },
    getUnitCostCenter() {
      this.unit_cost_centers = this.attributes.cost_centers.filter(
        (item) => parseInt(item.hr_unit_id) === parseInt(this.fields.unit_id)
      );
    },
    async getEntryList(url) {
      this.dataLoading = true;
      this.entryData = [];

      await axios
        .get(url ? url : "/audit/get-audit-data", {
          params: Object.assign(this.options.request, this.options.filter),
        })
        .then((rsp) => {
          console.log(rsp);
          this.dataLoading = false;
          this.entryData = rsp.data.data;
          this.options.links = rsp.data.links;
          this.options.meta = rsp.data.meta;
          console.log(this.entryData);
        });
    },
    getCodes(items, type) {
      if (type == "D") {
        const codes = items
          .map((i) => (i.debit_credit == "D" ? i.chart_of_account?.code : ""))
          .filter(Boolean)
          .join(", ");
        return codes;
      } else if (type == "C") {
        const codes = items
          .map((i) => (i.debit_credit == "C" ? i.chart_of_account?.code : ""))
          .filter(Boolean)
          .join(", ");
        return codes;
      }
    },
    journalView(data, type) {
      this.journalModal = this.journalViewModal = false;
      this.entry_ids = [data];
      this.vat_tax_journal_data = 0;
      if (type == "edit") {
        this.journalModal = true;
      } else {
        this.journalViewModal = true;
      }

      this.journal_data = data;
    },
    loadPerPageData(value) {
      this.checkPerPage = value;
      this.options.request.per_page = value === "All" ? this.options.meta.total : value;
    },
    refreshTable() {
      this.options.request.search = "";
      (this.options.filter = {
        unit_id: [],
        from_date: "",
        to_date: "",
        cheque_no: "",
        amount: "",
        narration: "",
        code: "",
        ledger_code: "",
      }),
        this.getEntryList();
    },
    select_all() {
      this.selectAll = !this.selectAll;
      this.approvalData.ids = [];
      if (this.selectAll && this.entryData.length > 0) {
        this.approvalData.ids = this.entryData.map((item) => item.id);
      }
    },
    select_single_item() {
      this.selectAll =
        this.approvalData.ids.length === this.entryData.length ? true : false;
    },
    async getEntryIds() {
      let conf = confirm("Are you sure to delete selected vouchers? It cannot redo.");
      if (conf === false) {
        return;
      }
      console.log(this.approvalData.ids);
      this.saveBtnLoader = this.saveBtnDisable = true;
      await axios
        .post("/audit/data-delete", { params: Object.assign(this.approvalData.ids) })
        .then((rsp) => {
          console.log(rsp);
          this.saveBtnLoader = this.saveBtnDisable = false;
          this.getEntryList();
          this.approvalData.ids = [];
          $.notify("Records successfully deleted", "success");
        });
    },
  },
};
</script>

<template>
  <div class="row">
    <div class="col-md-12">
      <div class="card card-info">
        <div class="card-header">
          <h4 class="font-weight-bold">Entry Items</h4>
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
            <div class="col-md-2">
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
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <v-select
                  :options="compliance_status"
                  label="label"
                  placeholder="Select Please"
                  id="comp_sts"
                  :reduce="(cpl) => cpl.value"
                  v-model="options.filter.comp_status"
                ></v-select>
                <label for="comp_sts">Compliance Status</label>
              </div>
            </div>
            <div class="col-md-3" v-if="parseFloat(this.approvalData.ids.length) > 0">
              <div class="form-group has-float-label w-50 float-left">
                <input class="form-control w-75" type="number" v-model="fields.inc_dec" />
                <label>Reduce by %</label>
              </div>

              <button
                class="btn btn-primary w-50"
                @click="getEntryIds"
                :disabled="saveBtnDisable"
              >
                <i class="fa fa-spin fa-spinner" v-if="saveBtnLoader"></i>
                <i class="fa fa-save" v-else></i> Transfer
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
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="dataLoading" class="text-center">
                    <th colspan="10">Data Loading. Please wait...</th>
                  </tr>
                  <template v-else>
                    <tr v-for="(dt, i) in entryData" :key="i">
                      <td class="text-center">{{ i + 1 }}</td>
                      <td class="text-center">
                        <div
                          class="custom-control custom-checkbox"
                          v-if="parseFloat(dt.tr_to_audit) === 0"
                        >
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
                      <td class="text-right">
                        {{
                          fields.inc_dec && approvalData.ids.includes(dt.id)
                            ? dt.debit - dt.debit * (fields.inc_dec / 100)
                            : dt.debit
                        }}
                      </td>
                      <td class="text-right">
                        {{
                          fields.inc_dec && approvalData.ids.includes(dt.id)
                            ? dt.credit - dt.credit * (fields.inc_dec / 100)
                            : dt.credit
                        }}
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
    <PaymentJournal
      v-if="journalModal"
      :item="journal_data"
      :entry_ids="entry_ids"
      :vat_tax="vat_tax_journal_data"
      @hideModal="journalModal = false"
    />
  </div>
</template>

<script>
import PaymentJournal from "./../Bill-Booking/PaymentJournal.vue";
export default {
  name: "AuditDataTransfer",
  components: { PaymentJournal },
  data() {
    return {
      saveBtnLoader: false,
      saveBtnDisable: false,
      journalModal: false,
      dataLoading: false,
      entryData: [],
      compliance_status: [
        { label: "Compliance", value: 1 },
        { label: "Non Compliance", value: 0 },
      ],
      selectAll: false,
      approvalData: {
        ids: [],
      },
      fields: {
        inc_dec: 0,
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
          is_audit: true,
        },
      },
    };
  },
  props: ["attributes"],
  created() {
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
    "options.filter.coa_id": function () {
      this.getEntryList();
    },
    "options.filter.comp_status": function () {
      this.getEntryList();
    },
  },
  methods: {
    async getEntryList(url) {
      this.dataLoading = true;
      this.entryData = [];
      await axios
        .get(url ? url : "/accounting/get-entry-list", {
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
    journalView(data) {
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
      (this.options.filter = {
        unit_id: [],
        from_date: "",
        to_date: "",
        cheque_no: "",
        amount: "",
        narration: "",
        code: "",
        ledger_code: "",
        comp_status: "",
      }),
        this.getEntryList();
    },
    select_all() {
      this.selectAll = !this.selectAll;
      this.approvalData.ids = [];
      if (this.selectAll && this.entryData.length > 0) {
        this.approvalData.ids = this.entryData.map((item) =>
          item.tr_to_audit == 0 ? item.id : null
        );
      }
    },
    select_single_item() {
      this.selectAll =
        this.approvalData.ids.length === this.entryData.length ? true : false;
    },
    async getEntryIds() {
      console.log(this.approvalData.ids);
      this.saveBtnLoader = this.saveBtnDisable = true;
      await axios
        .post("/audit/data-transfer", { params: Object.assign(this.approvalData.ids) })
        .then((rsp) => {
          console.log(rsp);
          this.saveBtnLoader = this.saveBtnDisable = false;
          this.getEntryList();
          this.approvalData.ids = [];
        });
    },
  },
};
</script>

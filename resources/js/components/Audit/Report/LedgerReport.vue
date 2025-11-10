<template>
  <div class="container-fluid p-0 report-section">
    <div class="col-md-12 p-0">
      <div class="panel panel-info">
        <div class="panel-body">
          <div class="row">
            <div class="col-md-3">
              <div class="form-group has-float-label select-search-group has-required">
                <v-select
                  multiple
                  v-model="fields.unit_id"
                  :options="units"
                  @input="costCenterList"
                  label="hr_unit_short_name"
                  id="unit_id"
                  :reduce="(unit) => unit.hr_unit_id"
                  placeholder="Select Please..."
                ></v-select>
                <label for="unit_id"> Unit </label>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group has-float-label select-search-group">
                <v-select
                  v-model="fields.account_group_id"
                  :options="account_groups"
                  @input="accountGroupWiseLedgerList"
                  label="value"
                  id="account_group_id"
                  :reduce="(acc) => acc.id"
                  :selectable="(acc) => acc.selectable"
                  placeholder="Select Please..."
                ></v-select>
                <label for="account_group_id"> Account Group </label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group has-float-label select-search-group">
                <v-select
                  v-model="fields.coa_id"
                  :options="Object.values(ledgers)"
                  id="coa_id"
                  label="value"
                  :reduce="(acc) => acc.id"
                  :selectable="(acc) => acc.selectable"
                  placeholder="Select Please..."
                >
                </v-select>
                <label for="coa_id"> Ledger Head </label>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group has-float-label select-search-group">
                <v-select
                  v-model="fields.cost_center_id"
                  @change="getSubCostCenter"
                  @input="getSubCostCenter"
                  :options="cost_centers"
                  label="name"
                  :reduce="(cost_centers) => cost_centers.id"
                  placeholder="Select Cost Center"
                  :id="'cost_center_id'"
                >
                </v-select>
                <label :for="'cost_center_id'">Cost Center</label>
                <!-- <v-select v-model="fields.cost_center_id"
                                    :options="Object.values(cost_centers)" id="cost_center_id" label="value"
                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                    placeholder="Select Please...">
                                </v-select>
                                <label for="coa_id"> Cost Center </label> -->
              </div>
            </div>
            <div class="col-2 pb-0" v-if="subCostCenterToggle">
              <div class="form-group has-float-label select-search-group">
                <v-select
                  v-model="fields.sub_cost_center_id"
                  :options="sub_cost_centers"
                  label="name"
                  placeholder="Select Sub Cost Center"
                  :reduce="(sub_cost_centers) => sub_cost_centers.id"
                  :id="'sub_cost_center_id'"
                >
                </v-select>
                <label :for="'sub_cost_center_id'">Sub Cost Center</label>
              </div>
            </div>
            <!-- <div class="col-md-3" v-if="fields.cost_center_id && Object.values(cost_centers).find(c=>c.id === fields.cost_center_id)?.account_group === null">
                            <div class="form-group has-float-label select-search-group">
                                <v-select v-model="fields.sub_cost_center_id"
                                    :options="Object.values(sub_cost_centers)" id="sub_cost_center_id" label="value"
                                    :reduce="(acc) => acc.id" :selectable="acc => acc.selectable"
                                    placeholder="Select Please...">
                                </v-select>
                                <label for="coa_id"> Sub Cost Center </label>
                            </div>
                        </div> -->

            <div class="col-md-2">
              <div class="form-group has-float-label has-required">
                <input
                  type="date"
                  v-model="fields.from_date"
                  :max="current_date"
                  id="form_date"
                  class="form-control"
                />
                <label for="form_date">From Date </label>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label has-required">
                <input
                  type="date"
                  v-model="fields.to_date"
                  :max="current_date"
                  id="to_date"
                  @change="setToDate"
                  class="form-control"
                />
                <label for="to_date">To Date </label>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <button
                  type="button"
                  class="btn btn-md btn-primary mr-3"
                  @click="getReportData"
                  title="Search"
                >
                  <i class="fa fa-search"></i>
                </button>
                <button
                  type="button"
                  class="btn btn-md btn-danger"
                  @click="refreshTable"
                  title="Reset"
                >
                  <i class="fa fa-undo"></i>
                </button>
              </div>
            </div>
            <div class="col-md-12 p-0" id="report-section-container">
              <div class="row" v-if="loader">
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
              <div v-else class="row">
                <div class="col-md-12" v-if="Object.keys(reportData).length">
                  <div class="panel">
                    <div class="panel-body" id="report-section">
                      <div class="headline">
                        <table
                          class="table table-borderless table-sm"
                          style="width: 100%"
                        >
                          <tbody>
                            <tr>
                              <td style="width: 28%; text-align: left">
                                <button
                                  type="button"
                                  class="btn btn-md btn-warning mr-2 hidden-print"
                                  @click="printReport"
                                >
                                  <i class="fa fa-print"></i>
                                </button>
                                <button
                                  type="button"
                                  class="btn btn-md btn-success mr-2 hidden-print"
                                  @click="excelDownload"
                                >
                                  <i class="fa fa-file-excel-o"></i>
                                </button>
                                <!-- <button type="button" class="btn btn-md text-white hidden-print" style="background: darkred;"><i class="fa fa-file-pdf-o"></i></button> -->
                              </td>
                              <td style="text-align: center; padding: 0; width: 50%">
                                <h4
                                  class="unit_name"
                                  style="font-weight: bold; margin: 0"
                                >
                                  LEDGER REPORT
                                </h4>
                              </td>
                              <td style="width: 22%"></td>
                            </tr>
                            <tr>
                              <td></td>
                              <td style="text-align: center; padding: 0">
                                <h5
                                  class="report_name"
                                  style="font-weight: bold; margin: 0"
                                >
                                  {{
                                    parseInt(reportData.unit_id) !== -1
                                      ? reportData.unit_name
                                      : "All Unit"
                                  }}
                                </h5>
                              </td>
                              <td></td>
                            </tr>
                            <tr>
                              <td style="padding: 0; text-align: left">
                                <h6
                                  class="date_time"
                                  style="font-weight: bold; margin: 0 0 5px 0"
                                >
                                  Generated At: {{ report_data.generated_at }}
                                </h6>
                              </td>
                              <td style="text-align: center; padding: 0">
                                <h6
                                  class="date_range"
                                  style="font-weight: bold; margin: 0 0 5px 0"
                                >
                                  Date:
                                  {{
                                    report_data.start_date && report_data.end_date
                                      ? dateFormat(report_data.start_date) +
                                        " To " +
                                        dateFormat(report_data.end_date)
                                      : ""
                                  }}
                                </h6>
                              </td>
                              <td style="padding: 0; text-align: right">
                                <h6
                                  class="date_time"
                                  style="
                                    font-weight: bold;
                                    margin: 0 0 5px 0;
                                    text-transform: capitalize !important;
                                  "
                                >
                                  Generated By: {{ report_data.generated_by }}
                                </h6>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                      <div class="report-section-fixed pb-0">
                        <table
                          class="table table-bordered table-hover table-sm"
                          border="1"
                          style="width: 100%"
                        >
                          <thead>
                            <tr class="sticky-head bg-primary">
                              <th
                                style="text-align: center; white-space: nowrap"
                                v-if="parseInt(reportData.unit_id) === -1"
                              >
                                Unit
                              </th>
                              <th style="text-align: center; white-space: nowrap">
                                Date
                              </th>
                              <th style="text-align: center; white-space: nowrap">
                                Reference
                              </th>
                              <th style="text-align: center; white-space: nowrap">
                                Type
                              </th>
                              <th style="text-align: center; white-space: nowrap">
                                Cost Center
                              </th>
                              <th style="text-align: center; white-space: nowrap">
                                Ledger
                              </th>
                              <th style="text-align: center; white-space: nowrap">
                                Narration
                              </th>
                              <th style="text-align: center; white-space: nowrap">
                                Debit
                              </th>
                              <th style="text-align: center; white-space: nowrap">
                                Credit
                              </th>
                              <th style="text-align: center; white-space: nowrap">
                                Closing Balance
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <template v-if="reportData.account_group_name">
                              <tr style="background: rgb(255 245 171)">
                                <td
                                  :colspan="parseInt(reportData.unit_id) === -1 ? 6 : 5"
                                >
                                  <b>Group: {{ reportData.account_group_name }}</b>
                                </td>
                                <td style="text-align: right"><b>Opening Balance</b></td>
                                <td style="text-align: right">
                                  <b>{{
                                    parseFloat(reportData.account_group_opening) > 0
                                      ? parseFloat(
                                          Math.abs(reportData.account_group_opening)
                                        ).toFixed(2)
                                      : 0
                                  }}</b>
                                </td>
                                <td style="text-align: right">
                                  <b>{{
                                    parseFloat(reportData.account_group_opening) < 0
                                      ? parseFloat(
                                          Math.abs(reportData.account_group_opening)
                                        ).toFixed(2)
                                      : 0
                                  }}</b>
                                </td>
                                <td></td>
                              </tr>
                            </template>
                            <template v-if="Object.values(reportData.ledgers).length > 0">
                              <template v-for="(unit, ui) in reportData.ledgers">
                                <tr :key="ui">
                                  <td colspan="9">{{ reportData.units[ui] }}</td>
                                </tr>
                                <template
                                  v-for="(ledger, i) in Object.values(unit || {})"
                                >
                                  <tr
                                    :key="`${ui + '_' + i}_1`"
                                    style="background: rgb(228 255 203)"
                                  >
                                    <td
                                      :colspan="
                                        parseInt(reportData.unit_id) === -1 ? 5 : 4
                                      "
                                    >
                                      <b>{{ ledger.ledger_group_name }}</b>
                                    </td>
                                    <td>
                                      <b>{{ ledger.ledger_name }}</b>
                                    </td>
                                    <td style="text-align: right">
                                      <b>Opening Balance</b>
                                    </td>
                                    <td style="text-align: right">
                                      <b>{{
                                        parseFloat(ledger.opening) > 0
                                          ? parseFloat(Math.abs(ledger.opening)).toFixed(
                                              2
                                            )
                                          : 0
                                      }}</b>
                                    </td>
                                    <td style="text-align: right">
                                      <b>{{
                                        parseFloat(ledger.opening) < 0
                                          ? parseFloat(Math.abs(ledger.opening)).toFixed(
                                              2
                                            )
                                          : 0
                                      }}</b>
                                    </td>
                                    <td></td>
                                  </tr>

                                  <template v-if="ledger.entries.length > 0">
                                    <template v-for="(entry_data, m) in ledger.entries">
                                      <template v-for="(entry, j) in entry_data">
                                        <tr :key="`${ui}_${i}_${m}_${j}`">
                                          <td
                                            style="
                                              text-align: center;
                                              white-space: nowrap;
                                              vertical-align: top !important;
                                            "
                                            v-if="parseInt(reportData.unit_id) === -1"
                                          >
                                            {{
                                              units.find(
                                                (u) =>
                                                  parseInt(u.hr_unit_id) ===
                                                  parseInt(entry.hr_unit_id)
                                              )?.hr_unit_name
                                            }}
                                          </td>
                                          <td
                                            style="
                                              text-align: center;
                                              white-space: nowrap;
                                              vertical-align: top !important;
                                            "
                                          >
                                            {{ entry.date }}
                                          </td>
                                          <td
                                            style="
                                              text-align: center;
                                              white-space: nowrap;
                                              vertical-align: top !important;
                                            "
                                          >
                                            {{ entry.code }}
                                          </td>
                                          <td
                                            style="
                                              text-align: center;
                                              white-space: nowrap;
                                              vertical-align: top !important;
                                            "
                                          >
                                            {{ types[entry.entry_type_id] }}
                                          </td>
                                          <td
                                            style="
                                              text-align: center;
                                              word-wrap: break-word;
                                              white-space: normal;
                                              vertical-align: top !important;
                                            "
                                          >
                                            {{
                                              reportData.cost_center_id_wise[
                                                entry.cost_center_id
                                              ]
                                            }}
                                          </td>
                                          <td
                                            style="
                                              text-align: left;
                                              word-wrap: break-word;
                                              white-space: normal;
                                              vertical-align: top !important;
                                            "
                                          >
                                            <ul
                                              style="
                                                list-style: none;
                                                margin: 0;
                                                padding: 0;
                                              "
                                            >
                                              <li
                                                class="text-primary cursor-pointer"
                                                @click="
                                                  journalModal = true;
                                                  journal_data = {
                                                    id: entry.entry_id,
                                                    code: entry.code,
                                                  };
                                                "
                                                v-for="(coa, l) in entry.entry_coa
                                                  .split(',')
                                                  .map((part) => part.trim())"
                                                :key="l"
                                              >
                                                {{ coa }}
                                              </li>
                                            </ul>
                                          </td>
                                          <td
                                            style="
                                              text-align: left;
                                              word-wrap: break-word;
                                              word-break: break-word;
                                              vertical-align: top !important;
                                            "
                                          >
                                            {{ entry.narration }}
                                          </td>
                                          <td
                                            style="
                                              text-align: right;
                                              vertical-align: top !important;
                                            "
                                          >
                                            {{ entry.debit }}
                                          </td>
                                          <td
                                            style="
                                              text-align: right;
                                              vertical-align: top !important;
                                            "
                                          >
                                            {{ entry.credit }}
                                          </td>
                                          <td
                                            style="
                                              text-align: right;
                                              vertical-align: top !important;
                                            "
                                          >
                                            {{ Math.abs(entry.closing) }}
                                          </td>
                                        </tr>
                                      </template>
                                    </template>
                                  </template>
                                  <template v-else>
                                    <tr :key="`${ui}_${i}_5`">
                                      <td
                                        :colspan="
                                          parseInt(reportData.unit_id) === -1 ? 10 : 9
                                        "
                                        style="
                                          text-align: center;
                                          font-weight: bold;
                                          color: red;
                                        "
                                      >
                                        No Records Available
                                      </td>
                                    </tr>
                                  </template>

                                  <tr
                                    :key="`${ui}_${i}_2`"
                                    style="background: rgb(213 238 255)"
                                    v-if="
                                      parseFloat(ledger.debit) > 0 ||
                                      parseFloat(ledger.credit)
                                    "
                                  >
                                    <td
                                      :colspan="
                                        parseInt(reportData.unit_id) === -1 ? 5 : 4
                                      "
                                    >
                                      <b>{{ ledger.ledger_group_name }}</b>
                                    </td>
                                    <td>
                                      <b>{{ ledger.ledger_name }}</b>
                                    </td>
                                    <td style="text-align: right"><b>Grand Total</b></td>
                                    <td style="text-align: right">
                                      <b>{{ parseFloat(ledger.debit).toFixed(2) }}</b>
                                    </td>
                                    <td style="text-align: right">
                                      <b>{{ parseFloat(ledger.credit).toFixed(2) }}</b>
                                    </td>
                                    <td></td>
                                  </tr>
                                  <tr
                                    :key="`${ui}_${i}_3`"
                                    style="background: rgb(228 255 203)"
                                  >
                                    <td
                                      :colspan="
                                        parseInt(reportData.unit_id) === -1 ? 5 : 4
                                      "
                                    >
                                      <b>{{ ledger.ledger_group_name }}</b>
                                    </td>
                                    <td>
                                      <b>{{ ledger.ledger_name }}</b>
                                    </td>
                                    <td style="text-align: right">
                                      <b>Closing Balance</b>
                                    </td>
                                    <td style="text-align: right">
                                      <b>{{
                                        parseFloat(ledger.closing) > 0
                                          ? parseFloat(Math.abs(ledger.closing)).toFixed(
                                              2
                                            )
                                          : 0
                                      }}</b>
                                    </td>
                                    <td style="text-align: right">
                                      <b>{{
                                        parseFloat(ledger.closing) < 0
                                          ? parseFloat(Math.abs(ledger.closing)).toFixed(
                                              2
                                            )
                                          : 0
                                      }}</b>
                                    </td>
                                    <td></td>
                                  </tr>
                                  <tr :key="`${ui}_${i}_4`">
                                    <td
                                      :colspan="
                                        parseInt(reportData.unit_id) === -1 ? 10 : 9
                                      "
                                      style="height: 25px"
                                    ></td>
                                  </tr>
                                </template>
                              </template>
                            </template>
                            <template v-else>
                              <tr>
                                <td
                                  colspan="9"
                                  style="
                                    text-align: center;
                                    font-weight: bold;
                                    color: red;
                                  "
                                >
                                  No Records Available
                                </td>
                              </tr>
                            </template>
                            <template v-if="reportData.account_group_name">
                              <tr
                                style="background: rgb(255 237 210)"
                                v-if="
                                  parseFloat(reportData.account_group_debit) > 0 ||
                                  parseFloat(reportData.account_group_credit) > 0
                                "
                              >
                                <td
                                  :colspan="parseInt(reportData.unit_id) === -1 ? 6 : 5"
                                >
                                  <b>Group: {{ reportData.account_group_name }}</b>
                                </td>
                                <td style="text-align: right"><b>Grand Total</b></td>
                                <td style="text-align: right">
                                  <b>{{
                                    parseFloat(reportData.account_group_debit).toFixed(2)
                                  }}</b>
                                </td>
                                <td style="text-align: right">
                                  <b>{{
                                    parseFloat(reportData.account_group_credit).toFixed(2)
                                  }}</b>
                                </td>
                                <td></td>
                              </tr>
                              <tr style="background: rgb(255 245 171)">
                                <td
                                  :colspan="parseInt(reportData.unit_id) === -1 ? 6 : 5"
                                >
                                  <b>Group: {{ reportData.account_group_name }}</b>
                                </td>
                                <td style="text-align: right"><b>Closing Balance</b></td>
                                <td style="text-align: right">
                                  <b>{{
                                    parseFloat(reportData.account_group_closing) > 0
                                      ? parseFloat(
                                          Math.abs(reportData.account_group_closing)
                                        ).toFixed(2)
                                      : 0
                                  }}</b>
                                </td>
                                <td style="text-align: right">
                                  <b>{{
                                    parseFloat(reportData.account_group_closing) < 0
                                      ? parseFloat(
                                          Math.abs(reportData.account_group_closing)
                                        ).toFixed(2)
                                      : 0
                                  }}</b>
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
import moment from "moment";
import PaymentJournal from "./../../Bill-Booking/PaymentJournal.vue";
export default {
  name: "MBMAccountsLedgerReport",
  components: { PaymentJournal },
  data() {
    return {
      loader: false,
      journalModal: false,
      subCostCenterToggle: "",
      journal_data: {},
      vat_tax_journal_data: {},
      entry_ids: {},
      report_data: {},
      fields: {
        unit_id: [],
        cost_center_id: "",
        sub_cost_center_id: "",
        account_group_id: "",
        coa_id: "",
        from_date: "",
        to_date: "",
      },
      units: [],
      cost_centers: [],
      sub_cost_centers: [],
      account_groups: [],
      ledgers: [],
      account_group_ledgers: [],
      all_ledgers: [],
      current_date: null,
      types: { 3: "Receipt", 4: "Payment", 5: "Journal" },
    };
  },
  props: ["combined_cost_centers"],
  created() {
    // this.units.push({hr_unit_id:-1,hr_unit_name:'All Unit'});
    this.current_date = moment().format("YYYY-MM-DD");
    this.unitList();
    this.accountGroupList();
    this.ledgerList();
    this.costCenterList();
  },
  computed: {
    reportData() {
      if (Object.keys(this.report_data).length) {
        this.report_data.ledgers.forEach((lgr) => {
          Object.values(lgr).forEach((ledger) => {
            let opening = ledger.opening;
            Object.values(ledger.entries).forEach((entry) => {
              entry.debit =
                entry.debit_credit === "D" ? parseFloat(entry.amount).toFixed(2) : 0;
              entry.credit =
                entry.debit_credit === "C" ? parseFloat(entry.amount).toFixed(2) : 0;
              entry.closing = (
                parseFloat(opening) +
                parseFloat(entry.debit) -
                parseFloat(entry.credit)
              ).toFixed(2);
              opening = entry.closing;
            });
            ledger.entries = this.chunkArray(Object.values(ledger.entries), 50);
          });
        });
        return this.report_data;
      }
      return {};
    },
  },
  methods: {
    chunkArray(array, size) {
      const result = [];
      for (let i = 0; i < array.length; i += size) {
        result.push(array.slice(i, i + size));
      }
      return result;
    },
    async unitList() {
      this.units = [];
      await axios
        .get("/mbm-accounts/report/ledger-report-unit-list")
        .then((res) => {
          this.units = res.data;
        })
        .catch((err) => {
          console.log(err);
        });
    },
    async costCenterList() {
      this.subCostCenterToggle = false;
      this.cost_centers = [];
      this.sub_cost_centers = [];
      console.log(this.fields.unit_id);
      if (this.fields.unit_id > 0) {
        this.fields.cost_center_id = "";
        await axios
          .get("/get-cost-centers/" + this.fields.unit_id)
          .then((rsp) => {
            console.log(rsp);
            this.cost_centers = rsp.data.cost_center;
            this.sub_cost_centers = rsp.data.sub_cost_center;
          })
          .catch((error) => {
            console.log(error);
          });
      } else {
        this.cost_centers = this.combined_cost_centers;
        console.log(this.cost_centers);
      }
    },
    getSubCostCenter(event) {
      var subCostCenterToggle2 = this.cost_centers.find(
        (item) => parseInt(item.id) == parseInt(this.fields.cost_center_id)
      ).account_group_id;
      if (subCostCenterToggle2 == null) {
        this.subCostCenterToggle = true;
      } else {
        this.subCostCenterToggle = false;
        this.fields.sub_cost_center_id = "";
      }
    },
    async accountGroupList() {
      this.account_groups = [];
      await axios
        .get("/mbm-accounts/report/ledger-report-account-group-list")
        .then((res) => {
          this.account_groups = res.data;
        })
        .catch((err) => {
          console.log(err);
        });
    },
    async accountGroupWiseLedgerList() {
      this.ledgers = [];
      this.account_group_ledgers = [];
      if (this.fields.account_group_id) {
        await axios
          .get(
            `/mbm-accounts/report/ledger-report-account-group-wise-coa-list/${this.fields.account_group_id}`
          )
          .then((res) => {
            this.account_group_ledgers = res.data;
            this.ledgers = this.account_group_ledgers;
          })
          .catch((err) => {
            console.log(err);
          });
      } else {
        this.ledgers = this.all_ledgers;
      }
    },
    async ledgerList() {
      this.all_ledgers = [];
      this.ledgers = [];
      await axios
        .get("/mbm-accounts/report/ledger-report-coa-list")
        .then((res) => {
          this.all_ledgers = res.data;
          this.ledgers = this.all_ledgers;
        })
        .catch((err) => {
          console.log(err);
        });
    },

    async getReportData() {
      let flag = 0;
      if (!this.fields.unit_id) {
        flag++;
        $.notify("Please select unit!", "error");
      }

      if (!this.fields.from_date) {
        flag++;
        $.notify("Please select from date!", "error");
      }
      if (!this.fields.to_date) {
        flag++;
        $.notify("Please select to date!", "error");
      }
      if (flag === 0) {
        this.loader = true;
        this.report_data = {};
        $("html, body").animate(
          {
            scrollTop: $("#report-section-container").offset().top,
          },
          2000
        );
        await axios
          .post("/mbm-accounts/report/ledger-report-data", this.fields)
          .then((res) => {
            this.loader = false;
            this.report_data = res.data;
            console.log(this.report_data);
            // this.processReportDataInChunks();
          })
          .catch((err) => {
            console.log(err);
          });
      }
    },

    refreshTable() {
      for (let keyIndex in this.fields) {
        if (this.fields.hasOwnProperty(keyIndex)) {
          this.fields[keyIndex] = "";
        }
      }
      this.report_data = {
        accounts: [],
        openingBalances: {},
        transactions: [],
        unit_id: "",
        start_date: "",
        end_date: "",
        genrated_at: "",
      };
    },
    setToDate() {
      if (this.fields.from_date && this.fields.to_date) {
        if (Date.parse(this.fields.to_date) < Date.parse(this.fields.from_date)) {
          this.fields.to_date = "";
          $.notify("To date must be greater than or equal from date", "error");
        }
      }
    },
    dateFormat(date) {
      return moment(date).format("DD-MMM-YYYY");
    },
    numberFormat(value) {
      return new Intl.NumberFormat("en-IN").format(value);
    },
    printReport() {
      var base_url = window.location.origin;
      var print = new SimplePrint({
        styles: [base_url + "/assets/css/print/commercial/dynamic-report.css"],
      });

      print.render(document.getElementById("report-section"));
    },
    excelDownload() {
      var myBlob = new Blob([$("#report-section").html()], {
        type: "application/vnd.ms-excel",
      });
      var url = window.URL.createObjectURL(myBlob);
      var a = document.createElement("a");
      document.body.appendChild(a);
      a.href = url;
      a.download =
        (parseInt(this.report_data.unit_id) > 0
          ? this.report_data.unit_name.replace(/\s+/g, "-")
          : "All-Unit") +
        "-Ledger-Report-(" +
        (this.dateFormat(this.report_data.start_date) +
          "-To-" +
          this.dateFormat(this.report_data.end_date)) +
        ").xls";
      a.click();
      setTimeout(function () {
        window.URL.revokeObjectURL(url);
      }, 0);
    },
  },
};
</script>

<style scoped>
.report-section-fixed {
  height: calc(100vh - 185px);
  padding-bottom: 10px;
  overflow: auto;
  top: 0;
}
.sticky-head {
  position: sticky;
  top: 0;
  background: #fff;
}
.sticky-head2 {
  position: sticky;
  bottom: 0;
  background: #fff;
}
th,
td {
  vertical-align: middle !important;
}
.p-top-30 {
  top: 30px !important;
}
.text-center {
  text-align: center !important;
}
.cursor-pointer {
  cursor: pointer;
}
</style>

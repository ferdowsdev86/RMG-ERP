<template>
  <div class="card">
    <div class="card-header py-1 d-flex align-items-center justify-content-between">
      <h3 class="card-title mb-0 no-print">Ledger Statement</h3>
      <div class="card-toolbar">
        <button class="btn btn-success no-print btn-sm" @click="downloadXlsx">
          <i class="fa fa-download"></i>
        </button>
        <a class="btn btn-primary no-print btn-sm" @click="doPrint"
          ><i class="fa fa-print"></i
        ></a>
      </div>
    </div>
    <div class="card-body pb-0">
      <div class="form-group row no-print">
        <div class="col-lg-2">
          <div class="form-group has-float-label select-search-group">
            <v-select
              v-model="filter.unit_ids"
              multiple
              :options="units"
              label="hr_unit_short_name"
              :reduce="(unit) => unit.hr_unit_id"
              placeholder="Choose Unit..."
              @input="getCostCenter"
            ></v-select>
            <label for="unit"><strong>Unit</strong></label>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="form-group has-float-label select-search-group">
            <v-select
              v-model="filter.cost_center"
              :options="unit_cost_centers"
              label="name"
              placeholder="Choose Cost Center..."
              @input="getSubCostCenter"
            ></v-select>
            <label><strong>Cost Center</strong></label>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="form-group has-float-label select-search-group">
            <v-select
              v-model="filter.sub_cost_center"
              :options="unit_sub_cost_centers"
              label="name"
              placeholder="Choose Sub Cost Center..."
            ></v-select>
            <label><strong>Sub Cost Center</strong></label>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group has-float-label select-search-group">
            <v-select
              v-model="filter.coa_id"
              :options="ledgers"
              id="coa_id"
              label="value"
              :reduce="(acc) => acc.id"
              :selectable="(acc) => acc.selectable"
              placeholder="Select Please..."
            >
            </v-select>
            <label for="coa_id"><strong>Ledger Head</strong></label>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="form-group has-float-label select-search-group">
            <v-select
              v-model="filter.supplier_id"
              :options="suppliers"
              label="name"
              placeholder="Choose Supplier..."
            ></v-select>
            <label><strong>Supplier</strong></label>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="form-group has-float-label select-search-group">
            <input
              type="date"
              v-model="filter.start_date"
              id="from"
              class="form-control"
            />
            <label><strong>Start Date</strong></label>
          </div>
        </div>
        <div class="col-lg-2">
          <div class="form-group has-float-label select-search-group">
            <input type="date" v-model="filter.end_date" id="to" class="form-control" />
            <label><strong>End Date</strong></label>
          </div>
        </div>
        <div class="col-lg-5">
          <button class="btn btn-primary" @click="getData">
            <i class="fa fa-search"></i>
          </button>
          <button class="btn btn-danger">
            <i class="fa fa-refresh"></i>
          </button>
        </div>
      </div>

      <div class="form-group row">
        <div class="col-lg-12">
          <div class="row no-print" v-if="loader">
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
          <table
            v-else
            class="table table-bordered export-table"
            id="export_data_excel"
            border="1"
          >
            <thead>
              <tr>
                <td colspan="9" class="text-center border-0">
                  <h2>Ledger Statement - Report</h2>
                  <h3>{{ period }}</h3>
                  <h4>{{ ledgerGroup }}</h4>
                </td>
              </tr>
              <tr class="text-center">
                <th width="50"><strong>Sl</strong></th>
                <td width="100"><strong>Date</strong></td>
                <td width="180"><strong>Cost Center</strong></td>
                <td width="140"><strong>Reference</strong></td>
                <td width="180"><strong>Ledger</strong></td>
                <td width="180">
                  <div class="print_cont"><strong>Narration</strong></div>
                </td>
                <td class="text-right" width="130"><strong>Debit</strong></td>
                <td class="text-right" width="130"><strong>Credit</strong></td>
                <td class="text-right" width="170"><strong>Balance</strong></td>
              </tr>
              <tr class="bg-lightgreen">
                <td colspan="6">
                  <h4 class="py-2 font-weight-bold">
                    <label class="float-right font-weight-bold">Grand Opening</label>
                  </h4>
                </td>
                <td class="text-right" width="150">
                  {{ grand_ob > 0 ? parseFloat(grand_ob).toFixed(2) : 0 }}
                </td>
                <td class="text-right" width="150">
                  {{ grand_ob < 0 ? parseFloat(-grand_ob).toFixed(2) : 0 }}
                </td>
                <td width="150"></td>
              </tr>
            </thead>
            <tbody>
              <template v-for="(unit, u) in rspData.entries">
                <tr class="bg-aliceblue" :key="u">
                  <td colspan="4">
                    <strong>{{ unit.unit_full_name }}</strong>
                  </td>
                  <td colspan="2" class="text-right">
                    Opening Balance ({{ unit.unit }})
                  </td>
                  <td class="text-right">
                    {{ unit.op_bal > 0 ? parseFloat(unit.op_bal).toFixed(2) : 0 }}
                  </td>
                  <td class="text-right">
                    {{ unit.op_bal < 0 ? parseFloat(-unit.op_bal).toFixed(2) : 0 }}
                  </td>
                  <td></td>
                </tr>
                <tr v-for="(dt, i) in unit.entries" :key="i">
                  <td width="50" class="text-center">{{ i + 1 }}</td>
                  <td width="100" class="text-center">{{ dt.date }}</td>
                  <td width="180">{{ dt.cost_center }}</td>
                  <td width="140" class="text-center">
                    <a class="text-primary" @click="journalView(dt.id)">{{ dt.code }}</a>
                  </td>
                  <td width="180">
                    <p>Debit: {{ dt.debit_items }}</p>
                    <p>Credit: {{ dt.credit_items }}</p>
                  </td>
                  <td width="180">
                    <div class="print_cont">{{ dt.notes }}</div>
                  </td>
                  <td class="text-right" width="130">
                    {{ dt.debit > 0 ? parseFloat(dt.debit).toFixed(2) : 0 }}
                  </td>
                  <td class="text-right" width="130">
                    {{ dt.credit > 0 ? parseFloat(dt.credit).toFixed(2) : 0 }}
                  </td>
                  <td class="text-right" width="170">
                    {{ parseFloat(dt.unit_closing_balance).toFixed(2) }}
                  </td>
                </tr>
                <tr :key="u">
                  <td colspan="6" class="text-right">
                    <strong>Closing Balance - [{{ unit.unit }}]</strong>
                  </td>
                  <td class="text-right">
                    <strong>{{ parseFloat(unit.total_debit).toFixed(2) }}</strong>
                  </td>
                  <td class="text-right">
                    <strong>{{ parseFloat(unit.total_credit).toFixed(2) }}</strong>
                  </td>
                  <td class="text-right">
                    <strong>{{ parseFloat(unit.unit_clb).toFixed(2) }}</strong>
                  </td>
                </tr>
              </template>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="6" class="text-right"><strong>Grand Total</strong></td>
                <td class="text-right">
                  <strong>{{ parseFloat(this.rspData.grand_dr).toFixed(2) }}</strong>
                </td>
                <td class="text-right">
                  <strong>{{ parseFloat(this.rspData.grand_cr).toFixed(2) }}</strong>
                </td>
                <td></td>
              </tr>
              <tr>
                <td colspan="6" class="text-right">
                  <strong>Total Closing Balance</strong>
                </td>
                <td class="text-right">
                  <strong>{{
                    this.rspData.grand_cb > 0
                      ? parseFloat(this.rspData.grand_cb).toFixed(2)
                      : 0
                  }}</strong>
                </td>
                <td class="text-right">
                  <strong>{{
                    this.rspData.grand_cb < 0
                      ? parseFloat(-this.rspData.grand_cb).toFixed(2)
                      : 0
                  }}</strong>
                </td>
                <td></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
    <JournalView
      v-if="journalModal"
      :item="journal_data"
      :entry_ids="entry_ids"
      :vat_tax="vat_tax_journal_data"
      @hideModal="journalModal = false"
    />
  </div>
</template>
<script>
import * as XLSX from "xlsx";
// import PaymentJournal from "./../../Bill-Booking/PaymentJournal.vue";
import JournalView from "./JournalView.vue";
export default {
  name: "AuditLedgerStatement",
  components: { JournalView },
  data() {
    return {
      loader: false,
      journalModal: false,
      period: "",
      ledgerGroup: "",
      units: [],
      cost_centers: [],
      unit_cost_centers: [],
      unit_sub_cost_centers: [],
      suppliers: [],
      groups: [],
      selectedCoa: null,
      ledgers: [],
      rspData: [],
      grand_ob: 0,
      filter: {
        unit_ids: [],
        cost_center: {},
        sub_cost_center: {},
        coa_id: "",
        supplier_id: "",
        start_date: "",
        end_date: "",
      },
    };
  },
  created() {
    this.loadAttributes();
    this.ledgerList();
  },
  methods: {
    journalView(data) {
      this.entry_ids = [data];
      this.vat_tax_journal_data = 0;
      this.journalModal = true;
      this.journal_data = data;
    },
    async getData() {
      this.rspData = [];
      this.loader = true;
      await axios
        .get("/audit/report/get-ledger-data", {
          params: this.filter,
        })
        .then((rsp) => {
          console.log(rsp);
          this.rspData = rsp.data;
          this.grand_ob = rsp.data.grand_ob;
          this.period = "For the Period of " + rsp.data.from + " To " + rsp.data.to;
          let coa = rsp.data.coa;
          this.ledgerGroup =
            "[" +
            coa?.account_group?.code +
            "]" +
            coa?.account_group?.name +
            " [" +
            coa?.code +
            "]" +
            coa?.name;
          console.log(coa);
          this.loader = false;
        })
        .catch((err) => {
          console.log(err);
        });
    },
    async loadAttributes() {
      await axios
        .get("/audit/get-attributes")
        .then((rsp) => {
          this.units = Object.values(rsp.data.units);
          this.groups = Object.values(rsp.data.groups);
          this.cost_centers = Object.values(rsp.data.cost_centers);
        })
        .catch((err) => {
          console.log(err);
        });
    },
    getCostCenter() {
      this.unit_cost_centers = [];
      this.unit_sub_cost_centers = [];

      this.unit_cost_centers = this.cost_centers.filter((item) =>
        this.filter.unit_ids.includes(parseInt(item.hr_unit_id))
      );
    },
    getSubCostCenter() {
      this.filter.cost_center_id = this.filter.cost_center.id;
      this.unit_sub_cost_centers = this.unit_cost_centers.filter(
        (item) => this.filter.cost_center.name == "COMMON" && item.name != "COMMON"
      );
    },
    async ledgerList() {
      this.ledgers = [];
      await axios
        .get("/accounting/ledger-report-coa-list")
        .then((res) => {
          this.ledgers = Object.values(res.data);
          console.log(this.ledgers);
        })
        .catch((err) => {
          console.log(err);
        });
    },
    doPrint() {
      window.print();
    },
    downloadXlsx() {
      // If using npm import: const wb = XLSX.utils.table_to_book(...)
      // If using CDN: XLSX is global
      const table = document.getElementById("export_data_excel");
      if (!table) {
        return alert('Table not found (id="export_data_excel")');
      }

      // Convert table DOM to workbook
      const wb = XLSX.utils.table_to_book(table, { raw: true });

      // Trigger file download (filename can be changed)
      XLSX.writeFile(wb, "ledger-statement.xlsx");
      // nothing else — just a direct download
    },
  },
};
</script>
<style>
.iq-top-navbar {
  z-index: 0 !important;
}
.border-0 {
  border: none !important;
}
.print_cont {
  white-space: normal !important;
  width: 300px !important;
  text-align: left !important;
  overflow-wrap: break-word !important;
  /* word-break: break-word !important; */
  vertical-align: top !important;
}
@media print {
  body,
  html {
    margin: 0 !important;
    padding: 0 !important;
  }
  #export_data_excel {
    margin-left: -30px !important;
  }
  .iq-sidebar,
  #breadcrumbs,
  #report-form,
  footer {
    display: none;
  }
  .w-50-px {
    width: 150px !important;
  }
  a {
    text-decoration: none !important;
  }
  .print_cont {
    text-align: left !important;
    overflow-wrap: break-word !important;
    /* word-break: break-word !important; */
    vertical-align: top !important;
  }
}
</style>

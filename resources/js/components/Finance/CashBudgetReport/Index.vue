<template>
  <div>
    <div class="container-fluid p-0 report-section">
      <div class="col-md-12 p-0">
        <div class="panel panel-info">
          <div class="panel-header bg-azure">
            <h2 class="panel-title py-2 px-4 font-weight-bold">Cash Budget Report</h2>
          </div>
          <div class="panel-body">
            <div class="row">
              <div class="col-md-2">
                <div class="form-group has-float-label select-search-group">
                  <v-select
                    v-model="fields.unit_id"
                    :options="units"
                    label="hr_unit_short_name"
                    :reduce="(unit) => unit.hr_unit_id"
                    @input="getUnitCostCenter"
                    placeholder="Choose Unit..."
                  ></v-select>
                  <label for="unit"> Unit </label>
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group has-float-label select-search-group">
                  <input type="date" class="form-control" v-model="fields.from_date" />
                  <label>From Date</label>
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group has-float-label select-search-group">
                  <input type="date" class="form-control" v-model="fields.to_date" />
                  <label>To Date</label>
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group has-float-label select-search-group">
                  <v-select
                    v-model="fields.cash_bank_filter"
                    :options="cash_bank_filters"
                    label="value"
                    placeholder="Choose..."
                  ></v-select>
                  <label for="unit"> Select Type </label>
                </div>
              </div>
              <div class="col-md-2">
                <button class="btn btn-primary btn-sm" @click="getData">
                  <i class="fa fa-search"></i>
                  <!-- <i class="fa fa-spin fa-spinner"></i> -->
                </button>
              </div>
              <div class="col-md-2 text-right">
                <button
                  type="button"
                  class="btn btn-md btn-success mr-2 hidden-print"
                  @click="excelDownload"
                >
                  <i class="fa fa-file-excel-o"></i>
                </button>
              </div>
            </div>
            <template v-if="data_loader">
              <div class="row">
                <div class="col-lg-12">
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
            </template>
            <div class="row" v-else-if="fields.unit_id">
              <div class="col-lg-12">
                <h3>Cash Budget Report</h3>
                <div class="table-responsive">
                  <table class="table table-bordered" id="report-section">
                    <thead>
                      <tr class="text-center bg-primary">
                        <th>Sl</th>
                        <th>Head Name</th>
                        <template v-if="parseFloat(unit_cost_centers.length)">
                          <th v-for="(dt, i) in unit_cost_centers" :key="i">
                            {{ dt.name }}
                          </th>
                        </template>
                        <th>Total</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(dt, i) in report_data" :key="i">
                        <td class="text-center">{{ i + 1 }}</td>
                        <td>
                          <a class="text-primary" @click="getCoaDetails(dt)">{{
                            dt.coa_name
                          }}</a>
                        </td>
                        <template v-if="parseFloat(unit_cost_centers.length)">
                          <td
                            v-for="(dt2, j) in unit_cost_centers"
                            :key="j"
                            class="text-right"
                          >
                            {{ dt[dt2.id] ? parseFloat(dt[dt2.id]).toFixed(2) : "" }}
                          </td>
                        </template>
                        <td class="text-right font-weight-bold">
                          {{ parseFloat(dt.total).toFixed(2) }}
                        </td>
                      </tr>
                      <tr>
                        <td></td>
                        <td class="text-right font-weight-bold">Total</td>
                        <template v-if="parseFloat(unit_cost_centers.length)">
                          <td
                            v-for="(cc, i) in unit_cost_centers"
                            :key="i"
                            class="text-right font-weight-bold"
                          >
                            <span class="double-underline">{{
                              parseFloat(cost_center_wise_total[cc.id] || 0).toFixed(2)
                            }}</span>
                          </td>
                        </template>
                        <td class="text-right font-weight-bold">{{ grand_total }}</td>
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

    <div
      v-if="details_data_modal_loader"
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
            <h5 class="modal-title capitalize" id="modal-title-right">Cash Budget</h5>
            <a @click="details_data_modal_loader = false">
              <i class="fa fa-times-circle text-danger fa-2x"></i>
            </a>
          </div>
          <div class="modal-body pt-0">
            <div class="modal-content-result content-result" id="body_result_section">
              <div class="row" v-if="details_data_loader">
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
              <div class="row" v-else>
                <div class="col-md-12 pt-3">
                  <table class="table table-bordered" id="exportExcelData">
                    <thead>
                      <tr class="bg-primary text-center">
                        <td>Sl</td>
                        <td>Unit</td>
                        <td>Ledger Head</td>
                        <td>Date</td>
                        <td>Code</td>
                        <td>Amount</td>
                      </tr>
                    </thead>
                    <tbody v-for="(row, k) in details_data" :key="k">
                      <!-- Cost Center Header -->
                      <tr class="bg-gray font-weight-bold">
                        <td colspan="6">{{ row.cost_center }}</td>
                      </tr>

                      <!-- Entries -->
                      <tr v-for="(dt, i) in row.entries" :key="`${k}-${i}`">
                        <td class="text-center">{{ i + 1 }}</td>
                        <td class="text-center">{{ dt.unit }}</td>
                        <td class="text-center">{{ dt.coa_name }}</td>
                        <td class="text-center">{{ dt.date }}</td>
                        <td class="text-center">
                          <a class="text-primary" @click="journalView(dt.id)">{{
                            dt.code
                          }}</a>
                        </td>
                        <td class="text-right">{{ parseFloat(dt.amount).toFixed(2) }}</td>
                      </tr>

                      <!-- Total -->
                      <tr class="font-weight-bold">
                        <td colspan="5" class="text-right">Total</td>
                        <td class="text-right">
                          {{ parseFloat(row.total_amount).toFixed(2) }}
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
import * as XLSX from "xlsx";
import moment from "moment";
import PaymentJournal from "./../../Bill-Booking/PaymentJournal.vue";
export default {
  name: "MonthlyBudgetReport",
  components: { PaymentJournal },
  data() {
    return {
      journalModal: false,
      entryData: [],
      data_loader: false,
      report_data: [],
      details_data_loader: false,
      details_data_modal_loader: false,
      details_data: [],
      unit_cost_centers: [],
      cash_bank_filters: ["Cash", "Bank"],
      fields: {
        unit_id: [],
        from_date: "",
        to_date: "",
        cash_bank_filter: "",
      },
      filter: {
        unit_id: "",
      },
    };
  },
  props: ["units", "cost_centers"],
  created() {
    this.units.push({ hr_unit_id: -1, hr_unit_name: "All Unit" });
  },
  computed: {
    get_total() {
      if (this.report_data && parseInt(this.report_data.length) > 0) {
        return this.report_data.reduce((total, item) => {
          return total + parseFloat(item.credit);
        }, 0);
      }

      return 0;
    },

    cost_center_wise_total() {
      const totals = {};
      this.unit_cost_centers.forEach((cc) => {
        totals[cc.id] = this.report_data.reduce((sum, row) => {
          return sum + (parseFloat(row[cc.id]) || 0);
        }, 0);
      });
      return totals;
    },

    // Grand total across all rows and all cost centers
    grand_total() {
      return this.report_data
        .reduce((sum, row) => {
          return sum + (parseFloat(row.total) || 0);
        }, 0)
        .toFixed(2);
    },
  },
  methods: {
    journalView(data) {
      this.entry_ids = [data];
      this.vat_tax_journal_data = 0;
      this.journalModal = true;
      this.journal_data = data;
    },
    async getCoaDetails(dt) {
      console.log(dt);
      this.details_data_loader = this.details_data_modal_loader = true;
      this.details_data = [];
      await axios
        .get("/accounting/cash-budget-data/" + dt.coa_id, { params: this.fields })
        .then((res) => {
          console.log(res);
          this.details_data = res.data;
          console.log(this.details_data);
          this.details_data_loader = false;
        })
        .catch((err) => {
          console.log(err);
        });
    },
    getUnitCostCenter() {
      this.unit_cost_centers = this.cost_centers.filter(
        (item) => parseInt(item.hr_unit_id) === parseInt(this.fields.unit_id)
      );
      console.log(this.fields.unit_id, this.unit_cost_centers);
    },
    async getData() {
      let flag = false;
      // if(!this.fields.unit_id){
      //     flag = true;
      //     $.notify('Please select unit!','error');
      // }

      // if(!flag){
      this.data_loader = true;
      this.report_data = [];
      await axios
        .get("/accounting/cash-budget-data", { params: this.fields })
        .then((res) => {
          console.log(res);
          this.report_data = res.data;
          console.log(this.report_data);
          this.data_loader = false;
        })
        .catch((err) => {
          console.log(err);
        });
      // }
    },

    refreshTable() {
      this.fields.unit_id = null;
      this.report_data = [];
    },

    dateFormat(date) {
      return moment(date).format("DD-MMM-YYYY");
    },
    numberFormat(value) {
      return new Intl.NumberFormat("en-IN").format(value);
    },
    printReport() {
      window.print();
    },
    excelDownload() {
      // Prepare the sheet data (2D array)
      const sheetData = [];

      // Title row
      sheetData.push(["Cash Budget"]);

      // Empty row
      sheetData.push([]);

      // Header row
      const headerRow = [
        "SL",
        "Head Name",
        ...this.unit_cost_centers.map((cc) => cc.name),
        "Total",
      ];
      sheetData.push(headerRow);

      // Data rows
      this.report_data.forEach((row, index) => {
        const rowData = [
          index + 1,
          row.coa_name,
          ...this.unit_cost_centers.map((cc) => parseFloat(row[cc.id] || 0).toFixed(2)),
          parseFloat(row.total || 0).toFixed(2),
        ];
        sheetData.push(rowData);
      });

      // Footer: Cost center-wise totals
      const costCenterTotals = this.unit_cost_centers.map((cc) => {
        return parseFloat(this.cost_center_wise_total[cc.id] || 0).toFixed(2);
      });

      const totalFooterRow = ["", "Total", ...costCenterTotals, this.grand_total];
      sheetData.push(totalFooterRow);

      // Create worksheet
      const worksheet = XLSX.utils.aoa_to_sheet(sheetData);

      // Create workbook and append sheet
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");

      // Generate Excel buffer
      const excelBuffer = XLSX.write(workbook, {
        bookType: "xlsx",
        type: "array",
      });

      // Create Blob and trigger download
      const blob = new Blob([excelBuffer], {
        type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
      });

      const url = URL.createObjectURL(blob);
      const link = document.createElement("a");
      link.href = url;
      link.download = "cash-budget-report.xlsx";
      document.body.appendChild(link);
      link.click();

      // Clean up
      document.body.removeChild(link);
      URL.revokeObjectURL(url);
    },
    getRowTotal(row) {
      // Sum credits from unit_cost_centers that match cost_center_id
      // (assuming one match per row in your current logic)
      return this.unit_cost_centers
        .reduce((total, ucc) => {
          if (ucc.id == row.cost_center_id) {
            return total + parseFloat(row.credit || 0);
          }
          return total;
        }, 0)
        .toFixed(2);
    },
  },
};
</script>

<style scoped>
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
.bg-azure {
  background: azure;
}
.double-underline {
  border-bottom: 3px double #000; /* Adjust thickness and color as needed */
}
</style>

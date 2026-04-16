<template>
  <div class="container-fluid p-0 report-section">
    <div class="col-md-12 p-0">
      <div class="panel panel-info">
        <div class="panel-body">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group has-float-label select-search-group has-required">
                <v-select
                  v-model="fields.unit_id"
                  multiple
                  :options="units"
                  label="hr_unit_short_name"
                  :reduce="(unit) => unit.hr_unit_id"
                  placeholder="Choose Unit..."
                ></v-select>
                <label for="unit"> Unit </label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group has-float-label has-required">
                <DatePicker v-model="fields.dateRange" range format="DD-MMM-YY" value-type="format"
                          range-separator=" To " start-placeholder="Start date" end-placeholder="End date" :disabled-date="disableFutureDates" />
                <label for="form_date">Date </label>
              </div>
            </div>
          
            <div class="col-md-4">
              <div class="form-group">
                <button
                  type="button"
                  class="btn btn-md btn-primary mr-3"
                  @click="getTrialBalanceData()"
                  title="Search"
                >
                  <i class="fa fa-search"></i> Generate
                </button>
                <!-- <button
                  type="button"
                  class="btn btn-md btn-primary mr-3"
                  @click="getTrialBalanceData(1)"
                  title="Search"
                >
                  <i class="fa fa-search"></i> Generate New
                </button> -->
                <button
                  type="button"
                  class="btn btn-md btn-danger"
                  @click="refreshTable"
                  title="Reset"
                >
                  <i class="fa fa-undo"></i> Reset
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
                <template v-if="newData">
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
                                <!-- <h4 class="unit_name" style="font-weight:bold;margin: 0;">{{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}</h4> -->
                                <h4 class="unit_name font-weight-bold m-0">{{ unit_id }}
                                </h4>
                              </td>
                              <td style="width: 22%"></td>
                            </tr>
                            <tr>
                              <td></td>
                              <td style="text-align: center; padding: 0">
                                <h5 class="report_name font-weight-bold m-0">Trial Balance</h5>
                              </td>
                              <td></td>
                            </tr>
                            <tr>
                              <td style="padding: 0; text-align: left">
                                <h6
                                  class="date_time"
                                  style="font-weight: bold; margin: 0 0 5px 0"
                                >
                                  Generated At: {{ genrated_at }}
                                </h6>
                              </td>
                              <td style="text-align: center; padding: 0">
                                <h6
                                  class="date_range"
                                  style="font-weight: bold; margin: 0 0 5px 0"
                                >
                                  Date:
                                  {{
                                    start_date && end_date
                                      ? dateFormat(start_date) +
                                        " To " +
                                        dateFormat(end_date)
                                      : ""
                                  }}
                                </h6>
                              </td>
                              <td></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                      <div class="report-section-fixed pb-0">
                        <table class="table table-bordered">
                          <thead>
                            <tr class="text-center text-white">
                              <th rowspan="2" class="sticky-head bg-primary py-0">Sl</th>
                              <th rowspan="2" class="sticky-head bg-primary py-0">Code</th>
                              <th rowspan="2" class="sticky-head bg-primary py-0">Group</th>
                              <th rowspan="2" class="sticky-head bg-primary py-0">Ledger</th>
                              <th colspan="2" class="sticky-head bg-primary py-0">Opening Balance</th>
                              <th rowspan="2" class="sticky-head bg-primary py-0">Debit</th>
                              <th rowspan="2" class="sticky-head bg-primary py-0">Credit</th>
                              <th colspan="2" class="sticky-head bg-primary py-0">Closing Balance</th>
                            </tr>
                            <tr class="text-center bg-primary text-white">
                              <th class="sticky-head bg-primary p-top-23 py-0">Debit</th>
                              <th class="sticky-head bg-primary p-top-23 py-0">Credit</th>
                              <th class="sticky-head bg-primary p-top-23 py-0">Debit</th>
                              <th class="sticky-head bg-primary p-top-23 py-0">Credit</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr v-for="(dt, i) in rspData" :key="i">
                              <td class="text-center">{{ i+1 }}</td>
                              <td class="text-center">{{ dt.code }}</td>
                              <td>{{ dt.group_name }}</td>
                              <td :style="dt.ledgers.length > 0 ? 'font-weight:bold;' : ''">
                                {{ dt.name }}
                              </td>
                              <td class="text-right">{{ dt.ob > 0 ? numberFormat(dt.ob) : 0 }}</td>
                              <td class="text-right">{{ dt.ob < 0 ? numberFormat(-dt.ob) : 0 }}</td>
                              <td class="text-right">{{ numberFormat(dt.debit) }}</td>
                              <td class="text-right">{{ numberFormat(dt.credit) }}</td>
                              <td class="text-right">{{ dt.cb > 0 ? numberFormat(dt.cb) : 0 }}</td>
                              <td class="text-right">{{ dt.cb < 0 ? numberFormat(-dt.cb) : 0 }}</td>
                            </tr>
                            <tr>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td class="text-right font-weight-bold">Total</td>
                              <td class="text-right font-weight-bold">{{ numberFormat(total_odr) }}</td>
                              <td class="text-right font-weight-bold">{{ numberFormat(-total_ocr) }}</td>
                              <td class="text-right font-weight-bold">{{ numberFormat(total_dr) }}</td>
                              <td class="text-right font-weight-bold">{{ numberFormat(total_cr) }}</td>
                              <td class="text-right font-weight-bold">{{ numberFormat(total_cdr) }}</td>
                              <td class="text-right font-weight-bold">{{ numberFormat(-total_ccr) }}</td>
                            </tr>
                            <tr>
                              <td></td>
                              <td></td>
                              <td></td>
                              <td class="text-right font-weight-bold">Different</td>
                              <td class="text-right font-weight-bold">
                                {{ total_odr + total_ocr > 0 ? numberFormat(total_odr + total_ocr) : '' }}
                              </td>
                              <td class="text-right font-weight-bold">
                                {{ total_ocr + total_odr < 0 ? numberFormat(-(total_ocr + total_odr)) : '' }}
                              </td>
                              <td class="text-right font-weight-bold">
                                {{ total_dr - total_cr > 0 ? numberFormat(total_dr - total_cr) : '' }}
                              </td>
                              <td class="text-right font-weight-bold">
                                {{ total_cr - total_dr > 0 ? numberFormat(total_cr - total_dr) : '' }}
                              </td>
                              <td class="text-right font-weight-bold">
                                {{ total_cdr + total_ccr > 0 ? numberFormat(total_cdr + total_ccr) : '' }}
                              </td>
                              <td class="text-right font-weight-bold">
                                {{ total_ccr + total_cdr < 0 ? numberFormat(-(total_ccr + total_cdr)) : '' }}
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </template>
                <template v-else>
                  <div
                    class="col-md-12"
                    v-if="report_data.data.length > 0"
                  >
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
                                  <!-- <h4 class="unit_name" style="font-weight:bold;margin: 0;">{{ report_data.unit_id ? units.find(item => item.hr_unit_id == report_data.unit_id).hr_unit_name : '' }}</h4> -->
                                  <h4
                                    class="unit_name"
                                    style="font-weight: bold; margin: 0"
                                  >
                                    {{ report_data.unit_name }}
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
                                    Trial Balance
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
                                    Generated At: {{ report_data.genrated_at }}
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
                                <td></td>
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
                              <tr>
                                <th
                                  rowspan="2"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center"
                                >
                                  Sl
                                </th>
                                <th
                                  rowspan="2"
                                  class="sticky-head bg-primary text-center"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Code
                                </th>
                                <th
                                  rowspan="2"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Group
                                </th>
                                <!-- <th rowspan="2" class="sticky-head bg-primary text-center" style="text-align: center;white-space: nowrap;">LedgerCode</th> -->
                                <th
                                  rowspan="2"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Ledger
                                </th>
                                <th
                                  colspan="2"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Opening Balance
                                </th>
                                <th
                                  rowspan="2"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Debit
                                </th>
                                <th
                                  rowspan="2"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Credit
                                </th>
                                <th
                                  colspan="2"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Closing Balance
                                </th>
                              </tr>
                              <tr>
                                <th
                                  class="sticky-head p-top-30 bg-primary text-white text-center"
                                >
                                  Debit
                                </th>
                                <th
                                  class="sticky-head p-top-30 bg-primary text-white text-center"
                                >
                                  Credit
                                </th>
                                <th
                                  class="sticky-head p-top-30 bg-primary text-white text-center"
                                >
                                  Debit
                                </th>
                                <th
                                  class="sticky-head p-top-30 bg-primary text-white text-center"
                                >
                                  Credit
                                </th>
                              </tr>
                            </thead>
                            <tbody>
                              <template v-if="report_data.data.length">
                                <template >
                                  <tr v-for="(data, i) in report_data.data" :key="i">
                                    <td style="text-align: center">
                                      {{ i + 1 }}
                                    </td>
                                    <td style="text-align: left; white-space: nowrap">
                                      {{ data.coa_code }}
                                    </td>
                                    <td style="text-align: left; white-space: nowrap">
                                      {{ data.group_name }}
                                    </td>
                                    <td style="text-align: left; white-space: nowrap" :style="Number(data.group_code) === Number(data.coa_code) ? 'font-weight:bold;' : ''">{{ data.coa_name }}</td>
                                    <td style="text-align: right; white-space: nowrap">
                                      {{ data.opening_debit }}
                                    </td>
                                    <td style="text-align: right; white-space: nowrap">
                                      {{ data.opening_credit }}
                                    </td>
                                    <td style="text-align: right; white-space: nowrap">
                                      {{ data.transaction_debit }}
                                    </td>
                                    <td style="text-align: right; white-space: nowrap">
                                      {{ data.transaction_credit }}
                                    </td>
                                    <td style="text-align: right; white-space: nowrap">
                                      {{ data.closing_debit }}
                                    </td>
                                    <td style="text-align: right; white-space: nowrap">
                                      {{ data.closing_credit }}
                                    </td>
                                  </tr>
                                </template>
                              </template>
                            </tbody>
                            <tfoot>
                              <tr>
                                <th
                                  class="sticky-head2 bg-primary text-white"
                                  colspan="4"
                                  style="text-align: right; font-weight: bold"
                                >
                                  Total
                                </th>
                                <th
                                  class="sticky-head2 bg-primary text-white"
                                  style="text-align: right; font-weight: bold"
                                >
                                  {{ report_data.grand_total.opening_debit }}
                                </th>
                                <th
                                  class="sticky-head2 bg-primary text-white"
                                  style="text-align: right; font-weight: bold"
                                >
                                  {{ report_data.grand_total.opening_credit }}
                                </th>
                                <th
                                  class="sticky-head2 bg-primary text-white"
                                  style="text-align: right; font-weight: bold"
                                >
                                  {{ report_data.grand_total.transaction_debit }}
                                </th>
                                <th
                                  class="sticky-head2 bg-primary text-white"
                                  style="text-align: right; font-weight: bold"
                                >
                                  {{ report_data.grand_total.transaction_credit }}
                                </th>
                                <th
                                  class="sticky-head2 bg-primary text-white"
                                  style="text-align: right; font-weight: bold"
                                >
                                  {{ report_data.grand_total.closing_debit }}
                                </th>
                                <th
                                  class="sticky-head2 bg-primary text-white"
                                  style="text-align: right; font-weight: bold"
                                >
                                 {{ report_data.grand_total.closing_credit }}
                                </th>
                              </tr>
                              <!-- <tr class="text-right">
                                <th colspan="4">Different</th>
                                <th>{{ numberFormat(totalOpeningBalance - (totalCreditOpeningBalance < 0
                                        ? -totalCreditOpeningBalance
                                        : totalCreditOpeningBalance) > 0 ? totalOpeningBalance - (totalCreditOpeningBalance < 0
                                        ? -totalCreditOpeningBalance
                                        : totalCreditOpeningBalance) : 0) }}</th>
                                <th>{{ numberFormat((totalCreditOpeningBalance < 0
                                        ? -totalCreditOpeningBalance
                                        : totalCreditOpeningBalance) - totalOpeningBalance > 0 ? (totalCreditOpeningBalance < 0
                                        ? -totalCreditOpeningBalance
                                        : totalCreditOpeningBalance) - totalOpeningBalance : 0) }}</th>
                                <th>{{ numberFormat(totalDebit - totalCredit > 0 ? totalDebit - totalCredit : 0) }}</th>
                                <th>{{ numberFormat(totalCredit - totalDebit > 0 ? totalCredit - totalDebit : 0) }}</th>
                                <th>{{ numberFormat(totalClosingBalance - (totalCreditClosingBalance < 0
                                        ? -totalCreditClosingBalance
                                        : totalCreditClosingBalance) > 0 ? totalClosingBalance - (totalCreditClosingBalance < 0
                                        ? -totalCreditClosingBalance
                                        : totalCreditClosingBalance) : 0) }}</th>
                                <th>{{ numberFormat((totalCreditClosingBalance < 0
                                        ? -totalCreditClosingBalance
                                        : totalCreditClosingBalance) - totalClosingBalance > 0 ? (totalCreditClosingBalance < 0
                                        ? -totalCreditClosingBalance
                                        : totalCreditClosingBalance) - totalClosingBalance : 0) }}</th>
                              </tr> -->
                            </tfoot>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>  
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';
import moment from "moment";
export default {
  name: "TrialBalance",
  components:{DatePicker},
  data() {
    return {
      loader: false,
      newData: false,
      rspData: [],
      unit_id: "",
      start_date: "",
      end_date: "",
      genrated_at: "",
      total_odr: 0,
      total_ocr: 0,
      total_dr: 0,
      total_cr: 0,
      total_cdr: 0,
      total_ccr: 0,

      report_data: {
        data: [],
        grand_total: {
          opening_debit:0,
          opening_credit:0,
          transaction_debit:0,
          transaction_credit:0,
          closing_debit:0,
          closing_credit:0,
        },
        unit_name: "",
        start_date: "",
        end_date: "",
        genrated_at: ""
      },
      fields: {
        unit_id: [],
        dateRange: []
      },
    };
  },
  props: ["units", "current_date"],
  created() {
    this.units.push({ hr_unit_id: -1, hr_unit_name: "All Unit" });
  },
  computed: {

  },
  methods: {
    disableFutureDates(date) {
      // disable if date is after today
      return date > new Date()
    },
    async getTrialBalanceData() {
      if (!this.fields.unit_id) {
        $.notify("Please select unit", "error");
        return;
      }
      if (!this.fields.dateRange || this.fields.dateRange.length !== 2 ||  !this.fields.dateRange[0] || !this.fields.dateRange[1]) {
        $.notify('Date range is required', 'error');
        return;
      }
      this.loader = true;
      $("html, body").animate(
        {
          scrollTop: $("#report-section-container").offset().top,
        },
        2000
      );
      await axios
        .get("/accounting/trial-balance-data",{ params:this.fields})
        .then((res) => {
          this.report_data.data = res.data.data;
          this.report_data.grand_total = res.data.grand_total;
          this.report_data.start_date = res.data.start_date;
          this.report_data.end_date = res.data.end_date;
          this.report_data.unit_name = res.data.unit_name;
          this.report_data.genrated_at = res.data.genrated_at;
          this.loader = false;
        })
        .catch((err) => {
          console.log(err);
        });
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
        genrated_at: ""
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
      return new Intl.NumberFormat("en-IN",{
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(Number(value));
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
        this.report_data.unit_name +
        "-Trial-Balance-(" +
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
.p-top-23{
  top: 23px !important;
}
.text-center {
  text-align: center !important;
}
</style>

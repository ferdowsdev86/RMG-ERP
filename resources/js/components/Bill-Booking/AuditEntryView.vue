<template>
  <div
    id="right_modal_item"
    role="dialog"
    aria-labelledby="right_modal_item"
    class="modal right fade show"
    aria-modal="true"
    style="display: block; background: rgba(0, 0, 0, 0.5)"
  >
    <div class="modal-dialog modal-lg right-modal-width" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <a
            class="view prev_btn-job float-left"
            @click="$emit('hideModal')"
            data-toggle="tooltip"
            data-dismiss="modal"
            data-placement="top"
            title=""
            data-original-title="Back"
          >
            <i class="las la-chevron-right"></i>
          </a>
          <h5
            class="modal-title right-modal-title text-center capitalize float-left"
            v-if="entry_ids.length == 0"
            id="modal-title-right"
          >
            Voucher # {{ item.code }}
            {{ Object.keys(vat_tax).length ? " & " + vat_tax.code : "" }}
          </h5>
          <button
            class="btn btn-outline-warning btn-sm mr-2 float-right"
            @click="printVoucher"
          >
            <i class="las la-print"></i> Print
          </button>
        </div>
        <div class="modal-body">
          <form id="sampleModal">
            <div class="modal-content-result content-result" id="body_result_section">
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
              <div class="row" v-else>
                <div class="col-md-12 pt-3 table-responsive" id="printArea">
                  <div v-for="(entry, i) in entries" :key="i" style="width: 100%">
                    <table class="table table-borderless table-sm" style="width: 100%">
                      <tbody>
                        <tr>
                          <td style="text-align: center; padding-bottom: 15px">
                            <span
                              style="
                                border: 2px solid black;
                                border-radius: 5px;
                                padding: 5px 10px;
                                font-weight: bold;
                              "
                              >{{ types[entry.entry_type_id] }} Voucher</span
                            >
                          </td>
                        </tr>
                        <tr>
                          <td style="border-bottom: 1px dashed black"></td>
                        </tr>
                      </tbody>
                    </table>
                    <table class="table table-borderless" style="width: 100%">
                      <tbody>
                        <tr>
                          <td
                            style="
                              width: 15%;
                              border-top: none !important;
                              font-weight: bold;
                            "
                          >
                            Code:
                          </td>
                          <td
                            style="
                              width: 10%;
                              border-top: none !important;
                              font-weight: bold;
                            "
                          >
                            Date:
                          </td>
                          <td
                            style="
                              width: 15%;
                              border-top: none !important;
                              font-weight: bold;
                            "
                          >
                            Unit:
                          </td>
                          <td
                            style="
                              width: 30%;
                              border-top: none !important;
                              font-weight: bold;
                            "
                          >
                            Fiscal Year:
                          </td>
                          <td
                            style="
                              width: 30%;
                              border-top: none !important;
                              font-weight: bold;
                            "
                          ></td>
                        </tr>
                        <tr>
                          <td style="width: 15%; border-top: none !important">
                            {{ entry.code }}
                          </td>
                          <td style="width: 10%; border-top: none !important">
                            <input
                              type="date"
                              class="form-control"
                              v-model="entry.date"
                            />
                          </td>
                          <td style="width: 15%; border-top: none !important">
                            <v-select
                              :options="units"
                              label="hr_unit_short_name"
                              placeholder="Select Please"
                              id="unit_id"
                              @input="getCostCenter(entry.unit.hr_unit_id)"
                              :reduce="(unit) => unit.hr_unit_id"
                              v-model="entry.unit.hr_unit_id"
                            ></v-select>
                            <!-- {{ entry.unit.hr_unit_name }} -->
                          </td>
                          <td style="width: 30%; border-top: none !important">
                            {{
                              entry.fiscal_year.title ? entry.fiscal_year.title : ""
                            }}&nbsp;|&nbsp;{{
                              dateFormat(entry.fiscal_year.start) +
                              " To " +
                              dateFormat(entry.fiscal_year.end)
                            }}
                          </td>
                          <td>
                            <button
                              type="button"
                              class="btn btn-primary"
                              @click="updateAuditEntry"
                              :disabled="updateBtnLoader"
                            >
                              <i class="fa fa-spin fa-spinner" v-if="updateBtnLoader"></i>
                              Update
                            </button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                    <table
                      class="table table-bordered"
                      style="width: 100%; margin-top: 20px"
                    >
                      <thead>
                        <tr>
                          <th style="text-align: center">Cost Centre</th>
                          <th style="text-align: center">Group</th>
                          <th style="text-align: center">Ledger</th>
                          <th style="text-align: center">Debit (BDT)</th>
                          <th style="text-align: center">Credit (BDT)</th>
                        </tr>
                      </thead>
                      <tbody>
                        <template v-if="entry.items.length > 0">
                          <tr v-for="(entry_item, j) in entry.items" :key="j">
                            <td>
                              <!-- {{
                                entry_item.cost_centre
                                  ? "[" +
                                    entry_item.cost_centre.code +
                                    "] " +
                                    entry_item.cost_centre.name
                                  : ""
                              }} -->

                              <v-select
                                :options="unit_wise_cost_centers"
                                label="name"
                                placeholder="Select Please"
                                :reduce="(cc) => cc.id"
                                v-model="entry_item.cost_centre.id"
                              ></v-select>
                            </td>
                            <td>
                              {{
                                entry_item.chart_of_account
                                  ? "[" +
                                    entry_item.chart_of_account.account_group.code +
                                    "] " +
                                    entry_item.chart_of_account.account_group.name
                                  : ""
                              }}
                            </td>
                            <td>
                              <v-select
                                :options="coa_ids"
                                label="name"
                                placeholder="Select Please"
                                :reduce="(coa) => coa.id"
                                v-model="entry_item.chart_of_account_id"
                              ></v-select>

                              <input
                                type="text"
                                class="form-control mt-2"
                                v-model="entry_item.narration"
                              />
                              <a
                                :class="entry.show_json_data == 1 ? 'text-primary' : ''"
                                :style="
                                  entry.show_json_data == 1 ? 'cursor: pointer;' : ''
                                "
                                @click="
                                  entry.show_json_data == 1
                                    ? showJsonData(entry.json_details)
                                    : null
                                "
                              >
                                {{
                                  entry_item.chart_of_account
                                    ? "[" +
                                      entry_item.chart_of_account.code +
                                      "] " +
                                      entry_item.chart_of_account.name
                                    : ""
                                }}
                              </a>
                            </td>
                            <td class="text-right" style="text-align: right">
                              <input
                                type="number"
                                class="form-control text-right"
                                v-if="entry_item.debit_credit == 'D'"
                                v-model="entry_item.amount"
                              />
                              <!-- {{ entry_item.debit_credit == "D" ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry_item.amount) : '' }} -->
                            </td>
                            <td class="text-right" style="text-align: right">
                              <input
                                type="number"
                                class="form-control text-right"
                                v-if="entry_item.debit_credit == 'C'"
                                v-model="entry_item.amount"
                              />
                              <!-- {{ entry_item.debit_credit == "C" ? new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(entry_item.amount) : '' }} -->
                            </td>
                          </tr>
                        </template>
                      </tbody>
                      <tfoot>
                        <tr>
                          <td colspan="3" style="text-align: right">
                            <b>Total</b>
                          </td>
                          <td
                            style="font-weight: bold; text-align: right"
                            class="text-right total-debit"
                            :class="diffCheck(entry) == true ? 'bg-danger' : 'bg-success'"
                          >
                            {{
                              new Intl.NumberFormat("en-IN", {
                                minimumFractionDigits: 2,
                              }).format(
                                entry.items
                                  .filter((item) => item.debit_credit == "D")
                                  .reduce(
                                    (total, item) =>
                                      parseFloat(total) + parseFloat(item.amount || 0),
                                    0
                                  )
                              )
                            }}
                          </td>
                          <td
                            style="font-weight: bold; text-align: right"
                            class="text-right total-credit"
                            :class="diffCheck(entry) == true ? 'bg-danger' : 'bg-success'"
                          >
                            {{
                              new Intl.NumberFormat("en-IN", {
                                minimumFractionDigits: 2,
                              }).format(
                                entry.items
                                  .filter((item) => item.debit_credit == "C")
                                  .reduce(
                                    (total, item) =>
                                      parseFloat(total) + parseFloat(item.amount || 0),
                                    0
                                  )
                              )
                            }}
                          </td>
                        </tr>

                        <tr v-if="diffCheck(entry) == true">
                          <td colspan="3" style="text-align: right">
                            <b>Difference</b>
                          </td>

                          <td
                            style="font-weight: bold; text-align: right"
                            class="text-right debit-difference"
                          >
                            {{ diffAmount(entry, "D") }}
                          </td>
                          <td
                            style="font-weight: bold; text-align: right"
                            class="text-right credit-difference"
                          >
                            {{ diffAmount(entry, "C") }}
                          </td>
                        </tr>
                      </tfoot>
                    </table>

                    <h6
                      class="mb-2"
                      style="
                        text-transform: capitalize;
                        margin: 0 0 5px 0;
                        font-weight: bold;
                      "
                    >
                      In words (BDT): {{ convertNumberToWords(entry.debit, "BDT") }} only.
                    </h6>
                    <h5 style="font-weight: bold; margin: 0">Narration:</h5>
                    <h6 style="font-weight: normal">
                      <input type="text" class="form-control" v-model="entry.notes" />
                    </h6>

                    <table class="w-100 mt-5 text-center" style="table-layout: fixed">
                      <tr>
                        <td></td>
                        <td>
                          {{ entry.prepared_by?.name }}<br />
                          <small class="text-muted">{{
                            dateFormat(entry.created_at, 1)
                          }}</small>
                          <hr class="my-0" />
                          Prepared by
                        </td>
                        <td></td>
                        <td>
                          <template v-if="entry.updated_by">
                            {{ entry.updated_by.name }}<br />
                            <small class="text-muted">{{
                              dateFormat(entry.updated_at, 1)
                            }}</small>
                          </template>
                          <template v-else><br /><br /></template>
                          <hr class="my-0" />
                          Updated by
                        </td>
                        <td></td>
                        <td>
                          <br /><br />
                          <hr class="my-0" />
                          Checked by
                        </td>
                        <td></td>
                        <td>
                          <br /><br />
                          <hr class="my-0" />
                          Received by
                        </td>
                        <td></td>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div
      id="splTrack-modal"
      v-if="jsonDataModal"
      role="dialog"
      aria-labelledby="sizeLabel"
      class="modal fade show"
      style="
        display: block;
        padding-left: 0px;
        background: rgba(0, 0, 0, 0.5);
        overflow: scroll;
      "
      aria-modal="true"
    >
      <div
        role="document"
        class="modal-dialog modal-md"
        style="margin: 50px auto; left: 0"
      >
        <div class="modal-content" style="height: auto !important">
          <div class="modal-header" style="display: flex !important">
            <h4 class="modal-title text-primary">Transaction Source</h4>
            <button
              type="button"
              data-dismiss="modal"
              class="btn btn-outline-danger btn-sm mr-2"
              @click="jsonDataModal = false"
            >
              <i class="fa fa-times"></i>
            </button>
          </div>
          <div class="modal-body p-3">
            <div class="row">
              <div class="col-md-12">
                <table class="table table-bordered table-sm mb-0">
                  <tbody>
                    <tr v-for="(data, i) in jsonData" :key="i">
                      <td class="font-weight-bold text-left" style="width: 40%">
                        {{ data.key }}
                      </td>
                      <td class="font-weight-bold text-center" style="width: 5%">:</td>
                      <td class="text-left" style="width: 44%">{{ data.value }}</td>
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
</template>

<script>
export default {
  name: "AuditEntryView",
  data() {
    return {
      loader: false,
      updateBtnLoader: false,
      entries: [],
      jsonData: [],
      jsonDataModal: false,
      diff_amount: 0,
      units: [],
      cost_centers: [],
      unit_wise_cost_centers: [],
      coa_ids: [],
      types: { 3: "Receipt", 4: "Payment", 5: "Journal" },
      inputField: {
        total_dr: 0,
        total_cr: 0,
      },
    };
  },
  props: ["item", "vat_tax", "entry_ids"],
  created() {
    this.loader = true;
    this.units = this.$parent.attributes.units;
    this.cost_centers = this.$parent.attributes.cost_centers;
    this.coa_ids = this.$parent.attributes.coa_ids;
    this.getJournal();
  },
  methods: {
    getCostCenter(hr_unit_id) {
      this.unit_wise_cost_centers = [];
      this.unit_wise_cost_centers = this.cost_centers.filter(
        (item) => item.hr_unit_id == hr_unit_id
      );
    },
    async updateAuditEntry() {
      if (parseFloat(this.diff_amount) != 0) {
        alert(
          "Debit and Credit Amount Not Same! Mismatch amount is: " + this.diff_amount
        );
        return;
      }

      this.updateBtnLoader = true;
      await axios
        .post(`/audit/entry-update`, this.entries)
        .then((rsp) => {
          console.log(rsp);
          this.$emit("hideModal");
          this.updateBtnLoader = false;
          this.$parent.getEntryList();
        })
        .catch((error) => {
          console.log(error);
          this.errors = true;
          this.updateBtnLoader = false;
        });
    },
    showJsonData(data) {
      this.jsonDataModal = true;
      this.jsonData = data;
    },
    async getJournal() {
      let ids = [];
      if (this.entry_ids.length > 0) {
        ids = this.entry_ids;
        console.log(ids);
      } else {
        ids.push(this.item.id);
      }

      if (this.vat_tax) {
        if (this.entry_ids.length > 0) {
        } else {
          ids.push(this.vat_tax.id);
        }
      }
      await axios
        .post(`/audit/entry-info`, { entry_ids: ids })
        .then((response) => {
          this.entries = response.data;
          //   console.log(parseInt(this.entries[0]["unit_id"]));
          this.getCostCenter(parseInt(this.entries[0]["unit_id"]));
          this.loader = false;
        })
        .catch((error) => {
          console.log(error);
          this.errors = true;
        });
    },
    dateFormat(date, time = null) {
      if (time) {
        return moment(date).format("MMM DD, YYYY hh:mm A");
      }
      return moment(date).format("DD-MMM-YY");
    },
    diffCheck(entry) {
      const debit = entry.items
        .filter((item) => item.debit_credit == "D")
        .reduce((total, item) => parseFloat(total) + parseFloat(item.amount || 0), 0);
      const credit = entry.items
        .filter((item) => item.debit_credit == "C")
        .reduce((total, item) => parseFloat(total) + parseFloat(item.amount || 0), 0);
      this.diff_amount = parseFloat(debit) - parseFloat(credit);
      if (parseFloat(debit).toFixed(2) !== parseFloat(credit).toFixed(2)) {
        return true;
      }
      return false;
    },
    diffAmount(entry, type) {
      const debit = entry.items
        .filter((item) => item.debit_credit == "D")
        .reduce((total, item) => parseFloat(total) + parseFloat(item.amount || 0), 0);
      const credit = entry.items
        .filter((item) => item.debit_credit == "C")
        .reduce((total, item) => parseFloat(total) + parseFloat(item.amount || 0), 0);
      if (type == "D" && parseFloat(debit).toFixed(2) > parseFloat(credit).toFixed(2)) {
        return new Intl.NumberFormat("en-IN", { minimumFractionDigits: 2 }).format(
          parseFloat(debit) - parseFloat(credit)
        );
      } else if (
        type == "C" &&
        parseFloat(debit).toFixed(2) < parseFloat(credit).toFixed(2)
      ) {
        return new Intl.NumberFormat("en-IN", { minimumFractionDigits: 2 }).format(
          parseFloat(credit) - parseFloat(debit)
        );
      }
      return null;
    },
    isNumeric(value) {
      return !isNaN(parseFloat(value)) && isFinite(value);
    },
    convertNumberToWords(number, currency) {
      const hyphen = " ";
      const conjunction = " and ";
      const separator = " ";
      const negative = "negative ";
      const decimal = " point ";

      let cents;
      switch (currency) {
        case "USD":
        case "GBP":
        case "EUR":
          cents = " cent";
          break;
        case "TK":
        case "BDT":
          cents = " poysha";
          break;
        default:
          cents = " cent";
      }

      const dictionary = {
        0: "zero",
        1: "one",
        2: "two",
        3: "three",
        4: "four",
        5: "five",
        6: "six",
        7: "seven",
        8: "eight",
        9: "nine",
        10: "ten",
        11: "eleven",
        12: "twelve",
        13: "thirteen",
        14: "fourteen",
        15: "fifteen",
        16: "sixteen",
        17: "seventeen",
        18: "eighteen",
        19: "nineteen",
        20: "twenty",
        30: "thirty",
        40: "forty", // Corrected the spelling error from 'fourty' to 'forty'
        50: "fifty",
        60: "sixty",
        70: "seventy",
        80: "eighty",
        90: "ninety",
        100: "hundred",
        1000: "thousand",
        1000000: "million",
        1000000000: "billion",
        1000000000000: "trillion",
        1000000000000000: "quadrillion",
        1000000000000000000: "quintillion",
      };

      if (!this.isNumeric(number)) {
        return false;
      }

      if (
        (number >= 0 && parseInt(number) < 0) ||
        parseInt(number) < 0 - Number.MAX_SAFE_INTEGER
      ) {
        // overflow
        console.error(
          "convertNumberToWords only accepts numbers between -" +
            Number.MAX_SAFE_INTEGER +
            " and " +
            Number.MAX_SAFE_INTEGER
        );
        return false;
      }

      if (number < 0) {
        return negative + this.convertNumberToWords(Math.abs(number), currency);
      }

      // Format number with 2 decimal places
      number = parseFloat(number).toFixed(2);

      let string = "";
      let fraction = null;

      if (number.toString().includes(".")) {
        [number, fraction] = number.toString().split(".");
      }

      switch (true) {
        case number < 21:
          string = dictionary[number];
          break;
        case number < 100:
          const tens = Math.floor(number / 10) * 10;
          const units = number % 10;
          string = dictionary[tens];
          if (units) {
            string += hyphen + dictionary[units];
          }
          break;
        case number < 1000:
          const hundreds = Math.floor(number / 100);
          const remainder1 = number % 100;
          string = dictionary[hundreds] + " " + dictionary[100];
          if (remainder1) {
            string += " " + this.convertNumberToWords(remainder1, currency);
          }
          break;
        default:
          const baseUnit = Math.pow(1000, Math.floor(Math.log(number) / Math.log(1000)));
          const numBaseUnits = Math.floor(number / baseUnit);
          const remainder2 = number % baseUnit;
          string =
            this.convertNumberToWords(numBaseUnits, currency) +
            " " +
            dictionary[baseUnit];
          if (remainder2) {
            string += separator + this.convertNumberToWords(remainder2, currency);
          }
      }

      if (fraction !== null && this.isNumeric(fraction)) {
        // Check if the decimal part is .00 and exclude it
        if (fraction === "00" || fraction === "0") {
          // Do nothing
        } else {
          string += conjunction;

          const isZero = fraction.toString().charAt(0) === "0";

          if (isZero) {
            const words = Array.from(fraction.toString()).map(
              (number) => dictionary[number]
            );
            string += words.join(" ");
          } else {
            switch (true) {
              case fraction < 21:
                string += dictionary[fraction];
                break;
              case fraction < 100:
                const tens = Math.floor(fraction / 10) * 10;
                const units = fraction % 10;
                string += dictionary[tens];
                if (units) {
                  string += hyphen + dictionary[units];
                }
                break;
            }
          }

          if (currency !== "BDT" && currency !== "TK") {
            if (fraction < 10) {
              string += cents;
            } else {
              string += cents + "s";
            }
          } else {
            string += cents;
          }
        }
      }

      return string;
    },
    printVoucher() {
      var base_url = window.location.origin;
      var print = new SimplePrint({
        styles: [base_url + "/assets/css/print/commercial/dynamic-report.css"],
      });

      print.render(document.getElementById("printArea"));
    },
  },
};
</script>

<style scoped>
.float-left {
  float: left;
}
.float-right {
  float: right;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}

.modal-header {
  display: inline !important;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}

.modal-footer {
  position: fixed;
  bottom: 0;
  right: 0;
  width: 100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
  z-index: 99999;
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
}

/* This bridges the gap so you can mouse into the tooltip without it disappearing */

/* CSS Triangles - see Trevor's post */

#invoice_table td b {
  font-size: 10px;
}

#invoice_table th,
#invoice_table th {
  white-space: nowrap;
}

.input_size {
  font-size: 10px;
  height: 30px !important;
}

.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 25px;
  margin: 0;
  vertical-align: middle;
}

.switch input {
  display: none;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #101010;
  -webkit-transition: 0.4s;
  transition: 0.4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 20px;
  width: 20px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: 0.4s;
}

input:checked + .slider {
  background-color: #089bab;
}

input:focus + .slider {
  box-shadow: 0 0 1px #101010;
}

input:checked + .slider:before {
  -webkit-transform: translateX(24px);
  -ms-transform: translateX(24px);
  transform: translateX(24px);
}

.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
.h-auto {
  height: auto !important;
}
</style>

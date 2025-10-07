<template>
  <div>
    <div class="container-fluid p-0 report-section">
      <div class="col-md-12 p-0">
        <div class="panel panel-info">
          <div class="panel-header bg-azure">
            <h2 class="panel-title py-2 px-4 font-weight-bold">
              Cash Budget <span v-html="action"></span>
            </h2>
          </div>
          <div class="panel-body">
            <div class="row">
              <template v-if="action === 'approve'">
                <div class="col-md-2">
                  <div class="form-group has-float-label select-search-group">
                    <v-select
                      v-model="filter.unit_id"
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
                    <v-select
                      v-model="filter.cost_center_id"
                      placeholder="Choose Unit..."
                      :options="unit_cost_centers"
                      label="name"
                      :reduce="(cc) => cc.id"
                    ></v-select>
                    <label> Cost Center </label>
                  </div>
                </div>
              </template>
              <div class="col-md-2">
                <div class="form-group has-float-label select-search-group">
                  <input
                    type="month"
                    class="form-control"
                    v-model="filter.budget_month"
                  />
                  <label>For Month</label>
                </div>
              </div>
              <div class="col-md-1">
                <button class="btn btn-primary btn-sm" @click="getData">
                  <i class="fa fa-search"></i>
                </button>
                <button class="btn btn-danger btn-sm" @click="refreshTable">
                  <i class="fa fa-refresh"></i>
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
            <template v-else-if="parseFloat(budget_data.length) > 0">
              <div class="row">
                <div class="col-lg-12">
                  <table class="table table-bordered">
                    <thead>
                      <tr class="text-center bg-primary">
                        <th>Sl</th>
                        <th>Unit</th>
                        <th>Cost Center</th>
                        <th>Month</th>
                        <th>Budget Amount</th>
                        <th>Approved Amount</th>
                        <th>Created By</th>
                        <th>Created At</th>
                        <th>Approved By</th>
                        <th>Approved At</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(dt, i) in budget_data" :key="i">
                        <td class="text-center">{{ i + 1 }}</td>
                        <td class="text-center">{{ dt.unit?.hr_unit_short_name }}</td>
                        <td class="text-center">{{ dt.cost_center?.name }}</td>
                        <td class="text-center">{{ formatMonthYear(dt.month) }}</td>
                        <td class="text-right">{{ dt.budget_amount }}</td>
                        <td class="text-right">{{ dt.approved_amount }}</td>
                        <td>
                          {{ dt.created_by?.name }} ({{ dt.created_by?.associate_id }})
                        </td>
                        <td class="text-center">{{ formatDate(dt.created_at) }}</td>
                        <td>
                          <span v-if="dt.budget_approved_by">
                            {{ dt.budget_approved_by?.name }}
                            ({{ dt.budget_approved_by?.associate_id }})
                          </span>
                        </td>
                        <td class="text-center">
                          {{
                            dt.budget_approved_at ? formatDate(dt.budget_approved_at) : ""
                          }}
                        </td>
                        <td class="text-center">
                          <template v-if="canEditBudget(dt)">
                            <a
                              v-if="auth_check && !superadmin"
                              class="btn btn-sm btn-primary"
                              @click="getBudgetData(dt)"
                              ><i class="fa fa-edit"></i
                            ></a>
                            <a
                              v-else
                              class="btn btn-sm btn-primary"
                              @click="getBudgetAmountHistory(1, dt.month)"
                              ><i class="fa fa-edit"></i
                            ></a>
                          </template>
                          <template v-else>
                            <button
                              v-if="parseInt(dt.status) === 1"
                              class="btn btn-sm btn-primary"
                              @click="getBudgetData(dt)"
                            >
                              <i class="fa fa-eye"></i>
                            </button>
                            <button
                              v-else
                              class="btn btn-sm btn-info"
                              @click="getBudgetData(dt)"
                            >
                              <i class="fa fa-edit"></i>
                            </button>
                          </template>
                        </td>
                      </tr>
                      <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="text-right font-weight-bold">Total</td>
                        <td class="text-right font-weight-bold">
                          {{ total_budget_amount }}
                        </td>
                        <td class="text-right font-weight-bold">
                          {{ total_approved_amount }}
                        </td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </template>
            <template v-else>
              <div class="row">
                <div class="col-lg-12">
                  <h3 class="text-center text-danger">No Record Found</h3>
                </div>
              </div>
            </template>
          </div>
        </div>
      </div>
    </div>

    <div
      v-if="budgetInputModal"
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
              Cash Budget <span v-html="action"></span>
            </h5>
            <a @click="budgetInputModal = false">
              <i class="fa fa-times-circle text-danger fa-2x"></i>
            </a>
          </div>
          <div class="modal-body pt-0">
            <div class="modal-content-result content-result" id="body_result_section">
              <div class="row" v-if="modalLoader">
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
                  <h3>
                    Budget <span v-html="action"></span> for the period of
                    <span v-html="budgetMonth"></span>
                  </h3>
                  <table class="table table-bordered">
                    <thead>
                      <tr class="bg-primary text-center">
                        <td>Sl</td>
                        <template v-if="parseFloat(child_data.length) > 0 && parseFloat(employee_budget_data.length) == 0">
                          <td>Unit</td>
                          <td>Cost Center</td>
                        </template>
                        <td>COA</td>
                        <td>Budget Amount</td>
                        <td
                          v-if="action == 'approve' || parseInt(masterData.status) === 1"
                        >
                          Approve Amount
                        </td>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="parseFloat(employee_budget_data.length) > 0">
                        <tr v-for="(dt, i) in employee_budget_data" :key="i">
                          <td class="text-center">{{ i + 1 }}</td>
                          <td>[{{ dt.coa_code }}] {{ dt.coa_name }}</td>
                          <td class="text-right">
                            <input
                              type="number"
                              v-model="dt.budget_amount"
                              class="form-control text-right" readonly
                            />
                          </td>
                          <td
                            v-if="action == 'approve' || parseInt(masterData.status) === 1"
                          >
                            {{ dt.approved_amount }}
                          </td>
                        </tr>
                      </template>
                      <template v-else>
                        <template v-for="(dt, i) in child_data">
                          <tr v-if="dt.coa" :key="i">
                            <td class="text-center">{{ i + 1 }}</td>
                            <td class="text-center">
                              {{ masterData.unit?.hr_unit_short_name }}
                            </td>
                            <td class="text-center">
                              {{ masterData.cost_center?.name }}
                            </td>
                            <td>[{{ dt.coa?.code }}] {{ dt.coa?.name }}</td>
                            <td class="text-right">
                              <span
                                v-if="
                                  action == 'approve' || parseInt(masterData.status) === 1
                                "
                              >
                                {{ dt.budget_amount }}
                              </span>
                              <input
                                v-else
                                type="number"
                                v-model="dt.budget_amount"
                                class="form-control text-right"
                              />
                            </td>
                            <td
                              class="text-right"
                              v-if="
                                action == 'approve' || parseInt(masterData.status) === 1
                              "
                            >
                              <span v-if="parseInt(masterData.status) === 1">
                                {{ dt.approved_amount }}
                              </span>
                              <input
                                v-else
                                type="number"
                                v-model="dt.approved_amount"
                                class="form-control text-right"
                              />
                            </td>
                          </tr>
                        </template>
                      </template>
                    </tbody>
                    <tfoot>
                      <tr>
                        <td></td>
                        <template v-if="parseFloat(child_data.length) > 0 && parseFloat(employee_budget_data.length) == 0">
                          <td></td>
                          <td></td>
                        </template>
                        <td class="text-right font-weight-bold">Total</td>
                        <td class="text-right font-weight-bold">
                          {{ child_total_budget_amount }}
                        </td>
                        <td
                          v-if="action == 'approve' || parseInt(masterData.status) === 1"
                          class="text-right font-weight-bold"
                        >
                          {{ child_total_approved_amount }}
                        </td>
                      </tr>
                    </tfoot>
                  </table>

                  <button
                    v-if="parseInt(masterData.status) === 0"
                    class="btn btn-warning float-right"
                    :disabled="dataSubmitLoader"
                    @click="dataSubmit"
                  >
                    <i class="fa fa-spin fa-spinner" v-if="dataSubmitLoader"></i>
                    <span v-if="auth_check && !superadmin">Approve</span>
                    <span v-else>Make Draft</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div
      v-if="dept_budget_modal"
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
            <h4 class="modal-title capitalize font-weight-bold" id="modal-title-right">
              Departmental Cash Budget for the month of
              <label for="" class="font-weight-bold" style="font-size: 20px">{{
                formatMonthYear(dept_cash_budget_month)
              }}</label>
            </h4>
            <a @click="dept_budget_modal = false">
              <i class="fa fa-times-circle text-danger fa-2x"></i>
            </a>
          </div>
          <div class="modal-body pt-0">
            <div class="modal-content-result content-result" id="body_result_section">
              <div class="row" v-if="dept_budget_loader">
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
                  <table class="table table-bordered">
                    <thead>
                      <tr class="bg-primary text-center">
                        <td>Sl</td>
                        <td>COA</td>
                        <td>Budget Amount</td>
                        <td>Approve Amount</td>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-for="(emp, e) in dept_budget_data">
                        <tr :key="e">
                          <td colspan="4" class="font-weight-bold">
                            [{{ dept_employees[e]?.associate_id }}]
                            {{ dept_employees[e]?.name }}
                          </td>
                        </tr>
                        <tr v-for="(dt, i) in emp" :key="i">
                          <td class="text-center">{{ i + 1 }}</td>
                          <td>[{{ dt.coa_code }}] {{ dt.coa_name }}</td>
                          <td class="text-right">{{ dt.budget_amount }}</td>
                          <td class="text-right">
                            <span v-if="parseInt(masterData.status) === 1">
                              {{ dt.approved_amount }}
                            </span>
                            <input
                              v-else
                              type="text"
                              v-model="dt.approved_amount"
                              class="form-control text-right"
                            />
                          </td>
                        </tr>
                      </template>
                    </tbody>
                  </table>
                  <button
                    v-if="parseInt(masterData.status) === 0"
                    class="btn btn-primary float-right"
                    :disabled="deptDataSubmitLoader"
                    @click="deptDataSubmit"
                  >
                    <i class="fa fa-spin fa-spinner" v-if="deptDataSubmitLoader"></i>
                    Approve
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import * as XLSX from "xlsx";
import moment from "moment";
export default {
  name: "MonthlyBudgetReport",
  data() {
    return {
      deptDataSubmitLoader: false,
      data_loader: false,
      dept_budget_loader: false,
      dept_budget_modal: false,
      budgetInputModal: false,
      modalLoader: false,
      dataSubmitLoader: false,
      budgetMonth: "",
      budgetUnit: "",
      budgetCostCenter: "",
      dept_cash_budget_month: "",
      report_data: [],
      dept_employees: [],
      unit_cost_centers: [],
      employee_budget_data: [],
      units: [],
      ledgers: [],
      selectAll: false,
      budget_data: [],
      child_data: [],
      dept_budget_data: [],
      action: "",
      user_id: "",
      dept_head: "",
      auth_check: "",
      superadmin: "",
      masterData: {},
      fields: {
        master_id: "",
        action: "input",
        input_data: [],
      },
      filter: {
        unit_id: "",
        cost_center_id: "",
        budget_month: "",
      },
    };
  },
  props: ["attrs"],
  created() {
    this.units = this.attrs.units;
    this.units.push({ hr_unit_id: -1, hr_unit_name: "All Unit" });
    this.action = this.attrs.action;
    this.user_id = this.attrs.user_id;
    this.dept_head = this.attrs.dept_head;
    this.auth_check = this.attrs.auth_check;
    this.superadmin = this.attrs.superadmin;
    console.log(this.user_id + ", " + this.dept_head + ", " + this.auth_check);
    this.getData();
  },
  // watch: {
  //     'filter.budget_month': function () {
  //         this.getData()
  //     },
  //     'filter.unit_id': function () {
  //         this.getData()
  //     },
  //     'filter.cost_center_id': function () {
  //         this.getData()
  //     },
  // },
  computed: {
    total_budget_amount() {
      return this.budget_data
        .reduce((sum, row) => {
          return sum + (parseFloat(row.budget_amount) || 0);
        }, 0)
        .toFixed(2);
    },
    total_approved_amount() {
      return this.budget_data
        .reduce((sum, row) => {
          return sum + (parseFloat(row.approved_amount) || 0);
        }, 0)
        .toFixed(2);
    },
    child_total_budget_amount() {
      if(this.child_data.length) {
        return this.child_data
          .reduce((sum, row) => {
            return sum + (parseFloat(row.budget_amount) || 0);
          }, 0)
          .toFixed(2);  
      }
      if(this.employee_budget_data.length) {
        return this.employee_budget_data
          .reduce((sum, row) => {
            return sum + (parseFloat(row.budget_amount) || 0);
          }, 0)
          .toFixed(2);
      }
      /*if (this.dept_head) {
        return this.child_data
          .reduce((sum, row) => {
            return sum + (parseFloat(row.budget_amount) || 0);
          }, 0)
          .toFixed(2);
      } else {
        return this.employee_budget_data
          .reduce((sum, row) => {
            return sum + (parseFloat(row.budget_amount) || 0);
          }, 0)
          .toFixed(2);
      }*/
    },
    child_total_approved_amount() {
      return this.child_data
        .reduce((sum, row) => {
          return sum + (parseFloat(row.approved_amount) || 0);
        }, 0)
        .toFixed(2);
    },
  },
  methods: {
    canEditBudget(dt) {
      const deptId = dt.cost_center?.hr_department_id;
      return (
        this.dept_head &&
        deptId &&
        this.attrs.dept_unit.length > 0 &&
        this.attrs.dept_unit.map(String).includes(String(deptId))
      );
    },
    async deptDataSubmit() {
      this.deptDataSubmitLoader = true;
      await axios
        .post("/accounting/dept-budget-data/store", Object.values(this.dept_budget_data))
        .then((res) => {
          this.deptDataSubmitLoader = false;
          this.dept_budget_modal = false;
          this.getData();
        })
        .catch((err) => {
          console.log(err);
          this.deptDataSubmitLoader = false;
        });
    },
    async getBudgetAmountHistory(val, month) {
      this.dept_budget_loader = true;
      this.dept_budget_modal = true;
      this.dept_budget_data = [];
      this.dept_employees = [];
      this.dept_cash_budget_month = month;
      await axios
        .get(`/accounting/budget/dept-budget-data/${month}`)
        .then((res) => {
          this.dept_budget_data = res.data.rslt;
          this.dept_employees = res.data.employees;
          this.dept_budget_loader = false;
          this.masterData.status = res.data.cbt_status;
          console.log(res);
          console.log(this.masterData.status);
        })
        .catch((err) => {
          console.log(err);
        });
    },
    async getBudgetData(row) {
      await axios
        .get("/accounting/budget/get-individual-input-data", {
          params: { month: row.month, user_id: this.user_id },
        })
        .then((res) => {
          console.log(2, this.dept_head);
          this.masterData = row;
          this.fields.master_id = row.id;
          this.budgetInputModal = this.modalLoader = true;

          if (this.canEditBudget(row)) {
            this.child_data = row.childs.map((child) => ({
              ...child,
              budget_input_by: parseInt(child.budget_input_by),
              approved_amount: child.approved_amount ?? child.budget_amount,
            }));
          } else {
            if (parseFloat(res.data.length) > 0) {
              this.employee_budget_data = res.data;
            } else {
              this.child_data = row.childs.map((child) => ({
                ...child,
                budget_amount: this.attrs.action == 'input' ? 0 : child.budget_amount,
                budget_input_by: parseInt(child.budget_input_by),
                approved_amount: child.approved_amount ?? child.budget_amount,
              }));
            }
          }

          console.log(this.child_data);
          this.modalLoader = false;
          this.budgetMonth = row.month;
          this.budgetUnit = row.unit?.hr_unit_short_name;
          this.budgetCostCenter = row.cost_center?.name;
        })
        .catch((err) => {
          console.log(err);
        });
    },
    async dataSubmit() {
      console.log(this.fields);
      this.fields.input_data = this.child_data;
      this.fields.action = this.action;
      this.dataSubmitLoader = true;
      await axios
        .post("/accounting/cash-budget/data-input", this.fields)
        .then((res) => {
          this.dataSubmitLoader = this.budgetInputModal = false;
          this.getData();
          this.fields = {
            master_id: "",
            action: "input",
            input_data: [],
          };
        })
        .catch((err) => {
          console.log(err);
          this.dataSubmitLoader = false;
        });
    },
    select_all() {
      this.selectAll = !this.selectAll;
      this.fields.selected_rows = [];
      if (this.selectAll && this.ledgers.length > 0) {
        this.fields.selected_rows = this.ledgers.map((item) =>
          item.selectable ? item.id : null
        );
      }
    },
    select_single_item() {
      console.log(this.fields.selected_rows);
      console.log(this.ledgers);
      this.selectAll =
        this.fields.selected_rows.length === this.ledgers.length ? true : false;
    },
    getUnitCostCenter() {
      this.unit_cost_centers = this.attrs.cost_centers.filter(
        (item) => parseInt(item.hr_unit_id) === parseInt(this.filter.unit_id)
      );
      console.log(this.filter.unit_id, this.unit_cost_centers);
    },
    async getData() {
      this.data_loader = true;
      this.budget_data = [];
      await axios
        .get("/accounting/budget/input-data", { params: this.filter })
        .then((res) => {
          console.log(res);
          this.budget_data = res.data.budget_data;
          this.data_loader = false;
        })
        .catch((err) => {
          console.log(err);
        });
    },

    refreshTable() {
      this.filter = {
        unit_id: "",
        cost_center_id: "",
        budget_month: "",
      };
      this.getData();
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
      sheetData.push(["Cash Budget Report"]);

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
    formatDate(dateString) {
      const date = new Date(dateString);
      const options = {
        month: "short", // "Sep"
        day: "numeric", // "17"
        year: "numeric", // "2025"
        hour: "2-digit", // "06"
        minute: "2-digit", // "51"
        hour12: true, // "PM"
      };

      // Format and remove comma between date and time
      return date.toLocaleString("en-US", options).replace(",", "");
    },
    formatMonthYear(ymString) {
      const [year, month] = ymString.split("-");
      const date = new Date(year, parseInt(month) - 1); // month is 0-based
      const options = { month: "short", year: "numeric" };
      return date.toLocaleString("en-US", options); // e.g., "November 2025"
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
h1 span,
h2 span,
h3 span,
h4 span,
h5 span,
h6 span {
  font-size: inherit;
}
</style>

<template>
  <div>
    <div class="container-fluid p-0 report-section">
      <div class="col-md-12 p-0">
        <div class="panel panel-info">
          <div class="panel-header bg-azure">
            <h2 class="panel-title py-2 px-4 font-weight-bold">
              Cash Budget <span v-html="action"></span> .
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
                    @change="getMonthYear"
                  />
                  <label>For Month</label>
                </div>
              </div>
              <div class="col-md-2">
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
                  <div class="table-responsive">
                    <table class="table table-bordered">
                      <thead>
                        <tr class="text-center bg-primary">
                          <th>Sl</th>
                          <th>Unit</th>
                          <th>Cost Center</th>
                          <th>Month</th>
                          <th>Budget Amount</th>
                          <th>HOD Approved</th>
                          <th>Finance Approved</th>
                          <th>Budget Input By</th>
                          <th>HOD Approved By </th>
                          <th>Finance Approved By</th>
                          <th>Status</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(dt, i) in budget_data" :key="i">
                          <td class="text-center">{{ i + 1 }}</td>
                          <td class="text-center">{{ dt.unit }}</td>
                          <td class="text-center">{{ dt.cost_center }}</td>
                          <td class="text-center">{{ formatMonthYear(dt.month) }}</td>
                          <td class="text-right">{{ numberFormat(dt.budget_amount) }}</td>
                          <td class="text-right">{{ numberFormat(dt.hod_approved_amount > 0 ? dt.hod_approved_amount : dt.approved_amount) }}</td>
                          <td class="text-right">{{ numberFormat(dt.approved_amount) }}</td>
                          <td class="nowrap">
                            <template v-if="dt.has_budget_input">
                              {{ dt.budget_input_by?.name }} {{ dt.budget_input_by ? `(${dt.budget_input_by.associate_id})` : '' }}  
                            </template>
                            <template v-if="dt.budgetInputBy">{{ dt.budgetInputBy }}</template>
                          </td>
                          <td>
                            <span v-if="dt.hodApprovedBy">{{ dt.hodApprovedBy }}</span>
                            <span v-else> - </span>
                          </td>
                          <td>
                            <span v-if="dt.budgetApprovedBy">{{ dt.budgetApprovedBy }}</span>
                            <span v-else> - </span>
                          </td>
                          <td class="text-center">
                            <span class="badge badge-warning" v-if="dt.status == 0">
                              Pending</span
                            >
                            <span class="badge badge-primary" v-if="dt.status == 3">
                              HOD Draft</span
                            >
                            <span class="badge badge-info" v-if="dt.status == 4">
                              HOD Approved</span
                            >
                            <span class="badge badge-success" v-if="dt.status == 1">
                              Approved</span
                            >
                            <span class="badge badge-danger" v-if="dt.status == 2">
                              Rejected</span
                            >
                          </td>
                          <td class="text-center nowrap">
                            <template
                              v-if="attrs.action === 'approve' && parseInt(dt.status) === 1"
                            >
                              <button
                                class="btn btn-sm btn-success"
                                @click="getBudgetData(dt, 'view')"
                              >
                                <i class="fa fa-eye"></i>
                              </button>
                              <a
                                v-if="canEditBudget(dt)"
                                class="btn btn-sm btn-primary"
                                @click="getBudgetAmountHistory(dt.id, dt.month, dt)"
                                ><i class="fa fa-eye"></i
                              ></a>
                            </template>

                            <template v-else>
                              <template v-if="attrs.action === 'input'">
                                <button
                                  class="btn btn-sm btn-info"
                                  @click="getBudgetData(dt, 'input')"
                                >
                                  <i class="fa fa-edit"></i>
                                </button>
                              </template>
                              <template v-else-if="dt.budget_amount > 0">
                                <template
                                  v-if="
                                    parseInt(dt.status) === 0 || parseInt(dt.status) === 3
                                  "
                                >
                                  <a 
                                    class="btn btn-sm btn-primary"
                                    @click="getBudgetAmountHistory(dt.id, dt.month, dt)"
                                    ><i class="fa fa-edit"></i
                                  ></a>
                                  <!-- <a
                                    v-if="canEditBudget(dt)"
                                    class="btn btn-sm btn-primary"
                                    @click="getBudgetAmountHistory(dt.id, dt.month, dt)"
                                    ><i class="fa fa-edit"></i
                                  ></a> -->
                                </template>
                                <template v-if="parseInt(dt.status) == 4">
                                  <template v-if="attrs.is_approve">
                                    <a
                                      class="btn btn-sm btn-primary"
                                      @click="getBudgetData(dt, 'approve')"
                                      ><i class="fa fa-edit"></i
                                    ></a>
                                  </template>
                                  <template v-else>
                                    <a
                                      v-if="canEditBudget(dt)"
                                      class="btn btn-sm btn-primary"
                                      @click="getBudgetAmountHistory(dt.id, dt.month, dt)"
                                      ><i class="fa fa-eye"></i
                                    ></a>
                                  </template>
                                </template>
                              </template>
                            </template>
                          </td>
                        </tr>
                        <tr>
                          <td></td>
                          <td></td>
                          <td></td>
                          <td class="text-right font-weight-bold">Total</td>
                          <td class="text-right font-weight-bold">
                            {{ numberFormat(total_budget_amount) }}
                          </td>
                          <td class="text-right font-weight-bold">
                            {{ numberFormat(total_hod_approved_amount) }}
                          </td>
                          <td class="text-right font-weight-bold">
                            {{ numberFormat(total_approved_amount) }}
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
              Cash Budget <span v-html="action"></span> ..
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
                        <template v-if="view_mode == 0">
                          <td>Unit</td>
                          <td>Cost Center</td>
                        </template>
                        <td>COA</td>
                        <td>Budget Amount</td>
                        <td
                          v-if="
                            parseInt(masterData.status) === 1 ||
                            parseInt(masterData.status) === 4
                          "
                        >
                          <template
                            v-if="
                              action == 'input' &&
                              view_mode == 1 &&
                              (parseInt(masterData.status) === 1 ||
                                parseInt(masterData.status) === 4)
                            "
                          >
                            HOD Approve Amount
                          </template>
                          <template v-else> Approve Amount </template>
                        </td>
                        <td>Budget Submitted By</td>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="view_mode == 1">
                        <tr v-for="(dt, i) in employee_budget_data" :key="i">
                          <td class="text-center">{{ i + 1 }}</td>
                          <td>[{{ dt.coa_code }}] {{ dt.coa_name }}</td>
                          <td class="text-right">
                            <input
                              type="number"
                              v-model="dt.budget_amount"
                              class="form-control text-right"
                              :disabled="dt.status == 1"
                            />
                          </td>
                          <td
                            v-if="
                              action == 'approve' ||
                              parseInt(masterData.status) === 1 ||
                              parseInt(masterData.status) === 4
                            "
                            class="text-right"
                          >
                            {{ dt.approved_amount }}
                          </td>
                        </tr>
                      </template>
                      <template v-else>
                        <template v-for="(dt, i) in child_data">
                          <tr v-if="dt.coa_code" :key="i">
                            <td class="text-center">{{ i + 1 }}</td>
                            <td class="text-center">
                              {{ masterData.unit }}
                            </td>
                            <td class="text-center">
                              {{ masterData.cost_center }}
                            </td>
                            <td>[{{ dt.coa_code }}] {{ dt.coa_name }}</td>
                            <td class="text-right">
                              <span
                                v-if="
                                  action == 'approve' ||
                                  parseInt(masterData.status) === 1 ||
                                  parseInt(masterData.status) === 4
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
                                action == 'approve' ||
                                parseInt(masterData.status) === 1 ||
                                parseInt(masterData.status) === 4
                              "
                            >
                              <span
                                v-if="parseInt(masterData.status) === 1"
                                class="text-right"
                              >
                                {{ dt.approved_amount }}
                              </span>
                              <input
                                v-else
                                type="number"
                                v-model="dt.approved_amount"
                                class="form-control text-right"
                              />
                            </td>
                            <td class="text-center">
                              <!-- <span v-if="masterData.budget_input_by">
                                {{ masterData.budget_input_by.name }} ({{ masterData.budget_input_by.associate_id }})
                              </span>
                              <span v-else>-</span> -->
                            </td>
                          </tr>
                        </template>
                      </template>
                    </tbody>
                    <tfoot>
                      <tr>
                        <td></td>
                        <template v-if="view_mode == 0">
                          <td></td>
                          <td></td>
                        </template>
                        <td class="text-right font-weight-bold">Total</td>
                        <td class="text-right font-weight-bold">
                          {{ child_total_budget_amount }}
                        </td>
                        <td
                          v-if="
                            action == 'approve' ||
                            parseInt(masterData.status) === 1 ||
                            parseInt(masterData.status) === 4
                          "
                          class="text-right font-weight-bold"
                        >
                          {{ child_total_approved_amount }}
                        </td>
                      </tr>
                    </tfoot>
                  </table>
                  <template v-if="attrs.action === 'input'">
                    <template v-if="parseInt(masterData.status) === 0">
                      <button
                        v-if="
                          view_mode == 0 ||
                          (view_mode !== 0 &&
                            employee_budget_data &&
                            employee_budget_data[0] &&
                            employee_budget_data[0].status == 0)
                        "
                        class="btn btn-warning float-right"
                        :disabled="dataSubmitLoader"
                        @click="dataSubmit"
                      >
                        <!-- Loader Icon -->
                        <i v-if="dataSubmitLoader" class="fa fa-spin fa-spinner"></i>
                        <i v-else class="fa fa-save"></i>

                        <!-- Button Text -->
                        <span>
                          {{ view_mode === 0 ? "Make Draft" : "Final Save" }}
                        </span>
                      </button>
                    </template>
                    <template v-if="parseInt(masterData.status) === 4">
                      <h4 class="text-red text-right">Already HOD Approved</h4>
                    </template>
                  </template>

                  <button
                    v-if="parseInt(masterData.status) === 4 && attrs.is_approve"
                    class="btn btn-warning float-right"
                    :disabled="dataSubmitLoader"
                    @click="dataSubmit"
                  >
                    <i class="fa fa-spin fa-spinner" v-if="dataSubmitLoader"></i>
                    <i v-else class="fa fa-save"></i>
                    <span>..Approve..</span>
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
                        <td>HOD Approve Amount</td>
                        <td>Budget Submitted By</td>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-for="(emp, emp_id) in dept_budget_data">
                        <tr :key="emp_id">
                          <td colspan="2" class="font-weight-bold">
                            [{{ dept_employees[emp_id]?.associate_id }}]
                            {{ dept_employees[emp_id]?.name }}
                          </td>
                          <td class="text-right font-weight-bold">
                            {{
                              dept_budget_summary?.emp_wise_amount?.[emp_id]?.budget || 0
                            }}
                          </td>
                          <td class="text-right font-weight-bold">
                            {{
                              dept_budget_summary?.emp_wise_amount?.[emp_id]?.approve || 0
                            }}
                          </td>
                        </tr>

                        <tr v-for="(dt, i) in emp" :key="`${emp_id}-${i}`">
                          <td class="text-center">{{ i + 1 }}</td>
                          <td>[{{ dt.coa_code }}] {{ dt.coa_name }}</td>
                          <td class="text-right">{{ dt.budget_amount }}</td>
                          <td class="text-right">
                            <span
                              v-if="
                                parseInt(masterData.status) === 1 ||
                                parseInt(masterData.status) === 4
                              "
                            >
                              {{ dt.approved_amount }}
                            </span>
                            <input
                              v-else
                              type="text"
                              v-model="dt.approved_amount"
                              class="form-control text-right"
                              @input="onChangeDeptAmount"
                            />
                          </td>
                          <td class="text-center">
                            {{ dt.employee_name }} ({{ dt.associate_id }})
                          </td>
                        </tr>
                      </template>
                    </tbody>
                    <tfoot>
                      <tr class="fwb">
                        <td colspan="2" class="text-center">Total</td>
                        <td class="text-right">
                          {{ dept_budget_summary.total_budget_amount }}
                        </td>
                        <td class="text-right">
                          {{ dept_budget_summary.total_approve_amount }}
                        </td>
                      </tr>
                    </tfoot>
                  </table>
                  <button
                    v-if="parseInt(masterData.status) === 0 || parseInt(masterData.status) === 3"
                    class="btn btn-primary float-right"
                    :disabled="deptDataSubmitLoader"
                    @click="deptDataSubmit"
                  >
                    <i class="fa fa-spin fa-spinner" v-if="deptDataSubmitLoader"></i>
                    <i v-else class="fa fa-save"></i>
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
  name: "CashBudgetInput",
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
      dept_budget_summary: [],
      action: "",
      user_id: "",
      dept_head: "",
      auth_check: "",
      superadmin: "",
      masterData: {},
      view_mode: 0, // 0 = child, 1 = employee
      fields: {
        user_id: "",
        unit_id: "",
        month: "",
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
    total_hod_approved_amount() {
      return this.budget_data
        .reduce((sum, row) => {
          return sum + (parseFloat(row.hod_approved_amount > 0 ? row.hod_approved_amount : row.approved_amount) || 0);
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
      if (this.view_mode == 0) {
        return this.child_data
          .reduce((sum, row) => {
            return sum + (parseFloat(row.budget_amount) || 0);
          }, 0)
          .toFixed(2);
      }
      if (this.view_mode == 1) {
        return this.employee_budget_data
          .reduce((sum, row) => {
            return sum + (parseFloat(row.budget_amount) || 0);
          }, 0)
          .toFixed(2);
      }
    },
    child_total_approved_amount() {
      if (this.view_mode == 0) {
        return this.child_data
          .reduce((sum, row) => {
            return sum + (parseFloat(row.approved_amount) || 0);
          }, 0)
          .toFixed(2);
      }
      if (this.view_mode == 1) {
        return this.employee_budget_data
          .reduce((sum, row) => {
            return sum + (parseFloat(row.approved_amount) || 0);
          }, 0)
          .toFixed(2);
      }
    },
  },
  mounted() {
    const today = new Date();
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, "0");
    // 🔥 set default month (important)
    this.filter.budget_month = `${year}-${month}`;
    // update display text
    this.getMonthYear();
    this.getData();
  },
  methods: {
    getMonthYear() {
      if (this.filter.budget_month) {
        const [year, month] = this.filter.budget_month.split("-");
        const date = new Date(year, month - 1);
        const monthName = date.toLocaleString("en-US", { month: "long" });

        this.selectedMonth = `${monthName} ${year}`;
      }
    },
    canEditBudget(dt) {
      if (this.attrs.superadmin) {
        return true;
      }
      const deptId = dt.cost_center?.hr_department_id;

      const deptUnits = Array.isArray(this.attrs.dept_unit)
        ? this.attrs.dept_unit
        : Object.values(this.attrs.dept_unit || {});

      return (
        this.dept_head &&
        deptId &&
        deptUnits.length > 0 &&
        deptUnits.map(String).includes(String(deptId))
      );
    },
    async deptDataSubmit() {
      if (parseFloat(this.dept_budget_summary.total_budget_amount) == 0) {
        $.notify("The budget amount must be more than 0", "error");
        return;
      }
      this.deptDataSubmitLoader = true;
      await axios
        .post("/accounting/dept-budget-data/store", Object.values(this.dept_budget_data))
        .then((res) => {
          $.notify(res.data.message, res.data.status);
          if (res.data.status == "success") {
            this.deptDataSubmitLoader = false;
            this.dept_budget_modal = false;
            this.getData();
          }
        })
        .catch((err) => {
          console.log(err);
          this.deptDataSubmitLoader = false;
        });
    },
    async getBudgetAmountHistory(id, month, dt) {
      // console.log(dt);
      this.dept_budget_loader = true;
      this.dept_budget_modal = true;
      this.dept_budget_data = [];
      this.dept_budget_summary = [];
      this.dept_employees = [];
      this.dept_cash_budget_month = month;
      let search_items = {
        month: dt.month,
        unit_id: dt.unit_id,
        budget_input_by: dt.budget_input_by
      };
      await axios
        .get(`/accounting/budget/dept-budget-data`, {params: search_items})
        .then((res) => {
          this.dept_budget_data = res.data.rslt;
          this.dept_budget_summary = res.data.summary;
          this.dept_employees = res.data.employees;
          this.dept_budget_loader = false;
          this.masterData.status = res.data.cbt_status;
        })
        .catch((err) => {
          console.log(err);
        });
    },
    async getBudgetData(row, type = null) {
      // console.log('N: '+type, row);
      this.view_mode = 0;
      this.budgetInputModal = true;
      this.masterData = row;
      
      this.budgetMonth = row.month;
      this.budgetUnit = row.unit;
      this.budgetCostCenter = row.cost_center;
      this.child_data = [];

      this.fields.master_id = row.id;
      this.fields.user_id = parseInt(row.budget_input_by);
      this.fields.unit_id = parseInt(row.unit_id);
      this.fields.month = row.month;

      // console.log(this.masterData);
      // console.log(this.attrs.is_approve);
      if (type == "approve" || type == "view") {
        // console.log("row",row);
        this.modalLoader = true;
        await axios
        .get("/accounting/budget/get-individual-input-data", {
          params: {id: '', unit_id: row.unit_id, month: row.month, user_id: parseInt(row.budget_input_by) },
        })
        .then((res) => {
          // console.log(res.data);
          this.child_data = res.data.map((items) => ({
            ...items,
            budget_input_by: parseInt(items.budget_input_by),
            approved_amount: items.approved_amount ? items.approved_amount : items.budget_amount,
          }));
          this.modalLoader = false;
        });
      } else {
        this.modalLoader = true;
        await axios
          .get("/accounting/budget/get-individual-input-data", {
            params: { id: '', unit_id: row.unit_id, month: row.month, user_id: this.user_id },
          })
          .then((res) => {
            // console.log(res.data);
            if (this.attrs.action === "input") {
              if (parseFloat(res.data.length) > 0) {
                this.employee_budget_data = res.data;
                this.view_mode = 1;
              } else {
                this.child_data = row.childs.map((child) => ({
                  ...child,
                  budget_amount:
                    this.attrs.action == "input" && row.status == 0
                      ? 0
                      : child.budget_amount,
                  budget_input_by: parseInt(child.budget_input_by),
                }));
              }
            } else {
              this.child_data = row.childs.map((child) => ({
                ...child,
                budget_input_by: parseInt(child.budget_input_by),
                approved_amount: child.approved_amount ?? child.budget_amount,
              }));
            }
            this.modalLoader = false;
          })
          .catch((err) => {
            console.log(err);
          });
      }
    },
    async dataSubmit() {
      if (parseFloat(this.child_total_budget_amount) == 0) {
        $.notify("The budget amount must be more than 0", "error");
        return;
      }
      this.fields.action = this.action;
      this.fields.view_mode = this.view_mode;
      this.fields.input_data = this.child_data;
      if (this.attrs.action == "input") {
        if (this.view_mode == 1) {
          this.fields.employee_data = this.employee_budget_data;
          this.fields.input_data = [];
        }
      } else {
        if (parseFloat(this.child_total_approved_amount) == 0) {
          $.notify("The budget approve amount must be more than 0", "error");
          return;
        }
      }
      this.dataSubmitLoader = true;
      console.log(this.fields);
      await axios
        .post("/accounting/cash-budget/data-input", this.fields)
        .then((res) => {
          this.dataSubmitLoader = this.budgetInputModal = false;
          this.getData();
          this.fields = {
            user_id: "",
            unit_id: "",
            month: "",
            master_id: "",
            action: "input",
            input_data: []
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
      if(this.filter.budget_month){
        this.data_loader = true;
        this.budget_data = [];
        await axios
          .get("/accounting/budget/input-data", { params: this.filter })
          .then((res) => {
            this.budget_data = res.data.budget_data;
            console.log(this.budget_data);
            this.data_loader = false;
          })
          .catch((err) => {
            console.log(err);
          });  
      }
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
      return new Intl.NumberFormat("en-IN").format(parseFloat(value).toFixed(2));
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
    onChangeDeptAmount() {
      const data = this.dept_budget_data;
      const summary = {
        emp_wise_amount: {},
        total_budget_amount: 0,
        total_approve_amount: 0,
      };

      for (const emp_id in data) {
        if (Object.prototype.hasOwnProperty.call(data, emp_id)) {
          const empDataArray = data[emp_id];

          let empBudget = 0;
          let empApprove = 0;

          empDataArray.forEach((item) => {
            const budget = parseFloat(item.budget_amount) || 0;
            const approve = parseFloat(item.approved_amount) || 0;

            empBudget += budget;
            empApprove += approve;

            summary.total_budget_amount += budget;
            summary.total_approve_amount += approve;
          });

          summary.emp_wise_amount[emp_id] = {
            budget: empBudget,
            approve: empApprove,
          };
        }
      }

      this.dept_budget_summary = summary;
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

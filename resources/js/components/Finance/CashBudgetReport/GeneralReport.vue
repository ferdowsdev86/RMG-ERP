<template>
  <div>
    <div class="container-fluid p-0 report-section">
      <div class="panel panel-info">
        <div class="panel-header bg-azure">
          <h2 class="panel-title py-2 px-4 font-weight-bold">General Budget Report</h2>
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-md-2">
              <div class="form-group has-float-label select-search-group">
                <v-select
                  multiple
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
            <div class="col-md-6">
              <button class="btn btn-primary btn-sm" @click="getData">
                <i class="fa fa-search"></i>
              </button>
              <button class="btn btn-danger btn-sm" @click="refreshTable">
                <i class="fa fa-refresh"></i>
              </button>
              <button class="btn btn-success btn-sm" @click="exportExcel">
                <i class="fa fa-file-excel-o"></i>
              </button>
              <button class="btn btn-info btn-sm" @click="pdfDownload">
                <i class="fa fa-file-pdf-o"></i>
              </button>
            </div>
          </div>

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
            <div class="col-lg-12">
              <table class="table table-bordered" id="reportTable">
                <thead>
                    <tr>
                        <td class="text-center font-weight-bold" colspan="7" v-if="!filter.unit_id.includes(-1)">General Budget Report</td>
                        <td class="text-center font-weight-bold" colspan="6" v-else>General Budget Report</td>
                    </tr>
                  <tr>
                    <th class="text-center py-1 bg-primary" rowspan="2">Sl</th>
                    <th class="text-center py-1 bg-primary" rowspan="2" v-if="!filter.unit_id.includes(-1)">Unit</th>
                    <th class="text-center py-1 bg-primary" rowspan="2">Department</th>
                    <th class="text-center py-1 bg-primary" rowspan="2">Ledger Head</th>
                    <th class="text-center py-1 bg-primary" colspan="3">
                      {{ selectedMonth }}
                    </th>
                  </tr>
                  <tr>
                    <th class="text-center py-1 bg-info">Budget</th>
                    <th class="text-center py-1 bg-success">Original</th>
                    <th class="text-center py-1 bg-info">Balance</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(dt, i) in budget_data" :key="i">
                    <td class="text-center">{{ i + 1 }}</td>
                    <td class="text-center" v-if="!filter.unit_id.includes(-1)">{{ dt.unit }}</td>
                    <td>{{ dt.department }}</td>
                    <td>[{{ dt.code }}] {{ dt.name }}</td>
                    <td class="text-right">{{ numberFormat(dt.approved_amount) }}</td>
                    <td class="text-right">{{ numberFormat(dt.actual_amount) }}</td>
                    <td class="text-right">{{ numberFormat(dt.balance_amount) }}</td>
                  </tr>
                  <tr>
                    <td class="text-center font-weight-bold" colspan="4" v-if="!filter.unit_id.includes(-1)">Total</td>
                    <td class="text-center font-weight-bold" colspan="3" v-else>Total</td>
                    <td class="text-right font-weight-bold">{{ numberFormat(total_approved_amount) }}</td>
                    <td class="text-right font-weight-bold">{{ numberFormat(total_actual_amount) }}</td>
                    <td class="text-right font-weight-bold">{{ numberFormat(total_balance_amount) }}</td>
                  </tr>
                  <tr>
                    <td class="text-center font-weight-bold" colspan="7" v-if="!filter.unit_id.includes(-1)">General Data</td>
                    <td class="text-center font-weight-bold" colspan="6" v-else>General Data</td>
                  </tr>
                  <tr v-for="(dt, i) in general_data" :key="i">
                    <td class="text-center">{{ i + 1 }}</td>
                    <td class="text-center" v-if="!filter.unit_id.includes(-1)">{{ dt.unit }}</td>
                    <td>{{ dt.department }}</td>
                    <td>[{{ dt.code }}] {{ dt.name }}</td>
                    <td class="text-right">{{ numberFormat(dt.approved_amount) }}</td>
                    <td class="text-right">{{ numberFormat(dt.actual_amount) }}</td>
                    <td class="text-right">{{ numberFormat(dt.balance_amount) }}</td>
                  </tr>
                  <tr>
                    <td class="text-center font-weight-bold" colspan="4" v-if="!filter.unit_id.includes(-1)">Total</td>
                    <td class="text-center font-weight-bold" colspan="3" v-else>Total</td>
                    <td class="text-right font-weight-bold">0</td>
                    <td class="text-right font-weight-bold">{{ numberFormat(gtotal_actual_amount) }}</td>
                    <td class="text-right font-weight-bold">0</td>
                  </tr>
                </tbody>
              </table>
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
  name: "CashBudgetReport",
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
      selectedMonth: "",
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
      general_data: [],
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
        master_id: "",
        action: "input",
        input_data: [],
      },
      filter: {
        unit_id: [],
        cost_center_id: "",
        budget_month: "",
        report_type: "general"
      },
    };
  },
  props: ["attrs"],
  created() {
    this.units = [
      {
        hr_unit_id: -1,
        hr_unit_short_name: "All Unit",
      },
      ...this.attrs.units,
    ];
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
    gtotal_actual_amount() {
      return this.general_data
        .reduce((sum, row) => {
          return sum + (parseFloat(row.actual_amount) || 0);
        }, 0)
        .toFixed(2);
    },
    total_actual_amount() {
      return this.budget_data
        .reduce((sum, row) => {
          return sum + (parseFloat(row.actual_amount) || 0);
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
    total_balance_amount() {
      return this.budget_data
        .reduce((sum, row) => {
          return sum + (parseFloat(row.balance_amount) || 0);
        }, 0)
        .toFixed(2);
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
    pdfDownload(){
      let unit_ids = this.filter.unit_id;
      unit_ids = unit_ids.join(",");
      window.location = '/accounting/budget/report-data-pdf?unit_ids='+unit_ids+'&bm='+this.filter.budget_month+'&cc='+this.filter.cost_center_id;
    },
    async getData() {      
        if(this.filter.budget_month){
            this.dept_budget_loader = true;
            this.budget_data = [];
            await axios
            .get("/accounting/budget/report-data", { params: this.filter })
            .then((rsp) => {
                console.log(rsp);
                this.budget_data = rsp.data.budget_data;
                this.general_data = rsp.data.general_data;
                console.log(this.general_data);
                this.dept_budget_loader = false;
            })
            .catch((err) => {
                console.log(err);
            });  
        }
    },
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
    async getBudgetAmountHistory(id, month) {
      this.dept_budget_loader = true;
      this.dept_budget_modal = true;
      this.dept_budget_data = [];
      this.dept_budget_summary = [];
      this.dept_employees = [];
      this.dept_cash_budget_month = month;
      await axios
        .get(`/accounting/budget/dept-budget-data/${id}`)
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
      this.view_mode = 0;
      this.budgetInputModal = true;
      this.masterData = row;
      this.fields.master_id = row.id;
      this.budgetMonth = row.month;
      this.budgetUnit = row.unit?.hr_unit_short_name;
      this.budgetCostCenter = row.cost_center?.name;
      if (type == "approve" || type == "view") {
        this.child_data = row.childs.map((child) => ({
          ...child,
          budget_input_by: parseInt(child.budget_input_by),
          approved_amount: child.approved_amount ?? child.budget_amount,
        }));
      } else {
        this.modalLoader = true;
        await axios
          .get("/accounting/budget/get-individual-input-data", {
            params: { id: row.id, month: row.month, user_id: this.user_id },
          })
          .then((res) => {
            // console.log(res.data)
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
      if (this.filter.unit_id[0] == "-1") {
        this.unit_cost_centers = this.attrs.all_cost_centers;
      } else {
        this.unit_cost_centers = this.attrs.cost_centers.filter(
          (item) => parseInt(item.hr_unit_id) === parseInt(this.filter.unit_id[0])
        );
      }
    },

    refreshTable() {
      this.filter = {
        unit_id: [],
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
    exportExcel(){
        const table = document.getElementById("reportTable");
        const workbook = XLSX.utils.table_to_book(table, {
            sheet: "Sheet1"
        });
        XLSX.writeFile(workbook, "report.xlsx");
    },
    excelDownload() {
      // ===== 1. Prepare Header =====
      const sheetData = [];

      // Title
      sheetData.push(["Cash Budget Report"]);
      sheetData.push([`Month: ${this.selectedMonth}`]);
      sheetData.push([]); // empty row

      // Table Header (matches UI)
      sheetData.push([
        "SL",
        "Unit",
        "Department",
        "Ledger Head",
        "Budget",
        "Original",
        "Balance",
      ]);

      // ===== 2. Table Rows =====
      this.budget_data.forEach((row, index) => {
        sheetData.push([
          index + 1,
          row.unit,
          row.department,
          `[${row.code}] ${row.name}`,
          parseFloat(row.approved_amount || 0),
          parseFloat(row.actual_amount || 0),
          parseFloat(row.balance_amount || 0),
        ]);
      });

      // ===== 3. Total Row =====
      sheetData.push([
        "",
        "",
        "",
        "Total",
        parseFloat(this.total_approved_amount),
        parseFloat(this.total_actual_amount),
        parseFloat(this.total_balance_amount),
      ]);

      // ===== 4. Create Worksheet =====
      const worksheet = XLSX.utils.aoa_to_sheet(sheetData);

      // Auto column width
      worksheet["!cols"] = [
        { wch: 6 }, // SL
        { wch: 12 }, // Unit
        { wch: 20 }, // Department
        { wch: 35 }, // Ledger Head
        { wch: 14 }, // Budget
        { wch: 14 }, // Original
        { wch: 14 }, // Balance
      ];

      // ===== 5. Workbook =====
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, worksheet, "Cash Budget");

      // ===== 6. Download =====
      XLSX.writeFile(workbook, `cash-budget-report-${this.filter.budget_month}.xlsx`);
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

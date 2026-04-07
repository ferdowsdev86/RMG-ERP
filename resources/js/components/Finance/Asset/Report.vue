<template>
  <div>
    <div class="card">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0 font-weight-bold" v-if="assetReport">
          <i class="fa fa-book"></i> Asset Report
        </h3>
        <h3 class="card-title mb-0 font-weight-bold" v-else>
          <i class="fa fa-book"></i> Asset Details Report
        </h3>
        <div class="card-tools">
          <button
            class="btn btn-primary btn-sm"
            v-if="assetReport"
            @click="assetMonitoringReportToggle(1)"
          >
            Details Report
          </button>
          <button
            class="btn btn-primary btn-sm"
            v-else
            @click="assetMonitoringReportToggle"
          >
            Asset Report
          </button>
        </div>
      </div>
      <div class="card-body">
        <template v-if="assetReport">
          <div class="row mb-3">
            <div class="col-lg-2">
              <div class="form-group has-float-label has-required mb-0">
                <v-select
                  multiple
                  v-model="filter.unit_id"
                  :options="units"
                  label="hr_unit_short_name"
                  :reduce="(hr_unit_short_name) => hr_unit_short_name.hr_unit_id"
                  placeholder="Choose Unit..."
                  id="unit"
                >
                </v-select>
                <label for="unit">Unit </label>
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group has-float-label has-required mb-0">
                <v-select
                  v-model="filter.major_category_id"
                  :options="major_cat_values"
                  label="name"
                  :reduce="(mjrc) => mjrc.id"
                  placeholder="Choose Major Category..."
                  id="major-category"
                  @input="getMinorCategories"
                >
                </v-select>
                <label for="major-category">Major Category</label>
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group has-float-label has-required mb-0">
                <v-select
                  v-model="filter.minor_category_id"
                  :options="minor_cat_values"
                  label="name"
                  :reduce="(mnrc) => mnrc.id"
                  placeholder="Choose Minor Category..."
                  id="minor-category"
                >
                </v-select>
                <label for="minor-category">Minor Category</label>
              </div>
            </div>
            <div class="col-lg-2">
              <div class="form-group has-float-label has-required mb-0">
                <v-select
                  v-model="filter.product_id"
                  :options="product_list"
                  label="name"
                  :reduce="(ai) => ai.id"
                  placeholder="Choose Items..."
                  id="product"
                >
                </v-select>
                <label for="product">Product</label>
              </div>
            </div>
            <div class="col-lg-2">
              <button class="btn btn-primary btn-sm" @click="getData">
                <i class="fa fa-search"></i>
              </button>
              <a @click="excelDownload('mainTable', 'AssetReport')" class="btn btn-primary btn-sm"
                ><i class="fa fa-file-excel-o"></i> Excel</a
              >
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <table class="table table-bordered" id="mainTable">
                <thead>
                  <tr class="text-center">
                    <th>Sl</th>
                    <th>Major Category</th>
                    <th>Minor Category</th>
                    <th>Item</th>
                    <th nowrap>Dep. Rate</th>
                    <th>Qty</th>
                    <th>Value</th>
                    <th>Depreciation</th>
                    <th>WDV</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(dt, i) in rspData" :key="i">
                    <td class="text-center">{{ i + 1 }}</td>
                    <td>{{ dt.major_category }}</td>
                    <td>{{ dt.minor_category }}</td>
                    <td>{{ dt.name }}</td>
                    <td class="text-center">{{ dt.rate }}</td>
                    <td class="text-center">
                      <a class="text-success" @click="onClickDetails(dt)">{{ dt.qty }}</a>
                    </td>
                    <td class="text-right">{{ parseFloat(dt.value).toFixed(2) }}</td>
                    <td class="text-right">
                      {{ dt.dep_amount ? parseFloat(dt.dep_amount).toFixed(2) : 0 }}
                    </td>
                    <td class="text-right">
                      {{ dt.wdv ? parseFloat(dt.wdv).toFixed(2) : 0 }}
                    </td>
                  </tr>
                  <tr>
                    <td colspan="5" class="text-center font-weight-bold">Total</td>
                    <td class="text-center font-weight-bold">{{ total_qty }}</td>
                    <td class="text-right font-weight-bold">{{ total_value }}</td>
                    <td class="text-right font-weight-bold">{{ total_depreciation }}</td>
                    <td class="text-right font-weight-bold">{{ total_wdv }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </template>
        <AssetMonitoringReport
          :attributes="attributes"
          v-else-if="assetMonitoringReport"
        />
      </div>
    </div>
    <!-- item details modal -->
    <div
      v-if="itemDetailsModal"
      class="modal fade apps-modal apps-data-modal show"
      id="itemDetailsModal"
      tabindex="-1"
      role="dialog"
      aria-labelledby="appsModalLabel"
      aria-hidden="true"
      data-backdrop="static"
      data-keyboard="false"
      style="padding-right: 8px; display: block"
    >
      <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div
          class="modal-content"
          style="
            height: auto;
            left: 0%;
            width: 100%;
            border-radius: 10px;
            min-height: 400px;
            border: 1px solid #ccc;
            box-shadow: 1px 1px 0px 0px #ccc;
          "
        >
          <button
            type="button"
            @click="itemDetailsModal = false"
            class="close"
            data-dismiss="modal"
            aria-label="Close"
          >
            <i class="fa fa-times"></i>
          </button>
          <div class="content-area p-4">
            <h4 class="font-weight-bold text-center">
              Batch Details
              <a @click="excelDownload('excelSection', 'BatchItem')" class="btn btn-primary btn-sm"
                ><i class="fa fa-file-excel-o"></i> Excel</a
              >
            </h4>
            <hr />
            <div v-if="details_data.loader" class="panel">
              <div class="panel-body">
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
            <div v-else class="item_section row">
              <table
                v-if="details_data?.info?.batch && details_data.info.batch != null"
                class="table table-bordered"
              >
                <thead class="table-info">
                  <tr>
                    <td>Major Category</td>
                    <td>Minor Category</td>
                    <td>Item</td>
                    <td>Qty</td>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>{{ major_cats[details_data.info.major_category_id]?.name }}</td>
                    <td>{{ minor_cats[details_data.info.minor_category_id]?.name }}</td>
                    <td>{{ details_data.info.name }}</td>
                    <td>{{ details_data.info.qty }}</td>
                  </tr>
                </tbody>
              </table>
              <div class="col quick-bom-table table-custom-scrollbar" id="excelSection">
                <table
                  class="table table-bordered table-hover table-fixed modal-table"
                  id="itemList"
                >
                  <thead>
                    <tr class="bg-primary">
                      <!-- <th nowrap>Batch</th>
                                    <th nowrap>Batch Qty</th> -->
                      <th nowrap>Batch Item</th>
                      <th nowrap>Serial Number</th>
                      <th nowrap>Model</th>
                      <th nowrap>Brand</th>
                      <th nowrap>Floor</th>
                      <th nowrap>Line</th>
                    </tr>
                  </thead>
                  <tbody v-if="details_data.batch_items.length > 0">
                    <template v-for="batch in details_data.batch_items">
                      <tr class="table-success">
                        <td colspan="2">
                          <b>{{ batch.name }}</b>
                        </td>
                        <td>
                          <b>{{ batch.qty }}</b>
                        </td>
                        <td colspan="3"></td>
                      </tr>
                      <tr v-for="item in batch.items">
                        <td>{{ item.asset_code }}</td>
                        <td>{{ item.mc_origin_serial }}</td>
                        <td>{{ item.model_no }}</td>
                        <td>{{ item.brand }}</td>
                        <td>{{ item.hr_floor_name }}</td>
                        <td>{{ item.hr_line_name }}</td>
                      </tr>
                    </template>
                  </tbody>
                </table>
              </div>
            </div>
            <hr />
            <div class="row">
              <div class="col">
                <div class="info-box1 has-float-text">
                  <!-- <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Qty"  class="number">{{ total_roll_yds(roll_info.data) }}</a>
                              <p>Total Qty</p> -->
                </div>
              </div>
              <div class="col pl-0">
                <div class="submit-invoice invoice-save-btn pull-right">
                  <button type="button" class="btn btn-outline-success" @click="okModal">
                    <i class="fa fa-check"></i> OK &nbsp;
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
import * as XLSX from "xlsx-js-style";
import AssetMonitoring from "./AssetMonitoring.vue";
import AssetMonitoringReport from "./AssetMonitoringReport.vue";
export default {
  name: "AssetReport",
  components: { AssetMonitoring, AssetMonitoringReport },
  data() {
    return {
      searchBtnLoader: false,
      assetReport: true,
      assetMonitoringReport: false,
      itemDetailsModal: false,
      btnDisable: false,
      btnLoader: false,
      inventory_account_id: null,
      cwip_asset_account_id: null,
      product_list: [],
      filter: {
        from_date: null,
        to_date: null,
        unit_id: [],
        major_category_id: "",
        minor_category_id: "",
        product_id: "",
      },
      search_params: {
        unit_name: null,
        grn_no: null,
        po_no: null,
        name: null,
      },
      rspData: [],
      units: [],
      major_cats: [],
      major_cat_values: [],
      minor_cats: [],
      minor_cat_values: [],
      total_page: 0,
      current_page: 0,
      total_products: 0,
      showing_per_page: [100, 200, 500],
      per_page: 100,
      cost_centers: [],
      departments: [],
      lines: [],
      coa_list: [],
      employees: [],
      assign_types: ["Department", "Employee", "Line"],
      selected_products: [],
      journalModal: false,
      journal_data: {},
      locations: [],
      projects: [],
      details_data: {
        loader: false,
        info: {},
        batch_items: [],
      },
      attributes: {},
    };
  },
  props: ["attrs"],
  created() {
    this.getData();
    this.units = Object.values(this.attrs.units);
    console.log(this.units);
    this.major_cats = this.attrs.major_categories;
    this.major_cat_values = Object.values(this.attrs.major_categories);
    console.log(this.major_cat_values);
    this.minor_cats = this.attrs.minor_categories;
    this.product_list = this.attrs.products;
    this.attributes = {
      units: this.attrs.units,
      major_categories: this.attrs.major_categories,
      minor_categories: this.attrs.minor_categories,
      floors: this.attrs.floors,
      lines: this.attrs.lines,
      products: this.attrs.products,
    };
    console.log(this.attributes.units);
  },
  mounted() {},
  computed: {
    total_qty() {
      return this.rspData.reduce((sum, item) => sum + Number(item.qty), 0);
    },
    total_value() {
      return this.rspData.reduce((sum, item) => sum + Number(item.value), 0).toFixed(2);
    },
    total_depreciation() {
      return this.rspData
        .reduce((sum, item) => sum + Number(item.dep_amount), 0)
        .toFixed(2);
    },
    total_wdv() {
      return this.rspData.reduce((sum, item) => sum + Number(item.wdv), 0).toFixed(2);
    },
  },

  watch: {
    // "filter.unit_id": function () {
    //   this.getData();
    // },
  },
  methods: {
    assetMonitoringReportToggle(val) {
      this.assetMonitoringReport = val == 1 ? true : false;
      this.assetReport = val == 1 ? false : true;

      console.log(this.attributes.units);
    },
    getMinorCategories() {
      this.minor_cat_values = [];
      let minor_cat_values = Object.values(this.attrs.minor_categories);
      this.minor_cat_values = minor_cat_values.filter(
        (el) => el.major_category_id == this.filter.major_category_id
      );
    },
    async getData() {
      this.rspData = [];
      await axios
        .get(`/accounting/asset-report-data`, {
          params: this.filter,
        })
        .then((res) => {
          this.rspData = res.data;
          // console.log(this.rspData);
        })
        .catch((error) => {
          this.errors = true;
        });
    },
    resetSerach() {
      this.search_params = {
        unit_name: null,
        grn_no: null,
        po_no: null,
        name: null,
      };
    },
    okModal() {
      // $("#itemDetailsModal").modal("hide");
      this.itemDetailsModal = false;
    },
    async onClickDetails(row) {
      // console.log(row)
      // $("#itemDetailsModal").modal("show");
      this.itemDetailsModal = true;
      this.details_data.loader = true;
      this.details_data.info = row;
      await axios
        .get(`/accounting/asset-batch-items`, {
          params: {
            batch_no: row.batch,
            product_id: row.product_id,
          },
        })
        .then((res) => {
          // this.rspData = res.data;
          // console.log(res.data);
          if (res.data.type == "success") {
            this.details_data.batch_items = res.data.values;
            this.details_data.loader = false;
          }
        })
        .catch((error) => {
          this.errors = true;
        });
    },
    /*excelDownload() {
        var myBlob = new Blob([$("#excelSection").html()], { type: 'application/vnd.ms-excel' });
        var url = window.URL.createObjectURL(myBlob);
        var a = document.createElement("a");
        document.body.appendChild(a);
        a.href = url;
        a.download = "Batch-Item.xls";
        a.click();
        setTimeout(function () { window.URL.revokeObjectURL(url); }, 0);
    },*/
    excelDownload(id, filename) {
      const table = document.getElementById(id);
      const worksheet = XLSX.utils.table_to_sheet(table);
      const workbook = XLSX.utils.book_new();

      const range = XLSX.utils.decode_range(worksheet["!ref"]);

      for (let R = range.s.r; R <= range.e.r; ++R) {
        for (let C = range.s.c; C <= range.e.c; ++C) {
          const cellRef = XLSX.utils.encode_cell({ r: R, c: C });
          const cell = worksheet[cellRef];
          if (!cell) continue;

          // ===== STYLE SETTINGS =====
          const baseBorder = {
            top: { style: "thin", color: { rgb: "000000" } },
            bottom: { style: "thin", color: { rgb: "000000" } },
            left: { style: "thin", color: { rgb: "000000" } },
            right: { style: "thin", color: { rgb: "000000" } },
          };

          // Summary header (first row)
          if (R === 0) {
            cell.s = {
              fill: { fgColor: { rgb: "C6EFCE" } }, // light green
              font: { bold: true, color: { rgb: "000000" } },
              alignment: { horizontal: "center", vertical: "center", wrapText: true },
              border: baseBorder,
            };
          }
          // Body rows
          else {
            cell.s = {
              border: baseBorder,
              alignment: { horizontal: "left", vertical: "center" },
            };
          }
        }
      }

      // Optional: Auto column width
      const colCount = range.e.c - range.s.c + 1;
      worksheet["!cols"] = Array.from({ length: colCount }, () => ({ wch: 15 }));

      XLSX.utils.book_append_sheet(workbook, worksheet, "Sheet1");
      XLSX.writeFile(workbook, filename+".xlsx");
    },
  },
};
</script>

<style scoped>
.modal-open .apps-modal .modal-dialog {
  left: 10%;
}
.modal-xl {
  max-width: 82% !important;
}
#itemDetailsModal button.close {
  position: absolute;
  right: 20px;
  top: 20px;
}
.modal-backdrop {
  z-index: 1040 !important;
}
.modal {
  z-index: 1050 !important;
}
</style>

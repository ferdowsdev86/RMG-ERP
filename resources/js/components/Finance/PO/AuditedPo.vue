<template>
  <div class="row">
    <div class="col-md-12">
      <div class="card card-info">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h4 class="font-weight-bold"><i class="fa fa-list"></i> TAX/VAT Audit List</h4>
          <div class="card-tools">
            <a :href="`/accounting/po-audit`" class="btn btn-sm btn-primary">New Audit</a>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <v-select
                  multiple
                  :options="units"
                  label="name"
                  placeholder="Select Please"
                  id="unit_id"
                  :reduce="(unit) => unit.id"
                  v-model="options.filter.unit_id"
                  class="custom-height-select"
                ></v-select>
                <label for="unit_id">Unit</label>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <v-select
                  :options="po_created_by_ids"
                  label="name"
                  placeholder="Select Please"
                  id="po_created_by_id"
                  :reduce="(po) => po.id"
                  v-model="options.filter.po_created_by"
                  class="custom-height-select"
                ></v-select>
                <label for="po_created_by_id">PO Created By</label>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <label>PO Number</label>
                <input
                  class="form-control"
                  type="text"
                  placeholder="PO Number"
                  v-model.lazy="options.filter.po_ref_no"
                />
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <label>Bill</label>
                <input
                  class="form-control"
                  type="text"
                  placeholder="Bill Number"
                  v-model.lazy="options.filter.bill_no"
                />
              </div>
            </div>
            <div class="col-md-1">
              <div class="form-group has-float-label">
                <label>From Date</label>
                <input
                  class="form-control"
                  placeholder="From Date"
                  type="date"
                  v-model="options.filter.from_date"
                />
              </div>
            </div>
            <div class="col-md-1">
              <div class="form-group has-float-label">
                <label>To Date</label>
                <input
                  class="form-control"
                  placeholder="To Date"
                  type="date"
                  v-model="options.filter.to_date"
                />
              </div>
            </div>
            <div class="col-md-2">
              <div class="btn-group" role="group">
                <button
                  id="per-page-dropdown"
                  type="button"
                  class="btn btn-outline-primary dropdown-toggle"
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
                class="btn btn-danger ml-2"
              >
                <i class="la la-refresh"></i>
              </a>
              <button
                class="btn btn-success float-right"
                :disabled="submitLoading"
                @click="save"
              >
                <i class="fa fa-spin fa-spinner" v-if="submitLoading"></i> Update
              </button>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <div class="table-container">
                <table class="table table-bordered mb-0">
                  <thead>
                    <tr class="text-center bg-primary">
                      <th>Sl</th>
                      <th>
                        <input type="checkbox" v-model="checkAll" @change="toggleAll" />
                        <label :for="'itemAll'"></label>
                      </th>
                      <th>Compliance</th>
                      <th>PO Reference</th>
                      <th>Bill Audit Stage</th>
                      <th>Unit</th>
                      <th>Date</th>
                      <th>Audit by</th>
                      <th>Audited at</th>
                      <th>PO Amount</th>
                      <th>VAT D/ND</th>
                      <th>VAT %</th>
                      <th>VAT Amount</th>
                      <th>Tax %</th>
                      <th>Tax Amount</th>
                      <th>Bill Amount</th>
                      <th>Bill Exclude Vat</th>
                      <th>Bill VAT</th>
                      <th>Bill Tax</th>
                      <th>Payable</th>
                      <th style="width: 120px">Attachment</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="text-center" v-if="dataLoading">
                      <th colspan="20">Data Loading. Please wait...</th>
                    </tr>
                    <template v-else>
                      <tr>
                        <td colspan="9" class="text-right">Total</td>
                        <td class="text-right font-weight-bold">{{ total_amount }}</td>
                        <td></td>
                        <td class="text-right font-weight-bold">
                          {{ total_vat_amount }}
                        </td>
                        <td></td>
                        <td class="text-right font-weight-bold">
                          {{ total_tax_amount }}
                        </td>
                      </tr>
                      <tr
                        v-for="(dt, i) in rspData"
                        :key="i"
                        :class="{ 'highlight-row': dt.selected }"
                      >
                        <td class="text-center">{{ i + 1 }}</td>
                        <td class="text-center">
                          <input
                            type="checkbox"
                            :value="dt"
                            v-model="dt.selected"
                            :id="'item-' + dt.id"
                          />
                          <label :for="'item-' + dt.id"></label>
                        </td>
                        <td class="text-center">
                          <!-- When status = 1 (Yes) -->
                          <a
                            href="javascript:void(0)"
                            class="badge badge-success"
                            v-if="dt.compliance_status == 1"
                            @click="compliance_change(dt)"
                          >
                            Yes
                          </a>

                          <!-- When status = 0 (No) -->
                          <a
                            href="javascript:void(0)"
                            class="badge badge-danger"
                            v-if="dt.compliance_status == 0"
                            @click="compliance_change(dt)"
                          >
                            No
                          </a>
                        </td>
                        <td class="text-center">
                          <a class="text-primary" @click="getPoInfo(dt.id)">{{
                            dt.reference_no
                          }}</a>
                          <a
                            style="float: right"
                            target="_blank"
                            :href="
                              origin + '/pms/billing-audit/po-invoice-print/' + dt.id
                            "
                            ><i style="font-size: 20px" class="las la-file-invoice"></i
                          ></a>
                        </td>
                        <td class="text-center">
                          <label
                            class="badge badge-danger mb-0"
                            v-if="dt.audit_stage == '0'"
                            >No</label
                          >
                          <label
                            class="badge badge-success mb-0"
                            v-else-if="['1', '4', '5'].includes(dt.audit_stage)"
                            >Yes</label
                          >
                        </td>
                        <td class="text-center">{{ dt.unit }}</td>
                        <td class="text-center">{{ dateFormat(dt.po_date) }}</td>
                        <td class="text-right">{{ dt.verifiedby }}</td>
                        <td class="text-right">{{ dt.verify_at }}</td>
                        <td class="text-right">{{ numberFormat(dt.total_price) }}</td>
                        <td class="text-center">
                          <!-- When status = 1 (Yes) -->
                          <a
                            href="javascript:void(0)"
                            class="badge badge-success"
                            v-if="dt.vat_compliance == 1"
                            @click="dt.vat_compliance = 0"
                          >
                            Yes
                          </a>

                          <!-- When status = 0 (No) -->
                          <a
                            href="javascript:void(0)"
                            class="badge badge-danger"
                            v-if="dt.vat_compliance == 0"
                            @click="dt.vat_compliance = 1"
                          >
                            No
                          </a>
                        </td>
                        <td>
                          <input
                            type="text"
                            v-model="dt.vat_percentage"
                            class="form-control text-right" style="width: 50px;"
                            @input="calc(dt)"
                          />
                        </td>
                        <td>
                          <input
                            type="text"
                            v-model="dt.vat"
                            class="form-control text-right" style="width: 100px;"
                            @input="calc2(dt, 'vat')"
                          />
                        </td>
                        <td>
                          <input
                            type="text"
                            v-model="dt.tax_percentage"
                            class="form-control text-right" style="width: 50px;"
                            @input="calc(dt)"
                          />
                        </td>
                        <td>
                          <input
                            type="text"
                            v-model="dt.tax"
                            class="form-control text-right" style="width: 100px;"
                            @input="calc2(dt, 'tax')"
                          />
                        </td>
                        <td class="text-right">{{ dt.bill_amount }}</td>
                        <td class="text-right">{{ dt.bill_exclude_vat }}</td>
                        <td class="text-right">{{ dt.bill_vat_amount }}</td>
                        <td class="text-right">{{ dt.bill_tax_amount }}</td>
                        <td class="text-right">{{ dt.payable }}</td>
                        <td>
                          <template v-if="dt.g_invoice || dt.g_challan || dt.g_vat">
                            <a
                              class="btn btn-sm btn-outline-info"
                              title="Invoice"
                              v-if="dt.g_invoice"
                              target="_blank"
                              :href="origin + '/' + dt.g_invoice"
                              ><i style="font-size: 16px" class="las la-paperclip"></i>
                              Invoice</a
                            ><br v-if="dt.g_invoice && dt.g_vat" />
                            <a
                              class="btn btn-sm btn-outline-warning"
                              title="VAT"
                              v-if="dt.g_vat"
                              target="_blank"
                              :href="origin + '/' + dt.g_vat"
                              ><i style="font-size: 16px" class="las la-paperclip"></i>
                              VAT</a
                            ><br v-if="dt.g_vat && dt.g_challan" />
                            <a
                              class="btn btn-sm btn-outline-success"
                              title="Challan"
                              v-if="dt.g_challan"
                              target="_blank"
                              :href="origin + '/' + dt.g_challan"
                              ><i style="font-size: 16px" class="las la-paperclip"></i>
                              Challan</a
                            >
                          </template>

                          <template v-else>N/a</template>
                        </td>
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
    <div
      v-if="poViewModal"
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
              <i class="fa fa-edit"></i> PO Details View
            </h5>
            <a @click="poViewModal = false">
              <i class="fa fa-times-circle text-danger fa-2x"></i>
            </a>
          </div>
          <div class="modal-body">
            <div class="row" v-if="poViewLoading">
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
            <div class="row">
              <div class="col-lg-12" v-html="modalBodyContent"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import moment from "moment";
export default {
  name: "PoAudit",
  components: {},
  data() {
    const today = new Date().toISOString().split("T")[0];
    return {
      poViewModal: false,
      poViewLoading: false,
      dataLoading: false,
      submitLoading: false,
      modalBodyContent: "",
      units: [],
      po_created_by_ids: [],
      rspData: [],
      checkPerPage: "",
      showPerPage: [500, 1000, 1500, 2000, 3000, "All"],
      options: {
        meta: {},
        links: {},
        request: {
          per_page: 500,
          search: "",
        },
        filter: {
          unit_id: [],
          from_date: "",
          to_date: "",
          po_ref_no: "",
          audited: 1,
          po_created_by: "",
          bill_no: "",
        },
      },
      checkAll: false,
      inputField: [],
      origin: null,
    };
  },
  props: ["attrs"],
  mounted() {
    this.origin = window.location.origin;
    this.units = this.attrs.units;
    this.po_created_by_ids = this.attrs.po_created_by_ids;
    this.getListData();
  },
  computed: {
    total_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.total_price) || 0);
        }, 0)
        .toFixed(2);
    },

    total_payable_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return (
            sum +
            (parseFloat(row.total_price) - parseFloat(row.vat) - parseFloat(row.tax) || 0)
          );
        }, 0)
        .toFixed(2);
    },

    total_vat_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.vat) || 0);
        }, 0)
        .toFixed(2);
    },

    total_tax_amount() {
      return this.rspData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.tax) || 0);
        }, 0)
        .toFixed(2);
    },
  },
  watch: {
    "options.request.per_page": function () {
      this.getListData();
    },
    "options.filter.unit_id": function () {
      this.getListData();
    },
    "options.filter.po_created_by": function () {
      this.getListData();
    },
    "options.filter.from_date": function () {
      this.getListData();
    },
    "options.filter.to_date": function () {
      this.getListData();
    },
    "options.filter.po_ref_no": function () {
      this.getListData();
    },
    "options.filter.bill_no": function () {
      this.getListData();
    },

    rspData: {
      handler() {
        //Check if all items are selected
        this.checkAll = this.rspData.every((item) => item.selected);
      },
      deep: true, //Watch deeply for changes in nested properties
    },
  },
  methods: {
    compliance_change(dt) {
      console.log(parseInt(dt.compliance_status));
      if (parseInt(dt.compliance_status) === 0) {
        dt.compliance_status_selected = true;
        dt.compliance_status = 1;
      } else if (parseInt(dt.compliance_status) === 1) {
        dt.compliance_status_selected = false;
        dt.compliance_status = 0;
      }
      console.log(parseInt(dt.compliance_status));
    },
    async getPoInfo(po_id) {
      this.poViewModal = this.poViewLoading = true;
      this.modalBodyContent = "";
      try {
        await axios.get(`/pms/purchase/order-list/${po_id}/show`).then((rsp) => {
          console.log(rsp);
          this.modalBodyContent = rsp.data.body;
          this.poViewLoading = false;
        });
      } catch (e) {
        console.log(e);
      }
    },
    async save() {
      try {
        this.inputField = this.rspData.filter((item) => item.selected);
        if (this.inputField.length === 0) {
          alert("Please select at least one item.");
          return;
        }
        this.submitLoading = true;
        await axios.post(`/accounting/save-audited-po`, this.inputField).then((rsp) => {
          console.log(rsp);
          if (rsp.data.status == "success") {
            this.inputField = [];
            this.getListData();
          } else {
          }
          this.submitLoading = false;
        });
      } catch (e) {
        console.log(e);
        this.submitLoading = false;
      }
    },
    calc2(dt, type) {
      if(type == 'vat'){
        dt.vat_percentage = 0;
      } else if(type == 'tax') {
        dt.tax_percentage = 0;
      }
      this.calc(dt);
    },
    calc(dt) {
      //VAT Part      
      let vat_p = parseFloat(dt.vat_percentage);
      let net_amount = vat_p > 0 ? dt.bill_amount / (vat_p+100) : dt.bill_amount;
      let vat = vat_p > 0 ? (net_amount * 100) * (vat_p/100) : dt.vat;
      dt.vat = vat_p > 0 ? vat.toFixed(2) : vat;
      dt.bill_exclude_vat = Number(parseFloat(vat_p > 0 ? parseFloat(dt.bill_amount - dt.vat) : dt.sub_total_amount).toFixed(2));
      dt.bill_vat_amount = dt.vat;
      //Tax Part
      let tax_p = parseFloat(dt.tax_percentage);
      let tax = 0;
      if(tax_p == 0){
        tax = parseFloat(dt.tax).toFixed(2);
      } else if(tax_p > 0){
        tax = parseFloat(vat_p > 0 ? (net_amount * 100) * (tax_p/100) : dt.sub_total_amount * (tax_p/100)).toFixed(2);
      }
      dt.tax = dt.bill_tax_amount = tax;

      let payable_amount = 0;
      if(vat_p > 0){
        payable_amount = parseFloat(dt.bill_amount - dt.tax);
        if(dt.vat_compliance == 1){
          payable_amount = parseFloat(payable_amount - dt.vat);
        }
      } else {
        payable_amount = parseFloat(dt.bill_amount - dt.tax - (dt.vat_compliance == 1 ? dt.vat : 0)).toFixed(2);
      }
      console.log(payable_amount);
      dt.payable = Number(parseFloat(payable_amount).toFixed(2));
      dt.bill_amount = vat_p > 0 ? dt.bill_amount : dt.sub_total_amount;
    },
    async getListData(url) {
      this.dataLoading = true;
      this.rspData = [];
      await axios
        .get(url ? url : "/accounting/po-audit-data", {
          params: Object.assign(this.options.request, this.options.filter),
        })
        .then((rsp) => {
          console.log(rsp);
          this.dataLoading = false;
          let rspData = rsp.data.data;
          this.rspData = rspData.map((item) => {
            console.log(item);
            this.calc(item);
            const billAmount = Number(item.bill_amount) || 0;
            const tax = Number(item.tax) || 0;
            const vat = Number(item.vat) || 0;
            const vatCompliance = Number(item.vat_compliance) || 0;
            const vatAmount = Number(item.bill_vat_amount) || 0;
            // const payableAmount = billAmount - tax - (vatCompliance === 1 ? vat : 0);

            return {
              ...item,
              selected: false,
              compliance_status_selected: item.compliance_status == 1 ? true : false,
              tax: tax > 0 ? tax.toFixed(2) : 0,
              vat: vat > 0 ? vat.toFixed(2) : 0,
              bill_amount: parseFloat(billAmount).toFixed(2),
              bill_exclude_vat: parseFloat(item.bill_exclude_vat ?? 0).toFixed(2),
              bill_tax_amount: tax > 0 ? tax.toFixed(2) : 0,
              bill_vat_amount: vat > 0 ? vat.toFixed(2) : 0,
              payable: item.payable
            };
          });
          this.options.links = rsp.data.links;
          this.options.meta = rsp.data.meta;
          console.log(this.rspData);
        });
    },
    refreshTable() {
      this.options.request.search = "";
      (this.options.filter = {
        unit_id: [],
        from_date: "",
        to_date: "",
        po_ref_no: "",
      }),
        this.getListData();
    },
    dateFormat(date) {
      return moment(date).format("DD-MMM-YYYY");
    },
    numberFormat(value) {
      return new Intl.NumberFormat("en-IN").format(parseFloat(value).toFixed(2));
    },
    toggleAll() {
      this.rspData.forEach((item) => {
        item.selected = this.checkAll;
      });
    },
  },
};
</script>
<style scoped>
.table-container {
  max-height: 600px; /* Set your preferred height */
  overflow-y: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
}

thead th {
  position: sticky;
  top: 0;
  z-index: 2;
  background: #0796a6;
  vertical-align: middle !important;
  padding: 0;
}
.highlight-row {
  background: #cbebcb;
}
.form-control {
  border-radius: 5px;
}
.custom-height-select >>> input {
  height: 25px !important;
}
</style>

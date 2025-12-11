<template>
  <div>
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-info">
          <div class="panel-body pb-0">
            <div class="row">
              <div class="col-lg-2">
                <div class="form-group has-float-label mb-0">
                  <v-select
                    v-model="filter.unit_id"
                    :options="units"
                    label="hr_unit_short_name"
                    :reduce="(hr_unit_short_name) => hr_unit_short_name.hr_unit_id"
                    placeholder="Choose Unit..."
                    id="unit"
                    @input="getUnitWiseFloors"
                  >
                  </v-select>
                  <label for="unit">Unit </label>
                </div>
              </div>
              <div class="col-lg-2">
                <div class="form-group has-float-label mb-0">
                  <v-select
                    v-model="filter.floor_id"
                    :options="unit_wise_floors"
                    label="hr_floor_name"
                    :reduce="(flr) => flr.hr_floor_id"
                    placeholder="Choose Floor..."
                    id="floor"
                  >
                  </v-select>
                  <label for="floor">Floor </label>
                </div>
              </div>
              <div class="col-lg-1 pr-0">
                <div class="form-group has-float-label mb-0">
                  <v-select
                    v-model="filter.location_id"
                    :options="locations"
                    label="hr_location_name"
                    :reduce="(lc) => lc.hr_location_id"
                    placeholder="Choose Unit..."
                    id="location"
                  >
                  </v-select>
                  <label for="location">Location </label>
                </div>
              </div>
              <div class="col-lg-2">
                <div class="form-group has-float-label mb-0">
                  <v-select
                    v-model="filter.product_id"
                    :options="products"
                    label="name"
                    :reduce="(prod) => prod.id"
                    placeholder="Choose Product..."
                    id="product_id"
                  >
                  </v-select>
                  <label for="product_id">Product </label>
                </div>
              </div>
              <div class="col-lg-2">
                <div class="form-group has-float-label mb-0">
                  <input
                    type="text"
                    class="form-control"
                    v-model="filter.batch_no"
                    id="batch_no"
                  />
                  <label for="batch_no">Batch Number</label>
                </div>
              </div>
              <div class="col-lg-1 pr-0">
                <div class="form-group has-float-label mb-0">
                  <input
                    type="date"
                    class="form-control"
                    v-model="filter.assign_date"
                    id="assign_date"
                  />
                  <label for="assign_date">Assign Date From</label>
                </div>
              </div>
              <div class="col-lg-1 pr-0">
                <div class="form-group has-float-label mb-0">
                  <input
                    type="date"
                    class="form-control"
                    v-model="filter.assign_date_to"
                    id="assign_date_to"
                  />
                  <label for="assign_date_to">Assign Date To</label>
                </div>
              </div>
              <div class="col-lg-1">
                <button class="btn btn-primary btn-sm" @click="getNUK">
                  <i class="fa fa-search"></i>
                </button>
              </div>
            </div>
          </div>
          <div class="panel-body">
            <DataTable
              :dataUrl="dataUrl"
              :columns="columns"
              ref="inside"
              :exports="exports"
            />
          </div>
        </div>
      </div>
    </div>
    <div
      id="right_modal_item"
      v-if="batchDetailsModal"
      role="dialog"
      aria-labelledby="right_modal_item"
      class="modal right fade show"
      aria-modal="true"
      style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
      <div
        class="modal-dialog modal-lg right-modal-width"
        role="document"
        style="width: 100% !important"
      >
        <div class="modal-content">
          <div class="modal-header">
            <div class="col-md-5 d-flex p-0">
              <a
                class="view prev_btn-job"
                @click="batchDetailsModal = false"
                data-toggle="tooltip"
                data-dismiss="modal"
                data-placement="top"
                title=""
                data-original-title="Freight Certificate"
              >
                <i class="las la-chevron-left"></i>
              </a>
              <h5 class="modal-title right-modal-title capitalize" id="modal-title-right">
                {{ batchDetails.batch }} Asset Batch Items
              </h5>
            </div>
            <div class="col-md-7 d-flex p-0" style="justify-content: end">
              <!-- <button type="button" class="btb btn-sm btn-primary" :disabled="btnDisable" @click="updateBulkConsumption">
                                <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-floppy-o" aria-hidden="true"></i>
                                Save
                            </button> -->
            </div>
          </div>
          <form style="position: relative">
            <div class="modal-body">
              <div class="modal-content-result content-result" id="body_result_section">
                <div class="panel">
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
                  <div class="panel-body p-0" v-else>
                    <div class="container-fluid">
                      <table class="table table-bordered table-sm" style="width: 100%">
                        <tbody>
                          <tr>
                            <td
                              colspan="6"
                              class="text-center"
                              style="
                                border-top: 1px solid white;
                                border-left: 1px solid white;
                                border-right: 1px solid white;
                              "
                            >
                              <h5 class="font-weight-bold">
                                {{ batchDetails.unit?.hr_unit_name }}
                              </h5>
                            </td>
                          </tr>
                          <tr>
                            <td><b>Batch No.</b></td>
                            <td>{{ batchDetails.batch }}</td>
                            <td><b>Product</b></td>
                            <td colspan="3">
                              {{ batchDetails.product.name }}
                              <!-- {{ batchDetails.goods_received_items_stock_in.rel_goods_received_items.rel_product.name }} -->
                            </td>
                          </tr>
                          <tr>
                            <td><b>Quantity</b></td>
                            <td>
                              {{ batchDetails.qty + " " + batchDetails.uom?.unit_name }}
                            </td>
                            <td><b>Asset Value (BDT)</b></td>
                            <td>{{ batchDetails.value }}</td>
                            <td><b>Depreciation Rate (%)</b></td>
                            <td>{{ batchDetails.depreciation_rate }}</td>
                          </tr>
                          <tr>
                            <td><b>Assign Type</b></td>
                            <td>
                              <span
                                v-if="
                                  batchDetails.subject_type
                                    ? batchDetails.subject_type.replace(/\\/g, '-') ==
                                      'App-Models-Hr-Department'
                                    : ''
                                "
                                >Department</span
                              >
                              <span
                                v-else-if="
                                  batchDetails.subject_type
                                    ? batchDetails.subject_type.replace(/\\/g, '-') ==
                                      'App-Models-Employee'
                                    : ''
                                "
                                >Employee</span
                              >
                              <span
                                v-else-if="
                                  batchDetails.subject_type
                                    ? batchDetails.subject_type.replace(/\\/g, '-') ==
                                      'App-Models-Hr-Line'
                                    : ''
                                "
                                >Line</span
                              >
                              <span
                                v-else-if="
                                  batchDetails.subject_type
                                    ? batchDetails.subject_type.replace(/\\/g, '-') ==
                                      'App-Models-Hr-Floor'
                                    : ''
                                "
                                >Floor</span
                              >
                            </td>
                            <td>
                              <b
                                >Assign To
                                {{
                                  batchDetails.version
                                    ? "(" + batchDetails.version + ")"
                                    : ""
                                }}</b
                              >
                            </td>
                            <td>
                              <span
                                v-if="
                                  batchDetails.subject_type.replace(/\\/g, '-') ==
                                  'App-Models-Hr-Department'
                                "
                                >{{ batchDetails.subject.hr_department_name }}</span
                              >
                              <span
                                v-else-if="
                                  batchDetails.subject_type.replace(/\\/g, '-') ==
                                  'App-Models-Employee'
                                "
                              >
                                {{ batchDetails.subject?.as_name }}<br />({{
                                  batchDetails.subject?.associate_id
                                }})<br />({{
                                  batchDetails.subject?.department?.hr_department_name
                                }})
                              </span>
                              <span
                                v-else-if="
                                  batchDetails.subject_type.replace(/\\/g, '-') ==
                                  'App-Models-Hr-Line'
                                "
                                >{{ batchDetails.subject.hr_line_name }} |
                                {{ batchDetails.subject.floor.hr_floor_name }}</span
                              >
                              <span
                                v-else-if="
                                  batchDetails.subject_type &&
                                  batchDetails.subject_type.replace(/\\/g, '-') ==
                                    'App-Models-Hr-Floor'
                                "
                                >{{ batchDetails.subject?.hr_floor_name }}</span
                              >
                            </td>
                            <td></td>
                            <td></td>
                          </tr>
                          <tr>
                            <td><b>Location</b></td>
                            <td>{{ batchDetails.location?.hr_location_name }}</td>
                            <td><b>Invoice Number</b></td>
                            <td>{{ batchDetails.invoice_number }}</td>
                            <td><b>Serial Number</b></td>
                            <td>{{ batchDetails.serial_number }}</td>
                          </tr>
                          <tr>
                            <td><b>Vendor</b></td>
                            <td>{{ batchDetails.vendor }}</td>
                            <td><b>Description</b></td>
                            <td colspan="3">{{ batchDetails.description }}</td>
                          </tr>
                          <tr>
                            <td><b>Purchase Date</b></td>
                            <td>{{ batchDetails.purchase_date }}</td>
                            <td><b>Assign Date</b></td>
                            <td>
                              {{
                                batchDetails.assign_date
                                  ? batchDetails.assign_date
                                  : batchDetails.depreciation_start_date
                              }}
                            </td>
                            <td></td>
                            <td></td>
                          </tr>
                        </tbody>
                      </table>
                      <div
                        class="col-md-12 table-rsponsive p-0"
                        style="height: 500px; overflow-y: scroll"
                      >
                        <a
                          :href="`/accounting/print-fixed-asset-barcodes/${batchDetails.id}?product_id=${batchDetails.product_id}`"
                          class="btn btn-primary"
                          target="_blank"
                          >Generate Barcode</a
                        >
                        <table
                          class="table table-bordered table-sm"
                          style="width: auto; margin: 0 auto"
                        >
                          <thead>
                            <tr class="text-center sticky-header">
                              <th>SL</th>
                              <th>QR Code</th>
                              <th>Batch Item Code</th>
                              <th>Serial Number</th>
                              <th>Model No</th>
                              <th>Brand</th>
                              <th>Asset Value (BDT)</th>
                              <th>Depreciate Value (BDT)</th>
                              <th>Written Down Value (BDT)</th>
                              <th>Disposal Type</th>
                              <th>Gain Loss</th>
                              <th>Floor</th>
                              <th>Line</th>
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr v-for="(item, i) in batchDetails.items" :key="i">
                              <td class="text-center">{{ i + 1 }}</td>
                              <td class="text-center">
                                <i
                                  :class="
                                    'fa fa-print text-danger fa-2x item-print-' + item.id
                                  "
                                  @click="do_barcode_print(batchDetails, item)"
                                ></i>
                                <i
                                  :class="
                                    'fa fa-check text-success fa-2x item-printed-' +
                                    item.id
                                  "
                                  style="display: none"
                                ></i>
                              </td>
                              <td class="text-center">{{ item.asset_code }}</td>
                              <td class="text-center" style="width: 110px">
                                <input
                                  type="text"
                                  v-model="item.mc_origin_serial"
                                  class="form-control"
                                />
                              </td>
                              <td class="text-center" style="width: 110px">
                                <input
                                  type="text"
                                  v-model="item.model_no"
                                  class="form-control"
                                />
                              </td>
                              <td class="text-center" style="width: 110px">
                                <input
                                  type="text"
                                  v-model="item.brand"
                                  class="form-control"
                                />
                              </td>
                              <td class="text-right">
                                {{ numberFormat(item.asset_value) }}
                              </td>
                              <td class="text-right">
                                {{ numberFormat(item.item_depreciations_total_amount) }}
                              </td>
                              <td class="text-right">
                                {{ numberFormat(item.current_value) }}
                              </td>
                              <td class="text-center">
                                <span
                                  v-if="item.disposal_type == 'pending'"
                                  class="badge badge-warning"
                                  >Pending</span
                                >
                                <span
                                  v-else-if="item.disposal_type == 'disposed'"
                                  class="badge badge-danger"
                                  >Disposed</span
                                >
                                <span
                                  v-else-if="item.disposal_type == 'sold'"
                                  class="badge badge-success"
                                  >Sold</span
                                >
                              </td>
                              <td class="text-center">
                                <span
                                  v-if="item.gain_loss == 'gain'"
                                  class="badge badge-success"
                                  >Gain</span
                                >
                                <span
                                  v-else-if="item.gain_loss == 'loss'"
                                  class="badge badge-danger"
                                  >Loss</span
                                >
                              </td>
                              <td>
                                <v-select
                                  v-if="
                                    typeof floors[batchDetails.unit_id] !== 'undefined'
                                  "
                                  v-model="item.floor_id"
                                  :options="Object.values(floors[batchDetails.unit_id])"
                                  :reduce="(floor) => floor.id"
                                  label="name"
                                  placeholder="Choose..."
                                  :id="'item-floor' + i"
                                >
                                </v-select>
                              </td>
                              <td>
                                <v-select
                                  v-if="typeof lines[item.floor_id] !== 'undefined'"
                                  v-model="item.line_id"
                                  :options="Object.values(lines[item.floor_id])"
                                  :reduce="(line) => line.id"
                                  label="name"
                                  placeholder="Choose..."
                                  :id="'item-line' + i"
                                >
                                </v-select>
                              </td>
                              <td nowrap>
                                <button
                                  v-if="
                                    (item.floor_id != null && item.line_id != null) ||
                                    item.mc_origin_serial != null ||
                                    item.model_no != null ||
                                    item.brand != null
                                  "
                                  type="button"
                                  class="btn btn-outline-danger btn-sm mr-3"
                                  @click="updateLineFloor(item)"
                                >
                                  <i class="fa fa-save"></i> Info Update
                                </button>
                                <template v-if="item.disposal_type == 'pending'">
                                  <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm mr-3"
                                    @click="getDepreciationData(item, i, 'disposed')"
                                  >
                                    Dispose
                                  </button>
                                  <button
                                    type="button"
                                    class="btn btn-outline-success btn-sm"
                                    @click="getDepreciationData(item, i, 'sold')"
                                  >
                                    Sell
                                  </button>
                                </template>
                                <button
                                  type="button"
                                  class="btn btn-outline-primary btn-sm"
                                  @click="getDepreciationList(item)"
                                >
                                  Depreciation's
                                </button>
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
          </form>
        </div>
      </div>
    </div>
    <div
      id="right_modal_item"
      v-if="depcreciateModal"
      role="dialog"
      aria-labelledby="right_modal_item"
      class="modal right fade show"
      aria-modal="true"
      style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
      <div
        class="modal-dialog modal-lg right-modal-width"
        role="document"
        style="width: 100% !important"
      >
        <div class="modal-content">
          <div class="modal-header">
            <div class="col-md-5 d-flex p-0">
              <a
                class="view prev_btn-job"
                @click="depcreciateModal = false"
                data-toggle="tooltip"
                data-dismiss="modal"
                data-placement="top"
                title=""
                data-original-title="Freight Certificate"
              >
                <i class="las la-chevron-left"></i>
              </a>
              <h5 class="modal-title right-modal-title capitalize" id="modal-title-right">
                {{ depreciateData.asset_code }} Asset Batch Item Depreciation's
              </h5>
            </div>
            <div class="col-md-7 d-flex p-0" style="justify-content: end">
              <!-- <button type="button" class="btb btn-sm btn-primary" :disabled="btnDisable" @click="updateBulkConsumption">
                                <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-floppy-o" aria-hidden="true"></i>
                                Save
                            </button> -->
            </div>
          </div>
          <form style="position: relative">
            <div class="modal-body">
              <div class="modal-content-result content-result" id="body_result_section">
                <div class="panel">
                  <div class="row" v-if="depreciateLoader">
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
                  <div class="panel-body p-0" v-else>
                    <div class="container-fluid">
                      <div
                        class="col-md-12 table-rsponsive p-0"
                        style="height: 500px; overflow-y: scroll"
                      >
                        <table
                          class="table table-bordered table-sm"
                          style="width: auto; margin: 0 auto"
                        >
                          <thead>
                            <tr class="text-center sticky-header">
                              <th>SL</th>
                              <th>Depreciate Date</th>
                              <th>From Date</th>
                              <th>To Date</th>
                              <th>Per Date Rate</th>
                              <th>Total Days</th>
                              <th>Depreciate Value (BDT)</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr v-for="(item, i) in depreciateData.items" :key="i">
                              <td class="text-center">{{ i + 1 }}</td>
                              <td class="text-center">{{ item.date }}</td>
                              <td class="text-center">{{ item.from }}</td>
                              <td class="text-center">{{ item.to }}</td>
                              <td class="text-center">
                                {{ numberFormat(item.per_day_rate) }}
                              </td>
                              <td class="text-center">{{ item.days }}</td>
                              <td class="text-right">{{ numberFormat(item.amount) }}</td>
                            </tr>
                            <tr>
                              <td class="text-right" colspan="6"><b>Total</b></td>
                              <td class="text-right">
                                <b>{{
                                  numberFormat(
                                    depreciateData.items.reduce(
                                      (total, { amount }) =>
                                        parseFloat(total) + parseFloat(amount || 0),
                                      0
                                    )
                                  )
                                }}</b>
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
          </form>
        </div>
      </div>
    </div>

    <div
      v-if="disposalModal"
      class="modal fade show"
      id="disposal-modal-preview"
      aria-modal="true"
      data-backdrop="static"
      tabindex="-1"
      role="dialog"
      aria-labelledby="right_modal_navbar"
      style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Dispose/Sell Item</h5>
            <button
              type="button"
              @click="disposalModal = false"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row" v-if="disposalModalLoader"></div>
            <div class="row mb-2">
              <label class="col-lg-6 font-weight-bold">Asset Code</label>
              <div class="col-lg-6 text-right" v-html="disposeFields.asset_code"></div>
            </div>
            <div class="row mb-2">
              <label class="col-lg-6 font-weight-bold">Asset Value</label>
              <div class="col-lg-6 text-right" v-html="disposeFields.asset_value"></div>
            </div>
            <div class="row mb-2" v-if="this.disposal_type == 'sold'">
              <label class="col-lg-6 font-weight-bold">Sell Amount</label>
              <div class="col-lg-6">
                <input
                  type="number"
                  step="0.01"
                  class="form-control text-right"
                  v-model="disposeFields.disposal_amount"
                />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" @click="dispose_item" class="btn btn-primary">
              Submit
            </button>
          </div>
        </div>
      </div>
    </div>
    <img id="qrImage" :src="qrCodeData" style="display: none" />
  </div>
</template>
<script>
import { filter } from "lodash";
import DataTable from "../../DataTable.vue";
import * as XLSX from "xlsx";
import QRCode from "qrcode";
export default {
  name: "CWIPToAsset",
  components: {
    DataTable,
  },
  data() {
    return {
      base_url: window.location.origin,
      loader: false,
      dialog: false,
      btnDisable: false,
      btnLoader: false,
      modalType: "Add",
      modalTitle: "",
      disposalModal: false,
      disposalModalLoader: false,
      qrCodeData: "",
      selectedOrderID: "",
      fields: { sizes: [], bulk_consumption: "" },
      disposeFields: {
        disposal_amount: 0,
        disposal_item_id: "",
        disposed_type: "",
        asset_value: 0,
        asset_code: "",
        ditem: "",
        dindex: "",
      },
      dataUrl: "/accounting/asset-data",
      columns: [
        {
          title: "SL",
          type: "sl",
          key: "sl",
          isVisible: true,
          orderable: true,
          textAlign: "center",
        },
        {
          title: "Batch No.",
          type: "text",
          key: "batch",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "center",
        },
        {
          title: "Unit",
          type: "text",
          key: "unit_id",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "center",
          width: "100px",
          render: (row) => row.unit?.hr_unit_short_name,
        },
        {
          title: "Location",
          type: "text",
          key: "hr_location_id",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "center",
          width: "100px",
          render: (row) => row.location?.hr_location_name,
        },
        {
          title: "Product",
          type: "text",
          key: "product",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "center",
          width: "100px",
          render: "", //row => row.goods_received_items_stock_in.rel_goods_received_items.rel_product.name
        },
        {
          title: "Quantity",
          type: "text",
          key: "qty",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "right",
          width: "100px",
          render: (row) => row.qty + " " + row.uom?.unit_name,
        },
        {
          title: "Depreciation Rate (%)",
          type: "text",
          key: "depreciation_rate",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "center",
          width: "50px",
        },
        {
          title: "Asset Value",
          type: "text",
          key: "value",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "right",
        },
        {
          title: "Current Month Dep. Value",
          type: "text",
          key: "item_depreciations_last_month_amount",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "right",
          render: (row) => this.numberFormat(row.item_depreciations_current_month_amount),
        },
        {
          title: "Total Dep. Value",
          type: "text",
          key: "item_depreciations_total_amount",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "right",
          render: (row) => this.numberFormat(row.item_depreciations_total_amount),
        },
        {
          title: "WDV",
          type: "text",
          key: "current_amount",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "right",
          render: (row) => this.numberFormat(row.current_amount),
        },
        {
          title: "Assign To",
          type: "text",
          key: "subject_id",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "center",
          width: "90px",
        },
        {
          title: "Assign Date",
          type: "text",
          key: "assign_date",
          isVisible: true,
          isFilter: false,
          orderable: true,
          textAlign: "center",
          width: "100px",
        },
      ],
      exports: {
        csv: "",
        excel: true,
        pdf: "",
        print: true,
      },
      viewMenu: false,
      top: "0px",
      left: "0px",
      index: "",
      units: [],
      floors: [],
      lines: [],
      unit_wise_floors: [],
      locations: [],
      products: [],
      cwip_ledgers: [],
      asset_ledgers: [],
      batchDetailsModal: false,
      batchDetails: {},
      disposal_type: "",
      item_index: "",
      item_data: {},
      depreciateLoader: false,
      depcreciateModal: false,
      depreciateData: {},
      filter: {
        unit_id: "",
        location_id: "",
        product_id: "",
        floor_id: "",
        line_id: "",
        batch_no: "",
        assign_date: "",
        assign_date_to: "",
      },
    };
  },
  props: ["attrs"],
  created() {
    this.fetchUnits();
    this.fetchFloorLine();
    this.fetchLedgers();
    this.units = this.attrs.units;
    this.locations = Object.values(this.attrs.locations);
    //console.log(this.units);
    //console.log(this.locations);
    this.products = this.attrs.products;
  },
  computed: {},
  methods: {
    async do_barcode_print(details, dt) {
      console.log(details);
      console.log(dt);

      let str = dt.asset_code;
      let firstTwo = str.substring(0, 2);
      let string = "";
      if (["MV", "LD"].includes(firstTwo)) {
        string = "\nRegDT#"; //registration date
      } else if (["BD", "FT"].includes(firstTwo)) {
        string = "\nComDT#"; //completion date
      } else if (["PM", "EI", "FE"].includes(firstTwo)) {
        string = "\nInstDT#"; //installation date
      } else if (["OE", "FF", "CA", "EE"].includes(firstTwo)) {
        string = "\nPurcDT#"; //purchase date
      }

      let cont = "Type#" + details.product?.name;
      cont += "\nCode#" + dt.asset_code;
      cont += "\nBrand#" + details.brand;
      cont += "\nModel#" + details.model_no;
      cont += string + details.purchase_date;

      this.qrCodeData = await QRCode.toDataURL(cont, {
        width: 150,
        height: 140,
      });

      this.$nextTick(() => {
        this.printQR(dt.asset_code);
      });

      $(".item-print-" + dt.id).hide();
      $(".item-printed-" + dt.id).show();
    },

    printQR(code) {
      const qrImg = document.getElementById("qrImage").src;

      const printWindow = window.open("", "_blank", "width=800,height=800");
      printWindow.document.write(`
        <html>
          <head>
            <title>QR Print</title>
            <style>
              html,body { width: 50.8mm !important; height: 50.8mm !important; margin:0; display:flex; align-items:center;flex-direction: column; justify-content:center; }
              img{width: 80% !important;}
            </style>
          </head>
          <body>
            <img src="${qrImg}" />
            <p style="text-align: center !important; margin-top: 2px !important; font-size: 14px !important; margin-bottom: 0 !important">${code}</p>
            <script>
              window.onload = function() {
                window.print();
                window.onafterprint = function() { window.close(); };
              };
            <\/script>
          </body>
        </html>
      `);

      printWindow.document.close();
    },

    getNUK() {
      this.dataUrl =
        "/accounting/asset-data?asset-data&unit_id=" +
        this.filter.unit_id +
        "&location_id=" +
        this.filter.location_id +
        "&product_id=" +
        this.filter.product_id +
        "&floor_id=" +
        this.filter.floor_id +
        "&batch_no=" +
        this.filter.batch_no +
        "&assign_date=" +
        this.filter.assign_date +
        "&assign_date_to=" +
        this.filter.assign_date_to;
      //console.log(this.dataUrl);
      this.$refs.inside.getListData(this.dataUrl);
    },
    getUnitWiseFloors() {
      this.unit_wise_floors = [];
      console.log(this.attrs.floors);
      let unit_wise_floors = this.attrs.floors.filter(
        (el) => el.hr_floor_unit_id == this.filter.unit_id
      );
      this.unit_wise_floors = unit_wise_floors;
      console.log(this.unit_wise_floors);
      console.log(unit_wise_floors);
    },
    async dispose_item() {
      await axios.post(`/accounting/dispose-item`, this.disposeFields).then((rsp) => {
        //console.log(rsp);
        this.disposalModal = false;
        this.disposalModalLoader = false;
        this.getDepreciationData(
          this.disposeFields.ditem,
          this.disposeFields.dindex,
          this.disposeFields.disposed_type
        );
      });
    },
    async updateLineFloor(item) {
      $(".app-loader").show();
      await axios.post(`/accounting/update-floor-line`, item).then((rsp) => {
        $(".app-loader").hide();
        $.notify(rsp.data.message, rsp.data.type);
      });
    },
    async fetchUnits() {
      /*this.units = [];
      await axios.get(`/accounting/unit-list`).then((response) => {
        this.units = response.data;
      });*/
    },
    async fetchFloorLine() {
      this.floors = [];
      this.lines = [];
      await axios.get(`/accounting/floor-line-list`).then((response) => {
        this.floors = response.data.floor_list;
        this.lines = response.data.line_list;
      });
    },
    async fetchLedgers() {
      this.cwip_ledgers = [];
      this.asset_ledgers = [];
      await axios.get(`/accounting/cwip-asset-ledger-list`).then((response) => {
        this.cwip_ledgers = response.data[139];
        this.asset_ledgers = response.data[137];
      });
    },
    async showBatchItem(row) {
      //console.log(row);
      this.batchDetailsModal = true;
      this.loader = true;
      await axios.get(`/accounting/asset/${row.id}`).then((response) => {
        this.loader = false;
        this.batchDetails = { ...row, items: response.data };
        delete this.batchDetails.actions;
      });
    },
    async getDepreciationList(item) {
      this.depcreciateModal = true;
      this.depreciateLoader = true;
      await axios.get(`/accounting/asset-depreciations/${item.id}`).then((response) => {
        this.depreciateLoader = false;
        this.depreciateData = { ...item, items: response.data };
        // delete this.batchDetails.actions;
      });
    },
    getDepreciationData(item, index, type) {
      this.disposal_type = type;
      this.item_index = index;
      this.item_data = item;
      this.disposalModal = true;
      this.disposalModalLoader = true;

      this.disposeFields.disposal_item_id = item.id;
      this.disposeFields.disposed_type = type;
      this.disposeFields.asset_value = item.asset_value;
      this.disposeFields.asset_code = item.asset_code;
      this.disposeFields.ditem = item;
      this.disposeFields.dindex = index;
    },
    numberFormat(value) {
      return new Intl.NumberFormat("en-IN", { minimumFractionDigits: 2 }).format(value);
    },
  },
};
</script>
<style scoped>
#operationModal .modal-content {
  box-shadow: none !important;
}
a.tooltip-container {
  position: relative;
}
.tooltip-text {
  display: none;
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  z-index: 99999999999999999999;
  font-family: sans-serif;
  padding: 5px 8px;
  background-color: black;
  color: #fff;
  border-radius: 6px;
  text-wrap: nowrap;
}
.tooltip-container:hover .tooltip-text {
  display: block;
}
.card {
  flex: 1 1 auto;
  margin: 10px;
}
#cut-table th,
#cut-table td,
#cut-table th b,
#cut-table td b {
  font-size: 10px;
}
.floating-title {
  position: absolute;
  top: -13px;
  left: 15px;
  background: #723131;
  padding: 0px 5px;
  color: white;
  border-radius: 3px;
}
.sticky-header {
  position: sticky;
  top: 0;
  z-index: 9999;
  background: #fff;
  color: #000;
}
</style>

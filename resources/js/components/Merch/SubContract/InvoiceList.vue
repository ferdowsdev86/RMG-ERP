<template>
  <div class="row">
    <div class="col-md-12">
      <div class="card card-info">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h4 class="card-title font-weight-bold mb-0">Sub Contract Invoice List</h4>
          <div class="card-tools">
            <button class="btn btn-primary btn-sm" @click="addNewInvoice">
              <i class="las la-plus-circle"></i> Add New
            </button>
          </div>
        </div>

        <div class="card-body">
          <div class="row">
            <div class="col-sm-12 col-md-6">
              <div class="btn-group" role="group">
                <button
                  id="per-page-dropdown"
                  type="button"
                  class="btn btn-outline-primary btn-sm dropdown-toggle"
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
              </div>
              <a
                href="javascript:void(0)"
                @click.prevent="refreshTable"
                class="btn btn-primary btn-sm ml-2"
              >
                <i class="la la-refresh"></i> Refresh
              </a>
            </div>
          </div>
          <br />
          <template>
            <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="table-container">
                  <table class="table table-bordered">
                    <thead>
                      <tr class="text-center bg-primary">
                        <th class="py-1">From Unit</th>
                        <th class="py-1">To Unit</th>
                        <th class="py-1">Invoice No</th>
                        <th class="py-1">Invoice Date</th>
                        <th class="py-1">Amount</th>
                        <th class="py-1">Status</th>
                        <th class="py-1"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-if="rspDataLoader">
                        <td colspan="7" class="text-center text-danger">
                          <i class="fa fa-spin fa-spinner"></i> Please wait...
                        </td>
                      </tr>
                      <template v-else>
                        <tr v-for="(dt, i) in options.responseData">
                          <td>{{ dt.from_unit }}</td>
                          <td class="text-center">{{ dt.to_unit }}</td>
                          <td class="text-center">{{ dt.invoice_no }}</td>
                          <td class="text-center">{{ dt.invoice_date }}</td>
                          <td class="text-right">{{ dt.amount }}</td>
                          <td class="text-center">{{ dt.br_status }}</td>
                          <td class="text-center">
                            <a v-if="dt.br_status == 0" @click="confirmBillReceive(dt, i)" class="btn btn-sm btn-success hidden-print">
                              <i class="ace-icon fa fa-send bigger-120"></i>
                            </a>
                            <a @click="invoice_show_modal(dt)" class="btn btn-sm btn-primary hidden-print">
                              <i class="ace-icon fa fa-eye bigger-120"></i>
                            </a>
                            <a @click="billReceiveHistory(dt.id)" class="btn btn-sm btn-warning hidden-print"
                              title="History"><i class="ace-icon fa fa-history bigger-120"></i></a>
                          </td>
                        </tr>
                      </template>
                    </tbody>
                  </table>
                  <!-- <table class="table table-bordered table-sm" id="app-table">
                    <thead>
                      <tr>
                        <th
                          class="text-center table-title"
                          v-for="(column, index) in options.columns"
                          :key="index"
                        >
                          <template v-if="column.orderable && index == 1">
                            <v-select
                              :options="attributes.units"
                              label="shortcode"
                              :placeholder="column.title"
                              class="table-select text-custom"
                              :reduce="(unit) => unit.id"
                              v-model="options.filter.unit_id"
                            ></v-select>
                          </template>
                          <template v-else-if="column.orderable && index == 2">
                            <input
                              type="text"
                              name="filter"
                              id="filter_category"
                              v-model="options.filter.invoice_no"
                              class="form-control"
                              autocomplete="off"
                              :placeholder="column.title"
                              style="background: white"
                            />
                          </template>
                          <template v-else-if="column.orderable && index == 3">
                            <v-select
                              :options="Object.values(attributes.suppliers)"
                              label="sup_name"
                              :placeholder="column.title"
                              class="table-select text-custom"
                              :reduce="(sup) => sup.id"
                              v-model="options.filter.supplier_id"
                            ></v-select>
                          </template>
                          <template v-else-if="column.orderable && index == 4">
                            <div class="btn-group column-hide-show" role="group">
                              <a
                                id="per-page-dropdown"
                                type="button"
                                class="dropdown-toggle bg-white text-custom"
                                data-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false"
                              >
                                {{ column.title }} <i class="fa fa-calendar"></i>
                              </a>
                              <div
                                class="dropdown-menu hide-show-column"
                                aria-labelledby="btnGroupDrop1"
                                style="padding: 25px; width: 250px"
                              >
                                <div class="dropdown-item">
                                  <div class="row">
                                    <div class="col-md-3">
                                      <label
                                        for="from"
                                        class="text-dark"
                                        style="font-weight: bold"
                                        >From:</label
                                      >
                                    </div>
                                    <div class="col-md-9 text-right">
                                      <input
                                        type="date"
                                        id="from"
                                        name="from"
                                        v-model="options.filter.from_date"
                                      />
                                    </div>
                                  </div>
                                  <div class="row my-2">
                                    <div class="col-md-3">
                                      <label
                                        for="to"
                                        class="text-dark"
                                        style="font-weight: bold"
                                        >To:</label
                                      >
                                    </div>
                                    <div class="col-md-9 text-right">
                                      <input
                                        type="date"
                                        id="to"
                                        name="to"
                                        v-model="options.filter.to_date"
                                      />
                                    </div>
                                  </div>
                                  <button
                                    class="btn btn-sm btn-success float-left"
                                    type="button"
                                    @click="refreshTable()"
                                  >
                                    Clear
                                  </button>
                                  <button
                                    class="btn btn-sm btn-primary float-right"
                                    type="button"
                                    @click="getListData()"
                                  >
                                    Submit
                                  </button>
                                </div>
                              </div>
                            </div>
                          </template>
                          <template v-else>
                            {{ column.title }}
                          </template>
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <loader v-if="options.loader" :columns="options.columns" />
                      <tr
                        v-else
                        v-for="(row, row_index) in options.responseData"
                        :key="row_index"
                      >
                        <td
                          :style="`text-align:${column.textAlign}`"
                          v-for="(column, column_index) in options.columns"
                          :key="column_index"
                        >
                          <template v-if="column.type === 'sl'">
                            {{ parseInt(row_index) + parseInt(1) }}
                          </template>
                          <template v-else-if="column.type === 'text'">
                            <template v-if="column.key === 'unit'">
                              {{
                                row.unit_id
                                  ? attributes.units.find(
                                      (unit) =>
                                        parseInt(unit.id) === parseInt(row.unit_id)
                                    ).shortcode
                                  : null
                              }}
                            </template>
                            <template v-else-if="column.key === 'supplier'">
                              {{
                                row.supplier_id
                                  ? Object.values(attributes.suppliers).find(
                                      (sup) =>
                                        parseInt(sup.id) === parseInt(row.supplier_id)
                                    ).sup_name
                                  : "N/A"
                              }}
                            </template>
                            <template v-else-if="column.key === 'amount'">
                              {{
                                new Intl.NumberFormat("en-IN", {
                                  minimumFractionDigits: 2,
                                }).format(row.amount)
                              }}
                            </template>
                            <template v-else-if="column.key === 'invoice_status'">
                              <label
                                class="badge badge-success"
                                v-if="row[column.key] == 'paid'"
                                >Paid</label
                              >
                              <label class="badge badge-danger" v-else>Unpaid</label>
                            </template>
                            <template v-else>
                              {{ row[column.key] }}
                            </template>
                          </template>
                          <template v-else-if="column.type === 'link'">
                            <a :href="column.url">{{ row[column.key] }}</a>
                          </template>
                          <template v-else-if="column.type === 'object'">
                            {{ column.modifier(row[column.key], row) }}
                          </template>
                          <template v-else-if="column.type === 'action'">
                            <a
                              @click="invoice_show_modal(row)"
                              class="btn btn-sm btn-primary hidden-print"
                            >
                              <i class="ace-icon fa fa-eye bigger-120"></i>
                            </a>
                            <a
                              @click="billReceiveHistory(row.id)"
                              class="btn btn-sm btn-warning hidden-print"
                              title="History"
                              ><i class="ace-icon fa fa-history bigger-120"></i
                            ></a>
                          </template>
                          <template v-else-if="column.type === 'custom-html'">
                            <span
                              :class="column.className"
                              v-html="column.modifier(row[column.key], row)"
                            ></span>
                          </template>
                        </td>
                      </tr>
                    </tbody>
                  </table> -->
                </div>
              </div>
            </div>
          </template>
        </div>
      </div>
    </div>

    <!-- start :: general modals -->
    <div
      id="modal-alert-view"
      v-if="dataModal"
      role="dialog"
      aria-labelledby="sizeLabel"
      class="modal fade show"
      style="
        display: block;
        padding-left: 0px;
        background: rgba(0, 0, 0, 0.5);
        overflow: scroll;
        z-index: 9999;
      "
      aria-modal="true"
    >
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header bg-aliceblue">
            <h4 class="modal-title font-weight-bold">Sub Contract Invoice Details</h4>
            <button
              @click="dataModal = false"
              type="button"
              class="close"
              data-dismiss="modal"
              aria-label="Close"
            >
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="container-fluid">
              <template v-if="modalLoader">
                <div class="row">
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
              </template>
              <template v-else>
                <div class="row">
                  <table class="table table-bordered">
                    <tr>
                      <th class="bg-aliceblue">Unit</th>
                      <td>{{ modalData[0]?.unit }}</td>
                      <th class="bg-aliceblue">Invoice No</th>
                      <td>{{ modalData[0]?.invoice_no }}</td>
                      <th class="bg-aliceblue">Buyer</th>
                      <td>{{ modalData[0]?.buyer }}</td>
                    </tr>
                  </table>

                  <table class="table table-bordered">
                    <thead>
                      <tr class="text-center bg-aliceblue">
                        <th>Sl</th>
                        <th>Order Code</th>
                        <th>Style</th>
                        <th>CM</th>
                        <th>Qty</th>
                        <th>Value</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(dt, k) in modalData" :key="k">
                        <td class="text-center">{{ k + 1 }}</td>
                        <td class="text-center">{{ dt.os_order_code }}</td>
                        <td class="text-center">{{ dt.os_style }}</td>
                        <td class="text-center">{{ dt.cm }}</td>
                        <td class="text-center">{{ dt.finish_qty }}</td>
                        <td class="text-right">{{ dt.cm * dt.finish_qty }}</td>
                      </tr>
                      <tr class="font-weight-bold">
                        <th colspan="4">Total</th>
                        <th class="text-center">{{ total_invd_qty }}</th>
                        <th class="text-right">{{ total_invd_value }}</th>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </template>
            </div>
          </div>
          <div class="modal-footer" v-if="bill_paid && parseFloat(bill_paid) != 16">
            <div class="row">
              <div class="col-lg-12">
                <div class="bg-danger mb-0 p-2 text-center">
                  Please wait till the payment
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer" v-if="!qty_received && parseFloat(bill_paid) == 16">
            <button
              type="button"
              data-dismiss="modal"
              class="btn btn-danger btn-sm text-white mr-2"
              @click="dataModal = false"
            >
              <i class="las la-times"></i> Close
            </button>
            <button
              type="button"
              class="btn btn-sm btn-primary"
              :disabled="billBtnDisable"
              @click="saveData()"
            >
              <i v-if="billBtnLoader" class="fa fa-spinner fa-spin"></i>
              <i v-else class="fa fa-save"></i>Submit
            </button>
          </div>
        </div>
      </div>
    </div>

    <div
      id="right_modal_item"
      v-if="billReceiveHistoryDialog"
      role="dialog"
      aria-labelledby="right_modal_item"
      class="modal right fade show"
      aria-modal="true"
      style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
      <div
        class="modal-dialog modal-lg right-modal-width"
        role="document"
        style="width: 40% !important"
      >
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title right-modal-title capitalize">
              <i class="fa fa-history"></i> Sub Contract Bill Tracking History
            </h5>
            <a
              class="text-danger"
              @click="billReceiveHistoryDialog = false"
              data-toggle="tooltip"
              data-dismiss="modal"
              data-placement="top"
              title=""
              data-original-title="Back"
            >
              <i class="fa fa-times-circle fa-3x"></i>
            </a>
          </div>
          <div class="modal-body" style="padding-top: 0">
            <div class="container">
              <div
                class="panel iq-card-block iq-card-stretch iq-card-height"
                style="height: calc(100% - 10px)"
              >
                <div class="panel-body">
                  <template v-if="billReceiveHistoryLoader">
                    <div class="col-md-12 text-center py-5">
                      <i class="fa fa-spinner fa-spin text-primary fa-3x"></i>
                    </div>
                  </template>
                  <template v-else>
                    <ul class="speciality-list m-0 p-0">
                      <template v-if="billReceiveHistoryData.length > 0">
                        <li
                          v-for="(data, i) in billReceiveHistoryData"
                          :key="i"
                          class="d-flex mb-4 align-items-center"
                        >
                          <div class="user-img img-fluid">
                            <a href="#" :class="data.bg" style="padding-top: 4px">
                              <i :class="data.icon" style="font-size: 20px"></i>
                            </a>
                          </div>
                          <div class="media-support-info ml-3">
                            <h6 style="text-transform: uppercase; font-size: 10px">
                              {{ data.stage }}
                              <small
                                class="float-right mt-1 text-dark"
                                style="font-size: 9px"
                                >{{ data.send_date }}</small
                              >
                            </h6>
                            <small><b>Notified To:</b> {{ data.notified_user }}</small>
                            <template v-if="data.status !== 'Pending'">
                              <h6
                                style="
                                  text-transform: capitalize !important;
                                  font-size: 10px;
                                "
                              >
                                <b class="text-dark">{{ data.status }} By </b>-
                                {{ data.approver }}
                                <small
                                  class="float-right mt-1 text-dark"
                                  style="font-size: 9px"
                                  >{{ data.approve_date }}</small
                                >
                              </h6>
                              <span class="mb-0">
                                <blockquote style="font-size: 10px">
                                  <b>Remarks:</b> {{ data.comment }}
                                </blockquote>
                              </span>
                            </template>
                          </div>
                        </li>
                      </template>
                      <template v-else>
                        <li class="mb-4 text-center text-danger">No Data Available</li>
                      </template>
                    </ul>
                  </template>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end :: general modals -->

    <div
      id="right_modal_item"
      v-if="dialog"
      role="dialog"
      aria-labelledby="right_modal_item"
      class="modal right fade show"
      aria-modal="true"
      style="display: block; background: rgba(0, 0, 0, 0.5)"
    >
      <div
        class="modal-dialog modal-lg right-modal-width"
        role="document"
        style="width: 95% !important"
      >
        <div class="modal-content">
          <div class="modal-header bg-primary text-white text-left">
            <div class="col-md-5 d-flex">
              <a
                class="view prev_btn-job text-white"
                @click="dialog = false"
                title="Hide Modal"
              >
                <i
                  class="las la-chevron-right text-white"
                  style="border: 1px solid #ffffff"
                ></i>
              </a>
              <h5
                class="modal-title right-modal-title text-center capitalize text-white"
                id="modal-title-right"
              >
                Create Invoice
              </h5>
            </div>
          </div>
          <div class="modal-body" style="padding: 0px 15px">
            <div class="container-fluid pt-3" style="padding-bottom: 100px">
              <div class="row my-4">
                <div class="col-lg-2">
                  <div class="form-group has-float-label has-required">
                    <v-select
                      v-model="fields.unit_id"
                      :options="Object.values(attributes.units)"
                      label="shortcode"
                      :reduce="(unit) => unit.id"
                      id="unit_id"
                      placeholder="Select Please"
                      @input="getAdvanceInvoices"
                    >
                    </v-select>
                    <label for="unit_id">From Unit</label>
                    <small v-if="errors.unit_id" class="text-danger">{{
                      errors.unit_id[0]
                    }}</small>
                  </div>
                </div>
                <div class="col-lg-2">
                  <div class="form-group has-float-label has-required">
                    <v-select
                      v-model="fields.hr_unit_id"
                      :options="Object.values(attributes.hr_units)"
                      label="name"
                      :reduce="(u) => u.id"
                      id="hr_unit_id"
                      placeholder="Select Please"
                    >
                    </v-select>
                    <label for="hr_unit_id">To Unit</label>
                    <small v-if="errors.hr_unit_id" class="text-danger">{{
                      errors.hr_unit_id[0]
                    }}</small>
                  </div>
                </div>
                <div class="col-lg-2">
                  <div class="form-group has-float-label has-required">
                    <input
                      type="text"
                      v-model="fields.invoice_no"
                      :disabled="fields.id ? true : false"
                      class="form-control"
                      id="invoice_no"
                    />
                    <label for="invoice_no">Invoice No</label>
                    <small v-if="errors.invoice_no" class="text-danger">{{
                      errors.invoice_no[0]
                    }}</small>
                  </div>
                  <i class="fa fa-refresh generatebtn" @click="generateContractNo"></i>
                </div>
                <div class="col-lg-2">
                  <div class="form-group has-float-label">
                    <v-select
                      v-model="fields.bill_receive_id_adv"
                      :options="advanceInvoices"
                      label="invoice_no"
                      :reduce="(inv) => inv.id"
                      id="bill_receive_id_adv"
                      placeholder="Select Please"
                    >
                    </v-select>
                    <label for="bill_receive_id_adv">Ref Invoice No</label>
                  </div>
                </div>
                <div class="col-lg-2">
                  <div class="form-group has-float-label">
                    <v-select
                      v-model="fields.buyer_id"
                      :options="Object.values(attributes.buyers)"
                      label="b_shortname"
                      :reduce="(sup) => sup.b_id"
                      id="buyer_id"
                      placeholder="Select Please"
                    >
                    </v-select>
                    <label for="buyer_id">Buyer</label>
                    <small v-if="errors.buyer_id" class="text-danger">{{
                      errors.buyer_id[0]
                    }}</small>
                  </div>
                </div>

                <div class="col-lg-2">
                  <div class="form-group has-float-label has-required">
                    <input
                      type="date"
                      v-model="fields.invoice_date"
                      class="form-control"
                      id="invoice_date"
                    />
                    <label for="invoice_date">Invoice Date</label>
                    <small v-if="errors.invoice_date" class="text-danger">{{
                      errors.invoice_date[0]
                    }}</small>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <table class="table table-sm table-bordered">
                    <thead>
                      <tr class="bg-primary sticky-head text-center">
                        <th>SL</th>
                        <th>Challan Date</th>
                        <th>Challan No</th>
                        <th>Style</th>
                        <th>Color</th>
                        <th>Order</th>
                        <th>CM</th>
                        <th>Challan Qty</th>
                        <th>RCV Qty</th>
                        <th>Value</th>
                        <th>
                          <a class="text-white" @click="removeAllOrder()">
                            <i class="fa fa-times-circle fa-2x"></i>
                          </a>
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="fields.order_list.length > 0">
                        <tr
                          v-for="(data, i) in fields.order_list"
                          :key="i"
                          class="text-center"
                        >
                          <td>{{ i + 1 }}</td>
                          <td>{{ data.challan_date }}</td>
                          <td>{{ data.challan_no }}</td>
                          <td>{{ data.stl_no }}</td>
                          <td>{{ data.clr_name }}</td>
                          <td>{{ data.order_code }}</td>
                          <td>{{ data.order_cm }}</td>
                          <td>{{ data.shift_qty }}</td>
                          <td>
                            <input
                              type="number"
                              class="form-control text-center"
                              v-model="data.rcv_qty"
                            />
                          </td>
                          <td class="text-right">
                            {{
                              parseFloat((data.rcv_qty ?? 0) * data.order_cm).toFixed(2)
                            }}
                          </td>
                          <td>
                            <a class="text-danger" @click="removeOrder(data, i)">
                              <i class="fa fa-times-circle fa-2x"></i>
                            </a>
                          </td>
                        </tr>
                      </template>
                      <tr>
                        <td class="text-center">
                          <button
                            type="button"
                            class="btn btn-warning btn-sm"
                            @click="orderModal = true"
                          >
                            <i class="fa fa-th-list"></i>
                          </button>
                        </td>
                        <td colspan="6" class="text-right"><b>Total</b></td>
                        <td class="text-center font-weight-bold">{{ total_inv_qty }}</td>
                        <td></td>
                        <td class="text-right font-weight-bold">{{ total_inv_value }}</td>
                        <td></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              data-dismiss="modal"
              class="btn btn-danger btn-sm text-white mr-2"
              @click="dialog = false"
            >
              <i class="las la-times"></i> Close
            </button>
            <button
              type="button"
              class="btn btn-sm btn-primary"
              @click="fields.id ? update() : save()"
              :disabled="btnDisable"
            >
              <i v-if="btnDisable" class="fa fa-spinner fa-spin"></i>
              <i v-else class="fa fa-save"></i> {{ fields.id ? "Update" : "Save" }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <div
      id="splTrack-modal"
      v-if="orderModal"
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
      <div role="document" class="modal-dialog modal-xl">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title text-primary">Order List</h4>
          </div>
          <form id="sampleModal">
            <div class="modal-body" style="padding: 0px 15px">
              <div class="row my-4">
                <div class="col-lg-2">
                  <div class="form-group has-float-label has-required">
                    <v-select
                      v-model="fields.unit_id"
                      :options="Object.values(attributes.units)"
                      label="shortcode"
                      :reduce="(unit) => unit.id"
                      id="unit_id"
                      placeholder="Select Please"
                      @input="getAdvanceInvoices"
                    >
                    </v-select>
                    <label for="unit_id">From Unit</label>
                    <small v-if="errors.unit_id" class="text-danger">{{
                      errors.unit_id[0]
                    }}</small>
                  </div>
                </div>
                <div class="col-lg-2">
                  <div class="form-group has-float-label has-required">
                    <v-select
                      v-model="fields.hr_unit_id"
                      :options="Object.values(attributes.hr_units)"
                      label="name"
                      :reduce="(u) => u.id"
                      id="hr_unit_id"
                      placeholder="Select Please"
                    >
                    </v-select>
                    <label for="hr_unit_id">To Unit</label>
                    <small v-if="errors.hr_unit_id" class="text-danger">{{
                      errors.hr_unit_id[0]
                    }}</small>
                  </div>
                </div>
                <div class="col-lg-2 pl-0">
                  <div class="form-group has-float-label has-required">
                    <!-- has-required -->
                    <v-select
                      v-model="fields.buyer_id"
                      :options="Object.values(attributes.buyers)"
                      label="b_shortname"
                      :reduce="(sup) => sup.b_id"
                      id="buyer_id"
                      placeholder="Select Please"
                    >
                    </v-select>
                    <label for="buyer_id">Buyer</label>
                    <small v-if="errors.buyer_id" class="text-danger">{{
                      errors.buyer_id[0]
                    }}</small>
                  </div>
                </div>

                <div class="col-lg-2 pl-0">
                  <div class="form-group has-float-label">
                    <input
                      type="text"
                      v-model="fields.style_no"
                      class="form-control"
                      id="stl_no"
                    />
                    <label for="style_no">Style No.</label>
                  </div>
                </div>
                <div class="col-lg-2 pl-0">
                  <div class="form-group has-float-label">
                    <input
                      type="text"
                      v-model="fields.order_code"
                      class="form-control"
                      id="order_code"
                    />
                    <label for="order_no">Order No</label>
                  </div>
                </div>
                <div class="col-lg-2 pl-0">
                  <div class="form-group has-float-label">
                    <input
                      type="text"
                      v-model="fields.challan_no"
                      class="form-control"
                      id="challan_no"
                    />
                    <label for="challan_no">Challan No</label>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-3 pl-0">
                  <div class="form-group has-required has-float-label">
                    <label>Challan Date</label>
                    <div class="custom-input-div">
                      <input
                        class="form-control float-right"
                        id="from_date"
                        type="date"
                        placeholder="From Challan Date"
                        v-model="fields.from_date"
                        style="
                          height: 28px !important;
                          margin-right: 5px;
                          margin-top: 5px;
                        "
                      />
                      <input
                        class="form-control float-right"
                        id="to_date"
                        type="date"
                        placeholder="To Challan Date"
                        v-model="fields.to_date"
                        style="height: 28px !important; margin-top: 5px"
                      />
                    </div>
                  </div>
                </div>

                <div class="col-lg-1 px-0">
                  <div class="form-group has-required has-float-label">
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-success mr-3"
                      @click="searchOrder"
                    >
                      <i class="fa fa-search"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger"
                      title="Reset All"
                      @click="resetOrder"
                    >
                      <i class="fa fa-refresh"></i>
                    </button>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12" style="max-height: 500px; overflow-y: scroll">
                  <table class="table table-sm table-bordered">
                    <thead>
                      <tr class="bg-primary sticky-head">
                        <th class="text-center">
                          <input type="checkbox" v-model="checkAll" @change="toggleAll" />
                          <label :for="'itemAll'"></label>
                        </th>
                        <th class="text-center">Order</th>
                        <th class="text-center">Challan No</th>
                        <th class="text-center">Challan Date</th>
                        <th class="text-center">Style</th>
                        <th class="text-center">Color</th>
                        <th class="text-center">CM</th>
                        <th class="text-center">Challan Qty</th>
                        <th class="text-center">Value</th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="orderLoader">
                        <tr>
                          <td colspan="7" class="text-center">
                            <i class="fa fa-spin fa-spinner fa-3x text-primary"></i>
                          </td>
                        </tr>
                      </template>

                      <template v-else>
                        <template v-if="orderData.length > 0">
                          <tr v-for="(dt, i) in orderData" :key="i">
                            <td class="text-center">
                              <input
                                type="checkbox"
                                :value="dt"
                                v-model="dt.selected"
                                :id="'item-' + dt.id"
                              />
                            </td>
                            <td class="text-center">{{ dt.order_code }}</td>
                            <td class="text-center">{{ dt.challan_no }}</td>
                            <td class="text-center">{{ dt.challan_date }}</td>
                            <td class="text-center">{{ dt.stl_no }}</td>
                            <td class="text-center">{{ dt.clr_name }}</td>
                            <td class="text-center">{{ dt.order_cm }}</td>
                            <td class="text-center">{{ dt.shift_qty }}</td>
                            <td class="text-right">
                              {{ parseFloat(dt.shift_qty * dt.order_cm).toFixed(2) }}
                            </td>
                          </tr>
                          <tr>
                            <td class="text-center font-weight-bold" colspan="7">
                              Total
                            </td>
                            <td class="text-center font-weight-bold">{{ total_qty }}</td>
                            <td class="text-right font-weight-bold">{{ total_value }}</td>
                          </tr>
                        </template>
                      </template>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div
              style="border-top: 1px solid #d7dbda; padding: 10px 30px; text-align: right"
            >
              <button
                type="button"
                data-dismiss="modal"
                class="btn btn-danger btn-sm text-white mr-2"
                @click="orderModal = false"
              >
                Close
              </button>
              <button
                type="button"
                id="splTrackDone"
                class="btn btn-primary btn-sm text-white"
                @click="addOrder()"
              >
                Confirm
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Start ::Approval Confirmation Modal -->
     <div
      id="splTrack-modal"
      v-if="confirmDialog"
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
      <div role="document" class="modal-dialog modal-md">
        <div class="modal-content">
          <form id="sampleModal">
            <div class="modal-body">
              <div class="container">
                <div class="row">
                  <div class="col-12 text-center">
                    <h4>Do you want to send for approval?</h4>
                  </div>
                  <div class="col-md-12 text-center pt-3">
                    <button type="button" class="btn btn-danger btn-sm mr-5 text-white" @click="confirmDialog = false">
                    <i class="fa fa-times" aria-hidden="true"></i> Close</button>
                    <button type="button" class="btn btn-success btn-sm text-white" :disabled="invBtnDisable"
                    @click="statusChange()"><i v-if="invBtnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Confirm</button>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- End ::Approval Confirmation Modal -->
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "SubContract",
  components: {},
  data() {
    return {
      loader: false,
      rspDataLoader: false,
      billBtnLoader: false,
      billBtnDisable: false,
      btnLoader: false,
      btnDisable: false,
      invBtnDisable: false,
      invBtnLoader: false,
      dialog: false,
      dataModal: false,
      confirmDialog: false,
      auditModal: false,
      billModal: false,
      viewModal: false,
      orderModal: false,
      modalLoader: false,
      orderLoader: false,
      orderData: [],
      modalData: [],
      advanceInvoices: [],
      order_id: "",
      modalType: "Add",
      modalTitle: "",
      inv_info: {
        unit: "",
        no: "",
        supplier: "",
      },
      fields: {
        hr_unit_id: "",
        unit_id: "",
        style_no: "",
        invoice_no: "",
        challan_no: "",
        invoice_date: "",
        bill_receive_id_adv: "",
        buyer_id: "",
        order_code: "",
        from_date: "",
        to_date: "",
        total_value: 0,
        order_list: [],
      },
      qty_received: false,
      bill_paid: false,
      total_rcvd_value: 0,
      billData: {},
      viewData: {},
      receiveData: [],
      errors: {},
      selectedData: [],
      selectAll: false,
      billReceiveHistoryDialog: false,
      billReceiveHistoryLoader: false,
      billReceiveHistoryData: [],
      fieldsConfirm: {
        id: "",
        receive_status: "",
        status: "",
        expense_head: "",
        cost_center: "",
        merchandiser_id: "",
      },
      type: [
        { key: "Official", value: 1 },
        { key: "Unofficial", value: 2 },
      ],
      status: [
        { key: "Open", value: 0 },
        { key: "Close", value: 1 },
      ],
      editIndex: "",
      total_principle_amount: "",
      delayTimeout: null,
      top: "0px",
      left: "0px",
      defaultOrder: "",
      checkPerPage: "",
      oldRowIndex: "",
      showPerPage: [10, 15, 25, 50, 100, "All"],
      dataUrl: window.location.origin + "/merch/sub-contract/get-invoices",
      options: {
        loader: false,
        title: "Custom Datatable",
        responseData: [],
        columns: [
          {
            title: "SL",
            type: "sl",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: "Unit",
            type: "text",
            key: "shortcode",
            isVisible: true,
            orderable: true,
            textAlign: "center",
          },
          {
            title: "Invoice No",
            type: "text",
            key: "invoice_no",
            isVisible: true,
            orderable: true,
            textAlign: "center",
          },
          {
            title: "Buyer",
            type: "text",
            key: "buyer",
            isVisible: true,
            orderable: true,
            textAlign: "center",
          },
          {
            title: "Invoice Date",
            type: "text",
            key: "invoice_date",
            isVisible: true,
            orderable: true,
            textAlign: "center",
          },
          {
            title: "Amount",
            type: "text",
            key: "value",
            isVisible: true,
            orderable: false,
            textAlign: "right",
          },
          {
            title: "Status",
            type: "text",
            key: "br_status",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: "Action",
            type: "action",
            key: "actions",
            isVisible: true,
            orderable: false,
            componentName: "action-button",
            textAlign: "center",
          },
        ],
        meta: {},
        links: {},
        request: {
          per_page: 50,
          search: "",
          orderBy: "",
          orderDir: "",
        },
        exports: {
          csv: "",
          excel: "",
          pdf: "",
          print: "",
        },
        filter: {
          invoice_no: "",
          unit_id: "",
          supplier_id: "",
          from_date: "",
          to_date: "",
        },
      },
      checkAll: false,
      search: {
        invoice_no: "",
        unit_id: "",
        supplier_id: "",
        from_date: "",
        to_date: "",
      },
    };
  },
  props: ["attributes"],
  created() {
    const today = new Date();
    // First day of current month
    const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
    // Format both as YYYY-MM-DD
    const formatDate = (date) => date.toISOString().split("T")[0];
    this.fields.from_date = formatDate(firstDay);
    this.fields.to_date = formatDate(today);
    this.fields.invoice_date = formatDate(today);
    this.generateContractNo();
  },
  mounted() {
    this.getListData();
  },
  watch: {
    "options.request.per_page": function () {
      this.getListData();
    },
    "options.request.search": function () {
      clearTimeout(this.delayTimeout);
      this.delayTimeout = setTimeout(() => {
        this.getListData();
      }, 700);
    },
    "options.filter.invoice_no": function () {
      this.getListData();
    },
    "options.filter.unit_id": function () {
      this.getListData();
    },
    "options.filter.type": function () {
      this.getListData();
    },
    "options.filter.supplier_id": function () {
      this.getListData();
    },
    orderData: {
      handler() {
        //Check if all items are selected
        this.checkAll = this.orderData.every((item) => item.selected);
      },
      deep: true, //Watch deeply for changes in nested properties
    },
  },

  computed: {
    total_invd_qty() {
      return this.modalData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.finish_qty) || 0);
        }, 0)
        .toFixed(2);
    },
    total_invd_value() {
      return this.modalData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.finish_qty) * parseFloat(row.cm) || 0);
        }, 0)
        .toFixed(2);
    },

    total_inv_qty() {
      return this.fields.order_list
        .reduce((sum, row) => {
          return sum + (parseFloat(row.shift_qty) || 0);
        }, 0)
        .toFixed(2);
    },
    total_inv_value() {
      return this.fields.order_list
        .reduce((sum, row) => {
          return sum + (parseFloat(row.rcv_qty * row.order_cm) || 0);
        }, 0)
        .toFixed(2);
    },
    total_qty() {
      return this.orderData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.shift_qty) || 0);
        }, 0)
        .toFixed(2);
    },
    total_value() {
      return this.orderData
        .reduce((sum, row) => {
          return sum + (parseFloat(row.shift_qty * row.order_cm) || 0);
        }, 0)
        .toFixed(2);
    },
  },

  methods: {
    getAdvanceInvoices(){
      this.advanceInvoices = [];
      console.log(this.fields.unit_id);
      axios.get(`/merch/sub-contract-advance-invoices/`+this.fields.unit_id)
      .then((rsp) => {
        console.log(rsp);
        this.advanceInvoices = rsp.data;
      })
      .catch((error) => {
        console.log(error);
      });
    },
    statusChange() {
      if(this.invBtnDisable){
        return;
      }
      let flag = false;
      if(!flag){
        this.invBtnDisable = true;
        this.invBtnLoader =true;
        axios.patch("/bill-receive/statusChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
          this.invBtnDisable = false;
          this.invBtnLoader  = false;
          if(response.data.status === 'success'){
            this.options.responseData[this.fieldsConfirm.index].status = response.data.value.status;
            this.confirmDialog = false;
            this.getListData();
          }
          $.notify(response.data.message, response.data.status);
        });
      }else{
        $.notify('Please select merchandiser for approval', 'error');
      }
    },
    confirmBillReceive(data, k) {
      this.invBtnDisable = false;
      this.invBtnLoader  = false;
      this.fieldsConfirm.id = data.id;
      this.fieldsConfirm.status = data.status;
      this.fieldsConfirm.merchandiser_id = '';
      this.fieldsConfirm.bill_receive_type = data.bill_receive_type;
      this.fieldsConfirm.index = k;
      this.confirmDialog = true;
    },
    removeAllOrder() {
      if (confirm(`Are sure to remove all orders?`)) {
        this.fields.order_list = [];
      }
    },
    removeOrder(data, index) {
      if (confirm(`Are sure to remove order ${data.order_code}?`)) {
        this.fields.order_list.splice(index, 1);
      }
    },
    addOrder() {
      // this.fields.order_list = this.orderData.filter((item) => item.selected);
      this.fields.order_list = this.orderData
      .filter(item => item.selected)
      .map(item => ({
        ...item,
        rcv_qty: item.shift_qty
      }));
      this.orderModal = false;
    },
    searchOrder() {
      if (this.fields.unit_id == "") {
        return alert("From Unit is required");
      } else if (this.fields.hr_unit_id == "") {
        return alert("To Unit is required");
      } else if (this.fields.buyer_id == "") {
        return alert("Buyer is required");
      } else if (this.fields.from_date == "") {
        return alert("Challan Date from is required");
      } else if (this.fields.to_date == "") {
        return alert("Challan Date to is required");
      }

      if (
        this.fields.style_no ||
        this.fields.order_code ||
        this.fields.unit_id ||
        this.fields.hr_unit_id ||
        this.fields.buyer_id ||
        this.fields.from_date ||
        this.fields.to_date
      ) {
        this.orderData = [];
        this.orderLoader = true;
        axios
          .post(`/merch/sub-contract-order-list`, this.fields)
          .then((rsp) => {
            console.log(rsp);
            this.orderData = rsp.data.map((item) => ({
              ...item,
              selected: false,
            }));
            this.orderLoader = false;
          })
          .catch((error) => {
            console.log(error);
            this.errors = true;
          });
      }
    },
    toggleAll() {
      this.orderData.forEach((item) => {
        item.selected = this.checkAll;
      });
    },
    resetOrder() {
      this.orderData = [];
      this.search = {
        stl_no: "",
        order_code: "",
        from_date: "",
        to_date: "",
      };
    },
    generateContractNo() {
      const length = 10;
      const currentDate = new Date();
      const year = currentDate.getFullYear().toString().slice(-2);
      const month = (currentDate.getMonth() + 1).toString().padStart(2, "0");
      const date = currentDate.getDate().toString().padStart(2, "0");

      const characters = "0123456789";
      let result = year + month + date;

      for (let i = result.length; i < length; i++) {
        const randomIndex = Math.floor(Math.random() * characters.length);
        result += characters.charAt(randomIndex);
      }
      this.fields.invoice_no = "SCI" + result;
    },
    addNewInvoice() {
      // this.resetForm();
      this.btnLoader = false;
      this.btnDisable = false;
      this.dialog = true;
      this.modalType = "Add";
      this.modalTitle = "Add New Invoice";
    },
    async billReceiveHistory(bill_id) {
      this.billReceiveHistoryData = [];
      this.billReceiveHistoryDialog = true;
      this.billReceiveHistoryLoader = true;
      await axios.get("/bill-history/" + bill_id).then((response) => {
        this.billReceiveHistoryData = response.data;
        this.billReceiveHistoryLoader = false;
      });
    },
    async saveData() {
      this.billBtnLoader = true;
      this.billBtnDisable = true;
      console.log(this.modalData);
      await axios
        .post("/merch/sub-contract-received", this.modalData)
        .then((res) => {
          console.log(res.data.status);
          this.billBtnLoader = false;
          this.billBtnDisable = false;
          $.notify(res.data.message, res.data.status);
          if (res.data.status === "success") {
            this.dataModal = false;
            this.getListData();
          }
        })
        .catch((err) => {
          console.log(err);
        });
    },
    async save() {
      this.btnDisable = true;
      this.fields.total_value = this.total_inv_value;
      await axios
        .post("/merch/sub-contract-invoice-store", this.fields)
        .then((res) => {
          console.log(res);
          this.btnDisable = false;
          $.notify(res.data.message, res.data.status);
          if (res.data.status === "success") {
            this.dialog = false;
            this.getListData();
            this.fields = {
              unit_id: "",
              hr_unit_id: "",
              style_no: "",
              invoice_no: "",
              bill_receive_id_adv: "",
              challan_no: "",
              invoice_date: "",
              buyer_id: "",
              order_code: "",
              from_date: "",
              to_date: "",
              total_value: 0,
              order_list: [],
            };
          }
        })
        .catch((err) => {
          console.log(err);
        });
    },
    rowCalculate(data) {
      console.log(data);
      data.received_value = (
        parseInt(data.received_qty || 0) * data.sc_order.order_cm
      ).toFixed(2);
      //this.item.total_rcvd_qty = this.item.order_list.reduce((total,order) => parseFloat(total) + parseFloat(order.received_qty||0),0);
      //this.total_rcvd_value = this.modalData.reduce((total,order) => parseFloat(total) + parseFloat(order.received_value||0),0);
    },
    async invoice_show_modal(row) {
      //   console.log(row);
      this.modalLoader = true;
      this.modalData = [];
      this.dataModal = true;
      // this.inv_info.no = row.invoice_no;
      // this.inv_info.unit = row.unit;
      // this.inv_info.supplier = row.supplier;
      // this.qty_received = false;
      // this.bill_paid = "";
      await axios
        .get("/merch/sub-contract/get-invoice-details/" + row.id)
        .then((res) => {
          console.log(res.data);
          // this.qty_received = res.data[0].received_qty;
          // this.bill_paid = res.data[0].bill_receive.status;
          // console.log(this.qty_received + ", " + this.bill_paid);
          this.modalLoader = false;
          this.modalData = res.data;
          //console.log(this.modalData);
        })
        .catch((err) => {
          console.log(err);
        });
    },
    //Start::DataTable
    async getListData(url) {
      this.rspDataLoader = true;
      this.options.responseData = [];
      this.options.meta = {};
      this.options.links = {};
      await axios
        .get(url ?? this.dataUrl, {
          params: Object.assign(this.options.request, this.options.filter),
        })
        .then((res) => {
          console.log(res.data);
          this.options.responseData = res.data;
          //console.log(this.options.responseData);
          this.options.links = res.data.links;
          this.options.meta = res.data.meta;
          this.rspDataLoader = false;
        })
        .catch((err) => {
          console.log(err);
        });
    },
    setOrderable(orderBy, orderDir) {
      this.options.request.orderBy = orderBy;
      this.options.request.orderDir = orderDir;
      this.getListData();
    },
    loadPerPageData(value) {
      this.checkPerPage = value;
      this.options.request.per_page = value === "All" ? this.options.meta.total : value;
    },

    refreshTable() {
      this.options.request.search = "";
      for (let keyIndex in this.options.filter) {
        if (this.options.filter.hasOwnProperty(keyIndex)) {
          if (keyIndex === "status") {
            this.options.filter[keyIndex] = 1;
          } else {
            this.options.filter[keyIndex] = "";
          }
        }
      }
      this.getListData();
    },
    orderable(column) {
      if (this.defaultOrder === "") {
        this.defaultOrder = "desc";
        this.setOrderable(column.key, this.defaultOrder);
      } else if (this.defaultOrder === "desc") {
        this.defaultOrder = "asc";
        this.setOrderable(column.key, this.defaultOrder);
      } else {
        this.defaultOrder = "";
        this.setOrderable(column.key, this.defaultOrder);
      }
    },
    openDropDown(row_index) {
      this.closeAction();
      this.$nextTick(function () {
        let e = event;
        $("#open-dropdown-" + row_index).css({ left: e.pageX - 0, top: e.pageY - 300 });
      });

      document.getElementById("open-dropdown-" + row_index).classList.toggle("show");
    },
    closeAction() {
      let dropdownCollection = document.getElementsByClassName("dropdown-menu-right");
      for (let i = 0; i < dropdownCollection.length; ++i) {
        let item = dropdownCollection[i];
        item.classList.remove("show");
      }
    },
    setOrderValue(data) {
      data.value =
        data.order_cm > 0 ? parseFloat(data.order_cm * data.order_qty).toFixed(2) : 0;
      this.calculateTotal();
    },
    calculateTotal() {
      this.fields.total_qty = this.fields.order_list.reduce(
        (total, order) => parseFloat(total) + parseFloat(order.order_qty || 0),
        0
      );
      this.fields.total_cm = this.fields.order_list.reduce(
        (total, order) => parseFloat(total) + parseFloat(order.order_cm || 0),
        0
      );
      this.fields.total_value = this.fields.order_list.reduce(
        (total, order) => parseFloat(total) + parseFloat(order.value || 0),
        0
      );
    },
    async viewItem(data) {
      this.viewData = { ...data, order_list: [] };
      this.viewData.unit_id = parseInt(data.unit_id);
      this.viewData.type = parseInt(data.type);
      this.viewData.status = parseInt(data.status);
      this.viewData.hr_line_id = parseInt(data.hr_line_id);
      await axios
        .get(`/merch/sub-contract/${this.viewData.id}`)
        .then((res) => {
          this.viewData.order_list = res.data.order_list;
        })
        .catch((err) => {
          console.log(err);
        });
      this.viewModal = true;
    },
    resetOrder() {
      this.modalData = [];
      this.search = {
        invoice_no: "",
        unit_id: "",
        supplier_id: "",
        from_date: "",
        to_date: "",
      };
    },
  },
};
</script>

<style scoped>
.report-header {
  display: none;
}
.wd100 {
  width: 100px !important;
}
.form-control {
  height: 35px !important;
}
.form-group label {
  color: black !important;
}

.vs__search {
  height: 20px !important;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}
.modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 1rem 1rem;
  border-bottom: 1px solid #dee2e6;
  border-top-left-radius: calc(0.3rem - 1px);
  border-top-right-radius: calc(0.3rem - 1px);
}
#amendment_section td {
  vertical-align: middle !important;
}
#amendment_section th,
#charge_section td {
  vertical-align: baseline !important;
}
.cancel_section {
  border: 1px solid #eee;
}
.cursor-pointer {
  cursor: pointer;
}
.font12 {
  font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td {
  font-size: 12px !important;
}
.delete_title {
  width: 400px;
  margin: 0 auto;
  font-weight: bold;
}
.action-btn::after {
  display: none !important;
}
.card {
  z-index: 0;
  border: none;
  position: relative;
  display: flex;
  flex-direction: column;
  min-width: 0;
  word-wrap: break-word;
  background-color: #fff;
  background-clip: border-box;
  border-radius: 0.25rem;
}
.card-body {
  flex: 1 1 auto;
  min-height: 1px;
  padding-top: 20px !important;
  padding-bottom: 0px !important;
}
.bordered {
  border: 1px #ccc solid;
}
.floating-title {
  position: absolute;
  top: -13px;
  left: 15px;
  background: white;
  padding: 0px 5px 5px 5px;
  font-weight: 500;
}
.form-group {
  margin-bottom: 0px !important;
}
.bt-1 {
  border-top: 1px solid #000;
  width: 137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td {
  border: 1px solid #000;
}

.bb-2 {
  border-bottom: 2px solid #000;
}

.bb-2 p {
  margin-left: 10px !important;
  font-family: "Z003";
  font-size: 20px !important;
}

.br-2 {
  border-right: 3px solid #000;
  margin-top: 5px;
}

.fixed-a4-height {
  height: 800px !important;
  min-height: 800px !important;
}
.icon-input {
  position: relative;
}
.icon-input i {
  position: absolute;
  top: 0;
  right: 0px;
  width: 30px;
  height: 35px;
  background: #0796a5;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 0 6px 6px 0;
  color: white;
}
.sticky-head {
  position: sticky;
  top: 0;
  background: #089bab;
  z-index: 999;
}
.sticky-footer {
  position: sticky;
  bottom: 0;
  background: #089bab;
  color: white;
  z-index: 999;
}
.table-title {
  background-color: #089bab;
  color: #ffffff;
}

.per_page {
  border: 1px solid #089bab;
}

.has-search {
  margin-bottom: -5px !important;
}

.has-search .form-control-feedback {
  position: absolute;
  width: 25px;
  height: 25px;
  pointer-events: none;
  color: #aaa;
  background: white;
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 5px;
  margin-left: 2px;
  border-radius: 50%;
}

.has-search .form-control-clear {
  position: relative;
  /*z-index: 2;*/
  display: block;
  width: 27.375rem;
  height: 0;
  text-align: center;
  pointer-events: none;
  color: #aaa;
}

.search-input {
  border-radius: 5px !important;
  padding-left: 30px !important;
}

#per-page-dropdown:hover {
  background-color: #089bab !important;
  color: #ffffff !important;
}

.scroll {
  height: 140px;
  width: 100%;
  overflow-y: auto;
}

.scroll:active::-webkit-scrollbar-thumb,
.scroll:focus::-webkit-scrollbar-thumb,
.scroll:hover::-webkit-scrollbar-thumb {
  visibility: visible;
}

.scroll::-webkit-scrollbar-thumb {
  background-color: darkgrey;
  visibility: hidden;
}

.scroll::-webkit-scrollbar {
  width: 4px;
  height: 4px;
}

.row-pagination {
  margin-top: 0px;
}

.dropdown-button-menu {
  left: -50px !important;
}

/*Scrollable and fixed column table*/
.table-container {
  width: 100%;
  height: 550px;
  overflow: scroll;
}

table#app-table th,
table#app-table td {
  white-space: nowrap;
}

table#app-table tr th:last-child {
  position: sticky;
  width: 10px !important;
  right: 0;
  z-index: 11;
  /* background: #089bab; */
}

table#app-table td:last-child {
  position: sticky;
  width: 10px !important;
  right: 0;
  z-index: 10;
  background: #fff;
}

table#app-table tr th {
  position: sticky;
  top: 0;
  z-index: 10;
  background: #089bab;
}
.custom-label-warning {
  background: orange !important;
  color: #fff !important;
}
.custom-label-success {
  background: #2fa360 !important;
  color: #fff !important;
}
#damage-text {
  color: red;
  font-weight: bold;
  font-size: 45px;
  transform: rotate(-50deg);
  -webkit-transform: rotate(-50deg);
  opacity: 0.4;
  position: absolute;
  top: 35%;
  left: 30%;
  border: 10px double red;
}
#print-text {
  color: #089bab;
  font-weight: bold;
  font-size: 45px;
  transform: rotate(-50deg);
  -webkit-transform: rotate(-50deg);
  opacity: 0.4;
  position: absolute;
  top: 35%;
  left: 30%;
  border: 10px double #089bab;
}
.infoLabel {
  border: 2px solid #00b9ff;
  padding: 2px 5px;
  color: #00b9ff;
  border-radius: 5px;
}
.successLabel {
  border: 2px solid #38c172;
  padding: 2px 5px;
  color: #38c172;
  border-radius: 5px;
}
.primaryLabel {
  border: 2px solid #089bab;
  padding: 2px 5px;
  color: #089bab;
  border-radius: 5px;
}
.warningLabel {
  border: 2px solid orange;
  padding: 2px 5px;
  color: orange;
  border-radius: 5px;
}
.dangerLabel {
  border: 2px solid red;
  padding: 2px 5px;
  color: red;
  border-radius: 5px;
}
.violetLabel {
  border: 2px solid #2d3a9f;
  padding: 2px 5px;
  color: #2d3a9f;
  border-radius: 5px;
}
#app-table th,
#app-table td {
  white-space: nowrap !important;
}

th {
  white-space: nowrap !important;
}
td {
  white-space: nowrap !important;
}
span.pull-right.cursor-pointer {
  position: absolute;
  right: 10px;
  top: 10px;
  color: #6a6a6a;
}
th.text-center.table-title {
  vertical-align: middle;
}
table th input {
  width: 100%;
}
div#challan_type_name div#vs1__combobox {
  padding: 0px !important;
}
.text-custom {
  color: #827979;
}

a#per-page-dropdown {
  padding: 0 5px;
  height: 30px !important;
  border: 1px solid #c4e5e8;
  border-radius: 5px !important;
  line-height: 30px;
}
a#per-page-dropdown:hover {
  background-color: white;
}
.dropdown-menu {
  margin: 0.4rem 0 0;
  padding-left: 0px !important;
}
.dropdown-button-menu div:not(:last-child) {
  border-bottom: 1px solid #ccc;
}
.dropdown-menu .btn i {
  padding-right: 10px;
  margin: 0;
}
.dropdown-menu span.text-black {
  line-height: 35px;
  font-size: 14px;
}
span.pull-right.cursor-pointer.position-absolute {
  position: absolute;
  right: 0;
  top: 20%;
}
a.dropdown-item.btn:hover {
  background: #f1f1f1;
}
.custom-input-div {
  border: 1px solid #d7dbda;
  border-radius: 5px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 5px;
}

.generatebtn {
  position: absolute;
  top: 4px;
  right: 20px;
  padding: 7px 5px;
  width: 25px;
  height: 25px;
  font-size: 15px;
  color: #089bab;
}
</style>

<template>
  <div class="container-fluid p-0 report-section">
    <div class="col-md-12 p-0">
      <div class="panel panel-info">
        <div class="panel-body">
          <div class="row">
            <div class="col-md-2">
              <div class="form-group has-float-label">
                <v-select
                  v-model="fields.unit_id"
                  multiple
                  :options="Object.values(attributes.units)"
                  :reduce="(unit) => unit.hr_unit_id"
                  label="hr_unit_short_name"
                  placeholder="Choose Unit"
                ></v-select>
                <label for="unit_id">Unit</label>
              </div>
            </div>
            <div class="col-md-2 col-sm-3">
              <div
                class="form-group has-float-label select-search-group has-required mb-0"
              >
                <v-select
                  v-model="fields.bill_type"
                  :options="attributes.bill_types"
                  placeholder="Select Please..."
                  @input="getBillWiseSuppliers"
                ></v-select>
                <label for="bill_type">Bill Type</label>
              </div>
              <label v-if="fields.bill_type == 'PO Bill'" class="mb-0">
                <input type="checkbox" v-model="fields.adv_adj" @click="adv_adj" />
                Advance Adjustment
              </label>
            </div>
            <div class="col-md-2 col-sm-6">
              <div class="form-group has-float-label select-search-group has-required">
                <v-select
                  v-model="fields.supplier_id"
                  :options="attributes.suppliers"
                  label="name"
                  id="supplier_id"
                  placeholder="Select Please..."
                  @input="getSupplierInvoices"
                ></v-select>
                <label for="supplier_id">Supplier</label>
              </div>
            </div>
            <div class="col-md-3 col-sm-6">
              <div class="form-group has-float-label select-search-group">
                <v-select
                  v-model="fields.invoice_no"
                  multiple
                  :options="invoiceList"
                  label="inv_no"
                  :reduce="(b) => b.inv_no"
                  placeholder="Choose Invoice"
                ></v-select>
                <label for="invoice"> Invoice </label>
              </div>
            </div>
            <div class="col-md-1 col-sm-3">
              <div class="form-group has-float-label has-required">
                <input
                  type="date"
                  v-model="fields.date_time"
                  id="date_time"
                  class="form-control"
                />
                <label for="date_time">Datetime </label>
              </div>
            </div>
            <div class="col-md-2 col-sm-12">
              <div class="form-group">
                <button
                  type="button"
                  class="btn btn-md btn-primary mr-3"
                  @click="getPaymentData"
                  title="Search"
                >
                  <i class="fa fa-search"></i> Search
                </button>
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
                <template v-if="fields.bill_type == 'Sub Contract'">
                  <div class="col-md-12" v-if="reportData.length > 0">
                    <div class="panel">
                      <div class="panel-body" id="report-section">
                        <div class="report-section-fixed pb-0">
                          <table
                            class="table table-bordered table-hover table-sm"
                            style="width: 100%"
                          >
                            <thead>
                              <tr>
                                <th
                                  class="sticky-head bg-primary text-white p-0"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  <input
                                    type="checkbox"
                                    :checked="checkAll"
                                    @change="checkAllBill"
                                  />
                                </th>
                                <th
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center"
                                >
                                  Sl
                                </th>
                                <th
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Unit
                                </th>
                                <th
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Invoice No
                                </th>
                                <th
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                  v-if="fields.bill_type == 'Sub Contract'"
                                >
                                  Sub Contract Code
                                </th>
                                <th
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                  v-if="fields.bill_type == 'Sub Contract'"
                                >
                                  Order Code
                                </th>
                                <th
                                  width="125"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Payment Status
                                </th>
                                <th
                                  width="125"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Amount (BDT)
                                </th>
                                <th
                                  width="125"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Vat Amount (BDT)
                                </th>
                                <th
                                  width="125"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Tax (%)
                                </th>
                                <th
                                  width="125"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Tax Amount (BDT)
                                </th>
                                <th
                                  width="125"
                                  class="sticky-head bg-primary text-white"
                                  style="text-align: center; white-space: nowrap"
                                >
                                  Payable Amount (BDT)
                                </th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr v-for="(payment, i) in reportData" :key="i">
                                <td class="text-center">
                                  <input
                                    type="checkbox"
                                    :id="`bill_id_${payment.id}`"
                                    :name="`bill_id_${payment.id}`"
                                    v-model="checked_bill"
                                    :value="payment.id"
                                    @change="checkBill()"
                                    v-if="parseFloat(payment.status) != 16"
                                  />
                                </td>
                                <td class="text-center">{{ i + 1 }}</td>
                                <td>{{ payment.unit }}</td>
                                <td>{{ payment.invoice_no }}</td>
                                <td v-if="fields.bill_type == 'Sub Contract'">
                                  {{ payment.sub_contract_code }}
                                </td>
                                <td v-if="fields.bill_type == 'Sub Contract'">
                                  {{ payment.order_codes }}
                                </td>
                                <td class="text-center">
                                  <label
                                    class="badge badge-success"
                                    v-if="parseFloat(payment.status) == 16"
                                    >Paid</label
                                  >
                                  <label
                                    class="badge badge-danger"
                                    v-if="parseFloat(payment.status) != 16"
                                    >Unpaid</label
                                  >
                                </td>
                                <td class="text-right">{{ payment.amount }}</td>
                                <td>
                                  <input
                                    type="number"
                                    v-model="payment.vat_amount"
                                    @input="setVatAmount(payment)"
                                    class="form-control text-right"
                                    :disabled="parseFloat(payment.status) == 16"
                                  />
                                </td>
                                <td>
                                  <input
                                    type="number"
                                    @input="setTax(payment)"
                                    v-model="payment.tax_pct"
                                    class="form-control text-right"
                                    :disabled="parseFloat(payment.status) == 16"
                                  />
                                </td>
                                <td>
                                  <input
                                    type="number"
                                    v-model="payment.tax_amount"
                                    @input="setTaxAmount(payment)"
                                    class="form-control text-right"
                                    :disabled="parseFloat(payment.status) == 16"
                                  />
                                </td>
                                <td>
                                  <input
                                    type="number"
                                    v-model="payment.payable_amount"
                                    @input="calculateAll(payment)"
                                    class="form-control text-right"
                                    disabled
                                  />
                                </td>
                              </tr>
                            </tbody>
                            <tfoot class="sticky-head2 bg-white">
                              <tr v-if="parseFloat(adjustment) > 0">
                                <td
                                  class="text-right font-weight-bold pr-2"
                                  :colspan="colspan"
                                >
                                  Adjustment
                                </td>
                                <td class="text-right font-weight-bold">
                                  {{ numberFormat(this.adjustment) }}
                                </td>
                              </tr>

                              <tr>
                                <td
                                  class="text-right font-weight-bold pr-2"
                                  :colspan="colspan"
                                >
                                  Total
                                </td>
                                <td class="text-right font-weight-bold">
                                  {{ numberFormat(fields.sub_total_amount) }}
                                </td>
                              </tr>
                              <tr>
                                <td
                                  class="text-right font-weight-bold pr-2"
                                  :colspan="colspan"
                                >
                                  (+) Vat
                                </td>
                                <td class="text-right font-weight-bold">
                                  {{ numberFormat(fields.vat_amount) }}
                                </td>
                              </tr>
                              <tr>
                                <td
                                  class="text-right font-weight-bold pr-2"
                                  :colspan="colspan"
                                >
                                  (+) Tax
                                </td>
                                <td class="text-right font-weight-bold">
                                  {{ numberFormat(fields.tax_amount) }}
                                </td>
                              </tr>
                              <tr>
                                <td
                                  class="text-right font-weight-bold pr-2"
                                  :colspan="colspan"
                                >
                                  Grand Total
                                </td>
                                <td class="text-right font-weight-bold">
                                  {{ numberFormat(fields.total_amount) }}
                                </td>
                              </tr>
                              <tr
                                class="total_iou_amount"
                                v-if="fields.payment_type === 'Cash & Cheque'"
                              >
                                <td
                                  class="text-right font-weight-bold pr-2"
                                  :colspan="colspan"
                                >
                                  Cash Amount
                                </td>
                                <td class="text-right font-weight-bold p-0">
                                  <input
                                    type="text"
                                    v-model="fields.cash_amount"
                                    class="form-control text-right"
                                  />
                                </td>
                              </tr>
                              <tr
                                class="total_iou_amount"
                                v-if="fields.payment_type === 'Cash & Cheque'"
                              >
                                <td
                                  class="text-right font-weight-bold pr-2"
                                  :colspan="colspan"
                                >
                                  Cheque Amount
                                </td>
                                <td class="text-right font-weight-bold p-0">
                                  <input
                                    type="text"
                                    v-model="fields.cheque_amount"
                                    class="form-control text-right"
                                  />
                                </td>
                              </tr>
                            </tfoot>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </template>
                <template v-else>
                  <div class="col-md-12" v-if="reportData.length > 0">
                      <div class="panel">
                          <div class="panel-body" id="report-section">
                              <div class="report-section-fixed pb-0">
                                  <table class="table table-bordered table-hover table-sm" style="width: 100%">
                                      <thead>
                                          <tr>
                                              <th class="sticky-head bg-primary text-white p-0"
                                                  style="text-align: center; white-space: nowrap">
                                                  <input type="checkbox" :checked="checkAll" @change="checkAllBill" />
                                              </th>
                                              <th class="sticky-head bg-primary text-white" style="text-align: center">
                                                  Sl
                                              </th>
                                              <th class="sticky-head bg-primary text-white"
                                                  style="text-align: center; white-space: nowrap">
                                                  Purchase Order
                                              </th>
                                              <th class="sticky-head bg-primary text-white"
                                                  style="text-align: center; white-space: nowrap">
                                                  Bill Info
                                              </th>
                                              <th class="sticky-head bg-primary text-white"
                                                  style="text-align: center; white-space: nowrap">
                                                  Payment Details
                                              </th>
                                              <th class="sticky-head bg-primary text-white"
                                                  style="text-align: center; white-space: nowrap">
                                                  Amount (BDT)
                                              </th>
                                              <th class="sticky-head bg-primary text-white"
                                                  style="text-align: center; white-space: nowrap">
                                                  Vat Amount (BDT)
                                              </th>
                                              <th class="sticky-head bg-primary text-white"
                                                  style="text-align: center; white-space: nowrap">
                                                  Tax (%)
                                              </th>
                                              <th class="sticky-head bg-primary text-white"
                                                  style="text-align: center; white-space: nowrap">
                                                  Tax Amount (BDT)
                                              </th>
                                              <th class="sticky-head bg-primary text-white"
                                                  style="text-align: center; white-space: nowrap">
                                                  Payable Amount (BDT)
                                              </th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                          <tr v-for="(payment, i) in reportData" :key="i">
                                              <td>
                                                  <input type="checkbox" :id="`bill_id_${payment.id}`"
                                                      :name="`bill_id_${payment.id}`" v-model="checked_bill"
                                                      :value="payment.id" @change="checkBill()" v-if="
                                      parseFloat(payment.due_amount) > 0 ||
                                      (fields.bill_type == 'PO Bill' &&
                                        fields.adv_adj == true)
                                    " />
                                              </td>
                                              <td style="text-align: center">{{ i + 1 }}</td>
                                              <td style="
                                    text-align: center;
                                    white-space: nowrap;
                                    vertical-align: top;
                                  ">
                                                  <table class="table table-borderless table-sm">
                                                      <tbody>
                                                          <tr>
                                                              <td class="text-left" style="width: 35%">
                                                                  <b>Unit</b>
                                                              </td>
                                                              <td class="text-center" style="width: 5%">
                                                                  <b>:</b>
                                                              </td>
                                                              <td class="text-right" style="width: 60%">
                                                                  <b>{{ payment.unit }}</b>
                                                              </td>
                                                          </tr>
                                                          <tr>
                                                              <td class="text-left"><b>PO Ref. No.</b></td>
                                                              <td class="text-center" style="width: 5%">
                                                                  <b>:</b>
                                                              </td>
                                                              <td class="text-right">
                                                                  <b>{{ payment.po_no }}</b>
                                                              </td>
                                                          </tr>
                                                          <tr>
                                                              <td class="text-left"><b>PO Amount</b></td>
                                                              <td class="text-center" style="width: 5%">
                                                                  <b>:</b>
                                                              </td>
                                                              <td class="text-right">
                                                                  <b>{{ payment.po_amount }}</b>
                                                              </td>
                                                          </tr>
                                                      </tbody>
                                                  </table>
                                              </td>
                                              <td style="
                                    text-align: left;
                                    white-space: nowrap;
                                    vertical-align: top;
                                  ">
                                                  <table class="table table-borderless table-sm">
                                                      <tbody>
                                                          <tr>
                                                              <td colspan="3" class="text-center">
                                                                  <span class="badge badge-warning" style="width: 100px"
                                                                      v-if="payment.bill_type == 'PO Advance'">PO
                                                                      Advance</span>
                                                                  <span class="badge badge-success" style="width: 100px"
                                                                      v-else>PO Bill</span>
                                                              </td>
                                                          </tr>
                                                          <tr>
                                                              <td class="text-left" style="width: 35%">
                                                                  <b>Bill No.</b>
                                                              </td>
                                                              <td class="text-center" style="width: 5%">
                                                                  <b>:</b>
                                                              </td>
                                                              <td class="text-right" style="width: 60%">
                                                                  <b>{{ payment.bill_no }}</b>
                                                              </td>
                                                          </tr>
                                                          <tr>
                                                              <td class="text-left"><b>Bill Date</b></td>
                                                              <td class="text-center" style="width: 5%">
                                                                  <b>:</b>
                                                              </td>
                                                              <td class="text-right">
                                                                  <b>{{ payment.bill_date }}</b>
                                                              </td>
                                                          </tr>
                                                          <tr>
                                                              <td class="text-left"><b>Payment Status</b></td>
                                                              <td class="text-center" style="width: 5%">
                                                                  <b>:</b>
                                                              </td>
                                                              <td class="text-right">
                                                                  <span class="badge badge-warning"
                                                                      v-if="payment.payment_status == 1">Partial</span>
                                                                  <span class="badge badge-success"
                                                                      v-else-if="payment.payment_status == 2">Full</span>
                                                                  <span class="badge badge-danger" v-else>Pending</span>
                                                              </td>
                                                          </tr>
                                                      </tbody>
                                                  </table>
                                              </td>
                                              <td style="
                                    text-align: left;
                                    white-space: nowrap;
                                    vertical-align: top;
                                  ">
                                                  <table class="table table-borderless table-sm">
                                                      <tbody>
                                                          <template v-if="payment.bill_type === 'PO Advance'">
                                                              <tr>
                                                                  <td class="text-left"><b>Advance Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{ numberFormat(payment.bill_amount) }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr v-if="parseFloat(payment.vat_amount) > 0">
                                                                  <td class="text-left"><b>Vat Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{ numberFormat(payment.vat_amount) }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr v-if="parseFloat(payment.tax) > 0">
                                                                  <td class="text-left"><b>Tax Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{ numberFormat(payment.tax) }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr>
                                                                  <td class="text-left"><b>Paid Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{ numberFormat(payment.paid_amount) }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr>
                                                                  <td class="text-left"><b>Due Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{
                                              payment.due_amount > 0
                                                ? numberFormat(payment.due_amount)
                                                : 0
                                            }}</b>
                                                                  </td>
                                                              </tr>
                                                          </template>
                                                          <template v-else>
                                                              <tr>
                                                                  <td class="text-left"><b>Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{
                                              numberFormat(payment.sub_total_amount)
                                            }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr v-if="parseFloat(payment.vat) > 0">
                                                                  <td class="text-left"><b>Vat Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{ numberFormat(payment.vat) }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr v-if="parseFloat(payment.tax) > 0">
                                                                  <td class="text-left"><b>Tax Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{ numberFormat(payment.tax) }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr>
                                                                  <td class="text-left"><b>Bill Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{ numberFormat(payment.bill_amount) }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr>
                                                                  <td class="text-left"><b>Paid Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{ numberFormat(payment.paid_amount) }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr>
                                                                  <td class="text-left"><b>Advance Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{
                                              numberFormat(payment.advance_amount)
                                            }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr>
                                                                  <td class="text-left">
                                                                      <b>Advance Adjustments</b>
                                                                  </td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{
                                              numberFormat(payment.advance_adjustment)
                                            }}</b>
                                                                  </td>
                                                              </tr>
                                                              <tr>
                                                                  <td class="text-left"><b>Due Amount</b></td>
                                                                  <td class="text-center" style="width: 5%">
                                                                      <b>:</b>
                                                                  </td>
                                                                  <td class="text-right">
                                                                      <b>{{
                                              payment.due_amount > 0
                                                ? numberFormat(payment.due_amount)
                                                : 0
                                            }}</b>
                                                                  </td>
                                                              </tr>
                                                          </template>
                                                      </tbody>
                                                  </table>
                                              </td>
                                              <td style="text-align: right; white-space: nowrap">
                                                  {{ numberFormat(payment.due_amount) }}
                                              </td>
                                              <td style="text-align: right; padding: 0 3px">
                                                  <input v-if="parseInt(payment.compliance_status) === 1"
                                                      v-model="payment.vat_amount" type="number"
                                                      class="form-control text-right" />
                                                  <input v-else type="number" v-model="payment.vat_amount"
                                                      @input="setVatAmount(payment)" class="form-control text-right"
                                                       />
                                              </td>
                                              <td style="text-align: right; padding: 0 3px">
                                                  <input v-if="parseInt(payment.compliance_status) === 1"
                                                      v-model="payment.tax_pct" type="number"
                                                      class="form-control text-right" />
                                                  <input v-else type="number" @input="setTax(payment)"
                                                      v-model="payment.tax_pct" class="form-control text-right"
                                                       />
                                              </td>
                                              <td style="text-align: right; padding: 0 3px">
                                                  <input v-if="parseInt(payment.compliance_status) === 1"
                                                      v-model="payment.tax_amount" type="number"
                                                      class="form-control text-right" />
                                                  <input v-else type="number" @input="setTaxAmount(payment)"
                                                      v-model="payment.tax_amount" class="form-control text-right"
                                                       />
                                              </td>
                                              <td style="text-align: right; white-space: nowrap">
                                                  <input v-if="
                                      fields.bill_type == 'PO Bill' &&
                                      fields.adv_adj == true
                                    " type="number" v-model="payment.payable_amount" @input="calculateAll(payment)"
                                                      class="form-control text-right"
                                                      :disabled="payment.payable_amount == 0" />
                                                  <input v-else type="number" v-model="payment.payable_amount"
                                                      @input="calculateAll(payment)" class="form-control text-right"
                                                      :disabled="payment.due_amount == 0" />
                                              </td>
                                          </tr>
                                      </tbody>
                                      <tfoot class="sticky-head2 bg-white">
                                          <tr>
                                              <td class="text-right font-weight-bold pr-2" colspan="9">
                                                  Total
                                              </td>
                                              <td class="text-right font-weight-bold">
                                                  {{ numberFormat(fields.sub_total_amount) }}
                                              </td>
                                          </tr>
                                          <tr>
                                              <td class="text-right font-weight-bold pr-2" colspan="9">
                                                  (+) Vat
                                              </td>
                                              <td class="text-right font-weight-bold">
                                                  {{ numberFormat(fields.vat_amount) }}
                                              </td>
                                          </tr>
                                          <tr>
                                              <td class="text-right font-weight-bold pr-2" colspan="9">
                                                  (+) Tax
                                              </td>
                                              <td class="text-right font-weight-bold">
                                                  {{ numberFormat(fields.tax_amount) }}
                                              </td>
                                          </tr>
                                          <tr>
                                              <td class="text-right font-weight-bold pr-2" colspan="9">
                                                  Grand Total
                                              </td>
                                              <td class="text-right font-weight-bold">
                                                  {{ numberFormat(fields.total_amount) }}
                                              </td>
                                          </tr>
                                          <tr class="total_iou_amount" v-if="fields.payment_type === 'Cash & Cheque'">
                                              <td class="text-right font-weight-bold pr-2" colspan="9">
                                                  Cash Amount
                                              </td>
                                              <td class="text-right font-weight-bold p-0">
                                                  <input type="text" v-model="fields.cash_amount"
                                                      class="form-control text-right" />
                                              </td>
                                          </tr>
                                          <tr class="total_iou_amount" v-if="fields.payment_type === 'Cash & Cheque'">
                                              <td class="text-right font-weight-bold pr-2" colspan="9">
                                                  Cheque Amount
                                              </td>
                                              <td class="text-right font-weight-bold p-0">
                                                  <input type="text" v-model="fields.cheque_amount"
                                                      class="form-control text-right" />
                                              </td>
                                          </tr>
                                      </tfoot>
                                  </table>
                              </div>
                          </div>
                      </div>
                  </div>
                </template>
              </div>
              <template v-if="reportData.length > 0">
                <div class="row">
                  <div class="col-md-2 pr-0">
                    <div
                      class="form-group has-float-label select-search-group has-required"
                    >
                      <v-select
                        v-if="fields.bill_type == 'PO Bill' && fields.adv_adj == true"
                        v-model="fields.payment_type"
                        :options="attributes.adv_payments_types"
                        placeholder="Select Please..."
                        @input="setNarration"
                      >
                      </v-select>
                      <v-select
                        v-else
                        v-model="fields.payment_type"
                        :options="attributes.payments_types"
                        placeholder="Select Please..."
                        @input="setNarration"
                      ></v-select>
                      <label for="payment_type">Payment Type</label>
                    </div>
                  </div>
                  <div
                    class="col-md-4"
                    v-if="fields.payment_type.includes('Cash', 'Cash & Cheque')"
                  >
                    <div
                      class="form-group has-float-label select-search-group has-required"
                    >
                      <select
                        class="form-control selectpicker"
                        v-model="fields.cash_ledger"
                        placeholder="Select Please..."
                        id="cash_ledger"
                      >
                        <option value="">Select Cash Ledger</option>
                        <optgroup
                          v-for="(option, k) in attributes.cash_ledgers"
                          :key="k"
                          v-bind:label="option.name"
                        >
                          <option
                            v-for="(cl_val, kk) in option.coas"
                            :key="kk"
                            :value="cl_val.id"
                          >
                            [{{ cl_val.code }}] {{ cl_val.name }}
                          </option>
                        </optgroup>
                      </select>
                      <label for="cash_ledger">Cash Ledger</label>
                    </div>
                  </div>
                  <template
                    v-if="fields.payment_type.includes('TT-RTGS', 'TT-RTGS-CASH')"
                  >
                    <div class="col-md-3">
                      <div
                        class="form-group mb-0 has-float-label select-search-group has-required"
                      >
                        <v-select
                          v-model="fields.bank_account_id"
                          :options="attributes.bank_accounts"
                          label="name"
                          id="bank_account_id"
                          placeholder="Select Please..."
                        ></v-select>
                        <label for="bank_account_id">Bank Account</label>
                      </div>
                    </div>
                  </template>
                  <template
                    v-else-if="fields.payment_type.includes('Cheque', 'Cash & Cheque')"
                  >
                    <div class="col-md-3">
                      <div
                        class="form-group mb-0 has-float-label select-search-group has-required"
                      >
                        <v-select
                          v-model="fields.bank_account_id"
                          :options="attributes.bank_accounts"
                          label="name"
                          id="bank_account_id"
                          placeholder="Select Please..."
                          @input="getChequeNumber"
                        ></v-select>
                        <label for="bank_account_id">Bank Account</label>
                      </div>
                      <label class="font-weight-bold"
                        >Cheque Number: <span v-html="cheque_number"></span
                      ></label>
                    </div>
                    <div class="col-md-1 px-0">
                      <div class="form-group has-float-label select-search-group mb-0">
                        <input
                          type="text"
                          @input="setNarration"
                          v-model="fields.existing_cheque"
                          class="form-control"
                          id="mb_existing_cheque"
                        />
                        <label for="mb_existing_cheque">Existing Cheque</label>
                      </div>
                    </div>
                    <div class="col-md-2">
                      <div
                        class="form-group has-float-label select-search-group has-required"
                      >
                        <v-select
                          v-model="fields.cheque_type"
                          :options="attributes.cheque_types"
                          placeholder="Select Please..."
                          @input="setNarration"
                        ></v-select>
                        <label for="cheque_type">Cheque Type</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-group has-float-label">
                        <input
                          type="text"
                          v-model="fields.beneficiary"
                          class="form-control"
                        />
                        <label>Beneficiary</label>
                      </div>
                    </div>
                  </template>

                  <div class="col-md-10">
                    <div class="form-group has-float-label">
                      <textarea v-model="fields.notes" class="form-control"></textarea>
                      <label>Notes</label>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <button
                      type="button"
                      class="btn btn-md btn-outline-primary"
                      @click="save"
                      :disabled="btnDisable"
                    >
                      <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i
                      ><i v-else class="las la-check"></i>Submit
                    </button>
                  </div>
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
    <PaymentJournal
      v-if="journalModal"
      :item="journal_data"
      @hideModal="journalModal = false"
    />
  </div>
</template>

<script>
import moment from "moment";
import VSelect from "vue-select";
import PaymentJournal from "./PaymentJournal.vue";
export default {
  name: "SupplierPayments",
  components: {
    PaymentJournal,
    VSelect,
  },
  data() {
    return {
      loader: false,
      checkAll: false,
      btnLoader: false,
      btnDisable: false,
      journalModal: false,
      multiple: "true",
      journal_data: {},
      report_data: [],
      checked_bill: [],
      initSuppliers: [],
      invoiceList: [],
      adjustment: 0,
      cheque_number: "",
      colspan: 11,
      paymentType: "",
      supplier_name: "",
      get_bills: "",
      fields: {
        supplier_id: "",
        invoice_no: [],
        bill_type: "",
        date_time: new Date().toISOString().slice(0, 10),
        payment_type: "",
        bank_account_id: "",
        cash_ledger: "",
        cheque_type: "",
        notes: "",
        sub_total_amount: "",
        vat_amount: 0,
        tax_amount: 0,
        total_amount: "",
        cash_amount: "",
        cheque_amount: "",
        beneficiary: "",
        unit_id: [],
        bills: [],
        adv_adj: false,
        existing_cheque: "",
      },
    };
  },
  props: ["attributes"],
  created() {
    this.initSuppliers = this.attributes.suppliers;
    // console.log(new Date().toISOString().slice(0,10));
    console.log(this.attributes.bank_accounts);
  },
  computed: {
    reportData() {
      return this.report_data.length > 0 ? this.report_data : [];
    },
  },
  methods: {
    adv_adj() {
      this.fields.payment_type = "";
    },
    setNarration() {
      let narration = "";
      let billType = "";
      if (this.fields.bill_type == "PO Advance") {
        billType = "Advance paid to ";
      } else if (this.fields.bill_type == "PO Bill") {
        billType = "Amount paid to ";
      }

      if (this.fields.payment_type == "Advance Adjustment") {
        narration +=
          "Advance Adjustment to " + this.supplier_name + " is being adjusted.";
      } else if (this.fields.payment_type == "Cash") {
        narration += billType + " " + this.supplier_name + " through Cash.";
      } else if (this.fields.payment_type == "Cheque") {
        narration +=
          billType +
          " " +
          this.supplier_name +
          " through " +
          this.fields.cheque_type +
          " CQ#" +
          (this.fields.existing_cheque
            ? this.fields.existing_cheque
            : this.cheque_number) +
          " of " +
          this.fields.bank_account_id.name;
      } else if (this.fields.payment_type == "Cash & Cheque") {
        narration +=
          billType +
          " " +
          this.supplier_name +
          " through Cash & " +
          this.fields.cheque_type +
          " CQ#" +
          (this.fields.existing_cheque
            ? this.fields.existing_cheque
            : this.cheque_number) +
          " of " +
          this.fields.bank_account_id.name;
      }
      narration +=
        " " + this.get_bills + (this.fields.payment_type != "Cash" ? " CQ#" : "");
      this.fields.notes = narration;
      console.log(this.fields.payment_type);
    },

    getChequeNumber() {
      this.cheque_number = "<i class='fa fa-spin fa-spinner'></i>";
      axios
        .get("/accounting/get-cheque-number/" + this.fields.bank_account_id.id)
        .then((res) => {
          this.cheque_number = res.data ? res.data : "";
          console.log(this.cheque_number);
          this.setNarration();
        })
        .catch((err) => {
          console.log(err);
        });
    },
    getSupplierInvoices() {
      // this.fields.supplier_id = this.fields.supplier_id.id;
      this.supplier_name = this.fields.supplier_id.name;

      this.invoiceList = [];
      this.report_data = [];
      this.fields.invoice_no = [];
      axios
        .post("/merch/sub-contract/get-invoice-list", {
          from_sp: 1,
          supplier_id: this.fields.supplier_id,
          bill_type: this.fields.bill_type,
        })
        .then((res) => {
          this.invoiceList = res.data;
        })
        .catch((err) => {
          console.log(err);
        });
    },

    async getBillWiseSuppliers() {
      this.report_data = [];
      this.invoiceList = [];
      this.fields.invoice_no = [];
      this.attributes.suppliers = [];
      this.fields.supplier_id = "";
      if (this.fields.bill_type == "PO Bill" || this.fields.bill_type == "PO Advance") {
        this.attributes.suppliers = this.initSuppliers;
      } else if (this.fields.bill_type == "Sub Contract") {
        this.attributes.suppliers = this.attributes.sub_contract_suppliers;
      }
    },

    async getPaymentData() {
      console.log(this.fields.invoice_no);
      let flag = false;
      if (!this.fields.supplier_id) {
        flag = true;
        $.notify("Please select supplier!", "error");
      }
      if (!this.fields.bill_type) {
        flag = true;
        $.notify("Please select bill type!", "error");
      }
      if (!flag) {
        this.loader = true;
        this.resetColumns();
        $("html, body").animate(
          {
            scrollTop: $("#report-section-container").offset().top,
          },
          2000
        );
        await axios
          .post("/pms/accounts/billing-list", {
            supplier_id: this.fields.supplier_id,
            bill_type: this.fields.bill_type,
            invoice_no: this.fields.invoice_no,
            unit_id: this.fields.unit_id,
            adv_adj: this.fields.adv_adj,
          })
          .then((res) => {
            console.log(res.data);
            this.adjustment = res.data.length > 0 ? res.data[0].adjustment : 0;
            console.log(this.adjustment);
            this.report_data = res.data;
            this.loader = false;
            this.cheque_number = "";

            if (this.fields.bill_type == "Sub Contract") {
              this.colspan = 9;
            }
          })
          .catch((err) => {
            console.log(err);
          });
      }
    },
    resetColumns() {
      this.fields.payment_type = "";
      this.fields.bank_account_id = "";
      this.fields.cheque_type = "";
      this.fields.notes = "";
      this.fields.sub_total_amount = "";
      this.fields.vat_amount = 0;
      this.fields.tax_amount = 0;
      this.fields.total_amount = "";
      this.fields.cash_amount = "";
      this.fields.cheque_amount = "";
      this.fields.bills = [];
      this.report_data = [];
      this.checked_bill = [];
      this.checkAll = false;
      this.setNarration();
    },
    refreshTable() {
      this.report_data = [];
      this.checked_bill = [];
      this.cheque_number = "";
      this.fields = {
        supplier_id: "",
        bill_type: "",
        date_time: new Date().toISOString().slice(0, 10),
        payment_type: "",
        bank_account_id: "",
        cheque_type: "",
        notes: "",
        sub_total_amount: "",
        vat_amount: 0,
        tax_amount: 0,
        total_amount: "",
        cash_amount: "",
        cheque_amount: "",
        bills: [],
      };
      this.setNarration();
    },
    checkAllBill() {
      this.checkAll = !this.checkAll;
      this.checked_bill = [];
      if (this.checkAll) {
        this.checked_bill = this.reportData.map((item) => item.id);
      }
      this.checkedBill().then(() => {
        this.calculateAll();
      });
    },
    checkBill() {
      this.checkAll = this.checked_bill.length === this.reportData.length ? true : false;
      this.checkedBill().then(() => {
        this.calculateAll();
      });
    },
    checkedBill() {
      return new Promise((resolve, reject) => {
        if (this.checked_bill.length > 0) {
          this.report_data.forEach((item) => {
            item.checked = this.checked_bill.includes(item.id) ? true : false;
          });

          let remarks_cont = "";
          this.report_data.forEach((item) => {
            if (this.checked_bill.includes(item.id)) {
              remarks_cont += item.bill_no + " [" + item.po_no + "], ";
            }
          });

          this.get_bills = "Bill No: " + remarks_cont.slice(0, -2);
          this.setNarration();
          resolve(); // Resolve the promise once checkedBill() is done
        } else {
          reject(new Error("No data to check")); // Reject the promise if there is no data
        }
      });
    },

    setTax(payment) {
      console.log(payment);
      let stotal = payment.due_amount - parseFloat(payment.vat_amount); //sub_total_amount;
      if (payment.bill_type == "PO Advance" || payment.bill_type == "Sub Contract") {
        stotal = parseFloat(payment.due_amount) - parseFloat(payment.vat_amount); //sub_total_amount > due_amount
      }

      payment.tax_amount =
        parseFloat(payment.tax_pct) > 0
          ? Math.ceil(parseFloat(stotal) * parseFloat(payment.tax_pct / 100))
          : 0;
      console.log(payment.vat_amount);
      payment.payable_amount =
        parseFloat(payment.due_amount) -
        parseFloat(payment.vat_amount) -
        parseFloat(payment.tax_amount);
      this.calculateAll();
      console.log(
        "1: t: " +
          stotal +
          ", tp: " +
          payment.tax_pct +
          ", ta: " +
          payment.tax_amount +
          ", va: " +
          payment.vat_amount +
          ", pa: " +
          parseFloat(payment.payable_amount)
      );
    },
    setTaxAmount(payment) {
      let stotal2 = payment.due_amount - parseFloat(payment.vat_amount);
      if (payment.bill_type == "PO Advance" || payment.bill_type == "Sub Contract") {
        stotal2 = parseFloat(payment.due_amount) - parseFloat(payment.vat_amount);
      }

      payment.payable_amount =
        parseFloat(payment.tax_amount) > 0
          ? parseFloat(stotal2) - parseFloat(payment.tax_amount)
          : 0;
      console.log("1: " + payment.payable_amount);
      this.calculateAll();
      payment.tax_pct = 0;
      console.log("1: " + stotal2 + ", " + payment.payable_amount);
    },
    setVatAmount(payment) {
      if (payment.bill_type == "PO Advance" || payment.bill_type == "Sub Contract") {
        payment.payable_amount =
          parseFloat(payment.vat_amount) > 0
            ? parseFloat(payment.amount) -
              parseFloat(payment.vat_amount) -
              parseFloat(payment.tax_amount)
            : 0;
        console.log("2: " + payment.payable_amount);
        this.setTax(payment);
        this.calculateAll(payment.bill_type, payment.vat_amount);
      } else {
        this.setTax(payment);
        this.calculateAll(payment.bill_type, payment.vat_amount);
      }

      console.log("3: " + payment.payable_amount);
    },
    calculateAll(billType = null, vatAmount = 0) {
      let [sub_total_amount, vat_amount, tax_amount] = [0, 0, 0];
      this.report_data.forEach((item) => {
        if (item.checked) {
          sub_total_amount += parseFloat(item.payable_amount || 0);
          vat_amount +=
            billType == "PO Advance" || billType == "Sub Contract"
              ? parseFloat(vatAmount || 0)
              : parseFloat(item.vat_amount || 0);
          tax_amount += parseFloat(item.tax_amount || 0);
        }
      });
      this.fields.sub_total_amount =
        Math.round(parseFloat(sub_total_amount)) - parseFloat(this.adjustment);
      this.fields.vat_amount =
        billType === "PO Advance" || billType == "Sub Contract"
          ? Math.round(parseFloat(vatAmount || 0))
          : Math.round(parseFloat(vat_amount));
      this.fields.tax_amount = Math.round(parseFloat(tax_amount));
      this.fields.total_amount = Math.round(
        parseFloat(this.fields.sub_total_amount) +
          parseFloat(this.fields.vat_amount) +
          parseFloat(this.fields.tax_amount)
      );
      console.log(this.fields);
      this.setNarration();
    },
    async save() {
      //console.log(this.fields.payment_type == 'Advance Adjustment');
      if (this.btnDisable) {
        return;
      }
      let flag = false;

      // if(this.options.filter.unit_id.length > 1){
      //     if(this.options.filter.unit_id.every(id => [2, 8, 17].includes(id))){
      //         flag = false;
      //     } else if(this.options.filter.unit_id.every(id => [1, 10].includes(id))){
      //         flag = false;
      //     } else {
      //         flag = true;
      //     }
      // }

      // if(flag){
      //     $.notify("Multiple unit bill can settle only for [CEIL, CEW-1, CEW-2] and [MBM, FCL-2]",'error');
      //     return;
      // }

      if (!this.fields.supplier_id) {
        flag = true;
        $.notify("Please select supplier!", "error");
      }
      if (!this.fields.bill_type) {
        flag = true;
        $.notify("Please select bill type!", "error");
      }
      if (!this.fields.date_time) {
        flag = true;
        $.notify("Please select date time!", "error");
      }
      if (
        this.fields.payment_type != "Advance Adjustment" &&
        !this.fields.total_amount &&
        parseFloat(this.fields.total_amount) == 0
      ) {
        flag = true;
        $.notify("Grand total amount must be greater than 0!", "error");
      }

      if (this.checked_bill.length == 0) {
        flag = true;
        $.notify("Please checked at least one bill!", "error");
      }
      // if(this.fields.payment_type && this.fields.payment_type !== 'Cheque'){
      //     if(!this.fields.cash_ledger){
      //         flag = true;
      //         $.notify('Please Select Cash Ledger','error');
      //     }
      // }
      if (!flag) {
        this.btnDisable = true;
        this.btnLoader = true;
        this.report_data.forEach((item) => {
          if (this.checked_bill.includes(item.id)) {
            this.fields.bills.push(item);
          }
        });
        if (this.fields.bills.length > 0) {
          await axios
            .post("/pms/accounts/supplier-payments", this.fields)
            .then((response) => {
              this.btnDisable = false;
              this.btnLoader = false;
              $.notify(response.data.message, response.data.status);
              if (response.data.status === "success") {
                this.journal_data = response.data.entry;
                this.journalModal = true;
                this.cheque_number = "";
                this.resetColumns();
                this.getPaymentData();
              }
            });
        } else {
          $.notify("Please checked at least one bill!", "error");
        }
      }
    },

    dateFormat(date) {
      return moment(date).format("DD-MMM-YYYY");
    },
    numberFormat(value) {
      return new Intl.NumberFormat("en-IN").format(value);
    },
  },
};
</script>

<style scoped>
.report-section-fixed {
  height: calc(100vh - 220px);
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
.select-search-group {
  z-index: 99 !important;
}
</style>

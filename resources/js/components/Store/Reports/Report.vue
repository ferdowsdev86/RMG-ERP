<template>
  <div>
    <!-- Start :: Machine Wise Consumption Report -->
    <div v-if="fields.report_type === 'Machine'">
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
        <div class="col-sm-12" id="printarea">
          <div class="panel">
            <div class="panel-body" id="report-section">
              <div class="headline">
                <div class="row">
                  <div class="col-sm-3" style="width: 25%; float: left">
                    <button
                      type="button"
                      class="btn btn-xs btn-primary hidden-print"
                      @click="printFunction()"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Print Report"
                      style="font-size: 14px"
                    >
                      <i class="las la-print"></i>
                    </button>
                    <a
                      :href="urldata"
                      target="_blank"
                      class="btn btn-xs btn-success hidden-print"
                      id="excel"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Excel Download"
                      ><i class="fa fa-file-excel-o"></i>
                    </a>
                  </div>
                  <div class="col-sm-6" style="width: 50%; float: left">
                    <h4
                      style="
                        margin: 4px 10px;
                        font-weight: bold;
                        text-align: center;
                        text-transform: capitalize;
                      "
                    >
                      {{ reportName }} Wise Consumption Report
                    </h4>
                    <h5
                      style="
                        text-align: center;
                        margin: 4px 10px;
                        font-weight: 500;
                      "
                    >
                      {{ fields.from_date }} To {{ fields.to_date }}
                    </h5>
                  </div>
                </div>
              </div>
              <br />
              <div class="report-section-fixed" v-on:scroll="onScroll">
                <table
                  class="table table-bordered table-hover table-head"
                  style="
                    width: 100%;
                    border: 0 !important;
                    margin-bottom: 0;
                    font-size: 14px;
                    text-align: left;
                  "
                  border="1"
                  cellpadding="5"
                >
                  <thead>
                    <tr>
                      <th class="center" width="2%">SL</th>
                      <th class="center" width="35%">Machine</th>
                      <th class="center" v-if="fields.report_type == 'Machine'">
                        Item
                      </th>
                      <th class="center" v-if="fields.report_type == 'Machine'">
                        Unit
                      </th>
                      <th class="center" v-if="fields.report_type == 'Machine'">
                        Qty
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <template>
                      <template v-for="(machine, k) in resultData">
                        <tr
                          v-for="(item, index) in machine.items"
                          :key="machine.id"
                        >
                          <td
                            v-if="index == 0"
                            :rowspan="
                              machine.items.length == 0
                                ? 1
                                : machine.items.length
                            "
                          >
                            {{ k + 1 }}
                          </td>
                          <td
                            v-if="index == 0"
                            :rowspan="
                              machine.items.length == 0
                                ? 1
                                : machine.items.length
                            "
                            class="center"
                          >
                            {{ machine.machine_name }} -
                            {{ machine.machine_no }}
                          </td>
                          <td class="center">{{ item.item_name }}</td>
                          <td class="center">{{ item.uom_name }}</td>
                          <td class="center">{{ item.qty }}</td>
                        </tr>
                      </template>
                    </template>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End :: Machine Wise Consumption Report -->
    <!-- Start :: Item Wise Consumption Report -->
    <div v-else-if="fields.report_type === 'Item'">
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
        <div class="col-sm-12" id="printarea">
          <div class="panel">
            <div class="panel-body" id="report-section">
              <div class="headline">
                <div class="row">
                  <div class="col-sm-3" style="width: 25%; float: left">
                    <button
                      type="button"
                      class="btn btn-xs btn-primary hidden-print"
                      @click="printFunction()"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Print Report"
                      style="font-size: 14px"
                    >
                      <i class="las la-print"></i>
                    </button>
                    <a
                      :href="urldata"
                      target="_blank"
                      class="btn btn-xs btn-success hidden-print"
                      id="excel"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Excel Download"
                      ><i class="fa fa-file-excel-o"></i>
                    </a>
                  </div>
                  <div class="col-sm-6" style="width: 50%; float: left">
                    <h4
                      style="
                        margin: 4px 10px;
                        font-weight: bold;
                        text-align: center;
                        text-transform: capitalize;
                      "
                    >
                      {{ reportName }} Wise Consumption Report
                    </h4>
                    <h5
                      style="
                        text-align: center;
                        margin: 4px 10px;
                        font-weight: 500;
                      "
                    >
                      {{ fields.from_date }} To {{ fields.to_date }}
                    </h5>
                  </div>
                </div>
              </div>
              <br />
              <div class="report-section-fixed" v-on:scroll="onScroll">
                <table
                  class="table table-bordered table-hover table-head"
                  style="
                    width: 100%;
                    border: 0 !important;
                    margin-bottom: 0;
                    font-size: 14px;
                    text-align: left;
                  "
                  border="1"
                  cellpadding="5"
                >
                  <thead>
                    <tr>
                      <th class="center" width="2%">SL</th>
                      <th class="center">Item</th>
                      <th class="center" width="20%">UOM</th>
                      <th class="center" width="20%">Rate</th>
                      <th class="center" width="20%">Value</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(item, k) in resultData" :key="k">
                      <td class="center">{{ k + 1 }}</td>
                      <td class="center">{{ item.item_name }}</td>
                      <td class="center">{{ item.uom_name }}</td>
                      <td class="center">{{ item.item_price }}</td>
                      <td class="center">
                        {{ parseFloat(item.total_price).toFixed(2) }}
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
    <!-- End :: Item Wise Consumption Report -->
    <!-- Start :: Store Receive / Loan Receive Report -->
    <div
      v-else-if="
        fields.report_type === 'Receive' ||
        fields.report_type === 'Loan Receive'
      "
    >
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
        <div class="col-sm-12" id="printarea">
          <div class="panel">
            <div class="panel-body" id="report-section">
              <div class="headline">
                <div class="row">
                  <div class="col-sm-3" style="width: 25%; float: left">
                    <button
                      type="button"
                      class="btn btn-xs btn-primary hidden-print"
                      @click="printFunction()"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Print Report"
                      style="font-size: 14px"
                    >
                      <i class="las la-print"></i>
                    </button>
                    <a
                      :href="urldata"
                      target="_blank"
                      class="btn btn-xs btn-success hidden-print"
                      id="excel"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Excel Download"
                      ><i class="fa fa-file-excel-o"></i>
                    </a>
                  </div>
                  <div class="col-sm-6" style="width: 50%; float: left">
                    <h4
                      style="
                        margin: 4px 10px;
                        font-weight: bold;
                        text-align: center;
                        text-transform: capitalize;
                      "
                    >
                      Store {{ reportName }} Report
                    </h4>
                    <h5
                      style="
                        text-align: center;
                        margin: 4px 10px;
                        font-weight: 500;
                      "
                    >
                      {{ fields.from_date }} To {{ fields.to_date }}
                    </h5>
                  </div>
                </div>
              </div>
              <br />
              <div class="report-section-fixed" v-on:scroll="onScroll">
                <table
                  class="table table-bordered table-hover table-head"
                  style="
                    width: 100%;
                    border: 0 !important;
                    margin-bottom: 0;
                    font-size: 14px;
                    text-align: left;
                  "
                  border="1"
                  cellpadding="5"
                >
                  <thead>
                    <tr>
                      <th class="center" width="2%">SL</th>
                      <th class="center">Unit</th>
                      <th class="center" width="20%">Supplier</th>
                      <th class="center" width="20%">Invoice</th>
                      <th class="center" width="20%">Challan</th>
                      <th class="center" width="20%">GRN</th>
                      <th class="center" width="20%">Invoice Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(item, k) in resultData" :key="k">
                      <td class="center">{{ k + 1 }}</td>
                      <td class="center">{{ item.unit.hr_unit_short_name }}</td>
                      <td class="center">{{ item.supplier.sup_name }}</td>
                      <td class="center">{{ item.invoice_no }}</td>
                      <td class="center">{{ item.challan_no }}</td>
                      <td class="center">{{ item.grn_no }}</td>
                      <td class="center">{{ item.invoice_date }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End :: Store Receive / Loan Receive Report -->
    <!-- Start :: Store Issue / Loan Issue Report -->
    <div
      v-else-if="
        fields.report_type === 'Issue' || fields.report_type === 'Loan Issue'
      "
    >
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
        <div class="col-sm-12" id="printarea">
          <div class="panel">
            <div class="panel-body" id="report-section">
              <div class="headline">
                <div class="row">
                  <div class="col-sm-3" style="width: 25%; float: left">
                    <button
                      type="button"
                      class="btn btn-xs btn-primary hidden-print"
                      @click="printFunction()"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Print Report"
                      style="font-size: 14px"
                    >
                      <i class="las la-print"></i>
                    </button>
                    <a
                      :href="urldata"
                      target="_blank"
                      class="btn btn-xs btn-success hidden-print"
                      id="excel"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Excel Download"
                      ><i class="fa fa-file-excel-o"></i>
                    </a>
                  </div>
                  <div class="col-sm-6" style="width: 50%; float: left">
                    <h4
                      style="
                        margin: 4px 10px;
                        font-weight: bold;
                        text-align: center;
                        text-transform: capitalize;
                      "
                    >
                      Store {{ reportName }} Report
                    </h4>
                    <h5
                      style="
                        text-align: center;
                        margin: 4px 10px;
                        font-weight: 500;
                      "
                    >
                      {{ fields.from_date }} To {{ fields.to_date }}
                    </h5>
                  </div>
                </div>
              </div>
              <br />
              <div class="report-section-fixed" v-on:scroll="onScroll">
                <table
                  class="table table-bordered table-hover table-head"
                  style="
                    width: 100%;
                    border: 0 !important;
                    margin-bottom: 0;
                    font-size: 14px;
                    text-align: left;
                  "
                  border="1"
                  cellpadding="5"
                >
                  <thead>
                    <tr>
                      <th class="center" width="2%">SL</th>
                      <th class="center">Unit</th>
                      <th class="center" width="20%">Department</th>
                      <th class="center" width="20%">Issue No</th>
                      <th class="center" width="20%">Issue Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(item, k) in resultData" :key="k">
                      <td class="center">{{ k + 1 }}</td>
                      <td class="center">{{ item.unit.hr_unit_short_name }}</td>
                      <td class="center">
                        {{ item.department.hr_department_name }}
                      </td>
                      <td class="center">{{ item.issue_no }}</td>
                      <td class="center">{{ item.issue_date }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End :: Store Issue / Loan Issue Report -->
    <!-- Start :: Store Stock / Low Stock Report -->
    <div
      v-else-if="
        fields.report_type === 'Stock' || fields.report_type === 'Low Stock'
      "
    >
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
        <div class="col-sm-12" id="printarea">
          <div class="panel">
            <div class="panel-body" id="report-section">
              <div class="headline">
                <div class="row">
                  <div class="col-sm-3" style="width: 25%; float: left">
                    <button
                      type="button"
                      class="btn btn-xs btn-primary hidden-print"
                      @click="printFunction()"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Print Report"
                      style="font-size: 14px"
                    >
                      <i class="las la-print"></i>
                    </button>
                    <a
                      :href="urldata"
                      target="_blank"
                      class="btn btn-xs btn-success hidden-print"
                      id="excel"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Excel Download"
                      ><i class="fa fa-file-excel-o"></i>
                    </a>
                  </div>
                  <div class="col-sm-6" style="width: 50%; float: left">
                    <h4
                      style="
                        margin: 4px 10px;
                        font-weight: bold;
                        text-align: center;
                        text-transform: capitalize;
                      "
                    >
                      Store {{ reportName }} Report
                    </h4>
                    <h5
                      style="
                        text-align: center;
                        margin: 4px 10px;
                        font-weight: 500;
                      "
                    >
                      {{ fields.from_date }} To {{ fields.to_date }}
                    </h5>
                  </div>
                </div>
              </div>
              <br />
              <div class="report-section-fixed" v-on:scroll="onScroll">
                <table
                  class="table table-bordered table-hover table-head"
                  style="
                    width: 100%;
                    border: 0 !important;
                    margin-bottom: 0;
                    font-size: 14px;
                    text-align: left;
                  "
                  border="1"
                  cellpadding="5"
                >
                  <thead>
                    <tr>
                      <th class="center" width="2%">SL</th>
                      <th class="center">Item</th>
                      <th class="center" width="20%">Rack</th>
                      <th class="center" width="20%">Uom</th>
                      <th class="center" width="20%">Total Qty</th>
                      <th class="center" width="20%">Loan Qty</th>
                      <th class="center" width="20%">Unit Price</th>
                      <th class="center" width="20%">Stock Value</th>
                      <th class="center" width="20%">Loan Value</th>
                      <th class="center" width="20%">Total Value</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(item, k) in resultData" :key="k">
                      <td class="center">{{ k + 1 }}</td>
                      <td class="center">{{ item.item.item_name }}</td>
                      <td class="center">
                        <span>{{ item.rack_name }}</span>
                      </td>
                      <td class="center">{{ item.uom_name }}</td>
                      <td class="center bg-danger" v-if="item.total_qty < 10">
                        {{ item.total_qty }}
                      </td>
                      <td class="center" v-else>
                        {{ item.total_qty }}
                      </td>
                      <td class="center">{{ item.loan_qty }}</td>
                      <td class="center">{{ item.price }}</td>
                      <td class="center">
                        {{ parseFloat(item.total_qty * item.price).toFixed(2) }}
                      </td>
                      <td class="center">
                        {{ parseFloat(item.loan_qty * item.price).toFixed(2) }}
                      </td>
                      <td class="center">
                        {{
                          (
                            item.total_qty * item.price +
                            item.loan_qty * item.price
                          ).toFixed(2)
                        }}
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
    <!-- End :: Store Stock / Low Stock Report -->
    <!-- Start :: Loan Stock Report -->
    <div
      v-else-if="
        fields.report_type === 'Loan Stock' ||
        fields.report_type === 'Low Stock'
      "
    >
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
        <div class="col-sm-12" id="printarea">
          <div class="panel">
            <div class="panel-body" id="report-section">
              <div class="headline">
                <div class="row">
                  <div class="col-sm-3" style="width: 25%; float: left">
                    <button
                      type="button"
                      class="btn btn-xs btn-primary hidden-print"
                      @click="printFunction()"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Print Report"
                      style="font-size: 14px"
                    >
                      <i class="las la-print"></i>
                    </button>
                    <a
                      :href="urldata"
                      target="_blank"
                      class="btn btn-xs btn-success hidden-print"
                      id="excel"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Excel Download"
                      ><i class="fa fa-file-excel-o"></i>
                    </a>
                  </div>
                  <div class="col-sm-6" style="width: 50%; float: left">
                    <h4
                      style="
                        margin: 4px 10px;
                        font-weight: bold;
                        text-align: center;
                        text-transform: capitalize;
                      "
                    >
                      Store {{ reportName }} Report
                    </h4>
                    <h5
                      style="
                        text-align: center;
                        margin: 4px 10px;
                        font-weight: 500;
                      "
                    >
                      {{ fields.from_date }} To {{ fields.to_date }}
                    </h5>
                  </div>
                </div>
              </div>
              <br />
              <div class="report-section-fixed" v-on:scroll="onScroll">
                <table
                  class="table table-bordered table-hover table-head"
                  style="
                    width: 100%;
                    border: 0 !important;
                    margin-bottom: 0;
                    font-size: 14px;
                    text-align: left;
                  "
                  border="1"
                  cellpadding="5"
                >
                  <thead>
                    <tr>
                      <th class="center" width="2%">SL</th>
                      <th class="center">Company Name</th>
                      <th class="center" width="20%">Item</th>
                      <th class="center" width="20%">Advance Qty</th>
                      <th class="center" width="20%">Due Qty</th>
                      <th class="center" width="20%">Loan Qty</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(item, k) in resultData" :key="k">
                      <td class="center">{{ k + 1 }}</td>
                      <td class="center">{{ item.item_name }}</td>
                      <td class="center">{{ item.company.name }}</td>
                      <td class="center">{{ item.advance_qty }}</td>
                      <td class="center">{{ item.due_qty }}</td>
                      <td class="center">{{ item.loan_qty }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End :: Loan Stock Report -->
    <!-- Start :: Loan Stock Report -->
    <div v-else-if="fields.report_type === 'Item Expiry'">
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
        <div class="col-sm-12" id="printarea">
          <div class="panel">
            <div class="panel-body" id="report-section">
              <div class="headline">
                <div class="row">
                  <div class="col-sm-3" style="width: 25%; float: left">
                    <button
                      type="button"
                      class="btn btn-xs btn-primary hidden-print"
                      @click="printFunction()"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Print Report"
                      style="font-size: 14px"
                    >
                      <i class="las la-print"></i>
                    </button>
                    <a
                      :href="urldata"
                      target="_blank"
                      class="btn btn-xs btn-success hidden-print"
                      id="excel"
                      data-toggle="tooltip"
                      data-placement="top"
                      title=""
                      data-original-title="Excel Download"
                      ><i class="fa fa-file-excel-o"></i>
                    </a>
                  </div>
                  <div class="col-sm-6" style="width: 50%; float: left">
                    <h4
                      style="
                        margin: 4px 10px;
                        font-weight: bold;
                        text-align: center;
                        text-transform: capitalize;
                      "
                    >
                      Store {{ reportName }} Report
                    </h4>
                    <h5
                      style="
                        text-align: center;
                        margin: 4px 10px;
                        font-weight: 500;
                      "
                    >
                      {{ fields.from_date }} To {{ fields.to_date }}
                    </h5>
                  </div>
                </div>
              </div>
              <br />
              <div class="report-section-fixed" v-on:scroll="onScroll">
                <table
                  class="table table-bordered table-hover table-head"
                  style="
                    width: 100%;
                    border: 0 !important;
                    margin-bottom: 0;
                    font-size: 14px;
                    text-align: left;
                  "
                  border="1"
                  cellpadding="5"
                >
                  <thead>
                    <tr>
                      <th class="center" width="2%">SL</th>
                      <th class="center">Item Name</th>
                      <th class="center" width="20%">Expire Date</th>
                      <th class="center" width="20%">Receive Date</th>
                      <th class="center" width="20%">Invoice No</th>
                      <th class="center" width="20%">Rack</th>
                      <th class="center" width="20%">Remaining Qty</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(item, k) in resultData" :key="k">
                      <td class="center">{{ k + 1 }}</td>
                      <td class="center">{{ item.item_name }}</td>
                      <td class="center">{{ item.expire_date }}</td>
                      <td class="center">{{ item.receive.invoice_date }}</td>
                      <td class="center">{{ item.receive.invoice_no }}</td>
                      <td class="center">{{ item.rack_name }}</td>
                      <td class="center">{{ item.remaining_qty }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End :: Loan Stock Report -->
  </div>
</template>
<script>
import moment from "moment";

export default {
  name: "Adv-Filter-Report",
  data() {
    return {
      base_url: window.location.origin,
      loader: true,
      resultData: [],
      getData: [],
      counter: 1,
      sort: {
        field: "",
        format: "text",
        desc: false,
      },
      dataCount: 0,
      dataLimit: 100,
      clientHeight: 0,
      urldata: "",
    };
  },
  props: ["fields"],

  computed: {
    // columnSequence(){
    //     $('.app-loader').hide();
    //     return _.orderBy(this.fields.columns, 'sl', 'asc');
    // },
    // sortedData:function() {

    //     let self = this;
    //     let field = self.sort.field;
    //     if(field === 'designation'){
    //         field = 'grade_sequence';
    //     }else if(field === 'unit'){
    //         field = 'unit_sequence';
    //     }else if(field === 'service_length'){
    //         field = 'service_count';
    //     }
    //     $('.app-loader').hide();
    //     this.$nextTick(() => {
    //         $('[data-toggle="tooltip"]').tooltip()
    //     });
    //     try {
    //         let resultArray = $.map(self.resultData, function(value, index) { return [value]; });
    //         $('.app-loader').hide();
    //         return resultArray.sort((a,b) => {
    //             let modifier = 1;
    //             if(self.sort.desc) modifier = -1;
    //             if(self.sort.format === 'digit'){
    //                 if(self.sort.desc){
    //                     return a[field] - b[field];
    //                 }else{
    //                     return b[field] - a[field];
    //                 }

    //             }else{
    //                 if(a[field] < b[field]) return -1 * modifier;
    //                 if(a[field] > b[field]) return 1 * modifier;
    //                 return 0;
    //             }
    //         });

    //     } catch (error) {
    //         console.log(error)
    //     }
    // },
    reportName() {
      return this.fields.report_type.replace(/(?:_)/g, " ");
    },
  },

  methods: {
    reportPreview() {
      $("html, body").animate(
        {
          scrollTop: $("#report-section-container").offset().top,
        },
        2000
      );

      let self = this;
      self.fields.export = "";
      self.reportShow = true;
      self.loader = true;

      axios
        .get("/store/reports/builder/get-report", {
          params: self.fields,
        })

        .then((response) => {
          self.resultData = [];
          $(".app-loader").hide();
          // console.log(response.data.data.summery)
          if (response.data.type === "success") {
            setTimeout(function () {
              // self.resultData = response.data.data.slice(0, self.dataLimit);
              // console.log(response.data);
              var reportType = response.data.input.report_type;
              console.log(response.data.input.report_type);

              self.getData = response.data.data;
              if (reportType === "Item" || reportType === "Machine") {
                self.resultData = response.data.data.summery;
              } else {
                self.resultData = response.data.data;
              }

              self.urldata = response.data.url_data;
              console.log(self.urldata);
              console.log(self.resultData);

              self.loader = false;
              self.dataCount = self.dataLimit;
              // self.availableColumnChagne();
            }, 1000);
            setTimeout(() => $('[data-toggle="tooltip"]').tooltip(), 1500);
          } else {
            self.loader = false;
            $.notify(response.data.message, response.data.type);
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },
    // availableColumnChagne(){
    //     $('.app-loader').show();
    //     let self = this;
    //     var query = $.param(self.fields);
    //     self.urldata = '/hr/reports/employees-report?'+query+'&export=excel';
    // },
    // columnName(text){
    //     return text.name.replace(/(?:_)/g, ' ');
    // },
    // sortBy: function (field){
    //     if(this.fields.report_type === 'employee'){
    //         $('.app-loader').show();
    //         if(['designation', 'unit', 'salary', 'service_length'].includes(field)){
    //             this.sort.format = 'digit';
    //         }else{
    //             this.sort.format = 'text';
    //         }

    //         if(field == this.sort.field){
    //             this.sort.desc = !this.sort.desc
    //         }else{
    //             this.sort.field = field;
    //             this.sort.desc = true;
    //         }
    //     }
    // },
    onScroll: function (event) {
      // let content = event.target;
      // let st = content.scrollTop;
      // let sh = content.scrollHeight;
      // let ch = content.clientHeight;
      // let scrollHeight = Math.ceil(st + ch);
      // if(scrollHeight >= sh && scrollHeight > this.clientHeight){
      //     this.clientHeight = scrollHeight;
      //     this.infinityScroll();
      // }
    },

    infinityScroll() {
      // let self = this;
      // if(self.getData.data.length > self.dataCount){
      //     setTimeout(function(){
      //         let start = self.dataCount;
      //         let end = start + self.dataLimit;
      //         let data = self.getData.data.slice(start, end);
      //         self.resultData = self.resultData.concat(data);
      //         self.dataCount = self.resultData.length;
      //     }, 400);
      // }else{
      //     console.log('No data found!')
      // }
    },
    printFunction() {
      let printWindow = window.open("", "PRINT", "height=600,width=800");

      printWindow.document.write(
        "<html><head><title>" + document.title + "</title>"
      );
      printWindow.document.write("</head><body >");
      //   printWindow.document.write("<h1 style='text-align:center;'>" + document.title + "</h1>");
      // printWindow.document.write("<style>.row{border: 1px solid #dee2e6!important;}</style>");
      printWindow.document.write(
        document.getElementById("printarea").innerHTML
      );
      printWindow.document.write("</body></html>");

      printWindow.document.close(); // IE >= 10
      printWindow.focus(); //  IE >= 10*/

      printWindow.print();
      printWindow.close();

      return true;
    },
    getCount() {
      console.log((this.counter = this.counter + 1));
    },
  },
  mounted() {
    this.loader = true;
    this.reportPreview();
  },
};
</script>
<style scoped>
.custom-control-label {
  min-width: 45px;
}

.report-section-fixed {
  height: calc(100vh - 185px);
  padding-bottom: 10px;
  overflow: auto;
  top: 0;
}

#report-section table thead tr th {
  position: sticky;
  top: 0;
  border-bottom: 1px solid #ccc;
}
.custom-control {
  padding-top: 4px;
}

.table-warning {
  background-color: #fff271;
}
.table-danger {
  background-color: #ff7775;
}
.table-success {
  background-color: #4ac223;
}
@media print {
  .text-block {
    white-space: nowrap !important;
    width: 80px !important;
  }
}
.text-block {
  white-space: nowrap;
  width: 80px;
}
.text-block-extra {
  width: 200px;
}
</style>

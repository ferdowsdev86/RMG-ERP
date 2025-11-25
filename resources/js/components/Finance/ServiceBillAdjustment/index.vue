<template>
  <div class="row">
    <div class="col-sm-12">
      <div class="panel panel-info">
        <div class="panel-body">
          <div class="row">
            <div class="col-md-2 pb-0">
              <div class="form-group has-float-label" style="margin-bottom: 0px">
                <v-select
                  v-model="options.filter.bill_type_id"
                  :options="attributes.billType"
                  label="bill_type"
                  :reduce="(bill) => bill.id"
                  :id="'bill_type_id'"
                ></v-select>
                <label :for="'bill_type_id'">Bill Type</label>
              </div>
            </div>
            <div class="col-md-2 pb-0">
              <div class="form-group has-float-label" style="margin-bottom: 0px">
                <v-select
                  v-model="options.filter.unit_id"
                  multiple
                  :options="attributes.units"
                  label="hr_unit_short_name"
                  :reduce="(unit) => unit.hr_unit_id"
                  :id="'unit_id'"
                ></v-select>
                <label :for="'unit_id'">Unit</label>
              </div>
            </div>
            <div class="col-md-2 pb-0">
              <div class="form-group has-float-label" style="margin-bottom: 0px">
                <v-select
                  v-model="options.filter.supplier_index"
                  :options="supplier_list"
                  id="sup_group"
                  label="name"
                  :reduce="(sup) => sup.id"
                  placeholder="Select Please..."
                >
                </v-select>
                <label :for="'supplier_id'">Supplier</label>
              </div>
            </div>
            <div class="col-md-3 pb-0">
              <div class="form-group has-float-label" style="margin-bottom: 0px">
                <v-select
                  v-model="options.filter.department_id"
                  :options="attributes.departments"
                  label="hr_department_name"
                  :reduce="(department) => department.hr_department_id"
                  :id="'department_id'"
                ></v-select>
                <label :for="'department_id'">Department</label>
              </div>
            </div>
            <div class="col-md-3 pb-0">
              <div class="form-group has-float-label" style="margin-bottom: 0px">
                <v-select
                  v-model="options.filter.user_id"
                  :options="attributes.users"
                  label="name"
                  :reduce="(users) => users.id"
                  :id="'user_id'"
                ></v-select>
                <label :for="'user_id'">Employee</label>
              </div>
            </div>
            <div class="col-md-2 pb-0">
              <div class="form-group m-0 has-float-label select-search-group">
                <input
                  class="form-control"
                  id="invoice_no"
                  type="text"
                  v-model.lazy="options.filter.invoice_no"
                />
                <label for="invoice_no">Invoice No.</label>
              </div>
            </div>
            <div class="col-md-2 pb-0">
              <div class="form-group m-0 has-float-label select-search-group">
                <input
                  class="form-control text-right"
                  id="amount"
                  type="text"
                  v-model="options.filter.amount"
                />
                <label for="amount">Amount</label>
              </div>
            </div>
            <div class="col-md-2 pb-0">
              <div class="form-group has-float-label">
                <label for="min_amount">Amount</label>
                <div class="custom-input-div">
                  <div style="position: relative; margin-right: 5px">
                    <input
                      class="form-control text-right"
                      id="min_amount"
                      type="text"
                      min="1"
                      v-model.lazy="options.filter.min_amount"
                      style="height: 28px !important; margin-right: 5px; margin-top: 5px"
                    />
                    <span class="amount-head">Min</span>
                  </div>
                  <div style="position: relative">
                    <input
                      class="form-control text-right"
                      id="max_amount"
                      type="text"
                      min="1"
                      v-model.lazy="options.filter.max_amount"
                      style="height: 28px !important; margin-top: 5px"
                    />
                    <span class="amount-head">Max</span>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3 pb-0">
              <div class="form-group has-float-label">
                <label for="from_date">Date</label>
                <div class="custom-input-div">
                  <input
                    class="form-control float-right"
                    id="from_date"
                    type="date"
                    placeholder="Last Shipment Date From..."
                    v-model.lazy="options.filter.from_date"
                    style="height: 28px !important; margin-right: 5px; margin-top: 5px"
                  />
                  <input
                    class="form-control float-right"
                    id="to_date"
                    type="date"
                    placeholder="Last Shipment Date To..."
                    v-model.lazy="options.filter.to_date"
                    style="height: 28px !important; margin-top: 5px"
                  />
                </div>
              </div>
            </div>
            <div class="col-md-2 pb-0">
              <div class="form-group m-0 has-float-label select-search-group">
                <input
                  class=""
                  id="expense"
                  type="checkbox"
                  v-model="options.filter.expense"
                />
                <b>Show Direct Expense Bill</b>
              </div>
            </div>
          </div>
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

            <div class="col-sm-12 col-md-6 text-right">
              <button
                type="button"
                class="btn btn-sm btn-success mr-3 text-white"
                v-if="settlementIds.length"
                @click="settleBill()"
              >
                <i class="fa fa-check-circle"></i> Settle All
                <span class="badge badge-light">{{ settlementIds.length }}</span>
              </button>
              <button
                type="button"
                class="btn btn-sm btn-success mr-3 text-white"
                v-if="approvalData.ids.length"
                @click="changeApprovalStatus(1)"
              >
                <i class="fa fa-check-circle"></i> Approve All
                <span class="badge badge-light">{{ approvalData.ids.length }}</span>
              </button>
              <button
                type="button"
                class="btn btn-sm btn-danger text-white"
                v-if="approvalData.ids.length"
                @click="changeApprovalStatus(2)"
              >
                <i class="fa fa-times-circle"></i> Reject All
                <span class="badge badge-light">{{ approvalData.ids.length }}</span>
              </button>
              <!-- <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />

                            </div> -->
            </div>
          </div>
          <br />
          <template>
            <div class="row">
              <div class="col-sm-12 col-md-12">
                <div class="table-container">
                  <table class="table table-bordered table-sm" id="app-table">
                    <thead>
                      <tr>
                        <th
                          v-if="attributes.finance_reviewer || attributes.finance_admin"
                          class="text-center"
                        >
                          <div class="custom-control custom-checkbox">
                            <input
                              type="checkbox"
                              class="custom-control-input"
                              id="select_all"
                              v-model="selectAll"
                              @click="select_all()"
                            />
                            <label
                              class="custom-control-label font-weight-bold"
                              for="select_all"
                            ></label>
                          </div>
                        </th>
                        <th v-if="attributes.finance_user" class="text-center">
                          <div class="custom-control custom-checkbox">
                            <input
                              type="checkbox"
                              class="custom-control-input"
                              id="settle_select_all"
                              v-model="settleSelectAll"
                              @click="settle_select_all()"
                            />
                            <label
                              class="custom-control-label font-weight-bold"
                              for="settle_select_all"
                            ></label>
                          </div>
                        </th>
                        <th
                          class="text-center table-title"
                          v-for="(column, index) in options.columns"
                          v-if="column.isVisible"
                          :key="index"
                        >
                          {{ column.title }}

                          <template v-if="column.orderable">
                            <span
                              class="pull-right cursor-pointer"
                              v-if="
                                options.request.orderDir === 'asc' &&
                                options.request.orderBy === column.key
                              "
                              @click.prevent="orderable(column)"
                            >
                              &#8595;
                            </span>
                            <span
                              class="pull-right cursor-pointer"
                              v-else-if="
                                options.request.orderDir === 'desc' &&
                                options.request.orderBy === column.key
                              "
                              @click.prevent="orderable(column)"
                            >
                              &#8593;
                            </span>
                            <span
                              class="pull-right cursor-pointer"
                              v-else
                              @click.prevent="orderable(column)"
                            >
                              &#8593; &#8595;
                            </span>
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
                          v-if="attributes.finance_reviewer || attributes.finance_admin"
                          :key="row_index + '_checkbox'"
                          class="text-center"
                        >
                          <div class="custom-control custom-checkbox">
                            <input
                              type="checkbox"
                              class="custom-control-input"
                              :id="`select_all_${row.id}`"
                              @change="select_single_item()"
                              v-model="approvalData.ids"
                              :value="row.id"
                            />
                            <label
                              class="custom-control-label"
                              :for="`select_all_${row.id}`"
                            ></label>
                          </div>
                        </td>
                        <td
                          v-if="attributes.finance_user"
                          :key="row_index + '_checkbox1'"
                          class="text-center"
                        >
                          <div
                            class="custom-control custom-checkbox"
                            v-if="
                              parseInt(row.subject.supplier_id) > 0 &&
                              parseInt(row.subject.status) === 9 &&
                              parseInt(row.status) === 0
                            "
                          >
                            <input
                              type="checkbox"
                              class="custom-control-input"
                              :id="`settle_select_single_item_${row.id}`"
                              @change="settle_select_single_item()"
                              v-model="settlementIds"
                              :value="row.id"
                            />
                            <label
                              class="custom-control-label"
                              :for="`settle_select_single_item_${row.id}`"
                            ></label>
                          </div>
                          <div v-else>
                            <i
                              class="fa fa-window-close"
                              style="color: #ffabab; font-size: 15px"
                            ></i>
                          </div>
                        </td>
                        <td
                          :style="`text-align:${column.textAlign};white-space:${
                            ['action'].includes(column.type) ||
                            ['sent_date', 'approved_date'].includes(column.key)
                              ? 'nowrap'
                              : 'normal'
                          }`"
                          v-for="(column, column_index) in options.columns"
                          :key="column_index"
                        >
                          <template v-if="column.type === 'sl'">
                            {{ parseInt(options.meta.from) + (parseInt(row_index) + 1) }}
                          </template>
                          <template v-else-if="column.type === 'text'">
                            <template v-if="column.key === 'unit'">
                              {{ row.subject.unit.hr_unit_short_name }}
                            </template>
                            <template v-else-if="column.key === 'department'">
                              <!-- {{ row.subject.department.hr_department_name }}<br> -->
                              {{
                                row.subject.costcenter
                                  ? row.subject.costcenter.name
                                  : row.subject.department.hr_department_name
                              }}
                            </template>
                            <template v-else-if="column.key === 'bill_type'">
                              {{
                                row.subject.bill.bill_type +
                                (row.subject.tr_bill_type !== null
                                  ? " (" + row.subject.tr_bill_type?.name + ")"
                                  : "")
                              }}
                            </template>
                            <template v-else-if="column.key === 'invoice_no'">
                              {{ row.subject.invoice_no }}
                            </template>
                            <template v-else-if="column.key === 'amount'">
                              <span v-if="parseInt(row.status) === 0">
                                {{
                                  row.subject.currency_data.currency_symbol +
                                  " " +
                                  new Intl.NumberFormat("en-IN", {
                                    minimumFractionDigits: 2,
                                  }).format(row.subject.amount - row.subject.total_paid)
                                }}
                              </span>
                              <span v-else>
                                {{
                                  row.subject.currency_data.currency_symbol +
                                  " " +
                                  new Intl.NumberFormat("en-IN", {
                                    minimumFractionDigits: 2,
                                  }).format(row.subject.amount)
                                }}
                              </span>
                            </template>
                            <template v-else-if="column.key === 'sent_by'">
                              <span
                                v-html="
                                  `${row.subject.author?.name}<br>(${row.subject.author?.associate_id})`
                                "
                              ></span>
                            </template>
                            <template v-else-if="column.key === 'supplier'">
                              <template v-if="parseInt(row.subject.supplier_id) > 0">
                                <span
                                  v-if="
                                    row.subject.supplier_type.replace(/\\/g, '-') ==
                                    'App-Models-Merch-Supplier'
                                  "
                                  >{{ row.subject.supplier?.sup_name }}</span
                                >
                                <span
                                  v-else-if="
                                    row.subject.supplier_type.replace(/\\/g, '-') ==
                                    'App-Models-Transport-TrSupplier'
                                  "
                                  >{{ row.subject.supplier?.name }}</span
                                >
                                <span
                                  v-else-if="
                                    row.subject.supplier_type.replace(/\\/g, '-') ==
                                    'App-Models-Transport-TrVehicle'
                                  "
                                  >{{ row.subject.supplier?.vehicle_no }}</span
                                >
                                <span
                                  v-else-if="
                                    row.subject.supplier_type.replace(/\\/g, '-') ==
                                    'App-Models-Commercial-Setup-ShippingCompany'
                                  "
                                  >{{ row.subject.supplier?.ship_company_name }}</span
                                >
                                <span
                                  v-else-if="
                                    row.subject.supplier_type.replace(/\\/g, '-') ==
                                    'App-Models-Commercial-Setup-ExportForwarder'
                                  "
                                  >{{ row.subject.supplier?.name }}</span
                                >
                                <span
                                  v-else-if="
                                    row.subject.supplier_type.replace(/\\/g, '-') ==
                                    'App-Models-Commercial-Setup-InsuranceCompanyName'
                                  "
                                  >{{ row.subject.supplier?.company_name }}</span
                                >
                                <span
                                  v-else-if="
                                    row.subject.supplier_type.replace(/\\/g, '-') ==
                                    'App-Models-Commercial-Setup-CnfAgent'
                                  "
                                  >{{ row.subject.supplier?.agent_name }}</span
                                >
                                <span
                                  v-else-if="
                                    row.subject.supplier_type.replace(/\\/g, '-') ==
                                    'App-Models-PmsModels-Suppliers'
                                  "
                                  >{{ row.subject.supplier?.name }}</span
                                >
                              </template>
                              <template v-else>
                                <span class="text-danger font-weight-bold">
                                  {{
                                    row.subject.supplier_name
                                      ? row.subject.supplier_name
                                      : "Non Supplier"
                                  }}
                                </span>
                              </template>
                              <span v-if="row.subject.vehicle_no"
                                ><br />({{ row.subject.vehicle_no.vehicle_no }})</span
                              >
                            </template>
                            <template v-else-if="column.key === 'bill_date'">
                              {{ dateFormat(row.subject.bill_of_date) }}
                            </template>
                            <template v-else-if="column.key === 'created_at'">
                              {{ dateFormat(row.subject.created_at) }}
                            </template>
                            <template v-else-if="column.key === 'approved_by'">
                              <template v-if="attributes.finance_admin">
                                <template v-if="row.creator !== null">
                                  <span
                                    v-html="
                                      `${row.creator?.name}<br>(${row.creator?.associate_id})`
                                    "
                                  ></span>
                                </template>
                              </template>
                              <template v-else-if="attributes.finance_reviewer">
                                <template v-if="row.creator !== null">
                                  <span
                                    v-html="
                                      `${row.creator?.name}<br>(${row.creator?.associate_id})`
                                    "
                                  ></span>
                                </template>
                              </template>

                              <template v-else-if="attributes.finance_user">
                                <template v-if="row.creator !== null">
                                  <span
                                    v-html="
                                      `${row.creator?.name}<br>(${row.creator?.associate_id})`
                                    "
                                  ></span>
                                </template>
                              </template>
                            </template>
                            <template v-else-if="column.key === 'approved_date'">
                              <template v-if="attributes.finance_admin">
                                {{ row.created_at ? dateFormat(row.created_at) : "" }}
                              </template>
                              <template v-else-if="attributes.finance_reviewer">
                                {{ row.created_at ? dateFormat(row.created_at) : "" }}
                              </template>

                              <template v-else-if="attributes.finance_user">
                                {{ row.created_at ? dateFormat(row.created_at) : "" }}
                              </template>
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
                            <template v-if="attributes.finance_admin">
                              <a
                                v-if="parseInt(row.status) === 0"
                                class="btn btn-xs btn-primary text-white"
                                @click="
                                  confirmBillRecieve(
                                    row,
                                    options.responseData.indexOf(row)
                                  )
                                "
                                ><i class="fa fa-paper-plane-o bigger-120"></i
                              ></a>
                              <a
                                v-if="parseInt(row.status) === 1"
                                class="btn btn-xs btn-success text-white"
                                ><i class="fa fa-check-circle-o bigger-120"></i
                              ></a>
                              <a
                                v-if="parseInt(row.status) === 2"
                                class="btn btn-xs btn-danger text-white"
                                ><i class="fa fa-times-circle-o bigger-120"></i
                              ></a>
                            </template>
                            <template v-else-if="attributes.finance_reviewer">
                              <a
                                v-if="parseInt(row.status) === 0"
                                class="btn btn-xs btn-primary text-white"
                                @click="
                                  confirmBillRecieve(
                                    row,
                                    options.responseData.indexOf(row)
                                  )
                                "
                                ><i class="fa fa-paper-plane-o bigger-120"></i
                              ></a>
                              <a
                                v-if="parseInt(row.status) === 1"
                                class="btn btn-xs btn-success text-white"
                                ><i class="fa fa-check-circle-o bigger-120"></i
                              ></a>
                              <a
                                v-if="parseInt(row.status) === 2"
                                class="btn btn-xs btn-danger text-white"
                                ><i class="fa fa-times-circle-o bigger-120"></i
                              ></a>
                            </template>
                            <template v-else-if="attributes.finance_user">
                              <a
                                v-if="parseInt(row.status) === 0"
                                class="btn btn-xs btn-primary text-white"
                                @click="
                                  confirmBillRecieve(
                                    row,
                                    options.responseData.indexOf(row)
                                  )
                                "
                                ><i class="fa fa-paper-plane-o bigger-120"></i
                              ></a>
                              <a
                                v-if="parseInt(row.status) === 1"
                                class="btn btn-xs btn-success text-white"
                                ><i class="fa fa-check-circle-o bigger-120"></i
                              ></a>
                            </template>
                            <a
                              @click="
                                viewBillRecieve(row, options.responseData.indexOf(row))
                              "
                              class="btn btn-xs text-white article-update btn-info"
                              ><i class="ace-icon fa fa-eye bigger-120"></i
                            ></a>
                            <a
                              v-if="row.subject.file_path"
                              type="button"
                              class="btn btn-xs text-white article-update btn-success hidden-print"
                              target="_blank"
                              :href="
                                row.subject.file_path
                                  ? '/accounting/billReceive/zipDownload/' +
                                    row.subject.id
                                  : '#'
                              "
                            >
                              <i class="ace-icon fa fa-download bigger-120"></i>
                            </a>
                            <a
                              v-else
                              type="button"
                              class="btn btn-xs text-white article-update btn-secondary hidden-print"
                              disabled
                              ><i class="ace-icon fa fa-download bigger-120"></i
                            ></a>
                            <a
                              type="button"
                              class="btn btn-xs text-white btn-warning"
                              @click="journalView(row)"
                              ><i class="fa fa-file-o bigger-120"></i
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
                  </table>
                </div>
              </div>
            </div>

            <div class="row row-pagination pt-3" v-if="options.loader === false">
              <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                <nav aria-label="Page navigation example">
                  <ul class="pagination justify-content-end">
                    <li
                      class="page-item"
                      :class="options.meta.current_page === 1 ? 'disabled' : ''"
                    >
                      <a
                        class="page-link"
                        @click.prevent="getListData(options.links.first)"
                      >
                        <i class="las la-angle-double-left"></i> First
                      </a>
                    </li>
                    <li
                      class="page-item"
                      :class="options.meta.current_page === 1 ? 'disabled' : ''"
                    >
                      <a
                        class="page-link"
                        @click.prevent="getListData(options.links.prev)"
                        title="Previous"
                      >
                        <i class="las la-angle-left"></i>
                      </a>
                    </li>

                    <template
                      v-for="(pagination, pagination_index) in options.links
                        .pagination_links"
                    >
                      <li
                        class="page-item"
                        :class="[
                          pagination.active === true
                            ? 'active'
                            : pagination.url === null
                            ? 'disabled'
                            : '',
                        ]"
                      >
                        <a class="page-link" @click.prevent="getListData(pagination.url)">
                          {{ pagination.label }}
                        </a>
                      </li>
                    </template>

                    <li
                      class="page-item"
                      :class="
                        options.meta.last_page === options.meta.current_page
                          ? 'disabled'
                          : ''
                      "
                    >
                      <a
                        class="page-link"
                        title="Next"
                        @click.prevent="getListData(options.links.next)"
                      >
                        <i class="las la-angle-right"></i>
                      </a>
                    </li>
                    <li
                      class="page-item"
                      :class="
                        options.meta.last_page === options.meta.current_page
                          ? 'disabled'
                          : ''
                      "
                    >
                      <a
                        class="page-link"
                        @click.prevent="getListData(options.links.last)"
                      >
                        Last <i class="las la-angle-double-right"></i>
                      </a>
                    </li>
                  </ul>
                </nav>
              </div>
            </div>
          </template>
        </div>
      </div>
    </div>

    <!--Start::Multiple Supplier Bill Settlement Modal-->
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
          <div class="modal-header py-0">
            <div class="col-md-5 d-flex">
              <a
                class="view prev_btn-job text-white"
                @click="dialog = false"
                title="Hide Modal"
              >
                <i class="las la-chevron-left"></i>
              </a>
              <h5
                class="modal-title right-modal-title text-center capitalize"
                id="modal-title-right"
              >
                Supplier Payment
              </h5>
            </div>
            <div class="col-md-7 text-right">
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
                class="btn btn-sm btn-primary text-white"
                @click="save()"
                :disabled="btnDisable"
              >
                <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i>
                <i v-else class="fa fa-save"></i>Save
              </button>
            </div>
          </div>
          <div class="modal-body" style="padding: 0px 15px">
            <div class="container-fluid pt-3" style="padding-bottom: 100px">
              <div class="row">
                <div class="col-3">
                  <div
                    class="form-group has-float-label has-required mb-0"
                    style="margin-bottom: 0px"
                  >
                    <input
                      type="text"
                      class="form-control"
                      id="unit_name"
                      :value="inputFields.unit_name"
                      readonly
                    />
                    <label :for="'unit_name'">Unit</label>
                  </div>
                </div>
                <div class="col-3">
                  <div
                    class="form-group has-float-label has-required mb-0"
                    style="margin-bottom: 0px"
                  >
                    <input
                      type="text"
                      class="form-control"
                      id="unit_name"
                      :value="inputFields.supplier"
                      readonly
                    />
                    <label :for="'unit_name'">Supplier</label>
                  </div>
                </div>
                <div class="col-3">
                  <div
                    class="form-group has-float-label has-required mb-0"
                    style="margin-bottom: 0px"
                  >
                    <v-select
                      v-model="inputFields.payment_method"
                      :options="payments_types.filter((item) => item.value !== 3)"
                      label="key"
                      id="payment_method"
                      :reduce="(pm) => pm.value"
                      placeholder="Select Please..."
                    />
                    <label :for="'payment_method'">Payment Method</label>
                  </div>
                </div>
                <div
                  class="col-3"
                  v-if="[5, 6].includes(parseInt(inputFields.payment_method))"
                >
                  <div class="form-group has-float-label mb-0">
                    <input
                      type="date"
                      v-model="inputFields.payment_date"
                      class="form-control"
                      id="payment_date"
                    />
                    <label for="payment_date">Payment Date</label>
                  </div>
                </div>
                <div
                  class="col-3"
                  v-if="[2, 4, 5, 6].includes(parseInt(inputFields.payment_method))"
                >
                  <div
                    class="form-group has-float-label has-required mb-0"
                    style="margin-bottom: 0px"
                  >
                    <v-select
                      v-model="inputFields.bank_id"
                      @input="setBankLedger()"
                      :options="attributes.banks"
                      label="bank"
                      id="bank_id"
                      :reduce="(bank) => bank.id"
                      placeholder="Select Please..."
                    />
                    <label for="bank_id">Bank</label>
                    <!-- .filter(item => parseInt(item.unit_id) === parseInt(inputFields.unit_id)) -->
                  </div>
                  <label class="font-weight-bold mb-0" v-html="cheque_number"></label>
                </div>
                <template v-if="[2, 4].includes(parseInt(inputFields.payment_method))">
                  <div class="col-2">
                    <div class="form-group has-float-label has-required mb-0">
                      <v-select
                        v-model="inputFields.cheque_type"
                        :options="cheque_types"
                        label="key"
                        :reduce="(t) => t.value"
                        placeholder="Select Please..."
                      ></v-select>
                      <label for="cheque_type">Cheque Type</label>
                    </div>
                  </div>
                  <div class="col-3">
                    <div class="form-group has-float-label mb-0">
                      <input
                        type="text"
                        v-model="inputFields.beneficiary"
                        class="form-control"
                        placeholder="Beneficiary"
                        id="mb_beneficiary"
                      />
                      <label for="mb_beneficiary">Beneficiary</label>
                    </div>
                  </div>
                  <div class="col-3">
                    <div class="form-group has-float-label mb-0">
                      <input
                        type="text"
                        v-model="inputFields.existing_cheque"
                        class="form-control"
                        placeholder="Existing Cheque"
                        id="mb_existing_cheque"
                      />
                      <label for="mb_existing_cheque">Existing Cheque</label>
                    </div>
                  </div>
                </template>
              </div>
              <div class="row mb-3">
                <div class="col-12">
                  <div class="form-group has-float-label mb-0">
                    <input
                      type="text"
                      v-model="inputFields.remarks"
                      class="form-control"
                      id="remarks"
                    />
                    <label for="remarks">Remarks</label>
                  </div>
                </div>
              </div>
              <div class="row">
                <div
                  class="col-md-12 table-responsive mt-0 pt-0"
                  style="max-height: 500px; overflow: scroll"
                >
                  <table class="table table-sm table-bordered" style="width: 100%">
                    <thead>
                      <tr class="sticky-head">
                        <th class="text-center">SL</th>
                        <th class="text-center">Bill Type</th>
                        <th class="text-center">Invoice No.</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">
                          Bill Amount
                          {{
                            inputFields.bills.length > 0
                              ? "(" + inputFields.bills[0].currency + ")"
                              : null
                          }}
                        </th>
                        <th class="text-center">
                          Vat Amount
                          {{
                            inputFields.bills.length > 0
                              ? "(" + inputFields.bills[0].currency + ")"
                              : null
                          }}
                        </th>
                        <th class="text-center">Tax (%)</th>
                        <th class="text-center">
                          Tax Amount
                          {{
                            inputFields.bills.length > 0
                              ? "(" + inputFields.bills[0].currency + ")"
                              : null
                          }}
                        </th>
                        <th class="text-center">
                          Paid Amount
                          {{
                            inputFields.bills.length > 0
                              ? "(" + inputFields.bills[0].currency + ")"
                              : null
                          }}
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="inputFields.bills.length > 0">
                        <tr v-for="(bill, i) in inputFields.bills" :key="i">
                          <td class="text-center">{{ i + 1 }}</td>
                          <td class="text-center" style="white-space: nowrap">
                            {{ bill.bill_type }}
                          </td>
                          <td class="text-center" style="white-space: nowrap">
                            {{ bill.invoice_no }}
                          </td>
                          <td class="text-center" style="white-space: nowrap">
                            {{ dateFormat(bill.invoice_date) }}
                          </td>
                          <td class="text-right">{{ bill.bill_amount }}</td>
                          <td class="text-right">
                            <input
                              v-if="parseInt(bill.compliance_status) === 1"
                              v-model="bill.vat_amount"
                              type="number"
                              class="form-control text-right"
                              readonly
                              disabled
                            />
                            <input
                              v-else
                              type="number"
                              @input="billRowCalculation(bill)"
                              v-model="bill.vat_amount"
                              class="form-control text-right"
                              :id="`vat_amount${i}`"
                              min="0"
                            />
                          </td>
                          <td class="text-right">
                            <input
                              v-if="parseInt(bill.compliance_status) === 1"
                              v-model="bill.tax_pct"
                              type="number"
                              class="form-control text-right"
                              readonly
                              disabled
                            />
                            <input
                              v-else
                              type="number"
                              @input="billRowTaxCalculation(bill)"
                              v-model="bill.tax_pct"
                              class="form-control text-right"
                              :id="`tax_pct${i}`"
                              min="0"
                            />
                          </td>
                          <td class="text-right">
                            <input
                              v-if="parseInt(bill.compliance_status) === 1"
                              v-model="bill.tax_amount"
                              type="number"
                              class="form-control text-right"
                              readonly
                              disabled
                            />
                            <input
                              v-else
                              type="number"
                              @input="billRowCalculation(bill)"
                              v-model="bill.tax_amount"
                              class="form-control text-right"
                              :id="`tax_amount${i}`"
                              min="0"
                            />
                          </td>
                          <td class="text-right">
                            <input
                              type="number"
                              @input="calculateAllBillSum()"
                              v-model="bill.paid_amount"
                              class="form-control text-right"
                              :id="`paid_amount${i}`"
                              min="1"
                            />
                          </td>
                        </tr>

                        <template
                          v-if="[4, 6].includes(parseInt(inputFields.payment_method))"
                        >
                          <tr class="sticky-head2">
                            <td colspan="4" class="text-right"><b>Total</b></td>
                            <td class="text-right">
                              <b>{{ inputFields.total_bill_amount }}</b>
                            </td>
                            <td class="text-right">
                              <b>{{ inputFields.total_vat_amount }}</b>
                            </td>
                            <td></td>
                            <td class="text-right">
                              <b>{{ inputFields.total_tax_amount }}</b>
                            </td>
                            <td class="text-right">
                              <b>{{ inputFields.total_paid_amount }}</b>
                            </td>
                          </tr>
                          <tr class="sticky-head3">
                            <td colspan="8" class="text-right"><b>Cash Amount</b></td>
                            <td class="text-right">
                              <input
                                type="number"
                                @input="calculateCashBankAmount(1)"
                                v-model="inputFields.total_cash_amount"
                                class="form-control text-right"
                                min="1"
                              />
                            </td>
                          </tr>
                          <tr class="sticky-head4">
                            <td colspan="8" class="text-right"><b>Bank Amount</b></td>
                            <td class="text-right">
                              <input
                                type="number"
                                @input="calculateCashBankAmount(2)"
                                v-model="inputFields.total_bank_amount"
                                class="form-control text-right"
                                min="1"
                              />
                            </td>
                          </tr>
                        </template>
                        <template v-else>
                          <tr class="sticky-head5">
                            <td colspan="4" class="text-right"><b>Total</b></td>
                            <td class="text-right">
                              <b>{{ inputFields.total_bill_amount }}</b>
                            </td>
                            <td class="text-right">
                              <b>{{ inputFields.total_vat_amount }}</b>
                            </td>
                            <td></td>
                            <td class="text-right">
                              <b>{{ inputFields.total_tax_amount }}</b>
                            </td>
                            <td class="text-right">
                              <b>{{ inputFields.total_paid_amount }}</b>
                            </td>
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
    </div>
    <!--End::Multiple Supplier Bill Settlement Modal-->

    <!-- Start :: confirm Dialog Modal -->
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
          <div class="modal-header">
            <h4 class="modal-title text-primary">Finance Bill Recieve</h4>
          </div>
          <form id="sampleModal">
            <div class="modal-body" style="padding: 0px 15px">
              <div class="container">
                <div class="row">
                  <template
                    v-if="attributes.finance_admin || attributes.finance_reviewer"
                  >
                    <div class="col-3 text-right">
                      <b>Finance Bill &nbsp;&nbsp;: </b>
                    </div>
                    <div class="col-2 text-right mx-0 px-0">
                      <b class="text-success">Approve</b>
                    </div>

                    <div class="col-1 mt-1 ml-1">
                      <input
                        type="checkbox"
                        id="passCheckbox"
                        @input="selectBillStatus(1, $event)"
                      />
                    </div>

                    <div class="col-1 text-right mx-0 px-0">
                      <b class="text-danger">Reject</b>
                    </div>

                    <div class="col-1 mt-1">
                      <input
                        id="failCheckbox"
                        type="checkbox"
                        @input="selectBillStatus(2, $event)"
                      />
                    </div>
                  </template>
                  <template v-if="attributes.finance_user">
                    <div
                      class="col-lg-12 pt-2 pb-0"
                      v-if="fieldsConfirm.bill_receive_type != '22'"
                    >
                      <label class="font-weight-bold" for="vat_amount_check"
                        ><input
                          type="checkbox"
                          name="vat_amount_check"
                          id="vat_amount_check"
                          @change="calculateTotalBill"
                          v-model="vat_apply_checked"
                        />
                        VAT</label
                      >
                      <label class="font-weight-bold" for="tax_amount_check"
                        ><input
                          type="checkbox"
                          name="tax_amount_check"
                          id="tax_amount_check"
                          @change="calculateTotalBill"
                          v-model="tax_apply_checked"
                        />
                        TAX</label
                      >
                    </div>
                    <div class="col-12 pb-0">
                      <!-- <div v-if="selected_supplier_id > 0 || selected_bill_type == 47 || selected_bill_type == 118" class="form-group has-float-label has-required" style="margin-bottom: 0px;"> -->
                      <div
                        class="form-group has-float-label has-required"
                        style="margin-bottom: 0px"
                      >
                        <v-select
                          v-model="fieldsConfirm.payment_method"
                          @input="
                            fieldsConfirm.payment_method === 3
                              ? getIOUList()
                              : resetIOUData()
                          "
                          :options="payments_types"
                          label="key"
                          id="payment_method"
                          :reduce="(pm) => pm.value"
                          placeholder="Select Please..."
                        />
                        <label :for="'payment_method'">Payment Method</label>
                      </div>
                      <!-- <div v-else class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fieldsConfirm.payment_method" @input="fieldsConfirm.payment_method === 3 ? getIOUList() : resetIOUData()"
                                                            :options="payments_types2" label="key" id="payment_method" :reduce="(pm) => pm.value"
                                                            placeholder="Select Please..."/>
                                                <label :for="'payment_method'">Payment Method</label>
                                            </div> -->
                    </div>
                    <div
                      class="col-12 pb-0"
                      v-if="[5, 6].includes(parseInt(fieldsConfirm.payment_method))"
                    >
                      <div class="form-group has-float-label mb-0">
                        <input
                          type="date"
                          v-model="fieldsConfirm.payment_date"
                          class="form-control"
                          id="payment_date2"
                        />
                        <label for="payment_date2">Payment Date</label>
                      </div>
                    </div>
                    <div
                      class="col-12 pb-0"
                      v-if="
                        selected_bill_type == 47 ||
                        selected_bill_type == 118 ||
                        selected_bill_type == 137
                      "
                    >
                      <div
                        class="form-group has-float-label has-required"
                        style="margin-bottom: 0px"
                      >
                        <div class="form-group has-float-label">
                          <div
                            class="form-group has-float-label has-required select-search-group"
                          >
                            <v-select
                              v-model="fieldsConfirm.employee_id"
                              label="associate_id"
                              :filterable="false"
                              :options="associates"
                              @search="onSearch"
                              id="associate"
                              placeholder="Type to search..."
                            >
                              <template slot="no-options">type to search ..</template>
                              <template slot="option" slot-scope="option">
                                <div class="d-center">
                                  {{ option.associate_name }}
                                </div>
                              </template>
                              <template slot="selected-option" slot-scope="option">
                                <div class="selected d-center">
                                  {{ option.associate_name }}
                                </div>
                              </template>
                            </v-select>
                            <label for="associate"> Associate's ID </label>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12" v-if="ledger_selection">
                      <div class="form-group has-float-label">
                        <v-select
                          v-model="fieldsConfirm.coa_id"
                          :options="Object.values(attributes.chart_of_accounts)"
                          label="value"
                          :reduce="(acc) => acc.id"
                          placeholder="Select Account..."
                        >
                        </v-select>
                        <label for="coa_id">Debit Ledger Head</label>
                      </div>
                    </div>
                    <div
                      class="col-12 pb-0"
                      v-if="
                        parseFloat(fieldsConfirm.payment_method) == 2 ||
                        parseFloat(fieldsConfirm.payment_method) == 4 ||
                        parseFloat(fieldsConfirm.payment_method) == 5 ||
                        parseFloat(fieldsConfirm.payment_method) == 6
                      "
                    >
                      <div
                        class="form-group has-float-label has-required"
                        style="margin-bottom: 0px"
                      >
                        <v-select
                          @input="calculateTotalBill"
                          v-model="fieldsConfirm.bank_id"
                          :options="attributes.banks"
                          label="bank"
                          id="bank_id"
                          :reduce="(bank) => bank.id"
                          placeholder="Select Please..."
                        />
                        <label for="bank_id">Bank</label>
                        <!-- .filter(item => parseInt(item.unit_id) === parseInt(fieldsConfirm.unit_id)) -->
                      </div>
                      <label class="font-weight-bold mb-0" v-html="cheque_number"></label>
                    </div>

                    <!-- <div class="col-12" v-if="parseFloat(fieldsConfirm.payment_method) == 1 || parseFloat(fieldsConfirm.payment_method) == 4 || parseFloat(fieldsConfirm.payment_method) == 6">
                                            <div class="form-group has-float-label has-required mb-0">
                                                <select class="form-control" v-model="fieldsConfirm.cash_ledger" placeholder="Select Please..." id="cash_ledger" style="line-height: 25px;">
                                                    <option value="">Select Cash Ledger</option>
                                                    <optgroup v-for="(option, k) in attributes.cash_ledgers" :key="k" v-bind:label="option.name">
                                                        <option v-for="(cl_val, kk) in option.coas" :key="kk" :value="cl_val.id">
                                                            [{{ cl_val.code }}] {{ cl_val.name }}
                                                        </option>
                                                    </optgroup>
                                                </select>
                                                <label for="cash_ledger">Cash Ledger</label>
                                            </div>
                                        </div> -->
                    <template
                      v-if="[2, 4].includes(parseInt(fieldsConfirm.payment_method))"
                    >
                      <div class="col-12 pb-0">
                        <div class="form-group has-float-label mb-0">
                          <v-select
                            v-model="fieldsConfirm.cheque_type"
                            :options="cheque_types"
                            label="key"
                            :reduce="(t) => t.value"
                            placeholder="Select Please..."
                          ></v-select>
                          <label for="cheque_type">Cheque Type</label>
                        </div>
                      </div>
                      <div class="col-12 pb-0">
                        <div class="form-group has-float-label mb-0">
                          <input
                            type="text"
                            v-model="fieldsConfirm.beneficiary"
                            class="form-control"
                            placeholder="Beneficiary"
                            id="sb_beneficiary"
                          />
                          <label for="sb_beneficiary">Beneficiary</label>
                        </div>
                      </div>
                      <div class="col-12 pb-0">
                        <div class="form-group has-float-label mb-0">
                          <input
                            type="text"
                            v-model="fieldsConfirm.existing_cheque"
                            class="form-control"
                            placeholder="Existing Cheque"
                            id="existing_cheque"
                          />
                          <label for="existing_cheque">Existing Cheque</label>
                        </div>
                      </div>
                    </template>

                    <template v-if="fieldsConfirm.payment_method === 3">
                      <div class="col-12 pb-0">
                        <div class="form-group has-float-label has-required">
                          <label for="iou_manual">IOU Adjustment Type</label>
                          <div
                            style="
                              padding: 5px 10px;
                              border: 1px solid #ced4da;
                              border-radius: 5px;
                              display: flex;
                            "
                          >
                            <input
                              type="radio"
                              name="iou_manual_auto"
                              id="iou_manual"
                              @change="getIOUList"
                              v-model="fieldsConfirm.iou_adjust"
                              value="2"
                              :checked="parseInt(fieldsConfirm.iou_adjust) === 2"
                            />&nbsp;Manually
                            <input
                              type="radio"
                              name="iou_manual_auto"
                              class="ml-3"
                              id="iou_auto"
                              @change="getIOUList"
                              v-model="fieldsConfirm.iou_adjust"
                              value="1"
                              :checked="parseInt(fieldsConfirm.iou_adjust) === 1"
                            />&nbsp;Automatically
                          </div>
                        </div>
                      </div>
                      <div
                        class="col-12 pb-0"
                        v-if="parseInt(fieldsConfirm.iou_adjust) === 2"
                      >
                        <div
                          class="form-group has-float-label has-required"
                          style="margin-bottom: 0px"
                        >
                          <v-select
                            v-model="fieldsConfirm.iou_id"
                            @input="setIOUData"
                            :options="iou_list"
                            label="iou_code"
                            id="iou_id"
                            :reduce="(iou) => iou.id"
                            placeholder="Select Please..."
                          />
                          <label :for="'iou_id'">IOU</label>
                        </div>
                      </div>
                    </template>

                    <div class="col-md-12 pb-0">
                      <table class="table table-bordered table-sm mb-0">
                        <tbody>
                          <tr>
                            <td class="text-right" style="width: 50%">
                              <b>Bill Amount</b>
                            </td>
                            <td class="text-right" style="width: 50%">
                              <div style="display: flex; align-items: center">
                                <b class="mr-3">{{
                                  fieldsConfirm.currency.currency_name
                                }}</b>
                                <input
                                  type="number"
                                  class="form-control text-right"
                                  v-model="fieldsConfirm.amount"
                                  min="0"
                                  disabled
                                />
                              </div>
                            </td>
                          </tr>
                          <!-- <tr v-if="parseFloat(fieldsConfirm.total_iou_amount) > 0">
                                                        <td class="text-right"><b>Adjustment Amount</b></td>
                                                        <td class="text-right"><b>{{ fieldsConfirm.currency.currency_name }} {{ new Intl.NumberFormat('en-IN').format(parseFloat(fieldsConfirm.amount) > parseFloat(fieldsConfirm.total_iou_amount) ? parseFloat(fieldsConfirm.total_iou_amount) : parseFloat(fieldsConfirm.amount)) }}</b></td>
                                                    </tr> -->
                          <tr v-show="vat_apply_checked">
                            <td class="text-right font-weight-bold">VAT (Amount)</td>
                            <td>
                              <div style="display: flex; align-items: center">
                                <b class="mr-3">{{
                                  fieldsConfirm.currency.currency_name
                                }}</b>
                                <input
                                  type="number"
                                  @input="calculateTotalBill"
                                  class="form-control text-right"
                                  placeholder="VAT"
                                  v-model="fieldsConfirm.vat_amount"
                                  v-if="this.fieldsConfirm.compliance_status === 1"
                                  :disabled="true"
                                />
                                <input
                                  v-else
                                  type="number"
                                  @input="calculateTotalBill"
                                  class="form-control text-right"
                                  placeholder="VAT"
                                  v-model="fieldsConfirm.vat_amount"
                                />
                              </div>
                            </td>
                          </tr>
                          <tr v-show="tax_apply_checked">
                            <td class="text-right font-weight-bold">TAX (%)</td>
                            <td>
                              <div style="display: flex; align-items: center">
                                <b class="mr-3">{{
                                  fieldsConfirm.currency.currency_name
                                }}</b>
                                <input
                                  type="number"
                                  class="form-control text-right"
                                  placeholder="TAX"
                                  v-model="fieldsConfirm.tax_percentage"
                                  v-if="this.fieldsConfirm.compliance_status === 1"
                                  :disabled="true"
                                />
                                <input
                                  v-else
                                  type="number"
                                  @input="getTaxPercentage"
                                  class="form-control text-right"
                                  placeholder="TAX"
                                  v-model="fieldsConfirm.tax_percentage"
                                />
                              </div>
                            </td>
                          </tr>
                          <tr v-show="tax_apply_checked">
                            <!-- v-if="fieldsConfirm.tax_percentage" -->
                            <td class="text-right font-weight-bold">TAX (Amount)</td>
                            <td>
                              <div style="display: flex; align-items: center">
                                <b class="mr-3">{{
                                  fieldsConfirm.currency.currency_name
                                }}</b>
                                <input
                                  type="number"
                                  @input="getTaxAmount"
                                  class="form-control text-right"
                                  placeholder="TAX Amount"
                                  v-model="fieldsConfirm.tax_amount"
                                  v-if="this.fieldsConfirm.compliance_status === 1"
                                  :disabled="true"
                                />
                                <input
                                  v-else
                                  type="number"
                                  @input="getTaxAmount"
                                  class="form-control text-right"
                                  placeholder="TAX Amount"
                                  v-model="fieldsConfirm.tax_amount"
                                />
                              </div>
                            </td>
                          </tr>

                          <tr
                            v-if="
                              fieldsConfirm.payment_method &&
                              parseInt(fieldsConfirm.payment_method) !== 1
                            "
                          >
                            <td class="text-right font-weight-bold">Paid Against Bill</td>
                            <td>
                              <div style="display: flex; align-items: center">
                                <b class="mr-3">{{
                                  fieldsConfirm.currency.currency_name
                                }}</b>
                                <input
                                  type="number"
                                  class="form-control text-right"
                                  placeholder="Paid"
                                  v-model="fieldsConfirm.amount_paid"
                                  disabled
                                />
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>

                    <div class="col-md-12 pb-0 mt-2">
                      <fieldset
                        class="p-2 aliceblue radius-5 border-1"
                        v-if="parseFloat(fieldsConfirm.total_iou_amount) >= 0"
                      >
                        <legend>IOU Adjustment</legend>
                        <div class="row align-items-center">
                          <div class="col-lg-8 py-1 font-weight-bold text-right">
                            IOU Amount
                          </div>
                          <div class="col-lg-4 py-1">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text bg-transparent">
                                  {{ fieldsConfirm.currency.currency_name }}
                                </div>
                                <input
                                  type="number"
                                  class="form-control bg-transparent px-0 border-0 text-right"
                                  v-model="fieldsConfirm.total_iou_amount"
                                  min="0"
                                  disabled
                                />
                              </div>
                            </div>
                          </div>
                        </div>
                        <div
                          class="row align-items-center mt-0"
                          v-if="parseFloat(fieldsConfirm.payable_amount) >= 0"
                        >
                          <div class="col-lg-8 font-weight-bold text-right">
                            Cash Payment
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text bg-transparent">
                                  {{ fieldsConfirm.currency.currency_name }}
                                </div>
                                <input
                                  type="number"
                                  class="form-control px-0 text-right"
                                  v-model="fieldsConfirm.payable_amount"
                                  min="0"
                                  disabled
                                />
                              </div>
                            </div>
                          </div>
                        </div>
                        <div
                          class="row align-items-center mt-0"
                          v-if="parseFloat(fieldsConfirm.receivable_amount) >= 0"
                        >
                          <div class="col-lg-8 font-weight-bold text-right">
                            Cash Receive
                          </div>
                          <div class="col-lg-4">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text bg-transparent">
                                  {{ fieldsConfirm.currency.currency_name }}
                                </div>
                                <input
                                  type="number"
                                  class="form-control px-0 bg-white text-right"
                                  min="0"
                                  @input="calculateTotalBill"
                                  v-model="fieldsConfirm.receive_amount"
                                />
                              </div>
                            </div>
                          </div>
                        </div>
                        <div
                          class="row align-items-center mt-0"
                          v-if="
                            parseFloat(fieldsConfirm.receivable_amount) >= 0 ||
                            parseFloat(fieldsConfirm.payable_amount) >= 0
                          "
                        >
                          <div class="col-lg-8 py-1 font-weight-bold text-right">
                            IOU Balance
                            <span v-html="fieldsConfirm.iou_balance_narration"></span>
                          </div>
                          <div class="col-lg-4 py-1">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text bg-transparent">
                                  {{ fieldsConfirm.currency.currency_name }}
                                </div>
                                <input
                                  type="number"
                                  class="form-control bg-transparent px-0 border-0 text-right"
                                  v-model="fieldsConfirm.iou_balance"
                                  min="0"
                                  disabled
                                />
                                <input
                                  type="hidden"
                                  class="form-control bg-transparent px-0 border-0 text-right"
                                  v-model="fieldsConfirm.receivable_amount"
                                  min="0"
                                  disabled
                                />
                              </div>
                            </div>
                          </div>
                        </div>
                      </fieldset>
                      <fieldset
                        class="p-2 aliceblue radius-5 border-1"
                        v-if="
                          parseFloat(fieldsConfirm.payment_method) == 1 ||
                          parseFloat(fieldsConfirm.payment_method) == 2 ||
                          parseFloat(fieldsConfirm.payment_method) == 4 ||
                          parseFloat(fieldsConfirm.payment_method) == 5 ||
                          parseFloat(fieldsConfirm.payment_method) == 6
                        "
                      >
                        <legend class="mb-0">Adjustment</legend>
                        <div
                          class="row align-items-center mt-0"
                          v-if="
                            parseFloat(fieldsConfirm.payment_method) == 1 ||
                            parseFloat(fieldsConfirm.payment_method) == 4 ||
                            parseFloat(fieldsConfirm.payment_method) == 6
                          "
                        >
                          <div class="col-lg-6 pt-0 font-weight-bold text-right">
                            Cash Payment
                          </div>
                          <div class="col-lg-6 pt-0">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text bg-transparent">
                                  {{ fieldsConfirm.currency.currency_name }}
                                </div>
                                <input
                                  type="number"
                                  class="form-control px-0 bg-white text-right"
                                  v-model="fieldsConfirm.payable_amount"
                                  min="0"
                                />
                              </div>
                            </div>
                          </div>
                        </div>

                        <div
                          class="row align-items-center mt-1"
                          v-if="
                            parseFloat(fieldsConfirm.payment_method) == 2 ||
                            parseFloat(fieldsConfirm.payment_method) == 4 ||
                            parseFloat(fieldsConfirm.payment_method) == 5 ||
                            parseFloat(fieldsConfirm.payment_method) == 6
                          "
                        >
                          <div class="col-lg-6 pt-0 font-weight-bold text-right">
                            Cheque Payment
                          </div>
                          <div class="col-lg-6 pt-0">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <div class="input-group-text bg-transparent">
                                  {{ fieldsConfirm.currency.currency_name }}
                                </div>
                                <input
                                  type="number"
                                  class="form-control px-0 bg-white text-right"
                                  v-model="fieldsConfirm.cheque_amount"
                                  min="0"
                                />
                              </div>
                            </div>
                          </div>
                        </div>
                      </fieldset>
                    </div>
                  </template>

                  <template
                    v-if="
                      attributes.finance_user && cnf_charges != null && cnf_charges > 0
                    "
                  >
                    <hr />
                    <div style="width: 113px; margin: 10px auto 0px">
                      <!-- <legend>C&F Charges:</legend> -->
                      <h4 style="font-weight: 700" class="text-center">C&F Charges</h4>
                    </div>

                    <div class="col-12">
                      <div
                        class="form-group has-float-label has-required"
                        style="margin-bottom: 0px"
                      >
                        <v-select
                          v-model="fieldsConfirm.cnf_payment_method"
                          :options="payments_types"
                          label="key"
                          id="cnf_payment_method"
                          :reduce="(pm) => pm.value"
                          placeholder="Select Please..."
                          disabled
                        />
                        <label :for="'cnf_payment_method'">Payment Method</label>
                      </div>
                    </div>
                    <div class="col-12">
                      <div
                        class="form-group has-float-label has-required"
                        style="margin-bottom: 0px"
                      >
                        <v-select
                          @input="calculateTotalBill"
                          v-model="fieldsConfirm.cnf_bank_id"
                          :options="attributes.banks"
                          label="bank"
                          id="cnf_bank_id"
                          :reduce="(bank) => bank.id"
                          placeholder="Select Please..."
                        />
                        <label for="cnf_bank_id">Bank</label>
                        <!-- .filter(item => parseInt(item.unit_id) === parseInt(fieldsConfirm.unit_id)) -->
                      </div>
                    </div>

                    <div class="col-md-12 pb-0">
                      <table class="table table-bordered table-sm mb-0">
                        <tbody>
                          <tr>
                            <td class="text-right" style="width: 50%">
                              <b>Charge Amount</b>
                            </td>
                            <td class="text-right" style="width: 50%">
                              <div style="display: flex; align-items: center">
                                <b class="mr-3">{{
                                  fieldsConfirm.currency.currency_name
                                }}</b>
                                <input
                                  type="number"
                                  class="form-control text-right"
                                  v-model="fieldsConfirm.cnf_charges"
                                  min="0"
                                  disabled
                                />
                              </div>
                            </td>
                          </tr>
                          <!-- <tr v-if="parseFloat(fieldsConfirm.total_iou_amount) > 0">
                                                        <td class="text-right"><b>Adjustment Amount</b></td>
                                                        <td class="text-right"><b>{{ fieldsConfirm.currency.currency_name }} {{ new Intl.NumberFormat('en-IN').format(parseFloat(fieldsConfirm.amount) > parseFloat(fieldsConfirm.total_iou_amount) ? parseFloat(fieldsConfirm.total_iou_amount) : parseFloat(fieldsConfirm.amount)) }}</b></td>
                                                    </tr> -->

                          <tr>
                            <td class="text-right font-weight-bold">Paid Against Bill</td>
                            <td>
                              <div style="display: flex; align-items: center">
                                <b class="mr-3">{{
                                  fieldsConfirm.currency.currency_name
                                }}</b>
                                <input
                                  type="number"
                                  class="form-control text-right"
                                  placeholder="Paid"
                                  v-model="fieldsConfirm.cnf_amount_paid"
                                  disabled
                                />
                              </div>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </template>

                  <div class="col-12 mt-2">
                    <div class="form-group has-float-label mb-0">
                      <textarea
                        class="form-control"
                        rows="2"
                        v-model="fieldsConfirm.comment"
                        id="comment"
                      ></textarea>
                      <label for="comment">Comment</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer text-right">
              <button
                type="button"
                data-toggle="tooltip"
                data-dismiss="modal"
                data-placement="top"
                title=""
                data-original-title="Back"
                class="btn btn-danger btn-sm text-white"
                @click="closeButton"
              >
                <i class="fa fa-times"></i>Close
              </button>
              <template v-if="attributes.finance_admin || attributes.finance_reviewer">
                <button
                  type="button"
                  :disabled="btnDisable"
                  v-if="confirmButton"
                  data-toggle="tooltip"
                  data-dismiss="modal"
                  data-placement="top"
                  title=""
                  data-original-title="Back"
                  class="btn btn-success btn-sm text-white"
                  @click="statusChange"
                >
                  <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i
                  ><i v-else class="las la-check"></i>Confirm
                </button>
              </template>
              <template v-else>
                <button
                  type="button"
                  v-if="fieldsConfirm.payment_method"
                  data-toggle="tooltip"
                  data-dismiss="modal"
                  data-placement="top"
                  title=""
                  data-original-title="Back"
                  class="btn btn-success btn-sm text-white"
                  @click="statusChange"
                  :disabled="btnDisable"
                >
                  <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i
                  ><i v-else class="fa fa-save"></i>Save
                </button>
              </template>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- End :: confirm Dialog Modal -->

    <!-- Start :: All Approval/Reject Modal -->
    <div
      id="splTrack-modal"
      v-if="approvalStatusChangeModal"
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
          <div class="modal-body" style="padding: 0px 15px">
            <div class="container">
              <div class="row">
                <div class="col-12 text-center">
                  <h4 class="m-0 text-dark font-weight-bold">
                    Are you sure to {{ approvalData.status == 1 ? "approve" : "reject" }}
                    {{ approvalData.ids.length }} bills?
                  </h4>
                  <h5 class="text-dark font-weight-bold">
                    You won't be able to revert this!
                  </h5>
                </div>
                <div class="col-12" v-if="approvalData.status == 2">
                  <div class="form-group has-float-label" style="margin-bottom: 0px">
                    <textarea
                      class="form-control"
                      rows="2"
                      v-model="approvalData.comment"
                      id="comment"
                    ></textarea>
                    <label for="comment">Comment</label>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer d-flex justify-content-between">
            <button
              type="button"
              class="btn btn-danger btn-sm text-white"
              @click="approvalStatusChangeModal = false"
            >
              <i class="fa fa-times"></i> Close
            </button>
            <button
              type="button"
              data-toggle="tooltip"
              data-dismiss="modal"
              data-placement="top"
              title=""
              data-original-title="Back"
              class="btn btn-success btn-sm text-white"
              :disabled="approvalStatusBtnDisable"
              @click="changeSelectedBillApprovalStatus"
            >
              <i v-if="approvalStatusBtnLoader" class="fa fa-spinner fa-spin"></i
              ><i v-else class="las la-check"></i> Yes, Proceed
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- End :: All Approval/Reject Modal -->

    <!-- Start :: Expense Dialog Modal -->
    <div
      id="splTrack-modal"
      v-if="expenseDialog"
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
      <div role="document" class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title text-primary">Edit</h4>
          </div>
          <form id="sampleModal">
            <div class="modal-body" style="padding: 0px 15px">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <div
                      class="form-group has-float-label has-required"
                      style="margin-bottom: 0px"
                    >
                      <v-select
                        v-model="fieldsConfirm.expense_head"
                        :options="attributes.accountHead"
                        label="head_name"
                        :reduce="(account_head) => account_head.head_code"
                        placeholder="Choose Head Code..."
                      ></v-select>
                      <label :for="'expense-head'">Expense Head</label>
                    </div>
                  </div>
                  <div class="col-12">
                    <div
                      class="form-group has-float-label has-required"
                      style="margin-bottom: 0px"
                    >
                      <v-select
                        v-model="fieldsConfirm.cost_center"
                        :options="attributes.department"
                        label="hr_department_name"
                        :reduce="
                          (hr_department_name) => hr_department_name.hr_department_id
                        "
                        placeholder="Choose Department..."
                      ></v-select>
                      <label :for="'cost-center'">Cost Center</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer text-right">
              <a
                data-toggle="tooltip"
                data-dismiss="modal"
                data-placement="top"
                title=""
                data-original-title="Back"
                class="btn btn-success btn-sm"
                @click="expenseCostChange"
                >Confirm</a
              >

              <a
                data-toggle="tooltip"
                data-dismiss="modal"
                data-placement="top"
                title=""
                data-original-title="Back"
                class="btn btn-danger btn-sm"
                @click="closeButton"
                >Close</a
              >
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- End :: Expense Dialog Modal -->

    <!-- Start :: View Dialog Modal -->
    <div
      id="splTrack-modal"
      v-if="viewDialog"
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
            <h4 class="modal-title text-primary">
              {{ viewData.invoice_no }} - Bill Details
            </h4>
          </div>
          <form id="sampleModal">
            <div class="modal-body" style="padding: 0px 15px">
              <div class="container">
                <table class="table table-bordered table-sm">
                  <tbody>
                    <tr>
                      <td><b>Bill Type</b></td>
                      <td>
                        {{
                          viewData.bill.bill_type +
                          (viewData.tr_bill_type !== null
                            ? " (" + viewData.tr_bill_type?.name + ")"
                            : "")
                        }}
                      </td>
                      <td><b>Supplier Invoice No</b></td>
                      <td>{{ viewData.invoice_no }}</td>
                      <td><b>Supplier Invoice Date</b></td>
                      <td>{{ dateFormat(viewData.bill_of_date) }}</td>
                    </tr>
                    <tr>
                      <td><b>Supplier</b></td>
                      <td>
                        <span
                          v-if="
                            viewData.supplier_type.replace(/\\/g, '-') ==
                            'App-Models-Merch-Supplier'
                          "
                          >{{ viewData.supplier?.sup_name }}</span
                        >
                        <span
                          v-else-if="
                            viewData.supplier_type.replace(/\\/g, '-') ==
                            'App-Models-Transport-TrSupplier'
                          "
                          >{{ viewData.supplier?.name }}</span
                        >
                        <span
                          v-else-if="
                            viewData.supplier_type.replace(/\\/g, '-') ==
                            'App-Models-Transport-TrVehicle'
                          "
                          >{{ viewData.supplier?.vehicle_no }}</span
                        >
                        <span
                          v-else-if="
                            viewData.supplier_type.replace(/\\/g, '-') ==
                            'App-Models-Commercial-Setup-ShippingCompany'
                          "
                          >{{ viewData.supplier?.ship_company_name }}</span
                        >
                        <span
                          v-else-if="
                            viewData.supplier_type.replace(/\\/g, '-') ==
                            'App-Models-Commercial-Setup-ExportForwarder'
                          "
                          >{{ viewData.supplier?.name }}</span
                        >
                        <span
                          v-else-if="
                            viewData.supplier_type.replace(/\\/g, '-') ==
                            'App-Models-Commercial-Setup-InsuranceCompanyName'
                          "
                          >{{ viewData.supplier?.company_name }}</span
                        >
                        <span
                          v-else-if="
                            viewData.supplier_type.replace(/\\/g, '-') ==
                            'App-Models-Commercial-Setup-CnfAgent'
                          "
                          >{{ viewData.supplier?.agent_name }}</span
                        >
                        <span
                          v-else-if="
                            viewData.supplier_type.replace(/\\/g, '-') ==
                            'App-Models-PmsModels-Suppliers'
                          "
                          >{{ viewData.supplier?.name }}</span
                        >
                        <span v-else>{{ viewData.supplier_name }}</span>
                      </td>
                      <td><b>Amount</b></td>
                      <td>
                        {{ viewData.currency_data.currency_name }}
                        {{ new Intl.NumberFormat("en-IN").format(viewData.amount) }}
                      </td>
                      <td><b>Unit</b></td>
                      <td>{{ viewData.unit.hr_unit_name }}</td>
                    </tr>
                    <tr>
                      <td><b>Bill Submitted By</b></td>
                      <td>{{ viewData.submitted_by.name }}</td>
                      <td><b>Submission Date</b></td>
                      <td>{{ dateFormat(viewData.created_at) }}</td>
                      <td colspan="2"></td>
                    </tr>
                    <tr>
                      <td><b>IOU Adjustment</b></td>
                      <td>
                        <span v-if="viewData.iou_adjustment == 1">Yes</span>
                        <span v-else>No</span>
                      </td>
                      <td colspan="4"></td>
                    </tr>
                  </tbody>
                </table>
                <template v-if="parseInt(viewData.bill_receive_type) === 115">
                  <table class="table table-bordered table-sm" style="width: 100%">
                    <tbody>
                      <tr>
                        <td><b>Contract No.</b></td>
                        <td>{{ viewData.billData.contract_no }}</td>
                        <td><b>Type</b></td>
                        <td>
                          {{ viewData.billData.type === 1 ? "Official" : "Unofficial" }}
                        </td>
                        <td><b>Contract Date</b></td>
                        <td>{{ dateFormat(viewData.billData.contract_date) }}</td>
                        <td><b>Expiry Date</b></td>
                        <td>
                          {{
                            viewData.billData.expiry_date
                              ? dateFormat(viewData.billData.expiry_date)
                              : null
                          }}
                        </td>
                      </tr>
                      <tr v-if="viewData.billData.type === 2">
                        <td v-if="viewData.billData.type === 2"><b>Line</b></td>
                        <td v-if="viewData.billData.type === 2">
                          {{
                            Object.values($parent.attributes.unit_wise_lines).find(
                              (line) =>
                                parseInt(line.hr_line_id) === parseInt(item.hr_line_id)
                            ).hr_line_name
                          }}
                        </td>
                        <td colspan="6"></td>
                      </tr>
                    </tbody>
                  </table>
                  <table class="table table-bordered table-sm" style="width: 100%">
                    <thead>
                      <tr>
                        <th class="text-center">SL</th>
                        <th class="text-center">Buyer</th>
                        <th class="text-center">Style</th>
                        <th class="text-center">Order</th>
                        <th class="text-center">Delivery Date</th>
                        <th class="text-center">Order Qty</th>
                        <th class="text-center">Rcvd. Qty</th>
                        <th class="text-center">CM</th>
                        <th class="text-center">Value ($)</th>
                        <th class="text-center">Bill Value ($)</th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="viewData.billData.order_list.length > 0">
                        <tr v-for="(data, i) in viewData.billData.order_list" :key="i">
                          <td class="text-center">{{ i + 1 }}</td>
                          <td class="text-center">{{ data.b_shortname }}</td>
                          <td class="text-center">{{ data.stl_no }}</td>
                          <td class="text-center">{{ data.order_code }}</td>
                          <td class="text-center" style="white-space: nowrap">
                            {{ dateFormat(data.order_delivery_date) }}
                          </td>
                          <td class="text-center">{{ data.order_qty }}</td>
                          <td class="text-center">{{ data.received_qty }}</td>
                          <td class="text-center">{{ data.order_cm }}</td>
                          <td class="text-right">{{ numberFormat(data.value, 2) }}</td>
                          <td class="text-right">
                            {{ numberFormat(parseFloat(data.received_value || 0), 2) }}
                          </td>
                        </tr>
                        <tr>
                          <td colspan="5" style="text-align: right"><b>Total</b></td>
                          <td style="text-align: center">
                            <b>{{ numberFormat(viewData.billData.total_qty, 0) }}</b>
                          </td>
                          <td style="text-align: center">
                            <b>{{
                              numberFormat(
                                parseFloat(viewData.billData.total_rcvd_qty || 0),
                                0
                              )
                            }}</b>
                          </td>
                          <td style="text-align: center">
                            <b>{{ numberFormat(viewData.billData.total_cm, 4) }}</b>
                          </td>
                          <td style="text-align: right">
                            <b>{{ numberFormat(viewData.billData.total_value, 2) }}</b>
                          </td>
                          <td style="text-align: right">
                            <b>{{
                              numberFormat(
                                parseFloat(viewData.billData.total_rcvd_value || 0),
                                2
                              )
                            }}</b>
                          </td>
                        </tr>
                      </template>
                    </tbody>
                  </table>
                </template>
                <table class="table table-bordered table-sm">
                  <tbody>
                    <template v-if="viewData.com_invoice.length > 0">
                      <tr>
                        <th class="text-center">
                          {{
                            parseInt(viewData.bill.section_type) === 1
                              ? "BL No"
                              : "Commercial Invoice"
                          }}
                        </th>
                        <th
                          class="text-center"
                          v-if="
                            viewData.com_invoice.filter((item) => item.bill_no !== null)
                              .length > 0
                          "
                        >
                          Bill No
                        </th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Amount (BDT)</th>
                        <th class="text-center">Rate</th>
                        <th class="text-center">Amount (USD)</th>
                      </tr>
                      <tr
                        v-for="(invoiceInformation, i) in viewData.com_invoice"
                        :key="i"
                      >
                        <td class="text-center">{{ invoiceInformation.invoice_no }}</td>
                        <td
                          class="text-center"
                          v-if="
                            viewData.com_invoice.filter((item) => item.bill_no !== null)
                              .length > 0
                          "
                        >
                          {{ invoiceInformation.bill_no }}
                        </td>
                        <td class="text-center">{{ invoiceInformation.invoice_date }}</td>
                        <td class="text-right">{{ invoiceInformation.amount }}</td>
                        <td class="text-right">{{ invoiceInformation.rate }}</td>
                        <td class="text-right">{{ invoiceInformation.dollar_amount }}</td>
                      </tr>
                      <tr>
                        <td
                          :colspan="
                            viewData.com_invoice.filter((item) => item.bill_no !== null)
                              .length > 0
                              ? 3
                              : 2
                          "
                          class="text-right"
                        >
                          <b>Total</b>
                        </td>
                        <td class="text-right">
                          <b>{{ viewData.amount }}</b>
                        </td>
                        <td></td>
                        <td class="text-right">
                          <b>{{ viewData.dollar_amount }}</b>
                        </td>
                      </tr>
                    </template>
                    <template v-if="viewData.invoice.length > 0">
                      <tr>
                        <th class="text-center">Description</th>
                        <th class="text-center">Amount</th>
                      </tr>
                      <tr v-for="(invoiceInformation, i) in viewData.invoice" :key="i">
                        <td class="text-center">{{ invoiceInformation.description }}</td>
                        <td class="text-center">{{ invoiceInformation.amount }}</td>
                      </tr>
                    </template>
                    <tr>
                      <td colspan="2"><b>Remarks : </b> {{ viewData.remarks }}</td>
                    </tr>
                    <tr v-if="viewData.bill_receive_file.length > 0">
                      <td colspan="2">
                        <b>Files : </b>
                        <li v-for="(file, i) in viewData.bill_receive_file" :key="i">
                          <a
                            :href="`/${file.file_path}`"
                            class="link-success"
                            target="_blank"
                            >{{ file.file_name }}</a
                          >
                          <br />
                        </li>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="modal-footer text-right">
              <a
                data-toggle="tooltip"
                data-dismiss="modal"
                data-placement="top"
                title=""
                data-original-title="Back"
                class="btn btn-danger btn-sm"
                @click="viewDialog = false"
                >Close</a
              >
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- End :: Add  View Dialog Modal -->
    <InsuranceSubmissionReport
      v-if="insuranceView"
      :item="viewData"
      @hideModal="insuranceView = false"
    />
    <CNFChargeExportReport
      v-if="CNFChargeExportView"
      :item="viewData"
      @hideModal="CNFChargeExportView = false"
    />
    <CNFChargeImportReport
      v-if="CNFChargeImportView"
      :item="viewData"
      @hideModal="CNFChargeImportView = false"
    />
    <Journal
      v-if="journalModal"
      :item="viewData"
      :units="attributes.units"
      @hideModal="journalModal = false"
    />
    <PaymentJournal
      v-if="paymentJournalModal"
      :item="journal_data"
      :vat_tax="vat_tax_journal_data"
      :entry_ids="entry_ids"
      @hideModal="paymentJournalModal = false"
    />
  </div>
</template>
<script>
import InsuranceSubmissionReport from "./../../Bill-Booking/InsuranceSubmissionReport.vue";
import CNFChargeExportReport from "./../../Bill-Booking/CNFChargeExportReport.vue";
import CNFChargeImportReport from "./../../Bill-Booking/CNFChargeImportReport.vue";
import PaymentJournal from "./../../Bill-Booking/PaymentJournal.vue";
import Journal from "./../../Bill-Booking/Journal.vue";
export default {
  name: "ServiceBillAdjustment",
  components: {
    InsuranceSubmissionReport,
    CNFChargeExportReport,
    CNFChargeImportReport,
    Journal,
    PaymentJournal,
  },
  data() {
    return {
      vat_apply_checked: false,
      tax_apply_checked: false,
      confirmButton: false,
      commentBox: false,
      expenseDialog: false,
      reportDialog: false,
      confirmDialog: false,
      btnLoader: false,
      btnDisable: false,
      insuranceView: false,
      CNFChargeImportView: false,
      CNFChargeExportView: false,
      journalModal: false,
      paymentJournalModal: false,
      url: window.location.origin,
      loading: true,
      ledger_selection: false,
      journal_data: {},
      vat_tax_journal_data: {},
      entry_ids: [],
      journalModal: false,
      totalDesserts: 0,
      cheque_number: "",
      options: {},
      iou_list: [],
      associates: [],
      billRecieveDialog: false,
      amount: null,
      dialogDelete: false,
      viewDialog: false,
      dialogView: true,
      dialog: false,
      payments_types: [
        { key: "Cash", value: 1 },
        { key: "Bank", value: 2 },
        { key: "IOU Adjustment", value: 3 },
        { key: "Cash & Bank", value: 4 },
        { key: "TT/RTGS", value: 5 },
        { key: "TT/RTGS/CASH", value: 6 },
      ],
      payments_types2: [
        { key: "Cash", value: 1 },
        { key: "IOU Adjustment", value: 3 },
      ],
      selected_supplier_id: "",
      selected_bill_type: "",
      modalType: "Add",
      modalTitle: "",
      fields: {
        invoice: "",
        bill_receive_type: "",
        amount: "",
        remarks: "",
        truck_no: [],
        truck: "",
        cheque_number: "",
      },
      fieldsEdit: {
        invoice: "",
        bill_receive_type: "",
        amount: "",
        remarks: "",
        truck_no: "",
        truck: "",
      },
      cheque_types: [
        { key: "Cash", value: "cash" },
        { key: "A/C Payee", value: "cheque" },
      ],
      selectAll: false,
      settleSelectAll: false,
      approvalStatusBtnDisable: false,
      approvalStatusBtnLoader: false,
      approvalStatusChangeModal: false,
      settlementIds: [],
      approvalData: {
        ids: [],
        status: "",
        comment: "",
      },
      fieldsConfirm: {
        id: "",
        receive_status: "",
        status: "",
        expense_head: "",
        cost_center: "",
        bank_id: "",
        //cash_ledger:'',
        coa_id: "",
        bill_receive_type: "",
        payment_method: "",
        iou_id: "",
        payable_amount: "",
        cheque_amount: "",
        receivable_amount: "",
        total_iou_amount: "",
        currency: "",
        amount: 0,
        created_by: "",
        comment: "",
        unit_id: "",
        iou_adjust: "",
        iou_manual_auto: "",
        vat_amount: "",
        tax_percentage: "",
        tax_amount: 0,
        total_auto_iou_amount: 0,
        iou_ids: [],
        amount_paid: 0,
        receive_amount: 0,
        iou_balance_narration: "",
        iou_balance: 0,
        cheque_type: "",
        cnf_payment_method: 2,
        cnf_bank_id: null,
        cnf_charges: null,
        cnf_amount_paid: null,
        employee_id: "",
        random_code: this.attributes.random_code,
        beneficiary: "",
        existing_cheque: "",
        cheque_number: "",
        payment_date: "",
      },
      search_params: {
        unit: [],
        items: [],
      },
      viewData: {},
      unitList: [],
      errors: {},
      delayTimeout: null,
      debounceTimer: null,
      top: "0px",
      left: "0px",
      defaultOrder: "",
      checkPerPage: "",
      oldRowIndex: "",
      showPerPage: [10, 15, 25, 50, 100, "All"],
      dataUrl: window.location.origin + "/accounting/bill-finance-list",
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
            key: "unit",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: "Department",
            type: "text",
            key: "department",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: "Bill Type",
            type: "text",
            key: "bill_type",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: "Invoice No.",
            type: "text",
            key: "invoice_no",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: "Supplier",
            type: "text",
            key: "supplier",
            isVisible: true,
            orderable: true,
          },
          {
            title: "Amount",
            type: "text",
            key: "amount",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: "Invoice Date",
            type: "text",
            key: "bill_date",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: "Input Date",
            type: "text",
            key: "created_at",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: "Generated By",
            type: "text",
            key: "sent_by",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },

          {
            title: this.attributes.finance_reviewer
              ? "Audited By"
              : this.attributes.finance_admin
              ? "Reviewed By"
              : "Approved By",
            type: "text",
            key: "approved_by",
            isVisible: true,
            orderable: false,
            textAlign: "center",
          },
          {
            title: this.attributes.finance_reviewer
              ? "Audit Date"
              : this.attributes.finance_admin
              ? "Reviewed Date"
              : "Approved Date",
            type: "text",
            key: "approved_date",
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
          per_page: 15,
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
          bill_type_id: "",
          unit_id: [],
          department_id: "",
          user_id: "",
          from_date: "",
          to_date: "",
          invoice_no: "",
          min_amount: "",
          max_amount: "",
          amount: "",
          supplier_index: "",
          supplier_id: "",
          expense: false,
        },
      },
      cnf_charges: null,
      multipleBillSettleModal: false,
      inputFields: {},
    };
  },
  props: ["attributes"],
  created() {
    // this.tableData = this.attributes.billReceive;
    this.getUser = this.attributes.getUser;
    this.supplierList = this.attributes.supplier;
    this.billTypeList = this.attributes.billType;
    // this.transportNameList = this.attributes.transportName;

    this.billTypeViewList = this.attributes.billTypeView;
    this.transportNameViewList = this.attributes.transportNameView;

    this.fieldsConfirm.vat_amount = "";
    this.fieldsConfirm.tax_percentage = "";
    this.fieldsConfirm.tax_amount = 0;
    this.fieldsConfirm.payment_date = null;
    this.vat_apply_checked = false;
    this.tax_apply_checked = false;
    console.log(this.attributes.random_code);
    // console.log(window.location.origin);
  },
  mounted() {
    this.getListData();
  },
  watch: {
    "options.request.per_page": function () {
      // console.log('per_page');
      this.getListData();
    },
    "options.request.search": function () {
      // console.log('search');
      clearTimeout(this.delayTimeout);
      this.delayTimeout = setTimeout(() => {
        this.getListData();
      }, 700);
    },
    "options.filter.bill_type_id": function () {
      // console.log('bill_type_id');
      this.getListData();
    },
    "options.filter.unit_id": function () {
      // console.log('unit_id');
      this.getListData();
    },
    "options.filter.expense": function () {
      this.getListData();
    },
    // "options.filter.supplier_id": function () {
    //     // console.log('supplier_id');
    //     this.getListData();
    // },
    "options.filter.department_id": function () {
      // console.log('department_id');
      this.getListData();
    },
    "options.filter.user_id": function () {
      // console.log('user_id');
      this.getListData();
    },
    "options.filter.invoice_no": function () {
      // console.log('invoice_no');
      this.getListData();
    },
    "options.filter.amount": function (newValue) {
      // console.log('amount');
      this.getListData();
    },
    "options.filter.from_date": function () {
      // console.log('from_date');
      if (this.options.filter.from_date && this.options.filter.to_date) {
        if (
          Date.parse(this.options.filter.from_date) >
          Date.parse(this.options.filter.to_date)
        ) {
          $.notify("The to date must be greater than or equal from date", "error");
          this.options.filter.to_date = this.options.filter.from_date;
        } else {
          this.getListData();
        }
      }
    },
    "options.filter.to_date": function () {
      // console.log('to_date');
      if (this.options.filter.from_date && this.options.filter.to_date) {
        if (
          Date.parse(this.options.filter.from_date) >
          Date.parse(this.options.filter.to_date)
        ) {
          $.notify("The to date must be greater than or equal from date", "error");
          this.options.filter.to_date = this.options.filter.from_date;
        } else {
          this.getListData();
        }
      }
    },
    "options.filter.min_amount": function () {
      // console.log('min_amount');
      if (
        parseFloat(this.options.filter.min_amount) >= 0 &&
        parseFloat(this.options.filter.max_amount) >= 0
      ) {
        if (
          parseFloat(this.options.filter.min_amount) <=
          parseFloat(this.options.filter.max_amount)
        ) {
          this.getListData();
        } else {
          $.notify(
            "The minimum amount must be lower than or equal to maximum amount",
            "error"
          );
        }
      }
    },
    "options.filter.max_amount": function () {
      // console.log('max_amount');
      if (
        parseFloat(this.options.filter.min_amount) >= 0 &&
        parseFloat(this.options.filter.max_amount) >= 0
      ) {
        if (
          parseFloat(this.options.filter.min_amount) <=
          parseFloat(this.options.filter.max_amount)
        ) {
          this.getListData();
        } else {
          $.notify(
            "The minimum amount must be lower than or equal to maximum amount",
            "error"
          );
        }
      }
    },
    "options.filter.supplier_index": function () {
      this.options.filter.supplier_id = this.supplier_list.find(
        (item) => parseInt(item.id) === this.options.filter.supplier_index
      )?.sup_group;
      if (this.options.filter.supplier_id) {
        this.getListData();
      }
    },
  },
  computed: {
    filterAmount: {
      get() {
        return this.amount;
      },
      set(value) {
        this.amount = value;
        if (value.length >= 2) {
          clearTimeout(this.debounceTimer);
          this.debounceTimer = setTimeout(() => {
            this.options.filter.amount = parseFloat(String(value).replace(/,/g, ""));
          }, 500);
        }
      },
    },
    supplier_list() {
      let i = 1;
      const suppliers = this.attributes.suppliers.map((item) => ({
        id: i++,
        name: item.name,
        sup_group: item.sup_group,
        payable_account_id: item.payable_account_id,
      }));
      return suppliers;
    },
  },
  methods: {
    onSearch(search, loading) {
      if (search.length) {
        loading(true);
        axios
          .get("/hr/associate-search", {
            params: {
              keyword: search,
            },
          })
          .then((response) => {
            this.associates = response.data;
            // console.log(response.data)
          })
          .catch((error) => {
            console.log(error);
            this.errors = true;
          })
          .finally(() => {
            loading(false);
          });
      }
    },
    changeApprovalStatus(status) {
      this.approvalData.status = status;
      this.approvalStatusChangeModal = true;
    },
    select_all() {
      this.selectAll = !this.selectAll;
      this.approvalData.ids = [];
      if (this.selectAll && this.options.responseData.length > 0) {
        this.approvalData.ids = this.options.responseData.map((item) => item.id);
      }
    },

    select_single_item() {
      this.selectAll =
        this.approvalData.ids.length === this.options.responseData.length ? true : false;
    },
    settle_select_all() {
      if (this.options.filter.unit_id.length > 0 && this.options.filter.supplier_index) {
        this.settleSelectAll = !this.settleSelectAll;
        this.settlementIds = [];
        if (
          this.settleSelectAll &&
          this.options.responseData.filter((item) => item.subject.supplier_id).length > 0
        ) {
          this.settlementIds = this.options.responseData
            .filter(
              (item) =>
                parseInt(item.subject.supplier_id) > 0 && parseInt(item.status) === 0
            )
            .map((item) => item.id);
        }
      } else {
        $.notify("Please select unit and supplier", "error");
        setTimeout(() => {
          this.settleSelectAll = false;
          this.settlementIds = [];
        }, 500);
      }
    },
    settle_select_single_item() {
      if (this.options.filter.unit_id.length > 0 && this.options.filter.supplier_index) {
        this.settleSelectAll =
          this.settlementIds.length ===
          this.options.responseData.filter((item) => item.subject.supplier_id).length
            ? true
            : false;
      } else {
        $.notify("Please select unit and supplier", "error");
        setTimeout(() => {
          this.settleSelectAll = false;
          this.settlementIds = [];
        }, 500);
      }
    },
    settleBill() {
      let flag = false;
      if (this.options.filter.unit_id.length > 1) {
        if (this.options.filter.unit_id.every((id) => [2, 8, 17].includes(id))) {
          flag = false;
        } else if (this.options.filter.unit_id.every((id) => [1, 10].includes(id))) {
          flag = false;
        } else {
          flag = true;
        }
      }

      if (flag) {
        $.notify(
          "Multiple unit bill can settle only for [CEIL, CEW-1, CEW-2] and [MBM, FCL-2]",
          "error"
        );
        return;
      }
      this.inputFields = {
        bills: [],
        approvalIds: this.settlementIds,
        unit_id: this.options.filter.unit_id,
        unit_name: this.attributes.units
          .filter((item) =>
            this.options.filter.unit_id.includes(parseInt(item.hr_unit_id))
          )
          .map((item) => item.hr_unit_short_name)
          .join(", "),
        supplier_id: this.options.filter.supplier_id,
        supplier: this.supplier_list.find(
          (item) => parseInt(item.id) === this.options.filter.supplier_index
        )?.name,
        debit_coa_id: this.supplier_list.find(
          (item) => parseInt(item.id) === this.options.filter.supplier_index
        )?.payable_account_id,
        total_bill_amount: 0,
        total_vat_amount: 0,
        total_tax_amount: 0,
        total_paid_amount: 0,
        total_cash_amount: 0,
        total_bank_amount: 0,
        payment_method: null,
        bank_id: null,
        bank_ledger_id: null,
        //cash_ledger_id:null,
        cheque_type: null,
        remarks: null,
        random_code: this.attributes.random_code,
        beneficiary: this.supplier_list.find(
          (item) => parseInt(item.id) === this.options.filter.supplier_index
        )?.name,
        existing_cheque: null,
        payment_date: null,
      };
      this.inputFields.bills = this.options.responseData
        .filter((item) => this.settlementIds.includes(item.id))
        .map((item) => ({
          id: item.subject_id,
          unit_id: item.subject.unit_id,
          cost_center_id: item.subject.cost_center
            ? parseInt(item.subject.cost_center)
            : null,
          sub_cost_center_id: item.subject.sub_cost_center_id
            ? parseInt(item.subject.sub_cost_center_id)
            : null,
          unit_name: item.subject.unit?.hr_unit_short_name,
          bill_type: item.subject?.bill?.bill_type,
          invoice_no: item.subject?.invoice_no,
          invoice_date: item.subject?.bill_of_date,
          currency: item.subject?.currency_data?.currency_name,
          currency_id: item.subject.currency,
          department_id: item.subject.department_id,
          bill_amount: item.subject?.amount,
          vat_amount:
            item.subject?.compliance_status == 1 && item.subject?.vat_compliance == 1
              ? parseFloat(item.subject?.vat_amount, 0)
              : item.subject?.compliance_status == 1 && item.subject?.vat_compliance == 0
              ? 0
              : parseFloat(item.subject?.vat_amount, 0),
          tax_pct: item.subject?.tax_pct,
          tax_amount: parseFloat(item.subject?.tax_amount, 0),
          actual_paid_amount: parseFloat(item.subject?.amount, 0),
          paid_amount: parseFloat(item.subject?.amount, 0),
          compliance_status: item.subject?.compliance_status,
          vat_compliance: item.subject?.vat_compliance,
        }));

      this.inputFields.bills.forEach((bill) => {
        this.billRowCalculation(bill);
      });

      this.calculateAllBillSum();
      this.dialog = true;
      this.cheque_number = "";
      if (this.inputFields.bills.length > 0) {
        let remarks_cont = "";
        for (let i = 0; i < this.inputFields.bills.length; i++) {
          remarks_cont += this.inputFields.bills[i].invoice_no + ", ";
        }
        remarks_cont = remarks_cont.slice(0, -2);
        this.inputFields.remarks =
          "AMOUNT PAY TO " + this.inputFields.beneficiary + ", Bill No: " + remarks_cont;
      }

      console.log(this.inputFields.bills);
    },
    setBankLedger() {
      this.inputFields.bank_ledger_id = this.inputFields.bank_id
        ? this.attributes.banks.find(
            (item) => parseInt(item.id) === parseInt(this.inputFields.bank_id)
          )?.chart_of_account_id
        : null;
      this.getChequeNumber(this.inputFields.bank_id, this.inputFields.payment_method);
    },
    calculateAllBillSum() {
      this.inputFields.total_bill_amount = this.inputFields.bills
        .reduce(
          (total, { bill_amount }) => parseFloat(total) + parseFloat(bill_amount || 0),
          0
        )
        .toFixed(2);
      this.inputFields.total_vat_amount = this.inputFields.bills
        .reduce(
          (total, { vat_amount }) => parseFloat(total) + parseFloat(vat_amount || 0),
          0
        )
        .toFixed(2);
      this.inputFields.total_tax_amount = this.inputFields.bills
        .reduce(
          (total, { tax_amount }) => parseFloat(total) + parseFloat(tax_amount || 0),
          0
        )
        .toFixed(2);
      this.inputFields.total_paid_amount = this.inputFields.bills
        .reduce(
          (total, { paid_amount }) => parseFloat(total) + parseFloat(paid_amount || 0),
          0
        )
        .toFixed(2);
    },
    billRowTaxCalculation(bill) {
      bill.tax_amount =
        parseFloat(bill.tax_pct) > 0
          ? (parseFloat(bill.bill_amount) - parseFloat(bill.vat_amount || 0)) *
            (parseFloat(bill.tax_pct) / 100)
          : 0;
      this.billRowCalculation(bill);
    },
    billRowCalculation(bill) {
      bill.paid_amount = (
        parseFloat(bill.bill_amount) -
        (parseFloat(bill.vat_amount || 0) + parseFloat(bill.tax_amount || 0))
      ).toFixed(2);
      bill.actual_paid_amount = bill.paid_amount;
      this.calculateAllBillSum();
    },
    calculateCashBankAmount(type) {
      if (type === 1) {
        this.inputFields.total_bank_amount =
          parseFloat(this.inputFields.total_paid_amount) -
          parseFloat(this.inputFields.total_cash_amount || 0);
      } else {
        this.inputFields.total_cash_amount =
          parseFloat(this.inputFields.total_paid_amount) -
          parseFloat(this.inputFields.total_bank_amount || 0);
      }
    },

    save() {
      if (this.btnDisable) {
        return;
      }

      let flag = 0;
      if (!this.inputFields.payment_method) {
        flag++;
        $.notify("Please select payment method", "error");
      } else {
        // if([1].includes(parseInt(this.inputFields.payment_method)) && !this.inputFields.cash_ledger_id)
        // {
        //     alert(1);
        //     flag++;
        //     $.notify('Please select cash ledger','error');
        // }

        if ([2, 5].includes(parseInt(this.inputFields.payment_method))) {
          if (!this.inputFields.bank_id) {
            flag++;
            $.notify("Please select bank", "error");
          } else {
            if (!this.inputFields.bank_ledger_id) {
              flag++;
              $.notify("This bank ledger account not set", "error");
            }
            if (
              !this.inputFields.cheque_type &&
              parseInt(this.inputFields.payment_method) === 2
            ) {
              flag++;
              $.notify("Please select cheque type", "error");
            }
          }
        }

        if ([4, 6].includes(parseInt(this.inputFields.payment_method))) {
          // if(!this.inputFields.cash_ledger_id)
          // {
          //     flag++;
          //     $.notify('Please select cash ledger','error');
          // }
          if (!this.inputFields.bank_id) {
            flag++;
            $.notify("Please select bank", "error");
          }
          if (
            !this.inputFields.cheque_type &&
            parseInt(this.inputFields.payment_method) === 4
          ) {
            flag++;
            $.notify("Please select cheque type", "error");
          }

          if (parseFloat(this.inputFields.total_cash_amount) <= 0) {
            flag++;
            $.notify("Please enter toatl cash amount", "error");
          }
          if (parseFloat(this.inputFields.total_bank_amount) <= 0) {
            flag++;
            $.notify("Please enter toatl bank amount", "error");
          }
        }
      }

      if (flag === 0) {
        this.btnDisable = this.btnLoader = true;
        axios
          .post("/accounting/bill-finance-multiple-adjustment", this.inputFields)
          .then((response) => {
            this.btnLoader = this.btnDisable = false;
            $.notify(response.data.message, response.data.status);
            if (response.data.status === "success") {
              console.log(response.data);
              this.journal_data = response.data.entry;
              this.entry_ids = response.data.entry_ids;
              this.vat_tax_journal_data = response.data.vat_tax_entry ?? 0;
              this.paymentJournalModal = true;
              this.getListData();
              this.dialog = false;
              this.inputFields = {};
              this.settlementIds = [];
              this.cheque_number = "";
              this.fieldsConfirm.random_code = response.data.random_code;
              this.inputFields.beneficiary = "";
              this.inputFields.existing_cheque = "";
              this.fieldsConfirm.cheque_number = "";
              this.inputFields.cheque_number = "";
              this.inputFields.payment_date = null;
              this.fieldsConfirm.payment_date = null;
              //console.log(this.fieldsConfirm.random_code);
              // console.log(this.journal_data);
              // console.log(this.vat_tax_journal_data);
            }
          });
      }
    },

    changeSelectedBillApprovalStatus() {
      if (this.approvalStatusBtnDisable) {
        return;
      }
      this.approvalStatusBtnDisable = true;
      this.approvalStatusBtnLoader = true;
      axios
        .post(
          "/accounting/service-bill-adjustment/change-approval-status",
          this.approvalData
        )
        .then((response) => {
          this.approvalStatusBtnLoader = false;
          this.approvalStatusBtnDisable = false;
          $.notify(response.data.message, response.data.status);
          if (response.data.status === "success") {
            this.getListData();
            this.selectAll = false;
            this.approvalStatusChangeModal = false;
            this.approvalData = {
              ids: [],
              status: "",
              comment: "",
            };
          }
        });
    },
    getTaxAmount() {
      this.fieldsConfirm.tax_percentage = 0;
      this.calculateTotalBill(1);
    },
    getTaxPercentage() {
      this.calculateTotalBill();
    },
    calculateTotalBill(pass_val = "") {
      this.fieldsConfirm.receive_amount = !this.fieldsConfirm.receive_amount
        ? 0
        : this.fieldsConfirm.receive_amount;

      if (this.vat_apply_checked === false) {
        this.fieldsConfirm.vat_amount = this.fieldsConfirm.vat_amount ?? 0;
      }
      console.log(this.fieldsConfirm.tax_percentage, this.fieldsConfirm.tax_amount);
      if (this.tax_apply_checked === false) {
        this.fieldsConfirm.tax_percentage = this.fieldsConfirm.tax_percentage;
        this.fieldsConfirm.tax_amount = this.fieldsConfirm.tax_amount;
      }
      let after_vat_amount =
        parseFloat(this.fieldsConfirm.amount) - parseFloat(this.fieldsConfirm.vat_amount);
      let tax_amount =
        pass_val || this.fieldsConfirm.compliance_status == 1
          ? this.fieldsConfirm.tax_amount
          : this.fieldsConfirm.tax_percentage > 0
          ? Math.ceil(after_vat_amount * (this.fieldsConfirm.tax_percentage / 100))
          : 0;
      let receive_amount = parseFloat(this.fieldsConfirm.receive_amount);
      let total_iou_amount = parseFloat(this.fieldsConfirm.total_iou_amount);
      let amount = parseFloat(this.fieldsConfirm.amount);
      let vat_amount = parseFloat(this.fieldsConfirm.vat_amount);
      let cash_amount =
        total_iou_amount > 0
          ? total_iou_amount -
            receive_amount -
            (amount - (vat_amount + tax_amount)).toFixed(2)
          : 0;
      let amount_paid = amount - vat_amount - tax_amount;
      let iou_balance = total_iou_amount - amount_paid - receive_amount;
      let adjustment = receive_amount;

      // console.log('adj: '+adjustment+', tax: '+tax_amount+', vat: '+vat_amount+', rcv: '+receive_amount+', iou amount: '+total_iou_amount+', bill amount: '+amount+', cash: '+cash_amount+', amount paid: '+amount_paid+', iou balance: '+iou_balance);

      if (parseFloat(cash_amount) < 0) {
        this.fieldsConfirm.payable_amount = Math.abs(cash_amount);
        this.fieldsConfirm.receivable_amount = "";
      } else if (parseFloat(cash_amount) >= 0) {
        this.fieldsConfirm.receivable_amount = parseFloat(adjustment).toFixed(2);
        this.fieldsConfirm.payable_amount = "";
      } else {
        this.fieldsConfirm.payable_amount = this.fieldsConfirm.receivable_amount = "";
      }

      let payable_amount = parseFloat(cash_amount) < 0 ? Math.abs(cash_amount) : 0;

      this.fieldsConfirm.amount_paid = amount_paid;
      // console.log(this.fieldsConfirm.amount_paid);
      this.fieldsConfirm.iou_balance = iou_balance + payable_amount;
      this.fieldsConfirm.tax_amount = tax_amount;
      this.fieldsConfirm.iou_balance_narration =
        " = " +
        total_iou_amount +
        (payable_amount > 0 ? " + " + payable_amount : "") +
        " - (" +
        this.fieldsConfirm.amount_paid +
        (receive_amount > 0 ? " + " + receive_amount : "") +
        ")";

      if (this.fieldsConfirm.bank_id) {
        this.getChequeNumber(
          this.fieldsConfirm.bank_id,
          this.fieldsConfirm.payment_method
        );
      }
    },

    getChequeNumber(val, payment_method) {
      if (parseFloat(payment_method) == 2 || parseFloat(payment_method) == 4) {
        this.cheque_number = "<i class='fa fa-spin fa-spinner'></i>";
        axios
          .get("/accounting/get-cheque-number/" + val)
          .then((res) => {
            this.cheque_number = "Cheque Number: " + (res.data ? res.data : "Not Found");
            console.log(this.cheque_number);
            this.fieldsConfirm.cheque_number = this.inputFields.cheque_number = res.data;
            console.log(this.fieldsConfirm.cheque_number);
            let cheque_no = res.data;
            if (this.fieldsConfirm.existing_cheque) {
              cheque_no = this.fieldsConfirm.existing_cheque;
            } else if (this.inputFields.existing_cheque) {
              cheque_no = this.inputFields.existing_cheque;
            }
            this.inputFields.remarks = this.inputFields.remarks + ", CHQ# " + cheque_no;
          })
          .catch((err) => {
            console.log(err);
          });
      }
    },

    //Start::DataTable
    async getListData(url) {
      this.options.loader = true;
      this.options.responseData = [];
      this.options.meta = {};
      this.options.links = {};
      await axios
        .get(url ?? this.dataUrl, {
          params: Object.assign(this.options.request, this.options.filter),
        })
        .then((res) => {
          this.options.responseData = res.data.data;
          console.log(this.options.responseData);
          this.options.links = res.data.links;
          this.options.meta = res.data.meta;
          this.options.loader = false;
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
      this.options.request.per_page = value === "All" ? "All" : value;
    },
    resetColumnHide() {
      this.options.columns.map((item) => {
        return (item.isVisible = true);
      });
    },
    async exportData(url, type) {
      let params = {
        columns: this.options.columns,
        filter: Object.assign(this.options.filter, this.options.request),
      };

      if (type === "print") {
        this.printFunction(url + "&q=" + JSON.stringify(params));
      } else {
        window.open(url + "&q=" + JSON.stringify(params), "_blank");
      }
    },
    printFunction(url) {
      window.open(url, "_blank", "height=600,width=800");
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
    //End::DataTable

    closeButton() {
      this.commentBox = false;
      this.confirmButton = false;
      this.confirmDialog = false;
      this.expenseDialog = false;
      this.reportDialog = false;

      this.fieldsConfirm.vat_amount = 0;
      this.fieldsConfirm.tax_percentage = "";
      this.fieldsConfirm.tax_amount = 0;
      this.fieldsConfirm.receive_amount = 0;
      this.fieldsConfirm.amount_paid = 0;
      this.vat_apply_checked = false;
      this.tax_apply_checked = false;
    },
    selectBillStatus(status, element) {
      this.fieldsConfirm.comment = "";
      if (element.target.checked && status == 2) {
        this.commentBox = true;
        this.confirmButton = true;
        document.getElementById("passCheckbox").checked = false;

        this.fieldsConfirm.status = 8;
      } else if (element.target.checked && status == 1) {
        this.confirmButton = true;
        this.commentBox = false;
        document.getElementById("failCheckbox").checked = false;
        this.fieldsConfirm.status = 9;
      } else {
        this.commentBox = false;
        this.confirmButton = false;
      }
    },

    viewBillRecieve(data, k) {
      this.viewData = { ...data.subject, billData: {} };
      if (parseInt(data.subject.bill_receive_type) == 22) {
        axios
          .get("/accounting/cf_import_bill_show/" + data.subject.subject_id)
          .then((response) => {
            this.viewData.billData = response.data.bill;
            this.CNFChargeImportView = true;
          });
      } else if (parseInt(data.subject.bill_receive_type) == 23) {
        axios
          .get("/accounting/cf_export_bill_show/" + data.subject.subject_id)
          .then((response) => {
            this.viewData.billData = response.data.bill;
            this.CNFChargeExportView = true;
          });
      } else if (parseInt(data.subject.bill_receive_type) == 94) {
        axios
          .get(`/merch/sub-contract/${this.viewData.subject_id}`)
          .then((res) => {
            this.viewData.billData = res.data;
            this.viewDialog = true;
          })
          .catch((err) => {
            console.log(err);
          });
      } else if (parseInt(data.subject.bill_receive_type) == 13) {
        this.insuranceView = true;
      } else {
        this.viewDialog = true;
      }
    },
    confirmBillRecieve(data, k) {
      console.log(data);
      this.selected_supplier_id = data.subject.supplier_id;
      this.selected_bill_type = data.subject.bill_receive_type;
      this.employee_id = "";

      this.btnLoader = false;
      this.btnDisable = false;
      this.ledger_selection = data.subject.bill.coa_id ? false : true;
      this.iou_list = [];
      this.fieldsConfirm.id = data.id;
      this.fieldsConfirm.bill_receive_type = data.subject.bill_receive_type;
      this.fieldsConfirm.unit_id = data.subject.unit_id;
      this.fieldsConfirm.amount = data.subject.amount - data.subject.total_paid;
      this.fieldsConfirm.currency = data.subject.currency_data;
      this.fieldsConfirm.created_by = data.subject.author_id;
      this.fieldsConfirm.receivable_amount = "";
      this.fieldsConfirm.payable_amount = "";
      this.fieldsConfirm.cheque_amount = "";
      this.fieldsConfirm.total_iou_amount = "";
      this.fieldsConfirm.iou_adjust = parseInt(data.subject.iou_adjust);
      this.fieldsConfirm.payment_method = parseInt(data.subject.iou_adjust) == 2 ? 3 : "";
      this.fieldsConfirm.iou_id =
        parseInt(data.subject.iou_id) > 0 ? parseInt(data.subject.iou_id) : "";
      this.fieldsConfirm.iou_manual_auto =
        parseInt(data.subject.iou_adjust) == 1 ? 1 : "";
      this.fieldsConfirm.coa_id = "";
      this.fieldsConfirm.bank_id = "";
      this.fieldsConfirm.comment = "";
      this.fieldsConfirm.index = k;
      this.fieldsConfirm.payment_date = null;
      this.fieldsConfirm.compliance_status = parseInt(data.subject.compliance_status);
      this.fieldsConfirm.vat_compliance = parseInt(data.subject.vat_compliance);
      let comp_sts = this.fieldsConfirm.compliance_status;
      let vat_comp = this.fieldsConfirm.vat_compliance;
      let do_vat = data.subject.vat_amount;
      this.fieldsConfirm.vat_amount =
        comp_sts == 1 && vat_comp == 1
          ? do_vat
          : comp_sts == 1 && vat_comp == 0
          ? 0
          : do_vat;
      this.fieldsConfirm.tax_percentage = data.subject.tax_pct;
      this.fieldsConfirm.tax_amount = data.subject.tax_amount;
      // console.log(this.fieldsConfirm.tax_amount, this.fieldsConfirm.compliance_status);
      if (this.fieldsConfirm.compliance_status == 1) {
        if (do_vat > 0) {
          this.vat_apply_checked = true;
        }
        this.tax_apply_checked = true;
      }

      if (parseInt(data.subject.bill_receive_type) == 22) {
        axios
          .get(
            `/accounting/bill-finance/get-bill-info?bill_master_id=${data.subject.subject_id}`
          )
          .then((res) => {
            let response = res.data;
            // console.log(response.data);
            let billAmountIndex = response.data.findIndex(
              (r) => r.bill_type == "bill_amount"
            );

            if (billAmountIndex == -1) {
              $.notify(
                "Bill amount not found or something wrong with cnf bill amount.",
                "error"
              );
            }

            if (billAmountIndex != -1) {
              if (
                parseFloat(response.data[billAmountIndex].amount) !=
                parseFloat(data.subject.amount)
              ) {
                $.notify("Bill amount mismatch!", "error");
              }
            }
            // console.log(billAmountIndex);

            let chargeAmountIndex = response.data.findIndex(
              (r) => r.bill_type == "charges"
            );
            // console.log(chargeAmountIndex);
            // console.log(chargeAmountIndex);

            if (chargeAmountIndex != -1) {
              this.cnf_charges = parseFloat(response.data[chargeAmountIndex].amount);
              this.fieldsConfirm.cnf_payment_method = 2;
              this.fieldsConfirm.cnf_bank_id = "";
              this.fieldsConfirm.cnf_charges = this.cnf_charges;
              this.fieldsConfirm.cnf_amount_paid = this.cnf_charges;
            }
            // console.log(this.cnf_charges);
            this.confirmDialog = true;
          })
          .catch((err) => {
            if (
              err &&
              err.response &&
              err.response.data &&
              err.response.status == 400 &&
              err.response.data.message &&
              err.response.data.status
            ) {
              $.notify(err.response.data.message, err.response.data.status);
            }
          });
      } else {
        this.confirmDialog = true;
      }

      if (this.fieldsConfirm.created_by) {
        this.getIOUList();
      }

      if (this.fieldsConfirm.iou_id && parseInt(data.subject.iou_adjust) == 2) {
        this.getSetIOUData();
      }
    },
    getSetIOUData() {
      this.getIOUList()
        .then(() => {
          this.setIOUData();
        })
        .catch((error) => {
          // Handle any errors that might have occurred during the IOU list fetch
          console.error("Error getting IOU list:", error);
        });
    },
    resetIOUData() {
      console.log(this.fieldsConfirm.payment_method);
      this.fieldsConfirm.bank_id = "";
      this.fieldsConfirm.coa_id = "";
      this.fieldsConfirm.receivable_amount = "";
      this.fieldsConfirm.payable_amount = "";
      this.fieldsConfirm.cheque_amount = "";
      this.fieldsConfirm.total_iou_amount = "";
    },
    setIOUData() {
      this.fieldsConfirm.receivable_amount = "";
      this.fieldsConfirm.payable_amount = "";
      this.fieldsConfirm.cheque_amount = "";
      this.fieldsConfirm.total_iou_amount = "";

      const iou = this.iou_list.find(
        (item) => parseInt(item.id) === parseInt(this.fieldsConfirm.iou_id)
      );
      if (iou) {
        this.fieldsConfirm.total_iou_amount =
          parseFloat(iou.paid_amount) -
          (parseFloat(iou.total_rcvd_amount) ? parseFloat(iou.total_rcvd_amount) : 0);
        // let cash_amount = (parseFloat(this.fieldsConfirm.amount) - (parseFloat(this.fieldsConfirm.total_iou_amount) - (parseFloat(this.fieldsConfirm.vat_amount||0) + parseFloat(this.fieldsConfirm.tax_amount||0)))).toFixed(2);
        // if(parseFloat(cash_amount) > 0){
        //    this.fieldsConfirm.payable_amount = parseFloat(cash_amount).toFixed(2);
        // } else if(parseFloat(cash_amount) < 0){
        //    this.fieldsConfirm.receivable_amount = parseFloat(cash_amount.replace(/-/g, '')).toFixed(2);
        // }
        this.calculateTotalBill();
      }
    },
    journalView(item) {
      this.viewData = item;
      this.journalModal = true;
    },
    statusChange() {
      let flag = false;
      // if(!this.fieldsConfirm.payment_method)
      // {
      //     flag = true;
      //     $.notify('Payment Method is required','error');
      // }
      if (this.attributes.finance_user) {
        if (this.fieldsConfirm.payment_method === 3) {
          if (
            parseInt(this.fieldsConfirm.iou_adjust) === 2 &&
            !this.fieldsConfirm.iou_id
          ) {
            flag = true;
            $.notify("Please select IOU", "error");
          }
        } else if (
          (this.fieldsConfirm.payment_method === 2 ||
            this.fieldsConfirm.payment_method === 4) &&
          !this.fieldsConfirm.bank_id
        ) {
          flag = true;
          $.notify("Please select bank", "error");
        } else if (
          (this.fieldsConfirm.payment_method === 2 ||
            this.fieldsConfirm.payment_method === 4) &&
          !this.fieldsConfirm.cheque_type
        ) {
          flag = true;
          $.notify("Please select cheque type", "error");
        } else if (
          (this.fieldsConfirm.payment_method === 1 ||
            this.fieldsConfirm.payment_method === 4) &&
          (this.fieldsConfirm.payable_amount == 0 ||
            this.fieldsConfirm.payable_amount == "")
        ) {
          flag = true;
          $.notify("Please input cash amount", "error");
        }

        if (this.ledger_selection && !this.fieldsConfirm.coa_id) {
          flag = true;
          $.notify("Please select debit ledger head", "error");
        }
      }

      if (!flag) {
        if (this.btnDisable) {
          return;
        }
        this.btnDisable = true;
        this.btnLoader = true;
        axios
          .patch(
            "/accounting/bill-finance/statusChange/" + this.fieldsConfirm.id,
            this.fieldsConfirm
          )
          .then((response) => {
            console.log(response);
            this.btnLoader = false;
            this.btnDisable = false;
            $.notify(response.data.message, response.data.type);
            if (response.data.type == "success") {
              //console.log(response);
              this.journal_data = response.data.entry;
              this.entry_ids = [];
              //console.log(this.journal_data);
              this.vat_tax_journal_data = response.data.vat_tax_entry ?? 0;
              this.paymentJournalModal = true;
              //console.log(this.paymentJournalModal);
              this.getListData();
              this.commentBox = false;
              this.confirmButton = false;
              this.confirmDialog = false;
              this.cheque_number = "";
              this.closeButton();
              this.fieldsConfirm.employee_id = "";
              this.fieldsConfirm.random_code = response.data.random_code;
              this.fieldsConfirm.beneficiary = "";
              this.fieldsConfirm.existing_cheque = "";
              this.fieldsConfirm.cheque_number = "";
              this.fieldsConfirm.payment_date = "";
              console.log(this.fieldsConfirm.random_code);
            }
          });
      }
    },
    getIOUList() {
      this.fieldsConfirm.iou_ids = [];
      this.fieldsConfirm.total_iou_amount = 0;
      return new Promise((resolve, reject) => {
        if (this.fieldsConfirm.created_by) {
          axios
            .get("/accounting/employee-iou-list/" + this.fieldsConfirm.created_by)
            .then((response) => {
              this.iou_list = response.data;
              //console.log(this.iou_list);

              if (parseInt(this.fieldsConfirm.iou_adjust) === 1) {
                let total_auto_iou_amount = 0;
                this.iou_list.map((value) => {
                  total_auto_iou_amount +=
                    parseFloat(value.paid_amount) - parseFloat(value.total_rcvd_amount);
                  this.fieldsConfirm.iou_ids.push(value.id);
                });
                this.fieldsConfirm.total_iou_amount = total_auto_iou_amount;
              }

              this.calculateTotalBill();

              resolve(); // Resolve the promise after successful fetch
            })
            .catch((error) => {
              console.error("Error fetching IOU list:", error);
              reject(error); // Reject the promise on error
            });
        } else {
          reject("No created_by value specified"); // Reject the promise if created_by is not set
        }
      });

      // if(this.fieldsConfirm.created_by)
      // {
      //     return new Promise(resolve => {
      //         this.iou_list = [];
      //         axios.get("/employee-iou-list/" + this.fieldsConfirm.created_by).then((response) => {
      //             this.iou_list = response.data;
      //             console.log(this.iou_list);
      //         });
      //         resolve();
      //     });
      // }
    },
    dateFormat(date) {
      return moment(date).format("DD-MMM-YY");
    },
  },
};
</script>
<style scoped>
.v-tag-custom-style .vue-tags-input .ti-input {
  width: 102% !important;
  border-radius: 6px !important;
  height: auto !important;
}
.vs__search,
.vs__search:focus {
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  background: none;
  border: 1px solid transparent;
  border-left: none;
  box-shadow: none;
  color: var(--vs-search-input-color);
  flex-grow: 1;
  font-size: var(--vs-font-size);
  line-height: var(--vs-line-height);
  margin: 4px 0 0;
  max-width: 100%;
  outline: none;
  padding: 0 7px;
  width: 0;
  z-index: 1;
  height: 20px;
}
.has-search .form-control-feedback {
  position: absolute;
  z-index: 2;
  display: block;
  width: 2.375rem;
  height: 2.375rem;
  line-height: 2.2rem;
  text-align: center;
  pointer-events: none;
  color: #aaa;
}

.has-search .form-control-clear {
  position: relative;
  z-index: 2;
  display: block;
  width: 27.375rem;
  height: 0;
  text-align: center;
  pointer-events: none;
  color: #aaa;
}

.search-input {
  border-radius: 20px !important;
  padding-left: 30px !important;
}
.custom-input-div {
  border: 1px solid #d7dbda;
  border-radius: 5px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 5px;
}
.amount-head {
  position: absolute;
  top: 6px;
  left: 1px !important;
  height: 25px;
  width: 30px;
  background: white;
  text-align: center;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
}
.fs-20 {
  font-size: 20px;
}
.aliceblue {
  background: aliceblue;
}
.radius-5 {
  border-radius: 5px;
}
legend {
  font-size: 15px;
  background: aliceblue;
  padding: 0 10px;
  width: auto;
  border: 1px solid #ddd;
  border-radius: 5px;
  text-align: center;
}
.sticky-head {
  position: sticky;
  top: 0;
  z-index: 999;
  background: white;
  color: black;
}
.sticky-head5 {
  position: sticky;
  bottom: 0;
  z-index: 999;
  background: white;
  color: black;
}
.sticky-head4 {
  position: sticky;
  bottom: 0;
  z-index: 999;
  background: white;
  color: black;
}
.sticky-head3 {
  position: sticky;
  bottom: 44px;
  z-index: 999;
  background: white;
  color: black;
}
.sticky-head2 {
  position: sticky;
  bottom: 86px;
  z-index: 999;
  background: white;
  color: black;
}
.modal-header {
  position: sticky;
  top: 0;
  z-index: 9999;
  background: white;
}
</style>

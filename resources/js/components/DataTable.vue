<template>
  <div>
    <div class="row" v-if="dataUrl.includes('shrinkage-group-data')">
      <div class="col-md-8 pb-0"></div>
      <div class="col-md-2 pb-0">
        <div class="form-group has-float-label has-required select-search-group">
          <v-select
            v-model="stage"
            :options="stages"
            label="name"
            :reduce="(sheet) => sheet.id"
            id="stage"
            placeholder=""
            @input="filter('stage', $event)"
          >
          </v-select>
          <label for="stage">Stage</label>
        </div>
      </div>
      <div class="col-md-2 pb-0">
        <div class="form-group has-float-label has-required select-search-group">
          <v-select
            :options="shrinkage_sheets"
            label="name"
            @input="filter('buyer_id', $event)"
            :reduce="(sheet) => sheet.id"
            id="shrinkage_sheet"
            placeholder=""
          >
          </v-select>
          <label for="shrinkage_sheet">Sheet</label>
        </div>
      </div>
    </div>
    <div class="row">
      <template v-if="dataUrl.includes('asset-data')">
        <label class="total-qty">Total Qty - {{ total_qty }}</label>
      </template>

      <div class="col-sm-12 col-md-8">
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
        <div class="btn-group column-hide-show" role="group">
          <button
            id="per-page-dropdown"
            type="button"
            class="btn btn-outline-primary btn-sm dropdown-toggle"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false"
          >
            <i class="lar la-eye-slash"></i>
          </button>
          <div
            class="dropdown-menu hide-show-column"
            aria-labelledby="btnGroupDrop1"
            style="padding: 25px"
          >
            <div class="dropdown-item">
              <h6 class="bold">You can show or hide your specific column</h6>
            </div>
            <hr />
            <div class="dropdown-item scroll">
              <div class="row pt-2">
                <div
                  class="col-12 d-flex justify-content-between"
                  v-for="(column, column_index) in columns"
                  :key="column_index"
                  style="padding-bottom: 0px; padding-top: 3px"
                >
                  <h6>{{ column.title }}</h6>
                  <div
                    class="custom-control custom-switch custom-switch-color custom-control-inline m-0"
                  >
                    <input
                      type="checkbox"
                      class="custom-control-input bg-primary float-right"
                      @change="column.isVisible = !column.isVisible"
                      :id="column_index"
                      :checked="column.isVisible"
                    />
                    <label
                      class="custom-control-label"
                      style="min-width: 0px"
                      :for="column_index"
                    ></label>
                  </div>
                </div>
              </div>
            </div>
            <hr />
            <div class="row">
              <div class="col-6">
                <button
                  class="btn btn-sm btn-default"
                  type="button"
                  @click="clearColumnHide"
                >
                  Uncheck All
                </button>
              </div>
              <div class="col-6">
                <button
                  class="btn btn-sm btn-default float-right"
                  type="button"
                  @click="resetColumnHide"
                >
                  Clear
                </button>
              </div>
            </div>
          </div>
        </div>
        <a
          href="javascript:void(0)"
          v-show="exports.excel"
          @click.prevent="exportData('excel')"
          class="btn btn-outline-warning btn-sm mr-1"
        >
          <i class="la la-file-excel"></i> EXCEL
        </a>
        <a
          href="javascript:void(0)"
          v-if="typeof exports.excelpro !== 'undefined'"
          v-show="exports.excelpro"
          @click.prevent="exportData('excelpro')"
          class="btn btn-outline-success btn-sm mr-1"
        >
          <i class="la la-file-excel"></i> EXCEL
        </a>
        <a
          href="javascript:void(0)"
          v-show="exports.print"
          @click.prevent="exportData('print')"
          class="btn btn-outline-secondary btn-sm mr-1"
        >
          <i class="la la-print"></i> PRINT
        </a>
        <a
          href="javascript:void(0)"
          @click.prevent="refreshTable"
          class="btn btn-primary btn-sm ml-2 text-white"
          ><i class="la la-refresh"></i> Refresh
        </a>
        <p class="btn btn-transparent" v-show="daterange_filtered.value">
          {{ daterange_filtered.label }} From: {{ daterange.from }} To: {{ daterange.to }}
        </p>
      </div>
      <div class="col-sm-12 col-md-4">
        <slot name="header_btn" :emitAddNew="emitAddNew"></slot>
        <div class="form-group has-search" style="width: 300px; float: right">
          <span class="fa fa-search form-control-feedback"></span>
          <input
            type="search"
            class="form-control border-primary search-input filter-input"
            @input.prevent="search($event.target.value)"
            autofocus
            placeholder="Type here to search..."
          />
        </div>
      </div>
    </div>
    <template>
      <div class="row mt-2">
        <div class="col-sm-12 col-md-12">
          <div class="table-container scrollable-wrapper" ref="scrollableElement">
            <table
              class="table table-striped table-bordered table-sm datatable-custom-grid"
              id="app-table"
              @click="closeOption"
              @contextmenu="handleContextMenu"
              ref="datatable"
            >
              <thead>
                <tr>
                  <th
                    class="text-center table-title pr-4"
                    :class="{
                      'sticky-left-col': column.stickyLeft === true,
                      'sticky-right-col': column.stickyRight === true,
                    }"
                    v-for="(column, index) in columns"
                    v-if="column.isVisible"
                    :key="index"
                    :style="{ width: column.width || 'unset' }"
                  >
                    <template v-if="column.isFilter">
                      <input
                        v-if="column.type === 'text' || column.type === 'date'"
                        :type="column.type"
                        :placeholder="column.title"
                        :style="{ width: column.width || '100%' }"
                        class="bg-white filter-input"
                        @input="filter(column.key, $event.target.value)"
                        ref="inputRef"
                      />
                      <input
                        v-else-if="
                          column.type === 'custom-link' || column.type === 'custom-html'
                        "
                        type="text"
                        :placeholder="column.title"
                        :style="{ width: column.width || '100%' }"
                        class="bg-white filter-input"
                        @input="filter(column.key, $event.target.value)"
                        ref="inputRef"
                      />
                      <v-select
                        v-else-if="column.type === 'select' || column.type === 'custom-clickable-select'"
                        :options="column.options"
                        label="label"
                        :placeholder="column.title"
                        class="table-select text-custom"
                        @input="filter(column.key, $event ? $event.value : null)"
                        :style="{ width: column.width || '100%' }"
                        v-model="column.selectedValue"
                      ></v-select>
                      <div
                        class="btn-group column-hide-show"
                        role="group"
                        v-else-if="column.type === 'daterange'"
                      >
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
                          style="padding: 25px"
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
                                  v-model="daterange.from"
                                  @change="dateRangeFrom($event)"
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
                                  v-model="daterange.to"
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
                              @click="filterRange(column.title)"
                            >
                              Submit
                            </button>
                          </div>
                        </div>
                      </div>
                      
                      <div
                        class="btn-group column-hide-show"
                        role="group"
                        v-else-if="column.type === 'custom-clickable-checkbox'"
                      >
                        <a
                          type="button"
                          class="dropdown-toggle"
                          :class="isFilterCheckColumn(column)"
                          data-bs-toggle="dropdown"
                          data-bs-auto-close="outside"
                          data-toggle="dropdown"
                          :id="'filter-btn-'+column.key"
                        >
                          {{ column.title }} <i class="fa fa-filter"></i>
                        </a>

                        <div class="dropdown-menu hide-show-column" style="padding:25px; padding-left: 25px !important" @click.stop>

                          <!-- CHECK ALL -->
                          <div class="custom-control custom-checkbox custom-control-inline">
                            <input
                              type="checkbox"
                              class="custom-control-input"
                              :id="'check-all-' + column.key"
                              :checked="isAllChecked(column)"
                              @change="toggleCheckAll(column, $event)"

                            />
                            <label
                              class="custom-control-label font-weight-bold"
                              :for="'check-all-' + column.key"
                            >
                              Check All
                            </label>
                          </div>

                          <hr />

                          <!-- OPTIONS -->
                          <div class="checkbox-area">
                            <div
                              class="custom-control custom-checkbox d-block"
                              v-for="opt in column.options"
                              :key="opt.value"
                            >
                              <input
                                type="checkbox"
                                class="custom-control-input"
                                :id="`${column.key}_${opt.value}`"
                                :checked="(col_checkbox[column.key] || {})[opt.label]"
                                @change="toggleSingleCheckbox(column.key, opt.label, $event)"
                                @click.stop
                              />

                              <label
                                class="custom-control-label"
                                :for="`${column.key}_${opt.value}`"
                              >
                                {{ opt.label }}
                              </label>
                            </div>
                          </div>

                          <hr />

                          <!-- ACTIONS -->
                          <div class="filter-actions clearfix">
                            <button class="btn btn-danger float-left" @click="clearCheckboxFilter(column.key, column.options)">
                              Clear
                            </button>

                            <button class="btn btn-success float-right" @click="applyFilter(column.key)">
                              Apply
                            </button>
                          </div>

                        </div>

                      </div>

                      <div
                        class="btn-group column-hide-show"
                        role="group"
                        v-else-if="column.type === 'column-daterange'"
                      >
                        <a
                          type="button"
                          id="per-page-dropdown"
                          class="dropdown-toggle text-custom"
                          :class="hasActiveRange(column.key) ? 'bg-success text-white' : 'bg-white'"
                          data-toggle="dropdown"
                        >
                          {{ column.title }} <i class="fa fa-calendar"></i>
                        </a>

                        <div class="dropdown-menu hide-show-column" style="padding:25px">

                          <div class="dropdown-item">

                            <div class="row">
                              <div class="col-md-3">
                                <label class="text-dark font-weight-bold">From:</label>
                              </div>

                              <div class="col-md-9 text-right">
                                <input
                                  type="date"
                                  v-model="(col_daterange[column.key] || {}).from"
                                  @change="columnDateRangeFrom(column, $event)"
                                />
                              </div>
                            </div>

                            <div class="row my-2">
                              <div class="col-md-3">
                                <label class="text-dark font-weight-bold">To:</label>
                              </div>

                              <div class="col-md-9 text-right">
                                <input
                                  type="date"
                                  v-model="(col_daterange[column.key] || {}).to"
                                />
                              </div>
                            </div>

                            <button class="btn btn-sm btn-success float-left"
                              @click="refreshTable()">
                              Clear
                            </button>

                            <button class="btn btn-sm btn-primary float-right"
                              @click="columnFilterRange(column)">
                              Submit
                            </button>

                          </div>
                        </div>
                      </div>

                    </template>
                    <template v-else>
                      {{ column.title }}
                    </template>

                    <template v-if="column.orderable">
                      <span
                        class="pull-right cursor-pointer position-absolute"
                        v-if="
                          options.request.orderDir === 'asc' &&
                          options.request.orderBy === column.key
                        "
                        @click.prevent="orderable(column)"
                      >
                        &#8595;
                      </span>
                      <span
                        class="pull-right cursor-pointer position-absolute"
                        v-else-if="
                          options.request.orderDir === 'desc' &&
                          options.request.orderBy === column.key
                        "
                        @click.prevent="orderable(column)"
                      >
                        &#8593;
                      </span>
                      <span
                        class="pull-right cursor-pointer position-absolute"
                        v-else
                        @click.prevent="orderable(column)"
                      >
                        &#8593; &#8595;
                      </span>
                    </template>
                  </th>
                </tr>
                <slot name="total-at-top"></slot>
              </thead>
              <tbody>
                <loader v-if="options.loader" :columns="columns" />
                <tr
                  v-else
                  v-for="(row, row_index) in options.responseData"
                  :id="
                    row.order_id
                      ? 'id_' + row.order_id
                      : row.id
                      ? 'id_' + row.id
                      : undefined
                  "
                  :key="row_index"
                  :style="
                    parseInt(row.lc_type_id) == 4
                      ? 'background:#ffe3b0;'
                      : row?.employee_id && !row?.temp_id && row?.attendance === 'A'
                      ? 'background:#f8d7da;'
                      : ''
                  "
                >
                  <td
                    :class="[
                      column.rowClass ? column.rowClass(row) : '',
                      {
                        'sticky-left-col': column.stickyLeft === true,
                        'sticky-right-col': column.stickyRight === true,
                      }
                    ]"
                    :style="`text-align:${column.textAlign || 'center'}`"
                    @click="closeOption"
                    @contextmenu="openDropDown($event, row_index)"
                    v-for="(column, column_index) in columns"
                    v-if="column.isVisible"
                    :key="column_index"
                  >
                    <template v-if="column.type === 'sl'">
                      {{
                        options.meta.current_page > 1
                          ? options.meta.per_page * (options.meta.current_page - 1) +
                            row_index +
                            1
                          : row_index + 1
                      }}
                    </template>
                    <template v-else-if="column.key === 'lock_status'">
                      <i
                        class="las f-25"
                        :class="
                          row[column.key]
                            ? 'la-check-circle text-green'
                            : 'la-exclamation-triangle text-yellow'
                        "
                      ></i>
                    </template>
                    <template v-else-if="column.key === 'batch'">
                      <span
                        class="text-primary"
                        @click="$parent.showBatchItem(row)"
                        style="cursor: pointer"
                        >{{ row.batch }}</span
                      >
                    </template>
                    <template v-else-if="column.key === 'journal'">
                      <button
                        type="button"
                        class="btn btn-outline-success btn-sm"
                        @click="$parent.showJournal(row)"
                        style="cursor: pointer"
                      >
                        <i class="fa fa-file-o"></i>
                      </button>
                    </template>
                    <template v-else-if="column.key === 'po_no'">
                      <span
                        type="button"
                        class="text-primary"
                        @click="$parent.showPoDetails(row)"
                        style="cursor: pointer"
                        >{{ row.po_no }}</span
                      >
                    </template>
                    <template v-else-if="column.key === 'gate_in_no'">
                      <span
                        type="button"
                        class="text-primary"
                        @click="$parent.showGateInDetails(row)"
                        style="cursor: pointer"
                        >{{ row.gate_in_no }}</span
                      >
                    </template>
                    <template v-else-if="column.key === 'grn_no'">
                      <a
                        :href="`/pms/grn-slip/${row.id}`"
                        target="_blank"
                        class="text-primary"
                        style="cursor: pointer"
                        >{{ row.grn_no }}</a
                      >
                    </template>
                    <template v-else-if="column.key === 'subject_type'">
                      <span
                        v-if="
                          row.subject_type &&
                          row.subject_type.replace(/\\/g, '-') ==
                            'App-Models-Hr-Department'
                        "
                        class="badge badge-success"
                        >Department</span
                      >
                      <span
                        v-else-if="
                          row.subject_type &&
                          row.subject_type.replace(/\\/g, '-') == 'App-Models-Employee'
                        "
                        class="badge badge-info"
                        >Employee</span
                      >
                      <span
                        v-else-if="
                          row.subject_type &&
                          row.subject_type.replace(/\\/g, '-') == 'App-Models-Hr-Line'
                        "
                        class="badge badge-warning"
                        >Line</span
                      >
                    </template>
                    <template v-else-if="column.key === 'subject_id'">
                      <span
                        v-if="
                          row.subject_type &&
                          row.subject_type.replace(/\\/g, '-') ==
                            'App-Models-Hr-Department'
                        "
                        >{{ row.subject.hr_department_name }}</span
                      >
                      <span
                        v-else-if="
                          row.subject_type &&
                          row.subject_type.replace(/\\/g, '-') == 'App-Models-Employee'
                        "
                      >
                        {{ row.subject?.as_name }}<br />({{
                          row.subject?.associate_id
                        }})<br />({{ row.subject?.department?.hr_department_name }})
                      </span>
                      <span
                        v-else-if="
                          row.subject_type &&
                          row.subject_type.replace(/\\/g, '-') == 'App-Models-Hr-Line'
                        "
                        >{{ row.subject.hr_line_name }} |
                        {{ row.subject?.line?.hr_floor_name }}</span
                      >
                      <span
                        v-else-if="
                          row.subject_type &&
                          row.subject_type.replace(/\\/g, '-') == 'App-Models-Hr-Floor'
                        "
                        >{{ row.subject?.hr_floor_name }}</span
                      >
                    </template>
                    <template v-else-if="column.key === 'paths'">
                      <span
                        type="span"
                        class="badge badge-sm"
                        :class="row[column.key] ? 'badge-success' : 'badge-danger'"
                        >{{ row[column.key] ? "Exist" : "Not Exist" }}</span
                      >
                    </template>
                    <template
                      v-else-if="
                        column.type === 'text' ||
                        column.type === 'select' ||
                        column.type === 'daterange' ||
                        column.type === 'column-daterange' ||
                        column.type === 'date'
                      "
                    >
                      <template v-if="column.key === 'order_consumption_code'">
                        <span
                          class="text-success"
                          style="cursor: pointer"
                          @click="
                            $parent.showOrderPOSize(
                              row,
                              options.responseData.indexOf(row)
                            )
                          "
                          >{{ row.order_code }}</span
                        >
                      </template>
                      <template v-else-if="column.key === 'product'">
                        {{ row.product?.name }}
                      </template>
                      <template v-else>
                        <span
                          :class="[column.className, column.key]"
                          v-if="typeof column.render === 'function'"
                          v-html="column.render(row)"
                        ></span>
                        <span
                          :class="[column.className, column.key]"
                          :title="row[column.key]"
                          v-else-if="column.limit"
                        >
                          {{
                            row[column.key]
                              ? row[column.key].length > column.limit
                                ? row[column.key].substring(0, column.limit) + "..."
                                : row[column.key]
                              : ""
                          }}
                        </span>
                        <span :class="[column.className, column.key]" v-else>{{
                          row[column.key]
                        }}</span>
                      </template>
                    </template>
                    <template v-else-if="column.type === 'link'">
                      <a :href="column.url">{{ row[column.key] }}</a>
                    </template>
                    <template v-else-if="column.type === 'image'">
                      <img
                        v-if="row[column.key]"
                        :src="row[column.key]"
                        onerror="this.onerror=null; this.src='/assets/files/style/placeholder.png'"
                        alt="Image"
                        width="30"
                        height="40"
                      />
                      <img
                        v-else
                        :src="row[column.key]"
                        src="/assets/files/style/placeholder.png"
                        onerror="this.onerror=null; this.src='/assets/files/style/placeholder.png'"
                        alt="Image"
                        width="30"
                        height="40"
                      />
                    </template>
                    <template v-else-if="column.type === 'object'">
                      {{ column.modifier(row[column.key], row) }}
                    </template>
                    <template v-else-if="column.type === 'component'">
                      <component :is="column.componentName" :value="row[column.key]" />
                    </template>
                    <template v-else-if="column.type === 'action'">
                      <div class="btn-group">
                        <a
                          type="button"
                          data-toggle="dropdown"
                          aria-haspopup="true"
                          aria-expanded="true"
                          title="Action"
                        >
                          <i class="las la-cog icon-action action-icon-group"></i>
                        </a>
                        <div
                          class="dropdown-menu dropdown-button-menu"
                          :id="'open-dropdown-' + row_index"
                          @click.stop
                          @contextmenu.stop
                        >
                          <div
                            class="text-black"
                            v-for="(action, action_index) in column.actions"
                            :key="action_index"
                          >
                            <a
                              v-if="
                                (typeof action.visible === 'function'
                                  ? action.visible(row)
                                  : true) && action.url
                              "
                              :href="baseUrl + '/' + action.url(row)"
                              :target="action.target || '_self'"
                              class="dropdown-item btn btn-sm hidden-print"
                              :class="action.disabled(row)"
                              :disabled="action.disabled(row)"
                              @click.stop=""
                            >
                              <i
                                class="text-primary ace-icon fa"
                                :class="action.icon"
                              ></i>
                              <span class="text-black">{{
                                typeof action.label === "function"
                                  ? action.label(row)
                                  : action.label
                              }}</span>
                            </a>
                            <a
                              v-else-if="action.action"
                              class="dropdown-item btn btn-sm hidden-print"
                              @click="action.action(row, row_index)"
                              :disabled="action.disabled(row)"
                            >
                              <i
                                class="text-primary ace-icon fa"
                                :class="action.icon"
                              ></i>
                              <span class="text-black">{{
                                typeof action.label === "function"
                                  ? action.label(row)
                                  : action.label
                              }}</span>
                            </a>
                          </div>
                        </div>
                      </div>
                    </template>
                    <template v-else-if="column.type === 'custom-link'">
                      <a
                        v-if="column.render(row) == 'inspection_fabric'"
                        style="color: #3490dc"
                        @click.prevent="column.action(row)"
                        class="tooltip-container"
                      >
                        <i :class="column.icon(row)"></i>
                        <span class="tooltip-text-if">Inspection Fabric</span>
                      </a>
                      <a
                        v-else-if="column.render(row) == 'complain'"
                        style="color: #3490dc"
                        @click.prevent="column.action(row)"
                        class="tooltip-container"
                      >
                        <i :class="column.icon(row)"></i>
                      </a>
                      <a
                        v-else
                        style="color: #3490dc"
                        @click.prevent="column.action(row)"
                      >
                        <span v-html="column.render(row)"></span>
                      </a>
                    </template>
                    <template v-else-if="column.type === 'custom-html'">
                      <span :class="column.className">
                        <template v-if="typeof column.render === 'function'">
                          <span
                            :class="[column.className, column.key]"
                            v-html="column.render(row)"
                          ></span>
                        </template>
                      </span>
                    </template>
                    <template v-else-if="column.type === 'custom-click'">
                      <span :class="column.className">
                        <template v-if="typeof column.render === 'function'">
                          <span
                            :class="[column.className, column.key]"
                            v-html="column.render(row)"
                            @click="handleClickRow($event, row)"
                          ></span>
                        </template>
                      </span>
                    </template>
                    <template v-else-if="column.type === 'custom-btn'">
                      <div v-html="column.render(row)"></div>
                    </template>
                    <template v-else-if="column.type === 'custom-clickable' || column.type === 'custom-clickable-select' || column.type === 'custom-clickable-checkbox'">
                      <a v-if="!column.render(row).disabled?.()"
                        class="tooltip-container"
                        :class="column.render(row).class"
                        style="cursor:pointer"
                        @click.stop="column.render(row).action()"
                        :disabled="column.render(row).disabled?.()"
                      >
                        <i class="f-18 fa" :class="column.render(row).icon"></i>
                        <span class="tooltip-text">
                          {{ column.render(row).tooltip }}
                        </span>
                        <span :class="column.render(row).title_class">{{ column.render(row)?.title || null }}</span>
                      </a>
                      <span v-else>-</span>
                    </template>
                  </td>
                </tr>
                <tr v-if="!options.loader && options.responseData.length == 0">
                  <td :colspan="columns.length">
                    <center class="p-2">No data found!</center>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="row row-pagination pt-3" v-if="options.loader === false">
        <div class="col-sm-6 col-md-6">
          <div class="dataTables_info" id="example_info" role="status" aria-live="polite">
            Showing
            {{ (options.meta.current_page - 1) * options.meta.per_page + 1 }}
            to
            {{
              Math.min(
                options.meta.total,
                options.meta.current_page * options.meta.per_page
              )
            }}
            of
            {{ options.meta.total }} entries
          </div>
        </div>
        <div class="col-sm-6 col-md-6">
          <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-end">
              <li
                class="page-item"
                :class="options.meta.current_page === 1 ? 'disabled' : ''"
              >
                <a class="page-link" @click.prevent="getListData(options.links.first)">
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
                v-for="(pagination, pagination_index) in options.links.pagination_links"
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
                  options.meta.last_page === options.meta.current_page ? 'disabled' : ''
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
                  options.meta.last_page === options.meta.current_page ? 'disabled' : ''
                "
              >
                <a class="page-link" @click.prevent="getListData(options.links.last)">
                  Last <i class="las la-angle-double-right"></i>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
export default {
  name: "DataTable",
  data() {
    return {
      baseUrl: window.location.origin,
      defaultOrder: "",
      total_qty: 0,
      col_daterange: {},
      col_checkbox: {},
      daterange: {
        from: "",
        to: "",
      },
      showPerPage: [10, 20, 30, 50, 100, "All"],
      options: {
        loader: false,
        title: "Custom Datatable",
        responseData: [],
        columns: [],
        meta: {},
        links: {},
        request: {
          per_page: 20,
          search: "",
          orderBy: "",
          orderDir: "",
        },
        filter: {},
      },
      checkPerPage: "",
      delayTimeout: null,
      dropdown_menu: false,
      daterange_filtered: {
        value: false,
        label: "",
      },
      stage: "one",
      stages: [
        { id: "one", name: "One" },
        { id: "many", name: "Many" },
      ],
      shrinkage_sheets: [
        { id: "0", name: "All Cotton & Spandex" },
        { id: "68", name: "Bi-stretch" },
      ],
    };
  },
  props: {
    dataUrl: String,
    columns: Array,
    exports: Object,
    screen_type: {
        type: [Number, String],
        default: null
    }
  },
  emits: ["add-new"],
  mounted() {
    this.getListData();
    document.addEventListener("click", this.onClickOutside);
  },
  beforeDestroy() {
    document.removeEventListener("click", this.onClickOutside);
  },
  watch: {
    "options.request.per_page": function () {
      this.getListData();
    },
    "options.request.filter": function () {
      this.getListData();
    },
  },
  created() {
    this.columns = this.columns;
    let fullUrl = window.location.href;
    console.log(fullUrl);
  },
  computed: {},
  methods: {
    update(callback) {
      if (typeof callback === "function") {
        callback.call(this);
      }
    },
    emitAddNew() {
      console.log("emit");

      this.$emit("add-new"); // Emit the event to CommonSalary.vue
    },
    handleContextMenu(event) {
      event.stopPropagation();
    },
    dateRangeFrom(event) {
      event.stopPropagation();
      const value = event.target.value;
      if (value) {
        if (!this.daterange.to) {
          this.daterange.to = value;
        }
      }
    },
    hasActiveRange(key) {
      const r = this.col_daterange[key];
      return r && r.from && r.to;
    },
    columnDateRangeFrom(column, event){
      event.stopPropagation();
      const value = event.target.value;

      // ensure initialization
      if(!this.col_daterange[column.key]){
        this.$set(this.col_daterange, column.key, { from:null, to:null });
      }

      this.col_daterange[column.key].from = value;

      // auto-fill "to" if empty (your old behavior)
      if(value && !this.col_daterange[column.key].to){
        this.col_daterange[column.key].to = value;
      }
    },
    /*openDropDown(event, row_index) {
      if (
        !event.target.classList.contains("dropdown-item") &&
        !event.target.classList.contains("text-black")
      ) {
        event.preventDefault();
        this.closeOption();
        const isFromBottom = event.clientY > window.innerHeight - 300;
        var menus = document.querySelectorAll(".dropdown-menu");
        menus.forEach((menu) => menu.classList.remove("show"));
        var left = $(window).width() - (event.clientX + 90);

        if (
          this.dataUrl.includes("getPIListDataNew") ||
          this.dataUrl.includes("getPoOrderListDataNew") ||
          this.dataUrl.includes("getPoOrderListDataNew")
        ) {
          const scrollableElement = this.$refs.scrollableElement;
          if (scrollableElement.scrollLeft == 0) {
            left = left + 200;
          } else {
            left = left + scrollableElement.scrollLeft + 100;
          }
        }

        if (isFromBottom) {
          $("#open-dropdown-" + row_index).css({ left: -left + "px", top: "-240px" });
        } else {
          $("#open-dropdown-" + row_index).css({ left: -left + "px", top: "0px" });
        }
        const dropdown = document.getElementById("open-dropdown-" + row_index);
        if (dropdown) {
          dropdown.classList.add("show");
        }
      }
    },*/
    openDropDown(event, row_index) {
      event.preventDefault();
      this.closeOption();

      const dropdown = document.getElementById("open-dropdown-" + row_index);
      if (!dropdown) return;

      // Close others
      document
        .querySelectorAll(".dropdown-menu")
        .forEach(m => m.classList.remove("show"));

      const menuWidth = 220;
      const menuHeight = 260;

      let left = event.clientX;
      let top = event.clientY;

      // Prevent overflow right
      if (left + menuWidth > window.innerWidth) {
        left = window.innerWidth - menuWidth - 10;
      }

      // Prevent overflow bottom
      if (top + menuHeight > window.innerHeight) {
        top = top - menuHeight;
      }

      dropdown.style.position = "fixed";
      dropdown.style.left = left + "px";
      dropdown.style.top = top + "px";
      dropdown.style.zIndex = 999;

      dropdown.classList.add("show");
    },
    closeOption() {
      var menus = document.querySelectorAll(".dropdown-menu");
      menus.forEach((menu) => menu.classList.remove("show"));
    },
    onClickOutside(event) {
      if (
        !event.target.classList.contains("dropdown-item") &&
        !event.target.classList.contains("text-black")
      ) {
        var menus = document.querySelectorAll(".dropdown-button-menu");
        menus.forEach((menu) => menu.classList.remove("show"));
      }
    },
    search(value) {
      this.options.request.search = value;
      clearTimeout(this.delayTimeout);
      this.delayTimeout = setTimeout(() => {
        if (
          typeof this.exports.back_response !== "undefined" &&
          this.exports.back_response == true
        ) {
          this.getListData().then(() => {
            if (this.options.responseData.length === 1) {
              this.$emit("data-fetched", this.options.responseData[0]);
            }
          });
        } else {
          this.getListData();
        }
      }, 1000);
    },
    async filterRange(column_title) {
      if (this.daterange.from != "" && this.daterange.to != "") {
        const dataUrl = window.location.origin + this.dataUrl;
        this.options.loader = true;
        this.options.responseData = [];
        this.options.meta = {};
        this.options.links = {};
        await axios
          .get(dataUrl, {
            params: Object.assign(
              this.options.request,
              this.options.filter,
              { export: "" },
              { range: this.daterange }
            ),
          })
          .then((res) => {
            this.options.loader = false;
            this.options.responseData = res.data.data;
            this.options.links = res.data.links;
            this.options.meta = res.data.meta;
            this.daterange_filtered.value = true;
            this.daterange_filtered.label = column_title;
          })
          .catch((err) => {
            this.options.loader = false;
            console.log(err);
          });
      }
    },
    async columnFilterRange(column) {
      const range = this.col_daterange[column.key] || {};

      // must have at least FROM or TO
      if(!range.from && !range.to){
        return;
      }

      // send params like backend expects
      this.options.filter[column.key + '_from'] = range.from || null;
      this.options.filter[column.key + '_to']   = range.to   || null;

      const dataUrl = window.location.origin + this.dataUrl;

      this.options.loader = true;
      this.options.responseData = [];
      this.options.meta = {};
      this.options.links = {};

      try{
        const res = await axios.get(dataUrl,{
          params: Object.assign(
            this.options.request,
            this.options.filter,
            { export: "" }
          )
        });

        this.options.loader = false;
        this.options.responseData = res.data.data;
        this.options.links = res.data.links;
        this.options.meta = res.data.meta;

        this.daterange_filtered.value = true;
        this.daterange_filtered.label = column.title;

      } catch(e){
        this.options.loader = false;
        console.log(e);
      }
    },

    clearColumnHide() {
      this.columns.map((item) => {
        item.isVisible = false;
      });
    },
    resetColumnHide() {
      this.columns.map((item) => {
        return (item.isVisible = true);
      });
    },
    // filter(name, value) {
    //     // console.log(name, value);
    //     if (!this.options.request.filter) {
    //         this.options.request.filter = {};
    //     }
    //     this.options.request.filter[name] = value;
    //     clearTimeout(this.delayTimeout);
    //     this.delayTimeout = setTimeout(() => {
    //         this.getListData();
    //     }, 1000);
    // },
    filter(name, value) {
      if (name) {
        if (!this.options.request.filter) {
          this.options.request.filter = {};
        }
        this.options.request.filter[name] = value;
      } else {
        this.options.request.filter = value;
      }
      // console.log( this.options.request.filter);
      // console.log( value);

      //    alert('ss');
      clearTimeout(this.delayTimeout);
      this.delayTimeout = setTimeout(() => {
        this.getListData();
      }, 1000);
    },
    // filter(name, value) {
    //     this.options.request.filter = {
    //         "name": name,
    //         "value": value
    //     }
    //     clearTimeout(this.delayTimeout);
    //     this.delayTimeout = setTimeout(() => {
    //         this.getListData();
    //     }, 1000);
    // },
    updateInside(id, value) {
      this.options.responseData = this.options.responseData.map((val) => {
        if (val.id === id) {
          return { ...val, ...value };
        }
        return val;
      });
    },
    deleteInside(id) {
      this.options.responseData = this.options.responseData.filter(
        (val) => val.id !== id
      );
    },
    reset() {
      this.getListData();
    },
    async getListData(url) {
      const dataUrl = window.location.origin + this.dataUrl;
      console.log(dataUrl, url);
      this.options.loader = true;
      this.options.responseData = [];
      this.options.meta = {};
      this.options.links = {};
      await axios
        .get(url ?? dataUrl, {
          params: Object.assign(
            this.options.request,
            this.options.filter,
            { export: "" },
            { range: this.daterange }
          ),
        })
        .then((res) => {
          console.log(res);
          this.options.loader = false;
          this.options.responseData = res.data.data;
          this.total_qty = this.options.responseData[0]?.total_qty;
          this.options.links = res.data.links;
          this.options.meta = res.data.meta;
        })
        .catch((err) => {
          this.options.loader = false;
          console.log(err);
        });
    },
    async exportData(type) {
      $(".app-loader").show();
      const dataUrl = window.location.origin + this.dataUrl;
      let params = {};
      if (type == "print") {
        params = Object.assign(
          this.options.request,
          this.options.filter,
          { export: type },
          { columns: JSON.stringify(this.columns) }
        );
      } else if (type == "excelpro") {
        params = Object.assign(this.options.request, this.options.filter, {
          export: type,
        });
        const query = decodeURI($.param(params));
        window.open(`${dataUrl}?${query}`, "_blank");
        $(".app-loader").hide();
      } else {
        params = Object.assign(this.options.request, this.options.filter, {
          export: type,
        });
      }
      // console.log('dataUrl', dataUrl);
      await axios
        .get(dataUrl, {
          params: params,
        })
        .then((res) => {
          $(".app-loader").hide();
          // console.log("res", res);
          if (res.data.download) {
            window.open(res.data.download, "_blank");
            // console.log("res.data.download", res.data.download);
            // window.open(window.location.origin + '/' + res.data.download, '_blank');
          } else if (res.data.html) {
            const printWindow = window.open("", "_blank");
            printWindow.document.write(res.data.html);
            printWindow.document.close();
            printWindow.print();
          }
        })
        .catch((err) => {
          $(".app-loader").hide();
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
    resetColumnHide() {
      this.columns.map((item) => {
        return (item.isVisible = true);
      });
    },
    printFunction(url) {
      window.open(url, "_blank", "height=600,width=800");
    },
    refreshTable() {
      this.daterange_filtered.value = false;
      this.daterange_filtered.label = "";
      this.options.request.search = "";
      this.options.request.filter = {};
      let elements = document.getElementsByClassName("filter-input");
      for (let i = 0; i < elements.length; i++) {
        elements[i].value = "";
      }
      this.daterange = {
        from: "",
        to: "",
      };
      const clearKeys = obj => {
        Object.keys(obj).forEach(k => {
          if (k.endsWith('_from') || k.endsWith('_to')) {
            delete obj[k];
          }
          if (k === 'range') {
            delete obj[k];
          }
        });
      };
      clearKeys(this.options.filter);
      clearKeys(this.options.request);
      this.col_daterange = {};
      this.col_checkbox = {};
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
    closeOption() {
      let dropdownCollection = document.getElementsByClassName("dropdown-menu-right");
      for (let i = 0; i < dropdownCollection.length; ++i) {
        let item = dropdownCollection[i];
        item.classList.remove("show");
      }
    },
    handleClickRow(event, row) {
      this.$emit("clicked", row, event);
      // const target = event.target;
      // if (target.matches('.your-clickable-class')) {
      //     // Your click handler logic here
      //     const rowId = target.getAttribute('data-id'); // Adjust as needed
      //     this.onClickAction(rowId);
      // }
    },

    toggleSingleCheckbox(colKey, value, event) {
      if (!this.col_checkbox[colKey]) {
        this.$set(this.col_checkbox, colKey, {});
      }

      this.$set(this.col_checkbox[colKey], value, event.target.checked);
    },
    isFilterCheckColumn(col) {
      if (!col || !this.col_checkbox[col.key]) {
        return 'text-white';
      }

      const map = this.col_checkbox[col.key];

      const hasAnyChecked = Object.values(map).some(v => v === true);

      return hasAnyChecked ? 'text-green-light' : 'text-white';
    },
    toggleCheckAll(col, event) {
      if (!col || !Array.isArray(col.options)) return;

      if (!this.col_checkbox[col.key]) {
        this.$set(this.col_checkbox, col.key, {});
      }

      col.options.forEach(opt => {
        this.$set(this.col_checkbox[col.key], opt.label, event.target.checked);
      });
    },

    isAllChecked(col) {
      if (!col || !Array.isArray(col.options)) return false;

      const map = this.col_checkbox[col.key] || {};

      return col.options.every(opt => map[opt.label] === true);
    },
    clearCheckboxFilter(colKey, options) {
      if (!this.col_checkbox[colKey]) return;
      this.hideDropdown(colKey)
      Object.keys(this.col_checkbox[colKey]).forEach(k => {
        this.$set(this.col_checkbox[colKey], k, false);
      });
      options.forEach(opt => {
        this.$set(this.col_checkbox[colKey], opt.label, false);
      });
      this.refreshTable()
    },
    async applyFilter(colKey) {
      this.hideDropdown(colKey)
      const dataUrl = window.location.origin + this.dataUrl;

      // RESET filters
      this.options.filter = {};

      /* =============================
       * CHECKBOX FILTERS
       * ============================= */
      Object.keys(this.col_checkbox).forEach(colKey => {
        const map = this.col_checkbox[colKey] || {};

        const selected = Object.keys(map).filter(k => map[k] === true);

        if (selected.length > 0) {
          this.options.filter[colKey] = selected;
        }
      });

      /* =============================
       * DATE RANGE FILTERS
       * ============================= */
      Object.keys(this.col_daterange).forEach(colKey => {
        const range = this.col_daterange[colKey] || {};

        if (range.from || range.to) {
          this.options.filter[colKey + '_from'] = range.from || null;
          this.options.filter[colKey + '_to']   = range.to   || null;
        }
      });

      /* =============================
       * LOAD DATA
       * ============================= */
      this.options.loader = true;
      this.options.responseData = [];
      this.options.meta = {};
      this.options.links = {};

      try {
        const res = await axios.get(dataUrl, {
          params: {
            ...this.options.request,
            ...this.options.filter,
            export: ""
          }
        });

        this.options.responseData = res.data.data;
        this.options.links = res.data.links;
        this.options.meta = res.data.meta;

      } catch (e) {
        console.error(e);
      } finally {
        this.options.loader = false;
      }
    },
    hideDropdown(key) {
      const btn = document.getElementById(`filter-btn-${key}`);
      if (btn) {
        btn.click(); // Bootstrap-safe way to close
      }
    }


  },
};
</script>

<style scoped>
.datatable-custom-grid .dropdown-menu {
  width: max-content;
  min-width: 250px;
}
a.dropdown-item[disabled] span,
a.dropdown-item[disabled] i {
  color: gray !important;
}
.text-custom {
  color: #827979;
}
.vs__search,
.vs__search:focus {
  display: none !important;
}
.vs__actions {
  display: inline-flex !important;
  height: fit-content !important;
}
.vs__selected-options {
  display: contents !important;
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
  background: #fff;
}
.table-title {
  background-color: #089bab;
  color: #ffffff;
}

.per_page {
  border: 1px solid #089bab;
}
.page-item:first-child .page-link,
.page-item:last-child .page-link {
  display: flex;
}
.has-search {
  margin-bottom: 0px !important;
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

/*Scrollable and fixed column table*/
.table-container {
  width: 100%;
  height: 550px;
  overflow: scroll;
}

/* table#app-table tr th:last-child {
    position: sticky;
    width: 10px !important;
    right: 0;
    z-index: 11;
}*/

table#app-table td:last-child {
  background: transparent;
}

table#app-table tr th {
  position: sticky;
  top: 0;
  z-index: 11;
  background: #089bab;
  padding: 0.7rem;
}
th.text-center.table-title {
  vertical-align: middle;
}
input.vs__search {
  display: none !important;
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
.dropdown-button-menu {
  max-height: 400px;
  overflow-y: hidden;
  overflow-x: hidden;
  scrollbar-width: thin;
}
.dropdown-button-menu:hover {
  overflow-y: auto;
}
.dropdown-button-menu::-webkit-scrollbar {
  width: 6px;
}

.dropdown-button-menu::-webkit-scrollbar-thumb {
  background-color: #b5b5b5;
  border-radius: 4px;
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
.sticky-left-col {
  position: sticky;
  background-color: #fff;
  left: 0;
  z-index: 2;
}
th.sticky-right-col {
  position: sticky;
  background-color: #fff;
  right: 0;
  z-index: 2;
}
td.sticky-right-col {
  position: sticky;
  background-color: #fff !important;
  right: 0;
  z-index: 2;
}
table#app-table tr th.sticky-left-col {
  z-index: 12;
}
table#app-table tr th.sticky-right-col {
  z-index: 12;
}
.total-qty {
  position: absolute;
  left: 0;
  right: 0;
  margin: auto;
  text-align: center;
  margin-top: 5px;
  font-size: 15px;
  font-weight: bold;
}
.scrollable-wrapper {
  position: relative;
}

.dropdown-menu {
  position: absolute;
  z-index: 9999;
}
</style>

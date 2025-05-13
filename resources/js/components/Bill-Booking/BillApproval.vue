<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body">

                    <div class="row filter-form-custom-container">
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.bill_type_id" :options="attributes.billType"
                                            label="bill_type" :reduce="bill=>bill.id"
                                            :id="'bill_type_id'"></v-select>
                                <label :for="'bill_type_id'">Bill Type</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.unit_id" :options="attributes.units"
                                            label="hr_unit_name" :reduce="unit=>unit.hr_unit_id"
                                            :id="'unit_id'"></v-select>
                                <label :for="'unit_id'">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.department_id" :options="attributes.departments"
                                            label="hr_department_name" :reduce="department=>department.hr_department_id"
                                            :id="'department_id'"></v-select>
                                <label :for="'department_id'">Department</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.user_id" :options="attributes.users"
                                            label="name" :reduce="users=>users.id"
                                            :id="'user_id'"></v-select>
                                <label :for="'user_id'">Employee</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.buyer_id" :options="attributes.get_buyers" label="name" :reduce="buyer=>buyer.id"></v-select>
                                <label>Buyer</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.supplier_id" :options="attributes.suppliers" label="name"></v-select>
                                <label>Supplier</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.season" :options="attributes.seasons" label="season"></v-select>
                                <label>Season</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.billStatus" :options="billStatus"
                                    label="label" :reduce="bs=>bs.value" :id="billStatus"></v-select>
                                <label :for="'billStatus'">Status</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <input class="form-control" id="invoice_no" type="text" v-model.lazy="options.filter.invoice_no" />
                                <label for="invoice_no">Invoice No.</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-required has-float-label">
                                <label>Date</label>
                                <div class="custom-input-div">
                                    <input class="form-control float-right" id="from_date" type="date" placeholder="Last Shipment Date From..." v-model.lazy="options.filter.from_date" style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                    <input class="form-control float-right" id="to_date" type="date" placeholder="Last Shipment Date To..." v-model.lazy="options.filter.to_date" style="height: 28px !important;margin-top: 5px;"  />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-sm-12 col-md-10">

                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                                <div id="filter-button-div"></div>
                            </div>
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>

                        </div>
                        <div class="col-sm-12 col-md-2" v-if="bulkApproves && bulkApproves.length > 0">
                            <div class="form-group has-search">
                                <a href="javascript:void(0)" @click.prevent="actionBulkApprove" class="btn btn-primary btn-sm  ml-2"> <i class="fa fa-paper-plane-o bigger-120"></i> Bulk Approve </a>
                            </div>
                        </div>

                        <!-- <div class="col-sm-12 col-md-2">
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />

                            </div>
                        </div> -->
                    </div>
                    <br/>
                    <template>
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="table-container table-responsive">
                                    <table v-if="!isMobile" class="table table-bordered table-sm results-data-table" style="width: 100%;" id="app-table">
                                        <thead>
                                            <tr>
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index" :style="column.type == 'checkbox' ? 'width: 110px;' : ''">
                                                    <template v-if="column.type == 'checkbox'">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline">
                                                            <input type="checkbox" class="custom-control-input bg-success me-1" id="checkAll" v-model="checkAll">
                                                            <label class="custom-control-label" for="checkAll">{{ column.title }}</label>
                                                        </div>
                                                    </template>
                                                    <template v-else>
                                                        {{ column.title }}
                                                    </template>

                                                    <template v-if="column.orderable">
                                                        <span class="pull-right cursor-pointer" v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                            &#8595;
                                                        </span>
                                                        <span class="pull-right cursor-pointer" v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key" @click.prevent="orderable(column)">
                                                            &#8593;
                                                        </span>
                                                        <span class="pull-right cursor-pointer" v-else @click.prevent="orderable(column)">
                                                            &#8593; &#8595;
                                                        </span>
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <!-- <template v-else> -->
                                            <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index">
                                                <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" v-if="column.isVisible" :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(options.meta.from) + (parseInt(row_index)+1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'checkbox'">
                                                        <div class="custom-control custom-checkbox custom-checkbox-color-check custom-control-inline" v-if="row.status == 0">
                                                            <input type="checkbox" class="custom-control-input bg-success me-1" :id="`customCheck-${(parseInt(options.meta.from) + (parseInt(row_index)+1))}`" v-model="row.checked">
                                                            <label class="custom-control-label" :for="`customCheck-${(parseInt(options.meta.from) + (parseInt(row_index)+1))}`">&nbsp;</label>
                                                        </div>
                                                        <!-- {{ (parseInt(options.meta.from) + (parseInt(row_index)+1)) }} -->
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'unit'">
                                                            {{ row.subject?.unit?.hr_unit_short_name || '' }}
                                                        </template>
                                                        <template v-else-if="typeof column.key !== 'undefined' && column.key === 'department'">
                                                          {{ row.subject?.department?.hr_department_name || null }}
                                                        </template>
                                                        <template v-else-if="typeof column.key !== 'undefined' && column.key === 'bill_type'">
                                                          {{
                                                            row.subject?.bill?.bill_type +
                                                            (row.subject?.tr_bill_type ? ` (${row.subject.tr_bill_type?.name})` : "") +
                                                            (row.subject?.ss_bill_type ? ` (${row.subject.ss_bill_type?.name})` : "") +
                                                            ([2, 3].includes(parseInt(row.subject?.tt_rtgs))
                                                              ? parseInt(row.subject.tt_rtgs) === 2
                                                                ? " (TT Payment)"
                                                                : " (RTGS Payment)"
                                                              : "")
                                                          }}
                                                        </template>
                                                        <template v-else-if="column.key === 'invoice_no'">
                                                          {{ row.subject?.invoice_no || null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'amount'">
                                                          {{
                                                            row.subject?.currency_data?.currency_symbol + ' ' +
                                                            new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(row.subject?.amount || 0)
                                                          }}
                                                        </template>
                                                        <template v-else-if="column.key === 'sent_by'">
                                                            <span v-html="`${row.subject?.author?.name}<br>(${row.subject?.author?.associate_id})`"></span>
                                                        </template>
                                                        <template v-else-if="column.key === 'sent_date'">
                                                          {{ dateFormat(row.subject?.bill_of_date) }}
                                                        </template>

                                                        <template v-else-if="column.key === 'created_at'">
                                                          {{ dateFormat(row.subject?.created_at) }}
                                                        </template>
                                                        <template v-else-if="typeof column.key !== 'undefined' && column.key === 'buyer_id'">
                                                            {{ row.subject && row.subject.buyer_id !== undefined && row.subject.buyer_id 
                                                              ? attributes.buyers[row.subject.buyer_id]?.b_name 
                                                              : null }}
                                                        </template>

                                                        <template v-else-if="typeof column.key !== 'undefined' && column.key === 'season'">
                                                            {{ row.subject && row.subject.season !== undefined && row.subject.season 
                                                              ? row.subject.season 
                                                              : null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'dollar_amount'">
                                                          {{ row.subject?.dollar_amount ? '$ ' + row.subject.dollar_amount : null }}
                                                        </template>
                                                        <template v-else-if="column.key === 'courier' && options.filter.bill_type_id == 10">
                                                            {{ row.subject.supplier?.short_name }}
                                                        </template>
                                                        <template v-else-if="column.key === 'supplier'">
                                                          <template v-if="row.subject?.supplier_id">
                                                            <span v-if="(row.subject?.supplier_type)?.replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ row.subject?.supplier?.sup_name }}</span>
                                                            <span v-else-if="(row.subject?.supplier_type)?.replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ row.subject?.supplier?.name }}</span>
                                                            <span v-else-if="(row.subject?.supplier_type)?.replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ row.subject?.supplier?.vehicle_no }}</span>
                                                            <span v-else-if="(row.subject?.supplier_type)?.replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">
                                                              {{ row.subject?.supplier?.short_name }}<br>
                                                              {{ row.subject?.import_supplier }}
                                                            </span>
                                                            <span v-else-if="(row.subject?.supplier_type)?.replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ row.subject?.supplier?.name }}</span>
                                                            <span v-else-if="(row.subject?.supplier_type)?.replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ row.subject?.supplier?.company_name }}</span>
                                                            <span v-else-if="(row.subject?.supplier_type)?.replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ row.subject?.supplier?.agent_name }}</span>
                                                            <span v-else-if="(row.subject?.supplier_type)?.replace(/\\/g, '-') == 'App-Models-PmsModels-Suppliers'">{{ row.subject?.supplier?.name }}</span>
                                                            <span v-else>{{ row.subject?.supplier_name }}</span>
                                                          </template>
                                                          <span v-if="row.subject?.vehicle_no"><br>({{ row.subject?.vehicle_no?.vehicle_no }})</span>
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
                                                          <!-- Button to confirm bill receive -->
                                                          <!-- {{ row.status }} -->
                                                          <a 
                                                            class="btn btn-xs btn-primary text-white" 
                                                            @click="confirmBillReceive(row, options.responseData.indexOf(row))" 
                                                            v-if="parseInt(row.status) === 0">
                                                            <i class="fa fa-paper-plane-o bigger-120"></i>
                                                          </a>

                                                          <!-- Button to view bill receive -->
                                                          <a 
                                                            @click="viewBillReceive(row, options.responseData.indexOf(row))" 
                                                            class="btn btn-xs text-white article-update btn-info">
                                                            <i class="ace-icon fa fa-eye bigger-120"></i>
                                                          </a>

                                                          <!-- Button to download file if file_path exists -->
                                                          <a 
                                                            v-if="row.subject?.file_path" 
                                                            type="button" 
                                                            class="btn btn-xs text-white article-update btn-success hidden-print"
                                                            target="_blank" 
                                                            :href="row.subject?.file_path ? '/billReceive/zipDownload/' + row.subject.id : '#'">
                                                            <i class="ace-icon fa fa-download bigger-120"></i>
                                                          </a>

                                                          <!-- Button to disable download if no file_path -->
                                                          <a 
                                                            v-else 
                                                            type="button" 
                                                            class="btn btn-xs text-white article-update btn-secondary hidden-print" 
                                                            disabled>
                                                            <i class="ace-icon fa fa-download bigger-120"></i>
                                                          </a>
                                                    </template>
                                                    <template v-else-if="column.type === 'custom-html'">
                                                        <span :class="column.className" v-html="column.modifier(row[column.key], row)"></span>
                                                    </template>
                                                </td>
                                            </tr>
                                            <!-- </template> -->

                                        </tbody>
                                    </table>
                                    <template v-else v-for="(row, index) in options.responseData" >
                                        <BillCard
                                            :bill="row"
                                            :dateFormat="dateFormat"
                                            :confirmBillReceive="confirmBillReceive"
                                            :viewBillReceive="viewBillReceive"
                                            :index= options.responseData.indexOf(row)
                                            :key="index"
                                        >
                                        </BillCard>
                                    </template>

                                </div>
                            </div>
                        </div>

                        <div class="row row-pagination pt-3" v-if="options.loader === false">
                            <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.first)"> <i class="las la-angle-double-left"></i> First </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.prev)" title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                            <li class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                    {{ pagination.label }}
                                                </a>
                                            </li>
                                        </template>

                                        <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" title="Next" @click.prevent="getListData(options.links.next)">
                                                <i class="las la-angle-right"></i>
                                            </a>
                                        </li>
                                        <li class="page-item" :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.last)"> Last <i class="las la-angle-double-right"></i> </a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>


                    </template>
                </div>
            </div>
        </div>

        <!-- Start :: confirm Dialog Modal -->
        <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Bill Receive Approval</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-3 text-right">
                                        <b>Bill Approval &nbsp;&nbsp;: </b>
                                    </div>

                                    <div class="col-2 text-right mr-0 pr-1">
                                        <b class="text-success"> Approve </b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input type="checkbox" id="passCheckbox" @input="selectBillStatus(1,$event)" />
                                    </div>

                                    <div class="col-2 text-right mr-0 pr-1">
                                        <b class="text-danger"> Reject </b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input id="failCheckbox" type="checkbox" @input="selectBillStatus(2,$event)" />
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="2" v-model="fieldsConfirm.comment" id="comment"></textarea>
                                            <label for="comment">Comment</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <button type="button" class="btn btn-danger btn-sm text-white" @click="closeButton"><i class="fa fa-times" aria-hidden="true"></i> Close</button>

                             <button type="button" v-if="confirmButton" class="btn btn-success btn-sm text-white" @click="statusChange" :disabled="btnDisable">
                             <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: confirm Dialog Modal -->
        <!-- Start :: Expense Dialog Modal -->
        <div id="splTrack-modal" v-if="expenseDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Edit</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'expense-head'" v-model="fieldsConfirm.expense_head" placeholder="Expense Head" autocomplete="off" required />
                                            <label :for="'expense-head'">Expense Head</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'cost-center'" v-model="fieldsConfirm.cost_center" placeholder="Cost Center" autocomplete="off" required />
                                            <label :for="'cost-center'">Cost Center</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-success btn-sm" @click="expenseCostChange">Confirm</a>

                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="closeButton">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Expense Dialog Modal -->

        <!-- Start :: Edit Dialog Modal -->
        <div class="modal fade apps-modal" id="billReceiveDialog" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content" style="height: auto; width: 65%; left: 15%; background: #fff; box-shadow: rgb(71 70 70) 0px 0px 5px 2px; border-radius: 10px; min-height: 300px;">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                    <div class="content-area p-4">
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                        <hr />
                        <div class="item_section modal-main-containers1">
                            <div class="row">
                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.bill_receive_type" :options="billTypeList" label="bill_type" :reduce="(bill_type) => bill_type.id" placeholder="Choose Bill Receive..." disabled></v-select>
                                        <label :for="'bill_receive_type'">Bill Type</label>
                                    </div>
                                </div>


                                <div class="col-6 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.supplier_id" :options="transportNameList" label="supplier" :reduce="(transport) => transport.id" placeholder="Choose Supplier..." disabled></v-select>
                                        <label :for="'supplier'">Supplier</label>
                                    </div>
                                </div>
                                <div class="col-6 pb-0" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <input type="text" class="form-control" :id="'amount'" v-model="fields.amount" placeholder="Amount" autocomplete="off" required />
                                        <label :for="'amount'">Amount</label>
                                    </div>
                                </div>

                                <div class="col-6 pb-0" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;" disabled>
                                        <textarea class="form-control" rows="1" :id="'remarks'" v-model="fields.remarks" disabled></textarea>
                                        <label :for="'remarks'">Remarks</label>
                                    </div>
                                </div>

                                <div class="col-6 border border-dark mb-2" v-if="modalType=='Update'" style="margin-top: 0px;">
                                    <li v-for="(file,i) in fields.bill_receive_file" :key="i">
                                        <a :href="file.file_path" class="link-success" target="_blank">{{file.file_name}}</a>
                                        <br />
                                    </li>
                                </div>
                            </div>
                        </div>
                        <hr class="" />
                        <div class="row">
                            <div class="col-sm-6"></div>
                            <div class="col-sm-3"></div>
                            <div class="col-sm-3">
                                <div class="submit-invoice invoice-save-btn pull-right">
                                    <button type="button" class="btn btn-outline-success" @click="modalType === 'Add' ? save() : update()"><i class="fa fa-save"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }} &nbsp;</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End:: Edit Dialog Modal -->

         <!-- Start :: View Dialog Modal -->
         <div id="splTrack-modal" v-if="viewDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" aria-modal="true">
            <div role="document" class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ viewData.invoice_no }} - Bill Details</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <table class="table table-bordered table-sm ">

                                    <tbody>
                                        <tr>
                                            <td><b>Bill Type</b></td>
                                            <td>{{ viewData.bill.bill_type+ (viewData.tr_bill_type !== null ? ' ('+viewData.tr_bill_type?.name+')' : '')+(([2,3]).includes(parseInt(viewData.tt_rtgs)) ? (parseInt(viewData.tt_rtgs) === 2 ? ' (TT Payment)' : ' (RTGS Payment)') : '') }}</td>
                                            <td><b>Supplier Invoice No</b></td>
                                            <td>{{ viewData.invoice_no }}</td>
                                            <td><b>Supplier Invoice Date</b></td>
                                            <td>{{ dateFormat(viewData.bill_of_date) }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>{{ (viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle' ? 'Vehicle No' : (parseInt(viewData.bill_receive_type) === 10 ? 'Shipping Company' : 'Supplier') }}</b></td>
                                            <td>
                                                <span v-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ viewData.supplier?.sup_name }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ viewData.supplier?.name  }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ viewData.supplier?.vehicle_no  }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ viewData.supplier?.ship_company_name }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ viewData.supplier?.name }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ viewData.supplier?.company_name }}</span>
                                                <span v-else>{{ viewData.supplier_name }}</span>
                                            </td>

                                            <td><b>Unit</b></td>
                                            <td>{{ viewData.unit.hr_unit_name }}</td>
                                            <td><b>Amount</b></td>
                                            <td>{{ viewData.currency_data.currency_name }} {{ new Intl.NumberFormat('en-IN').format(viewData.amount) }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Bill Submitted By</b></td>
                                            <td>{{ viewData.submitted_by.name }}</td>
                                            <td><b>Submission Date</b></td>
                                            <td>{{ dateFormat(viewData.created_at) }}</td>
                                            <td><b>Buyer</b></td>
                                            <td>{{ viewData.buyer_id ? attributes.buyers[viewData.buyer_id]?.b_name : null }}</td>
                                        </tr>
                                        <tr v-if="parseInt(viewData.bill_receive_type) === 10">
                                            <td><b>Supplier</b></td>
                                            <td colspan="2">{{ viewData.import_supplier }}</td>
                                            <td><b>Season</b></td>
                                            <td colspan="2">{{ viewData.season }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <template v-if="parseInt(viewData.bill_receive_type) === 115">
                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr class="text-center">
                                                <th v-for="(jdtdt, jdt) in JSON.parse(viewData.json_data)" :key="jdt">
                                                    {{ jdtdt.key }}
                                                </th>
                                            </tr>
                                            <tr>
                                                <td v-for="(jdtdt2, jdt2) in JSON.parse(viewData.json_data)" :key="jdt2">
                                                    {{ jdtdt2.value }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </template>

                                <table class="table table-bordered" v-if="modalData.length > 0">
                                    <thead>
                                        <tr class="text-center bg-aliceblue">
                                            <th>Sl</th>
                                            <th>Order Code</th>
                                            <th>Billed Qty</th>
                                            <th>Order CM</th>
                                            <th>Billed Value</th>
                                            <th>Received Qty</th>
                                            <th>Received Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(dt, k) in modalData" :key="k">
                                            <td class="text-center">{{  k+1 }}</td>
                                            <td class="text-center">{{ dt.sc_order.order.order_code }}</td>
                                            <td class="text-center">{{ dt.qty }}</td>
                                            <td class="text-center">{{ dt.sc_order.order_cm }}</td>
                                            <td class="text-center">{{ dt.sc_order.order_cm * dt.qty }}</td>
                                            <td class="text-center" width="125">{{ dt.received_qty }}</td>
                                            <td class="text-right">{{ dt.sc_order.order_cm * dt.received_qty }}</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered table-sm ">
                                    <tbody>
                                        <template v-if="viewData.com_invoice.length > 0">
                                            <tr>
                                                <th class="text-center">{{ parseInt(viewData.bill.section_type) ===  1 ? 'BL No' : 'Commercial Invoice' }}</th>
                                                <th class="text-center" v-if="viewData.com_invoice.filter(item => item.bill_no !== null).length > 0">Bill No</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Amount (BDT)</th>
                                                <th class="text-center">Rate</th>
                                                <th class="text-center">Amount (USD)</th>
                                            </tr>
                                            <tr v-for="(invoiceInformation,i) in viewData.com_invoice" :key="i">
                                                <td class="text-center">{{invoiceInformation.invoice_no}}</td>
                                                <td class="text-center" v-if="viewData.com_invoice.filter(item => item.bill_no !== null).length > 0">{{invoiceInformation.bill_no}}</td>
                                                <td class="text-center">{{invoiceInformation.invoice_date}}</td>
                                                <td class="text-right">{{invoiceInformation.amount}}</td>
                                                <td class="text-right">{{invoiceInformation.rate}}</td>
                                                <td class="text-right">{{invoiceInformation.dollar_amount}}</td>
                                            </tr>
                                            <tr>
                                                <td :colspan="viewData.com_invoice.filter(item => item.bill_no !== null).length > 0 ? 3 : 2" class="text-right"><b>Total</b></td>
                                                <td class="text-right"><b>{{ viewData.amount }}</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{ viewData.dollar_amount }}</b></td>
                                            </tr>
                                        </template>
                                        <template v-if="viewData.invoice.length > 0">
                                            <tr>
                                                <th class="text-center">Description</th>
                                                <th class="text-center">Amount</th>
                                            </tr>
                                            <tr v-for="(invoiceInformation,i) in viewData.invoice" :key="i">
                                                <td class="text-center">{{invoiceInformation.description}}</td>
                                                <td class="text-center">{{invoiceInformation.amount}}</td>
                                            </tr>
                                        </template>
                                        <tr>
                                            <td colspan="2"><b>Remarks : </b> {{ viewData.remarks }}</td>
                                        </tr>
                                        <tr v-if="viewData.bill_receive_file.length > 0">
                                            <td colspan="2">
                                                <b>Files : </b>
                                                <li v-for="(file,i) in viewData.bill_receive_file" :key="i">
                                                    <a :href="file.file_path" class="link-success" target="_blank">{{file.file_name}}</a>
                                                    <br />
                                                </li>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back" class="btn btn-danger btn-sm" @click="viewDialog=false">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add  View Dialog Modal -->
        <InsuranceSubmissionReport v-if="insuranceView" :item="viewData" @hideModal="insuranceView = false" />
        <CNFChargeExportReport v-if="CNFChargeExportView" :item="viewData" @hideModal="CNFChargeExportView = false" />
        <CNFChargeImportReport v-if="CNFChargeImportView" :item="viewData" @hideModal="CNFChargeImportView = false" />
    </div>
</template>
<script>
import InsuranceSubmissionReport from "./InsuranceSubmissionReport.vue";
import CNFChargeExportReport from "./CNFChargeExportReport.vue";
import CNFChargeImportReport from "./CNFChargeImportReport.vue";
import BillCard from "./BillCard.vue";

    export default {
        name: "billAprovel",
        components: {InsuranceSubmissionReport,CNFChargeExportReport,CNFChargeImportReport, BillCard},
        data() {
            return {
                confirmButton: false,
                commentBox: false,
                expenseDialog: false,
                confirmDialog: false,
                insuranceView:false,
                CNFChargeImportView:false,
                CNFChargeExportView:false,
                url: window.location.origin,
                loading: true,
                btnLoader: false,
                btnDisable: false,
                totalDesserts: 0,
                options: {},
                modalData:[],
                billStatus: [
                    { label: 'Approved Bills', value: 'approved' },
                    { label: 'Approval Pendings', value: 'pending' }
                ],

                billReceiveDialog: false,

                dialogDelete: false,
                viewDialog: false,
                dialogView: true,
                dialog: false,
                modalType: "Add",
                modalTitle: "",
                fields: {
                    invoice: "",
                    bill_receive_type: "",
                    amount: "",
                    remarks: "",
                    truck_no: [],
                    truck: "",
                },
                fieldsEdit: {
                    invoice: "",
                    bill_receive_type: "",
                    amount: "",
                    remarks: "",
                    truck_no: "",
                    truck: "",
                },

                fieldsConfirm: {
                    id: "",
                    receive_status: "",
                    status: "",
                    expense_head: "",
                    cost_center: "",
                },
                search_params: {
                    unit: [],
                    items: [],
                },
                viewData: {},
                unitList: [],
                errors: {},
                transportNameList : [],
                delayTimeout:null,
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                showPerPage: [10, 15, 25, 50, 100, "All"],
                dataUrl: window.location.origin + "/bill-approval-list",
                options: {
                    loader: false,
                    title: "Custom Datatable",
                    responseData: [],
                    columns: [
                        {
                            title: "Select All",
                            type: "checkbox",
                            isVisible: true,
                        },
                        {
                            title: "SL",
                            type: "sl",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Unit",
                            type: "text",
                            key: "unit",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Buyer",
                            type: "text",
                            key: "buyer_id",
                            isVisible: this.attributes.custom_column,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Season",
                            type: "text",
                            key: "season",
                            isVisible: this.attributes.custom_column,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Department",
                            type: "text",
                            key: "department",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Bill Type",
                            type: "text",
                            key: "bill_type",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Invoice No.",
                            type: "text",
                            key: "invoice_no",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: 'Courier',
                            type: 'text',
                            key: 'courier',
                            isVisible: false,
                            orderable: false,
                        },
                        {
                            title: 'Supplier',
                            type: 'text',
                            key: 'supplier',
                            isVisible: true,
                            orderable: true
                        },
                        {
                            title: "Amount",
                            type: "text",
                            key: "amount",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "USD Amount",
                            type: "text",
                            key: "dollar_amount",
                            isVisible: this.attributes.custom_column,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Sent By",
                            type: "text",
                            key: "sent_by",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Invoice Date",
                            type: "text",
                            key: "sent_date",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        {
                            title: "Input Date",
                            type: "text",
                            key: "created_at",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },

                        {
                            title: "Action",
                            type: "action",
                            key: "actions",
                            isVisible: true,
                            orderable: false,
                            componentName: "action-button",
                            textAlign:'center'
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
                        bill_type_id:'',
                        unit_id:'',
                        department_id:'',
                        user_id:'',
                        from_date:'',
                        to_date:'',
                        invoice_no:'',
                        billStatus:'',
                        search_text:'',
                        buyer_id:'',
                        season:'',
                        supplier_id:''
                    },
                },
                checkAll: false,
                isMobile: false,
            };
        },
        props: ["attributes"],
        created() {
            if (window.innerWidth < 768) {
                this.isMobile = true;
            }
            this.getUser = this.attributes.getUser;
            this.supplierList = this.attributes.supplier;
            this.billTypeList = this.attributes.billType;
            // this.transportNameList = this.attributes.transportName;

            this.billTypeViewList = this.attributes.billTypeView;
            this.transportNameViewList = this.attributes.transportNameView;
            console.log(this.attributes.buyers);
        },
        mounted() {
            this.options.filter.search_text = this.attributes.search_text;
            this.getListData();
        },
        watch: {
            'checkAll': function () {
                let x = Object.assign([], this.options.responseData); // Clone the array
                this.options.responseData = x.map(data => {
                    data.checked = this.checkAll; // Add or modify the 'checked' property
                    return data; // Return the modified data object
                });
            },
            "options.request.per_page": function () {
                this.getListData();
            },            
            "options.request.search": function () {

                clearTimeout(this.delayTimeout);
                    this.delayTimeout = setTimeout(() => {
                        this.getListData();
                    }, 700);
            },
            "options.filter.bill_type_id": function () {
                let index = this.options.columns.findIndex(item => {
                    return item.key == 'courier'
                });
                let sindex = this.options.columns.findIndex(item => {
                    return item.key == 'supplier'
                });
                if (index != -1) {
                    if (parseInt(this.options.filter.bill_type_id) == 10) {
                        this.options.columns[index].isVisible = true;
                    } else {
                        this.options.columns[index].isVisible = false;
                    }
                }
                if (sindex != -1) {
                    if (parseInt(this.options.filter.bill_type_id) == 10) {
                        this.options.columns[sindex].title = 'Supplier (Mill)';
                    } else {
                        this.options.columns[sindex].title = 'Supplier';
                    }
                }
                this.getListData();
            },
            "options.filter.unit_id": function () {
                this.getListData();
            },
            "options.filter.department_id": function () {
                this.getListData();
            },
            "options.filter.user_id": function () {
                this.getListData();
            },
            "options.filter.invoice_no": function () {
                this.getListData();
            },
            "options.filter.billStatus": function () {
                this.getListData();
            },
            "options.filter.buyer_id": function () {
                this.getListData();
            },
            "options.filter.season": function () {
                this.getListData();
            },
            "options.filter.supplier_id": function () {
                this.getListData();
            },
            "options.filter.to_date": function () {

                if (this.options.filter.from_date && this.options.filter.to_date) {
                    if (Date.parse(this.options.filter.from_date) > Date.parse(this.options.filter.to_date)) {
                        $.notify("The to date must be greater than or equal from date", "error");
                        this.options.filter.to_date = this.options.filter.from_date;
                    } else {
                        this.getListData();
                    }
                }
            },
        },
        computed: {
            bulkApproves() {
                let approvables = [];
                this.options.responseData.filter(data => data.checked).map(data => approvables.push(data.id));

                return approvables;
            }
        },
        methods: {
            async actionBulkApprove() {
                if (confirm('Are you sure you want to approve the selected bills?')) {
                    this.options.loader = true;
                    await axios.post('/bill-tracking-approval/bulk-status-change', { bill_ids: this.bulkApproves })
                            .then(res => {
                                // console.log(res.data, res.status)
                                if (res.status == 200) {
                                    $.notify(res.data.message, res.data.status);

                                    this.bulkApproves.map(id => {
                                        let index = this.options.responseData.findIndex(data => data.id == id);

                                        if (index != -1) {
                                            this.options.responseData.splice(index, 1);
                                        }
                                    })

                                    this.checkAll = false;
                                }

                                this.options.loader = false;
                            })
                            .catch(err => {
                                if (err && err.response && err.response.data && err.response.data.message && err.response.data.status) {
                                    $.notify(err.response.data.message, err.response.data.status);
                                }

                                this.options.loader = false;
                            })
                }
            },
            //Start::DataTable
            async getListData(url) {
                this.options.loader = true;
                this.options.responseData = [];
                this.options.meta = {};
                this.options.links = {};
                await axios
                    .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                    .then((res) => {
                        console.log(res);
                        this.options.responseData = res.data.data.map(_data => {
                            _data.checked = false;

                            return _data;
                        });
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
                this.options.request.per_page = value === "All" ? this.options.meta.total : value;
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
            },
            selectBillStatus(status, element) {
                if (element.target.checked && status == 2) {
                    this.commentBox = true;
                    this.confirmButton = true;
                    document.getElementById("passCheckbox").checked = false;
                    this.fieldsConfirm.status = 2;
                } else if (element.target.checked && status == 1) {
                    this.confirmButton = true;
                    this.commentBox = false;
                    document.getElementById("failCheckbox").checked = false;
                    this.fieldsConfirm.status = 5;
                } else {
                    this.commentBox = false;
                    this.confirmButton = false;
                }
            },


            viewBillReceive(data, k) {
                this.viewData = {...data.subject,billData:{}};
                this.modalData = [];
                if(parseInt(data.subject.bill_receive_type) == 22){

                    axios
                        .get("/commercial/import/cf_import_bill_show/" + data.subject.subject_id)
                        .then((response) => {
                            this.viewData.billData = response.data.bill;
                            this.CNFChargeImportView = true;
                        });
                }else if(parseInt(data.subject.bill_receive_type) == 23){
                    axios
                        .get("/commercial/export/cf_export_bill_show/" + data.subject.subject_id)
                        .then((response) => {
                            this.viewData.billData = response.data.bill;
                            this.CNFChargeExportView = true;
                        });

                }else if(parseInt(data.subject.bill_receive_type) == 94){
                    this.viewDialog = true;
                     axios.get(`/merch/sub-contract/invoice/${this.viewData.invoice_no}`)
                    .then(res => {
                        console.log(res);
                        this.modalData = res.data;
                    })
                    .catch(err=>{
                        console.log(err);
                    });
                }else if(parseInt(data.subject.bill_receive_type) == 13){
                    this.insuranceView = true;
                }else{
                    this.viewDialog = true;
                }
            },

            expenseCost(data, k) {
                this.fieldsConfirm.id = data.id;
                this.fieldsConfirm.expense_head = data.expense_head;
                this.fieldsConfirm.cost_center = data.cost_center;
                this.fieldsConfirm.index = k;
                this.expenseDialog = true;
            },

            confirmBillReceive(data, k) {
                this.btnDisable = false;
                this.btnLoader  = false;
                this.confirmDialog = true;
                this.fieldsConfirm.id = data.id;
                this.fieldsConfirm.index = k;
            },


            statusChange() {
                if(this.btnDisable)
                {
                    return;
                }
                this.btnDisable = true;
                this.btnLoader =true;
                axios.patch("/bill-tracking-approval/statusChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    this.btnDisable = false;
                    this.btnLoader  = false;
                    $.notify(response.data.message,response.data.type);
                    if (response.data.type === 'success') {
                        this.getListData();
                        this.commentBox = false;
                        this.confirmButton = false;
                        this.confirmDialog = false;
                    }

                });
            },

            dateFormat(date)
            {
                return moment(date).format('DD-MMM-YY');
            }
        },
    };
</script>
<style scoped>
    .results-data-table td{word-wrap: break-word;white-space: nowrap;vertical-align: top !important;}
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
    .modal-main-containers {
    height: 238px;
    overflow: auto;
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
</style>

<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-3 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="options.filter.bill_type_id" @input="set_search_bill_type()" :options="attributes.billType"
                                                    label="bill_type" :reduce="bill=>bill.id"
                                                    :id="'bill_type_id'"></v-select>
                                        <label :for="'bill_type_id'">Bill Type</label>
                                    </div>
                                </div>

                                <div class="col-md-2 pb-0" v-if="parseInt(options.filter.bill_type_id) === 1">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <v-select v-model="options.filter.transport_bill_type" id="transport_bill_type" :options="attributes.transport_bill_types"
                                                    label="name" :reduce="(bill_type) => bill_type.id"
                                                    placeholder="Choose Bill Name..."></v-select>
                                        <label :for="'transport_bill_type'">Bill Name</label>
                                    </div>
                                </div>

                                <div class="col-md-2 pb-0" v-if="parseInt(options.filter.bill_type_id) === 58">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <v-select v-model="options.filter.service_support_bill_type" id="service_support_bill_type" :options="attributes.service_support_bill_types"
                                                    label="name" :reduce="(bill_type) => bill_type.id"
                                                    placeholder="Choose Bill Name..."></v-select>
                                        <label :for="'service_support_bill_type'">Service Support Bill Name</label>
                                    </div>
                                </div>
                                <template v-if="options.filter.bill_type_id && parseInt(options.filter.bill_type_id) === 13">
                                    <div class="col-md-3 pb-0" style="position:relative;">
                                        <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                            <v-select v-model="options.filter.insurance_company_id" :options="supplier_list" id="sup_group" label="name" :reduce="(sup) => sup.id" placeholder="Select Please...">
                                            <!-- <v-select v-model="options.filter.insurance_company_id" :options="attributes.insurance_companies"
                                            label="company_name" :reduce="company=>company.id" id="insurance_company_id"> -->
                                            </v-select>
                                            <label :for="'supplier'">Insurance Company</label>
                                        </div>
                                    </div>
                                </template>
                                <template v-else>
                                        <template v-if="parseInt(options.filter.bill_type_id) === 1">
                                            <div class="col-md-3 pb-0">
                                                <div class="form-group has-float-label" >
                                                    <v-select v-model="options.filter.vehicle_id" :options="attributes.vehicles" id="vehicle_id"
                                                            label="vehicle_no" :reduce="(vehicle) => parseInt(vehicle.id)"
                                                            placeholder="Select Please..."></v-select>
                                                    <label for="vehicle_id">Vehicle</label>
                                                </div>
                                            </div>
                                            <div class="col-md-3 pb-0">
                                                <div class="form-group has-float-label" >
                                                    <v-select v-model="options.filter.tr_supplier_id" :options="supplier_list" id="tr_supplier_id" label="name" :reduce="(sup) => sup.id" placeholder="Select Please..."></v-select>
                                                    <!-- <v-select v-model="options.filter.tr_supplier_id" :options="attributes.supplier.filter(item => parseInt(item.st) === 2)" id="tr_supplier_id"
                                                            label="name" :reduce="(sup) => parseInt(sup.id)"
                                                            placeholder="Select Please..."></v-select> -->
                                                    <label for="tr_supplier_id">Supplier</label>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-else>
                                                <div class="col-md-3 pb-0">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <v-select v-model="options.filter.supplier_index" :options="supplier_list" id="sup_group"
                                                                label="name" :reduce="(sup) => sup.id"
                                                                placeholder="Select Please...">
                                                        </v-select>
                                                        <label for="sup_group">Supplier</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 pb-0">
                                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                                        <v-select v-model="options.filter.local_supplier_index" :options="local_supplier_list" id="sup_id"
                                                                label="name" :reduce="(sup) => sup.id"
                                                                placeholder="Select Please...">
                                                        </v-select>
                                                        <label for="sup_id">Local Supplier</label>
                                                    </div>
                                                </div>
                                        </template>
                                </template>
                                <div class="col-md-2 pb-0">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="options.filter.unit_id" :options="attributes.unitList"
                                                    label="hr_unit_short_name" :reduce="unit=>unit.hr_unit_id"
                                                    :id="'unit_id'"></v-select>
                                        <label :for="'unit_id'">Unit</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-0">
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <input class="form-control" id="invoice_no" type="text" v-model.lazy="options.filter.invoice_no" />
                                        <label for="invoice_no">Invoice No.</label>
                                    </div>
                                </div>
                                <div class="col-md-2 pb-0">
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <input class="form-control" id="reference_no" type="text" v-model.lazy="options.filter.reference_no" />
                                        <label for="reference_no">Reference No <i class="fa fa-info-circle" title="Export Invoice No., Import Bl, HBL No."></i></label>
                                    </div>
                                </div>

                                <div class="col-md-3 pb-0" v-if="attributes.super_admin || attributes.finance_user || attributes.unit_bill_viewer">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="options.filter.user_id" :options="attributes.users"
                                                    label="name" :reduce="users=>users.id"
                                                    :id="'user_id'"></v-select>
                                        <label :for="'user_id'">Employee</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-0">
                                    <div class="form-group m-0 has-float-label select-search-group">
                                        <input class="form-control text-right" id="amount" type="text"
                                            v-model="options.filter.amount" />
                                        <label for="amount">Amount</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-0">
                                    <div class="form-group has-required has-float-label">
                                        <label>Amount</label>
                                        <div class="custom-input-div">
                                            <div style="position: relative;margin-right: 5px;">
                                                <input class="form-control text-right" id="min_amount" type="text" min="1"
                                                v-model.lazy="options.filter.min_amount"
                                                style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                                <span class="amount-head">Min</span>
                                            </div>
                                            <div style="position: relative;">
                                                <input class="form-control text-right" id="max_amount" type="text" min="1"
                                                    v-model.lazy="options.filter.max_amount"
                                                    style="height: 28px !important;margin-top: 5px;" />
                                                <span class="amount-head">Max</span>
                                            </div>
                                        </div>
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
                            <div class="row mt-0">
                                <div class="col-md-3 pb-0">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <v-select v-model="options.filter.billStatus" :options="billStatus"
                                            label="label" :reduce="bs=>bs.value" :id="billStatus"></v-select>
                                        <label :for="'billStatus'">Status</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 col-md-10">
                                    <div class="btn-group" role="group">
                                        <button id="per-page-dropdown" type="button"
                                                class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            {{
                                                checkPerPage !== '' ? checkPerPage : options.request.per_page
                                            }}
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                            <a
                                                v-for="(show_per_page, show_per_page_index) in showPerPage"
                                                :key="show_per_page_index"
                                                class="dropdown-item"
                                                @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                        </div>
                                    </div>
                                    <a :href="`${this.dataUrl}?${queryString}&excel=download`" target="_blank"
                                        class="btn btn-success btn-sm ml-2">
                                        <i class="las la-file-excel"></i> Excel
                                    </a>
                                    <a href="javascript:void(0)"
                                       @click.prevent="refreshTable"
                                       class="btn btn-danger btn-sm mr-1">
                                        <i class="la la-refresh"></i> Refresh
                                    </a>
                                </div>
                                <div class="col-sm-12 col-md-2 text-right">
                                    <button class="btn btn-primary btn-sm" @click="addBillReceive"><i
                                        class="las la-plus-circle"></i> Add New
                                    </button>
                                </div>
                            </div>
                            <template>
                                <div class="row">
                                    <div class="col-sm-12 col-md-12">
                                        <div class="table-container table-responsive">
                                            <table class="table table-bordered table-sm table-head" id="app-table">
                                                <thead>
                                                <tr>
                                                    <th class="text-center table-title bg-primary text-white"
                                                        v-for="(column, index) in options.columns"
                                                        :key="index" v-if="column.isVisible">
                                                        {{ column.title }}

                                                        <template v-if="column.orderable">
                                                            <span class="pull-right cursor-pointer"
                                                                v-if="options.request.orderDir === 'asc' && options.request.orderBy === column.key"
                                                                @click.prevent="orderable(column)">
                                                                &#8595;
                                                            </span>
                                                            <span class="pull-right cursor-pointer"
                                                                  v-else-if="options.request.orderDir === 'desc' && options.request.orderBy === column.key"
                                                                  @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                            <span class="pull-right cursor-pointer"
                                                                  v-else
                                                                  @click.prevent="orderable(column)">
                                                                &#8593;
                                                            </span>
                                                        </template>
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <loader v-if="options.loader" :columns="options.columns"/>
                                                <tr v-else v-for="(row, row_index) in options.responseData"
                                                    :key="row_index">
                                                    <td v-for="(column, column_index) in options.columns"
                                                        :key="column_index" v-if="column.isVisible">

                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(options.meta.from) + (parseInt(row_index)+1)) }}
                                                        </template>
                                                        <template v-else-if="column.key === 'bill_type'">
                                                            {{
                                                                row.bill?.bill_type +
                                                                (row.tr_bill_type
                                                                ? ` (${row.tr_bill_type?.name})`
                                                                : '') +
                                                                ([2, 3].includes(parseInt(row.tt_rtgs))
                                                                ? parseInt(row.tt_rtgs) === 2
                                                                    ? ' (TT Payment)'
                                                                    : ' (RTGS Payment)'
                                                                : '') +
                                                                (parseInt(row.freight_mode) > 0
                                                                ? getFreightMode(row.freight_mode)
                                                                : '')
                                                            }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'bill_no'">
                                                                <template v-if="parseInt(row.bill_receive_type) === 22">
                                                                    {{ row.subject !== null ? row.subject?.import_master?.transp_doc_no1 : ''}}
                                                                </template>
                                                                <template v-else-if="parseInt(row.bill_receive_type) === 23">
                                                                    {{ row.subject !== null ? row.subject?.export_master?.bl_no : ''}}
                                                                </template>
                                                                <template v-else>

                                                                    <template v-if="row.com_invoice.length > 0">
                                                                        <div class="scrollable-cell" v-html="addNewLine(row.com_invoice.map(item => item.invoice_no).join(', '))"></div>
                                                                        <!-- {{ addNewLine(row.com_invoice.map(item => item.invoice_no).join(', ')) }} -->
                                                                    </template>
                                                                    <template v-else-if="row.invoice.length > 0">
                                                                        <div class="scrollable-cell">{{ row.invoice.map(item => item.invoice).join(', ') }}</div>

                                                                    </template>
                                                                    <template v-else>
                                                                        {{ row.code }}
                                                                    </template>
                                                                </template>

                                                            </template>

                                                            <template v-else-if="column.key === 'bill_of_date'">
                                                                {{ dateFormat(row.bill_of_date) }}
                                                            </template>
                                                            <template v-else-if="column.key === 'created_at'">
                                                                {{ dateFormat(row.created_at) }}
                                                            </template>

                                                            <template v-else-if="column.key === 'buyer_name'">
                                                                {{ row.buyer_id ? attributes.buyers[row.buyer_id]?.b_name : null }}
                                                            </template>
                                                            <template v-else-if="column.key === 'courier' && options.filter.bill_type_id == 10">
                                                                {{ row.supplier?.short_name }}
                                                            </template>
                                                            <template v-else-if="column.key === 'supplier'">
                                                                <template v-if="row.supplier_id">
                                                                    <span v-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ row.supplier?.sup_name }}</span>
                                                                    <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ row.supplier?.name  }}</span>
                                                                    <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ row.supplier?.vehicle_no  }}</span>
                                                                    <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">
                                                                        {{ row.supplier?.short_name }}<br>
                                                                        {{ row.import_supplier }}
                                                                    </span>
                                                                    <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ row.supplier?.name }}</span>
                                                                    <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ row.supplier?.company_name }}</span>
                                                                    <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ row.supplier?.agent_name }}</span>
                                                                    <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Suppliers'">{{ row.supplier?.name }}</span>
                                                                    <span v-else-if="(row.supplier_type).replace(/\\/g, '-') == 'App-Models-OS-Unit'">{{ row.supplier?.unit_name }}</span>
                                                                </template>
                                                                <template v-else-if="row.local_supplier_id">
                                                                    {{`${row.local_supplier?.name} `}}
                                                                    <span class="text-success">(Local Supplier)</span>
                                                                    </template>
                                                                <template v-else>
                                                                    <span class="text-danger">{{ row.supplier_name }}</span>
                                                                </template>
                                                                <span v-if="row.vehicle_no"><br>({{ row.vehicle_no.vehicle_no }})</span>
                                                            </template>
                                                            <template v-else-if="column.key === 'amount'">
                                                                <span style="float:left;">{{row.currency_data.currency_symbol}}</span>
                                                                <span style="float:right;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.amount) }}</span>

                                                            </template>
                                                            <template v-else-if="column.key === 'created_by'">
                                                                {{ row.author_id ? row.author.name : row.submitted_by.name }}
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
                                                        <template v-else-if="column.type === 'component'">
                                                            <component
                                                                :is="column.componentName"
                                                                :item="row"
                                                                :index="row_index"
                                                            />
                                                        </template>
                                                        <template v-else-if="column.type === 'action'">
                                                        </template>
                                                        <template v-else-if="column.type === 'custom-html'">
                                            <span :class="column.className"
                                                  v-html="column.modifier(row[column.key], row)"></span>
                                                        </template>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="row row-pagination" v-if="options.loader === false">
                                    <div class="col-sm-12 col-md-12">
                                        <nav aria-label="Page navigation example">
                                            <ul class="pagination justify-content-center">
                                                <li class="page-item"
                                                    :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                    <a class="page-link"
                                                       @click.prevent="getDataLoad(options.links.first)">
                                                        <i class="las la-angle-double-left"></i> First
                                                    </a>
                                                </li>
                                                <li class="page-item"
                                                    :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                                    <a class="page-link"
                                                       @click.prevent="getDataLoad(options.links.prev)"
                                                       title="Previous">
                                                        <i class="las la-angle-left"></i>
                                                    </a>
                                                </li>

                                                <template v-for="(pagination, pagination_index) in options.links.pagination_links">
                                                    <li :key="pagination_index" class="page-item" :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                        <a class="page-link"
                                                           @click.prevent="getDataLoad(pagination.url)">
                                                            {{ pagination.label }}
                                                        </a>
                                                    </li>
                                                </template>


                                                <li class="page-item"
                                                    :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                    <a class="page-link" title="Next"
                                                       @click.prevent="getDataLoad(options.links.next)">
                                                        <i class="las la-angle-right"></i>
                                                    </a>
                                                </li>
                                                <li class="page-item"
                                                    :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                                    <a class="page-link"
                                                       @click.prevent="getDataLoad(options.links.last)">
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

            </div>
        </div>



        <!--Start ::  bill Receive Edit Modal -->
        <div id="right_modal_item" v-if="supplierInvoice" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width:95% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="supplierInvoice = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" :data-original-title="modalTitle">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">{{ modalTitle }}</h5>
                        <button type="button" class="close" @click="supplierInvoice = false" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row" v-if="costCenterToggle">
                            <div class="col-12 pt-0 px-0">
                                <h4 class='bg-danger p-2 text-center'>
                                    Please contact with Mr. Moniruzzaman (01737435633, Ext: 1107) at Finance Department regarding Cost Center Selection
                                </h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4 pb-0">
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.bill_receive_type" id="bill_receive_type" :options="billTypeList" @input="set_bill_type()"
                                                label="bill_type" :reduce="(bill_type) => bill_type.id"
                                                placeholder="Choose Bill Receive..."></v-select>
                                    <label :for="'bill_receive_type'">Bill Type</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="parseInt(fields.bill_receive_type) === 1">
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.transport_bill_type" id="transport_bill_type" :options="attributes.transport_bill_types"
                                                label="name" :reduce="(bill_type) => bill_type.id"
                                                placeholder="Choose Bill Name..."></v-select>
                                    <label :for="'transport_bill_type'">Bill Name</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="[9, 10].includes(parseInt(fields.bill_receive_type))"> <!-- 9 => FREIGHT CHARGE IMPORT, 10 => FREIGHT CHARGE EXPORT -->
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.freight_mode" id="freight_mode" :options="attributes.freight_modes"
                                                label="label" :reduce="(item) => item.value"
                                                placeholder="Choose Freight Mode..."></v-select>
                                    <label :for="'freight_mode'">Freight Mode</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="parseInt(fields.bill_receive_type) === 58">
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.service_support_bill_type" id="service_support_bill_type" :options="attributes.service_support_bill_types"
                                                label="name" :reduce="(bill_type) => bill_type.id"
                                                placeholder="Choose Bill Name..."></v-select>
                                    <label :for="'service_support_bill_type'">Service Support Bill Name</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="fields.bill_receive_type && parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).tt_rtgs) === 1">
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.tt_rtgs" id="tt_rtgs" :options="ttRtgsList"
                                                label="key" :reduce="(tr) => tr.value"
                                                placeholder="Select Please..."></v-select>
                                    <label :for="'tt_rtgs'">TT/RTGS</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="parseInt(fields.bill_receive_type) === 1">
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.department_id" :options="attributes.departments" id="hr_department_id"
                                                label="hr_department_name" :reduce="(dept) => dept.hr_department_id"
                                                placeholder="Select Please..."></v-select>
                                    <label :for="'hr_department_id'">Department</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.unit_id" :options="unitList" @input="getCostCenter"
                                                label="hr_unit_name" :reduce="unit_id=>unit_id.hr_unit_id"
                                                :id="'unit_id'"></v-select>
                                    <label :for="'unit'">Unit</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="[9,10].includes(parseInt(fields.bill_receive_type))">
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.buyer_id" :options="Object.values(attributes.buyers)"
                                                label="b_name" :reduce="buyer=>buyer.b_id"
                                                :id="'buyer_id'"></v-select>
                                    <label :for="'buyer_id'">Buyer</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="[10].includes(parseInt(fields.bill_receive_type))">
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <input type="text" readonly v-model="fields.import_supplier" class="form-control" id="import_supplier" />
                                    <label for="import_supplier">Supplier</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="[10].includes(parseInt(fields.bill_receive_type))">
                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                    <input type="text" readonly v-model="fields.season" class="form-control" id="season" />
                                    <label for="season">Season</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="costCenterToggle">
                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.cost_center_id"
                                        :options="cost_center_list" @change="getSubCostCenter" @input="getSubCostCenter"
                                        label="name"
                                        :reduce="cost_centers=>cost_centers.id"
                                        placeholder="Select Cost Center"
                                        :id="'cost_center_id'">
                                    </v-select>
                                    <label :for="'cost_center_id'">Cost Center</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" v-if="subCostCenterToggle">
                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                    <v-select v-model="fields.sub_cost_center_id"
                                        :options="sub_cost_center_list"
                                        label="name"
                                        placeholder="Select Sub Cost Center"
                                        :reduce="sub_cost_centers=>sub_cost_centers.id"
                                        :id="'sub_cost_center_id'">
                                    </v-select>
                                    <label :for="'sub_cost_center_id'">Sub Cost Center</label>
                                </div>
                            </div>
                            <div class="col-2 pb-0" style="position:relative;">
                                <div class="form-group has-float-label has-required">
                                    <input type="text" class="form-control" v-model="fields.invoice_no" id="invoice_no"/>
                                    <label for="invoice_no">{{ parseInt(fields.bill_receive_type) === 1 ? 'Invoice No' : 'Supplier Invoice No' }}</label>

                                </div>
                                <i class="fa fa-refresh generatebtn" @click="generateInvoiceNo"></i>
                            </div>
                            <div class="col-2 pb-0">
                                <div class="form-group has-float-label has-required">
                                    <input type="date" class="form-control" v-model="fields.bill_of_date" id="bill_of_date"/>
                                    <label for="bill_of_date">{{ parseInt(fields.bill_receive_type) === 1 ? 'Invoice Date' : 'Supplier Invoice Date' }}</label>
                                </div>
                            </div>


                            <!-- <div class="col-3 pb-0" v-if="fields.bill_receive_type == '1'">
                                <div class="form-group has-float-label v-tag-custom-style">
                                    <vue-tags-input v-model="truck" :tags="truck_no"
                                                    @tags-changed="newTags => truck_no = newTags"
                                                    placeholder="Truck No"/>
                                    <label for="Truck No">Truck No (Multiple)</label>
                                </div>
                            </div> -->

                            <template v-if="insurance">
                                <div class="col-3 pb-0" style="position:relative;">
                                    <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                        <v-select v-model="fields.insurance_company_id" @input="fetchInsuranceList" :options="supplier_list" id="insurance_company_id" label="name" :reduce="(sup) => sup.id" placeholder="Select Please..."></v-select>
                                        <!-- <v-select v-model="fields.insurance_company_id" @input="fetchInsuranceList" :options="attributes.insurance_companies"
                                        label="company_name" :reduce="company=>company.id" id="insurance_company_id">
                                        </v-select> -->
                                        <label :for="'supplier'">Insurance Company</label>
                                    </div>
                                    <a @click="insuranceListModal = true" class="text-success" style="position:absolute;right:20px;top:-7px;">Insurance List</a>
                                </div>

                            </template>
                            <template v-else>
                                <template v-if="fields.bill_receive_type">
                                    <!-- <template v-if="fields.transport_bill_type && parseInt(attributes.transport_bill_types.find(item => parseInt(item.id) === parseInt(fields.transport_bill_type)).ledger_type) === 1"> -->
                                    <template v-if="fields.bill_receive_type == 1 && ![8,9].includes(parseInt(fields.transport_bill_type))">
                                        <div class="col-3 pb-0">
                                            <div class="form-group has-float-label has-required" >
                                                <v-select v-model="fields.vehicle_id" :options="attributes.vehicles" id="vehicle_id"
                                                        label="vehicle_no" :reduce="(vehicle) => parseInt(vehicle.id)"
                                                        placeholder="Select Please..."></v-select>
                                                <label for="vehicle_id">Vehicle</label>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- <template v-if="fields.bill_receive_type > 1 || (fields.transport_bill_type && parseInt(attributes.transport_bill_types.find(item => parseInt(item.id) === parseInt(fields.transport_bill_type)).ledger_type) == 2)">
                                        <template v-if="custom_supplier">
                                            <div class="col-md-3 pr-1">
                                                <div class="form-group has-float-label has-required pr-0"
                                                style="margin-bottom: 0px;">
                                                    <input type="text" class="form-control" id="supplier_name"
                                                        v-model="fields.supplier_name" placeholder="Supplier Name" autocomplete="off"
                                                        style="border-radius: 5px;height:30px;"/>
                                                    <label for="'supplier_name'">Supplier</label>
                                                </div>
                                                <a @click="custom_supplier = false;fields.supplier_name = null;" class="text-success" style="position:absolute;right:20px;top:-7px;">Regular</a>
                                            </div>
                                        </template>
                                        <template v-else>
                                            <div class="col-3 pb-0" style="position:relative;">
                                                <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                    <v-select v-model="fields.supplier_id" :options="billWiseSupplierList" id="supplier_id"
                                                            label="name" :reduce="(sup) => parseInt(sup.id)"
                                                            placeholder="Select Please..."></v-select>
                                                    <label for="supplier_id">{{[9,10].includes(parseInt(fields.bill_receive_type)) ? 'Shipping Company' : 'Supplier'}}</label>
                                                </div>
                                                <a @click="custom_supplier = true;fields.supplier_id = null;" class="text-success" style="position:absolute;right:20px;top:-7px;">Others</a>
                                            </div>
                                        </template>
                                    </template> -->
                                <template v-if="fields.bill_receive_type > 1 || (fields.transport_bill_type && parseInt(attributes.transport_bill_types.find(item => parseInt(item.id) === parseInt(fields.transport_bill_type)).ledger_type) == 2)">
                                    <!-- Regular Supplier Section (Default) -->
                                    <template v-if="supplierType === null || supplierType === 'regular'">
                                        <div class="col-md-3 pr-1" style="position:relative;">
                                            <!-- Toggle buttons above the dropdown -->
                                            <div style="position:absolute;top:-10px;right:10px;z-index:10;display:flex;gap:10px;">
                                                <a @click="toggleSupplierType('local')" class="text-success" style="cursor:pointer;font-size:12px;">{{[9,10].includes(parseInt(fields.bill_receive_type)) ? '' : 'Local'}}</a>
                                                <a @click="toggleSupplierType('others')" class="text-success" style="cursor:pointer;font-size:12px;">{{[9,10].includes(parseInt(fields.bill_receive_type)) ? '' : 'Others'}}</a>
                                            </div>
                                            
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fields.supplier_id" :options="billWiseSupplierList" id="supplier_id"
                                                        label="name" :reduce="(sup) => parseInt(sup.id)"
                                                        placeholder="Select Please..."></v-select>
                                                <label for="supplier_id">{{[9,10].includes(parseInt(fields.bill_receive_type)) ? 'Shipping Company' : 'Supplier'}}</label>
                                            </div>
                                        </div>
                                    </template>
                                    
                                    <!-- Local Supplier Section -->
                                    <template v-else-if="supplierType === 'local'">
                                        <div class="col-md-3 pr-1">
                                            <!-- Toggle buttons above the input -->
                                            <div style="position:absolute;top:-10px;right:10px;z-index:10;display:flex;gap:10px;">
                                                <a @click="toggleSupplierType('regular')" class="text-success" style="cursor:pointer;font-size:12px;">Regular</a>
                                                <a @click="toggleSupplierType('others')" class="text-success" style="cursor:pointer;font-size:12px;">Others</a>
                                            </div>
                                            
                                            <div class="form-group has-float-label has-required" style="margin-bottom: 0px;">
                                                <v-select v-model="fields.local_supplier_id" :options="localSupplierList" id="local_supplier_id"
                                                        label="name" :reduce="(sup) => parseInt(sup.id)"
                                                        placeholder="Select Please..."></v-select>
                                                <label for="local_supplier_id">Supplier (Local)</label>
                                            </div>
                                        </div>
                                    </template>
                                    
                                    <!-- Others Supplier Section -->
                                    <template v-else-if="supplierType === 'others'">
                                        <div class="col-md-3 pr-1">
                                            <!-- Toggle buttons above the input -->
                                            <div style="position:absolute;top:-10px;right:10px;z-index:10;display:flex;gap:10px;">
                                                <a @click="toggleSupplierType('regular')" class="text-success" style="cursor:pointer;font-size:12px;">Regular</a>
                                                <a @click="toggleSupplierType('local')" class="text-success" style="cursor:pointer;font-size:12px;">Local</a>
                                            </div>
                                            
                                            <div class="form-group has-float-label has-required pr-0"
                                                style="margin-bottom: 0px;">
                                                <input type="text" class="form-control" id="supplier_name"
                                                    v-model="fields.supplier_name" placeholder="Supplier Name" autocomplete="off"
                                                    style="border-radius: 5px;height:30px;"/>
                                                <label for="supplier_name">Supplier (Others)</label>
                                            </div>
                                        </div>
                                    </template>
                                </template>
                                </template>
                            </template>

                            <template v-if="fields.bill_receive_type && parseInt(fields.bill_receive_type) !== 1">
                                <div class="col-md-3 pb-0 " v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) !== 3">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="fields.is_draft" :options="drafts" label="key"
                                            :reduce="(dr) =>dr.value" id="is_draft" placeholder="Search ...">
                                            <template slot="no-options">
                                                Type to search ...
                                            </template>
                                        </v-select>
                                        <label for="is_draft">Draft Bill</label>
                                    </div>
                                </div>
                                <div class="col-md-3 pb-0 " v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) !== 3">
                                    <div class="form-group has-float-label">
                                        <v-select v-model="source_id" :filterable="false" @input="setSelected" :options="commercial_invoice_list" label="invoice_no"
                                            :reduce="(invoice) =>invoice.invoice_no" @search="onInvoiceSearch" id="commercial_invoice" placeholder="Search ...">
                                            <template slot="no-options">
                                                Type to search ...
                                            </template>
                                        </v-select>
                                        <label for="commercial_invoice">
                                            <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) === 1">
                                                BL No
                                            </template>
                                            <template v-else>
                                                Commercial Invoice
                                            </template>
                                        </label>
                                    </div>
                                </div>
                            </template>

                            <div class="col-3 pb-0 mt-2" style="margin-bottom: 0px;">
                                <div class="row">
                                    <div class="col-md-8 pr-1 pt-1">
                                        <div class="form-group has-float-label has-required pr-0 mb-0">
                                            <input type="text" class="form-control text-right" id="amount"
                                                    v-model="fields.amount" placeholder="Amount" autocomplete="off"
                                                    required
                                                    style="border-radius: 5px;height:30px;"/>
                                            <label for="amount">Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 pl-0 pt-1">
                                        <div class="form-group has-float-label has-required pl-0"
                                            style="margin-bottom: 0px;">
                                            <v-select
                                                v-model="fields.currency"
                                                background-color="white"
                                                :options="attributes.currencies"
                                                label="currency_name"
                                                :reduce="(currency) => parseInt(currency.id)"
                                            ></v-select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-3 pb-0" style="margin-bottom: 0px;">
                                <div class="form-group has-float-label">
                                    <input type="file" class="form-control"
                                            style="line-height: 17px; margin-bottom: 0px;"
                                            @change="onFileChange($event)" id="files" ref="files"
                                            multiple="multiple"/>
                                    <label :for="'file_path'">File</label>
                                </div>
                            </div>

                            <div class="col-3" style="margin-top: 0px;">
                                <div class="form-group has-float-label" :class="Number(fields.amount) > 500000 ? 'has-required' : ''" style="margin-bottom: 0px;">
                                    <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                        <textarea class="form-control" rows="1" :id="'remarks'"
                                                    v-model="fields.remarks"></textarea>
                                        <label :for="'remarks'">Remarks</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2" style="margin-top: 0px;">
                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                    <v-select  v-model="fields.iou_adjust" @input="fields.iou_id = fields.iou_adjust === 1 ? '' : fields.iou_id"
                                                :options="iou_adjust" label="key" id="iou_adjust" :reduce="(iou) => iou.value"
                                                placeholder="Select Please..."/>
                                    <label :for="'iou_adjust'">IOU Adjustment</label>
                                </div>
                            </div>
                            <div class="col-2"  style="margin-top: 0px;" v-if="fields.iou_adjust === 2">
                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                    <v-select  v-model="fields.iou_id"
                                                :options="iou_list" label="iou_code" id="iou_id" :reduce="(iou) => iou.id"
                                                placeholder="Select Please..."/>
                                    <label :for="'iou_id'">IOU</label>
                                </div>
                            </div>
                            <div class="col-6 border border-dark mb-2" v-if="modalType=='Update' && fields.bill_receive_file.length > 0"
                                    style="margin-top: 0px;">
                                <li v-for="(file,i) in fields.bill_receive_file" :key="i">
                                    <a :href="file.file_path" class="link-success"
                                        target="_blank">{{ file.file_name }}</a>
                                    <br/>
                                </li>
                            </div>
                            <div class="col-md-12" v-if="fields.commercial_invoice.length > 0">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th class="text-center">SL</th>
                                            <th class="text-center">Unit</th>
                                            <th class="text-center">
                                                <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) === 1">
                                                    BL No
                                                </template>
                                                <template v-else>
                                                    Commercial Invoice
                                                </template>
                                            </th>
                                            <th class="text-center">
                                                <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) === 1">
                                                    BL Date
                                                </template>
                                                <template v-else>
                                                    Commercial Invoice Date
                                                </template>
                                            </th>
                                            <th class="text-center">
                                                <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) === 1">
                                                    Incoterm
                                                </template>
                                                <template v-else>
                                                    BL No
                                                </template>
                                            </th>
                                            <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) === 2">
                                                <th class="text-center">Bl Date</th>
                                            </template>
                                            <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) === 1">
                                                <th class="text-center">Bill No</th>
                                            </template>
                                            <template v-if="parseInt(fields.bill_receive_type) === 10">
                                                <th class="text-center">Amount (BDT)</th>
                                                <th class="text-center">
                                                    <input type="text" class="form-control" v-model="fields.rate" @input="setRate" placeholder="Rate">
                                                </th>
                                                <th class="text-center">Amount (USD)</th>
                                            </template>

                                            <th class="text-center"><i class="fa fa-trash"></i></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(inv,i) in fields.commercial_invoice" :key="i">
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ unitList.find((item) => parseInt(item.hr_unit_id) === parseInt(inv.unit_id))?.hr_unit_short_name }}</td>
                                            <td class="text-center">{{ inv.invoice_no }}</td>
                                            <td class="text-center">{{ inv.invoice_date }}</td>
                                            <td class="text-center">
                                                <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) === 1">
                                                    {{ inv.incoterm }}
                                                </template>
                                                <template v-else>
                                                    {{ inv.bl_no }}
                                                </template>
                                            </td>
                                            <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) === 2">
                                                <td class="text-center">{{ inv.bl_date }}</td>
                                            </template>
                                            <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(fields.bill_receive_type)).section_type) === 1">
                                                <td class="text-center">
                                                    <input type="text" :id="`bill_no${i}`" v-model="inv.bill_no" class="form-control" />
                                                </td>
                                            </template>
                                            <template v-if="parseInt(fields.bill_receive_type) === 10">
                                                <td>
                                                    <input type="number" min="1" class="form-control text-right" :id="'amount-'+i"
                                                                v-model="inv.amount" @input="calculateDollarAmount(inv)"
                                                                autocomplete="off" required/>
                                                </td>
                                                <td>
                                                    <input type="number" min="1" class="form-control text-right" :id="'amount-'+i"
                                                                v-model="inv.rate" @input="calculateDollarAmount(inv)"
                                                                autocomplete="off"/>
                                                </td>
                                                <td>
                                                    <input type="number" min="1" class="form-control text-right" :id="'dollar_amount-'+i"
                                                                v-model="inv.dollar_amount" @input="calculateBDTAmount(inv)"
                                                                autocomplete="off" readonly>
                                                </td>
                                            </template>
                                            <td class="text-center"><button class="btn btn-sm btn-danger" @click="fields.commercial_invoice.splice(i,1);sumTotal();"><i class="fa fa-trash"></i></button></td>
                                        </tr>
                                        <template v-if="parseInt(fields.bill_receive_type) === 10">
                                            <tr>
                                                <td colspan="6" class="text-right"><b>Total</b></td>
                                                <td class="text-right"><b>{{ fields.amount }}</b></td>
                                                <td></td>
                                                <td class="text-right"><b>{{ fields.dollar_amount }}</b></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-md-12"  v-if="fields.bill_receive_type">
                                <template v-if="fields.transport_bill_type">
                                    <template v-if="parseInt(attributes.transport_bill_types.find(item => parseInt(item.id) === parseInt(fields.transport_bill_type)).ledger_type) === 1">
                                        <table class="table table-bordered table-sm">
                                            <tbody>
                                                <tr>
                                                    <td>Description</td>
                                                    <td>Amount</td>
                                                    <td>Action</td>
                                                </tr>
                                                <tr v-for="(invoice_information,i) in fields.invoice_information"
                                                    :key="i">
                                                    <td>
                                                        <input type="text" class="form-control" :id="'description-'+i"
                                                                v-model="invoice_information.description"
                                                            autocomplete="off" required/>
                                                    </td>
                                                    <td>
                                                        <input type="number" min="0" class="form-control text-right" :id="'amount-'+i"
                                                                v-model="invoice_information.amount" @input="calculateTotalAmount"
                                                                autocomplete="off" required/>
                                                    </td>
                                                    <td>
                                                        <button v-if="i !== 0" type="button"
                                                            class="btn btn-xs btn-danger text-white"
                                                            @click="removeBillRecieveRow(i)">
                                                        <i class="ace-icon fa fa-trash"></i>
                                                    </button>

                                                    <button type="button" v-if="i == 0"
                                                            class="btn btn-xs btn-success text-white"
                                                            @click="addBillRecieveRow">
                                                        <i class="ace-icon fa fa-plus"></i>
                                                    </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </template>
                                </template>
                                <template v-else>
                                    <template v-if="parseInt(fields.bill_receive_type) === 10 || parseInt(fields.bill_receive_type) === 15">
                                        <table class="table table-bordered table-sm">
                                            <tbody>
                                                <tr>
                                                    <td>Description</td>
                                                    <td>Amount</td>
                                                    <td>Action</td>
                                                </tr>
                                                <tr v-for="(invoice_information,i) in fields.invoice_information"
                                                    :key="i">
                                                    <td>
                                                        <input type="text" class="form-control" :id="'description-'+i"
                                                                v-model="invoice_information.description"
                                                            autocomplete="off" required/>
                                                    </td>
                                                    <td>
                                                        <input type="number" min="0" class="form-control text-right" :id="'amount-'+i"
                                                                v-model="invoice_information.amount"
                                                                autocomplete="off" required/>
                                                    </td>
                                                    <td>
                                                        <button v-if="i !== 0" type="button"
                                                            class="btn btn-xs btn-danger text-white"
                                                            @click="removeBillRecieveRow(i)">
                                                        <i class="ace-icon fa fa-trash"></i>
                                                    </button>

                                                    <button type="button" v-if="i == 0"
                                                            class="btn btn-xs btn-success text-white"
                                                            @click="addBillRecieveRow">
                                                        <i class="ace-icon fa fa-plus"></i>
                                                    </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </template>
                                </template>
                            </div>
                            <!-- <div class="col-6" style="margin-top: 0px;">
                                <button type="button" class="btn btn-sm btn-success text-white" @click="invoice">
                                    Invoice<i class="ace-icon fa fa-plus"></i></button>
                            </div> -->

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger btn-sm mr-2" data-toggle="tooltip" data-dismiss="modal"
                            @click="supplierInvoice = false"><i class="las la-times"></i> Close
                        </button>
                        <button type="button" class="btn btn-primary btn-sm text-white"
                            @click="modalType === 'Add' ? save() : update()" :disabled="btnDisable">
                            <i v-if="btnLoader" class="fa fa-spinner fa-spin"></i> <i v-else class="fa fa-save"></i>
                           {{ modalType === 'Add' ? 'Save' : 'Update' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!--END ::  bill Receive Edit modal -->


        <!-- Start :: Invoice Modal -->
        <div id="splTrack-modal" v-if="invoiceDialog" role="dialog" aria-labelledby="sizeLabel"
                class="modal fade show"
                style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
                aria-modal="true">
            <div role="document" class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Invoice</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row" v-for="(invoice_information,i) in fields.invoice_information"
                                        :key="i">
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'invoice-'+i"
                                                    v-model="invoice_information.invoice" placeholder="Invoice"
                                                    autocomplete="off" required/>

                                            <label :for="'invoice-'+i">Invoice</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px;">
                                            <input type="date" class="form-control" :id="'invoice_date-'+i"
                                                    v-model="invoice_information.invoice_date"
                                                    placeholder="Invoice Date" autocomplete="off" required/>
                                            <label :for="'invoice_date-'+i">Invoice Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'description-'+i"
                                                    v-model="invoice_information.description"
                                                    placeholder="Invoice Date" autocomplete="off" required/>
                                            <label :for="'description-'+i">Description</label>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group has-float-label has-required"
                                                style="margin-bottom: 0px;">
                                            <input type="number" min="0" class="form-control text-right" :id="'amount-'+i"
                                                    v-model="invoice_information.amount"
                                                    placeholder="Invoice Date" autocomplete="off" required/>
                                            <label :for="'amount-'+i">Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-md-1">
                                        <button v-if="i !== 0" type="button"
                                                class="btn btn-xs btn-danger text-white"
                                                @click="removeBillRecieveRow(i)">
                                            <i class="ace-icon fa fa-trash"></i>
                                        </button>

                                        <button type="button" v-if="i == 0"
                                                class="btn btn-xs btn-success text-white"
                                                @click="addBillRecieveRow">
                                            <i class="ace-icon fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <b>Total: {{ fields.invoice_information.reduce((total,invoice) => parseFloat(total) + parseFloat(invoice.amount||0),0) }}</b>
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                                data-original-title="Back" class="btn btn-danger btn-sm"
                                @click="closeButton">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Invoice Modal -->

        <!-- Start ::Approval Confirmation Modal -->
        <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
             aria-modal="true">
            <div role="document" class="modal-dialog modal-md">
                <div class="modal-content">
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <h4>Do you want to send for approval?</h4>
                                    </div>
                                    <div class="col-md-12 pl-0 pt-1" v-if="[10].includes(parseInt(fieldsConfirm.bill_receive_type))">
                                        <div class="form-group has-float-label has-required pl-0" style="margin-bottom: 0px;">
                                            <v-select v-model="fieldsConfirm.merchandiser_id" background-color="white" id="merchandiser_id"
                                                :options="attributes.merchandisers" label="name" :reduce="(user) => parseInt(user.id)"></v-select>
                                            <label for="merchandiser_id">Merchandiser</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12 text-center pt-3">
                                        <button type="button" class="btn btn-danger btn-sm mr-5 text-white" @click="confirmDialog = false">
                                        <i class="fa fa-times" aria-hidden="true"></i> Close</button>

                                        <button type="button" class="btn btn-success btn-sm text-white" :disabled="btnDisable"
                                        @click="statusChange()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> Confirm</button>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
        <!-- End ::Approval Confirmation Modal -->

        <!-- Start :: Expense Dialog Modal -->
        <div id="splTrack-modal" v-if="expenseDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
             style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
             aria-modal="true">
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
                                        <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'expense-head'"
                                                   v-model="fieldsConfirm.expense_head" placeholder="Expense Head"
                                                   autocomplete="off" required/>
                                            <label :for="'expense-head'">Expense Head</label>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group has-float-label has-required"
                                             style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" :id="'cost-center'"
                                                   v-model="fieldsConfirm.cost_center" placeholder="Cost Center"
                                                   autocomplete="off" required/>
                                            <label :for="'cost-center'">Cost Center</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                               data-original-title="Back" class="btn btn-success btn-sm" @click="expenseCostChange">Confirm</a>

                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                               data-original-title="Back" class="btn btn-danger btn-sm" @click="closeButton">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Expense Dialog Modal -->

        <!-- bill Receive history modal -->
        <div id="right_modal_item" v-if="billReceiveHistoryDialog" role="dialog" aria-labelledby="right_modal_item"
             class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 40% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="billReceiveHistoryDialog=false" data-toggle="tooltip"
                           data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Bill Receive Tracking</h5>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="container">
                            <div class="panel iq-card-block iq-card-stretch iq-card-height" style="height: calc(100% - 10px);">
                                <div class="panel-body">
                                    <template v-if="billReceiveHistoryLoader">
                                        <div class="col-md-12 text-center py-5">
                                            <i class="fa fa-spinner fa-spin text-primary fa-3x"></i>
                                        </div>
                                    </template>
                                    <template v-else>
                                        <ul class="speciality-list m-0 p-0">
                                            <template v-if="billReceiveHistoryData.length > 0">
                                                <li v-for="(data,i) in billReceiveHistoryData" :key="i" class="d-flex mb-4 align-items-center">
                                                    <div class="user-img img-fluid">
                                                        <a href="#" :class="data.bg" style="padding-top:4px;">
                                                            <i :class="data.icon" style="font-size:20px;"></i>
                                                        </a>
                                                    </div>
                                                    <div class="media-support-info ml-3">
                                                        <h6 style="text-transform:uppercase;font-size:10px;">
                                                        {{data.stage}}
                                                        <small class="float-right mt-1 text-dark" style="font-size:9px;">{{ data.send_date }}</small>
                                                        </h6>
                                                        <small><b>Notified To:</b> {{data.notified_user}}</small>
                                                        <template v-if="data.status !== 'Pending'">
                                                            <h6  style="text-transform:capitalize !important;font-size:10px;"><b class="text-dark">{{ data.status }} By </b>- {{ data.approver }}
                                                                <small class="float-right mt-1 text-dark" style="font-size:9px;">{{ data.approve_date }}</small>
                                                            </h6>
                                                            <span class="mb-0">
                                                            <blockquote style="font-size:10px;"><b>Remarks:</b> {{ data.comment }}</blockquote>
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
        <!-- bill Receive history modal -->

        <div id="right_modal_item" v-if="insuranceListModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block">
            <div class="modal-dialog modal-lg right-modal-width" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="insuranceListModal = false" data-toggle="tooltip" data-dismiss="modal"
                            data-placement="top" title="" data-original-title="Back to Consignment List">
                            <i class="las la-chevron-right"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Insurance Submission List</h5>
                        <button type="button" class="close" @click="insuranceListModal = false" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-content-result content-result" id="body_result_section">

                            <table class="table table-sm table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>Check</th>
                                        <th>SL</th>
                                        <th>LC NO.</th>
                                        <th>MC - ADDN</th>
                                        <th>INVOICE VALUE</th>
                                        <th>PREMIUM (BDT)</th>
                                        <th>COVER NO DATE</th>
                                        <th>RECEIPT NO</th>
                                    </tr>
                                    <tr>
                                        <td><input type="checkbox" :checked="checkAll" @change="checkAllInsurance" /></td>
                                        <td></td>
                                        <td>
                                            <input type="text" class="form-control" id="lc_number"
                                                   v-model="insurance_search_params.lc_number" placeholder="Search.." autocomplete="off" />
                                        </td>
                                        <td>
                                            <input type="text" placeholder="Search.." v-model="insurance_search_params.mc_prefix_code" class="form-control" />
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>
                                            <input type="text" placeholder="Search.." v-model="insurance_search_params.receipt_no" class="form-control" />
                                        </td>
                                    </tr>
                                </thead>
                                <tbody>

                                    <template v-if="insuranceListData.length">
                                        <tr>
                                            <td colspan="4"><b>Total</b></td>
                                            <td class="text-right"><b>{{ insuranceListData.reduce((total,item) => parseFloat(total) + (fields.insurance_list.includes(item.id) ? parseFloat(item.amend_value || 0) : 0),0) }}</b></td>
                                            <td class="text-right"><b>{{ insuranceListData.reduce((total,item) => parseFloat(total) + (fields.insurance_list.includes(item.id) ? parseFloat(item.insurance_charge || 0) : 0),0) }}</b></td>
                                            <td colspan="2"></td>
                                        </tr>
                                        <tr v-for="(item,i) in insuranceListData" :key="i">
                                            <td><input type="checkbox" :id="`bci_id_${item.id}`" :name="`bci_id_${item.id}`" v-model="fields.insurance_list" :value="item.id" @change="checkInsurance()" /></td>
                                            <td class="text-center">{{ i+1 }}</td>
                                            <td class="text-center">{{ item.lc_number }}</td>
                                            <td class="text-center">{{ item.mc_prefix_code }}</td>
                                            <td><span style="float:left;">{{ item.currency }}</span> <span style="float:right;">{{ item.amend_value }}</span></td>
                                            <td class="text-right">{{ item.insurance_charge }}</td>
                                            <td class="text-center">{{ item.mc_date }}</td>
                                            <td class="text-center">{{ item.receipt_no }}</td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td class="text-danger text-center">No Data Found</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger btn-sm mr-2" data-toggle="tooltip" data-dismiss="modal"
                            @click="insuranceListModal = false"><i class="las la-times"></i> Close
                        </button>
                        <button class="btb btn-sm btn-success" @click="confirmInsurance()">
                            <i class="fa fa-check-square" aria-hidden="true"></i>
                            Confirm
                        </button>
                    </div>
                </div>
            </div>
        </div>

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
                                <table class="table table-bordered table-sm">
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
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ viewData.supplier?.agent_name }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Suppliers'">{{ viewData.supplier?.name }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-OS-Unit'">{{ viewData.supplier?.unit_name }}</span>
                                                <span v-else-if="viewData.local_supplier_id">
                                                {{ viewData.local_supplier?.name }} (Local Supplier)
                                                </span>
                                                <span v-else>{{ viewData.supplier_name }}</span>
                                            </td>

                                            <td><b>Unit</b></td>
                                            <td>{{ attributes.unitList.find(item => parseInt(item.hr_unit_id) === parseInt(viewData.unit_id))?.hr_unit_short_name }}</td>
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

                                <template v-if="parseInt(viewData.bill_receive_type) === 115 && sampleCourierData.length > 0">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr class="text-center">
                                                <th>Sl</th>
                                                <th>Shipper</th>
                                                <th>Buyer</th>
                                                <th>Destination</th>
                                                <th>WayBillNo</th>
                                                <th>Weight</th>
                                                <th>Rate</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>                                            
                                            <tr v-for="(wbis, wbik) in sampleCourierData" :key="wbik">
                                                <td class="text-center">{{ wbik+1 }}</td>
                                                <td>{{ wbis.shipper }}</td>
                                                <td>{{ wbis.receiver }}</td>
                                                <td>{{ wbis.destination }}</td>
                                                <td class="text-center">{{ wbis.wbn }}</td>
                                                <td class="text-center">{{ wbis.weight }}</td>
                                                <td class="text-right">{{ wbis.rate }}</td>
                                                <td class="text-right">{{ wbis.total }}</td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr class="text-center">
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th>{{ total_wt }}</th>
                                                <th></th>
                                                <th class="text-right">{{ total_amount }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </template>

                                <table class="table table-bordered table-sm ">
                                    <tbody>
                                        <template v-if="viewData.com_invoice.length > 0">
                                            <tr>
                                                <th class="text-center">
                                                    <template v-if="parseInt(billTypeList.find(item => parseInt(item.id) === parseInt(viewData.bill_receive_type)).section_type) === 1">
                                                        BL No
                                                    </template>
                                                    <template v-else>
                                                        Commercial Invoice
                                                    </template>
                                                </th>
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
                                                <td colspan="3" class="text-right"><b>Total</b></td>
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
                                            <td :colspan="viewData.com_invoice.filter(item => item.bill_no !== null).length > 0 ? 3 : 2"><b>Remarks : </b> {{ viewData.remarks }}</td>
                                        </tr>
                                        <tr v-if="viewData.bill_receive_file.length > 0">
                                            <td  :colspan="viewData.com_invoice.filter(item => item.bill_no !== null).length > 0 ? 3 : 2">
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

        <div class="modal right fade show" v-if="historyModal" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog"
         aria-labelledby="right_modal_navbar" style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;" >
            <div class="modal-dialog modal-lg navbar-modal" role="document" >
                <div class="modal-content">
                    <div class="modal-header fixed-head">
                        <a class="view prev_btn" @click="historyModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center" id="navbar-title-right">Bill History</h5>
                    </div>
                    <div class="modal-body">
                        <div class="modal-content-result row px-2" id="content-result"></div>
                    </div>
                </div>
            </div>
        </div>

        <CNFChargeImportModal v-if="CNFChargeImport"  :fields="fields" :agents="billWiseSupplierList" :epzs="attributes.epzs" @hideModal="CNFChargeImport = false" @resoldTableData="getDataLoad" />
        <CNFChargeExportModal v-if="CNFChargeExport"  :fields="fields" @hideModal="CNFChargeExport = false" @resoldTableData="getDataLoad" />

        <InsuranceSubmissionReport v-if="insuranceView" :item="viewData" @hideModal="insuranceView = false" />
        <CNFChargeExportReport v-if="CNFChargeExportView" :item="viewData" @hideModal="CNFChargeExportView = false" />
        <CNFChargeImportReport v-if="CNFChargeImportView" :item="viewData" @hideModal="CNFChargeImportView = false" />
    </div>
</template>
<script>

import StatusComponent from "./components/StatusComponent.vue";
import ActionComponent from "./components/ActionComponent.vue";
import CNFChargeImportModal from "./CNFChargeImportModal";
import CNFChargeExportModal from "./CNFChargeExportModal";
import VueTagsInput from '@johmun/vue-tags-input';
import moment from "moment";
import InsuranceSubmissionReport from "./InsuranceSubmissionReport.vue";
import CNFChargeExportReport from "./CNFChargeExportReport.vue";
import CNFChargeImportReport from "./CNFChargeImportReport.vue";
export default {
    name: "billReceive",
    components: {StatusComponent, ActionComponent, CNFChargeImportModal,CNFChargeExportModal,VueTagsInput,InsuranceSubmissionReport,CNFChargeExportReport,CNFChargeImportReport},
    data() {
        return {
            supplierInvoice:false,
            CNFChargeImport: false,
            CNFChargeExport: false,
            confirmButton: false,
            commentBox: false,
            historyModal: false,
            btnLoader: false,
            btnDisable: false,
            expenseDialog: false,
            confirmDialog: false,
            invoiceDialog: false,
            insurance:false,
            insuranceListModal:false,
            checkAll:false,
            insuranceView:false,
            CNFChargeImportView:false,
            CNFChargeExportView:false,
            url: window.location.origin,
            loading: true,
            // custom_supplier:false,
            supplierType: null, // null or 'regular' = regular, 'local' = local, 'others' = others
            custom_supplier: false, // Keep for backward compatibility
            localSupplierList: [], // Add this array for other suppliers
            viewDialog:false,
            insurance_search:false,
            totalDesserts: 0,
            // options: {},
            filterTypeInput: "",
            iou_adjust:[{key:'No',value:1},{key:'Yes',value:2}],
            enableExcel: false,
            billReceiveDialog: false,
            billReceiveHistoryDialog: false,
            billReceiveHistoryLoader: false,
            dialogDelete: false,
            dialog: false,
            truck_no: [],
            commercial_invoice: [],
            truck: "",
            com_invoice: "",
            tags: [],
            supplierList: [],
            input_suppliers: [],
            insuranceList: [],
            commercial_invoice_list:[],
            viewData:{},
            dialogBranch: false,
            permission: false,
            modalType: "Add",
            modalTitle: "",
            urldata: "",
            urldata2: "",
            billReceiveHistoryData: "",
            selectedBill: "",
            source_id:"",
            costCenterToggle:"",
            subCostCenterToggle:"",
            sampleCourierData: [],
            total_wt: 0,
            total_amount: 0,
            inputField: {
                from_date: "",
                to_date: "",
            },
            statusList: [
                {key: 1, value: "Yes"},
                {key: 0, value: "No"},
            ],
            ttRtgsList: [
                {value: 1, key: "Select Please"},
                {value: 2, key: "TT"},
                {value: 3, key: "RTGS"},
            ],
            drafts: [
                {value: 1, key: "Yes"},
                {value: 2, key: "No"},
            ],
            iou_list:[],
            cost_center_list:[],
            sub_cost_center_list:[],
            billStatus: [                
                {label: 'Pending', value: 0},
                {label: 'Sent to HOD', value: 1},
                {label: 'HOD Rejected', value: 2},
                {label: 'Sent to Merchant', value: 3},
                {label: 'Merchant Rejected', value: 4},
                {label: 'Sent to Audit', value: 5},
                {label: 'Audit Rejected', value: 6},
                {label: 'Sent to Finance', value: 7},
                {label: 'Finance Rejected', value: 8},
                {label: 'Finance Approved', value: 9},
                {label: 'Sent Bill Reveiwer', value: 10},
                {label: 'Bill Reviewer Accept', value: 11},
                {label: 'Bill Reviewer Reject', value: 12},
                {label: 'Audit Review', value: 13},
                {label: 'Finance Reviewer', value: 14},
                {label: 'Finance Rejected', value: 15},
                {label: 'Complete', value: 16},
                {label: 'Sent to CEO', value: 51},
                {label: 'Sent to DMD', value: 52}
            ],
            fields: {
                id: "",
                invoice: "",
                invoice_no:"",
                bill_receive_type: "",
                transport_bill_type: "",
                service_support_bill_type: "",
                amount: "",
                remarks: "",
                commercial_invoice: [],
                btb_master_id: "",
                insurance_company_id: "",
                chart_of_accounts: "",
                truck_no: "",
                supplier_id: "",
                local_supplier_id: null,
                vehicle_id: "",
                unit_id: "",
                currency: "",
                truck: "",
                invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                insurance_list:[],
                bill_of_date:'',
                coa_id:'',
                supplier_name:'',
                department_id:'',
                iou_id:'',
                iou_adjust:1,
                exchange_rate:'',
                tt_rtgs:1,
                is_draft:2,
                cost_center_id:'',
                sub_cost_center_id:'',
                freight_mode: 0,
            },
            fieldsEdit: {
                id: "",
                invoice: "",
                bill_receive_type: "",
                amount: "",
                remarks: "",
                commercial_invoice: "",
                truck_no: "",
                supplier_id: "",
                unit_id: "",
                currency: "",
                truck: "",
                invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                bill_of_date:'',
            },
            import_supplier:null,
            fieldsConfirm: {
                id: "",
                receive_status: "",
                status: "",
                expense_head: "",
                cost_center: "",
                merchandiser_id: "",
            },
            search_params: {
                unit: [],
                items: [],
            },
            search: "",
            billType: [],
            transportNameList: [],
            unitList: [],


            defaultOrder: '',
            checkPerPage: '',
            oldRowIndex: '',
            showPerPage: [
                10, 15, 25, 50, 100, 'All'
            ],
            dataUrl: window.location.origin + '/bill-receive-list',
            options: {
                loader: false,
                title: 'Custom Datatable',
                responseData: [],
                columns: [
                    {
                        title: 'SL',
                        type: 'sl',
                        isVisible: true,
                        orderable: false
                    },
                    {
                        title: 'Unit',
                        type: 'object',
                        key: 'unit',
                        modifier: (item) => item?.hr_unit_short_name,
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Buyer',
                        type: 'text',
                        key: 'buyer_name',
                        // modifier: (item) => item?.buyer_id,
                        isVisible: true,
                        orderable: true,
                    },
                    {
                        title: 'Bill Type',
                        type: 'text',
                        key: 'bill_type',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Invoice No',
                        type: 'text',
                        key: 'invoice_no',
                        isVisible: true,
                        orderable: true
                    },
                    {
                        title: 'Reference No',
                        type: 'text',
                        key: 'bill_no',
                        isVisible: true,
                        orderable: true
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
                        orderable: true,
                    },
                    {
                        title: 'Amount',
                        type: 'text',
                        key: 'amount',
                        isVisible: true,
                        orderable: true,
                        textAlign:'right'
                    },
                    {
                        title: 'Bill Date',
                        type: 'text',
                        key: 'bill_of_date',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: 'Input Date',
                        type: 'text',
                        key: 'created_at',
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: 'Status',
                        type: 'component',
                        key: 'status',
                        componentName: 'StatusComponent',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: 'Generated By',
                        type: 'text',
                        key: 'created_by',
                        isVisible:  this.attributes.super_admin || this.attributes.finance_user || this.attributes.unit_bill_viewer,
                        orderable: false,
                        textAlign:'center'
                    },
                    {
                        title: 'Action',
                        type: 'component',
                        key: 'actions',
                        componentName: 'ActionComponent',
                        isVisible: true,
                        orderable: false,
                        textAlign:'center'
                    }
                ],
                meta: {},
                links: {},
                request: {
                    per_page: 15,
                    search: "",
                    orderBy: "",
                    orderDir: ""
                },
                exports: {
                    csv: '/bill-receive/export-csv',
                    excel: '/bill-receive/export-excel',
                    pdf: '/bill-receive/export-pdf',
                    print: '/bill-receive/export-print',
                },
                filter: {
                    bill_type_id:'',
                    unit_id:'',
                    from_date:'',
                    to_date:'',
                    invoice_no:'',
                    reference_no:'',
                    user_id:'',
                    min_amount:'',
                    max_amount:'',
                    amount:'',
                    transport_bill_type:'',
                    service_support_bill_type: '',
                    insurance_company_id:'',
                    vehicle_id:'',
                    tr_supplier_id:'',
                    other_supplier_id:'',
                    supplier_index:'',
                    local_supplier_index:'',
                    billStatus:'',
                },
            },
            timer: null,
            lcList:[],
            insurance_search_params:{
                lc_number:'',
                mc_prefix_code:'',
                receipt_no:''
            },
            delayTimeout:null,
            commercial_invoice_list:[],
            billTypeList:[]
        };
    },

    props: ["attributes"],
    created() {
        // this.tableData = this.attributes.billReceive;
        this.getUser = this.attributes.getUser;
        this.supplierList = this.attributes.supplier;
        this.input_suppliers = this.attributes.input_suppliers;
        console.log(this.supplierList);
        this.billTypeList = this.attributes.billType;
        // this.transportNameList = this.attributes.transportName;
        this.unitList = this.attributes.unitList;
        this.getIOUList();

        let self = this;
        self.urldata = "billReceive/excel";
        self.urldata2 = "billReceive/pdf";
    },
    mounted() {
        this.getDataLoad();
    },
    watch: {
        'options.request.per_page': function () {
            this.getDataLoad()
        },
        'options.request.search': function () {
            clearTimeout(this.timer)
            this.timer = setTimeout(() => {
                this.options.request = {
                    per_page: 10,
                    search: this.options.request.search,
                    orderBy: "",
                    orderDir: ""
                }
                this.getDataLoad()
            }, 400)

        },
        "options.filter.bill_type_id": function () {
            // console.log(this.options.filter.bill_type_id);
            this.getDataLoad();
        },
        "options.filter.transport_bill_type": function () {
            this.getDataLoad();
        },
        "options.filter.service_support_bill_type": function () {
            this.getDataLoad();
        },
        "options.filter.vehicle_id": function () {
            this.getDataLoad();
        },
        "options.filter.tr_supplier_id": function () {
            this.getDataLoad();
        },
        "options.filter.insurance_company_id": function () {
            this.getDataLoad();
        },
        "options.filter.unit_id": function () {
            this.getDataLoad();
        },

        "options.filter.invoice_no": function () {
            this.getDataLoad();
        },
        "options.filter.reference_no": function () {
            this.getDataLoad();
        },
        "options.filter.user_id": function () {
            this.getDataLoad();
        },
        "options.filter.billStatus": function () {
            this.getDataLoad();
        },
        "options.filter.supplier_index": function () {
            this.options.filter.other_supplier_id = this.supplier_list.find(item => parseInt(item.id) === this.options.filter.supplier_index)?.sup_group;
            if(this.options.filter.other_supplier_id)
            {
                this.getDataLoad();
            }
        },
        "options.filter.local_supplier_index": function () {
            this.options.filter.local_supplier_id = this.local_supplier_list.find(item => parseInt(item.id) === this.options.filter.local_supplier_index)?.sup_id;
            if(this.options.filter.local_supplier_id)
            {
                this.getDataLoad();
            }
        },
        "options.filter.from_date": function () {
            if (this.options.filter.from_date && this.options.filter.to_date) {
                if (Date.parse(this.options.filter.from_date) > Date.parse(this.options.filter.to_date)) {
                    $.notify("The to date must be greater than or equal from date", "error");
                    this.options.filter.to_date = this.options.filter.from_date;
                } else {
                    this.getDataLoad();
                }
            }
        },
        "options.filter.to_date": function () {

            if (this.options.filter.from_date && this.options.filter.to_date) {
                if (Date.parse(this.options.filter.from_date) > Date.parse(this.options.filter.to_date)) {
                    $.notify("The to date must be greater than or equal from date", "error");
                    this.options.filter.to_date = this.options.filter.from_date;
                } else {
                    this.getDataLoad();
                }
            }
        },
        'options.filter.amount': function(newValue) {
            this.getDataLoad();
        },
        "options.filter.min_amount": function () {
            if (parseFloat(this.options.filter.min_amount) >= 0 &&  parseFloat(this.options.filter.max_amount) >= 0) {
                if (parseFloat(this.options.filter.min_amount) <= parseFloat(this.options.filter.max_amount)) {
                    this.getDataLoad();
                } else {
                    $.notify("The minimum amount must be lower than or equal to maximum amount", "error");
                }
            }
        },
        "options.filter.max_amount": function () {
            if (parseFloat(this.options.filter.min_amount) >= 0 &&  parseFloat(this.options.filter.max_amount) >= 0) {
                if (parseFloat(this.options.filter.min_amount) <= parseFloat(this.options.filter.max_amount)) {
                    this.getDataLoad();
                } else {
                    $.notify("The minimum amount must be lower than or equal to maximum amount", "error");
                }
            }
        },

    },
    computed:{
        insuranceListData()
        {

            if (this.insuranceList.length > 0) {
                const insuranceData = Array.from(this.insuranceList).filter((item) => {
                    const anyConditionNonEmpty = Object.values(this.insurance_search_params).some(value => value.trim() !== '');
                    if (!anyConditionNonEmpty) {
                        // If all conditions are empty, return true for all items
                        return true;
                    }
                    return Object.entries(this.insurance_search_params).every(([key, conditionValue]) => {
                        const itemValue = (item[key] || '').toString().toLowerCase(); // Ensure item[key] is a string
                        // Check if condition is non-empty before filtering
                        if (conditionValue.trim() === '') {
                            return true;
                        }
                        return itemValue.includes(conditionValue.toLowerCase().trim());
                    });
                });
                return insuranceData;
            }
            return [];
        },
        billWiseSupplierList()
        {
            return this.input_suppliers;
            
            let suppliers = [];
            if(this.fields.bill_receive_type)
            {
                suppliers = this.supplierList.filter((item) => parseInt(item.st) === parseInt(this.billTypeList.find(item => parseInt(item.id) === parseInt(this.fields.bill_receive_type)).supplier_type));
            }else{
                suppliers = this.supplierList;
            }
            return suppliers;
        },
        supplier_list() {
            let i = 1;
            const suppliers = this.attributes.supplier.map(item => ({
                id: i++,name:item.name,sup_group:item.sup_group
            }));
            return suppliers;
        },
        local_supplier_list() {
            let i = 1;
            const suppliers = this.attributes.local_supplier.map(item => ({
                id: i++,name:item.name, sup_id:item.id
            }));
            return suppliers;
        },
        searchBillWiseSupplierList()
        {
            let suppliers = [];
            if(this.options.filter.bill_type_id)
            {
                suppliers = this.supplierList.filter((item) => parseInt(item.st) === parseInt(this.billTypeList.find(item => parseInt(item.id) === parseInt(this.options.filter.bill_type_id)).supplier_type));
            }else{
                suppliers = this.supplierList;
            }
            return suppliers;
        },
        queryString() {
            // Merge the request and filter options
            const params = new URLSearchParams({
            ...this.options.request,
            ...this.options.filter
            });

            return params.toString(); // Generate query string
        }
    },
    methods: {
        toggleSupplierType(type) {
            // Clear fields when switching
            if (type === 'local') {
                // Switching to local - clear regular/others supplier IDs
                this.fields.supplier_id = null;
                this.fields.supplier_name = null;
                this.fields.local_supplier_id = null;
                this.loadLocalSupplierList();
            } else if (type === 'others') {
                // Switching to others - clear local supplier name
                this.fields.supplier_id = null;
                this.fields.supplier_name = null;
                this.fields.local_supplier_id = null;
                // Make sure localSupplierList is populated
            } else if (type === 'regular') {
                // Switching to regular - clear both
                this.fields.supplier_id = null;
                this.fields.supplier_name = null;
                this.fields.local_supplier_id = null;
            }
            
            // Set the new supplier type
            this.supplierType = type;
            
            // Update custom_supplier for backward compatibility
            this.custom_supplier = type === 'local';
        },
    
        loadLocalSupplierList() {
            // Load other suppliers if not already loaded
            if (this.localSupplierList.length === 0 && this.fields.bill_receive_type) {
                axios.get(`/get-local-suppliers`)
                    .then(response => {
                        this.localSupplierList = response.data.localSuppliers || [];
                    })
                    .catch(error => {
                        console.error('Error loading local suppliers:', error);
                    });
            }
        },
        getFreightMode(freightMode) {
            const mode = this.attributes.freight_modes.find(mode => parseInt(mode.value) === parseInt(freightMode));

            return mode.label ? ' - ' + mode.label : '';
        },
        async getCostCenter(){
            console.log(this.fields.unit_id);
            this.cost_center_list = [];
            this.sub_cost_center_list = [];
            this.costCenterToggle = false;
            this.subCostCenterToggle = false;
            this.fields.cost_center_id = "";
            this.fields.sub_cost_center_id = "";
            if(this.fields.unit_id){
                await axios.get('/get-cost-centers/'+this.fields.unit_id)
                .then((rsp) => {
                    console.log(rsp);
                    this.cost_center_list = rsp.data.cost_center;
                    this.sub_cost_center_list = rsp.data.sub_cost_center;
                    this.costCenterToggle = true;
                })
                .catch((error) => {
                    console.log(error);
                });
            }
        },
        getSubCostCenter(event){
            var subCostCenterToggle2 = this.cost_center_list.find(item => parseInt(item.id) == parseInt(this.fields.cost_center_id)).account_group_id;
            if(subCostCenterToggle2 == null){
                this.subCostCenterToggle = true;
            } else {
                this.subCostCenterToggle = false;
                this.fields.sub_cost_center_id = "";
            }
        },
        getDataLoad(url) {
            this.options.loader = true
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};

            axios.get(url ?? this.dataUrl , {params: Object.assign(this.options.request, this.options.filter)})
                .then((response) => {
                    this.options.responseData = response.data.data
                    this.options.links = response.data.links
                    this.options.meta = response.data.meta
                    this.options.loader = false
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
        },
        expenseCost(data, k) {
            this.fieldsConfirm.id = data.id;
            this.fieldsConfirm.expense_head = data.expense_head;
            this.fieldsConfirm.cost_center = data.cost_center;
            this.fieldsConfirm.index = k;
            this.expenseDialog = true;
        },
        onFileChange(event) {
            this.inputField.files = event.target.files;
        },
        async billReceiveHistory(bill) {
            this.billReceiveHistoryData = [];
            this.billReceiveHistoryDialog = true;
            this.billReceiveHistoryLoader = true;
            await axios.get("/bill-history/" + bill.id).then((response) => {
                this.billReceiveHistoryData = response.data;
                this.billReceiveHistoryLoader = false;

            });
        },
        invoice() {
            $("#billReceiveDialog").modal("hide");
            this.invoiceDialog = true;
        },
        addBillRecieveRow() {
            this.fields.invoice_information.push({invoice: "", invoice_date: "",description:"",amount:""});
        },
        removeBillRecieveRow(index) {
            if (this.fields.invoice_information.length !== 1) {
                this.fields.invoice_information.splice(index, 1);
            }
        },

        setToDate() {
            if (this.inputField.from_date === "") {
                $.notify("From date is required", "error");
                this.inputField.to_date = null;
            } else if (this.inputField.from_date && this.inputField.to_date) {
                if (Date.parse(this.inputField.to_date) < Date.parse(this.inputField.from_date)) {
                    $.notify("To date must be greater than or equal from date", "error");
                } else {
                    let self = this;
                    var query = $.param(self.inputField);
                    self.enableExcel = true;
                    self.urldata = "/excelDownload?" + query;
                    self.urldata2 = "/pdfDownload?" + query;
                }
            }
        },
        closeButton() {
            this.commentBox = false;
            this.confirmButton = false;
            this.confirmDialog = false;
            this.expenseDialog = false;
            this.invoiceDialog = false;
            if(this.fields.invoice_information.length > 0)
            {
                const invoice_amount = this.fields.invoice_information.reduce((total,invoice) => parseFloat(total) + parseFloat(invoice.amount||0),0);
                if(parseFloat(invoice_amount) > 0)
                {
                    this.fields.amount = parseFloat(invoice_amount).toFixed(2);
                }
            }
            $("#billReceiveDialog").modal("show");
        },
        expenseCostChange() {
            axios.patch("/bill-receive/expenseCostChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                console.log(this.options.responseData[this.fieldsConfirm.id]);

                if (response.data.status == "success") {
                    this.options.responseData[this.fieldsConfirm.index].expense_head = response.data.value.expense_head;
                    this.options.responseData[this.fieldsConfirm.index].cost_center = response.data.value.cost_center;
                    $.notify("Successfully Done!", "success");
                } else {
                    this.options.responseData.splice(this.fieldsConfirm.index, 1);
                    $.notify("Something Wrong !", "error");
                }

                this.expenseDialog = false;

                this.fieldsConfirm = {
                    id: "",
                    receive_status: "",
                    status: "",
                    expense_head: "",
                    cost_center: "",
                };
            });
        },

        addBillReceive() {
            this.custom_supplier = false;
            this.btnLoader = false;
            this.fields = {
                id: "",
                bill_receive_type: "",
                transport_bill_type: "",
                service_support_bill_type: "",
                department_id: "",
                iou_id: "",
                iou_adjust:1,
                invoice_no: "",
                bill_of_date: this.attributes.current_date,
                amount: "",
                dollar_amount:"",
                remarks: "",
                exchange_rate:"",
                commercial_invoice: [],
                truck_no: "",
                supplier_id: "",
                coa_id: "",
                supplier_name:'',
                local_supplier_id: null,
                unit_id: "",
                currency: 2,
                truck: "",
                tt_rtgs:1,
                is_draft:2,
                invoice_information: [{invoice: "", invoice_date: "",description:"",amount:""}],
                insurance_list:[],
                buyer_id:'',
                rate:null,
                import_supplier:'',
                season:'',
                cost_center_id:'',
                sub_cost_center_id:''
            };
            this.rate = "";
            this.truck_no = [];
            this.commercial_invoice = [];

            this.modalType = "Add";
            this.modalTitle = `Bill Receive`;
            this.supplierInvoice = true;
        },
        deletebillReceive(data, k) {
            this.dialogDelete = true;
            this.fieldsEdit.id = data.id;
            this.fieldsEdit.invoice = data.invoice;
            this.fieldsEdit.index = k;
        },
        confirmBillReceive(data, k) {
            this.btnDisable = false;
            this.btnLoader  = false;
            this.fieldsConfirm.id = data.id;
            // this.fieldsConfirm.receive_status = data.bill_receive_history.receive_status;
            this.fieldsConfirm.status = data.status;
            this.fieldsConfirm.merchandiser_id = '';
            this.fieldsConfirm.bill_receive_type = data.bill_receive_type;
            this.fieldsConfirm.index = k;
            this.confirmDialog = true;
        },
        deleteConfirm() {
            try {
                axios.delete("/bill-receive/" + this.fieldsEdit.id).then((response) => {
                    if (response.data.type === "success") {
                        var k = this.fieldsEdit.index;
                        this.options.responseData.splice(k, 1);
                        this.dialogDelete = false;
                        this.getDataLoad();
                    }

                    $.notify(response.data.message, response.data.type);
                });
            } catch (e) {
                console.log(e);
            }
        },

        statusChange() {
            if(this.btnDisable)
            {
                return;
            }
            let flag = false;
            if([10].includes(parseInt(this.fieldsConfirm.bill_receive_type)))
            {
                if(!this.fieldsConfirm.merchandiser_id)
                {
                    flag = true;
                }
            }
            if(!flag)
            {
                this.btnDisable = true;
                this.btnLoader =true;
                axios.patch("/bill-receive/statusChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    this.btnDisable = false;
                    this.btnLoader  = false;
                    if(response.data.status === 'success')
                    {
                        // this.options.responseData[this.fieldsConfirm.index].bill_receive_history = response.data.value.bill_receive_history;
                        this.options.responseData[this.fieldsConfirm.index].status = response.data.value.status;
                        this.confirmDialog = false;
                    }
                    $.notify(response.data.message, response.data.status);
                });
            }else{
                $.notify('Please select merchandiser for approval', 'error');
            }

        },

        editbillReceive(data, k) {
            // console.log('editbillReceive : ', data)
            const edit_truck_no = [];
            const edit_commercial_invoice = [];

            if (Object.values(data.truck_no).length) {
                for (let i = 0; i < Object.values(data.truck_no).length; i++) {
                    edit_truck_no.push({text: data.truck_no[i].truck_no});
                }
            }

            this.fields.id = data.id;
            this.fields.invoice_no = data.invoice_no;
            this.fields.bill_of_date = data.bill_of_date;
            this.fields.bill_receive_type = parseInt(data.bill_receive_type);
            this.fields.transport_bill_type = parseInt(data.transport_bill_type);
            this.fields.service_support_bill_type = parseInt(data.service_support_bill_type);
            this.fields.department_id = data.department_id;
            this.fields.unit_id = parseInt(data.unit_id);
            // this.fields.coa_id = parseInt(data.coa_id);
            this.fields.amount = data.amount;
            this.fields.dollar_amount = data.dollar_amount;
            this.fields.invoice_information = [];
            this.fields.insurance_list = [];
            this.fields.invoice_information = data.invoice.length > 0 ? data.invoice : [{invoice: "", invoice_date: "",description:"",amount:""}];
            this.truck_no = edit_truck_no;
            this.fields.remarks = data.remarks;
            this.fields.exchange_rate = data.exchange_rate;
            this.fields.supplier_name = data.supplier_name;
            this.fields.currency = parseInt(data.currency);
            this.fields.commercial_invoice = data.com_invoice.length > 0 ? data.com_invoice : [];
            this.fields.supplier_id = data.supplier_id ? parseInt(data.supplier_id) : '';
            this.fields.local_supplier_id = data.local_supplier_id ? parseInt(data.local_supplier_id) : '';
            this.fields.subject_id = data.subject_id;
            this.fields.iou_id = parseInt(data.iou_id);
            this.fields.iou_adjust = parseInt(data.iou_adjust);
            this.fields.bill_receive_file = data.bill_receive_file;
            this.fields.tt_rtgs = parseInt(data.tt_rtgs);
            this.fields.is_draft = parseInt(data.is_draft);
            this.fields.buyer_id= data.buyer_id ? data.buyer_id : null;
            this.fields.rate=data.rate;
            this.fields.import_supplier = data.import_supplier;
            this.fields.season = data.season;
            this.fields.index = k;
            this.fields.freight_mode = parseInt(data.freight_mode);

            this.custom_supplier = this.fields.supplier_name ? true : false;
            this.supplierType = data.local_supplier_id ? 'local' : (data.supplier_id ? 'regular' : 'others');
            if(data.local_supplier_id){
                this.loadLocalSupplierList();
            }
            this.btnLoader = false;
            if(parseInt(data.bill_receive_type) == 22){
                this.CNFChargeImport = true;
            }else if(parseInt(data.bill_receive_type) == 23){
                this.CNFChargeExport = true;
            }else if(parseInt(data.bill_receive_type) == 13){
                this.insurance = true;
                this.fields.insurance_company_id = data.subject_id ? parseInt(data.subject_id) : '';
                this.fetchInsuranceList();
                this.fields.insurance_list = data.insurance_list.length > 0 ? data.insurance_list.map(item => item.id.toString()) : [];
            }else{
                this.modalType = "Update";
                this.modalTitle = `Edit Bill`;
                this.supplierInvoice = true;
            }
        },

        getIOUList()
        {
            if(this.attributes.user_id)
            {
                this.iou_list = [];
                axios.get("/employee-iou-list/" + this.attributes.user_id).then((response) => {
                    this.iou_list = response.data;
                });
            }
        },

        viewbillReceive(data)
        {
            this.sampleCourierData = [];
            this.viewData = {...data,billData:{}};
            if(parseInt(data.bill_receive_type) == 22){

                 axios
                    .get("/commercial/import/cf_import_bill_show/" + data.subject_id)
                    .then((response) => {
                        this.viewData.billData = response.data.bill;
                        this.CNFChargeImportView = true;
                    });
            }else if(parseInt(data.bill_receive_type) == 23){
                axios
                    .get("/commercial/export/cf_export_bill_show/" + data.subject_id)
                    .then((response) => {
                        this.viewData.billData = response.data.bill;
                        this.CNFChargeExportView = true;
                    });

             } else if(parseInt(data.bill_receive_type) == 115){
                this.viewDialog = true; 
                axios.get(`/accounting/get-sample-courier-waybills/${this.viewData.id}`)
                .then(rsp => {
                    console.log(rsp);
                    this.sampleCourierData = rsp.data.data;
                    this.total_wt = rsp.data.total_wt;
                    this.total_amount = rsp.data.total_amount;
                })
                .catch(err=>{
                    console.log(err);
                });
            }else if(parseInt(data.bill_receive_type) == 13){
                 this.insuranceView = true;
             }else{
                this.viewDialog = true;
             }
        },

        update() {
            if(this.btnDisable)
            {
                return;
            }
            this.fields.truck_no = this.truck_no;
            // this.fields.commercial_invoice = this.commercial_invoice;
            try {
                const config = {
                    headers: {
                        "content-type": "multipart/form-data",
                    },
                };

                let formData = new FormData();

                if (this.inputField.files) {
                    for (var i = 0; i < this.inputField.files.length; i++) {
                        let file = this.inputField.files[i];

                        formData.append("files[" + i + "]", file);
                    }
                }

                formData.append("fields", JSON.stringify(this.fields));
                formData.append("_method", "PATCH");
                formData.append("fields", JSON.stringify(this.fields));
                this.btnDisable = this.btnLoader = true;
                axios.post("/bill-receive/" + this.fields.id, formData, config).then((response) => {
                    this.btnDisable = this.btnLoader = false;
                    if (response.data.status === true) {
                        this.getDataLoad();
                        this.billReceiveDialog = false;
                        $(".close").click();
                    }
                    $.notify(response.data.message, response.data.status === true ? "success" : "error");
                });
            } catch (e) {
                console.log(e);
            }
        },
        save() {
            if(this.btnDisable)
            {
                return;
            }

            if(Number(this.fields.amount) > 500000 && this.fields.remarks == ''){
                $.notify('Please input remarks as your bill amount is more than 500000', 'error');
                return;
            }
            this.fields.truck_no = this.truck_no;
            const config = {
                headers: {
                    "content-type": "multipart/form-data",
                },
            };
            let formData = new FormData();
            if(this.inputField.files)
            {
                for (var i = 0; i < this.inputField.files.length; i++) {
                    let file = this.inputField.files[i];

                    formData.append("files[" + i + "]", file);
                }
            }


            formData.append("fields", JSON.stringify(this.fields));
            this.btnDisable = this.btnLoader = true;
            axios.post("bill-receive", formData, config).then((response) => {
                this.btnDisable = this.btnLoader = false;
                if (response.data.status === 'success') {
                    this.truck_no = [];
                    this.commercial_invoice = [];
                    this.fields = {};
                    this.inputField = {
                        files: [],
                    };
                    this.getDataLoad();
                    this.supplierInvoice = false;
                }

                $.notify(response.data.message, response.data.status);
            });
        },
        getTransportInfo() {
            axios.get(this.url + "/transport-info").then(res => {
                this.transportNameList = res.data
            }).catch((err) => {
                console.log(err)
            })

        },

        onInvoiceSearch(search, loading) {
            // Clear the previous timeout to avoid rapid firing
            clearTimeout(this.delayTimeout);
            this.commercial_invoice_list = [];
            // Set a new timeout to delay the search
            this.delayTimeout = setTimeout(() => {
                if (search.length) {
                    loading(true);
                    axios
                        .get(`/commercial-invoice-list?type=${parseInt(this.billTypeList.find(item => parseInt(item.id) === parseInt(this.fields.bill_receive_type)).section_type)}&search_text=${search}`)
                        .then((response) => {
                            this.commercial_invoice_list = response.data;
                        })
                        .catch((error) => {
                            console.log(error);
                            this.errors = true;
                        })
                        .finally(() => {
                            loading(false);
                        });
                }
            }, 500); // Adjust the delay time (in milliseconds) as needed

        },
        getSeason()
        {
            if(this.fields.commercial_invoice.length > 0)
            {
                axios.post(`/import-pi-season`,{invoices:this.fields.commercial_invoice})
                    .then((response) => {
                        this.fields.season = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    });
            }

        },
        setSelected()
        {
            const invoice = this.commercial_invoice_list.find((item) => item.invoice_no === this.source_id);
            if(invoice)
            {
                this.fields.commercial_invoice.push(invoice);
                this.source_id = '';
            }
            if(parseInt(this.fields.bill_receive_type) === 10)
            {
                this.fields.import_supplier = !this.fields.import_supplier && this.fields.commercial_invoice.length > 0 ? this.fields.commercial_invoice[0]?.sup_name : this.fields.import_supplier;
                this.fields.supplier_id = !this.fields.supplier_id && this.fields.commercial_invoice.length > 0 ? parseInt(this.fields.commercial_invoice[0]?.ship_company_id) : this.fields.supplier_id;
                this.getSeason();
            }
            this.fields.buyer_id = !this.fields.buyer_id && this.fields.commercial_invoice.length > 0 ? this.fields.commercial_invoice[0]?.buyer_id : this.fields.buyer_id;
            this.fields.unit_id = !this.fields.unit_id && this.fields.commercial_invoice.length > 0 ? (parseInt(this.fields.commercial_invoice[0]?.unit_id) || null) : this.fields.unit_id;
        },
        calculateDollarAmount(inv)
        {
            inv.dollar_amount = parseFloat(inv.amount) > 0 && parseFloat(inv.rate) > 0 ? (parseFloat(inv.amount)/parseFloat(inv.rate)).toFixed(2) : 0;
            this.sumTotal();
        },
        calculateBDTAmount(inv)
        {
            inv.amount = (parseFloat(inv.rate||0) * parseFloat(inv.dollar_amount||0)).toFixed(2);
            this.sumTotal();
        },
        setRate()
        {
            this.fields.commercial_invoice.forEach(inv => {
                inv.rate = parseFloat(this.fields.rate) > 0 ? this.fields.rate : 0;
                inv.dollar_amount = (parseFloat(inv.amount||0) * parseFloat(inv.rate||0)).toFixed(2);
            });
            this.sumTotal();
        },
        sumTotal()
        {
            this.fields.amount = this.fields.commercial_invoice.reduce((total,{amount}) => parseFloat(total) + parseFloat(amount||0),0);
            this.fields.dollar_amount = this.fields.commercial_invoice.reduce((total,{dollar_amount}) => parseFloat(total) + parseFloat(dollar_amount||0),0);
        },
        // for Data Table
        onSearchLC(search, loading) {
            if (search.length) {
                loading(true);
                axios
                    .get(`/commercial/import/search-lc-list/${search}`)
                    .then((response) => {
                        this.lcList = response.data;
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

        setOrderable(orderBy, orderDir) {
            this.options.request.orderBy = orderBy;
            this.options.request.orderDir = orderDir;
            this.getDataLoad()
        },
        loadPerPageData(value) {
            this.checkPerPage = value
            this.options.request.per_page = (value === 'All' ? this.options.meta.total : value)
        },
        resetColumnHide() {
            this.options.columns.map(item => {
                return item.isVisible = true
            })
        },
        async exportData(url, type) {
            let params = {
                columns: this.options.columns,
                filter: Object.assign(this.options.filter, this.options.request)
            };

            if (type === 'print') {
                this.printFunction(url + '?q=' + JSON.stringify(params))
            } else {
                window.open(url + '?q=' + JSON.stringify(params), '_blank')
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
            this.getDataLoad();
        },
        orderable(column) {
            if (this.defaultOrder === '') {
                this.defaultOrder = 'desc';
                this.setOrderable(column.key, this.defaultOrder)
            } else if (this.defaultOrder === 'desc') {
                this.defaultOrder = 'asc';
                this.setOrderable(column.key, this.defaultOrder)
            } else {
                this.defaultOrder = '';
                this.setOrderable(column.key, this.defaultOrder)
            }
        },
        set_search_bill_type(){
            this.insurance_search = false;
            this.options.filter.supplier_id =  '';
            let index = this.options.columns.findIndex(item => {
                return item.key == 'courier'      
            });
            let sindex = this.options.columns.findIndex(item => {
                return item.key == 'supplier'      
            });
            if (index != -1) {
                if (this.options.filter.bill_type_id == 10) {
                    this.options.columns[index].isVisible = true;
                } else {
                    this.options.columns[index].isVisible = false;
                }
            }
            if (sindex != -1) {
                if (this.options.filter.bill_type_id == 10) {
                    this.options.columns[sindex].title = 'Supplier (Mill)';
                } else {
                    this.options.columns[sindex].title = 'Supplier';
                }
            }

            if(this.options.filter.bill_type_id !== '1'){
               this.options.filter.transport_bill_type = '';
            }
            if(this.options.filter.bill_type_id !== '58'){
               this.options.filter.service_support_bill_type = '';
            }
            if(this.options.filter.bill_type_id == '13'){
                this.insurance_search = true;
            }
        },
        set_bill_type(){
            this.insurance = false;
            this.insuranceList = false;
            this.fields.supplier_id =  '';
            this.fields.supplier_name =  '';
            this.supplierType = null;
            if(this.fields.bill_receive_type !== '1'){
               this.fields.transport_bill_type = '';
            }
            if(this.fields.bill_receive_type=='22'){
                $("#billReceiveDialog").modal("hide");
                this.CNFChargeImport = true;
            }
            if(this.fields.bill_receive_type=='23'){
                $("#billReceiveDialog").modal("hide");
                this.CNFChargeExport = true;
            }
            if(this.fields.bill_receive_type=='13'){
                this.insurance = true;
            }
        },
        fetchInsuranceList()
        {
            if(this.fields.insurance_company_id)
            {
                this.insuranceList = [];
                this.fields.insurance_list = [];
                axios.get(`bill-tracking-insurance-list?insurance_company_id=${this.fields.insurance_company_id}&bill_rcv_id=${this.fields.id}`)
                    .then((response) => {
                        this.insuranceList = response.data;
                        $("#billReceiveDialog").modal("hide");
                        this.insuranceListModal = true;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
            }
        },
        generateInvoiceNo()
        {
            const length = 10;
            const currentDate = new Date();
            const year = currentDate.getFullYear().toString().slice(-2);
            const month = (currentDate.getMonth() + 1).toString().padStart(2, '0');
            const date = currentDate.getDate().toString().padStart(2, '0');

            const characters = '0123456789';
            let result = year + month + date;

            for (let i = result.length; i < length; i++) {
                const randomIndex = Math.floor(Math.random() * characters.length);
                result += characters.charAt(randomIndex);
            }

            this.fields.invoice_no = result;
        },
        checkAllInsurance()
        {
            this.checkAll = !this.checkAll;
            this.fields.insurance_list  = this.checkAll ? this.insuranceListData.map(item => item.id) : [];
        },
        checkInsurance()
        {
            this.checkAll = this.fields.insurance_list.length === this.insuranceListData.length ? true : false;
        },
        confirmInsurance()
        {
            if(this.fields.insurance_list.length > 0)
            {
               this.fields.amount = this.insuranceList.reduce((total,item) => parseFloat(total) + (this.fields.insurance_list.includes(item.id) ? parseFloat(item.insurance_charge || 0) : 0),0);
               const mc_data = this.insuranceList.find(item => this.fields.insurance_list.includes(item.id));

               this.fields.unit_id = mc_data ? parseInt(mc_data.unit_id) : '';
               this.fields.invoice_no = mc_data ? mc_data.mc_prefix_code : '';
               this.fields.bill_of_date = mc_data ? mc_data.mc_date : '';
               this.supplierInvoice = true;
               if(this.fields.id){
                this.modalType = "Update";
                this.modalTitle = `Edit Bill`;
               }
               this.insuranceListModal = false;
            }else{
                $.notify('Please select at least one invoice','error');
            }

        },
        dateFormat(date)
        {
            return moment(date).format('DD-MMM-YY');
        },
        calculateTotalAmount()
        {
            this.fields.amount =  0;
            const invoice_amount = this.fields.invoice_information.reduce((total,invoice) => parseFloat(total) + parseFloat(invoice.amount||0),0);
            if(parseFloat(invoice_amount) > 0)
            {
                this.fields.amount = parseFloat(invoice_amount).toFixed(2);
            }
        },
        addNewLine(invoices)
        {
            // Check if the invoices string contains 'MBL:' or 'HBL:'
            let containsMBLorHBL = invoices.includes('MBL:') || invoices.includes('HBL:');

            // Split the invoices string by ', '
            let parts = invoices.split(', ');

            // Define the threshold for new line insertion
            // let threshold = containsMBLorHBL ? 2 : 3;
            let threshold = 1;

            // Join the parts array, adding a newline after every threshold element
            let result = parts.reduce((acc, cur, index) => {
            // Add current part to the accumulator
            acc += cur.trim();

            // Add newline after every threshold element
            if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                acc += '<br>';
            } else {
                acc += ', ';
            }

            return acc;
            }, '');

            return result;
        }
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
#right_modal_item .modal-header {
    position: sticky;
    top: 0;
    background-color: inherit;
    z-index: 1055;
}
#right_modal_item .modal-header {
    display: flex;
    align-items: flex-start;
    justify-content: flex-start;
    padding: 1rem 1rem;
    border-bottom: 1px solid #dee2e6;
    border-top-left-radius: calc(0.3rem - 1px);
    border-top-right-radius: calc(0.3rem - 1px);
}
#right_modal_item .modal-footer {
    position: fixed;
    bottom: 0;
    right: 0;
    width: 100%;
    background-color: inherit;
    z-index: 1055;
    background: #fff;
    z-index: 99999;
}
#right_modal_item .modal-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    border-bottom-right-radius: calc(0.3rem - 1px);
    border-bottom-left-radius: calc(0.3rem - 1px);
}
.generatebtn{
    position: absolute;
    top: 17px;
    right: 20px;
    padding: 7px 5px;
    width: 25px;
    height: 25px;
    font-size: 15px;
    color: #089bab;
}
.custom-input-div {
        border: 1px solid #d7dbda;
        border-radius: 5px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 5px;
    }
    .amount-head{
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
#app-table tr td:nth-child(2),
#app-table tr td:nth-child(5),
#app-table tr td:nth-child(7),
#app-table tr td:nth-child(8)
{
    white-space: nowrap !important;
}
#app-table tbody tr td:nth-child(7)
{
    width:115px;
}
.scrollable-cell {
    max-height: 75px;
    overflow-y: auto;
    overflow-x: hidden;
  }
</style>

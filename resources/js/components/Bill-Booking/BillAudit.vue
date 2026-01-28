<template>
    <div class="row">
        <div class="col-sm-12">

            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row filter-form-custom-container">
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.bill_type_id" :options="attributes.billType"
                                    label="bill_type" :reduce="bill=>bill.id" :id="'bill_type_id'"></v-select>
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
                                <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                    <!-- <v-select v-model="options.filter.insurance_company_id" :options="attributes.insurance_companies"
                                    label="company_name" :reduce="company=>company.id" id="insurance_company_id">
                                    </v-select> -->
                                    <v-select v-model="options.filter.insurance_company_id" :options="supplier_list" label="name"></v-select>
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
                                            <!-- <v-select v-model="options.filter.tr_supplier_id" :options="attributes.supplier.filter(item => parseInt(item.st) === 2)" id="tr_supplier_id"
                                                    label="name" :reduce="(sup) => parseInt(sup.id)"
                                                    placeholder="Select Please..."></v-select> -->
                                            <v-select v-model="options.filter.tr_supplier_id" :options="supplier_list" label="name"></v-select>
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
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.unit_id" :options="attributes.units"
                                    label="hr_unit_name" :reduce="unit=>unit.hr_unit_id" :id="'unit_id'"></v-select>
                                <label :for="'unit_id'">Unit</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.department_id" :options="attributes.departments"
                                    label="hr_department_name" :reduce="department=>department.hr_department_id"
                                    :id="'department_id'"></v-select>
                                <label :for="'department_id'">Department</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.user_id" :options="attributes.users" label="name"
                                    :reduce="users=>users.id" :id="'user_id'"></v-select>
                                <label :for="'user_id'">Employee</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0 mb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <v-select v-model="options.filter.causer_id" :options="attributes.audit_users" label="name"
                                    :reduce="users=>users.id" :id="'user_id'"></v-select>
                                <label :for="'user_id'">Auditor</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0 mb-0">
                            <div class="form-group m-0 has-float-label select-search-group" style="margin-bottom: 0px;">
                                <input class="form-control" id="invoice_no" type="text"
                                    v-model.lazy="options.filter.invoice_no" />
                                <label for="invoice_no">Invoice No.</label>
                            </div>
                        </div>

                        <div class="col-md-3 pb-0 mb-0">
                            <div class="form-group m-0 has-float-label select-search-group" style="margin-bottom: 0px;">
                                <input class="form-control text-right" id="amount" type="text"
                                    v-model.lazy="options.filter.amount" />
                                <label for="amount">Amount</label>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0 mb-0">
                            <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                <label>Amount Range</label>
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
                        <div class="col-md-3 pb-0 mb-0">
                            <div class="form-group has-float-label">
                                <label>Bill Date</label>
                                <div class="custom-input-div">
                                    <input class="form-control" id="from_date" type="date"
                                        placeholder="Last Shipment Date From..." v-model.lazy="options.filter.from_date"
                                        style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                    <input class="form-control" id="to_date" type="date"
                                        placeholder="Last Shipment Date To..." v-model.lazy="options.filter.to_date"
                                        style="height: 28px !important;margin-top: 5px;" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 pb-0 mb-0">
                            <div class="form-group has-float-label">
                                <label>Audit Date</label>
                                <div class="custom-input-div">
                                    <input class="form-control" id="from_date" type="date"
                                        placeholder="Last Shipment Date From..." v-model.lazy="options.filter.from_audit_date"
                                        style="height: 28px !important;margin-right: 5px;margin-top: 5px;" />
                                    <input class="form-control" id="to_date" type="date"
                                        placeholder="Last Shipment Date To..." v-model.lazy="options.filter.to_audit_date"
                                        style="height: 28px !important;margin-top: 5px;" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-10">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button"
                                    class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage"
                                        :key="show_per_page_index" class="dropdown-item"
                                        @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                                <div id="filter-button-div"></div>
                            </div>
                            <a v-if="!isMobile" :href="`${this.dataUrl}?${queryString}&excel=download`" target="_blank"
                                        class="btn btn-success btn-sm ml-2">
                                        <i class="las la-file-excel"></i> Excel
                                    </a>

                            <a href="javascript:void(0)" @click.prevent="refreshTable"
                                class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                        </div>

                        <!-- <div class="col-sm-12 col-md-2">
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input"
                                    v-model.trim="options.request.search" autofocus
                                    placeholder="Type here to search..." />
                            </div>
                        </div> -->
                    </div>
                    <br />
                    <template>
                        <div class="row">
                            <div class="col-sm-12 col-md-12">
                                <div class="table-container">
                                    <table v-if="!isMobile" class="table table-bordered table-sm" id="app-table">
                                        <thead>
                                            <tr>
                                                <th class="text-center table-title"
                                                    v-for="(column, index) in options.columns" :key="index">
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
                                                        <span class="pull-right cursor-pointer" v-else
                                                            @click.prevent="orderable(column)">
                                                            &#8593; &#8595;
                                                        </span>
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <tr v-else v-for="(row, row_index) in options.responseData"
                                                :key="row_index">
                                                <td :style="`text-align:${column.textAlign};white-space:${column.type === 'action' ? 'nowrap' : 'normal'}`"
                                                    v-for="(column, column_index) in options.columns"
                                                    :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ (parseInt(options.meta.from) + (parseInt(row_index)+1)) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'unit'">
                                                            <span :title="row.subject.unit.hr_unit_name">{{ row.subject.unit.hr_unit_short_name }}</span>
                                                        </template>
                                                        <template v-else-if="column.key === 'department'">
                                                            {{ row.subject.department.hr_department_name }}
                                                        </template>
                                                        <template v-else-if="column.key === 'bill_type'">
                                                            {{ row.subject.bill.bill_type + (row.subject.tr_bill_type !== null ? ' ('+row.subject.tr_bill_type?.name+')' : '') }}
                                                        </template>
                                                        <template v-else-if="column.key === 'invoice_no'">
                                                            {{ row.subject.invoice_no }}
                                                        </template>
                                                        <template v-else-if="column.key === 'amount'">
                                                            <span style="float: left;">{{row.subject.currency_data.currency_symbol}}</span>
                                                            <span style="float: right;">{{new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.subject.amount)}}</span>
                                                            <!-- {{ row.subject.currency_data.currency_symbol+' '+new Intl.NumberFormat('en-IN',{ minimumFractionDigits: 2 }).format(row.subject.amount) }} -->
                                                        </template>
                                                        <template v-else-if="column.key === 'sent_by'">
                                                            <span
                                                                v-html="`${row.subject.author?.name}<br>(${row.subject.author?.associate_id})<br>${ dateFormat(row.subject.bill_of_date) }`"></span>
                                                        </template>
                                                        <template v-else-if="column.key === 'supplier'">
                                                                <template v-if="row.subject.supplier_id">
                                                                    <span v-if="(row.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ row.subject.supplier?.sup_name }}</span>
                                                                    <span v-else-if="(row.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ row.subject.supplier?.name  }}</span>
                                                                    <span v-else-if="(row.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ row.subject.supplier?.vehicle_no  }}</span>
                                                                    <span v-else-if="(row.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ row.subject.supplier?.ship_company_name }}</span>
                                                                    <span v-else-if="(row.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ row.subject.supplier?.name }}</span>
                                                                    <span v-else-if="(row.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ row.subject.supplier?.company_name }}</span>
                                                                    <span v-else-if="(row.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ row.subject.supplier?.agent_name }}</span>
                                                                    <span v-else-if="(row.subject.supplier_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Suppliers'">{{ row.subject.supplier?.name }}</span>
                                                                    <span v-else>{{ row.subject.supplier_name }}</span>
                                                                </template>
                                                                <template v-else-if="row.subject?.local_supplier_id">
                                                                    {{ row.subject?.local_supplier?.name }} <span class="text-success">(Local Supplier)</span>
                                                                </template>
                                                                <template v-else>
                                                                    <span class="text-danger">{{ row.subject.supplier_name }}</span>
                                                                </template>
                                                                <span v-if="row.subject.vehicle_no"><br>({{ row.subject.vehicle_no.vehicle_no }})</span>
                                                            </template>
                                                        <!-- <template v-else-if="column.key === 'sent_date'">
                                                            {{ dateFormat(row.created_at) }}
                                                        </template> -->
                                                        <template v-else-if="column.key === 'approved_by'">
                                                                <template v-if="row.creator !== null">
                                                                    <span v-html="`${row.creator.name}<br>(${row.creator.associate_id})<br>${row.created_at ? dateFormat(row.created_at) : ''}`"></span>
                                                                </template>
                                                        </template>
                                                        <!-- <template v-else-if="column.key === 'approved_date'">
                                                                {{ row.created_at ? dateFormat(row.created_at) : '' }}
                                                        </template> -->
                                                        <template v-else-if="column.key === 'audited_by'">
                                                                <template v-if="row.approver !== null">
                                                                    <span v-html="`${row.approver.name}<br>(${row.approver.associate_id})<br>${ row.updated_at ? dateFormat(row.updated_at) : '' }`"></span>
                                                                </template>
                                                        </template>
                                                        <!-- <template v-else-if="column.key === 'audit_date'">
                                                                {{ row.updated_at ? dateFormat(row.updated_at) : '' }}
                                                        </template> -->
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
                                                        <a v-if="parseInt(row.status) === 0"
                                                            class="btn btn-xs btn-primary text-white"
                                                            @click="confirmBillAudit(row,  options.responseData.indexOf(row))"><i
                                                                class="fa fa-paper-plane-o bigger-120"></i></a>
                                                        <a v-else-if="parseInt(row.status) === 1"
                                                            class="btn btn-xs btn-success text-white"><i
                                                                class="fa fa-check-circle-o bigger-120"></i></a>
                                                        <a v-else-if="parseInt(row.status) === 2"
                                                            class="btn btn-xs btn-danger text-white"><i
                                                                class="fa fa-times-circle-o bigger-120"></i></a>
                                                        <a @click="viewBillAudit(row,  options.responseData.indexOf(row))"
                                                            class="btn btn-xs text-white article-update btn-info"><i
                                                                class="ace-icon fa fa-eye bigger-120"></i></a>
                                                        <a v-if="row.subject.file_path" type="button"
                                                            class="btn btn-xs text-white article-update btn-success hidden-print"
                                                            target="_blank"
                                                            :href="row.subject.file_path ? '/billReceive/zipDownload/' +row.subject.id : '#'">
                                                            <i class="ace-icon fa fa-download bigger-120"></i>
                                                        </a>
                                                        <a v-else type="button"
                                                            class="btn btn-xs text-white article-update btn-secondary hidden-print"
                                                            disabled><i
                                                                class="ace-icon fa fa-download bigger-120"></i></a>

                                                        <a type="button" @click="billReceiveHistory(row.subject.id)"
                                                            class="btn btn-xs text-white btn-warning hidden-print" title="History"
                                                            ><i
                                                                class="ace-icon fa fa-history bigger-120"></i></a>



                                                    </template>
                                                    <template v-else-if="column.type === 'custom-html'">
                                                        <span :class="column.className"
                                                            v-html="column.modifier(row[column.key], row)"></span>
                                                    </template>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <template v-else v-for="(row, index) in options.responseData" >
                                        <BillCardAudit
                                            :bill="row"
                                            :dateFormat="dateFormat"
                                            :confirmBillAudit="confirmBillAudit"
                                            :viewBillAudit="viewBillAudit"
                                            :billReceiveHistory="billReceiveHistory"
                                            :index= options.responseData.indexOf(row)
                                            :key="index"
                                        >x``
                                        </BillCardAudit>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="row row-pagination pt-3" v-if="options.loader === false">
                            <div class="col-sm-12 col-md-12 d-flex justify-content-center">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination justify-content-end">
                                        <li class="page-item"
                                            :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.first)"> <i
                                                    class="las la-angle-double-left"></i> First </a>
                                        </li>
                                        <li class="page-item"
                                            :class="options.meta.current_page === 1 ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.prev)"
                                                title="Previous">
                                                <i class="las la-angle-left"></i>
                                            </a>
                                        </li>

                                        <template
                                            v-for="(pagination, pagination_index) in options.links.pagination_links">
                                            <li class="page-item"
                                                :class="[pagination.active === true ? 'active' : (pagination.url === null ? 'disabled' : '')]">
                                                <a class="page-link" @click.prevent="getListData(pagination.url)">
                                                    {{ pagination.label }}
                                                </a>
                                            </li>
                                        </template>

                                        <li class="page-item"
                                            :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" title="Next"
                                                @click.prevent="getListData(options.links.next)">
                                                <i class="las la-angle-right"></i>
                                            </a>
                                        </li>
                                        <li class="page-item"
                                            :class="options.meta.last_page === options.meta.current_page ? 'disabled' : ''">
                                            <a class="page-link" @click.prevent="getListData(options.links.last)"> Last
                                                <i class="las la-angle-double-right"></i> </a>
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
        <div id="splTrack-modal" v-if="confirmDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
            style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
            aria-modal="true">
            <div role="document" class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Bill Receive Audit</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-3 text-right">
                                        <b>Bill Audit &nbsp;&nbsp;: </b>
                                    </div>

                                    <div class="col-2 text-right mr-0 pr-1">
                                        <b class="text-success">Approve </b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input type="checkbox" id="passCheckbox" @input="selectBillStatus(1,$event)" />
                                    </div>

                                    <div class="col-2 text-right mr-0 pr-1">
                                        <b class="text-danger">Reject </b>
                                    </div>

                                    <div class="col-1 mt-1 ml-0 pl-0">
                                        <input id="failCheckbox" type="checkbox" @input="selectBillStatus(2,$event)" />
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <input type="text" class="form-control" v-model="fieldsConfirm.invoice_no">
                                            <label>Invoice No</label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group has-float-label" style="margin-bottom: 0px;">
                                            <textarea class="form-control" rows="2" v-model="fieldsConfirm.comment"
                                                id="comment"></textarea>
                                            <label for="comment">Comment</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <button type="button" class="btn btn-danger btn-sm text-white" @click="closeButton"><i class="fa fa-times" aria-hidden="true"></i> Close</button>
                            <button  type="button" v-if="confirmButton" class="btn btn-success btn-sm text-white"
                                @click="statusChange" :disabled="btnDisable"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i>Confirm</button>


                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Start :: View Dialog Modal -->
        <div id="splTrack-modal" v-if="viewDialog" role="dialog" aria-labelledby="sizeLabel" class="modal fade show"
            style="display: block; padding-left: 0px; background: rgba(0, 0, 0, 0.5); overflow: scroll;"
            aria-modal="true">
            <div role="document" class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">{{ viewData.invoice_no }} - Bill Details</h4>
                    </div>
                    <form id="sampleModal">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container">
                                <table class="table table-bordered table-sm" :class="{ 'table-responsive': isMobile }">
                                    <tbody>
                                        <tr>
                                            <td><b>Bill Type</b></td>
                                            <td>{{ viewData.bill.bill_type+ (viewData.tr_bill_type !== null ? ' ('+viewData.tr_bill_type?.name+')' : '') }}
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
                                                    v-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ viewData.supplier?.sup_name }}</span>
                                                <span
                                                    v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ viewData.supplier?.name  }}</span>
                                                <span
                                                    v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ viewData.supplier?.vehicle_no  }}</span>
                                                <span
                                                    v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ viewData.supplier?.ship_company_name }}</span>
                                                <span
                                                    v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ viewData.supplier?.name }}</span>
                                                <span
                                                    v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ viewData.supplier?.company_name }}</span>
                                                    <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ viewData.supplier?.agent_name }}</span>
                                                <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Suppliers'">{{ viewData.supplier?.name }}</span>
                                                <span v-else-if="viewData.local_supplier_id">
                                                {{ viewData.local_supplier?.name }} (Local Supplier)
                                                </span>
                                                <span v-else>{{ viewData.supplier_name }}</span>
                                            </td>
                                            <td><b>Amount</b></td>
                                            <td>{{ viewData.currency_data.currency_name }}
                                                {{ new Intl.NumberFormat('en-IN').format(viewData.amount) }}</td>
                                            <td><b>Unit</b></td>
                                            <td>{{ viewData.unit.hr_unit_name }}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Bill Submitted By</b></td>
                                            <td>{{ viewData.submitted_by.name }}</td>
                                            <td><b>Submission Date</b></td>
                                            <td>{{ dateFormat(viewData.created_at) }}</td>
                                            <td></td>
                                            <td></td>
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

                                <template v-if="parseInt(viewData.bill_receive_type) === 94">
                                    <table class="table table-bordered table-sm" style="width: 100%;">
                                        <tbody>
                                            <tr>
                                                <td><b>Contract No.</b></td>
                                                <td> {{ viewData.billData.contract_no }}</td>
                                                <td><b>Type</b></td>
                                                <td> {{ viewData.billData.type === 1 ? 'Official' : 'Unofficial' }}</td>
                                                <td><b>Contract Date</b></td>
                                                <td> {{ dateFormat(viewData.billData.contract_date) }}</td>
                                                <td><b>Expiry Date</b></td>
                                                <td> {{ viewData.billData.expiry_date ? dateFormat(viewData.billData.expiry_date) : null }}</td>
                                            </tr>
                                            <tr v-if="viewData.billData.type === 2">
                                                <td v-if="viewData.billData.type === 2"><b>Line</b></td>
                                                <td v-if="viewData.billData.type === 2"> {{ Object.values($parent.attributes.unit_wise_lines).find(line => parseInt(line.hr_line_id) === parseInt(item.hr_line_id)).hr_line_name }}</td>
                                                <td colspan="6"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered table-sm" style="width: 100%;">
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
                                            <th class="text-center">Value</th>
                                            <th class="text-center">Bill Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="viewData.billData.order_list.length > 0">
                                            <tr v-for="(data,i) in viewData.billData.order_list" :key="i">
                                                <td class="text-center">{{ i+1 }}</td>
                                                <td class="text-center">{{ data.b_shortname }}</td>
                                                <td class="text-center">{{ data.stl_no }}</td>
                                                <td class="text-center">{{ data.order_code }}</td>
                                                <td class="text-center" style="white-space: nowrap;">{{ dateFormat(data.order_delivery_date) }}</td>
                                                <td class="text-center">{{ data.order_qty }} </td>
                                                <td class="text-center">{{ data.received_qty }}</td>
                                                <td class="text-center">{{ data.order_cm }}</td>
                                                <td class="text-right">{{ numberFormat(data.value,2) }}</td>
                                                <td class="text-right">{{ numberFormat(parseFloat(data.received_value||0),2) }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" style="text-align: right;"><b>Total</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(viewData.billData.total_qty,0) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(parseFloat(viewData.billData.total_rcvd_qty||0),0) }}</b></td>
                                                <td style="text-align: center;"><b>{{ numberFormat(viewData.billData.total_cm,4) }}</b></td>
                                                <td style="text-align: right;"><b>{{ numberFormat(viewData.billData.total_value,2) }}</b></td>
                                                <td style="text-align: right;"><b>{{ numberFormat(parseFloat(viewData.billData.total_rcvd_value||0),2) }}</b></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                                </template>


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
                                                    <a :href="file.file_path" class="link-success"
                                                        target="_blank">{{file.file_name}}</a>
                                                    <br />
                                                </li>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                            </div>
                        </div>
                        <div class="modal-footer text-right">
                            <a data-toggle="tooltip" data-dismiss="modal" data-placement="top" title=""
                                data-original-title="Back" class="btn btn-danger btn-sm"
                                @click="viewDialog=false">Close</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End :: Add  View Dialog Modal -->
         <!-- bill Receive history modal -->
         <div id="right_modal_item" v-if="billReceiveHistoryDialog" role="dialog" aria-labelledby="right_modal_item"
             class="modal right fade show" aria-modal="true" style="display: block; background: rgba(0, 0, 0, 0.5);">
            <div class="modal-dialog modal-lg right-modal-width custom-modal" role="document">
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

        <div id="modal-alert-view" v-if="dataModal" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px; background: rgba(0,0,0,0.5); overflow: scroll; z-index: 9999" aria-modal="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-aliceblue">
                        <h4 class="modal-title font-weight-bold">Sub Contract Invoice Details</h4>
                        <button @click="dataModal = false" type="button" class="close" data-dismiss="modal" aria-label="Close">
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
                                    <table class="table table-bordered table-sm">
                                        <tbody>
                                            <tr>
                                                <td><b>Bill Type</b></td>
                                                <td>{{ viewData.bill.bill_type+ (viewData.tr_bill_type !== null ? ' ('+viewData.tr_bill_type?.name+')' : '') }}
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
                                                        v-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Merch-Supplier'">{{ viewData.supplier?.sup_name }}</span>
                                                    <span
                                                        v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrSupplier'">{{ viewData.supplier?.name  }}</span>
                                                    <span
                                                        v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Transport-TrVehicle'">{{ viewData.supplier?.vehicle_no  }}</span>
                                                    <span
                                                        v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ShippingCompany'">{{ viewData.supplier?.ship_company_name }}</span>
                                                    <span
                                                        v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-ExportForwarder'">{{ viewData.supplier?.name }}</span>
                                                    <span
                                                        v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-InsuranceCompanyName'">{{ viewData.supplier?.company_name }}</span>
                                                        <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-Commercial-Setup-CnfAgent'">{{ viewData.supplier?.agent_name }}</span>
                                                    <span v-else-if="(viewData.supplier_type).replace(/\\/g, '-') == 'App-Models-PmsModels-Suppliers'">{{ viewData.supplier?.name }}</span>
                                                    <span v-else>{{ viewData.supplier_name }}</span>
                                                </td>
                                                <td><b>Amount</b></td>
                                                <td>{{ viewData.currency_data.currency_name }}
                                                    {{ new Intl.NumberFormat('en-IN').format(viewData.amount) }}</td>
                                                <td><b>Unit</b></td>
                                                <td>{{ viewData.unit.hr_unit_name }}</td>
                                            </tr>
                                            <tr>
                                                <td><b>Bill Submitted By</b></td>
                                                <td>{{ viewData.submitted_by.name }}</td>
                                                <td><b>Submission Date</b></td>
                                                <td>{{ dateFormat(viewData.created_at) }}</td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr v-if="viewData.bill_receive_file.length > 0">
                                                <td colspan="6">
                                                    <b>Files : </b>
                                                    <li v-for="(file,i) in viewData.bill_receive_file" :key="i">
                                                        <a :href="file.file_path" class="link-success"
                                                            target="_blank">{{file.file_name}}</a>
                                                        <br />
                                                    </li>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <table class="table table-bordered">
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
                                                <td class="text-center">{{ dt.sc_order?.order?.order_code }}</td>
                                                <td class="text-center">{{ dt.qty }}</td>
                                                <td class="text-center">{{ dt.sc_order.order_cm }}</td>
                                                <td class="text-center">{{ dt.sc_order.order_cm * dt.qty }}</td>
                                                <td class="text-center" width="125">{{ dt.received_qty }}</td>
                                                <td class="text-right">{{ dt.sc_order.order_cm * dt.received_qty }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- bill Receive history modal -->
        <InsuranceSubmissionReport v-if="insuranceView" :item="viewData" @hideModal="insuranceView = false" />
        <CNFChargeExportReport v-if="CNFChargeExportView" :item="viewData" @hideModal="CNFChargeExportView = false" />
        <CNFChargeImportReport v-if="CNFChargeImportView" :item="viewData" @hideModal="CNFChargeImportView = false" />
    </div>
</template>
<script>
import InsuranceSubmissionReport from "./InsuranceSubmissionReport.vue";
import CNFChargeExportReport from "./CNFChargeExportReport.vue";
import CNFChargeImportReport from "./CNFChargeImportReport.vue";
import BillCardAudit from "./BillCardAudit.vue";

    export default {
        name: "BillAudit",
        components: {InsuranceSubmissionReport,CNFChargeExportReport,CNFChargeImportReport,BillCardAudit},
        data() {
            return {
                dataModal: false,
                modalLoader: true,
                inv_info: "",
                modalData:[],
                sampleCourierData: [],
                total_wt: 0,
                total_amount: 0,
                confirmButton: false,
                commentBox: false,
                expenseDialog: false,
                confirmDialog: false,
                reportDialog: false,
                insuranceView:false,
                CNFChargeImportView:false,
                CNFChargeExportView:false,
                url: window.location.origin,
                loading: true,
                totalDesserts: 0,
                btnLoader: false,
                btnDisable: false,
                options: {},
                billAuditDialog: false,
                dialogDelete: false,
                viewDialog: false,
                dialogView: true,
                dialog: false,
                billReceiveHistoryDialog: false,
                billReceiveHistoryLoader: false,
                billReceiveHistoryData:[],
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
                    invoice_no: "",
                },

                search_params: {
                    unit: [],
                    items: [],
                },
                supplierList: [],
                billTypeList: [],
                transportNameList: [],
                errors: {},
                viewData: {},
                delayTimeout:null,
                top: "0px",
                left: "0px",
                defaultOrder: "",
                checkPerPage: "",
                oldRowIndex: "",
                showPerPage: [10, 15, 25, 50, 100, "All"],
                dataUrl: window.location.origin + "/bill-audit-list",
                options: {
                    loader: false,
                    title: "Custom Datatable",
                    responseData: [],
                    columns: [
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
                            textAlign:'right'
                        },
                        {
                            title: "Bill Sent By & Date",
                            type: "text",
                            key: "sent_by",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        // {
                        //     title: "Bill Sent Date",
                        //     type: "text",
                        //     key: "sent_date",
                        //     isVisible: true,
                        //     orderable: true,
                        //     textAlign:'center'
                        // },
                        {
                            title: "Approved By & Date",
                            type: "text",
                            key: "approved_by",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        // {
                        //     title: "Approved Date",
                        //     type: "text",
                        //     key: "approved_date",
                        //     isVisible: true,
                        //     orderable: true,
                        //     textAlign:'center'
                        // },
                        {
                            title: "Audited By & Date",
                            type: "text",
                            key: "audited_by",
                            isVisible: true,
                            orderable: true,
                            textAlign:'center'
                        },
                        // {
                        //     title: "Audit Date",
                        //     type: "text",
                        //     key: "audit_date",
                        //     isVisible: true,
                        //     orderable: true,
                        //     textAlign:'center'
                        // },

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
                        min_amount:'',
                        max_amount:'',
                        amount:'',
                        causer_id:'',
                        transport_bill_type:'',
                        service_support_bill_type: '',
                        insurance_company_id:'',
                        vehicle_id:'',
                        tr_supplier_id:'',
                        other_supplier_id:'',
                        supplier_index:'',
                        local_supplier_index:'',
                        from_audit_date:'',
                        to_audit_date:'',
                    },
                },
                isMobile: false,
            };
        },
        props: ["attributes"],
        created() {
            if (window.innerWidth < 768) {
                this.isMobile = true;
            }
        },
        mounted() {
            this.getListData();
        },
        computed:{
            queryString() {
                // Merge the request and filter options
                const params = new URLSearchParams({
                ...this.options.request,
                ...this.options.filter
                });

                return params.toString(); // Generate query string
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
            }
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
            "options.filter.bill_type_id": function () {
                this.getListData();
            },
            "options.filter.transport_bill_type": function () {
                this.getListData();
            },
            "options.filter.service_support_bill_type": function () {
                this.getListData();
            },
            "options.filter.vehicle_id": function () {
                this.getListData();
            },
            "options.filter.tr_supplier_id": function () {
                this.getListData();
            },
            "options.filter.insurance_company_id": function () {
                this.getListData();
            },
            "options.filter.supplier_index": function () {
                this.options.filter.other_supplier_id = this.supplier_list.find(item => parseInt(item.id) === this.options.filter.supplier_index)?.sup_group;
                if(this.options.filter.other_supplier_id)
                {
                    this.getListData();
                }
            },
            "options.filter.local_supplier_index": function () {
                this.options.filter.local_supplier_id = this.local_supplier_list.find(item => parseInt(item.id) === this.options.filter.local_supplier_index)?.sup_id;
                if(this.options.filter.local_supplier_id)
                {
                    this.getListData();
                }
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
            "options.filter.causer_id": function () {
                this.getListData();
            },
            "options.filter.invoice_no": function () {
                this.getListData();
            },
            "options.filter.amount": function (value) {
                if(value)
                {
                    this.options.filter.amount = parseFloat(String(value).replace(/,/g, ""));
                }
                this.getListData();
            },

            "options.filter.from_date": function () {

                if (this.options.filter.from_date && this.options.filter.to_date) {
                    if (Date.parse(this.options.filter.from_date) > Date.parse(this.options.filter.to_date)) {
                        $.notify("The to date must be greater than or equal from date", "error");
                        this.options.filter.to_date = this.options.filter.from_date;
                    } else {
                        this.getListData();
                    }
                }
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
            "options.filter.from_audit_date": function () {

                if (this.options.filter.from_audit_date && this.options.filter.to_audit_date) {
                    if (Date.parse(this.options.filter.from_audit_date) > Date.parse(this.options.filter.to_audit_date)) {
                        $.notify("The to audit date must be greater than or equal from audit date", "error");
                        this.options.filter.to_audit_date = this.options.filter.from_audit_date;
                    } else {
                        this.getListData();
                    }
                }
            },
            "options.filter.to_audit_date": function () {

                if (this.options.filter.from_audit_date && this.options.filter.to_audit_date) {
                    if (Date.parse(this.options.filter.from_audit_date) > Date.parse(this.options.filter.to_audit_date)) {
                        $.notify("The to audit date must be greater than or equal from audit date", "error");
                        this.options.filter.to_audit_date = this.options.filter.from_audit_date;
                    } else {
                        this.getListData();
                    }
                }
            },
            "options.filter.min_amount": function () {

                if (parseFloat(this.options.filter.min_amount) >= 0 &&  parseFloat(this.options.filter.max_amount) >= 0) {
                    if (parseFloat(this.options.filter.min_amount) <= parseFloat(this.options.filter.max_amount)) {
                        this.getListData();
                    } else {
                        $.notify("The minimum amount must be lower than or equal to maximum amount", "error");
                    }
                }
            },
            "options.filter.max_amount": function () {

                if (parseFloat(this.options.filter.min_amount) >= 0 &&  parseFloat(this.options.filter.max_amount) >= 0) {
                    if (parseFloat(this.options.filter.min_amount) <= parseFloat(this.options.filter.max_amount)) {
                        this.getListData();
                    } else {
                        $.notify("The minimum amount must be lower than or equal to maximum amount", "error");
                    }
                }
            },
        },
        methods: {
            async billReceiveHistory(bill_id) {
                this.billReceiveHistoryData = [];
                this.billReceiveHistoryDialog = true;
                this.billReceiveHistoryLoader = true;
                await axios.get("/bill-history/" + bill_id).then((response) => {
                    this.billReceiveHistoryData = response.data;
                    this.billReceiveHistoryLoader = false;

                });
            },
            //Start::DataTable
            async getListData(url, type = 'web') {
                if (type == 'web') {
                    this.options.loader = true;
                    this.options.responseData = [];
                    this.options.meta = {};
                    this.options.links = {};
                }
                this.options.request.type = type;
                await axios
                    .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
                    .then((res) => {
                        console.log(res);
                        if (res.data.download) {
                            window.open(res.data.download, '_blank');
                        }
                        this.options.responseData = res.data.data;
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
                this.reportDialog = false;
            },

            selectBillStatus(status, element) {
                if (element.target.checked && status == 2) {
                    this.commentBox = true;
                    this.confirmButton = true;
                    document.getElementById("passCheckbox").checked = false;
                    this.fieldsConfirm.status = 6;
                } else if (element.target.checked && status == 1) {
                    this.confirmButton = true;
                    this.commentBox = false;
                    document.getElementById("failCheckbox").checked = false;
                    this.fieldsConfirm.status = 7;
                } else {
                    this.commentBox = false;
                    this.confirmButton = false;
                }
            },

            viewBillAudit(data, k) {
                this.sampleCourierData = [];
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
                } else if(parseInt(data.subject.bill_receive_type) == 94){
                    console.log(data);
                    this.modalLoader = true;
                    this.dataModal = true;
                    axios.get(`/merch/sub-contract/invoice/${this.viewData.invoice_no}`)
                    .then(res => {
                        this.inv_info = data;
                        this.modalData = res.data;
                        this.modalLoader = false;
                    })
                    .catch(err=>{
                        console.log(err);
                    });
                } else if(parseInt(data.subject.bill_receive_type) == 115){
                    this.viewDialog = true;
                    axios.get(`/accounting/get-sample-courier-waybills/${this.viewData.id}`)
                    .then(rsp => {
                        console.log(rsp);
                        this.sampleCourierData = rsp.data.data;
                        console.log(this.viewData.bill_receive_type+', '+this.sampleCourierData);
                        this.total_wt = rsp.data.total_wt;
                        this.total_amount = rsp.data.total_amount;
                    })
                    .catch(err=>{
                        console.log(err);
                    });
                } else if(parseInt(data.subject.bill_receive_type) == 13){
                    this.insuranceView = true;
                } else {
                    this.viewDialog = true;
                }
            },
            confirmBillAudit(data, k) {
                this.btnDisable = false;
                this.btnLoader  = false;
                this.fieldsConfirm.id = data.id;
                this.fieldsConfirm.index = k;
                this.confirmDialog = true;
                console.log(data);
                this.fieldsConfirm.invoice_no = data.subject.invoice_no;
            },
            statusChange() {
                if(this.btnDisable)
                {
                    return;
                }
                this.btnDisable = true;
                this.btnLoader =true;
                axios.patch("/bill-audit/statusChange/" + this.fieldsConfirm.id, this.fieldsConfirm).then((response) => {
                    this.btnDisable = false;
                    this.btnLoader  = false;
                    $.notify(response.data.message,response.data.type);
                    if (response.data.type === 'success') {

                        this.options.responseData[this.fieldsConfirm.index].status = this.fieldsConfirm.status === 6 ? 2 : 1;
                        // this.getListData();
                        this.commentBox = false;
                        this.confirmButton = false;
                        this.confirmDialog = false;
                    }
                });
            },
            numberFormat(value,decimal)
            {
                return new Intl.NumberFormat('en-IN',{ minimumFractionDigits: decimal }).format(value);
            },
            dateFormat(date)
            {
                return date ? moment(date).format('DD-MMM-YY') : null;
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
.bg-aliceblue{
    background: aliceblue;
}
.custom-modal{
    width: 40% !important;
}
@media only screen and (max-width: 768px) {
    .modal-content{
        width: 100% !important;
    }
    .modal{
        width: 95% !important;
    }
    .custom-modal{
        width: 95% !important;
    }
}
</style>

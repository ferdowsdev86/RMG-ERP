<template>
    <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-info">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-sm-12 col-md-5">
                            <div class="btn-group" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                </button>
                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                    <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                </div>
                            </div>
                            <div class="btn-group column-hide-show" role="group">
                                <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="lar la-eye-slash"></i>
                                </button>
                                <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px;">
                                    <div class="dropdown-item">
                                        <h6 class="bold">
                                            You can show or hide your specific column
                                        </h6>
                                    </div>
                                    <hr />
                                    <div class="dropdown-item scroll">
                                        <div class="row pt-2">
                                            <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in options.columns" :key="column_index" style="padding-bottom: 0px; padding-top: 3px;">
                                                <h6>{{ column.title }}</h6>
                                                <div class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                    <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible" :id="column_index" :checked="column.isVisible" />
                                                    <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="dropdown-item">
                                        <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">Clear</button>
                                    </div>
                                </div>
                            </div>
                            <button @click="exportData('excel')" type="button" class="btn btn-outline-success btn-sm">Excel</button>
                            <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm"> <i class="la la-refresh"></i> Refresh </a>
                        </div>
                        <div class="col-sm-12 col-md-7 d-flex justify-content-end">
                            <div class="form-group">
                                <button type="button" class="btn btn-success btn-sm mr-3" @click="showPendingInvoices()"><i class="fa" :class="invoiceLoader ? 'fa-spinner fa-spin' : 'fa-info-circle'"></i> Pending List</button>
                                <a href="/commercial/cash-incentive/entry" class="btn btn-primary btn-sm mr-3"><i class="las la-plus-circle"></i> Apply New</a>
                            </div>
                            <div class="form-group has-search">
                                <span class="fa fa-search form-control-feedback"></span>
                                <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                            </div>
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
                                                <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                    <template v-if="column.orderable && index == 1">
                                                        <input type="text" name="filter" id="filter_category" v-model="options.filter.code" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:100px;" />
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
                                                    <template v-else-if="column.orderable && index == 2">
                                                        <v-select v-model="options.filter.unit_id"
                                                            :options="Object.values(attributes.units)"
                                                            label="name"
                                                            :reduce="(item) => item.id" id="unit_id"
                                                            placeholder="Unit"
                                                            style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                        </v-select>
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
                                                    <template v-else-if="column.orderable && index == 3">
                                                        <v-select v-model="options.filter.buyer_id"
                                                            :options="Object.values(attributes.buyers)"
                                                            label="name"
                                                            :reduce="(item) => item.id" id="buyer_id"
                                                            placeholder="Buyer"
                                                            style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                        </v-select>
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
                                                    <template v-else-if="column.orderable && index == 4">
                                                        <v-select v-model="options.filter.lean_bank_id"
                                                            :options="Object.values(attributes.banks)"
                                                            label="name"
                                                            :reduce="(item) => item.id" id="lean_bank_id"
                                                            placeholder="Bank"
                                                            style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                        </v-select>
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

                                                    <template v-else-if="column.orderable && index == 5">
                                                        <input type="text" name="filter" id="filter_category" v-model="options.filter.file_no" class="form-control" autocomplete="off" :placeholder="column.title" style="background: white;width:100px;" />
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
                                                    <template v-else-if="column.orderable && index == 6">
                                                        <v-select v-model="options.filter.incentive_type"
                                                            :options="incentives"
                                                            placeholder="Incentive"
                                                            style="font-weight: normal;color: #758489;width: 100px;height: 39px;padding: 0;">
                                                        </v-select>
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
                                                    <template v-else-if="column.orderable && index == 12">
                                                        <v-select v-model="options.filter.status"
                                                            :options="status"
                                                            label="name"
                                                            :reduce="(item) => item.value" id="status"
                                                            placeholder="Status"
                                                            style="font-weight: normal;color: #758489;width: 200px;height: 39px;padding: 0;">
                                                        </v-select>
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

                                                    <template v-else>
                                                        {{ column.title }}
                                                    </template>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <loader v-if="options.loader" :columns="options.columns" />
                                            <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.status) === 7 ? 'background: #d6ffd6;' : ''">
                                                <td v-if="attributes.permission" :key="row_index+'_checkbox'" class="text-center">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" :id="`select_all_${row.order_id+'_'+row.clr_id}`" @change="select_single_item()" v-model="order_colors" :value="row">
                                                        <label class="custom-control-label" :for="`select_all_${row.order_id+'_'+row.clr_id}`"></label>
                                                    </div>
                                                </td>
                                                <td :style="`text-align:${column.textAlign}`" v-if="column.isVisible" v-for="(column, column_index) in options.columns" :key="column_index">
                                                    <template v-if="column.type === 'sl'">
                                                        {{ parseInt(options.meta.from) + parseInt(row_index+1) }}
                                                    </template>
                                                    <template v-else-if="column.type === 'text'">
                                                        <template v-if="column.key === 'unit_id'">
                                                            {{ attributes.units[row.unit_id]?.name }}
                                                        </template>
                                                        <template v-else-if="column.key === 'buyer_id'">
                                                            {{ attributes.buyers[row.buyer_id]?.name }}
                                                        </template>
                                                        <template v-else-if="column.key === 'lean_bank_id'">
                                                            {{ attributes.banks[row.lean_bank_id]?.name }}
                                                        </template>
                                                        <template v-else-if="column.key === 'status'">
                                                            {{ status.find(s => parseInt(s.value) === parseInt(row.status))?.name }}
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
                                                        <div class="btn-group">
                                                            <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action">
                                                                <i class="las la-cog icon-action action-icon-group"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-button-menu">
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    :href="`/commercial/cash-incentive/edit/${row.id}`"><i class="text-primary fa fa-edit bigger-120"></i> <span class="text-black">Edit</span>
                                                                </a>
                                                                <template v-if="[0.3,0.5,1].includes(parseFloat(row.incentive_type))">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaOnePrcnt(row)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa {{ row.incentive_type }}%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaOnePrcnt2p(row)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa {{row.incentive_type}}% 2P</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKhaOnePrcnt(row)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Kha {{row.incentive_type}}%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKhaOnePrcnt2p(row)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Kha {{row.incentive_type}}% 2P</span>
                                                                    </a>
                                                                </template>
                                                                <template v-else>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaFourPrcnt(row)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa {{ row.incentive_type }}%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormKaaFourPrcnt2p(row)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Form Kaa {{ row.incentive_type }}% 2P</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormGhaFourPrcnt(row)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Gha {{ row.incentive_type }}%</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewFormGhaFourPrcnt2p(row)"><i class="text-warning fa fa-file-o bigger-120"></i> <span class="text-black">Form Gha {{ row.incentive_type }}% 2P</span>
                                                                    </a>
                                                                </template>
                                                                <a :href="`/commercial/cash-incentive/download-excel?id=${row.id}&&type=1`" target="_blank" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                    <i class="text-success fa fa-file-excel-o bigger-120"></i> <span class="text-black">Download Destination</span>
                                                                </a>
                                                                <a :href="`/commercial/cash-incentive/download-excel?id=${row.id}&&type=2`" target="_blank" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                    <i class="text-success fa fa-file-excel-o bigger-120"></i> <span class="text-black">Download Invoices</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewOthersReport(row,1)"><i class="text-primary fa fa-file-o bigger-120"></i> <span class="text-black">BTB Certificate</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewOthersReport(row,2)"><i class="text-primary fa fa-file-o bigger-120"></i> <span class="text-black">PRC Certificate</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewOthersReport(row,3)"><i class="text-primary fa fa-file-o bigger-120"></i> <span class="text-black">BGMEA Letter</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="viewOthersReport(row,4)"><i class="text-primary fa fa-file-o bigger-120"></i> <span class="text-black">Bank Forwarding</span>
                                                                </a>
                                                                <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                    @click="lineForwardingReport(row)"><i class="text-info fa fa-file-o bigger-120"></i> <span class="text-black">Line Forwarding Report</span>
                                                                </a>
                                                                <a :href="`/commercial/cash-incentive/others-report?id=${row.id}&&report_type=MATERIAL&&excel=download`" target="_blank" class="dropdown-item btn btn-sm btn-secondary hidden-print">
                                                                    <i class="text-success fa fa-file-excel-o bigger-120"></i> <span class="text-black">Materials Excel</span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <!-- </center> -->
                                                    </template>
                                                    <template v-else-if="column.type === 'custom-html'">
                                                        <span :class="column.className" v-html="column.modifier(row[column.key], row)"></span>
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
        <!--Start :: BTB,PRC,BGMEA,BANK Forwarding Report-->
        <div id="right_modal_item" v-if="othersReportModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="row">
                            <div class="col-md-6 d-flex">
                                <a class="view prev_btn-job" @click="othersReportModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ viewData.code+' '+viewData.type }} Details</h5>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button"
                                        class="btn btn-sm btn-primary hidden-print mr-3"
                                        @click="printReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px;">
                                        <i class="las la-print"></i>
                                    </button>
                                     <a v-if="viewData.type === 'BTB' || viewData.type === 'PRC'" :href="`/commercial/cash-incentive/others-report?id=${viewData.id}&&report_type=${viewData.type}&&excel=download`"
                                     target="_blank" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip" data-placement="top" title=""
                                      data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                    </a>
                            </div>
                        </div>


                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" id="printArea" style="padding: 10px 0 0 0;width:100%;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12" v-if="viewData.type === 'BTB'">
                                            <table class="table table-borderless table-sm" style="width:100%;">
                                                <tbody>
                                                    <tr><td colspan="7" style="text-align:center;"><h4 style="font-weight:bold;">BANK CERTIFICATE REGARDING B/B DC OPENED UNDER EXPORT CONTRACT/LC NO:</h4></td></tr>
                                                    <tr>
                                                        <td></td>
                                                        <td colspan="5" style="height:20px;border-bottom:1px solid black;"></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;"><b>LC/Contract No.</b></td>
                                                        <td style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;"><b>Date</b></td>
                                                        <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;"><b>Value</b></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr v-for="(sc,i) in viewData.sales_contracts" :key="i">
                                                        <td></td>
                                                        <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;">{{ sc.sc_lc_no }}</td>
                                                        <td style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;">{{ sc.contract_date }}</td>
                                                        <td colspan="2" style="text-align:center;border-left:1px solid black;border-bottom:1px solid black;border-right:1px solid black;">$ {{ sc.contract_value }}</td>
                                                        <td></td>
                                                    </tr>
                                                    <tr><td colspan="7" style="text-align:right;height:40px;">{{ viewData.sc_code }}</td></tr>
                                                    <tr><td colspan="7" style="text-align:justify;">This is to certify that we have opened the following Back-to-Back LC combinedly against the above Export LC(s) on account of our customer {{ viewData.unit_name }}, {{ viewData.unit_address }}.</td></tr>
                                                    <tr>
                                                        <td colspan="7" style="height:20px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border: 1px solid black;text-align:center;"><b>SL NO</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>BACK TO BACK NO.</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>BACK TO BACK DATE</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>SUPPLIER</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>F/L</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>VALUE</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>ITEM NAME</b></td>
                                                    </tr>
                                                    <tr v-for="(btb,i) in viewData.btb_list" :key="i">
                                                        <td style="text-align:center;border: 1px solid black;">{{ i+1 }}</td>
                                                        <td style="border: 1px solid black;">{{ btb.lc_number }}</td>
                                                        <td style="border: 1px solid black;text-align:center;">{{ btb.lc_date }}</td>
                                                        <td style="border: 1px solid black;">{{ btb.sup_name }}</td>
                                                        <td style="text-align:center;border: 1px solid black;">{{ btb.lc_status.substring(0, 1) }}</td>
                                                        <td style="text-align:right;border: 1px solid black;">$ {{ parseFloat(btb.total_amend_amount).toFixed(2) }}</td>
                                                        <td style="text-align:center;border: 1px solid black;">{{ btb.item }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="5" style="text-align:center;border: 1px solid black;"><b>Total Value</b></td>
                                                        <td style="text-align:right;border: 1px solid black;"><b>$ {{ viewData.import_value }}</b></td>
                                                        <td style="border: 1px solid black;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="7" style="height:150px;vertical-align:bottom;">
                                                            <b>AUTHORISED SIGNATURE</b>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12" v-if="viewData.type === 'PRC'">
                                            <table class="table table-borderless table-sm" style="width:100%;">
                                                <tbody>
                                                    <tr>
                                                        <td colspan="6" style="text-align:center;">
                                                            <h4 style="font-weight:bold;text-decoration: underline;">PROCEEDS REALIZATION CERTIFICATE</h4>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="6" style="height:20px;"></td>
                                                    </tr>

                                                    <template v-if="[0.3,0.5,1].includes(parseFloat(viewData.incentive_type))">
                                                        <tr>
                                                            <td colspan="6" style="text-align:center;">
                                                                <h5 style="font-weight:bold;">
                                                                    (FOR USE WITH APPLICATION FOR  {{parseFloat(viewData.incentive_type)}}% SPECIAL CASH ASSISTANCE PURPOSE ONLY).
                                                                </h5>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6">
                                                                We certify that we have received USD ${{ viewData.total_rim_value }} ({{ viewData.total_rim_value_in_words }}) on account of {{ viewData.unit_name }} , having their factory at {{viewData.unit_address}} and Exporters Registration No.  <span v-if="parseInt(viewData.unit_id) === 1">260326210032219</span>
                                                                <span v-if="parseInt(viewData.unit_id) === 2">260326210105919</span>
                                                                <span v-if="parseInt(viewData.unit_id) === 3">260326210128919</span>  being the proceeds of export against
                                                                EXP Form numbers  as mentioned below and Export Contract {{viewData.sales_contract_text}} ({{viewData.sc_code}})

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;">
                                                                This is also certify that our records reveal that there is no discount allowed to them against repatriation of export proceds as per
                                                                <b v-if="parseInt(viewData.incentive_type) == 1">F.E. Circular No. 01/2020 dated 07.01.2020 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                                                                <b v-else>F.E. Circular No. 05/2024 dated 12.02.2024 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;">
                                                                The transaction has been/will be reported to the foreign exchange policy department, Bangladesh Bank, Dhaka in schudule A-1/0-1 summary statement S-1 for the month of as under of realization.
                                                            </td>
                                                        </tr>
                                                    </template>
                                                    <template v-else>
                                                        <tr>
                                                            <td colspan="6" style="text-align:center;">
                                                                <h5 style="font-weight:bold;">
                                                                    (FOR USE WITH APPLICATION FOR  NEW MARKET EXPLORATION CASH ASSISTANCE PURPOSE ONLY).
                                                                </h5>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6">
                                                                We certify that we have received USD ${{ viewData.total_rim_value }} ({{ viewData.total_rim_value_in_words }}) on account of {{ viewData.unit_name }} , having their factory at {{viewData.unit_address}} and Exporters Registration No.  <span v-if="parseInt(viewData.unit_id) === 1">260326210032219</span>
                                                                <span v-if="parseInt(viewData.unit_id) === 2">260326210105919</span>
                                                                <span v-if="parseInt(viewData.unit_id) === 3">260326210128919</span>  being the proceeds of export against
                                                                EXP Form numbers as mentioned below and Export Contract {{viewData.sales_contract_text}} ({{viewData.sc_code}})

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;">
                                                                This is also certify that our records reveal that there is no discount allowed to them against repatriation of export proceds as per
                                                                <b v-if="parseInt(viewData.incentive_type) == 4">F.E. Circular No. 21/2010 dated 09.11.2010 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                                                                <b v-else>F.E. Circular No. 05/2024 dated 12.02.2024 or there is no unrepatriated export proceds against export made by them during last 2 (two) years.</b>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;"></td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="6" style="height:20px;">
                                                                The transaction has been/will be reported to the foreign exchange policy department, Bangladesh Bank, Dhaka in schudule A-1/0-1 summary statement S-1 for the month of as under of realization.
                                                            </td>
                                                        </tr>
                                                    </template>

                                                    <tr>
                                                        <td colspan="6" style="height:20px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="border: 1px solid black;text-align:center;"><b>EXP No.</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Our  Bill Ref.</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Bill AmountIn USD</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Realised Amount In USD</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Date of Realization</b></td>
                                                        <td style="border: 1px solid black;text-align:center;"><b>Report Month</b></td>
                                                    </tr>
                                                    <tr v-for="(exp,i) in viewData.invoices" :key="i">
                                                        <td style="border: 1px solid black;text-align:center;">{{ exp.export_number }}</td>
                                                        <td style="border: 1px solid black;text-align:center;">{{ exp.bill_no }}</td>
                                                        <td style="border: 1px solid black;text-align:right;">${{ exp.invoice_value }}</td>
                                                        <td style="text-align:right;border: 1px solid black;">${{ exp.rim_value }}</td>
                                                        <td style="text-align:center;border: 1px solid black;">{{ exp.rcvdt }}</td>
                                                        <td style="text-align:center;border: 1px solid black;">{{ exp.report_month }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2" style="text-align:center;border: 1px solid black;"></td>
                                                        <td style="text-align:right;border: 1px solid black;"><b>USD ${{ viewData.total_invoice_value }}</b></td>
                                                        <td style="text-align:right;border: 1px solid black;"><b>USD ${{ viewData.total_rim_value }}</b></td>
                                                        <td colspan="2" style="border: 1px solid black;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="height:150px;vertical-align:bottom;">
                                                            <b>AUTHORISED SIGNATURE</b>
                                                        </td>
                                                        <td colspan="3" style="height:150px;vertical-align:bottom;text-align: right;">
                                                            <b>AUTHORISED SIGNATURE</b>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-12" v-if="viewData.type === 'BGMEA LETTER'">
                                            <div class="col">
                                                <div class="row">
                                                    <div class="col">
                                                        <div style="
                                                                    text-align: right !important;
                                                                ">
                                                            <img class="" :src="location+viewData.hr_unit_logo" alt="Image Not Found"
                                                                style="height: 100px" />
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row fixed-a4-height">
                                                    <div class="col">
                                                        <p>{{ viewData.sc_code }}</p>
                                                        <br>
                                                        <p>
                                                            বরাবর,<br>
                                                            মহাসচিব (বিজিএমইএ)<br>
                                                            বিজিএমইএ কমপ্লেক্স, ৭/৭এ, ব্লক # এইচ ১, সেক্টর # ১৭,<br>
                                                            উত্তরা, ধাকা-১২৩০।
                                                        </p>
                                                        <br>
                                                        <p v-if="[0.3,0.5,1].includes(parseFloat(viewData.incentive_type))" style="text-align:justify;">
                                                            বিষয়ঃ  {{ incentive_type_bangla[viewData.incentive_type.toString()] }}% বিশেষ নগদ সহায়তা গ্রহনের জন্য সুপারিশ পত্রের আবেদন।
                                                            <br><br>
                                                            জনাব,<br><br>
                                                            বিনীত নিবেদন এই যে, বিশ্ব মন্দা মকাবেলায় বাংলাদেশ ব্যাংকের সার্কুলার নং-{{[1].includes(parseInt(viewData.incentive_type)) ? '২৯ তারিখ ২০-০৯-২০২১' : '০৫ তারিখ ১২-০২-২০২৪'}} অনুযায়ী
                                                            মোট রপ্তানীর আওতায় ({{[1].includes(parseInt(viewData.incentive_type)) ? '২০২০-২০২১' : '২০২৩-২০২৪'}} অর্থবছর থেকে জাহাজীকৃত পন্যের ক্ষেত্রে) বিশ্ব মন্দা মোকাবেলায় সরকারী সহায়তা পাইবার জন্য আপনার দপ্তরে বাংলাদেশ ব্যাংকের নির্ধারিত ফরম
                                                            পূরণ করে দাখিল করা হইল।<br><br>
                                                            অতএব, মহোদয় নিকট আবেদন এই যে, উপরোক্ত তথ্যাদি বিবেচনা করিয়া {{ viewData.unit_name }} কে Contract No. {{ viewData.sales_contract_text }}
                                                            ({{ viewData.sc_code }}) {{ viewData.erp_code }} (File#{{ viewData.file_no+'/'+viewData.b_shortname }}) এর বিপরীতে বিশ্ব মন্দা মোকাবেলায় সরকারী
                                                            সহায়তা পাইবার জন্য আপনার দপ্তরে দাখিল কৃত বাংলাদেশ ব্যাংকের নির্ধারিত ফরমে বিজিএমইএ সনদপত্র প্রদান করার বাবস্থা করিতে আপনার অশেষ মর্জি হয়।
                                                        </p>
                                                        <p v-else  style="text-align:justify;">
                                                            বিষয়ঃ {{ incentive_type_bangla[viewData.incentive_type.toString()] }}% বাজার সম্প্রসারণ সহায়তা গ্রহনের জন্য সুপারিশ পত্রের আবেদন।
                                                            <br><br>
                                                            জনাব,<br><br>
                                                            বিনীত নিবেদন এই যে, বিশ্ব মন্দা মকাবেলায় বাংলাদেশ ব্যাংকের সার্কুলার নং-{{[4].includes(parseInt(viewData.incentive_type)) ? '২১ তারিখ ০৯-১১-২০১১' : '০৫ তারিখ ১২-০২-২০২৪'}} অনুযায়ী
                                                            নতুন বাজারে রপ্তানীর আওতায় সরকারী সহায়তা পাইবার জন্য আপনার দপ্তরে বাংলাদেশ ব্যাংকের নির্ধারিত ফরম
                                                            পূরণ করে দাখিল করা হইল।<br><br>
                                                            অতএব, মহোদয় নিকট আবেদন এই যে, উপরোক্ত তথ্যাদি বিবেচনা করিয়া {{ viewData.unit_name }} কে Contract No. {{ viewData.sales_contract_text }}
                                                            ({{ viewData.sc_code }}) {{ viewData.erp_code }} (File#{{ viewData.file_no+'/'+viewData.b_shortname }}) এর বিপরীতে বিশ্ব মন্দা মোকাবেলায় সরকারী
                                                            সহায়তা পাইবার জন্য আপনার দপ্তরে দাখিল কৃত বাংলাদেশ ব্যাংকের নির্ধারিত ফরমে বিজিএমইএ সনদপত্র প্রদান করার বাবস্থা করিতে আপনার অশেষ মর্জি হয়।
                                                        </p>
                                                        <br>
                                                        <p>
                                                            নিবেদক,<br>
                                                            {{ viewData.unit_name_bn }}
                                                        </p>
                                                        <br>
                                                        <img class="" :src="location+'/assets/images/abu-zaheed-signature.png'" alt="Image Not Found"
                                                                style="height: 35px" />
                                                        <p>
                                                            আবু জাহেদ<br>
                                                            সিনিয়র ম্যানেজার কমার্শিয়াল
                                                            <br><br>
                                                            {{parseInt(viewData.incentive_type) == 1 ? 'সংযুক্তিঃ ফরম "খ"' : 'সংযুক্তিঃ ফরম "ঘ"' }} ।
                                                        </p>
                                                    </div>
                                                </div>

                                                <div class="content-footer-part">
                                                    <div class="row bb-2" style="font-style: italic">
                                                        <p style="font-family: 'Italianno', cursive; color: #d0a446; font-weight: bolder;">
                                                            {{ viewData.unit_name }}
                                                        </p>
                                                    </div>
                                                    <div class="row footer-address-section">
                                                        <div class="col br-2">
                                                            <p>
                                                                <span style="font-weight: 700;">Factory:</span> {{ viewData.unit_address }}
                                                            </p>
                                                            <p>
                                                                {{ viewData.hr_unit_telephone }}
                                                            </p>
                                                            <p>
                                                                Email:mbmcomm@mbmdhaka.com
                                                            </p>
                                                        </div>
                                                        <div class="col">
                                                            <p>
                                                                <span style="font-weight: 700;">Corporate Office:</span> Plot:
                                                                # 1358, Road # 50
                                                                (old),9 (new)
                                                            </p>
                                                            <p>
                                                                Avenue # 11, Mirpur
                                                                DOHS,Dhaka, PABX:
                                                                +8809611 411 411
                                                            </p>
                                                            <p>
                                                                Email:info@mbmdhaka.com
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-md-12" v-if="viewData.type === 'BANK FORWARDING'">
                                            <div class="col">
                                                <div class="row">
                                                    <div class="col">
                                                        <div style="height: 100px">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row fixed-a4-height">
                                                    <div class="col">
                                                        <p style="margin:0px;">{{ viewData.sc_code }}</p>
                                                        <br>
                                                        <p>
                                                            The Manager<br>
                                                            {{ viewData.lean_bank }}<br>
                                                        </p>
                                                        <p style="margin:0;text-transform:capitalize;" v-html="viewData.lean_bank_address"></p>
                                                        <br>
                                                        <p v-if="[0.3,0.5,1].includes(parseFloat(viewData.incentive_type))" style="text-align:justify;">
                                                            <b style="text-decoration:underline;">Sub : Special Exploration assistance ({{ viewData.incentive_type }}%) (Unit: {{ viewData.unit_name }})</b>
                                                            <br>
                                                            <br>
                                                            Dear Sir,<br><br>
                                                            With reference to the FE Circular No. {{parseInt(viewData.incentive_type) === 1 ? '39,01 dated 10th October 19,7th January 2020' : (viewData.incentive_type === '0.5' ? '05 dated 12th February, 2024' : '12 dated 30th June, 2024')}} issued by
                                                            the foreign Currency Regulations Department of Bangladesh Bank Head Office, Dhaka on above,
                                                            we enclose the certified true Copies of the following documents for Export File No.
                                                            {{ viewData.file_no+'/'+viewData.b_shortname }} (Contract No. {{ viewData.sales_contract_text }} ({{ viewData.sc_code }})
                                                            {{ viewData.erp_code }}) support of our Claim for <b>US$ {{ viewData.total_incentive_value }}</b>
                                                        </p>
                                                        <p v-else  style="text-align:justify;">
                                                            <b style="text-decoration:underline;">Sub : New Market Exploration assistance ({{ viewData.incentive_type }}%) (Unit: {{ viewData.unit_name }})</b>
                                                            <br>
                                                            <br>
                                                            Dear Sir, <br><br>
                                                            With reference to the FE Circular No. {{parseInt(viewData.incentive_type) === 4 ? '21 dated 09th November, 2010' : (parseInt(viewData.incentive_type) === 3 ? '05 dated 12th February, 2024' : '12 dated 30th June, 2024')}} issued by the foreign
                                                            Currency Regulations Department of Bangladesh Bank Head Office, Dhaka on above, we enclose
                                                            the certified true Copies of the following documents for Export File No. {{ viewData.file_no+'/'+viewData.b_shortname }}
                                                            (Contract No. {{ viewData.sales_contract_text }} ({{ viewData.sc_code }}) {{ viewData.erp_code }}) support of our Claim for US$ {{ viewData.total_incentive_value }}
                                                        </p>
                                                        <p>
                                                            <ol style="margin-left:30px;margin-top:10px;">
                                                                <li>Application Form-A duly completed by us.</li>
                                                                <li>Export Registration Certificate.</li>
                                                                <li>Certificate from BGMEA.</li>
                                                                <li>PRC from Bank.</li>
                                                                <li>Import & Local L/C value Certificate.</li>
                                                                <li>L/C documents for Import.</li>
                                                                <li>L/C documents for local Purchases.</li>
                                                                <li>L/C documents for Export.</li>
                                                                <li>Commercial Invoice for Export.</li>
                                                                <li>Packing list.</li>
                                                                <li>Bill of Lading.</li>
                                                                <li>Export Bill of Entry</li>
                                                            </ol>
                                                        </p>
                                                        <p>
                                                            You are requested kindly to take necessary action in this regard and Settle our above
                                                            claim at the earliest.
                                                            <br><br>
                                                            Thanking You<br>
                                                            Yours faithfully,<br><br>
                                                            For {{ viewData.unit_name }},

                                                        </p>
                                                        <br>
                                                        <br>
                                                        <br>
                                                        <p style="width:200px;border-top:1px solid black;"></p>
                                                        <p>
                                                            {{ viewData.bank_authorizer_name }}<br>
                                                            {{ viewData.bank_authorizer_designation }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="row footer-address-section">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="othersReportModal = false"><i class="las la-times"></i> Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--End :: BTB,PRC,BGMEA,BANK Forwarding Report-->

        <!--Start :: Line Forwarding Report-->
        <div id="right_modal_item" v-if="lineForwardingReportModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg" role="document" style="width: 100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-6 d-flex">
                                <a class="view prev_btn-job" @click="lineForwardingReportModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                                    <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ viewData.code }} - Line Forwarding</h5>
                            </div>
                            <div class="col-md-6 text-right">
                                <button type="button"
                                        class="btn btn-sm btn-primary hidden-print mr-3"
                                        @click="printLineForwardingReport()"
                                        data-toggle="tooltip"
                                        data-placement="top"
                                        title=""
                                        data-original-title="Print Report"
                                        style="font-size: 14px;">
                                        <i class="las la-print"></i>
                                    </button>
                                     <a :href="`/commercial/cash-incentive/line-forwarding-report?id=${viewData.id}&&excel=download`"
                                     target="_blank" class="btn btn-sm btn-info hidden-print" data-toggle="tooltip" data-placement="top" title=""
                                      data-original-title="Excel Download" style="font-size: 14px">
                                    <i class="fa fa-file-excel-o"></i>
                                    </a>
                            </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" id="printLineForwardingArea" style="padding: 10px 0 0 0;width:100%;">
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12" style="width:100%;text-align:center;">
                                            <b style="font-size:18px;text-transform:uppercase;">Line Forwarding</b><br>
                                            <b>File No.: {{ viewData.file_no }}</b>
                                        </div>
                                        <table class="table table-bordered table-sm line-forwarding-table" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <td style="text-align:center;font-weight:bold;">SL</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">Invoice No.</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">Invoice Dt.</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">Style No.</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">Shipping mode</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">Forwarder</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">BL No.</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">ELC No.</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">VSL Sail</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">Shipping Company</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">Container No.</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">SB No</td>
                                                    <td style="text-align:center;font-weight:bold;white-space: nowrap;">SB Date</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(invoice, i) in viewData.invoices" :key="i">
                                                    <td style="text-align:center;vertical-align: top;">{{ i+1 }}</td>
                                                    <td style="text-align:center;vertical-align: top;white-space: nowrap;">{{ invoice.invoice_no }}</td>
                                                    <td style="text-align:center;vertical-align: top;white-space: nowrap;">{{ invoice.invdt }}</td>
                                                    <td style="text-align:left;vertical-align: top;" v-html="invoice.style_name ? addNewLine(invoice.style_name) : null"></td>
                                                    <td style="text-align:center;vertical-align: top;white-space: nowrap;">{{ invoice.shipping_mode }}</td>
                                                    <td style="vertical-align: top;">{{ invoice.forwarder_name }}</td>
                                                    <td style="vertical-align: top;white-space: nowrap;">{{ invoice.bl_no }}</td>
                                                    <td style="vertical-align: top;white-space: nowrap;">{{ invoice.elc_no }}</td>
                                                    <td style="text-align:center;vertical-align: top;white-space: nowrap;">{{ invoice.vslsail }}</td>
                                                    <td style="vertical-align: top;">{{ invoice.ship_company_name }}</td>
                                                    <td style="vertical-align: top;white-space: nowrap;">{{ invoice.container_no }}</td>
                                                    <td style="vertical-align: top;white-space: nowrap;">{{ invoice.ship_bill_no }}</td>
                                                    <td style="vertical-align: top;white-space: nowrap;">{{ invoice.ship_bill_date }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="lineForwardingReportModal = false"><i class="las la-times"></i> Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!--End :: Line Forwarding Report-->

         <OracleFormKaaFourPercentModal v-if="viewOracleFormKaaFourPercentModal" :item="viewData" @hideModal="viewOracleFormKaaFourPercentModal = false" />
         <OracleFormKaaFourPercent2pModal v-if="viewOracleFormKaaFourPercent2pModal" :item="viewData" @hideModal="viewOracleFormKaaFourPercent2pModal = false" />
         <OracleFormGhaFourPercentModal v-if="viewOracleFormGhaFourPercentModal" :item="viewData" @hideModal="viewOracleFormGhaFourPercentModal = false" />
         <OracleFormGhaFourPercent2pModal v-if="viewOracleFormGhaFourPercent2pModal" :item="viewData" @hideModal="viewOracleFormGhaFourPercent2pModal = false" />

         <OracleFormKaaOnePercentModal v-if="viewOracleFormKaaOnePercentModal" :item="viewData" @hideModal="viewOracleFormKaaOnePercentModal = false" />
         <OracleFormKaaOnePercent2pModal v-if="viewOracleFormKaaOnePercent2pModal" :item="viewData" @hideModal="viewOracleFormKaaOnePercent2pModal = false" />
         <OracleFormKhaOnePercentModal v-if="viewOracleFormKhaOnePercentModal" :item="viewData" @hideModal="viewOracleFormKhaOnePercentModal = false" />
         <OracleFormKhaOnePercent2pModal v-if="viewOracleFormKhaOnePercent2pModal" :item="viewData" @hideModal="viewOracleFormKhaOnePercent2pModal = false" />

         <PendingInvoices v-if="pendingInvoicesModal" :item="viewData" @hideModal="pendingInvoicesModal = false" />

    </div><!-- /.page-content -->
</template>

<script>
import OracleFormKaaFourPercentModal from './OracleFormKaaFourPercentModal.vue';
import OracleFormKaaFourPercent2pModal from './OracleFormKaaFourPercent2pModal.vue';
import OracleFormGhaFourPercentModal from './OracleFormGhaFourPercentModal.vue';
import OracleFormGhaFourPercent2pModal from './OracleFormGhaFourPercent2pModal.vue';

import OracleFormKaaOnePercentModal from './OracleFormKaaOnePercentModal.vue';
import OracleFormKaaOnePercent2pModal from './OracleFormKaaOnePercent2pModal.vue';
import OracleFormKhaOnePercentModal from './OracleFormKhaOnePercentModal.vue';
import OracleFormKhaOnePercent2pModal from './OracleFormKhaOnePercent2pModal.vue';
import PendingInvoices from './PendingInvoices.vue';

export default {
    name: "OracleCashIncentive",
    components:{
        OracleFormKaaFourPercentModal,
        OracleFormKaaFourPercent2pModal,
        OracleFormGhaFourPercentModal,
        OracleFormGhaFourPercent2pModal,

        OracleFormKaaOnePercentModal,
        OracleFormKaaOnePercent2pModal,
        OracleFormKhaOnePercentModal,
        OracleFormKhaOnePercent2pModal,
        PendingInvoices

    },
    props:['attributes'],
    data() {
        return {
            url: window.location.origin,
            loading: true,
            invoiceLoader: false,
            othersReportModal: false,
            pendingInvoicesModal: false,
            lineForwardingReportModal: false,
            viewOracleFormKaaFourPercentModal:false,//4%
            viewOracleFormKaaFourPercent2pModal:false,//4%
            viewOracleFormGhaFourPercentModal:false,//4%
            viewOracleFormGhaFourPercent2pModal:false,//4%
            viewOracleFormKaaOnePercentModal:false,//1%
            viewOracleFormKaaOnePercent2pModal:false,//1%
            viewOracleFormKhaOnePercentModal:false,//1%
            viewOracleFormKhaOnePercent2pModal:false,//1%
            totalDesserts: 0,
            options: {},
            filterFileInput: '',
            filterUnitInput: '',
            filterBankInput: '',

            location:'',
            search: "",
            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10,15, 20, 25, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/cash-incentive/percentage-list-data",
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
                        textAlign: "center",
                    },
                    {
                        title: "ERP Code",
                        type: "text",
                        key: "code",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Unit",
                        type: "text",
                        key: "unit_id",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Buyer",
                        type: "text",
                        key: "buyer_id",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Bank",
                        type: "text",
                        key: "lean_bank_id",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "File No.",
                        type: "text",
                        key: "file_no",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Incentive Type",
                        type: "text",
                        key: "incentive_type",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
                    },
                    {
                        title: "Total RIM Value ($)",
                        type: "text",
                        key: "total_rim_value",
                        isVisible: true,
                        orderable: true,
                        textAlign: "right",
                    },
                    {
                        title: "Total Incentive Value ($)",
                        type: "text",
                        key: "total_incentive_value",
                        isVisible: true,
                        orderable: true,
                        textAlign: "right",
                    },
                    {
                        title: "Bank Sub. Date",
                        type: "text",
                        key: "bs_dt",
                        isVisible: true,
                        orderable: false,
                        textAlign: "center",
                    },
                    {
                        title: "Cert. Rcv. Date",
                        type: "text",
                        key: "cr_dt",
                        isVisible: true,
                        orderable: false,
                        textAlign: "center",
                    },
                    {
                        title: "Fund Cr. Date",
                        type: "text",
                        key: "fc_dt",
                        isVisible: true,
                        orderable: false,
                        textAlign: "center",
                    },
                    {
                        title: "Status",
                        type: "text",
                        key: "status",
                        isVisible: true,
                        orderable: true,
                        textAlign: "center",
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
                    code: "",
                    file_no: "",
                    buyer_id: "",
                    unit_id: "",
                    lean_bank_id: "",
                    incentive_type: "",
                    status: "",
                },
            },
            tableData: [],
            viewData:{
                total_rim_value:0,
                total_fread_value:0,
                total_insurance_value:0,
                total_net_fob_value:0,
                total_incentive_value:0,
            },
            loader:false,
            incentive_type_bangla: {'0.3': '০.৩', '0.5': '০.৫', '1': '১', '2': '২', '3': '৩', '4': '৪'},
            incentives:['0.3','0.5','1','2','3','4'],
            status:[
                    {name:'Work In Progress',value:1},
                    {name:'At Bank',value:2},
                    {name:'Observation Received',value:3},
                    {name:'Waiting For Certificate',value:4},
                    {name:'Certificate Received',value:5},
                    {name:'Submitted To Bangladesh Bank',value:6},
                    {name:'Payment Received',value:7}
                ]
        };
    },

    mounted() {
        this.location =  window.location.origin;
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
            }, 1000);
        },
        "options.filter.code": function () {
            this.getListData();
        },
        "options.filter.file_no": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
        "options.filter.unit_id": function () {
            this.getListData();
        },
        "options.filter.lean_bank_id": function () {
            this.getListData();
        },
        "options.filter.incentive_type": function () {
            this.getListData();
        },
        "options.filter.status": function () {
            this.getListData();
        },
    },

    methods: {
        showPendingInvoices()
        {
            if(this.invoiceLoader) return;
            this.viewData = {};
            this.invoiceLoader = true;
            try {
                axios
                    .get(`/commercial/cash-incentive/pending-invoice-list`)
                    .then((response) => {
                        this.invoiceLoader = false;
                        this.viewData = response.data;
                        this.pendingInvoicesModal = true;
                    });
            } catch (e) {
                this.invoiceLoader = false;
                console.log(e);
            }
        },
        //Start::DataTable
        async getListData(url) {
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter, this.options.exports) })
                .then((res) => {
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
        async exportData(type) {
            this.options.exports.excel = type === 'excel';
            this.options.exports.csv = type === 'csv';
            await axios.get("/commercial/cash-incentive/percentage-list-data", { params: Object.assign(this.options.request, this.options.filter, this.options.exports) })
                .then((response) => {
                    if (response.data.download) {
                        window.open(response.data.download, '_blank');
                        this.options.exports.excel = "";
                        this.options.exports.csv = "";
                    }
                })
                .catch((error) => {
                    $(".app-loader").hide();
                    $.notify("Something wrong, please try again!", "error");
                    console.log(error);
                });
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

        //End::DataTable

        viewOthersReport(item,type){ //1=BTB,2=PRC
            this.viewData = {};
            try {
                axios
                    .get(`/commercial/cash-incentive/others-report?id=${item.id}&&type=${type}&&excel=`)
                    .then((response) => {
                        this.viewData = response.data;
                        let report_type ='';
                        if(type == 1)
                        {
                            report_type = 'BTB';
                        }else if(type == 2)
                        {
                            report_type = 'PRC';
                        }else if(type == 3)
                        {
                            report_type = 'BGMEA LETTER';
                        }else if(type == 4)
                        {
                            report_type = 'BANK FORWARDING';
                        }
                        this.viewData.type = report_type;
                        this.othersReportModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFormKaaFourPrcnt(item)
        {
            this.loader = true;
            this.viewData = {};
            try {
                axios
                    .get(`/commercial/cash-incentive/report-data/${item.id}`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewOracleFormKaaFourPercentModal = true;
                        setTimeout(() => {
                            this.loader = false;
                        }, 500);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFormKaaFourPrcnt2p(item)
        {
            this.viewOracleFormKaaFourPercent2pModal = true;
            this.viewData = item;
        },
        viewFormGhaFourPrcnt(item)
        {
            this.loader = true;
            this.viewData = {};
            try {
                axios
                    .get(`/commercial/cash-incentive/report-data/${item.id}`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewOracleFormGhaFourPercentModal = true;
                        setTimeout(() => {
                            this.loader = false;
                        }, 500);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFormGhaFourPrcnt2p(item)
        {
            this.loader = true;
            this.viewData = {};
            try {
                axios
                    .get(`/commercial/cash-incentive/report-data/${item.id}`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewOracleFormGhaFourPercent2pModal = true;
                        setTimeout(() => {
                            this.loader = false;
                        }, 500);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFormKaaOnePrcnt(item)
        {
            this.loader = true;
            this.viewData = {};
            try {
                axios
                    .get(`/commercial/cash-incentive/report-data/${item.id}`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewOracleFormKaaOnePercentModal = true;
                        setTimeout(() => {
                            this.loader = false;
                        }, 500);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFormKaaOnePrcnt2p(item)
        {
            this.viewOracleFormKaaOnePercent2pModal = true;
            this.viewData = item;
        },
        viewFormKhaOnePrcnt(item)
        {
            this.loader = true;
            this.viewData = {};
            try {
                axios
                    .get(`/commercial/cash-incentive/report-data/${item.id}`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewOracleFormKhaOnePercentModal = true;
                        setTimeout(() => {
                            this.loader = false;
                        }, 500);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        viewFormKhaOnePrcnt2p(item)
        {
            this.loader = true;
            this.viewData = {};
            try {
                axios
                    .get(`/commercial/cash-incentive/report-data/${item.id}`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.viewOracleFormKhaOnePercent2pModal = true;
                        setTimeout(() => {
                            this.loader = false;
                        }, 500);
                    });
            } catch (e) {
                console.log(e);
            }
        },
        lineForwardingReport(item)
        {
            this.viewData = {};
            try {
                axios
                    .get(`/commercial/cash-incentive/line-forwarding-report?id=${item.id}&&excel=`)
                    .then((response) => {
                        this.viewData = response.data;
                        this.lineForwardingReportModal = true;

                    });
            } catch (e) {
                console.log(e);
            }
        },
        printReport(){
            var base_url = window.location.origin;
            const reports = ['BGMEA LETTER','BANK FORWARDING','PRC'];
            console.log(this.viewData.type);

            if(reports.includes(this.viewData.type))
            {
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/bootstrap-5-2-0.css",
                        base_url + "/assets/css/print/commercial/incentive-report.css",
                        base_url + "/assets/css/print/commercial/footer.css",
                    ],
                });
            }else{
                var print = new SimplePrint({
                    styles: [
                        base_url + "/assets/css/bootstrap-5-2-0.css",
                        base_url + "/assets/css/print/commercial/cash-incentive.css",
                    ],
                });
            }

            print.render(document.getElementById("printArea"));
        },
        printLineForwardingReport() {
            var base_url = window.location.origin;
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/import-monitoring.css",
                ],
            });

            print.render(document.getElementById("printLineForwardingArea"));
        },

        addNewLine(invoices)
        {
            let parts = invoices.split(', ');
            let threshold = 1;
            let result = parts.reduce((acc, cur, index) => {
                acc += cur.trim();
                if ((index + 1) % threshold === 0 && index !== parts.length - 1) {
                    acc += ',<br>';
                } else {
                    acc += '';
                }

                return acc;
            }, '');

            return result;
        }
    }
}
</script>

<style scoped>
.floating-title {
    position: absolute;
    top: -13px;
    left: 15px;
    background: white;
    padding: 0px 5px 5px 5px;
    font-weight: 500;
}
.bordered {
    border: 1px #ccc solid;
}
.sticky-head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 1055;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 1055;
}

.bt-1 {
    border-top: 1px solid #000;
    width: 137px !important;
}

.fixed-a4-height table.table-bordered>tbody>tr>td {
    border: 1px solid #000;
}

.bb-2 {
    border-bottom: 2px solid #000;
}

.bb-1 {
    border-bottom: 1px solid #000;
    font-size: 9pt !important;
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
        height: 16px !important;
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
    .modal-footer {
        position: fixed;
        bottom: 0;
        right: 0;
        width: 100%;
        background-color: inherit;
        z-index: 1055;
        background: #fff;
        z-index: 99999;
    }
    .modal-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
        border-bottom-right-radius: calc(0.3rem - 1px);
        border-bottom-left-radius: calc(0.3rem - 1px);
    }
    #amendment_section td {
        vertical-align: middle !important;
    }
    #amendment_section th,
    #amendment_section td {
        font-size: 11px;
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
    .float-span {
        position: absolute;
        top: 0px;
        right: 16px;
        background: white;
        width: 35px;
        height: 35px;
        border-radius: 0 6px 6px 0;
        padding: 9px 0;
        font-size: 10px;
        text-align: center;
        border: 1px solid #d7dbda;
    }
    .w-80px {
        width: 80px !important;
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
    .remove-icon {
        position: absolute;
        left: -5px;
        top: -5px;
        z-index: 99;
        font-size: 17px;
        color: red;
        background: white;
        border-radius: 50%;
    }

    /* This bridges the gap so you can mouse into the tooltip without it disappearing */
    .tooltip-wrapper {
        position: relative;
    }

    .tooltip-wrapper .toolTip {
        background: #ff6f00;
        bottom: 100%;
        color: #fff;
        display: block;
        left: -65px;
        margin-bottom: 5px;
        opacity: 0;
        padding: 5px;
        pointer-events: none;
        position: absolute;
        width: 250px;
        transform: translateY(10px);
        transition: all 0.25s ease-out;
        -ms-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        -o-box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.28);
        border-radius: 5px;
        text-align: center;
        z-index: 999;
    }

    .tooltip-wrapper .toolTip:before {
        bottom: -20px;
        content: " ";
        display: block;
        height: 20px;
        left: 0;
        position: absolute;
        width: 100%;
    }

    /* CSS Triangles - see Trevor's post */
    .tooltip-wrapper .toolTip:after {
        border-left: solid transparent 10px;
        border-right: solid transparent 10px;
        border-top: solid #ff6f00 10px;
        bottom: -10px;
        content: " ";
        height: 0;
        left: 50%;
        margin-left: -13px;
        position: absolute;
        width: 0;
    }

    .tooltip-wrapper:hover .toolTip {
        opacity: 1;
        pointer-events: auto;
        -webkit-transform: translateY(0px);
        -moz-transform: translateY(0px);
        -ms-transform: translateY(0px);
        -o-transform: translateY(0px);
        transform: translateY(0px);
    }
    .custom-bg {
        background: #e9ecef;
    }
    .sticky-head {
        position: sticky;
        top: 0;
        background: #fff;
    }
    .c-table td {
        white-space: nowrap;
    }
    .custom-input-div {
        border: 1px solid #d7dbda;
        height: 35px;
        border-radius: 5px;
        display: flex;
        justify-content: flex-start;
        align-items: center;
        padding-left: 10px;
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
    .c-table {
    }

    table.c-table thead th {
        white-space: nowrap !important;
        vertical-align: middle !important;
    }

    table.c-table thead th span {
        position: absolute;
        right: 0;
    }

    table.c-table th {
        white-space: nowrap !important;
    }
    table.c-table td {
        white-space: nowrap !important;
    }
    span.pull-right.cursor-pointer {
        position: absolute;
        right: 0;
    }
    th.text-center.table-title {
        vertical-align: middle;
    }
    table th input {
        width: 100%;
    }

</style>

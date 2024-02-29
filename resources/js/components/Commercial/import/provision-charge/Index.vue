<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="col-md-12 text-right">
                    <button class="btn btn-primary btn-sm" @click="addItem"><i class="las la-plus-circle"></i> Add New</button>
                </div>
                <div class="panel panel-info">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-12 col-md-10">
                                <div class="btn-group" role="group">
                                    <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm  dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        {{ checkPerPage !== '' ? checkPerPage : options.request.per_page }}
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                        <a v-for="(show_per_page, show_per_page_index) in showPerPage" :key="show_per_page_index" class="dropdown-item" @click.prevent="loadPerPageData(show_per_page)">{{ show_per_page }}</a>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" @click.prevent="refreshTable" class="btn btn-primary btn-sm  ml-2"> <i class="la la-refresh"></i> Refresh </a>
                            </div>

                            <div class="col-sm-12 col-md-2">
                                <div class="form-group has-search">
                                    <span class="fa fa-search form-control-feedback"></span>
                                    <input type="search" class="form-control border-primary search-input" v-model.trim="options.request.search" autofocus placeholder="Type here to search..." />
                                    <!--<span class="fa fa-times form-control-clear"></span>-->
                                </div>
                            </div>
                        </div>
                        <br/>
                        <template>
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="table-container">
                                        <table class="table table-bordered table-sm" id="app-table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center table-title" v-for="(column, index) in options.columns" v-if="column.isVisible" :key="index">
                                                        {{ column.title }}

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
                                                <tr v-else v-for="(row, row_index) in options.responseData" :key="row_index" :style="parseInt(row.lc_type_id) == 4 ? 'background:#ffe3b0;' : ''">
                                                    <td :style="`text-align:${column.textAlign}`" v-for="(column, column_index) in options.columns" :key="column_index">
                                                        <template v-if="column.type === 'sl'">
                                                            {{ (parseInt(row_index) + parseInt(1)) }}
                                                        </template>
                                                        <template v-else-if="column.type === 'text'">
                                                            <template v-if="column.key === 'ibct_id'">
                                                                {{ row.bill_type.type_name }}
                                                            </template>
                                                            <template v-else-if="column.key === 'sm_id'">
                                                                {{ row.shipping_mode.shipping_mode_name }}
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
                                                                <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                                                                    <i class="las la-cog icon-action action-icon-group"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-button-menu">
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="editItem(row)"><i class="ace-icon fa fa-pencil bigger-120"></i> <span class="text-black">Edit</span>
                                                                    </a>
                                                                    <a type="button" class="dropdown-item btn btn-sm btn-secondary hidden-print"
                                                                        @click="viewItem(row)"><i class="text-warning fa fa-eye bigger-120"></i> <span class="text-black">View</span>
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
        </div>

        <div id="splTrack-modal" v-if="dialog" tabindex="-1" role="dialog" aria-labelledby="sizeLabel"
            class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
            <div class="modal-dialog right-modal-width" :class="([2,3]).includes(parseInt(fields.payment_type)) ? 'modal-xl' : 'modal-lg'" role="document" >
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title right-modal-title text-center capitalize text-white" id="modal-title-right"> {{ modalTitle }} </h5>
                        <button v-if="modalType === 'View'"
                                    type="button"
                                    class="btn btn-sm btn-warning hidden-print"
                                    @click="printReport()"
                                    data-toggle="tooltip"
                                    data-placement="top"
                                    title=""
                                    data-original-title="Print Report"
                                    style="font-size: 14px"
                                >
                                    <i class="las la-print"></i>
                                </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3"  v-if="modalType === 'View'">
                                    <div style="width: 65%; margin: 0 auto;"  id="printArea">
                                        <table class="table table-borderless c-table" width="100%">
                                            <tbody>
                                                <tr>
                                                    <td style="text-transform:uppercase;text-align:center;padding-bottom:10px;">
                                                        <h5 style="text-transform:uppercase;font-weight:bold;margin:0;color:black;font-size: 15px;border: 2px solid black;width: 250px;margin: 0 auto;">Import Provision Charge</h5>
                                                        <p><b style="font-size: 13px;">Date : </b>{{ viewData.bill_date }}</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <table class="table table-bordered c-table" id="invoice_table" width="100%">
                                            <tbody>
                                                <tr>
                                                    <td width="9%" style="border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">File No.</b></td>
                                                    <td width="42%" style="border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">: {{ viewData.file_no }}</b></td>
                                                    <td width="30%" style="text-align:right;border-bottom: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">BL No.:</b></td>
                                                    <td width="20%" style="text-align:right;border-bottom: 1px solid white;border-left: 1px solid white;"><b style="font-size: 13px;">{{ viewData.bl_no }}</b></td>
                                                </tr>
                                                <tr>
                                                    <td style="border-top: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">Cartons</b></td>
                                                    <td style="border-top: 1px solid white;border-left: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">:{{ viewData.package }}</b></td>
                                                    <td style="text-align:right;border-top: 1px solid white;border-left: 1px solid white;border-right: 1px solid white;"><b style="font-size: 13px;">INV Value:</b></td>
                                                    <td style="text-align:right;border-top: 1px solid white;border-left: 1px solid white;"><b style="font-size: 13px;">$ {{ viewData.pkg_value }}</b></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <br>
                                        <table class="table table-bordered table-sm" id="invoice_table"  width="100%">
                                            <tbody>
                                                <tr v-for="(type,k) in viewData.bill_types" :key="k">
                                                    <td>{{ k+1 }}. {{ type.name }}</td>
                                                    <td style="border-right:1px solid white;text-align: right;">TK</td>
                                                    <td style="border-left:1px solid white;text-align: right;">{{type.amount}}</td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td class="text-left"><b style="font-size: 14px;">GRAND TOTAL</b></td>
                                                    <td style="border-right:0;text-align: right;"><b style="font-size: 14px;">TK</b></td>
                                                    <td style="border-left:0;text-align: right;"><b style="font-size: 14px;">{{ viewData.grand_total }}</b></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 text-right" style="border-top: 1px solid #eee;">
                                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="container-fluid pt-3" v-else>
                                    <div class="row">

                                        <div class="col-md-4 col-sm-4 px-1 py-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.type" :options="cf_type" id="type" placeholder="Select Please">
                                                <template slot="no-options">
                                                Select Please
                                                </template>
                                                </v-select>
                                                <label for="type">C&amp;F Type</label>
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-sm-4 px-1 py-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.ibct_id" :options="attributes.types" id="ibct_id" label="type_name" :reduce="item => item.id" placeholder="Select Please">
                                                <template slot="no-options">
                                                Select Please
                                                </template>
                                                </v-select>
                                                <label for="ibct_id">Charge Type</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 px-1 py-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <v-select v-model="fields.sm_id" :options="attributes.shipping_modes" id="sm_id" label="shipmode" :reduce="(item) => item.id" placeholder="Select Please">
                                                <template slot="no-options">
                                                Select Please
                                                </template>
                                                </v-select>
                                                <label for="sm_id">Shipping Mode</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-sm-4 px-1 py-0 pb-3">
                                            <div class="form-group has-required has-float-label">
                                                <label for="sm_id">Payment Type</label>
                                                <div class="radio-section">
                                                    <input type="radio" v-model="fields.payment_type" @change="setJsonData" name="payment_type" id="payment_type_1" value="1"> Flat Amount
                                                    <input type="radio" class="ml-3" v-model="fields.payment_type" @change="setJsonData" name="payment_type" id="payment_type_2" value="2"> Container Wise
                                                    <input type="radio" class="ml-3" v-model="fields.payment_type" @change="setJsonData" name="payment_type" id="payment_type_3" value="3"> Unit Wise
                                                    <input type="radio" class="ml-3" v-model="fields.payment_type" @change="setJsonData" name="payment_type" id="payment_type_4" value="4"> Percentage On Amount
                                                </div>
                                            </div>
                                        </div>
                                        <template v-if="parseInt(fields.payment_type) === 1 || parseInt(fields.payment_type) === 4">
                                            <div class="card mb-3" v-for="(data,i) in fields.json_data" :key="i" :style="i == 0 ? 'z-index: 99;' : 'z-index:9;'">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">{{data.type}}</h5>
                                                    <table class="table table-bordered table-sm" style="width:100%;">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center">Start Day</th>
                                                                <th class="text-center">End Day</th>
                                                                <th class="text-center">Currency</th>
                                                                <th class="text-center">{{ parseInt(fields.payment_type) === 4 ? 'Percentage' : 'Amount' }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td><input type="number" min="1" class="form-control text-center" style="width:150px;" v-model="data.start_day" /></td>
                                                                <td><input type="number" min="1" class="form-control text-center" style="width:150px;" v-model="data.end_day" /></td>
                                                                <td>
                                                                    <v-select v-model="data.currency" :options="attributes.currencies" style="width:150px;" :id="`currency_${i}`" label="currency_name" :reduce="item => item.currency_name" placeholder="Select Please">
                                                                    <template slot="no-options">
                                                                    Select Please
                                                                    </template>
                                                                    </v-select>
                                                                </td>
                                                                <td><input type="number" min="1" class="form-control text-right" v-model="data.amount" /></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-if="parseInt(fields.payment_type) === 2">
                                            <div class="card mb-3" v-for="(data,i) in fields.json_data" :key="i" :style="i == 0 ? 'z-index: 99;' : 'z-index:9;'">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">{{data.type}}</h5>
                                                    <template v-for="(container,k) in data.containers">
                                                        <div class="row" :key="i+'_'+k">
                                                            <div class="col-md-4 col-sm-4 px-1 py-0 pb-3" >
                                                                <div class="form-group has-required has-float-label">
                                                                    <v-select v-model="container.container_type" :options="container_type" :id="`container_type_${i}_${k}`" placeholder="Select Please">
                                                                    <template slot="no-options">
                                                                    Select Please
                                                                    </template>
                                                                    </v-select>
                                                                    <label  :id="`container_type_${i}_${k}`">Container Type</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 col-sm-4 px-1 py-0 pb-3" >
                                                                <div class="form-group has-float-label">
                                                                    <v-select v-model="container.ps_type" :options="ps_type" :id="`ps_type_${i}_${k}`" placeholder="Select Please">
                                                                    <template slot="no-options">
                                                                    Select Please
                                                                    </template>
                                                                    </v-select>
                                                                    <label  :id="`ps_type_${i}_${k}`">Port/Shipping Line</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 col-sm-4 px-1 py-0 pb-3" >
                                                                <div class="form-group has-required has-float-label">
                                                                    <button v-if="k==0" type="button" class="btn btn-sm btn-success" @click="addMoreContainer(data)"><i class="fa fa-plus-square"></i></button>
                                                                    <button v-else type="button" class="btn btn-sm btn-danger" @click="data.containers.splice(k,1)"><i class="fa fa-minus-square"></i></button>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <table class="table table-bordered table-sm" style="width:100%;">
                                                                    <thead>
                                                                        <tr>
                                                                            <th class="text-center">Size</th>
                                                                            <th class="text-center">Start Day</th>
                                                                            <th class="text-center">End Day</th>
                                                                            <th class="text-center">UOM</th>
                                                                            <th class="text-center">Weight</th>
                                                                            <th class="text-center">Currency</th>
                                                                            <th class="text-center">Amount</th>
                                                                            <th class="text-center">Vat (%)</th>
                                                                            <th class="text-center"><i class="fa fa-trash"></i></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr v-for="(size,j) in container.sizes" :key="i+'_'+j">
                                                                            <td><input type="text" class="form-control text-center" :id="`size_${i}_${j}`" v-model="size.size" /></td>
                                                                            <td><input type="text" class="form-control text-center" :id="`start_day_${i}_${j}`" v-model="size.start_day" /></td>
                                                                            <td><input type="text" class="form-control text-center" :id="`end_day_${i}_${j}`" v-model="size.end_day" /></td>
                                                                            <td>
                                                                                <v-select v-model="size.uom" :id="`uom_${i}_${j}`" :options="attributes.uoms" style="width:150px;" label="measurement_name" :reduce="item => item.id" placeholder="Select Please">
                                                                                <template slot="no-options">
                                                                                Select Please
                                                                                </template>
                                                                                </v-select>
                                                                            </td>
                                                                            <td><input type="number" :id="`weight_${i}_${j}`" min="1" class="form-control text-center" v-model="size.weight" /></td>

                                                                            <td>
                                                                                <v-select v-model="size.currency" :options="attributes.currencies" style="width:150px;" :id="`currency_${i}_${j}`" label="currency_name" :reduce="item => item.currency_name" placeholder="Select Please">
                                                                                <template slot="no-options">
                                                                                Select Please
                                                                                </template>
                                                                                </v-select>
                                                                            </td>
                                                                            <td><input type="number" min="1" class="form-control text-right" :id="`amount_${i}_${j}`" v-model="size.amount" /></td>
                                                                            <td><input type="number" min="0" class="form-control text-right" :id="`vat_${i}_${j}`" v-model="size.vat" /></td>
                                                                            <td class="text-center">
                                                                                <button v-if="j !== 0" type="button" :id="`remove_${i}_${j}`" @click="container.sizes.splice(j,1)" class="btn btn-sm btn-danger"><i class="fa fa-minus-square"></i></button>
                                                                            </td>
                                                                        </tr>
                                                                        <tr><td colspan="8"></td><td class="text-center"><button type="button" class="btn btn-sm btn-success" @click="addMore(container,2)"><i class="fa fa-plus-square"></i></button></td></tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>


                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-if="parseInt(fields.payment_type) === 3">
                                            <div class="card mb-3" v-for="(data,i) in fields.json_data" :key="i" :style="i == 0 ? 'z-index: 99;' : 'z-index:9;'">
                                                <div class="card-body bordered">
                                                    <h5 class="floating-title">{{data.type}}</h5>
                                                    <table class="table table-bordered table-sm" style="width:100%;">
                                                        <thead>
                                                            <tr>
                                                                <th class="text-center">Start Day</th>
                                                                <th class="text-center">End Day</th>
                                                                <th class="text-center">UOM</th>
                                                                <th class="text-center">Weight</th>
                                                                <th class="text-center">Currency</th>
                                                                <th class="text-center">Amount</th>
                                                                <th class="text-center">Vat (%)</th>
                                                                <th class="text-center"><i class="fa fa-trash"></i></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="(day,j) in data.days" :key="i+'_'+j">
                                                                <td><input type="text" class="form-control text-center" :id="`start_day_${i}_${j}`" v-model="day.start_day" /></td>
                                                                <td><input type="text" class="form-control text-center" :id="`end_day_${i}_${j}`" v-model="day.end_day" /></td>
                                                                <td>
                                                                    <v-select v-model="day.uom" :id="`uom_${i}_${j}`" :options="attributes.uoms" style="width:150px;" label="measurement_name" :reduce="item => item.id" placeholder="Select Please">
                                                                    <template slot="no-options">
                                                                    Select Please
                                                                    </template>
                                                                    </v-select>
                                                                </td>
                                                                <td><input type="number" :id="`weight_${i}_${j}`" min="1" class="form-control text-center" v-model="day.weight" /></td>

                                                                <td>
                                                                    <v-select v-model="day.currency" :options="attributes.currencies" style="width:150px;" :id="`currency_${i}_${j}`" label="currency_name" :reduce="item => item.currency_name" placeholder="Select Please">
                                                                    <template slot="no-options">
                                                                    Select Please
                                                                    </template>
                                                                    </v-select>
                                                                </td>
                                                                <td><input type="number" min="1" class="form-control text-right" :id="`amount_${i}_${j}`" v-model="day.amount" /></td>
                                                                <td><input type="number" min="0" class="form-control text-right" :id="`vat_${i}_${j}`" v-model="day.vat" /></td>
                                                                <td class="text-center"><button  v-if="j !== 0" type="button" :id="`remove_${i}_${j}`" @click="data.days.splice(j,1)" class="btn btn-sm btn-danger"><i class="fa fa-minus-square"></i></button></td>
                                                            </tr>
                                                            <tr><td colspan="7"></td><td class="text-center"><button type="button" class="btn btn-sm btn-success" @click="addMore(data,3)"><i class="fa fa-plus-square"></i></button></td></tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 text-right">
                                            <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="dialog = false"><i class="las la-times"></i> Close</button>
                                            <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" :disabled="btnDisable" @click="save()"><i v-if="btnLoader" class="fa fa-spinner fa-spin"></i><i v-else class="las la-check"></i> {{ modalType === 'Add' ? 'Save' : 'Update' }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>


    </div>
</template>

<script>
export default {
    name:'ImportProvisionCharge',
    data() {
        return {
            btnLoader:false,
            btnDisable:false,
            dialog: false,
            viewModal: false,
            modalType:'Add',
            modalTitle:'',
            fields:{},
            files: [],
            consignments: [],
            viewData:[],
            editIndex:'',
            cf_type:['Internal','External'],
            container_type:['FCL','LCL'],
            ps_type:['Port','Shipping Line'],

            top: "0px",
            left: "0px",
            defaultOrder: "",
            checkPerPage: "",
            oldRowIndex: "",
            showPerPage: [10, 20, 30, 50, 100, "All"],
            dataUrl: window.location.origin + "/commercial/import/provision_charge_import_list",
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
                        title: "C&F Type",
                        type: "text",
                        key: "type",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Charge Type",
                        type: "text",
                        key: "ibct_id",
                        isVisible: true,
                        orderable: true,
                        textAlign:'center'
                    },
                    {
                        title: "Shipping Mode",
                        type: "text",
                        key: "sm_id",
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
                    per_page: 20,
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
                filter: {},
            },
        };
    },
    props: ['attributes'],
    mounted() {
        this.getListData();

    },
    watch: {
        "options.request.per_page": function () {
            this.getListData();
        },
        "options.request.search": function () {
            this.getListData();
        },
        "options.filter.lc_code": function () {
            this.getListData();
        },
        "options.filter.file_id": function () {
            this.getListData();
        },
        "options.filter.buyer_id": function () {
            this.getListData();
        },
    },

    methods: {
        //Start::DataTable
        async getListData(url) {
            this.options.loader = true;
            this.options.responseData = [];
            this.options.meta = {};
            this.options.links = {};
            await axios
                .get(url ?? this.dataUrl, { params: Object.assign(this.options.request, this.options.filter) })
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
        setJsonData()
        {
            this.fields.json_data = [];
            if(parseInt(this.fields.payment_type) === 1)
            {
                this.fields.json_data = [
                    {
                        type:'FOC',
                        start_day:'',
                        end_day:'',
                        currency:'',
                        amount:'',
                    },
                    {
                        type:'LC/TT',
                        start_day:'',
                        end_day:'',
                        currency:'',
                        amount:'',
                    }
                ];
            }else if(parseInt(this.fields.payment_type) === 2)
            {
                this.fields.json_data = [
                    {
                        type:'FOC',
                        containers:[
                            {
                                container_type:'',
                                ps_type:'',
                                sizes:[
                                    {
                                        size:'',
                                        start_day:'',
                                        end_day:'',
                                        uom:'',
                                        weight:'',
                                        currency:'',
                                        amount:'',
                                        vat:''
                                    }
                                ]
                            },
                        ]

                    },
                    {
                        type:'LC/TT',
                        containers:[
                            {
                                container_type:'',
                                ps_type:'',
                                sizes:[
                                    {
                                        size:'',
                                        start_day:'',
                                        end_day:'',
                                        uom:'',
                                        weight:'',
                                        currency:'',
                                        amount:'',
                                        vat:''
                                    }
                                ]
                            },
                        ]
                    }
                ];
            }else{
                this.fields.json_data = [
                    {
                        type:'FOC',
                        days:[
                            {
                                start_day:'',
                                end_day:'',
                                uom:'',
                                weight:'',
                                currency:'',
                                amount:'',
                                vat:''
                            }
                        ]
                    },
                    {
                        type:'LC/TT',
                        days:[
                            {
                                start_day:'',
                                end_day:'',
                                uom:'',
                                weight:'',
                                currency:'',
                                amount:'',
                                vat:''
                            }
                        ]
                    }
                ];
            }
        },
        addMore(data,flag)
        {
            const inputs = {
                    start_day:'',
                    end_day:'',
                    uom:'',
                    weight:'',
                    currency:'',
                    amount:'',
                    vat:''
                };
            if(flag == 2)
            {
                data.sizes.push(inputs);
            }else{
                data.days.push(inputs);
            }

        },
        addMoreContainer(data)
        {
            data.containers.push({
                                container_type:'',
                                ps_type:'',
                                sizes:[
                                    {
                                        size:'',
                                        start_day:'',
                                        end_day:'',
                                        uom:'',
                                        weight:'',
                                        currency:'',
                                        amount:'',
                                        vat:''
                                    }
                                ]
                            });
        },
        resetForm()
        {
            this.fields = {
                id: "",
                type:"",
                ibct_id:"",
                sm_id: "",
                payment_type: "",
                json_data:[]
            };
        },
        addItem(){
            this.btnDisable  = false;
            this.btnLoader  = false;
            this.viewData = {};
            this.resetForm();
            this.dialog = true;
            this.modalType = 'Add';
            this.modalTitle = `Import Provision Charge`;
            this.editIndex = '';
        },
        editItem(data){
            this.btnDisable  = false;
            this.btnLoader  = false;
            this.viewData = {};
            this.fields = {
                id: data.id,
                type:data.type,
                ibct_id:data.ibct_id,
                sm_id: data.sm_id,
                payment_type: data.payment_type,
                json_data:data.json_data
            };
            this.dialog = true;
            this.modalType = 'Edit';
            this.modalTitle = `Edit Import Provision Charge`;
        },
        viewItem(data){
            this.viewData = {...data};
            this.dialog = true;
            this.modalType = 'View';
            this.modalTitle = `Import Provision Charge Details`;
        },

        save(){
            if(this.btnDisable)
            {
                return;
            }
            if(!this.fields.type){
                 $.notify('C&F type is required','error');
            }else if(!this.fields.ibct_id){
                 $.notify('Charge type is required','error');
            }else if(!this.fields.sm_id){
                 $.notify('Shipping mode is required','error');
            }else if(!this.fields.payment_type){
                $.notify('Payment type is required','error');
            }else if(!this.fields.json_data.length){
                $.notify('Payment information is required','error');
            }else{
                this.btnDisable = true;
                this.btnLoader = true;
                axios.post('provision_charge_import',this.fields)
                .then(res => {
                    this.btnDisable  = false;
                    this.btnLoader  = false;
                    $.notify(res.data.message,res.data.status);
                    if(res.data.status === 'success')
                    {
                        this.dialog=false;
                        this.getListData();
                    }
                })
                .catch(err=>{
                    console.log(err);
                });
            }
        },

        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/cf-import-bill.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },
    }
}
</script>

<style scoped>
.report-header{display: none;}
.wd100{width: 100px !important;}
.form-control{
    height: 35px !important;
}
.form-group label{
    color:black !important;
}

.vs__search{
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
.modal-footer {
  position: fixed;
  bottom: 0;
  right: 0;
  width:100%;
  background-color: inherit;
  z-index: 1055;
  background: #fff;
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
  z-index: 99999;
}
#amendment_section td{
    vertical-align: middle !important;
}
#amendment_section th,#charge_section td{
    vertical-align: baseline !important;
}
.cancel_section{border: 1px solid #eee;}
.cursor-pointer{
    cursor: pointer;
}
.font12{
    font-size: 12px !important;
}
.v-data-table > .v-data-table__wrapper > table > tbody > tr > td,
.v-data-table > .v-data-table__wrapper > table > tfoot > tr > td,
.v-data-table > .v-data-table__wrapper > table > thead > tr > td{
    font-size: 12px !important;
}
.delete_title{
    width: 400px;
    margin: 0 auto;
    font-weight: bold;
}
.action-btn::after
{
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
.form-group{
    margin-bottom: 0px !important;
}
.bt-1 {
  border-top: 1px solid #000;
  width:137px !important;
}

.fixed-a4-height table.table-bordered > tbody > tr > td{
    border:1px solid #000;
}

.bb-2 {
  border-bottom: 2px solid #000;
}

.bb-2 p{
  margin-left: 10px !important;
  font-family: "Z003";
  font-size: 20px !important;
}

.br-2 {
  border-right: 3px solid #000;
  margin-top: 5px;
}

.fixed-a4-height{
  height:800px !important;
  min-height:800px !important;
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
.sticky-head{
    position:sticky;
    top:0;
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
.radio-section{
    display: flex;
    border: 1px solid #bababa;
    padding: 5px;
    border-radius: 5px;
    align-items: center;
}
</style>

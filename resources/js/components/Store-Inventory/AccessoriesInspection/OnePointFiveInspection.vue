<template>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-info">
                <div class="panel-body pb-0">
                    <div class="row">

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                <v-select
                                    v-model="query.challan_no"
                                    id="challan_no"
                                    :filterable="false"
                                    @search="onSearchInvoice"
                                    :options="challans"
                                    label="label"
                                    :reduce="(challan) => challan.value"
                                    placeholder="Choose Challan No. ..."
                                ></v-select>
                                <label for="challan_no">Challan No.</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-3 px-1">
                            <div class="form-group m-0 has-float-label select-search-group">
                                 <input class="form-control float-right" type="text"
                                v-model="query.acc_code" />
                                <label for="buyer">Accessories Code</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label">
                                <input
                                    type="date"
                                    v-model="query.from_date"
                                    @change="setFromDate"
                                    class="report_date datepicker form-control"
                                    id="from_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-2 px-1">
                            <div class="form-group m-0 has-float-label">
                                <input
                                    type="date"
                                    v-model="query.to_date"
                                    @change="setToDate"
                                    class="report_date datepicker form-control"
                                    id="to_date"
                                    placeholder="Y-m-d"
                                    autocomplete="off"
                                />
                                <label for="to_date">To Date</label>
                            </div>
                        </div>

                        <div class="col-sm-4 col-md-3">
                            <div class="form-group m-0 text-center pull-right">
                                <button
                                    type="button"
                                    class="btn btn-success btn-sm mr-3" title="Search"
                                    @click="getData()"
                                >
                                    <i class="fa fa-search"></i>
                                </button>
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm" title="Reset"
                                    @click="reload()"
                                >
                                    <i class="fa fa-refresh"></i>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <br>
        <div class="col-sm-12">
            <div class="panel panel-info px-1">
                <div class="row">
                    <div class="col-md-2 pb-0 pl-4" v-if="!loader">
                        <div class="form-group m-0 has-float-label select-search-group">
                            <v-select
                                v-model="limit"
                                :options="per_page_data" @input="getData()"
                            ></v-select>
                            <label for="po_id">Show</label>
                        </div>
                    </div>
                    <div class="col-md-1 pb-0 pl-4">
                        <div class="btn-group column-hide-show" role="group" style="position:absolute; right:10px; top:10px;">
                            <button id="per-page-dropdown" type="button" class="btn btn-outline-primary btn-sm rounded-pill dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="lar la-eye-slash"></i>
                            </button>
                            <div class="dropdown-menu hide-show-column" aria-labelledby="btnGroupDrop1" style="padding: 25px" @click.stop>
                                <div class="dropdown-item">
                                    <h6 class="bold">
                                        You can show or hide your specific column
                                    </h6>
                                </div>
                                <hr>
                                <div class="dropdown-item scroll" style="height: 300px;">
                                    <div class="row pt-2" style="height: 300px; overflow-y: scroll;">
                                        <div class="col-12 d-flex justify-content-between" v-for="(column, column_index) in columns" :key="column_index" style="padding-bottom: 0px; padding-top: 3px">
                                            <h6 :style="column.isDisabled ? 'text-decoration: line-through;' : ''">{{ column.title }}</h6>
                                            <div
                                                class="custom-control custom-switch custom-switch-color custom-control-inline m-0">
                                                <input type="checkbox" class="custom-control-input bg-primary float-right" @change="column.isVisible = !column.isVisible;" :id="column_index" :checked="column.isVisible" :disabled="column.isDisabled">
                                                <label class="custom-control-label" style="min-width: 0px;" :for="column_index"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="dropdown-item">
                                    <button class="btn btn-sm btn-default float-right" type="button" @click="resetColumnHide">
                                        Clear
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 pb-0" v-if="!loader">
                        <!-- <button
                            type="button"
                            class="btn btn-md btn-primary hidden-print mr-3"
                            @click="printReport"
                            data-toggle="tooltip"
                            data-placement="top"
                            title=""
                            data-original-title="Print Report"
                            style="font-size: 14px;"
                        >
                            <i class="las la-print"></i>
                        </button>

                        <a
                            :href="urldata"
                            target="_blank"
                            class="btn btn-md btn-info hidden-print mr-3"
                            id="excel"
                            data-toggle="tooltip"
                            data-placement="top"
                            title=""
                            data-original-title="Excel Download"
                            ><i class="fa fa-file-excel-o"></i
                        ></a> -->
                        
                    </div>
                    <div class="col-md-4 pb-0 pr-4" v-if="!loader">
                        <div class="icon-input col-md-4 p-0 float-right">
                            <input autofocus ref="barcode" class="form-control float-right" style="width: 250px" type="text"
                                v-model="barcode" @input="getInspectionDataBySearch" @keyup="getInspectionDataBySearch" placeholder="Search By Barcode..." />
                            <i class="fa fa-barcode"></i>
                        </div>
                    </div>
                </div>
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
                <div v-else class="row mx-1" style="overflow-x:scroll;">
                    <div class="col-md-12 px-0">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'serial') != -1 && columns[columns.findIndex(item => item.key == 'serial')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'serial')].title }}
                                    </th>
                                    <th class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'challan_no') != -1 && columns[columns.findIndex(item => item.key == 'challan_no')].isVisible">
                                        {{ columns[columns.findIndex(item => item.key == 'challan_no')].title }}
                                    </th>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'unit') != -1 && columns[columns.findIndex(item => item.key == 'unit')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'unit')].value" @keyup.enter="searchByFilter(1)" placeholder="Unit" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'unit')].value != null && columns[columns.findIndex(item => item.key == 'unit')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'unit')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'acc_code') != -1 && columns[columns.findIndex(item => item.key == 'acc_code')].isVisible">
                                        Acc Code
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'buyer') != -1 && columns[columns.findIndex(item => item.key == 'buyer')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'buyer')].value" @keyup.enter="searchByFilter(1)" placeholder="Buyer" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'buyer')].value != null && columns[columns.findIndex(item => item.key == 'buyer')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'buyer')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'supplier') != -1 && columns[columns.findIndex(item => item.key == 'supplier')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'supplier')].value" @keyup.enter="searchByFilter(1)" placeholder="Supplier" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'supplier')].value != null && columns[columns.findIndex(item => item.key == 'supplier')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'supplier')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'item') != -1 && columns[columns.findIndex(item => item.key == 'item')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'item')].value" @keyup.enter="searchByFilter(1)" placeholder="Item" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'item')].value != null && columns[columns.findIndex(item => item.key == 'item')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'item')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'style') != -1 && columns[columns.findIndex(item => item.key == 'style')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'style')].value" @keyup.enter="searchByFilter(1)" placeholder="Style" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'style')].value != null && columns[columns.findIndex(item => item.key == 'style')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'style')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'color') != -1 && columns[columns.findIndex(item => item.key == 'color')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'color')].value" @keyup.enter="searchByFilter(1)" placeholder="Color" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'color')].value != null && columns[columns.findIndex(item => item.key == 'color')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'color')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'order') != -1 && columns[columns.findIndex(item => item.key == 'order')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'order')].value" @keyup.enter="searchByFilter(1)" placeholder="Order" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'order')].value != null && columns[columns.findIndex(item => item.key == 'order')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'order')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'po') != -1 && columns[columns.findIndex(item => item.key == 'po')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'po')].value" @keyup.enter="searchByFilter(1)" placeholder="PO" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'po')].value != null && columns[columns.findIndex(item => item.key == 'po')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'po')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'art_name') != -1 && columns[columns.findIndex(item => item.key == 'art_name')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'art_name')].value" @keyup.enter="searchByFilter(1)" placeholder="Article" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'art_name')].value != null && columns[columns.findIndex(item => item.key == 'art_name')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'art_name')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'tap_color') != -1 && columns[columns.findIndex(item => item.key == 'tap_color')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'tap_color')].value" @keyup.enter="searchByFilter(1)" placeholder="Tap Color" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'tap_color')].value != null && columns[columns.findIndex(item => item.key == 'tap_color')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'tap_color')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'shade') != -1 && columns[columns.findIndex(item => item.key == 'shade')].isVisible">
                                        <input type="text" v-model="columns[columns.findIndex(item => item.key == 'shade')].value" @keyup.enter="searchByFilter(1)" placeholder="Shade" style="background-color: rgb(255, 255, 255);" class="form-control">
                                        <i v-if="columns[columns.findIndex(item => item.key == 'shade')].value != null && columns[columns.findIndex(item => item.key == 'shade')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'shade')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'received_qty') != -1 && columns[columns.findIndex(item => item.key == 'received_qty')].isVisible">Received Qty</td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'checked_qty') != -1 && columns[columns.findIndex(item => item.key == 'checked_qty')].isVisible">Checked Qty</td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'status') != -1 && columns[columns.findIndex(item => item.key == 'status')].isVisible" style="width: 130px;">
                                        <v-select
                                            class="style-chooser"
                                            v-model="columns[columns.findIndex(item => item.key == 'status')].value"
                                            id="status"
                                            :filterable="false"
                                            :options="[{ 'label': 'Done', 'value': 1 }, { 'label': 'Not Done', 'value':  2 }]"
                                            label="label"
                                            :reduce="(status) => status.value"
                                            @input="searchByFilter(1)"
                                            placeholder="Choose a status"
                                            style="min-width: 130px;"
                                        ></v-select>
                                        <i v-if="columns[columns.findIndex(item => item.key == 'status')].value != null && columns[columns.findIndex(item => item.key == 'status')].value.length > 0" @click="columns[columns.findIndex(item => item.key == 'status')].value = null; searchByFilter(1);" class="las la-times" style="position: absolute; top: 15px; right: 15px; font-size: 20px; color: red; background: white; cursor: pointer;"></i>
                                        <!-- <input type="text" v-model="columns[columns.findIndex(item => item.key == 'status')].value" @keyup.enter="searchByFilter" placeholder="Status" style="background-color: rgb(255, 255, 255);" class="form-control"> -->
                                    </td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'total_point') != -1 && columns[columns.findIndex(item => item.key == 'total_point')].isVisible">Total Point</td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'result') != -1 && columns[columns.findIndex(item => item.key == 'result')].isVisible">Result</td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'inspection_date') != -1 && columns[columns.findIndex(item => item.key == 'inspection_date')].isVisible">Inspection Date</td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'inspected_by') != -1 && columns[columns.findIndex(item => item.key == 'inspected_by')].isVisible">Inspected By</td>
                                    <td class="sticky_head text-center" v-if="columns.findIndex(item => item.key == 'barcode') != -1 && columns[columns.findIndex(item => item.key == 'barcode')].isVisible">Barcode</td>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="!tableData.length">
                                    <tr><td colspan="14" class="text-center">No Records</td></tr>
                                </template>
                                <template v-if="tableData.length">
                                    <tr v-for="(item,i) in tableData" :key="i" :class="item.barcode_status == '1' ? 'bg-printed' : ''">
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'serial') != -1 && columns[columns.findIndex(item => item.key == 'serial')].isVisible">{{ i+1 }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'challan_no') != -1 && columns[columns.findIndex(item => item.key == 'challan_no')].isVisible">{{ item.challan_no }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'unit') != -1 && columns[columns.findIndex(item => item.key == 'unit')].isVisible">{{ item.unit_name }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'acc_code') != -1 && columns[columns.findIndex(item => item.key == 'acc_code')].isVisible">
                                            <!-- <a class="text-primary" @click="showInspectionDetails(item)"> -->
                                                {{ item.acc_code }}
                                            <!-- </a> -->
                                            <a style="padding: 0.15rem 0.2rem;" class="btn btn-primary" @click="showInspectionDetails(item)"><i class="las la-eye"></i></a>
                                            <a style="padding: 0.15rem 0.2rem;" class="btn btn-info" @click="getInspectionData(item.acc_code)"><i class="las la-edit"></i></a>
                                        </td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'buyer') != -1 && columns[columns.findIndex(item => item.key == 'buyer')].isVisible">{{ item.buyer }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'supplier') != -1 && columns[columns.findIndex(item => item.key == 'supplier')].isVisible">{{ item.supplier }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'item') != -1 && columns[columns.findIndex(item => item.key == 'item')].isVisible">{{ item.item_name }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'style') != -1 && columns[columns.findIndex(item => item.key == 'style')].isVisible">{{ item.stl_no }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'color') != -1 && columns[columns.findIndex(item => item.key == 'color')].isVisible">{{ item.clr_name ?? item.clr_code ?? item.clr_addt_name }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'order') != -1 && columns[columns.findIndex(item => item.key == 'order')].isVisible">{{ item.order_code }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'po') != -1 && columns[columns.findIndex(item => item.key == 'po')].isVisible">{{ item.po_no }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'art_name') != -1 && columns[columns.findIndex(item => item.key == 'art_name')].isVisible">{{ item.art_name }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'tap_color') != -1 && columns[columns.findIndex(item => item.key == 'tap_color')].isVisible">{{ item.tape_color }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'shade') != -1 && columns[columns.findIndex(item => item.key == 'shade')].isVisible">{{ item.shade_name }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'received_qty') != -1 && columns[columns.findIndex(item => item.key == 'received_qty')].isVisible">{{ item.receive_qty }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'checked_qty') != -1 && columns[columns.findIndex(item => item.key == 'checked_qty')].isVisible">{{ item.checked_qty }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'status') != -1 && columns[columns.findIndex(item => item.key == 'status')].isVisible" :class="parseInt(item.status) === 1 ? 'bg-success text-white' : ''">{{ parseInt(item.status) === 1 ? 'Done' : 'Not Done' }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'total_point') != -1 && columns[columns.findIndex(item => item.key == 'total_point')].isVisible">{{ item.total_point }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'result') != -1 && columns[columns.findIndex(item => item.key == 'result')].isVisible" :class="item.result_bg">{{ item.result }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'inspection_date') != -1 && columns[columns.findIndex(item => item.key == 'inspection_date')].isVisible">{{ item.inspection_date }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'inspected_by') != -1 && columns[columns.findIndex(item => item.key == 'inspected_by')].isVisible">{{ item.name }}</td>
                                        <td class="text-center" v-if="columns.findIndex(item => item.key == 'barcode') != -1 && columns[columns.findIndex(item => item.key == 'barcode')].isVisible" @click="printSlip(item,item.acc_code)">
                                            <barcode :value="item.acc_code" tag="svg" :options="{height: 25,width: 0.8,displayValue: false,}"></barcode>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <pagination v-if="pagination.last_page > 1" :pagination="pagination" :offset="5"
                        @paginate="getData()"
                        />
                    </div>
                </div>
            </div>
        </div>


        <!-- Start :: Inspection Modal -->
        <div id="right_modal_item" v-if="inspectionEditModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);z-index:999;">
            <div class="modal-dialog modal-lg right-modal-width-100" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="inspectionEditModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right">Accessories AQL 1.5 Normal Inspection Form</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <form id="sampleModal">
                            <div class="modal-body" style="padding: 10px 0 0 0;">
                                <div class="container-fluid pt-3">
                                    <div class="row" v-if="formLoading">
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
                                    <div class="row" v-else>
                                        <div class="col-md-12">
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td style="height:40px;verticle-align:top;border-top: 1px solid white;border-left: 1px solid white;border-right: 1px solid white;text-align:center;" colspan="4">
                                                        <b style="font-size:16px;">{{ fields.hr_unit_short_name }}</b>

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Date</b></td>
                                                        <td>
                                                            <template v-if="fields.inspection_date_editing == false">
                                                                {{ fields.inspection_date }}
                                                                <button type="button" class="btn btn-sm btn-info" v-if="fields.id && canAny(['Change AQL 1.5 Inspection Date'])" @click="fields.inspection_date_editing = true">
                                                                    <i class="lar la-edit"></i>
                                                                </button>
                                                            </template>
                                                            <template v-else>
                                                                <span style="display: inline-flex;">
                                                                    <input type="date" class="form-control" v-model="fields.inspection_date">
                                                                    <button type="button" class="btn btn-sm btn-success" v-if="fields.id && canAny(['Change AQL 1.5 Inspection Date'])" @click="updateInspectionDate(fields)">
                                                                        <i class="lar la-save"></i>
                                                                    </button>
                                                                </span>
                                                                
                                                            </template>
                                                        </td>
                                                        <td><b>Item</b></td>
                                                        <td>{{ fields.item_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>File No.</b></td>
                                                        <td>{{ fields.file_no??'-' }}</td>
                                                        <td><b>Supplier</b></td>
                                                        <td>{{ fields.supplier }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Buyer</b></td>
                                                        <td>{{ fields.buyer }}</td>
                                                        <td><b>Order No.</b></td>
                                                        <td>{{ fields.order_code }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Challan No.</b></td>
                                                        <td>{{ fields.challan_no }}</td>
                                                        <td><b>Invoice No.</b></td>
                                                        <td>{{ fields.inv_no??'-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Invoice Qty</b></td>
                                                        <td>{{ fields.import_child_pi_qty }}</td>
                                                        <td><b>Received Qty</b></td>
                                                        <td>{{ fields.receive_qty }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Style No.</b></td>
                                                        <td>{{ fields.stl_no }}</td>
                                                        <td><b>Checked Qty</b></td>
                                                        <td>{{ fields.checked_qty }}</td>

                                                    </tr>
                                                    <tr>
                                                        <td><b>PO</b></td>
                                                        <td>{{ fields.po_no }}</td>
                                                        <td><b>Color</b></td>
                                                        <td>{{ fields.clr_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Description</b></td>
                                                        <td colspan="3">{{ fields.stl_description }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Inspection Result</b></td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;">
                                                                <div><b>Pass</b></div> <div style="width:40px;height:25px;border:1px solid #dee2e6;margin-left:10px;"
                                                             :class="parseInt(fields.inspection_result) !== 2 ? fields.inspection_result_bg : ''"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;">
                                                                <div><b>Fail</b></div>
                                                                <div style="width:40px;height:25px;border:1px solid #dee2e6;margin-left:10px;"
                                                             :class="parseInt(fields.inspection_result) !== 1 ? fields.inspection_result_bg : ''"></div>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>

                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td class="sticky_head text-left bg-primary text-white font-weight-bold" width="6%"></td>
                                                        <td class="sticky_head text-left bg-primary text-white font-weight-bold" width="20%">Check Points</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="20%" style="padding:3px 0 !important;">Description</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="18%" style="padding:3px 0 !important;">Critical</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="18%" style="padding:3px 0 !important;">Major</td>
                                                        <td class="sticky_head text-center bg-primary text-white font-weight-bold" width="18%" style="padding:3px 0 !important;">Minor</td>
                                                    </tr>

                                                    <tr v-for="(check_point,i) in fields.check_points" :key="i">
                                                        <td class="text-left" style="padding: 20px 10px;">
                                                            <input type="checkbox" :id="`checked_${i}`" class="form-control" v-model="check_point.checked" @change="setPointDefaultValue(check_point)" style="height:15px;">
                                                        </td>
                                                        <td class="text-left" style="padding: 20px 10px;">
                                                            {{ check_point.name }}
                                                        </td>
                                                        <td class="text-left" style="padding: 20px 10px;">
                                                            <input type="text" :id="`description_${i}`" class="form-control" v-model="check_point.description">
                                                        </td>
                                                        <td class="text-center" :class="parseInt(check_point.critical) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-danger btn-sm" @click="check_point.critical--;calculate_critical_point()" :disabled="!check_point.checked ? true : ((parseInt(check_point.critical) === 0 || !check_point.critical) ? true : false)"><i class="fa fa-chevron-down"></i></button>
                                                                <span>{{ check_point.critical }}</span>
                                                                <button type="button" class="btn btn-success btn-sm" @click="check_point.critical++;calculate_critical_point()" :disabled="!check_point.checked ? true : false"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" :class="parseInt(check_point.major) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-danger btn-sm" @click="check_point.major--;calculate_major_point()" :disabled="!check_point.checked ? true : ((parseInt(check_point.major) === 0 || !check_point.major) ? true : false)"><i class="fa fa-chevron-down"></i></button>
                                                                <!-- <input type="text" :id="`2p_${i}`" class="form-control text-center bg-white" v-model="check_point.major_point" min="0" style="border:0;" readonly> -->
                                                                <span>{{ check_point.major }}</span>
                                                                <button type="button" class="btn btn-success btn-sm" @click="check_point.major++;calculate_major_point()" :disabled="!check_point.checked ? true : false"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                        <td class="text-center" :class="parseInt(check_point.minor) > 0 ? 'table-warning' : ''" style="padding: 20px 10px;">
                                                            <div class="w-100 btn-gp">
                                                                <button type="button" class="btn btn-danger btn-sm" @click="check_point.minor--;calculate_minor_point()" :disabled="!check_point.checked ? true : ((parseInt(check_point.minor) === 0 || !check_point.minor) ? true : false)"><i class="fa fa-chevron-down"></i></button>
                                                                <!-- <input type="text" :id="`3p_${i}`" class="form-control text-center bg-white" v-model="check_point.minor_point" min="0" style="border:0;" readonly> -->
                                                                <span>{{ check_point.minor }}</span>
                                                                <button type="button" class="btn btn-success btn-sm" @click="check_point.minor++;calculate_minor_point()" :disabled="!check_point.checked ? true : false"><i class="fa fa-chevron-up"></i></button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td><b>Total Defect(s)</b></td>
                                                        <td></td>
                                                        <td class="text-center">{{ fields.total_critical_pt }}</td>
                                                        <td class="text-center">{{ fields.total_major_pt }}</td>
                                                        <td class="text-center">{{ fields.total_minor_pt }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Metal Detection Scan</b></td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;">
                                                                <div><b>Pass</b></div> <div style="width:40px;height:25px;border:1px solid #dee2e6;margin-left:10px;"
                                                             :class="parseInt(fields.metal_detect_result) !== 2 ? fields.metal_detect_result_bg : ''"></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;">
                                                                <div><b>Fail</b></div>
                                                                <div style="width:40px;height:25px;border:1px solid #dee2e6;margin-left:10px;"
                                                             :class="parseInt(fields.metal_detect_result) !== 1 ? fields.metal_detect_result_bg : ''"></div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <table class="table table-bordered">
                                                <tbody>
                                                    <tr>
                                                        <td width="70%" class="text-center" colspan="4"><b>AQL 1.5 Normal Inspection <br> (Sample Sampling Plan)</b></td>
                                                        <td width="30%" rowspan="11"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center"><b>Lot Quantity</b></td>
                                                        <td class="text-center"><b>Sample Level - l</b></td>
                                                        <td class="text-center"><b>Accept</b></td>
                                                        <td class="text-center"><b>Reject</b></td>
                                                    </tr>
                                                    <tr v-for="(spl,s) in sample_plan_list" :key="s">
                                                        <td class="text-center" :class="parseInt(fields.checked_qty) == parseInt(spl.checked_qty) ? 'table-warning' : ''"><b>{{ spl.lot_qty }}</b></td>
                                                        <td class="text-center" :class="parseInt(fields.checked_qty) == parseInt(spl.checked_qty) ? 'table-warning' : ''"><b>{{ spl.checked_qty }}</b></td>
                                                        <td class="text-center" :class="parseInt(fields.checked_qty) == parseInt(spl.checked_qty) ? 'table-warning' : ''"><b>{{ spl.accept_point}}</b></td>
                                                        <td class="text-center" :class="parseInt(fields.checked_qty) == parseInt(spl.checked_qty) ? 'table-warning' : ''"><b>{{ spl.reject}}</b></td>
                                                    </tr>
                                                    <tr><td colspan="4" class="text-center"><b>Consider 2 Minor defects = 1 Major defect</b></td></tr>
                                                </tbody>
                                            </table>

                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td width="15%"><b>Note:</b></td>
                                                        <td width="70%">
                                                            <textarea v-model="fields.note" class="form-control" style="height:100px;"></textarea>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- End :: Fabric Roll List -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <!-- <button type="button" id="splTrackBin" class="btn btn-success btn-sm text-white pull-left" @click="confirmBin()" style="margin-right:30%">
                                <i class="fa fa-check-circle"></i> Confirm &amp; Bin</button> -->

                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="inspectionEditModal = false"><i class="fa fa-times-circle-o"></i> Close</button>
                                <button type="button" id="splTrackDone" class="btn btn-primary btn-sm text-white" @click="save()">
                                <i class="fa fa-check-circle"></i> Confirm &amp; Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Inspection Modal -->

         <!-- Start :: View Modal -->
        <div id="right_modal_item" v-if="viewModal" role="dialog" aria-labelledby="right_modal_item" class="modal right fade show" aria-modal="true" style="display: block;background:rgba(0,0,0,0.5);z-index:999;">
            <div class="modal-dialog modal-lg right-modal-width-100" role="document" >
                <div class="modal-content">
                    <div class="modal-header">
                        <a class="view prev_btn-job" @click="viewModal = false" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to BTB List">
                            <i class="las la-chevron-left"></i>
                        </a>
                        <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-right"> {{ viewData.acc_code }} AQL 1.5 Normal Inspection</h5>
                       <button
                                                    type="button"
                                                    class="btn btn-sm btn-primary hidden-print"
                                                    @click="printFunction()"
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
                                <div class="container-fluid pt-3">
                                    <div class="row">
                                        <div class="col-md-12" id="printarea">
                                            <table class="table table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td width="20%">
                                                            <img  :src="url+viewData.hr_unit_logo" alt="Checkmark" style="width:70px;float:left;">
                                                        </td>
                                                        <td  width="60%" style="text-align:center;">

                                                            <b style="font-size:16px;">{{ viewData.hr_unit_short_name }}</b><br>
                                                            <b style="font-size:12px;">Accessories Inspection Report</b>

                                                        </td>
                                                        <td width="20%"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Date</b></td>
                                                        <td>{{ viewData.inspection_date }}</td>
                                                        <td><b>Item</b></td>
                                                        <td>{{ viewData.item_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>File No.</b></td>
                                                        <td>{{ viewData.file_no }}</td>
                                                        <td><b>Supplier</b></td>
                                                        <td>{{ viewData.supplier }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Buyer</b></td>
                                                        <td>{{ viewData.buyer }}</td>
                                                        <td><b>Order No.</b></td>
                                                        <td>{{ viewData.order_code }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Challan No.</b></td>
                                                        <td>{{ viewData.challan_no }}</td>
                                                        <td><b>Invoice No.</b></td>
                                                        <td>{{ viewData.inv_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Invoice Qty</b></td>
                                                        <td>{{ viewData.import_child_pi_qty }}</td>
                                                        <td><b>Received Qty</b></td>
                                                        <td>{{ viewData.receive_qty }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Style No.</b></td>
                                                        <td>{{ viewData.stl_no }}</td>
                                                        <td><b>Checked Qty</b></td>
                                                        <td>{{ viewData.checked_qty }}</td>

                                                    </tr>
                                                    <tr>
                                                        <td><b>PO</b></td>
                                                        <td>{{ viewData.po_no }}</td>
                                                        <td><b>Color</b></td>
                                                        <td>{{ viewData.clr_name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><b>Description</b></td>
                                                        <td colspan="3">{{ viewData.stl_description }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Inspection Result</b></td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;align-items:center;">
                                                                <div><b>Pass</b></div> <div style="width:25px;height:25px;border:1px solid #000;margin-left:10px;">
                                                                <img v-if="parseInt(viewData.inspection_result) == 1" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:25px;">
                                                             </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;align-items:center;">
                                                                <div><b>Fail</b></div>
                                                                <div style="width:25px;height:25px;border:1px solid #000;margin-left:10px;align-items:center;">
                                                                <img v-if="parseInt(viewData.inspection_result) == 2" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:25px;">
                                                             </div>
                                                            </div>
                                                        </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                            <br>
                                            <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td class="text-left font-weight-bold" width="6%"></td>
                                                        <td class="text-left font-weight-bold" width="20%">Check Points</td>
                                                        <td class="text-center font-weight-bold" width="20%" style="padding:3px 0 !important;">Description</td>
                                                        <td class="text-center font-weight-bold" width="18%" style="padding:3px 0 !important;">Critical</td>
                                                        <td class="text-center font-weight-bold" width="18%" style="padding:3px 0 !important;">Major</td>
                                                        <td class="text-center font-weight-bold" width="18%" style="padding:3px 0 !important;">Minor</td>
                                                    </tr>

                                                    <tr v-for="(check_point,i) in viewData.check_points" :key="i">
                                                        <td class="text-left">
                                                             <div style="width:15px;height:15px;border:1px solid #000;margin:0 auto;display:flex;justify-content:center;align-items:center;">
                                                                <img v-if="check_point.checked" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:15px;">
                                                             </div>
                                                        </td>
                                                        <td class="text-left">
                                                            {{ check_point.name }}
                                                        </td>
                                                        <td class="text-left">
                                                            {{check_point.description}}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ check_point.critical }}
                                                        </td>
                                                        <td class="text-center">
                                                           {{ check_point.major }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ check_point.minor }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td><b>Total Defect(s)</b></td>
                                                        <td></td>
                                                        <td class="text-center">{{ viewData.total_critical_pt }}</td>
                                                        <td class="text-center">{{ viewData.total_major_pt }}</td>
                                                        <td class="text-center">{{ viewData.total_minor_pt }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td><b>Metal Detection Scan</b></td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;align-items:center;">
                                                                <div><b>Pass</b> </div>
                                                                <div style="width:25px;height:25px;border:1px solid #000;margin-left:10px;align-items:center;" >
                                                                    <img v-if="parseInt(viewData.metal_detect_result) == 1" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:25px;">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-right">
                                                            <div class="w-100" style="display: flex;justify-content: end;align-items:center;">
                                                                <div><b>Fail</b></div>
                                                                <div style="width:25px;height:25px;border:1px solid #000;margin-left:10px;align-items:center;">
                                                                    <img v-if="parseInt(viewData.metal_detect_result) == 2" :src="url+'/assets/images/icons/check.png'" alt="Checkmark" style="width:25px;">
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <table class="table table-bordered custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td width="70%" class="text-center" colspan="4"><b>AQL 1.5 Normal Inspection <br> (Sample Sampling Plan)</b></td>
                                                        <td width="30%" rowspan="11"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-center"><b>Lot Quantity</b></td>
                                                        <td class="text-center"><b>Sample Level - l</b></td>
                                                        <td class="text-center"><b>Accept</b></td>
                                                        <td class="text-center"><b>Reject</b></td>
                                                    </tr>
                                                    <tr v-for="(spl,s) in sample_plan_list" :key="s">
                                                        <td class="text-center" :class="parseInt(viewData.checked_qty) == parseInt(spl.checked_qty) ? 'table-warning' : ''"><b>{{ spl.lot_qty }}</b></td>
                                                        <td class="text-center" :class="parseInt(viewData.checked_qty) == parseInt(spl.checked_qty) ? 'table-warning' : ''"><b>{{ spl.checked_qty }}</b></td>
                                                        <td class="text-center" :class="parseInt(viewData.checked_qty) == parseInt(spl.checked_qty) ? 'table-warning' : ''"><b>{{ spl.accept_point}}</b></td>
                                                        <td class="text-center" :class="parseInt(viewData.checked_qty) == parseInt(spl.checked_qty) ? 'table-warning' : ''"><b>{{ spl.reject}}</b></td>
                                                    </tr>
                                                    <tr><td colspan="4" class="text-center"><b>Consider 2 Minor defects = 1 Major defect</b></td></tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <table class="table table-borderless custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td width="10%"><b>Note:</b></td>
                                                        <td width="80%">
                                                           {{ viewData.note }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <br>
                                            <table class="table table-borderless custom-table">
                                                <tbody>
                                                    <tr>
                                                        <td width="50%">
                                                            <div style="width:200px;text-align:center;">
                                                                <p style="margin:0;">{{ viewData.name }}</p>
                                                                <p style="border-top:1px solid #000;font-weight:bold;">Inspected By</p>
                                                            </div>
                                                        </td>
                                                        <td width="50%">
                                                           <div style="width:200px;text-align:center;float:right;">
                                                                <p style="margin:0;"></p>
                                                                <p style="border-top:1px solid #000;font-weight:bold;">Reviewed By (QCM)</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- End :: Fabric Roll List -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm text-white mr-2" @click="viewModal = false"><i class="fa fa-times-circle-o"></i> Close</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: View Modal -->
        <slip_print
            :data="slip_data"
            v-if="printDialog"
            class="slip_part"
            style="display: none"
        ></slip_print>

        <!-- Start :: Bin Modal -->
        <div id="splTrack-modal" v-if="binModal" tabindex="-1" role="dialog"
            aria-labelledby="sizeLabel" class="modal fade show modal-style" aria-modal="true">
            <div role="document" class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-primary">Add To Inventory</h4>
                        <i class="fa fa-window-close pull-right text-danger" style="font-size: 20px;" aria-hidden="true" @click="binModal=false"></i>
                    </div>
                    <div class="modal-body px-2" style="padding-top: 20px">
                        <div class="col-md-12">
                            <table class="table table-borderless m-0 modal-table" style="width: 100%; background: #eee;">
                                <tbody>
                                    <tr>
                                        <td><b>Unit:</b> {{ fields.hr_unit_short_name }}</td>
                                        <td><b>Buyer:</b> {{ fields.buyer }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Supplier:</b> {{ fields.supplier }}</td>
                                        <td><b>Challan No.:</b> {{ fields.challan_no }}</td>
                                    </tr>
                                    <tr>
                                        <td><b>Acc. Code:</b> {{fields.acc_code}}</td>
                                        <td><b>Order Code: </b>{{ fields.order_code }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><b>Style: </b>{{ fields.stl_no }}</td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.update_warehouse_id" :options="Object.values(ware_houses)" label="name" :reduce="warehouse=>warehouse.id" placeholder="Select Warehouse" @input="getBinList()"> </v-select>
                                        <label for="sub_category">Warehouse</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group has-float-label has-required">
                                        <v-select v-model="fields.update_bin_id" :options="Object.values(binList)" label="name" :reduce="bin=>bin.id" placeholder="Select Bin" @input="setWarehouse()"> </v-select>
                                        <label for="sub_category">Bin</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="border-top: 1px solid #d7dbda;padding: 10px;text-align: right;">
                        <button type="button"  class="btn btn-outline-danger btn-sm mr-2" @click="binModal = false">
                           <i class="fa fa-times-circle-o"></i> Close
                        </button>
                        <button type="button" id="splTrackDone" class="btn btn-outline-primary btn-sm" @click="addtoFinalInventory()">
                           <i class="fa fa-spinner fa-spin" v-if="btnLoader"></i><i class="fa fa-check-circle" v-else></i> Save
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- End :: Bin Modal -->
    </div>
</template>
<script>
import Pagination from '../../Pagination.vue';
import slip_print from "./SlipPrint.vue";
export default {
    name: "OnePointFiveInspectionList",
    components:{
      Pagination,
      slip_print,
    },
    data() {
        return {
            url: window.location.origin,
            loader:true,
            btnLoader:true,
            formLoading:true,
            tableData:[],
            urldata:"",
            query: {
                challan_no: "",
                acc_code: "",
                from_date: "",
                to_date: "",
            },
            pagination: {
                current_page: 1
            },
            limit:25,
            per_page_data:[5, 10, 15, 25, 50, 100, 1000, 10000, "All"],

            inspectionEditModal:false,
            viewModal:false,
            fields: {},
            errors: {},
            editIndex:'',
            barcode:'',
            challans:[],
            lots:[],
            rolls:[],
            viewData:{},
            sample_plan_list:[],
            printDialog: false,
            binModal: false,
            slip_data: {},
            allBinList:[],
            binList:[],
            ware_houses:[],
            columns: [
                { 'serial': 1, 'isVisible': true, 'isDisabled': true, 'key': 'serial', 'title': 'SL' },
                { 'serial': 2, 'isVisible': true, 'isDisabled': false, 'key': 'challan_no', 'title': 'Challan No.' },
                { 'serial': 3, 'isVisible': true, 'isDisabled': false, 'key': 'unit', 'title': 'Unit', 'value': null },
                { 'serial': 4, 'isVisible': true, 'isDisabled': false, 'key': 'acc_code', 'title': 'Acc Code' },
                { 'serial': 5, 'isVisible': true, 'isDisabled': false, 'key': 'buyer', 'title': 'Buyer', 'value': null },
                { 'serial': 6, 'isVisible': true, 'isDisabled': false, 'key': 'supplier', 'title': 'Supplier', 'value': null },
                { 'serial': 7, 'isVisible': true, 'isDisabled': false, 'key': 'item', 'title': 'Item', 'value': null },
                { 'serial': 8, 'isVisible': true, 'isDisabled': false, 'key': 'style', 'title': 'Style', 'value': null },
                { 'serial': 9, 'isVisible': true, 'isDisabled': false, 'key': 'color', 'title': 'Color', 'value': null },
                { 'serial': 10, 'isVisible': true, 'isDisabled': false, 'key': 'order', 'title': 'Order', 'value': null },
                { 'serial': 11, 'isVisible': true, 'isDisabled': false, 'key': 'po', 'title': 'PO', 'value': null },
                { 'serial': 12, 'isVisible': true, 'isDisabled': false, 'key': 'art_name', 'title': 'Article', 'value': null },
                { 'serial': 13, 'isVisible': true, 'isDisabled': false, 'key': 'tap_color', 'title': 'Tap Color', 'value': null },
                { 'serial': 14, 'isVisible': true, 'isDisabled': false, 'key': 'shade', 'title': 'Shade', 'value': null },
                { 'serial': 15, 'isVisible': true, 'isDisabled': false, 'key': 'received_qty', 'title': 'Received Qty' },
                { 'serial': 16, 'isVisible': true, 'isDisabled': false, 'key': 'checked_qty', 'title': 'Checked Qty' },
                { 'serial': 17, 'isVisible': true, 'isDisabled': false, 'key': 'status', 'title': 'Status', 'value': null },
                { 'serial': 18, 'isVisible': true, 'isDisabled': false, 'key': 'total_point', 'title': 'Total Point' },
                { 'serial': 19, 'isVisible': true, 'isDisabled': false, 'key': 'result', 'title': 'Result' },
                { 'serial': 20, 'isVisible': false, 'isDisabled': true, 'key': 'inspection_date', 'title': 'Inspection Date' },
                { 'serial': 21, 'isVisible': true, 'isDisabled': false, 'key': 'inspected_by', 'title': 'Inspected By' },
                { 'serial': 22, 'isVisible': true, 'isDisabled': false, 'key': 'barcode', 'title': 'Barcode' }
            ]
        };
    },
    created() {
        this.getData();
    },

    methods: {
        async updateInspectionDate(data) {
            await axios.patch(`/store_inventory/inspection/aql-one-point-five-inspection/${data.id}/update-inspection-date`, {
                'inspection_date': data.inspection_date,
            })
                .then(res => {
                    if (res.status == 200) {
                        $.notify(res.data.message, res.data.status)
                        data.inspection_date_editing = false;
                    }
                })
                .catch(err => {
                    if (err && err.response && err.response.data) {
                        $.notify(err.response.data.message, 'error');
                    }
                });
        },
        resetColumnHide() {
            this.columns.map(item => {
                return item.isVisible = true
            });
        },
        searchByFilter (page) {
            this.loader = true;
            this.pagination.current_page = page;
            const query = $.param(this.query);
            let filterNotNull = this.columns.filter(item => item.value != null);
            let filter = {};
            filterNotNull.map(item => {
                filter[item.key] = item.value;
            });
            filter = $.param(filter);
            const limit = this.limit ? this.limit : "All"
            axios
                .get("/store_inventory/inspection/aql-one-point-five-inspection-table-data?page=" + this.pagination.current_page + "&limit="+limit+"&"+ query+"&"+filter)
                .then(res => {
                    this.tableData = res.data.data;
                    if(res.data.meta)
                    {
                        this.pagination = res.data.meta;
                        this.urldata = "/store_inventory/inspection/aql-one-point-five-inspection-table-data?page=" + this.pagination.current_page + "&limit="+limit+"&"+ query+'&excel=download';
                    }else{
                        this.urldata = "/store_inventory/inspection/aql-one-point-five-inspection-table-data?limit="+limit+"&"+ query+'&excel=download';
                        this.pagination = {};
                    }

                    this.loader = false;

                })
                .catch(e => {
                    console.log(e);
                });
        },
        getData() {
            this.loader = true;
            const query = $.param(this.query);
            const limit = this.limit ? this.limit : "All"
            axios
                .get("/store_inventory/inspection/aql-one-point-five-inspection-table-data?page=" + this.pagination.current_page + "&limit="+limit+"&"+ query)
                .then(res => {
                    // console.log("res.data.data", res.data.data);
                    this.tableData = res.data.data;
                    if(res.data.meta)
                    {
                        this.pagination = res.data.meta;
                        this.urldata = "/store_inventory/inspection/aql-one-point-five-inspection-table-data?page=" + this.pagination.current_page + "&limit="+limit+"&"+ query+'&excel=download';
                    }else{
                        this.urldata = "/store_inventory/inspection/aql-one-point-five-inspection-table-data?limit="+limit+"&"+ query+'&excel=download';
                        this.pagination = {};
                    }

                    this.loader = false;

                })
                .catch(e => {
                    console.log(e);
                });
        },
        reload() {
            this.query = {
                challan_no: "",
                acc_code: "",
                from_date: "",
                to_date: "",
            };
            this.pagination = {
                current_page: 1
            },
            this.limit = 25;
            this.getData();
        },
        setFromDate() {
            if (this.query.from_date) {
                this.query.to_date = this.query.from_date;
            }
        },
        setToDate() {
            if (this.query.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.query.from_date && this.query.to_date) {
                if (
                    Date.parse(this.query.to_date) <
                    Date.parse(this.query.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        printReport(){
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/commercial/shipment-schedule.css",
                ],
            });
            print.render(document.getElementById("printArea"));
        },

        getInspectionDataBySearch() {
            this.getInspectionData(this.barcode);
        },

        getInspectionData(barcode)
        {
            this.formLoading = true;
            this.fields = {};
            if(barcode.length >= 9)
            {
                axios
                .get(`/store_inventory/inspection/aql-one-point-five-inspection/${barcode}`)
                .then(res => {
                    if(res.data.type == 'success')
                    {
                        this.fields = res.data.inspection_data;
                        this.sample_plan_list = res.data.sample_plan_list;
                        this.ware_houses = res.data.ware_houses;
                        this.allBinList = res.data.bins;
                        this.inspectionEditModal = true;
                        this.formLoading = false;
                    } else {
                        $.notify(res.data.message,res.data.type);
                    }

                })
                .catch(e => {
                    console.log(e);
                    // console.log(e.response && e.response.data && e.response.data.message)
                    if (e.response && e.response.data && e.response.data.message) {
                        $.notify(e.response.data.message, "error");
                    }
                });
            }
        },
        getBinList() {
            this.binList = Object.values(this.allBinList).filter(bin => parseInt(bin.warehouse_id) === parseInt(this.fields.update_warehouse_id));
        },
        setWarehouse() {
            this.fields.update_warehouse_id = this.binList.find(bin => parseInt(bin.id) === parseInt(this.fields.bin_id)).warehouse_id;
        },
        save(){
            let self = this;
            let flag = true;
            let total_checked = 0;
            Object.values(self.fields.check_points).forEach((acc) => {
                if(acc.checked === true)
                {
                    total_checked++;
                }
            });
            if(total_checked == 0){
                flag = false;
                $.notify('Please check at least one check point!','error');
            }
            if(flag){
                axios
                .post(`/store_inventory/inspection/aql-one-point-five-inspection/store`,self.fields)
                .then(res => {
                    if(res.data.type == 'success')
                    {
                        self.getData();
                        self.barcode = '';
                        self.inspectionEditModal = false;
                        setTimeout(function () {
                            self.$refs.barcode.focus()
                        }, 400);
                    }
                    $.notify(res.data.message,res.data.type);
                })
                .catch(e => {
                    console.log(e);
                });
            }
        },
        showInspectionDetails(data)
        {
            this.viewData = {};
            this.sample_plan_list = [];
            axios
                .get(`/store_inventory/inspection/aql-one-point-five-inspection/${data.acc_code}`)
                .then((response) => {
                    this.viewData = response.data.inspection_data;
                    this.sample_plan_list = response.data.sample_plan_list;
                    this.viewModal = true;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                });

        },
        setPointDefaultValue(check_point)
        {
            if(check_point.checked === true)
            {
                check_point.critical = check_point.critical ? check_point.critical : 0;
                check_point.major = check_point.major ? check_point.major : 0;
                check_point.minor = check_point.minor ? check_point.minor : 0;
            }else{
                check_point.critical = '';
                check_point.major = '';
                check_point.minor = '';
            }

            this.calculate_critical_point();
            this.calculate_major_point();
            this.calculate_minor_point();
        },

        calculate_critical_point()
        {
            let total_critical_pt = 0;
            let total_checked = 0;
            Object.values(this.fields.check_points).forEach((acc) => {
                if(acc.checked === true)
                {
                    total_critical_pt += acc.critical ? parseInt(acc.critical) : 0;
                    total_checked++;
                }

            });
            this.fields.total_critical_pt = total_checked > 0 ? total_critical_pt : '';
            this.calculate_total_point();
        },
        calculate_major_point()
        {
            let total_major_pt = 0;
            let total_checked = 0;
            Object.values(this.fields.check_points).forEach((acc) => {
                if(acc.checked === true)
                {
                    total_major_pt += acc.major ? parseInt(acc.major) : 0;
                    total_checked++;
                }
            });
            this.fields.total_major_pt = total_checked > 0 ?  total_major_pt : '';
            this.calculate_total_point();
        },
        calculate_minor_point()
        {
            let total_minor_pt = 0;
            let total_checked = 0;
            Object.values(this.fields.check_points).forEach((acc) => {
                if(acc.checked === true)
                {
                    total_minor_pt += acc.minor ? parseInt(acc.minor) : 0;
                    total_checked++;
                }
            });
            this.fields.total_minor_pt = total_checked > 0 ?  total_minor_pt : '';
            this.calculate_total_point();
        },

        calculate_total_point()
        {
            let total_checked = 0;
            Object.values(this.fields.check_points).forEach((acc) => {
                if(acc.checked === true)
                {
                    total_checked++;
                }
            });
            if(total_checked > 0)
            {
                let critical_point  = this.fields.total_critical_pt ? parseInt(this.fields.total_critical_pt) : 0;
                let major_point     = this.fields.total_major_pt ? parseInt(this.fields.total_major_pt) : 0;
                let minor_point     = this.fields.total_minor_pt ? parseInt(this.fields.total_minor_pt) : 0;
                // minor_point         = minor_point > 0 ? Math.ceil(minor_point) : 0;
                if(critical_point > 0)
                {
                    this.fields.inspection_result = 2;
                    this.fields.inspection_result_bg = 'bg-danger';
                    this.fields.metal_detect_result = 2;
                    this.fields.metal_detect_result_bg = 'bg-danger';
                }else{
                    this.fields.total_one_pt_five  = major_point + minor_point;
                    if(parseInt(this.fields.total_one_pt_five) > parseInt(this.fields.accept_point))
                    {
                        this.fields.inspection_result = 2;
                        this.fields.inspection_result_bg = 'bg-danger';
                        this.fields.metal_detect_result = 2;
                        this.fields.metal_detect_result_bg = 'bg-danger';
                    }else{
                        this.fields.inspection_result = 1;
                        this.fields.inspection_result_bg = 'bg-success';
                        this.fields.metal_detect_result = 1;
                        this.fields.metal_detect_result_bg = 'bg-success';
                    }
                }

            }else{
                this.fields.inspection_result = 0;
                this.fields.inspection_result_bg = '';
                this.fields.metal_detect_result = 0;
                this.fields.metal_detect_result_bg = '';
            }

        },

        onSearchInvoice(search, loading) {
            loading(true);
            axios
                .get(
                    `/store_inventory/reports/invoices?search_text=${search}`
                )
                .then((response) => {
                    this.challans = response.data;
                })
                .catch((error) => {
                    console.log(error);
                    this.errors = true;
                })
                .finally(() => {
                    loading(false);
                });
        },
        printFunction()
        {
             var base_url = window.location.origin;
            // console.log(base_url + "/assets/css/your.css");
            var print = new SimplePrint({
                styles: [
                    // base_url + "/assets/css/bootstrap-5-2-0.css",
                    base_url + "/assets/css/print/store_inventory/one-point-five.css",
                ],
            });
            print.render(document.getElementById("printarea"));
        },
        printSlip(item, acc_code) {
            this.printDialog = false;
            item.barcode_status = 1;
            this.updateBarcodeStatus(item);
            setTimeout(() => {
                this.slip_data = acc_code;
                this.printDialog = true;
            }, 10);
        },
        async updateBarcodeStatus(item) {
            await axios
                .post(
                    "/store_inventory/inspection/aql-one-point-five-inspection-barcode-status",
                    item
                )
                .then(function (response) {

                    console.log(response.data.message, response.data.type);
                });
        },
        confirmBin(){
            this.binModal = true;
        },
    },
};
</script>

<style>
.style-chooser .vs__search::placeholder,
.style-chooser .vs__dropdown-toggle,
.style-chooser .vs__dropdown-menu {
  color: #6c7585;
}
.style-chooser .vs__dropdown-menu .vs__dropdown-option {
    color: #2a2e31;
}
</style>

<style scoped>
.modal-style{
    display: block;
    padding-left: 0px;
    background: rgba(0, 0, 0, 0.5);
    overflow: scroll;
}
.sticky_head{
    position: sticky;
    top: 0;
    background: #0796a5;
    color: white;
    z-index: 99;
}
.modal-header {
  position: sticky;
  top: 0;
  background-color: inherit;
  z-index: 999;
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
  z-index: 999;
}
.heading-list{
    list-style:none;
    margin:0;
    padding:0;
}
.heading-list li:first-child {
    border-bottom:1px solid #dee2e6;
    color:white;
    font-weight:bold;
}
.heading-list li{
    color:white;
    font-weight:bold;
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
.right-modal-width-100{
    width:83% !important;
}
@media screen
  and (max-width: 1080px)  {
    .right-modal-width-100{
        width:100% !important;
    }

}
.btn-gp{
    display:flex;
    justify-content: center;
    align-items: center;
}
.btn-gp span{width:40px;}

.chk_container {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 12px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

/* Hide the browser's default checkbox */
.chk_container input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}

.sticky_head input.form-control {
    width: 100%;
}
th.sticky_head, td.sticky_head {
    z-index: 11 !important;
}
tr.bg-primary a.text-primary, tr.bg-printed a.text-primary {
    color: white !important;
}

tr.bg-printed {
    background-color: antiquewhite;
}
</style>

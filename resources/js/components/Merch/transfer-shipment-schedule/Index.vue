<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else class="row">
            <div class="col-md-12">
                <div class="panel panel-info">
                    <div class="panel-body pb-0">
                        <div class="row">
                            <!-- Left Side Start:: Search Input Fields -->
                            <div class="col-md-6 report-top-section pb-3">
                                <div class="row">
                                    <div class="col-md-2">
                                        <button
                                            class="btn btn-sm w-100p btn-outline-primary"
                                            :class="
                                                search_params.unit.length > 0
                                                    ? 'btn-outline-success'
                                                    : 'btn-outline-primary'
                                            "
                                            @click="openNav('unit', 'click')"
                                            @mouseover="openNav('unit', 'mouseover')"
                                            @mouseleave="openNav('unit', 'mouseleave')"
                                        >
                                            Unit
                                        </button>
                                    </div>
                                    <div class="col-sm-10 input-col">
                                        <div id="unitShow" class="sidepanel">
                                            <div
                                                class="row"
                                                style="padding-left: 30px"
                                                v-if="showAttributes.unit.show"
                                            >
                                                <div
                                                    class="col p-0"
                                                    v-for="(
                                                        unit, key
                                                    ) in attributes.unitList"
                                                    :key="key"
                                                >
                                                    <div
                                                        class="custom-control custom-checkbox custom-checkbox-color-check text-left"
                                                    >
                                                        <input
                                                            type="checkbox"
                                                            class="custom-control-input bg-primary unit"
                                                            :id="'unit-' + key"
                                                            v-model="search_params.unit"
                                                            :value="key"
                                                        />
                                                        <label
                                                            class="custom-control-label"
                                                            :for="'unit-' + key"
                                                        >
                                                            <p>{{ unit }}</p>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-3 pt-4">
                                        <div class="form-group has-float-label has-required select-search-group capitalize">
                                            <v-select
                                                v-model="search_params.exfactory_type"
                                                :options="exfactory_type"
                                                label="value"
                                                placeholder="Choose type...">
                                            </v-select>
                                            <label for="report_type">Ex-factory Type </label>
                                        </div>
                                    </div> -->
                                    <div class="col-md-12 pt-4">
                                        <div class="form-group has-required has-float-label select-search-group high-index">
                                            <v-select
                                                v-model="search_params.buyer"
                                                multiple
                                                :options="attributes.buyers"
                                                label="b_name"
                                                :reduce="(buyer) => buyer.b_id"
                                                placeholder="Choose Buyer..."
                                                @input="buyerFilter()"
                                            ></v-select>
                                            <label for="buyer">Buyer</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-inline mb-3 mt-10">
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input
                                                            type="radio"
                                                            id="form-week"
                                                            class="date_type custom-control-input"
                                                            v-model="search_params.date_type"
                                                            value="week"
                                                            checked/>
                                                        <label
                                                            class="custom-control-label cursor-pointer"
                                                            for="form-week">
                                                            Week
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input
                                                            type="radio"
                                                            id="form-range"
                                                            class="date_type custom-control-input"
                                                            v-model="search_params.date_type"
                                                            value="range"
                                                        />
                                                        <label
                                                            class="custom-control-label cursor-pointer"
                                                            for="form-range"
                                                        >
                                                            Range
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="col-md-12 px-0">
                                                    <div class="form-group has-required has-float-label"
                                                        v-if="search_params.date_type === 'week'">
                                                        <input type="week" id="week"
                                                            v-model="search_params.week"
                                                            placeholder="Enter week"
                                                            required="required"
                                                            autocomplete="off"
                                                            class="form-control"
                                                        />
                                                        <label for="week">Week</label>
                                                    </div>
                                                </div>
                                                <div id="range-form" v-if="search_params.date_type === 'range'">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group has-required has-float-label">
                                                                <input
                                                                    type="date"
                                                                    v-model="search_params.from_date"
                                                                    @change="setFromDate"
                                                                    class="report_date datepicker form-control"
                                                                    id="from_date"
                                                                    placeholder="Y-m-d"
                                                                    autocomplete="off"
                                                                />
                                                                <label for="from_date">From Delivery Date</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group has-required has-float-label">
                                                                <input
                                                                    type="date"
                                                                    v-model="search_params.to_date"
                                                                    @change="setToDate"
                                                                    class="report_date datepicker form-control"
                                                                    id="to_date"
                                                                    placeholder="Y-m-d"
                                                                    autocomplete="off"
                                                                />
                                                                <label for="to_date">To Delivery Date</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mr-3">
                                            <div class="">
                                                <div class="form-inline mb-4 mt-10">
                                                    <div class="">
                                                        <label class="">
                                                            &nbsp;
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="">
                                                <div class="form-group has-float-label has-required select-search-group capitalize">
                                                    <v-select
                                                        v-model="search_params.report_type"
                                                        :options="getType"
                                                        label="key"
                                                        :reduce="(report_type) => report_type.value"
                                                        placeholder="Choose report type..." @input="reportType">
                                                    </v-select>
                                                    <label for="report_type">Report Type </label>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6" v-if="createdList.length!=0">
                                        <div class="mr-3">
                                                <div class="form-group has-float-label select-search-group capitalize">
                                                    <v-select
                                                        v-model="search_params.created_id"
                                                        multiple
                                                        :options="createdList"
                                                        label="name"
                                                        :reduce="(creater) => creater.id"
                                                        placeholder="Choose Creator..." >
                                                    </v-select>
                                                    <label for="report_type">Creator List </label>
                                                </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Left Side End:: Search Input Fields -->

                            <!-- Right Side Start:: Report Type & Table Column Selection -->
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-12">
                                        <!-- Start :: Brand Select Box -->
                                        <div class="form-group has-float-label select-search-group high-index-3">
                                            <v-select
                                                v-model="search_params.brand"
                                                multiple
                                                :options="brandsList"
                                                label="br_name"
                                                :reduce="(brand) => brand.br_id"
                                                placeholder="Choose Brand..."
                                            ></v-select>
                                            <label for="brand">Brand</label>
                                        </div>
                                        <!-- End :: Brand Select Box -->
                                    </div>
                                    <div class="col-md-12">
                                        <!-- Start :: Style Select Box -->
                                        <div class="form-group has-float-label select-search-group high-index-2">
                                            <v-select
                                                v-model="search_params.style"
                                                multiple
                                                :options="stylesList"
                                                label="full_name"
                                                :reduce="(style) => style.stl_id"
                                                placeholder="Choose Style..."
                                            ></v-select>
                                            <label for="style">Style</label>
                                        </div>
                                        <!-- End :: Style Select Box -->
                                    </div>
                                    <div class="col-md-12">
                                        <!-- Start :: Order Select Box -->
                                        <div class="form-group has-float-label select-search-group high-index-1">
                                            <v-select
                                                v-model="search_params.order" multiple
                                                :options="ordersList"
                                                label="order_code"
                                                :reduce="(order) => order.order_id"
                                                placeholder="Choose Order..."
                                                @input="populateDate()"
                                            ></v-select>
                                            <label for="order">Order</label>
                                        </div>
                                        <!-- End :: Order Select Box -->
                                    </div>
                                    <div class="col-md-12">
                                        <!-- Start :: PO Number Input Box -->
                                        <div class="form-group has-float-label select-search-group high-index">
                                            <v-select
                                                v-model="search_params.po_no" multiple
                                                :options="poList"
                                                label="po_no"
                                                :reduce="(po) => po.po_id"
                                                placeholder="Choose PO..."
                                                @input="populateDate()"
                                            ></v-select>
                                            <label for="po_no">PO No.</label>
                                        </div>
                                        <!-- End :: PO Number Input Box -->
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-9">
                                <h4 class="text-center text-red">The shipment schedule will be sent only for the following order types: <br>“ Bulk, Sample, Combine, SMS, Sample Courier, 2nd Quality, and Excess Quantity.”</h4>
                            </div>
                            <div class="col-3">
                                <div class="form-group text-center pull-right">
                                    <button type="button"
                                        class="btn btn-success"
                                        @click="filter()">
                                        <i class="fa fa-search"></i> Generate
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="col-md-12" id="shipmentSchedule">
                <div class="panel panel-info">
                    <div class="panel-body pb-0" style="min-height:250px;" >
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
                            <div class="col-md-6 pb-3">
                                <a v-if="tableData.length"
                                :href="urldata"
                                target="_blank"
                                class="btn btn-sm btn-info hidden-print"
                                id="excel"
                                data-toggle="tooltip"
                                data-placement="top"
                                title=""
                                data-original-title="Excel Download"
                                ><i class="fa fa-file-excel-o"></i
                               ></a>
                            </div>
                            <div class="col-md-6 pb-3 text-right">
                                <button v-if="search_params.report_type === 2 && po_id.length > 0" type="button" @click="dialogConfirm = true" class="btn btn-primary btn-sm" ><i class="ace-icon fa fa-share-square-o "></i> Send To Commercial</button>
                                <button v-if="search_params.report_type === 1 && po_id.length > 0" type="button" @click="dialogRequest" class="btn btn-primary btn-sm" ><i class="ace-icon fa fa-share-square-o "></i> Request To Commercial</button>
                            </div>

                            <div class="col-md-12 px-0">
                                <table class="table table-borderless "  style= "width:100%;">
                                    <tr>
                                        <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="orderSearch" type="text" class="text form-control " placeholder="Order" v-model="searchOrder" @input="updateCheckall" >
                                                <label for="orderSearch" >Order No : </label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchBrand" type="text" class="text form-control " placeholder="Brand" v-model="searchBrand" @input="updateCheckall" >
                                                <label for="searchBrand" >Brand : </label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchStyle" type="text" class="text form-control " placeholder="Style" v-model="searchStyle" @input="updateCheckall">
                                                <label for="searchStyle" >Style: </label>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="seasonPO" type="text" class="text form-control" placeholder="PO No" v-model="searchPO" @input="updateCheckall">
                                                <label for="seasonPO" >PO No: </label>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchSalesContract" type="text" class="text form-control" placeholder="Sales Contract" v-model="searchSalesContract" @input="updateCheckall">
                                                <label for="searchSalesContract" >Sales Contract : </label>
                                            </div>
                                        </td>

                                        <td>

                                        </td>
                                    </tr>
                                </table>
                                <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-sm custom-table">
                                    <thead>
                                        <tr class="bg-primary sticky-top">
                                            <th class="capitalize cursor-pointer text-center">
                                                <input type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAll($event)'>
                                            </th>
                                            <th class="capitalize cursor-pointer text-center">Order unit</th>
                                            <th class="capitalize cursor-pointer text-center">Prod unit</th>
                                            <th class="capitalize cursor-pointer text-center">order no</th>
                                            <th class="capitalize cursor-pointer text-center">buyer</th>
                                            <th class="capitalize cursor-pointer text-center">brand</th>
                                            <th class="capitalize cursor-pointer text-center">style</th>
                                            <th class="capitalize cursor-pointer text-center">po no</th>
                                            <th class="capitalize cursor-pointer text-center">country</th>
                                            <th class="capitalize cursor-pointer text-center">po qty</th>
                                            <th class="capitalize cursor-pointer text-center">color name</th>
                                            <th class="capitalize cursor-pointer text-center">color qty</th>
                                            <th class="capitalize cursor-pointer text-center">inspection date</th>
                                            <th nowrap class="capitalize cursor-pointer text-center">po ex fty</th>
                                            <!-- <th class="capitalize cursor-pointer text-center">tod</th> -->
                                            <th class="capitalize cursor-pointer text-center">cm</th>
                                            <th class="capitalize cursor-pointer text-center">smv</th>
                                            <th class="capitalize cursor-pointer text-center">Unit Price</th>
                                            <th class="capitalize cursor-pointer text-center">Delay code</th>
                                            <th class="capitalize cursor-pointer text-center">Shipment Priority</th>
                                            <th class="vertical-center capitalize cursor-pointer text-center">
                                                <v-select v-model="common_remarks" @input="change_remarks" :options="comments" class="form-control" label="value" :reduce="comment=>comment.value" id="comment_remarks" placeholder="Remarks" style="width:220px; padding: 0; height: 31px; overflow: hidden;"> </v-select>
                                            </th>
                                            <th class="vertical-center capitalize cursor-pointer text-center">
                                                <input v-model="common_carton_size" @input="change_carton_size" type="text" name="carton_size" id="carton_size" class="form-control" autocomplete="off"  placeholder="Carton Size" :readonly="tableData.length == 0" style="width: 100px;"/>
                                            </th>
                                            <th class="vertical-center capitalize cursor-pointer text-center">
                                                <input v-model="common_carton_qty" @input="change_carton_qty" type="text" name="carton_qty" id="carton_qty" class="form-control" autocomplete="off"  placeholder="Per Carton Qty" :readonly="tableData.length == 0" style="width: 110px;"/>
                                            </th>
                                            <th class="vertical-center capitalize cursor-pointer text-center">
                                                <p class="nowrap">Carton & Qty</p>
                                                <p>Status</p>
                                            </th>
                                            <th class="capitalize cursor-pointer text-center">Pre Recycled</th>
                                            <th class="capitalize cursor-pointer text-center">Month</th>
                                            <th class="capitalize cursor-pointer text-center">Year</th>
                                            <th class="capitalize cursor-pointer text-center">DC&nbsp;Code&nbsp;/&nbsp;Plant</th>
                                            <th class="capitalize cursor-pointer text-center">Mill&nbsp;Name</th>
                                            <th class="capitalize cursor-pointer text-center">Article</th>
                                            <th class="capitalize cursor-pointer text-center">Mill&nbsp;Country</th>
                                            <th class="capitalize cursor-pointer text-center">buyer contract</th>
                                            <th class="capitalize cursor-pointer text-center">Season&nbsp;Code</th>
                                            <th class="capitalize cursor-pointer text-center">RFID&nbsp;Requirement</th>
                                            <th class="capitalize cursor-pointer text-center">Hanger&nbsp;Status</th>
                                            <th class="capitalize cursor-pointer text-center">Sales&nbsp;Contract</th>
                                            <th class="capitalize cursor-pointer text-center">File&nbsp;Number</th>
                                            <th class="capitalize cursor-pointer text-center">Ship&nbsp;Mode</th>
                                            <th class="capitalize cursor-pointer text-center">Inco&nbsp;Term</th>
                                            <th class="capitalize cursor-pointer text-center">Tier&nbsp;Position</th>
                                            <th class="capitalize cursor-pointer text-center">Vendor&nbsp;Code</th>
                                            <th class="capitalize cursor-pointer text-center">Ex-fty&nbsp;date<br>(7&nbsp;days&nbsp;earlier)</th>
                                            <th class="capitalize cursor-pointer text-center">Created By</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="!tableData.length">
                                            <tr><td colspan="36" class="text-center">No Records</td></tr>
                                        </template>
                                        <template v-if="tableData.length">
                                            <tr v-for="(item,i) in tableDataList" :key="i" :class="item.request_status === '1'?'table-warning':''">
                                                <td class="text-center">
                                                    <input type="checkbox" v-model="po_id" :id="'checkbox_'+i" :value="item.po_id" @change='updateCheckall($event, item.po_id)' v-if="item.request_status === '0' || item.sent_commercial === '2'">
                                                </td>
                                                <td class="text-center">{{ item.unit }}</td>
                                                <td class="text-center">{{ item.prod_unit }}</td>
                                                <td class="text-center">{{ item.order_no }}</td>
                                                
                                                <td class="text-center">{{ item.buyer }}</td>
                                                <td class="text-center">{{ item.brand }}</td>
                                                <td class="text-center">{{ item.style }}</td>
                                                <td class="text-center">{{ item.po_no }}</td>
                                                <td class="text-center">{{ item.country }}</td>
                                                <td class="text-center">{{ item.po_qty }}</td>
                                                <td class="text-center">{{ item.color_name }}</td>
                                                <td class="text-center">{{ item.color_qty }}</td>
                                                <td class="text-center">{{ item.final_inspection_date }}</td>
                                                <td nowrap class="text-center">{{ item.po_ex_fty }}</td>
                                                <!-- <td class="text-center">{{ item.tod }}</td> -->
                                                <td class="text-center">{{ item.cm }}</td>
                                                <td class="text-center">{{ getSmv(item) }}</td>
                                                <td class="text-center">{{item.unit_price_po }}</td>
                                                <td class="text-center">
                                                    <v-select v-model="item.priority_flag" :options="priority_flag" :class="errors[`po_data.${i}.priority_flag`] ? 'is-invalid' : ''" label="value" :reduce="pri=>pri.key" :id="'priority_flag_'+i" style="width:120px;" :disabled="item.checked === '1' ? false : true"> </v-select>
                                                </td>
                                                <td class="text-center">
                                                    {{ item.ship_priority_flag == 1?'HOT':'Regular' }}
                                                </td>
                                                <td class="text-center">
                                                    <v-select v-model="item.comments" :options="comments" :class="errors[`po_data.${i}.comments`] ? 'is-invalid' : ''"  label="value" :reduce="comment=>comment.value" :id="'comment_'+i" style="width:200px;" :disabled="item.checked === '1' ? false : true"> </v-select>
                                                </td>

                                                <td class="text-center"><input type="text" :class="errors[`po_data.${i}.carton_size`] ? 'is-invalid' : ''" v-model="item.carton_size"  :disabled="item.checked === '1' ? false : true" class="form-control text-right"   :id="'carton_size_'+i" style="width:80px;" /></td>
                                                <td class="text-center">
                                                    <input type="text" :class="errors[`po_data.${i}.carton_qty`] ? 'is-invalid' : ''" v-model="item.carton_qty" :disabled="item.checked === '1' ? false : true" class="form-control text-right"  :id="'carton_qty_'+i" style="width:80px;" />

                                                </td>
                                                <td class="text-center">
                                                    <v-select v-model="item.carton_status" :options="carton_status_list" :class="errors[`po_data.${i}.carton_status`] ? 'is-invalid' : ''"  label="value" :reduce="comment=>comment.key" :id="'cartontype_'+i" style="width:120px;" :disabled="item.checked === '1' ? false : true"> </v-select>
                                                </td>
                                                <td class="text-center">{{ item.re_cycle_flag == 1?'Pre Recycled':'No' }}</td>
                                                <td class="text-center">{{ item.order_month }}</td>
                                                <td class="text-center">{{ item.order_year }}</td>
                                                <td class="text-center">{{item.dc_code_plant }}</td>
                                                <td class="text-center">{{item.sup_name }}</td>
                                                <td class="text-center">{{item.article}}</td>
                                                <td class="text-center">{{item.cnt_name}}</td>
                                                <td class="text-center">{{ item.buyer_contract }}</td>
                                                <td class="text-center">{{item.season_code }}</td>
                                                <td class="text-center">{{ item.rfid_requirement == 1 ? 'Yes' : (item.rfid_requirement == 0 ? 'No' : item.rfid_requirement) }}</td>
                                                <td class="text-center">{{ item.hanger_status == 1 ? 'Yes' : 'No' }}</td>
                                                <td :class="item.lc_contract_no != '' ? 'text-center' : 'text-center bg-danger'">{{ item.lc_contract_no }}</td>
                                                <td class="text-center">{{item.file_no}}</td>
                                                <td class="text-center">{{item.ship_mode }}</td>
                                                <td class="text-center">{{item.inco_term }}</td>
                                                <td class="text-center"></td>
                                                <td class="text-center">{{item.vendor_code }}</td>
                                                <td class="text-center">{{ item.ex_fty_date }}</td>
                                                <td class="text-center">{{ item.created_by }}</td>

                                            </tr>
                                        </template>
                                    </tbody>
                                    <tfoot v-if="tableData.length">
                                        <tr class="tsticky-bottom">
                                            <td colspan="9"><h5 class="text-right">Total PO Qty</h5></td>
                                            <td><h5 class="text-right">{{ total_qty }}</h5></td>
                                            <td colspan="29"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="splTrack-modal" v-if="dialogConfirm" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block; padding-left: 0px;background: rgba(0,0,0,0.5);overflow: scroll;" aria-modal="true">
                <div role="document" class="modal-dialog modal-md ">
                    <div class="modal-content">
                        <div class="modal-body" style="padding: 0px 15px;">
                            <div class="container text-center py-5">

                                <div class="col-md-12">
                                    <h5 class="delete_title font-weight-bold text-primary">Are you sure to transfer selected data to commercial?</h5>
                                </div>
                                <div class="col-md-12 pt-3">
                                    <button text @click="dialogConfirm = false" class="btn btn-danger btn-sm text-white mr-5"><i class="fa fa-times-circle"></i> Cancel</button>
                                    <button text @click="sendToCommercial()" class="btn btn-primary btn-sm text-white"><i class="fa fa-check-circle"></i>Yes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade apps-modal" id="requestModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                <div class="modal-dialog modal-dialog-centered request-dialog" role="document">
                    <div class="modal-content" style="height:auto;width: 380px;left: 40%;top: 50px;background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 100px;margin-bottom: 50px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-4">
                            <h4 class="font-weight-bold text-center">Request To Commercial</h4>
                            <hr>
                            <div class="row">
                                <div class="col-md-12 ml-auto mr-auto">
                                    <p class="font-weight-bold mb-2">  </p>
                                    <div class="form-group has-float-label has-required ">
                                        <textarea v-model="search_params.reason" class="form-control" :id="'request'" rows="3"></textarea>
                                        <label :for="'request'">Reason</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <button type="button" class="btn btn-outline-primary" @click="sendToCommercial()"><i class="fa fa-save"></i> Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "TransferShipmentSchedule",
    data() {
        return {
            attributes:[],
            pageLoader: false,
            common_carton_qty: null,
            common_carton_size: null,
            common_remarks: null,
            loader:false,
            isCheckAll: false,
            dialogConfirm: false,
            dialogRequestConfirm: false,
            search:"",
            urldata:"",
            comments:[
                {'key':1,'value':'Price OK'},
                {'key':2,'value':'Price Not OK'},
                {'key':3,'value':'PO Split'},
                {'key':4,'value':'PO Actual Shipment'},
                // {'key':5,'value':'D8 with pack and hold'},
                {'key':6,'value':'Carton Info Not OK'},
            ],
            carton_status_list:[
                {'key':'1','value':'OK'},
                {'key':'2','value':'Not OK'},
            ],
            priority_flag: [
                {'key': '0','value':'Blank'},
                {'key': '1','value':'D8'},
            ],
            exfactory_type: [
                {'key':1,'value':'PO'},
                {'key':2,'value':'Order'},
            ],
            tableData:[],
            showAttributes: {
                unit: { show: false },
                buyer: { show: false },
            },

            search_params: {
                unit: [],
                buyer: [],
                brand: [],
                style: [],
                order: [],
                po_no: [],
                date_type: "week",
                week: "",
                from_date: "",
                to_date: "",
                report_type: 2,
                exfactory_type: 'PO',
                reason: '',
                created_id:[],
            },
            po_id:[],
            crtn_qty:[],
            crtn_size:[],
            searchOrder:"",
            searchStyle:"",
            searchBrand:"",
            searchPO:"",
            searchSalesContract:"",
            errors:{},
            total_qty: 0,
            getType: [
                { key: "Not Sent To Commercial", value: 2 },
                { key: "Already Sent To Commercial", value: 1 },
            ],
            createdList:[],
            brandsList:[],
            stylesList:[],
            ordersList:[],
            poList:[],
            selectedData:[],
        };
    },
    // props: ['attributes'],
    created() {
        this.loadAttributes();
    },
    computed: {
        tableDataList()
        {
            let resultArray = $.map(
                this.tableData,
                function (value, index) {
                    return [value];
                }
            );

            if ((this.searchOrder && this.searchOrder.lenght != 0) ||
             (this.searchStyle && this.searchStyle.lenght != 0)  ||
             (this.searchBrand && this.searchBrand.lenght != 0) ||
             (this.searchPO && this.searchPO.lenght != 0) ||
             (this.searchSalesContract && this.searchSalesContract.lenght != 0) ) {
                resultArray = resultArray.filter((item) => {
                    return ( (item.order_no
                        ?.toLowerCase()
                        .includes(
                            this.searchOrder.toLowerCase().trim())) &&
                    (item.style
                        ?.toLowerCase()
                        .includes(
                            this.searchStyle.toLowerCase().trim()))
                    &&
                    (item.brand
                        ?.toLowerCase()
                        .includes(
                            this.searchBrand.toLowerCase().trim()))
                    &&
                    (item.po_no
                        ?.toLowerCase()
                        .includes(
                            this.searchPO.toLowerCase().trim()))
                    &&
                    (item.lc_contract_no
                        ?.toLowerCase()
                        .includes(
                            this.searchSalesContract.toLowerCase().trim()))
                    );
                });
            }
            return resultArray;
        },
    },

    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/merch/transfer-shipment-schedule-attributes`)
            .then((response) => {
                // console.log(response.data)
                if(response.data.type == 'success'){
                    this.pageLoader = false;
                    this.attributes = response.data.values;
                    this.brandsList = this.attributes.brands;
                    this.stylesList = this.attributes.styles;
                    this.ordersList = this.attributes.orders;
                    this.poList = this.attributes.po_list;
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
        },
        getSmv(item){
            if(item.hr_unit_id && (parseInt(item.hr_unit_id) > 0) && item.unit_wise_stl_smv) {
                let unit_wise_stl_smv = JSON.parse(item.unit_wise_stl_smv);
                return unit_wise_stl_smv[item.hr_unit_id];
            }
            return item.smv;
        },
        populateDate() {
            this.loader = true;
            if(this.search_params.order.length > 0 || this.search_params.po_no.length > 0) {
                axios.post('/merch/transfer-shipment-schedule/populate-date',this.search_params)
                .then(response => {
                    if(response.data?.minDate){
                        this.search_params.from_date = response.data?.minDate;
                        this.search_params.to_date = response.data?.maxDate;
                        this.search_params.date_type = 'range';
                    }
                    this.loader = false;
                })
                .catch(error => {
                    console.log(error);
                    this.errors = true;
                });
            }
        },
        change_carton_qty() {
            this.tableData.forEach(val => {
                val.carton_qty = this.common_carton_qty;
            });
        },
        change_carton_size() {
            this.tableData.forEach(val => {
                val.carton_size = this.common_carton_size;
            });
        },
        change_remarks() {
            this.tableData.forEach(val => {
                val.comments = this.common_remarks;
            });
        },
        checkAll(event){
            if (event.target.checked) {
                this.isCheckAll = true;
                if(this.tableDataList.length > 0){
                    Object.values(this.tableDataList).forEach((item) => {
                        if(item.request_status === '0' || item.sent_commercial === '2'){
                            this.po_id.push(item.po_id);
                            this.total_qty += parseInt(item.po_qty);
                            item.checked = "1";
                            this.selectedData.push(item.po_id);
                        }
                    });
                }
            }else {
                if(this.searchOrder){
                    let listA = this.tableDataList.map((t) => t.po_id);
                    const listASet = new Set(listA);
                    let result = this.selectedData.filter(item => !listA.includes(item));
                    this.selectedData = result;
                    this.po_id = result;
                    this.total_qty = 0;
                }else{
                    this.isCheckAll = false;
                    this.po_id = [];
                    Object.values(this.tableDataList).forEach((item) => {
                        item.checked = "0";
                    });
                    this.total_qty = 0;
                    this.selectedData = [];
                }
            }
        },
        updateCheckall(event, sPoId){
            this.total_qty = 0;
            if (event.target.checked) {
                if(this.po_id.length > 0)
                {
                    Object.values(this.tableDataList).forEach((val1) => {
                        if(this.po_id.includes(val1.po_id))
                        {
                            val1.checked = "1";
                            this.total_qty += parseInt(val1.po_qty);
                        }
                        else{
                            val1.checked = "0";
                        }
                    });
                }
                let listA = this.tableDataList.map((t) => t.po_id);
                this.selectedData.push(sPoId);
                let allIncluded = listA.every((listA) => this.selectedData.includes(listA));
                if(allIncluded){
                    this.isCheckAll = true;
                }else{
                    this.isCheckAll = false;
                }
            } else {
                if (this.tableDataList.length != this.po_id.length){
                    this.isCheckAll = false;
                }else{
                    this.isCheckAll = true;
                }
                this.selectedData = this.selectedData.filter((v) => v !== sPoId);
                if(this.searchOrder > 0) {
                    let selectedFilter = this.tableDataList.filter((val3) => val3.order_id === this.searchOrder);
                    if(selectedFilter.length === this.tableDataList.length){
                        this.isCheckAll = true;
                    }else{
                        this.isCheckAll = false;
                    }
                }
                if(this.po_id.length > 0)
                {   
                    this.total_qty = 0;
                    Object.values(this.tableDataList).forEach((val5) => {
                        if(this.po_id.includes(val5.po_id))
                        {
                            this.total_qty += parseInt(val5.po_qty);
                        }
                    });
                }
            }
            let listA = this.tableDataList.map((t) => t.po_id);
            if(this.searchOrder || this.searchBrand || this.searchStyle || this.searchPO || this.searchSalesContract) {
                let allIncluded = listA.every((listA) => this.selectedData.includes(listA));
                if(allIncluded){
                    this.isCheckAll = true;
                }else{
                    this.isCheckAll = false;
                }
            }
            if(this.tableDataList.length === 0) {
                this.isCheckAll = false;
            }
        },
        openNav(type, category) {
            let flag = 0;
            let set = 0;
            if (category === "click") {
                flag = 1;
            }
            if (this.showAttributes[type].flag === 1) {
                set = 1;
            }
            if (flag === 1 || set === 0) {
                if (flag === 1 && set === 0) {
                    this.showAttributes[type].show = true;
                } else {
                    if (category === "mouseover") {
                        this.showAttributes[type].show = true;
                    } else if (category === "mouseleave") {
                        this.showAttributes[type].show = false;
                    } else {
                        this.showAttributes[type].show = this.showAttributes[
                            type
                        ].show
                            ? false
                            : true;
                    }
                }

                if (category === "click") {
                    this.showAttributes[type].flag = this.showAttributes[type]
                        .show
                        ? 1
                        : 0;
                }
            }
        },
        setFromDate() {
            if (this.search_params.from_date) {
                this.search_params.to_date = this.search_params.from_date;
            }
        },
        setToDate() {
            if (this.search_params.from_date === "") {
                $.notify("From date is required", "error");
            } else if (this.search_params.from_date && this.search_params.to_date) {
                if (
                    Date.parse(this.search_params.to_date) <
                    Date.parse(this.search_params.from_date)
                ) {
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        reportType(){
            // console.log('hi')
        },
        dialogRequest(){
            $("#requestModal").modal('show')
        },
        filter() {
            let flag = false;
            const query = $.param(this.search_params);
            if(this.search_params.buyer.length > 0)
            {
                if(this.search_params.date_type === 'week')
                {
                    if(this.search_params.week)
                    {
                        flag = true;
                    }else{
                        $.notify('Enter week first!','error');
                    }
                }else{
                    if(this.search_params.from_date && this.search_params.to_date)
                    {
                        flag = true;
                    }else{
                        $.notify('Enter from and to delivery date first','error');
                    }
                }
            }else{
                $.notify('Select buyer first','error');
            }


            if(flag === true)
            {
                this.loader = true;
                this.tableData = [];
                this.po_id = [];
                this.isCheckAll = false;
                axios.post('/merch/transfer-shipment-schedule/report-data',this.search_params)
                .then(response => {
                    if(response.data.type === 'success')
                    {
                        this.tableData = response.data.value;
                        this.loader = false;
                        this.urldata = "/merch/transfer-shipment-schedule/report-data-excel?&"+query+'&sent_commercial='+this.search_params.report_type;
                      setTimeout(function(){
	                  		$('html, body').animate({
			                    scrollTop: $("#shipmentSchedule").offset().top
			                }, 2000);
	                  	}, 400);

                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    console.log(error);
                    this.errors = true;
                });
            }

        },

        buyerFilter(){
            axios.post("/merch/transfer-shipment-schedule/buyer-fliter", this.search_params).then((response) => {
            this.brandsList = response.data.brands;
            this.stylesList = response.data.styles;
            this.ordersList = response.data.orders;
            this.poList = response.data.po_list;
            this.createdList = response.data.created_list;
                });
        },

        sendToCommercial(){
            let flag = 0;
            if(this.search_params.report_type === 1 && this.search_params.reason === null){
                flag = 1;
                $.notify('Reason field is required!', 'error');
            }
            if(flag === 0){
                axios.post('/merch/transfer-shipment-schedule/update-status',{po_data:this.tableData,search_data:this.search_params})
                .then(response => {
                    // console.log(response.data)
                    if(response.data.status === true)
                    {
                        this.tableData = [];
                        this.po_id = [];
                        this.dialogConfirm = false;
                        this.isCheckAll = false;
                        this.search_params = {
                            unit: [],
                            buyer: [],
                            brand: [],
                            style: [],
                            order: [],
                            po_no: [],
                            created_id:[],
                        };
                        this.searchOrder = "",
                        this.searchStyle = "",
                        this.searchBrand = "",
                        this.searchPO = "",
                        this.searchSalesContract = "";
                        $(".close").click();
                        location.reload();
                    }else{
                        this.errors = response.data.errors;
                        console.log(this.errors);
                        this.dialogConfirm = false;
                    }
                    if (response.data.status === true) {
                        $.notify(response.data.message, 'success');
                    } else {
                        const uniqueErrorMessages = new Set();

                        Object.values(response.data.errors).forEach(function (errorArray) {
                            errorArray.forEach(function (errorMsg) {
                                uniqueErrorMessages.add(errorMsg);
                            });
                        });

                        uniqueErrorMessages.forEach(function (uniqueErrorMsg) {
                            $.notify(uniqueErrorMsg, 'error');
                        });
                    }
                })
                .catch(error => {
                    console.log(error);
                    this.errors = true;
                });
            }
        },

    }
};
</script>

<style scoped>
.custom-table td{
    white-space:nowrap;
}
.modal-open .apps-modal .request-dialog {
    max-width: 100%;
    width: 100%;
    left: 0;
    top: 10px;
    border-radius: 15px;
}
tr>th:first-child,
tr>td:first-child {
    position: sticky !important;
    left: 0;
}

tr>td:first-child {
    background: white;
}

tr>th:first-child {
    background: #089eaf;
}
.high-index {
    z-index: 9999;
}
.high-index-1 {
    z-index: 99999;
}
.high-index-2 {
    z-index: 999999;
}
.high-index-3 {
    z-index: 9999999;
}
.custom-table th input {
    border: none !important;
}
input#carton_size::placeholder, input#carton_qty::placeholder {
    color: white;
}
div#comment_remarks {
    border: none;
}
div#splTrack-modal, div#requestModal {
    z-index: 999999999999;
}
</style>
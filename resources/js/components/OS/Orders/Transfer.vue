<template>
    <div>
        <div class="breadcrumbs ace-save-state  top-nav-btn top-nav-adjust" id="breadcrumbs">
            <router-link :to="{ name: 'os-order-list' }" tag="a" class="btn btn-sm btn-primary text-white"><i class="las la-list-ol"></i> Order List </router-link>
        </div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload report-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <!-- order transfer -->
            <div class="panel">
                <div class="panel-body pb-0">
                    <div class="filter-option">
                        <div class="row">
                            <!-- Left Side Start:: Search Input Fields -->
                            <div class="col-md-6 report-top-section pb-3">
                                <div class="row pr-3">
                                    <div class="col-md-2">
                                        <button class="btn btn-sm w-100p btn-outline-primary"
                                            :class="search_params.unit.length > 0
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
                                            <div class="row" style="padding-left: 30px"
                                                v-if="showAttributes.unit.show"
                                            >
                                                <div class="col p-0"
                                                    v-for="(
                                                        unit, key
                                                    ) in attributes.unitList"
                                                    :key="key"
                                                >
                                                    <div class="custom-control custom-checkbox custom-checkbox-color-check text-left"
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
                                    
                                    <div class="col-md-12 pt-4">
                                        <div class="form-group has-required has-float-label select-search-group high-index mb-1">
                                            <v-select
                                                v-model="search_params.buyer"
                                                :options="attributes.buyers"
                                                label="b_name"
                                                :reduce="(buyer) => buyer.b_id"
                                                placeholder="Choose Buyer..."
                                                @input="buyerFilter()" multiple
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
                                                            id="form-range"
                                                            class="date_type custom-control-input"
                                                            v-model="search_params.date_type"
                                                            value="range"
                                                            checked/>
                                                        <label
                                                            class="custom-control-label cursor-pointer"
                                                            for="form-range">
                                                            Range
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input
                                                            type="radio"
                                                            id="form-month"
                                                            class="date_type custom-control-input"
                                                            v-model="search_params.date_type"
                                                            value="month"
                                                        />
                                                        <label
                                                            class="custom-control-label cursor-pointer"
                                                            for="form-month"
                                                        >
                                                            Month
                                                        </label>
                                                    </div>
                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input
                                                            type="radio"
                                                            id="form-year"
                                                            class="date_type custom-control-input"
                                                            v-model="search_params.date_type"
                                                            value="year"
                                                        />
                                                        <label
                                                            class="custom-control-label cursor-pointer"
                                                            for="form-year"
                                                        >
                                                            Year
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="col-md-12 px-0">
                                                    <div class="form-group has-required has-float-label" v-if="search_params.date_type === 'month'">
                                                        <input type="month" id="month"
                                                            v-model="search_params.month"
                                                            placeholder="Enter month"
                                                            required="required"
                                                            autocomplete="off"
                                                            class="form-control"
                                                        />
                                                        <label for="month">Month</label>
                                                    </div>
                                                    <div class="form-group has-required has-float-label" v-if="search_params.date_type === 'year'">
                                                        <input type="year" id="year"
                                                            v-model="search_params.year"
                                                            placeholder="Enter year"
                                                            required="required"
                                                            autocomplete="off"
                                                            class="form-control"
                                                        />
                                                        <label for="year">Year</label>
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
                                                <div class="form-inline mb-3 mt-10">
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
                                                        placeholder="Choose report type...">
                                                    </v-select>
                                                    <label for="report_type">Generate Type </label>
                                                </div>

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
                                                :options="brandsList"
                                                label="br_name"
                                                :reduce="(brand) => brand.br_id"
                                                placeholder="Choose Brand..." multiple
                                            ></v-select>
                                            <label for="brand">Brand</label>
                                        </div>
                                        <!-- End :: Brand Select Box -->
                                    </div>
                                    
                                    <div class="col-md-12">
                                        <div class="form-group has-float-label select-search-group">
                                            <v-select
                                                @search="onSearchStyle"
                                                v-model="search_params.stl_id"
                                                :options="stylesList"
                                                label="stl_no"
                                                :reduce="(style) => style.mr_style_stl_id"
                                                placeholder="Choose Style...">
                                                <template slot="no-options">
                                                    Type to search Style No. ...
                                                </template>
                                            </v-select>
                                            <label for="style">Style</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group has-float-label select-search-group" >
                                            <v-select
                                                @search="onSearchOrder"
                                                v-model="search_params.orders"
                                                multiple
                                                :options="ordersList"
                                                label="order_code"
                                                :reduce="(order) => order.order_id"
                                                placeholder="Choose Order...">
                                                <template slot="no-options">
                                                    Type to search Order No. ...
                                                </template>
                                            </v-select>
                                            <label for="order">Order</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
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

                        <!-- <div class="row">
                            <div class="col">
                                <div class="form-group text-center pull-right">
                                    <button type="button"
                                        class="btn btn-success"
                                        @click="filter()">
                                        <i class="fa fa-search"></i> Generate
                                    </button>
                                </div>
                            </div>
                        </div> -->
                    </div>
                    
                </div>
            </div>
            <div id="shipmentSchedule">
                <div class="panel panel-info">
                    <div class="panel-body p-1" style="min-height:250px;" >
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
                        <div v-else class="row mx-1">
                            <div class="col-md-6 pb-3"></div>
                            <div class="col-md-6 pb-3 text-right"></div>
                            <div class="col-md-12 px-0">
                                <table class="table table-borderless mb-0"  style= "width:100%;">
                                    <tr v-if="search_params.report_type === 2">
                                        <td colspan="7"></td>
                                        <td>
                                            <div class="row">
                                                <div class="col-3"></div>
                                                <div class="col-3 pr-0">
                                                    <div class="form-group has-required has-float-label select-search-group high-index mb-1">
                                                        <v-select
                                                            :disabled="total_order_qty == 0"
                                                            v-model="search_params.os_unit"
                                                            :options="attributes.unit_select_list"
                                                            label="shortcode"
                                                            :reduce="(os_unit) => os_unit"
                                                            placeholder="GSL Unit..."
                                                        ></v-select>
                                                        <label for="os_unit">GSL Unit</label>
                                                    </div>
                                                </div>
                                                <div class="col-3 pr-0">
                                                    <div class="form-group has-required has-float-label select-search-group high-index mb-1">
                                                        <v-select
                                                            :disabled="total_order_qty == 0"
                                                            v-model="search_params.type"
                                                            :options="attributes.all_stage"
                                                            placeholder="Transfer Type..."
                                                        ></v-select>
                                                        <label for="transfer_type">Type</label>
                                                    </div>
                                                </div>
                                                <!-- <div class="col-3 pr-0">
                                                    <div class="form-group has-float-label has-required select-search-group capitalize">
                                                        <v-select
                                                            :disabled="total_order_qty == 0"
                                                            v-model="search_params.category"
                                                            :options="getCategory"
                                                            label="key"
                                                            :reduce="(category) => category.value"
                                                            placeholder="Choose report Category...">
                                                        </v-select>
                                                        <label for="category">Category </label>
                                                    </div>
                                                </div> -->
                                                <div class="col-3">
                                                    <button v-if="total_order_qty > 0" type="button" @click="dialogConfirm = true" class="btn btn-primary btn-sm" ><i class="ace-icon fa fa-share-square-o "></i> Send To Transfer</button>
                                                </div>
                                            </div>  
                                        </td>
                                    </tr>
                                </table>
                                <div class="table-responsive" style="max-height: calc(100vh - 190px)">
                                <table class="table table-bordered table-sm custom-table">
                                    <thead>
                                        <tr class="bg-primary sticky-top">
                                            <th class="capitalize cursor-pointer text-center bg-custom">
                                                <input v-if="search_params.report_type === 2" type="checkbox" id="check_all" v-model="isCheckAll" @click='checkAll($event)'>
                                            </th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">
                                                Order Unit <br>
                                                Prod Unit
                                            </th>
                                            <th class="capitalize cursor-pointer text-center bg-custom">
                                                buyer <br>
                                                Brand
                                            </th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">order no</th>
                                            <th class="capitalize cursor-pointer text-center bg-custom">
                                                Season <br>
                                                Product
                                            </th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">style no</th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">
                                                Order <br>
                                                Qty
                                            </th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">
                                                GSL <br>
                                                Qty
                                            </th>
                                            <th class="capitalize cursor-pointer text-center bg-custom">CM</th>
                                            <th class="capitalize cursor-pointer text-center bg-custom">GSL CM</th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">Delivery Date</th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">GSL Delivery Date</th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">Prod Month</th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">GSL Prod Month</th>
                                            
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">
                                                Order <br>
                                                FOB
                                            </th>
                                            <th nowrap class="capitalize cursor-pointer text-center bg-custom">Order PCD</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="!tableData.length">
                                            <tr><td colspan="15" class="text-center">No Records</td></tr>
                                        </template>
                                        <template v-if="tableData.length">
                                            <tr v-for="(item,i) in tableDataList" :key="i">
                                                <td class="text-center">
                                                    <input v-if="search_params.report_type === 2" type="checkbox" v-model="order_id" :id="'checkbox_'+i" :value="item.order_id" @change='updateCheckall($event, item.order_id)'>
                                                </td>
                                                <td class="text-center">
                                                    {{ attributes.unit_list[item.unit_id] || null }} <br>
                                                    {{ attributes.unit_list[item.prod_unit] || null }}
                                                </td>
                                                <td class="text-center">
                                                    {{ attributes.buyer_list[item.mr_buyer_b_id] || null }} <br>
                                                    {{ attributes.brand_list[item.mr_brand_br_id] || null }}
                                                </td>
                                                <td class="text-center">{{ item.order_code }}</td>
                                                <td class="text-center">
                                                    {{ item.season }} <br>
                                                    {{ item.product_type }}
                                                </td>
                                                <td class="text-center">
                                                    <div class="input-group" style="width: 200px;">
                                                      <span class="input-group-text">{{ item.style_unique }}</span>
                                                      <input type="text" v-model="item.style" :disabled="item.checked == '1' ? false : true" class="form-control" />
                                                    </div>
                                                    
                                                </td>
                                                <td class="text-center">{{ item.order_qty }}</td>
                                                <td class="text-center">
                                                    <a v-if="item.checked == '1'" class="text-primary" @click="onClickOrderSplit(item)">{{ item.os_order_qty }}</a>
                                                    <span v-else>-</span>
                                                </td>
                                                <td class="text-center">{{ item.order_cm }}</td>
                                                <td class="text-center" :class="parseFloat(item.cm) > parseFloat(item.max_cm)?'bg-warning':''">
                                                    <input type="number" v-model="item.cm" :disabled="item.checked == '1' ? false : true" class="form-control" style="width:80px;" />
                                                </td>
                                                <td nowrap class="text-center">{{ item.order_delivery_date }}</td>
                                                <td class="text-center">
                                                    <input type="date" v-model="item.odd" :disabled="item.checked == '1' ? false : true" class="form-control" />
                                                </td>
                                                <td nowrap class="text-center">{{ item.ord_month_year }}</td>
                                                <td class="text-center">
                                                    <input type="month" v-model="item.month_year" class="form-control" />
                                                </td>
                                                
                                                <td class="text-center">{{ item.order_fob }}</td>
                                                <td nowrap class="text-center">{{ item.pcd }}</td>
                                            </tr>
                                        </template>
                                    </tbody>
                                    <tfoot v-if="tableData.length">
                                        <tr class="tsticky-bottom">
                                            <td colspan="7"><h5 class="text-right">Total Order Qty</h5></td>
                                            <td><h5 class="text-right">{{ total_order_qty }}</h5></td>
                                            <td colspan="5"></td>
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
                                    <h5 class="delete_title font-weight-bold text-primary">Are you sure to transfer selected order to OS unit?</h5>
                                </div>
                                <div class="col-md-12 pt-3">
                                    <button text @click="dialogConfirm = false" class="btn btn-danger btn-sm text-white mr-5"><i class="fa fa-times-circle"></i> Cancel</button>
                                    <button text @click="sendToTransfer()" class="btn btn-primary btn-sm text-white"><i class="fa fa-check-circle"></i>Yes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- order split -->
            <div class="modal fade apps-modal apps-data-modal" id="orderClrModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content" style="height:auto;left:0%;width: 90%; border-radius: 10px;min-height: 400px;border:1px solid #ccc; box-shadow: 1px 1px 0px 0px #ccc;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-4">
                            <h4 class="font-weight-bold text-center"> Order Split - {{ order_clr.title }}</h4>
                            <hr>
                            <div class="item_section row">
                                <div class='col quick-bom-table table-custom-scrollbar' id="po-list-section">
                                    <div v-if="order_clr.loader" class="panel">
                                        <div class="panel-body">
                                            <div class="pageload report-section-fixed">
                                                <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                                            </div>
                                        </div>
                                    </div>
                                    <table v-else class="table table-bordered table-hover table-fixed modal-table" id="itemList">
                                        <thead>
                                            <tr class="sticky-top table-success">
                                                <th class="vertical-align" nowrap>Delivery Date</th>
                                                <th class="vertical-align" nowrap>Act PO No</th>
                                                <th class="vertical-align" nowrap>PO No</th>
                                                <th class="vertical-align" nowrap>Act Color Name</th>
                                                <th class="vertical-align" nowrap>GSL Color Name</th>
                                                <th class="vertical-align">Qty</th>
                                                <th class="vertical-align">Already<br>Transfer</th>
                                                <th class="vertical-align" nowrap>Available Qty</th>
                                                <th class="vertical-align" nowrap>Transfer Qty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="typeof order_clr.item.data !== 'undefined' && order_clr.item.data.length > 0">
                                                <tr v-for="clr in order_clr.item.data">
                                                    <td nowrap="">{{ clr.po_ex_fty }}</td>
                                                    <td nowrap="">{{ clr.act_po_no }}</td>
                                                    <td nowrap="">{{ clr.po_no }}</td>
                                                    <td nowrap="">{{ clr.act_clr_name }}</td>
                                                    <td>
                                                        <!-- <div class="form-group has-required has-float-label select-search-group high-index mb-1">
                                                            <v-select
                                                                :disabled="clr.max_transfer_qty == 0"
                                                                v-model="clr.clr_id"
                                                                :options="attributes.color_list"
                                                                placeholder="Select color..."
                                                                label="clr_name"
                                                                :reduce="(clr) => clr.clr_id"
                                                                @input="onColorSelect(clr, order_clr.item)"
                                                            ></v-select>
                                                            <label for="transfer_type">Color</label>
                                                        </div> -->
                                                        {{ clr.clr_id }}
                                                    </td>
                                                    <td>{{ clr.po_clr_qty }}</td>
                                                    <td>{{ clr.already_transfer }}</td>
                                                    <td>
                                                        <a class="text-success" @click="onColorSelect(clr, order_clr.item)">{{ clr.max_transfer_qty }}</a>
                                                    </td>
                                                    <td>
                                                        <input type="number" v-model="clr.clr_qty" @input="onChangeTransQty(order_clr.item)" :disabled="clr.max_transfer_qty > 0 && parseInt(clr.clr_id) > 0 ? false : true" class="form-control" />
                                                    </td>
                                                </tr>
                                                <tr class="tsticky-bottom">
                                                    <td colspan="5"><h4 class="text-center">Total</h4></td>
                                                    <td><h4>{{ order_clr.item.summary.clr_qty }}</h4></td>
                                                    <td><h4>{{ order_clr.item.summary.already_transfer }}</h4></td>
                                                    <td><h4></h4></td>
                                                    <td><h4>{{ order_clr.item.os_order_qty }}</h4></td>
                                                </tr>
                                            </template>
                                            <tr v-else>
                                                <td colspan="7" class="text-center">No PO found!</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <hr>
                            <div v-if="!order_clr.loader" class="row">
                                <div class="col">
                                    <div class="info-box1 has-float-text">

                                    </div>
                                </div>
                                <div class="col pl-0">
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success" @click="okModal"> <i class="fa fa-check"></i> OK &nbsp; </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import moment from 'moment'

export default {
    name: "OsOrderTransfer",
    components: {
        //
    },
    data() {
        return {
            base_url: window.location.origin,
            attributes:[],
            pageLoader: false,
            dialogConfirm: false,
            loader: false,
            isCheckAll: false,
            total_order_qty: 0,
            fields: {
                name:""
            },
            showAttributes: {
                unit: { show: true },
                buyer: { show: false },
            },
            search_params: {
                unit: [],
                buyer: [],
                brand: [],
                stl_id: '',
                order_id: '',
                orders:[],
                date_type: "range",
                month: "",
                year: "",
                from_date: "",
                to_date: "",
                os_unit: "",
                type: "",
                category: 1,
                report_type: 2,
            },
            getType: [
                { key: "Not Transfer", value: 2 },
                { key: "Already Transfer", value: 1 },
            ],
            getCategory: [
                { key: "Unofficial", value: 1 },
                { key: "Official", value: 2 },
            ],
            transferType: [
                { key: "C", value: 'C' },
                { key: "S", value: 'S' },
                { key: "W", value: 'W' },
                { key: "F", value: 'F' },
                // { key: "P", value: 'P' },
                // { key: "C2P", value: 'C2P' },
                { key: "C2P", value: 'C2P' },
                { key: "C2S", value: 'C2S' },
                { key: "F2P", value: 'F2P' },
            ],
            searchOrder:"",
            searchStyle:"",
            searchBrand:"",
            tableData: [],
            unitList: [],
            brandsList:[],
            stylesList:[],
            ordersList:[],
            order_id:[],
            selectedData:[],
            errors:{},
            order_clr: {
                loader: false,
                title: '',
                item: {}
            },
            loaderContent: '<div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>'
        };
    },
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
             (this.searchBrand && this.searchBrand.lenght != 0)) {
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
                    );
                });
            }
            return resultArray;
        },
    },
    methods: {
        loadAttributes() {
            this.pageLoader = true;
            axios.get(`/os-orders-transfer-attributes`, {
                params: this.$route.query
            })
            .then((response) => {
                if(response.data.type == 'success'){
                    this.attributes = response.data.values;
                    this.pageLoader = false;
                    if(this.attributes.tba_flag == 1) {
                        this.ordersList = this.attributes.getOrder;
                        this.search_params.orders = this.attributes.ordIds;
                        this.filter();
                    }
                }else{
                    $.notify(response.data.message, response.data.type);
                }
            })
            .catch((error) => {
                console.log(error);
            })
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
                    this.search_params.to_date = '';
                    $.notify(
                        "To date must be greater than or equal from date",
                        "error"
                    );
                }
            }
        },
        buyerFilter(){
            axios.get("/os-buyer-wise-brand-list", {
                params: { buyer: this.search_params.buyer }
            }).then((response) => {
                this.brandsList = response.data.brands;
            }).catch((error) => {
                console.error("Error fetching brands:", error);
            });
        },
        onSearchStyle(search, loading){
            if(search.length) {
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get(this.base_url+'/merch/search/buyer-style-info-list', {
                        params: {
                            search_text: search,
                            b_ids: this.search_params.buyer
                        }
                    })
                    .then(response => {
                        this.stylesList = response.data
                    })
                    .catch(error => {
                        console.log(error)
                        this.errors = true
                    })
                    .finally(() => {
                        loading(false);
                    })
                }, 1000);
            }
        },
        onSearchOrder(search, loading) {
            if (search.length) {
                search = search.trim()
                clearTimeout(this.delayTimeout);
                this.delayTimeout = setTimeout(() => {
                    loading(true);
                    axios.get('/merch/search/get-order-search', {
                        params: {
                          keyword: search
                        }
                    })
                    .then((response) => {
                        // console.log(response);
                        this.ordersList = response.data;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.errors = true;
                    })
                    .finally(() => {
                        loading(false);
                    });
                }, 1000);
            }
        },
        filter() {
            let flag = true;
            const query = $.param(this.search_params);
            if(this.search_params.buyer.length > 0)
            {
                // if(this.search_params.date_type === 'week')
                // {
                //     if(this.search_params.week)
                //     {
                //         flag = true;
                //     }else{
                //         $.notify('Enter week first!','error');
                //     }
                // }else{
                //     if(this.search_params.from_date && this.search_params.to_date)
                //     {
                //         flag = true;
                //     }else{
                //         $.notify('Enter from and to delivery date first','error');
                //     }
                // }
            }else{
                // $.notify('Select buyer first','error');
            }

            if(flag === true)
            {
                this.loader = true;
                this.tableData = [];
                this.isCheckAll = false;
                axios.post('/os-orders-filter',this.search_params)
                .then(response => {
                    if(response.data.type === 'success')
                    {
                        this.tableData = response.data.values;
                        this.loader = false;
                        // this.urldata = "/merch/transfer-shipment-schedule/report-data-excel?&"+query+'&sent_commercial='+this.search_params.report_type;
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
        checkAll(event) {
            const isChecked = event.target.checked;
            this.total_order_qty = 0;

            if (isChecked) {
                this.isCheckAll = true;
                this.order_id = [];
                this.selectedData = [];
                // console.log(this.tableDataList);
                this.tableDataList.forEach(item => {
                    item.checked = "1";
                    if (!this.order_id.includes(item.order_id)) {
                        this.order_id.push(item.order_id);
                    }
                    if (!this.selectedData.includes(item.order_id)) {
                        this.selectedData.push(item.order_id);
                    }
                    this.total_order_qty += parseInt(item.os_order_qty);
                });

            } else {
                this.isCheckAll = false;

                // Clear check boxes
                this.tableDataList.forEach(item => {
                    item.checked = "0";
                });

                if (this.searchOrder) {
                    const visibleOrderIds = this.tableDataList.map(item => item.order_id);
                    const remainingSelected = this.selectedData.filter(id => !visibleOrderIds.includes(id));

                    this.selectedData = remainingSelected;
                    this.order_id = remainingSelected;
                } else {
                    this.selectedData = [];
                    this.order_id = [];
                }

                this.total_order_qty = 0;
            }
        },
        updateCheckall(event, sPoId) {
            this.total_order_qty = 0;

            const isChecked = event.target.checked;
            const listA = this.tableDataList.map(item => item.order_id);

            if (isChecked) {
                if (this.order_id.length > 0) {
                    this.tableDataList.forEach(item => {
                        if (this.order_id.includes(item.order_id)) {
                            item.checked = "1";
                            this.total_order_qty += parseInt(item.os_order_qty);
                        } else {
                            item.checked = "0";
                        }
                    });
                }

                if (!this.selectedData.includes(sPoId)) {
                    this.selectedData.push(sPoId);
                }

            } else {
                // Uncheck item(s) matching the given sPoId
                this.tableDataList.forEach(item => {
                    if (item.order_id === sPoId) {
                        item.checked = "0";
                    }
                });

                this.selectedData = this.selectedData.filter(id => id !== sPoId);

                if (this.order_id.length > 0) {
                    this.tableDataList.forEach(item => {
                        if (this.order_id.includes(item.order_id) && item.checked === "1") {
                            this.total_order_qty += parseInt(item.os_order_qty);
                        }
                    });
                }
            }

            // Determine check-all status
            const allIncluded = listA.every(id => this.selectedData.includes(id));

            if (this.tableDataList.length === 0) {
                this.isCheckAll = false;
            } else if (this.searchOrder || this.searchBrand || this.searchStyle || this.searchPO || this.searchSalesContract) {
                this.isCheckAll = allIncluded;
            } else {
                this.isCheckAll = isChecked ? allIncluded : this.tableDataList.length === this.order_id.length;
            }
        },
        sendToTransfer(){
            let flag = 0;
            // if(this.search_params.report_type === 1 && this.search_params.reason === null){
            //     flag = 1;
            //     $.notify('Reason field is required!', 'error');
            // }
            if(this.search_params.type == '' || this.search_params.type == null){
                flag = 1;
                this.errors = { message: 'Type field is required!' };
            }
            if(this.search_params.category == '' || this.search_params.category == null){
                flag = 1;
                this.errors = { message: 'Category field is required!' };
            }
            if(this.search_params.os_unit == '' || this.search_params.os_unit == null){
                flag = 1;
                this.errors = { message: 'OS unit field is required!' };
            }
            const checkedRows = this.tableData.filter(row => row.checked == 1);
            if (checkedRows.length === 0) {
                flag = 1;
                this.errors = { message: 'Please select at least one row' };
            }

            // Define dynamic validation rules
            const validationRules = [
                {
                    field: 'cm',
                    isValid: val => val > 0,
                    message: 'CM must be greater than 0 for all selected rows.'
                },
                {
                    field: 'os_order_qty',
                    isValid: val => val > 0,
                    message: 'Order Qty must be greater than 0 for all selected rows.'
                },
                {
                    field: 'product_type',
                    isValid: val => val != null,
                    message: 'Product Type cannot be null for all selected rows.'
                },
                {
                    field: 'style',
                    isValid: val => val != null,
                    message: 'Style Name cannot be null for all selected rows.'
                },
                {
                    field: 'season',
                    isValid: val => val != null,
                    message: 'Season cannot be null for all selected rows.'
                }
            ];

            // Collect all validation errors
            const errors = validationRules.reduce((acc, rule) => {
                const invalid = checkedRows.some(row => !rule.isValid(row[rule.field]));
                if (invalid) acc.push(rule.message);
                return acc;
            }, []);

            // Handle errors
            if (errors.length > 0) {
                this.errors = errors;
                this.dialogConfirm = false;
                errors.forEach(msg => $.notify(msg, 'error'));
                return;
            }
            if(flag === 0){
                $('.app-loader').show();
                axios.post('/os-orders',{order_data:checkedRows,search_data:this.search_params})
                .then(response => {
                    // console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type == 'success')
                    {
                        this.uncheckAll();
                        this.filter();
                    }else{
                        this.errors = response.data.errors;
                        // console.log(this.errors);
                    }
                    $('.app-loader').hide();
                    this.dialogConfirm = false;
                })
                .catch(error => {
                    console.log(error);
                    this.errors = true;
                });
            }else{
                this.dialogConfirm = false;
                $.notify(this.errors.message, 'error');
            }
        },
        onClickOrderSplit(item) {
            $('#orderClrModal').modal('show');
            this.order_clr.loader = true;
            this.order_clr.title = item.order_code;
            if(item.data.length === 0){
                axios.post('/os-order-wise-transfer-color', { order_id: item.order_id, order_qty: item.order_qty, ex_factory: item.order_delivery_date })
                .then(response => {
                    if(response.data.type == 'success')
                    {
                        item.data = response.data.values.data;
                        item.summary = response.data.values.summary;
                        this.order_clr.item = item;
                        // this.onChangeTransQty(item);
                        this.order_clr.loader = false;
                    }else {
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch(error => {
                    console.log(error);
                    this.errors = true;
                });
            }else{
                this.order_clr.item = item;
                this.order_clr.loader = false;
            }
            
        },
        okModal() {
            $('#orderClrModal').modal('hide');
        },
        onColorSelect(clr, item) {
            if (clr.clr_id === null || clr.clr_id === 0) {
              clr.clr_qty = 0;
            } else {
              clr.clr_qty = clr.max_transfer_qty;
            }
            this.onChangeTransQty(item);
        },
        onChangeTransQty(clrData) {
          let total = 0;

          clrData.data.forEach(val => {
            let transferQty = Number(val.clr_qty) || 0;
            let maxTransferQty = Number(val.max_transfer_qty) || 0;

            if (transferQty > 0) {
              if (transferQty > maxTransferQty && maxTransferQty > 0) {
                transferQty = maxTransferQty;
                val.clr_qty = transferQty;
              }
              total += transferQty;
            }
          });

          clrData.os_order_qty = total;
          this.totalSelectedQty();
        },
        totalSelectedQty() {
          this.total_order_qty = this.tableDataList.reduce((sum, item) =>
            item.checked === "1" ? sum + (+item.os_order_qty || 0) : sum, 0);
        },
        uncheckAll() {
            this.isCheckAll = false;
            // Clear check boxes
            this.tableDataList.forEach(item => {
                item.checked = "0";
            });

            if (this.searchOrder) {
                const visibleOrderIds = this.tableDataList.map(item => item.order_id);
                const remainingSelected = this.selectedData.filter(id => !visibleOrderIds.includes(id));

                this.selectedData = remainingSelected;
                this.order_id = remainingSelected;
            } else {
                this.selectedData = [];
                this.order_id = [];
            }

            this.total_order_qty = 0;
        }
    }
};
</script>
<style>
ul.vs__dropdown-menu {
    z-index: 1111 !important;
}
</style>
<style scoped>
    ul.vs__dropdown-menu {
       z-index: 1111 !important;
    }
    .bg-custom {
        padding-left:5px;
        padding-right:5px;
        vertical-align: middle;
    }
    @media (max-width: 479px) {
        .right-modal-width {
            width: 93% !important;
        }
        div#breadcrumbs {
            margin-top: -20px !important;
        }
    }
    
</style>

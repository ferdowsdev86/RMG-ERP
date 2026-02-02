<template>
    <div>
        <div v-if="pageLoader" class="panel">
            <div class="panel-body">
                <div class="pageload repoallCheckedResetclosert-section-fixed">
                    <div class="animationLoading"><div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div></div>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="section-content">
                <div class="panel">
                    <div class="panel-headline top-nav-btn top-nav-adjust">
                        <a class="style-notice-main active text-center" style="flex-grow: 1; text-align: center; padding-right: 20px;">
                            <strong class="style-notice text-danger">
                            <i class="las la-quote-left"></i> New version released of <b>Booking</b>. If you want to get this version <a :href="url+'/merch/new-booking/create'" class="text-primary" style="text-decoration: underline;" >click here</a><i class="las la-quote-right"></i>
                            </strong>
                        </a>
                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Booking Manual Guideline"  class="booking-manual btn btn-sm btn-success text-white" @click="bookingManual"><i class="las la-laptop-code"></i> Booking Guideline</a>
                        <router-link :to="{ name: 'bookingList' }">
                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Booking List" class="btn btn-sm btn-primary text-white" ><i class="las la-list"></i> List</a>
                        </router-link>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-sm-2">
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.unit_id" :options="attributes.unit" label="hr_unit_short_name" :reduce="hr_unit_short_name=>hr_unit_short_name.hr_unit_id" placeholder="Choose Unit..." id="unit">
                                        <template slot="option.hr_unit_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.hr_unit_short_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="unit">Unit </label>
                                </div>
                            </div>

                            <div class='col-sm-2 p-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.buyer_id" :options="attributes.buyer" label="b_name" :reduce="b_name=>b_name.b_id" placeholder="Choose Buyer..." id="buyer">
                                        <template slot="option.b_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.b_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="buyer">Buyer </label>
                                </div>
                            </div>
                            <div class='col-sm-2 pr-0'>
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.supplier_id" multiple :options="attributes.supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" @input="changeSupplier()">
                                        <template slot="option.sup_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.sup_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="supplier">Costing Supplier</label>
                                </div>
                            </div>
                            <div class='col-sm-2 pr-0' v-if="fields.supplier_id">
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.booking_supplier_id" :options="attributes.booking_supplier" label="sup_name" :reduce="sup_name=>sup_name.sup_id" placeholder="Choose Supplier..." id="supplier" >
                                        <template slot="option.sup_id" slot-scope="option">
                                          <div style="display: flex; align-items: baseline">
                                            <p>{{ option.sup_name }}</p>
                                          </div>
                                        </template>
                                    </v-select>
                                    <label for="supplier">Booking Supplier </label>
                                </div>
                            </div>

                            <div class='col-sm-105 pr-0' v-if="bookingCatFlag">
                                <div class="form-group has-float-label has-required mb-0">
                                    <v-select v-model="fields.booking_category" :options="getBookingCategory" placeholder="Choose Booking category..." id="booking-category" @input="changeBookingCategory">

                                    </v-select>
                                    <label for="booking-category">Category </label>
                                </div>
                            </div>

                            <div class="col-sm-1">
                                <button type="button" class="btn btn-outline-success btn-md" @click="bookingFilter()"><i class="fa fa-search"></i> </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- search load modal -->
            <div class="modal right fade" id="right_modal_common" tabindex="-1" role="dialog" aria-labelledby="right_modal_common">
              <div class="modal-dialog modal-lg right-modal-width" role="document" style="width: 95% !important;">
                <div class="modal-content">
                    <div class="modal-header d-flex">
                            <div class="col-md-4 d-flex">
                                <a class="view prev_btn-job close" style="float:right !important;margin: 0 !important;padding: 0 !important;" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back to Report" @click="allCheckedReset">
                                <i class="las la-chevron-left"></i>
                                </a>
                                <h5 class="modal-title right-modal-title text-center capitalize" id="modal-title-common"> Choose Booking Item </h5>
                            </div>
                            <div class="col-4 p-0 text-center">
                                <ul class="color-bar1 m-0 p-0">
                                    <li><span class="color-label bg-warning"></span><span class="lib-label"> Sales Contract Missing </span></li>
                                    <li><span class="color-label bg-dark"></span><span class="lib-label"> Depends On Issue </span></li>

                                </ul>

                            </div>
                            <div class="col-md-4">
                                <div class="icon-input">
                                    <input class="form-control float-right" style="width: 250px" type="text" v-model="searchValue" placeholder="Search..." @input="allItemChecked"/>
                                    <i class="fa fa-search"></i>
                                </div>
                            </div>
                    </div>
                    <div class="modal-body" style="padding-top: 0;">
                        <div class="h-min-400">
                          <div class="modal-content-result" id="content-result-common">
                            <div v-if="itemLoading" class="animationLoading">
                                <div id="container-loader"><div id="one"></div><div id="two"></div><div id="three"></div></div><div id="four"></div><div id="five"></div><div id="six"></div>
                            </div>
                            <div v-else class="item_section">
                                <div class="panel">
                                    <div class="panel-body pl-0 pr-0">
                                        <table class="table table-borderless "  style= "width:100%;">
                                        <tr>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="orderSearch" type="text" class="text form-control " placeholder="Order" v-model="searchOrder" @input="allItemChecked" autocomplete="off">
                                                <label for="orderSearch" >Order: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchDeliveryDate" type="text" class="text form-control " placeholder="Delivery Date" v-model="searchDeliveryDate" @input="allItemChecked" >
                                                <label for="searchDeliveryDate" >Delivery Date: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchStyle" type="text" class="text form-control " placeholder="Style" v-model="searchStyle" @input="allItemChecked" autocomplete="off">
                                                <label for="searchStyle" >Style: </label>
                                            </div>
                                            </td>

                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="seasonSearch" type="text" class="text form-control" placeholder="Season" v-model="searchSeason" @input="allItemChecked" autocomplete="off">
                                                <label for="seasonSearch" >Season: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchItem" type="text" class="text form-control" placeholder="Item" v-model="searchItem" @input="allItemChecked" autocomplete="off">
                                                <label for="searchItem" >Item: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchArticle" type="text" class="text form-control" placeholder="Article" v-model="searchArticle" @input="allItemChecked" autocomplete="off">
                                                <label for="searchArticle" >Article: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchSalesContract" type="text" class="text form-control" placeholder="Sales Contract" v-model="searchSalesContract" @input="allItemChecked" autocomplete="off">
                                                <label for="searchSalesContract" >Sales Contract: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <div class="form-group has-float-label select-search-group " style="margin-bottom:0 !important;">
                                                <input id="searchOrderType" type="text" class="text form-control" placeholder="Order Type" v-model="searchOrderType" @input="allItemChecked" autocomplete="off">
                                                <label for="searchOrderType" >Order Type: </label>
                                            </div>
                                            </td>
                                            <td>
                                            <!-- <div class="form-group has-float-label select-search-group" style="margin-bottom:0 !important;">
                                                <button type="button" class="btn btn-primary" id="searchFilter"><i class="fa fa-search"></i></button>
                                            </div> -->
                                            </td>
                                        </tr>
                                        </table>
                                        <div class="table-responsive"  style="max-height: calc(100vh - 190px)">
                                        <table class="table table-bordered table-fixed table-head table-quick" id="itemList" style= "width:100%">
                                            <thead>
                                                <tr class="text-center sticky-top active">
                                                    <th style= " width:2% !important">
                                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox" >
                                                            <input type="checkbox" class="custom-control-input" :id="'itemAll'" v-model="fields.all_checked" @input="allChecked()">
                                                            <label class="custom-control-label control-labelbox" :for="'itemAll'" ></label>
                                                        </div>
                                                   </th>
                                                    <th class="vertical-align" style= " width:6% !important">Order No </th>
                                                    <th class="vertical-align" style= " width:6% !important">Order Delivery</th>
                                                    <th class="vertical-align" style= " width:6% !important">Style</th>
                                                    <th class="vertical-align" style= " width:6% !important">Mill</th>
                                                    <th class="vertical-align" style= " width:6% !important">Season </th>
                                                    <th class="vertical-align" style= " width:6% !important">Item </th>
                                                    <!-- <th class="vertical-align" style= " width:6% !important">Item Description </th> -->
                                                    <th class="vertical-align" style= " width:6% !important">Supplier</th>
                                                    <th class="vertical-align" style= " width:6% !important">Article</th>
                                                    <!-- <th class="vertical-align">Color</th> -->
                                                    <th class="vertical-align" style= " width:6% !important">Depends On</th>
                                                    <th class="vertical-align" style= " width:6% !important">Unit Cons.</th>
                                                    <th class="vertical-align" style= " width:6% !important">UOM</th>
                                                    <th class="vertical-align" style= " width:6% !important">Garment Qty</th>
                                                    <th class="vertical-align" style= " width:6% !important">Required Qty</th>
                                                    <th class="vertical-align" style= " width:6% !important">Sales Contract</th>
                                                    <th class="vertical-align" style= " width:6% !important">Order Type</th>
                                                    <!-- <th class="vertical-align">Currency</th> -->
                                                    <th class="vertical-align" style= " width:6% !important">Unit Price</th>

                                                </tr>
                                            </thead>

                                            <tbody class="xyz-body">
                                                <tr v-for="(item, f) in orderList" :key="f" class="">
                                                    <td class="text-center">
                                                        <template v-if="item.item_name === 'Thread' || item.item_name === 'Zipper' || item.item_name === 'Hidden Zipper' || item.item_name === 'Drawcord' || item.item_name === 'D-CORE'">
                                                            <div v-if="item.item_name === 'Thread' || item.item_name === 'D-CORE'" class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                <input :disabled="parseInt(item.depends_on) === 0" type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked" @change="itemOnChange(item, $event)">
                                                                <label class="custom-control-label control-labelbox" :class="parseInt(item.depends_on) === 0 ? 'disable-color' : ''" :for="'item-'+item.id"></label>
                                                            </div>
                                                            <div v-if="item.item_name === 'Zipper' || item.item_name === 'Hidden Zipper' || item.item_name === 'Drawcord'" class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                <input :disabled="(parseInt(item.depends_on) === 2 || parseInt(item.depends_on) === 3)? false : true" type="checkbox"  class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked" @change="itemOnChange(item, $event)">
                                                                <label class="custom-control-label control-labelbox" :class="parseInt(item.depends_on) === 2 || parseInt(item.depends_on) === 3  ? '' : 'disable-color'" :for="'item-'+item.id"></label>
                                                            </div>
                                                        </template>
                                                        <template v-else>
                                                            <div class="custom-control custom-checkbox custom-control-inline move-checkbox">
                                                                <input type="checkbox" class="custom-control-input" :id="'item-'+item.id" v-model="selectedItems" :value="item" @input="allItemChecked" @change="itemOnChange(item, $event)">
                                                                <label class="custom-control-label control-labelbox" :for="'item-'+item.id"></label>
                                                            </div>
                                                        </template>

                                                    </td>
                                                    <td> {{ item.order_code }} </td>
                                                    <td> {{ item.order_delivery_date }} </td>
                                                    <td> {{ item.stl_no }} </td>
                                                    <td> {{ item.mill }} </td>
                                                    <td> {{ item.season_name }} </td>
                                                    <td> {{ item.item_name }}</td>
                                                    <!-- <td>
                                                        {{ item .item_description }}
                                                        <br>
                                                        {{ item.composition }}, {{ item.construction }}
                                                    </td> -->
                                                    <td> {{ item.supplier_name }} </td>
                                                    <td> {{ item.article_name }}</td>
                                                    <td class="text-center">
                                                        <span v-if="parseInt(item.depends_on) === 0">None</span>
                                                         <span v-if="parseInt(item.depends_on) === 1">Color</span>
                                                         <span v-if="parseInt(item.depends_on) === 2">Size</span>
                                                         <span v-if="parseInt(item.depends_on) === 3">Color & Size</span>
                                                        <span v-if="parseInt(item.depends_on) === 4">Country</span>
                                                        <span v-if="parseInt(item.depends_on) === 5">PO</span>
                                                        <span v-if="parseInt(item.depends_on) === 6">Waist</span>
                                                    </td>
                                                    <!-- <td> {{ item.color_name }}</td> -->
                                                    <td> {{ item.unit_consumption }}</td>
                                                    <td> {{ item.uom }}</td>
                                                    <td> {{ item.garments_qty }} </td>
                                                    <td> {{ item.precost_req_qty }}</td>
                                                    <td> {{ item.lc_contract_no}}</td>
                                                    <td> {{ item.order_type_data}}</td>
                                                    <td> {{ item.precost_unit_price }}</td>

                                                </tr>
                                                <tr v-if="orderList.length === 0" >
                                                    <td colspan="14"> <h4 class="text-center"> No item found! </h4></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div v-if="zipperLibraryType">
                            <button type="button" class="btn btn-outline-warning btn-sm" @click="showSelectedOrderPoList()"><i class="fa fa-th-list"></i>Select PO</button>
                        </div>
                        <div>
                            <div class="form-group has-float-label mb-0" v-if="libraryType">
                                <label>Form Type</label>
                                <div class="custom-section">
                                    <input type="radio" name="library_type" v-model="fields.library_type" value="1"/> Library Wise
                                    <input type="radio" name="library_type" class="ml-3" v-model="fields.library_type" value="2"/> Manual
                                    <input type="radio" name="library_type" class="ml-3" v-model="fields.library_type" value="3"/> IE Library
                                </div>
                            </div>
                            <div class="form-group has-float-label mb-0" v-if="zipperLibraryType">
                                <label>Form Type</label>
                                <div class="custom-section">
                                    <input type="radio" name="library_type" v-model="fields.library_type" value="1"/> PO Wise
                                    <input type="radio" name="library_type" class="ml-3" v-model="fields.library_type" value="2"/> All
                                </div>
                            </div>
                        </div>
                        <div style="display: flex; justify-content: center;">
                            <div class="info-box1 has-float-text">
                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Garments Qty"  class="number fwb">{{ check_garment_qty }}</a>
                                <p><b>Garments Qty</b></p>
                            </div>
                        </div>
                        <div style="display: flex; justify-content: center;">
                            <div class="info-box1 has-float-text">
                                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Require Qty"  class="number fwb">{{ parseFloat(check_req_qty).toFixed(2) }}</a>
                                <p><b>Require Qty</b></p>
                            </div>
                        </div>
                        <div class="inner_buttons">
                            <button class=" btn btn-sm btn-outline-success confirm-disbursed mr-2" id="modal_data" type="submit" tabindex="0" @click="selectedOk">
                            <i class="las la-check"></i> Done
                            </button>
                            <a class=" prev_btn btn btn-outline-danger btn-sm" data-toggle="tooltip" data-dismiss="modal" @click="allCheckedReset"><i class="las la-times"></i> Cancel </a>

                        </div>
                    </div>
                </div>
              </div>
            </div>

            <div v-if="bookingGreigeFlag">
                <bookingGreige :getdata="getdata" :summary="summary" :fields="fields"></bookingGreige>
            </div>
            <div v-else>
                <!-- Booking details -->
                <div class="load-costing">
                    <div class="page-content content-show table-section-content">
                        <div v-if="Object.keys(singleBom).length && (singleBom[0].item_name === 'Thread' || singleBom[0].item_name === 'D-CORE')">
                            <div class="panel panel-info border-panel">
                                <div class="panel-heading d-flex justify-content-between">
                                    <h4>Order Booking For</h4>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-outline-success" @click="openChildStock">Available Stock</button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" @click="fetchThreadLibraryData"><i v-if="btnReloader" class="fa fa-spinner fa-spin"></i><i v-else class="fa fa-refresh"></i>Refresh Library</button>
                                    </div>
                                </div>
                                <div class="panel-body">
                                    <ThreadComponent v-if="parseInt(fields.library_type) == 1" :singleBoms="singleBom" :shades="shades" :thread_brands="thread_brands"
                                                     :fields="fields" @submitForm="submitFormData" ref="threadCild"/>
                                    <ThreadComponentManual v-else-if="parseInt(fields.library_type) == 2" :singleBoms="singleBom" :shades="shades" :texes="texes" :thread_brands="thread_brands"
                                                     :fields="fields" @submitForm="submitFormData"/>
                                    <ThreadComponentIELibrary v-else :singleBoms="singleBom" :shades="shades" :texes="texes" :thread_brands="thread_brands"
                                                     :fields="fields" @submitForm="submitFormData"/>
                                </div>
                            </div>
                        </div>
                        <div v-else-if="Object.keys(singleBom).length && (singleBom[0].item_name === 'Zipper' || singleBom[0].item_name === 'Hidden Zipper'|| singleBom[0].item_name === 'Drawcord')">
                            <div class="panel panel-info border-panel">
                                <div class="panel-heading">Order Booking For</div>
                                <div class="panel-body">
                                    <ZipperComponent :singleBoms="singleBom" :tapes="tapes" :fields="fields"
                                                     :uom="attributes.uom" :article_measurements="article_measurements"
                                                     @submitForm="submitFormData"/>
                                </div>
                            </div>
                        </div>
                        <div v-else>
                            <bookingDetails v-if="dataLoading" :getdata="getdata" :summary="summary" :articles="articles" :fields="fields" :suppliers="attributes.supplier" :colors="colors"></bookingDetails>
                        </div>

                    </div>
                </div>
            </div>
            <!-- breakdown modal -->

            <div class="modal fade apps-modal" id="bomModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
                <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 95%;width: 100%;left: 180px;top: 10px;border-radius: 15px;">
                    <div class="modal-content" style="height:auto;width: 75%;left: 12%; background: #fff;box-shadow: rgb(71 70 70) 0px 0px 5px 2px;border-radius: 10px;min-height: 400px;">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
                        <div class="content-area p-4">
                            <h4 class="font-weight-bold text-center"> {{ singleBom.item_name }}</h4>
                            <hr>
                            <div class="item_section quick-bom-table">
                                <!-- thread  -->
                                <div v-if="singleBom.item_name === 'Thread'">

                                    <table class="table table-bordered table-fixed table-head table-quick" id="itemList">
                                        <thead>
                                            <tr class="text-center active">
                                                <!-- <th class="vertical-align">SL</th> -->
                                                <th class="vertical-align" width="15%">Tex Name</th>
                                                <th class="vertical-align" width="10%">Tex <br>Length</th>
                                                <th class="vertical-align" width="10%">Unit <br>Consumption</th>
                                                <th class="vertical-align" width="10%">Booking <br>Consumption</th>
                                                <th class="vertical-align" width="5%">Unit Price</th>
                                                <th class="vertical-align" width="10%">Booking Price</th>
                                                <th class="vertical-align" width="5%">Difference</th> <!-- Unit Price - Booking Price -->
                                                <th class="vertical-align" width="5%">UOM</th>
                                                <th class="vertical-align" width="10%">Cone Qty</th>
                                                <th width="10%" class="vertical-align">Booking Qty</th>
                                                <th width="10%" class="vertical-align">Total Value</th> <!-- Booking Price * Booking Qty -->
                                            </tr>

                                        </thead>
                                        <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
                                            <tr class="sticky-heading">
                                                <td colspan="6"><b>{{ orderDeta.orderBom.order_code }}</b></td>
                                                <td colspan="6" class="text-right">
                                                <b style="float:left;">Total Order Price: {{ parseFloat(orderDeta.orderBom.total_price).toFixed(4) }}</b>
                                                <b style="float:right;">Total Booking Price: {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4) }}</b>
                                                </td>
                                            </tr>
                                            <template v-for="(d,ck) in orderDeta.orderPo">
                                                <tr class="active">
                                                    <td colspan="2">{{ d.color_name }}</td>
                                                    <td colspan="2">
                                                        <v-select v-model="d.shade_id" :options="shades" label="shade_name" :reduce="shade => shade.id" placeholder="Choose Shade..." :id="`item-thread-shade-${k}`">

                                                        </v-select>
                                                    </td>
                                                    <td colspan="3">
                                                        <v-select v-model="d.brand" :options="getThreadBrand" placeholder="Choose..." id="item-thread-brand">
                                                        </v-select>
                                                    </td>
                                                    <td colspan="4"></td>
                                                </tr>
                                                <template v-for="(tex, k) in d.texCount">
                                                    <!-- <threadTex :color="d" :texd="tex" :uom="singleBom.uom"></threadTex> -->
                                                    <tr>
                                                        <td> {{ tex.tex_name }} </td>
                                                        <td class="text-center"> {{ tex.length }} </td>

                                                        <td class="text-right">{{ parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty) }}</td>
                                                        <td>
                                                            <input type="text" step="any" class="form-control cursor-pointer text-right" v-model="tex.unit_consumption" @input="threadUnitConsumption(tex, d.qty,orderDeta,singleBom)">
                                                        </td>
                                                        <td class="text-right">{{ singleBom.precost_unit_price }}</td>
                                                        <td>
                                                            <input type="text" step="any" class="form-control cursor-pointer text-right" v-model="tex.booking_price" @input="threadPriceDifference(tex,singleBom.precost_unit_price,orderDeta,singleBom)">
                                                        </td>
                                                        <td class="text-right">{{ tex.price_difference }}</td>
                                                        <td class="text-center">{{ singleBom.uom }}</td>

                                                        <td class="text-center"> {{ tex.req_qty }} </td>
                                                        <td>
                                                            <input type="text" step="any" class="form-control cursor-pointer text-center" v-model="tex.booking_qty" @input="threadTotalValue(tex,orderDeta,singleBom)">
                                                        </td>
                                                        <td class="text-right">{{ tex.total_value }}</td>
                                                    </tr>
                                                </template>

                                            </template>
                                            <tr>
                                                <td colspan="9" class="text-right"><b>Total</b></td>
                                                <td class="text-center"><b>{{ parseFloat(orderDeta.orderBom.total_booking_qty).toFixed(4) }}</b></td>
                                                <td class="text-right"><b>{{ parseFloat(orderDeta.orderBom.total_booking_value).toFixed(4) }}</b></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-else>
                                    <div v-if="singleBom.depends_on === '1' || singleBom.depends_on === '2' || singleBom.depends_on === '0' || singleBom.depends_on === ''">
                                        <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                            <thead>
                                                <tr class="text-center active">
                                                    <th class="vertical-align">SL</th>
                                                    <!-- <th class="vertical-align">Order No </th> -->
                                                    <th class="vertical-align">Description </th>
                                                    <th class="vertical-align">Unit Consumption</th>
                                                    <th class="vertical-align">UOM</th>
                                                    <th class="vertical-align">Color </th>
                                                    <th class="vertical-align">Size </th>
                                                    <th class="vertical-align">Garment Qty </th>
                                                    <th class="vertical-align">Require Qty</th>
                                                    <th width="180" class="vertical-align">Booking Qty</th>
                                                    <th class="vertical-align" v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'" width="80">Measurements</th>
                                                </tr>

                                            </thead>

                                            <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
                                                <tr>
                                                    <td colspan="10">{{ orderDeta.orderBom.order_code }}</td>
                                                </tr>
                                                <template v-if="orderDeta.orderBom.depends_on === '0' || orderDeta.orderBom.depends_on === ''">

                                                    <tr>
                                                        <td>{{k+1}}</td>

                                                        <td>
                                                            {{ orderDeta.orderBom.item_description }}
                                                            <br>
                                                            {{ orderDeta.orderBom.composition }}, {{ orderDeta.orderBom.construction }}
                                                        </td>
                                                        <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                                        <td>{{ orderDeta.orderBom.uom }}</td>

                                                        <td> - </td>
                                                        <td> - </td>
                                                        <td> {{ orderDeta.orderBom.garments_qty }}  </td>
                                                        <td> {{ orderDeta.orderBom.precost_req_qty }}  </td>
                                                        <td>
                                                            <input type="number" step="any" class="form-control cursor-pointer" v-model="orderDeta.orderBom.booking_qty">
                                                        </td>
                                                        <td v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'">
                                                            <input type="text" step="any" class="form-control cursor-pointer" @input="singleDetailChange()"  >
                                                        </td>
                                                    </tr>
                                                </template>

                                                <template v-if="orderDeta.orderBom.depends_on === '1'" v-for="(data,k) in orderDeta.orderPo">

                                                    <tr>
                                                        <td>{{k+1}}</td>

                                                        <td>
                                                            {{ orderDeta.orderBom.item_description }}
                                                            <br>
                                                            {{ orderDeta.orderBom.composition }}, {{ orderDeta.orderBom.construction }}
                                                        </td>
                                                        <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                                        <td>{{ orderDeta.orderBom.uom }}</td>

                                                        <td> {{ data.color_name }} </td>
                                                        <td> - </td>
                                                        <td> {{ data.qty }} </td>
                                                        <td> {{ data.req_qty }} </td>
                                                        <td>
                                                            <input type="number" step="any" class="form-control cursor-pointer" v-model="data.booking_qty">
                                                        </td>
                                                        <td v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'">
                                                            <input type="text" step="any" class="form-control cursor-pointer" @input="singleDetailChange()">
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template v-if="orderDeta.orderBom.depends_on === '2'" v-for="(data, k) in orderDeta.poSize">
                                                    <tr>
                                                        <td>{{k+1}}</td>

                                                        <td>
                                                            {{ orderDeta.orderBom.item_description }}
                                                            <br>
                                                            {{ orderDeta.orderBom.composition }}, {{ orderDeta.orderBom.construction }}
                                                        </td>
                                                        <td> {{ orderDeta.orderBom.unit_consumption }}</td>
                                                        <td>{{ orderDeta.orderBom.uom }}</td>

                                                        <td> - </td>
                                                        <td> {{ data.size_name }} </td>
                                                        <td> {{ data.qty }} </td>
                                                        <td> {{ data.req_qty }} </td>
                                                        <td>
                                                            <input type="number" step="any" class="form-control cursor-pointer" v-model="data.booking_qty">
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div v-if="singleBom.depends_on === '3'">
                                          <table class="table table-bordered table-hover table-fixed table-head table-quick" id="itemList">
                                            <thead>
                                                <tr class="text-center active">
                                                    <th class="vertical-align">SL</th>
                                                    <!-- <th class="vertical-align">Order No </th> -->
                                                    <th class="vertical-align">Description </th>
                                                    <th class="vertical-align">Unit <br>Consumption</th>
                                                    <th class="vertical-align">Booking <br>Consumption</th>
                                                    <th class="vertical-align">Unit Price</th>
                                                    <th class="vertical-align">Booking Price</th>
                                                    <th class="vertical-align">UOM</th>
                                                    <th class="vertical-align">Color </th>
                                                    <th class="vertical-align">Size </th>
                                                    <th class="vertical-align">Garment Qty </th>
                                                    <th class="vertical-align">Require Qty</th>
                                                    <th width="100" class="vertical-align">Booking Qty</th>
                                                    <th class="vertical-align" v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'" width="80">Measurements</th>
                                                    <th class="vertical-align">Total Value</th>
                                                </tr>

                                            </thead>

                                            <tbody class="xyz-body" v-for="(orderDeta, k) in singleBom.orderDetails">
                                                <tr class="sticky-heading">
                                                    <td colspan="8"><b>{{ orderDeta.orderBom.order_code }}</b></td>
                                                    <td colspan="6" class="text-right">
                                                    <b style="float:left;">Total Order Price: {{ parseFloat(orderDeta.orderBom.total_price).toFixed(4) }}</b>
                                                    <b style="float:right;">Total Booking Price: {{ parseFloat(orderDeta.orderBom.total_booking_price).toFixed(4) }}</b>
                                                    </td>
                                                </tr>

                                                <template v-for="(d,ck) in orderDeta.orderPo">
                                                    <template v-for="(data, k) in orderDeta.poSize">
                                                        <tr>
                                                            <td>{{k+1}}</td>

                                                            <td>
                                                                {{ orderDeta.orderBom.item_description }}
                                                                <br>
                                                                {{ orderDeta.orderBom.composition }}, {{ orderDeta.orderBom.construction }}
                                                            </td>
                                                           <td class="text-right">{{ parseFloat(singleBom.consumption) + parseFloat(singleBom.extra_qty) }}</td>
                                                            <td>
                                                                <input type="text" step="any" class="form-control cursor-pointer text-right" v-model="data.unit_consumption" @input="zipperUnitConsumption(data,data.qty,orderDeta,singleBom)">
                                                            </td>
                                                            <td class="text-right">{{ singleBom.precost_unit_price }}</td>
                                                            <td>
                                                                <input type="text" step="any" class="form-control cursor-pointer text-right" v-model="data.booking_price" @input="zipperPriceOverflowCheck(data,orderDeta,singleBom)">
                                                            </td>
                                                            <td>{{ orderDeta.orderBom.uom }}</td>

                                                            <td> {{ d.color_name }} </td>
                                                            <td> {{ data.size_name }} </td>

                                                            <td> {{ data.qty }} </td>

                                                            <td> {{ data.req_qty }} </td>
                                                            <td>
                                                                <input type="number" step="any" class="form-control cursor-pointer" v-model="data.booking_qty"  @input="zipperTotalValue(data,orderDeta,singleBom,2)">

                                                            </td>
                                                            <td v-if="singleBom.item_name === 'Zipper' || singleBom.item_name === 'Hidden Zipper'">
                                                                <input type="text" step="any" class="form-control cursor-pointer" v-model="data.size_length" >
                                                            </td>
                                                            <td class="text-right">{{ data.total_value }}</td>
                                                        </tr>
                                                    </template>
                                                </template>
                                                <tr>
                                                    <td colspan="11" class="text-right"><b>Total</b></td>
                                                    <td class="text-center"><b>{{ parseFloat(orderDeta.orderBom.total_booking_qty).toFixed(4) }}</b></td>
                                                    <td></td>
                                                    <td class="text-right"><b>{{ parseFloat(orderDeta.orderBom.total_booking_value).toFixed(4) }}</b></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group has-float-label">
                                        <textarea v-model="singleBom.item_description" id="item_description" class="form-control" cols="30" rows="3"></textarea>
                                        <label for="item_description">Description</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-8"></div>
                                <div class="col-sm-2">
                                    <div style="display: flex; justify-content: center;">
                                        <div class="info-box1" v-if="singleBom.item_name !== 'Thread'">
                                            <!-- <p>Total Price</p>  -->
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Quantity" class="number">
                                                {{ singleBom.booking_qty }}
                                            </a>
                                        </div>
                                        <div class="info-box1" v-if="singleBom.item_name !== 'Thread'">
                                            <!-- <p>Total Price</p>  -->
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Value" class="number">
                                                {{ singleBom.total_value }}
                                            </a>
                                        </div>
                                        <div class="info-box1" v-if="singleBom.item_name === 'Thread'">
                                            <!-- <p>Total Price</p>  -->
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Quantity" class="number">
                                                {{ singleBom.total_booking_qty }}
                                            </a>
                                        </div>
                                        <div class="info-box1" v-if="singleBom.item_name === 'Thread'">
                                            <!-- <p>Total Price</p>  -->
                                            <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Total Booking Value" class="number">
                                                {{ singleBom.total_booking_value }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="submit-invoice invoice-save-btn pull-right">
                                        <button type="button" class="btn btn-outline-success" @click="seletedDetailsOk"> <i class="fa fa-check"></i> OK &nbsp; </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- guideline modal -->
            <div class="modal right fade" id="right_modal_item" tabindex="-1" role="dialog" aria-labelledby="right_modal_item">
              <div class="modal-dialog modal-lg right-modal-width" role="document" > 
                <div class="modal-content">
                  <div class="modal-header">
                    <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                      <i class="las la-chevron-left"></i>
                    </a>
                    <h5 class="modal-title right-modal-title text-center" id="modal-title-right"> &nbsp;Booking Manual Guideline </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <div class="modal-content-result" id="content-result">
                        <iframe src="/assets/files/manual/booking.pdf" width="100%" height="100%" style="height: calc(98vh);"></iframe>
                    </div>

                  </div>
                  
                </div>
              </div>
            </div>

            <div id="splTrack-modal" v-if="poModal" tabindex="-1" role="dialog" aria-labelledby="sizeLabel" class="modal fade show" style="display: block;padding-left: 0px;background: rgba(0, 0, 0, 0.5);overflow: scroll;" aria-modal="true">
                <div role="document" class="modal-dialog modal-lg" style="top: 70px;left: 0%;width: 95% !important;height: 600px;margin: 0 auto;">
                    <div class="modal-content">
                        <div class="modal-header d-flex justify-content-between" style="position: static !important;">
                            <h4 class="modal-title text-primary">PO Information</h4>

                            <div>
                                <button type="button" class="btn btn-danger btn-sm text-white mr-2" @click="poModal = false">
                                    <i class="fa fa-times-circle"></i> Close
                                </button>
                                <button type="button" class="btn btn-primary btn-sm text-white" @click="confirmSelectedPO()">
                                    <i class="fa fa-check-circle"></i> Confirm
                                </button>
                            </div>
                        </div>
                        <div class="modal-body mt-2">
                            <table class="table table-bordered table-sm w-100">
                                <thead>
                                    <tr class="text-center bg-primary text-white">
                                        <th>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" @change="checkAllOrderPo()" v-model="checkAllPo" id="checkedAll">
                                                <label class="form-check-label" for="checkedAll"> </label>
                                            </div>
                                        </th>
                                        <th>SL</th>
                                        <th>PO No</th>
                                        <th>Country</th>
                                        <th>Color</th>
                                        <th>PO Qty</th>
                                        <th>PO Ex-Fty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="tableLoader"><tr><td class="text-center" colspan="7"><i class="fa fa-spinner fa-spin fa-2x"></i></td></tr></template>
                                    <template v-else>
                                        <template v-for="(ord,i) in Object.values(order_po_list)">
                                            <tr class="table-success" :key="i">
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" @change="checkOrderPo(ord)" v-model="ord.checked" id="checkAll">
                                                        <label class="form-check-label" for="checkAll"> </label>
                                                    </div>
                                                </td>
                                                <td colspan="6">{{ ord.order_code }}</td>
                                            </tr>
                                            <tr v-for="(po,j) in ord.po_list" :key="`${i+'_'+j}`" class="text-center">
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" v-model="po.checked" :id="`po_${i+'_'+j}`">
                                                        <label class="form-check-label" :for="`po_${i+'_'+j}`"></label>
                                                    </div>
                                                </td>
                                                <td>{{ j+1 }}</td>
                                                <td>{{ po.po_no }}</td>
                                                <td>{{ po.cnt_name }}</td>
                                                <td>{{ po.clr_name }}</td>
                                                <td>{{ po.po_qty }}</td>
                                                <td>{{ po.po_ex_fty }}</td>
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
</template>
<script>
    import moment from 'moment'
    import bookingGreige from './BookingGreige.vue';
    import ThreadComponent from './ThreadComponent.vue';
    import ThreadComponentManual from './ThreadComponentManual.vue';
    import ThreadComponentIELibrary from './ThreadComponentIELibrary.vue';
    import bookingDetails from './BookingDetails.vue';
    import ZipperComponent from './ZipperComponent.vue';
import { map } from 'jquery';

    export default {
        name: "Booking-Create",
        components: {
            bookingGreige,ThreadComponent,ThreadComponentManual, bookingDetails,ZipperComponent,ThreadComponentIELibrary
        },
        // props:['attributes'],
        data() {
            return {
                url: window.location.origin,
                attributes:[],
                pageLoader: false,
                dataLoading: false,
                itemLoading: false,
                libraryType: false,
                btnReloader:false,
                tableLoader:false,
                poModal:false,
                zipperLibraryType:false,
                order_po_list:[],
                selected_po:[],
                fields: {
                    unit_id: '',
                    buyer_id: '',
                    supplier_id: '',
                    booking_supplier_id: '',
                    shipment_date: '',
                    remarks: '',
                    description: '',
                    booking_category: 'Assort',
                    po_status: 'yes',
                    zipper_uom:'',
                    auto_pi:'',
                    all_checked:[],
                    library_type:1,
                },
                inputs: {
                    total_booking_qty: 0,
                    total_booking_value: 0,
                },
                articles:[],
                colors:[],
                check_garment_qty:0,
                check_req_qty:0,
                getdata:[],
                getThreadBrand: ['Astra', 'Dual Duty', 'Epic', 'PPC'],
                getBookingCategory: ['Greige', 'Assort'],
                getBookingPo: ['yes', 'no'],
                singleBom:{},
                summary:{},
                chooseItem: {},
                searchValue:"",
                searchOrder:"",
                searchDeliveryDate:"",
                searchStyle:"",
                searchSeason:"",
                searchItem:"",
                searchArticle:"",
                searchSalesContract:"",
                searchOrderType:"",
                selectedItems:[],
                errors: {},
                shades:[],
                texes:[],
                thread_brands:[],
                tapes:[],
                editIndex:'',
                checkAll:'',
                article_measurements:[],
                bookingGreigeFlag: false,
                bookingPoFlag: true,
                bookingCatFlag: false,
                checkAllPo:false
            }
        },

        computed:{
            orderList()
            {
              let resultArray = $.map(
                    this.chooseItem,
                    function (value, index) {
                        return [value];
                    }
                );



                if (this.searchValue != "" && this.searchValue) {
                    resultArray = resultArray.filter((item) => {
                        return (
                            item.item_name
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                            item.order_code
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                            item.article_name
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                            item.season_name
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                            item.stl_no
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                            item.order_delivery_date
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                            item.supplier_name
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                            JSON.stringify(item.unit_consumption)
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                            JSON.stringify(item.precost_unit_price)
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            ) ||
                            JSON.stringify(item.precost_req_qty)
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            )
                            ||
                            JSON.stringify(item.order_type_data)
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            )
                            ||
                            JSON.stringify(item.lc_contract_no)
                            ?.toLowerCase()
                            .includes(
                                this.searchValue.toLowerCase().trim()
                            )

                        );
                    });



                }
        if ((this.searchOrder && this.searchOrder.lenght != 0) ||
		 (this.searchStyle && this.searchStyle.lenght != 0) ||
		 (this.searchSeason && this.searchSeason.lenght != 0) ||
		 (this.searchItem && this.searchItem.lenght != 0) ||
		 (this.searchArticle && this.searchArticle.lenght != 0) ||
		 (this.searchOrderType && this.searchOrderType.lenght != 0) ||
         (this.searchSalesContract && this.searchSalesContract.lenght != 0) ||
         (this.searchDeliveryDate && this.searchDeliveryDate.lenght != 0) ) {


            resultArray = resultArray.filter((item) => {
                return ( (item.order_code
                            ?.toLowerCase()
                            .includes(
                                this.searchOrder.toLowerCase().trim())) &&
                                (item.item_name
                            ?.toLowerCase()
                            .includes(
                                this.searchItem.toLowerCase().trim()))
                                &&
                                (item.article_name
                            ?.toLowerCase()
                            .includes(
                                this.searchArticle.toLowerCase().trim()))
                                &&
                                (item.season_name
                            ?.toLowerCase()
                            .includes(
                                this.searchSeason.toLowerCase().trim()))
                                &&
                                (item.stl_no
                            ?.toLowerCase()
                            .includes(
                                this.searchStyle.toLowerCase().trim()))
                                &&
                                (item.order_delivery_date
                            ?.toLowerCase()
                            .includes(
                                this.searchDeliveryDate.toLowerCase().trim()))
                                &&
                                (item.lc_contract_no
                            ?.toLowerCase()
                            .includes(
                                this.searchSalesContract.toLowerCase().trim()))
                                &&
                                (item.order_type_data
                            ?.toLowerCase()
                            .includes(
                                this.searchOrderType.toLowerCase().trim()))
                        );
		    });

        }
                return resultArray;
            },
        },
        created() {
            this.loadAttributes();
        },
        methods:{
            loadAttributes() {
                this.pageLoader = true;
                axios.get(`/merch/order-booking-create-attributes`)
                .then((response) => {
                    // console.log(response.data)
                    if(response.data.type == 'success'){
                        this.pageLoader = false;
                        this.attributes = response.data.values;
                        this.fields.carton_types = this.attributes.carton_types;
                        this.fields.library_type = 1;
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
            },
            fetchThreadLibraryData()
            {
                this.$refs.threadCild.fetchLibraryData();
            },
            openChildStock()
            {
                this.$refs.threadCild.showStock = true;
            },
            bookingFilter(){
                let flag = 0;
                let message = 'Something wrong, please try again!';
                if(this.fields.unit_id === ''){
                    flag = 1;
                    message = 'Unit fields is required';
                }else if(this.fields.buyer_id === ''){
                    flag = 1;
                    message = 'Buyer fields is required';
                }else if(this.fields.supplier_id === ''){
                    flag = 1;
                    message = 'Supplier fields is required';

                }else if(this.fields.booking_supplier_id === ''){
                    flag = 1;
                    message = 'Booking Supplier fields is required';
                }
                if(flag === 0){
                    $("#right_modal_common").modal('show');
                    this.filterBookSearch();
                }else{
                    $.notify(message, 'error');
                }
            },
            filterBookSearch(){
                // this.selectedItems = [];
                this.itemLoading = true;
                axios.get(this.url+'/merch/order-booking-get-item', {
                    params: this.fields,
                })
                .then(response => {
                    // console.log(response.data)
                    if(response.data.type === 'success'){
                        if(response.data.getItems === '' || response.data.booking === null){
                            $.notify('No booking Item found!', 'error');
                            this.chooseItem = '';
                        }else{
                            this.chooseItem = response.data.getItems;
                        }
                    }else{
                        $.notify(response.data.message, response.data.type);
                    }

                    setTimeout(() => this.itemLoading = false, 500);

                })
                .catch(error => {
                    console.log(error)
                    this.errors = true;
                })
            },
            allChecked() {
                this.check_garment_qty = 0;
                this.check_req_qty = 0;
                let items = 0;
                if ( document.getElementById('itemAll').checked==true) {

                    for (let i = 0; i < Object.values(this.orderList).length; i++)
                    {
                        if(this.orderList[i].garments_qty !== '' && this.orderList[i].garments_qty !== null){
                            this.check_garment_qty += parseInt(this.orderList[i].garments_qty);
                            this.check_req_qty += parseFloat(this.orderList[i].precost_req_qty);
                        }

                        if(document.getElementById('item-'+this.orderList[i].id).disabled== false && document.getElementById('item-'+this.orderList[i].id).checked == false)
                        {
                            document.getElementById('item-'+this.orderList[i].id).checked = true;
                            this.selectedItems.push(this.orderList[i]);
                            items++;
                        }
                    }
                }
                this.libraryType = items > 0 ? true : false;
                if (document.getElementById('itemAll').checked==false) {
                    for (let i = 0; i < Object.values(this.orderList).length; i++)
                    {
                      if(document.getElementById('item-'+this.orderList[i].id).disabled== false)
                      {
                         document.getElementById('item-'+this.orderList[i].id).checked = false;
                      }

                      for (let j = 0; j < Object.values(this.selectedItems).length; j++)
                        {
                        if(this.selectedItems[j].id == this.orderList[i].id)
                        {
                         this.selectedItems.splice(j, 1);
                        }

                        }
                    }
                    this.check_garment_qty = 0;
                    this.check_req_qty = 0;
                   // this.selectedItems=[];
                }
                // this.check_req_qty = reQty;
            },
            selectedOk(){
                if(this.selectedItems.length > 0){
                    if(this.zipperLibraryType)
                    {
                        if(this.selected_po.length === 0)
                        {
                            $.notify("Please select PO","error");
                            return;
                        }
                        if(this.order_po_list.length)
                        {
                            let po_missing = 0;
                            this.order_po_list.forEach(ord => {
                                if(ord.po_list.filter(po => po.checked).length === 0)
                                {
                                    $.notify(`Please select order ${ord.order_code} PO`,"error");
                                    po_missing++;
                                }
                            });
                            if(po_missing > 0) return;
                            
                        }
                    }
                    
                    
                    $('.app-loader').show();
                    let baseUrl = this.url+'/merch/selected-order-item-booking';
                    if(this.fields.booking_category === 'Greige'){
                        baseUrl = this.url+'/merch/selected-order-group-item-booking';
                    }
                    axios.post(baseUrl, {
                        booking_supplier_id:this.fields.booking_supplier_id,
                        buyer_id:this.fields.buyer_id,
                        po_status:this.fields.po_status,
                        booking_category:this.fields.booking_category,
                        items:this.selectedItems,
                        library_type: this.fields.library_type,
                        order_po_list:this.order_po_list
                    })
                    .then(response => {
                        $('.app-loader').hide();
                        if(this.fields.booking_category == 'Greige'){
                            this.bookingGreigeFlag = true;
                        }else{
                            this.bookingGreigeFlag = false;
                        }

                        // console.log(response.data)
                        if(response.data.type === 'success'){
                            this.dataLoading = false;
                            this.getdata = response.data.value;
                            this.singleBom = {};
                            this.editIndex = '';
                            this.fields.description = '';
                            this.articles = response.data.articles;
                            this.colors = response.data.colors;
                            if(this.fields.booking_category == 'Greige'){
                                this.summary = response.data.summary;
                            }else{
                                this.summary = response.data.summary.item;
                                this.fields.supplier_type = response.data.summary.item[0].supplier_type;
                                this.fields.shipment_date = this.attributes.date;

                                if (response.data.summary.item[0].item_name === 'Thread' || response.data.summary.item[0].item_name === 'D-CORE') {
                                    this.editIndex = "";
                                    this.fields.description = response.data.summary.item_description;
                                    this.shades = response.data.shades;
                                    this.texes = [2,3].includes(parseInt(this.fields.library_type)) ? response.data.texes : [];
                                    this.thread_brands = response.data.thread_brands;
                                    if(parseInt(this.fields.library_type) == 1)
                                    {
                                        Object.values(response.data.summary.item).forEach((items,key) => {
                                            Object.values(items.orderDetails).forEach((itemsDe,key1) => {
                                                Object.values(itemsDe.orderPo).forEach((order,index) => {
                                                    response.data.summary.item[key].orderDetails[key1].orderPo[index].shades = Object.values(order.shades);
                                                });
                                            });
                                        });
                                    }
                                    this.singleBom = response.data.summary.item;
                                } else if (response.data.summary.item[0].item_name === 'Zipper' || response.data.summary.item[0].item_name === 'Hidden Zipper' || response.data.summary.item[0].item_name === 'Drawcord') {
                                    this.editIndex = "";
                                    this.fields.description = response.data.summary.item_description;

                                    this.tapes = response.data.tapes;
                                    this.article_measurements = response.data.article_measurements;
                                    this.singleBom = response.data.summary.item;
                                    this.zipperOnLoadComponentCalcultation();
                                }else{
                                    this.dataLoading = true;
                                }

                            }
                            $('.close').click();
                        }else{
                            $.notify(response.data.message, response.data.type);
                        }
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error);
                        console.log('error');
                    })
                }else{
                    $.notify('No item choose!', 'error');
                }
            },
            checkAllGroup(val){
                if($("#book-"+val).is(':checked')){
                    $('.pay-'+id).each(function() {
                        $(this).prop("checked", true);
                    });
                }else{
                    console.log('no-checked');
                }

            },
            allCheckedReset()
            {

                this.check_garment_qty = 0;
                this.check_req_qty = 0;
              // console.log(this.chooseItem);
                Object.values(this.chooseItem).forEach(function callback(value, index) {
                    let x = 'item-'+value.id;
                    value.selectedItems = false;
                    if(value.id != null){
                        document.getElementById(x).checked = false;
                    }

                });

                this.selectedItems=[];

                document.getElementById('itemAll').checked = false;

                // for (let i = 0; i <Object.values(this.orderList).length; i++)
                //     {
                //         // console.log(this.orderList[i].checked+'\n');
                //         console.log(this.orderList).indexOf(this.orderList[i]);
                //      document.getElementById('item-'+this.orderList[i].id).checked = false;

                //     }

            },
            selectedBom(item,index){//Arman
                this.singleBom = item;
                this.editIndex = index;//Arman
                // if(this.singleBom.item_name === 'Zipper')
                // {
                //     Object.values(this.singleBom.orderDetails).forEach((orderDetails,key) => {

                //         Object.values(orderDetails.orderBom).forEach((order,index) => {
                //             let total_booking_qty = 0;
                //             Object.values(order.poSize).forEach((data) => {
                //                 total_booking_qty += data.booking_qty;
                //             });
                //             orderDetails[key].orderBom[index].total_booking_qty = total_booking_qty;
                //         });

                //     });
                // }
                $("#bomModal").modal('show');
            },
            changePrice(category, key){
                let qty = this.getdata.details[category][key].pi_qty??0;
                let price = this.getdata.details[category][key].pi_price??0;
                this.getdata.details[category][key].pi_value = parseFloat(qty*price).toFixed(4);
                this.totoalCalculate()
            },
            totoalCalculate(){
                let totalQty = 0;
                let totalValue = 0;
                $.each(this.getdata.details, function(cat, items) {
                    $.each(items, function(index, val) {
                        if(parseFloat(val.pi_price) > 0){
                            totalQty += parseFloat(val.pi_qty);
                            totalValue += parseFloat(val.pi_value);
                        }
                    });
                });
                this.inputs.total_pi_qty = parseFloat(totalQty);
                this.inputs.total_pi_value = parseFloat(totalValue).toFixed(4);
            },
            pivalue: function (qty, price) {
                return parseFloat(qty*price).toFixed(4);
            },
            formSubmit(){
                $('.app-loader').show();
                this.fields.data = this.getdata;
                axios.post(this.url+'/merch/order-booking', this.fields)
                .then(response => {
                    $('.app-loader').hide();
                    // console.log(response.data)
                    $.notify(response.data.message, response.data.type);
                    if(response.data.type === 'success'){
                        window.location.href = response.data.url;
                    }
                })
                .catch(error => {
                    $('.app-loader').hide();
                    $.notify("Something wrong, please try again!", 'error');
                    console.log(error)
                })
            },
            submitFormData(bookingInfo) {
                $('.app-loader').show();
                // this.getdata[this.editIndex] = data;
                // this.fields.data = this.getdata;
                // this.fields.shipment_date = data.shipment_date;
                // this.fields.remarks = data.remarks;
                // this.fields.description = data.description;
                // this.fields.zipper_uom = data.zipper_uom;

                this.fields.data = bookingInfo.singleBoms;
                this.fields.shipment_date = bookingInfo.shipment_date;
                this.fields.remarks = bookingInfo.remarks;
                this.fields.notify_unit_id = bookingInfo?.notify_unit_id;
                // this.fields.total_garment_qty = bookingInfo.totalGarmentQty
                this.fields.total_booking_qty = bookingInfo.totalBookingQty
                this.fields.total_booking_require_qty = bookingInfo.totalBookingRequireQty
                this.fields.total_booking_value = parseFloat(bookingInfo.totalBookingValue)
                this.fields.zipper_uom = bookingInfo.zipper_uom
                axios.post('/merch/order-booking', this.fields)
                    .then(response => {
                        $('.app-loader').hide();
                        // console.log(response.data)
                        $.notify(response.data.message, response.data.type);
                        if (response.data.type === 'success') {
                            window.location.href = response.data.url;
                        }
                    })
                    .catch(error => {
                        $('.app-loader').hide();
                        $.notify("Something wrong, please try again!", 'error');
                        console.log(error)
                    })
            },

            seletedDetailsOk(){
                const index = this.editIndex;
                this.getdata[index] = this.singleBom;
                if(this.singleBom.item_name === 'Thread')
                {
                    this.getdata[index].total_value = this.singleBom.total_booking_value;
                }

                this.editIndex = '';
                $('.close').click();
            },
            //End :: Arman
            singleDetailChange(){
                // console.log('hi')
            },

            changeSupplier(){
                // let supItem = this.attributes.supplier_items[this.fields.supplier_id];
                let supplierId = this.fields.supplier_id[0];
                this.fields.booking_supplier_id = this.fields.supplier_id[0];
                this.changeBookingSupplier(supplierId)
                // if(supItem !== undefined && supItem.includes('1')){
                //     this.bookingCatFlag = true;
                // }else{
                //     this.bookingCatFlag = false;
                // }
            },
            changeBookingSupplier(supId){
                let sup = this.attributes.booking_supplier.filter((item) => {
                    return item.sup_id === supId;
                });
                if(sup.length > 0){
                    this.fields.booking_supplier_id = supId;
                }else{
                    this.fields.booking_supplier_id = '';
                }
                // console.log(sup.length)
            },
            zipperOnLoadComponentCalcultation() {
                this.singleBom.map((single_bom, index) => {
                    // console.log(index);
                    let total_booking_consumption = 0;
                    let total_booking_price = 0;
                    let total_unit_price = 0;
                    let total_order_price = single_bom.orderDetails[0]?.orderBom.total_price;
                    let total_item = 0;
                    let total_consumption_item = 0;
                    let total_booking_qty = 0;
                    let total_booking_max_qty = 0;
                    let total_booking_value = 0;
                    // let size_measurements = [];
                    // let actual_qty = 0;


                    Object.values(single_bom?.orderDetails[0]?.orderPo).forEach((po) => {

                        Object.values(po.poSize).forEach((size) => {
                            if (size.size_length) {
                                if (parseFloat(size.unit_consumption) > 0) {

                                    total_booking_consumption += parseFloat(size.unit_consumption);
                                    total_consumption_item++;
                                    if (parseFloat(size.booking_price) > 0 && parseInt(size.booking_qty) > 0) {
                                        total_booking_price += parseFloat(size.unit_consumption) * parseFloat(size.booking_price);
                                        total_unit_price += parseFloat(size.booking_price);
                                        total_booking_value += parseFloat(size.booking_value);
                                        total_item++;
                                    } else {
                                        total_booking_price += 0;
                                    }
                                    // let res = [];
                                    // let size_length = parseFloat(size.size_length);
                                    // if(size_length){
                                    //     // if (!result.includes(size_length)) {
                                    //     //     console.log(size_length +' = 1');
                                    //         // res[size_length] = { size_length: size_length, qty: size.booking_qty ? parseInt(size.booking_qty) : 0, max_qty: size.booking_max_qty ? parseInt(size.booking_max_qty) : 0 };
                                    //         size_measurements.push({ size_length: size_length, qty: size.booking_qty ? parseInt(size.booking_qty) : 0, max_qty: size.booking_max_qty ? parseInt(size.booking_max_qty) : 0 });
                                    //     // }else{
                                    //     //     console.log(size_length +' = 2');

                                    //     //     // console.log(result[size_length]);
                                    //     //     // console.log("Before = "+size_length + '  => '+result[size_length].qty);

                                    //     //     result[size_length].qty += size.booking_qty ? parseInt(size.booking_qty) : 0;
                                    //     //     result[size_length].max_qty +=  size.booking_max_qty ? parseInt(size.booking_max_qty) : 0;
                                    //     //     // console.log("After = "+size_length + '  => '+result[size_length].qty);
                                    //     // }
                                    // }

                                    total_booking_qty += size.booking_qty ? parseInt(size.booking_qty) : 0;
                                    total_booking_max_qty += size.booking_max_qty ? parseInt(size.booking_max_qty) : 0;
                                } else {
                                    total_booking_consumption += 0;
                                }
                            }
                        });

                    });


                    const total_bk_price = total_item > 0 ? total_booking_price / total_item : 0;
                    const total_u_price = total_item > 0 ? total_unit_price / total_item : 0;
                    const total_bk_consumption = total_consumption_item > 0 ? total_booking_consumption / total_consumption_item : 0;

                    single_bom.orderDetails[0].orderBom.total_booking_price = parseFloat(total_bk_price).toFixed(2);
                    single_bom.orderDetails[0].orderBom.booking_unit_price = parseFloat(total_booking_qty > 0 ? parseFloat((total_booking_value > 0 ? parseFloat(total_booking_value) : 0) / parseInt(Math.round(total_booking_qty))).toFixed(4) : 0).toFixed(2);
                    single_bom.orderDetails[0].orderBom.total_price_variation = (parseFloat(total_order_price) - parseFloat(total_bk_price)).toFixed(2);
                    single_bom.orderDetails[0].orderBom.total_booking_require_qty = parseInt(Math.round(total_booking_max_qty));
                    single_bom.orderDetails[0].orderBom.total_booking_qty = parseInt(Math.round(total_booking_qty));
                    // single_bom.orderDetails[0].orderBom.total_booking_actual_qty = parseInt(Math.round(actual_qty));
                    single_bom.orderDetails[0].orderBom.total_booking_value = parseFloat(total_booking_value).toFixed(2);
                    //    single_bom.orderDetails[0].size_details = size_measurements;
                    // single_bom.orderDetails[0].orderBom.total_booking_req_value = (parseFloat(single_bom.orderDetails[0].orderBom.total_booking_require_qty) * parseFloat(total_u_price)).toFixed(4);
                    single_bom.orderDetails[0].orderBom.total_booking_consumption = parseFloat(total_bk_consumption).toFixed(4);
                })
            },
            allItemChecked()
            {
                let self = this;
                let checkAll = false;
                let items = 0;
                Object.values(this.orderList).forEach(function callback(value, index) {
                    let x = 'item-'+value.id;
                    // console.log(x,document.getElementById(x));

                    if(document.getElementById(x) != null)
                    {
                        // console.log(value.item_name);
                        if(document.getElementById(x).checked == false && document.getElementById(x).disabled == false)
                        {
                            // console.log(1);
                            checkAll = true;
                        }
                    }
                });

                this.libraryType = items > 0 ? true : false;

                if(checkAll)
                {
                    document.getElementById('itemAll').checked = false;
                }
                else
                {
                    document.getElementById('itemAll').checked = true;
                }

                if(Object.values(this.orderList).length == 0)
                {
                    document.getElementById('itemAll').checked = false;
                }

                /*Object.values(self.selectedItems).forEach((item) => {
                    this.check_garment_qty += parseInt(item.garments_qty);
                });*/
            },
            itemOnChange(item, event){

                let qty = 0;
                if(item.garments_qty !== '' && item.garments_qty !== null){
                    qty = item.garments_qty;
                }
                let req_qty = item.precost_req_qty;
                if(event.target.checked){
                    this.check_garment_qty += parseInt(qty);
                    this.check_req_qty += parseFloat(req_qty);
                }else{
                    this.check_garment_qty -= parseInt(qty);
                    this.check_req_qty -= parseFloat(req_qty);
                }
                this.itemCheck();
            },
            itemCheck()
            {
                let items = 0;
                let zipper = 0;
                let checkAll = false;
                Object.values(this.orderList).forEach(function callback(value, index) {
                    let x = 'item-'+value.id;
                    // console.log(x,document.getElementById(x));

                    if(document.getElementById(x) != null)
                    {
                        if(document.getElementById(x).checked == false && document.getElementById(x).disabled == false)
                        {
                            checkAll = true;

                        }else{
                            if((['Thread','D-CORE']).includes(value.item_name))
                            {
                                items++;
                            }
                            if((['Zipper','Hidden Zipper','Drawcord','Draw Cord']).includes(value.item_name))
                            {
                                zipper++;
                            }
                        }
                    }
                });
                console.log(zipper);
                
                this.libraryType = items > 0 ? true : false;
                this.zipperLibraryType = zipper > 0 ? true : false;
            },
            changeBookingCategory(){
                if(this.fields.booking_category === 'Assort'){
                    this.bookingPoFlag = true;
                }else{
                    this.bookingPoFlag = false;
                }
            },
            bookingManual(){
                $('#right_modal_item').modal('show');
                $('#modal-title-right').html();
            },
            showSelectedOrderPoList()
            {
                this.checkAllPo = false;
                if(this.selectedItems.length === 0)
                {
                    $.notify("Please select order first!",'error');
                }
                const order_ids = this.selectedItems.map(item => item.order_id);
                this.order_po_list = [];
                this.poModal = true;
                this.tableLoader = true;
                axios.post('/merch/order-po-list', { order_ids: order_ids })
                .then(response => {
                    this.tableLoader = false;
                    this.order_po_list = response.data;
                    if(this.selected_po.length > 0 && this.order_po_list.length > 0)
                    {
                        this.order_po_list.forEach(ord => {
                            ord.po_list.forEach(po => {
                                po.checked = this.selected_po.includes(po.po_id) ? true : false;
                            });
                            ord.checked = ord.po_list.filter(po => po.checked).length === ord.po_list.length ? true : false;
                        });
                    }
                })
                .catch(error => {
                    // handle error
                    $.notify("Failed to fetch PO list!", 'error');
                    console.error(error);
                });
            },
            checkOrderPo(ord)
            {
                ord.po_list.forEach(po => po.checked = ord.checked);
            },
            checkAllOrderPo()
            {
                this.order_po_list.forEach(ord => {
                    ord.checked = this.checkAllPo;
                    this.checkOrderPo(ord);
                });
            },
            confirmSelectedPO()
            {
                this.selected_po = [];
                this.selected_po = this.order_po_list.flatMap(ord => ord.po_list).filter(po => po.checked).map(po => po.po_id);
                this.poModal = false;
            }
        },
        mounted(){
            this.fields.shipment_date = this.attributes.date;
        }
    }
</script>
<style scoped>
    .color-bar1 li {
        display: inline-block;
        vertical-align: middle;
        width: auto;
        height: 20px;
        font-size: 14px;
    }
    .badge-dark, .bg-dark {
        background: linear-gradient(to right,#aaa 0,#aaa 100%);
    }
    .has-float-text p {
        top: 10px;
    }
    .form-control { line-height: 20px;}
    .fixed_making{
        height: calc(45vh);
        overflow: auto;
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
    .modal-content{
        position:relative;
    }
    .modal-header{
        position: fixed;
        top: 0;
        right: 0;
        width: 100%;
        z-index: 999999;
        background: white;
    }
    .modal-body{
        padding-top: 0px;
        margin-top: 60px;
        height: 100%;
        overflow: scroll;
    }
    .modal-footer{
        position: fixed;
        bottom: 0;
        right: 0;
        width: 100%;
        z-index: 999999;
        background: white;
    }

    .sticky-heading{
        position: sticky;
        top:62px;
        z-index: 999;
        background: #f0f0f0;
        box-shadow: 0 0.5px 1px 0px rgba(0,0,0,0.2);

    }
    .has-float-label label, .has-float-label > span
    {
        z-index: 0 !important;
    }
    .disable-color::after{
        background-color: #c8c8c8;
    }
    .control-labelbox{
        min-width: 10px !important;
    }
    .custom-section{
        border: 1px solid rgb(209, 209, 209);
        padding: 5px;
        border-radius: 5px;
        display: flex;
        align-items: center;
    }
</style>
